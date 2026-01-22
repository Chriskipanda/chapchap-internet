<?php

namespace App\Http\Controllers\API;

use App\Models\HotspotConnection;
use App\Models\User;
use App\Models\Package;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;

class HotspotConnectionController extends Controller
{
    /**
     * User connects to hotspot
     */
    public function connect(Request $request)
    {
        $validated = $request->validate([
            'ip_address' => 'required|ip',
            'mac_address' => 'required|string',
            'device_name' => 'nullable|string',
            'connection_type' => 'nullable|in:wifi,ethernet,mobile',
            'location' => 'nullable|string',
        ]);

        $user = auth('sanctum')->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Check if user has an active package
        $activePackage = $user->transactions()
            ->where('status', 'completed')
            ->where('expiry_date', '>=', now())
            ->with('package')
            ->first();

        if (!$activePackage) {
            return response()->json([
                'error' => 'No active package found',
                'message' => 'Please purchase a package first'
            ], 403);
        }

        // Disconnect any existing active connections
        HotspotConnection::forUser($user->id)
            ->active()
            ->update([
                'is_active' => false,
                'disconnected_at' => now()
            ]);

        // Create new connection
        $connection = HotspotConnection::create([
            'user_id' => $user->id,
            'package_id' => $activePackage->package_id,
            'ip_address' => $validated['ip_address'],
            'mac_address' => $validated['mac_address'],
            'device_name' => $validated['device_name'] ?? 'Unknown Device',
            'connection_type' => $validated['connection_type'] ?? 'wifi',
            'bandwidth_limit' => 512, // Default 512 Kbps
            'connected_at' => now(),
            'is_active' => true,
            'session_token' => Str::random(60),
            'location' => $validated['location'] ?? null,
        ]);

        return response()->json([
            'message' => 'Connected successfully',
            'connection' => [
                'id' => $connection->id,
                'session_token' => $connection->session_token,
                'user_id' => $connection->user_id,
                'ip_address' => $connection->ip_address,
                'mac_address' => $connection->mac_address,
                'data_limit_mb' => $activePackage->package->data_amount * 1024,
                'validity_days' => $activePackage->package->validity_days,
                'connected_at' => $connection->connected_at,
            ]
        ], 200);
    }

    /**
     * User disconnects from hotspot
     */
    public function disconnect(Request $request)
    {
        $user = auth('sanctum')->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $connection = HotspotConnection::forUser($user->id)->active()->first();

        if (!$connection) {
            return response()->json(['error' => 'No active connection found'], 404);
        }

        $connection->update([
            'is_active' => false,
            'disconnected_at' => now()
        ]);

        return response()->json([
            'message' => 'Disconnected successfully',
            'connection_duration' => $connection->formatted_duration,
            'data_used_mb' => $connection->data_used,
        ], 200);
    }

    /**
     * Get current connection status
     */
    public function status(Request $request)
    {
        $user = auth('sanctum')->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $connection = HotspotConnection::forUser($user->id)->active()->first();

        if (!$connection) {
            return response()->json([
                'is_connected' => false,
                'message' => 'Not connected'
            ], 200);
        }

        return response()->json([
            'is_connected' => true,
            'connection' => [
                'id' => $connection->id,
                'device_name' => $connection->device_name,
                'ip_address' => $connection->ip_address,
                'mac_address' => $connection->mac_address,
                'connection_type' => $connection->connection_type,
                'connected_at' => $connection->connected_at,
                'duration' => $connection->formatted_duration,
                'data_used_mb' => round($connection->data_used, 2),
                'data_remaining_mb' => round($connection->data_remaining, 2),
                'data_usage_percentage' => $connection->data_usage_percentage,
                'bandwidth_limit_kbps' => $connection->bandwidth_limit,
            ]
        ], 200);
    }

    /**
     * Update data usage
     */
    public function updateDataUsage(Request $request)
    {
        $validated = $request->validate([
            'session_token' => 'required|string',
            'data_used_mb' => 'required|numeric|min:0',
        ]);

        $connection = HotspotConnection::where('session_token', $validated['session_token'])
            ->where('is_active', true)
            ->first();

        if (!$connection) {
            return response()->json(['error' => 'Invalid session token'], 401);
        }

        // Update data usage
        $connection->update([
            'data_used' => $validated['data_used_mb']
        ]);

        // Check if user has exceeded data limit
        if ($connection->data_usage_percentage >= 100) {
            $connection->update([
                'is_active' => false,
                'disconnected_at' => now()
            ]);

            return response()->json([
                'message' => 'Data limit exceeded',
                'data_limit_exceeded' => true
            ], 200);
        }

        return response()->json([
            'message' => 'Data usage updated',
            'data_usage_percentage' => $connection->data_usage_percentage,
            'data_remaining_mb' => round($connection->data_remaining, 2),
        ], 200);
    }

    /**
     * Get connection history for user
     */
    public function history(Request $request)
    {
        $user = auth('sanctum')->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $connections = HotspotConnection::forUser($user->id)
            ->with('package')
            ->orderBy('connected_at', 'desc')
            ->paginate(20);

        return response()->json([
            'data' => $connections->map(function ($connection) {
                return [
                    'id' => $connection->id,
                    'device_name' => $connection->device_name,
                    'connection_type' => $connection->connection_type,
                    'package_name' => $connection->package->name ?? 'N/A',
                    'data_used_mb' => round($connection->data_used, 2),
                    'duration' => $connection->formatted_duration,
                    'connected_at' => $connection->connected_at,
                    'disconnected_at' => $connection->disconnected_at,
                    'is_active' => $connection->is_active,
                ];
            }),
            'pagination' => [
                'current_page' => $connections->currentPage(),
                'last_page' => $connections->lastPage(),
                'per_page' => $connections->perPage(),
                'total' => $connections->total(),
            ]
        ], 200);
    }

    /**
     * Admin: Get all active connections
     */
    public function getActiveConnections()
    {
        $connections = HotspotConnection::where('is_active', true)
            ->with(['user', 'package'])
            ->orderBy('connected_at', 'desc')
            ->get();

        return response()->json([
            'total_active' => $connections->count(),
            'connections' => $connections->map(function ($connection) {
                return [
                    'id' => $connection->id,
                    'user_id' => $connection->user_id,
                    'user_name' => $connection->user->name,
                    'user_email' => $connection->user->email,
                    'device_name' => $connection->device_name,
                    'ip_address' => $connection->ip_address,
                    'mac_address' => $connection->mac_address,
                    'package_name' => $connection->package->name ?? 'N/A',
                    'data_used_mb' => round($connection->data_used, 2),
                    'data_remaining_mb' => round($connection->data_remaining, 2),
                    'connected_at' => $connection->connected_at,
                    'connection_type' => $connection->connection_type,
                    'location' => $connection->location,
                ];
            })
        ], 200);
    }

    /**
     * Admin: Get user connections
     */
    public function getUserConnections($userId)
    {
        $user = User::findOrFail($userId);

        $connections = $user->hotspotConnections()
            ->with('package')
            ->orderBy('connected_at', 'desc')
            ->paginate(20);

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'connections' => $connections->map(function ($connection) {
                return [
                    'id' => $connection->id,
                    'device_name' => $connection->device_name,
                    'ip_address' => $connection->ip_address,
                    'mac_address' => $connection->mac_address,
                    'connection_type' => $connection->connection_type,
                    'package_name' => $connection->package->name ?? 'N/A',
                    'data_used_mb' => round($connection->data_used, 2),
                    'duration' => $connection->formatted_duration,
                    'is_active' => $connection->is_active,
                    'connected_at' => $connection->connected_at,
                    'disconnected_at' => $connection->disconnected_at,
                ];
            }),
            'pagination' => [
                'current_page' => $connections->currentPage(),
                'last_page' => $connections->lastPage(),
                'per_page' => $connections->perPage(),
                'total' => $connections->total(),
            ]
        ], 200);
    }
}

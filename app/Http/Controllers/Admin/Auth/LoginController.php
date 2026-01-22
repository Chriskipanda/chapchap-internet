<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\AuditTrail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /**
     * Handle admin login
     */
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        $admin = Admin::where('email', $validated['email'])->first();

        if (!$admin || !Hash::check($validated['password'], $admin->password)) {
            // Log failed attempt
            AuditTrail::create([
                'action' => 'admin_login_failed',
                'model_type' => Admin::class,
                'model_id' => $admin?->id,
                'ip_address' => $request->ip(),
                'status' => 'failed',
                'reason' => 'Invalid credentials',
            ]);

            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        if ($admin->status !== 'active') {
            AuditTrail::create([
                'admin_id' => $admin->id,
                'action' => 'admin_login_blocked',
                'model_type' => Admin::class,
                'model_id' => $admin->id,
                'ip_address' => $request->ip(),
                'status' => 'failed',
                'reason' => "Admin status: {$admin->status}",
            ]);

            return response()->json(['message' => "Account is {$admin->status}"], 403);
        }

        // Update last login info
        $admin->updateLastLogin($request->ip());

        // Create Sanctum token
        $token = $admin->createToken('admin-token', ['admin'])->plainTextToken;

        // Log successful login
        AuditTrail::create([
            'admin_id' => $admin->id,
            'action' => 'admin_login_success',
            'model_type' => Admin::class,
            'model_id' => $admin->id,
            'ip_address' => $request->ip(),
            'status' => 'success',
        ]);

        return response()->json([
            'message' => 'Login successful',
            'token' => $token,
            'admin' => [
                'id' => $admin->id,
                'name' => $admin->name,
                'email' => $admin->email,
                'role' => $admin->role,
                'phone' => $admin->phone,
                'status' => $admin->status,
                'last_login_at' => $admin->last_login_at,
                'permissions' => $admin->permissions ?? [],
            ],
        ], 200);
    }

    /**
     * Handle admin logout
     */
    public function logout(Request $request): JsonResponse
    {
        $admin = auth('sanctum')->user();

        // Log logout
        AuditTrail::create([
            'admin_id' => $admin->id,
            'action' => 'admin_logout',
            'model_type' => Admin::class,
            'model_id' => $admin->id,
            'ip_address' => $request->ip(),
            'status' => 'success',
        ]);

        // Revoke current token
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully'], 200);
    }

    /**
     * Get current admin info
     */
    public function getCurrentAdmin(): JsonResponse
    {
        $admin = auth('sanctum')->user();

        if (!$admin) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        return response()->json([
            'admin' => [
                'id' => $admin->id,
                'name' => $admin->name,
                'email' => $admin->email,
                'role' => $admin->role,
                'phone' => $admin->phone,
                'status' => $admin->status,
                'last_login_at' => $admin->last_login_at,
                'unread_notifications' => $admin->getUnreadNotificationsCount(),
                'permissions' => $admin->permissions ?? [],
            ],
        ], 200);
    }
}

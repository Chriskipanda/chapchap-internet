<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\AuditTrail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminManagementController extends Controller
{
    /**
     * Get all admins
     */
    public function index(Request $request): JsonResponse
    {
        $query = Admin::query();

        if ($request->has('role')) {
            $query->where('role', $request->query('role'));
        }

        if ($request->has('status')) {
            $query->where('status', $request->query('status'));
        }

        $perPage = $request->query('per_page', 20);
        $admins = $query->paginate($perPage);

        return response()->json([
            'admins' => $admins,
        ], 200);
    }

    /**
     * Get admin details
     */
    public function show($id): JsonResponse
    {
        $admin = Admin::with(['activityLogs' => fn($q) => $q->latest()->limit(10)])
            ->findOrFail($id);

        return response()->json([
            'admin' => [
                'id' => $admin->id,
                'name' => $admin->name,
                'email' => $admin->email,
                'phone' => $admin->phone,
                'role' => $admin->role,
                'status' => $admin->status,
                'permissions' => $admin->permissions,
                'last_login_at' => $admin->last_login_at,
                'last_login_ip' => $admin->last_login_ip,
                'created_at' => $admin->created_at,
                'updated_at' => $admin->updated_at,
                'recent_activity' => $admin->activityLogs,
            ],
        ], 200);
    }

    /**
     * Update admin
     */
    public function update(Request $request, $id): JsonResponse
    {
        $currentAdmin = auth('sanctum')->user();

        // Only superadmin can update admins
        if ($currentAdmin->role !== 'superadmin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $admin = Admin::findOrFail($id);

        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|string|email|max:255|unique:admins,email,' . $id,
            'phone' => 'nullable|string|max:20|unique:admins,phone,' . $id,
            'role' => 'nullable|in:superadmin,admin,manager',
            'status' => 'nullable|in:active,inactive,suspended',
            'permissions' => 'nullable|array',
        ]);

        $oldValues = $admin->only(['name', 'email', 'role', 'status']);

        $admin->update($validated);

        // Log audit trail
        AuditTrail::create([
            'admin_id' => $currentAdmin->id,
            'action' => 'admin_updated',
            'model_type' => Admin::class,
            'model_id' => $admin->id,
            'old_values' => $oldValues,
            'new_values' => $admin->only(array_keys($validated)),
            'ip_address' => $request->ip(),
            'status' => 'success',
        ]);

        return response()->json([
            'message' => 'Admin updated successfully',
            'admin' => $admin->only(['id', 'name', 'email', 'role', 'status']),
        ], 200);
    }

    /**
     * Change admin password
     */
    public function changePassword(Request $request, $id): JsonResponse
    {
        $currentAdmin = auth('sanctum')->user();

        // Admin can only change their own password, unless superadmin
        if ($currentAdmin->id != $id && $currentAdmin->role !== 'superadmin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $admin = Admin::findOrFail($id);

        $validated = $request->validate([
            'old_password' => 'required_if:is_self,true|string',
            'password' => ['required', Password::defaults()],
            'password_confirmation' => 'required|same:password',
        ]);

        // If not superadmin, verify old password
        if ($currentAdmin->id == $id && !Hash::check($validated['old_password'] ?? '', $admin->password)) {
            return response()->json(['message' => 'Old password is incorrect'], 401);
        }

        $admin->update(['password' => Hash::make($validated['password'])]);

        // Log audit trail
        AuditTrail::create([
            'admin_id' => $currentAdmin->id,
            'action' => 'admin_password_changed',
            'model_type' => Admin::class,
            'model_id' => $admin->id,
            'ip_address' => $request->ip(),
            'status' => 'success',
        ]);

        return response()->json(['message' => 'Password changed successfully'], 200);
    }

    /**
     * Suspend admin
     */
    public function suspend(Request $request, $id): JsonResponse
    {
        $currentAdmin = auth('sanctum')->user();

        if ($currentAdmin->role !== 'superadmin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $admin = Admin::findOrFail($id);

        if ($admin->id === $currentAdmin->id) {
            return response()->json(['message' => 'Cannot suspend yourself'], 400);
        }

        $admin->update(['status' => 'suspended']);

        AuditTrail::create([
            'admin_id' => $currentAdmin->id,
            'action' => 'admin_suspended',
            'model_type' => Admin::class,
            'model_id' => $admin->id,
            'ip_address' => $request->ip(),
            'status' => 'success',
            'reason' => $request->query('reason'),
        ]);

        return response()->json(['message' => 'Admin suspended successfully'], 200);
    }

    /**
     * Activate admin
     */
    public function activate(Request $request, $id): JsonResponse
    {
        $currentAdmin = auth('sanctum')->user();

        if ($currentAdmin->role !== 'superadmin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $admin = Admin::findOrFail($id);
        $admin->update(['status' => 'active']);

        AuditTrail::create([
            'admin_id' => $currentAdmin->id,
            'action' => 'admin_activated',
            'model_type' => Admin::class,
            'model_id' => $admin->id,
            'ip_address' => $request->ip(),
            'status' => 'success',
        ]);

        return response()->json(['message' => 'Admin activated successfully'], 200);
    }

    /**
     * Get admin login history
     */
    public function loginHistory($id, Request $request): JsonResponse
    {
        $admin = Admin::findOrFail($id);
        $limit = $request->query('limit', 50);

        $history = AuditTrail::where('admin_id', $id)
            ->whereIn('action', ['admin_login_success', 'admin_login_failed'])
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get(['id', 'action', 'ip_address', 'status', 'created_at']);

        return response()->json([
            'login_history' => $history,
        ], 200);
    }
}

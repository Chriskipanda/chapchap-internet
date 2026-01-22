<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\AuditTrail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    /**
     * Handle admin registration
     */
    public function register(Request $request): JsonResponse
    {
        // Only superadmin can register new admins
        if (!auth('sanctum')->check() || auth('sanctum')->user()->role !== 'superadmin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:admins',
            'phone' => 'nullable|string|max:20|unique:admins',
            'password' => ['required', Password::defaults()],
            'role' => 'required|in:superadmin,admin,manager',
            'permissions' => 'nullable|array',
        ]);

        $admin = Admin::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'permissions' => $validated['permissions'] ?? [],
            'status' => 'active',
        ]);

        // Log audit trail
        AuditTrail::create([
            'admin_id' => auth('sanctum')->id(),
            'action' => 'admin_registered',
            'model_type' => Admin::class,
            'model_id' => $admin->id,
            'new_values' => [
                'name' => $admin->name,
                'email' => $admin->email,
                'role' => $admin->role,
            ],
            'ip_address' => $request->ip(),
            'status' => 'success',
        ]);

        return response()->json([
            'message' => 'Admin registered successfully',
            'admin' => $admin->only(['id', 'name', 'email', 'role', 'status']),
        ], 201);
    }
}

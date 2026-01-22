<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Customer;
use App\Models\Admin;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    /**
     * Show all devices
     */
    public function index(Request $request)
    {
        $query = Device::with('customer', 'blockedByAdmin');

        // Filter by customer
        if ($request->has('customer_id') && $request->customer_id) {
            $query->where('customer_id', $request->customer_id);
        }

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where('mac_address', 'like', "%{$search}%")
                  ->orWhere('device_name', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($q) use ($search) {
                      $q->where('phone_number', 'like', "%{$search}%");
                  });
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $devices = $query->latest()->paginate(15);

        return view('admin.devices.index', compact('devices'));
    }

    /**
     * Show device details
     */
    public function show($id)
    {
        $device = Device::with('customer', 'blockedByAdmin', 'transactions')->findOrFail($id);
        return view('admin.devices.show', compact('device'));
    }

    /**
     * Block a device
     */
    public function block(Request $request, $id)
    {
        $device = Device::findOrFail($id);
        $adminId = auth('admin')->id();

        $validated = $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $device->block($validated['reason'], $adminId);

        // Log the action
        \App\Models\AuditTrail::create([
            'admin_id' => $adminId,
            'action' => 'device_blocked',
            'model_type' => 'Device',
            'model_id' => $device->id,
            'new_values' => ['status' => 'blocked', 'reason' => $validated['reason']],
            'ip_address' => $request->ip(),
            'status' => 'success',
        ]);

        return redirect()->back()->with('success', "Device {$device->mac_address} has been blocked.");
    }

    /**
     * Revoke device access
     */
    public function revoke(Request $request, $id)
    {
        $device = Device::findOrFail($id);
        $adminId = auth('admin')->id();

        $validated = $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $device->revoke($validated['reason'], $adminId);

        // Log the action
        \App\Models\AuditTrail::create([
            'admin_id' => $adminId,
            'action' => 'device_revoked',
            'model_type' => 'Device',
            'model_id' => $device->id,
            'new_values' => ['status' => 'revoked', 'reason' => $validated['reason']],
            'ip_address' => $request->ip(),
            'status' => 'success',
        ]);

        return redirect()->back()->with('success', "Access revoked for device {$device->mac_address}.");
    }

    /**
     * Unblock a device
     */
    public function unblock(Request $request, $id)
    {
        $device = Device::findOrFail($id);
        $adminId = auth('admin')->id();

        $device->unblock();

        // Log the action
        \App\Models\AuditTrail::create([
            'admin_id' => $adminId,
            'action' => 'device_unblocked',
            'model_type' => 'Device',
            'model_id' => $device->id,
            'new_values' => ['status' => 'active'],
            'ip_address' => $request->ip(),
            'status' => 'success',
        ]);

        return redirect()->back()->with('success', "Device {$device->mac_address} has been unblocked.");
    }

    /**
     * Delete a device
     */
    public function destroy(Request $request, $id)
    {
        $device = Device::findOrFail($id);
        $macAddress = $device->mac_address;
        $adminId = auth('admin')->id();

        $device->delete();

        // Log the action
        \App\Models\AuditTrail::create([
            'admin_id' => $adminId,
            'action' => 'device_deleted',
            'model_type' => 'Device',
            'model_id' => $id,
            'old_values' => ['mac_address' => $macAddress],
            'ip_address' => $request->ip(),
            'status' => 'success',
        ]);

        return redirect()->back()->with('success', "Device $macAddress has been deleted.");
    }

    /**
     * Bulk block devices
     */
    public function bulkBlock(Request $request)
    {
        $validated = $request->validate([
            'device_ids' => 'required|array',
            'device_ids.*' => 'exists:devices,id',
            'reason' => 'required|string|max:500',
        ]);

        $adminId = auth('admin')->id();
        $devices = Device::whereIn('id', $validated['device_ids'])->get();

        foreach ($devices as $device) {
            $device->block($validated['reason'], $adminId);
        }

        return redirect()->back()->with('success', count($devices) . ' devices have been blocked.');
    }

    /**
     * Bulk unblock devices
     */
    public function bulkUnblock(Request $request)
    {
        $validated = $request->validate([
            'device_ids' => 'required|array',
            'device_ids.*' => 'exists:devices,id',
        ]);

        $devices = Device::whereIn('id', $validated['device_ids'])->get();

        foreach ($devices as $device) {
            $device->unblock();
        }

        return redirect()->back()->with('success', count($devices) . ' devices have been unblocked.');
    }
}

<?php

namespace App\Http\Controllers\Web;

use App\Models\Admin;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminWebController extends Controller
{
    /**
     * Show admin login page
     */
    public function showLoginForm()
    {
        return view('admin.login');
    }

    /**
     * Handle admin login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $admin = Admin::where('email', $credentials['email'])->first();

        if (!$admin || !\Hash::check($credentials['password'], $admin->password)) {
            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ])->withInput($request->only('email'));
        }

        if ($admin->status !== 'active') {
            return back()->withErrors([
                'email' => 'Your account has been deactivated.',
            ]);
        }

        // Store admin info in session
        Session::put('admin_id', $admin->id);
        Session::put('admin_name', $admin->name);
        Session::put('admin_email', $admin->email);
        Session::put('admin_role', $admin->role);

        // Update last login time
        $admin->update(['last_login_at' => now()]);

        return redirect()->route('admin.dashboard')->with('status', 'Login successful!');
    }

    /**
     * Show admin dashboard
     */
    public function dashboard()
    {
        $admin = Admin::find(Session::get('admin_id'));
        
        // Get all needed data for dashboard
        $totalCustomers = \App\Models\User::count();
        $totalRevenue = \App\Models\Transaction::where('status', 'paid')->sum('amount');
        $todayTransactions = \App\Models\Transaction::whereDate('created_at', today())->count();
        $activePackages = \App\Models\Package::where('status', 'active')->count();
        $activeConnections = \App\Models\HotspotConnection::where('is_active', true)->count();
        
        // Revenue breakdown by package tier - calculate from all transactions
        $allTransactions = \App\Models\Transaction::where('status', 'paid')->get();
        
        // Get package data
        $packages = \App\Models\Package::get();
        
        $premiumPackages = $packages->filter(function($p) {
            return stripos($p->name, 'premium') !== false;
        })->pluck('id');
        
        $standardPackages = $packages->filter(function($p) {
            return stripos($p->name, 'standard') !== false;
        })->pluck('id');
        
        $basicPackages = $packages->filter(function($p) {
            return stripos($p->name, 'basic') !== false;
        })->pluck('id');
        
        // Since transactions table doesn't have package_id, we'll calculate based on amount ranges
        // or leave them as 0 for now
        $premiumRevenue = 0;
        $standardRevenue = 0;
        $basicRevenue = 0;
        
        // Recent transactions
        $recentTransactions = \App\Models\Transaction::orderBy('created_at', 'desc')
            ->limit(8)
            ->get();
        
        return view('admin.dashboard', [
            'admin' => $admin,
            'totalCustomers' => $totalCustomers,
            'totalRevenue' => $totalRevenue,
            'todayTransactions' => $todayTransactions,
            'activePackages' => $activePackages,
            'activeConnections' => $activeConnections,
            'premiumRevenue' => $premiumRevenue,
            'standardRevenue' => $standardRevenue,
            'basicRevenue' => $basicRevenue,
            'recentTransactions' => $recentTransactions,
        ]);
    }

    /**
     * Customers management page
     */
    public function customers(Request $request)
    {
        $query = \App\Models\User::query();

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
        }

        $customers = $query->paginate(20);

        return view('admin.customers', ['customers' => $customers]);
    }

    /**
     * View customer details
     */
    public function customerDetails($id)
    {
        $customer = \App\Models\User::findOrFail($id);
        $transactions = \App\Models\Transaction::where('user_id', $id)->paginate(10);

        return view('admin.customer-details', compact('customer', 'transactions'));
    }

    /**
     * Packages management page
     */
    public function packages()
    {
        $packages = \App\Models\Package::paginate(20);
        return view('admin.packages', ['packages' => $packages]);
    }

    /**
     * Create new package page
     */
    public function createPackage()
    {
        return view('admin.packages-create');
    }

    /**
     * Store new package
     */
    public function storePackage(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0.01',
            'data_amount' => 'required|numeric|min:0.5',
            'validity_days' => 'required|integer|min:1',
            'status' => 'required|in:active,inactive',
        ]);

        $validated['created_by'] = Session::get('admin_id');
        \App\Models\Package::create($validated);

        return redirect()->route('admin.packages')->with('success', 'Package created successfully.');
    }

    /**
     * Edit package page
     */
    public function editPackage($id)
    {
        $package = \App\Models\Package::findOrFail($id);
        return view('admin.packages-edit', ['package' => $package]);
    }

    /**
     * Update package
     */
    public function updatePackage(Request $request, $id)
    {
        $package = \App\Models\Package::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0.01',
            'data_amount' => 'required|numeric|min:0.5',
            'validity_days' => 'required|integer|min:1',
            'status' => 'required|in:active,inactive',
        ]);

        $package->update($validated);

        return redirect()->route('admin.packages')->with('success', 'Package updated successfully.');
    }

    /**
     * Delete package
     */
    public function deletePackage($id)
    {
        $package = \App\Models\Package::findOrFail($id);
        $package->delete();

        return redirect()->route('admin.packages')->with('success', 'Package deleted successfully.');
    }

    /**
     * Transactions page
     */
    public function transactions(Request $request)
    {
        $query = \App\Models\Transaction::query();

        if ($request->has('status')) {
            $query->where('status', $request->input('status'));
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.transactions', ['transactions' => $transactions]);
    }

    /**
     * Admin management page (SuperAdmin only)
     */
    public function admins()
    {
        $this->authorizeAdmin('superadmin');

        $admins = Admin::paginate(20);
        return view('admin.admins', ['admins' => $admins]);
    }

    /**
     * Create admin page (SuperAdmin only)
     */
    public function createAdmin()
    {
        $this->authorizeAdmin('superadmin');
        return view('admin.admins-create');
    }

    /**
     * Edit admin page (SuperAdmin only)
     */
    public function editAdmin($id)
    {
        $this->authorizeAdmin('superadmin');
        $admin = Admin::findOrFail($id);
        return view('admin.admins-edit', ['admin' => $admin]);
    }

    /**
     * Store new admin (SuperAdmin only)
     */
    public function storeAdmin(Request $request)
    {
        $this->authorizeAdmin('superadmin');

        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:admins',
            'password' => 'required|string|min:6',
            'role' => 'required|in:superadmin,admin,manager',
        ]);

        $validated['password'] = \Hash::make($validated['password']);
        $validated['status'] = 'active';

        Admin::create($validated);

        return redirect()->route('admin.admins')->with('success', 'Admin created successfully.');
    }

    /**
     * Update admin (SuperAdmin only)
     */
    public function updateAdmin(Request $request, $id)
    {
        $this->authorizeAdmin('superadmin');
        $admin = Admin::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:admins,email,' . $id,
            'role' => 'required|in:superadmin,admin,manager',
        ]);

        $admin->update($validated);

        return redirect()->route('admin.admins')->with('success', 'Admin updated successfully.');
    }

    /**
     * Activity logs page
     */
    public function activities(Request $request)
    {
        $activities = \App\Models\ActivityLog::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.activities', ['activities' => $activities]);
    }

    /**
     * Logout admin
     */
    public function logout()
    {
        Session::flush();
        return redirect()->route('admin.login')->with('status', 'Logged out successfully.');
    }

    /**
     * Hotspot connections monitoring
     */
    public function hotspotConnections()
    {
        $activeConnections = \App\Models\HotspotConnection::where('is_active', true)
            ->with(['user', 'package'])
            ->get()
            ->map(function ($conn) {
                return [
                    'id' => $conn->id,
                    'user_id' => $conn->user_id,
                    'user_name' => $conn->user->name ?? 'Unknown',
                    'user_email' => $conn->user->email ?? 'N/A',
                    'device_name' => $conn->device_name,
                    'ip_address' => $conn->ip_address,
                    'mac_address' => $conn->mac_address,
                    'package_name' => $conn->package->name ?? 'N/A',
                    'data_used_mb' => $conn->data_used ?? 0,
                    'data_remaining_mb' => $conn->data_remaining ?? 0,
                    'connected_at' => $conn->connected_at,
                    'connection_type' => $conn->connection_type ?? 'unknown',
                    'location' => $conn->location ?? 'N/A',
                ];
            });

        $totalDataUsed = \App\Models\HotspotConnection::where('is_active', true)->sum('data_used') ?? 0;

        return view('admin.hotspot', [
            'activeConnections' => $activeConnections,
            'totalDataUsed' => $totalDataUsed,
        ]);
    }

    /**
     * Devices management page
     */
    public function devices(Request $request)
    {
        $query = \App\Models\Device::with('customer', 'blockedByAdmin');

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
     * View device details
     */
    public function deviceDetails($id)
    {
        $device = \App\Models\Device::with('customer', 'blockedByAdmin', 'transactions')->findOrFail($id);
        return view('admin.devices.show', compact('device'));
    }

    /**
     * Block a device
     */
    public function blockDevice(Request $request, $id)
    {
        $device = \App\Models\Device::findOrFail($id);
        
        $validated = $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $device->block($validated['reason'], Session::get('admin_id'));

        return redirect()->back()->with('success', "Device {$device->mac_address} has been blocked.");
    }

    /**
     * Unblock a device
     */
    public function unblockDevice(Request $request, $id)
    {
        $device = \App\Models\Device::findOrFail($id);
        $device->unblock();

        return redirect()->back()->with('success', "Device {$device->mac_address} has been unblocked.");
    }

    /**
     * Revoke device access
     */
    public function revokeDevice(Request $request, $id)
    {
        $device = \App\Models\Device::findOrFail($id);
        
        $validated = $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $device->revoke($validated['reason'], Session::get('admin_id'));

        return redirect()->back()->with('success', "Access revoked for device {$device->mac_address}.");
    }

    /**
     * Delete a device
     */
    public function deleteDevice(Request $request, $id)
    {
        $device = \App\Models\Device::findOrFail($id);
        $macAddress = $device->mac_address;
        $device->delete();

        return redirect()->back()->with('success', "Device $macAddress has been deleted.");
    }

    /**
     * Bulk block devices
     */
    public function bulkBlockDevices(Request $request)
    {
        $validated = $request->validate([
            'device_ids' => 'required|array',
            'device_ids.*' => 'exists:devices,id',
            'reason' => 'required|string|max:500',
        ]);

        $devices = \App\Models\Device::whereIn('id', $validated['device_ids'])->get();

        foreach ($devices as $device) {
            $device->block($validated['reason'], Session::get('admin_id'));
        }

        return redirect()->back()->with('success', count($devices) . ' devices have been blocked.');
    }

    /**
     * Bulk unblock devices
     */
    public function bulkUnblockDevices(Request $request)
    {
        $validated = $request->validate([
            'device_ids' => 'required|array',
            'device_ids.*' => 'exists:devices,id',
        ]);

        $devices = \App\Models\Device::whereIn('id', $validated['device_ids'])->get();

        foreach ($devices as $device) {
            $device->unblock();
        }

        return redirect()->back()->with('success', count($devices) . ' devices have been unblocked.');
    }

    /**
     * Authorize admin role
     */
    protected function authorizeAdmin($requiredRole = null)
    {
        if (!Session::has('admin_id')) {
            abort(401, 'Unauthorized');
        }

        if ($requiredRole && Session::get('admin_role') !== $requiredRole) {
            abort(403, 'Forbidden');
        }
    }
}

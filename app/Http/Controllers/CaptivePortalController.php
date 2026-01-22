<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Transaction;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CaptivePortalController extends Controller
{
    /**
     * Show the captive portal login page with available packages
     */
    public function showPortal(Request $request)
    {
        // Get all packages, ordered by popularity and price
        // Remove soft-deleted packages automatically via model
        $packages = Package::orderBy('is_popular', 'desc')
            ->orderBy('price', 'asc')
            ->get();

        $macAddress = $request->query('mac') ?? request()->ip();
        $customerId = $request->query('customer') ?? null;

        return view('portal.login', [
            'packages' => $packages,
            'macAddress' => $macAddress,
            'customerId' => $customerId,
        ]);
    }

    /**
     * Handle user login/authentication
     */
    public function authenticate(Request $request)
    {
        $validated = $request->validate([
            'phone_number' => ['required', 'regex:/^(\+?255|0)?[67]\d{8}$/'],
            'package_id' => 'required|exists:packages,id',
            'payment_method' => 'required|in:airtel,mpesa,mixx,halopesa',
        ], [
            'phone_number.regex' => 'Please enter a valid Tanzanian phone number.',
            'package_id.exists' => 'Invalid package selected.',
            'payment_method.required' => 'Please select a payment method.',
        ]);

        try {
            // Find or create customer
            $customer = Customer::firstOrCreate(
                ['phone_number' => $validated['phone_number']],
                ['mac_address' => $request->input('mac_address', request()->ip())]
            );

            // Create transaction for the package purchase
            $package = Package::findOrFail($validated['package_id']);
            
            $transaction = Transaction::create([
                'phone' => $validated['phone_number'],
                'package_id' => $validated['package_id'],
                'amount' => $package->price,
                'status' => 'completed',
                'user_id' => auth()->id(),
            ]);

            // Store in session for tracking
            session([
                'hotspot_customer' => [
                    'phone' => $validated['phone_number'],
                    'package_id' => $validated['package_id'],
                    'transaction_id' => $transaction->id,
                    'mac_address' => $request->input('mac_address', request()->ip()),
                    'connected_at' => now(),
                    'expires_at' => now()->addMinutes($package->duration_minutes ?? 60),
                ]
            ]);

            return redirect()->route('portal.success')
                ->with('success', 'Successfully connected! You now have internet access.');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => 'Authentication failed. Please try again.']);
        }
    }

    /**
     * Show success page after authentication
     */
    public function success(Request $request)
    {
        $hotspot = session('hotspot_customer');

        if (!$hotspot) {
            return redirect()->route('portal.login');
        }

        $package = Package::find($hotspot['package_id']);
        $timeRemaining = $hotspot['expires_at'];

        return view('portal.success', [
            'package' => $package,
            'phone' => $hotspot['phone'],
            'expiresAt' => $timeRemaining,
            'macAddress' => $hotspot['mac_address'],
        ]);
    }

    /**
     * Check session status
     */
    public function checkStatus(Request $request)
    {
        $hotspot = session('hotspot_customer');

        if (!$hotspot) {
            return response()->json([
                'authenticated' => false,
                'message' => 'Not authenticated',
            ]);
        }

        $expiresAt = $hotspot['expires_at'];
        $now = now();

        if ($now > $expiresAt) {
            // Session expired
            session()->forget('hotspot_customer');
            return response()->json([
                'authenticated' => false,
                'message' => 'Session expired',
            ]);
        }

        return response()->json([
            'authenticated' => true,
            'phone' => $hotspot['phone'],
            'package_id' => $hotspot['package_id'],
            'expires_at' => $expiresAt,
            'time_remaining' => $expiresAt->diffInSeconds($now),
        ]);
    }

    /**
     * Logout/Disconnect from hotspot
     */
    public function disconnect(Request $request)
    {
        session()->forget('hotspot_customer');

        return redirect()->route('portal.login')
            ->with('info', 'You have been disconnected. Connect again to use the internet.');
    }
}

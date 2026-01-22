# Device Management - Integration Guide

This guide explains how to integrate the device management system with your payment flow and WiFi portal.

## 1. Payment Flow Integration

When a customer successfully completes a payment for a hotspot package:

### Step 1: Capture Device Information

Before creating the transaction, capture device information from the request:

```php
// In your payment controller
$deviceInfo = [
    'mac_address' => $request->input('mac_address'), // Required
    'device_name' => $request->input('device_name'),
    'device_type' => $request->input('device_type'), // smartphone, laptop, tablet, desktop
    'brand' => $request->input('brand'),
    'model' => $request->input('model'),
    'os_type' => $request->input('os_type'), // iOS, Android, Windows, macOS
    'os_version' => $request->input('os_version'),
    'user_agent' => $request->header('User-Agent'),
    'ip_address' => $request->ip(),
];
```

### Step 2: Find or Create Customer

```php
$customer = Customer::firstOrCreate(
    ['phone_number' => $request->phone],
    ['mac_address' => $deviceInfo['mac_address']]
);
```

### Step 3: Create or Update Device Record

```php
$device = Device::updateOrCreate(
    ['mac_address' => $deviceInfo['mac_address']],
    [
        'customer_id' => $customer->id,
        'device_name' => $deviceInfo['device_name'],
        'device_type' => $deviceInfo['device_type'],
        'brand' => $deviceInfo['brand'],
        'model' => $deviceInfo['model'],
        'os_type' => $deviceInfo['os_type'],
        'os_version' => $deviceInfo['os_version'],
        'user_agent' => $deviceInfo['user_agent'],
        'ip_address' => $deviceInfo['ip_address'],
        'status' => 'active',
        'connection_count' => DB::raw('connection_count + 1'),
        'last_connected_at' => now(),
    ]
);
```

### Step 4: Create Transaction with Device Link

```php
$transaction = Transaction::create([
    'phone' => $request->phone,
    'amount' => $package->price,
    'status' => 'paid',
    'device_id' => $device->id,
    'mac_address' => $device->mac_address,
    'external_reference' => $externalReference,
    // ... other fields
]);
```

## 2. Complete Payment Handler Example

```php
<?php

namespace App\Http\Controllers\API;

use App\Models\Transaction;
use App\Models\Package;
use App\Models\Customer;
use App\Models\Device;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function processPayment(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'package_id' => 'required|exists:packages,id',
            'mac_address' => 'required|string',
            'device_name' => 'nullable|string',
            'device_type' => 'nullable|string',
            'brand' => 'nullable|string',
            'model' => 'nullable|string',
            'os_type' => 'nullable|string',
            'os_version' => 'nullable|string',
        ]);

        try {
            $package = Package::findOrFail($request->package_id);
            
            // Capture device information
            $deviceInfo = $request->only([
                'mac_address', 'device_name', 'device_type', 
                'brand', 'model', 'os_type', 'os_version'
            ]);
            $deviceInfo['user_agent'] = $request->header('User-Agent');
            $deviceInfo['ip_address'] = $request->ip();

            // Find or create customer
            $customer = Customer::firstOrCreate(
                ['phone_number' => $request->phone],
                ['mac_address' => $deviceInfo['mac_address']]
            );

            // Create or update device
            $device = Device::updateOrCreate(
                ['mac_address' => $deviceInfo['mac_address']],
                [
                    'customer_id' => $customer->id,
                    'device_name' => $deviceInfo['device_name'],
                    'device_type' => $deviceInfo['device_type'],
                    'brand' => $deviceInfo['brand'],
                    'model' => $deviceInfo['model'],
                    'os_type' => $deviceInfo['os_type'],
                    'os_version' => $deviceInfo['os_version'],
                    'user_agent' => $deviceInfo['user_agent'],
                    'ip_address' => $deviceInfo['ip_address'],
                    'status' => 'active',
                    'connection_count' => \DB::raw('COALESCE(connection_count, 0) + 1'),
                    'last_connected_at' => now(),
                ]
            );

            // Process payment with payment gateway (M-Pesa, etc)
            $paymentResponse = $this->processWithPaymentGateway($request->phone, $package->price);

            if ($paymentResponse['status'] === 'success') {
                // Create transaction record
                $transaction = Transaction::create([
                    'phone' => $request->phone,
                    'amount' => $package->price,
                    'status' => 'paid',
                    'package_id' => $package->id,
                    'device_id' => $device->id,
                    'mac_address' => $device->mac_address,
                    'external_reference' => $paymentResponse['reference'],
                ]);

                // Log activity
                \App\Models\ActivityLog::create([
                    'actor_id' => $customer->id,
                    'actor_type' => 'App\Models\Customer',
                    'action' => 'purchase',
                    'entity_type' => 'Package',
                    'entity_id' => $package->id,
                    'description' => "Purchased {$package->name} for {$package->price} TZS",
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Payment processed successfully',
                    'transaction' => $transaction,
                    'device' => $device,
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment failed',
                    'error' => $paymentResponse['error'],
                ], 400);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error processing payment',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
```

## 3. Captive Portal Integration

### Check Device Status Before Granting Access

```php
<?php

namespace App\Http\Controllers\Portal;

use App\Models\Device;
use Illuminate\Http\Request;

class CaptivePortalController extends Controller
{
    public function redirect(Request $request)
    {
        $macAddress = $request->input('mac_address') ?? $this->getMacFromRequest($request);
        
        // Check device status
        $device = Device::where('mac_address', $macAddress)->first();
        
        if (!$device) {
            // Device not registered, show registration page
            return view('portal.register', ['mac_address' => $macAddress]);
        }

        if ($device->status === 'blocked' || $device->status === 'revoked') {
            // Device is blocked, deny access
            return view('portal.blocked', [
                'device' => $device,
                'reason' => $device->block_reason
            ]);
        }

        if ($device->status === 'active') {
            // Grant access - update last connection
            $device->update([
                'connection_count' => $device->connection_count + 1,
                'last_connected_at' => now(),
                'ip_address' => $request->ip(),
            ]);

            // Redirect to internet
            return redirect('https://www.google.com');
        }

        // Inactive device
        return view('portal.inactive', ['device' => $device]);
    }

    /**
     * Get MAC address from various sources
     */
    private function getMacFromRequest($request)
    {
        // Try header
        if ($mac = $request->header('X-MAC-Address')) {
            return $mac;
        }

        // Try query parameter
        if ($mac = $request->input('mac')) {
            return $mac;
        }

        // Try to get from device via ARP (server-side)
        return null;
    }
}
```

### Blocked Device Template

```blade
@extends('layouts.portal')

@section('content')
<div class="blocked-container">
    <div class="error-icon">🚫</div>
    <h1>Device Access Blocked</h1>
    
    <div class="device-info">
        <p><strong>MAC Address:</strong> {{ $device->mac_address }}</p>
        <p><strong>Device:</strong> {{ $device->brand }} {{ $device->model }}</p>
        <p><strong>Status:</strong> {{ ucfirst($device->status) }}</p>
    </div>

    @if($reason)
        <div class="reason-box">
            <h3>Reason for Block:</h3>
            <p>{{ $reason }}</p>
        </div>
    @endif

    <div class="contact-info">
        <p>If you believe this is an error, please contact support:</p>
        <p><strong>Email:</strong> support@chapchap.tz</p>
        <p><strong>Phone:</strong> +255 XXX XXX XXX</p>
    </div>
</div>
@endsection
```

## 4. Device Status API Endpoint

Create an API endpoint for the portal to check device status:

```php
<?php

namespace App\Http\Controllers\API;

use App\Models\Device;

class DeviceStatusController extends Controller
{
    public function check($macAddress)
    {
        $device = Device::where('mac_address', $macAddress)->first();

        if (!$device) {
            return response()->json([
                'status' => 'unknown',
                'allowed' => false,
                'message' => 'Device not registered'
            ]);
        }

        $allowed = $device->status === 'active';

        return response()->json([
            'status' => $device->status,
            'allowed' => $allowed,
            'message' => $allowed ? 'Access granted' : 'Device blocked or revoked',
            'device' => [
                'mac' => $device->mac_address,
                'name' => $device->device_name,
                'type' => $device->device_type,
            ]
        ]);
    }
}
```

Add route:
```php
Route::get('/api/devices/{mac}/status', 'API\DeviceStatusController@check')->name('api.device.status');
```

## 5. Admin Controls

### Blocking a Device

Admin navigates to `/admin/devices/{id}` and clicks "Block Device":

```
Form Data:
- reason: "Suspicious activity detected on account"

POST /admin/devices/{id}/block
- Device status changes to 'blocked'
- blocked_by admin ID recorded
- blocked_at timestamp recorded
- Audit trail logged
```

### Revoking Access

```
POST /admin/devices/{id}/revoke
- Device status changes to 'revoked'
- Cannot be undone (permanent)
- All future connection attempts denied
```

### Unblocking

```
POST /admin/devices/{id}/unblock
- Device status changes back to 'active'
- Customer can use hotspot again
- Audit trail logged
```

## 6. Frontend (Portal Page) Integration

Collect device info from user's browser:

```javascript
function getDeviceInfo() {
    return {
        mac_address: getMacAddress(),
        device_name: getDeviceName(),
        device_type: getDeviceType(),
        brand: getBrand(),
        model: getModel(),
        os_type: getOSType(),
        os_version: getOSVersion(),
    };
}

function getMacAddress() {
    // Request permission and get MAC from system
    // This varies by OS/browser
    return navigator.hardwareConcurrency ? 'method-specific' : null;
}

function getDeviceType() {
    if (/mobile|android|iphone/i.test(navigator.userAgent)) return 'smartphone';
    if (/tablet/i.test(navigator.userAgent)) return 'tablet';
    if (/windows|mac|linux/i.test(navigator.userAgent)) return 'laptop';
    return 'desktop';
}

function getOSType() {
    if (/mac/i.test(navigator.userAgent)) return 'macOS';
    if (/windows/i.test(navigator.userAgent)) return 'Windows';
    if (/linux/i.test(navigator.userAgent)) return 'Linux';
    if (/iphone|ipad/i.test(navigator.userAgent)) return 'iOS';
    if (/android/i.test(navigator.userAgent)) return 'Android';
    return 'Unknown';
}
```

## Summary

The device management system now:
1. ✅ Tracks device MAC addresses and specifications
2. ✅ Associates devices with customers
3. ✅ Links transactions to devices
4. ✅ Provides admin controls for blocking/revoking
5. ✅ Maintains audit trail of all actions
6. ✅ Displays comprehensive device information in admin panel

Next implementation steps:
- Integrate with payment flow to capture device info
- Add MAC check to captive portal
- Create device status checking API
- Implement portal blocking pages
- Add device registration flow

<?php

use App\Http\Controllers\Web\AdminWebController;
use App\Http\Controllers\CaptivePortalController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned the "web" middleware group. Make something great!
|
*/

// Captive Portal Routes (Public - No Authentication)
Route::prefix('portal')->group(function () {
    Route::get('/', [CaptivePortalController::class, 'showPortal'])->name('portal.login');
    Route::get('', [CaptivePortalController::class, 'showPortal'])->name('portal.login.slash');
    Route::post('/authenticate', [CaptivePortalController::class, 'authenticate'])->name('portal.authenticate');
    Route::get('/success', [CaptivePortalController::class, 'success'])->name('portal.success');
    Route::post('/disconnect', [CaptivePortalController::class, 'disconnect'])->name('portal.disconnect');
    Route::get('/check-status', [CaptivePortalController::class, 'checkStatus'])->name('portal.check-status');
});

// Redirect the root URL to the captive portal
Route::get('/', function () {
    return redirect()->route('portal.login');
});

// Admin Login Routes (Public)
Route::get('/admin/login', [AdminWebController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminWebController::class, 'login'])->name('admin.login.submit');

// Admin Root - Redirect to dashboard or login
Route::get('/admin', function () {
    if (session()->has('admin_id')) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('admin.login');
})->name('admin.root');

Route::get('/admin/', function () {
    if (session()->has('admin_id')) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('admin.login');
});

// Admin Protected Routes
Route::middleware('admin.web')->group(function () {
    Route::get('/admin/dashboard', [AdminWebController::class, 'dashboard'])->name('admin.dashboard');
    
    // Customers
    Route::get('/admin/customers', [AdminWebController::class, 'customers'])->name('admin.customers');
    Route::get('/admin/customers/{id}', [AdminWebController::class, 'customerDetails'])->name('admin.customer-details');
    
    // Packages
    Route::get('/admin/packages', [AdminWebController::class, 'packages'])->name('admin.packages');
    Route::get('/admin/packages/create', [AdminWebController::class, 'createPackage'])->name('admin.packages.create');
    Route::post('/admin/packages', [AdminWebController::class, 'storePackage'])->name('admin.packages.store');
    Route::get('/admin/packages/{id}/edit', [AdminWebController::class, 'editPackage'])->name('admin.packages.edit');
    Route::put('/admin/packages/{id}', [AdminWebController::class, 'updatePackage'])->name('admin.packages.update');
    Route::delete('/admin/packages/{id}', [AdminWebController::class, 'deletePackage'])->name('admin.packages.destroy');
    
    // Transactions
    Route::get('/admin/transactions', [AdminWebController::class, 'transactions'])->name('admin.transactions');
    
    // Activities
    Route::get('/admin/activities', [AdminWebController::class, 'activities'])->name('admin.activities');
    
    // Hotspot Connections
    Route::get('/admin/hotspot', [AdminWebController::class, 'hotspotConnections'])->name('admin.hotspot');
    
    // Devices
    Route::get('/admin/devices', [AdminWebController::class, 'devices'])->name('admin.devices.index');
    Route::get('/admin/devices/{id}', [AdminWebController::class, 'deviceDetails'])->name('admin.devices.show');
    Route::post('/admin/devices/{id}/block', [AdminWebController::class, 'blockDevice'])->name('admin.devices.block');
    Route::post('/admin/devices/{id}/unblock', [AdminWebController::class, 'unblockDevice'])->name('admin.devices.unblock');
    Route::post('/admin/devices/{id}/revoke', [AdminWebController::class, 'revokeDevice'])->name('admin.devices.revoke');
    Route::delete('/admin/devices/{id}', [AdminWebController::class, 'deleteDevice'])->name('admin.devices.destroy');
    Route::post('/admin/devices/bulk/block', [AdminWebController::class, 'bulkBlockDevices'])->name('admin.devices.bulk-block');
    Route::post('/admin/devices/bulk/unblock', [AdminWebController::class, 'bulkUnblockDevices'])->name('admin.devices.bulk-unblock');
    
    // Admin Management (SuperAdmin only)
    Route::get('/admin/admins', [AdminWebController::class, 'admins'])->name('admin.admins');
    Route::get('/admin/admins/create', [AdminWebController::class, 'createAdmin'])->name('admin.admins.create');
    Route::post('/admin/admins', [AdminWebController::class, 'storeAdmin'])->name('admin.admins.store');
    Route::get('/admin/admins/{id}/edit', [AdminWebController::class, 'editAdmin'])->name('admin.admins.edit');
    Route::put('/admin/admins/{id}', [AdminWebController::class, 'updateAdmin'])->name('admin.admins.update');
    
    // Logout
    Route::post('/admin/logout', [AdminWebController::class, 'logout'])->name('admin.logout');
});


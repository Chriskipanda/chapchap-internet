<?php

use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\AdminManagementController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\Auth\RegisterController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\DeviceController;
use Illuminate\Support\Facades\Route;

// Admin Authentication Routes (Public)
Route::prefix('admin')->group(function () {
    Route::post('/login', [LoginController::class, 'login'])->name('admin.login');
    Route::post('/register', [RegisterController::class, 'register'])->name('admin.register');
});

// Protected Admin Routes
Route::middleware(['auth:sanctum'])->prefix('admin')->group(function () {
    // Auth Routes
    Route::post('/logout', [LoginController::class, 'logout'])->name('admin.logout');
    Route::get('/me', [LoginController::class, 'getCurrentAdmin'])->name('admin.current');

    // Dashboard Routes
    Route::get('/dashboard/overview', [DashboardController::class, 'overview'])->name('admin.dashboard.overview');
    Route::get('/dashboard/revenue', [DashboardController::class, 'revenueStats'])->name('admin.dashboard.revenue');
    Route::get('/dashboard/transactions', [DashboardController::class, 'transactionStats'])->name('admin.dashboard.transactions');
    Route::get('/dashboard/customers', [DashboardController::class, 'customerGrowth'])->name('admin.dashboard.customers');
    Route::get('/dashboard/top-customers', [DashboardController::class, 'topCustomers'])->name('admin.dashboard.top-customers');

    // Activity Logs Routes
    Route::prefix('activities')->group(function () {
        Route::get('/', [ActivityController::class, 'index'])->name('admin.activities.index');
        Route::get('/summary', [ActivityController::class, 'summary'])->name('admin.activities.summary');
        Route::get('/actor', [ActivityController::class, 'actorActivities'])->name('admin.activities.actor');
        Route::get('/{id}', [ActivityController::class, 'show'])->name('admin.activities.show');
        Route::get('/export', [ActivityController::class, 'export'])->name('admin.activities.export');
    });

    // Customer Routes
    Route::prefix('customers')->group(function () {
        Route::get('/', [CustomerController::class, 'index'])->name('admin.customers.index');
        Route::get('/search', [CustomerController::class, 'search'])->name('admin.customers.search');
        Route::get('/analytics', [CustomerController::class, 'analytics'])->name('admin.customers.analytics');
        Route::get('/export', [CustomerController::class, 'export'])->name('admin.customers.export');
        Route::get('/{id}', [CustomerController::class, 'show'])->name('admin.customers.show');
    });

    // Transaction Routes
    Route::prefix('transactions')->group(function () {
        Route::get('/', [TransactionController::class, 'index'])->name('admin.transactions.index');
        Route::get('/stats', [TransactionController::class, 'statistics'])->name('admin.transactions.stats');
        Route::get('/by-phone', [TransactionController::class, 'byPhone'])->name('admin.transactions.by-phone');
        Route::get('/export', [TransactionController::class, 'export'])->name('admin.transactions.export');
        Route::get('/{id}', [TransactionController::class, 'show'])->name('admin.transactions.show');
        Route::patch('/{id}/status', [TransactionController::class, 'updateStatus'])->name('admin.transactions.update-status');
    });

    // Hotspot Connection Routes (Admin monitoring)
    Route::prefix('hotspot')->group(function () {
        Route::get('/active', [\App\Http\Controllers\API\HotspotConnectionController::class, 'getActiveConnections'])->name('admin.hotspot.active');
        Route::get('/user/{userId}', [\App\Http\Controllers\API\HotspotConnectionController::class, 'getUserConnections'])->name('admin.hotspot.user');
    });

    // Device Management Routes
    Route::prefix('devices')->group(function () {
        Route::get('/', [DeviceController::class, 'index'])->name('admin.devices.index');
        Route::get('/{id}', [DeviceController::class, 'show'])->name('admin.devices.show');
        Route::post('/{id}/block', [DeviceController::class, 'block'])->name('admin.devices.block');
        Route::post('/{id}/revoke', [DeviceController::class, 'revoke'])->name('admin.devices.revoke');
        Route::post('/{id}/unblock', [DeviceController::class, 'unblock'])->name('admin.devices.unblock');
        Route::delete('/{id}', [DeviceController::class, 'destroy'])->name('admin.devices.destroy');
        Route::post('/bulk/block', [DeviceController::class, 'bulkBlock'])->name('admin.devices.bulk-block');
        Route::post('/bulk/unblock', [DeviceController::class, 'bulkUnblock'])->name('admin.devices.bulk-unblock');
    });

    // Admin Management Routes (SuperAdmin only)
    Route::middleware('superadmin')->prefix('admins')->group(function () {
        Route::get('/', [AdminManagementController::class, 'index'])->name('admin.admins.index');
        Route::post('/', [AdminManagementController::class, 'store'])->name('admin.admins.store');
        Route::get('/{id}', [AdminManagementController::class, 'show'])->name('admin.admins.show');
        Route::put('/{id}', [AdminManagementController::class, 'update'])->name('admin.admins.update');
        Route::post('/{id}/change-password', [AdminManagementController::class, 'changePassword'])->name('admin.admins.change-password');
        Route::post('/{id}/suspend', [AdminManagementController::class, 'suspend'])->name('admin.admins.suspend');
        Route::post('/{id}/activate', [AdminManagementController::class, 'activate'])->name('admin.admins.activate');
        Route::get('/{id}/login-history', [AdminManagementController::class, 'loginHistory'])->name('admin.admins.login-history');
    });
});

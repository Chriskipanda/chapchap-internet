<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\HotspotConnectionController;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

// Public Routes (No authentication required)
Route::prefix('public')->group(function () {
    // Get all available packages
    Route::get('/packages', [\App\Http\Controllers\API\PublicController::class, 'getPackages']);
});

// Hotspot Connection Routes (Authenticated Users)
Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('hotspot')->group(function () {
        Route::post('/connect', [HotspotConnectionController::class, 'connect']);
        Route::post('/disconnect', [HotspotConnectionController::class, 'disconnect']);
        Route::get('/status', [HotspotConnectionController::class, 'status']);
        Route::post('/update-data-usage', [HotspotConnectionController::class, 'updateDataUsage']);
        Route::get('/history', [HotspotConnectionController::class, 'history']);
    });
});

// Include admin routes
require __DIR__.'/admin.php';

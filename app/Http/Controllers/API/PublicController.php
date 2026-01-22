<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\JsonResponse;

class PublicController extends Controller
{
    /**
     * Get all available packages
     * 
     * @return JsonResponse
     */
    public function getPackages(): JsonResponse
    {
        try {
            $packages = Package::where('active', true)
                ->orderBy('duration_minutes', 'asc')
                ->get()
                ->map(function ($package) {
                    return [
                        'id' => $package->id,
                        'name' => $package->name,
                        'price' => $package->price,
                        'price_formatted' => number_format($package->price) . ' TZS',
                        'duration' => $package->duration_label,
                        'duration_minutes' => $package->duration_minutes,
                        'speed' => $package->speed_label,
                        'speed_mbps' => $package->speed_mbps,
                        'is_popular' => $package->is_popular,
                        'icon' => $package->icon,
                        'color' => $package->color ?? '#6D28D9',
                        'gradient' => [
                            $package->gradient_from ?? '#9333EA',
                            $package->gradient_to ?? '#6D28D9'
                        ]
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $packages,
                'count' => $packages->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch packages',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

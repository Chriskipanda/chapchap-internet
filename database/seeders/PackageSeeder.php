<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Delete existing packages (without truncate to avoid FK constraint issues)
        Package::query()->delete();

        // Create sample packages
        Package::create([
            'name' => '30 Minutes - 5Mbps',
            'description' => 'Quick internet access for browsing and messaging',
            'price' => 2000,
            'data_amount' => 'Unlimited',
            'validity_days' => 1,
            'duration_minutes' => 30,
            'duration_label' => '30 Minutes',
            'speed_mbps' => 5,
            'speed_label' => '5 Mbps',
            'is_popular' => false,
            'status' => 'active',
        ]);

        Package::create([
            'name' => '1 Hour - 10Mbps',
            'description' => 'Perfect for casual browsing and video streaming',
            'price' => 3500,
            'data_amount' => 'Unlimited',
            'validity_days' => 1,
            'duration_minutes' => 60,
            'duration_label' => '1 Hour',
            'speed_mbps' => 10,
            'speed_label' => '10 Mbps',
            'is_popular' => true,
            'status' => 'active',
        ]);

        Package::create([
            'name' => '2 Hours - 15Mbps',
            'description' => 'Best for extended usage and HD streaming',
            'price' => 6000,
            'data_amount' => 'Unlimited',
            'validity_days' => 1,
            'duration_minutes' => 120,
            'duration_label' => '2 Hours',
            'speed_mbps' => 15,
            'speed_label' => '15 Mbps',
            'is_popular' => false,
            'status' => 'active',
        ]);

        Package::create([
            'name' => '4 Hours - 20Mbps',
            'description' => 'Ideal for work and entertainment',
            'price' => 10000,
            'data_amount' => 'Unlimited',
            'validity_days' => 1,
            'duration_minutes' => 240,
            'duration_label' => '4 Hours',
            'speed_mbps' => 20,
            'speed_label' => '20 Mbps',
            'is_popular' => true,
            'status' => 'active',
        ]);

        Package::create([
            'name' => 'Full Day - 25Mbps',
            'description' => 'Unlimited internet for the whole day',
            'price' => 15000,
            'data_amount' => 'Unlimited',
            'validity_days' => 1,
            'duration_minutes' => 1440,
            'duration_label' => '24 Hours',
            'speed_mbps' => 25,
            'speed_label' => '25 Mbps',
            'is_popular' => true,
            'status' => 'active',
        ]);
    }
}

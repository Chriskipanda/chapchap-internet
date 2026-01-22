<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a superadmin account
        Admin::firstOrCreate(
            ['email' => 'admin@chapchap.local'],
            [
                'name' => 'Admin User',
                'phone' => '+255765754129',
                'password' => Hash::make('password123'),
                'role' => 'superadmin',
                'status' => 'active',
                'permissions' => [
                    'manage_admins',
                    'view_reports',
                    'manage_customers',
                    'manage_transactions',
                    'manage_routers',
                    'view_audit_logs',
                    'manage_settings',
                ],
            ]
        );

        // Create a manager account
        Admin::firstOrCreate(
            ['email' => 'manager@chapchap.local'],
            [
                'name' => 'Manager Account',
                'phone' => '+254712345679',
                'password' => Hash::make('password123'),
                'role' => 'manager',
                'status' => 'active',
                'permissions' => [
                    'view_reports',
                    'manage_customers',
                    'view_transactions',
                    'view_audit_logs',
                ],
            ]
        );

        $this->command->info('Admin accounts seeded successfully!');
        $this->command->line('✅ Superadmin: admin@chapchap.local / password123');
        $this->command->line('✅ Manager: manager@chapchap.local / password123');
        $this->command->warn('⚠️  Change default passwords in production!');
    }
}

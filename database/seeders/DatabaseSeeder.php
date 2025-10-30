<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create branches
        \App\Models\Branch::create([
            'code' => 'HO',
            'name' => 'Head Office',
            'address' => 'Jl. Sudirman No. 1, Jakarta',
            'phone' => '021-12345678',
            'email' => 'ho@company.com',
            'manager_name' => 'Manager HO'
        ]);

        \App\Models\Branch::create([
            'code' => 'JKT',
            'name' => 'Jakarta Branch',
            'address' => 'Jl. Thamrin No. 10, Jakarta',
            'phone' => '021-87654321',
            'email' => 'jakarta@company.com',
            'manager_name' => 'Manager Jakarta'
        ]);

        // Create admin user
        \App\Models\User::create([
            'employee_id' => 'ADM001',
            'name' => 'Administrator',
            'email' => 'admin@company.com',
            'phone' => '081234567890',
            'role' => 'admin',
            'branch_id' => 1,
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
            'phone_verified_at' => now(),
            'notification_enabled' => true,
            'notification_new_request' => true,
            'notification_approval_needed' => true,
            'notification_status_update' => true,
        ]);

        // Create configurations
        $configs = [
            ['key' => 'company_name', 'value' => 'PT. Test Drive Company', 'description' => 'Nama perusahaan'],
            ['key' => 'company_logo', 'value' => '', 'description' => 'Logo perusahaan'],
            ['key' => 'waha_api_url', 'value' => 'http://localhost:3000', 'description' => 'WAHA API URL'],
            ['key' => 'waha_session', 'value' => 'default', 'description' => 'WAHA Session Name'],
            ['key' => 'waha_api_key', 'value' => '', 'description' => 'WAHA API Key'],
            ['key' => 'notification_enabled', 'value' => 'true', 'description' => 'Enable WhatsApp notifications', 'type' => 'boolean'],
        ];

        foreach ($configs as $config) {
            \App\Models\Configuration::create($config);
        }

        // Call other seeders
        $this->call([
            VehicleSeeder::class,
            UserSeeder::class,
            NotificationTemplateSeeder::class,
        ]);
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'username' => 'holding',
                'employee_id' => 'HLD001',
                'name' => 'Manager Holding',
                'email' => 'holding@company.com',
                'phone' => '081234567891',
                'role' => 'holding',
                'branch_id' => 1,
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
                'phone_verified_at' => now(),
                'notification_enabled' => true,
                'notification_new_request' => false,
                'notification_approval_needed' => true,
                'notification_status_update' => true,
            ],
            [
                'username' => 'branch.manager',
                'employee_id' => 'BM001',
                'name' => 'Kepala Cabang Jakarta',
                'email' => 'branch.manager@company.com',
                'phone' => '081234567892',
                'role' => 'branch_manager',
                'branch_id' => 2,
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
                'phone_verified_at' => now(),
                'notification_enabled' => true,
                'notification_new_request' => true,
                'notification_approval_needed' => true,
                'notification_status_update' => true,
            ],
            [
                'username' => 'ga',
                'employee_id' => 'GA001',
                'name' => 'Staff GA Jakarta',
                'email' => 'ga@company.com',
                'phone' => '081234567893',
                'role' => 'ga',
                'branch_id' => 2,
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
                'phone_verified_at' => now(),
                'notification_enabled' => true,
                'notification_new_request' => true,
                'notification_approval_needed' => true,
                'notification_status_update' => false,
            ],
            [
                'username' => 'user',
                'employee_id' => 'USR001',
                'name' => 'User Cabang Jakarta',
                'email' => 'user@company.com',
                'phone' => '081234567894',
                'role' => 'user',
                'branch_id' => 2,
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
                'phone_verified_at' => now(),
                'notification_enabled' => true,
                'notification_new_request' => false,
                'notification_approval_needed' => false,
                'notification_status_update' => true,
            ],
        ];

        foreach ($users as $userData) {
            User::create($userData);
        }
    }
}

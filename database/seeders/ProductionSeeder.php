<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Branch;
use App\Models\Configuration;

class ProductionSeeder extends Seeder
{
    /**
     * Seed the application's database for production (excluding users).
     */
    public function run(): void
    {
        $this->command->info('🌱 Starting production seeding (excluding users)...');

        // Create branches if not exists
        $this->seedBranches();

        // Call specific seeders (excluding UserSeeder)
        $this->call([
            SystemConfigurationSeeder::class,
            MenuPermissionSeeder::class,
            VehicleSeeder::class,
            VehiclePhotoSeeder::class,
            NotificationTemplateSeeder::class,
            LoanRequestSeeder::class,
        ]);

        $this->command->info('✅ Production seeding completed successfully!');
    }

    /**
     * Seed branches data
     */
    private function seedBranches()
    {
        $this->command->info('📍 Seeding branches...');

        $branches = [
            [
                'code' => 'HO',
                'name' => 'Head Office',
                'address' => 'Jl. Sudirman No. 1, Jakarta Pusat',
                'phone' => '021-12345678',
                'email' => 'ho@gamassuzukitrada.com',
                'manager_name' => 'Manager Head Office'
            ],
            [
                'code' => 'JKT01',
                'name' => 'Jakarta Pusat',
                'address' => 'Jl. Thamrin No. 10, Jakarta Pusat',
                'phone' => '021-87654321',
                'email' => 'jakarta@gamassuzukitrada.com',
                'manager_name' => 'Manager Jakarta Pusat'
            ],
            [
                'code' => 'JKT02',
                'name' => 'Jakarta Selatan',
                'address' => 'Jl. Sudirman No. 25, Jakarta Selatan',
                'phone' => '021-11223344',
                'email' => 'jaksel@gamassuzukitrada.com',
                'manager_name' => 'Manager Jakarta Selatan'
            ],
            [
                'code' => 'JKT03',
                'name' => 'Jakarta Barat',
                'address' => 'Jl. Puri Indah No. 15, Jakarta Barat',
                'phone' => '021-55667788',
                'email' => 'jakbar@gamassuzukitrada.com',
                'manager_name' => 'Manager Jakarta Barat'
            ],
            [
                'code' => 'JKT04',
                'name' => 'Jakarta Utara',
                'address' => 'Jl. Kelapa Gading No. 20, Jakarta Utara',
                'phone' => '021-99887766',
                'email' => 'jakut@gamassuzukitrada.com',
                'manager_name' => 'Manager Jakarta Utara'
            ],
            [
                'code' => 'JKT05',
                'name' => 'Jakarta Timur',
                'address' => 'Jl. Cakung No. 30, Jakarta Timur',
                'phone' => '021-44556677',
                'email' => 'jaktim@gamassuzukitrada.com',
                'manager_name' => 'Manager Jakarta Timur'
            ],
            [
                'code' => 'BDG01',
                'name' => 'Bandung',
                'address' => 'Jl. Asia Afrika No. 5, Bandung',
                'phone' => '022-12345678',
                'email' => 'bandung@gamassuzukitrada.com',
                'manager_name' => 'Manager Bandung'
            ],
            [
                'code' => 'SBY01',
                'name' => 'Surabaya',
                'address' => 'Jl. Pemuda No. 12, Surabaya',
                'phone' => '031-12345678',
                'email' => 'surabaya@gamassuzukitrada.com',
                'manager_name' => 'Manager Surabaya'
            ],
            [
                'code' => 'MDN01',
                'name' => 'Medan',
                'address' => 'Jl. Gatot Subroto No. 8, Medan',
                'phone' => '061-12345678',
                'email' => 'medan@gamassuzukitrada.com',
                'manager_name' => 'Manager Medan'
            ],
            [
                'code' => 'DPS01',
                'name' => 'Denpasar',
                'address' => 'Jl. Gajah Mada No. 18, Denpasar',
                'phone' => '0361-12345678',
                'email' => 'denpasar@gamassuzukitrada.com',
                'manager_name' => 'Manager Denpasar'
            ]
        ];

        foreach ($branches as $branchData) {
            Branch::updateOrCreate(
                ['code' => $branchData['code']],
                $branchData
            );
        }

        $this->command->info('   ✅ ' . count($branches) . ' branches seeded');
    }
}

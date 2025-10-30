<?php

namespace Database\Seeders;

use App\Models\Vehicle;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vehicles = [
            [
                'vehicle_type' => 'Toyota Avanza',
                'license_plate' => 'B 1234 ABC',
                'chassis_number' => 'MHKA1BA1HKK123456',
                'engine_number' => '3SZ-VE123456',
                'color' => 'Putih',
                'branch_id' => 1, // Head Office
                'description' => 'Kendaraan untuk test drive pelanggan',
                'status' => 'available',
            ],
            [
                'vehicle_type' => 'Honda Brio',
                'license_plate' => 'B 5678 DEF',
                'chassis_number' => 'MHKA2BA2HKK789012',
                'engine_number' => 'L15A7789012',
                'color' => 'Merah',
                'branch_id' => 1, // Head Office
                'description' => 'Kendaraan untuk test drive pelanggan',
                'status' => 'available',
            ],
            [
                'vehicle_type' => 'Daihatsu Xenia',
                'license_plate' => 'B 9012 GHI',
                'chassis_number' => 'MHKA3BA3HKK345678',
                'engine_number' => 'K3-VE345678',
                'color' => 'Silver',
                'branch_id' => 2, // Jakarta Branch
                'description' => 'Kendaraan untuk test drive pelanggan',
                'status' => 'available',
            ],
            [
                'vehicle_type' => 'Suzuki Ertiga',
                'license_plate' => 'B 3456 JKL',
                'chassis_number' => 'MHKA4BA4HKK901234',
                'engine_number' => 'K15B901234',
                'color' => 'Hitam',
                'branch_id' => 2, // Jakarta Branch
                'description' => 'Kendaraan untuk test drive pelanggan',
                'status' => 'maintenance',
            ],
        ];

        foreach ($vehicles as $vehicle) {
            Vehicle::updateOrCreate(
                ['license_plate' => $vehicle['license_plate']],
                $vehicle
            );
        }
    }
}

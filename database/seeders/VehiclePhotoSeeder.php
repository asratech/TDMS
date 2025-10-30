<?php

namespace Database\Seeders;

use App\Models\Vehicle;
use App\Models\VehiclePhoto;
use Illuminate\Database\Seeder;

class VehiclePhotoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vehicles = Vehicle::all();

        if ($vehicles->isEmpty()) {
            $this->command->warn('No vehicles found. Please run VehicleSeeder first.');
            return;
        }

        // Since the existing table is designed for loan photos,
        // we'll just create a simple message for now
        $this->command->info('Vehicle photos table exists but is designed for loan request photos.');
        $this->command->info('For vehicle gallery photos, consider creating a separate table or modifying the existing structure.');
        $this->command->info('Current table supports photo_type: front, left, right, back, speedometer');
        $this->command->info('Current table supports stage: before_loan, after_return');

        // For now, let's just ensure the vehicles table has the photo relationship
        $this->command->info('Vehicle model updated with photo relationships.');
    }
}

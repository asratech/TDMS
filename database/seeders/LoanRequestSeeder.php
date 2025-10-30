<?php

namespace Database\Seeders;

use App\Models\LoanRequest;
use App\Models\Vehicle;
use App\Models\User;
use App\Models\Branch;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class LoanRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vehicles = Vehicle::all();
        $users = User::where('role', '!=', 'admin')->get();
        $branches = Branch::all();

        if ($vehicles->isEmpty() || $users->isEmpty() || $branches->isEmpty()) {
            $this->command->warn('Please run VehicleSeeder, UserSeeder, and BranchSeeder first');
            return;
        }

        $statuses = ['pending', 'approved', 'borrowed', 'returned', 'rejected'];
        $purposes = [
            'Kunjungan ke dealer',
            'Meeting dengan klien',
            'Survey lokasi',
            'Antar dokumen penting',
            'Kunjungan ke cabang lain',
            'Perjalanan dinas',
            'Test drive dengan customer',
            'Pengantaran unit',
            'Inspeksi kendaraan',
            'Training karyawan'
        ];

        for ($i = 1; $i <= 50; $i++) {
            $user = $users->random();
            $vehicle = $vehicles->random();
            $branch = $branches->random();

            // Random date within last 3 months
            $loanDate = Carbon::now()->subDays(rand(1, 90));
            $returnDate = $loanDate->copy()->addDays(rand(1, 7));

            $transactionNumber = 'TRX' . str_pad($i, 6, '0', STR_PAD_LEFT);

            LoanRequest::updateOrCreate(
                ['transaction_number' => $transactionNumber],
                [
                    'user_id' => $user->id,
                    'vehicle_id' => $vehicle->id,
                    'branch_id' => $branch->id,
                    'borrower_name' => $user->name,
                    'employee_id' => $user->employee_id,
                    'phone' => $user->phone,
                    'loan_date' => $loanDate,
                    'return_date' => $returnDate,
                    'purpose' => $purposes[array_rand($purposes)],
                    'status' => $statuses[array_rand($statuses)],
                    'initial_km' => rand(10000, 50000),
                    'notes' => 'Sample loan request for testing',
                    'created_at' => $loanDate,
                    'updated_at' => $loanDate,
                ]
            );
        }

        $this->command->info('Created 50 sample loan requests');
    }
}

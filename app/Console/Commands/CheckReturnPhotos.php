<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\LoanReturn;
use App\Models\VehiclePhoto;
use App\Models\LoanRequest;

class CheckReturnPhotos extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check:return-photos';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check return photos data in database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking return photos data...');
        
        // Check loan_returns table
        $loanReturnsCount = LoanReturn::count();
        $this->info("Total loan returns: {$loanReturnsCount}");
        
        if ($loanReturnsCount > 0) {
            $this->info("\nLoan Returns:");
            LoanReturn::with('loanRequest.vehicle')->get()->each(function ($return) {
                $vehiclePlate = $return->loanRequest->vehicle->license_plate ?? 'N/A';
                $this->line("ID: {$return->id}, Loan Request: {$return->loan_request_id}, Vehicle: {$vehiclePlate}");
            });
        }
        
        // Check vehicle_photos with loan_return_id
        $returnPhotosCount = VehiclePhoto::whereNotNull('loan_return_id')->count();
        $this->info("\nTotal return photos (with loan_return_id): {$returnPhotosCount}");
        
        if ($returnPhotosCount > 0) {
            $this->info("\nReturn Photos:");
            VehiclePhoto::whereNotNull('loan_return_id')->get()->each(function ($photo) {
                $this->line("ID: {$photo->id}, Loan Return ID: {$photo->loan_return_id}, Type: {$photo->photo_type}, Stage: {$photo->stage}");
            });
        }
        
        // Check old format photos (after_return with loan_request_id)
        $oldFormatPhotos = VehiclePhoto::where('stage', 'after_return')
            ->whereNull('loan_return_id')
            ->whereNotNull('loan_request_id')
            ->count();
        $this->info("\nOld format return photos (with loan_request_id only): {$oldFormatPhotos}");
        
        // Check loan requests with returned status
        $returnedLoans = LoanRequest::where('status', 'returned')->count();
        $this->info("\nTotal returned loan requests: {$returnedLoans}");
        
        $this->info("\nCheck completed!");
    }
}

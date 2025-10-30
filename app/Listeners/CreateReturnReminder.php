<?php

namespace App\Listeners;

use App\Events\VehicleBorrowed;
use App\Models\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Carbon\Carbon;

class CreateReturnReminder implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(VehicleBorrowed $event): void
    {
        $loanRequest = $event->loanRequest;

        // Create return reminder notification 1 day before return date
        $returnDate = Carbon::parse($loanRequest->return_date);
        $reminderDate = $returnDate->subDay();

        // Only create reminder if return date is more than 1 day from now
        if ($reminderDate->isFuture()) {
            Notification::createReturnReminder($loanRequest, 1);
        }

        // Create another reminder on the return date itself
        if ($returnDate->isFuture()) {
            Notification::create([
                'user_id' => $loanRequest->user_id,
                'loan_request_id' => $loanRequest->id,
                'type' => 'return_reminder',
                'title' => 'Hari Terakhir Pengembalian Kendaraan',
                'message' => "Hari ini adalah hari terakhir untuk mengembalikan kendaraan {$loanRequest->vehicle->vehicle_type} ({$loanRequest->vehicle->license_plate}). Harap segera kembalikan kendaraan.",
                'data' => [
                    'days_before' => 0,
                    'vehicle_type' => $loanRequest->vehicle->vehicle_type,
                    'license_plate' => $loanRequest->vehicle->license_plate,
                    'return_date' => $loanRequest->return_date->format('Y-m-d'),
                    'transaction_number' => $loanRequest->transaction_number
                ],
                'priority' => 'high',
                'scheduled_at' => $returnDate
            ]);
        }
    }
}

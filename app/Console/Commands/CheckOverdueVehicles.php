<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\LoanRequest;
use App\Models\Notification;
use Carbon\Carbon;

class CheckOverdueVehicles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'vehicles:check-overdue {--send-notifications : Send notifications via WhatsApp/Email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for overdue vehicle returns and create notifications';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for overdue vehicles...');

        // Get all borrowed vehicles that are overdue
        $overdueLoans = LoanRequest::with(['user', 'vehicle', 'branch'])
            ->where('status', 'borrowed')
            ->where('return_date', '<', now()->toDateString())
            ->get();

        if ($overdueLoans->isEmpty()) {
            $this->info('No overdue vehicles found.');
            return 0;
        }

        $this->info("Found {$overdueLoans->count()} overdue vehicles.");

        $notificationsCreated = 0;
        $notificationsSent = 0;

        foreach ($overdueLoans as $loan) {
            $daysOverdue = now()->diffInDays($loan->return_date);

            // Check if we already sent a notification for this loan today
            $existingNotification = Notification::where('loan_request_id', $loan->id)
                ->where('type', 'overdue_reminder')
                ->whereDate('created_at', now()->toDateString())
                ->first();

            if (!$existingNotification) {
                // Create notification
                $notification = Notification::createOverdueReminder($loan, $daysOverdue);
                $notificationsCreated++;

                $this->line("Created notification for loan #{$loan->transaction_number} - {$daysOverdue} days overdue");

                // Send notification if option is enabled
                if ($this->option('send-notifications')) {
                    $this->sendNotification($notification);
                    $notificationsSent++;
                }
            } else {
                $this->line("Notification already exists for loan #{$loan->transaction_number}");
            }
        }

        $this->info("Process completed:");
        $this->info("- Notifications created: {$notificationsCreated}");

        if ($this->option('send-notifications')) {
            $this->info("- Notifications sent: {$notificationsSent}");
        }

        return 0;
    }

    /**
     * Send notification via WhatsApp/Email
     */
    private function sendNotification($notification)
    {
        try {
            // Here you would integrate with your WhatsApp/Email service
            // For now, we'll just mark it as sent

            $user = $notification->user;
            $loanRequest = $notification->loanRequest;

            // Example: Send WhatsApp notification
            // $this->sendWhatsAppNotification($user, $notification);

            // Example: Send Email notification
            // $this->sendEmailNotification($user, $notification);

            $notification->markAsSent();

            $this->line("  → Notification sent to {$user->name} ({$user->phone})");

        } catch (\Exception $e) {
            $this->error("  → Failed to send notification: {$e->getMessage()}");
        }
    }

    /**
     * Send WhatsApp notification (placeholder)
     */
    private function sendWhatsAppNotification($user, $notification)
    {
        // Implement WhatsApp API integration here
        // You can use the existing WhatsApp service from your configurations
    }

    /**
     * Send Email notification (placeholder)
     */
    private function sendEmailNotification($user, $notification)
    {
        // Implement Email notification here
        // You can use Laravel's Mail facade
    }
}

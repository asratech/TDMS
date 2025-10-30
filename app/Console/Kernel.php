<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Check for overdue vehicles every hour during business hours (8 AM - 6 PM)
        $schedule->command('vehicles:check-overdue --send-notifications')
                 ->hourly()
                 ->between('08:00', '18:00')
                 ->weekdays()
                 ->withoutOverlapping()
                 ->runInBackground();

        // Check for overdue vehicles once in the morning on weekends
        $schedule->command('vehicles:check-overdue --send-notifications')
                 ->dailyAt('09:00')
                 ->weekends()
                 ->withoutOverlapping()
                 ->runInBackground();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}

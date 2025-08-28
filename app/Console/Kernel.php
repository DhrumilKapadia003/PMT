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
        // Run the subscription job generation every 1 hour
        $schedule->command('subscriptions:generate-jobs')->hourly();

        // Other scheduled tasks
        $schedule->command('subscriptions:create-daily-jobs')->dailyAt('00:01');
        $schedule->command('driver:check-expiry')->dailyAt('01:00');
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }

    /**
     * Register the Artisan commands.
     */
    // protected $commands = [
    //     Commands\UpdateScheduledJobAndNotify::class,
    // ];
}

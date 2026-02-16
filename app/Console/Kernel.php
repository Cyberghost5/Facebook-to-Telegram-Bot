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
        // Sync Telegram messages every 5 minutes
        $schedule->command('telegram:sync')
            ->everyFiveMinutes()
            ->withoutOverlapping()
            ->onOneServer();

        // Auto-publish approved messages based on interval setting
        $schedule->command('publish:auto')
            ->everyThirtyMinutes()
            ->withoutOverlapping()
            ->onOneServer();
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

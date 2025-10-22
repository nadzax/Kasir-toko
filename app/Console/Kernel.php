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
        // Jalankan setiap hari pada jam 1 pagi
        $schedule->command('stock:process-expired')
            ->dailyAt('01:00')
            ->withoutOverlapping()
            ->runInBackground();

        // Atau jalankan setiap jam jika ingin lebih sering
        // $schedule->command('stock:process-expired')
        //          ->hourly()
        //          ->withoutOverlapping()
        //          ->runInBackground();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}

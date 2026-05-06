<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Jobs\UpdateIPEDSData;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Update IPEDS data weekly on Sundays at 2 AM
        $schedule->job(new UpdateIPEDSData('complete'))
                 ->weekly()
                 ->sundays()
                 ->at('02:00')
                 ->timezone('America/New_York')
                 ->withoutOverlapping()
                 ->runInBackground()
                 ->onSuccess(function () {
                     \Log::info('✅ Weekly IPEDS data update completed successfully');
                 })
                 ->onFailure(function () {
                     \Log::error('❌ Weekly IPEDS data update failed');
                 });

        // Update IPEDS custom data monthly on 1st at 3 AM
        $schedule->job(new UpdateIPEDSData('custom'))
                 ->monthly()
                 ->when('1')
                 ->at('03:00')
                 ->timezone('America/New_York')
                 ->withoutOverlapping()
                 ->runInBackground();

        // Database cleanup and optimization daily at 4 AM
        $schedule->command('db:optimize')
                 ->daily()
                 ->at('04:00')
                 ->timezone('America/New_York')
                 ->withoutOverlapping();

        // Cache clear weekly on Mondays at 1 AM
        $schedule->command('cache:clear')
                 ->weekly()
                 ->mondays()
                 ->at('01:00')
                 ->timezone('America/New_York')
                 ->withoutOverlapping();

        // Log rotation daily at midnight
        $schedule->command('log:clear')
                 ->daily()
                 ->at('00:00')
                 ->timezone('America/New_York');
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

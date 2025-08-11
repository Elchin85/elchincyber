<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{

    protected $middlewareGroups = [
        'web' => [
            // digər middleware-lər ...
            \App\Http\Middleware\TrackVisitor::class,
        ],
    ];


    protected function schedule(Schedule $schedule): void
    {
        // $schedule->command('inspire')->hourly();

        // Hər dəqiqə köhnə sessionları təmizlə
        $schedule->command('sessions:clean')->everyMinute();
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

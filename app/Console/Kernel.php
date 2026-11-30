<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();
        // $schedule->command('queue:work', [
        //     '--max-time' => 300,
        // ])->withoutOverlapping();

        // $schedule->command('queue:work', [
        //     '--queue' => 'default',
        //     '--stop-when-empty' => true,
        //     '--max-time' => 50,
        //     '--tries' => 3,
        //     '--timeout' => 120,
        // ])->everyMinute();

        $schedule->command('moysklad:fetch')->hourlyAt(5);

        // $schedule->command('moysklad:update-products')->hourlyAt(35);
        $schedule->command('moysklad:update-products-from-techplans')->hourlyAt(35);

        // $schedule->command('moysklad:update-prices-from-techplans')->everyTwelveHours();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}

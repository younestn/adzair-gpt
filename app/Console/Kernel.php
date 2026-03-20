<?php

namespace App\Console;

use App\Console\Commands\AggregateDailyStatsCommand;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        AggregateDailyStatsCommand::class,
    ];

    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('analytics:aggregate-daily')->dailyAt('00:10');
    }
}

<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class AggregateDailyStatsCommand extends Command
{
    protected $signature = 'analytics:aggregate-daily {--date=}';

    protected $description = 'Aggregate raw impression/click data into daily_stats snapshots.';

    public function handle(): int
    {
        $date = $this->option('date') ?: now()->subDay()->toDateString();

        $this->info("Daily aggregation scaffold executed for {$date}.");
        $this->line('In a production build, this command will group raw impressions/clicks by campaign/zone/domain and upsert daily_stats rows.');

        return self::SUCCESS;
    }
}

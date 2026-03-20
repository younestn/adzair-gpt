<?php

namespace App\Services\Admin;

use App\Models\DailyStat;
use App\Repositories\Admin\AdminDashboardRepository;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AdminDashboardService
{
    public function __construct(private readonly AdminDashboardRepository $dashboardRepository)
    {
    }

    public function overview(): array
    {
        return [
            'kpis' => $this->dashboardRepository->kpis(),
            'traffic' => $this->trafficSeries(),
            'health' => [
                'queue' => 'not_configured',
                'cache' => 'not_configured',
                'database' => 'schema_ready',
            ],
        ];
    }

    protected function trafficSeries(): array
    {
        $from = Carbon::now()->subDays(6)->toDateString();
        $series = DailyStat::query()
            ->select([
                'stat_date',
                DB::raw('SUM(impressions_count) as impressions_count'),
                DB::raw('SUM(clicks_count) as clicks_count'),
                DB::raw('SUM(revenue) as revenue'),
            ])
            ->where('stat_date', '>=', $from)
            ->groupBy('stat_date')
            ->orderBy('stat_date')
            ->get();

        return $series->all();
    }
}

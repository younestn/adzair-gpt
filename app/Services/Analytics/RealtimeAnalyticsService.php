<?php

namespace App\Services\Analytics;

use App\DTOs\Analytics\MetricPoint;
use App\DTOs\Analytics\OverviewReportData;
use App\Enums\UserRole;
use App\Models\User;
use App\Repositories\Analytics\AnalyticsRepository;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class RealtimeAnalyticsService
{
    public function __construct(private readonly AnalyticsRepository $analyticsRepository)
    {
    }

    public function overview(User $user, ?string $from = null, ?string $to = null): OverviewReportData
    {
        $fromDate = $from ?: Carbon::now()->subDays(29)->toDateString();
        $toDate = $to ?: Carbon::now()->toDateString();
        $series = $this->fetchSeries($user, $fromDate, $toDate)
            ->map(fn ($row) => new MetricPoint(
                label: (string) $row->stat_date,
                impressions: (int) $row->impressions_count,
                clicks: (int) $row->clicks_count,
                spend: (float) $row->spend,
                revenue: (float) $row->revenue,
            ));

        $totals = [
            'impressions' => $series->sum(fn (MetricPoint $point) => $point->impressions),
            'clicks' => $series->sum(fn (MetricPoint $point) => $point->clicks),
            'spend' => round($series->sum(fn (MetricPoint $point) => $point->spend), 2),
            'revenue' => round($series->sum(fn (MetricPoint $point) => $point->revenue), 2),
        ];
        $totals['ctr'] = $totals['impressions'] > 0 ? round(($totals['clicks'] / $totals['impressions']) * 100, 2) : 0;
        $totals['ecpm'] = $totals['impressions'] > 0 ? round(($totals['revenue'] / $totals['impressions']) * 1000, 2) : 0;
        $totals['from'] = $fromDate;
        $totals['to'] = $toDate;

        return new OverviewReportData(
            totals: $totals,
            series: $series->map(fn (MetricPoint $point) => $point->toArray())->all(),
        );
    }

    protected function fetchSeries(User $user, string $from, string $to): Collection
    {
        return match ($user->role) {
            UserRole::Advertiser => $this->analyticsRepository->advertiserSeries($user, $from, $to),
            UserRole::Publisher => $this->analyticsRepository->publisherSeries($user, $from, $to),
            UserRole::Admin => $this->analyticsRepository->adminSeries($from, $to),
        };
    }
}

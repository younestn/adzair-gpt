<?php

namespace App\Services\Publisher;

use App\Models\AdZone;
use App\Models\Domain;
use App\Models\User;
use App\Models\Withdrawal;
use App\Repositories\PublisherStatsRepository;
use Illuminate\Support\Carbon;

class PublisherReportService
{
    public function __construct(private readonly PublisherStatsRepository $statsRepository)
    {
    }

    public function dashboardSummary(User $publisher): array
    {
        $wallet = $publisher->wallet;

        return [
            'domains_count' => Domain::query()->where('user_id', $publisher->id)->count(),
            'verified_domains_count' => Domain::query()->where('user_id', $publisher->id)->where('status', 'verified')->count(),
            'zones_count' => AdZone::query()->where('user_id', $publisher->id)->count(),
            'wallet_balance' => $wallet?->balance ?? 0,
            'pending_withdrawals' => Withdrawal::query()->where('user_id', $publisher->id)->whereHas('transaction', fn ($query) => $query->where('status', 'pending'))->count(),
        ];
    }

    public function earningsReport(User $publisher, ?string $from = null, ?string $to = null): array
    {
        $fromDate = $from ?: Carbon::now()->subDays(29)->toDateString();
        $toDate = $to ?: Carbon::now()->toDateString();
        $series = $this->statsRepository->earningsSeries($publisher, $fromDate, $toDate);

        $impressions = (int) $series->sum('impressions_count');
        $clicks = (int) $series->sum('clicks_count');
        $revenue = (float) $series->sum('revenue');
        $ctr = $impressions > 0 ? round(($clicks / $impressions) * 100, 2) : 0;
        $ecpm = $impressions > 0 ? round(($revenue / $impressions) * 1000, 2) : 0;

        return [
            'from' => $fromDate,
            'to' => $toDate,
            'series' => $series,
            'totals' => compact('impressions', 'clicks', 'revenue', 'ctr', 'ecpm'),
        ];
    }
}

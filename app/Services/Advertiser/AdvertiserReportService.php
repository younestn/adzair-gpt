<?php

namespace App\Services\Advertiser;

use App\Models\Campaign;
use App\Models\Deposit;
use App\Models\User;
use App\Repositories\DailyStatRepository;
use Illuminate\Support\Carbon;

class AdvertiserReportService
{
    public function __construct(private readonly DailyStatRepository $dailyStatRepository)
    {
    }

    public function dashboardSummary(User $advertiser): array
    {
        $wallet = $advertiser->wallet;

        return [
            'active_campaigns' => Campaign::query()->where('user_id', $advertiser->id)->where('status', 'active')->count(),
            'pending_campaigns' => Campaign::query()->where('user_id', $advertiser->id)->where('status', 'pending_review')->count(),
            'total_campaigns' => Campaign::query()->where('user_id', $advertiser->id)->count(),
            'wallet_balance' => $wallet?->balance ?? 0,
            'pending_deposits' => Deposit::query()->where('user_id', $advertiser->id)->whereHas('transaction', fn ($query) => $query->where('status', 'pending'))->count(),
        ];
    }

    public function campaignPerformance(User $advertiser, ?string $from = null, ?string $to = null): array
    {
        $fromDate = $from ?: Carbon::now()->subDays(29)->toDateString();
        $toDate = $to ?: Carbon::now()->toDateString();
        $series = $this->dailyStatRepository->advertiserSeries($advertiser, $fromDate, $toDate);

        $impressions = (int) $series->sum('impressions_count');
        $clicks = (int) $series->sum('clicks_count');
        $spend = (float) $series->sum('spend');
        $ctr = $impressions > 0 ? round(($clicks / $impressions) * 100, 2) : 0;

        return [
            'from' => $fromDate,
            'to' => $toDate,
            'series' => $series,
            'totals' => compact('impressions', 'clicks', 'spend', 'ctr'),
        ];
    }
}

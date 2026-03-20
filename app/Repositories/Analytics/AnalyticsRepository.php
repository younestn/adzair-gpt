<?php

namespace App\Repositories\Analytics;

use App\Models\DailyStat;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AnalyticsRepository
{
    public function advertiserSeries(User $user, string $from, string $to): Collection
    {
        return DailyStat::query()
            ->select([
                'stat_date',
                DB::raw('SUM(impressions_count) as impressions_count'),
                DB::raw('SUM(clicks_count) as clicks_count'),
                DB::raw('SUM(spend) as spend'),
                DB::raw('SUM(revenue) as revenue'),
            ])
            ->whereHas('campaign', fn ($query) => $query->where('user_id', $user->id))
            ->whereBetween('stat_date', [$from, $to])
            ->groupBy('stat_date')
            ->orderBy('stat_date')
            ->get();
    }

    public function publisherSeries(User $user, string $from, string $to): Collection
    {
        return DailyStat::query()
            ->select([
                'stat_date',
                DB::raw('SUM(impressions_count) as impressions_count'),
                DB::raw('SUM(clicks_count) as clicks_count'),
                DB::raw('SUM(spend) as spend'),
                DB::raw('SUM(revenue) as revenue'),
            ])
            ->whereHas('domain', fn ($query) => $query->where('user_id', $user->id))
            ->whereBetween('stat_date', [$from, $to])
            ->groupBy('stat_date')
            ->orderBy('stat_date')
            ->get();
    }

    public function adminSeries(string $from, string $to): Collection
    {
        return DailyStat::query()
            ->select([
                'stat_date',
                DB::raw('SUM(impressions_count) as impressions_count'),
                DB::raw('SUM(clicks_count) as clicks_count'),
                DB::raw('SUM(spend) as spend'),
                DB::raw('SUM(revenue) as revenue'),
            ])
            ->whereBetween('stat_date', [$from, $to])
            ->groupBy('stat_date')
            ->orderBy('stat_date')
            ->get();
    }
}

<?php

namespace App\Repositories;

use App\Models\DailyStat;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PublisherStatsRepository
{
    public function earningsSeries(User $publisher, string $from, string $to): Collection
    {
        return DailyStat::query()
            ->select([
                'stat_date',
                DB::raw('SUM(impressions_count) as impressions_count'),
                DB::raw('SUM(clicks_count) as clicks_count'),
                DB::raw('SUM(revenue) as revenue'),
            ])
            ->whereHas('domain', fn ($query) => $query->where('user_id', $publisher->id))
            ->whereBetween('stat_date', [$from, $to])
            ->groupBy('stat_date')
            ->orderBy('stat_date')
            ->get();
    }
}

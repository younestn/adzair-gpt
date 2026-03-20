<?php

namespace App\Repositories\AdServing;

use App\Models\AdCreative;
use App\Models\AdZone;
use App\Models\Campaign;
use Illuminate\Database\Eloquent\Collection;

class AdServingRepository
{
    public function zoneBySlug(string $slug): AdZone
    {
        return AdZone::query()
            ->with('domain')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();
    }

    public function eligibleCampaignsForZone(AdZone $zone): Collection
    {
        return Campaign::query()
            ->with(['creatives' => fn ($query) => $query->where('status', 'approved')])
            ->where('status', 'active')
            ->where('ad_type', $zone->ad_type->value)
            ->where(function ($query) {
                $query->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            })
            ->orderByDesc('bid_amount')
            ->get()
            ->filter(fn (Campaign $campaign) => $campaign->creatives->isNotEmpty())
            ->values();
    }

    public function creativeById(int $creativeId): AdCreative
    {
        return AdCreative::query()->with('campaign')->findOrFail($creativeId);
    }
}

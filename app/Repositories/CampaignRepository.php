<?php

namespace App\Repositories;

use App\Models\Campaign;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class CampaignRepository
{
    public function paginateForAdvertiser(User $advertiser, array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        return Campaign::query()
            ->where('user_id', $advertiser->id)
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->when($filters['search'] ?? null, fn (Builder $query, string $search) => $query->where('name', 'like', "%{$search}%"))
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function createForAdvertiser(User $advertiser, array $attributes): Campaign
    {
        return $advertiser->campaigns()->create($attributes);
    }

    public function findOwnedByAdvertiser(User $advertiser, int $campaignId): Campaign
    {
        return Campaign::query()
            ->where('user_id', $advertiser->id)
            ->findOrFail($campaignId);
    }
}

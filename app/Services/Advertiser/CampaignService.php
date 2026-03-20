<?php

namespace App\Services\Advertiser;

use App\Enums\CampaignStatus;
use App\Models\Campaign;
use App\Models\User;
use App\Repositories\CampaignRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class CampaignService
{
    public function __construct(private readonly CampaignRepository $campaignRepository)
    {
    }

    public function paginated(User $advertiser, array $filters = []): LengthAwarePaginator
    {
        return $this->campaignRepository->paginateForAdvertiser($advertiser, $filters);
    }

    public function create(User $advertiser, array $data): Campaign
    {
        return DB::transaction(function () use ($advertiser, $data) {
            return $this->campaignRepository->createForAdvertiser($advertiser, [
                ...Arr::only($data, [
                    'name',
                    'ad_type',
                    'bid_model',
                    'bid_amount',
                    'total_budget',
                    'daily_budget',
                    'frequency_cap',
                    'starts_at',
                    'ends_at',
                ]),
                'status' => CampaignStatus::PendingReview,
                'requires_review' => true,
            ]);
        });
    }

    public function updateStatus(User $advertiser, int $campaignId, string $status): Campaign
    {
        $campaign = $this->campaignRepository->findOwnedByAdvertiser($advertiser, $campaignId);

        $campaign->forceFill([
            'status' => $status,
        ])->save();

        return $campaign;
    }
}

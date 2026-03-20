<?php

namespace App\Services\Admin;

use App\Repositories\Admin\CampaignManagementRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CampaignManagementService
{
    public function __construct(private readonly CampaignManagementRepository $campaignRepository)
    {
    }

    public function campaigns(array $filters = []): LengthAwarePaginator
    {
        return $this->campaignRepository->paginate($filters);
    }

    public function review(int $campaignId, string $status)
    {
        $campaign = $this->campaignRepository->findOrFail($campaignId);
        $campaign->forceFill([
            'status' => $status,
            'requires_review' => $status === 'pending_review',
        ])->save();

        return $campaign;
    }
}

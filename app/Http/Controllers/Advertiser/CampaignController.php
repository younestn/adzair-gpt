<?php

namespace App\Http\Controllers\Advertiser;

use App\Http\Controllers\Controller;
use App\Http\Requests\Advertiser\ReportFilterRequest;
use App\Http\Requests\Advertiser\StoreCampaignRequest;
use App\Http\Requests\Advertiser\UpdateCampaignStatusRequest;
use App\Services\Advertiser\CampaignService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CampaignController extends Controller
{
    public function __construct(private readonly CampaignService $campaignService)
    {
    }

    public function index(ReportFilterRequest $request): View
    {
        return view('advertiser.campaigns.index', [
            'campaigns' => $this->campaignService->paginated($request->user(), $request->validated()),
            'filters' => $request->validated(),
        ]);
    }

    public function create(): View
    {
        return view('advertiser.campaigns.create');
    }

    public function store(StoreCampaignRequest $request): RedirectResponse
    {
        $campaign = $this->campaignService->create($request->user(), $request->validated());

        return redirect()
            ->route('advertiser.campaigns.index')
            ->with('status', "Campaign {$campaign->name} created and submitted for review.");
    }

    public function updateStatus(UpdateCampaignStatusRequest $request, int $campaign): RedirectResponse
    {
        $updatedCampaign = $this->campaignService->updateStatus($request->user(), $campaign, $request->validated('status'));

        return back()->with('status', "Campaign {$updatedCampaign->name} updated to {$updatedCampaign->status->value}.");
    }
}

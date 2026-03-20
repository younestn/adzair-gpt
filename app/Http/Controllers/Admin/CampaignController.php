<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminReportFilterRequest;
use App\Http\Requests\Admin\UpdateCampaignReviewRequest;
use App\Services\Admin\CampaignManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CampaignController extends Controller
{
    public function __construct(private readonly CampaignManagementService $campaignService)
    {
    }

    public function index(AdminReportFilterRequest $request): View
    {
        return view('admin.campaigns.index', [
            'campaigns' => $this->campaignService->campaigns($request->validated()),
            'filters' => $request->validated(),
        ]);
    }

    public function review(UpdateCampaignReviewRequest $request, int $campaign): RedirectResponse
    {
        $updated = $this->campaignService->review($campaign, $request->validated('status'));

        return back()->with('status', "Campaign {$updated->name} reviewed.");
    }
}

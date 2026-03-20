<?php

namespace App\Http\Controllers\Advertiser;

use App\Http\Controllers\Controller;
use App\Services\Advertiser\AdvertiserReportService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly AdvertiserReportService $reportService)
    {
    }

    public function __invoke(): View
    {
        return view('advertiser.dashboard', [
            'summary' => $this->reportService->dashboardSummary(auth()->user()),
            'performance' => $this->reportService->campaignPerformance(auth()->user()),
        ]);
    }
}

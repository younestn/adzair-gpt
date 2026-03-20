<?php

namespace App\Http\Controllers\Publisher;

use App\Http\Controllers\Controller;
use App\Services\Publisher\PublisherReportService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly PublisherReportService $reportService)
    {
    }

    public function __invoke(): View
    {
        return view('publisher.dashboard', [
            'summary' => $this->reportService->dashboardSummary(auth()->user()),
            'report' => $this->reportService->earningsReport(auth()->user()),
        ]);
    }
}

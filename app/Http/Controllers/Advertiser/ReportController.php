<?php

namespace App\Http\Controllers\Advertiser;

use App\Http\Controllers\Controller;
use App\Http\Requests\Advertiser\ReportFilterRequest;
use App\Services\Advertiser\AdvertiserReportService;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(private readonly AdvertiserReportService $reportService)
    {
    }

    public function index(ReportFilterRequest $request): View
    {
        $filters = $request->validated();

        return view('advertiser.reports.index', [
            'report' => $this->reportService->campaignPerformance(
                $request->user(),
                $filters['from'] ?? null,
                $filters['to'] ?? null,
            ),
        ]);
    }
}

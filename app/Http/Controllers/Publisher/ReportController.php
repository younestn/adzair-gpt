<?php

namespace App\Http\Controllers\Publisher;

use App\Http\Controllers\Controller;
use App\Http\Requests\Publisher\PublisherReportFilterRequest;
use App\Services\Publisher\PublisherReportService;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(private readonly PublisherReportService $reportService)
    {
    }

    public function index(PublisherReportFilterRequest $request): View
    {
        $filters = $request->validated();

        return view('publisher.reports.index', [
            'report' => $this->reportService->earningsReport(
                $request->user(),
                $filters['from'] ?? null,
                $filters['to'] ?? null,
            ),
        ]);
    }
}

<?php

namespace App\Http\Controllers\Analytics;

use App\Http\Controllers\Controller;
use App\Http\Requests\Analytics\AnalyticsOverviewRequest;
use App\Services\Analytics\RealtimeAnalyticsService;
use Illuminate\Http\JsonResponse;

class AnalyticsController extends Controller
{
    public function __construct(private readonly RealtimeAnalyticsService $analyticsService)
    {
    }

    public function overview(AnalyticsOverviewRequest $request): JsonResponse
    {
        $report = $this->analyticsService->overview(
            $request->user(),
            $request->validated('from'),
            $request->validated('to'),
        );

        return response()->json([
            'status' => 'ok',
            'report' => $report->toArray(),
        ]);
    }
}

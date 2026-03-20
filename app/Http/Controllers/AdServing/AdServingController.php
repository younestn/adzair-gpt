<?php

namespace App\Http\Controllers\AdServing;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdServing\ServeAdRequest;
use App\Services\AdServing\AdServingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AdServingController extends Controller
{
    public function __construct(private readonly AdServingService $adServingService)
    {
    }

    public function script(ServeAdRequest $request): Response
    {
        $resolved = $this->adServingService->resolveAd($request->validated());
        $body = $this->adServingService->renderTag($resolved);

        return response($body, 200, [
            'Content-Type' => 'application/javascript; charset=UTF-8',
            'Cache-Control' => 'no-store, max-age=0',
        ]);
    }

    public function impression(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'campaign_id' => ['nullable', 'integer'],
            'ad_creative_id' => ['nullable', 'integer'],
            'ad_zone_id' => ['required', 'integer'],
            'domain_id' => ['nullable', 'integer'],
        ]);

        $impression = $this->adServingService->impression($payload, $request);

        return response()->json([
            'status' => 'ok',
            'impression_id' => $impression->id,
        ]);
    }

    public function click(string $token, Request $request): RedirectResponse
    {
        return redirect()->away($this->adServingService->click($token, $request));
    }
}

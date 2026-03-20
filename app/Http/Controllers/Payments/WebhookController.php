<?php

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use App\Http\Requests\Payments\WebhookRequest;
use App\Services\Payments\DepositPaymentService;
use Illuminate\Http\JsonResponse;

class WebhookController extends Controller
{
    public function __construct(private readonly DepositPaymentService $depositPaymentService)
    {
    }

    public function __invoke(string $gateway, WebhookRequest $request): JsonResponse
    {
        return response()->json(
            $this->depositPaymentService->processWebhook($gateway, $request)
        );
    }
}

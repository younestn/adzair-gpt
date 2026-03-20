<?php

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use App\Http\Requests\Payments\CreateDepositCheckoutRequest;
use App\Services\Payments\DepositPaymentService;
use Illuminate\Http\JsonResponse;

class DepositCheckoutController extends Controller
{
    public function __construct(private readonly DepositPaymentService $depositPaymentService)
    {
    }

    public function __invoke(CreateDepositCheckoutRequest $request): JsonResponse
    {
        $checkout = $this->depositPaymentService->createCheckout($request->user(), $request->validated());

        return response()->json([
            'status' => 'ok',
            'checkout' => $checkout->toArray(),
        ]);
    }
}

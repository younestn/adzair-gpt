<?php

namespace App\Contracts\Payments;

use App\DTOs\Payments\CheckoutSessionData;
use App\Models\Deposit;
use Illuminate\Http\Request;

interface PaymentGatewayInterface
{
    public function key(): string;

    public function createCheckout(Deposit $deposit): CheckoutSessionData;

    public function handleWebhook(Request $request): array;
}

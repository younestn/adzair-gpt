<?php

namespace App\Services\Payments;

use App\Contracts\Payments\PaymentGatewayInterface;
use App\DTOs\Payments\CheckoutSessionData;
use App\Models\Deposit;
use Illuminate\Http\Request;

class StripeGateway implements PaymentGatewayInterface
{
    public function key(): string
    {
        return 'stripe';
    }

    public function createCheckout(Deposit $deposit): CheckoutSessionData
    {
        $reference = $deposit->transaction->reference;
        $base = config('payments.gateways.stripe.checkout_base_url', 'https://checkout.stripe.test/session');

        return new CheckoutSessionData(
            gateway: $this->key(),
            checkoutUrl: $base . '?reference=' . urlencode($reference),
            reference: $reference,
            payload: [
                'publishable_key' => config('payments.gateways.stripe.publishable_key'),
                'mode' => 'payment',
            ],
        );
    }

    public function handleWebhook(Request $request): array
    {
        return [
            'gateway' => $this->key(),
            'reference' => (string) $request->input('data.object.metadata.reference', $request->input('reference')),
            'status' => (string) match ($request->input('type')) {
                'checkout.session.completed', 'payment_intent.succeeded' => 'completed',
                'payment_intent.payment_failed' => 'failed',
                default => 'pending',
            },
            'raw' => $request->all(),
        ];
    }
}

<?php

namespace App\Services\Payments;

use App\Contracts\Payments\PaymentGatewayInterface;
use App\DTOs\Payments\CheckoutSessionData;
use App\Models\Deposit;
use Illuminate\Http\Request;

class PayPalGateway implements PaymentGatewayInterface
{
    public function key(): string
    {
        return 'paypal';
    }

    public function createCheckout(Deposit $deposit): CheckoutSessionData
    {
        $reference = $deposit->transaction->reference;
        $base = config('payments.gateways.paypal.checkout_base_url', 'https://www.sandbox.paypal.com/checkoutnow');

        return new CheckoutSessionData(
            gateway: $this->key(),
            checkoutUrl: $base . '?token=' . urlencode($reference),
            reference: $reference,
            payload: [
                'client_id' => config('payments.gateways.paypal.client_id'),
                'intent' => 'CAPTURE',
            ],
        );
    }

    public function handleWebhook(Request $request): array
    {
        return [
            'gateway' => $this->key(),
            'reference' => (string) $request->input('resource.custom_id', $request->input('reference')),
            'status' => (string) match ($request->input('event_type')) {
                'CHECKOUT.ORDER.APPROVED', 'PAYMENT.CAPTURE.COMPLETED' => 'completed',
                'PAYMENT.CAPTURE.DENIED' => 'failed',
                default => 'pending',
            },
            'raw' => $request->all(),
        ];
    }
}

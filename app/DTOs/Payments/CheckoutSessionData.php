<?php

namespace App\DTOs\Payments;

class CheckoutSessionData
{
    public function __construct(
        public readonly string $gateway,
        public readonly string $checkoutUrl,
        public readonly string $reference,
        public readonly array $payload = [],
    ) {
    }

    public function toArray(): array
    {
        return [
            'gateway' => $this->gateway,
            'checkout_url' => $this->checkoutUrl,
            'reference' => $this->reference,
            'payload' => $this->payload,
        ];
    }
}

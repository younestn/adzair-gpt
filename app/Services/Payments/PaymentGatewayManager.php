<?php

namespace App\Services\Payments;

use App\Contracts\Payments\PaymentGatewayInterface;
use InvalidArgumentException;

class PaymentGatewayManager
{
    /** @var array<string, PaymentGatewayInterface> */
    protected array $gateways;

    public function __construct(StripeGateway $stripeGateway, PayPalGateway $payPalGateway)
    {
        $this->gateways = [
            $stripeGateway->key() => $stripeGateway,
            $payPalGateway->key() => $payPalGateway,
        ];
    }

    public function driver(string $gateway): PaymentGatewayInterface
    {
        if (! isset($this->gateways[$gateway])) {
            throw new InvalidArgumentException("Unsupported payment gateway [{$gateway}].");
        }

        return $this->gateways[$gateway];
    }

    public function supported(): array
    {
        return array_keys($this->gateways);
    }
}

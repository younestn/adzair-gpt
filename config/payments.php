<?php

return [
    'currency' => env('PAYMENTS_CURRENCY', 'USD'),
    'gateways' => [
        'stripe' => [
            'enabled' => env('STRIPE_ENABLED', false),
            'publishable_key' => env('STRIPE_PUBLISHABLE_KEY'),
            'secret_key' => env('STRIPE_SECRET_KEY'),
            'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),
            'checkout_base_url' => env('STRIPE_CHECKOUT_BASE_URL', 'https://checkout.stripe.test/session'),
        ],
        'paypal' => [
            'enabled' => env('PAYPAL_ENABLED', false),
            'client_id' => env('PAYPAL_CLIENT_ID'),
            'client_secret' => env('PAYPAL_CLIENT_SECRET'),
            'webhook_id' => env('PAYPAL_WEBHOOK_ID'),
            'checkout_base_url' => env('PAYPAL_CHECKOUT_BASE_URL', 'https://www.sandbox.paypal.com/checkoutnow'),
        ],
    ],
];

<?php

return [
    'name' => env('APP_NAME', 'AdzAir'),
    'supported_locales' => [
        'en' => 'English',
        'ar' => 'العربية',
        'fr' => 'Français',
    ],
    'default_currency' => 'USD',
    'otp_expire_minutes' => 15,
    'registration_roles' => [
        'advertiser',
        'publisher',
    ],
];

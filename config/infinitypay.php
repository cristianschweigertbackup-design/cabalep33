<?php

return [
    'base_url' => env('INFINITYPAY_BASE_URL', 'https://api.infinitepay.io'),
    'handle' => env('INFINITYPAY_HANDLE'),
    'redirect_url' => env('INFINITYPAY_REDIRECT_URL'),
    'webhook_url' => env('INFINITYPAY_WEBHOOK_URL'),
    'webhook_route' => env('INFINITYPAY_WEBHOOK_ROUTE', '/pagamentos/infinity/webhook'),
    'timeout' => (int) env('INFINITYPAY_TIMEOUT', 15),
];

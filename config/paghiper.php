<?php

return [
    'api_key' => env('PAGHIPER_API_KEY'),
    'token' => env('PAGHIPER_TOKEN'),
    'sandbox' => env('PAGHIPER_SANDBOX', false),
    'notification_url' => env('PAGHIPER_NOTIFICATION_URL', '/paghiper/notify'),
    'return_url' => env('PAGHIPER_RETURN_URL', '/conta/doacoes/historico'),
    'timeout' => env('PAGHIPER_TIMEOUT', 15),
];

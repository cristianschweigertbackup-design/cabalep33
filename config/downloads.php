<?php

return [
    'version' => env('DL_VERSION', '1.0.0'),
    'client' => env('DL_CLIENT_URL', '#'),
    'client_size' => env('DL_CLIENT_SIZE', '~ 6.2 GB'),
    'client_sha256' => env('DL_CLIENT_SHA256'),
    'patch' => env('DL_PATCH_URL', '#'),
    'patch_sha256' => env('DL_PATCH_SHA256'),
    'mirror1' => env('DL_MIRROR1_URL', '#'),
];

<?php

return [
    // Host/IP to check. Falls back to 127.0.0.1
    'host' => env('STATUS_HOST', '127.0.0.1'),

    // Optional number displayed in landing page hero
    'fake_online' => env('STATUS_FAKE_ONLINE', '---'),

    // Ports to check as an array. Accepts CSV in STATUS_PORTS (e.g. "38101,38111,38121,38161")
    'ports' => (function () {
        $csv = env('STATUS_PORTS', '38101,38111,38121,38161');
        return array_values(array_filter(array_map('intval', explode(',', $csv))));
    })(),

    // Labels per port. If STATUS_LABELS is a JSON object, it will override defaults.
    // Example JSON: {"38101":"Auth/Login","38111":"DB Service","38121":"Channel 1","38161":"World/Agent"}
    'labels' => (function () {
        $default = [
            38101 => 'Auth/Login',
            38111 => 'DB Service',
            38121 => 'Channel 1',
            38161 => 'World/Agent',
        ];
        $json = env('STATUS_LABELS');
        if (is_string($json) && $json !== '') {
            try {
                $map = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
                if (is_array($map)) {
                    // Normalize keys to int
                    $out = [];
                    foreach ($map as $k => $v) { $out[(int)$k] = (string)$v; }
                    return $out + $default;
                }
            } catch (\Throwable $e) {
                // ignore and keep default
            }
        }
        return $default;
    })(),
];

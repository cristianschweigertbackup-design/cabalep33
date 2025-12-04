<?php
$base = dirname(__DIR__);
require $base . '/vendor/autoload.php';
$app = require $base . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\StoreItem;

StoreItem::chunk(100, function ($chunk) {
    foreach ($chunk as $item) {
        $legacy = data_get($item->meta, 'force_slots', []);
        if (empty($legacy)) {
            continue;
        }
        $raw = is_string($legacy) ? $legacy : implode(';', $legacy);
        $slots = StoreItem::normalizeForceSlotsInput($raw);
        if (empty($slots)) {
            continue;
        }
        $item->force_slots = $slots;
        $item->saveQuietly();
    }
});

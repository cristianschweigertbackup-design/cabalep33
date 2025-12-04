<?php
require __DIR__ . '/vendor/autoload.php';
use App\Models\StoreItem;
$item = StoreItem::find(29);
var_dump($item?->getAttributes());

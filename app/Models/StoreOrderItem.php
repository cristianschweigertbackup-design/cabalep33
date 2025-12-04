<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StoreOrderItem extends Model
{
    protected $fillable = [
        'store_order_id',
        'store_item_id',
        'name',
        'quantity',
        'unit_price',
        'total_price',
        'item_idx',
        'item_opt',
        'duration_idx',
        'server_idx',
        'memo',
        'meta',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'integer',
        'total_price' => 'integer',
        'item_idx' => 'integer',
        'item_opt' => 'integer',
        'duration_idx' => 'integer',
        'server_idx' => 'integer',
        'meta' => 'array',
    ];

    protected $dateFormat = 'Y-m-d\TH:i:s';

    public function order(): BelongsTo
    {
        return $this->belongsTo(StoreOrder::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(StoreItem::class);
    }
}

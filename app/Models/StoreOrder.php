<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StoreOrder extends Model
{
    protected $fillable = [
        'user_num',
        'account_name',
        'cash_spent',
        'cash_bonus_spent',
        'total_price',
        'status',
        'external_reference',
        'error_message',
        'cart_snapshot',
        'processed_at',
    ];

    protected $casts = [
        'cash_spent' => 'integer',
        'cash_bonus_spent' => 'integer',
        'total_price' => 'integer',
        'cart_snapshot' => 'array',
        'processed_at' => 'datetime',
    ];

    protected $dateFormat = 'Y-m-d\TH:i:s';

    public const STATUS_PENDING = 'pending';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_FAILED = 'failed';

    public function items(): HasMany
    {
        return $this->hasMany(StoreOrderItem::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class DonationOrder extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_WAITING_PAYMENT = 'waiting_payment';
    public const STATUS_PAID = 'paid';
    public const STATUS_CREDITED = 'credited';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_EXPIRED = 'expired';
    public const STATUS_FAILED = 'failed';

    protected $fillable = [
        'donation_package_id',
        'provider',
        'order_code',
        'transaction_id',
        'status',
        'amount',
        'ecoin',
        'currency',
        'player_id',
        'player_user_num',
        'player_email',
        'player_name',
        'payer_document',
        'payer_phone',
        'payment_url',
        'digitable_line',
        'qr_code',
        'expires_at',
        'paid_at',
        'credited_at',
        'payload',
        'response',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'ecoin' => 'int',
        'payload' => 'array',
        'response' => 'array',
        'expires_at' => 'datetime',
        'paid_at' => 'datetime',
        'credited_at' => 'datetime',
    ];

    protected $attributes = [
        'provider' => 'paghiper',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $order) {
            if (empty($order->order_code)) {
                $order->order_code = static::generateOrderCode();
            }
        });
    }

    public function package()
    {
        return $this->belongsTo(DonationPackage::class, 'donation_package_id');
    }

    public function getRouteKeyName()
    {
        return 'order_code';
    }

    public function scopePending($query)
    {
        return $query->where('status', static::STATUS_PENDING);
    }

    public static function generateOrderCode(): string
    {
        do {
            $code = 'DOA-' . strtoupper(Str::random(10));
        } while (static::where('order_code', $code)->exists());

        return $code;
    }
}

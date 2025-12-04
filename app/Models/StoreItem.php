<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class StoreItem extends Model
{
    use SoftDeletes;

    protected $table = 'global_items';

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'id',
        'itemable_id',
        'itemable_type',
        'name',
        'item_idx',
        'opt_idx',
        'bound_idx',
        'duration_idx',
        'upgrade_idx',
        'item_opt',
        'server_idx',
        'max_per_order',
        'max_per_player',
        'is_active',
        'quantity',
        'description',
        'divine_idx',
        'extreme_idx',
        'send_type',
        'category_id',
        'price',
        'image_path',
        'summary',
        'meta',
        'force_slots',
        'deleted_at',
    ];

    protected $casts = [
        'itemable_id' => 'integer',
        'item_idx' => 'integer',
        'opt_idx' => 'integer',
        'bound_idx' => 'integer',
        'duration_idx' => 'integer',
        'upgrade_idx' => 'integer',
        'quantity' => 'integer',
        'divine_idx' => 'integer',
        'price' => 'integer',
        'extreme_idx' => 'integer',
        'send_type' => 'integer',
        'server_idx' => 'integer',
        'item_opt' => 'integer',
        'max_per_order' => 'integer',
        'max_per_player' => 'integer',
        'is_active' => 'boolean',
        'meta' => 'array',
        'force_slots' => 'array',
        'deleted_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $appends = [
        'slug',
        'summary',
        'image_path',
    ];

    protected $with = [
        'category',
        'legacyCategory',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull($this->getTable() . '.deleted_at');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(StoreCategory::class, 'category_id')->withTrashed();
    }

    public function legacyCategory(): BelongsTo
    {
        return $this->belongsTo(StoreCategory::class, 'itemable_id')->withTrashed();
    }

    public function getSlugAttribute(): string
    {
        return Str::slug($this->name) ?: (string) $this->id;
    }

    public function getSummaryAttribute(): ?string
    {
        if (!empty($this->attributes['summary'])) {
            return $this->attributes['summary'];
        }

        $plain = trim(strip_tags((string) $this->description));

        return $plain !== '' ? Str::limit($plain, 140) : null;
    }

    public function getImagePathAttribute(): ?string
    {
        return $this->attributes['image_path'] ?? null;
    }

    public function getPriceAttribute(): int
    {
        if (array_key_exists('price', $this->attributes) && $this->attributes['price'] !== null) {
            return (int) $this->attributes['price'];
        }

        return (int) config('store.default_price', 0);
    }

    public function getIsFeaturedAttribute(): bool
    {
        return false;
    }

    public function getIsHotAttribute(): bool
    {
        return false;
    }

    public function getIsNewAttribute(): bool
    {
        return false;
    }

    public function getIsActiveAttribute(): bool
    {
        if (array_key_exists('is_active', $this->attributes)) {
            return (bool) $this->attributes['is_active'];
        }

        return true;
    }

    public function getStockAttribute(): ?int
    {
        return $this->quantity;
    }

    public function getMaxPerOrderAttribute(): ?int
    {
        return $this->attributes['max_per_order'] ?? null;
    }

    public function getMaxPerPlayerAttribute(): ?int
    {
        return $this->attributes['max_per_player'] ?? null;
    }

    public function getServerIdxAttribute(): int
    {
        return (int) ($this->attributes['server_idx'] ?? config('store.default_server_idx', 1));
    }

    public function getItemOptAttribute(): int
    {
        return (int) ($this->attributes['item_opt'] ?? $this->opt_idx ?? 0);
    }

    public function getMetaAttribute(): array
    {
        $value = $this->attributes['meta'] ?? null;

        if (is_array($value)) {
            return $value;
        }

        if (is_string($value)) {
            return json_decode($value, true) ?: [];
        }

        return [];
    }

    protected const FORCE_SLOT_COLUMNS = 12;
    protected const FORCE_SLOT_STEP = 60;
    protected const FORCE_SLOT_X_OFFSET = 10;
    protected const FORCE_SLOT_Y_OFFSET = 11;

    public function getForceSlotsAttribute($value): array
    {
        $slots = $value ?? $this->attributes['force_slots'] ?? null;

        if (is_string($slots)) {
            $slots = self::normalizeForceSlotsInput($slots);
        }

        if (!is_array($slots)) {
            $slots = [];
        }

        $normalized = collect($slots)
            ->map(fn ($slot) => self::normalizeForceSlotValue($slot))
            ->filter()
            ->values()
            ->all();

        if ($normalized !== []) {
            return $normalized;
        }

        $legacy = data_get($this->meta, 'force_slots', []);

        return collect($legacy)
            ->map(fn ($slot) => self::normalizeForceSlotValue($slot))
            ->filter()
            ->values()
            ->all();
    }

    public static function normalizeForceSlotsInput(?string $raw): array
    {
        if (!is_string($raw)) {
            return [];
        }

        $parts = preg_split('/[;,\\r\\n]+/', $raw);

        return collect($parts)
            ->map(fn ($value) => trim($value))
            ->filter()
            ->map(fn ($value) => self::normalizeForceSlotValue($value))
            ->filter()
            ->values()
            ->all();
    }

    protected static function normalizeForceSlotValue(mixed $slot): ?string
    {
        if (is_array($slot)) {
            if (isset($slot['position']) && is_string($slot['position'])) {
                return self::normalizeForceSlotString($slot['position']);
            }

            if (isset($slot['x']) && isset($slot['y'])) {
                return sprintf('%spx %spx', self::formatNumber((string) $slot['x']), self::formatNumber((string) $slot['y']));
            }
        }

        if (is_int($slot)) {
            return self::positionFromIndex($slot);
        }

        return self::parseForceSlotString((string) $slot);
    }

    protected static function parseForceSlotString(string $value): ?string
    {
        $value = trim($value);

        if ($value === '') {
            return null;
        }

        if (is_numeric($value)) {
            return self::positionFromIndex((int) $value);
        }

        if (preg_match('/^-?\\d+(?:\\.\\d+)?(?:px)?\\s+-?\\d+(?:\\.\\d+)?(?:px)?$/i', $value)) {
            [$first, $second] = preg_split('/\\s+/', $value, 2);
            return self::normalizeForceSlotString($first) . ' ' . self::normalizeForceSlotString($second);
        }

        return null;
    }

    protected static function normalizeForceSlotString(string $value): string
    {
        $clean = trim($value);

        if ($clean === '') {
            return '';
        }

        if (str_ends_with($clean, 'px')) {
            return $clean;
        }

        return self::formatNumber($clean) . 'px';
    }

    protected static function formatNumber(string $value): string
    {
        $number = trim($value);

        if ($number === '') {
            return '0';
        }

        if (!is_numeric($number)) {
            return $number;
        }

        $float = (float) $number;

        if ((int) $float === $float) {
            return (string) ((int) $float);
        }

        return (string) $float;
    }

    public static function positionFromIndex(int $index): string
    {
        $index = max(0, $index);
        $col = $index % self::FORCE_SLOT_COLUMNS;
        $row = intdiv($index, self::FORCE_SLOT_COLUMNS);

        $x = -(self::FORCE_SLOT_X_OFFSET + ($col * self::FORCE_SLOT_STEP));
        $y = -(self::FORCE_SLOT_Y_OFFSET + ($row * self::FORCE_SLOT_STEP));

        return self::normalizeForceSlotString((string) $x) . ' ' . self::normalizeForceSlotString((string) $y);
    }

    public function hasUnlimitedStock(): bool
    {
        $stock = $this->availableStock();

        if ($stock === null) {
            return true;
        }

        return $stock >= 9999;
    }

    public function availableStock(): ?int
    {
        return $this->stock;
    }

    public function getDisplayCategoryNameAttribute(): ?string
    {
        return $this->category?->name
            ?? $this->legacyCategory?->name
            ?? ($this->category_id ? 'Categoria #' . $this->category_id : null);
    }
}

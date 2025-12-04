<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class StoreCategory extends Model
{
    use SoftDeletes;

    protected $table = 'shop_categories';

    protected $fillable = [
        'name',
    ];

    protected $appends = [
        'slug',
        'description',
        'accent_color',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull($this->getTable() . '.deleted_at');
    }

    public function items(): HasMany
    {
        return $this->hasMany(StoreItem::class, 'category_id')
            ->whereNull('global_items.deleted_at');
    }

    public function getSlugAttribute(): string
    {
        return Str::slug($this->name) ?: (string) $this->id;
    }

    public function getDescriptionAttribute(): string
    {
        return $this->attributes['description'] ?? $this->name;
    }

    public function getAccentColorAttribute(): string
    {
        return '#' . substr(md5($this->name), 0, 6);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class DonationPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'highlight_label',
        'is_featured',
        'is_active',
        'items_count',
        'stock',
        'price',
        'ecoin',
        'currency',
        'image_path',
        'button_label',
        'sort_order',
        'description',
    ];

    protected $casts = [
        'is_featured' => 'bool',
        'is_active' => 'bool',
        'price' => 'decimal:2',
        'ecoin' => 'int',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $package) {
            if (empty($package->slug)) {
                $package->slug = static::generateUniqueSlug($package->name);
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getBadgeLabelAttribute(): ?string
    {
        if (!empty($this->highlight_label)) {
            return $this->highlight_label;
        }

        return $this->is_featured ? 'Mais vendido' : null;
    }

    public function getFormattedPriceAttribute(): string
    {
        return number_format((float)$this->price, 2, ',', '.');
    }

    public function getButtonTextAttribute(): string
    {
        return $this->button_label ?: 'Finalizar compra';
    }

    public static function generateUniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: Str::random(8);
        $slug = $base;
        $counter = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Product extends Model
{
    public const STOCK_STATUSES = [
        'In Stock',
        'Pre-Order',
        'Out of Stock',
    ];

    public const DEFAULT_SERVICES = [
        'phone_support' => true,
        'engineer_support' => true,
        'warranty_claims' => true,
        'custom_notes' => null,
    ];

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'sku',
        'brand',
        'description',
        'introduction',
        'performance_features',
        'protections',
        'services_included',
        'specifications',
        'price',
        'stock_status',
        'stock_qty',
        'low_stock_threshold',
        'auto_out_of_stock',
        'image',
        'datasheet_path',
        'is_featured',
    ];

    protected $hidden = [
        'stock_qty',
        'low_stock_threshold',
        'auto_out_of_stock',
    ];

    protected $casts = [
        'specifications' => 'array',
        'performance_features' => 'array',
        'protections' => 'array',
        'services_included' => 'array',
        'is_featured' => 'boolean',
        'price' => 'decimal:2',
        'stock_qty' => 'integer',
        'low_stock_threshold' => 'integer',
        'auto_out_of_stock' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function galleryImages(): HasMany
    {
        return $this->hasMany(ProductGalleryImage::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderBy('sort_order')->orderBy('id');
    }

    public function getPrimaryImageUrlAttribute(): ?string
    {
        if ($this->image) {
            if (Str::startsWith($this->image, ['http://', 'https://'])) {
                return $this->image;
            }
            if (Storage::disk('public')->exists($this->image)) {
                return asset('storage/' . $this->image);
            }
        }

        $firstGallery = $this->galleryImages->first();
        if ($firstGallery) {
            if (Str::startsWith($firstGallery->image_path, ['http://', 'https://'])) {
                return $firstGallery->image_path;
            }
            return asset('storage/' . $firstGallery->image_path);
        }

        return null;
    }

    public function getDatasheetUrlAttribute(): ?string
    {
        if (!$this->datasheet_path) {
            return null;
        }

        if (Str::startsWith($this->datasheet_path, ['http://', 'https://'])) {
            return $this->datasheet_path;
        }

        if (Storage::disk('public')->exists($this->datasheet_path)) {
            return asset('storage/' . $this->datasheet_path);
        }

        return null;
    }

    public function getEffectivePriceAttribute(): float
    {
        if ($this->variants->isNotEmpty() && (float) $this->price <= 0) {
            return (float) $this->variants->first()->price;
        }

        return (float) $this->price;
    }

    public function resolvedServicesIncluded(): array
    {
        $raw = is_array($this->services_included) ? $this->services_included : [];
        return array_merge(self::DEFAULT_SERVICES, $raw);
    }
}

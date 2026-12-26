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
        'variant_label',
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

    public function getResolvedVariantLabelAttribute(): string
    {
        $label = trim((string) $this->variant_label);
        return $label !== '' ? $label : 'Model / Option';
    }

    /**
     * Public aggregated availability status without exposing internal quantities.
     * Variants rule: any 'In Stock' => 'In Stock'; else any 'Pre-Order' => 'Pre-Order'; else 'Out of Stock'.
     */
    public function getPublicAvailabilityStatusAttribute(): string
    {
        $variants = $this->relationLoaded('variants')
            ? $this->variants
            : $this->variants()->get(['id', 'stock_status']);

        if ($variants->isNotEmpty()) {
            $statuses = $variants->pluck('stock_status')->all();
            if (in_array('In Stock', $statuses, true)) {
                return 'In Stock';
            }
            if (in_array('Pre-Order', $statuses, true)) {
                return 'Pre-Order';
            }
            return 'Out of Stock';
        }

        $status = $this->stock_status ?: 'In Stock';
        return in_array($status, self::STOCK_STATUSES, true) ? $status : 'In Stock';
    }

    /**
     * Filter catalog products matching selected public availability statuses
     * using the same multi-variant status aggregation logic.
     */
    public function scopeWherePublicAvailability($query, bool $inStock, bool $preOrder)
    {
        if (!$inStock && !$preOrder) {
            return $query;
        }

        return $query->where(function ($outer) use ($inStock, $preOrder) {
            if ($inStock && $preOrder) {
                $outer->where(function ($noVar) {
                    $noVar->doesntHave('variants')
                        ->whereIn('stock_status', ['In Stock', 'Pre-Order']);
                })->orWhereHas('variants', function ($vq) {
                    $vq->whereIn('stock_status', ['In Stock', 'Pre-Order']);
                });
                return;
            }

            if ($inStock) {
                $outer->where(function ($noVar) {
                    $noVar->doesntHave('variants')
                        ->where('stock_status', 'In Stock');
                })->orWhereHas('variants', function ($vq) {
                    $vq->where('stock_status', 'In Stock');
                });
                return;
            }

            // Pre-Order only: single products with 'Pre-Order', OR variant products having
            // at least one 'Pre-Order' variant and NO 'In Stock' variants.
            $outer->where(function ($noVar) {
                $noVar->doesntHave('variants')
                    ->where('stock_status', 'Pre-Order');
            })->orWhere(function ($varPre) {
                $varPre->whereHas('variants', function ($vq) {
                    $vq->where('stock_status', 'Pre-Order');
                })->whereDoesntHave('variants', function ($vq) {
                    $vq->where('stock_status', 'In Stock');
                });
            });
        });
    }

    public function resolvedServicesIncluded(): array
    {
        $raw = is_array($this->services_included) ? $this->services_included : [];
        return array_merge(self::DEFAULT_SERVICES, $raw);
    }

    /**
     * Delete all locally stored files attached to this product (primary image, datasheet,
     * gallery images, and variant images). External http(s) URLs are left untouched.
     */
    public function deleteStoredFiles(): void
    {
        $this->loadMissing(['galleryImages', 'variants']);

        $deleteIfLocal = static function (?string $path): void {
            if ($path && !Str::startsWith($path, ['http://', 'https://'])) {
                Storage::disk('public')->delete($path);
            }
        };

        $deleteIfLocal($this->image);
        $deleteIfLocal($this->datasheet_path);

        foreach ($this->galleryImages as $galleryImage) {
            $deleteIfLocal($galleryImage->image_path);
        }

        foreach ($this->variants as $variant) {
            $deleteIfLocal($variant->image_url);
        }
    }
}

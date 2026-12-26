<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id',
        'label',
        'variant_sku',
        'image_url',
        'price',
        'stock_status',
        'stock_qty',
        'low_stock_threshold',
        'auto_out_of_stock',
        'sort_order',
    ];

    protected $hidden = [
        'stock_qty',
        'low_stock_threshold',
        'auto_out_of_stock',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock_qty' => 'integer',
        'low_stock_threshold' => 'integer',
        'auto_out_of_stock' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getResolvedImageUrlAttribute(): ?string
    {
        $path = trim((string) $this->image_url);
        if ($path === '') {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        if (Str::startsWith($path, '/')) {
            return asset(ltrim($path, '/'));
        }

        if (Storage::disk('public')->exists($path)) {
            return asset('storage/' . $path);
        }

        if (Storage::disk('public')->exists('products/variants/' . $path)) {
            return asset('storage/products/variants/' . $path);
        }

        if (Storage::disk('public')->exists('products/' . $path)) {
            return asset('storage/products/' . $path);
        }

        return null;
    }
}

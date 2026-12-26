<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id',
        'label',
        'variant_sku',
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
}

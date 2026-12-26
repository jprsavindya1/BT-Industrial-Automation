<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class InventoryService
{
    /**
     * Resolve the public stock status based on stock_qty and auto_out_of_stock rules.
     * Pre-Order is never overridden automatically when stock_qty reaches 0.
     */
    public function resolvePublicStatus(
        string $desiredStatus,
        int $newQty,
        bool $autoOutOfStock,
        ?string $previousStatus = null,
        ?int $previousQty = null
    ): string {
        if (!in_array($desiredStatus, Product::STOCK_STATUSES, true)) {
            $desiredStatus = 'In Stock';
        }

        if ($desiredStatus === 'Pre-Order') {
            return 'Pre-Order';
        }

        if (!$autoOutOfStock) {
            return $desiredStatus;
        }

        if ($newQty <= 0) {
            return 'Out of Stock';
        }

        // Auto-restore from Out of Stock to In Stock when restocked from 0 to > 0
        if ($previousQty !== null && $previousQty <= 0 && ($previousStatus === 'Out of Stock' || $desiredStatus === 'Out of Stock')) {
            return 'In Stock';
        }

        return $desiredStatus;
    }

    /**
     * Keep a parent product's public stock_status synchronized with its variants when auto_out_of_stock is active.
     */
    public function syncParentVariantSummaryStatus(Product $product): void
    {
        $variants = $product->variants()->get();
        if ($variants->isEmpty()) {
            return;
        }

        if (!$product->auto_out_of_stock || $product->stock_status === 'Pre-Order') {
            return;
        }

        $statuses = $variants->pluck('stock_status')->all();
        if (in_array('In Stock', $statuses, true)) {
            if ($product->stock_status !== 'In Stock') {
                $product->update(['stock_status' => 'In Stock']);
            }
            return;
        }

        if (in_array('Pre-Order', $statuses, true)) {
            return;
        }

        if ($product->stock_status !== 'Out of Stock') {
            $product->update(['stock_status' => 'Out of Stock']);
        }
    }

    /**
     * Return low-stock and out-of-stock alert items sorted lowest stock first.
     * Counts individual variants for variant products, and base products when a product has no variants.
     */
    public function getAlertItems(?int $limit = null): Collection
    {
        $products = Product::with(['category', 'variants'])->get();
        $alerts = collect();

        foreach ($products as $product) {
            $categoryName = $product->category ? $product->category->name : 'Uncategorized';

            if ($product->variants->isNotEmpty()) {
                foreach ($product->variants as $variant) {
                    if ($variant->stock_qty <= $variant->low_stock_threshold) {
                        $alerts->push([
                            'type' => 'variant',
                            'id' => $variant->id,
                            'product_id' => $product->id,
                            'name' => $product->name,
                            'variant_label' => $variant->label,
                            'display_name' => $product->name . ' — ' . $variant->label,
                            'sku' => $variant->variant_sku ?: ($product->sku ?: $product->slug),
                            'category_name' => $categoryName,
                            'stock_qty' => (int) $variant->stock_qty,
                            'low_stock_threshold' => (int) $variant->low_stock_threshold,
                            'stock_status' => $variant->stock_status ?: 'In Stock',
                            'auto_out_of_stock' => (bool) $variant->auto_out_of_stock,
                        ]);
                    }
                }
            } elseif ($product->stock_qty <= $product->low_stock_threshold) {
                $alerts->push([
                    'type' => 'product',
                    'id' => $product->id,
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'variant_label' => null,
                    'display_name' => $product->name,
                    'sku' => $product->sku ?: $product->slug,
                    'category_name' => $categoryName,
                    'stock_qty' => (int) $product->stock_qty,
                    'low_stock_threshold' => (int) $product->low_stock_threshold,
                    'stock_status' => $product->stock_status ?: 'In Stock',
                    'auto_out_of_stock' => (bool) $product->auto_out_of_stock,
                ]);
            }
        }

        $sorted = $alerts->sort(function (array $a, array $b) {
            if ($a['stock_qty'] !== $b['stock_qty']) {
                return $a['stock_qty'] <=> $b['stock_qty'];
            }
            return strcmp($a['display_name'], $b['display_name']);
        })->values();

        return $limit !== null ? $sorted->take($limit)->values() : $sorted;
    }

    public function getAlertCount(): int
    {
        return $this->getAlertItems()->count();
    }

    /**
     * Counts used by Products Inventory filter tabs and header/sidebar indicators.
     */
    public function getInventorySummaryCounts(): array
    {
        $products = Product::with('variants')->get();

        $all = $products->count();
        $lowStockProducts = 0;
        $outOfStockProducts = 0;
        $preOrderProducts = 0;

        foreach ($products as $product) {
            if ($product->variants->isNotEmpty()) {
                $hasLow = $product->variants->contains(fn ($v) => $v->stock_qty <= $v->low_stock_threshold);
                $hasOut = $product->variants->contains(fn ($v) => $v->stock_status === 'Out of Stock') || $product->stock_status === 'Out of Stock';
                $hasPre = $product->variants->contains(fn ($v) => $v->stock_status === 'Pre-Order') || $product->stock_status === 'Pre-Order';

                if ($hasLow) {
                    $lowStockProducts++;
                }
                if ($hasOut) {
                    $outOfStockProducts++;
                }
                if ($hasPre) {
                    $preOrderProducts++;
                }
            } else {
                if ($product->stock_qty <= $product->low_stock_threshold) {
                    $lowStockProducts++;
                }
                if ($product->stock_status === 'Out of Stock') {
                    $outOfStockProducts++;
                }
                if ($product->stock_status === 'Pre-Order') {
                    $preOrderProducts++;
                }
            }
        }

        return [
            'all' => $all,
            'low_stock' => $lowStockProducts,
            'out_of_stock' => $outOfStockProducts,
            'pre_order' => $preOrderProducts,
            'alert_items' => $this->getAlertCount(),
        ];
    }
}

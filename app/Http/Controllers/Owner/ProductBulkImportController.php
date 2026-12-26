<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\AuditLogger;
use App\Services\InventoryService;
use App\Services\SpreadsheetXlsxService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductBulkImportController extends Controller
{
    public function __construct(
        private readonly SpreadsheetXlsxService $spreadsheetService,
        private readonly InventoryService $inventoryService
    ) {
    }

    public function index()
    {
        return view('owner.products.bulk-import');
    }

    public function downloadTemplate()
    {
        $binary = $this->spreadsheetService->buildTemplateBinary();

        return response($binary, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="bt-industrial-products-template.xlsx"',
            'Content-Length' => strlen($binary),
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }

    public function preview(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,csv,txt', 'max:10240'],
            'auto_create_categories' => ['nullable', 'boolean'],
        ]);

        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension());
        if ($ext === 'txt') {
            $ext = 'csv';
        }

        try {
            $parsed = $this->spreadsheetService->parseFile($file->getRealPath(), $ext);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to read spreadsheet: ' . $e->getMessage(),
            ], 422);
        }

        $rawRows = $parsed['rows'] ?? [];
        if (empty($rawRows)) {
            return response()->json([
                'message' => 'The uploaded file contains no product data rows.',
            ], 422);
        }

        $categoriesMap = Category::all()->keyBy(fn ($c) => strtolower(trim($c->name)));
        $existingSkus = Product::whereNotNull('sku')->pluck('id', 'sku')->mapWithKeys(fn ($id, $sku) => [strtolower(trim($sku)) => $id])->all();
        $autoCreateCategories = $request->boolean('auto_create_categories');

        $previewRows = [];
        $groupedProducts = [];

        foreach ($rawRows as $rIdx => $row) {
            $rowNum = $row['_row_number'] ?? ($rIdx + 2);
            $sku = trim((string) ($row['sku'] ?? ''));
            $name = trim((string) ($row['product_name'] ?? ''));
            $categoryName = trim((string) ($row['category'] ?? ''));
            $brand = trim((string) ($row['brand'] ?? ''));
            $variantLabel = trim((string) ($row['variant_label'] ?? '')) ?: 'Model / Option';
            $variantOption = trim((string) ($row['variant_option'] ?? ''));
            $variantImageUrl = trim((string) ($row['variant_image_url'] ?? '')) ?: null;
            $rawPrice = trim((string) ($row['price_lkr'] ?? ''));
            $stockStatus = trim((string) ($row['stock_status'] ?? 'In Stock'));
            $rawStockQty = trim((string) ($row['stock_qty'] ?? ''));
            $rawLowAlert = trim((string) ($row['low_stock_alert'] ?? ''));
            $featured = in_array(strtolower(trim((string) ($row['featured'] ?? ''))), ['1', 'true', 'yes', 'y'], true);

            $errors = [];
            $warnings = [];

            if ($name === '') {
                $errors[] = 'Product name cannot be empty';
            }

            $matchedCategory = $categoryName !== '' ? ($categoriesMap[strtolower($categoryName)] ?? null) : null;
            if ($categoryName === '') {
                $errors[] = 'Category column is required';
            } elseif (!$matchedCategory) {
                if ($autoCreateCategories) {
                    $warnings[] = "New category \"{$categoryName}\" will be created";
                } else {
                    $errors[] = "Unknown category: \"{$categoryName}\"";
                }
            }

            $cleanPrice = str_replace([',', 'LKR', 'lkr', ' '], '', $rawPrice);
            if ($cleanPrice === '') {
                $errors[] = 'Price column cannot be empty';
            } elseif (!is_numeric($cleanPrice) || (float) $cleanPrice < 0) {
                $errors[] = 'Invalid price value';
            }

            $stockQty = 0;
            $stockValid = true;
            if ($rawStockQty !== '') {
                if (!preg_match('/^\d+$/', $rawStockQty)) {
                    $errors[] = 'Invalid stock_qty (must be a non-negative integer)';
                    $stockValid = false;
                } else {
                    $stockQty = (int) $rawStockQty;
                }
            }

            $lowStockAlert = 5;
            if ($rawLowAlert !== '') {
                if (!preg_match('/^\d+$/', $rawLowAlert)) {
                    $errors[] = 'Invalid low_stock_alert (must be a non-negative integer)';
                    $stockValid = false;
                } else {
                    $lowStockAlert = (int) $rawLowAlert;
                }
            }

            if ($stockStatus === '') {
                $stockStatus = 'In Stock';
            } elseif (!in_array($stockStatus, Product::STOCK_STATUSES, true)) {
                $warnings[] = "Stock status \"{$stockStatus}\" defaulted to In Stock";
                $stockStatus = 'In Stock';
            }

            $resolvedStatus = $this->inventoryService->resolvePublicStatus(
                $stockStatus,
                $stockQty,
                true,
                null,
                null
            );

            if ($stockValid && $stockQty === 0 && $stockStatus === 'In Stock') {
                $warnings[] = 'stock_qty is 0: public status auto-switched to Out of Stock';
            }

            $isDuplicateSku = $sku !== '' && isset($existingSkus[strtolower($sku)]);
            if ($isDuplicateSku) {
                $warnings[] = "Duplicate SKU ({$sku})";
            }

            $status = !empty($errors) ? 'Error' : (!empty($warnings) ? 'Warning' : 'Valid');
            $details = !empty($errors)
                ? implode('; ', $errors)
                : (!empty($warnings) ? implode('; ', $warnings) : 'Ready to import');

            $displayName = $name !== '' ? $name : 'Unnamed Product';
            if ($variantOption !== '') {
                $displayName .= ' - ' . $variantOption;
            }

            $previewRows[] = [
                'rowNumber' => $rowNum,
                'productName' => $displayName,
                'category' => $categoryName ?: 'Missing',
                'priceFormatted' => ($cleanPrice !== '' && is_numeric($cleanPrice))
                    ? 'LKR ' . number_format((float) $cleanPrice, 2)
                    : 'Missing Price',
                'stockDisplay' => $stockValid ? "{$stockQty} (Min: {$lowStockAlert})" : 'Invalid',
                'status' => $status,
                'details' => $details,
                'isDuplicateSku' => $isDuplicateSku,
            ];

            if (!empty($errors)) {
                continue;
            }

            // Group variants sharing the same product_name (case-insensitive)
            $groupKey = strtolower($name);
            if (!isset($groupedProducts[$groupKey])) {
                $groupedProducts[$groupKey] = [
                    'name' => $name,
                    'sku' => $sku !== '' ? $sku : null,
                    'category_name' => $categoryName,
                    'category_id' => $matchedCategory?->id,
                    'brand' => $brand !== '' ? $brand : null,
                    'variant_label' => $variantLabel,
                    'price' => (float) $cleanPrice,
                    'stock_status' => $resolvedStatus,
                    'stock_qty' => $stockQty,
                    'low_stock_threshold' => $lowStockAlert,
                    'auto_out_of_stock' => true,
                    'is_featured' => $featured,
                    'introduction' => trim((string) ($row['introduction'] ?? '')) ?: null,
                    'performance_features' => $this->parsePerformanceFeatures((string) ($row['performance_features'] ?? '')),
                    'protections' => $this->parseSemicolonList((string) ($row['protections'] ?? '')),
                    'services_included' => $this->parseServicesIncluded((string) ($row['services_included'] ?? '')),
                    'specifications' => $this->parseTechSpecs((string) ($row['tech_specs'] ?? '')),
                    'primary_image_url' => trim((string) ($row['primary_image_url'] ?? '')) ?: null,
                    'gallery_image_urls' => $this->parseCommaList((string) ($row['gallery_image_urls'] ?? '')),
                    'datasheet_url' => trim((string) ($row['datasheet_url'] ?? '')) ?: null,
                    'variants' => [],
                    'has_duplicate_sku' => $isDuplicateSku,
                ];
            } else {
                if ((float) $cleanPrice < $groupedProducts[$groupKey]['price']) {
                    $groupedProducts[$groupKey]['price'] = (float) $cleanPrice;
                }
                if ($isDuplicateSku) {
                    $groupedProducts[$groupKey]['has_duplicate_sku'] = true;
                }
            }

            if ($variantOption !== '') {
                $groupedProducts[$groupKey]['variants'][] = [
                    'label' => $variantOption,
                    'variant_sku' => $sku !== '' ? $sku : null,
                    'image_url' => $variantImageUrl,
                    'price' => (float) $cleanPrice,
                    'stock_status' => $resolvedStatus,
                    'stock_qty' => $stockQty,
                    'low_stock_threshold' => $lowStockAlert,
                    'auto_out_of_stock' => true,
                ];
            }
        }

        $validCount = collect($previewRows)->whereIn('status', ['Valid', 'Warning'])->count();
        $warningCount = collect($previewRows)->where('status', 'Warning')->count();
        $errorCount = collect($previewRows)->where('status', 'Error')->count();

        $token = Str::random(32);
        Cache::put("bulk_import_{$token}", [
            'user_id' => $request->user()?->id,
            'auto_create_categories' => $autoCreateCategories,
            'products' => array_values($groupedProducts),
        ], now()->addMinutes(30));

        return response()->json([
            'token' => $token,
            'fileName' => $file->getClientOriginalName(),
            'fileSizeKb' => max(1, (int) round($file->getSize() / 1024)),
            'summary' => [
                'totalRows' => count($previewRows),
                'validRows' => $validCount,
                'warningRows' => $warningCount,
                'errorRows' => $errorCount,
                'groupedProducts' => count($groupedProducts),
            ],
            'rows' => $previewRows,
        ]);
    }

    public function execute(Request $request)
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'duplicate_mode' => ['required', 'in:skip,update'],
            'auto_create_categories' => ['nullable', 'boolean'],
        ]);

        $cached = Cache::pull("bulk_import_{$validated['token']}");
        if (!$cached || empty($cached['products'])) {
            return response()->json([
                'message' => 'Import session expired or no valid products to import. Please re-upload your file.',
            ], 422);
        }

        $duplicateMode = $validated['duplicate_mode'];
        $autoCreateCategories = $request->boolean('auto_create_categories', $cached['auto_create_categories'] ?? false);

        $createdCount = 0;
        $updatedCount = 0;
        $skippedCount = 0;

        DB::transaction(function () use ($cached, $duplicateMode, $autoCreateCategories, &$createdCount, &$updatedCount, &$skippedCount) {
            $categoriesByName = Category::all()->keyBy(fn ($c) => strtolower(trim($c->name)));

            foreach ($cached['products'] as $item) {
                $catKey = strtolower(trim($item['category_name']));
                $category = $categoriesByName[$catKey] ?? null;

                if (!$category && $autoCreateCategories && $item['category_name'] !== '') {
                    $slug = Str::slug($item['category_name']) ?: 'category';
                    $baseSlug = $slug;
                    $i = 1;
                    while (Category::where('slug', $slug)->exists()) {
                        $slug = $baseSlug . '-' . $i++;
                    }
                    $category = Category::create([
                        'name' => $item['category_name'],
                        'slug' => $slug,
                        'description' => 'Imported category',
                        'icon' => 'box',
                    ]);
                    $categoriesByName[$catKey] = $category;
                }

                if (!$category) {
                    $skippedCount++;
                    continue;
                }

                $existing = null;
                if (!empty($item['sku'])) {
                    $existing = Product::whereRaw('LOWER(sku) = ?', [strtolower($item['sku'])])->first();
                }

                if ($existing && $duplicateMode === 'skip') {
                    $skippedCount++;
                    continue;
                }

                $slug = Str::slug($item['name']) ?: 'product';
                $baseSlug = $slug;
                $c = 1;
                while (Product::where('slug', $slug)->when($existing, fn ($q) => $q->where('id', '!=', $existing->id))->exists()) {
                    $slug = $baseSlug . '-' . $c++;
                }

                $intro = $item['introduction'];
                $shortDesc = $intro ? Str::limit(trim(strip_tags($intro)), 240) : $item['name'];

                $resolvedStatus = $this->inventoryService->resolvePublicStatus(
                    $item['stock_status'],
                    (int) ($item['stock_qty'] ?? 0),
                    (bool) ($item['auto_out_of_stock'] ?? true),
                    $existing?->stock_status,
                    $existing?->stock_qty
                );

                $productData = [
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'slug' => $slug,
                    'sku' => $item['sku'],
                    'brand' => $item['brand'],
                    'variant_label' => $item['variant_label'] ?? 'Model / Option',
                    'description' => $shortDesc,
                    'introduction' => $intro,
                    'performance_features' => $item['performance_features'] ?: null,
                    'protections' => $item['protections'] ?: null,
                    'services_included' => $item['services_included'],
                    'specifications' => $item['specifications'] ?: [],
                    'price' => $item['price'],
                    'stock_status' => $resolvedStatus,
                    'stock_qty' => (int) ($item['stock_qty'] ?? 0),
                    'low_stock_threshold' => (int) ($item['low_stock_threshold'] ?? 5),
                    'auto_out_of_stock' => (bool) ($item['auto_out_of_stock'] ?? true),
                    'image' => $item['primary_image_url'] ?: ($existing?->image),
                    'datasheet_path' => $item['datasheet_url'] ?: ($existing?->datasheet_path),
                    'is_featured' => $item['is_featured'],
                ];

                if ($existing) {
                    $existing->update($productData);
                    $existing->variants()->delete();
                    foreach ($item['variants'] as $vIdx => $v) {
                        $existing->variants()->create(array_merge($v, ['sort_order' => $vIdx + 1]));
                    }
                    if (!empty($item['variants'])) {
                        $this->inventoryService->syncParentVariantSummaryStatus($existing);
                    }
                    if (!empty($item['gallery_image_urls'])) {
                        foreach ($item['gallery_image_urls'] as $imgUrl) {
                            $existing->galleryImages()->firstOrCreate(['image_path' => $imgUrl]);
                        }
                    }
                    $updatedCount++;
                } else {
                    $product = Product::create($productData);
                    foreach ($item['variants'] as $vIdx => $v) {
                        $product->variants()->create(array_merge($v, ['sort_order' => $vIdx + 1]));
                    }
                    if (!empty($item['variants'])) {
                        $this->inventoryService->syncParentVariantSummaryStatus($product);
                    }
                    if (!empty($item['gallery_image_urls'])) {
                        foreach ($item['gallery_image_urls'] as $imgUrl) {
                            $product->galleryImages()->create(['image_path' => $imgUrl]);
                        }
                    }
                    $createdCount++;
                }
            }
        });

        $totalImported = $createdCount + $updatedCount;
        AuditLogger::log(
            'bulk_import_completed',
            'Catalog',
            "Bulk import completed ({$totalImported} processed: {$createdCount} created, {$updatedCount} updated, {$skippedCount} skipped)",
            $request->user(),
            $request
        );

        return response()->json([
            'message' => 'Bulk import completed successfully.',
            'createdCount' => $createdCount,
            'updatedCount' => $updatedCount,
            'skippedCount' => $skippedCount,
        ]);
    }

    private function parseSemicolonList(string $raw): array
    {
        return collect(explode(';', $raw))
            ->map(fn ($v) => trim($v))
            ->filter(fn ($v) => $v !== '')
            ->values()
            ->all();
    }

    private function parseCommaList(string $raw): array
    {
        return collect(explode(',', $raw))
            ->map(fn ($v) => trim($v))
            ->filter(fn ($v) => $v !== '')
            ->values()
            ->all();
    }

    private function parsePerformanceFeatures(string $raw): array
    {
        $items = $this->parseSemicolonList($raw);
        $features = [];
        foreach ($items as $item) {
            if (str_contains($item, ':')) {
                [$title, $desc] = explode(':', $item, 2);
                $features[] = [
                    'title' => trim($title),
                    'description' => trim($desc),
                ];
            } else {
                $features[] = [
                    'title' => $item,
                    'description' => '',
                ];
            }
        }
        return $features;
    }

    private function parseTechSpecs(string $raw): array
    {
        $items = $this->parseSemicolonList($raw);
        $specs = [];
        foreach ($items as $item) {
            if (str_contains($item, ':')) {
                [$k, $v] = explode(':', $item, 2);
                if (trim($k) !== '') {
                    $specs[trim($k)] = trim($v);
                }
            }
        }
        return $specs;
    }

    private function parseServicesIncluded(string $raw): array
    {
        if (trim($raw) === '') {
            return Product::DEFAULT_SERVICES;
        }
        $flags = array_map('strtolower', $this->parseCommaList($raw));

        return [
            'phone_support' => in_array('phone', $flags, true) || in_array('phone_support', $flags, true),
            'engineer_support' => in_array('engineer', $flags, true) || in_array('engineer_support', $flags, true),
            'warranty_claims' => in_array('warranty', $flags, true) || in_array('warranty_claims', $flags, true),
            'custom_notes' => null,
        ];
    }
}

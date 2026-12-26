<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductGalleryImage;
use App\Models\ProductVariant;
use App\Services\AuditLogger;
use App\Services\InventoryService;
use App\Services\SpreadsheetXlsxService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function __construct(private readonly InventoryService $inventoryService)
    {
    }

    public function index(Request $request)
    {
        $categories = Category::all();
        $activeFilter = $request->input('filter', 'all');
        if (!in_array($activeFilter, ['all', 'low_stock', 'out_of_stock', 'pre_order'], true)) {
            $activeFilter = 'all';
        }

        $query = Product::query()->with(['category', 'galleryImages', 'variants']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('variants', function ($vq) use ($search) {
                        $vq->where('label', 'like', "%{$search}%")
                            ->orWhere('variant_sku', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        if ($activeFilter === 'low_stock') {
            $query->where(function ($q) {
                $q->where(function ($noVar) {
                    $noVar->doesntHave('variants')
                        ->whereColumn('stock_qty', '<=', 'low_stock_threshold');
                })->orWhereHas('variants', function ($vq) {
                    $vq->whereColumn('stock_qty', '<=', 'low_stock_threshold');
                });
            });
        } elseif ($activeFilter === 'out_of_stock') {
            $query->where(function ($q) {
                $q->where('stock_status', 'Out of Stock')
                    ->orWhereHas('variants', function ($vq) {
                        $vq->where('stock_status', 'Out of Stock');
                    });
            });
        } elseif ($activeFilter === 'pre_order') {
            $query->where(function ($q) {
                $q->where('stock_status', 'Pre-Order')
                    ->orWhereHas('variants', function ($vq) {
                        $vq->where('stock_status', 'Pre-Order');
                    });
            });
        }

        $products = $query->latest()->paginate(10)->withQueryString();
        $tabCounts = $this->inventoryService->getInventorySummaryCounts();

        return view('owner.products.index', compact('products', 'categories', 'tabCounts', 'activeFilter'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('owner.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateProductRequest($request);
        $autoOutOfStock = $request->boolean('auto_out_of_stock');
        $variantsData = $this->extractVariants($request, null, $autoOutOfStock);

        if ((!isset($validated['price']) || $validated['price'] === null || $validated['price'] === '') && !empty($variantsData)) {
            $validated['price'] = collect($variantsData)->min('price');
        }

        if (!isset($validated['price']) || $validated['price'] === null || $validated['price'] === '') {
            return back()->withErrors(['price' => 'Base Price (or at least one Variant Price) is required.'])->withInput();
        }

        $payload = $this->prepareProductPayload($request, $validated);

        $createdProduct = DB::transaction(function () use ($request, $payload, $variantsData) {
            $product = Product::create($payload);

            foreach ($variantsData as $idx => $variant) {
                $product->variants()->create(array_merge($variant, ['sort_order' => $idx + 1]));
            }

            if (!empty($variantsData)) {
                $this->inventoryService->syncParentVariantSummaryStatus($product);
            }

            if ($request->hasFile('gallery')) {
                foreach ($request->file('gallery') as $imageFile) {
                    $path = $imageFile->store('products/gallery', 'public');
                    $product->galleryImages()->create(['image_path' => $path]);
                }
            }

            return $product;
        });

        $skuLabel = $createdProduct->sku ?: $createdProduct->slug;
        $qtySummary = !empty($variantsData)
            ? collect($variantsData)->sum('stock_qty') . ' total across ' . count($variantsData) . ' variant(s)'
            : $createdProduct->stock_qty;

        AuditLogger::log(
            'product_created',
            'Catalog',
            "Created product \"{$createdProduct->name}\" (SKU: {$skuLabel}, Stock: {$qtySummary})",
            $request->user(),
            $request
        );

        return redirect()->route('owner.products.index', [], 303)->with('success', 'Product created successfully.');
    }

    public function edit(string $id)
    {
        $product = Product::with(['galleryImages', 'variants'])->findOrFail($id);
        $categories = Category::all();
        return view('owner.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, string $id)
    {
        $product = Product::with('variants')->findOrFail($id);
        $validated = $this->validateProductRequest($request, $product->id);
        $autoOutOfStock = $request->boolean('auto_out_of_stock');
        $variantsData = $this->extractVariants($request, $product, $autoOutOfStock);

        if ((!isset($validated['price']) || $validated['price'] === null || $validated['price'] === '') && !empty($variantsData)) {
            $validated['price'] = collect($variantsData)->min('price');
        }

        if (!isset($validated['price']) || $validated['price'] === null || $validated['price'] === '') {
            return back()->withErrors(['price' => 'Base Price (or at least one Variant Price) is required.'])->withInput();
        }

        $payload = $this->prepareProductPayload($request, $validated, $product);

        $oldVariantImages = $product->variants
            ->pluck('image_url')
            ->filter(fn ($p) => $p && !Str::startsWith($p, ['http://', 'https://']))
            ->values()
            ->all();

        $previousQty = (int) $product->stock_qty;
        $previousName = $product->name;

        DB::transaction(function () use ($request, $product, $payload, $variantsData) {
            $product->update($payload);

            $product->variants()->delete();
            foreach ($variantsData as $idx => $variant) {
                $product->variants()->create(array_merge($variant, ['sort_order' => $idx + 1]));
            }

            if (!empty($variantsData)) {
                $this->inventoryService->syncParentVariantSummaryStatus($product);
            }

            if ($request->hasFile('gallery')) {
                foreach ($request->file('gallery') as $imageFile) {
                    $path = $imageFile->store('products/gallery', 'public');
                    $product->galleryImages()->create(['image_path' => $path]);
                }
            }
        });

        $keptVariantImages = collect($variantsData)->pluck('image_url')->filter()->all();
        foreach ($oldVariantImages as $oldPath) {
            if (!in_array($oldPath, $keptVariantImages, true)) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        $product->refresh();
        $skuLabel = $product->sku ?: $product->slug;
        $stockNote = empty($variantsData) && $previousQty !== (int) $product->stock_qty
            ? " (Stock: {$previousQty} -> {$product->stock_qty})"
            : '';

        AuditLogger::log(
            'product_updated',
            'Catalog',
            "Updated product \"{$product->name}\" (SKU: {$skuLabel}){$stockNote}" . ($previousName !== $product->name ? " [renamed from {$previousName}]" : ''),
            $request->user(),
            $request
        );

        return redirect()->route('owner.products.index', [], 303)->with('success', 'Product updated successfully.');
    }

    public function updateStock(Request $request, string $id)
    {
        $validated = $request->validate([
            'stock_qty' => ['required', 'integer', 'min:0', 'max:1000000'],
            'low_stock_threshold' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ]);

        $product = Product::findOrFail($id);
        $newQty = (int) $validated['stock_qty'];
        $previousQty = (int) $product->stock_qty;
        $previousStatus = $product->stock_status ?? 'In Stock';

        $newStatus = $this->inventoryService->resolvePublicStatus(
            $previousStatus,
            $newQty,
            (bool) $product->auto_out_of_stock,
            $previousStatus,
            $previousQty
        );

        $updateData = [
            'stock_qty' => $newQty,
            'stock_status' => $newStatus,
        ];
        if (array_key_exists('low_stock_threshold', $validated) && $validated['low_stock_threshold'] !== null) {
            $updateData['low_stock_threshold'] = (int) $validated['low_stock_threshold'];
        }

        $product->update($updateData);
        $tabCounts = $this->inventoryService->getInventorySummaryCounts();
        $skuLabel = $product->sku ?: $product->slug;

        AuditLogger::log(
            'stock_updated',
            'Inventory',
            "Updated stock for \"{$product->name}\" (SKU: {$skuLabel}): {$previousQty} -> {$newQty} units ({$product->stock_status})",
            $request->user(),
            $request
        );

        return response()->json([
            'success' => true,
            'type' => 'product',
            'id' => $product->id,
            'product_id' => $product->id,
            'stock_qty' => (int) $product->stock_qty,
            'low_stock_threshold' => (int) $product->low_stock_threshold,
            'stock_status' => $product->stock_status,
            'is_low_stock' => $product->stock_qty <= $product->low_stock_threshold,
            'is_empty' => (int) $product->stock_qty === 0,
            'alert_count' => $tabCounts['alert_items'],
            'tab_counts' => $tabCounts,
        ]);
    }

    public function updateVariantStock(Request $request, string $id)
    {
        $validated = $request->validate([
            'stock_qty' => ['required', 'integer', 'min:0', 'max:1000000'],
            'low_stock_threshold' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ]);

        $variant = ProductVariant::with('product')->findOrFail($id);
        $newQty = (int) $validated['stock_qty'];
        $previousQty = (int) $variant->stock_qty;
        $previousStatus = $variant->stock_status ?? 'In Stock';

        $newStatus = $this->inventoryService->resolvePublicStatus(
            $previousStatus,
            $newQty,
            (bool) $variant->auto_out_of_stock,
            $previousStatus,
            $previousQty
        );

        $updateData = [
            'stock_qty' => $newQty,
            'stock_status' => $newStatus,
        ];
        if (array_key_exists('low_stock_threshold', $validated) && $validated['low_stock_threshold'] !== null) {
            $updateData['low_stock_threshold'] = (int) $validated['low_stock_threshold'];
        }

        $variant->update($updateData);
        $this->inventoryService->syncParentVariantSummaryStatus($variant->product);

        $parent = $variant->product->fresh('variants');
        $tabCounts = $this->inventoryService->getInventorySummaryCounts();
        $skuLabel = $variant->variant_sku ?: ($parent->sku ?: $parent->slug);

        AuditLogger::log(
            'stock_updated',
            'Inventory',
            "Updated stock for \"{$parent->name}\" [{$variant->label}] (SKU: {$skuLabel}): {$previousQty} -> {$newQty} units ({$variant->stock_status})",
            $request->user(),
            $request
        );

        return response()->json([
            'success' => true,
            'type' => 'variant',
            'id' => $variant->id,
            'product_id' => $variant->product_id,
            'stock_qty' => (int) $variant->stock_qty,
            'low_stock_threshold' => (int) $variant->low_stock_threshold,
            'stock_status' => $variant->stock_status,
            'is_low_stock' => $variant->stock_qty <= $variant->low_stock_threshold,
            'is_empty' => (int) $variant->stock_qty === 0,
            'parent_stock_status' => $parent->stock_status,
            'parent_total_stock' => (int) $parent->variants->sum('stock_qty'),
            'parent_low_alert_count' => $parent->variants->filter(fn ($v) => $v->stock_qty <= $v->low_stock_threshold)->count(),
            'alert_count' => $tabCounts['alert_items'],
            'tab_counts' => $tabCounts,
        ]);
    }

    public function destroy(string $id)
    {
        $product = Product::with(['galleryImages', 'variants'])->find($id);
        if (!$product) {
            return redirect()->route('owner.products.index', [], 303)->with('success', 'Product was already deleted.');
        }

        $deletedName = $product->name;
        $deletedSku = $product->sku ?: $product->slug;

        $product->deleteStoredFiles();
        $product->delete();

        AuditLogger::log(
            'product_deleted',
            'Catalog',
            "Deleted product \"{$deletedName}\" (SKU: {$deletedSku})",
            request()->user(),
            request()
        );

        return redirect()->route('owner.products.index', [], 303)->with('success', 'Product deleted successfully.');
    }

    public function export(Request $request, SpreadsheetXlsxService $xlsxService)
    {
        $products = Product::with(['category', 'galleryImages', 'variants'])
            ->latest()
            ->get();

        $binary = $xlsxService->buildInventoryExportBinary($products);
        $filename = 'bt-industrial-products-' . now()->format('Y-m-d') . '.xlsx';

        AuditLogger::log(
            'catalog_exported',
            'Catalog',
            'Exported ' . $products->count() . ' product(s) to Excel (' . $filename . ').',
            $request->user(),
            $request
        );

        return response($binary, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Length' => (string) strlen($binary),
        ]);
    }

    public function duplicate(Request $request, string $id)
    {
        $original = Product::with(['galleryImages', 'variants'])->findOrFail($id);

        $copyLocalAsset = static function (?string $path, string $folder): ?string {
            if (!$path) {
                return null;
            }
            if (Str::startsWith($path, ['http://', 'https://'])) {
                return $path;
            }
            if (!Storage::disk('public')->exists($path)) {
                return null;
            }
            $ext = pathinfo($path, PATHINFO_EXTENSION);
            $newPath = trim($folder, '/') . '/copy_' . Str::random(24) . ($ext ? '.' . $ext : '');
            Storage::disk('public')->copy($path, $newPath);
            return $newPath;
        };

        $copy = DB::transaction(function () use ($original, $copyLocalAsset) {
            $newName = Str::limit($original->name, 240, '') . ' (Copy)';
            $baseSlug = Str::slug($newName) ?: 'product-copy';
            $slug = $baseSlug;
            $counter = 1;
            while (Product::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter++;
            }

            $newSku = null;
            if ($original->sku) {
                $candidate = Str::limit($original->sku, 80, '') . '-COPY';
                $skuCounter = 1;
                while (Product::where('sku', $candidate)->exists()) {
                    $candidate = Str::limit($original->sku, 75, '') . '-COPY' . $skuCounter++;
                }
                $newSku = $candidate;
            }

            $duplicatedProduct = Product::create([
                'category_id' => $original->category_id,
                'name' => $newName,
                'slug' => $slug,
                'sku' => $newSku,
                'brand' => $original->brand,
                'variant_label' => $original->variant_label,
                'description' => $original->description,
                'introduction' => $original->introduction,
                'performance_features' => $original->performance_features,
                'protections' => $original->protections,
                'services_included' => $original->services_included,
                'specifications' => $original->specifications,
                'price' => $original->price,
                'stock_status' => $original->stock_status,
                'stock_qty' => $original->stock_qty,
                'low_stock_threshold' => $original->low_stock_threshold,
                'auto_out_of_stock' => $original->auto_out_of_stock,
                'image' => $copyLocalAsset($original->image, 'products'),
                'datasheet_path' => $copyLocalAsset($original->datasheet_path, 'products/datasheets'),
                'is_featured' => false,
            ]);

            foreach ($original->galleryImages as $galleryImage) {
                $copiedGalleryPath = $copyLocalAsset($galleryImage->image_path, 'products/gallery');
                if ($copiedGalleryPath) {
                    $duplicatedProduct->galleryImages()->create([
                        'image_path' => $copiedGalleryPath,
                    ]);
                }
            }

            foreach ($original->variants as $variant) {
                $duplicatedProduct->variants()->create([
                    'label' => $variant->label,
                    'variant_sku' => $variant->variant_sku ? ($variant->variant_sku . '-COPY') : null,
                    'image_url' => $copyLocalAsset($variant->image_url, 'products/variants'),
                    'price' => $variant->price,
                    'stock_status' => $variant->stock_status,
                    'stock_qty' => $variant->stock_qty,
                    'low_stock_threshold' => $variant->low_stock_threshold,
                    'auto_out_of_stock' => $variant->auto_out_of_stock,
                    'sort_order' => $variant->sort_order,
                ]);
            }

            return $duplicatedProduct;
        });

        AuditLogger::log(
            'product_duplicated',
            'Catalog',
            "Duplicated product \"{$original->name}\" as \"{$copy->name}\" (ID: {$copy->id}).",
            $request->user(),
            $request
        );

        return redirect()
            ->route('owner.products.edit', $copy->id)
            ->with('success', "Product duplicated as \"{$copy->name}\". Update SKU and pricing if needed.");
    }

    public function deleteGalleryImage(string $id)
    {
        $galleryImage = ProductGalleryImage::findOrFail($id);

        if (!Str::startsWith($galleryImage->image_path, ['http://', 'https://'])) {
            Storage::disk('public')->delete($galleryImage->image_path);
        }

        $galleryImage->delete();

        return response()->json(['success' => true]);
    }

    private function validateProductRequest(Request $request, ?int $ignoreId = null): array
    {
        $skuUniqueRule = Rule::unique('products', 'sku');
        if ($ignoreId) {
            $skuUniqueRule->ignore($ignoreId);
        }

        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:100', $skuUniqueRule],
            'brand' => ['nullable', 'string', 'max:100'],
            'variant_label' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'introduction' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'stock_status' => ['required', Rule::in(Product::STOCK_STATUSES)],
            'stock_qty' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'low_stock_threshold' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'auto_out_of_stock' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048', 'dimensions:max_width=2000,max_height=2000'],
            'datasheet_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
            'datasheet_url' => ['nullable', 'url', 'max:500'],
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:2048', 'dimensions:max_width=2000,max_height=2000'],
            'is_featured' => ['nullable', 'boolean'],
            'variant_prices.*' => ['nullable', 'numeric', 'min:0'],
            'variant_stock_qtys.*' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'variant_low_stock_thresholds.*' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'variants.*.price' => ['nullable', 'numeric', 'min:0'],
            'variants.*.stock_qty' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'variants.*.low_stock_threshold' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'variants.*.image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048', 'dimensions:max_width=2000,max_height=2000'],
        ]);
    }

    private function extractVariants(Request $request, ?Product $existing = null, bool $parentAutoOutOfStock = true): array
    {
        $existingVariantsById = $existing ? $existing->variants->keyBy('id') : collect();
        $variants = [];

        // New keyed structure supporting per-variant image files: variants[idx][...]
        $keyedVariants = $request->input('variants');
        if (is_array($keyedVariants) && !empty($keyedVariants)) {
            foreach ($keyedVariants as $idx => $row) {
                $label = trim((string) ($row['label'] ?? ''));
                $rawPrice = $row['price'] ?? null;
                if ($label === '' || $rawPrice === null || $rawPrice === '') {
                    continue;
                }

                $desiredStatus = $row['stock_status'] ?? 'In Stock';
                $qty = max(0, (int) ($row['stock_qty'] ?? 0));
                $threshold = isset($row['low_stock_threshold']) && $row['low_stock_threshold'] !== ''
                    ? max(0, (int) $row['low_stock_threshold'])
                    : 5;

                $prevVariantId = isset($row['id']) && is_numeric($row['id']) ? (int) $row['id'] : null;
                $prevVariant = $prevVariantId ? $existingVariantsById->get($prevVariantId) : null;

                $imageUrl = filled($row['existing_image_url'] ?? null)
                    ? trim((string) $row['existing_image_url'])
                    : $prevVariant?->image_url;

                if (($row['remove_image'] ?? '0') === '1') {
                    $imageUrl = null;
                }

                if ($request->hasFile("variants.{$idx}.image_file")) {
                    $imageUrl = $request->file("variants.{$idx}.image_file")->store('products/variants', 'public');
                }

                $resolvedStatus = $this->inventoryService->resolvePublicStatus(
                    $desiredStatus,
                    $qty,
                    $parentAutoOutOfStock,
                    $prevVariant?->stock_status,
                    $prevVariant?->stock_qty
                );

                $variants[] = [
                    'label' => $label,
                    'variant_sku' => filled($row['variant_sku'] ?? null) ? trim((string) $row['variant_sku']) : null,
                    'image_url' => $imageUrl,
                    'price' => (float) $rawPrice,
                    'stock_status' => $resolvedStatus,
                    'stock_qty' => $qty,
                    'low_stock_threshold' => $threshold,
                    'auto_out_of_stock' => $parentAutoOutOfStock,
                ];
            }

            return $variants;
        }

        // Backwards-compatible fallback for legacy flat arrays (variant_labels[] etc.)
        $ids = $request->input('variant_ids', []);
        $labels = $request->input('variant_labels', []);
        $skus = $request->input('variant_skus', []);
        $prices = $request->input('variant_prices', []);
        $statuses = $request->input('variant_statuses', []);
        $qtys = $request->input('variant_stock_qtys', []);
        $thresholds = $request->input('variant_low_stock_thresholds', []);

        foreach ($labels as $idx => $rawLabel) {
            $label = trim((string) $rawLabel);
            $rawPrice = $prices[$idx] ?? null;
            if ($label === '' || $rawPrice === null || $rawPrice === '') {
                continue;
            }

            $desiredStatus = $statuses[$idx] ?? 'In Stock';
            $qty = max(0, (int) ($qtys[$idx] ?? 0));
            $threshold = isset($thresholds[$idx]) && $thresholds[$idx] !== '' ? max(0, (int) $thresholds[$idx]) : 5;

            $prevVariantId = isset($ids[$idx]) && is_numeric($ids[$idx]) ? (int) $ids[$idx] : null;
            $prevVariant = $prevVariantId ? $existingVariantsById->get($prevVariantId) : null;

            $resolvedStatus = $this->inventoryService->resolvePublicStatus(
                $desiredStatus,
                $qty,
                $parentAutoOutOfStock,
                $prevVariant?->stock_status,
                $prevVariant?->stock_qty
            );

            $variants[] = [
                'label' => $label,
                'variant_sku' => filled($skus[$idx] ?? null) ? trim((string) $skus[$idx]) : null,
                'image_url' => $prevVariant?->image_url,
                'price' => (float) $rawPrice,
                'stock_status' => $resolvedStatus,
                'stock_qty' => $qty,
                'low_stock_threshold' => $threshold,
                'auto_out_of_stock' => $parentAutoOutOfStock,
            ];
        }

        return $variants;
    }

    private function prepareProductPayload(Request $request, array $validated, ?Product $existing = null): array
    {
        $slug = Str::slug($validated['name']);
        $originalSlug = $slug ?: 'product';
        $count = 1;
        while (Product::where('slug', $slug)->when($existing, fn ($q) => $q->where('id', '!=', $existing->id))->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        $imagePath = $existing?->image;
        if ($request->filled('cropped_primary_image')) {
            if ($existing?->image && !Str::startsWith($existing->image, ['http://', 'https://'])) {
                Storage::disk('public')->delete($existing->image);
            }
            $base64Image = $request->input('cropped_primary_image');
            @list(, $fileData) = explode(';', $base64Image);
            @list(, $fileData) = explode(',', $fileData ?? '');
            if ($fileData) {
                $imageName = 'products/cropped_' . Str::random(40) . '.jpg';
                Storage::disk('public')->put($imageName, base64_decode($fileData));
                $imagePath = $imageName;
            }
        } elseif ($request->hasFile('image')) {
            if ($existing?->image && !Str::startsWith($existing->image, ['http://', 'https://'])) {
                Storage::disk('public')->delete($existing->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $datasheetPath = $existing?->datasheet_path;
        if ($request->boolean('remove_datasheet') && $datasheetPath) {
            if (!Str::startsWith($datasheetPath, ['http://', 'https://'])) {
                Storage::disk('public')->delete($datasheetPath);
            }
            $datasheetPath = null;
        }
        if ($request->hasFile('datasheet_pdf')) {
            if ($datasheetPath && !Str::startsWith($datasheetPath, ['http://', 'https://'])) {
                Storage::disk('public')->delete($datasheetPath);
            }
            $datasheetPath = $request->file('datasheet_pdf')->store('products/datasheets', 'public');
        } elseif ($request->filled('datasheet_url')) {
            $datasheetPath = trim((string) $request->input('datasheet_url'));
        }

        // Performance Features (Title + Description pairs)
        $pfTitles = $request->input('pf_titles', []);
        $pfDescs = $request->input('pf_descriptions', []);
        $performanceFeatures = [];
        foreach ($pfTitles as $idx => $rawTitle) {
            $t = trim((string) $rawTitle);
            $d = trim((string) ($pfDescs[$idx] ?? ''));
            if ($t !== '' || $d !== '') {
                $performanceFeatures[] = ['title' => $t, 'description' => $d];
            }
        }

        // Protections (newline-separated items)
        $protectionsRaw = (string) $request->input('protections_text', '');
        $protections = collect(preg_split('/\r\n|\r|\n|;/', $protectionsRaw))
            ->map(fn ($line) => trim((string) $line))
            ->filter(fn ($line) => $line !== '')
            ->values()
            ->all();

        // Services Included
        $servicesIncluded = [
            'phone_support' => $request->boolean('service_phone'),
            'engineer_support' => $request->boolean('service_engineer'),
            'warranty_claims' => $request->boolean('service_warranty'),
            'custom_notes' => filled($request->input('service_custom_notes')) ? trim((string) $request->input('service_custom_notes')) : null,
        ];

        // Technical Specifications
        $specifications = [];
        if ($request->has('spec_keys') && $request->has('spec_values')) {
            foreach ($request->spec_keys as $index => $key) {
                if (trim((string) $key) !== '') {
                    $specifications[trim((string) $key)] = trim((string) ($request->spec_values[$index] ?? ''));
                }
            }
        }

        $introduction = filled($validated['introduction'] ?? null) ? trim((string) $validated['introduction']) : null;
        $shortDesc = filled($validated['description'] ?? null)
            ? trim((string) $validated['description'])
            : ($introduction ? Str::limit(trim(strip_tags($introduction)), 240) : '');

        $stockQty = max(0, (int) ($validated['stock_qty'] ?? 0));
        $lowThreshold = isset($validated['low_stock_threshold']) && $validated['low_stock_threshold'] !== null
            ? max(0, (int) $validated['low_stock_threshold'])
            : 5;
        $autoOutOfStock = $request->boolean('auto_out_of_stock');

        $resolvedStatus = $this->inventoryService->resolvePublicStatus(
            $validated['stock_status'],
            $stockQty,
            $autoOutOfStock,
            $existing?->stock_status,
            $existing?->stock_qty
        );

        return [
            'category_id' => $validated['category_id'],
            'name' => trim($validated['name']),
            'slug' => $slug,
            'sku' => filled($validated['sku'] ?? null) ? trim((string) $validated['sku']) : null,
            'brand' => filled($validated['brand'] ?? null) ? trim((string) $validated['brand']) : null,
            'variant_label' => filled($validated['variant_label'] ?? null) ? trim((string) $validated['variant_label']) : 'Model / Option',
            'description' => $shortDesc,
            'introduction' => $introduction,
            'performance_features' => !empty($performanceFeatures) ? $performanceFeatures : null,
            'protections' => !empty($protections) ? $protections : null,
            'services_included' => $servicesIncluded,
            'specifications' => $specifications,
            'price' => (float) $validated['price'],
            'stock_status' => $resolvedStatus,
            'stock_qty' => $stockQty,
            'low_stock_threshold' => $lowThreshold,
            'auto_out_of_stock' => $autoOutOfStock,
            'image' => $imagePath,
            'datasheet_path' => $datasheetPath,
            'is_featured' => $request->has('is_featured'),
        ];
    }
}

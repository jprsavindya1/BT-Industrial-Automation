<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductGalleryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $query = Product::query()->with(['category', 'galleryImages', 'variants']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        $products = $query->latest()->paginate(10)->withQueryString();

        return view('owner.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('owner.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateProductRequest($request);
        $variantsData = $this->extractVariants($request);

        if ((!isset($validated['price']) || $validated['price'] === null || $validated['price'] === '') && !empty($variantsData)) {
            $validated['price'] = collect($variantsData)->min('price');
        }

        if (!isset($validated['price']) || $validated['price'] === null || $validated['price'] === '') {
            return back()->withErrors(['price' => 'Base Price (or at least one Variant Price) is required.'])->withInput();
        }

        $payload = $this->prepareProductPayload($request, $validated);

        DB::transaction(function () use ($request, $payload, $variantsData) {
            $product = Product::create($payload);

            foreach ($variantsData as $idx => $variant) {
                $product->variants()->create(array_merge($variant, ['sort_order' => $idx + 1]));
            }

            if ($request->hasFile('gallery')) {
                foreach ($request->file('gallery') as $imageFile) {
                    $path = $imageFile->store('products/gallery', 'public');
                    $product->galleryImages()->create(['image_path' => $path]);
                }
            }
        });

        return redirect()->route('owner.products.index')->with('success', 'Product created successfully.');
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
        $variantsData = $this->extractVariants($request);

        if ((!isset($validated['price']) || $validated['price'] === null || $validated['price'] === '') && !empty($variantsData)) {
            $validated['price'] = collect($variantsData)->min('price');
        }

        if (!isset($validated['price']) || $validated['price'] === null || $validated['price'] === '') {
            return back()->withErrors(['price' => 'Base Price (or at least one Variant Price) is required.'])->withInput();
        }

        $payload = $this->prepareProductPayload($request, $validated, $product);

        DB::transaction(function () use ($request, $product, $payload, $variantsData) {
            $product->update($payload);

            $product->variants()->delete();
            foreach ($variantsData as $idx => $variant) {
                $product->variants()->create(array_merge($variant, ['sort_order' => $idx + 1]));
            }

            if ($request->hasFile('gallery')) {
                foreach ($request->file('gallery') as $imageFile) {
                    $path = $imageFile->store('products/gallery', 'public');
                    $product->galleryImages()->create(['image_path' => $path]);
                }
            }
        });

        return redirect()->route('owner.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(string $id)
    {
        $product = Product::with('galleryImages')->findOrFail($id);

        if ($product->image && !Str::startsWith($product->image, ['http://', 'https://'])) {
            Storage::disk('public')->delete($product->image);
        }

        if ($product->datasheet_path && !Str::startsWith($product->datasheet_path, ['http://', 'https://'])) {
            Storage::disk('public')->delete($product->datasheet_path);
        }

        foreach ($product->galleryImages as $galleryImage) {
            if (!Str::startsWith($galleryImage->image_path, ['http://', 'https://'])) {
                Storage::disk('public')->delete($galleryImage->image_path);
            }
        }

        $product->delete();

        return redirect()->route('owner.products.index')->with('success', 'Product deleted successfully.');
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
            'description' => ['nullable', 'string'],
            'introduction' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'stock_status' => ['required', Rule::in(Product::STOCK_STATUSES)],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048', 'dimensions:max_width=2000,max_height=2000'],
            'datasheet_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
            'datasheet_url' => ['nullable', 'url', 'max:500'],
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:2048', 'dimensions:max_width=2000,max_height=2000'],
            'is_featured' => ['nullable', 'boolean'],
            'variant_prices.*' => ['nullable', 'numeric', 'min:0'],
        ]);
    }

    private function extractVariants(Request $request): array
    {
        $labels = $request->input('variant_labels', []);
        $skus = $request->input('variant_skus', []);
        $prices = $request->input('variant_prices', []);
        $statuses = $request->input('variant_statuses', []);

        $variants = [];
        foreach ($labels as $idx => $rawLabel) {
            $label = trim((string) $rawLabel);
            $rawPrice = $prices[$idx] ?? null;
            if ($label === '' || $rawPrice === null || $rawPrice === '') {
                continue;
            }
            $status = $statuses[$idx] ?? 'In Stock';
            if (!in_array($status, Product::STOCK_STATUSES, true)) {
                $status = 'In Stock';
            }

            $variants[] = [
                'label' => $label,
                'variant_sku' => filled($skus[$idx] ?? null) ? trim((string) $skus[$idx]) : null,
                'price' => (float) $rawPrice,
                'stock_status' => $status,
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

        return [
            'category_id' => $validated['category_id'],
            'name' => trim($validated['name']),
            'slug' => $slug,
            'sku' => filled($validated['sku'] ?? null) ? trim((string) $validated['sku']) : null,
            'brand' => filled($validated['brand'] ?? null) ? trim((string) $validated['brand']) : null,
            'description' => $shortDesc,
            'introduction' => $introduction,
            'performance_features' => !empty($performanceFeatures) ? $performanceFeatures : null,
            'protections' => !empty($protections) ? $protections : null,
            'services_included' => $servicesIncluded,
            'specifications' => $specifications,
            'price' => (float) $validated['price'],
            'stock_status' => $validated['stock_status'],
            'image' => $imagePath,
            'datasheet_path' => $datasheetPath,
            'is_featured' => $request->has('is_featured'),
        ];
    }
}

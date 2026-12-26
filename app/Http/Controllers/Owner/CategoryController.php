<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\CategoryIcon;
use App\Services\AuditLogger;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->get();
        $categoryIcons = CategoryIcon::orderBy('id')->get();
        return view('owner.categories.index', compact('categories', 'categoryIcons'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
            'description' => ['nullable', 'string'],
            'icon' => ['required', 'string', 'max:80'],
        ]);

        $slug = Str::slug($validated['name']);
        $originalSlug = $slug;
        $count = 1;
        while (Category::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }
        $validated['slug'] = $slug;

        $category = Category::create($validated);

        AuditLogger::log(
            'category_created',
            'Categories',
            "Created category {$category->name}.",
            $request->user(),
            $request
        );

        return redirect()->route('owner.categories.index')->with('success', 'Category created successfully.');
    }

    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name,' . $category->id],
            'description' => ['nullable', 'string'],
            'icon' => ['required', 'string', 'max:80'],
        ]);

        $slug = Str::slug($validated['name']);
        $originalSlug = $slug;
        $count = 1;
        while (Category::where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }
        $validated['slug'] = $slug;

        $category->update($validated);

        AuditLogger::log(
            'category_updated',
            'Categories',
            "Updated category {$category->name}.",
            $request->user(),
            $request
        );

        return redirect()->route('owner.categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(string $id)
    {
        $category = Category::with(['products.galleryImages', 'products.variants'])->findOrFail($id);
        $categoryName = $category->name;
        $productCount = $category->products->count();

        foreach ($category->products as $product) {
            $product->deleteStoredFiles();
        }

        $category->delete();

        AuditLogger::log(
            'category_deleted',
            'Categories',
            "Deleted category {$categoryName} along with {$productCount} product(s).",
            request()->user(),
            request()
        );

        return redirect()->route('owner.categories.index')->with('success', 'Category and its related products deleted successfully.');
    }
}

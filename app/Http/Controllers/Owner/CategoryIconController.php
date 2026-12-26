<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CategoryIcon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryIconController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:80'],
            'icon_file' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:1024'],
            'svg_path' => ['nullable', 'string', 'max:3000'],
        ]);

        if (!$request->hasFile('icon_file') && !filled($validated['svg_path'] ?? null)) {
            return response()->json([
                'message' => 'Please upload an icon image/SVG file or paste an SVG path.',
            ], 422);
        }

        $label = trim($validated['label']);
        $baseSlug = Str::slug($label) ?: 'custom-icon';
        $slug = $baseSlug;
        $counter = 1;
        while (CategoryIcon::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $imagePath = null;
        $svgPaths = null;

        if ($request->hasFile('icon_file')) {
            $imagePath = $request->file('icon_file')->store('category-icons', 'public');
        } else {
            $rawSvg = trim((string) $validated['svg_path']);
            $extracted = [];

            if (stripos($rawSvg, '<svg') !== false || stripos($rawSvg, '<path') !== false) {
                preg_match_all('/\sd\s*=\s*["\']([^"\']+)["\']/i', $rawSvg, $matches);
                $extracted = $matches[1] ?? [];
            } else {
                $extracted = [$rawSvg];
            }

            $cleanPaths = [];
            foreach ($extracted as $p) {
                $p = trim($p);
                if ($p !== '' && preg_match('/^[a-zA-Z0-9\s.,\-]+$/', $p)) {
                    $cleanPaths[] = $p;
                }
            }

            if (empty($cleanPaths)) {
                return response()->json([
                    'message' => 'Could not parse a valid SVG path. Please upload an image/SVG file or enter a valid SVG <path d="..."> value.',
                ], 422);
            }

            $svgPaths = $cleanPaths;
        }

        $icon = CategoryIcon::create([
            'slug' => $slug,
            'label' => $label,
            'svg_paths' => $svgPaths,
            'image_path' => $imagePath,
            'is_default' => false,
        ]);

        CategoryIcon::clearRequestCache();

        return response()->json([
            'message' => "Icon \"{$icon->label}\" added to library.",
            'icon' => [
                'id' => $icon->id,
                'slug' => $icon->slug,
                'label' => $icon->label,
                'svg_paths' => $icon->svg_paths,
                'image_url' => $icon->image_path ? asset('storage/' . $icon->image_path) : null,
                'is_default' => (bool) $icon->is_default,
            ],
        ], 201);
    }

    public function destroy($id)
    {
        $icon = CategoryIcon::findOrFail($id);

        if ($icon->is_default) {
            return response()->json([
                'message' => 'Built-in preset icons cannot be deleted.',
            ], 422);
        }

        Category::where('icon', $icon->slug)->update(['icon' => 'tool']);

        if ($icon->image_path && Storage::disk('public')->exists($icon->image_path)) {
            Storage::disk('public')->delete($icon->image_path);
        }

        $deletedSlug = $icon->slug;
        $label = $icon->label;
        $icon->delete();
        CategoryIcon::clearRequestCache();

        return response()->json([
            'message' => "Custom icon \"{$label}\" removed.",
            'deletedSlug' => $deletedSlug,
        ]);
    }
}

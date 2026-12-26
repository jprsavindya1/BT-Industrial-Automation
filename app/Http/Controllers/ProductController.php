<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Category;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\Inquiry;
use App\Models\SoftwareDownload;
use App\Models\BusinessHour;
use App\Models\SiteSetting;

class ProductController extends Controller
{
    public function home()
    {
        $categories = Category::withCount('products')->take(8)->get();
        $featuredProducts = Product::where('is_featured', true)->with(['category', 'galleryImages', 'variants'])->take(4)->get();
        $testimonials = Testimonial::where('is_approved', true)->latest()->get();
        return view('home', compact('categories', 'featuredProducts', 'testimonials'));
    }

    public function index(Request $request)
    {
        $categories = Category::all();
        $query = Product::query()->with(['category', 'galleryImages', 'variants']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $categorySlug = $request->input('category');
            $query->whereHas('category', function($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->input('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->input('max_price'));
        }

        if ($request->filled('featured')) {
            $query->where('is_featured', $request->input('featured') == '1');
        }

        $query->wherePublicAvailability(
            $request->boolean('in_stock'),
            $request->boolean('pre_order')
        );

        if ($request->filled('sort')) {
            switch ($request->input('sort')) {
                case 'price_low':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_high':
                    $query->orderBy('price', 'desc');
                    break;
                case 'latest':
                default:
                    $query->latest();
                    break;
            }
        } else {
            $query->latest();
        }

        $products = $query->paginate(12)->withQueryString();

        return view('catalog', compact('products', 'categories'));
    }

    public function suggestions(Request $request)
    {
        $search = trim($request->input('query', ''));
        
        if (strlen($search) < 2) {
            return response()->json([]);
        }

        $products = Product::with(['category', 'galleryImages', 'variants'])
            ->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%");
            })
            ->take(6)
            ->get()
            ->map(function($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'price' => number_format($product->effective_price, 2),
                    'image' => $product->primary_image_url,
                    'category' => $product->category ? $product->category->name : 'Uncategorized',
                    'stock_status' => $product->public_availability_status,
                    'url' => route('products.show', $product->slug)
                ];
            });

        return response()->json($products);
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)->with(['category', 'galleryImages', 'variants'])->firstOrFail();
        $firstVariant = $product->variants->first();
        $displayPrice = $firstVariant ? (float) $firstVariant->price : $product->effective_price;
        $displaySku = $firstVariant && $firstVariant->variant_sku ? $firstVariant->variant_sku : $product->sku;

        // Build the WhatsApp message (Sri Lanka number)
        $whatsappNumber = '94703850140';
        $message = "Hi BT Industrial Automation,\n\nI am interested in the following product:\n";
        $message .= "*Product:* {$product->name}\n";
        if ($product->brand) {
            $message .= "*Brand:* {$product->brand}\n";
        }
        if ($displaySku) {
            $message .= "*SKU:* {$displaySku}\n";
        }
        if ($firstVariant) {
            $message .= "*{$product->resolved_variant_label}:* {$firstVariant->label}\n";
        }
        if ($displayPrice > 0) {
            $message .= "*Price:* LKR " . number_format($displayPrice, 2) . "\n";
        }
        $message .= "*Quantity:* 1\n";
        $message .= "*Link:* " . route('products.show', $product->slug) . "\n\nPlease let me know how I can order this.";

        $whatsappUrl = "https://wa.me/{$whatsappNumber}?text=" . urlencode($message);

        // Related products in the same category
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with(['category', 'galleryImages', 'variants'])
            ->take(4)
            ->get();

        return view('product-detail', compact('product', 'whatsappUrl', 'whatsappNumber', 'relatedProducts'));
    }

    public function contact()
    {
        $businessHours = BusinessHour::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $businessHoursNote = SiteSetting::getValue(
            'business_hours_note',
            'We are open daily for component inquiries, consultation, and engineering support.'
        );

        return view('contact', compact('businessHours', 'businessHoursNote'));
    }

    public function downloads()
    {
        $downloads = SoftwareDownload::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id', 'asc')
            ->get();

        return view('downloads', compact('downloads'));
    }

    public function storeInquiry(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'message' => 'required|string|min:10',
        ]);

        Inquiry::create($validated);

        return back()->with('success', 'Your inquiry has been submitted successfully! We will contact you soon.');
    }
}

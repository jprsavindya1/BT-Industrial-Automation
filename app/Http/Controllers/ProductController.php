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
use Illuminate\Support\Facades\Mail;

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
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhereHas('variants', function ($vq) use ($search) {
                      $vq->where('label', 'like', "%{$search}%")
                         ->orWhere('variant_sku', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('category')) {
            $categorySlug = $request->input('category');
            $query->whereHas('category', function($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        if ($request->filled('min_price')) {
            $min = (float) $request->input('min_price');
            $query->where(function ($q) use ($min) {
                $q->where('price', '>=', $min)
                  ->orWhereHas('variants', fn ($vq) => $vq->where('price', '>=', $min));
            });
        }

        if ($request->filled('max_price')) {
            $max = (float) $request->input('max_price');
            $query->where(function ($q) use ($max) {
                $q->where(function ($baseQ) use ($max) {
                    $baseQ->doesntHave('variants')->where('price', '<=', $max);
                })->orWhereHas('variants', fn ($vq) => $vq->where('price', '<=', $max));
            });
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
            ->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhereHas('variants', function ($vq) use ($search) {
                      $vq->where('label', 'like', "%{$search}%")
                         ->orWhere('variant_sku', 'like', "%{$search}%");
                  });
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

        // Build the WhatsApp message using dynamic company WhatsApp number
        $siteContact = SiteSetting::getCompanyContact();
        $whatsappNumber = $siteContact['whatsapp'];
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
        // Silent honeypot check against automated bots
        if ($request->filled('website_url')) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => 'Your inquiry has been submitted successfully! We will contact you soon.']);
            }
            return back()->with('success', 'Your inquiry has been submitted successfully! We will contact you soon.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'message' => 'required|string|min:10|max:5000',
            'quote_items' => 'nullable|string|max:10000',
        ]);

        $messageBody = trim($validated['message']);
        if (!empty($validated['quote_items'])) {
            $decodedItems = json_decode($validated['quote_items'], true);
            if (is_array($decodedItems) && count($decodedItems) > 0) {
                $lines = [];
                foreach ($decodedItems as $item) {
                    if (!is_array($item) || empty($item['name'])) {
                        continue;
                    }
                    $qty = max(1, (int) ($item['qty'] ?? 1));
                    $variant = !empty($item['variant_label']) ? " [{$item['variant_label']}]" : '';
                    $sku = !empty($item['sku']) ? " (SKU: {$item['sku']})" : '';
                    $lines[] = "- {$qty}x {$item['name']}{$variant}{$sku}";
                }
                if (!empty($lines)) {
                    $messageBody .= "\n\n--- Requested Quote / BOM Items ---\n" . implode("\n", $lines);
                }
            }
        }

        $inquiry = Inquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'message' => $messageBody,
        ]);

        $notifyEmail = SiteSetting::getCompanyContact()['notification_email'] ?? null;
        if ($notifyEmail && filter_var($notifyEmail, FILTER_VALIDATE_EMAIL) && config('mail.default') !== 'log') {
            try {
                Mail::raw(
                    "New Customer Inquiry (#{$inquiry->id})\n\nName: {$inquiry->name}\nEmail: {$inquiry->email}\nPhone: " . ($inquiry->phone ?: 'N/A') . "\n\nMessage:\n{$inquiry->message}",
                    function ($mail) use ($notifyEmail, $inquiry) {
                        $mail->to($notifyEmail)->subject("New BT Industrial Inquiry from {$inquiry->name}");
                    }
                );
            } catch (\Throwable) {
                // Keep customer form submission resilient even if SMTP fails
            }
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => 'Your inquiry has been submitted successfully! We will contact you soon.',
                'inquiryId' => $inquiry->id,
            ]);
        }

        return back()->with('success', 'Your inquiry has been submitted successfully! We will contact you soon.');
    }

    public function policies()
    {
        return view('policies');
    }

    public function sitemap()
    {
        $categories = Category::select(['slug', 'updated_at'])->get();
        $products = Product::select(['slug', 'updated_at'])->latest('updated_at')->get();

        $urls = [
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'daily', 'lastmod' => now()->toAtomString()],
            ['loc' => route('products.index'), 'priority' => '0.9', 'changefreq' => 'daily', 'lastmod' => now()->toAtomString()],
            ['loc' => route('vfd-repair'), 'priority' => '0.9', 'changefreq' => 'weekly', 'lastmod' => now()->toAtomString()],
            ['loc' => route('downloads'), 'priority' => '0.8', 'changefreq' => 'weekly', 'lastmod' => now()->toAtomString()],
            ['loc' => route('contact'), 'priority' => '0.7', 'changefreq' => 'monthly', 'lastmod' => now()->toAtomString()],
            ['loc' => route('policies'), 'priority' => '0.5', 'changefreq' => 'monthly', 'lastmod' => now()->toAtomString()],
        ];

        foreach ($categories as $category) {
            $urls[] = [
                'loc' => route('products.index', ['category' => $category->slug]),
                'priority' => '0.8',
                'changefreq' => 'weekly',
                'lastmod' => optional($category->updated_at)->toAtomString() ?? now()->toAtomString(),
            ];
        }

        foreach ($products as $product) {
            $urls[] = [
                'loc' => route('products.show', $product->slug),
                'priority' => '0.8',
                'changefreq' => 'weekly',
                'lastmod' => optional($product->updated_at)->toAtomString() ?? now()->toAtomString(),
            ];
        }

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots()
    {
        $content = implode("\n", [
            'User-agent: *',
            'Disallow: /owner',
            'Disallow: /owner/',
            'Disallow: /admin',
            'Disallow: /admin/',
            'Disallow: /login',
            'Disallow: /api/',
            '',
            'Sitemap: ' . route('sitemap'),
            '',
        ]);

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }
}

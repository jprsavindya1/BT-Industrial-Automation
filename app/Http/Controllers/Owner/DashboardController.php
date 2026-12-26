<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Inquiry;
use App\Models\Product;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class DashboardController extends Controller
{
    public function __construct(private readonly InventoryService $inventoryService)
    {
    }

    public function index()
    {
        $productsCount = Product::count();
        $featuredCount = Product::where('is_featured', true)->count();
        $categoriesCount = Category::count();

        $latestProducts = Product::latest()->take(5)->with(['category', 'variants'])->get();

        $inquiriesCount = Inquiry::count();
        $unreadInquiriesCount = Inquiry::where('is_read', false)->count();
        $latestInquiries = Inquiry::latest()->take(5)->get();

        $lowStockAlerts = $this->inventoryService->getAlertItems();
        $lowStockAlertCount = $lowStockAlerts->count();

        return view('owner.dashboard', compact(
            'productsCount',
            'featuredCount',
            'categoriesCount',
            'latestProducts',
            'inquiriesCount',
            'unreadInquiriesCount',
            'latestInquiries',
            'lowStockAlerts',
            'lowStockAlertCount'
        ));
    }

    public function settings()
    {
        return view('owner.settings');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Password updated successfully.');
    }
}

<?php

namespace App\Providers;

use App\Models\SiteSetting;
use App\Services\InventoryService;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);

        if (app()->environment('production') || str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        Password::defaults(function () {
            return Password::min(10)->mixedCase()->numbers();
        });

        View::composer(['layouts.app', 'home', 'catalog', 'product-detail', 'downloads', 'contact', 'vfd-repair', 'policies'], function ($view) {
            if (!Schema::hasTable('site_settings')) {
                return;
            }
            $view->with('siteContact', SiteSetting::getCompanyContact());
        });

        View::composer('layouts.owner', function ($view) {
            if (!Schema::hasColumn('products', 'stock_qty')) {
                $view->with([
                    'headerLowStockCount' => 0,
                    'headerLowStockAlerts' => collect(),
                ]);
                return;
            }

            $inventoryService = app(InventoryService::class);
            $allAlerts = $inventoryService->getAlertItems();

            $view->with([
                'headerLowStockCount' => $allAlerts->count(),
                'headerLowStockAlerts' => $allAlerts->take(6),
            ]);
        });
    }
}

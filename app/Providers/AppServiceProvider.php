<?php

namespace App\Providers;

use App\Services\InventoryService;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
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

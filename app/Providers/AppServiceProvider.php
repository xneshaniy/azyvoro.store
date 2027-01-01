<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\StoreSetting;
use App\Services\CartService;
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
        View::composer(['layouts.store', 'storefront.*'], function ($view) {
            try {
                if (! Schema::hasTable('categories')) {
                    return;
                }
                $cart = app(CartService::class)->summary();
                $navCategories = Category::active()
                    ->topLevel()
                    ->orderBy('sort_order')
                    ->take(6)
                    ->get();

                $view->with([
                    'cartCount' => $cart['count'],
                    'navCategories' => $navCategories,
                    'announcementBar' => StoreSetting::getValue('announcement_bar', 'Nationwide Delivery Across Pakistan · Free Shipping Over Rs. 25,000'),
                    'storePhone' => StoreSetting::getValue('store_phone', '+92 300 8459210'),
                    'storeEmail' => StoreSetting::getValue('store_email', 'info@azyvoro.store'),
                    'storeAddress' => StoreSetting::getValue('store_address', 'Lahore, Pakistan'),
                ]);
            } catch (\Throwable) {
                // Ignore during bootstrap/migrations
            }
        });
    }
}

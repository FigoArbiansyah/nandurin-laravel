<?php

namespace App\Providers;

use App\Models\Product;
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
        View::composer('partials.navbar', function ($view) {
            $navLowStockProducts = Product::with('uom')
                ->whereColumn('current_stock', '<=', 'min_stock')
                ->orderBy('current_stock')
                ->take(5)
                ->get();

            $navLowStockCount = Product::whereColumn('current_stock', '<=', 'min_stock')->count();

            $view->with(compact('navLowStockProducts', 'navLowStockCount'));
        });
    }
}

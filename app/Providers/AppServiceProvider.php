<?php

namespace App\Providers;

use App\Services\CartService;
use Illuminate\Support\Facades\Blade;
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
        Blade::directive('rupiah', function ($expression) {
            return "<?php echo 'Rp' . number_format((int) ({$expression}), 0, ',', '.'); ?>";
        });

        // Bagikan jumlah item keranjang ke header layout
        View::composer(['components.layouts.app', 'layouts.app'], function ($view) {
            $view->with('cartCount', app(CartService::class)->getTotalQty());
        });
    }
}

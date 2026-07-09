<?php

namespace App\Providers;

use App\Services\CartService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CartService::class, fn () => new CartService());
    }

    public function boot(): void
    {
        // Every page's navbar (cart icon + count) and the cart drawer
        // partial need cart data, so we share it via a view composer
        // instead of repeating it in every controller.
        View::composer(['partials.navbar', 'partials.cart-drawer'], function ($view) {
            $view->with('cart', app(CartService::class));
        });

        // Laravel's built-in pagination views use Tailwind classes, which
        // this pure-CSS project doesn't load. Use our own instead.
        Paginator::defaultView('pagination.schoolstash');
        Paginator::defaultSimpleView('pagination.schoolstash');
    }
}

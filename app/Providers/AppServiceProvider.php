<?php

namespace App\Providers;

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
        // Register the cart composer for all views
        view()->composer('*', \App\Http\View\Composers\CartComposer::class);
        
        // Register the auth composer for all views
        view()->composer('*', \App\Http\View\Composers\AuthComposer::class);
    }
}

<?php

namespace App\Providers;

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
        // Share adaptive accessibility config with every Blade view so any
        // template can check $adaptiveEnabled or read $struggleThresholds
        // without needing to pass them explicitly from each route closure.
        View::share('adaptiveEnabled', config('accessibility.adaptive_mode_enabled', true));
        View::share('struggleThresholds', config('accessibility.thresholds', []));
    }
}

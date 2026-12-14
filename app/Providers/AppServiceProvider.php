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
        require_once app_path('Helpers/TerbilangHelper.php');
        \Illuminate\Support\Facades\View::share('activeTheme', \App\Support\ThemeManager::DEFAULT_THEME);
        \Illuminate\Support\Facades\View::share('availableThemes', \App\Support\ThemeManager::all());
        try {
            \Illuminate\Support\Facades\View::share('globalStore', \App\Models\Store::first());
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\View::share('globalStore', null);
        }
    }
}

<?php

namespace App\Providers;

use Illuminate\Contracts\View\View;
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
        $sidebar = config('tcis.sidebar');
        $app_name = config('app.name');
        $app_url = config('app.url');
        view()->composer('*', function ($view) use ($app_name, $sidebar, $app_url) {
            $view->with('sidebar', $sidebar);
            $view->with('app_name', $app_name);
            $view->with('app_url', $app_url);
        });
    }
}
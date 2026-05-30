<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Setting;
use App\Models\Menu;
use Illuminate\Support\Facades\View;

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
    
    View::composer('*', function ($view) {

        $settings = Setting::first();

        $menus = Menu::where('status', 1)
                      ->orderBy('order')
                      ->get();

        $view->with([
            'settings' => $settings,
            'menus' => $menus
        ]);
    });

    }
}

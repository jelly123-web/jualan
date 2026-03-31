<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Models\Setting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;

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
        // Share app settings globally
        if (Schema::hasTable('settings')) {
            $appName = Setting::where('key', 'app_name')->first()->value ?? config('app.name');
            $appLogo = Setting::where('key', 'app_logo')->first()->value ?? null;
            $carouselImages = Setting::where('key', 'carousel_images')->first()->value ?? null;
            
            View::share('appName', $appName);
            View::share('appLogo', $appLogo);
            View::share('carouselImages', $carouselImages ? json_decode($carouselImages, true) : []);
        }
    }
}

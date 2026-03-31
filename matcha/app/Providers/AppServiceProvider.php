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
        $appName = config('app.name');
        $appLogo = null;
        $carouselImages = [];
        $captchaSettings = [
            'mode' => 'offline',
            'site_key' => null,
        ];

        // Share app settings globally with safe fallbacks when settings are missing.
        if (Schema::hasTable('settings')) {
            $appName = Setting::where('key', 'app_name')->value('value') ?? $appName;
            $appLogo = Setting::where('key', 'app_logo')->value('value');
            $storedCarouselImages = Setting::where('key', 'carousel_images')->value('value');
            $carouselImages = $storedCarouselImages ? json_decode($storedCarouselImages, true) : [];
            $captchaSettings = [
                'mode' => Setting::where('key', 'captcha_mode')->value('value') ?: 'offline',
                'site_key' => Setting::where('key', 'captcha_site_key')->value('value'),
            ];
        }

        View::share('appName', $appName);
        View::share('appLogo', $appLogo);
        View::share('carouselImages', $carouselImages);
        View::share('captchaSettings', $captchaSettings);
    }
}

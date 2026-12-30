<?php

namespace App\Providers;

use App\Services\SiteSettings;
use Carbon\Carbon;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        require_once app_path('helpers.php');
        $this->app->singleton(SiteSettings::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Русские названия месяцев/дней для уведомлений и админки
        Carbon::setLocale(config('app.locale', 'ru'));
        $this->app->make(SiteSettings::class)->overlay();

        if ($this->app->environment('production')) {
            $root = rtrim((string) config('app.url'), '/');
            if ($root !== '') {
                URL::forceRootUrl($root);
                $scheme = parse_url($root, PHP_URL_SCHEME);
                if (is_string($scheme) && $scheme !== '') {
                    URL::forceScheme($scheme);
                }
            }
        }
    }
}

<?php

namespace App\Providers;

use App\Services\SiteSettings;
use Carbon\Carbon;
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
    }
}

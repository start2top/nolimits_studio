<?php

use App\Services\SiteSettings;

if (! function_exists('site')) {
    /**
     * Значение из админки: site('texts.hero.h1'), site('contacts.phone').
     */
    function site(string $key, mixed $default = null): mixed
    {
        return app(SiteSettings::class)->value($key, $default);
    }
}

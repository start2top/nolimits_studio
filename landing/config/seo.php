<?php

return [

    /*
    |--------------------------------------------------------------------------
    | SEO лендинга
    |--------------------------------------------------------------------------
    |
    | Правьте блок «SEO» в .env. Пустые OG-поля берутся из title/description.
    | Коды верификации — из панелей Яндекс.Вебмастер и Google Search Console.
    | Счётчики Метрики и GA4 — в админке (SEO) или YANDEX_METRIKA_ID / GOOGLE_ANALYTICS_ID.
    |
    */

    'title' => env('SEO_TITLE', 'Эффективный сайт для любого бизнеса — No Limits'),

    'description' => env(
        'SEO_DESCRIPTION',
        'Веб-студия лендингов в Оренбурге. Сайт под ключ недорого: цена и стоимость фиксированы. Заказать сайт под ключ недорого — 6–8 экранов, форма в Telegram, админка. 3–5 дней. Работаем по РФ.'
    ),

    'keywords' => env(
        'SEO_KEYWORDS',
        'сайт под ключ недорого, сайт под ключ стоимость, заказать сайт под ключ недорого, сайт под ключ цена'
    ),

    'og_title' => env('SEO_OG_TITLE'),

    'og_description' => env('SEO_OG_DESCRIPTION'),

    'og_image' => env('SEO_OG_IMAGE', '/media/og-cover.png'),

    'og_image_alt' => env('SEO_OG_IMAGE_ALT', 'No Limits — эффективный сайт для любого бизнеса'),

    'city' => env('SEO_CITY', 'Оренбург'),

    'region' => env('SEO_REGION', 'Оренбургская область'),

    'region_code' => env('SEO_REGION_CODE', 'RU-ORE'),

    'country' => env('SEO_COUNTRY', 'Россия'),

    'geo_lat' => env('SEO_GEO_LAT', '51.7727'),

    'geo_lng' => env('SEO_GEO_LNG', '55.0988'),

    'index' => filter_var(env('SEO_INDEX', true), FILTER_VALIDATE_BOOLEAN),

    'yandex_verification' => env('YANDEX_VERIFICATION'),

    'google_verification' => env('GOOGLE_SITE_VERIFICATION'),

    'yandex_metrika_id' => env('YANDEX_METRIKA_ID'),

    'google_analytics_id' => env('GOOGLE_ANALYTICS_ID'),

    'offer_title' => env('SEO_OFFER_TITLE', 'Публичная оферта — No Limits'),

    'offer_description' => env(
        'SEO_OFFER_DESCRIPTION',
        'Публичная оферта на разработку лендинга. Условия, оплата и реквизиты. No Limits, Оренбург, работа по всей России.'
    ),

    'schema_service_name' => env('SEO_SCHEMA_SERVICE_NAME', 'Сайт под ключ'),

    'schema_service_description' => env(
        'SEO_SCHEMA_SERVICE_DESCRIPTION',
        'Заказать сайт под ключ недорого. Сайт под ключ стоимость и сайт под ключ цена — лендинг под заявки. Оренбург и удалённо по России.'
    ),

];

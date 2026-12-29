@php
    $seoTitle = trim($__env->yieldContent('title')) ?: config('seo.title');
    $seoDescription = trim($__env->yieldContent('description')) ?: config('seo.description');
    $seoOgTitle = config('seo.og_title') ?: $seoTitle;
    $seoOgDescription = config('seo.og_description') ?: $seoDescription;
    $seoImage = config('seo.og_image');
    $seoImageUrl = str_starts_with((string) $seoImage, 'http') ? $seoImage : url($seoImage);
    $canonical = url()->current();
    $index = config('seo.index') ? 'index, follow' : 'noindex, nofollow';
    $phone = preg_replace('/[^\d+]/', '', (string) config('studio.phone_href')) ?: '+79198521845';
    $sameAs = array_values(array_filter([
        config('studio.telegram_url'),
        config('studio.whatsapp_url'),
    ]));
    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => ['ProfessionalService', 'LocalBusiness'],
                '@id' => url('/').'#studio',
                'name' => config('app.name'),
                'alternateName' => config('app.name').' Studio',
                'url' => url('/'),
                'image' => $seoImageUrl,
                'logo' => url('media/logo-icon.png'),
                'description' => config('seo.description'),
                'telephone' => $phone,
                'email' => config('studio.email'),
                'priceRange' => '₽₽',
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressLocality' => config('seo.city'),
                    'addressRegion' => config('seo.region'),
                    'addressCountry' => 'RU',
                ],
                'geo' => [
                    '@type' => 'GeoCoordinates',
                    'latitude' => config('seo.geo_lat'),
                    'longitude' => config('seo.geo_lng'),
                ],
                'areaServed' => [
                    ['@type' => 'City', 'name' => config('seo.city')],
                    ['@type' => 'AdministrativeArea', 'name' => config('seo.region')],
                    ['@type' => 'Country', 'name' => config('seo.country')],
                ],
                'openingHoursSpecification' => [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                    'opens' => '10:00',
                    'closes' => '19:00',
                ],
                'makesOffer' => [
                    '@type' => 'Offer',
                    'itemOffered' => [
                        '@type' => 'Service',
                        'name' => 'Разработка лендинга',
                        'description' => 'Одностраничник для получения заявок от клиентов. Оренбург и удалённо по России.',
                        'areaServed' => config('seo.country'),
                    ],
                ],
            ],
            [
                '@type' => 'WebSite',
                '@id' => url('/').'#website',
                'url' => url('/'),
                'name' => config('app.name'),
                'inLanguage' => 'ru-RU',
                'publisher' => ['@id' => url('/').'#studio'],
            ],
            [
                '@type' => 'WebPage',
                '@id' => $canonical.'#webpage',
                'url' => $canonical,
                'name' => $seoTitle,
                'description' => $seoDescription,
                'inLanguage' => 'ru-RU',
                'isPartOf' => ['@id' => url('/').'#website'],
                'about' => ['@id' => url('/').'#studio'],
            ],
        ],
    ];
    if ($sameAs !== []) {
        $schema['@graph'][0]['sameAs'] = $sameAs;
    }
@endphp
<title>{{ $seoTitle }}</title>
<meta name="description" content="{{ $seoDescription }}">
@if (filled(config('seo.keywords')))
    <meta name="keywords" content="{{ config('seo.keywords') }}">
@endif
<meta name="robots" content="{{ $index }}">
<link rel="canonical" href="{{ $canonical }}">
<link rel="alternate" hreflang="ru" href="{{ $canonical }}">
<link rel="alternate" hreflang="x-default" href="{{ $canonical }}">

<meta property="og:type" content="website">
<meta property="og:locale" content="ru_RU">
<meta property="og:site_name" content="{{ config('app.name') }}">
<meta property="og:title" content="{{ $seoOgTitle }}">
<meta property="og:description" content="{{ $seoOgDescription }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $seoImageUrl }}">
<meta property="og:image:alt" content="{{ config('seo.og_image_alt') }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seoOgTitle }}">
<meta name="twitter:description" content="{{ $seoOgDescription }}">
<meta name="twitter:image" content="{{ $seoImageUrl }}">

<meta name="geo.region" content="{{ config('seo.region_code') }}">
<meta name="geo.placename" content="{{ config('seo.city') }}">
<meta name="geo.position" content="{{ config('seo.geo_lat') }};{{ config('seo.geo_lng') }}">
<meta name="ICBM" content="{{ config('seo.geo_lat') }}, {{ config('seo.geo_lng') }}">

@if (filled(config('seo.yandex_verification')))
    <meta name="yandex-verification" content="{{ config('seo.yandex_verification') }}">
@endif
@if (filled(config('seo.google_verification')))
    <meta name="google-site-verification" content="{{ config('seo.google_verification') }}">
@endif

<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) !!}</script>

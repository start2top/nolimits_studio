<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        @include('partials.seo')
        @include('partials.favicons')
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('head')
        @include('partials.analytics')
    </head>
    <body>
        <a class="skip-link" href="@yield('skip_href', '#content')">@yield('skip_label', 'К содержанию')</a>
        <p class="visually-hidden">
            Веб-студия в {{ config('seo.city') }}, {{ config('seo.region') }}. Удалённо по всей России.
            Заказать сайт под ключ недорого. Сайт под ключ стоимость, сайт под ключ цена, сайт под ключ недорого.
        </p>

        <header class="site-header">
            <div class="wrap header-inner">
                <a class="logo" href="/">
                    @include('partials.brand-mark')
                    <span class="logo-word">
                        No Limits
                        <span class="logo-tag">{{ site('texts.logo_tag') }}</span>
                    </span>
                </a>
                <nav class="nav" aria-label="Навигация">
                    <a href="/#services">{{ site('texts.nav_services') }}</a>
                    <a href="/#system">{{ site('texts.nav_system') }}</a>
                    <a href="/#brief" data-brief-open>{{ site('texts.nav_brief') }}</a>
                </nav>
            </div>
        </header>

        <main id="content">
            @yield('content')
        </main>

        @include('partials.messengers')
        @include('partials.brief-modal')

        <footer class="site-footer">
            <div class="wrap footer-inner">
                <span class="footer-brand">
                    @include('partials.brand-mark')
                    <span class="footer-brand-text">{{ site('texts.footer_brand') }}</span>
                </span>
                <nav class="footer-nav" aria-label="Документы">
                    @if (config('offer.enabled'))
                        <a
                            href="{{ route('offer', absolute: false) }}"
                            @if (request()->routeIs('offer')) aria-current="page" @endif
                        >{{ site('texts.footer_offer') }}</a>
                    @endif
                    <span>© {{ date('Y') }}</span>
                </nav>
            </div>
        </footer>
    </body>
</html>

<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        @include('partials.seo')
        @include('partials.favicons')
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <a class="skip-link" href="@yield('skip_href', '#content')">@yield('skip_label', 'К содержанию')</a>
        <p class="visually-hidden">
            Веб-студия в {{ config('seo.city') }}, {{ config('seo.region') }}. Удалённо по всей России.
        </p>

        <header class="site-header">
            <div class="wrap header-inner">
                <a class="logo" href="/">
                    @include('partials.brand-mark')
                    <span class="logo-word">
                        No Limits
                        <span class="logo-tag">studio</span>
                    </span>
                </a>
                <nav class="nav" aria-label="Навигация">
                    <a href="/#services">Услуги</a>
                    <a href="/#system">Как работает</a>
                    <a href="/#brief" data-brief-open>Бриф</a>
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
                    <span class="footer-brand-text">No Limits · лендинги</span>
                </span>
                <nav class="footer-nav" aria-label="Документы">
                    @if (config('offer.enabled'))
                        <a
                            href="{{ route('offer', absolute: false) }}"
                            @if (request()->routeIs('offer')) aria-current="page" @endif
                        >Публичная оферта</a>
                    @endif
                    <span>© {{ date('Y') }}</span>
                </nav>
            </div>
        </footer>
    </body>
</html>

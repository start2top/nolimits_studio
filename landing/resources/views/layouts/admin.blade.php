<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'Заявки') — {{ config('app.name') }}</title>
        <meta name="robots" content="noindex, nofollow">
        @include('partials.favicons')
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="admin-body">
        <header class="admin-bar">
            <div class="wrap header-inner">
                <a class="logo" href="{{ route('admin.bookings.index') }}">
                    @include('partials.brand-mark')
                    <span class="logo-word">
                        No Limits
                        <span class="logo-tag">admin</span>
                    </span>
                </a>
                <nav class="admin-bar-actions" aria-label="Разделы админки">
                    <a
                        href="{{ route('admin.bookings.index') }}"
                        @class(['is-current' => request()->routeIs('admin.bookings.*')])
                    >Заявки</a>
                    <a
                        href="{{ route('admin.content.edit', 'texts') }}"
                        @class(['is-current' => request()->routeIs('admin.content.*') && request()->route('group') === 'texts'])
                    >Тексты</a>
                    <a
                        href="{{ route('admin.content.edit', 'contacts') }}"
                        @class(['is-current' => request()->routeIs('admin.content.*') && request()->route('group') === 'contacts'])
                    >Контакты</a>
                    <a
                        href="{{ route('admin.content.edit', 'seo') }}"
                        @class(['is-current' => request()->routeIs('admin.content.*') && request()->route('group') === 'seo'])
                    >SEO</a>
                    <a href="{{ route('landing') }}" target="_blank" rel="noreferrer">Сайт</a>
                    <form method="post" action="{{ route('admin.logout') }}">
                        @csrf
                        <button class="link-btn" type="submit">Выйти</button>
                    </form>
                </nav>
            </div>
        </header>
        <main class="wrap admin-main">
            @if (session('status'))
                <p class="flash">{{ session('status') }}</p>
            @endif
            @yield('content')
        </main>
    </body>
</html>

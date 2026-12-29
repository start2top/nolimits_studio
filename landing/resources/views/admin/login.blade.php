<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Вход — {{ config('app.name') }}</title>
        <meta name="robots" content="noindex, nofollow">
        @include('partials.favicons')
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="admin-body">
        <main class="login-card">
            <p class="eyebrow">Admin</p>
            <div class="login-brand">
                @include('partials.brand-mark')
                <h1>No Limits</h1>
            </div>
            <form method="post" action="{{ route('admin.login.store') }}" class="booking-form login-form">
                @csrf
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required>
                    @error('email')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="field">
                    <label for="password">Пароль</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required>
                    @error('password')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>
                <label class="remember">
                    <input type="checkbox" name="remember" value="1">
                    Запомнить меня
                </label>
                <button class="btn btn-accent btn-block" type="submit">Войти</button>
            </form>
        </main>
    </body>
</html>

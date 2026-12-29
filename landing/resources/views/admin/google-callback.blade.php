@extends('layouts.admin')

@section('title', 'Google Calendar')

@section('content')
    <div class="admin-head">
        <h1>Google Calendar</h1>
    </div>

    @if ($refreshToken)
        <p>Скопируйте токен в <code>.env</code> как <code>GOOGLE_REFRESH_TOKEN</code> и выполните <code>php artisan config:clear</code>.</p>
        <pre class="token-box">{{ $refreshToken }}</pre>
    @else
        <p>Google не вернул <code>refresh_token</code>. Обычно так бывает, если доступ уже выдавался. Отзовите доступ приложению в Google-аккаунте и пройдите авторизацию снова с <code>prompt=consent</code>.</p>
        <pre class="token-box">{{ json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
    @endif

    <p><a class="btn btn-accent" href="{{ route('admin.bookings.index') }}">К заявкам</a></p>
@endsection

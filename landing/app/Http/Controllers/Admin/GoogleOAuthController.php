<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\GoogleCalendarService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Получение refresh_token: админ ходит в Google и копирует токен в .env.
 */
class GoogleOAuthController extends Controller
{
    public function connect(GoogleCalendarService $google): RedirectResponse
    {
        abort_unless(filled(config('services.google.client_id')), 422, 'Заполните GOOGLE_CLIENT_ID в .env');

        return redirect()->away($google->authorizationUrl());
    }

    public function callback(Request $request, GoogleCalendarService $google): View
    {
        $code = $request->string('code')->toString();

        abort_if($code === '', 400, 'Google не вернул код авторизации.');

        $tokens = $google->exchangeCode($code);

        return view('admin.google-callback', [
            'refreshToken' => $tokens['refresh_token'] ?? null,
            'payload' => $tokens,
        ]);
    }
}

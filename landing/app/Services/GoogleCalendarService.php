<?php

namespace App\Services;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Google Calendar через REST и OAuth2 refresh token — без google/apiclient.
 */
class GoogleCalendarService
{
    public function isConfigured(): bool
    {
        return filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'))
            && filled(config('services.google.refresh_token'))
            && filled(config('services.google.calendar_id'));
    }

    /**
     * Свободен ли интервал по freebusy. Пустой календарь / ошибка авторизации — смотрим логи.
     */
    public function isSlotFree(Carbon $start, Carbon $end): bool
    {
        $calendarId = (string) config('services.google.calendar_id');

        $response = Http::withToken($this->accessToken())
            ->acceptJson()
            ->post('https://www.googleapis.com/calendar/v3/freeBusy', [
                'timeMin' => $start->toRfc3339String(),
                'timeMax' => $end->toRfc3339String(),
                'timeZone' => (string) config('booking.timezone'),
                'items' => [['id' => $calendarId]],
            ]);

        $response->throw();

        $busy = $response->json('calendars')[$calendarId]['busy'] ?? [];

        return $busy === [];
    }

    /**
     * Создаёт событие на занятый слот и возвращает id события.
     */
    public function createEvent(Booking $booking): string
    {
        $tz = (string) config('booking.timezone');
        $duration = (int) config('booking.slot_duration');
        $start = $booking->slot->timezone($tz);
        $end = $start->copy()->addMinutes($duration);
        $calendarId = (string) config('services.google.calendar_id');

        $response = Http::withToken($this->accessToken())
            ->acceptJson()
            ->post(
                'https://www.googleapis.com/calendar/v3/calendars/'.rawurlencode($calendarId).'/events',
                [
                    'summary' => 'Звонок: '.$booking->name,
                    'description' => "Имя: {$booking->name}\nТелефон: {$booking->phone}\nСтатус: {$booking->status->label()}",
                    'start' => [
                        'dateTime' => $start->toRfc3339String(),
                        'timeZone' => $tz,
                    ],
                    'end' => [
                        'dateTime' => $end->toRfc3339String(),
                        'timeZone' => $tz,
                    ],
                ]
            );

        $response->throw();

        $eventId = (string) $response->json('id');

        Log::info('Google Calendar: событие создано', [
            'booking_id' => $booking->id,
            'event_id' => $eventId,
        ]);

        return $eventId;
    }

    public function authorizationUrl(): string
    {
        $query = http_build_query([
            'client_id' => config('services.google.client_id'),
            'redirect_uri' => $this->redirectUri(),
            'response_type' => 'code',
            'scope' => 'https://www.googleapis.com/auth/calendar',
            'access_type' => 'offline',
            'prompt' => 'consent',
        ]);

        return 'https://accounts.google.com/o/oauth2/v2/auth?'.$query;
    }

    public function redirectUri(): string
    {
        return rtrim((string) config('app.url'), '/').'/admin/google/callback';
    }

    /**
     * Обмен authorization code на refresh_token.
     *
     * @return array{access_token?: string, refresh_token?: string, expires_in?: int}
     */
    public function exchangeCode(string $code): array
    {
        $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'code' => $code,
            'client_id' => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'redirect_uri' => $this->redirectUri(),
            'grant_type' => 'authorization_code',
        ]);

        $response->throw();

        return $response->json();
    }

    private function accessToken(): string
    {
        $ttl = max(60, (int) Cache::get('google_calendar_token_ttl', 3000));

        return Cache::remember('google_calendar_access_token', $ttl, function (): string {
            $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
                'client_id' => config('services.google.client_id'),
                'client_secret' => config('services.google.client_secret'),
                'refresh_token' => config('services.google.refresh_token'),
                'grant_type' => 'refresh_token',
            ]);

            if ($response->failed()) {
                Log::error('Google OAuth: не удалось обновить access_token', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                throw new RuntimeException('Не удалось получить токен Google Calendar.');
            }

            $expiresIn = (int) $response->json('expires_in', 3600);
            Cache::put('google_calendar_token_ttl', max(60, $expiresIn - 60), $expiresIn);

            $token = (string) $response->json('access_token');

            if ($token === '') {
                throw new RuntimeException('Google вернул пустой access_token.');
            }

            return $token;
        });
    }
}

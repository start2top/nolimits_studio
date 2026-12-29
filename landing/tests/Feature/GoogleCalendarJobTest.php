<?php

namespace Tests\Feature;

use App\Jobs\CreateGoogleCalendarEvent;
use App\Jobs\SendTelegramBookingNotification;
use App\Models\Booking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GoogleCalendarJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_google_job_checks_freebusy_then_creates_event(): void
    {
        config([
            'services.google.client_id' => 'id',
            'services.google.client_secret' => 'secret',
            'services.google.refresh_token' => 'refresh',
            'services.google.calendar_id' => 'primary',
        ]);

        Http::fake([
            'oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'token',
                'expires_in' => 3600,
            ]),
            'www.googleapis.com/calendar/v3/freeBusy' => Http::response([
                'calendars' => [
                    'primary' => ['busy' => []],
                ],
            ]),
            'www.googleapis.com/calendar/v3/calendars/*' => Http::response([
                'id' => 'event-1',
            ]),
        ]);

        $booking = Booking::factory()->create();

        (new CreateGoogleCalendarEvent($booking))->handle(
            app(\App\Services\GoogleCalendarService::class),
            app(\App\Services\TelegramService::class),
        );

        Http::assertSent(fn ($request) => str_contains($request->url(), 'freeBusy'));
        Http::assertSent(fn ($request) => str_contains($request->url(), '/events'));
    }

    public function test_telegram_job_sends_message(): void
    {
        config([
            'services.telegram.bot_token' => '123:abc',
            'services.telegram.chat_id' => '999',
        ]);

        Http::fake([
            'api.telegram.org/*' => Http::response(['ok' => true]),
        ]);

        $booking = Booking::factory()->create(['name' => 'Анна']);

        (new SendTelegramBookingNotification($booking))->handle(
            app(\App\Services\TelegramService::class),
        );

        Http::assertSent(function ($request) {
            return str_contains($request->url(), 'sendMessage')
                && $request['chat_id'] === '999'
                && str_contains((string) $request['text'], 'Анна');
        });
    }
}

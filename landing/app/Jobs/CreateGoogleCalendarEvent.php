<?php

namespace App\Jobs;

use App\Models\Booking;
use App\Services\GoogleCalendarService;
use App\Services\TelegramService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Проверка freebusy и создание события в Google Calendar.
 */
class CreateGoogleCalendarEvent implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $backoff = 60;

    public function __construct(
        public Booking $booking,
    ) {}

    public function handle(GoogleCalendarService $google, TelegramService $telegram): void
    {
        if (! $google->isConfigured()) {
            Log::info('Google Calendar не настроен, событие пропущено', [
                'booking_id' => $this->booking->id,
            ]);

            return;
        }

        $this->booking->refresh();

        $tz = (string) config('booking.timezone');
        $duration = (int) config('booking.slot_duration');
        $start = $this->booking->slot->timezone($tz);
        $end = $start->copy()->addMinutes($duration);

        if (! $google->isSlotFree($start, $end)) {
            Log::warning('Google Calendar: слот занят, событие не создано', [
                'booking_id' => $this->booking->id,
                'slot' => $start->toDateTimeString(),
            ]);

            if ($telegram->isConfigured()) {
                $telegram->notifyCalendarConflict($this->booking);
            }

            return;
        }

        $google->createEvent($this->booking);
    }

    public function failed(?Throwable $exception): void
    {
        Log::error('Google Calendar: job завершился ошибкой', [
            'booking_id' => $this->booking->id,
            'message' => $exception?->getMessage(),
        ]);
    }
}

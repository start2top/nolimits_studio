<?php

namespace App\Jobs;

use App\Models\Booking;
use App\Services\TelegramService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Уведомление администратора в Telegram о новой заявке.
 */
class SendTelegramBookingNotification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $backoff = 30;

    public function __construct(
        public Booking $booking,
    ) {}

    public function handle(TelegramService $telegram): void
    {
        if (! $telegram->isConfigured()) {
            Log::info('Telegram не настроен, уведомление пропущено', [
                'booking_id' => $this->booking->id,
            ]);

            return;
        }

        $this->booking->refresh();
        $telegram->notifyNewBooking($this->booking);
    }

    public function failed(?Throwable $exception): void
    {
        Log::error('Telegram: job завершился ошибкой', [
            'booking_id' => $this->booking->id,
            'message' => $exception?->getMessage(),
        ]);
    }
}

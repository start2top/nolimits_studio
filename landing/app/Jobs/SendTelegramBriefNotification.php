<?php

namespace App\Jobs;

use App\Models\Brief;
use App\Services\TelegramService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Уведомление в Telegram о заполненном брифе.
 */
class SendTelegramBriefNotification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $backoff = 30;

    public function __construct(
        public Brief $brief,
    ) {}

    public function handle(TelegramService $telegram): void
    {
        if (! $telegram->isConfigured()) {
            Log::info('Telegram не настроен, бриф сохранён без уведомления', [
                'brief_id' => $this->brief->id,
            ]);

            return;
        }

        $this->brief->refresh();
        $telegram->notifyNewBrief($this->brief);
    }

    public function failed(?Throwable $exception): void
    {
        Log::error('Telegram: бриф не ушёл', [
            'brief_id' => $this->brief->id,
            'message' => $exception?->getMessage(),
        ]);
    }
}

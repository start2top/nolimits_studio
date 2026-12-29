<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Brief;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Уведомления в Telegram через Bot API (sendMessage).
 */
class TelegramService
{
    public function isConfigured(): bool
    {
        return filled(config('services.telegram.bot_token'))
            && filled(config('services.telegram.chat_id'));
    }

    public function notifyNewBooking(Booking $booking): void
    {
        $tz = (string) config('booking.timezone');
        $when = $booking->slot->timezone($tz)->translatedFormat('d.m.Y H:i');

        $text = implode("\n", [
            'Новый запрос на звонок',
            '',
            'Имя: '.$this->escape($booking->name),
            'Телефон: '.$this->escape($booking->phone),
            'Слот: '.$this->escape($when),
            'Статус: '.$this->escape($booking->status->label()),
        ]);

        $this->send($text);
    }

    public function notifyNewBrief(Brief $brief): void
    {
        $lines = [
            'Новый бриф лендинга',
            '',
            'Имя: '.$this->escape($brief->name),
            'Контакт: '.$this->escape($brief->contact),
            'Email: '.$this->escape($brief->email ?: '—'),
            '',
        ];

        $index = 1;
        foreach ((array) $brief->answers as $answer) {
            $title = (string) ($answer['title'] ?? '');
            $text = (string) ($answer['text'] ?? '');
            $lines[] = $index.'. '.$this->escape($title);
            $lines[] = $this->escape($text);
            $lines[] = '';
            $index++;
        }

        $this->send(trim(implode("\n", $lines)));
    }

    public function notifyCalendarConflict(Booking $booking): void
    {
        $tz = (string) config('booking.timezone');
        $when = $booking->slot->timezone($tz)->translatedFormat('d.m.Y H:i');

        $text = implode("\n", [
            'Конфликт Google Calendar',
            '',
            'Слот уже занят в календаре. Заявка #'.$booking->id.' сохранена на сайте, событие не создано.',
            'Имя: '.$this->escape($booking->name),
            'Телефон: '.$this->escape($booking->phone),
            'Слот: '.$this->escape($when),
        ]);

        $this->send($text);
    }

    public function send(string $text): void
    {
        if (! $this->isConfigured()) {
            return;
        }

        $token = config('services.telegram.bot_token');
        $url = 'https://api.telegram.org/bot'.$token.'/sendMessage';

        $response = Http::acceptJson()->post($url, [
            'chat_id' => config('services.telegram.chat_id'),
            'text' => $text,
            'parse_mode' => 'HTML',
        ]);

        if ($response->failed()) {
            Log::error('Telegram: sendMessage не удался', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            $response->throw();
        }
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

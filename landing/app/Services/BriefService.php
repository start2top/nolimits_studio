<?php

namespace App\Services;

use App\Jobs\SendTelegramBriefNotification;
use App\Models\Brief;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Сохранение брифа и уведомление в Telegram.
 */
class BriefService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Brief
    {
        $brief = Brief::query()->create([
            'name' => $data['name'],
            'contact' => $data['contact'],
            'email' => $data['email'] ?? null,
            'answers' => $this->normalizeAnswers($data),
        ]);

        // Сразу в Telegram — не ждать queue:work на локалке и крона на хостинге
        try {
            SendTelegramBriefNotification::dispatchSync($brief);
        } catch (Throwable $exception) {
            Log::error('Telegram: бриф сохранён, уведомление не ушло', [
                'brief_id' => $brief->id,
                'message' => $exception->getMessage(),
            ]);
        }

        return $brief;
    }

    /**
     * Подписи вариантов для Telegram и хранения.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function normalizeAnswers(array $data): array
    {
        $answers = [];

        foreach (config('brief.questions', []) as $question) {
            $id = $question['id'];
            $type = $question['type'];

            if ($type === 'contacts') {
                continue;
            }

            if ($type === 'text') {
                $answers[$id] = [
                    'title' => $question['title'],
                    'text' => (string) ($data[$id] ?? ''),
                ];

                continue;
            }

            $labels = collect($question['options'] ?? [])
                ->mapWithKeys(fn (array $option) => [$option['id'] => $option['label']]);

            $other = trim((string) ($data[$id.'_other'] ?? ''));

            if ($type === 'multiple') {
                $ids = array_values(array_filter((array) ($data[$id] ?? [])));
                $text = [];

                foreach ($ids as $optionId) {
                    $text[] = $optionId === 'other'
                        ? 'Другое: '.$other
                        : (string) $labels->get($optionId, $optionId);
                }

                $answers[$id] = [
                    'title' => $question['title'],
                    'text' => implode(', ', $text),
                ];

                continue;
            }

            $selected = (string) ($data[$id] ?? '');
            $text = $selected === 'other'
                ? 'Другое: '.$other
                : (string) $labels->get($selected, $selected);

            $answers[$id] = [
                'title' => $question['title'],
                'text' => $text,
            ];
        }

        return $answers;
    }
}

<?php

namespace Tests\Feature;

use App\Jobs\SendTelegramBriefNotification;
use App\Models\Brief;
use App\Services\TelegramService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BriefTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function validPayload(): array
    {
        return [
            'goal' => 'leads',
            'goal_other' => '',
            'audience' => 'b2c',
            'action' => 'form',
            'action_other' => '',
            'objection' => 'price',
            'objection_other' => '',
            'style' => 'tech',
            'style_other' => '',
            'blocks' => ['about', 'prices', 'other'],
            'blocks_other' => 'Квиз на первом экране',
            'materials' => ['none'],
            'cms' => 'yes',
            'leads_to' => 'telegram',
            'leads_to_other' => '',
            'hosting' => 'help',
            'sites' => 'https://example.com',
            'name' => 'Анна Иванова',
            'contact' => '@anna',
            'email' => 'anna@example.com',
        ];
    }

    public function test_landing_shows_brief_not_calendar(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Пара вопросов о проекте — и можно стартовать')
            ->assertSee('Бриф получен')
            ->assertSee('Если удобнее написать сразу — выберите мессенджер:')
            ->assertSee(config('studio.phone'), false)
            ->assertSee(config('studio.telegram_url'), false)
            ->assertSee(config('studio.whatsapp_url'), false)
            ->assertSee(config('studio.max_url'), false)
            ->assertSee('messenger-max', false)
            ->assertSee('Оставить заявку')
            ->assertSee('Начать')
            ->assertSee('Обсудить проект')
            ->assertSee('id="brief-modal"', false)
            ->assertSee('data-brief-open', false)
            ->assertSee('data-store-url="/brief"', false)
            ->assertSee('Следующий шаг')
            ->assertSee('Хватит тянуть — действуйте оставьте заявку, и получите прозрачный расчёт с ценой и планом.', false)
            ->assertDontSee('brief-cta-arrow', false)
            ->assertDontSee('Выберите время — перезвоним сами.')
            ->assertDontSee('id="booking-widget"', false);
    }

    public function test_guest_can_submit_brief(): void
    {
        config([
            'services.telegram.bot_token' => '123:abc',
            'services.telegram.chat_id' => '999',
        ]);

        Http::fake([
            'api.telegram.org/*' => Http::response(['ok' => true]),
        ]);

        $this->postJson('/brief', $this->validPayload())
            ->assertCreated()
            ->assertJsonPath('message', 'Бриф получен. Разберём ответы и свяжемся с вами.');

        $this->assertDatabaseHas('briefs', [
            'name' => 'Анна Иванова',
            'contact' => '@anna',
            'email' => 'anna@example.com',
        ]);

        $brief = Brief::query()->first();
        $this->assertSame('Получать заявки (лиды)', $brief->answers['goal']['text']);
        $this->assertStringContainsString('Квиз на первом экране', $brief->answers['blocks']['text']);

        Http::assertSent(function ($request) {
            $text = (string) $request['text'];

            return str_contains($request->url(), 'sendMessage')
                && $request['chat_id'] === '999'
                && str_contains($text, 'Анна Иванова')
                && str_contains($text, 'Квиз на первом экране');
        });
    }

    public function test_other_option_requires_text(): void
    {
        $payload = $this->validPayload();
        $payload['goal'] = 'other';
        unset($payload['goal_other']);

        $this->postJson('/brief', $payload)
            ->assertStatus(422)
            ->assertJsonValidationErrors('goal_other');
    }

    public function test_telegram_job_sends_brief(): void
    {
        config([
            'services.telegram.bot_token' => '123:abc',
            'services.telegram.chat_id' => '999',
        ]);

        Http::fake([
            'api.telegram.org/*' => Http::response(['ok' => true]),
        ]);

        $brief = Brief::factory()->create([
            'name' => 'Анна Иванова',
            'contact' => '@anna',
            'answers' => [
                'goal' => [
                    'title' => 'Какая главная цель лендинга?',
                    'text' => 'Получать заявки (лиды)',
                ],
            ],
        ]);

        (new SendTelegramBriefNotification($brief))->handle(
            app(TelegramService::class),
        );

        Http::assertSent(function ($request) {
            $text = (string) $request['text'];

            return str_contains($request->url(), 'sendMessage')
                && $request['chat_id'] === '999'
                && str_contains($text, 'Анна Иванова')
                && str_contains($text, '@anna')
                && str_contains($text, 'Получать заявки');
        });
    }
}

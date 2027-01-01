<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSiteSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_open_content_tabs(): void
    {
        $this->get('/admin/texts')->assertRedirect('/admin/login');
        $this->get('/admin/contacts')->assertRedirect('/admin/login');
        $this->get('/admin/seo')->assertRedirect('/admin/login');
    }

    public function test_admin_sees_content_tabs_without_bookings(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertRedirect('/admin/texts');

        $this->actingAs($admin)
            ->get('/admin/texts')
            ->assertOk()
            ->assertSee('Тексты')
            ->assertSee('Контакты')
            ->assertSee('SEO')
            ->assertDontSee('Заявки')
            ->assertDontSee('Фильтр по статусу')
            ->assertDontSee('Google Calendar');
    }

    public function test_admin_can_update_landing_text(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->put('/admin/texts', [
                'values' => [
                    'hero.h1' => 'Новый заголовок студии',
                ],
            ])
            ->assertRedirect();

        $this->get('/')
            ->assertOk()
            ->assertSee('Новый заголовок студии');
    }

    public function test_admin_contacts_form_has_max_url(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get('/admin/contacts')
            ->assertOk()
            ->assertSee('Ссылка MAX', false)
            ->assertSee('name="values[max_url]"', false);
    }

    public function test_admin_can_update_contacts(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->put('/admin/contacts', [
                'values' => [
                    'phone' => '+7 900 000 00 00',
                    'phone_href' => 'tel:+79000000000',
                    'email' => 'hello@example.com',
                    'telegram' => '@example',
                    'telegram_url' => 'https://t.me/example',
                    'whatsapp_url' => 'https://wa.me/79000000000',
                    'max_url' => 'https://max.ru/u/example',
                ],
            ])
            ->assertRedirect();

        $this->get('/')
            ->assertOk()
            ->assertSee('+7 900 000 00 00', false)
            ->assertSee('hello@example.com', false)
            ->assertSee('https://t.me/example', false)
            ->assertSee('https://max.ru/u/example', false);
    }

    public function test_admin_can_update_seo_title(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->put('/admin/seo', [
                'values' => [
                    'title' => 'SEO title from admin',
                    'description' => 'SEO description from admin',
                ],
            ])
            ->assertRedirect();

        $this->get('/')
            ->assertOk()
            ->assertSee('SEO title from admin', false)
            ->assertSee('SEO description from admin', false);
    }

    public function test_admin_can_enable_analytics_counters(): void
    {
        $admin = User::factory()->create();

        $this->get('/')
            ->assertOk()
            ->assertDontSee('mc.yandex.ru', false)
            ->assertDontSee('googletagmanager.com/gtag', false);

        $this->actingAs($admin)
            ->put('/admin/seo', [
                'values' => [
                    'yandex_metrika_id' => '12345678',
                    'google_analytics_id' => 'G-ABC123XYZ',
                ],
            ])
            ->assertRedirect();

        $this->actingAs($admin)
            ->get('/admin/seo')
            ->assertOk()
            ->assertSee('Яндекс.Метрика')
            ->assertSee('Google Analytics 4');

        $this->get('/')
            ->assertOk()
            ->assertSee('ym(12345678', false)
            ->assertSee('mc.yandex.ru/watch/12345678', false)
            ->assertSee('gtag/js?id=G-ABC123XYZ', false);
    }
}

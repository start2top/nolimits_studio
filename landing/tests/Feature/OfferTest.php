<?php

namespace Tests\Feature;

use Tests\TestCase;

class OfferTest extends TestCase
{
    public function test_offer_page_renders(): void
    {
        config([
            'offer.enabled' => true,
            'offer.city' => 'Казань',
            'offer.published_at' => '2026-12-30',
            'offer.contractor' => 'Иван Петров',
            'offer.inn' => '123456789012',
            'offer.price' => '150000',
            'studio.phone' => '+7 (495) 000-00-00',
            'studio.email' => 'hello@nolimits.studio',
            'studio.telegram' => '@nolimits_studio',
        ]);

        $this->get('/offer')
            ->assertOk()
            ->assertSee('Публичная оферта')
            ->assertSee('437 Гражданского кодекса РФ')
            ->assertSee('Иван Петров')
            ->assertSee('123456789012')
            ->assertSee('двадцати пяти тысяч')
            ->assertSee('Базовый состав Услуг')
            ->assertSee('экраны сверх 8')
            ->assertSee('2–3 круга')
            ->assertSee('Казань')
            ->assertSee('30 декабря 2026')
            ->assertSee('Налог на профессиональный доход')
            ->assertSee('hello@nolimits.studio');
    }

    public function test_offer_uses_contractor_defaults(): void
    {
        config(['offer.enabled' => true]);

        $this->get('/offer')
            ->assertOk()
            ->assertSee('Рахманин Владислав Юрьевич', false)
            ->assertSee('561023883606', false)
            ->assertDontSee('[ФИО]', false)
            ->assertDontSee('[ИНН]', false);
    }

    public function test_landing_links_to_offer_when_enabled(): void
    {
        config(['offer.enabled' => true]);

        $this->get('/')
            ->assertOk()
            ->assertSee('/offer')
            ->assertSee('Публичная оферта');
    }

    public function test_offer_is_unavailable_by_default(): void
    {
        config(['offer.enabled' => false]);

        $this->get('/offer')->assertNotFound();

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Публичная оферта');
    }
}

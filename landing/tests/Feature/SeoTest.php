<?php

namespace Tests\Feature;

use Tests\TestCase;

class SeoTest extends TestCase
{
    public function test_landing_has_local_and_national_seo(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Эффективный сайт для любого бизнеса — No Limits', false)
            ->assertSee('Удалённо по всей России', false)
            ->assertSee('Работаем по РФ', false)
            ->assertSee('application/ld+json', false)
            ->assertSee('ProfessionalService', false)
            ->assertSee('Оренбургская область', false)
            ->assertSee('og:image', false)
            ->assertSee('No Limits — эффективный сайт для любого бизнеса', false)
            ->assertSee('geo.placename', false)
            ->assertSee('Веб-студия в Оренбург', false)
            ->assertDontSee('Веб-студия · Оренбург · по РФ', false)
            ->assertDontSee('name="keywords"', false)
            ->assertDontSee('twitter:card', false)
            ->assertDontSee('name="ICBM"', false)
            ->assertDontSee('hreflang', false);
    }

    public function test_robots_and_sitemap(): void
    {
        config(['offer.enabled' => false]);

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Disallow: /admin', false)
            ->assertDontSee('Disallow: /booking', false)
            ->assertSee('Sitemap:', false);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('<loc>', false)
            ->assertSee(route('landing'), false)
            ->assertDontSee(route('offer'), false);
    }

    public function test_sitemap_includes_offer_when_enabled(): void
    {
        config(['offer.enabled' => true]);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee(route('offer'), false);
    }

    public function test_admin_is_noindex(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('noindex, nofollow', false)
            ->assertSee('type="checkbox"', false)
            ->assertSee('Запомнить меня');
    }
}

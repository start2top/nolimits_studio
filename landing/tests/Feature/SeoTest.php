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
            ->assertSee('сайт под ключ недорого', false)
            ->assertSee('сайт под ключ стоимость', false)
            ->assertSee('заказать сайт под ключ недорого', false)
            ->assertSee('сайт под ключ цена', false)
            ->assertSee('name="keywords"', false)
            ->assertDontSee('Веб-студия · Оренбург · по РФ', false)
            ->assertDontSee('twitter:card', false)
            ->assertDontSee('name="ICBM"', false)
            ->assertDontSee('hreflang', false);
    }

    public function test_robots_and_sitemap(): void
    {
        config([
            'app.url' => 'http://localhost',
            'offer.enabled' => false,
            'seo.index' => true,
        ]);

        $this->get('/robots.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('Disallow: /admin', false)
            ->assertSee('Disallow: /brief', false)
            ->assertDontSee('Disallow: /booking', false)
            ->assertSee('Host: http://localhost', false)
            ->assertSee('Sitemap: http://localhost/sitemap.xml', false)
            ->assertHeaderMissing('Set-Cookie');

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<loc>http://localhost</loc>', false)
            ->assertDontSee('http://localhost/offer', false)
            ->assertHeaderMissing('Set-Cookie');
    }

    public function test_sitemap_includes_offer_when_enabled(): void
    {
        config([
            'app.url' => 'http://localhost',
            'offer.enabled' => true,
        ]);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('<loc>http://localhost/offer</loc>', false);
    }

    public function test_robots_blocks_non_canonical_host(): void
    {
        config([
            'app.url' => 'https://nolimitslab.ru',
            'seo.index' => true,
        ]);

        $this->withServerVariables(['HTTP_HOST' => 'nolimits.xsph.ru'])
            ->get('/robots.txt')
            ->assertOk()
            ->assertSee("User-agent: *\nDisallow: /\n", false)
            ->assertDontSee('Sitemap:', false)
            ->assertDontSee("Allow: /\n", false);
    }

    public function test_missing_page_is_404_with_home_link(): void
    {
        $this->get('/kugbkkrfck-404-audit')
            ->assertNotFound()
            ->assertSee('Страница не найдена — No Limits', false)
            ->assertSee('noindex, follow', false)
            ->assertSee('На главную', false)
            ->assertSee('href="'.url('/').'"', false)
            ->assertDontSee('application/ld+json', false)
            ->assertDontSee('rel="canonical"', false);
    }

    public function test_llms_txt_is_public(): void
    {
        $this->get('/llms.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('# No Limits Lab', false)
            ->assertSee('https://nolimitslab.ru/#services', false)
            ->assertSee('https://t.me/nolimits_studio', false)
            ->assertSee('nolimitslab@yandex.ru', false)
            ->assertHeaderMissing('Set-Cookie');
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

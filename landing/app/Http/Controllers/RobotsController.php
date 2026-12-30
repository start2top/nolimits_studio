<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class RobotsController extends Controller
{
    public function __invoke(): Response
    {
        $lines = $this->isCanonicalHost() && config('seo.index')
            ? $this->allowRules()
            : [
                'User-agent: *',
                'Disallow: /',
            ];

        return response(implode("\n", $lines)."\n", 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    /**
     * @return list<string>
     */
    private function allowRules(): array
    {
        $origin = rtrim((string) config('app.url'), '/');

        return [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /brief',
            'Disallow: /up',
            '',
            'Host: '.$origin,
            'Sitemap: '.$origin.'/sitemap.xml',
        ];
    }

    private function isCanonicalHost(): bool
    {
        $canonical = parse_url((string) config('app.url'), PHP_URL_HOST);

        if (! is_string($canonical) || $canonical === '') {
            return true;
        }

        return strcasecmp(request()->getHost(), $canonical) === 0;
    }
}

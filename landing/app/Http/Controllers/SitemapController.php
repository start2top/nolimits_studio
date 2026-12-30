<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $origin = rtrim((string) config('app.url'), '/');

        $urls = [
            [
                'loc' => $origin,
                'changefreq' => 'weekly',
                'priority' => '1.0',
            ],
        ];

        if (config('offer.enabled')) {
            $urls[] = [
                'loc' => $origin.'/offer',
                'changefreq' => 'monthly',
                'priority' => '0.4',
            ];
        }

        $xml = view('sitemap', ['urls' => $urls])->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}

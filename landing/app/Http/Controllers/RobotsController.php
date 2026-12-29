<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class RobotsController extends Controller
{
    public function __invoke(): Response
    {
        $sitemap = url('/sitemap.xml');
        $index = config('seo.index');

        $lines = [
            'User-agent: *',
            $index ? 'Allow: /' : 'Disallow: /',
            'Disallow: /admin',
            'Disallow: /booking',
            'Disallow: /brief',
            '',
            'Sitemap: '.$sitemap,
        ];

        return response(implode("\n", $lines)."\n", 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }
}

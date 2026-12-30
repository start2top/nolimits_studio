<?php

namespace App\Http\Controllers;

use App\Services\SiteSettings;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function __invoke(SiteSettings $settings): View
    {
        return view('landing', [
            'services' => $settings->services(),
            'contacts' => config('studio'),
            'metrics' => $settings->metrics(),
            'steps' => $settings->steps(),
            'funnel' => $settings->funnel(),
            'partners' => collect(config('studio.partners', []))
                ->filter(fn (array $partner) => filled($partner['url'] ?? null))
                ->values()
                ->all(),
        ]);
    }
}

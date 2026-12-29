<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class LandingController extends Controller
{
    public function __invoke(): View
    {
        return view('landing', [
            'services' => config('booking.services'),
            'contacts' => config('studio'),
            'metrics' => config('booking.metrics'),
            'steps' => config('booking.steps'),
            'partners' => collect(config('studio.partners', []))
                ->filter(fn (array $partner) => filled($partner['url'] ?? null))
                ->values()
                ->all(),
        ]);
    }
}

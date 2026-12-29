<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\View\View;

class OfferController extends Controller
{
    public function __invoke(): View
    {
        abort_unless(config('offer.enabled'), 404);

        $published = Carbon::parse((string) config('offer.published_at'))
            ->locale(config('app.locale', 'ru'));

        return view('offer', [
            'contacts' => config('studio'),
            'offer' => [
                'city' => config('offer.city'),
                'published_at' => $published->translatedFormat('d F Y г.'),
                'contractor' => config('offer.contractor'),
                'inn' => config('offer.inn'),
                'price' => $this->formatPrice((string) config('offer.price')),
            ],
        ]);
    }

    // Число из .env → «150 000», иначе оставляем как есть ([цена] и т.п.)
    private function formatPrice(string $raw): string
    {
        $raw = trim($raw);
        $digits = preg_replace('/\D+/', '', $raw) ?? '';

        if ($digits !== '' && $digits === preg_replace('/\s+/', '', $raw)) {
            return number_format((int) $digits, 0, ',', ' ');
        }

        return $raw;
    }
}

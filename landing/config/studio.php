<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Контакты студии
    |--------------------------------------------------------------------------
    |
    | Всё, что видно на лендинге. Меняется через .env (блок «Студия»).
    | Пустой STUDIO_WHATSAPP_URL / STUDIO_MAX_URL скрывает соответствующую кнопку.
    | Партнёрские URL: STUDIO_PARTNER_JIVO_URL, STUDIO_PARTNER_SPRINTHOST_URL.
    |
    */

    'phone' => env('STUDIO_PHONE', '+7 919 852 18 45'),

    'phone_href' => env('STUDIO_PHONE_HREF', 'tel:+79198521845'),

    'email' => env('STUDIO_EMAIL', 'nolimitslab@yandex.ru'),

    'telegram' => env('STUDIO_TELEGRAM', '@nolimits_studio'),

    'telegram_url' => env('STUDIO_TELEGRAM_URL', 'https://t.me/nolimits_studio'),

    'whatsapp_url' => env('STUDIO_WHATSAPP_URL', 'https://wa.me/79198521845'),

    'max_url' => env('STUDIO_MAX_URL', 'https://max.ru/u/f9LHodD0cOKG_v0CoaceaUT8H1YnF93w8DNV_rgOqzNm0suV9XThR_33LUg'),

    'address' => env('STUDIO_ADDRESS', 'Оренбург, удалённо и по РФ'),

    'hours' => env('STUDIO_HOURS', 'Пн–Пт, 10:00–19:00'),

    'partners' => [
        [
            'id' => 'jivo',
            'name' => 'Jivo',
            'url' => env('STUDIO_PARTNER_JIVO_URL', 'https://www.jivo.ru/?partner_id=48331'),
            'logo' => 'media/partners/jivo.svg',
        ],
        [
            'id' => 'sprinthost',
            'name' => 'SprintHost',
            'url' => env('STUDIO_PARTNER_SPRINTHOST_URL', 'https://sprinthost.ru/s45340'),
            'logo' => 'media/partners/sprinthost.svg',
        ],
    ],

];

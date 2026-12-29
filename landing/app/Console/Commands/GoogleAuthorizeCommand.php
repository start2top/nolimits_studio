<?php

namespace App\Console\Commands;

use App\Services\GoogleCalendarService;
use Illuminate\Console\Command;

class GoogleAuthorizeCommand extends Command
{
    protected $signature = 'google:auth';

    protected $description = 'Показать URL авторизации Google Calendar (OAuth2, offline refresh token)';

    public function handle(GoogleCalendarService $google): int
    {
        if (! filled(config('services.google.client_id'))) {
            $this->error('Заполните GOOGLE_CLIENT_ID и GOOGLE_CLIENT_SECRET в .env');

            return self::FAILURE;
        }

        $this->info('1. Добавьте Redirect URI в Google Cloud Console:');
        $this->line('   '.$google->redirectUri());
        $this->newLine();
        $this->info('2. Откройте ссылку (или /admin/google/connect под админом):');
        $this->line('   '.$google->authorizationUrl());
        $this->newLine();
        $this->info('3. После редиректа скопируйте GOOGLE_REFRESH_TOKEN в .env.');

        return self::SUCCESS;
    }
}

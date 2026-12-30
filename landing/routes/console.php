<?php

use Illuminate\Support\Facades\Schedule;

/*
 * Shared hosting: cron каждую минуту вызывает `php artisan schedule:run`.
 * Воркер не висит постоянно — обрабатывает очередь и завершается.
 */
Schedule::command('queue:work --stop-when-empty --max-time=50 --tries=3')
    ->everyMinute()
    ->withoutOverlapping();

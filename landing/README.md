# No Limits — лендинг с онлайн-записью

Laravel + Blade + ванильный JS. Локально SQLite, на хостинге — MySQL. Очередь `database`: Telegram и Google Calendar уходят в Job, чтобы форма не ждала внешние API.

## Запуск локально

```bash
cd landing
composer install
copy .env.example .env
php artisan key:generate
```

На Windows, если файла SQLite ещё нет:

```bash
type nul >> database\database.sqlite
```

Дальше:

```bash
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Фронтенд в режиме разработки (второй терминал):

```bash
npm run dev
```

Сайт: [http://localhost:8000](http://localhost:8000)  
Админка: [http://localhost:8000/admin](http://localhost:8000/admin)

Логин по умолчанию (меняется в `.env`):

- email: `admin@nolimits.local`
- пароль: `password`

После смены `ADMIN_EMAIL` / `ADMIN_PASSWORD` снова выполните `php artisan db:seed`.

Очередь вручную (если не используете планировщик):

```bash
php artisan queue:work
```

Либо раз в минуту, как на хостинге:

```bash
php artisan schedule:run
```

## Бриф

На втором экране лендинга — пошаговый опросник (12 шагов). Ответы уходят `fetch` на `POST /brief`, сохраняются в `briefs` и в очередь на Telegram.

Вопросы: `config/brief.php`.

## Google Calendar

Прямые HTTP-запросы к Calendar API, пакет `google/apiclient` не нужен.

1. Google Cloud Console: проект → включить **Google Calendar API**.
2. OAuth consent screen + OAuth Client ID типа **Web application**.
3. Redirect URI: `{APP_URL}/admin/google/callback`  
   Локально: `http://localhost:8000/admin/google/callback`
4. `GOOGLE_CLIENT_ID` и `GOOGLE_CLIENT_SECRET` в `.env`.
5. Войдите в админку → **Google Calendar** (или `php artisan google:auth` и откройте URL).
6. После редиректа скопируйте refresh token в `GOOGLE_REFRESH_TOKEN`.
7. `GOOGLE_CALENDAR_ID=primary` или id календаря.
8. `php artisan config:clear`

Job перед созданием события проверяет `freebusy`. Если слот в календаре занят, событие не создаётся, в Telegram уходит предупреждение.

Пока ключи пустые, заявки сохраняются, внешние вызовы пропускаются.

## Telegram

1. [@BotFather](https://t.me/BotFather) → токен в `TELEGRAM_BOT_TOKEN`.
2. Напишите боту любое сообщение.
3. `chat_id` (свой или группы) в `TELEGRAM_CHAT_ID`.  
   Удобно смотреть через `https://api.telegram.org/bot<TOKEN>/getUpdates`.

## Shared hosting

1. Корень сайта — каталог `public`.
2. В `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://ваш-домен`.
3. MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...
```

4. `php artisan migrate --seed --force`
5. Собрать фронт локально (`npm run build`) и залить `public/build`.
6. Cron каждую минуту:

```
* * * * * cd /path/to/landing && php artisan schedule:run >> /dev/null 2>&1
```

Планировщик поднимает `queue:work --stop-when-empty` — отдельный демон на shared hosting не нужен.

Права: `storage` и `bootstrap/cache` должны быть доступны на запись.

## Маршруты

| Метод | URL | Назначение |
| --- | --- | --- |
| GET | `/` | Лендинг |
| GET | `/offer` | Публичная оферта (`OFFER_ENABLED=true`) |
| POST | `/brief` | Бриф перед разработкой |
| GET | `/admin/login` | Вход |
| GET | `/admin` | Список заявок |
| PATCH | `/admin/bookings/{id}` | Статус |
| DELETE | `/admin/bookings/{id}` | Удаление |

## Тесты

```bash
php artisan test
```

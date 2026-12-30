# No Limits — лендинг веб-студии

Laravel + Blade + ванильный JS. Локально SQLite, на хостинге — MySQL. Очередь `database`: бриф уходит в Telegram через Job (на лендинге — сразу, `dispatchSync`).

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

На лендинге — пошаговый опросник (12 шагов) в модальном окне. Ответы уходят `fetch` на `POST /brief`, сохраняются в `briefs` и в Telegram.

Вопросы: `config/brief.php`.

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
| GET | `/admin` | Админка (тексты) |
| GET | `/admin/texts` | Управление текстами |
| GET | `/admin/contacts` | Управление контактами |
| GET | `/admin/seo` | Управление SEO |

## Тесты

```bash
php artisan test
```

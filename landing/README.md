<p align="center">
  <img src="public/media/logo-icon.png" alt="No Limits" width="72" height="72">
</p>

<h1 align="center">No Limits</h1>

<p align="center"><strong>Лендинг веб-студии</strong> · Оренбург · удалённо по РФ</p>

<p align="center">
  <a href="https://nolimitslab.ru/"><strong>🌐 nolimitslab.ru</strong></a>
  &nbsp;·&nbsp;
  <a href="https://t.me/nolimits_studio">Telegram</a>
</p>

---

### Что это

Laravel + Blade + ванильный JS. Локально — SQLite, на хостинге — MySQL.

Бриф с лендинга сразу уходит в Telegram (`dispatchSync`). Очередь `database` на shared hosting поднимает планировщик — отдельный демон не нужен.

| | |
| --- | --- |
| 🖥️ Сайт | [https://nolimitslab.ru](https://nolimitslab.ru/) |
| 🛠️ Стек | Laravel 13 · Vite · Tailwind · Blade |
| 📬 Заявки | Бриф → база → Telegram |
| 🔐 Админка | Тексты · контакты · SEO · счётчики |

---

## 🚀 Запуск локально

```bash
cd landing
composer install
copy .env.example .env
php artisan key:generate
```

На Windows, если SQLite ещё нет:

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

Фронтенд в режиме разработки — **второй терминал**:

```bash
npm run dev
```

#### Адреса

| Где | Ссылка |
| --- | --- |
| Сайт | [http://localhost:8000](http://localhost:8000) |
| Админка | [http://localhost:8000/admin](http://localhost:8000/admin) |

#### Логин по умолчанию

> Меняется в `.env` → `ADMIN_EMAIL` / `ADMIN_PASSWORD`.  
> После смены снова: `php artisan db:seed`.

| | |
| --- | --- |
| ✉️ Почта | `admin@nolimits.local` |
| 🔑 Пароль | `password` |

#### Очередь

Вручную:

```bash
php artisan queue:work
```

Или раз в минуту, как на хостинге:

```bash
php artisan schedule:run
```

---

## 📋 Бриф

На лендинге — пошаговый опросник **(12 шагов)** в модальном окне.

Ответы уходят `fetch` на `POST /brief`, пишутся в таблицу `briefs` и приходят в Telegram.

Вопросы лежат в `config/brief.php`.

---

## ✈️ Telegram

1. [@BotFather](https://t.me/BotFather) → токен в `TELEGRAM_BOT_TOKEN`.
2. Напишите боту любое сообщение.
3. `chat_id` (свой или группы) в `TELEGRAM_CHAT_ID`.

Удобно смотреть апдейты:

```
https://api.telegram.org/bot<TOKEN>/getUpdates
```

---

## ☁️ Shared hosting

1. Корень сайта — каталог `public`.
2. В `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://nolimitslab.ru`.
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
5. Собрать фронт **локально** (`npm run build`) и залить `public/build`.
6. Cron каждую минуту:

```
* * * * * cd /path/to/landing && php artisan schedule:run >> /dev/null 2>&1
```

Планировщик поднимает `queue:work --stop-when-empty`.

Права на запись: `storage` и `bootstrap/cache`.

---

## 🗺️ Маршруты

| Метод | URL | Назначение |
| --- | --- | --- |
| `GET` | `/` | Лендинг |
| `GET` | `/offer` | Публичная оферта (`OFFER_ENABLED=true`) |
| `POST` | `/brief` | Бриф перед разработкой |
| `GET` | `/admin/login` | Вход |
| `GET` | `/admin` | Админка (тексты) |
| `GET` | `/admin/texts` | Управление текстами |
| `GET` | `/admin/contacts` | Управление контактами |
| `GET` | `/admin/seo` | SEO, верификация, счётчики |

---

## ✅ Тесты

```bash
php artisan test
```

<p align="center"><sub>No Limits · лендинги</sub></p>

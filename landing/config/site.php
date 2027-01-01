<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Редактируемые поля лендинга (админка)
    |--------------------------------------------------------------------------
    |
    | Значения по умолчанию совпадают с текущими текстами сайта.
    | Переопределения хранятся в site_settings.
    |
    */

    'texts' => [
        'title' => 'Управление текстами',
        'save' => 'Сохранить тексты',
        'sections' => [
            'header' => [
                'label' => 'Шапка и подвал',
                'fields' => [
                    'skip_label' => ['label' => 'Ссылка «пропустить»', 'default' => 'К брифу'],
                    'logo_tag' => ['label' => 'Подпись логотипа', 'default' => 'studio'],
                    'nav_services' => ['label' => 'Меню: Услуги', 'default' => 'Услуги'],
                    'nav_system' => ['label' => 'Меню: Как работает', 'default' => 'Как работает'],
                    'nav_brief' => ['label' => 'Меню: Бриф', 'default' => 'Бриф'],
                    'footer_brand' => ['label' => 'Подвал: бренд', 'default' => 'No Limits · лендинги'],
                    'footer_offer' => ['label' => 'Подвал: оферта', 'default' => 'Публичная оферта'],
                ],
            ],
            'hero' => [
                'label' => 'Первый экран',
                'fields' => [
                    'hero.eyebrow' => ['label' => 'Надзаголовок', 'default' => 'Веб-студия · Лендинги'],
                    'hero.h1' => ['label' => 'Заголовок H1', 'type' => 'textarea', 'default' => 'Эффективный сайт для любого бизнеса'],
                    'hero.lead' => ['label' => 'Подзаголовок', 'type' => 'textarea', 'default' => 'Одностраничник для получения заявок от клиентов. 6–8 экранов, форма в Telegram, админка. 3–5 дней.'],
                    'hero.cta' => ['label' => 'Кнопка', 'default' => 'Оставить заявку'],
                    'hero.aside' => ['label' => 'Подпись под кнопкой', 'type' => 'textarea', 'default' => '3–5 минут. Ответы сразу задают структуру и объём.'],
                    'hero.frame_kicker' => ['label' => 'Макет: строка сверху', 'default' => 'offer → proof → request'],
                    'hero.frame_title' => ['label' => 'Макет: заголовок', 'type' => 'textarea', 'default' => 'Оффер: что клиент получит и почему сейчас'],
                    'hero.frame_cta' => ['label' => 'Макет: кнопка', 'default' => 'Оставить заявку'],
                    'hero.frame_stat_1' => ['label' => 'Макет: пункт 1', 'default' => 'форма на первом экране'],
                    'hero.frame_stat_2' => ['label' => 'Макет: пункт 2', 'default' => 'заявки в Telegram'],
                    'hero.frame_stat_3' => ['label' => 'Макет: пункт 3', 'default' => 'срок 3–5 дней'],
                ],
            ],
            'brief_teaser' => [
                'label' => 'Блок брифа',
                'fields' => [
                    'brief_teaser.eyebrow' => ['label' => 'Надзаголовок', 'default' => 'Бриф'],
                    'brief_teaser.h2' => ['label' => 'Заголовок', 'type' => 'textarea', 'default' => 'Пара вопросов о проекте — и можно стартовать'],
                    'brief_teaser.note' => ['label' => 'Пояснение', 'type' => 'textarea', 'default' => '3–5 минут. Чтобы было понимание, как лучше сделать страницу под вашу задачу.'],
                    'brief_teaser.cta' => ['label' => 'Кнопка', 'default' => 'Начать'],
                ],
            ],
            'metrics' => [
                'label' => 'Цифры',
                'fields' => [
                    'metrics.0.value' => ['label' => '1. Значение', 'default' => '3–5 дней'],
                    'metrics.0.label' => ['label' => '1. Подпись', 'type' => 'textarea', 'default' => 'от брифа до рабочей страницы'],
                    'metrics.1.value' => ['label' => '2. Значение', 'default' => '1 действие'],
                    'metrics.1.label' => ['label' => '2. Подпись', 'type' => 'textarea', 'default' => 'на странице: заявка на звонок, без шума вокруг'],
                    'metrics.2.value' => ['label' => '3. Значение', 'default' => 'от 25 000 ₽'],
                    'metrics.2.label' => ['label' => '3. Подпись', 'type' => 'textarea', 'default' => 'фикс по составу работ, без почасовки'],
                ],
            ],
            'services' => [
                'label' => 'Услуги',
                'fields' => [
                    'services.eyebrow' => ['label' => 'Надзаголовок', 'default' => 'Услуги'],
                    'services.h2' => ['label' => 'Заголовок', 'default' => 'Что входит в лендинг'],
                    'services.note' => ['label' => 'Пояснение', 'type' => 'textarea', 'default' => 'Одна страница под заявку: 6–8 экранов, форма в Telegram, админка, базовая SEO-настройка и запуск на хостинге.'],
                    'services.0.title' => ['label' => '01. Заголовок', 'default' => 'Структура и оффер'],
                    'services.0.description' => ['label' => '01. Текст', 'type' => 'textarea', 'default' => 'Цель страницы, одно действие, порядок блоков: заголовок, аргументы, возражения, доказательства, форма.'],
                    'services.1.title' => ['label' => '02. Заголовок', 'default' => 'Тексты под трафик'],
                    'services.1.description' => ['label' => '02. Текст', 'type' => 'textarea', 'default' => 'Что получит человек, почему сейчас, почему можно доверять. Без «добро пожаловать».'],
                    'services.2.title' => ['label' => '03. Заголовок', 'default' => 'Дизайн и вёрстка'],
                    'services.2.description' => ['label' => '03. Текст', 'type' => 'textarea', 'default' => 'Адаптив под телефон и десктоп. Страница как рабочий инструмент, а не витрина.'],
                    'services.3.title' => ['label' => '04. Заголовок', 'default' => 'Форма заявки и Telegram'],
                    'services.3.description' => ['label' => '04. Текст', 'type' => 'textarea', 'default' => 'Имя и телефон на первом экране и в конце. Заявка приходит ботом в Telegram — без задержек.'],
                    'services.4.title' => ['label' => '05. Заголовок', 'default' => 'Хостинг, SEO и запуск'],
                    'services.4.description' => ['label' => '05. Текст', 'type' => 'textarea', 'default' => 'Залив на хостинг, парковка домена, базовая SEO-настройка (Title, Description, sitemap, robots) и регистрация в Яндекс и Google.'],
                    'services.5.title' => ['label' => '06. Заголовок', 'default' => 'Админка'],
                    'services.5.description' => ['label' => '06. Текст', 'type' => 'textarea', 'default' => 'Меняете тексты, фото и цены сами — без разработчика.'],
                ],
            ],
            'process' => [
                'label' => 'Процесс',
                'fields' => [
                    'process.eyebrow' => ['label' => 'Надзаголовок', 'default' => 'Процесс'],
                    'process.h2' => ['label' => 'Заголовок', 'default' => 'Бриф → структура → сборка.'],
                    'process.0.title' => ['label' => '01. Заголовок', 'default' => 'Бриф 3–5 минут'],
                    'process.0.text' => ['label' => '01. Текст', 'type' => 'textarea', 'default' => 'Цель, аудитория, возражения, блоки, материалы. По ответам сразу видно, что собирать.'],
                    'process.1.title' => ['label' => '02. Заголовок', 'default' => 'Структура и оффер'],
                    'process.1.text' => ['label' => '02. Текст', 'type' => 'textarea', 'default' => 'Порядок блоков и смыслы фиксируем до визуала.'],
                    'process.2.title' => ['label' => '03. Заголовок', 'default' => 'Сборка и запуск'],
                    'process.2.text' => ['label' => '03. Текст', 'type' => 'textarea', 'default' => 'Дизайн, вёрстка, форма в Telegram, админка, SEO. Залив на хостинг и проверка.'],
                ],
            ],
            'system' => [
                'label' => 'Схема «как работает»',
                'fields' => [
                    'system.eyebrow' => ['label' => 'Надзаголовок', 'default' => 'Контур страницы'],
                    'system.h2' => ['label' => 'Заголовок', 'default' => 'Как трафик превращается в звонок'],
                    'system.hint' => ['label' => 'Подсказка', 'type' => 'textarea', 'default' => 'Наведите курсор на схему: от рекламы до заявки. Кликните этап — покажу, что в нём делаем.'],
                    'system.aria' => ['label' => 'Подпись схемы (для скринридеров)', 'type' => 'textarea', 'default' => 'Интерактивная схема: трафик, экран, доверие, заявка, звонок'],
                    'funnel.0.label' => ['label' => '1. Название', 'default' => 'Трафик'],
                    'funnel.0.text' => ['label' => '1. Текст', 'type' => 'textarea', 'default' => 'Реклама и органика заходят на один экран — без развилок и «ещё посмотреть».'],
                    'funnel.1.label' => ['label' => '2. Название', 'default' => 'Экран'],
                    'funnel.1.text' => ['label' => '2. Текст', 'type' => 'textarea', 'default' => 'Оффер и действие видны сразу. Не «добро пожаловать», а зачем звонить.'],
                    'funnel.2.label' => ['label' => '3. Название', 'default' => 'Доверие'],
                    'funnel.2.text' => ['label' => '3. Текст', 'type' => 'textarea', 'default' => 'Сроки, факты, возражения. Человек понимает риск до того, как оставит номер.'],
                    'funnel.3.label' => ['label' => '4. Название', 'default' => 'Заявка'],
                    'funnel.3.text' => ['label' => '4. Текст', 'type' => 'textarea', 'default' => 'Имя и телефон. Одно поле действия — страница не конкурирует сама с собой.'],
                    'funnel.4.label' => ['label' => '5. Название', 'default' => 'Звонок'],
                    'funnel.4.text' => ['label' => '5. Текст', 'type' => 'textarea', 'default' => 'Вы перезваниваете. Лендинг сделал работу: привёл разговор, а не просмотр.'],
                ],
            ],
            'partners' => [
                'label' => 'Партнёры (тексты)',
                'fields' => [
                    'partners.eyebrow' => ['label' => 'Надзаголовок', 'default' => 'Партнёры'],
                    'partners.h2' => ['label' => 'Заголовок', 'default' => 'Официальный партнёр'],
                ],
            ],
            'contacts_copy' => [
                'label' => 'Блок контактов (подписи)',
                'fields' => [
                    'contacts.eyebrow' => ['label' => 'Надзаголовок', 'default' => 'Контакты'],
                    'contacts.h2' => ['label' => 'Заголовок', 'default' => 'Можно написать напрямую'],
                    'contacts.label_phone' => ['label' => 'Подпись: телефон', 'default' => 'Телефон'],
                    'contacts.label_telegram' => ['label' => 'Подпись: Telegram', 'default' => 'Telegram'],
                    'contacts.label_whatsapp' => ['label' => 'Подпись: WhatsApp', 'default' => 'WhatsApp'],
                    'contacts.label_max' => ['label' => 'Подпись: MAX', 'default' => 'MAX'],
                    'contacts.label_email' => ['label' => 'Подпись: почта', 'default' => 'Почта'],
                    'contacts.label_hours' => ['label' => 'Подпись: часы', 'default' => 'Часы'],
                    'contacts.whatsapp_text' => ['label' => 'Текст ссылки WhatsApp', 'default' => 'WhatsApp'],
                    'contacts.max_text' => ['label' => 'Текст ссылки MAX', 'default' => 'MAX'],
                ],
            ],
            'cta' => [
                'label' => 'Нижний призыв',
                'fields' => [
                    'cta.eyebrow' => ['label' => 'Надзаголовок', 'default' => 'Следующий шаг'],
                    'cta.h2' => ['label' => 'Заголовок', 'type' => 'textarea', 'default' => 'Обсудить проект'],
                    'cta.note' => ['label' => 'Пояснение', 'type' => 'textarea', 'default' => 'Хватит тянуть — действуйте оставьте заявку, и получите прозрачный расчёт с ценой и планом.'],
                    'cta.button' => ['label' => 'Кнопка', 'default' => 'Обсудить проект'],
                    'cta.telegram' => ['label' => 'Кнопка Telegram', 'default' => 'Telegram'],
                    'cta.whatsapp' => ['label' => 'Кнопка WhatsApp', 'default' => 'WhatsApp'],
                    'cta.max' => ['label' => 'Кнопка MAX', 'default' => 'MAX'],
                    'cta.messengers_aria' => ['label' => 'Подпись блока мессенджеров', 'default' => 'Написать в мессенджеры'],
                ],
            ],
            'brief_modal' => [
                'label' => 'Окно брифа',
                'fields' => [
                    'brief.eyebrow' => ['label' => 'Надзаголовок', 'default' => 'Бриф'],
                    'brief.title' => ['label' => 'Заголовок', 'default' => 'Опросник перед разработкой лендинга'],
                    'brief.note' => ['label' => 'Пояснение', 'type' => 'textarea', 'default' => '3–5 минут. Ответы сразу задают структуру, блоки и функционал.'],
                    'brief.close' => ['label' => 'Кнопка закрыть (для скринридеров)', 'default' => 'Закрыть бриф'],
                    'brief.back' => ['label' => 'Кнопка «Назад»', 'default' => 'Назад'],
                    'brief.next' => ['label' => 'Кнопка «Далее»', 'default' => 'Далее'],
                    'brief.submit' => ['label' => 'Кнопка отправки', 'default' => 'Отправить бриф'],
                    'brief.success_title' => ['label' => 'Успех: заголовок', 'default' => 'Бриф получен'],
                    'brief.success_text' => ['label' => 'Успех: текст', 'type' => 'textarea', 'default' => 'Спасибо, ответы у меня. Свяжусь с вами в ближайшее время — обычно в течение рабочего дня.'],
                    'brief.success_ask' => ['label' => 'Успех: приглашение в мессенджеры', 'type' => 'textarea', 'default' => 'Если удобнее написать сразу — выберите мессенджер:'],
                    'brief.label_name' => ['label' => 'Поле: имя', 'default' => 'Имя'],
                    'brief.label_contact' => ['label' => 'Поле: телефон / Telegram', 'default' => 'Телефон / Telegram'],
                    'brief.label_email' => ['label' => 'Поле: email', 'default' => 'Email'],
                ],
            ],
            'messengers' => [
                'label' => 'Плавающие кнопки',
                'fields' => [
                    'messengers.aria' => ['label' => 'Подпись блока', 'default' => 'Мессенджеры'],
                    'messengers.telegram' => ['label' => 'Telegram (для скринридеров)', 'default' => 'Написать в Telegram'],
                    'messengers.whatsapp' => ['label' => 'WhatsApp (для скринридеров)', 'default' => 'Написать в WhatsApp'],
                    'messengers.max' => ['label' => 'MAX (для скринридеров)', 'default' => 'Написать в MAX'],
                ],
            ],
        ],
    ],

    'contacts' => [
        'title' => 'Управление контактами',
        'save' => 'Сохранить контакты',
        'sections' => [
            'main' => [
                'label' => 'Связь',
                'fields' => [
                    'phone' => ['label' => 'Телефон (как на сайте)', 'default' => '+7 919 852 18 45'],
                    'phone_href' => ['label' => 'Ссылка телефона', 'hint' => 'tel:+79198521845', 'default' => 'tel:+79198521845'],
                    'email' => ['label' => 'Почта', 'type' => 'email', 'default' => 'nolimitslab@yandex.ru'],
                    'hours' => ['label' => 'Часы работы', 'default' => 'Пн–Пт, 10:00–19:00'],
                    'address' => ['label' => 'Адрес / география (скрыто на сайте, нужно для SEO)', 'default' => 'Оренбург, удалённо и по РФ'],
                ],
            ],
            'messengers' => [
                'label' => 'Мессенджеры',
                'fields' => [
                    'telegram' => ['label' => 'Telegram (текст)', 'default' => '@nolimits_studio'],
                    'telegram_url' => ['label' => 'Ссылка Telegram', 'default' => 'https://t.me/nolimits_studio'],
                    'whatsapp_url' => ['label' => 'Ссылка WhatsApp', 'hint' => 'Пустое поле скроет кнопки WhatsApp.', 'default' => 'https://wa.me/79198521845'],
                    'max_url' => [
                        'label' => 'Ссылка MAX',
                        'hint' => 'Профиль в MAX. Пустое поле скроет кнопки MAX на сайте.',
                        'default' => 'https://max.ru/u/f9LHodD0cOKG_v0CoaceaUT8H1YnF93w8DNV_rgOqzNm0suV9XThR_33LUg',
                    ],
                ],
            ],
            'offer' => [
                'label' => 'Оферта',
                'fields' => [
                    'offer_contractor' => ['label' => 'Оферта: ФИО исполнителя', 'default' => 'Рахманин Владислав Юрьевич'],
                    'offer_inn' => ['label' => 'Оферта: ИНН', 'default' => '561023883606'],
                ],
            ],
            'partners' => [
                'label' => 'Партнёрские ссылки',
                'fields' => [
                    'partner_jivo_url' => ['label' => 'Jivo', 'default' => 'https://www.jivo.ru/?partner_id=48331'],
                    'partner_sprinthost_url' => ['label' => 'SprintHost', 'default' => 'https://sprinthost.ru/s45340'],
                ],
            ],
        ],
    ],

    'seo' => [
        'title' => 'Управление SEO',
        'save' => 'Сохранить SEO',
        'sections' => [
            'meta' => [
                'label' => 'Мета-теги',
                'fields' => [
                    'title' => ['label' => 'Title', 'type' => 'textarea', 'default' => 'Эффективный сайт для любого бизнеса — No Limits'],
                    'description' => ['label' => 'Description', 'type' => 'textarea', 'default' => 'Веб-студия лендингов в Оренбурге. Сайт под ключ недорого: цена и стоимость фиксированы. Заказать сайт под ключ недорого — 6–8 экранов, форма в Telegram, админка. 3–5 дней. Работаем по РФ.'],
                    'keywords' => [
                        'label' => 'Keywords',
                        'type' => 'textarea',
                        'hint' => 'Через запятую. Для Яндекса; Google тег keywords почти не учитывает.',
                        'default' => 'сайт под ключ недорого, сайт под ключ стоимость, заказать сайт под ключ недорого, сайт под ключ цена',
                    ],
                    'index' => ['label' => 'Индексировать сайт (index, follow)', 'type' => 'boolean', 'default' => true],
                ],
            ],
            'og' => [
                'label' => 'Open Graph',
                'fields' => [
                    'og_title' => ['label' => 'OG Title', 'hint' => 'Пустое = как Title', 'default' => ''],
                    'og_description' => ['label' => 'OG Description', 'type' => 'textarea', 'hint' => 'Пустое = как Description', 'default' => ''],
                    'og_image' => ['label' => 'OG Image (путь или URL)', 'default' => '/media/og-cover.png'],
                    'og_image_alt' => ['label' => 'OG Image alt', 'default' => 'No Limits — эффективный сайт для любого бизнеса'],
                ],
            ],
            'geo' => [
                'label' => 'Гео (для поисковиков, на сайте скрыто)',
                'fields' => [
                    'city' => ['label' => 'Город', 'default' => 'Оренбург'],
                    'region' => ['label' => 'Регион', 'default' => 'Оренбургская область'],
                    'region_code' => ['label' => 'Код региона', 'default' => 'RU-ORE'],
                    'country' => ['label' => 'Страна', 'default' => 'Россия'],
                    'geo_lat' => ['label' => 'Широта', 'default' => '51.7727'],
                    'geo_lng' => ['label' => 'Долгота', 'default' => '55.0988'],
                ],
            ],
            'webmaster' => [
                'label' => 'Верификация вебмастеров',
                'fields' => [
                    'yandex_verification' => ['label' => 'Yandex Verification', 'default' => ''],
                    'google_verification' => ['label' => 'Google Site Verification', 'default' => ''],
                ],
            ],
            'analytics' => [
                'label' => 'Счётчики и аналитика',
                'fields' => [
                    'yandex_metrika_id' => [
                        'label' => 'Яндекс.Метрика',
                        'hint' => 'Номер счётчика, только цифры. Пусто — счётчик не ставится.',
                        'default' => '',
                    ],
                    'google_analytics_id' => [
                        'label' => 'Google Analytics 4',
                        'hint' => 'Идентификатор потока, вида G-XXXXXXXX. Пусто — тег не ставится.',
                        'default' => '',
                    ],
                ],
            ],
            'offer_seo' => [
                'label' => 'Страница оферты (мета)',
                'fields' => [
                    'offer_title' => ['label' => 'Title оферты', 'default' => 'Публичная оферта — No Limits'],
                    'offer_description' => ['label' => 'Description оферты', 'type' => 'textarea', 'default' => 'Публичная оферта на разработку лендинга. Условия, оплата и реквизиты. No Limits, Оренбург, работа по всей России.'],
                ],
            ],
            'schema' => [
                'label' => 'JSON-LD (микроразметка)',
                'fields' => [
                    'schema_service_name' => ['label' => 'Название услуги', 'default' => 'Сайт под ключ'],
                    'schema_service_description' => ['label' => 'Описание услуги', 'type' => 'textarea', 'default' => 'Заказать сайт под ключ недорого. Сайт под ключ стоимость и сайт под ключ цена — лендинг под заявки. Оренбург и удалённо по России.'],
                ],
            ],
        ],
    ],

];

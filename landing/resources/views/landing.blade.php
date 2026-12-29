@extends('layouts.public')

@section('title', config('seo.title'))
@section('description', config('seo.description'))
@section('skip_href', '#brief')
@section('skip_label', 'К брифу')

@section('content')
            <section class="hero">
                <div class="hero-media" aria-hidden="true">
                    <video
                        class="hero-video"
                        autoplay
                        muted
                        loop
                        playsinline
                        preload="metadata"
                    >
                        <source src="{{ asset('media/hero.mp4') }}" type="video/mp4">
                    </video>
                </div>
                <div class="hero-veil" aria-hidden="true"></div>
                <div class="wrap hero-grid">
                    <div class="hero-copy">
                        <p class="eyebrow">Веб-студия · Лендинги</p>
                        <h1>Эффективный сайт для любого бизнеса</h1>
                        <p class="lead">
                            Одностраничник для получения заявок от клиентов.
                            6–8 экранов, форма в Telegram, админка. 3–5 дней.
                        </p>
                        <div class="hero-actions">
                            <button class="btn btn-accent" type="button" data-brief-open>
                                Оставить заявку
                            </button>
                            <p class="hero-aside">3–5 минут. Ответы сразу задают структуру и объём.</p>
                        </div>
                    </div>
                    <div class="hero-panel" aria-hidden="true">
                        <div class="hero-frame">
                            <div class="hero-frame-bar">
                                <span></span><span></span><span></span>
                                <em>landing / convert</em>
                            </div>
                            <div class="hero-frame-body">
                                <p class="hero-frame-kicker">offer → proof → request</p>
                                <p class="hero-frame-title">Оффер: что клиент получит и почему сейчас</p>
                                <p class="hero-frame-line"></p>
                                <p class="hero-frame-line short"></p>
                                <div class="hero-frame-cta">Оставить заявку</div>
                                <ul class="hero-frame-stats">
                                    <li>форма на первом экране</li>
                                    <li>заявки в Telegram</li>
                                    <li>срок 3–5 дней</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="brief" class="section section-brief">
                <div class="wrap brief-teaser">
                    <div class="section-head">
                        <p class="eyebrow">Бриф</p>
                        <h2>Пара вопросов о проекте — и можно стартовать</h2>
                        <p class="section-note">
                            3–5 минут. Чтобы было понимание, как лучше сделать страницу под вашу задачу.
                        </p>
                    </div>
                    <button class="btn btn-accent" type="button" data-brief-open>
                        Начать
                    </button>
                </div>
            </section>

            <section class="metrics" aria-label="Почему так">
                <div class="wrap metrics-grid">
                    @foreach ($metrics as $metric)
                        <article class="metric">
                            <p class="metric-value">{{ $metric['value'] }}</p>
                            <p>{{ $metric['label'] }}</p>
                        </article>
                    @endforeach
                </div>
            </section>

            <section id="services" class="section">
                <div class="wrap">
                    <div class="section-head">
                        <p class="eyebrow">Услуги</p>
                        <h2>Что входит в лендинг</h2>
                        <p class="section-note">
                            Одна страница под заявку: 6–8 экранов, форма в Telegram, админка,
                            базовая SEO-настройка и запуск на хостинге.
                        </p>
                    </div>
                    <ul class="services">
                        @foreach ($services as $service)
                            <li class="service">
                                <span class="service-num">{{ $service['number'] }}</span>
                                <div>
                                    <h3>{{ $service['title'] }}</h3>
                                    <p>{{ $service['description'] }}</p>
                                    @if (! empty($service['meta']))
                                        <p class="service-meta">{{ $service['meta'] }}</p>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>

            <section id="process" class="section section-alt">
                <div class="wrap">
                    <div class="section-head">
                        <p class="eyebrow">Процесс</p>
                        <h2>Бриф → структура → сборка.</h2>
                    </div>
                    <ol class="steps">
                        @foreach ($steps as $step)
                            <li>
                                <span>{{ $step['number'] }}</span>
                                <h3>{{ $step['title'] }}</h3>
                                <p>{{ $step['text'] }}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </section>

            <section id="system" class="section section-system">
                <div class="wrap system-layout">
                    <div class="section-head">
                        <p class="eyebrow">Контур страницы</p>
                        <h2>Как трафик превращается в звонок</h2>
                        <p class="section-note" id="system-hint">
                            Наведите курсор на схему: от рекламы до заявки. Кликните этап — покажу, что в нём делаем.
                        </p>
                        <p class="system-caption" id="system-caption"></p>
                    </div>
                    <div class="system-stage">
                        <canvas
                            id="system-canvas"
                            width="960"
                            height="420"
                            role="img"
                            aria-label="Интерактивная схема: трафик, экран, доверие, заявка, звонок"
                        ></canvas>
                    </div>
                </div>
            </section>

            @if (! empty($partners))
                <section id="partners" class="partners" aria-labelledby="partners-title">
                    <div class="wrap partners-inner">
                        <div class="partners-copy">
                            <p class="eyebrow">Партнёры</p>
                            <h2 id="partners-title">Официальный партнёр</h2>
                        </div>
                        <ul class="partners-list">
                            @foreach ($partners as $partner)
                                <li>
                                    <a
                                        class="partner partner-{{ $partner['id'] }}"
                                        href="{{ $partner['url'] }}"
                                        rel="noreferrer noopener sponsored"
                                        target="_blank"
                                    >
                                        <img
                                            src="{{ asset($partner['logo']) }}"
                                            alt="{{ $partner['name'] }}"
                                            width="160"
                                            height="48"
                                        >
                                        <span class="partner-arrow" aria-hidden="true">
                                            <svg viewBox="0 0 16 16" width="12" height="12" focusable="false">
                                                <path
                                                    fill="currentColor"
                                                    d="M4.2 3.2h8.6v8.6h-1.6V5.9L4.2 12.9 3.1 11.8l7-7H4.2z"
                                                />
                                            </svg>
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </section>
            @endif

            <section id="contacts" class="section">
                <div class="wrap contacts">
                    <div>
                        <p class="eyebrow">Контакты</p>
                        <h2>Можно написать напрямую</h2>
                    </div>
                    <dl class="contact-list">
                        <div>
                            <dt>Телефон</dt>
                            <dd><a href="{{ $contacts['phone_href'] }}">{{ $contacts['phone'] }}</a></dd>
                        </div>
                        <div>
                            <dt>Telegram</dt>
                            <dd><a href="{{ $contacts['telegram_url'] }}" rel="noreferrer" target="_blank">{{ $contacts['telegram'] }}</a></dd>
                        </div>
                        @if (filled($contacts['whatsapp_url']))
                            <div>
                                <dt>WhatsApp</dt>
                                <dd><a href="{{ $contacts['whatsapp_url'] }}" rel="noreferrer" target="_blank">WhatsApp</a></dd>
                            </div>
                        @endif
                        <div>
                            <dt>Почта</dt>
                            <dd><a href="mailto:{{ $contacts['email'] }}">{{ $contacts['email'] }}</a></dd>
                        </div>
                        <div>
                            <dt>Часы</dt>
                            <dd>{{ $contacts['hours'] }}</dd>
                        </div>
                        <div class="visually-hidden">
                            <dt>География</dt>
                            <dd>{{ $contacts['address'] }}</dd>
                        </div>
                    </dl>
                </div>
            </section>

            <section class="brief-cta" aria-labelledby="brief-cta-title">
                <div class="wrap brief-cta-inner">
                    <div>
                        <p class="eyebrow">Следующий шаг</p>
                        <h2 id="brief-cta-title">Это займёт 3–5 минут. Либо напишите в мессенджеры</h2>
                        <p class="section-note">После отправки брифа. Свяжемся с вами в ближайшее время</p>
                    </div>
                    <div class="brief-cta-actions">
                        <button class="btn btn-accent" type="button" data-brief-open>
                            Обсудить проект
                        </button>
                        <nav class="brief-success-contacts" aria-label="Написать в мессенджеры">
                            @if (filled($contacts['telegram_url']))
                                <a
                                    class="brief-contact brief-contact-tg"
                                    href="{{ $contacts['telegram_url'] }}"
                                    rel="noreferrer noopener"
                                    target="_blank"
                                >
                                    Telegram
                                </a>
                            @endif
                            @if (filled($contacts['whatsapp_url']))
                                <a
                                    class="brief-contact brief-contact-wa"
                                    href="{{ $contacts['whatsapp_url'] }}"
                                    rel="noreferrer noopener"
                                    target="_blank"
                                >
                                    WhatsApp
                                </a>
                            @endif
                            @if (filled($contacts['phone_href']))
                                <a class="brief-contact brief-contact-phone" href="{{ $contacts['phone_href'] }}">
                                    {{ $contacts['phone'] }}
                                </a>
                            @endif
                        </nav>
                    </div>
                </div>
            </section>
@endsection

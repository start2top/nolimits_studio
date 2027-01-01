@extends('layouts.public')

@section('title', config('seo.title'))
@section('description', config('seo.description'))
@section('skip_href', '#brief')
@section('skip_label', site('texts.skip_label'))

@php
    $heroPoster = asset('media/hero-poster.webp').'?v='.filemtime(public_path('media/hero-poster.webp'));
    $heroAnim = asset('media/hero.webp').'?v='.filemtime(public_path('media/hero.webp'));
@endphp

@push('head')
        <link rel="preload" as="image" href="{{ $heroPoster }}" type="image/webp" fetchpriority="high">
@endpush

@section('content')
            <section class="hero">
                <div class="hero-media" aria-hidden="true">
                    <img
                        class="hero-video"
                        src="{{ $heroPoster }}"
                        alt=""
                        width="1280"
                        height="720"
                        decoding="async"
                        fetchpriority="high"
                        data-hero-src="{{ $heroAnim }}"
                        data-hero-loop-ms="14000"
                    >
                </div>
                <div class="hero-veil" aria-hidden="true"></div>
                <div class="wrap hero-grid">
                    <div class="hero-copy">
                        <p class="eyebrow">{{ site('texts.hero.eyebrow') }}</p>
                        <h1>{{ site('texts.hero.h1') }}</h1>
                        <p class="lead">{{ site('texts.hero.lead') }}</p>
                        <div class="hero-actions">
                            <button class="btn btn-accent" type="button" data-brief-open>
                                {{ site('texts.hero.cta') }}
                            </button>
                            <p class="hero-aside">{{ site('texts.hero.aside') }}</p>
                        </div>
                    </div>
                    <div class="hero-panel" aria-hidden="true">
                        <div class="hero-frame">
                            <div class="hero-frame-bar">
                                <span></span><span></span><span></span>
                                <em>landing / convert</em>
                            </div>
                            <div class="hero-frame-body">
                                <p class="hero-frame-kicker">{{ site('texts.hero.frame_kicker') }}</p>
                                <p class="hero-frame-title">{{ site('texts.hero.frame_title') }}</p>
                                <p class="hero-frame-line"></p>
                                <p class="hero-frame-line short"></p>
                                <div class="hero-frame-cta">{{ site('texts.hero.frame_cta') }}</div>
                                <ul class="hero-frame-stats">
                                    <li>{{ site('texts.hero.frame_stat_1') }}</li>
                                    <li>{{ site('texts.hero.frame_stat_2') }}</li>
                                    <li>{{ site('texts.hero.frame_stat_3') }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="brief" class="section section-brief">
                <div class="wrap brief-teaser">
                    <div class="section-head">
                        <p class="eyebrow">{{ site('texts.brief_teaser.eyebrow') }}</p>
                        <h2>{{ site('texts.brief_teaser.h2') }}</h2>
                        <p class="section-note">{{ site('texts.brief_teaser.note') }}</p>
                    </div>
                    <button class="btn btn-accent" type="button" data-brief-open>
                        {{ site('texts.brief_teaser.cta') }}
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
                        <p class="eyebrow">{{ site('texts.services.eyebrow') }}</p>
                        <h2>{{ site('texts.services.h2') }}</h2>
                        <p class="section-note">{{ site('texts.services.note') }}</p>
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
                        <p class="eyebrow">{{ site('texts.process.eyebrow') }}</p>
                        <h2>{{ site('texts.process.h2') }}</h2>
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
                        <p class="eyebrow">{{ site('texts.system.eyebrow') }}</p>
                        <h2>{{ site('texts.system.h2') }}</h2>
                        <p class="section-note" id="system-hint">{{ site('texts.system.hint') }}</p>
                        <p class="system-caption" id="system-caption"></p>
                    </div>
                    <div class="system-stage">
                        <script type="application/json" id="system-nodes">@json($funnel)</script>
                        <canvas
                            id="system-canvas"
                            width="960"
                            height="420"
                            role="img"
                            aria-label="{{ site('texts.system.aria') }}"
                        ></canvas>
                    </div>
                </div>
            </section>

            @if (! empty($partners))
                <section id="partners" class="partners" aria-labelledby="partners-title">
                    <div class="wrap partners-inner">
                        <div class="partners-copy">
                            <p class="eyebrow">{{ site('texts.partners.eyebrow') }}</p>
                            <h2 id="partners-title">{{ site('texts.partners.h2') }}</h2>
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
                        <p class="eyebrow">{{ site('texts.contacts.eyebrow') }}</p>
                        <h2>{{ site('texts.contacts.h2') }}</h2>
                    </div>
                    <dl class="contact-list">
                        <div>
                            <dt>{{ site('texts.contacts.label_phone') }}</dt>
                            <dd><a href="{{ $contacts['phone_href'] }}">{{ $contacts['phone'] }}</a></dd>
                        </div>
                        <div>
                            <dt>{{ site('texts.contacts.label_telegram') }}</dt>
                            <dd><a href="{{ $contacts['telegram_url'] }}" rel="noreferrer" target="_blank">{{ $contacts['telegram'] }}</a></dd>
                        </div>
                        @if (filled($contacts['whatsapp_url']))
                            <div>
                                <dt>{{ site('texts.contacts.label_whatsapp') }}</dt>
                                <dd><a href="{{ $contacts['whatsapp_url'] }}" rel="noreferrer" target="_blank">{{ site('texts.contacts.whatsapp_text') }}</a></dd>
                            </div>
                        @endif
                        @if (filled($contacts['max_url']))
                            <div>
                                <dt>{{ site('texts.contacts.label_max') }}</dt>
                                <dd><a href="{{ $contacts['max_url'] }}" rel="noreferrer" target="_blank">{{ site('texts.contacts.max_text') }}</a></dd>
                            </div>
                        @endif
                        <div>
                            <dt>{{ site('texts.contacts.label_email') }}</dt>
                            <dd><a href="mailto:{{ $contacts['email'] }}">{{ $contacts['email'] }}</a></dd>
                        </div>
                        <div>
                            <dt>{{ site('texts.contacts.label_hours') }}</dt>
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
                        <p class="eyebrow">{{ site('texts.cta.eyebrow') }}</p>
                        <h2 id="brief-cta-title">{{ site('texts.cta.h2') }}</h2>
                        <p class="section-note">Хватит тянуть — действуйте оставьте заявку, и получите прозрачный расчёт с ценой и планом.</p>
                    </div>
                    <div class="brief-cta-actions">
                        <button class="btn btn-accent" type="button" data-brief-open>
                            {{ site('texts.cta.button') }}
                        </button>
                        <nav class="brief-success-contacts brief-cta-messengers" aria-label="{{ site('texts.cta.messengers_aria') }}">
                            @if (filled($contacts['telegram_url']))
                                <a
                                    class="brief-contact brief-contact-icon brief-contact-tg"
                                    href="{{ $contacts['telegram_url'] }}"
                                    rel="noreferrer noopener"
                                    target="_blank"
                                    aria-label="{{ site('texts.cta.telegram') }}"
                                >
                                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                        <path fill="currentColor" d="M21.5 3.6c.4-.2.8.2.7.6L19 20.3c-.1.4-.5.5-.8.3l-5.4-4.1-2.6 2.5c-.3.3-.8.1-.8-.3l.2-4.8 9.8-8.8-12.1 7.6-4.4-1.4c-.4-.1-.4-.7.1-.9z"/>
                                    </svg>
                                </a>
                            @endif
                            @if (filled($contacts['whatsapp_url']))
                                <a
                                    class="brief-contact brief-contact-icon brief-contact-wa"
                                    href="{{ $contacts['whatsapp_url'] }}"
                                    rel="noreferrer noopener"
                                    target="_blank"
                                    aria-label="{{ site('texts.cta.whatsapp') }}"
                                >
                                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                        <path fill="currentColor" d="M12.04 2C6.5 2 2 6.37 2 11.76c0 1.72.46 3.4 1.34 4.88L2 22l5.54-1.44A10.2 10.2 0 0 0 12.04 22C17.58 22 22 17.63 22 12.24 22 6.87 17.58 2.5 12.04 2.5zm0 18.2c-1.54 0-3.04-.4-4.36-1.16l-.31-.18-3.29.86.88-3.18-.2-.33A8.1 8.1 0 0 1 3.9 11.76c0-4.4 3.66-7.98 8.14-7.98 4.48 0 8.14 3.58 8.14 7.98 0 4.4-3.66 7.98-8.14 7.98zm4.46-5.97c-.24-.12-1.44-.71-1.66-.79-.22-.08-.38-.12-.54.12s-.62.79-.76.95-.28.18-.52.06a6.6 6.6 0 0 1-1.94-1.2 7.3 7.3 0 0 1-1.34-1.67c-.14-.24 0-.37.1-.49.11-.11.24-.28.36-.42.12-.14.16-.24.24-.4.08-.16.04-.3-.02-.42-.06-.12-.54-1.3-.74-1.78-.2-.48-.4-.41-.54-.42h-.46c-.16 0-.42.06-.64.3s-.84.82-.84 2 .86 2.32 1 2.48c.12.16 1.7 2.6 4.12 3.64.58.25 1.02.4 1.37.51.58.18 1.1.16 1.52.1.46-.07 1.44-.59 1.64-1.16.2-.56.2-1.04.14-1.14-.06-.1-.22-.16-.46-.28z"/>
                                    </svg>
                                </a>
                            @endif
                            @if (filled($contacts['max_url']))
                                <a
                                    class="brief-contact brief-contact-icon brief-contact-max"
                                    href="{{ $contacts['max_url'] }}"
                                    rel="noreferrer noopener"
                                    target="_blank"
                                    aria-label="{{ site('texts.cta.max') }}"
                                >
                                    @include('partials.icon-max')
                                </a>
                            @endif
                            @if (filled($contacts['phone_href']))
                                <a
                                    class="brief-contact brief-contact-icon brief-contact-phone"
                                    href="{{ $contacts['phone_href'] }}"
                                    aria-label="{{ $contacts['phone'] }}"
                                >
                                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                        <path fill="currentColor" d="M6.6 10.8c1.5 2.9 3.8 5.2 6.6 6.6l2.2-2.2c.3-.3.7-.4 1.1-.2 1.2.4 2.5.6 3.8.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.6.6 3.8.1.4 0 .8-.2 1.1z"/>
                                    </svg>
                                </a>
                            @endif
                        </nav>
                    </div>
                </div>
            </section>
@endsection

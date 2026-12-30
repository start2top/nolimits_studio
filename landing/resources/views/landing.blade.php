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
                        <p class="section-note">{{ site('texts.cta.note') }}</p>
                    </div>
                    <div class="brief-cta-actions">
                        <button class="btn btn-accent" type="button" data-brief-open>
                            {{ site('texts.cta.button') }}
                        </button>
                        <nav class="brief-success-contacts" aria-label="{{ site('texts.cta.messengers_aria') }}">
                            @if (filled($contacts['telegram_url']))
                                <a
                                    class="brief-contact brief-contact-tg"
                                    href="{{ $contacts['telegram_url'] }}"
                                    rel="noreferrer noopener"
                                    target="_blank"
                                >
                                    {{ site('texts.cta.telegram') }}
                                </a>
                            @endif
                            @if (filled($contacts['whatsapp_url']))
                                <a
                                    class="brief-contact brief-contact-wa"
                                    href="{{ $contacts['whatsapp_url'] }}"
                                    rel="noreferrer noopener"
                                    target="_blank"
                                >
                                    {{ site('texts.cta.whatsapp') }}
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

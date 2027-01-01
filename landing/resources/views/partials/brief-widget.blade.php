@php
    $briefQuestions = $briefQuestions ?? config('brief.questions', []);
@endphp

<div
    class="brief"
    id="brief-widget"
    data-store-url="/brief"
>
    <div class="brief-progress">
        <span id="brief-step-label">1 / {{ count($briefQuestions) }}</span>
        <div class="brief-bar" aria-hidden="true"><i id="brief-bar"></i></div>
    </div>

    <form class="brief-form" id="brief-form" novalidate>
        @csrf
        @foreach ($briefQuestions as $index => $question)
            <fieldset
                class="brief-step"
                data-field="{{ $question['id'] }}"
                data-type="{{ $question['type'] }}"
                @if ($index !== 0) hidden @endif
            >
                <legend>
                    <span>{{ sprintf('%02d', $index + 1) }}</span>
                    {{ $question['title'] }}
                </legend>
                @if (! empty($question['hint']))
                    <p class="brief-hint">{{ $question['hint'] }}</p>
                @endif

                @if ($question['type'] === 'text')
                    <div class="field">
                        <label class="visually-hidden" for="brief-{{ $question['id'] }}">{{ $question['title'] }}</label>
                        <textarea
                            id="brief-{{ $question['id'] }}"
                            name="{{ $question['id'] }}"
                            rows="4"
                            maxlength="2000"
                            placeholder="{{ $question['placeholder'] ?? '' }}"
                        ></textarea>
                        <p class="field-error" data-error-for="{{ $question['id'] }}" hidden></p>
                    </div>
                @elseif ($question['type'] === 'contacts')
                    <div class="brief-contacts">
                        <div class="field">
                            <label for="brief-name">{{ site('texts.brief.label_name') }}</label>
                            <input
                                id="brief-name"
                                name="name"
                                type="text"
                                autocomplete="name"
                                maxlength="100"
                                required
                                placeholder="Алексей"
                            >
                            <p class="field-error" data-error-for="name" hidden></p>
                        </div>
                        <div class="field">
                            <label for="brief-contact">{{ site('texts.brief.label_contact') }}</label>
                            <input
                                id="brief-contact"
                                name="contact"
                                type="text"
                                autocomplete="tel"
                                maxlength="120"
                                required
                                placeholder="+7 … или @username"
                            >
                            <p class="field-error" data-error-for="contact" hidden></p>
                        </div>
                        <div class="field">
                            <label for="brief-email">{{ site('texts.brief.label_email') }}</label>
                            <input
                                id="brief-email"
                                name="email"
                                type="email"
                                autocomplete="email"
                                maxlength="150"
                                placeholder="hello@company.ru"
                            >
                            <p class="field-error" data-error-for="email" hidden></p>
                        </div>
                    </div>
                @else
                    <div class="brief-options" role="group">
                        @foreach ($question['options'] as $option)
                            <label class="brief-option">
                                <input
                                    type="{{ $question['type'] === 'multiple' ? 'checkbox' : 'radio' }}"
                                    name="{{ $question['id'] }}"
                                    value="{{ $option['id'] }}"
                                >
                                <span>{{ $option['label'] }}</span>
                            </label>
                        @endforeach
                        @if (! empty($question['other']))
                            <label class="brief-option">
                                <input
                                    type="{{ $question['type'] === 'multiple' ? 'checkbox' : 'radio' }}"
                                    name="{{ $question['id'] }}"
                                    value="other"
                                >
                                <span>Другое</span>
                            </label>
                            <input
                                class="brief-other"
                                type="text"
                                name="{{ $question['id'] }}_other"
                                data-other-for="{{ $question['id'] }}"
                                maxlength="500"
                                placeholder="Ваш вариант"
                                hidden
                            >
                            <p class="field-error" data-error-for="{{ $question['id'] }}_other" hidden></p>
                        @endif
                    </div>
                    <p class="field-error" data-error-for="{{ $question['id'] }}" hidden></p>
                @endif
            </fieldset>
        @endforeach
    </form>

    <p class="form-status" id="brief-status" hidden></p>

    <div class="brief-nav">
        <button class="btn brief-back" type="button" id="brief-prev">{{ site('texts.brief.back') }}</button>
        <button class="btn btn-accent" type="button" id="brief-next">{{ site('texts.brief.next') }}</button>
        <button class="btn btn-accent" type="submit" form="brief-form" id="brief-submit" hidden>
            {{ site('texts.brief.submit') }}
        </button>
    </div>

    <div class="brief-success" id="brief-success" hidden>
        <h3 id="brief-success-title">{{ site('texts.brief.success_title') }}</h3>
        <p>{{ site('texts.brief.success_text') }}</p>
        <p class="brief-success-ask">{{ site('texts.brief.success_ask') }}</p>
        <nav class="brief-success-contacts" aria-label="Связаться сейчас">
            @if (filled(config('studio.telegram_url')))
                <a
                    class="brief-contact brief-contact-tg"
                    href="{{ config('studio.telegram_url') }}"
                    rel="noreferrer noopener"
                    target="_blank"
                >
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path fill="currentColor" d="M21.5 3.6c.4-.2.8.2.7.6L19 20.3c-.1.4-.5.5-.8.3l-5.4-4.1-2.6 2.5c-.3.3-.8.1-.8-.3l.2-4.8 9.8-8.8-12.1 7.6-4.4-1.4c-.4-.1-.4-.7.1-.9z"/>
                    </svg>
                    Telegram
                </a>
            @endif
            @if (filled(config('studio.whatsapp_url')))
                <a
                    class="brief-contact brief-contact-wa"
                    href="{{ config('studio.whatsapp_url') }}"
                    rel="noreferrer noopener"
                    target="_blank"
                >
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path fill="currentColor" d="M12.04 2C6.5 2 2 6.37 2 11.76c0 1.72.46 3.4 1.34 4.88L2 22l5.54-1.44A10.2 10.2 0 0 0 12.04 22C17.58 22 22 17.63 22 12.24 22 6.87 17.58 2.5 12.04 2.5zm0 18.2c-1.54 0-3.04-.4-4.36-1.16l-.31-.18-3.29.86.88-3.18-.2-.33A8.1 8.1 0 0 1 3.9 11.76c0-4.4 3.66-7.98 8.14-7.98 4.48 0 8.14 3.58 8.14 7.98 0 4.4-3.66 7.98-8.14 7.98zm4.46-5.97c-.24-.12-1.44-.71-1.66-.79-.22-.08-.38-.12-.54.12s-.62.79-.76.95-.28.18-.52.06a6.6 6.6 0 0 1-1.94-1.2 7.3 7.3 0 0 1-1.34-1.67c-.14-.24 0-.37.1-.49.11-.11.24-.28.36-.42.12-.14.16-.24.24-.4.08-.16.04-.3-.02-.42-.06-.12-.54-1.3-.74-1.78-.2-.48-.4-.41-.54-.42h-.46c-.16 0-.42.06-.64.3s-.84.82-.84 2 .86 2.32 1 2.48c.12.16 1.7 2.6 4.12 3.64.58.25 1.02.4 1.37.51.58.18 1.1.16 1.52.1.46-.07 1.44-.59 1.64-1.16.2-.56.2-1.04.14-1.14-.06-.1-.22-.16-.46-.28z"/>
                    </svg>
                    WhatsApp
                </a>
            @endif
            @if (filled(config('studio.max_url')))
                <a
                    class="brief-contact brief-contact-max"
                    href="{{ config('studio.max_url') }}"
                    rel="noreferrer noopener"
                    target="_blank"
                >
                    @include('partials.icon-max')
                    MAX
                </a>
            @endif
            @if (filled(config('studio.phone_href')))
                <a class="brief-contact brief-contact-phone" href="{{ config('studio.phone_href') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path fill="currentColor" d="M6.6 10.8c1.5 2.9 3.8 5.2 6.6 6.6l2.2-2.2c.3-.3.7-.4 1.1-.2 1.2.4 2.5.6 3.8.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.6.6 3.8.1.4 0 .8-.2 1.1z"/>
                    </svg>
                    {{ config('studio.phone') }}
                </a>
            @endif
        </nav>
    </div>
</div>

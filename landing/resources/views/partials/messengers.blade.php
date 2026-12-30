@if (filled(config('studio.telegram_url')) || filled(config('studio.whatsapp_url')))
    <nav class="messengers" aria-label="{{ site('texts.messengers.aria') }}">
        @if (filled(config('studio.telegram_url')))
            <a
                class="messenger messenger-tg"
                href="{{ config('studio.telegram_url') }}"
                rel="noreferrer noopener"
                target="_blank"
                aria-label="{{ site('texts.messengers.telegram') }}"
            >
                <span class="messenger-pulse" aria-hidden="true"></span>
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <path fill="currentColor" d="M21.5 3.6c.4-.2.8.2.7.6L19 20.3c-.1.4-.5.5-.8.3l-5.4-4.1-2.6 2.5c-.3.3-.8.1-.8-.3l.2-4.8 9.8-8.8-12.1 7.6-4.4-1.4c-.4-.1-.4-.7.1-.9z"/>
                </svg>
            </a>
        @endif

        @if (filled(config('studio.whatsapp_url')))
            <a
                class="messenger messenger-wa"
                href="{{ config('studio.whatsapp_url') }}"
                rel="noreferrer noopener"
                target="_blank"
                aria-label="{{ site('texts.messengers.whatsapp') }}"
            >
                <span class="messenger-pulse" aria-hidden="true"></span>
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <path fill="currentColor" d="M12.04 2C6.5 2 2 6.37 2 11.76c0 1.72.46 3.4 1.34 4.88L2 22l5.54-1.44A10.2 10.2 0 0 0 12.04 22C17.58 22 22 17.63 22 12.24 22 6.87 17.58 2.5 12.04 2.5zm0 18.2c-1.54 0-3.04-.4-4.36-1.16l-.31-.18-3.29.86.88-3.18-.2-.33A8.1 8.1 0 0 1 3.9 11.76c0-4.4 3.66-7.98 8.14-7.98 4.48 0 8.14 3.58 8.14 7.98 0 4.4-3.66 7.98-8.14 7.98zm4.46-5.97c-.24-.12-1.44-.71-1.66-.79-.22-.08-.38-.12-.54.12s-.62.79-.76.95-.28.18-.52.06a6.6 6.6 0 0 1-1.94-1.2 7.3 7.3 0 0 1-1.34-1.67c-.14-.24 0-.37.1-.49.11-.11.24-.28.36-.42.12-.14.16-.24.24-.4.08-.16.04-.3-.02-.42-.06-.12-.54-1.3-.74-1.78-.2-.48-.4-.41-.54-.42h-.46c-.16 0-.42.06-.64.3s-.84.82-.84 2 .86 2.32 1 2.48c.12.16 1.7 2.6 4.12 3.64.58.25 1.02.4 1.37.51.58.18 1.1.16 1.52.1.46-.07 1.44-.59 1.64-1.16.2-.56.2-1.04.14-1.14-.06-.1-.22-.16-.46-.28z"/>
                </svg>
            </a>
        @endif
    </nav>
@endif

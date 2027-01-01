@if (filled(config('studio.telegram_url')) || filled(config('studio.whatsapp_url')) || filled(config('studio.max_url')))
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

        @if (filled(config('studio.max_url')))
            <a
                class="messenger messenger-max"
                href="{{ config('studio.max_url') }}"
                rel="noreferrer noopener"
                target="_blank"
                aria-label="{{ site('texts.messengers.max') }}"
            >
                <span class="messenger-pulse" aria-hidden="true"></span>
                <svg class="messenger-logo" viewBox="0 0 64 64" aria-hidden="true" focusable="false">
                    <defs>
                        <linearGradient id="maxFabGrad" x1="18%" y1="96%" x2="88%" y2="6%">
                            <stop offset="0%" stop-color="#5AD4FF"/>
                            <stop offset="40%" stop-color="#4B74FF"/>
                            <stop offset="100%" stop-color="#B14DFF"/>
                        </linearGradient>
                    </defs>
                    <circle cx="32" cy="32" r="32" fill="url(#maxFabGrad)"/>
                    <path fill="#fff" fill-rule="evenodd" d="M32.25 11.4c10.22 0 18.5 8.16 18.5 18.22 0 10.07-8.28 18.23-18.5 18.23-2.78 0-5.4-.6-7.76-1.67l-7.2 3.36c-1.04.48-2.12-.58-1.72-1.66l1.72-5.66A18.12 18.12 0 0 1 13.75 29.62c0-10.06 8.28-18.22 18.5-18.22Zm.08 8.95a9.27 9.27 0 1 0 0 18.54 9.27 9.27 0 0 0 0-18.54Z"/>
                </svg>
            </a>
        @endif
    </nav>
@endif

<dialog
    class="brief-modal"
    id="brief-modal"
    aria-labelledby="brief-modal-title"
>
    <div class="brief-modal-panel">
        <div class="brief-modal-head">
            <div class="brief-modal-intro">
                <p class="eyebrow">{{ site('texts.brief.eyebrow') }}</p>
                <h2 id="brief-modal-title">{{ site('texts.brief.title') }}</h2>
                <p class="brief-modal-note">{{ site('texts.brief.note') }}</p>
            </div>
            <button
                class="brief-modal-close"
                type="button"
                data-brief-close
                aria-label="{{ site('texts.brief.close') }}"
            >
                <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">
                    <path
                        fill="currentColor"
                        d="M18.3 5.7a1 1 0 0 0-1.4 0L12 10.6 7.1 5.7a1 1 0 0 0-1.4 1.4l4.9 4.9-4.9 4.9a1 1 0 1 0 1.4 1.4l4.9-4.9 4.9 4.9a1 1 0 0 0 1.4-1.4L13.4 12l4.9-4.9a1 1 0 0 0 0-1.4Z"
                    />
                </svg>
            </button>
        </div>

        @include('partials.brief-widget')
    </div>
</dialog>

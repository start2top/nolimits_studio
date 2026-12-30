import { initBrief, initBriefModal } from './brief';
import { initFunnel } from './funnel';

const pathOnly = () => `${window.location.pathname}${window.location.search}`;

const scrollToId = (id) => {
    if (!id || id === '#brief') {
        return false;
    }

    const target = document.querySelector(id);
    if (!(target instanceof HTMLElement)) {
        return false;
    }

    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    target.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });

    return true;
};

const stripHash = () => {
    if (!window.location.hash || window.location.hash === '#brief') {
        return;
    }

    window.history.replaceState(null, '', pathOnly());
};

const initHashlessNav = () => {
    document.addEventListener('click', (event) => {
        const link = event.target instanceof Element ? event.target.closest('a[href]') : null;
        if (
            !link
            || link.hasAttribute('data-brief-open')
            || link.classList.contains('skip-link')
        ) {
            return;
        }

        let url;
        try {
            url = new URL(link.getAttribute('href') ?? '', window.location.href);
        } catch {
            return;
        }

        if (url.origin !== window.location.origin || !url.hash || url.hash === '#brief') {
            return;
        }

        const here = window.location.pathname.replace(/\/$/, '') || '/';
        const there = url.pathname.replace(/\/$/, '') || '/';
        if (here !== there) {
            return;
        }

        if (!scrollToId(url.hash)) {
            return;
        }

        event.preventDefault();
        stripHash();
    });

    const hash = window.location.hash;
    if (hash && hash !== '#brief') {
        stripHash();
        window.requestAnimationFrame(() => scrollToId(hash));
    }
};

const initHeroMedia = () => {
    const media = document.querySelector('.hero-video');
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (media instanceof HTMLVideoElement) {
        if (!reduce) {
            media.play().catch(() => {});
        }

        return;
    }

    if (!(media instanceof HTMLImageElement) || reduce) {
        return;
    }

    const durationMs = Number(media.dataset.heroLoopMs);
    if (!Number.isFinite(durationMs) || durationMs <= 0) {
        return;
    }

    // Chromium часто игнорирует loop в animated WebP — перезапускаем декодер.
    let current = media;
    window.setInterval(() => {
        const next = current.cloneNode(true);
        current.replaceWith(next);
        current = next;
    }, durationMs);
};

document.addEventListener('DOMContentLoaded', () => {
    initHeroMedia();

    initHashlessNav();

    const brief = initBrief(document.getElementById('brief-widget'));
    initBriefModal(document.getElementById('brief-modal'), brief);
    initFunnel(document.getElementById('system'));
});

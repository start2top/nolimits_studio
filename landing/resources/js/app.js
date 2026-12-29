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

document.addEventListener('DOMContentLoaded', () => {
    const heroVideo = document.querySelector('.hero-video');
    if (
        heroVideo instanceof HTMLVideoElement
        && !window.matchMedia('(prefers-reduced-motion: reduce)').matches
    ) {
        heroVideo.play().catch(() => {});
    }

    initHashlessNav();

    const brief = initBrief(document.getElementById('brief-widget'));
    initBriefModal(document.getElementById('brief-modal'), brief);
    initFunnel(document.getElementById('system'));
});

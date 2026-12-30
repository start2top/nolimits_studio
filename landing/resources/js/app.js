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
    const desktop = window.matchMedia('(min-width: 861px)').matches;

    if (!(media instanceof HTMLImageElement) || reduce || !desktop) {
        return;
    }

    const animSrc = media.dataset.heroSrc;
    if (!animSrc) {
        return;
    }

    const startLoop = (node) => {
        const durationMs = Number(node.dataset.heroLoopMs);
        if (!Number.isFinite(durationMs) || durationMs <= 0) {
            return;
        }

        // Chromium часто игнорирует loop в animated WebP — перезапускаем декодер.
        let current = node;
        window.setInterval(() => {
            const next = current.cloneNode(true);
            current.replaceWith(next);
            current = next;
        }, durationMs);
    };

    const loadAnim = () => {
        const img = document.querySelector('.hero-video');
        if (!(img instanceof HTMLImageElement) || img.dataset.heroLoaded === '1') {
            return;
        }

        img.dataset.heroLoaded = '1';
        img.addEventListener('load', () => startLoop(img), { once: true });
        img.src = animSrc;
    };

    if (document.readyState === 'complete') {
        loadAnim();
    } else {
        window.addEventListener('load', loadAnim, { once: true });
    }
};

document.addEventListener('DOMContentLoaded', () => {
    initHeroMedia();

    initHashlessNav();

    const brief = initBrief(document.getElementById('brief-widget'));
    initBriefModal(document.getElementById('brief-modal'), brief);
    initFunnel(document.getElementById('system'));
});

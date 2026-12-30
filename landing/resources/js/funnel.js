const NODES = [
    {
        id: 'traffic',
        label: 'Трафик',
        text: 'Реклама и органика заходят на один экран — без развилок и «ещё посмотреть».',
    },
    {
        id: 'screen',
        label: 'Экран',
        text: 'Оффер и действие видны сразу. Не «добро пожаловать», а зачем звонить.',
    },
    {
        id: 'proof',
        label: 'Доверие',
        text: 'Сроки, факты, возражения. Человек понимает риск до того, как оставит номер.',
    },
    {
        id: 'form',
        label: 'Заявка',
        text: 'Имя и телефон. Одно поле действия — страница не конкурирует сама с собой.',
    },
    {
        id: 'call',
        label: 'Звонок',
        text: 'Вы перезваниваете. Лендинг сделал работу: привёл разговор, а не просмотр.',
    },
];

const lerp = (a, b, t) => a + (b - a) * t;

const reduceMotion = () =>
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const layoutNodes = (width, height) => {
    const padX = Math.max(56, width * 0.08);
    const padY = Math.max(48, height * 0.18);
    const n = NODES.length;

    return NODES.map((node, i) => {
        const t = n === 1 ? 0.5 : i / (n - 1);
        const x = lerp(padX, width - padX, t);
        const wave = Math.sin(t * Math.PI) * (height * 0.08);
        const y = height * 0.5 + (i % 2 === 0 ? -wave : wave * 0.35);

        return { ...node, x, y, r: 7 };
    });
};

export function initFunnel(root) {
    if (!root) {
        return;
    }

    const source = root.querySelector('#system-nodes');
    if (source?.textContent) {
        try {
            const parsed = JSON.parse(source.textContent);
            if (Array.isArray(parsed) && parsed.length > 0) {
                NODES.splice(0, NODES.length, ...parsed);
            }
        } catch {
            // оставляем встроенные подписи
        }
    }

    const canvas = root.querySelector('#system-canvas');
    const caption = root.querySelector('#system-caption');
    const hint = root.querySelector('#system-hint');

    if (!canvas) {
        return;
    }

    const ctx = canvas.getContext('2d', { alpha: true });
    if (!ctx) {
        return;
    }

    const pointer = { x: 0, y: 0, tx: 0, ty: 0, inside: false };
    const state = {
        nodes: [],
        particles: [],
        active: 0,
        width: 0,
        height: 0,
        dpr: 1,
        running: false,
        visible: false,
        raf: 0,
    };

    const setCaption = (index) => {
        const node = NODES[index];
        if (!node || !caption) {
            return;
        }

        caption.innerHTML = `<strong>${node.label}</strong> — ${node.text}`;
        state.active = index;
    };

    const spawnParticles = () => {
        const count = reduceMotion() ? 0 : 42;
        state.particles = Array.from({ length: count }, (_, i) => ({
            edge: i % Math.max(1, state.nodes.length - 1),
            t: Math.random(),
            speed: 0.0018 + Math.random() * 0.0024,
            jitter: Math.random() * 6 - 3,
        }));
    };

    const resize = () => {
        const bounds = canvas.getBoundingClientRect();
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        const width = Math.max(320, Math.round(bounds.width));
        const height = Math.max(260, Math.round(bounds.width * 0.48));

        state.dpr = dpr;
        state.width = width;
        state.height = height;
        canvas.width = Math.round(width * dpr);
        canvas.height = Math.round(height * dpr);
        canvas.style.height = `${height}px`;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        state.nodes = layoutNodes(width, height);
        pointer.x = pointer.tx = width * 0.5;
        pointer.y = pointer.ty = height * 0.5;
        spawnParticles();
        draw(true);
    };

    const nearestNode = (x, y) => {
        let best = 0;
        let dist = Infinity;

        state.nodes.forEach((node, i) => {
            const d = (node.x - x) ** 2 + (node.y - y) ** 2;
            if (d < dist) {
                dist = d;
                best = i;
            }
        });

        return best;
    };

    const drawGrid = () => {
        ctx.strokeStyle = 'rgba(255,255,255,0.04)';
        ctx.lineWidth = 1;
        const step = 28;

        for (let x = 0; x < state.width; x += step) {
            ctx.beginPath();
            ctx.moveTo(x, 0);
            ctx.lineTo(x, state.height);
            ctx.stroke();
        }

        for (let y = 0; y < state.height; y += step) {
            ctx.beginPath();
            ctx.moveTo(0, y);
            ctx.lineTo(state.width, y);
            ctx.stroke();
        }
    };

    const drawLinks = () => {
        state.nodes.forEach((node, i) => {
            const next = state.nodes[i + 1];
            if (!next) {
                return;
            }

            const active = i === state.active || i + 1 === state.active;
            ctx.beginPath();
            ctx.moveTo(node.x, node.y);
            const cx = (node.x + next.x) / 2;
            const cy = (node.y + next.y) / 2 + (i % 2 === 0 ? -18 : 18);
            ctx.quadraticCurveTo(cx, cy, next.x, next.y);
            ctx.strokeStyle = active ? 'rgba(122,162,255,0.55)' : 'rgba(122,162,255,0.18)';
            ctx.lineWidth = active ? 1.6 : 1;
            ctx.stroke();
        });
    };

    const drawParticles = () => {
        state.particles.forEach((p) => {
            const a = state.nodes[p.edge];
            const b = state.nodes[p.edge + 1];
            if (!a || !b) {
                return;
            }

            const cx = (a.x + b.x) / 2;
            const cy = (a.y + b.y) / 2 + (p.edge % 2 === 0 ? -18 : 18);
            const t = p.t;
            const mt = 1 - t;
            let x = mt * mt * a.x + 2 * mt * t * cx + t * t * b.x;
            let y = mt * mt * a.y + 2 * mt * t * cy + t * t * b.y;

            if (pointer.inside) {
                const dx = pointer.x - x;
                const dy = pointer.y - y;
                const dist = Math.hypot(dx, dy) || 1;
                const pull = Math.max(0, 1 - dist / 140) * 12;
                x -= (dx / dist) * pull;
                y -= (dy / dist) * pull;
            }

            ctx.beginPath();
            ctx.arc(x, y + p.jitter * 0.15, 1.4, 0, Math.PI * 2);
            ctx.fillStyle = 'rgba(197,214,255,0.8)';
            ctx.fill();
        });
    };

    const drawNodes = () => {
        state.nodes.forEach((node, i) => {
            const active = i === state.active;
            const r = active ? node.r + 3 : node.r;

            ctx.beginPath();
            ctx.arc(node.x, node.y, r + 8, 0, Math.PI * 2);
            ctx.fillStyle = active ? 'rgba(122,162,255,0.12)' : 'rgba(122,162,255,0.04)';
            ctx.fill();

            ctx.beginPath();
            ctx.arc(node.x, node.y, r, 0, Math.PI * 2);
            ctx.fillStyle = active ? '#7aa2ff' : '#1c2230';
            ctx.strokeStyle = '#7aa2ff';
            ctx.lineWidth = 1.2;
            ctx.fill();
            ctx.stroke();

            ctx.font = '500 12px "IBM Plex Mono", ui-monospace, monospace';
            ctx.fillStyle = active ? '#e8eaee' : '#8b919c';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'top';
            ctx.fillText(node.label, node.x, node.y + r + 12);
        });
    };

    const drawPointer = () => {
        if (!pointer.inside || reduceMotion()) {
            return;
        }

        ctx.beginPath();
        ctx.arc(pointer.x, pointer.y, 18, 0, Math.PI * 2);
        ctx.strokeStyle = 'rgba(122,162,255,0.25)';
        ctx.lineWidth = 1;
        ctx.stroke();
    };

    const draw = (staticFrame = false) => {
        ctx.clearRect(0, 0, state.width, state.height);
        drawGrid();
        drawLinks();
        if (!staticFrame && !reduceMotion()) {
            drawParticles();
        }
        drawNodes();
        drawPointer();
    };

    const tick = () => {
        if (!state.running) {
            return;
        }

        pointer.x = lerp(pointer.x, pointer.tx, 0.12);
        pointer.y = lerp(pointer.y, pointer.ty, 0.12);

        if (!reduceMotion()) {
            const boost = pointer.inside ? 1.7 : 1;
            state.particles.forEach((p) => {
                p.t += p.speed * boost;
                if (p.t > 1) {
                    p.t -= 1;
                    p.edge = (p.edge + 1) % Math.max(1, state.nodes.length - 1);
                }
            });
        }

        draw();
        state.raf = window.requestAnimationFrame(tick);
    };

    const start = () => {
        if (state.running || reduceMotion()) {
            draw(true);
            return;
        }

        state.running = true;
        state.raf = window.requestAnimationFrame(tick);
    };

    const stop = () => {
        state.running = false;
        window.cancelAnimationFrame(state.raf);
    };

    const pointFromEvent = (event) => {
        const bounds = canvas.getBoundingClientRect();
        const source = 'touches' in event && event.touches[0] ? event.touches[0] : event;

        return {
            x: source.clientX - bounds.left,
            y: source.clientY - bounds.top,
        };
    };

    const onMove = (event) => {
        const point = pointFromEvent(event);
        pointer.tx = point.x;
        pointer.ty = point.y;
        pointer.inside = true;
        const index = nearestNode(point.x, point.y);
        if (index !== state.active) {
            setCaption(index);
        }
    };

    const onLeave = () => {
        pointer.inside = false;
    };

    const onActivate = (event) => {
        const point = pointFromEvent(event);
        setCaption(nearestNode(point.x, point.y));
    };

    canvas.addEventListener('pointermove', onMove);
    canvas.addEventListener('pointerleave', onLeave);
    canvas.addEventListener('pointerdown', onActivate);

    if (hint && window.matchMedia('(pointer: coarse)').matches) {
        hint.textContent = 'Проведите пальцем по схеме — подсветится этап воронки.';
    }

    const observer = new IntersectionObserver((entries) => {
        state.visible = entries.some((entry) => entry.isIntersecting);
        if (state.visible) {
            start();
        } else {
            stop();
        }
    }, { threshold: 0.15 });

    observer.observe(root);

    const ro = new ResizeObserver(() => resize());
    ro.observe(canvas.parentElement || canvas);

    setCaption(0);
    resize();

    if (reduceMotion()) {
        draw(true);
    }
}

const csrfToken = () =>
    document.querySelector('#brief-form input[name="_token"]')?.value
    || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
    || '';

const setError = (root, field, message) => {
    const node = root.querySelector(`[data-error-for="${field}"]`);
    if (!node) {
        return;
    }

    node.hidden = !message;
    node.textContent = message || '';
};

const clearErrors = (root) => {
    root.querySelectorAll('[data-error-for]').forEach((node) => {
        node.hidden = true;
        node.textContent = '';
    });
};

export function initBrief(root) {
    if (!root) {
        return;
    }

    const form = root.querySelector('#brief-form');
    const steps = [...root.querySelectorAll('.brief-step')];
    const prevBtn = root.querySelector('#brief-prev');
    const nextBtn = root.querySelector('#brief-next');
    const submitBtn = root.querySelector('#brief-submit');
    const labelEl = root.querySelector('#brief-step-label');
    const barEl = root.querySelector('#brief-bar');
    const statusEl = root.querySelector('#brief-status');
    const successEl = root.querySelector('#brief-success');
    const navEl = root.querySelector('.brief-nav');
    const progressEl = root.querySelector('.brief-progress');
    const storeUrl = root.dataset.storeUrl;

    if (!form || steps.length === 0) {
        return;
    }

    let index = 0;

    const showStatus = (message, ok) => {
        if (!statusEl) {
            return;
        }

        if (!message) {
            statusEl.hidden = true;
            statusEl.textContent = '';
            return;
        }

        statusEl.hidden = false;
        statusEl.textContent = message;
        statusEl.classList.toggle('is-ok', ok);
        statusEl.classList.toggle('is-error', !ok);
    };

    const currentStep = () => steps[index];

    const syncOther = (step) => {
        step.querySelectorAll('[data-other-for]').forEach((input) => {
            const name = input.getAttribute('data-other-for');
            const selected = [...step.querySelectorAll(`input[name="${name}"]`)]
                .some((el) => el.checked && el.value === 'other');
            input.hidden = !selected;
            if (!selected) {
                input.value = '';
            }
        });
    };

    const render = () => {
        steps.forEach((step, i) => {
            step.hidden = i !== index;
        });

        const total = steps.length;
        if (labelEl) {
            labelEl.textContent = `${index + 1} / ${total}`;
        }
        if (barEl) {
            barEl.style.width = `${((index + 1) / total) * 100}%`;
        }
        if (prevBtn) {
            prevBtn.disabled = index === 0;
        }

        const last = index === total - 1;
        if (nextBtn) {
            nextBtn.hidden = last;
        }
        if (submitBtn) {
            submitBtn.hidden = !last;
        }

        syncOther(currentStep());
    };

    const stepField = (step) => step.dataset.field;

    const validateStep = () => {
        const step = currentStep();
        const field = stepField(step);
        const type = step.dataset.type;
        clearErrors(root);

        if (type === 'contacts') {
            const name = form.querySelector('[name="name"]')?.value.trim() ?? '';
            const contact = form.querySelector('[name="contact"]')?.value.trim() ?? '';
            let ok = true;

            if (name.length < 2) {
                setError(root, 'name', 'Укажите имя.');
                ok = false;
            }
            if (contact.length < 3) {
                setError(root, 'contact', 'Укажите телефон или Telegram.');
                ok = false;
            }

            return ok;
        }

        if (type === 'text') {
            const value = step.querySelector(`[name="${field}"]`)?.value.trim() ?? '';
            if (value.length < 2) {
                setError(root, field, 'Напишите хотя бы коротко — или «нет».');
                return false;
            }

            return true;
        }

        const checked = [...step.querySelectorAll(`input[name="${field}"]`)].filter((el) => el.checked);
        if (checked.length === 0) {
            setError(root, field, 'Выберите вариант.');
            return false;
        }

        if (checked.some((el) => el.value === 'other')) {
            const other = step.querySelector(`[name="${field}_other"]`)?.value.trim() ?? '';
            if (!other) {
                setError(root, `${field}_other`, 'Укажите свой вариант.');
                return false;
            }
        }

        return true;
    };

    const payload = () => {
        const data = {};

        steps.forEach((step) => {
            const field = stepField(step);
            const type = step.dataset.type;

            if (type === 'contacts') {
                data.name = form.querySelector('[name="name"]')?.value.trim() ?? '';
                data.contact = form.querySelector('[name="contact"]')?.value.trim() ?? '';
                data.email = form.querySelector('[name="email"]')?.value.trim() ?? '';
                return;
            }

            if (type === 'text') {
                data[field] = step.querySelector(`[name="${field}"]`)?.value.trim() ?? '';
                return;
            }

            const inputs = [...step.querySelectorAll(`input[name="${field}"]`)].filter((el) => el.checked);
            if (type === 'multiple') {
                data[field] = inputs.map((el) => el.value);
            } else {
                data[field] = inputs[0]?.value ?? '';
            }

            const other = step.querySelector(`[name="${field}_other"]`);
            const otherValue = other?.value.trim() ?? '';
            if (otherValue) {
                data[`${field}_other`] = otherValue;
            }
        });

        return data;
    };

    prevBtn?.addEventListener('click', () => {
        if (index === 0) {
            return;
        }
        index -= 1;
        showStatus('', true);
        render();
    });

    nextBtn?.addEventListener('click', () => {
        if (!validateStep()) {
            return;
        }
        index = Math.min(index + 1, steps.length - 1);
        showStatus('', true);
        render();
    });

    form.addEventListener('change', (event) => {
        const target = event.target;
        if (!(target instanceof HTMLInputElement)) {
            return;
        }

        syncOther(currentStep());

        if (target.type === 'radio' && target.value !== 'other' && nextBtn && !nextBtn.hidden) {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                return;
            }
            window.setTimeout(() => {
                if (currentStep().contains(target) && target.checked) {
                    nextBtn.click();
                }
            }, 220);
        }
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        showStatus('', true);

        if (!validateStep()) {
            return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'Отправляем…';

        try {
            const response = await fetch(storeUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken(),
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({
                    ...payload(),
                    _token: csrfToken(),
                }),
            });

            const body = await response.json().catch(() => ({}));

            if (response.status === 422) {
                const errors = body.errors ?? {};
                Object.entries(errors).forEach(([field, messages]) => {
                    setError(root, field, messages[0]);
                });

                const firstErrorField = Object.keys(errors)[0];
                if (firstErrorField) {
                    const errorStep = steps.findIndex((step) => (
                        step.dataset.field === firstErrorField
                        || step.querySelector(`[data-error-for="${firstErrorField}"]`)
                    ));
                    if (errorStep >= 0) {
                        index = errorStep;
                        render();
                    }
                }

                const rawMessage = typeof body.message === 'string' ? body.message : '';
                const readable = rawMessage && !rawMessage.startsWith('validation.')
                    ? rawMessage
                    : 'Проверьте ответы и контакты.';
                showStatus(readable, false);
                return;
            }

            if (!response.ok) {
                showStatus(body.message || 'Не удалось отправить. Попробуйте ещё раз.', false);
                return;
            }

            form.hidden = true;
            if (navEl) {
                navEl.hidden = true;
            }
            if (progressEl) {
                progressEl.hidden = true;
            }
            if (successEl) {
                successEl.hidden = false;
            }
        } catch {
            showStatus('Нет связи с сервером. Попробуйте позже.', false);
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Отправить бриф';
        }
    });

    render();

    const reset = () => {
        form.reset();
        form.hidden = false;
        if (navEl) {
            navEl.hidden = false;
        }
        if (progressEl) {
            progressEl.hidden = false;
        }
        if (successEl) {
            successEl.hidden = true;
        }
        index = 0;
        showStatus('', true);
        clearErrors(root);
        render();
    };

    return { reset };
}

export function initBriefModal(dialog, brief) {
    if (!(dialog instanceof HTMLDialogElement)) {
        return;
    }

    const fadeMs = 160;
    const reduceMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let closing = false;

    const isOpenTrigger = (node) => {
        if (!(node instanceof Element)) {
            return false;
        }

        if (node.closest('[data-brief-open]')) {
            return true;
        }

        const link = node.closest('a[href]');
        if (!link) {
            return false;
        }

        const href = link.getAttribute('href') ?? '';

        return href === '#brief' || href.endsWith('/#brief');
    };

    const open = () => {
        if (dialog.open || closing) {
            return;
        }

        if (brief?.reset && dialog.querySelector('#brief-success') && !dialog.querySelector('#brief-success').hidden) {
            brief.reset();
        }

        dialog.classList.remove('is-shown');
        dialog.showModal();
        document.body.classList.add('is-brief-open');

        if (reduceMotion()) {
            dialog.classList.add('is-shown');
            return;
        }

        window.requestAnimationFrame(() => {
            window.requestAnimationFrame(() => {
                dialog.classList.add('is-shown');
            });
        });
    };

    const close = () => {
        if (!dialog.open || closing) {
            return;
        }

        if (reduceMotion() || !dialog.classList.contains('is-shown')) {
            dialog.close();
            return;
        }

        closing = true;
        dialog.classList.remove('is-shown');

        const finish = () => {
            dialog.removeEventListener('transitionend', onEnd);
            window.clearTimeout(timer);
            closing = false;
            if (dialog.open) {
                dialog.close();
            }
        };

        const onEnd = (event) => {
            if (event.target === dialog && event.propertyName === 'opacity') {
                finish();
            }
        };

        dialog.addEventListener('transitionend', onEnd);
        const timer = window.setTimeout(finish, fadeMs + 60);
    };

    dialog.addEventListener('cancel', (event) => {
        event.preventDefault();
        close();
    });

    dialog.addEventListener('close', () => {
        closing = false;
        dialog.classList.remove('is-shown');
        document.body.classList.remove('is-brief-open');
    });

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            close();
        }
    });

    dialog.querySelectorAll('[data-brief-close]').forEach((button) => {
        button.addEventListener('click', close);
    });

    document.addEventListener('click', (event) => {
        const target = event.target;
        if (!(target instanceof Element) || !isOpenTrigger(target)) {
            return;
        }

        event.preventDefault();
        open();
    });

    if (window.location.hash === '#brief') {
        open();
    }
}

const MONTHS = [
    'Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь',
    'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь',
];

const csrfToken = () =>
    document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

const pad = (value) => String(value).padStart(2, '0');

const toDateKey = (year, month, day) => `${year}-${pad(month + 1)}-${pad(day)}`;

const formatPhone = (raw) => {
    const digits = raw.replace(/\D+/g, '').replace(/^8/, '7').replace(/^([^7])/, '7$1');
    const rest = digits.slice(1, 11);
    let result = '+7';

    if (rest.length > 0) {
        result += ` (${rest.slice(0, 3)}`;
    }
    if (rest.length >= 3) {
        result += `) ${rest.slice(3, 6)}`;
    }
    if (rest.length >= 6) {
        result += `-${rest.slice(6, 8)}`;
    }
    if (rest.length >= 8) {
        result += `-${rest.slice(8, 10)}`;
    }

    return result.trim();
};

const setError = (root, field, message) => {
    const node = root.querySelector(`[data-error-for="${field}"]`);
    if (!node) {
        return;
    }

    if (!message) {
        node.hidden = true;
        node.textContent = '';
        return;
    }

    node.hidden = false;
    node.textContent = message;
};

const clearErrors = (root) => {
    root.querySelectorAll('[data-error-for]').forEach((node) => {
        node.hidden = true;
        node.textContent = '';
    });
};

export function initBookingWidget(root) {
    if (!root) {
        return;
    }

    const daysEl = root.querySelector('#cal-days');
    const timesEl = root.querySelector('#cal-times');
    const titleEl = root.querySelector('#cal-title');
    const captionEl = root.querySelector('#cal-caption');
    const prevBtn = root.querySelector('#cal-prev');
    const nextBtn = root.querySelector('#cal-next');
    const form = root.querySelector('#booking-form');
    const slotInput = root.querySelector('#booking-slot');
    const phoneInput = root.querySelector('#booking-phone');
    const nameInput = root.querySelector('#booking-name');
    const statusEl = root.querySelector('#booking-status');
    const submitBtn = root.querySelector('#booking-submit');
    const successEl = root.querySelector('#booking-success');
    const successText = root.querySelector('#booking-success-text');

    const slotsUrl = root.dataset.slotsUrl;
    const calendarUrl = root.dataset.calendarUrl;
    const storeUrl = root.dataset.storeUrl;
    const maxDays = Number(root.dataset.maxDays || 30);

    const today = new Date();
    today.setHours(0, 0, 0, 0);

    const minMonth = new Date(today.getFullYear(), today.getMonth(), 1);
    const horizon = new Date(today);
    horizon.setDate(horizon.getDate() + maxDays);

    const state = {
        year: today.getFullYear(),
        month: today.getMonth(),
        selectedDate: null,
        selectedTime: null,
        days: {},
    };

    const showStatus = (message, ok) => {
        statusEl.hidden = !message;
        statusEl.textContent = message ?? '';
        statusEl.classList.toggle('is-ok', Boolean(ok));
        statusEl.classList.toggle('is-error', Boolean(message) && !ok);
    };

    const monthCursor = () => new Date(state.year, state.month, 1);

    const canGoPrev = () => monthCursor() > minMonth;
    const canGoNext = () => new Date(state.year, state.month, 1) < new Date(horizon.getFullYear(), horizon.getMonth(), 1);

    const loadMonth = async () => {
        const url = `${calendarUrl}?year=${state.year}&month=${state.month + 1}`;
        const response = await fetch(url, { headers: { Accept: 'application/json' } });
        const payload = await response.json();
        state.days = payload.days ?? {};
        renderMonth();
    };

    const renderMonth = () => {
        titleEl.textContent = `${MONTHS[state.month]} ${state.year}`;
        prevBtn.disabled = !canGoPrev();
        nextBtn.disabled = !canGoNext();
        daysEl.replaceChildren();

        const first = new Date(state.year, state.month, 1);
        const startWeekday = (first.getDay() + 6) % 7;
        const daysInMonth = new Date(state.year, state.month + 1, 0).getDate();

        for (let i = 0; i < startWeekday; i += 1) {
            const filler = document.createElement('span');
            filler.className = 'cal-day is-muted';
            daysEl.append(filler);
        }

        for (let day = 1; day <= daysInMonth; day += 1) {
            const key = toDateKey(state.year, state.month, day);
            const available = Boolean(state.days[key]?.available);
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'cal-day';
            button.textContent = String(day);
            button.disabled = !available;

            const asDate = new Date(state.year, state.month, day);
            if (asDate.getTime() === today.getTime()) {
                button.classList.add('is-today');
            }
            if (state.selectedDate === key) {
                button.classList.add('is-selected');
            }

            button.addEventListener('click', () => selectDate(key));
            daysEl.append(button);
        }
    };

    const selectDate = async (key) => {
        state.selectedDate = key;
        state.selectedTime = null;
        slotInput.value = '';
        renderMonth();
        captionEl.textContent = 'Загрузка слотов…';
        timesEl.hidden = true;
        timesEl.replaceChildren();

        const response = await fetch(`${slotsUrl}?date=${key}`, { headers: { Accept: 'application/json' } });
        const payload = await response.json();
        const slots = payload.slots ?? [];

        if (slots.length === 0) {
            captionEl.textContent = 'В этот день слотов нет';
            return;
        }

        captionEl.textContent = 'Выберите время';
        timesEl.hidden = false;

        slots.forEach((slot) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'time-slot';
            button.textContent = slot.time;
            button.disabled = !slot.available;
            button.addEventListener('click', () => {
                state.selectedTime = slot.datetime;
                slotInput.value = slot.datetime;
                timesEl.querySelectorAll('.time-slot').forEach((el) => el.classList.remove('is-selected'));
                button.classList.add('is-selected');
                setError(root, 'slot', '');
            });
            timesEl.append(button);
        });
    };

    prevBtn.addEventListener('click', async () => {
        if (!canGoPrev()) {
            return;
        }
        state.month -= 1;
        if (state.month < 0) {
            state.month = 11;
            state.year -= 1;
        }
        await loadMonth();
    });

    nextBtn.addEventListener('click', async () => {
        if (!canGoNext()) {
            return;
        }
        state.month += 1;
        if (state.month > 11) {
            state.month = 0;
            state.year += 1;
        }
        await loadMonth();
    });

    phoneInput.addEventListener('input', () => {
        phoneInput.value = formatPhone(phoneInput.value);
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        clearErrors(root);
        showStatus('', true);

        const name = nameInput.value.trim();
        const phone = phoneInput.value.trim();
        const slot = slotInput.value;

        let valid = true;
        if (name.length < 2) {
            setError(root, 'name', 'Укажите имя.');
            valid = false;
        }
        const digits = phone.replace(/\D/g, '');
        if (digits.length !== 11 || !digits.startsWith('7')) {
            setError(root, 'phone', 'Введите телефон полностью.');
            valid = false;
        }
        if (!slot) {
            setError(root, 'slot', 'Выберите дату и время.');
            valid = false;
        }
        if (!valid) {
            return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'Отправляем…';

        try {
            const response = await fetch(storeUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken(),
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ name, phone, slot }),
            });

            const payload = await response.json().catch(() => ({}));

            if (response.status === 422) {
                const errors = payload.errors ?? {};
                Object.entries(errors).forEach(([field, messages]) => {
                    setError(root, field, messages[0]);
                });
                showStatus(payload.message || 'Проверьте поля формы.', false);
                return;
            }

            if (!response.ok) {
                showStatus(payload.message || 'Не удалось отправить заявку. Попробуйте ещё раз.', false);
                return;
            }

            form.hidden = true;
            timesEl.hidden = true;
            captionEl.hidden = true;
            successEl.hidden = false;
            successText.textContent = `${payload.message} Время: ${payload.booking?.slot ?? ''}.`;
        } catch {
            showStatus('Нет связи с сервером. Попробуйте позже.', false);
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Заказать звонок';
        }
    });

    loadMonth().catch(() => {
        captionEl.textContent = 'Не удалось загрузить календарь.';
    });
}

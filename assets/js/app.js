// Smart Library front-end behaviour (no dependencies).
(function () {
    'use strict';

    const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

    function debounce(fn, ms) {
        let timer;
        return (...args) => {
            clearTimeout(timer);
            timer = setTimeout(() => fn(...args), ms);
        };
    }

    // ---------- toasts ----------
    function toast(message, type = 'success') {
        let box = document.querySelector('.toasts');
        const el = document.createElement('div');
        el.className = 'toast toast-' + type;
        el.setAttribute('role', 'status');
        const span = document.createElement('span');
        span.textContent = message;
        const close = document.createElement('button');
        close.type = 'button';
        close.textContent = '×';
        close.setAttribute('aria-label', 'Dismiss');
        el.append(span, close);
        box.append(el);
        armToast(el);
    }

    function armToast(el) {
        el.querySelector('button').addEventListener('click', () => el.remove());
        // Errors stay until dismissed; everything else fades after 5 seconds.
        if (!el.classList.contains('toast-danger')) {
            setTimeout(() => el.remove(), 5000);
        }
    }
    $$('.toast').forEach(armToast);

    // ---------- form validation ----------
    function isbnValid(raw) {
        const s = raw.replace(/[\s-]/g, '').toUpperCase();
        if (/^\d{13}$/.test(s)) {
            return [...s].reduce((sum, d, i) => sum + Number(d) * (i % 2 ? 3 : 1), 0) % 10 === 0;
        }
        if (/^\d{9}[\dX]$/.test(s)) {
            return [...s].reduce((sum, d, i) => sum + (d === 'X' ? 10 : Number(d)) * (10 - i), 0) % 11 === 0;
        }
        return false;
    }

    function customMessage(input, form) {
        const value = input.value;
        if (input.required && input.type !== 'file' && value.trim() === '') return 'This field is required.';
        if (value === '') return '';
        if (input.matches('[data-isbn]') && !isbnValid(value)) return 'Not a valid ISBN-10 or ISBN-13.';
        if (input.matches('[data-password]') && (value.length < 8 || !/[A-Za-z]/.test(value) || !/\d/.test(value))) {
            return 'Use at least 8 characters with a letter and a number.';
        }
        if (input.dataset.match && value !== form.elements[input.dataset.match].value) return 'Passwords do not match.';
        if (input.type === 'file' && input.files[0] && input.dataset.maxBytes) {
            if (input.files[0].size > Number(input.dataset.maxBytes)) return 'File is larger than 2 MB.';
            if (!['image/jpeg', 'image/png', 'image/webp'].includes(input.files[0].type)) return 'Choose a JPG, PNG or WEBP image.';
        }
        return '';
    }

    function validateField(input, form) {
        input.setCustomValidity('');
        input.setCustomValidity(customMessage(input, form));
        const holder = input.closest('label') || input.parentElement;
        let note = holder.querySelector(':scope > .field-error');
        const message = input.validity.valid ? '' : input.validationMessage;
        input.classList.toggle('invalid', message !== '');
        if (message && !note) {
            note = document.createElement('span');
            note.className = 'field-error';
            holder.append(note);
        }
        if (note) note.textContent = message;
        return message === '';
    }

    $$('form[data-validate]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const fields = $$('input:not([type=hidden]), select, textarea', form).filter((f) => !f.disabled);
            const bad = fields.filter((f) => !validateField(f, form));
            // Pickers need a real selection, not just typed text.
            $$('.picker', form).forEach((p) => {
                if (!p.querySelector('input[type=hidden]').value) {
                    const input = p.querySelector('.picker-input');
                    p.querySelector('.picker-note').textContent = 'Choose an item from the list.';
                    input.classList.add('invalid');
                    bad.push(input);
                }
            });
            if (bad.length) {
                event.preventDefault();
                event.stopImmediatePropagation();
                bad[0].focus();
                toast('Please correct the highlighted fields.', 'danger');
            }
        });
        form.addEventListener('input', (event) => {
            if (event.target.classList.contains('invalid') && !event.target.classList.contains('picker-input')) {
                validateField(event.target, form);
            }
        });
    });

    // ---------- confirmations (delegated, so it also covers live-search results) ----------
    document.addEventListener('submit', (event) => {
        const message = event.target.dataset.confirm;
        if (!event.defaultPrevented && message && !window.confirm(message)) {
            event.preventDefault();
        }
    });

    // ---------- live search ----------
    $$('form[data-live-search]').forEach((form) => {
        const target = document.querySelector(form.dataset.liveSearch);
        let controller;
        const run = async () => {
            const params = new URLSearchParams(new FormData(form));
            const base = form.getAttribute('action') || window.location.pathname;
            history.replaceState(null, '', base + '?' + params);
            params.set('partial', '1');
            if (controller) controller.abort(); // drop the stale request
            controller = new AbortController();
            target.classList.add('loading');
            try {
                const response = await fetch(base + '?' + params, { signal: controller.signal });
                if (response.status === 401) return window.location.reload();
                if (!response.ok) throw new Error(response.statusText);
                // Server-rendered and escaped HTML from our own origin.
                target.innerHTML = await response.text();
                target.classList.remove('loading');
            } catch (error) {
                if (error.name !== 'AbortError') {
                    target.classList.remove('loading');
                    toast('Search failed. Please try again.', 'danger');
                }
            }
        };
        const delayed = debounce(run, 300);
        form.addEventListener('input', delayed);
        form.addEventListener('change', delayed);
    });

    // ---------- type-ahead pickers on the issue screen ----------
    $$('[data-picker]').forEach((picker) => {
        const input = picker.querySelector('.picker-input');
        const hidden = picker.querySelector('input[type=hidden]');
        const list = picker.querySelector('.picker-list');
        const note = picker.querySelector('.picker-note');
        let sequence = 0;

        const choose = (item) => {
            input.value = item.label;
            input.classList.remove('invalid');
            input.setCustomValidity('');
            $$('.field-error', picker).forEach((el) => { el.textContent = ''; });
            hidden.value = item.id;
            note.textContent = item.note;
            note.classList.toggle('text-danger', item.blocked);
            list.hidden = true;
        };

        const search = debounce(async () => {
            const mine = ++sequence;
            const response = await fetch(picker.dataset.picker + '&q=' + encodeURIComponent(input.value.trim()));
            if (response.status === 401) return window.location.reload();
            const items = await response.json();
            if (mine !== sequence) return;
            list.replaceChildren(...items.map((item) => {
                const li = document.createElement('li');
                const button = document.createElement('button');
                button.type = 'button';
                const title = document.createElement('strong');
                title.textContent = item.label;
                const detail = document.createElement('small');
                detail.textContent = item.note;
                if (item.blocked) detail.className = 'text-danger';
                button.append(title, detail);
                button.addEventListener('click', () => choose(item));
                li.append(button);
                return li;
            }));
            if (!items.length) {
                const li = document.createElement('li');
                li.className = 'empty';
                li.textContent = 'No matches';
                list.append(li);
            }
            list.hidden = false;
        }, 250);

        input.addEventListener('input', () => {
            hidden.value = '';
            note.textContent = '';
            search();
        });
        input.addEventListener('focus', () => { if (!hidden.value) search(); });
        picker.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') list.hidden = true;
            if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                const buttons = $$('button', list);
                const index = buttons.indexOf(document.activeElement) + (event.key === 'ArrowDown' ? 1 : -1);
                (buttons[index] || input).focus();
                event.preventDefault();
            }
        });
        document.addEventListener('click', (event) => {
            if (!picker.contains(event.target)) list.hidden = true;
        });
    });

    // ---------- live fine preview on the return screen ----------
    const preview = document.querySelector('[data-fine-preview]');
    const returnDate = document.querySelector('input[name=return_date]');
    if (preview && returnDate) {
        returnDate.addEventListener('change', () => {
            if (!returnDate.value) return;
            const days = Math.max(0, Math.round((Date.parse(returnDate.value) - Date.parse(preview.dataset.due)) / 86400000));
            const cap = Number(preview.dataset.cap);
            let fine = days * Number(preview.dataset.rate);
            if (cap > 0) fine = Math.min(fine, cap);
            preview.querySelector('[data-days]').textContent = days;
            preview.querySelector('[data-fine]').textContent = preview.dataset.currency + fine.toFixed(2);
        });
    }

    // ---------- cover preview ----------
    $$('input[type=file][data-preview]').forEach((input) => {
        input.addEventListener('change', () => {
            const img = document.querySelector(input.dataset.preview);
            const file = input.files[0];
            img.hidden = !(file && file.type.startsWith('image/'));
            if (!img.hidden) img.src = URL.createObjectURL(file);
        });
    });

    // ---------- page controls ----------
    document.addEventListener('click', (event) => {
        if (event.target.closest('[data-print]')) window.print();
        if (event.target.closest('[data-toggle-sidebar]')) {
            document.body.classList.toggle('sidebar-open');
        } else if (!event.target.closest('#sidebar')) {
            document.body.classList.remove('sidebar-open');
        }
        if (event.target.closest('[data-toggle-theme]')) {
            const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
            document.documentElement.dataset.theme = next;
            try { localStorage.setItem('slms-theme', next); } catch (e) { /* ignore */ }
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') document.body.classList.remove('sidebar-open');
        const search = document.querySelector('[data-search-input]');
        if (event.key === '/' && search && !/INPUT|TEXTAREA|SELECT/.test(document.activeElement.tagName)) {
            event.preventDefault();
            search.focus();
        }
    });
})();

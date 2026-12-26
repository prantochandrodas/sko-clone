var _document$querySelect;
/* ======== SKO Member Portal — pages.js ========= */
/* ==========================================================================
   SKO Member Portal — core.js
   Shared helpers and app-shell behaviour: drawer, profile menu, search
   palette, modal, toast, notification badge, table filters, progress/countdown
   ========================================================================== */
(() => {
    'use strict';

    /* ---------- Helpers ---------- */
    const $ = (selector, root = document) => root.querySelector(selector);
    const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
    const BN = '০১২৩৪৫৬৭৮৯';
    const bnDigits = value => String(value).replace(/\d/g, d => BN[d]);
    const enDigits = value => String(value).replace(/[০-৯]/g, d => BN.indexOf(d));
    const store = {
        get(key, fallback) {
            try {
                var _JSON$parse;
                return (_JSON$parse = JSON.parse(localStorage.getItem(key))) !== null && _JSON$parse !== void 0 ? _JSON$parse : fallback;
            } catch {
                return fallback;
            }
        },
        set(key, value) {
            try {
                localStorage.setItem(key, JSON.stringify(value));
            } catch { /* storage unavailable */ }
        },
        remove(key) {
            try {
                localStorage.removeItem(key);
            } catch { /* storage unavailable */ }
        }
    };
    const SKO = window.SKO = {
        $,
        $$,
        bnDigits,
        enDigits,
        store,
        NOTIF_TOTAL: 7
    };
    SKO.bnNumber = value => new Intl.NumberFormat('bn-BD').format(value);

    /* ---------- Toast ---------- */
    SKO.toast = (message, type = 'success') => {
        const wrap = $('#toasts');
        if (!wrap || !message) return;
        const toast = document.createElement('div');
        toast.className = `toast${type === 'error' ? ' toast--error' : ''}`;
        toast.setAttribute('role', 'status');
        const icon = document.createElement('i');
        icon.className = `fa-solid ${type === 'error' ? 'fa-circle-exclamation' : 'fa-circle-check'}`;
        const text = document.createElement('span');
        text.textContent = message;
        toast.append(icon, text);
        wrap.append(toast);
        setTimeout(() => {
            toast.classList.add('is-leaving');
            setTimeout(() => toast.remove(), 300);
        }, 3400);
    };

    /* ---------- Modal (native <dialog>) ---------- */
    const dialog = $('#modal');
    SKO.modal = ({
        title,
        body,
        confirmLabel = 'নিশ্চিত করুন',
        cancelLabel = 'বাতিল',
        onConfirm,
        danger = false,
        hideCancel = false
    }) => {
        if (!dialog) return;
        $('#modalTitle').textContent = title || '';
        const content = $('#modalBody');
        content.replaceChildren();
        if (body instanceof Node) content.append(body);
        else content.textContent = body || '';
        const ok = $('#modalConfirm');
        ok.textContent = confirmLabel;
        ok.className = `btn ${danger ? 'btn--danger' : 'btn--primary'}`;
        const cancel = $('#modalCancel');
        cancel.textContent = cancelLabel;
        cancel.hidden = hideCancel;
        dialog._onConfirm = onConfirm;
        dialog.showModal();
    };
    if (dialog) {
        $('#modalConfirm').addEventListener('click', () => {
            const action = dialog._onConfirm;
            dialog.close();
            if (typeof action === 'function') action();
        });
        $$('[data-modal-close]', dialog).forEach(btn => btn.addEventListener('click', () => dialog.close()));
        dialog.addEventListener('click', event => {
            if (event.target === dialog) dialog.close();
        });
    }

    /** Builds a definition list node from [label, value] pairs. */
    SKO.infoList = pairs => {
        const dl = document.createElement('dl');
        dl.className = 'info-grid info-grid--single';
        pairs.forEach(([label, value]) => {
            const row = document.createElement('div');
            row.className = 'info';
            const dt = document.createElement('dt');
            dt.textContent = label;
            const dd = document.createElement('dd');
            dd.textContent = value || '—';
            row.append(dt, dd);
            dl.append(row);
        });
        return dl;
    };

    /* Declarative actions: data-toast (instant), data-confirm (asks first) */
    document.addEventListener('click', event => {
        const trigger = event.target.closest('[data-confirm], [data-toast], [data-logout], [data-row-detail]');
        if (!trigger) return;
        if (trigger.matches('[data-row-detail]')) {
            const row = trigger.closest('tr');
            const pairs = $$('td[data-label]', row).filter(cell => cell.dataset.label).map(cell => [cell.dataset.label, cell.textContent.trim()]);
            SKO.modal({
                title: trigger.dataset.title || 'বিস্তারিত',
                body: SKO.infoList(pairs),
                confirmLabel: 'ঠিক আছে',
                hideCancel: true
            });
            return;
        }
        if (trigger.matches('[data-logout]')) {
            closeProfileMenu();
            SKO.modal({
                title: 'লগআউট',
                body: 'আপনি কি আপনার সদস্য পোর্টাল থেকে লগআউট করতে চান?',
                confirmLabel: 'লগআউট',
                danger: true,
                onConfirm: () => SKO.toast('এটি একটি UI ডেমো — লগইন সিস্টেম সংযুক্ত নয়।')
            });
            return;
        }
        if (trigger.matches('[data-confirm]')) {
            SKO.modal({
                title: trigger.dataset.confirmTitle || 'নিশ্চিতকরণ',
                body: trigger.dataset.confirm,
                confirmLabel: trigger.dataset.confirmLabel || 'নিশ্চিত করুন',
                danger: 'danger' in trigger.dataset,
                onConfirm: () => SKO.toast(trigger.dataset.toast)
            });
            return;
        }
        if (trigger.dataset.toast) SKO.toast(trigger.dataset.toast);
    });

    /* ---------- Drawer navigation ---------- */
    const sidebar = $('#sidebar');
    const scrim = $('#scrim');
    const desktop = window.matchMedia('(min-width: 1024px)');
    const syncInert = () => {
        if (sidebar) sidebar.inert = !desktop.matches && !sidebar.classList.contains('is-open');
    };
    let menuOpener = null;
    const openMenu = event => {
        if (!sidebar) return;
        menuOpener = (event && event.currentTarget) || null;
        if (menuOpener) menuOpener.setAttribute('aria-expanded', 'true');
        sidebar.classList.add('is-open');
        scrim.hidden = false;
        requestAnimationFrame(() => scrim.classList.add('is-visible'));
        document.documentElement.classList.add('is-locked');
        syncInert();
        const firstLink = $('.nav__link', sidebar);
        if (firstLink) firstLink.focus({ preventScroll: true });
    };
    const closeMenu = () => {
        if (!sidebar || !sidebar.classList.contains('is-open')) return;
        sidebar.classList.remove('is-open');
        scrim.classList.remove('is-visible');
        setTimeout(() => {
            if (!sidebar.classList.contains('is-open')) scrim.hidden = true;
        }, 250);
        document.documentElement.classList.remove('is-locked');
        syncInert();
        if (menuOpener) {
            menuOpener.setAttribute('aria-expanded', 'false');
            menuOpener.focus({ preventScroll: true });
            menuOpener = null;
        }
    };

    /* Swipe left on the drawer to close it */
    if (sidebar) {
        let startX = 0;
        let startY = 0;
        sidebar.addEventListener('touchstart', event => {
            startX = event.changedTouches[0].clientX;
            startY = event.changedTouches[0].clientY;
        }, { passive: true });
        sidebar.addEventListener('touchend', event => {
            const moveX = event.changedTouches[0].clientX - startX;
            const moveY = event.changedTouches[0].clientY - startY;
            if (moveX < -60 && Math.abs(moveX) > Math.abs(moveY)) closeMenu();
        }, { passive: true });
    }
    $$('[data-open-menu]').forEach(btn => btn.addEventListener('click', openMenu));
    $$('[data-close-menu]').forEach(btn => btn.addEventListener('click', closeMenu));
    scrim === null || scrim === void 0 || scrim.addEventListener('click', closeMenu);
    desktop.addEventListener('change', () => {
        closeMenu();
        syncInert();
    });
    syncInert();

    /* ---------- Profile dropdown ---------- */
    const profileBtn = $('#profileBtn');
    const profileMenu = $('#profileMenu');

    function closeProfileMenu() {
        if (!profileMenu) return;
        profileMenu.hidden = true;
        profileBtn.setAttribute('aria-expanded', 'false');
    }
    profileBtn === null || profileBtn === void 0 || profileBtn.addEventListener('click', () => {
        const willOpen = profileMenu.hidden;
        profileMenu.hidden = !willOpen;
        profileBtn.setAttribute('aria-expanded', String(willOpen));
    });
    document.addEventListener('click', event => {
        if (profileMenu && !profileMenu.hidden && !event.target.closest('.profile')) closeProfileMenu();
    });

    /* ---------- Search palette ---------- */
    const palette = $('#palette');
    if (palette) {
        const input = $('#paletteInput');
        const list = $('#paletteList');
        const pages = $$('.nav__link[href]', sidebar).map(link => ({
            label: $('span', link).textContent.trim(),
            href: link.getAttribute('href'),
            icon: $('i', link).className
        }));
        let focusIndex = 0;
        const render = () => {
            const query = input.value.trim().toLocaleLowerCase();
            const results = pages.filter(page => page.label.toLocaleLowerCase().includes(query));
            list.replaceChildren();
            if (!results.length) {
                const empty = document.createElement('p');
                empty.className = 'palette__empty';
                empty.textContent = 'কোনো মিল পাওয়া যায়নি';
                list.append(empty);
                return;
            }
            focusIndex = Math.min(focusIndex, results.length - 1);
            results.forEach((page, index) => {
                const link = document.createElement('a');
                link.className = `palette__item${index === focusIndex ? ' is-focus' : ''}`;
                link.href = page.href;
                const icon = document.createElement('i');
                icon.className = page.icon;
                const label = document.createElement('span');
                label.textContent = page.label;
                link.append(icon, label);
                list.append(link);
            });
        };
        const open = () => {
            closeMenu();
            input.value = '';
            focusIndex = 0;
            render();
            palette.showModal();
            input.focus();
        };
        $$('[data-open-search]').forEach(btn => btn.addEventListener('click', open));
        input.addEventListener('input', () => {
            focusIndex = 0;
            render();
        });
        input.addEventListener('keydown', event => {
            const items = $$('.palette__item', list);
            if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                event.preventDefault();
                if (!items.length) return;
                focusIndex = (focusIndex + (event.key === 'ArrowDown' ? 1 : -1) + items.length) % items.length;
                items.forEach((item, index) => item.classList.toggle('is-focus', index === focusIndex));
                items[focusIndex].scrollIntoView({
                    block: 'nearest'
                });
            } else if (event.key === 'Enter' && items[focusIndex]) {
                window.location.href = items[focusIndex].href;
            }
        });
        palette.addEventListener('click', event => {
            if (event.target === palette) palette.close();
        });
        document.addEventListener('keydown', event => {
            if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
                event.preventDefault();
                palette.open ? palette.close() : open();
            }
        });
    }
    document.addEventListener('keydown', event => {
        if (event.key !== 'Escape') return;
        closeMenu();
        closeProfileMenu();
    });

    /* ---------- Broken image fallback ---------- */
    document.addEventListener('error', event => {
        const img = event.target;
        if (img.tagName !== 'IMG' || img.dataset.fallbackApplied) return;
        img.dataset.fallbackApplied = 'true';
        img.src = 'assets/images/logo.png';
    }, true);

    /* ---------- Notification badge (shared across pages) ---------- */
    SKO.refreshUnread = () => {
        const read = store.get('sko.notif.read', []);
        const unread = Math.max(SKO.NOTIF_TOTAL - read.length, 0);
        $$('[data-unread-stat]').forEach(el => {
            el.textContent = `${bnDigits(unread)}টি`;
        });
        $$('.badge-dot[data-unread]').forEach(el => {
            el.textContent = bnDigits(unread);
            el.hidden = unread === 0;
        });
    };
    SKO.refreshUnread();

    /* ---------- Countdown, progress and rings ---------- */
    const DAY = 86400000;
    $$('[data-countdown]').forEach(el => {
        const days = Math.max(Math.ceil((new Date(el.dataset.countdown) - Date.now()) / DAY), 0);
        el.textContent = bnDigits(days) + (el.dataset.suffix || '');
    });
    requestAnimationFrame(() => {
        $$('[data-value], [data-term-start]').forEach(el => {
            let value = Number(el.dataset.value || 0);
            if (el.dataset.termStart) {
                const start = new Date(el.dataset.termStart);
                const end = new Date(el.dataset.termEnd);
                value = Math.min(Math.max(Math.round((Date.now() - start) / (end - start) * 100), 0), 100);
            }
            el.style.setProperty('--value', value);
            el.setAttribute('aria-valuenow', value);
        });
    });

    /* ---------- Table filter chips + search ---------- */
    $$('[data-table]').forEach(table => {
        const body = $('tbody', table);
        const rows = $$('tr[data-status]', body);
        const empty = $('.empty-row', body);
        const chips = $$(`[data-filter-for="${table.id}"] [data-filter]`);
        const search = $(`[data-search-for="${table.id}"]`);
        let status = 'all';
        const apply = () => {
            const query = ((search === null || search === void 0 ? void 0 : search.value) || '').trim().toLocaleLowerCase();
            let visible = 0;
            rows.forEach(row => {
                const show = (status === 'all' || row.dataset.status === status) && row.textContent.toLocaleLowerCase().includes(query);
                row.hidden = !show;
                if (show) visible += 1;
            });
            if (empty) empty.hidden = visible > 0;
        };
        chips.forEach(chip => chip.addEventListener('click', () => {
            status = chip.dataset.filter;
            chips.forEach(c => c.classList.toggle('is-active', c === chip));
            apply();
        }));
        search === null || search === void 0 || search.addEventListener('input', apply);
    });
})();
(_$4 => {
    'use strict';

    const {
        $,
        $$,
        bnDigits,
        store,
        toast,
        modal,
        validate,
        refreshUnread
    } = window.SKO;
    const randomId = (prefix, digits = 4) => `${prefix}-${String(Math.floor(Math.random() * 10 ** digits)).padStart(digits, '0')}`;

    /* ---------- Membership application wizard ---------- */
    const wizard = $('[data-wizard]');
    if (wizard) {
        const form = $('form', wizard);
        const steps = $$('.wizard__step', form);
        const dots = $$('.stepper li');
        const prev = $('[data-wizard-prev]');
        const next = $('[data-wizard-next]');
        const submit = $('[data-wizard-submit]');
        const counter = $('[data-wizard-counter]');
        const DRAFT = 'sko.application.draft';
        let current = 0;
        const fields = () => $$('.input, .select, .textarea', form).filter(el => el.type !== 'file' && el.name);
        const labelOf = el => {
            var _$2;
            return ((_$2 = $('label', el.closest('.field'))) === null || _$2 === void 0 ? void 0 : _$2.textContent.replace('*', '').trim()) || el.name;
        };
        const valueOf = el => {
            var _el$selectedOptions$;
            return (el.tagName === 'SELECT' ? (_el$selectedOptions$ = el.selectedOptions[0]) === null || _el$selectedOptions$ === void 0 ? void 0 : _el$selectedOptions$.text : el.value).trim();
        };

        function buildReview() {
            const box = $('[data-review]');
            box.replaceChildren();
            steps.slice(0, -1).forEach(step => {
                const title = document.createElement('h3');
                title.className = 'form-section__title';
                title.textContent = $('[data-step-title]', step).textContent;
                const pairs = $$('.field', step).map(field => {
                    var _el$files$;
                    const el = $('.input, .select, .textarea', field);
                    if (!el) return null;
                    const value = el.type === 'file' ? (_el$files$ = el.files[0]) === null || _el$files$ === void 0 ? void 0 : _el$files$.name : valueOf(el);
                    return [labelOf(el), value || '—'];
                }).filter(Boolean);
                const list = window.SKO.infoList(pairs);
                list.classList.remove('info-grid--single');
                box.append(title, list);
            });
        }

        function show(index, scroll = true) {
            current = index;
            steps.forEach((step, i) => {
                step.hidden = i !== index;
            });
            dots.forEach((dot, i) => {
                dot.classList.toggle('is-done', i < index);
                dot.classList.toggle('is-current', i === index);
                dot.setAttribute('aria-current', i === index ? 'step' : 'false');
                $('.stepper__dot', dot).innerHTML = i < index ? '<i class="fa-solid fa-check"></i>' : bnDigits(i + 1);
            });
            prev.hidden = index === 0;
            next.hidden = index === steps.length - 1;
            submit.hidden = index !== steps.length - 1;
            counter.textContent = `ধাপ ${bnDigits(index + 1)} / ${bnDigits(steps.length)}`;
            if (index === steps.length - 1) buildReview();
            if (scroll) wizard.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
        next.addEventListener('click', () => {
            if (validate(steps[current])) show(current + 1);
        });
        prev.addEventListener('click', () => show(current - 1));
        $('[data-save-draft]').addEventListener('click', () => {
            store.set(DRAFT, Object.fromEntries(fields().map(el => [el.name, el.value])));
            toast('খসড়া সংরক্ষণ করা হয়েছে');
        });
        const draft = store.get(DRAFT, null);
        if (draft) fields().forEach(el => {
            if (draft[el.name] !== undefined) el.value = draft[el.name];
        });
        form.addEventListener('sko:valid', event => {
            event.preventDefault();
            store.remove(DRAFT);
            $('[data-app-id]').textContent = randomId('SKO-APP');
            form.hidden = true;
            $('.stepper').hidden = true;
            $('[data-wizard-success]').hidden = false;
            wizard.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        });
        show(0, false);
    }

    /* ---------- Payment ---------- */
    const payForm = $('#paymentForm');
    if (payForm) {
        const input = $('#paymentInfo');
        const label = $('[for="paymentInfo"] span');
        const hint = $('#paymentHint');
        const methods = {
            bkash: {
                name: 'bKash',
                label: 'bKash নম্বর',
                placeholder: '01XXXXXXXXX',
                validate: 'bdmobile',
                mode: 'tel',
                hint: 'যে নম্বর থেকে পেমেন্ট করবেন সেটি দিন।'
            },
            nagad: {
                name: 'Nagad',
                label: 'Nagad নম্বর',
                placeholder: '01XXXXXXXXX',
                validate: 'bdmobile',
                mode: 'tel',
                hint: 'যে নম্বর থেকে পেমেন্ট করবেন সেটি দিন।'
            },
            card: {
                name: 'কার্ড',
                label: 'কার্ড নম্বর',
                placeholder: '0000 0000 0000 0000',
                validate: 'card',
                mode: 'numeric',
                hint: 'ডেবিট বা ক্রেডিট কার্ডের ১৬ সংখ্যার নম্বর।'
            }
        };
        const selected = () => methods[$('input[name="pay"]:checked', payForm).value];
        const apply = () => {
            var _$3;
            const m = selected();
            label.textContent = m.label;
            input.placeholder = m.placeholder;
            input.dataset.validate = m.validate;
            input.dataset.format = m.validate === 'card' ? 'card' : '';
            input.inputMode = m.mode;
            hint.textContent = m.hint;
            input.value = '';
            input.classList.remove('is-invalid');
            (_$3 = $('.field__error', input.closest('.field'))) === null || _$3 === void 0 || _$3.remove();
        };
        $$('input[name="pay"]', payForm).forEach(radio => radio.addEventListener('change', apply));
        apply();
        payForm.addEventListener('sko:valid', event => {
            event.preventDefault();
            const total = $('[data-total]').textContent;
            modal({
                title: 'পেমেন্ট নিশ্চিতকরণ',
                body: `${selected().name} ব্যবহার করে ${total} পরিশোধ করতে যাচ্ছেন। এটি একটি ডেমো — কোনো প্রকৃত লেনদেন হবে না।`,
                confirmLabel: 'পেমেন্ট নিশ্চিত করুন',
                onConfirm: () => {
                    $('[data-txn]').textContent = randomId('TXN', 8);
                    $('[data-pay-panel]').hidden = true;
                    $('[data-pay-success]').hidden = false;
                    $('[data-pay-success]').scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }
            });
        });
    }

    /* ---------- Notifications ---------- */
    const notices = $$('.notice[data-id]');
    if (notices.length) {
        const PREFS = 'sko.notif.prefs';
        const READ = 'sko.notif.read';
        let filter = 'all';
        const read = new Set(store.get(READ, []));
        const render = () => {
            let visible = 0;
            notices.forEach(item => {
                const isRead = read.has(item.dataset.id);
                item.classList.toggle('is-unread', !isRead);
                $('[data-new-pill]', item).hidden = isRead;
                item.hidden = filter === 'unread' && isRead;
                if (!item.hidden) visible += 1;
            });
            $('[data-empty]').hidden = visible > 0;
            store.set(READ, [...read]);
            refreshUnread();
        };
        notices.forEach(item => item.addEventListener('click', () => {
            read.add(item.dataset.id);
            render();
        }));
        $('[data-mark-all]').addEventListener('click', () => {
            notices.forEach(item => read.add(item.dataset.id));
            render();
            toast('সব নোটিফিকেশন পঠিত হিসেবে চিহ্নিত করা হয়েছে');
        });
        $$('[data-notice-filter]').forEach(chip => chip.addEventListener('click', () => {
            filter = chip.dataset.noticeFilter;
            $$('[data-notice-filter]').forEach(c => c.classList.toggle('is-active', c === chip));
            render();
        }));
        render();
        const prefs = store.get(PREFS, {});
        const switches = $$('input[data-pref]');
        switches.forEach(box => {
            if (box.dataset.pref in prefs) box.checked = prefs[box.dataset.pref];
        });
        $('[data-save-prefs]').addEventListener('click', () => {
            store.set(PREFS, Object.fromEntries(switches.map(box => [box.dataset.pref, box.checked])));
            toast('নোটিফিকেশন সেটিংস সংরক্ষণ করা হয়েছে');
        });
    }

    /* ---------- Services ---------- */
    $$('[data-service]').forEach(btn => btn.addEventListener('click', () => {
        modal({
            title: `${btn.dataset.service} — আবেদন`,
            body: 'এই সেবার জন্য আবেদন জমা দিতে চান? জমা দেওয়ার পর "আমার সেবা অনুরোধ" থেকে অগ্রগতি দেখতে পারবেন।',
            confirmLabel: 'আবেদন জমা দিন',
            onConfirm: () => {
                const n = store.get('sko.service.counter', 1026);
                store.set('sko.service.counter', n + 1);
                toast(`আবেদন জমা হয়েছে · অনুরোধ নম্বর: SKO-SRV-${n}`);
            }
        });
    }));

    /* ---------- Security ---------- */
    const passwordForm = $('#passwordForm');
    passwordForm === null || passwordForm === void 0 || passwordForm.addEventListener('sko:valid', event => {
        event.preventDefault();
        passwordForm.reset();
        $$('.strength', passwordForm).forEach(m => {
            m.dataset.level = 0;
        });
        toast('পাসওয়ার্ড সফলভাবে আপডেট হয়েছে (ডেমো)');
    });
    (_$4 = $('#twoFactor')) === null || _$4 === void 0 || _$4.addEventListener('change', event => {
        toast(event.target.checked ? 'দুই ধাপ যাচাইকরণ চালু হয়েছে' : 'দুই ধাপ যাচাইকরণ বন্ধ করা হয়েছে');
    });

    /* ---------- Digital ID card ---------- */
    const card = $('#idCard');
    if (card) {
        const flip = $('[data-flip]');
        flip.addEventListener('click', () => {
            const flipped = card.classList.toggle('is-flipped');
            flip.setAttribute('aria-pressed', String(flipped));
            $('span', flip).textContent = flipped ? 'সামনের দিক দেখুন' : 'পেছনের দিক দেখুন';
        });
        $$('[data-print]').forEach(btn => btn.addEventListener('click', () => {
            card.classList.remove('is-flipped');
            window.print();
        }));
    }
})();

/* SKO Membership Application — four-step front-end workflow */
(() => {
    'use strict';

    const {
        $,
        $$
    } = window.SKO;
    const form = $('#membershipApplyForm');
    if (!form) return;
    const steps = $$('[data-apply-step]', form);
    const stepItems = $$('#applyStepper li');
    const prev = $('#applyPrev');
    const next = $('#applyNext');
    const submit = $('#applySubmit');
    const progress = $('#applyProgressBar');
    const DRAFT_KEY = 'sko.membership.application.draft.v2';
    let current = 0;
    const bn = window.SKO.bnDigits;
    const toast = window.SKO.toast;
    const selected = name => $(`input[name="${name}"]:checked`, form);
    const fee = () => {
        var _selected;
        return Number(((_selected = selected('feePlan')) === null || _selected === void 0 ? void 0 : _selected.dataset.fee) || 0);
    };
    const money = amount => bn(`৳ ${Number(amount).toLocaleString('en-US')}`);

    function refreshChoices() {
        var _selected2;
        $$('input[name="organization"]', form).forEach(input => {
            var _input$closest;
            return (_input$closest = input.closest('.org-choice')) === null || _input$closest === void 0 ? void 0 : _input$closest.classList.toggle('is-selected', input.checked);
        });
        $$('input[name="memberType"],input[name="feePlan"]', form).forEach(input => {
            var _input$closest2;
            return (_input$closest2 = input.closest('.apply-radio-row')) === null || _input$closest2 === void 0 ? void 0 : _input$closest2.classList.toggle('is-selected', input.checked);
        });
        $('[data-summary-org]').textContent = ((_selected2 = selected('organization')) === null || _selected2 === void 0 ? void 0 : _selected2.value) || '—';
        const plan = selected('feePlan');
        $('[data-summary-fee]').textContent = `${money(fee())} (${(plan === null || plan === void 0 ? void 0 : plan.dataset.label) || ''})`;
    }
    const LIFE_TYPE = 'জীবন সদস্য';
    const REGULAR_TYPE = 'সাধারণ সদস্য';
    const pick = selector => {
        const el = $(selector, form);
        if (el) el.checked = true;
    };

    // Keep "Life member" and "Life membership fee" in sync
    function syncChoices(event) {
        const t = event.target;
        let auto = false;
        if (t.name === 'memberType') {
            var _selected3;
            if (t.value === LIFE_TYPE) {
                pick('input[name="feePlan"][data-fee="10000"]');
                auto = true;
            } else if (((_selected3 = selected('feePlan')) === null || _selected3 === void 0 ? void 0 : _selected3.dataset.fee) === '10000') {
                pick('input[name="feePlan"][data-fee="500"]');
                auto = true;
            }
        }
        if (t.name === 'feePlan') {
            var _selected4;
            if (t.dataset.fee === '10000') {
                pick(`input[name="memberType"][value="${LIFE_TYPE}"]`);
                auto = true;
            } else if (((_selected4 = selected('memberType')) === null || _selected4 === void 0 ? void 0 : _selected4.value) === LIFE_TYPE) {
                pick(`input[name="memberType"][value="${REGULAR_TYPE}"]`);
                auto = true;
            }
        }
        refreshChoices();
        if (auto) toast('সদস্যপদের ধরন ও ফি পরিকল্পনা মিলিয়ে নেওয়া হয়েছে।');
    }
    $$('input[name="organization"],input[name="memberType"],input[name="feePlan"]', form).forEach(input => input.addEventListener('change', syncChoices));

    function clearErrors(scope) {
        $$('.is-invalid', scope).forEach(el => {
            el.classList.remove('is-invalid');
            el.removeAttribute('aria-invalid');
        });
        $$('.apply-field-error', scope).forEach(el => el.remove());
    }

    function errorFor(control, message) {
        control.classList.add('is-invalid');
        control.setAttribute('aria-invalid', 'true');
        const field = control.closest('.field') || control.closest('.apply-upload') || control.parentElement;
        if (!field || $('.apply-field-error', field)) return;
        const note = document.createElement('small');
        note.className = 'apply-field-error';
        note.style.cssText = 'display:block;color:#c62836;font-size:11px;margin-top:4px;text-align:left';
        note.textContent = message;
        field.append(note);
    }

    function validateStep(index) {
        const step = steps[index];
        clearErrors(step);
        let first = null;
        const invalid = (control, message) => {
            errorFor(control, message);
            if (!first) first = control;
        };
        if (index === 0) {
            ['organization', 'memberType', 'feePlan'].forEach(name => {
                if (!selected(name)) invalid($(`input[name="${name}"]`, form), 'একটি অপশন নির্বাচন করুন।');
            });
        }
        if (index === 1) {
            $$('[required]', step).forEach(control => {
                const value = control.value.trim();
                if (!value) invalid(control, 'এই তথ্যটি আবশ্যক।');
                else if (control.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value)) invalid(control, 'সঠিক ইমেইল ঠিকানা দিন।');
                else if (control.name === 'mobile' && !/^(?:\+?88)?01[3-9]\d{8}$/.test(value.replace(/[\s-]/g, ''))) invalid(control, 'সঠিক বাংলাদেশি মোবাইল নম্বর দিন।');
                else if (control.name === 'nid' && !/^(\d{10}|\d{13}|\d{17})$/.test(value.replace(/[\s-]/g, ''))) invalid(control, 'NID ১০, ১৩ অথবা ১৭ সংখ্যার হতে হবে।');
            });
        }
        if (index === 2) {
            $$('input[type="file"][required]', step).forEach(control => {
                var _control$files;
                const file = (_control$files = control.files) === null || _control$files === void 0 ? void 0 : _control$files[0];
                if (!file) invalid(control, 'এই ডকুমেন্টটি আপলোড করুন।');
                else if (file.size > 2 * 1024 * 1024) invalid(control, 'ফাইলের সাইজ সর্বোচ্চ ২ MB হতে হবে।');
                else if (!['image/jpeg', 'image/png', 'application/pdf'].includes(file.type)) invalid(control, 'শুধুমাত্র JPG, PNG অথবা PDF ফাইল দিন।');
            });
            $$('input[type="file"]:not([required])', step).forEach(control => {
                var _control$files2;
                const file = (_control$files2 = control.files) === null || _control$files2 === void 0 ? void 0 : _control$files2[0];
                if (file && file.size > 2 * 1024 * 1024) invalid(control, 'ফাইলের সাইজ সর্বোচ্চ ২ MB হতে হবে।');
            });
        }
        if (index === 3) {
            const declaration = $('#ap_declare');
            if (!declaration.checked) invalid(declaration, 'আবেদন জমা দিতে ঘোষণায় সম্মতি দিন।');
        }
        if (first) {
            first.focus({
                preventScroll: true
            });
            first.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
            toast('অনুগ্রহ করে প্রয়োজনীয় তথ্য সঠিকভাবে পূরণ করুন।', 'error');
            return false;
        }
        return true;
    }

    function readField(name) {
        var _selected5, _control$files3, _control$selectedOpti;
        const control = $(`[name="${name}"]`, form);
        if (!control) return '—';
        if (control.type === 'radio') return ((_selected5 = selected(name)) === null || _selected5 === void 0 ? void 0 : _selected5.value) || '—';
        if (control.type === 'file') return ((_control$files3 = control.files) === null || _control$files3 === void 0 || (_control$files3 = _control$files3[0]) === null || _control$files3 === void 0 ? void 0 : _control$files3.name) || 'ফাইল নির্বাচন করা হয়নি';
        if (control.tagName === 'SELECT') return ((_control$selectedOpti = control.selectedOptions[0]) === null || _control$selectedOpti === void 0 ? void 0 : _control$selectedOpti.text) || '—';
        return control.value.trim() || '—';
    }
    const reviewGroups = [{
        title: 'সদস্যপদ নির্বাচন',
        fields: [
            ['সহযোগী সংগঠন', 'organization'],
            ['সদস্যপদের ধরন', 'memberType'],
            ['ফি পরিকল্পনা', 'feePlan']
        ]
    }, {
        title: 'ব্যক্তিগত তথ্য',
        fields: [
            ['পূর্ণ নাম', 'fullName'],
            ['ইংরেজি নাম', 'englishName'],
            ['পিতার নাম', 'fatherName'],
            ['মাতার নাম', 'motherName'],
            ['জন্ম তারিখ', 'dob'],
            ['লিঙ্গ', 'gender'],
            ['মোবাইল', 'mobile'],
            ['ইমেইল', 'email'],
            ['জাতীয় পরিচয়পত্র', 'nid'],
            ['বৈবাহিক অবস্থা', 'marital']
        ]
    }, {
        title: 'পেশাগত ও ঠিকানার তথ্য',
        fields: [
            ['প্রতিষ্ঠান', 'institute'],
            ['পদবি', 'designation'],
            ['পেশার ধরন', 'category'],
            ['যোগদানের তারিখ', 'joiningDate'],
            ['জেলা', 'district'],
            ['উপজেলা / থানা', 'upazila'],
            ['বর্তমান ঠিকানা', 'address']
        ]
    }, {
        title: 'সংযুক্ত ডকুমেন্ট',
        fields: [
            ['পাসপোর্ট সাইজ ছবি', 'photo'],
            ['NID কপি', 'nidFile'],
            ['নিয়োগপত্র / পরিচয়পত্র', 'proof'],
            ['স্বাক্ষর', 'signature']
        ]
    }];

    function buildReview() {
        const box = $('#applyReview');
        box.replaceChildren();
        reviewGroups.forEach(group => {
            const section = document.createElement('section');
            section.className = 'apply-review-group';
            const heading = document.createElement('h3');
            heading.textContent = group.title;
            const grid = document.createElement('div');
            grid.className = 'apply-review-grid';
            group.fields.forEach(([label, name]) => {
                const item = document.createElement('div');
                item.className = 'apply-review-item';
                const small = document.createElement('small');
                small.textContent = label;
                const value = document.createElement('b');
                value.textContent = readField(name);
                item.append(small, value);
                grid.append(item);
            });
            section.append(heading, grid);
            box.append(section);
        });
        const feeBox = document.createElement('div');
        feeBox.className = 'apply-review-group';
        feeBox.innerHTML = `<h3>নির্বাচিত সদস্যপদ ফি</h3><strong style="color:#08772b;font-size:20px">${money(fee())}</strong><small style="margin-left:8px;color:#66758c">পরিশোধের পরবর্তী ধাপ আবেদন যাচাই শেষে জানানো হবে।</small>`;
        box.append(feeBox);
    }
    const stepLabel = $('#applyStepLabel');

    function showStep(index, scroll = true) {
        current = Math.max(0, Math.min(index, steps.length - 1));
        steps.forEach((step, i) => {
            step.hidden = i !== current;
        });
        stepItems.forEach((item, i) => {
            item.classList.toggle('is-current', i === current);
            item.classList.toggle('is-done', i < current);
            if (i === current) item.setAttribute('aria-current', 'step');
            else item.removeAttribute('aria-current');
            if (i < current) {
                item.setAttribute('role', 'button');
                item.tabIndex = 0;
                item.title = 'এই ধাপে ফিরে যান';
            } else {
                item.removeAttribute('role');
                item.removeAttribute('tabindex');
                item.removeAttribute('title');
            }
            const num = $('.apply-stepper__num', item);
            num.textContent = i < current ? '✓' : String(i + 1);
        });
        progress.style.width = `${(current + 1) / steps.length * 100}%`;
        if (stepLabel) stepLabel.innerHTML = `<b>ধাপ ${bn(current + 1)} / ${bn(steps.length)}</b> · ${$('b', stepItems[current]).textContent}`;
        prev.hidden = current === 0;
        next.hidden = current === steps.length - 1;
        submit.hidden = current !== steps.length - 1;
        if (current === steps.length - 1) buildReview();
        if (scroll) {
            $('.apply-stepper-wrap').scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
            const heading = $('h2', steps[current]);
            if (heading) {
                heading.tabIndex = -1;
                heading.focus({
                    preventScroll: true
                });
            }
        }
    }
    next.addEventListener('click', () => {
        if (!validateStep(current)) return;
        showStep(current + 1);
    });
    prev.addEventListener('click', () => showStep(current - 1));

    // Completed steps in the stepper are clickable
    stepItems.forEach((item, i) => {
        item.addEventListener('click', () => {
            if (i < current) showStep(i);
        });
        item.addEventListener('keydown', event => {
            if ((event.key === 'Enter' || event.key === ' ') && i < current) {
                event.preventDefault();
                showStep(i);
            }
        });
    });

    // Drafts preserve text and selected options only; uploaded documents are never stored in browser storage.
    $('#applySaveDraft').addEventListener('click', () => {
        const data = {};
        $$('input:not([type="file"]):not([type="checkbox"]),select,textarea', form).forEach(control => {
            if (control.type === 'radio') {
                if (control.checked) data[control.name] = control.value;
            } else if (control.name) data[control.name] = control.value;
        });
        try {
            localStorage.setItem(DRAFT_KEY, JSON.stringify({
                data,
                savedAt: new Date().toISOString(),
                step: current
            }));
            toast('আপনার খসড়া এই ডিভাইসে সংরক্ষণ করা হয়েছে।');
        } catch {
            toast('খসড়া সংরক্ষণ করা যায়নি। ব্রাউজার স্টোরেজ পরীক্ষা করুন।', 'error');
        }
    });
    try {
        const draft = JSON.parse(localStorage.getItem(DRAFT_KEY) || 'null');
        if (draft !== null && draft !== void 0 && draft.data) {
            Object.entries(draft.data).forEach(([name, value]) => {
                const controls = $$(`[name="${CSS.escape(name)}"]`, form);
                controls.forEach(control => {
                    if (control.type === 'radio') control.checked = control.value === value;
                    else control.value = value;
                });
            });
            refreshChoices();
            toast('আপনার সংরক্ষিত খসড়া ফিরিয়ে আনা হয়েছে।');
            if (Number.isInteger(draft.step)) showStep(Math.min(draft.step, 2), false);
        }
    } catch { /* Ignore malformed or unavailable local draft. */ }

    // File names, type and size feedback.
    $$('input[type="file"]', form).forEach(input => input.addEventListener('change', () => {
        var _input$files, _$5;
        const file = (_input$files = input.files) === null || _input$files === void 0 ? void 0 : _input$files[0];
        const label = $(`[data-file-name="${input.id}"]`);
        const card = input.closest('.apply-upload');
        if (!file) return;
        if (file.size > 2 * 1024 * 1024) {
            input.value = '';
            if (label) label.textContent = 'ফাইল ২ MB-এর বেশি — আবার নির্বাচন করুন';
            card === null || card === void 0 || card.classList.remove('has-file');
            toast('ফাইলের সাইজ সর্বোচ্চ ২ MB হতে হবে।', 'error');
            return;
        }
        if (label) label.textContent = file.name;
        card === null || card === void 0 || card.classList.add('has-file');
        input.classList.remove('is-invalid');
        input.removeAttribute('aria-invalid');
        (_$5 = $('.apply-field-error', card)) === null || _$5 === void 0 || _$5.remove();
    }));

    // Bengali digits → English digits, clean mobile / NID while typing
    form.addEventListener('input', event => {
        const c = event.target;
        if (c.name === 'mobile') c.value = window.SKO.enDigits(c.value).replace(/[^\d+\s-]/g, '');
        if (c.name === 'nid') c.value = window.SKO.enDigits(c.value).replace(/\D/g, '').slice(0, 17);
    });

    // Remove the error message as soon as the user fixes the field
    ['input', 'change'].forEach(type => form.addEventListener(type, event => {
        var _c$classList, _ref;
        const c = event.target;
        if (!((_c$classList = c.classList) !== null && _c$classList !== void 0 && _c$classList.contains('is-invalid'))) return;
        c.classList.remove('is-invalid');
        c.removeAttribute('aria-invalid');
        (_ref = c.closest('.field') || c.closest('.apply-upload') || c.parentElement) === null || _ref === void 0 || (_ref = _ref.querySelector('.apply-field-error')) === null || _ref === void 0 || _ref.remove();
    }));
    form.addEventListener('submit', event => {
        event.preventDefault();
        if (current < steps.length - 1) {
            next.click();
            return;
        } // Enter key on steps 1-3 = "next"
        if (submit.disabled || !validateStep(3)) return;
        submit.disabled = true;
        // Front-end demonstration only; a real submission must use an authenticated server endpoint.
        const ref = `SKO-APP-${new Date().getFullYear()}-${String(Math.floor(1000 + Math.random() * 9000))}`;
        $('#applyReference').textContent = ref;
        form.hidden = true;
        $('#applyStepper').hidden = true;
        $('.apply-progress').hidden = true;
        $('#applySuccess').hidden = false;
        try {
            localStorage.removeItem(DRAFT_KEY);
        } catch { /* ignore */ }
        toast('ডেমো আবেদন সম্পন্ন হয়েছে। প্রকৃত জমার জন্য সার্ভার সংযোগ প্রয়োজন।');
        $('#applySuccess').scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    });
    refreshChoices();
    showStep(0, false);
})();

/* Committee page interactions — scoped to committee.html */
(_document$getElementB => {
    const tabs = [...document.querySelectorAll('[data-committee-tab]')];
    const panes = [...document.querySelectorAll('[data-committee-pane]')];
    if (!tabs.length || !panes.length) return;
    const activate = (key, focus = false) => {
        tabs.forEach(tab => {
            const active = tab.dataset.committeeTab === key;
            tab.classList.toggle('is-active', active);
            tab.setAttribute('aria-selected', String(active));
            tab.tabIndex = active ? 0 : -1;
            if (active && focus) tab.focus();
        });
        panes.forEach(pane => {
            const active = pane.dataset.committeePane === key;
            pane.hidden = !active;
        });
    };
    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => activate(tab.dataset.committeeTab));
        tab.addEventListener('keydown', event => {
            if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
            event.preventDefault();
            let next = index;
            if (event.key === 'ArrowRight') next = (index + 1) % tabs.length;
            if (event.key === 'ArrowLeft') next = (index - 1 + tabs.length) % tabs.length;
            if (event.key === 'Home') next = 0;
            if (event.key === 'End') next = tabs.length - 1;
            activate(tabs[next].dataset.committeeTab, true);
        });
    });
    const search = document.getElementById('committeeSearch');
    const rows = [...document.querySelectorAll('#committeeRows tr')];
    const empty = document.getElementById('committeeEmpty');
    search === null || search === void 0 || search.addEventListener('input', () => {
        const query = search.value.trim().toLocaleLowerCase('bn');
        let visible = 0;
        rows.forEach(row => {
            const match = !query || `${row.dataset.search || ''} ${row.textContent}`.toLocaleLowerCase('bn').includes(query);
            row.hidden = !match;
            if (match) visible++;
        });
        if (empty) empty.hidden = visible !== 0;
    });
    const details = {
        bsta: ['বাংলাদেশ মাধ্যমিক শিক্ষক সমিতি (BSTA)', 'কেন্দ্রীয় নির্বাহী কমিটি', 'সাধারণ সম্পাদক', '০১ জানুয়ারি ২০২৫ – ৩১ ডিসেম্বর ২০২৭'],
        bta: ['বাংলাদেশ শিক্ষক সমিতি (BTA)', 'ঢাকা জেলা কমিটি', 'সহ-সভাপতি', '১৫ মার্চ ২০২৪ – ১৪ মার্চ ২০২৬'],
        madrasa: ['মাদ্রাসা শিক্ষক সমিতি', 'ধানমন্ডি উপজেলা কমিটি', 'সদস্য', '০১ আগস্ট ২০২৪ – ৩১ জুলাই ২০২৬']
    };
    document.querySelectorAll('[data-committee-detail]').forEach(button => {
        button.addEventListener('click', () => {
            var _window$SKO;
            const item = details[button.dataset.committeeDetail];
            if (!item) return;
            const message = `${item[0]}\n${item[1]}\nপদবি: ${item[2]}\nমেয়াদ: ${item[3]}`;
            if ((_window$SKO = window.SKO) !== null && _window$SKO !== void 0 && _window$SKO.toast) window.SKO.toast(message, 'info');
            else window.alert(message);
        });
    });
    document.querySelectorAll('[data-document-info]').forEach(button => {
        button.addEventListener('click', () => {
            var _window$SKO2;
            const name = button.dataset.documentInfo;
            const message = `“${name}” ফাইলটি এখনো পোর্টালে সংযুক্ত করা হয়নি। অনুমোদিত নথি আপলোড হলে ডাউনলোড করা যাবে।`;
            if ((_window$SKO2 = window.SKO) !== null && _window$SKO2 !== void 0 && _window$SKO2.toast) window.SKO.toast(message, 'info');
            else window.alert(message);
        });
    });
    (_document$getElementB = document.getElementById('committeeCalendar')) === null || _document$getElementB === void 0 || _document$getElementB.addEventListener('click', () => {
        var _window$SKO3, _window$SKO3$toast;
        const events = [
            ['committee-monthly-2026@sko.local', 'কেন্দ্রীয় কমিটির মাসিক সভা', '20261125T050000Z', '20261125T060000Z'],
            ['sko-agm-2026@sko.local', 'বার্ষিক সাধারণ সভা (AGM)', '20261220T040000Z', '20261220T060000Z'],
            ['sko-day-2027@sko.local', 'সংগঠন দিবস উদযাপন', '20270101T040000Z', '20270101T060000Z']
        ];
        const stamp = new Date().toISOString().replace(/[-:]/g, '').replace(/\.\d{3}/, '');
        const escapeICS = value => value.replace(/\\/g, '\\\\').replace(/,/g, '\\,').replace(/;/g, '\\;').replace(/\n/g, '\\n');
        const lines = ['BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//SKO//Committee Calendar//BN', 'CALSCALE:GREGORIAN'];
        events.forEach(([uid, title, start, end]) => lines.push('BEGIN:VEVENT', `UID:${uid}`, `DTSTAMP:${stamp}`, `DTSTART:${start}`, `DTEND:${end}`, `SUMMARY:${escapeICS(title)}`, 'END:VEVENT'));
        lines.push('END:VCALENDAR');
        const blob = new Blob([lines.join('\r\n')], {
            type: 'text/calendar;charset=utf-8'
        });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = 'sko-committee-events.ics';
        document.body.appendChild(link);
        link.click();
        link.remove();
        URL.revokeObjectURL(url);
        (_window$SKO3 = window.SKO) === null || _window$SKO3 === void 0 || (_window$SKO3$toast = _window$SKO3.toast) === null || _window$SKO3$toast === void 0 || _window$SKO3$toast.call(_window$SKO3, '৩টি কার্যক্রম ক্যালেন্ডার ফাইল হিসেবে তৈরি হয়েছে।', 'success');
    });
    activate('current');
})();

/* SKO Edit Profile — accessible tabs, validation, previews, local draft and review */
((_$6, _$7, _$8, _$9, _$0) => {
    'use strict';

    const form = document.getElementById('editProfileForm');
    if (!form) return;
    const {
        $,
        $$
    } = window.SKO;
    const STORE_KEY = 'sko-edit-profile-v2';
    const tabs = $$('[data-edit-tab]');
    const panes = $$('[data-edit-pane]');
    const bnDigits = value => String(value).replace(/[০-৯]/g, d => '০১২৩৪৫৬৭৮৯'.indexOf(d));
    const toBangla = window.SKO.bnDigits;
    const toast = window.SKO.toast;
    const openTab = key => {
        tabs.forEach(btn => {
            const active = btn.dataset.editTab === key;
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-selected', String(active));
            btn.tabIndex = active ? 0 : -1;
        });
        panes.forEach(pane => {
            const active = pane.dataset.editPane === key;
            pane.hidden = !active;
            pane.classList.toggle('is-active', active);
        });
        const active = tabs.find(b => b.dataset.editTab === key);
        active === null || active === void 0 || active.scrollIntoView({
            behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
            block: 'nearest',
            inline: 'center'
        });
        if (key === 'review') renderReview();
    };
    tabs.forEach((btn, i) => {
        btn.addEventListener('click', () => openTab(btn.dataset.editTab));
        btn.addEventListener('keydown', e => {
            if (!['ArrowRight', 'ArrowLeft', 'Home', 'End'].includes(e.key)) return;
            e.preventDefault();
            const next = e.key === 'Home' ? 0 : e.key === 'End' ? tabs.length - 1 : (i + (e.key === 'ArrowRight' ? 1 : -1) + tabs.length) % tabs.length;
            tabs[next].focus();
            openTab(tabs[next].dataset.editTab);
        });
    });
    $$('[data-open-documents]').forEach(b => b.addEventListener('click', () => openTab('documents')));

    // Upload validation and previews
    const fileInputs = $$('input[type="file"]', form);
    const files = new Map();
    const allowed = ['image/jpeg', 'image/png', 'application/pdf'];
    const prettySize = bytes => `${(bytes / 1024 / 1024).toFixed(2)} MB`;
    fileInputs.forEach(input => input.addEventListener('change', () => {
        var _input$files2;
        const file = (_input$files2 = input.files) === null || _input$files2 === void 0 ? void 0 : _input$files2[0];
        if (!file) return;
        const isAvatar = input.id === 'avatar';
        const types = isAvatar ? ['image/jpeg', 'image/png'] : allowed;
        if (!types.includes(file.type)) {
            input.value = '';
            toast('অনুমোদিত ফরম্যাটের ফাইল নির্বাচন করুন।', 'error');
            return;
        }
        if (file.size > 2 * 1024 * 1024) {
            input.value = '';
            toast('ফাইলের সাইজ ২ MB-এর বেশি হতে পারবে না।', 'error');
            return;
        }
        files.set(input.id, file);
        if (isAvatar) {
            const preview = $('#avatarPreview');
            if (preview._objectUrl) URL.revokeObjectURL(preview._objectUrl);
            preview._objectUrl = URL.createObjectURL(file);
            preview.src = preview._objectUrl;
        } else {
            const target = $(`[data-file-preview="${input.id}"]`);
            if (target) target.innerHTML = `<span class="file-picked"><i class="fa-solid fa-circle-check"></i><span>${escapeHtml(file.name)} · ${prettySize(file.size)}</span><button type="button" aria-label="ফাইল সরান" data-remove-file="${input.id}"><i class="fa-solid fa-xmark"></i></button></span>`;
            updateDocumentCount();
        }
    }));
    const escapeHtml = str => String(str).replace(/[&<>"']/g, c => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    })[c]);
    form.addEventListener('click', e => {
        const remove = e.target.closest('[data-remove-file]');
        if (!remove) return;
        const id = remove.dataset.removeFile,
            input = document.getElementById(id);
        if (input) input.value = '';
        files.delete(id);
        const target = $(`[data-file-preview="${id}"]`);
        if (target) target.innerHTML = '<span class="file-empty">কোনো নতুন ফাইল নির্বাচন করা হয়নি</span>';
        updateDocumentCount();
    });

    function updateDocumentCount() {
        const count = ['nidFront', 'nidBack', 'certificate', 'otherDocument'].filter(id => files.has(id)).length;
        $('#documentCount').textContent = toBangla(count);
    }

    // Add/remove education records
    (_$6 = $('#addEducation')) === null || _$6 === void 0 || _$6.addEventListener('click', () => {
        const row = document.createElement('div');
        row.className = 'education-row';
        row.innerHTML = `<div class="edit-fields"><div class="edit-field"><label>ডিগ্রি / পরীক্ষার নাম</label><input name="degree[]" placeholder="ডিগ্রির নাম"></div><div class="edit-field"><label>বিষয় / বিভাগ</label><input name="degreeSubject[]" placeholder="বিষয় লিখুন"></div><div class="edit-field"><label>প্রতিষ্ঠান</label><input name="degreeInstitute[]" placeholder="প্রতিষ্ঠানের নাম"></div><div class="edit-field"><label>পাসের সাল</label><input name="degreeYear[]" inputmode="numeric" maxlength="4" placeholder="যেমন: ২০১০"></div></div><button type="button" class="remove-education" aria-label="শিক্ষাগত তথ্য মুছুন"><i class="fa-regular fa-trash-can"></i></button>`;
        $('#educationList').append(row);
        row.querySelector('input').focus();
    });
    (_$7 = $('#educationList')) === null || _$7 === void 0 || _$7.addEventListener('click', e => {
        const btn = e.target.closest('.remove-education');
        if (!btn) return;
        const rows = $$('.education-row', $('#educationList'));
        if (rows.length === 1) {
            $$('input', rows[0]).forEach(i => i.value = '');
        } else btn.closest('.education-row').remove();
    });

    // Same-address convenience
    (_$8 = $('#sameAddress')) === null || _$8 === void 0 || _$8.addEventListener('change', e => {
        if (!e.target.checked) return;
        ['Address', 'District', 'Upazila'].forEach(suffix => {
            const from = $(`#present${suffix}`),
                to = $(`#permanent${suffix}`);
            if (from && to) to.value = from.value;
        });
    });
    const dataFields = () => $$('input:not([type=file]):not([type=radio]):not([type=checkbox]), select, textarea', form).filter(el => el.name && !el.name.endsWith('[]'));
    const collect = () => {
        const data = {};
        dataFields().forEach(el => data[el.name] = el.value);
        const gender = $('input[name="gender"]:checked', form);
        if (gender) data.gender = gender.value;
        data.education = $$('.education-row', $('#educationList')).map(row => Object.fromEntries(['degree[]', 'degreeSubject[]', 'degreeInstitute[]', 'degreeYear[]'].map((name, i) => {
            var _row$querySelectorAll;
            return [name.replace('[]', ''), ((_row$querySelectorAll = row.querySelectorAll('input')[i]) === null || _row$querySelectorAll === void 0 ? void 0 : _row$querySelectorAll.value) || ''];
        })));
        return data;
    };
    const requiredFields = () => $$('[required]', form).filter(el => el.type !== 'file' && !el.closest('[hidden]'));

    function validate() {
        let firstBad = null;
        $$('input,select,textarea', form).forEach(el => {
            el.classList.remove('is-invalid');
            el.removeAttribute('aria-invalid');
            const err = el.parentElement.querySelector('.edit-error');
            if (err) err.remove();
        });
        const checks = [...requiredFields().map(el => [el, el.value.trim() ? '' : 'এই তথ্যটি পূরণ করা আবশ্যক।']), [$('#nid'), /^\d{10}$|^\d{13}$|^\d{17}$/.test(bnDigits($('#nid').value).replace(/[\s-]/g, '')) ? '' : 'NID নম্বর ১০, ১৩ অথবা ১৭ সংখ্যার হতে হবে।'],
            [$('#mobile'), /^(?:\+?88)?01[3-9]\d{8}$/.test(bnDigits($('#mobile').value).replace(/[\s-]/g, '')) ? '' : 'সঠিক বাংলাদেশি মোবাইল নম্বর লিখুন।'],
            [$('#email'), !$('#email').value.trim() || /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test($('#email').value.trim()) ? '' : 'সঠিক ইমেইল ঠিকানা লিখুন.']
        ];
        const seen = new Set();
        checks.forEach(([el, msg]) => {
            if (!el || seen.has(el)) return;
            seen.add(el);
            if (msg) {
                el.classList.add('is-invalid');
                el.setAttribute('aria-invalid', 'true');
                const error = document.createElement('small');
                error.className = 'edit-error';
                error.textContent = msg;
                el.parentElement.append(error);
                firstBad || (firstBad = el);
            }
        });
        if (firstBad) {
            const pane = firstBad.closest('[data-edit-pane]');
            if (pane) openTab(pane.dataset.editPane);
            firstBad.focus({
                preventScroll: false
            });
            toast('অনুগ্রহ করে চিহ্নিত তথ্যগুলো ঠিক করুন।', 'error');
            return false;
        }
        return true;
    }

    function renderReview() {
        const d = collect();
        const entries = [
            ['পূর্ণ নাম', d.fullName],
            ['ইংরেজি নাম', d.nameEn],
            ['NID', d.nid],
            ['মোবাইল', d.mobile],
            ['ইমেইল', d.email],
            ['পেশা', d.designation],
            ['প্রতিষ্ঠান', d.institution],
            ['সংগঠন', d.organization],
            ['সদস্য নম্বর', d.memberNo],
            ['বর্তমান ঠিকানা', d.presentAddress]
        ];
        $('#reviewSummary').innerHTML = entries.map(([label, value]) => `<div class="review-item"><span>${label}</span><b>${escapeHtml(value || 'তথ্য দেওয়া হয়নি')}</b></div>`).join('');
    }

    function saveLocal(showMessage = true) {
        const payload = {
            data: collect(),
            savedAt: new Date().toISOString()
        };
        try {
            localStorage.setItem(STORE_KEY, JSON.stringify(payload));
            form.dataset.dirty = 'false';
            if (showMessage) toast('আপনার প্রোফাইলের তথ্য এই ব্রাউজারে সংরক্ষণ করা হয়েছে।');
            return true;
        } catch (e) {
            toast('ব্রাউজারে তথ্য সংরক্ষণ করা যায়নি।', 'error');
            return false;
        }
    }
    (_$9 = $('#saveProfile')) === null || _$9 === void 0 || _$9.addEventListener('click', () => {
        if (validate()) saveLocal();
    });
    (_$0 = $('#submitApproval')) === null || _$0 === void 0 || _$0.addEventListener('click', () => {
        if (!validate()) return;
        if (!$('#confirmAccuracy').checked) {
            openTab('review');
            $('#confirmAccuracy').focus();
            toast('জমা দেওয়ার আগে তথ্য সঠিক হওয়ার সম্মতি দিন।', 'error');
            return;
        }
        if (!confirm('আপনার তথ্য অনুমোদনের জন্য জমা দিতে চান? সংবেদনশীল তথ্য পরিবর্তনের জন্য কর্তৃপক্ষ যাচাই করতে পারে।')) return;
        if (saveLocal(false)) toast('ডেমো: অনুমোদনের জন্য জমা দেওয়া হয়েছে। বাস্তব জমার জন্য সার্ভার API সংযোগ প্রয়োজন।');
    });
    form.addEventListener('input', () => {
        form.dataset.dirty = 'true';
        updateProgress();
    });
    form.addEventListener('change', () => {
        form.dataset.dirty = 'true';
        updateProgress();
    });
    form.addEventListener('reset', () => {
        setTimeout(() => {
            files.clear();
            fileInputs.forEach(input => {
                if (input.id !== 'avatar') {
                    const target = $(`[data-file-preview="${input.id}"]`);
                    if (target) target.innerHTML = '<span class="file-empty">কোনো নতুন ফাইল নির্বাচন করা হয়নি</span>';
                }
            });
            $('#avatarPreview').src = 'assets/images/member-avatar.jpg';
            $('#confirmAccuracy').checked = false;
            updateDocumentCount();
            updateProgress();
            form.dataset.dirty = 'false';
            openTab('personal');
            toast('ফর্মের তথ্য প্রাথমিক অবস্থায় ফিরিয়ে আনা হয়েছে।');
        }, 0);
    });

    function updateProgress() {
        const all = $$('input[required],select[required],textarea[required]', form).filter(el => el.type !== 'file');
        const done = all.filter(el => el.type === 'radio' ? $('input[name="gender"]:checked', form) : el.value.trim()).length;
        const percent = all.length ? Math.round(done / all.length * 100) : 0;
        $('#profileProgress').style.width = `${percent}%`;
        $('#profilePercent').textContent = `${toBangla(percent)}%`;
    }
    // Restore saved text fields. File blobs are intentionally never stored in localStorage.
    try {
        const saved = JSON.parse(localStorage.getItem(STORE_KEY));
        if (saved !== null && saved !== void 0 && saved.data) {
            Object.entries(saved.data).forEach(([name, value]) => {
                if (name === 'education' || name === 'gender') return;
                const el = form.elements.namedItem(name);
                if (el && typeof value === 'string') el.value = value;
            });
            if (saved.data.gender) {
                const radio = $$('input[name="gender"]', form).find(el => el.value === saved.data.gender);
                if (radio) radio.checked = true;
            }
            if (Array.isArray(saved.data.education) && saved.data.education.length) {
                const list = $('#educationList');
                list.innerHTML = '';
                saved.data.education.forEach((item, index) => {
                    const row = document.createElement('div');
                    row.className = 'education-row';
                    row.innerHTML = `<div class="edit-fields"><div class="edit-field"><label>ডিগ্রি / পরীক্ষার নাম</label><input name="degree[]"></div><div class="edit-field"><label>বিষয় / বিভাগ</label><input name="degreeSubject[]"></div><div class="edit-field"><label>প্রতিষ্ঠান</label><input name="degreeInstitute[]"></div><div class="edit-field"><label>পাসের সাল</label><input name="degreeYear[]"></div></div><button type="button" class="remove-education" aria-label="শিক্ষাগত তথ্য মুছুন"><i class="fa-regular fa-trash-can"></i></button>`;
                    ['degree', 'degreeSubject', 'degreeInstitute', 'degreeYear'].forEach((k, i) => row.querySelectorAll('input')[i].value = item[k] || '');
                    list.append(row);
                });
            }
        }
    } catch (e) { /* corrupted or unavailable local storage: use the sample profile */ }
    updateDocumentCount();
    updateProgress();
    renderReview();
    window.addEventListener('beforeunload', e => {
        if (form.dataset.dirty === 'true') {
            e.preventDefault();
            e.returnValue = '';
        }
    });
})();

/* ==========================================================================
   SKO Member Portal — forms.js
   Validation (Bengali messages), password tools, file pickers, unsaved guard
   ========================================================================== */
(() => {
    'use strict';

    const {
        $,
        $$,
        enDigits,
        toast
    } = Object.assign({}, window.SKO, {
        toast: (...a) => window.SKO.toast(...a)
    });
    const rules = {
        bdmobile: v => /^(?:\+?88)?01[3-9]\d{8}$/.test(enDigits(v).replace(/[\s-]/g, '')),
        nid: v => /^(\d{10}|\d{13}|\d{17})$/.test(enDigits(v).replace(/[\s-]/g, '')),
        email: v => /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v),
        card: v => enDigits(v).replace(/\s/g, '').length === 16
    };
    const messages = {
        required: 'এই তথ্যটি আবশ্যক',
        bdmobile: 'সঠিক মোবাইল নম্বর দিন (যেমন: 01712345678)',
        nid: 'এনআইডি ১০, ১৩ বা ১৭ সংখ্যার হতে হবে',
        email: 'সঠিক ইমেইল ঠিকানা দিন',
        card: '১৬ সংখ্যার কার্ড নম্বর দিন',
        minlength: 'কমপক্ষে ৮ অক্ষর দিন',
        match: 'পাসওয়ার্ড দুটি মিলছে না'
    };
    const fieldOf = el => el.closest('.field');

    function setError(el, message) {
        const field = fieldOf(el);
        if (!field) return;
        let error = $('.field__error', field);
        if (message) {
            if (!error) {
                error = document.createElement('p');
                error.className = 'field__error';
                error.id = `${el.id || el.name}-error`;
                field.append(error);
            }
            error.textContent = message;
            el.setAttribute('aria-describedby', error.id);
        } else {
            error === null || error === void 0 || error.remove();
            el.removeAttribute('aria-describedby');
        }
        el.classList.toggle('is-invalid', Boolean(message));
        el.setAttribute('aria-invalid', String(Boolean(message)));
    }

    function check(el) {
        if (el.disabled || el.closest('[hidden]')) return true;
        const isBox = el.type === 'checkbox';
        const value = isBox ? el.checked : el.value.trim();
        let message = '';
        if (el.required && !value) message = messages.required;
        else if (value && !isBox) {
            var _$1;
            const types = (el.dataset.validate || '').split(' ').filter(Boolean);
            const failed = types.find(type => rules[type] && !rules[type](value));
            if (failed) message = messages[failed];
            else if (el.minLength > 0 && value.length < el.minLength) message = messages.minlength;
            else if (el.dataset.match && value !== ((_$1 = $(el.dataset.match)) === null || _$1 === void 0 ? void 0 : _$1.value)) message = messages.match;
        }
        setError(el, message);
        return !message;
    }
    const controls = root => $$('.input, .select, .textarea, input[type="checkbox"][required]', root);

    /** Validates every visible control in root; focuses the first invalid one. */
    function validate(root) {
        let firstInvalid = null;
        controls(root).forEach(el => {
            if (!check(el) && !firstInvalid) firstInvalid = el;
        });
        if (firstInvalid) {
            firstInvalid.focus({
                preventScroll: true
            });
            firstInvalid.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
            return false;
        }
        return true;
    }
    window.SKO.validate = validate;
    document.addEventListener('focusout', event => {
        if (event.target.matches('.input, .select, .textarea') && event.target.closest('form[data-form]')) check(event.target);
    });
    document.addEventListener('input', event => {
        var _el$classList, _el$dataset;
        const el = event.target;
        if ((_el$classList = el.classList) !== null && _el$classList !== void 0 && _el$classList.contains('is-invalid')) check(el);
        if (((_el$dataset = el.dataset) === null || _el$dataset === void 0 ? void 0 : _el$dataset.format) === 'card') {
            el.value = enDigits(el.value).replace(/\D/g, '').slice(0, 16).replace(/(.{4})/g, '$1 ').trim();
        }
    });

    /* Form submit: validate, then let page code handle it or show the default toast */
    $$('form[data-form]').forEach(form => {
        form.noValidate = true;
        form.addEventListener('submit', event => {
            event.preventDefault();
            if (!validate(form)) {
                toast('ফর্মের তথ্যগুলো যাচাই করুন', 'error');
                return;
            }
            const handled = !form.dispatchEvent(new CustomEvent('sko:valid', {
                cancelable: true
            }));
            if (!handled) {
                toast(form.dataset.success);
                form.dataset.dirty = 'false';
            }
        });
        form.addEventListener('reset', () => setTimeout(() => {
            controls(form).forEach(el => setError(el, ''));
            form.dataset.dirty = 'false';
        }));
    });

    /* ---------- Password: show/hide + strength ---------- */
    $$('[data-toggle-password]').forEach(btn => btn.addEventListener('click', () => {
        const input = $('input', btn.closest('.input-group'));
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.setAttribute('aria-label', show ? 'পাসওয়ার্ড লুকান' : 'পাসওয়ার্ড দেখান');
        $('i', btn).className = `fa-regular ${show ? 'fa-eye-slash' : 'fa-eye'}`;
    }));
    $$('[data-strength-for]').forEach(meter => {
        const input = $(meter.dataset.strengthFor);
        const label = $('.strength-text', meter.parentElement);
        const names = ['পাসওয়ার্ড লিখুন', 'দুর্বল', 'মোটামুটি', 'ভালো', 'শক্তিশালী'];
        input === null || input === void 0 || input.addEventListener('input', () => {
            const v = input.value;
            const score = v ? Math.max(1, [v.length >= 8, /[a-z]/.test(v) && /[A-Z]/.test(v), /\d/.test(v), /[^A-Za-z0-9]/.test(v)].filter(Boolean).length) : 0;
            const level = Math.min(score, 4);
            meter.dataset.level = level;
            if (label) label.textContent = names[level];
        });
    });

    /* ---------- File pickers ---------- */
    $$('.file input[type="file"]').forEach(input => input.addEventListener('change', () => {
        const box = input.closest('.file');
        const name = $('.file__name', box);
        const meta = $('.file__meta', box);
        const file = input.files[0];
        const maxMb = Number(input.dataset.maxMb || 2);
        if (!file) return;
        if (file.size > maxMb * 1048576) {
            input.value = '';
            box.classList.remove('is-filled');
            toast(`ফাইলের আকার সর্বোচ্চ ${window.SKO.bnDigits(maxMb)} MB হতে পারবে`, 'error');
            return;
        }
        box.classList.add('is-filled');
        name.textContent = file.name;
        meta.textContent = `${(file.size / 1024).toFixed(0)} KB`;
        const preview = $(input.dataset.preview || '');
        if (preview && file.type.startsWith('image/')) preview.src = URL.createObjectURL(file);
    }));

    /* ---------- Unsaved changes guard ---------- */
    $$('form[data-warn-unsaved]').forEach(form => {
        form.addEventListener('input', () => {
            form.dataset.dirty = 'true';
        });
        window.addEventListener('beforeunload', event => {
            if (form.dataset.dirty === 'true') {
                event.preventDefault();
                event.returnValue = '';
            }
        });
    });
})();

/* SKO Payment History & Invoice — page interactions (front-end demo data) */
((_$10, _$16, _$17, _$18, _$19, _$24, _$25, _$26, _$27) => {
    'use strict';

    const {
        $,
        $$
    } = window.SKO;
    const bn = window.SKO.bnNumber;
    const money = value => `৳ ${bn(value)}`;
    const rows = () => $$('#historyRows tr[data-invoice]');
    const orgNames = {
        BSTA: 'বাংলাদেশ মাধ্যমিক শিক্ষক সমিতি (BSTA)',
        BTA: 'বাংলাদেশ শিক্ষক সমিতি (BTA)',
        'মামাসা': 'মাধ্যমিক শিক্ষক সমিতি (মামাসা)',
        'কর্মচারী': 'কর্মচারী শিক্ষক সমিতি'
    };
    const statusInfo = {
        success: {
            label: 'পরিশোধিত',
            className: 'history-status--success',
            icon: 'fa-circle-check'
        },
        pending: {
            label: 'অপেক্ষমাণ',
            className: 'history-status--pending',
            icon: 'fa-hourglass-half'
        },
        failed: {
            label: 'ব্যর্থ',
            className: 'history-status--failed',
            icon: 'fa-circle-xmark'
        }
    };
    const toast = window.SKO.toast;
    const records = rows();
    if (!records.length) return;
    let selected = records[0];
    let page = 1;
    let pageSize = Number(((_$10 = $('#historyPageSize')) === null || _$10 === void 0 ? void 0 : _$10.value) || 5);
    let filtered = [...records];
    const formatDate = iso => {
        const date = new Date(`${iso}T12:00:00`);
        return new Intl.DateTimeFormat('bn-BD', {
            day: 'numeric',
            month: 'short',
            year: 'numeric'
        }).format(date);
    };
    const getStatus = row => statusInfo[row.dataset.status] || statusInfo.pending;
    const setReceipt = row => {
        if (!row) return;
        selected = row;
        records.forEach(item => item.classList.toggle('is-selected', item === row));
        const status = getStatus(row);
        const set = (id, value) => {
            const node = $(id);
            if (node) node.textContent = value;
        };
        set('#receiptInvoice', row.dataset.invoice);
        set('#receiptDate', formatDate(row.dataset.date));
        set('#receiptTxn', row.dataset.txn);
        set('#receiptName', row.dataset.name || 'মোঃ রফিকুল ইসলাম');
        set('#receiptOrg', orgNames[row.dataset.org] || row.dataset.org);
        set('#receiptDescription', row.dataset.desc);
        set('#receiptAmount', money(Number(row.dataset.amount)));
        set('#receiptTotal', money(Number(row.dataset.amount)));
        const statusNode = $('#receiptStatus');
        if (statusNode) {
            statusNode.className = `history-status ${status.className}`;
            statusNode.textContent = status.label;
        }
        const verified = $('.history-receipt__verified p b');
        if (verified) {
            verified.innerHTML = `<i class="fa-solid ${status.icon}"></i> ${status.label}`;
            verified.style.color = row.dataset.status === 'success' ? '#087d2b' : row.dataset.status === 'pending' ? '#b45a00' : '#c21b3b';
        }
        const paidStamp = $('.history-paid-stamp');
        if (paidStamp) {
            paidStamp.textContent = row.dataset.status === 'success' ? 'PAID' : row.dataset.status === 'pending' ? 'PENDING' : 'FAILED';
            paidStamp.style.color = row.dataset.status === 'success' ? '#20864b' : row.dataset.status === 'pending' ? '#b45a00' : '#c21b3b';
            paidStamp.style.borderColor = 'currentColor';
        }
    };
    const renderStats = () => {
        const total = records.reduce((sum, row) => sum + Number(row.dataset.amount), 0);
        const success = records.filter(row => row.dataset.status === 'success');
        const pending = records.filter(row => row.dataset.status === 'pending');
        const failed = records.filter(row => row.dataset.status === 'failed');
        const paid = success.reduce((sum, row) => sum + Number(row.dataset.amount), 0);
        const yearTotal = records.filter(row => row.dataset.date.startsWith('2026') && row.dataset.status === 'success').reduce((sum, row) => sum + Number(row.dataset.amount), 0);
        const put = (id, value) => {
            const node = $(id);
            if (node) node.textContent = value;
        };
        put('#statTotalAmount', money(total));
        put('#statSuccess', `${bn(success.length)}টি`);
        put('#statPending', `${bn(pending.length)}টি`);
        put('#statFailed', `${bn(failed.length)}টি`);
        put('#statYearAmount', money(yearTotal));
        put('#summaryPaid', money(paid));
        put('#summaryPending', money(pending.reduce((sum, row) => sum + Number(row.dataset.amount), 0)));
        put('#summaryCount', `${bn(success.length)}টি`);
        put('#summaryRecords', `${bn(records.length)}টি`);
        const methodRoot = $('#methodBreakdown');
        if (methodRoot) {
            const totals = {};
            records.filter(row => row.dataset.status === 'success').forEach(row => {
                const method = row.dataset.method;
                totals[method] = (totals[method] || 0) + Number(row.dataset.amount);
            });
            const max = Math.max(1, ...Object.values(totals));
            methodRoot.replaceChildren();
            Object.entries(totals).forEach(([method, amount]) => {
                const line = document.createElement('div');
                line.className = 'history-method-row';
                const label = document.createElement('span');
                label.textContent = method;
                const track = document.createElement('div');
                const fill = document.createElement('span');
                fill.style.width = `${amount / max * 100}%`;
                track.append(fill);
                const value = document.createElement('b');
                value.textContent = money(amount);
                line.append(label, track, value);
                methodRoot.append(line);
            });
        }
    };
    const applyFilters = () => {
        var _$11, _$12, _$13, _$14, _$15;
        const query = (((_$11 = $('#historySearch')) === null || _$11 === void 0 ? void 0 : _$11.value) || '').trim().toLocaleLowerCase();
        const org = ((_$12 = $('#historyOrg')) === null || _$12 === void 0 ? void 0 : _$12.value) || '';
        const method = ((_$13 = $('#historyMethod')) === null || _$13 === void 0 ? void 0 : _$13.value) || '';
        const status = ((_$14 = $('#historyStatus')) === null || _$14 === void 0 ? void 0 : _$14.value) || '';
        const date = ((_$15 = $('#historyDate')) === null || _$15 === void 0 ? void 0 : _$15.value) || '';
        filtered = records.filter(row => {
            const haystack = [row.dataset.invoice, row.dataset.org, orgNames[row.dataset.org], row.dataset.desc, row.dataset.method, row.dataset.txn].join(' ').toLocaleLowerCase();
            return (!query || haystack.includes(query)) && (!org || row.dataset.org === org) && (!method || row.dataset.method === method) && (!status || row.dataset.status === status) && (!date || row.dataset.date === date);
        });
        page = 1;
        renderRows();
    };
    const renderRows = () => {
        const pages = Math.max(1, Math.ceil(filtered.length / pageSize));
        page = Math.min(page, pages);
        const start = (page - 1) * pageSize;
        const visible = new Set(filtered.slice(start, start + pageSize));
        records.forEach(row => {
            row.hidden = !visible.has(row);
        });
        const empty = $('#historyEmpty');
        if (empty) empty.hidden = filtered.length > 0;
        const table = $('#historyTable');
        if (table) table.classList.toggle('is-empty', filtered.length === 0);
        const count = $('#recordCount');
        if (count) count.textContent = `মোট ${bn(filtered.length)}টি রেকর্ড`;
        const info = $('#historyPageInfo');
        if (info) info.textContent = filtered.length ? `${bn(start + 1)}–${bn(Math.min(start + pageSize, filtered.length))} / ${bn(filtered.length)}টি রেকর্ড` : 'কোনো রেকর্ড নেই';
        const number = $('#historyPageNumber');
        if (number) number.textContent = bn(page);
        const prev = $('#historyPrev'),
            next = $('#historyNext');
        if (prev) prev.disabled = page <= 1 || !filtered.length;
        if (next) next.disabled = page >= pages || !filtered.length;
    };
    ['historySearch', 'historyOrg', 'historyMethod', 'historyStatus', 'historyDate'].forEach(id => {
        const input = $(`#${id}`);
        input === null || input === void 0 || input.addEventListener(input.type === 'search' ? 'input' : 'change', applyFilters);
    });
    (_$16 = $('#historyReset')) === null || _$16 === void 0 || _$16.addEventListener('click', () => {
        ['historySearch', 'historyOrg', 'historyMethod', 'historyStatus', 'historyDate'].forEach(id => {
            const input = $(`#${id}`);
            if (input) input.value = '';
        });
        applyFilters();
    });
    (_$17 = $('#historyPageSize')) === null || _$17 === void 0 || _$17.addEventListener('change', event => {
        pageSize = Math.max(1, Number(event.target.value) || 5);
        page = 1;
        renderRows();
    });
    (_$18 = $('#historyPrev')) === null || _$18 === void 0 || _$18.addEventListener('click', () => {
        if (page > 1) {
            page -= 1;
            renderRows();
        }
    });
    (_$19 = $('#historyNext')) === null || _$19 === void 0 || _$19.addEventListener('click', () => {
        page += 1;
        renderRows();
    });
    records.forEach(row => {
        var _$20, _$22;
        row.addEventListener('click', event => {
            if (event.target.closest('button')) return;
            setReceipt(row);
        });
        (_$20 = $('[data-view-invoice]', row)) === null || _$20 === void 0 || _$20.addEventListener('click', event => {
            var _$21;
            event.stopPropagation();
            setReceipt(row);
            (_$21 = $('#invoicePreview')) === null || _$21 === void 0 || _$21.scrollIntoView({
                behavior: 'smooth',
                block: 'nearest'
            });
        });
        (_$22 = $('[data-download-invoice]', row)) === null || _$22 === void 0 || _$22.addEventListener('click', event => {
            event.stopPropagation();
            setReceipt(row);
            printReceipt();
        });
    });

    // Switch between history, invoice gallery and fee summary.
    const tabs = $$('[data-history-tab]');
    const panels = $$('[data-history-panel]');
    const activateTab = key => {
        tabs.forEach(tab => {
            const active = tab.dataset.historyTab === key;
            tab.classList.toggle('is-active', active);
            tab.setAttribute('aria-selected', String(active));
            tab.tabIndex = active ? 0 : -1;
        });
        panels.forEach(panel => {
            panel.hidden = panel.dataset.historyPanel !== key;
        });
        if (key === 'invoice') renderInvoiceCards();
    };
    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => activateTab(tab.dataset.historyTab));
        tab.addEventListener('keydown', event => {
            if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
            event.preventDefault();
            const nextIndex = event.key === 'Home' ? 0 : event.key === 'End' ? tabs.length - 1 : event.key === 'ArrowRight' ? (index + 1) % tabs.length : (index - 1 + tabs.length) % tabs.length;
            activateTab(tabs[nextIndex].dataset.historyTab);
            tabs[nextIndex].focus();
        });
    });
    const renderInvoiceCards = () => {
        const root = $('#invoiceCards');
        if (!root) return;
        root.replaceChildren();
        records.forEach(row => {
            const card = document.createElement('article');
            card.className = 'history-invoice-card';
            const top = document.createElement('div');
            top.className = 'history-invoice-card__top';
            const invoice = document.createElement('b');
            invoice.textContent = row.dataset.invoice;
            const status = document.createElement('span');
            status.className = `history-status ${getStatus(row).className}`;
            status.textContent = getStatus(row).label;
            top.append(invoice, status);
            const amount = document.createElement('strong');
            amount.textContent = money(Number(row.dataset.amount));
            const description = document.createElement('small');
            description.textContent = row.dataset.desc;
            const date = document.createElement('small');
            date.textContent = formatDate(row.dataset.date);
            const action = document.createElement('button');
            action.type = 'button';
            action.className = 'btn btn--outline';
            action.innerHTML = '<i class="fa-regular fa-eye"></i> রসিদ দেখুন';
            action.addEventListener('click', () => {
                var _$23;
                setReceipt(row);
                activateTab('history');
                (_$23 = $('#invoicePreview')) === null || _$23 === void 0 || _$23.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            });
            card.append(top, amount, description, date, action);
            root.append(card);
        });
    };
    const csvCell = value => `"${String(value !== null && value !== void 0 ? value : '').replace(/"/g, '""')}"`;
    const exportCSV = () => {
        const header = ['Invoice', 'Organization', 'Description', 'Amount BDT', 'Date', 'Payment Method', 'Status', 'Transaction ID'];
        const lines = [header, ...records.map(row => [row.dataset.invoice, row.dataset.org, row.dataset.desc, row.dataset.amount, row.dataset.date, row.dataset.method, getStatus(row).label, row.dataset.txn])].map(line => line.map(csvCell).join(','));
        const blob = new Blob(['\uFEFF' + lines.join('\r\n')], {
            type: 'text/csv;charset=utf-8'
        });
        const url = URL.createObjectURL(blob);
        const anchor = document.createElement('a');
        anchor.href = url;
        anchor.download = 'SKO-payment-history.csv';
        document.body.append(anchor);
        anchor.click();
        anchor.remove();
        URL.revokeObjectURL(url);
        toast('পেমেন্ট স্টেটমেন্ট CSV ফাইল তৈরি হয়েছে।');
    };
    (_$24 = $('#summaryExport')) === null || _$24 === void 0 || _$24.addEventListener('click', exportCSV);
    $$('[data-statement-export]').forEach(button => button.addEventListener('click', exportCSV));

    function printReceipt() {
        activateTab('history');
        window.print();
        toast('প্রিন্ট উইন্ডো থেকে “Save as PDF” নির্বাচন করে PDF সংরক্ষণ করুন।');
    }
    (_$25 = $('#receiptPrint')) === null || _$25 === void 0 || _$25.addEventListener('click', printReceipt);
    (_$26 = $('#receiptDownload')) === null || _$26 === void 0 || _$26.addEventListener('click', printReceipt);
    (_$27 = $('#receiptShare')) === null || _$27 === void 0 || _$27.addEventListener('click', async() => {
        const shareData = {
            title: `SKO Payment Receipt ${selected.dataset.invoice}`,
            text: `Invoice: ${selected.dataset.invoice}\nAmount: ${money(Number(selected.dataset.amount))}\nStatus: ${getStatus(selected).label}`
        };
        try {
            var _navigator$clipboard;
            if (navigator.share) await navigator.share(shareData);
            else if ((_navigator$clipboard = navigator.clipboard) !== null && _navigator$clipboard !== void 0 && _navigator$clipboard.writeText) {
                await navigator.clipboard.writeText(shareData.text);
                toast('রসিদের সংক্ষিপ্ত তথ্য কপি করা হয়েছে।');
            } else toast('এই ব্রাউজারে শেয়ার সুবিধা পাওয়া যাচ্ছে না।', 'error');
        } catch (error) {
            if (error.name !== 'AbortError') toast('রসিদ শেয়ার করা যায়নি।', 'error');
        }
    });
    renderStats();
    setReceipt(selected);
    renderRows();
    renderInvoiceCards();
    activateTab('history');
})();

/* SKO Digital ID Card interactions — isolated to id-card.html */

/* SKO Notifications — interactive dashboard demo. Connect API endpoints for production data. */
((_window$SKO4, _$28) => {
    'use strict';

    const {
        $,
        $$
    } = window.SKO;
    const store = (_window$SKO4 = window.SKO) === null || _window$SKO4 === void 0 ? void 0 : _window$SKO4.store;
    const toast = window.SKO.toast;
    const list = $('#ntList');
    if (!list) return;
    const items = $$('.nt-item', list);
    if (window.SKO) window.SKO.NOTIF_TOTAL = items.length;
    const detail = $('#ntDetail');
    const readKey = 'sko.notif.read';
    const bookmarkKey = 'sko.notif.bookmarks';
    const prefKey = 'sko.notification.preferences';
    let activeTab = 'notifications';
    let selectedId = 'n1';
    let currentPage = 1;
    const pageSize = 7;
    const content = {
        n1: {
            title: 'বার্ষিক সাধারণ সভা (AGM)-এর বিজ্ঞপ্তি',
            category: 'event',
            org: 'বাংলাদেশ মাধ্যমিক শিক্ষক সমিতি (BSTA)',
            date: '১০ নভেম্বর, ২০২৬, ১০:৩০ AM',
            tag: 'গুরুত্বপূর্ণ',
            tagClass: 'pink',
            body: 'প্রিয় সদস্য,\nবাংলাদেশ মাধ্যমিক শিক্ষক সমিতি (BSTA)-এর বার্ষিক সাধারণ সভা (AGM – ২০২৬) আগামী ২০ ডিসেম্বর, ২০২৬ তারিখে সকাল ১০:০০ ঘটিকায় জাতীয় শিক্ষক মিলনায়তন, ঢাকায় অনুষ্ঠিত হবে।\nউক্ত সভায় আপনার উপস্থিতি একান্ত কাম্য।',
            event: true
        },
        n2: {
            title: 'আপনার সদস্যপদ নবায়ন অনুমোদিত হয়েছে',
            category: 'application',
            org: 'বাংলাদেশ শিক্ষক সমিতি (BTA)',
            date: '০৮ নভেম্বর, ২০২৬, ০২:৪৫ PM',
            tag: 'আবেদন',
            tagClass: 'green',
            body: 'আপনার সদস্যপদ নবায়নের আবেদন যাচাই শেষে অনুমোদিত হয়েছে। আপনার সদস্যপদের বর্তমান অবস্থা ও মেয়াদ সদস্যপদ বিভাগ থেকে দেখে নিতে পারবেন।'
        },
        n3: {
            title: 'শিক্ষক প্রশিক্ষণ কর্মশালায় নিবন্ধনের জন্য আমন্ত্রণ',
            category: 'event',
            org: 'শিক্ষক কর্মচারী ঐক্য জোট (SKO)',
            date: '০৬ নভেম্বর, ২০২৬, ১১:০০ AM',
            tag: 'অনুষ্ঠান',
            tagClass: 'purple',
            body: 'শিক্ষার মান উন্নয়ন বিষয়ক প্রশিক্ষণ কর্মশালায় অংশগ্রহণের জন্য আপনাকে আমন্ত্রণ জানানো হচ্ছে। আসন নিশ্চিত করতে অনুষ্ঠান ও নিবন্ধন বিভাগ থেকে আবেদন করুন।'
        },
        n4: {
            title: 'ডিজিটাল পরিচয়পত্র প্রস্তুত হয়েছে',
            category: 'membership',
            org: 'বাংলাদেশ মাধ্যমিক শিক্ষক সমিতি (BSTA)',
            date: '০৪ নভেম্বর, ২০২৬, ০২:২০ PM',
            tag: 'সদস্যপদ',
            tagClass: 'blue',
            body: 'আপনার BSTA সদস্যপদের ডিজিটাল পরিচয়পত্র প্রস্তুত হয়েছে। ডিজিটাল আইডি কার্ড বিভাগ থেকে পরিচয়পত্রটি দেখতে ও ডাউনলোড করতে পারবেন।'
        },
        n5: {
            title: 'উপজেলা কমিটি গঠনের বিজ্ঞপ্তি',
            category: 'notice',
            org: 'শিক্ষক কর্মচারী ঐক্য জোট (SKO)',
            date: '০১ নভেম্বর, ২০২৬, ১২:৩০ PM',
            tag: 'কমিটি',
            tagClass: 'cyan',
            body: 'ধামরাই উপজেলা কমিটি (২০২৬–২০২৮) গঠনের জন্য আগ্রহী সদস্যদের কাছ থেকে আবেদন আহ্বান করা হচ্ছে। বিস্তারিত জানতে সংশ্লিষ্ট সংগঠনের সঙ্গে যোগাযোগ করুন।'
        },
        n6: {
            title: 'আপনার সেবা আবেদন গৃহীত হয়েছে',
            category: 'application',
            org: 'বাংলাদেশ মাধ্যমিক শিক্ষক সমিতি (BSTA)',
            date: '৩০ অক্টোবর, ২০২৬, ০৫:১০ PM',
            tag: 'সেবা',
            tagClass: 'green',
            body: 'সদস্য সনদ প্রাপ্তির জন্য আপনার আবেদন SRV-2026-0145 সফলভাবে গ্রহণ করা হয়েছে। আবেদনের অগ্রগতি ট্র্যাকিং পেজ থেকে দেখতে পারবেন।'
        },
        n7: {
            title: 'সদস্য তথ্য হালনাগাদ করার অনুরোধ',
            category: 'notice',
            org: 'বাংলাদেশ শিক্ষক সমিতি (BTA)',
            date: '২৯ অক্টোবর, ২০২৬, ১১:১৫ AM',
            tag: 'নির্দেশনা',
            tagClass: 'orange',
            body: 'আপনার সদস্য প্রোফাইলের যোগাযোগের তথ্য ও অন্যান্য বিবরণ যাচাই করে প্রয়োজন হলে হালনাগাদ করুন। সঠিক তথ্য বজায় রাখলে সদস্যসেবা পেতে সুবিধা হবে।'
        },
        n8: {
            title: 'জেলা সমন্বয়কের ব্যক্তিগত বার্তা',
            category: 'message',
            org: 'বাংলাদেশ মাধ্যমিক শিক্ষক সমিতি (BSTA)',
            date: '২৭ অক্টোবর, ২০২৬, ০৩:২০ PM',
            tag: 'বার্তা',
            tagClass: 'orange',
            body: 'আপনার সাম্প্রতিক আবেদন সম্পর্কে কিছু তথ্য জানানো হয়েছে। বিস্তারিত জানতে সেবা আবেদন বিভাগে আপনার আবেদনটি দেখুন।'
        },
        n9: {
            title: 'সদস্য সহায়তা কেন্দ্র থেকে উত্তর',
            category: 'message',
            org: 'শিক্ষক কর্মচারী ঐক্য জোট (SKO)',
            date: '২৫ অক্টোবর, ২০২৬, ১০:১০ AM',
            tag: 'বার্তা',
            tagClass: 'blue',
            body: 'আপনার পাঠানো প্রশ্নের উত্তর প্রদান করা হয়েছে। আরও সহযোগিতার প্রয়োজন হলে সহায়তা কেন্দ্রে যোগাযোগ করুন।'
        }
    };
    const readIds = new Set((store === null || store === void 0 ? void 0 : store.get(readKey, [])) || []);
    const bookmarks = new Set((store === null || store === void 0 ? void 0 : store.get(bookmarkKey, [])) || []);
    items.forEach(item => {
        if (readIds.has(item.dataset.id)) item.dataset.unread = 'false';
        item.classList.toggle('is-unread', item.dataset.unread === 'true');
    });

    function updateBadges() {
        var _window$SKO6, _window$SKO7, _window$SKO8;
        const unread = items.filter(item => item.dataset.unread === 'true').length;
        $$('.badge-dot[data-unread]').forEach(el => {
            var _window$SKO5;
            el.textContent = ((_window$SKO5 = window.SKO) === null || _window$SKO5 === void 0 ? void 0 : _window$SKO5.bnDigits(unread)) || unread;
            el.hidden = unread === 0;
        });
        const unreadCount = $('[data-stat="unread"]');
        if (unreadCount) unreadCount.textContent = `${((_window$SKO6 = window.SKO) === null || _window$SKO6 === void 0 ? void 0 : _window$SKO6.bnDigits(unread)) || unread}টি`;
        const readCount = $('[data-stat="read"]');
        if (readCount) readCount.textContent = `${((_window$SKO7 = window.SKO) === null || _window$SKO7 === void 0 ? void 0 : _window$SKO7.bnDigits(items.length - unread)) || items.length - unread}টি`;
        store === null || store === void 0 || store.set(readKey, [...readIds]);
        if ((_window$SKO8 = window.SKO) !== null && _window$SKO8 !== void 0 && _window$SKO8.refreshUnread) window.SKO.refreshUnread();
    }

    function selectItem(id, markRead = true) {
        const item = items.find(node => node.dataset.id === id);
        if (!item) return;
        selectedId = id;
        items.forEach(node => node.classList.toggle('is-selected', node === item));
        const data = content[id];
        if (!data) return;
        if (markRead && item.dataset.unread === 'true') {
            item.dataset.unread = 'false';
            item.classList.remove('is-unread');
            readIds.add(id);
            updateBadges();
        }
        const title = document.createElement('h3');
        title.textContent = data.title;
        const tag = document.createElement('span');
        tag.className = `nt-tag nt-tag--${data.tagClass}`;
        tag.textContent = data.tag;
        const titleWrap = document.createElement('div');
        titleWrap.className = 'nt-detail__title';
        titleWrap.append(title, tag);
        const seal = document.createElement('span');
        seal.className = 'nt-org-seal';
        seal.innerHTML = '<i class="fa-solid fa-book-open-reader"></i>';
        const orgText = document.createElement('div');
        const org = document.createElement('b');
        org.textContent = data.org;
        const date = document.createElement('small');
        date.textContent = `প্রকাশের তারিখ : ${data.date}`;
        orgText.append(org, date);
        const orgWrap = document.createElement('div');
        orgWrap.className = 'nt-detail__org';
        orgWrap.append(seal, orgText);
        detail.replaceChildren(titleWrap, orgWrap);
        if (data.event) {
            const banner = document.createElement('div');
            banner.className = 'nt-event-banner';
            banner.innerHTML = '<span class="nt-event-logo">BSTA</span><div><b>বার্ষিক সাধারণ সভা</b><strong>(AGM – ২০২৬)</strong><small><i class="fa-regular fa-calendar-days"></i> ২০ ডিসেম্বর, ২০২৬</small><small><i class="fa-solid fa-location-dot"></i> জাতীয় শিক্ষক মিলনায়তন, ঢাকা</small></div><i class="fa-solid fa-building-columns"></i>';
            detail.append(banner);
        }
        const body = document.createElement('div');
        body.className = 'nt-detail__body';
        data.body.split('\n').forEach(line => {
            const p = document.createElement('p');
            p.textContent = line;
            body.append(p);
        });
        detail.append(body);
        const actions = document.createElement('div');
        actions.className = 'nt-detail__actions';
        const download = document.createElement('button');
        download.type = 'button';
        download.className = 'btn btn--outline';
        download.id = 'ntDownload';
        download.innerHTML = '<i class="fa-solid fa-download"></i> বিজ্ঞপ্তি ডাউনলোড';
        const calendar = document.createElement('button');
        calendar.type = 'button';
        calendar.className = 'btn nt-calendar-btn';
        calendar.id = 'ntCalendar';
        calendar.innerHTML = '<i class="fa-regular fa-calendar-days"></i> ক্যালেন্ডারে সংরক্ষণ';
        actions.append(download, calendar);
        detail.append(actions);
        download.addEventListener('click', downloadNotice);
        calendar.addEventListener('click', addCalendar);
        const saved = bookmarks.has(id);
        $('#ntBookmark').classList.toggle('is-saved', saved);
        $('#ntBookmark i').className = saved ? 'fa-solid fa-bookmark' : 'fa-regular fa-bookmark';
        $('#ntBookmark').setAttribute('aria-label', saved ? 'বুকমার্ক সরান' : 'বুকমার্ক করুন');
    }

    function visibleItems() {
        const query = $('#ntSearch').value.trim().toLocaleLowerCase();
        const org = $('#ntOrgFilter').value;
        const category = $('#ntTypeFilter').value;
        return items.filter(item => {
            const isUnread = item.dataset.unread === 'true';
            const matchesTab = activeTab === 'messages' ? item.dataset.category === 'message' : activeTab === 'announcements' ? item.dataset.category === 'notice' || item.dataset.important === 'true' : activeTab === 'read' ? !isUnread : activeTab === 'unread' ? isUnread : true;
            const matchesQuery = !query || item.textContent.toLocaleLowerCase().includes(query);
            const matchesOrg = org === 'all' || item.dataset.org === org;
            const matchesCategory = category === 'all' || (category === 'important' ? item.dataset.important === 'true' : item.dataset.category === category);
            return matchesTab && matchesQuery && matchesOrg && matchesCategory;
        });
    }

    function render() {
        var _window$SKO9, _window$SKO0, _window$SKO1;
        const visible = visibleItems();
        items.forEach(item => {
            item.hidden = !visible.includes(item);
        });
        $('#ntEmpty').hidden = visible.length > 0;
        const pages = Math.max(1, Math.ceil(visible.length / pageSize));
        currentPage = Math.min(currentPage, pages);
        visible.forEach((item, index) => {
            item.hidden = index < (currentPage - 1) * pageSize || index >= currentPage * pageSize;
        });
        const start = visible.length ? (currentPage - 1) * pageSize + 1 : 0;
        const end = Math.min(currentPage * pageSize, visible.length);
        $('#ntResultCount').textContent = `মোট ${((_window$SKO9 = window.SKO) === null || _window$SKO9 === void 0 ? void 0 : _window$SKO9.bnDigits(visible.length)) || visible.length}টি বিজ্ঞপ্তির মধ্যে ${((_window$SKO0 = window.SKO) === null || _window$SKO0 === void 0 ? void 0 : _window$SKO0.bnDigits(start)) || start}–${((_window$SKO1 = window.SKO) === null || _window$SKO1 === void 0 ? void 0 : _window$SKO1.bnDigits(end)) || end} দেখানো হচ্ছে`;
        $$('button[data-page]').forEach(button => {
            const page = button.dataset.page;
            const num = page === 'prev' ? currentPage - 1 : page === 'next' ? currentPage + 1 : Number(page);
            button.hidden = page !== 'prev' && page !== 'next' && num > pages;
            button.disabled = page === 'prev' ? currentPage === 1 : page === 'next' ? currentPage === pages : false;
            button.classList.toggle('is-current', num === currentPage);
        });
    }
    $$('[data-nt-tab]').forEach(button => button.addEventListener('click', () => {
        activeTab = button.dataset.ntTab;
        currentPage = 1;
        $$('[data-nt-tab]').forEach(tab => {
            const active = tab === button;
            tab.classList.toggle('is-active', active);
            tab.setAttribute('aria-pressed', String(active));
        });
        render();
    }));
    ['ntSearch', 'ntOrgFilter', 'ntTypeFilter'].forEach(id => $(`#${id}`).addEventListener(id === 'ntSearch' ? 'input' : 'change', () => {
        currentPage = 1;
        $('#ntClearSearch').hidden = !$('#ntSearch').value;
        render();
    }));
    $('#ntClearSearch').addEventListener('click', () => {
        $('#ntSearch').value = '';
        $('#ntClearSearch').hidden = true;
        currentPage = 1;
        render();
        $('#ntSearch').focus();
    });
    items.forEach(item => item.addEventListener('click', () => selectItem(item.dataset.id)));
    $$('button[data-page]').forEach(button => button.addEventListener('click', () => {
        const value = button.dataset.page;
        currentPage = value === 'prev' ? currentPage - 1 : value === 'next' ? currentPage + 1 : Number(value);
        render();
    }));
    (_$28 = $('[data-mark-all]')) === null || _$28 === void 0 || _$28.addEventListener('click', () => {
        items.forEach(item => {
            item.dataset.unread = 'false';
            item.classList.remove('is-unread');
            readIds.add(item.dataset.id);
        });
        updateBadges();
        render();
        toast('সব বিজ্ঞপ্তি পঠিত হিসেবে চিহ্নিত করা হয়েছে।');
    });
    $('#ntBookmark').addEventListener('click', () => {
        if (bookmarks.has(selectedId)) bookmarks.delete(selectedId);
        else bookmarks.add(selectedId);
        store === null || store === void 0 || store.set(bookmarkKey, [...bookmarks]);
        const saved = bookmarks.has(selectedId);
        $('#ntBookmark').classList.toggle('is-saved', saved);
        $('#ntBookmark i').className = saved ? 'fa-solid fa-bookmark' : 'fa-regular fa-bookmark';
        toast(saved ? 'বিজ্ঞপ্তিটি বুকমার্কে সংরক্ষণ করা হয়েছে।' : 'বুকমার্ক থেকে সরানো হয়েছে।');
    });
    $('#ntShare').addEventListener('click', async() => {
        const data = content[selectedId];
        const shareData = {
            title: data.title,
            text: data.body,
            url: location.href.split('#')[0] + '#' + selectedId
        };
        try {
            var _navigator$clipboard2;
            if (navigator.share) await navigator.share(shareData);
            else if ((_navigator$clipboard2 = navigator.clipboard) !== null && _navigator$clipboard2 !== void 0 && _navigator$clipboard2.writeText) {
                await navigator.clipboard.writeText(shareData.url);
                toast('বিজ্ঞপ্তির লিংক কপি করা হয়েছে।');
            } else toast('এই ব্রাউজারে শেয়ার সুবিধা পাওয়া যাচ্ছে না।', 'error');
        } catch (error) {
            if (error.name !== 'AbortError') toast('শেয়ার করা যায়নি।', 'error');
        }
    });

    function downloadNotice() {
        const data = content[selectedId];
        const text = `${data.title}\n${data.org}\n${data.date}\n\n${data.body}\n\nSKO সদস্য পোর্টাল`;
        const blob = new Blob([text], {
            type: 'text/plain;charset=utf-8'
        });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `notification-${selectedId}.txt`;
        a.click();
        URL.revokeObjectURL(url);
        toast('বিজ্ঞপ্তির কপি ডাউনলোড হয়েছে।');
    }

    function addCalendar() {
        const data = content[selectedId];
        if (!data.event) {
            toast('এই বিজ্ঞপ্তির জন্য নির্দিষ্ট ইভেন্ট তারিখ নেই।', 'error');
            return;
        }
        const ics = ['BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//SKO Member Portal//Notifications//BN', 'BEGIN:VEVENT', 'UID:sko-agm-2026@member-portal', 'DTSTAMP:20260101T000000Z', 'DTSTART:20261220T040000Z', 'DTEND:20261220T070000Z', 'SUMMARY:বার্ষিক সাধারণ সভা (AGM – ২০২৬)', 'LOCATION:জাতীয় শিক্ষক মিলনায়তন\, ঢাকা', 'DESCRIPTION:BSTA-এর বার্ষিক সাধারণ সভা', 'END:VEVENT', 'END:VCALENDAR'].join('\r\n');
        const url = URL.createObjectURL(new Blob([ics], {
            type: 'text/calendar;charset=utf-8'
        }));
        const a = document.createElement('a');
        a.href = url;
        a.download = 'SKO-AGM-2026.ics';
        a.click();
        URL.revokeObjectURL(url);
        toast('ক্যালেন্ডার ইভেন্ট ডাউনলোড হয়েছে।');
    }
    const prefs = (store === null || store === void 0 ? void 0 : store.get(prefKey, {})) || {};
    $$('[data-pref]').forEach(input => {
        if (Object.hasOwn(prefs, input.dataset.pref)) input.checked = !!prefs[input.dataset.pref];
    });
    $('#ntSavePrefs').addEventListener('click', () => {
        const values = {};
        $$('[data-pref]').forEach(input => values[input.dataset.pref] = input.checked);
        store === null || store === void 0 || store.set(prefKey, values);
        toast('নোটিফিকেশন সেটিংস সংরক্ষণ করা হয়েছে।');
    });
    updateBadges();
    selectItem('n1', false);
    render();
})();

/* SKO Account Settings & Security — page interactions */
((_$29, _$30, _$31, _$32, _$36, _$39, _$40, _$41, _$42) => {
    'use strict';

    const {
        $,
        $$
    } = window.SKO;
    const toast = window.SKO.toast;

    // Accessible tab navigation.
    const tabs = $$('[data-security-tab]');
    const panes = $$('[data-security-pane]');
    const activateTab = (key, focus = false) => {
        tabs.forEach(tab => {
            const active = tab.dataset.securityTab === key;
            tab.classList.toggle('is-active', active);
            tab.setAttribute('aria-selected', String(active));
            tab.tabIndex = active ? 0 : -1;
            if (active && focus) tab.focus();
        });
        panes.forEach(pane => {
            const active = pane.dataset.securityPane === key;
            pane.hidden = !active;
            pane.classList.toggle('is-active', active);
        });
    };
    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => activateTab(tab.dataset.securityTab));
        tab.addEventListener('keydown', event => {
            if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
            event.preventDefault();
            const next = event.key === 'Home' ? 0 : event.key === 'End' ? tabs.length - 1 : event.key === 'ArrowRight' ? (index + 1) % tabs.length : (index - 1 + tabs.length) % tabs.length;
            activateTab(tabs[next].dataset.securityTab, true);
        });
    });
    $$('[data-security-go]').forEach(button => button.addEventListener('click', () => activateTab(button.dataset.securityGo)));

    // Profile image preview (local preview only).
    (_$29 = $('#avatarUpload')) === null || _$29 === void 0 || _$29.addEventListener('change', event => {
        var _event$target$files;
        const file = (_event$target$files = event.target.files) === null || _event$target$files === void 0 ? void 0 : _event$target$files[0];
        if (!file) return;
        if (!['image/jpeg', 'image/png'].includes(file.type) || file.size > 2 * 1024 * 1024) {
            event.target.value = '';
            toast('JPG বা PNG ছবি দিন; সর্বোচ্চ ফাইল সাইজ ২ MB।', 'error');
            return;
        }
        const reader = new FileReader();
        reader.onload = () => {
            $('#securityAvatar').src = reader.result;
        };
        reader.readAsDataURL(file);
    });

    // Password strength indicator.
    (_$30 = $('#securityNewPassword')) === null || _$30 === void 0 || _$30.addEventListener('input', event => {
        const value = event.target.value;
        const score = value ? [value.length >= 8, /[a-z]/.test(value) && /[A-Z]/.test(value), /\d/.test(value), /[^A-Za-z0-9]/.test(value)].filter(Boolean).length : 0;
        $$('#securityStrength > span').forEach((bar, index) => bar.classList.toggle('is-on', index < score));
        const label = $('#securityStrength small');
        if (label) label.textContent = ['পাসওয়ার্ডের শক্তি', 'দুর্বল', 'মোটামুটি', 'ভালো', 'শক্তিশালী'][score];
    });

    // Save profile demo: validate the two profile/address forms.
    (_$31 = $('#securitySaveProfile')) === null || _$31 === void 0 || _$31.addEventListener('click', () => {
        const forms = [$('#personalInfoForm'), $('#addressForm')];
        let valid = true;
        forms.forEach(form => {
            if (!form) return;
            [...form.querySelectorAll('[required]')].forEach(field => {
                const ok = field.value.trim().length > 0 && (field.type !== 'email' || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value));
                field.setAttribute('aria-invalid', String(!ok));
                field.classList.toggle('is-invalid', !ok);
                if (!ok) valid = false;
            });
        });
        if (!valid) {
            toast('আবশ্যক তথ্যগুলো সঠিকভাবে পূরণ করুন।', 'error');
            return;
        }
        toast('তথ্য যাচাই সম্পন্ন। সার্ভার সংযোগ যুক্ত হলে পরিবর্তন সংরক্ষিত হবে।');
    });
    (_$32 = $('#securityReset')) === null || _$32 === void 0 || _$32.addEventListener('click', () => {
        var _$33, _$34, _$35;
        (_$33 = $('#personalInfoForm')) === null || _$33 === void 0 || _$33.reset();
        (_$34 = $('#addressForm')) === null || _$34 === void 0 || _$34.reset();
        (_$35 = $('#securityAvatar')) === null || _$35 === void 0 || _$35.setAttribute('src', 'assets/images/member-avatar.jpg');
        $('#avatarUpload').value = '';
        $$('.is-invalid').forEach(el => {
            el.classList.remove('is-invalid');
            el.setAttribute('aria-invalid', 'false');
        });
        toast('ফর্মের নমুনা তথ্য পূর্বাবস্থায় ফিরিয়ে আনা হয়েছে।');
    });

    // Password change demo validation. No plaintext password is stored.
    (_$36 = $('#securityPasswordForm')) === null || _$36 === void 0 || _$36.addEventListener('submit', event => {
        event.preventDefault();
        const current = $('#securityCurrentPassword');
        const next = $('#securityNewPassword');
        const confirm = $('#securityConfirmPassword');
        [current, next, confirm].forEach(el => el.setAttribute('aria-invalid', String(!el.value)));
        if (!current.value || !next.value || !confirm.value) {
            toast('সব পাসওয়ার্ডের ঘর পূরণ করুন।', 'error');
            return;
        }
        if (next.value.length < 8) {
            next.focus();
            toast('নতুন পাসওয়ার্ড কমপক্ষে ৮ অক্ষরের হতে হবে।', 'error');
            return;
        }
        if (next.value !== confirm.value) {
            confirm.focus();
            confirm.setAttribute('aria-invalid', 'true');
            toast('নতুন পাসওয়ার্ড দুটি মিলছে না।', 'error');
            return;
        }
        if (current.value === next.value) {
            toast('নতুন পাসওয়ার্ডটি বর্তমান পাসওয়ার্ড থেকে আলাদা হতে হবে।', 'error');
            return;
        }
        event.target.reset();
        $$('#securityStrength > span').forEach(bar => bar.classList.remove('is-on'));
        $('#securityStrength small').textContent = 'পাসওয়ার্ডের শক্তি';
        toast('তথ্য যাচাই হয়েছে। প্রকৃত পাসওয়ার্ড পরিবর্তনের জন্য নিরাপদ সার্ভার API প্রয়োজন।');
    });

    // Sync the two 2FA controls and selected method.
    const toggles = [$('#twoFactorEnabled'), $('#twoFactorEnabledAlt')].filter(Boolean);
    const radios = $$('input[name="twoFactorMethod"], input[name="twoFactorMethodAlt"]');
    const selectedMethod = () => {
        var _$37, _$38;
        return ((_$37 = $('input[name="twoFactorMethod"]:checked')) === null || _$37 === void 0 ? void 0 : _$37.value) || ((_$38 = $('input[name="twoFactorMethodAlt"]:checked')) === null || _$38 === void 0 ? void 0 : _$38.value) || 'sms';
    };
    const sync2FA = () => {
        var _toggles$0$checked, _toggles$;
        const enabled = (_toggles$0$checked = (_toggles$ = toggles[0]) === null || _toggles$ === void 0 ? void 0 : _toggles$.checked) !== null && _toggles$0$checked !== void 0 ? _toggles$0$checked : true;
        toggles.forEach(toggle => {
            toggle.checked = enabled;
        });
        radios.forEach(radio => {
            radio.disabled = !enabled;
        });
        ['#securityMethods', '#securityMethodsAlt'].forEach(selector => {
            const wrap = $(selector);
            if (!wrap) return;
            wrap.classList.toggle('is-disabled', !enabled);
            $$('label.security-method', wrap).forEach(label => {
                const radio = $('input[type="radio"]', label);
                label.classList.toggle('is-selected', Boolean(radio === null || radio === void 0 ? void 0 : radio.checked));
            });
        });
        const methodNames = {
            sms: 'SMS কোড',
            authenticator: 'Authenticator App',
            email: 'ইমেইল কোড'
        };
        const status = $('#twoFactorStatus');
        const badge = $('#twoFactorBadge');
        if (status) status.textContent = enabled ? `${methodNames[selectedMethod()]} এর মাধ্যমে সক্রিয়` : 'দুই-ধাপ যাচাইকরণ বন্ধ';
        if (badge) {
            badge.textContent = enabled ? 'চালু' : 'বন্ধ';
            badge.className = enabled ? 'pill pill--success' : 'pill pill--neutral';
        }
    };
    toggles.forEach(toggle => toggle.addEventListener('change', sync2FA));
    radios.forEach(radio => radio.addEventListener('change', () => {
        const sameValue = radio.value;
        radios.forEach(other => {
            other.checked = other.value === sameValue;
        });
        sync2FA();
    }));
    const save2FA = () => {
        sync2FA();
        toast('নিরাপত্তা পছন্দ নির্বাচন করা হয়েছে। কার্যকর করতে সার্ভার-সাইড 2FA সংযোগ প্রয়োজন।');
    };
    (_$39 = $('#saveTwoFactor')) === null || _$39 === void 0 || _$39.addEventListener('click', save2FA);
    (_$40 = $('#saveTwoFactorAlt')) === null || _$40 === void 0 || _$40.addEventListener('click', save2FA);
    sync2FA();

    // Demo session revocation.
    $$('[data-revoke-session]').forEach(button => button.addEventListener('click', () => {
        const row = button.closest('[data-session]');
        if (!row) return;
        row.classList.add('is-revoked');
        const badge = row.querySelector('.pill');
        if (badge) {
            badge.textContent = 'বন্ধ করার অনুরোধ';
            badge.className = 'pill pill--neutral';
        }
        toast('ডেমো: সেশন বন্ধের অনুরোধ দেখানো হয়েছে। প্রকৃত সেশন বাতিল সার্ভার API-তে করতে হবে।');
    }));
    const signOutAll = () => {
        const others = $$('[data-session]:not([data-session="current"])');
        others.forEach(row => {
            row.classList.add('is-revoked');
            const badge = row.querySelector('.pill');
            if (badge) {
                badge.textContent = 'বন্ধের অনুরোধ';
                badge.className = 'pill pill--neutral';
            }
        });
        toast('ডেমো: অন্য ডিভাইসগুলোর সেশন বন্ধের অনুরোধ দেখানো হয়েছে।');
    };
    (_$41 = $('#securitySignOutAll')) === null || _$41 === void 0 || _$41.addEventListener('click', signOutAll);
    (_$42 = $('#securitySignOutAllAlt')) === null || _$42 === void 0 || _$42.addEventListener('click', signOutAll);
    activateTab('profile');
})();

/* SKO Services — category filter, catalog selection, attachments (drag & drop), progress and submission */
(() => {
    'use strict';

    const {
        $,
        $$
    } = window.SKO;
    const form = $('#serviceApplicationForm');
    if (!form) return;
    const bn = window.SKO.bnDigits;
    const type = $('#serviceType');
    const org = $('#serviceOrg');
    const subject = $('#serviceSubject');
    const details = $('#serviceDetails');
    const track = $('#svcCatalogTrack');
    const viewport = $('#svcCatalogViewport');
    const fileInput = $('#serviceFiles');
    const fileList = $('#serviceFileList');
    const dropzone = $('.svc-dropzone', form);
    const recent = $('#serviceRecentList');
    const submitBtn = $('button[type="submit"]', form);
    const tiles = $$('.svc-tile');
    const steps = $$('.svc-progress li');
    const navBtns = $$('[data-service-scroll]');
    const draftKey = 'sko-service-application-draft-v2';
    const FIELDS = ['type', 'org', 'subject', 'detail'];
    const MAX_FILES = 5;
    const MAX_BYTES = 5 * 1024 * 1024;
    const MIME = {
        pdf: 'application/pdf',
        jpg: 'image/jpeg',
        jpeg: 'image/jpeg',
        png: 'image/png'
    };
    const MONTHS = ['জানু', 'ফেব্রু', 'মার্চ', 'এপ্রি', 'মে', 'জুন', 'জুলাই', 'আগ', 'সেপ্টে', 'অক্টো', 'নভে', 'ডিসে'];
    const reduceMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const behavior = reduceMotion ? 'auto' : 'smooth';
    const toast = (msg, kind) => {
        var _window$SKO10, _window$SKO10$toast;
        return (_window$SKO10 = window.SKO) === null || _window$SKO10 === void 0 || (_window$SKO10$toast = _window$SKO10.toast) === null || _window$SKO10$toast === void 0 ? void 0 : _window$SKO10$toast.call(_window$SKO10, msg, kind);
    };
    let attachments = [];
    let submitting = false;
    const touched = {
        subject: false,
        detail: false
    };

    /* ---------- helpers ---------- */
    const orgShort = () => (org.value.match(/\(([^)]+)\)/) || [, org.value])[1];
    const subjectFor = name => `${name}-এর জন্য আবেদন`;
    const detailFor = name => `আমি ${orgShort()}-এর একজন সদস্য। "${name}" সেবার জন্য আবেদন করছি। অনুগ্রহ করে প্রয়োজনীয় ব্যবস্থা গ্রহণ করার অনুরোধ জানাচ্ছি।`;
    const fire = el => el.dispatchEvent(new Event('input', {
        bubbles: true
    })); // clears stale validation errors
    const fmtSize = bytes => bytes >= 1048576 ? `${bn((bytes / 1048576).toFixed(1))} MB` : `${bn(Math.max(1, Math.round(bytes / 1024)))} KB`;
    const mimeOf = file => file.type || MIME[(file.name.split('.').pop() || '').toLowerCase()] || '';

    /* ---------- progress steps ---------- */
    function setStep(n) {
        steps.forEach((li, i) => {
            li.classList.toggle('is-done', i < n - 1);
            li.classList.toggle('is-current', i === n - 1);
            if (i === n - 1) li.setAttribute('aria-current', 'step');
            else li.removeAttribute('aria-current');
        });
    }

    /* ---------- service selection ---------- */
    function syncTiles() {
        tiles.forEach(tile => {
            const btn = $('button', tile);
            const picked = (btn === null || btn === void 0 ? void 0 : btn.dataset.servicePick) === type.value;
            tile.classList.toggle('is-picked', picked);
            btn === null || btn === void 0 || btn.setAttribute('aria-pressed', String(picked));
        });
    }

    function applyService(name) {
        type.value = name;
        if (type.value !== name) return false; // not an available option
        if (!touched.subject) {
            subject.value = subjectFor(name);
            fire(subject);
        }
        if (!touched.detail) {
            details.value = detailFor(name);
            fire(details);
        }
        syncTiles();
        form.dataset.dirty = 'true';
        return true;
    }
    $$('[data-service-pick]').forEach(button => button.addEventListener('click', () => {
        if (!applyService(button.dataset.servicePick)) return;
        $('.svc-form-panel').scrollIntoView({
            behavior,
            block: 'start'
        });
        // only focus on devices with a real pointer, so phones don't pop the keyboard open
        if (matchMedia('(hover: hover)').matches) subject.focus({
            preventScroll: true
        });
        toast(`"${type.value}" নির্বাচিত হয়েছে`);
    }));
    type.addEventListener('change', () => applyService(type.value));
    org.addEventListener('change', () => {
        if (!touched.detail) {
            details.value = detailFor(type.value);
            fire(details);
        }
    });
    subject.addEventListener('input', e => {
        if (e.isTrusted) touched.subject = true;
    });
    details.addEventListener('input', e => {
        if (e.isTrusted) touched.detail = true;
    });

    /* ---------- category filter (counts are computed, never hard-coded) ---------- */
    const catButtons = $$('[data-service-category]');
    catButtons.forEach(btn => {
        const key = btn.dataset.serviceCategory;
        const n = key === 'all' ? tiles.length : tiles.filter(t => t.dataset.serviceKind === key).length;
        const label = $('small', btn);
        if (label) label.textContent = `(${bn(n)})`;
    });
    catButtons.forEach(button => button.addEventListener('click', () => {
        catButtons.forEach(item => {
            const active = item === button;
            item.classList.toggle('is-active', active);
            item.setAttribute('aria-pressed', String(active));
        });
        let visible = 0;
        tiles.forEach(tile => {
            const show = button.dataset.serviceCategory === 'all' || tile.dataset.serviceKind === button.dataset.serviceCategory;
            tile.hidden = !show;
            if (show) visible++;
        });
        $('#svcCatalogCount').textContent = `${bn(visible)}টি সেবা দেখানো হচ্ছে`;
        track.scrollTo({
            left: 0,
            behavior
        });
        requestAnimationFrame(updateNav);
        button.scrollIntoView({
            inline: 'center',
            block: 'nearest',
            behavior
        }); // keep chip visible on phones
    }));

    /* ---------- carousel arrows ---------- */
    function updateNav() {
        const max = track.scrollWidth - track.clientWidth;
        viewport.classList.toggle('has-overflow', max > 4);
        navBtns.forEach(btn => {
            const dir = Number(btn.dataset.serviceScroll);
            btn.disabled = dir < 0 ? track.scrollLeft <= 2 : track.scrollLeft >= max - 2;
        });
    }
    navBtns.forEach(button => button.addEventListener('click', () => {
        track.scrollBy({
            left: Number(button.dataset.serviceScroll) * Math.max(220, track.clientWidth * .8),
            behavior
        });
    }));
    let raf = 0;
    track.addEventListener('scroll', () => {
        cancelAnimationFrame(raf);
        raf = requestAnimationFrame(updateNav);
    }, {
        passive: true
    });
    addEventListener('resize', updateNav);
    track.addEventListener('keydown', e => {
        if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
            const dir = e.key === 'ArrowRight' === (getComputedStyle(track).direction !== 'rtl') ? 1 : -1;
            track.scrollBy({
                left: dir * 220,
                behavior
            });
        }
    });

    /* ---------- attachments ---------- */
    function renderFiles() {
        fileList.replaceChildren();
        if (!attachments.length) {
            const empty = document.createElement('div');
            empty.className = 'svc-file-placeholder';
            empty.innerHTML = '<i class="fa-regular fa-file-lines"></i><span>এখনো কোনো ফাইল যুক্ত করা হয়নি</span>';
            fileList.append(empty);
            return;
        }
        attachments.forEach((file, index) => {
            const isPdf = mimeOf(file) === 'application/pdf';
            const row = document.createElement('div');
            row.className = `svc-file-item ${isPdf ? 'is-pdf' : 'is-img'}`;
            const icon = document.createElement('i');
            icon.className = isPdf ? 'fa-regular fa-file-pdf' : 'fa-regular fa-file-image';
            const name = document.createElement('span');
            name.textContent = file.name;
            const size = document.createElement('small');
            size.textContent = `(${fmtSize(file.size)})`;
            const remove = document.createElement('button');
            remove.type = 'button';
            remove.setAttribute('aria-label', `${file.name} সরান`);
            remove.innerHTML = '<i class="fa-regular fa-trash-can"></i>';
            remove.addEventListener('click', () => {
                attachments.splice(index, 1);
                renderFiles();
                form.dataset.dirty = 'true';
            });
            row.append(icon, name, size, remove);
            fileList.append(row);
        });
    }

    function addFiles(list) {
        const allowed = Object.values(MIME);
        [...list].forEach(file => {
            if (attachments.length >= MAX_FILES) {
                toast(`সর্বোচ্চ ${bn(MAX_FILES)}টি ফাইল যুক্ত করা যাবে`, 'error');
            } else if (!allowed.includes(mimeOf(file))) {
                toast(`${file.name}: শুধু PDF, JPG অথবা PNG ফাইল যুক্ত করা যাবে`, 'error');
            } else if (file.size > MAX_BYTES) {
                toast(`${file.name}: ফাইলের আকার ৫ MB-এর বেশি`, 'error');
            } else if (!attachments.some(item => item.name === file.name && item.size === file.size)) {
                attachments.push(file);
            }
        });
        renderFiles();
        form.dataset.dirty = 'true';
    }
    fileInput.addEventListener('change', () => {
        addFiles(fileInput.files);
        fileInput.value = '';
    });

    // drag & drop (the label promised it, but nothing handled it before)
    ['dragenter', 'dragover'].forEach(evt => dropzone.addEventListener(evt, e => {
        e.preventDefault();
        dropzone.classList.add('is-dragover');
    }));
    ['dragleave', 'dragend'].forEach(evt => dropzone.addEventListener(evt, () => dropzone.classList.remove('is-dragover')));
    dropzone.addEventListener('drop', e => {
        var _e$dataTransfer;
        e.preventDefault();
        dropzone.classList.remove('is-dragover');
        if ((_e$dataTransfer = e.dataTransfer) !== null && _e$dataTransfer !== void 0 && (_e$dataTransfer = _e$dataTransfer.files) !== null && _e$dataTransfer !== void 0 && _e$dataTransfer.length) addFiles(e.dataTransfer.files);
    });
    // a file dropped beside the zone must not navigate the browser away from the form
    ['dragover', 'drop'].forEach(evt => addEventListener(evt, e => {
        var _e$dataTransfer2;
        if ((_e$dataTransfer2 = e.dataTransfer) !== null && _e$dataTransfer2 !== void 0 && (_e$dataTransfer2 = _e$dataTransfer2.types) !== null && _e$dataTransfer2 !== void 0 && _e$dataTransfer2.includes('Files')) e.preventDefault();
    }));

    /* ---------- draft ---------- */
    $('#saveServiceDraft').addEventListener('click', () => {
        const draft = Object.fromEntries(FIELDS.map(name => [name, form.elements[name].value]));
        try {
            localStorage.setItem(draftKey, JSON.stringify(draft));
            toast('আবেদনের খসড়া সংরক্ষণ করা হয়েছে');
            form.dataset.dirty = 'false';
        } catch {
            toast('খসড়া সংরক্ষণ করা যায়নি', 'error');
        }
    });
    try {
        const saved = JSON.parse(localStorage.getItem(draftKey) || 'null');
        if (saved) {
            FIELDS.forEach(name => {
                if (saved[name] != null && form.elements[name]) form.elements[name].value = saved[name];
            });
            touched.subject = touched.detail = true;
        }
    } catch { /* Ignore unavailable or invalid local draft. */ }

    /* ---------- reset ---------- */
    form.addEventListener('reset', () => {
        attachments = [];
        touched.subject = touched.detail = false;
        setTimeout(() => {
            renderFiles();
            syncTiles();
            setStep(1);
        }, 0);
    });

    // editing again after a submission starts a fresh application
    form.addEventListener('input', e => {
        if (e.isTrusted && !submitting && !steps[0].classList.contains('is-current')) setStep(1);
    });

    /* ---------- submit ---------- */
    form.addEventListener('sko:valid', event => {
        event.preventDefault();
        if (submitting) return;
        submitting = true;
        const idleHtml = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.setAttribute('aria-busy', 'true');
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> জমা হচ্ছে…';
        const snapshot = {
            service: type.value,
            org: orgShort()
        };
        setTimeout(() => {
            var _$44;
            const now = new Date();
            const last = Math.max(0, ...$$('.svc-recent-item__main small', recent).map(el => Number((el.textContent.match(/SRV-\d{4}-(\d+)/) || [])[1]) || 0));
            const id = `SRV-${now.getFullYear()}-${String(last + 1).padStart(4, '0')}`;
            const tile = tiles.find(t => {
                var _$43;
                return ((_$43 = $('button', t)) === null || _$43 === void 0 ? void 0 : _$43.dataset.servicePick) === snapshot.service;
            });
            const tone = ((tile === null || tile === void 0 ? void 0 : tile.className.match(/svc-tile--(\w+)/)) || [, 'blue'])[1];
            const item = document.createElement('article');
            item.className = 'svc-recent-item is-new';
            const icon = document.createElement('i');
            icon.className = `${((_$44 = $('i', tile)) === null || _$44 === void 0 ? void 0 : _$44.className) || 'fa-regular fa-file-lines'} svc-recent-icon svc-recent-icon--${tone}`;
            const main = document.createElement('div');
            main.className = 'svc-recent-item__main';
            const title = document.createElement('b');
            title.textContent = snapshot.service;
            const meta = document.createElement('small');
            meta.textContent = `${snapshot.org} · আবেদন নং: ${id}`;
            main.append(title, meta);
            const date = document.createElement('time');
            date.dateTime = now.toISOString().slice(0, 10);
            date.textContent = `${bn(String(now.getDate()).padStart(2, '0'))} ${MONTHS[now.getMonth()]}, ${bn(now.getFullYear())}`;
            const status = document.createElement('span');
            status.className = 'svc-status svc-status--submitted';
            status.textContent = 'জমা হয়েছে';
            const action = document.createElement('a');
            action.className = 'svc-recent-action';
            action.href = 'tracking.html';
            action.setAttribute('aria-label', 'আবেদনের অবস্থা দেখুন');
            action.innerHTML = '<i class="fa-regular fa-eye"></i>';
            item.append(icon, main, date, status, action);
            recent.prepend(item);
            while (recent.children.length > 5) recent.lastElementChild.remove();
            form.reset();
            form.dataset.dirty = 'false';
            try {
                localStorage.removeItem(draftKey);
            } catch { /* Ignore storage errors. */ }
            setTimeout(() => setStep(2), 0); // runs after the reset handler's own step reset
            toast(`আপনার আবেদন জমা হয়েছে। আবেদন নম্বর: ${id}`);
            submitBtn.disabled = false;
            submitBtn.removeAttribute('aria-busy');
            submitBtn.innerHTML = idleHtml;
            submitting = false;
            $('.svc-progress-panel').scrollIntoView({
                behavior,
                block: 'nearest'
            });
        }, 700);
    });

    /* ---------- init ---------- */
    syncTiles();
    renderFiles();
    updateNav();
    setStep(1);
})();

/* SKO Membership Application Tracking — interactions */
((_$45, _$46) => {
        'use strict';

        const {
            $,
            $$
        } = window.SKO;
        const table = $('#trackingTable');
        if (!table) return;
        const rows = $$('tbody tr[data-id]', table);
        const search = $('#trackingSearch');
        const orgFilter = $('#trackingOrg');
        const typeFilter = $('#trackingType');
        const statusFilter = $('#trackingStatus');
        const pageSize = $('#trackingPageSize');
        const resultCount = $('#trackingResultCount');
        const pageNumber = $('#trackingPageNumber');
        const prev = $('#trackingPrev');
        const next = $('#trackingNext');
        const empty = $('#trackingEmpty');
        let page = 1;
        let selected = rows.find(row => row.dataset.id === 'SKO-APP-2026-0147') || rows[0];
        const bn = value => String(value).replace(/\d/g, digit => '০১২৩৪৫৬৭৮৯' [digit]);
        const statusText = {
            review: 'পর্যালোচনাধীন',
            approved: 'অনুমোদিত',
            revision: 'সংশোধন প্রয়োজন',
            rejected: 'বাতিল',
            processing: 'প্রক্রিয়াধীন'
        };
        const visibleRows = () => rows.filter(row => {
            const query = ((search === null || search === void 0 ? void 0 : search.value) || '').trim().toLocaleLowerCase('bn');
            const haystack = `${row.dataset.id} ${row.dataset.org} ${row.dataset.type} ${row.dataset.desc}`.toLocaleLowerCase('bn');
            return (!query || haystack.includes(query)) && (!(orgFilter !== null && orgFilter !== void 0 && orgFilter.value) || row.dataset.org === orgFilter.value) && (!(typeFilter !== null && typeFilter !== void 0 && typeFilter.value) || row.dataset.type.includes(typeFilter.value)) && (!(statusFilter !== null && statusFilter !== void 0 && statusFilter.value) || row.dataset.status === statusFilter.value);
        });

        function updateStats() {
            const counts = rows.reduce((result, row) => {
                result.total += 1;
                result[row.dataset.status] = (result[row.dataset.status] || 0) + 1;
                return result;
            }, {
                total: 0
            });
            Object.entries(counts).forEach(([key, value]) => {
                const node = $(`[data-stat="${key}"]`);
                if (node) node.textContent = `${bn(value)}টি`;
            });
        }

        function render() {
            const filtered = visibleRows();
            const size = Math.max(1, Number((pageSize === null || pageSize === void 0 ? void 0 : pageSize.value) || 5));
            const pages = Math.max(1, Math.ceil(filtered.length / size));
            page = Math.min(page, pages);
            const first = (page - 1) * size;
            const pageRows = new Set(filtered.slice(first, first + size));
            rows.forEach(row => {
                row.hidden = !pageRows.has(row);
                row.classList.toggle('is-selected', row === selected);
            });
            if (empty) empty.hidden = filtered.length !== 0;
            table.hidden = filtered.length === 0;
            if (resultCount) {
                resultCount.textContent = filtered.length ? `${bn(filtered.length)}টি আবেদনের মধ্যে ${bn(Math.min(size, filtered.length - first))}টি দেখানো হচ্ছে` : 'কোনো আবেদন পাওয়া যায়নি';
            }
            if (pageNumber) pageNumber.textContent = `${bn(page)} / ${bn(pages)}`;
            if (prev) prev.disabled = page <= 1;
            if (next) next.disabled = page >= pages;
        }

        function selectRow(row) {
            var _processing$review$re;
            if (!row) return;
            selected = row;
            const d = row.dataset;
            const set = (selector, value) => {
                const node = $(selector);
                if (node) node.textContent = value || '—';
            };
            set('[data-selected-id]', d.id);
            set('[data-selected-org]', `${d.org === 'BSTA' ? 'বাংলাদেশ মাধ্যমিক শিক্ষক সমিতি (BSTA)' : d.org}`);
            set('[data-selected-org-short]', d.org);
            set('[data-selected-type]', d.desc || d.type);
            set('[data-selected-member]', d.member);
            set('[data-selected-member-short]', d.member);
            set('[data-selected-date]', bnDate(d.date));
            set('[data-selected-date-short]', bnDate(d.date));
            set('[data-selected-due]', d.due);
            const status = statusText[d.status] || 'প্রক্রিয়াধীন';
            set('[data-selected-status]', status);
            set('[data-selected-status-short]', status);
            const pillClass = {
                approved: 'pill pill--success',
                review: 'pill pill--info',
                revision: 'pill pill--warning',
                rejected: 'pill pill--danger',
                processing: 'pill pill--neutral'
            }[d.status];
            ['[data-selected-status]', '[data-selected-status-short]'].forEach(selector => {
                const node = $(selector);
                if (node) node.className = pillClass;
            });
            const progress = $$('.tracking-progress li');
            const currentStep = (_processing$review$re = {
                processing: 0,
                review: 2,
                revision: 2,
                approved: 4,
                rejected: 3
            }[d.status]) !== null && _processing$review$re !== void 0 ? _processing$review$re : 1;
            progress.forEach((item, index) => {
                item.classList.toggle('is-done', index < currentStep || d.status === 'approved');
                item.classList.toggle('is-current', index === currentStep && d.status !== 'approved' && d.status !== 'rejected');
                const small = $('small', item);
                if (small && index === currentStep) small.textContent = d.status === 'approved' ? 'সম্পন্ন' : d.status === 'rejected' ? 'বাতিল' : 'চলমান';
                if (small && index > currentStep) small.textContent = 'অপেক্ষমাণ';
            });
            render();
        }

        function bnDate(iso) {
            if (!iso) return '—';
            const [year, month, day] = iso.split('-').map(Number);
            const months = ['জানুয়ারি', 'ফেব্রুয়ারি', 'মার্চ', 'এপ্রিল', 'মে', 'জুন', 'জুলাই', 'আগস্ট', 'সেপ্টেম্বর', 'অক্টোবর', 'নভেম্বর', 'ডিসেম্বর'];
            return `${bn(day)} ${months[month - 1]}, ${bn(year)}`;
        }

        function details(row = selected) {
            var _window$SKO11, _window$SKO12;
            if (!row) return;
            const d = row.dataset;
            const pairs = [
                ['আবেদন নম্বর', d.id],
                ['সংগঠন', d.org],
                ['আবেদনের ধরন', d.desc || d.type],
                ['আবেদনের তারিখ', bnDate(d.date)],
                ['সদস্যের ধরন', d.member],
                ['বর্তমান অবস্থা', statusText[d.status]],
                ['বর্তমান ধাপ', d.stage],
                ['প্রত্যাশিত নিষ্পত্তি', d.due]
            ];
            if ((_window$SKO11 = window.SKO) !== null && _window$SKO11 !== void 0 && _window$SKO11.modal && (_window$SKO12 = window.SKO) !== null && _window$SKO12 !== void 0 && _window$SKO12.infoList) {
                window.SKO.modal({
                    title: 'আবেদনের বিস্তারিত',
                    body: window.SKO.infoList(pairs),
                    confirmLabel: 'ঠিক আছে',
                    hideCancel: true
                });
                return;
            }
            window.alert(pairs.map(([key, value]) => `${key}: ${value}`).join('\n'));
        }

        function printApplication(row = selected) {
            if (!row) return;
            const d = row.dataset;
            const escape = value => String(value || '—').replace(/[&<>"']/g, char => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            })[char]);
            const popup = window.open('', '_blank', 'width=760,height=800');
            if (!popup) {
                var _window$SKO13, _window$SKO13$toast;
                (_window$SKO13 = window.SKO) === null || _window$SKO13 === void 0 || (_window$SKO13$toast = _window$SKO13.toast) === null || _window$SKO13$toast === void 0 || _window$SKO13$toast.call(_window$SKO13, 'পপ-আপ অনুমোদন করে আবার চেষ্টা করুন।', 'error');
                return;
            }
            const pairs = [
                ['আবেদন নম্বর', d.id],
                ['আবেদনকারী', 'মোঃ রফিকুল ইসলাম'],
                ['SKO ID', 'SKO-102458'],
                ['সংগঠন', d.org],
                ['আবেদনের ধরন', d.desc || d.type],
                ['সদস্যের ধরন', d.member],
                ['আবেদনের তারিখ', bnDate(d.date)],
                ['বর্তমান অবস্থা', statusText[d.status]],
                ['বর্তমান ধাপ', d.stage]
            ];
            popup.document.write(`<!doctype html><html lang="bn"><head><meta charset="utf-8"><title>আবেদন ${escape(d.id)}</title><style>
      @font-face{font-family:BN;src:url('../assets/fonts/NotoSansBengali.woff2')}*{box-sizing:border-box}
      body{font-family:BN,'Noto Sans Bengali',sans-serif;color:#172642;margin:32px;line-height:1.7}
      header{border-bottom:3px solid #0b4ac5;padding-bottom:14px;margin-bottom:24px}
      h1{font-size:22px;color:#092f9c;margin:0 0 4px}p{margin:0;color:#5d6b80;font-size:13px}
      table{width:100%;border-collapse:collapse}td{padding:12px;border:1px solid #dce5f2;font-size:13px}
      td:first-child{width:38%;font-weight:bold;background:#f3f7ff}
      footer{margin-top:30px;border-top:1px solid #dce5f2;padding-top:12px;color:#77849a;font-size:11px}
      @media print{body{margin:15mm}}
      </style></head><body><header><h1>শিক্ষক কর্মচারী ঐক্য জোট (SKO)</h1><p>সদস্য পোর্টাল · আবেদনপত্রের কপি</p></header>
      <h2>আবেদন বিবরণ</h2><table>${pairs.map(([key, value]) => `<tr><td>${escape(key)}</td><td>${escape(value)}</td></tr>`).join('')}</table>
      <footer>এটি পোর্টালের ডেমো তথ্যের ভিত্তিতে তৈরি প্রিন্ট কপি। প্রকৃত সত্যায়িত নথি নয়।</footer>
      <script>window.onload=()=>window.print()<\/script></body></html>`);
    popup.document.close();
  }
  [search, orgFilter, typeFilter, statusFilter].filter(Boolean).forEach(control => {
    control.addEventListener(control === search ? 'input' : 'change', () => {
      page = 1;
      render();
    });
  });
  pageSize === null || pageSize === void 0 || pageSize.addEventListener('change', () => {
    page = 1;
    render();
  });
  prev === null || prev === void 0 || prev.addEventListener('click', () => {
    page -= 1;
    render();
  });
  next === null || next === void 0 || next.addEventListener('click', () => {
    page += 1;
    render();
  });
  (_$45 = $('#trackingReset')) === null || _$45 === void 0 || _$45.addEventListener('click', () => {
    var _window$SKO14, _window$SKO14$toast;
    if (search) search.value = '';
    [orgFilter, typeFilter, statusFilter].forEach(control => {
      if (control) control.value = '';
    });
    page = 1;
    render();
    (_window$SKO14 = window.SKO) === null || _window$SKO14 === void 0 || (_window$SKO14$toast = _window$SKO14.toast) === null || _window$SKO14$toast === void 0 || _window$SKO14$toast.call(_window$SKO14, 'সকল ফিল্টার রিসেট করা হয়েছে।');
  });
  table.addEventListener('click', event => {
    const row = event.target.closest('tr[data-id]');
    if (!row) return;
    if (event.target.closest('[data-track-view]')) {
      selectRow(row);
      details(row);
    } else if (event.target.closest('[data-track-print]')) {
      selectRow(row);
      printApplication(row);
    } else if (!event.target.closest('button')) selectRow(row);
  });
  $$('[data-view-selected]').forEach(button => button.addEventListener('click', () => details()));
  (_$46 = $('[data-print-application]')) === null || _$46 === void 0 || _$46.addEventListener('click', () => printApplication());
  updateStats();
  selectRow(selected);
  render();
})();

// Dashboard tabs
document.querySelectorAll('[data-tab]').forEach(btn => btn.addEventListener('click', () => {
  document.querySelectorAll('[data-tab]').forEach(b => b.setAttribute('aria-pressed', b === btn));
  document.querySelectorAll('[data-panel]').forEach(p => {
    p.hidden = p.dataset.panel !== btn.dataset.tab;
  });
}));
// Language menu: Bangla (default) <-> English via Google Translate (internet required)
(() => {
  const btn = document.querySelector('[data-lang]');
  const menu = document.getElementById('langMenu');
  if (!btn || !menu) return;
  let en = false;
  try {
    en = localStorage.getItem('sko-lang') === 'en';
  } catch (e) {}
  btn.querySelector('span').textContent = en ? 'English' : 'বাংলা';
  const close = () => {
    menu.hidden = true;
    btn.setAttribute('aria-expanded', 'false');
  };
  btn.addEventListener('click', () => {
    const open = menu.hidden;
    menu.hidden = !open;
    btn.setAttribute('aria-expanded', String(open));
  });
  document.addEventListener('click', e => {
    if (!menu.hidden && !e.target.closest('.lang')) close();
  });
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') close();
  });
  menu.querySelectorAll('[data-set-lang]').forEach(opt => {
    const toEn = opt.dataset.setLang === 'en';
    opt.setAttribute('aria-current', String(toEn === en));
    opt.addEventListener('click', () => {
      if (toEn === en) {
        close();
        return;
      }
      try {
        localStorage.setItem('sko-lang', toEn ? 'en' : 'bn');
      } catch (e) {}
      if (!toEn) {
        const past = 'googtrans=;expires=Thu, 01 Jan 1970 00:00:00 GMT;path=/';
        document.cookie = past;
        document.cookie = `${past};domain=.${location.hostname.replace(/^www\./, '')}`;
      }
      location.reload();
    });
  });
  if (!en) return;
  document.cookie = 'googtrans=/bn/en;path=/';
  const box = Object.assign(document.createElement('div'), {
    id: 'gt',
    hidden: true
  });
  document.body.append(box);
  window.gtInit = () => new google.translate.TranslateElement({
    pageLanguage: 'bn',
    includedLanguages: 'en',
    autoDisplay: false
  }, 'gt');
  const s = document.createElement('script');
  s.src = 'https://translate.google.com/translate_a/element.js?cb=gtInit';
  document.body.append(s);
})();
// Profile tabs
const openPane = key => {
  document.querySelectorAll('[data-go]').forEach(b => b.setAttribute('aria-pressed', b.dataset.go === key));
  document.querySelectorAll('[data-pane]').forEach(p => p.classList.toggle('tab-off', p.dataset.pane !== key));
};
document.querySelectorAll('[data-go]').forEach(b => b.addEventListener('click', () => openPane(b.dataset.go)));
// Jump to the tab that holds the first invalid field
document.addEventListener('submit', e => setTimeout(() => {
  const bad = e.target.querySelector('.is-invalid');
  const pane = bad === null || bad === void 0 ? void 0 : bad.closest('[data-pane]');
  if (pane) {
    openPane(pane.dataset.pane);
    bad.focus();
  }
}));
document.querySelectorAll('[data-msg]').forEach(b => b.addEventListener('click', () => {
  b.form.dataset.success = b.dataset.msg;
}));
document.querySelectorAll('[data-note]').forEach(b => b.addEventListener('click', () => {
  var _window$SKO15, _window$SKO15$toast;
  return (_window$SKO15 = window.SKO) === null || _window$SKO15 === void 0 || (_window$SKO15$toast = _window$SKO15.toast) === null || _window$SKO15$toast === void 0 ? void 0 : _window$SKO15$toast.call(_window$SKO15, b.dataset.note);
}));
(_document$querySelect = document.querySelector('.p-eye')) === null || _document$querySelect === void 0 || _document$querySelect.addEventListener('click', e => {
  const btn = e.currentTarget;
  const el = btn.previousElementSibling;
  const shown = el.textContent === el.dataset.full;
  el.textContent = shown ? el.dataset.mask : el.dataset.full;
  btn.setAttribute('aria-pressed', String(!shown));
  btn.setAttribute('aria-label', shown ? 'NID দেখুন' : 'NID লুকান');
  btn.querySelector('i').className = shown ? 'fa-solid fa-eye' : 'fa-solid fa-eye-slash';
});

// Profile page helpers
const copyText = async text => {
  try {
    await navigator.clipboard.writeText(text);
    return true;
  } catch (e) {/* fall through */}
  const ta = Object.assign(document.createElement('textarea'), {
    value: text,
    className: 'sr-only'
  });
  ta.setAttribute('readonly', '');
  document.body.append(ta);
  ta.select();
  let ok = false;
  try {
    ok = document.execCommand('copy');
  } catch (e) {/* ignore */}
  ta.remove();
  return ok;
};
document.querySelectorAll('[data-copy]').forEach(b => b.addEventListener('click', async () => {
  var _window$SKO16, _window$SKO16$toast;
  const ok = await copyText(b.dataset.copy);
  (_window$SKO16 = window.SKO) === null || _window$SKO16 === void 0 || (_window$SKO16$toast = _window$SKO16.toast) === null || _window$SKO16$toast === void 0 || _window$SKO16$toast.call(_window$SKO16, ok ? 'সদস্য আইডি কপি করা হয়েছে' : 'কপি করা যায়নি', ok ? 'success' : 'error');
}));
// Checklist rows open the matching tab
document.querySelectorAll('[data-open-pane]').forEach(b => b.addEventListener('click', () => {
  var _document$querySelect2;
  openPane(b.dataset.openPane);
  (_document$querySelect2 = document.querySelector('.p-tabs')) === null || _document$querySelect2 === void 0 || _document$querySelect2.scrollIntoView({
    behavior: 'smooth',
    block: 'start'
  });
}));
// "ডকুমেন্টসমূহ" tab scrolls to the documents card
document.querySelectorAll('[data-jump]').forEach(b => b.addEventListener('click', () => {
  const target = document.getElementById(b.dataset.jump);
  if (!target) return;
  target.scrollIntoView({
    behavior: 'smooth',
    block: 'start'
  });
  target.classList.add('is-flash');
  setTimeout(() => target.classList.remove('is-flash'), 1400);
}));
// Keep the active tab visible on small screens
document.querySelectorAll('[data-go]').forEach(b => b.addEventListener('click', () => b.scrollIntoView({
  inline: 'center',
  block: 'nearest',
  behavior: 'smooth'
})));
// Service application
(() => {
  const form = document.getElementById('srvForm');
  if (!form) return;
  document.querySelectorAll('[data-cat]').forEach(b => b.addEventListener('click', () => {
    document.querySelectorAll('[data-cat]').forEach(x => x.setAttribute('aria-pressed', x === b));
    document.querySelectorAll('[data-kind]').forEach(c => {
      c.hidden = b.dataset.cat !== 'all' && c.dataset.kind !== b.dataset.cat;
    });
  }));
  document.querySelectorAll('[data-pick]').forEach(b => b.addEventListener('click', () => {
    form.elements.type.value = b.dataset.pick;
    form.elements.subject.value = `${b.dataset.pick}-এর জন্য আবেদন`;
    form.scrollIntoView({
      behavior: 'smooth'
    });
  }));
  const KEY = 'sko-service-draft',
    names = ['type', 'org', 'subject', 'detail'];
  try {
    const d = JSON.parse(localStorage.getItem(KEY));
    if (d) names.forEach(n => {
      form.elements[n].value = d[n];
    });
  } catch (e) {}
  form.querySelector('[data-draft]').addEventListener('click', () => {
    try {
      localStorage.setItem(KEY, JSON.stringify(Object.fromEntries(names.map(n => [n, form.elements[n].value]))));
      window.SKO.toast('খসড়া সংরক্ষণ করা হয়েছে');
    } catch (e) {
      window.SKO.toast('খসড়া সংরক্ষণ করা যায়নি', 'error');
    }
  });
  form.addEventListener('sko:valid', e => {
    e.preventDefault();
    const li = document.createElement('li');
    li.textContent = `${form.elements.type.value} · এইমাত্র জমা (ডেমো)`;
    document.querySelector('[data-recent]').prepend(li);
    form.reset();
    form.dataset.dirty = 'false';
    try {
      localStorage.removeItem(KEY);
    } catch (x) {}
    window.SKO.toast('আবেদন জমা হয়েছে (ডেমো)');
  });
})();
// Notifications: detail, search, type filter, downloads
(() => {
  const title = document.getElementById('nTitle');
  if (!title) return;
  const items = [...document.querySelectorAll('.n-item')];
  const $id = id => document.getElementById(id);
  let current = 'app';
  const save = (name, type, text) => {
    const a = Object.assign(document.createElement('a'), {
      href: URL.createObjectURL(new Blob([text], {
        type
      })),
      download: name
    });
    a.click();
    setTimeout(() => URL.revokeObjectURL(a.href), 1000);
  };
  items.forEach(item => item.addEventListener('click', () => {
    current = item.dataset.id;
    title.textContent = item.querySelector('b').textContent;
    $id('nBody').textContent = item.querySelector('.n-text').textContent;
    $id('nDate').textContent = item.querySelector('small').textContent;
    $id('nCal').hidden = current !== 'app';
    if (window.innerWidth < 1024) title.scrollIntoView({
      behavior: 'smooth',
      block: 'center'
    });
  }));
  const filter = () => {
    const q = $id('nSearch').value.trim().toLowerCase(),
      t = $id('nType').value;
    items.forEach(i => i.classList.toggle('tab-off', !i.textContent.toLowerCase().includes(q) || Boolean(t && i.dataset.type !== t)));
    document.querySelector('[data-empty]').hidden = items.some(i => !i.hidden && !i.classList.contains('tab-off'));
  };
  $id('nSearch').addEventListener('input', filter);
  $id('nType').addEventListener('change', filter);
  $id('nDownload').addEventListener('click', () => save('sko-notice.txt', 'text/plain;charset=utf-8', `${title.textContent}\n${$id('nDate').textContent}\n\n${$id('nBody').textContent}`));
  $id('nCal').addEventListener('click', () => save('sko-agm.ics', 'text/calendar;charset=utf-8', ['BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//SKO//Portal//BN', 'BEGIN:VEVENT', 'UID:agm-2026@sko.org.bd', 'DTSTAMP:20261110T043000Z', 'DTSTART:20261220T040000Z', 'DTEND:20261220T060000Z', `SUMMARY:${items[0].querySelector('b').textContent}`, 'END:VEVENT', 'END:VCALENDAR'].join('\r\n')));
})();

// ===== Dashboard + shared dialogs =====
(() => {
  const SKO = window.SKO;
  const dlg = document.getElementById('modal');
  if (!SKO || !dlg) return;
  const el = (tag, props = {}, ...kids) => {
    const n = Object.assign(document.createElement(tag), props);
    n.append(...kids);
    return n;
  };

  // Let a dialog veto "confirm" (used for form validation)
  dlg.addEventListener('click', e => {
    if (dlg._validate && e.target.closest('#modalConfirm') && !dlg._validate()) e.stopPropagation();
  }, true);
  dlg.addEventListener('close', () => {
    dlg._validate = null;
  });

  // Feedback / suggestion
  const openFeedback = () => {
    const type = el('select', {
      className: 'select',
      id: 'fbType'
    }, ...['মতামত', 'পরামর্শ', 'অভিযোগ'].map(t => el('option', {
      textContent: t
    })));
    const text = el('textarea', {
      className: 'input textarea',
      id: 'fbText',
      rows: 5,
      maxLength: 500,
      placeholder: 'আপনার বার্তা লিখুন (কমপক্ষে ১০ অক্ষর)…'
    });
    const err = el('small', {
      className: 'fb__err',
      hidden: true,
      textContent: 'অনুগ্রহ করে কমপক্ষে ১০ অক্ষরের বার্তা লিখুন।'
    });
    const count = el('small', {
      textContent: '০ / ৫০০'
    });
    text.addEventListener('input', () => {
      count.textContent = `${SKO.bnDigits(text.value.length)} / ৫০০`;
      if (text.value.trim().length >= 10) {
        err.hidden = true;
        text.removeAttribute('aria-invalid');
      }
    });
    const body = el('div', {
      className: 'fb'
    }, el('div', {}, el('label', {
      htmlFor: 'fbType',
      textContent: 'ধরন'
    }), type), el('div', {}, el('label', {
      htmlFor: 'fbText',
      textContent: 'আপনার বার্তা'
    }), text, el('div', {
      className: 'fb__meta'
    }, err, count)));
    dlg._validate = () => {
      const ok = text.value.trim().length >= 10;
      err.hidden = ok;
      if (!ok) {
        text.setAttribute('aria-invalid', 'true');
        text.focus();
      }
      return ok;
    };
    SKO.modal({
      title: 'আপনার মতামত বা পরামর্শ',
      body,
      confirmLabel: 'পাঠান',
      onConfirm: () => {
        const list = SKO.store.get('sko.feedback', []);
        list.push({
          type: type.value,
          text: text.value.trim(),
          at: new Date().toISOString()
        });
        SKO.store.set('sko.feedback', list.slice(-20));
        SKO.toast('ধন্যবাদ! আপনার বার্তা পাঠানো হয়েছে।');
      }
    });
    setTimeout(() => text.focus(), 50);
  };

  // FAQ / help centre
  const openFaq = () => {
    const qa = [['সদস্যপদ নবায়ন কীভাবে করব?', 'মেনু থেকে “সদস্যপদ ও ফি → সদস্যপদ নবায়ন” এ গিয়ে ধাপগুলো অনুসরণ করুন এবং ফি পরিশোধ করুন।'], ['ডিজিটাল পরিচয়পত্র কোথায় পাব?', '“সনদপত্র ও ডকুমেন্ট → ডিজিটাল আইডি কার্ড” থেকে দেখুন, প্রিন্ট করুন বা শেয়ার করুন।'], ['প্রোফাইলের তথ্য কীভাবে বদলাব?', '“আমার প্রোফাইল” থেকে সম্পাদনা করুন। নাম, জন্ম তারিখ ও NID পরিবর্তনে অনুমোদন প্রয়োজন হয়।'], ['আবেদনের অবস্থা কোথায় দেখব?', '“সেবাসমূহের আবেদন → আবেদনের অবস্থা” পেজে প্রতিটি আবেদনের বর্তমান ধাপ দেখা যায়।']];
    const body = el('div', {
      className: 'faq'
    }, ...qa.map(([q, a], i) => el('details', {
      open: i === 0
    }, el('summary', {
      textContent: q
    }), el('p', {
      textContent: a
    }))), el('p', {}, 'আরও সহায়তার জন্য ', el('a', {
      href: 'mailto:info@sko.org.bd',
      textContent: 'info@sko.org.bd'
    }), '-এ লিখুন।'));
    SKO.modal({
      title: 'সহায়তা কেন্দ্র (FAQ)',
      body,
      confirmLabel: 'বন্ধ করুন',
      hideCancel: true
    });
  };
  document.addEventListener('click', e => {
    if (e.target.closest('[data-feedback]')) {
      var _document$getElementB2, _document$querySelect3;
      e.preventDefault();
      ((_document$getElementB2 = document.getElementById('sidebar')) === null || _document$getElementB2 === void 0 ? void 0 : _document$getElementB2.classList.contains('is-open')) && ((_document$querySelect3 = document.querySelector('[data-close-menu]')) === null || _document$querySelect3 === void 0 ? void 0 : _document$querySelect3.click());
      openFeedback();
    } else if (e.target.closest('[data-faq]')) {
      var _document$querySelect4;
      e.preventDefault();
      (_document$querySelect4 = document.querySelector('[data-close-menu]')) === null || _document$querySelect4 === void 0 || _document$querySelect4.click();
      openFaq();
    }
  });

  // Event registration (remembered on this device)
  document.querySelectorAll('[data-event-register]').forEach(btn => {
    const key = `sko.event.${btn.dataset.eventRegister}`;
    const done = () => {
      btn.classList.add('is-done');
      btn.disabled = true;
      btn.replaceChildren(Object.assign(document.createElement('i'), {
        className: 'fa-solid fa-circle-check'
      }), ' নিবন্ধন সম্পন্ন');
    };
    if (SKO.store.get(key, false)) done();
    btn.addEventListener('click', () => SKO.modal({
      title: 'অনুষ্ঠানে নিবন্ধন',
      body: `“${btn.dataset.eventName}” অনুষ্ঠানে নিবন্ধন করতে চান?`,
      confirmLabel: 'নিবন্ধন করুন',
      onConfirm: () => {
        SKO.store.set(key, true);
        done();
        SKO.toast('নিবন্ধন সম্পন্ন হয়েছে।');
      }
    }));
  });

  // Count-up for dashboard numbers
  const calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  document.querySelectorAll('[data-count]').forEach(node => {
    const to = Number(node.dataset.count);
    const suffix = node.dataset.suffix || '';
    const paint = n => {
      node.textContent = SKO.bnDigits(n) + suffix;
    };
    if (calm || !to) return;
    const t0 = performance.now();
    const tick = t => {
      const p = Math.min((t - t0) / 700, 1);
      paint(Math.round(to * p));
      if (p < 1) requestAnimationFrame(tick);
    };
    paint(0);
    requestAnimationFrame(tick);
  });
})();

/* Membership page (membership.html) */
(() => {
  'use strict';

  const tabs = [...document.querySelectorAll('.membership-tab')];
  if (!tabs.length) return;
  const panels = [...document.querySelectorAll('.membership-panel')];
  const tabList = document.querySelector('.membership-tabs');
  const tabsWrap = document.getElementById('tabsWrap');
  const cards = [...document.querySelectorAll('.membership-card')];
  const chips = [...document.querySelectorAll('.membership-chip')];
  const countNode = document.getElementById('membershipCount');
  const emptyNode = document.getElementById('membershipEmpty');
  const SKO = window.SKO || {};
  const bn = n => SKO.bnDigits ? SKO.bnDigits(n) : String(n);
  const toast = (msg, type) => SKO.toast ? SKO.toast(msg, type) : null;
  const calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const TAB_KEYS = {
    memberships: 'tab-memberships',
    roles: 'tab-roles',
    applications: 'tab-applications',
    history: 'tab-history'
  };

  /* ---------- Tabs ---------- */
  function updateTabEdges() {
    if (!tabList || !tabsWrap) return;
    const max = tabList.scrollWidth - tabList.clientWidth;
    tabsWrap.classList.toggle('has-left', tabList.scrollLeft > 4);
    tabsWrap.classList.toggle('has-right', max > 4 && tabList.scrollLeft < max - 4);
  }
  function activateTab(tab, {
    focus = false,
    hash = true
  } = {}) {
    tabs.forEach(item => {
      const selected = item === tab;
      item.setAttribute('aria-selected', String(selected));
      item.tabIndex = selected ? 0 : -1;
    });
    panels.forEach(panel => {
      const selected = panel.id === tab.getAttribute('aria-controls');
      panel.classList.toggle('is-active', selected);
      panel.hidden = !selected;
    });
    if (focus) tab.focus({
      preventScroll: true
    });
    if (tabList) {
      const left = tab.offsetLeft - (tabList.clientWidth - tab.offsetWidth) / 2;
      tabList.scrollTo({
        left: Math.max(0, left),
        behavior: calm ? 'auto' : 'smooth'
      });
    }
    if (hash && history.replaceState) {
      const key = tab.id.replace('tab-', '');
      history.replaceState(null, '', key === 'memberships' ? location.pathname + location.search : '#' + key);
    }
  }
  tabs.forEach((tab, index) => {
    tab.addEventListener('click', () => activateTab(tab));
    tab.addEventListener('keydown', event => {
      const keys = ['ArrowRight', 'ArrowLeft', 'Home', 'End'];
      if (!keys.includes(event.key)) return;
      event.preventDefault();
      let next = index;
      if (event.key === 'ArrowRight') next = (index + 1) % tabs.length;
      if (event.key === 'ArrowLeft') next = (index - 1 + tabs.length) % tabs.length;
      if (event.key === 'Home') next = 0;
      if (event.key === 'End') next = tabs.length - 1;
      activateTab(tabs[next], {
        focus: true
      });
    });
  });
  if (tabList) {
    tabList.addEventListener('scroll', updateTabEdges, {
      passive: true
    });
    window.addEventListener('resize', updateTabEdges);
  }
  function openFromHash() {
    const key = location.hash.replace('#', '');
    const tab = TAB_KEYS[key] && document.getElementById(TAB_KEYS[key]);
    if (tab) activateTab(tab, {
      hash: false
    });
  }
  window.addEventListener('hashchange', openFromHash);

  /* ---------- Filters ---------- */
  function applyFilter(filter) {
    let visible = 0;
    cards.forEach(card => {
      const show = filter === 'all' || card.dataset.status === filter;
      card.hidden = !show;
      if (show) visible += 1;
    });
    chips.forEach(chip => {
      const on = chip.dataset.filter === filter;
      chip.classList.toggle('is-active', on);
      chip.setAttribute('aria-pressed', String(on));
    });
    if (countNode) countNode.textContent = `${bn(visible)}টি সদস্যপদ দেখানো হচ্ছে`;
    if (emptyNode) emptyNode.hidden = visible > 0;
  }
  document.querySelectorAll('[data-filter]').forEach(el => {
    el.addEventListener('click', () => applyFilter(el.dataset.filter));
  });

  /* ---------- Live stats & chip counts from the cards ---------- */
  (function syncCounts() {
    const total = cards.length;
    const active = cards.filter(c => c.dataset.status === 'active').length;
    const renewal = cards.filter(c => c.dataset.status === 'renewal').length;
    const leader = cards.filter(c => c.dataset.role === 'leader').length;
    const apps = document.querySelectorAll('#panel-applications .membership-rows li').length;
    const values = {
      orgs: total,
      active,
      renewal,
      roles: leader,
      apps
    };
    Object.entries(values).forEach(([key, n]) => {
      const node = document.querySelector(`[data-stat="${key}"] [data-stat-value]`);
      if (node && (key !== 'apps' || apps)) node.textContent = `${bn(n)}টি`;
    });
    const counts = {
      all: total,
      active,
      renewal
    };
    chips.forEach(chip => {
      const b = chip.querySelector('b');
      if (b && chip.dataset.filter in counts) b.textContent = bn(counts[chip.dataset.filter]);
    });
  })();

  /* ---------- Clickable stat cards ---------- */
  document.querySelectorAll('[data-stat-go]').forEach(btn => {
    btn.addEventListener('click', () => {
      const [tabKey, filter] = btn.dataset.statGo.split(':');
      const tab = document.getElementById(TAB_KEYS[tabKey]);
      if (!tab) return;
      activateTab(tab);
      if (filter) applyFilter(filter);
      const target = document.querySelector('.membership-tabs-wrap');
      if (target) target.scrollIntoView({
        behavior: calm ? 'auto' : 'smooth',
        block: 'start'
      });
    });
  });

  /* ---------- Card details (accessible disclosure) ---------- */
  document.querySelectorAll('[data-membership-details]').forEach(button => {
    const label = button.querySelector('span');
    const icon = button.querySelector('i');
    button.addEventListener('click', () => {
      const panel = document.getElementById(button.getAttribute('aria-controls'));
      if (!panel) return;
      const opening = panel.hidden;
      panel.hidden = !opening;
      button.setAttribute('aria-expanded', String(opening));
      if (label) label.textContent = opening ? 'সংক্ষিপ্ত করুন' : 'বিস্তারিত দেখুন';
      if (icon) icon.className = opening ? 'fa-solid fa-chevron-up' : 'fa-regular fa-eye';
    });
  });

  /* ---------- Copy member number ---------- */
  document.querySelectorAll('[data-member-copy]').forEach(button => {
    button.addEventListener('click', async () => {
      const text = button.dataset.memberCopy;
      try {
        if (navigator.clipboard && window.isSecureContext) {
          await navigator.clipboard.writeText(text);
        } else {
          const area = document.createElement('textarea');
          area.value = text;
          area.setAttribute('readonly', '');
          area.style.cssText = 'position:fixed;opacity:0;top:0;left:0';
          document.body.appendChild(area);
          area.select();
          document.execCommand('copy');
          area.remove();
        }
        toast(`সদস্য নম্বর ${text} কপি হয়েছে।`);
      } catch (err) {
        toast('কপি করা যায়নি। অনুগ্রহ করে নিজে কপি করুন।', 'error');
      }
    });
  });
  applyFilter('all');
  openFromHash();
  updateTabEdges();
})();
((_$47, _$48, _$49, _$50) => {
  'use strict';

  const {
    $,
    $$
  } = window.SKO;
  const toast = msg => {
    var _window$SKO17;
    return (_window$SKO17 = window.SKO) !== null && _window$SKO17 !== void 0 && _window$SKO17.toast ? window.SKO.toast(msg) : alert(msg);
  };
  const panels = $$('[data-panel]');
  const tabs = $$('[data-tab]');
  const layout = $('.rq-layout');
  function activateTab(name) {
    tabs.forEach(tab => {
      const active = tab.dataset.tab === name;
      tab.classList.toggle('is-active', active);
      tab.setAttribute('aria-selected', String(active));
      tab.tabIndex = active ? 0 : -1;
    });
    panels.forEach(panel => panel.hidden = panel.dataset.panel !== name);
    if (layout) layout.hidden = name !== 'requests';
  }
  tabs.forEach((tab, index) => {
    tab.addEventListener('click', () => activateTab(tab.dataset.tab));
    tab.addEventListener('keydown', e => {
      if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(e.key)) return;
      e.preventDefault();
      const next = e.key === 'Home' ? 0 : e.key === 'End' ? tabs.length - 1 : (index + (e.key === 'ArrowRight' ? 1 : -1) + tabs.length) % tabs.length;
      tabs[next].focus();
      activateTab(tabs[next].dataset.tab);
    });
  });
  const table = $('#requestTable');
  if (!table) return;
  const search = $('#requestSearch'),
    org = $('#orgFilter'),
    status = $('#statusFilter');
  const rows = table ? $$('tbody tr[data-id]', table) : [];
  const empty = $('.rq-empty', table);
  function filterRows() {
    const q = (search.value || '').trim().toLocaleLowerCase();
    let count = 0;
    rows.forEach(row => {
      const visible = (!q || row.textContent.toLocaleLowerCase().includes(q)) && (!org.value || row.dataset.org === org.value) && (!status.value || row.dataset.status === status.value);
      row.hidden = !visible;
      if (visible) count++;
    });
    if (empty) empty.hidden = count !== 0;
    $('#requestResults').textContent = `${count.toLocaleString('bn-BD')}টির মধ্যে ${count.toLocaleString('bn-BD')}টি আবেদন দেখানো হচ্ছে`;
    $('[data-request-count]').textContent = `${count.toLocaleString('bn-BD')}টি আবেদন`;
  }
  [search, org, status].forEach(el => el === null || el === void 0 ? void 0 : el.addEventListener(el === search ? 'input' : 'change', filterRows));
  (_$47 = $('#clearFilters')) === null || _$47 === void 0 || _$47.addEventListener('click', () => {
    search.value = '';
    org.value = '';
    status.value = '';
    filterRows();
    search.focus();
  });
  const orgNames = {
    BSTA: 'বাংলাদেশ শিক্ষক সমিতি (BSTA)',
    BTA: 'বাংলাদেশ শিক্ষক সমিতি (BTA)',
    BSTMA: 'বাংলাদেশ শিক্ষক সমিতি (BSTMA)'
  };
  function selectRequest(row) {
    rows.forEach(r => r.classList.toggle('is-selected', r === row));
    const d = row.dataset;
    $('#selectedId').textContent = `${d.id} – ${d.service}`;
    $('#selectedOrg').textContent = orgNames[d.org] || d.org;
    $('#selectedDescription').textContent = d.description;
    const statusEl = $('#selectedStatus');
    const map = {
      done: ['rq-status--done', 'fa-circle-check', 'সম্পন্ন'],
      process: ['rq-status--process', 'fa-hourglass', 'চলমান'],
      review: ['rq-status--review', 'fa-hourglass-half', 'পর্যালোচনাধীন'],
      revision: ['rq-status--revision', 'fa-pen-to-square', 'সংশোধন প্রয়োজন']
    };
    const [cls, icon, label] = map[d.status] || map.review;
    statusEl.className = `rq-status ${cls}`;
    statusEl.innerHTML = `<i class="fa-solid ${icon}"></i> ${label}`;
    const timeline = $('#requestTimeline');
    const steps = [['আবেদন জমা হয়েছে', d.date], ['আবেদন গ্রহণ করা হয়েছে', d.updated], [d.step, d.description], ['সিদ্ধান্ত (অনুমোদন / প্রত্যাখ্যান)', 'সিদ্ধান্ত হলে আপনাকে জানানো হবে।']];
    const active = d.status === 'done' ? 3 : d.status === 'revision' ? 2 : 2;
    timeline.innerHTML = steps.map((s, i) => `<li class="${i < active ? 'is-done' : i === active ? 'is-current' : ''}"><span class="rq-timeline__dot">${i < active ? '<i class="fa-solid fa-check"></i>' : ''}</span><div><b>${s[0]}</b><small>${s[1]}</small></div></li>`).join('');
  }
  rows.forEach(row => {
    var _row$querySelector, _row$querySelector2, _row$querySelector3;
    row.addEventListener('click', e => {
      if (e.target.closest('button')) return;
      selectRequest(row);
    });
    (_row$querySelector = row.querySelector('[data-request-detail]')) === null || _row$querySelector === void 0 || _row$querySelector.addEventListener('click', e => {
      var _window$SKO18;
      e.stopPropagation();
      selectRequest(row);
      (_window$SKO18 = window.SKO) === null || _window$SKO18 === void 0 || _window$SKO18.modal({
        title: 'সেবা আবেদনের বিস্তারিত',
        body: window.SKO.infoList([['আবেদন নম্বর', row.dataset.id], ['সেবার নাম', row.dataset.service], ['সংগঠন', orgNames[row.dataset.org]], ['আবেদনের তারিখ', row.dataset.date], ['সর্বশেষ আপডেট', row.dataset.updated], ['বর্তমান অবস্থা', row.dataset.step], ['বিস্তারিত', row.dataset.description]]),
        confirmLabel: 'বন্ধ করুন',
        hideCancel: true
      });
    });
    (_row$querySelector2 = row.querySelector('[data-download]')) === null || _row$querySelector2 === void 0 || _row$querySelector2.addEventListener('click', e => {
      e.stopPropagation();
      toast('এই আবেদনের ডাউনলোডযোগ্য নথি এখনো সংযুক্ত করা হয়নি।');
    });
    (_row$querySelector3 = row.querySelector('[data-revise]')) === null || _row$querySelector3 === void 0 || _row$querySelector3.addEventListener('click', e => {
      e.stopPropagation();
      toast('আবেদন সংশোধনের ফর্মটি শীঘ্রই চালু হবে।');
    });
  });
  (_$48 = $('#fullProgress')) === null || _$48 === void 0 || _$48.addEventListener('click', () => {
    var _row$querySelector4;
    const row = rows.find(r => r.classList.contains('is-selected'));
    if (row) (_row$querySelector4 = row.querySelector('[data-request-detail]')) === null || _row$querySelector4 === void 0 || _row$querySelector4.click();
  });
  (_$49 = $('#guidelineBtn')) === null || _$49 === void 0 || _$49.addEventListener('click', () => {
    var _window$SKO19;
    (_window$SKO19 = window.SKO) === null || _window$SKO19 === void 0 || _window$SKO19.modal({
      title: 'সেবা আবেদন নির্দেশিকা',
      body: window.SKO.infoList([['১. সেবা নির্বাচন', 'আপনার প্রয়োজন অনুযায়ী সেবা নির্বাচন করে আবেদন শুরু করুন।'], ['২. তথ্য পূরণ', 'সঠিক ব্যক্তিগত ও সাংগঠনিক তথ্য দিন।'], ['৩. নথি সংযুক্তি', 'প্রয়োজনীয় কাগজপত্র স্পষ্টভাবে সংযুক্ত করুন।'], ['৪. আবেদন ট্র্যাকিং', 'আবেদন নম্বর সংরক্ষণ করুন এবং এই পেজ থেকে অগ্রগতি দেখুন।'], ['৫. সংশোধন', 'তথ্য বা নথি সংশোধনের অনুরোধ এলে নির্ধারিত সময়ের মধ্যে আপডেট করুন।']]),
      confirmLabel: 'বুঝেছি',
      hideCancel: true
    });
  });
  (_$50 = $('#newComplaint')) === null || _$50 === void 0 || _$50.addEventListener('click', () => {
    var _window$SKO20;
    (_window$SKO20 = window.SKO) === null || _window$SKO20 === void 0 || _window$SKO20.modal({
      title: 'নতুন অভিযোগ দাখিল',
      body: 'নতুন অভিযোগ দাখিলের জন্য সেবা আবেদন ফর্মে গিয়ে “অভিযোগ” বিভাগ নির্বাচন করুন।',
      confirmLabel: 'সেবা পেজে যান',
      onConfirm: () => {
        location.href = 'services.html';
      }
    });
  });
  $$('[data-complaint-detail]').forEach(btn => btn.addEventListener('click', () => {
    var _window$SKO21;
    const row = btn.closest('tr');
    (_window$SKO21 = window.SKO) === null || _window$SKO21 === void 0 || _window$SKO21.modal({
      title: 'অভিযোগের বিস্তারিত',
      body: window.SKO.infoList([...$$('td[data-label]', row).map(td => [td.dataset.label, td.textContent.trim()])]),
      confirmLabel: 'বন্ধ করুন',
      hideCancel: true
    });
  }));
  $$('[data-history-detail]').forEach(btn => btn.addEventListener('click', () => toast('আবেদনের বিস্তারিত রেকর্ড দেখানো হচ্ছে।')));
  // Keep the demo summary synchronized with the visible sample records.
  const stats = {
    'total': '১৪টি',
    'ongoing': '৫টি',
    'completed': '৯টি',
    'revision': '১টি',
    'complaints': '৩টি'
  };
  Object.entries(stats).forEach(([key, value]) => {
    const node = $(`[data-stat="${key}"]`);
    if (node) node.textContent = value;
  });
  filterRows();
})();
// Events & registration
(() => {
  const grid = document.getElementById('evGrid');
  if (!grid) return;
  const {
    $,
    $$,
    bnDigits: bn,
    store,
    toast,
    modal
  } = window.SKO;
  const cards = $$('.ev-card', grid);
  const key = c => `sko.event.${c.dataset.ev}`;
  const joined = c => Boolean(store.get(key(c), false));
  const past = c => new Date(c.dataset.end) < new Date();
  const left = c => Math.max(0, c.dataset.seats - c.dataset.taken - (joined(c) ? 1 : 0));
  const title = c => $('h3', c).textContent;
  const passNo = c => `SKO-EV-${c.dataset.ev.toUpperCase()}-102458`;
  let view = 'upcoming';
  function render() {
    const q = $('#evSearch').value.trim().toLowerCase();
    const type = $('#evType').value,
      org = $('#evOrg').value;
    let shown = 0;
    cards.forEach(c => {
      const mine = joined(c),
        done = past(c),
        full = !mine && left(c) === 0;
      const inView = view === 'mine' ? mine : view === 'past' ? done : !done;
      c.hidden = !(inView && (!type || c.dataset.type === type) && (!org || c.dataset.org === org) && `${title(c)} ${c.dataset.venue}`.toLowerCase().includes(q));
      if (!c.hidden) shown++;
      $('[data-state]', c).textContent = mine ? '✓ নিবন্ধিত' : done ? 'সম্পন্ন' : full ? 'আসন পূর্ণ' : '';
      $('[data-left]', c).textContent = done ? 'অনুষ্ঠানটি সম্পন্ন হয়েছে' : `${bn(left(c))}টি আসন খালি (মোট ${bn(c.dataset.seats)})`;
      $('progress', c).value = c.dataset.seats - left(c);
      const reg = $('[data-act="register"]', c);
      reg.hidden = done;
      reg.disabled = full;
      reg.textContent = mine ? 'নিবন্ধন বাতিল করুন' : full ? 'আসন পূর্ণ' : 'নিবন্ধন করুন';
      reg.className = mine ? 'btn btn--ghost' : 'btn btn--primary';
      $('[data-act="pass"]', c).hidden = !mine;
      $('[data-act="calendar"]', c).hidden = done;
    });
    const up = cards.filter(c => !past(c));
    const stats = {
      upcoming: up.length,
      mine: cards.filter(joined).length,
      open: up.filter(c => left(c) > 0).length,
      past: cards.length - up.length
    };
    Object.entries(stats).forEach(([k, v]) => {
      $(`[data-stat-ev="${k}"]`).textContent = bn(v);
    });
    $('#evEmpty').hidden = shown > 0;
    $('#evEmpty').textContent = view === 'mine' && !stats.mine ? 'আপনি এখনো কোনো অনুষ্ঠানে নিবন্ধন করেননি। "আসন্ন" থেকে একটি বেছে নিন।' : 'এই ফিল্টারে কোনো অনুষ্ঠান নেই। ফিল্টার বদলে দেখুন।';
    tick();
  }
  function tick() {
    const next = cards.filter(c => new Date(c.dataset.start) > new Date()).sort((a, b) => a.dataset.start.localeCompare(b.dataset.start))[0];
    $('#evNext').hidden = !next;
    if (!next) return;
    const mins = Math.floor((new Date(next.dataset.start) - Date.now()) / 60000);
    $('[data-next-title]').textContent = title(next);
    $('[data-d]').textContent = bn(Math.floor(mins / 1440));
    $('[data-h]').textContent = bn(Math.floor(mins / 60) % 24);
    $('[data-m]').textContent = bn(mins % 60);
  }
  function calendar(c) {
    const stamp = v => `${v.replace(/[-:]/g, '')}00`;
    const esc = v => v.replace(/[\\,;]/g, '\\$&');
    const ics = ['BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//SKO//Member Portal//BN', 'BEGIN:VEVENT', `UID:${c.dataset.ev}@sko.org.bd`, `DTSTAMP:${new Date().toISOString().replace(/[-:]|\.\d+/g, '')}`, `DTSTART;TZID=Asia/Dhaka:${stamp(c.dataset.start)}`, `DTEND;TZID=Asia/Dhaka:${stamp(c.dataset.end)}`, `SUMMARY:${esc(title(c))}`, `LOCATION:${esc(c.dataset.venue)}`, 'END:VEVENT', 'END:VCALENDAR'].join('\r\n');
    const url = URL.createObjectURL(new Blob([ics], {
      type: 'text/calendar'
    }));
    Object.assign(document.createElement('a'), {
      href: url,
      download: `${c.dataset.ev}.ics`
    }).click();
    setTimeout(() => URL.revokeObjectURL(url), 1000);
  }
  const info = c => `${title(c)} — ${bn($('.ev-date b', c).textContent)} ${$('.ev-date span', c).textContent}, ${c.dataset.venue}।`;
  grid.addEventListener('click', e => {
    const btn = e.target.closest('[data-act]');
    if (!btn) return;
    const c = btn.closest('.ev-card'),
      act = btn.dataset.act;
    if (act === 'calendar') return calendar(c);
    if (act === 'details') return modal({
      title: title(c),
      body: `${$('.ev-desc', c).textContent} ${info(c)}`,
      confirmLabel: 'ঠিক আছে',
      hideCancel: true
    });
    if (act === 'pass') return modal({
      title: 'প্রবেশপত্র',
      body: `প্রবেশপত্র নম্বর: ${passNo(c)}। ${info(c)}`,
      confirmLabel: 'ঠিক আছে',
      hideCancel: true
    });
    const mine = joined(c);
    modal({
      title: mine ? 'নিবন্ধন বাতিল' : 'অনুষ্ঠানে নিবন্ধন',
      body: mine ? `“${title(c)}” অনুষ্ঠানের নিবন্ধন বাতিল করতে চান?` : `“${title(c)}” অনুষ্ঠানে নিবন্ধন করতে চান?`,
      confirmLabel: mine ? 'বাতিল করুন' : 'নিবন্ধন করুন',
      cancelLabel: 'ফিরে যান',
      danger: mine,
      onConfirm: () => {
        store.set(key(c), !mine);
        render();
        toast(mine ? 'নিবন্ধন বাতিল হয়েছে।' : `নিবন্ধন সম্পন্ন। প্রবেশপত্র নম্বর ${passNo(c)}`);
      }
    });
  });
  $$('[data-view]').forEach(b => b.addEventListener('click', () => {
    view = b.dataset.view;
    $$('[data-view]').forEach(x => x.setAttribute('aria-pressed', String(x === b)));
    render();
  }));
  ['#evSearch', '#evType', '#evOrg'].forEach(s => $(s).addEventListener('input', render));
  render();
  setInterval(tick, 30000);
})();

// Digital QR ID card
(() => {
  const select = document.getElementById('qidOrg');
  if (!select) return;
  const {
    $,
    $$,
    bnDigits,
    toast,
    modal
  } = window.SKO;
  const orgs = {
    bsta: {
      short: 'BSTA',
      name: 'বাংলাদেশ মাধ্যমিক শিক্ষক সমিতি',
      en: 'Bangladesh Secondary Teachers Association',
      sub: 'শিক্ষক কর্মচারী ঐক্য জোট (SKO)-এর সহযোগী সংগঠন',
      no: 'BSTA-45896'
    },
    sko: {
      short: 'SKO',
      name: 'শিক্ষক কর্মচারী ঐক্য জোট',
      en: 'Shikkhok Karmochari Oikko Jot',
      sub: 'কেন্দ্রীয় সংগঠন',
      no: 'SKO-102458'
    }
  };
  const expiry = new Date('2026-12-31T23:59:59+06:00');
  const days = Math.ceil((expiry - Date.now()) / 86400000);
  const active = days > 0;
  const current = () => orgs[select.value];
  const statusText = active ? 'সক্রিয় সদস্যপদ' : 'মেয়াদ উত্তীর্ণ';
  function render() {
    const org = current();
    const data = {
      ...org,
      full: `${org.name} (${org.short})`
    };
    $$('.qid [data-f]').forEach(el => {
      el.textContent = data[el.dataset.f];
    });
    $$('.qid [data-qr]').forEach(img => {
      img.src = `assets/images/qr-${select.value}.svg`;
    });
    $$('.qid [data-status]').forEach(el => {
      el.textContent = `${active ? '✓' : '!'} ${statusText}`;
      el.classList.toggle('is-expired', !active);
    });
    const alert = $('#qidAlert');
    alert.hidden = days > 30;
    $('span', alert).textContent = active ? `আপনার সদস্যপদের মেয়াদ আর ${bnDigits(days)} দিন বাকি।` : 'আপনার সদস্যপদের মেয়াদ শেষ হয়েছে।';
  }
  const info = (title, body) => modal({
    title,
    body,
    confirmLabel: 'ঠিক আছে',
    hideCancel: true
  });
  const actions = {
    print: () => window.print(),
    pdf: () => {
      toast('প্রিন্ট উইন্ডোতে "Save as PDF" নির্বাচন করুন।', 'info');
      setTimeout(() => window.print(), 400);
    },
    verify: () => info('সদস্য যাচাই', `${current().name} — সদস্য নম্বর ${current().no}, মোঃ রফিকুল ইসলাম। অবস্থা: ${statusText}।`),
    renew: () => modal({
      title: 'নতুন করে তৈরি',
      body: 'বর্তমান তথ্য দিয়ে পরিচয়পত্রটি আবার তৈরি করতে চান?',
      confirmLabel: 'তৈরি করুন',
      onConfirm: () => {
        render();
        toast('পরিচয়পত্র হালনাগাদ হয়েছে।');
      }
    }),
    share: async () => {
      const text = `SKO সদস্য পরিচয়পত্র — ${current().no} (${statusText})`;
      try {
        if (navigator.share) await navigator.share({
          title: 'SKO সদস্য পরিচয়পত্র',
          text
        });else {
          await navigator.clipboard.writeText(text);
          toast('তথ্য কপি করা হয়েছে।');
        }
      } catch (error) {
        if (error.name !== 'AbortError') toast('শেয়ার করা যায়নি।', 'error');
      }
    }
  };
  $$('[data-qid]').forEach(b => b.addEventListener('click', () => actions[b.dataset.qid]()));
  select.addEventListener('change', render);
  render();
})();
(_$51 => {
  'use strict';

  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => [...root.querySelectorAll(sel)];
  const toBn = value => String(value).replace(/\d/g, d => '০১২৩৪৫৬৭৮৯'[d]);
  const toast = (msg, type) => {
    var _window$SKO22, _window$SKO22$toast;
    return (_window$SKO22 = window.SKO) === null || _window$SKO22 === void 0 || (_window$SKO22$toast = _window$SKO22.toast) === null || _window$SKO22$toast === void 0 ? void 0 : _window$SKO22$toast.call(_window$SKO22, msg, type);
  };
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- Sticky offset = real topbar height ---------- */
  const topbar = $('.topbar');
  const syncTop = () => {
    if (topbar) document.body.style.setProperty('--pf-top', `${topbar.offsetHeight}px`);
  };
  syncTop();
  window.addEventListener('resize', syncTop, {
    passive: true
  });

  /* ---------- Tabs ---------- */
  const tabs = $$('[data-pf-tab]');
  const panes = $$('[data-pf-pane]');
  const names = tabs.map(t => t.dataset.pfTab);
  let current = names[0];
  const openTab = (name, {
    updateHash = true,
    focusTab = false
  } = {}) => {
    if (!names.includes(name)) name = names[0];
    current = name;
    tabs.forEach(t => {
      const on = t.dataset.pfTab === name;
      t.setAttribute('aria-pressed', String(on));
      if (on) {
        t.scrollIntoView({
          inline: 'center',
          block: 'nearest',
          behavior: reduceMotion ? 'auto' : 'smooth'
        });
        if (focusTab) t.focus({
          preventScroll: true
        });
      }
    });
    panes.forEach(p => {
      p.hidden = p.dataset.pfPane !== name;
    });
    if (updateHash) history.replaceState(null, '', `#${name}`);
  };
  document.documentElement.classList.add('pf-js');
  openTab(names.includes(location.hash.slice(1)) ? location.hash.slice(1) : names[0], {
    updateHash: false
  });
  tabs.forEach(t => t.addEventListener('click', () => openTab(t.dataset.pfTab)));

  // Arrow-key navigation inside the tab bar
  (_$51 = $('#pfTabs')) === null || _$51 === void 0 || _$51.addEventListener('keydown', e => {
    if (!['ArrowRight', 'ArrowLeft', 'Home', 'End'].includes(e.key)) return;
    const rtl = getComputedStyle(document.documentElement).direction === 'rtl';
    const dir = e.key === 'ArrowRight' ? rtl ? -1 : 1 : e.key === 'ArrowLeft' ? rtl ? 1 : -1 : 0;
    let i = names.indexOf(current);
    if (e.key === 'Home') i = 0;else if (e.key === 'End') i = names.length - 1;else i = (i + dir + names.length) % names.length;
    e.preventDefault();
    openTab(names[i], {
      focusTab: true
    });
  });

  // Deep links: profile.html#education, back/forward
  window.addEventListener('hashchange', () => {
    const h = location.hash.slice(1);
    if (names.includes(h)) openTab(h, {
      updateHash: false
    });else if (h === 'documents') jumpToDocs();
  });

  // Swipe left / right on the details area (mobile)
  const area = $('#pfPanes');
  if (area) {
    let sx = 0,
      sy = 0,
      t0 = 0;
    area.addEventListener('touchstart', e => {
      const t = e.changedTouches[0];
      sx = t.clientX;
      sy = t.clientY;
      t0 = Date.now();
    }, {
      passive: true
    });
    area.addEventListener('touchend', e => {
      var _window$getSelection;
      const t = e.changedTouches[0];
      const dx = t.clientX - sx,
        dy = t.clientY - sy;
      if (Date.now() - t0 > 600 || Math.abs(dx) < 70 || Math.abs(dx) < Math.abs(dy) * 1.8) return;
      if ((_window$getSelection = window.getSelection()) !== null && _window$getSelection !== void 0 && _window$getSelection.toString()) return;
      const i = names.indexOf(current) + (dx < 0 ? 1 : -1);
      if (i >= 0 && i < names.length) openTab(names[i]);
    }, {
      passive: true
    });
  }

  /* ---------- Jump to documents card ---------- */
  const docsCard = $('#documents');
  const jumpToDocs = () => {
    if (!docsCard) return;
    docsCard.scrollIntoView({
      behavior: reduceMotion ? 'auto' : 'smooth',
      block: 'start'
    });
    docsCard.classList.add('is-flash');
    setTimeout(() => docsCard.classList.remove('is-flash'), 1400);
  };
  $$('[data-pf-jump]').forEach(a => a.addEventListener('click', e => {
    e.preventDefault();
    history.replaceState(null, '', '#documents');
    jumpToDocs();
  }));
  if (location.hash === '#documents') setTimeout(jumpToDocs, 350);

  // Checklist rows open the matching tab
  $$('[data-pf-open]').forEach(b => b.addEventListener('click', () => {
    var _$52;
    openTab(b.dataset.pfOpen);
    (_$52 = $('#pfTabs')) === null || _$52 === void 0 || _$52.scrollIntoView({
      behavior: reduceMotion ? 'auto' : 'smooth',
      block: 'start'
    });
  }));

  /* ---------- Completeness score (calculated from the checklist) ---------- */
  const steps = $$('.pf-steps [data-weight]');
  const total = steps.reduce((s, el) => s + Number(el.dataset.weight || 0), 0) || 100;
  const done = steps.reduce((s, el) => s + (el.dataset.done === 'true' ? Number(el.dataset.weight || 0) : 0), 0);
  const pct = Math.round(done / total * 100);
  const ring = $('.pf-ring');
  const pctEl = $('#pfPct');
  const note = $('#pfNote');
  if (ring) ring.style.setProperty('--pct', String(pct));
  if (pctEl) {
    pctEl.textContent = `${toBn(pct)}%`;
    pctEl.setAttribute('aria-valuenow', String(pct));
  }
  if (note) {
    const icon = '<i class="fa-solid fa-circle-check" aria-hidden="true"></i> ';
    note.innerHTML = pct >= 100 ? `${icon}অভিনন্দন! আপনার প্রোফাইল ১০০% সম্পূর্ণ।` : pct >= 80 ? `${icon}আপনার প্রোফাইল প্রায় সম্পূর্ণ। ১০০% সম্পূর্ণ করতে বাকি তথ্য পূরণ করুন।` : `${icon}আপনার প্রোফাইলে আরও তথ্য প্রয়োজন। নিচের তালিকা দেখে পূরণ করুন।`;
  }

  /* ---------- Membership validity ---------- */
  const member = $('#pfMember');
  if (member) {
    const start = new Date(`${member.dataset.start}T00:00:00`);
    const end = new Date(`${member.dataset.end}T00:00:00`);
    const now = new Date();
    const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
    if (!Number.isNaN(start) && !Number.isNaN(end)) {
      var _$53;
      const dayMs = 86400000;
      const daysLeft = Math.round((end - today) / dayMs); // calendar days; the end date itself is still valid
      const used = Math.min(100, Math.max(0, (today - start) / (end - start) * 100));
      const state = daysLeft < 0 ? 'expired' : daysLeft <= 60 ? 'warn' : 'ok';
      const label = {
        expired: 'সদস্যপদের মেয়াদ শেষ হয়েছে',
        warn: daysLeft === 0 ? 'আজই সদস্যপদের মেয়াদ শেষ হচ্ছে' : `মেয়াদ শেষ হতে আর ${toBn(daysLeft)} দিন বাকি`,
        ok: daysLeft >= 365 ? `মেয়াদ চলমান — আর ${toBn(Math.floor(daysLeft / 30))} মাস বাকি` : `মেয়াদ চলমান — আর ${toBn(daysLeft)} দিন বাকি`
      }[state];
      member.dataset.state = state;
      (_$53 = $('#pfValidity')) === null || _$53 === void 0 || _$53.setAttribute('data-state', state);
      const days = $('#pfDays');
      if (days) days.textContent = label;
      requestAnimationFrame(() => {
        var _$54;
        return (_$54 = $('#pfValidityBar')) === null || _$54 === void 0 ? void 0 : _$54.style.setProperty('--w', `${used.toFixed(1)}%`);
      });
      if (state === 'expired') {
        const st = $('#pfStatus');
        if (st) {
          st.classList.add('is-expired');
          st.innerHTML = '<i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> <span>মেয়াদোত্তীর্ণ</span>';
        }
      }
    }
  }

  /* ---------- Copy buttons ---------- */
  const copyText = async text => {
    try {
      await navigator.clipboard.writeText(text);
      return true;
    } catch (_) {/* fall back below */}
    const ta = Object.assign(document.createElement('textarea'), {
      value: text
    });
    ta.setAttribute('readonly', '');
    ta.style.cssText = 'position:fixed;opacity:0;pointer-events:none';
    document.body.append(ta);
    ta.select();
    let ok = false;
    try {
      ok = document.execCommand('copy');
    } catch (_) {/* ignore */}
    ta.remove();
    return ok;
  };
  $$('[data-pf-copy]').forEach(btn => btn.addEventListener('click', async () => {
    const ok = await copyText(btn.dataset.pfCopy);
    toast(ok ? 'কপি করা হয়েছে' : 'কপি করা যায়নি', ok ? 'success' : 'error');
    if (!ok) return;
    const icon = $('i', btn);
    const old = icon.className;
    btn.classList.add('is-done');
    icon.className = 'fa-solid fa-check';
    setTimeout(() => {
      btn.classList.remove('is-done');
      icon.className = old;
    }, 1400);
  }));

  /* ---------- NID show / hide (auto-hides after 15 s) ---------- */
  const nid = $('#pfNid');
  const nidBtn = $('#pfNidBtn');
  let nidTimer = 0;
  const setNid = show => {
    if (!nid || !nidBtn) return;
    nid.textContent = show ? nid.dataset.full : nid.dataset.mask;
    nidBtn.setAttribute('aria-pressed', String(show));
    nidBtn.setAttribute('aria-label', show ? 'NID লুকান' : 'NID দেখুন');
    $('i', nidBtn).className = show ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
    clearTimeout(nidTimer);
    if (show) nidTimer = setTimeout(() => setNid(false), 15000);
  };
  nidBtn === null || nidBtn === void 0 || nidBtn.addEventListener('click', () => setNid(nidBtn.getAttribute('aria-pressed') !== 'true'));
  document.addEventListener('visibilitychange', () => {
    if (document.hidden) setNid(false);
  });

  /* ---------- Documents: view & download ---------- */
  const docInfo = li => ({
    name: li.dataset.name,
    type: li.dataset.type,
    size: li.dataset.size,
    src: li.dataset.src || ''
  });
  const downloadDoc = d => {
    if (!d.src) {
      toast('ডেমো: সার্ভার সংযুক্ত হলে ফাইলটি ডাউনলোড হবে।', 'success');
      return;
    }
    const a = Object.assign(document.createElement('a'), {
      href: d.src,
      download: d.name
    });
    document.body.append(a);
    a.click();
    a.remove();
    toast('ডাউনলোড শুরু হয়েছে');
  };
  const viewDoc = d => {
    var _window$SKO23;
    const body = document.createElement('div');
    body.className = 'pf-preview';
    if (d.src) {
      const img = Object.assign(document.createElement('img'), {
        src: d.src,
        alt: d.name,
        loading: 'lazy'
      });
      body.append(img);
    }
    const dl = document.createElement('dl');
    dl.className = 'pf-preview__info';
    [['ফাইলের নাম', d.name], ['ধরন', d.type], ['আকার', d.size], ['অবস্থা', 'যাচাইকৃত']].forEach(([k, v]) => {
      const row = document.createElement('div');
      const dt = Object.assign(document.createElement('dt'), {
        textContent: k
      });
      const dd = Object.assign(document.createElement('dd'), {
        textContent: v
      });
      row.append(dt, dd);
      dl.append(row);
    });
    body.append(dl);
    if (!d.src) {
      const p = Object.assign(document.createElement('p'), {
        textContent: 'ডেমো: সার্ভার সংযুক্ত হলে এখানে ফাইলের প্রিভিউ দেখা যাবে।'
      });
      p.style.cssText = 'font-size:13.5px;color:var(--muted)';
      body.append(p);
    }
    if ((_window$SKO23 = window.SKO) !== null && _window$SKO23 !== void 0 && _window$SKO23.modal) {
      window.SKO.modal({
        title: 'ডকুমেন্টের বিবরণ',
        body,
        confirmLabel: 'ডাউনলোড',
        cancelLabel: 'বন্ধ করুন',
        onConfirm: () => downloadDoc(d)
      });
    } else {
      toast(d.name);
    }
  };
  $$('[data-pf-doc]').forEach(li => {
    var _$55, _$56;
    (_$55 = $('[data-pf-view]', li)) === null || _$55 === void 0 || _$55.addEventListener('click', () => viewDoc(docInfo(li)));
    (_$56 = $('[data-pf-download]', li)) === null || _$56 === void 0 || _$56.addEventListener('click', () => downloadDoc(docInfo(li)));
  });
})();
((_$57, _$60, _$63) => {
  'use strict';

  const form = document.getElementById('epForm');
  if (!form) return;

  /* ------------------------------------------------------------------ helpers */
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const BN = '০১২৩৪৫৬৭৮৯';
  const toBn = v => String(v).replace(/\d/g, d => BN[d]);
  const toEn = v => String(v).replace(/[০-৯]/g, d => BN.indexOf(d));
  const toast = (m, t) => {
    var _window$SKO24, _window$SKO24$toast;
    return (_window$SKO24 = window.SKO) === null || _window$SKO24 === void 0 || (_window$SKO24$toast = _window$SKO24.toast) === null || _window$SKO24$toast === void 0 ? void 0 : _window$SKO24$toast.call(_window$SKO24, m, t);
  };
  const reduceMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const STORE = 'sko-edit-profile-v2';
  const DRAFT = 'sko-edit-profile-draft';
  const SUBMIT = 'sko-edit-profile-submitted';
  const h = (tag, props = {}, ...kids) => {
    const n = document.createElement(tag);
    Object.entries(props).forEach(([k, v]) => {
      if (v == null || v === false) return;
      if (k === 'class') n.className = v;else if (k === 'text') n.textContent = v;else if (k.startsWith('on')) n.addEventListener(k.slice(2), v);else n.setAttribute(k, v === true ? '' : v);
    });
    kids.flat().forEach(c => {
      if (c != null && c !== false) n.append(c.nodeType ? c : document.createTextNode(c));
    });
    return n;
  };
  const icon = cls => h('i', {
    class: cls,
    'aria-hidden': 'true'
  });
  const read = key => {
    try {
      return JSON.parse(localStorage.getItem(key));
    } catch (_) {
      return null;
    }
  };
  const write = (key, val) => {
    try {
      localStorage.setItem(key, JSON.stringify(val));
      return true;
    } catch (_) {
      return false;
    }
  };
  const drop = key => {
    try {
      localStorage.removeItem(key);
    } catch (_) {/* ignore */}
  };
  const fmtSize = b => b >= 1048576 ? `${toBn((b / 1048576).toFixed(2))} MB` : `${toBn(Math.max(1, Math.round(b / 1024)))} KB`;
  const fmtDate = iso => {
    if (!iso) return '';
    const d = new Date(`${iso}T00:00:00`);
    return Number.isNaN(d) ? iso : d.toLocaleDateString('bn-BD', {
      day: 'numeric',
      month: 'long',
      year: 'numeric'
    });
  };
  const confirmBox = ({
    title,
    body,
    confirmLabel = 'নিশ্চিত করুন',
    cancelLabel = 'বাতিল',
    danger = false,
    onConfirm
  }) => {
    var _window$SKO25;
    if ((_window$SKO25 = window.SKO) !== null && _window$SKO25 !== void 0 && _window$SKO25.modal) window.SKO.modal({
      title,
      body,
      confirmLabel,
      cancelLabel,
      danger,
      onConfirm
    });else if (confirm(typeof body === 'string' ? body : title)) onConfirm === null || onConfirm === void 0 || onConfirm();
  };

  /* ------------------------------------------------------------------ sticky offset */
  const topbar = $('.topbar');
  const syncTop = () => {
    if (topbar) document.body.style.setProperty('--ep-top', `${topbar.offsetHeight}px`);
  };
  syncTop();
  addEventListener('resize', syncTop, {
    passive: true
  });
  if (matchMedia('(max-width: 899px)').matches) (_$57 = $('#epGuide')) === null || _$57 === void 0 || _$57.removeAttribute('open');

  /* ------------------------------------------------------------------ districts & upazilas */
  const DISTRICTS = ['ঢাকা', 'গাজীপুর', 'নারায়ণগঞ্জ', 'নরসিংদী', 'মানিকগঞ্জ', 'মুন্সীগঞ্জ', 'কিশোরগঞ্জ', 'টাঙ্গাইল', 'ফরিদপুর', 'গোপালগঞ্জ', 'মাদারীপুর', 'রাজবাড়ী', 'শরীয়তপুর', 'চট্টগ্রাম', 'কক্সবাজার', 'কুমিল্লা', 'ফেনী', 'নোয়াখালী', 'লক্ষ্মীপুর', 'চাঁদপুর', 'ব্রাহ্মণবাড়িয়া', 'রাঙামাটি', 'বান্দরবান', 'খাগড়াছড়ি', 'রাজশাহী', 'নওগাঁ', 'নাটোর', 'চাঁপাইনবাবগঞ্জ', 'পাবনা', 'সিরাজগঞ্জ', 'বগুড়া', 'জয়পুরহাট', 'খুলনা', 'বাগেরহাট', 'সাতক্ষীরা', 'যশোর', 'ঝিনাইদহ', 'মাগুরা', 'নড়াইল', 'কুষ্টিয়া', 'চুয়াডাঙ্গা', 'মেহেরপুর', 'বরিশাল', 'ঝালকাঠি', 'পটুয়াখালী', 'পিরোজপুর', 'বরগুনা', 'ভোলা', 'সিলেট', 'মৌলভীবাজার', 'হবিগঞ্জ', 'সুনামগঞ্জ', 'রংপুর', 'দিনাজপুর', 'গাইবান্ধা', 'কুড়িগ্রাম', 'লালমনিরহাট', 'নীলফামারী', 'পঞ্চগড়', 'ঠাকুরগাঁও', 'ময়মনসিংহ', 'জামালপুর', 'শেরপুর', 'নেত্রকোণা'];
  const UPAZILAS = {
    'ঢাকা': ['ধামরাই', 'সাভার', 'কেরানীগঞ্জ', 'দোহার', 'নবাবগঞ্জ', 'ধানমন্ডি', 'মিরপুর', 'উত্তরা', 'গুলশান', 'মতিঝিল', 'মোহাম্মদপুর', 'তেজগাঁও', 'যাত্রাবাড়ী'],
    'গাজীপুর': ['গাজীপুর সদর', 'কালীগঞ্জ', 'কালিয়াকৈর', 'কাপাসিয়া', 'শ্রীপুর', 'টঙ্গী'],
    'নারায়ণগঞ্জ': ['নারায়ণগঞ্জ সদর', 'আড়াইহাজার', 'বন্দর', 'রূপগঞ্জ', 'সোনারগাঁও'],
    'ফেনী': ['ফেনী সদর', 'ছাগলনাইয়া', 'দাগনভূঞা', 'পরশুরাম', 'ফুলগাজী', 'সোনাগাজী'],
    'চট্টগ্রাম': ['কোতোয়ালি', 'পাঁচলাইশ', 'হাটহাজারী', 'রাউজান', 'সীতাকুণ্ড', 'ফটিকছড়ি', 'আনোয়ারা'],
    'কুমিল্লা': ['কুমিল্লা আদর্শ সদর', 'দাউদকান্দি', 'চান্দিনা', 'লাকসাম', 'ব্রাহ্মণপাড়া', 'দেবিদ্বার'],
    'রাজশাহী': ['বোয়ালিয়া', 'পবা', 'মোহনপুর', 'বাগমারা', 'গোদাগাড়ী'],
    'খুলনা': ['খুলনা সদর', 'দৌলতপুর', 'ডুমুরিয়া', 'ফুলতলা', 'বটিয়াঘাটা'],
    'সিলেট': ['সিলেট সদর', 'বিয়ানীবাজার', 'গোলাপগঞ্জ', 'জকিগঞ্জ', 'বিশ্বনাথ'],
    'বরিশাল': ['বরিশাল সদর', 'বাকেরগঞ্জ', 'বাবুগঞ্জ', 'গৌরনদী', 'মুলাদী'],
    'রংপুর': ['রংপুর সদর', 'মিঠাপুকুর', 'বদরগঞ্জ', 'পীরগঞ্জ', 'গঙ্গাচড়া'],
    'ময়মনসিংহ': ['ময়মনসিংহ সদর', 'ত্রিশাল', 'ভালুকা', 'গফরগাঁও', 'মুক্তাগাছা']
  };
  const fillUpazilaList = sel => {
    const list = $(`#dl-${sel.dataset.upazila}`);
    if (!list) return;
    list.replaceChildren(...(UPAZILAS[sel.value] || []).map(u => h('option', {
      value: u
    })));
  };
  $$('select[data-district]').forEach(sel => {
    sel.append(h('option', {
      value: '',
      text: 'জেলা নির্বাচন করুন'
    }), ...DISTRICTS.map(d => h('option', {
      value: d,
      text: d
    })));
    sel.value = sel.dataset.value || '';
    fillUpazilaList(sel);
    sel.addEventListener('change', () => fillUpazilaList(sel));
  });

  /* ------------------------------------------------------------------ dates */
  const todayIso = (() => {
    const d = new Date();
    return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
  })();
  ['dob', 'joiningDate', 'membershipDate'].forEach(id => {
    var _$58;
    return (_$58 = $(`#${id}`)) === null || _$58 === void 0 ? void 0 : _$58.setAttribute('max', todayIso);
  });

  /* ------------------------------------------------------------------ education rows */
  const eduList = $('#epEduList');
  const MAX_EDU = 8;
  let eduUid = 0;
  const eduField = (label, name, value, extra = {}) => {
    const id = `${name}-${++eduUid}`;
    return h('div', {
      class: 'ep-field'
    }, h('label', {
      for: id,
      text: label
    }), h('input', {
      id,
      name: `${name}[]`,
      value: value || '',
      autocomplete: 'off',
      ...extra
    }));
  };
  const eduRow = (item = {}) => {
    const row = h('div', {
      class: 'ep-edu__row'
    }, h('div', {
      class: 'ep-edu__top'
    }, h('b', {
      class: 'ep-edu__title'
    }), h('button', {
      type: 'button',
      class: 'ep-icon ep-icon--danger',
      'data-edu-remove': '',
      'aria-label': 'এই শিক্ষাগত তথ্য মুছুন'
    }, icon('fa-regular fa-trash-can'))), h('div', {
      class: 'ep-edu__fields'
    }, eduField('ডিগ্রি / পরীক্ষার নাম', 'degree', item.degree, {
      list: 'dl-degree',
      placeholder: 'যেমন: স্নাতক'
    }), eduField('বিষয় / বিভাগ', 'degreeSubject', item.degreeSubject, {
      placeholder: 'বিষয় লিখুন'
    }), eduField('প্রতিষ্ঠান', 'degreeInstitute', item.degreeInstitute, {
      placeholder: 'প্রতিষ্ঠানের নাম'
    }), eduField('পাসের সাল', 'degreeYear', item.degreeYear, {
      inputmode: 'numeric',
      maxlength: 4,
      placeholder: 'যেমন: ২০১০',
      'data-edu-year': ''
    })));
    return row;
  };
  const renumberEdu = () => $$('.ep-edu__row', eduList).forEach((r, i) => {
    $('.ep-edu__title', r).textContent = `শিক্ষাগত যোগ্যতা ${toBn(i + 1)}`;
  });
  const setEducation = items => {
    eduList.replaceChildren(...(items !== null && items !== void 0 && items.length ? items : [{
      degree: 'স্নাতক'
    }]).map(eduRow));
    renumberEdu();
  };
  const eduItems = () => $$('.ep-edu__row', eduList).map(r => {
    const v = n => {
      var _$59;
      return (((_$59 = $(`[name="${n}[]"]`, r)) === null || _$59 === void 0 ? void 0 : _$59.value) || '').trim();
    };
    return {
      degree: v('degree'),
      degreeSubject: v('degreeSubject'),
      degreeInstitute: v('degreeInstitute'),
      degreeYear: v('degreeYear')
    };
  });
  (_$60 = $('#epAddEdu')) === null || _$60 === void 0 || _$60.addEventListener('click', () => {
    if ($$('.ep-edu__row', eduList).length >= MAX_EDU) {
      toast(`সর্বোচ্চ ${toBn(MAX_EDU)}টি তথ্য যোগ করা যাবে।`, 'error');
      return;
    }
    const row = eduRow({});
    eduList.append(row);
    renumberEdu();
    $('input', row).focus();
    touch();
  });
  eduList === null || eduList === void 0 || eduList.addEventListener('click', e => {
    const btn = e.target.closest('[data-edu-remove]');
    if (!btn) return;
    const row = btn.closest('.ep-edu__row');
    const rows = $$('.ep-edu__row', eduList);
    const hasData = Object.values(eduItems()[rows.indexOf(row)]).some(Boolean);
    const doRemove = () => {
      if (rows.length === 1) $$('input', row).forEach(i => {
        i.value = '';
        showError(i, '');
      });else {
        row.remove();
        renumberEdu();
      }
      touch();
    };
    if (!hasData) doRemove();else confirmBox({
      title: 'তথ্য মুছবেন?',
      body: 'এই শিক্ষাগত যোগ্যতার তথ্য মুছে ফেলা হবে।',
      confirmLabel: 'মুছুন',
      cancelLabel: 'থাকুক',
      danger: true,
      onConfirm: doRemove
    });
  });

  /* ------------------------------------------------------------------ form data */
  const controls = () => $$('input:not([type=file]):not([type=radio]):not([type=checkbox]):not([name$="[]"]), select, textarea', form).filter(el => el.name);
  const collect = () => {
    var _$61;
    const d = {};
    controls().forEach(el => {
      d[el.name] = el.value;
    });
    d.gender = ((_$61 = $('input[name="gender"]:checked', form)) === null || _$61 === void 0 ? void 0 : _$61.value) || '';
    d.education = eduItems();
    return d;
  };
  const apply = data => {
    Object.entries(data || {}).forEach(([name, value]) => {
      if (name === 'education' || name === 'gender' || typeof value !== 'string') return;
      const el = form.elements.namedItem(name);
      if (el && 'value' in el && el.type !== 'file') el.value = value;
    });
    if (data !== null && data !== void 0 && data.gender) {
      const r = $$('input[name="gender"]', form).find(x => x.value === data.gender);
      if (r) r.checked = true;
    }
    setEducation(data === null || data === void 0 ? void 0 : data.education);
    $$('select[data-district]').forEach(fillUpazilaList);
  };
  const sameData = (a, b) => JSON.stringify(a) === JSON.stringify(b);

  /* ------------------------------------------------------------------ validation */
  const MOBILE_RE = /^(?:\+?88)?01[3-9]\d{8}$/;
  const msgFor = el => {
    const v = el.value.trim();
    if (!v) {
      if (el.required) return el.tagName === 'SELECT' ? 'একটি অপশন নির্বাচন করুন।' : 'এই তথ্যটি পূরণ করা আবশ্যক।';
      return '';
    }
    switch (el.id) {
      case 'fullName':
        return /[\u0980-\u09FF]/.test(v) ? '' : 'বাংলা অক্ষরে নাম লিখুন।';
      case 'nameEn':
        return /^[A-Za-z][A-Za-z.\-' ]{2,}$/.test(v) ? '' : 'ইংরেজি অক্ষরে নাম লিখুন (যেমন: Md. Rafiqul Islam)।';
      case 'nid':
        return /^(\d{10}|\d{13}|\d{17})$/.test(toEn(v).replace(/[\s-]/g, '')) ? '' : 'NID নম্বর ১০, ১৩ অথবা ১৭ সংখ্যার হতে হবে।';
      case 'mobile':
      case 'altMobile':
        return MOBILE_RE.test(toEn(v).replace(/[\s-]/g, '')) ? '' : 'সঠিক বাংলাদেশি মোবাইল নম্বর লিখুন (যেমন: 01712-345678)।';
      case 'email':
        return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v) ? '' : 'সঠিক ইমেইল ঠিকানা লিখুন।';
      case 'dob':
        {
          const d = new Date(`${v}T00:00:00`);
          if (Number.isNaN(d)) return 'সঠিক তারিখ দিন।';
          const now = new Date();
          let age = now.getFullYear() - d.getFullYear();
          if (now < new Date(now.getFullYear(), d.getMonth(), d.getDate())) age -= 1;
          if (d > now) return 'ভবিষ্যতের তারিখ দেওয়া যাবে না।';
          return age < 18 ? 'সদস্যের বয়স কমপক্ষে ১৮ বছর হতে হবে।' : age > 80 ? 'জন্ম তারিখটি আবার দেখে নিন।' : '';
        }
      case 'joiningDate':
      case 'membershipDate':
        return v > todayIso ? 'ভবিষ্যতের তারিখ দেওয়া যাবে না।' : '';
      default:
        if (el.hasAttribute('data-edu-year')) {
          const y = Number(toEn(v));
          return /^\d{4}$/.test(toEn(v)) && y >= 1950 && y <= new Date().getFullYear() ? '' : 'সঠিক সাল লিখুন (যেমন: ২০১০)।';
        }
        return '';
    }
  };
  function showError(el, msg) {
    var _$62;
    const field = el.closest('.ep-field');
    if (!field) return;
    (_$62 = $('.ep-error', field)) === null || _$62 === void 0 || _$62.remove();
    const errId = `${el.id}-err`;
    const described = (el.getAttribute('aria-describedby') || '').split(' ').filter(x => x && x !== errId);
    if (msg) {
      field.append(h('small', {
        class: 'ep-error',
        id: errId,
        role: 'alert'
      }, icon('fa-solid fa-circle-exclamation'), h('span', {
        text: msg
      })));
      el.setAttribute('aria-invalid', 'true');
      described.push(errId);
    } else el.removeAttribute('aria-invalid');
    if (described.length) el.setAttribute('aria-describedby', described.join(' '));else el.removeAttribute('aria-describedby');
  }
  const allControls = () => $$('input:not([type=file]):not([type=radio]):not([type=checkbox]), select, textarea', form);
  const validateAll = () => {
    let first = null;
    allControls().forEach(el => {
      const m = msgFor(el);
      showError(el, m);
      if (m && !first) first = el;
    });
    refreshTabs();
    if (first) {
      openTab(first.closest('[data-ep-pane]').dataset.epPane);
      requestAnimationFrame(() => first.focus());
      toast('অনুগ্রহ করে চিহ্নিত তথ্যগুলো ঠিক করুন।', 'error');
      return false;
    }
    return true;
  };

  // Normalise on blur, validate when leaving a field, clear errors while typing
  form.addEventListener('focusout', e => {
    var _el$matches;
    const el = e.target;
    if (!((_el$matches = el.matches) !== null && _el$matches !== void 0 && _el$matches.call(el, 'input:not([type=file]):not([type=radio]):not([type=checkbox]), select, textarea'))) return;
    if (['nid', 'mobile', 'altMobile'].includes(el.id)) {
      const raw = toEn(el.value).trim();
      if (el.id === 'nid') el.value = raw.replace(/[\s-]/g, '');else if (raw) {
        const m = raw.replace(/[\s-]/g, '').match(/^(?:\+?88)?(01[3-9]\d{8})$/);
        el.value = m ? `+880 ${m[1].slice(1, 5)}-${m[1].slice(5)}` : raw;
      }
    }
    if (el.id === 'fullName' || el.id === 'nameEn') el.value = el.value.replace(/\s+/g, ' ').trim();
    showError(el, msgFor(el));
    refreshTabs();
  });
  form.addEventListener('input', e => {
    var _el$matches2;
    const el = e.target;
    if ((_el$matches2 = el.matches) !== null && _el$matches2 !== void 0 && _el$matches2.call(el, '[aria-invalid="true"]') && !msgFor(el)) {
      showError(el, '');
    }
    if (el.id === 'nid') nidHint();
    touch();
  });
  form.addEventListener('change', () => touch());
  const nidHint = () => {
    const hint = $('#nid-hint');
    const digits = toEn($('#nid').value).replace(/\D/g, '');
    const ok = [10, 13, 17].includes(digits.length);
    hint.classList.toggle('is-ok', ok);
    hint.textContent = !digits ? '১০, ১৩ অথবা ১৭ সংখ্যার NID নম্বর' : ok ? `✓ সঠিক ফরম্যাট (${toBn(digits.length)} সংখ্যা)` : `বর্তমানে ${toBn(digits.length)} সংখ্যা — ১০, ১৩ অথবা ১৭ সংখ্যা প্রয়োজন`;
  };

  /* ------------------------------------------------------------------ same address */
  const same = $('#sameAddress');
  const pairs = ['Address', 'District', 'Upazila'].map(s => [$(`#present${s}`), $(`#permanent${s}`)]);
  const syncAddress = () => {
    pairs.forEach(([from, to]) => {
      if (same.checked) {
        to.value = from.value;
        if (to.tagName === 'SELECT') fillUpazilaList(to);
        showError(to, '');
      }
      to.disabled = same.checked;
    });
  };
  same === null || same === void 0 || same.addEventListener('change', () => {
    syncAddress();
    touch();
  });
  pairs.forEach(([from]) => from.addEventListener('input', () => {
    if (same.checked) {
      syncAddress();
      touch();
    }
  }));
  pairs.forEach(([from]) => from.addEventListener('change', () => {
    if (same.checked) syncAddress();
  }));

  /* ------------------------------------------------------------------ documents */
  const DOCS = [{
    id: 'nidFront',
    title: 'NID সামনের অংশ',
    ico: 'fa-regular fa-id-card',
    note: 'JPG, PNG অথবা PDF · সর্বোচ্চ ২ MB',
    existing: {
      name: 'NID (সামনের অংশ).jpg',
      size: '১.২ MB'
    }
  }, {
    id: 'nidBack',
    title: 'NID পেছনের অংশ',
    ico: 'fa-regular fa-id-card',
    note: 'JPG, PNG অথবা PDF · সর্বোচ্চ ২ MB',
    existing: {
      name: 'NID (পেছনের অংশ).jpg',
      size: '১.১ MB'
    }
  }, {
    id: 'certificate',
    title: 'শিক্ষাগত সনদ',
    ico: 'fa-regular fa-image',
    note: 'ঐচ্ছিক · JPG, PNG অথবা PDF · সর্বোচ্চ ২ MB',
    existing: null
  }, {
    id: 'otherDocument',
    title: 'নিয়োগপত্র / অন্যান্য',
    ico: 'fa-regular fa-file-lines',
    note: 'ঐচ্ছিক · JPG, PNG অথবা PDF · সর্বোচ্চ ২ MB',
    existing: null
  }];
  const ST = Object.fromEntries(DOCS.map(d => [d.id, {
    file: null,
    url: '',
    removed: false
  }]));
  const ALLOWED = ['image/jpeg', 'image/png', 'application/pdf'];
  const MAX = 2 * 1024 * 1024;
  const docOf = id => DOCS.find(d => d.id === id);
  const thumb = (id, extra = '') => {
    var _s$file;
    const s = ST[id];
    const t = h('span', {
      class: `ep-file__thumb${!s.file && docOf(id).existing && /^nid/.test(id) ? ' ep-file__thumb--id' : ''} ${extra}`
    });
    if ((_s$file = s.file) !== null && _s$file !== void 0 && _s$file.type.startsWith('image/')) t.append(h('img', {
      src: s.url,
      alt: ''
    }));else if (s.file) t.append(icon('fa-solid fa-file-pdf'));else t.append(icon(/^nid/.test(id) ? 'fa-regular fa-id-card' : 'fa-solid fa-file'));
    return t;
  };
  const viewDoc = id => {
    var _s$file2, _window$SKO26;
    const s = ST[id],
      d = docOf(id);
    const body = h('div', {
      class: 'ep-pv'
    });
    if ((_s$file2 = s.file) !== null && _s$file2 !== void 0 && _s$file2.type.startsWith('image/')) body.append(h('img', {
      src: s.url,
      alt: d.title
    }));
    body.append(h('p', {
      text: s.file ? `${s.file.name} · ${fmtSize(s.file.size)}` : `${d.existing.name} · ${d.existing.size}`
    }));
    if (!s.file) body.append(h('p', {
      text: 'ডেমো: সার্ভার সংযুক্ত হলে এখানে ফাইলের প্রিভিউ দেখা যাবে।'
    }));
    (_window$SKO26 = window.SKO) !== null && _window$SKO26 !== void 0 && _window$SKO26.modal ? window.SKO.modal({
      title: d.title,
      body,
      confirmLabel: 'বন্ধ করুন',
      hideCancel: true
    }) : toast(d.title);
  };
  const downloadDoc = id => {
    const s = ST[id];
    if (!s.file) {
      toast('ডেমো: সার্ভার সংযুক্ত হলে ফাইলটি ডাউনলোড হবে।');
      return;
    }
    const a = h('a', {
      href: s.url,
      download: s.file.name
    });
    document.body.append(a);
    a.click();
    a.remove();
  };
  const askRemove = id => {
    const s = ST[id],
      d = docOf(id);
    const doIt = () => {
      if (s.file) clearFile(id);else if (d.existing) s.removed = true;
      renderDocs();
      renderNid();
      touch();
    };
    confirmBox({
      title: 'ফাইল সরাবেন?',
      body: s.file ? `নির্বাচিত নতুন ফাইলটি বাদ দেওয়া হবে।${d.existing ? ' আগের ফাইলটি থেকে যাবে।' : ''}` : `“${d.existing.name}” জমা দেওয়ার পর মুছে ফেলা হবে।`,
      confirmLabel: 'সরান',
      cancelLabel: 'থাকুক',
      danger: true,
      onConfirm: doIt
    });
  };
  function clearFile(id) {
    const s = ST[id];
    if (s.url) URL.revokeObjectURL(s.url);
    s.file = null;
    s.url = '';
  }
  function setFile(id, file) {
    if (!file) return;
    if (!ALLOWED.includes(file.type)) {
      toast('শুধু JPG, PNG অথবা PDF ফাইল গ্রহণযোগ্য।', 'error');
      return;
    }
    if (file.size > MAX) {
      toast(`“${file.name}” — ফাইলের সাইজ ২ MB-এর বেশি হতে পারবে না।`, 'error');
      return;
    }
    clearFile(id);
    const s = ST[id];
    s.file = file;
    s.url = URL.createObjectURL(file);
    s.removed = false;
    renderDocs();
    renderNid();
    touch();
    toast(`${docOf(id).title}: ফাইল নির্বাচিত হয়েছে।`);
  }
  const docsRoot = $('#epDocs');
  const inputs = {};
  DOCS.forEach(d => {
    inputs[d.id] = h('input', {
      type: 'file',
      name: d.id,
      id: `file-${d.id}`,
      accept: 'image/jpeg,image/png,application/pdf',
      hidden: true
    });
    inputs[d.id].addEventListener('change', () => {
      setFile(d.id, inputs[d.id].files[0]);
      inputs[d.id].value = '';
    });
  });
  function renderDocs() {
    docsRoot.replaceChildren(...DOCS.map(d => {
      const s = ST[d.id];
      const chip = s.file ? h('span', {
        class: 'ep-chip ep-chip--new',
        text: 'নতুন'
      }) : s.removed ? h('span', {
        class: 'ep-chip ep-chip--warn',
        text: 'মুছে যাবে'
      }) : d.existing ? h('span', {
        class: 'ep-chip ep-chip--ok',
        text: 'বিদ্যমান'
      }) : h('span', {
        class: 'ep-chip',
        text: 'ঐচ্ছিক'
      });
      const slot = h('div', {
        class: 'ep-slot',
        'data-slot': d.id
      }, h('div', {
        class: 'ep-slot__head'
      }, icon(d.ico), h('div', {}, h('b', {
        text: d.title
      }), h('small', {
        text: d.note
      })), chip));
      if (s.file) {
        slot.append(h('div', {
          class: 'ep-file'
        }, thumb(d.id), h('div', {
          class: 'ep-file__meta'
        }, h('b', {
          text: s.file.name
        }), h('small', {
          text: `${fmtSize(s.file.size)} · অনুমোদন সাপেক্ষে`
        })), h('div', {
          class: 'ep-file__act'
        }, h('button', {
          type: 'button',
          class: 'ep-icon',
          'aria-label': 'দেখুন',
          onclick: () => viewDoc(d.id)
        }, icon('fa-solid fa-eye')), h('button', {
          type: 'button',
          class: 'ep-icon ep-icon--danger',
          'aria-label': 'নতুন ফাইল সরান',
          onclick: () => askRemove(d.id)
        }, icon('fa-solid fa-xmark')))));
      } else if (d.existing) {
        slot.append(h('div', {
          class: `ep-file${s.removed ? ' is-removed' : ''}`
        }, thumb(d.id), h('div', {
          class: 'ep-file__meta'
        }, h('b', {
          text: d.existing.name
        }), h('small', {
          text: s.removed ? 'জমা দেওয়ার পর মুছে যাবে' : `${d.existing.size} · বিদ্যমান`
        })), h('div', {
          class: 'ep-file__act'
        }, s.removed ? h('button', {
          type: 'button',
          class: 'ep-btn ep-btn--sm ep-btn--outline',
          onclick: () => {
            s.removed = false;
            renderDocs();
            renderNid();
            touch();
          }
        }, icon('fa-solid fa-rotate-left'), ' ফেরান') : [h('button', {
          type: 'button',
          class: 'ep-icon',
          'aria-label': 'দেখুন',
          onclick: () => viewDoc(d.id)
        }, icon('fa-solid fa-eye')), h('button', {
          type: 'button',
          class: 'ep-icon ep-icon--danger',
          'aria-label': 'মুছুন',
          onclick: () => askRemove(d.id)
        }, icon('fa-regular fa-trash-can'))])));
      }
      const pick = h('button', {
        type: 'button',
        class: 'ep-drop'
      }, icon('fa-solid fa-cloud-arrow-up'), h('b', {
        text: s.file ? 'অন্য ফাইল নির্বাচন করুন' : d.existing && !s.removed ? 'নতুন ফাইল দিয়ে পরিবর্তন করুন' : 'ফাইল নির্বাচন করুন'
      }), h('span', {
        text: 'অথবা এখানে ফাইল টেনে আনুন'
      }));
      pick.addEventListener('click', () => inputs[d.id].click());
      slot.append(pick, inputs[d.id]);
      ['dragenter', 'dragover'].forEach(ev => slot.addEventListener(ev, e => {
        e.preventDefault();
        slot.classList.add('is-over');
      }));
      ['dragleave', 'drop'].forEach(ev => slot.addEventListener(ev, e => {
        e.preventDefault();
        slot.classList.remove('is-over');
      }));
      slot.addEventListener('drop', e => {
        var _e$dataTransfer3;
        return setFile(d.id, (_e$dataTransfer3 = e.dataTransfer) === null || _e$dataTransfer3 === void 0 || (_e$dataTransfer3 = _e$dataTransfer3.files) === null || _e$dataTransfer3 === void 0 ? void 0 : _e$dataTransfer3[0]);
      });
      return slot;
    }));
    const n = DOCS.filter(d => ST[d.id].file).length;
    const badge = $('#epDocCount');
    badge.hidden = !n;
    badge.textContent = toBn(n);
  }
  function renderNid() {
    $('#epNidList').replaceChildren(...['nidFront', 'nidBack'].map(id => {
      const s = ST[id],
        d = docOf(id);
      const missing = !s.file && (!d.existing || s.removed);
      const sub = s.file ? `${fmtSize(s.file.size)} · নতুন, অনুমোদন সাপেক্ষে` : s.removed ? 'জমা দেওয়ার পর মুছে যাবে' : `${d.existing.size} · বিদ্যমান`;
      return h('li', {
        class: `ep-file${s.removed ? ' is-removed' : ''}`
      }, thumb(id), h('div', {
        class: 'ep-file__meta'
      }, h('b', {
        text: s.file ? s.file.name : d.existing.name
      }), h('small', {
        text: missing && !s.removed ? 'আপলোড করা হয়নি' : sub
      })), missing ? h('button', {
        type: 'button',
        class: 'ep-icon',
        'aria-label': `${d.title} আপলোড`,
        onclick: () => openTab('documents')
      }, icon('fa-solid fa-upload')) : h('div', {
        class: 'ep-file__act'
      }, h('button', {
        type: 'button',
        class: 'ep-icon',
        'aria-label': `${d.title} দেখুন`,
        onclick: () => viewDoc(id)
      }, icon('fa-solid fa-eye')), h('button', {
        type: 'button',
        class: 'ep-icon',
        'aria-label': `${d.title} ডাউনলোড`,
        onclick: () => downloadDoc(id)
      }, icon('fa-solid fa-download')), h('button', {
        type: 'button',
        class: 'ep-icon ep-icon--danger',
        'aria-label': `${d.title} সরান`,
        onclick: () => askRemove(id)
      }, icon('fa-regular fa-trash-can'))));
    }));
  }
  (_$63 = $('#epNidGo')) === null || _$63 === void 0 || _$63.addEventListener('click', () => openTab('documents'));

  /* ------------------------------------------------------------------ avatar */
  const avatar = $('#epAvatar');
  const AV_ORIG = avatar.getAttribute('src');
  let avFile = null,
    avUrl = '';
  const avInput = $('#avatar');
  const pickAvatar = () => avInput.click();
  $('#epAvatarBtn').addEventListener('click', pickAvatar);
  $('#epAvatarPick').addEventListener('click', pickAvatar);
  function resetAvatar(silent) {
    if (avUrl) URL.revokeObjectURL(avUrl);
    avFile = null;
    avUrl = '';
    avatar.src = AV_ORIG;
    $('#epAvatarReset').hidden = true;
    $('#epAvatarFile').hidden = true;
    avInput.value = '';
    if (!silent) touch();
  }
  $('#epAvatarReset').addEventListener('click', () => resetAvatar());
  avInput.addEventListener('change', () => {
    const file = avInput.files[0];
    if (!file) return;
    if (!['image/jpeg', 'image/png'].includes(file.type)) {
      avInput.value = '';
      toast('ছবি অবশ্যই JPG বা PNG ফরম্যাটে হতে হবে।', 'error');
      return;
    }
    if (file.size > MAX) {
      avInput.value = '';
      toast('ছবির সাইজ ২ MB-এর বেশি হতে পারবে না।', 'error');
      return;
    }
    const url = URL.createObjectURL(file);
    const probe = new Image();
    probe.onload = () => {
      if (Math.min(probe.width, probe.height) < 150) {
        URL.revokeObjectURL(url);
        avInput.value = '';
        toast('ছবিটি খুব ছোট। কমপক্ষে ১৫০ × ১৫০ পিক্সেলের ছবি দিন।', 'error');
        return;
      }
      if (avUrl) URL.revokeObjectURL(avUrl);
      avFile = file;
      avUrl = url;
      avatar.src = url;
      const note = $('#epAvatarFile');
      note.hidden = false;
      note.textContent = `${file.name} · ${fmtSize(file.size)} · ${toBn(probe.width)}×${toBn(probe.height)} পিক্সেল`;
      $('#epAvatarReset').hidden = false;
      touch();
    };
    probe.onerror = () => {
      URL.revokeObjectURL(url);
      toast('ছবিটি পড়া যায়নি। অন্য ফাইল চেষ্টা করুন।', 'error');
    };
    probe.src = url;
  });

  /* ------------------------------------------------------------------ tabs / steps */
  const tabs = $$('[data-ep-tab]');
  const panes = $$('[data-ep-pane]');
  const keys = tabs.map(t => t.dataset.epTab);
  let current = keys[0];
  function openTab(key, {
    focus = false,
    hash = true,
    scroll = true
  } = {}) {
    if (!keys.includes(key)) key = keys[0];
    current = key;
    tabs.forEach(t => {
      const on = t.dataset.epTab === key;
      t.setAttribute('aria-selected', String(on));
      t.tabIndex = on ? 0 : -1;
      if (on) {
        t.scrollIntoView({
          inline: 'center',
          block: 'nearest',
          behavior: reduceMotion ? 'auto' : 'smooth'
        });
        if (focus) t.focus({
          preventScroll: true
        });
      }
    });
    panes.forEach(p => {
      p.hidden = p.dataset.epPane !== key;
    });
    if (key === 'review') renderReview();
    const i = keys.indexOf(key);
    $('#epStepCount').textContent = `ধাপ ${toBn(i + 1)} / ${toBn(keys.length)}`;
    $('#epPrev').disabled = i === 0;
    $('#epNext').hidden = i === keys.length - 1;
    if (hash) history.replaceState(null, '', `#${key}`);
    if (scroll) {
      const pane = $(`[data-ep-pane="${key}"]`);
      const top = pane.getBoundingClientRect().top;
      if (top < ((topbar === null || topbar === void 0 ? void 0 : topbar.offsetHeight) || 70) + 60) pane.scrollIntoView({
        block: 'start',
        behavior: reduceMotion ? 'auto' : 'smooth'
      });
    }
  }
  tabs.forEach(t => t.addEventListener('click', () => openTab(t.dataset.epTab)));
  $('#epTabs').addEventListener('keydown', e => {
    if (!['ArrowRight', 'ArrowLeft', 'Home', 'End'].includes(e.key)) return;
    e.preventDefault();
    const i = keys.indexOf(current);
    const n = e.key === 'Home' ? 0 : e.key === 'End' ? keys.length - 1 : (i + (e.key === 'ArrowRight' ? 1 : -1) + keys.length) % keys.length;
    openTab(keys[n], {
      focus: true,
      scroll: false
    });
  });
  $('#epPrev').addEventListener('click', () => openTab(keys[Math.max(0, keys.indexOf(current) - 1)]));
  $('#epNext').addEventListener('click', () => {
    const pane = $(`[data-ep-pane="${current}"]`);
    let bad = null;
    $$('input:not([type=file]):not([type=radio]):not([type=checkbox]), select, textarea', pane).forEach(el => {
      const m = msgFor(el);
      showError(el, m);
      if (m && !bad) bad = el;
    });
    refreshTabs();
    if (bad) {
      bad.focus();
      toast('পরের ধাপে যাওয়ার আগে চিহ্নিত তথ্যগুলো ঠিক করুন।', 'error');
      return;
    }
    openTab(keys[Math.min(keys.length - 1, keys.indexOf(current) + 1)]);
  });
  addEventListener('hashchange', () => {
    const k = location.hash.slice(1);
    if (keys.includes(k) && k !== current) openTab(k, {
      hash: false
    });
  });
  function refreshTabs() {
    tabs.forEach(t => {
      const key = t.dataset.epTab;
      const pane = $(`[data-ep-pane="${key}"]`);
      let state = '';
      if (key === 'documents') {
        const has = id => ST[id].file || docOf(id).existing && !ST[id].removed;
        state = has('nidFront') && has('nidBack') ? 'done' : '';
      } else if (key !== 'review') {
        const cs = $$('input:not([type=file]):not([type=radio]):not([type=checkbox]), select, textarea', pane);
        if (cs.some(c => c.getAttribute('aria-invalid') === 'true')) state = 'error';else if (cs.every(c => !msgFor(c))) state = 'done';
      }
      if (state) t.dataset.state = state;else delete t.dataset.state;
    });
  }

  /* ------------------------------------------------------------------ progress */
  function refreshProgress() {
    const cs = allControls().filter(el => el.name && !el.name.endsWith('[]'));
    const edu = eduItems()[0] || {};
    let total = cs.length + 1 + 4 + 1; // + gender + 4 docs + photo
    let filled = cs.filter(c => c.value.trim() && c.value !== '').length + ($('input[name="gender"]:checked') ? 1 : 0);
    filled += DOCS.filter(d => ST[d.id].file || d.existing && !ST[d.id].removed).length + 1;
    total += 1;
    filled += edu.degree ? 1 : 0;
    const pct = Math.min(100, Math.round(filled / total * 100));
    $('#epRing').style.setProperty('--pct', String(pct));
    const p = $('#epPct');
    p.textContent = `${toBn(pct)}%`;
    p.setAttribute('aria-valuenow', String(pct));
    $('#epMeterNote').textContent = pct >= 100 ? 'অভিনন্দন! আপনার প্রোফাইল ১০০% সম্পূর্ণ।' : `আরও ${toBn(total - filled)}টি তথ্য দিলে প্রোফাইল ১০০% সম্পূর্ণ হবে।`;
  }

  /* ------------------------------------------------------------------ change tracking */
  let baseline = null;
  let dirty = false;
  let raf = 0,
    draftTimer = 0;
  const docsChanged = () => DOCS.some(d => ST[d.id].file || ST[d.id].removed) || !!avFile;
  function changedFields() {
    const now = collect();
    const out = [];
    Object.keys(now).forEach(k => {
      var _baseline$k;
      if (k === 'education') return;
      if (((_baseline$k = baseline[k]) !== null && _baseline$k !== void 0 ? _baseline$k : '') !== now[k]) out.push(k);
    });
    if (!sameData(baseline.education, now.education)) out.push('education');
    return out;
  }
  function sensitiveChanged() {
    const names = [];
    ['fullName', 'nameEn', 'dob', 'nid'].forEach(id => {
      var _baseline$id;
      if (((_baseline$id = baseline[id]) !== null && _baseline$id !== void 0 ? _baseline$id : '') !== $(`#${id}`).value) names.push($(`#${id}`).closest('.ep-field').dataset.sensitive);
    });
    if (ST.nidFront.file || ST.nidBack.file) names.push('NID ডকুমেন্ট');
    return names;
  }
  function touch() {
    cancelAnimationFrame(raf);
    raf = requestAnimationFrame(() => {
      const now = collect();
      $$('.ep-field', form).forEach(f => {
        var _baseline$c$name;
        const c = $('input:not([type=radio]):not([type=checkbox]), select, textarea', f);
        if (c && c.name && !c.name.endsWith('[]')) f.classList.toggle('is-changed', ((_baseline$c$name = baseline[c.name]) !== null && _baseline$c$name !== void 0 ? _baseline$c$name : '') !== c.value);
      });
      dirty = changedFields().length > 0 || docsChanged();
      $('#epDirty').hidden = !dirty;
      refreshProgress();
      refreshTabs();
      clearTimeout(draftTimer);
      if (dirty) draftTimer = setTimeout(() => write(DRAFT, {
        data: collect(),
        at: Date.now()
      }), 700);else drop(DRAFT);
    });
  }
  addEventListener('beforeunload', e => {
    if (dirty) {
      e.preventDefault();
      e.returnValue = '';
    }
  });

  /* ------------------------------------------------------------------ review */
  const GROUPS = [{
    tab: 'personal',
    title: 'ব্যক্তিগত তথ্য',
    rows: ['fullName', 'nameEn', 'fatherName', 'motherName', 'dob', 'gender', 'marital', 'blood', 'nid', 'mobile', 'altMobile', 'email', 'nationality', 'religion', 'birthDistrict', 'birthUpazila']
  }, {
    tab: 'professional',
    title: 'পেশাগত তথ্য',
    rows: ['designation', 'institution', 'institutionType', 'subject', 'joiningDate', 'employeeId', 'workDistrict', 'workUpazila']
  }, {
    tab: 'organization',
    title: 'সাংগঠনিক তথ্য',
    rows: ['organization', 'memberNo', 'memberType', 'committeeRole', 'unit', 'membershipDate']
  }, {
    tab: 'address',
    title: 'ঠিকানা ও যোগাযোগ',
    rows: ['presentAddress', 'presentDistrict', 'presentUpazila', 'permanentAddress', 'permanentDistrict', 'permanentUpazila']
  }];
  const labelOf = id => {
    if (id === 'gender') return 'লিঙ্গ';
    const l = $(`label[for="${id}"]`);
    if (!l) return id;
    const c = l.cloneNode(true);
    $$('.ep-star, .ep-lock', c).forEach(x => x.remove());
    return c.textContent.trim();
  };
  const showVal = (id, v) => /^(dob|joiningDate|membershipDate)$/.test(id) ? fmtDate(v) : v;
  function renderReview() {
    const now = collect();
    const root = $('#epReview');
    let missing = 0;
    const groups = GROUPS.map(g => {
      const dl = h('dl');
      g.rows.forEach(id => {
        var _baseline$id2;
        const el = $(`#${id}`);
        const val = id === 'gender' ? now.gender : now[id];
        const changed = ((_baseline$id2 = baseline[id]) !== null && _baseline$id2 !== void 0 ? _baseline$id2 : '') !== val;
        const bad = el && (el.required && !String(val).trim() || val && msgFor(el));
        if (bad) missing += 1;
        const dd = h('dd', {
          class: !val && el !== null && el !== void 0 && el.required ? 'is-empty' : ''
        }, val ? showVal(id, val) : el !== null && el !== void 0 && el.required ? 'পূরণ করা হয়নি' : '—');
        if (changed && baseline[id]) dd.append(h('s', {
          text: `আগে: ${showVal(id, baseline[id])}`
        }));
        dl.append(h('div', {
          class: changed ? 'is-chg' : ''
        }, h('dt', {
          text: labelOf(id)
        }), dd));
      });
      return h('section', {
        class: 'ep-rv'
      }, h('header', {}, h('b', {
        text: g.title
      }), h('button', {
        type: 'button',
        class: 'ep-link',
        onclick: () => openTab(g.tab)
      }, icon('fa-solid fa-pen'), ' সম্পাদনা')), dl);
    });
    const edu = h('dl');
    now.education.forEach((e, i) => {
      const line = [e.degree, e.degreeSubject && `(${e.degreeSubject})`, e.degreeInstitute, e.degreeYear && `— ${e.degreeYear}`].filter(Boolean).join(' ');
      const bad = e.degreeYear && msgFor($$('[data-edu-year]')[i]);
      if (bad) missing += 1;
      edu.append(h('div', {}, h('dt', {
        text: `শিক্ষাগত যোগ্যতা ${toBn(i + 1)}`
      }), h('dd', {
        class: line ? '' : 'is-empty'
      }, line || 'তথ্য দেওয়া হয়নি')));
    });
    groups.push(h('section', {
      class: 'ep-rv'
    }, h('header', {}, h('b', {
      text: 'শিক্ষাগত যোগ্যতা'
    }), h('button', {
      type: 'button',
      class: 'ep-link',
      onclick: () => openTab('education')
    }, icon('fa-solid fa-pen'), ' সম্পাদনা')), edu));
    const dd = h('dl');
    DOCS.forEach(d => {
      const s = ST[d.id];
      const txt = s.file ? `নতুন: ${s.file.name}` : s.removed ? 'মুছে ফেলা হবে' : d.existing ? `বিদ্যমান: ${d.existing.name}` : 'আপলোড করা হয়নি';
      dd.append(h('div', {
        class: s.file || s.removed ? 'is-chg' : ''
      }, h('dt', {
        text: d.title
      }), h('dd', {
        text: txt
      })));
    });
    groups.push(h('section', {
      class: 'ep-rv'
    }, h('header', {}, h('b', {
      text: 'ডকুমেন্টস'
    }), h('button', {
      type: 'button',
      class: 'ep-link',
      onclick: () => openTab('documents')
    }, icon('fa-solid fa-pen'), ' সম্পাদনা')), dd));
    root.replaceChildren(...groups);
    const st = $('#epReviewStatus');
    const sens = sensitiveChanged();
    const nChanged = changedFields().length + DOCS.filter(d => ST[d.id].file || ST[d.id].removed).length + (avFile ? 1 : 0);
    st.replaceChildren(missing ? h('div', {
      class: 'is-bad'
    }, icon('fa-solid fa-circle-exclamation'), h('span', {}, h('b', {
      text: `${toBn(missing)}টি তথ্য অসম্পূর্ণ বা ভুল`
    }), 'লাল চিহ্নিত তথ্য ঠিক করে নিন, তারপর জমা দিন।')) : h('div', {
      class: 'is-ok'
    }, icon('fa-solid fa-circle-check'), h('span', {}, h('b', {
      text: 'সব আবশ্যক তথ্য পূরণ হয়েছে'
    }), nChanged ? `${toBn(nChanged)}টি পরিবর্তন সংরক্ষণের অপেক্ষায় আছে (হলুদ চিহ্নিত)।` : 'বর্তমানে কোনো পরিবর্তন নেই।')), sens.length ? h('div', {
      class: 'is-warn'
    }, icon('fa-solid fa-lock'), h('span', {}, h('b', {
      text: 'অনুমোদন প্রয়োজন'
    }), `${sens.join(', ')} পরিবর্তনের জন্য কর্তৃপক্ষের যাচাই লাগবে।`)) : null);
  }

  /* ------------------------------------------------------------------ banner */
  const banner = $('#epBanner');
  const showBanner = (kind, text, actionLabel, action) => {
    banner.dataset.kind = kind;
    banner.replaceChildren(icon(kind === 'ok' ? 'fa-solid fa-circle-check' : 'fa-solid fa-circle-info'), h('span', {
      text
    }), actionLabel ? h('button', {
      type: 'button',
      text: actionLabel,
      onclick: action
    }) : null);
    banner.hidden = false;
  };

  /* ------------------------------------------------------------------ save / submit / reset / cancel */
  function resetToBaseline() {
    apply(baseline);
    DOCS.forEach(d => {
      clearFile(d.id);
      ST[d.id].removed = false;
    });
    resetAvatar(true);
    allControls().forEach(el => showError(el, ''));
    same.checked = pairs.every(([a, b]) => a.value === b.value);
    syncAddress();
    nidHint();
    renderDocs();
    renderNid();
    drop(DRAFT);
    touch();
  }
  function save({
    quiet = false
  } = {}) {
    if (!validateAll()) return false;
    const sens = sensitiveChanged();
    const data = collect();
    if (!write(STORE, {
      data,
      savedAt: new Date().toISOString()
    })) {
      toast('ব্রাউজারে তথ্য সংরক্ষণ করা যায়নি।', 'error');
      return false;
    }
    baseline = data;
    drop(DRAFT);
    banner.hidden = true;
    touch();
    if (!quiet) {
      toast('আপনার প্রোফাইলের তথ্য সংরক্ষণ করা হয়েছে।');
      if (sens.length) showBanner('warn', `${sens.join(', ')} পরিবর্তনের জন্য অনুমোদন প্রয়োজন। কার্যকর করতে “অনুমোদনের জন্য জমা দিন” চাপুন।`);
    }
    return true;
  }
  const busy = (btn, on) => {
    btn.classList.toggle('is-busy', on);
    btn.disabled = on;
  };
  $('#epSave').addEventListener('click', () => {
    const btn = $('#epSave');
    busy(btn, true);
    setTimeout(() => {
      save();
      busy(btn, false);
    }, 250);
  });
  $('#epSubmit').addEventListener('click', () => {
    if (!validateAll()) return;
    if (!dirty && !read(DRAFT)) {
      toast('জমা দেওয়ার মতো কোনো নতুন পরিবর্তন নেই।', 'error');
      return;
    }
    if (!$('#confirmAccuracy').checked) {
      openTab('review');
      $('#confirmAccuracy').focus();
      toast('জমা দেওয়ার আগে তথ্য সঠিক হওয়ার সম্মতি দিন।', 'error');
      return;
    }
    const sens = sensitiveChanged();
    const body = h('div', {
      class: 'ep-pv'
    }, h('p', {
      text: 'আপনার সংশোধিত তথ্য কর্তৃপক্ষের কাছে অনুমোদনের জন্য পাঠানো হবে।'
    }), sens.length ? h('ul', {}, ...sens.map(s => h('li', {
      text: `${s} — যাচাই প্রয়োজন`
    }))) : null);
    confirmBox({
      title: 'অনুমোদনের জন্য জমা দেবেন?',
      body,
      confirmLabel: 'জমা দিন',
      cancelLabel: 'আবার দেখি',
      onConfirm: () => {
        const btn = $('#epSubmit');
        busy(btn, true);
        setTimeout(() => {
          const ok = save({
            quiet: true
          });
          busy(btn, false);
          if (!ok) return;
          const at = new Date().toISOString();
          write(SUBMIT, {
            at,
            fields: sens
          });
          $('#confirmAccuracy').checked = false;
          showBanner('ok', `আপনার সংশোধন জমা হয়েছে (${new Date(at).toLocaleString('bn-BD', {
            dateStyle: 'medium',
            timeStyle: 'short'
          })})। অনুমোদনের অপেক্ষায় আছে।`, 'বুঝেছি', () => {
            banner.hidden = true;
          });
          toast('ডেমো: অনুমোদনের জন্য জমা দেওয়া হয়েছে। বাস্তব জমার জন্য সার্ভার API সংযোগ প্রয়োজন।');
          scrollTo({
            top: 0,
            behavior: reduceMotion ? 'auto' : 'smooth'
          });
        }, 400);
      }
    });
  });
  $$('[data-ep-reset]').forEach(b => b.addEventListener('click', () => {
    if (!dirty) {
      toast('কোনো পরিবর্তন করা হয়নি।');
      return;
    }
    confirmBox({
      title: 'রিসেট করবেন?',
      body: 'সব অসংরক্ষিত পরিবর্তন বাদ দিয়ে সর্বশেষ সংরক্ষিত অবস্থায় ফেরা হবে।',
      confirmLabel: 'রিসেট করুন',
      cancelLabel: 'থাকুক',
      danger: true,
      onConfirm: () => {
        resetToBaseline();
        openTab('personal');
        toast('ফর্ম সর্বশেষ সংরক্ষিত অবস্থায় ফিরেছে।');
      }
    });
  }));
  $$('[data-ep-cancel]').forEach(b => b.addEventListener('click', () => {
    const go = () => {
      dirty = false;
      location.href = 'profile.html';
    };
    if (!dirty) go();else confirmBox({
      title: 'পরিবর্তন বাতিল করবেন?',
      body: 'আপনার অসংরক্ষিত পরিবর্তনগুলো হারিয়ে যাবে।',
      confirmLabel: 'বাতিল করে ফিরুন',
      cancelLabel: 'সম্পাদনা চালিয়ে যান',
      danger: true,
      onConfirm: () => {
        drop(DRAFT);
        go();
      }
    });
  }));

  /* ------------------------------------------------------------------ init */
  const initial = (() => {
    setEducation(null);
    return collect();
  })();
  const saved = read(STORE);
  if (saved !== null && saved !== void 0 && saved.data) {
    apply(saved.data);
    baseline = collect();
  } else baseline = initial;
  same.checked = pairs.every(([a, b]) => a.value && a.value === b.value);
  syncAddress();
  nidHint();
  const draft = read(DRAFT);
  const savedAt = saved !== null && saved !== void 0 && saved.savedAt ? Date.parse(saved.savedAt) : 0;
  if (draft !== null && draft !== void 0 && draft.data && draft.at > savedAt && !sameData(draft.data, baseline)) {
    apply(draft.data);
    same.checked = pairs.every(([a, b]) => a.value && a.value === b.value);
    syncAddress();
    nidHint();
    showBanner('info', 'আপনার অসমাপ্ত খসড়া ফিরিয়ে আনা হয়েছে।', 'খসড়া বাদ দিন', () => {
      resetToBaseline();
      banner.hidden = true;
    });
  } else {
    const sub = read(SUBMIT);
    if (sub !== null && sub !== void 0 && sub.at) showBanner('info', `আপনার সর্বশেষ সংশোধনের অনুরোধ অনুমোদনের অপেক্ষায় আছে (${new Date(sub.at).toLocaleString('bn-BD', {
      dateStyle: 'medium',
      timeStyle: 'short'
    })})।`, 'লুকান', () => {
      banner.hidden = true;
    });
  }
  renderDocs();
  renderNid();
  openTab(keys.includes(location.hash.slice(1)) ? location.hash.slice(1) : keys[0], {
    hash: false,
    scroll: false
  });
  touch();
})();
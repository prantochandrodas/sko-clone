(() => {
    const stack = document.getElementById('appNotifications');
    if (!stack) { return; }
    const show = ({message, type = 'info', title, duration = 7000, onClose} = {}) => {
        const template = document.getElementById('appNotifyTemplate-' + type);
        if (!template) { return null; }
        const root = template.content.firstElementChild.cloneNode(true);
        const paragraphs = root.querySelectorAll('p');
        paragraphs[0].textContent = title ?? stack.dataset['title' + type[0].toUpperCase() + type.slice(1)];
        paragraphs[1].textContent = String(message ?? '');
        root.setAttribute('role', type === 'error' ? 'alert' : 'status');
        root.setAttribute('data-no-translate', '');
        let timer;
        const close = () => {
            window.clearTimeout(timer);
            root.remove();
            onClose?.();
        };
        const button = root.querySelector('button');
        button.type = 'button';
        button.setAttribute('aria-label', stack.dataset.closeLabel);
        button.addEventListener('click', close);
        stack.append(root);
        if (duration > 0) { timer = window.setTimeout(close, duration); }
        return {root, close};
    };
    const confirm = message => new Promise(resolve => {
        let settled = false;
        const focused = document.activeElement;
        let notification;
        const finish = accepted => {
            if (settled) { return; }
            settled = true;
            document.removeEventListener('keydown', escape);
            notification?.root.remove();
            if (!accepted) { focused?.focus(); }
            resolve(accepted);
        };
        const escape = event => {
            if (event.key === 'Escape') { event.preventDefault(); finish(false); }
        };
        notification = show({type: 'warning', title: stack.dataset.confirmTitle, message, duration: 0, onClose: () => finish(false)});
        if (!notification) { finish(false); return; }
        const actions = document.createElement('div');
        actions.className = 'app-notify-actions';
        const cancel = document.createElement('button');
        cancel.type = 'button';
        cancel.textContent = stack.dataset.cancelLabel;
        cancel.addEventListener('click', () => finish(false));
        const accept = document.createElement('button');
        accept.type = 'button';
        accept.className = 'app-notify-confirm';
        accept.textContent = stack.dataset.confirmLabel;
        accept.addEventListener('click', () => finish(true));
        actions.append(cancel, accept);
        notification.root.querySelector('[x-data]').append(actions);
        document.addEventListener('keydown', escape);
        cancel.focus();
    });
    window.appNotify = {
        show,
        success: message => show({type: 'success', message}),
        error: message => show({type: 'error', message, duration: 12000}),
        warning: message => show({type: 'warning', message}),
        info: message => show({type: 'info', message}),
        confirm,
    };
    stack.querySelectorAll('.notify button').forEach(button => {
        button.type = 'button';
        button.setAttribute('aria-label', stack.dataset.closeLabel);
        button.addEventListener('click', () => button.closest('.notify')?.remove());
    });
    const translate = message => typeof window.ui === 'function' ? window.ui(message) : message;
    let lastValidation = -Infinity;
    document.addEventListener('invalid', event => {
        event.preventDefault();
        if (performance.now() - lastValidation < 300) { return; }
        lastValidation = performance.now();
        event.target.setAttribute('aria-invalid', 'true');
        const field = event.target;
        const label = Array.from(field.labels || []).map(label => label.textContent.trim()).join(' ').replace(/\s+/g, ' ');
        const message = stack.dataset.validationMessage || translate('Please check the highlighted field');
        window.appNotify.error([message, label, field.validationMessage].filter(Boolean).join(' — '));
        queueMicrotask(() => {
            const select2 = field.classList.contains('select2-hidden-accessible') ? field.nextElementSibling?.querySelector('.select2-selection') : null;
            const target = select2 || field;
            target.scrollIntoView({block: 'center', behavior: 'smooth'});
            target.focus({preventScroll: true});
        });
    }, true);
    document.addEventListener('DOMContentLoaded', () => {
        const approved = new WeakSet();
        const pending = new WeakSet();
        document.querySelectorAll('form[data-confirm]').forEach(form => {
            form.addEventListener('submit', event => {
                if (approved.has(form)) { approved.delete(form); return; }
                event.preventDefault();
                if (pending.has(form)) { return; }
                pending.add(form);
                confirm(form.dataset.confirm).then(accepted => {
                    pending.delete(form);
                    if (accepted) { approved.add(form); form.requestSubmit(); }
                });
            });
        });
        document.querySelectorAll('[data-notify-message]').forEach(element => {
            let previous = '';
            const report = () => {
                const message = element.textContent.trim();
                if (message && message !== previous) {
                    window.appNotify[element.dataset.notifyMessage === 'error' ? 'error' : 'info'](translate(message));
                }
                previous = message;
            };
            new MutationObserver(report).observe(element, {childList: true, characterData: true, subtree: true});
        });
    });
})();

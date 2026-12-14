'use strict';

document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('togglePassword');
    const password = document.getElementById('password');

    toggle?.addEventListener('click', () => {
        const reveal = password.type === 'password';
        password.type = reveal ? 'text' : 'password';
        toggle.textContent = reveal ? window.ui('লুকান') : window.ui('দেখুন');
        toggle.setAttribute('aria-label', reveal ? window.ui('Hide password') : window.ui('Show password'));
        toggle.setAttribute('aria-pressed', String(reveal));
    });
});

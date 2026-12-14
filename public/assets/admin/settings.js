'use strict';

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('settingsForm');
    if (!form) { return; }
    const previews = new Map();

    form.querySelectorAll('[data-branding-preview]').forEach((input) => {
        const key = input.dataset.brandingPreview;
        const preview = document.getElementById(key + 'Preview');
        const placeholder = form.querySelector('[data-placeholder="' + key + '"]');
        const original = { src: preview.getAttribute('src'), hidden: preview.hidden };
        previews.set(key, { original, preview, placeholder, url: null });

        input.addEventListener('change', () => {
            const state = previews.get(key);
            if (state.url) { URL.revokeObjectURL(state.url); state.url = null; }
            const file = input.files[0];
            const allowedTypes = input.accept ? input.accept.split(',').map((type) => type.trim()) : ['image/jpeg', 'image/png', 'image/webp'];
            if (!file || !allowedTypes.includes(file.type)) {
                if (original.src) { preview.src = original.src; }
                preview.hidden = original.hidden;
                if (placeholder) { placeholder.hidden = !original.hidden; }
                return;
            }
            state.url = URL.createObjectURL(file);
            preview.src = state.url;
            preview.hidden = false;
            if (placeholder) { placeholder.hidden = true; }
        });
    });
    form.addEventListener('reset', () => {
        previews.forEach((state) => {
            if (state.url) { URL.revokeObjectURL(state.url); state.url = null; }
            if (state.original.src) { state.preview.src = state.original.src; }
            state.preview.hidden = state.original.hidden;
            if (state.placeholder) { state.placeholder.hidden = !state.original.hidden; }
        });
    });
    window.addEventListener('pagehide', () => {
        previews.forEach((state) => { if (state.url) { URL.revokeObjectURL(state.url); } });
    });
});

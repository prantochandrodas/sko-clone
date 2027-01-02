jQuery(function ($) {
    const form = document.querySelector('[data-website-editor]');
    if (!form) { return; }
    $(form).find('.js-select2').select2({width: '100%', language: document.documentElement.lang === 'bn' ? 'bn' : 'en', minimumResultsForSearch: 8});
    const sectionSelect = form.querySelector('[data-section-select]');
    const source = form.querySelector('[data-statistic-source]');
    const setVisibility = (element, visible) => {
        element.hidden = !visible;
        element.querySelectorAll('input, textarea, select').forEach(control => {
            if (!control.hasAttribute('data-original-required')) { control.dataset.originalRequired = control.required ? '1' : '0'; }
            control.disabled = !visible;
            control.required = visible && control.dataset.originalRequired === '1';
        });
    };
    const updateFields = () => {
        const section = sectionSelect ? sectionSelect.value : form.dataset.section;
        form.querySelectorAll('[data-show-groups]').forEach(element => setVisibility(element, element.dataset.showGroups.split(' ').includes(section)));
        const custom = form.querySelector('[data-custom-number]');
        if (custom && source) { setVisibility(custom, source.value === 'custom'); }
    };
    $(sectionSelect).on('change', updateFields);
    $(source).on('change', updateFields);
    updateFields();
    const upload = form.querySelector('[data-image-input]');
    const preview = form.querySelector('[data-image-preview]');
    let objectUrl = null;
    if (upload && preview) {
        upload.addEventListener('change', () => {
            const file = upload.files[0];
            if (!file || !file.type.startsWith('image/')) { return; }
            if (objectUrl) { URL.revokeObjectURL(objectUrl); }
            objectUrl = URL.createObjectURL(file);
            preview.src = objectUrl;
            preview.hidden = false;
            const placeholder = form.querySelector('[data-image-placeholder]');
            if (placeholder) { placeholder.hidden = true; }
        });
    }
    const sigUpload = form.querySelector('[data-signature-input]');
    const sigPreview = form.querySelector('[data-signature-preview]');
    let sigObjectUrl = null;
    if (sigUpload && sigPreview) {
        sigUpload.addEventListener('change', () => {
            const file = sigUpload.files[0];
            if (!file || !file.type.startsWith('image/')) { return; }
            if (sigObjectUrl) { URL.revokeObjectURL(sigObjectUrl); }
            sigObjectUrl = URL.createObjectURL(file);
            sigPreview.src = sigObjectUrl;
            sigPreview.hidden = false;
            const placeholder = form.querySelector('[data-signature-placeholder]');
            if (placeholder) { placeholder.hidden = true; }
        });
    }
});

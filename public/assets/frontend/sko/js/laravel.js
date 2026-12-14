document.addEventListener('DOMContentLoaded', function () {
    if (window.jQuery && jQuery.fn.select2) {
        window.skoSelect2Language = Object.fromEntries(Object.entries(window.skoSelect2Messages).map(function ([key, value]) { return [key, function () { return value; }]; }));
        jQuery('select').each(function () {
            const field = this;
            jQuery(field).select2({ width: '100%', language: window.skoSelect2Language, dropdownParent: jQuery(field).closest('.modal').length ? jQuery(field).closest('.modal') : jQuery(document.body) });
            jQuery(field).on('change.select2Bridge', function (event) {
                if (event.originalEvent) { return; }
                field.dispatchEvent(new Event('change', { bubbles: true }));
            });
        });
    }
    // Preview-only forms never send personal information through a GET request.
    document.querySelectorAll('form[data-design-preview]').forEach(function (form) {
        form.addEventListener('submit', function (event) { event.preventDefault(); });
    });
    document.querySelectorAll('.locale-switch select').forEach(function (field) {
        field.addEventListener('change', function () { field.form.submit(); });
    });
});

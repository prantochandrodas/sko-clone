jQuery(function ($) {
    $('[data-pagination-size]').select2({
        width: '108px', minimumResultsForSearch: Infinity,
        language: document.documentElement.lang === 'bn' ? 'bn' : 'en'
    }).on('change', function () { this.form.requestSubmit(); });
    $('[data-pagination-jump]').on('change', function () {
        if (this.value && this.checkValidity()) { this.form.requestSubmit(); }
    });
});

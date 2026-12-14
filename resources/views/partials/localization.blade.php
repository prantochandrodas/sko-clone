<script>
window.appLocale = {{ Illuminate\Support\Js::from(app()->getLocale()) }};
window.translations = {{ Illuminate\Support\Js::from(app(App\Helpers\Translations::class)->all()) }};
window.normalizeTranslationKeyword = keyword => /[—।←]/u.test(keyword) || keyword.includes('/') ? keyword.replace(/[—।←]/gu, ' ').replaceAll('/', ' ').replace(/[ \t]+/g, ' ').trim() : keyword;
window.ui = (keyword, replacements = {}) => {
    let text = window.translations[window.normalizeTranslationKeyword(keyword)]?.[window.appLocale] ?? keyword;
    Object.entries(replacements).forEach(([key, value]) => text = text.replaceAll(':' + key, String(value)));
    return text;
};
</script>
<script src="{{ asset('assets/admin/localization.js') }}" defer></script>

<script>
    window.skoFrontendBase = {{ Illuminate\Support\Js::from(asset('assets/frontend/sko').'/') }};
    window.skoAsset = function (path) { return new URL(path, window.skoFrontendBase).href; };
    window.skoRoutes = {{ Illuminate\Support\Js::from(['home' => route('home'), 'verifyMember' => route('frontend.verify-member')]) }};
    window.skoSelect2Messages = {{ Illuminate\Support\Js::from(['noResults' => ui('No results found'), 'searching' => ui('Searching'), 'errorLoading' => ui('The results could not be loaded'), 'loadingMore' => ui('Loading more results')]) }};
</script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" defer></script>
<script src="{{ asset('assets/frontend/sko/js/main.js') }}" defer></script>
<script src="{{ asset('assets/frontend/sko/js/laravel.js') }}" defer></script>

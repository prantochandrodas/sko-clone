<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#052a5c">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', ui('Member dashboard')) | {{ $systemSettings['system_name'] ?? 'SKO' }}</title>
    <link rel="icon" href="{{ $systemBranding['favicon_url'] ?? asset('assets/member/assets/images/favicon.png') }}">
    <link rel="preload" href="{{ asset('assets/member/assets/fonts/NotoSansBengali.woff2') }}" as="font"
        type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('assets/member/assets/vendor/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css">
    <link rel="stylesheet" href="{{ asset('assets/admin/pagination.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/member/css/pages.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/member/css/laravel-member.css') }}">
    @notifyCss
    <link rel="stylesheet" href="{{ asset('assets/admin/notifications.css') }}">
    @stack('styles')
</head>

<body data-page="@yield('data_page', 'index')">
    <a class="skip-link" href="#main">{{ ui('Skip to content') }}</a>

    <div class="app">
        @include('member.partials.sidebar')
        <div class="scrim" id="scrim" hidden></div>

        <div class="main">
            @include('member.partials.topbar')

            <main class="page @yield('main_class')" id="main" tabindex="-1">
                @if (session('success'))
                    <div class="member-flash member-flash--success" role="status">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="member-flash member-flash--error" role="alert">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <div>
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="footer">
                <span>© {{ system_number((int) now()->format('Y')) }} {{ ui('শিক্ষক কর্মচারী ঐক্য জোট (SKO)। সর্বস্বত্ব সংরক্ষিত।') }}</span>
                <span>{{ ui('সদস্য সেবা') }} <b>•</b> {{ ui('নিরাপদ ও নির্ভরযোগ্য') }}</span>
            </footer>
        </div>
    </div>

    @include('member.partials.bottom-nav')

    <div class="toasts" id="toasts" aria-live="polite"></div>

    <dialog class="modal" id="modal" aria-labelledby="modalTitle">
        <div class="modal__head">
            <h2 id="modalTitle"></h2>
            <button class="icon-btn" type="button" data-modal-close aria-label="{{ ui('Close') }}"><i
                    class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal__body" id="modalBody"></div>
        <div class="modal__foot">
            <button class="btn btn--ghost" type="button" id="modalCancel" data-modal-close>{{ ui('Cancel') }}</button>
            <button class="btn btn--primary" type="button" id="modalConfirm">{{ ui('Confirm') }}</button>
        </div>
    </dialog>

    <dialog class="modal palette" id="palette" aria-label="{{ ui('Search page') }}">
        <div class="palette__input">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input id="paletteInput" type="search" placeholder="{{ ui('কোন পেজে যেতে চান?') }}" autocomplete="off"
                aria-label="{{ ui('Search page') }}">
        </div>
        <div class="palette__list" id="paletteList"></div>
    </dialog>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
    <script src="{{ asset('assets/admin/pagination.js') }}"></script>
    <script src="{{ asset('assets/member/js/pages.js') }}"></script>
    <script>
        jQuery(function($) {
            if ($.fn && $.fn.select2) {
                $('select.js-select2, select.select').each(function() {
                    $(this).select2({
                        width: '100%',
                        minimumResultsForSearch: 6,
                        language: document.documentElement.lang === 'bn' ? 'bn' : 'en'
                    }).on('change', function(e) {
                        if (!e.originalEvent) {
                            this.dispatchEvent(new Event('change', { bubbles: true }));
                        }
                    });
                });
            }
        });
    </script>
    @stack('scripts')
    @include('partials.notifications')
</body>

</html>

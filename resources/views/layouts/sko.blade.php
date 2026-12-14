<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $systemSettings['website_title'])</title>
    <meta name="description" content="{{ $systemSettings['meta_description'] ?: $systemSettings[app()->getLocale() === 'en' ? 'slogan_en' : 'slogan_bn'] }}">
    <meta name="keywords" content="{{ $systemSettings['keywords'] }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" href="{{ $systemBranding['favicon_url'] }}">
    <link rel="preload" href="{{ asset('assets/frontend/sko/assets/fonts/NotoSansBengali-VariableFont_wdth,wght.ttf') }}" as="font" type="font/ttf" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css">
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/laravel.css') }}">
    @notifyCss
    <link rel="stylesheet" href="{{ asset('assets/admin/notifications.css') }}">
</head>
<body>
    <a class="visually-hidden-focusable" href="#main-content">{{ ui('Skip to content') }}</a>
    @if($statusOnly ?? false)
        @include('partials.sko.member-header')
    @else
        @include('partials.sko.header')
    @endif
    <div id="main-content" tabindex="-1">
        @yield('content')
    </div>
    @unless($statusOnly ?? false)
        @include('partials.sko.footer')
        @include('partials.sko.mobile-nav')
    @endunless
    <div id="google_translate_element" class="notranslate" translate="no" aria-hidden="true"></div>
    @include('partials.sko.scripts')
    @stack('scripts')
    @include('partials.notifications')
</body>
</html>

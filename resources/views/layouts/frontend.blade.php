<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.frontend.head')
    @notifyCss
    <link rel="stylesheet" href="{{ asset('assets/admin/notifications.css') }}">
</head>
<body>
    <a class="skip-link" href="#main-content">{{ ui('Skip to content') }}</a>
    @include('partials.frontend.header')
    <main id="main-content" class="site-content">
        @yield('content')
    </main>
    @include('partials.frontend.footer')
    @include('partials.frontend.scripts')
    @stack('scripts')
    @include('partials.notifications')
</body>
</html>

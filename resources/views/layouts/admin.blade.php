<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.admin.head')
    @notifyCss
    <link rel="stylesheet" href="{{ asset('assets/admin/notifications.css') }}">
</head>
<body>
    @include('partials.admin.header')
    @include('partials.admin.sidebar')
    <div class="sidebar-overlay" id="overlay"></div>
    <main class="main-content">
        @yield('content')
    </main>
    @include('partials.admin.scripts')
    @stack('scripts')
    @include('partials.notifications')
</body>
</html>

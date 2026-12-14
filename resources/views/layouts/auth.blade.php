<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Login') | {{ $systemSettings['system_name'] }}</title>
    <link rel="icon" href="{{ $systemBranding['favicon_url'] }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/admin/auth.css') }}">
    @notifyCss
    <link rel="stylesheet" href="{{ asset('assets/admin/notifications.css') }}">
</head>
<body>
    <main class="auth-shell">
        <section class="auth-intro" aria-label="{{ $systemSettings['system_name'] }}">
            <a class="auth-brand" href="{{ route('home') }}">@if($systemBranding['logo_url'])<img class="auth-logo" src="{{ $systemBranding['logo_url'] }}" alt="">@else<span aria-hidden="true">✦</span>@endif {{ $systemSettings['short_name'] }}</a>
            <div class="auth-intro-content">
                <span class="auth-eyebrow">{{ mb_strtoupper($systemSettings['system_name']) }}</span>
                <h1>{{ ui('একসাথে, আরও') }}<br>{{ ui('এগিয়ে চলার পথে।') }}</h1>
                <p>{{ $systemSettings[app()->getLocale() === 'en' ? 'slogan_en' : 'slogan_bn'] }}</p>
                <div class="auth-features"><span>{{ ui('সংগঠন') }}</span><span>{{ ui('সদস্য') }}</span><span>{{ ui('ব্যবস্থাপনা') }}</span></div>
            </div>
            <p class="auth-intro-footer">{{ $systemSettings['system_name'] }}</p>
        </section>
        <section class="auth-form-area">
            @include('partials.locale-switch')
@yield('content')
            <p class="auth-footer">{{ ui('&copy;') }} {{ system_now()->format('Y') }} {{ $systemSettings['system_name'] }}</p>
        </section>
    </main>
    @include('partials.localization')
    <script>window.systemSettings = {{ $systemSettingsJson }};</script>
    <script src="{{ asset('assets/admin/auth.js') }}" defer></script>
    @include('partials.notifications')
</body>
</html>

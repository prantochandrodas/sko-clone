<header class="site-header">
    <a class="site-brand" href="{{ route('home') }}">
        @if ($systemBranding['logo_url'])
            <img class="site-logo" src="{{ $systemBranding['logo_url'] }}" alt="">
        @endif {{ $systemSettings['system_name'] }}
    </a>
    <nav aria-label="{{ ui('Main navigation') }}">
        <a href="{{ route('home') }}"
            @if (request()->routeIs('home')) aria-current="page" @endif>{{ ui('Home') }}</a>
        <a href="{{ route('admin.dashboard') }}">{{ ui('Dashboard') }}</a>
        @guest<a href="{{ route('login') }}">{{ ui('Login') }}</a>@endguest
        @include('partials.locale-switch')
    </nav>
</header>

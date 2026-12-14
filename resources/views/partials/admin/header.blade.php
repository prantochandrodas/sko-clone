<header class="topbar"><button class="icon-btn mobile-toggle" id="toggleSidebar"><i
                class="fa-solid fa-bars"></i></button>
        <div class="brand">
            @if($systemBranding['logo_url'])<img class="brand-logo" src="{{ $systemBranding['logo_url'] }}" alt="">@else<div class="brand-symbol"><i class="fa-solid fa-book-open"></i><span>✿</span></div>@endif
        </div>
        <div class="brand-title"><b>{{ $systemSettings['system_name'] }}</b><small>{{ $systemSettings[app()->getLocale() === 'en' ? 'slogan_en' : 'slogan_bn'] }}</small>
        </div>
        <div class="top-search"><input placeholder="{{ ui('সদস্য, সংগঠন, আবেদন, ইউনিয়ন খুঁজুন...') }}"><i
                class="fa-solid fa-magnifying-glass"></i></div>
        <div class="top-actions">
@if(system_feature_enabled('notifications'))
<button class="icon-btn notify" title="{{ ui('Notifications') }}"><i
                    class="fa-regular fa-bell"></i><em>12</em></button>
@endif

@if(system_feature_enabled('messaging'))
<button class="icon-btn notify"
                title="{{ ui('Messages') }}"><i class="fa-regular fa-envelope"></i><em>5</em></button>
@endif
@include('partials.locale-switch')</div>
        <div class="user-profile" data-no-translate>
            <div class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div>
            <div><b>{{ auth()->user()->name }}</b><small>{{ auth()->user()->getRoleNames()->join(', ') ?: 'ব্যবহারকারী' }}</small></div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="icon-btn" type="submit" title="{{ ui('লগআউট') }}" aria-label="{{ ui('Logout') }}"><i class="fa-solid fa-arrow-right-from-bracket"></i></button>
            </form>
        </div>
    </header>

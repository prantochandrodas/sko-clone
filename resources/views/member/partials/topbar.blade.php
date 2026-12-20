@php
    $portalMember = $member ?? request()->user('member')?->member;
    $avatarUrl = $portalMember?->photo_path
        ? asset($portalMember->photo_path)
        : asset('assets/member/assets/images/member-avatar.jpg');
    $portalNoticesCount = $portalNoticeCount ?? \App\Models\Notice::published()->count();
@endphp

<header class="topbar">
    <div class="topbar__left">
        <button class="icon-btn menu-btn" type="button" data-open-menu aria-label="{{ ui('Open menu') }}">
            <i class="fa-solid fa-bars-staggered"></i>
        </button>
        <a class="topbar__brand" href="{{ route('frontend.profile') }}" aria-label="SKO {{ ui('Home') }}">
            <img src="{{ $systemBranding['logo_url'] ?? asset('assets/member/assets/images/logo.png') }}"
                alt="SKO" width="84" height="32">
        </a>
        <div class="org notranslate" translate="no">
            <b>{{ $systemSettings['system_name'] ?? 'শিক্ষক কর্মচারী ঐক্য জোট (SKO)' }}</b>
            <small>{{ ui('শিক্ষক-কর্মচারীর ঐক্য, অধিকার ও কল্যাণ') }}</small>
        </div>
        <span class="portal-pill"><i class="fa-regular fa-user"></i> {{ ui('সদস্য পোর্টাল') }}</span>
        <nav class="breadcrumb" aria-label="{{ ui('Breadcrumb') }}">
            <span>{{ ui('সদস্য পোর্টাল') }}</span>
            <i class="fa-solid fa-chevron-right"></i>
            <b>@yield('breadcrumb', ui('ড্যাশবোর্ড'))</b>
        </nav>
    </div>

    <div class="topbar__right">
        <button class="search-trigger" type="button" data-open-search aria-label="{{ ui('Search') }}">
            <i class="fa-solid fa-magnifying-glass"></i><span>{{ ui('পেজ খুঁজুন…') }}</span><kbd>Ctrl K</kbd>
        </button>
        <button class="icon-btn search-icon" type="button" data-open-search aria-label="{{ ui('Search') }}">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>

        <a class="icon-btn bell" href="{{ route('member.notifications') }}" aria-label="{{ ui('নোটিশ বোর্ড') }}">
            <i class="fa-regular fa-bell"></i>
            @if ($portalNoticesCount > 0)
                <span class="badge-dot">{{ system_number($portalNoticesCount) }}</span>
            @endif
        </a>

        <form method="POST" action="{{ route('locale.update') }}" class="locale-switch-inline notranslate" translate="no"
            aria-label="{{ ui('Language') }}">
            @csrf
            <button type="submit" name="locale" value="bn" lang="bn"
                class="{{ app()->getLocale() === 'bn' ? 'is-active' : '' }}">বাংলা</button>
            <button type="submit" name="locale" value="en" lang="en"
                class="{{ app()->getLocale() === 'en' ? 'is-active' : '' }}">EN</button>
        </form>

        <div class="profile">
            <button class="profile__btn" id="profileBtn" type="button" aria-haspopup="true" aria-expanded="false"
                aria-controls="profileMenu">
                <img src="{{ $avatarUrl }}" alt="{{ $portalMember?->displayName() ?? ui('Profile') }}" width="38"
                    height="38">
                <span class="profile__meta">
                    <b>{{ $portalMember?->displayName() ?? request()->user('member')?->name }}</b>
                    <small>{{ $portalMember?->member_code ?? ui('SKO সদস্য') }}</small>
                </span>
                <i class="fa-solid fa-chevron-down"></i>
            </button>
            <div class="profile__menu" id="profileMenu" hidden>
                <a href="{{ route('member.profile') }}"><i class="fa-regular fa-id-card"></i> {{ ui('আমার প্রোফাইল') }}</a>
                <a href="{{ route('member.edit-profile') }}"><i class="fa-solid fa-pen"></i> {{ ui('প্রোফাইল সম্পাদনা') }}</a>
                <a href="{{ route('member.security') }}"><i class="fa-solid fa-shield-halved"></i> {{ ui('নিরাপত্তা সেটিংস') }}</a>
                <a href="{{ route('home') }}"><i class="fa-solid fa-globe"></i> {{ ui('মূল ওয়েবসাইট') }}</a>
                <hr>
                <form method="POST" action="{{ route('frontend.logout') }}">
                    @csrf
                    <button class="is-danger" type="submit">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i> {{ ui('Logout') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

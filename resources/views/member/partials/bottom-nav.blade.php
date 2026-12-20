@php
    $portalNoticesCount = $portalNoticeCount ?? \App\Models\Notice::published()->count();
@endphp

<nav class="bottom-nav" aria-label="{{ ui('Quick navigation') }}">
    <a class="bottom-nav__item {{ request()->routeIs('frontend.profile', 'member.dashboard') ? 'is-active' : '' }}"
        href="{{ route('frontend.profile') }}">
        <i class="fa-solid fa-house"></i><span>{{ ui('হোম') }}</span>
    </a>
    <a class="bottom-nav__item {{ request()->routeIs('member.services', 'member.payment') ? 'is-active' : '' }}"
        href="{{ route('member.payment') }}">
        <i class="fa-regular fa-credit-card"></i><span>{{ ui('ফি') }}</span>
    </a>
    <a class="bottom-nav__item {{ request()->routeIs('member.id-card') ? 'is-active' : '' }}"
        href="{{ route('member.id-card') }}">
        <i class="fa-solid fa-address-card"></i><span>{{ ui('আইডি') }}</span>
    </a>
    <a class="bottom-nav__item {{ request()->routeIs('member.notifications') ? 'is-active' : '' }}"
        href="{{ route('member.notifications') }}">
        <i class="fa-regular fa-bell"></i><span>{{ ui('নোটিস') }}</span>
        @if ($portalNoticesCount > 0)
            <span class="badge-dot">{{ system_number($portalNoticesCount) }}</span>
        @endif
    </a>
    <button class="bottom-nav__item" type="button" data-open-menu aria-label="{{ ui('Open menu') }}">
        <i class="fa-solid fa-bars"></i><span>{{ ui('মেনু') }}</span>
    </button>
</nav>

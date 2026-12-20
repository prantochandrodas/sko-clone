@php
    $portalMember = $member ?? request()->user('member')?->member;
    $avatarUrl = $portalMember?->photo_path
        ? asset($portalMember->photo_path)
        : asset('assets/member/assets/images/member-avatar.jpg');
    $portalNoticesCount = $portalNoticeCount ?? \App\Models\Notice::published()->count();
@endphp

<aside class="sidebar" id="sidebar" aria-label="{{ ui('Sidebar menu') }}">
    <div class="sidebar__brand">
        <a href="{{ route('frontend.profile') }}" aria-label="SKO {{ ui('Home') }}">
            <img src="{{ asset('assets/member/assets/images/logo-white.png') }}" alt="SKO" width="100" height="38">
        </a>
        <button class="sidebar__close" type="button" data-close-menu aria-label="{{ ui('Close menu') }}">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <div class="sidebar__user">
        <img src="{{ $avatarUrl }}" alt="{{ $portalMember?->displayName() ?? ui('Member') }}" width="44" height="44">
        <div>
            <b>{{ $portalMember?->displayName() ?? request()->user('member')?->name }}</b>
            <small>
                <i class="fa-solid fa-circle-check"></i>
                {{ ui($portalMember?->status === 'active' ? 'যাচাইকৃত সদস্য' : ucfirst((string) ($portalMember?->status ?? 'active'))) }}
            </small>
        </div>
    </div>

    <nav class="nav" aria-label="{{ ui('Main navigation') }}">
        <a class="nav__link {{ request()->routeIs('frontend.profile', 'member.dashboard') ? 'is-active' : '' }}"
            href="{{ route('frontend.profile') }}">
            <i class="fa-solid fa-house"></i><span>{{ ui('ড্যাশবোর্ড') }}</span>
        </a>

        <a class="nav__link {{ request()->routeIs('member.profile', 'member.edit-profile') ? 'is-active' : '' }}"
            href="{{ route('member.profile') }}">
            <i class="fa-regular fa-user"></i><span>{{ ui('আমার প্রোফাইল') }}</span>
        </a>

        <details class="nav__group" @if (request()->routeIs('member.membership', 'member.renewal', 'member.payment', 'member.payment-history')) open @endif>
            <summary class="nav__group-head">
                <i class="fa-regular fa-credit-card"></i><span>{{ ui('সদস্যপদ ও ফি') }}</span>
                <i class="fa-solid fa-chevron-down nav__caret"></i>
            </summary>
            <div class="nav__sub">
                <a class="nav__link nav__link--sub {{ request()->routeIs('member.membership') ? 'is-active' : '' }}"
                    href="{{ route('member.membership') }}">
                    <i class="fa-solid fa-users"></i><span>{{ ui('সদস্যপদ তথ্য') }}</span>
                </a>
                <a class="nav__link nav__link--sub {{ request()->routeIs('member.renewal') ? 'is-active' : '' }}"
                    href="{{ route('member.renewal') }}">
                    <i class="fa-solid fa-arrows-rotate"></i><span>{{ ui('সদস্যপদ নবায়ন') }}</span>
                </a>
                <a class="nav__link nav__link--sub {{ request()->routeIs('member.payment') ? 'is-active' : '' }}"
                    href="{{ route('member.payment') }}">
                    <i class="fa-regular fa-credit-card"></i><span>{{ ui('ফি পরিশোধ') }}</span>
                </a>
                <a class="nav__link nav__link--sub {{ request()->routeIs('member.payment-history') ? 'is-active' : '' }}"
                    href="{{ route('member.payment-history') }}">
                    <i class="fa-solid fa-clock-rotate-left"></i><span>{{ ui('পেমেন্ট ইতিহাস') }}</span>
                </a>
            </div>
        </details>

        <details class="nav__group" @if (request()->routeIs('member.services', 'member.application', 'member.tracking', 'member.requests')) open @endif>
            <summary class="nav__group-head">
                <i class="fa-solid fa-file-signature"></i><span>{{ ui('সেবাসমূহের আবেদন') }}</span>
                <i class="fa-solid fa-chevron-down nav__caret"></i>
            </summary>
            <div class="nav__sub">
                <a class="nav__link nav__link--sub {{ request()->routeIs('member.services') ? 'is-active' : '' }}"
                    href="{{ route('member.services') }}">
                    <i class="fa-solid fa-hand-holding-heart"></i><span>{{ ui('সেবা আবেদন') }}</span>
                </a>
                <a class="nav__link nav__link--sub {{ request()->routeIs('member.application') ? 'is-active' : '' }}"
                    href="{{ route('member.application') }}">
                    <i class="fa-regular fa-file-lines"></i><span>{{ ui('সদস্যপদ আবেদন') }}</span>
                </a>
                <a class="nav__link nav__link--sub {{ request()->routeIs('member.tracking') ? 'is-active' : '' }}"
                    href="{{ route('member.tracking') }}">
                    <i class="fa-solid fa-list-check"></i><span>{{ ui('আবেদনের অবস্থা') }}</span>
                </a>
                <a class="nav__link nav__link--sub {{ request()->routeIs('member.requests') ? 'is-active' : '' }}"
                    href="{{ route('member.requests') }}">
                    <i class="fa-solid fa-inbox"></i><span>{{ ui('আমার সেবা অনুরোধ') }}</span>
                </a>
            </div>
        </details>

        <a class="nav__link {{ request()->routeIs('member.events') ? 'is-active' : '' }}"
            href="{{ route('member.events') }}">
            <i class="fa-regular fa-calendar-check"></i><span>{{ ui('অনুষ্ঠান ও নিবন্ধন') }}</span>
        </a>

        <details class="nav__group" @if (request()->routeIs('member.id-card', 'member.edit-profile')) open @endif>
            <summary class="nav__group-head">
                <i class="fa-solid fa-file-circle-check"></i><span>{{ ui('সনদপত্র ও ডকুমেন্ট') }}</span>
                <i class="fa-solid fa-chevron-down nav__caret"></i>
            </summary>
            <div class="nav__sub">
                <a class="nav__link nav__link--sub {{ request()->routeIs('member.id-card') ? 'is-active' : '' }}"
                    href="{{ route('member.id-card') }}">
                    <i class="fa-solid fa-address-card"></i><span>{{ ui('ডিজিটাল আইডি কার্ড') }}</span>
                </a>
                <a class="nav__link nav__link--sub {{ request()->routeIs('member.edit-profile') ? 'is-active' : '' }}"
                    href="{{ route('member.edit-profile') }}">
                    <i class="fa-solid fa-pen-to-square"></i><span>{{ ui('প্রোফাইল সম্পাদনা') }}</span>
                </a>
            </div>
        </details>

        <a class="nav__link {{ request()->routeIs('member.notifications') ? 'is-active' : '' }}"
            href="{{ route('member.notifications') }}">
            <i class="fa-regular fa-newspaper"></i><span>{{ ui('সংবাদ ও নোটিশ') }}</span>
            @if ($portalNoticesCount > 0)
                <span class="nav__badge nav__badge--red">{{ system_number($portalNoticesCount) }}</span>
            @endif
        </a>

        <a class="nav__link" href="{{ route('frontend.publications') }}" target="_blank" rel="noopener">
            <i class="fa-solid fa-book-open"></i><span>{{ ui('প্রকাশনা (পত্রিকা)') }}</span>
        </a>

        <a class="nav__link {{ request()->routeIs('member.committee') ? 'is-active' : '' }}"
            href="{{ route('member.committee') }}">
            <i class="fa-solid fa-people-group"></i><span>{{ ui('সহযোগী সংগঠন ও কমিটি') }}</span>
        </a>

        <a class="nav__link {{ request()->routeIs('member.security') ? 'is-active' : '' }}"
            href="{{ route('member.security') }}">
            <i class="fa-solid fa-shield-halved"></i><span>{{ ui('নিরাপত্তা সেটিংস') }}</span>
        </a>

        <a class="nav__link" href="{{ route('home') }}">
            <i class="fa-solid fa-globe"></i><span>{{ ui('মূল ওয়েবসাইট') }}</span>
        </a>
    </nav>

    <div class="sidebar__footer">
        <form method="POST" action="{{ route('frontend.logout') }}">
            @csrf
            <button class="logout-btn" type="submit">
                <i class="fa-solid fa-power-off"></i> {{ ui('Logout') }}
            </button>
        </form>
        <i class="fa-solid fa-book-open-reader sidebar__deco" aria-hidden="true"></i>
    </div>
</aside>

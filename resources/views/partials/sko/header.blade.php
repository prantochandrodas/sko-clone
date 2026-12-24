<style>
    /* সাবমেনু কেটে যাওয়া আটকাতে */
    @media (min-width: 1200px) {

        .site-header,
        .site-header .navbar,
        .site-header .offcanvas,
        .site-header .offcanvas-body,
        .site-header .sko-side-body,
        .site-header .navbar-nav,
        .site-header .dropdown-menu.sko-org-menu {
            overflow: visible !important;
        }
    }

    .sko-dropend {
        position: relative;
    }

    .sko-submenu {
        list-style: none;
        margin: 0;
        padding: .5rem 0;
        background: #fff;
        border: 1px solid rgba(0, 0, 0, .15);
        border-radius: .5rem;
        box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15);
        min-width: 250px;
        display: none;
    }

    /* Desktop: hover করলে খুলবে */
    @media (min-width: 1200px) {
        .sko-submenu {
            position: absolute !important;
            top: -8px;
            left: 100%;
            z-index: 2000;
        }

        .sko-dropend:hover>.sko-submenu {
            display: block !important;
        }

        .sko-dropend:hover>.sko-sub-toggle {
            background-color: #e7f0ff;
            color: #0d3b8c;
        }
    }

    /* Mobile/Tablet: click করলে খুলবে */
    @media (max-width: 1199.98px) {
        .sko-submenu {
            position: static;
            border: 0;
            box-shadow: none;
            padding-left: 1rem;
        }

        .sko-submenu.show {
            display: block;
        }
    }
</style>

@if ($systemBranding['banner_url'])
    <div class="site-banner">
        <div>
            <a class="site-banner-link" href="{{ route('home') }}">
                <img src="{{ $systemBranding['banner_url'] }}" alt="{{ $systemSettings['website_title'] }}"
                    class="site-banner-img">
            </a>
        </div>
    </div>
@endif
{{--
<div class="topbar">
    <div class="container px-lg-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <!-- <div class="top-contact d-flex flex-wrap gap-3">
            @if ($systemSettings['system_email'])
                <a href="mailto:{{ $systemSettings['system_email'] }}"><i class="fa-solid fa-envelope"></i>
                    {{ $systemSettings['system_email'] }}</a>
            @endif
            @if ($systemSettings['system_phone'])
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $systemSettings['system_phone']) }}"><i
                        class="fa-solid fa-phone"></i> {{ $systemSettings['system_phone'] }}</a>
            @endif
        </div> -->
        <div class="top-links d-flex align-items-center flex-wrap gap-3">

            @include('partials.sko.language-switch')
        </div>
    </div>
</div>


--}}

<header class="site-header sticky-top">
    <nav class="navbar navbar-expand-xl container px-lg-4 py-2">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
            @if ($systemBranding['logo_url'])
            <img src="{{ $systemBranding['logo_url'] }}" alt="{{ ui('SKO logo') }}" class="brand-mark">@else<span
                    class="brand-mark brand-mark-fallback"
                    aria-hidden="true">{{ $systemSettings['short_name'] }}</span>
            @endif
            <span class="brand-copy"><small><span class="brand-title">{{ $systemSettings['system_name'] }}</span><span
                        class="brand-sub">{{ ui('কেন্দ্রীয় সংগঠন ও সমন্বিত ব্যবস্থাপনা') }}</span></small>
            </span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#mainNav"
            aria-controls="mainNav" aria-label="{{ ui('মেনু খুলুন') }}">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="offcanvas offcanvas-start sko-sidebar" tabindex="-1" id="mainNav" aria-labelledby="mainNavLabel">
            <div class="offcanvas-header sko-side-head">
                <a class="side-brand" href="{{ route('home') }}">
                    @if ($systemBranding['logo_url'])
                    <img src="{{ $systemBranding['logo_url'] }}" alt="{{ ui('SKO logo') }}">@else<span
                            class="brand-mark-fallback" aria-hidden="true">{{ $systemSettings['short_name'] }}</span>
                    @endif
                    <span
                        id="mainNavLabel">{{ ui('শিক্ষক কর্মচারী ঐক্য জোট') }}<small>{{ ui('কেন্দ্রীয় সংগঠন ও সমন্বিত ব্যবস্থাপনা') }}</small></span>
                </a>
                <button type="button" class="side-close" data-bs-dismiss="offcanvas"
                    aria-label="{{ ui('মেনু বন্ধ করুন') }}"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="offcanvas-body sko-side-body">
                <ul class="navbar-nav ms-auto align-items-xl-center gap-xl-1">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                            href="{{ route('home') }}">{{ ui('হোম') }}</a></li>
                    <li class="nav-item dropdown"><a
                            class="nav-link dropdown-toggle {{ request()->routeIs('frontend.about', 'frontend.history', 'frontend.org-structure', 'frontend.constitution', 'frontend.chairman', 'frontend.secretary-general', 'frontend.associate-orgs', 'frontend.educational-resources') ? 'active' : '' }}"
                            href="#" data-bs-toggle="dropdown">{{ ui('আমাদের সম্পর্কে') }}</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item {{ request()->routeIs('frontend.about') ? 'active' : '' }}"
                                    href="{{ route('frontend.about') }}">{{ ui('সংগঠনের পরিচিতি') }}</a></li>
                            <li><a class="dropdown-item {{ request()->routeIs('frontend.history') ? 'active' : '' }}"
                                    href="{{ route('frontend.history') }}">{{ ui('ইতিহাস ও অর্জন') }}</a></li>
                            <li><a class="dropdown-item {{ request()->routeIs('frontend.org-structure') ? 'active' : '' }}"
                                    href="{{ route('frontend.org-structure') }}">{{ ui('সাংগঠনিক কাঠামো') }}</a>
                            </li>
                            <li><a class="dropdown-item {{ request()->routeIs('frontend.constitution') ? 'active' : '' }}"
                                    href="{{ route('frontend.constitution') }}">{{ ui('গঠনতন্ত্র') }}</a></li>
                            <li><a class="dropdown-item {{ request()->routeIs('frontend.chairman') ? 'active' : '' }}"
                                    href="{{ route('frontend.chairman') }}">{{ ui('চেয়ারম্যানের বাণী') }}</a></li>
                            <li><a class="dropdown-item {{ request()->routeIs('frontend.secretary-general') ? 'active' : '' }}"
                                    href="{{ route('frontend.secretary-general') }}">{{ ui('মহাসচিবের বাণী') }}</a>
                            </li>
                            <li><a class="dropdown-item {{ request()->routeIs('frontend.associate-orgs') ? 'active' : '' }}"
                                    href="{{ route('frontend.associate-orgs') }}">{{ ui('সহযোগী সংগঠনসমূহ') }}</a>
                            </li>
                            <li><a class="dropdown-item {{ request()->routeIs('frontend.educational-resources') ? 'active' : '' }}"
                                    href="{{ route('frontend.educational-resources') }}">{{ ui('শিক্ষা বিষয়ক ওয়েবসাইট ও লিংক') }}</a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('frontend.leadership', 'frontend.org-details', 'frontend.committee-directory', 'frontend.former-committees', 'frontend.central-instructions', 'frontend.central-instructions.show') ? 'active' : '' }}"
                            href="#" data-bs-toggle="dropdown">{{ ui('সংগঠন') }}</a>

                        <ul class="dropdown-menu sko-org-menu">
                            @forelse ($navOrganizations as $org)

                                <li class="sko-dropend">
                                    <a class="dropdown-item sko-sub-toggle d-flex justify-content-between align-items-center"
                                        href="#">
                                        <span>{{ app()->getLocale() === 'en' ? $org->name_en : $org->name_bn }}</span>
                                        <i class="fa-solid fa-chevron-right small ms-2"></i>
                                    </a>

                                    <ul class="sko-submenu">
                                        <li><a class="dropdown-item {{ request()->routeIs('frontend.leadership') ? 'active' : '' }}"
                                                href="{{ route('frontend.leadership', ['organization' => $org->slug]) }}">{{ ui('কেন্দ্রীয় নেতৃত্ব') }}</a>
                                        </li>
                                        {{-- <li><a class="dropdown-item {{ request()->routeIs('frontend.org-details') ? 'active' : '' }}"
                                                href="{{ route('frontend.org-details') }}">{{ ui('সংগঠনের বিস্তারিত') }}</a>
                                        </li> --}}
                                        <li>
                                            <a class="dropdown-item {{ request()->routeIs('frontend.org-details') && request()->route('organization') === $org->slug ? 'active' : '' }}"
                                                href="{{ route('frontend.org-details', $org->slug) }}">{{ ui('সংগঠনের বিস্তারিত') }}</a>
                                        </li>
                                        <li><a class="dropdown-item {{ request()->routeIs('frontend.committee-directory') ? 'active' : '' }}"
                                                href="{{ route('frontend.committee-directory', ['organization' => $org->slug]) }}">{{ ui('অনুমোদিত কমিটির তালিকা') }}</a>
                                        </li>
                                        <li><a class="dropdown-item {{ request()->routeIs('frontend.former-committees') ? 'active' : '' }}"
                                                href="{{ route('frontend.former-committees', ['organization' => $org->slug]) }}">{{ ui('সাবেক ও মেয়াদোত্তীর্ণ কমিটি') }}</a>
                                        </li>
                                        <li><a class="dropdown-item {{ request()->routeIs('frontend.central-instructions', 'frontend.central-instructions.show') ? 'active' : '' }}"
                                                href="{{ route('frontend.central-instructions', ['organization' => $org->slug]) }}">{{ ui('কেন্দ্রীয় নির্দেশনা') }}</a>
                                        </li>
                                    </ul>
                                </li>
                            @empty
                                <li><span class="dropdown-item text-muted">{{ ui('কোনো সংগঠন নেই') }}</span></li>
                            @endforelse
                        </ul>
                    </li>
                    <li class="nav-item dropdown"><a
                            class="nav-link dropdown-toggle {{ request()->routeIs('frontend.registration', 'frontend.membership-guidelines', 'frontend.verify-member', 'frontend.verify-qr', 'frontend.oath') ? 'active' : '' }}"
                            href="#" data-bs-toggle="dropdown">{{ ui('সদস্য') }}</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item {{ request()->routeIs('frontend.registration') ? 'active' : '' }}"
                                    href="{{ route('frontend.registration') }}">{{ ui('সদস্য নিবন্ধন') }}</a></li>
                            <li><a class="dropdown-item {{ request()->routeIs('frontend.membership-guidelines') ? 'active' : '' }}"
                                    href="{{ route('frontend.membership-guidelines') }}">{{ ui('সদস্য হওয়ার নিয়মাবলি') }}</a>
                            </li>
                            <li><a class="dropdown-item {{ request()->routeIs('frontend.verify-member') ? 'active' : '' }}"
                                    href="{{ route('frontend.verify-member') }}">{{ ui('সদস্য যাচাই') }}</a></li>
                            {{-- <li><a class="dropdown-item {{ request()->routeIs('frontend.verify-qr') ? 'active' : '' }}"
                                    href="{{ route('frontend.verify-qr') }}">{{ ui('QR পরিচয়পত্র যাচাই') }}</a>
                            </li> --}}
                            <li><a class="dropdown-item {{ request()->routeIs('frontend.oath') ? 'active' : '' }}"
                                    href="{{ route('frontend.oath') }}">{{ ui('সদস্য শপথনামা') }}</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown"><a
                            class="nav-link dropdown-toggle {{ request()->routeIs('frontend.news', 'frontend.notices', 'frontend.publications', 'frontend.events') ? 'active' : '' }}"
                            href="#" data-bs-toggle="dropdown">{{ ui('সংবাদ ও প্রকাশনা') }}</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item {{ request()->routeIs('frontend.news') ? 'active' : '' }}"
                                    href="{{ route('frontend.news') }}">{{ ui('সব সংবাদ') }}</a></li>
                            <li><a class="dropdown-item {{ request()->routeIs('frontend.notices') ? 'active' : '' }}"
                                    href="{{ route('frontend.notices') }}">{{ ui('নোটিশ বোর্ড') }}</a></li>
                            {{-- <li><a class="dropdown-item {{ request()->routeIs('frontend.publications') ? 'active' : '' }}"
                                    href="{{ route('frontend.publications') }}">{{ ui('পত্রিকা ও প্রকাশনা') }}</a>
                            </li> --}}
                            <li><a class="dropdown-item {{ request()->routeIs('frontend.events') ? 'active' : '' }}"
                                    href="{{ route('frontend.events') }}">{{ ui('অনুষ্ঠান ও কর্মসূচি') }}</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown"><a
                            class="nav-link dropdown-toggle {{ request()->routeIs('frontend.member-services', 'frontend.verify-cert') ? 'active' : '' }}"
                            href="#" data-bs-toggle="dropdown">{{ ui('সদস্য সেবা') }}</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item {{ request()->routeIs('frontend.member-services') ? 'active' : '' }}"
                                    href="{{ route('frontend.member-services') }}">{{ ui('সদস্য সেবাসমূহ') }}</a>
                            </li>
                            {{-- <li><a class="dropdown-item {{ request()->routeIs('frontend.verify-cert') ? 'active' : '' }}"
                                    href="{{ route('frontend.verify-cert') }}">{{ ui('ডিজিটাল সনদ যাচাই') }}</a>
                            </li> --}}
                        </ul>
                    </li>
                    <li class="nav-item"><a
                            class="nav-link {{ request()->routeIs('frontend.contact') ? 'active' : '' }}"
                            href="{{ route('frontend.contact') }}">{{ ui('যোগাযোগ') }}</a></li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('frontend.pratyusher-alo') ? 'active' : '' }}"
                            href="{{ route('frontend.pratyusher-alo') }}">{{ ui('প্রত্যুষের আলো') }}</a>
                    </li>
                    <li class="nav-item ms-xl-2">
                        @auth('member')
                            <a class="btn btn-success btn-sm member-login" href="{{ route('frontend.profile') }}"><i
                                    class="fa-solid fa-user"></i> {{ auth('member')->user()->name }}</a>
                        @elseauth('web')
                            <a class="btn btn-success btn-sm member-login" href="{{ route('admin.dashboard') }}"><i
                                class="fa-solid fa-user"></i> {{ auth('web')->user()->name }}</a>@else<a
                                class="btn btn-success btn-sm member-login" href="{{ route('frontend.login') }}"><i
                                    class="fa-solid fa-user"></i> {{ ui('সদস্য লগইন') }}</a>
                        @endauth
                    </li>
                    <li class="nav-item ms-xl-2">@include('partials.sko.language-switch')</li>
                </ul>
            </div>
            <div class="side-foot">
                @if ($systemSettings['system_email'])
                    <a href="mailto:{{ $systemSettings['system_email'] }}"><i class="fa-solid fa-envelope"></i>
                        {{ $systemSettings['system_email'] }}</a>
                @endif
                @if ($systemSettings['system_phone'])
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $systemSettings['system_phone']) }}"><i
                            class="fa-solid fa-phone"></i> {{ $systemSettings['system_phone'] }}</a>
                @endif
            </div>
        </div>
    </nav>
</header>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // শুধু মোবাইলে click করে সাবমেনু খোলা/বন্ধ
        document.querySelectorAll('.sko-sub-toggle').forEach(function(el) {
            el.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                if (window.innerWidth < 1200) {
                    this.nextElementSibling.classList.toggle('show');
                }
            });
        });
    });
</script>

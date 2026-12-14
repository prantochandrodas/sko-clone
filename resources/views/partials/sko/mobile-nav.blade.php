<nav class="bottom-nav" id="bottomNav" aria-label="{{ ui('মোবাইল নেভিগেশন') }}">
        <div class="bn-bar" aria-hidden="true"></div>
        <div class="bn-list">
            <a class="bn-item {{ request()->routeIs('frontend.registration') ? 'active' : '' }}" href="{{ route('frontend.registration') }}" data-nav="register">
                <span class="bn-ico"><i class="fa-solid fa-user-plus"></i></span>
                <span class="bn-label">{{ ui('নিবন্ধন') }}</span>
            </a>
            <a class="bn-item {{ request()->routeIs('frontend.verify-member') ? 'active' : '' }}" href="{{ route('frontend.verify-member') }}" data-nav="verify">
                <span class="bn-ico"><i class="fa-solid fa-user-check"></i></span>
                <span class="bn-label">{{ ui('যাচাই') }}</span>
            </a>
            <a class="bn-item {{ request()->routeIs('frontend.verify-qr') ? 'active' : '' }}" href="{{ route('frontend.verify-qr') }}" data-nav="qr">
                <span class="bn-ico"><i class="fa-solid fa-qrcode"></i></span>
                <span class="bn-label">QR</span>
            </a>
            <a class="bn-item {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}" data-nav="home">
                <span class="bn-ico"><i class="fa-solid fa-house"></i></span>
                <span class="bn-label">{{ ui('হোম') }}</span>
            </a>
            <a class="bn-item {{ request()->routeIs('frontend.member-services') ? 'active' : '' }}" href="{{ route('frontend.member-services') }}#renew" data-nav="renew">
                <span class="bn-ico"><i class="fa-solid fa-rotate"></i></span>
                <span class="bn-label">{{ ui('নবায়ন') }}</span>
            </a>
            <a class="bn-item {{ request()->routeIs('frontend.verify-cert') ? 'active' : '' }}" href="{{ route('frontend.verify-cert') }}" data-nav="certificate">
                <span class="bn-ico"><i class="fa-solid fa-file-circle-check"></i></span>
                <span class="bn-label">{{ ui('সনদ') }}</span>
            </a>
            <a class="bn-item {{ request()->routeIs('frontend.login') ? 'active' : '' }}" href="{{ route('frontend.login') }}" data-nav="login">
                <span class="bn-ico"><i class="fa-solid fa-right-to-bracket"></i></span>
                <span class="bn-label">{{ ui('লগইন') }}</span>
            </a>
        </div>
    </nav>
<button type="button" class="back-to-top" id="backToTop" aria-label="{{ ui('উপরে যান') }}"><i class="fa-solid fa-chevron-up"></i></button>

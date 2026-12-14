@extends('layouts.sko')

@php
    $oathText = fn (string $key, string $fallback = ''): string => $contents->get($key)?->localized() ?? $fallback;
@endphp

@section('title', $oathText('page.title', ui('Member Oath')))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/oath.css') }}">
@endpush

@section('content')
    <main class="oath-page">
        <section class="about-hero">
            <img class="about-hero-bg" src="{{ asset('assets/frontend/sko/assets/images/hero-banner.jpg') }}" alt="" width="1920" height="500" fetchpriority="high" decoding="async" onerror="this.style.display='none'">
            <div class="container px-lg-4">
                <nav aria-label="{{ ui('Breadcrumb') }}">
                    <ol class="breadcrumb about-breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> {{ ui('Home') }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('frontend.registration') }}">{{ ui('Membership') }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $oathText('page.title') }}</li>
                    </ol>
                </nav>
                <h1 class="hero-title">{{ $oathText('page.title') }} <span>(Member Oath)</span></h1>
                <p class="hero-subtitle">{{ $oathText('page.subtitle') }}</p>
            </div>
        </section>

        <section class="oath-main">
            <div class="container">
                <div class="row g-4">
                    <div class="col-12 col-xl-2">
                        <div class="oath-sidebar-card">
                            <div class="sidebar-header"><i class="fa-solid fa-users"></i> {{ ui('Membership') }}</div>
                            <ul class="oath-nav-list">
                                <li><a href="{{ route('frontend.registration') }}"><i class="fa-regular fa-id-badge"></i> {{ ui('Member registration') }} <i class="fa-solid fa-chevron-right arrow"></i></a></li>
                                <li><a href="{{ route('frontend.oath') }}" class="active"><i class="fa-solid fa-hand"></i> {{ $oathText('page.title') }} <i class="fa-solid fa-chevron-right arrow"></i></a></li>
                                <li><a href="{{ route('frontend.membership-guidelines') }}"><i class="fa-solid fa-scale-balanced"></i> {{ ui('Membership requirements') }} <i class="fa-solid fa-chevron-right arrow"></i></a></li>
                                <li><a href="{{ route('frontend.membership-renewal-service-details') }}"><i class="fa-regular fa-calendar-check"></i> {{ ui('Membership renewal') }} <i class="fa-solid fa-chevron-right arrow"></i></a></li>
                                <li><a href="{{ route('frontend.verify-member') }}"><i class="fa-regular fa-id-card"></i> {{ ui('Member identity card') }} <i class="fa-solid fa-chevron-right arrow"></i></a></li>
                                <li><a href="{{ route('frontend.member-services') }}"><i class="fa-solid fa-hand-holding-heart"></i> {{ ui('Member services') }} <i class="fa-solid fa-chevron-right arrow"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-12 col-lg-8 col-xl-7">
                        <div class="oath-name-tool no-print">
                            <label for="oathNameInput">
                                <span><i class="fa-regular fa-pen-to-square"></i> {{ $oathText('name.label') }}</span>
                                <small>{{ $oathText('name.help') }}</small>
                            </label>
                            <div class="oath-name-field">
                                <input type="text" id="oathNameInput" maxlength="60" placeholder="{{ $oathText('name.placeholder') }}" autocomplete="name">
                                <button type="button" id="oathNameClear" aria-label="{{ ui('Clear name') }}" hidden><i class="fa-solid fa-xmark"></i></button>
                            </div>
                        </div>

                        <article class="oath-document-card oath-paper" id="oathPaper" aria-labelledby="oathTitle">
                            <span class="paper-corner tl" aria-hidden="true"></span>
                            <span class="paper-corner tr" aria-hidden="true"></span>
                            <span class="paper-corner bl" aria-hidden="true"></span>
                            <span class="paper-corner br" aria-hidden="true"></span>
                            <div class="doc-content">
                                <header class="doc-header">
                                    <img src="{{ $systemBranding['logo_url'] }}" alt="{{ $systemSettings['system_name'] }}" class="doc-logo" width="64" height="64">
                                    <h2 class="doc-title" id="oathTitle">{{ $oathText('document.title') }}</h2>
                                    <div class="title-divider" aria-hidden="true"><span class="line"></span><i class="fa-solid fa-leaf"></i><span class="line"></span></div>
                                </header>

                                <div class="doc-body">
                                    <p class="oath-intro">{{ $oathText('intro.before') }}<span class="oath-name" id="oathName"></span>{{ $oathText('intro.after') }}</p>
                                    <ul class="oath-list">
                                        @foreach ($contents->where('group_name', 'Pledge statements') as $pledge)
                                            <li><span class="oath-check"><i class="fa-solid fa-check"></i></span><span>{{ $pledge->localized() }}</span></li>
                                        @endforeach
                                    </ul>
                                    @if ($contents->has('outro'))
                                        <p class="oath-outro">{{ $oathText('outro') }}</p>
                                    @endif
                                    <div class="oath-sign">
                                        <div class="sign-box"><span class="sign-line"></span><small>{{ $oathText('signature.label') }}</small></div>
                                        <div class="sign-box"><span class="sign-line"></span><small>{{ $oathText('date.label') }}</small></div>
                                    </div>
                                </div>
                                <div class="doc-footer-decor" aria-hidden="true"><i class="fa-solid fa-leaf"></i></div>
                            </div>
                        </article>
                    </div>
                    <div class="col-12 col-lg-4 col-xl-3">
                        <aside class="oath-action-card no-print" aria-label="{{ ui('Oath download and sharing') }}">
                            <div class="action-header"><h3><i class="fa-regular fa-file-pdf text-danger"></i> {{ ui('Member Oath PDF') }}</h3></div>
                            <div class="action-body">
                                <button type="button" class="pdf-preview" id="previewBtn" aria-label="{{ ui('Enlarge preview') }}">
                                    <img src="{{ asset('assets/frontend/sko/assets/images/member-oath.png') }}" alt="{{ ui('Member Oath PDF preview') }}" width="1103" height="1426" loading="lazy" decoding="async">
                                    <span class="pdf-icon-badge"><i class="fa-solid fa-file-pdf"></i></span>
                                    <span class="pdf-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i> {{ ui('Enlarge preview') }}</span>
                                </button>
                                <div class="action-buttons">
                                    <div class="action-row">
                                        <button type="button" class="btn-action-outline" id="printBtn"><i class="fa-solid fa-print"></i> {{ ui('Print') }}</button>
                                        <button type="button" class="btn-action-outline" id="shareBtn"><i class="fa-solid fa-share-nodes"></i> {{ ui('Share') }}</button>
                                    </div>
                                </div>
                            </div>
                        </aside>
                    </div>
                </div>
            </div>
        </section>
        <div class="oath-toast no-print" id="oathToast" role="status" aria-live="polite"></div>
        <div class="oath-lightbox no-print" id="oathLightbox" role="dialog" aria-modal="true" aria-label="{{ ui('Member Oath preview') }}">
            <button type="button" class="lb-close" data-close aria-label="{{ ui('Close') }}"><i class="fa-solid fa-xmark"></i></button>
            <img src="{{ asset('assets/frontend/sko/assets/images/member-oath.png') }}" alt="{{ ui('Enlarged Member Oath preview') }}" width="1103" height="1426">
        </div>
    </main>
@endsection

@push('scripts')
    <script src="{{ asset('assets/frontend/sko/js/oath.js') }}" defer></script>
@endpush

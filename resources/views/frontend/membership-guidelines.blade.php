@extends('layouts.sko')

@section('title', ui('সদস্য হওয়ার নিয়মাবলি') . ' - SKO')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/membership-guidelines.css') }}">
@endpush

@php
    // Stored colours may be "bg-blue" or "bg-blue-light"; the page CSS only knows the "-light" classes.
    $cardColor = fn(?string $class): string => blank($class)
        ? 'bg-blue-light'
        : (str_ends_with($class, '-light')
            ? $class
            : $class . '-light');

    $accentColor = [
        'bg-blue-light' => 'text-primary',
        'bg-green-light' => 'text-success',
        'bg-orange-light' => 'text-warning',
    ];
@endphp

@section('content')
    <main class="mg-page">

        <section class="about-hero">
            <img class="about-hero-bg"
                src="{{ $membershipBanner?->banner_image ? asset($membershipBanner->banner_image) : asset('assets/frontend/sko/assets/images/hero-banner.jpg') }}"
                alt="" width="1920" height="500" fetchpriority="high" decoding="async"
                onerror="this.style.display='none'">
            <div class="container px-lg-4">
                <nav aria-label="{{ ui('Breadcrumb') }}">
                    <ol class="breadcrumb about-breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i>
                                {{ ui('হোম') }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('frontend.registration') }}">{{ ui('সদস্য') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            {{ $membershipBanner?->localized('title') ?: ui('সদস্য হওয়ার নিয়মাবলি') }}</li>
                    </ol>
                </nav>
                <h1 class="hero-title">
                    {{ $membershipBanner?->localized('title') ?: ui('সদস্য হওয়ার নিয়মাবলি') }}
                    @if (app()->getLocale() !== 'en')
                        @if ($membershipBanner)
                            <span>({{ $membershipBanner->title_en }})</span>
                        @else
                            <span>({{ ui('Membership Guidelines') }})</span>
                        @endif
                    @endif
                </h1>
                <p class="hero-subtitle">
                    {{ $membershipBanner?->localized('subtitle') ?: ui('SKO এবং এর সহযোগী সংগঠনসমূহের সদস্যপদ অর্জনের নিয়ম, শর্ত ও প্রক্রিয়া') }}
                </p>
            </div>
        </section>

        <section class="mg-nav-tabs">
            <div class="container">
                <div class="nav-tabs-wrapper">
                    <a href="#types" class="mg-tab active"><i class="fa-regular fa-user"></i>
                        {{ ui('সদস্য হওয়ার নিয়মাবলি') }}</a>
                    <a href="#eligibility" class="mg-tab"><i class="fa-regular fa-file-lines"></i>
                        {{ ui('যোগ্যতা ও শর্ত') }}</a>
                    <a href="#process" class="mg-tab"><i class="fa-solid fa-gear"></i> {{ ui('নিবন্ধন প্রক্রিয়া') }}</a>
                    <a href="#fees" class="mg-tab"><i class="fa-solid fa-money-bill-wave"></i> {{ ui('সদস্য ফি') }}</a>
                    <a href="#documents" class="mg-tab"><i class="fa-regular fa-folder-open"></i>
                        {{ ui('প্রয়োজনীয় কাগজপত্র') }}</a>
                    <a href="#faq" class="mg-tab"><i class="fa-regular fa-circle-question"></i>
                        {{ ui('প্রেম্পটার (FAQ)') }}</a>
                </div>
            </div>
        </section>

        <section class="mg-main">
            <div class="container">
                <div class="row g-4">

                    <div class="col-xl-7 col-lg-7">

                        <div class="mg-card mb-4" id="types" data-no-translate>
                            <div class="card-header-title">
                                <i class="fa-solid fa-users text-primary"></i> {{ ui('সদস্যপদের ধরন') }}
                            </div>
                            <div class="card-body">
                                <p class="text-muted mb-3 small">
                                    {{ ui('SKO-র আওতাধীন বিভিন্ন সহযোগী সংগঠনে নিম্নোক্ত সদস্যপদ গ্রহণ করা যায়:') }}</p>
                                <div class="row g-3">
                                    @forelse($types as $type)
                                        @php $color = $cardColor($type->color_class); @endphp
                                        <div class="col-md-4">
                                            <div class="type-box {{ $color }}">
                                                <i
                                                    class="{{ $type->icon ?: 'fa-regular fa-user' }} {{ $accentColor[$color] ?? 'text-primary' }}"></i>
                                                <h6>{{ $type->localized('name') }}</h6>
                                                @if ($type->localized('subtitle') !== '')
                                                    <p>{{ $type->localized('subtitle') }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    @empty
                                        <div class="col-12">
                                            <p class="text-muted small mb-0">{{ ui('No records found') }}</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <div class="mg-card mb-4" id="eligibility" data-no-translate>
                            <div class="card-header-title">
                                <i class="fa-regular fa-circle-check text-success"></i> {{ ui('সদস্য হওয়ার যোগ্যতা') }}
                            </div>
                            <div class="card-body">
                                <ul class="mg-check-list">
                                    @forelse($eligibilities as $item)
                                        <li><i class="{{ $item->icon ?: 'fa-solid fa-circle-check' }}"></i>
                                            {{ $item->localized('title') }}</li>
                                    @empty
                                        <li class="text-muted">{{ ui('No records found') }}</li>
                                    @endforelse
                                </ul>
                            </div>
                        </div>

                        <div class="row g-4 mb-4">

                            <div class="col-md-6" id="documents" data-no-translate>
                                <div class="mg-card h-100">
                                    <div class="card-header-title">
                                        <i class="fa-regular fa-folder-open text-primary"></i>
                                        {{ ui('প্রয়োজনীয় কাগজপত্র') }}
                                    </div>
                                    <div class="card-body">
                                        <p class="small text-muted mb-2">
                                            {{ ui('সদস্য নিবন্ধনের সময় নিম্নলিখিত কাগজপত্র (স্ক্যান কপি) জমা দিতে হবে:') }}
                                        </p>
                                        <ul class="mg-doc-list">
                                            @forelse($documents as $item)
                                                <li><i class="{{ $item->icon ?: 'fa-solid fa-check text-success' }}"></i>
                                                    {{ $item->localized('title') }}</li>
                                            @empty
                                                <li class="text-muted">{{ ui('No records found') }}</li>
                                            @endforelse
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6" id="fees" data-no-translate>
                                <div class="mg-card h-100">
                                    <div class="card-header-title">
                                        <i class="fa-solid fa-money-bill-wave text-primary"></i>
                                        {{ ui('সদস্য ফি (উদাহরণ)') }}
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-sm table-borderless mg-fee-table">
                                            @forelse($fees as $fee)
                                                <tr>
                                                    <td>{{ $fee->localized('title') }}</td>
                                                    <td class="text-end fw-bold">{{ $fee->localized('subtitle') }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="2" class="text-muted">{{ ui('No records found') }}</td>
                                                </tr>
                                            @endforelse
                                        </table>
                                        @if ($feeNote)
                                            <div class="alert alert-info py-2 px-3 mt-3 mb-0 small">
                                                <i class="fa-solid fa-circle-info me-1"></i>
                                                {{ $feeNote->localized('title') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mg-card" id="responsibilities" data-no-translate>
                            <div class="card-header-title">
                                <i class="fa-solid fa-handshake-angle text-primary"></i>
                                {{ ui('সদস্যের দায়িত্ব ও কর্তব্য') }}
                            </div>
                            <div class="card-body">
                                <ul class="mg-check-list">
                                    @forelse($responsibilities as $item)
                                        <li><i class="{{ $item->icon ?: 'fa-solid fa-circle-check' }}"></i>
                                            {{ $item->localized('title') }}</li>
                                    @empty
                                        <li class="text-muted">{{ ui('No records found') }}</li>
                                    @endforelse
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-5 col-lg-5" id="process" data-no-translate>
                        <div class="mg-card h-100 process-card">
                            <div class="card-header-title">
                                <i class="fa-regular fa-file-lines text-primary"></i> {{ ui('সদস্য নিবন্ধনের ধাপসমূহ') }}
                            </div>
                            <div class="card-body">
                                <p class="small text-muted mb-4">{{ ui('অনলাইনে সদস্য হতে নিচের ধাপগুলো অনুসরণ করুন') }}
                                </p>

                                <div class="step-timeline">
                                    @forelse($steps as $step)
                                        <div class="step-item">
                                            <div class="step-num">
                                                {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                                            <div class="step-content">
                                                <h6>{{ $step->localized('title') }}</h6>
                                                @if ($step->localized('subtitle') !== '')
                                                    <p>{{ $step->localized('subtitle') }}</p>
                                                @endif
                                            </div>
                                            <div class="step-icon {{ $cardColor($step->color_class) }}">
                                                <i class="{{ $step->icon ?: 'fa-regular fa-hand-pointer' }}"></i>
                                            </div>
                                        </div>
                                    @empty
                                        <p class="text-muted small">{{ ui('No records found') }}</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4 mt-2" id="faq">

                    <div class="col-lg-7" data-no-translate>
                        <div class="mg-card instructions-card h-100">
                            <div class="card-header-title text-primary">
                                <i class="fa-solid fa-bullhorn"></i> {{ ui('গুরুত্বপূর্ণ নির্দেশনা') }}
                            </div>
                            <div class="card-body">
                                <ul class="mg-instruction-list">
                                    @forelse($instructions as $item)
                                        <li><i class="{{ $item->icon ?: 'fa-solid fa-circle-dot' }}"></i>
                                            {{ $item->localized('title') }}</li>
                                    @empty
                                        <li class="text-muted">{{ ui('No records found') }}</li>
                                    @endforelse
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5" data-no-translate>
                        <div class="mg-cta-card h-100">
                            <div class="cta-content">
                                <h3>{{ ui('এখনই সদস্য হোন') }}</h3>
                                <p>{{ ui('SKO এবং এর সহযোগী সংগঠনসমূহের সদস্য হয়ে শিক্ষক-কর্মচারী ঐক্য ও অধিকার রক্ষার আন্দোলনে যুক্ত হোন।') }}
                                </p>
                                <a href="{{ route('frontend.registration') }}" class="btn btn-cta">
                                    {{ ui('সদস্য নিবন্ধন করুন') }} <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                            <div class="cta-img">
                                <i class="fa-solid fa-laptop-file"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('scripts')
    <script src="{{ asset('assets/frontend/sko/js/membership-guidelines.js') }}" defer></script>
@endpush

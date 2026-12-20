@extends('layouts.sko')

@section('title',
    $organization
    ? $organization->displayName() .
    ' - ' .
    ($hero?->localized('title') ?:
    ui('Organization
    details'))
    : ($hero?->localized('title') ?:
    ui('Organization details')))

    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/admin/pagination.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/associate-orgs.css') }}">
    @endpush

@section('content')
    <main class="org-page">
        @php
            $heroImage = $banner?->banner_image ?: $hero?->image_path;
            $heroTitle = $banner?->localized('title') ?: $hero?->localized('title') ?: ui('Organization details');
            $heroSubtitle = $banner?->localized('subtitle') ?: $hero?->localized('subtitle');
        @endphp

        <section class="about-hero">
            @if ($heroImage)
                <img class="about-hero-bg" src="{{ asset($heroImage) }}" alt="" width="1920" height="500"
                    fetchpriority="high" decoding="async">
            @endif
            <div class="container px-lg-4">
                <nav aria-label="{{ ui('Breadcrumb') }}">
                    <ol class="breadcrumb about-breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i>
                                {{ ui('Home') }}</a></li>
                        <li class="breadcrumb-item"><a
                                href="{{ route('frontend.associate-orgs') }}">{{ ui('Associate organizations') }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">
                            {{ $organization?->displayName() ?: ui('Organization details') }}</li>
                    </ol>
                </nav>
                <div data-no-translate>
                    <h1 class="hero-title">{{ $heroTitle }}</h1>
                    @if ($heroSubtitle)
                        <p class="hero-subtitle">{{ $heroSubtitle }}</p>
                    @endif
                </div>
            </div>
        </section>
        <section class="org-main">
            <div class="container">
                @if ($organization)
                    <div class="profile-header-card mb-4" data-no-translate>
                        <div class="row g-4 align-items-center">
                            <div class="col-lg-2 text-center">
                                <div class="org-logo-box">
                                    @if ($organization->logo_path)
                                        <img src="{{ asset($organization->logo_path) }}"
                                            alt="{{ $organization->displayName() }}">
                                    @else
                                        <i class="fa-solid fa-building-columns text-primary fs-1"></i>
                                    @endif
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <h2 class="org-name">{{ $organization->displayName() }}@if ($organization->acronym)
                                        ({{ $organization->acronym }})
                                    @endif
                                </h2>
                                @php($secondaryName = app()->getLocale() === 'en' ? $organization->name_bn : $organization->name_en)
                                @if ($secondaryName && $secondaryName !== $organization->displayName())
                                    <h4 class="org-subname">{{ $secondaryName }}</h4>
                                @endif
                                <div class="org-badges my-3">
                                    @if ($organization->organizationType)
                                        <span class="badge-blue"><i class="fa-solid fa-circle-check"></i>
                                            {{ $organization->organizationType->displayName() }}</span>
                                    @endif
                                    <span class="badge-green">{{ ui(ucfirst($organization->status)) }}</span>
                                </div>
                                <div class="org-meta-info">
                                    @if ($organization->established_at)
                                        <span><i class="fa-regular fa-calendar"></i> {{ ui('Established') }}:
                                            {{ system_date($organization->established_at) }}</span>
                                    @endif
                                    <span><i class="fa-solid fa-users"></i> {{ ui('Members') }}:
                                        {{ system_number($membersCount) }}</span>
                                    @if ($organization->address)
                                        <span><i class="fa-solid fa-location-dot"></i> {{ $organization->address }}</span>
                                    @endif
                                    @if ($organization->registration_number)
                                        <span><i class="fa-solid fa-id-badge"></i> {{ ui('Registration number') }}:
                                            {{ $organization->registration_number }}</span>
                                    @endif
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <div class="org-about-box">
                                    <h5><i class="fa-solid fa-circle-info"></i> {{ ui('Brief introduction') }}</h5>
                                    <p>{{ $organization->localizedDescription() ?: $organization->displayName() }}</p>
                                    <a href="{{ route('frontend.about') }}"
                                        class="btn-outline-blue mt-2">{{ ui('About SKO') }} <i
                                            class="fa-solid fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="org-stats-bar mb-4">
                        {{-- মোট সদস্য: আপাতত 0 --}}
                        <div class="stat-box">
                            <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
                            <div class="stat-text">
                                <h3>{{ system_number((int) $membersCount) }}</h3>
                                <p>{{ ui('Total members') }}</p>
                            </div>
                        </div>

                        {{-- Committee type অনুযায়ী dynamic --}}
                        @foreach ($committeeTypes as $type)
                            <div class="stat-box">
                                <div class="stat-icon"><i class="{{ $type->icon ?: 'fa-solid fa-sitemap' }}"></i></div>
                                <div class="stat-text">
                                    <h3>{{ system_number((int) $type->committees_count) }}</h3>
                                    <p>{{ $type->localizedName() }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <nav class="org-nav-tabs mb-4" aria-label="{{ ui('Organization sections') }}">
                        <a href="#overview" class="org-tab active"><i class="fa-solid fa-users-viewfinder"></i>
                            {{ ui('Overview') }}</a>
                        <a href="#leadership" class="org-tab"><i class="fa-solid fa-user-tie"></i>
                            {{ ui('Central leadership') }}</a>
                        {{-- <a href="#structure" class="org-tab"><i class="fa-solid fa-sitemap"></i>
                            {{ ui('Organization structure') }}</a> --}}
                        <a href="#committees" class="org-tab"><i class="fa-solid fa-users-rectangle"></i>
                            {{ ui('Committees') }}</a>
                        <a href="#membership" class="org-tab"><i class="fa-solid fa-id-card"></i>
                            {{ ui('Membership') }}</a>
                        {{-- <a href="#activities" class="org-tab"><i class="fa-solid fa-calendar-check"></i>
                            {{ ui('Events') }}</a>
                        <a href="#documents" class="org-tab"><i class="fa-regular fa-file-lines"></i>
                            {{ ui('Documents') }}</a> --}}
                        <a href="#contact" class="org-tab"><i class="fa-solid fa-address-book"></i> {{ ui('Contact') }}</a>
                    </nav>

                    <div class="row g-4">
                        <div class="col-xl-9 col-lg-7">
                            <div class="row g-4 mb-4">
                                <div class="col-lg-6" id="overview">
                                    <div class="org-card h-100">
                                        <div class="card-header-title">
                                            <i class="fa-solid fa-bullseye text-primary"></i> {{ ui('Main objectives') }}
                                        </div>
                                        <div class="card-body">
                                            @if ($objectives->isNotEmpty())
                                                <ul class="org-check-list" data-no-translate>
                                                    @foreach ($objectives as $objective)
                                                        <li><i class="{{ $objective->iconClass('fa-circle-check') }}"></i>
                                                            <span>{{ $objective->localized('title') }}</span>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                <p class="text-muted mb-0">
                                                    {{ $organization->localizedDescription() ?: ui('No records found') }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6" id="leadership">
                                    <div class="org-card h-100">
                                        <div class="card-header-title">
                                            <i class="fa-solid fa-user-tie text-primary"></i>
                                            {{ ui('Central leadership') }}
                                        </div>
                                        <div class="card-body">
                                            @if ($leaders->isNotEmpty())
                                                <div class="row g-3 justify-content-center" data-no-translate>
                                                    @foreach ($leaders->take(2) as $leader)
                                                        <div class="col-sm-6">
                                                            <div class="leader-card">
                                                                @if ($leader->image_path)
                                                                    <div class="leader-img">
                                                                        <img src="{{ asset($leader->image_path) }}"
                                                                            alt="{{ $leader->localized('title') }}"
                                                                            loading="lazy">
                                                                    </div>
                                                                @endif
                                                                <div class="leader-info">
                                                                    <h6>{{ $leader->localized('title') }}</h6>
                                                                    <span
                                                                        class="role-badge {{ $loop->first ? 'bg-blue' : 'bg-green' }}">{{ $leader->localized('subtitle') }}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @else
                                                <p class="text-muted">{{ ui('No records found') }}</p>
                                            @endif
                                            <div class="text-center mt-3">
                                                <a href="{{ route('frontend.leadership', ['organization' => $organization->slug]) }}"
                                                    class="btn-outline-blue">{{ ui('View all') }} <i
                                                        class="fa-solid fa-arrow-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- <div class="org-card mb-4" id="structure">
                                <div class="card-header-title">
                                    <i class="fa-solid fa-sitemap text-primary"></i> {{ ui('Organization structure') }}
                                </div>
                                <div class="card-body">
                                    @php($levels = [['key' => 'central', 'label' => ui('Central committees'), 'desc' => $organization->displayName()], ['key' => 'division', 'label' => ui('Division committees'), 'desc' => ui('Divisional level')], ['key' => 'district', 'label' => ui('District committees'), 'desc' => ui('District and metropolitan units')], ['key' => 'upazila', 'label' => ui('Upazila and thana committees'), 'desc' => ui('Upazila and thana units')], ['key' => 'unit', 'label' => ui('Local units'), 'desc' => ui('Institution and local units')]])
                                    <ol class="org-flow">
                                        @foreach ($levels as $level)
                                            @php(
                                                    $count = match ($level['key']) {
                                                        'district' => (int) $unitCounts->get('district', 0) + (int) $unitCounts->get('metropolitan', 0),
                                                        'upazila' => (int) $unitCounts->get('upazila', 0) + (int) $unitCounts->get('thana', 0),
                                                        default => (int) $unitCounts->get($level['key'], 0)
                                                    }
                                                    )
                                            <li>
                                                <span class="flow-num">{{ system_number($loop->iteration) }}</span>
                                                <div>
                                                    <h6>{{ $level['label'] }}</h6>
                                                    <p>{{ $level['desc'] }}</p>
                                                </div>
                                                <span class="flow-count">{{ system_number($count) }}</span>
                                            </li>
                                        @endforeach
                                    </ol>
                                </div>
                            </div> --}}

                            <div class="org-card mb-4" id="committees">
                                <div
                                    class="card-header-title d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <div><i class="fa-solid fa-users-rectangle text-primary"></i> {{ ui('Committees') }}
                                        @if ($units)
                                            <span class="flow-count ms-2">{{ system_number($units->total()) }}</span>
                                        @endif
                                    </div>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="{{ route('frontend.committee-directory', ['organization' => $organization->slug]) }}"
                                            class="org-link-sm">{{ ui('অনুমোদিত কমিটির তালিকা') }} <i
                                                class="fa-solid fa-arrow-right"></i></a>
                                        <a href="{{ route('frontend.former-committees', ['organization' => $organization->slug]) }}"
                                            class="org-link-sm">{{ ui('সাবেক ও মেয়াদোত্তীর্ণ কমিটি') }} <i
                                                class="fa-solid fa-arrow-right"></i></a>
                                    </div>
                                </div>
                                <div class="card-body">
                                    @if ($units && $units->isNotEmpty())
                                        <div class="org-chip-grid" data-no-translate>
                                            @foreach ($units as $unit)
                                                <a href="{{ route('frontend.committee-details', $unit) }}"
                                                    class="org-chip text-decoration-none">
                                                    <span>{{ $unit->localized('name') }}</span>
                                                    <i class="{{ $unit->committeeType?->icon ?: 'fa-solid fa-sitemap' }}"
                                                        aria-hidden="true"></i>
                                                </a>
                                            @endforeach
                                        </div>
                                        <div class="mt-3">
                                            {{ pagination_links($units, 'committees') }}
                                        </div>
                                    @else
                                        <p class="text-muted mb-0">{{ ui('No records found') }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="org-card mb-4" id="membership">
                                <div class="card-header-title">
                                    <i class="fa-solid fa-id-card text-primary"></i> {{ ui('Membership') }}
                                </div>
                                <div class="card-body">
                                    <div class="org-steps">
                                        <a href="{{ route('frontend.registration') }}" class="org-step">
                                            <i class="fa-solid fa-user-plus"></i>
                                            <h6>{{ ui('Member registration') }}</h6>
                                            <p>{{ ui('Apply online') }}</p>
                                        </a>
                                        <a href="{{ route('frontend.verify-member') }}" class="org-step">
                                            <i class="fa-solid fa-user-check"></i>
                                            <h6>{{ ui('Member verification') }}</h6>
                                            <p>{{ ui('Using member number') }}</p>
                                        </a>
                                        <a href="{{ route('frontend.membership-guidelines') }}" class="org-step">
                                            <i class="fa-solid fa-book-open"></i>
                                            <h6>{{ ui('Membership guidelines') }}</h6>
                                            <p>{{ ui('Rules and eligibility') }}</p>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            {{-- <div class="row g-4 mb-4">
                                <div class="col-lg-6" id="activities">
                                    <div class="org-card h-100">
                                        <div
                                            class="card-header-title d-flex justify-content-between align-items-center flex-wrap gap-2">
                                            <div><i class="fa-regular fa-calendar-check text-primary"></i>
                                                {{ ui('Upcoming events and activities') }}</div>
                                            <a href="{{ route('frontend.events') }}"
                                                class="org-link-sm">{{ ui('View all events') }} <i
                                                    class="fa-solid fa-arrow-right"></i></a>
                                        </div>
                                        @if ($events->isNotEmpty())
                                            <ul class="org-event-list" data-no-translate>
                                                @foreach ($events as $event)
                                                    <li>
                                                        <div class="event-info">
                                                            <h6><a class="text-reset text-decoration-none"
                                                                    href="{{ route('frontend.events.show', $event) }}">{{ $event->localized('title') }}</a>
                                                            </h6>
                                                            @if (!empty($event->settings['date']))
                                                                <span><i class="fa-regular fa-calendar"></i>
                                                                    {{ system_date($event->settings['date']) }}</span>
                                                            @endif
                                                        </div>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <div class="card-body">
                                                <p class="text-muted mb-0">{{ ui('No upcoming events') }}</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-lg-6" id="documents">
                                    <div class="org-card h-100">
                                        <div
                                            class="card-header-title d-flex justify-content-between align-items-center flex-wrap gap-2">
                                            <div><i class="fa-regular fa-file-lines text-primary"></i>
                                                {{ ui('Important documents') }}</div>
                                            <a href="{{ route('frontend.constitution') }}"
                                                class="org-link-sm">{{ ui('Constitution') }} <i
                                                    class="fa-solid fa-arrow-right"></i></a>
                                        </div>
                                        @if ($documents->isNotEmpty())
                                            <ul class="org-doc-list" data-no-translate>
                                                @foreach ($documents as $document)
                                                    <li>
                                                        <div class="doc-info"><i
                                                                class="{{ $document->iconClass('fa-file-pdf') }} text-danger"></i><span>{{ $document->localized('title') }}</span>
                                                        </div>
                                                        <a href="{{ $document->link }}" class="btn-download"
                                                            aria-label="{{ $document->localized('title') }}"><i
                                                                class="fa-solid fa-arrow-right"></i></a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <div class="card-body">
                                                <p class="text-muted mb-0">{{ ui('No records found') }}</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div> --}}

                            <div class="org-card" id="contact">
                                <div class="card-header-title">
                                    <i class="fa-solid fa-address-book text-primary"></i> {{ ui('Contact information') }}
                                </div>
                                <div class="card-body">
                                    <div class="org-contact-grid" data-no-translate>
                                        @if ($organization->email)
                                            <a href="mailto:{{ $organization->email }}" class="org-contact-item">
                                                <i class="fa-solid fa-envelope"></i>
                                                <div>
                                                    <small>{{ ui('Email') }}</small><strong>{{ $organization->email }}</strong>
                                                </div>
                                            </a>
                                        @endif
                                        @if ($organization->phone)
                                            <a href="tel:{{ preg_replace('/[^+\d]/', '', $organization->phone) }}"
                                                class="org-contact-item">
                                                <i class="fa-solid fa-phone"></i>
                                                <div>
                                                    <small>{{ ui('Phone') }}</small><strong>{{ $organization->phone }}</strong>
                                                </div>
                                            </a>
                                        @endif
                                        @if ($organization->website)
                                            <a href="{{ $organization->website }}" target="_blank"
                                                rel="noopener noreferrer" class="org-contact-item">
                                                <i class="fa-solid fa-globe"></i>
                                                <div>
                                                    <small>{{ ui('Website') }}</small><strong>{{ $organization->website }}</strong>
                                                </div>
                                            </a>
                                        @endif
                                        @if ($organization->address)
                                            <div class="org-contact-item">
                                                <i class="fa-solid fa-location-dot"></i>
                                                <div>
                                                    <small>{{ ui('Office address') }}</small><strong>{{ $organization->address }}</strong>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    @if (!$organization->email && !$organization->phone && !$organization->website && !$organization->address)
                                        <p class="text-muted mb-0"><a
                                                href="{{ route('frontend.contact') }}">{{ ui('Contact') }}</a></p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-5 org-sidebar">
                            <div class="org-card mb-4">
                                <div class="card-header-title">
                                    <i class="fa-solid fa-bolt text-primary"></i> {{ ui('Quick links') }}
                                </div>
                                <ul class="org-quick-links" data-no-translate>
                                    <li><a href="{{ route('frontend.committee-directory', ['organization' => $organization->slug]) }}"><i
                                                class="fa-solid fa-users-rectangle"></i> {{ ui('অনুমোদিত কমিটির তালিকা') }} <i
                                                class="fa-solid fa-chevron-right ms-auto"></i></a></li>
                                    <li><a href="{{ route('frontend.former-committees', ['organization' => $organization->slug]) }}"><i
                                                class="fa-solid fa-clock-rotate-left"></i> {{ ui('সাবেক ও মেয়াদোত্তীর্ণ কমিটি') }} <i
                                                class="fa-solid fa-chevron-right ms-auto"></i></a></li>
                                    <li><a href="{{ route('frontend.leadership', ['organization' => $organization->slug]) }}"><i
                                                class="fa-solid fa-user-tie"></i> {{ ui('কেন্দ্রীয় নেতৃত্ব') }} <i
                                                class="fa-solid fa-chevron-right ms-auto"></i></a></li>
                                    <li><a href="{{ route('frontend.central-instructions', ['organization' => $organization->slug]) }}"><i
                                                class="fa-solid fa-file-signature"></i> {{ ui('কেন্দ্রীয় নির্দেশনা') }} <i
                                                class="fa-solid fa-chevron-right ms-auto"></i></a></li>
                                    <li><a href="{{ route('frontend.notices', ['organization' => $organization->slug]) }}"><i
                                                class="fa-solid fa-bullhorn"></i> {{ ui('নোটিশ বোর্ড') }} <i
                                                class="fa-solid fa-chevron-right ms-auto"></i></a></li>
                                    @forelse($quickLinks as $quickLink)
                                        <li><a href="{{ $quickLink->link }}"><i
                                                    class="{{ $quickLink->iconClass('fa-link') }}"></i>
                                                {{ $quickLink->localized('title') }} <i
                                                    class="fa-solid fa-chevron-right ms-auto"></i></a></li>
                                    @empty
                                        <li><a href="{{ route('frontend.registration') }}"><i
                                                    class="fa-solid fa-user-plus"></i> {{ ui('Member registration') }} <i
                                                    class="fa-solid fa-chevron-right ms-auto"></i></a></li>
                                        <li><a href="{{ route('frontend.verify-member') }}"><i
                                                    class="fa-solid fa-user-check"></i> {{ ui('Member verification') }}
                                                <i class="fa-solid fa-chevron-right ms-auto"></i></a></li>
                                        <li><a href="{{ route('frontend.associate-orgs') }}"><i
                                                    class="fa-solid fa-users"></i> {{ ui('Associate organizations') }} <i
                                                    class="fa-solid fa-chevron-right ms-auto"></i></a></li>
                                        <li><a href="{{ route('frontend.constitution') }}"><i
                                                    class="fa-regular fa-file-pdf"></i> {{ ui('Constitution') }} <i
                                                    class="fa-solid fa-chevron-right ms-auto"></i></a></li>
                                    @endforelse
                                </ul>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="ao-empty-state">
                        <i class="fa-solid fa-building-columns"></i>
                        <h4>{{ ui('No organizations found') }}</h4>
                        <p>{{ ui('Published associate organizations will appear here') }}</p>
                        <a href="{{ route('frontend.associate-orgs') }}"
                            class="btn btn-primary">{{ ui('Associate organizations') }}</a>
                    </div>
                @endif
            </div>
        </section>
    </main>
@endsection

@push('scripts')
    <script src="{{ asset('assets/admin/pagination.js') }}" defer></script>
    <script src="{{ asset('assets/frontend/sko/js/associate-orgs.js') }}" defer></script>
@endpush

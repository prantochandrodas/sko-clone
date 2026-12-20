@extends('layouts.sko')

@section('title', $hero?->localized('title') ?: ui('Associate organizations'))

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/admin/pagination.css') }}">
<link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/associate-orgs.css') }}">
@endpush

@section('content')
<main class="ao-page">
    <section class="about-hero">
        @if($hero?->image_path)<img class="about-hero-bg" src="{{ asset($hero->image_path) }}" alt="" width="1920" height="500" fetchpriority="high" decoding="async">@endif
        <div class="container px-lg-4">
            <nav aria-label="{{ ui('Breadcrumb') }}">
                <ol class="breadcrumb about-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> {{ ui('Home') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ ui('Associate organizations') }}</li>
                </ol>
            </nav>
            <div data-no-translate>
                <h1 class="hero-title">{{ $hero?->localized('title') ?: ui('Associate organizations') }}</h1>
                @if($hero?->localized('subtitle'))<p class="hero-subtitle">{{ $hero->localized('subtitle') }}</p>@endif
            </div>
        </div>
    </section>

    <section class="ao-stats-section">
        <div class="container">
            <div class="ao-stats-bar">
                <div class="ao-stat-item">
                    <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
                    <div class="stat-info">
                        <h3>{{ system_number($stats['organizations']) }}</h3>
                        <p>{{ ui('Associate organizations') }}</p>
                    </div>
                </div>
                <div class="ao-stat-item">
                    <div class="stat-icon"><i class="fa-solid fa-user-group"></i></div>
                    <div class="stat-info">
                        <h3>{{ system_number($stats['members']) }}</h3>
                        <p>{{ ui('Total members') }}</p>
                    </div>
                </div>
                <div class="ao-stat-item">
                    <div class="stat-icon"><i class="fa-solid fa-sitemap"></i></div>
                    <div class="stat-info">
                        <h3>{{ system_number($stats['districts']) }}</h3>
                        <p>{{ ui('District committees') }}</p>
                    </div>
                </div>
                <div class="ao-stat-item">
                    <div class="stat-icon"><i class="fa-solid fa-location-dot"></i></div>
                    <div class="stat-info">
                        <h3>{{ system_number($stats['upazilas']) }}</h3>
                        <p>{{ ui('Upazila and thana committees') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ao-main">
        <div class="container">
            <div class="ao-toolbar">
                <div class="ao-section-title">
                    <i class="fa-solid fa-users-rectangle"></i> {{ ui('Associate organizations list') }}
                    <span class="ao-count">{{ system_number($organizations->total()) }} {{ ui('Organizations') }}</span>
                </div>
                <form method="GET" action="{{ route('frontend.associate-orgs') }}" class="ao-filters align-items-center">
                    <input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
                    <div class="search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="search" name="search" value="{{ $search }}" maxlength="100" placeholder="{{ ui('Search organization name, acronym or code') }}" aria-label="{{ ui('Search') }}">
                    </div>
                    <div style="min-width: 210px;">
                        <select class="form-select" name="type" aria-label="{{ ui('Organization type') }}">
                            <option value="">{{ ui('All types') }}</option>
                            @foreach($organizationTypes as $organizationType)
                            <option value="{{ $organizationType->code }}" @selected($selectedType === $organizationType->code)>{{ $organizationType->displayName() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm px-3" style="height: 44px; border-radius: 10px;">
                        <i class="fa-solid fa-magnifying-glass"></i> {{ ui('Search') }}
                    </button>
                    @if($search !== '' || $selectedType !== '')
                    <a href="{{ route('frontend.associate-orgs') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center px-3" style="height: 44px; border-radius: 10px;">{{ ui('Reset') }}</a>
                    @endif
                </form>
            </div>

            @if($organizations->isNotEmpty())
            <div class="row g-4" id="orgGrid" data-no-translate>
                @php($tones = [['bg' => 'bg-green-light', 'text' => 'text-green', 'icon' => 'fa-book-open'], ['bg' => 'bg-red-light', 'text' => 'text-red', 'icon' => 'fa-users-rays'], ['bg' => 'bg-blue-light', 'text' => 'text-blue', 'icon' => 'fa-graduation-cap']])
                @foreach($organizations as $organization)
                @php($tone = $tones[$loop->index % count($tones)])
                <div class="col-xl-3 col-lg-4 col-md-6 org-item" style="--i: {{ $loop->index }}">
                    <div class="org-card">
                        <div class="org-icon {{ $organization->logo_path ? 'bg-light' : $tone['bg'] }}">
                            @if($organization->logo_path)
                            <img src="{{ asset($organization->logo_path) }}" alt="{{ $organization->displayName() }}" width="48" height="48" style="width: 48px; height: 48px; object-fit: contain;" loading="lazy" decoding="async">
                            @else
                            <i class="fa-solid {{ $tone['icon'] }} {{ $tone['text'] }}"></i>
                            @endif
                        </div>
                        <h5>{{ $organization->displayName() }}@if($organization->acronym) ({{ $organization->acronym }})@endif</h5>
                        <div class="org-meta">
                            <span><i class="fa-solid fa-users"></i> {{ ui('Members') }}: {{ system_number($organization->active_members_count) }}</span>
                            <span><i class="fa-solid fa-map-location-dot"></i> {{ ui('Committees') }}: {{ system_number($organization->district_units_count ?: $organization->active_units_count) }}</span>
                        </div>
                        <a href="{{ route('frontend.org-details', ['organization' => $organization->slug]) }}" class="org-btn">
                            {{ ui('View details') }} <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                @endforeach

                @if($join && $search === '' && $selectedType === '' && $organizations->onFirstPage())
                <div class="col-xl-3 col-lg-4 col-md-6 org-item" style="--i: {{ $organizations->count() }}">
                    <div class="org-card join-card">
                        <div class="org-icon bg-green-light">
                            <i class="{{ $join->iconClass('fa-plus') }} text-green"></i>
                        </div>
                        <h5>{{ $join->localized('title') }}</h5>
                        @if($join->localized('subtitle'))<p class="join-text">{{ $join->localized('subtitle') }}</p>@endif
                        <a href="{{ $join->link ?: route('frontend.contact') }}" class="org-btn btn-dark-blue">
                            {{ $join->localizedSetting('button') ?: ui('Apply') }} <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                @endif
            </div>
            <div class="mt-4">
                {{ pagination_links($organizations, 'orgGrid') }}
            </div>
            @else
            <div class="ao-empty-state" id="aoEmptyState">
                <i class="fa-solid fa-folder-open"></i>
                <h4>{{ ui('No organizations found') }}</h4>
                <p>{{ ui('Try changing your search or filter and try again') }}</p>
                <a href="{{ route('frontend.associate-orgs') }}" class="btn btn-primary">{{ ui('Reset filters') }}</a>
            </div>
            @endif
        </div>
    </section>

    @if($cta)
    <section class="ao-cta-section" data-no-translate>
        <div class="container">
            <div class="ao-cta-banner">
                <div class="cta-left">
                    <div class="cta-icon"><i class="{{ $cta->iconClass('fa-handshake-angle') }}"></i></div>
                    <div class="cta-text">
                        <h3>{{ $cta->localized('title') }}</h3>
                        @if($cta->localized('subtitle'))<p>{{ $cta->localized('subtitle') }}</p>@endif
                    </div>
                </div>
                <div class="cta-right">
                    <a href="{{ $cta->link ?: route('frontend.guidelines') }}" class="btn-cta-green">
                        <i class="fa-solid fa-user-plus"></i> {{ $cta->localizedSetting('button') ?: ui('Membership guidelines') }} <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
    @endif
</main>
@endsection

@push('scripts')
<script src="{{ asset('assets/admin/pagination.js') }}" defer></script>
@endpush

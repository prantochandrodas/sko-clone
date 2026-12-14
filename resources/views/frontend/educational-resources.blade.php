@extends('layouts.sko')

@section('title', $hero?->localized('title') ?: ui('Educational resources'))

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/admin/pagination.css') }}">
<link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/educational-resources.css') }}">
@endpush

@section('content')
@php
    $hasFilters = $search !== '' || $selectedCategory !== '' || $selectedLevel !== '';
    $baseFilterQuery = fn (array $overrides = []): array => array_filter([
        'search' => array_key_exists('search', $overrides) ? $overrides['search'] : ($search !== '' ? $search : null),
        'category' => array_key_exists('category', $overrides) ? $overrides['category'] : ($selectedCategory !== '' ? $selectedCategory : null),
        'level' => array_key_exists('level', $overrides) ? $overrides['level'] : ($selectedLevel !== '' ? $selectedLevel : null),
        'per_page' => request('per_page'),
    ], fn ($value): bool => $value !== null && $value !== '');
@endphp
<main class="ed-res-page">
    <section class="about-hero">
        @if($hero?->image_path)<img class="about-hero-bg" src="{{ asset($hero->image_path) }}" alt="" width="1920" height="500" fetchpriority="high" decoding="async">@endif
        <div class="container px-lg-4">
            <nav aria-label="{{ ui('Breadcrumb') }}">
                <ol class="breadcrumb about-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> {{ ui('Home') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('frontend.member-services') }}">{{ ui('Member services') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ ui('Educational resources') }}</li>
                </ol>
            </nav>
            <div data-no-translate>
                <h1 class="hero-title">{{ $hero?->localized('title') ?: ui('Educational resources') }}</h1>
                @if($hero?->localized('subtitle'))<p class="hero-subtitle">{{ $hero->localized('subtitle') }}</p>@endif
            </div>
        </div>
    </section>

    <section class="ed-main">
        <div class="container">
            <div class="ed-search-bar mb-4">
                <form method="GET" action="{{ route('frontend.educational-resources') }}" class="ed-search-form" id="edSearchForm" role="search">
                    <input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
                    <div class="ed-field ed-field-search">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="search" name="search" value="{{ $search }}" maxlength="100" class="ed-input" placeholder="{{ ui('Search educational websites...') }}" aria-label="{{ ui('Search') }}">
                    </div>
                    <div class="ed-field">
                        <i class="fa-solid fa-table-cells-large"></i>
                        <select name="category" class="ed-select" aria-label="{{ ui('Category') }}">
                            <option value="">{{ ui('All categories') }}</option>
                            @foreach($categoryLabels as $code => $label)
                            <option value="{{ $code }}" @selected($selectedCategory === $code)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="ed-field">
                        <i class="fa-solid fa-building-columns"></i>
                        <select name="level" class="ed-select" aria-label="{{ ui('Institution type') }}">
                            <option value="">{{ ui('All institution types') }}</option>
                            @foreach($levelLabels as $code => $label)
                            <option value="{{ $code }}" @selected($selectedLevel === $code)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="ed-submit"><i class="fa-solid fa-magnifying-glass"></i> {{ ui('Search') }}</button>
                </form>

                @if($hasFilters)
                <div class="ed-status" role="status" aria-live="polite">
                    <span class="ed-status-text">{{ ui(':resources websites and :categories topics found', ['resources' => system_number($resources->total()), 'categories' => system_number($categories->count())]) }}</span>
                    <span class="ed-chips">
                        @if($search !== '')
                        <span class="ed-chip">“{{ $search }}” <a href="{{ route('frontend.educational-resources', $baseFilterQuery(['search' => null])) }}" aria-label="{{ ui('Remove filter') }}"><i class="fa-solid fa-xmark"></i></a></span>
                        @endif
                        @if($selectedCategory !== '')
                        <span class="ed-chip">{{ $categoryLabels[$selectedCategory] ?? $selectedCategory }} <a href="{{ route('frontend.educational-resources', $baseFilterQuery(['category' => null])) }}" aria-label="{{ ui('Remove filter') }}"><i class="fa-solid fa-xmark"></i></a></span>
                        @endif
                        @if($selectedLevel !== '')
                        <span class="ed-chip">{{ $levelLabels[$selectedLevel] ?? $selectedLevel }} <a href="{{ route('frontend.educational-resources', $baseFilterQuery(['level' => null])) }}" aria-label="{{ ui('Remove filter') }}"><i class="fa-solid fa-xmark"></i></a></span>
                        @endif
                    </span>
                    <a href="{{ route('frontend.educational-resources') }}" class="ed-reset"><i class="fa-solid fa-rotate-left"></i> {{ ui('Reset filters') }}</a>
                </div>
                @endif
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="ed-section mb-4" id="edGov">
                        <div class="section-header d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                            <h2 class="section-title"><i class="fa-solid fa-star text-warning"></i> {{ ui('Important educational and related websites') }} <span class="ed-count">{{ system_number($resources->total()) }}</span></h2>
                            @if($hasFilters)
                            <div class="res-head-actions">
                                <a href="{{ route('frontend.educational-resources') }}#edGov" class="view-all-link">{{ ui('View all') }} <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                            @endif
                        </div>

                        @if($resources->isNotEmpty())
                        <div class="row g-3" data-no-translate>
                            @foreach($resources as $resource)
                            @php($isExternal = preg_match('~\Ahttps?://~i', (string) $resource->link) === 1)
                            @php($displayUrl = $isExternal ? (parse_url((string) $resource->link, PHP_URL_HOST) ?: $resource->link) : $resource->link)
                            <div class="col-md-6 col-xl-4">
                                <a href="{{ $resource->link }}" @if($isExternal) target="_blank" rel="noopener noreferrer" @endif class="resource-card">
                                    <div class="res-logo">
                                        @if($resource->image_path)
                                        <img src="{{ asset($resource->image_path) }}" alt="{{ $resource->localized('title') }}" loading="lazy" decoding="async">
                                        @else
                                        <i class="{{ $resource->iconClass('fa-landmark') }}"></i>
                                        @endif
                                    </div>
                                    <h4>{{ $resource->localized('title') }}</h4>
                                    @if($displayUrl)<span class="res-url">{{ preg_replace('/^www\./i', '', (string) $displayUrl) }} <i class="fa-solid fa-arrow-up-right-from-square"></i></span>@endif
                                </a>
                            </div>
                            @endforeach
                        </div>
                        <div class="mt-4">
                            {{ pagination_links($resources, 'edGov') }}
                        </div>
                        @else
                        <div class="ed-empty">
                            <i class="fa-regular fa-face-frown"></i>
                            <h4>{{ ui('No websites found') }}</h4>
                            <p>{{ ui('Try changing your search or filter and try again') }}</p>
                            <a href="{{ route('frontend.educational-resources') }}" class="ed-empty-btn text-decoration-none d-inline-block">{{ ui('Reset filters') }}</a>
                        </div>
                        @endif
                    </div>

                    @if($categories->isNotEmpty() || $hasFilters)
                    <div class="ed-section">
                        <h2 class="section-title mb-3"><i class="fa-solid fa-layer-group text-primary"></i> {{ ui('Subject-wise educational links') }}</h2>
                        @if($categories->isNotEmpty())
                        <div class="category-grid" data-no-translate>
                            @foreach($categories as $category)
                            @php($catCode = $category->settings['category'] ?? '')
                            @php($isActive = $catCode !== '' && $selectedCategory === $catCode)
                            <a href="{{ route('frontend.educational-resources', $baseFilterQuery(['category' => $isActive ? null : $catCode])) }}#edGov" class="cat-box {{ $isActive ? 'is-active' : '' }}" aria-pressed="{{ $isActive ? 'true' : 'false' }}">
                                <div class="cat-icon bg-{{ $category->settings['color'] ?? 'blue' }}"><i class="{{ $category->iconClass('fa-layer-group') }}"></i></div>
                                <h4>{{ $category->localized('title') }}</h4>
                                @if($category->localized('subtitle'))<p>{{ $category->localized('subtitle') }}</p>@endif
                            </a>
                            @endforeach
                        </div>
                        @else
                        <div class="ed-empty">
                            <i class="fa-regular fa-face-frown"></i>
                            <h4>{{ ui('No topics found') }}</h4>
                            <p>{{ ui('Try changing your search or filter and try again') }}</p>
                            <a href="{{ route('frontend.educational-resources') }}" class="ed-empty-btn text-decoration-none d-inline-block">{{ ui('Reset filters') }}</a>
                        </div>
                        @endif
                    </div>
                    @endif
                </div>

                <div class="col-lg-4">
                    @if($quickLinks->isNotEmpty())
                    <div class="ed-sidebar-card mb-4">
                        <div class="sidebar-header">
                            <i class="fa-solid fa-link"></i> {{ ui('Quick links') }}
                        </div>
                        <ul class="quick-link-list" data-no-translate>
                            @foreach($quickLinks as $quickLink)
                            @php($isExternal = preg_match('~\Ahttps?://~i', (string) $quickLink->link) === 1)
                            <li><a href="{{ $quickLink->link }}" @if($isExternal) target="_blank" rel="noopener noreferrer" @endif><i class="{{ $quickLink->iconClass('fa-link') }}"></i> {{ $quickLink->localized('title') }} <i class="fa-solid fa-chevron-right arrow"></i></a></li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    @if($documents->isNotEmpty())
                    <div class="ed-sidebar-card mb-4">
                        <div class="sidebar-header">
                            <i class="fa-solid fa-download"></i> {{ ui('Required documents') }}
                        </div>
                        <ul class="doc-download-list" data-no-translate>
                            @foreach($documents as $document)
                            @php($isPdf = str_ends_with(mb_strtolower((string) $document->link), '.pdf'))
                            <li>
                                <a href="{{ $document->link }}" @if($isPdf) download @elseif(preg_match('~\Ahttps?://~i', (string) $document->link) === 1) target="_blank" rel="noopener noreferrer" @endif>
                                    <i class="{{ $document->iconClass('fa-file-pdf') }} text-danger"></i>
                                    <span>{{ $document->localized('title') }}</span>
                                    <i class="fa-solid {{ $isPdf ? 'fa-download' : 'fa-arrow-up-right-from-square' }} dl-icon"></i>
                                </a>
                            </li>
                            @endforeach
                        </ul>
                        <div class="p-3 border-top">
                            <a href="{{ route('frontend.publications') }}" class="btn-view-more-docs">{{ ui('View more documents') }} <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            @if($stats->isNotEmpty())
            <div class="ed-stats-bar mt-4" data-no-translate>
                @foreach($stats as $stat)
                @if(!$loop->first)<div class="stat-divider"></div>@endif
                <div class="stat-item">
                    <div class="stat-icon"><i class="{{ $stat->iconClass('fa-link') }}"></i></div>
                    <div class="stat-text">
                        <strong>{{ $stat->localized('title') }}</strong>
                        @if($stat->localized('subtitle'))<span>{{ $stat->localized('subtitle') }}</span>@endif
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </section>
</main>
@endsection

@push('scripts')
<script src="{{ asset('assets/admin/pagination.js') }}" defer></script>
@endpush

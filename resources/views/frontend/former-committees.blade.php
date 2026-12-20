@extends('layouts.sko')

@section('title', ui('সাবেক ও মেয়াদোত্তীর্ণ কমিটি') . ' - SKO')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/former-committees.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/pagination.css') }}">
@endpush

@section('content')
    <main class="fc-page">
        <section class="about-hero">
            <img class="about-hero-bg" src="{{ asset('assets/frontend/sko/assets/images/hero-banner.jpg') }}" alt=""
                width="1920" height="500" fetchpriority="high" decoding="async" onerror="this.style.display='none'">
            <div class="container px-lg-4">
                <nav aria-label="{{ ui('Breadcrumb') }}">
                    <ol class="breadcrumb about-breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> {{ ui('হোম') }}</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ $activeOrganization ? route('frontend.org-details', ['organization' => $activeOrganization->slug]) : route('frontend.associate-orgs') }}">
                                {{ $activeOrganization ? $activeOrganization->displayName() : ui('সংগঠন') }}
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ ui('সাবেক ও মেয়াদোত্তীর্ণ কমিটি') }}</li>
                    </ol>
                </nav>
                <h1 class="hero-title">
                    {{ ui('সাবেক ও মেয়াদোত্তীর্ণ কমিটি') }}
                    <span>({{ $activeOrganization ? $activeOrganization->displayName() : ui('Former & Expired Committees') }})</span>
                </h1>
                <p class="hero-subtitle">
                    {{ ui('সংগঠনের ইতিহাস, ঐতিহ্য ও ধারাবাহিকতা বজায় রাখতে সাবেক ও মেয়াদোত্তীর্ণ কমিটির তালিকা') }}
                </p>
            </div>
        </section>

        <section class="fc-main">
            <div class="container">
                <div class="row g-4">
                    <div class="col-xl-3 col-lg-4 order-2 order-lg-1">
                        <div class="fc-widget widget-categories mb-4" data-no-translate>
                            <div class="widget-header">
                                <i class="fa-solid fa-users-rectangle"></i> {{ ui('কমিটি সমূহ') }}
                            </div>
                            <ul class="category-list">
                                <li>
                                    <a href="{{ route('frontend.former-committees', array_merge(\Illuminate\Support\Arr::except(request()->query(), ['status', 'page']), [])) }}"
                                        class="{{ $status === '' ? 'active' : '' }}">
                                        <i class="fa-solid fa-layer-group text-primary"></i>
                                        <span>{{ ui('সাবেক ও মেয়াদোত্তীর্ণ কমিটি') }}</span>
                                        <span class="badge bg-primary ms-auto">{{ system_number($statusCounts['former_expired']) }}</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('frontend.former-committees', array_merge(\Illuminate\Support\Arr::except(request()->query(), ['page']), ['status' => 'current'])) }}"
                                        class="{{ $status === 'current' ? 'active' : '' }}">
                                        <i class="fa-solid fa-circle-check text-success"></i>
                                        <span>{{ ui('বর্তমান কমিটি') }}</span>
                                        <span class="badge bg-success ms-auto">{{ system_number($statusCounts['current']) }}</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('frontend.former-committees', array_merge(\Illuminate\Support\Arr::except(request()->query(), ['page']), ['status' => 'former'])) }}"
                                        class="{{ $status === 'former' ? 'active' : '' }}">
                                        <i class="fa-solid fa-users text-primary"></i>
                                        <span>{{ ui('সাবেক কমিটি') }}</span>
                                        <span class="badge bg-primary ms-auto">{{ system_number($statusCounts['former']) }}</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('frontend.former-committees', array_merge(\Illuminate\Support\Arr::except(request()->query(), ['page']), ['status' => 'expired'])) }}"
                                        class="{{ $status === 'expired' ? 'active' : '' }}">
                                        <i class="fa-solid fa-hourglass-end text-warning"></i>
                                        <span>{{ ui('মেয়াদোত্তীর্ণ কমিটি') }}</span>
                                        <span class="badge bg-warning text-dark ms-auto">{{ system_number($statusCounts['expired']) }}</span>
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <div class="fc-widget widget-total mb-4" data-no-translate>
                            <div class="widget-body text-center">
                                <i class="fa-solid fa-users-gear text-primary mb-2" style="font-size: 32px;"></i>
                                <h4>{{ ui('মোট কমিটি') }}</h4>
                                <div class="total-number">{{ system_number($statusCounts['all']) }}</div>
                                <p class="text-muted small mb-0">
                                    ({{ ui('বর্তমান') }} + {{ ui('সাবেক') }} + {{ ui('মেয়াদোত্তীর্ণ') }})
                                </p>
                            </div>
                        </div>

                        <div class="fc-widget widget-info" data-no-translate>
                            <div class="widget-body">
                                <i class="fa-solid fa-circle-info text-primary mb-2"></i>
                                <p class="mb-0 small text-muted">
                                    {{ ui('নিম্নোক্ত কমিটির বিস্তারিত তথ্য জানতে কমিটির নামের উপর ক্লিক করুন।') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-9 col-lg-8 order-1 order-lg-2">
                        <div class="fc-toolbar mb-3" data-no-translate>
                            <div class="fc-tabs flex-wrap">
                                <a href="{{ route('frontend.former-committees', array_merge(\Illuminate\Support\Arr::except(request()->query(), ['page']), ['status' => 'current'])) }}"
                                    class="fc-tab text-decoration-none {{ $status === 'current' ? 'active' : '' }}">
                                    <i class="fa-regular fa-user"></i> {{ ui('বর্তমান কমিটি') }}
                                    ({{ system_number($statusCounts['current']) }})
                                </a>
                                <a href="{{ route('frontend.former-committees', array_merge(\Illuminate\Support\Arr::except(request()->query(), ['page']), ['status' => 'former'])) }}"
                                    class="fc-tab text-decoration-none {{ $status === 'former' ? 'active' : '' }}">
                                    <i class="fa-solid fa-users"></i> {{ ui('সাবেক কমিটি') }}
                                    ({{ system_number($statusCounts['former']) }})
                                </a>
                                <a href="{{ route('frontend.former-committees', array_merge(\Illuminate\Support\Arr::except(request()->query(), ['page']), ['status' => 'expired'])) }}"
                                    class="fc-tab text-decoration-none {{ $status === 'expired' ? 'active' : '' }}">
                                    <i class="fa-regular fa-clock"></i> {{ ui('মেয়াদোত্তীর্ণ কমিটি') }}
                                    ({{ system_number($statusCounts['expired']) }})
                                </a>
                            </div>
                        </div>

                        <form method="GET" action="{{ route('frontend.former-committees') }}"
                            class="card border-0 shadow-sm p-3 mb-4" data-no-translate>
                            <input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
                            @if ($status !== '')
                                <input type="hidden" name="status" value="{{ $status }}">
                            @endif
                            <div class="row g-2 align-items-end">
                                <div class="col-md-3 col-sm-6">
                                    <label class="form-label small text-muted" for="fc-organization">{{ ui('সংগঠনের নাম') }}</label>
                                    <select id="fc-organization" name="organization" class="form-select form-select-sm"
                                        onchange="this.form.submit()">
                                        <option value="">{{ ui('সব সংগঠন') }}</option>
                                        @foreach ($organizations as $organization)
                                            <option value="{{ $organization->slug }}" @selected($activeOrganization?->id === $organization->id)>
                                                {{ $organization->displayName() }}@if ($organization->acronym) ({{ $organization->acronym }}) @endif
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2 col-sm-6">
                                    <label class="form-label small text-muted" for="fc-type">{{ ui('কমিটির ধরন') }}</label>
                                    <select id="fc-type" name="type" class="form-select form-select-sm"
                                        onchange="this.form.submit()">
                                        <option value="">{{ ui('সব ধরন') }}</option>
                                        @foreach ($committeeTypes as $committeeType)
                                            <option value="{{ $committeeType->id }}" @selected($typeId === $committeeType->id)>
                                                {{ $committeeType->localizedName() }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2 col-sm-6">
                                    <label class="form-label small text-muted" for="fc-district">{{ ui('জেলা') }}</label>
                                    <select id="fc-district" name="district" class="form-select form-select-sm"
                                        onchange="this.form.submit()">
                                        <option value="">{{ ui('সব জেলা') }}</option>
                                        @foreach ($districts as $district)
                                            <option value="{{ $district->id }}" @selected($districtId === $district->id)>
                                                {{ $district->displayName() }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <label class="form-label small text-muted" for="fc-search">{{ ui('Search') }}</label>
                                    <input id="fc-search" type="search" name="search" value="{{ $search }}"
                                        maxlength="100" class="form-control form-control-sm"
                                        placeholder="{{ ui('কমিটির নাম, সংগঠন বা জেলার নাম দিয়ে খুঁজুন...') }}">
                                </div>
                                <div class="col-md-2 d-flex gap-2">
                                    <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                                        <i class="fa-solid fa-magnifying-glass me-1"></i> {{ ui('খুঁজুন') }}
                                    </button>
                                    <a href="{{ route('frontend.former-committees') }}"
                                        class="btn btn-outline-secondary btn-sm" title="{{ ui('রিসেট') }}">
                                        <i class="fa-solid fa-rotate-left"></i>
                                    </a>
                                </div>
                            </div>
                        </form>

                        <div id="former-committee-results" data-no-translate>
                            <div class="row g-3" id="committeeGrid">
                                @forelse ($committees as $committee)
                                    <div class="col-md-6 col-lg-4 committee-item">
                                        <div class="committee-card pt-4">
                                            <div class="card-top-badge {{ $committee->statusBadgeClass() }}">
                                                {{ $committee->statusLabel() }}
                                            </div>
                                            <h5 class="card-title">
                                                <a href="{{ route('frontend.committee-details', $committee) }}"
                                                    class="text-decoration-none text-dark">
                                                    {{ $committee->localized('name') }}
                                                </a>
                                            </h5>
                                            <div class="small text-primary fw-semibold mb-2">
                                                <i class="fa-solid fa-building-columns me-1"></i>
                                                {{ $committee->organizationDisplayName() }}
                                            </div>
                                            <div class="card-meta mb-2">
                                                <span><i class="fa-regular fa-calendar"></i> {{ $committee->localizedTenure() }}</span>
                                                <span><i class="fa-solid fa-location-dot"></i> {{ $committee->locationLabel() }}</span>
                                            </div>
                                            <div class="small text-muted mb-3">
                                                <div><i class="fa-solid fa-sitemap me-1"></i> {{ $committee->committeeType?->localizedName() ?? '—' }}</div>
                                                <div><i class="fa-regular fa-calendar-check me-1"></i> {{ ui('মেয়াদ শেষ') }}: {{ $committee->end_date ? system_date($committee->end_date) : '—' }}</div>
                                            </div>
                                            @if ($committee->localized('description'))
                                                <p class="small text-muted mb-3">
                                                    {{ \Illuminate\Support\Str::limit(strip_tags($committee->localized('description')), 90) }}
                                                </p>
                                            @endif
                                            <div class="card-actions mt-auto">
                                                <a href="{{ route('frontend.committee-details', $committee) }}"
                                                    class="btn btn-primary btn-sm">
                                                    <i class="fa-regular fa-eye"></i> {{ ui('বিস্তারিত') }}
                                                </a>
                                                @if ($committee->organization)
                                                    <a href="{{ route('frontend.org-details', ['organization' => $committee->organization->slug]) }}"
                                                        class="btn btn-outline-primary btn-sm">
                                                        <i class="fa-solid fa-sitemap"></i> {{ ui('সংগঠন') }}
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <div class="card border-0 shadow-sm p-5 text-center text-muted">
                                            <i class="fa-regular fa-folder-open fs-2 mb-2 d-block"></i>
                                            {{ ui('কোনো কমিটি পাওয়া যায়নি') }}
                                        </div>
                                    </div>
                                @endforelse
                            </div>

                            @if ($committees->total() > 0)
                                <div class="fc-pagination mt-4">
                                    {{ pagination_links($committees, 'former-committee-results') }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('scripts')
    <script src="{{ asset('assets/admin/pagination.js') }}" defer></script>
@endpush

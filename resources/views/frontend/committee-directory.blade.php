@extends('layouts.sko')

@section('title', ui('অনুমোদিত কমিটির তালিকা') . ' - SKO')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/former-list.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/pagination.css') }}">
@endpush

@section('content')
    <main class="fl-page">
        <section class="about-hero">
            <img class="about-hero-bg"
                src="{{ $hero?->image_path ? asset($hero->image_path) : asset('assets/frontend/sko/assets/images/hero-banner.jpg') }}"
                alt="" width="1920" height="500" fetchpriority="high" decoding="async"
                onerror="this.style.display='none'">
            <div class="container px-lg-4">
                <nav aria-label="{{ ui('Breadcrumb') }}">
                    <ol class="breadcrumb about-breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> {{ ui('হোম') }}</a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ route('frontend.associate-orgs') }}">{{ ui('সংগঠন') }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ ui('অনুমোদিত কমিটির তালিকা') }}</li>
                    </ol>
                </nav>
                <div data-no-translate>
                    <h1 class="hero-title">
                        @if ($hero)
                            {{ $hero->localized('title') }}
                        @else
                            {{ ui('অনুমোদিত কমিটির তালিকা') }}
                        @endif
                        <span>({{ $activeOrganization ? $activeOrganization->displayName() : ui('Approved Committee List') }})</span>
                    </h1>
                    <p class="hero-subtitle">
                        {{ $hero ? ($hero->localized('subtitle') ?: ui('অনুমোদিত কমিটিসমূহের তথ্য এখানে প্রদান করা হলো।')) : ui('অনুমোদিত কমিটিসমূহের তথ্য এখানে প্রদান করা হলো।') }}
                    </p>
                </div>
            </div>
        </section>

        <section class="fl-main">
            <div class="container">
                <div class="row g-4">
                    <div class="col-xl-3 col-lg-4 order-2 order-lg-1">
                        <div class="fl-widget widget-categories mb-4" data-no-translate>
                            <div class="widget-header">
                                <i class="fa-solid fa-users-rectangle"></i> {{ ui('কমিটি সমূহ') }}
                            </div>
                            <ul class="category-list">
                                <li>
                                    <a href="{{ route('frontend.committee-directory', \Illuminate\Support\Arr::except(request()->query(), ['scope', 'status', 'type', 'page'])) }}"
                                        class="{{ $scope === '' && $status === '' && $typeId === null ? 'active' : '' }}">
                                        <i class="fa-solid fa-layer-group text-primary"></i>
                                        <span>{{ ui('সব কমিটি') }}</span>
                                        <span class="badge bg-primary ms-auto">{{ system_number($totalCommitteesCount) }}</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('frontend.committee-directory', array_merge(\Illuminate\Support\Arr::except(request()->query(), ['status', 'page']), ['scope' => 'current'])) }}"
                                        class="{{ $scope === 'current' || $status === 'current' ? 'active' : '' }}">
                                        <i class="fa-regular fa-user text-success"></i>
                                        <span>{{ ui('বর্তমান কমিটি') }}</span>
                                        <span class="badge bg-success ms-auto">{{ system_number($overallStatusCounts['current']) }}</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('frontend.committee-directory', array_merge(\Illuminate\Support\Arr::except(request()->query(), ['status', 'page']), ['scope' => 'former_expired'])) }}"
                                        class="{{ $scope === 'former_expired' || in_array($status, ['former', 'expired'], true) ? 'active' : '' }}">
                                        <i class="fa-solid fa-users text-primary"></i>
                                        <span>{{ ui('সাবেক ও মেয়াদোত্তীর্ণ কমিটি') }}</span>
                                        <span class="badge bg-primary ms-auto">{{ system_number($overallStatusCounts['former'] + $overallStatusCounts['expired']) }}</span>
                                    </a>
                                </li>
                                @foreach ($committeeTypes as $committeeType)
                                    <li>
                                        <a href="{{ route('frontend.committee-directory', array_merge(\Illuminate\Support\Arr::except(request()->query(), ['page']), ['type' => $committeeType->id])) }}"
                                            class="{{ $typeId === $committeeType->id ? 'active' : '' }}">
                                            <i class="{{ $committeeType->icon ?: 'fa-solid fa-sitemap' }} text-primary"></i>
                                            <span>{{ $committeeType->localizedName() }}</span>
                                            <span class="badge bg-light text-dark ms-auto">{{ system_number($committeeType->committees_count) }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="fl-widget widget-summary mb-4" data-no-translate>
                            <div class="widget-header bg-blue-light text-blue">
                                <i class="fa-solid fa-circle-info"></i> {{ ui('সংক্ষিপ্ত পরিসংখ্যান') }}
                            </div>
                            <ul class="summary-list">
                                <li>
                                    <span><i class="fa-regular fa-calendar"></i> {{ ui('মোট কমিটি') }}</span>
                                    <strong>{{ system_number($totalCommitteesCount) }}</strong>
                                </li>
                                <li>
                                    <span><i class="fa-regular fa-user"></i> {{ ui('বর্তমান কমিটি') }}</span>
                                    <strong>{{ system_number($overallStatusCounts['current']) }}</strong>
                                </li>
                                <li>
                                    <span><i class="fa-solid fa-users"></i> {{ ui('সাবেক কমিটি') }}</span>
                                    <strong>{{ system_number($overallStatusCounts['former']) }}</strong>
                                </li>
                                <li>
                                    <span><i class="fa-solid fa-hourglass-end"></i> {{ ui('মেয়াদোত্তীর্ণ কমিটি') }}</span>
                                    <strong>{{ system_number($overallStatusCounts['expired']) }}</strong>
                                </li>
                                @foreach ($committeeTypes->take(4) as $summaryType)
                                    <li>
                                        <span><i class="{{ $summaryType->icon ?: 'fa-solid fa-sitemap' }}"></i> {{ $summaryType->localizedName() }}</span>
                                        <strong>{{ system_number($summaryType->committees_count) }}</strong>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="fl-widget widget-info" data-no-translate>
                            <div class="widget-body">
                                <i class="fa-solid fa-circle-info text-primary mb-2"></i>
                                <p class="mb-0 small text-muted">
                                    {{ ui('নিম্নোক্ত কমিটির বিস্তারিত তথ্য জানতে কমিটির নামের উপর ক্লিক করুন।') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-9 col-lg-8 order-1 order-lg-2">
                        <div class="fl-card filter-card mb-4" data-no-translate>
                            <div class="filter-header">
                                <i class="fa-solid fa-filter text-primary"></i> {{ ui('অনুসন্ধান ও ফিল্টার') }}
                            </div>
                            <form method="GET" action="{{ route('frontend.committee-directory') }}" class="filter-body">
                                <input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
                                @if ($scope !== '')
                                    <input type="hidden" name="scope" value="{{ $scope }}">
                                @endif
                                @if ($status !== '')
                                    <input type="hidden" name="status" value="{{ $status }}">
                                @endif
                                <div class="row g-3">
                                    <div class="col-md-3 col-sm-6">
                                        <label class="form-label small text-muted" for="filter-type">{{ ui('কমিটির ধরন') }}</label>
                                        <select id="filter-type" name="type" class="form-select form-select-sm"
                                            onchange="this.form.submit()">
                                            <option value="">{{ ui('সব ধরন') }}</option>
                                            @foreach ($committeeTypes as $committeeType)
                                                <option value="{{ $committeeType->id }}" @selected($typeId === $committeeType->id)>
                                                    {{ $committeeType->localizedName() }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-3 col-sm-6">
                                        <label class="form-label small text-muted" for="filter-organization">{{ ui('সংগঠনের নাম') }}</label>
                                        <select id="filter-organization" name="organization" class="form-select form-select-sm"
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
                                        <label class="form-label small text-muted" for="filter-district">{{ ui('জেলা') }}</label>
                                        <select id="filter-district" name="district" class="form-select form-select-sm"
                                            onchange="this.form.submit()">
                                            <option value="">{{ ui('সব জেলা') }}</option>
                                            @foreach ($districts as $district)
                                                <option value="{{ $district->id }}" @selected($districtId === $district->id)>
                                                    {{ $district->displayName() }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-2 col-sm-6">
                                        <label class="form-label small text-muted" for="filter-year">{{ ui('বছর') }}</label>
                                        <select id="filter-year" name="year" class="form-select form-select-sm"
                                            onchange="this.form.submit()">
                                            <option value="">{{ ui('সব বছর') }}</option>
                                            @foreach ($years as $committeeYear)
                                                <option value="{{ $committeeYear }}" @selected($year === $committeeYear)>
                                                    {{ system_number($committeeYear) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-2 d-flex align-items-end gap-2">
                                        <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                                            <i class="fa-solid fa-magnifying-glass me-1"></i> {{ ui('খুঁজুন') }}
                                        </button>
                                        <a href="{{ route('frontend.committee-directory') }}"
                                            class="btn btn-outline-secondary btn-sm" title="{{ ui('রিসেট') }}">
                                            <i class="fa-solid fa-rotate-left"></i>
                                        </a>
                                    </div>

                                    <div class="col-12 mt-2">
                                        <div class="search-input-group">
                                            <input type="search" name="search" value="{{ $search }}" maxlength="100"
                                                class="form-control form-control-sm"
                                                placeholder="{{ ui('কমিটির নাম, সংগঠন বা জেলার নাম দিয়ে খুঁজুন...') }}"
                                                aria-label="{{ ui('Search') }}">
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="fl-tabs mb-3 flex-wrap" data-no-translate>
                            <a href="{{ route('frontend.committee-directory', \Illuminate\Support\Arr::except(request()->query(), ['status', 'scope', 'page'])) }}"
                                class="fl-tab text-decoration-none {{ $status === '' && $scope === '' ? 'active' : '' }}">
                                {{ ui('সব কমিটি') }} ({{ system_number($tabCounts['all']) }})
                            </a>
                            <a href="{{ route('frontend.committee-directory', array_merge(\Illuminate\Support\Arr::except(request()->query(), ['scope', 'page']), ['status' => 'current'])) }}"
                                class="fl-tab text-decoration-none {{ $status === 'current' || $scope === 'current' ? 'active' : '' }}">
                                {{ ui('বর্তমান কমিটি') }} ({{ system_number($tabCounts['current']) }})
                            </a>
                            <a href="{{ route('frontend.committee-directory', array_merge(\Illuminate\Support\Arr::except(request()->query(), ['scope', 'page']), ['status' => 'former'])) }}"
                                class="fl-tab text-decoration-none {{ $status === 'former' ? 'active' : '' }}">
                                {{ ui('সাবেক কমিটি') }} ({{ system_number($tabCounts['former']) }})
                            </a>
                            <a href="{{ route('frontend.committee-directory', array_merge(\Illuminate\Support\Arr::except(request()->query(), ['scope', 'page']), ['status' => 'expired'])) }}"
                                class="fl-tab text-decoration-none {{ $status === 'expired' ? 'active' : '' }}">
                                {{ ui('মেয়াদোত্তীর্ণ কমিটি') }} ({{ system_number($tabCounts['expired']) }})
                            </a>
                        </div>

                        <div class="fl-card table-card" id="committee-results" data-no-translate>
                            <div class="table-responsive">
                                <table class="table fl-table align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>{{ ui('ক্রমিক') }}</th>
                                            <th>{{ ui('কমিটির নাম') }}</th>
                                            <th>{{ ui('সংগঠন') }}</th>
                                            <th>{{ ui('জেলা / বিভাগ') }}</th>
                                            <th>{{ ui('কার্যকাল') }}</th>
                                            <th>{{ ui('মেয়াদ শেষ') }}</th>
                                            <th>{{ ui('অবস্থা') }}</th>
                                            <th>{{ ui('বিস্তারিত') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($committees as $committee)
                                            <tr>
                                                <td>{{ system_number(($committees->firstItem() ?? 1) + $loop->index) }}</td>
                                                <td class="fw-bold">
                                                    <a href="{{ route('frontend.committee-details', $committee) }}"
                                                        class="text-decoration-none text-dark">
                                                        {{ $committee->localized('name') }}
                                                    </a>
                                                </td>
                                                <td>{{ $committee->organizationDisplayName() }}</td>
                                                <td>
                                                    {{ $committee->locationLabel() }}
                                                    @if ($committee->division && $committee->district)
                                                        <small class="d-block text-muted">{{ $committee->division->displayName() }}</small>
                                                    @endif
                                                </td>
                                                <td>{{ $committee->localizedTenure() }}</td>
                                                <td>{{ $committee->end_date ? system_date($committee->end_date) : '—' }}</td>
                                                <td>
                                                    <span class="badge {{ $committee->statusBadgeClass() }}">
                                                        {{ $committee->statusLabel() }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('frontend.committee-details', $committee) }}"
                                                        class="btn-table-action">
                                                        <i class="fa-regular fa-eye me-1"></i> {{ ui('বিস্তারিত') }}
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center py-5 text-muted">
                                                    <i class="fa-regular fa-folder-open fs-3 d-block mb-2"></i>
                                                    {{ ui('কোনো কমিটি পাওয়া যায়নি') }}
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            @if ($committees->total() > 0)
                                <div class="table-footer" data-no-translate>
                                    {{ pagination_links($committees, 'committee-results') }}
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

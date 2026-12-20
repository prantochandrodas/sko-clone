@extends('layouts.sko')

@section('title', ui('নোটিশ বোর্ড') . ' - SKO')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/notices.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/pagination.css') }}">
@endpush

@section('content')
    <main class="nt-page">

        <section class="about-hero">
            <img class="about-hero-bg"
                src="{{ $noticeBanner?->banner_image ? asset($noticeBanner->banner_image) : asset('assets/frontend/sko/assets/images/hero-banner.jpg') }}"
                alt="" width="1920" height="500" fetchpriority="high" decoding="async"
                onerror="this.style.display='none'">
            <div class="container px-lg-4">
                <nav aria-label="{{ ui('Breadcrumb') }}">
                    <ol class="breadcrumb about-breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i>
                                {{ ui('হোম') }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('frontend.news') }}">{{ ui('সংবাদ ও নোটিশ') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            {{ $noticeBanner?->localized('title') ?: ui('নোটিশ বোর্ড') }}</li>
                    </ol>
                </nav>
                <h1 class="hero-title">
                    {{ $noticeBanner?->localized('title') ?: ui('নোটিশ বোর্ড') }}
                    @if ($noticeBanner && app()->getLocale() !== 'en')
                        <span>({{ $noticeBanner->title_en }})</span>
                    @elseif (!$noticeBanner)
                        <span>({{ ui('Notices') }})</span>
                    @endif
                </h1>
                <p class="hero-subtitle">
                    {{ $noticeBanner?->localized('subtitle') ?: ui('SKO ও সহযোগী সংগঠনের সকল অফিসিয়াল নোটিশ, বিজ্ঞপ্তি ও নির্দেশনা') }}
                </p>
            </div>
        </section>

        <section class="nt-main">
            <div class="container">
                <div class="row g-4">

                    <div class="col-xl-3 col-lg-4 order-2 order-lg-1">
                        <div class="nt-widget widget-categories mb-4" data-no-translate>
                            <div class="widget-header">
                                <i class="fa-regular fa-folder-open"></i> {{ ui('নোটিশ ক্যাটাগরি') }}
                            </div>
                            <ul class="category-list">
                                <li>
                                    <a href="{{ route('frontend.notices', \Illuminate\Support\Arr::except(request()->query(), ['category', 'page'])) }}"
                                        class="{{ $categoryId === null ? 'active' : '' }}">
                                        <span><i class="fa-solid fa-layer-group"></i> {{ ui('সকল নোটিশ') }}</span>
                                        <span class="badge">{{ system_number($totalNoticesCount) }}</span>
                                    </a>
                                </li>
                                @foreach ($categories as $category)
                                    <li>
                                        <a href="{{ route('frontend.notices', array_merge(\Illuminate\Support\Arr::except(request()->query(), ['page']), ['category' => $category->id])) }}"
                                            class="{{ $categoryId === $category->id ? 'active' : '' }}">
                                            <span><i class="{{ $category->icon ?: 'fa-solid fa-layer-group' }}"></i>
                                                {{ $category->localized('name') }}</span>
                                            <span class="badge">{{ system_number($category->notices_count) }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <div class="col-xl-6 col-lg-8 order-1 order-lg-2">

                        <div class="nt-card search-filter-card mb-4" data-no-translate>
                            <div class="card-header-title">
                                <i class="fa-solid fa-magnifying-glass text-primary"></i> {{ ui('নোটিশ অনুসন্ধান') }}
                            </div>
                            <form method="GET" action="{{ route('frontend.notices') }}" class="card-body">
                                <input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
                                <div class="search-input-group mb-3">
                                    <input type="search" name="search" value="{{ $search }}" maxlength="100"
                                        class="form-control"
                                        placeholder="{{ ui('নোটিশের শিরোনাম বা সার্ক নম্বর লিখুন...') }}">
                                    <button type="submit" class="btn btn-primary"><i
                                            class="fa-solid fa-magnifying-glass"></i> {{ ui('খুঁজুন') }}</button>
                                </div>
                                <div class="filter-row">
                                    <select name="category" class="form-select form-select-sm"
                                        aria-label="{{ ui('নোটিশ ধরন') }}">
                                        <option value="">{{ ui('নোটিশ ধরন') }}</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}" @selected($categoryId === $category->id)>
                                                {{ $category->localized('name') }}</option>
                                        @endforeach
                                    </select>
                                    <select name="organization" class="form-select form-select-sm"
                                        aria-label="{{ ui('সংগঠন') }}">
                                        <option value="">{{ ui('সংগঠন') }}</option>
                                        @foreach ($organizations as $organization)
                                            <option value="{{ $organization->slug }}" @selected($activeOrganization?->id === $organization->id)>
                                                {{ app()->getLocale() === 'en' ? ($organization->name_en ?: $organization->name_bn) : $organization->name_bn }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <select name="year" class="form-select form-select-sm"
                                        aria-label="{{ ui('প্রকাশের বছর') }}">
                                        <option value="">{{ ui('প্রকাশের বছর') }}</option>
                                        @foreach ($years as $archiveYear)
                                            <option value="{{ $archiveYear }}" @selected($year === $archiveYear)>
                                                {{ system_number($archiveYear) }}</option>
                                        @endforeach
                                    </select>
                                    <select name="status" class="form-select form-select-sm"
                                        aria-label="{{ ui('অবস্থা') }}">
                                        <option value="">{{ ui('অবস্থা') }}</option>
                                        <option value="important" @selected($status === 'important')>{{ ui('Important') }}
                                        </option>
                                        <option value="new" @selected($status === 'new')>{{ ui('New') }}</option>
                                        <option value="regular" @selected($status === 'regular')>{{ ui('Regular') }}</option>
                                    </select>
                                    <a href="{{ route('frontend.notices') }}"
                                        class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1"><i
                                            class="fa-solid fa-rotate-right"></i> {{ ui('রিসেট') }}</a>
                                </div>
                            </form>
                        </div>

                        <div class="section-title mb-3">
                            <i class="fa-solid fa-list-ul"></i> {{ ui('সর্বশেষ নোটিশসমূহ') }}
                        </div>

                        <div class="nt-card table-card" id="notice-results" data-no-translate>
                            <div class="table-responsive">
                                <table class="table nt-table align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>{{ ui('ক্রমিক') }}</th>
                                            <th>{{ ui('নোটিশের শিরোনাম') }}</th>
                                            <th>{{ ui('সার্ক নম্বর') }}</th>
                                            <th>{{ ui('প্রকাশের তারিখ') }}</th>
                                            <th>{{ ui('ধরন') }}</th>
                                            <th>{{ ui('ডাউনলোড') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($notices as $notice)
                                            <tr>
                                                <td>{{ system_number(($notices->firstItem() ?? 1) + $loop->index) }}</td>
                                                <td class="fw-bold">
                                                    <a href="{{ route('frontend.notices.show', $notice) }}"
                                                        class="text-decoration-none text-dark">{{ $notice->localized('title') }}</a>
                                                    @if ($notice->is_new)
                                                        <span class="badge badge-new ms-1">{{ ui('নতুন') }}</span>
                                                    @endif
                                                </td>
                                                <td>{{ $notice->circular_no }}</td>
                                                <td><i class="fa-regular fa-calendar me-1 text-muted"></i>
                                                    {{ system_date($notice->published_date) }}</td>
                                                <td>
                                                    <span
                                                        class="badge badge-type {{ $notice->category?->badge_class ?? 'badge-central' }}">
                                                        {{ $notice->category?->badgeLabel() ?? '-' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @if ($notice->file_path)
                                                        <a href="{{ asset($notice->file_path) }}" target="_blank"
                                                            rel="noopener" class="btn-action"
                                                            title="{{ ui('View file') }}"><i
                                                                class="fa-solid fa-file-pdf"></i></a>
                                                        <a href="{{ asset($notice->file_path) }}" download
                                                            class="btn-action" title="{{ ui('ডাউনলোড') }}"><i
                                                                class="fa-solid fa-download"></i></a>
                                                    @else
                                                        <a href="{{ route('frontend.notices.show', $notice) }}"
                                                            class="btn-action" title="{{ ui('View') }}"><i
                                                                class="fa-solid fa-eye"></i></a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-4 text-muted">
                                                    {{ ui('No records found') }}</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            @if ($notices->total() > 0)
                                <div class="table-footer">
                                    {{ pagination_links($notices, 'notice-results') }}
                                </div>
                            @endif
                        </div>

                    </div>

                    <div class="col-xl-3 col-lg-12 order-3">

                        <div class="nt-widget widget-important mb-4" data-no-translate>
                            <div class="widget-header bg-danger text-white">
                                <i class="fa-solid fa-bullhorn"></i> {{ ui('গুরুত্বপূর্ণ নোটিশ') }}
                            </div>
                            @if ($importantNotice)
                                <a href="{{ route('frontend.notices.show', $importantNotice) }}"
                                    class="important-notice-link">
                                    <div class="icon-box bg-danger-light text-danger"><i
                                            class="fa-solid fa-file-signature"></i></div>
                                    <div class="info">
                                        <h6>{{ $importantNotice->localized('title') }}</h6>
                                    </div>
                                    <i class="fa-solid fa-chevron-right ms-auto text-muted"></i>
                                </a>
                            @else
                                <div class="important-notice-link">
                                    <div class="icon-box bg-danger-light text-danger"><i
                                            class="fa-solid fa-file-signature"></i></div>
                                    <div class="info">
                                        <h6 class="text-muted">{{ ui('No important notices right now') }}</h6>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="nt-widget widget-archive mb-4" data-no-translate>
                            <div class="widget-header">
                                <i class="fa-solid fa-box-archive"></i> {{ ui('নোটিশ আর্কাইভ') }}
                            </div>
                            <form method="GET" action="{{ route('frontend.notices') }}" class="widget-body">
                                @if ($search !== '')
                                    <input type="hidden" name="search" value="{{ $search }}">
                                @endif
                                @if ($categoryId !== null)
                                    <input type="hidden" name="category" value="{{ $categoryId }}">
                                @endif
                                @if ($organizationId !== null)
                                    <input type="hidden" name="organization" value="{{ $activeOrganization?->slug }}">
                                @endif
                                @if ($status !== '')
                                    <input type="hidden" name="status" value="{{ $status }}">
                                @endif
                                <input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
                                <select name="year" class="form-select form-select-sm" onchange="this.form.submit()"
                                    aria-label="{{ ui('নোটিশ আর্কাইভ') }}">
                                    <option value="">{{ ui('বছর নির্বাচন করুন') }}</option>
                                    @foreach ($years as $archiveYear)
                                        <option value="{{ $archiveYear }}" @selected($year === $archiveYear)>
                                            {{ system_year($archiveYear) }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </div>

                        <div class="nt-widget widget-recent mb-4" data-no-translate>
                            <div class="widget-header">
                                <i class="fa-regular fa-clock"></i> {{ ui('সাম্প্রতিক নোটিশ') }}
                            </div>
                            <ul class="recent-list">
                                @forelse($recentNotices as $recent)
                                    <li>
                                        <a href="{{ $recent->file_path ? asset($recent->file_path) : route('frontend.notices.show', $recent) }}"
                                            @if ($recent->file_path) target="_blank" rel="noopener" @endif
                                            class="icon-box bg-danger-light text-danger text-decoration-none"><i
                                                class="fa-solid fa-file-pdf"></i></a>
                                        <div class="info">
                                            <h6><a href="{{ route('frontend.notices.show', $recent) }}"
                                                    class="text-decoration-none text-dark">{{ $recent->localized('title') }}</a>
                                            </h6>
                                            <span>{{ system_date($recent->published_date) }}</span>
                                        </div>
                                    </li>
                                @empty
                                    <li>
                                        <div class="info">
                                            <span class="text-muted">{{ ui('No records found') }}</span>
                                        </div>
                                    </li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="nt-info-bar mt-4">
                    <div class="info-icon"><i class="fa-solid fa-circle-info"></i></div>
                    <div class="info-text">
                        <h5>{{ ui('নোটিশ সম্পর্কিত নির্দেশনা') }}</h5>
                        <ul>
                            <li><i class="fa-solid fa-check text-success"></i>
                                {{ ui('প্রকাশিত সকল নোটিশ SKO ও সহযোগী সংগঠনের অফিসিয়াল নির্দেশনা হিসেবে গণ্য হবে।') }}
                            </li>
                            <li><i class="fa-solid fa-check text-success"></i>
                                {{ ui('প্রয়োজনীয় নথি ডাউনলোড করে সংরক্ষণ করুন এবং সংশ্লিষ্ট কমিটি/ইউনিটকে অবহিত করুন।') }}
                            </li>
                        </ul>
                    </div>
                    <div class="info-img">
                        <i class="fa-solid fa-clipboard-check"></i>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('scripts')
    <script src="{{ asset('assets/admin/pagination.js') }}" defer></script>
    <script src="{{ asset('assets/frontend/sko/js/notices.js') }}" defer></script>
@endpush

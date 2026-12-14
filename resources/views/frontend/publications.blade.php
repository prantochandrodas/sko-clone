@extends('layouts.sko')

@section('title', ui('পত্রিকা ও প্রকাশনা') . ' - SKO | ' . ($systemSettings['system_name'] ?? 'SKO'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/publications.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/pagination.css') }}">
@endpush

@section('content')
    <main class="pub-page">

        <section class="about-hero">
            <img class="about-hero-bg"
                src="{{ $publicationBanner?->banner_image ? asset($publicationBanner->banner_image) : asset('assets/frontend/sko/assets/images/hero-banner.jpg') }}"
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
                            {{ $publicationBanner?->localized('title') ?: ui('পত্রিকা ও প্রকাশনা') }}</li>
                    </ol>
                </nav>
                <h1 class="hero-title">
                    {{ $publicationBanner?->localized('title') ?: ui('পত্রিকা ও প্রকাশনা') }}
                    @if ($publicationBanner && app()->getLocale() !== 'en')
                        <span>({{ $publicationBanner->title_en }})</span>
                    @elseif (!$publicationBanner)
                        <span>({{ ui('Newspaper / Publications') }})</span>
                    @endif
                </h1>
                <p class="hero-subtitle">
                    {{ $publicationBanner?->localized('subtitle') ?: ui('SKO-এর নিয়মিত পত্রিকা, ম্যাগাজিন, বিশেষ সংখ্যা ও অন্যান্য প্রকাশনা') }}
                </p>
            </div>
        </section>

        <section class="pub-main">
            <div class="container">
                <div class="row g-4">

                    <div class="col-lg-3 col-xl-3">
                        <div class="pub-sidebar-card mb-4" data-no-translate>
                            <div class="sidebar-header bg-primary text-white">
                                <i class="fa-regular fa-folder-open"></i> {{ ui('প্রকাশনা ক্যাটাগরি') }}
                            </div>
                            <ul class="pub-category-list">
                                @foreach ($categories as $category)
                                    <li>
                                        <a href="{{ route('frontend.publications', array_merge(\Illuminate\Support\Arr::except(request()->query(), ['page', 'all']), ['category' => $category->id])) }}"
                                            class="{{ $categoryId === $category->id || ($categoryId === null && !$isFiltered && $loop->first) ? 'active' : '' }}">
                                            <i class="{{ $category->icon ?: 'fa-regular fa-newspaper' }}"></i>
                                            {{ $category->localized('name') }}
                                            <span class="badge">{{ system_number($category->publications_count) }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="archive-cta-card">
                            <div class="archive-icon"><i class="fa-solid fa-book-open-reader"></i></div>
                            <h3>{{ ui('ডিজিটাল আর্কাইভ') }}</h3>
                            <p>{{ ui('পূর্বের সব পত্রিকা ও প্রকাশনা এক জায়গায়') }}</p>
                            <a href="{{ route('frontend.publications', ['all' => 1]) }}"
                                class="btn-archive">{{ ui('আর্কাইভ দেখুন') }} <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-9 col-xl-6">

                        @if ($featuredPublication)
                            <div class="pub-featured-card mb-4" data-no-translate>
                                <span class="featured-badge"><i class="fa-solid fa-star"></i>
                                    {{ ui('সর্বশেষ প্রকাশনা') }}</span>
                                <div class="featured-content">
                                    <div class="featured-cover">
                                        @if ($featuredPublication->cover_image_path)
                                            <img src="{{ asset($featuredPublication->cover_image_path) }}"
                                                alt="{{ $featuredPublication->localized('title') }}">
                                        @else
                                            <img src="{{ asset('assets/frontend/sko/assets/images/meeting.jpg') }}"
                                                alt="{{ $featuredPublication->localized('title') }}">
                                        @endif
                                    </div>
                                    <div class="featured-info">
                                        <h2>
                                            <a href="{{ route('frontend.publications.show', $featuredPublication) }}"
                                                class="text-decoration-none" style="color:inherit;">
                                                {{ $featuredPublication->localized('title') }}
                                            </a>
                                        </h2>
                                        @if ($featuredPublication->localized('subtitle'))
                                            <p class="subtitle">{{ $featuredPublication->localized('subtitle') }}</p>
                                        @endif

                                        @if ($featuredPublication->safeDescription() !== '')
                                            <div class="desc-box">
                                                <h4>{{ ui('বর্ণনা') }}</h4>
                                                <div>{!! $featuredPublication->safeDescription() !!}</div>
                                            </div>
                                        @endif

                                        <div class="meta-row">
                                            <span>
                                                <i class="fa-regular fa-calendar"></i>
                                                {{ system_date($featuredPublication->published_date) }}
                                                @if ($featuredPublication->localized('issue_info'))
                                                    <br>({{ $featuredPublication->localized('issue_info') }})
                                                @endif
                                            </span>
                                            <span>
                                                <i class="fa-regular fa-file-pdf text-danger"></i> PDF
                                                @if ($featuredPublication->localizedFileSize() !== '')
                                                    <br>{{ $featuredPublication->localizedFileSize() }}
                                                @endif
                                            </span>
                                        </div>

                                        @if ($featuredPublication->file_path)
                                            <a href="{{ route('frontend.publications.download', $featuredPublication) }}"
                                                class="btn-download-primary mt-3">
                                                <i class="fa-solid fa-download"></i> {{ ui('ডাউনলোড করুন') }}
                                            </a>
                                        @else
                                            <a href="{{ route('frontend.publications.show', $featuredPublication) }}"
                                                class="btn-download-primary mt-3">
                                                <i class="fa-regular fa-eye"></i> {{ ui('View') }}
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @elseif($isFiltered)
                            <div class="pub-featured-card mb-4" data-no-translate>
                                <div class="featured-info text-center py-4">
                                    <p class="mb-2 text-muted">{{ ui('No records found') }}</p>
                                    <a href="{{ route('frontend.publications') }}" class="btn-download-primary">
                                        <i class="fa-solid fa-rotate-right"></i> {{ ui('Reset') }}
                                    </a>
                                </div>
                            </div>
                        @endif

                        @if ($archivedPublications)
                            <div class="pub-slider-section mb-4" id="publication-results" data-no-translate>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h3 class="section-title mb-0"><i class="fa-solid fa-book-open text-primary"></i>
                                        {{ ui('ডিজিটাল আর্কাইভ') }}</h3>
                                    <a href="{{ route('frontend.publications') }}"
                                        class="view-all-link">{{ ui('Reset') }}</a>
                                </div>
                                <div class="row g-3">
                                    @forelse($archivedPublications as $item)
                                        <div class="col-6 col-sm-4">
                                            <div class="pub-slide w-100 h-100">
                                                <div class="slide-img">
                                                    <a href="{{ route('frontend.publications.show', $item) }}">
                                                        <img src="{{ asset($item->cover_image_path ?: 'assets/frontend/sko/assets/images/meeting.jpg') }}"
                                                            alt="{{ $item->localized('title') }}">
                                                    </a>
                                                </div>
                                                <div class="slide-info">
                                                    <h4><a href="{{ route('frontend.publications.show', $item) }}"
                                                            class="text-decoration-none text-dark">{{ $item->localized('title') }}</a>
                                                    </h4>
                                                    <p>{{ $item->localized('issue_info') ?: system_date($item->published_date) }}
                                                    </p>
                                                    @if ($item->file_path)
                                                        <a href="{{ route('frontend.publications.download', $item) }}"
                                                            class="dl-icon" title="{{ ui('Download') }}"><i
                                                                class="fa-solid fa-download"></i></a>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="col-12">
                                            <p class="text-muted text-center py-3">{{ ui('No records found') }}</p>
                                        </div>
                                    @endforelse
                                </div>
                                @if ($archivedPublications->total() > 0)
                                    <div class="mt-3">
                                        {{ pagination_links($archivedPublications, 'publication-results') }}
                                    </div>
                                @endif
                            </div>
                        @endif

                        <div class="pub-types-section mb-4" data-no-translate>
                            <h3 class="section-title mb-3"><i class="fa-solid fa-layer-group text-primary"></i>
                                {{ ui('প্রকাশনার ধরন') }}</h3>
                            <div class="types-grid">
                                @foreach ($typeBoxes as $typeBox)
                                    <a href="{{ route('frontend.publications', ['category' => $typeBox->id]) }}"
                                        class="type-box">
                                        <div class="type-icon {{ $typeBox->color_class ?: 'bg-blue' }}"><i
                                                class="{{ $typeBox->icon ?: 'fa-regular fa-newspaper' }}"></i></div>
                                        <span>{{ $typeBox->localized('name') }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <div class="pub-slider-section" data-no-translate>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h3 class="section-title mb-0"><i class="fa-regular fa-newspaper text-primary"></i>
                                    {{ ui('সাম্প্রতিক প্রকাশনা') }}</h3>
                                <a href="{{ route('frontend.publications', ['all' => 1]) }}"
                                    class="view-all-link">{{ ui('সব প্রকাশনা দেখুন') }} <i
                                        class="fa-solid fa-arrow-right"></i></a>
                            </div>
                            <div class="slider-wrapper">
                                <button type="button" class="slider-nav prev" aria-label="{{ ui('Previous') }}"><i
                                        class="fa-solid fa-chevron-left"></i></button>
                                <div class="slider-track">
                                    @forelse($recentPublications as $recent)
                                        <div class="pub-slide">
                                            <div class="slide-img">
                                                <a href="{{ route('frontend.publications.show', $recent) }}">
                                                    <img src="{{ asset($recent->cover_image_path ?: 'assets/frontend/sko/assets/images/meeting.jpg') }}"
                                                        alt="{{ $recent->localized('title') }}">
                                                </a>
                                            </div>
                                            <div class="slide-info">
                                                <h4><a href="{{ route('frontend.publications.show', $recent) }}"
                                                        class="text-decoration-none text-dark">{{ $recent->localized('title') }}</a>
                                                </h4>
                                                <p>{{ $recent->localized('issue_info') ?: system_date($recent->published_date) }}
                                                </p>
                                                @if ($recent->file_path)
                                                    <a href="{{ route('frontend.publications.download', $recent) }}"
                                                        class="dl-icon" title="{{ ui('Download') }}"><i
                                                            class="fa-solid fa-download"></i></a>
                                                @endif
                                            </div>
                                        </div>
                                    @empty
                                        <p class="text-muted">{{ ui('No records found') }}</p>
                                    @endforelse
                                </div>
                                <button type="button" class="slider-nav next" aria-label="{{ ui('Next') }}"><i
                                        class="fa-solid fa-chevron-right"></i></button>
                            </div>
                        </div>

                    </div>

                    <div class="col-lg-12 col-xl-3">

                        <div class="pub-sidebar-card mb-4" data-no-translate>
                            <div class="sidebar-header bg-primary text-white">
                                <i class="fa-solid fa-magnifying-glass"></i> {{ ui('প্রকাশনা অনুসন্ধান') }}
                            </div>
                            <form method="GET" action="{{ route('frontend.publications') }}" class="p-3">
                                @if ($categoryId !== null)
                                    <input type="hidden" name="category" value="{{ $categoryId }}">
                                @endif
                                <input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
                                <div class="input-group">
                                    <input type="search" name="search" value="{{ $search }}" maxlength="100"
                                        class="form-control" placeholder="{{ ui('শিরোনাম, সংখ্যা বা বিষয় লিখুন...') }}">
                                    <button class="btn btn-primary" type="submit"><i
                                            class="fa-solid fa-magnifying-glass"></i> {{ ui('খুঁজুন') }}</button>
                                </div>
                            </form>
                        </div>

                        <div class="pub-sidebar-card mb-4" data-no-translate>
                            <div class="sidebar-header bg-primary text-white">
                                <i class="fa-solid fa-chart-simple"></i> {{ ui('সর্বাধিক ডাউনলোড') }}
                            </div>
                            <ul class="top-download-list">
                                @forelse($topDownloads as $topItem)
                                    <li>
                                        <img src="{{ asset($topItem->cover_image_path ?: 'assets/frontend/sko/assets/images/meeting.jpg') }}"
                                            alt="{{ $topItem->localized('title') }}">
                                        <div class="info">
                                            <h5><a href="{{ route('frontend.publications.show', $topItem) }}"
                                                    class="text-decoration-none text-dark">{{ $topItem->localized('title') }}</a>
                                            </h5>
                                            <span><i class="fa-regular fa-file-pdf text-danger"></i> PDF @if ($topItem->localizedFileSize() !== '')
                                                    | {{ $topItem->localizedFileSize() }}
                                                @endif
                                            </span>
                                        </div>
                                        @if ($topItem->file_path)
                                            <a href="{{ route('frontend.publications.download', $topItem) }}"
                                                class="dl-btn" title="{{ ui('Download') }}"><i
                                                    class="fa-solid fa-download"></i></a>
                                        @endif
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

                        <div class="newsletter-update-card" data-no-translate>
                            <div class="nl-icon"><i class="fa-regular fa-envelope"></i></div>
                            <h3>{{ ui('নতুন প্রকাশনার আপডেট পান') }}</h3>
                            <p>{{ ui('SKO-এর নতুন পত্রিকা ও প্রকাশনার তথ্য ইমেইলে পেতে সাবস্ক্রাইব করুন।') }}</p>
                            <form method="POST" action="{{ route('frontend.publications.subscribe') }}"
                                class="nl-input-group">
                                @csrf
                                <input type="email" name="email" value="{{ old('email') }}" required
                                    maxlength="255" placeholder="{{ ui('আপনার ইমেইল লিখুন...') }}">
                                <button type="submit" aria-label="{{ ui('Subscribe') }}"><i
                                        class="fa-solid fa-paper-plane"></i></button>
                            </form>
                            @error('email')
                                <small class="d-block mt-2 text-warning">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('scripts')
    <script src="{{ asset('assets/admin/pagination.js') }}" defer></script>
    <script src="{{ asset('assets/frontend/sko/js/publications.js') }}" defer></script>
@endpush

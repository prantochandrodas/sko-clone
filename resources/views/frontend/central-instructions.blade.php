@extends('layouts.sko')

@section('title', ui('কেন্দ্রীয় নির্দেশনা') . ' - SKO | ' . ui('শিক্ষক কর্মচারী ঐক্য জোট'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/central-instructions.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/pagination.css') }}">
@endpush

@section('content')
    <main class="ci-page">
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
                        <li class="breadcrumb-item"><a href="#">{{ ui('প্রশাসন') }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ ui('কেন্দ্রীয় নির্দেশনা') }}</li>
                    </ol>
                </nav>
                <h1 class="hero-title">
                    @if ($hero)
                        {{ $hero->localized('title') }}
                    @else
                        {{ ui('কেন্দ্রীয় নির্দেশনা') }} <span>({{ ui('Official Instructions') }})</span>
                    @endif
                </h1>
                <p class="hero-subtitle">
                    {{ $hero ? ($hero->localized('subtitle') ?: ui('SKO কর্তৃক জারিকৃত সকল নীতিমালা, নির্দেশনা, পরিপত্র ও কার্যক্রমের দিশা-নির্দেশ')) : ui('SKO কর্তৃক জারিকৃত সকল নীতিমালা, নির্দেশনা, পরিপত্র ও কার্যক্রমের দিশা-নির্দেশ') }}
                </p>
            </div>
        </section>

        <section class="ci-main">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-3 col-xl-3">
                        <div class="ci-sidebar-card" data-no-translate>
                            <div class="sidebar-header bg-primary text-white">
                                <i class="fa-solid fa-list-check"></i> {{ ui('নির্দেশনা ক্যাটাগরি') }}
                            </div>
                            <ul class="category-list">
                                <li>
                                    <a href="{{ route('frontend.central-instructions', \Illuminate\Support\Arr::except(request()->query(), ['category', 'page'])) }}"
                                        class="{{ $categoryId === null ? 'active' : '' }}">
                                        <i class="fa-solid fa-bullhorn"></i> {{ ui('সকল নির্দেশনা') }}
                                        <span class="badge">{{ system_number($totalInstructionsCount) }}</span>
                                    </a>
                                </li>
                                @foreach ($categories as $category)
                                    <li>
                                        <a href="{{ route('frontend.central-instructions', array_merge(\Illuminate\Support\Arr::except(request()->query(), ['page']), ['category' => $category->id])) }}"
                                            class="{{ $categoryId === $category->id ? 'active' : '' }} {{ $category->instructions_count === 0 ? 'is-empty' : '' }}">
                                            <i class="{{ $category->icon ?: 'fa-regular fa-file-lines' }}"></i>
                                            {{ $category->localized('name') }}
                                            <span class="badge">{{ system_number($category->instructions_count) }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <div class="col-lg-9 col-xl-6">
                        <form method="GET" action="{{ route('frontend.central-instructions') }}"
                            class="ci-search-area mb-4" data-no-translate>
                            <input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
                            @if ($target !== '')
                                <input type="hidden" name="target" value="{{ $target }}">
                            @endif
                            <h3 class="section-title mb-3">
                                <i class="fa-solid fa-magnifying-glass text-primary"></i> {{ ui('নির্দেশনা খুঁজুন') }}
                            </h3>
                            <div class="search-box-wrapper mb-3">
                                <div class="input-group">
                                    <div class="ci-input-wrap">
                                        <input type="search" name="search" value="{{ $search }}" maxlength="100"
                                            class="form-control"
                                            placeholder="{{ ui('নির্দেশনার শিরোনাম, নম্বর বা কী-ওয়ার্ড লিখুন...') }}"
                                            aria-label="{{ ui('Search') }}">
                                    </div>
                                    <button class="btn btn-search" type="submit">
                                        <i class="fa-solid fa-magnifying-glass"></i>
                                        <span>{{ ui('খুঁজুন') }}</span>
                                    </button>
                                </div>
                            </div>
                            <div class="filter-row">
                                <div class="filter-group">
                                    <label for="ci-filter-category">{{ ui('নির্দেশনার ধরন') }}</label>
                                    <select id="ci-filter-category" name="category" class="form-select"
                                        onchange="this.form.submit()">
                                        <option value="">{{ ui('সব ধরন') }}</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}" @selected($categoryId === $category->id)>
                                                {{ $category->localized('name') }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="filter-group">
                                    <label for="ci-filter-organization">{{ ui('সংগঠন') }}</label>
                                    <select id="ci-filter-organization" name="organization" class="form-select"
                                        onchange="this.form.submit()">
                                        <option value="">{{ ui('সব সংগঠন') }}</option>
                                        @foreach ($organizations as $organization)
                                            <option value="{{ $organization->slug }}" @selected($activeOrganization?->id === $organization->id)>
                                                {{ $organization->displayName() }}@if ($organization->acronym) ({{ $organization->acronym }}) @endif
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="filter-group">
                                    <label for="ci-filter-year">{{ ui('প্রকাশের বছর') }}</label>
                                    <select id="ci-filter-year" name="year" class="form-select"
                                        onchange="this.form.submit()">
                                        <option value="">{{ ui('সব বছর') }}</option>
                                        @foreach ($years as $archiveYear)
                                            <option value="{{ $archiveYear }}" @selected($year === $archiveYear)>
                                                {{ system_number($archiveYear) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="filter-group">
                                    <label for="ci-filter-status">{{ ui('অবস্থা') }}</label>
                                    <select id="ci-filter-status" name="status" class="form-select"
                                        onchange="this.form.submit()">
                                        <option value="">{{ ui('সব') }}</option>
                                        @foreach ($statuses as $value => $label)
                                            <option value="{{ $value }}" @selected($status === $value)>
                                                {{ ui($label) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="filter-action">
                                    <a href="{{ route('frontend.central-instructions') }}" class="btn btn-reset text-decoration-none">
                                        <i class="fa-solid fa-rotate-left"></i> {{ ui('রিসেট') }}
                                    </a>
                                </div>
                            </div>
                        </form>

                        <div class="ci-table-card" id="instructions-results" data-no-translate>
                            <div class="table-header">
                                <h3>
                                    <i class="fa-solid fa-list-ul text-primary"></i>
                                    {{ $activeCategory ? $activeCategory->localized('name') : ui('সর্বশেষ কেন্দ্রীয় নির্দেশনা') }}
                                </h3>
                                <span class="ci-result-chip">
                                    {{ system_number($instructions->total()) }} {{ ui('টি নির্দেশনা') }}
                                </span>
                            </div>

                            <div class="table-responsive">
                                <table class="table ci-table">
                                    <thead>
                                        <tr>
                                            <th>{{ ui('ক্রমিক') }}</th>
                                            <th>{{ ui('নির্দেশনার শিরোনাম') }}</th>
                                            <th>{{ ui('নং ও তারিখ') }}</th>
                                            <th>{{ ui('ধরন') }}</th>
                                            <th>{{ ui('ডাউনলোড') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($instructions as $instruction)
                                            <tr class="ci-row" style="--i: {{ $loop->index }}">
                                                <td>
                                                    <span class="ci-sn">
                                                        {{ system_number(($instructions->firstItem() ?? 1) + $loop->index) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="title-wrap">
                                                        <a href="{{ route('frontend.central-instructions.show', $instruction) }}"
                                                            class="title-text">
                                                            {{ $instruction->localized('title') }}
                                                        </a>
                                                        @if ($instruction->is_new)
                                                            <span class="badge-new">{{ ui('নতুন') }}</span>
                                                        @endif
                                                        @if ($instruction->instruction_status === 'cancelled')
                                                            <span class="ci-tag-cancel">{{ ui('বাতিল') }}</span>
                                                        @endif
                                                    </div>
                                                    @if ($instruction->organization)
                                                        <small class="text-primary d-block mt-1">
                                                            <i class="fa-solid fa-building-columns me-1"></i>{{ $instruction->organization->displayName() }}
                                                        </small>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="ci-ref-no">{{ $instruction->reference_no }}</span>
                                                    <small>{{ system_date($instruction->issued_date) }}</small>
                                                </td>
                                                <td>
                                                    <span class="type-badge {{ $instruction->category?->badge_class ?? 'bg-blue' }}">
                                                        {{ $instruction->category?->badgeLabel() ?? '-' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="action-btns">
                                                        @if ($instruction->file_path)
                                                            <a href="{{ asset($instruction->file_path) }}" target="_blank"
                                                                rel="noopener" class="btn-pdf"
                                                                title="{{ ui('View file') }}">
                                                                <span class="ci-lbl">{{ ui('View file') }}</span>
                                                                @if (! str_ends_with(strtolower($instruction->file_path), '.pdf'))
                                                                    DOC
                                                                @else
                                                                    PDF
                                                                @endif
                                                            </a>
                                                            <a href="{{ asset($instruction->file_path) }}" download
                                                                class="btn-dl" title="{{ ui('ডাউনলোড') }}">
                                                                <i class="fa-solid fa-download"></i>
                                                                <span class="ci-lbl">{{ ui('ডাউনলোড') }}</span>
                                                            </a>
                                                        @else
                                                            <a href="{{ route('frontend.central-instructions.show', $instruction) }}"
                                                                class="btn-dl" title="{{ ui('View') }}">
                                                                <i class="fa-solid fa-eye"></i>
                                                                <span class="ci-lbl">{{ ui('View') }}</span>
                                                            </a>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr class="ci-empty-row">
                                                <td colspan="5">
                                                    <div class="ci-empty">
                                                        <i class="fa-regular fa-folder-open"></i>
                                                        <strong>{{ ui('কোনো নির্দেশনা পাওয়া যায়নি') }}</strong>
                                                        <span>{{ ui('অনুসন্ধান বা ফিল্টার পরিবর্তন করে আবার চেষ্টা করুন') }}</span>
                                                        <a href="{{ route('frontend.central-instructions') }}"
                                                            class="btn btn-primary btn-sm mt-2">
                                                            <i class="fa-solid fa-rotate-left"></i> {{ ui('রিসেট') }}
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            @if ($instructions->total() > 0)
                                <div class="table-pagination" data-no-translate>
                                    {{ pagination_links($instructions, 'instructions-results') }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-lg-12 col-xl-3">
                        <div class="ci-sidebar-card mb-4" data-no-translate>
                            <div class="sidebar-header bg-primary text-white">
                                <i class="fa-solid fa-bullhorn"></i> {{ ui('গুরুত্বপূর্ণ নির্দেশনা') }}
                            </div>
                            <ul class="important-list">
                                @forelse ($importantInstructions as $important)
                                    <li>
                                        <i class="fa-regular fa-file-pdf text-danger"></i>
                                        <a href="{{ route('frontend.central-instructions.show', $important) }}">
                                            {{ $important->localized('title') }}
                                        </a>
                                        <i class="fa-solid fa-chevron-right arrow"></i>
                                    </li>
                                @empty
                                    <li>
                                        <i class="fa-regular fa-file-lines text-muted"></i>
                                        <span class="text-muted">{{ ui('No important instructions right now') }}</span>
                                    </li>
                                @endforelse
                            </ul>
                        </div>

                        <div class="ci-package-card" data-no-translate>
                            <div class="package-header">
                                <h3>
                                    <i class="fa-solid fa-download"></i>
                                    {{ $package ? $package->localized('title') : ui('নির্দেশিকা প্যাকেজ') }}
                                </h3>
                            </div>
                            <div class="package-body">
                                <p>
                                    {{ $package ? ($package->localized('subtitle') ?: ui('কেন্দ্রীয় নির্দেশনা সমূহের সমন্বিত সংকলন (হালনাগাদ সংস্করণ)')) : ui('কেন্দ্রীয় নির্দেশনা সমূহের সমন্বিত সংকলন (হালনাগাদ সংস্করণ)') }}
                                </p>
                                <div class="file-info">
                                    <span class="badge bg-light text-dark border">{{ $packageFileMeta }}</span>
                                    <i class="fa-solid fa-book text-primary fs-4"></i>
                                </div>
                                @if ($package?->link)
                                    <a href="{{ asset(ltrim($package->link, '/')) }}"
                                        @if (str_starts_with($package->link, '/uploads/')) download @else target="_blank" rel="noopener" @endif
                                        class="btn-download-package mt-3">
                                        <i class="fa-solid fa-download"></i> {{ ui('ডাউনলোড করুন') }}
                                    </a>
                                @else
                                    <a href="{{ route('frontend.central-instructions') }}" class="btn-download-package mt-3">
                                        <i class="fa-solid fa-list-check"></i> {{ ui('সকল নির্দেশনা') }}
                                    </a>
                                @endif
                            </div>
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

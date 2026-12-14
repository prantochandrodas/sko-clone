@extends('layouts.sko')
@section('title', $instruction->localized('title') . ' - SKO')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/central-instructions.css') }}">
@endpush

@section('content')
    <main class="ci-page" data-no-translate>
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
                            <a href="{{ route('frontend.central-instructions') }}">{{ ui('কেন্দ্রীয় নির্দেশনা') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $instruction->reference_no }}</li>
                    </ol>
                </nav>
                <h1 class="hero-title">{{ $instruction->localized('title') }}</h1>
                <p class="hero-subtitle">
                    {{ ui('Reference number') }}: {{ $instruction->reference_no }} · {{ system_date($instruction->issued_date) }}
                </p>
            </div>
        </section>

        <section class="ci-main">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="ci-table-card p-4">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <a class="btn btn-outline-secondary btn-sm" href="{{ route('frontend.central-instructions') }}">
                                    <i class="fa-solid fa-arrow-left"></i> {{ ui('Back to list') }}
                                </a>
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    @if ($instruction->category)
                                        <span class="type-badge {{ $instruction->category->badge_class }}">
                                            {{ $instruction->category->localized('name') }}
                                        </span>
                                    @endif
                                    @if ($instruction->is_new)
                                        <span class="badge-new">{{ ui('নতুন') }}</span>
                                    @endif
                                    @if ($instruction->instruction_status === 'cancelled')
                                        <span class="ci-tag-cancel">{{ ui('বাতিল') }}</span>
                                    @endif
                                </div>
                            </div>

                            <div class="text-muted small mb-4 d-flex flex-wrap gap-3">
                                <span><i class="fa-regular fa-calendar me-1"></i> {{ system_date($instruction->issued_date) }}</span>
                                <span><i class="fa-solid fa-hashtag me-1"></i> {{ $instruction->reference_no }}</span>
                                <span><i class="fa-solid fa-sitemap me-1"></i> {{ $instruction->targetLabel() }}</span>
                            </div>

                            @if ($instruction->safeDescription() !== '')
                                <div class="ci-description mb-4">{!! $instruction->safeDescription() !!}</div>
                            @else
                                <p class="text-muted mb-4">
                                    {{ ui('SKO কর্তৃক জারিকৃত অফিসিয়াল কেন্দ্রীয় নির্দেশনা।') }}
                                </p>
                            @endif

                            @if ($instruction->file_path)
                                <div class="d-flex flex-wrap gap-2 pt-3 border-top">
                                    <a class="btn btn-outline-danger btn-sm" href="{{ asset($instruction->file_path) }}"
                                        target="_blank" rel="noopener">
                                        <i class="fa-solid fa-file-pdf me-1"></i> {{ ui('View file') }}
                                    </a>
                                    <a class="btn btn-primary btn-sm" href="{{ asset($instruction->file_path) }}" download>
                                        <i class="fa-solid fa-download me-1"></i> {{ ui('ডাউনলোড') }}
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="ci-sidebar-card">
                            <div class="sidebar-header bg-primary text-white">
                                <i class="fa-solid fa-list-ul"></i> {{ ui('সংশ্লিষ্ট নির্দেশনা') }}
                            </div>
                            <ul class="important-list">
                                @forelse ($relatedInstructions as $related)
                                    <li>
                                        <i class="fa-regular fa-file-lines text-primary"></i>
                                        <a href="{{ route('frontend.central-instructions.show', $related) }}">
                                            {{ $related->localized('title') }}
                                        </a>
                                        <i class="fa-solid fa-chevron-right arrow"></i>
                                    </li>
                                @empty
                                    <li>
                                        <i class="fa-regular fa-folder-open text-muted"></i>
                                        <span class="text-muted">{{ ui('No records found') }}</span>
                                    </li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@extends('layouts.sko')
@section('title', $notice->localized('title').' - SKO')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/notices.css') }}">
@endpush

@section('content')
<main class="nt-page" data-no-translate>
    <section class="about-hero">
        <img class="about-hero-bg" src="{{ asset('assets/frontend/sko/assets/images/hero-banner.jpg') }}" alt="" width="1920" height="500" fetchpriority="high" decoding="async" onerror="this.style.display='none'">
        <div class="container px-lg-4">
            <nav aria-label="{{ ui('Breadcrumb') }}">
                <ol class="breadcrumb about-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> {{ ui('হোম') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('frontend.notices') }}">{{ ui('নোটিশ বোর্ড') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $notice->circular_no }}</li>
                </ol>
            </nav>
            <h1 class="hero-title">{{ $notice->localized('title') }}</h1>
            <p class="hero-subtitle">
                {{ ui('Circular number') }}: {{ $notice->circular_no }} · {{ system_date($notice->published_date) }}
            </p>
        </div>
    </section>

    <section class="nt-main">
        <div class="container">
            <div class="nt-card p-4 mx-auto" style="max-width:960px">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <a class="btn btn-outline-secondary btn-sm" href="{{ route('frontend.notices') }}">
                        <i class="fa-solid fa-arrow-left"></i> {{ ui('Back to list') }}
                    </a>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        @if($notice->category)
                            <span class="badge badge-type {{ $notice->category->badge_class }}">{{ $notice->category->localized('name') }}</span>
                        @endif
                        @if($notice->is_important)
                            <span class="badge badge-new">{{ ui('Important') }}</span>
                        @endif
                    </div>
                </div>

                <div class="text-muted small mb-3 d-flex flex-wrap gap-3">
                    <span><i class="fa-regular fa-calendar me-1"></i> {{ system_date($notice->published_date) }}</span>
                    <span><i class="fa-solid fa-hashtag me-1"></i> {{ $notice->circular_no }}</span>
                    @if($notice->organization)
                        <span><i class="fa-solid fa-building me-1"></i> {{ app()->getLocale() === 'en' ? ($notice->organization->name_en ?: $notice->organization->name_bn) : $notice->organization->name_bn }}</span>
                    @endif
                </div>

                @if($notice->safeDescription() !== '')
                    <div class="notice-description mb-4">{!! $notice->safeDescription() !!}</div>
                @endif

                @if($notice->file_path)
                    <div class="d-flex flex-wrap gap-2 pt-3 border-top">
                        <a class="btn btn-outline-danger btn-sm" href="{{ asset($notice->file_path) }}" target="_blank" rel="noopener">
                            <i class="fa-solid fa-file-pdf me-1"></i> {{ ui('View file') }}
                        </a>
                        <a class="btn btn-primary btn-sm" href="{{ asset($notice->file_path) }}" download>
                            <i class="fa-solid fa-download me-1"></i> {{ ui('ডাউনলোড') }}
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>
</main>
@endsection

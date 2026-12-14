@extends('layouts.sko')
@section('title', $publication->localized('title').' - SKO')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/publications.css') }}">
@endpush

@section('content')
<main class="pub-page" data-no-translate>
    <section class="about-hero">
        <img class="about-hero-bg" src="{{ asset('assets/frontend/sko/assets/images/hero-banner.jpg') }}" alt="" width="1920" height="500" fetchpriority="high" decoding="async" onerror="this.style.display='none'">
        <div class="container px-lg-4">
            <nav aria-label="{{ ui('Breadcrumb') }}">
                <ol class="breadcrumb about-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> {{ ui('হোম') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('frontend.publications') }}">{{ ui('পত্রিকা ও প্রকাশনা') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $publication->localized('title') }}</li>
                </ol>
            </nav>
            <h1 class="hero-title">{{ $publication->localized('title') }}</h1>
            @if($publication->localized('subtitle'))
                <p class="hero-subtitle">{{ $publication->localized('subtitle') }}</p>
            @endif
        </div>
    </section>

    <section class="pub-main">
        <div class="container">
            <div class="pub-featured-card mx-auto" style="max-width:960px">
                <div class="featured-content">
                    <div class="featured-cover">
                        <img src="{{ asset($publication->cover_image_path ?: 'assets/frontend/sko/assets/images/meeting.jpg') }}" alt="{{ $publication->localized('title') }}">
                    </div>
                    <div class="featured-info">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <a class="btn btn-outline-secondary btn-sm" href="{{ route('frontend.publications') }}">
                                <i class="fa-solid fa-arrow-left"></i> {{ ui('Back to list') }}
                            </a>
                            @if($publication->category)
                                <span class="badge bg-primary">{{ $publication->category->localized('name') }}</span>
                            @endif
                        </div>

                        <h2>{{ $publication->localized('title') }}</h2>
                        @if($publication->localized('subtitle'))
                            <p class="subtitle">{{ $publication->localized('subtitle') }}</p>
                        @endif

                        @if($publication->safeDescription() !== '')
                            <div class="desc-box">
                                <h4>{{ ui('বর্ণনা') }}</h4>
                                <div>{!! $publication->safeDescription() !!}</div>
                            </div>
                        @endif

                        <div class="meta-row">
                            <span>
                                <i class="fa-regular fa-calendar"></i>
                                {{ system_date($publication->published_date) }}
                                @if($publication->localized('issue_info'))
                                    ({{ $publication->localized('issue_info') }})
                                @endif
                            </span>
                            @if($publication->file_path)
                                <span>
                                    <i class="fa-regular fa-file-pdf text-danger"></i> PDF
                                    @if($publication->localizedFileSize() !== '')
                                        · {{ $publication->localizedFileSize() }}
                                    @endif
                                </span>
                            @endif
                            <span>
                                <i class="fa-solid fa-download"></i> {{ system_number($publication->download_count) }} {{ ui('Downloads') }}
                            </span>
                        </div>

                        @if($publication->file_path)
                            <div class="d-flex flex-wrap gap-2 mt-3">
                                <a href="{{ asset($publication->file_path) }}" target="_blank" rel="noopener" class="btn-download-primary">
                                    <i class="fa-solid fa-file-pdf"></i> {{ ui('View file') }}
                                </a>
                                <a href="{{ route('frontend.publications.download', $publication) }}" class="btn-download-primary">
                                    <i class="fa-solid fa-download"></i> {{ ui('ডাউনলোড করুন') }}
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection

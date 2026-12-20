@extends('layouts.sko')
@php($hero = $sections->get('hero', collect())->first())
@php($intro = $sections->get('intro', collect())->first())
@section('title', $hero?->localized('title') ?: ui('About SKO'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/about.css') }}">
@endpush
@section('content')
    <main class="about-page">
        <section class="about-hero">
            @if ($hero?->image_path)
                <img class="about-hero-bg" src="{{ asset($hero->image_path) }}" alt="" width="1920" height="500"
                    fetchpriority="high" decoding="async">
            @endif
            <div class="container px-lg-4">
                <nav aria-label="{{ ui('Breadcrumb') }}">
                    <ol class="breadcrumb about-breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ ui('Home') }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ ui('About SKO') }}</li>
                    </ol>
                </nav>
                <div data-no-translate>
                    <h1>{{ $hero?->localized('title') ?: ui('About SKO') }}</h1>
                    <p>{{ $hero?->localized('subtitle') }}</p>
                </div>
            </div>
        </section>
        <section class="about-section">
            <div class="container px-lg-4">
                <div class="row g-3 g-lg-4">
                    <div class="col-lg-9">
                        <div class="about-main-col">
                            @if ($intro)
                                <h2 class="about-title"><i class="fa-solid fa-book-open"></i> {{ ui('About SKO') }}</h2>
                                <article class="content-panel about-card about-intro" data-no-translate>
                                    @if ($intro->image_path)
                                        <figure><img src="{{ asset($intro->image_path) }}"
                                                alt="{{ $intro->localized('title') }}" loading="lazy" decoding="async">
                                        </figure>
                                    @endif
                                    <div>
                                        <h3>{{ $intro->localized('title') }}</h3>
                                        <p style="white-space:pre-line">{{ $intro->localizedSetting('body') }}</p>
                                    </div>
                                </article>
                            @endif
                            <div class="about-duo" data-no-translate>
                                @foreach (['goal' => 'blue', 'purpose' => 'green'] as $group => $tone)
                                    @foreach ($sections->get($group, collect()) as $item)
                                        <article class="content-panel about-card about-tone tone-{{ $tone }}">
                                            <div class="ab-head"><i class="{{ $item->iconClass('fa-bullseye') }}"></i>
                                                <h3>{{ $item->localized('title') }}</h3>
                                            </div>
                                            <p class="ab-text" style="white-space:pre-line">
                                                {{ $item->localizedSetting('body') }}</p>
                                        </article>
                                    @endforeach
                                @endforeach
                            </div>
                            <div class="about-split">
                                @if ($sections->get('objective', collect())->isNotEmpty())
                                    <article class="content-panel about-card tone-blue">
                                        <div class="ab-head"><i class="fa-solid fa-flag"></i>
                                            <h3>{{ ui('Main objectives') }}</h3>
                                        </div>
                                        <ul class="ab-check" data-no-translate>
                                            @foreach ($sections->get('objective') as $item)
                                                <li><i
                                                        class="{{ $item->iconClass('fa-circle-check') }}"></i><span>{{ $item->localized('title') }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </article>
                                @endif
                                <div class="about-stack" data-no-translate>
                                    @foreach (['vision' => 'sky', 'mission' => 'pink'] as $group => $tone)
                                        @foreach ($sections->get($group, collect()) as $item)
                                            <article class="content-panel about-card about-tone tone-{{ $tone }}">
                                                <div class="ab-head"><i class="{{ $item->iconClass('fa-eye') }}"></i>
                                                    <h3>{{ $item->localized('title') }}</h3>
                                                </div>
                                                <p class="ab-text" style="white-space:pre-line">
                                                    {{ $item->localizedSetting('body') }}</p>
                                            </article>
                                        @endforeach
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <aside class="col-lg-3">
                        <div class="about-side" data-no-translate>
                            @if ($sections->get('sidebar', collect())->isNotEmpty())
                                <nav class="content-panel about-card is-flush" aria-label="{{ ui('Quick links') }}">
                                    @foreach ($sections->get('sidebar') as $item)
                                        <a class="about-link" href="{{ $item->link }}"><i
                                                class="{{ $item->iconClass('fa-link') }} ab-lead"></i><span>{{ $item->localized('title') }}</span><i
                                                class="fa-solid fa-chevron-right ab-go"></i></a>
                                    @endforeach
                                </nav>
                            @endif
                            @if ($sections->get('document', collect())->isNotEmpty())
                                <div class="content-panel about-card is-flush">
                                    @foreach ($sections->get('document') as $item)
                                        <a class="about-link is-doc" href="{{ $item->link }}" download><i
                                                class="{{ $item->iconClass('fa-file-pdf') }} ab-lead"></i><span
                                                class="ab-txt">{{ $item->localized('title') }}<small>{{ $item->localized('subtitle') }}</small></span><i
                                                class="fa-solid fa-download ab-go"></i></a>
                                    @endforeach
                                </div>
                            @endif
                            @foreach ($sections->get('photo', collect()) as $item)
                                @if ($item->image_path)
                                    <figure class="about-book"><img width="800" height="450"
                                            src="{{ asset($item->image_path) }}" alt="{{ $item->localized('title') }}"
                                            loading="lazy" decoding="async">
                                        <figcaption><i class="fa-solid fa-users"></i> {{ $item->localized('title') }}
                                        </figcaption>
                                    </figure>
                                @endif
                            @endforeach
                        </div>
                    </aside>
                </div>
            </div>
        </section>
        @if ($statistics->isNotEmpty())
            <section class="about-section">
                <div class="container px-lg-4">
                    <div class="about-stats" data-no-translate>
                        @foreach ($statistics as $item)
                            <div class="about-stat"><i
                                    class="{{ $item->iconClass('fa-chart-simple') }}"></i><strong>{{ system_number($item->display_value) }}{{ $item->settings['suffix'] ?? '' }}</strong><span>{{ $item->localized('title') }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
        @if ($sections->get('milestone', collect())->isNotEmpty())
            <section class="about-section" id="journey">
                <div class="container px-lg-4">
                    <h2 class="about-title"><i class="fa-regular fa-clock"></i> {{ ui('Our journey') }}</h2>
                    <ol class="about-journey" data-no-translate>
                        @foreach ($sections->get('milestone') as $item)
                            <li class="about-step"><i class="{{ $item->iconClass('fa-flag') }}"></i>
                                <div>
                                    <strong>{{ $item->localized('title') }}</strong><span>{{ $item->localized('subtitle') }}</span>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </section>
        @endif
    </main>
@endsection

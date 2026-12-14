@extends('layouts.sko')
@php($hero = $sections->get('hero',collect())->first())
@php($timeline = $sections->get('timeline',collect()))
@php($achievements = $sections->get('achievement',collect()))
@php($special = $sections->get('special',collect()))
@php($photos = $sections->get('photo',collect())->filter(fn (\App\Models\WebsiteItem $item): bool => (bool) $item->image_path))
@php($hasRightColumn = $achievements->isNotEmpty() || $special->isNotEmpty() || $photos->isNotEmpty())
@section('title', $hero?->localized('title') ?: ui('History and achievements'))
@push('styles')<link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/history.css') }}">@endpush
@section('content')
<main class="history-page">
<section class="about-hero">
    @if($hero?->image_path)<img class="about-hero-bg" src="{{ asset($hero->image_path) }}" alt="" width="1920" height="500" fetchpriority="high" decoding="async">@endif
    <div class="container px-lg-4"><nav aria-label="{{ ui('Breadcrumb') }}"><ol class="breadcrumb about-breadcrumb"><li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> {{ ui('Home') }}</a></li><li class="breadcrumb-item"><a href="{{ route('frontend.about') }}">{{ ui('About SKO') }}</a></li><li class="breadcrumb-item active" aria-current="page">{{ ui('History and achievements') }}</li></ol></nav>
    <div data-no-translate><h1 class="hero-title">{{ $hero?->localized('title') ?: ui('History and achievements') }}</h1><p class="hero-subtitle">{{ $hero?->localized('subtitle') }}</p></div></div>
</section>
<section class="hs-main"><div class="container"><div class="row g-4">
    @if($timeline->isNotEmpty())
    <div class="{{ $hasRightColumn ? 'col-lg-6' : 'col-lg-12' }}"><div class="hs-card timeline-card"><div class="hs-card-header"><h2><i class="fa-solid fa-book-open text-primary"></i> {{ ui('Our history') }}</h2></div><div class="hs-card-body"><div class="hs-timeline" data-no-translate>
        @foreach($timeline as $item)
        <div class="timeline-item">@if($item->localized('subtitle'))<div class="timeline-badge {{ $loop->index%2 ? 'bg-primary' : 'bg-success' }}">{{ $item->localized('subtitle') }}</div>@endif<div class="timeline-content"><h3>{{ $item->localized('title') }}</h3><p style="white-space:pre-line">{{ $item->localizedSetting('body') }}</p></div><div class="timeline-icon"><i class="{{ $item->iconClass('fa-flag') }}"></i></div></div>
        @endforeach
    </div></div></div></div>
    @endif
    @if($hasRightColumn)
    <div class="{{ $timeline->isNotEmpty() ? 'col-lg-6' : 'col-lg-12' }}">
        @if($achievements->isNotEmpty())<div class="hs-card achievements-card mb-4"><div class="hs-card-header"><h2><i class="fa-solid fa-trophy text-warning"></i> {{ ui('Our achievements') }}</h2></div><div class="hs-card-body"><div class="achievements-grid" data-no-translate>
        @foreach($achievements as $item)<div class="achievement-box"><div class="ach-icon {{ ['text-warning','text-primary','text-success','text-purple'][$loop->index%4] }}"><i class="{{ $item->iconClass('fa-trophy') }}"></i></div><h4>{{ $item->localized('title') }}</h4></div>@endforeach
        </div></div></div>@endif
        @if($special->isNotEmpty())<div class="hs-card special-card mb-4"><div class="special-content"><div class="special-icon"><i class="fa-solid fa-award"></i></div><div class="special-text"><h3>{{ ui('Special achievements') }}</h3></div><ul class="special-list" data-no-translate>@foreach($special as $item)<li><i class="{{ $item->iconClass('fa-circle-check') }} text-success"></i> {{ $item->localized('title') }}</li>@endforeach</ul></div></div>@endif
        @if($photos->isNotEmpty())<div class="hs-card gallery-card" id="history-gallery"><div class="hs-card-header"><h2><i class="fa-regular fa-image text-primary"></i> {{ ui('Important moments in our history') }}</h2></div><div class="hs-card-body"><div class="gallery-grid" data-no-translate>@foreach($photos as $item)<div class="gallery-item"><img src="{{ asset($item->image_path) }}" alt="{{ $item->localized('title') }}" loading="lazy" decoding="async"><div class="gallery-caption">{{ $item->localized('title') }}</div></div>@endforeach</div></div></div>@endif
    </div>
    @endif
</div>
@if($statistics->isNotEmpty())<div class="hs-stats-bar mt-4" data-no-translate>@foreach($statistics as $item)@if(!$loop->first)<div class="stat-divider"></div>@endif<div class="stat-item"><div class="stat-icon"><i class="{{ $item->iconClass('fa-chart-simple') }}"></i></div><div class="stat-text"><strong>{{ system_number($item->display_value) }}{{ $item->settings['suffix'] ?? '' }}</strong><span>{{ $item->localized('title') }}</span></div></div>@endforeach</div>@endif
</div></section></main>
@endsection
@push('scripts')<script src="{{ asset('assets/frontend/sko/js/history.js') }}" defer></script>@endpush

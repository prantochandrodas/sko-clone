@extends('layouts.sko')

@section('title', $hero?->localized('title') ?: ui("Chairman's message"))

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/chairman.css') }}">
@endpush

@section('content')
<main class="chairman-page">
    <div class="cm-progress" aria-hidden="true"><span id="cmProgressBar"></span></div>

    <section class="about-hero">
        @if($hero?->image_path)<img class="about-hero-bg" src="{{ asset($hero->image_path) }}" alt="" width="1920" height="500" fetchpriority="high" decoding="async">@endif
        <div class="container px-lg-4">
            <nav aria-label="{{ ui('Breadcrumb') }}">
                <ol class="breadcrumb about-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> {{ ui('Home') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('frontend.about') }}">{{ ui('About SKO') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ ui("Chairman's message") }}</li>
                </ol>
            </nav>
            <div data-no-translate>
                <h1 class="hero-title">{{ $hero?->localized('title') ?: ui("Chairman's message") }}</h1>
                @if($hero?->localized('subtitle'))<p class="hero-subtitle">{{ $hero->localized('subtitle') }}</p>@endif
            </div>
        </div>
    </section>

    <section class="cm-main">
        <div class="container">
            <div class="row g-4">
                @if($profile || $highlights->isNotEmpty())
                <div class="col-lg-4 col-xl-3">
                    <div class="cm-profile-card" data-no-translate>
                        @if($profile?->image_path)
                        <div class="profile-img-wrapper">
                            <img src="{{ asset($profile->image_path) }}" alt="{{ $profile->localized('title') }}" class="profile-img" width="480" height="528" fetchpriority="high" decoding="async">
                        </div>
                        @endif
                        @if($profile)
                        <div @class(['profile-info', 'pt-4' => ! $profile->image_path])>
                            <h2>{{ $profile->localized('title') }}</h2>
                            @if($profile->localized('subtitle'))<span class="designation">{{ $profile->localized('subtitle') }}</span>@endif
                            @if($profile->localizedSetting('organization'))<span class="org-name">{{ $profile->localizedSetting('organization') }}</span>@endif
                        </div>
                        @endif
                        @if($highlights->isNotEmpty())
                        <ul class="profile-highlights">
                            @foreach($highlights as $highlight)
                            <li>
                                <div class="highlight-icon"><i class="{{ $highlight->iconClass('fa-circle-check') }}"></i></div>
                                <span>{{ $highlight->localized('title') }}</span>
                            </li>
                            @endforeach
                        </ul>
                        @endif
                    </div>
                </div>
                @endif

                <div class="{{ ($profile || $highlights->isNotEmpty()) ? 'col-lg-8 col-xl-9' : 'col-12' }}">
                    <div class="cm-message-card">
                        <div class="message-header">
                            <div class="message-title">
                                <span class="message-ico"><i class="fa-solid fa-pen-nib"></i></span>
                                <div>
                                    <h3 data-no-translate>{{ $message?->localized('title') ?: ui("Chairman's message") }}</h3>
                                    @if($readingMinutes > 0)
                                    <small class="reading-meta"><i class="fa-regular fa-clock"></i> <span>{{ ui(':minutes min read', ['minutes' => system_number($readingMinutes)]) }}</span></small>
                                    @endif
                                </div>
                            </div>

                            <div class="message-tools" role="toolbar" aria-label="{{ ui('Reading tools') }}">
                                <div class="tool-group" role="group" aria-label="{{ ui('Text size') }}">
                                    <button type="button" class="tool-btn" id="cmFontDown" aria-label="{{ ui('Decrease text size') }}">A<small>−</small></button>
                                    <button type="button" class="tool-btn" id="cmFontUp" aria-label="{{ ui('Increase text size') }}">A<small>+</small></button>
                                </div>
                                <button type="button" class="tool-btn" id="cmShare" aria-label="{{ ui('Share') }}" data-copied-label="{{ ui('Link copied') }}"><i class="fa-solid fa-share-nodes"></i></button>
                                <button type="button" class="tool-btn" id="cmPrint" aria-label="{{ ui('Print') }}"><i class="fa-solid fa-print"></i></button>
                            </div>
                        </div>

                        @if($message?->localized('subtitle'))
                        <div class="quote-box" data-no-translate>
                            <i class="fa-solid fa-quote-left quote-icon"></i>
                            <p>{{ $message->localized('subtitle') }}</p>
                            <i class="fa-solid fa-quote-right quote-icon end"></i>
                        </div>
                        @endif

                        <div class="message-body" data-no-translate>
                            @forelse($paragraphs as $paragraph)
                                @if($loop->first && count($paragraphs) > 1)
                                <p class="greeting">{{ $paragraph }}</p>
                                @elseif($loop->last && count($paragraphs) > 2)
                                <p class="thanks">{{ $paragraph }}</p>
                                @else
                                <p>{{ $paragraph }}</p>
                                @endif
                            @empty
                                <p class="text-muted">{{ ui("Chairman's message is not available yet") }}</p>
                            @endforelse

                            @if($profile)
                            <div class="signature-block">
                                <div class="signature-img">
                                    @if(!empty($profile->settings['signature_path']))
                                    <img src="{{ asset($profile->settings['signature_path']) }}" alt="{{ $profile->localized('title') }}" style="max-height:56px;width:auto;object-fit:contain;">
                                    @else
                                    <svg viewBox="0 0 200 60" xmlns="http://www.w3.org/2000/svg" class="hand-signature" aria-hidden="true">
                                        <path d="M10,40 Q30,10 50,30 T90,20 T130,40 T170,20" fill="none" stroke="#003399" stroke-width="2"/>
                                        <path d="M150,45 L180,45" fill="none" stroke="#003399" stroke-width="1"/>
                                    </svg>
                                    @endif
                                </div>
                                <h4>{{ $profile->localized('title') }}</h4>
                                @if($profile->localized('subtitle'))<p>{{ $profile->localized('subtitle') }}</p>@endif
                                @if($profile->localizedSetting('organization'))<p>{{ $profile->localizedSetting('organization') }}</p>@endif
                            </div>
                            @endif

                            @if($systemBranding['logo_url'])
                            <img class="watermark-logo" src="{{ $systemBranding['logo_url'] }}" alt="" aria-hidden="true" width="300" height="114" loading="lazy" decoding="async" draggable="false">
                            @endif
                        </div>
                    </div>

                    @if($next?->link)
                    <a class="cm-next" href="{{ $next->link }}" data-no-translate>
                        <span class="cm-next-ico"><i class="{{ $next->iconClass('fa-user-tie') }}"></i></span>
                        <span class="cm-next-txt">
                            @if($next->localized('subtitle'))<small>{{ $next->localized('subtitle') }}</small>@endif
                            <strong>{{ $next->localized('title') }}</strong>
                        </span>
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </section>
</main>
@endsection

@push('scripts')
<script src="{{ asset('assets/frontend/sko/js/chairman.js') }}" defer></script>
@endpush

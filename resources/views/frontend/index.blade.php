@extends('layouts.sko')

@section('title', $systemSettings['website_title'])

@push('styles')
    <style>
        .development-ticker {
            overflow: hidden;
            margin: 10px 0 16px;
            border: 2px solid #f0b429;
            border-radius: 14px;
            background: linear-gradient(100deg, #fff8dc 0%, #fff 45%, #e8f7ff 100%);
            box-shadow: 0 5px 18px rgb(17 73 127 / 16%);
            color: #123b70;
        }

        .development-ticker-track,
        .development-ticker-group {
            display: flex;
            width: max-content;
            align-items: center;
        }

        .development-ticker-track {
            animation: development-ticker-scroll 26s linear infinite;
        }

        .development-ticker-group {
            flex-shrink: 0;
            gap: 28px;
            padding: 14px 22px;
        }

        .development-ticker-item {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            white-space: nowrap;
            font-size: clamp(1.2rem, 2.1vw, 1.75rem);
        }

        .development-ticker-item i {
            color: #d97706;
            font-size: 1.15em;
        }

        .development-ticker-divider {
            color: #e29b00;
            font-size: 1.5rem;
        }

        .home-res-section {
            padding: 6px 0 18px;
        }

        .home-res-head {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
        }

        .home-res-head h2 {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin: 0;
            font-size: clamp(1.05rem, 4.2vw, 1.35rem);
            font-weight: 800;
            line-height: 1.4;
            color: #003399;
        }

        .home-res-head h2 i {
            flex: 0 0 auto;
            margin-top: .3em;
            color: #f59e0b;
        }

        .home-res-title {
            min-width: 0;
        }

        .home-res-count {
            display: inline-block;
            vertical-align: middle;
            padding: 2px 11px;
            border-radius: 999px;
            background: #fef3c7;
            color: #92400e;
            font-size: .8rem;
            font-weight: 700;
        }

        .home-res-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        @media (min-width: 768px) {
            .home-res-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (min-width: 992px) {
            .home-res-grid {
                grid-template-columns: repeat(5, minmax(0, 1fr));
            }
        }

        .home-res-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            height: 100%;
            padding: 20px 12px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            background: #fff;
            text-align: center;
            text-decoration: none;
            transition: transform .2s, box-shadow .2s, border-color .2s;
        }

        .home-res-card:hover {
            transform: translateY(-3px);
            border-color: #c7d7f5;
            box-shadow: 0 18px 32px -20px rgba(0, 51, 153, .45);
        }

        .home-res-logo {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            margin-bottom: 6px;
            border-radius: 16px;
            overflow: hidden;
            background: linear-gradient(135deg, #eff6ff, #e0e7ff);
            color: #003399;
            font-size: 1.6rem;
            box-shadow: inset 0 0 0 1px rgba(0, 51, 153, .08);
        }

        .home-res-logo img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            padding: 2px;
            background: #fff;
            object-fit: contain;
        }

        .home-res-card h4 {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 2.8em;
            margin: 0;
            font-size: .92rem;
            font-weight: 700;
            line-height: 1.4;
            color: #0f172a;
        }

        .home-res-url {
            margin-top: auto;
            padding: 3px 11px;
            border-radius: 999px;
            background: #e8f0fe;
            color: #003399;
            font-size: .75rem;
            font-weight: 500;
            word-break: break-all;
        }

        .home-res-more {
            display: flex;
            justify-content: center;
            margin-top: 18px;
        }

        .home-res-more[hidden] {
            display: none;
        }

        .home-res-more button {
            padding: 9px 28px;
            border: 1px solid #003399;
            border-radius: 999px;
            background: #fff;
            color: #003399;
            font-weight: 700;
            transition: background .2s, color .2s;
        }

        .home-res-more button:hover:not(:disabled) {
            background: #003399;
            color: #fff;
        }

        .home-res-more button:disabled {
            opacity: .6;
            cursor: wait;
        }

        @keyframes development-ticker-scroll {
            to {
                transform: translateX(-50%);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .development-ticker-track {
                animation: none;
            }
        }

        .partner-logo {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .hero-copy[hidden] {
            display: none;
        }

        .hero-copy .hero-lead {
            max-width: 36rem;
            white-space: pre-line;
        }
    </style>
@endpush

@section('content')
    <main>
        @php($heroLeaders = $banners->isNotEmpty() && $leaders->isNotEmpty())
        <div class="home-hero {{ $banners->isNotEmpty() ? 'has-banner' : '' }} {{ $heroLeaders ? 'has-leaders' : '' }}">
            @if ($heroLeaders)
                @include('partials.sko.home-leaders')
            @endif
            @if ($banners->isNotEmpty())
                <section class="hero-section" data-no-translate>
                    <div class="hero-photo">
                        @foreach ($banners as $banner)
                            <img class="hero-slide {{ $loop->first ? 'active' : '' }}" src="{{ asset($banner->image_path) }}"
                                alt="{{ $banner->localized('title') }}" width="1600" height="500"
                                @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif
                                decoding="async">
                        @endforeach
                    </div>
                    <div class="container px-lg-5 hero-content">
                        @foreach ($banners as $banner)
                            <div class="hero-copy" data-hero-copy @if (!$loop->first) hidden @endif>
                                <div class="hero-headline"><span class="hero-title-line" aria-hidden="true"></span>
                                    <div>
                                        <h1>{{ $banner->localized('title') }}</h1>
                                        <p class="hero-lead">{{ $banner->localized('subtitle') }}</p>
                                    </div>
                                </div>
                                <div class="hero-benefits">
                                    @foreach (['fa-users', 'fa-graduation-cap', 'fa-hand-holding-heart'] as $icon)
                                        @php($benefit = $banner->settings['benefit_' . ($loop->index + 1) . '_' . app()->getLocale()] ?? '')
                                        @if ($benefit)
                                            <span><i class="fa-solid {{ $icon }}"></i> {{ $benefit }}</span>
                                        @endif
                                    @endforeach
                                </div>
                                <div class="hero-actions">
                                    @if ($banner->link && ($banner->settings['button_' . app()->getLocale()] ?? ''))
                                        <a href="{{ $banner->link }}"
                                            class="btn btn-success hero-btn">{{ $banner->settings['button_' . app()->getLocale()] }}
                                            <i class="fa-solid fa-arrow-right"></i></a>
                                    @endif
                                    @if (($banner->settings['secondary_link'] ?? '') && ($banner->settings['secondary_' . app()->getLocale()] ?? ''))
                                        <a href="{{ $banner->settings['secondary_link'] }}"
                                            class="btn btn-outline-light hero-btn">{{ $banner->settings['secondary_' . app()->getLocale()] }}
                                            <i class="fa-solid fa-arrow-right"></i></a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                        @if ($banners->count() > 1)
                            <div class="hero-dots" aria-label="{{ ui('Select slide') }}">
                                @foreach ($banners as $banner)
                                    <button type="button" class="{{ $loop->first ? 'active' : '' }}"
                                        data-slide="{{ $loop->index }}"
                                        aria-label="{{ ui('Select slide') }} {{ system_number($loop->iteration) }}"
                                        aria-current="{{ $loop->first ? 'true' : 'false' }}"></button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </section>
            @endif
            @include('partials.sko.home-notice-board')
        </div>
        <section class="container px-lg-4" aria-label="Website status">
            <div class="development-ticker" role="status">
                <div class="development-ticker-track">
                    <div class="development-ticker-group">
                        <span class="development-ticker-item"><i class="fa-solid fa-screwdriver-wrench"
                                aria-hidden="true"></i><strong>{{ html_entity_decode('&#2451;&#2479;&#2492;&#2503;&#2476;&#2488;&#2494;&#2439;&#2463;&#2503;&#2480;&#32;&#2441;&#2472;&#2509;&#2472;&#2479;&#2492;&#2472;&#32;&#2453;&#2494;&#2460;&#32;&#2458;&#2482;&#2459;&#2503;', ENT_QUOTES, 'UTF-8') }}</strong></span>
                        <span class="development-ticker-divider" aria-hidden="true">✦</span>
                        <span class="development-ticker-item" lang="en"><i class="fa-solid fa-laptop-code"
                                aria-hidden="true"></i><strong>Website under development</strong></span>
                        <span class="development-ticker-divider" aria-hidden="true">✦</span>
                    </div>
                    <div class="development-ticker-group" aria-hidden="true">
                        <span class="development-ticker-item"><i
                                class="fa-solid fa-screwdriver-wrench"></i><strong>{{ html_entity_decode('&#2451;&#2479;&#2492;&#2503;&#2476;&#2488;&#2494;&#2439;&#2463;&#2503;&#2480;&#32;&#2441;&#2472;&#2509;&#2472;&#2479;&#2492;&#2472;&#32;&#2453;&#2494;&#2460;&#32;&#2458;&#2482;&#2459;&#2503;', ENT_QUOTES, 'UTF-8') }}</strong></span>
                        <span class="development-ticker-divider">✦</span>
                        <span class="development-ticker-item" lang="en"><i
                                class="fa-solid fa-laptop-code"></i><strong>Website under development</strong></span>
                        <span class="development-ticker-divider">✦</span>
                    </div>
                </div>
            </div>
        </section>

        @if ($shortcuts->isNotEmpty())
            <section class="quick-section container px-lg-4" data-no-translate>
                <div class="row row-cols-2 row-cols-md-3 row-cols-xl-6 g-2 g-lg-3">
                    @foreach ($shortcuts as $shortcut)
                        <div class="col"><a class="quick-card" href="{{ $shortcut->link ?: '#' }}"><i
                                    class="{{ $shortcut->iconClass('fa-link') }}"></i><strong>{{ $shortcut->localized('title') }}</strong><span>{{ $shortcut->localized('subtitle') }}</span></a>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($organizations->isNotEmpty())
            <section class="section-wrap partner-section">
                <div class="container px-lg-4">
                    <div class="section-heading">
                        <h2><i class="fa-solid fa-users"></i> সহযোগী সংগঠনসমূহ</h2><a
                            href="{{ route('frontend.associate-orgs') }}" class="view-link">সকলটা দেখুন <i
                                class="fa-solid fa-arrow-right"></i></a>
                    </div>
                    <div class="partner-wrap">
                        <button class="round-arrow partner-prev" aria-label="আগের সংগঠন"><i
                                class="fa-solid fa-chevron-left"></i></button>
                        <div class="partner-track" id="partnerTrack" data-no-translate>
                            @foreach ($organizations as $organization)
                                <div class="partner-card">
                                    <span class="partner-icon book-green">
                                        @if ($organization->logo_path)
                                            <img class="partner-logo" src="{{ asset($organization->logo_path) }}"
                                                alt="{{ $organization->displayName() }}" width="52" height="52"
                                                loading="lazy" decoding="async">
                                        @else
                                            <i class="fa-solid fa-users" aria-hidden="true"></i>
                                        @endif
                                    </span>
                                    <strong>{{ $organization->displayName() }}</strong>
                                </div>
                            @endforeach
                        </div>
                        <button class="round-arrow partner-next" aria-label="পরের সংগঠন"><i
                                class="fa-solid fa-chevron-right"></i></button>
                    </div>
                    <div class="slider-pips" aria-label="সহযোগী সংগঠন"></div>
                </div>
            </section>

        @endif

        <section class="container px-lg-4 news-events-section">
            <div class="row g-3">
                @if ($video)
                    <div class="col-lg-4" data-no-translate>
                        <a href="{{ $video->link }}" class="feature-video-card" target="_blank" rel="noopener noreferrer"
                            aria-label="{{ $video->localized('title') }}">
                            <img src="{{ asset($video->image_path) }}" alt="{{ $video->localized('title') }}"
                                loading="lazy" decoding="async">
                            <span class="video-play"><i class="fa-solid fa-play"></i></span><span
                                class="visually-hidden">{{ $video->localized('title') }}</span>
                        </a>
                    </div>
                @endif
                <div class="{{ $video ? 'col-lg-4' : 'col-lg-6' }}">
                    <div class="content-panel h-100">
                        <div class="panel-heading">
                            <h2><i class="fa-solid fa-users"></i> {{ ui('Recent news') }}</h2><a
                                href="{{ route('frontend.news') }}" class="view-link">{{ ui('View all') }} <i
                                    class="fa-solid fa-arrow-right"></i></a>
                        </div>
                        @forelse($news as $article)
                            <article class="news-item" data-no-translate>
                                @if ($article->image_path)
                                    <img src="{{ asset($article->image_path) }}"
                                        alt="{{ $article->localized('title') }}" loading="lazy" decoding="async">
                                @endif
                                <div>
                                    <h3><a
                                            href="{{ route('frontend.news.show', $article) }}">{{ $article->localized('title') }}</a>
                                    </h3><time datetime="{{ $article->published_date->toDateString() }}"><i
                                            class="fa-solid fa-calendar-days"></i>
                                        {{ system_date($article->published_date) }}</time>
                                </div>
                            </article>
                        @empty<p class="text-muted py-3">{{ ui('No news published yet') }}</p>
                        @endforelse
                    </div>
                </div>
                <div class="{{ $video ? 'col-lg-4' : 'col-lg-6' }}">
                    <div class="content-panel events-panel h-100">
                        <div class="panel-heading">
                            <h2><i class="fa-solid fa-calendar-days"></i> {{ ui('Upcoming events and activities') }}</h2>
                        </div>
                        @forelse($events as $event)
                            @php($eventDate = $event->event_date->copy()->locale(app()->getLocale()))
                            <article class="event-item" data-no-translate>
                                <div class="event-date {{ $loop->first ? 'pink' : 'blue' }}">
                                    <b>{{ system_number($eventDate->day) }}</b><span>{{ $eventDate->translatedFormat('F') }}</span>
                                </div>
                                <div>
                                    <h3><a class="text-reset text-decoration-none"
                                            href="{{ route('frontend.events.show', $event) }}">{{ $event->localized('title') }}</a>
                                    </h3>
                                    <p>{{ $event->localized('subtitle') }}</p><small><i
                                            class="fa-solid fa-location-dot"></i>
                                        {{ $event->localized('location') }}</small>
                                </div>
                            </article>
                        @empty<p class="text-muted py-3">{{ ui('No upcoming events') }}</p>
                        @endforelse
                        <a href="{{ route('frontend.events') }}"
                            class="btn btn-outline-primary w-100 all-events">{{ ui('View all events') }} <i
                                class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </section>
        @if ($statistics->isNotEmpty())
            <section class="stats-section" data-no-translate>
                <div class="container px-lg-5">
                    <div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3">
                        @foreach ($statistics as $statistic)
                            <div class="col stat-item"><i class="{{ $statistic->iconClass('fa-chart-simple') }}"></i>
                                <div><strong class="counter"
                                        data-target="{{ $statistic->display_value }}">{{ system_number($statistic->display_value) }}{{ $statistic->settings['suffix'] ?? '' }}</strong><span>{{ $statistic->localized('title') }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <section class="section-wrap services-section">
            <div class="container px-lg-4">
                {{-- @if ($services->isNotEmpty())
                    <div class="section-heading">
                        <h2><i class="fa-solid fa-users"></i> {{ ui('Member services') }}</h2><a
                            href="{{ route('frontend.member-services') }}"
                            class="view-link">{{ ui('View all services') }} <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                    <div class="row row-cols-2 row-cols-md-3 row-cols-xl-6 g-3" data-no-translate>
                        @foreach ($services as $service)
                            <div class="col"><a
                                    class="service-card service-{{ $service->settings['color'] ?? 'green' }}"
                                    href="{{ $service->link ?: route('frontend.services.show', $service) }}"><i
                                        class="{{ $service->iconClass('fa-hand-holding-heart') }}"></i><strong>{{ $service->localized('title') }}</strong><span
                                        class="sc-sub">{{ $service->localized('subtitle') }}</span><span class="sc-go"
                                        aria-hidden="true"></span></a></div>
                        @endforeach
                    </div>
                @endif --}}
                @if ($leaders->isNotEmpty() || $campaign)
                    <div class="row g-3 leadership-row">
                        @if ($leaders->isNotEmpty())
                            <div class="{{ $campaign ? 'col-lg-5' : 'col-lg-12' }} {{ $heroLeaders ? 'd-xl-none' : '' }}">
                                <div class="content-panel leadership-panel h-100">
                                    <div class="panel-heading">
                                        <h2>
                                            <i class="fa-solid fa-pen-nib"></i>
                                            {{ ui('Chairman & Secretary General') }}
                                        </h2>
                                        {{-- <a href="{{ route('frontend.leadership') }}" class="view-link">
                                            {{ ui('View all') }} <i class="fa-solid fa-arrow-right"></i>
                                        </a> --}}
                                    </div>

                                    <div class="row g-3" data-no-translate>
                                        @foreach ($leaders as $leader)
                                            <div class="col-6">
                                                <a href="{{ $leader->subtitle_en === 'Chairman' ? route('frontend.chairman') : route('frontend.secretary-general') }}"
                                                    class="leader-card is-clickable">

                                                    <img src="{{ asset($leader->image_path) }}"
                                                        alt="{{ $leader->localized('title') }}" loading="lazy"
                                                        decoding="async">

                                                    <div>
                                                        <h3>{{ $leader->localized('title') }}</h3>
                                                        <p>{{ $leader->localized('subtitle') }}</p>
                                                        <small>{{ $leader->localizedSetting('organization') }}</small>
                                                    </div>
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if ($campaign)
                            <div class="{{ $leaders->isNotEmpty() ? 'col-lg-7' : 'col-lg-12' }} {{ $heroLeaders ? 'col-xl-12' : '' }}" data-no-translate>
                                <a href="{{ $campaign->link }}" class="campaign-card" target="_blank"
                                    rel="noopener noreferrer" aria-label="{{ $campaign->localized('title') }}">
                                    <img src="{{ asset($campaign->image_path) }}"
                                        alt="{{ $campaign->localized('title') }}" loading="lazy" decoding="async">
                                    <span class="campaign-overlay"></span><span
                                        class="campaign-copy">{{ $campaign->localized('title') }}</span><span
                                        class="campaign-play"><i class="fa-solid fa-play"></i></span>
                                    @if ($campaign->settings['duration'] ?? '')
                                        <span class="video-duration">{{ $campaign->formattedDuration() }}</span>
                                    @endif
                                </a>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </section>
        @if ($eduResources->isNotEmpty())
            <section class="home-res-section container px-lg-4" id="homeResources"
                aria-label="{{ ui('Important educational and related websites') }}">
                <div class="home-res-head">
                    <h2><i class="fa-solid fa-star" aria-hidden="true"></i><span
                            class="home-res-title">{{ ui('Important educational and related websites') }} <span
                                class="home-res-count">{{ system_number($eduResourceTotal) }}</span></span></h2>
                </div>
                <div class="home-res-grid" id="homeResGrid" data-no-translate>
                    @foreach ($eduResources as $resource)
                        @include('partials.sko.edu-resource-card', ['resource' => $resource])
                    @endforeach
                </div>
                <div class="home-res-more" id="homeResMore" @if ($eduResourceTotal <= $eduResources->count()) hidden @endif>
                    <button type="button" id="homeResMoreBtn"
                        data-url="{{ route('frontend.educational-resources.more') }}"
                        data-offset="{{ $eduResources->count() }}">{{ ui('Load more') }}</button>
                </div>
            </section>
        @endif
    </main>












    <div class="modal fade leader-modal" id="leaderModal" tabindex="-1" aria-labelledby="lmName" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <button type="button" class="lm-close" data-bs-dismiss="modal" aria-label="বন্ধ করুন"><i
                        class="fa-solid fa-xmark"></i></button>
                <div class="lm-wrap">
                    <div class="lm-photo">
                        <img class="lm-img" alt="" decoding="async">
                    </div>
                    <div class="lm-body">
                        <span class="lm-role"></span>
                        <h2 class="lm-name" id="lmName"></h2>
                        <p class="lm-org"></p>
                        <span class="lm-line" aria-hidden="true"></span>
                        <p class="lm-bio"></p>
                        <ul class="lm-info">
                            <li class="lm-phone"><a href="#"><i class="fa-solid fa-phone"></i><span></span></a>
                            </li>
                            <li class="lm-mail"><a href="#"><i class="fa-solid fa-envelope"></i><span></span></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const button = document.getElementById('homeResMoreBtn');
            const grid = document.getElementById('homeResGrid');
            if (!button || !grid) return;

            button.addEventListener('click', async () => {
                button.disabled = true;
                try {
                    const response = await fetch(`${button.dataset.url}?offset=${button.dataset.offset}`, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                    });
                    if (!response.ok) throw new Error('Request failed');
                    const data = await response.json();
                    grid.insertAdjacentHTML('beforeend', data.html);
                    button.dataset.offset = data.next_offset;
                    if (!data.has_more) document.getElementById('homeResMore').hidden = true;
                } catch (error) {
                    console.error(error);
                } finally {
                    button.disabled = false;
                }
            });
        })();
    </script>
@endpush

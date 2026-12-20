@extends('layouts.member', [
    'pageTitle' => ui('অনুষ্ঠান ও নিবন্ধন'),
])

@section('content')
<div class="page events-page">
    <section class="ev-hero">
        <div>
            <p class="ev-crumb">
                <a href="{{ route('member.dashboard') }}">{{ ui('সদস্য পোর্টাল') }}</a>
                <i class="fa-solid fa-chevron-right"></i>
                <b>{{ ui('অনুষ্ঠান ও নিবন্ধন') }}</b>
            </p>
            <h1>{{ ui('অনুষ্ঠান ও সম্মেলন') }}</h1>
            <p>{{ ui('সংগঠনের আসন্ন, চলমান এবং সম্পন্ন অনুষ্ঠানসমূহের সময়সূচি ও স্থান দেখুন।') }}</p>
        </div>
        @if($nextEvent)
            <aside class="ev-next">
                <small>{{ ui('পরবর্তী অনুষ্ঠান') }}</small>
                <b>{{ $nextEvent->localized('title') }}</b>
                <div class="ev-clock">
                    <span><b>{{ $nextEvent->event_date?->format('d') ?? '—' }}</b>{{ $nextEvent->event_date?->format('M') ?? '' }}</span>
                    <span><b>{{ $nextEvent->dateRangeLabel() }}</b></span>
                </div>
            </aside>
        @endif
    </section>

    <div class="ev-stats">
        <div class="ev-stat"><i class="fa-solid fa-calendar-days"></i><span>{{ ui('আসন্ন অনুষ্ঠান') }}<b>{{ $upcomingCount }}</b></span></div>
        <div class="ev-stat"><i class="fa-solid fa-door-open"></i><span>{{ ui('চলমান অনুষ্ঠান') }}<b>{{ $ongoingCount }}</b></span></div>
        <div class="ev-stat"><i class="fa-solid fa-clock-rotate-left"></i><span>{{ ui('সম্পন্ন অনুষ্ঠান') }}<b>{{ $completedCount }}</b></span></div>
        <div class="ev-stat"><i class="fa-solid fa-ticket"></i><span>{{ ui('অনলাইন নিবন্ধন') }}<b>{{ ui('শীঘ্রই') }}</b></span></div>
    </div>

    <div class="member-flash" style="margin-bottom: 18px;">
        <i class="fa-solid fa-palette"></i>
        <div>
            <strong>{{ ui('অনুষ্ঠান তালিকা লাইভ ডাটাবেজ থেকে প্রদর্শিত হচ্ছে।') }}</strong>
            <span>{{ ui('অনলাইন আসন নিবন্ধন ও প্রবেশপত্র সংরক্ষণ সুবিধা পরবর্তী ধাপে event registration ডাটাবেজ যুক্ত হলে সক্রিয় হবে।') }}</span>
        </div>
    </div>

    <form method="GET" action="{{ route('member.events') }}" class="ev-bar">
        <div class="ev-tabs" role="group" aria-label="{{ ui('অনুষ্ঠান ফিল্টার') }}">
            <a href="{{ route('member.events', array_filter(['view' => 'upcoming', 'search' => $search])) }}" class="{{ $view === 'upcoming' ? 'is-active' : '' }}" aria-pressed="{{ $view === 'upcoming' ? 'true' : 'false' }}" style="text-decoration:none;">
                {{ ui('আসন্ন') }}
            </a>
            <a href="{{ route('member.events', array_filter(['view' => 'ongoing', 'search' => $search])) }}" class="{{ $view === 'ongoing' ? 'is-active' : '' }}" aria-pressed="{{ $view === 'ongoing' ? 'true' : 'false' }}" style="text-decoration:none;">
                {{ ui('চলমান') }}
            </a>
            <a href="{{ route('member.events', array_filter(['view' => 'completed', 'search' => $search])) }}" class="{{ $view === 'completed' ? 'is-active' : '' }}" aria-pressed="{{ $view === 'completed' ? 'true' : 'false' }}" style="text-decoration:none;">
                {{ ui('সম্পন্ন') }}
            </a>
        </div>
        <input class="input" type="search" name="search" value="{{ $search }}" placeholder="{{ ui('অনুষ্ঠান বা স্থান খুঁজুন') }}" aria-label="{{ ui('খুঁজুন') }}">
        <input type="hidden" name="view" value="{{ $view }}">
        <button type="submit" class="btn btn--primary btn--sm">{{ ui('খুঁজুন') }}</button>
    </form>

    <div id="member-events-grid">
        <div class="ev-grid">
            @forelse($events as $event)
                <article class="ev-card">
                    <div class="ev-date">
                        <b>{{ $event->event_date?->format('d') ?? '—' }}</b>
                        <span>{{ $event->event_date?->format('M Y') ?? '' }}</span>
                    </div>
                    <div class="ev-body">
                        <p class="ev-tags">
                            <span><i class="fa-solid fa-calendar-check"></i> {{ $event->statusLabel() }}</span>
                            <span>{{ $event->category ?: ui('অনুষ্ঠান') }}</span>
                        </p>
                        <h3>{{ $event->localized('title') }}</h3>
                        <p class="ev-desc">{{ \Illuminate\Support\Str::limit(strip_tags($event->safeDescription()), 120) }}</p>
                        <p class="ev-meta">
                            <span><i class="fa-regular fa-clock"></i> {{ $event->dateRangeLabel() }}</span>
                            @if($event->localized('location'))
                                <span><i class="fa-solid fa-location-dot"></i> {{ $event->localized('location') }}</span>
                            @endif
                        </p>
                        <div class="ev-actions">
                            <button type="button" class="btn btn--outline btn--sm" data-toast="{{ ui('অনলাইন আসন নিবন্ধন পরবর্তী ধাপে যুক্ত করা হবে।') }}">
                                <i class="fa-solid fa-ticket"></i> {{ ui('নিবন্ধন (ডিজাইন)') }}
                            </button>
                            <a href="{{ route('frontend.events.show', $event) }}" target="_blank" rel="noopener" class="btn btn--primary btn--sm">
                                {{ ui('বিস্তারিত') }}
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <p class="ev-empty" role="status">{{ ui('নির্বাচিত বিভাগে কোনো অনুষ্ঠান পাওয়া যায়নি।') }}</p>
            @endforelse
        </div>

        {{ pagination_links($events, 'member-events-grid') }}
    </div>
</div>
@endsection

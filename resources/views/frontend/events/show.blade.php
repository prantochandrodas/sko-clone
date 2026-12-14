@extends('layouts.sko')
@section('title', $event->localized('title'))
@section('content')
    <main class="container py-5" data-no-translate>
        <article class="card border-0 shadow-sm p-4 mx-auto" style="max-width:960px">
            <a class="mb-3" href="{{ route('frontend.events') }}">{{ ui('Back to list') }}</a>
            <h1 class="h2">{{ $event->localized('title') }}</h1>
            <p class="text-muted">{{ system_date($event->event_date) }}@if ($event->event_time)
                    &middot; {{ translate_time($event->event_time) }}
                @endif
            </p>
            @if ($event->image_path)
                <img class="img-fluid rounded mb-4" src="{{ asset($event->image_path) }}"
                    alt="{{ $event->localized('title') }}">
            @endif
            @if ($event->localized('subtitle') !== '')
                <p class="lead">{{ $event->localized('subtitle') }}</p>
            @endif
            @if ($event->localized('location') !== '')
                <p><i class="fa-solid fa-location-dot"></i> {{ $event->localized('location') }}</p>
            @endif
            <div>{!! $event->safeDescription() !!}</div>
            @if ($event->link)
                <a class="btn btn-outline-primary mt-4 align-self-start" href="{{ $event->link }}" target="_blank"
                    rel="noopener">{{ ui('Related link') }}</a>
            @endif
        </article>
    </main>
@endsection

@extends('layouts.sko')
@section('title', ui('Events'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/pagination.css') }}">
@endpush
@push('scripts')
    <script src="{{ asset('assets/admin/pagination.js') }}" defer></script>
@endpush
@section('content')
    <main class="container py-5">
        <h1 class="h2 mb-4">{{ ui('Events') }}</h1>
        <form method="GET" class="d-flex gap-2 mb-4"><input type="search" name="search" class="form-control"
                value="{{ $search }}" maxlength="100" placeholder="{{ ui('Search') }}"><button
                class="btn btn-primary">{{ ui('Search') }}</button></form>
        <div class="row g-4" id="content-results" data-no-translate>
            @forelse($events as $event)
                <div class="col-md-6 col-lg-4">
                    <article class="card h-100 border-0 shadow-sm">
                        @if ($event->image_path)
                            <img class="card-img-top" src="{{ asset($event->image_path) }}"
                                alt="{{ $event->localized('title') }}" loading="lazy" style="height:220px;object-fit:cover">
                        @endif
                        <div class="card-body"><time class="text-muted">{{ system_date($event->event_date) }}</time>
                            <h2 class="h5 mt-2"><a
                                    href="{{ route('frontend.events.show', $event) }}">{{ $event->localized('title') }}</a>
                            </h2>
                            <p>{{ $event->localized('subtitle') }}</p>
                            @if ($event->localized('location') !== '')
                                <p>{{ $event->localized('location') }}</p>
                            @endif
                        </div>
                    </article>
            </div>@empty<p>{{ ui('No records found') }}</p>
            @endforelse
        </div>{{ pagination_links($events, 'content-results') }}
    </main>
@endsection

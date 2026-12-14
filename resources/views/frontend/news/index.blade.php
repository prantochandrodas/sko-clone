@extends('layouts.sko')
@section('title', ui('News'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/pagination.css') }}">
@endpush
@push('scripts')
    <script src="{{ asset('assets/admin/pagination.js') }}" defer></script>
@endpush

@section('content')
    <main class="container py-5">
        <h1 class="h2 mb-4">{{ ui('News') }}</h1>

        <form method="GET" action="{{ route('frontend.news') }}" class="d-flex gap-2 mb-4">
            <input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
            <input type="search" name="search" class="form-control" value="{{ $search }}" maxlength="100"
                placeholder="{{ ui('Search') }}">
            <button class="btn btn-primary" type="submit">{{ ui('Search') }}</button>
        </form>

        <div class="row g-4" id="content-results" data-no-translate>
            @forelse($items as $item)
                <div class="col-md-6 col-lg-4">
                    <article class="card h-100 border-0 shadow-sm">
                        @if ($item->image_path)
                            <img class="card-img-top" src="{{ asset($item->image_path) }}"
                                alt="{{ $item->localized('title') }}" loading="lazy" style="height:220px;object-fit:cover">
                        @endif
                        <div class="card-body">
                            <time class="text-muted">{{ system_date($item->published_date) }}</time>
                            <h2 class="h5 mt-2">
                                <a href="{{ route('frontend.news.show', $item) }}">{{ $item->localized('title') }}</a>
                            </h2>
                            <p>{{ $item->localized('subtitle') }}</p>
                        </div>
                    </article>
                </div>
            @empty
                <p>{{ ui('No records found') }}</p>
            @endforelse
        </div>

        {{ pagination_links($items, 'content-results') }}
    </main>
@endsection

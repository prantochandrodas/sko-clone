@extends('layouts.sko')
@section('title', $item->localized('title'))

@section('content')
    <main class="container py-5" data-no-translate>
        <article class="card border-0 shadow-sm p-4 mx-auto" style="max-width:960px">
            <a class="mb-3" href="{{ route('frontend.news') }}">{{ ui('Back to list') }}</a>
            <h1 class="h2">{{ $item->localized('title') }}</h1>
            <p class="text-muted">{{ system_date($item->published_date) }}</p>
            @if ($item->image_path)
                <img class="img-fluid rounded mb-4" src="{{ asset($item->image_path) }}" alt="{{ $item->localized('title') }}">
            @endif
            @if ($item->localized('subtitle'))
                <p class="lead">{{ $item->localized('subtitle') }}</p>
            @endif
            <div class="news-description">{!! $item->safeDescription() !!}</div>
            @if ($item->link)
                <a class="btn btn-outline-primary mt-4 align-self-start"
                    href="{{ $item->link }}">{{ ui('Related link') }}</a>
            @endif
        </article>
    </main>
@endsection

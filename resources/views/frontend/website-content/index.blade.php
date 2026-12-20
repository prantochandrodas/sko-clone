@extends('layouts.sko')
@section('title', ui(\App\Models\WebsiteItem::TYPES[$type]))
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/pagination.css') }}">
@endpush
@push('scripts')
    <script src="{{ asset('assets/admin/pagination.js') }}" defer></script>
@endpush
@section('content')
    <main class="container py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h1 class="h2 mb-1">{{ ui(\App\Models\WebsiteItem::TYPES[$type]) }}</h1>
                @if ($type === 'leader' && $activeOrganization)
                    <p class="text-muted mb-0">{{ $activeOrganization->displayName() }}</p>
                @endif
            </div>
            @if ($type === 'leader' && $activeOrganization)
                <a class="btn btn-outline-secondary btn-sm"
                    href="{{ route('frontend.org-details', $activeOrganization) }}">
                    <i class="fa-solid fa-arrow-left me-1"></i> {{ ui('Organization details') }}
                </a>
            @endif
        </div>

        <form method="GET" class="row g-2 align-items-center mb-4">
            <input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
            @if ($type === 'leader')
                <div class="col-md-4">
                    <select name="organization" class="form-select" onchange="this.form.submit()"
                        aria-label="{{ ui('Organization') }}">
                        <option value="">{{ ui('All organizations') }}</option>
                        @foreach ($organizations as $organization)
                            <option value="{{ $organization->slug }}" @selected($organizationSlug === $organization->slug)>
                                {{ $organization->displayName() }}@if ($organization->acronym) ({{ $organization->acronym }}) @endif
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="col-md-5">
                <input type="search" name="search" class="form-control" value="{{ $search }}" maxlength="100"
                    placeholder="{{ ui('Search') }}">
            </div>
            <div class="col-auto d-flex gap-2">
                <button class="btn btn-primary" type="submit">{{ ui('Search') }}</button>
                <a class="btn btn-outline-secondary"
                    href="{{ route($type === 'leader' ? 'frontend.leadership' : ($type === 'service' ? 'frontend.member-services' : 'frontend.events')) }}">{{ ui('Reset') }}</a>
            </div>
        </form>

        <div class="row g-4" id="content-results" data-no-translate>
            @forelse($items as $item)
                <div class="col-md-6 col-lg-4">
                    <article class="card h-100 border-0 shadow-sm">
                        @if ($item->image_path)
                            <img class="card-img-top" src="{{ asset($item->image_path) }}"
                                alt="{{ $item->localized('title') }}" loading="lazy"
                                style="height:220px;object-fit:cover">
                        @endif
                        <div class="card-body">
                            @if (in_array($type, ['news', 'event']))
                                <time class="text-muted">{{ system_date($item->settings['date'] ?? null) }}</time>
                            @endif
                            <h2 class="h5 mt-2">
                                <a
                                    href="{{ route(['news' => 'frontend.news.show', 'event' => 'frontend.events.show', 'service' => 'frontend.services.show', 'leader' => 'frontend.leadership.show'][$type], $item) }}">{{ $item->localized('title') }}</a>
                            </h2>
                            <p class="mb-1">{{ $item->localized('subtitle') }}</p>
                            @if ($type === 'leader' && $item->localizedSetting('organization') !== '')
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                    {{ $item->localizedSetting('organization') }}
                                </span>
                            @endif
                            @if ($type === 'event')
                                <p>{{ $item->localizedSetting('location') }}</p>
                            @endif
                        </div>
                    </article>
                </div>
            @empty
                <p class="text-muted">{{ ui('No records found') }}</p>
            @endforelse
        </div>
        <div class="mt-4">
            {{ pagination_links($items, 'content-results') }}
        </div>
    </main>
@endsection

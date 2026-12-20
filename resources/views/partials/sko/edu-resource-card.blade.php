@php
    $isExternal = preg_match('~\Ahttps?://~i', (string) $resource->link) === 1;
    $displayUrl = $isExternal ? (parse_url((string) $resource->link, PHP_URL_HOST) ?: $resource->link) : $resource->link;
@endphp
<div class="home-res-col">
    <a href="{{ $resource->link ?: '#' }}" @if($isExternal) target="_blank" rel="noopener noreferrer" @endif class="home-res-card">
        <span class="home-res-logo">
            @if($resource->image_path)
            <img src="{{ asset($resource->image_path) }}" alt="{{ $resource->localized('title') }}" loading="lazy" decoding="async">
            @else
            <i class="{{ $resource->iconClass('fa-landmark') }}"></i>
            @endif
        </span>
        <h4>{{ $resource->localized('title') }}</h4>
        @if($displayUrl)<span class="home-res-url">{{ preg_replace('/^www\./i', '', (string) $displayUrl) }}</span>@endif
    </a>
</div>

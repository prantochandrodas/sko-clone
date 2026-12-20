@extends('layouts.sko')
@section('title', $item->localized('title'))
@section('content')
<main class="container py-5" data-no-translate><article class="card border-0 shadow-sm p-4 mx-auto" style="max-width:960px">
@php($backRoute = ['news'=>'frontend.news','event'=>'frontend.events','service'=>'frontend.member-services','leader'=>'frontend.leadership'][$type])
@php($leaderOrganizationSlug = $type === 'leader' ? $item->leaderOrganizationSlug() : null)
@php($backParams = $leaderOrganizationSlug ? ['organization' => $leaderOrganizationSlug] : [])
<a class="mb-3" href="{{ route($backRoute, $backParams) }}">{{ ui('Back to list') }}</a><h1 class="h2">{{ $item->localized('title') }}</h1>
@if(in_array($type,['news','event']))<p class="text-muted">@if($type==='event' && ($item->settings['time'] ?? '')){{ system_datetime(($item->settings['date'] ?? '').' '.$item->settings['time']) }}@else{{ system_date($item->settings['date'] ?? null) }}@endif</p>@endif
@if($item->image_path)<img class="img-fluid rounded mb-4" src="{{ asset($item->image_path) }}" alt="{{ $item->localized('title') }}">@endif
<p class="lead">{{ $item->localized('subtitle') }}</p>@if($type==='event')<p><i class="fa-solid fa-location-dot"></i> {{ $item->localizedSetting('location') }}</p>@endif
@if($type==='leader')<p>{{ $item->localizedSetting('organization') }}</p>@if($item->settings['phone'] ?? '')<p>{{ $item->settings['phone'] }}</p>@endif @if($item->settings['email'] ?? '')<p>{{ $item->settings['email'] }}</p>@endif @endif
<div style="white-space:pre-line">{{ $item->localizedSetting('body') }}</div>
@if($item->link)<a class="btn btn-outline-primary mt-4 align-self-start" href="{{ $item->link }}">{{ ui('Related link') }}</a>@endif
</article></main>
@endsection

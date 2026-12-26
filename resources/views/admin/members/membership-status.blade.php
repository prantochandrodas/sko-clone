@extends('layouts.admin')
@section('title', ui('Membership Status & Expiry Management'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/organization.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/membership-design.css') }}">
@endpush
@section('content')
    @php($screen = 'membership-status')
    <div class="md-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'Membership Status & Expiry Management',
            'section' => 'Central person and member management',
            'subtitle' => 'People, memberships, documents and approval workflows',
            'icon' => 'fa-hourglass-half',
        ])

        {{-- Cards (numbers come from the database) --}}
        @include('admin.membership-design.stats', ['cards' => [
            ['Total memberships', $counts['total'], 'fa-id-card', 'blue'],
            ['Active memberships', $counts['active'], 'fa-circle-check', 'green'],
            ['Expired memberships', $counts['expired'], 'fa-hourglass-end', 'orange'],
            ['Renewal due', $counts['renewal'], 'fa-calendar-days', 'purple'],
            ['Suspended members', $counts['suspended'], 'fa-circle-pause', 'blue'],
            ['Canceled memberships', $counts['canceled'], 'fa-circle-xmark', 'red'],
        ]])

        <nav class="md-tabs">
            @foreach (['overview' => 'Membership list', 'expired' => 'Expired memberships', 'renewal' => 'Renewal due', 'suspended' => 'Suspended members', 'canceled' => 'Canceled memberships', 'history' => 'Status change log'] as $key => $label)
                <a class="{{ $tab === $key ? 'active' : '' }}" href="{{ route('admin.memberships.status', $key === 'overview' ? [] : ['tab' => $key]) }}">{{ ui($label) }}</a>
            @endforeach
        </nav>

        @if ($tab === 'history')
            @include('admin.members.membership-status-log')
        @else
            @include('admin.members.membership-status-table')
        @endif
    </div>
@endsection
@push('scripts')
    <script src="{{ asset('assets/admin/membership-design.js') }}"></script>
@endpush

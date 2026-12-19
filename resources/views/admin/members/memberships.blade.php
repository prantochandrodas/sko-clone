@extends('layouts.admin')
@section('title', ui('Organization Membership List'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/organization.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/membership-design.css') }}">
@endpush
@section('content')
    @php($screen = 'memberships')
    <div class="md-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'Organization Membership List',
            'section' => 'Central person and member management',
            'subtitle' => 'People, memberships, documents and approval workflows',
            'icon' => 'fa-users',
        ])
        {{-- @include('admin.membership-design.navigation') --}}

        {{-- Cards on top (numbers come from the database) --}}
        {{-- @include('admin.membership-design.stats', [
            'cards' => [
                ['Total memberships', (int) $totals->total, 'fa-users', 'blue'],
                ['Approved', (int) $totals->approved, 'fa-circle-check', 'green'],
                ['Pending approval', (int) $totals->pending, 'fa-hourglass-half', 'purple'],
                ['Correction needed', (int) $totals->correction, 'fa-pen-to-square', 'orange'],
                ['Renewal due', (int) $totals->expiring, 'fa-arrows-rotate', 'orange'],
                ['Expired', (int) $totals->expired, 'fa-circle-xmark', 'red'],
            ],
        ]) --}}

        {{-- Tabs --}}
        {{-- <nav class="md-tabs">
            <a class="{{ $tab === 'list' ? 'active' : '' }}" href="{{ route('admin.memberships.index') }}">{{ ui('Membership list') }}</a>
            <a class="{{ $tab === 'renewal' ? 'active' : '' }}" href="{{ route('admin.memberships.index', ['tab' => 'renewal']) }}">{{ ui('Renewal') }}</a>
            @can('membership-applications.view')
                <a href="{{ route('admin.membership-applications.index') }}">{{ ui('Approval') }}</a>
            @endcan
            <a class="{{ $tab === 'reports' ? 'active' : '' }}" href="{{ route('admin.memberships.index', ['tab' => 'reports']) }}">{{ ui('Reports') }}</a>
        </nav> --}}

        @if ($tab === 'reports')
            @include('admin.members.memberships-reports')
        @else
            @include('admin.members.memberships-table')
        @endif
    </div>
@endsection
@push('scripts')
    <script src="{{ asset('assets/admin/membership-design.js') }}"></script>
@endpush

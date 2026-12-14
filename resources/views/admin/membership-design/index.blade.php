@extends('layouts.admin')
@section('title', ui($page['title']))
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/organization.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/membership-design.css') }}">
@endpush
@section('content')

    <div class="md-page" data-no-translate data-design-reference="{{ $page['image'] }}">
        @include('admin.design.hero', [
            'title' => $page['title'],
            'section' => 'Central person and member management',
            'subtitle' => 'People, memberships, documents and approval workflows',
            'icon' => $page['icon'],
        ])
        @if (!in_array($screen, ['person-create', 'person-profile'], true))
            <div class="md-preview-note"><i class="fa-solid fa-circle-info"></i>
                {{ ui('Design preview with sample data. Forms do not save records.') }} <span>{{ ui('Reference') }}
                    {{ system_number($page['image']) }}</span></div>
        @endif
        @include('admin.membership-design.navigation')
        @include('admin.membership-design.' . $page['view'])
    </div>
@endsection
@push('scripts')
    <script src="{{ asset('assets/admin/membership-design.js') }}"></script>
@endpush

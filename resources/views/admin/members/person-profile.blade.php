@extends('layouts.admin')
@section('title', ui('Person Profile Details').' | '.$member->member_code)
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/organization.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/membership-design.css') }}">
@endpush
@section('content')
    <div class="md-page" data-no-translate data-design-reference="22">
        @include('admin.design.hero', [
            'title' => 'Person Profile Details',
            'section' => 'Members and personal information',
            'subtitle' => 'শিক্ষক-কর্মচারীর ঐক্য, অধিকার ও কল্যাণ',
            'icon' => 'fa-user',
        ])
        @include('admin.membership-design.person-profile')
    </div>
@endsection
@push('scripts')
    <script src="{{ asset('assets/admin/membership-design.js') }}"></script>
@endpush

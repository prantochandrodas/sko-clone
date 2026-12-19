@extends('layouts.admin')
@section('title', ui('Member Details & History').' | '.$member->member_code)
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/organization.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/membership-design.css') }}">
@endpush
@section('content')
    <div class="md-page" data-no-translate data-design-reference="25">
        @include('admin.design.hero', [
            'title' => 'Member Details & History',
            'section' => 'Members and personal information',
            'subtitle' => 'শিক্ষক-কর্মচারীর ঐক্য, অধিকার ও কল্যাণ',
            'icon' => 'fa-user-group',
        ])
        @include('admin.members.profile.index', [
            'backUrl' => route('admin.memberships.index'),
            'backLabel' => 'Back to membership list',
        ])
    </div>
@endsection
@push('scripts')
    <script src="{{ asset('assets/admin/membership-design.js') }}"></script>
@endpush

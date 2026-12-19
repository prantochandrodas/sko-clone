@extends('layouts.admin')
@section('title', ui('Member Details & History') . ' | ' . $member->member_code)
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/organization.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/membership-design.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/member-details.css') }}">
@endpush
@section('content')
    {{-- Variables come from MemberController::membershipDetails() --}}
    <div class="md-page md-member-details" id="details-top" data-no-translate data-design-reference="25">
        @include('admin.design.hero', [
            'title' => 'Member Details & History',
            'section' => 'Members and personal information',
            'subtitle' => 'শিক্ষক-কর্মচারীর ঐক্য, অধিকার ও কল্যাণ',
            'icon' => 'fa-user-group',
        ])
        @include('admin.members.profile.toolbar', [
            'backUrl' => route('admin.memberships.index'),
            'backLabel' => 'Back to membership list',
        ])
        @include('admin.members.details.summary-card')
        @include('admin.members.details.tabs')

        <div class="md-details-layout">
            @include('admin.members.profile.personal-facts')

            <div class="md-stack">
                @include('admin.members.details.memberships')
                <div class="md-two">
                    <div id="details-committee">
                        @include('admin.members.profile.committee')
                    </div>
                    @include('admin.members.details.payments')
                </div>
            </div>
        </div>

        <div class="md-details-bottom">
            @include('admin.members.details.application-history')
            @include('admin.members.details.documents')
            @include('admin.members.details.activity')
        </div>
    </div>
@endsection
@push('scripts')
    <script src="{{ asset('assets/admin/membership-design.js') }}"></script>
@endpush

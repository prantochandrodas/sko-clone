@extends('layouts.admin')

@section('title', ui('Create Role'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/users.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/access.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/role-form.css') }}">
@endpush

@section('content')
    <div class="users-page access-page">
        <section class="hero users-hero">
            <div class="breadcrumbs">
                <a href="{{ route('admin.dashboard') }}" aria-label="{{ ui('Dashboard') }}"><i class="fa-solid fa-house"></i></a>
                <span>/</span> {{ ui('User, Role & Permission') }} <span>❯</span>
                <a href="{{ route('admin.roles.index') }}">{{ ui('Role Management') }}</a>
                <span>❯</span> {{ ui('Create Role') }}
            </div>
            <div class="hero-text">
                <i class="fa-solid fa-user-pen"></i>
                <div>
                    <h1>{{ ui('Create Role – নতুন ভূমিকা তৈরি') }}</h1>
                    <p>{{ ui('প্রয়োজনীয় অনুমতি নির্বাচন করে একটি নতুন ভূমিকা তৈরি করুন।') }}</p>
                </div>
            </div>
            <div class="hero-art"><div class="hero-building"><i class="fa-solid fa-landmark"></i><span>{{ ui('SKO') }}</span></div></div>
        </section>

        <div class="access-toolbar">
            <a class="users-button" href="{{ route('admin.roles.index') }}"><i class="fa-solid fa-arrow-left"></i> {{ ui('ভূমিকার তালিকায় ফিরে যান') }}</a>
        </div>

        @include('admin.roles.partials.form', ['role' => null, 'permissions' => $permissions])
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/admin/role-form.js') }}" defer></script>
@endpush

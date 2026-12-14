@extends('layouts.admin')
@section('title', ui('User Role Assignment'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/users.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/access.css') }}">
@endpush
@section('content')
<div class="users-page access-page">
    <section class="hero users-hero">
        <div class="breadcrumbs"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a> {{ ui('/ User, Role & Permission') }} <span>❯</span> {{ ui('Assign Role') }}</div>
        <div class="hero-text"><i class="fa-solid fa-user-shield"></i><div><h1>{{ ui('User Role Assignment – ব্যবহারকারীর ভূমিকা বরাদ্দ') }}</h1><p>{{ ui('সংরক্ষিত ব্যবহারকারীদের ভূমিকা নির্ধারণ করুন। এই তালিকা ডাটাবেস থেকে দেখানো হচ্ছে।') }}</p></div></div>
    </section>
    <form method="GET" action="{{ route('admin.user-roles.index') }}" class="access-search access-toolbar"><input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
        <input name="search" value="{{ $search }}" placeholder="{{ ui('নাম অথবা ইমেইল অনুসন্ধান...') }}" aria-label="{{ ui('Search saved users') }}" maxlength="100">
        <button class="users-button primary">{{ ui('অনুসন্ধান') }}</button><a class="users-button" href="{{ route('admin.user-roles.index') }}">{{ ui('রিসেট') }}</a>
    </form>
    <section class="panel access-panel">
        <h2><i class="fa-solid fa-users-gear"></i> {{ ui('ব্যবহারকারী ও ভূমিকা') }}</h2>
        <div class="table-responsive"><table class="users-table">
            <thead><tr><th>{{ ui('ব্যবহারকারী') }}</th><th>{{ ui('ইমেইল') }}</th><th>{{ ui('বর্তমান ভূমিকা') }}</th><th>{{ ui('ভূমিকা নির্ধারণ') }}</th></tr></thead>
            <tbody>@forelse($users as $user)
                <tr><td><strong>{{ $user->name }}</strong></td><td>{{ $user->email }}</td><td><div class="access-tags">@forelse($user->roles as $role)<span class="user-tag">{{ $role->name }}</span>@empty<span class="access-muted">{{ ui('ভূমিকা নেই') }}</span>@endforelse</div></td>
                    <td>@if(auth()->id() === $user->id && !auth()->user()->hasRole('superadmin'))
                        <span class="access-muted">{{ ui('নিজের ভূমিকা পরিবর্তন করা যাবে না।') }}</span>
                    @elseif($user->hasRole('superadmin') && !auth()->user()->hasRole('superadmin'))
                        <span class="access-muted">{{ ui('সিস্টেম অ্যাডমিন ভূমিকা সুরক্ষিত।') }}</span>
                    @else
                        <form method="POST" action="{{ route('admin.user-roles.update', $user) }}" class="access-assignment">
                            @csrf @method('PUT')
                            <fieldset><legend class="visually-hidden">{{ ui('Roles for') }} {{ $user->name }}</legend><div class="access-tags">
                            @foreach($roles as $role)
                                @if($role->name !== 'superadmin' || auth()->user()->hasRole('superadmin'))
                                    <label class="access-checkbox"><input type="checkbox" name="roles[]" value="{{ $role->name }}" @checked($user->roles->contains('id', $role->id))> {{ $role->name }}</label>
                                @endif
                            @endforeach
                            </div></fieldset>
                            <button class="users-button primary">{{ ui('বরাদ্দ সংরক্ষণ') }}</button>
                        </form>
                    @endif</td>
                </tr>
            @empty<tr><td colspan="4" class="users-empty">{{ ui('কোনো সংরক্ষিত ব্যবহারকারী পাওয়া যায়নি।') }}</td></tr>@endforelse</tbody>
        </table></div>
        <div class="access-pagination">{{ pagination_links($users) }}</div>
    </section>
</div>
@endsection




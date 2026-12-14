@extends('layouts.admin')
@section('title', ui('Role Management'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/users.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/access.css') }}">
@endpush
@section('content')
<div class="users-page access-page">
    <section class="hero users-hero">
        <div class="breadcrumbs"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a> {{ ui('/ User, Role & Permission') }} <span>❯</span> {{ ui('Role Management') }}</div>
        <div class="hero-text"><i class="fa-solid fa-user-gear"></i><div><h1>{{ ui('Role Management – ভূমিকা ব্যবস্থাপনা') }}</h1><p>{{ ui('ব্যবহারকারীর ভূমিকা তৈরি, সম্পাদনা ও অনুমতি নির্ধারণ করুন।') }}</p></div></div>
        <div class="hero-art"><div class="hero-building"><i class="fa-solid fa-landmark"></i><span>{{ ui('SKO') }}</span></div></div>
    </section>
    <div class="access-toolbar">
        <form method="GET" action="{{ route('admin.roles.index') }}" class="access-search"><input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
            <input name="search" value="{{ $search }}" placeholder="{{ ui('ভূমিকার নাম অনুসন্ধান...') }}" aria-label="{{ ui('Search roles') }}" maxlength="100">
            <button class="users-button primary"><i class="fa-solid fa-magnifying-glass"></i> {{ ui('অনুসন্ধান') }}</button>
            <a class="users-button" href="{{ route('admin.roles.index') }}">{{ ui('রিসেট') }}</a>
        </form>
        <span class="user-tag">{{ ui('মোট ভূমিকা:') }} {{ $roles->total() }}</span>
        @can('roles.create')<a class="users-button success" href="{{ route('admin.roles.create') }}"><i class="fa-solid fa-plus"></i> {{ ui('নতুন ভূমিকা') }}</a>@endcan
    </div>
<section class="panel access-panel">
            <h2><i class="fa-solid fa-users-gear"></i> {{ ui('ভূমিকার তালিকা (Role List)') }}</h2>
            <div class="table-responsive"><table class="users-table">
                <thead><tr><th>#</th><th>{{ ui('ভূমিকার নাম') }}</th><th>{{ ui('অনুমতি') }}</th><th>{{ ui('ব্যবহারকারী') }}</th><th>{{ ui('কার্যক্রম') }}</th></tr></thead>
                <tbody>
                @forelse($roles as $role)
                    <tr><td>{{ $roles->firstItem() + $loop->index }}</td><td><strong>{{ $role->name }}</strong><small class="access-muted">{{ ui('Guard:') }} {{ $role->guard_name }}</small></td>
                        <td><div class="access-tags">@forelse($role->permissions as $permission)<span class="user-tag">{{ $permission->name }}</span>@empty<span class="access-muted">{{ ui('অনুমতি নেই') }}</span>@endforelse</div></td>
                        <td>{{ $role->users_count }} {{ ui('জন') }}</td>
                        <td>@if($role->name !== 'superadmin' || auth()->user()->hasRole('superadmin'))
                            <div class="access-row-actions">@can('roles.edit')<a class="users-button" href="{{ route('admin.roles.edit', $role) }}" aria-label="Edit {{ $role->name }}"><i class="fa-regular fa-pen-to-square"></i></a>@endcan
                            @if($role->name !== 'superadmin')@can('roles.delete')<form method="POST" action="{{ route('admin.roles.destroy', $role) }}" data-confirm="এই ভূমিকা মুছে ফেলবেন?">@csrf @method('DELETE')<button class="users-button danger" @disabled($role->users_count > 0) aria-label="Delete {{ $role->name }}"><i class="fa-regular fa-trash-can"></i></button></form>@endcan
@endif</div>
                        @else<span class="user-tag central"><i class="fa-solid fa-lock"></i> {{ ui('সুরক্ষিত') }}</span>@endif</td>
                    </tr>
                @empty<tr><td colspan="5" class="users-empty">{{ ui('কোনো ভূমিকা পাওয়া যায়নি।') }}</td></tr>@endforelse
                </tbody>
            </table></div>
            <div class="access-pagination">{{ pagination_links($roles) }}</div>
        </section>
</div>
@endsection
@push('scripts')<script src="{{ asset('assets/admin/access.js') }}" defer></script>@endpush




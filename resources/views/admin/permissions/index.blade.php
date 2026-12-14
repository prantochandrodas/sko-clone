@extends('layouts.admin')
@section('title', ui('Permission Management'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/users.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/access.css') }}">
@endpush
@section('content')
<div class="users-page access-page">
    <section class="hero users-hero">
        <div class="breadcrumbs"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i></a> {{ ui('/ User, Role & Permission') }} <span>❯</span> {{ ui('Permission Management') }}</div>
        <div class="hero-text"><i class="fa-solid fa-shield-halved"></i><div><h1>{{ ui('Permission Management – অনুমতি ব্যবস্থাপনা') }}</h1><p>{{ ui('অ্যাডমিন কার্যক্রমের অনুমতি দেখুন এবং ভূমিকা অনুযায়ী বরাদ্দ করুন।') }}</p></div></div>
        <div class="hero-art"><div class="hero-building"><i class="fa-solid fa-landmark"></i><span>{{ ui('SKO') }}</span></div></div>
    </section>

    @can('permissions.view')
        <div class="access-toolbar">
            <form method="GET" action="{{ route('admin.permissions.index') }}" class="access-search"><input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
                <input name="search" value="{{ $search }}" placeholder="{{ ui('অনুমতির নাম, গ্রুপ বা বিবরণ অনুসন্ধান...') }}" aria-label="{{ ui('Search permissions') }}" maxlength="100">
                <button class="users-button primary"><i class="fa-solid fa-magnifying-glass"></i> {{ ui('অনুসন্ধান') }}</button>
                <a class="users-button" href="{{ route('admin.permissions.index') }}">{{ ui('রিসেট') }}</a>
            </form>
            <span class="user-tag">{{ ui('মোট অনুমতি:') }} {{ $permissions->total() }}</span>
            @can('roles.view')<a class="users-button" href="{{ route('admin.roles.index') }}">{{ ui('Role অনুযায়ী অনুমতি') }}</a>@endcan
        </div>
    @endcan

    <div @class(['access-workspace' => $editingPermission && auth()->user()->can('permissions.view')])>
        @can('permissions.view')
            <section class="panel access-panel">
                <h2><i class="fa-solid fa-list-check"></i> {{ ui('Permission তালিকা') }}</h2>
                <div class="table-responsive"><table class="users-table">
                    <thead><tr><th>#</th><th>{{ ui('Permission Key') }}</th><th>{{ ui('নাম ও বিবরণ (বাংলা)') }}</th><th>{{ ui('গ্রুপ') }}</th><th>{{ ui('Role-এ বরাদ্দ') }}</th><th>{{ ui('কার্যক্রম') }}</th></tr></thead>
                    <tbody>@forelse($permissions as $permission)
                        <tr><td>{{ $permissions->firstItem() + $loop->index }}</td><td><span class="user-tag central">{{ $permission->name }}</span></td>
                            <td><strong>{{ ui($permission->name_bn ?: 'কাস্টম অনুমতি') }}</strong><small class="access-muted">{{ ui($permission->details_bn ?? '') }}</small></td><td>{{ ui($permission->group_name ?: 'অন্যান্য') }}</td><td>{{ $permission->roles_count }}</td>
                            <td>@if(!(bool) $permission->is_system)
                                <div class="access-row-actions">
                                    @can('permissions.edit')<a class="users-button" href="{{ route('admin.permissions.edit', $permission) }}" aria-label="Edit {{ $permission->name }}"><i class="fa-regular fa-pen-to-square"></i></a>@endcan
                                    @can('permissions.delete')
                                        <form method="POST" action="{{ route('admin.permissions.destroy', $permission) }}" data-confirm="এই অনুমতি মুছে ফেলবেন?">@csrf @method('DELETE')<button class="users-button danger" @disabled($permission->roles_count > 0) aria-label="Delete {{ $permission->name }}"><i class="fa-regular fa-trash-can"></i></button></form>
                                    @endcan
                                </div>
                            @else<span class="user-tag"><i class="fa-solid fa-lock"></i> {{ ui('সিস্টেম অনুমতি') }}</span>@endif</td>
                        </tr>
                    @empty<tr><td colspan="6" class="users-empty">{{ ui('কোনো অনুমতি পাওয়া যায়নি।') }}</td></tr>@endforelse</tbody>
                </table></div>
                <div class="access-pagination">{{ pagination_links($permissions) }}</div>
            </section>
        @endcan

        @if($editingPermission)
            @can('permissions.edit')
                <section class="panel access-panel">
                    <h2><i class="fa-solid fa-key"></i> {{ ui('অনুমতি সম্পাদনা') }}</h2>
                    <form method="POST" action="{{ route('admin.permissions.update', $editingPermission) }}" class="access-form">
                        @csrf @method('PUT')
                        <label for="permissionName">{{ ui('Permission Key') }} <em>*</em><input id="permissionName" name="name" value="{{ old('name', $editingPermission->name) }}" required maxlength="100"></label>
                        <label for="permissionGroup">{{ ui('গ্রুপ (বাংলা)') }}<input id="permissionGroup" name="group_name" value="{{ old('group_name', $editingPermission->group_name) }}" maxlength="150"></label>
                        <label for="permissionNameBn">{{ ui('অনুমতির নাম (বাংলা)') }}<input id="permissionNameBn" name="name_bn" value="{{ old('name_bn', $editingPermission->name_bn) }}" maxlength="150"></label>
                        <label for="permissionDetailsBn">{{ ui('বিবরণ (বাংলা)') }}<textarea id="permissionDetailsBn" class="form-control" name="details_bn" maxlength="2000" rows="4">{{ old('details_bn', $editingPermission->details_bn) }}</textarea></label>
                        <div class="access-row-actions">@can('permissions.view')<a class="users-button" href="{{ route('admin.permissions.index') }}">{{ ui('বাতিল') }}</a>@endcan<button class="users-button primary"><i class="fa-regular fa-floppy-disk"></i> {{ ui('সংরক্ষণ') }}</button></div>
                    </form>
                </section>
            @endcan
        @endif
    </div>
</div>
@endsection
@push('scripts')<script src="{{ asset('assets/admin/access.js') }}" defer></script>@endpush

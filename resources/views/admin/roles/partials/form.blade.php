@php
    $selectedPermissions = (array) old('permissions', session()->hasOldInput() ? [] : ($role?->permissions->pluck('name')->all() ?? []));
    $permissionGroups = $permissions->groupBy(fn ($permission) => $permission->group_name ?: 'অন্যান্য');
    $selectedCount = $permissions->whereIn('name', $selectedPermissions)->count();
@endphp

<form id="roleForm" method="POST" action="{{ $role ? route('admin.roles.update', $role) : route('admin.roles.store') }}" class="role-editor">
    @csrf
    @if($role) @method('PUT') @endif

    <div class="role-editor-main">
        <section class="panel access-panel role-information">
            <h2><span class="role-section-number">১</span> {{ ui('ভূমিকার তথ্য') }} <small>{{ ui('Basic information') }}</small></h2>
            <div class="role-name-field">
                <label for="roleName">{{ ui('ভূমিকার নাম') }} <span aria-hidden="true">*</span></label>
                <input id="roleName" name="name" value="{{ old('name', $role?->name) }}" required maxlength="100" placeholder="{{ ui('যেমন: Membership Manager') }}" aria-describedby="roleNameHelp @error('name') roleNameError @enderror" @error('name') aria-invalid="true" @enderror>
                <small id="roleNameHelp">{{ ui('কাজ ও দায়িত্ব অনুযায়ী একটি সহজে চেনা যায় এমন নাম দিন।') }}</small>
                @error('name')<p id="roleNameError" class="role-field-error">{{ $message }}</p>@enderror
            </div>
        </section>

        <section class="panel access-panel role-permissions">
            <h2><span class="role-section-number">২</span> {{ ui('অনুমতি নির্ধারণ') }} <small>{{ ui('Permissions') }}</small></h2>
            <div class="role-permission-intro">
                <div><h3>{{ ui('এই ভূমিকা কী কী করতে পারবে?') }}</h3><p>{{ ui('গ্রুপ অনুযায়ী প্রয়োজনীয় অনুমতিগুলো নির্বাচন করুন।') }}</p></div>
                <span class="role-total-badge">{{ $permissions->count() }} {{ ui('টি অনুমতি') }}</span>
            </div>
            <div class="role-permission-tools" data-role-tools hidden>
                <div class="role-permission-search"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><input id="rolePermissionSearch" type="search" placeholder="{{ ui('অনুমতির নাম খুঁজুন...') }}" aria-label="{{ ui('Search permissions') }}"></div>
                <button type="button" class="users-button" id="selectAllPermissions"><i class="fa-solid fa-check-double"></i> {{ ui('সব নির্বাচন') }}</button>
                <button type="button" class="users-button" id="clearAllPermissions">{{ ui('নির্বাচন সরান') }}</button>
            </div>
            @error('permissions')<p class="role-field-error">{{ $message }}</p>@enderror
            @error('permissions.*')<p class="role-field-error">{{ $message }}</p>@enderror

            <div class="role-permission-groups">
                @forelse($permissionGroups as $groupName => $groupPermissions)
                    <fieldset class="role-permission-group" data-role-group data-group-name="{{ ui($groupName) }}">
                        <legend class="visually-hidden">{{ ui($groupName) }}</legend>
                        <div class="role-group-heading">
                            <div><span class="role-group-icon"><i class="fa-solid fa-layer-group" aria-hidden="true"></i></span><h4>{{ ui($groupName) }}</h4><span class="role-group-count" data-group-count>{{ $groupPermissions->whereIn('name', $selectedPermissions)->count() }} / {{ $groupPermissions->count() }}</span></div>
                            <label class="role-group-select" data-role-tools hidden><input type="checkbox" data-group-toggle aria-label="{{ ui($groupName) }} গ্রুপের সব অনুমতি নির্বাচন করুন"> {{ ui('সব') }}</label>
                        </div>
                        <div class="role-group-options">
                            @foreach($groupPermissions as $permission)
                                <label class="role-permission-option" data-permission-key="{{ $permission->name }}">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->name }}" @checked(in_array($permission->name, $selectedPermissions, true)) data-role-permission>
                                    <span><strong>{{ ui($permission->name_bn ?: $permission->name) }}</strong></span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                @empty
                    <div class="role-no-permissions"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i><h3>{{ ui('এখনো কোনো অনুমতি নেই') }}</h3><p>{{ ui('অনুমতি যোগ করার পর এই ভূমিকার জন্য নির্বাচন করতে পারবেন।') }}</p>@can('permissions.view')<a class="users-button" href="{{ route('admin.permissions.index') }}">{{ ui('অনুমতি ব্যবস্থাপনা') }}</a>@endcan</div>
                @endforelse
            </div>
            <p id="rolePermissionEmpty" class="role-no-results" role="status" hidden>{{ ui('কোনো অনুমতি পাওয়া যায়নি। অন্য শব্দ দিয়ে খুঁজুন।') }}</p>
        </section>
    </div>

    <aside class="role-editor-sidebar">
        <section class="panel access-panel role-summary">
            <div class="role-summary-icon"><i class="fa-solid fa-user-shield" aria-hidden="true"></i></div>
            <span class="role-summary-eyebrow">{{ $role ? 'ভূমিকা সম্পাদনা' : 'নতুন ভূমিকা' }}</span>
            <h3 id="roleNamePreview">{{ old('name', $role?->name) ?: 'ভূমিকার নাম' }}</h3>
            <p>{{ ui('নির্বাচিত অনুমতির সারসংক্ষেপ') }}</p>
            <div class="role-summary-stats">
                <div><strong id="roleSelectedCount" aria-live="polite">{{ $selectedCount }}</strong><span>{{ ui('নির্বাচিত অনুমতি') }}</span></div>
                <div><strong>{{ $permissions->count() }}</strong><span>{{ ui('মোট অনুমতি') }}</span></div>
            </div>
            <label class="visually-hidden" for="rolePermissionProgress">{{ ui('Selected permissions') }}</label>
            <progress id="rolePermissionProgress" value="{{ $selectedCount }}" max="{{ max(1, $permissions->count()) }}"></progress>
            @if($role)
                <div class="role-impact"><i class="fa-solid fa-users" aria-hidden="true"></i><span>{{ ui('এই ভূমিকা ব্যবহার করছেন') }} <strong>{{ $role->users_count }} {{ ui('জন') }}</strong> {{ ui('পরিবর্তন সংরক্ষণ করলে তাঁদের অনুমতি হালনাগাদ হবে') }}</span></div>
            @endif
            <button class="users-button primary role-save-button" type="submit"><i class="fa-regular fa-floppy-disk"></i> {{ $role ? 'পরিবর্তন সংরক্ষণ' : 'ভূমিকা তৈরি করুন' }}</button>
            <a class="users-button role-cancel-button" href="{{ route('admin.roles.index') }}">{{ ui('বাতিল করুন') }}</a>
        </section>
        <div class="role-guidance"><i class="fa-regular fa-lightbulb" aria-hidden="true"></i><div><strong>{{ ui('প্রয়োজন অনুযায়ী অনুমতি দিন') }}</strong><p>{{ ui('দায়িত্ব পালনের জন্য যতটুকু দরকার, শুধু সেই অনুমতিগুলো নির্বাচন করুন।') }}</p></div></div>
    </aside>
</form>



@push('styles')
<link rel="stylesheet" href="{{ asset('assets/admin/users.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/user-create.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/user-access.css') }}">
@endpush
@section('content')
@php
    $roleNames = old('roles', $user->roles->pluck('name')->all());
    $roleNames = is_array($roleNames) ? $roleNames : [];
    $selectionIds = [];
    foreach ($accessGroups as $group => $configuration) {
        $selectionIds[$group] = $configuration['selected'];
    }
    $accessScope = old('access_scope', $user->hasRole('superadmin') || $user->access_scope !== 'selected' ? 'all' : 'selected');
@endphp
<div class="users-page create-user-page" data-no-translate>
<section class="hero users-hero"><div class="breadcrumbs"><a href="{{ route('admin.users.index') }}">{{ ui('User List') }}</a> / {{ ui($user->exists ? 'Edit User' : 'Create User') }}</div><div class="hero-text"><i class="fa-solid fa-user-shield"></i><div><h1>{{ ui($user->exists ? 'Edit User' : 'Create User') }}</h1><p>{{ ui('Manage profile, account, roles and record access') }}</p></div></div></section>
<nav class="user-form-nav" aria-label="{{ ui('User form sections') }}"><a href="#user-profile">{{ ui('Basic Information') }}</a><a href="#user-access">{{ ui('Organization & Unit') }}</a><a href="#user-roles">{{ ui('Roles') }}</a></nav>
<form data-unit-url="{{ route('admin.users.access-units') }}" id="createUserForm" method="POST" enctype="multipart/form-data" action="{{ $user->exists ? route('admin.users.update',$user) : route('admin.users.store') }}">
@csrf @if($user->exists) @method('PUT') @endif
<fieldset class="user-form-section" id="user-profile"><legend class="visually-hidden">{{ ui('Basic Information') }}</legend><div class="create-columns">
<section class="panel create-panel"><h2><i class="fa-solid fa-user-pen"></i> {{ ui('Basic Information') }}</h2><div class="create-fields">
@foreach(['name_bn'=>'Name (Bangla)','name'=>'Name (English)','email'=>'Email','username'=>'Username','phone'=>'Phone','designation'=>'Designation'] as $field=>$label)
<label>{{ ui($label) }} @if(in_array($field,['name','email','username']))<em>*</em>@endif<input name="{{ $field }}" type="{{ $field==='email' ? 'email' : 'text' }}" value="{{ old($field,$user->$field) }}" maxlength="{{ $field==='username' ? 50 : ($field==='phone' ? 20 : 150) }}" @required(in_array($field,['name','email','username'])) @error($field) aria-invalid="true" @enderror>@error($field)<small class="create-error">{{ $message }}</small>@enderror</label>
@endforeach
<label>{{ ui('Gender') }}<select name="gender"><option value="">{{ ui('Select') }}</option>@foreach(['male'=>'Male','female'=>'Female','other'=>'Other'] as $value=>$label)<option value="{{ $value }}" @selected(old('gender', ['পুরুষ'=>'male','নারী'=>'female','অন্যান্য'=>'other'][$user->gender] ?? $user->gender)===$value)>{{ ui($label) }}</option>@endforeach</select></label>
<label>{{ ui('Birth date') }}<input type="date" name="birth_date" max="{{ system_now()->toDateString() }}" value="{{ old('birth_date',$user->birth_date?->format('Y-m-d')) }}"></label>
<label>{{ ui('Blood group') }}<select name="blood_group"><option value="">{{ ui('Select') }}</option>@foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $blood)<option value="{{ $blood }}" @selected(old('blood_group',$user->blood_group)===$blood)>{{ $blood }}</option>@endforeach</select></label>
<label>{{ ui('NID') }}<input name="nid" inputmode="numeric" value="{{ old('nid',$user->nid) }}" maxlength="17"></label>
<label class="full-width">{{ ui('Address') }}<textarea name="address" rows="3" maxlength="2000">{{ old('address',$user->address) }}</textarea></label>
</div></section>
<div class="create-side"><section class="panel create-panel"><h2>{{ ui('Account settings') }}</h2><div class="create-fields">
<label class="full-width">{{ ui('Password') }} @unless($user->exists)<em>*</em>@endunless<input id="password" type="password" name="password" minlength="5" autocomplete="new-password" @required(!$user->exists)>@if($user->exists)<small>{{ ui('Leave blank to keep the current password') }}</small>@endif</label>
<label class="full-width">{{ ui('Confirm password') }}<input id="passwordConfirmation" type="password" name="password_confirmation" autocomplete="new-password" @required(!$user->exists)></label>
<label class="full-width">{{ ui('Status') }}<select name="status">@foreach(['active','pending','inactive','suspended'] as $status)<option value="{{ $status }}" @selected(old('status',$user->status)===$status)>{{ ui(ucfirst($status)) }}</option>@endforeach</select></label>
<label class="user-access-check full-width"><input type="checkbox" name="change_password" value="1" @checked(old('change_password',$user->change_password))> {{ ui('Require password change') }}</label>
</div></section><section class="panel create-panel"><h2>{{ ui('Profile photo') }}</h2><div class="user-photo-preview">@if($user->photo_path)<img src="{{ asset($user->photo_path) }}" alt="{{ ui('Profile photo') }}" id="photoPreview">@else<img alt="{{ ui('Profile photo') }}" id="photoPreview" hidden>@endif</div><input type="file" name="photo" id="photo" accept="image/jpeg,image/png,image/webp"><small>{{ ui('Maximum photo size: :size MB', ['size'=>system_number(2)]) }}</small>@if($user->photo_path)<label class="user-access-check"><input type="checkbox" name="remove_photo" value="1">{{ ui('Remove photo') }}</label>@endif</section></div>
</div></fieldset>
<fieldset class="user-form-section" id="user-access"><legend class="visually-hidden">{{ ui('Organization & Unit') }}</legend>
<section class="panel create-panel"><h2><i class="fa-solid fa-sitemap"></i> সংগঠন ও কমিটির প্রবেশাধিকার</h2>
<p>ব্যবহারকারী শুধু নির্বাচিত কমিটির সদস্য আবেদন করতে পারবেন।</p>
@if($canAssign)
<div class="user-access-options"><label><input type="radio" name="access_scope" value="all" @checked($accessScope==='all')> সকল সংগঠন ও কমিটি</label><label><input type="radio" name="access_scope" value="selected" @checked($accessScope==='selected')> {{ ui('Selected access') }}</label></div>
<p class="user-access-hint">সংগঠন নির্বাচন করলে শুধু সেই সংগঠনের কমিটি দেখাবে। “সব নির্বাচন” দিলে ওই স্তরের দেখানো সব কমিটি নির্বাচিত হবে।</p>
<div class="user-access-grid" id="scopeAssignments">
@foreach($accessGroups as $group=>$configuration)
@php
    $field = $configuration['field'];
    $items = $configuration['items'];
    $selectedIds = $selectionIds[$group];
@endphp
<section class="user-access-picker" data-picker="{{ $group }}" data-field="{{ $field }}"><h3>{{ $group==='organizations' ? ui($configuration['label']) : $configuration['label'].' কমিটি' }} <span data-selection-count>0</span></h3>
@if($group==='organizations')<label class="user-picker-mode">{{ ui('Selection mode') }}<select name="selection_modes[{{ $group }}]" data-selection-mode><option value="single" @selected(old('selection_modes.'.$group,count($selectedIds)>1?'multiple':'single')==='single')>{{ ui('Single selection') }}</option><option value="multiple" @selected(old('selection_modes.'.$group,count($selectedIds)>1?'multiple':'single')==='multiple')>{{ ui('Multiple selections') }}</option></select></label>@endif
<label class="user-picker-select-all"><input type="checkbox" data-select-all> {{ ui('Select all') }}</label>
<input type="search" data-picker-search placeholder="{{ ui('Search name or code') }}" aria-label="{{ ui('Search').' '.ui($configuration['label']) }}">
<div class="user-access-list" data-options>
@if($group==='organizations')
@include('admin.users.options', ['emptyMessage' => 'No records found'])
@else
@forelse($items as $committee)
<label class="user-access-item" data-item data-organization-id="{{ $committee->organization_id }}"><input type="checkbox" name="committee_ids[]" value="{{ $committee->id }}" @checked(in_array($committee->id, $selectedIds, true))><span><b>{{ $committee->displayNameWithOrganization() }}</b></span></label>
@empty
<p class="user-picker-empty">কোনো কমিটি নেই</p>
@endforelse
@endif
</div></section>
@endforeach
</div>
@else<p>{{ ui('You do not have permission to change roles or access assignments') }}</p>@endif
</section></fieldset>
<fieldset class="user-form-section" id="user-roles"><legend class="visually-hidden">{{ ui('Roles') }}</legend><section class="panel create-panel"><h2><i class="fa-solid fa-shield-halved"></i> {{ ui('Roles') }}</h2>
@if($canAssign)<div class="user-role-grid">@foreach($roles as $role)<label class="user-role-card"><input type="checkbox" name="roles[]" value="{{ $role->name }}" data-role @checked(in_array($role->name,$roleNames,true))><span><b>{{ $role->name }}</b><small>{{ system_number($role->permissions->count()) }} {{ ui('Permissions') }}</small></span></label>@endforeach</div>
<p id="superadminAccessNotice" class="user-access-hint" hidden>{{ ui('Superadmin has all permissions and unrestricted record access') }}</p>
@else<p>{{ ui('You do not have permission to change roles or access assignments') }}</p>@endif
</section></fieldset>
<div class="create-footer"><a class="users-button" href="{{ route('admin.users.index') }}">{{ ui('Cancel') }}</a><button type="submit" class="users-button success" id="saveUser">{{ ui($user->exists ? 'Save changes' : 'Create User') }}</button></div>
</form></div>
@endsection
@push('scripts')<script src="{{ asset('assets/admin/user-create.js') }}?v={{ filemtime(public_path('assets/admin/user-create.js')) }}"></script>@endpush

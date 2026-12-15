@php($persistedEdit = isset($member))
@php($editing = $persistedEdit || $screen === 'person-edit')
@if ($editing)
    <nav class="md-tabs">
        @foreach (['basic' => 'Basic information', 'identity' => 'Identity & contact', 'address' => 'Address', 'education' => 'Education', 'profession' => 'Profession'] as $anchor => $label)
            <a href="#person-{{ $anchor }}">{{ ui($label) }}</a>
        @endforeach
        {{-- <a href="{{ $persistedEdit ? '#member-memberships' : route('admin.memberships.show', $selected['id']) }}">
            {{ ui('Organization memberships') }}</a> --}}<a
            href="{{ route($persistedEdit ? 'admin.members.show' : 'admin.member.show', $selected['id']) }}">{{ ui('Profile overview') }}</a>
    </nav>
@endif
<div class="md-form-layout">
    <form method="POST" enctype="multipart/form-data"
        action="{{ $persistedEdit ? route('admin.members.update', $member) : ($editing ? route('admin.member-design.' . $screen . '.preview') : route('admin.member.store')) }}"
        class="md-person-form">@csrf @if ($persistedEdit)
            @method('PUT')
        @endif
        <input type="hidden" name="operation" value="save">
        <section class="md-panel" id="person-basic">
            <h2><i class="fa-solid fa-user"></i>{{ ui('Basic information') }}</h2>
            <div class="md-form-grid">
                @include('admin.membership-design.field', [
                    'label' => 'Name (Bangla)',
                    'name' => 'name_bn',
                    'value' => $editing ? $selected['name_bn'] : '',
                    'required' => true,
                ])
                @include('admin.membership-design.field', [
                    'label' => 'Name (English)',
                    'name' => 'name_en',
                    'value' => $editing ? $selected['name_en'] : '',
                    'required' => true,
                ])
                <label class="md-field">{{ ui('Gender') }}<select name="gender">
                        <option value="">{{ ui('Select') }}</option>
                        @foreach (['male' => 'Male', 'female' => 'Female', 'other' => 'Other'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('gender', $editing ? $selected['gender'] : 'male') === $value)>{{ ui($label) }}
                            </option>
                        @endforeach
                    </select>
                </label>
                @include('admin.membership-design.field', [
                    'label' => 'Birth date',
                    'name' => 'birth_date',
                    'type' => 'date',
                    'value' => $editing ? $selected['birth_date'] : '',
                ])
                <label class="md-field">{{ ui('Blood group') }}<select name="blood_group">
                        <option value="">{{ ui('Select') }}</option>
                        @foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $blood)
                            <option value="{{ $blood }}" @selected(old('blood_group', $editing ? $selected['blood_group'] : '') === $blood)>{{ $blood }}
                            </option>
                        @endforeach
                    </select>
                </label>
                @include('admin.membership-design.field', [
                    'label' => 'Father name',
                    'name' => 'father_name',
                    'value' => $editing ? $selected['father_name'] ?? '' : '',
                ])
                @include('admin.membership-design.field', [
                    'label' => 'Mother name',
                    'name' => 'mother_name',
                    'value' => $editing ? $selected['mother_name'] ?? '' : '',
                ])
                <label class="md-field">{{ ui('Profile photo') }}<input type="file" name="photo"
                        accept="image/jpeg,image/png,image/webp"><small>{{ ui('JPG, PNG or WebP') }} &middot;
                        {{ system_number(2) }} MB</small>
                    @if ($persistedEdit && $member->photo_path)
                        <small>{{ ui('Leave blank to keep the existing file') }}</small>
                    @endif @error('photo')
                    <small class="md-error">{{ $message }}</small>
                @enderror
            </label>
        </div>
    </section>
    @if ($persistedEdit)
        <section class="md-panel">
            <h2>{{ ui('Member status') }}</h2><label class="md-field">{{ ui('Status') }}<select name="status">
                    @foreach (\App\Models\Member::STATUSES as $status)
                        <option value="{{ $status }}" @selected(old('status', $member->status) === $status)>
                            {{ ui(ucfirst($status)) }}</option>
                    @endforeach
                </select>
                @error('status')
                    <small class="md-error">{{ $message }}</small>
                @enderror
            </label>
        </section>
    @endif
    <section class="md-panel" id="person-identity">
        <h2><i class="fa-solid fa-id-card"></i>{{ ui('Identity & contact') }}</h2>
        <div class="md-form-grid">
            @foreach (['nid' => ['National ID', 17], 'phone' => ['Phone', 20], 'whatsapp' => ['WhatsApp number', 20], 'email' => ['Email', 255]] as $field => [$label, $maxLength])
                @include('admin.membership-design.field', [
                    'label' => $label,
                    'name' => $field,
                    'type' => $field === 'email' ? 'email' : 'text',
                    'value' => $editing ? $selected[$field] ?? '' : '',
                    'required' => false,
                    'max' => $maxLength,
                ])
            @endforeach
            <label class="md-field">{{ ui('NID softcopy') }} <small>({{ ui('Optional') }})</small>
                <input type="file" name="nid_softcopy" accept="application/pdf,image/jpeg,image/png">
                <small>PDF / JPG / PNG &middot; {{ system_number(10) }} MB</small>
                @if ($persistedEdit && $member->nid_softcopy_path)
                    <a href="{{ asset($member->nid_softcopy_path) }}" target="_blank"
                        rel="noopener">{{ ui('View current file') }}</a><small>{{ ui('Leave blank to keep the existing file') }}</small>
                @endif
                @error('nid_softcopy')
                    <small class="md-error">{{ $message }}</small>
                @enderror
            </label>
        </div>
    </section>
    <section class="md-panel" id="person-address">
        <h2><i class="fa-solid fa-location-dot"></i>{{ ui('Address') }}</h2>
        <h3 class="md-sub-heading">{{ ui('বর্তমান ঠিকানা') }}</h3>
        <div class="md-form-grid">
            @include('admin.membership-design.field', [
                'label' => 'ওয়ার্ড / গ্রাম',
                'name' => 'present_village',
                'type' => 'text',
                'value' => $editing ? $selected['present_village'] ?? '' : '',
                'required' => false,
            ])
            @include('admin.membership-design.field', [
                'label' => 'ডাকঘর',
                'name' => 'present_post_office',
                'type' => 'text',
                'value' => $editing ? $selected['present_post_office'] ?? '' : '',
                'required' => false,
            ])
            @foreach (['division' => 'Division', 'district' => 'District', 'upazila' => 'Upazila', 'metropolitan' => 'Metropolitan'] as $areaType => $areaLabel)
                <label class="md-field" for="member-{{ $areaType }}">{{ ui($areaLabel) }}
                    <select id="member-{{ $areaType }}" name="{{ $areaType }}_id">
                        <option value="">{{ ui('Select') }}</option>
                        @foreach ($geographicAreas->get($areaType, collect()) as $area)
                            <option value="{{ $area->id }}" data-parent-id="{{ $area->parent_id }}"
                                @selected((string) old($areaType . '_id', $persistedEdit ? $selected[$areaType . '_id'] ?? '' : null) === (string) $area->id)>{{ $area->displayName() }}</option>
                        @endforeach
                    </select>
                    @error($areaType . '_id')
                        <small class="md-error">{{ $message }}</small>
                    @enderror
                </label>
            @endforeach
            <label class="md-field md-wide">{{ ui('Present address') }}
                <textarea name="address" rows="2" maxlength="1000">{{ old('address', $editing ? $selected['address'] : '') }}</textarea>
            </label>
        </div>
        <h3 class="md-sub-heading">{{ ui('স্থায়ী ঠিকানা') }}</h3>
        <label class="md-checkbox-inline"><input type="checkbox" id="member-same-as-current" name="same_as_current"
                value="1" @checked(old('same_as_current'))> {{ ui('Same as current address') }}</label>
        <div class="md-form-grid">
            @include('admin.membership-design.field', [
                'label' => 'ওয়ার্ড / গ্রাম',
                'name' => 'permanent_village',
                'type' => 'text',
                'value' => $editing ? $selected['permanent_village'] ?? '' : '',
                'required' => false,
            ])
            @include('admin.membership-design.field', [
                'label' => 'ডাকঘর',
                'name' => 'permanent_post_office',
                'type' => 'text',
                'value' => $editing ? $selected['permanent_post_office'] ?? '' : '',
                'required' => false,
            ])
            @foreach (['division' => 'Division', 'district' => 'District', 'upazila' => 'Upazila', 'metropolitan' => 'Metropolitan'] as $areaType => $areaLabel)
                <label class="md-field" for="member-permanent-{{ $areaType }}">{{ ui($areaLabel) }}
                    <select id="member-permanent-{{ $areaType }}" name="permanent_{{ $areaType }}_id">
                        <option value="">{{ ui('Select') }}</option>
                        @foreach ($geographicAreas->get($areaType, collect()) as $area)
                            <option value="{{ $area->id }}" data-parent-id="{{ $area->parent_id }}"
                                @selected((string) old('permanent_' . $areaType . '_id', $persistedEdit ? $selected['permanent_' . $areaType . '_id'] ?? '' : null) === (string) $area->id)>{{ $area->displayName() }}</option>
                        @endforeach
                    </select>
                    @error('permanent_' . $areaType . '_id')
                        <small class="md-error">{{ $message }}</small>
                    @enderror
                </label>
            @endforeach
            <label class="md-field md-wide">{{ ui('Permanent address') }}
                <textarea name="permanent_address" rows="2" maxlength="1000">{{ old('permanent_address', $editing ? $selected['permanent_address'] ?? '' : '') }}</textarea>
            </label>
        </div>
    </section>
    <section class="md-panel" id="person-education">
        <h2><i class="fa-solid fa-graduation-cap"></i>{{ ui('Education') }}</h2>
        <div class="md-form-grid">
            @include('admin.membership-design.field', [
                'label' => 'Highest qualification',
                'name' => 'qualification',
                'type' => 'text',
                'value' => $editing ? $selected['qualification'] ?? '' : '',
                'required' => false,
            ])
            @include('admin.membership-design.field', [
                'label' => 'Institution',
                'name' => 'institution',
                'type' => 'text',
                'value' => $editing ? $selected['institution'] ?? '' : '',
                'required' => false,
            ])
        </div>
    </section>
    <section class="md-panel" id="person-profession">
        <h2><i class="fa-solid fa-briefcase"></i>{{ ui('Profession') }}</h2>
        <div class="md-form-grid">
            <label class="md-field" for="member-profession">{{ ui('Profession') }}
                <select id="member-profession" name="profession_id">
                    <option value="">{{ ui('Select') }}</option>
                    @foreach ($professions as $profession)
                        <option value="{{ $profession->id }}" @selected((string) old('profession_id', $persistedEdit ? $member->profession_id : ($editing ? $professions->firstWhere('name_en', 'Teacher')?->id : '')) === (string) $profession->id)>
                            {{ $profession->displayName() }}</option>
                    @endforeach
                </select>
                @error('profession_id')
                    <small class="md-error">{{ $message }}</small>
                @enderror
            </label>
            <label class="md-field" for="member-designation">{{ ui('Designation') }}
                <select id="member-designation" name="designation_id">
                    <option value="">{{ ui('Select') }}</option>
                    @foreach ($designations as $designation)
                        <option value="{{ $designation->id }}" @selected((string) old('designation_id', $persistedEdit ? $member->designation_id : ($editing ? $designations->firstWhere('name_en', 'Professor')?->id : '')) === (string) $designation->id)>
                            {{ $designation->displayName() }}</option>
                    @endforeach
                </select>
                @error('designation_id')
                    <small class="md-error">{{ $message }}</small>
                @enderror
            </label>
            @include('admin.membership-design.field', [
                'label' => 'Workplace',
                'name' => 'workplace',
                'type' => 'text',
                'value' => $editing ? $selected['workplace'] ?? '' : '',
                'required' => false,
            ])
            @include('admin.membership-design.field', [
                'label' => 'Work Experience',
                'name' => 'work_experience',
                'type' => 'text',
                'value' => $editing ? $selected['work_experience'] ?? '' : '',
                'required' => false,
            ])
            @include('admin.membership-design.field', [
                'label' => 'ইনডেক্স নম্বর',
                'name' => 'index_number',
                'type' => 'text',
                'value' => $editing ? $selected['index_number'] ?? '' : '',
                'required' => false,
                'max' => 50,
            ])
            <label class="md-field" for="member-job-status">{{ ui('চাকরির অবস্থা') }}
                <select id="member-job-status" name="job_status">
                    <option value="">{{ ui('Select') }}</option>
                    @foreach (['working' => 'চাকুরিরত', 'retired' => 'অবসরপ্রাপ্ত'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('job_status', $editing ? $selected['job_status'] ?? '' : '') === $value)>{{ ui($label) }}
                        </option>
                    @endforeach
                </select>
                @error('job_status')
                    <small class="md-error">{{ $message }}</small>
                @enderror
            </label>
            @include('admin.membership-design.field', [
                'label' => 'সাংগঠনিক পদবী (বর্তমান)',
                'name' => 'current_organizational_post',
                'type' => 'text',
                'value' => $editing ? $selected['current_organizational_post'] ?? '' : '',
                'required' => false,
            ])
            @include('admin.membership-design.field', [
                'label' => 'সাংগঠনিক পদবী (পূর্বের)',
                'name' => 'previous_organizational_post',
                'type' => 'text',
                'value' => $editing ? $selected['previous_organizational_post'] ?? '' : '',
                'required' => false,
            ])
        </div>
    </section>
    @if (!$editing || $persistedEdit)
        {{-- @include('admin.members.membership-form') --}}
        <section class="md-panel" id="person-account">
            <h2><i class="fa-solid fa-lock"></i>{{ ui('Login account') }}</h2>
            <p class="md-muted">
                {{ $persistedEdit ? ui('Leave password blank to keep the existing password') : ui('Use your email or member code and password to sign in after registration') }}
            </p>
            <div class="md-form-grid">
                <label class="md-field">{{ ui('Password') }}<input type="password" name="password"
                        autocomplete="new-password"
                        maxlength="4096"><small>{{ ui('Password must contain at least :min characters', ['min' => system_number(8)]) }}</small>
                    @error('password')
                        <small class="md-error">{{ $message }}</small>
                    @enderror
                </label>
                <label class="md-field">{{ ui('Confirm password') }}<input type="password"
                        name="password_confirmation" autocomplete="new-password" maxlength="4096">
                    @error('password_confirmation')
                        <small class="md-error">{{ $message }}</small>
                    @enderror
                </label>
            </div>
        </section>
    @else
        {{--
        <section class="md-panel">
            <h2><i class="fa-solid fa-users"></i>{{ ui('Organization & membership') }}
                <small>({{ ui('Optional') }})</small></h2>
            <div class="md-form-grid"><label class="md-field">{{ ui('Organization') }}<select
                        name="{{ $editing ? 'organization' : 'organization_id' }}">
                        <option value="">{{ ui('Select') }}</option>
                        @if ($editing)
                            @foreach ($organizations as $organization)
                                <option value="{{ $organization }}" @selected(old('organization', $selected['organization']) === $organization)>
                                    {{ $organization }}</option>
                            @endforeach
                        @else
                            @foreach ($memberOrganizations as $organization)
                                <option value="{{ $organization->id }}" @selected((string) old('organization_id') === (string) $organization->id)>
                                    {{ $organization->displayName() }}</option>
                            @endforeach
                        @endif
                    </select>
                    @error('organization_id')
                        <small class="md-error">{{ $message }}</small>
                    @enderror
                </label>
                <label class="md-field">{{ ui('Membership type') }}<select name="member_type">
                        <option value="">{{ ui('Select') }}</option>
                        @foreach ($membershipTypes as $type)
                            <option value="{{ $type->code }}" @selected(old('member_type', $editing ? $selected['member_type'] : '') === $type->code)>
                                {{ $type->displayName() }}</option>
                        @endforeach
                    </select>
                </label>
            </div>
        </section>
        --}}
    @endif
    <div class="md-form-footer"><a class="md-button"
            href="{{ route($editing && !$persistedEdit ? 'admin.member.index' : 'admin.members.index') }}">{{ ui('Back to list') }}</a><button
            type="reset" class="md-button">{{ ui('Reset') }}</button><button
            class="md-button md-success"><i
                class="fa-solid fa-floppy-disk"></i>{{ ui($persistedEdit ? 'Save changes' : ($editing ? 'Check profile changes' : 'Save member')) }}</button>
    </div>
</form>
<aside class="md-aside">
    @if ($editing)
        <section class="md-panel md-center">@include('admin.membership-design.avatar', ['person' => $selected, 'large' => true])<h2>{{ $selected['name_bn'] }}</h2>
            <p>{{ $selected['name_en'] }}</p>@include('admin.membership-design.badge', ['state' => $selected['status']])
        </section>
        <section class="md-panel">
            <h2>{{ ui('Profile summary') }}</h2>
            <dl class="md-facts">
                <div>
                    <dt>{{ ui($persistedEdit ? 'Member code' : 'Person ID') }}</dt>
                    <dd>{{ $selected['person_id'] }}</dd>
                </div>
                <div>
                    <dt>{{ ui('Position') }}</dt>
                    <dd>{{ ui($selected['designation']) }}</dd>
                </div>
                <div>
                    <dt>{{ ui('Organization') }}</dt>
                    <dd>{{ $selected['organization'] }}</dd>
                </div>
                <div>
                    <dt>{{ ui('Memberships') }}</dt>
                    <dd>{{ system_number($persistedEdit ? $member->organizations->count() : 3) }}</dd>
                </div>
                <div>
                    <dt>{{ ui('Last updated') }}</dt>
                    <dd>{{ system_datetime($persistedEdit ? $member->updated_at : '2026-11-12 10:24:00') }}</dd>
                </div>
            </dl>
        </section>
    @else<section class="md-panel md-import-panel">
            <h2><i class="fa-solid fa-file-import"></i>{{ ui('Import persons') }}</h2>
            <p class="md-muted">{{ ui('This import panel is a design preview only') }}</p>
            <ol class="md-import-steps">
                <li class="active">{{ ui('Select file') }}</li>
                <li>{{ ui('Map columns') }}</li>
                <li>{{ ui('Review') }}</li>
                <li>{{ ui('Import') }}</li>
            </ol>
            <form method="POST" enctype="multipart/form-data"
                action="{{ route('admin.member-design.person-create.preview') }}">@csrf<input type="hidden"
                    name="operation" value="import"><label class="md-upload"><i
                        class="fa-solid fa-file-excel"></i><b>{{ ui('Select an Excel or CSV file') }}</b><small>.csv
                        / .xlsx &middot; {{ system_number(10) }} MB</small><input type="file"
                        name="import_file" accept=".csv,.xlsx" required></label><button
                    class="md-button md-primary md-block">{{ ui('Check import file') }}</button></form><a
                class="md-template" href="{{ request()->fullUrlWithQuery(['format' => 'template']) }}"><i
                    class="fa-solid fa-file-arrow-down"></i>{{ ui('Download import template') }}</a>
        </section>
        <section class="md-panel">
            <h2>{{ ui('Recent import history') }}</h2>
            <div class="md-table-wrap">
                <table class="md-table">
                    <thead>
                        <tr>
                            <th>{{ ui('File') }}</th>
                            <th>{{ ui('Records') }}</th>
                            <th>{{ ui('Status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>central_persons.csv<small>{{ system_date('2026-11-12') }}</small></td>
                            <td>{{ system_number(120) }}</td>
                            <td>@include('admin.membership-design.badge', ['state' => 'verified'])</td>
                        </tr>
                        <tr>
                            <td>teachers_import.xlsx<small>{{ system_date('2026-11-09') }}</small></td>
                            <td>{{ system_number(85) }}</td>
                            <td>@include('admin.membership-design.badge', ['state' => 'pending'])</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    @endif
    <section class="md-panel md-help">
        <h2><i class="fa-solid fa-circle-info"></i>{{ ui('Important guidelines') }}</h2>
        <ul>
            <li>{{ ui('Use the same person record across organizations') }}</li>
            <li>{{ ui('Check identity and contact information carefully') }}</li>
            <li>{{ ui('Use the template columns for imports') }}</li>
            @if ($editing)
                <li>{{ ui($persistedEdit ? 'Member code stays unchanged when editing' : 'This screen is a design preview only') }}
            </li>@else<li>{{ ui('A member code is generated automatically when you save') }}</li>
            @endif
        </ul>
    </section>
</aside>
</div>

@pushOnce('scripts', 'member-form-script')
<script src="{{ asset('assets/admin/member-form.js') }}"></script>
@endPushOnce

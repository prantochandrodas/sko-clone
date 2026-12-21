@extends('layouts.admin')
@section('title', 'কমিটির তথ্য সংশোধন')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/committees.css') }}">
@endpush

@section('content')
    @php
        $selectedDivisionId = (string) old('division_id', $item->division_id);
        $selectedDistrictId = (string) old('district_id', $item->district_id);
        $selectedUpazilaId = (string) old('upazila_id', $item->upazila_id);
        $selectedLevelId = (string) old('committee_level_id', $item->committee_level_id);
        $districtsPayload = $districts->map(fn ($d): array => ['id' => (string) $d->id, 'parent_id' => (string) $d->parent_id, 'label' => $d->displayName()])->values();
        $upazilasPayload = $upazilas->map(fn ($u): array => ['id' => (string) $u->id, 'parent_id' => (string) $u->parent_id, 'label' => $u->displayName()])->values();
    @endphp

    <div class="cm-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'Edit Committee – কমিটির তথ্য সংশোধন',
            'section' => 'Committee Management',
            'subtitle' => 'বিদ্যমান কমিটির তথ্য, সদস্য তালিকা, ডকুমেন্ট ও যোগাযোগের তথ্য হালনাগাদ করুন',
            'icon' => 'fa-pen-to-square',
        ])

        <div class="cm-summary-banner">
            <div class="cm-summary-left">
                <div class="cm-org-badge">
                    <div>
                        <i class="fa-solid fa-book-open"></i>
                        <span>{{ $item->organization?->acronym ?: 'SKO' }}</span>
                    </div>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <h2>{{ $item->name_bn }}</h2>
                        <span class="cm-pill {{ $item->statusBadgeClass() }}">{{ $item->statusLabel() }}</span>
                    </div>
                    <p>{{ $item->organizationDisplayName() }}</p>
                </div>
            </div>
            <div class="cm-summary-chips">
                <div class="cm-chip"><i class="fa-solid fa-sitemap"></i><div><small>কমিটির ধরন</small><strong>{{ $item->committeeType?->localizedName() ?? '—' }}</strong></div></div>
                <div class="cm-chip"><i class="fa-solid fa-layer-group"></i><div><small>সাংগঠনিক স্তর</small><strong>{{ $item->levelLabel() }}</strong></div></div>
                <div class="cm-chip"><i class="fa-regular fa-calendar-days"></i><div><small>কার্যকাল</small><strong>{{ $item->localizedTenure() }}</strong></div></div>
                <div class="cm-chip"><i class="fa-solid fa-users"></i><div><small>মোট সদস্য</small><strong>{{ system_number($item->displayMemberCount()) }} জন</strong></div></div>
            </div>
        </div>

        <div class="cm-nav-tabs">
            <button type="button" class="cm-nav-tab active" data-cm-tab-group="edit" data-cm-tab-target="#edit-tab-basic">
                <i class="fa-solid fa-gear"></i> ১. মৌলিক তথ্য
            </button>
            <button type="button" class="cm-nav-tab" data-cm-tab-group="edit" data-cm-tab-target="#edit-tab-members">
                <i class="fa-solid fa-users"></i> ২. কমিটির সদস্য
            </button>
            <button type="button" class="cm-nav-tab" data-cm-tab-group="edit" data-cm-tab-target="#edit-tab-docs">
                <i class="fa-solid fa-paperclip"></i> ৩. সংযুক্ত নথিপত্র
            </button>
            <button type="button" class="cm-nav-tab" data-cm-tab-group="edit" data-cm-tab-target="#edit-tab-contact">
                <i class="fa-solid fa-phone-volume"></i> ৪. যোগাযোগের তথ্য
            </button>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 px-3 mb-2">
                <ul class="mb-0 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div id="edit-tab-basic" data-cm-pane-group="edit">
            <form method="POST" action="{{ route('admin.committees.update', $item) }}" enctype="multipart/form-data">
                @csrf @method('PUT')
                <input type="hidden" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? 0) }}">

                <div class="cm-two-col">
                    <section class="cm-panel">
                        <div class="cm-panel-header">
                            <h2><i class="fa-solid fa-gear"></i> কমিটির মৌলিক তথ্য</h2>
                        </div>
                        <div class="cm-panel-body">
                            <div class="cm-form-grid">
                                <div class="cm-field span-2">
                                    <label for="edit-org">সহযোগী সংগঠন <em>*</em></label>
                                    <select id="edit-org" name="organization_id" class="js-select2" required>
                                        @foreach ($organizations as $org)
                                            <option value="{{ $org->id }}" @selected((string) old('organization_id', $item->organization_id) === (string) $org->id)>
                                                {{ $org->acronym ? $org->acronym.' – ' : '' }}{{ $org->displayName() }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="cm-field span-2">
                                    <label for="edit-type">কমিটির ধরন <em>*</em></label>
                                    <select id="edit-type" name="committee_type_id" class="js-select2" required>
                                        @foreach ($committeeTypes as $type)
                                            <option value="{{ $type->id }}" @selected((string) old('committee_type_id', $item->committee_type_id) === (string) $type->id)>
                                                {{ $type->localizedName() }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="cm-field span-2">
                                    <label>সাংগঠনিক স্তর</label>
                                    <div class="cm-level-radios">
                                        @foreach ($committeeLevels as $level)
                                            <label class="cm-level-radio {{ $selectedLevelId === (string) $level->id ? 'checked' : '' }}">
                                                <input type="radio" name="committee_level_id" value="{{ $level->id }}" @checked($selectedLevelId === (string) $level->id)>
                                                <span>{{ $level->localizedName() }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="cm-field">
                                    <label for="edit-division">বিভাগ</label>
                                    <select id="edit-division" name="division_id" class="js-select2" data-cascade-division="#edit-district">
                                        <option value="">কেন্দ্রীয় / সব বিভাগ</option>
                                        @foreach ($divisions as $division)
                                            <option value="{{ $division->id }}" @selected($selectedDivisionId === (string) $division->id)>{{ $division->displayName() }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="cm-field">
                                    <label for="edit-district">জেলা</label>
                                    <select id="edit-district" name="district_id" class="js-select2"
                                        data-placeholder="জেলা নির্বাচন করুন"
                                        data-selected="{{ $selectedDistrictId }}"
                                        data-districts="{{ json_encode($districtsPayload) }}"
                                        data-cascade-district="#edit-upazila">
                                        <option value="">জেলা নির্বাচন করুন</option>
                                        @foreach ($districts as $district)
                                            @if ($selectedDivisionId === '' || (string) $district->parent_id === $selectedDivisionId)
                                                <option value="{{ $district->id }}" @selected($selectedDistrictId === (string) $district->id)>{{ $district->displayName() }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>

                                <div class="cm-field">
                                    <label for="edit-upazila">উপজেলা/থানা</label>
                                    <select id="edit-upazila" name="upazila_id" class="js-select2"
                                        data-placeholder="উপজেলা/থানা"
                                        data-selected="{{ $selectedUpazilaId }}"
                                        data-upazilas="{{ json_encode($upazilasPayload) }}">
                                        <option value="">উপজেলা/থানা</option>
                                        @foreach ($upazilas as $upazila)
                                            @if ($selectedDistrictId === '' || (string) $upazila->parent_id === $selectedDistrictId)
                                                <option value="{{ $upazila->id }}" @selected($selectedUpazilaId === (string) $upazila->id)>{{ $upazila->displayName() }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>

                                <div class="cm-field">
                                    <label for="edit-metro">মহানগর</label>
                                    <select id="edit-metro" name="metropolitan_id" class="js-select2">
                                        <option value="">নির্বাচন করুন</option>
                                        @foreach ($metropolitans as $metro)
                                            <option value="{{ $metro->id }}" @selected((string) old('metropolitan_id', $item->metropolitan_id) === (string) $metro->id)>{{ $metro->displayName() }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="cm-field span-2">
                                    <label for="edit-name-bn">কমিটির নাম (বাংলা) <em>*</em></label>
                                    <input class="cm-input" id="edit-name-bn" name="name_bn" value="{{ old('name_bn', $item->name_bn) }}" required>
                                </div>

                                <div class="cm-field span-2">
                                    <label for="edit-name-en">কমিটির নাম (English) <em>*</em></label>
                                    <input class="cm-input" id="edit-name-en" name="name_en" value="{{ old('name_en', $item->name_en) }}" required>
                                </div>

                                <div class="cm-field">
                                    <label for="edit-start">কার্যকাল (শুরু)</label>
                                    <input class="cm-input" id="edit-start" type="date" name="start_date" value="{{ old('start_date', optional($item->start_date)->toDateString()) }}">
                                </div>

                                <div class="cm-field">
                                    <label for="edit-end">মেয়াদ শেষ</label>
                                    <input class="cm-input" id="edit-end" type="date" name="end_date" value="{{ old('end_date', optional($item->end_date)->toDateString()) }}">
                                </div>

                                <div class="cm-field">
                                    <label for="edit-ref">স্মারক নং</label>
                                    <input class="cm-input" id="edit-ref" name="reference_no" value="{{ old('reference_no', $item->reference_no) }}">
                                </div>

                                <div class="cm-field">
                                    <label for="edit-status">কমিটির অবস্থা <em>*</em></label>
                                    <select id="edit-status" name="committee_status" class="js-select2" required>
                                        @foreach ($committeeStatuses as $value => $label)
                                            <option value="{{ $value }}" @selected(old('committee_status', $item->committee_status) === $value)>{{ ui($label) }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="cm-field span-2">
                                    <label for="edit-desc-bn">সংক্ষিপ্ত পরিচিতি (বাংলা)</label>
                                    <textarea id="edit-desc-bn" name="description_bn">{{ old('description_bn', $item->description_bn) }}</textarea>
                                </div>

                                <div class="cm-field span-2">
                                    <label for="edit-desc-en">Description (English)</label>
                                    <textarea id="edit-desc-en" name="description_en">{{ old('description_en', $item->description_en) }}</textarea>
                                </div>

                                <div class="cm-field">
                                    <label for="edit-active">দৃশ্যমানতা</label>
                                    <select id="edit-active" name="is_active" class="js-select2">
                                        <option value="1" @selected((string) old('is_active', (int) $item->is_active) === '1')>সক্রিয়</option>
                                        <option value="0" @selected((string) old('is_active', (int) $item->is_active) === '0')>নিষ্ক্রিয়</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </section>

                    <div>
                        <section class="cm-panel">
                            <div class="cm-panel-header">
                                <h2><i class="fa-solid fa-users"></i> কমিটির সদস্য তালিকা</h2>
                                <div class="cm-panel-tools">
                                    <button type="button" class="cm-btn cm-btn-sm cm-btn-green" data-bs-toggle="modal" data-bs-target="#cmAddMemberModal">
                                        <i class="fa-solid fa-plus"></i> সদস্য যোগ করুন
                                    </button>
                                </div>
                            </div>
                            <div class="cm-table-wrap">
                                <table class="cm-table">
                                    <thead>
                                        <tr><th>#</th><th>নাম</th><th>পদবি</th><th>মোবাইল</th><th></th></tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($item->committeeMembers->take(6) as $idx => $member)
                                            <tr>
                                                <td>{{ system_number($idx + 1) }}</td>
                                                <td><strong>{{ $member->displayName() }}</strong></td>
                                                <td><span class="cm-pill {{ $member->designationBadgeColor() }}">{{ $member->displayDesignation() }}</span></td>
                                                <td>{{ $member->phone ?: '—' }}</td>
                                                <td>
                                                    <button type="button" class="cm-icon-btn"
                                                        data-bs-toggle="modal" data-bs-target="#cmEditMemberModal"
                                                        data-action="{{ route('admin.committees.members.update', [$item, $member]) }}"
                                                        data-edit-member="{{ json_encode($member->editModalPayload()) }}">
                                                        <i class="fa-solid fa-pen"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="5" class="text-center py-3 text-muted">কোনো সদস্য যুক্ত হয়নি।</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="px-3 py-2 border-top small fw-bold text-end">
                                <a href="javascript:void(0)" onclick="jQuery('[data-cm-tab-target=\'#edit-tab-members\']').click()">সকল সদস্য দেখুন →</a>
                            </div>
                        </section>

                        <section class="cm-panel">
                            <div class="cm-panel-header">
                                <h2><i class="fa-solid fa-phone-volume"></i> যোগাযোগের তথ্য</h2>
                            </div>
                            <div class="cm-panel-body">
                                <div class="cm-form-grid">
                                    <div class="cm-field span-2">
                                        <label for="edit-address">কার্যালয়ের ঠিকানা</label>
                                        <input class="cm-input" id="edit-address" name="office_address" value="{{ old('office_address', $item->office_address) }}">
                                    </div>
                                    <div class="cm-field">
                                        <label for="edit-phone">ফোন</label>
                                        <input class="cm-input" id="edit-phone" name="contact_phone" value="{{ old('contact_phone', $item->contact_phone) }}">
                                    </div>
                                    <div class="cm-field">
                                        <label for="edit-email">ইমেইল</label>
                                        <input class="cm-input" id="edit-email" type="email" name="contact_email" value="{{ old('contact_email', $item->contact_email) }}">
                                    </div>
                                    <div class="cm-field span-2">
                                        <label for="edit-website">ওয়েবসাইট</label>
                                        <input class="cm-input" id="edit-website" type="url" name="contact_website" value="{{ old('contact_website', $item->contact_website) }}">
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>

                <div class="cm-footer-bar">
                    <a class="cm-btn cm-btn-light" href="{{ route('admin.committees.index') }}">
                        <i class="fa-solid fa-arrow-left"></i> তালিকায় ফিরে যান
                    </a>
                    <div class="cm-footer-right">
                        <a class="cm-btn cm-btn-light" href="{{ route('admin.committees.show', $item) }}">
                            <i class="fa-regular fa-eye"></i> পূর্বরূপ দেখুন
                        </a>
                        <button type="submit" class="cm-btn cm-btn-green">
                            <i class="fa-solid fa-check"></i> পরিবর্তন সংরক্ষণ করুন
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Full Members Tab --}}
        <div id="edit-tab-members" class="d-none" data-cm-pane-group="edit">
            <section class="cm-panel">
                <div class="cm-panel-header">
                    <h2><i class="fa-solid fa-users"></i> সকল কমিটির সদস্য ({{ system_number($item->committeeMembers->count()) }} জন)</h2>
                    <div class="cm-panel-tools">
                        <button type="button" class="cm-btn cm-btn-sm cm-btn-light" data-bs-toggle="modal" data-bs-target="#cmImportModal">
                            <i class="fa-solid fa-file-csv"></i> CSV ইমপোর্ট
                        </button>
                        <button type="button" class="cm-btn cm-btn-sm cm-btn-green" data-bs-toggle="modal" data-bs-target="#cmAddMemberModal">
                            <i class="fa-solid fa-plus"></i> সদস্য যোগ করুন
                        </button>
                    </div>
                </div>
                <div class="cm-table-wrap">
                    <table class="cm-table">
                        <thead><tr><th>#</th><th>নাম</th><th>পদবি</th><th>কর্মস্থল / প্রতিষ্ঠান</th><th>মোবাইল</th><th>অবস্থা</th><th>কার্যক্রম</th></tr></thead>
                        <tbody>
                            @forelse ($item->committeeMembers as $idx => $member)
                                <tr>
                                    <td>{{ system_number($idx + 1) }}</td>
                                    <td>
                                        <strong>{{ $member->displayName() }}</strong>
                                        @if ($member->is_top_leader)
                                            <span class="cm-pill pos-primary ms-1">শীর্ষ</span>
                                        @endif
                                    </td>
                                    <td><span class="cm-pill {{ $member->designationBadgeColor() }}">{{ $member->displayDesignation() }}</span></td>
                                    <td>{{ $member->displayWorkplace() }}</td>
                                    <td>{{ $member->phone ?: '—' }}</td>
                                    <td><span class="cm-pill badge-current">{{ $member->statusLabel() }}</span></td>
                                    <td>
                                        <div class="cm-actions">
                                            <button type="button" class="cm-icon-btn"
                                                data-bs-toggle="modal" data-bs-target="#cmEditMemberModal"
                                                data-action="{{ route('admin.committees.members.update', [$item, $member]) }}"
                                                data-edit-member="{{ json_encode($member->editModalPayload()) }}">
                                                <i class="fa-solid fa-pen"></i>
                                            </button>
                                            <form method="POST" action="{{ route('admin.committees.members.destroy', [$item, $member]) }}" data-confirm="সদস্যটিকে অপসারণ করতে চান?">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="cm-icon-btn danger"><i class="fa-solid fa-trash-can"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center py-4 text-muted">কোনো সদস্য তালিকাভুক্ত হয়নি।</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        {{-- Documents Tab --}}
        <div id="edit-tab-docs" class="d-none" data-cm-pane-group="edit">
            <section class="cm-panel">
                <div class="cm-panel-header">
                    <h2><i class="fa-regular fa-file-pdf"></i> সংযুক্ত নথিপত্র</h2>
                    <button type="button" class="cm-btn cm-btn-sm cm-btn-green" data-bs-toggle="modal" data-bs-target="#cmAddDocModal">
                        <i class="fa-solid fa-upload"></i> নথি আপলোড
                    </button>
                </div>
                <div class="cm-panel-body">
                    <div class="cm-doc-grid">
                        @forelse ($item->documents as $doc)
                            <div class="cm-doc-card">
                                <div class="cm-doc-top">
                                    <span class="cm-doc-icon {{ $doc->isPdf() ? 'pdf' : ($doc->isImage() ? 'img' : 'file') }}">
                                        <i class="fa-solid {{ $doc->isPdf() ? 'fa-file-pdf' : ($doc->isImage() ? 'fa-file-image' : 'fa-file') }}"></i>
                                    </span>
                                    <div class="cm-doc-meta">
                                        <strong>{{ $doc->title }}</strong>
                                        <small>{{ $doc->original_name }} • {{ $doc->humanSize() }}</small>
                                    </div>
                                </div>
                                <div class="cm-actions justify-content-end">
                                    <a class="cm-icon-btn" href="{{ route('admin.committees.documents.download', [$item, $doc]) }}"><i class="fa-solid fa-download"></i></a>
                                    <form method="POST" action="{{ route('admin.committees.documents.destroy', [$item, $doc]) }}" data-confirm="নথিটি মুছে ফেলতে চান?">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="cm-icon-btn danger"><i class="fa-solid fa-trash-can"></i></button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted mb-0">কোনো নথি সংযুক্ত করা হয়নি।</p>
                        @endforelse
                    </div>
                </div>
            </section>
        </div>

        {{-- Contact Tab (Quick Reference) --}}
        <div id="edit-tab-contact" class="d-none" data-cm-pane-group="edit">
            <section class="cm-panel">
                <div class="cm-panel-header">
                    <h2><i class="fa-solid fa-phone-volume"></i> বর্তমান যোগাযোগের তথ্য</h2>
                </div>
                <div class="cm-panel-body">
                    @php($resolved = $item->resolvedContact())
                    <dl class="cm-kv-list" style="grid-template-columns: 140px 1fr;">
                        <dt>কার্যালয়</dt><dd>{{ $resolved['address'] ?: '—' }}</dd>
                        <dt>ফোন</dt><dd>{{ $resolved['phone'] ?: '—' }}</dd>
                        <dt>ইমেইল</dt><dd>{{ $resolved['email'] ?: '—' }}</dd>
                        <dt>ওয়েবসাইট</dt><dd>{{ $resolved['website'] ?: '—' }}</dd>
                    </dl>
                    <p class="small text-muted mt-3 mb-0">যোগাযোগের তথ্য পরিবর্তন করতে “১. মৌলিক তথ্য” ট্যাবে গিয়ে সংরক্ষণ করুন।</p>
                </div>
            </section>
        </div>
    </div>

    @include('admin.committees._modals', ['committee' => $item, 'designations' => $committeeDesignations])
@endsection

@push('scripts')
    <script src="{{ asset('assets/admin/committees.js') }}"></script>
@endpush

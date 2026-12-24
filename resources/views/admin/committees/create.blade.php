@extends('layouts.admin')
@section('title', 'নতুন কমিটি তৈরি')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/committees.css') }}">
@endpush

@section('content')
    @php
        $selectedDivisionId = (string) old('division_id', $item->division_id);
        $selectedDistrictId = (string) old('district_id', $item->district_id);
        $selectedUpazilaId = (string) old('upazila_id', $item->upazila_id);
        $selectedLevelId = (string) old('committee_level_id', $item->committee_level_id ?: ($committeeLevels->firstWhere('code', 'district')?->id ?? $committeeLevels->first()?->id));
        $districtsPayload = $districts->map(fn ($d): array => ['id' => (string) $d->id, 'parent_id' => (string) $d->parent_id, 'label' => $d->displayName()])->values();
        $upazilasPayload = $upazilas->map(fn ($u): array => ['id' => (string) $u->id, 'parent_id' => (string) $u->parent_id, 'label' => $u->displayName()])->values();
    @endphp

    <div class="cm-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'Create Committee – নতুন কমিটি তৈরি',
            'section' => 'Committee Management',
            'subtitle' => 'সহযোগী সংগঠনের জন্য নতুন কমিটি, সদস্য তালিকা, ডকুমেন্ট ও যোগাযোগের তথ্য যুক্ত করুন',
            'icon' => 'fa-users-gear',
        ])

        @include('admin.committees._top-tabs', ['activeTab' => 'create'])

        @if ($errors->any())
            <div class="alert alert-danger py-2 px-3 mb-2">
                <ul class="mb-0 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.committees.store') }}" enctype="multipart/form-data" id="cm-create-form">
            @csrf
            <input type="hidden" name="sort_order" value="{{ old('sort_order', 0) }}">

            <div class="cm-two-col">
                {{-- Left: Committee Information --}}
                <section class="cm-panel">
                    <div class="cm-panel-header">
                        <h2><i class="fa-solid fa-layer-group"></i> কমিটির মৌলিক তথ্য (Committee Information)</h2>
                    </div>
                    <div class="cm-panel-body">
                        <div class="cm-form-grid">
                            <div class="cm-field span-2">
                                <label for="committee-organization">সহযোগী সংগঠন <em>*</em></label>
                                <select id="committee-organization" name="organization_id" class="js-select2" required>
                                    <option value="">সংগঠন নির্বাচন করুন</option>
                                    @foreach ($organizations as $org)
                                        <option value="{{ $org->id }}" @selected((string) old('organization_id', $item->organization_id) === (string) $org->id)>
                                            {{ $org->acronym ? $org->acronym.' – ' : '' }}{{ $org->displayName() }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="cm-field span-2">
                                <label for="committee-type">কমিটির ধরন <em>*</em></label>
                                <select id="committee-type" name="committee_type_id" class="js-select2" required>
                                    <option value="">কমিটির ধরন নির্বাচন করুন</option>
                                    @foreach ($committeeTypes as $type)
                                        <option value="{{ $type->id }}" @selected((string) old('committee_type_id', $item->committee_type_id) === (string) $type->id)>
                                            {{ $type->localizedName() }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="cm-field span-2">
                                <label class="d-flex justify-content-between align-items-center">
                                    <span>সাংগঠনিক স্তর</span>
                                    @can('committee-levels.create')
                                        <a href="{{ route('admin.committee-levels.index') }}" class="small fw-normal text-decoration-none">+ স্তর পরিচালনা</a>
                                    @endcan
                                </label>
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
                                <label for="create-division">বিভাগ</label>
                                <select id="create-division" name="division_id" class="js-select2" data-cascade-division="#create-district">
                                    <option value="">কেন্দ্রীয় / সব বিভাগ</option>
                                    @foreach ($divisions as $division)
                                        <option value="{{ $division->id }}" @selected($selectedDivisionId === (string) $division->id)>{{ $division->displayName() }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="cm-field">
                                <label for="create-district">জেলা</label>
                                <select id="create-district" name="district_id" class="js-select2"
                                    data-placeholder="জেলা নির্বাচন করুন"
                                    data-selected="{{ $selectedDistrictId }}"
                                    data-districts="{{ json_encode($districtsPayload) }}"
                                    data-cascade-district="#create-upazila">
                                    <option value="">জেলা নির্বাচন করুন</option>
                                    @foreach ($districts as $district)
                                        @if ($selectedDivisionId === '' || (string) $district->parent_id === $selectedDivisionId)
                                            <option value="{{ $district->id }}" @selected($selectedDistrictId === (string) $district->id)>{{ $district->displayName() }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                            <div class="cm-field">
                                <label for="create-upazila">উপজেলা/থানা</label>
                                <select id="create-upazila" name="upazila_id" class="js-select2"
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
                                <label for="create-metro">মহানগর (প্রযোজ্য হলে)</label>
                                <select id="create-metro" name="metropolitan_id" class="js-select2">
                                    <option value="">নির্বাচন করুন</option>
                                    @foreach ($metropolitans as $metro)
                                        <option value="{{ $metro->id }}" @selected((string) old('metropolitan_id', $item->metropolitan_id) === (string) $metro->id)>{{ $metro->displayName() }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="cm-field span-2">
                                <label for="committee-name-bn">কমিটির নাম (বাংলা) <em>*</em></label>
                                <input class="cm-input" id="committee-name-bn" name="name_bn" value="{{ old('name_bn') }}" placeholder="যেমন: BSTA ঢাকা জেলা কমিটি (২০২৬ – ২০২৮)" required>
                            </div>

                            <div class="cm-field span-2">
                                <label for="committee-name-en">কমিটির নাম (English) <em>*</em></label>
                                <input class="cm-input" id="committee-name-en" name="name_en" value="{{ old('name_en') }}" placeholder="e.g. BSTA Dhaka District Committee (2026 – 2028)" required>
                            </div>

                            <div class="cm-field">
                                <label for="committee-start-date">কার্যকাল (শুরুর তারিখ)</label>
                                <input class="cm-input" id="committee-start-date" type="date" name="start_date" value="{{ old('start_date') }}">
                            </div>

                            <div class="cm-field">
                                <label for="committee-end-date">মেয়াদ শেষ (Expiry Date)</label>
                                <input class="cm-input" id="committee-end-date" type="date" name="end_date" value="{{ old('end_date') }}">
                            </div>

                            <div class="cm-field">
                                <label for="committee-ref">স্মারক নং (Reference No)</label>
                                <input class="cm-input" id="committee-ref" name="reference_no" value="{{ old('reference_no') }}" placeholder="SKO/COM/2026/001">
                            </div>

                            <div class="cm-field">
                                <label for="committee-status">কমিটির অবস্থা <em>*</em></label>
                                <select id="committee-status" name="committee_status" class="js-select2" required>
                                    @foreach ($committeeStatuses as $value => $label)
                                        <option value="{{ $value }}" @selected(old('committee_status', 'current') === $value)>{{ ui($label) }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="cm-field span-2">
                                <label for="committee-desc-bn">সংক্ষিপ্ত পরিচিতি / বিবরণ (বাংলা)</label>
                                <textarea id="committee-desc-bn" name="description_bn">{{ old('description_bn') }}</textarea>
                            </div>

                            <div class="cm-field span-2">
                                <label for="committee-desc-en">Description (English)</label>
                                <textarea id="committee-desc-en" name="description_en">{{ old('description_en') }}</textarea>
                            </div>

                            <div class="cm-field">
                                <label for="committee-active">ওয়েবসাইটে দৃশ্যমানতা</label>
                                <select id="committee-active" name="is_active" class="js-select2" required>
                                    <option value="1" @selected((string) old('is_active', 1) === '1')>সক্রিয় (Active)</option>
                                    <option value="0" @selected((string) old('is_active', 1) === '0')>নিষ্ক্রিয় (Inactive)</option>
                                </select>
                            </div>
                            @can('committees.approve')
                                <div class="cm-field">
                                    <label for="committee-approval-status">অনুমোদনের অবস্থা</label>
                                    <select id="committee-approval-status" name="approval_status" class="js-select2">
                                        <option value="pending" @selected(old('approval_status', 'pending') === 'pending')>অপেক্ষমাণ (Pending)</option>
                                        <option value="approved" @selected(old('approval_status') === 'approved')>অনুমোদিত (Approved)</option>
                                    </select>
                                </div>
                            @else
                                <input type="hidden" name="approval_status" value="pending">
                            @endcan
                        </div>
                    </div>
                </section>

                {{-- Right: Contact Info (Members section temporarily commented out) --}}
                <div>
                    {{--
                    <section class="cm-panel">
                        <div class="cm-panel-header">
                            <h2><i class="fa-solid fa-users"></i> প্রাথমিক সদস্য তালিকা (Members)</h2>
                            <div class="cm-panel-tools">
                                @can('committee-designations.view')
                                    <a class="cm-btn cm-btn-sm cm-btn-light" href="{{ route('admin.committee-designations.index') }}">পদবি পরিচালনা</a>
                                @endcan
                                <button type="button" class="cm-btn cm-btn-sm cm-btn-green" data-bs-toggle="modal" data-bs-target="#cmCreateAddMemberModal">
                                    <i class="fa-solid fa-plus"></i> সদস্য যুক্ত করুন
                                </button>
                            </div>
                        </div>
                        <div class="cm-table-wrap">
                            <table class="cm-table">
                                <thead>
                                    <tr>
                                        <th width="34">#</th>
                                        <th>নাম</th>
                                        <th>পদবি</th>
                                        <th>কর্মস্থল / প্রতিষ্ঠান</th>
                                        <th>মোবাইল</th>
                                        <th>ধরন</th>
                                        <th width="44"></th>
                                    </tr>
                                </thead>
                                <tbody id="cm-create-members-body">
                                    <tr data-empty-row>
                                        <td colspan="7" class="text-center py-4 text-muted">
                                            এখনো কোনো সদস্য যুক্ত করা হয়নি। <strong>“+ সদস্য যুক্ত করুন”</strong> বাটনে ক্লিক করে নিবন্ধিত সদস্য নির্বাচন করুন।
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="px-3 py-2 small text-muted border-top">
                            <strong>শীর্ষ নেতৃত্ব</strong> টিক দেওয়া সদস্যরা ফ্রন্টএন্ড কমিটির বিস্তারিত পেজে “শীর্ষ নেতৃত্ব” কার্ডে প্রদর্শিত হবেন।
                        </div>
                    </section>
                    --}}

                    <section class="cm-panel">
                        <div class="cm-panel-header">
                            <h2><i class="fa-solid fa-phone-volume"></i> যোগাযোগের তথ্য (Contact Info)</h2>
                        </div>
                        <div class="cm-panel-body">
                            <div class="cm-form-grid">
                                <div class="cm-field span-2">
                                    <label for="committee-address">কার্যালয়ের ঠিকানা</label>
                                    <input class="cm-input" id="committee-address" name="office_address" value="{{ old('office_address') }}" placeholder="খালি রাখলে সংগঠনের ঠিকানা দেখাবে">
                                </div>
                                <div class="cm-field">
                                    <label for="committee-phone">ফোন</label>
                                    <input class="cm-input" id="committee-phone" name="contact_phone" value="{{ old('contact_phone') }}" placeholder="+880 17XX-XXXXXX">
                                </div>
                                <div class="cm-field">
                                    <label for="committee-email">ইমেইল</label>
                                    <input class="cm-input" id="committee-email" type="email" name="contact_email" value="{{ old('contact_email') }}" placeholder="info@example.edu.bd">
                                </div>
                                <div class="cm-field span-2">
                                    <label for="committee-website">ওয়েবসাইট</label>
                                    <input class="cm-input" id="committee-website" type="url" name="contact_website" value="{{ old('contact_website') }}" placeholder="https://example.edu.bd">
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>

            {{-- Attached Documents --}}
            <section class="cm-panel">
                <div class="cm-panel-header">
                    <h2><i class="fa-solid fa-paperclip"></i> গুরুত্বপূর্ণ ডকুমেন্ট (Attached Documents)</h2>
                </div>
                <div class="cm-panel-body">
                    <div class="cm-doc-grid" id="cm-extra-docs">
                        <div class="cm-doc-card">
                            <div class="cm-doc-top">
                                <span class="cm-doc-icon pdf"><i class="fa-solid fa-file-pdf"></i></span>
                                <div class="cm-doc-meta"><strong>কমিটির অনুমোদনপত্র</strong><small>PDF (Max 10 MB)</small></div>
                            </div>
                            <input type="hidden" name="document_types[0]" value="approval_letter">
                            <input type="hidden" name="document_titles[0]" value="কমিটির অনুমোদনপত্র">
                            <input class="form-control form-control-sm" type="file" name="documents[0]" accept=".pdf,.jpg,.jpeg,.png">
                        </div>
                        <div class="cm-doc-card">
                            <div class="cm-doc-top">
                                <span class="cm-doc-icon pdf"><i class="fa-solid fa-file-lines"></i></span>
                                <div class="cm-doc-meta"><strong>কমিটির পূর্ণাঙ্গ তালিকা</strong><small>PDF/XLSX (Max 10 MB)</small></div>
                            </div>
                            <input type="hidden" name="document_types[1]" value="member_list">
                            <input type="hidden" name="document_titles[1]" value="কমিটির পূর্ণাঙ্গ তালিকা">
                            <input class="form-control form-control-sm" type="file" name="documents[1]" accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx">
                        </div>
                        <div class="cm-doc-card">
                            <div class="cm-doc-top">
                                <span class="cm-doc-icon file"><i class="fa-solid fa-file-shield"></i></span>
                                <div class="cm-doc-meta"><strong>দায়িত্ব ও কার্যপরিধি</strong><small>PDF/DOC (Max 10 MB)</small></div>
                            </div>
                            <input type="hidden" name="document_types[2]" value="responsibilities">
                            <input type="hidden" name="document_titles[2]" value="দায়িত্ব ও কার্যপরিধি">
                            <input class="form-control form-control-sm" type="file" name="documents[2]" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        </div>
                        <button type="button" class="cm-doc-upload-tile" id="cm-add-doc-input">
                            <i class="fa-solid fa-plus fa-lg"></i>
                            <span>আরও নথি যোগ করুন</span>
                        </button>
                    </div>
                </div>
            </section>

            <div class="cm-footer-bar">
                <a class="cm-btn cm-btn-light" href="{{ route('admin.committees.index') }}">
                    <i class="fa-solid fa-arrow-left"></i> বাতিল করুন
                </a>
                <button type="submit" class="cm-btn cm-btn-green">
                    <i class="fa-solid fa-check"></i> কমিটি সংরক্ষণ করুন
                </button>
            </div>
        </form>
    </div>

    {{-- Create Committee: Add Registered Member Modal (temporarily commented out)
    <div class="modal fade cm-modal" id="cmCreateAddMemberModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" id="cm-create-member-modal-form">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa-solid fa-user-plus me-1"></i> কমিটিতে সদস্য যোগ করুন</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="cm-form-grid">
                        <div class="cm-field span-2">
                            <label>নিবন্ধিত সদস্য নির্বাচন <em>*</em></label>
                            <select id="cm-draft-member-id" name="member_id" class="js-member-search"
                                data-search-url="{{ route('admin.committees.member-search') }}"
                                data-placeholder="নাম, কোড, মোবাইল বা ইমেইল দিয়ে খুঁজুন...">
                                <option value=""></option>
                            </select>
                            <small class="text-muted">কমিটির সদস্য হতে অবশ্যই নিবন্ধিত সদস্য হতে হবে।</small>
                            <small class="text-danger d-none" id="cm-draft-member-error">অনুগ্রহ করে একজন নিবন্ধিত সদস্য নির্বাচন করুন।</small>
                        </div>

                        <div class="cm-field span-2 d-none" data-member-preview>
                            <div class="border rounded-3 p-2 bg-light small">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="cm-avatar" data-mp-initial>S</span>
                                    <div class="flex-grow-1 min-w-0">
                                        <strong class="d-block text-primary" data-mp-name>—</strong>
                                        <span class="text-muted" data-mp-code>—</span>
                                    </div>
                                </div>
                                <div class="mt-2 d-flex flex-wrap gap-3 text-secondary">
                                    <span><i class="fa-solid fa-phone me-1"></i><span data-mp-phone>—</span></span>
                                    <span><i class="fa-regular fa-envelope me-1"></i><span data-mp-email>—</span></span>
                                </div>
                                <div class="mt-1 text-secondary"><i class="fa-solid fa-building-columns me-1"></i><span data-mp-workplace>—</span></div>
                            </div>
                        </div>

                        <div class="cm-field span-2">
                            <label>পদবি নির্বাচন <em>*</em></label>
                            <select id="cm-draft-designation" name="committee_designation_id" class="js-select2">
                                <option value="">পদবি নির্বাচন করুন</option>
                                @foreach ($committeeDesignations as $desig)
                                    <option value="{{ $desig->id }}" data-color="{{ $desig->badge_color }}">{{ $desig->localizedName() }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="cm-field">
                            <label class="d-flex align-items-center gap-2 mt-1">
                                <input type="checkbox" id="cm-draft-executive" value="1" checked> কার্যকরী সদস্য
                            </label>
                        </div>
                        <div class="cm-field">
                            <label class="d-flex align-items-center gap-2 mt-1">
                                <input type="checkbox" id="cm-draft-top-leader" value="1"> শীর্ষ নেতৃত্ব
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="cm-btn cm-btn-sm cm-btn-light" data-bs-dismiss="modal">বাতিল</button>
                    <button type="button" class="cm-btn cm-btn-sm cm-btn-green" id="cm-create-member-save">
                        <i class="fa-solid fa-check"></i> যুক্ত করুন
                    </button>
                </div>
            </div>
        </div>
    </div>
    --}}
@endsection

@push('scripts')
    <script src="{{ asset('assets/admin/committees.js') }}"></script>
@endpush

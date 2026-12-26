@extends('layouts.admin')
@section('title', 'নতুন কমিটি সদস্য আবেদন')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/committees.css') }}">
@endpush

@section('content')
    <div class="cm-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'নতুন কমিটি সদস্য আবেদন',
            'section' => 'Committee Management',
            'subtitle' => 'একবারে একটি কমিটির জন্য একাধিক নিবন্ধিত সদস্যের আবেদন করুন — স্তর অনুযায়ী মোট চার্জ অটো হিসাব হবে',
            'icon' => 'fa-file-signature',
        ])

        @include('admin.committees._top-tabs', ['activeTab' => 'member-applications'])

        @if ($errors->any())
            <div class="alert alert-danger py-2 px-3 mb-3">
                <ul class="mb-0 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.committees.member-applications.store') }}" id="cm-member-app-form">
            @csrf

            <div class="cm-two-col">
                <section class="cm-panel">
                    <div class="cm-panel-header">
                        <h2><i class="fa-solid fa-layer-group"></i> কমিটি নির্বাচন (একটি আবেদন = একটি কমিটি)</h2>
                    </div>
                    <div class="cm-panel-body">
                        <div class="cm-form-grid">
                            <div class="cm-field">
                                <label for="cm-app-organization">সংগঠন নির্বাচন করুন <em>*</em></label>
                                <select id="cm-app-organization" class="js-select2">
                                    <option value="">সংগঠন নির্বাচন করুন</option>
                                    @foreach ($committees->pluck('organization')->filter()->unique('id')->sortBy('name_bn') as $organization)
                                        <option value="{{ $organization->id }}">{{ $organization->name_bn ?: $organization->name_en }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="cm-field">
                                <label for="cm-app-level">সাংগঠনিক স্তর নির্বাচন করুন <em>*</em></label>
                                <select id="cm-app-level" class="js-select2">
                                    <option value="">স্তর নির্বাচন করুন</option>
                                    @foreach ($committees->pluck('committeeLevel')->filter()->unique('id')->sortBy('sort_order') as $level)
                                        <option value="{{ $level->id }}">{{ $level->localizedName() }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="cm-field span-2">
                                <label for="cm-app-committee">কমিটি নির্বাচন করুন <em>*</em></label>
                                <select id="cm-app-committee" name="committee_id" class="js-select2" required>
                                    <option value="" data-level-name="—" data-unit-charge="0">কমিটি নির্বাচন করুন</option>
                                    @foreach ($committees as $committee)
                                        @php($charge = (float) ($committee->committeeLevel?->membership_charge ?? 0))
                                        <option value="{{ $committee->id }}"
                                            data-organization-id="{{ $committee->organization_id }}"
                                            data-level-id="{{ $committee->committee_level_id }}"
                                            data-level-name="{{ $committee->committeeLevel?->localizedName() ?? 'নির্ধারিত নয়' }}"
                                            data-unit-charge="{{ number_format($charge, 2, '.', '') }}"
                                            @selected((string) old('committee_id', $selectedCommitteeId) === (string) $committee->id)>
                                            {{ $committee->displayNameWithOrganization('bn') }}
                                            @if ($committee->committeeLevel)
                                                — [{{ $committee->committeeLevel->localizedName() }}: {{ number_format($charge, 0) }} ৳/জন]
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">একটি আবেদনে কেবল একটি কমিটির জন্য একাধিক সদস্য যুক্ত করতে পারবেন।</small>
                            </div>

                            <div class="cm-field span-2">
                                <label for="cm-app-note">আবেদনের মন্তব্য (ঐচ্ছিক)</label>
                                <textarea id="cm-app-note" name="note" maxlength="1000" placeholder="আবেদন সংক্রান্ত কোনো মন্তব্য থাকলে লিখুন...">{{ old('note') }}</textarea>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="cm-panel">
                    <div class="cm-panel-header">
                        <h2><i class="fa-solid fa-calculator"></i> চার্জ হিসাব (স্বয়ংক্রিয়)</h2>
                    </div>
                    <div class="cm-panel-body">
                        <dl class="cm-kv-list mb-3">
                            <dt>সাংগঠনিক স্তর</dt>
                            <dd><strong data-app-level-name>—</strong></dd>
                            <dt>প্রতি সদস্য চার্জ</dt>
                            <dd><strong data-app-unit-charge>০.০০</strong> ৳</dd>
                            <dt>নির্বাচিত সদস্য</dt>
                            <dd><strong data-app-member-count>০</strong> জন</dd>
                            <dt>পেমেন্ট অবস্থা</dt>
                            <dd><span class="cm-pill approval-pending">অপরিশোধিত (Unpaid)</span></dd>
                            <dt>অনুমোদন অবস্থা</dt>
                            <dd><span class="cm-pill approval-pending">অপেক্ষমাণ (Pending)</span></dd>
                        </dl>
                        <div class="p-3 rounded-3 border bg-light text-center">
                            <div class="small text-muted">মোট প্রদেয় সদস্যপদ চার্জ</div>
                            <div class="fs-3 fw-bold text-primary"><span data-app-total-charge>০.০০</span> ৳</div>
                        </div>
                    </div>
                </section>
            </div>

            <section class="cm-panel mt-3">
                <div class="cm-panel-header">
                    <h2><i class="fa-solid fa-users"></i> আবেদনকৃত সদস্য তালিকা</h2>
                    <div class="cm-panel-tools">
                        <button type="button" class="cm-btn cm-btn-sm cm-btn-green" data-bs-toggle="modal" data-bs-target="#cmCreateAddMemberModal">
                            <i class="fa-solid fa-user-plus"></i> সদস্য যুক্ত করুন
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
                                    এখনো কোনো সদস্য যুক্ত করা হয়নি। <strong>“সদস্য যুক্ত করুন”</strong> বাটনে ক্লিক করে এক বা একাধিক নিবন্ধিত সদস্য যুক্ত করুন।
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <div class="cm-footer-bar">
                <a class="cm-btn cm-btn-light" href="{{ route('admin.committees.member-applications.index') }}">
                    <i class="fa-solid fa-arrow-left"></i> ফিরে যান
                </a>
                <button type="submit" class="cm-btn cm-btn-green">
                    <i class="fa-solid fa-paper-plane"></i> আবেদন জমা দিন
                </button>
            </div>
        </form>
    </div>

    {{-- Reuse same registered member picker modal --}}
    <div class="modal fade cm-modal" id="cmCreateAddMemberModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" id="cm-create-member-modal-form">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa-solid fa-user-plus me-1"></i> আবেদনে সদস্য যুক্ত করুন</h5>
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
                                @foreach ($designations as $desig)
                                    <option value="{{ $desig->id }}" data-color="{{ $desig->badge_color }}">{{ $desig->localizedName() }}</option>
                                @endforeach
                            </select>
                            <small class="text-danger d-none" id="cm-draft-designation-error">অনুগ্রহ করে পদবি নির্বাচন করুন।</small>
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
                        <i class="fa-solid fa-check"></i> তালিকায় যোগ করুন
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/admin/committees.js') }}"></script>
    <script>
        jQuery(function ($) {
            const $organization = $('#cm-app-organization');
            const $level = $('#cm-app-level');
            const $committee = $('#cm-app-committee');
            const $all = $committee.find('option[value!=""]').clone();
            const $placeholder = $committee.find('option[value=""]').clone();

            function loadCommittees(selectedId) {
                const organizationId = $organization.val();
                const levelId = $level.val();
                const ready = Boolean(organizationId && levelId);
                const $matches = ready
                    ? $all.filter(function () {
                        return String($(this).data('organization-id')) === organizationId
                            && String($(this).data('level-id')) === levelId;
                    })
                    : $();

                let text = 'কমিটি নির্বাচন করুন';
                if (!ready) text = 'আগে সংগঠন ও স্তর নির্বাচন করুন';
                else if (!$matches.length) text = 'কোনো কমিটি পাওয়া যায়নি';

                // Disabled until both filters are chosen
                $committee.empty()
                    .append($placeholder.clone().text(text))
                    .append($matches.clone().prop('selected', false))
                    .prop('disabled', !ready)
                    .val(selectedId || '')
                    .trigger('change');
            }

            // Keep the choice after a validation error or ?committee_id=
            const selectedId = $committee.val();
            const $selected = $committee.find('option:selected');
            if (selectedId) {
                $organization.val(String($selected.data('organization-id'))).trigger('change');
                $level.val(String($selected.data('level-id') || '')).trigger('change');
            }
            loadCommittees(selectedId);

            $organization.add($level).on('change', () => loadCommittees());

            // A disabled select is not submitted or validated by the browser
            $('#cm-member-app-form').on('submit', function () {
                $committee.prop('disabled', false);
            });
        });
    </script>
@endpush

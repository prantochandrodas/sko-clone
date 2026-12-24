@extends('layouts.admin')
@section('title', ui('Committees'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/committees.css') }}">
@endpush

@section('content')
    @php
        $districtsPayload = $districts->map(fn ($d): array => ['id' => (string) $d->id, 'parent_id' => (string) $d->parent_id, 'label' => $d->displayName()])->values();
        $upazilasPayload = $upazilas->map(fn ($u): array => ['id' => (string) $u->id, 'parent_id' => (string) $u->parent_id, 'label' => $u->displayName()])->values();
        $selectedPreview = $selectedCommittee ? ($previewMap->get($selectedCommittee->id) ?? null) : null;
    @endphp

    <div class="cm-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'Committee Management – কমিটি ব্যবস্থাপনা',
            'section' => 'Committee Management',
            'subtitle' => 'কেন্দ্রীয়, বিভাগীয়, জেলা, মহানগর ও উপজেলা কমিটি পরিচালনা, সদস্য তালিকা ও নথিপত্র ব্যবস্থাপনা',
            'icon' => 'fa-users-gear',
        ])

        @include('admin.committees._top-tabs', ['activeTab' => 'list'])
        @include('admin.committees._stats', ['stats' => $stats])

        @if (session('import_errors'))
            <div class="alert alert-warning mb-3" role="alert">
                <strong><i class="fa-solid fa-triangle-exclamation"></i> কিছু সারি ইমপোর্ট করা যায়নি:</strong>
                <ul class="mb-0 mt-2 small">
                    @foreach (session('import_errors') as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="GET" action="{{ route('admin.committees.index') }}" class="cm-filter-bar">
            <input type="hidden" name="per_page" value="{{ pagination_per_page() }}">

            <div class="cm-filter-field">
                <label>সহযোগী সংগঠন</label>
                <select name="organization_id" class="js-select2">
                    <option value="">সব সংগঠন</option>
                    @foreach ($organizations as $org)
                        <option value="{{ $org->id }}" @selected((string) $filters['organization_id'] === (string) $org->id)>
                            {{ $org->acronym ?: $org->displayName() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="cm-filter-field">
                <label>কমিটির ধরন</label>
                <select name="committee_type_id" class="js-select2">
                    <option value="">সব ধরন</option>
                    @foreach ($committeeTypes as $type)
                        <option value="{{ $type->id }}" @selected((string) $filters['committee_type_id'] === (string) $type->id)>
                            {{ $type->localizedName() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="cm-filter-field">
                <label>সাংগঠনিক স্তর</label>
                <select name="committee_level_id" class="js-select2">
                    <option value="">সব স্তর</option>
                    @foreach ($committeeLevels as $level)
                        <option value="{{ $level->id }}" @selected((string) $filters['committee_level_id'] === (string) $level->id)>
                            {{ $level->localizedName() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="cm-filter-field">
                <label>বিভাগ</label>
                <select id="filter-division" name="division_id" class="js-select2" data-cascade-division="#filter-district">
                    <option value="">সব বিভাগ</option>
                    @foreach ($divisions as $division)
                        <option value="{{ $division->id }}" @selected((string) $filters['division_id'] === (string) $division->id)>
                            {{ $division->displayName() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="cm-filter-field">
                <label>জেলা</label>
                <select id="filter-district" name="district_id" class="js-select2"
                    data-placeholder="সব জেলা"
                    data-selected="{{ $filters['district_id'] }}"
                    data-districts="{{ json_encode($districtsPayload) }}"
                    data-cascade-district="#filter-upazila">
                    <option value="">সব জেলা</option>
                    @foreach ($districts as $district)
                        @if (! $filters['division_id'] || (string) $district->parent_id === (string) $filters['division_id'])
                            <option value="{{ $district->id }}" @selected((string) $filters['district_id'] === (string) $district->id)>
                                {{ $district->displayName() }}
                            </option>
                        @endif
                    @endforeach
                </select>
            </div>

            <div class="cm-filter-field">
                <label>উপজেলা/থানা</label>
                <select id="filter-upazila" name="upazila_id" class="js-select2"
                    data-placeholder="সব উপজেলা"
                    data-selected="{{ $filters['upazila_id'] }}"
                    data-upazilas="{{ json_encode($upazilasPayload) }}">
                    <option value="">সব উপজেলা</option>
                    @foreach ($upazilas as $upazila)
                        @if (! $filters['district_id'] || (string) $upazila->parent_id === (string) $filters['district_id'])
                            <option value="{{ $upazila->id }}" @selected((string) $filters['upazila_id'] === (string) $upazila->id)>
                                {{ $upazila->displayName() }}
                            </option>
                        @endif
                    @endforeach
                </select>
            </div>

            <div class="cm-filter-field">
                <label>বছর</label>
                <select name="year" class="js-select2">
                    <option value="">সব বছর</option>
                    @foreach ($years as $y)
                        <option value="{{ $y }}" @selected((string) $filters['year'] === (string) $y)>{{ system_number($y) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="cm-filter-field">
                <label>অবস্থা</label>
                <select name="committee_status" class="js-select2">
                    <option value="">সব অবস্থা</option>
                    @foreach ($committeeStatuses as $value => $label)
                        <option value="{{ $value }}" @selected($filters['committee_status'] === $value)>{{ ui($label) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="cm-filter-field">
                <label>অনুমোদন</label>
                <select name="approval_status" class="js-select2">
                    <option value="">সব অনুমোদন</option>
                    @foreach ($approvalStatuses as $value => $info)
                        <option value="{{ $value }}" @selected($filters['approval_status'] === $value)>{{ $info['bn'] }}</option>
                    @endforeach
                </select>
            </div>

            <div class="cm-filter-field wide">
                <label>অনুসন্ধান</label>
                <input class="cm-input" type="search" name="search" value="{{ $filters['search'] }}" maxlength="100"
                    placeholder="কমিটির নাম, স্মারক নং বা সংগঠন...">
            </div>

            <div class="cm-filter-actions">
                <button class="cm-btn" type="submit"><i class="fa-solid fa-magnifying-glass"></i> অনুসন্ধান</button>
                <a class="cm-btn cm-btn-light" href="{{ route('admin.committees.index') }}"><i class="fa-solid fa-rotate-right"></i> রিসেট</a>
            </div>
        </form>

        <div class="cm-split-layout" data-committee-previews="{{ json_encode($previewMap) }}">
            <section class="cm-panel">
                <div class="cm-panel-header">
                    <h2><i class="fa-solid fa-users-rectangle"></i> কমিটির তালিকা (Committee List)</h2>
                    <div class="cm-panel-tools">
                        <a class="cm-btn cm-btn-sm cm-btn-soft-green" href="{{ route('admin.committees.export', request()->query()) }}">
                            <i class="fa-solid fa-file-excel"></i> Excel
                        </a>
                        <a class="cm-btn cm-btn-sm cm-btn-soft-red" href="{{ route('admin.committees.pdf', request()->query()) }}">
                            <i class="fa-solid fa-file-pdf"></i> PDF
                        </a>
                        <a class="cm-btn cm-btn-sm cm-btn-soft-blue" target="_blank" rel="noopener" href="{{ route('admin.committees.print', request()->query()) }}">
                            <i class="fa-solid fa-print"></i> প্রিন্ট
                        </a>
                        @can('committees.create')
                            <button type="button" class="cm-btn cm-btn-sm cm-btn-soft-green" data-bs-toggle="modal" data-bs-target="#cmImportCommitteesModal">
                                <i class="fa-solid fa-file-import"></i> ইমপোর্ট (Excel)
                            </button>
                            <a class="cm-btn cm-btn-sm cm-btn-green" href="{{ route('admin.committees.create') }}">
                                <i class="fa-solid fa-plus"></i> নতুন কমিটি
                            </a>
                        @endcan
                    </div>
                </div>

                <div class="cm-table-wrap">
                    <table class="cm-table">
                        <thead>
                            <tr>
                                <th width="34">#</th>
                                <th>কমিটির নাম<small>(Committee Name)</small></th>
                                <th>সংগঠন<small>(Organization)</small></th>
                                <th>স্তর<small>(Level)</small></th>
                                <th>এলাকা<small>(Location)</small></th>
                                <th>কার্যকাল<small>(Tenure)</small></th>
                                <th>মেয়াদ শেষ</th>
                                <th>সদস্য</th>
                                <th>অবস্থা</th>
                                <th>অনুমোদন</th>
                                <th>কার্যক্রম</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($items as $index => $item)
                                @php($isSelected = $selectedCommittee && $selectedCommittee->id === $item->id)
                                <tr data-committee-row="{{ $item->id }}" class="{{ $isSelected ? 'is-selected' : '' }}">
                                    <td><strong>{{ system_number(($items->firstItem() ?? 1) + $index) }}</strong></td>
                                    <td class="cm-name-cell">
                                        <strong>{{ $item->displayNameWithOrganization('bn') }}</strong>
                                        <small>{{ $item->reference_no ?: $item->displayNameWithOrganization('en') }}</small>
                                    </td>
                                    <td>{{ $item->organization?->acronym ?: ($item->organization?->displayName() ?? '—') }}</td>
                                    <td><span class="cm-pill {{ $item->levelBadgeClass() }}">{{ $item->levelLabel() }}</span></td>
                                    <td>{{ $item->locationLabel() }}</td>
                                    <td class="text-nowrap">{{ $item->localizedTenure() }}</td>
                                    <td class="text-nowrap">{{ $item->end_date ? system_date($item->end_date) : '—' }}</td>
                                    <td class="text-nowrap fw-bold">
                                        <i class="fa-regular fa-user text-primary"></i>
                                        {{ system_number($item->displayMemberCount()) }}
                                    </td>
                                    <td><span class="cm-pill {{ $item->statusBadgeClass() }}">{{ $item->statusLabel() }}</span></td>
                                    <td><span class="cm-pill {{ $item->approvalBadgeClass() }}">{{ $item->approvalLabel() }}</span></td>
                                    <td>
                                        <div class="cm-actions">
                                            <a class="cm-icon-btn" href="{{ route('admin.committees.show', $item) }}" title="বিস্তারিত">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                            @can('committees.edit')
                                                <a class="cm-icon-btn" href="{{ route('admin.committees.edit', $item) }}" title="সম্পাদনা">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>
                                            @endcan
                                            <a class="cm-icon-btn" href="{{ route('admin.committees.show', $item) }}#members" title="সদস্য তালিকা">
                                                <i class="fa-solid fa-users"></i>
                                            </a>
                                            @can('committees.delete')
                                                <form method="POST" action="{{ route('admin.committees.destroy', $item) }}" data-confirm="{{ ui('Delete this record?') }}" class="d-inline">
                                                    @csrf @method('DELETE')
                                                    <button class="cm-icon-btn danger" type="submit" title="মুছুন">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="11" class="text-center py-5 text-muted">কোনো কমিটি পাওয়া যায়নি।</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-3 py-2">
                    {{ pagination_links($items) }}
                </div>
            </section>

            <aside>
                <section class="cm-panel">
                    <div class="cm-panel-header">
                        <h2><i class="fa-solid fa-circle-info"></i> নির্বাচিত কমিটির বিস্তারিত</h2>
                    </div>
                    <div class="cm-panel-body">
                        @if ($selectedPreview)
                            <div class="cm-preview-head">
                                <div class="cm-org-badge">
                                    <div>
                                        <i class="fa-solid fa-book-open"></i>
                                        <span data-preview-acronym>{{ $selectedPreview['acronym'] }}</span>
                                    </div>
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <strong class="d-block text-primary lh-sm mb-1" data-preview-name>{{ $selectedPreview['name_bn'] }}</strong>
                                    <span class="cm-pill {{ $selectedPreview['status_class'] }}" data-preview-status>{{ $selectedPreview['status_label'] }}</span>
                                </div>
                            </div>
                            <dl class="cm-kv-list">
                                <dt>সহযোগী সংগঠন</dt><dd data-preview-org>{{ $selectedPreview['organization'] }}</dd>
                                <dt>কমিটির ধরন</dt><dd data-preview-type>{{ $selectedPreview['type'] }}</dd>
                                <dt>সাংগঠনিক স্তর</dt><dd data-preview-level>{{ $selectedPreview['level'] }}</dd>
                                <dt>এলাকা</dt><dd data-preview-location>{{ $selectedPreview['location'] }}</dd>
                                <dt>কার্যকাল</dt><dd data-preview-tenure>{{ $selectedPreview['tenure'] }}</dd>
                                <dt>মেয়াদ শেষ</dt><dd data-preview-end-date>{{ $selectedPreview['end_date'] }}</dd>
                                <dt>স্মারক নং</dt><dd data-preview-ref>{{ $selectedPreview['reference_no'] }}</dd>
                                <dt>অনুমোদন</dt><dd><span class="cm-pill {{ $selectedPreview['approval_class'] }}" data-preview-approval>{{ $selectedPreview['approval_label'] }}</span></dd>
                                <dt>অনুমোদন নং</dt><dd data-preview-approval-no>{{ $selectedPreview['approval_no'] }}</dd>
                                <dt>মোট সদস্য</dt><dd data-preview-members-count>{{ $selectedPreview['members_count'] }}</dd>
                            </dl>
                        @else
                            <p class="text-muted mb-0">বিস্তারিত দেখতে তালিকা থেকে একটি কমিটি নির্বাচন করুন।</p>
                        @endif
                    </div>
                </section>

                @if ($selectedPreview)
                    <section class="cm-panel">
                        <div class="cm-panel-header">
                            <h2><i class="fa-solid fa-user-tie"></i> প্রধান সদস্যবৃন্দ</h2>
                        </div>
                        <div class="cm-panel-body">
                            <div data-preview-members-list>
                                @forelse ($selectedPreview['members'] as $member)
                                    <div class="cm-member-mini">
                                        <strong>{{ $member['no'] }}</strong>
                                        @if ($member['photo'])
                                            <img class="cm-avatar" src="{{ $member['photo'] }}" alt="">
                                        @else
                                            <span class="cm-avatar">{{ mb_substr($member['name'], 0, 1) }}</span>
                                        @endif
                                        <div class="flex-grow-1 min-w-0">
                                            <strong class="d-block text-truncate">{{ $member['name'] }}</strong>
                                            <small class="text-muted">{{ $member['designation'] }}</small>
                                        </div>
                                        <span class="text-nowrap small fw-semibold">{{ $member['phone'] }}</span>
                                    </div>
                                @empty
                                    <p class="text-muted small mb-0">কোনো সদস্য তালিকাভুক্ত হয়নি।</p>
                                @endforelse
                            </div>
                            <a class="cm-btn cm-btn-sm cm-btn-light w-100 mt-3" data-preview-show data-preview-full-btn href="{{ $selectedPreview['show_url'] }}">
                                পূর্ণ সদস্য তালিকা দেখুন ({{ $selectedPreview['members_count'] }})
                            </a>
                        </div>
                    </section>

                    <section class="cm-panel">
                        <div class="cm-panel-header">
                            <h2><i class="fa-solid fa-bolt"></i> দ্রুত কার্যক্রম</h2>
                        </div>
                        <div class="cm-panel-body">
                            <div class="cm-quick-grid">
                                @can('committees.edit')
                                    <a class="cm-btn cm-btn-sm cm-btn-soft-blue" data-preview-edit href="{{ $selectedPreview['edit_url'] }}">
                                        <i class="fa-solid fa-pen"></i> সম্পাদনা
                                    </a>
                                @endcan
                                <a class="cm-btn cm-btn-sm cm-btn-soft-purple" data-preview-show href="{{ $selectedPreview['show_url'] }}">
                                    <i class="fa-solid fa-eye"></i> বিস্তারিত
                                </a>
                                <a class="cm-btn cm-btn-sm cm-btn-soft-green {{ $selectedPreview['frontend_url'] ? '' : 'd-none' }}"
                                    data-preview-frontend target="_blank" rel="noopener"
                                    href="{{ $selectedPreview['frontend_url'] ?: '#' }}" style="grid-column: 1 / -1;">
                                    <i class="fa-solid fa-globe"></i> ওয়েবসাইটে দেখুন
                                </a>
                            </div>
                        </div>
                    </section>
                @endif
            </aside>
        </div>
    </div>

    @can('committees.create')
        <div class="modal fade cm-modal" id="cmImportCommitteesModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <form class="modal-content" method="POST" action="{{ route('admin.committees.import') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa-solid fa-file-excel text-success"></i> Excel/CSV থেকে কমিটি ইমপোর্ট</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-info small mb-3">
                            <strong>নির্দেশনা:</strong> টেমপ্লেটে কমিটির <strong>সকল ফিল্ড</strong> রাখা আছে।
                            শুধু <strong>সহযোগী সংগঠন</strong>, <strong>কমিটির নাম (বাংলা)</strong> এবং <strong>কমিটির নাম (English)</strong> আবশ্যক;
                            বাকি যেকোনো ফিল্ড আপনার প্রয়োজন অনুযায়ী দিতে পারবেন, আর খালি রাখলে <code>NULL</code> হিসেবে সেভ হবে।
                        </div>

                        <div class="table-responsive mb-3">
                            <table class="table table-sm table-bordered mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>আবশ্যক কলাম</th>
                                        <th>ঐচ্ছিক কলাম (খালি রাখলে NULL)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            সহযোগী সংগঠন (কোড/নাম), কমিটির নাম (বাংলা), কমিটির নাম (English)
                                        </td>
                                        <td>
                                            কমিটির ধরন, সাংগঠনিক স্তর, বিভাগ, জেলা, উপজেলা/থানা, মহানগর, স্লাগ,
                                            কার্যকাল শুরু, মেয়াদ শেষ (<code>YYYY-MM-DD</code>), কমিটির অবস্থা, অনুমোদনের অবস্থা,
                                            অনুমোদন নং, অনুমোদন মন্তব্য, স্মারক নং, বিবরণ (বাংলা/English),
                                            অফিসের ঠিকানা, মোবাইল/ফোন, ইমেইল, ওয়েবসাইট, ক্রম, সক্রিয় (1/0)
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <a class="cm-btn cm-btn-sm cm-btn-soft-green" href="{{ route('admin.committees.import-template', 'xlsx') }}">
                                <i class="fa-solid fa-download"></i> Sample Excel (.xlsx)
                            </a>
                            <a class="cm-btn cm-btn-sm cm-btn-light" href="{{ route('admin.committees.import-template', 'csv') }}">
                                <i class="fa-solid fa-download"></i> Sample CSV (.csv)
                            </a>
                        </div>

                        <div class="cm-field">
                            <label for="committee-import-file">Excel / CSV ফাইল নির্বাচন করুন (সর্বোচ্চ 5 MB) *</label>
                            <input id="committee-import-file" type="file" name="import_file" class="form-control" accept=".xlsx,.csv,.txt" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="cm-btn cm-btn-sm cm-btn-light" data-bs-dismiss="modal">বাতিল</button>
                        <button type="submit" class="cm-btn cm-btn-sm cm-btn-green">
                            <i class="fa-solid fa-upload"></i> ইমপোর্ট করুন
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endcan
@endsection

@push('scripts')
    <script src="{{ asset('assets/admin/committees.js') }}"></script>
@endpush

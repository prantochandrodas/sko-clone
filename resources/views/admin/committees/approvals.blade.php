@extends('layouts.admin')
@section('title', 'কমিটির অনুমোদন')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/committees.css') }}">
@endpush

@section('content')
    <div class="cm-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'Committee Approval – কমিটির অনুমোদন',
            'section' => 'Committee Management',
            'subtitle' => 'অনুমোদিত কমিটিসমূহ ওয়েবসাইটের অনুমোদিত তালিকা এবং সাবেক ও মেয়াদোত্তীর্ণ তালিকায় প্রদর্শিত হবে',
            'icon' => 'fa-circle-check',
        ])

        @include('admin.committees._top-tabs', ['activeTab' => 'approvals'])

        <div class="cm-stats-grid" style="grid-template-columns: repeat(3, minmax(0, 1fr));">
            <a class="cm-stat-card cm-stat-orange" href="{{ route('admin.committees.approvals', ['approval_status' => 'pending']) }}">
                <i class="fa-solid fa-hourglass-half"></i>
                <div>
                    <h3>অপেক্ষমাণ (Pending)</h3>
                    <strong>{{ system_number($counts['pending']) }} টি</strong>
                </div>
            </a>
            <a class="cm-stat-card cm-stat-green" href="{{ route('admin.committees.approvals', ['approval_status' => 'approved']) }}">
                <i class="fa-regular fa-circle-check"></i>
                <div>
                    <h3>অনুমোদিত (Approved)</h3>
                    <strong>{{ system_number($counts['approved']) }} টি</strong>
                </div>
            </a>
            <a class="cm-stat-card cm-stat-red" href="{{ route('admin.committees.approvals', ['approval_status' => 'rejected']) }}">
                <i class="fa-regular fa-circle-xmark"></i>
                <div>
                    <h3>প্রত্যাখ্যাত (Rejected)</h3>
                    <strong>{{ system_number($counts['rejected']) }} টি</strong>
                </div>
            </a>
        </div>

        <form method="GET" action="{{ route('admin.committees.approvals') }}" class="cm-filter-bar">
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
                <label>অনুমোদনের অবস্থা</label>
                <select name="approval_status" class="js-select2">
                    @foreach ($approvalStatuses as $key => $info)
                        <option value="{{ $key }}" @selected($filters['approval_status'] === $key)>
                            {{ $info['bn'] }} ({{ $info['en'] }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="cm-filter-field wide">
                <label>অনুসন্ধান</label>
                <input class="cm-input" type="search" name="search" value="{{ $filters['search'] }}" maxlength="100"
                    placeholder="কমিটির নাম, স্মারক নং বা অনুমোদন নং...">
            </div>

            <div class="cm-filter-actions">
                <button class="cm-btn" type="submit"><i class="fa-solid fa-magnifying-glass"></i> অনুসন্ধান</button>
                <a class="cm-btn cm-btn-light" href="{{ route('admin.committees.approvals') }}"><i class="fa-solid fa-rotate-right"></i> রিসেট</a>
            </div>
        </form>

        <section class="cm-panel">
            <div class="cm-panel-header flex-wrap gap-2">
                <h2><i class="fa-regular fa-circle-check"></i> অনুমোদন তালিকা ({{ system_number($items->total()) }} টি)</h2>
                @can('committees.approve')
                    <div class="cm-panel-tools align-items-center" id="cm-bulk-approval-bar">
                        <span class="small fw-semibold text-primary me-1" data-bulk-selected-count>নির্বাচিত: ০ টি</span>
                        <button type="button" class="cm-btn cm-btn-sm cm-btn-green" disabled
                            data-bulk-decision-btn data-decision="approve"
                            data-action="{{ route('admin.committees.approval.bulk-decide') }}">
                            <i class="fa-solid fa-check-double"></i> নির্বাচিত অনুমোদন
                        </button>
                        <button type="button" class="cm-btn cm-btn-sm cm-btn-soft-red" disabled
                            data-bulk-decision-btn data-decision="reject"
                            data-action="{{ route('admin.committees.approval.bulk-decide') }}">
                            <i class="fa-solid fa-xmark"></i> নির্বাচিত প্রত্যাখ্যান
                        </button>
                        <button type="button" class="cm-btn cm-btn-sm cm-btn-light" disabled
                            data-bulk-decision-btn data-decision="pending"
                            data-action="{{ route('admin.committees.approval.bulk-decide') }}">
                            <i class="fa-solid fa-rotate-left"></i> অপেক্ষমাণ করুন
                        </button>
                    </div>
                @endcan
            </div>

            <div class="cm-table-wrap">
                <table class="cm-table">
                    <thead>
                        <tr>
                            @can('committees.approve')
                                <th width="34" class="text-center">
                                    <input type="checkbox" id="cm-approval-select-all" aria-label="সব নির্বাচন করুন">
                                </th>
                            @endcan
                            <th width="34">#</th>
                            <th>কমিটির নাম</th>
                            <th>সংগঠন</th>
                            <th>স্তর / এলাকা</th>
                            <th>কার্যকাল ও অবস্থা</th>
                            <th>সদস্য</th>
                            <th>অনুমোদনের তথ্য</th>
                            <th>কার্যক্রম</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $idx => $item)
                            <tr>
                                @can('committees.approve')
                                    <td class="text-center">
                                        <input type="checkbox" class="cm-approval-checkbox" value="{{ $item->id }}" aria-label="{{ $item->displayNameWithOrganization('bn') }}">
                                    </td>
                                @endcan
                                <td><strong>{{ system_number(($items->firstItem() ?? 1) + $idx) }}</strong></td>
                                <td class="cm-name-cell">
                                    <strong>{{ $item->displayNameWithOrganization('bn') }}</strong>
                                    <small>{{ $item->reference_no ?: $item->displayNameWithOrganization('en') }}</small>
                                </td>
                                <td>{{ $item->organization?->acronym ?: ($item->organization?->displayName() ?? '—') }}</td>
                                <td>
                                    <span class="cm-pill {{ $item->levelBadgeClass() }}">{{ $item->levelLabel() }}</span>
                                    <small class="d-block text-muted mt-1">{{ $item->locationLabel() }}</small>
                                </td>
                                <td>
                                    <div class="text-nowrap">{{ $item->localizedTenure() }}</div>
                                    <span class="cm-pill {{ $item->statusBadgeClass() }} mt-1">{{ $item->statusLabel() }}</span>
                                </td>
                                <td class="text-nowrap fw-bold">{{ system_number($item->displayMemberCount()) }} জন</td>
                                <td>
                                    <span class="cm-pill {{ $item->approvalBadgeClass() }}">{{ $item->approvalLabel() }}</span>
                                    @if ($item->approval_no)
                                        <small class="d-block text-muted mt-1">{{ $item->approval_no }}</small>
                                    @endif
                                    @if ($item->approved_at)
                                        <small class="d-block text-muted">{{ system_date($item->approved_at) }}</small>
                                    @endif
                                    @if ($item->approval_note)
                                        <small class="d-block text-secondary">{{ \Illuminate\Support\Str::limit($item->approval_note, 50) }}</small>
                                    @endif
                                </td>
                                <td>
                                    <div class="cm-actions">
                                        <a class="cm-btn cm-btn-sm cm-btn-light" href="{{ route('admin.committees.show', $item) }}">
                                            <i class="fa-solid fa-eye"></i> দেখুন
                                        </a>
                                        @can('committees.approve')
                                            @if ($item->approval_status !== 'approved')
                                                <button type="button" class="cm-btn cm-btn-sm cm-btn-green"
                                                    data-bs-toggle="modal" data-bs-target="#cmApprovalModal"
                                                    data-action="{{ route('admin.committees.approval.decide', $item) }}"
                                                    data-decision="approve"
                                                    data-committee-name="{{ $item->displayNameWithOrganization('bn') }}"
                                                    data-approval-no="{{ $item->approval_no }}">
                                                    <i class="fa-solid fa-check"></i> অনুমোদন
                                                </button>
                                            @endif
                                            @if ($item->approval_status !== 'rejected')
                                                <button type="button" class="cm-btn cm-btn-sm cm-btn-soft-red"
                                                    data-bs-toggle="modal" data-bs-target="#cmApprovalModal"
                                                    data-action="{{ route('admin.committees.approval.decide', $item) }}"
                                                    data-decision="reject"
                                                    data-committee-name="{{ $item->displayNameWithOrganization('bn') }}">
                                                    <i class="fa-solid fa-xmark"></i> প্রত্যাখ্যান
                                                </button>
                                            @endif
                                            @if ($item->approval_status !== 'pending')
                                                <form method="POST" action="{{ route('admin.committees.approval.decide', $item) }}" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="decision" value="pending">
                                                    <button type="submit" class="cm-btn cm-btn-sm cm-btn-light" title="অপেক্ষমাণ করুন">
                                                        <i class="fa-solid fa-rotate-left"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()?->can('committees.approve') ? 9 : 8 }}" class="text-center py-5 text-muted">এই তালিকায় কোনো কমিটি নেই।</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-3 py-2">
                {{ pagination_links($items) }}
            </div>
        </section>
    </div>

    @can('committees.approve')
        <div class="modal fade cm-modal" id="cmApprovalModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form class="modal-content" method="POST" action="">
                    @csrf
                    <input type="hidden" name="decision" value="approve">
                    <div class="modal-header">
                        <h5 class="modal-title" data-approval-modal-title>কমিটি অনুমোদন</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p class="small mb-3"><strong data-approval-committee-name></strong></p>
                        <div class="cm-form-grid">
                            <div class="cm-field span-2" data-approval-no-wrap>
                                <label>অনুমোদন স্মারক নম্বর (খালি রাখলে অটো তৈরি হবে)</label>
                                <input class="cm-input" name="approval_no" maxlength="120" placeholder="SKO/APR/2026/001">
                            </div>
                            <div class="cm-field span-2">
                                <label>মন্তব্য (ঐচ্ছিক)</label>
                                <textarea name="approval_note" maxlength="1000" placeholder="অনুমোদন বা প্রত্যাখ্যানের কারণ/মন্তব্য..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="cm-btn cm-btn-sm cm-btn-light" data-bs-dismiss="modal">বাতিল</button>
                        <button type="submit" class="cm-btn cm-btn-sm cm-btn-green" data-approval-submit-btn>
                            <i class="fa-solid fa-check"></i> নিশ্চিত করুন
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="modal fade cm-modal" id="cmBulkApprovalModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form class="modal-content" method="POST" action="{{ route('admin.committees.approval.bulk-decide') }}">
                    @csrf
                    <input type="hidden" name="decision" value="approve">
                    <div data-bulk-id-inputs></div>
                    <div class="modal-header">
                        <h5 class="modal-title" data-bulk-modal-title>একাধিক কমিটি অনুমোদন</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p class="small mb-3"><strong data-bulk-modal-summary></strong></p>
                        <div class="cm-field">
                            <label>মন্তব্য (ঐচ্ছিক — সব নির্বাচিত কমিটির জন্য প্রযোজ্য)</label>
                            <textarea name="approval_note" maxlength="1000" placeholder="অনুমোদন বা প্রত্যাখ্যানের কারণ/মন্তব্য..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="cm-btn cm-btn-sm cm-btn-light" data-bs-dismiss="modal">বাতিল</button>
                        <button type="submit" class="cm-btn cm-btn-sm cm-btn-green" data-bulk-submit-btn>
                            <i class="fa-solid fa-check-double"></i> নিশ্চিত করুন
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

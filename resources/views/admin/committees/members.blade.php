@extends('layouts.admin')
@section('title', 'কমিটির সদস্য তালিকা')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/committees.css') }}">
@endpush

@section('content')
    <div class="cm-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'Committee Members – কমিটির সদস্য তালিকা',
            'section' => 'Committee Management',
            'subtitle' => 'সকল কমিটিতে যুক্ত সদস্যদের তালিকা দেখুন, ফিল্টার করুন ও নতুন সদস্য যোগ করুন',
            'icon' => 'fa-users',
        ])

        @include('admin.committees._top-tabs', ['activeTab' => 'members'])

        <div class="cm-stats-grid" style="grid-template-columns: repeat(4, minmax(0, 1fr));">
            <a class="cm-stat-card cm-stat-blue" href="{{ route('admin.committees.members.index') }}">
                <i class="fa-solid fa-users"></i>
                <div>
                    <h3>মোট কমিটি সদস্য</h3>
                    <strong>{{ system_number($stats['total']) }} জন</strong>
                </div>
            </a>
            <a class="cm-stat-card cm-stat-purple" href="{{ route('admin.committees.members.index', ['role_filter' => 'top_leader']) }}">
                <i class="fa-solid fa-user-tie"></i>
                <div>
                    <h3>শীর্ষ নেতৃত্ব</h3>
                    <strong>{{ system_number($stats['top_leaders']) }} জন</strong>
                </div>
            </a>
            <a class="cm-stat-card cm-stat-green" href="{{ route('admin.committees.members.index', ['role_filter' => 'executive']) }}">
                <i class="fa-solid fa-user-shield"></i>
                <div>
                    <h3>কার্যকরী সদস্য</h3>
                    <strong>{{ system_number($stats['executive']) }} জন</strong>
                </div>
            </a>
            <a class="cm-stat-card cm-stat-orange" href="{{ route('admin.committees.members.index', ['status' => 'active']) }}">
                <i class="fa-regular fa-circle-check"></i>
                <div>
                    <h3>সক্রিয় সদস্য</h3>
                    <strong>{{ system_number($stats['active']) }} জন</strong>
                </div>
            </a>
        </div>

        <form method="GET" action="{{ route('admin.committees.members.index') }}" class="cm-filter-bar">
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

            <div class="cm-filter-field wide">
                <label>কমিটি</label>
                <select name="committee_id" class="js-select2">
                    <option value="">সব কমিটি</option>
                    @foreach ($committees as $committee)
                        <option value="{{ $committee->id }}" @selected((string) $filters['committee_id'] === (string) $committee->id)>
                            {{ $committee->name_bn }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="cm-filter-field">
                <label>পদবি</label>
                <select name="committee_designation_id" class="js-select2">
                    <option value="">সব পদবি</option>
                    @foreach ($designations as $desig)
                        <option value="{{ $desig->id }}" @selected((string) $filters['committee_designation_id'] === (string) $desig->id)>
                            {{ $desig->localizedName() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="cm-filter-field">
                <label>ধরন</label>
                <select name="role_filter" class="js-select2">
                    <option value="">সব ধরন</option>
                    <option value="top_leader" @selected($filters['role_filter'] === 'top_leader')>শীর্ষ নেতৃত্ব</option>
                    <option value="executive" @selected($filters['role_filter'] === 'executive')>কার্যকরী সদস্য</option>
                </select>
            </div>

            <div class="cm-filter-field">
                <label>অবস্থা</label>
                <select name="status" class="js-select2">
                    <option value="">সব অবস্থা</option>
                    <option value="active" @selected($filters['status'] === 'active')>সক্রিয়</option>
                    <option value="inactive" @selected($filters['status'] === 'inactive')>নিষ্ক্রিয়</option>
                </select>
            </div>

            <div class="cm-filter-field wide">
                <label>অনুসন্ধান</label>
                <input class="cm-input" type="search" name="search" value="{{ $filters['search'] }}" maxlength="100"
                    placeholder="নাম, মোবাইল, কর্মস্থল বা কমিটি...">
            </div>

            <div class="cm-filter-actions">
                <button class="cm-btn" type="submit"><i class="fa-solid fa-magnifying-glass"></i> অনুসন্ধান</button>
                <a class="cm-btn cm-btn-light" href="{{ route('admin.committees.members.index') }}"><i class="fa-solid fa-rotate-right"></i> রিসেট</a>
            </div>
        </form>

        <section class="cm-panel">
            <div class="cm-panel-header">
                <h2><i class="fa-solid fa-users"></i> কমিটিতে যুক্ত সদস্যবৃন্দ ({{ system_number($items->total()) }} জন)</h2>
                @can('committees.edit')
                    <div class="cm-panel-tools">
                        <button type="button" class="cm-btn cm-btn-sm cm-btn-green" data-bs-toggle="modal" data-bs-target="#cmQuickAddMemberModal">
                            <i class="fa-solid fa-user-plus"></i> নতুন সদস্য যোগ করুন
                        </button>
                    </div>
                @endcan
            </div>

            <div class="cm-table-wrap">
                <table class="cm-table">
                    <thead>
                        <tr>
                            <th width="34">#</th>
                            <th>সদস্যের নাম</th>
                            <th>কমিটি</th>
                            <th>সংগঠন</th>
                            <th>পদবি</th>
                            <th>কর্মস্থল / প্রতিষ্ঠান</th>
                            <th>মোবাইল</th>
                            <th>অবস্থা</th>
                            @can('committees.edit')<th>কার্যক্রম</th>@endcan
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $idx => $member)
                            <tr>
                                <td>{{ system_number(($items->firstItem() ?? 1) + $idx) }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if ($member->photoUrl())
                                            <img class="cm-avatar" src="{{ $member->photoUrl() }}" alt="">
                                        @else
                                            <span class="cm-avatar">{{ mb_substr($member->displayName(), 0, 1) }}</span>
                                        @endif
                                        <div>
                                            <strong>{{ $member->displayName() }}</strong>
                                            @if ($member->is_top_leader)
                                                <span class="cm-pill pos-primary ms-1">শীর্ষ</span>
                                            @endif
                                            @if ($member->member_code)
                                                <small class="d-block text-muted">{{ $member->member_code }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if ($member->committee)
                                        <a href="{{ route('admin.committees.show', $member->committee) }}" class="fw-semibold text-decoration-none text-primary">
                                            {{ $member->committee->name_bn }}
                                        </a>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ $member->committee?->organization?->acronym ?: ($member->committee?->organization?->displayName() ?? '—') }}</td>
                                <td><span class="cm-pill {{ $member->designationBadgeColor() }}">{{ $member->displayDesignation() }}</span></td>
                                <td>{{ $member->displayWorkplace() }}</td>
                                <td class="text-nowrap">{{ $member->phone ?: '—' }}</td>
                                <td>
                                    <span class="cm-pill {{ $member->status === 'active' ? 'badge-current' : 'badge-former' }}">
                                        {{ $member->statusLabel() }}
                                    </span>
                                </td>
                                @can('committees.edit')
                                    <td>
                                        <div class="cm-actions">
                                            @if ($member->committee)
                                                <button type="button" class="cm-icon-btn" title="সম্পাদনা"
                                                    data-bs-toggle="modal" data-bs-target="#cmEditMemberModal"
                                                    data-action="{{ route('admin.committees.members.update', [$member->committee, $member]) }}"
                                                    data-edit-member="{{ json_encode($member->editModalPayload()) }}">
                                                    <i class="fa-solid fa-pen"></i>
                                                </button>
                                                <form method="POST" action="{{ route('admin.committees.members.destroy', [$member->committee, $member]) }}" data-confirm="সদস্যটিকে কমিটি থেকে অপসারণ করতে চান?">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="cm-icon-btn danger" title="অপসারণ">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                @endcan
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">কোনো কমিটির সদস্য পাওয়া যায়নি।</td>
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

    @can('committees.edit')
        {{-- Quick Add Member to any Committee Modal --}}
        <div class="modal fade cm-modal" id="cmQuickAddMemberModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form class="modal-content" method="POST" action="{{ route('admin.committees.members.quick-store') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa-solid fa-user-plus me-1"></i> কমিটিতে সদস্য যোগ করুন</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="cm-form-grid">
                            <div class="cm-field span-2">
                                <label>কমিটি নির্বাচন করুন <em>*</em></label>
                                <select name="committee_id" class="js-select2" required>
                                    <option value="">কমিটি নির্বাচন করুন</option>
                                    @foreach ($committees as $committee)
                                        <option value="{{ $committee->id }}" @selected((string) $filters['committee_id'] === (string) $committee->id)>
                                            {{ $committee->name_bn }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="cm-field span-2">
                                <label>নিবন্ধিত সদস্য নির্বাচন <em>*</em></label>
                                <select name="member_id" class="js-member-search" required
                                    data-search-url="{{ route('admin.committees.member-search') }}"
                                    data-placeholder="নাম, কোড, মোবাইল বা ইমেইল দিয়ে খুঁজুন...">
                                    <option value=""></option>
                                </select>
                                <small class="text-muted">কমিটির সদস্য হতে অবশ্যই নিবন্ধিত সদস্য হতে হবে।</small>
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
                                <select name="committee_designation_id" class="js-select2" required>
                                    <option value="">পদবি নির্বাচন করুন</option>
                                    @foreach ($designations as $desig)
                                        <option value="{{ $desig->id }}">{{ $desig->localizedName() }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="cm-field">
                                <label class="d-flex align-items-center gap-2 mt-1">
                                    <input type="checkbox" name="is_executive" value="1" checked> কার্যকরী সদস্য
                                </label>
                            </div>
                            <div class="cm-field">
                                <label class="d-flex align-items-center gap-2 mt-1">
                                    <input type="checkbox" name="is_top_leader" value="1"> শীর্ষ নেতৃত্ব
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="cm-btn cm-btn-sm cm-btn-light" data-bs-dismiss="modal">বাতিল</button>
                        <button type="submit" class="cm-btn cm-btn-sm cm-btn-green"><i class="fa-solid fa-check"></i> যুক্ত করুন</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Edit Member Modal --}}
        <div class="modal fade cm-modal" id="cmEditMemberModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form class="modal-content" method="POST" action="">
                    @csrf @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa-solid fa-user-pen me-1"></i> সদস্য হালনাগাদ: <span data-edit-member-name></span></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="cm-form-grid">
                            <div class="cm-field span-2">
                                <div class="border rounded-3 p-2 bg-light small text-secondary">
                                    <div><strong>সদস্য কোড:</strong> <span data-edit-member-code>—</span> | <strong>মোবাইল:</strong> <span data-edit-member-phone>—</span></div>
                                    <div><strong>কর্মস্থল:</strong> <span data-edit-member-workplace>—</span></div>
                                    <small class="text-muted">ব্যক্তিগত তথ্য পরিবর্তন করতে মূল সদস্য প্রোফাইল সম্পাদনা করুন।</small>
                                </div>
                            </div>
                            <div class="cm-field span-2">
                                <label>পদবি নির্বাচন</label>
                                <select name="committee_designation_id" class="js-select2">
                                    <option value="">পদবি নির্বাচন</option>
                                    @foreach ($designations as $desig)
                                        <option value="{{ $desig->id }}">{{ $desig->localizedName() }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="cm-field span-2">
                                <label>অবস্থা</label>
                                <select name="status" class="js-select2">
                                    <option value="active">সক্রিয়</option>
                                    <option value="inactive">নিষ্ক্রিয়</option>
                                </select>
                            </div>
                            <div class="cm-field">
                                <label class="d-flex align-items-center gap-2 mt-1">
                                    <input type="checkbox" name="is_executive" value="1"> কার্যকরী সদস্য
                                </label>
                            </div>
                            <div class="cm-field">
                                <label class="d-flex align-items-center gap-2 mt-1">
                                    <input type="checkbox" name="is_top_leader" value="1"> শীর্ষ নেতৃত্ব
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="cm-btn cm-btn-sm cm-btn-light" data-bs-dismiss="modal">বাতিল</button>
                        <button type="submit" class="cm-btn cm-btn-sm cm-btn-green">সংরক্ষণ</button>
                    </div>
                </form>
            </div>
        </div>
    @endcan
@endsection

@push('scripts')
    <script src="{{ asset('assets/admin/committees.js') }}"></script>
@endpush

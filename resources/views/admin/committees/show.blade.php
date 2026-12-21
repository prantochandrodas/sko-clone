@extends('layouts.admin')
@section('title', $committee->name_bn)

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/committees.css') }}">
@endpush

@section('content')
    @php
        $remainingDays = $committee->remainingDays();
        $remainingLabel = $remainingDays === null ? '—' : ($remainingDays < 0 ? 'মেয়াদ শেষ' : system_number($remainingDays).' দিন');
    @endphp

    <div class="cm-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'Committee Details – কমিটির বিস্তারিত',
            'section' => 'Committee Management',
            'subtitle' => 'নির্বাচিত কমিটির তথ্য, শীর্ষ নেতৃত্ব, পূর্ণাঙ্গ সদস্য তালিকা, ডকুমেন্ট ও যোগাযোগের বিবরণ',
            'icon' => 'fa-id-card',
        ])

        <div class="cm-summary-banner">
            <div class="cm-summary-left">
                <div class="cm-org-badge">
                    <div>
                        <i class="fa-solid fa-book-open"></i>
                        <span>{{ $committee->organization?->acronym ?: 'SKO' }}</span>
                    </div>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <h2>{{ $committee->name_bn }}</h2>
                        <span class="cm-pill {{ $committee->statusBadgeClass() }}">{{ $committee->statusLabel() }}</span>
                        <span class="cm-pill {{ $committee->approvalBadgeClass() }}">{{ $committee->approvalLabel() }}</span>
                    </div>
                    <p>{{ $committee->organizationDisplayName() }}</p>
                </div>
            </div>
            <div class="cm-summary-chips">
                <div class="cm-chip">
                    <i class="fa-solid fa-file-invoice"></i>
                    <div><small>স্মারক নং</small><strong>{{ $committee->reference_no ?: '—' }}</strong></div>
                </div>
                <div class="cm-chip">
                    <i class="fa-regular fa-circle-check"></i>
                    <div><small>অনুমোদন নং</small><strong>{{ $committee->approval_no ?: 'অপেক্ষমাণ' }}</strong></div>
                </div>
                <div class="cm-chip">
                    <i class="fa-solid fa-layer-group"></i>
                    <div><small>সাংগঠনিক স্তর</small><strong>{{ $committee->levelLabel() }}</strong></div>
                </div>
                <div class="cm-chip">
                    <i class="fa-regular fa-calendar-check"></i>
                    <div><small>মেয়াদ শেষ</small><strong>{{ $committee->end_date ? system_date($committee->end_date) : '—' }}</strong></div>
                </div>
            </div>
        </div>

        {{-- 4 Clean Frontend-Matched Tabs --}}
        <div class="cm-nav-tabs">
            <button type="button" class="cm-nav-tab active" data-cm-tab-group="details" data-cm-tab-target="#tab-overview">
                <i class="fa-regular fa-rectangle-list"></i> সারসংক্ষেপ (Overview)
            </button>
            <button type="button" class="cm-nav-tab" data-cm-tab-group="details" data-cm-tab-target="#tab-members" id="btn-tab-members">
                <i class="fa-solid fa-users"></i> সদস্য তালিকা (Members)
            </button>
            <button type="button" class="cm-nav-tab" data-cm-tab-group="details" data-cm-tab-target="#tab-documents">
                <i class="fa-regular fa-file-pdf"></i> গুরুত্বপূর্ণ ডকুমেন্ট
            </button>
            <button type="button" class="cm-nav-tab" data-cm-tab-group="details" data-cm-tab-target="#tab-contact">
                <i class="fa-solid fa-phone-volume"></i> যোগাযোগ ও পরিচিতি
            </button>
        </div>

        {{-- Overview --}}
        <div id="tab-overview" data-cm-pane-group="details">
            <div class="cm-three-col">
                <section class="cm-panel mb-0">
                    <div class="cm-panel-header">
                        <h2><i class="fa-solid fa-circle-info"></i> কমিটির মৌলিক তথ্য</h2>
                    </div>
                    <div class="cm-panel-body">
                        <dl class="cm-kv-list" style="grid-template-columns: 130px 1fr;">
                            <dt>সহযোগী সংগঠন</dt><dd>{{ $committee->organizationDisplayName() }}</dd>
                            <dt>কমিটির ধরন</dt><dd>{{ $committee->committeeType?->localizedName() ?? '—' }}</dd>
                            <dt>সাংগঠনিক স্তর</dt><dd>{{ $committee->levelLabel() }}</dd>
                            <dt>বিভাগ</dt><dd>{{ $committee->division?->displayName() ?? '—' }}</dd>
                            <dt>জেলা</dt><dd>{{ $committee->district?->displayName() ?? '—' }}</dd>
                            <dt>উপজেলা/থানা</dt><dd>{{ $committee->upazila?->displayName() ?? '—' }}</dd>
                            <dt>কার্যকাল</dt><dd>{{ $committee->localizedTenure() }}</dd>
                            <dt>মেয়াদ শেষ</dt><dd>{{ $committee->end_date ? system_date($committee->end_date) : '—' }}</dd>
                            <dt>স্মারক নং</dt><dd>{{ $committee->reference_no ?: '—' }}</dd>
                        </dl>
                    </div>
                </section>

                <section class="cm-panel mb-0">
                    <div class="cm-panel-body">
                        <div class="cm-hero-card">
                            <div class="cm-org-badge">
                                <div>
                                    <i class="fa-solid fa-landmark"></i>
                                    <span>{{ $committee->organization?->acronym ?: 'SKO' }}</span>
                                </div>
                            </div>
                            <h3>{{ $committee->name_bn }}</h3>
                            <p class="mb-0 small text-muted fw-bold">{{ $committee->localizedTenure() }}</p>
                        </div>
                        <div class="cm-mini-stats">
                            <div class="cm-mini-stat cm-stat-blue"><i class="fa-solid fa-users"></i><small>মোট সদস্য</small><strong>{{ system_number($committee->displayMemberCount()) }}</strong></div>
                            <div class="cm-mini-stat cm-stat-green"><i class="fa-solid fa-user-tie"></i><small>কার্যকরী</small><strong>{{ system_number($committee->displayExecutiveMemberCount()) }}</strong></div>
                            <div class="cm-mini-stat cm-stat-purple"><i class="fa-regular fa-calendar-days"></i><small>কার্যকাল</small><strong>{{ $committee->termDurationLabel() }}</strong></div>
                            <div class="cm-mini-stat cm-stat-orange"><i class="fa-solid fa-hourglass-half"></i><small>অবশিষ্ট</small><strong>{{ $remainingLabel }}</strong></div>
                        </div>
                    </div>
                </section>

                <section class="cm-panel mb-0">
                    <div class="cm-panel-header">
                        <h2><i class="fa-solid fa-bolt"></i> দ্রুত কার্যক্রম</h2>
                    </div>
                    <div class="cm-panel-body">
                        <div class="cm-action-stack">
                            @can('committees.edit')
                                <a class="cm-btn cm-btn-sm cm-btn-soft-green" href="{{ route('admin.committees.edit', $committee) }}">
                                    <i class="fa-solid fa-pen-to-square"></i> কমিটি সম্পাদনা
                                </a>
                                <button type="button" class="cm-btn cm-btn-sm cm-btn-soft-blue" data-bs-toggle="modal" data-bs-target="#cmAddMemberModal">
                                    <i class="fa-solid fa-user-plus"></i> সদস্য যোগ করুন
                                </button>
                                <button type="button" class="cm-btn cm-btn-sm cm-btn-soft-purple" data-bs-toggle="modal" data-bs-target="#cmAddDocModal">
                                    <i class="fa-solid fa-upload"></i> ডকুমেন্ট আপলোড
                                </button>
                            @endcan
                            <div class="cm-action-stack-2">
                                <a class="cm-btn cm-btn-sm cm-btn-light" target="_blank" rel="noopener" href="{{ route('admin.committees.show.print', $committee) }}">
                                    <i class="fa-solid fa-print"></i> প্রিন্ট
                                </a>
                                <a class="cm-btn cm-btn-sm cm-btn-soft-red" href="{{ route('admin.committees.show.pdf', $committee) }}">
                                    <i class="fa-solid fa-file-pdf"></i> PDF
                                </a>
                            </div>
                            @can('committees.approve')
                                <div class="cm-action-stack-2">
                                    @if ($committee->approval_status !== 'approved')
                                        <button type="button" class="cm-btn cm-btn-sm cm-btn-green"
                                            data-bs-toggle="modal" data-bs-target="#cmApprovalModal"
                                            data-action="{{ route('admin.committees.approval.decide', $committee) }}"
                                            data-decision="approve"
                                            data-committee-name="{{ $committee->name_bn }}"
                                            data-approval-no="{{ $committee->approval_no }}">
                                            <i class="fa-solid fa-check"></i> অনুমোদন
                                        </button>
                                    @endif
                                    @if ($committee->approval_status !== 'rejected')
                                        <button type="button" class="cm-btn cm-btn-sm cm-btn-soft-red"
                                            data-bs-toggle="modal" data-bs-target="#cmApprovalModal"
                                            data-action="{{ route('admin.committees.approval.decide', $committee) }}"
                                            data-decision="reject"
                                            data-committee-name="{{ $committee->name_bn }}">
                                            <i class="fa-solid fa-xmark"></i> প্রত্যাখ্যান
                                        </button>
                                    @endif
                                </div>
                            @endcan
                            @if ($committee->is_active && $committee->isApproved())
                                <a class="cm-btn cm-btn-sm cm-btn-light w-100" target="_blank" rel="noopener" href="{{ route('frontend.committee-details', $committee) }}">
                                    <i class="fa-solid fa-globe"></i> ওয়েবসাইটে দেখুন
                                </a>
                            @endif
                            <a class="cm-btn cm-btn-sm cm-btn-light w-100" href="{{ route('admin.committees.index') }}">
                                <i class="fa-solid fa-arrow-left"></i> তালিকায় ফিরে যান
                            </a>
                        </div>
                    </div>
                </section>
            </div>

            <div class="cm-two-col">
                <section class="cm-panel mb-0">
                    <div class="cm-panel-header">
                        <h2><i class="fa-solid fa-user-tie"></i> শীর্ষ নেতৃত্ব</h2>
                    </div>
                    <div class="cm-panel-body">
                        <div class="row g-2">
                            @forelse ($topLeaders as $leader)
                                <div class="col-md-6">
                                    <div class="cm-leader-card">
                                        @if ($leader->photoUrl())
                                            <img src="{{ $leader->photoUrl() }}" alt="{{ $leader->displayName() }}">
                                        @else
                                            <span class="cm-leader-ph">{{ mb_substr($leader->displayName(), 0, 1) }}</span>
                                        @endif
                                        <div class="min-w-0">
                                            <span class="cm-pill {{ $leader->designationBadgeColor() }} mb-1">{{ $leader->displayDesignation() }}</span>
                                            <strong class="d-block text-truncate">{{ $leader->displayName() }}</strong>
                                            <small class="text-muted d-block text-truncate">{{ $leader->displayWorkplace() }}</small>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted small mb-0">কোনো শীর্ষ নেতৃত্ব নির্ধারণ করা হয়নি।</p>
                            @endforelse
                        </div>
                    </div>
                </section>

                <section class="cm-panel mb-0">
                    <div class="cm-panel-header">
                        <h2><i class="fa-solid fa-sitemap"></i> কমিটির কাঠামো</h2>
                    </div>
                    <div class="cm-panel-body">
                        <div class="cm-org-chart">
                            <div class="cm-org-node primary">
                                {{ $hierarchy['top']['title'] }}
                                <small>({{ system_number($hierarchy['top']['count']) }} জন)</small>
                            </div>
                            @if (! empty($hierarchy['second']))
                                <div class="cm-org-row">
                                    @foreach ($hierarchy['second'] as $node)
                                        <div class="cm-org-node">{{ $node['title'] }}<small>({{ system_number($node['count']) }} জন)</small></div>
                                    @endforeach
                                </div>
                            @endif
                            @if (! empty($hierarchy['third']))
                                <div class="cm-org-row">
                                    @foreach ($hierarchy['third'] as $node)
                                        <div class="cm-org-node">{{ $node['title'] }}<small>({{ system_number($node['count']) }} জন)</small></div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </section>
            </div>
        </div>

        {{-- Members Tab --}}
        <div id="tab-members" class="d-none" data-cm-pane-group="details">
            <section class="cm-panel">
                <div class="cm-panel-header">
                    <h2><i class="fa-solid fa-users"></i> পূর্ণাঙ্গ সদস্য তালিকা ({{ system_number($committee->committeeMembers->count()) }} জন)</h2>
                    @can('committees.edit')
                        <div class="cm-panel-tools">
                            <button type="button" class="cm-btn cm-btn-sm cm-btn-light" data-bs-toggle="modal" data-bs-target="#cmImportModal">
                                <i class="fa-solid fa-file-csv"></i> CSV ইমপোর্ট
                            </button>
                            <button type="button" class="cm-btn cm-btn-sm cm-btn-green" data-bs-toggle="modal" data-bs-target="#cmAddMemberModal">
                                <i class="fa-solid fa-plus"></i> সদস্য যোগ করুন
                            </button>
                        </div>
                    @endcan
                </div>
                <div class="cm-table-wrap">
                    <table class="cm-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>সদস্যের নাম</th>
                                <th>পদবি</th>
                                <th>কর্মস্থল / প্রতিষ্ঠান</th>
                                <th>মোবাইল</th>
                                <th>অবস্থা</th>
                                @can('committees.edit')<th>কার্যক্রম</th>@endcan
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($committee->committeeMembers as $idx => $member)
                                <tr>
                                    <td>{{ system_number($idx + 1) }}</td>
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
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="cm-pill {{ $member->designationBadgeColor() }}">{{ $member->displayDesignation() }}</span></td>
                                    <td>{{ $member->displayWorkplace() }}</td>
                                    <td>{{ $member->phone ?: '—' }}</td>
                                    <td><span class="cm-pill badge-current">{{ $member->statusLabel() }}</span></td>
                                    @can('committees.edit')
                                        <td>
                                            <div class="cm-actions">
                                                <button type="button" class="cm-icon-btn"
                                                    data-bs-toggle="modal" data-bs-target="#cmEditMemberModal"
                                                    data-action="{{ route('admin.committees.members.update', [$committee, $member]) }}"
                                                    data-edit-member="{{ json_encode($member->editModalPayload()) }}">
                                                    <i class="fa-solid fa-pen"></i>
                                                </button>
                                                <form method="POST" action="{{ route('admin.committees.members.destroy', [$committee, $member]) }}" data-confirm="সদস্যটিকে অপসারণ করতে চান?">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="cm-icon-btn danger"><i class="fa-solid fa-trash-can"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    @endcan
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
        <div id="tab-documents" class="d-none" data-cm-pane-group="details">
            <section class="cm-panel">
                <div class="cm-panel-header">
                    <h2><i class="fa-regular fa-file-pdf"></i> গুরুত্বপূর্ণ ডকুমেন্ট</h2>
                    @can('committees.edit')
                        <button type="button" class="cm-btn cm-btn-sm cm-btn-green" data-bs-toggle="modal" data-bs-target="#cmAddDocModal">
                            <i class="fa-solid fa-upload"></i> নতুন নথি আপলোড
                        </button>
                    @endcan
                </div>
                <div class="cm-panel-body">
                    <div class="cm-doc-grid">
                        @forelse ($committee->documents as $doc)
                            <div class="cm-doc-card">
                                <div class="cm-doc-top">
                                    <span class="cm-doc-icon {{ $doc->isPdf() ? 'pdf' : ($doc->isImage() ? 'img' : 'file') }}">
                                        <i class="fa-solid {{ $doc->isPdf() ? 'fa-file-pdf' : ($doc->isImage() ? 'fa-file-image' : 'fa-file') }}"></i>
                                    </span>
                                    <div class="cm-doc-meta">
                                        <strong>{{ $doc->title }}</strong>
                                        <small>{{ $doc->typeLabel() }} • {{ $doc->humanSize() }}</small>
                                    </div>
                                </div>
                                <div class="cm-actions justify-content-end">
                                    <a class="cm-icon-btn" href="{{ route('admin.committees.documents.download', [$committee, $doc]) }}"><i class="fa-solid fa-download"></i></a>
                                    @can('committees.edit')
                                        <form method="POST" action="{{ route('admin.committees.documents.destroy', [$committee, $doc]) }}" data-confirm="নথিটি মুছে ফেলতে চান?">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="cm-icon-btn danger"><i class="fa-solid fa-trash-can"></i></button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        @empty
                            <p class="text-muted mb-0">কোনো ডকুমেন্ট সংযুক্ত করা হয়নি।</p>
                        @endforelse
                    </div>
                </div>
            </section>
        </div>

        {{-- Contact & Description Tab --}}
        <div id="tab-contact" class="d-none" data-cm-pane-group="details">
            <div class="cm-two-col">
                <section class="cm-panel mb-0">
                    <div class="cm-panel-header">
                        <h2><i class="fa-solid fa-book-open"></i> সংক্ষিপ্ত পরিচিতি</h2>
                    </div>
                    <div class="cm-panel-body">
                        <p class="mb-2"><strong>বাংলা:</strong> {{ $committee->description_bn ?: '—' }}</p>
                        <p class="mb-0"><strong>English:</strong> {{ $committee->description_en ?: '—' }}</p>
                    </div>
                </section>

                <section class="cm-panel mb-0">
                    <div class="cm-panel-header">
                        <h2><i class="fa-solid fa-phone-volume"></i> যোগাযোগের তথ্য</h2>
                    </div>
                    <div class="cm-panel-body">
                        <dl class="cm-kv-list" style="grid-template-columns: 120px 1fr;">
                            <dt>কার্যালয়</dt><dd>{{ $contact['address'] ?: '—' }}</dd>
                            <dt>ফোন</dt><dd>{{ $contact['phone'] ?: '—' }}</dd>
                            <dt>ইমেইল</dt><dd>{{ $contact['email'] ?: '—' }}</dd>
                            <dt>ওয়েবসাইট</dt><dd>{{ $contact['website'] ?: '—' }}</dd>
                        </dl>
                    </div>
                </section>
            </div>
        </div>
    </div>

    @include('admin.committees._modals', ['committee' => $committee, 'designations' => $designations])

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
    @endcan
@endsection

@push('scripts')
    <script src="{{ asset('assets/admin/committees.js') }}"></script>
    <script>
        if (window.location.hash === '#members') {
            jQuery('#btn-tab-members').trigger('click');
        }
    </script>
@endpush

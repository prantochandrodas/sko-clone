@extends('layouts.admin')
@section('title', 'কমিটি সদস্য আবেদন তালিকা')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/committees.css') }}">
@endpush

@section('content')
    <div class="cm-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'Committee Member Applications – কমিটি সদস্য আবেদন',
            'section' => 'Committee Management',
            'subtitle' => 'একটি কমিটির জন্য একাধিক সদস্যের আবেদন, স্তরভিত্তিক সদস্যপদ চার্জ হিসাব এবং অনুমোদন ব্যবস্থাপনা',
            'icon' => 'fa-file-signature',
        ])

        @include('admin.committees._top-tabs', ['activeTab' => 'member-applications'])

        <div class="cm-stats-grid" style="grid-template-columns: repeat(5, minmax(0, 1fr));">
            <a class="cm-stat-card cm-stat-blue" href="{{ route('admin.committees.member-applications.index') }}">
                <i class="fa-solid fa-file-signature"></i>
                <div>
                    <h3>মোট আবেদন</h3>
                    <strong>{{ system_number($stats['total']) }} টি</strong>
                </div>
            </a>
            <a class="cm-stat-card cm-stat-orange" href="{{ route('admin.committees.member-applications.index', ['approval_status' => 'pending']) }}">
                <i class="fa-solid fa-hourglass-half"></i>
                <div>
                    <h3>অপেক্ষমাণ</h3>
                    <strong>{{ system_number($stats['pending']) }} টি</strong>
                </div>
            </a>
            <a class="cm-stat-card cm-stat-green" href="{{ route('admin.committees.member-applications.index', ['approval_status' => 'approved']) }}">
                <i class="fa-regular fa-circle-check"></i>
                <div>
                    <h3>অনুমোদিত</h3>
                    <strong>{{ system_number($stats['approved']) }} টি</strong>
                </div>
            </a>
            <a class="cm-stat-card cm-stat-red" href="{{ route('admin.committees.member-applications.index', ['approval_status' => 'rejected']) }}">
                <i class="fa-regular fa-circle-xmark"></i>
                <div>
                    <h3>প্রত্যাখ্যাত</h3>
                    <strong>{{ system_number($stats['rejected']) }} টি</strong>
                </div>
            </a>
            <a class="cm-stat-card cm-stat-purple" href="{{ route('admin.committees.member-applications.index', ['payment_status' => 'unpaid']) }}">
                <i class="fa-solid fa-bangladeshi-taka-sign"></i>
                <div>
                    <h3>বকেয়া চার্জ</h3>
                    <strong>{{ system_number((float) $stats['unpaid_amount']) }} ৳</strong>
                </div>
            </a>
        </div>

        <form method="GET" action="{{ route('admin.committees.member-applications.index') }}" class="cm-filter-bar">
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
                            {{ $committee->displayNameWithOrganization('bn') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="cm-filter-field">
                <label>অনুমোদন অবস্থা</label>
                <select name="approval_status" class="js-select2">
                    <option value="">সব অবস্থা</option>
                    @foreach ($approvalStatuses as $key => $info)
                        <option value="{{ $key }}" @selected($filters['approval_status'] === $key)>{{ $info['bn'] }}</option>
                    @endforeach
                </select>
            </div>

            <div class="cm-filter-field">
                <label>পেমেন্ট অবস্থা</label>
                <select name="payment_status" class="js-select2">
                    <option value="">সব পেমেন্ট</option>
                    @foreach ($paymentStatuses as $key => $info)
                        <option value="{{ $key }}" @selected($filters['payment_status'] === $key)>{{ $info['bn'] }}</option>
                    @endforeach
                </select>
            </div>

            <div class="cm-filter-field wide">
                <label>অনুসন্ধান</label>
                <input class="cm-input" type="search" name="search" value="{{ $filters['search'] }}" maxlength="100"
                    placeholder="আবেদন নং, কমিটি বা সদস্যের নাম/মোবাইল...">
            </div>

            <div class="cm-filter-actions">
                <button class="cm-btn" type="submit"><i class="fa-solid fa-magnifying-glass"></i> অনুসন্ধান</button>
                <a class="cm-btn cm-btn-light" href="{{ route('admin.committees.member-applications.index') }}"><i class="fa-solid fa-rotate-right"></i> রিসেট</a>
            </div>
        </form>

        <section class="cm-panel">
            <div class="cm-panel-header">
                <h2><i class="fa-solid fa-list-check"></i> আবেদন তালিকা ({{ system_number($items->total()) }} টি)</h2>
                @can('committee-applications.create')
                    <div class="cm-panel-tools">
                        <a href="{{ route('admin.committees.member-applications.create') }}" class="cm-btn cm-btn-sm cm-btn-green">
                            <i class="fa-solid fa-plus"></i> নতুন সদস্য আবেদন
                        </a>
                    </div>
                @endcan
            </div>

            <div class="cm-table-wrap">
                <table class="cm-table">
                    <thead>
                        <tr>
                            <th width="34">#</th>
                            <th>আবেদন নং</th>
                            <th>কমিটি</th>
                            <th>সাংগঠনিক স্তর</th>
                            <th>সদস্য সংখ্যা</th>
                            <th>প্রতি সদস্য চার্জ</th>
                            <th>মোট প্রদেয়</th>
                            <th>পেমেন্ট</th>
                            <th>অনুমোদন</th>
                            <th>কার্যক্রম</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $idx => $app)
                            <tr>
                                <td>{{ system_number(($items->firstItem() ?? 1) + $idx) }}</td>
                                <td>
                                    <strong>{{ $app->application_no ?: '#'.$app->id }}</strong>
                                    <small class="d-block text-muted">{{ system_date($app->created_at) }}</small>
                                </td>
                                <td>
                                    @if ($app->committee)
                                        <strong>{{ $app->committee->displayNameWithOrganization('bn') }}</strong>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>
                                    @if ($app->committeeLevel)
                                        <span class="cm-pill {{ $app->committeeLevel->badge_color }}">{{ $app->committeeLevel->localizedName() }}</span>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="text-nowrap fw-semibold">{{ system_number($app->member_count) }} জন</td>
                                <td class="text-nowrap">{{ system_number((float) $app->unit_charge, 2) }} ৳</td>
                                <td class="text-nowrap fw-bold text-primary">{{ system_number((float) $app->total_charge, 2) }} ৳</td>
                                <td><span class="cm-pill {{ $app->paymentBadgeClass() }}">{{ $app->paymentLabel() }}</span></td>
                                <td>
                                    <span class="cm-pill {{ $app->approvalBadgeClass() }}">{{ $app->approvalLabel() }}</span>
                                    @if ($app->approval_status === 'pending' && $app->approvals->isNotEmpty())
                                        <small class="d-block text-muted">{{ $app->approvals->last()->level?->localizedName() }} অনুমোদিত</small>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <button type="button" class="cm-btn cm-btn-sm cm-btn-light js-view-document"
                                            data-url="{{ route('admin.committees.member-applications.document', $app) }}"
                                            data-filename="{{ $app->application_no ?: 'application-'.$app->id }}"
                                            title="কমিটি তালিকা দেখুন" aria-label="কমিটি তালিকা দেখুন">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>
                                        <a href="{{ route('admin.committees.member-applications.show', $app) }}" class="cm-btn cm-btn-sm cm-btn-green text-nowrap">
                                            <i class="fa-solid fa-arrow-up-right-from-square"></i> বিস্তারিত
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-5 text-muted">কোনো সদস্য আবেদন পাওয়া যায়নি।</td>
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

    <div class="modal fade cm-modal" id="documentModal" tabindex="-1" aria-labelledby="documentModalTitle" aria-hidden="true" data-no-translate>
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="documentModalTitle">কমিটি তালিকা</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="বন্ধ করুন"></button>
                </div>
                <div class="modal-body" id="documentBody" style="overflow:auto;background:#e9ecef"></div>
                <div class="modal-footer">
                    <button type="button" class="cm-btn cm-btn-sm cm-btn-light" id="documentPrint" disabled><i class="fa-solid fa-print"></i> প্রিন্ট</button>
                    <button type="button" class="cm-btn cm-btn-sm cm-btn-green" id="documentPdf" disabled><i class="fa-solid fa-file-pdf"></i> PDF ডাউনলোড</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/admin/committees.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspdf@4.2.1/dist/jspdf.umd.min.js"></script>
    <script src="{{ asset('assets/admin/application-document.js') }}"></script>
@endpush

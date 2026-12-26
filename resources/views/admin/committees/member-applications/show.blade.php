@extends('layouts.admin')
@section('title', 'কমিটি সদস্য আবেদন বিস্তারিত')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/committees.css') }}">
@endpush

@section('content')
    <div class="cm-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'আবেদন নং: '.($application->application_no ?: '#'.$application->id),
            'section' => 'Committee Management',
            'subtitle' => $application->committee?->displayNameWithOrganization('bn') ?? 'কমিটি সদস্য আবেদন',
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

        <div class="cm-two-col">
            <section class="cm-panel">
                <div class="cm-panel-header">
                    <h2><i class="fa-solid fa-circle-info"></i> আবেদনের তথ্য</h2>
                </div>
                <div class="cm-panel-body">
                    <dl class="cm-kv-list mb-0">
                        <dt>আবেদন নং</dt><dd><strong>{{ $application->application_no ?: '#'.$application->id }}</strong></dd>
                        <dt>কমিটি</dt>
                        <dd>
                            @if ($application->committee)
                                <a @can('committees.view') href="{{ route('admin.committees.show', $application->committee) }}" @endcan class="fw-semibold text-decoration-none text-primary">
                                    {{ $application->committee->displayNameWithOrganization('bn') }}
                                </a>
                            @else
                                —
                            @endif
                        </dd>
                        <dt>সাংগঠনিক স্তর</dt>
                        <dd>
                            @if ($application->committeeLevel)
                                <span class="cm-pill {{ $application->committeeLevel->badge_color }}">{{ $application->committeeLevel->localizedName() }}</span>
                            @else
                                —
                            @endif
                        </dd>
                        <dt>আবেদনকারী</dt><dd>{{ $application->applicant?->name ?: '—' }}</dd>
                        <dt>আবেদনের তারিখ</dt><dd>{{ system_datetime($application->created_at) }}</dd>
                        <dt>মন্তব্য</dt><dd>{{ $application->note ?: '—' }}</dd>
                        @if ($application->approved_at)
                            <dt>সিদ্ধান্ত গ্রহণকারী</dt><dd>{{ $application->approver?->name ?: '—' }}</dd>
                            <dt>সিদ্ধান্তের তারিখ</dt><dd>{{ system_datetime($application->approved_at) }}</dd>
                            <dt>সিদ্ধান্ত মন্তব্য</dt><dd>{{ $application->approval_note ?: '—' }}</dd>
                        @endif
                    </dl>
                </div>
            </section>

            <section class="cm-panel">
                <div class="cm-panel-header">
                    <h2><i class="fa-solid fa-money-check-dollar"></i> চার্জ ও অনুমোদন অবস্থা</h2>
                </div>
                <div class="cm-panel-body">
                    <dl class="cm-kv-list mb-3">
                        <dt>প্রতি সদস্য চার্জ</dt><dd>{{ system_number((float) $application->unit_charge, 2) }} ৳</dd>
                        <dt>মোট সদস্য</dt><dd>{{ system_number($application->member_count) }} জন</dd>
                        <dt>মোট প্রদেয়</dt><dd class="fw-bold text-primary fs-5">{{ system_number((float) $application->total_charge, 2) }} ৳</dd>
                        <dt>পেমেন্ট অবস্থা</dt><dd><span class="cm-pill {{ $application->paymentBadgeClass() }}">{{ $application->paymentLabel() }}</span></dd>
                        <dt>অনুমোদন অবস্থা</dt><dd><span class="cm-pill {{ $application->approvalBadgeClass() }}">{{ $application->approvalLabel() }}</span></dd>
                    </dl>

                    @if ($application->approval_status === 'pending')
                        @can('committee-applications.approve')
                            @if ($authority)
                            <div class="border-top pt-3">
                                <form method="POST" action="{{ route('admin.committees.member-applications.decide', $application) }}" class="d-grid gap-2">
                                    @csrf
                                    <div class="cm-field">
                                        <label for="app-approval-note">অনুমোদন / প্রত্যাখ্যান মন্তব্য (ঐচ্ছিক)</label>
                                        <textarea id="app-approval-note" name="approval_note" maxlength="1000" placeholder="মন্তব্য লিখুন..."></textarea>
                                    </div>
                                    <div class="d-flex flex-wrap gap-2">
                                        <button type="submit" name="decision" value="approve" class="cm-btn cm-btn-green flex-grow-1"
                                            onclick="return confirm('{{ $authority['final'] ? 'চূড়ান্ত অনুমোদন করে সকল সদস্যকে কমিটিতে যুক্ত করতে চান?' : 'এই আবেদনটি অনুমোদন করতে চান?' }}')">
                                            <i class="fa-solid fa-check"></i> {{ $authority['final'] ? 'চূড়ান্ত অনুমোদন ও কমিটিতে যুক্ত করুন' : $authorityLevel?->localizedName().' স্তর থেকে অনুমোদন' }}
                                        </button>
                                        <button type="submit" name="decision" value="reject" class="cm-btn cm-btn-soft-red"
                                            onclick="return confirm('এই আবেদনটি প্রত্যাখ্যান করতে চান?')">
                                            <i class="fa-solid fa-xmark"></i> প্রত্যাখ্যান
                                        </button>
                                    </div>
                                </form>
                            </div>
                            @endif
                        @endcan
                    @endif
                </div>
            </section>
        </div>

        @if ($application->approvals->isNotEmpty())
            <section class="cm-panel mt-3">
                <div class="cm-panel-header">
                    <h2><i class="fa-solid fa-list-check"></i> অনুমোদনের ধাপ</h2>
                </div>
                <div class="cm-table-wrap">
                    <table class="cm-table">
                        <thead>
                            <tr><th>স্তর</th><th>সিদ্ধান্ত</th><th>কে করেছেন</th><th>কবে</th><th>মন্তব্য</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($application->approvals as $step)
                                <tr>
                                    <td>{{ $step->level?->localizedName() ?? 'অ্যাডমিন' }}{{ $step->is_final ? ' (চূড়ান্ত)' : '' }}</td>
                                    <td>{{ $step->decision === 'approve' ? 'অনুমোদিত' : 'প্রত্যাখ্যাত' }}</td>
                                    <td>{{ $step->user?->name ?: '—' }}</td>
                                    <td class="text-nowrap">{{ system_datetime($step->created_at) }}</td>
                                    <td>{{ $step->note ?: '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif

        <section class="cm-panel mt-3">
            <div class="cm-panel-header">
                <h2><i class="fa-solid fa-users"></i> আবেদনকৃত সদস্যবৃন্দ ({{ system_number($application->items->count()) }} জন)</h2>
            </div>
            <div class="cm-table-wrap">
                <table class="cm-table">
                    <thead>
                        <tr>
                            <th width="34">#</th>
                            <th>সদস্যের নাম</th>
                            <th>সদস্য কোড</th>
                            <th>পদবি</th>
                            <th>কর্মস্থল / প্রতিষ্ঠান</th>
                            <th>মোবাইল</th>
                            <th>ধরন</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($application->items as $idx => $item)
                            <tr>
                                <td>{{ system_number($idx + 1) }}</td>
                                <td><strong>{{ $item->member?->name_bn ?: ($item->member?->name_en ?? '—') }}</strong></td>
                                <td>{{ $item->member?->member_code ?: '—' }}</td>
                                <td>
                                    @if ($item->designation)
                                        <span class="cm-pill {{ $item->designation->badge_color }}">{{ $item->designation->localizedName() }}</span>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ $item->member?->institution ?: '—' }}</td>
                                <td class="text-nowrap">{{ $item->member?->phone ?: '—' }}</td>
                                <td>
                                    @if ($item->is_top_leader)
                                        <span class="cm-pill pos-primary me-1">শীর্ষ</span>
                                    @endif
                                    @if ($item->is_executive)
                                        <span class="cm-pill pos-executive">কার্যকরী</span>
                                    @endif
                                    @if (! $item->is_top_leader && ! $item->is_executive)
                                        <span class="cm-pill pos-general">সাধারণ</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">কোনো সদস্য পাওয়া যায়নি।</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div class="cm-footer-bar">
            <a class="cm-btn cm-btn-light" href="{{ route('admin.committees.member-applications.index') }}">
                <i class="fa-solid fa-arrow-left"></i> আবেদন তালিকায় ফিরুন
            </a>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/admin/committees.js') }}"></script>
@endpush

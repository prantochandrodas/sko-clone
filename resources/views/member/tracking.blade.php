@extends('layouts.member', [
    'pageTitle' => ui('আবেদন ট্র্যাকিং'),
])

@section('content')
@php
    $selectedOrg = $selected?->organization;
    $selectedLogo = $selectedOrg?->logo_path ? asset($selectedOrg->logo_path) : asset('assets/member/assets/images/logo.png');
    $selectedStatus = $selected?->application_status ?? 'pending';
    $selectedTypeLabel = $selected ? (membership_type_name($selected->member_type) ?: '—') : '—';
    $reviewHistory = is_array($selected?->review_history) ? $selected->review_history : [];
@endphp

<div class="page tracking-page">
    <section class="tracking-hero" aria-labelledby="trackingTitle">
        <div class="tracking-hero__content">
            <div class="tracking-breadcrumb">
                <a href="{{ route('member.dashboard') }}">{{ ui('সদস্য পোর্টাল') }}</a>
                <i class="fa-solid fa-chevron-right"></i>
                <span>{{ ui('আবেদন ট্র্যাকিং') }}</span>
            </div>
            <div class="tracking-hero__title">
                <i class="fa-solid fa-file-circle-check" aria-hidden="true"></i>
                <div>
                    <h1 id="trackingTitle">{{ ui('সদস্যপদ আবেদন ট্র্যাকিং') }}</h1>
                    <p>{{ ui('আপনার সংগঠনভিত্তিক সদস্যপদ আবেদনের বর্তমান অবস্থা, পর্যালোচনা মন্তব্য এবং অনুমোদন ইতিহাস এখানে দেখুন।') }}</p>
                </div>
            </div>
        </div>
        <div class="tracking-hero__art" aria-hidden="true">
            <i class="fa-solid fa-magnifying-glass-chart"></i>
            <span class="tracking-hero__art-check"><i class="fa-solid fa-list-check"></i></span>
        </div>
    </section>

    <section class="tracking-stats" aria-label="{{ ui('আবেদনের পরিসংখ্যান') }}">
        <article class="tracking-stat tracking-stat--blue">
            <span class="tracking-stat__icon"><i class="fa-regular fa-rectangle-list"></i></span>
            <div><small>{{ ui('মোট আবেদন') }}</small><strong>{{ $counts['total'] }}</strong></div>
        </article>
        <article class="tracking-stat tracking-stat--green">
            <span class="tracking-stat__icon"><i class="fa-regular fa-circle-check"></i></span>
            <div><small>{{ ui('অনুমোদিত') }}</small><strong>{{ $counts['approved'] }}</strong></div>
        </article>
        <article class="tracking-stat tracking-stat--orange">
            <span class="tracking-stat__icon"><i class="fa-regular fa-hourglass-half"></i></span>
            <div><small>{{ ui('পর্যালোচনাধীন') }}</small><strong>{{ $counts['review'] }}</strong></div>
        </article>
        <article class="tracking-stat tracking-stat--purple">
            <span class="tracking-stat__icon"><i class="fa-solid fa-arrows-rotate"></i></span>
            <div><small>{{ ui('সংশোধন প্রয়োজন') }}</small><strong>{{ $counts['correction'] }}</strong></div>
        </article>
        <article class="tracking-stat tracking-stat--red">
            <span class="tracking-stat__icon"><i class="fa-regular fa-circle-xmark"></i></span>
            <div><small>{{ ui('বাতিল') }}</small><strong>{{ $counts['rejected'] }}</strong></div>
        </article>
    </section>

    @if($selected)
        <section class="tracking-feature-grid">
            <article class="panel tracking-current-panel">
                <div class="panel__head tracking-panel-head">
                    <div>
                        <h2><i class="fa-regular fa-circle-dot"></i> {{ ui('নির্বাচিত আবেদনের বর্তমান অবস্থা') }}</h2>
                    </div>
                    <span class="tracking-app-chip">{{ ui('সদস্য নম্বর') }}: <b>{{ $selected->code() ?? ($member->member_code ?: '#' . $selected->id) }}</b></span>
                </div>

                <div class="tracking-current-card">
                    <div class="tracking-org">
                        <div class="tracking-org__logo"><img src="{{ $selectedLogo }}" alt="{{ $selectedOrg?->displayName() }}"></div>
                        <div>
                            <h3>{{ $selectedOrg?->displayName() ?? ui('সংগঠন') }}</h3>
                            <span class="tracking-kind">{{ $selectedTypeLabel }}</span>
                        </div>
                    </div>

                    <div class="tracking-current-info">
                        <div class="tracking-current-status">
                            {{ ui('আবেদনের বর্তমান অবস্থা') }}:
                            <span class="pill {{ $selectedStatus === 'approved' ? 'pill--success' : ($selectedStatus === 'rejected' ? 'pill--danger' : 'pill--info') }}">
                                {{ ui((string) $selectedStatus) }}
                            </span>
                        </div>
                        <dl>
                            <div>
                                <dt><i class="fa-regular fa-calendar"></i> {{ ui('আবেদনের তারিখ') }}</dt>
                                <dd>{{ $selected->created_at?->format('d M, Y') ?? '—' }}</dd>
                            </div>
                            <div>
                                <dt><i class="fa-regular fa-id-card"></i> {{ ui('সদস্যের ধরন') }}</dt>
                                <dd>{{ $selectedTypeLabel }}</dd>
                            </div>
                            <div>
                                <dt><i class="fa-regular fa-calendar-check"></i> {{ ui('মেয়াদ') }}</dt>
                                <dd>{{ $selected->expires_at?->format('d M, Y') ?? '—' }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                @php
                    $isSubmitted = true;
                    $isReviewed = in_array($selectedStatus, ['approved', 'rejected', 'correction'], true) || $selected->reviewed_at !== null;
                    $isApproved = $selectedStatus === 'approved';
                @endphp
                <ol class="tracking-progress" aria-label="{{ ui('আবেদনের অগ্রগতির ধাপসমূহ') }}">
                    <li class="{{ $isSubmitted ? 'is-done' : '' }}">
                        <span class="tracking-progress__dot"><i class="fa-solid fa-check"></i></span>
                        <b>{{ ui('আবেদন জমা') }}</b>
                        <small>{{ $selected->created_at?->format('d M, Y') }}</small>
                    </li>
                    <li class="{{ $isReviewed ? 'is-done' : 'is-current' }}">
                        <span class="tracking-progress__dot"><i class="fa-solid fa-magnifying-glass"></i></span>
                        <b>{{ ui('তথ্য যাচাই') }}</b>
                        <small>{{ $selected->reviewed_at?->format('d M, Y') ?? ui('চলমান') }}</small>
                    </li>
                    <li class="{{ $isApproved ? 'is-done' : ($selectedStatus === 'correction' ? 'is-current' : '') }}">
                        <span class="tracking-progress__dot"><i class="fa-solid fa-users"></i></span>
                        <b>{{ $selectedStatus === 'rejected' ? ui('বাতিল') : ($selectedStatus === 'correction' ? ui('সংশোধন প্রয়োজন') : ui('অনুমোদন')) }}</b>
                        <small>{{ $selected->reviewed_at?->format('d M, Y') ?? ui('অপেক্ষমাণ') }}</small>
                    </li>
                    <li class="{{ $isApproved ? 'is-done' : '' }}">
                        <span class="tracking-progress__dot"><i class="fa-regular fa-address-card"></i></span>
                        <b>{{ ui('সদস্যপদ প্রদান') }}</b>
                        <small>{{ $selected->starts_at?->format('d M, Y') ?? ($isApproved ? ui('সম্পন্ন') : ui('অপেক্ষমাণ')) }}</small>
                    </li>
                </ol>

                @if($selected->review_note)
                    <div class="tracking-update">
                        <i class="fa-solid fa-comment-dots"></i>
                        <span>{{ ui('পর্যালোচনা মন্তব্য') }}: <b>{{ $selected->review_note }}</b></span>
                    </div>
                @endif
            </article>

            <aside class="panel tracking-summary-panel">
                <div class="panel__head">
                    <div><h2><i class="fa-solid fa-building-user"></i> {{ ui('আবেদনের সংক্ষিপ্ত তথ্য') }}</h2></div>
                </div>
                <dl class="tracking-summary-list">
                    <div><dt><i class="fa-regular fa-user"></i> {{ ui('আবেদনকারী') }}</dt><dd>{{ $member->displayName() }}</dd></div>
                    <div><dt><i class="fa-regular fa-id-badge"></i> {{ ui('সদস্য আইডি') }}</dt><dd>{{ $member->member_code ?: 'SKO-' . $member->id }}</dd></div>
                    <div><dt><i class="fa-solid fa-building"></i> {{ ui('সংগঠন') }}</dt><dd>{{ $selectedOrg?->displayName() ?? '—' }}</dd></div>
                    <div><dt><i class="fa-solid fa-users"></i> {{ ui('সদস্যের ধরন') }}</dt><dd>{{ $selectedTypeLabel }}</dd></div>
                    <div><dt><i class="fa-regular fa-calendar"></i> {{ ui('আবেদনের তারিখ') }}</dt><dd>{{ $selected->created_at?->format('d M, Y') ?? '—' }}</dd></div>
                </dl>
                @if(count($reviewHistory) > 0)
                    <div style="margin-top: 16px;">
                        <h3 style="font-size: 0.9rem; margin-bottom: 8px;">{{ ui('পর্যালোচনার ইতিহাস') }}</h3>
                        <ul class="tracking-history-log" style="list-style:none;padding:0;margin:0;display:grid;gap:8px;">
                            @foreach(array_reverse($reviewHistory) as $entry)
                                <li style="font-size:0.84rem;background:#f8fafc;padding:8px 10px;border-radius:8px;border:1px solid #e2e8f0;">
                                    <strong>{{ ui((string) ($entry['status'] ?? '')) }}</strong>
                                    @if(!empty($entry['note']))
                                        <div>{{ $entry['note'] }}</div>
                                    @endif
                                    @if(!empty($entry['at']))
                                        <small style="color:#64748b;">{{ $entry['at'] }}</small>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </aside>
        </section>
    @endif

    <section class="tracking-list-grid">
        <article class="panel tracking-list-panel">
            <div class="tracking-list-heading">
                <div class="panel__head">
                    <div>
                        <h2><i class="fa-solid fa-rectangle-list"></i> {{ ui('আমার সকল আবেদনসমূহ') }}</h2>
                        <p>{{ ui('সংগঠনভিত্তিক সব সদস্যপদ আবেদনের তালিকা') }}</p>
                    </div>
                </div>
                <a class="btn btn--primary btn--sm" href="{{ route('member.application') }}"><i class="fa-solid fa-plus"></i> {{ ui('নতুন আবেদন') }}</a>
            </div>

            <div class="tracking-table-wrap">
                <table class="table tracking-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ ui('সদস্য নম্বর') }}</th>
                            <th>{{ ui('সংগঠন') }}</th>
                            <th>{{ ui('সদস্যের ধরন') }}</th>
                            <th>{{ ui('আবেদনের তারিখ') }}</th>
                            <th>{{ ui('বর্তমান অবস্থা') }}</th>
                            <th>{{ ui('কার্যক্রম') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($applications as $index => $app)
                            <tr>
                                <td data-label="#">{{ $index + 1 }}</td>
                                <td data-label="{{ ui('সদস্য নম্বর') }}"><b>{{ $app->code() ?? ($member->member_code ?: '#' . $app->id) }}</b></td>
                                <td data-label="{{ ui('সংগঠন') }}">{{ $app->organization?->displayName() ?? '—' }}</td>
                                <td data-label="{{ ui('সদস্যের ধরন') }}">{{ membership_type_name($app->member_type) ?: '—' }}</td>
                                <td data-label="{{ ui('আবেদনের তারিখ') }}">{{ $app->created_at?->format('d M, Y') ?? '—' }}</td>
                                <td data-label="{{ ui('বর্তমান অবস্থা') }}">
                                    <span class="pill {{ $app->application_status === 'approved' ? 'pill--success' : ($app->application_status === 'rejected' ? 'pill--danger' : 'pill--info') }}">
                                        {{ ui((string) $app->application_status) }}
                                    </span>
                                </td>
                                <td data-label="{{ ui('কার্যক্রম') }}">
                                    <a class="btn btn--outline btn--sm" href="{{ route('member.tracking', ['organization' => $app->organization_id]) }}">
                                        <i class="fa-regular fa-eye"></i> {{ ui('দেখুন') }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">{{ ui('কোনো আবেদন পাওয়া যায়নি।') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>
    </section>

    <section class="panel" style="padding:24px;margin-top:20px">
        <div class="panel__head"><h2>{{ ui('Service and welfare request status') }}</h2></div>
        <div class="tracking-table-wrap"><table class="table tracking-table">
            <thead><tr><th>#</th><th>{{ ui('Subject') }}</th><th>{{ ui('Request type') }}</th><th>{{ ui('Organization') }}</th><th>{{ ui('Submitted') }}</th><th>{{ ui('Current status') }}</th><th>{{ ui('Admin note') }}</th></tr></thead>
            <tbody>
                @forelse ($serviceRequests as $serviceRequest)
                    <tr><td>{{ system_number($serviceRequests->firstItem() + $loop->index) }}</td><td>{{ $serviceRequest->subject }}</td><td>{{ ui($serviceRequest->type) }}</td><td>{{ $serviceRequest->organization?->displayName() ?? '—' }}</td><td>{{ system_datetime($serviceRequest->created_at) }}</td><td><span class="pill {{ $serviceRequest->status === 'completed' ? 'pill--success' : ($serviceRequest->status === 'rejected' ? 'pill--danger' : 'pill--info') }}">{{ ui($serviceRequest->status) }}</span></td><td>{{ $serviceRequest->admin_note ?: '—' }}</td></tr>
                @empty
                    <tr><td colspan="7" class="text-center">{{ ui('No service requests submitted yet') }}</td></tr>
                @endforelse
            </tbody>
        </table></div>
        {{ pagination_links($serviceRequests) }}
    </section>
</div>
@endsection

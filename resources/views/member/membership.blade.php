@extends('layouts.member', [
    'pageTitle' => ui('আমার সংগঠন ও সদস্যপদ'),
])

@section('content')
@php
    $appsCount = $applications->count();
    $approvedCount = $approved->count();
    $rolesCount = ($member->current_organizational_post ? 1 : 0) + ($member->previous_organizational_post ? 1 : 0);
@endphp

<div class="page membership-page">
    <header class="membership-hero">
        <div class="membership-hero__copy">
            <nav class="membership-crumb" aria-label="Breadcrumb">
                <a href="{{ route('member.dashboard') }}">{{ ui('সদস্য পোর্টাল') }}</a>
                <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                <b aria-current="page">{{ ui('আমার সংগঠন ও সদস্যপদ') }}</b>
            </nav>
            <h1>
                <span class="membership-hero__icon" aria-hidden="true"><i class="fa-solid fa-people-group"></i></span>
                <span class="membership-hero__title">
                    {{ ui('আমার সংগঠন ও সদস্যপদ') }}
                    <small>({{ ui('My Organizations & Memberships') }})</small>
                </span>
            </h1>
            <p>{{ ui('আপনি বর্তমানে যুক্ত থাকা সংগঠনসমূহের সদস্যপদ, মেয়াদ, পদবি ও নির্ধারিত ফি তালিকা এখানে দেখতে পারবেন।') }}</p>
        </div>
        <img class="membership-hero__art" src="{{ asset('assets/member/assets/images/hero-art.svg') }}" alt="" width="600" height="240" aria-hidden="true">
    </header>

    <section class="membership-stats" aria-label="{{ ui('সদস্যপদের সারসংক্ষেপ') }}">
        <button class="membership-stat" type="button" data-stat-go="memberships:all">
            <span class="membership-stat__icon"><i class="fa-solid fa-people-group"></i></span>
            <span class="membership-stat__text"><small>{{ ui('মোট সংগঠন') }}</small><strong>{{ $appsCount }}</strong></span>
        </button>
        <button class="membership-stat" type="button" data-stat-go="memberships:active">
            <span class="membership-stat__icon"><i class="fa-solid fa-id-card"></i></span>
            <span class="membership-stat__text"><small>{{ ui('সক্রিয় সদস্যপদ') }}</small><strong>{{ $approvedCount }}</strong></span>
        </button>
        <button class="membership-stat" type="button" data-stat-go="memberships:renewal">
            <span class="membership-stat__icon"><i class="fa-regular fa-clock"></i></span>
            <span class="membership-stat__text"><small>{{ ui('শীঘ্রই মেয়াদ শেষ') }}</small><strong>{{ $expiringSoonCount }}</strong></span>
        </button>
        <button class="membership-stat" type="button" data-stat-go="roles">
            <span class="membership-stat__icon"><i class="fa-solid fa-award"></i></span>
            <span class="membership-stat__text"><small>{{ ui('সাংগঠনিক পদবি') }}</small><strong>{{ $rolesCount }}</strong></span>
        </button>
        <button class="membership-stat" type="button" data-stat-go="applications">
            <span class="membership-stat__icon"><i class="fa-regular fa-file-lines"></i></span>
            <span class="membership-stat__text"><small>{{ ui('মোট আবেদন') }}</small><strong>{{ $appsCount }}</strong></span>
        </button>
    </section>

    <div class="membership-layout">
        <div class="membership-main">
            <div class="membership-tabs-wrap" id="tabsWrap">
                <div class="membership-tabs" role="tablist" aria-label="{{ ui('সদস্যপদ বিভাগ') }}">
                    <button class="membership-tab" id="tab-memberships" type="button" role="tab" aria-selected="true" aria-controls="panel-memberships">
                        <i class="fa-solid fa-users" aria-hidden="true"></i><span>{{ ui('আমার সদস্যপদসমূহ') }}</span>
                    </button>
                    <button class="membership-tab" id="tab-roles" type="button" role="tab" aria-selected="false" aria-controls="panel-roles" tabindex="-1">
                        <i class="fa-solid fa-sitemap" aria-hidden="true"></i><span>{{ ui('সাংগঠনিক পদবি') }}</span>
                    </button>
                    <button class="membership-tab" id="tab-applications" type="button" role="tab" aria-selected="false" aria-controls="panel-applications" tabindex="-1">
                        <i class="fa-regular fa-file-lines" aria-hidden="true"></i><span>{{ ui('আবেদনসমূহের অবস্থা') }}</span>
                    </button>
                    <button class="membership-tab" id="tab-history" type="button" role="tab" aria-selected="false" aria-controls="panel-history" tabindex="-1">
                        <i class="fa-solid fa-tags" aria-hidden="true"></i><span>{{ ui('নির্ধারিত ফি তালিকা') }}</span>
                    </button>
                </div>
            </div>

            <section class="membership-panel is-active" id="panel-memberships" role="tabpanel" aria-labelledby="tab-memberships" tabindex="0">
                <div class="membership-list" id="membershipList">
                    @forelse($applications as $app)
                        @php
                            $org = $app->organization;
                            $orgLogo = $org?->logo_path ? asset($org->logo_path) : asset('assets/member/assets/images/logo.png');
                            $isApproved = $app->application_status === 'approved';
                            $isExpiring = $app->expires_at && $app->expires_at->isFuture() && $app->expires_at->diffInDays(now()) <= 45;
                            $isExpired = $app->expires_at && $app->expires_at->isPast();
                            $code = $app->code() ?? ($member->member_code ?: 'SKO-' . $member->id);
                            $typeLabel = membership_type_name($app->member_type) ?: ui('সাধারণ সদস্য');
                        @endphp
                        <article class="membership-card" data-status="{{ ($isExpiring || $isExpired) ? 'renewal' : ($isApproved ? 'active' : 'pending') }}">
                            <div class="membership-card__logo">
                                <img src="{{ $orgLogo }}" alt="{{ $org?->displayName() }}" width="76" height="76">
                            </div>
                            <div class="membership-card__body">
                                <h2 class="membership-card__title">
                                    {{ $org?->displayName() ?? ui('সংগঠন') }}
                                    @if($org?->category === 'associate')
                                        <span class="membership-tag membership-tag--partner">{{ ui('সহযোগী সংগঠন') }}</span>
                                    @elseif($org)
                                        <span class="membership-tag membership-tag--central">{{ ui('কেন্দ্রীয় সংগঠন') }}</span>
                                    @endif
                                </h2>
                                <dl class="membership-data">
                                    <div>
                                        <dt><i class="fa-regular fa-id-badge" aria-hidden="true"></i>{{ ui('সদস্য নম্বর') }}</dt>
                                        <dd>
                                            <b>{{ $code }}</b>
                                            <button class="membership-copy" type="button" data-member-copy="{{ $code }}" aria-label="{{ ui('কপি করুন') }}">
                                                <i class="fa-regular fa-copy"></i>
                                            </button>
                                        </dd>
                                    </div>
                                    <div>
                                        <dt><i class="fa-regular fa-calendar" aria-hidden="true"></i>{{ ui('সদস্যপদ মেয়াদ') }}</dt>
                                        <dd>
                                            @if($app->starts_at || $app->expires_at)
                                                {{ $app->starts_at?->format('d M, Y') ?? '—' }} – {{ $app->expires_at?->format('d M, Y') ?? ui('চলমান') }}
                                            @else
                                                {{ ui('অনুমোদন সাপেক্ষে নির্ধারিত হবে') }}
                                            @endif
                                        </dd>
                                    </div>
                                </dl>
                            </div>
                            <div class="membership-card__side">
                                @if($isExpired)
                                    <span class="membership-status membership-status--warn"><i class="fa-regular fa-clock" aria-hidden="true"></i> {{ ui('মেয়াদ শেষ') }}</span>
                                @elseif($isExpiring)
                                    <span class="membership-status membership-status--warn"><i class="fa-regular fa-clock" aria-hidden="true"></i> {{ ui('নবায়ন প্রয়োজন') }}</span>
                                @elseif($isApproved)
                                    <span class="membership-status membership-status--ok"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> {{ ui('সক্রিয়') }}</span>
                                @else
                                    <span class="membership-status membership-status--warn"><i class="fa-regular fa-hourglass-half" aria-hidden="true"></i> {{ ui((string) $app->application_status) }}</span>
                                @endif
                                <div class="membership-role">
                                    <small>{{ ui('সদস্যের ধরন') }}</small>
                                    <b><i class="fa-regular fa-user" aria-hidden="true"></i> {{ $typeLabel }}</b>
                                </div>
                            </div>
                            <div class="membership-actions">
                                <button class="membership-action" type="button" data-membership-details="app-{{ $app->id }}" aria-expanded="false" aria-controls="details-app-{{ $app->id }}">
                                    <i class="fa-regular fa-eye" aria-hidden="true"></i><span>{{ ui('বিস্তারিত দেখুন') }}</span>
                                </button>
                                @if($isApproved)
                                    <a class="membership-action" href="{{ route('member.id-card', ['organization' => $org?->id]) }}">
                                        <i class="fa-solid fa-id-card" aria-hidden="true"></i><span>{{ ui('সদস্যপদ কার্ড') }}</span>
                                    </a>
                                @endif
                                @if($isExpiring || $isExpired)
                                    <a class="membership-action membership-action--primary" href="{{ route('member.payment', ['organization' => $org?->id]) }}">
                                        <i class="fa-solid fa-credit-card" aria-hidden="true"></i><span>{{ ui('ফি পরিশোধ করুন') }}</span>
                                    </a>
                                @endif
                            </div>
                            <div class="membership-card__details" id="details-app-{{ $app->id }}" hidden>
                                <h3><i class="fa-solid fa-circle-info" aria-hidden="true"></i> {{ ui('সদস্যপদের বিস্তারিত তথ্য') }}</h3>
                                <ul>
                                    <li><span>{{ ui('সদস্যের ধরন') }}</span><b>{{ $typeLabel }}</b></li>
                                    <li><span>{{ ui('পর্যালোচনা তারিখ') }}</span><b>{{ $app->reviewed_at?->format('d M, Y') ?? '—' }}</b></li>
                                    <li><span>{{ ui('মেয়াদ শেষ') }}</span><b>{{ $app->expires_at?->format('d M, Y') ?? '—' }}</b></li>
                                    <li><span>{{ ui('অবস্থা') }}</span><b>{{ ui((string) $app->application_status) }}</b></li>
                                </ul>
                            </div>
                        </article>
                    @empty
                        <div class="membership-empty">
                            <i class="fa-regular fa-folder-open" aria-hidden="true"></i>
                            <p>{{ ui('এখনও কোনো সংগঠন সদস্যপদ রেকর্ড পাওয়া যায়নি।') }}</p>
                        </div>
                    @endforelse
                </div>
            </section>

            <section class="membership-panel" id="panel-roles" role="tabpanel" aria-labelledby="tab-roles" tabindex="0" hidden>
                <div class="membership-box">
                    <h2><i class="fa-solid fa-award" aria-hidden="true"></i> {{ ui('সাংগঠনিক পদবি') }}</h2>
                    <ul class="membership-rows">
                        <li>
                            <div>
                                <b>{{ ui('বর্তমান সাংগঠনিক পদবি') }}</b>
                                <small>{{ $member->organizationNames() ?: ui('শিক্ষক কর্মচারী ঐক্যজোট') }}</small>
                            </div>
                            <span class="membership-tag membership-tag--leader">
                                {{ $member->current_organizational_post ?: ui('সাধারণ সদস্য') }}
                            </span>
                        </li>
                        @if($member->previous_organizational_post)
                            <li>
                                <div>
                                    <b>{{ ui('পূর্ববর্তী সাংগঠনিক পদবি') }}</b>
                                    <small>{{ ui('সাংগঠনিক অভিজ্ঞতা') }}</small>
                                </div>
                                <span class="membership-tag">{{ $member->previous_organizational_post }}</span>
                            </li>
                        @endif
                    </ul>
                </div>
            </section>

            <section class="membership-panel" id="panel-applications" role="tabpanel" aria-labelledby="tab-applications" tabindex="0" hidden>
                <div class="membership-box">
                    <h2><i class="fa-regular fa-file-lines" aria-hidden="true"></i> {{ ui('আবেদনসমূহের অবস্থা') }}</h2>
                    <ul class="membership-rows">
                        @forelse($applications as $app)
                            <li>
                                <div>
                                    <b>{{ $app->organization?->displayName() ?? ui('সংগঠন') }}</b>
                                    <small>{{ membership_type_name($app->member_type) }} · {{ $app->created_at?->format('d M, Y') }}</small>
                                </div>
                                <a class="btn btn--outline btn--sm" href="{{ route('member.tracking', ['organization' => $app->organization_id]) }}">
                                    {{ ui((string) $app->application_status) }}
                                </a>
                            </li>
                        @empty
                            <li>
                                <div><b>{{ ui('কোনো আবেদন পাওয়া যায়নি') }}</b></div>
                            </li>
                        @endforelse
                    </ul>
                </div>
            </section>

            <section class="membership-panel" id="panel-history" role="tabpanel" aria-labelledby="tab-history" tabindex="0" hidden>
                <div class="membership-box">
                    <h2><i class="fa-solid fa-tags" aria-hidden="true"></i> {{ ui('নির্ধারিত ফি তালিকা') }}</h2>
                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>{{ ui('শিরোনাম') }}</th>
                                    <th>{{ ui('বিস্তারিত') }}</th>
                                    <th>{{ ui('ধরন') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($fees as $fee)
                                    <tr>
                                        <td><b>{{ $fee->localized('title') }}</b></td>
                                        <td>{{ $fee->localized('subtitle') ?: '—' }}</td>
                                        <td>{{ $fee->is_note ? ui('নির্দেশনা') : ui('ফি তালিকা') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3">{{ ui('কোনো নির্ধারিত ফি তালিকা পাওয়া যায়নি।') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>

        <aside class="membership-aside">
            <section class="membership-box">
                <h2><i class="fa-solid fa-bolt" aria-hidden="true"></i> {{ ui('দ্রুত কার্যক্রম') }}</h2>
                <div class="membership-quick">
                    <a href="{{ route('member.payment') }}"><i class="fa-solid fa-credit-card"></i><span>{{ ui('সদস্য ফি পরিশোধ') }}</span></a>
                    <a href="{{ route('member.tracking') }}"><i class="fa-solid fa-list-check"></i><span>{{ ui('আবেদন ট্র্যাকিং') }}</span></a>
                    <a href="{{ route('member.id-card') }}"><i class="fa-solid fa-id-card"></i><span>{{ ui('ডিজিটাল আইডি কার্ড') }}</span></a>
                    <a href="{{ route('member.payment-history') }}"><i class="fa-solid fa-clock-rotate-left"></i><span>{{ ui('পেমেন্ট ইতিহাস') }}</span></a>
                </div>
            </section>
        </aside>
    </div>
</div>
@endsection

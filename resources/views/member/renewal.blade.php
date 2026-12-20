@extends('layouts.member', [
    'pageTitle' => ui('সদস্যপদ নবায়ন'),
])

@section('content')
@php
    $firstApp = $applications->first();
    $expiryDate = $firstApp?->expires_at;
    $daysRemaining = $expiryDate ? (int) now()->diffInDays($expiryDate, false) : null;
@endphp

<div class="page rn">
    <header class="rn-hero" aria-labelledby="renewTitle">
        <div class="rn-hero__icon" aria-hidden="true"><i class="fa-solid fa-arrows-rotate"></i></div>
        <div class="rn-hero__copy">
            <h1 id="renewTitle">
                {{ ui('সদস্যপদ নবায়ন') }}
                <span>({{ ui('Membership Renewal') }})</span>
                <span class="member-design-badge">{{ ui('ডাটাবেজ + ডিজাইন প্রিভিউ') }}</span>
            </h1>
            <p>{{ ui('আপনার সংগঠনভিত্তিক সদস্যপদের বর্তমান মেয়াদ ও নির্ধারিত নবায়ন ফি এখানে দেখুন এবং পেমেন্ট পাতা থেকে ফি পরিশোধ করুন।') }}</p>
        </div>
        <div class="rn-hero__art" aria-hidden="true">
            <div class="rn-cal">
                <i class="fa-regular fa-calendar-check"></i>
                <b>{{ $expiryDate?->format('Y') ?? now()->format('Y') }}</b>
                <span><i class="fa-solid fa-check"></i> {{ ui('নবায়ন') }}</span>
            </div>
        </div>
    </header>

    <div class="member-flash" style="margin-bottom: 18px;">
        <i class="fa-solid fa-palette"></i>
        <div>
            <strong>{{ ui('মেয়াদ ও ফি তালিকা ডাটাবেজ থেকে প্রদর্শিত হচ্ছে।') }}</strong>
            <span>{{ ui('স্বতন্ত্র নবায়ন আবেদন অনুমোদন ও অটো-মেয়াদ বৃদ্ধির ওয়ার্কফ্লো পরবর্তী ধাপে যুক্ত হবে। ফি পরিশোধের জন্য সরাসরি "ফি পরিশোধ" পাতা ব্যবহার করতে পারবেন।') }}</span>
        </div>
    </div>

    <ol class="rn-steps" aria-label="{{ ui('নবায়নের ধাপ') }}">
        <li class="is-active" aria-current="step"><b>১</b><span><strong>{{ ui('সদস্যপদ নির্বাচন') }}</strong><small>(Select Membership)</small></span></li>
        <li><b>২</b><span><strong>{{ ui('তথ্য যাচাই') }}</strong><small>(Verify Information)</small></span></li>
        <li><b>৩</b><span><strong>{{ ui('ফি পরিশোধ') }}</strong><small>(Payment)</small></span></li>
        <li><b>৪</b><span><strong>{{ ui('নবায়ন সম্পন্ন') }}</strong><small>(Renewal Complete)</small></span></li>
    </ol>

    <div class="rn-grid">
        <section class="rn-card rn-member" aria-label="{{ ui('সদস্যের সংক্ষিপ্ত তথ্য') }}">
            <h2 class="rn-tab"><i class="fa-regular fa-user"></i> {{ ui('সদস্যের সংক্ষিপ্ত তথ্য') }}</h2>
            <div class="rn-member__body">
                <div class="rn-member__photo">
                    <img src="{{ $member->photo_path ? asset($member->photo_path) : asset('assets/member/assets/images/member-avatar.jpg') }}" alt="{{ $member->displayName() }}" width="96" height="96">
                    <span class="rn-verified"><i class="fa-solid fa-check"></i></span>
                </div>
                <div class="rn-member__info">
                    <h3>{{ $member->displayName() }}</h3>
                    <p class="rn-member__id"><i class="fa-regular fa-id-badge"></i> {{ ui('সদস্য আইডি') }} : <b>{{ $member->member_code ?: 'SKO-' . $member->id }}</b></p>
                    @if($member->phone)
                        <a href="tel:{{ $member->phone }}"><i class="fa-solid fa-phone"></i> {{ $member->phone }}</a>
                    @endif
                    @if($member->email)
                        <a href="mailto:{{ $member->email }}"><i class="fa-regular fa-envelope"></i> {{ $member->email }}</a>
                    @endif
                </div>
            </div>
        </section>

        <section class="rn-card rn-status" aria-label="{{ ui('সদস্যপদের অবস্থা') }}">
            <div class="rn-status__top">
                <h2><i class="fa-regular fa-calendar-days"></i> {{ ui('আপনার সদস্যপদের অবস্থা') }}</h2>
                <span class="rn-badge"><i class="fa-solid fa-circle-check"></i> {{ ui((string) $member->status) }}</span>
            </div>
            <div class="rn-status__body">
                <div class="rn-status__rows">
                    <p><i class="fa-regular fa-calendar-check"></i><span>{{ ui('বর্তমান মেয়াদ') }}</span><b>{{ $firstApp?->starts_at?->format('d M, Y') ?? '—' }} – {{ $expiryDate?->format('d M, Y') ?? ui('চলমান') }}</b></p>
                    <p class="is-deadline"><i class="fa-regular fa-clock"></i><span>{{ ui('মেয়াদ শেষ তারিখ') }}</span><b>{{ $expiryDate?->format('d M, Y') ?? '—' }}</b></p>
                </div>
                <div class="rn-days">
                    <div class="rn-days__ring"><strong>{{ $daysRemaining !== null ? max(0, $daysRemaining) : '—' }}</strong></div>
                    <span>{{ ui('দিন বাকি') }}</span>
                </div>
            </div>
        </section>

        <section class="rn-card rn-select" aria-labelledby="selTitle">
            <header class="rn-card__head">
                <h2 id="selTitle"><i class="fa-solid fa-people-group"></i> {{ ui('আমার সংগঠনভিত্তিক সদস্যপদসমূহ') }}</h2>
                <span class="rn-chip">৳ {{ number_format((float) (is_object($defaultFee) ? $defaultFee->amount : ($defaultFee ?? 500)), 0) }}</span>
            </header>

            <div class="rn-orgs">
                @forelse($applications as $app)
                    @php
                        $org = $app->organization;
                        $typeLabel = membership_type_name($app->member_type) ?: ui('সাধারণ সদস্য');
                    @endphp
                    <div class="rn-org">
                        <span class="rn-org__name">
                            <span class="rn-logo"><img src="{{ $org?->logo_path ? asset($org->logo_path) : asset('assets/member/assets/images/logo.png') }}" alt="" width="40" height="40"></span>
                            <b>{{ $org?->displayName() ?? ui('সংগঠন') }}</b>
                        </span>
                        <span class="rn-org__cell" data-label="{{ ui('সদস্য নম্বর') }}"><b>{{ $app->code() ?? ($member->member_code ?: '#' . $app->id) }}</b></span>
                        <span class="rn-org__cell" data-label="{{ ui('ধরন') }}">{{ $typeLabel }}</span>
                        <span class="rn-org__cell" data-label="{{ ui('মেয়াদ') }}">{{ $app->expires_at?->format('d M, Y') ?? ui('চলমান') }}</span>
                        <span class="rn-org__cell rn-org__state">
                            <a href="{{ route('member.payment', ['organization' => $org?->id]) }}" class="btn btn--primary btn--sm">
                                <i class="fa-solid fa-credit-card"></i> {{ ui('নবায়ন ফি দিন') }}
                            </a>
                        </span>
                    </div>
                @empty
                    <p style="padding: 12px 0;">{{ ui('কোনো সদস্যপদ রেকর্ড পাওয়া যায়নি।') }}</p>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection

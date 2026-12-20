@extends('layouts.member', [
    'pageTitle' => ui('বিজ্ঞপ্তি ও বার্তা'),
])

@section('content')
@php
    $totalFeedCount = $notices->count() + $news->count() + $instructions->count() + $applications->count() + $payments->count();
@endphp

<div class="page notifications-page">
    <section class="nt-hero">
        <div class="nt-hero__copy">
            <nav class="nt-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('member.dashboard') }}">{{ ui('সদস্য পোর্টাল') }}</a>
                <i class="fa-solid fa-chevron-right"></i>
                <b>{{ ui('বিজ্ঞপ্তি ও বার্তা') }}</b>
            </nav>
            <div class="nt-hero__title">
                <span><i class="fa-regular fa-bell"></i></span>
                <div>
                    <h1>{{ ui('বিজ্ঞপ্তি, নির্দেশনা ও আপডেট') }}</h1>
                    <p>{{ ui('কেন্দ্রীয় নোটিশ, নির্দেশনা, সংবাদ এবং আপনার আবেদন ও পেমেন্ট সংক্রান্ত সাম্প্রতিক আপডেট এখানে দেখুন।') }}</p>
                </div>
            </div>
        </div>
        <div class="nt-hero__art" aria-hidden="true">
            <div class="nt-envelope"><i class="fa-regular fa-envelope"></i><b>{{ $totalFeedCount }}</b></div>
        </div>
    </section>

    <section class="nt-stats" aria-label="{{ ui('বিজ্ঞপ্তির সারসংক্ষেপ') }}">
        <article class="nt-stat nt-stat--blue"><i class="fa-regular fa-bell"></i><div><span>{{ ui('বিজ্ঞপ্তি') }}</span><b>{{ $notices->count() }}</b></div></article>
        <article class="nt-stat nt-stat--pink"><i class="fa-solid fa-bullhorn"></i><div><span>{{ ui('কেন্দ্রীয় নির্দেশনা') }}</span><b>{{ $instructions->count() }}</b></div></article>
        <article class="nt-stat nt-stat--green"><i class="fa-regular fa-file-lines"></i><div><span>{{ ui('আবেদন আপডেট') }}</span><b>{{ $applications->count() }}</b></div></article>
        <article class="nt-stat nt-stat--purple"><i class="fa-regular fa-newspaper"></i><div><span>{{ ui('সংবাদ') }}</span><b>{{ $news->count() }}</b></div></article>
        <article class="nt-stat nt-stat--orange"><i class="fa-solid fa-wallet"></i><div><span>{{ ui('পেমেন্ট আপডেট') }}</span><b>{{ $payments->count() }}</b></div></article>
    </section>

    <div class="member-flash" style="margin-bottom: 18px;">
        <i class="fa-solid fa-circle-info"></i>
        <div>
            <strong>{{ ui('আপনার যুক্ত সংগঠনসমূহের নোটিশ, নির্দেশনা ও সংবাদ এখানে প্রদর্শিত হচ্ছে।') }}</strong>
            <span>{{ ui('পঠিত/অপঠিত সংরক্ষণ এবং ব্যক্তিগত মেসেজিং ইনবক্স পরবর্তী ধাপে যুক্ত করা হবে।') }}</span>
        </div>
    </div>

    <form method="GET" action="{{ route('member.notifications') }}" class="nt-toolbar" style="margin-bottom:16px;background:#fff;padding:12px 16px;border-radius:14px;border:1px solid #e2e8f0;display:flex;gap:12px;align-items:center;flex-wrap:wrap;">
        <label for="ntOrgFilter" style="font-weight:700;font-size:13px;color:#0f172a;">{{ ui('সংগঠন অনুযায়ী দেখুন') }}:</label>
        <div style="min-width:240px;flex:1;max-width:340px;">
            <select id="ntOrgFilter" name="organization" class="js-select2" onchange="this.form.submit()">
                <option value="">{{ ui('আমার সকল সংগঠন ও কেন্দ্রীয়') }}</option>
                @foreach ($member->organizations as $org)
                    <option value="{{ $org->id }}" @selected((int) ($selectedOrganizationId ?? 0) === (int) $org->id)>
                        {{ $org->displayName() }}
                    </option>
                @endforeach
            </select>
        </div>
        @if(!empty($selectedOrganizationId))
            <a href="{{ route('member.notifications') }}" class="btn btn--outline btn--sm">{{ ui('Reset') }}</a>
        @endif
    </form>

    <div class="nt-layout">
        <section class="nt-panel nt-list-panel" aria-label="{{ ui('বিজ্ঞপ্তি বোর্ড') }}">
            <div class="nt-list">
                @foreach($notices as $notice)
                    <a href="{{ route('frontend.notices.show', $notice) }}" target="_blank" rel="noopener" class="nt-item" style="text-decoration:none;">
                        <span class="nt-item__icon nt-icon--pink"><i class="fa-solid fa-bullhorn"></i></span>
                        <span class="nt-item__content">
                            <b>{{ $notice->localized('title') }}</b>
                            <small>{{ \Illuminate\Support\Str::limit(strip_tags($notice->safeDescription()), 90) }}</small>
                        </span>
                        <span class="nt-item__meta">
                            <em class="nt-tag nt-tag--pink">{{ ui('বিজ্ঞপ্তি') }}</em>
                            <time>{{ system_date($notice->published_date ?? $notice->created_at) }}</time>
                        </span>
                    </a>
                @endforeach

                @foreach($instructions as $instruction)
                    <a href="{{ route('frontend.central-instructions') }}" target="_blank" rel="noopener" class="nt-item" style="text-decoration:none;">
                        <span class="nt-item__icon nt-icon--blue"><i class="fa-solid fa-scroll"></i></span>
                        <span class="nt-item__content">
                            <b>{{ $instruction->localized('title') }}</b>
                            <small>{{ $instruction->targetLabel() }}</small>
                        </span>
                        <span class="nt-item__meta">
                            <em class="nt-tag nt-tag--blue">{{ ui('নির্দেশনা') }}</em>
                            <time>{{ system_date($instruction->issued_date ?? $instruction->created_at) }}</time>
                        </span>
                    </a>
                @endforeach

                @foreach($applications as $app)
                    <a href="{{ route('member.tracking', ['organization' => $app->organization_id]) }}" class="nt-item" style="text-decoration:none;">
                        <span class="nt-item__icon nt-icon--green"><i class="fa-regular fa-file-lines"></i></span>
                        <span class="nt-item__content">
                            <b>{{ $app->organization?->displayName() ?? ui('সংগঠন') }} — {{ ui((string) $app->application_status) }}</b>
                            <small>{{ $app->review_note ?: ui('সদস্যপদ আবেদন অবস্থা হালনাগাদ') }}</small>
                        </span>
                        <span class="nt-item__meta">
                            <em class="nt-tag nt-tag--green">{{ ui('আবেদন') }}</em>
                            <time>{{ $app->updated_at?->format('d M, Y') }}</time>
                        </span>
                    </a>
                @endforeach

                @foreach($payments as $payment)
                    <a href="{{ route('member.payment-history') }}" class="nt-item" style="text-decoration:none;">
                        <span class="nt-item__icon nt-icon--orange"><i class="fa-solid fa-wallet"></i></span>
                        <span class="nt-item__content">
                            <b>{{ $payment->transaction_id }} — ৳ {{ number_format((float) $payment->amount, 2) }}</b>
                            <small>{{ $payment->organization?->displayName() ?? '' }} · {{ ui((string) $payment->payment_status) }}</small>
                        </span>
                        <span class="nt-item__meta">
                            <em class="nt-tag nt-tag--orange">{{ ui('পেমেন্ট') }}</em>
                            <time>{{ $payment->date?->format('d M, Y') ?? $payment->created_at?->format('d M, Y') }}</time>
                        </span>
                    </a>
                @endforeach

                @if($totalFeedCount === 0)
                    <div class="nt-empty">
                        <i class="fa-regular fa-bell-slash"></i>
                        <b>{{ ui('কোনো বিজ্ঞপ্তি বা আপডেট পাওয়া যায়নি') }}</b>
                    </div>
                @endif
            </div>
        </section>

        <aside class="nt-side">
            <section class="nt-panel nt-detail-panel">
                <header class="nt-panel-head">
                    <h2><i class="fa-regular fa-newspaper"></i> {{ ui('সাম্প্রতিক সংবাদ') }}</h2>
                </header>
                <div style="display:grid;gap:12px;padding-top:8px;">
                    @forelse($news as $item)
                        <a href="{{ route('frontend.news.show', $item) }}" target="_blank" rel="noopener" style="display:block;padding:10px 12px;border:1px solid #e2e8f0;border-radius:10px;text-decoration:none;color:inherit;">
                            <strong style="display:block;font-size:0.9rem;">{{ $item->localized('title') }}</strong>
                            <small style="color:#0f4c81;display:block;margin-top:2px;">{{ $item->organization?->displayName() ?? ui('Central SKO') }}</small>
                            <small style="color:#64748b;">{{ system_date($item->published_date ?? $item->created_at) }}</small>
                        </a>
                    @empty
                        <p style="color:#64748b;margin:0;">{{ ui('কোনো সংবাদ পাওয়া যায়নি।') }}</p>
                    @endforelse
                </div>
            </section>
        </aside>
    </div>
</div>
@endsection

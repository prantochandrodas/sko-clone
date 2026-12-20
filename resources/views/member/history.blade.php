@extends('layouts.member', [
    'pageTitle' => ui('পেমেন্ট ইতিহাস ও রসিদ'),
])

@section('content')
<div class="page">
    <section class="history-page">
        <header class="history-hero">
            <div class="history-hero__copy">
                <div class="history-breadcrumb">
                    <a href="{{ route('member.dashboard') }}">{{ ui('সদস্য পোর্টাল') }}</a>
                    <i class="fa-solid fa-chevron-right"></i>
                    <b>{{ ui('পেমেন্ট ইতিহাস ও রসিদ') }}</b>
                </div>
                <h1><i class="fa-solid fa-wallet"></i> {{ ui('পেমেন্ট ইতিহাস ও রসিদ') }}</h1>
                <p>{{ ui('আপনার জমাকৃত সকল সদস্য ফি এবং যাচাইয়ের বর্তমান অবস্থান এখানে দেখুন।') }}</p>
            </div>
            <div aria-hidden="true" class="history-hero__art">
                <i class="fa-solid fa-file-invoice"></i>
                <span class="history-hero__check"><i class="fa-solid fa-check"></i></span>
            </div>
        </header>

        <section aria-label="{{ ui('পেমেন্ট সারসংক্ষেপ') }}" class="history-stats">
            <article class="history-stat history-stat--blue">
                <span><i class="fa-solid fa-wallet"></i></span>
                <div><small>{{ ui('যাচাইকৃত মোট পরিশোধ') }}</small><strong>৳ {{ number_format((float) $summary['total_verified_amount'], 0) }}</strong></div>
            </article>
            <article class="history-stat history-stat--green">
                <span><i class="fa-regular fa-circle-check"></i></span>
                <div><small>{{ ui('যাচাইকৃত লেনদেন') }}</small><strong>{{ $summary['verified_count'] }}</strong></div>
            </article>
            <article class="history-stat history-stat--orange">
                <span><i class="fa-regular fa-hourglass-half"></i></span>
                <div><small>{{ ui('অপেক্ষমাণ') }}</small><strong>{{ $summary['pending_count'] }}</strong></div>
            </article>
            <article class="history-stat history-stat--red">
                <span><i class="fa-regular fa-circle-xmark"></i></span>
                <div><small>{{ ui('বাতিল / সংশোধন') }}</small><strong>{{ $summary['rejected_count'] }}</strong></div>
            </article>
            <article class="history-stat history-stat--purple">
                <span><i class="fa-regular fa-calendar-days"></i></span>
                <div><small>{{ ui('চলতি বছরের পরিশোধ') }}</small><strong>৳ {{ number_format((float) $summary['year_amount'], 0) }}</strong></div>
            </article>
        </section>

        <section class="history-panel" id="member-payment-history">
            <div class="history-panel__head">
                <h2><i class="fa-solid fa-list-check"></i> {{ ui('সকল পেমেন্ট রেকর্ড') }}</h2>
                <a href="{{ route('member.payment') }}" class="btn btn--primary btn--sm"><i class="fa-solid fa-plus"></i> {{ ui('নতুন পেমেন্ট') }}</a>
            </div>

            <form method="GET" action="{{ route('member.payment-history') }}" class="history-filters">
                <label class="history-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span class="sr-only">{{ ui('খুঁজুন') }}</span>
                    <input type="search" name="search" value="{{ $search }}" placeholder="{{ ui('ট্রানজেকশন আইডি বা মাধ্যম দিয়ে খুঁজুন…') }}">
                </label>

                <label class="history-filter">
                    <span class="sr-only">{{ ui('সংগঠন') }}</span>
                    <select name="organization" class="js-select2" onchange="this.form.submit()">
                        <option value="">{{ ui('সব সংগঠন') }}</option>
                        @foreach($member->organizations as $org)
                            <option value="{{ $org->id }}" {{ (string) $organizationId === (string) $org->id ? 'selected' : '' }}>
                                {{ $org->displayName() }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <label class="history-filter">
                    <span class="sr-only">{{ ui('পেমেন্ট মাধ্যম') }}</span>
                    <select name="method" class="js-select2" onchange="this.form.submit()">
                        <option value="">{{ ui('সব মাধ্যম') }}</option>
                        @foreach($methods as $methodName)
                            <option value="{{ $methodName }}" {{ $method === $methodName ? 'selected' : '' }}>{{ $methodName }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="history-filter">
                    <span class="sr-only">{{ ui('অবস্থা') }}</span>
                    <select name="status" class="js-select2" onchange="this.form.submit()">
                        <option value="">{{ ui('সব অবস্থা') }}</option>
                        @foreach($statuses as $statusOption)
                            <option value="{{ $statusOption }}" {{ $status === $statusOption ? 'selected' : '' }}>
                                {{ ui((string) $statusOption) }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <button type="submit" class="btn btn--primary btn--sm">{{ ui('ফিল্টার') }}</button>
                <a href="{{ route('member.payment-history') }}" class="history-reset"><i class="fa-solid fa-rotate-left"></i><span>{{ ui('রিসেট') }}</span></a>
            </form>

            <div class="history-table-wrap">
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ ui('ট্রানজেকশন আইডি') }}</th>
                            <th>{{ ui('সংগঠন') }}</th>
                            <th>{{ ui('মাধ্যম') }}</th>
                            <th>{{ ui('পরিমাণ (৳)') }}</th>
                            <th>{{ ui('তারিখ') }}</th>
                            <th>{{ ui('অবস্থা') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $index => $payment)
                            <tr>
                                <td data-label="#">{{ ($payments->firstItem() ?? 1) + $index }}</td>
                                <td data-label="{{ ui('ট্রানজেকশন আইডি') }}"><b>{{ $payment->transaction_id }}</b></td>
                                <td data-label="{{ ui('সংগঠন') }}">
                                    {{ $payment->organization?->displayName() ?? '—' }}
                                    @if($payment->remarks)
                                        <small class="history-org-sub">{{ $payment->remarks }}</small>
                                    @endif
                                </td>
                                <td data-label="{{ ui('মাধ্যম') }}">{{ $payment->payment_method }}</td>
                                <td data-label="{{ ui('পরিমাণ (৳)') }}"><b>৳ {{ number_format((float) $payment->amount, 2) }}</b></td>
                                <td data-label="{{ ui('তারিখ') }}">{{ $payment->date?->format('d M, Y') ?? '—' }}</td>
                                <td data-label="{{ ui('অবস্থা') }}">
                                    @if($payment->payment_status === 'verified')
                                        <span class="history-status history-status--success"><i class="fa-solid fa-circle-check"></i> {{ ui('verified') }}</span>
                                    @elseif($payment->payment_status === 'rejected')
                                        <span class="history-status history-status--failed"><i class="fa-solid fa-circle-xmark"></i> {{ ui('rejected') }}</span>
                                    @else
                                        <span class="history-status history-status--pending"><i class="fa-solid fa-hourglass-half"></i> {{ ui((string) $payment->payment_status) }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">{{ ui('কোনো পেমেন্ট রেকর্ড পাওয়া যায়নি।') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ pagination_links($payments, 'member-payment-history') }}
        </section>
    </section>
</div>
@endsection

@extends('layouts.member', [
    'pageTitle' => ui('সদস্য ফি পরিশোধ'),
])

@section('content')
@php
    $selectedOrgId = old('organization_id', request('organization', $applications->first()?->organization_id));
    $selectedType = old('member_type', $applications->first()?->member_type ?? 'normal');
    $selectedFeeAmount = old('amount', is_object($defaultFee) ? $defaultFee->amount : ($defaultFee ?? 500));
@endphp

<div class="page pay">
    <header class="pay-hero">
        <div class="pay-hero__icon" aria-hidden="true"><i class="fa-regular fa-credit-card"></i></div>
        <div class="pay-hero__copy">
            <h1>{{ ui('সদস্য ফি পরিশোধ') }}</h1>
            <p>{{ ui('আপনার সংগঠন ও সদস্যের ধরন অনুযায়ী পেমেন্টের তথ্য জমা দিন। অ্যাডমিন যাচাইয়ের পর রসিদ সক্রিয় হবে।') }}</p>
        </div>
        <div class="pay-hero__art" aria-hidden="true">
            <i class="fa-solid fa-laptop pay-hero__laptop"></i>
            <span class="pay-hero__check"><i class="fa-solid fa-check"></i></span>
            <i class="fa-solid fa-credit-card pay-hero__card"></i>
        </div>
    </header>

    <section class="pay-member" aria-label="{{ ui('সদস্য ও সদস্যপদের তথ্য') }}">
        <article class="pay-card pay-profile">
            <div class="pay-profile__photo">
                <img src="{{ $member->photo_path ? asset($member->photo_path) : asset('assets/member/assets/images/member-avatar.jpg') }}" alt="{{ $member->displayName() }}" width="96" height="96">
                <span class="pay-profile__verified" title="{{ ui('যাচাইকৃত সদস্য') }}"><i class="fa-solid fa-check"></i></span>
            </div>
            <div class="pay-profile__info">
                <h2>{{ $member->displayName() }}</h2>
                <p class="pay-profile__id"><i class="fa-regular fa-id-badge"></i> {{ ui('সদস্য আইডি') }} : <b>{{ $member->member_code ?: 'SKO-' . $member->id }}</b></p>
                @if($member->phone)
                    <a href="tel:{{ $member->phone }}"><i class="fa-solid fa-phone"></i> {{ $member->phone }}</a>
                @endif
                @if($member->email)
                    <a href="mailto:{{ $member->email }}"><i class="fa-regular fa-envelope"></i> {{ $member->email }}</a>
                @endif
            </div>
        </article>

        <article class="pay-card pay-membership">
            <h2 class="pay-card__title"><i class="fa-regular fa-file-lines"></i> {{ ui('নির্ধারিত ফি তালিকা') }}</h2>
            <dl class="pay-membership__grid">
                @forelse($fees->where('is_note', false)->take(4) as $fee)
                    <div>
                        <i class="fa-solid fa-tag"></i>
                        <dt>{{ $fee->localized('title') }}</dt>
                        <dd>{{ $fee->localized('subtitle') ?: '—' }}</dd>
                    </div>
                @empty
                    <div>
                        <i class="fa-solid fa-circle-info"></i>
                        <dt>{{ ui('ফি সংক্রান্ত তথ্য') }}</dt>
                        <dd>{{ ui('প্রযোজ্য পরিমাণ লিখুন') }}</dd>
                    </div>
                @endforelse
            </dl>
        </article>
    </section>

    <div class="pay-layout">
        <form method="POST" action="{{ route('member.payment.store') }}" class="pay-card" style="padding: 24px;">
            @csrf

            <header class="pay-card__head" style="margin-bottom: 18px;">
                <h2 class="pay-card__title"><i class="fa-solid fa-file-invoice-dollar"></i> {{ ui('পেমেন্টের তথ্য জমা দিন') }}</h2>
            </header>

            @if($errors->any())
                <div class="member-flash member-flash--error" role="alert">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <div>
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="ep-grid">
                <div class="ep-field">
                    <label for="organization_id">{{ ui('সংগঠন') }} <span class="pay-req">*</span></label>
                    <select name="organization_id" id="organization_id" class="input js-select2" required>
                        <option value="">{{ ui('সংগঠন নির্বাচন করুন') }}</option>
                        @foreach($applications as $app)
                            @if($app->organization)
                                <option value="{{ $app->organization->id }}" {{ (string) $selectedOrgId === (string) $app->organization->id ? 'selected' : '' }}>
                                    {{ $app->organization->displayName() }} ({{ $app->code() ?? ($member->member_code ?: '#' . $member->id) }})
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div class="ep-field">
                    <label for="member_type">{{ ui('সদস্যের ধরন') }} <span class="pay-req">*</span></label>
                    <select name="member_type" id="member_type" class="input js-select2" required>
                        @foreach($memberTypes as $typeItem)
                            <option value="{{ $typeItem->code }}" {{ (string) $selectedType === (string) $typeItem->code ? 'selected' : '' }}>
                                {{ $typeItem->displayName() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="ep-field">
                    <label for="payment_method">{{ ui('পেমেন্ট মাধ্যম') }} <span class="pay-req">*</span></label>
                    <select name="payment_method" id="payment_method" class="input js-select2" required>
                        <option value="">{{ ui('মাধ্যম নির্বাচন করুন') }}</option>
                        @foreach($methods as $methodName)
                            <option value="{{ $methodName }}" {{ old('payment_method') === $methodName ? 'selected' : '' }}>{{ $methodName }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="ep-field">
                    <label for="amount">{{ ui('টাকার পরিমাণ (৳)') }} <span class="pay-req">*</span></label>
                    <input type="number" step="0.01" min="1" name="amount" id="amount" class="input" value="{{ $selectedFeeAmount }}" required>
                </div>

                <div class="ep-field">
                    <label for="transaction_id">{{ ui('ট্রানজেকশন আইডি (Transaction ID)') }} <span class="pay-req">*</span></label>
                    <input type="text" name="transaction_id" id="transaction_id" class="input" value="{{ old('transaction_id') }}" placeholder="e.g. TRX8K4M92D" required>
                </div>

                <div class="ep-field">
                    <label for="date">{{ ui('পেমেন্টের তারিখ') }} <span class="pay-req">*</span></label>
                    <input type="date" name="date" id="date" class="input" value="{{ old('date', now()->toDateString()) }}" required>
                </div>
            </div>

            <div class="ep-actions" style="margin-top: 20px; display: flex; gap: 12px; flex-wrap: wrap;">
                <button type="submit" class="btn btn--primary">
                    <i class="fa-solid fa-paper-plane"></i> {{ ui('পেমেন্ট জমা দিন') }}
                </button>
                <a href="{{ route('member.payment-history') }}" class="btn btn--outline">
                    <i class="fa-solid fa-clock-rotate-left"></i> {{ ui('পেমেন্ট ইতিহাস দেখুন') }}
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

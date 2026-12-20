@extends('layouts.member', [
    'pageTitle' => ui('নতুন সদস্যপদের আবেদন'),
])

@section('content')
<div class="page">
    <section class="app-hero" aria-labelledby="applicationTitle">
        <div class="app-hero__copy">
            <div class="app-breadcrumb">
                <a href="{{ route('member.dashboard') }}" style="color:inherit;">{{ ui('সদস্য পোর্টাল') }}</a>
                <i class="fa-solid fa-chevron-right"></i>
                <b>{{ ui('নতুন সদস্যপদের আবেদন') }}</b>
            </div>
            <h1 id="applicationTitle">
                <i class="fa-solid fa-user-plus"></i> {{ ui('অতিরিক্ত সংগঠনে সদস্যপদ আবেদন') }}
                <span class="member-design-badge">{{ ui('ডিজাইন প্রিভিউ') }}</span>
            </h1>
            <p>{{ ui('সদস্য পোর্টালের ভেতর থেকে অন্যান্য সহযোগী সংগঠনে সদস্যপদ আবেদন ডিজাইন এখানে প্রস্তুত রাখা হয়েছে।') }}</p>
        </div>
        <div class="app-hero__art" aria-hidden="true">
            <img src="{{ asset('assets/member/assets/images/hero-art.svg') }}" alt="" width="600" height="240">
        </div>
    </section>

    <div class="member-flash" style="margin-bottom: 18px;">
        <i class="fa-solid fa-palette"></i>
        <div>
            <strong>{{ ui('ডিজাইন প্রস্তুত (ডাটাবেজ সাবমিশন পরবর্তী ধাপে)।') }}</strong>
            <span>{{ ui('ডাটাবেজে থাকা সংগঠনসমূহ নিচে প্রদর্শিত হচ্ছে। বিদ্যমান লগইনকৃত সদস্যের নতুন সহযোগী সংগঠনে আবেদন জমা নেওয়ার এন্ডপয়েন্ট পরবর্তী ধাপে যুক্ত হবে।') }}</span>
        </div>
    </div>

    <div class="apply-layout" id="membershipApplication">
        <section class="apply-main-card">
            <div class="apply-section-head">
                <div>
                    <h2><i class="fa-solid fa-building-columns"></i> {{ ui('সংগঠন নির্বাচন করুন') }}</h2>
                    <p>{{ ui('যে সংগঠনগুলোতে আপনি যুক্ত হতে চান সেগুলোর তালিকা নিচে দেখুন।') }}</p>
                </div>
            </div>

            <fieldset class="apply-fieldset">
                <legend><i class="fa-solid fa-landmark"></i> {{ ui('সংগঠনসমূহ') }}</legend>
                <div class="org-choice-grid">
                    @forelse($organizations as $org)
                        @php
                            $alreadyApplied = in_array($org->id, $appliedIds, true);
                            $logo = $org->logo_path ? asset($org->logo_path) : asset('assets/member/assets/images/logo.png');
                        @endphp
                        <label class="org-choice {{ $alreadyApplied ? 'is-selected' : '' }}">
                            <input type="radio" name="preview_org" value="{{ $org->id }}" {{ $alreadyApplied ? 'checked disabled' : '' }}>
                            <span class="org-choice__check"><i class="fa-solid fa-check"></i></span>
                            <img class="org-choice__logo" src="{{ $logo }}" alt="{{ $org->displayName() }}" width="56" height="56">
                            <b>{{ $org->acronym ?: $org->displayName() }}</b>
                            <span>{{ $org->displayName() }}</span>
                            @if($alreadyApplied)
                                <small class="pill pill--success" style="margin-top:6px;">{{ ui('যুক্ত / আবেদনকৃত') }}</small>
                            @endif
                        </label>
                    @empty
                        <p>{{ ui('কোনো সংগঠন পাওয়া যায়নি।') }}</p>
                    @endforelse
                </div>
            </fieldset>

            <div class="apply-plan-grid">
                <fieldset class="apply-fieldset apply-choice-list">
                    <legend><i class="fa-solid fa-id-card"></i> {{ ui('সদস্যপদের ধরন') }}</legend>
                    @foreach($memberTypes as $typeItem)
                        <label class="apply-radio-row {{ $loop->first ? 'is-selected' : '' }}">
                            <input type="radio" name="preview_member_type" value="{{ $typeItem->code }}" {{ $loop->first ? 'checked' : '' }}>
                            <span class="apply-radio"></span>
                            <b>{{ $typeItem->displayName() }}</b>
                        </label>
                    @endforeach
                </fieldset>

                <div class="apply-fieldset">
                    <legend><i class="fa-regular fa-user"></i> {{ ui('আবেদনকারীর তথ্য (প্রোফাইল থেকে)') }}</legend>
                    <dl class="tracking-summary-list" style="margin-top:8px;">
                        <div><dt>{{ ui('নাম') }}</dt><dd>{{ $member->displayName() }}</dd></div>
                        <div><dt>{{ ui('সদস্য আইডি') }}</dt><dd>{{ $member->member_code ?: 'SKO-' . $member->id }}</dd></div>
                        <div><dt>{{ ui('মোবাইল') }}</dt><dd>{{ $member->phone ?: '—' }}</dd></div>
                        <div><dt>{{ ui('প্রতিষ্ঠান') }}</dt><dd>{{ $member->institution ?: '—' }}</dd></div>
                    </dl>
                </div>
            </div>

            <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:16px;">
                <button type="button" class="btn btn--primary" data-toast="{{ ui('অতিরিক্ত সংগঠনে সদস্যপদ আবেদন সাবমিশন পরবর্তী ধাপে চালু হবে।') }}">
                    <i class="fa-solid fa-paper-plane"></i> {{ ui('আবেদন দাখিল (ডিজাইন)') }}
                </button>
                <a href="{{ route('member.tracking') }}" class="btn btn--outline">
                    <i class="fa-solid fa-list-check"></i> {{ ui('বর্তমান আবেদনসমূহ দেখুন') }}
                </a>
            </div>
        </section>
    </div>
</div>
@endsection

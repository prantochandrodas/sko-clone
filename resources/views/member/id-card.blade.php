@extends('layouts.member', [
    'pageTitle' => ui('ডিজিটাল পরিচয়পত্র'),
])

@section('content')
@php
    $orgName = $activeOrganization?->displayName() ?? ui('শিক্ষক কর্মচারী ঐক্যজোট');
    $orgEn = $activeOrganization?->name_en ?: ($activeOrganization?->acronym ?? 'SKO');
    $orgShort = $activeOrganization?->acronym ?: 'SKO';
    $memberNo = $activeApplication?->code() ?? ($member->member_code ?: 'SKO-' . $member->id);
    $memberTypeLabel = membership_type_name($activeApplication?->member_type ?? $member->member_type) ?: ui('সাধারণ সদস্য');
    $expiryText = ($activeApplication?->starts_at || $activeApplication?->expires_at)
        ? ($activeApplication?->starts_at?->format('d M, Y') ?? '—') . ' – ' . ($activeApplication?->expires_at?->format('d M, Y') ?? ui('চলমান'))
        : ui('সক্রিয় সদস্যপদ');
    $verifyUrl = route('frontend.verify-qr');
@endphp

<div class="page qid">
    <section class="qid-hero">
        <div>
            <p class="qid-crumb">
                <a href="{{ route('member.dashboard') }}">{{ ui('সদস্য পোর্টাল') }}</a>
                <i class="fa-solid fa-chevron-right"></i>
                <b>{{ ui('ডিজিটাল পরিচয়পত্র') }}</b>
            </p>
            <div class="qid-title">
                <i class="fa-solid fa-id-card"></i>
                <div>
                    <h1>{{ ui('ডিজিটাল পরিচয়পত্র (Digital ID Card)') }}</h1>
                    <p>{{ ui('আপনার অনুমোদিত সদস্যপদের ডিজিটাল পরিচয়পত্র দেখুন, প্রিন্ট করুন অথবা অনলাইন যাচাই পাতায় যান।') }}</p>
                </div>
            </div>
        </div>
        <div class="qid-art" aria-hidden="true">
            <div class="qid-phone">
                <i class="fa-solid fa-qrcode" style="font-size: 54px; color: #0f172a;"></i>
            </div>
        </div>
    </section>

    <form method="GET" action="{{ route('member.id-card') }}" class="qid-bar">
        <label for="qidOrg">{{ ui('সংগঠন নির্বাচন করুন') }}</label>
        <select class="select js-select2" id="qidOrg" name="organization" onchange="this.form.submit()">
            @forelse($applications as $app)
                @if($app->organization)
                    <option value="{{ $app->organization->id }}" {{ (int) ($activeOrganization?->id) === (int) $app->organization->id ? 'selected' : '' }}>
                        {{ $app->organization->displayName() }} ({{ $app->code() ?? ($member->member_code ?: '#' . $app->id) }})
                    </option>
                @endif
            @empty
                <option value="">{{ ui('শিক্ষক কর্মচারী ঐক্যজোট') }}</option>
            @endforelse
        </select>
        <span class="qid-pill pill pill--success">{{ ui((string) (($activeApplication?->application_status ?? 'approved'))) }}</span>
        <p><i class="fa-regular fa-calendar"></i> {{ ui('সদস্যপদ মেয়াদ') }}: <b>{{ $expiryText }}</b></p>
    </form>

    <section class="qid-cards">
        <article class="qid-card qid-front" aria-label="{{ ui('পরিচয়পত্রের সামনের অংশ') }}">
            <div class="qid-face">
                <header>
                    <div class="qid-mark">
                        <i class="fa-solid fa-building-columns"></i>
                        <b>{{ $orgShort }}</b>
                    </div>
                    <div>
                        <h2>{{ $orgName }}</h2>
                        <p>{{ $orgEn }}</p>
                        <small>{{ ui('শিক্ষক কর্মচারী ঐক্যজোট (SKO)') }}</small>
                    </div>
                </header>
                <div class="qid-band">{{ ui('সদস্য পরিচয়পত্র') }}<small>Member Identity Card</small></div>
                <img class="qid-photo" src="{{ $member->photo_path ? asset($member->photo_path) : asset('assets/member/assets/images/member-avatar.jpg') }}" alt="{{ $member->displayName() }}">
                <div class="qid-who">
                    <h3>{{ $member->name_bn ?: $member->name_en }}</h3>
                    <b>{{ $member->name_en ?: $member->name_bn }}</b>
                    <dl>
                        <div><dt>{{ ui('সদস্য নম্বর') }}</dt><dd>{{ $memberNo }}</dd></div>
                        <div><dt>{{ ui('পদবি') }}</dt><dd>{{ $member->designation?->displayName() ?? $memberTypeLabel }}</dd></div>
                        <div><dt>{{ ui('প্রতিষ্ঠান') }}</dt><dd>{{ $member->institution ?: '—' }}</dd></div>
                        <div><dt>{{ ui('জেলা') }}</dt><dd>{{ $member->district?->displayName() ?? '—' }}</dd></div>
                    </dl>
                </div>
                <footer>
                    <span>{{ ui('সভাপতি') }}</span>
                    <span>{{ ui('মহাসচিব') }}</span>
                </footer>
            </div>
        </article>

        <article class="qid-card qid-back" aria-label="{{ ui('পরিচয়পত্রের পিছনের অংশ') }}">
            <div class="qid-face">
                <header>
                    <div class="qid-mark">
                        <i class="fa-solid fa-shield-halved"></i>
                        <b>{{ $orgShort }}</b>
                    </div>
                    <div>
                        <h2>{{ ui('সদস্য পরিচয়পত্র (পিছনের অংশ)') }}</h2>
                        <p>Member ID Card (Back Side)</p>
                    </div>
                </header>
                <dl>
                    <div><dt><i class="fa-solid fa-user"></i>{{ ui('সদস্যপদের ধরন') }}</dt><dd>{{ $memberTypeLabel }}</dd></div>
                    <div><dt><i class="fa-solid fa-calendar-days"></i>{{ ui('সদস্যপদের মেয়াদ') }}</dt><dd>{{ $expiryText }}</dd></div>
                    <div><dt><i class="fa-solid fa-phone"></i>{{ ui('মোবাইল') }}</dt><dd>{{ $member->phone ?: '—' }}</dd></div>
                    <div><dt><i class="fa-solid fa-envelope"></i>{{ ui('ইমেইল') }}</dt><dd>{{ $member->email ?: '—' }}</dd></div>
                    <div><dt><i class="fa-solid fa-location-dot"></i>{{ ui('ঠিকানা') }}</dt><dd>{{ $member->present_address ?: ($member->district?->displayName() ?? '—') }}</dd></div>
                </dl>
                <figure>
                    <a href="{{ $verifyUrl }}" target="_blank" rel="noopener" style="display:inline-flex;flex-direction:column;align-items:center;gap:4px;color:inherit;text-decoration:none;">
                        <i class="fa-solid fa-qrcode" style="font-size: 64px;"></i>
                        <figcaption>{{ ui('যাচাই করতে ক্লিক / স্ক্যান করুন') }}</figcaption>
                    </a>
                </figure>
                <footer>
                    <img src="{{ asset('assets/member/assets/images/logo.png') }}" alt="SKO">
                    <div>
                        <b>{{ ui('শিক্ষক কর্মচারী ঐক্যজোট (SKO)') }}</b>
                        <span>{{ $verifyUrl }}</span>
                    </div>
                </footer>
            </div>
        </article>
    </section>

    <div class="qid-actions">
        <button type="button" class="qid-btn qid-btn--blue" onclick="window.print()">
            <i class="fa-solid fa-print"></i>{{ ui('প্রিন্ট / PDF সংরক্ষণ') }}
        </button>
        <a href="{{ $verifyUrl }}" target="_blank" rel="noopener" class="qid-btn qid-btn--purple">
            <i class="fa-solid fa-qrcode"></i>{{ ui('অনলাইন যাচাই পাতা') }}
        </a>
        <a href="{{ route('member.membership') }}" class="qid-btn qid-btn--line">
            <i class="fa-solid fa-people-group"></i>{{ ui('আমার সদস্যপদ') }}
        </a>
    </div>

    <section class="qid-info">
        <article>
            <h2><i class="fa-regular fa-user"></i>{{ ui('সদস্যপদের বিস্তারিত তথ্য') }}</h2>
            <dl>
                <div><dt>{{ ui('সংগঠন') }}</dt><dd>{{ $orgName }}</dd></div>
                <div><dt>{{ ui('সদস্য নম্বর') }}</dt><dd>{{ $memberNo }}</dd></div>
                <div><dt>{{ ui('সদস্যের ধরন') }}</dt><dd>{{ $memberTypeLabel }}</dd></div>
                <div><dt>{{ ui('মেয়াদ') }}</dt><dd>{{ $expiryText }}</dd></div>
            </dl>
        </article>
        <article class="qid-verify">
            <h2><i class="fa-solid fa-shield-halved"></i>{{ ui('অনলাইন যাচাইকরণ') }}</h2>
            <p>{{ ui('সদস্য কোড অথবা সনদপত্র যাচাই পাতা ব্যবহার করে আপনার তথ্য যাচাই করুন।') }}</p>
            <a href="{{ $verifyUrl }}" target="_blank" rel="noopener" class="qid-btn qid-btn--line">
                <i class="fa-solid fa-expand"></i>{{ ui('সদস্য যাচাই পাতা খুলুন') }}
            </a>
        </article>
    </section>
</div>
@endsection

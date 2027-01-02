@extends(($adminPrint ?? false) ? 'layouts.id-card-print' : 'layouts.member', [
    'pageTitle' => ui('ডিজিটাল পরিচয়পত্র'),
])

@section('content')
@php
    $orgName = $activeOrganization?->displayName() ?: ($systemSettings['system_name'] ?? ui('শিক্ষক কর্মচারী ঐক্য জোট'));
    $orgSubtitle = $activeOrganization?->acronym
        ? ui('শিক্ষক কর্মচারী ঐক্য জোট (SKO)-এর সহযোগী সংগঠন')
        : ui('কেন্দ্রীয় সংগঠন ও সমন্বিত ব্যবস্থাপনা');
    $brandLogo = $activeOrganization?->logo_path
        ? asset($activeOrganization->logo_path)
        : ($systemBranding['logo_url'] ?? asset('assets/member/assets/images/logo.png'));

    $memberNo = $activeApplication?->code() ?: ($member->member_code ?: 'SKO-' . $member->id);
    $memberTypeLabel = membership_type_name($activeApplication?->member_type ?? $member->member_type) ?: ui('সাধারণ সদস্য');
    $expiryText = ($activeApplication?->starts_at || $activeApplication?->expires_at)
        ? ($activeApplication?->starts_at ? system_date($activeApplication->starts_at) : '—') . ' – ' . ($activeApplication?->expires_at ? system_date($activeApplication->expires_at) : ui('চলমান'))
        : ui('সক্রিয় সদস্যপদ');

    $verifyProfileUrl = route('frontend.verify-member.profile', ['code' => $memberNo]);

    $chairmanPhotoUrl = $chairmanProfile?->image_path
        ? asset($chairmanProfile->image_path)
        : asset('assets/frontend/sko/assets/images/leaders/leader-01.jpg');
    $chairmanSignatureUrl = ! empty($chairmanProfile?->settings['signature_path'])
        ? asset($chairmanProfile->settings['signature_path'])
        : null;
    $chairmanOrgLabel = $chairmanProfile?->localizedSetting('organization') ?: ui('শিক্ষক কর্মচারী ঐক্য জোট (SKO)');

    $secretaryPhotoUrl = $secretaryProfile?->image_path
        ? asset($secretaryProfile->image_path)
        : asset('assets/frontend/sko/assets/images/leaders/leader-02.jpg');
    $secretarySignatureUrl = ! empty($secretaryProfile?->settings['signature_path'])
        ? asset($secretaryProfile->settings['signature_path'])
        : null;
@endphp

<div class="page qid">
    @if (!($adminPrint ?? false))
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
                <option value="">{{ ui('শিক্ষক কর্মচারী ঐক্য জোট') }}</option>
            @endforelse
        </select>
        <span class="qid-pill pill pill--success">{{ ui((string) ($activeApplication?->application_status ?? 'approved')) }}</span>
        <p><i class="fa-regular fa-calendar"></i> {{ ui('সদস্যপদ মেয়াদ') }}: <b>{{ $expiryText }}</b></p>
    </form>
    @endif

    <section class="sko-id-wrap" id="memberIdCardPrint" aria-label="{{ ui('ডিজিটাল পরিচয়পত্র') }}">
        <article class="sko-id-card">
            <div class="sko-id-top">
                <figure class="sko-id-leader">
                    <img src="{{ $chairmanPhotoUrl }}" alt="{{ $chairmanProfile?->localized('title') ?: ui('চেয়ারম্যান') }}" onerror="this.style.visibility='hidden'">
                    <figcaption>{{ ui('চেয়ারম্যান') }}</figcaption>
                </figure>

                <div class="sko-id-brand">
                    <img src="{{ $brandLogo }}" alt="{{ $orgName }}" onerror="this.style.display='none'">
                    <h4>{{ $orgName }}</h4>
                    <p>{{ $orgSubtitle }}</p>
                </div>

                <figure class="sko-id-leader">
                    <img src="{{ $secretaryPhotoUrl }}" alt="{{ $secretaryProfile?->localized('title') ?: ui('মহাসচিব') }}" onerror="this.style.visibility='hidden'">
                    <figcaption>{{ ui('মহাসচিব') }}</figcaption>
                </figure>
            </div>

            <div class="sko-id-ribbon"><span>{{ ui('সদস্য পরিচয়পত্র') }}</span></div>

            <div class="sko-id-main">
                <div class="sko-id-side">
                    <div class="sko-id-photo">
                        <img src="{{ $member->photo_path ? asset($member->photo_path) : asset('assets/member/assets/images/member-avatar.jpg') }}" alt="{{ $member->displayName() }}">
                    </div>
                    <div class="sko-id-qr">
                        <a href="{{ $verifyProfileUrl }}" target="_blank" rel="noopener" style="color:inherit;text-decoration:none;display:block;">
                            <div class="sko-id-qr-code" id="memberIdQr" data-qr-url="{{ $verifyProfileUrl }}" aria-label="{{ ui('যাচাইকরণ QR') }}">
                                <i class="fa-solid fa-qrcode" style="font-size: 46px; color: #0f172a;" aria-hidden="true"></i>
                            </div>
                            <span>{{ ui('যাচাই করতে স্ক্যান করুন') }}</span>
                        </a>
                    </div>
                </div>

                <dl class="sko-id-info">
                    <div>
                        <dt>{{ ui('নাম') }}</dt>
                        <dd>{{ $member->displayName() }}</dd>
                    </div>
                    <div>
                        <dt>{{ ui('পিতার নাম') }}</dt>
                        <dd>{{ $member->father_name ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt>{{ ui('শিক্ষা প্রতিষ্ঠান') }}</dt>
                        <dd>{{ $member->institution ?: ($member->workplace ?: '—') }}</dd>
                    </div>
                    <div>
                        <dt>{{ ui('পদবী') }}</dt>
                        <dd>{{ $member->designation?->displayName() ?? ($member->profession?->displayName() ?? $memberTypeLabel) }}</dd>
                    </div>
                    <div>
                        <dt>{{ ui('ইনডেক্স নম্বর') }}</dt>
                        <dd>{{ $member->index_number ? (app()->getLocale() === 'bn' ? strtr($member->index_number, ['0'=>'০','1'=>'১','2'=>'২','3'=>'৩','4'=>'৪','5'=>'৫','6'=>'৬','7'=>'৭','8'=>'৮','9'=>'৯']) : $member->index_number) : '—' }}</dd>
                    </div>
                    <div class="sko-id-num">
                        <dt>{{ ui('সদস্য নম্বর') }}</dt>
                        <dd>{{ $memberNo }}</dd>
                    </div>
                    <div>
                        <dt>{{ ui('সাংগঠনিক পদবী') }}</dt>
                        <dd>{{ $member->current_organizational_post ?: $memberTypeLabel }}</dd>
                    </div>
                    <div>
                        <dt>{{ ui('মেয়াদ') }}</dt>
                        <dd>{{ $expiryText }}</dd>
                    </div>
                </dl>
            </div>

            <div class="sko-id-foot">
                <div class="sko-id-sign">
                    <div class="sko-id-sign-box">
                        @if($chairmanSignatureUrl)
                            <img class="sko-id-sign-img" src="{{ $chairmanSignatureUrl }}" alt="{{ ui('চেয়ারম্যান') }}">
                        @endif
                    </div>
                    <span>{{ ui('চেয়ারম্যান') }}</span>
                    <small>{{ $chairmanOrgLabel }}</small>
                </div>

                <img class="sko-id-seal" src="{{ asset('assets/frontend/sko/assets/images/seal.png') }}" alt="{{ ui('SKO সিল') }}" onerror="this.style.visibility='hidden'">

                <div class="sko-id-sign">
                    <div class="sko-id-sign-box">
                        @if($secretarySignatureUrl)
                            <img class="sko-id-sign-img" src="{{ $secretarySignatureUrl }}" alt="{{ ui('মহাসচিব') }}">
                        @endif
                    </div>
                    <span>{{ ui('মহাসচিব') }}</span>
                    <small>{{ ui('শিক্ষক কর্মচারী ঐক্য জোট (SKO)') }}</small>
                </div>
            </div>
            <div class="sko-id-wave"></div>
        </article>
    </section>

    @if (!($adminPrint ?? false))
    <div class="qid-actions">
        <button type="button" class="qid-btn qid-btn--blue" onclick="window.print()">
            <i class="fa-solid fa-print"></i>{{ ui('প্রিন্ট / PDF সংরক্ষণ') }}
        </button>
        <a href="{{ $verifyProfileUrl }}" target="_blank" rel="noopener" class="qid-btn qid-btn--purple">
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
            <a href="{{ $verifyProfileUrl }}" target="_blank" rel="noopener" class="qid-btn qid-btn--line">
                <i class="fa-solid fa-expand"></i>{{ ui('সদস্য যাচাই পাতা খুলুন') }}
            </a>
        </article>
    </section>
    @endif
</div>
@endsection

@if (!($adminPrint ?? false))
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const box = document.getElementById('memberIdQr');
    if (!box || typeof qrcode === 'undefined') {
        return;
    }
    const url = box.dataset.qrUrl;
    if (!url) {
        return;
    }
    const qr = qrcode(0, 'M');
    qr.addData(url);
    qr.make();
    box.innerHTML = qr.createSvgTag({ cellSize: 4, margin: 0, scalable: true });
});
</script>
@endpush
@endif

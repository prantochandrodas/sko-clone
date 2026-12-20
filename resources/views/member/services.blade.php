@extends('layouts.member', [
    'pageTitle' => ui('সেবার আবেদন'),
])

@section('content')
<div class="page services-page">
    <section class="svc-hero">
        <div class="svc-hero__copy">
            <nav class="svc-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('member.dashboard') }}">{{ ui('সদস্য পোর্টাল') }}</a>
                <i class="fa-solid fa-chevron-right"></i>
                <b>{{ ui('সেবার আবেদন') }}</b>
            </nav>
            <div class="svc-hero__title">
                <span><i class="fa-solid fa-file-circle-plus"></i></span>
                <div>
                    <h1>
                        {{ ui('সদস্য সেবা ও কল্যাণ আবেদন') }}
                        <span class="member-design-badge">{{ ui('ডাটাবেজ ক্যাটালগ + ডিজাইন ফর্ম') }}</span>
                    </h1>
                    <p>{{ ui('সদস্যদের জন্য প্রাপ্য সেবাসমূহ দেখুন এবং সেবা আবেদনের ডিজাইন ফর্ম পর্যালোচনা করুন।') }}</p>
                </div>
            </div>
        </div>
        <div class="svc-hero__visual" aria-hidden="true">
            <div class="svc-hero__paper"><i class="fa-solid fa-file-lines"></i><i class="fa-solid fa-circle-check"></i></div>
        </div>
    </section>

    <div class="member-flash" style="margin-bottom: 18px;">
        <i class="fa-solid fa-palette"></i>
        <div>
            <strong>{{ ui('সেবার আবেদন ফর্মটি ডিজাইন প্রিভিউ হিসেবে রাখা হয়েছে।') }}</strong>
            <span>{{ ui('ডাটাবেজে থাকা সেবা ক্যাটালগ এখানে প্রদর্শিত হচ্ছে; সেবা আবেদন ও নথি আপলোডের ডাটাবেজ টেবিল পরবর্তী ধাপে যুক্ত হবে।') }}</span>
        </div>
    </div>

    <section class="svc-panel svc-catalog" aria-labelledby="svcCatalogTitle">
        <header class="svc-panel__head">
            <div><i class="fa-regular fa-star"></i><h2 id="svcCatalogTitle">{{ ui('উপলব্ধ সেবাসমূহ') }}</h2></div>
        </header>
        <div class="svc-catalog__track" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px;">
            @forelse($services as $service)
                <article class="svc-tile svc-tile--blue">
                    <i class="{{ $service->iconClass('fa-hand-holding-heart') }}"></i>
                    <h3>{{ $service->localized('title') }}</h3>
                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($service->localized('subtitle')), 90) }}</p>
                </article>
            @empty
                <article class="svc-tile svc-tile--blue"><i class="fa-solid fa-award"></i><h3>সদস্যপদ সনদপত্র</h3><p>সদস্য হিসেবে সনদপত্রের জন্য আবেদন</p></article>
                <article class="svc-tile svc-tile--green"><i class="fa-regular fa-address-card"></i><h3>সদস্য পরিচয়পত্র (ডুপ্লিকেট)</h3><p>হারিয়ে গেলে বা নষ্ট হলে নতুন কার্ড</p></article>
                <article class="svc-tile svc-tile--orange"><i class="fa-solid fa-hand-holding-heart"></i><h3>কল্যাণ সহায়তা</h3><p>চিকিৎসা/দুর্ঘটনা/জরুরি সহায়তার আবেদন</p></article>
                <article class="svc-tile svc-tile--purple"><i class="fa-solid fa-handshake-angle"></i><h3>আইনি পরামর্শ ও সহায়তা</h3><p>সদস্যদের প্রয়োজনীয় পরামর্শ সহায়তা</p></article>
            @endforelse
        </div>
    </section>

    <div class="svc-content-grid">
        <section class="svc-panel svc-form-panel" aria-labelledby="svcFormTitle">
            <header class="svc-panel__head">
                <div><i class="fa-regular fa-file-lines"></i><h2 id="svcFormTitle">{{ ui('সেবার আবেদন ফর্ম (ডিজাইন)') }}</h2></div>
                <span class="member-design-badge">{{ ui('ডিজাইন প্রিভিউ') }}</span>
            </header>
            <div class="svc-form-grid">
                <div class="field">
                    <label for="previewServiceType">{{ ui('সেবার ধরন') }}</label>
                    <select class="select js-select2" id="previewServiceType">
                        <option>সদস্যপদ সনদপত্র</option>
                        <option>ডুপ্লিকেট পরিচয়পত্র</option>
                        <option>কল্যাণ সহায়তা</option>
                        <option>আইনি পরামর্শ</option>
                    </select>
                </div>
                <div class="field">
                    <label for="previewServiceOrg">{{ ui('সংগঠন') }}</label>
                    <select class="select js-select2" id="previewServiceOrg">
                        @forelse($member->organizations as $org)
                            <option>{{ $org->displayName() }}</option>
                        @empty
                            <option>{{ ui('শিক্ষক কর্মচারী ঐক্যজোট') }}</option>
                        @endforelse
                    </select>
                </div>
            </div>
            <div class="field"><label for="previewSubject">{{ ui('আবেদনের বিষয়') }}</label><input class="input" id="previewSubject" placeholder="{{ ui('আবেদনের বিষয় লিখুন') }}"></div>
            <div class="field"><label for="previewDetails">{{ ui('বিস্তারিত বিবরণ') }}</label><textarea class="textarea" id="previewDetails" rows="4" placeholder="{{ ui('আবেদনের বিস্তারিত বিবরণ লিখুন') }}"></textarea></div>
            <div style="margin-top:14px;">
                <button type="button" class="btn btn--primary" data-toast="{{ ui('সেবা আবেদন সংরক্ষণের জন্য ডাটাবেজ টেবিল পরবর্তী ধাপে যুক্ত হবে।') }}">
                    <i class="fa-solid fa-paper-plane"></i> {{ ui('আবেদন জমা দিন (ডিজাইন)') }}
                </button>
            </div>
        </section>
    </div>
</div>
@endsection

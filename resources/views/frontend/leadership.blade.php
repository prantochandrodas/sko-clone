@extends('layouts.sko')

@section('title', "কমিটি তালিকা - শিক্ষক কর্মচারী ঐক্য জোট (SKO)")

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/leadership.css') }}">
@endpush

@section('content')
<main class="committee-page">

        
        <section class="about-hero">
            <img class="about-hero-bg" src="{{ asset('assets/frontend/sko/assets/images/hero-banner.jpg') }}" alt="" width="1920" height="500" fetchpriority="high" decoding="async" onerror="this.style.display='none'">
            <div class="container px-lg-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb about-breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">হোম</a></li>
                        <li class="breadcrumb-item"><a href="#">সংগঠন</a></li>
                    </ol>
                </nav>
                <h1>কেন্দ্রীয় নেতৃত্ব <span class="about-en notranslate" translate="no">(Leadership)</span></h1>
                <p>শিক্ষক, কর্মচারী ও শিক্ষা প্রতিষ্ঠানের স্বার্থে নিবেদিত জাতীয় নেতৃত্ব।</p>
            </div>
        </section>

        
        <section class="cm-section">
            <div class="container px-lg-4">
                <h2 class="cm-title"><i class="fa-solid fa-people-group"></i> শীর্ষ নেতৃত্ব</h2>

                <div class="cm-top-grid">

                    <article class="cm-top-card">
                        <figure class="cm-top-photo">
                            <img src="{{ asset('assets/frontend/sko/assets/images/leaders/leader-01.jpg') }}" alt="অধ্যক্ষ মো: সেলিম ভূইয়া" width="440" height="550" loading="lazy" decoding="async" onerror="this.style.visibility='hidden'">
                        </figure>
                        <div class="cm-top-head">
                            <span class="cm-top-badge">চেয়ারম্যান</span>
                            <h3 class="cm-top-name">অধ্যক্ষ মো: সেলিম ভূইয়া</h3>
                            <p class="cm-top-role">চেয়ারম্যান<br>শিক্ষক কর্মচারী ঐক্য জোট <span class="notranslate" translate="no">(SKO)</span></p>
                        </div>
                        <blockquote class="cm-top-quote">
                            <i class="fa-solid fa-quote-left" aria-hidden="true"></i>“শিক্ষক, কর্মচারী ও শিক্ষা প্রতিষ্ঠানসমূহের অধিকার সুরক্ষা ও কল্যাণে ঐক্যবদ্ধ থাকাই আমাদের অঙ্গীকার।”
                        </blockquote>
                    </article>

                    <article class="cm-top-card is-green">
                        <figure class="cm-top-photo">
                            <img src="{{ asset('assets/frontend/sko/assets/images/leaders/leader-02.jpg') }}" alt="মো. জাকির হোসেন" width="440" height="550" loading="lazy" decoding="async" onerror="this.style.visibility='hidden'">
                        </figure>
                        <div class="cm-top-head">
                            <span class="cm-top-badge">মহাসচিব</span>
                            <h3 class="cm-top-name">মো. জাকির হোসেন</h3>
                            <p class="cm-top-role">মহাসচিব<br>শিক্ষক কর্মচারী ঐক্য জোট <span class="notranslate" translate="no">(SKO)</span></p>
                        </div>
                        <blockquote class="cm-top-quote">
                            <i class="fa-solid fa-quote-left" aria-hidden="true"></i>“সবার জন্য মানসম্মত শিক্ষা, শিক্ষক-কর্মচারীর পেশাগত উন্নয়ন ও ন্যায্য অধিকার প্রতিষ্ঠায় আমরা প্রতিশ্রুতিবদ্ধ।”
                        </blockquote>
                    </article>

                </div>
            </div>
        </section>

        
        <section class="cm-section">
            <div class="container px-lg-4">

                <div class="cm-tabs-wrap">
                    <div class="cm-tabs" id="cmTabs" role="tablist" aria-label="কমিটি বিভাগ">
                        <button type="button" class="cm-tab" role="tab" id="cmTab-executive" data-tab="executive" aria-controls="cmPanel-executive" aria-selected="true"><i class="fa-solid fa-people-group"></i> কেন্দ্রীয় কার্যনির্বাহী কমিটি</button>
                        <button type="button" class="cm-tab" role="tab" id="cmTab-advisory" data-tab="advisory" aria-controls="cmPanel-advisory" aria-selected="false" tabindex="-1"><i class="fa-solid fa-user-tie"></i> কেন্দ্রীয় উপদেষ্টা পরিষদ</button>
                        <button type="button" class="cm-tab" role="tab" id="cmTab-standing" data-tab="standing" aria-controls="cmPanel-standing" aria-selected="false" tabindex="-1"><i class="fa-solid fa-sitemap"></i> স্থায়ী কমিটি</button>
                        <button type="button" class="cm-tab" role="tab" id="cmTab-members" data-tab="members" aria-controls="cmPanel-members" aria-selected="false" tabindex="-1"><i class="fa-solid fa-address-book"></i> সদস্য তালিকা (কেন্দ্রীয়)</button>
                    </div>
                    <span class="document-unavailable text-muted" title="ফাইল এখনও যুক্ত করা হয়নি"><i class="fa-regular fa-file-pdf"></i> ফাইল এখনও যুক্ত করা হয়নি</span>
                </div>

                
                <div class="cm-tabpanel" id="cmPanel-executive" role="tabpanel" aria-labelledby="cmTab-executive" tabindex="0">
                    <h2 class="cm-title"><i class="fa-solid fa-people-group"></i> কেন্দ্রীয় কার্যনির্বাহী কমিটি</h2>

                    <div class="cm-grid">
                        <article class="cm-member" data-group="কেন্দ্রীয় কার্যনির্বাহী কমিটি">
                            <figure><img src="{{ asset('assets/frontend/sko/assets/images/leaders/ec-01.jpg') }}" alt="অধ্যাপক ড. সেলিম আহমেদ" width="320" height="260" loading="lazy" decoding="async" onerror="this.style.visibility='hidden'"></figure>
                            <div class="cm-member-body"><span class="cm-member-role">সহ-চেয়ারম্যান</span><span class="cm-member-name">অধ্যাপক ড. সেলিম আহমেদ</span></div>
                        </article>
                        <article class="cm-member" data-group="কেন্দ্রীয় কার্যনির্বাহী কমিটি">
                            <figure><img src="{{ asset('assets/frontend/sko/assets/images/leaders/ec-02.jpg') }}" alt="অধ্যাপক মো. রফিকুল ইসলাম" width="320" height="260" loading="lazy" decoding="async" onerror="this.style.visibility='hidden'"></figure>
                            <div class="cm-member-body"><span class="cm-member-role">জ্যেষ্ঠ সহ-সভাপতি</span><span class="cm-member-name">অধ্যাপক মো. রফিকুল ইসলাম</span></div>
                        </article>
                        <article class="cm-member" data-group="কেন্দ্রীয় কার্যনির্বাহী কমিটি">
                            <figure><img src="{{ asset('assets/frontend/sko/assets/images/leaders/ec-02.jpg') }}" alt="অধ্যাপক মো. নুরুল হক" width="320" height="260" loading="lazy" decoding="async" onerror="this.style.visibility='hidden'"></figure>
                            <div class="cm-member-body"><span class="cm-member-role">সহ-সভাপতি</span><span class="cm-member-name">অধ্যাপক মো. নুরুল হক</span></div>
                        </article>
                        <article class="cm-member" data-group="কেন্দ্রীয় কার্যনির্বাহী কমিটি">
                            <figure><img src="{{ asset('assets/frontend/sko/assets/images/leaders/ec-02.jpg') }}" alt="অধ্যাপক ড. শামীম হাসান" width="320" height="260" loading="lazy" decoding="async" onerror="this.style.visibility='hidden'"></figure>
                            <div class="cm-member-body"><span class="cm-member-role">সহ-সভাপতি</span><span class="cm-member-name">অধ্যাপক ড. শামীম হাসান</span></div>
                        </article>
                        <article class="cm-member" data-group="কেন্দ্রীয় কার্যনির্বাহী কমিটি">
                            <figure><img src="{{ asset('assets/frontend/sko/assets/images/leaders/ec-02.jpg') }}" alt="মো. আব্দুর রহমান" width="320" height="260" loading="lazy" decoding="async" onerror="this.style.visibility='hidden'"></figure>
                            <div class="cm-member-body"><span class="cm-member-role">সাংগঠনিক সম্পাদক</span><span class="cm-member-name">মো. আব্দুর রহমান</span></div>
                        </article>
                        <article class="cm-member" data-group="কেন্দ্রীয় কার্যনির্বাহী কমিটি">
                            <figure><img src="{{ asset('assets/frontend/sko/assets/images/leaders/ec-02.jpg') }}" alt="মো. মহিউদ্দিন আহমেদ" width="320" height="260" loading="lazy" decoding="async" onerror="this.style.visibility='hidden'"></figure>
                            <div class="cm-member-body"><span class="cm-member-role">অর্থ সম্পাদক</span><span class="cm-member-name">মো. মহিউদ্দিন আহমেদ</span></div>
                        </article>
                        <article class="cm-member" data-group="কেন্দ্রীয় কার্যনির্বাহী কমিটি">
                            <figure><img src="{{ asset('assets/frontend/sko/assets/images/leaders/ec-02.jpg') }}" alt="মো. আবুল কাসেম" width="320" height="260" loading="lazy" decoding="async" onerror="this.style.visibility='hidden'"></figure>
                            <div class="cm-member-body"><span class="cm-member-role">দপ্তর সম্পাদক</span><span class="cm-member-name">মো. আবুল কাসেম</span></div>
                        </article>
                        <article class="cm-member" data-group="কেন্দ্রীয় কার্যনির্বাহী কমিটি">
                            <figure><img src="{{ asset('assets/frontend/sko/assets/images/leaders/ec-02.jpg') }}" alt="মো. ইমরান হোসেন" width="320" height="260" loading="lazy" decoding="async" onerror="this.style.visibility='hidden'"></figure>
                            <div class="cm-member-body"><span class="cm-member-role">প্রচার সম্পাদক</span><span class="cm-member-name">মো. ইমরান হোসেন</span></div>
                        </article>
                        <article class="cm-member" data-group="কেন্দ্রীয় কার্যনির্বাহী কমিটি">
                            <figure><img src="{{ asset('assets/frontend/sko/assets/images/leaders/ec-02.jpg') }}" alt="মো. আরিফুল ইসলাম" width="320" height="260" loading="lazy" decoding="async" onerror="this.style.visibility='hidden'"></figure>
                            <div class="cm-member-body"><span class="cm-member-role">আইটি ও মিডিয়া সম্পাদক</span><span class="cm-member-name">মো. আরিফুল ইসলাম</span></div>
                        </article>
                        <article class="cm-member" data-group="কেন্দ্রীয় কার্যনির্বাহী কমিটি">
                            <figure><img src="{{ asset('assets/frontend/sko/assets/images/leaders/ec-02.jpg') }}" alt="মো. আহিদুল ইসলাম" width="320" height="260" loading="lazy" decoding="async" onerror="this.style.visibility='hidden'"></figure>
                            <div class="cm-member-body"><span class="cm-member-role">সহ-সম্পাদক (সদস্য)</span><span class="cm-member-name">মো. আহিদুল ইসলাম</span></div>
                        </article>
                    </div>

                    <div class="cm-more">
                        <a href="{{ route('frontend.committee-details') }}?id=1">সম্পূর্ণ কেন্দ্রীয় কার্যনির্বাহী কমিটি দেখুন <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>

                
                <div class="cm-tabpanel" id="cmPanel-advisory" role="tabpanel" aria-labelledby="cmTab-advisory" tabindex="0" hidden>
                    <h2 class="cm-title"><i class="fa-solid fa-user-tie"></i> কেন্দ্রীয় উপদেষ্টা পরিষদ</h2>

                    <div class="cm-grid">
                        <article class="cm-member" data-group="কেন্দ্রীয় উপদেষ্টা পরিষদ">
                            <figure><img src="{{ asset('assets/frontend/sko/assets/images/leaders/ec-02.jpg') }}" alt="অধ্যাপক ড. আনোয়ার হোসেন" width="320" height="260" loading="lazy" decoding="async" onerror="this.style.visibility='hidden'"></figure>
                            <div class="cm-member-body"><span class="cm-member-role">প্রধান উপদেষ্টা</span><span class="cm-member-name">অধ্যাপক ড. আনোয়ার হোসেন</span></div>
                        </article>
                        <article class="cm-member" data-group="কেন্দ্রীয় উপদেষ্টা পরিষদ">
                            <figure><img src="{{ asset('assets/frontend/sko/assets/images/leaders/ec-02.jpg') }}" alt="অধ্যক্ষ মো. জালাল উদ্দিন" width="320" height="260" loading="lazy" decoding="async" onerror="this.style.visibility='hidden'"></figure>
                            <div class="cm-member-body"><span class="cm-member-role">উপদেষ্টা</span><span class="cm-member-name">অধ্যক্ষ মো. জালাল উদ্দিন</span></div>
                        </article>
                        <article class="cm-member" data-group="কেন্দ্রীয় উপদেষ্টা পরিষদ">
                            <figure><img src="{{ asset('assets/frontend/sko/assets/images/leaders/ec-02.jpg') }}" alt="অধ্যাপক ড. মাহমুদা খাতুন" width="320" height="260" loading="lazy" decoding="async" onerror="this.style.visibility='hidden'"></figure>
                            <div class="cm-member-body"><span class="cm-member-role">উপদেষ্টা</span><span class="cm-member-name">অধ্যাপক ড. মাহমুদা খাতুন</span></div>
                        </article>
                        <article class="cm-member" data-group="কেন্দ্রীয় উপদেষ্টা পরিষদ">
                            <figure><img src="{{ asset('assets/frontend/sko/assets/images/leaders/ec-02.jpg') }}" alt="মো. শহিদুল ইসলাম" width="320" height="260" loading="lazy" decoding="async" onerror="this.style.visibility='hidden'"></figure>
                            <div class="cm-member-body"><span class="cm-member-role">উপদেষ্টা</span><span class="cm-member-name">মো. শহিদুল ইসলাম</span></div>
                        </article>
                        <article class="cm-member" data-group="কেন্দ্রীয় উপদেষ্টা পরিষদ">
                            <figure><img src="{{ asset('assets/frontend/sko/assets/images/leaders/ec-02.jpg') }}" alt="অধ্যাপক মো. হারুনুর রশিদ" width="320" height="260" loading="lazy" decoding="async" onerror="this.style.visibility='hidden'"></figure>
                            <div class="cm-member-body"><span class="cm-member-role">উপদেষ্টা</span><span class="cm-member-name">অধ্যাপক মো. হারুনুর রশিদ</span></div>
                        </article>
                    </div>
                </div>

                
                <div class="cm-tabpanel" id="cmPanel-standing" role="tabpanel" aria-labelledby="cmTab-standing" tabindex="0" hidden>
                    <h2 class="cm-title"><i class="fa-solid fa-sitemap"></i> স্থায়ী কমিটি</h2>

                    <div class="cm-stand-grid">
                        <a class="cm-stand tone-blue" href="{{ route('frontend.committee-details') }}?id=1"><span class="cm-stand-ico"><i class="fa-solid fa-gavel"></i></span><span class="cm-stand-txt"><strong>নীতি ও আইন কমিটি</strong><small>৭ জন সদস্য</small></span><i class="fa-solid fa-chevron-right cm-stand-go"></i></a>
                        <a class="cm-stand tone-green" href="{{ route('frontend.committee-details') }}?id=1"><span class="cm-stand-ico"><i class="fa-solid fa-hand-holding-heart"></i></span><span class="cm-stand-txt"><strong>কল্যাণ ও সহায়তা কমিটি</strong><small>৯ জন সদস্য</small></span><i class="fa-solid fa-chevron-right cm-stand-go"></i></a>
                        <a class="cm-stand tone-orange" href="{{ route('frontend.committee-details') }}?id=1"><span class="cm-stand-ico"><i class="fa-solid fa-flask"></i></span><span class="cm-stand-txt"><strong>গবেষণা ও প্রকাশনা কমিটি</strong><small>৫ জন সদস্য</small></span><i class="fa-solid fa-chevron-right cm-stand-go"></i></a>
                        <a class="cm-stand tone-teal" href="{{ route('frontend.committee-details') }}?id=1"><span class="cm-stand-ico"><i class="fa-solid fa-graduation-cap"></i></span><span class="cm-stand-txt"><strong>প্রশিক্ষণ ও উন্নয়ন কমিটি</strong><small>৮ জন সদস্য</small></span><i class="fa-solid fa-chevron-right cm-stand-go"></i></a>
                        <a class="cm-stand tone-red" href="{{ route('frontend.committee-details') }}?id=1"><span class="cm-stand-ico"><i class="fa-solid fa-person-dress"></i></span><span class="cm-stand-txt"><strong>মহিলা বিষয়ক কমিটি</strong><small>৬ জন সদস্য</small></span><i class="fa-solid fa-chevron-right cm-stand-go"></i></a>
                        <a class="cm-stand tone-purple" href="{{ route('frontend.committee-details') }}?id=1"><span class="cm-stand-ico"><i class="fa-solid fa-bullhorn"></i></span><span class="cm-stand-txt"><strong>প্রচার ও গণমাধ্যম কমিটি</strong><small>৬ জন সদস্য</small></span><i class="fa-solid fa-chevron-right cm-stand-go"></i></a>
                    </div>
                </div>

                
                <div class="cm-tabpanel" id="cmPanel-members" role="tabpanel" aria-labelledby="cmTab-members" tabindex="0" hidden>
                    <h2 class="cm-title"><i class="fa-solid fa-address-book"></i> সদস্য তালিকা (কেন্দ্রীয়)</h2>

                    <div class="cm-toolbar">
                        <label class="cm-search" for="cmSearch">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input id="cmSearch" type="search" placeholder="নাম / পদবি / কমিটি লিখে খুঁজুন..." autocomplete="off">
                        </label>
                        <div class="cm-count">মোট <strong id="cmResultCount">০</strong> জন</div>
                    </div>

                    <ol class="cm-rows" id="cmMemberList" aria-live="polite"></ol>

                    <div class="cm-empty" id="cmEmpty" hidden>
                        <span class="cm-empty-ico"><i class="fa-solid fa-magnifying-glass"></i></span>
                        <h3>কাউকে পাওয়া যায়নি</h3>
                        <p>অন্য নাম বা পদবি দিয়ে আবার খুঁজে দেখুন।</p>
                        <button type="button" class="cm-pdf" id="cmEmptyReset"><i class="fa-solid fa-rotate-left"></i> খোঁজ মুছুন</button>
                    </div>
                </div>

            </div>
        </section>

        
        <section class="cm-section">
            <div class="container px-lg-4">
                <div class="cm-roles">
                    <h2 class="cm-title"><i class="fa-solid fa-people-group"></i> অন্যান্য গুরুত্বপূর্ণ দায়িত্বপ্রাপ্তগণ</h2>
                    <div class="cm-roles-grid">
                        <a class="cm-role tone-blue" href="{{ route('frontend.committee-details') }}?id=1"><i class="fa-solid fa-users"></i><span>উপদেষ্টা মন্ডলী</span></a>
                        <a class="cm-role tone-green" href="{{ route('frontend.committee-details') }}?id=1"><i class="fa-solid fa-handshake"></i><span>সাংগঠনিক সমন্বয়ক</span></a>
                        <a class="cm-role tone-orange" href="{{ route('frontend.committee-details') }}?id=1"><i class="fa-solid fa-book-open"></i><span>প্রকল্প ও গবেষণা</span></a>
                        <a class="cm-role tone-teal" href="{{ route('frontend.committee-details') }}?id=1"><i class="fa-solid fa-scale-balanced"></i><span>নীতি ও আইনি</span></a>
                        <a class="cm-role tone-red" href="{{ route('frontend.committee-details') }}?id=1"><i class="fa-solid fa-person-dress"></i><span>মহিলা বিষয়ক</span></a>
                        <a class="cm-role tone-blue" href="{{ route('frontend.committee-details') }}?id=1"><i class="fa-solid fa-graduation-cap"></i><span>প্রশিক্ষণ ও উন্নয়ন</span></a>
                        <a class="cm-role tone-green" href="{{ route('frontend.committee-details') }}?id=1"><i class="fa-solid fa-hand-holding-heart"></i><span>কল্যাণ ও সহায়তা</span></a>
                    </div>
                </div>
            </div>
        </section>

    </main>
@endsection

@push('scripts')
<script src="{{ asset('assets/frontend/sko/js/leadership.js') }}" defer></script>
@endpush

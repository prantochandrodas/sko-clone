@extends('layouts.sko')

@section('title', "মহাসচিবের বাণী - SKO | শিক্ষক কর্মচারী ঐক্য জোট")

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/chairman.css') }}">
@endpush

@section('content')
<main class="chairman-page">

        
        <div class="cm-progress" aria-hidden="true"><span id="cmProgressBar"></span></div>

        
        <section class="about-hero">
            <img class="about-hero-bg" src="{{ asset('assets/frontend/sko/assets/images/hero-banner.jpg') }}" alt="" width="1920" height="500" fetchpriority="high" decoding="async" onerror="this.style.display='none'">
            <div class="container px-lg-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb about-breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> হোম</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('frontend.about') }}">SKO পরিচিতি</a></li>
                        <li class="breadcrumb-item active" aria-current="page">মহাসচিবের বাণী</li>
                    </ol>
                </nav>
                <h1 class="hero-title">মহাসচিবের বাণী <span>(Secretary General's Message)</span></h1>
                <p class="hero-subtitle">শিক্ষক, কর্মচারী ও শিক্ষাব্যবস্থার উন্নয়নে ঐক্যবদ্ধ প্রতিশ্রুতি</p>
            </div>
        </section>

        
        <section class="cm-main">
            <div class="container">
                <div class="row g-4">

                    
                    <div class="col-lg-4 col-xl-3">
                        <div class="cm-profile-card">
                            <div class="profile-img-wrapper">
                                <img src="{{ asset('assets/frontend/sko/assets/images/leader-02.jpg') }}" alt="মো. জাকির হোসেন" class="profile-img" width="480" height="528" fetchpriority="high" decoding="async" onerror="this.style.visibility='hidden'">
                            </div>
                            <div class="profile-info">
                                <h2>মো. জাকির হোসেন</h2>
                                <span class="designation">মহাসচিব</span>
                                <span class="org-name">শিক্ষক কর্মচারী ঐক্য জোট (SKO)</span>
                            </div>
                            <details class="profile-more" open>
                                <summary><span>বিস্তারিত তথ্য</span><i class="fa-solid fa-chevron-down" aria-hidden="true"></i></summary>
                                <ul class="profile-highlights">
                                    <li>
                                        <div class="highlight-icon"><i class="fa-solid fa-calendar-check"></i></div>
                                        <div class="hl-text"><small>দায়িত্ব গ্রহণ</small><strong>২০২৫ – বর্তমান</strong></div>
                                    </li>
                                    <li>
                                        <div class="highlight-icon"><i class="fa-solid fa-user-tie"></i></div>
                                        <div class="hl-text"><small>পেশাগত পরিচয়</small><strong>শিক্ষক</strong></div>
                                    </li>
                                    <li>
                                        <div class="highlight-icon"><i class="fa-solid fa-building-columns"></i></div>
                                        <div class="hl-text"><small>কর্মস্থল</small><strong>ঢাকা সরকারি কলেজ, ঢাকা</strong></div>
                                    </li>
                                    <li>
                                        <div class="highlight-icon"><i class="fa-solid fa-users-gear"></i></div>
                                        <div class="hl-text"><small>সাংগঠনিক অভিজ্ঞতা</small><strong>১৫+ বছর</strong></div>
                                    </li>
                                    <li>
                                        <div class="highlight-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                                        <div class="hl-text"><small>শিক্ষাগত যোগ্যতা</small><strong>এম.এ. (শিক্ষা)</strong></div>
                                    </li>
                                </ul>
                            </details>
                        </div>
                    </div>

                    
                    <div class="col-lg-8 col-xl-9">
                        <div class="cm-message-card">
                            <div class="message-header">
                                <div class="message-title">
                                    <span class="message-ico"><i class="fa-solid fa-pen-nib"></i></span>
                                    <div>
                                        <h3>মহাসচিবের বাণী</h3>
                                        <small class="reading-meta"><i class="fa-regular fa-clock"></i> <span id="cmReadTime">পড়ার সময় হিসাব হচ্ছে...</span></small>
                                    </div>
                                </div>

                                <div class="message-tools" role="toolbar" aria-label="পড়ার সরঞ্জাম">
                                    <div class="tool-group" role="group" aria-label="লেখার আকার">
                                        <button type="button" class="tool-btn" id="cmFontDown" aria-label="লেখা ছোট করুন">A<small>−</small></button>
                                        <button type="button" class="tool-btn" id="cmFontUp" aria-label="লেখা বড় করুন">A<small>+</small></button>
                                    </div>
                                    <button type="button" class="tool-btn" id="cmShare" aria-label="শেয়ার করুন"><i class="fa-solid fa-share-nodes"></i></button>
                                    <button type="button" class="tool-btn" id="cmPrint" aria-label="প্রিন্ট করুন"><i class="fa-solid fa-print"></i></button>
                                </div>
                            </div>

                            <div class="quote-box">
                                <i class="fa-solid fa-quote-left quote-icon"></i>
                                <p>শিক্ষক ও কর্মচারীদের ন্যায়সঙ্গত অধিকার, পেশাগত মর্যাদা এবং শিক্ষাবান্ধব কর্মপরিবেশ প্রতিষ্ঠায় আমাদের ঐক্যই আমাদের সবচেয়ে বড় শক্তি।</p>
                                <i class="fa-solid fa-quote-right quote-icon end"></i>
                            </div>

                            <div class="message-body">
                                <p class="greeting">প্রিয় সহকর্মীবৃন্দ,</p>

                                <p>শিক্ষক কর্মচারী ঐক্য জোট (SKO)-এর মহাসচিব হিসেবে আপনাদের সকলের প্রতি আন্তরিক শুভেচ্ছা ও অভিনন্দন জানাচ্ছি। শিক্ষক, কর্মচারী ও সংশ্লিষ্ট সকলের অধিকার, স্বার্থ সংরক্ষণ, পেশাগত উন্নয়ন এবং মানসম্মত শিক্ষাব্যবস্থা গড়ে তোলাই
                                    আমাদের মূল লক্ষ্য।</p>

                                <p>বর্তমান সময়ে শিক্ষা, শিক্ষক ও শিক্ষা প্রতিষ্ঠানের নানা চ্যালেঞ্জ মোকাবিলায় প্রয়োজন সমন্বিত উদ্যোগ, পারস্পরিক সহযোগিতা এবং সাংগঠনিক ঐক্য। SKO সেই লক্ষ্যেই কেন্দ্রীয় সংগঠন হিসেবে সকল সহযোগী সংগঠনকে একত্রিত করে একটি শক্তিশালী,
                                    গতিশীল ও অংশগ্রহণমূলক নেটওয়ার্ক গড়ে তুলতে কাজ করছে।</p>

                                <p>সদস্যদের নিবন্ধন, তথ্যভিত্তিক ব্যবস্থাপনা, স্বচ্ছ ও আধুনিক সেবা, প্রশিক্ষণ ও সক্ষমতা উন্নয়ন, এবং পেশাগত সমস্যার যৌক্তিক সমাধানে আমরা ধারাবাহিকভাবে কাজ করে যাচ্ছি। আপনাদের সক্রিয় অংশগ্রহণ, মূল্যবান মতামত ও সহযোগিতা আমাদের
                                    এই যাত্রাকে আরও শক্তিশালী করবে।</p>

                                <p class="thanks">আসুন, আমরা সবাই ঐক্যবদ্ধভাবে শিক্ষার মান উন্নয়ন ও শিক্ষক-কর্মচারীদের ন্যায়সঙ্গত অধিকার প্রতিষ্ঠায় কাজ করি।</p>

                                <div class="signature-block">
                                    <div class="signature-img">
                                        
                                        <svg viewBox="0 0 200 60 " xmlns="http://www.w3.org/2000/svg " class="hand-signature">
                                            <path d="M10,40 Q30,10 50,30 T90,20 T130,40 T170,20 " fill="none " stroke="#003399 " stroke-width="2 "/>
                                            <path d="M150,45 L180,45 " fill="none " stroke="#003399 " stroke-width="1 "/>
                                        </svg>
                                    </div>
                                    <h4>মো. আবুল হোসেন</h4>
                                    <p>মহাসচিব</p>
                                    <p>শিক্ষক কর্মচারী ঐক্য জোট (SKO)</p>
                                </div>

                                
                                <img class="watermark-logo" src="{{ $systemBranding['logo_url'] }}" alt="" aria-hidden="true" width="300" height="114" loading="lazy" decoding="async" draggable="false">
                            </div>
                        </div>

                        
                        <a class="cm-next" href="{{ route('frontend.chairman') }}">
                            <span class="cm-next-ico"><i class="fa-solid fa-user-graduate"></i></span>
                            <span class="cm-next-txt">
                                <small>আরও পড়ুন</small>
                                <strong>চেয়ারম্যানের বাণী</strong>
                            </span>
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>

                </div>
            </div>
        </section>
    </main>

    

    
    
    

    
    

    

    
@endsection

@push('scripts')
<script src="{{ asset('assets/frontend/sko/js/chairman.js') }}" defer></script>
@endpush

@extends('layouts.sko')

@section('title', 'অনুষ্ঠানের বিস্তারিত - SKO | শিক্ষক কর্মচারী ঐক্য জোট')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/event-details.css') }}">
@endpush

@section('content')
    <div class="container pt-3">
        <div class="alert alert-info" role="status">ডিজাইন প্রিভিউ: নমুনা তথ্য দেখানো হচ্ছে। এই পাতার ফর্ম কোনো তথ্য সার্ভারে
            সংরক্ষণ করে না।</div>
    </div>
    <main class="event-page">


        <section class="about-hero">
            <img class="about-hero-bg" src="{{ asset('assets/frontend/sko/assets/images/hero-banner.jpg') }}" alt=""
                width="1920" height="500" fetchpriority="high" decoding="async" onerror="this.style.display='none'">
            <div class="container px-lg-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb about-breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> হোম</a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ route('frontend.events') }}">অনুষ্ঠান ও কমসূচি</a></li>
                        <li class="breadcrumb-item active" aria-current="page">অনুষ্ঠানের বিস্তারিত</li>
                    </ol>
                </nav>
                <h1 class="hero-title">অনুষ্ঠানের বিস্তারিত <span>(Event Details)</span></h1>
                <p class="hero-subtitle">অনুষ্ঠানের তথ্য, কমসূচি, অংশগ্রহণ ও অনলাইন নিবন্ধন</p>
            </div>
        </section>


        <section class="ev-main">
            <div class="container">
                <div class="row g-4">


                    <div class="col-lg-8">


                        <div class="ev-card mb-4">
                            <div class="ev-banner">
                                <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&q=80&w=1200&h=500"
                                    alt="SKO কেন্দ্রীয় প্রতিনিধি সম্মেলন ২০২৬">
                                <div class="banner-overlay">
                                    <span class="photo-count"><i class="fa-regular fa-image"></i> সময় ছবি (২৪)</span>
                                </div>
                            </div>
                            <div class="ev-info-content">
                                <div class="ev-badges mb-3">
                                    <span class="badge bg-danger">কেন্দ্রীয় অনুষ্ঠান</span>
                                    <span class="badge bg-primary">সম্মেলন</span>
                                </div>
                                <h2 class="ev-title">SKO কেন্দ্রীয় প্রতিনিধি সম্মেলন ২০২৬</h2>

                                <ul class="ev-meta-list">
                                    <li><i class="fa-regular fa-calendar-days"></i> ১৫ ডিসেম্বর, ২০২৬ (মঙ্গলবার)</li>
                                    <li><i class="fa-regular fa-clock"></i> সকাল ১০:০০ - বিকাল ৫:০০</li>
                                    <li><i class="fa-solid fa-location-dot"></i> কৃষিবিদ ইনস্টিটিউট বাংলাদেশ (কাবি), ঢাকা
                                    </li>
                                    <li><i class="fa-solid fa-users"></i> প্রত্যাশিত অংশগ্রহণকারী: ১,২০০+</li>
                                </ul>

                                <div class="ev-status-row">
                                    <span class="status-badge bg-success"><i class="fa-solid fa-circle-check"></i> নিবন্ধন
                                        চলছে</span>
                                    <span class="deadline-text"><i class="fa-regular fa-calendar-xmark"></i> নিবন্ধনের শেষ
                                        তারিখ: <strong>১০ ডিসেম্বর, ২০২৬</strong></span>
                                </div>
                            </div>
                        </div>


                        <div class="ev-tabs-wrapper mb-4">
                            <ul class="nav nav-pills ev-tabs" id="eventTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="details-tab" data-bs-toggle="pill"
                                        data-bs-target="#details" type="button" role="tab" aria-selected="true"><i
                                            class="fa-solid fa-circle-info"></i> অনুষ্ঠান সম্পর্কে</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="schedule-tab" data-bs-toggle="pill"
                                        data-bs-target="#schedule" type="button" role="tab" aria-selected="false"><i
                                            class="fa-regular fa-clock"></i> কমসূচি</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="eligibility-tab" data-bs-toggle="pill"
                                        data-bs-target="#eligibility" type="button" role="tab" aria-selected="false"><i
                                            class="fa-solid fa-user-check"></i> অংশগ্রহণের যোগ্যতা</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="guidelines-tab" data-bs-toggle="pill"
                                        data-bs-target="#guidelines" type="button" role="tab" aria-selected="false"><i
                                            class="fa-regular fa-file-lines"></i> নিবন্ধন নির্দেশিকা</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="downloads-tab" data-bs-toggle="pill"
                                        data-bs-target="#downloads" type="button" role="tab"
                                        aria-selected="false"><i class="fa-solid fa-download"></i> সংযুক্তি</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="venue-tab" data-bs-toggle="pill"
                                        data-bs-target="#venue" type="button" role="tab" aria-selected="false"><i
                                            class="fa-solid fa-map-location-dot"></i> স্থান ও যোগাযোগ</button>
                                </li>
                            </ul>
                        </div>


                        <div class="tab-content ev-tab-content" id="eventTabsContent">

                            <div class="tab-pane fade show active" id="details" role="tabpanel">
                                <div class="ev-card p-4 mb-4">
                                    <h3 class="section-subtitle"><i class="fa-solid fa-circle-info text-primary"></i>
                                        অনুষ্ঠানের বিস্তারিত</h3>
                                    <p class="text-justify">শিক্ষক কর্মচারী ঐক্য জোট (SKO)-এর বার্ষিক কেন্দ্রীয় প্রতিনিধি
                                        সম্মেলন ২০২৬ আগামী ১৫ ডিসেম্বর, ২০২৬ তারিখে ঢাকাস্থ কৃষিবিদ ইনস্টিটিউট বাংলাদেশ
                                        (কাবি) মিলনায়তনে অনুষ্ঠিত হবে। এই সম্মেলনে কেন্দ্রীয় সংগঠন এবং সহযোগী
                                        সংগঠনসমূহের কেন্দ্রীয়, বিভাগীয়, জেলা ও উপজেলা পর্যায়ের নির্বাচিত প্রতিনিধিবৃন্দ
                                        অংশগ্রহণ করবেন।</p>
                                    <p class="text-justify">সম্মেলনে সংগঠনের বর্তমান কার্যক্রম, আগামী দিনের কর্মপরিকল্পনা,
                                        নীতিমালা পর্যালোচনা এবং শিক্ষক-কর্মচারীদের অধিকার, মর্যাদা ও কল্যাণসংশ্লিষ্ট
                                        গুরুত্বপূর্ণ বিষয়ে আলোচনা ও সিদ্ধান্ত গ্রহণ করা হবে।</p>

                                    <div class="ev-info-grid mt-4">
                                        <div class="info-box">
                                            <div class="icon"><i class="fa-solid fa-users"></i></div>
                                            <div class="text">
                                                <span>আয়োজক</span>
                                                <strong>SKO কেন্দ্রীয় সংগঠন</strong>
                                            </div>
                                        </div>
                                        <div class="info-box">
                                            <div class="icon"><i class="fa-solid fa-handshake"></i></div>
                                            <div class="text">
                                                <span>সহযোগী</span>
                                                <strong>সকল সহযোগী সংগঠন</strong>
                                            </div>
                                        </div>
                                        <div class="info-box">
                                            <div class="icon"><i class="fa-solid fa-user-group"></i></div>
                                            <div class="text">
                                                <span>অংশগ্রহণকারী</span>
                                                <strong>১,২০০+</strong>
                                            </div>
                                        </div>
                                        <div class="info-box">
                                            <div class="icon"><i class="fa-solid fa-calendar-check"></i></div>
                                            <div class="text">
                                                <span>ধরন</span>
                                                <strong>কেন্দ্রীয় প্রতিনিধি সম্মেলন</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="ev-card p-4">
                                    <h3 class="section-subtitle"><i class="fa-solid fa-bullseye text-primary"></i>
                                        অনুষ্ঠানের উদ্দেশ্য</h3>
                                    <ul class="objectives-list">
                                        <li><i class="fa-solid fa-circle-check text-success"></i> সংগঠনের বার্ষিক কার্যক্রম
                                            পর্যালোচনা</li>
                                        <li><i class="fa-solid fa-circle-check text-success"></i> ভবিষ্যৎ কর্মপরিকল্পনা
                                            নির্ধারণ</li>
                                        <li><i class="fa-solid fa-circle-check text-success"></i> শিক্ষক-কর্মচারীদের অধিকার
                                            ও কল্যাণ</li>
                                        <li><i class="fa-solid fa-circle-check text-success"></i> নীতি ও দিকনির্দেশনা
                                            প্রদান</li>
                                        <li><i class="fa-solid fa-circle-check text-success"></i> সাংগঠনিক ঐক্য সুদৃঢ়করণ
                                        </li>
                                    </ul>
                                </div>
                            </div>


                            <div class="tab-pane fade" id="schedule" role="tabpanel">
                                <div class="ev-card p-4">
                                    <h3 class="section-subtitle">কমসূচি</h3>
                                    <p class="text-muted">বিস্তারিত কমসূচি শীঘ্রই আপলোড করা হবে।</p>
                                </div>
                            </div>


                            <div class="tab-pane fade" id="eligibility" role="tabpanel">
                                <div class="ev-card p-4">
                                    <h3 class="section-subtitle">অংশগ্রহণের যোগ্যতা</h3>
                                    <p class="text-muted">কেন্দ্রীয়, বিভাগীয়, জেলা ও উপজেলা কমিটির নির্বাচিত প্রতিনিধিগণ।
                                    </p>
                                </div>
                            </div>


                            <div class="tab-pane fade" id="guidelines" role="tabpanel">
                                <div class="ev-card p-4">
                                    <h3 class="section-subtitle">নিবন্ধন নির্দেশিকা</h3>
                                    <p class="text-muted">অনলাইনে ফর্ম পূরণ করে নিবন্ধন সম্পন্ন করুন।</p>
                                </div>
                            </div>


                            <div class="tab-pane fade" id="downloads" role="tabpanel">
                                <div class="ev-card p-4">
                                    <h3 class="section-subtitle">সংযুক্তি (ডাউনলোড)</h3>
                                    <ul class="download-list">
                                        <li><a href="#"><i class="fa-regular fa-file-pdf text-danger"></i>
                                                অনুষ্ঠানের বিজ্ঞপ্তি (PDF)</a></li>
                                        <li><a href="#"><i class="fa-regular fa-file-pdf text-danger"></i> কমিটির
                                                সমন্বয়সূচি (PDF)</a></li>
                                        <li><a href="#"><i class="fa-regular fa-file-pdf text-danger"></i> নিবন্ধন
                                                নির্দেশিকা (PDF)</a></li>
                                    </ul>
                                </div>
                            </div>


                            <div class="tab-pane fade" id="venue" role="tabpanel">
                                <div class="ev-card p-4">
                                    <h3 class="section-subtitle">স্থান ও যোগাযোগ</h3>
                                    <p>কৃষিবিদ ইনস্টিটিউট বাংলাদেশ (কাবি), শেরেবাংলা নগর, ঢাকা।</p>
                                </div>
                            </div>
                        </div>


                        <div class="ev-card p-4 mt-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h3 class="section-subtitle mb-0"><i class="fa-regular fa-image text-primary"></i>
                                    অনুষ্ঠানের ছবি (পূর্ববর্তী আয়োজন)</h3>
                            </div>
                            <div class="gallery-slider-wrapper">
                                <button class="gallery-nav prev"><i class="fa-solid fa-chevron-left"></i></button>
                                <div class="gallery-track">
                                    <div class="gallery-slide">
                                        <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&q=80&w=300&h=200"
                                            alt="Event Photo 1">
                                    </div>
                                    <div class="gallery-slide">
                                        <img src="https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&q=80&w=300&h=200"
                                            alt="Event Photo 2">
                                    </div>
                                    <div class="gallery-slide">
                                        <img src="https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&q=80&w=300&h=200"
                                            alt="Event Photo 3">
                                    </div>
                                    <div class="gallery-slide">
                                        <img src="https://images.unsplash.com/photo-1475721027785-f74eccf877e2?auto=format&fit=crop&q=80&w=300&h=200"
                                            alt="Event Photo 4">
                                    </div>
                                </div>
                                <button class="gallery-nav next"><i class="fa-solid fa-chevron-right"></i></button>
                            </div>
                        </div>

                    </div>


                    <div class="col-lg-4">


                        <div class="ev-card form-card mb-4">
                            <div class="form-header">
                                <h3><i class="fa-solid fa-pen-to-square"></i> অনলাইনে নিবন্ধন করুন</h3>
                            </div>
                            <div class="form-body">
                                <form data-design-preview>
                                    <div class="mb-3">
                                        <label class="form-label">সদস্যের ধরন <span class="text-danger">*</span></label>
                                        <select class="form-select">
                                            <option selected>নিয়মিত সদস্য</option>
                                            <option>সহযোগী সদস্য</option>
                                            <option>প্রতিনিধি</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">সংগঠন (সহযোগী সংগঠন) <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select">
                                            <option selected>নির্বাচন করুন</option>
                                            <option>BCTA</option>
                                            <option>BSTA</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">নাম (বাংলায়) <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fa-regular fa-user"></i></span>
                                            <input type="text" class="form-control"
                                                placeholder="আপনার পূর্ণ নাম লিখুন...">
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">মোবাইল নম্বর <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
                                            <input type="tel" class="form-control" placeholder="01XXXXXXXXX">
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-register w-100">
                                        <i class="fa-solid fa-arrow-right-to-bracket"></i> নিবন্ধন করুন
                                    </button>
                                </form>
                                <div class="form-notice mt-3">
                                    <i class="fa-solid fa-circle-info text-primary"></i> নিবন্ধন সম্পন্ন হলে SMS ও ইমেইলে
                                    নিশ্চিতকরণ বার্তা পাঠানো হবে।
                                </div>
                            </div>
                        </div>


                        <div class="ev-card other-events-card">
                            <div class="other-events-header">
                                <h3><i class="fa-regular fa-calendar-days"></i> অন্যান্য আসন্ন অনুষ্ঠান</h3>
                            </div>
                            <ul class="other-events-list">
                                <li>
                                    <div class="event-thumb">
                                        <img src="https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&q=80&w=100&h=80"
                                            alt="Event">
                                    </div>
                                    <div class="event-info">
                                        <h4>শিক্ষক প্রশিক্ষণ কর্মশালা</h4>
                                        <span><i class="fa-regular fa-calendar"></i> ০৮ ডিসেম্বর, ২০২৬ | ঢাকা</span>
                                    </div>
                                    <i class="fa-solid fa-chevron-right arrow"></i>
                                </li>
                                <li>
                                    <div class="event-thumb">
                                        <img src="https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&q=80&w=100&h=80"
                                            alt="Event">
                                    </div>
                                    <div class="event-info">
                                        <h4>বিভাগীয় সমন্বয় সভা</h4>
                                        <span><i class="fa-regular fa-calendar"></i> ২৪ নভেম্বর, ২০২৬ | চট্টগ্রাম</span>
                                    </div>
                                    <i class="fa-solid fa-chevron-right arrow"></i>
                                </li>
                                <li>
                                    <div class="event-thumb">
                                        <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&q=80&w=100&h=80"
                                            alt="Event">
                                    </div>
                                    <div class="event-info">
                                        <h4>নীতি ও পরিকল্পনা সভা</h4>
                                        <span><i class="fa-regular fa-calendar"></i> ৩০ নভেম্বর, ২০২৬ | রাজশাহী</span>
                                    </div>
                                    <i class="fa-solid fa-chevron-right arrow"></i>
                                </li>
                            </ul>
                            <div class="other-events-footer">
                                <a href="{{ route('frontend.events') }}" class="btn-view-all-events">সব অনুষ্ঠান দেখুন <i
                                        class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('scripts')
    <script src="{{ asset('assets/frontend/sko/js/event-details.js') }}" defer></script>
@endpush

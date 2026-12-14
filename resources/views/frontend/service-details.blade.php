@extends('layouts.sko')

@section('title', "সেবার বিস্তারিত - সদস্যপদ নবায়ন | SKO")

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/service-details.css') }}">
@endpush

@section('content')
<main class="sd-page">

        
        <section class="about-hero">
            <img class="about-hero-bg" src="{{ asset('assets/frontend/sko/assets/images/hero-banner.jpg') }}" alt="" width="1920" height="500" fetchpriority="high" decoding="async" onerror="this.style.display='none'">
            <div class="container px-lg-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb about-breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> হোম</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('frontend.member-services') }}">সদস্য সেবাসমূহ</a></li>
                        <li class="breadcrumb-item active" aria-current="page">সদস্যপদ নবায়ন</li>
                    </ol>
                </nav>
                <h1 class="hero-title">সেবার বিস্তারিত <span>(Service Details)</span></h1>
                <p class="hero-subtitle">সদস্য সেবা সম্পর্কে বিস্তারিত তথ্য, আবেদন প্রক্রিয়া ও প্রয়োজনীয় নির্দেশনা</p>
            </div>
        </section>

        
        <section class="sd-main">
            <div class="container">
                <div class="row g-4">

                    
                    <div class="col-xl-3 col-lg-4 order-2 order-lg-1">
                        <div class="sd-sidebar-widget widget-service-nav">
                            <div class="widget-header">
                                <i class="fa-solid fa-border-all"></i> সদস্য সেবাসমূহ
                            </div>
                            <ul class="service-nav-list">
                                <li><a href="#"><i class="fa-regular fa-user"></i> সদস্য নিবন্ধন</a></li>
                                <li><a href="#" class="active"><i class="fa-solid fa-arrows-rotate"></i> সদস্যপদ নবায়ন <i class="fa-solid fa-circle-chevron-right ms-auto"></i></a></li>
                                <li><a href="#"><i class="fa-regular fa-id-card"></i> সদস্য পরিচয়পত্র</a></li>
                                <li><a href="#"><i class="fa-solid fa-qrcode"></i> QR যাচাই</a></li>
                                <li><a href="#"><i class="fa-solid fa-certificate"></i> সনদপত্র</a></li>
                                <li><a href="#"><i class="fa-regular fa-calendar-check"></i> অনুষ্ঠানে নিবন্ধন</a></li>
                                <li><a href="#"><i class="fa-solid fa-hand-holding-heart"></i> সদস্য কল্যাণ</a></li>
                                <li><a href="#"><i class="fa-solid fa-book-open"></i> প্রশিক্ষণ ও উন্নয়ন</a></li>
                                <li><a href="#"><i class="fa-solid fa-file-arrow-down"></i> ফর্ম ও ডাউনলোড</a></li>
                                <li><a href="#"><i class="fa-regular fa-comments"></i> অভিযোগ ও পরামর্শ</a></li>
                                <li><a href="#"><i class="fa-solid fa-scale-balanced"></i> আইনি সহায়তা</a></li>
                                <li><a href="#"><i class="fa-solid fa-users-gear"></i> সদস্য তথ্য হালনাগাদ</a></li>
                            </ul>
                        </div>
                    </div>

                    
                    <div class="col-xl-6 col-lg-8 order-1 order-lg-2">
                        <div class="sd-content-wrapper">

                            
                            <div class="sd-page-header">
                                <div class="sd-title-group">
                                    <div class="sd-title-icon"><i class="fa-solid fa-arrows-rotate"></i></div>
                                    <div>
                                        <h2>সদস্যপদ নবায়ন <span>(Membership Renewal)</span></h2>
                                        <p>বর্তমান সদস্যপদের মেয়াদ শেষ হওয়ার পূর্বে নির্ধারিত প্রক্রিয়ায় সদস্যপদ নবায়ন করে আপনার সদস্যপদ সক্রিয় রাখুন।</p>
                                    </div>
                                </div>
                                <span class="badge-status"><i class="fa-solid fa-circle-check"></i> সক্রিয় সেবা</span>
                            </div>

                            
                            <div class="sd-info-grid">
                                <div class="sd-info-card">
                                    <i class="fa-regular fa-calendar-days text-primary"></i>
                                    <div>
                                        <h6>নবায়নের সময়</h6>
                                        <p>মেয়াদ শেষের পূর্বে যে কোনো সময়</p>
                                    </div>
                                </div>
                                <div class="sd-info-card">
                                    <i class="fa-solid fa-money-bill-wave text-warning"></i>
                                    <div>
                                        <h6>নবায়ন ফি</h6>
                                        <p>সংগঠনভেদে নির্ধারিত (মেয়াদভিত্তিক)</p>
                                    </div>
                                </div>
                                <div class="sd-info-card">
                                    <i class="fa-regular fa-user text-purple"></i>
                                    <div>
                                        <h6>কাহারা নবায়ন করবেন</h6>
                                        <p>বর্তমান নিবন্ধিত সকল সদস্য</p>
                                    </div>
                                </div>
                                <div class="sd-info-card">
                                    <i class="fa-regular fa-clock text-info"></i>
                                    <div>
                                        <h6>প্রক্রিয়ার সময়</h6>
                                        <p>সাধারণত ১-৩ কার্যদিবস</p>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <div class="sd-box">
                                        <div class="sd-box-header">
                                            <i class="fa-solid fa-circle-info text-primary"></i>
                                            <h5>সেবার বিবরণ</h5>
                                        </div>
                                        <p class="sd-box-text">সদস্যপদ নবায়ন হলো বিদ্যমান সদস্যপদের মেয়াদ বৃদ্ধি ও সক্রিয়তা অব্যাহত রাখার প্রক্রিয়া। নির্ধারিত নবায়ন ফি পরিশোধ এবং প্রয়োজনীয় তথ্য নিশ্চিত করার মাধ্যমে সদস্যপদ পুনরায় নির্ধারিত মেয়াদের জন্য সক্রিয় করা
                                            হয়।
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="sd-box">
                                        <div class="sd-box-header">
                                            <i class="fa-solid fa-list-check text-primary"></i>
                                            <h5>প্রয়োজনীয় নথিপত্র</h5>
                                        </div>
                                        <ul class="sd-check-list">
                                            <li><i class="fa-solid fa-check"></i> বর্তমান সদস্য আইডি/রেজিস্ট্রেশন নম্বর</li>
                                            <li><i class="fa-solid fa-check"></i> জাতীয় পরিচয়পত্র (NID) / পরিচয়পত্রের কপি</li>
                                            <li><i class="fa-solid fa-check"></i> সাম্প্রতিক পাসপোর্ট সাইজের ছবি (JPG/PNG)</li>
                                            <li><i class="fa-solid fa-check"></i> নবায়ন ফি (নির্ধারিত হারে)</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="sd-steps-section">
                                <div class="sd-box-header mb-4">
                                    <i class="fa-solid fa-arrow-right-arrow-left text-primary"></i>
                                    <h5>নবায়নের ধাপসমূহ</h5>
                                </div>
                                <div class="sd-steps-flow">
                                    <div class="sd-step">
                                        <div class="step-icon bg-blue"><i class="fa-regular fa-user"></i></div>
                                        <h6>লগইন করুন</h6>
                                        <p>(সদস্য পোর্টালে)</p>
                                    </div>
                                    <div class="step-arrow"><i class="fa-solid fa-chevron-right"></i></div>

                                    <div class="sd-step">
                                        <div class="step-icon bg-green"><i class="fa-regular fa-pen-to-square"></i></div>
                                        <h6>নবায়ন ফর্ম পূরণ করুন</h6>
                                    </div>
                                    <div class="step-arrow"><i class="fa-solid fa-chevron-right"></i></div>

                                    <div class="sd-step">
                                        <div class="step-icon bg-purple"><i class="fa-solid fa-money-bill-transfer"></i></div>
                                        <h6>নির্ধারিত ফি পরিশোধ করুন</h6>
                                    </div>
                                    <div class="step-arrow"><i class="fa-solid fa-chevron-right"></i></div>

                                    <div class="sd-step">
                                        <div class="step-icon bg-orange"><i class="fa-solid fa-file-signature"></i></div>
                                        <h6>আবেদন যাচাই ও অনুমোদন</h6>
                                    </div>
                                    <div class="step-arrow"><i class="fa-solid fa-chevron-right"></i></div>

                                    <div class="sd-step">
                                        <div class="step-icon bg-teal"><i class="fa-solid fa-circle-check"></i></div>
                                        <h6>নবায়ন সম্পন্ন</h6>
                                        <p>(ডিজিটাল রসিদসহ)</p>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="sd-bottom-tabs">
                                <ul class="nav nav-tabs" id="sdTab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="faq-tab" data-bs-toggle="tab" data-bs-target="#faq" type="button" role="tab" aria-controls="faq" aria-selected="true">
                                            <i class="fa-regular fa-circle-question"></i> সাধারণ জিজ্ঞাসা (FAQ)
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="instructions-tab" data-bs-toggle="tab" data-bs-target="#instructions" type="button" role="tab" aria-controls="instructions" aria-selected="false">
                                            <i class="fa-solid fa-book-open"></i> গুরুত্বপূর্ণ নির্দেশনা
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="download-tab" data-bs-toggle="tab" data-bs-target="#download" type="button" role="tab" aria-controls="download" aria-selected="false">
                                            <i class="fa-solid fa-download"></i> সম্পর্কিত ডাউনলোড
                                        </button>
                                    </li>
                                </ul>
                                <div class="tab-content" id="sdTabContent">
                                    
                                    <div class="tab-pane fade show active" id="faq" role="tabpanel" aria-labelledby="faq-tab">
                                        <div class="accordion sd-accordion" id="faqAccordion">
                                            <div class="accordion-item">
                                                <h2 class="accordion-header">
                                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true">
                                                        ১. কখন সদস্যপদ নবায়ন করা যাবে?
                                                    </button>
                                                </h2>
                                                <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                                    <div class="accordion-body">
                                                        আপনার সদস্যপদের মেয়াদ শেষ হওয়ার ৩০ দিন পূর্ব থেকে মেয়াদ শেষ হওয়ার পরবর্তী ৩০ দিন পর্যন্ত অনলাইনে নবায়ন করা যাবে। তবে মেয়াদ শেষের পূর্বেই নবায়ন করা উত্তম।
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-item">
                                                <h2 class="accordion-header">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false">
                                                        ২. নবায়নের জন্য কি নতুন নিবন্ধন করতে হবে?
                                                    </button>
                                                </h2>
                                                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                                    <div class="accordion-body">
                                                        না, নতুন নিবন্ধনের প্রয়োজন নেই। শুধুমাত্র আপনার বিদ্যমান সদস্য আইডি দিয়ে লগইন করে নবায়ন ফি পরিশোধ করলেই হবে।
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-item">
                                                <h2 class="accordion-header">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false">
                                                        ৩. নবায়ন ফি কিভাবে পরিশোধ করব?
                                                    </button>
                                                </h2>
                                                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                                    <div class="accordion-body">
                                                        নবায়ন ফি বিকাশ, নগদ, রকেট অথবা সরাসরি ব্যাংক ট্রান্সফারের মাধ্যমে পরিশোধ করতে পারবেন। পেমেন্ট গেটওয়ে ব্যবহার করে কার্ড দিয়েও পেমেন্ট করা যাবে।
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-item">
                                                <h2 class="accordion-header">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" aria-expanded="false">
                                                        ৪. নবায়ন হলে আমি কি নতুন আইডি কার্ড পাব?
                                                    </button>
                                                </h2>
                                                <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                                    <div class="accordion-body">
                                                        হ্যাঁ, নবায়ন সফল হলে আপনি ড্যাশবোর্ড থেকে নতুন মেয়াদসহ ডিজিটাল সদস্য আইডি কার্ড ডাউনলোড করতে পারবেন।
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    
                                    <div class="tab-pane fade" id="instructions" role="tabpanel" aria-labelledby="instructions-tab">
                                        <div class="p-3 text-muted">
                                            <p>নবায়ন প্রক্রিয়া সফল করতে নিচের নির্দেশনাগুলো অনুসরণ করুন:</p>
                                            <ul>
                                                <li>নিশ্চিত করুন আপনার প্রদানকৃত মোবাইল নম্বর ও ইমেইল সচল আছে।</li>
                                                <li>পেমেন্ট করার পর ট্রানজেকশন আইডি (TrxID) সংরক্ষণ করুন।</li>
                                                <li>ছবি আপলোড করার সময় সাদা ব্যাকগ্রাউন্ডে তোলা স্পষ্ট ছবি ব্যবহার করুন।</li>
                                            </ul>
                                        </div>
                                    </div>

                                    
                                    <div class="tab-pane fade" id="download" role="tabpanel" aria-labelledby="download-tab">
                                        <div class="p-3 text-muted">
                                            <p>নবায়ন সংক্রান্ত প্রয়োজনীয় ফর্ম ও ডকুমেন্ট ডাউনলোড করুন:</p>
                                            <a href="#" class="btn btn-sm btn-outline-primary mb-2 d-block w-50"><i class="fa-solid fa-file-pdf me-2"></i> নবায়ন নির্দেশিকা (PDF)</a>
                                            <a href="#" class="btn btn-sm btn-outline-primary d-block w-50"><i class="fa-solid fa-file-word me-2"></i> অফলাইন নবায়ন ফর্ম (DOCX)</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    
                    <div class="col-xl-3 col-lg-12 order-3">
                        
                        <div class="sd-sidebar-widget widget-renew-action">
                            <div class="widget-header">
                                <i class="fa-solid fa-pen-to-square"></i> এখনই সদস্যপদ নবায়ন করুন
                            </div>
                            <div class="widget-body">
                                <p>আপনার সদস্যপদের মেয়াদ শেষ হওয়ার আগে এখনই অনলাইনে নবায়ন করুন।</p>
                                <a href="{{ route('frontend.login') }}" class="btn-renew">
                                    <i class="fa-solid fa-arrows-rotate"></i> সদস্যপদ নবায়ন করুন <i class="fa-solid fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>

                        
                        <div class="sd-sidebar-widget widget-member-info">
                            <div class="widget-header">
                                <i class="fa-regular fa-user"></i> আপনার সদস্য তথ্য
                            </div>
                            <div class="widget-body p-0">
                                <table class="member-info-table">
                                    <tr>
                                        <td>সদস্য আইডি</td>
                                        <td>: SKO-102458</td>
                                    </tr>
                                    <tr>
                                        <td>নাম</td>
                                        <td>: মোঃ রফিকুল ইসলাম</td>
                                    </tr>
                                    <tr>
                                        <td>সংগঠন</td>
                                        <td>: বাংলাদেশ শিক্ষক সমিতি (BSTA)</td>
                                    </tr>
                                    <tr>
                                        <td>সদস্যপদের মেয়াদ</td>
                                        <td>: ৩১ ডিসেম্বর, ২০২৬</td>
                                    </tr>
                                    <tr>
                                        <td>বর্তমান অবস্থা</td>
                                        <td>: <span class="badge bg-success">সক্রিয়</span></td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        
                        <div class="sd-sidebar-widget widget-helpdesk">
                            <div class="widget-header">
                                <i class="fa-solid fa-headset"></i> সাহায্য প্রয়োজন?
                            </div>
                            <div class="widget-body">
                                <p>নবায়ন সংক্রান্ত যেকোনো সহায়তায় আমাদের হেল্পডেস্কে যোগাযোগ করুন।</p>
                                <div class="helpdesk-contact">
                                    <a href="tel:+8801700000000"><i class="fa-solid fa-phone"></i> +880 1700-000000</a>
                                    <a href="mailto:support@sko.org.bd"><i class="fa-regular fa-envelope"></i> support@sko.org.bd</a>
                                </div>
                                <a href="{{ route('frontend.contact') }}" class="btn-helpdesk-outline">
                                    <i class="fa-regular fa-comment-dots"></i> অনলাইন সহায়তা নিন
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('scripts')
<script src="{{ asset('assets/frontend/sko/js/service-details.js') }}" defer></script>
@endpush

@extends('layouts.sko')

@section('title', "সদস্যপদ নবায়ন - SKO | শিক্ষক কর্মচারী ঐক্য জোট")

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/membership-renewal-service-details.css') }}">
@endpush

@section('content')
<div class="container pt-3"><div class="alert alert-info" role="status">ডিজাইন প্রিভিউ: নমুনা তথ্য দেখানো হচ্ছে। এই পাতার ফর্ম কোনো তথ্য সার্ভারে সংরক্ষণ করে না।</div></div>
<main class="mrs-page">

        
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
                <h1 class="hero-title">সদস্যপদ নবায়ন <span>(Membership Renewal)</span></h1>
                <p class="hero-subtitle">আপনার SKO সদস্যপদ নবায়ন করুন এবং সক্রিয় সদস্য হিসেবে সকল সুবিধা উপভোগ করুন</p>
            </div>
        </section>

        
        <section class="mrs-main">
            <div class="container">
                <div class="row g-4">

                    
                    <div class="col-lg-3 col-xl-2">
                        <div class="mrs-sidebar-widget widget-service-nav">
                            <div class="widget-header">
                                <i class="fa-solid fa-list-check"></i> সদস্য সেবাসমূহ
                            </div>
                            <ul class="service-nav-list">
                                <li><a href="{{ route('frontend.registration') }}"><i class="fa-solid fa-id-card"></i> সদস্য নিবন্ধন <i class="fa-solid fa-chevron-right ms-auto"></i></a></li>
                                <li><a href="{{ route('frontend.membership-renewal-service-details') }}" class="active"><i class="fa-solid fa-arrows-rotate"></i> সদস্যপদ নবায়ন <i class="fa-solid fa-chevron-right ms-auto"></i></a></li>
                                <li><a href="{{ route('frontend.verify-member') }}"><i class="fa-solid fa-user-check"></i> সদস্য যাচাই <i class="fa-solid fa-chevron-right ms-auto"></i></a></li>
                                <li><a href="{{ route('frontend.verify-qr') }}"><i class="fa-solid fa-qrcode"></i> QR যাচাই <i class="fa-solid fa-chevron-right ms-auto"></i></a></li>
                                <li><a href="#"><i class="fa-solid fa-address-card"></i> পরিচয়পত্র ডাউনলোড <i class="fa-solid fa-chevron-right ms-auto"></i></a></li>
                                <li><a href="#"><i class="fa-solid fa-certificate"></i> সনদপত্র <i class="fa-solid fa-chevron-right ms-auto"></i></a></li>
                                <li><a href="#"><i class="fa-solid fa-hand-holding-heart"></i> কল্যাণ সুবিধা <i class="fa-solid fa-chevron-right ms-auto"></i></a></li>
                                <li><a href="{{ route('frontend.contact') }}"><i class="fa-solid fa-headset"></i> সহায়তা <i class="fa-solid fa-chevron-right ms-auto"></i></a></li>
                            </ul>
                        </div>

                        
                        <div class="mrs-sidebar-widget widget-helpdesk mt-4">
                            <div class="widget-header">
                                <i class="fa-solid fa-headset"></i> সহায়তা কেন্দ্র
                            </div>
                            <div class="widget-body">
                                <p>নবায়ন সংক্রান্ত যেকোনো সমস্যায় আমাদের সাথে যোগাযোগ করুন।</p>
                                <div class="helpdesk-contact">
                                    <a href="tel:+8801700000000"><i class="fa-solid fa-phone"></i> +880 1700-000000</a>
                                    <a href="mailto:support@sko.org.bd"><i class="fa-solid fa-envelope"></i> support@sko.org.bd</a>
                                </div>
                                <a href="{{ route('frontend.contact') }}" class="btn-helpdesk-outline">
                                    <i class="fa-solid fa-paper-plane"></i> অনলাইন সহায়তা
                                </a>
                            </div>
                        </div>
                    </div>

                    
                    <div class="col-lg-9 col-xl-7">
                        <div class="mrs-content-wrapper">

                            
                            <div class="mrs-page-header">
                                <div class="mrs-title-group">
                                    <div class="mrs-title-icon">
                                        <i class="fa-solid fa-arrows-rotate"></i>
                                    </div>
                                    <div>
                                        <h2>সদস্যপদ নবায়ন করুন <span>(Renew Membership)</span></h2>
                                        <p>আপনার সদস্যপদ সক্রিয় রাখতে নিচের তথ্যগুলো পূরণ করুন</p>
                                    </div>
                                </div>
                                <span class="badge-status"><i class="fa-solid fa-circle-check"></i> সক্রিয় সেবা</span>
                            </div>

                            
                            <div class="mrs-info-grid">
                                <div class="mrs-info-card">
                                    <i class="fa-solid fa-clock text-purple"></i>
                                    <div>
                                        <h6>প্রক্রিয়াকরণ সময়</h6>
                                        <p>সর্বোচ্চ ২৪ ঘন্টা</p>
                                    </div>
                                </div>
                                <div class="mrs-info-card">
                                    <i class="fa-solid fa-money-bill-wave text-green"></i>
                                    <div>
                                        <h6>নবায়ন ফি</h6>
                                        <p>৫০০ টাকা (বার্ষিক)</p>
                                    </div>
                                </div>
                                <div class="mrs-info-card">
                                    <i class="fa-solid fa-calendar-check text-blue"></i>
                                    <div>
                                        <h6>মেয়াদকাল</h6>
                                        <p>১ বছর (১২ মাস)</p>
                                    </div>
                                </div>
                                <div class="mrs-info-card">
                                    <i class="fa-solid fa-shield-halved text-orange"></i>
                                    <div>
                                        <h6>নিরাপত্তা</h6>
                                        <p>SSL এনক্রিপ্টেড</p>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="mrs-form-card">
                                <div class="mrs-form-header">
                                    <h5><i class="fa-solid fa-file-pen"></i> নবায়ন ফর্ম</h5>
                                </div>
                                <form data-design-preview id="renewalForm" class="mrs-form" novalidate>
                                    
                                    <div class="step-indicator mb-4">
                                        <div class="step active" data-step="1">
                                            <div class="step-circle">1</div>
                                            <span>সদস্য যাচাই</span>
                                        </div>
                                        <div class="step-line"></div>
                                        <div class="step" data-step="2">
                                            <div class="step-circle">2</div>
                                            <span>তথ্য নিশ্চিতকরণ</span>
                                        </div>
                                        <div class="step-line"></div>
                                        <div class="step" data-step="3">
                                            <div class="step-circle">3</div>
                                            <span>ফি প্রদান</span>
                                        </div>
                                        <div class="step-line"></div>
                                        <div class="step" data-step="4">
                                            <div class="step-circle">4</div>
                                            <span>সম্পন্ন</span>
                                        </div>
                                    </div>

                                    
                                    <div class="form-step" id="step1">
                                        <div class="step-content">
                                            <h6 class="step-title"><i class="fa-solid fa-user-magnifying-glass"></i> সদস্য যাচাই করুন</h6>
                                            <p class="step-desc">আপনার সদস্য আইডি বা নিবন্ধিত মোবাইল নম্বর দিয়ে যাচাই করুন</p>

                                            <div class="form-group mb-3">
                                                <label class="form-label">সদস্য আইডি <span class="text-danger">*</span></label>
                                                <div class="input-icon-wrap">
                                                    <i class="fa-solid fa-id-badge"></i>
                                                    <input type="text" class="form-control" id="memberId" placeholder="যেমন: SKO-2024-00123" required>
                                                </div>
                                                <div class="form-hint">আপনার সদস্যপত্রে সদস্য আইডি পাওয়া যাবে</div>
                                            </div>

                                            <div class="form-group mb-3">
                                                <label class="form-label">নিবন্ধিত মোবাইল নম্বর <span class="text-danger">*</span></label>
                                                <div class="input-icon-wrap">
                                                    <i class="fa-solid fa-phone"></i>
                                                    <input type="tel" class="form-control" id="mobileNumber" placeholder="01XXXXXXXXX" maxlength="11" required>
                                                </div>
                                            </div>

                                            <div class="form-group mb-4">
                                                <label class="form-label">জন্ম তারিখ <span class="text-danger">*</span></label>
                                                <div class="input-icon-wrap">
                                                    <i class="fa-solid fa-calendar"></i>
                                                    <input type="date" class="form-control" id="dob" required>
                                                </div>
                                            </div>

                                            <button type="button" class="btn btn-verify" id="verifyBtn">
                                                <i class="fa-solid fa-magnifying-glass"></i> যাচাই করুন
                                            </button>

                                            
                                            <div class="verify-result" id="verifyResult" style="display: none;">
                                                <div class="verify-success">
                                                    <i class="fa-solid fa-circle-check"></i>
                                                    <div>
                                                        <h6>সদস্য যাচাই সফল!</h6>
                                                        <p>আপনার তথ্য পাওয়া গেছে</p>
                                                    </div>
                                                </div>
                                                <div class="member-preview">
                                                    <div class="member-avatar">
                                                        <i class="fa-solid fa-user"></i>
                                                    </div>
                                                    <div class="member-details">
                                                        <h6 id="previewName">মো. আব্দুল করিম</h6>
                                                        <span id="previewOrg">বাংলাদেশ কলেজ শিক্ষক সমিতি</span>
                                                        <span class="member-status">সক্রিয় সদস্য</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    
                                    <div class="form-step" id="step2" style="display: none;">
                                        <div class="step-content">
                                            <h6 class="step-title"><i class="fa-solid fa-clipboard-check"></i> তথ্য নিশ্চিতকরণ</h6>
                                            <p class="step-desc">আপনার তথ্য যাচাই করে নিচের তথ্যগুলো নিশ্চিত করুন</p>

                                            <div class="confirm-info-grid">
                                                <div class="confirm-item">
                                                    <label>পূর্ণ নাম</label>
                                                    <span>মো. আব্দুল করিম</span>
                                                </div>
                                                <div class="confirm-item">
                                                    <label>সদস্য আইডি</label>
                                                    <span>SKO-2024-00123</span>
                                                </div>
                                                <div class="confirm-item">
                                                    <label>সহযোগী সংগঠন</label>
                                                    <span>বাংলাদেশ কলেজ শিক্ষক সমিতি (BCTA)</span>
                                                </div>
                                                <div class="confirm-item">
                                                    <label>সদস্যপদের ধরন</label>
                                                    <span>সাধারণ সদস্য</span>
                                                </div>
                                                <div class="confirm-item">
                                                    <label>বর্তমান মেয়াদ</label>
                                                    <span class="text-warning">৩১ ডিসেম্বর, ২০২৫</span>
                                                </div>
                                                <div class="confirm-item">
                                                    <label>নবায়ন ফি</label>
                                                    <span class="text-success fw-bold">৫০০ টাকা</span>
                                                </div>
                                            </div>

                                            <div class="form-check mt-4">
                                                <input class="form-check-input" type="checkbox" id="confirmCheck" required>
                                                <label class="form-check-label" for="confirmCheck">
                                                    আমি নিশ্চিত করছি যে উপরের তথ্যগুলো সঠিক এবং আমি সদস্যপদ নবায়ন করতে সম্মত।
                                                </label>
                                            </div>

                                            <div class="step-actions mt-4">
                                                <button type="button" class="btn btn-back" id="backToStep1">
                                                    <i class="fa-solid fa-arrow-left"></i> পেছনে
                                                </button>
                                                <button type="button" class="btn btn-next" id="toStep3">
                                                    পরবর্তী <i class="fa-solid fa-arrow-right"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    
                                    <div class="form-step" id="step3" style="display: none;">
                                        <div class="step-content">
                                            <h6 class="step-title"><i class="fa-solid fa-credit-card"></i> ফি প্রদান</h6>
                                            <p class="step-desc">নবায়ন ফি প্রদানের জন্য পেমেন্ট পদ্ধতি নির্বাচন করুন</p>

                                            <div class="payment-amount-box mb-4">
                                                <div class="amount-label">প্রদেয় পরিমাণ</div>
                                                <div class="amount-value">৳ ৫০০</div>
                                            </div>

                                            <div class="payment-methods">
                                                <label class="payment-method">
                                                    <input type="radio" name="paymentMethod" value="bkash" checked>
                                                    <div class="payment-method-content">
                                                        <div class="payment-icon bkash">
                                                            <i class="fa-solid fa-mobile-screen-button"></i>
                                                        </div>
                                                        <div class="payment-info">
                                                            <h6>বিকাশ</h6>
                                                            <p>মোবাইল ব্যাংকিং</p>
                                                        </div>
                                                        <div class="payment-check"><i class="fa-solid fa-check"></i></div>
                                                    </div>
                                                </label>

                                                <label class="payment-method">
                                                    <input type="radio" name="paymentMethod" value="nagad">
                                                    <div class="payment-method-content">
                                                        <div class="payment-icon nagad">
                                                            <i class="fa-solid fa-mobile-screen-button"></i>
                                                        </div>
                                                        <div class="payment-info">
                                                            <h6>নগদ</h6>
                                                            <p>মোবাইল ব্যাংকিং</p>
                                                        </div>
                                                        <div class="payment-check"><i class="fa-solid fa-check"></i></div>
                                                    </div>
                                                </label>

                                                <label class="payment-method">
                                                    <input type="radio" name="paymentMethod" value="card">
                                                    <div class="payment-method-content">
                                                        <div class="payment-icon card">
                                                            <i class="fa-solid fa-credit-card"></i>
                                                        </div>
                                                        <div class="payment-info">
                                                            <h6>কার্ড</h6>
                                                            <p>ডেবিট/ক্রেডিট কার্ড</p>
                                                        </div>
                                                        <div class="payment-check"><i class="fa-solid fa-check"></i></div>
                                                    </div>
                                                </label>

                                                <label class="payment-method">
                                                    <input type="radio" name="paymentMethod" value="bank">
                                                    <div class="payment-method-content">
                                                        <div class="payment-icon bank">
                                                            <i class="fa-solid fa-building-columns"></i>
                                                        </div>
                                                        <div class="payment-info">
                                                            <h6>ব্যাংক ট্রান্সফার</h6>
                                                            <p>সরাসরি ব্যাংক জমা</p>
                                                        </div>
                                                        <div class="payment-check"><i class="fa-solid fa-check"></i></div>
                                                    </div>
                                                </label>
                                            </div>

                                            <div class="step-actions mt-4">
                                                <button type="button" class="btn btn-back" id="backToStep2">
                                                    <i class="fa-solid fa-arrow-left"></i> পেছনে
                                                </button>
                                                <button type="button" class="btn btn-pay" id="payBtn">
                                                    <i class="fa-solid fa-lock"></i> পেমেন্ট করুন
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    
                                    <div class="form-step" id="step4" style="display: none;">
                                        <div class="step-content text-center">
                                            <div class="success-animation">
                                                <div class="success-circle">
                                                    <i class="fa-solid fa-check"></i>
                                                </div>
                                            </div>
                                            <h4 class="success-title">সদস্যপদ সফলভাবে নবায়ন হয়েছে!</h4>
                                            <p class="success-desc">আপনার সদস্যপদ ৩১ ডিসেম্বর, ২০২৬ পর্যন্ত নবায়ন করা হয়েছে।</p>

                                            <div class="success-details">
                                                <div class="success-item">
                                                    <span>নবায়ন আইডি</span>
                                                    <strong>RNW-2026-00123</strong>
                                                </div>
                                                <div class="success-item">
                                                    <span>নবায়ন তারিখ</span>
                                                    <strong>১৭ নভেম্বর, ২০২৬</strong>
                                                </div>
                                                <div class="success-item">
                                                    <span>মেয়াদ শেষ</span>
                                                    <strong>৩১ ডিসেম্বর, ২০২৬</strong>
                                                </div>
                                                <div class="success-item">
                                                    <span>পরিশোধিত ফি</span>
                                                    <strong>৳ ৫০০</strong>
                                                </div>
                                            </div>

                                            <div class="success-actions">
                                                <a href="#" class="btn btn-download-cert">
                                                    <i class="fa-solid fa-download"></i> সদস্যপত্র ডাউনলোড
                                                </a>
                                                <a href="{{ route('frontend.member-services') }}" class="btn btn-back-services">
                                                    <i class="fa-solid fa-arrow-left"></i> সেবা তালিকায় ফিরুন
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            
                            <div class="mrs-steps-section">
                                <h5 class="steps-section-title"><i class="fa-solid fa-route text-primary"></i> নবায়ন প্রক্রিয়া</h5>
                                <div class="mrs-steps-flow">
                                    <div class="mrs-step">
                                        <div class="step-icon bg-blue"><i class="fa-solid fa-user-check"></i></div>
                                        <h6>সদস্য যাচাই</h6>
                                        <p>আইডি দিয়ে যাচাই</p>
                                    </div>
                                    <div class="step-arrow"><i class="fa-solid fa-chevron-right"></i></div>
                                    <div class="mrs-step">
                                        <div class="step-icon bg-purple"><i class="fa-solid fa-clipboard-check"></i></div>
                                        <h6>তথ্য নিশ্চিত</h6>
                                        <p>তথ্য যাচাই করুন</p>
                                    </div>
                                    <div class="step-arrow"><i class="fa-solid fa-chevron-right"></i></div>
                                    <div class="mrs-step">
                                        <div class="step-icon bg-orange"><i class="fa-solid fa-credit-card"></i></div>
                                        <h6>ফি প্রদান</h6>
                                        <p>অনলাইনে পেমেন্ট</p>
                                    </div>
                                    <div class="step-arrow"><i class="fa-solid fa-chevron-right"></i></div>
                                    <div class="mrs-step">
                                        <div class="step-icon bg-green"><i class="fa-solid fa-circle-check"></i></div>
                                        <h6>সম্পন্ন</h6>
                                        <p>সদস্যপদ সক্রিয়</p>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="mrs-notes-card">
                                <div class="notes-header">
                                    <i class="fa-solid fa-circle-info"></i> গুরুত্বপূর্ণ তথ্য
                                </div>
                                <ul class="notes-list">
                                    <li><i class="fa-solid fa-check-circle"></i> নবায়ন ফি প্রদানের পর সর্বোচ্চ ২৪ ঘন্টার মধ্যে সদস্যপদ সক্রিয় হবে।</li>
                                    <li><i class="fa-solid fa-check-circle"></i> নবায়ন সম্পন্ন হলে আপনার ইমেইলে নিশ্চিতকরণ পাঠানো হবে।</li>
                                    <li><i class="fa-solid fa-check-circle"></i> মেয়াদ শেষ হওয়ার ৩০ দিন আগে থেকে নবায়ন করা যাবে।</li>
                                    <li><i class="fa-solid fa-check-circle"></i> কোনো সমস্যা হলে সহায়তা কেন্দ্রে যোগাযোগ করুন।</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    
                    <div class="col-lg-12 col-xl-3">
                        <div class="oath-action-card mb-4">
                            <div class="action-header">
                                <h3><i class="fa-regular fa-file-pdf text-danger"></i> শপথনামা (PDF)</h3>
                            </div>
                            <div class="action-body text-center">
                                <div class="pdf-preview">
                                    <img src="https://images.unsplash.com/photo-1585829365295-ab7cd400c167?auto=format&fit=crop&q=80&w=200&h=280" alt="Oath PDF Preview" class="img-fluid rounded shadow-sm">
                                    <div class="pdf-icon-badge"><i class="fa-solid fa-file-pdf"></i></div>
                                </div>
                                <a href="#" class="btn-download-pdf mt-3">
                                    <i class="fa-solid fa-download"></i> ডাউনলোড (PDF)
                                </a>
                                <div class="d-flex gap-2 mt-2">
                                    <button class="btn btn-action-outline flex-grow-1" onclick="window.print()">
                                        <i class="fa-solid fa-print"></i> প্রিন্ট করুন
                                    </button>
                                    <button class="btn btn-action-outline flex-grow-1" id="shareBtn">
                                        <i class="fa-solid fa-share-nodes"></i> শেয়ার করুন
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                
                <div class="oath-bottom-highlights mt-4">
                    <div class="highlight-item">
                        <div class="highlight-icon-box"><i class="fa-solid fa-users"></i></div>
                        <div class="highlight-text">
                            <h4>সংগঠনের প্রতি অঙ্গীকার</h4>
                            <p>ঐক্য ও শৃঙ্খলা বজায় রাখা</p>
                        </div>
                    </div>
                    <div class="highlight-divider"></div>
                    <div class="highlight-item">
                        <div class="highlight-icon-box"><i class="fa-solid fa-graduation-cap"></i></div>
                        <div class="highlight-text">
                            <h4>শিক্ষার মানোন্নয়ন</h4>
                            <p>শিক্ষক ও প্রতিষ্ঠানের উন্নয়নে কাজ</p>
                        </div>
                    </div>
                    <div class="highlight-divider"></div>
                    <div class="highlight-item">
                        <div class="highlight-icon-box"><i class="fa-solid fa-handshake"></i></div>
                        <div class="highlight-text">
                            <h4>সহযোগিতা ও সৌহার্দ্য</h4>
                            <p>সহকর্মীদের প্রতি প্রজ্ঞা ও সহমর্মিতা</p>
                        </div>
                    </div>
                    <div class="highlight-divider"></div>
                    <div class="highlight-item">
                        <div class="highlight-icon-box"><i class="fa-solid fa-shield-halved"></i></div>
                        <div class="highlight-text">
                            <h4>নৈতিকতা ও দায়িত্ব</h4>
                            <p>পেশাগত সততা ও সংগঠনের মর্যাদা রক্ষা</p>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </main>
@endsection

@push('scripts')
<script src="{{ asset('assets/frontend/sko/js/membership-renewal-service-details.js') }}" defer></script>
@endpush

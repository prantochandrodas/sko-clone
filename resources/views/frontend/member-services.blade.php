@extends('layouts.sko')

@section('title', "সদস্য সেবাসমূহ - SKO")

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/member-services.css') }}">
@endpush

@section('content')
<main class="ms-page">

        
        <section class="about-hero">
            <img class="about-hero-bg" src="{{ asset('assets/frontend/sko/assets/images/hero-banner.jpg') }}" alt="" width="1920" height="500" fetchpriority="high" decoding="async" onerror="this.style.display='none'">
            <div class="container px-lg-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb about-breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> হোম</a></li>
                        <li class="breadcrumb-item"><a href="#">সদস্য</a></li>
                        <li class="breadcrumb-item active" aria-current="page">সদস্য সেবাসমূহ</li>
                    </ol>
                </nav>
                <h1 class="hero-title">সদস্য সেবাসমূহ <span>(Member Services)</span></h1>
                <p class="hero-subtitle">SKO-এর নিবন্ধিত সদস্যদের জন্য অনলাইন সেবাসমূহ</p>
            </div>
        </section>

        
        <section class="ms-main">
            <div class="container">
                <div class="row g-4">
                    
                    <div class="col-xl-9 col-lg-8">
                        <div class="ms-section-title">
                            <i class="fa-solid fa-border-all"></i> সদস্য সেবাসমূহ
                        </div>

                        <div class="row g-3">
                            
                            <div class="col-xl-4 col-md-6">
                                <a href="{{ route('frontend.registration') }}" class="ms-card card-blue">
                                    <div class="ms-card-icon"><i class="fa-solid fa-id-card"></i></div>
                                    <div class="ms-card-content">
                                        <h4>সদস্য নিবন্ধন</h4>
                                        <p>নতুন সদস্য হিসেবে নিবন্ধন করুন</p>
                                    </div>
                                    <div class="ms-card-arrow"><i class="fa-solid fa-circle-chevron-right"></i></div>
                                </a>
                            </div>

                            
                            <div class="col-xl-4 col-md-6">
                                <a href="#" class="ms-card card-green">
                                    <div class="ms-card-icon"><i class="fa-solid fa-arrows-rotate"></i></div>
                                    <div class="ms-card-content">
                                        <h4>সদস্যপদ নবায়ন</h4>
                                        <p>আপনার সদস্যপদ নবায়ন করুন</p>
                                    </div>
                                    <div class="ms-card-arrow"><i class="fa-solid fa-circle-chevron-right"></i></div>
                                </a>
                            </div>

                            
                            <div class="col-xl-4 col-md-6">
                                <a href="#" class="ms-card card-purple">
                                    <div class="ms-card-icon"><i class="fa-solid fa-address-card"></i></div>
                                    <div class="ms-card-content">
                                        <h4>সদস্য পরিচয়পত্র</h4>
                                        <p>ডিজিটাল সদস্য আইডি ডাউনলোড করুন</p>
                                    </div>
                                    <div class="ms-card-arrow"><i class="fa-solid fa-circle-chevron-right"></i></div>
                                </a>
                            </div>

                            
                            <div class="col-xl-4 col-md-6">
                                <a href="{{ route('frontend.verify-qr') }}" class="ms-card card-orange">
                                    <div class="ms-card-icon"><i class="fa-solid fa-qrcode"></i></div>
                                    <div class="ms-card-content">
                                        <h4>QR যাচাই</h4>
                                        <p>সদস্য পরিচয়পত্র QR দিয়ে যাচাই করুন</p>
                                    </div>
                                    <div class="ms-card-arrow"><i class="fa-solid fa-circle-chevron-right"></i></div>
                                </a>
                            </div>

                            
                            <div class="col-xl-4 col-md-6">
                                <a href="#" class="ms-card card-pink">
                                    <div class="ms-card-icon"><i class="fa-solid fa-certificate"></i></div>
                                    <div class="ms-card-content">
                                        <h4>সনদপত্র</h4>
                                        <p>সদস্যতা, প্রশিক্ষণ ও অংশগ্রহণের সনদ সংগ্রহ করুন</p>
                                    </div>
                                    <div class="ms-card-arrow"><i class="fa-solid fa-circle-chevron-right"></i></div>
                                </a>
                            </div>

                            
                            <div class="col-xl-4 col-md-6">
                                <a href="{{ route('frontend.events') }}" class="ms-card card-sky">
                                    <div class="ms-card-icon"><i class="fa-solid fa-calendar-check"></i></div>
                                    <div class="ms-card-content">
                                        <h4>অনুষ্ঠানে নিবন্ধন</h4>
                                        <p>সম্মেলন, সভা, কর্মশালা ও অনুষ্ঠানে অংশগ্রহণের নিবন্ধন</p>
                                    </div>
                                    <div class="ms-card-arrow"><i class="fa-solid fa-circle-chevron-right"></i></div>
                                </a>
                            </div>

                            
                            <div class="col-xl-4 col-md-6">
                                <a href="#" class="ms-card card-teal">
                                    <div class="ms-card-icon"><i class="fa-solid fa-hand-holding-heart"></i></div>
                                    <div class="ms-card-content">
                                        <h4>সদস্য কল্যাণ</h4>
                                        <p>কল্যাণ তহবিল, আর্থিক সহায়তা ও বিশেষ সুবিধা</p>
                                    </div>
                                    <div class="ms-card-arrow"><i class="fa-solid fa-circle-chevron-right"></i></div>
                                </a>
                            </div>

                            
                            <div class="col-xl-4 col-md-6">
                                <a href="#" class="ms-card card-blue">
                                    <div class="ms-card-icon"><i class="fa-solid fa-book-open"></i></div>
                                    <div class="ms-card-content">
                                        <h4>প্রশিক্ষণ ও উন্নয়ন</h4>
                                        <p>দক্ষতা উন্নয়নমূলক প্রশিক্ষণ, কর্মশালা ও কোর্স</p>
                                    </div>
                                    <div class="ms-card-arrow"><i class="fa-solid fa-circle-chevron-right"></i></div>
                                </a>
                            </div>

                            
                            <div class="col-xl-4 col-md-6">
                                <a href="#" class="ms-card card-indigo">
                                    <div class="ms-card-icon"><i class="fa-solid fa-file-arrow-down"></i></div>
                                    <div class="ms-card-content">
                                        <h4>ফর্ম ও ডাউনলোড</h4>
                                        <p>আবেদন ফর্ম, নির্দেশিকা ও গুরুত্বপূর্ণ ডকুমেন্ট</p>
                                    </div>
                                    <div class="ms-card-arrow"><i class="fa-solid fa-circle-chevron-right"></i></div>
                                </a>
                            </div>

                            
                            <div class="col-xl-4 col-md-6">
                                <a href="#" class="ms-card card-red">
                                    <div class="ms-card-icon"><i class="fa-solid fa-comments"></i></div>
                                    <div class="ms-card-content">
                                        <h4>অভিযোগ ও পরামর্শ</h4>
                                        <p>আপনার মতামত, অভিযোগ বা পরামর্শ জানান</p>
                                    </div>
                                    <div class="ms-card-arrow"><i class="fa-solid fa-circle-chevron-right"></i></div>
                                </a>
                            </div>

                            
                            <div class="col-xl-4 col-md-6">
                                <a href="#" class="ms-card card-purple">
                                    <div class="ms-card-icon"><i class="fa-solid fa-scale-balanced"></i></div>
                                    <div class="ms-card-content">
                                        <h4>আইনি সহায়তা</h4>
                                        <p>প্রয়োজনীয় ক্ষেত্রে আইনি পরামর্শ ও সহায়তা</p>
                                    </div>
                                    <div class="ms-card-arrow"><i class="fa-solid fa-circle-chevron-right"></i></div>
                                </a>
                            </div>

                            
                            <div class="col-xl-4 col-md-6">
                                <a href="#" class="ms-card card-blue">
                                    <div class="ms-card-icon"><i class="fa-solid fa-users-gear"></i></div>
                                    <div class="ms-card-content">
                                        <h4>সদস্য তথ্য হালনাগাদ</h4>
                                        <p>ব্যক্তিগত ও পেশাগত তথ্য আপডেট করুন</p>
                                    </div>
                                    <div class="ms-card-arrow"><i class="fa-solid fa-circle-chevron-right"></i></div>
                                </a>
                            </div>
                        </div>
                    </div>

                    
                    <div class="col-xl-3 col-lg-4">
                        
                        <div class="ms-sidebar-widget widget-quick-links">
                            <div class="widget-header">
                                <i class="fa-solid fa-bolt"></i> দ্রুত সেবা লিংক
                            </div>
                            <ul class="quick-links-list">
                                <li><a href="{{ route('frontend.verify-member') }}"><i class="fa-solid fa-magnifying-glass"></i> সদস্য যাচাই <i class="fa-solid fa-chevron-right ms-auto"></i></a></li>
                                <li><a href="#"><i class="fa-solid fa-rotate"></i> সদস্যপদ নবায়ন <i class="fa-solid fa-chevron-right ms-auto"></i></a></li>
                                <li><a href="#"><i class="fa-solid fa-download"></i> পরিচয়পত্র ডাউনলোড <i class="fa-solid fa-chevron-right ms-auto"></i></a></li>
                                <li><a href="#"><i class="fa-solid fa-certificate"></i> সনদপত্র যাচাই <i class="fa-solid fa-chevron-right ms-auto"></i></a></li>
                                <li><a href="{{ route('frontend.events') }}"><i class="fa-solid fa-calendar-days"></i> অনুষ্ঠানের তালিকা <i class="fa-solid fa-chevron-right ms-auto"></i></a></li>
                                <li><a href="#"><i class="fa-solid fa-file-lines"></i> ফর্ম ও নির্দেশিকা <i class="fa-solid fa-chevron-right ms-auto"></i></a></li>
                            </ul>
                        </div>

                        
                        <div class="ms-sidebar-widget widget-helpdesk">
                            <div class="widget-header">
                                <i class="fa-solid fa-headset"></i> সদস্য সহায়তা (Helpdesk)
                            </div>
                            <div class="helpdesk-body">
                                <p>সেবা সংক্রান্ত যেকোনো প্রয়োজনে আমাদের সাথে যোগাযোগ করুন।</p>
                                <div class="helpdesk-contact">
                                    <a href="tel:+8801700000000"><i class="fa-solid fa-phone"></i> +880 1700-000000</a>
                                    <a href="mailto:support@sko.org.bd"><i class="fa-solid fa-envelope"></i> support@sko.org.bd</a>
                                </div>
                                <a href="{{ route('frontend.contact') }}" class="btn-helpdesk">
                                    <i class="fa-solid fa-paper-plane"></i> অনলাইন সহায়তা নিন
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="ms-benefits-bar">
                    <div class="benefit-title">
                        <i class="fa-solid fa-award"></i>
                        <span>সদস্য হিসেবে<br>আপনি পাচ্ছেন</span>
                    </div>
                    <div class="benefit-items">
                        <div class="benefit-item">
                            <i class="fa-solid fa-users"></i>
                            <span>সাংগঠনিক পরিচয়<br>ও স্বীকৃতি</span>
                        </div>
                        <div class="benefit-item">
                            <i class="fa-solid fa-shield-halved"></i>
                            <span>অধিকার সুরক্ষা<br>ও কল্যাণ</span>
                        </div>
                        <div class="benefit-item">
                            <i class="fa-solid fa-graduation-cap"></i>
                            <span>প্রশিক্ষণ ও<br>পেশাগত উন্নয়ন</span>
                        </div>
                        <div class="benefit-item">
                            <i class="fa-solid fa-hand-holding-heart"></i>
                            <span>সহযোগিতা<br>ও সহায়তা</span>
                        </div>
                        <div class="benefit-item">
                            <i class="fa-solid fa-book"></i>
                            <span>তথ্য, নির্দেশনা<br>ও প্রকাশনা</span>
                        </div>
                        <div class="benefit-item">
                            <i class="fa-solid fa-gem"></i>
                            <span>বিশেষ সুবিধা<br>ও কর্মসূচিতে অংশগ্রহণ</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('scripts')
<script src="{{ asset('assets/frontend/sko/js/member-services.js') }}" defer></script>
@endpush

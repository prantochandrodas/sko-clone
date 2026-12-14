@extends('layouts.sko')

@section('title', "সংবাদের বিস্তারিত - SKO")

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/news-details.css') }}">
@endpush

@section('content')
<main class="nd-page">

        
        <section class="about-hero">
            <img class="about-hero-bg" src="{{ asset('assets/frontend/sko/assets/images/hero-banner.jpg') }}" alt="" width="1920" height="500" fetchpriority="high" decoding="async" onerror="this.style.display='none'">
            <div class="container px-lg-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb about-breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> হোম</a></li>
                        <li class="breadcrumb-item"><a href="#">সংবাদ ও নোটিশ</a></li>
                        <li class="breadcrumb-item active" aria-current="page">সংবাদের বিস্তারিত</li>
                    </ol>
                </nav>
                <h1 class="hero-title">সংবাদের বিস্তারিত <span>(News Details)</span></h1>
                <p class="hero-subtitle">SKO-এর সর্বশেষ সংবাদ, কার্যক্রম ও গুরুত্বপূর্ণ আপডেটের পূর্ণ বিবরণ</p>
            </div>
        </section>

        
        <section class="nd-main">
            <div class="container">
                <div class="row g-4">

                    
                    <div class="col-xl-9 col-lg-8">
                        <div class="nd-article-card">

                            
                            <div class="article-header">
                                <div class="d-flex gap-2 mb-3">
                                    <span class="badge-cat badge-blue">কেন্দ্রীয় সংবাদ</span>
                                    <span class="badge-cat badge-red"><i class="fa-solid fa-star"></i> গুরুত্বপূর্ণ</span>
                                </div>
                                <h1 class="article-title">SKO-এর কেন্দ্রীয় প্রতিনিধি সম্মেলন ২০২৬ সফলভাবে অনুষ্ঠিত</h1>

                                <div class="article-meta-bar">
                                    <div class="meta-left">
                                        <span><i class="fa-regular fa-calendar"></i> ১৫ অক্টোবর, ২০২৬</span>
                                        <span><i class="fa-regular fa-clock"></i> বৃহস্পতিবার, ১১:৩০ পূর্বাহ্ণ</span>
                                        <span><i class="fa-solid fa-location-dot"></i> ঢাকা</span>
                                        <span><i class="fa-regular fa-eye"></i> ২,৮৪৫ বার পড়া</span>
                                    </div>
                                    <div class="meta-right">
                                        <div class="font-resizer">
                                            <button class="resize-btn" id="fontDecrease">A-</button>
                                            <button class="resize-btn active" id="fontReset">A</button>
                                            <button class="resize-btn" id="fontIncrease">A+</button>
                                        </div>
                                        <button class="action-icon" title="প্রিন্ট করুন"><i class="fa-solid fa-print"></i></button>
                                        <button class="action-icon" title="শেয়ার করুন"><i class="fa-solid fa-share-nodes"></i></button>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="article-image">
                                <img src="https://via.placeholder.com/1200x600" alt="Featured News Image">
                            </div>

                            
                            <div class="article-content" id="articleContent">
                                <p>শিক্ষক কর্মচারী ঐক্য জোট (SKO)-এর কেন্দ্রীয় প্রতিনিধি সম্মেলন ১৫ অক্টোবর ২০২৬, বৃহস্পতিবার ঢাকায় সফলভাবে অনুষ্ঠিত হয়েছে। সম্মেলনে দেশের বিভিন্ন জেলা, উপজেলা ও শিক্ষা প্রতিষ্ঠানের প্রতিনিধিরা অংশগ্রহণ করেন।</p>

                                <p>সম্মেলনে SKO-এর কার্যক্রমের অগ্রগতি, সাংগঠনিক ভবিষ্যৎ কর্মপরিকল্পনা, সদস্য কল্যাণ, শিক্ষার মান উন্নয়ন এবং শিক্ষক-কর্মচারীদের পেশাগত অধিকার সুরক্ষা নিয়ে বিস্তারিত আলোচনা হয়।</p>

                                <p>সভায় সভাপতিত্ব করেন SKO-এর সভাপতি এবং প্রধান অতিথি হিসেবে উপস্থিত ছিলেন শিক্ষা ক্ষেত্রে প্রখ্যাত ব্যক্তিবর্গ। বক্তারা সংগঠনের ঐক্য, পেশাগত মর্যাদা ও শিক্ষাব্যবস্থার উন্নয়নে সুনির্দিষ্ট উদ্যোগের ওপর গুরুত্বারোপ করেন।</p>
                            </div>

                            
                            <div class="article-gallery-section">
                                <h4 class="section-title"><i class="fa-regular fa-images"></i> অনুষ্ঠানের আরও কিছু ছবি</h4>
                                <div class="gallery-wrapper">
                                    <button class="gallery-nav prev"><i class="fa-solid fa-chevron-left"></i></button>
                                    <div class="gallery-track">
                                        <div class="gallery-item"><img src="https://via.placeholder.com/200x120" alt="Gallery Image"></div>
                                        <div class="gallery-item"><img src="https://via.placeholder.com/200x120" alt="Gallery Image"></div>
                                        <div class="gallery-item"><img src="https://via.placeholder.com/200x120" alt="Gallery Image"></div>
                                        <div class="gallery-item"><img src="https://via.placeholder.com/200x120" alt="Gallery Image"></div>
                                        <div class="gallery-item"><img src="https://via.placeholder.com/200x120" alt="Gallery Image"></div>
                                    </div>
                                    <button class="gallery-nav next"><i class="fa-solid fa-chevron-right"></i></button>
                                </div>
                            </div>

                            
                            <div class="article-attachments-section">
                                <div class="attachment-grid">
                                    
                                    <div class="attachment-card">
                                        <div class="att-icon"><i class="fa-solid fa-paperclip"></i></div>
                                        <div class="att-info">
                                            <h6>সংযুক্তি (ডাউনলোড করুন)</h6>
                                        </div>
                                        <a href="#" class="att-download"><i class="fa-solid fa-download"></i></a>
                                    </div>
                                    
                                    <div class="attachment-card">
                                        <div class="att-icon text-danger"><i class="fa-solid fa-file-pdf"></i></div>
                                        <div class="att-info">
                                            <h6>সম্মেলনের যোগাযোগ পত্র</h6>
                                            <span>PDF | ১.২ MB</span>
                                        </div>
                                        <a href="#" class="att-download"><i class="fa-solid fa-download"></i></a>
                                    </div>
                                    
                                    <div class="attachment-card">
                                        <div class="att-icon text-danger"><i class="fa-solid fa-file-pdf"></i></div>
                                        <div class="att-info">
                                            <h6>গৃহীত সিদ্ধান্ত (রেজুলেশন)</h6>
                                            <span>PDF | ৮৮৫ KB</span>
                                        </div>
                                        <a href="#" class="att-download"><i class="fa-solid fa-download"></i></a>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="article-footer-bar">
                                <div class="feedback-area">
                                    <span class="feedback-text"><i class="fa-regular fa-thumbs-up"></i> এই সংবাদটি কেমন লাগলো?</span>
                                    <button class="reaction-btn like"><i class="fa-regular fa-thumbs-up"></i> ১,২৮৩</button>
                                    <button class="reaction-btn love"><i class="fa-regular fa-heart"></i> ১২৮</button>
                                    <button class="reaction-btn share"><i class="fa-solid fa-share-nodes"></i></button>
                                </div>
                                <div class="share-area">
                                    <span class="share-text">শেয়ার করুন</span>
                                    <a href="#" class="social-icon fb"><i class="fa-brands fa-facebook-f"></i></a>
                                    <a href="#" class="social-icon tw"><i class="fa-brands fa-x-twitter"></i></a>
                                    <a href="#" class="social-icon li"><i class="fa-brands fa-linkedin-in"></i></a>
                                    <a href="#" class="social-icon wa"><i class="fa-brands fa-whatsapp"></i></a>
                                    <button class="social-icon copy"><i class="fa-solid fa-link"></i></button>
                                </div>
                            </div>

                        </div>
                    </div>

                    
                    <div class="col-xl-3 col-lg-4">

                        
                        <div class="nd-widget widget-summary mb-4">
                            <div class="widget-header">
                                <i class="fa-regular fa-newspaper"></i> সংবাদ সংক্ষেপ
                            </div>
                            <ul class="summary-list">
                                <li><span><i class="fa-solid fa-users"></i> সংগঠন</span> <span>: শিক্ষক কর্মচারী ঐক্য জোট (SKO)</span></li>
                                <li><span><i class="fa-solid fa-location-dot"></i> স্থান</span> <span>: ঢাকা</span></li>
                                <li><span><i class="fa-regular fa-calendar"></i> তারিখ</span> <span>: ১৫ অক্টোবর, ২০২৬</span></li>
                                <li><span><i class="fa-solid fa-users-rays"></i> অংশগ্রহণকারী</span> <span>: কেন্দ্রীয় ও মাঠ পর্যায়ের প্রতিনিধি</span></li>
                                <li><span><i class="fa-solid fa-tag"></i> বিষয়</span> <span>: কার্যক্রম, পরিকল্পনা ও সদস্য কল্যাণ</span></li>
                            </ul>
                        </div>

                        
                        <div class="nd-widget widget-related mb-4">
                            <div class="widget-header">
                                <i class="fa-regular fa-newspaper"></i> সম্পর্কিত সংবাদ
                            </div>
                            <div class="related-list">
                                <a href="#" class="related-item">
                                    <div class="item-img"><img src="https://via.placeholder.com/80x60" alt="News"></div>
                                    <div class="item-content">
                                        <h4>সদস্যপদ নবায়ন কার্যক্রম শুরু হয়েছে</h4>
                                        <span><i class="fa-regular fa-calendar"></i> ১৪ অক্টোবর, ২০২৬</span>
                                    </div>
                                </a>
                                <a href="#" class="related-item">
                                    <div class="item-img"><img src="https://via.placeholder.com/80x60" alt="News"></div>
                                    <div class="item-content">
                                        <h4>বিভাগীয় পর্যায়ে শিক্ষক সমাবেশ অনুষ্ঠিত</h4>
                                        <span><i class="fa-regular fa-calendar"></i> ১২ অক্টোবর, ২০২৬</span>
                                    </div>
                                </a>
                                <a href="#" class="related-item">
                                    <div class="item-img"><img src="https://via.placeholder.com/80x60" alt="News"></div>
                                    <div class="item-content">
                                        <h4>শিক্ষক প্রশিক্ষণ কর্মসূচির নতুন সিডিউল প্রকাশ</h4>
                                        <span><i class="fa-regular fa-calendar"></i> ১০ অক্টোবর, ২০২৬</span>
                                    </div>
                                </a>
                            </div>
                        </div>

                        
                        <div class="nd-widget widget-newsletter">
                            <div class="widget-header bg-dark-blue text-white">
                                <i class="fa-regular fa-bell"></i> নিয়মিত আপডেট পেতে আমাদের সাথে থাকুন
                            </div>
                            <div class="widget-body text-center">
                                <button class="btn btn-primary w-100 btn-subscribe">
                                    <i class="fa-solid fa-envelope me-2"></i> নিউজলেটার সাবস্ক্রাইব করুন
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('scripts')
<script src="{{ asset('assets/frontend/sko/js/news-details.js') }}" defer></script>
@endpush

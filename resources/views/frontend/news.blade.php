@extends('layouts.sko')

@section('title', "সব সংবাদ - SKO")

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/news.css') }}">
@endpush

@section('content')
<main class="nw-page">

        
        <section class="about-hero">
            <img class="about-hero-bg" src="{{ asset('assets/frontend/sko/assets/images/hero-banner.jpg') }}" alt="" width="1920" height="500" fetchpriority="high" decoding="async" onerror="this.style.display='none'">
            <div class="container px-lg-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb about-breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> হোম</a></li>
                        <li class="breadcrumb-item"><a href="#">সংবাদ ও নোটিশ</a></li>
                        <li class="breadcrumb-item active" aria-current="page">সব সংবাদ</li>
                    </ol>
                </nav>
                <h1 class="hero-title">সব সংবাদ <span>(News)</span></h1>
                <p class="hero-subtitle">SKO ও সহযোগী সংগঠনসমূহের সর্বশেষ সংবাদ, কার্যক্রম ও গুরুত্বপূর্ণ আপডেট</p>
            </div>
        </section>

        
        <section class="nw-main">
            <div class="container">

                
                <div class="nw-top-tabs mb-4">
                    <button class="nw-tab active"><i class="fa-regular fa-newspaper"></i> সব সংবাদ (৩৪৮)</button>
                    <button class="nw-tab"><i class="fa-solid fa-landmark"></i> কেন্দ্রীয় সংবাদ (৮৭)</button>
                    <button class="nw-tab"><i class="fa-solid fa-users"></i> সহযোগী সংগঠনের সংবাদ (১২৬)</button>
                    <button class="nw-tab"><i class="fa-solid fa-map-location-dot"></i> আঞ্চলিক সংবাদ (৮৯)</button>
                    <button class="nw-tab"><i class="fa-solid fa-star"></i> বিবিধ (৪৬)</button>
                </div>

                <div class="row g-4">

                    
                    <div class="col-xl-9 col-lg-8">

                        
                        <div class="row g-4 mb-4">
                            
                            <div class="col-md-7">
                                <div class="featured-news-card">
                                    <div class="card-image">
                                        <img src="https://via.placeholder.com/600x350" alt="Featured News">
                                        <span class="badge-featured"><i class="fa-solid fa-star"></i> শীর্ষ সংবাদ</span>
                                    </div>
                                    <div class="card-body">
                                        <h2 class="card-title">SKO-এর কেন্দ্রীয় প্রতিনিধি সম্মেলন ২০২৬ অনুষ্ঠিত</h2>
                                        <p class="card-excerpt">শিক্ষক কর্মচারী ঐক্য জোট (SKO)-এর কেন্দ্রীয় প্রতিনিধি সম্মেলন ১৫ অক্টোবর ২০২৬, ঢাকায় সফলভাবে অনুষ্ঠিত হয়েছে। সম্মেলনে সংগঠনের ভবিষ্যৎ কর্মপরিকল্পনা, সদস্য কল্যাণ...</p>
                                        <div class="card-meta">
                                            <span><i class="fa-regular fa-calendar"></i> ১৫ অক্টোবর, ২০২৬</span>
                                            <span><i class="fa-regular fa-eye"></i> ২,৮৪৫ বার পড়া</span>
                                        </div>
                                        <a href="#" class="btn-read-more">বিস্তারিত পড়ুন <i class="fa-solid fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="col-md-5">
                                <div class="recent-list-wrapper">
                                    
                                    <a href="#" class="recent-news-item">
                                        <div class="item-img"><img src="https://via.placeholder.com/100x80" alt="News"></div>
                                        <div class="item-content">
                                            <h4>সদস্যপদ নবায়ন কার্যক্রম শুরু হয়েছে</h4>
                                            <div class="item-meta">
                                                <span><i class="fa-regular fa-calendar"></i> ১৪ অক্টোবর, ২০২৬</span>
                                                <span><i class="fa-regular fa-eye"></i> ১,৩৪২</span>
                                            </div>
                                        </div>
                                    </a>
                                    
                                    <a href="#" class="recent-news-item">
                                        <div class="item-img"><img src="https://via.placeholder.com/100x80" alt="News"></div>
                                        <div class="item-content">
                                            <h4>বিভাগীয় পর্যায়ে শিক্ষক সমাবেশ অনুষ্ঠিত</h4>
                                            <div class="item-meta">
                                                <span><i class="fa-regular fa-calendar"></i> ১২ অক্টোবর, ২০২৬</span>
                                                <span><i class="fa-regular fa-eye"></i> ৯৮৭</span>
                                            </div>
                                        </div>
                                    </a>
                                    
                                    <a href="#" class="recent-news-item">
                                        <div class="item-img"><img src="https://via.placeholder.com/100x80" alt="News"></div>
                                        <div class="item-content">
                                            <h4>শিক্ষক প্রশিক্ষণ কর্মসূচির নতুন সিডিউল প্রকাশ</h4>
                                            <div class="item-meta">
                                                <span><i class="fa-regular fa-calendar"></i> ১০ অক্টোবর, ২০২৬</span>
                                                <span><i class="fa-regular fa-eye"></i> ৭৬৫</span>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>

                        
                        <div class="section-heading mb-3 d-flex justify-content-between align-items-center">
                            <h3><i class="fa-regular fa-newspaper text-primary"></i> সাম্প্রতিক সংবাদ</h3>
                            <a href="#" class="view-all-link">সব সংবাদ দেখুন <i class="fa-solid fa-arrow-right"></i></a>
                        </div>

                        
                        <div class="row g-3">
                            
                            <div class="col-sm-6 col-md-3">
                                <div class="news-grid-card">
                                    <div class="card-img"><img src="https://via.placeholder.com/300x180" alt="News"></div>
                                    <div class="card-body">
                                        <h4>শিক্ষা নীতির উন্নয়নে SKO-এর সুপারিশ</h4>
                                        <div class="card-meta">
                                            <span><i class="fa-regular fa-calendar"></i> ১০ অক্টোবর, ২০২৬</span>
                                            <span><i class="fa-regular fa-eye"></i> ১,০১২</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="col-sm-6 col-md-3">
                                <div class="news-grid-card">
                                    <div class="card-img"><img src="https://via.placeholder.com/300x180" alt="News"></div>
                                    <div class="card-body">
                                        <h4>বিদ্যালয় ব্যবস্থাপনা বিষয়ে কর্মশালা অনুষ্ঠিত</h4>
                                        <div class="card-meta">
                                            <span><i class="fa-regular fa-calendar"></i> ০৯ অক্টোবর, ২০২৬</span>
                                            <span><i class="fa-regular fa-eye"></i> ৯৮৫</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="col-sm-6 col-md-3">
                                <div class="news-grid-card">
                                    <div class="card-img"><img src="https://via.placeholder.com/300x180" alt="News"></div>
                                    <div class="card-body">
                                        <h4>সরকারি পর্যায়ে SKO-এর প্রতিনিধি দলের সাক্ষাৎ</h4>
                                        <div class="card-meta">
                                            <span><i class="fa-regular fa-calendar"></i> ০৭ অক্টোবর, ২০২৬</span>
                                            <span><i class="fa-regular fa-eye"></i> ১,১৪০</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="col-sm-6 col-md-3">
                                <div class="news-grid-card">
                                    <div class="card-img"><img src="https://via.placeholder.com/300x180" alt="News"></div>
                                    <div class="card-body">
                                        <h4>কেন্দ্রীয় কমিটির সভার তারিখ পরিবর্তন</h4>
                                        <div class="card-meta">
                                            <span><i class="fa-regular fa-calendar"></i> ০৫ অক্টোবর, ২০২৬</span>
                                            <span><i class="fa-regular fa-eye"></i> ৭২৩</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                        <div class="nw-pagination mt-4">
                            <nav aria-label="Page navigation">
                                <ul class="pagination justify-content-center">
                                    <li class="page-item disabled"><a class="page-link" href="#"><i class="fa-solid fa-angles-left"></i></a></li>
                                    <li class="page-item disabled"><a class="page-link" href="#"><i class="fa-solid fa-angle-left"></i></a></li>
                                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                    <li class="page-item"><a class="page-link" href="#">4</a></li>
                                    <li class="page-item"><a class="page-link" href="#">5</a></li>
                                    <li class="page-item disabled"><a class="page-link" href="#">...</a></li>
                                    <li class="page-item"><a class="page-link" href="#">18</a></li>
                                    <li class="page-item"><a class="page-link" href="#"><i class="fa-solid fa-angle-right"></i></a></li>
                                    <li class="page-item"><a class="page-link" href="#"><i class="fa-solid fa-angles-right"></i></a></li>
                                </ul>
                            </nav>
                        </div>

                    </div>

                    
                    <div class="col-xl-3 col-lg-4">

                        
                        <div class="nw-widget widget-search mb-4">
                            <div class="widget-header">
                                <i class="fa-solid fa-magnifying-glass"></i> সংবাদ খুঁজুন
                            </div>
                            <div class="widget-body">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
                                    <input type="text" class="form-control" placeholder="সংবাদের শিরোনাম লিখুন...">
                                    <button class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i></button>
                                </div>
                            </div>
                        </div>

                        
                        <div class="nw-widget widget-categories mb-4">
                            <div class="widget-header">
                                <i class="fa-solid fa-list-ul"></i> সংবাদ ক্যাটাগরি
                            </div>
                            <ul class="category-list">
                                <li><a href="#"><span><i class="fa-solid fa-landmark"></i> কেন্দ্রীয় সংবাদ</span> <span class="badge">৮৭</span></a></li>
                                <li><a href="#"><span><i class="fa-solid fa-users"></i> সহযোগী সংগঠনের সংবাদ</span> <span class="badge">১২৬</span></a></li>
                                <li><a href="#"><span><i class="fa-solid fa-map-location-dot"></i> আঞ্চলিক সংবাদ</span> <span class="badge">৮৯</span></a></li>
                                <li><a href="#"><span><i class="fa-solid fa-book-open"></i> নীতিমালা ও নির্দেশনা</span> <span class="badge">১৮</span></a></li>
                                <li><a href="#"><span><i class="fa-regular fa-calendar-check"></i> অনুষ্ঠান ও কার্যক্রম</span> <span class="badge">২৪</span></a></li>
                                <li><a href="#"><span><i class="fa-solid fa-comments"></i> গণমাধ্যমে SKO</span> <span class="badge">১২</span></a></li>
                                <li><a href="#"><span><i class="fa-solid fa-ellipsis"></i> অন্যান্য</span> <span class="badge">২২</span></a></li>
                            </ul>
                        </div>

                        
                        <div class="nw-widget widget-popular mb-4">
                            <div class="widget-header">
                                <i class="fa-solid fa-fire"></i> সর্বাধিক পঠিত সংবাদ
                            </div>
                            <div class="popular-list">
                                <a href="#" class="popular-item">
                                    <div class="item-img"><img src="https://via.placeholder.com/80x60" alt="News"></div>
                                    <div class="item-content">
                                        <h4>শিক্ষকদের বেতন-ভাতা বিষয়ে SKO-এর নতুন প্রস্তাবনা</h4>
                                        <span><i class="fa-regular fa-eye"></i> ৫,৮২৩</span>
                                    </div>
                                </a>
                                <a href="#" class="popular-item">
                                    <div class="item-img"><img src="https://via.placeholder.com/80x60" alt="News"></div>
                                    <div class="item-content">
                                        <h4>সারা দেশে বিভাগীয় সমাবেশের তারিখ ঘোষণা</h4>
                                        <span><i class="fa-regular fa-eye"></i> ৪,৭৯২</span>
                                    </div>
                                </a>
                                <a href="#" class="popular-item">
                                    <div class="item-img"><img src="https://via.placeholder.com/80x60" alt="News"></div>
                                    <div class="item-content">
                                        <h4>সদস্য নিবন্ধন ও নবায়ন বিষয়ে গুরুত্বপূর্ণ বিজ্ঞপ্তি</h4>
                                        <span><i class="fa-regular fa-eye"></i> ৩,৯০১</span>
                                    </div>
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
<script src="{{ asset('assets/frontend/sko/js/news.js') }}" defer></script>
@endpush

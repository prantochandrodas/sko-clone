@extends('layouts.sko')

@section('title', "QR পরিচয়পত্র যাচাই - SKO")

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/verify-qr.css') }}">
@endpush

@section('content')
<div class="container pt-3"><div class="alert alert-info" role="status">ডিজাইন প্রিভিউ: নমুনা তথ্য দেখানো হচ্ছে। এই পাতার ফর্ম কোনো তথ্য সার্ভারে সংরক্ষণ করে না।</div></div>
<main class="vq-page">

        
        <section class="about-hero">
            <img class="about-hero-bg" src="{{ asset('assets/frontend/sko/assets/images/hero-banner.jpg') }}" alt="" width="1920" height="500" fetchpriority="high" decoding="async" onerror="this.style.display='none'">
            <div class="container px-lg-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb about-breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> হোম</a></li>
                        <li class="breadcrumb-item"><a href="#">সদস্য</a></li>
                        <li class="breadcrumb-item active" aria-current="page">QR পরিচয়পত্র যাচাই</li>
                    </ol>
                </nav>
                <h1 class="hero-title">QR পরিচয়পত্র যাচাই <span>(QR Card Verification)</span></h1>
                <p class="hero-subtitle">সদস্যের ডিজিটাল পরিচয়পত্রের QR কোড স্ক্যান করে তথ্য যাচাই করুন</p>
            </div>
        </section>
        <section class="vq-main">
            <div class="container">
                <div class="row g-4 align-items-start">

                    
                    <div class="col-xl-4 col-lg-5 search-col">
                        <div class="vq-card search-card">
                            <div class="card-header-title">
                                <i class="fa-solid fa-qrcode text-primary"></i> QR পরিচয়পত্র যাচাই
                            </div>

                            
                            <div class="vq-tabs" role="tablist" aria-label="যাচাইয়ের পদ্ধতি">
                                <button type="button" class="vq-tab active" role="tab" aria-selected="true" aria-controls="paneCam" data-target="paneCam">
                                    <i class="fa-solid fa-camera"></i><span>ক্যামেরা স্ক্যান</span>
                                </button>
                                <button type="button" class="vq-tab" role="tab" aria-selected="false" aria-controls="paneUpload" data-target="paneUpload">
                                    <i class="fa-solid fa-image"></i><span>ছবি আপলোড</span>
                                </button>
                            </div>

                            
                            <div class="vq-pane active" id="paneCam" role="tabpanel">
                                <div class="qr-viewfinder" id="qrFinder">
                                    <video id="qrVideo" playsinline muted></video>
                                    <div class="qr-idle">
                                        <i class="fa-solid fa-qrcode"></i>
                                        <p>পরিচয়পত্রের QR কোড<br>ফ্রেমের ভেতরে রাখুন</p>
                                    </div>
                                    <div class="qr-frame"><span></span><span></span><span></span><span></span></div>
                                    <div class="qr-line"></div>
                                    <div class="qr-tools">
                                        <button type="button" class="qr-tool" id="btnTorch" aria-label="ফ্ল্যাশ চালু/বন্ধ" hidden><i class="fa-solid fa-bolt"></i></button>
                                        <button type="button" class="qr-tool" id="btnFlip" aria-label="ক্যামেরা বদলান" hidden><i class="fa-solid fa-camera-rotate"></i></button>
                                    </div>
                                </div>
                                <div class="qr-status" id="qrStatus" role="status">ক্যামেরা বন্ধ আছে</div>
                                <button type="button" class="btn btn-primary btn-scan w-100" id="btnQrStart">
                                    <i class="fa-solid fa-camera me-2"></i><span>ক্যামেরা চালু করুন</span>
                                </button>
                            </div>

                            
                            <div class="vq-pane" id="paneUpload" role="tabpanel">
                                <label class="vq-drop" id="vqDrop" for="qrFileInput">
                                    <span class="vq-drop-ic"><i class="fa-solid fa-cloud-arrow-up"></i></span>
                                    <strong>QR কোডের ছবি আপলোড করুন</strong>
                                    <span>ছবি টেনে এনে ছাড়ুন, ক্লিক করুন বা Ctrl+V দিয়ে পেস্ট করুন</span>
                                    <small>JPG, PNG ফাইল (সর্বোচ্চ 5MB)</small>
                                </label>
                                <input type="file" id="qrFileInput" accept="image/jpeg,image/png" hidden>

                                <div class="vq-preview" id="vqPreview" hidden>
                                    <img id="vqPreviewImg" alt="আপলোড করা ছবি">
                                    <div>
                                        <strong id="vqFileName"></strong>
                                        <small id="vqFileMeta"></small>
                                    </div>
                                    <button type="button" class="vq-clear" id="btnClearFile" aria-label="ছবি সরান"><i class="fa-solid fa-xmark"></i></button>
                                </div>
                            </div>

                            
                            <div class="vq-tips">
                                <h6><i class="fa-regular fa-lightbulb me-2"></i> ভালো স্ক্যানের টিপস</h6>
                                <ul>
                                    <li>পর্যাপ্ত আলোতে কার্ড ধরুন</li>
                                    <li>QR কোড পুরোটা ফ্রেমের ভেতরে রাখুন</li>
                                    <li>ক্যামেরা স্থির রেখে ৫-২০ সেমি দূরত্বে ধরুন</li>
                                </ul>
                            </div>

                            <a class="vq-alt-link" href="{{ route('frontend.verify-member') }}">
                                <i class="fa-regular fa-id-card"></i> সদস্য নম্বর বা NID দিয়ে যাচাই করুন <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    
                    <div class="col-xl-8 col-lg-7 result-col">
                        <div class="vq-card result-card" id="resultCard" data-state="active" tabindex="-1" aria-live="polite">

                            
                            <div class="result-empty" id="resultEmpty">
                                <div class="empty-art"><i class="fa-solid fa-qrcode"></i></div>
                                <h4>QR কোড স্ক্যান করুন</h4>
                                <p>সদস্যের ডিজিটাল পরিচয়পত্রের QR কোড স্ক্যান করলে এখানে তার বিস্তারিত তথ্য দেখা যাবে।</p>
                                <ul class="empty-steps">
                                    <li><span>১</span> ক্যামেরা চালু করুন বা ছবি আপলোড করুন</li>
                                    <li><span>২</span> পরিচয়পত্রের QR কোড ফ্রেমে রাখুন</li>
                                    <li><span>৩</span> তাৎক্ষণিক যাচাইয়ের ফলাফল দেখুন</li>
                                </ul>
                            </div>

                            
                            <div class="result-view" id="resultView" hidden>

                                <div class="rv-head">
                                    <span class="rv-icon"><i class="fa-solid fa-circle-check" id="rvIcon"></i></span>
                                    <div class="rv-text">
                                        <h2 id="rvTitle">পরিচয়পত্র যাচাই সফল হয়েছে</h2>
                                        <p id="rvMsg"></p>
                                    </div>
                                    <span class="badge-verified" id="rvBadge"></span>
                                </div>

                                <div class="rv-body" id="rvBody">

                                    
                                    <ul class="vq-steps" id="vqSteps">
                                        <li><i class="fa-solid fa-circle-check"></i><span>QR কোড সঠিকভাবে পড়া হয়েছে</span></li>
                                        <li><i class="fa-solid fa-circle-check"></i><span>SKO ডাটাবেজে সদস্য পাওয়া গেছে</span></li>
                                        <li><i class="fa-solid fa-circle-check"></i><span>সদস্যপদ সক্রিয় ও মেয়াদ বৈধ</span></li>
                                    </ul>

                                    <div id="rvData">
                                        <div class="vq-result-grid">

                                            
                                            <div class="vq-idc-col">
                                                <div class="idc-scaler" id="idcScaler">
                                                    <article class="idc" id="idc">
                                                        <img class="idc-wm" src="{{ $systemBranding['logo_url'] }}" alt="" aria-hidden="true">

                                                        <div class="idc-top">
                                                            <div class="idc-leader">
                                                                <span class="idc-lph"><i class="fa-regular fa-user"></i><img src="{{ asset('assets/frontend/sko/assets/images/leaders/leader-01.jpg') }}" alt="চেয়ারম্যান" onerror="this.hidden=true"></span>
                                                                <small>চেয়ারম্যান</small>
                                                            </div>
                                                            <div class="idc-brand">
                                                                <img src="{{ $systemBranding['logo_url'] }}" alt="SKO">
                                                                <strong>শিক্ষক কর্মচারী ঐক্য জোট (SKO)</strong>
                                                                <span id="idcOrg">বাংলাদেশ কলেজ শিক্ষক সমিতি (BCTA)</span>
                                                            </div>
                                                            <div class="idc-leader">
                                                                <span class="idc-lph"><i class="fa-regular fa-user"></i><img src="{{ asset('assets/frontend/sko/assets/images/leaders/leader-02.jpg') }}" alt="মহাসচিব" onerror="this.hidden=true"></span>
                                                                <small>মহাসচিব</small>
                                                            </div>
                                                        </div>

                                                        <div class="idc-ribbon"><span>সদস্য পরিচয়পত্র</span></div>

                                                        <div class="idc-body">
                                                            <div class="idc-left">
                                                                <span class="idc-photo"><i class="fa-regular fa-user"></i><img id="idcPhoto" src="{{ asset('assets/frontend/sko/assets/images/member/ec-01.jpg') }}" alt="সদস্যের ছবি" onerror="this.hidden=true"></span>
                                                                <div class="idc-qr" id="idcQr"></div>
                                                            </div>
                                                            <div class="idc-info">
                                                                <p><b>নাম</b><span id="idcName"></span></p>
                                                                <p><b>পদবী</b><span id="idcDesignation"></span></p>
                                                                <p><b>সাংগঠনিক পদবী</b><span id="idcOrgPos"></span></p>
                                                                <p><b>সদস্য নম্বর</b><span id="idcMemberId"></span></p>
                                                                <p><b>মেয়াদ</b><span id="idcValidity"></span></p>
                                                            </div>
                                                        </div>

                                                        <div class="idc-foot">
                                                            <div class="idc-sign"><span></span><small>চেয়ারম্যান</small></div>
                                                            <img class="idc-seal" src="{{ asset('assets/frontend/sko/assets/images/seal.png') }}" alt="SKO সিল" onerror="this.hidden=true">
                                                            <div class="idc-sign"><span></span><small>মহাসচিব</small></div>
                                                        </div>

                                                        <div class="idc-wave"></div>
                                                        <div class="idc-stamp" id="idcStamp"></div>
                                                    </article>
                                                </div>
                                            </div>

                                            
                                            <div class="vq-detail-col">
                                                <div class="member-details-box">
                                                    <h5 class="details-title"><i class="fa-solid fa-list-check"></i> সদস্যের বিস্তারিত তথ্য</h5>
                                                    <ul class="detail-list">
                                                        <li class="detail-row">
                                                            <span class="ic"><i class="fa-regular fa-user"></i></span>
                                                            <div><small class="row-label">নাম</small><strong id="dName"></strong></div>
                                                        </li>
                                                        <li class="detail-row">
                                                            <span class="ic"><i class="fa-solid fa-school"></i></span>
                                                            <div><small class="row-label">শিক্ষা প্রতিষ্ঠান</small><strong id="dSchool"></strong></div>
                                                        </li>
                                                        <li class="detail-row">
                                                            <span class="ic"><i class="fa-solid fa-briefcase"></i></span>
                                                            <div><small class="row-label">পদবী</small><strong id="dDesignation"></strong></div>
                                                        </li>
                                                        <li class="detail-row">
                                                            <span class="ic"><i class="fa-solid fa-sitemap"></i></span>
                                                            <div><small class="row-label">সাংগঠনিক পদবী</small><strong id="dOrgPos"></strong></div>
                                                        </li>
                                                        <li class="detail-row is-id">
                                                            <span class="ic"><i class="fa-regular fa-id-badge"></i></span>
                                                            <div><small class="row-label">সদস্য নম্বর</small><strong id="dMemberId"></strong></div>
                                                            <button type="button" class="row-copy" id="btnCopyId" aria-label="সদস্য নম্বর কপি করুন"><i class="fa-regular fa-copy"></i></button>
                                                        </li>
                                                        <li class="detail-row">
                                                            <span class="ic"><i class="fa-regular fa-calendar-check"></i></span>
                                                            <div>
                                                                <small class="row-label">সদস্যপদের মেয়াদ</small>
                                                                <strong id="dValidity"></strong>
                                                                <span class="row-note" id="dValidityNote"></span>
                                                            </div>
                                                        </li>
                                                        <li class="detail-row">
                                                            <span class="ic"><i class="fa-solid fa-circle-check"></i></span>
                                                            <div><small class="row-label">পরিচয়পত্রের অবস্থা</small><strong class="badge-status" id="dStatus"></strong></div>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="result-foot">
                                        <span><i class="fa-solid fa-shield-halved"></i> SKO ডিজিটাল ভেরিফিকেশন</span>
                                        <span><i class="fa-solid fa-expand"></i> পদ্ধতি: <strong id="resMethod"></strong></span>
                                        <span><i class="fa-regular fa-clock"></i> যাচাইয়ের সময়: <strong id="resVerifiedAt"></strong></span>
                                    </div>

                                    
                                    <div class="result-actions" id="resultActions">
                                        <button type="button" class="btn btn-primary" id="btnDownload" data-show="active">
                                            <i class="fa-solid fa-download me-2"></i> PDF ডাউনলোড
                                        </button>
                                        <button type="button" class="btn btn-outline-primary" id="btnPrint" data-show="active">
                                            <i class="fa-solid fa-print me-2"></i> পরিচয়পত্র প্রিন্ট
                                        </button>
                                        <button type="button" class="btn btn-outline-primary" id="btnShare" data-show="active">
                                            <i class="fa-solid fa-share-nodes me-2"></i> তথ্য শেয়ার
                                        </button>
                                        <a href="{{ route('frontend.member-services') }}#renew" class="btn btn-warning" data-show="expired" hidden>
                                            <i class="fa-solid fa-rotate me-2"></i> সদস্যপদ নবায়ন করুন
                                        </a>
                                        <button type="button" class="btn btn-outline-primary" id="btnRescan" data-show="all">
                                            <i class="fa-solid fa-qrcode me-2"></i> আবার স্ক্যান করুন
                                        </button>
                                    </div>
                                </div>

                                <div class="result-help" id="resHelp" hidden>
                                    <i class="fa-solid fa-circle-info"></i>
                                    <span>সমস্যা থাকলে <a href="{{ route('frontend.member-services') }}">সদস্য সেবা</a> বা <a href="mailto:info@sko.org.bd">info@sko.org.bd</a> ঠিকানায় যোগাযোগ করুন।</span>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="vq-info-bar mt-4">
                    <div class="info-icon"><i class="fa-solid fa-circle-info"></i></div>
                    <div class="info-title">QR পরিচয়পত্র যাচাই সম্পর্কে</div>
                    <div class="info-items">
                        <div class="info-item">
                            <i class="fa-solid fa-shield-halved text-success"></i>
                            <span>প্রকৃত সদস্য শনাক্ত করুন</span>
                        </div>
                        <div class="info-item">
                            <i class="fa-solid fa-bolt text-warning"></i>
                            <span>দ্রুত ও নিরাপদ যাচাই</span>
                        </div>
                        <div class="info-item">
                            <i class="fa-solid fa-ban text-danger"></i>
                            <span>জাল পরিচয়পত্র প্রতিরোধ</span>
                        </div>
                        <div class="info-item">
                            <i class="fa-solid fa-lock text-primary"></i>
                            <span>সংগঠনের তথ্যের নিরাপত্তা নিশ্চিত</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.js" defer></script>
<script src="{{ asset('assets/frontend/sko/js/verify-qr.js') }}" defer></script>
@endpush

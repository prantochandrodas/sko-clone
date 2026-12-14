@extends('layouts.sko')

@section('title', 'ডিজিটাল সনদ যাচাই - SKO')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/verify-cert.css') }}">
@endpush

@section('content')
    <div class="container pt-3">
        <div class="alert alert-info" role="status">ডিজাইন প্রিভিউ: নমুনা তথ্য দেখানো হচ্ছে। এই পাতার ফর্ম কোনো তথ্য সার্ভারে
            সংরক্ষণ করে না।</div>
    </div>
    <main class="vc-page">


        <section class="about-hero">
            <img class="about-hero-bg" src="{{ asset('assets/frontend/sko/assets/images/hero-banner.jpg') }}" alt=""
                width="1920" height="500" fetchpriority="high" decoding="async" onerror="this.style.display='none'">
            <div class="container px-lg-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb about-breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> হোম</a>
                        </li>
                        <li class="breadcrumb-item"><a href="#">সেবা</a></li>
                        <li class="breadcrumb-item active" aria-current="page">ডিজিটাল সনদ যাচাই</li>
                    </ol>
                </nav>
                <h1 class="hero-title">ডিজিটাল সনদ যাচাই <span>(Certificate Verification)</span></h1>
                <p class="hero-subtitle">SKO কর্তৃক প্রদত্ত সকল সনদ ও প্রশংসাপত্রের সত্যতা অনলাইনে যাচাই করুন</p>
            </div>
        </section>


        <section class="vc-main">
            <div class="container">


                <div class="row g-4 mb-4 vc-top-row">

                    <div class="col-lg-7">
                        <div class="vc-card form-card">
                            <div class="card-header-title">
                                <i class="fa-solid fa-magnifying-glass text-primary"></i> সনদ যাচাই করুন
                            </div>
                            <div class="card-body">
                                <div class="row g-4">

                                    <form data-design-preview class="col-md-7" id="verifyForm" novalidate
                                        autocomplete="off">
                                        <div class="mb-3">
                                            <label class="form-label" for="certNumber">সনদ নম্বর <span
                                                    class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i
                                                        class="fa-regular fa-file-lines"></i></span>
                                                <input type="text" class="form-control" id="certNumber" name="certNumber"
                                                    placeholder="উদাহরণ: SKO-CERT-2026-000123" autocapitalize="characters"
                                                    spellcheck="false" aria-describedby="certNumberError certNumberHint"
                                                    required>
                                            </div>
                                            <div class="field-error" id="certNumberError" role="alert"></div>
                                            <div class="form-hint" id="certNumberHint">সনদে মুদ্রিত নম্বরটি হুবহু লিখুন
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label" for="certName">সনদধারীর নাম <span
                                                    class="form-optional">(ঐচ্ছিক)</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fa-regular fa-user"></i></span>
                                                <input type="text" class="form-control" id="certName" name="certName"
                                                    placeholder="সনদে উল্লেখিত নাম লিখুন" aria-describedby="certNameError">
                                            </div>
                                            <div class="field-error" id="certNameError" role="alert"></div>
                                        </div>

                                        <div class="mb-4">
                                            <label class="form-label" for="certType">সনদের ধরন <span
                                                    class="form-optional">(ঐচ্ছিক)</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fa-solid fa-award"></i></span>
                                                <select class="form-select" id="certType" name="certType">
                                                    <option value="">সনদের ধরন নির্বাচন করুন</option>
                                                    <option value="appreciation">প্রশংসাপত্র</option>
                                                    <option value="training">প্রশিক্ষণ সনদ</option>
                                                    <option value="participation">অংশগ্রহণ সনদ</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-primary flex-grow-1" id="btnVerify">
                                                <i class="fa-solid fa-magnifying-glass me-2"></i> সনদ যাচাই করুন
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary" id="btnReset"
                                                aria-label="রিসেট">
                                                <i class="fa-solid fa-rotate-right"></i><span
                                                    class="d-none d-sm-inline ms-2">রিসেট</span>
                                            </button>
                                        </div>
                                    </form>


                                    <div class="col-md-5">
                                        <div class="qr-panel">
                                            <div class="qr-panel-title">অথবা QR কোড স্ক্যান করুন</div>
                                            <div class="qr-scanner-box" id="scanBox">
                                                <video id="scanVideo" playsinline muted></video>
                                                <div class="scanner-corners">
                                                    <span></span><span></span><span></span><span></span>
                                                </div>
                                                <i class="fa-solid fa-qrcode"></i>
                                                <div class="scanner-line"></div>
                                            </div>
                                            <button type="button" class="btn btn-outline-primary w-100 mt-3"
                                                id="btnScan">
                                                <i class="fa-solid fa-camera me-2"></i><span>QR স্ক্যান করুন</span>
                                            </button>
                                            <label class="qr-upload" for="qrFile">
                                                <i class="fa-regular fa-image me-1"></i> ছবি থেকে QR পড়ুন
                                            </label>
                                            <input type="file" id="qrFile" accept="image/*" hidden>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-lg-5">
                        <div class="sample-cert-wrapper">
                            <div class="sample-cert">
                                <div class="cert-corner top-left"></div>
                                <div class="cert-corner top-right"></div>
                                <div class="cert-corner bottom-left"></div>
                                <div class="cert-corner bottom-right"></div>

                                <div class="cert-header">
                                    <img src="{{ $systemBranding['logo_url'] }}" alt="SKO Logo" class="cert-logo">
                                    <div class="cert-org">
                                        <h5>শিক্ষক কর্মচারী ঐক্য জোট (SKO)</h5>
                                        <p>কেন্দ্রীয় সংগঠন ও সমন্বিত ব্যবস্থাপনা</p>
                                    </div>
                                    <div class="cert-badge">
                                        <i class="fa-solid fa-award"></i>
                                        <span>SKO<br>সনদ</span>
                                    </div>
                                </div>

                                <div class="cert-title">প্রশংসাপত্র</div>

                                <div class="cert-body">
                                    <h4 class="cert-recipient">এম. এ. রহমান</h4>
                                    <p class="cert-text">শিক্ষা ও শিক্ষক কল্যাণে বিশেষ অবদান রাখার জন্য তাঁকে এই
                                        প্রশংসাপত্র প্রদান করা হলো।</p>
                                </div>

                                <div class="cert-footer">
                                    <div class="cert-sign">
                                        <span class="sign-placeholder"></span>
                                        <strong>চেয়ারম্যান</strong>
                                    </div>
                                    <div class="cert-qr">
                                        <i class="fa-solid fa-qrcode"></i>
                                    </div>
                                    <div class="cert-sign">
                                        <span class="sign-placeholder"></span>
                                        <strong>মহাসচিব</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="vc-result" id="resultSection" tabindex="-1" aria-live="polite" hidden>
                    <div class="vc-card result-card" id="resultCard" data-state="valid">

                        <div class="result-head">
                            <span class="result-icon"><i class="fa-solid fa-circle-check" id="resIcon"></i></span>
                            <div class="result-head-text">
                                <h2 id="resTitle">সনদ যাচাই সফল হয়েছে</h2>
                                <p id="resMessage">এই সনদটি SKO কর্তৃক ইস্যুকৃত এবং বৈধ।</p>
                            </div>
                            <span class="badge-verified" id="resBadge"><i class="fa-solid fa-check"></i> Verified</span>
                        </div>

                        <div class="result-body" id="resBody">
                            <div class="result-layout" id="resLayout">

                                <div class="result-main">

                                    <div class="result-holder">
                                        <span class="holder-avatar"><i class="fa-solid fa-award"></i></span>
                                        <div class="holder-text">
                                            <span class="holder-label">সনদধারী</span>
                                            <strong class="holder-name" id="resCertName"></strong>
                                            <span class="holder-type" id="resCertType"></span>
                                        </div>
                                    </div>

                                    <div class="result-details-grid">
                                        <div class="detail-item wide">
                                            <i class="fa-regular fa-file-lines"></i>
                                            <div><span>সনদ নম্বর</span><strong id="resCertNumber"></strong></div>
                                            <button type="button" class="copy-btn" id="btnCopyNo"
                                                aria-label="সনদ নম্বর কপি করুন">
                                                <i class="fa-regular fa-copy"></i>
                                            </button>
                                        </div>
                                        <div class="detail-item">
                                            <i class="fa-regular fa-calendar"></i>
                                            <div><span>প্রদান তারিখ</span><strong id="resIssueDate"></strong></div>
                                        </div>
                                        <div class="detail-item">
                                            <i class="fa-solid fa-circle-check"></i>
                                            <div><span>বর্তমান অবস্থা</span><strong class="badge-status"
                                                    id="resStatus"></strong></div>
                                        </div>
                                        <div class="detail-item wide">
                                            <i class="fa-regular fa-calendar-check"></i>
                                            <div><span>মেয়াদ</span><strong id="resValidity"></strong></div>
                                        </div>
                                    </div>

                                    <div class="validity-box" id="resProgressWrap">
                                        <div class="validity-bar"><span id="resProgress"></span></div>
                                        <div class="validity-note" id="resProgressText"></div>
                                    </div>

                                </div>

                                <div class="result-actions" id="resActions">
                                    <button type="button" class="btn btn-primary" id="btnDownload">
                                        <i class="fa-solid fa-download me-2"></i> সনদ ডাউনলোড (PDF)
                                    </button>
                                    <button type="button" class="btn btn-outline-primary" id="btnPrint">
                                        <i class="fa-solid fa-print me-2"></i> প্রিন্ট করুন
                                    </button>
                                    <button type="button" class="btn btn-outline-primary" id="btnShare">
                                        <i class="fa-solid fa-share-nodes me-2"></i> শেয়ার করুন
                                    </button>
                                </div>

                            </div>

                            <div class="result-foot">
                                <i class="fa-solid fa-shield-halved"></i>
                                <span>SKO ডিজিটাল ভেরিফিকেশন · যাচাইয়ের সময়: <strong id="resVerifiedAt"></strong></span>
                            </div>
                        </div>

                        <div class="result-help" id="resHelp" hidden>
                            <i class="fa-solid fa-circle-info"></i>
                            <span>সনদ নম্বর ও নাম আবার মিলিয়ে দেখুন। সমস্যা থাকলে <a
                                    href="mailto:info@sko.org.bd">info@sko.org.bd</a> ঠিকানায় যোগাযোগ করুন।</span>
                        </div>

                    </div>
                </div>


                <div class="vc-features-bar mt-4">
                    <div class="feature-item">
                        <div class="feature-icon"><i class="fa-solid fa-shield-halved"></i></div>
                        <div class="feature-text">
                            <h6>নির্ভরযোগ্য যাচাই</h6>
                            <p>SKO-এর কেন্দ্রীয় ডাটাবেজ থেকে সনদের সত্যতা যাচাই</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon"><i class="fa-solid fa-bolt"></i></div>
                        <div class="feature-text">
                            <h6>দ্রুত ও সহজ</h6>
                            <p>সনদ নম্বর বা QR কোড দিয়ে তাৎক্ষণিক যাচাই</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon"><i class="fa-solid fa-lock"></i></div>
                        <div class="feature-text">
                            <h6>নিরাপদ ও বিশ্বস্ত</h6>
                            <p>জাল সনদ প্রতিরোধে ডিজিটাল যাচাই ব্যবস্থা</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon"><i class="fa-solid fa-layer-group"></i></div>
                        <div class="feature-text">
                            <h6>বিভিন্ন সনদের যাচাই</h6>
                            <p>প্রশংসাপত্র, প্রশিক্ষণ সনদ, অংশগ্রহণ সনদ ও অন্যান্য অফিসিয়াল সনদ</p>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </main>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.js" defer></script>
    <script src="{{ asset('assets/frontend/sko/js/verify-cert.js') }}" defer></script>
@endpush

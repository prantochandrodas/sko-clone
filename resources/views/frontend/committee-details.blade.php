@extends('layouts.sko')

@section('title', ($committee?->localized('name') ?: ui('কমিটির বিস্তারিত')) . ' - SKO | ' . ui('শিক্ষক কর্মচারী ঐক্য জোট'))

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/committee-details.css') }}">
@endpush

@section('content')
<main class="cd-page" data-no-translate>

        
        <section class="about-hero">
            <img class="about-hero-bg" src="{{ asset('assets/frontend/sko/assets/images/hero-banner.jpg') }}" alt="" width="1920" height="500" fetchpriority="high" decoding="async" onerror="this.style.display='none'">
            <div class="container px-lg-4">
                <nav aria-label="{{ ui('Breadcrumb') }}">
                    <ol class="breadcrumb about-breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> {{ ui('হোম') }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('frontend.committee-directory') }}">{{ ui('অনুমোদিত কমিটির তালিকা') }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $committee?->localized('name') ?: ui('কমিটির বিস্তারিত') }}</li>
                    </ol>
                </nav>
                <h1 class="hero-title">{{ $committee?->localized('name') ?: ui('কমিটির বিস্তারিত') }} <span>({{ ui('Committee Details') }})</span></h1>
                <p class="hero-subtitle">{{ $committee?->organizationDisplayName() ?: ui('অনুমোদিত কমিটির সদস্য, পদবি, মেয়াদ ও গুরুত্বপূর্ণ তথ্য') }}</p>
            </div>
        </section>

        
        <section class="cd-main">
            <div class="container">

                
                <div class="cd-header-card mb-4">
                    <div class="cd-header-left">
                        <div class="cd-logo-box">
                            @if ($committee?->organization?->logo_path)
                                <img src="{{ asset($committee->organization->logo_path) }}" alt="{{ $committee->organizationDisplayName() }}" class="cd-logo-img">
                            @else
                                <span class="cd-logo-text">{{ $committee?->organization?->acronym ?: 'SKO' }}</span>
                            @endif
                        </div>
                        <div class="cd-title-group">
                            <h2>{{ $committee?->organizationDisplayName() ?: ui('শিক্ষক কর্মচারী ঐক্য জোট') }}</h2>
                            <p>{{ $committee?->localized('name') ?: ui('কেন্দ্রীয় কার্যনির্বাহী কমিটি') }} @if ($committee?->localizedTenure() && $committee->localizedTenure() !== '—') ({{ $committee->localizedTenure() }}) @endif</p>
                        </div>
                    </div>
                    <div class="cd-status">
                        <span class="badge-approved"><i class="fa-solid fa-circle-check"></i> {{ $committee ? $committee->statusLabel() : ui('অনুমোদিত') }}</span>
                        <a href="{{ route('frontend.committee-directory') }}" class="cd-btn text-decoration-none"><i class="fa-solid fa-arrow-left"></i> {{ ui('Back to list') }}</a>
                        <button type="button" class="cd-btn is-solid" id="cdPrint"><i class="fa-solid fa-print"></i> {{ ui('Print') }}</button>
                    </div>
                </div>

                
                <div class="cd-meta-strip mb-4">
                    <div class="cd-meta-item">
                        <div class="meta-icon"><i class="fa-regular fa-calendar-days"></i></div>
                        <div class="meta-text">
                            <span>{{ ui('কার্যকাল') }}</span>
                            <strong>{{ $committee?->localizedTenure() ?: '—' }}</strong>
                        </div>
                    </div>
                    <div class="cd-meta-item">
                        <div class="meta-icon"><i class="fa-solid fa-location-dot"></i></div>
                        <div class="meta-text">
                            <span>{{ ui('জেলা / বিভাগ') }}</span>
                            <strong>{{ $committee?->locationLabel() ?: ui('Central') }}@if ($committee?->division && $committee?->district) <small>({{ $committee->division->displayName() }})</small>@endif</strong>
                        </div>
                    </div>
                    <div class="cd-meta-item">
                        <div class="meta-icon"><i class="fa-solid fa-sitemap"></i></div>
                        <div class="meta-text">
                            <span>{{ ui('কমিটির ধরন') }}</span>
                            <strong>{{ $committee?->committeeType?->localizedName() ?: '—' }}</strong>
                        </div>
                    </div>
                    <div class="cd-meta-item">
                        <div class="meta-icon"><i class="fa-regular fa-calendar-check"></i></div>
                        <div class="meta-text">
                            <span>{{ ui('মেয়াদ শেষ') }}</span>
                            <strong>{{ $committee?->end_date ? system_date($committee->end_date) : '—' }}</strong>
                        </div>
                    </div>
                    <div class="cd-meta-item">
                        <div class="meta-icon"><i class="fa-solid fa-file-invoice"></i></div>
                        <div class="meta-text">
                            <span>{{ ui('স্মারক নং') }}</span>
                            <strong>{{ $committee?->reference_no ?: ($committee?->slug ?: '—') }}</strong>
                        </div>
                    </div>
                </div>

                
                <div class="row g-4 mb-4">
                    <div class="col-lg-8">
                        <div class="cd-section-title">
                            <h3><i class="fa-solid fa-users text-primary"></i> শীর্ষ নেতৃত্ব</h3>
                        </div>
                        <div class="row g-3">
                            
                            <div class="col-md-6">
                                <article class="cd-leader">
                                    <figure class="cd-leader-photo">
                                        <img src="{{ asset('assets/frontend/sko/assets/images/leaders/leader-01.jpg') }}" alt="অধ্যক্ষ মো: সেলিম ভূইয়া" loading="lazy" decoding="async" onerror="this.style.visibility='hidden'">
                                    </figure>
                                    <div class="cd-leader-info">
                                        <span class="cd-leader-badge bg-blue">চেয়ারম্যান</span>
                                        <h4>অধ্যক্ষ মো: সেলিম ভূইয়া</h4>
                                        <p>বাংলাদেশ কলেজ শিক্ষক সমিতি (BCTA)</p>
                                    </div>
                                </article>
                            </div>
                            
                            <div class="col-md-6">
                                <article class="cd-leader is-green">
                                    <figure class="cd-leader-photo">
                                        <img src="{{ asset('assets/frontend/sko/assets/images/leaders/leader-02.jpg') }}" alt="মো. জাকির হোসেন" loading="lazy" decoding="async" onerror="this.style.visibility='hidden'">
                                    </figure>
                                    <div class="cd-leader-info">
                                        <span class="cd-leader-badge bg-green">মহাসচিব</span>
                                        <h4>মো. জাকির হোসেন</h4>
                                        <p>বাংলাদেশ কলেজ শিক্ষক সমিতি (BCTA)</p>
                                    </div>
                                </article>
                            </div>
                        </div>
                    </div>

                    
                    <div class="col-lg-4">
                        <div class="cd-side-card h-100">
                            <div class="side-card-header">
                                <h3><i class="fa-solid fa-book-open text-primary"></i> {{ ui('সংগঠনের সংক্ষিপ্ত পরিচিতি') }}</h3>
                            </div>
                            <div class="side-card-body">
                                <p>{{ $committee?->localized('description') ?: ($committee?->organization?->localizedDescription() ?: ui('বাংলাদেশের শিক্ষক ও কর্মচারীদের ঐক্য, অধিকার ও কল্যাণে কাজ করে যাচ্ছে।')) }}</p>
                                <a href="{{ $committee?->organization ? route('frontend.org-details', ['organization' => $committee->organization->slug]) : route('frontend.about') }}" class="btn-outline-primary-custom mt-3">
                                    {{ ui('সংগঠনের বিস্তারিত দেখুন') }} <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="row g-4">

                    
                    <div class="col-lg-8">
                        <div class="cd-table-card">
                            <div class="table-card-header">
                                <h3><i class="fa-solid fa-list-ul text-primary"></i> কমিটির পূর্ণাঙ্গ সদস্য তালিকা</h3>
                                <div class="table-filters">
                                    <label class="search-box" for="cdSearch">
                                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                                        <input id="cdSearch" type="search" placeholder="নাম, পদবি বা কর্মস্থল খুঁজুন..." autocomplete="off">
                                    </label>
                                    <select class="form-select filter-select" id="cdFilter" aria-label="পদবি অনুযায়ী ফিল্টার">
                                        <option value="">সব পদবি</option>
                                        <option value="চেয়ারম্যান">চেয়ারম্যান</option>
                                        <option value="সহ-চেয়ারম্যান">সহ-চেয়ারম্যান</option>
                                        <option value="মহাসচিব">মহাসচিব</option>
                                        <option value="যুগ্ম মহাসচিব">যুগ্ম মহাসচিব</option>
                                        <option value="কোষাধ্যক্ষ">কোষাধ্যক্ষ</option>
                                        <option value="সম্পাদক">সকল সম্পাদক</option>
                                    </select>
                                </div>
                            </div>
                            <div class="table-responsive" id="cdTableWrap">
                                <table class="table cd-table">
                                    <thead>
                                        <tr>
                                            <th>ক্রমিক</th>
                                            <th>নাম</th>
                                            <th>পদবি</th>
                                            <th>কর্মস্থল / প্রতিষ্ঠান</th>
                                            <th>মোবাইল</th>
                                            <th>বিস্তারিত</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>০১</td>
                                            <td class="fw-bold">অধ্যাপক ড. মো. আবদুল করিম</td>
                                            <td><span class="badge-role bg-blue">চেয়ারম্যান</span></td>
                                            <td>চাঁদপুর কলেজ, চাঁদপুর</td>
                                            <td>01711-123456</td>
                                            <td><a href="#" class="btn-view"><i class="fa-regular fa-eye"></i></a></td>
                                        </tr>
                                        <tr>
                                            <td>০২</td>
                                            <td class="fw-bold">মো. কামরুল ইসলাম</td>
                                            <td><span class="badge-role bg-green">মহাসচিব</span></td>
                                            <td>সরকারি তিতুমীর কলেজ, ঢাকা</td>
                                            <td>01712-234567</td>
                                            <td><a href="#" class="btn-view"><i class="fa-regular fa-eye"></i></a></td>
                                        </tr>
                                        <tr>
                                            <td>০৩</td>
                                            <td class="fw-bold">অধ্যাপক ড. সেলিম আহমেদ</td>
                                            <td><span class="badge-role bg-purple">সহ-চেয়ারম্যান</span></td>
                                            <td>চট্টগ্রাম কলেজ, চট্টগ্রাম</td>
                                            <td>01819-345678</td>
                                            <td><a href="#" class="btn-view"><i class="fa-regular fa-eye"></i></a></td>
                                        </tr>
                                        <tr>
                                            <td>০৪</td>
                                            <td class="fw-bold">অধ্যাপক মো. রফিকুল ইসলাম</td>
                                            <td><span class="badge-role bg-purple">যুগ্ম মহাসচিব</span></td>
                                            <td>রাজশাহী কলেজ, রাজশাহী</td>
                                            <td>01716-456789</td>
                                            <td><a href="#" class="btn-view"><i class="fa-regular fa-eye"></i></a></td>
                                        </tr>
                                        <tr>
                                            <td>০৫</td>
                                            <td class="fw-bold">ড. শামীম হাসান</td>
                                            <td><span class="badge-role bg-orange">কোষাধ্যক্ষ</span></td>
                                            <td>সরকারি বাংলাদেশ কলেজ, ঢাকা</td>
                                            <td>01933-567890</td>
                                            <td><a href="#" class="btn-view"><i class="fa-regular fa-eye"></i></a></td>
                                        </tr>
                                        <tr>
                                            <td>০৬</td>
                                            <td class="fw-bold">মো. মাইবুব আলম</td>
                                            <td><span class="badge-role bg-info">সাংগঠনিক সম্পাদক</span></td>
                                            <td>খুলনা সরকারি কলেজ, খুলনা</td>
                                            <td>01718-678901</td>
                                            <td><a href="#" class="btn-view"><i class="fa-regular fa-eye"></i></a></td>
                                        </tr>
                                        <tr>
                                            <td>০৭</td>
                                            <td class="fw-bold">মো. ইমরান হোসেন</td>
                                            <td><span class="badge-role bg-info">প্রচার সম্পাদক</span></td>
                                            <td>কুমিল্লা কলেজ, কুমিল্লা</td>
                                            <td>01715-789012</td>
                                            <td><a href="#" class="btn-view"><i class="fa-regular fa-eye"></i></a></td>
                                        </tr>
                                        <tr>
                                            <td>০৮</td>
                                            <td class="fw-bold">ড. নাসির উদ্দিন</td>
                                            <td><span class="badge-role bg-success">দপ্তর সম্পাদক</span></td>
                                            <td>বরিশাল কলেজ, বরিশাল</td>
                                            <td>01817-890123</td>
                                            <td><a href="#" class="btn-view"><i class="fa-regular fa-eye"></i></a></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            
                            <div class="cd-empty" id="cdEmpty" hidden>
                                <span class="cd-empty-ico"><i class="fa-solid fa-user-slash"></i></span>
                                <h4>কোনো সদস্য পাওয়া যায়নি</h4>
                                <p>অন্য নাম বা পদবি দিয়ে আবার খুঁজে দেখুন।</p>
                                <button type="button" class="cd-btn" id="cdEmptyReset"><i class="fa-solid fa-rotate-left"></i> ফিল্টার মুছুন</button>
                            </div>

                            
                            <div class="table-pagination">
                                <span class="pagination-info" id="cdPageInfo" aria-live="polite"></span>
                                <ul class="pagination-custom" id="cdPager"></ul>
                            </div>
                        </div>
                    </div>

                    
                    <div class="col-lg-4">

                        
                        <div class="cd-side-card mb-4">
                            <div class="side-card-header">
                                <h3><i class="fa-regular fa-file-pdf text-danger"></i> গুরুত্বপূর্ণ ডকুমেন্ট</h3>
                            </div>
                            <div class="side-card-body p-0">
                                <ul class="doc-list">
                                    <li>
                                        <div class="doc-icon"><i class="fa-regular fa-file-pdf text-danger"></i></div>
                                        <a href="#" class="doc-link">কমিটির অনুমোদনপত্র (PDF)</a>
                                        <i class="fa-solid fa-download doc-dl"></i>
                                    </li>
                                    <li>
                                        <div class="doc-icon"><i class="fa-regular fa-file-pdf text-danger"></i></div>
                                        <a href="#" class="doc-link">কমিটির পূর্ণাঙ্গ তালিকা (PDF)</a>
                                        <i class="fa-solid fa-download doc-dl"></i>
                                    </li>
                                    <li>
                                        <div class="doc-icon"><i class="fa-regular fa-file-pdf text-danger"></i></div>
                                        <a href="#" class="doc-link">দায়িত্ব ও কার্যপরিধি (PDF)</a>
                                        <i class="fa-solid fa-download doc-dl"></i>
                                    </li>
                                </ul>
                                <div class="p-3 border-top">
                                    <a href="#" class="btn-outline-primary-custom w-100 justify-content-center">
                                        সমস্ত ডকুমেন্ট দেখুন <i class="fa-solid fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        
                        <div class="cd-side-card">
                            <div class="side-card-header">
                                <h3><i class="fa-solid fa-phone-volume text-primary"></i> যোগাযোগের তথ্য</h3>
                            </div>
                            <div class="side-card-body p-0">
                                <ul class="contact-info-list">
                                    <li>
                                        <i class="fa-solid fa-location-dot text-primary"></i>
                                        <div>
                                            <strong>কেন্দ্রীয় কার্যালয়</strong>
                                            <span>২৫/২, লেক সার্কাস রোড, ধানমন্ডি, ঢাকা-১২০৫</span>
                                        </div>
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-phone text-primary"></i>
                                        <div>
                                            <strong>ফোন</strong>
                                            <a href="tel:+8801700000000">+880 1700-000000</a>
                                        </div>
                                    </li>
                                    <li>
                                        <i class="fa-regular fa-envelope text-primary"></i>
                                        <div>
                                            <strong>ইমেইল</strong>
                                            <a href="mailto:info@bcta.org.bd">info@bcta.org.bd</a>
                                        </div>
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-globe text-primary"></i>
                                        <div>
                                            <strong>ওয়েবসাইট</strong>
                                            <a href="http://www.bcta.org.bd" target="_blank">www.bcta.org.bd</a>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </section>
    </main>


    
    <div class="modal fade cd-modal" id="cdMemberModal" tabindex="-1" aria-labelledby="cdmName" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="cd-modal-head">
                    <span class="cd-modal-avatar" id="cdmAvatar" aria-hidden="true"></span>
                    <div>
                        <h5 id="cdmName"></h5>
                        <span class="cd-modal-role" id="cdmRole"></span>
                    </div>
                    <button type="button" class="btn-close btn-close-white cd-modal-close" data-bs-dismiss="modal" aria-label="বন্ধ করুন"></button>
                </div>
                <ul class="cd-modal-list">
                    <li><i class="fa-solid fa-hashtag"></i>
                        <div><small>ক্রমিক</small><strong id="cdmNo"></strong></div>
                    </li>
                    <li><i class="fa-solid fa-building-columns"></i>
                        <div><small>কর্মস্থল / প্রতিষ্ঠান</small><strong id="cdmOrg"></strong></div>
                    </li>
                    <li><i class="fa-solid fa-phone"></i>
                        <div><small>মোবাইল</small><strong id="cdmPhone"></strong></div>
                    </li>
                </ul>
                <div class="cd-modal-foot">
                    <a class="cd-btn is-solid" id="cdmCall" href="#"><i class="fa-solid fa-phone"></i> কল করুন</a>
                    <button type="button" class="cd-btn" id="cdmCopy"><i class="fa-regular fa-copy"></i> নম্বর কপি</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="{{ asset('assets/frontend/sko/js/committee-details.js') }}" defer></script>
@endpush

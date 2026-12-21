@extends('layouts.sko')

@section('title',
    ($committee?->localized('name') ?: ui('কমিটির বিস্তারিত')) .
    ' - SKO | ' .
    ui('শিক্ষক কর্মচারী ঐক্য
    জোট'))

    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/committee-details.css') }}">
    @endpush

@section('content')
    <main class="cd-page" data-no-translate>


        <section class="about-hero">
            <img class="about-hero-bg" src="{{ asset('assets/frontend/sko/assets/images/hero-banner.jpg') }}" alt=""
                width="1920" height="500" fetchpriority="high" decoding="async" onerror="this.style.display='none'">
            <div class="container px-lg-4">
                <nav aria-label="{{ ui('Breadcrumb') }}">
                    <ol class="breadcrumb about-breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i>
                                {{ ui('হোম') }}</a></li>
                        <li class="breadcrumb-item"><a
                                href="{{ route('frontend.committee-directory') }}">{{ ui('অনুমোদিত কমিটির তালিকা') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            {{ $committee?->localized('name') ?: ui('কমিটির বিস্তারিত') }}</li>
                    </ol>
                </nav>
                <h1 class="hero-title">{{ $committee?->localized('name') ?: ui('কমিটির বিস্তারিত') }}
                    <span>({{ ui('Committee Details') }})</span>
                </h1>
                <p class="hero-subtitle">
                    {{ $committee?->organizationDisplayName() ?: ui('অনুমোদিত কমিটির সদস্য, পদবি, মেয়াদ ও গুরুত্বপূর্ণ তথ্য') }}
                </p>
            </div>
        </section>


        <section class="cd-main">
            <div class="container">


                <div class="cd-header-card mb-4">
                    <div class="cd-header-left">
                        <div class="cd-logo-box">
                            @if ($committee?->organization?->logo_path)
                                <img src="{{ asset($committee->organization->logo_path) }}"
                                    alt="{{ $committee->organizationDisplayName() }}" class="cd-logo-img">
                            @else
                                <span class="cd-logo-text">{{ $committee?->organization?->acronym ?: 'SKO' }}</span>
                            @endif
                        </div>
                        <div class="cd-title-group">
                            <h2>{{ $committee?->organizationDisplayName() ?: ui('শিক্ষক কর্মচারী ঐক্য জোট') }}</h2>
                            <p>{{ $committee?->localized('name') ?: ui('কেন্দ্রীয় কার্যনির্বাহী কমিটি') }} @if ($committee?->localizedTenure() && $committee->localizedTenure() !== '—')
                                    ({{ $committee->localizedTenure() }})
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="cd-status">
                        <span class="badge-approved"><i class="fa-solid fa-circle-check"></i>
                            {{ $committee ? $committee->statusLabel() : ui('অনুমোদিত') }}</span>
                        <a href="{{ route('frontend.committee-directory') }}" class="cd-btn text-decoration-none"><i
                                class="fa-solid fa-arrow-left"></i> {{ ui('Back to list') }}</a>
                        {{-- <button type="button" class="cd-btn is-solid" id="cdPrint"><i class="fa-solid fa-print"></i> {{ ui('Print') }}</button> --}}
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
                            <strong>{{ $committee?->locationLabel() ?: ui('Central') }}@if ($committee?->division && $committee?->district)
                                    <small>({{ $committee->division->displayName() }})</small>
                                @endif
                            </strong>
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
                            @forelse ($topLeaders as $leader)
                                @php
                                    $leaderPhoto = $leader->photoUrl();
                                    $leaderFallbackImg = $loop->first
                                        ? asset('assets/frontend/sko/assets/images/leaders/leader-01.jpg')
                                        : asset('assets/frontend/sko/assets/images/leaders/leader-02.jpg');
                                @endphp
                                <div class="col-md-6">
                                    <article class="cd-leader {{ $loop->even ? 'is-green' : '' }}">
                                        <figure class="cd-leader-photo">
                                            @if ($leaderPhoto)
                                                <img src="{{ $leaderPhoto }}" alt="{{ $leader->displayName() }}"
                                                    loading="lazy" decoding="async">
                                            @else
                                                <img src="{{ $leaderFallbackImg }}" alt="{{ $leader->displayName() }}"
                                                    loading="lazy" decoding="async"
                                                    onerror="this.style.visibility='hidden'">
                                            @endif
                                        </figure>
                                        <div class="cd-leader-info">
                                            <span
                                                class="cd-leader-badge {{ $leader->designationBadgeColor() }}">{{ $leader->displayDesignation() }}</span>
                                            <h4>{{ $leader->displayName() }}</h4>
                                            <p>{{ $leader->displayWorkplace() !== '—' ? $leader->displayWorkplace() : ($committee?->organizationDisplayName() ?: '') }}
                                            </p>
                                        </div>
                                    </article>
                                </div>
                            @empty
                                <div class="col-12">
                                    <div class="cd-side-card p-3 text-muted">{{ ui('No records found') }}</div>
                                </div>
                            @endforelse
                        </div>
                    </div>


                    <div class="col-lg-4">
                        <div class="cd-side-card h-100">
                            <div class="side-card-header">
                                <h3><i class="fa-solid fa-book-open text-primary"></i>
                                    {{ ui('সংগঠনের সংক্ষিপ্ত পরিচিতি') }}</h3>
                            </div>
                            <div class="side-card-body">
                                <p>{{ $committee?->localized('description') ?: ($committee?->organization?->localizedDescription() ?: ui('বাংলাদেশের শিক্ষক ও কর্মচারীদের ঐক্য, অধিকার ও কল্যাণে কাজ করে যাচ্ছে।')) }}
                                </p>
                                <a href="{{ $committee?->organization ? route('frontend.org-details', ['organization' => $committee->organization->slug]) : route('frontend.about') }}"
                                    class="btn-outline-primary-custom mt-3">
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
                                        <input id="cdSearch" type="search"
                                            placeholder="নাম, পদবি বা কর্মস্থল খুঁজুন..." autocomplete="off">
                                    </label>
                                    <select class="form-select filter-select" id="cdFilter"
                                        aria-label="পদবি অনুযায়ী ফিল্টার">
                                        <option value="">সব পদবি</option>
                                        @foreach ($designations as $designation)
                                            <option value="{{ $designation }}">{{ $designation }}</option>
                                        @endforeach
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
                                        @forelse ($activeMembers as $idx => $member)
                                            <tr>
                                                <td>{{ str_pad(system_number($idx + 1), 2, app()->getLocale() === 'bn' ? '০' : '0', STR_PAD_LEFT) }}
                                                </td>
                                                <td class="fw-bold">{{ $member->displayName() }}</td>
                                                <td><span
                                                        class="badge-role {{ $member->designationBadgeColor() }}">{{ $member->displayDesignation() }}</span>
                                                </td>
                                                <td>{{ $member->displayWorkplace() }}</td>
                                                <td>{{ $member->phone ?: '—' }}</td>
                                                <td><a href="#" class="btn-view"><i
                                                            class="fa-regular fa-eye"></i></a></td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center text-muted py-4">কোনো সদস্য
                                                    তালিকাভুক্ত হয়নি।</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>


                            <div class="cd-empty" id="cdEmpty" hidden>
                                <span class="cd-empty-ico"><i class="fa-solid fa-user-slash"></i></span>
                                <h4>কোনো সদস্য পাওয়া যায়নি</h4>
                                <p>অন্য নাম বা পদবি দিয়ে আবার খুঁজে দেখুন।</p>
                                <button type="button" class="cd-btn" id="cdEmptyReset"><i
                                        class="fa-solid fa-rotate-left"></i> ফিল্টার মুছুন</button>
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
                                    @forelse ($documents as $doc)
                                        <li>
                                            <div class="doc-icon"><i
                                                    class="fa-regular {{ $doc->isImage() ? 'fa-file-image text-primary' : 'fa-file-pdf text-danger' }}"></i>
                                            </div>
                                            <a href="{{ route('frontend.committee-documents.download', [$committee, $doc]) }}"
                                                class="doc-link">{{ $doc->title }}
                                                ({{ strtoupper(pathinfo($doc->file_path, PATHINFO_EXTENSION) ?: 'FILE') }})
                                            </a>
                                            <a href="{{ route('frontend.committee-documents.download', [$committee, $doc]) }}"
                                                aria-label="{{ $doc->title }}"><i
                                                    class="fa-solid fa-download doc-dl"></i></a>
                                        </li>
                                    @empty
                                        <li class="px-3 py-3 text-muted small">কোনো ডকুমেন্ট সংযুক্ত করা হয়নি।</li>
                                    @endforelse
                                </ul>
                            </div>
                        </div>


                        <div class="cd-side-card">
                            <div class="side-card-header">
                                <h3><i class="fa-solid fa-phone-volume text-primary"></i> যোগাযোগের তথ্য</h3>
                            </div>
                            <div class="side-card-body p-0">
                                <ul class="contact-info-list">
                                    @if (!empty($contact['address']))
                                        <li>
                                            <i class="fa-solid fa-location-dot text-primary"></i>
                                            <div>
                                                <strong>কেন্দ্রীয় কার্যালয়</strong>
                                                <span>{{ $contact['address'] }}</span>
                                            </div>
                                        </li>
                                    @endif
                                    @if (!empty($contact['phone']))
                                        <li>
                                            <i class="fa-solid fa-phone text-primary"></i>
                                            <div>
                                                <strong>ফোন</strong>
                                                <a
                                                    href="tel:{{ preg_replace('/[^+\d]/', '', $contact['phone']) }}">{{ $contact['phone'] }}</a>
                                            </div>
                                        </li>
                                    @endif
                                    @if (!empty($contact['email']))
                                        <li>
                                            <i class="fa-regular fa-envelope text-primary"></i>
                                            <div>
                                                <strong>ইমেইল</strong>
                                                <a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a>
                                            </div>
                                        </li>
                                    @endif
                                    @if (!empty($contact['website']))
                                        <li>
                                            <i class="fa-solid fa-globe text-primary"></i>
                                            <div>
                                                <strong>ওয়েবসাইট</strong>
                                                <a href="{{ str_starts_with($contact['website'], 'http') ? $contact['website'] : 'https://' . $contact['website'] }}"
                                                    target="_blank" rel="noopener">{{ $contact['website'] }}</a>
                                            </div>
                                        </li>
                                    @endif
                                    @if (empty($contact['address']) && empty($contact['phone']) && empty($contact['email']) && empty($contact['website']))
                                        <li class="px-3 py-3 text-muted small">যোগাযোগের তথ্য যুক্ত করা হয়নি।</li>
                                    @endif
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
                    <button type="button" class="btn-close btn-close-white cd-modal-close" data-bs-dismiss="modal"
                        aria-label="বন্ধ করুন"></button>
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
                    <a class="cd-btn is-solid" id="cdmCall" href="#"><i class="fa-solid fa-phone"></i> কল
                        করুন</a>
                    <button type="button" class="cd-btn" id="cdmCopy"><i class="fa-regular fa-copy"></i> নম্বর
                        কপি</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/frontend/sko/js/committee-details.js') }}" defer></script>
@endpush

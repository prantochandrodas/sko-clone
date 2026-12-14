@extends('layouts.sko')

@section('title', ui('সদস্য যাচাই') . ' - SKO')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/verify-member.css') }}">
    <style>
        /* QR ট্যাব না থাকলে তবেই ২ কলাম */
        .vm-tabs:not(:has([data-target="byQr"])) {
            grid-template-columns: repeat(2, 1fr);
        }

        #resultEmpty[hidden],
        #resultView[hidden],
        #rvBody[hidden],
        #resHelp[hidden],
        #resultActions [hidden] {
            display: none !important;
        }

        .result-card[data-state="invalid"] .rv-head,
        .result-card[data-state="inactive"] .rv-head {
            background: #fef2f2;
        }

        .result-card[data-state="invalid"] .rv-icon,
        .result-card[data-state="inactive"] .rv-icon {
            color: #dc2626;
        }

        .verification-tips ul {
            list-style: none;
            padding-left: 0;
            margin: 0;
        }

        .verification-tips li {
            display: flex;
            align-items: flex-start;
            gap: .6rem;
            padding-left: 0 !important;
        }

        .verification-tips li::before {
            content: none !important;
        }

        .verification-tips li>i {
            flex-shrink: 0;
            margin-top: .3rem;
            color: #16a34a;
        }
    </style>
@endpush

@section('content')
    <main class="vm-page">

        <section class="about-hero">
            <img class="about-hero-bg"
                src="{{ $verifyMemberBanner?->banner_image ? asset($verifyMemberBanner->banner_image) : asset('assets/frontend/sko/assets/images/hero-banner.jpg') }}"
                alt="" width="1920" height="500" fetchpriority="high" decoding="async"
                onerror="this.style.display='none'">
            <div class="container px-lg-4">
                <nav aria-label="{{ ui('Breadcrumb') }}">
                    <ol class="breadcrumb about-breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i>
                                {{ ui('হোম') }}</a></li>
                        <li class="breadcrumb-item"><a href="#">{{ ui('সদস্য') }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">
                            {{ $verifyMemberBanner?->localized('title') ?: ui('সদস্য যাচাই') }}</li>
                    </ol>
                </nav>
                <h1 class="hero-title">
                    {{ $verifyMemberBanner?->localized('title') ?: ui('সদস্য যাচাই') }}
                    @if ($verifyMemberBanner && app()->getLocale() !== 'en')
                        <span>({{ $verifyMemberBanner->title_en }})</span>
                    @elseif (!$verifyMemberBanner)
                        <span>({{ ui('Member Verification') }})</span>
                    @endif
                </h1>
                <p class="hero-subtitle">
                    {{ $verifyMemberBanner?->localized('subtitle') ?: ui('SKO এবং এর সহযোগী সংগঠনের নিবন্ধিত সদস্যদের তথ্য যাচাই করুন') }}
                </p>
            </div>
        </section>

        <section class="vm-main">
            <div class="container">
                <div class="row g-4 align-items-start">

                    <div class="col-xl-4 col-lg-5 search-col">
                        <div class="vm-card search-card">
                            <div class="card-header-title">
                                <i class="fa-solid fa-magnifying-glass text-primary"></i> {{ ui('সদস্য যাচাই করুন') }}
                            </div>

                            <div class="vm-tabs" role="tablist" aria-label="{{ ui('যাচাইয়ের পদ্ধতি') }}">
                                <button type="button" class="vm-tab active" role="tab" aria-selected="true"
                                    aria-controls="byId" data-target="byId">
                                    <i class="fa-regular fa-id-card"></i><span>{{ ui('সদস্য নম্বর') }}</span>
                                </button>
                                <button type="button" class="vm-tab" role="tab" aria-selected="false"
                                    aria-controls="byNid" data-target="byNid">
                                    <i class="fa-regular fa-address-card"></i><span>{{ ui('NID নম্বর') }}</span>
                                </button>
                                {{-- QR স্ক্যান আপাতত বন্ধ
                                <button type="button" class="vm-tab" role="tab" aria-selected="false"
                                    aria-controls="byQr" data-target="byQr">
                                    <i class="fa-solid fa-qrcode"></i><span>{{ ui('QR স্ক্যান') }}</span>
                                </button>
                                --}}
                            </div>

                            <div class="tab-content-wrapper">

                                <form class="vm-tab-pane active" id="byId" role="tabpanel" novalidate
                                    autocomplete="off">
                                    <label class="form-label" for="memberIdInput">{{ ui('সদস্য নম্বর') }} <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fa-solid fa-hashtag"></i></span>
                                        <input type="text" class="form-control" id="memberIdInput" maxlength="40"
                                            placeholder="{{ ui('যেমন: SKO-M-000001') }}" autocapitalize="characters"
                                            spellcheck="false" aria-describedby="memberIdInputError">
                                    </div>
                                    <div class="field-error" id="memberIdInputError" role="alert"></div>
                                    <div class="form-hint">{{ ui('সদস্য পরিচয়পত্রে মুদ্রিত নম্বরটি লিখুন') }}</div>
                                    <button type="submit" class="btn btn-primary w-100 btn-verify mt-3" id="btnVerifyId">
                                        <i class="fa-solid fa-magnifying-glass me-2"></i> {{ ui('যাচাই করুন') }}
                                    </button>
                                </form>

                                <form class="vm-tab-pane" id="byNid" role="tabpanel" novalidate autocomplete="off">
                                    <label class="form-label" for="nidInput">{{ ui('NID নম্বর') }} <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fa-regular fa-id-card"></i></span>
                                        <input type="text" class="form-control" id="nidInput"
                                            placeholder="{{ ui('১০, ১৩ বা ১৭ সংখ্যার NID নম্বর') }}" inputmode="numeric"
                                            maxlength="17" aria-describedby="nidInputError">
                                    </div>
                                    <div class="field-error" id="nidInputError" role="alert"></div>
                                    <div class="form-hint">{{ ui('শুধু সংখ্যা লিখুন, কোনো স্পেস বা ড্যাশ ছাড়া') }}</div>
                                    <button type="submit" class="btn btn-primary w-100 btn-verify mt-3"
                                        id="btnVerifyNid">
                                        <i class="fa-solid fa-magnifying-glass me-2"></i> {{ ui('যাচাই করুন') }}
                                    </button>
                                </form>

                                {{-- QR স্ক্যান আপাতত বন্ধ
                                <div class="vm-tab-pane" id="byQr" role="tabpanel">
                                    <div class="qr-viewfinder" id="qrFinder">
                                        <video id="qrVideo" playsinline muted></video>
                                        <div class="qr-idle">
                                            <i class="fa-solid fa-qrcode"></i>
                                            <p>{{ ui('পরিচয়পত্রের QR কোড') }}<br>{{ ui('ফ্রেমের ভেতরে রাখুন') }}</p>
                                        </div>
                                        <div class="qr-frame"><span></span><span></span><span></span><span></span></div>
                                        <div class="qr-line"></div>
                                    </div>
                                    <div class="qr-status" id="qrStatus" role="status">{{ ui('ক্যামেরা বন্ধ আছে') }}
                                    </div>
                                    <div class="qr-actions">
                                        <button type="button" class="btn btn-primary btn-verify" id="btnQrStart">
                                            <i
                                                class="fa-solid fa-camera me-2"></i><span>{{ ui('ক্যামেরা চালু করুন') }}</span>
                                        </button>
                                        <label class="btn btn-outline-primary" for="qrFileInput">
                                            <i class="fa-regular fa-image me-2"></i> {{ ui('ছবি আপলোড করুন') }}
                                        </label>
                                        <input type="file" id="qrFileInput" accept="image/*" hidden>
                                    </div>
                                </div>
                                --}}

                            </div>

                            {{-- যাচাইয়ের বিকল্প উপায় (ডাটাবেস থেকে) --}}
                            @if ($verificationWays->isNotEmpty())
                                <div class="verification-tips">
                                    <h6><i class="fa-regular fa-circle-check text-success me-2"></i>
                                        {{ ui('যাচাইয়ের বিকল্প উপায়') }}
                                    </h6>
                                    <ul>
                                        @foreach ($verificationWays as $way)
                                            <li><i class="{{ $way->icon }}"></i> {{ $way->title }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-xl-8 col-lg-7 result-col">
                        <div class="vm-card result-card" id="resultCard" data-state="active" tabindex="-1"
                            aria-live="polite">

                            <div class="result-empty" id="resultEmpty">
                                <div class="empty-art"><i class="fa-solid fa-shield-halved"></i></div>
                                <h4>{{ ui('যাচাইয়ের জন্য অপেক্ষা করা হচ্ছে') }}</h4>
                                <p>{{ ui('সদস্য নম্বর বা NID দিয়ে যাচাই করুন। সঠিক তথ্য দিলে এখানে সদস্যের বিস্তারিত তথ্য দেখা যাবে।') }}
                                </p>

                                {{-- যাচাইয়ের ধাপ (ডাটাবেস থেকে) --}}
                                @if ($verifySteps->isNotEmpty())
                                    <ul class="empty-steps">
                                        @foreach ($verifySteps as $step)
                                            <li><span>{{ system_number($loop->iteration) }}</span> {{ $step->title }}
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>

                            <div class="result-view" id="resultView" hidden>

                                <div class="rv-head">
                                    <span class="rv-icon"><i class="fa-solid fa-circle-check" id="rvIcon"></i></span>
                                    <div class="rv-text">
                                        <h2 id="rvTitle"></h2>
                                        <p id="rvMsg"></p>
                                    </div>
                                    <span class="badge-verified" id="rvBadge"></span>
                                </div>

                                <div class="rv-body" id="rvBody">

                                    <div class="id-card">

                                        <img class="id-watermark" src="{{ $systemBranding['logo_url'] }}" alt=""
                                            aria-hidden="true">

                                        <div class="id-side">
                                            <div class="id-photo-box">
                                                <div class="id-photo">
                                                    <i class="fa-regular fa-user"></i>
                                                    <img alt="{{ ui('সদস্যের ছবি') }}" id="resPhoto" hidden
                                                        onerror="this.hidden=true">
                                                </div>
                                                <span class="id-status" id="resStatusPill">
                                                    <i class="fa-solid fa-circle-check"></i> <span
                                                        id="resStatusPillText"></span>
                                                </span>
                                            </div>

                                            {{-- <div class="id-qr">
                                                <div class="id-qr-frame">
                                                    <div class="id-qr-code" id="resQr"></div>
                                                    <img class="id-qr-logo" src="{{ $systemBranding['logo_url'] }}"
                                                        alt="">
                                                </div>
                                                <small>{{ ui('স্ক্যান করে যাচাই করুন') }}</small>
                                            </div> --}}
                                        </div>

                                        <div class="id-main">
                                            <div class="org-header">
                                                <div class="org-logo"><img src="{{ $systemBranding['logo_url'] }}"
                                                        alt="SKO"></div>
                                                <div>
                                                    <h5 id="resOrg"></h5>
                                                    <p>{{ ui('শিক্ষক কর্মচারী ঐক্য জোট (SKO)-এর সহযোগী সংগঠন') }}</p>
                                                </div>
                                            </div>

                                            <div class="info-grid">
                                                <div class="info-cell wide is-name">
                                                    <span class="ic"><i class="fa-regular fa-user"></i></span>
                                                    <div><small class="cell-label">{{ ui('নাম') }}</small><strong
                                                            id="resName"></strong></div>
                                                </div>
                                                <div class="info-cell">
                                                    <span class="ic"><i class="fa-solid fa-user-tie"></i></span>
                                                    <div><small class="cell-label">{{ ui('পিতার নাম') }}</small><strong
                                                            id="resFather"></strong></div>
                                                </div>
                                                <div class="info-cell">
                                                    <span class="ic"><i class="fa-solid fa-person-dress"></i></span>
                                                    <div><small class="cell-label">{{ ui('মাতার নাম') }}</small><strong
                                                            id="resMother"></strong></div>
                                                </div>
                                                <div class="info-cell wide">
                                                    <span class="ic"><i class="fa-solid fa-school"></i></span>
                                                    <div><small
                                                            class="cell-label">{{ ui('শিক্ষা প্রতিষ্ঠান') }}</small><strong
                                                            id="resSchool"></strong></div>
                                                </div>
                                                <div class="info-cell">
                                                    <span class="ic"><i class="fa-solid fa-briefcase"></i></span>
                                                    <div><small class="cell-label">{{ ui('পদবী') }}</small><strong
                                                            id="resDesignation"></strong></div>
                                                </div>
                                                {{-- <div class="info-cell">
                                                    <span class="ic"><i class="fa-solid fa-hashtag"></i></span>
                                                    <div><small
                                                            class="cell-label">{{ ui('ইনডেক্স নম্বর') }}</small><strong
                                                            id="resIndex"></strong></div>
                                                </div>
                                                <div class="info-cell wide">
                                                    <span class="ic"><i class="fa-solid fa-sitemap"></i></span>
                                                    <div><small
                                                            class="cell-label">{{ ui('সাংগঠনিক পদবী') }}</small><strong
                                                            id="resOrgPos"></strong></div>
                                                </div> --}}
                                                <div class="info-cell wide is-id">
                                                    <span class="ic"><i class="fa-regular fa-id-badge"></i></span>
                                                    <div><small class="cell-label">{{ ui('সদস্য নম্বর') }}</small><strong
                                                            id="resMemberId"></strong></div>
                                                    <button type="button" class="cell-copy" id="btnCopyId"
                                                        aria-label="{{ ui('সদস্য নম্বর কপি করুন') }}">
                                                        <i class="fa-regular fa-copy"></i>
                                                    </button>
                                                </div>
                                                <div class="info-cell">
                                                    <span class="ic"><i
                                                            class="fa-regular fa-calendar-check"></i></span>
                                                    <div>
                                                        <small class="cell-label">{{ ui('সদস্যপদের মেয়াদ') }}</small>
                                                        <strong id="resValidity"></strong>
                                                        <span class="cell-note" id="resValidityNote"></span>
                                                    </div>
                                                </div>
                                                <div class="info-cell">
                                                    <span class="ic"><i class="fa-solid fa-circle-check"></i></span>
                                                    <div><small
                                                            class="cell-label">{{ ui('সদস্যের অবস্থা') }}</small><strong
                                                            class="badge-status" id="resStatus"></strong></div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="id-footer">
                                            <div class="id-footer-text">
                                                <i class="fa-solid fa-shield-halved"></i>
                                                <span>{{ ui('SKO ডিজিটাল ভেরিফিকেশন') }}<br>{{ ui('যাচাইয়ের সময়:') }}
                                                    <strong id="resVerifiedAt"></strong></span>
                                            </div>
                                            <img class="id-seal"
                                                src="{{ asset('assets/frontend/sko/assets/images/seal.png') }}"
                                                alt="{{ ui('SKO সিল') }}" onerror="this.hidden=true">
                                        </div>
                                    </div>

                                    <div class="result-actions" id="resultActions">
                                        <button type="button" class="btn btn-primary" id="btnDownload"
                                            data-show="active">
                                            <i class="fa-solid fa-download me-2"></i> {{ ui('পরিচয়পত্র ডাউনলোড (PDF)') }}
                                        </button>
                                        <button type="button" class="btn btn-outline-primary" id="btnPrint"
                                            data-show="active">
                                            <i class="fa-solid fa-print me-2"></i> {{ ui('পরিচয়পত্র প্রিন্ট') }}
                                        </button>
                                        <a href="#" id="btnProfile" target="_blank"
                                            class="btn btn-outline-primary" data-show="active">
                                            <i class="fa-regular fa-user me-2"></i> {{ ui('সম্পূর্ণ প্রোফাইল দেখুন') }}
                                        </a>
                                        <button type="button" class="btn btn-outline-primary" id="btnShare"
                                            data-show="active">
                                            <i class="fa-solid fa-share-nodes me-2"></i> {{ ui('শেয়ার করুন') }}
                                        </button>
                                        <a href="{{ route('frontend.member-services') }}#renew" class="btn btn-warning"
                                            data-show="expired" hidden>
                                            <i class="fa-solid fa-rotate me-2"></i> {{ ui('সদস্যপদ নবায়ন করুন') }}
                                        </a>
                                    </div>
                                </div>

                                <div class="result-help" id="resHelp" hidden>
                                    <i class="fa-solid fa-circle-info"></i>
                                    <span>{{ ui('প্রদত্ত তথ্য আবার মিলিয়ে দেখুন। সমস্যা থাকলে') }} <a
                                            href="mailto:info@sko.org.bd">info@sko.org.bd</a>
                                        {{ ui('ঠিকানায় যোগাযোগ করুন।') }}</span>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                {{-- সদস্য যাচাই কেন গুরুত্বপূর্ণ (ডাটাবেস থেকে) --}}
                @if ($verificationImportances->isNotEmpty())
                    <div class="vm-info-bar mt-4">
                        <div class="info-icon"><i class="fa-solid fa-circle-info"></i></div>
                        <div class="info-title">{{ ui('সদস্য যাচাই কেন গুরুত্বপূর্ণ?') }}</div>
                        <div class="info-items">
                            @foreach ($verificationImportances as $point)
                                <div class="info-item">
                                    <i class="{{ $point->icon }}" style="color: {{ $point->color_hex }}"></i>
                                    <span>{{ $point->title }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>
    </main>
@endsection

@push('scripts')
    <script>
        window.verifyMemberConfig = {
            url: {{ \Illuminate\Support\Js::from(route('frontend.verify-member.check')) }},
            printUrl: {{ \Illuminate\Support\Js::from(route('frontend.verify-member.print')) }},
            token: {{ \Illuminate\Support\Js::from(csrf_token()) }},
            text: {
                required: {{ \Illuminate\Support\Js::from(ui('এই ঘরটি পূরণ করুন')) }},
                tooMany: {{ \Illuminate\Support\Js::from(ui('অনেকবার চেষ্টা করেছেন, এক মিনিট পরে আবার চেষ্টা করুন')) }},
                failed: {{ \Illuminate\Support\Js::from(ui('যাচাই করা যায়নি, আবার চেষ্টা করুন')) }},
                success: {{ \Illuminate\Support\Js::from(ui('সদস্য যাচাই সফল হয়েছে')) }},
                inactive: {{ \Illuminate\Support\Js::from(ui('সদস্যপদ সক্রিয় নয়')) }},
                notFound: {{ \Illuminate\Support\Js::from(ui('সদস্য পাওয়া যায়নি')) }},
                verified: {{ \Illuminate\Support\Js::from(ui('যাচাইকৃত')) }},
                unverified: {{ \Illuminate\Support\Js::from(ui('যাচাই হয়নি')) }},
                approved: {{ \Illuminate\Support\Js::from(ui('অনুমোদিত সদস্য')) }}
            }
        };
    </script>
    {{-- <script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.js" defer></script> --}}
    <script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.js" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const config = window.verifyMemberConfig;
            const $ = (id) => document.getElementById(id);

            const card = $('resultCard');
            const tabs = document.querySelectorAll('.vm-tab');
            const panes = document.querySelectorAll('.vm-tab-pane');

            // ট্যাব পরিবর্তন
            tabs.forEach(function(tab) {
                tab.addEventListener('click', function() {
                    tabs.forEach(function(t) {
                        t.classList.toggle('active', t === tab);
                        t.setAttribute('aria-selected', t === tab ? 'true' : 'false');
                    });
                    panes.forEach(function(p) {
                        p.classList.toggle('active', p.id === tab.dataset.target);
                    });
                });
            });

            function bindForm(formId, inputId, type) {
                const form = $(formId);
                const input = $(inputId);
                const error = $(inputId + 'Error');
                const button = form.querySelector('button[type="submit"]');

                form.addEventListener('submit', async function(e) {
                    e.preventDefault();
                    error.textContent = '';

                    const value = input.value.trim();
                    if (!value) {
                        error.textContent = config.text.required;
                        input.focus();
                        return;
                    }

                    button.disabled = true;

                    try {
                        const response = await fetch(config.url, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': config.token
                            },
                            body: JSON.stringify({
                                type: type,
                                value: value
                            })
                        });

                        const data = await response.json().catch(() => ({}));

                        if (response.status === 422) {
                            error.textContent = data.errors?.value?.[0] || data.message;
                        } else if (response.status === 429) {
                            error.textContent = config.text.tooMany;
                        } else if (!response.ok) {
                            error.textContent = config.text.failed;
                        } else {
                            render(data);
                        }
                    } catch (err) {
                        error.textContent = config.text.failed;
                    } finally {
                        button.disabled = false;
                    }
                });
            }

            function setText(id, value) {
                $(id).textContent = value || '—';
            }

            function render(data) {
                const state = !data.found ? 'invalid' : (data.active ? 'active' : 'inactive');
                const ok = state === 'active';

                $('resultEmpty').hidden = true;
                $('resultView').hidden = false;
                $('rvBody').hidden = !data.found;
                $('resHelp').hidden = ok;
                card.dataset.state = state;

                $('rvIcon').className = 'fa-solid ' + (ok ? 'fa-circle-check' : 'fa-circle-xmark');
                $('rvTitle').textContent = ok ? config.text.success : (data.found ? config.text.inactive : config
                    .text.notFound);
                $('rvMsg').textContent = data.found ? '' : data.message;
                $('rvBadge').textContent = ok ? config.text.verified : config.text.unverified;

                document.querySelectorAll('#resultActions [data-show]').forEach(function(el) {
                    el.hidden = !(ok && el.dataset.show === 'active');
                });

                if (data.found) {
                    fillCard(data);
                }

                card.focus({
                    preventScroll: true
                });
                card.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }

            function fillCard(data) {
                const m = data.member;

                setText('resOrg', m.organization);
                setText('resName', m.name);
                setText('resFather', m.father_name);
                setText('resMother', m.mother_name);
                setText('resSchool', m.school);
                setText('resDesignation', m.designation);
                // setText('resIndex', m.index_number);
                // setText('resOrgPos', m.org_post);
                setText('resMemberId', m.member_code);
                $('btnProfile').href =
                    {{ \Illuminate\Support\Js::from(route('frontend.verify-member.profile', 'CODE')) }}.replace(
                        'CODE', encodeURIComponent(m.member_code));
                setText('resValidity', null); // members টেবিলে মেয়াদের কলাম নেই
                setText('resStatus', m.status);
                setText('resVerifiedAt', data.verified_at);
                $('resValidityNote').textContent = '';
                $('resStatusPillText').textContent = data.active ? config.text.approved : m.status;

                const photo = $('resPhoto');
                photo.hidden = !m.photo;
                if (m.photo) {
                    photo.src = m.photo;
                } else {
                    photo.removeAttribute('src');
                }

                // কার্ডের QR: ফোনের ক্যামেরায় স্ক্যান করলে এই পাতা খুলবে
                if (window.qrcode) {
                    const qr = qrcode(0, 'M');
                    qr.addData(shareUrl());
                    qr.make();
                    $('resQr').innerHTML = qr.createSvgTag({
                        scalable: true
                    });
                }
            }

            function shareUrl() {
                return location.origin + location.pathname + '?code=' + encodeURIComponent($('resMemberId')
                    .textContent);
            }

            $('btnCopyId').addEventListener('click', function() {
                navigator.clipboard?.writeText($('resMemberId').textContent);
            });

            function openPrintPage() {
                const code = $('resMemberId').textContent;
                window.open(config.printUrl + '?code=' + encodeURIComponent(code), '_blank');
            }

            $('btnPrint').addEventListener('click', openPrintPage);
            // PDF সরাসরি ডাউনলোড হবে
            $('btnDownload').addEventListener('click', function() {
                const code = $('resMemberId').textContent;
                window.location.href =
                    {{ \Illuminate\Support\Js::from(route('frontend.verify-member.pdf')) }} +
                    '?code=' + encodeURIComponent(code);
            });

            $('btnShare').addEventListener('click', function() {
                if (navigator.share) {
                    navigator.share({
                        url: shareUrl()
                    }).catch(() => {});
                } else {
                    navigator.clipboard?.writeText(shareUrl());
                }
            });

            // QR স্ক্যান: blade এ QR অংশ comment থাকলে এই কোড চলবে না
            if ($('btnQrStart')) {
                const video = $('qrVideo');
                const status = $('qrStatus');
                const idle = document.querySelector('#qrFinder .qr-idle');
                const canvas = document.createElement('canvas');
                let stream = null;

                function stopCamera() {
                    stream?.getTracks().forEach((track) => track.stop());
                    stream = null;
                    video.srcObject = null;
                    idle.style.display = '';
                }

                function decode(source, width, height) {
                    if (!window.jsQR || !width || !height) return null;
                    canvas.width = width;
                    canvas.height = height;
                    const ctx = canvas.getContext('2d', {
                        willReadFrequently: true
                    });
                    ctx.drawImage(source, 0, 0, width, height);
                    return jsQR(ctx.getImageData(0, 0, width, height).data, width, height)?.data || null;
                }

                // QR এ লিংক বা শুধু সদস্য নম্বর, দুটোই চলবে
                function useResult(text) {
                    let code = text;
                    try {
                        code = new URL(text).searchParams.get('code') || text;
                    } catch (e) {}

                    stopCamera();
                    status.textContent = code;
                    $('memberIdInput').value = code;
                    $('byId').requestSubmit();
                }

                function scan() {
                    if (!stream) return;
                    const text = decode(video, video.videoWidth, video.videoHeight);
                    if (text) {
                        useResult(text);
                    } else {
                        requestAnimationFrame(scan);
                    }
                }

                $('btnQrStart').addEventListener('click', async function() {
                    if (stream) {
                        stopCamera();
                        return;
                    }
                    try {
                        stream = await navigator.mediaDevices.getUserMedia({
                            video: {
                                facingMode: 'environment'
                            }
                        });
                        video.srcObject = stream;
                        await video.play();
                        idle.style.display = 'none';
                        status.textContent = '';
                        scan();
                    } catch (e) {
                        stopCamera();
                        status.textContent = config.text.failed;
                    }
                });

                $('qrFileInput').addEventListener('change', function() {
                    const file = this.files[0];
                    if (!file) return;
                    const image = new Image();
                    image.onload = function() {
                        const text = decode(image, image.naturalWidth, image.naturalHeight);
                        URL.revokeObjectURL(image.src);
                        if (text) {
                            useResult(text);
                        } else {
                            status.textContent = config.text.failed;
                        }
                    };
                    image.src = URL.createObjectURL(file);
                    this.value = '';
                });

                // অন্য ট্যাবে গেলে ক্যামেরা বন্ধ
                tabs.forEach((tab) => tab.addEventListener('click', () => {
                    if (tab.dataset.target !== 'byQr') stopCamera();
                }));
            }

            bindForm('byId', 'memberIdInput', 'member_code');
            bindForm('byNid', 'nidInput', 'nid');

            // ?code= সহ লিংক খুললে নিজে থেকেই যাচাই হবে
            const code = new URLSearchParams(location.search).get('code');
            if (code) {
                $('memberIdInput').value = code;
                $('byId').requestSubmit();
            }
        });
    </script>
@endpush

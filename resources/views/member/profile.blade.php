@extends('layouts.member')

@section('title', ui('আমার প্রোফাইল'))
@section('breadcrumb', ui('আমার প্রোফাইল'))
@section('data_page', 'profile')

@php
    $avatarUrl = $member->photo_path
        ? asset($member->photo_path)
        : asset('assets/member/assets/images/member-avatar.jpg');
    $memberTypes = app(\App\Helpers\MembershipTypes::class)->all();
@endphp

@section('content')
    <section class="pf-hero" aria-labelledby="pfTitle">
        <div class="pf-title">
            <span class="pf-title__icon" aria-hidden="true"><i class="fa-regular fa-user"></i></span>
            <div>
                <h1 id="pfTitle">{{ ui('আমার প্রোফাইল') }} <span lang="en">({{ ui('My member profile') }})</span></h1>
                <p>{{ ui('আপনার ব্যক্তিগত, পেশাগত ও সাংগঠনিক তথ্য দেখুন ও হালনাগাদ করুন।') }}</p>
            </div>
        </div>
        <div class="pf-score" id="pfScore" role="group" aria-label="{{ ui('প্রোফাইল সম্পূর্ণতা') }}">
            <div class="pf-ring" style="--pct:{{ $completeness }}">
                <svg viewBox="0 0 64 64" aria-hidden="true" focusable="false">
                    <defs>
                        <linearGradient id="pfGrad" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0" stop-color="#2a82dc" />
                            <stop offset="1" stop-color="#1f9d4c" />
                        </linearGradient>
                    </defs>
                    <circle class="pf-ring__track" cx="32" cy="32" r="27" />
                    <circle class="pf-ring__bar" cx="32" cy="32" r="27" pathLength="100" />
                </svg>
                <strong>{{ system_number($completeness) }}%</strong>
            </div>
            <div class="pf-score__text">
                <b>{{ ui('প্রোফাইল সম্পূর্ণতার হার') }}</b>
                <p><i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                    {{ $completeness >= 100 ? ui('আপনার প্রোফাইলের প্রয়োজনীয় সকল তথ্য সম্পূর্ণ হয়েছে।') : ui('সকল তথ্য সম্পূর্ণ করতে প্রোফাইল সম্পাদনা করুন।') }}
                </p>
            </div>
        </div>
    </section>

    <div class="pf-layout">
        <div class="pf-side">
            <section class="pf-card pf-me" aria-labelledby="pfName">
                <div class="pf-me__banner" aria-hidden="true"></div>
                <div class="pf-me__head">
                    <div class="pf-me__photo">
                        <img src="{{ $avatarUrl }}" alt="{{ $member->displayName() }}" width="128" height="128">
                        <a class="pf-cam" href="{{ route('member.edit-profile') }}"
                            aria-label="{{ ui('প্রোফাইল ছবি পরিবর্তন') }}">
                            <i class="fa-solid fa-camera" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div class="pf-me__who">
                        <h2 id="pfName">{{ $member->displayName() }}</h2>
                        <p class="pf-id">
                            <span>{{ ui('সদস্য আইডি:') }} <b>{{ $member->member_code }}</b></span>
                            <button type="button" class="pf-copy" data-pf-copy="{{ $member->member_code }}"
                                aria-label="{{ ui('Copy') }}">
                                <i class="fa-regular fa-copy" aria-hidden="true"></i>
                            </button>
                        </p>
                        <p class="pf-status">
                            <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                            <span>{{ ui(ucfirst($member->status)) }}</span>
                        </p>
                    </div>
                </div>
                <ul class="pf-facts">
                    <li><i class="fa-regular fa-user" aria-hidden="true"></i><span>{{ ui('Designation') }}</span><b>{{ $member->designation?->displayName() ?? '—' }}</b></li>
                    <li><i class="fa-regular fa-building" aria-hidden="true"></i><span>{{ ui('Institution') }}</span><b>{{ $member->institution ?: ($member->workplace ?: '—') }}</b></li>
                    <li><i class="fa-solid fa-sitemap" aria-hidden="true"></i><span>{{ ui('Organization') }}</span><b>{{ $member->organizationNames() ?: '—' }}</b></li>
                    <li><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span>{{ ui('Division') }}</span><b>{{ $member->division?->displayName() ?? '—' }}</b></li>
                    <li><i class="fa-solid fa-map-location-dot" aria-hidden="true"></i><span>{{ ui('District') }}</span><b>{{ $member->district?->displayName() ?? '—' }}</b></li>
                    <li><i class="fa-solid fa-users" aria-hidden="true"></i><span>{{ ui('Upazila') }}</span><b>{{ $member->upazila?->displayName() ?? ($member->metropolitan?->displayName() ?? '—') }}</b></li>
                </ul>
                <div class="pf-me__actions">
                    <a class="pf-btn pf-btn--primary" href="{{ route('member.edit-profile') }}">
                        <i class="fa-solid fa-pen" aria-hidden="true"></i> {{ ui('প্রোফাইল সম্পাদনা') }}
                    </a>
                    <a class="pf-btn pf-btn--outline" href="{{ route('member.id-card') }}">
                        <i class="fa-solid fa-qrcode" aria-hidden="true"></i> {{ ui('ডিজিটাল পরিচয়পত্র') }}
                    </a>
                </div>
            </section>

            <section class="pf-card pf-member" aria-labelledby="pfMemberTitle">
                <header class="pf-card__head">
                    <h2 id="pfMemberTitle"><i class="fa-regular fa-calendar-check" aria-hidden="true"></i> {{ ui('সদস্যপদের অবস্থা') }}</h2>
                </header>
                <div class="pf-member__body">
                    <dl class="pf-member__list">
                        <div>
                            <dt><i class="fa-regular fa-id-badge" aria-hidden="true"></i> {{ ui('সদস্যপদের ধরন') }}</dt>
                            <dd>{{ membership_type_name($primaryApplication?->member_type ?? $member->member_type) ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt><i class="fa-solid fa-hashtag" aria-hidden="true"></i> {{ ui('সদস্যপদ নম্বর') }}</dt>
                            <dd>{{ $member->member_code }}</dd>
                        </div>
                        <div>
                            <dt><i class="fa-regular fa-calendar-plus" aria-hidden="true"></i> {{ ui('মেয়াদ শুরু') }}</dt>
                            <dd>{{ $primaryApplication?->starts_at ? system_date($primaryApplication->starts_at) : system_date($member->created_at) }}</dd>
                        </div>
                        <div>
                            <dt><i class="fa-regular fa-calendar-xmark" aria-hidden="true"></i> {{ ui('মেয়াদ শেষ') }}</dt>
                            <dd>{{ $primaryApplication?->expires_at ? system_date($primaryApplication->expires_at) : '—' }}</dd>
                        </div>
                    </dl>
                    <a class="pf-btn pf-btn--green" href="{{ route('member.renewal') }}">
                        <i class="fa-solid fa-rotate" aria-hidden="true"></i> {{ ui('সদস্যপদ নবায়ন করুন') }}
                    </a>
                </div>
            </section>
        </div>

        <div class="pf-main">
            <div class="pf-tabs" id="pfTabs" role="group" aria-label="{{ ui('Profile sections') }}">
                <button type="button" data-pf-tab="personal" aria-pressed="true"><i class="fa-regular fa-user" aria-hidden="true"></i><span>{{ ui('Personal information') }}</span></button>
                <button type="button" data-pf-tab="professional" aria-pressed="false"><i class="fa-solid fa-briefcase" aria-hidden="true"></i><span>{{ ui('Education and profession') }}</span></button>
                <button type="button" data-pf-tab="organization" aria-pressed="false"><i class="fa-solid fa-sitemap" aria-hidden="true"></i><span>{{ ui('Organization & membership') }}</span></button>
                <button type="button" data-pf-tab="education" aria-pressed="false"><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span>{{ ui('Present & permanent address') }}</span></button>
                <a href="#documents" data-pf-jump="documents"><i class="fa-regular fa-file-lines" aria-hidden="true"></i><span>{{ ui('Documents') }}</span></a>
            </div>

            <div class="pf-panes" id="pfPanes">
                <section class="pf-card pf-pane" data-pf-pane="personal" aria-labelledby="h-personal">
                    <header class="pf-card__head">
                        <h2 id="h-personal"><i class="fa-regular fa-user" aria-hidden="true"></i> {{ ui('Personal information') }}</h2>
                        <a class="pf-btn pf-btn--sm pf-btn--primary" href="{{ route('member.edit-profile') }}">
                            <i class="fa-solid fa-pen" aria-hidden="true"></i> {{ ui('Edit') }}
                        </a>
                    </header>
                    <div class="pf-cols">
                        <dl class="pf-info">
                            <div><dt>{{ ui('Name (Bangla)') }}</dt><dd>{{ $member->name_bn ?: '—' }}</dd></div>
                            <div><dt>{{ ui('Name (English)') }}</dt><dd lang="en">{{ $member->name_en ?: '—' }}</dd></div>
                            <div><dt>{{ ui('Father name') }}</dt><dd>{{ $member->father_name ?: '—' }}</dd></div>
                            <div><dt>{{ ui('Mother name') }}</dt><dd>{{ $member->mother_name ?: '—' }}</dd></div>
                            <div><dt>{{ ui('Birth date') }}</dt><dd>{{ $member->birth_date ? system_date($member->birth_date) : '—' }}</dd></div>
                            <div><dt>{{ ui('Gender') }}</dt><dd>{{ $member->gender ? ui(ucfirst($member->gender)) : '—' }}</dd></div>
                        </dl>
                        <dl class="pf-info">
                            <div><dt>{{ ui('National ID') }}</dt><dd>{{ $member->nid ?: '—' }}</dd></div>
                            <div>
                                <dt>{{ ui('Phone') }}</dt>
                                <dd>
                                    <span class="pf-val">{{ $member->phone ?: '—' }}</span>
                                    @if ($member->phone)
                                        <button type="button" class="pf-icon" data-pf-copy="{{ $member->phone }}" aria-label="{{ ui('Copy') }}"><i class="fa-regular fa-copy" aria-hidden="true"></i></button>
                                    @endif
                                </dd>
                            </div>
                            <div><dt>{{ ui('WhatsApp number') }}</dt><dd>{{ $member->whatsapp ?: '—' }}</dd></div>
                            <div>
                                <dt>{{ ui('Email') }}</dt>
                                <dd>
                                    <span class="pf-val">{{ $member->email ?: ($member->user?->email ?? '—') }}</span>
                                </dd>
                            </div>
                            <div><dt>{{ ui('Blood group') }}</dt><dd><span class="pf-blood">{{ $member->blood_group ?: '—' }}</span></dd></div>
                        </dl>
                    </div>
                </section>

                <section class="pf-card pf-pane" data-pf-pane="professional" aria-labelledby="h-professional">
                    <header class="pf-card__head">
                        <h2 id="h-professional"><i class="fa-solid fa-briefcase" aria-hidden="true"></i> {{ ui('Education and profession') }}</h2>
                    </header>
                    <div class="pf-cols">
                        <dl class="pf-info">
                            <div><dt>{{ ui('Highest qualification') }}</dt><dd>{{ $member->qualification ?: '—' }}</dd></div>
                            <div><dt>{{ ui('Profession') }}</dt><dd>{{ $member->profession?->displayName() ?? '—' }}</dd></div>
                            <div><dt>{{ ui('Designation') }}</dt><dd>{{ $member->designation?->displayName() ?? '—' }}</dd></div>
                            <div><dt>{{ ui('Employment status') }}</dt><dd>{{ $member->job_status ? ui(ucfirst($member->job_status)) : '—' }}</dd></div>
                        </dl>
                        <dl class="pf-info">
                            <div><dt>{{ ui('Institution') }}</dt><dd>{{ $member->institution ?: '—' }}</dd></div>
                            <div><dt>{{ ui('Workplace') }}</dt><dd>{{ $member->workplace ?: '—' }}</dd></div>
                            <div><dt>{{ ui('Work Experience') }}</dt><dd>{{ $member->work_experience ?: '—' }}</dd></div>
                            <div><dt>{{ ui('Index number') }}</dt><dd>{{ $member->index_number ?: '—' }}</dd></div>
                        </dl>
                    </div>
                </section>

                <section class="pf-card pf-pane" data-pf-pane="organization" aria-labelledby="h-organization">
                    <header class="pf-card__head">
                        <h2 id="h-organization"><i class="fa-solid fa-sitemap" aria-hidden="true"></i> {{ ui('Organization & membership') }}</h2>
                    </header>
                    <div class="pf-cols">
                        <dl class="pf-info">
                            <div><dt>{{ ui('Organization & membership') }}</dt><dd>{{ $member->membershipSummary() ?: '—' }}</dd></div>
                            <div><dt>{{ ui('Current organizational position') }}</dt><dd>{{ $member->current_organizational_post ?: '—' }}</dd></div>
                        </dl>
                        <dl class="pf-info">
                            <div><dt>{{ ui('Previous organizational position') }}</dt><dd>{{ $member->previous_organizational_post ?: '—' }}</dd></div>
                            <div><dt>{{ ui('Registration date') }}</dt><dd>{{ system_datetime($member->created_at) }}</dd></div>
                        </dl>
                    </div>
                </section>

                <section class="pf-card pf-pane" data-pf-pane="education" aria-labelledby="h-education">
                    <header class="pf-card__head">
                        <h2 id="h-education"><i class="fa-solid fa-location-dot" aria-hidden="true"></i> {{ ui('Present & permanent address') }}</h2>
                    </header>
                    <div class="pf-cols">
                        <dl class="pf-info">
                            <div><dt>{{ ui('Present address') }}</dt><dd>{{ $member->address ?: '—' }}</dd></div>
                            <div><dt>{{ ui('Division') }} / {{ ui('District') }}</dt><dd>{{ implode(', ', array_filter([$member->upazila?->displayName() ?: $member->metropolitan?->displayName(), $member->district?->displayName(), $member->division?->displayName()])) ?: '—' }}</dd></div>
                            <div><dt>{{ ui('Ward / village') }}</dt><dd>{{ $member->present_village ?: '—' }}</dd></div>
                            <div><dt>{{ ui('Post office') }}</dt><dd>{{ $member->present_post_office ?: '—' }}</dd></div>
                        </dl>
                        <dl class="pf-info">
                            <div><dt>{{ ui('Permanent address') }}</dt><dd>{{ $member->permanent_address ?: '—' }}</dd></div>
                            <div><dt>{{ ui('Division') }} / {{ ui('District') }}</dt><dd>{{ implode(', ', array_filter([$member->permanentUpazila?->displayName() ?: $member->permanentMetropolitan?->displayName(), $member->permanentDistrict?->displayName(), $member->permanentDivision?->displayName()])) ?: '—' }}</dd></div>
                            <div><dt>{{ ui('Ward / village') }}</dt><dd>{{ $member->permanent_village ?: '—' }}</dd></div>
                            <div><dt>{{ ui('Post office') }}</dt><dd>{{ $member->permanent_post_office ?: '—' }}</dd></div>
                        </dl>
                    </div>
                </section>
            </div>

            <div class="pf-bottom">
                <section class="pf-card pf-docs" id="documents" tabindex="-1" aria-labelledby="pfDocsTitle">
                    <header class="pf-card__head">
                        <h2 id="pfDocsTitle"><i class="fa-regular fa-file-lines" aria-hidden="true"></i> {{ ui('সংযুক্ত ডকুমেন্টসমূহ') }}</h2>
                    </header>
                    <ul class="pf-doclist">
                        @if ($member->nid_softcopy_path)
                            <li>
                                <span class="pf-file"><i class="fa-solid fa-file-pdf" aria-hidden="true"></i></span>
                                <div class="pf-doc__meta">
                                    <b>{{ ui('NID softcopy') }}</b>
                                    <span><span class="pf-badge"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> {{ ui('Uploaded') }}</span></span>
                                </div>
                                <div class="pf-doc__act">
                                    <a class="pf-icon" href="{{ asset($member->nid_softcopy_path) }}" target="_blank" rel="noopener" aria-label="{{ ui('View document') }}"><i class="fa-solid fa-eye"></i></a>
                                    <a class="pf-icon" href="{{ asset($member->nid_softcopy_path) }}" download aria-label="{{ ui('Download') }}"><i class="fa-solid fa-download"></i></a>
                                </div>
                            </li>
                        @endif
                        @if ($member->photo_path)
                            <li>
                                <span class="pf-file pf-file--img"><i class="fa-solid fa-file-image" aria-hidden="true"></i></span>
                                <div class="pf-doc__meta">
                                    <b>{{ ui('Profile photo') }}</b>
                                    <span><span class="pf-badge"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> {{ ui('Uploaded') }}</span></span>
                                </div>
                                <div class="pf-doc__act">
                                    <a class="pf-icon" href="{{ asset($member->photo_path) }}" target="_blank" rel="noopener" aria-label="{{ ui('View') }}"><i class="fa-solid fa-eye"></i></a>
                                    <a class="pf-icon" href="{{ asset($member->photo_path) }}" download aria-label="{{ ui('Download') }}"><i class="fa-solid fa-download"></i></a>
                                </div>
                            </li>
                        @endif
                        @if (! $member->nid_softcopy_path && ! $member->photo_path)
                            <li class="p-3 text-muted">{{ ui('কোনো ডকুমেন্ট আপলোড করা হয়নি') }}</li>
                        @endif
                    </ul>
                </section>
            </div>
        </div>
    </div>
@endsection

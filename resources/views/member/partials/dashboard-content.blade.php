@php
    $avatarUrl = $member->photo_path
        ? asset($member->photo_path)
        : asset('assets/member/assets/images/member-avatar.jpg');
    $locationParts = array_filter([
        $member->district?->displayName(),
        $member->division?->displayName(),
    ]);
@endphp

<section class="d-hero db-hero">
    <div class="db-hero__text">
        <h1>{{ ui('স্বাগতম,') }} <em>{{ $member->displayName() }}</em></h1>
        <p>{{ ui('SKO সদস্য পোর্টালে আপনাকে স্বাগতম। আপনার সদস্যসংক্রান্ত তথ্য, সেবা, আবেদন ও সংগঠনের সকল কার্যক্রম এখানে দেখুন ও পরিচালনা করুন।') }}</p>
    </div>
    <img class="db-hero__photo" src="{{ asset('assets/member/assets/images/dash-hero.webp') }}" alt="" width="606"
        height="142">
</section>

<div class="d-grid">
    <div class="d-side">
        <section class="d-card d-me db-me">
            <div class="db-me__photo">
                <img src="{{ $avatarUrl }}" alt="{{ $member->displayName() }}" width="124" height="124">
                <span class="db-verified" title="{{ ui('যাচাইকৃত সদস্য') }}" role="img"
                    aria-label="{{ ui('যাচাইকৃত সদস্য') }}">
                    <i class="fa-solid fa-check" aria-hidden="true"></i>
                </span>
            </div>
            <h2>{{ $member->displayName() }}</h2>
            <p>{{ ui('সদস্য আইডি:') }} <b>{{ $member->member_code }}</b></p>
            <ul class="db-facts">
                @if ($member->designation || $member->profession)
                    <li>
                        <i class="fa-regular fa-user" aria-hidden="true"></i>
                        <span>{{ $member->designation?->displayName() ?? $member->profession?->displayName() }}</span>
                    </li>
                @endif
                @if ($member->institution || $member->workplace)
                    <li>
                        <i class="fa-regular fa-building" aria-hidden="true"></i>
                        <span>{{ $member->institution ?: $member->workplace }}</span>
                    </li>
                @endif
                @if ($locationParts !== [])
                    <li>
                        <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                        <span>{{ implode(', ', $locationParts) }}</span>
                    </li>
                @endif
            </ul>
            <a class="btn btn--outline btn--block" href="{{ route('member.edit-profile') }}">
                {{ ui('প্রোফাইল সম্পাদনা') }} <i class="fa-solid fa-pen" aria-hidden="true"></i>
            </a>
        </section>

        <section class="d-card db-member">
            <header>
                <h2><i class="fa-solid fa-id-card" aria-hidden="true"></i> {{ ui('সদস্যপদের অবস্থা') }}</h2>
            </header>
            <p class="d-active">
                <i class="fa-solid fa-award" aria-hidden="true"></i>
                {{ ui($member->status === 'active' ? 'সক্রিয় সদস্য' : ucfirst($member->status)) }}
            </p>
            <dl class="db-dl">
                <dt><i class="fa-regular fa-calendar" aria-hidden="true"></i> {{ ui('সদস্যপদ নম্বর') }}</dt>
                <dd>{{ $member->member_code }}</dd>
                <dt><i class="fa-regular fa-calendar-plus" aria-hidden="true"></i> {{ ui('নিবন্ধনের তারিখ') }}</dt>
                <dd>{{ system_date($member->created_at) }}</dd>
                <dt><i class="fa-regular fa-calendar-xmark" aria-hidden="true"></i> {{ ui('মেয়াদ উত্তীর্ণ') }}</dt>
                <dd>{{ $primaryApplication?->expires_at ? system_date($primaryApplication->expires_at) : '—' }}</dd>
            </dl>
            <a class="d-green" href="{{ route('member.renewal') }}">
                {{ ui('সদস্যপদ নবায়ন করুন') }} <i class="fa-solid fa-arrows-rotate" aria-hidden="true"></i>
            </a>
        </section>
    </div>

    <div class="d-main">
        <div class="d-stats">
            <a class="d-stat c1" href="{{ route('member.membership') }}">
                <i class="fa-solid fa-people-group" aria-hidden="true"></i>
                <span>{{ ui('আমার সংগঠন') }}</span>
                <div class="db-stat__row">
                    <b>{{ system_number($stats['organizations']) }}{{ app()->getLocale() === 'bn' ? 'টি' : '' }}</b>
                </div>
            </a>
            <a class="d-stat c2" href="{{ route('member.committee') }}">
                <i class="fa-regular fa-id-card" aria-hidden="true"></i>
                <span>{{ ui('কমিটি সমূহ') }}</span>
                <div class="db-stat__row">
                    <b>{{ system_number($stats['committees']) }}{{ app()->getLocale() === 'bn' ? 'টি' : '' }}</b>
                </div>
            </a>
            <a class="d-stat c3" href="{{ route('member.events') }}">
                <i class="fa-regular fa-calendar-days" aria-hidden="true"></i>
                <span>{{ ui('আসন্ন অনুষ্ঠান') }}</span>
                <div class="db-stat__row">
                    <b>{{ system_number($stats['events']) }}{{ app()->getLocale() === 'bn' ? 'টি' : '' }}</b>
                </div>
            </a>
            <a class="d-stat c2" href="{{ route('member.tracking') }}">
                <i class="fa-regular fa-file-lines" aria-hidden="true"></i>
                <span>{{ ui('আবেদনসমূহ') }}</span>
                <div class="db-stat__row">
                    <b>{{ system_number($stats['applications']) }}{{ app()->getLocale() === 'bn' ? 'টি' : '' }}</b>
                    <small>{{ system_number($stats['approved_applications']) }}{{ app()->getLocale() === 'bn' ? 'টি অনুমোদিত' : ' approved' }}</small>
                </div>
            </a>
            <a class="d-stat c4" href="{{ route('member.notifications') }}">
                <i class="fa-regular fa-bell" aria-hidden="true"></i>
                <span>{{ ui('নোটিশ') }}</span>
                <div class="db-stat__row">
                    <b>{{ system_number($stats['notices']) }}{{ app()->getLocale() === 'bn' ? 'টি' : '' }}</b>
                </div>
            </a>
        </div>

        <div class="d-cols">
            <div class="d-side">
                <section class="d-card db-quick">
                    <header>
                        <h2><i class="fa-solid fa-bolt" aria-hidden="true"></i> {{ ui('দ্রুত সেবাসমূহ') }}</h2>
                        <a href="{{ route('member.services') }}">{{ ui('সব সেবা দেখুন') }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                    </header>
                    <div class="d-quick">
                        <a class="q-g" href="{{ route('member.renewal') }}"><i class="fa-solid fa-arrows-rotate" aria-hidden="true"></i><span>{{ ui('সদস্যপদ নবায়ন') }}</span></a>
                        <a class="q-b" href="{{ route('member.id-card') }}"><i class="fa-regular fa-address-card" aria-hidden="true"></i><span>{{ ui('ডিজিটাল পরিচয়পত্র') }}</span></a>
                        <a class="q-p" href="{{ route('member.payment') }}"><i class="fa-regular fa-credit-card" aria-hidden="true"></i><span>{{ ui('ফি পরিশোধ') }}</span></a>
                        <a class="q-b" href="{{ route('member.events') }}"><i class="fa-regular fa-calendar-check" aria-hidden="true"></i><span>{{ ui('অনুষ্ঠানসমূহ') }}</span></a>
                        <a class="q-g" href="{{ route('member.tracking') }}"><i class="fa-solid fa-list-check" aria-hidden="true"></i><span>{{ ui('আবেদনের অবস্থা') }}</span></a>
                        <a class="q-b" href="{{ route('member.profile') }}"><i class="fa-regular fa-user" aria-hidden="true"></i><span>{{ ui('আমার প্রোফাইল') }}</span></a>
                    </div>
                </section>

                <section class="d-card db-card">
                    <div class="d-tabs" role="group" aria-label="{{ ui('কার্যক্রম') }}">
                        <button type="button" data-tab="a" aria-pressed="true">
                            <i class="fa-solid fa-wallet" aria-hidden="true"></i> {{ ui('সাম্প্রতিক পেমেন্ট') }}
                        </button>
                        <button type="button" data-tab="b" aria-pressed="false">
                            <i class="fa-regular fa-file-lines" aria-hidden="true"></i> {{ ui('আমার আবেদনসমূহ') }}
                        </button>
                    </div>

                    <ul class="d-list db-feed" data-panel="a">
                        @forelse ($payments as $payment)
                            <li>
                                <a href="{{ route('member.payment-history') }}">
                                    <i class="db-ico {{ $payment->payment_status === 'verified' ? 'db-ico--green fa-solid fa-circle-check' : 'db-ico--orange fa-solid fa-hourglass-half' }}"
                                        aria-hidden="true"></i>
                                    <span>
                                        {{ $payment->organization?->displayName() ?? ui('সদস্যপদ ফি') }}
                                        — ৳ {{ system_number((float) $payment->amount) }}
                                        ({{ ui(ucfirst($payment->payment_status)) }})
                                    </span>
                                    <time>{{ system_date($payment->date ?? $payment->created_at) }}</time>
                                    <i class="db-go fa-solid fa-chevron-right" aria-hidden="true"></i>
                                </a>
                            </li>
                        @empty
                            <li>
                                <a href="{{ route('member.payment') }}">
                                    <i class="db-ico db-ico--blue fa-regular fa-credit-card" aria-hidden="true"></i>
                                    <span>{{ ui('এখনো কোনো পেমেন্ট রেকর্ড পাওয়া যায়নি') }}</span>
                                    <i class="db-go fa-solid fa-chevron-right" aria-hidden="true"></i>
                                </a>
                            </li>
                        @endforelse
                        <li class="db-feed__more">
                            <a href="{{ route('member.payment-history') }}">
                                <span>{{ ui('সব পেমেন্ট ইতিহাস দেখুন') }}</span>
                                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </li>
                    </ul>

                    <ul class="d-list db-feed" data-panel="b" hidden>
                        @forelse ($applications->take(4) as $application)
                            <li>
                                <a href="{{ route('member.tracking', ['organization' => $application->organization_id]) }}">
                                    <i class="db-ico {{ $application->application_status === 'approved' ? 'db-ico--green fa-solid fa-circle-check' : 'db-ico--orange fa-solid fa-hourglass-half' }}"
                                        aria-hidden="true"></i>
                                    <span>
                                        {{ $application->organization?->displayName() ?? $application->code() }}
                                        <small>{{ $application->created_at ? system_date($application->created_at) : '' }}</small>
                                    </span>
                                    <em class="p-badge {{ $application->application_status === 'approved' ? '' : 'p-badge--warn' }}">
                                        {{ ui(ucfirst(str_replace('-', ' ', $application->application_status))) }}
                                    </em>
                                    <i class="db-go fa-solid fa-chevron-right" aria-hidden="true"></i>
                                </a>
                            </li>
                        @empty
                            <li>
                                <a href="{{ route('member.tracking') }}">
                                    <i class="db-ico db-ico--blue fa-regular fa-file-lines" aria-hidden="true"></i>
                                    <span>{{ ui('কোনো আবেদন পাওয়া যায়নি') }}</span>
                                    <i class="db-go fa-solid fa-chevron-right" aria-hidden="true"></i>
                                </a>
                            </li>
                        @endforelse
                        <li class="db-feed__more">
                            <a href="{{ route('member.tracking') }}">
                                <span>{{ ui('সব আবেদনের অবস্থা দেখুন') }}</span>
                                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </li>
                    </ul>
                </section>
            </div>

            <div class="d-side">
                <section class="d-card db-card">
                    <header>
                        <h2><i class="fa-solid fa-bullhorn" aria-hidden="true"></i> {{ ui('সর্বশেষ নোটিশ') }}</h2>
                        <a href="{{ route('member.notifications') }}">{{ ui('সব দেখুন') }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                    </header>
                    <ul class="d-list db-feed">
                        @forelse ($notices as $notice)
                            <li>
                                <a href="{{ route('frontend.notices.show', $notice) }}" target="_blank" rel="noopener">
                                    <i class="db-ico {{ $notice->is_important ? 'db-ico--red fa-solid fa-bullhorn' : 'db-ico--blue fa-regular fa-file-lines' }}"
                                        aria-hidden="true"></i>
                                    <span>{{ $notice->localized('title') }}</span>
                                    <time>{{ system_date($notice->published_date) }}</time>
                                    <i class="db-go fa-solid fa-chevron-right" aria-hidden="true"></i>
                                </a>
                            </li>
                        @empty
                            <li>
                                <a href="{{ route('frontend.notices') }}">
                                    <i class="db-ico db-ico--blue fa-regular fa-file-lines" aria-hidden="true"></i>
                                    <span>{{ ui('কোনো নোটিশ পাওয়া যায়নি') }}</span>
                                    <i class="db-go fa-solid fa-chevron-right" aria-hidden="true"></i>
                                </a>
                            </li>
                        @endforelse
                    </ul>
                </section>

                <section class="d-card db-event db-card">
                    <header>
                        <h2><i class="fa-regular fa-calendar-days" aria-hidden="true"></i> {{ ui('আসন্ন অনুষ্ঠান ও কর্মসূচি') }}</h2>
                        <a href="{{ route('member.events') }}">{{ ui('সব দেখুন') }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                    </header>
                    @if ($upcomingEvent)
                        <div class="db-event__body">
                            <img class="db-event__img"
                                src="{{ $upcomingEvent->image_path ? asset($upcomingEvent->image_path) : asset('assets/member/assets/images/dash-event.webp') }}"
                                alt="{{ $upcomingEvent->localized('title') }}" width="150" height="100" loading="lazy">
                            <div>
                                <h3>{{ $upcomingEvent->localized('title') }}</h3>
                                <p><i class="fa-regular fa-calendar" aria-hidden="true"></i><time>{{ system_date($upcomingEvent->event_date) }}</time></p>
                                @if ($upcomingEvent->localized('location'))
                                    <p><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span>{{ $upcomingEvent->localized('location') }}</span></p>
                                @endif
                            </div>
                        </div>
                        <a class="d-green" href="{{ route('member.events') }}">{{ ui('অনুষ্ঠানের বিস্তারিত দেখুন') }}</a>
                    @else
                        <p class="text-muted">{{ ui('এই মুহূর্তে কোনো আসন্ন অনুষ্ঠান নির্ধারিত নেই') }}</p>
                        <a class="d-green" href="{{ route('member.events') }}">{{ ui('সব অনুষ্ঠান দেখুন') }}</a>
                    @endif
                </section>
            </div>
        </div>
    </div>
</div>

<div class="db-promos">
    <section class="db-promo db-promo--legal">
        <img class="db-promo__photo" src="{{ asset('assets/member/assets/images/dash-legal.webp') }}" alt="" width="278"
            height="104" loading="lazy">
        <div class="db-promo__txt">
            <h2>{{ ui('সদস্যদের জন্য') }} <b>{{ ui('সদস্য সেবা') }}</b></h2>
            <p>{{ ui('পেশাগত অধিকার ও প্রয়োজনীয় বিষয়ে সহযোগিতা') }}</p>
        </div>
        <a class="btn btn--outline btn--sm" href="{{ route('member.services') }}">
            {{ ui('বিস্তারিত দেখুন') }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
        </a>
    </section>
    <section class="db-promo db-promo--voice">
        <div class="db-promo__art" aria-hidden="true"><i class="fa-solid fa-people-group"></i></div>
        <div class="db-promo__txt">
            <h2>{{ ui('আপনার মতামত অথবা পরামর্শ দিন') }}</h2>
        </div>
        <a class="btn btn--outline btn--sm" href="{{ route('frontend.contact') }}">
            {{ ui('মতামত পাঠান') }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
        </a>
    </section>
</div>

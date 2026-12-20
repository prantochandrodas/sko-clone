@extends('layouts.member', [
    'pageTitle' => ui('কমিটি ও দায়িত্ব'),
])

@section('content')
@php
    $orgCount = $member->organizations->count();
    $committeeCount = $committees->count();
    $hasCurrentPost = filled($member->current_organizational_post);
    $hasPreviousPost = filled($member->previous_organizational_post);
@endphp

<div class="page committee-page">
    <section class="committee-hero" aria-labelledby="committeeTitle">
        <div class="committee-hero__copy">
            <div class="committee-eyebrow">
                <i class="fa-solid fa-people-group"></i>
                <a href="{{ route('member.dashboard') }}" style="color:inherit;">{{ ui('সদস্য পোর্টাল') }}</a>
                <i class="fa-solid fa-chevron-right"></i>
                <span>{{ ui('কমিটি ও দায়িত্ব') }}</span>
            </div>
            <h1 id="committeeTitle">{{ ui('সংগঠনের কমিটি ও সাংগঠনিক দায়িত্ব') }}</h1>
            <p>{{ ui('আপনার বর্তমান ও পূর্ববর্তী সাংগঠনিক পদবি এবং সংশ্লিষ্ট সংগঠনসমূহের চলমান অনুমোদিত কমিটির তালিকা এখানে দেখুন।') }}</p>
        </div>
        <div class="committee-hero__art" aria-hidden="true">
            <span class="committee-hero__ring"></span>
            <i class="fa-solid fa-building-columns"></i>
            <span class="committee-hero__caption">{{ ui('একসাথে গড়ি সংগঠনের শক্তি') }}</span>
        </div>
    </section>

    <section class="committee-overview" aria-label="{{ ui('কমিটির সারসংক্ষেপ') }}">
        <article class="committee-member panel">
            <img src="{{ $member->photo_path ? asset($member->photo_path) : asset('assets/member/assets/images/member-avatar.jpg') }}" alt="{{ $member->displayName() }}" width="104" height="104">
            <div class="committee-member__info">
                <span class="committee-member__label"><i class="fa-solid fa-circle-check"></i> {{ ui('সক্রিয় সদস্য') }}</span>
                <h2>{{ $member->displayName() }}</h2>
                <p>{{ ui('সদস্য আইডি') }}: <b>{{ $member->member_code ?: 'SKO-' . $member->id }}</b></p>
                @if($member->phone)
                    <a href="tel:{{ $member->phone }}"><i class="fa-solid fa-phone"></i> {{ $member->phone }}</a>
                @endif
                @if($member->email)
                    <a href="mailto:{{ $member->email }}"><i class="fa-regular fa-envelope"></i> {{ $member->email }}</a>
                @endif
            </div>
        </article>
        <div class="committee-stats">
            <article class="committee-stat committee-stat--blue">
                <span class="committee-stat__icon"><i class="fa-solid fa-people-group"></i></span>
                <div><small>{{ ui('সক্রিয় কমিটি') }}</small><strong>{{ $committeeCount }}</strong></div>
            </article>
            <article class="committee-stat committee-stat--green">
                <span class="committee-stat__icon"><i class="fa-solid fa-user-check"></i></span>
                <div><small>{{ ui('বর্তমান পদবি') }}</small><strong>{{ $hasCurrentPost ? 1 : 0 }}</strong></div>
            </article>
            <article class="committee-stat committee-stat--orange">
                <span class="committee-stat__icon"><i class="fa-regular fa-clock"></i></span>
                <div><small>{{ ui('পূর্ববর্তী পদবি') }}</small><strong>{{ $hasPreviousPost ? 1 : 0 }}</strong></div>
            </article>
            <article class="committee-stat committee-stat--purple">
                <span class="committee-stat__icon"><i class="fa-solid fa-building"></i></span>
                <div><small>{{ ui('আমার সংগঠন') }}</small><strong>{{ $orgCount }}</strong></div>
            </article>
        </div>
    </section>

    <nav class="committee-tabs" aria-label="{{ ui('কমিটি তথ্য বিভাগ') }}" role="tablist">
        <button class="committee-tab is-active" type="button" role="tab" id="committee-tab-current" aria-controls="committee-pane-current" aria-selected="true" data-committee-tab="current">
            <i class="fa-solid fa-people-group"></i><span>{{ ui('সংশ্লিষ্ট কমিটিসমূহ') }}</span>
        </button>
        <button class="committee-tab" type="button" role="tab" id="committee-tab-history" aria-controls="committee-pane-history" aria-selected="false" data-committee-tab="history">
            <i class="fa-solid fa-arrows-rotate"></i><span>{{ ui('আমার সাংগঠনিক পদবি') }}</span>
        </button>
        <button class="committee-tab" type="button" role="tab" id="committee-tab-docs" aria-controls="committee-pane-docs" aria-selected="false" data-committee-tab="docs">
            <i class="fa-solid fa-award"></i><span>{{ ui('কমিটি সনদ ও নথি') }}</span>
        </button>
    </nav>

    <div class="committee-layout">
        <div class="committee-main">
            <section class="panel committee-panel" id="committee-pane-current" role="tabpanel" aria-labelledby="committee-tab-current" data-committee-pane="current">
                <div class="committee-panel__head">
                    <div>
                        <span class="committee-kicker">{{ ui('ডাটাবেজ থেকে প্রাপ্ত অনুমোদিত কমিটি') }}</span>
                        <h2><i class="fa-solid fa-people-group"></i> {{ ui('আপনার সংগঠনসমূহের অনুমোদিত কমিটি') }}</h2>
                    </div>
                </div>

                <div class="committee-table-wrap">
                    <table class="committee-table">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">{{ ui('সংগঠনের নাম') }}</th>
                                <th scope="col">{{ ui('কমিটির নাম ও ধরন') }}</th>
                                <th scope="col">{{ ui('এলাকা') }}</th>
                                <th scope="col">{{ ui('কার্যকাল') }}</th>
                                <th scope="col">{{ ui('অবস্থা') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($committees as $index => $committee)
                                <tr>
                                    <td data-label="#">{{ $index + 1 }}</td>
                                    <td data-label="{{ ui('সংগঠনের নাম') }}"><b>{{ $committee->organizationDisplayName() }}</b></td>
                                    <td data-label="{{ ui('কমিটির নাম ও ধরন') }}">
                                        <b>{{ $committee->localized('name') }}</b><br>
                                        <small>{{ $committee->committeeType?->localizedName() ?? '' }}</small>
                                    </td>
                                    <td data-label="{{ ui('এলাকা') }}">
                                        {{ $committee->locationLabel() }}
                                    </td>
                                    <td data-label="{{ ui('কার্যকাল') }}">{{ $committee->localizedTenure() }}</td>
                                    <td data-label="{{ ui('অবস্থা') }}">
                                        <span class="pill {{ $committee->statusBadgeClass() }}"><i class="fa-solid fa-circle-check"></i> {{ $committee->statusLabel() }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">{{ ui('সংশ্লিষ্ট কোনো অনুমোদিত কমিটি পাওয়া যায়নি।') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="panel committee-panel" id="committee-pane-history" role="tabpanel" aria-labelledby="committee-tab-history" data-committee-pane="history" hidden>
                <div class="committee-panel__head">
                    <div>
                        <h2><i class="fa-solid fa-award"></i> {{ ui('আমার সাংগঠনিক পদবি') }}</h2>
                    </div>
                </div>
                <dl class="tracking-summary-list">
                    <div><dt>{{ ui('বর্তমান সাংগঠনিক পদবি') }}</dt><dd>{{ $member->current_organizational_post ?: '—' }}</dd></div>
                    <div><dt>{{ ui('পূর্ববর্তী সাংগঠনিক পদবি') }}</dt><dd>{{ $member->previous_organizational_post ?: '—' }}</dd></div>
                </dl>
            </section>

            <section class="panel committee-panel" id="committee-pane-docs" role="tabpanel" aria-labelledby="committee-tab-docs" data-committee-pane="docs" hidden>
                <div class="member-flash" style="margin:0;">
                    <i class="fa-solid fa-palette"></i>
                    <div>
                        <strong>{{ ui('পরবর্তী ধাপে যুক্ত হবে (Design Preview)') }}</strong> —
                        {{ ui('কমিটি সদস্যভিত্তিক ব্যক্তিগত দায়িত্ব সনদ ও সময়রেখা সংরক্ষণের জন্য পৃথক ডাটাবেজ টেবিল যুক্ত হলে এখানে প্রদর্শিত হবে।') }}
                    </div>
                </div>
            </section>
        </div>

        <aside class="committee-aside">
            <section class="panel" style="padding: 18px;">
                <h2 style="font-size: 1rem; margin: 0 0 12px;"><i class="fa-solid fa-user-tie"></i> {{ ui('আমার পদবি সংক্ষেপ') }}</h2>
                <p style="margin: 0 0 8px;"><strong>{{ ui('বর্তমান পদবি') }}:</strong> {{ $member->current_organizational_post ?: ui('সাধারণ সদস্য') }}</p>
                @if($member->previous_organizational_post)
                    <p style="margin: 0;"><strong>{{ ui('পূর্ববর্তী পদবি') }}:</strong> {{ $member->previous_organizational_post }}</p>
                @endif
            </section>
        </aside>
    </div>
</div>
@endsection

@extends('layouts.member', [
    'pageTitle' => ui('অ্যাকাউন্ট ও নিরাপত্তা'),
])

@section('content')
<div class="page security-page">
    <section class="security-hero">
        <div class="security-hero__copy">
            <div class="security-breadcrumb">
                <a href="{{ route('member.dashboard') }}" style="color:inherit;">{{ ui('সদস্য পোর্টাল') }}</a>
                <i class="fa-solid fa-chevron-right"></i>
                <b>{{ ui('অ্যাকাউন্ট ও নিরাপত্তা') }}</b>
            </div>
            <h1><i class="fa-solid fa-gear"></i> {{ ui('অ্যাকাউন্ট ও নিরাপত্তা সেটিংস') }}</h1>
            <p>{{ ui('আপনার পাসওয়ার্ড পরিবর্তন করুন এবং অ্যাকাউন্ট নিরাপত্তা তথ্য পর্যালোচনা করুন।') }}</p>
        </div>
        <div class="security-hero__art" aria-hidden="true"><i class="fa-solid fa-shield-halved"></i><span></span></div>
    </section>

    @if($errors->any())
        <div class="member-flash member-flash--error" role="alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="security-content">
        <section class="security-pane is-active">
            <div class="security-column">
                <section class="security-card">
                    <div class="security-card__head">
                        <h2><i class="fa-solid fa-lock"></i> {{ ui('পাসওয়ার্ড পরিবর্তন (Change Password)') }}</h2>
                        <span class="security-status"><i class="fa-solid fa-circle-check"></i> {{ ui('সক্রিয় অ্যাকাউন্ট') }}</span>
                    </div>
                    <form method="POST" action="{{ route('member.security.password') }}" class="security-password-form">
                        @csrf
                        @method('PUT')

                        <label class="security-field">
                            <span>{{ ui('বর্তমান পাসওয়ার্ড') }} <em>*</em></span>
                            <div class="security-password-input">
                                <i class="fa-solid fa-key"></i>
                                <input type="password" name="current_password" required autocomplete="current-password" placeholder="{{ ui('বর্তমান পাসওয়ার্ড লিখুন') }}">
                                <button type="button" data-toggle-password aria-label="{{ ui('পাসওয়ার্ড দেখান') }}"><i class="fa-regular fa-eye"></i></button>
                            </div>
                        </label>

                        <label class="security-field">
                            <span>{{ ui('নতুন পাসওয়ার্ড') }} <em>*</em></span>
                            <div class="security-password-input">
                                <i class="fa-solid fa-key"></i>
                                <input type="password" name="password" required minlength="8" autocomplete="new-password" placeholder="{{ ui('কমপক্ষে ৮ অক্ষরের নতুন পাসওয়ার্ড') }}">
                                <button type="button" data-toggle-password aria-label="{{ ui('পাসওয়ার্ড দেখান') }}"><i class="fa-regular fa-eye"></i></button>
                            </div>
                        </label>

                        <label class="security-field">
                            <span>{{ ui('নতুন পাসওয়ার্ড পুনরায় লিখুন') }} <em>*</em></span>
                            <div class="security-password-input">
                                <i class="fa-solid fa-key"></i>
                                <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" placeholder="{{ ui('নতুন পাসওয়ার্ড আবার লিখুন') }}">
                                <button type="button" data-toggle-password aria-label="{{ ui('পাসওয়ার্ড দেখান') }}"><i class="fa-regular fa-eye"></i></button>
                            </div>
                        </label>

                        <button class="btn btn--success btn--block" type="submit">
                            <i class="fa-solid fa-lock"></i> {{ ui('পাসওয়ার্ড পরিবর্তন করুন') }}
                        </button>
                    </form>
                </section>

                <section class="security-card">
                    <div class="security-card__head">
                        <h2><i class="fa-solid fa-user-shield"></i> {{ ui('অ্যাকাউন্ট তথ্য') }}</h2>
                    </div>
                    <dl class="tracking-summary-list">
                        <div><dt>{{ ui('লগইন ইমেইল') }}</dt><dd>{{ $user?->email ?? ($member->email ?: '—') }}</dd></div>
                        <div><dt>{{ ui('সদস্য আইডি') }}</dt><dd>{{ $member->member_code ?: 'SKO-' . $member->id }}</dd></div>
                        <div><dt>{{ ui('সদস্য অবস্থা') }}</dt><dd>{{ ui((string) $member->status) }}</dd></div>
                        <div><dt>{{ ui('অ্যাকাউন্ট তৈরির তারিখ') }}</dt><dd>{{ $user?->created_at?->format('d M, Y') ?? '—' }}</dd></div>
                    </dl>
                    <div style="margin-top: 14px;">
                        <a href="{{ route('member.edit-profile') }}" class="btn btn--outline btn--sm">
                            <i class="fa-solid fa-pen-to-square"></i> {{ ui('প্রোফাইল তথ্য সম্পাদনা') }}
                        </a>
                    </div>
                </section>
            </div>

            <aside class="security-side">
                <section class="security-card">
                    <div class="security-card__head">
                        <h2><i class="fa-solid fa-shield-halved"></i> {{ ui('দুই-ধাপ যাচাইকরণ (2FA)') }}</h2>
                        <span class="member-design-badge">{{ ui('ডিজাইন প্রিভিউ') }}</span>
                    </div>
                    <p class="security-muted">{{ ui('দুই-ধাপ যাচাইকরণ (OTP / Authenticator) এবং ডিভাইস লগইন কার্যক্রম সংরক্ষণ পরবর্তী আপডেটে যুক্ত করা হবে।') }}</p>
                    <div class="security-methods">
                        <label class="security-method is-selected"><input type="radio" disabled checked><i class="fa-solid fa-mobile-screen-button"></i><b>SMS কোড</b><span class="security-radio"></span></label>
                        <label class="security-method"><input type="radio" disabled><i class="fa-regular fa-envelope"></i><b>ইমেইল কোড</b><span class="security-radio"></span></label>
                    </div>
                </section>

                <section class="security-card">
                    <div class="security-card__head">
                        <h2><i class="fa-solid fa-desktop"></i> {{ ui('লগইন কার্যক্রম') }}</h2>
                        <span class="member-design-badge">{{ ui('ডিজাইন প্রিভিউ') }}</span>
                    </div>
                    <p class="security-muted">{{ ui('ডিভাইস ও আইপি লগইন ইতিহাস টেবিল যুক্ত হলে এখানে বিস্তারিত লগ প্রদর্শিত হবে।') }}</p>
                </section>
            </aside>
        </section>
    </div>
</div>
@endsection

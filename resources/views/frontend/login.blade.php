@extends('layouts.sko')

@section('title', "লগইন - SKO | শিক্ষক কর্মচারী ঐক্য জোট")

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/login.css') }}">
@endpush

@section('content')
@php($officerLogin = old('login_tab') === 'officer')
@if($errors->any())<div class="container pt-3"><div class="alert alert-danger" role="alert">{{ $errors->first() }}</div></div>@endif
<main class="login-page">
        <div class="container-fluid px-0">
            <div class="row g-0 login-wrapper">

                
                <div class="col-lg-6 login-brand-section d-none d-lg-flex">
                    <div class="brand-content">
                        <div class="brand-logo mb-4">
                            <img src="{{ $systemBranding['logo_url'] }}" alt="SKO Logo" class="img-fluid">
                            <div class="brand-titles">
                                <h2>শিক্ষক কর্মচারী ঐক্য জোট (SKO)</h2>
                                <p>কেন্দ্রীয় সংগঠন ও সহযোগী সংগঠনসমূহ</p>
                            </div>
                        </div>

                        <h1 class="main-headline">শিক্ষক, জনশিক্ষা ও <br>শিক্ষা প্রশাসনের ঐক্যবদ্ধ প্ল্যাটফর্ম</h1>
                        <div class="headline-accent"></div>

                        <p class="sub-headline">সদস্য সেবা, সংগঠন ব্যবস্থাপনা, অনলাইন আবেদন এবং প্রশাসনিক কার্যক্রম—সব এক প্ল্যাটফর্মে।</p>

                        <div class="feature-grid">
                            <div class="feature-item">
                                <div class="feature-icon"><i class="fa-solid fa-users"></i></div>
                                <span>সদস্য ব্যবস্থাপনা</span>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon"><i class="fa-regular fa-file-lines"></i></div>
                                <span>অনলাইন আবেদন</span>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon"><i class="fa-regular fa-id-card"></i></div>
                                <span>ডিজিটাল পরিচয়পত্র</span>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon"><i class="fa-regular fa-calendar-check"></i></div>
                                <span>অনুষ্ঠান ও কমসূচি</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="brand-bg-shapes"></div>
                </div>

                
                <div class="col-lg-6 login-form-section">
                    <div class="form-container">

                        <div class="mobile-brand-logo text-center mb-4 d-lg-none">
                            <img src="{{ $systemBranding['logo_url'] }}" alt="SKO Logo" style="height: 50px;">
                        </div>

                        <div class="form-header text-center mb-4">
                            <h2>সদস্য ও কর্মকর্তা লগইন</h2>
                            <p>আপনার অ্যাকাউন্টে প্রবেশ করে সদস্য সেবা ও সংগঠন কার্যক্রম পরিচালনা করুন।</p>
                        </div>

                        
                        <div class="login-tabs mb-4">
                            <button type="button" class="login-tab {{ $officerLogin ? '' : 'active' }}" data-target="member-login">
                                <i class="fa-solid fa-user"></i> সদস্য লগইন
                            </button>
                            <button type="button" class="login-tab {{ $officerLogin ? 'active' : '' }}" data-target="officer-login">
                                <i class="fa-solid fa-building-columns"></i> {{ ui('Officer and user login') }}
                            </button>
                        </div>

                        
                        <form id="member-login" class="login-form {{ $officerLogin ? '' : 'active' }}" method="POST" action="{{ route('frontend.login.store') }}">
@csrf
<input type="hidden" name="login_tab" value="member">
                            <div class="mb-3">
                                <div class="input-group custom-input">
                                    <span class="input-group-text"><i class="fa-regular fa-user"></i></span>
                                    <input type="text" name="login" value="{{ old('login') }}" autocomplete="username" class="form-control" placeholder="{{ ui('Email or member code') }}" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="input-group custom-input">
                                    <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                    <input type="password" name="password" autocomplete="current-password" class="form-control" id="member-password" placeholder="পাসওয়ার্ড" required>
                                    <button class="btn btn-outline-secondary toggle-password" type="button" data-target="member-password">
                                        <i class="fa-regular fa-eye-slash"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check custom-checkbox">
                                    <input class="form-check-input" type="checkbox" name="remember" value="1" id="rememberMember">
                                    <label class="form-check-label" for="rememberMember">আমাকে মনে রাখুন</label>
                                </div>
                                <a href="#" class="forgot-link">পাসওয়ার্ড ভুলে গেছেন?</a>
                            </div>
                            <button type="submit" class="btn btn-login-primary w-100 mb-4">
                                <i class="fa-solid fa-arrow-right-to-bracket"></i> লগইন করুন
                            </button>

                            <div class="divider"><span>অথবা</span></div>

                            <a href="{{ route('frontend.registration') }}" class="btn btn-login-outline w-100">
                                <i class="fa-solid fa-user-plus"></i> নতুন সদস্য নিবন্ধন করুন
                            </a>
                        </form>

                        
                        <form id="officer-login" class="login-form {{ $officerLogin ? 'active' : '' }}" method="POST" action="{{ route('login.store') }}">
@csrf
<input type="hidden" name="login_tab" value="officer">
                            <div class="mb-3">
                                <div class="input-group custom-input">
                                    <span class="input-group-text"><i class="fa-solid fa-id-badge"></i></span>
                                    <input type="text" name="login" value="{{ old('login') }}" autocomplete="username" class="form-control" placeholder="ইমেইল / ইউজারনেম" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="input-group custom-input">
                                    <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                    <input type="password" name="password" autocomplete="current-password" class="form-control" id="officer-password" placeholder="পাসওয়ার্ড" required>
                                    <button class="btn btn-outline-secondary toggle-password" type="button" data-target="officer-password">
                                        <i class="fa-regular fa-eye-slash"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check custom-checkbox">
                                    <input class="form-check-input" type="checkbox" name="remember" value="1" id="rememberOfficer">
                                    <label class="form-check-label" for="rememberOfficer">আমাকে মনে রাখুন</label>
                                </div>
                                <a href="#" class="forgot-link">পাসওয়ার্ড ভুলে গেছেন?</a>
                            </div>
                            <button type="submit" class="btn btn-login-primary w-100">
                                <i class="fa-solid fa-arrow-right-to-bracket"></i> লগইন করুন
                            </button>
                        </form>

                        
                        <div class="login-bottom-links mt-5">
                            <a href="#"><i class="fa-regular fa-circle-question"></i> সদস্য নির্দেশিকা</a>
                            <a href="#"><i class="fa-solid fa-download"></i> ফর্ম ডাউনলোড</a>
                            <a href="#"><i class="fa-solid fa-headset"></i> সাহায্য কেন্দ্র</a>
                            <a href="#"><i class="fa-regular fa-file-lines"></i> সাধারণ প্রশ্ন (FAQ)</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@push('scripts')
<script src="{{ asset('assets/frontend/sko/js/login.js') }}" defer></script>
@endpush

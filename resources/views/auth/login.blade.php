@extends('layouts.auth')

@section('title', ui('Login'))

@section('content')
    <div class="auth-form-content">
        <a class="auth-back" href="{{ route('home') }}">{{ ui('← হোমে ফিরে যান') }}</a>
        <span class="auth-welcome">{{ ui('স্বাগতম') }}</span>
        <h2>{{ ui('আপনার অ্যাকাউন্টে লগইন করুন') }}</h2>
        <p class="auth-description">{{ ui('ড্যাশবোর্ডে প্রবেশ করতে আপনার তথ্য দিন।') }}</p>

        <form method="POST" action="{{ route('login.store') }}" id="loginForm">
            @csrf
            <label for="login">{{ ui('ইমেইল অথবা ইউজারনেম') }}</label>
            <input id="login" name="login" value="{{ old('login') }}" type="text" required maxlength="254" autocomplete="username" autofocus placeholder="{{ ui('আপনার ইমেইল অথবা ইউজারনেম') }}" @if($errors->has('login')) aria-invalid="true" @endif>

            <label for="password">{{ ui('পাসওয়ার্ড') }}</label>
            <div class="auth-password">
                <input id="password" name="password" type="password" required maxlength="4096" autocomplete="current-password" placeholder="{{ ui('আপনার পাসওয়ার্ড') }}">
                <button id="togglePassword" type="button" aria-label="{{ ui('Show password') }}" aria-controls="password" aria-pressed="false">{{ ui('দেখুন') }}</button>
            </div>

            <label class="auth-remember" for="remember"><input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember'))> {{ ui('আমাকে মনে রাখুন') }}</label>
            <button class="auth-submit" type="submit">{{ ui('লগইন করুন') }} <span aria-hidden="true">→</span></button>
        </form>
        <p class="auth-support">{{ ui('প্রবেশ করতে সমস্যা হলে আপনার সিস্টেম অ্যাডমিনের সাথে যোগাযোগ করুন।') }}</p>
    </div>
@endsection

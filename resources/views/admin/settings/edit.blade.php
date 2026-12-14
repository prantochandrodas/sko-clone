@extends('layouts.admin')
@section('title', ui('Edit System Settings'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/users.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/access.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/settings.css') }}">
@endpush
@section('content')
    <div class="settings-page">
        <section class="hero">
            <div class="breadcrumbs"><i class="fa-solid fa-house"></i> {{ ui('/ System Settings') }} <span>❯</span> {{ ui('Edit Settings') }}</div>
            <div class="hero-text"><i class="fa-solid fa-gears"></i><div><h1>{{ ui('Edit System Settings – সেটিংস সম্পাদনা') }}</h1><p>{{ ui('সিস্টেমের সাধারণ তথ্য ও পছন্দ হালনাগাদ করুন।') }}</p></div></div>
            <div class="hero-art"><div class="hero-building"><i class="fa-solid fa-landmark"></i><span>{{ ui('SKO') }}</span></div></div>
        </section>
        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" id="settingsForm">
            @csrf @method('PUT')
            @include('admin.settings.partials.fields', ['editing' => true, 'setting' => $setting, 'values' => $values, 'featureLabels' => $featureLabels])
            <div class="settings-footer"><button class="users-button success"><i class="fa-regular fa-floppy-disk"></i> {{ ui('পরিবর্তন সংরক্ষণ করুন') }}</button><button class="users-button" type="reset">{{ ui('রিসেট করুন') }}</button>@can('settings.view')<a class="users-button" href="{{ route('admin.settings.index') }}">{{ ui('বাতিল') }}</a>@endcan</div>
        </form>
    </div>
@endsection
@push('scripts')<script src="{{ asset('assets/admin/settings.js') }}" defer></script>@endpush

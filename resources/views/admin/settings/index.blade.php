@extends('layouts.admin')
@section('title', ui('General System Settings'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/users.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/access.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/settings.css') }}">
@endpush
@section('content')
    <div class="settings-page">
        <section class="hero">
            <div class="breadcrumbs"><i class="fa-solid fa-house"></i> {{ ui('/ System Settings') }} <span>❯</span> {{ ui('General Settings') }}</div>
            <div class="hero-text"><i class="fa-solid fa-gears"></i><div><h1>{{ ui('General System Settings – সাধারণ সেটিংস') }}</h1><p>{{ ui('সিস্টেমের মৌলিক কনফিগারেশন, প্রতিষ্ঠানের সাধারণ তথ্য এবং সংরক্ষিত পছন্দ দেখুন।') }}</p></div></div>
            <div class="hero-art"><div class="hero-building"><i class="fa-solid fa-landmark"></i><span>{{ ui('SKO') }}</span></div></div>
        </section>
        @include('admin.settings.partials.fields', ['editing' => false, 'setting' => $setting, 'values' => $values, 'featureLabels' => $featureLabels])
    </div>
@endsection

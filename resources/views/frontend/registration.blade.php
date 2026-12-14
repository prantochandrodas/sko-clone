@extends('layouts.sko')
@php($isCorrection = isset($correctingMember))
@section('title', ui($isCorrection ? 'Update member information' : 'সদস্য নিবন্ধন').' | '.$systemSettings['short_name'])
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/registration.css') }}">
@endpush
@section('content')
<main class="reg-page">
    <section class="about-hero">
            <img class="about-hero-bg" src="{{ asset('assets/frontend/sko/assets/images/hero-banner.jpg') }}" alt="" width="1920" height="500" fetchpriority="high" decoding="async" onerror="this.style.display='none'">
            <div class="container px-lg-4">
                <nav aria-label="{{ ui('Breadcrumb') }}">
                    <ol class="breadcrumb about-breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> {{ ui('হোম') }}</a></li>
                        <li class="breadcrumb-item"><a href="#">{{ ui('সদস্য') }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ ui('সদস্য নিবন্ধন') }}</li>
                    </ol>
                </nav>
                <h1 class="hero-title">@if($isCorrection){{ ui('Update member information') }}@else{{ ui('সদস্য নিবন্ধন') }} <span>{{ ui('(Membership Registration)') }}</span>@endif</h1>
                <p class="hero-subtitle">{{ ui('SKO এবং এর সহযোগী সংগঠনের সদস্য হতে অনলাইনে নিবন্ধন করুন') }}</p>
            </div>
        </section>
    <section class="reg-main"><div class="container"><div class="row g-4">
        <div class="col-xl-3 col-lg-4 order-2 order-lg-1">
                        
                        <div class="reg-widget widget-steps mb-4">
                            <div class="widget-header">
                                <i class="fa-solid fa-list-check"></i> {{ ui('নিবন্ধনের ধাপসমূহ') }}
                            </div>
                            <div class="steps-list">
                                <a href="#registration-personal" class="step-item active">
                                    <span class="step-num">{{ system_number(1) }}</span>
                                    <span class="step-text">{{ ui('ব্যক্তিগত তথ্য') }}</span>
                                </a>
                                <a href="#registration-education" class="step-item">
                                    <span class="step-num">{{ system_number(2) }}</span>
                                    <span class="step-text">{{ ui('শিক্ষা ও কর্মস্থান') }}</span>
                                </a>
                                <a href="#registration-membership" class="step-item">
                                    <span class="step-num">{{ system_number(3) }}</span>
                                    <span class="step-text">{{ ui('সাংগঠনিক তথ্য') }}</span>
                                </a>
                                <a href="#registration-address" class="step-item">
                                    <span class="step-num">{{ system_number(4) }}</span>
                                    <span class="step-text">{{ ui('ঠিকানা ও যোগাযোগ') }}</span>
                                </a>
                                <a href="#registration-attachments" class="step-item">
                                    <span class="step-num">{{ system_number(5) }}</span>
                                    <span class="step-text">{{ ui('ছবি ও সংযুক্তি') }}</span>
                                </a>
                                <a href="#registration-declaration" class="step-item">
                                    <span class="step-num">{{ system_number(6) }}</span>
                                    <span class="step-text">{{ ui('শপথ ও জমা') }}</span>
                                </a>
                            </div>
                        </div>

                        
                        <div class="reg-widget widget-instructions">
                            <div class="widget-header bg-blue-light text-blue">
                                <i class="fa-solid fa-circle-info"></i> {{ ui('গুরুত্বপূর্ণ নির্দেশনা') }}
                            </div>
                            <ul class="instruction-list">
                                <li><i class="fa-solid fa-circle-check"></i> {{ ui('সকল তথ্য সঠিক ও সত্য হতে হবে।') }}</li>
                                <li><i class="fa-solid fa-circle-check"></i> {{ ui('(*) চিহ্নিত ক্ষেত্রগুলো বাধ্যতামূলক।') }}</li>
                                <li><i class="fa-solid fa-circle-check"></i> {{ ui('Upload a clear photo in :formats format, maximum :size MB', ['formats'=>'JPG/PNG/WEBP','size'=>system_number(2)]) }}</li>
                                <li><i class="fa-solid fa-circle-check"></i> {{ ui('NID (জাতীয় পরিচয়পত্র) নম্বরটি সঠিকভাবে দিন।') }}</li>
                                <li><i class="fa-solid fa-circle-check"></i> {{ ui('নিবন্ধন সফল হলে একটি সদস্য কোড পাবেন।') }}</li>
                            </ul>
                        </div>
                    </div>
        <div class="col-xl-6 col-lg-8 order-1 order-lg-2"><div class="reg-form-wrapper">
            @if(session('registration_code'))<div class="registration-result mb-4 p-4 border rounded bg-white" role="status"><h2 class="h4 text-success">{{ ui('নিবন্ধন সম্পন্ন হয়েছে') }}</h2><p>{{ ui('সদস্য কোড') }}: <strong>{{ session('registration_code') }}</strong></p><a class="btn btn-primary" href="{{ route('frontend.login') }}">{{ ui('Login') }}</a></div>@endif
            @if($errors->any())<div class="mb-4 p-3 border border-danger rounded bg-white" role="alert"><h2 class="h5 text-danger">{{ ui('তথ্য যাচাই করুন') }}</h2><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul><p class="mt-2 mb-0">{{ ui('সংশোধনের পর ছবি ও ফাইল আবার নির্বাচন করুন') }}</p></div>@endif
            @if(!$isCorrection && $registrationDraft)<div class="registration-draft-note border rounded p-3 mb-3"><p>{{ ui('Your saved draft has been restored') }}</p><p class="small text-muted">{{ ui('Passwords and uploaded files are not saved in drafts. Enter them again before submitting') }}</p><button type="submit" form="discardRegistrationDraft" class="btn btn-outline-secondary btn-sm">{{ ui('Discard draft') }}</button></div>@endif
@if($isCorrection)<section class="border border-warning rounded p-3 mb-3"><h2 class="h5">{{ ui('Correction requested') }}</h2><p>{{ ui('Update the requested information. Your submission will return to pending review') }}</p>@foreach($correctionRequests as $reviewNote)@if($reviewNote)<p class="mb-1">{{ $reviewNote }}</p>@endif @endforeach</section>@endif
<div class="form-header-title"><h2><i class="fa-regular fa-user"></i> {{ ui($isCorrection ? 'Update member information' : 'সদস্য নিবন্ধন ফরম') }}</h2><span class="text-danger small fw-bold">{{ ui('তারকা চিহ্নিত তথ্যগুলো অবশ্যই পূরণ করুন') }}</span></div>
<div class="reg-progress"><div class="reg-progress-text"><span>{{ ui('ফরম পূরণের অগ্রগতি') }}</span><strong id="regProgressText">{{ system_number(0) }}%</strong></div><div class="reg-progress-track"><span id="regProgressBar"></span></div></div>
<form id="registrationForm" method="POST" action="{{ route($isCorrection ? 'frontend.profile.update' : 'frontend.registration.store') }}" enctype="multipart/form-data">
                @csrf @if($isCorrection) @method('PUT') @endif
<section class="form-section" id="registration-personal"><h2 class="section-title"><i class="fa-solid fa-user text-primary"></i> {{ ui('ব্যক্তিগত তথ্য') }}</h2><div class="row g-3">
@include('frontend.registration.field', ['field' => ['name' => 'name_bn', 'label' => 'পূর্ণ নাম (বাংলা)', 'required' => true]])
@include('frontend.registration.field', ['field' => ['name' => 'name_en', 'label' => 'পূর্ণ নাম (ইংরেজি)', 'required' => true]])
@include('frontend.registration.field', ['field' => ['name' => 'father_name', 'label' => 'পিতার নাম', 'required' => true]])
@include('frontend.registration.field', ['field' => ['name' => 'mother_name', 'label' => 'মাতার নাম', 'required' => true]])
@include('frontend.registration.field', ['field' => ['name' => 'birth_date', 'label' => 'জন্ম তারিখ', 'type' => 'date', 'required' => true]])
@include('frontend.registration.field', ['field' => ['name'=>'gender','label'=>'জেন্ডার','type'=>'select','required'=>true,'options'=>['male'=>ui('পুরুষ'),'female'=>ui('মহিলা'),'other'=>ui('অন্যান্য')]]])
@include('frontend.registration.field', ['field' => ['name'=>'blood_group','label'=>'রক্তের গ্রুপ','type'=>'select','options'=>array_combine(['A+','A-','B+','B-','AB+','AB-','O+','O-'],['A+','A-','B+','B-','AB+','AB-','O+','O-'])]])
@include('frontend.registration.field', ['field' => ['name' => 'nid', 'label' => 'জাতীয় পরিচয়পত্র (NID) নম্বর', 'required' => true, 'max' => 17, 'help' => 'NID number must contain :first, :second or :third digits', 'helpReplace'=>['first'=>system_number(10),'second'=>system_number(13),'third'=>system_number(17)]]])
</div></section>
<section class="form-section" id="registration-education"><h2 class="section-title"><i class="fa-solid fa-graduation-cap text-primary"></i> {{ ui('শিক্ষা ও পেশা') }}</h2><div class="row g-3">
@include('frontend.registration.field', ['field' => ['name' => 'qualification', 'label' => 'সর্বোচ্চ শিক্ষাগত যোগ্যতা']])
@include('frontend.registration.field', ['field' => ['name' => 'institution', 'label' => 'শিক্ষা প্রতিষ্ঠানের নাম', 'required' => true]])
@include('frontend.registration.field', ['field' => ['name'=>'profession_id','label'=>'পেশা','type'=>'select','options'=>$professions->mapWithKeys(fn ($item) => [$item->id => $item->displayName()])]])
@include('frontend.registration.field', ['field' => ['name'=>'designation_id','label'=>'পদবি','type'=>'select','options'=>$designations->mapWithKeys(fn ($item) => [$item->id => $item->displayName()])]])
@include('frontend.registration.field', ['field' => ['name' => 'workplace', 'label' => 'কর্মস্থল']])
@include('frontend.registration.field', ['field' => ['name' => 'work_experience', 'label' => 'কর্ম অভিজ্ঞতা']])
@include('frontend.registration.field', ['field' => ['name' => 'index_number', 'label' => 'ইনডেক্স নম্বর', 'max' => 50]])
@include('frontend.registration.field', ['field' => ['name'=>'job_status','label'=>'চাকরির অবস্থা','type'=>'select','options'=>['working'=>ui('চাকুরিরত'),'retired'=>ui('অবসরপ্রাপ্ত')]]])
</div></section>
<section class="form-section" id="registration-membership"><h2 class="section-title"><i class="fa-solid fa-users text-primary"></i> {{ ui('সাংগঠনিক তথ্য') }}</h2><div class="row g-3">
@include('frontend.registration.field', ['field' => ['name' => 'current_organizational_post', 'label' => 'সাংগঠনিক পদবী (বর্তমান)']])
@include('frontend.registration.field', ['field' => ['name' => 'previous_organizational_post', 'label' => 'সাংগঠনিক পদবী (পূর্বের)']])
</div><p class="text-muted mt-3">{{ ui('সংগঠন ও সদস্যপদ নির্বাচন ঐচ্ছিক') }}</p>
@unless($isCorrection)
@php($membershipRows = old('memberships', $registrationDraft['memberships'] ?? [['organization_id'=>'', 'member_type'=>'']]))
@php($membershipRows = is_array($membershipRows) && count($membershipRows) ? array_slice(array_values($membershipRows), 0, 50) : [['organization_id'=>'', 'member_type'=>'']])
<div data-membership-rows>@foreach($membershipRows as $index => $membershipRow)@include('frontend.registration.membership-row', ['index'=>$index])@endforeach</div>
<button type="button" class="btn btn-outline-primary" data-add-membership><i class="fa-solid fa-plus"></i> {{ ui('আরও যোগ করুন') }}</button>
<template id="registration-membership-template">@include('frontend.registration.membership-row', ['index'=>'__INDEX__'])</template>
@else<ul class="list-group list-group-flush">@foreach($correctingMember->organizations as $organization)<li class="list-group-item">{{ $organization->displayName() }} <small>{{ membership_type_name($organization->pivot->member_type) }}</small></li>@endforeach</ul>@endunless
</section>
<section class="form-section" id="registration-address"><h2 class="section-title"><i class="fa-solid fa-location-dot text-primary"></i> {{ ui('ঠিকানা ও যোগাযোগ') }}</h2><div class="row g-3">
<div class="col-12"><div class="address-box mb-3"><h6 class="mb-3 text-secondary fw-bold"><i class="fa-solid fa-building"></i> {{ ui('বর্তমান ঠিকানা') }}</h6><div class="row g-3">
@include('frontend.registration.field', ['field' => ['name' => 'present_village', 'label' => 'ওয়ার্ড / গ্রাম']])
@include('frontend.registration.field', ['field' => ['name' => 'present_post_office', 'label' => 'ডাকঘর']])
@include('frontend.registration.field', ['field' => ['name'=>'division_id','label'=>'বিভাগ','type'=>'select','geo'=>'division','prefix'=>'','options'=>$geographicAreas->get('division', collect())->mapWithKeys(fn ($area) => [$area->id=>['label'=>$area->displayName(),'parent_id'=>$area->parent_id]])]])
@include('frontend.registration.field', ['field' => ['name'=>'district_id','label'=>'জেলা','type'=>'select','geo'=>'district','prefix'=>'','options'=>$geographicAreas->get('district', collect())->mapWithKeys(fn ($area) => [$area->id=>['label'=>$area->displayName(),'parent_id'=>$area->parent_id]])]])
@include('frontend.registration.field', ['field' => ['name'=>'metropolitan_id','label'=>'মহানগর','type'=>'select','geo'=>'metropolitan','prefix'=>'','options'=>$geographicAreas->get('metropolitan', collect())->mapWithKeys(fn ($area) => [$area->id=>['label'=>$area->displayName(),'parent_id'=>$area->parent_id]])]])
@include('frontend.registration.field', ['field' => ['name'=>'upazila_id','label'=>'উপজেলা / থানা','type'=>'select','geo'=>'upazila','prefix'=>'','options'=>$geographicAreas->get('upazila', collect())->mapWithKeys(fn ($area) => [$area->id=>['label'=>$area->displayName(),'parent_id'=>$area->parent_id]])]])
@include('frontend.registration.field', ['field' => ['name' => 'address', 'label' => 'বিস্তারিত ঠিকানা', 'type' => 'textarea', 'column' => 'col-12']])
</div></div></div><div class="col-12"><div class="address-box"><h6 class="mb-3 text-secondary fw-bold"><i class="fa-solid fa-house-chimney"></i> {{ ui('স্থায়ী ঠিকানা') }}</h6><div class="form-check mb-3"><input type="checkbox" class="form-check-input" id="sameAsCurrent" name="same_as_current" value="1" @checked(old('same_as_current', $registrationDraft['same_as_current'] ?? false))><label class="form-check-label" for="sameAsCurrent">{{ ui('Same as current address') }}</label></div><div class="row g-3">
@include('frontend.registration.field', ['field' => ['name' => 'permanent_village', 'label' => 'ওয়ার্ড / গ্রাম']])
@include('frontend.registration.field', ['field' => ['name' => 'permanent_post_office', 'label' => 'ডাকঘর']])
@include('frontend.registration.field', ['field' => ['name'=>'permanent_division_id','label'=>'বিভাগ','type'=>'select','geo'=>'division','prefix'=>'permanent_','options'=>$geographicAreas->get('division', collect())->mapWithKeys(fn ($area) => [$area->id=>['label'=>$area->displayName(),'parent_id'=>$area->parent_id]])]])
@include('frontend.registration.field', ['field' => ['name'=>'permanent_district_id','label'=>'জেলা','type'=>'select','geo'=>'district','prefix'=>'permanent_','options'=>$geographicAreas->get('district', collect())->mapWithKeys(fn ($area) => [$area->id=>['label'=>$area->displayName(),'parent_id'=>$area->parent_id]])]])
@include('frontend.registration.field', ['field' => ['name'=>'permanent_metropolitan_id','label'=>'মহানগর','type'=>'select','geo'=>'metropolitan','prefix'=>'permanent_','options'=>$geographicAreas->get('metropolitan', collect())->mapWithKeys(fn ($area) => [$area->id=>['label'=>$area->displayName(),'parent_id'=>$area->parent_id]])]])
@include('frontend.registration.field', ['field' => ['name'=>'permanent_upazila_id','label'=>'উপজেলা / থানা','type'=>'select','geo'=>'upazila','prefix'=>'permanent_','options'=>$geographicAreas->get('upazila', collect())->mapWithKeys(fn ($area) => [$area->id=>['label'=>$area->displayName(),'parent_id'=>$area->parent_id]])]])
@include('frontend.registration.field', ['field' => ['name' => 'permanent_address', 'label' => 'বিস্তারিত ঠিকানা', 'type' => 'textarea', 'column' => 'col-12']])
</div></div></div>
@include('frontend.registration.field', ['field' => ['name' => 'phone', 'label' => 'মোবাইল নম্বর', 'type' => 'tel', 'required' => true, 'max' => 20]])
@include('frontend.registration.field', ['field' => ['name' => 'whatsapp', 'label' => 'হোয়াটসঅ্যাপ নম্বর', 'type' => 'tel', 'max' => 20]])
@include('frontend.registration.field', ['field' => ['name' => 'email', 'label' => 'ইমেইল', 'type' => 'email', 'required' => true, 'max' => 255]])
</div></section>
<section class="form-section" id="registration-attachments">@if($isCorrection)<p class="text-muted">{{ ui('Leave blank to keep existing files') }}</p>@endif<h2 class="section-title"><i class="fa-solid fa-camera text-primary"></i> {{ ui('ছবি ও সংযুক্তি') }}</h2><div class="row g-3">
<div class="col-12"><div class="photo-upload">
                                        <div class="photo-drop {{ $isCorrection && $correctingMember->photo_path ? 'has-photo' : '' }}" id="photoDrop">
                                            <input type="file" id="photoInput" name="photo" class="photo-input" accept="image/png,image/jpeg,image/webp" @required(!$isCorrection) aria-label="{{ ui('ছবি আপলোড করুন') }}">
                                            <div class="photo-empty">
                                                <i class="fa-solid fa-user"></i>
                                                <span><i class="fa-solid fa-arrow-up-from-bracket"></i> {{ ui('ছবি দিন') }}</span>
                                            </div>
                                            <img id="photoPreview" data-existing="{{ $isCorrection && $correctingMember->photo_path ? asset($correctingMember->photo_path) : '' }}" @if($isCorrection && $correctingMember->photo_path) src="{{ asset($correctingMember->photo_path) }}" @endif alt="{{ ui('নির্বাচিত ছবি') }}">
                                            <button type="button" class="photo-remove" id="photoRemove" aria-label="{{ ui('ছবি মুছুন') }}"><i class="fa-solid fa-xmark"></i></button>
                                        </div>
                                        <div class="photo-help">
                                            <p class="mb-1 fw-bold">{{ ui('পাসপোর্ট সাইজ ছবি আপলোড করুন') }}</p>
                                            <p class="small text-muted mb-3">{{ ui('Use a clear front-facing photo in :formats format, maximum :size MB', ['formats'=>'JPG/PNG/WEBP','size'=>system_number(2)]) }}</p>
                                            <label for="photoInput" class="btn btn-primary btn-sm px-4"><i class="fa-solid fa-folder-open me-2"></i> {{ ui('ফাইল নির্বাচন করুন') }}</label>
                                            <div class="photo-error" id="photoError" role="alert"></div>
                                        </div>
                                    </div>
@error('photo')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror</div>
@include('frontend.registration.field', ['field' => ['name' => 'nid_softcopy', 'label' => 'NID সফটকপি', 'type' => 'file', 'accept' => '.pdf,.jpg,.jpeg,.png', 'help' => 'Upload a :formats file, maximum :size MB', 'helpReplace'=>['formats'=>'PDF/JPG/PNG','size'=>system_number(10)]]])
</div></section>
@unless($isCorrection)<section class="form-section" id="registration-account"><h2 class="section-title"><i class="fa-solid fa-lock text-primary"></i> {{ ui('Login account') }}</h2><p class="text-muted">{{ ui('Use your email or member code and password to sign in after registration') }}</p><div class="row g-3">
@include('frontend.registration.field', ['field'=>['name'=>'password','label'=>'Password','type'=>'password','required'=>true,'max'=>4096,'help'=>'Password must contain at least :min characters','helpReplace'=>['min'=>system_number(8)]]])
@include('frontend.registration.field', ['field'=>['name'=>'password_confirmation','label'=>'Confirm password','type'=>'password','required'=>true,'max'=>4096]])
</div></section>@endunless
<section class="form-section" id="registration-declaration"><h2 class="section-title"><i class="fa-solid fa-file-signature text-primary"></i> {{ ui('শপথ ও ঘোষণা') }}</h2>
<label class="declare-box" for="registration-declaration-check"><input class="form-check-input" type="checkbox" id="registration-declaration-check" name="declaration" value="1" @checked(old('declaration')) required><span>{{ $systemSettings[app()->getLocale() === 'en' ? 'registration_oath_en' : 'registration_oath_bn'] }}</span></label>
@error('declaration')<span class="text-danger d-block">{{ $message }}</span>@enderror
</section>
<div class="form-actions mt-4 pt-3 border-top"><a href="{{ route($isCorrection ? 'frontend.profile' : 'home') }}" class="btn btn-outline-secondary">{{ ui('ফিরে যান') }}</a>@unless($isCorrection)<button type="submit" formaction="{{ route('frontend.registration.draft') }}" formnovalidate class="btn btn-outline-primary"><i class="fa-regular fa-floppy-disk"></i> {{ ui('Save draft') }}</button>@endunless<button type="submit" class="btn btn-primary px-4"><i class="fa-solid fa-paper-plane"></i> {{ ui($isCorrection ? 'Submit corrections' : 'নিবন্ধন জমা দিন') }}</button></div>
</form>@if(!$isCorrection && $registrationDraft)<form id="discardRegistrationDraft" method="POST" action="{{ route('frontend.registration.draft.discard') }}">@csrf @method('DELETE')</form>@endif</div></div><div class="col-xl-3 col-lg-12 order-3">
                        
                        <div class="reg-widget widget-id-preview mb-4">
                            <div class="widget-header">
                                <i class="fa-regular fa-id-card"></i> {{ ui('সদস্য পরিচয়পত্র (নমুনা)') }}
                                <span class="live-badge"><i></i> {{ ui('লাইভ প্রিভিউ') }}</span>
                            </div>

                            <div class="id-wrap">
                                <article class="id-card" aria-label="{{ ui('সদস্য পরিচয়পত্রের নমুনা') }}">

                                    
                                    <div class="id-top">
                                        <figure class="id-leader">
                                            <img src="{{ asset('assets/frontend/sko/assets/images/leaders/leader-01.jpg') }}" alt="{{ ui('চেয়ারম্যান') }}" loading="lazy" onerror="this.style.visibility='hidden'">
                                            <figcaption>{{ ui('চেয়ারম্যান') }}</figcaption>
                                        </figure>
                                        <div class="id-brand">
                                            <img src="{{ $systemBranding['logo_url'] }}" alt="SKO">
                                            <h4>{{ $systemSettings['system_name'] }}</h4>
                                            <p>{{ ui('কেন্দ্রীয় সংগঠন ও সমন্বিত ব্যবস্থাপনা') }}</p>
                                        </div>
                                        <figure class="id-leader">
                                            <img src="{{ asset('assets/frontend/sko/assets/images/leaders/leader-02.jpg') }}" alt="{{ ui('মহাসচিব') }}" loading="lazy" onerror="this.style.visibility='hidden'">
                                            <figcaption>{{ ui('মহাসচিব') }}</figcaption>
                                        </figure>
                                    </div>

                                    <div class="id-ribbon"><span>{{ ui('সদস্য পরিচয়পত্র') }}</span></div>

                                    
                                    <div class="id-main">
                                        <div class="id-side">
                                            <div class="id-photo">
                                                <img id="pvPhoto" src="{{ $isCorrection && $correctingMember->photo_path ? asset($correctingMember->photo_path) : asset('assets/frontend/sko/assets/images/member/ec-01.jpg') }}" alt="{{ ui('সদস্যের ছবি') }}" onerror="this.style.visibility='hidden'">
                                            </div>
                                            <div class="id-qr">
                                                <div class="id-qr-code" id="pvQr" aria-label="{{ ui('নমুনা QR') }}"><i class="fa-solid fa-qrcode" aria-hidden="true"></i></div>
                                                <span>{{ ui('নমুনা পরিচয়পত্র') }}</span>
                                            </div>
                                        </div>

                                        <dl class="id-info">
                                            <div><dt>{{ ui('নাম') }}</dt>
                                                <dd id="pvName" data-default="{{ ui('মো: আব্দুল করিম') }}">{{ ui('মো: আব্দুল করিম') }}</dd>
                                            </div>
                                            <div><dt>{{ ui('পিতার নাম') }}</dt>
                                                <dd id="pvFather" data-default="{{ ui('মো: রফিকুল ইসলাম') }}">{{ ui('মো: রফিকুল ইসলাম') }}</dd>
                                            </div>
                                            <div><dt>{{ ui('শিক্ষা প্রতিষ্ঠান') }}</dt>
                                                <dd id="pvInstitute" data-default="{{ ui('ঢাকা কলেজ, ঢাকা') }}">{{ ui('ঢাকা কলেজ, ঢাকা') }}</dd>
                                            </div>
                                            <div><dt>{{ ui('পদবী') }}</dt>
                                                <dd id="pvDesignation" data-default="{{ ui('প্রভাষক') }}">{{ ui('প্রভাষক') }}</dd>
                                            </div>
                                            <div><dt>{{ ui('ইনডেক্স নম্বর') }}</dt>
                                                <dd id="pvIndex" data-default="{{ system_number(12345) }}">{{ system_number(12345) }}</dd>
                                            </div>
                                            <div class="id-num"><dt>{{ ui('সদস্য নম্বর') }}</dt>
                                                <dd id="pvMember">{{ $isCorrection ? $correctingMember->member_code : ui('নমুনা') }}</dd>
                                            </div>
                                            <div><dt>{{ ui('সাংগঠনিক পদবী') }}</dt>
                                                <dd id="pvOrgPost" data-default="{{ ui('জেলা সাধারণ সম্পাদক') }}">{{ ui('জেলা সাধারণ সম্পাদক') }}</dd>
                                            </div>
                                            <div><dt>{{ ui('মেয়াদ') }}</dt>
                                                <dd>{{ ui('অনুমোদনের পর') }}</dd>
                                            </div>
                                        </dl>
                                    </div>

                                    
                                    <div class="id-foot">
                                        <div class="id-sign">
                                            <span>{{ ui('চেয়ারম্যান') }}</span>
                                            <small>{{ ui('শিক্ষক কর্মচারী ঐক্য জোট (SKO)') }}</small>
                                        </div>
                                        <img class="id-seal" src="{{ asset('assets/frontend/sko/assets/images/seal.png') }}" alt="{{ ui('SKO সিল') }}" onerror="this.style.visibility='hidden'">
                                        <div class="id-sign">
                                            <span>{{ ui('মহাসচিব') }}</span>
                                            <small>{{ ui('শিক্ষক কর্মচারী ঐক্য জোট (SKO)') }}</small>
                                        </div>
                                    </div>
                                    <div class="id-wave"></div>
                                </article>

                                <p class="id-note">
                                    <i class="fa-solid fa-circle-info"></i> {{ ui('ফরম পূরণ করলে কার্ডের তথ্য স্বয়ংক্রিয়ভাবে আপডেট হবে। এটি শুধু নমুনা।') }}
                                </p>
                            </div>
                        </div>

                        
                        <div class="reg-widget widget-benefits">
                            <div class="widget-header bg-dark-blue text-white">
                                <i class="fa-regular fa-id-badge"></i> {{ ui('নিবন্ধনের পর আপনি যা পাবেন') }}
                            </div>
                            <ul class="benefit-list">
                                <li><i class="fa-solid fa-circle-check text-success"></i> {{ ui('সদস্য নম্বর') }}</li>
                                <li><i class="fa-solid fa-circle-check text-success"></i> {{ ui('ডিজিটাল সদস্য পরিচয়পত্র (QR কোডসহ)') }}</li>
                                <li><i class="fa-solid fa-circle-check text-success"></i> {{ ui('প্রিন্টযোগ্য রিপোর্ট (চেয়ারম্যান ও মহাসচিবের স্বাক্ষরহ)') }}</li>
                                <li><i class="fa-solid fa-circle-check text-success"></i> {{ ui('মেয়াদসহ বৈধ সদস্যপদ') }}</li>
                            </ul>
                        </div>
                    </div></div></div></section>
</main>
@endsection
@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcode-generator/1.4.4/qrcode.min.js" defer></script>
<script src="{{ asset('assets/frontend/sko/js/member-registration.js') }}" defer></script>
@endpush

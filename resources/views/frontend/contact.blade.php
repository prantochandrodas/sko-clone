@extends('layouts.sko')
@php($form = $sections->get('form', collect())->first())
@php($subjects = $sections->get('subject', collect()))
@section('title', $banner?->localized('title') ?: ui('Contact'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/sko/css/contact.css') }}">
@endpush
@section('content')
    <main class="contact-page">
        <section class="about-hero">
            @if ($banner?->banner_image)
                <img class="about-hero-bg" src="{{ asset($banner->banner_image) }}" alt="" width="1920" height="500"
                    fetchpriority="high" decoding="async">
            @endif
            <div class="container px-lg-4">
                <nav aria-label="{{ ui('Breadcrumb') }}">
                    <ol class="breadcrumb about-breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i>
                                {{ ui('Home') }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ ui('Contact') }}</li>
                    </ol>
                </nav>
                <div data-no-translate>
                    <h1 class="hero-title">{{ $banner?->localized('title') ?: ui('Contact') }}</h1>
                    <p class="hero-subtitle">{{ $banner?->localized('subtitle') }}</p>
                </div>
            </div>
        </section>
        <section class="contact-main">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-3 col-md-12">
                        <div class="contact-info-card" data-no-translate>
                            @if ($contact?->localized('address'))
                                <div class="info-item">
                                    <div class="info-icon"><i class="fa-solid fa-location-dot"></i></div>
                                    <div class="info-text">
                                        <h5>{{ $contact->localized('office_title') ?: ui('Address') }}</h5>
                                        <p style="white-space:pre-line">{{ $contact->localized('address') }}</p>
                                    </div>
                                </div>
                            @endif
                            @if ($contact?->contact_number)
                                <div class="info-item">
                                    <div class="info-icon"><i class="fa-solid fa-phone"></i></div>
                                    <div class="info-text">
                                        <h5>{{ ui('Phone') }}</h5>
                                        <p><a
                                                href="tel:{{ preg_replace('/[^+0-9]/', '', $contact->contact_number) }}">{{ $contact->contact_number }}</a>
                                        </p>
                                    </div>
                                </div>
                            @endif
                            @if ($contact?->email)
                                <div class="info-item">
                                    <div class="info-icon"><i class="fa-solid fa-envelope"></i></div>
                                    <div class="info-text">
                                        <h5>{{ ui('Email') }}</h5>
                                        <p><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></p>
                                    </div>
                                </div>
                            @endif
                            @if ($contact?->localized('office_hours'))
                                <div class="info-item">
                                    <div class="info-icon"><i class="fa-solid fa-clock"></i></div>
                                    <div class="info-text">
                                        <h5>{{ ui('Office hours') }}</h5>
                                        <p style="white-space:pre-line">{{ $contact->localized('office_hours') }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    @if ($form && $subjects->isNotEmpty())
                        <div class="col-lg-5 col-md-12">
                            <div class="contact-form-card">
                                <div class="form-header"><i class="fa-solid fa-paper-plane"></i>
                                    <div data-no-translate>
                                        <h3>{{ $form->localized('title') }}</h3>
                                        <p>{{ $form->localized('subtitle') }}</p>
                                    </div>
                                </div>
                                @if ($errors->any())
                                    <div class="alert alert-danger" role="alert">
                                        @foreach ($errors->all() as $error)
                                            <div>{{ $error }}</div>
                                        @endforeach
                                    </div>
                                @endif
                                <form id="contactForm" method="POST" action="{{ route('frontend.contact.store') }}">@csrf
                                    <div class="row g-3">
                                        @foreach (['name' => ['Your name', 'text', 150, true], 'phone' => ['Mobile number', 'tel', 20, true], 'email' => ['Email optional', 'email', 255, false]] as $field => $config)
                                            <div class="col-md-6"><label class="form-label"
                                                    for="contact-{{ $field }}">{{ ui($config[0]) }} @if ($config[3])
                                                        <span class="text-danger">*</span>
                                                    @endif
                                                </label>
                                                <div class="input-group"><span class="input-group-text"><i
                                                            class="fa-solid {{ $field === 'name' ? 'fa-user' : ($field === 'phone' ? 'fa-phone' : 'fa-envelope') }}"></i></span><input
                                                        id="contact-{{ $field }}" name="{{ $field }}"
                                                        type="{{ $config[1] }}" class="form-control"
                                                        maxlength="{{ $config[2] }}"
                                                        value="{{ is_string(old($field)) ? old($field) : '' }}"
                                                        @required($config[3])></div>
                                            </div>
                                        @endforeach
                                        <div class="col-md-6"><label class="form-label"
                                                for="contact-subject">{{ ui('Subject') }} <span
                                                    class="text-danger">*</span></label><select id="contact-subject"
                                                name="subject_id" class="form-select" required>
                                                <option value="">{{ ui('Select a subject') }}</option>
                                                @foreach ($subjects as $subject)
                                                    <option value="{{ $subject->id }}" @selected(old('subject_id') == $subject->id)>
                                                        {{ $subject->localized('title') }}</option>
                                                @endforeach
                                            </select></div>
                                        <div class="col-12"><label for="contact-message"
                                                class="form-label">{{ ui('Message') }} <span
                                                    class="text-danger">*</span></label>
                                            <textarea id="contact-message" name="message" class="form-control" rows="5" minlength="10" maxlength="5000"
                                                required>{{ is_string(old('message')) ? old('message') : '' }}</textarea>
                                        </div>
                                        <div class="col-12"><button type="submit" class="btn btn-submit w-100"><i
                                                    class="fa-solid fa-paper-plane"></i> {{ ui('Send message') }}</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif
                    @if ($contact && ($contact->map_embed_url || $contact->map_redirect_url))
                        <div class="col-lg-4 col-md-12">
                            <div class="contact-map-card">
                                <div class="map-header"><i class="fa-solid fa-map-location-dot"></i>
                                    <h3 data-no-translate>{{ $contact->localized('location_title') ?: ui('Our Location') }}
                                    </h3>
                                </div>
                                @if ($contact->map_embed_url)
                                    <div class="map-wrapper"><iframe src="{{ $contact->map_embed_url }}"
                                            title="{{ $contact->localized('location_title') }}" width="100%"
                                            height="100%" style="border:0" allowfullscreen loading="lazy"
                                            referrerpolicy="no-referrer-when-downgrade"></iframe></div>
                                @endif
                                @if ($contact->map_redirect_url)
                                    <a href="{{ $contact->map_redirect_url }}" target="_blank" rel="noopener noreferrer"
                                        class="btn btn-map w-100 mt-3"><i class="fa-solid fa-map me-2"></i>
                                        {{ ui('View on Google Maps') }}</a>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
                @if ($socials->isNotEmpty() || $sections->get('website', collect())->isNotEmpty())
                    <div class="social-bar">
                        <div class="social-title"><i class="fa-solid fa-share-nodes"></i>
                            {{ ui('Other contact channels') }}</div>
                        <div class="social-links-wrap" data-no-translate>
                            @foreach ($socials as $social)
                                <a href="{{ $social->link }}" target="_blank" rel="noopener noreferrer"
                                    class="social-link"><i class="{{ $social->iconClass('fa-facebook-f') }}"></i>
                                    {{ $social->localized('title') }}</a>
                            @endforeach
                            @foreach ($sections->get('website', collect()) as $website)
                                <a href="{{ $website->link }}" target="_blank" rel="noopener noreferrer"
                                    class="social-link web"><i class="fa-solid fa-globe"></i>
                                    {{ $website->localized('title') }}</a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>
    </main>
@endsection

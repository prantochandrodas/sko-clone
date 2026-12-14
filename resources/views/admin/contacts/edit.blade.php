@extends('layouts.admin')
@section('title', ui('Edit contact'))

@section('content')
    <div class="design-page website-editor-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'Edit contact',
            'section' => 'Website',
            'subtitle' => 'Manage office contact details, hours, and locations in Bangla and English',
            'icon' => 'fa-globe',
        ])

        <div class="website-editor-heading">
            <div>
                <span class="website-type-badge">
                    <i class="fa-solid fa-layer-group"></i> {{ ui('Contacts') }}
                </span>
                <p>{{ ui('Update the office details for both languages') }}</p>
            </div>
            @can('contacts.view')
                <a class="design-button light" href="{{ route('admin.contacts.index') }}">
                    <i class="fa-solid fa-arrow-left"></i> {{ ui('Back to list') }}
                </a>
            @endcan
        </div>

        <form class="website-editor" method="POST" action="{{ route('admin.contacts.update', $contact->id) }}">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="website-errors" role="alert">
                    <strong><i class="fa-solid fa-circle-exclamation"></i>
                        {{ ui('Please check the highlighted fields') }}</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="website-editor-layout">
                <div class="website-editor-main">
                    <section class="website-form-card">
                        <header>
                            <span class="website-section-icon"><i class="fa-solid fa-language"></i></span>
                            <div>
                                <h2>{{ ui('Bilingual office & location details') }}</h2>
                                <p>{{ ui('Write the office title, address, hours, and location title for both languages') }}
                                </p>
                            </div>
                        </header>

                        <div class="website-language-grid">
                            @foreach (['bn' => 'Bangla', 'en' => 'English'] as $locale => $language)
                                <div class="website-language-column" lang="{{ $locale }}">
                                    <div class="website-language-heading">
                                        <span>{{ strtoupper($locale) }}</span>
                                        <h3>{{ ui($language) }}</h3>
                                    </div>

                                    <label class="md-field" for="office-title-{{ $locale }}">
                                        <span class="website-field-label">{{ ui('Office title') }}</span>
                                        <input id="office-title-{{ $locale }}"
                                            name="office_title_{{ $locale }}"
                                            value="{{ old('office_title_' . $locale, $contact->{'office_title_' . $locale}) }}"
                                            maxlength="255" @error('office_title_' . $locale) aria-invalid="true" @enderror>
                                        @error('office_title_' . $locale)
                                            <small class="md-error">{{ $message }}</small>
                                        @enderror
                                    </label>

                                    <label class="md-field" for="address-{{ $locale }}">
                                        <span class="website-field-label">{{ ui('Address') }}</span>
                                        <textarea id="address-{{ $locale }}" name="address_{{ $locale }}" rows="3">{{ old('address_' . $locale, $contact->{'address_' . $locale}) }}</textarea>
                                        @error('address_' . $locale)
                                            <small class="md-error">{{ $message }}</small>
                                        @enderror
                                    </label>

                                    <label class="md-field" for="office-hours-{{ $locale }}">
                                        <span class="website-field-label">{{ ui('Office hours') }}</span>
                                        <textarea id="office-hours-{{ $locale }}" name="office_hours_{{ $locale }}" rows="3">{{ old('office_hours_' . $locale, $contact->{'office_hours_' . $locale}) }}</textarea>
                                        @error('office_hours_' . $locale)
                                            <small class="md-error">{{ $message }}</small>
                                        @enderror
                                    </label>

                                    <label class="md-field" for="location-title-{{ $locale }}">
                                        <span class="website-field-label">{{ ui('Location title') }}</span>
                                        <input id="location-title-{{ $locale }}"
                                            name="location_title_{{ $locale }}"
                                            value="{{ old('location_title_' . $locale, $contact->{'location_title_' . $locale}) }}"
                                            maxlength="255"
                                            @error('location_title_' . $locale) aria-invalid="true" @enderror>
                                        @error('location_title_' . $locale)
                                            <small class="md-error">{{ $message }}</small>
                                        @enderror
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <section class="website-form-card">
                        <header>
                            <span class="website-section-icon"><i class="fa-solid fa-phone"></i></span>
                            <div>
                                <h2>{{ ui('Phone & email contacts') }}</h2>
                                <p>{{ ui('Add primary and support contact channels') }}</p>
                            </div>
                        </header>

                        <div class="website-language-grid">
                            <div class="website-language-column">
                                <label class="md-field" for="contact-number">
                                    <span class="website-field-label">{{ ui('Contact number') }}</span>
                                    <input id="contact-number" name="contact_number"
                                        value="{{ old('contact_number', $contact->contact_number) }}" maxlength="30">
                                    @error('contact_number')
                                        <small class="md-error">{{ $message }}</small>
                                    @enderror
                                </label>

                                <label class="md-field" for="email">
                                    <span class="website-field-label">{{ ui('Email') }}</span>
                                    <input id="email" name="email" type="email"
                                        value="{{ old('email', $contact->email) }}" maxlength="255">
                                    @error('email')
                                        <small class="md-error">{{ $message }}</small>
                                    @enderror
                                </label>
                            </div>

                            <div class="website-language-column">
                                <label class="md-field" for="member-support-number">
                                    <span class="website-field-label">{{ ui('Member support number') }}</span>
                                    <input id="member-support-number" name="member_support_number"
                                        value="{{ old('member_support_number', $contact->member_support_number) }}"
                                        maxlength="30">
                                    @error('member_support_number')
                                        <small class="md-error">{{ $message }}</small>
                                    @enderror
                                </label>

                                <label class="md-field" for="support-email">
                                    <span class="website-field-label">{{ ui('Support email') }}</span>
                                    <input id="support-email" name="support_email" type="email"
                                        value="{{ old('support_email', $contact->support_email) }}" maxlength="255">
                                    @error('support_email')
                                        <small class="md-error">{{ $message }}</small>
                                    @enderror
                                </label>
                            </div>
                        </div>
                    </section>

                    <section class="website-form-card website-links-card">
                        <header>
                            <span class="website-section-icon"><i class="fa-solid fa-map-location-dot"></i></span>
                            <div>
                                <h2>{{ ui('Google Maps links') }}</h2>
                                <p>{{ ui('Provide embed and external redirect URLs for the map') }}</p>
                            </div>
                        </header>

                        <div class="website-card-body">
                            <label class="md-field" for="map-embed-url">
                                <span class="website-field-label">{{ ui('Map embed URL') }}</span>
                                <textarea id="map-embed-url" name="map_embed_url" rows="3" placeholder="https://www.google.com/maps/embed?...">{{ old('map_embed_url', $contact->map_embed_url) }}</textarea>
                                @error('map_embed_url')
                                    <small class="md-error">{{ $message }}</small>
                                @enderror
                            </label>

                            <label class="md-field" for="map-redirect-url">
                                <span class="website-field-label">{{ ui('Map redirect URL') }}</span>
                                <input id="map-redirect-url" name="map_redirect_url" type="url"
                                    value="{{ old('map_redirect_url', $contact->map_redirect_url) }}" maxlength="500"
                                    placeholder="https://maps.google.com/?q=...">
                                @error('map_redirect_url')
                                    <small class="md-error">{{ $message }}</small>
                                @enderror
                            </label>
                        </div>
                    </section>
                </div>

                <aside class="website-editor-aside">
                    <section class="website-form-card">
                        <header>
                            <span class="website-section-icon"><i class="fa-solid fa-sliders"></i></span>
                            <div>
                                <h2>{{ ui('Publishing') }}</h2>
                                <p>{{ ui('Control where and when this content appears') }}</p>
                            </div>
                        </header>

                        <div class="website-card-body">
                            <div class="md-field">
                                <label class="website-field-label" for="contact-status">{{ ui('Status') }}</label>
                                <select id="contact-status" name="is_active" class="js-select2">
                                    <option value="1" @selected((string) old('is_active', $contact->is_active) === '1')>{{ ui('Active') }}</option>
                                    <option value="0" @selected((string) old('is_active', $contact->is_active) === '0')>{{ ui('Inactive') }}</option>
                                </select>
                            </div>

                            <button class="design-button green website-save-button" type="submit">
                                <i class="fa-solid fa-check"></i> {{ ui('Save changes') }}
                            </button>
                        </div>
                    </section>
                </aside>
            </div>

            <div class="website-form-actions">
                <p><i class="fa-solid fa-circle-info"></i> {{ ui('Review both languages before saving') }}</p>
                <div>
                    @can('contacts.view')
                        <a class="design-button light" href="{{ route('admin.contacts.index') }}">{{ ui('Cancel') }}</a>
                    @endcan
                    <button type="submit" class="design-button green">
                        <i class="fa-solid fa-check"></i> {{ ui('Save changes') }}
                    </button>
                </div>
            </div>
        </form>
    </div>

    @include('admin.design.assets')
    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/admin/membership-design.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/admin/website-form.css') }}">
    @endpush
    @push('scripts')
        <script>
            jQuery(function($) {
                $('.js-select2').select2({
                    width: '100%',
                    minimumResultsForSearch: 8,
                    language: document.documentElement.lang === 'bn' ? 'bn' : 'en'
                });
            });
        </script>
    @endpush
@endsection

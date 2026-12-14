@extends('layouts.admin')
@section('title', ui('Edit guideline'))

@section('content')
    <div class="design-page website-editor-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'Edit guideline',
            'section' => 'Website',
            'subtitle' => 'Manage membership guidelines, steps, fees and rules in Bangla and English',
            'icon' => 'fa-globe',
        ])

        <div class="website-editor-heading">
            <div>
                <span class="website-type-badge">
                    <i class="fa-solid fa-list-check"></i> {{ ui('Membership guidelines') }}
                </span>
                <p>{{ ui('Fields marked with an asterisk are required') }}</p>
            </div>
            @can('membership-guidelines.view')
                <a class="design-button light" href="{{ route('admin.membership-guidelines.index') }}">
                    <i class="fa-solid fa-arrow-left"></i> {{ ui('Back to list') }}
                </a>
            @endcan
        </div>

        <form class="website-editor" method="POST"
            action="{{ route('admin.membership-guidelines.update', $guideline->id) }}">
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
                                <h2>{{ ui('Bilingual content') }}</h2>
                                <p>{{ ui('Write the content for both website languages') }}</p>
                            </div>
                        </header>

                        <div class="website-language-grid">
                            @foreach (['bn' => 'Bangla', 'en' => 'English'] as $locale => $language)
                                <div class="website-language-column" lang="{{ $locale }}">
                                    <div class="website-language-heading">
                                        <span>{{ strtoupper($locale) }}</span>
                                        <h3>{{ ui($language) }}</h3>
                                    </div>

                                    <label class="md-field" for="title-{{ $locale }}">
                                        <span class="website-field-label">{{ ui('Title') }} <em>*</em></span>
                                        <input id="title-{{ $locale }}" name="title_{{ $locale }}"
                                            value="{{ old('title_' . $locale, $guideline->{'title_' . $locale}) }}"
                                            maxlength="255" required
                                            @error('title_' . $locale) aria-invalid="true" @enderror>
                                        @error('title_' . $locale)
                                            <small class="md-error">{{ $message }}</small>
                                        @enderror
                                    </label>

                                    <label class="md-field" for="subtitle-{{ $locale }}">
                                        <span class="website-field-label">{{ ui('Subtitle') }}</span>
                                        <textarea id="subtitle-{{ $locale }}" name="subtitle_{{ $locale }}" maxlength="1000" rows="3">{{ old('subtitle_' . $locale, $guideline->{'subtitle_' . $locale}) }}</textarea>
                                        @error('subtitle_' . $locale)
                                            <small class="md-error">{{ $message }}</small>
                                        @enderror
                                    </label>

                                    <label class="md-field" for="button-text-{{ $locale }}">
                                        <span class="website-field-label">{{ ui('Button label') }}</span>
                                        <input id="button-text-{{ $locale }}" name="button_text_{{ $locale }}"
                                            value="{{ old('button_text_' . $locale, $guideline->{'button_text_' . $locale}) }}"
                                            maxlength="120">
                                        @error('button_text_' . $locale)
                                            <small class="md-error">{{ $message }}</small>
                                        @enderror
                                    </label>

                                    <div class="md-field">
                                        <label class="website-field-label"
                                            for="description-{{ $locale }}">{{ ui('Description') }}</label>
                                        <textarea id="description-{{ $locale }}" name="description_{{ $locale }}" class="js-summernote"
                                            rows="6">{{ old('description_' . $locale, $guideline->{'description_' . $locale}) }}</textarea>
                                        @error('description_' . $locale)
                                            <small class="md-error">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <section class="website-form-card website-links-card">
                        <header>
                            <span class="website-section-icon"><i class="fa-solid fa-link"></i></span>
                            <div>
                                <h2>{{ ui('Related link') }}</h2>
                                <p>{{ ui('Add an optional destination link for CTA buttons') }}</p>
                            </div>
                        </header>
                        <div class="website-card-body">
                            <label class="md-field" for="guideline-link">
                                <span class="website-field-label">{{ ui('Link') }}</span>
                                <input id="guideline-link" name="link" value="{{ old('link', $guideline->link) }}"
                                    maxlength="500" placeholder="/registration">
                                <small>{{ ui('Use a local path or an HTTP or HTTPS link') }}</small>
                                @error('link')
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
                                <label class="website-field-label" for="guideline-section">{{ ui('Section') }} <em>*</em></label>
                                <select id="guideline-section" name="section" class="js-select2" required>
                                    @foreach ($sections as $key => $label)
                                        <option value="{{ $key }}" @selected(old('section', $guideline->section) === $key)>{{ ui($label) }}</option>
                                    @endforeach
                                </select>
                                @error('section')
                                    <small class="md-error">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="md-field">
                                <label class="website-field-label" for="guideline-color">{{ ui('Card color') }}</label>
                                <select id="guideline-color" name="color_class" class="js-select2">
                                    <option value="">{{ ui('None') }}</option>
                                    @foreach ($colorClasses as $class => $label)
                                        <option value="{{ $class }}" @selected(old('color_class', $guideline->color_class) === $class)>{{ ui($label) }}</option>
                                    @endforeach
                                </select>
                                @error('color_class')
                                    <small class="md-error">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="md-field">
                                <label class="website-field-label" for="guideline-status">{{ ui('Status') }}</label>
                                <select id="guideline-status" name="is_active" class="js-select2">
                                    <option value="1" @selected((string) old('is_active', (int) $guideline->is_active) === '1')>{{ ui('Active') }}</option>
                                    <option value="0" @selected((string) old('is_active', (int) $guideline->is_active) === '0')>{{ ui('Inactive') }}</option>
                                </select>
                            </div>

                            <label class="md-field" for="sort-order">
                                <span class="website-field-label">{{ ui('Sort order') }}</span>
                                <input id="sort-order" name="sort_order" type="number" min="0" max="100000"
                                    value="{{ old('sort_order', $guideline->sort_order ?? 0) }}" required>
                                <small>{{ ui('Lower numbers appear first') }}</small>
                            </label>

                            <button class="design-button green website-save-button" type="submit">
                                <i class="fa-solid fa-check"></i> {{ ui('Save changes') }}
                            </button>
                        </div>
                    </section>

                    <section class="website-icon-card">
                        @include('partials.admin.icon-select', [
                            'item' => $guideline,
                            'defaultIcon' => 'fa-circle-check',
                        ])
                    </section>
                </aside>
            </div>

            <div class="website-form-actions">
                <p><i class="fa-solid fa-circle-info"></i> {{ ui('Review both languages before saving') }}</p>
                <div>
                    @can('membership-guidelines.view')
                        <a class="design-button light" href="{{ route('admin.membership-guidelines.index') }}">{{ ui('Cancel') }}</a>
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
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css">
    @endpush
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>
        <script>
            jQuery(function($) {
                $('.js-select2').select2({
                    width: '100%',
                    minimumResultsForSearch: 8,
                    language: document.documentElement.lang === 'bn' ? 'bn' : 'en'
                });

                $('.js-summernote').summernote({
                    height: 180,
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'italic', 'underline', 'clear']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['insert', ['link']],
                        ['view', ['codeview']]
                    ]
                });
            });
        </script>
    @endpush
@endsection

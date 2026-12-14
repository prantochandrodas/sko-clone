@php($isEdit = $membershipType->exists)
@extends('layouts.admin')
@section('title', ui($isEdit ? 'Edit membership type' : 'Add membership type'))

@section('content')
    <div class="design-page website-editor-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => $isEdit ? 'Edit membership type' : 'Add membership type',
            'section' => 'System settings',
            'subtitle' => 'Manage membership types in Bangla and English',
            'icon' => 'fa-id-card',
        ])

        <div class="website-editor-heading">
            <div>
                <span class="website-type-badge">
                    <i class="fa-solid fa-id-card"></i> {{ ui('Membership types') }}
                </span>
                <p>{{ ui('Fields marked with an asterisk are required') }}</p>
            </div>
            @can('membership-types.view')
                <a class="design-button light" href="{{ route('admin.membership-types.index') }}">
                    <i class="fa-solid fa-arrow-left"></i> {{ ui('Back to list') }}
                </a>
            @endcan
        </div>

        <form class="website-editor" method="POST"
            action="{{ $isEdit ? route('admin.membership-types.update', $membershipType) : route('admin.membership-types.store') }}">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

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
                            <span class="website-section-icon"><i class="fa-solid fa-key"></i></span>
                            <div>
                                <h2>{{ ui('Identifier') }}</h2>
                                <p>{{ ui('Unique code used internally for this membership type') }}</p>
                            </div>
                        </header>

                        <div class="website-card-body">
                            <label class="md-field" for="membership-type-code">
                                <span class="website-field-label">{{ ui('Code') }} <em>*</em></span>
                                <input id="membership-type-code" name="code"
                                    value="{{ old('code', $membershipType->code) }}" maxlength="20"
                                    pattern="[a-z][a-z0-9_-]*" required @readonly($isEdit)
                                    @error('code') aria-invalid="true" @enderror>
                                @if ($isEdit)
                                    <small>{{ ui('Code cannot be changed after creation') }}</small>
                                @endif
                                @error('code')
                                    <small class="md-error">{{ $message }}</small>
                                @enderror
                            </label>
                        </div>
                    </section>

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

                                    <label class="md-field" for="name-{{ $locale }}">
                                        <span class="website-field-label">{{ ui('Name') }} <em>*</em></span>
                                        <input id="name-{{ $locale }}" name="name_{{ $locale }}"
                                            value="{{ old('name_' . $locale, $membershipType->{'name_' . $locale}) }}"
                                            maxlength="150" required
                                            @error('name_' . $locale) aria-invalid="true" @enderror>
                                        @error('name_' . $locale)
                                            <small class="md-error">{{ $message }}</small>
                                        @enderror
                                    </label>

                                    <label class="md-field" for="subtitle-{{ $locale }}">
                                        <span class="website-field-label">{{ ui('Subtitle') }}</span>
                                        <textarea id="subtitle-{{ $locale }}" name="subtitle_{{ $locale }}" rows="3" maxlength="1000"
                                            @error('subtitle_' . $locale) aria-invalid="true" @enderror>{{ old('subtitle_' . $locale, $membershipType->{'subtitle_' . $locale}) }}</textarea>
                                        @error('subtitle_' . $locale)
                                            <small class="md-error">{{ $message }}</small>
                                        @enderror
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <section class="website-form-card">
                        <header>
                            <span class="website-section-icon"><i class="fa-solid fa-palette"></i></span>
                            <div>
                                <h2>{{ ui('Display settings') }}</h2>
                                <p>{{ ui('Configure icon color and icon class') }}</p>
                            </div>
                        </header>

                        <div class="website-card-body">
                            <div class="md-field">
                                <label class="website-field-label" for="color-class">{{ ui('Icon color') }}
                                    <em>*</em></label>
                                <select id="color-class" name="color_class" class="js-select2" required>
                                    @foreach ($colorClasses as $class => $label)
                                        <option value="{{ $class }}" @selected(old('color_class', $membershipType->color_class ?: 'bg-blue') === $class)>
                                            {{ ui($label) }}</option>
                                    @endforeach
                                </select>
                                @error('color_class')
                                    <small class="md-error">{{ $message }}</small>
                                @enderror
                            </div>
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
                                <label class="website-field-label" for="membership-type-status">{{ ui('Status') }}</label>
                                <select id="membership-type-status" name="is_active" class="js-select2">
                                    <option value="1" @selected((string) old('is_active', (int) $membershipType->is_active) === '1')>{{ ui('Active') }}</option>
                                    <option value="0" @selected((string) old('is_active', (int) $membershipType->is_active) === '0')>{{ ui('Inactive') }}</option>
                                </select>
                                @error('is_active')
                                    <small class="md-error">{{ $message }}</small>
                                @enderror
                            </div>

                            <label class="md-field" for="sort-order">
                                <span class="website-field-label">{{ ui('Sort order') }}</span>
                                <input id="sort-order" name="sort_order" type="number" min="0" max="100000"
                                    value="{{ old('sort_order', $membershipType->sort_order ?? 0) }}" required>
                                <small>{{ ui('Lower numbers appear first') }}</small>
                                @error('sort_order')
                                    <small class="md-error">{{ $message }}</small>
                                @enderror
                            </label>

                            <button class="design-button green website-save-button" type="submit">
                                <i class="fa-solid fa-check"></i> {{ ui($isEdit ? 'Save changes' : 'Create content') }}
                            </button>
                        </div>
                    </section>

                    <section class="website-icon-card">
                        @include('partials.admin.icon-select', [
                            'item' => $membershipType,
                            'defaultIcon' => 'fa-circle-check',
                        ])
                    </section>
                </aside>
            </div>

            <div class="website-form-actions">
                <p><i class="fa-solid fa-circle-info"></i> {{ ui('Review both languages before saving') }}</p>
                <div>
                    @can('membership-types.view')
                        <a class="design-button light"
                            href="{{ route('admin.membership-types.index') }}">{{ ui('Cancel') }}</a>
                    @endcan
                    <button type="submit" class="design-button green">
                        <i class="fa-solid fa-check"></i> {{ ui($isEdit ? 'Save changes' : 'Create content') }}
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

@extends('layouts.admin')
@section('title', ui($category->exists ? 'Edit central instruction category' : 'Add central instruction category'))

@section('content')
    <div class="design-page website-editor-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => $category->exists ? 'Edit central instruction category' : 'Add central instruction category',
            'section' => 'Website',
            'subtitle' => 'Manage central instruction categories, icons and badges in Bangla and English',
            'icon' => 'fa-globe',
        ])

        <div class="website-editor-heading">
            <div>
                <span class="website-type-badge">
                    <i class="fa-solid fa-folder-open"></i> {{ ui('Central instruction categories') }}
                </span>
                <p>{{ ui('Fields marked with an asterisk are required') }}</p>
            </div>
            @can('central-instruction-categories.view')
                <a class="design-button light" href="{{ route('admin.central-instruction-categories.index') }}">
                    <i class="fa-solid fa-arrow-left"></i> {{ ui('Back to list') }}
                </a>
            @endcan
        </div>

        <form class="website-editor" method="POST"
            action="{{ $category->exists ? route('admin.central-instruction-categories.update', $category) : route('admin.central-instruction-categories.store') }}">
            @csrf
            @if ($category->exists)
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
                                            value="{{ old('name_' . $locale, $category->{'name_' . $locale}) }}"
                                            maxlength="150" required @error('name_' . $locale) aria-invalid="true" @enderror>
                                        @error('name_' . $locale)
                                            <small class="md-error">{{ $message }}</small>
                                        @enderror
                                    </label>

                                    <label class="md-field" for="badge-{{ $locale }}">
                                        <span class="website-field-label">{{ ui('Badge label') }}</span>
                                        <input id="badge-{{ $locale }}" name="badge_{{ $locale }}"
                                            value="{{ old('badge_' . $locale, $category->{'badge_' . $locale}) }}"
                                            maxlength="80" @error('badge_' . $locale) aria-invalid="true" @enderror>
                                        @error('badge_' . $locale)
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
                                <p>{{ ui('Configure badge color and icon class') }}</p>
                            </div>
                        </header>

                        <div class="website-card-body">
                            <div class="md-field">
                                <label class="website-field-label" for="badge-class">{{ ui('Badge color') }} <em>*</em></label>
                                <select id="badge-class" name="badge_class" class="js-select2" required>
                                    @foreach ($badgeClasses as $class => $label)
                                        <option value="{{ $class }}" @selected(old('badge_class', $category->badge_class ?: 'bg-blue') === $class)>
                                            {{ ui($label) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('badge_class')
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
                                <label class="website-field-label" for="category-status">{{ ui('Status') }}</label>
                                <select id="category-status" name="is_active" class="js-select2">
                                    <option value="1" @selected((string) old('is_active', (int) $category->is_active) === '1')>{{ ui('Active') }}</option>
                                    <option value="0" @selected((string) old('is_active', (int) $category->is_active) === '0')>{{ ui('Inactive') }}</option>
                                </select>
                            </div>

                            <label class="md-field" for="sort-order">
                                <span class="website-field-label">{{ ui('Sort order') }}</span>
                                <input id="sort-order" name="sort_order" type="number" min="0" max="100000"
                                    value="{{ old('sort_order', $category->sort_order ?? 0) }}" required>
                                <small>{{ ui('Lower numbers appear first') }}</small>
                            </label>

                            <button class="design-button green website-save-button" type="submit">
                                <i class="fa-solid fa-check"></i> {{ ui($category->exists ? 'Save changes' : 'Create content') }}
                            </button>
                        </div>
                    </section>

                    <section class="website-icon-card">
                        @include('partials.admin.icon-select', [
                            'item' => $category,
                            'defaultIcon' => 'fa-file-lines',
                        ])
                    </section>
                </aside>
            </div>

            <div class="website-form-actions">
                <p><i class="fa-solid fa-circle-info"></i> {{ ui('Review both languages before saving') }}</p>
                <div>
                    @can('central-instruction-categories.view')
                        <a class="design-button light" href="{{ route('admin.central-instruction-categories.index') }}">{{ ui('Cancel') }}</a>
                    @endcan
                    <button type="submit" class="design-button green">
                        <i class="fa-solid fa-check"></i> {{ ui($category->exists ? 'Save changes' : 'Create content') }}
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

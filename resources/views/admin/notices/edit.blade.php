@extends('layouts.admin')
@section('title', ui('Edit notice'))

@section('content')
    <div class="design-page website-editor-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'Edit notice',
            'section' => 'Website',
            'subtitle' => 'Manage official notices, circulars and attachments in Bangla and English',
            'icon' => 'fa-globe',
        ])

        <div class="website-editor-heading">
            <div>
                <span class="website-type-badge">
                    <i class="fa-solid fa-bullhorn"></i> {{ ui('Notices') }}
                </span>
                <p>{{ ui('Fields marked with an asterisk are required') }}</p>
            </div>
            @can('notices.view')
                <a class="design-button light" href="{{ route('admin.notices.index') }}">
                    <i class="fa-solid fa-arrow-left"></i> {{ ui('Back to list') }}
                </a>
            @endcan
        </div>

        <form class="website-editor" method="POST" enctype="multipart/form-data"
            action="{{ route('admin.notices.update', $notice->id) }}">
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
                                            value="{{ old('title_' . $locale, $notice->{'title_' . $locale}) }}" maxlength="255"
                                            required @error('title_' . $locale) aria-invalid="true" @enderror>
                                        @error('title_' . $locale)
                                            <small class="md-error">{{ $message }}</small>
                                        @enderror
                                    </label>

                                    <div class="md-field">
                                        <label class="website-field-label"
                                            for="description-{{ $locale }}">{{ ui('Description') }}</label>
                                        <textarea id="description-{{ $locale }}" name="description_{{ $locale }}" class="js-summernote"
                                            rows="8">{{ old('description_' . $locale, $notice->{'description_' . $locale}) }}</textarea>
                                        @error('description_' . $locale)
                                            <small class="md-error">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <section class="website-form-card">
                        <header>
                            <span class="website-section-icon"><i class="fa-solid fa-file-pdf"></i></span>
                            <div>
                                <h2>{{ ui('Notice file') }}</h2>
                                <p>{{ ui('Upload a PDF or document attachment for this notice') }}</p>
                            </div>
                        </header>

                        <div class="website-card-body">
                            @if ($notice->file_path)
                                <p class="mb-2">
                                    <a class="design-button light" href="{{ asset($notice->file_path) }}" target="_blank" rel="noopener">
                                        <i class="fa-solid fa-file-pdf text-danger"></i> {{ ui('View current file') }}
                                    </a>
                                </p>
                            @endif

                            <label class="md-field" for="notice-file">
                                <span class="website-field-label">{{ ui('Attachment (PDF, DOC, DOCX)') }}</span>
                                <input id="notice-file" name="file" type="file"
                                    accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document">
                                <small>{{ ui('Maximum file size 10 MB') }}</small>
                                @error('file')
                                    <small class="md-error">{{ $message }}</small>
                                @enderror
                            </label>

                            @if ($notice->file_path)
                                <p class="website-field-help">{{ ui('Leave empty to keep the current file') }}</p>
                                <label style="display:flex;align-items:center;gap:8px;margin-top:8px;font-size:12px;">
                                    <input type="checkbox" name="remove_file" value="1" @checked(old('remove_file'))>
                                    <span>{{ ui('Remove current file') }}</span>
                                </label>
                            @endif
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
                                <label class="website-field-label" for="notice-category">{{ ui('Notice category') }} <em>*</em></label>
                                <select id="notice-category" name="notice_category_id" class="js-select2" required>
                                    <option value="">{{ ui('Select category') }}</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" @selected((string) old('notice_category_id', $notice->notice_category_id) === (string) $category->id)>
                                            {{ $category->localized('name') }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('notice_category_id')
                                    <small class="md-error">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="md-field">
                                <label class="website-field-label" for="notice-organization">{{ ui('Organization') }}</label>
                                <select id="notice-organization" name="organization_id" class="js-select2">
                                    <option value="">{{ ui('Central SKO') }}</option>
                                    @foreach ($organizations as $organization)
                                        <option value="{{ $organization->id }}" @selected((string) old('organization_id', $notice->organization_id) === (string) $organization->id)>
                                            {{ app()->getLocale() === 'en' ? ($organization->name_en ?: $organization->name_bn) : $organization->name_bn }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('organization_id')
                                    <small class="md-error">{{ $message }}</small>
                                @enderror
                            </div>

                            <label class="md-field" for="circular-no">
                                <span class="website-field-label">{{ ui('Circular number') }} <em>*</em></span>
                                <input id="circular-no" name="circular_no" value="{{ old('circular_no', $notice->circular_no) }}"
                                    maxlength="120" placeholder="SKO/Notice-129/2026" required
                                    @error('circular_no') aria-invalid="true" @enderror>
                                @error('circular_no')
                                    <small class="md-error">{{ $message }}</small>
                                @enderror
                            </label>

                            <label class="md-field" for="published-date">
                                <span class="website-field-label">{{ ui('Publication date') }} <em>*</em></span>
                                <input id="published-date" name="published_date" type="date"
                                    value="{{ old('published_date', $notice->published_date ? $notice->published_date->format('Y-m-d') : today()->toDateString()) }}"
                                    required>
                                @error('published_date')
                                    <small class="md-error">{{ $message }}</small>
                                @enderror
                            </label>

                            <div class="md-field">
                                <label class="website-field-label" for="notice-important">{{ ui('Important notice') }}</label>
                                <select id="notice-important" name="is_important" class="js-select2">
                                    <option value="0" @selected((string) old('is_important', (int) $notice->is_important) === '0')>{{ ui('No') }}</option>
                                    <option value="1" @selected((string) old('is_important', (int) $notice->is_important) === '1')>{{ ui('Yes') }}</option>
                                </select>
                            </div>

                            <div class="md-field">
                                <label class="website-field-label" for="notice-new">{{ ui('Mark as new') }}</label>
                                <select id="notice-new" name="is_new" class="js-select2">
                                    <option value="1" @selected((string) old('is_new', (int) $notice->is_new) === '1')>{{ ui('Yes') }}</option>
                                    <option value="0" @selected((string) old('is_new', (int) $notice->is_new) === '0')>{{ ui('No') }}</option>
                                </select>
                            </div>

                            <div class="md-field">
                                <label class="website-field-label" for="notice-status">{{ ui('Status') }}</label>
                                <select id="notice-status" name="is_active" class="js-select2">
                                    <option value="1" @selected((string) old('is_active', (int) $notice->is_active) === '1')>{{ ui('Active') }}</option>
                                    <option value="0" @selected((string) old('is_active', (int) $notice->is_active) === '0')>{{ ui('Inactive') }}</option>
                                </select>
                            </div>

                            <label class="md-field" for="sort-order">
                                <span class="website-field-label">{{ ui('Sort order') }}</span>
                                <input id="sort-order" name="sort_order" type="number" min="0" max="100000"
                                    value="{{ old('sort_order', $notice->sort_order ?? 0) }}" required>
                                <small>{{ ui('Lower numbers appear first') }}</small>
                            </label>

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
                    @can('notices.view')
                        <a class="design-button light" href="{{ route('admin.notices.index') }}">{{ ui('Cancel') }}</a>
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
                    height: 220,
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

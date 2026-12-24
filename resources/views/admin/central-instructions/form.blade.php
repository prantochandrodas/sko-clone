@extends('layouts.admin')
@section('title', ui($instruction->exists ? 'Edit central instruction' : 'Add central instruction'))

@section('content')
    <div class="design-page website-editor-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => $instruction->exists ? 'Edit central instruction' : 'Add central instruction',
            'section' => 'Website',
            'subtitle' => 'Manage official policies, circulars, directives and attachments in Bangla and English',
            'icon' => 'fa-globe',
        ])

        <div class="website-editor-heading">
            <div>
                <span class="website-type-badge">
                    <i class="fa-solid fa-file-signature"></i> {{ ui('Central instructions') }}
                </span>
                <p>{{ ui('Fields marked with an asterisk are required') }}</p>
            </div>
            @can('central-instructions.view')
                <a class="design-button light" href="{{ route('admin.central-instructions.index') }}">
                    <i class="fa-solid fa-arrow-left"></i> {{ ui('Back to list') }}
                </a>
            @endcan
        </div>

        <form class="website-editor" method="POST" enctype="multipart/form-data"
            action="{{ $instruction->exists ? route('admin.central-instructions.update', $instruction) : route('admin.central-instructions.store') }}">
            @csrf
            @if ($instruction->exists)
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

                                    <label class="md-field" for="title-{{ $locale }}">
                                        <span class="website-field-label">{{ ui('Title') }} <em>*</em></span>
                                        <input id="title-{{ $locale }}" name="title_{{ $locale }}"
                                            value="{{ old('title_' . $locale, $instruction->{'title_' . $locale}) }}"
                                            maxlength="255" required
                                            @error('title_' . $locale) aria-invalid="true" @enderror>
                                        @error('title_' . $locale)
                                            <small class="md-error">{{ $message }}</small>
                                        @enderror
                                    </label>

                                    <div class="md-field">
                                        <label class="website-field-label"
                                            for="description-{{ $locale }}">{{ ui('Description') }}</label>
                                        <textarea id="description-{{ $locale }}" name="description_{{ $locale }}" class="js-summernote"
                                            rows="8">{{ old('description_' . $locale, $instruction->{'description_' . $locale}) }}</textarea>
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
                                <h2>{{ ui('Directive file') }}</h2>
                                <p>{{ ui('Upload a PDF or document attachment for this instruction') }}</p>
                            </div>
                        </header>

                        <div class="website-card-body">
                            @if ($instruction->file_path)
                                <p class="mb-2">
                                    <a class="design-button light" href="{{ asset($instruction->file_path) }}"
                                        target="_blank" rel="noopener">
                                        <i class="fa-solid fa-file-pdf text-danger"></i> {{ ui('View current file') }}
                                    </a>
                                </p>
                                <label class="d-inline-flex align-items-center gap-2 mb-3">
                                    <input type="checkbox" name="remove_file" value="1">
                                    <span>{{ ui('Remove current file') }}</span>
                                </label>
                            @endif

                            <label class="md-field" for="instruction-file">
                                <span class="website-field-label">{{ ui('Attachment (PDF, DOC, DOCX)') }}</span>
                                <input id="instruction-file" name="file" type="file"
                                    accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document">
                                <small>{{ ui('Maximum file size 10 MB') }}</small>
                                @error('file')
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
                                <label class="website-field-label" for="instruction-category">{{ ui('Category') }}
                                    <em>*</em></label>
                                <select id="instruction-category" name="central_instruction_category_id" class="js-select2"
                                    required>
                                    <option value="">{{ ui('Select category') }}</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" @selected((string) old('central_instruction_category_id', $instruction->central_instruction_category_id) === (string) $category->id)>
                                            {{ $category->localized('name') }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('central_instruction_category_id')
                                    <small class="md-error">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="md-field">
                                <label class="website-field-label"
                                    for="instruction-target-scope">{{ ui('Target organization') }} <em>*</em></label>
                                <select id="instruction-target-scope" name="target_scope" class="js-select2" required>
                                    @foreach ($targetScopes as $scope => $label)
                                        <option value="{{ $scope }}" @selected(old('target_scope', $instruction->target_scope ?: 'central') === $scope)>
                                            {{ ui($label) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('target_scope')
                                    <small class="md-error">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="md-field">
                                <label class="website-field-label"
                                    for="instruction-organization">{{ ui('Specific organization') }}</label>
                                <select id="instruction-organization" name="organization_id" class="js-select2">
                                    <option value="">{{ ui('Central SKO') }}</option>
                                    @foreach ($organizations as $organization)
                                        <option value="{{ $organization->id }}" @selected((string) old('organization_id', $instruction->organization_id) === (string) $organization->id)>
                                            {{ app()->getLocale() === 'en' ? ($organization->name_en ?: $organization->name_bn) : $organization->name_bn }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('organization_id')
                                    <small class="md-error">{{ $message }}</small>
                                @enderror
                            </div>

                            <label class="md-field" for="reference-no">
                                <span class="website-field-label">{{ ui('Reference number') }} <em>*</em></span>
                                <input id="reference-no" name="reference_no"
                                    value="{{ old('reference_no', $instruction->reference_no) }}" maxlength="120"
                                    placeholder="SKO/Dir-048/2026" required
                                    @error('reference_no') aria-invalid="true" @enderror>
                                @error('reference_no')
                                    <small class="md-error">{{ $message }}</small>
                                @enderror
                            </label>

                            <label class="md-field" for="issued-date">
                                <span class="website-field-label">{{ ui('Issued date') }} <em>*</em></span>
                                <input id="issued-date" name="issued_date" type="date"
                                    value="{{ old('issued_date', optional($instruction->issued_date)->toDateString() ?? today()->toDateString()) }}"
                                    required>
                                @error('issued_date')
                                    <small class="md-error">{{ $message }}</small>
                                @enderror
                            </label>

                            <div class="md-field">
                                <label class="website-field-label"
                                    for="instruction-status">{{ ui('Instruction status') }} <em>*</em></label>
                                <select id="instruction-status" name="instruction_status" class="js-select2" required>
                                    @foreach ($statuses as $value => $label)
                                        <option value="{{ $value }}" @selected(old('instruction_status', $instruction->instruction_status ?: 'active') === $value)>
                                            {{ ui($label) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('instruction_status')
                                    <small class="md-error">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="md-field">
                                <label class="website-field-label"
                                    for="instruction-important">{{ ui('Important instruction') }}</label>
                                <select id="instruction-important" name="is_important" class="js-select2">
                                    <option value="0" @selected((string) old('is_important', (int) $instruction->is_important) === '0')>{{ ui('No') }}</option>
                                    <option value="1" @selected((string) old('is_important', (int) $instruction->is_important) === '1')>{{ ui('Yes') }}</option>
                                </select>
                            </div>

                            <div class="md-field">
                                <label class="website-field-label" for="instruction-new">{{ ui('Mark as new') }}</label>
                                <select id="instruction-new" name="is_new" class="js-select2">
                                    <option value="1" @selected((string) old('is_new', (int) $instruction->is_new) === '1')>{{ ui('Yes') }}</option>
                                    <option value="0" @selected((string) old('is_new', (int) $instruction->is_new) === '0')>{{ ui('No') }}</option>
                                </select>
                            </div>

                            <div class="md-field">
                                <label class="website-field-label"
                                    for="instruction-visibility">{{ ui('Visibility') }}</label>
                                <select id="instruction-visibility" name="is_active" class="js-select2">
                                    <option value="1" @selected((string) old('is_active', (int) $instruction->is_active) === '1')>{{ ui('Active') }}</option>
                                    <option value="0" @selected((string) old('is_active', (int) $instruction->is_active) === '0')>{{ ui('Inactive') }}</option>
                                </select>
                            </div>

                            <label class="md-field" for="sort-order">
                                <span class="website-field-label">{{ ui('Sort order') }}</span>
                                <input id="sort-order" name="sort_order" type="number" min="0" max="100000"
                                    value="{{ old('sort_order', $instruction->sort_order ?? 0) }}" required>
                                <small>{{ ui('Lower numbers appear first') }}</small>
                            </label>

                            <button class="design-button green website-save-button" type="submit">
                                <i class="fa-solid fa-check"></i>
                                {{ ui($instruction->exists ? 'Save changes' : 'Create content') }}
                            </button>
                        </div>
                    </section>
                </aside>
            </div>

            <div class="website-form-actions">
                <p><i class="fa-solid fa-circle-info"></i> {{ ui('Review both languages before saving') }}</p>
                <div>
                    @can('central-instructions.view')
                        <a class="design-button light"
                            href="{{ route('admin.central-instructions.index') }}">{{ ui('Cancel') }}</a>
                    @endcan
                    <button type="submit" class="design-button green">
                        <i class="fa-solid fa-check"></i>
                        {{ ui($instruction->exists ? 'Save changes' : 'Create content') }}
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

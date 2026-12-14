@extends('layouts.admin')
@section('title', ui('Edit publication'))

@section('content')
    <div class="design-page website-editor-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'Edit publication',
            'section' => 'Website',
            'subtitle' => 'Manage newspapers, magazines, special issues and research publications',
            'icon' => 'fa-globe',
        ])

        <div class="website-editor-heading">
            <div>
                <span class="website-type-badge">
                    <i class="fa-regular fa-newspaper"></i> {{ ui('Publications') }}
                </span>
                <p>{{ ui('Fields marked with an asterisk are required') }}</p>
            </div>
            @can('publications.view')
                <a class="design-button light" href="{{ route('admin.publications.index') }}">
                    <i class="fa-solid fa-arrow-left"></i> {{ ui('Back to list') }}
                </a>
            @endcan
        </div>

        <form class="website-editor" method="POST" enctype="multipart/form-data"
            action="{{ route('admin.publications.update', $publication->id) }}">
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
                                            value="{{ old('title_' . $locale, $publication->{'title_' . $locale}) }}"
                                            maxlength="255" required
                                            @error('title_' . $locale) aria-invalid="true" @enderror>
                                        @error('title_' . $locale)
                                            <small class="md-error">{{ $message }}</small>
                                        @enderror
                                    </label>

                                    <label class="md-field" for="subtitle-{{ $locale }}">
                                        <span class="website-field-label">{{ ui('Subtitle') }}</span>
                                        <input id="subtitle-{{ $locale }}" name="subtitle_{{ $locale }}"
                                            value="{{ old('subtitle_' . $locale, $publication->{'subtitle_' . $locale}) }}"
                                            maxlength="500">
                                        @error('subtitle_' . $locale)
                                            <small class="md-error">{{ $message }}</small>
                                        @enderror
                                    </label>

                                    <label class="md-field" for="issue-{{ $locale }}">
                                        <span class="website-field-label">{{ ui('Issue info') }}</span>
                                        <input id="issue-{{ $locale }}" name="issue_info_{{ $locale }}"
                                            value="{{ old('issue_info_' . $locale, $publication->{'issue_info_' . $locale}) }}"
                                            maxlength="120">
                                        @error('issue_info_' . $locale)
                                            <small class="md-error">{{ $message }}</small>
                                        @enderror
                                    </label>

                                    <div class="md-field">
                                        <label class="website-field-label"
                                            for="description-{{ $locale }}">{{ ui('Description') }}</label>
                                        <textarea id="description-{{ $locale }}" name="description_{{ $locale }}" class="js-summernote"
                                            rows="8">{{ old('description_' . $locale, $publication->{'description_' . $locale}) }}</textarea>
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
                            <span class="website-section-icon"><i class="fa-solid fa-image"></i></span>
                            <div>
                                <h2>{{ ui('Cover image and file') }}</h2>
                                <p>{{ ui('Upload a cover image and PDF/document file') }}</p>
                            </div>
                        </header>

                        <div class="website-media-layout">
                            <div class="website-image-preview">
                                @if ($publication->cover_image_path)
                                    <img id="pubCoverPreview" src="{{ asset($publication->cover_image_path) }}"
                                        alt="{{ $publication->title_en }}">
                                @else
                                    <img id="pubCoverPreview" alt="{{ ui('Image preview') }}" hidden>
                                    <div id="pubCoverPlaceholder">
                                        <i class="fa-regular fa-image"></i>
                                        <span>{{ ui('Image preview') }}</span>
                                    </div>
                                @endif
                            </div>

                            <div>
                                <label class="md-field" for="pub-cover">
                                    <span class="website-field-label">{{ ui('Cover image') }}</span>
                                    <input id="pub-cover" name="cover_image" type="file"
                                        accept="image/jpeg,image/png,image/webp">
                                    <small>{{ ui('JPEG, PNG or WebP image') }}</small>
                                    @error('cover_image')
                                        <small class="md-error">{{ $message }}</small>
                                    @enderror
                                </label>
                                @if ($publication->cover_image_path)
                                    <label style="display:flex;align-items:center;gap:8px;margin-bottom:12px;font-size:12px;">
                                        <input type="checkbox" name="remove_cover_image" value="1"
                                            @checked(old('remove_cover_image'))>
                                        <span>{{ ui('Remove current image') }}</span>
                                    </label>
                                @endif

                                @if ($publication->file_path)
                                    <p class="mb-2">
                                        <a class="design-button light" href="{{ asset($publication->file_path) }}"
                                            target="_blank" rel="noopener">
                                            <i class="fa-solid fa-file-pdf text-danger"></i> {{ ui('View current file') }}
                                        </a>
                                    </p>
                                @endif

                                <label class="md-field" for="pub-file">
                                    <span class="website-field-label">{{ ui('Attachment (PDF, DOC, DOCX)') }}</span>
                                    <input id="pub-file" name="file" type="file"
                                        accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document">
                                    <small>{{ ui('Maximum file size 10 MB') }}</small>
                                    @error('file')
                                        <small class="md-error">{{ $message }}</small>
                                    @enderror
                                </label>
                                @if ($publication->file_path)
                                    <label style="display:flex;align-items:center;gap:8px;margin-top:8px;font-size:12px;">
                                        <input type="checkbox" name="remove_file" value="1"
                                            @checked(old('remove_file'))>
                                        <span>{{ ui('Remove current file') }}</span>
                                    </label>
                                @endif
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
                                <label class="website-field-label" for="pub-category">{{ ui('Publication category') }} <em>*</em></label>
                                <select id="pub-category" name="publication_category_id" class="js-select2" required>
                                    <option value="">{{ ui('Select category') }}</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" @selected((string) old('publication_category_id', $publication->publication_category_id) === (string) $category->id)>
                                            {{ $category->localized('name') }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('publication_category_id')
                                    <small class="md-error">{{ $message }}</small>
                                @enderror
                            </div>

                            <label class="md-field" for="file-size-label">
                                <span class="website-field-label">{{ ui('File size label') }}</span>
                                <input id="file-size-label" name="file_size_label"
                                    value="{{ old('file_size_label', $publication->file_size_label) }}" maxlength="40"
                                    placeholder="12.8 MB">
                                <small>{{ ui('Optional; auto-calculated when uploading a file') }}</small>
                            </label>

                            <label class="md-field" for="published-date">
                                <span class="website-field-label">{{ ui('Publication date') }} <em>*</em></span>
                                <input id="published-date" name="published_date" type="date"
                                    value="{{ old('published_date', $publication->published_date ? $publication->published_date->format('Y-m-d') : today()->toDateString()) }}"
                                    required>
                                @error('published_date')
                                    <small class="md-error">{{ $message }}</small>
                                @enderror
                            </label>

                            <div class="md-field">
                                <label class="website-field-label" for="pub-featured">{{ ui('Featured publication') }}</label>
                                <select id="pub-featured" name="is_featured" class="js-select2">
                                    <option value="0" @selected((string) old('is_featured', (int) $publication->is_featured) === '0')>{{ ui('No') }}</option>
                                    <option value="1" @selected((string) old('is_featured', (int) $publication->is_featured) === '1')>{{ ui('Yes') }}</option>
                                </select>
                            </div>

                            <div class="md-field">
                                <label class="website-field-label" for="pub-status">{{ ui('Status') }}</label>
                                <select id="pub-status" name="is_active" class="js-select2">
                                    <option value="1" @selected((string) old('is_active', (int) $publication->is_active) === '1')>{{ ui('Active') }}</option>
                                    <option value="0" @selected((string) old('is_active', (int) $publication->is_active) === '0')>{{ ui('Inactive') }}</option>
                                </select>
                            </div>

                            <label class="md-field" for="sort-order">
                                <span class="website-field-label">{{ ui('Sort order') }}</span>
                                <input id="sort-order" name="sort_order" type="number" min="0" max="100000"
                                    value="{{ old('sort_order', $publication->sort_order ?? 0) }}" required>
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
                    @can('publications.view')
                        <a class="design-button light" href="{{ route('admin.publications.index') }}">{{ ui('Cancel') }}</a>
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

                $('#pub-cover').on('change', function() {
                    const file = this.files[0];
                    if (!file || !file.type.startsWith('image/')) {
                        return;
                    }
                    const preview = document.getElementById('pubCoverPreview');
                    const placeholder = document.getElementById('pubCoverPlaceholder');
                    preview.src = URL.createObjectURL(file);
                    preview.hidden = false;
                    if (placeholder) {
                        placeholder.hidden = true;
                    }
                });
            });
        </script>
    @endpush
@endsection

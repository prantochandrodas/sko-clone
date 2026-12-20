@extends('layouts.admin')
@section('title', ui('Edit news'))

@section('content')
    <div class="design-page website-editor-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'Edit news',
            'section' => 'Website',
            'subtitle' => 'Manage news content in Bangla and English',
            'icon' => 'fa-globe',
        ])

        <div class="website-editor-heading">
            <div>
                <span class="website-type-badge">
                    <i class="fa-solid fa-layer-group"></i> {{ ui('News') }}
                </span>
                <p>{{ ui('Fields marked with an asterisk are required') }}</p>
            </div>
            @can('news.view')
                <a class="design-button light" href="{{ route('admin.news.index') }}">
                    <i class="fa-solid fa-arrow-left"></i> {{ ui('Back to list') }}
                </a>
            @endcan
        </div>

        <form class="website-editor" method="POST" enctype="multipart/form-data"
            action="{{ route('admin.news.update', $news->id) }}">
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
                                            value="{{ old('title_' . $locale, $news->{'title_' . $locale}) }}" maxlength="255"
                                            required @error('title_' . $locale) aria-invalid="true" @enderror>
                                        @error('title_' . $locale)
                                            <small class="md-error">{{ $message }}</small>
                                        @enderror
                                    </label>

                                    <label class="md-field" for="subtitle-{{ $locale }}">
                                        <span class="website-field-label">{{ ui('Subtitle') }}</span>
                                        <textarea id="subtitle-{{ $locale }}" name="subtitle_{{ $locale }}" maxlength="1000" rows="3">{{ old('subtitle_' . $locale, $news->{'subtitle_' . $locale}) }}</textarea>
                                        @error('subtitle_' . $locale)
                                            <small class="md-error">{{ $message }}</small>
                                        @enderror
                                    </label>

                                    <div class="md-field">
                                        <label class="website-field-label"
                                            for="description-{{ $locale }}">{{ ui('Description') }}</label>
                                        <textarea id="description-{{ $locale }}" name="description_{{ $locale }}" class="js-summernote"
                                            rows="8">{{ old('description_' . $locale, $news->{'description_' . $locale}) }}</textarea>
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
                                <h2>{{ ui('Image') }}</h2>
                                <p>{{ ui('Upload a clear image for this section') }}</p>
                            </div>
                        </header>

                        <div class="website-media-layout">
                            <div class="website-image-preview">
                                @if ($news->image_path)
                                    <img id="newsImagePreview" src="{{ asset($news->image_path) }}"
                                        alt="{{ $news->title_en }}">
                                @else
                                    <img id="newsImagePreview" alt="{{ ui('Image preview') }}" hidden>
                                    <div id="newsImagePlaceholder">
                                        <i class="fa-regular fa-image"></i>
                                        <span>{{ ui('Image preview') }}</span>
                                    </div>
                                @endif
                            </div>

                            <div>
                                <label class="md-field" for="news-image">
                                    <span class="website-field-label">{{ ui('Thumbnail image') }}</span>
                                    <input id="news-image" name="image" type="file"
                                        accept="image/jpeg,image/png,image/webp">
                                    <small>{{ ui('JPEG, PNG or WebP image') }}</small>
                                    @error('image')
                                        <small class="md-error">{{ $message }}</small>
                                    @enderror
                                </label>
                                @if ($news->image_path)
                                    <p class="website-field-help">
                                        {{ ui('Leave the image empty to keep the current image') }}</p>
                                    <label style="display:flex;align-items:center;gap:8px;margin-top:8px;font-size:12px;">
                                        <input type="checkbox" name="remove_image" value="1"
                                            @checked(old('remove_image'))>
                                        <span>{{ ui('Remove current image') }}</span>
                                    </label>
                                @endif
                            </div>
                        </div>
                    </section>

                    <section class="website-form-card website-links-card">
                        <header>
                            <span class="website-section-icon"><i class="fa-solid fa-link"></i></span>
                            <div>
                                <h2>{{ ui('Related link') }}</h2>
                                <p>{{ ui('Add an optional destination link for this news') }}</p>
                            </div>
                        </header>
                        <div class="website-card-body">
                            <label class="md-field" for="news-link">
                                <span class="website-field-label">{{ ui('Link') }}</span>
                                <input id="news-link" name="link" value="{{ old('link', $news->link) }}"
                                    maxlength="2000" placeholder="https://example.org or /registration">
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
                                <label class="website-field-label" for="news-organization">{{ ui('Organization') }}</label>
                                <select id="news-organization" name="organization_id" class="js-select2">
                                    <option value="">{{ ui('Central SKO') }}</option>
                                    @foreach ($organizations as $organization)
                                        <option value="{{ $organization->id }}" @selected((string) old('organization_id', $news->organization_id) === (string) $organization->id)>
                                            {{ $organization->displayName() }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('organization_id')
                                    <small class="md-error">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="md-field">
                                <label class="website-field-label" for="news-status">{{ ui('Status') }}</label>
                                <select id="news-status" name="is_active" class="js-select2">
                                    <option value="1" @selected((string) old('is_active', (int) $news->is_active) === '1')>{{ ui('Active') }}</option>
                                    <option value="0" @selected((string) old('is_active', (int) $news->is_active) === '0')>{{ ui('Inactive') }}</option>
                                </select>
                            </div>

                            <label class="md-field" for="sort-order">
                                <span class="website-field-label">{{ ui('Sort order') }}</span>
                                <input id="sort-order" name="sort_order" type="number" min="0" max="100000"
                                    value="{{ old('sort_order', $news->sort_order ?? 0) }}" required>
                                <small>{{ ui('Lower numbers appear first') }}</small>
                            </label>

                            <label class="md-field" for="published-date">
                                <span class="website-field-label">{{ ui('Publication date') }} <em>*</em></span>
                                <input id="published-date" name="published_date" type="date"
                                    value="{{ old('published_date', $news->published_date ? $news->published_date->format('Y-m-d') : today()->toDateString()) }}"
                                    required>
                                @error('published_date')
                                    <small class="md-error">{{ $message }}</small>
                                @enderror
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
                    @can('news.view')
                        <a class="design-button light" href="{{ route('admin.news.index') }}">{{ ui('Cancel') }}</a>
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

                $('#news-image').on('change', function() {
                    const file = this.files[0];
                    if (!file || !file.type.startsWith('image/')) {
                        return;
                    }
                    const preview = document.getElementById('newsImagePreview');
                    const placeholder = document.getElementById('newsImagePlaceholder');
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

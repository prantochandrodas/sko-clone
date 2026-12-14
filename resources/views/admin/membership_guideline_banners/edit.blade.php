@extends('layouts.admin')
@section('title', ui('Edit membership guideline banner'))

@section('content')
    <div class="design-page website-editor-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'Edit membership guideline banner',
            'section' => 'Website',
            'subtitle' => 'Manage membership guideline banner content in Bangla and English',
            'icon' => 'fa-globe',
        ])

        <div class="website-editor-heading">
            <div>
                <span class="website-type-badge">
                    <i class="fa-solid fa-layer-group"></i> {{ ui('Membership guideline banners') }}
                </span>
                <p>{{ ui('Fields marked with an asterisk are required') }}</p>
            </div>
            @can('membership-guideline-banners.view')
                <a class="design-button light" href="{{ route('admin.membership-guideline-banners.index') }}">
                    <i class="fa-solid fa-arrow-left"></i> {{ ui('Back to list') }}
                </a>
            @endcan
        </div>

        <form class="website-editor" method="POST" enctype="multipart/form-data"
            action="{{ route('admin.membership-guideline-banners.update', $banner->id) }}">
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
                                            value="{{ old('title_' . $locale, $banner->{'title_' . $locale}) }}"
                                            maxlength="255" required
                                            @error('title_' . $locale) aria-invalid="true" @enderror>
                                        @error('title_' . $locale)
                                            <small class="md-error">{{ $message }}</small>
                                        @enderror
                                    </label>

                                    <label class="md-field" for="subtitle-{{ $locale }}">
                                        <span class="website-field-label">{{ ui('Subtitle') }}</span>
                                        <textarea id="subtitle-{{ $locale }}" name="subtitle_{{ $locale }}" maxlength="1000" rows="3">{{ old('subtitle_' . $locale, $banner->{'subtitle_' . $locale}) }}</textarea>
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
                            <span class="website-section-icon"><i class="fa-solid fa-image"></i></span>
                            <div>
                                <h2>{{ ui('Banner image') }}</h2>
                                <p>{{ ui('Upload a clear banner image for the membership guidelines page') }}</p>
                            </div>
                        </header>

                        <div class="website-media-layout">
                            <div class="website-image-preview">
                                <img id="bannerImagePreview"
                                    src="{{ $banner->banner_image ? asset($banner->banner_image) : '' }}"
                                    alt="{{ ui('Image preview') }}" @unless ($banner->banner_image) hidden @endunless>
                                <div id="bannerImagePlaceholder" @if ($banner->banner_image) hidden @endif>
                                    <i class="fa-regular fa-image"></i>
                                    <span>{{ ui('Image preview') }}</span>
                                </div>
                            </div>

                            <div>
                                <label class="md-field" for="banner-image">
                                    <span class="website-field-label">{{ ui('Banner image') }}</span>
                                    <input id="banner-image" name="banner_image" type="file"
                                        accept="image/jpeg,image/png,image/webp">
                                    <small>{{ ui('JPEG, PNG or WebP image') }}</small>
                                    @error('banner_image')
                                        <small class="md-error">{{ $message }}</small>
                                    @enderror
                                </label>

                                @if ($banner->banner_image)
                                    <label class="md-field" for="remove-image">
                                        <input id="remove-image" type="checkbox" name="remove_image" value="1"
                                            @checked(old('remove_image'))>
                                        <span>{{ ui('Remove current image') }}</span>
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
                                <label class="website-field-label" for="banner-status">{{ ui('Status') }}</label>
                                <select id="banner-status" name="is_active" class="js-select2">
                                    <option value="1" @selected((string) old('is_active', $banner->is_active) === '1')>{{ ui('Active') }}</option>
                                    <option value="0" @selected((string) old('is_active', $banner->is_active) === '0')>{{ ui('Inactive') }}</option>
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
                    @can('membership-guideline-banners.view')
                        <a class="design-button light"
                            href="{{ route('admin.membership-guideline-banners.index') }}">{{ ui('Cancel') }}</a>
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

                $('#banner-image').on('change', function() {
                    const file = this.files[0];
                    if (!file || !file.type.startsWith('image/')) {
                        return;
                    }
                    const preview = document.getElementById('bannerImagePreview');
                    const placeholder = document.getElementById('bannerImagePlaceholder');
                    preview.src = URL.createObjectURL(file);
                    preview.hidden = false;
                    if (placeholder) {
                        placeholder.hidden = true;
                    }
                    $('#remove-image').prop('checked', false);
                });
            });
        </script>
    @endpush
@endsection

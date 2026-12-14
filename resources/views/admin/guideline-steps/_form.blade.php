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
                                value="{{ old('title_' . $locale, $item->{'title_' . $locale}) }}" maxlength="255"
                                required @error('title_' . $locale) aria-invalid="true" @enderror>
                            @error('title_' . $locale)
                                <small class="md-error">{{ $message }}</small>
                            @enderror
                        </label>

                        <label class="md-field" for="subtitle-{{ $locale }}">
                            <span class="website-field-label">{{ ui('Subtitle') }}</span>
                            <textarea id="subtitle-{{ $locale }}" name="subtitle_{{ $locale }}" maxlength="1000" rows="3">{{ old('subtitle_' . $locale, $item->{'subtitle_' . $locale}) }}</textarea>
                            @error('subtitle_' . $locale)
                                <small class="md-error">{{ $message }}</small>
                            @enderror
                        </label>
                    </div>
                @endforeach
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
                    <label class="website-field-label" for="guideline-color">{{ ui('Card color') }}</label>
                    <select id="guideline-color" name="color_class" class="js-select2">
                        <option value="">{{ ui('None') }}</option>
                        @foreach ($colorClasses as $class => $label)
                            <option value="{{ $class }}" @selected(old('color_class', $item->color_class) === $class)>{{ ui($label) }}
                            </option>
                        @endforeach
                    </select>
                    @error('color_class')
                        <small class="md-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="md-field">
                    <label class="website-field-label" for="guideline-status">{{ ui('Status') }}</label>
                    <select id="guideline-status" name="is_active" class="js-select2">
                        <option value="1" @selected((string) old('is_active', $item->exists ? (int) $item->is_active : 1) === '1')>{{ ui('Active') }}</option>
                        <option value="0" @selected((string) old('is_active', $item->exists ? (int) $item->is_active : 1) === '0')>{{ ui('Inactive') }}</option>
                    </select>
                    @error('is_active')
                        <small class="md-error">{{ $message }}</small>
                    @enderror
                </div>

                <label class="md-field" for="sort-order">
                    <span class="website-field-label">{{ ui('Sort order') }}</span>
                    <input id="sort-order" name="sort_order" type="number" min="0" max="100000"
                        value="{{ old('sort_order', $item->sort_order ?? 0) }}" required>
                    <small>{{ ui('Lower numbers appear first') }}</small>
                    @error('sort_order')
                        <small class="md-error">{{ $message }}</small>
                    @enderror
                </label>

                <button class="design-button green website-save-button" type="submit">
                    <i class="fa-solid fa-check"></i> {{ ui($item->exists ? 'Save changes' : 'Create content') }}
                </button>
            </div>
        </section>

        <section class="website-icon-card">
            @include('partials.admin.icon-select', [
                'item' => $item,
                'defaultIcon' => $defaultIcon ?? 'fa-hand-pointer',
            ])
        </section>
    </aside>
</div>

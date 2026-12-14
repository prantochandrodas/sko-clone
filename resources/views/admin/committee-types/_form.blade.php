<div class="website-editor-layout">
    <div class="website-editor-main">
        <section class="website-form-card">
            <header>
                <span class="website-section-icon"><i class="fa-solid fa-language"></i></span>
                <div>
                    <h2>{{ ui('Bilingual content') }}</h2>
                    <p>{{ ui('Write the committee type name for both website languages') }}</p>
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
                                value="{{ old('name_' . $locale, $item->{'name_' . $locale}) }}" maxlength="255"
                                required @error('name_' . $locale) aria-invalid="true" @enderror>
                            @error('name_' . $locale)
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
                    <p>{{ ui('Control status and visibility') }}</p>
                </div>
            </header>

            <div class="website-card-body">
                <div class="md-field">
                    <label class="website-field-label" for="committee-type-status">{{ ui('Status') }}</label>
                    <select id="committee-type-status" name="is_active" class="js-select2">
                        <option value="1" @selected((string) old('is_active', $item->exists ? (int) $item->is_active : 1) === '1')>{{ ui('Active') }}</option>
                        <option value="0" @selected((string) old('is_active', $item->exists ? (int) $item->is_active : 1) === '0')>{{ ui('Inactive') }}</option>
                    </select>
                    @error('is_active')
                        <small class="md-error">{{ $message }}</small>
                    @enderror
                </div>

                <button class="design-button green website-save-button" type="submit">
                    <i class="fa-solid fa-check"></i> {{ ui($item->exists ? 'Save changes' : 'Create content') }}
                </button>
            </div>
        </section>

        <section class="website-icon-card">
            @include('partials.admin.icon-select', [
                'item' => $item,
                'defaultIcon' => 'fa-sitemap',
            ])
        </section>
    </aside>
</div>

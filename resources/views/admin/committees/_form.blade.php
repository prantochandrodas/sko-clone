@php
    $selectedDivisionId = (string) old('division_id', $item->division_id);
    $selectedDistrictId = (string) old('district_id', $item->district_id);
    $districtsPayload = $districts->map(fn ($district): array => [
        'id' => (string) $district->id,
        'parent_id' => (string) $district->parent_id,
        'label' => $district->displayName(),
    ])->values();
@endphp

<div class="website-editor-layout">
    <div class="website-editor-main">
        <section class="website-form-card">
            <header>
                <span class="website-section-icon"><i class="fa-solid fa-language"></i></span>
                <div>
                    <h2>{{ ui('Bilingual content') }}</h2>
                    <p>{{ ui('Write the committee name, tenure and summary for both website languages') }}</p>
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

                        <label class="md-field" for="tenure-{{ $locale }}">
                            <span class="website-field-label">{{ ui('Tenure period') }}</span>
                            <input id="tenure-{{ $locale }}" name="tenure_{{ $locale }}"
                                value="{{ old('tenure_' . $locale, $item->{'tenure_' . $locale}) }}" maxlength="120"
                                placeholder="{{ $locale === 'bn' ? '২০২৫ - ২০২৮' : '2025 - 2028' }}"
                                @error('tenure_' . $locale) aria-invalid="true" @enderror>
                            <small>{{ ui('Leave empty to auto-fill from start and expiry dates') }}</small>
                            @error('tenure_' . $locale)
                                <small class="md-error">{{ $message }}</small>
                            @enderror
                        </label>

                        <label class="md-field" for="description-{{ $locale }}">
                            <span class="website-field-label">{{ ui('Description') }}</span>
                            <textarea id="description-{{ $locale }}" name="description_{{ $locale }}" rows="4"
                                maxlength="20000">{{ old('description_' . $locale, $item->{'description_' . $locale}) }}</textarea>
                            @error('description_' . $locale)
                                <small class="md-error">{{ $message }}</small>
                            @enderror
                        </label>
                    </div>
                @endforeach
            </div>

            <div class="website-card-body">
                <div class="website-field-grid">
                    <label class="md-field" for="committee-slug">
                        <span class="website-field-label">{{ ui('Slug') }}</span>
                        <input id="committee-slug" name="slug" value="{{ old('slug', $item->slug) }}"
                            maxlength="255" placeholder="{{ ui('Leave empty to auto-generate') }}"
                            @error('slug') aria-invalid="true" @enderror>
                        @error('slug')
                            <small class="md-error">{{ $message }}</small>
                        @enderror
                    </label>

                    <label class="md-field" for="committee-reference">
                        <span class="website-field-label">{{ ui('Reference number') }}</span>
                        <input id="committee-reference" name="reference_no"
                            value="{{ old('reference_no', $item->reference_no) }}" maxlength="120"
                            placeholder="SKO/COM/2026/01">
                        @error('reference_no')
                            <small class="md-error">{{ $message }}</small>
                        @enderror
                    </label>
                </div>
            </div>
        </section>

        <section class="website-form-card">
            <header>
                <span class="website-section-icon"><i class="fa-solid fa-location-dot"></i></span>
                <div>
                    <h2>{{ ui('Geographic coverage & term') }}</h2>
                    <p>{{ ui('Select division first to filter districts, then set committee term and expiry status') }}</p>
                </div>
            </header>

            <div class="website-card-body">
                <div class="website-field-grid">
                    <div class="md-field">
                        <label class="website-field-label" for="committee-division">{{ ui('Division') }}</label>
                        <select id="committee-division" name="division_id" class="js-select2">
                            <option value="">{{ ui('Central / All divisions') }}</option>
                            @foreach ($divisions as $division)
                                <option value="{{ $division->id }}" @selected($selectedDivisionId === (string) $division->id)>
                                    {{ $division->displayName() }}
                                </option>
                            @endforeach
                        </select>
                        @error('division_id')
                            <small class="md-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="md-field">
                        <label class="website-field-label" for="committee-district">{{ ui('District') }}</label>
                        <select id="committee-district" name="district_id" class="js-select2"
                            data-placeholder="{{ ui('Select district') }}"
                            data-selected="{{ $selectedDistrictId }}"
                            data-districts='@json($districtsPayload)'>
                            <option value="">{{ ui('Select district') }}</option>
                            @foreach ($districts as $district)
                                @if ($selectedDivisionId === '' || (string) $district->parent_id === $selectedDivisionId)
                                    <option value="{{ $district->id }}"
                                        data-parent="{{ $district->parent_id }}"
                                        @selected($selectedDistrictId === (string) $district->id)>
                                        {{ $district->displayName() }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                        @error('district_id')
                            <small class="md-error">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="website-field-grid mt-3">
                    <label class="md-field" for="committee-start-date">
                        <span class="website-field-label">{{ ui('Start date') }}</span>
                        <input id="committee-start-date" name="start_date" type="date"
                            value="{{ old('start_date', optional($item->start_date)->toDateString()) }}">
                        @error('start_date')
                            <small class="md-error">{{ $message }}</small>
                        @enderror
                    </label>

                    <label class="md-field" for="committee-end-date">
                        <span class="website-field-label">{{ ui('Expiry date') }}</span>
                        <input id="committee-end-date" name="end_date" type="date"
                            value="{{ old('end_date', optional($item->end_date)->toDateString()) }}">
                        <small id="committee-expiry-hint" class="text-muted">
                            {{ ui('Used for expiry date column and automatic tenure formatting') }}
                        </small>
                        @error('end_date')
                            <small class="md-error">{{ $message }}</small>
                        @enderror
                    </label>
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
                    <p>{{ ui('Select organization, committee type, and display settings') }}</p>
                </div>
            </header>

            <div class="website-card-body">
                <div class="md-field">
                    <label class="website-field-label" for="committee-organization">{{ ui('Organization') }}
                        <em>*</em></label>
                    <select id="committee-organization" name="organization_id" class="js-select2" required>
                        <option value="">{{ ui('Select organization') }}</option>
                        @foreach ($organizations as $org)
                            <option value="{{ $org->id }}" @selected((string) old('organization_id', $item->organization_id) === (string) $org->id)>
                                {{ $org->displayName() }}@if ($org->acronym) ({{ $org->acronym }}) @endif
                            </option>
                        @endforeach
                    </select>
                    @error('organization_id')
                        <small class="md-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="md-field">
                    <label class="website-field-label" for="committee-type">{{ ui('Committee type') }}
                        <em>*</em></label>
                    <select id="committee-type" name="committee_type_id" class="js-select2" required>
                        <option value="">{{ ui('Select committee type') }}</option>
                        @foreach ($committeeTypes as $type)
                            <option value="{{ $type->id }}" @selected((string) old('committee_type_id', $item->committee_type_id) === (string) $type->id)>
                                {{ $type->localizedName() }}
                            </option>
                        @endforeach
                    </select>
                    @error('committee_type_id')
                        <small class="md-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="md-field">
                    <label class="website-field-label" for="committee-state">{{ ui('Committee state') }} <em>*</em></label>
                    <select id="committee-state" name="committee_status" class="js-select2" required>
                        @foreach ($committeeStatuses as $value => $label)
                            <option value="{{ $value }}" @selected(old('committee_status', $item->committee_status ?: 'current') === $value)>
                                {{ ui($label) }}
                            </option>
                        @endforeach
                    </select>
                    <small>{{ ui('Determines current, former or expired tab & badge on the directory') }}</small>
                    @error('committee_status')
                        <small class="md-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="md-field">
                    <label class="website-field-label" for="committee-status">{{ ui('Visibility') }}</label>
                    <select id="committee-status" name="is_active" class="js-select2">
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
    </aside>
</div>

@push('scripts')
<script>
    jQuery(function($) {
        const $division = $('#committee-division');
        const $district = $('#committee-district');
        const $state = $('#committee-state');
        const $endDate = $('#committee-end-date');
        const allDistricts = JSON.parse($district.attr('data-districts') || '[]');
        const placeholderText = $district.attr('data-placeholder') || '';

        function rebuildDistrictOptions(preserveSelection) {
            const divisionId = String($division.val() || '');
            const currentValue = preserveSelection ? String($district.val() || $district.attr('data-selected') || '') : '';
            const filtered = divisionId
                ? allDistricts.filter(function(item) { return item.parent_id === divisionId; })
                : allDistricts;

            $district.empty().append(new Option(placeholderText, '', false, false));

            let matched = false;
            filtered.forEach(function(item) {
                const isSelected = currentValue !== '' && item.id === currentValue;
                if (isSelected) {
                    matched = true;
                }
                const opt = new Option(item.label, item.id, isSelected, isSelected);
                opt.setAttribute('data-parent', item.parent_id);
                $district.append(opt);
            });

            if (!matched) {
                $district.val('');
            }
            $district.trigger('change.select2');
        }

        $division.on('change', function() {
            rebuildDistrictOptions(true);
        });

        function syncExpiryState() {
            const endVal = $endDate.val();
            const isPast = endVal && new Date(endVal) < new Date(new Date().toDateString());
            if (isPast && $state.val() === 'current') {
                $state.val('expired').trigger('change.select2');
            }
        }

        $endDate.on('change', syncExpiryState);
    });
</script>
@endpush

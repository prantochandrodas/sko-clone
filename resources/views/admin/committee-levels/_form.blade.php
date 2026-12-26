<div class="design-form design-form-grid">
    <label>
        নাম (বাংলা) <em>*</em>
        <input name="name_bn" value="{{ old('name_bn', $item->name_bn) }}" maxlength="150" required>
        @error('name_bn') <small class="text-danger">{{ $message }}</small> @enderror
    </label>

    <label>
        নাম (English) <em>*</em>
        <input name="name_en" value="{{ old('name_en', $item->name_en) }}" maxlength="150" required>
        @error('name_en') <small class="text-danger">{{ $message }}</small> @enderror
    </label>

    <label>
        কোড (Unique) <em>*</em>
        <input name="code" value="{{ old('code', $item->code) }}" maxlength="50" placeholder="district" required>
        @error('code') <small class="text-danger">{{ $message }}</small> @enderror
    </label>

    <label>
        সদস্যপদ চার্জ / ফি (৳) <em>*</em>
        <input name="membership_charge" type="number" step="0.01" min="0" max="9999999.99"
            value="{{ old('membership_charge', number_format((float) ($item->membership_charge ?? 0), 2, '.', '')) }}"
            placeholder="1000.00" required>
        <small class="text-muted">প্রতি সদস্যের জন্য কমিটি সদস্য আবেদনের ফি</small>
        @error('membership_charge') <small class="text-danger">{{ $message }}</small> @enderror
    </label>

    <label>
        ঊর্ধ্বতন স্তর (Head)
        @php($selectedHeads = array_map('intval', (array) old('head_level_ids', session()->hasOldInput() ? [] : $item->heads->modelKeys())))
        <select name="head_level_ids[]" class="js-select2" multiple data-placeholder="ঊর্ধ্বতন স্তর নির্বাচন করুন">
            @foreach ($headOptions as $level)
                <option value="{{ $level->id }}" @selected(in_array($level->id, $selectedHeads, true))>{{ $level->localizedName() }}</option>
            @endforeach
        </select>
        <small class="text-muted">এক বা একাধিক স্তর নির্বাচন করুন। সর্বোচ্চ স্তরের (যেমন কেন্দ্রীয়) জন্য ফাঁকা রাখুন।</small>
        @error('head_level_ids.*') <small class="text-danger">{{ $message }}</small> @enderror
    </label>

    <label>
        ব্যাজ রঙ
        <select name="badge_color" class="js-select2" required>
            @foreach ($badgeColors as $key => $label)
                <option value="{{ $key }}" @selected(old('badge_color', $item->badge_color) === $key)>{{ $label }}</option>
            @endforeach
        </select>
        @error('badge_color') <small class="text-danger">{{ $message }}</small> @enderror
    </label>

    <label>
        ক্রম (Sort Order)
        <input name="sort_order" type="number" min="0" max="100000" value="{{ old('sort_order', $item->sort_order ?? 0) }}">
        @error('sort_order') <small class="text-danger">{{ $message }}</small> @enderror
    </label>

    <label>
        অবস্থা
        <select name="is_active" class="js-select2" required>
            <option value="1" @selected((string) old('is_active', $item->exists ? (int) $item->is_active : 1) === '1')>{{ ui('Active') }}</option>
            <option value="0" @selected((string) old('is_active', $item->exists ? (int) $item->is_active : 1) === '0')>{{ ui('Inactive') }}</option>
        </select>
        @error('is_active') <small class="text-danger">{{ $message }}</small> @enderror
    </label>
</div>

<div class="design-footer">
    <a class="design-button light" href="{{ route('admin.committee-levels.index') }}">{{ ui('Back to list') }}</a>
    <button class="design-button green" type="submit">{{ ui($item->exists ? 'Save changes' : 'Create') }}</button>
</div>

<div class="design-form design-form-grid">
    <label>
        পদবির নাম (বাংলা) <em>*</em>
        <input name="name_bn" value="{{ old('name_bn', $item->name_bn) }}" maxlength="150" required>
        @error('name_bn') <small class="text-danger">{{ $message }}</small> @enderror
    </label>

    <label>
        পদবির নাম (English)
        <input name="name_en" value="{{ old('name_en', $item->name_en) }}" maxlength="150">
        @error('name_en') <small class="text-danger">{{ $message }}</small> @enderror
    </label>

    <label>
        ধরন (Category) <em>*</em>
        <select name="category" class="js-select2" required>
            @foreach ($categories as $key => $info)
                <option value="{{ $key }}" @selected(old('category', $item->category) === $key)>{{ $info['bn'] }} ({{ $info['en'] }})</option>
            @endforeach
        </select>
        @error('category') <small class="text-danger">{{ $message }}</small> @enderror
    </label>

    <label>
        ব্যাজ রঙ (Frontend Display) <em>*</em>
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
    <a class="design-button light" href="{{ route('admin.committee-designations.index') }}">{{ ui('Back to list') }}</a>
    <button class="design-button green" type="submit">{{ ui($item->exists ? 'Save changes' : 'Create') }}</button>
</div>

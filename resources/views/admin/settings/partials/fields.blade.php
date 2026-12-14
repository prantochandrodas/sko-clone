@php
    $sections = [
        [
            'id' => 'system-info',
            'title' => 'সিস্টেমের সাধারণ তথ্য',
            'english' => 'System Information',
            'icon' => 'fa-id-card',
            'fields' => [
                'system_name' => ['label' => 'সিস্টেমের নাম', 'required' => true],
                'short_name' => ['label' => 'সংক্ষিপ্ত নাম (Short Name)', 'required' => true],
                'system_email' => ['label' => 'Contact email (Frontend header)', 'type' => 'email'],
                'system_phone' => ['label' => 'Contact phone (Frontend header)', 'type' => 'tel'],
                'slogan_bn' => ['label' => 'স্লোগান (বাংলা)'],
                'slogan_en' => ['label' => 'স্লোগান (ইংরেজি)'],
            ],
        ],
        [
            'id' => 'basic',
            'title' => 'মৌলিক কনফিগারেশন',
            'english' => 'Basic Configuration',
            'icon' => 'fa-gears',
            'fields' => [
                'default_organization' => ['label' => 'ডিফল্ট প্রতিষ্ঠান', 'required' => true],
                'timezone' => [
                    'label' => 'ডিফল্ট টাইমজোন',
                    'options' => [
                        'Asia/Dhaka' => 'Asia/Dhaka (GMT +06:00)',
                        'UTC' => 'UTC',
                        'Asia/Kolkata' => 'Asia/Kolkata',
                        'Asia/Dubai' => 'Asia/Dubai',
                        'Europe/London' => 'Europe/London',
                        'America/New_York' => 'America/New_York',
                    ] + [$values['timezone'] => $values['timezone']],
                ],
                'locale' => ['label' => 'ডিফল্ট ভাষা', 'options' => ['bn' => 'বাংলা (Bangla)', 'en' => 'English']],
                'date_format' => [
                    'label' => 'তারিখের বিন্যাস',
                    'options' => ['d M Y' => 'DD Mon YYYY', 'd/m/Y' => 'DD/MM/YYYY', 'Y-m-d' => 'YYYY-MM-DD'],
                ],
                'time_format' => [
                    'label' => 'সময়ের বিন্যাস',
                    'options' => ['h:i A' => '12 Hours (01:30 PM)', 'H:i' => '24 Hours (13:30)'],
                ],
                'currency' => [
                    'label' => 'মুদ্রা (Currency)',
                    'options' => ['BDT' => 'BDT (৳)', 'USD' => 'USD ($)', 'EUR' => 'EUR (€)'],
                ],
            ],
        ],
        [
            'id' => 'features',
            'title' => 'সিস্টেম ফিচার পছন্দ',
            'english' => 'Feature Preferences',
            'icon' => 'fa-sliders',
            'fields' => [],
        ],
        [
            'id' => 'seo',
            'title' => 'ওয়েবসাইট ও SEO সেটিংস',
            'english' => 'Website & SEO',
            'icon' => 'fa-globe',
            'fields' => [
                'website_title' => ['label' => 'ওয়েবসাইটের শিরোনাম', 'required' => true],
                'meta_description' => ['label' => 'মেটা বিবরণ (Meta Description)', 'type' => 'textarea'],
                'keywords' => ['label' => 'মেটা কীওয়ার্ড (Keywords)', 'type' => 'textarea'],
            ],
        ],
        [
            'id' => 'membership',
            'title' => 'সদস্যপদ নীতি ও সেটিংস',
            'english' => 'Membership',
            'icon' => 'fa-user-group',
            'fields' => [
                'membership_prefix' => ['label' => 'সদস্যপদ আইডি প্রিফিক্স', 'required' => true],
                'membership_fee' => [
                    'label' => 'সদস্যপদ ফি',
                    'type' => 'number',
                    'min' => 0,
                    'max' => 1000000,
                    'step' => '0.01',
                    'required' => true,
                ],
                'membership_duration' => [
                    'label' => 'ডিফল্ট সদস্যপদ মেয়াদ (মাস)',
                    'type' => 'number',
                    'min' => 1,
                    'max' => 120,
                ],
                'renewal_reminder_days' => [
                    'label' => 'নবায়ন রিমাইন্ডার (দিন আগে)',
                    'type' => 'number',
                    'min' => 0,
                    'max' => 365,
                ],
                'registration_oath_bn' => [
                    'label' => 'Registration oath (Bangla)',
                    'type' => 'textarea',
                    'required' => true,
                ],
                'registration_oath_en' => [
                    'label' => 'Registration oath (English)',
                    'type' => 'textarea',
                    'required' => true,
                ],
            ],
        ],
        [
            'id' => 'display',
            'title' => 'অন্যান্য সেটিংস',
            'english' => 'Display Preferences',
            'icon' => 'fa-gear',
            'fields' => [
                'per_page' => [
                    'label' => 'পেজে আইটেম সংখ্যা',
                    'options' => [10 => '10', 25 => '25', 50 => '50', 100 => '100'],
                ],
                'default_view' => [
                    'label' => 'ডিফল্ট লিস্ট ভিউ',
                    'options' => ['table' => 'টেবিল ভিউ (Table)', 'grid' => 'গ্রিড ভিউ (Grid)'],
                ],
                'log_retention_days' => [
                    'label' => 'লগ সংরক্ষণের পছন্দ (দিন)',
                    'type' => 'number',
                    'min' => 1,
                    'max' => 3650,
                ],
            ],
        ],
    ];
@endphp

<nav class="settings-tabs" aria-label="{{ ui('Settings sections') }}">
    @foreach ($sections as $section)
        <a href="#{{ $section['id'] }}"><i class="fa-solid {{ $section['icon'] }}" aria-hidden="true"></i>
            {{ ui($section['title']) }}</a>
    @endforeach
</nav>

<div class="settings-workspace">
    <fieldset class="settings-controls" @disabled(!$editing)>
        <legend class="visually-hidden">{{ ui('General system settings') }}</legend>
        <div class="settings-grid">
            @foreach ($sections as $section)
                <section class="panel settings-panel" id="{{ $section['id'] }}">
                    <h2><i class="fa-solid {{ $section['icon'] }}" aria-hidden="true"></i>
                        {{ ui($section['title']) }}<small>{{ ui($section['english']) }}</small></h2>
                    @foreach ($section['fields'] as $field => $definition)
                        @php($value = $editing ? old($field, $values[$field]) : $values[$field])
                        @php($value = is_scalar($value) || $value === null ? $value : '')
                        <div class="settings-field">
                            <label for="setting-{{ $field }}">{{ ui($definition['label']) }} @if ($field === 'membership_fee')
                                    ({{ $editing ? old('currency', $values['currency']) : $values['currency'] }})
                                    @endif @if ($definition['required'] ?? false)
                                        <em>*</em>
                                    @endif
                            </label>
                            @if (isset($definition['options']))
                                <select id="setting-{{ $field }}" name="{{ $field }}">
                                    @foreach ($definition['options'] as $option => $label)
                                        <option value="{{ $option }}" @selected((string) $option === (string) $value)>
                                            {{ ui($label) }}</option>
                                    @endforeach
                                </select>
                            @elseif(($definition['type'] ?? 'text') === 'textarea')
                                <textarea id="setting-{{ $field }}" name="{{ $field }}"
                                    rows="{{ str_starts_with($field, 'registration_oath_') ? 5 : 3 }}" @required($definition['required'] ?? false)
                                    @if (str_starts_with($field, 'registration_oath_')) maxlength="5000" lang="{{ str_ends_with($field, '_bn') ? 'bn' : 'en' }}" @endif>{{ $value }}</textarea>
                            @else
                                <input id="setting-{{ $field }}" name="{{ $field }}"
                                    type="{{ $definition['type'] ?? 'text' }}" value="{{ $value }}"
                                    @required($definition['required'] ?? false)
                                    @if (isset($definition['min'])) min="{{ $definition['min'] }}" max="{{ $definition['max'] }}" @endif
                                    @if (isset($definition['step'])) step="{{ $definition['step'] }}" @endif>
                            @endif
                            @error($field)
                                <small class="settings-error">{{ $message }}</small>
                            @enderror
                        </div>
                        @if ($section['id'] === 'seo' && $field === 'website_title')
                            <div class="settings-branding settings-branding-banner">
                                <label for="setting-banner">{{ ui('ওয়েবসাইট ব্যানার') }}</label>
                                <div class="settings-image-preview settings-banner-preview">
                                    @if ($setting->banner_path)
                                        <img id="bannerPreview" src="{{ asset($setting->banner_path) }}"
                                            alt="{{ ui('ওয়েবসাইট ব্যানার') }}">
                                    @else
                                        <img id="bannerPreview" alt="{{ ui('ওয়েবসাইট ব্যানার') }}" hidden>
                                        <span data-placeholder="banner"><i class="fa-regular fa-image"></i>
                                            {{ ui('কোনো ব্যানার আপলোড করা হয়নি') }}</span>
                                    @endif
                                </div>
                                @if ($editing)
                                    <input id="setting-banner" type="file" name="banner"
                                        accept="image/png,image/jpeg,image/webp" data-branding-preview="banner">
                                    <small>{{ ui('PNG/JPG/WEBP · Maximum :size MB · Recommended :width × :height px', ['size' => system_number(5), 'width' => system_number(1200), 'height' => system_number(220)]) }}</small>
                                    @if ($setting->banner_path)
                                        <label class="settings-remove"><input type="checkbox" name="remove_banner"
                                                value="1" @checked(old('remove_banner'))>
                                            {{ ui('বর্তমান ছবি সরান') }}</label>
                                    @endif
                                    @error('banner')
                                        <small class="settings-error">{{ $message }}</small>
                                    @enderror
                                @endif
                            </div>
                        @endif
                    @endforeach

                    @if ($section['id'] === 'system-info')
                        @foreach (['logo' => 'সিস্টেম লোগো', 'favicon' => 'ফেভিকন (Favicon)'] as $image => $label)
                            <div class="settings-branding">
                                <label for="setting-{{ $image }}">{{ ui($label) }}</label>
                                <div class="settings-image-preview">
                                    @if ($setting->{$image . '_path'})
                                        <img id="{{ $image }}Preview"
                                            src="{{ asset($setting->{$image . '_path'}) }}" alt="{{ ui($label) }}">
                                    @else
                                        <img id="{{ $image }}Preview" alt="{{ ui($label) }}" hidden>
                                        <span data-placeholder="{{ $image }}"><i
                                                class="fa-solid fa-book-open"></i> {{ $values['short_name'] }}</span>
                                    @endif
                                </div>
                                @if ($editing)
                                    <input id="setting-{{ $image }}" type="file" name="{{ $image }}"
                                        accept="{{ $image === 'logo' ? 'image/png,image/jpeg' : 'image/png' }}"
                                        data-branding-preview="{{ $image }}">
                                    <small>{{ $image === 'logo' ? ui('PNG/JPG · Maximum :size MB · Recommended :width × :height px', ['size' => system_number(2), 'width' => system_number(512), 'height' => system_number(512)]) : ui('PNG · Square, maximum :width × :height px', ['width' => system_number(256), 'height' => system_number(256)]) }}</small>
                                    @if ($setting->{$image . '_path'})
                                        <label class="settings-remove"><input type="checkbox"
                                                name="remove_{{ $image }}" value="1"
                                                @checked(old('remove_' . $image))> {{ ui('বর্তমান ছবি সরান') }}</label>
                                    @endif
                                    @error($image)
                                        <small class="settings-error">{{ $message }}</small>
                                    @enderror
                                @endif
                            </div>
                        @endforeach
                    @elseif($section['id'] === 'features')
                        @foreach ($featureLabels as $feature => $label)
                            <label class="settings-switch-row"><span><i class="fa-solid fa-circle-check"></i>
                                    {{ ui($label) }}</span><input class="settings-switch" type="checkbox"
                                    name="features[{{ $feature }}]" value="1"
                                    @checked($editing ? old('features.' . $feature, $values['features'][$feature]) : $values['features'][$feature])></label>
                        @endforeach
                    @elseif($section['id'] === 'membership')
                        <label class="settings-switch-row"><span>{{ ui('সদস্যপদ অটো অনুমোদনের পছন্দ') }}</span><input
                                class="settings-switch" type="checkbox" name="auto_approve_membership" value="1"
                                @checked($editing ? old('auto_approve_membership', $values['auto_approve_membership']) : $values['auto_approve_membership'])></label>
                    @endif
                </section>
            @endforeach
        </div>
    </fieldset>

    <aside class="settings-sidebar">
        <section class="panel settings-panel">
            <h2><i class="fa-solid fa-circle-info"></i> {{ ui('সিস্টেম তথ্য') }}</h2>
            <dl class="settings-system-info">
                <div>
                    <dt>{{ ui('Laravel') }}</dt>
                    <dd>{{ app()->version() }}</dd>
                </div>
                <div>
                    <dt>{{ ui('PHP') }}</dt>
                    <dd>{{ PHP_VERSION }}</dd>
                </div>
                <div>
                    <dt>{{ ui('ডাটাবেস') }}</dt>
                    <dd>{{ strtoupper(config('database.default')) }}</dd>
                </div>
                <div>
                    <dt>{{ ui('পরিবেশ') }}</dt>
                    <dd><span class="settings-environment">{{ app()->environment() }}</span></dd>
                </div>
                <div>
                    <dt>{{ ui('শেষ সংরক্ষণ') }}</dt>
                    <dd>{{ $setting->updated_at ? system_datetime($setting->updated_at) : 'এখনো সংরক্ষণ হয়নি' }}</dd>
                </div>
            </dl>
        </section>
        <section class="panel settings-panel">
            <h2><i class="fa-solid fa-bolt"></i> {{ ui('দ্রুত কার্যক্রম') }}</h2>
            @if (!$editing)
                @can('settings.edit')
                    <a class="users-button primary" href="{{ route('admin.settings.edit') }}"><i
                            class="fa-regular fa-pen-to-square"></i> {{ ui('সেটিংস সম্পাদনা') }}</a>
                @endcan
            @else
                <button class="users-button success" type="submit"><i class="fa-regular fa-floppy-disk"></i>
                    {{ ui('পরিবর্তন সংরক্ষণ') }}</button>
                @can('settings.view')
                    <a class="users-button" href="{{ route('admin.settings.index') }}">{{ ui('বাতিল করুন') }}</a>
                @endcan
            @endif
            @can('roles.view')
                <a class="users-button" href="{{ route('admin.roles.index') }}"><i class="fa-solid fa-user-shield"></i>
                    {{ ui('ভূমিকা ব্যবস্থাপনা') }}</a>
            @endcan
        </section>
        <section class="panel settings-panel settings-help">
            <h2><i class="fa-regular fa-lightbulb"></i> {{ ui('ব্যবহারের নির্দেশনা') }}</h2>
            <p><i class="fa-solid fa-check"></i> {{ ui('সংরক্ষণ বাটনে ক্লিক করে পরিবর্তন নিশ্চিত করুন।') }}</p>
            <p><i class="fa-solid fa-check"></i> {{ ui('সঠিক নাম, ভাষা ও সময়ের বিন্যাস নির্বাচন করুন।') }}</p>
            <p><i class="fa-solid fa-check"></i>
                {{ ui('বিদ্যমান মডিউলের মেনু ও নিয়ন্ত্রণে ফিচার পছন্দগুলো প্রযোজ্য হবে।') }}</p>
        </section>
    </aside>
</div>

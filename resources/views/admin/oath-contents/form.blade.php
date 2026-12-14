@extends('layouts.admin')
@section('title', ui($item->exists ? 'Edit oath content' : 'Add oath content'))

@section('content')
    <div class="design-page website-editor-page" data-no-translate>
        @include('admin.design.hero', ['title' => 'Oath content', 'section' => 'Website', 'subtitle' => 'Manage the member oath in Bangla and English', 'icon' => 'fa-handshake-angle'])
        <div class="website-editor-heading">
            <div><span class="website-type-badge"><i class="fa-solid fa-language"></i> {{ ui('Bilingual content') }}</span><p>{{ ui('Write the content for both website languages') }}</p></div>
            @can('oath-contents.view')
                <a class="design-button light" href="{{ route('admin.oath-contents.index') }}"><i class="fa-solid fa-arrow-left"></i> {{ ui('Back to list') }}</a>
            @endcan
        </div>

        <form class="website-editor" method="POST" action="{{ $item->exists ? route('admin.oath-contents.update', $item) : route('admin.oath-contents.store') }}">
            @csrf
            @if ($item->exists) @method('PUT') @endif
            @if ($errors->any())
                <div class="website-errors" role="alert"><strong>{{ ui('Please check the highlighted fields') }}</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif
            <div class="website-editor-layout">
                <div class="website-editor-main">
                    <section class="website-form-card">
                        <header><span class="website-section-icon"><i class="fa-solid fa-language"></i></span><div><h2>{{ ui('Bilingual content') }}</h2><p>{{ ui('Write the content for both website languages') }}</p></div></header>
                        <div class="website-language-grid">
                            @foreach (['bn' => 'Bangla', 'en' => 'English'] as $locale => $language)
                                <div class="website-language-column" lang="{{ $locale }}">
                                    <div class="website-language-heading"><span>{{ strtoupper($locale) }}</span><h3>{{ ui($language) }}</h3></div>
                                    <label class="md-field" for="content-{{ $locale }}"><span class="website-field-label">{{ ui('Content') }}{{ $locale === 'bn' ? ' *' : '' }}</span>
                                        <textarea id="content-{{ $locale }}" name="content_{{ $locale }}" rows="8" maxlength="10000" @required($locale === 'bn')>{{ old('content_'.$locale, $item->{'content_'.$locale}) }}</textarea>
                                        @error('content_'.$locale)<small class="md-error">{{ $message }}</small>@enderror
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </section>
                </div>
                <aside class="website-editor-aside">
                    <section class="website-form-card">
                        <header><span class="website-section-icon"><i class="fa-solid fa-sliders"></i></span><div><h2>{{ ui('Content settings') }}</h2><p>{{ ui('Set the content key, group and display status') }}</p></div></header>
                        <div class="website-card-body">
                            <label class="md-field" for="content-key"><span class="website-field-label">{{ ui('Content key') }} *</span><input id="content-key" name="content_key" value="{{ old('content_key', $item->content_key) }}" maxlength="100" pattern="[a-z0-9._-]+" required placeholder="pledge.7">@error('content_key')<small class="md-error">{{ $message }}</small>@enderror</label>
                            <label class="md-field" for="group-name"><span class="website-field-label">{{ ui('Group') }} *</span><input id="group-name" name="group_name" value="{{ old('group_name', $item->group_name) }}" maxlength="80" required placeholder="Pledge statements">@error('group_name')<small class="md-error">{{ $message }}</small>@enderror</label>
                            <label class="md-field" for="sort-order"><span class="website-field-label">{{ ui('Sort order') }}</span><input id="sort-order" name="sort_order" type="number" min="0" max="100000" value="{{ old('sort_order', $item->sort_order ?? 0) }}" required></label>
                            <label class="md-field" for="is-active"><span class="website-field-label">{{ ui('Status') }}</span><select id="is-active" name="is_active" class="js-select2"><option value="1" @selected((string) old('is_active', $item->exists ? (int) $item->is_active : 1) === '1')>{{ ui('Active') }}</option><option value="0" @selected((string) old('is_active', $item->exists ? (int) $item->is_active : 1) === '0')>{{ ui('Inactive') }}</option></select></label>
                            <button class="design-button green website-save-button" type="submit"><i class="fa-solid fa-check"></i> {{ ui($item->exists ? 'Save changes' : 'Create content') }}</button>
                        </div>
                    </section>
                </aside>
            </div>
        </form>
    </div>
    @include('admin.design.assets')
    @push('styles')<link rel="stylesheet" href="{{ asset('assets/admin/membership-design.css') }}"><link rel="stylesheet" href="{{ asset('assets/admin/website-form.css') }}">@endpush
    @push('scripts')<script>jQuery(function ($) { $('.js-select2').select2({ width: '100%', minimumResultsForSearch: 8, language: document.documentElement.lang === 'bn' ? 'bn' : 'en' }); });</script>@endpush
@endsection

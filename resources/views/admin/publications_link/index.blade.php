@extends('layouts.admin')
@section('title', ui('Publication link'))

@section('content')
    <div class="design-page website-editor-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'Publication link',
            'section' => 'Website',
            'subtitle' => 'Save the publication link shown on the website',
            'icon' => 'fa-link',
        ])

        <form class="website-editor" method="POST" action="{{ route('admin.publications-link.update', $banner->id) }}">
            @csrf
            @method('PUT')

            @if (session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif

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

            <section class="website-form-card">
                <header>
                    <span class="website-section-icon"><i class="fa-solid fa-link"></i></span>
                    <div>
                        <h2>{{ ui('Publication link') }}</h2>
                        <p>{{ ui('Enter the full address, starting with https://') }}</p>
                    </div>
                </header>

                <div class="website-card-body">
                    <label class="md-field" for="publication-link">
                        <span class="website-field-label">{{ ui('Link') }}</span>
                        <input id="publication-link" name="link" type="url" maxlength="500"
                            value="{{ old('link', $banner->link) }}" placeholder="https://example.com"
                            @error('link') aria-invalid="true" @enderror>
                        @error('link')
                            <small class="md-error">{{ $message }}</small>
                        @enderror
                    </label>

                    @if ($banner->link)
                        <p class="mb-2">
                            <a class="design-button light" href="{{ $banner->link }}" target="_blank" rel="noopener">
                                <i class="fa-solid fa-arrow-up-right-from-square"></i> {{ ui('Open current link') }}
                            </a>
                        </p>
                    @endif

                    @can('publications-link.edit')
                        <button type="submit" class="design-button green">
                            <i class="fa-solid fa-check"></i> {{ ui('Save changes') }}
                        </button>
                    @endcan
                </div>
            </section>
        </form>
    </div>

    @include('admin.design.assets')
    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/admin/membership-design.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/admin/website-form.css') }}">
    @endpush
@endsection

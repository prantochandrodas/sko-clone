@extends('layouts.admin')
@section('title', ui('Edit organization objective'))

@section('content')
    <div class="design-page website-editor-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'Organization objectives',
            'section' => 'Website',
            'subtitle' => 'Edit organization objective',
            'icon' => 'fa-bullseye',
        ])

        <div class="website-editor-heading">
            <div>
                <span class="website-type-badge">
                    <i class="fa-solid fa-bullseye"></i> {{ ui('Organization objectives') }}
                </span>
                <p>{{ ui('Fields marked with an asterisk are required') }}</p>
            </div>
            @can('organization-objectives.view')
                <a class="design-button light" href="{{ route('admin.organization-objectives.index') }}">
                    <i class="fa-solid fa-arrow-left"></i> {{ ui('Back to list') }}
                </a>
            @endcan
        </div>

        <form class="website-editor" method="POST" action="{{ route('admin.organization-objectives.update', $item->id) }}">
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

            @include('admin.organization-objectives._form')

            <div class="website-form-actions">
                <p><i class="fa-solid fa-circle-info"></i> {{ ui('Review both languages before saving') }}</p>
                <div>
                    @can('organization-objectives.view')
                        <a class="design-button light"
                            href="{{ route('admin.organization-objectives.index') }}">{{ ui('Cancel') }}</a>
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
            });
        </script>
    @endpush
@endsection

@extends('layouts.admin')
@section('title', ui('Edit verification step'))

@section('content')
    <div class="design-page website-editor-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'Verification steps',
            'section' => 'Website',
            'subtitle' => 'Edit verification step',
            'icon' => 'fa-globe',
        ])

        <div class="website-editor-heading">
            <div>
                <span class="website-type-badge">
                    <i class="fa-solid fa-list-ol"></i> {{ ui('Verification steps') }}
                </span>
                <p>{{ ui('Fields marked with an asterisk are required') }}</p>
            </div>
            @can('verify-steps.view')
                <a class="design-button light" href="{{ route('admin.verify-steps.index') }}">
                    <i class="fa-solid fa-arrow-left"></i> {{ ui('Back to list') }}
                </a>
            @endcan
        </div>

        <form class="website-editor" method="POST" action="{{ route('admin.verify-steps.update', $item->id) }}">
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

            @include('admin.verify-steps._form')

            <div class="website-form-actions">
                <p><i class="fa-solid fa-circle-info"></i> {{ ui('Review both languages before saving') }}</p>
                <div>
                    @can('verify-steps.view')
                        <a class="design-button light" href="{{ route('admin.verify-steps.index') }}">{{ ui('Cancel') }}</a>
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

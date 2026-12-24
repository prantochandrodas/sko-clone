@extends('layouts.admin')
@section('title', 'সাংগঠনিক স্তর সম্পাদনা')

@section('content')
    <div class="design-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'সাংগঠনিক স্তর সম্পাদনা',
            'section' => 'Committee Management',
            'subtitle' => 'সাংগঠনিক স্তরের তথ্য হালনাগাদ করুন',
            'icon' => 'fa-layer-group',
        ])

        <section class="panel">
            <form method="POST" action="{{ route('admin.committee-levels.update', $item) }}">
                @csrf @method('PUT')
                @include('admin.committee-levels._form')
            </form>
        </section>
    </div>

    @include('admin.design.assets')
    @push('scripts')
        <script>
            jQuery(function($) {
                $('.js-select2').select2({
                    width: '100%',
                    language: document.documentElement.lang === 'bn' ? 'bn' : 'en'
                });
            });
        </script>
    @endpush
@endsection

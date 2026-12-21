@extends('layouts.admin')
@section('title', 'নতুন সাংগঠনিক স্তর')

@section('content')
    <div class="design-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'নতুন সাংগঠনিক স্তর তৈরি',
            'section' => 'Committee Management',
            'subtitle' => 'কমিটি গঠনের জন্য একটি নতুন সাংগঠনিক স্তর যুক্ত করুন',
            'icon' => 'fa-layer-group',
        ])

        <section class="panel">
            <form method="POST" action="{{ route('admin.committee-levels.store') }}">
                @csrf
                @include('admin.committee-levels._form')
            </form>
        </section>
    </div>

    @include('admin.design.assets')
    @push('scripts')
        <script>
            jQuery(function ($) {
                $('.js-select2').select2({ width: '100%', language: document.documentElement.lang === 'bn' ? 'bn' : 'en' });
            });
        </script>
    @endpush
@endsection

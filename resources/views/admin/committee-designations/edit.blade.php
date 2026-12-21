@extends('layouts.admin')
@section('title', 'কমিটির পদবি সম্পাদনা')

@section('content')
    <div class="design-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'কমিটির পদবি সম্পাদনা',
            'section' => 'Committee Management',
            'subtitle' => 'কমিটির পদবির তথ্য হালনাগাদ করুন',
            'icon' => 'fa-id-badge',
        ])

        <section class="panel">
            <form method="POST" action="{{ route('admin.committee-designations.update', $item) }}">
                @csrf @method('PUT')
                @include('admin.committee-designations._form')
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

@extends('layouts.admin')
@section('title', 'নতুন কমিটির পদবি')

@section('content')
    <div class="design-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'নতুন কমিটির পদবি তৈরি',
            'section' => 'Committee Management',
            'subtitle' => 'কমিটি সদস্যদের জন্য একটি নতুন পদবি যুক্ত করুন',
            'icon' => 'fa-id-badge',
        ])

        <section class="panel">
            <form method="POST" action="{{ route('admin.committee-designations.store') }}">
                @csrf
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

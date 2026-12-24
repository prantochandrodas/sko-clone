@extends('layouts.admin')
@section('title', ui('প্রত্যুষের আলো'))

@section('content')
    <div class="design-page website-editor-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'প্রত্যুষের আলো',
            'section' => 'Website',
            'subtitle' => 'তারিখ অনুযায়ী পিডিএফ প্রকাশনা ব্যবস্থাপনা',
            'icon' => 'fa-file-pdf',
        ])

        <form class="website-editor" method="POST" enctype="multipart/form-data"
            action="{{ $document->exists ? route('admin.pratyusher-alo.update', $document) : route('admin.pratyusher-alo.store') }}">
            @csrf
            @if ($document->exists)
                @method('PUT')
            @endif

            @if ($errors->any())
                <div class="website-errors" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="website-form-card">
                <header>
                    <span class="website-section-icon"><i class="fa-solid fa-file-pdf"></i></span>
                    <div>
                        <h2>{{ $document->exists ? ui('পিডিএফ সম্পাদনা') : ui('পিডিএফ আপলোড') }}</h2>
                        <p>{{ ui('সর্বোচ্চ ফাইল সাইজ :size MB (প্রতিটি)', ['size' => system_number(config('uploads.max_size') / 1024)]) }}</p>
                    </div>
                </header>

                <div class="website-card-body">
                    <label class="md-field" for="publish-date">
                        <span class="website-field-label">{{ ui('প্রকাশের তারিখ') }} <em>*</em></span>
                        <input id="publish-date" type="date" name="publish_date" required
                            value="{{ old('publish_date', $document->publish_date?->toDateString() ?? system_now()->toDateString()) }}">
                    </label>

                    <label class="md-field" for="title">
                        <span class="website-field-label">{{ ui('শিরোনাম (ঐচ্ছিক)') }}</span>
                        <input id="title" name="title" maxlength="255" value="{{ old('title', $document->title) }}">
                    </label>

                    @if ($document->exists)
                        <label class="md-field" for="file">
                            <span class="website-field-label">{{ ui('নতুন পিডিএফ (পরিবর্তন করতে চাইলে)') }}</span>
                            <input id="file" type="file" name="file" accept="application/pdf,.pdf">
                            <small><a href="{{ asset($document->file_path) }}" target="_blank" rel="noopener">{{ ui('বর্তমান ফাইল দেখুন') }}</a></small>
                        </label>

                        <label class="md-field" for="is-active">
                            <span class="website-field-label">{{ ui('Status') }}</span>
                            <select id="is-active" name="is_active">
                                <option value="1" @selected((string) old('is_active', (int) $document->is_active) === '1')>{{ ui('Active') }}</option>
                                <option value="0" @selected((string) old('is_active', (int) $document->is_active) === '0')>{{ ui('Inactive') }}</option>
                            </select>
                        </label>
                    @else
                        <label class="md-field" for="files">
                            <span class="website-field-label">{{ ui('পিডিএফ ফাইল') }} <em>*</em></span>
                            <input id="files" type="file" name="files[]" accept="application/pdf,.pdf" multiple required>
                            <small>{{ ui('একসাথে সর্বোচ্চ :count টি ফাইল নির্বাচন করা যাবে', ['count' => system_number(10)]) }}</small>
                        </label>
                    @endif

                    <div>
                        <button type="submit" class="design-button green">
                            <i class="fa-solid fa-check"></i> {{ ui('সংরক্ষণ করুন') }}
                        </button>
                        @can('pratyusher-alo.view')
                            <a class="design-button light" href="{{ route('admin.pratyusher-alo.index') }}">{{ ui('Cancel') }}</a>
                        @endcan
                    </div>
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

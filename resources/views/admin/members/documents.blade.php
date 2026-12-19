@extends('admin.layouts.app')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/organization.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/membership-design.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/member-details.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/member-documents.css') }}">
@endpush
@section('content')
    {{-- Variables come from MemberController::documents() (same data as the Member Details page) --}}
    @php
        $allDocuments = collect($documents);
        $uploadedCount = $allDocuments->filter(fn (array $document) => $document['path'])->count();
        $missingCount = $allDocuments->count() - $uploadedCount;
        $selectedExtension = $selectedDocPath ? strtolower(pathinfo($selectedDocPath, PATHINFO_EXTENSION)) : null;
        $isImage = in_array($selectedExtension, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
        $isPdf = $selectedExtension === 'pdf';
    @endphp
    <div class="md-page md-member-details" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'Member Documents',
            'section' => 'Members and personal information',
            'subtitle' => 'শিক্ষক-কর্মচারীর ঐক্য, অধিকার ও কল্যাণ',
            'icon' => 'fa-folder-open',
        ])
        @include('admin.members.profile.toolbar', [
            'backUrl' => route('admin.memberships.index'),
            'backLabel' => 'Back to membership list',
        ])
        @include('admin.members.details.summary-card')

        {{-- 3 count boxes --}}
        <div class="mdoc-stats">
            <div><i class="fa-solid fa-folder-open" aria-hidden="true"></i><strong>{{ system_number($allDocuments->count()) }}</strong><small>{{ ui('Total documents') }}</small></div>
            <div class="is-ok"><i class="fa-solid fa-circle-check" aria-hidden="true"></i><strong>{{ system_number($uploadedCount) }}</strong><small>{{ ui('Uploaded') }}</small></div>
            <div class="is-missing"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i><strong>{{ system_number($missingCount) }}</strong><small>{{ ui('Missing') }}</small></div>
        </div>

        <div class="mdoc-layout">
            {{-- Left: every document, click to preview --}}
            <section class="md-panel">
                <h2><i class="fa-solid fa-list" aria-hidden="true"></i>{{ ui('Documents') }}</h2>
                @foreach ($allDocuments as $key => $document)
                    @php
                        $rowInfo = $documentRows->firstWhere('path', $document['path']);
                    @endphp
                    <div class="md-doc-row mdoc-row {{ $key === $selectedDocKey ? 'is-active' : '' }} {{ $document['path'] ? '' : 'is-missing' }}">
                        <i class="fa-solid {{ $document['icon'] }}" aria-hidden="true"></i>
                        <span>
                            {{ ui($document['label']) }}
                            <small>{{ $document['path'] ? basename($document['path']) : ui('Not uploaded') }}</small>
                        </span>
                        @if ($document['path'])
                            <span class="md-doc-meta">{{ $rowInfo['type'] ?? '' }}@if (! empty($rowInfo['size'])) &middot; {{ $rowInfo['size'] }}@endif</span>
                            <div class="md-doc-actions">
                                <a class="md-icon-button" href="{{ request()->fullUrlWithQuery(['document' => $key]) }}" title="{{ ui('Preview') }}"><i class="fa-regular fa-eye" aria-hidden="true"></i></a>
                                <a class="md-icon-button" href="{{ asset($document['path']) }}" download title="{{ ui('Download') }}"><i class="fa-solid fa-download" aria-hidden="true"></i></a>
                            </div>
                        @else
                            <span class="mdoc-badge">{{ ui('Missing') }}</span>
                        @endif
                    </div>
                @endforeach
            </section>

            {{-- Right: preview of the selected document --}}
            <section class="md-panel mdoc-preview">
                <h2><i class="fa-regular fa-eye" aria-hidden="true"></i>{{ ui('Preview') }}</h2>
                @if ($selectedDocPath)
                    <div class="mdoc-preview-bar">
                        <b>{{ ui($documents[$selectedDocKey]['label']) }}</b>
                        <a class="md-view-all" href="{{ asset($selectedDocPath) }}" target="_blank" rel="noopener">{{ ui('View') }} <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a>
                    </div>
                    <div class="mdoc-frame">
                        @if ($isImage)
                            <img src="{{ asset($selectedDocPath) }}" alt="{{ ui($documents[$selectedDocKey]['label']) }}">
                        @elseif ($isPdf)
                            <iframe src="{{ asset($selectedDocPath) }}" title="{{ ui($documents[$selectedDocKey]['label']) }}"></iframe>
                        @else
                            <p class="md-empty">{{ ui('Preview is not available for this file type') }}</p>
                        @endif
                    </div>
                @else
                    <p class="md-empty">{{ ui('No records found') }}</p>
                @endif
            </section>
        </div>
    </div>
@endsection

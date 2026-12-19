@extends('layouts.admin')
@section('title', ui('Member Document Management') . ' | ' . $member->member_code)
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/organization.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/membership-design.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/member-documents.css') }}">
@endpush
@section('content')
    {{-- Variables come from MemberController::documents() (profilePage with details): $member, $primaryApplication,
         $primaryMemberType, $validityText, $documents (all file slots), $documentRows (saved files only),
         $selectedDocKey, $selectedDocPath. The files are the ones saved on the member create / edit form. --}}
    @php
        $base = route('admin.memberships.documents', $member->id);
        $uploadedCount = $documentRows->count();
        $totalCount = count($documents);
        $selectedRow = $documentRows->firstWhere('key', $selectedDocKey);
        $selectedIsPdf = $selectedDocPath && strtolower(pathinfo($selectedDocPath, PATHINFO_EXTENSION)) === 'pdf';
    @endphp
    <div class="md-page mdm-page" data-no-translate data-design-reference="26">
        @include('admin.design.hero', [
            'title' => 'Member Document Management',
            'section' => 'Member Details & History',
            'subtitle' => 'সদস্যের পরিচয়পত্র, সনদ, নিয়োগপত্র ও অন্যান্য প্রাসঙ্গিক নথি সংরক্ষণ, আপলোড ও ব্যবস্থাপনা।',
            'icon' => 'fa-folder-open',
        ])

        <div class="mdm-actions">
            <a class="mdm-btn" href="{{ route('admin.memberships.index') }}"><i class="fa-solid fa-arrow-left"></i> {{ ui('Back to membership list') }}</a>
            @can('memberships.view')
                <a class="mdm-btn" href="{{ route('admin.memberships.show', $member->id) }}"><i class="fa-regular fa-id-card"></i> {{ ui('Back to member details') }}</a>
            @endcan
            @can('persons.edit')
                <a class="mdm-btn" href="{{ route('admin.members.edit', $member) }}"><i class="fa-solid fa-pen"></i> {{ ui('Edit profile') }}</a>
            @endcan
            <button type="button" class="mdm-btn" onclick="window.print()"><i class="fa-solid fa-print"></i> {{ ui('Print') }}</button>
            @if ($uploadedCount > 0)
                <a class="mdm-btn mdm-btn-primary" href="{{ route('admin.memberships.documents.download-all', $member->id) }}"><i class="fa-solid fa-download"></i> {{ ui('Download all documents (ZIP)') }}</a>
            @endif
        </div>

        @if ($errors->any())
            <div class="mdm-alert is-error">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        {{-- Member card + document counts --}}
        <section class="mdm-member">
            <div class="mdm-identity">
                @if ($member->photo_path)
                    <img class="mdm-photo" src="{{ asset($member->photo_path) }}" alt="{{ $member->displayName() }}">
                @else
                    @include('admin.membership-design.avatar', ['person' => ['id' => $member->id, 'name_en' => $member->name_en ?: $member->name_bn], 'large' => true])
                @endif
                <div>
                    <h2>{{ $member->name_bn }}</h2>
                    <strong>{{ $member->name_en }}</strong>
                    <span class="md-person-tag">{{ $member->profession?->displayName() ?: ui('Registered member') }}</span>
                    <small><i class="fa-regular fa-id-card"></i> {{ ui('Member code') }}: {{ $member->member_code }}</small>
                    @if ($primaryApplication)
                        <small><i class="fa-regular fa-address-card"></i> {{ ui('Membership ID') }}: {{ $primaryApplication->code() }}</small>
                    @endif
                    @include('admin.membership-design.badge', ['state' => $member->status])
                </div>
            </div>
            <dl class="mdm-facts">
                <div><dt><i class="fa-solid fa-sitemap"></i>{{ ui('Organization') }}</dt><dd>{{ $member->organizationNames() ?: ui('Not provided') }}</dd></div>
                <div><dt><i class="fa-solid fa-user-tag"></i>{{ ui('Membership type') }}</dt><dd>{{ $primaryMemberType ? membership_type_name($primaryMemberType) : ui('Not provided') }}</dd></div>
                <div><dt><i class="fa-regular fa-calendar"></i>{{ ui('Validity period') }}</dt><dd>{{ $validityText }}</dd></div>
                <div><dt><i class="fa-solid fa-phone"></i>{{ ui('Phone') }}</dt><dd>{{ $member->phone ?: ui('Not provided') }}</dd></div>
                <div><dt><i class="fa-regular fa-envelope"></i>{{ ui('Email') }}</dt><dd>{{ $member->email ?: ui('Not provided') }}</dd></div>
            </dl>
            <div class="mdm-counts">
                <div class="is-total"><i class="fa-regular fa-file-lines"></i><small>{{ ui('Total documents') }}</small><strong>{{ system_number($totalCount) }}</strong></div>
                <div class="is-verified"><i class="fa-regular fa-circle-check"></i><small>{{ ui('Uploaded') }}</small><strong>{{ system_number($uploadedCount) }}</strong></div>
                <div class="is-pending"><i class="fa-regular fa-clock"></i><small>{{ ui('Not provided') }}</small><strong>{{ system_number($totalCount - $uploadedCount) }}</strong></div>
            </div>
        </section>

        <div class="mdm-layout">
            {{-- LEFT: the files saved with the member --}}
            <div class="mdm-stack">
                <section class="md-panel">
                    <h2><i class="fa-solid fa-folder-open"></i>{{ ui('Stored documents') }}
                        <span class="mdm-total">{{ ui('Total documents') }}: {{ system_number($totalCount) }}</span>
                    </h2>
                    <div class="mdm-table-wrap">
                        <table class="mdm-table">
                            <thead>
                                <tr><th>#</th><th>{{ ui('Document type') }}</th><th>{{ ui('File name') }}</th><th>{{ ui('File type') }}</th><th>{{ ui('File size') }}</th><th>{{ ui('Upload date') }}</th><th>{{ ui('Action') }}</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($documents as $key => $document)
                                    @php($row = $documentRows->firstWhere('key', $key))
                                    <tr class="{{ $selectedDocKey === $key ? 'is-active' : '' }}">
                                        <td>{{ system_number($loop->iteration) }}</td>
                                        <td><i class="fa-solid {{ $document['icon'] }} {{ $document['icon'] === 'fa-file-pdf' ? 'is-pdf' : 'is-image' }}"></i> {{ ui($document['label']) }}</td>
                                        @if ($row)
                                            <td class="mdm-file">{{ basename($document['path']) }}</td>
                                            <td>{{ $row['type'] }}</td>
                                            <td>{{ $row['size'] ?? '—' }}</td>
                                            <td>{{ $row['uploaded_at'] ? system_datetime($row['uploaded_at']) : '—' }}</td>
                                            <td>
                                                <div class="mdm-row-actions">
                                                    <a href="{{ $base }}?document={{ $key }}#mdm-preview" title="{{ ui('View') }}"><i class="fa-regular fa-eye"></i></a>
                                                    <a href="{{ route('admin.memberships.documents.download', [$member->id, $key]) }}" title="{{ ui('Download') }}"><i class="fa-solid fa-download"></i></a>
                                                </div>
                                            </td>
                                        @else
                                            <td colspan="5"><span class="md-muted">{{ ui('Not provided') }}</span></td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>

            {{-- RIGHT: preview, information, instructions --}}
            <div class="mdm-stack">
                <section class="md-panel" id="mdm-preview">
                    <h2><i class="fa-regular fa-file-image"></i>{{ ui('Document preview') }}
                        @if ($selectedDocPath)
                            <span class="mdm-zoom">
                                <button type="button" id="mdm-zoom-out" title="-"><i class="fa-solid fa-magnifying-glass-minus"></i></button>
                                <button type="button" id="mdm-zoom-in" title="+"><i class="fa-solid fa-magnifying-glass-plus"></i></button>
                                <a href="{{ asset($selectedDocPath) }}" target="_blank" rel="noopener" title="{{ ui('View') }}"><i class="fa-solid fa-expand"></i></a>
                            </span>
                        @endif
                    </h2>
                    <div class="mdm-frame">
                        @if (! $selectedDocPath)
                            <p class="md-empty">{{ ui('No document selected') }}</p>
                        @elseif ($selectedIsPdf)
                            <iframe src="{{ asset($selectedDocPath) }}" title="{{ ui($documents[$selectedDocKey]['label']) }}"></iframe>
                        @else
                            <img id="mdm-preview-image" src="{{ asset($selectedDocPath) }}" alt="{{ ui($documents[$selectedDocKey]['label']) }}">
                        @endif
                    </div>
                </section>

                @if ($selectedRow)
                    <section class="md-panel">
                        <h2><i class="fa-solid fa-circle-info"></i>{{ ui('Document information') }}</h2>
                        <dl class="mdm-info">
                            <div><dt><i class="fa-solid fa-file-lines"></i>{{ ui('Document type') }}</dt><dd>{{ ui($selectedRow['label']) }}</dd></div>
                            <div><dt><i class="fa-solid fa-file"></i>{{ ui('File name') }}</dt><dd>{{ basename($selectedRow['path']) }}</dd></div>
                            <div><dt><i class="fa-solid fa-file-circle-check"></i>{{ ui('File type') }}</dt><dd>{{ $selectedRow['type'] }}</dd></div>
                            <div><dt><i class="fa-solid fa-weight-hanging"></i>{{ ui('File size') }}</dt><dd>{{ $selectedRow['size'] ?? '—' }}</dd></div>
                            <div><dt><i class="fa-regular fa-calendar"></i>{{ ui('Upload date') }}</dt><dd>{{ $selectedRow['uploaded_at'] ? system_datetime($selectedRow['uploaded_at']) : '—' }}</dd></div>
                        </dl>
                    </section>
                @endif

                <section class="md-panel mdm-notes">
                    <h2><i class="fa-solid fa-circle-exclamation"></i>{{ ui('Important instructions') }}</h2>
                    <ul>
                        <li><i class="fa-solid fa-check"></i> {{ ui('The profile photo and NID softcopy are saved when the member is created.') }}</li>
                        <li><i class="fa-solid fa-check"></i> {{ ui('To add or replace a file, edit the member profile.') }}</li>
                    </ul>
                </section>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        (function () {
            // Image zoom
            const image = document.getElementById('mdm-preview-image');
            let zoom = 1;
            const setZoom = value => { zoom = Math.min(3, Math.max(0.5, value)); if (image) image.style.transform = 'scale(' + zoom + ')'; };
            document.getElementById('mdm-zoom-in')?.addEventListener('click', () => setZoom(zoom + 0.25));
            document.getElementById('mdm-zoom-out')?.addEventListener('click', () => setZoom(zoom - 0.25));
        })();
    </script>
@endpush

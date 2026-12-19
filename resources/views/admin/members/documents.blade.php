@extends('layouts.admin')
@section('title', ui('Member Document Management') . ' | ' . $member->member_code)
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/organization.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/membership-design.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/member-documents.css') }}">
@endpush
@section('content')
    {{-- Variables come from MemberController::documents(): $member, $primaryApplication, $primaryMemberType, $validityText,
         $memberDocuments, $selectedMemberDoc, $docTypes, $docCounts, $docLogs --}}
    @php
        $selected = $selectedMemberDoc;
        $statusIcons = ['verified' => 'fa-circle-check', 'pending' => 'fa-clock', 'rejected' => 'fa-circle-xmark'];
        $logIcons = ['uploaded' => 'fa-cloud-arrow-up', 'updated' => 'fa-pen', 'verified' => 'fa-circle-check', 'rejected' => 'fa-circle-xmark', 'pending' => 'fa-clock', 'deleted' => 'fa-trash'];
        $logTexts = ['uploaded' => 'Document uploaded', 'updated' => 'Document information updated', 'verified' => 'Document verified', 'rejected' => 'Document rejected', 'pending' => 'Document marked as pending', 'deleted' => 'Document deleted'];
        $base = route('admin.memberships.documents', $member->id);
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
            <button type="button" class="mdm-btn" onclick="window.print()"><i class="fa-solid fa-print"></i> {{ ui('Print') }}</button>
            <a class="mdm-btn mdm-btn-primary" href="{{ route('admin.memberships.documents.download-all', $member->id) }}"><i class="fa-solid fa-download"></i> {{ ui('Download all documents (ZIP)') }}</a>
        </div>

        @if (session('success'))
            <div class="mdm-alert is-ok"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
        @endif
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
                <div class="is-total"><i class="fa-regular fa-file-lines"></i><small>{{ ui('Total documents') }}</small><strong>{{ system_number($docCounts['total']) }}</strong></div>
                <div class="is-verified"><i class="fa-regular fa-circle-check"></i><small>{{ ui('Verified') }}</small><strong>{{ system_number($docCounts['verified']) }}</strong></div>
                <div class="is-pending"><i class="fa-regular fa-clock"></i><small>{{ ui('Pending') }}</small><strong>{{ system_number($docCounts['pending']) }}</strong></div>
                <div class="is-rejected"><i class="fa-regular fa-circle-xmark"></i><small>{{ ui('Rejected') }}</small><strong>{{ system_number($docCounts['rejected']) }}</strong></div>
            </div>
        </section>

        <div class="mdm-layout">
            {{-- LEFT: upload, list, history --}}
            <div class="mdm-stack">
                @can('member-documents.create')
                    <section class="md-panel mdm-upload">
                        <h2><i class="fa-solid fa-cloud-arrow-up"></i>{{ ui('Upload new document') }}</h2>
                        <form method="POST" action="{{ route('admin.memberships.documents.store', $member->id) }}" enctype="multipart/form-data" id="mdm-upload-form">
                            @csrf
                            <div class="mdm-upload-grid">
                                <div class="mdm-fields">
                                    <div class="mdm-two">
                                        <label>{{ ui('Document type') }} <b>*</b>
                                            <select name="document_type" required>
                                                <option value="">— {{ ui('Select type') }} —</option>
                                                @foreach ($docTypes as $key => $label)
                                                    <option value="{{ $key }}" @selected(old('document_type') === $key)>{{ ui($label) }}</option>
                                                @endforeach
                                            </select>
                                        </label>
                                        <label>{{ ui('Document title') }} <b>*</b>
                                            <input type="text" name="title" value="{{ old('title') }}" maxlength="150" required placeholder="{{ ui('Example: National ID card (NID)') }}">
                                        </label>
                                    </div>
                                    <label>{{ ui('Description (optional)') }}
                                        <textarea name="description" rows="3" maxlength="1000" placeholder="{{ ui('Write a short note about the document...') }}">{{ old('description') }}</textarea>
                                    </label>
                                </div>
                                <label class="mdm-drop" id="mdm-drop">
                                    <i class="fa-solid fa-cloud-arrow-up"></i>
                                    <b>{{ ui('Choose file or drag & drop here') }}</b>
                                    <small id="mdm-file-name">{{ ui('Supported files: PDF, JPG, PNG | Max size: 10 MB') }}</small>
                                    <span class="mdm-btn mdm-btn-primary"><i class="fa-solid fa-upload"></i> {{ ui('Choose file') }}</span>
                                    <input type="file" name="file" id="mdm-file" accept=".pdf,.jpg,.jpeg,.png" required hidden>
                                </label>
                            </div>
                            <div class="mdm-form-buttons">
                                <button type="reset" class="mdm-btn"><i class="fa-solid fa-rotate"></i> {{ ui('Reset') }}</button>
                                <button type="submit" class="mdm-btn mdm-btn-green"><i class="fa-regular fa-floppy-disk"></i> {{ ui('Upload document') }}</button>
                            </div>
                        </form>
                    </section>
                @endcan

                <section class="md-panel">
                    <h2><i class="fa-solid fa-folder-open"></i>{{ ui('Stored documents') }}
                        <span class="mdm-total">{{ ui('Total documents') }}: {{ system_number($docCounts['total']) }}</span>
                    </h2>
                    <div class="mdm-table-wrap">
                        <table class="mdm-table">
                            <thead>
                                <tr><th>#</th><th>{{ ui('Document type') }}</th><th>{{ ui('Document title') }}</th><th>{{ ui('File name') }}</th><th>{{ ui('Upload date') }}</th><th>{{ ui('Verification status') }}</th><th>{{ ui('Action') }}</th></tr>
                            </thead>
                            <tbody>
                                @forelse ($memberDocuments as $doc)
                                    <tr class="{{ $selected && $selected->id === $doc->id ? 'is-active' : '' }}">
                                        <td>{{ system_number($loop->iteration) }}</td>
                                        <td><i class="fa-solid {{ $doc->isImage() ? 'fa-image is-image' : 'fa-file-pdf is-pdf' }}"></i> {{ ui($doc->typeLabel()) }}</td>
                                        <td>{{ $doc->title }}</td>
                                        <td class="mdm-file">{{ $doc->original_name }}</td>
                                        <td>{{ system_datetime($doc->created_at) }}</td>
                                        <td><span class="mdm-status is-{{ $doc->status }}"><i class="fa-solid {{ $statusIcons[$doc->status] ?? 'fa-clock' }}"></i> {{ ui(ucfirst($doc->status)) }}</span></td>
                                        <td>
                                            <div class="mdm-row-actions">
                                                <a href="{{ $base }}?doc={{ $doc->id }}#mdm-preview" title="{{ ui('View') }}"><i class="fa-regular fa-eye"></i></a>
                                                <a href="{{ route('admin.memberships.documents.download', [$member->id, $doc->id]) }}" title="{{ ui('Download') }}"><i class="fa-solid fa-download"></i></a>
                                                @can('member-documents.edit')
                                                    <button type="button" class="js-edit" title="{{ ui('Edit') }}"
                                                        data-action="{{ route('admin.memberships.documents.update', [$member->id, $doc->id]) }}"
                                                        data-type="{{ $doc->document_type }}" data-title="{{ $doc->title }}" data-description="{{ $doc->description }}"><i class="fa-regular fa-pen-to-square"></i></button>
                                                @endcan
                                                @can('member-documents.delete')
                                                    <form method="POST" action="{{ route('admin.memberships.documents.destroy', [$member->id, $doc->id]) }}" onsubmit="return confirm(@js(ui('Delete this document?')))">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="is-danger" title="{{ ui('Delete') }}"><i class="fa-regular fa-trash-can"></i></button>
                                                    </form>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="md-empty">{{ ui('No records found') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <section class="md-panel">
                    <h2><i class="fa-solid fa-clock-rotate-left"></i>{{ ui('Document history / Activity log') }}</h2>
                    <div class="mdm-table-wrap">
                        <table class="mdm-table">
                            <thead><tr><th>#</th><th>{{ ui('Action') }}</th><th>{{ ui('Details') }}</th><th>{{ ui('Performed by') }}</th><th>{{ ui('Date & time') }}</th></tr></thead>
                            <tbody>
                                @forelse ($docLogs as $log)
                                    <tr>
                                        <td>{{ system_number($loop->iteration) }}</td>
                                        <td><i class="fa-solid {{ $logIcons[$log->action] ?? 'fa-circle' }}"></i> {{ ui($logTexts[$log->action] ?? $log->action) }}</td>
                                        <td>{{ $log->details }}</td>
                                        <td>{{ $log->user?->name ?? '—' }}</td>
                                        <td>{{ system_datetime($log->created_at) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="md-empty">{{ ui('No records found') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>

            {{-- RIGHT: preview, information, instructions --}}
            <div class="mdm-stack">
                <section class="md-panel" id="mdm-preview">
                    <h2><i class="fa-regular fa-file-image"></i>{{ ui('Document preview') }}
                        @if ($selected)
                            <span class="mdm-zoom">
                                <button type="button" id="mdm-zoom-out" title="-"><i class="fa-solid fa-magnifying-glass-minus"></i></button>
                                <button type="button" id="mdm-zoom-in" title="+"><i class="fa-solid fa-magnifying-glass-plus"></i></button>
                                <a href="{{ $selected->url() }}" target="_blank" rel="noopener" title="{{ ui('View') }}"><i class="fa-solid fa-expand"></i></a>
                            </span>
                        @endif
                    </h2>
                    <div class="mdm-frame">
                        @if (! $selected)
                            <p class="md-empty">{{ ui('No document selected') }}</p>
                        @elseif ($selected->isImage())
                            <img id="mdm-preview-image" src="{{ $selected->url() }}" alt="{{ $selected->title }}">
                        @elseif ($selected->isPdf())
                            <iframe src="{{ $selected->url() }}" title="{{ $selected->title }}"></iframe>
                        @else
                            <p class="md-empty">{{ ui('Preview is not available for this file type') }}</p>
                        @endif
                    </div>
                </section>

                @if ($selected)
                    <section class="md-panel">
                        <h2><i class="fa-solid fa-circle-info"></i>{{ ui('Document information') }}</h2>
                        <dl class="mdm-info">
                            <div><dt><i class="fa-solid fa-file-lines"></i>{{ ui('Document type') }}</dt><dd>{{ ui($selected->typeLabel()) }}</dd></div>
                            <div><dt><i class="fa-solid fa-heading"></i>{{ ui('Document title') }}</dt><dd>{{ $selected->title }}</dd></div>
                            @if ($selected->description)
                                <div><dt><i class="fa-solid fa-align-left"></i>{{ ui('Description') }}</dt><dd>{{ $selected->description }}</dd></div>
                            @endif
                            <div><dt><i class="fa-solid fa-file"></i>{{ ui('File name') }}</dt><dd>{{ $selected->original_name }}</dd></div>
                            <div><dt><i class="fa-solid fa-weight-hanging"></i>{{ ui('File size') }}</dt><dd>{{ $selected->sizeText() }}</dd></div>
                            <div><dt><i class="fa-solid fa-user"></i>{{ ui('Uploaded by') }}</dt><dd>{{ $selected->uploader?->name ?? '—' }}</dd></div>
                            <div><dt><i class="fa-regular fa-calendar"></i>{{ ui('Upload date') }}</dt><dd>{{ system_datetime($selected->created_at) }}</dd></div>
                            <div><dt><i class="fa-solid fa-user-check"></i>{{ ui('Verified by') }}</dt><dd>{{ $selected->verifier?->name ?? '—' }}</dd></div>
                            <div><dt><i class="fa-regular fa-calendar-check"></i>{{ ui('Verified on') }}</dt><dd>{{ $selected->verified_at ? system_datetime($selected->verified_at) : '—' }}</dd></div>
                            <div><dt><i class="fa-solid fa-shield-halved"></i>{{ ui('Status') }}</dt><dd><span class="mdm-status is-{{ $selected->status }}"><i class="fa-solid {{ $statusIcons[$selected->status] ?? 'fa-clock' }}"></i> {{ ui(ucfirst($selected->status)) }}</span></dd></div>
                        </dl>
                        @can('member-documents.verify')
                            <form method="POST" action="{{ route('admin.memberships.documents.status', [$member->id, $selected->id]) }}" class="mdm-review">
                                @csrf @method('PATCH')
                                <button name="status" value="verified" class="mdm-btn mdm-btn-green" @disabled($selected->status === 'verified')><i class="fa-solid fa-check"></i> {{ ui('Verify') }}</button>
                                <button name="status" value="rejected" class="mdm-btn mdm-btn-red" @disabled($selected->status === 'rejected')><i class="fa-solid fa-xmark"></i> {{ ui('Reject') }}</button>
                                <button name="status" value="pending" class="mdm-btn" @disabled($selected->status === 'pending')><i class="fa-regular fa-clock"></i> {{ ui('Mark as pending') }}</button>
                            </form>
                        @endcan
                    </section>
                @endif

                <section class="md-panel mdm-notes">
                    <h2><i class="fa-solid fa-circle-exclamation"></i>{{ ui('Important instructions') }}</h2>
                    <ul>
                        <li><i class="fa-solid fa-check"></i> {{ ui('Only PDF, JPG and PNG files can be uploaded.') }}</li>
                        <li><i class="fa-solid fa-check"></i> {{ ui('Each file can be 10 MB at most.') }}</li>
                        <li><i class="fa-solid fa-check"></i> {{ ui('NID, certificates and appointment letters are approved only after verification.') }}</li>
                        <li><i class="fa-solid fa-check"></i> {{ ui('If a wrong document was uploaded, edit it or upload it again.') }}</li>
                    </ul>
                </section>
            </div>
        </div>

        @can('member-documents.edit')
            {{-- Edit dialog (filled by the script below) --}}
            <dialog id="mdm-edit" class="mdm-dialog">
                <form method="POST" id="mdm-edit-form">
                    @csrf @method('PUT')
                    <h3>{{ ui('Edit document') }}</h3>
                    <label>{{ ui('Document type') }}
                        <select name="document_type" id="mdm-edit-type" required>
                            @foreach ($docTypes as $key => $label)
                                <option value="{{ $key }}">{{ ui($label) }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>{{ ui('Document title') }}<input type="text" name="title" id="mdm-edit-title" maxlength="150" required></label>
                    <label>{{ ui('Description (optional)') }}<textarea name="description" id="mdm-edit-description" rows="3" maxlength="1000"></textarea></label>
                    <div class="mdm-form-buttons">
                        <button type="button" class="mdm-btn" id="mdm-edit-cancel">{{ ui('Cancel') }}</button>
                        <button type="submit" class="mdm-btn mdm-btn-primary">{{ ui('Save') }}</button>
                    </div>
                </form>
            </dialog>
        @endcan
    </div>
@endsection
@push('scripts')
    <script>
        (function () {
            // Drag & drop / choose file
            const drop = document.getElementById('mdm-drop');
            const input = document.getElementById('mdm-file');
            const nameBox = document.getElementById('mdm-file-name');
            if (drop && input && nameBox) {
                const defaultText = nameBox.textContent;
                input.addEventListener('change', () => { nameBox.textContent = input.files.length ? input.files[0].name : defaultText; });
                ['dragover', 'dragenter'].forEach(e => drop.addEventListener(e, ev => { ev.preventDefault(); drop.classList.add('is-over'); }));
                ['dragleave', 'drop'].forEach(e => drop.addEventListener(e, () => drop.classList.remove('is-over')));
                drop.addEventListener('drop', ev => {
                    ev.preventDefault();
                    if (ev.dataTransfer.files.length) { input.files = ev.dataTransfer.files; input.dispatchEvent(new Event('change')); }
                });
                document.getElementById('mdm-upload-form').addEventListener('reset', () => { nameBox.textContent = defaultText; });
            }

            // Edit dialog
            const dialog = document.getElementById('mdm-edit');
            if (dialog) {
                document.querySelectorAll('.js-edit').forEach(button => button.addEventListener('click', () => {
                    document.getElementById('mdm-edit-form').action = button.dataset.action;
                    document.getElementById('mdm-edit-type').value = button.dataset.type;
                    document.getElementById('mdm-edit-title').value = button.dataset.title;
                    document.getElementById('mdm-edit-description').value = button.dataset.description || '';
                    dialog.showModal();
                }));
                document.getElementById('mdm-edit-cancel').addEventListener('click', () => dialog.close());
            }

            // Image zoom
            const image = document.getElementById('mdm-preview-image');
            let zoom = 1;
            const setZoom = value => { zoom = Math.min(3, Math.max(0.5, value)); if (image) image.style.transform = 'scale(' + zoom + ')'; };
            document.getElementById('mdm-zoom-in')?.addEventListener('click', () => setZoom(zoom + 0.25));
            document.getElementById('mdm-zoom-out')?.addEventListener('click', () => setZoom(zoom - 0.25));
        })();
    </script>
@endpush

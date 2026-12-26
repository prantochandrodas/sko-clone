@extends('layouts.admin')
@section('title', ui('Application Review Details'))
@section('content')
    @php($member = $application->member)
    @php($previewType = request('document') === 'photo' || !$member->nid_softcopy_path ? 'photo' : 'nid')
    @php($previewPath = $previewType === 'nid' ? $member->nid_softcopy_path : $member->photo_path)
    <div class="md-page ma-page"
        data-design-reference="{{ request()->routeIs('admin.membership-applications.decision') ? 31 : 29 }}">
        @include('admin.design.hero', [
            'title' => 'Application Review Details',
            'section' => 'Membership Approval & Renewal',
            'subtitle' => 'Review each organization membership separately',
            'icon' => 'fa-user-plus',
        ])
        <div class="ma-toolbar"><a class="md-button" href="{{ route('admin.membership-applications.index') }}"><i
                    class="fa-solid fa-arrow-left"></i>{{ ui('Back to applications') }}</a>
            <div class="md-actions"><button type="button" class="md-button" data-application-print><i
                        class="fa-solid fa-print"></i>{{ ui('Print') }}</button><a class="md-button"
                    href="#application-history"><i
                        class="fa-solid fa-clock-rotate-left"></i>{{ ui('Application history') }}</a>
                @if ($previewPath)
                    <a class="md-button ma-green" href="{{ asset($previewPath) }}" target="_blank" rel="noopener"><i
                            class="fa-solid fa-download"></i>{{ ui('Download') }}</a>
                @endif
            </div>
        </div>
        <div class="ma-review-header">
            <section class="md-panel ma-profile-card">
                <div class="ma-profile-content">@include('admin.membership-applications.avatar', ['person' => $member, 'large' => true])<div>
                        <h2>{{ $member->name_bn }}</h2>
                        <h3>{{ $member->name_en }}</h3><span class="ma-applicant-tag">{{ ui('Applicant') }}</span>
                        <p><i class="fa-solid fa-user"></i>{{ ui('Member code') }}: <b>{{ $member->member_code }}</b></p>
                        <p><i class="fa-solid fa-user-check"></i>{{ ui('Member status') }}: @include('admin.membership-design.badge', ['state' => $member->status])</p>
                        <p><i class="fa-regular fa-id-card"></i>{{ ui('Application ID') }}:
                            <b>{{ $application->code() }}</b>
                        </p><span class="ma-type">{{ ui('New registration') }}</span>
                    </div>
                </div>
            </section>
            <section class="md-panel ma-summary">
                <h2 class="ma-panel-heading"><i class="fa-regular fa-calendar-check"></i>{{ ui('Application summary') }}
                </h2>
                <dl class="ma-facts">
                    @foreach (['Organization' => $application->organization->displayName(), 'Application type' => ui('New registration'), 'Membership type' => membership_type_name($application->member_type), 'Submitted at' => system_datetime($application->created_at), 'Start date' => $application->starts_at ? system_date($application->starts_at) : ui('Not provided'), 'Expiry date' => $application->expires_at ? system_date($application->expires_at) : ui('Not provided')] as $label => $value)
                        <div>
                            <dt>{{ ui($label) }}</dt>
                            <dd>{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </section>
            <section class="md-panel ma-workflow-card">
                <h2 class="ma-panel-heading"><i class="fa-solid fa-users-gear"></i>{{ ui('Application status') }}</h2>
                <ol class="ma-workflow">
                    <li class="done"><i
                            class="fa-solid fa-check"></i><b>{{ ui('Application submitted') }}</b><small>{{ system_datetime($application->created_at) }}</small>
                    </li>
                    <li class="{{ $application->application_status === 'pending' ? '' : 'done' }}"><i
                            class="fa-solid fa-magnifying-glass"></i><b>{{ ui('Under review') }}</b><small>{{ $application->reviewed_at ? system_datetime($application->reviewed_at) : ui('Not provided') }}</small>
                    </li>
                    <li
                        class="{{ $application->application_status === 'approved' ? 'done' : ($application->application_status === 'pending' ? '' : 'current') }}">
                        <i
                            class="fa-solid {{ $application->application_status === 'rejected' ? 'fa-xmark' : 'fa-circle-check' }}"></i><b>{{ ui(ucfirst(str_replace('-', ' ', $application->application_status))) }}</b><small>{{ $application->reviewer?->name }}</small>
                    </li>
                </ol>
            </section>
        </div>
        <nav class="ma-tabs ma-review-tabs" aria-label="{{ ui('Application details') }}">
            @foreach (['personal' => ['Personal information', 'fa-user', 'application-personal'], 'memberships' => ['Membership details', 'fa-users', 'application-summary'], 'documents' => ['Uploaded documents', 'fa-file-lines', 'application-documents'], 'review' => ['Verification & review', 'fa-shield-halved', 'application-decision'], 'history' => ['Application history', 'fa-clock', 'application-history']] as $tab => [$label, $icon, $anchor])
                <a class="{{ request('tab', 'personal') === $tab ? 'active' : '' }}"
                    href="{{ request()->fullUrlWithQuery(['tab' => $tab]) }}#{{ $anchor }}"><i
                        class="fa-solid {{ $icon }}"></i><span>{{ ui($label) }}</span></a>
            @endforeach
        </nav>
        <div class="ma-review-grid">
            <section class="md-panel" id="application-personal">
                <h2 class="ma-panel-heading"><i class="fa-solid fa-users"></i>{{ ui('Personal information') }}</h2>
                <dl class="ma-personal-facts">
                    @foreach (['Name (Bangla)' => $member->name_bn, 'Name (English)' => $member->name_en, 'Father name' => $member->father_name, 'Mother name' => $member->mother_name, 'Birth date' => $member->birth_date ? system_date($member->birth_date) : null, 'Gender' => $member->gender ? ui(ucfirst($member->gender)) : null, 'Blood group' => $member->blood_group, 'National ID' => $member->nid, 'Phone' => $member->phone, 'Email' => $member->email, 'Institution' => $member->institution, 'Profession' => $member->profession?->displayName(), 'Designation' => $member->designation?->displayName(), 'Present address' => $member->address, 'Permanent address' => $member->permanent_address] as $label => $value)
                        <div>
                            <dt>{{ ui($label) }}</dt>
                            <dd>{{ filled($value) ? $value : ui('Not provided') }}</dd>
                        </div>
                    @endforeach
                </dl>
            </section>
            <div class="md-stack">
                <section class="md-panel" id="application-documents">
                    <h2 class="ma-panel-heading"><i class="fa-solid fa-file-lines"></i>{{ ui('Uploaded documents') }}</h2>
                    <table class="ma-document-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ ui('Document type') }}</th>
                                <th>{{ ui('File name') }}</th>
                                <th>{{ ui('Status') }}</th>
                                <th>{{ ui('View') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach (['nid' => ['nid_softcopy_path', 'NID softcopy'], 'photo' => ['photo_path', 'Profile photo']] as $kind => [$field, $label])
                                <tr>
                                    <td>{{ system_number($loop->iteration) }}</td>
                                    <td><i
                                            class="fa-solid {{ $kind === 'nid' ? 'fa-file-pdf ma-red' : 'fa-image' }}"></i>{{ ui($label) }}
                                    </td>
                                    <td class="ma-document-name" title="{{ basename($member->$field ?? '') }}">
                                        {{ $member->$field ? basename($member->$field) : ui('Not provided') }}</td>
                                    <td>
                                        @if ($member->$field)
                                        <span class="ma-uploaded">{{ ui('Uploaded') }}</span>@else<span
                                                class="ma-muted">{{ ui('Not provided') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($member->$field)
                                            <a class="md-icon-button"
                                                href="{{ request()->fullUrlWithQuery(['document' => $kind, 'tab' => 'documents']) }}#application-preview"
                                                aria-label="{{ ui('View document') }}"><i
                                                    class="fa-regular fa-eye"></i></a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </section>
                <section class="md-panel" id="application-preview">
                    <h2 class="ma-panel-heading"><i
                            class="fa-regular fa-id-card"></i>{{ ui($previewType === 'nid' ? 'NID preview' : 'Profile photo') }}
                    </h2>
                    <div class="ma-document-preview">
                        @if ($previewPath)
                            @if (strtolower(pathinfo($previewPath, PATHINFO_EXTENSION)) === 'pdf')
                                <object data="{{ asset($previewPath) }}" type="application/pdf"
                                    aria-label="{{ ui('NID preview') }}"><a href="{{ asset($previewPath) }}"
                                    target="_blank" rel="noopener">{{ ui('View document') }}</a></object>@else<img
                                    src="{{ asset($previewPath) }}"
                                    alt="{{ ui($previewType === 'nid' ? 'NID preview' : 'Profile photo') }}">
                            @endif
                            <a class="md-button" href="{{ asset($previewPath) }}" target="_blank" rel="noopener">
                            <i class="fa-solid fa-up-right-from-square"></i>{{ ui('View document') }}</a>@else<div
                                class="ma-no-preview"><i class="fa-regular fa-file-image"></i>
                                <p>{{ ui('Not provided') }}</p>
                            </div>
                        @endif
                    </div>
                </section>
                <section class="md-panel" id="application-summary">
                    <h2 class="ma-panel-heading"><i class="fa-solid fa-users"></i>{{ ui('Membership details') }}</h2>
                    <dl class="ma-facts">
                        <div>
                            <dt>{{ ui('Organization') }}</dt>
                            <dd>{{ $application->organization->displayName() }}</dd>
                        </div>
                        <div>
                            <dt>{{ ui('Membership type') }}</dt>
                            <dd>{{ membership_type_name($application->member_type) }}</dd>
                        </div>
                        <div>
                            <dt>{{ ui('Status') }}</dt>
                            <dd>@include('admin.membership-design.badge', [
                                'state' => $application->application_status,
                            ])</dd>
                        </div>
                    </dl>
                </section>
            </div>
            <aside class="md-stack">
                <section class="md-panel" id="application-payment">
                    <h2 class="ma-panel-heading"><i
                            class="fa-solid fa-bangladeshi-taka-sign"></i>{{ ui('Payment') }}</h2>
                    <dl class="ma-facts">
                        <div>
                            <dt>{{ ui('Amount') }}</dt>
                            <dd>৳ {{ system_number($payment?->payableAmount() ?? \App\Models\MembershipPayment::defaultFee()) }}</dd>
                        </div>
                        <div>
                            <dt>{{ ui('Payment status') }}</dt>
                            <dd>
                                @if ($payment)
                                    @include('admin.membership-design.badge', ['state' => $payment->payment_status, 'kind' => 'payment'])
                                @else
                                    <span class="ma-muted">{{ ui('Not provided') }}</span>
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt>{{ ui('Payment method') }}</dt>
                            <dd>{{ $payment?->payment_method ?: ui('Not provided') }}</dd>
                        </div>
                        <div>
                            <dt>{{ ui('Transaction ID') }}</dt>
                            <dd>{{ $payment?->transaction_id ?: ui('Not provided') }}</dd>
                        </div>
                        <div>
                            <dt>{{ ui('Date') }}</dt>
                            <dd>{{ $payment?->date ? system_date($payment->date) : ui('Not provided') }}</dd>
                        </div>
                    </dl>
                    @error('payment')
                        <small class="md-error" style="display:block;padding:0 12px 8px">{{ $message }}</small>
                    @enderror
                    @can('membership-payments.view')
                        @can('membership-applications.decide')
                            @if (! $payment || $payment->needsPayment())
                                <div style="padding:0 12px 12px">
                                    <button type="button" class="md-button md-success"
                                        data-payment-open="payment-dialog-{{ $application->id }}">
                                        <i class="fa-solid fa-bangladeshi-taka-sign" aria-hidden="true"></i>{{ ui('Pay') }}
                                    </button>
                                </div>
                                @include('admin.members.profile.payment-dialog')
                            @endif
                        @endcan
                    @endcan
                </section>
                <section class="md-panel ma-decision" id="application-decision">
                    <h2 class="ma-panel-heading"><i
                            class="fa-solid fa-shield-halved"></i>{{ ui('Verification & decision') }}</h2>
                    @can('membership-applications.decide')<form class="md-person-form" method="POST"
                            action="{{ route('admin.membership-applications.update', ['person' => $application->member_id, 'organization' => $application->organization_id]) }}">
                            @csrf
                            <label class="ma-form-label">{{ ui('Decision') }} <em>*</em></label>
                            <div class="ma-decision-options">
                                @foreach (['approve' => ['Approve', 'fa-circle-check'], 'correction' => ['Request correction', 'fa-circle-exclamation'], 'reject' => ['Reject', 'fa-circle-xmark']] as $value => [$label, $icon])
                                    <label class="ma-choice-{{ $value }}"><input type="radio" name="decision"
                                            value="{{ $value }}" @checked(old(
                                                    'decision',
                                                    match ($application->application_status) {
                                                        'approved' => 'approve',
                                                        'correction' => 'correction',
                                                        'rejected' => 'reject',
                                                        default => 'approve',
                                                    }) === $value)><i
                                            class="fa-solid {{ $icon }}"></i><span>{{ ui($label) }}</span></label>
                                @endforeach
                            </div>
                            <label class="md-field">{{ ui('Reviewer remarks') }}
                                <textarea name="remarks" rows="4" maxlength="1000" placeholder="{{ ui('Write review notes') }}">{{ old('remarks', $application->review_note) }}</textarea>
                                @error('remarks')
                                    <small class="md-error">{{ $message }}</small>
                                @enderror
                            </label>
                            <div class="ma-validity-fields"><label class="md-field">{{ ui('Start date') }}<input
                                        type="date" name="starts_at"
                                        value="{{ old('starts_at', $application->starts_at?->toDateString()) }}">
                                    @error('starts_at')
                                        <small class="md-error">{{ $message }}</small>
                                    @enderror
                                </label>
                                <label class="md-field">{{ ui('Expiry date') }}<input type="date" name="expires_at"
                                        value="{{ old('expires_at', $application->expires_at?->toDateString()) }}">
                                    @error('expires_at')
                                        <small class="md-error">{{ $message }}</small>
                                    @enderror
                                </label>
                            </div>
                            <button class="md-button ma-save-decision"><i
                                    class="fa-solid fa-check"></i>{{ ui('Save decision') }}</button><button
                                class="md-button ma-mark-review" name="decision" value="under-review"><i
                                    class="fa-solid fa-magnifying-glass"></i>{{ ui('Under review') }}</button>
                        </form>
                    @else<p class="ma-readonly-status">@include('admin.membership-design.badge', [
                        'state' => $application->application_status,
                    ])</p>
                    <p>{{ $application->review_note ?: ui('Not provided') }}</p>@endcan
                </section>
                <section class="md-panel" id="application-history">
                    <h2 class="ma-panel-heading"><i class="fa-regular fa-file-lines"></i>{{ ui('Application history') }}
                    </h2>
                    <ol class="ma-history">
                        <li><i class="fa-solid fa-circle-check"></i>
                            <div><b>{{ ui('Application submitted') }}</b><small>{{ ui('Applicant') }}</small></div>
                            <time>{{ system_datetime($application->created_at) }}</time>
                        </li>
                        @foreach ($application->review_history ?? [] as $event)
                            <li><i
                                    class="fa-solid {{ $event['status'] === 'rejected' ? 'fa-circle-xmark ma-red' : 'fa-circle-check' }}"></i>
                                <div>
                                    <b>{{ ui(ucfirst(str_replace('-', ' ', $event['status']))) }}</b><small>{{ $event['reviewer'] }}</small>
                                    @if ($event['remarks'])
                                        <p>{{ $event['remarks'] }}</p>
                                    @endif
                                </div>
                                <time>{{ system_datetime($event['at']) }}</time>
                            </li>
                        @endforeach
                    </ol>
                </section>
            </aside>
        </div>
    </div>
    @include('admin.membership-applications.assets')
@endsection
{{-- Opens / closes the "Pay" popup --}}
@push('scripts')
    <script>
        document.querySelectorAll('[data-payment-open]').forEach(function(button) {
            button.addEventListener('click', function() {
                document.getElementById(button.dataset.paymentOpen)?.showModal();
            });
        });
        document.querySelectorAll('[data-payment-close]').forEach(function(button) {
            button.addEventListener('click', function() {
                button.closest('dialog')?.close();
            });
        });
    </script>
@endpush

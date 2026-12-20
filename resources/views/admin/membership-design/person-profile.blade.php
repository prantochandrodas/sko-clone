@php
    $activeTab = request('tab', 'overview');
    $primaryApplication = $applications->firstWhere('application_status', 'approved') ?? $applications->first();
    $primaryMemberType = $primaryApplication?->member_type ?? $member->member_type;
    $validityText =
        $primaryApplication?->starts_at || $primaryApplication?->expires_at
            ? ($primaryApplication->starts_at ? system_date($primaryApplication->starts_at) : '—') .
                ' – ' .
                ($primaryApplication->expires_at ? system_date($primaryApplication->expires_at) : '—')
            : ui('Not provided');
    $approvedCount = $applications->where('application_status', 'approved')->count();
    $documentCount = ($member->photo_path ? 1 : 0) + ($member->nid_softcopy_path ? 1 : 0);

    $presentAddressParts = array_filter([
        $member->present_village,
        $member->present_post_office,
        $member->upazila?->displayName(),
        $member->metropolitan?->displayName(),
        $member->district?->displayName(),
        $member->division?->displayName(),
    ]);
    $permanentAddressParts = array_filter([
        $member->permanent_village,
        $member->permanent_post_office,
        $member->permanentUpazila?->displayName(),
        $member->permanentMetropolitan?->displayName(),
        $member->permanentDistrict?->displayName(),
        $member->permanentDivision?->displayName(),
    ]);

    $personalFacts = [
        'Member code' => $member->member_code,
        'Name (Bangla)' => $member->name_bn,
        'Name (English)' => $member->name_en,
        'Father name' => $member->father_name,
        'Mother name' => $member->mother_name,
        'Birth date' => $member->birth_date ? system_date($member->birth_date) : null,
        'Gender' => $member->gender ? ui(ucfirst($member->gender)) : null,
        'Blood group' => $member->blood_group,
        'National ID' => $member->nid,
        'Phone' => $member->phone,
        'WhatsApp number' => $member->whatsapp,
        'Email' => $member->email,
        'Division' => $member->division?->displayName(),
        'District' => $member->district?->displayName(),
        'Upazila' => $member->upazila?->displayName(),
        'Metropolitan' => $member->metropolitan?->displayName(),
        'Present address' =>
            $member->address ?: ($presentAddressParts !== [] ? implode(', ', $presentAddressParts) : null),
        'Permanent address' =>
            $member->permanent_address ?:
            ($permanentAddressParts !== []
                ? implode(', ', $permanentAddressParts)
                : null),
        'Registration date' => $member->created_at ? system_datetime($member->created_at) : null,
    ];

    $documents = [
        'nid' => [
            'label' => 'NID softcopy',
            'path' => $member->nid_softcopy_path,
            'icon' =>
                $member->nid_softcopy_path &&
                strtolower(pathinfo($member->nid_softcopy_path, PATHINFO_EXTENSION)) === 'pdf'
                    ? 'fa-file-pdf'
                    : 'fa-file-image',
        ],
        'photo' => ['label' => 'Profile photo', 'path' => $member->photo_path, 'icon' => 'fa-file-image'],
    ];
    $selectedDocKey = request('document');
    if (!in_array($selectedDocKey, ['nid', 'photo'], true) || !$documents[$selectedDocKey]['path']) {
        $selectedDocKey = $member->nid_softcopy_path ? 'nid' : ($member->photo_path ? 'photo' : null);
    }
    $selectedDocPath = $selectedDocKey ? $documents[$selectedDocKey]['path'] : null;
@endphp

<div class="md-toolbar">
    <a class="md-button"
        href="{{ route(auth()->user()?->can('members.view') ? 'admin.members.index' : 'admin.member.index') }}">
        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>{{ ui('Back to list') }}
    </a>
    <div class="md-actions">
        <a class="md-button md-small md-green-text" href="{{ request()->fullUrlWithQuery(['format' => 'csv']) }}">
            <i class="fa-solid fa-file-excel" aria-hidden="true"></i>{{ ui('Export CSV') }}
        </a>
        @can('members.print')
            <a class="md-button md-small" target="_blank" href="{{ route('admin.members.show.print', $member) }}">
                <i class="fa-solid fa-print" aria-hidden="true"></i>{{ ui('Print') }}
            </a>
        @endcan
        @can('members.pdf')
            <a class="md-button md-small" href="{{ route('admin.members.show.pdf', $member) }}">
                <i class="fa-regular fa-file-pdf" aria-hidden="true"></i>{{ ui('Download PDF') }}
            </a>
        @endcan
        @can('persons.edit')
            <a class="md-button md-success" href="{{ route('admin.members.edit', $member) }}">
                <i class="fa-solid fa-pen" aria-hidden="true"></i>{{ ui('Edit profile') }}
            </a>
        @endcan
    </div>
</div>

<section class="md-person-card">
    <div class="md-person-identity">
        @if ($member->photo_path)
            <img class="md-avatar-photo" src="{{ asset($member->photo_path) }}" alt="{{ $member->displayName() }}">
        @else
            @include('admin.membership-design.avatar', [
                'person' => ['id' => $member->id, 'name_en' => $member->name_en ?: $member->name_bn],
                'large' => true,
            ])
        @endif
        <div>
            <h2>{{ $member->name_bn }}</h2>
            <strong>{{ $member->name_en }}</strong>
            <span class="md-person-tag">{{ $member->profession?->displayName() ?: ui('Registered member') }}</span>
            <small>{{ ui('Member code') }}: {{ $member->member_code }}</small>
            @if ($member->designation)
                <small>{{ ui('Designation') }}: {{ $member->designation->displayName() }}</small>
            @endif
            @include('admin.membership-design.badge', ['state' => $member->status])
        </div>
    </div>
    <dl class="md-compact-facts">
        <div>
            <dt>{{ ui('Organization') }}</dt>
            <dd>{{ $member->organizationNames() ?: ui('Not provided') }}</dd>
        </div>
        <div>
            <dt>{{ ui('Membership type') }}</dt>
            <dd>{{ $primaryMemberType ? membership_type_name($primaryMemberType) : ui('Not provided') }}</dd>
        </div>
        <div>
            <dt>{{ ui('Validity period') }}</dt>
            <dd>{{ $validityText }}</dd>
        </div>
        <div>
            <dt>{{ ui('Phone') }}</dt>
            <dd>{{ $member->phone ?: ui('Not provided') }}</dd>
        </div>
        <div>
            <dt>{{ ui('Email') }}</dt>
            <dd>{{ $member->email ?: ui('Not provided') }}</dd>
        </div>
    </dl>
    <div class="md-person-metrics">
        <div><i class="fa-solid fa-users"
                aria-hidden="true"></i><strong>{{ system_number($applications->count()) }}</strong><small>{{ ui('Memberships') }}</small>
        </div>
        <div><i class="fa-solid fa-circle-check"
                aria-hidden="true"></i><strong>{{ system_number($approvedCount) }}</strong><small>{{ ui('Approved') }}</small>
        </div>
        <div><i class="fa-solid fa-folder-open"
                aria-hidden="true"></i><strong>{{ system_number($documentCount) }}</strong><small>{{ ui('Documents') }}</small>
        </div>
    </div>
</section>

@include('admin.membership-design.profile-tabs')

<div class="md-profile-grid" id="profile-content">
    <section class="md-panel">
        <h2><i class="fa-solid fa-circle-info" aria-hidden="true"></i>{{ ui('Personal information') }}</h2>
        <dl class="md-facts">
            @foreach ($personalFacts as $label => $value)
                <div>
                    <dt>{{ ui($label) }}</dt>
                    <dd>{{ filled($value) ? $value : ui('Not provided') }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    <div class="md-stack">
        @if ($activeTab === 'documents')
            <section class="md-panel">
                <h2><i class="fa-solid fa-folder-open" aria-hidden="true"></i>{{ ui('Documents') }}</h2>
                <div class="md-document-list">
                    @foreach ($documents as $docKey => $doc)
                        @if ($doc['path'])
                            <a
                                href="{{ request()->fullUrlWithQuery(['tab' => 'documents', 'document' => $docKey]) }}#profile-content">
                                <i class="fa-solid {{ $doc['icon'] }}" aria-hidden="true"></i>
                                <span>{{ ui($doc['label']) }}<small>{{ basename($doc['path']) }}</small></span>
                                @include('admin.membership-design.badge', ['state' => 'verified'])
                                <i class="fa-regular fa-eye" aria-hidden="true"></i>
                            </a>
                        @else
                            <div class="md-document-empty-row">
                                <i class="fa-solid {{ $doc['icon'] }}" aria-hidden="true"></i>
                                <span>{{ ui($doc['label']) }}<small>{{ ui('Not provided') }}</small></span>
                            </div>
                        @endif
                    @endforeach
                </div>
                @if ($selectedDocPath)
                    <div class="md-doc-preview">
                        @if (strtolower(pathinfo($selectedDocPath, PATHINFO_EXTENSION)) === 'pdf')
                            <object data="{{ asset($selectedDocPath) }}" type="application/pdf"
                                aria-label="{{ ui($documents[$selectedDocKey]['label']) }}">
                                <a class="md-button" href="{{ asset($selectedDocPath) }}" target="_blank"
                                    rel="noopener">{{ ui('View document') }}</a>
                            </object>
                        @else
                            <img src="{{ asset($selectedDocPath) }}"
                                alt="{{ ui($documents[$selectedDocKey]['label']) }}">
                        @endif
                        <a class="md-button md-small" href="{{ asset($selectedDocPath) }}" target="_blank"
                            rel="noopener">
                            <i class="fa-solid fa-arrow-up-right-from-square"
                                aria-hidden="true"></i>{{ ui('View document') }}
                        </a>
                    </div>
                @endif
            </section>
        @elseif($activeTab === 'history')
            <section class="md-panel">
                <h2><i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i>{{ ui('Activity history') }}</h2>
                @if ($activityEvents->isNotEmpty())
                    <ol class="md-timeline">
                        @foreach ($activityEvents as $event)
                            <li>
                                <i class="fa-solid {{ $event['icon'] }}" aria-hidden="true"></i>
                                <div>
                                    <b>{{ $event['title'] }}</b>
                                    <small>{{ system_datetime($event['at']) }}</small>
                                    <span>{{ $event['subtitle'] }}</span>
                                    @if (!empty($event['remarks']))
                                        <span>{{ $event['remarks'] }}</span>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                @else
                    <p class="md-empty">{{ ui('No records found') }}</p>
                @endif
            </section>
        @elseif($activeTab === 'personal')
            <section class="md-panel">
                <h2><i class="fa-solid fa-location-dot" aria-hidden="true"></i>{{ ui('Address') }}</h2>
                <dl class="md-facts">
                    <div>
                        <dt>{{ ui('Division') }}</dt>
                        <dd>{{ $member->division?->displayName() ?: ui('Not provided') }}</dd>
                    </div>
                    <div>
                        <dt>{{ ui('District') }}</dt>
                        <dd>{{ $member->district?->displayName() ?: ui('Not provided') }}</dd>
                    </div>
                    <div>
                        <dt>{{ ui('Upazila') }}</dt>
                        <dd>{{ $member->upazila?->displayName() ?: ui('Not provided') }}</dd>
                    </div>
                    <div>
                        <dt>{{ ui('Metropolitan') }}</dt>
                        <dd>{{ $member->metropolitan?->displayName() ?: ui('Not provided') }}</dd>
                    </div>
                    <div>
                        <dt>{{ ui('Present address') }}</dt>
                        <dd>{{ $member->address ?: ($presentAddressParts !== [] ? implode(', ', $presentAddressParts) : ui('Not provided')) }}
                        </dd>
                    </div>
                    <div>
                        <dt>{{ ui('Permanent address') }}</dt>
                        <dd>{{ $member->permanent_address ?: ($permanentAddressParts !== [] ? implode(', ', $permanentAddressParts) : ui('Not provided')) }}
                        </dd>
                    </div>
                </dl>
            </section>
        @elseif($activeTab === 'education')
            <div class="md-two">
                <section class="md-panel">
                    <h2><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i>{{ ui('Education') }}</h2>
                    <dl class="md-facts">
                        <div>
                            <dt>{{ ui('Highest qualification') }}</dt>
                            <dd>{{ $member->qualification ?: ui('Not provided') }}</dd>
                        </div>
                        <div>
                            <dt>{{ ui('Institution') }}</dt>
                            <dd>{{ $member->institution ?: ui('Not provided') }}</dd>
                        </div>
                    </dl>
                </section>
                <section class="md-panel">
                    <h2><i class="fa-solid fa-briefcase" aria-hidden="true"></i>{{ ui('Professional information') }}
                    </h2>
                    <dl class="md-facts">
                        <div>
                            <dt>{{ ui('Profession') }}</dt>
                            <dd>{{ $member->profession?->displayName() ?: ui('Not provided') }}</dd>
                        </div>
                        <div>
                            <dt>{{ ui('Designation') }}</dt>
                            <dd>{{ $member->designation?->displayName() ?: ui('Not provided') }}</dd>
                        </div>
                        <div>
                            <dt>{{ ui('Workplace') }}</dt>
                            <dd>{{ $member->workplace ?: ui('Not provided') }}</dd>
                        </div>
                        <div>
                            <dt>{{ ui('Work Experience') }}</dt>
                            <dd>{{ $member->work_experience ?: ui('Not provided') }}</dd>
                        </div>
                        <div>
                            <dt>{{ ui('Index number') }}</dt>
                            <dd>{{ $member->index_number ?: ui('Not provided') }}</dd>
                        </div>
                        <div>
                            <dt>{{ ui('Job status') }}</dt>
                            <dd>{{ $member->job_status ? ui(ucfirst($member->job_status)) : ui('Not provided') }}</dd>
                        </div>
                    </dl>
                </section>
            </div>
        @endif

        @if (in_array($activeTab, ['overview', 'memberships', 'committee'], true))
            <section class="md-panel">
                <h2><i class="fa-solid fa-users" aria-hidden="true"></i>{{ ui('Organization memberships') }}</h2>
                <div class="md-table-wrap">
                    <table class="md-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ ui('Organization') }}</th>
                                <th>{{ ui('Membership type') }}</th>
                                <th>{{ ui('Validity period') }}</th>
                                <th>{{ ui('Status') }}</th>
                                <th>{{ ui('Payment status') }}</th>
                                <th>{{ ui('Payment') }}</th>
                                <th>{{ ui('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($applications as $application)
                                <tr>
                                    <td><span class="md-code">#{{ system_number($application->id) }}</span></td>
                                    <td>
                                        <b>{{ $application->organization?->displayName() ?? ui('Not provided') }}</b>
                                        <small>{{ $application->code() }}@if ($application->organization?->acronym)
                                                &middot; {{ $application->organization->acronym }}
                                            @endif
                                        </small>
                                    </td>
                                    <td><span
                                            class="md-type">{{ $application->member_type ? membership_type_name($application->member_type) : ui('Not provided') }}</span>
                                    </td>
                                    <td>
                                        @if ($application->starts_at || $application->expires_at)
                                            {{ $application->starts_at ? system_date($application->starts_at) : '—' }}
                                            &ndash;
                                            {{ $application->expires_at ? system_date($application->expires_at) : '—' }}
                                        @else
                                            {{ ui('Not provided') }}
                                        @endif
                                    </td>
                                    <td>@include('admin.membership-design.badge', [
                                        'state' => $application->application_status,
                                    ])</td>
                                    @php($payment = $payments->get($application->organization_id))
                                    <td>
                                        @if ($payment)
                                            @include('admin.membership-design.badge', [
                                                'state' => $payment->payment_status,
                                            ])
                                        @else
                                            <span class="md-muted">&mdash;</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php($canPay = !$payment || ($payment->payment_status !== 'verified' && (blank($payment->transaction_id) || in_array($payment->payment_status, ['rejected', 'correction'], true))))
                                        @can('membership-payments.view')
                                            @if ($canPay)
                                                <button type="button" class="md-button md-small md-success"
                                                    data-payment-open="payment-dialog-{{ $application->id }}"><i
                                                        class="fa-solid fa-bangladeshi-taka-sign"
                                                        aria-hidden="true"></i>{{ ui('Pay') }}</button>
                                                <dialog class="md-payment-dialog"
                                                    id="payment-dialog-{{ $application->id }}">
                                                    <form method="POST"
                                                        action="{{ route('admin.member.payments.store', $member->id) }}">
                                                        @csrf
                                                        <input type="hidden" name="organization_id"
                                                            value="{{ $application->organization_id }}">
                                                        <h3>{{ ui('Payment') }} &middot;
                                                            {{ $application->organization?->displayName() }}</h3>
                                                        <label class="md-field">{{ ui('Payment method') }}
                                                            <select name="payment_method" required>
                                                                @foreach (\App\Models\MembershipPayment::METHODS as $method)
                                                                    <option value="{{ $method }}">
                                                                        {{ $method }}</option>
                                                                @endforeach
                                                            </select>
                                                        </label>
                                                        <label class="md-field">{{ ui('Transaction ID') }}<input
                                                                name="transaction_id" maxlength="100" required></label>
                                                        <label class="md-field">{{ ui('Date') }}<input type="date"
                                                                name="date" max="{{ now()->toDateString() }}"
                                                                value="{{ now()->toDateString() }}"></label>
                                                        <div class="md-actions">
                                                            <button type="button" class="md-button"
                                                                data-payment-close>{{ ui('Cancel') }}</button>
                                                            <button
                                                                class="md-button md-primary">{{ ui('Submit payment') }}</button>
                                                        </div>
                                                    </form>
                                                </dialog>
                                            @else
                                                <span class="md-muted">&mdash;</span>
                                            @endif
                                        @else
                                            <span class="md-muted">&mdash;</span>
                                        @endcan
                                    </td>
                                    <td>
                                        @can('membership-applications.review')
                                            <a class="md-icon-button"
                                                href="{{ route('admin.membership-applications.show', ['person' => $member->id, 'organization_id' => $application->organization_id]) }}"
                                                title="{{ ui('Review') }}">
                                                <i class="fa-regular fa-eye" aria-hidden="true"></i>
                                            </a>
                                        @else
                                            <span class="md-muted">—</span>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="md-empty">{{ ui('No records found') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($errors->any())
                    <small class="md-error">{{ $errors->first() }}</small>
                @endif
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
            </section>
        @endif

        @if (in_array($activeTab, ['overview', 'committee'], true))
            <section class="md-panel">
                <h2><i class="fa-solid fa-sitemap" aria-hidden="true"></i>{{ ui('Committee & responsibilities') }}
                </h2>
                <dl class="md-facts">
                    <div>
                        <dt>{{ ui('Current organizational post') }}</dt>
                        <dd>{{ $member->current_organizational_post ?: ui('Not provided') }}</dd>
                    </div>
                    <div>
                        <dt>{{ ui('Previous organizational post') }}</dt>
                        <dd>{{ $member->previous_organizational_post ?: ui('Not provided') }}</dd>
                    </div>
                    <div>
                        <dt>{{ ui('Index number') }}</dt>
                        <dd>{{ $member->index_number ?: ui('Not provided') }}</dd>
                    </div>
                    <div>
                        <dt>{{ ui('Job status') }}</dt>
                        <dd>{{ $member->job_status ? ui(ucfirst($member->job_status)) : ui('Not provided') }}</dd>
                    </div>
                </dl>
            </section>
        @endif

        @if ($activeTab === 'overview')
            <div class="md-two">
                <section class="md-panel">
                    <h2><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i>{{ ui('Education') }}</h2>
                    <dl class="md-facts">
                        <div>
                            <dt>{{ ui('Highest qualification') }}</dt>
                            <dd>{{ $member->qualification ?: ui('Not provided') }}</dd>
                        </div>
                        <div>
                            <dt>{{ ui('Institution') }}</dt>
                            <dd>{{ $member->institution ?: ui('Not provided') }}</dd>
                        </div>
                    </dl>
                </section>
                <section class="md-panel">
                    <h2><i class="fa-solid fa-briefcase" aria-hidden="true"></i>{{ ui('Professional information') }}
                    </h2>
                    <dl class="md-facts">
                        <div>
                            <dt>{{ ui('Profession') }}</dt>
                            <dd>{{ $member->profession?->displayName() ?: ui('Not provided') }}</dd>
                        </div>
                        <div>
                            <dt>{{ ui('Designation') }}</dt>
                            <dd>{{ $member->designation?->displayName() ?: ui('Not provided') }}</dd>
                        </div>
                        <div>
                            <dt>{{ ui('Workplace') }}</dt>
                            <dd>{{ $member->workplace ?: ui('Not provided') }}</dd>
                        </div>
                        <div>
                            <dt>{{ ui('Experience') }}</dt>
                            <dd>{{ $member->work_experience ?: ui('Not provided') }}</dd>
                        </div>
                    </dl>
                </section>
            </div>
        @endif
    </div>

    <aside class="md-stack">
        <section class="md-panel">
            <h2><i class="fa-solid fa-folder-open" aria-hidden="true"></i>{{ ui('Documents') }}</h2>
            <div class="md-document-list">
                @foreach ($documents as $doc)
                    @if ($doc['path'])
                        <a href="{{ asset($doc['path']) }}" target="_blank" rel="noopener">
                            <i class="fa-solid {{ $doc['icon'] }}" aria-hidden="true"></i>
                            <span>{{ ui($doc['label']) }}<small>{{ basename($doc['path']) }}</small></span>
                            @include('admin.membership-design.badge', ['state' => 'verified'])
                            <i class="fa-regular fa-eye" aria-hidden="true"></i>
                        </a>
                    @else
                        <div class="md-document-empty-row">
                            <i class="fa-solid {{ $doc['icon'] }}" aria-hidden="true"></i>
                            <span>{{ ui($doc['label']) }}<small>{{ ui('Not provided') }}</small></span>
                        </div>
                    @endif
                @endforeach
            </div>
        </section>

        <section class="md-panel">
            <h2><i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i>{{ ui('Activity history') }}</h2>
            @if ($activityEvents->isNotEmpty())
                <ol class="md-timeline">
                    @foreach ($activityEvents as $event)
                        <li>
                            <i class="fa-solid {{ $event['icon'] }}" aria-hidden="true"></i>
                            <div>
                                <b>{{ $event['title'] }}</b>
                                <small>{{ system_datetime($event['at']) }}</small>
                                <span>{{ $event['subtitle'] }}</span>
                                @if (!empty($event['remarks']))
                                    <span>{{ $event['remarks'] }}</span>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ol>
            @else
                <p class="md-empty">{{ ui('No records found') }}</p>
            @endif
        </section>
    </aside>
</div>

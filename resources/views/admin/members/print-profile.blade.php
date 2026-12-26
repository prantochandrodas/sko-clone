{{-- Same information as the person profile page. Needs: $member and $profile (MemberController::profileData) --}}
@php
    $notProvided = ui('Not provided');
    $stateLabel = fn (?string $state, bool $payment = false): string => $state ? ui($payment && $state === 'verified' ? 'Paid' : ucfirst(str_replace('-', ' ', $state))) : '—';
    $photo = \App\Helpers\MemberPdf::imageData($member->photo_path);
    $applications = $profile['applications'];
    $payments = $profile['payments'];
    $primaryType = $profile['primaryMemberType'];
@endphp

<section class="print-profile-banner">
    <div class="print-profile-photo">
        @if ($photo)
            <img src="{{ $photo }}" alt="{{ $member->displayName() }}">
        @else
            <span>{{ mb_substr($member->name_bn ?: $member->name_en, 0, 1) }}</span>
        @endif
    </div>
    <div class="print-profile-name">
        <h3>{{ $member->name_bn }}</h3>
        <p>{{ $member->name_en }}</p>
        <b>{{ $member->profession?->displayName() ?: ui('Registered member') }}@if ($member->designation) &middot; {{ $member->designation->displayName() }}@endif</b>
        <small>{{ $member->workplace }}</small>
        <em class="print-state">{{ $stateLabel($member->status) }}</em>
    </div>
    <div class="print-profile-id">
        <span>{{ ui('Member code') }}</span>
        <strong>{{ $member->member_code }}</strong>
        <small>{{ ui('Registration date') }}</small>
        <b>{{ system_date($member->created_at) }}</b>
    </div>
</section>

<section class="print-profile-summary">
    @if (filled($member->phone))
        <div><span>{{ ui('Phone') }}</span><b>{{ $member->phone }}</b></div>
    @endif
    @if (filled($member->email))
        <div><span>{{ ui('Email') }}</span><b>{{ $member->email }}</b></div>
    @endif
    <div><span>{{ ui('Memberships') }}</span><b>{{ system_number($applications->count()) }}</b></div>
    <div><span>{{ ui('Approved') }}</span><b>{{ system_number($profile['approvedCount']) }}</b></div>
    <div><span>{{ ui('Documents') }}</span><b>{{ system_number($profile['documentCount']) }}</b></div>
</section>

@php
    $sections = [
        ['Personal information', $profile['personalFacts'], true],
        ['Education', [
            'Highest qualification' => $member->qualification,
            'Institution' => $member->institution,
        ], false],
        ['Professional information', [
            'Profession' => $member->profession?->displayName(),
            'Designation' => $member->designation?->displayName(),
            'Workplace' => $member->workplace,
            'Work Experience' => $member->work_experience,
            'Index number' => $member->index_number,
            'Job status' => $member->job_status ? ui(ucfirst($member->job_status)) : null,
        ], false],
        ['Committee & responsibilities', [
            'Current organizational post' => $member->current_organizational_post,
            'Previous organizational post' => $member->previous_organizational_post,
        ], false],
        ['Documents', collect($profile['documents'])->mapWithKeys(fn (array $doc): array => [
            $doc['label'] => $doc['path'] ? basename($doc['path']) : null,
        ])->all(), false],
    ];
@endphp

<div class="print-profile-grid">
    @foreach ($sections as [$title, $fields, $wide])
        <section class="print-profile-section {{ $wide ? 'print-profile-wide' : '' }}">
            <h4><span>{{ system_number($loop->iteration) }}</span>{{ ui($title) }}</h4>
            <dl>
                @foreach ($fields as $label => $value)
                    <div>
                        <dt>{{ ui($label) }}</dt>
                        <dd class="{{ filled($value) ? '' : 'empty-value' }}">{{ filled($value) ? $value : $notProvided }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>
    @endforeach
</div>

@if ($profile['committeeMemberships']->isNotEmpty())
    <section class="print-profile-section print-profile-block">
        <h4>{{ ui('Committee & responsibilities') }}</h4>
        <table class="report-table print-profile-table">
            <thead>
                <tr><th>#</th><th>{{ ui('Committee') }}</th><th>{{ ui('Organization') }}</th><th>{{ ui('Designation') }}</th><th>{{ ui('Status') }}</th></tr>
            </thead>
            <tbody>
                @foreach ($profile['committeeMemberships'] as $membership)
                    <tr>
                        <td class="row-number">{{ system_number($loop->iteration) }}</td>
                        <td><b>{{ $membership->committee?->name_bn ?? '—' }}</b></td>
                        <td>{{ $membership->committee?->organization?->displayName() ?? '—' }}</td>
                        <td>{{ $membership->displayDesignation() }}</td>
                        <td>{{ $membership->statusLabel() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
@endif

<section class="print-profile-section print-profile-block">
    <h4><span>{{ system_number(count($sections) + 1) }}</span>{{ ui('Organization memberships') }}</h4>
    <table class="report-table print-profile-table">
        <colgroup><col style="width:5%"><col style="width:29%"><col style="width:14%"><col style="width:22%"><col style="width:15%"><col style="width:15%"></colgroup>
        <thead>
            <tr>
                <th>#</th>
                <th>{{ ui('Organization') }}</th>
                <th>{{ ui('Membership type') }}</th>
                <th>{{ ui('Validity period') }}</th>
                <th>{{ ui('Status') }}</th>
                <th>{{ ui('Payment status') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($applications as $application)
                @php($payment = $payments->get($application->organization_id))
                <tr>
                    <td class="row-number">{{ system_number($loop->iteration) }}</td>
                    <td><b>{{ $application->organization?->displayName() ?? $notProvided }}</b><small>{{ $application->code() }}@if ($application->organization?->acronym) &middot; {{ $application->organization->acronym }}@endif</small></td>
                    <td>{{ $application->member_type ? membership_type_name($application->member_type) : $notProvided }}</td>
                    <td>
                        @if ($application->starts_at || $application->expires_at)
                            {{ $application->starts_at ? system_date($application->starts_at) : '—' }} &ndash; {{ $application->expires_at ? system_date($application->expires_at) : '—' }}
                        @else
                            {{ $notProvided }}
                        @endif
                    </td>
                    <td>{{ $stateLabel($application->application_status) }}</td>
                    <td>{{ $payment ? $stateLabel($payment->payment_status, true) : '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="report-empty">{{ ui('No records found') }}</td></tr>
            @endforelse
        </tbody>
    </table>
</section>

<section class="print-profile-section print-profile-block">
    <h4><span>{{ system_number(count($sections) + 2) }}</span>{{ ui('Activity history') }}</h4>
    <table class="report-table print-profile-table">
        <colgroup><col style="width:5%"><col style="width:22%"><col style="width:33%"><col style="width:20%"><col style="width:20%"></colgroup>
        <thead>
            <tr>
                <th>#</th>
                <th>{{ ui('Date') }}</th>
                <th>{{ ui('Activity') }}</th>
                <th>{{ ui('Details') }}</th>
                <th>{{ ui('Remarks') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($profile['activityEvents'] as $event)
                <tr>
                    <td class="row-number">{{ system_number($loop->iteration) }}</td>
                    <td>{{ system_datetime($event['at']) }}</td>
                    <td><b>{{ $event['title'] }}</b></td>
                    <td>{{ $event['subtitle'] }}</td>
                    <td>{{ filled($event['remarks'] ?? null) ? $event['remarks'] : '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="report-empty">{{ ui('No records found') }}</td></tr>
            @endforelse
        </tbody>
    </table>
</section>

<div class="report-signatures"><div><span></span><b>{{ ui('Member signature') }}</b></div><div><span></span><b>{{ ui('Verified by') }}</b></div></div>

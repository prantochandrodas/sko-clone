@extends('layouts.admin')
@section('title', ui('Member Search & Verification'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/organization.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/membership-design.css') }}">
    <style>
        .md-filters .vf-member { flex: 3 1 280px; min-width: 240px; display: flex; flex-direction: column; gap: 3px; font-size: 12px; }
        .md-filters .vf-member .select2-container { width: 100% !important; }
        .md-filters .vf-member .select2-selection--single { height: 37px; border: 1px solid #c9d7f9; border-radius: 6px; display: flex; align-items: center; }
        .md-filters .vf-member .select2-selection__rendered { line-height: 35px; color: #152b5a; padding-left: 10px; }
        .md-filters .vf-member .select2-selection__arrow { height: 35px; }
    </style>
@endpush
@section('content')
    {{-- Variables come from MemberController::verification(): $filters, $member (null until a member is searched),
         $organizationOptions, $typeOptions, $statusOptions, $selectedMemberText and the profile data
         ($applications, $payments, $personalFacts, $documents, $activityEvents, $verificationChecks, ...) --}}
    <div class="md-page" data-no-translate data-design-reference="27">
        @include('admin.design.hero', [
            'title' => 'Member Search & Verification',
            'section' => 'Central person and member management',
            'subtitle' => 'People, memberships, documents and approval workflows',
            'icon' => 'fa-user-check',
        ])

        <section class="md-panel">
            <h2><i class="fa-solid fa-magnifying-glass"></i>{{ ui('Search member') }}</h2>
            <form method="GET" action="{{ route('admin.memberships.verification') }}" class="md-filters">
                {{-- Not a <label>: a click inside a label is forwarded to the hidden <select> and opens the browser's own list --}}
                <div class="vf-member">
                    <span class="vf-caption">{{ ui('Member') }}</span>
                    <select name="member" id="vf-member" aria-label="{{ ui('Member') }}">
                        <option value=""></option>
                        @if ($member)
                            <option value="{{ $member->id }}" selected>{{ $selectedMemberText }}</option>
                        @endif
                    </select>
                </div>
                <label>{{ ui('Organization') }}
                    <select name="organization_id" id="vf-organization">
                        <option value="">{{ ui('All organizations') }}</option>
                        @foreach ($organizationOptions as $organization)
                            <option value="{{ $organization->id }}" @selected((string) ($filters['organization_id'] ?? '') === (string) $organization->id)>{{ $organization->acronym ?: $organization->displayName() }}</option>
                        @endforeach
                    </select>
                </label>
                <label>{{ ui('Membership type') }}
                    <select name="member_type" id="vf-type">
                        <option value="">{{ ui('All types') }}</option>
                        @foreach ($typeOptions as $type)
                            <option value="{{ $type->code }}" @selected(($filters['member_type'] ?? '') === $type->code)>{{ $type->displayName() }}</option>
                        @endforeach
                    </select>
                </label>
                <label>{{ ui('Status') }}
                    <select name="status" id="vf-status">
                        <option value="">{{ ui('All statuses') }}</option>
                        @foreach ($statusOptions as $state)
                            <option value="{{ $state }}" @selected(($filters['status'] ?? '') === $state)>{{ ui(ucfirst(str_replace('-', ' ', $state))) }}</option>
                        @endforeach
                    </select>
                </label>
                <button class="md-button md-primary"><i class="fa-solid fa-magnifying-glass"></i>{{ ui('Search') }}</button>
                <a class="md-button" href="{{ route('admin.memberships.verification') }}">{{ ui('Reset') }}</a>
            </form>
        </section>

        @if (! $member)
            <section class="md-panel">
                <p class="md-empty">{{ ui('Select a member and press Search to see the verification details.') }}</p>
            </section>
        @else
            @php($allChecked = collect($verificationChecks)->every(fn (array $check): bool => $check['ok']))
            <div class="md-stack">
                <section class="md-panel">
                    <div class="md-panel-heading">
                        <h2>{{ ui('Member details & verification') }}</h2>
                        @include('admin.membership-design.badge', ['state' => $allChecked ? 'verified' : 'pending'])
                    </div>
                    <div class="md-two">
                        <div>@include('admin.members.profile.summary-card')</div>
                        <div class="md-checklist">
                            <h3>{{ ui('Verification summary') }}</h3>
                            @foreach ($verificationChecks as $check)
                                <div>
                                    <i class="fa-solid {{ $check['ok'] ? 'fa-circle-check' : 'fa-circle-xmark' }}" @style(['color:#d62839' => ! $check['ok']])></i>
                                    <b>{{ ui($check['label']) }}</b>
                                    <span>{{ ui($check['ok'] ? 'Verified' : 'Not verified') }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>

                <section class="md-panel">
                    <h2><i class="fa-solid fa-users" aria-hidden="true"></i>{{ ui('Organization memberships') }}</h2>
                    <div class="md-table-wrap">
                        <table class="md-table">
                            <thead>
                                <tr>
                                    <th>{{ ui('Organization') }}</th>
                                    <th>{{ ui('Membership no') }}</th>
                                    <th>{{ ui('Membership type') }}</th>
                                    <th>{{ ui('Validity period') }}</th>
                                    <th>{{ ui('Status') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($applications as $application)
                                    <tr>
                                        <td>
                                            <b>{{ $application->organization?->displayName() ?? ui('Not provided') }}</b>
                                            @if ($application->organization?->acronym)
                                                <small>{{ $application->organization->acronym }}</small>
                                            @endif
                                        </td>
                                        <td><span class="md-code">{{ $application->code() }}</span></td>
                                        <td><span class="md-type">{{ $application->member_type ? membership_type_name($application->member_type) : ui('Not provided') }}</span></td>
                                        <td>
                                            @if ($application->starts_at || $application->expires_at)
                                                {{ $application->starts_at ? system_date($application->starts_at) : '—' }} &ndash; {{ $application->expires_at ? system_date($application->expires_at) : '—' }}
                                            @else
                                                {{ ui('Not provided') }}
                                            @endif
                                        </td>
                                        <td>@include('admin.membership-design.badge', ['state' => $application->application_status])</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="md-empty">{{ ui('No records found') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <div class="md-three">
                    @include('admin.members.profile.personal-facts')
                    @include('admin.members.profile.documents-list')
                    <section class="md-panel md-center">
                        <h2>{{ ui('Membership card') }}</h2>
                        <i class="fa-solid fa-qrcode md-qr" aria-hidden="true"></i>
                        <strong class="md-code md-block">{{ $member->member_code }}</strong>
                        <p>{{ $member->name_bn }}</p>
                        <small>{{ $validityText }}</small>
                    </section>
                </div>

                @include('admin.members.profile.activity-history')

                <div class="md-toolbar">
                    @canany(['persons.view', 'members.view'])
                        <a class="md-button" href="{{ route('admin.member.show', $member->id) }}">{{ ui('View person profile') }}</a>
                    @endcanany
                    @can('memberships.view')
                        <a class="md-button" href="{{ route('admin.memberships.show', $member->id) }}">{{ ui('Memberships') }}</a>
                    @endcan
                </div>
            </div>
        @endif
    </div>
@endsection
@push('scripts')
    <script src="{{ asset('assets/admin/membership-design.js') }}"></script>
    <script>
        jQuery(function($) {
            const $member = $('#vf-member');
            $member.select2({
                width: '100%',
                allowClear: true,
                placeholder: @js(ui('Select member by name, ID, phone or NID')),
                language: document.documentElement.lang === 'bn' ? 'bn' : 'en',
                ajax: {
                    url: @js(route('admin.memberships.verification.members')),
                    dataType: 'json',
                    delay: 250,
                    data: params => ({
                        q: params.term || '',
                        page: params.page || 1,
                        organization_id: $('#vf-organization').val(),
                        member_type: $('#vf-type').val(),
                        status: $('#vf-status').val()
                    }),
                    processResults: data => data
                }
            });
            // A new filter value gives a new member list, so the chosen member is cleared.
            $('#vf-organization, #vf-type, #vf-status').on('change', () => $member.val(null).trigger('change'));
        });
    </script>
@endpush

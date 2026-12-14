@extends('layouts.admin')
@section('title', ui('Central Person Directory'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/organization.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/membership-design.css') }}">
@endpush
@section('content')
    @php($screen = 'directory')
    <div class="md-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'Central Person Directory',
            'section' => 'Central person and member management',
            'subtitle' => 'People, memberships, documents and approval workflows',
            'icon' => 'fa-people-group',
        ])
        @include('admin.membership-design.navigation')

        @include('admin.membership-design.stats', ['cards' => [
            ['Total people', (int) $totals->total, 'fa-users', 'blue'],
            ['Active', (int) $totals->active, 'fa-circle-check', 'green'],
            ['Pending', (int) $totals->pending, 'fa-clock', 'orange'],
            ['Male', (int) $totals->male, 'fa-person', 'blue'],
            ['Female', (int) $totals->female, 'fa-person-dress', 'pink'],
        ]])

        <form method="GET" class="md-filters">
            <input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
            <label class="md-search"><i class="fa-solid fa-magnifying-glass"></i>
                <input name="search" value="{{ request('search') }}" placeholder="{{ ui('Search name, ID, phone or NID') }}" aria-label="{{ ui('Search') }}">
            </label>
            <label>{{ ui('Organization') }}
                <select name="organization_id">
                    <option value="">{{ ui('All organizations') }}</option>
                    @foreach ($memberOrganizations as $organization)
                        <option value="{{ $organization->id }}" @selected((int) request('organization_id') === $organization->id)>{{ $organization->displayName() }}</option>
                    @endforeach
                </select>
            </label>
            <label>{{ ui('Membership type') }}
                <select name="member_type">
                    <option value="">{{ ui('All types') }}</option>
                    @foreach ($membershipTypes as $type)
                        <option value="{{ $type->code }}" @selected(request('member_type') === $type->code)>{{ $type->displayName() }}</option>
                    @endforeach
                </select>
            </label>
            <label>{{ ui('Status') }}
                <select name="status">
                    <option value="">{{ ui('All statuses') }}</option>
                    @foreach ($statuses as $state)
                        <option value="{{ $state }}" @selected(request('status') === $state)>{{ ui(ucfirst($state)) }}</option>
                    @endforeach
                </select>
            </label>
            <button class="md-button md-primary"><i class="fa-solid fa-magnifying-glass"></i>{{ ui('Search') }}</button>
            <a class="md-button" href="{{ url()->current() }}">{{ ui('Reset') }}</a>
        </form>

        <section class="md-panel">
            <div class="md-panel-heading">
                <h2><i class="fa-solid fa-users"></i>{{ ui('Central Person Directory') }}</h2>
                @include('admin.membership-design.exports')
                @can('persons.create')
                    <a class="md-button md-success" href="{{ route('admin.member.create') }}"><i class="fa-solid fa-plus"></i>{{ ui('Add Member') }}</a>
                @endcan
            </div>
            <div class="md-table-wrap">
                <table class="md-table">
                    <thead>
                        <tr>
                            <th>#</th><th>{{ ui('Name / designation') }}</th><th>{{ ui('Position') }}</th><th>{{ ui('Organization') }}</th>
                            <th>{{ ui('Birth date') }}</th><th>{{ ui('Phone') }}</th><th>{{ ui('Email') }}</th><th>{{ ui('Status') }}</th><th>{{ ui('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($members as $member)
                            <tr>
                                <td>{{ system_number($members->firstItem() + $loop->index) }}</td>
                                <td>
                                    <div class="md-name-cell">
                                        <span class="md-avatar md-avatar-{{ $member->id % 5 }}" aria-hidden="true">{{ mb_strtoupper(mb_substr((string) ($member->name_en ?: $member->name_bn), 0, 1)) }}</span>
                                        <div>
                                            <a href="{{ route('admin.member.show', $member->id) }}">{{ $member->name_bn }}</a>
                                            <small>{{ $member->name_en }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="md-type">{{ $member->designation?->displayName() ?? ui('Not provided') }}</span></td>
                                <td>{{ $member->organizationNames() ?: ui('Not provided') }}</td>
                                <td>{{ $member->birth_date ? system_date($member->birth_date) : ui('Not provided') }}</td>
                                <td>{{ $member->phone }}</td>
                                <td>{{ $member->email }}</td>
                                <td>@include('admin.membership-design.badge', ['state' => $member->status])</td>
                                <td>
                                    <div class="md-row-actions">
                                        <a class="md-icon-button" href="{{ route('admin.member.show', $member->id) }}" title="{{ ui('View') }}"><i class="fa-regular fa-eye"></i></a>
                                        @can('persons.edit')
                                            <a class="md-icon-button" href="{{ route('admin.members.edit', $member->id) }}" title="{{ ui('Edit') }}"><i class="fa-solid fa-pen-to-square"></i></a>
                                        @endcan
                                        @can('memberships.view')
                                            <a class="md-icon-button" href="{{ route('admin.memberships.show', $member->id) }}" title="{{ ui('Memberships') }}"><i class="fa-regular fa-id-card"></i></a>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="md-empty">{{ ui('No records found') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="md-pagination">{{ pagination_links($members) }}</div>
        </section>
    </div>
@endsection
@push('scripts')
    <script src="{{ asset('assets/admin/membership-design.js') }}"></script>
@endpush

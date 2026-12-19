@extends('layouts.admin')
@section('title', ui('Registered member list'))
@section('content')
    <div class="md-page member-list-page" data-no-translate>
        @include('admin.design.hero', [
            'title' => 'Registered member list',
            'section' => 'Members and personal information',
            'subtitle' => 'শিক্ষক-কর্মচারীর ঐক্য, অধিকার ও কল্যাণ',
            'icon' => 'fa-users',
        ])
        <section class="md-panel">
            <form method="GET" action="{{ route('admin.members.index') }}" class="md-person-form member-filter-form">
                <input type="hidden" name="per_page" value="{{ $members->perPage() }}">
                <div class="md-form-grid member-filter-grid">
                    <label class="md-field">{{ ui('Search') }}<input name="search" value="{{ request('search') }}"
                            maxlength="100" placeholder="{{ ui('Search name, member code, phone or NID') }}"></label>
                    @foreach (['profession_id' => ['Profession', $professions], 'designation_id' => ['Designation', $designations], 'organization_id' => ['Organization', $memberOrganizations]] as $field => [$label, $options])
                        <label class="md-field">{{ ui($label) }}<select name="{{ $field }}">
                                <option value="">{{ ui('All') }}</option>
                                @foreach ($options as $option)
                                    <option value="{{ $option->id }}" @selected((string) request($field) === (string) $option->id)>
                                        {{ $option->displayName() }}</option>
                                @endforeach
                            </select>
                        </label>
                    @endforeach
                    @foreach (['division' => 'Division', 'district' => 'District', 'upazila' => 'Upazila', 'metropolitan' => 'Metropolitan'] as $type => $label)
                        <label class="md-field">{{ ui($label) }}<select id="member-{{ $type }}"
                                name="{{ $type }}_id">
                                <option value="">{{ ui('All') }}</option>
                                @foreach ($geographicAreas->get($type, collect()) as $area)
                                    <option value="{{ $area->id }}" data-parent-id="{{ $area->parent_id }}"
                                        @selected((string) request($type . '_id') === (string) $area->id)>{{ $area->displayName() }}</option>
                                @endforeach
                            </select>
                        </label>
                    @endforeach
                    <label class="md-field">{{ ui('Gender') }}<select name="gender">
                            <option value="">{{ ui('All') }}</option>
                            @foreach (['male' => 'Male', 'female' => 'Female', 'other' => 'Other'] as $value => $label)
                                <option value="{{ $value }}" @selected(request('gender') === $value)>{{ ui($label) }}
                                </option>
                            @endforeach
                        </select>
                    </label>
                    <label class="md-field">{{ ui('Membership type') }}<select name="member_type">
                            <option value="">{{ ui('All') }}</option>
                            @foreach ($membershipTypes as $type)
                                <option value="{{ $type->code }}" @selected(request('member_type') === $type->code)>
                                    {{ $type->displayName() }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="md-field">{{ ui('Status') }}<select name="status">
                            <option value="">{{ ui('All') }}</option>
                            @foreach (\App\Models\Member::STATUSES as $status)
                                <option value="{{ $status }}" @selected(request('status') === $status)>
                                    {{ ui(ucfirst($status)) }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="md-field">{{ ui('Registration from') }}<input type="date" name="from_date"
                            value="{{ request('from_date') }}"></label>
                    <label class="md-field">{{ ui('Registration to') }}<input type="date" name="to_date"
                            value="{{ request('to_date') }}"></label>
                </div>
                <div class="md-toolbar"><button class="md-button md-primary">{{ ui('Search') }}</button><a
                        class="md-button" href="{{ route('admin.members.index') }}">{{ ui('Reset') }}</a></div>
            </form>
        </section>
        <section class="md-panel">
            <div class="md-panel-heading">
                <h2>{{ ui('Registered member list') }} ({{ system_number($members->total()) }})</h2>
                <div class="md-actions">
                    @can('persons.create')
                        <a class="md-button md-success" href="{{ route('admin.member.create') }}">+ {{ ui('Add Member') }}</a>
                    @endcan
                    @can('members.print')
                        <a class="md-button" target="_blank"
                            href="{{ route('admin.members.print', request()->except(['page', 'view_member'])) }}">{{ ui('Print') }}</a>
                    @endcan
                    @can('members.pdf')
                        <a class="md-button"
                            href="{{ route('admin.members.pdf', request()->except(['page', 'view_member'])) }}">{{ ui('Download PDF') }}</a>
                    @endcan
                </div>
            </div>
            <div class="md-table-wrap" id="member-results">
                <table class="md-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ ui('Member code') }}</th>
                            <th>{{ ui('Name') }}</th>
                            <th>{{ ui('Phone') }}</th>
                            <th>{{ ui('Profession') }}</th>
                            <th>{{ ui('Designation') }}</th>
                            <th>{{ ui('Organization') }}</th>
                            <th>{{ ui('District') }}</th>
                            <th>{{ ui('Status') }}</th>
                            <th>{{ ui('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($members as $member)
                            <tr>
                                <td>{{ system_number($members->firstItem() + $loop->index) }}</td>
                                <td>{{ $member->member_code }}</td>
                                <td><b>{{ $member->displayName() }}</b><small>{{ app()->getLocale() === 'bn' ? $member->name_en : $member->name_bn }}</small>
                                </td>
                                <td>{{ $member->phone }}</td>
                                <td>{{ $member->profession?->displayName() }}</td>
                                <td>{{ $member->designation?->displayName() }}</td>
                                <td>{{ $member->organizationNames() }}</td>
                                <td>{{ $member->district?->displayName() }}</td>
                                <td>@include('admin.membership-design.badge', ['state' => $member->status])</td>
                                <td>
                                    <div class="md-actions">
                                        @can('persons.edit')
                                            <a class="md-button" href="{{ route('admin.members.edit', $member) }}"
                                                title="{{ ui('Edit Member') }}"><i class="fa-regular fa-pen-to-square"
                                                    aria-hidden="true"></i>{{ ui('Edit') }}</a>
                                        @endcan
                                        {{-- <a class="md-button"
                                            href="{{ route('admin.members.index', [...request()->except('view_member'), 'view_member' => $member->id]) }}"
                                            aria-haspopup="dialog" aria-controls="memberViewModal">
                                            <i class="fa-regular fa-eye" aria-hidden="true"></i>{{ ui('View') }}</a> --}}
                                        @canany(['persons.view', 'members.view'])
                                            <a class="md-button" href="{{ route('admin.member.show', $member->id) }}"
                                                title="{{ ui('বিস্তারিত') }}"><i class="fa-regular fa-id-card"
                                                    aria-hidden="true"></i>{{ ui('বিস্তারিত') }}</a>
                                            @endcanany @can('members.print')
                                            <a class="md-button" target="_blank"
                                                href="{{ route('admin.members.show.print', $member) }}">{{ ui('Print') }}</a>
                                            @endcan @can('members.pdf')
                                            <a class="md-button" href="{{ route('admin.members.show.pdf', $member) }}">PDF</a>
                                        @endcan
                                    </div>
                                </td>
                        </tr>@empty<tr>
                                <td colspan="10" class="md-empty">{{ ui('No records found') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>{{ pagination_links($members, 'member-results') }}
        </section>
    </div>
    @if ($modalMember)
        @include('admin.members.modal', ['member' => $modalMember])
    @endif
    @include('admin.members.assets')
@endsection

{{-- Needs: $rows, $selected, $tab, $organizations, $membershipTypes, $statuses --}}
<form method="GET" class="md-filters">
    @if ($tab !== 'overview')
        <input type="hidden" name="tab" value="{{ $tab }}">
    @endif
    <label class="md-search"><i class="fa-solid fa-magnifying-glass"></i>
        <input name="search" value="{{ request('search') }}" placeholder="{{ ui('Search name, ID, phone or NID') }}" aria-label="{{ ui('Search') }}">
    </label>
    <label>{{ ui('Organization') }}
        <select name="organization_id">
            <option value="">{{ ui('All organizations') }}</option>
            @foreach ($organizations as $organization)
                <option value="{{ $organization->id }}" @selected((int) request('organization_id') === $organization->id)>{{ $organization->acronym ?: $organization->displayName() }}</option>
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
    @if ($tab === 'overview')
        <label>{{ ui('Status') }}
            <select name="status">
                <option value="">{{ ui('All statuses') }}</option>
                @foreach ($statuses as $state)
                    <option value="{{ $state }}" @selected(request('status') === $state)>{{ ui(ucfirst($state)) }}</option>
                @endforeach
            </select>
        </label>
    @endif
    <button class="md-button md-primary"><i class="fa-solid fa-magnifying-glass"></i>{{ ui('Search') }}</button>
    <a class="md-button" href="{{ route('admin.memberships.status', $tab === 'overview' ? [] : ['tab' => $tab]) }}">{{ ui('Reset') }}</a>
</form>

<div class="md-queue-layout">
    <section class="md-panel">
        <div class="md-panel-heading">
            <h2>{{ ui('Membership status list') }}</h2>
            @include('admin.membership-design.exports')
        </div>
        <div class="md-table-wrap">
            <table class="md-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ ui('Member') }}</th>
                        <th>{{ ui('Organization') }}</th>
                        <th>{{ ui('Type') }}</th>
                        <th>{{ ui('Member ID') }}</th>
                        <th>{{ ui('Validity period') }}</th>
                        <th>{{ ui('Status') }}</th>
                        <th>{{ ui('Time left') }}</th>
                        <th>{{ ui('View') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $membership)
                        @php($member = $membership->member)
                        @php($status = $membership->membershipStatus())
                        @php($days = $membership->daysLeft())
                        <tr class="{{ $selected && $selected->id === $membership->id ? 'md-selected' : '' }}">
                            <td>{{ system_number($rows->firstItem() + $loop->index) }}</td>
                            <td>
                                <div class="md-name-cell">
                                    <span class="md-avatar md-avatar-{{ $member->id % 5 }}" aria-hidden="true">{{ mb_strtoupper(mb_substr((string) ($member->name_en ?: $member->name_bn), 0, 1)) }}</span>
                                    <div>
                                        <a href="{{ route('admin.member.show', $member->id) }}">{{ $member->name_bn }}</a>
                                        <small>{{ $member->name_en }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $membership->organization?->acronym ?: $membership->organization?->displayName() }}</td>
                            <td>{{ $membership->member_type ? membership_type_name($membership->member_type) : ui('Not provided') }}</td>
                            <td><span class="md-code">{{ $member->member_code }}</span></td>
                            <td>
                                {{ $membership->starts_at ? system_date($membership->starts_at) : '—' }}
                                <small>{{ $membership->expires_at ? system_date($membership->expires_at) : '—' }}</small>
                            </td>
                            <td>@if ($status) @include('admin.membership-design.badge', ['state' => $status]) @else &mdash; @endif</td>
                            <td>
                                @if ($membership->member_type === 'life')
                                    <span class="md-badge md-state-active">{{ ui('Lifetime') }}</span>
                                @elseif ($days === null)
                                    <span class="md-muted">&mdash;</span>
                                @else
                                    <span class="md-badge {{ $days < 0 ? 'md-state-rejected' : 'md-state-active' }}">{{ system_number($days) }} {{ ui('Days') }}</span>
                                @endif
                            </td>
                            <td>
                                <a class="md-icon-button" href="{{ request()->fullUrlWithQuery(['selected' => $membership->id]) }}#membership-summary" title="{{ ui('View') }}"><i class="fa-regular fa-eye"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="md-empty">{{ ui('No records found') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="md-pagination">{{ pagination_links($rows) }}</div>
    </section>

    @include('admin.members.membership-status-panel')
</div>

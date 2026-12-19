{{-- List and Renewal tabs. Needs: $rows, $payments, $organizations, $membershipTypes, $statuses, $tab, $today --}}
<form method="GET" class="md-filters">
    @if ($tab !== 'list')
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
    <label>{{ ui('Status') }}
        <select name="status">
            <option value="">{{ ui('All statuses') }}</option>
            @foreach ($statuses as $state)
                <option value="{{ $state }}" @selected(request('status') === $state)>{{ ui(ucfirst(str_replace('-', ' ', $state))) }}</option>
            @endforeach
        </select>
    </label>
    <button class="md-button md-primary"><i class="fa-solid fa-magnifying-glass"></i>{{ ui('Search') }}</button>
    <a class="md-button" href="{{ $tab === 'list' ? route('admin.memberships.index') : route('admin.memberships.index', ['tab' => $tab]) }}">{{ ui('Reset') }}</a>
</form>

<section class="md-panel">
    <div class="md-panel-heading">
        <h2>{{ $tab === 'renewal' ? ui('Renewal') : ui('Organization Membership List') }}</h2>
        <div class="md-actions">
            <a class="md-button md-small md-green-text" href="{{ request()->fullUrlWithQuery(['format' => 'csv']) }}"><i class="fa-solid fa-file-excel"></i>{{ ui('Export CSV') }}</a>
            @can('members.print')
                <a class="md-button md-small" target="_blank" href="{{ route('admin.memberships.print', request()->except(['page', 'format'])) }}"><i class="fa-solid fa-print"></i>{{ ui('Print') }}</a>
            @endcan
            @can('members.pdf')
                <a class="md-button md-small" href="{{ route('admin.memberships.pdf', request()->except(['page', 'format'])) }}"><i class="fa-regular fa-file-pdf"></i>{{ ui('Download PDF') }}</a>
            @endcan
        </div>
        @can('persons.view')
            <a class="md-button md-success" href="{{ route('admin.member.index') }}">+ {{ ui('Add membership') }}</a>
        @endcan
    </div>
    <div class="md-table-wrap">
        <table class="md-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ ui('Member') }}</th>
                    <th>{{ ui('Member ID') }}</th>
                    <th>{{ ui('Organization') }}</th>
                    <th>{{ ui('Membership type') }}</th>
                    <th>{{ ui('Validity period') }}</th>
                    <th>{{ ui('Status') }}</th>
                    <th>{{ ui('Fee') }}</th>
                    <th>{{ ui('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $membership)
                    @php($member = $membership->member)
                    @php($payment = $payments->get($membership->member_id.'-'.$membership->organization_id))
                    <tr>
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
                        <td><span class="md-code">{{ $member->member_code }}</span></td>
                        <td><b>{{ $membership->organization?->acronym ?: $membership->organization?->displayName() }}</b></td>
                        <td>
                            <span class="md-type">{{ $membership->member_type ? membership_type_name($membership->member_type) : ui('Not provided') }}</span>
                        </td>
                        <td>
                            @if ($membership->starts_at || $membership->expires_at)
                                {{ $membership->starts_at ? system_date($membership->starts_at) : '—' }}
                                <small>{{ $membership->expires_at ? system_date($membership->expires_at) : '—' }}</small>
                            @else
                                {{ ui('Not provided') }}
                            @endif
                        </td>
                        <td>
                            @include('admin.membership-design.badge', ['state' => $membership->application_status])
                            @if ($membership->application_status === 'approved' && $membership->expires_at && $membership->expires_at->toDateString() < $today)
                                @include('admin.membership-design.badge', ['state' => 'expired'])
                            @endif
                        </td>
                        <td>
                            @if ($payment)
                                ৳ {{ system_number($payment->amount) }}
                                @include('admin.membership-design.badge', ['state' => $payment->payment_status, 'kind' => 'payment'])
                            @else
                                <span class="md-muted">&mdash;</span>
                            @endif
                        </td>
                        <td>
                            <div class="md-row-actions">
                                @can('membership-applications.review')
                                    <a class="md-icon-button" href="{{ route('admin.membership-applications.show', ['person' => $member->id, 'organization_id' => $membership->organization_id]) }}" title="{{ ui('View') }}"><i class="fa-regular fa-eye"></i></a>
                                @else
                                    <a class="md-icon-button" href="{{ route('admin.member.show', $member->id) }}" title="{{ ui('View') }}"><i class="fa-regular fa-eye"></i></a>
                                @endcan
                                <a class="md-icon-button" href="{{ route('admin.member.show', ['person' => $member->id, 'tab' => 'documents']) }}#profile-content" title="{{ ui('Documents') }}"><i class="fa-regular fa-folder"></i></a>
                            </div>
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

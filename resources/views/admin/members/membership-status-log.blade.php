{{-- Status change log tab. Needs: $log (paginator of events) --}}
<section class="md-panel">
    <div class="md-panel-heading"><h2>{{ ui('Status change log') }}</h2></div>
    <div class="md-table-wrap">
        <table class="md-table">
            <thead>
                <tr>
                    <th>{{ ui('Date') }}</th>
                    <th>{{ ui('Member') }}</th>
                    <th>{{ ui('Organization') }}</th>
                    <th>{{ ui('Event') }}</th>
                    <th>{{ ui('By') }}</th>
                    <th>{{ ui('Remarks') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($log as $event)
                    @php($membership = $event['membership'])
                    @php($state = ['renewed' => 'active', 'reactivated' => 'active'][$event['status'] ?? ''] ?? ($event['status'] ?? 'pending'))
                    <tr>
                        <td>{{ ! empty($event['at']) ? system_datetime($event['at']) : '—' }}</td>
                        <td>
                            <a href="{{ route('admin.memberships.status', ['selected' => $membership->id]) }}#membership-summary">{{ $membership->member?->name_bn }}</a>
                            <small>{{ $membership->member?->member_code }}</small>
                        </td>
                        <td>{{ $membership->organization?->acronym ?: $membership->organization?->displayName() }}</td>
                        <td><span class="md-badge md-state-{{ $state }}">{{ ui(ucfirst(str_replace('-', ' ', $event['status'] ?? ''))) }}</span></td>
                        <td>{{ $event['reviewer'] ?? ui('Central administration') }}</td>
                        <td>{{ $event['remarks'] ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="md-empty">{{ ui('No records found') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="md-pagination">{{ pagination_links($log) }}</div>
</section>

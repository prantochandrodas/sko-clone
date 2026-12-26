<section class="md-panel">
    <h2><i class="fa-solid fa-sitemap" aria-hidden="true"></i>{{ ui('Committee & responsibilities') }}
    </h2>
    <div class="md-table-wrap">
        <table class="md-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ ui('Committee') }}</th>
                    <th>{{ ui('Organization') }}</th>
                    <th>{{ ui('Designation') }}</th>
                    <th>{{ ui('Status') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($committeeMemberships as $membership)
                    <tr>
                        <td>{{ system_number($loop->iteration) }}</td>
                        <td>
                            @if ($membership->committee)
                                <b><a @can('committees.view') href="{{ route('admin.committees.show', $membership->committee) }}" @endcan>{{ $membership->committee->name_bn }}</a></b>
                            @else
                                —
                            @endif
                        </td>
                        <td>{{ $membership->committee?->organization?->displayName() ?? '—' }}</td>
                        <td>{{ $membership->displayDesignation() }}</td>
                        <td>{{ $membership->statusLabel() }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">{{ ui('This member is not in any committee') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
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

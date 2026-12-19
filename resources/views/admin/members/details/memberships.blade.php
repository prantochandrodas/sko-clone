<section class="md-panel" id="details-memberships">
    <div class="md-panel-heading">
        <h2><i class="fa-solid fa-users" aria-hidden="true"></i>{{ ui('Organization memberships') }}</h2>
        @can('persons.edit')
            @if ($availableOrganizations->isNotEmpty())
                <button type="button" class="md-button md-primary md-small" data-payment-open="organization-dialog">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i>{{ ui('Add organization membership') }}
                </button>
            @endif
        @endcan
    </div>
    <div class="md-table-wrap">
        <table class="md-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ ui('Organization') }}</th>
                    <th>{{ ui('Membership no') }}</th>
                    <th>{{ ui('Membership type') }}</th>
                    <th>{{ ui('Validity period') }}</th>
                    <th>{{ ui('Status') }}</th>
                    <th>{{ ui('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($applications as $application)
                    <tr>
                        <td>{{ system_number($loop->iteration) }}</td>
                        <td>
                            <b>{{ $application->organization?->displayName() ?? ui('Not provided') }}</b>
                            @if ($application->organization?->acronym)
                                <small>{{ $application->organization->acronym }}</small>
                            @endif
                        </td>
                        <td><span class="md-code">{{ $application->code() }}</span></td>
                        <td>
                            <span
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
                        <td>
                            <div class="md-row-actions">
                                @can('membership-applications.review')
                                    <a class="md-icon-button"
                                        href="{{ route('admin.membership-applications.show', ['person' => $member->id, 'organization_id' => $application->organization_id]) }}"
                                        title="{{ ui('Review') }}"><i class="fa-regular fa-eye"
                                            aria-hidden="true"></i></a>
                                @endcan
                                {{-- @can('persons.edit')
                                    <a class="md-icon-button" href="{{ route('admin.members.edit', $member) }}"
                                        title="{{ ui('Edit profile') }}"><i class="fa-solid fa-pen" aria-hidden="true"></i></a>
                                @endcan --}}
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="md-empty">{{ ui('No records found') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($errors->any())
        <small class="md-error">{{ $errors->first() }}</small>
    @endif
</section>

@can('persons.edit')
    @if ($availableOrganizations->isNotEmpty())
        @include('admin.members.profile.organization-dialog')
    @endif
@endcan

{{-- Opens / closes the "Add organization membership" popup. Runs once, at the bottom of the page. --}}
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

<section class="md-panel">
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
                    <th>{{ ui('Membership type') }}</th>
                    <th>{{ ui('Validity period') }}</th>
                    <th>{{ ui('Status') }}</th>
                    <th>{{ ui('Payment status') }}</th>
                    <th>{{ ui('Payment') }}</th>
                    <th>{{ ui('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($applications as $application)
                    {{-- Payment of this member for this organization (null if there is none yet) --}}
                    @php($payment = $payments->get($application->organization_id))
                    <tr>
                        <td><span class="md-code">#{{ system_number($application->id) }}</span></td>
                        <td>
                            <b>{{ $application->organization?->displayName() ?? ui('Not provided') }}</b>
                            <small>{{ $application->code() }}@if ($application->organization?->acronym)
                                    &middot; {{ $application->organization->acronym }}
                                @endif
                            </small>
                        </td>
                        <td>
                            <span class="md-type">{{ $application->member_type ? membership_type_name($application->member_type) : ui('Not provided') }}</span>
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
                        <td>@include('admin.membership-design.badge', ['state' => $application->application_status])</td>
                        <td>
                            @if ($payment)
                                @include('admin.membership-design.badge', ['state' => $payment->payment_status, 'kind' => 'payment'])
                            @else
                                <span class="md-muted">&mdash;</span>
                            @endif
                        </td>
                        <td>@include('admin.members.profile.payment-cell')</td>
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
</section>

@can('persons.edit')
    @if ($availableOrganizations->isNotEmpty())
        @include('admin.members.profile.organization-dialog')
    @endif
@endcan

{{-- Opens / closes the "Pay" popup. Runs once, at the bottom of the page. --}}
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

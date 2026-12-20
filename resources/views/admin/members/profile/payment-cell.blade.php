{{-- Needs: $member, $application, $payment (can be null) --}}
{{-- The payment is approved at once, so the person needs the same permissions as the verification queue --}}
@can('membership-payments.view')
    @can('membership-applications.decide')
        @if (! $payment || $payment->needsPayment())
            <button type="button" class="md-button md-small md-success"
                data-payment-open="payment-dialog-{{ $application->id }}">
                <i class="fa-solid fa-bangladeshi-taka-sign" aria-hidden="true"></i>{{ ui('Pay') }}
            </button>
            @include('admin.members.profile.payment-dialog')
        @else
            <span class="md-muted">&mdash;</span>
        @endif
    @else
        <span class="md-muted">&mdash;</span>
    @endcan
@else
    <span class="md-muted">&mdash;</span>
@endcan

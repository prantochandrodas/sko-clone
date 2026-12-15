{{-- The popup that opens when "Pay" is clicked. Needs: $member, $application --}}
<dialog class="md-payment-dialog" id="payment-dialog-{{ $application->id }}">
    <form method="POST" action="{{ route('admin.member.payments.store', $member->id) }}">
        @csrf
        <input type="hidden" name="organization_id" value="{{ $application->organization_id }}">
        <h3>{{ ui('Payment') }} &middot; {{ $application->organization?->displayName() }}</h3>

        <label class="md-field">{{ ui('Payment method') }}
            <select name="payment_method" required>
                @foreach (\App\Models\MembershipPayment::METHODS as $method)
                    <option value="{{ $method }}">{{ $method }}</option>
                @endforeach
            </select>
        </label>

        <label class="md-field">{{ ui('Transaction ID') }}
            <input name="transaction_id" maxlength="100" required>
        </label>

        <label class="md-field">{{ ui('Date') }}
            <input type="date" name="date" max="{{ now()->toDateString() }}" value="{{ now()->toDateString() }}">
        </label>

        <div class="md-actions">
            <button type="button" class="md-button" data-payment-close>{{ ui('Cancel') }}</button>
            <button class="md-button md-primary">{{ ui('Submit payment') }}</button>
        </div>
    </form>
</dialog>

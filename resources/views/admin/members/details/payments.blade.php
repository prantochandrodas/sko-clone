<section class="md-panel" id="details-payments">
    <h2><i class="fa-solid fa-wallet" aria-hidden="true"></i>{{ ui('Payment summary') }}</h2>
    <div class="md-details-payment">
        <dl class="md-facts">
            <div>
                <dt>{{ ui('Total payable') }}</dt>
                <dd>{{ system_money($totalFee, 0) }}</dd>
            </div>
            <div>
                <dt>{{ ui('Total paid') }}</dt>
                <dd>{{ system_money($totalPaid, 0) }}</dd>
            </div>
            <div>
                <dt>{{ ui('Outstanding') }}</dt>
                <dd class="{{ $totalDue > 0 ? 'md-due' : '' }}">{{ system_money($totalDue, 0) }}</dd>
            </div>
        </dl>
        @if ($payments->isEmpty())
            <div class="md-table-note">{{ ui('No records found') }}</div>
        @elseif ($totalDue > 0)
            <div class="md-warning-box"><i class="fa-solid fa-clock" aria-hidden="true"></i>{{ ui('Payment pending') }}</div>
        @else
            <div class="md-success-box"><i class="fa-solid fa-circle-check" aria-hidden="true"></i>{{ ui('All payments up to date') }}</div>
        @endif
    </div>

    @if ($payments->isNotEmpty())
        <div class="md-table-wrap md-payment-rows">
            <table class="md-table">
                <thead>
                    <tr>
                        <th>{{ ui('Organization') }}</th>
                        <th>{{ ui('Amount') }}</th>
                        <th>{{ ui('Date') }}</th>
                        <th>{{ ui('Status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($payments as $payment)
                        <tr>
                            <td>{{ $payment->organization?->displayName() ?? ui('Not provided') }}</td>
                            <td>{{ system_money($payment->payableAmount(), 0) }}</td>
                            <td>{{ $payment->date ? system_date($payment->date) : '—' }}</td>
                            <td>@include('admin.membership-design.badge', ['state' => $payment->payment_status, 'kind' => 'payment'])</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>

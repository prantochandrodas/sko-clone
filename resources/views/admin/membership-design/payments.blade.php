@include('admin.membership-design.stats', [
    'cards' => [
        ['Total payments', 12, 'fa-coins', 'blue'],
        ['Pending verification', 4, 'fa-hourglass-half', 'orange'],
        ['Verified', 6, 'fa-circle-check', 'green'],
        ['Rejected', 1, 'fa-circle-xmark', 'red'],
        ['Correction required', 1, 'fa-arrows-rotate', 'purple'],
        ['Total paid', 10500, 'fa-bangladeshi-taka-sign', 'blue'],
    ],
])
<div class="md-toolbar">
    <div class="md-tabs"><a class="{{ request('status') !== 'verified' ? 'active' : '' }}"
            href="{{ route('admin.membership-payments.index') }}">{{ ui('Pending queue') }}</a><a
            class="{{ request('status') === 'verified' ? 'active' : '' }}"
            href="{{ route('admin.membership-payments.index', ['status' => 'verified']) }}">{{ ui('Verified payments') }}</a>
    </div>@include('admin.membership-design.exports')
</div>
@include('admin.membership-design.filters')
<div class="md-queue-layout">
    <section class="md-panel">
        <h2><i class="fa-solid fa-money-check"></i>{{ ui('Payment Verification Queue') }}</h2>
        <div class="md-table-wrap">
            <table class="md-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ ui('Application ID') }}</th>
                        <th>{{ ui('Applicant') }}</th>
                        <th>{{ ui('Organization') }}</th>
                        <th>{{ ui('Amount') }}</th>
                        <th>{{ ui('Method') }}</th>
                        <th>{{ ui('Transaction ID') }}</th>
                        <th>{{ ui('Status') }}</th>
                        <th>{{ ui('Review') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $person)
                        <tr class="{{ $selected['id'] === $person['id'] ? 'md-selected' : '' }}">
                            <td>{{ system_number($rows->firstItem() + $loop->index) }}</td>
                            <td><span class="md-code">{{ $person['application_id'] }}</span></td>
                            <td>
                                <div class="md-name-cell">@include('admin.membership-design.avatar')<div>
                                        <b>{{ $person['name_bn'] }}</b><small>{{ $person['person_id'] }}</small></div>
                                </div>
                            </td>
                            <td>{{ $person['organization'] }}</td>
                            <td>৳ {{ system_number($person['amount']) }}</td>
                            <td><span class="md-type">{{ $person['payment_method'] }}</span></td>
                            <td>{{ $person['transaction'] }}</td>
                            <td>@include('admin.membership-design.badge', [
                                'state' => $person['payment_status'],
                            ])</td>
                            <td><a class="md-icon-button"
                                    href="{{ request()->fullUrlWithQuery(['selected' => $person['id']]) }}#payment-review"
                                    title="{{ ui('Review') }}"><i class="fa-regular fa-eye"></i></a></td>
                    </tr>@empty<tr>
                            <td colspan="9" class="md-empty">{{ ui('No records found') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="md-pagination">{{ pagination_links($rows) }}</div>
    </section>
    <aside class="md-stack" id="payment-review">
        <section class="md-panel">
            <h2>{{ ui('Applicant details') }}</h2>
            <div class="md-name-cell">@include('admin.membership-design.avatar', ['person' => $selected, 'large' => true])<div>
                    <b>{{ $selected['name_bn'] }}</b><small>{{ $selected['application_id'] }}</small><small>{{ $selected['member_id'] }}</small>
                </div>
            </div>
        </section>
        <section class="md-panel">
            <h2>{{ ui('Payment details') }}</h2>@include('admin.membership-design.payment-facts')
        </section>
        <section class="md-panel">
            <h2>{{ ui('Verification remarks') }}</h2>
            <form method="POST" action="{{ route('admin.member-design.payments.preview') }}">@csrf<input
                    type="hidden" name="operation" value="payment"><label class="md-field">{{ ui('Remarks') }}
                    <textarea name="remarks" rows="3" maxlength="1000">{{ old('remarks') }}</textarea>
                </label>
                <div class="md-button-stack"><button class="md-button md-success" name="decision"
                        value="verify">{{ ui('Check payment verification') }}</button><button
                        class="md-button md-danger-outline" name="decision"
                        value="reject">{{ ui('Request rejection preview') }}</button><button class="md-button"
                        name="decision" value="correction">{{ ui('Request correction') }}</button></div>
            </form>
        </section>
    </aside>
</div>

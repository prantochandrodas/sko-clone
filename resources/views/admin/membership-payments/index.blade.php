@extends('layouts.admin')
@section('title', ui('Payment Verification Queue'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/organization.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/membership-design.css') }}">
@endpush
@section('content')
    <div class="md-page" data-no-translate data-design-reference="30">
        @include('admin.design.hero', [
            'title' => 'Payment Verification Queue',
            'section' => 'Central person and member management',
            'subtitle' => 'People, memberships, documents and approval workflows',
            'icon' => 'fa-wallet',
        ])
        @include('admin.membership-design.navigation', [
            'screen' => 'payments',
            'screens' => $screens,
            'selected' => ['id' => $selected?->member_id ?? 0],
        ])
        @include('admin.membership-design.stats', ['cards' => $statsCards])

        <div class="md-toolbar">
            <div class="md-tabs">
                <a class="{{ !request('status') ? 'active' : '' }}"
                    href="{{ route('admin.membership-payments.index') }}">{{ ui('All payments') }}</a>
                <a class="{{ request('status') === 'pending' ? 'active' : '' }}"
                    href="{{ route('admin.membership-payments.index', ['status' => 'pending']) }}">{{ ui('Pending queue') }}</a>
                <a class="{{ request('status') === 'verified' ? 'active' : '' }}"
                    href="{{ route('admin.membership-payments.index', ['status' => 'verified']) }}">{{ ui('Paid payments') }}</a>
            </div>
            @include('admin.membership-design.exports')
        </div>

        <form method="GET" class="md-filters">
            <input type="hidden" name="per_page" value="{{ pagination_per_page() }}">
            <label class="md-search"><i class="fa-solid fa-magnifying-glass"></i><input name="search"
                    value="{{ request('search') }}" placeholder="{{ ui('Search name, ID, phone or NID') }}"
                    aria-label="{{ ui('Search') }}"></label>
            <label>{{ ui('Organization') }}<select name="organization">
                    <option value="">{{ ui('All organizations') }}</option>
                    @foreach ($organizations as $organization)
                        <option value="{{ $organization->id }}" @selected((string) request('organization') === (string) $organization->id)>
                            {{ $organization->displayName() }}</option>
                    @endforeach
                </select>
            </label>
            <label>{{ ui('Membership type') }}<select name="member_type">
                    <option value="">{{ ui('All types') }}</option>
                    @foreach ($membershipTypes as $type)
                        <option value="{{ $type->code }}" @selected(request('member_type') === $type->code)>{{ $type->displayName() }}
                        </option>
                    @endforeach
                </select>
            </label>
            <label>{{ ui('Status') }}<select name="status">
                    <option value="">{{ ui('All statuses') }}</option>
                    @foreach ($statuses as $state)
                        <option value="{{ $state }}" @selected(request('status') === $state)>{{ ui($state === 'verified' ? 'Paid' : ucfirst($state)) }}
                        </option>
                    @endforeach
                </select></label>
            <button class="md-button md-primary"><i class="fa-solid fa-magnifying-glass"></i>{{ ui('Search') }}</button>
            <a class="md-button" href="{{ route('admin.membership-payments.index') }}">{{ ui('Reset') }}</a>
        </form>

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
                            @forelse($rows as $payment)
                                <tr class="{{ $selected?->id === $payment->id ? 'md-selected' : '' }}">
                                    <td>{{ system_number($rows->firstItem() + $loop->index) }}</td>
                                    <td><span class="md-code">{{ $payment->applicationCode() }}</span></td>
                                    <td>
                                        <div class="md-name-cell">
                                            @include('admin.membership-design.avatar', [
                                                'person' => [
                                                    'id' => $payment->member_id,
                                                    'name_en' => $payment->member->name_en,
                                                ],
                                            ])
                                            <div>
                                                <b>{{ $payment->member->displayName() }}</b>
                                                <small>{{ $payment->member->member_code }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $payment->organization?->displayName() ?? '—' }}</td>
                                    <td>৳ {{ system_number((float) $payment->amount, 2) }}</td>
                                    <td><span
                                            class="md-type">{{ $payment->payment_method ? ui($payment->payment_method) : '—' }}</span>
                                    </td>
                                    <td>{{ $payment->transaction_id ?? '—' }}</td>
                                    <td>@include('admin.membership-design.badge', [
                                        'state' => $payment->payment_status,
                                        'kind' => 'payment',
                                    ])</td>
                                    <td>
                                        <a class="md-icon-button"
                                            href="{{ request()->fullUrlWithQuery(['selected' => $payment->id]) }}#payment-review"
                                            title="{{ ui('Review') }}">
                                            <i class="fa-regular fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="md-empty">{{ ui('No records found') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="md-pagination">{{ pagination_links($rows) }}</div>
            </section>

            <aside class="md-stack" id="payment-review">
                @if ($selected)
                    <section class="md-panel">
                        <h2>{{ ui('Applicant details') }}</h2>
                        <div class="md-name-cell">
                            @include('admin.membership-design.avatar', [
                                'person' => [
                                    'id' => $selected->member_id,
                                    'name_en' => $selected->member->name_en,
                                ],
                                'large' => true,
                            ])
                            <div>
                                <b>{{ $selected->member->displayName() }}</b>
                                <small>{{ $selected->applicationCode() }}</small>
                                <small>{{ $selected->member->member_code }}</small>
                                <small>{{ $selected->member->phone }}</small>
                            </div>
                        </div>
                    </section>
                    <section class="md-panel">
                        <h2>{{ ui('Payment details') }}</h2>
                        <dl class="md-facts">
                            <div>
                                <dt>{{ ui('Amount') }}</dt>
                                <dd>৳ {{ system_number((float) $selected->amount, 2) }}</dd>
                            </div>
                            <div>
                                <dt>{{ ui('Payment method') }}</dt>
                                <dd>{{ $selected->payment_method ? ui($selected->payment_method) : '—' }}</dd>
                            </div>
                            <div>
                                <dt>{{ ui('Transaction ID') }}</dt>
                                <dd>{{ $selected->transaction_id ?? '—' }}</dd>
                            </div>
                            <div>
                                <dt>{{ ui('Payment date') }}</dt>
                                <dd>{{ $selected->paid_at ? system_date($selected->paid_at) : '—' }}</dd>
                            </div>
                            <div>
                                <dt>{{ ui('Payment status') }}</dt>
                                <dd>@include('admin.membership-design.badge', [
                                    'state' => $selected->payment_status,
                                    'kind' => 'payment',
                                ])</dd>
                            </div>
                            @if ($selected->reviewed_at)
                                <div>
                                    <dt>{{ ui('Reviewed at') }}</dt>
                                    <dd>{{ system_datetime($selected->reviewed_at) }}</dd>
                                </div>
                            @endif
                        </dl>
                    </section>
                    @can('membership-applications.decide')
                        <section class="md-panel">
                            <h2>{{ ui('Verification remarks') }}</h2>
                            <form method="POST" action="{{ route('admin.membership-payments.decide', $selected->id) }}">
                                @csrf
                                <label class="md-field">{{ ui('Remarks') }}
                                    <textarea name="remarks" rows="3" maxlength="1000">{{ old('remarks', $selected->remarks) }}</textarea>
                                </label>
                                @error('remarks')
                                    <small class="md-error">{{ $message }}</small>
                                @enderror
                                @error('decision')
                                    <small class="md-error">{{ $message }}</small>
                                @enderror
                                <div class="md-button-stack">
                                    <button class="md-button md-success" name="decision"
                                        value="verified">{{ ui('Verify payment') }}</button>
                                    <button class="md-button md-danger-outline" name="decision"
                                        value="rejected">{{ ui('Reject') }}</button>
                                    <button class="md-button" name="decision"
                                        value="correction">{{ ui('Request correction') }}</button>
                                </div>
                            </form>
                        </section>
                    @endcan
                @endif
            </aside>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="{{ asset('assets/admin/membership-design.js') }}"></script>
@endpush

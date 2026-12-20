<?php

namespace App\Http\Controllers\Member;

use App\Helpers\MembershipTypes;
use App\Http\Controllers\Controller;
use App\Http\Requests\Member\StoreMemberPaymentRequest;
use App\Models\MembershipApplication;
use App\Models\MembershipFee;
use App\Models\MembershipPayment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MemberPaymentController extends Controller
{
    public function create(Request $request): View
    {
        $member = $request->user('member')->member()->with([
            'user',
            'organizations' => fn (Relation $query) => $query->getQuery()->withoutGlobalScope('user-access'),
        ])->firstOrFail();

        $applications = MembershipApplication::where('member_id', $member->id)
            ->with(['organization' => fn (Relation $query) => $query->getQuery()->withoutGlobalScope('user-access')])
            ->get();

        $fees = MembershipFee::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
        $defaultFee = (float) system_setting('membership_fee', 500);
        $methods = MembershipPayment::METHODS;
        $memberTypes = app(MembershipTypes::class)->all();

        return view('member.payment', compact('member', 'applications', 'fees', 'defaultFee', 'methods', 'memberTypes'));
    }

    public function store(StoreMemberPaymentRequest $request): RedirectResponse
    {
        $member = $request->user('member')->member()->firstOrFail();
        $validated = $request->validated();

        MembershipPayment::create([
            'member_id' => $member->id,
            'organization_id' => $validated['organization_id'] ?? $member->organization_id,
            'member_type' => $validated['member_type'] ?? $member->member_type,
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'transaction_id' => $validated['transaction_id'],
            'payment_status' => 'pending',
            'date' => $validated['date'] ?? today()->toDateString(),
            'created_by' => $request->user('member')->id,
        ]);

        return to_route('member.payment-history')->with('success', ui('Payment submitted for verification'));
    }

    public function history(Request $request): View
    {
        $member = $request->user('member')->member()->with([
            'user',
            'organizations' => fn (Relation $query) => $query->getQuery()->withoutGlobalScope('user-access'),
        ])->firstOrFail();

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'organization' => ['nullable', 'integer'],
            'method' => ['nullable', Rule::in(MembershipPayment::METHODS)],
            'status' => ['nullable', Rule::in(MembershipPayment::STATUSES)],
        ]);

        $search = trim((string) ($validated['search'] ?? ''));
        $organizationId = isset($validated['organization']) ? (int) $validated['organization'] : null;
        $method = (string) ($validated['method'] ?? '');
        $status = (string) ($validated['status'] ?? '');

        $allMemberPayments = MembershipPayment::where('member_id', $member->id)->get(['amount', 'payment_status', 'date', 'created_at']);

        $summary = [
            'total_verified_amount' => (float) $allMemberPayments->where('payment_status', 'verified')->sum('amount'),
            'verified_count' => $allMemberPayments->where('payment_status', 'verified')->count(),
            'pending_count' => $allMemberPayments->where('payment_status', 'pending')->count(),
            'rejected_count' => $allMemberPayments->where('payment_status', 'rejected')->count(),
            'year_amount' => (float) $allMemberPayments
                ->where('payment_status', 'verified')
                ->filter(fn (MembershipPayment $payment): bool => ($payment->date ?? $payment->created_at)?->year === now()->year)
                ->sum('amount'),
        ];

        $payments = MembershipPayment::where('member_id', $member->id)
            ->with(['organization', 'reviewer'])
            ->when($search !== '', fn (Builder $q) => $q->where('transaction_id', 'like', '%'.$search.'%'))
            ->when($organizationId !== null, fn (Builder $q) => $q->where('organization_id', $organizationId))
            ->when($method !== '', fn (Builder $q) => $q->where('payment_method', $method))
            ->when($status !== '', fn (Builder $q) => $q->where('payment_status', $status))
            ->latest('id')
            ->paginate(pagination_per_page())
            ->withQueryString();

        $methods = MembershipPayment::METHODS;
        $statuses = MembershipPayment::STATUSES;

        return view('member.history', compact(
            'member',
            'payments',
            'summary',
            'methods',
            'statuses',
            'search',
            'organizationId',
            'method',
            'status',
        ));
    }
}

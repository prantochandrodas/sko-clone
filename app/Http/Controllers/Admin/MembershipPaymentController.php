<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\MembershipTypes;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PreviewMembershipDesignRequest;
use App\Models\Member;
use App\Models\MembershipPayment;
use App\Models\Organization;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MembershipPaymentController extends Controller
{
    public function index(Request $request): View|StreamedResponse
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'organization' => ['nullable', 'integer'],
            'status' => ['nullable', Rule::in(MembershipPayment::STATUSES)],
            'member_type' => ['nullable', 'string', 'max:50'],
            'selected' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'in:10,25,50,100'],
            'format' => ['nullable', Rule::in(['csv'])],
        ]);

        $query = $this->payments();
        if (filled($filters['search'] ?? null)) {
            $like = '%' . $filters['search'] . '%';
            $query->where(function (Builder $search) use ($like): void {
                $search->where('transaction_id', 'like', $like)
                    ->orWhereHas('member', function (Builder $member) use ($like): void {
                        $member->where(function (Builder $fields) use ($like): void {
                            foreach (['member_code', 'name_bn', 'name_en', 'phone', 'email', 'nid'] as $field) {
                                $fields->orWhere($field, 'like', $like);
                            }
                        });
                    });
            });
        }
        foreach (['organization' => 'organization_id', 'status' => 'payment_status', 'member_type' => 'member_type'] as $filter => $column) {
            if (filled($filters[$filter] ?? null)) {
                $query->where($column, $filters[$filter]);
            }
        }

        $query->with(['member', 'organization'])->latest('id');

        if (($filters['format'] ?? null) === 'csv') {
            return $this->exportCsv($query);
        }

        $rows = (clone $query)->paginate(pagination_per_page())->withQueryString();
        $selected = isset($filters['selected'])
            ? $this->payments()->with(['member', 'organization', 'reviewer'])->findOrFail($filters['selected'])
            : $rows->first();

        $counts = $this->payments()->selectRaw('payment_status, count(*) as total')->groupBy('payment_status')->pluck('total', 'payment_status');
        $statsCards = [
            ['Total payments', (int) $counts->sum(), 'fa-coins', 'blue'],
            ['Pending verification', (int) $counts->get('pending', 0), 'fa-hourglass-half', 'orange'],
            ['Verified', (int) $counts->get('verified', 0), 'fa-circle-check', 'green'],
            ['Rejected', (int) $counts->get('rejected', 0), 'fa-circle-xmark', 'red'],
            ['Correction required', (int) $counts->get('correction', 0), 'fa-arrows-rotate', 'purple'],
            ['Total paid', (float) $this->payments()->where('payment_status', 'verified')->sum('amount'), 'fa-bangladeshi-taka-sign', 'blue'],
        ];

        return view('admin.membership-payments.index', [
            'rows' => $rows,
            'selected' => $selected,
            'statsCards' => $statsCards,
            'organizations' => Organization::query()->orderBy('name_en')->get(),
            'membershipTypes' => app(MembershipTypes::class)->all(),
            'statuses' => MembershipPayment::STATUSES,
            'screens' => MemberController::SCREENS,
        ]);
    }

    public function store(Request $request, int $person): RedirectResponse
    {
        $member = Member::query()->findOrFail($person);
        $data = $request->validate([
            'organization_id' => ['required', 'integer'],
            'payment_method' => ['required', Rule::in(MembershipPayment::METHODS)],
            'transaction_id' => ['required', 'string', 'max:100'],
            'date' => ['nullable', 'date', 'before_or_equal:today'],
        ]);

        $isMemberOfOrganization = $member->organizations()->where('organizations.id', $data['organization_id'])->exists()
            || (int) $member->organization_id === (int) $data['organization_id'];
        abort_unless($isMemberOfOrganization, 404);

        $payment = MembershipPayment::query()->firstOrNew([
            'member_id' => $member->id,
            'organization_id' => $data['organization_id'],
        ]);

        if ($payment->payment_status === 'verified') {
            return back()->withErrors(['transaction_id' => ui('This payment is already verified')]);
        }
        if ($payment->exists && filled($payment->transaction_id) && $payment->payment_status === 'pending') {
            return back()->withErrors(['transaction_id' => ui('This payment is already waiting for verification')]);
        }
        if (MembershipPayment::query()->where('transaction_id', $data['transaction_id'])->where('id', '!=', $payment->id ?? 0)->exists()) {
            return back()->withErrors(['transaction_id' => ui('This transaction ID has already been used')])->withInput();
        }

        if (! $payment->exists) {
            $payment->member_type = $member->organizations()->where('organizations.id', $data['organization_id'])->first()?->pivot?->member_type ?? $member->member_type;
            $payment->created_by = $request->user()->id;
        }
        $payment->forceFill([
            'payment_method' => $data['payment_method'],
            'transaction_id' => $data['transaction_id'],
            'date' => $data['date'] ?? now()->toDateString(),
            'payment_status' => 'pending',
            'remarks' => null,
            'reviewed_by' => null,
            'reviewed_at' => null,
        ])->save();

        return back()->with('success', ui('Payment submitted for verification'));
    }

    public function decide(Request $request, int $payment): RedirectResponse
    {
        $data = $request->validate([
            'decision' => ['required', Rule::in(['verified', 'rejected', 'correction'])],
            'remarks' => ['nullable', 'required_unless:decision,verified', 'string', 'max:1000'],
        ]);
        $record = $this->payments()->findOrFail($payment);

        if ($data['decision'] === 'verified' && $record->amount <= 0) {
            return back()->withErrors(['decision' => ui('A payment without an amount cannot be verified')]);
        }

        $record->forceFill([
            'payment_status' => $data['decision'],
            'remarks' => $data['remarks'] ?? null,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ])->save();

        return back()->with('success', ui('Changes saved successfully'));
    }

    public function preview(PreviewMembershipDesignRequest $request): RedirectResponse
    {
        return back()
            ->withInput($request->safe()->except(['nid_softcopy', 'photo', 'document_file', 'import_file']))
            ->with('info', ui('Form checked successfully. This design preview does not save records.'));
    }

    /** শুধু যেসব member এই user দেখতে পারে তাদের payment */
    private function payments(): Builder
    {
        return MembershipPayment::query()->whereIn('member_id', Member::query()->select('id'));
    }

    private function exportCsv(Builder $query): StreamedResponse
    {
        $payments = $query->get();

        return response()->streamDownload(function () use ($payments): void {
            $stream = fopen('php://output', 'w');
            fwrite($stream, "\xEF\xBB\xBF");
            fputcsv($stream, ['application_id', 'member_code', 'name_bn', 'name_en', 'organization', 'amount', 'payment_method', 'transaction', 'payment_status'], escape: '');
            foreach ($payments as $payment) {
                $row = [
                    $payment->applicationCode(),
                    $payment->member->member_code,
                    $payment->member->name_bn,
                    $payment->member->name_en,
                    $payment->organization?->displayName(),
                    $payment->amount,
                    $payment->payment_method,
                    $payment->transaction_id,
                    $payment->payment_status,
                ];
                // spreadsheet formula injection ঠেকানো
                fputcsv($stream, array_map(fn($value) => preg_match('/^[=+\-@]/', (string) $value) ? "'" . $value : $value, $row), escape: '');
            }
            fclose($stream);
        }, 'membership-payments.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}

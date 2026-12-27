<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\MembershipTypes;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DecideMembershipApplicationRequest;
use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\MembershipPayment;
use App\Models\Organization;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MembershipApplicationController extends Controller
{
    private function applications(): Builder
    {
        return MembershipApplication::query()->whereIn('member_id', Member::query()->select('id'))
            ->whereIn('organization_id', Organization::query()->select('id'));
    }

    /** Every application that matches the filters, not only the current page. */
    public function printList(Request $request): View
    {
        [$filters, $query] = $this->filteredApplications($request);
        $rows = $query->with(['member', 'organization'])->orderByDesc('created_at')->orderByDesc('member_id')->orderBy('organization_id')->get();

        $summary = [];
        if (! empty($filters['search'])) {
            $summary['Search'] = $filters['search'];
        }
        if (! empty($filters['organization_id'])) {
            $summary['Organization'] = Organization::query()->find($filters['organization_id'])?->displayName();
        }
        if (! empty($filters['status'])) {
            $summary['Status'] = ui(ucfirst(str_replace('-', ' ', $filters['status'])));
        }
        if (! empty($filters['member_type'])) {
            $summary['Membership type'] = membership_type_name($filters['member_type']);
        }
        foreach (['from_date' => 'Registration from', 'to_date' => 'Registration to'] as $field => $label) {
            if (! empty($filters[$field])) {
                $summary[$label] = system_date($filters[$field]);
            }
        }

        return view('admin.membership-applications.print', [
            'rows' => $rows,
            'payments' => MembershipPayment::query()->whereIn('member_id', $rows->pluck('member_id')->unique())->get()
                ->keyBy(fn (MembershipPayment $payment): string => $payment->member_id.'-'.$payment->organization_id),
            'filterSummary' => $summary,
        ]);
    }

    /**
     * The list filters, shared by the list page and its print page.
     *
     * @return array{0: array<string, mixed>, 1: Builder}
     */
    private function filteredApplications(Request $request): array
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'organization_id' => ['nullable', 'integer'],
            'status' => ['nullable', Rule::in(MembershipApplication::STATUSES)],
            'member_type' => ['nullable', 'string', 'max:20'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', Rule::when($request->filled('from_date'), ['after_or_equal:from_date'])],
        ]);
        $query = $this->applications();
        if (! empty($filters['search'])) {
            $query->whereHas('member', function (Builder $member) use ($filters): void {
                $member->where(function (Builder $names) use ($filters): void {
                    foreach (['name_bn', 'name_en', 'member_code', 'phone', 'email', 'nid'] as $field) {
                        $names->orWhere($field, 'like', '%'.$filters['search'].'%');
                    }
                });
            });
        }
        foreach (['organization_id', 'member_type'] as $field) {
            if (! empty($filters[$field])) {
                $query->where($field, $filters[$field]);
            }
        }
        if (! empty($filters['status'])) {
            $query->where('application_status', $filters['status']);
        }
        if (! empty($filters['from_date'])) {
            $query->whereDate('created_at', '>=', $filters['from_date']);
        }
        if (! empty($filters['to_date'])) {
            $query->whereDate('created_at', '<=', $filters['to_date']);
        }

        return [$filters, $query];
    }

    public function index(Request $request): View
    {
        [, $query] = $this->filteredApplications($request);
        $counts = (clone $query)->select('application_status')->selectRaw('count(*) as total')->groupBy('application_status')->pluck('total', 'application_status');
        $rows = $query->with(['member', 'organization'])->orderByDesc('created_at')->orderByDesc('member_id')->orderBy('organization_id')->paginate(pagination_per_page())->withQueryString();

        // Payments of the members on this page, one per member and organization
        $payments = MembershipPayment::query()->whereIn('member_id', $rows->getCollection()->pluck('member_id'))->get()
            ->keyBy(fn (MembershipPayment $payment): string => $payment->member_id.'-'.$payment->organization_id);

        return view('admin.membership-applications.index', [
            'payments' => $payments,
            'rows' => $rows,
            'counts' => $counts,
            'statuses' => MembershipApplication::STATUSES,
            'organizations' => Organization::query()->orderBy('name_en')->get(),
            'membershipTypes' => app(MembershipTypes::class)->all(),
        ]);
    }

    public function show(Request $request, int $person): View
    {

        $data = $request->validate(['organization_id' => ['nullable', 'integer']]);
        $query = $this->applications()->with(['member.profession', 'member.designation', 'organization', 'reviewer'])->where('member_id', $person);
        if (! empty($data['organization_id'])) {
            $query->where('organization_id', $data['organization_id']);
        }
        $application = $query->orderBy('organization_id')->firstOrFail();

        // Payment of this member for this organization (null if there is none yet)
        $payment = MembershipPayment::query()
            ->where('member_id', $application->member_id)
            ->where('organization_id', $application->organization_id)
            ->first();

        return view('admin.membership-applications.show', compact('application', 'payment'));
    }

    public function decide(DecideMembershipApplicationRequest $request, int $person, int $organization): RedirectResponse
    {
        DB::transaction(fn () => $this->saveDecision($request, $person, $organization));

        return to_route('admin.membership-applications.show', ['person' => $person, 'organization_id' => $organization])->with('success', ui('Application decision saved'));
    }

    public function bulk(DecideMembershipApplicationRequest $request): RedirectResponse
    {
        $pairs = $request->validated('applications');
        sort($pairs, SORT_STRING);
        DB::transaction(function () use ($request, $pairs): void {
            foreach ($pairs as $pair) {
                [$member, $organization] = array_map('intval', explode(':', $pair));
                $this->saveDecision($request, $member, $organization);
            }
        });

        return to_route('admin.membership-applications.index')->with('success', ui('Application decision saved'));
    }

    private function saveDecision(DecideMembershipApplicationRequest $request, int $person, int $organization): void
    {
        $query = $this->applications()->where('member_id', $person)->where('organization_id', $organization);
        abort_unless((clone $query)->exists(), 404);
        $member = Member::withoutGlobalScope('user-access')->whereKey($person)->lockForUpdate()->firstOrFail();
        $application = (clone $query)->lockForUpdate()->firstOrFail();
        $status = match ($request->validated('decision')) {
            'approve' => 'approved',
            'reject' => 'rejected',
            'correction' => 'correction',
            default => 'under-review'
        };
        $history = $application->review_history ?? [];
        $history[] = ['from' => $application->application_status, 'status' => $status, 'reviewer_id' => $request->user()->id, 'reviewer' => $request->user()->name, 'remarks' => $request->validated('remarks'), 'at' => now()->toIso8601String()];
        DB::table('member_organization')->where('member_id', $person)->where('organization_id', $organization)->update([
            'updated_at' => now(),
            'application_status' => $status,
            'review_note' => $request->validated('remarks'),
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'starts_at' => $status === 'approved' ? ($request->validated('starts_at') ?? $application->starts_at?->toDateString()) : $application->starts_at?->toDateString(),
            'expires_at' => $status === 'approved' ? ($request->validated('expires_at') ?? $application->expires_at?->toDateString()) : $application->expires_at?->toDateString(),
            'review_history' => json_encode($history, JSON_THROW_ON_ERROR),
        ]);
        $member->syncApplicationStatus();
    }
}

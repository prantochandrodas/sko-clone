<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\MemberServiceRequest;
use App\Models\Organization;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MemberServiceRequestController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'organization_id' => ['nullable', 'integer'],
            'status' => ['nullable', Rule::in(MemberServiceRequest::STATUSES)],
            'type' => ['nullable', Rule::in(['service', 'complaint', 'welfare', 'other'])],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', Rule::when($request->filled('from_date'), ['after_or_equal:from_date'])],
            'selected' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'in:10,25,50,100'],
        ]);

        $baseQuery = MemberServiceRequest::whereIn('member_id', Member::query()->select('id'));
        if (! empty($filters['search'])) {
            $baseQuery->where(function (Builder $search) use ($filters): void {
                $search->where('subject', 'like', '%'.$filters['search'].'%')
                    ->orWhere('details', 'like', '%'.$filters['search'].'%')
                    ->orWhereHas('member', function (Builder $member) use ($filters): void {
                        $member->where(function (Builder $identity) use ($filters): void {
                            foreach (['name_bn', 'name_en', 'member_code', 'phone'] as $field) {
                                $identity->orWhere($field, 'like', '%'.$filters['search'].'%');
                            }
                        });
                    });
            });
        }
        foreach (['organization_id', 'type'] as $field) {
            if (! empty($filters[$field])) {
                $baseQuery->where($field, $filters[$field]);
            }
        }
        if (! empty($filters['from_date'])) {
            $baseQuery->whereDate('created_at', '>=', $filters['from_date']);
        }
        if (! empty($filters['to_date'])) {
            $baseQuery->whereDate('created_at', '<=', $filters['to_date']);
        }

        $counts = (clone $baseQuery)->select('status')->selectRaw('count(*) as total')->groupBy('status')->pluck('total', 'status');

        $query = clone $baseQuery;
        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $requests = $query->with(['member', 'organization', 'reviewer'])
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->latest()
            ->paginate(pagination_per_page())
            ->withQueryString();

        $selected = ! empty($filters['selected'])
            ? MemberServiceRequest::whereIn('member_id', Member::query()->select('id'))
                ->with(['member', 'organization', 'reviewer'])
                ->find($filters['selected'])
            : $requests->first();

        $organizations = Organization::query()
            ->orderBy(app()->getLocale() === 'en' ? 'name_en' : 'name_bn')
            ->get();

        return view('admin.member-requests', [
            'requests' => $requests,
            'selected' => $selected,
            'counts' => $counts,
            'filters' => $filters,
            'organizations' => $organizations,
            'types' => ['service', 'complaint', 'welfare', 'other'],
        ]);
    }

    public function update(Request $request, MemberServiceRequest $memberRequest): RedirectResponse
    {
        abort_unless(Member::query()->whereKey($memberRequest->member_id)->exists(), 404);

        $data = $request->validate([
            'status' => ['required', Rule::in(MemberServiceRequest::STATUSES)],
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $memberRequest->update([
            ...$data,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return back()->with('success', ui('Request status updated'));
    }
}

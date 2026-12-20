<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Committee;
use App\Models\CommitteeType;
use App\Models\GeographicArea;
use App\Models\Organization;
use App\Models\WebsiteItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CommitteeDirectoryController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', 'integer'],
            'organization' => ['nullable', 'string', 'max:255'],
            'district' => ['nullable', 'integer'],
            'year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'status' => ['nullable', Rule::in(array_keys(Committee::STATUSES))],
            'scope' => ['nullable', 'in:current,former_expired'],
        ]);

        $search = trim((string) ($validated['search'] ?? ''));
        $typeId = isset($validated['type']) ? (int) $validated['type'] : null;
        $activeOrganization = isset($validated['organization'])
            ? Organization::withoutGlobalScope('user-access')
                ->where('slug', $validated['organization'])
                ->where('status', 'active')
                ->where('show_on_website', true)
                ->firstOrFail()
            : null;
        $organizationId = $activeOrganization?->id;
        $districtId = isset($validated['district']) ? (int) $validated['district'] : null;
        $year = isset($validated['year']) ? (int) $validated['year'] : null;
        $status = (string) ($validated['status'] ?? '');
        $scope = (string) ($validated['scope'] ?? '');

        $committeeTypes = CommitteeType::query()
            ->where('is_active', true)
            ->withCount([
                'committees' => fn (Builder $query) => $query
                    ->where('is_active', true)
                    ->when($organizationId !== null, fn (Builder $sub) => $sub->where('organization_id', $organizationId)),
            ])
            ->ordered()
            ->get();

        $organizations = Organization::withoutGlobalScope('user-access')
            ->where('status', 'active')
            ->where('show_on_website', true)
            ->orderBy(app()->getLocale() === 'en' ? 'name_en' : 'name_bn')
            ->orderBy('id')
            ->get();

        $districts = GeographicArea::withoutGlobalScope('user-access')
            ->where('type', 'district')
            ->where('status', 'active')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $allActive = Committee::query()
            ->where('is_active', true)
            ->when($organizationId !== null, fn (Builder $query) => $query->where('organization_id', $organizationId))
            ->get(['id', 'committee_status', 'start_date', 'end_date']);

        $totalCommitteesCount = $allActive->count();
        $overallStatusCounts = [
            'current' => $allActive->where('committee_status', 'current')->count(),
            'former' => $allActive->where('committee_status', 'former')->count(),
            'expired' => $allActive->where('committee_status', 'expired')->count(),
        ];

        $years = $allActive
            ->flatMap(function (Committee $committee): array {
                $dates = [];
                if ($committee->start_date) {
                    $dates[] = (int) $committee->start_date->format('Y');
                }
                if ($committee->end_date) {
                    $dates[] = (int) $committee->end_date->format('Y');
                }

                return $dates;
            })
            ->unique()
            ->sortDesc()
            ->values();

        $filteredBaseQuery = Committee::query()
            ->where('is_active', true)
            ->with(['organization', 'committeeType', 'division', 'district']);

        if ($typeId !== null) {
            $filteredBaseQuery->where('committee_type_id', $typeId);
        }

        if ($organizationId !== null) {
            $filteredBaseQuery->where('organization_id', $organizationId);
        }

        if ($districtId !== null) {
            $filteredBaseQuery->where('district_id', $districtId);
        }

        if ($year !== null) {
            $filteredBaseQuery->where(function (Builder $query) use ($year): void {
                $query->whereYear('start_date', $year)
                    ->orWhereYear('end_date', $year)
                    ->orWhere('tenure_en', 'like', '%'.$year.'%');
            });
        }

        if ($search !== '') {
            $filteredBaseQuery->where(function (Builder $query) use ($search): void {
                $query->where('name_bn', 'like', '%'.$search.'%')
                    ->orWhere('name_en', 'like', '%'.$search.'%')
                    ->orWhere('tenure_bn', 'like', '%'.$search.'%')
                    ->orWhere('tenure_en', 'like', '%'.$search.'%')
                    ->orWhere('reference_no', 'like', '%'.$search.'%')
                    ->orWhereHas('organization', function (Builder $orgQuery) use ($search): void {
                        $orgQuery->where('name_bn', 'like', '%'.$search.'%')
                            ->orWhere('name_en', 'like', '%'.$search.'%')
                            ->orWhere('acronym', 'like', '%'.$search.'%');
                    })
                    ->orWhereHas('district', function (Builder $districtQuery) use ($search): void {
                        $districtQuery->where('name_bn', 'like', '%'.$search.'%')
                            ->orWhere('name_en', 'like', '%'.$search.'%');
                    });
            });
        }

        $filteredStatusCounts = (clone $filteredBaseQuery)
            ->selectRaw('committee_status, count(*) as total')
            ->groupBy('committee_status')
            ->pluck('total', 'committee_status');

        $tabCounts = [
            'all' => (int) $filteredStatusCounts->sum(),
            'current' => (int) $filteredStatusCounts->get('current', 0),
            'former' => (int) $filteredStatusCounts->get('former', 0),
            'expired' => (int) $filteredStatusCounts->get('expired', 0),
        ];

        $query = clone $filteredBaseQuery;

        if ($status !== '') {
            $query->where('committee_status', $status);
        } elseif ($scope === 'current') {
            $query->where('committee_status', 'current');
        } elseif ($scope === 'former_expired') {
            $query->whereIn('committee_status', ['former', 'expired']);
        }

        $committees = $query->ordered()
            ->paginate(pagination_per_page())
            ->withQueryString();

        $hero = WebsiteItem::query()
            ->where('type', 'committee-dir')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->first();

        return view('frontend.committee-directory', compact(
            'committees',
            'committeeTypes',
            'organizations',
            'activeOrganization',
            'districts',
            'years',
            'totalCommitteesCount',
            'overallStatusCounts',
            'tabCounts',
            'hero',
            'search',
            'typeId',
            'organizationId',
            'districtId',
            'year',
            'status',
            'scope',
        ));
    }

    public function show(?Committee $committee = null): View
    {
        if ($committee !== null) {
            abort_unless($committee->is_active, 404);
            $committee->load(['organization', 'committeeType', 'division', 'district']);
        } else {
            $committee = Committee::query()
                ->where('is_active', true)
                ->with(['organization', 'committeeType', 'division', 'district'])
                ->ordered()
                ->first();
        }

        return view('frontend.committee-details', compact('committee'));
    }

    public function former(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'organization' => ['nullable', 'string', 'max:255'],
            'type' => ['nullable', 'integer'],
            'district' => ['nullable', 'integer'],
            'status' => ['nullable', Rule::in(array_keys(Committee::STATUSES))],
        ]);

        $search = trim((string) ($validated['search'] ?? ''));
        $activeOrganization = isset($validated['organization'])
            ? Organization::withoutGlobalScope('user-access')
                ->where('slug', $validated['organization'])
                ->where('status', 'active')
                ->where('show_on_website', true)
                ->firstOrFail()
            : null;
        $organizationId = $activeOrganization?->id;
        $typeId = isset($validated['type']) ? (int) $validated['type'] : null;
        $districtId = isset($validated['district']) ? (int) $validated['district'] : null;
        $status = (string) ($validated['status'] ?? '');

        $organizations = Organization::withoutGlobalScope('user-access')
            ->where('status', 'active')
            ->where('show_on_website', true)
            ->orderBy(app()->getLocale() === 'en' ? 'name_en' : 'name_bn')
            ->orderBy('id')
            ->get();

        $committeeTypes = CommitteeType::query()
            ->where('is_active', true)
            ->ordered()
            ->get();

        $districts = GeographicArea::withoutGlobalScope('user-access')
            ->where('type', 'district')
            ->where('status', 'active')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $scopedAll = Committee::query()
            ->where('is_active', true)
            ->when($organizationId !== null, fn (Builder $query) => $query->where('organization_id', $organizationId))
            ->get(['id', 'committee_status']);

        $statusCounts = [
            'all' => $scopedAll->count(),
            'current' => $scopedAll->where('committee_status', 'current')->count(),
            'former' => $scopedAll->where('committee_status', 'former')->count(),
            'expired' => $scopedAll->where('committee_status', 'expired')->count(),
            'former_expired' => $scopedAll->whereIn('committee_status', ['former', 'expired'])->count(),
        ];

        $query = Committee::query()
            ->where('is_active', true)
            ->with(['organization', 'committeeType', 'division', 'district'])
            ->when($organizationId !== null, fn (Builder $query) => $query->where('organization_id', $organizationId))
            ->when($typeId !== null, fn (Builder $query) => $query->where('committee_type_id', $typeId))
            ->when($districtId !== null, fn (Builder $query) => $query->where('district_id', $districtId))
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $sub) use ($search): void {
                    $sub->where('name_bn', 'like', '%'.$search.'%')
                        ->orWhere('name_en', 'like', '%'.$search.'%')
                        ->orWhere('tenure_bn', 'like', '%'.$search.'%')
                        ->orWhere('tenure_en', 'like', '%'.$search.'%')
                        ->orWhere('reference_no', 'like', '%'.$search.'%')
                        ->orWhereHas('organization', function (Builder $orgQuery) use ($search): void {
                            $orgQuery->where('name_bn', 'like', '%'.$search.'%')
                                ->orWhere('name_en', 'like', '%'.$search.'%')
                                ->orWhere('acronym', 'like', '%'.$search.'%');
                        })
                        ->orWhereHas('district', function (Builder $distQuery) use ($search): void {
                            $distQuery->where('name_bn', 'like', '%'.$search.'%')
                                ->orWhere('name_en', 'like', '%'.$search.'%');
                        });
                });
            });

        if ($status !== '') {
            $query->where('committee_status', $status);
        } else {
            $query->whereIn('committee_status', ['former', 'expired']);
        }

        $committees = $query->ordered()
            ->paginate(pagination_per_page())
            ->withQueryString();

        return view('frontend.former-committees', compact(
            'committees',
            'organizations',
            'activeOrganization',
            'committeeTypes',
            'districts',
            'statusCounts',
            'search',
            'organizationId',
            'typeId',
            'districtId',
            'status',
        ));
    }
}

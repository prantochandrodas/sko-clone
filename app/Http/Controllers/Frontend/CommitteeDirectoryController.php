<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Committee;
use App\Models\CommitteeDocument;
use App\Models\CommitteeType;
use App\Models\GeographicArea;
use App\Models\Organization;
use App\Models\WebsiteItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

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
                    ->approved()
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
            ->approved()
            ->when($organizationId !== null, fn (Builder $query) => $query->where('organization_id', $organizationId))
            ->get(['id', 'committee_status', 'start_date', 'end_date']);

        $totalCommitteesCount = $allActive->count();
        $overallStatusCounts = [
            'current' => $allActive->filter(fn (Committee $c): bool => $c->effectiveStatus() === 'current')->count(),
            'former' => $allActive->filter(fn (Committee $c): bool => $c->effectiveStatus() === 'former')->count(),
            'expired' => $allActive->filter(fn (Committee $c): bool => $c->effectiveStatus() === 'expired')->count(),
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
            ->approved()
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

        $tabCounts = [
            'all' => (clone $filteredBaseQuery)->count(),
            'current' => (clone $filteredBaseQuery)->withEffectiveStatus('current')->count(),
            'former' => (clone $filteredBaseQuery)->withEffectiveStatus('former')->count(),
            'expired' => (clone $filteredBaseQuery)->withEffectiveStatus('expired')->count(),
        ];

        $query = clone $filteredBaseQuery;

        if ($status !== '') {
            $query->withEffectiveStatus($status);
        } elseif ($scope === 'current') {
            $query->withEffectiveStatus('current');
        } elseif ($scope === 'former_expired') {
            $query->formerOrExpired();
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
        $relations = [
            'organization',
            'committeeType',
            'committeeLevel',
            'division',
            'district',
            'upazila',
            'metropolitan',
            'committeeMembers' => fn ($query) => $query
                ->where('status', 'active')
                ->with(['designation', 'member'])
                ->orderBy('sort_order')
                ->orderBy('id'),
            'documents' => fn ($query) => $query->latest(),
        ];

        if ($committee !== null) {
            abort_unless($committee->is_active && $committee->isApproved(), 404);
            $committee->load($relations);
        } else {
            $committee = Committee::query()
                ->where('is_active', true)
                ->approved()
                ->with($relations)
                ->ordered()
                ->first();
        }

        $activeMembers = $committee?->committeeMembers ?? collect();
        $topLeaders = $activeMembers->where('is_top_leader', true)->values();
        if ($topLeaders->isEmpty()) {
            $topLeaders = $activeMembers->filter(fn ($m): bool => $m->designation?->category === 'primary')->values();
        }
        $topLeaders = $topLeaders->isNotEmpty()
            ? $topLeaders->take(4)->values()
            : $activeMembers->take(2)->values();

        $designations = $activeMembers
            ->map(fn ($member): string => $member->displayDesignation())
            ->filter()
            ->unique()
            ->values();

        $documents = $committee?->documents ?? collect();
        $contact = $committee ? $committee->resolvedContact() : ['address' => null, 'phone' => null, 'email' => null, 'website' => null];

        return view('frontend.committee-details', compact(
            'committee',
            'activeMembers',
            'topLeaders',
            'designations',
            'documents',
            'contact',
        ));
    }

    public function downloadDocument(Committee $committee, CommitteeDocument $document): BinaryFileResponse
    {
        abort_unless($committee->is_active && $committee->isApproved() && $document->committee_id === $committee->id, 404);

        $relativePath = ltrim(preg_replace('#^uploads/#', '', (string) $document->file_path), '/');
        abort_unless($relativePath !== '' && ! str_contains($relativePath, '..') && Storage::disk('uploads')->exists($relativePath), 404);

        return response()->download(
            Storage::disk('uploads')->path($relativePath),
            $document->original_name ?: basename($relativePath)
        );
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
            ->approved()
            ->when($organizationId !== null, fn (Builder $query) => $query->where('organization_id', $organizationId))
            ->get(['id', 'committee_status', 'end_date']);

        $statusCounts = [
            'all' => $scopedAll->count(),
            'current' => $scopedAll->filter(fn (Committee $c): bool => $c->effectiveStatus() === 'current')->count(),
            'former' => $scopedAll->filter(fn (Committee $c): bool => $c->effectiveStatus() === 'former')->count(),
            'expired' => $scopedAll->filter(fn (Committee $c): bool => $c->effectiveStatus() === 'expired')->count(),
            'former_expired' => $scopedAll->filter(fn (Committee $c): bool => in_array($c->effectiveStatus(), ['former', 'expired'], true))->count(),
        ];

        $query = Committee::query()
            ->where('is_active', true)
            ->approved()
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
            $query->withEffectiveStatus($status);
        } else {
            $query->formerOrExpired();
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

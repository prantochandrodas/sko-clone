<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Committee;
use App\Models\CommitteeLevel;
use App\Models\Member;
use App\Models\Organization;
use App\Models\OrganizationBanner;
use App\Models\OrganizationObjective;
use App\Models\OrganizationType;
use App\Models\OrganizationUnit;
use App\Models\WebsiteItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AssociateOrganizationController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', 'string', Rule::exists('organization_types', 'code')],
        ]);

        $search = trim((string) ($filters['search'] ?? ''));
        $selectedType = (string) ($filters['type'] ?? '');

        $publishedQuery = Organization::withoutGlobalScope('user-access')
            ->where('status', 'active')
            ->where('show_on_website', true);

        $unitCounts = OrganizationUnit::withoutGlobalScope('user-access')
            ->where('status', 'active')
            ->whereIn('organization_id', (clone $publishedQuery)->select('id'))
            ->selectRaw('level, count(*) as total')
            ->groupBy('level')
            ->pluck('total', 'level');

        $stats = [
            'organizations' => (clone $publishedQuery)->count(),
            'members' => Member::withoutGlobalScope('user-access')->where('status', 'active')->count(),
            'districts' => (int) $unitCounts->get('district', 0) + (int) $unitCounts->get('metropolitan', 0),
            'upazilas' => (int) $unitCounts->get('upazila', 0) + (int) $unitCounts->get('thana', 0),
        ];

        $organizationTypes = OrganizationType::query()
            ->orderBy(app()->getLocale() === 'en' ? 'name_en' : 'name_bn')
            ->orderBy('id')
            ->get();

        $organizations = Organization::withoutGlobalScope('user-access')
            ->with('organizationType')
            ->withCount([
                'members as active_members_count' => fn ($query) => $query->where('members.status', 'active'),
                'units as district_units_count' => fn ($query) => $query->where('status', 'active')->whereIn('level', ['district', 'metropolitan']),
                'units as active_units_count' => fn ($query) => $query->where('status', 'active'),
            ])
            ->where('status', 'active')
            ->where('show_on_website', true)
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query->where('name_bn', 'like', '%'.$search.'%')
                ->orWhere('name_en', 'like', '%'.$search.'%')
                ->orWhere('acronym', 'like', '%'.$search.'%')
                ->orWhere('code', 'like', '%'.$search.'%')))
            ->when($selectedType !== '', fn ($query) => $query->where('type', $selectedType))
            ->orderBy(app()->getLocale() === 'en' ? 'name_en' : 'name_bn')
            ->orderBy('id')
            ->paginate(pagination_per_page())
            ->withQueryString();

        $sections = WebsiteItem::where('type', 'associate-orgs')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->groupBy('settings.group');

        return view('frontend.associate-orgs', [
            'organizations' => $organizations,
            'organizationTypes' => $organizationTypes,
            'search' => $search,
            'selectedType' => $selectedType,
            'stats' => $stats,
            'hero' => $sections->get('hero', collect())->first(),
            'join' => $sections->get('join', collect())->first(),
            'cta' => $sections->get('cta', collect())->first(),
        ]);
    }

    public function show(?Organization $organization = null): View|RedirectResponse
    {

        if ($organization !== null) {
            abort_unless($organization->status === 'active' && $organization->show_on_website, 404);
            $organization->load('organizationType');
        } else {
            $organization = Organization::withoutGlobalScope('user-access')
                ->with('organizationType')
                ->where('status', 'active')
                ->where('show_on_website', true)
                ->orderBy(app()->getLocale() === 'en' ? 'name_en' : 'name_bn')
                ->orderBy('id')
                ->first();

            if ($organization !== null) {
                return redirect()->route('frontend.org-details', ['organization' => $organization->slug], 301);
            }
        }
        $sections = WebsiteItem::where('type', 'associate-orgs')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->groupBy('settings.group');

        $membersCount = 0;
        $unitCounts = collect();
        $units = null;

        if ($organization !== null) {
            $membersCount = $organization->members()->where('members.status', 'active')->count();
            $unitCounts = $organization->units()
                ->withoutGlobalScope('user-access')
                ->where('status', 'active')
                ->selectRaw('level, count(*) as total')
                ->groupBy('level')
                ->pluck('total', 'level');
            $units = Committee::with('committeeType')
                ->where('organization_id', $organization->id)
                ->where('is_active', true)
                ->approved()
                ->orderBy('committee_type_id')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->paginate(pagination_per_page())
                ->withQueryString();
        }
        $committeeLevels = CommitteeLevel::query()
            ->where('is_active', true)
            ->withCount(['committees' => function ($query) use ($organization) {
                $query->where('organization_id', $organization?->id)
                    ->where('is_active', true)
                    ->approved();
            }])
            ->ordered()
            ->get();
        $leaders = $organization
            ? WebsiteItem::where('type', 'leader')
                ->where('is_active', true)
                ->where(function ($query) use ($organization): void {
                    $query->where('settings->organization_id', $organization->id)
                        ->orWhere('settings->organization_id', (string) $organization->id);
                })
                ->orderBy('sort_order')
                ->orderBy('id')
                ->limit(4)
                ->get()
            : collect();

        $events = WebsiteItem::where('type', 'event')
            ->where('is_active', true)
            ->orderByDesc('settings->date')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->limit(3)
            ->get();
        $banner = OrganizationBanner::where('is_active', true)
            ->latest('id')
            ->first();
        $objectives = $organization
            ? OrganizationObjective::where('organization_id', $organization->id)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
            : collect();

        return view('frontend.org-details', [
            'organization' => $organization,
            'membersCount' => $membersCount,
            'unitCounts' => $unitCounts,
            'units' => $units,
            'hero' => $sections->get('details-hero', collect())->first(),
            'objectives' => $objectives,
            'documents' => $sections->get('document', collect()),
            'quickLinks' => $sections->get('quick-link', collect()),
            'leaders' => $leaders,
            'events' => $events,
            'banner' => $banner,
            'committeeLevels' => $committeeLevels,
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveOrganizationUnitRequest;
use App\Models\GeographicArea;
use App\Models\Organization;
use App\Models\OrganizationUnit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrganizationUnitController extends Controller
{
    public function index(Request $request): View
    {
        if ($request->routeIs('admin.units.hierarchy') && ! $request->has('organization_id')) {
            $request->merge(['organization_id' => Organization::query()->orderBy('acronym')->value('id')]);
        }

        $filters = $request->validate(['organization_id' => ['nullable', 'integer'], 'geographic_area_id' => ['nullable', 'integer'], 'search' => ['nullable', 'string', 'max:100'], 'status' => ['nullable', 'in:active,pending,suspended,inactive'], 'level' => ['nullable', 'in:central,division,district,metropolitan,upazila,thana,unit']]);
        $query = OrganizationUnit::query()->with(['organization', 'area.parent', 'parent'])
            ->when($filters['organization_id'] ?? null, fn ($query, $identifier) => $query->where('organization_id', $identifier))
            ->when($filters['geographic_area_id'] ?? null, fn ($query, $identifier) => $query->where('geographic_area_id', $identifier))
            ->when($filters['level'] ?? null, fn ($query, $level) => $query->where('level', $level))
            ->when($filters['status'] ?? null, fn ($query, $search) => $query->where('status', $search))
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->where(fn ($query) => $query->where('name_bn', 'like', "%{$search}%")->orWhere('name_en', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%")));
        $counts = (clone $query)->reorder()->selectRaw('status,count(*) as total')->groupBy('status')->pluck('total', 'status');
        $units = $query->orderBy('sort_order')->orderBy('id')->paginate(pagination_per_page())->withQueryString();

        $selected = OrganizationUnit::find($request->integer('edit')) ?? new OrganizationUnit(['status' => 'active', 'sort_order' => 0]);
        $parents = OrganizationUnit::orderBy('sort_order')->orderBy('name_en')->get();
        if ($selected->parent_id && ! $parents->contains('id', $selected->parent_id)) {
            $parent = OrganizationUnit::withoutGlobalScope('user-access')->find($selected->parent_id);
            if ($parent) {
                $parents->push($parent);
            }
        }

        $organizations = Organization::orderBy('acronym')->get();
        $areas = GeographicArea::with('parent')->orderBy('type')->orderBy('name_en')->get();
        if ($selected->exists) {
            if (! $organizations->contains('id', $selected->organization_id) && $selected->organization) {
                $organizations->push($selected->organization);
            }
            if ($selected->geographic_area_id && ! $areas->contains('id', $selected->geographic_area_id) && $selected->area) {
                $areas->push($selected->area);
            }
        }

        return view('admin.units.index', [
            'units' => $units, 'organizations' => $organizations,
            'areas' => $areas,
            'parents' => $parents,
            'selected' => $selected,
            'hierarchy' => $request->routeIs('admin.units.hierarchy'),
            'counts' => $counts,
        ]);
    }

    public function store(SaveOrganizationUnitRequest $request): RedirectResponse
    {
        OrganizationUnit::create($request->validated());

        return back()->with('success', ui('Changes saved successfully'));
    }

    public function update(SaveOrganizationUnitRequest $request, OrganizationUnit $unit): RedirectResponse
    {
        $unit->update($request->validated());

        return back()->with('success', ui('Changes saved successfully'));
    }

    public function destroy(OrganizationUnit $unit): RedirectResponse
    {
        if ($unit->assignedUsers()->exists()) {
            return back()->withErrors(['access' => ui('Remove user access assignments before deleting this record')]);
        }

        if ($unit->children()->exists()) {
            return back()->withErrors(['unit' => ui('Remove child units before deleting')]);
        }
        $unit->delete();

        return back()->with('success', ui('Record deleted'));
    }
}

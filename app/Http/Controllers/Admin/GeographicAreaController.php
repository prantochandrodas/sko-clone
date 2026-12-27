<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveGeographicAreaRequest;
use App\Models\GeographicArea;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GeographicAreaController extends Controller
{
    public function index(Request $request, string $type): View
    {
        abort_unless(auth('web')->user()->can("geography-{$type}.view"), 403);
        $filters = $request->validate(['search' => ['nullable', 'string', 'max:100'], 'parent_id' => ['nullable', 'integer'], 'status' => ['nullable', 'in:active,pending,suspended,inactive']]);
        $areas = GeographicArea::query()->where('type', $type)->with('parent')->withCount(['children', 'units'])
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->where(fn ($query) => $query->where('name_bn', 'like', "%{$search}%")->orWhere('name_en', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%")))
            ->when($filters['parent_id'] ?? null, fn ($query, $identifier) => $query->where('parent_id', $identifier))->when($filters['status'] ?? null, fn ($query, $search) => $query->where('status', $search))->orderBy('sort_order')->orderBy('id')->paginate(pagination_per_page())->withQueryString();
        $parentType = ['district' => 'division', 'upazila' => 'district', 'metropolitan' => 'division'][$type] ?? null;
        $parents = $parentType ? GeographicArea::query()->where('type', $parentType)->orderBy('name_en')->get() : collect();
        $selected = GeographicArea::query()->where('type', $type)->find($request->integer('edit')) ?? new GeographicArea(['type' => $type, 'status' => 'active', 'sort_order' => 0]);
        if ($selected->parent_id && ! $parents->contains('id', $selected->parent_id)) {
            $parent = GeographicArea::withoutGlobalScope('user-access')->find($selected->parent_id);
            if ($parent) {
                $parents->push($parent);
            }
        }
        $counts = GeographicArea::query()->where('type', $type)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.geography.index', compact('areas', 'parents', 'selected', 'type', 'counts'));
    }

    public function store(SaveGeographicAreaRequest $request, string $type): RedirectResponse
    {
        GeographicArea::create($request->validated() + ['type' => $type]);

        return redirect()->route('admin.geography.index', $type)->with('success', ui('Changes saved successfully'));
    }

    public function update(SaveGeographicAreaRequest $request, string $type, GeographicArea $area): RedirectResponse
    {
        abort_unless($area->type === $type, 404);
        $area->update($request->validated());

        return redirect()->route('admin.geography.index', $type)->with('success', ui('Changes saved successfully'));
    }

    public function destroy(string $type, GeographicArea $area): RedirectResponse
    {
        abort_unless(auth('web')->user()->can("geography-{$type}.delete"), 403);
        abort_unless($area->type === $type, 404);
        if (Member::withoutGlobalScope('user-access')->where($type.'_id', $area->id)->exists()) {
            return back()->withErrors(['member' => ui('This record is used by registered members and cannot be deleted')]);
        }
        if ($area->assignedUsers()->exists()) {
            return back()->withErrors(['access' => ui('Remove user access assignments before deleting this record')]);
        }

        abort_unless($area->type === $type, 404);
        if ($area->children()->exists() || $area->units()->exists()) {
            return back()->withErrors(['area' => ui('Remove linked units and areas before deleting')]);
        }
        $area->delete();

        return back()->with('success', ui('Record deleted'));
    }
}

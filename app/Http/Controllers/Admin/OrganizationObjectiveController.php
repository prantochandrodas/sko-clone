<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\OrganizationObjective;
use Illuminate\Http\Request;

class OrganizationObjectiveController extends Controller
{
    private const DEFAULT_ICON = 'fa-solid fa-circle-check';

    private function rules(): array
    {
        return [
            'organization_id' => 'required|integer|exists:organizations,id',
            'title_bn' => 'required|string|max:2000',
            'title_en' => 'required|string|max:2000',
            'icon' => ['nullable', 'string', 'max:80', 'regex:/\A(?:(?:solid|regular|brands):fa-[a-z0-9-]+|fa-(?:solid|regular|brands)\s+fa-[a-z0-9-]+)\z/'],
            'sort_order' => 'required|integer|min:0|max:100000',
            'is_active' => 'required|boolean',
        ];
    }

    private function formatIcon(?string $icon): string
    {
        $icon = $icon ?: self::DEFAULT_ICON;

        if (preg_match('/\A(solid|regular|brands):(fa-[a-z0-9-]+)\z/', $icon, $m)) {
            $icon = 'fa-' . $m[1] . ' ' . $m[2];
        }

        return $icon;
    }

    private function organizations()
    {
        $nameCol = app()->getLocale() === 'bn' ? 'name_bn' : 'name_en';

        return Organization::query()
            ->orderBy($nameCol)
            ->orderBy('id')
            ->get();
    }

    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
            'status' => 'nullable|in:active,inactive',
            'organization_id' => 'nullable|integer|exists:organizations,id',
        ]);

        $search = $request->search;
        $status = $request->status;
        $organizationId = $request->organization_id;

        $query = OrganizationObjective::query()->with('organization');

        if ($organizationId) {
            $query->where('organization_id', $organizationId);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title_bn', 'like', '%' . $search . '%')
                    ->orWhere('title_en', 'like', '%' . $search . '%');
            });
        }

        if ($status === 'active') {
            $query->where('is_active', 1);
        } elseif ($status === 'inactive') {
            $query->where('is_active', 0);
        }

        $items = $query->ordered()
            ->paginate(pagination_per_page())
            ->withQueryString();

        $organizations = $this->organizations();

        return view('admin.organization-objectives.index', compact(
            'items',
            'search',
            'status',
            'organizationId',
            'organizations'
        ));
    }

    public function create()
    {
        $item = new OrganizationObjective([
            'icon' => self::DEFAULT_ICON,
        ]);

        return view('admin.organization-objectives.create', [
            'item' => $item,
            'organizations' => $this->organizations(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['icon'] = $this->formatIcon($data['icon'] ?? null);

        OrganizationObjective::create($data);

        return $this->done($request);
    }

    public function edit($id)
    {
        $item = OrganizationObjective::findOrFail($id);

        return view('admin.organization-objectives.edit', [
            'item' => $item,
            'organizations' => $this->organizations(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $item = OrganizationObjective::findOrFail($id);

        $data = $request->validate($this->rules());
        $data['icon'] = $this->formatIcon($data['icon'] ?? null);

        $item->update($data);

        return $this->done($request);
    }

    public function destroy($id)
    {
        OrganizationObjective::findOrFail($id)->delete();

        return redirect()->route('admin.organization-objectives.index')->with('success', ui('Record deleted'));
    }

    private function done(Request $request)
    {
        if ($request->user()->can('organization-objectives.view')) {
            return redirect()->route('admin.organization-objectives.index')->with('success', ui('Changes saved successfully'));
        }

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }
}

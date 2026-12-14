<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveOrganizationTypeRequest;
use App\Models\OrganizationType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrganizationTypeController extends Controller
{
    public function index(Request $request): View
    {
        return $this->listing($request);
    }

    private function listing(Request $request, ?OrganizationType $editingType = null): View
    {
        $search = $request->validate(['search' => ['nullable', 'string', 'max:100']])['search'] ?? '';
        $organizationTypes = $request->user()->can('organization-types.view')
            ? OrganizationType::query()->withCount('organizations')->when($search !== '', fn ($query) => $query->where(fn ($query) => $query->where('name_bn', 'like', '%'.$search.'%')->orWhere('name_en', 'like', '%'.$search.'%')->orWhere('code', 'like', '%'.$search.'%')))->orderBy('name_en')->paginate(pagination_per_page())->withQueryString()
            : null;

        return view('admin.organization-types.index', [
            'organizationTypes' => $organizationTypes,
            'search' => $search,
            'modalType' => $editingType ?? new OrganizationType,
            'openModal' => $editingType !== null,
        ]);
    }

    public function create(Request $request): View
    {
        return $this->listing($request, new OrganizationType);
    }

    public function edit(Request $request, OrganizationType $organizationType): View
    {
        return $this->listing($request, $organizationType);
    }

    public function store(SaveOrganizationTypeRequest $request): RedirectResponse
    {
        OrganizationType::create($request->validated());

        return $this->saved($request);
    }

    public function update(SaveOrganizationTypeRequest $request, OrganizationType $organizationType): RedirectResponse
    {
        $organizationType->update($request->validated());

        return $this->saved($request);
    }

    private function saved(Request $request): RedirectResponse
    {
        return ($request->user()->can('organization-types.view') ? redirect()->route('admin.organization-types.index') : back())->with('success', ui('Changes saved successfully'));
    }

    public function destroy(OrganizationType $organizationType): RedirectResponse
    {
        if ($organizationType->organizations()->exists()) {
            return back()->withErrors(['organization_type' => ui('This organization type is in use and cannot be deleted')]);
        }
        $organizationType->delete();

        return back()->with('success', ui('Record deleted'));
    }
}

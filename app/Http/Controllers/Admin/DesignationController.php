<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveDesignationRequest;
use App\Models\Designation;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DesignationController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->validate(['search' => ['nullable', 'string', 'max:100']])['search'] ?? '';
        $designations = Designation::query()
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query->where('name_bn', 'like', '%'.$search.'%')->orWhere('name_en', 'like', '%'.$search.'%')))
            ->orderBy('name_en')->paginate(pagination_per_page())->withQueryString();

        return view('admin.designations.index', compact('designations', 'search'));
    }

    public function create(): View
    {
        return view('admin.designations.form', ['designation' => new Designation]);
    }

    public function store(SaveDesignationRequest $request): RedirectResponse
    {
        Designation::create($request->validated());

        return $this->saved($request);
    }

    public function edit(Designation $designation): View
    {
        return view('admin.designations.form', ['designation' => $designation]);
    }

    public function update(SaveDesignationRequest $request, Designation $designation): RedirectResponse
    {
        $designation->update($request->validated());

        return $this->saved($request);
    }

    private function saved(Request $request): RedirectResponse
    {
        return ($request->user()->can('designations.view') ? redirect()->route('admin.designations.index') : back())->with('success', ui('Changes saved successfully'));
    }

    public function destroy(Designation $designation): RedirectResponse
    {
        if (Member::withoutGlobalScope('user-access')->where('designation_id', $designation->id)->exists()) {
            return back()->withErrors(['member' => ui('This record is used by registered members and cannot be deleted')]);
        }
        $designation->delete();

        return back()->with('success', ui('Record deleted'));
    }
}

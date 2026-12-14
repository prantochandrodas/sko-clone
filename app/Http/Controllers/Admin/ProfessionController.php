<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveProfessionRequest;
use App\Models\Member;
use App\Models\Profession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfessionController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->validate(['search' => ['nullable', 'string', 'max:100']])['search'] ?? '';
        $professions = Profession::query()
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query->where('name_bn', 'like', '%'.$search.'%')->orWhere('name_en', 'like', '%'.$search.'%')))
            ->orderBy('name_en')->paginate(pagination_per_page())->withQueryString();

        return view('admin.professions.index', compact('professions', 'search'));
    }

    public function create(): View
    {
        return view('admin.professions.form', ['profession' => new Profession]);
    }

    public function store(SaveProfessionRequest $request): RedirectResponse
    {
        Profession::create($request->validated());

        return $this->saved($request);
    }

    public function edit(Profession $profession): View
    {
        return view('admin.professions.form', ['profession' => $profession]);
    }

    public function update(SaveProfessionRequest $request, Profession $profession): RedirectResponse
    {
        $profession->update($request->validated());

        return $this->saved($request);
    }

    private function saved(Request $request): RedirectResponse
    {
        return ($request->user()->can('professions.view') ? redirect()->route('admin.professions.index') : back())->with('success', ui('Changes saved successfully'));
    }

    public function destroy(Profession $profession): RedirectResponse
    {
        if (Member::withoutGlobalScope('user-access')->where('profession_id', $profession->id)->exists()) {
            return back()->withErrors(['member' => ui('This record is used by registered members and cannot be deleted')]);
        }
        $profession->delete();

        return back()->with('success', ui('Record deleted'));
    }
}

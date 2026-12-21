<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CommitteeDesignation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CommitteeDesignationController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', Rule::in(array_keys(CommitteeDesignation::CATEGORIES))],
            'status' => ['nullable', 'in:active,inactive'],
        ]);

        $search = trim((string) ($validated['search'] ?? ''));
        $category = (string) ($validated['category'] ?? '');
        $status = (string) ($validated['status'] ?? '');

        $query = CommitteeDesignation::query()->withCount('members');

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('name_bn', 'like', '%'.$search.'%')
                    ->orWhere('name_en', 'like', '%'.$search.'%');
            });
        }

        if ($category !== '') {
            $query->where('category', $category);
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $items = $query->ordered()
            ->paginate(pagination_per_page())
            ->withQueryString();

        return view('admin.committee-designations.index', [
            'items' => $items,
            'search' => $search,
            'category' => $category,
            'status' => $status,
            'categories' => CommitteeDesignation::CATEGORIES,
        ]);
    }

    public function create(): View
    {
        return view('admin.committee-designations.create', [
            'item' => new CommitteeDesignation([
                'category' => 'executive',
                'badge_color' => 'bg-blue',
                'sort_order' => 0,
                'is_active' => true,
            ]),
            'categories' => CommitteeDesignation::CATEGORIES,
            'badgeColors' => CommitteeDesignation::BADGE_COLORS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        CommitteeDesignation::create($data);

        return $this->done($request);
    }

    public function edit(CommitteeDesignation $committeeDesignation): View
    {
        return view('admin.committee-designations.edit', [
            'item' => $committeeDesignation,
            'categories' => CommitteeDesignation::CATEGORIES,
            'badgeColors' => CommitteeDesignation::BADGE_COLORS,
        ]);
    }

    public function update(Request $request, CommitteeDesignation $committeeDesignation): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        $committeeDesignation->update($data);

        return $this->done($request);
    }

    public function destroy(CommitteeDesignation $committeeDesignation): RedirectResponse
    {
        $committeeDesignation->delete();

        return to_route('admin.committee-designations.index')->with('success', ui('Record deleted'));
    }

    private function rules(): array
    {
        return [
            'name_bn' => ['required', 'string', 'max:150'],
            'name_en' => ['nullable', 'string', 'max:150'],
            'category' => ['required', Rule::in(array_keys(CommitteeDesignation::CATEGORIES))],
            'badge_color' => ['required', Rule::in(array_keys(CommitteeDesignation::BADGE_COLORS))],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    private function done(Request $request): RedirectResponse
    {
        if ($request->user()->can('committee-designations.view')) {
            return to_route('admin.committee-designations.index')->with('success', ui('Changes saved successfully'));
        }

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }
}

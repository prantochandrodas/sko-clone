<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CommitteeLevel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CommitteeLevelController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:active,inactive'],
        ]);

        $search = trim((string) ($validated['search'] ?? ''));
        $status = (string) ($validated['status'] ?? '');

        $query = CommitteeLevel::query()->withCount('committees')->with(['heads' => fn ($q) => $q->ordered()]);

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('name_bn', 'like', '%'.$search.'%')
                    ->orWhere('name_en', 'like', '%'.$search.'%')
                    ->orWhere('code', 'like', '%'.$search.'%');
            });
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $items = $query->ordered()
            ->paginate(pagination_per_page())
            ->withQueryString();

        return view('admin.committee-levels.index', compact('items', 'search', 'status'));
    }

    public function create(): View
    {
        return view('admin.committee-levels.create', [
            'item' => new CommitteeLevel(['badge_color' => 'level-district', 'sort_order' => 0, 'is_active' => true]),
            'badgeColors' => CommitteeLevel::BADGE_COLORS,
            'headOptions' => CommitteeLevel::query()->ordered()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $data['code'] = Str::slug($data['code'] ?: $data['name_en'], '_');
        $data['membership_charge'] = round((float) ($data['membership_charge'] ?? 0), 2);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        $heads = $data['head_level_ids'] ?? [];
        unset($data['head_level_ids']);
        CommitteeLevel::create($data)->heads()->sync($heads);

        return $this->done($request);
    }

    public function edit(CommitteeLevel $committeeLevel): View
    {
        return view('admin.committee-levels.edit', [
            'item' => $committeeLevel,
            'badgeColors' => CommitteeLevel::BADGE_COLORS,
            'headOptions' => CommitteeLevel::query()->whereNotIn('id', $committeeLevel->selfAndSubordinateIds())->ordered()->get(),
        ]);
    }

    public function update(Request $request, CommitteeLevel $committeeLevel): RedirectResponse
    {
        $data = $request->validate($this->rules($committeeLevel->id, $committeeLevel->selfAndSubordinateIds()));
        $data['code'] = Str::slug($data['code'] ?: $data['name_en'], '_');
        $data['membership_charge'] = round((float) ($data['membership_charge'] ?? 0), 2);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        $heads = $data['head_level_ids'] ?? [];
        unset($data['head_level_ids']);
        $committeeLevel->update($data);
        $committeeLevel->heads()->sync($heads);

        return $this->done($request);
    }

    public function destroy(CommitteeLevel $committeeLevel): RedirectResponse
    {
        $committeeLevel->delete();

        return to_route('admin.committee-levels.index')->with('success', ui('Record deleted'));
    }

    private function rules(?int $ignoreId = null, array $notHeads = []): array
    {
        $codeRule = Rule::unique('committee_levels', 'code');
        if ($ignoreId) {
            $codeRule = $codeRule->ignore($ignoreId);
        }

        return [
            'name_bn' => ['required', 'string', 'max:150'],
            'name_en' => ['required', 'string', 'max:150'],
            'code' => ['required', 'string', 'max:50', $codeRule],
            'badge_color' => ['required', Rule::in(array_keys(CommitteeLevel::BADGE_COLORS))],
            'membership_charge' => ['nullable', 'numeric', 'min:0', 'max:9999999.99'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'is_active' => ['required', 'boolean'],
            'head_level_ids' => ['nullable', 'array'],
            'head_level_ids.*' => ['integer', 'distinct', 'exists:committee_levels,id', Rule::notIn($notHeads)],
        ];
    }

    private function done(Request $request): RedirectResponse
    {
        if ($request->user()->can('committee-levels.view')) {
            return to_route('admin.committee-levels.index')->with('success', ui('Changes saved successfully'));
        }

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }
}

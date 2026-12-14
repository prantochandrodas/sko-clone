<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CommitteeType;
use Illuminate\Http\Request;

class CommitteeTypeController extends Controller
{
    private const DEFAULT_ICON = 'fa-solid fa-sitemap';

    private function rules(): array
    {
        return [
            'name_bn' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'icon' => ['nullable', 'string', 'max:80', 'regex:/\A(?:(?:solid|regular|brands):fa-[a-z0-9-]+|fa-(?:solid|regular|brands)\s+fa-[a-z0-9-]+)\z/'],
            'sort_order' => 'nullable|integer|min:0|max:100000',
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

    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
            'status' => 'nullable|in:active,inactive',
        ]);

        $search = $request->search;
        $status = $request->status;

        $query = CommitteeType::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name_bn', 'like', '%' . $search . '%')
                    ->orWhere('name_en', 'like', '%' . $search . '%');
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

        return view('admin.committee-types.index', compact('items', 'search', 'status'));
    }

    public function create()
    {
        $item = new CommitteeType(['icon' => self::DEFAULT_ICON]);

        return view('admin.committee-types.create', compact('item'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['icon'] = $this->formatIcon($data['icon'] ?? null);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        CommitteeType::create($data);

        return $this->done($request);
    }

    public function edit($id)
    {
        $item = CommitteeType::findOrFail($id);

        return view('admin.committee-types.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = CommitteeType::findOrFail($id);

        $data = $request->validate($this->rules());
        $data['icon'] = $this->formatIcon($data['icon'] ?? null);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $item->update($data);

        return $this->done($request);
    }

    public function destroy($id)
    {
        CommitteeType::findOrFail($id)->delete();

        return redirect()->route('admin.committee-types.index')->with('success', ui('Record deleted'));
    }

    private function done(Request $request)
    {
        if ($request->user()->can('committee-types.view')) {
            return redirect()->route('admin.committee-types.index')->with('success', ui('Changes saved successfully'));
        }

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }
}

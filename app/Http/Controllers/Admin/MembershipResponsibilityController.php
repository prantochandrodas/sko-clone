<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembershipResponsibility;
use Illuminate\Http\Request;

class MembershipResponsibilityController extends Controller
{
    private const DEFAULT_ICON = 'fa-solid fa-circle-check';

    private function rules(): array
    {
        return [
            'title_bn' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'icon' => ['nullable', 'string', 'max:80', 'regex:/\A(?:(?:solid|regular|brands):fa-[a-z0-9-]+|fa-(?:solid|regular|brands)\s+fa-[a-z0-9-]+)\z/'],
            'sort_order' => 'required|integer|min:0|max:100000',
            'is_active' => 'required|boolean',
        ];
    }

    private function formatIcon(?string $icon): string
    {
        $icon = $icon ?: self::DEFAULT_ICON;

        if (preg_match('/\A(solid|regular|brands):(fa-[a-z0-9-]+)\z/', $icon, $matches)) {
            $icon = 'fa-' . $matches[1] . ' ' . $matches[2];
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

        $query = MembershipResponsibility::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title_bn', 'like', '%' . $search . '%')
                    ->orWhere('title_en', 'like', '%' . $search . '%');
            });
        }

        if ($status == 'active') {
            $query->where('is_active', 1);
        } elseif ($status == 'inactive') {
            $query->where('is_active', 0);
        }

        $items = $query->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(pagination_per_page())
            ->withQueryString();

        return view('admin.guideline-responsibilities.index', compact('items', 'search', 'status'));
    }

    public function create()
    {
        $item = new MembershipResponsibility(['icon' => self::DEFAULT_ICON]);

        return view('admin.guideline-responsibilities.create', compact('item'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['icon'] = $this->formatIcon($data['icon'] ?? null);

        MembershipResponsibility::create($data);

        return $this->done($request);
    }

    public function edit($id)
    {
        $item = MembershipResponsibility::findOrFail($id);

        return view('admin.guideline-responsibilities.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = MembershipResponsibility::findOrFail($id);

        $data = $request->validate($this->rules());
        $data['icon'] = $this->formatIcon($data['icon'] ?? null);

        $item->update($data);

        return $this->done($request);
    }

    public function destroy($id)
    {
        MembershipResponsibility::findOrFail($id)->delete();

        return redirect()->route('admin.guideline-responsibilities.index')->with('success', ui('Record deleted'));
    }

    private function done(Request $request)
    {
        if ($request->user()->can('membership-guidelines.view')) {
            return redirect()->route('admin.guideline-responsibilities.index')->with('success', ui('Changes saved successfully'));
        }

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }
}

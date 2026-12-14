<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NoticeCategory;
use Illuminate\Http\Request;

class NoticeCategoryController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
            'status' => 'nullable|in:active,inactive',
        ]);

        $search = $request->search;
        $status = $request->status;

        $query = NoticeCategory::withCount('notices');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name_bn', 'like', '%'.$search.'%')
                    ->orWhere('name_en', 'like', '%'.$search.'%')
                    ->orWhere('badge_bn', 'like', '%'.$search.'%')
                    ->orWhere('badge_en', 'like', '%'.$search.'%');
            });
        }

        if ($status == 'active') {
            $query->where('is_active', 1);
        } elseif ($status == 'inactive') {
            $query->where('is_active', 0);
        }

        $categories = $query->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(pagination_per_page())
            ->withQueryString();

        return view('admin.notice-categories.index', compact('categories', 'search', 'status'));
    }

    public function create()
    {
        $badgeClasses = NoticeCategory::BADGE_CLASSES;

        return view('admin.notice-categories.create', compact('badgeClasses'));
    }

    public function store(Request $request)
    {
        $badgeKeys = implode(',', array_keys(NoticeCategory::BADGE_CLASSES));

        $request->validate([
            'name_bn' => 'required|string|max:120',
            'name_en' => 'required|string|max:120',
            'badge_bn' => 'nullable|string|max:60',
            'badge_en' => 'nullable|string|max:60',
            'badge_class' => 'required|in:'.$badgeKeys,
            'icon' => ['nullable', 'string', 'max:80', 'regex:/\A(?:(?:solid|regular|brands):fa-[a-z0-9-]+|fa-(?:solid|regular|brands)\s+fa-[a-z0-9-]+)\z/'],
            'sort_order' => 'required|integer|min:0|max:100000',
            'is_active' => 'required|boolean',
        ]);

        $icon = $request->icon ?: 'fa-solid fa-layer-group';
        if (preg_match('/\A(solid|regular|brands):(fa-[a-z0-9-]+)\z/', $icon, $matches)) {
            $icon = 'fa-'.$matches[1].' '.$matches[2];
        }

        NoticeCategory::create([
            'name_bn' => $request->name_bn,
            'name_en' => $request->name_en,
            'badge_bn' => $request->badge_bn,
            'badge_en' => $request->badge_en,
            'badge_class' => $request->badge_class,
            'icon' => $icon,
            'sort_order' => $request->sort_order,
            'is_active' => $request->is_active,
        ]);

        if ($request->user()->can('notice-categories.view')) {
            return redirect()->route('admin.notice-categories.index')->with('success', ui('Changes saved successfully'));
        }

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }

    public function edit($id)
    {
        $category = NoticeCategory::findOrFail($id);
        $badgeClasses = NoticeCategory::BADGE_CLASSES;

        return view('admin.notice-categories.edit', compact('category', 'badgeClasses'));
    }

    public function update(Request $request, $id)
    {
        $badgeKeys = implode(',', array_keys(NoticeCategory::BADGE_CLASSES));

        $request->validate([
            'name_bn' => 'required|string|max:120',
            'name_en' => 'required|string|max:120',
            'badge_bn' => 'nullable|string|max:60',
            'badge_en' => 'nullable|string|max:60',
            'badge_class' => 'required|in:'.$badgeKeys,
            'icon' => ['nullable', 'string', 'max:80', 'regex:/\A(?:(?:solid|regular|brands):fa-[a-z0-9-]+|fa-(?:solid|regular|brands)\s+fa-[a-z0-9-]+)\z/'],
            'sort_order' => 'required|integer|min:0|max:100000',
            'is_active' => 'required|boolean',
        ]);

        $category = NoticeCategory::findOrFail($id);

        $icon = $request->icon ?: 'fa-solid fa-layer-group';
        if (preg_match('/\A(solid|regular|brands):(fa-[a-z0-9-]+)\z/', $icon, $matches)) {
            $icon = 'fa-'.$matches[1].' '.$matches[2];
        }

        $category->update([
            'name_bn' => $request->name_bn,
            'name_en' => $request->name_en,
            'badge_bn' => $request->badge_bn,
            'badge_en' => $request->badge_en,
            'badge_class' => $request->badge_class,
            'icon' => $icon,
            'sort_order' => $request->sort_order,
            'is_active' => $request->is_active,
        ]);

        if ($request->user()->can('notice-categories.view')) {
            return redirect()->route('admin.notice-categories.index')->with('success', ui('Changes saved successfully'));
        }

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }

    public function destroy($id)
    {
        $category = NoticeCategory::findOrFail($id);
        $category->delete();

        return redirect()->route('admin.notice-categories.index')->with('success', ui('Record deleted'));
    }
}

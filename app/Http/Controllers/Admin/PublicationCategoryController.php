<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PublicationCategory;
use Illuminate\Http\Request;

class PublicationCategoryController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
            'status' => 'nullable|in:active,inactive',
        ]);

        $search = $request->search;
        $status = $request->status;

        $query = PublicationCategory::withCount('publications');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name_bn', 'like', '%'.$search.'%')
                    ->orWhere('name_en', 'like', '%'.$search.'%');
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

        return view('admin.publication-categories.index', compact('categories', 'search', 'status'));
    }

    public function create()
    {
        $colorClasses = PublicationCategory::COLOR_CLASSES;

        return view('admin.publication-categories.create', compact('colorClasses'));
    }

    public function store(Request $request)
    {
        $colorKeys = implode(',', array_keys(PublicationCategory::COLOR_CLASSES));

        $request->validate([
            'name_bn' => 'required|string|max:120',
            'name_en' => 'required|string|max:120',
            'icon' => ['nullable', 'string', 'max:80', 'regex:/\A(?:(?:solid|regular|brands):fa-[a-z0-9-]+|fa-(?:solid|regular|brands)\s+fa-[a-z0-9-]+)\z/'],
            'color_class' => 'required|in:'.$colorKeys,
            'sort_order' => 'required|integer|min:0|max:100000',
            'is_active' => 'required|boolean',
        ]);

        $icon = $request->icon ?: 'fa-regular fa-newspaper';
        if (preg_match('/\A(solid|regular|brands):(fa-[a-z0-9-]+)\z/', $icon, $matches)) {
            $icon = 'fa-'.$matches[1].' '.$matches[2];
        }

        PublicationCategory::create([
            'name_bn' => $request->name_bn,
            'name_en' => $request->name_en,
            'icon' => $icon,
            'color_class' => $request->color_class,
            'sort_order' => $request->sort_order,
            'is_active' => $request->is_active,
        ]);

        if ($request->user()->can('publication-categories.view')) {
            return redirect()->route('admin.publication-categories.index')->with('success', ui('Changes saved successfully'));
        }

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }

    public function edit($id)
    {
        $category = PublicationCategory::findOrFail($id);
        $colorClasses = PublicationCategory::COLOR_CLASSES;

        return view('admin.publication-categories.edit', compact('category', 'colorClasses'));
    }

    public function update(Request $request, $id)
    {
        $colorKeys = implode(',', array_keys(PublicationCategory::COLOR_CLASSES));

        $request->validate([
            'name_bn' => 'required|string|max:120',
            'name_en' => 'required|string|max:120',
            'icon' => ['nullable', 'string', 'max:80', 'regex:/\A(?:(?:solid|regular|brands):fa-[a-z0-9-]+|fa-(?:solid|regular|brands)\s+fa-[a-z0-9-]+)\z/'],
            'color_class' => 'required|in:'.$colorKeys,
            'sort_order' => 'required|integer|min:0|max:100000',
            'is_active' => 'required|boolean',
        ]);

        $category = PublicationCategory::findOrFail($id);

        $icon = $request->icon ?: 'fa-regular fa-newspaper';
        if (preg_match('/\A(solid|regular|brands):(fa-[a-z0-9-]+)\z/', $icon, $matches)) {
            $icon = 'fa-'.$matches[1].' '.$matches[2];
        }

        $category->update([
            'name_bn' => $request->name_bn,
            'name_en' => $request->name_en,
            'icon' => $icon,
            'color_class' => $request->color_class,
            'sort_order' => $request->sort_order,
            'is_active' => $request->is_active,
        ]);

        if ($request->user()->can('publication-categories.view')) {
            return redirect()->route('admin.publication-categories.index')->with('success', ui('Changes saved successfully'));
        }

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }

    public function destroy($id)
    {
        $category = PublicationCategory::findOrFail($id);
        $category->delete();

        return redirect()->route('admin.publication-categories.index')->with('success', ui('Record deleted'));
    }
}

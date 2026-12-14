<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembershipGuideline;
use Illuminate\Http\Request;

class MembershipGuidelineController extends Controller
{
    public function index(Request $request)
    {
        $sectionKeys = implode(',', array_keys(MembershipGuideline::SECTIONS));

        $request->validate([
            'search' => 'nullable|string|max:100',
            'section' => 'nullable|in:'.$sectionKeys,
            'status' => 'nullable|in:active,inactive',
        ]);

        $search = $request->search;
        $section = $request->section;
        $status = $request->status;

        $query = MembershipGuideline::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title_bn', 'like', '%'.$search.'%')
                    ->orWhere('title_en', 'like', '%'.$search.'%')
                    ->orWhere('subtitle_bn', 'like', '%'.$search.'%')
                    ->orWhere('subtitle_en', 'like', '%'.$search.'%');
            });
        }

        if ($section) {
            $query->where('section', $section);
        }

        if ($status == 'active') {
            $query->where('is_active', 1);
        } elseif ($status == 'inactive') {
            $query->where('is_active', 0);
        }

        $guidelines = $query->orderBy('section')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(pagination_per_page())
            ->withQueryString();

        $sections = MembershipGuideline::SECTIONS;

        return view('admin.membership-guidelines.index', compact('guidelines', 'sections', 'search', 'section', 'status'));
    }

    public function create()
    {
        $sections = MembershipGuideline::SECTIONS;
        $colorClasses = MembershipGuideline::COLOR_CLASSES;

        return view('admin.membership-guidelines.create', compact('sections', 'colorClasses'));
    }

    public function store(Request $request)
    {
        $sectionKeys = implode(',', array_keys(MembershipGuideline::SECTIONS));
        $colorKeys = implode(',', array_keys(MembershipGuideline::COLOR_CLASSES));

        $request->validate([
            'section' => 'required|in:'.$sectionKeys,
            'title_bn' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'subtitle_bn' => 'nullable|string|max:1000',
            'subtitle_en' => 'nullable|string|max:1000',
            'description_bn' => 'nullable|string|max:50000',
            'description_en' => 'nullable|string|max:50000',
            'icon' => 'nullable|string|max:80',
            'color_class' => 'nullable|in:'.$colorKeys,
            'button_text_bn' => 'nullable|string|max:120',
            'button_text_en' => 'nullable|string|max:120',
            'link' => 'nullable|string|max:500',
            'sort_order' => 'required|integer|min:0|max:100000',
            'is_active' => 'required|boolean',
        ]);

        $icon = $request->icon ?: null;
        if ($icon && preg_match('/\A(solid|regular|brands):(fa-[a-z0-9-]+)\z/', $icon, $matches)) {
            $icon = 'fa-'.$matches[1].' '.$matches[2];
        }

        MembershipGuideline::create([
            'section' => $request->section,
            'title_bn' => $request->title_bn,
            'title_en' => $request->title_en,
            'subtitle_bn' => $request->subtitle_bn,
            'subtitle_en' => $request->subtitle_en,
            'description_bn' => $request->description_bn,
            'description_en' => $request->description_en,
            'icon' => $icon,
            'color_class' => $request->color_class ?: null,
            'button_text_bn' => $request->button_text_bn,
            'button_text_en' => $request->button_text_en,
            'link' => $request->link ?: null,
            'sort_order' => $request->sort_order,
            'is_active' => $request->is_active,
        ]);

        if ($request->user()->can('membership-guidelines.view')) {
            return redirect()->route('admin.membership-guidelines.index')->with('success', ui('Changes saved successfully'));
        }

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }

    public function edit($id)
    {
        $guideline = MembershipGuideline::findOrFail($id);
        $sections = MembershipGuideline::SECTIONS;
        $colorClasses = MembershipGuideline::COLOR_CLASSES;

        return view('admin.membership-guidelines.edit', compact('guideline', 'sections', 'colorClasses'));
    }

    public function update(Request $request, $id)
    {
        $sectionKeys = implode(',', array_keys(MembershipGuideline::SECTIONS));
        $colorKeys = implode(',', array_keys(MembershipGuideline::COLOR_CLASSES));

        $request->validate([
            'section' => 'required|in:'.$sectionKeys,
            'title_bn' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'subtitle_bn' => 'nullable|string|max:1000',
            'subtitle_en' => 'nullable|string|max:1000',
            'description_bn' => 'nullable|string|max:50000',
            'description_en' => 'nullable|string|max:50000',
            'icon' => 'nullable|string|max:80',
            'color_class' => 'nullable|in:'.$colorKeys,
            'button_text_bn' => 'nullable|string|max:120',
            'button_text_en' => 'nullable|string|max:120',
            'link' => 'nullable|string|max:500',
            'sort_order' => 'required|integer|min:0|max:100000',
            'is_active' => 'required|boolean',
        ]);

        $guideline = MembershipGuideline::findOrFail($id);

        $icon = $request->icon ?: null;
        if ($icon && preg_match('/\A(solid|regular|brands):(fa-[a-z0-9-]+)\z/', $icon, $matches)) {
            $icon = 'fa-'.$matches[1].' '.$matches[2];
        }

        $guideline->update([
            'section' => $request->section,
            'title_bn' => $request->title_bn,
            'title_en' => $request->title_en,
            'subtitle_bn' => $request->subtitle_bn,
            'subtitle_en' => $request->subtitle_en,
            'description_bn' => $request->description_bn,
            'description_en' => $request->description_en,
            'icon' => $icon,
            'color_class' => $request->color_class ?: null,
            'button_text_bn' => $request->button_text_bn,
            'button_text_en' => $request->button_text_en,
            'link' => $request->link ?: null,
            'sort_order' => $request->sort_order,
            'is_active' => $request->is_active,
        ]);

        if ($request->user()->can('membership-guidelines.view')) {
            return redirect()->route('admin.membership-guidelines.index')->with('success', ui('Changes saved successfully'));
        }

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }

    public function destroy($id)
    {
        $guideline = MembershipGuideline::findOrFail($id);
        $guideline->delete();

        return redirect()->route('admin.membership-guidelines.index')->with('success', ui('Record deleted'));
    }
}

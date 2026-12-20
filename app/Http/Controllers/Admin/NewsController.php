<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\UploadHelper;
use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
            'organization_id' => 'nullable|integer|exists:organizations,id',
            'status' => 'nullable|in:active,inactive',
        ]);

        $search = $request->search;
        $organizationId = $request->organization_id;
        $status = $request->status;

        $query = News::with('organization');

        // Search by title
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title_bn', 'like', '%'.$search.'%')
                    ->orWhere('title_en', 'like', '%'.$search.'%');
            });
        }

        if ($organizationId) {
            $query->where('organization_id', $organizationId);
        }

        // Filter by status
        if ($status == 'active') {
            $query->where('is_active', 1);
        } elseif ($status == 'inactive') {
            $query->where('is_active', 0);
        }

        $newsList = $query->orderByDesc('published_date')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(pagination_per_page())
            ->withQueryString();

        $organizations = Organization::withoutGlobalScope('user-access')
            ->where('status', 'active')
            ->orderBy('name_bn')
            ->get();

        return view('admin.news.index', compact('newsList', 'organizations', 'search', 'organizationId', 'status'));
    }

    public function create()
    {
        $organizations = Organization::withoutGlobalScope('user-access')
            ->where('status', 'active')
            ->orderBy('name_bn')
            ->get();

        return view('admin.news.create', compact('organizations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'organization_id' => 'nullable|integer|exists:organizations,id',
            'title_bn' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'subtitle_bn' => 'nullable|string|max:1000',
            'subtitle_en' => 'nullable|string|max:1000',
            'description_bn' => 'nullable|string|max:50000',
            'description_en' => 'nullable|string|max:50000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'published_date' => 'required|date_format:Y-m-d',
            'sort_order' => 'required|integer|min:0|max:100000',
            'is_active' => 'required|boolean',
        ]);

        $data = [
            'organization_id' => $request->organization_id ?: null,
            'title_bn' => $request->title_bn,
            'title_en' => $request->title_en,
            'subtitle_bn' => $request->subtitle_bn,
            'subtitle_en' => $request->subtitle_en,
            'description_bn' => $request->description_bn,
            'description_en' => $request->description_en,
            'published_date' => $request->published_date,
            'sort_order' => $request->sort_order,
            'is_active' => $request->is_active,
        ];

        // Image upload
        if ($request->hasFile('image')) {
            $data['image_path'] = UploadHelper::upload($request->file('image'), 'news/images');
        }

        News::create($data);

        if ($request->user()->can('news.view')) {
            return redirect()->route('admin.news.index')->with('success', ui('Changes saved successfully'));
        }

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }

    public function edit($id)
    {
        $news = News::findOrFail($id);
        $organizations = Organization::withoutGlobalScope('user-access')
            ->where('status', 'active')
            ->orderBy('name_bn')
            ->get();

        return view('admin.news.edit', compact('news', 'organizations'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'organization_id' => 'nullable|integer|exists:organizations,id',
            'title_bn' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'subtitle_bn' => 'nullable|string|max:1000',
            'subtitle_en' => 'nullable|string|max:1000',
            'description_bn' => 'nullable|string|max:50000',
            'description_en' => 'nullable|string|max:50000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'published_date' => 'required|date_format:Y-m-d',
            'sort_order' => 'required|integer|min:0|max:100000',
            'is_active' => 'required|boolean',
            'remove_image' => 'nullable|boolean',
        ]);

        $news = News::findOrFail($id);
        $oldImage = $news->image_path;
        $imageChanged = false;

        $data = [
            'organization_id' => $request->organization_id ?: null,
            'title_bn' => $request->title_bn,
            'title_en' => $request->title_en,
            'subtitle_bn' => $request->subtitle_bn,
            'subtitle_en' => $request->subtitle_en,
            'description_bn' => $request->description_bn,
            'description_en' => $request->description_en,
            'published_date' => $request->published_date,
            'sort_order' => $request->sort_order,
            'is_active' => $request->is_active,
        ];

        // Remove old image
        if ($request->boolean('remove_image')) {
            $data['image_path'] = null;
            $imageChanged = true;
        }

        // Upload new image
        if ($request->hasFile('image')) {
            $data['image_path'] = UploadHelper::upload($request->file('image'), 'news/images');
            $imageChanged = true;
        }

        $news->update($data);

        // Delete old image file from storage
        if ($imageChanged && $oldImage && str_starts_with($oldImage, 'uploads/news/')) {
            Storage::disk('uploads')->delete(substr($oldImage, 8));
        }

        if ($request->user()->can('news.view')) {
            return redirect()->route('admin.news.index')->with('success', ui('Changes saved successfully'));
        }

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }

    public function destroy($id)
    {
        $news = News::findOrFail($id);
        $oldImage = $news->image_path;

        $news->delete();

        // Delete image file from storage
        if ($oldImage && str_starts_with($oldImage, 'uploads/news/')) {
            Storage::disk('uploads')->delete(substr($oldImage, 8));
        }

        return redirect()->route('admin.news.index')->with('success', ui('Record deleted'));
    }
}

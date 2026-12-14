<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\UploadHelper;
use App\Http\Controllers\Controller;
use App\Models\Publication;
use App\Models\PublicationCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PublicationController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
            'publication_category_id' => 'nullable|integer|exists:publication_categories,id',
            'status' => 'nullable|in:active,inactive',
        ]);

        $search = $request->search;
        $categoryId = $request->publication_category_id;
        $status = $request->status;

        $query = Publication::with('category');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title_bn', 'like', '%'.$search.'%')
                    ->orWhere('title_en', 'like', '%'.$search.'%')
                    ->orWhere('subtitle_bn', 'like', '%'.$search.'%')
                    ->orWhere('subtitle_en', 'like', '%'.$search.'%')
                    ->orWhere('issue_info_bn', 'like', '%'.$search.'%')
                    ->orWhere('issue_info_en', 'like', '%'.$search.'%');
            });
        }

        if ($categoryId) {
            $query->where('publication_category_id', $categoryId);
        }

        if ($status == 'active') {
            $query->where('is_active', 1);
        } elseif ($status == 'inactive') {
            $query->where('is_active', 0);
        }

        $publications = $query->orderByDesc('is_featured')
            ->orderByDesc('published_date')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(pagination_per_page())
            ->withQueryString();

        $categories = PublicationCategory::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.publications.index', compact('publications', 'categories', 'search', 'categoryId', 'status'));
    }

    public function create()
    {
        $categories = PublicationCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.publications.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'publication_category_id' => 'required|integer|exists:publication_categories,id',
            'title_bn' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'subtitle_bn' => 'nullable|string|max:500',
            'subtitle_en' => 'nullable|string|max:500',
            'description_bn' => 'nullable|string|max:50000',
            'description_en' => 'nullable|string|max:50000',
            'issue_info_bn' => 'nullable|string|max:120',
            'issue_info_en' => 'nullable|string|max:120',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'file_size_label' => 'nullable|string|max:40',
            'published_date' => 'required|date_format:Y-m-d',
            'is_featured' => 'required|boolean',
            'sort_order' => 'required|integer|min:0|max:100000',
            'is_active' => 'required|boolean',
        ]);

        $data = [
            'publication_category_id' => $request->publication_category_id,
            'title_bn' => $request->title_bn,
            'title_en' => $request->title_en,
            'subtitle_bn' => $request->subtitle_bn,
            'subtitle_en' => $request->subtitle_en,
            'description_bn' => $request->description_bn,
            'description_en' => $request->description_en,
            'issue_info_bn' => $request->issue_info_bn,
            'issue_info_en' => $request->issue_info_en,
            'file_size_label' => $request->file_size_label,
            'published_date' => $request->published_date,
            'is_featured' => $request->is_featured,
            'sort_order' => $request->sort_order,
            'is_active' => $request->is_active,
        ];

        if ($request->hasFile('cover_image')) {
            $data['cover_image_path'] = UploadHelper::upload($request->file('cover_image'), 'publications/covers');
        }

        if ($request->hasFile('file')) {
            $uploadedFile = $request->file('file');
            if (! $request->filled('file_size_label')) {
                $bytes = (int) $uploadedFile->getSize();
                $data['file_size_label'] = $bytes >= 1048576
                    ? number_format($bytes / 1048576, 1).' MB'
                    : number_format(max(1, (int) round($bytes / 1024))).' KB';
            }
            $data['file_path'] = UploadHelper::upload($uploadedFile, 'publications/files');
        }

        Publication::create($data);

        if ($request->user()->can('publications.view')) {
            return redirect()->route('admin.publications.index')->with('success', ui('Changes saved successfully'));
        }

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }

    public function edit($id)
    {
        $publication = Publication::findOrFail($id);

        $categories = PublicationCategory::query()
            ->where(function ($q) use ($publication) {
                $q->where('is_active', true)
                    ->orWhere('id', $publication->publication_category_id);
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.publications.edit', compact('publication', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'publication_category_id' => 'required|integer|exists:publication_categories,id',
            'title_bn' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'subtitle_bn' => 'nullable|string|max:500',
            'subtitle_en' => 'nullable|string|max:500',
            'description_bn' => 'nullable|string|max:50000',
            'description_en' => 'nullable|string|max:50000',
            'issue_info_bn' => 'nullable|string|max:120',
            'issue_info_en' => 'nullable|string|max:120',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'file_size_label' => 'nullable|string|max:40',
            'published_date' => 'required|date_format:Y-m-d',
            'is_featured' => 'required|boolean',
            'sort_order' => 'required|integer|min:0|max:100000',
            'is_active' => 'required|boolean',
            'remove_cover_image' => 'nullable|boolean',
            'remove_file' => 'nullable|boolean',
        ]);

        $publication = Publication::findOrFail($id);
        $oldCover = $publication->cover_image_path;
        $coverChanged = false;
        $oldFile = $publication->file_path;
        $fileChanged = false;

        $data = [
            'publication_category_id' => $request->publication_category_id,
            'title_bn' => $request->title_bn,
            'title_en' => $request->title_en,
            'subtitle_bn' => $request->subtitle_bn,
            'subtitle_en' => $request->subtitle_en,
            'description_bn' => $request->description_bn,
            'description_en' => $request->description_en,
            'issue_info_bn' => $request->issue_info_bn,
            'issue_info_en' => $request->issue_info_en,
            'file_size_label' => $request->file_size_label,
            'published_date' => $request->published_date,
            'is_featured' => $request->is_featured,
            'sort_order' => $request->sort_order,
            'is_active' => $request->is_active,
        ];

        if ($request->boolean('remove_cover_image')) {
            $data['cover_image_path'] = null;
            $coverChanged = true;
        }

        if ($request->hasFile('cover_image')) {
            $data['cover_image_path'] = UploadHelper::upload($request->file('cover_image'), 'publications/covers');
            $coverChanged = true;
        }

        if ($request->boolean('remove_file')) {
            $data['file_path'] = null;
            $fileChanged = true;
        }

        if ($request->hasFile('file')) {
            $uploadedFile = $request->file('file');
            if (! $request->filled('file_size_label')) {
                $bytes = (int) $uploadedFile->getSize();
                $data['file_size_label'] = $bytes >= 1048576
                    ? number_format($bytes / 1048576, 1).' MB'
                    : number_format(max(1, (int) round($bytes / 1024))).' KB';
            }
            $data['file_path'] = UploadHelper::upload($uploadedFile, 'publications/files');
            $fileChanged = true;
        }

        $publication->update($data);

        if ($coverChanged && $oldCover && str_starts_with($oldCover, 'uploads/publications/')) {
            Storage::disk('uploads')->delete(substr($oldCover, 8));
        }

        if ($fileChanged && $oldFile && str_starts_with($oldFile, 'uploads/publications/')) {
            Storage::disk('uploads')->delete(substr($oldFile, 8));
        }

        if ($request->user()->can('publications.view')) {
            return redirect()->route('admin.publications.index')->with('success', ui('Changes saved successfully'));
        }

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }

    public function destroy($id)
    {
        $publication = Publication::findOrFail($id);
        $oldCover = $publication->cover_image_path;
        $oldFile = $publication->file_path;

        $publication->delete();

        if ($oldCover && str_starts_with($oldCover, 'uploads/publications/')) {
            Storage::disk('uploads')->delete(substr($oldCover, 8));
        }

        if ($oldFile && str_starts_with($oldFile, 'uploads/publications/')) {
            Storage::disk('uploads')->delete(substr($oldFile, 8));
        }

        return redirect()->route('admin.publications.index')->with('success', ui('Record deleted'));
    }
}

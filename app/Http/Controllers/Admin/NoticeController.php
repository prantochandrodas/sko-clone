<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\UploadHelper;
use App\Http\Controllers\Controller;
use App\Models\Notice;
use App\Models\NoticeCategory;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NoticeController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
            'notice_category_id' => 'nullable|integer|exists:notice_categories,id',
            'status' => 'nullable|in:active,inactive',
        ]);

        $search = $request->search;
        $categoryId = $request->notice_category_id;
        $status = $request->status;

        $query = Notice::with(['category', 'organization']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title_bn', 'like', '%' . $search . '%')
                    ->orWhere('title_en', 'like', '%' . $search . '%')
                    ->orWhere('circular_no', 'like', '%' . $search . '%');
            });
        }

        if ($categoryId) {
            $query->where('notice_category_id', $categoryId);
        }

        if ($status == 'active') {
            $query->where('is_active', 1);
        } elseif ($status == 'inactive') {
            $query->where('is_active', 0);
        }

        $notices = $query->orderByDesc('published_date')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(pagination_per_page())
            ->withQueryString();

        $categories = NoticeCategory::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.notices.index', compact('notices', 'categories', 'search', 'categoryId', 'status'));
    }

    public function create()
    {
        $categories = NoticeCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $organizations = Organization::withoutGlobalScope('user-access')
            ->where('status', 'active')
            ->orderBy('name_bn')
            ->get();

        return view('admin.notices.create', compact('categories', 'organizations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'notice_category_id' => 'required|integer|exists:notice_categories,id',
            'organization_id' => 'nullable|integer|exists:organizations,id',
            'title_bn' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'circular_no' => 'required|string|max:120',
            'description_bn' => 'nullable|string|max:50000',
            'description_en' => 'nullable|string|max:50000',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'published_date' => 'required|date_format:Y-m-d',
            'is_important' => 'required|boolean',
            'is_new' => 'required|boolean',
            'sort_order' => 'required|integer|min:0|max:100000',
            'is_active' => 'required|boolean',
        ]);

        $data = [
            'notice_category_id' => $request->notice_category_id,
            'organization_id' => $request->organization_id ?: null,
            'title_bn' => $request->title_bn,
            'title_en' => $request->title_en,
            'circular_no' => $request->circular_no,
            'description_bn' => $request->description_bn,
            'description_en' => $request->description_en,
            'published_date' => $request->published_date,
            'is_important' => $request->is_important,
            'is_new' => $request->is_new,
            'sort_order' => $request->sort_order,
            'is_active' => $request->is_active,
        ];

        if ($request->hasFile('file')) {
            $data['file_path'] = UploadHelper::upload($request->file('file'), 'notices/files');
        }

        Notice::create($data);

        if ($request->user()->can('notices.view')) {
            return redirect()->route('admin.notices.index')->with('success', ui('Changes saved successfully'));
        }

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }

    public function edit($id)
    {
        $notice = Notice::findOrFail($id);

        $categories = NoticeCategory::query()
            ->where(function ($q) use ($notice) {
                $q->where('is_active', true)
                    ->orWhere('id', $notice->notice_category_id);
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $organizations = Organization::withoutGlobalScope('user-access')
            ->where(function ($q) use ($notice) {
                $q->where('status', 'active')
                    ->orWhere('id', $notice->organization_id);
            })
            ->orderBy('name_bn')
            ->get();

        return view('admin.notices.edit', compact('notice', 'categories', 'organizations'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'notice_category_id' => 'required|integer|exists:notice_categories,id',
            'organization_id' => 'nullable|integer|exists:organizations,id',
            'title_bn' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'circular_no' => 'required|string|max:120',
            'description_bn' => 'nullable|string|max:50000',
            'description_en' => 'nullable|string|max:50000',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'published_date' => 'required|date_format:Y-m-d',
            'is_important' => 'required|boolean',
            'is_new' => 'required|boolean',
            'sort_order' => 'required|integer|min:0|max:100000',
            'is_active' => 'required|boolean',
            'remove_file' => 'nullable|boolean',
        ]);

        $notice = Notice::findOrFail($id);
        $oldFile = $notice->file_path;
        $fileChanged = false;

        $data = [
            'notice_category_id' => $request->notice_category_id,
            'organization_id' => $request->organization_id ?: null,
            'title_bn' => $request->title_bn,
            'title_en' => $request->title_en,
            'circular_no' => $request->circular_no,
            'description_bn' => $request->description_bn,
            'description_en' => $request->description_en,
            'published_date' => $request->published_date,
            'is_important' => $request->is_important,
            'is_new' => $request->is_new,
            'sort_order' => $request->sort_order,
            'is_active' => $request->is_active,
        ];

        if ($request->boolean('remove_file')) {
            $data['file_path'] = null;
            $fileChanged = true;
        }

        if ($request->hasFile('file')) {
            $data['file_path'] = UploadHelper::upload($request->file('file'), 'notices/files');
            $fileChanged = true;
        }

        $notice->update($data);

        if ($fileChanged && $oldFile && str_starts_with($oldFile, 'uploads/notices/')) {
            Storage::disk('uploads')->delete(substr($oldFile, 8));
        }

        if ($request->user()->can('notices.view')) {
            return redirect()->route('admin.notices.index')->with('success', ui('Changes saved successfully'));
        }

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }

    public function destroy($id)
    {
        $notice = Notice::findOrFail($id);
        $oldFile = $notice->file_path;

        $notice->delete();

        if ($oldFile && str_starts_with($oldFile, 'uploads/notices/')) {
            Storage::disk('uploads')->delete(substr($oldFile, 8));
        }

        return redirect()->route('admin.notices.index')->with('success', ui('Record deleted'));
    }
}

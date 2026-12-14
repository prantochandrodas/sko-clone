<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\UploadHelper;
use App\Http\Controllers\Controller;
use App\Models\VerifyMemberBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VerifyMemberBannerController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
            'status' => 'nullable|in:active,inactive',
        ]);

        $search = $request->search;
        $status = $request->status;

        $query = VerifyMemberBanner::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title_bn', 'like', '%' . $search . '%')
                    ->orWhere('title_en', 'like', '%' . $search . '%');
            });
        }

        if ($status === 'active') {
            $query->where('is_active', 1);
        } elseif ($status === 'inactive') {
            $query->where('is_active', 0);
        }

        $banners = $query->orderByDesc('id')
            ->paginate(pagination_per_page())
            ->withQueryString();

        return view('admin.verify_member_banners.index', compact('banners', 'search', 'status'));
    }

    public function create()
    {
        return view('admin.verify_member_banners.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title_bn' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'subtitle_bn' => 'nullable|string|max:1000',
            'subtitle_en' => 'nullable|string|max:1000',
            'banner_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'is_active' => 'required|boolean',
        ]);

        $data = [
            'title_bn' => $validated['title_bn'],
            'title_en' => $validated['title_en'],
            'subtitle_bn' => $validated['subtitle_bn'] ?? null,
            'subtitle_en' => $validated['subtitle_en'] ?? null,
            'is_active' => $validated['is_active'],
        ];

        if ($request->hasFile('banner_image')) {
            $data['banner_image'] = UploadHelper::upload($request->file('banner_image'), 'verify-member-banners/images');
        }

        VerifyMemberBanner::create($data);

        if ($request->user()->can('verify_member_banners.view')) {
            return redirect()->route('admin.verify-member-banners.index')
                ->with('success', ui('Changes saved successfully'));
        }

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }

    public function edit($id)
    {
        $banner = VerifyMemberBanner::findOrFail($id);

        return view('admin.verify_member_banners.edit', compact('banner'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title_bn' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'subtitle_bn' => 'nullable|string|max:1000',
            'subtitle_en' => 'nullable|string|max:1000',
            'banner_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'is_active' => 'required|boolean',
            'remove_image' => 'nullable|boolean',
        ]);

        $banner = VerifyMemberBanner::findOrFail($id);
        $oldImage = $banner->banner_image;
        $imageChanged = false;

        $data = [
            'title_bn' => $validated['title_bn'],
            'title_en' => $validated['title_en'],
            'subtitle_bn' => $validated['subtitle_bn'] ?? null,
            'subtitle_en' => $validated['subtitle_en'] ?? null,
            'is_active' => $validated['is_active'],
        ];

        if ($request->boolean('remove_image')) {
            $data['banner_image'] = null;
            $imageChanged = true;
        }

        if ($request->hasFile('banner_image')) {
            $data['banner_image'] = UploadHelper::upload($request->file('banner_image'), 'verify-member-banners/images');
            $imageChanged = true;
        }

        $banner->update($data);

        if ($imageChanged && $oldImage && str_starts_with($oldImage, 'uploads/verify-member-banners/')) {
            Storage::disk('uploads')->delete(substr($oldImage, 8));
        }

        if ($request->user()->can('verify_member_banners.view')) {
            return redirect()->route('admin.verify-member-banners.index')
                ->with('success', ui('Changes saved successfully'));
        }

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }

    public function destroy($id)
    {
        $banner = VerifyMemberBanner::findOrFail($id);
        $oldImage = $banner->banner_image;

        $banner->delete();

        if ($oldImage && str_starts_with($oldImage, 'uploads/verify-member-banners/')) {
            Storage::disk('uploads')->delete(substr($oldImage, 8));
        }

        return redirect()->route('admin.verify-member-banners.index')
            ->with('success', ui('Record deleted'));
    }
}

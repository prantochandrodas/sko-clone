<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\UploadHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveWebsiteItemRequest;
use App\Models\Organization;
use App\Models\WebsiteItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class WebsiteItemController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->validate(['type' => ['nullable', Rule::in(array_keys(WebsiteItem::TYPES))]])['type'] ?? array_key_first(WebsiteItem::viewableTypes()) ?? 'banner';
        $this->authorizeType($type);
        $items = WebsiteItem::where('type', $type)->orderBy('sort_order')->orderBy('id')->paginate(pagination_per_page())->withQueryString();

        return view('admin.website.index', compact('items', 'type'));
    }

    public function create(Request $request): View
    {
        $type = $request->validate(['type' => ['nullable', Rule::in(array_keys(WebsiteItem::TYPES))]])['type'] ?? array_key_first(WebsiteItem::viewableTypes()) ?? 'banner';
        $this->authorizeType($type);

        return view('admin.website.form', [
            'item' => new WebsiteItem(['type' => $type, 'is_active' => true, 'sort_order' => 0]),
            'organizations' => $this->organizationsFor($type),
        ]);
    }

    public function edit(WebsiteItem $websiteItem): View
    {
        $this->authorizeType($websiteItem->type);

        return view('admin.website.form', [
            'item' => $websiteItem,
            'organizations' => $this->organizationsFor($websiteItem->type),
        ]);
    }

    public function store(SaveWebsiteItemRequest $request): RedirectResponse
    {
        return $this->save($request, new WebsiteItem);
    }

    public function update(SaveWebsiteItemRequest $request, WebsiteItem $websiteItem): RedirectResponse
    {
        return $this->save($request, $websiteItem);
    }

    private function save(SaveWebsiteItemRequest $request, WebsiteItem $item): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'document']);
        if (($data['type'] ?? $item->type) === 'leader' && is_array($data['settings'] ?? null)) {
            $orgId = ! empty($data['settings']['organization_id']) ? (int) $data['settings']['organization_id'] : null;
            $data['settings']['organization_id'] = $orgId;
            if ($orgId !== null) {
                $organization = Organization::withoutGlobalScope('user-access')->find($orgId);
                if ($organization) {
                    $data['settings']['organization_bn'] = ($data['settings']['organization_bn'] ?? '') !== ''
                        ? $data['settings']['organization_bn']
                        : $organization->name_bn;
                    $data['settings']['organization_en'] = ($data['settings']['organization_en'] ?? '') !== ''
                        ? $data['settings']['organization_en']
                        : $organization->name_en;
                }
            }
        }
        $oldImage = $item->image_path;
        $newImage = null;
        $newDocument = null;
        $oldLink = $item->link;
        try {
            if ($request->hasFile('image')) {
                $newImage = UploadHelper::upload($request->file('image'), 'website/banners');
                $data['image_path'] = $newImage;
            }
            if ($request->hasFile('document')) {
                $newDocument = '/'.UploadHelper::upload($request->file('document'), 'website/documents');
                $data['link'] = $newDocument;
            }
            $item->fill($data)->save();
        } catch (Throwable $exception) {
            $this->deleteUpload($newImage);
            $this->deleteDocument($newDocument);
            throw $exception;
        }
        if ($newImage) {
            $this->deleteUpload($oldImage);
        }

        if ($oldLink !== $item->link) {
            $this->deleteDocument($oldLink);
        }

        return to_route('admin.website-items.index', ['type' => $item->type])->with('success', ui('Changes saved successfully'));
    }

    public function destroy(WebsiteItem $websiteItem): RedirectResponse
    {
        $this->authorizeType($websiteItem->type);
        $type = $websiteItem->type;
        $image = $websiteItem->image_path;
        $document = $websiteItem->link;
        $websiteItem->delete();
        $this->deleteDocument($document);
        $this->deleteUpload($image);

        return to_route('admin.website-items.index', ['type' => $type])->with('success', ui('Record deleted'));
    }

    private function authorizeType(string $type): void
    {
        abort_unless(request()->user()?->can(WebsiteItem::viewPermission($type)), 403);
    }

    private function organizationsFor(string $type): Collection
    {
        if ($type !== 'leader') {
            return collect();
        }

        return Organization::withoutGlobalScope('user-access')
            ->where('status', 'active')
            ->orderBy(app()->getLocale() === 'en' ? 'name_en' : 'name_bn')
            ->orderBy('id')
            ->get();
    }

    private function deleteDocument(?string $link): void
    {
        if ($link && preg_match('~\A/uploads/website/documents/[a-zA-Z0-9_-]+\.pdf\z~i', $link)) {
            Storage::disk('uploads')->delete(substr($link, 9));
        }
    }

    private function deleteUpload(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/website/banners/')) {
            Storage::disk('uploads')->delete(substr($path, 8));
        }
    }
}

<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\WebsiteItem;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WebsiteContentController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->route('content_type') ?? 'event';
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'organization' => ['nullable', 'string', 'max:100'],
        ]);

        $search = trim((string) ($validated['search'] ?? ''));
        $organizationSlug = $type === 'leader' && isset($validated['organization'])
            ? $validated['organization']
            : null;

        $organizations = $type === 'leader'
            ? Organization::withoutGlobalScope('user-access')
                ->where('status', 'active')
                ->where('show_on_website', true)
                ->orderBy(app()->getLocale() === 'en' ? 'name_en' : 'name_bn')
                ->orderBy('id')
                ->get()
            : collect();

        $activeOrganization = $organizationSlug !== null
            ? $organizations->firstWhere('slug', $organizationSlug)
            : null;

        abort_if($organizationSlug !== null && $activeOrganization === null, 404);

        $items = WebsiteItem::where('type', $type)
            ->where('is_active', true)
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->where('title_bn', 'like', '%'.$search.'%')
                ->orWhere('title_en', 'like', '%'.$search.'%')
                ->orWhere('subtitle_bn', 'like', '%'.$search.'%')
                ->orWhere('subtitle_en', 'like', '%'.$search.'%')))
            ->when($type === 'leader' && $activeOrganization !== null, function ($query) use ($activeOrganization, $organizationSlug): void {
                $query->where(function ($organizationQuery) use ($activeOrganization, $organizationSlug): void {
                    $organizationQuery->where('settings->organization_slug', $organizationSlug)
                        ->orWhere('settings->organization_id', $activeOrganization->id)
                        ->orWhere('settings->organization_id', (string) $activeOrganization->id);
                });
            })
            ->when($type === 'event', fn ($query) => $query->orderByDesc('settings->date'))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(pagination_per_page())
            ->withQueryString();

        return view('frontend.website-content.index', compact(
            'items',
            'type',
            'search',
            'organizations',
            'organizationSlug',
            'activeOrganization',
        ));
    }

    public function show(Request $request, WebsiteItem $websiteItem): View
    {
        $type = $request->route('content_type') ?? 'event';
        abort_unless($websiteItem->type === $type && $websiteItem->is_active, 404);

        return view('frontend.website-content.show', ['item' => $websiteItem, 'type' => $type]);
    }
}

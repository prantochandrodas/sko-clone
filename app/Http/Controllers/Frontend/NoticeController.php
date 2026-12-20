<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Notice;
use App\Models\NoticeBanner;
use App\Models\NoticeCategory;
use App\Models\Organization;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NoticeController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'integer', 'exists:notice_categories,id'],
            'organization' => ['nullable', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'status' => ['nullable', 'in:important,new,regular'],
        ]);

        $search = trim((string) ($validated['search'] ?? ''));
        $categoryId = isset($validated['category']) ? (int) $validated['category'] : null;
        $activeOrganization = isset($validated['organization'])
            ? Organization::withoutGlobalScope('user-access')
                ->where('slug', $validated['organization'])
                ->where('status', 'active')
                ->where('show_on_website', true)
                ->firstOrFail()
            : null;
        $organizationId = $activeOrganization?->id;
        $year = isset($validated['year']) ? (int) $validated['year'] : null;
        $status = $validated['status'] ?? '';

        $categories = NoticeCategory::query()
            ->where('is_active', true)
            ->withCount(['notices' => fn ($query) => $query->published()])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $totalNoticesCount = Notice::published()->count();

        $organizations = Organization::withoutGlobalScope('user-access')
            ->where('status', 'active')
            ->orderBy('name_bn')
            ->get();

        $years = Notice::published()
            ->select('published_date')
            ->orderByDesc('published_date')
            ->pluck('published_date')
            ->filter()
            ->map(fn ($date): int => (int) $date->format('Y'))
            ->unique()
            ->values();

        $notices = Notice::published()
            ->with(['category', 'organization'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('title_bn', 'like', '%'.$search.'%')
                        ->orWhere('title_en', 'like', '%'.$search.'%')
                        ->orWhere('circular_no', 'like', '%'.$search.'%');
                });
            })
            ->when($categoryId !== null, fn ($query) => $query->where('notice_category_id', $categoryId))
            ->when($organizationId !== null, fn ($query) => $query->where('organization_id', $organizationId))
            ->when($year !== null, fn ($query) => $query->whereBetween('published_date', [$year.'-01-01', $year.'-12-31']))
            ->when($status === 'important', fn ($query) => $query->where('is_important', true))
            ->when($status === 'new', fn ($query) => $query->where('is_new', true))
            ->when($status === 'regular', fn ($query) => $query->where('is_important', false)->where('is_new', false))
            ->orderByDesc('published_date')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(pagination_per_page())
            ->withQueryString();

        $importantNotice = Notice::published()
            ->where('is_important', true)
            ->orderByDesc('published_date')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->first();

        $recentNotices = Notice::published()
            ->orderByDesc('published_date')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $noticeBanner = NoticeBanner::where('is_active', true)
            ->latest('id')
            ->first();

        return view('frontend.notices', compact(
            'categories',
            'totalNoticesCount',
            'organizations',
            'years',
            'notices',
            'importantNotice',
            'recentNotices',
            'search',
            'categoryId',
            'organizationId',
            'activeOrganization',
            'year',
            'status',
            'noticeBanner',
        ));
    }

    public function show(Notice $notice): View
    {
        abort_unless($notice->is_active && $notice->published_date && $notice->published_date->lte(today()), 404);

        $notice->load(['category', 'organization']);

        return view('frontend.notices.show', compact('notice'));
    }
}

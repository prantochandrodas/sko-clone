<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\WebsiteItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EducationalResourceController extends Controller
{
    public function __invoke(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', Rule::in(array_keys(WebsiteItem::RESOURCE_CATEGORIES))],
            'level' => ['nullable', 'string', Rule::in(array_keys(WebsiteItem::RESOURCE_LEVELS))],
        ]);

        $search = trim((string) ($filters['search'] ?? ''));
        $selectedCategory = (string) ($filters['category'] ?? '');
        $selectedLevel = (string) ($filters['level'] ?? '');

        $sections = WebsiteItem::where('type', 'edu-resources')
            ->where('is_active', true)
            ->whereIn('settings->group', ['hero', 'category', 'quick-link', 'document', 'stat'])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->groupBy('settings.group');

        $allCategories = $sections->get('category', collect());
        $categories = $search === ''
            ? $allCategories
            : $allCategories->filter(function (WebsiteItem $category) use ($search): bool {
                $needle = mb_strtolower($search);

                return str_contains(mb_strtolower($category->title_bn.' '.$category->title_en.' '.$category->subtitle_bn.' '.$category->subtitle_en), $needle);
            })->values();

        $resources = WebsiteItem::where('type', 'edu-resources')
            ->where('is_active', true)
            ->where('settings->group', 'resource')
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query->where('title_bn', 'like', '%'.$search.'%')
                ->orWhere('title_en', 'like', '%'.$search.'%')
                ->orWhere('subtitle_bn', 'like', '%'.$search.'%')
                ->orWhere('subtitle_en', 'like', '%'.$search.'%')
                ->orWhere('link', 'like', '%'.$search.'%')))
            ->when($selectedCategory !== '', fn ($query) => $query->whereJsonContains('settings->categories', $selectedCategory))
            ->when($selectedLevel !== '', fn ($query) => $query->whereJsonContains('settings->levels', $selectedLevel))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(pagination_per_page())
            ->withQueryString();

        $categoryLabels = $allCategories->isNotEmpty()
            ? $allCategories->mapWithKeys(fn (WebsiteItem $item): array => [($item->settings['category'] ?? '') => $item->localized('title')])->filter()->all()
            : collect(WebsiteItem::RESOURCE_CATEGORIES)->map(fn (string $label): string => ui($label))->all();

        return view('frontend.educational-resources', [
            'hero' => $sections->get('hero', collect())->first(),
            'resources' => $resources,
            'categories' => $categories,
            'categoryLabels' => $categoryLabels,
            'levelLabels' => collect(WebsiteItem::RESOURCE_LEVELS)->map(fn (string $label): string => ui($label))->all(),
            'quickLinks' => $sections->get('quick-link', collect()),
            'documents' => $sections->get('document', collect()),
            'stats' => $sections->get('stat', collect()),
            'search' => $search,
            'selectedCategory' => $selectedCategory,
            'selectedLevel' => $selectedLevel,
        ]);
    }

    public function more(Request $request): JsonResponse
    {
        $data = $request->validate(['offset' => ['required', 'integer', 'min:0']]);
        $limit = 10;
        $offset = (int) $data['offset'];

        $items = WebsiteItem::educationalResources()->skip($offset)->take($limit + 1)->get();
        $hasMore = $items->count() > $limit;
        $items = $items->take($limit);

        return response()->json([
            'html' => $items->map(fn (WebsiteItem $resource): string => view('partials.sko.edu-resource-card', ['resource' => $resource])->render())->implode(''),
            'next_offset' => $offset + $items->count(),
            'has_more' => $hasMore,
        ]);
    }
}

<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use App\Models\PublicationBanner;
use App\Models\PublicationCategory;
use App\Models\PublicationSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class PublicationController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'integer', 'exists:publication_categories,id'],
            'all' => ['nullable', 'boolean'],
        ]);

        $search = trim((string) ($validated['search'] ?? ''));
        $categoryId = isset($validated['category']) ? (int) $validated['category'] : null;
        $showAll = (bool) ($validated['all'] ?? false);
        $isFiltered = $search !== '' || $categoryId !== null || $showAll;

        $categories = PublicationCategory::query()
            ->where('is_active', true)
            ->withCount(['publications' => fn($query) => $query->published()])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $typeBoxes = $categories->take(6);

        $filteredQuery = Publication::published()
            ->with('category')
            ->when($categoryId !== null, fn($query) => $query->where('publication_category_id', $categoryId))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('title_bn', 'like', '%' . $search . '%')
                        ->orWhere('title_en', 'like', '%' . $search . '%')
                        ->orWhere('subtitle_bn', 'like', '%' . $search . '%')
                        ->orWhere('subtitle_en', 'like', '%' . $search . '%')
                        ->orWhere('issue_info_bn', 'like', '%' . $search . '%')
                        ->orWhere('issue_info_en', 'like', '%' . $search . '%');
                });
            });

        $featuredPublication = (clone $filteredQuery)
            ->orderByDesc('is_featured')
            ->orderByDesc('published_date')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->first();

        $recentPublications = Publication::published()
            ->with('category')
            ->orderByDesc('published_date')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        $archivedPublications = $isFiltered
            ? $filteredQuery
            ->orderByDesc('published_date')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(pagination_per_page())
            ->withQueryString()
            : null;

        $topDownloads = Publication::published()
            ->with('category')
            ->orderByDesc('download_count')
            ->orderByDesc('published_date')
            ->limit(3)
            ->get();
        $publicationBanner = PublicationBanner::query()
            ->where('is_active', true)
            ->latest('id')
            ->first();
        return view('frontend.publications', compact(
            'categories',
            'typeBoxes',
            'featuredPublication',
            'recentPublications',
            'archivedPublications',
            'topDownloads',
            'search',
            'categoryId',
            'showAll',
            'isFiltered',
            'publicationBanner'
        ));
    }

    public function show(Publication $publication): View
    {
        abort_unless($publication->is_active && $publication->published_date && $publication->published_date->lte(today()), 404);

        $publication->load('category');

        return view('frontend.publications.show', compact('publication'));
    }

    public function download(Publication $publication): Response|RedirectResponse
    {
        abort_unless($publication->is_active && $publication->published_date && $publication->published_date->lte(today()), 404);

        if (! $publication->file_path) {
            return redirect()->route('frontend.publications.show', $publication);
        }

        $publication->increment('download_count');

        if (str_starts_with($publication->file_path, 'uploads/')) {
            $diskPath = substr($publication->file_path, 8);
            if (Storage::disk('uploads')->exists($diskPath)) {
                return Storage::disk('uploads')->download($diskPath, basename($publication->file_path));
            }
        }

        $publicPath = public_path($publication->file_path);
        if (is_file($publicPath)) {
            return response()->download($publicPath);
        }

        return redirect()->route('frontend.publications.show', $publication);
    }

    public function subscribe(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        PublicationSubscriber::query()->updateOrCreate(
            ['email' => strtolower($validated['email'])],
            ['is_active' => true],
        );

        return redirect()->back()->with('success', ui('Subscribed to publication updates'));
    }
}

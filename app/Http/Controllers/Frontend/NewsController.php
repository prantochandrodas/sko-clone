<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ])['search'] ?? '';

        $items = News::published()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('title_bn', 'like', '%'.$search.'%')
                        ->orWhere('title_en', 'like', '%'.$search.'%');
                });
            })
            ->orderByDesc('published_date')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(pagination_per_page())
            ->withQueryString();

        return view('frontend.news.index', compact('items', 'search'));
    }

    public function show(News $news): View
    {
        abort_unless($news->is_active && $news->published_date && $news->published_date->lte(today()), 404);

        return view('frontend.news.show', ['item' => $news]);
    }
}

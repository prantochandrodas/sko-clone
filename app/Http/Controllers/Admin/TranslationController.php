<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Translations;
use App\Http\Controllers\Controller;
use App\Models\Translation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TranslationController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $translations = Translation::query()->when($search !== '', fn ($query) => $query->where(fn ($query) => $query->where('keyword', 'like', '%'.$search.'%')->orWhere('bn', 'like', '%'.$search.'%')->orWhere('en', 'like', '%'.$search.'%')))
            ->orderBy('group')->orderBy('keyword')->paginate(pagination_per_page())->withQueryString();

        return view('admin.translations.index', compact('translations', 'search'));
    }

    public function update(Request $request, Translation $translation): RedirectResponse
    {
        $translation->update($request->validate(['bn' => ['required', 'string', 'max:10000'], 'en' => ['required', 'string', 'max:10000']]));
        app(Translations::class)->forget();

        return back()->with('success', ui('Changes saved successfully'));
    }

    public function locale(Request $request): RedirectResponse
    {
        $validated = $request->validate(['locale' => ['required', Rule::in(['bn', 'en'])]]);
        $request->session()->put('locale', $validated['locale']);

        return back();
    }
}

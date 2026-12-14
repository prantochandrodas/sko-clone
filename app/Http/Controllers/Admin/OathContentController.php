<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OathContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OathContentController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'group' => ['nullable', 'string', 'max:80'],
            'status' => ['nullable', 'in:active,inactive'],
        ]);

        $query = OathContent::query();
        $search = $validated['search'] ?? '';

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('content_key', 'like', '%'.$search.'%')
                    ->orWhere('content_bn', 'like', '%'.$search.'%')
                    ->orWhere('content_en', 'like', '%'.$search.'%');
            });
        }

        if (! empty($validated['group'])) {
            $query->where('group_name', $validated['group']);
        }

        if (($validated['status'] ?? '') === 'active') {
            $query->where('is_active', true);
        } elseif (($validated['status'] ?? '') === 'inactive') {
            $query->where('is_active', false);
        }

        $items = $query->orderBy('group_name')->orderBy('sort_order')->orderBy('id')
            ->paginate(pagination_per_page())->withQueryString();
        $groups = OathContent::query()->select('group_name')->distinct()->orderBy('group_name')->pluck('group_name');
        $group = $validated['group'] ?? '';
        $status = $validated['status'] ?? '';

        return view('admin.oath-contents.index', compact('items', 'groups', 'search', 'group', 'status'));
    }

    public function create(): View
    {
        return view('admin.oath-contents.form', ['item' => new OathContent(['is_active' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        OathContent::create($this->validatedData($request));

        return to_route('admin.oath-contents.index')->with('success', ui('Changes saved successfully'));
    }

    public function edit(OathContent $oathContent): View
    {
        return view('admin.oath-contents.form', ['item' => $oathContent]);
    }

    public function update(Request $request, OathContent $oathContent): RedirectResponse
    {
        $oathContent->update($this->validatedData($request));

        return to_route('admin.oath-contents.index')->with('success', ui('Changes saved successfully'));
    }

    public function destroy(OathContent $oathContent): RedirectResponse
    {
        $oathContent->delete();

        return to_route('admin.oath-contents.index')->with('success', ui('Record deleted'));
    }

    /** @return array{content_key: string, group_name: string, content_bn: string, content_en: ?string, sort_order: int, is_active: bool} */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'content_key' => ['required', 'string', 'max:100', 'regex:/\A[a-z0-9._-]+\z/', 'unique:oath_contents,content_key,'.$request->route('oath_content')?->id],
            'group_name' => ['required', 'string', 'max:80'],
            'content_bn' => ['required', 'string', 'max:10000'],
            'content_en' => ['nullable', 'string', 'max:10000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:100000'],
            'is_active' => ['required', 'boolean'],
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveCentralInstructionCategoryRequest;
use App\Models\CentralInstructionCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CentralInstructionCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:active,inactive'],
        ]);

        $search = $validated['search'] ?? '';
        $status = $validated['status'] ?? '';

        $query = CentralInstructionCategory::withCount('instructions');

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('name_bn', 'like', '%'.$search.'%')
                    ->orWhere('name_en', 'like', '%'.$search.'%')
                    ->orWhere('badge_bn', 'like', '%'.$search.'%')
                    ->orWhere('badge_en', 'like', '%'.$search.'%');
            });
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $categories = $query->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(pagination_per_page())
            ->withQueryString();

        return view('admin.central-instruction-categories.index', compact('categories', 'search', 'status'));
    }

    public function create(): View
    {
        return view('admin.central-instruction-categories.form', [
            'category' => new CentralInstructionCategory([
                'badge_class' => 'bg-blue',
                'icon' => 'fa-regular fa-file-lines',
                'sort_order' => 0,
                'is_active' => true,
            ]),
            'badgeClasses' => CentralInstructionCategory::BADGE_CLASSES,
        ]);
    }

    public function store(SaveCentralInstructionCategoryRequest $request): RedirectResponse
    {
        return $this->save($request, new CentralInstructionCategory);
    }

    public function edit(CentralInstructionCategory $centralInstructionCategory): View
    {
        return view('admin.central-instruction-categories.form', [
            'category' => $centralInstructionCategory,
            'badgeClasses' => CentralInstructionCategory::BADGE_CLASSES,
        ]);
    }

    public function update(
        SaveCentralInstructionCategoryRequest $request,
        CentralInstructionCategory $centralInstructionCategory,
    ): RedirectResponse {
        return $this->save($request, $centralInstructionCategory);
    }

    public function destroy(CentralInstructionCategory $centralInstructionCategory): RedirectResponse
    {
        $centralInstructionCategory->delete();

        return to_route('admin.central-instruction-categories.index')->with('success', ui('Record deleted'));
    }

    private function save(
        SaveCentralInstructionCategoryRequest $request,
        CentralInstructionCategory $category,
    ): RedirectResponse {
        $data = $request->safe()->except(['icon']);
        $data['icon'] = $request->normalizedIcon();

        $category->fill($data)->save();

        if ($request->user()->can('central-instruction-categories.view')) {
            return to_route('admin.central-instruction-categories.index')->with('success', ui('Changes saved successfully'));
        }

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }
}

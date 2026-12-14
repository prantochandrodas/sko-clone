<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VerifyStep;
use Illuminate\Http\Request;

class VerifyStepController extends Controller
{
    private function rules(): array
    {
        return [
            'title_bn' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'sort_order' => 'required|integer|min:0|max:100000',
            'is_active' => 'required|boolean',
        ];
    }

    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
            'status' => 'nullable|in:active,inactive',
        ]);

        $search = $request->search;
        $status = $request->status;

        $query = VerifyStep::query();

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

        $items = $query->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(pagination_per_page())
            ->withQueryString();

        return view('admin.verify-steps.index', compact('items', 'search', 'status'));
    }

    public function create()
    {
        $item = new VerifyStep();

        return view('admin.verify-steps.create', compact('item'));
    }

    public function store(Request $request)
    {
        VerifyStep::create($request->validate($this->rules()));

        return $this->done($request);
    }

    public function edit($id)
    {
        $item = VerifyStep::findOrFail($id);

        return view('admin.verify-steps.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = VerifyStep::findOrFail($id);
        $item->update($request->validate($this->rules()));

        return $this->done($request);
    }

    public function destroy($id)
    {
        VerifyStep::findOrFail($id)->delete();

        return redirect()->route('admin.verify-steps.index')->with('success', ui('Record deleted'));
    }

    private function done(Request $request)
    {
        if ($request->user()->can('verify-steps.view')) {
            return redirect()->route('admin.verify-steps.index')->with('success', ui('Changes saved successfully'));
        }

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }
}

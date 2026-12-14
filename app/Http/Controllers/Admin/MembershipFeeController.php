<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembershipFee;
use Illuminate\Http\Request;

class MembershipFeeController extends Controller
{
    private function rules(): array
    {
        return [
            'title_bn' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'subtitle_bn' => 'nullable|string|max:1000',
            'subtitle_en' => 'nullable|string|max:1000',
            'is_note' => 'required|boolean',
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

        $query = MembershipFee::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title_bn', 'like', '%'.$search.'%')
                    ->orWhere('title_en', 'like', '%'.$search.'%');
            });
        }

        if ($status == 'active') {
            $query->where('is_active', 1);
        } elseif ($status == 'inactive') {
            $query->where('is_active', 0);
        }

        $items = $query->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(pagination_per_page())
            ->withQueryString();

        return view('admin.guideline-fees.index', compact('items', 'search', 'status'));
    }

    public function create()
    {
        $item = new MembershipFee();

        return view('admin.guideline-fees.create', compact('item'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        MembershipFee::create($data);

        return $this->done($request);
    }

    public function edit($id)
    {
        $item = MembershipFee::findOrFail($id);

        return view('admin.guideline-fees.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = MembershipFee::findOrFail($id);

        $data = $request->validate($this->rules());

        $item->update($data);

        return $this->done($request);
    }

    public function destroy($id)
    {
        MembershipFee::findOrFail($id)->delete();

        return redirect()->route('admin.guideline-fees.index')->with('success', ui('Record deleted'));
    }

    private function done(Request $request)
    {
        if ($request->user()->can('membership-guidelines.view')) {
            return redirect()->route('admin.guideline-fees.index')->with('success', ui('Changes saved successfully'));
        }

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }
}

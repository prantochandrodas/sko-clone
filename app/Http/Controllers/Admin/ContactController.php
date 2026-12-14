<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
            'status' => 'nullable|in:active,inactive',
        ]);

        $search = $request->search;
        $status = $request->status;

        $query = Contact::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('office_title_bn', 'like', '%' . $search . '%')
                    ->orWhere('office_title_en', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('contact_number', 'like', '%' . $search . '%');
            });
        }

        if ($status === 'active') {
            $query->where('is_active', 1);
        } elseif ($status === 'inactive') {
            $query->where('is_active', 0);
        }

        $contacts = $query->orderByDesc('id')
            ->paginate(pagination_per_page())
            ->withQueryString();

        return view('admin.contacts.index', compact('contacts', 'search', 'status'));
    }

    public function create()
    {
        return view('admin.contacts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'office_title_bn' => 'nullable|string|max:255',
            'office_title_en' => 'nullable|string|max:255',
            'address_bn' => 'nullable|string|max:5000',
            'address_en' => 'nullable|string|max:5000',
            'contact_number' => 'nullable|string|max:30',
            'member_support_number' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'support_email' => 'nullable|email|max:255',
            'office_hours_bn' => 'nullable|string|max:5000',
            'office_hours_en' => 'nullable|string|max:5000',
            'location_title_bn' => 'nullable|string|max:255',
            'location_title_en' => 'nullable|string|max:255',
            'map_embed_url' => 'nullable|string|max:5000',
            'map_redirect_url' => 'nullable|url|max:500',
            'is_active' => 'required|boolean',
        ]);

        Contact::create($validated);

        if ($request->user()->can('contacts.view')) {
            return redirect()->route('admin.contacts.index')
                ->with('success', ui('Changes saved successfully'));
        }

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }

    public function edit($id)
    {
        $contact = Contact::findOrFail($id);

        return view('admin.contacts.edit', compact('contact'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'office_title_bn' => 'nullable|string|max:255',
            'office_title_en' => 'nullable|string|max:255',
            'address_bn' => 'nullable|string|max:5000',
            'address_en' => 'nullable|string|max:5000',
            'contact_number' => 'nullable|string|max:30',
            'member_support_number' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'support_email' => 'nullable|email|max:255',
            'office_hours_bn' => 'nullable|string|max:5000',
            'office_hours_en' => 'nullable|string|max:5000',
            'location_title_bn' => 'nullable|string|max:255',
            'location_title_en' => 'nullable|string|max:255',
            'map_embed_url' => 'nullable|string|max:5000',
            'map_redirect_url' => 'nullable|url|max:500',
            'is_active' => 'required|boolean',
        ]);

        $contact = Contact::findOrFail($id);
        $contact->update($validated);

        if ($request->user()->can('contacts.view')) {
            return redirect()->route('admin.contacts.index')
                ->with('success', ui('Changes saved successfully'));
        }

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }

    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->route('admin.contacts.index')
            ->with('success', ui('Record deleted'));
    }
}

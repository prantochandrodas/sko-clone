<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate(['search' => ['nullable', 'string', 'max:100'], 'status' => ['nullable', Rule::in(ContactMessage::STATUSES)]]);
        $search = $filters['search'] ?? '';
        $messages = ContactMessage::query()->when($filters['status'] ?? null, fn (Builder $query, string $status): Builder => $query->where('status', $status))
            ->when($search !== '', fn (Builder $query): Builder => $query->where(fn (Builder $query): Builder => $query->where('name', 'like', '%'.$search.'%')->orWhere('phone', 'like', '%'.$search.'%')->orWhere('email', 'like', '%'.$search.'%')))
            ->latest('id')->paginate(pagination_per_page())->withQueryString();

        return view('admin.contact-messages.index', compact('messages', 'filters', 'search'));
    }

    public function show(ContactMessage $contactMessage): View
    {
        return view('admin.contact-messages.show', ['message' => $contactMessage]);
    }

    public function update(Request $request, ContactMessage $contactMessage): RedirectResponse
    {
        $status = $request->validate(['status' => ['required', Rule::in(ContactMessage::STATUSES)]])['status'];
        $contactMessage->status = $status;
        $contactMessage->save();

        return back()->with('success', ui('Changes saved successfully'));
    }

    public function destroy(ContactMessage $contactMessage): RedirectResponse
    {
        $contactMessage->delete();

        return to_route('admin.contact-messages.index')->with('success', ui('Record deleted'));
    }
}

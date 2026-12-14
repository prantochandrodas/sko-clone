<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PublicationSubscriber;
use Illuminate\Http\Request;

class PublicationSubscriberController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
        ]);

        $search = $request->search;

        $query = PublicationSubscriber::query();

        if ($search) {
            $query->where('email', 'like', '%'.$search.'%');
        }

        $subscribers = $query->orderByDesc('id')
            ->paginate(pagination_per_page())
            ->withQueryString();

        return view('admin.publication-subscribers.index', compact('subscribers', 'search'));
    }

    public function destroy($id)
    {
        $subscriber = PublicationSubscriber::findOrFail($id);
        $subscriber->delete();

        return redirect()->route('admin.publication-subscribers.index')->with('success', ui('Record deleted'));
    }
}

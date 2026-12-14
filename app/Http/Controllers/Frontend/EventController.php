<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->validate(['search' => ['nullable', 'string', 'max:100']])['search'] ?? '';

        $events = Event::published()
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->where('title_bn', 'like', '%'.$search.'%')
                ->orWhere('title_en', 'like', '%'.$search.'%')
                ->orWhere('subtitle_bn', 'like', '%'.$search.'%')
                ->orWhere('subtitle_en', 'like', '%'.$search.'%')
                ->orWhere('location_bn', 'like', '%'.$search.'%')
                ->orWhere('location_en', 'like', '%'.$search.'%')))
            ->orderByDesc('event_date')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(pagination_per_page())
            ->withQueryString();

        return view('frontend.events', compact('events', 'search'));
    }

    public function show(Event $event): View
    {
        abort_unless($event->is_active, 404);

        return view('frontend.events.show', compact('event'));
    }
}

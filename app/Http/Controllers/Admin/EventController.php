<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\UploadHelper;
use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
            'status' => 'nullable|in:active,inactive',
            'timing' => 'nullable|in:upcoming,ongoing,completed',
        ]);

        $search = $request->search;
        $status = $request->status;
        $timing = $request->timing;

        $query = Event::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title_bn', 'like', '%'.$search.'%')
                    ->orWhere('title_en', 'like', '%'.$search.'%')
                    ->orWhere('location_bn', 'like', '%'.$search.'%')
                    ->orWhere('location_en', 'like', '%'.$search.'%');
            });
        }

        if ($status == 'active') {
            $query->where('is_active', 1);
        } elseif ($status == 'inactive') {
            $query->where('is_active', 0);
        }

        match ($timing) {
            'upcoming' => $query->upcoming(),
            'ongoing' => $query->ongoing(),
            'completed' => $query->completed(),
            default => null,
        };

        $eventList = $query->orderByDesc('event_date')->orderBy('sort_order')->orderByDesc('id')->paginate(pagination_per_page())->withQueryString();

        return view('admin.events.index', compact('eventList', 'search', 'status', 'timing'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image_path'] = UploadHelper::upload($request->file('image'), 'events/images');
        }

        Event::create($data);

        if ($request->user()->can('events.view')) {
            return redirect()->route('admin.events.index')->with('success', ui('Changes saved successfully'));
        }

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }

    public function edit($id)
    {
        $event = Event::findOrFail($id);

        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        $oldImage = $event->image_path;
        $imageChanged = false;

        $data = $this->validated($request, true);

        if ($request->boolean('remove_image')) {
            $data['image_path'] = null;
            $imageChanged = true;
        }

        if ($request->hasFile('image')) {
            $data['image_path'] = UploadHelper::upload($request->file('image'), 'events/images');
            $imageChanged = true;
        }

        $event->update($data);

        if ($imageChanged && $oldImage && str_starts_with($oldImage, 'uploads/events/')) {
            Storage::disk('uploads')->delete(substr($oldImage, 8));
        }

        if ($request->user()->can('events.view')) {
            return redirect()->route('admin.events.index')->with('success', ui('Changes saved successfully'));
        }

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }

    public function destroy($id)
    {
        $event = Event::findOrFail($id);
        $oldImage = $event->image_path;

        $event->delete();

        if ($oldImage && str_starts_with($oldImage, 'uploads/events/')) {
            Storage::disk('uploads')->delete(substr($oldImage, 8));
        }

        return redirect()->route('admin.events.index')->with('success', ui('Record deleted'));
    }

    private function validated(Request $request, bool $updating = false): array
    {
        $rules = [
            'title_bn' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'subtitle_bn' => 'nullable|string|max:1000',
            'subtitle_en' => 'nullable|string|max:1000',
            'description_bn' => 'nullable|string|max:50000',
            'description_en' => 'nullable|string|max:50000',
            'location_bn' => 'nullable|string|max:255',
            'location_en' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'link' => ['nullable', 'string', 'max:2000', 'regex:~\A(?:/(?!/|\\\\)[^\s\\\\]*|https?://[^\s]+)\z~i'],
            'event_date' => 'required|date_format:Y-m-d',
            'event_time' => 'nullable|date_format:H:i',
            'sort_order' => 'required|integer|min:0|max:100000',
            'is_active' => 'required|boolean',
        ];

        if ($updating) {
            $rules['remove_image'] = 'nullable|boolean';
        }

        $request->validate($rules, [
            'link.regex' => ui('Use a local path or an HTTP or HTTPS link'),
        ]);

        return [
            'title_bn' => $request->title_bn,
            'title_en' => $request->title_en,
            'subtitle_bn' => $request->subtitle_bn,
            'subtitle_en' => $request->subtitle_en,
            'description_bn' => $request->description_bn,
            'description_en' => $request->description_en,
            'location_bn' => $request->location_bn,
            'location_en' => $request->location_en,
            'link' => $request->link ?: null,
            'event_date' => $request->event_date,
            'event_time' => $request->event_time ?: null,
            'sort_order' => $request->sort_order,
            'is_active' => $request->is_active,
        ];
    }
}

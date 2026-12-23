<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\UploadHelper;
use App\Http\Controllers\Controller;
use App\Models\PratyusherAloDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PratyusherAloController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['date' => 'nullable|date_format:Y-m-d']);
        $date = $request->date;

        $documents = PratyusherAloDocument::query()
            ->when($date, fn ($query) => $query->whereDate('publish_date', $date))
            ->orderByDesc('publish_date')
            ->orderByDesc('id')
            ->paginate(pagination_per_page())
            ->withQueryString();

        return view('admin.pratyusher-alo.index', compact('documents', 'date'));
    }

    public function create()
    {
        return view('admin.pratyusher-alo.form', ['document' => new PratyusherAloDocument]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'publish_date' => 'required|date_format:Y-m-d',
            'files' => 'required|array|max:10',
            'files.*' => 'required|file|mimes:pdf|extensions:pdf|max:'.config('uploads.max_size'),
        ]);

        foreach ($request->file('files') as $file) {
            $size = (int) $file->getSize();

            PratyusherAloDocument::create([
                'title' => $request->title,
                'publish_date' => $request->publish_date,
                'file_path' => UploadHelper::upload($file, 'pratyusher-alo'),
                'file_size' => $size,
            ]);
        }

        return $this->saved($request);
    }

    public function edit(PratyusherAloDocument $document)
    {
        return view('admin.pratyusher-alo.form', compact('document'));
    }

    public function update(Request $request, PratyusherAloDocument $document)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'publish_date' => 'required|date_format:Y-m-d',
            'is_active' => 'required|boolean',
            'file' => 'nullable|file|mimes:pdf|extensions:pdf|max:'.config('uploads.max_size'),
        ]);

        $data = $request->only(['title', 'publish_date', 'is_active']);
        $oldFile = null;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $data['file_size'] = (int) $file->getSize();
            $data['file_path'] = UploadHelper::upload($file, 'pratyusher-alo');
            $oldFile = $document->file_path;
        }

        $document->update($data);
        $this->deleteFile($oldFile);

        return $this->saved($request);
    }

    public function destroy(PratyusherAloDocument $document)
    {
        $file = $document->file_path;
        $document->delete();
        $this->deleteFile($file);

        return redirect()->back()->with('success', ui('Record deleted'));
    }

    private function saved(Request $request)
    {
        $response = $request->user()->can('pratyusher-alo.view')
            ? redirect()->route('admin.pratyusher-alo.index')
            : redirect()->back();

        return $response->with('success', ui('Changes saved successfully'));
    }

    private function deleteFile(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/pratyusher-alo/')) {
            Storage::disk('uploads')->delete(substr($path, 8));
        }
    }
}

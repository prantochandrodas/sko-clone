<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PublicationsLink;
use Illuminate\Http\Request;

class PublicationLinkController extends Controller
{



    public function index()
    {
        $banner = PublicationsLink::firstOrCreate([]);

        return view('admin.publications_link.index', compact('banner'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'link' => 'nullable|url|max:500',
        ]);

        PublicationsLink::findOrFail($id)->update($validated);

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }
}

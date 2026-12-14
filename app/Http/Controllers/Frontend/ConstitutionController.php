<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\WebsiteItem;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ConstitutionController extends Controller
{
    public function __invoke(): View
    {
        $sections = WebsiteItem::where('type', 'constitution')->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()->groupBy('settings.group');
        $hero = $sections->get('hero', collect())->first();
        $chapters = $sections->get('chapter', collect());
        $chapterCount = $chapters->filter(fn (WebsiteItem $chapter): bool => ($chapter->settings['kind'] ?? 'chapter') === 'chapter')->count();
        $document = $sections->get('document', collect())->first();
        $pdfUrl = null;
        $link = $document?->link;
        if (is_string($link) && preg_match('~\Ahttps?://~i', $link)) {
            $pdfUrl = $link;
        } elseif (is_string($link) && preg_match('~\A/uploads/website/documents/[a-zA-Z0-9_-]+\.pdf\z~i', $link) && Storage::disk('uploads')->exists(substr($link, 9))) {
            $pdfUrl = asset(ltrim($link, '/'));
        } elseif (is_string($link) && preg_match('~\A/assets/[a-zA-Z0-9_/-]+\.pdf\z~i', $link) && is_file(public_path(ltrim($link, '/')))) {
            $pdfUrl = asset(ltrim($link, '/'));
        }

        return view('frontend.constitution', compact('sections', 'hero', 'chapters', 'chapterCount', 'document', 'pdfUrl'));
    }
}

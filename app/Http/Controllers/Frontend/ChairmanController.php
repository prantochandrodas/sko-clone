<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\WebsiteItem;
use Illuminate\View\View;

class ChairmanController extends Controller
{
    public function __invoke(): View
    {
        $sections = WebsiteItem::where('type', 'chairman')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->groupBy('settings.group');

        $hero = $sections->get('hero', collect())->first();
        $profile = $sections->get('profile', collect())->first();
        $highlights = $sections->get('highlight', collect());
        $message = $sections->get('message', collect())->first();
        $next = $sections->get('next', collect())->first();

        $body = (string) ($message?->localizedSetting('body') ?? '');
        $paragraphs = $body !== '' ? (preg_split('/\R{2,}/u', trim($body)) ?: []) : [];
        $quote = (string) ($message?->localized('subtitle') ?? '');
        $wordSource = trim($quote.' '.$body);
        $words = $wordSource !== '' ? (preg_split('/\s+/u', strip_tags($wordSource), -1, PREG_SPLIT_NO_EMPTY) ?: []) : [];
        $readingMinutes = $words !== [] ? max(1, (int) ceil(count($words) / 180)) : 0;

        return view('frontend.chairman', compact('hero', 'profile', 'highlights', 'message', 'paragraphs', 'readingMinutes', 'next'));
    }
}

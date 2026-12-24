<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\PratyusherAloDocument;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PratyusherAloController extends Controller
{
    public function __invoke(Request $request): View
    {
        $today = system_now()->toDateString();
        $date = $this->selectedDate($request->query('date'), $today);

        $published = PratyusherAloDocument::query()
            ->where('is_active', true)
            ->whereDate('publish_date', '<=', $today);

        $documents = (clone $published)->whereDate('publish_date', $date)->orderBy('id')->get();

        $previous = (clone $published)->whereDate('publish_date', '<', $date)->orderByDesc('publish_date')->first();
        $next = (clone $published)->whereDate('publish_date', '>', $date)->orderBy('publish_date')->first();

        return view('frontend.pratyusher-alo', [
            'date' => $date,
            'today' => $today,
            'documents' => $documents,
            'previousDate' => $previous?->publish_date->toDateString(),
            'nextDate' => $next?->publish_date->toDateString(),
        ]);
    }

    /** Falls back to today for missing, malformed or future dates. */
    private function selectedDate(mixed $value, string $today): string
    {
        if (! is_string($value) || ! preg_match('/\A(\d{4})-(\d{2})-(\d{2})\z/', $value, $parts)
            || ! checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])) {
            return $today;
        }

        return min($value, $today);
    }
}

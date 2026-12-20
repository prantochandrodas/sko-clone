<?php

namespace App\Http\Controllers\Frontend;

use App\Helpers\WebsiteStatistics;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\News;
use App\Models\Organization;
use App\Models\WebsiteItem;
use Illuminate\View\View;
use App\Models\Notice;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $items = WebsiteItem::where('is_active', true)->whereIn('type', ['banner', 'shortcut', 'video', 'statistic', 'service', 'leader', 'campaign'])->orderBy('sort_order')->orderBy('id')->get()->groupBy('type');

        $organizations = Organization::withoutGlobalScope('user-access')
            ->where('status', 'active')->where('show_on_website', true)
            ->orderBy(app()->getLocale() === 'en' ? 'name_en' : 'name_bn')->orderBy('id')
            ->get(['id', 'name_bn', 'name_en', 'logo_path']);

        $today = today()->toDateString();
        $news = News::published()
            ->orderByDesc('published_date')->orderBy('sort_order')->orderByDesc('id')->limit(3)->get();
        $events = Event::published()
            ->whereRaw('COALESCE(end_date, event_date) >= ?', [$today])
            ->orderBy('event_date')->orderBy('sort_order')->orderBy('id')->limit(2)->get();
        $video = $items->get('video', collect())->first();
        $statistics = $items->get('statistic', collect());
        WebsiteStatistics::apply($statistics, $organizations->count());
        $notices = Notice::published()
            ->orderByDesc('published_date')->orderBy('sort_order')->orderByDesc('id')->limit(10)->get();
        $eduResourceTotal = WebsiteItem::educationalResources()->count();
        $eduResources = WebsiteItem::educationalResources()->take(5)->get();

        return view('home', ['eduResources' => $eduResources, 'eduResourceTotal' => $eduResourceTotal, 'services' => $items->get('service', collect()), 'notices' => $notices, 'leaders' => $items->get('leader', collect())->take(2), 'campaign' => $items->get('campaign', collect())->first(), 'news' => $news, 'events' => $events, 'video' => $video, 'statistics' => $statistics, 'organizations' => $organizations, 'banners' => $items->get('banner', collect()), 'shortcuts' => $items->get('shortcut', collect())]);
    }
}

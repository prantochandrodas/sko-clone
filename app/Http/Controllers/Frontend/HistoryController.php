<?php

namespace App\Http\Controllers\Frontend;

use App\Helpers\WebsiteStatistics;
use App\Http\Controllers\Controller;
use App\Models\WebsiteItem;
use Illuminate\View\View;

class HistoryController extends Controller
{
    public function __invoke(): View
    {
        $sections = WebsiteItem::where('type', 'history')->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()->groupBy('settings.group');
        $statistics = WebsiteItem::where('type', 'statistic')->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
        WebsiteStatistics::apply($statistics);

        return view('frontend.history', compact('sections', 'statistics'));
    }
}

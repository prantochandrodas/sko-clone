<?php

namespace App\Helpers;

use App\Models\Committee;
use App\Models\Member;
use App\Models\Organization;
use App\Models\WebsiteItem;
use Illuminate\Support\Collection;

class WebsiteStatistics
{
    /** @param Collection<int, WebsiteItem> $statistics */
    public static function apply(Collection $statistics, ?int $organizationCount = null): void
    {
        $committeeCounts = Committee::query()
            ->join('committee_types', 'committee_types.id', '=', 'committees.committee_type_id')
            ->where('committees.is_active', true)
            ->where('committees.approval_status', 'approved')
            ->withEffectiveStatus('current')
            ->where('committee_types.is_active', true)
            ->whereHas('organization', fn ($query) => $query->where('status', 'active')->where('show_on_website', true))
            ->selectRaw('committee_types.name_en as committee_type_name, count(committees.id) as total')
            ->groupBy('committee_types.name_en')
            ->pluck('total', 'committee_type_name');
        $counts = [
            'members' => Member::withoutGlobalScope('user-access')->count(),
            'organizations' => $organizationCount ?? Organization::withoutGlobalScope('user-access')->where('status', 'active')->where('show_on_website', true)->count(),
            'district-units' => (int) $committeeCounts->get('District committee', 0),
            'upazila-units' => (int) $committeeCounts->get('Upazila and thana committee', 0),
            'division-units' => (int) $committeeCounts->get('Division committee', 0),
        ];
        $statistics->each(function (WebsiteItem $item) use ($counts): void {
            $item->setAttribute('display_value', $counts[$item->settings['source'] ?? 'custom'] ?? (int) ($item->settings['value'] ?? 0));
        });

    }
}

<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\OrganizationUnit;
use App\Models\WebsiteItem;
use Illuminate\View\View;

class OrganizationStructureController extends Controller
{
    public function __invoke(): View
    {
        $sections = WebsiteItem::where('type', 'org-structure')->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()->groupBy('settings.group');
        $organizations = Organization::withoutGlobalScope('user-access')->where('status', 'active')->where('show_on_website', true)->orderBy(app()->getLocale() === 'bn' ? 'name_bn' : 'name_en')->orderBy('id')->get(['id', 'name_bn', 'name_en', 'logo_path']);
        $unitCounts = OrganizationUnit::withoutGlobalScope('user-access')->where('status', 'active')->whereIn('organization_id', $organizations->modelKeys())->selectRaw('level, count(*) as total')->groupBy('level')->pluck('total', 'level');
        $counts = $unitCounts->map(fn (mixed $count): int => (int) $count)->all();
        $counts['organizations'] = $organizations->count();
        $counts['upazila'] = (int) $unitCounts->get('upazila', 0) + (int) $unitCounts->get('thana', 0);
        $counts['total'] = (int) $unitCounts->sum();
        $levels = $sections->get('level', collect());
        $styles = ['central' => 'central', 'division' => 'division', 'district' => 'district', 'metropolitan' => 'district', 'upazila' => 'upazila', 'thana' => 'upazila', 'unit' => 'union'];
        $levels->each(function (WebsiteItem $item) use ($counts, $styles): void {
            $source = $item->settings['level'] ?? '';
            $item->setAttribute('display_count', $counts[$source] ?? 0);
            $item->setAttribute('node_class', $styles[$source] ?? 'division');
        });
        $chartLevels = $levels->reject(fn (WebsiteItem $item): bool => in_array($item->settings['level'] ?? '', ['central', 'organizations'], true))->values();
        $committeeLevels = $levels->reject(fn (WebsiteItem $item): bool => ($item->settings['level'] ?? '') === 'organizations')->values();

        return view('frontend.org-structure', compact('sections', 'organizations', 'counts', 'levels', 'chartLevels', 'committeeLevels'));
    }
}

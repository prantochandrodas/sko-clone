<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CentralInstruction;
use App\Models\CentralInstructionCategory;
use App\Models\Organization;
use App\Models\WebsiteItem;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CentralInstructionController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'integer'],
            'organization' => ['nullable', 'string', 'max:255'],
            'target' => ['nullable', Rule::in(array_keys(CentralInstruction::TARGET_SCOPES))],
            'year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'status' => ['nullable', Rule::in(array_keys(CentralInstruction::STATUSES))],
        ]);

        $search = trim((string) ($validated['search'] ?? ''));
        $categoryId = isset($validated['category']) ? (int) $validated['category'] : null;
        $activeOrganization = isset($validated['organization'])
            ? Organization::withoutGlobalScope('user-access')
                ->where('slug', $validated['organization'])
                ->where('status', 'active')
                ->where('show_on_website', true)
                ->firstOrFail()
            : null;
        $organizationId = $activeOrganization?->id;
        $target = (string) ($validated['target'] ?? '');
        $year = isset($validated['year']) ? (int) $validated['year'] : null;
        $status = (string) ($validated['status'] ?? '');

        $organizations = Organization::withoutGlobalScope('user-access')
            ->where('status', 'active')
            ->where('show_on_website', true)
            ->orderBy(app()->getLocale() === 'en' ? 'name_en' : 'name_bn')
            ->orderBy('id')
            ->get();

        $categories = CentralInstructionCategory::query()
            ->where('is_active', true)
            ->withCount(['instructions' => fn ($q) => $q->published()->when($organizationId !== null, fn ($sub) => $sub->where('organization_id', $organizationId))])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $totalInstructionsCount = CentralInstruction::published()
            ->when($organizationId !== null, fn ($q) => $q->where('organization_id', $organizationId))
            ->count();

        $years = CentralInstruction::published()
            ->when($organizationId !== null, fn ($q) => $q->where('organization_id', $organizationId))
            ->orderByDesc('issued_date')
            ->pluck('issued_date')
            ->filter()
            ->map(fn ($date): int => (int) $date->format('Y'))
            ->unique()
            ->values();

        $query = CentralInstruction::published()->with(['category', 'organization']);

        if ($organizationId !== null) {
            $query->where('organization_id', $organizationId);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('title_bn', 'like', '%'.$search.'%')
                    ->orWhere('title_en', 'like', '%'.$search.'%')
                    ->orWhere('reference_no', 'like', '%'.$search.'%')
                    ->orWhere('description_bn', 'like', '%'.$search.'%')
                    ->orWhere('description_en', 'like', '%'.$search.'%');
            });
        }

        if ($categoryId !== null) {
            $query->where('central_instruction_category_id', $categoryId);
        }

        if ($target !== '') {
            $query->where('target_scope', $target);
        }

        if ($year !== null) {
            $query->whereYear('issued_date', $year);
        }

        if ($status !== '') {
            $query->where('instruction_status', $status);
        }

        $instructions = $query->orderByDesc('issued_date')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(pagination_per_page())
            ->withQueryString();

        $importantInstructions = CentralInstruction::published()
            ->where('is_important', true)
            ->when($organizationId !== null, fn ($q) => $q->where('organization_id', $organizationId))
            ->orderBy('sort_order')
            ->orderByDesc('issued_date')
            ->limit(5)
            ->get();

        $pageItems = WebsiteItem::query()
            ->where('type', 'central-inst')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $hero = $pageItems->first(fn (WebsiteItem $item): bool => ($item->settings['group'] ?? '') === 'hero');
        $package = $pageItems->first(fn (WebsiteItem $item): bool => ($item->settings['group'] ?? '') === 'package');
        $packageFileMeta = $this->formatPackageMeta($package);

        $activeCategory = $categoryId !== null
            ? $categories->firstWhere('id', $categoryId)
            : null;

        $targetScopes = CentralInstruction::TARGET_SCOPES;
        $statuses = CentralInstruction::STATUSES;

        return view('frontend.central-instructions', compact(
            'categories',
            'organizations',
            'activeOrganization',
            'organizationId',
            'totalInstructionsCount',
            'years',
            'instructions',
            'importantInstructions',
            'hero',
            'package',
            'packageFileMeta',
            'activeCategory',
            'targetScopes',
            'statuses',
            'search',
            'categoryId',
            'target',
            'year',
            'status',
        ));
    }

    public function show(CentralInstruction $centralInstruction): View
    {
        if (! $centralInstruction->is_active || ! $centralInstruction->issued_date || $centralInstruction->issued_date->gt(today())) {
            abort(404);
        }

        $centralInstruction->load(['category', 'organization']);

        $relatedInstructions = CentralInstruction::published()
            ->where('id', '!=', $centralInstruction->id)
            ->when($centralInstruction->central_instruction_category_id, function ($q, $catId): void {
                $q->where('central_instruction_category_id', $catId);
            })
            ->orderByDesc('issued_date')
            ->limit(5)
            ->get();

        return view('frontend.central-instructions.show', [
            'instruction' => $centralInstruction,
            'relatedInstructions' => $relatedInstructions,
        ]);
    }

    private function formatPackageMeta(?WebsiteItem $package): string
    {
        if (! $package || ! $package->link) {
            return 'PDF';
        }

        if (str_starts_with($package->link, '/uploads/')) {
            $fullPath = public_path(ltrim($package->link, '/'));
            if (is_file($fullPath)) {
                $bytes = filesize($fullPath);
                if ($bytes !== false && $bytes > 0) {
                    if ($bytes >= 1048576) {
                        return 'PDF | '.system_number(round($bytes / 1048576, 1), 1).' MB';
                    }

                    return 'PDF | '.system_number(max(1, (int) round($bytes / 1024))).' KB';
                }
            }
        }

        return 'PDF';
    }
}

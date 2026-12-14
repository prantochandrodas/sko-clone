<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Committee;
use App\Models\CommitteeType;
use App\Models\GeographicArea;
use App\Models\Organization;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CommitteeController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:active,inactive'],
            'committee_status' => ['nullable', Rule::in(array_keys(Committee::STATUSES))],
            'organization_id' => ['nullable', 'integer', 'exists:organizations,id'],
            'committee_type_id' => ['nullable', 'integer', 'exists:committee_types,id'],
            'division_id' => ['nullable', 'integer', 'exists:geographic_areas,id'],
            'district_id' => ['nullable', 'integer', 'exists:geographic_areas,id'],
        ]);

        $search = trim((string) ($validated['search'] ?? ''));
        $status = (string) ($validated['status'] ?? '');
        $committeeStatus = (string) ($validated['committee_status'] ?? '');
        $organizationId = $validated['organization_id'] ?? null;
        $committeeTypeId = $validated['committee_type_id'] ?? null;
        $divisionId = $validated['division_id'] ?? null;
        $districtId = $validated['district_id'] ?? null;

        $query = Committee::query()->with(['organization', 'committeeType', 'division', 'district']);

        if ($organizationId) {
            $query->where('organization_id', $organizationId);
        }

        if ($committeeTypeId) {
            $query->where('committee_type_id', $committeeTypeId);
        }

        if ($divisionId) {
            $query->where('division_id', $divisionId);
        }

        if ($districtId) {
            $query->where('district_id', $districtId);
        }

        if ($committeeStatus !== '') {
            $query->where('committee_status', $committeeStatus);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('name_bn', 'like', '%'.$search.'%')
                    ->orWhere('name_en', 'like', '%'.$search.'%')
                    ->orWhere('slug', 'like', '%'.$search.'%')
                    ->orWhere('tenure_bn', 'like', '%'.$search.'%')
                    ->orWhere('tenure_en', 'like', '%'.$search.'%')
                    ->orWhere('reference_no', 'like', '%'.$search.'%');
            });
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $items = $query->ordered()
            ->paginate(pagination_per_page())
            ->withQueryString();

        return view('admin.committees.index', [
            'items' => $items,
            'search' => $search,
            'status' => $status,
            'committeeStatus' => $committeeStatus,
            'organizationId' => $organizationId,
            'committeeTypeId' => $committeeTypeId,
            'divisionId' => $divisionId,
            'districtId' => $districtId,
            'organizations' => $this->organizations(),
            'committeeTypes' => $this->committeeTypes(),
            'divisions' => $this->divisions(),
            'districts' => $this->districts(),
            'committeeStatuses' => Committee::STATUSES,
        ]);
    }

    public function create(): View
    {
        return $this->formView('admin.committees.create', new Committee([
            'committee_status' => 'current',
            'is_active' => true,
            'sort_order' => 0,
        ]));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->prepareCommitteeData($request->validate($this->rules()));
        Committee::create($data);

        return $this->done($request);
    }

    public function edit(Committee $committee): View
    {
        return $this->formView('admin.committees.edit', $committee);
    }

    public function update(Request $request, Committee $committee): RedirectResponse
    {
        $data = $this->prepareCommitteeData($request->validate($this->rules($committee->id)), $committee->id);
        $committee->update($data);

        return $this->done($request);
    }

    public function destroy(Committee $committee): RedirectResponse
    {
        $committee->delete();

        return to_route('admin.committees.index')->with('success', ui('Record deleted'));
    }

    private function formView(string $view, Committee $item): View
    {
        return view($view, [
            'item' => $item,
            'organizations' => $this->organizations(),
            'committeeTypes' => $this->committeeTypes(),
            'divisions' => $this->divisions(),
            'districts' => $this->districts(),
            'committeeStatuses' => Committee::STATUSES,
        ]);
    }

    private function rules(?int $ignoreId = null): array
    {
        $slugRule = Rule::unique('committees', 'slug');
        if ($ignoreId) {
            $slugRule = $slugRule->ignore($ignoreId);
        }

        return [
            'organization_id' => ['required', 'integer', 'exists:organizations,id'],
            'committee_type_id' => ['required', 'integer', 'exists:committee_types,id'],
            'division_id' => ['nullable', 'integer', 'exists:geographic_areas,id'],
            'district_id' => ['nullable', 'integer', 'exists:geographic_areas,id'],
            'name_bn' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', $slugRule],
            'tenure_bn' => ['nullable', 'string', 'max:120'],
            'tenure_en' => ['nullable', 'string', 'max:120'],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'committee_status' => ['required', Rule::in(array_keys(Committee::STATUSES))],
            'reference_no' => ['nullable', 'string', 'max:120'],
            'description_bn' => ['nullable', 'string', 'max:20000'],
            'description_en' => ['nullable', 'string', 'max:20000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:100000'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    private function prepareCommitteeData(array $data, ?int $ignoreId = null): array
    {
        $divisionId = ! empty($data['division_id']) ? (int) $data['division_id'] : null;
        $districtId = ! empty($data['district_id']) ? (int) $data['district_id'] : null;

        if ($divisionId !== null) {
            $division = GeographicArea::withoutGlobalScope('user-access')
                ->where('type', 'division')
                ->find($divisionId);

            if (! $division) {
                throw ValidationException::withMessages([
                    'division_id' => ui('Selected division is invalid'),
                ]);
            }
        }

        if ($districtId !== null) {
            $district = GeographicArea::withoutGlobalScope('user-access')
                ->where('type', 'district')
                ->find($districtId);

            if (! $district) {
                throw ValidationException::withMessages([
                    'district_id' => ui('Selected district is invalid'),
                ]);
            }

            if ($divisionId !== null && (int) $district->parent_id !== $divisionId) {
                throw ValidationException::withMessages([
                    'district_id' => ui('Selected district does not belong to the chosen division'),
                ]);
            }

            $divisionId ??= (int) $district->parent_id;
        }

        $data['division_id'] = $divisionId;
        $data['district_id'] = $districtId;

        $data['slug'] = ! empty($data['slug'])
            ? Str::slug($data['slug'])
            : $this->generateUniqueSlug($data['name_en'], $data['name_bn'], $ignoreId);

        $startYear = ! empty($data['start_date']) ? substr((string) $data['start_date'], 0, 4) : '';
        $endYear = ! empty($data['end_date']) ? substr((string) $data['end_date'], 0, 4) : '';

        if (empty($data['tenure_en']) && ($startYear !== '' || $endYear !== '')) {
            $data['tenure_en'] = $startYear !== '' && $endYear !== ''
                ? $startYear.' - '.$endYear
                : ($startYear ?: $endYear);
        }

        if (empty($data['tenure_bn']) && ($startYear !== '' || $endYear !== '')) {
            $source = $data['tenure_en'] ?? '';
            $data['tenure_bn'] = strtr($source, [
                '0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪',
                '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯',
            ]);
        }

        return $data;
    }

    private function generateUniqueSlug(string $nameEn, string $nameBn, ?int $ignoreId = null): string
    {
        $base = Str::slug($nameEn) ?: Str::slug($nameBn, '-', 'bn') ?: 'committee';
        $slug = $base;
        $counter = 2;

        while (
            Committee::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    private function organizations(): Collection
    {
        $nameCol = app()->getLocale() === 'bn' ? 'name_bn' : 'name_en';

        return Organization::withoutGlobalScope('user-access')
            ->orderBy($nameCol)
            ->orderBy('id')
            ->get();
    }

    private function committeeTypes(): Collection
    {
        return CommitteeType::query()
            ->ordered()
            ->get();
    }

    private function divisions(): Collection
    {
        return GeographicArea::withoutGlobalScope('user-access')
            ->where('type', 'division')
            ->where('status', 'active')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    private function districts(): Collection
    {
        return GeographicArea::withoutGlobalScope('user-access')
            ->where('type', 'district')
            ->where('status', 'active')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    private function done(Request $request): RedirectResponse
    {
        if ($request->user()->can('committees.view')) {
            return to_route('admin.committees.index')->with('success', ui('Changes saved successfully'));
        }

        return redirect()->back()->with('success', ui('Changes saved successfully'));
    }
}

<?php

namespace App\Http\Requests\Admin;

use App\Helpers\UserAccess;
use App\Models\GeographicArea;
use App\Models\Organization;
use App\Models\OrganizationUnit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SaveOrganizationUnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        if (UserAccess::restricted($this->user())) {
            if ($this->isMethod('post')) {
                return false;
            }
            foreach (['organization_id' => Organization::class, 'geographic_area_id' => GeographicArea::class, 'parent_id' => OrganizationUnit::class] as $field => $model) {
                $existingField = ['organization_id' => 'organization_id', 'geographic_area_id' => 'geographic_area_id', 'parent_id' => 'parent_id'][$field];
                if ($this->route('unit') && $this->integer($field) === (int) $this->route('unit')->$existingField) {
                    continue;
                }
                if ($this->filled($field) && ! UserAccess::allows($this->user(), $model, $this->integer($field))) {
                    return false;
                }
            }
        }

        return $this->user()?->can($this->isMethod('post') ? 'units.create' : 'units.edit') ?? false;
    }

    public function rules(): array
    {
        return ['organization_id' => ['required', 'exists:organizations,id'], 'geographic_area_id' => ['nullable', 'exists:geographic_areas,id'],
            'parent_id' => ['nullable', 'exists:organization_units,id'], 'name_bn' => ['required', 'string', 'max:255'], 'name_en' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:60', Rule::unique(OrganizationUnit::class)->ignore($this->route('unit'))],
            'level' => ['required', Rule::in(['central', 'division', 'district', 'metropolitan', 'upazila', 'thana', 'unit'])],
            'formed_at' => ['nullable', 'date'], 'sort_order' => ['required', 'integer', 'min:0', 'max:99999'],
            'status' => ['required', Rule::in(['active', 'pending', 'suspended', 'inactive'])]];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }
            $levels = ['central' => 0, 'division' => 1, 'district' => 2, 'metropolitan' => 2, 'upazila' => 3, 'thana' => 3, 'unit' => 4];
            $unit = $this->route('unit');
            if ($this->input('level') === 'central' && $this->filled('parent_id')) {
                $validator->errors()->add('parent_id', ui('Central units cannot have a parent'));

                return;
            }
            if ($this->input('level') !== 'central' && ! $this->filled('parent_id')) {
                $validator->errors()->add('parent_id', ui('Select a parent unit'));

                return;
            }
            if ($this->filled('parent_id')) {
                $parent = OrganizationUnit::withoutGlobalScope('user-access')->find($this->integer('parent_id'));
                if ($parent->organization_id !== $this->integer('organization_id') || ($unit && $parent->id === $unit->id) || $levels[$parent->level] >= $levels[$this->input('level')]) {
                    $validator->errors()->add('parent_id', ui('Select a parent from the same organization at a higher level'));
                }
            }
            if ($unit && $unit->children()->exists() && ($unit->organization_id !== $this->integer('organization_id') || $unit->level !== $this->input('level'))) {
                $validator->errors()->add('level', ui('Move child units before changing the organization or level'));
            }
            if ($this->filled('geographic_area_id')) {
                $area = GeographicArea::withoutGlobalScope('user-access')->find($this->integer('geographic_area_id'));
                $expectedType = $this->input('level') === 'thana' ? 'upazila' : $this->input('level');
                if (in_array($expectedType, ['division', 'district', 'metropolitan', 'upazila'], true) && $area->type !== $expectedType) {
                    $validator->errors()->add('geographic_area_id', ui('Select an area matching the unit level'));
                }
            }
        }];
    }
}

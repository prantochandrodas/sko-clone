<?php

namespace App\Http\Requests\Admin;

use App\Helpers\UserAccess;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FilterUserUnitsRequest extends FormRequest
{
    public function authorize(): bool
    {
        $actor = $this->user();

        return $actor && $actor->can('users.assign-roles') && ($actor->can('users.create') || $actor->can('users.edit')) && ! UserAccess::restricted($actor);
    }

    public function rules(): array
    {
        $rules = [
            'organization_ids' => ['sometimes', 'array'], 'organization_ids.*' => ['integer', 'distinct', 'exists:organizations,id'],
            'unit_ids' => ['sometimes', 'array'], 'unit_ids.*' => ['integer', 'distinct', 'exists:organization_units,id'],
        ];
        foreach (UserAccess::GEOGRAPHY_FIELDS as $field => $type) {
            $rules[$field] = ['sometimes', 'array'];
            $rules[$field.'.*'] = ['integer', 'distinct', Rule::exists('geographic_areas', 'id')->where('type', $type)];
        }

        return $rules;
    }
}

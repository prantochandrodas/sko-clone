<?php

namespace App\Http\Requests\Admin;

use App\Models\OrganizationType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveOrganizationTypeRequest extends FormRequest
{
    protected function getRedirectUrl(): string
    {
        $organizationType = $this->route('organization_type');

        return $organizationType
            ? route('admin.organization-types.edit', $organizationType)
            : route('admin.organization-types.create');
    }

    public function authorize(): bool
    {
        return $this->user()?->can($this->isMethod('post') ? 'organization-types.create' : 'organization-types.edit') ?? false;
    }

    /** @return array<string, array<mixed>> */
    public function rules(): array
    {
        return ['code' => ['required', 'string', 'max:50', 'regex:/^[a-z0-9][a-z0-9_-]*$/', Rule::unique(OrganizationType::class)->ignore($this->route('organization_type'))],
            'name_bn' => ['required', 'string', 'max:255'], 'name_en' => ['required', 'string', 'max:255'],
            'description_bn' => ['nullable', 'string', 'max:2000'], 'description_en' => ['nullable', 'string', 'max:2000']];
    }
}

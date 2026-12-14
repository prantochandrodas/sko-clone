<?php

namespace App\Http\Requests\Admin;

use App\Models\Organization;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrganizationStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('organizations.status') ?? false;
    }

    /** @return array<string, array<mixed>> */
    public function rules(): array
    {
        return ['status' => ['required', Rule::in(Organization::STATUSES)], 'reason' => ['nullable', 'string', 'max:300']];
    }

    protected function getRedirectUrl(): string
    {
        return route('admin.organizations.activation', ['selected' => $this->route('organization')->getKey()]);
    }
}

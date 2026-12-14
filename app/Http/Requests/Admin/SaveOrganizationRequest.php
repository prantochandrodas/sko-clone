<?php

namespace App\Http\Requests\Admin;

use App\Helpers\UserAccess;
use App\Models\Organization;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveOrganizationRequest extends FormRequest
{
    public function authorize(): bool
    {
        if ($this->isMethod('post') && UserAccess::restricted($this->user())) {
            return false;
        }

        return $this->user()?->can($this->isMethod('post') ? 'organizations.create' : 'organizations.edit') ?? false;
    }

    public function rules(): array
    {
        return [
            'name_bn' => ['required', 'string', 'max:255'], 'name_en' => ['required', 'string', 'max:255'], 'acronym' => ['required', 'string', 'max:30'],
            'code' => ['required', 'string', 'max:50', Rule::unique(Organization::class)->ignore($this->route('organization'))],
            'type' => ['required', 'string', Rule::exists('organization_types', 'code')], 'established_at' => ['nullable', 'date', 'before_or_equal:today'],
            'registration_number' => ['nullable', 'string', 'max:255'], 'address' => ['nullable', 'string', 'max:2000'],
            'description_bn' => ['nullable', 'string', 'max:2000'], 'description_en' => ['nullable', 'string', 'max:2000'],
            'email' => ['nullable', 'email', 'max:255'], 'phone' => ['nullable', 'string', 'max:30'], 'website' => ['nullable', 'url:http,https', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_logo' => ['sometimes', 'boolean'],
            'show_on_website' => ['sometimes', 'boolean'],
            'settings' => ['sometimes', 'array:online_registration,auto_id_card,online_renewal,notifications'],
            'settings.*' => ['boolean'],
        ];
    }
}

<?php

namespace App\Http\Requests\Admin;

use App\Models\SystemSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSystemSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('settings.edit') ?? false;
    }

    protected function prepareForValidation(): void
    {
        $features = [];
        foreach (array_keys(SystemSetting::FEATURES) as $feature) {
            $features[$feature] = $this->boolean('features.' . $feature);
        }

        $this->merge([
            'features' => $features,
            'auto_approve_membership' => $this->boolean('auto_approve_membership'),
            'remove_logo' => $this->boolean('remove_logo'),
            'remove_favicon' => $this->boolean('remove_favicon'),
            'remove_banner' => $this->boolean('remove_banner'),
        ]);
    }

    public function rules(): array
    {
        return [
            'system_name' => ['required', 'string', 'max:150'],
            'short_name' => ['required', 'string', 'max:30'],
            'system_email' => ['nullable', 'email', 'max:255'],
            'system_phone' => ['nullable', 'string', 'max:30'],
            'slogan_bn' => ['nullable', 'string', 'max:255'],
            'slogan_en' => ['nullable', 'string', 'max:255'],
            'default_organization' => ['required', 'string', 'max:150'],
            'timezone' => ['required', Rule::in(\DateTimeZone::listIdentifiers(\DateTimeZone::ALL_WITH_BC))],
            'locale' => ['required', Rule::in(['bn', 'en'])],
            'date_format' => ['required', Rule::in(['d M Y', 'd/m/Y', 'Y-m-d'])],
            'time_format' => ['required', Rule::in(['h:i A', 'H:i'])],
            'currency' => ['required', Rule::in(['BDT', 'USD', 'EUR'])],
            'website_title' => ['required', 'string', 'max:150'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'keywords' => ['nullable', 'string', 'max:500'],
            'membership_prefix' => ['required', 'string', 'max:20'],
            'membership_fee' => ['required', 'numeric', 'min:0'],
            'membership_duration' => ['required', 'integer', 'between:1,120'],
            'renewal_reminder_days' => ['required', 'integer', 'between:0,365'],
            'auto_approve_membership' => ['required', 'boolean'],
            'registration_oath_bn' => ['required', 'string', 'max:5000'],
            'registration_oath_en' => ['required', 'string', 'max:5000'],
            'per_page' => ['required', 'integer', Rule::in([10, 25, 50, 100])],
            'default_view' => ['required', Rule::in(['table', 'grid'])],
            'log_retention_days' => ['required', 'integer', 'between:1,3650'],
            'features' => ['required', 'array:' . implode(',', array_keys(SystemSetting::FEATURES))],
            'features.*' => ['required', 'boolean'],
            'logo' => ['bail', 'nullable', 'image', 'mimes:jpg,jpeg,png', 'extensions:jpg,jpeg,png', 'max:2048'],
            'favicon' => ['bail', 'nullable', 'image', 'mimes:png', 'extensions:png'],
            'banner' => ['bail', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:5120'],
            'remove_logo' => ['required', 'boolean'],
            'remove_favicon' => ['required', 'boolean'],
            'remove_banner' => ['required', 'boolean'],
        ];
    }
}

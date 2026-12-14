<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;

class SavePermissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('permissions.edit') ?? false;
    }

    public function rules(): array
    {
        return [
            'group_name' => ['nullable', 'string', 'max:150'],
            'name_bn' => ['nullable', 'string', 'max:150'],
            'details_bn' => ['nullable', 'string', 'max:2000'],
            'name' => [
                'required', 'string', 'max:100', 'regex:/^[a-z][a-z0-9]*(?:[._-][a-z0-9]+)*$/',
                Rule::unique(Permission::class, 'name')->where('guard_name', 'web')->ignore($this->route('permission')),
            ],
        ];
    }
}

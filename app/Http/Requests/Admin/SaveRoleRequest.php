<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SaveRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can($this->isMethod('post') ? 'roles.create' : 'roles.edit') ?? false;
    }

    public function rules(): array
    {
        $nameRules = [
            'required', 'string', 'max:100',
            Rule::unique(Role::class, 'name')->where('guard_name', 'web')->ignore($this->route('role')),
        ];

        if (! $this->user()?->hasRole('superadmin')) {
            $nameRules[] = Rule::notIn(['superadmin']);
        }

        return [
            'name' => $nameRules,
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => ['required', 'string', 'distinct', Rule::exists(Permission::class, 'name')->where('guard_name', 'web')],
        ];
    }
}

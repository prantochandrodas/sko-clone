<?php

namespace App\Http\Requests\Admin;

use App\Helpers\UserAccess;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Spatie\Permission\Models\Role;

class SaveUserRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        foreach (UserAccess::ASSIGNMENT_FIELDS as $field) {
            $value = $this->input($field);
            if (is_string($value)) {
                $identifiers = json_decode($value, true);
                if (is_array($identifiers) && array_is_list($identifiers)) {
                    $this->merge([$field => $identifiers]);
                }
            }
        }
    }

    public function authorize(): bool
    {
        $actor = $this->user();
        $target = $this->route('user');

        return $actor && $actor->can($this->isMethod('post') ? 'users.create' : 'users.edit')
            && ! UserAccess::restricted($actor)
            && (! $target?->hasRole('superadmin') || $actor->hasRole('superadmin'));
    }

    public function rules(): array
    {
        $user = $this->route('user');
        $assign = $this->user()->can('users.assign-roles') && (! $user?->is($this->user()) || $this->user()->hasRole('superadmin'));

        $rules = [
            'name' => ['required', 'string', 'max:150'], 'name_bn' => ['nullable', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', Rule::unique(User::class)->ignore($user)],
            'username' => ['required', 'regex:/\A[\pL\pN_.-]+\z/u', 'max:50', Rule::unique(User::class)->ignore($user)],
            'phone' => ['nullable', 'string', 'regex:/^(?:\+?88)?01[3-9][0-9]{8}$/', Rule::unique(User::class)->ignore($user)],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:5', 'max:255', 'confirmed'],
            'gender' => ['nullable', Rule::in(['male', 'female', 'other', 'পুরুষ', 'নারী', 'অন্যান্য'])],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'], 'blood_group' => ['nullable', Rule::in(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'])],
            'nid' => ['nullable', 'regex:/^(?:[0-9]{10}|[0-9]{13}|[0-9]{17})$/'],
            'designation' => ['nullable', 'string', 'max:150'], 'address' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in(['active', 'pending', 'suspended', 'inactive'])], 'change_password' => ['sometimes', 'boolean'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'], 'remove_photo' => ['sometimes', 'boolean'],
            'roles' => [$assign ? 'sometimes' : 'prohibited', 'array'],
            'roles.*' => ['string', 'distinct', Rule::exists(Role::class, 'name')->where('guard_name', 'web')],
            'permissions' => ['prohibited'],
            'access_scope' => [$assign ? 'required' : 'prohibited', Rule::in(['all', 'selected'])],
            'assignment_mode' => ['prohibited'], 'area_ids' => ['prohibited'],
            'selection_modes' => [$assign ? 'sometimes' : 'prohibited', 'array:organizations,divisions,districts,upazilas,metropolitans,units'],
            'selection_modes.*' => [Rule::in(['single', 'multiple'])],
            'organization_ids' => [$assign ? 'sometimes' : 'prohibited', 'array'], 'organization_ids.*' => ['integer', 'distinct', 'exists:organizations,id'],
            'committee_ids' => [$assign ? 'sometimes' : 'prohibited', 'array'], 'committee_ids.*' => ['integer', 'distinct', 'exists:committees,id'],
            'unit_ids' => [$assign ? 'sometimes' : 'prohibited', 'array'], 'unit_ids.*' => ['integer', 'distinct', 'exists:organization_units,id'],
        ];
        foreach (UserAccess::GEOGRAPHY_FIELDS as $field => $type) {
            $rules[$field] = [$assign ? 'sometimes' : 'prohibited', 'array'];
            $rules[$field.'.*'] = ['integer', 'distinct', Rule::exists('geographic_areas', 'id')->where('type', $type)];
        }

        return $rules;
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty() || ! $this->user()->can('users.assign-roles') || ($this->route('user')?->is($this->user()) && ! $this->user()->hasRole('superadmin'))) {
                return;
            }
            $actor = $this->user();
            $roles = $this->input('roles', []);
            abort_if(in_array('superadmin', $roles, true) && ! $actor->hasRole('superadmin'), 403);
            abort_if($this->route('user')?->is($actor) && ! $actor->hasRole('superadmin'), 403);
            if (! $actor->hasRole('superadmin')) {
                $granted = Role::query()->whereIn('name', $roles)->where('guard_name', 'web')->with('permissions')->get()->flatMap->permissions->pluck('name');
                abort_if($granted->diff($actor->getAllPermissions()->pluck('name'))->isNotEmpty(), 403);
            }
            if ($this->input('access_scope') !== 'selected' || in_array('superadmin', $roles, true)) {
                return;
            }
            $count = 0;
            foreach (UserAccess::ASSIGNMENT_FIELDS as $group => $field) {
                $selected = $this->input($field, []);
                $count += count($selected);
                if ($this->input('selection_modes.'.$group) === 'single' && count($selected) > 1) {
                    $validator->errors()->add($field, ui('Choose one item in single selection mode'));
                }
            }
            if ($count === 0) {
                $validator->errors()->add('access_scope', ui('Select at least one organization or committee'));
            }
        }];
    }
}

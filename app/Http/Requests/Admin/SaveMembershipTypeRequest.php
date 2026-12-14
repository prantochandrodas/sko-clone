<?php

namespace App\Http\Requests\Admin;

use App\Models\MembershipType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveMembershipTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can($this->isMethod('post') ? 'membership-types.create' : 'membership-types.edit') ?? false;
    }

    public function rules(): array
    {
        $type = $this->route('membership_type');

        return [
            'code' => ['required', 'string', 'max:20', 'regex:/^[a-z][a-z0-9_-]*$/', Rule::unique(MembershipType::class)->ignore($type), Rule::when($type !== null, fn() => [Rule::in([$type->code])])],
            'name_bn' => ['required', 'string', 'max:150', Rule::unique(MembershipType::class)->ignore($type)],
            'name_en' => ['required', 'string', 'max:150', Rule::unique(MembershipType::class)->ignore($type)],
            'subtitle_bn' => ['nullable', 'string', 'max:1000'],
            'subtitle_en' => ['nullable', 'string', 'max:1000'],
            'icon' => ['nullable', 'string', 'max:80', 'regex:/\A(?:(?:solid|regular|brands):fa-[a-z0-9-]+|fa-(?:solid|regular|brands)\s+fa-[a-z0-9-]+)\z/'],
            'color_class' => ['required', Rule::in(array_keys(MembershipType::COLOR_CLASSES))],
            'sort_order' => ['required', 'integer', 'min:0', 'max:100000'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}

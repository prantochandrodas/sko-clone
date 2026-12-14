<?php

namespace App\Http\Requests\Admin;

use App\Models\CentralInstructionCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveCentralInstructionCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name_bn' => ['required', 'string', 'max:150'],
            'name_en' => ['required', 'string', 'max:150'],
            'badge_bn' => ['nullable', 'string', 'max:80'],
            'badge_en' => ['nullable', 'string', 'max:80'],
            'badge_class' => ['required', Rule::in(array_keys(CentralInstructionCategory::BADGE_CLASSES))],
            'icon' => ['nullable', 'string', 'max:80', 'regex:/\A(?:(?:solid|regular|brands):fa-[a-z0-9-]+|fa-(?:solid|regular|brands)\s+fa-[a-z0-9-]+)\z/'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:100000'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function normalizedIcon(): string
    {
        $icon = (string) ($this->validated('icon') ?: 'fa-regular fa-file-lines');
        if (preg_match('/\A(solid|regular|brands):(fa-[a-z0-9-]+)\z/', $icon, $matches)) {
            return 'fa-'.$matches[1].' '.$matches[2];
        }

        return $icon;
    }
}

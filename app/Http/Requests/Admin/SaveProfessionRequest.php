<?php

namespace App\Http\Requests\Admin;

use App\Models\Profession;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveProfessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can($this->isMethod('post') ? 'professions.create' : 'professions.edit') ?? false;
    }

    public function rules(): array
    {
        return [
            'name_bn' => ['required', 'string', 'max:150', Rule::unique(Profession::class)->ignore($this->route('profession'))],
            'name_en' => ['required', 'string', 'max:150', Rule::unique(Profession::class)->ignore($this->route('profession'))],
        ];
    }
}

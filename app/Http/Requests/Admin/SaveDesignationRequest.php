<?php

namespace App\Http\Requests\Admin;

use App\Models\Designation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveDesignationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can($this->isMethod('post') ? 'designations.create' : 'designations.edit') ?? false;
    }

    public function rules(): array
    {
        return [
            'name_bn' => ['required', 'string', 'max:150', Rule::unique(Designation::class)->ignore($this->route('designation'))],
            'name_en' => ['required', 'string', 'max:150', Rule::unique(Designation::class)->ignore($this->route('designation'))],
        ];
    }
}

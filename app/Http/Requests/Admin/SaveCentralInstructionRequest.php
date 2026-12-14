<?php

namespace App\Http\Requests\Admin;

use App\Models\CentralInstruction;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveCentralInstructionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'central_instruction_category_id' => ['required', 'integer', 'exists:central_instruction_categories,id'],
            'organization_id' => ['nullable', 'integer', 'exists:organizations,id'],
            'target_scope' => ['required', Rule::in(array_keys(CentralInstruction::TARGET_SCOPES))],
            'title_bn' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],
            'reference_no' => ['required', 'string', 'max:120'],
            'description_bn' => ['nullable', 'string', 'max:50000'],
            'description_en' => ['nullable', 'string', 'max:50000'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
            'issued_date' => ['required', 'date_format:Y-m-d'],
            'instruction_status' => ['required', Rule::in(array_keys(CentralInstruction::STATUSES))],
            'is_important' => ['required', 'boolean'],
            'is_new' => ['required', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:100000'],
            'is_active' => ['required', 'boolean'],
            'remove_file' => ['nullable', 'boolean'],
        ];
    }
}

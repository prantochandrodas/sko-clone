<?php

namespace App\Http\Requests\Member;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMemberProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'phone' => ['required', 'string', 'max:30'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'blood_group' => ['nullable', Rule::in(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'])],
            'qualification' => ['nullable', 'string', 'max:255'],
            'institution' => ['nullable', 'string', 'max:255'],
            'workplace' => ['nullable', 'string', 'max:255'],
            'work_experience' => ['nullable', 'string', 'max:255'],
            'index_number' => ['nullable', 'string', 'max:100'],
            'job_status' => ['nullable', 'string', 'max:50'],
            'profession_id' => ['nullable', 'integer', 'exists:professions,id'],
            'designation_id' => ['nullable', 'integer', 'exists:designations,id'],
            'present_village' => ['nullable', 'string', 'max:255'],
            'present_post_office' => ['nullable', 'string', 'max:255'],
            'division_id' => ['nullable', 'integer', 'exists:geographic_areas,id'],
            'district_id' => ['nullable', 'integer', 'exists:geographic_areas,id'],
            'upazila_id' => ['nullable', 'integer', 'exists:geographic_areas,id'],
            'address' => ['nullable', 'string', 'max:1000'],
            'permanent_village' => ['nullable', 'string', 'max:255'],
            'permanent_post_office' => ['nullable', 'string', 'max:255'],
            'permanent_division_id' => ['nullable', 'integer', 'exists:geographic_areas,id'],
            'permanent_district_id' => ['nullable', 'integer', 'exists:geographic_areas,id'],
            'permanent_upazila_id' => ['nullable', 'integer', 'exists:geographic_areas,id'],
            'permanent_address' => ['nullable', 'string', 'max:1000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}

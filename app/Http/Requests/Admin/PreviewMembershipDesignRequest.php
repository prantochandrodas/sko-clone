<?php

namespace App\Http\Requests\Admin;

use App\Helpers\MembershipTypes;
use App\Http\Controllers\Admin\MemberController;
use App\Models\Designation;
use App\Models\GeographicArea;
use App\Models\Profession;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PreviewMembershipDesignRequest extends FormRequest
{
    public function authorize(): bool
    {
        $screen = MemberController::SCREENS[$this->route('screen')] ?? null;

        return $screen && ($this->user()?->can($screen['permission']) ?? false);
    }

    public function rules(): array
    {
        $form = $this->isMemberForm();

        $geographyRules = [];
        if ($form) {
            $areas = GeographicArea::query()->where('status', 'active')->get(['id', 'type', 'parent_id'])->groupBy('type');
            foreach (['division', 'district', 'upazila', 'metropolitan'] as $type) {
                $options = $areas->get($type, collect());
                $parentField = match ($type) {
                    'district', 'metropolitan' => 'division_id',
                    'upazila' => 'district_id',
                    default => null,
                };
                if ($parentField !== null) {
                    $options = $this->filled($parentField) ? $options->where('parent_id', $this->input($parentField)) : collect();
                }
                $geographyRules[$type.'_id'] = ['nullable', 'integer', Rule::in($options->pluck('id')->all())];
            }
        }

        return [
            ...$geographyRules,
            'operation' => ['nullable', Rule::in(['save', 'import', 'upload', 'decision', 'payment', 'status', 'verify', 'membership'])],
            'name_bn' => [$form ? 'required' : 'nullable', 'string', 'max:150'], 'name_en' => [$form ? 'required' : 'nullable', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:255'], 'phone' => ['nullable', 'string', 'max:20'], 'nid' => ['nullable', 'string', 'max:17'],
            'gender' => ['nullable', Rule::in(['male', 'female', 'other'])], 'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'blood_group' => ['nullable', Rule::in(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'])],
            'address' => ['nullable', 'string', 'max:1000'], 'permanent_address' => ['nullable', 'string', 'max:1000'],
            'father_name' => ['nullable', 'string', 'max:150'], 'mother_name' => ['nullable', 'string', 'max:150'],
            'whatsapp' => ['nullable', 'string', 'max:20'], 'qualification' => ['nullable', 'string', 'max:150'], 'institution' => ['nullable', 'string', 'max:150'],
            'profession_id' => ['nullable', 'integer', Rule::exists(Profession::class, 'id')],
            'designation_id' => ['nullable', 'integer', Rule::exists(Designation::class, 'id')],
            'workplace' => ['nullable', 'string', 'max:150'], 'work_experience' => ['nullable', 'string', 'max:150'],
            'organization' => ['nullable', Rule::in(['BSTA', 'BTA', 'BPS', 'SKO', 'MTS', 'KTS'])],
            'member_type' => ['nullable', Rule::in(app(MembershipTypes::class)->all()->pluck('code')->all())],
            'nid_softcopy' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'import_file' => ['required_if:operation,import', 'file', 'mimes:csv,txt,xlsx', 'max:10240'],
            'document_file' => ['required_if:operation,upload', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'document_type' => ['required_if:operation,upload', Rule::in(['nid', 'academic', 'appointment', 'service', 'photo', 'teaching'])],
            'remarks' => ['required_if:decision,correction,reject', 'nullable', 'string', 'max:1000'],
            'decision' => ['required_if:operation,decision,payment', Rule::in(['approve', 'verify', 'correction', 'reject'])],
            'starts_at' => ['nullable', 'date'], 'expires_at' => ['nullable', 'date', 'after:starts_at'],
            'status_action' => ['required_if:operation,status', Rule::in(['renew', 'suspend', 'reactivate', 'cancel'])],
        ];
    }

    protected function isMemberForm(): bool
    {
        return in_array($this->route('screen'), ['person-create', 'person-edit'], true) && $this->input('operation') !== 'import';
    }
}

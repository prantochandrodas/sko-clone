<?php

namespace App\Http\Requests\Frontend;

use App\Helpers\MembershipTypes;
use App\Models\Designation;
use App\Models\GeographicArea;
use App\Models\Member;
use App\Models\Organization;
use App\Models\Profession;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterMemberRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<mixed>>
     */
    public function rules(): array
    {
        $rules = [
            'name_bn' => ['required', 'string', 'max:150'],
            'name_en' => ['required', 'string', 'max:150'],
            'father_name' => ['required', 'string', 'max:150'],
            'mother_name' => ['required', 'string', 'max:150'],
            'gender' => ['required', Rule::in(['male', 'female', 'other'])],
            'birth_date' => ['required', 'date', 'before_or_equal:today'],
            'blood_group' => ['nullable', Rule::in(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'])],
            'nid' => ['required', 'string', 'regex:/\A(?:[0-9]{10}|[0-9]{13}|[0-9]{17})\z/', Rule::unique(Member::class, 'nid')],
            'phone' => ['required', 'regex:/\A(?:\+?88)?01[3-9][0-9]{8}\z/', Rule::unique(User::class, 'phone')],
            'whatsapp' => ['nullable', 'regex:/\A(?:\+?88)?01[3-9][0-9]{8}\z/'],
            'email' => ['required', 'email', 'max:255', Rule::unique(User::class, 'email')],
            'password' => ['required', 'string', 'min:8', 'max:4096', 'confirmed'],
            'password_confirmation' => ['required', 'string', 'max:4096'],
            'institution' => ['required', 'string', 'max:150'],
            'qualification' => ['nullable', 'string', 'max:150'],
            'profession_id' => ['nullable', 'integer', Rule::exists(Profession::class, 'id')],
            'designation_id' => ['nullable', 'integer', Rule::exists(Designation::class, 'id')],
            'workplace' => ['nullable', 'string', 'max:150'],
            'work_experience' => ['nullable', 'string', 'max:150'],
            'index_number' => ['nullable', 'string', 'max:50'],
            'job_status' => ['nullable', Rule::in(['working', 'retired'])],
            'current_organizational_post' => ['nullable', 'string', 'max:150'],
            'previous_organizational_post' => ['nullable', 'string', 'max:150'],
            'address' => ['nullable', 'string', 'max:1000'],
            'permanent_address' => ['nullable', 'string', 'max:1000'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nid_softcopy' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'declaration' => ['accepted'],
            'same_as_current' => ['sometimes', 'boolean'],
            'memberships' => ['nullable', 'array', 'max:50'],
            'memberships.*' => ['array:organization_id,member_type'],
            'memberships.*.organization_id' => ['required', 'integer', 'distinct', Rule::in(Organization::withoutGlobalScope('user-access')->where('status', 'active')->pluck('id')->all())],
            'memberships.*.member_type' => ['nullable', Rule::in(app(MembershipTypes::class)->all()->pluck('code')->all())],
        ];
        $areas = GeographicArea::withoutGlobalScope('user-access')->where('status', 'active')->get(['id', 'type', 'parent_id'])->groupBy('type');
        foreach (['', 'permanent_'] as $prefix) {
            foreach (['division', 'district', 'metropolitan', 'upazila'] as $type) {
                $options = $areas->get($type, collect());
                $parent = match ($type) {
                    'district', 'metropolitan' => $prefix.'division_id',
                    'upazila' => $prefix.'district_id',
                    default => null,
                };
                if ($parent !== null) {
                    $options = $this->filled($parent) ? $options->where('parent_id', $this->input($parent)) : collect();
                }
                $rules[$prefix.$type.'_id'] = ['nullable', 'integer', Rule::in($options->pluck('id')->all())];
            }
        }
        foreach (['present_village', 'present_post_office', 'permanent_village', 'permanent_post_office'] as $field) {
            $rules[$field] = ['nullable', 'string', 'max:150'];
        }

        return $rules;
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'required' => ui(':attribute is required'),
            'confirmed' => ui('The password confirmation does not match'),
            'password.min' => ui('Password must contain at least :min characters'),
            'password.max' => ui('Password must not exceed :max characters'),
            'accepted' => ui('You must accept :attribute'),
            'string' => ui(':attribute must be text'),
            'integer' => ui('Select a valid :attribute'),
            'date' => ui('Enter a valid :attribute'),
            'before_or_equal' => ui(':attribute cannot be in the future'),
            'regex' => ui('Enter a valid :attribute'),
            'email' => ui('Enter a valid :attribute'),
            'unique' => ui(':attribute has already been registered'),
            'in' => ui('Select a valid :attribute'),
            'exists' => ui('Select a valid :attribute'),
            'array' => ui(':attribute contains invalid information'),
            'distinct' => ui('Duplicate selections are not allowed for :attribute'),
            'image' => ui(':attribute must be a valid image'),
            'file' => ui(':attribute must be a valid file'),
            'mimes' => ui(':attribute must use one of these file types: :values'),
            'max' => ui(':attribute must not exceed :max characters'),
            'memberships.max' => ui('Select no more than :max organization memberships'),
            'photo.max' => ui(':attribute must not exceed :max KB'),
            'nid_softcopy.max' => ui(':attribute must not exceed :max KB'),
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        $attributes = [
            'name_bn' => 'পূর্ণ নাম (বাংলা)', 'name_en' => 'পূর্ণ নাম (ইংরেজি)',
            'password' => 'Password', 'password_confirmation' => 'Confirm password',
            'father_name' => 'পিতার নাম', 'mother_name' => 'মাতার নাম',
            'gender' => 'জেন্ডার', 'birth_date' => 'জন্ম তারিখ', 'blood_group' => 'রক্তের গ্রুপ',
            'nid' => 'জাতীয় পরিচয়পত্র (NID) নম্বর', 'phone' => 'মোবাইল নম্বর', 'whatsapp' => 'হোয়াটসঅ্যাপ নম্বর',
            'email' => 'ইমেইল', 'institution' => 'শিক্ষা প্রতিষ্ঠানের নাম', 'qualification' => 'সর্বোচ্চ শিক্ষাগত যোগ্যতা',
            'profession_id' => 'পেশা', 'designation_id' => 'পদবি', 'workplace' => 'কর্মস্থল',
            'work_experience' => 'কর্ম অভিজ্ঞতা', 'index_number' => 'ইনডেক্স নম্বর', 'job_status' => 'চাকরির অবস্থা',
            'current_organizational_post' => 'সাংগঠনিক পদবী (বর্তমান)', 'previous_organizational_post' => 'সাংগঠনিক পদবী (পূর্বের)',
            'address' => 'বর্তমান ঠিকানা', 'permanent_address' => 'স্থায়ী ঠিকানা',
            'present_village' => 'ওয়ার্ড / গ্রাম', 'permanent_village' => 'ওয়ার্ড / গ্রাম',
            'present_post_office' => 'ডাকঘর', 'permanent_post_office' => 'ডাকঘর',
            'photo' => 'সদস্যের ছবি', 'nid_softcopy' => 'NID সফটকপি', 'declaration' => 'শপথ ও ঘোষণা',
            'memberships' => 'Organization memberships', 'memberships.*' => 'Organization memberships',
            'memberships.*.organization_id' => 'সংগঠন', 'memberships.*.member_type' => 'সদস্যপদের ধরন',
        ];
        foreach (['', 'permanent_'] as $prefix) {
            foreach (['division' => 'বিভাগ', 'district' => 'জেলা', 'metropolitan' => 'মহানগর', 'upazila' => 'উপজেলা / থানা'] as $type => $label) {
                $attributes[$prefix.$type.'_id'] = $label;
            }
        }

        return array_map(fn (string $label): string => ui($label), $attributes);
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => mb_strtolower(trim($this->input('email')))]);
        }
        if ($this->boolean('same_as_current')) {
            $copied = [];
            foreach (['present_village' => 'permanent_village', 'present_post_office' => 'permanent_post_office', 'address' => 'permanent_address', 'division_id' => 'permanent_division_id', 'district_id' => 'permanent_district_id', 'metropolitan_id' => 'permanent_metropolitan_id', 'upazila_id' => 'permanent_upazila_id'] as $source => $destination) {
                $copied[$destination] = $this->input($source);
            }
            $this->merge($copied);
        }
        foreach (['nid', 'phone', 'whatsapp', 'index_number'] as $field) {
            if (is_string($this->input($field))) {
                $this->merge([$field => strtr(trim($this->input($field)), array_combine(mb_str_split('০১২৩৪৫৬৭৮৯'), range(0, 9)))]);
            }
        }
        if (is_array($this->input('memberships'))) {
            $this->merge(['memberships' => array_values(array_filter($this->input('memberships'), fn ($row): bool => ! is_array($row) || filled($row['organization_id'] ?? null) || filled($row['member_type'] ?? null)))]);
        }
    }
}

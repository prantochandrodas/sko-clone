<?php

namespace App\Http\Requests\Admin;

use App\Helpers\MembershipTypes;
use App\Models\GeographicArea;
use App\Models\Member;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class SaveMemberRequest extends PreviewMembershipDesignRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can($this->route('member') ? 'persons.edit' : 'persons.create') ?? false;
    }

    protected function isMemberForm(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $trimmed = trim($this->input('email'));
            $this->merge(['email' => $trimmed === '' ? null : mb_strtolower($trimmed)]);
        }

        if ($this->boolean('same_as_current')) {
            $copied = [];
            foreach ([
                'present_village' => 'permanent_village',
                'present_post_office' => 'permanent_post_office',
                'address' => 'permanent_address',
                'division_id' => 'permanent_division_id',
                'district_id' => 'permanent_district_id',
                'metropolitan_id' => 'permanent_metropolitan_id',
                'upazila_id' => 'permanent_upazila_id',
            ] as $source => $destination) {
                $copied[$destination] = $this->input($source);
            }
            $this->merge($copied);
        }

        foreach (['nid', 'phone', 'whatsapp', 'index_number'] as $field) {
            if (is_string($this->input($field))) {
                $this->merge([$field => strtr(trim($this->input($field)), array_combine(mb_str_split('০১২৩৪৫৬৭৮৯'), range(0, 9)))]);
            }
        }

        if (! $this->has('memberships') && ! $this->has('memberships_present') && ($this->filled('organization_id') || $this->filled('member_type'))) {
            $this->merge(['memberships' => [['organization_id' => $this->input('organization_id'), 'member_type' => $this->input('member_type')]]]);
        }
        if (is_array($this->input('memberships'))) {
            $this->merge(['memberships' => array_filter($this->input('memberships'), fn ($row): bool => ! is_array($row) || filled($row['organization_id'] ?? null) || filled($row['member_type'] ?? null))]);
        }
    }

    public function rules(): array
    {
        $member = $this->route('member');
        $existingOrganizations = $member?->organizations()->pluck('organizations.id')->all() ?? [];
        $organizations = Organization::query()->where('status', 'active')->pluck('id')->merge($existingOrganizations)->unique()->all();

        $existingAreas = $member
            ? array_filter($member->only(['division_id', 'district_id', 'upazila_id', 'metropolitan_id', 'permanent_division_id', 'permanent_district_id', 'permanent_upazila_id', 'permanent_metropolitan_id']))
            : [];
        $areas = GeographicArea::query()->where('status', 'active')->get(['id', 'type', 'parent_id'])
            ->merge($existingAreas !== [] ? GeographicArea::withoutGlobalScope('user-access')->whereIn('id', $existingAreas)->get(['id', 'type', 'parent_id']) : collect())
            ->groupBy('type');

        $geographyRules = [];
        foreach (['', 'permanent_'] as $prefix) {
            foreach (['division', 'district', 'upazila', 'metropolitan'] as $type) {
                $options = $areas->get($type, collect());
                $parent = match ($type) {
                    'district', 'metropolitan' => $prefix.'division_id',
                    'upazila' => $prefix.'district_id',
                    default => null,
                };
                if ($parent !== null) {
                    $options = $this->filled($parent) ? $options->where('parent_id', $this->input($parent)) : collect();
                }
                $geographyRules[$prefix.$type.'_id'] = ['nullable', 'integer', Rule::in($options->pluck('id')->all())];
            }
        }

        $linkingUser = $this->filled('password') || $member?->user_id !== null;

        return [
            ...Arr::only(parent::rules(), [...Member::FORM_FIELDS, 'photo', 'nid_softcopy']),
            ...$geographyRules,
            'email' => [
                $this->filled('password') && ! $member?->user_id ? 'required' : 'nullable',
                'email',
                'max:255',
                ...($linkingUser ? [Rule::unique(User::class, 'email')->ignore($member?->user_id)] : []),
            ],
            'phone' => [
                'nullable',
                'string',
                'max:20',
                ...($linkingUser && $this->filled('phone') ? [Rule::unique(User::class, 'phone')->ignore($member?->user_id)] : []),
            ],
            'password' => ['nullable', 'string', 'min:8', 'max:4096', 'confirmed'],
            'password_confirmation' => ['nullable', 'string', 'max:4096', 'required_with:password'],
            'index_number' => ['nullable', 'string', 'max:50'],
            'job_status' => ['nullable', Rule::in(['working', 'retired'])],
            'current_organizational_post' => ['nullable', 'string', 'max:150'],
            'previous_organizational_post' => ['nullable', 'string', 'max:150'],
            'present_village' => ['nullable', 'string', 'max:150'],
            'present_post_office' => ['nullable', 'string', 'max:150'],
            'permanent_village' => ['nullable', 'string', 'max:150'],
            'permanent_post_office' => ['nullable', 'string', 'max:150'],
            'same_as_current' => ['sometimes', 'boolean'],
            'organization_id' => ['nullable', 'integer', Rule::in($organizations)],
            'status' => ['sometimes', Rule::in(Member::STATUSES)],
            'nid' => ['nullable', 'string', 'max:17', Rule::unique(Member::class)->ignore($member)],
            'memberships' => ['nullable', 'array', 'max:50'],
            'memberships.*' => ['array:organization_id,member_type'],
            'memberships.*.organization_id' => ['required', 'integer', 'distinct', Rule::in($organizations)],
            'member_type' => ['nullable', Rule::in(app(MembershipTypes::class)->all()->pluck('code')->all())],
            'memberships.*.member_type' => ['nullable', Rule::in(app(MembershipTypes::class)->all()->pluck('code')->all())],
        ];
    }
}

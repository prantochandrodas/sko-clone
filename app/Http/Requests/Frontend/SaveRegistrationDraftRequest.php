<?php

namespace App\Http\Requests\Frontend;

use App\Models\Member;

class SaveRegistrationDraftRequest extends RegisterMemberRequest
{
    /** @return array<string, array<mixed>> */
    public function rules(): array
    {
        $rules = [];
        foreach (array_diff(Member::FORM_FIELDS, ['status', 'organization_id', 'member_type']) as $field) {
            $rules[$field] = str_ends_with($field, '_id')
                ? ['nullable', 'integer']
                : ['nullable', 'string', 'max:1000'];
        }

        return [
            ...$rules,
            'same_as_current' => ['sometimes', 'boolean'],
            'memberships' => ['nullable', 'array', 'max:50'],
            'memberships.*' => ['array:organization_id,member_type'],
            'memberships.*.organization_id' => ['nullable', 'integer'],
            'memberships.*.member_type' => ['nullable', 'string', 'max:20'],
        ];
    }
}

<?php

namespace App\Http\Requests\Frontend;

use App\Models\Member;
use App\Models\User;
use Illuminate\Validation\Rule;

class CorrectMemberRequest extends RegisterMemberRequest
{
    public function authorize(): bool
    {
        return $this->user('member')?->member?->canCorrectInformation() ?? false;
    }

    public function rules(): array
    {
        $rules = parent::rules();
        foreach (array_keys($rules) as $field) {
            if (in_array($field, ['password', 'password_confirmation'], true) || str_starts_with($field, 'memberships')) {
                unset($rules[$field]);
            }
        }
        $member = $this->user('member')->member;
        $rules['nid'] = ['required', 'string', 'regex:/\A(?:[0-9]{10}|[0-9]{13}|[0-9]{17})\z/', Rule::unique(Member::class, 'nid')->ignore($member)];
        $rules['email'] = ['required', 'email', 'max:255', Rule::unique(User::class, 'email')->ignore($this->user('member')->id)];
        $rules['phone'] = ['required', 'regex:/\A(?:\+?88)?01[3-9][0-9]{8}\z/', Rule::unique(User::class, 'phone')->ignore($this->user('member')->id)];
        $rules['photo'][0] = 'nullable';

        return $rules;
    }
}

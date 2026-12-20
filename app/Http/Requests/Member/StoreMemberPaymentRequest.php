<?php

namespace App\Http\Requests\Member;

use App\Models\MembershipPayment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMemberPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'organization_id' => ['nullable', 'integer', 'exists:organizations,id'],
            'member_type' => ['nullable', 'string', 'max:50'],
            'amount' => ['required', 'numeric', 'min:1', 'max:1000000'],
            'payment_method' => ['required', Rule::in(MembershipPayment::METHODS)],
            'transaction_id' => ['required', 'string', 'max:100', 'unique:membership_payments,transaction_id'],
            'date' => ['nullable', 'date_format:Y-m-d'],
        ];
    }
}

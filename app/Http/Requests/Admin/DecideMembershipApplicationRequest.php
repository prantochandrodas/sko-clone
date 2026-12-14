<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DecideMembershipApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('membership-applications.decide') ?? false;
    }

    public function rules(): array
    {
        return [
            'applications' => [$this->routeIs('admin.membership-applications.bulk') ? 'required' : 'nullable', 'array', 'min:1', 'max:100'],
            'applications.*' => ['required', 'string', 'distinct', 'regex:/\A[1-9][0-9]*:[1-9][0-9]*\z/'],
            'decision' => ['required', Rule::in(['under-review', 'approve', 'correction', 'reject'])],
            'remarks' => ['required_if:decision,correction,reject', 'nullable', 'string', 'max:1000'],
            'starts_at' => ['nullable', 'date', 'required_with:expires_at'],
            'expires_at' => ['nullable', 'date', 'required_with:starts_at', Rule::when($this->filled('starts_at'), ['after:starts_at'])],
        ];
    }
}

<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('login'))) {
            $this->merge(['login' => Str::lower(trim($this->input('login')))]);
        }
    }

    public function rules(): array
    {
        return [
            'login' => ['required', 'string', 'max:254'],
            'password' => ['required', 'string', 'max:4096'],
            'remember' => ['sometimes', 'boolean'],
            'login_tab' => ['nullable', 'in:member,officer'],
        ];
    }

    public function messages(): array
    {
        return [
            'login.required' => ui('ইমেইল অথবা ইউজারনেম লিখুন।'),
            'password.required' => ui('পাসওয়ার্ড লিখুন।'),
        ];
    }
}

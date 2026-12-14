<?php

namespace App\Http\Requests\Frontend;

use App\Models\WebsiteItem;
use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return WebsiteItem::where('type', 'contact')->where('is_active', true)->where('settings->group', 'form')->exists();
    }

    protected function prepareForValidation(): void
    {
        $phone = $this->input('phone');
        if (is_string($phone)) {
            $this->merge(['phone' => strtr(trim($phone), ['০' => '0', '১' => '1', '২' => '2', '৩' => '3', '৪' => '4', '৫' => '5', '৬' => '6', '৭' => '7', '৮' => '8', '৯' => '9'])]);
        }
        if (is_string($this->input('email'))) {
            $this->merge(['email' => strtolower(trim($this->input('email')))]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:20', 'regex:/\A(?:\+?88)?01[3-9][0-9]{8}\z/'],
            'email' => ['nullable', 'email', 'max:255'],
            'subject_id' => ['required', 'integer', Rule::exists('website_items', 'id')->where(fn (Builder $query): Builder => $query->where('type', 'contact')->where('is_active', true)->where('settings->group', 'subject'))],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ];
    }

    public function attributes(): array
    {
        return ['name' => ui('Your name'), 'phone' => ui('Phone'), 'email' => ui('Email'), 'subject_id' => ui('Subject'), 'message' => ui('Message')];
    }
}

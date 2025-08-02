<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubscriptionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'captcha' => 'required|captcha',
            'mail' => [
                'required',
                'email',
                'max:255',
                Rule::unique('subscribers', 'email'),
            ],
            'ip_address' => 'nullable|string',
            'utm_medium' => 'nullable|string',
            'teg' => 'nullable|string',
            'status_id' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'mail.required' => 'Please enter your email address',
            'mail.email' => 'Please enter a valid email address',
            'mail.unique' => 'This email is already subscribed',
            'mail.max' => 'Email address is too long',
            'captcha.required' => 'Enter a captcha',
            'captcha.captcha' => 'Incorrect captcha',
        ];
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'ip_address' => $this->ip(),
        ]);
    }
}

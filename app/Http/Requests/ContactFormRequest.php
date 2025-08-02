<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactFormRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'captcha' => 'required|captcha',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'message' => 'nullable|string',
            'utm_medium' => 'nullable|string',
            'teg' => 'nullable|string',
            'status_id' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'captcha.required' => 'Enter a captcha',
            'captcha.captcha' => 'Incorrect captcha',
        ];
    }
}

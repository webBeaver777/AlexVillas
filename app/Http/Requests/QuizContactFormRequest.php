<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QuizContactFormRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'utm_medium' => 'nullable|string',
            'teg' => 'nullable|string',
            'status_id' => 'nullable|string',
        ];
    }
}

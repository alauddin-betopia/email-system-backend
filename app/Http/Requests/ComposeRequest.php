<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ComposeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'prompt' => 'required|string|min:10|max:5000',
            'tone' => ['required', Rule::in(['professional', 'friendly', 'concise', 'formal'])],
        ];
    }
}

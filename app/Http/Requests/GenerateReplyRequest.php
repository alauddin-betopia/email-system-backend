<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GenerateReplyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'conversation' => 'required|string|min:10|max:50000',
            'tone' => ['required', Rule::in(['professional', 'friendly', 'concise', 'formal'])],
        ];
    }
}

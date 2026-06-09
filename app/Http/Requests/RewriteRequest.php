<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RewriteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'text' => 'required|string|min:3|max:10000',
            'tone' => ['required', Rule::in(['professional', 'friendly', 'concise', 'formal'])],
            'action' => ['required', Rule::in(['rewrite', 'improve_grammar', 'change_tone'])],
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmailSummarizeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'body' => 'required|string|min:10|max:50000',
            'email_id' => 'nullable|integer|exists:emails,id',
            'max_length' => 'nullable|integer|min:50|max:500',
        ];
    }
}

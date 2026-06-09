<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SecretKeysRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {

        return [
            'type' => 'required|in:print,mail,both,ballot',
            'print_attempt_by' => 'nullable|exists:users,id|required_if:type,print,both,ballot',
            'mail_attempt_by'  => 'nullable|exists:users,id|required_if:type,mail,both',
            'device_info'      => 'nullable|string|max:255',
            'uuid'             =>'required'
        ];
    }
}

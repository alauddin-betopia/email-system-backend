<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $contactId = $this->route('id');

        return [
            'email' => 'nullable|email|unique:contacts,email' . ($contactId ? ',' . $contactId : ''),
        ];
    }
}

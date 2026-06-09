<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class CandidateTypeRequest extends FormRequest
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
        $id = $this->route('id') ?? null; // for update route
        return [
            'code' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('candidate_types', 'code')->ignore($id),
            ],
            'uuid' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('candidate_types', 'uuid')->ignore($id),
            ],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('candidate_types', 'name')->ignore($id),
            ],
            'description' => 'nullable|string',
        ];
    }
}

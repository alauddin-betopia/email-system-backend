<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule; // Don't forget to import Rule

class MembershipTypeRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        // Get the ID from the route parameter for update scenarios
        $membershipTypeId = $this->route('id');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                // Unique rule for 'name' column in 'membership_types' table
                // It ignores the current ID during update and only checks against non-soft-deleted records.
                Rule::unique('membership_types', 'name')
                    ->ignore($membershipTypeId) // This will be null for CREATE, and have value for UPDATE
                    ->whereNull('deleted_at'),
            ],
            'fee' => 'required|numeric|min:0', // Assuming fee cannot be negative
            'description' => 'required|string|max:1000', // Example max length for description
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Membership type name is required.',
            'name.unique' => 'This membership type name already exists.',
            'name.string' => 'Membership type name must be a string.',
            'name.max' => 'Membership type name may not be greater than 255 characters.',

            'fee.required' => 'Membership fee is required.',
            'fee.numeric' => 'Membership fee must be a number.',
            'fee.min' => 'Membership fee cannot be negative.',

            'description.required' => 'Description is required.',
            'description.string' => 'Description must be a string.',
            'description.max' => 'Description may not be greater than 1000 characters.',
        ];
    }
}

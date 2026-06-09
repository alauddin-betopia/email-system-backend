<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule; // Don't forget to import Rule
// use Carbon\Carbon; // For date calculations

class MemberRegistrationRequest extends FormRequest
{
    public function authorize()
    {
        // Adjust this based on your application's authorization logic.
        // For example, you might check if the authenticated user has permission to manage member registrations.
        return true;
    }


    public function rules()
    {
        $memberRegistrationId = $this->route('id');
        $eighteenYearsAgo = date('Y-m-d', strtotime('-18 years'));

        // Check the request method
        $isPatch = $this->isMethod('patch') || $this->isMethod('put');

        return [
            'first_name' => [$isPatch ? 'sometimes' : 'required', 'string', 'max:50'],
            'middle_name' => ['nullable', 'string', 'max:50'],
            'last_name'  => [$isPatch ? 'sometimes' : 'required', 'string', 'max:50'],
            'date_of_birth' => ['nullable', 'date'],
            'is_18_or_above' => ['nullable', 'boolean'],
            'gender' => ['nullable', 'string', 'max:20', 'in:male,female,other,prefer_not_to_say'],

            'email' => [
                $isPatch ? 'sometimes' : 'required',
                'email',
                'max:255',
                // Rule::unique('member_registrations', 'email')
                //     ->ignore($memberRegistrationId)
                //     ->whereNull('deleted_at'),
            ],
            'phone' => [$isPatch ? 'sometimes' : 'required', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:200'],
            'national_id' => [
                'nullable',
                'string',
                'max:50',
                // Rule::unique('member_registrations', 'national_id')
                //     ->ignore($memberRegistrationId)
                //     ->whereNull('deleted_at'),
            ],
            'photo_url' => ['nullable', 'file', 'image', 'max:5120'],
            'photo_filename' => ['nullable', 'string', 'max:255'],
            'panel_id' => ['nullable', 'integer', 'exists:panels,id'],
            // 'panel_id' => [$isPatch ? 'sometimes' : 'required', 'integer', 'exists:panels,id'],
            'membership_type_id' => [$isPatch ? 'sometimes' : 'required', 'integer', 'exists:membership_types,id'],
            'status' => ['sometimes', 'string', 'in:registered,disputed,rejected'],
            // 'status' => ['sometimes', 'string', 'in:pending,approved,disputed,rejected'],

            'acknowledged_status' => [$isPatch ? 'sometimes' : 'required', Rule::in([true, false, 'true', 'false', 1, 0, '1', '0'])],
            'drivers_license_number' => [
                'nullable',
                'string',
                'max:50',
                // Rule::unique('member_registrations', 'drivers_license_number')
                //     ->ignore($memberRegistrationId)
                //     ->whereNull('deleted_at'),
            ],
            'drivers_license_expiry' => ['nullable', 'date', 'after_or_equal:today'],
            'payment_date' => ['nullable'],
            'payment_receipt_number' => ['nullable', 'string', 'max:50'],
            'metadata_card' => ['nullable'],
        ];
    }


    public function messages()
    {
        return [
            // General
            'required' => 'The :attribute field is required.',
            'middle_name.string' => 'The middle name must be a string.',
            'middle_name.max' => 'The middle name may not be greater than :max characters.',
            'string' => 'The :attribute must be a string.',
            'max' => 'The :attribute may not be greater than :max characters.',
            'unique' => 'This :attribute is already taken.',
            'integer' => 'The :attribute must be an integer.',
            'exists' => 'The selected :attribute is invalid.',
            'date' => 'The :attribute is not a valid date.',
            'boolean' => 'The :attribute field must be true or false.',
            'url' => 'The :attribute must be a valid URL.',
            'email' => 'The :attribute must be a valid email address.',

            // Specific fields
            'code.unique' => 'This registration code already exists.',
            'uuid.unique' => 'This UUID already exists.',
            'first_name.required' => 'Member\'s first name is required.',
            'last_name.required' => 'Member\'s last name is required.',
            'date_of_birth.before_or_equal' => 'Member must be at least 18 years old.',
            'gender.in' => 'Invalid gender selected. Must be male, female, other, or prefer_not_to_say.',
            'email.unique' => 'This email address is already registered.',
            'phone.required' => 'Phone number is required.',
            'national_id.unique' => 'This ID is already registered.',
            'panel_id.required' => 'A panel must be selected.',
            'membership_type_id.required' => 'A membership type must be selected.',
            'status.in' => 'Invalid status selected. Must be pending, approved, or disputed.',
            'drivers_license_number.unique' => 'This Driver\'s License Number is already registered.',
            'drivers_license_expiry.after_or_equal' => 'Driver\'s License Expiry date cannot be in the past.',
            'payment_date.before_or_equal' => 'Payment date cannot be in the future.',
        ];
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        \Log::error('MemberRegistrationRequest validation failed', [
            'errors' => $validator->errors()->toArray(),
            'input' => $this->except(['photo_url']), // Exclude file from logging
        ]);
        
        throw new \Illuminate\Validation\ValidationException($validator);
    }
}

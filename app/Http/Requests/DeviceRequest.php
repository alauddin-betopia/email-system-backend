<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class DeviceRequest extends FormRequest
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
        $id = $this->route('id');
       return [
        'hostname' => [
            'nullable', 'string', 'max:150',
            Rule::unique('devices', 'hostname')->ignore($id)
        ],
        'ip_address' => [
            'required', 'string', 'max:45',
            // Rule::unique('devices', 'ip_address')->ignore($id)
        ],
        'mac_address' => [
            'required', 'string', 'max:50',
            // Rule::unique('devices', 'mac_address')->ignore($id)
        ],
        'device_type' => 'required|string|max:100',
        'operating_system' => 'required|string|max:100',
        'firebase_id' => 'nullable|string|max:255',
        'status' => 'string|max:50',
        'remarks' => 'nullable|string',
    ];
    }
}

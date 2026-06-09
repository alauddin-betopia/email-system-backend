<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BoothDeviceRequest extends FormRequest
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
        $id = $this->route('device'); // for update route
        return [
            'code' => 'nullable|string|max:100|unique:candidates,code,' . $id,
            'uuid' => 'nullable|string|max:100|unique:candidates,uuid,' . $id,
            'booth_id' => 'required|exists:booths,id',
            'device_id' => 'required|exists:devices,id',
            'note' => 'nullable|string|max:50', 
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ElectionSetupRequest extends FormRequest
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
        $id = $this->route('id') ?? $this->route('election-setup');

        // Detect if it's an update or create
        $isUpdate = in_array($this->method(), ['PUT', 'PATCH']);

        return [
            'code' => [
                'nullable'
            ],
            'uuid' => [
                'nullable'
            ],
            'election_name' => ($isUpdate ? 'sometimes' : 'required') . '|string|max:255',
            'election_date' => ($isUpdate ? 'sometimes' : 'required') . '|date',
            'from_time' => ($isUpdate ? 'sometimes' : 'required') . '|date_format:H:i:s',
            'to_time' => ($isUpdate ? 'sometimes' : 'required') . '|date_format:H:i:s|after:from_time',
            'location' => 'sometimes|nullable|string|max:255',
            'description' => 'sometimes|nullable|string',
            'election_status' => 'sometimes|nullable|string',
            'voting_count_status' => 'sometimes|nullable|string',
        ];
    }
}

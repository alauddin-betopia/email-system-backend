<?php

namespace App\Http\Requests;

use Log;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class CandidateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Detect if this is an update route (has id param)
        $isUpdate = $this->route('id') ? true : false;

        if ($isUpdate) {
            //  Update rules
            return [
                'name' => ['sometimes', 'string', 'max:255'],
                'candidate_type_id' => ['nullable', 'exists:candidate_types,id'],

                'panel_id' => ['nullable', 'exists:panels,id'],
                // 'photo_url' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
                // 'symbol' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
                'photo_url' => [
                    'nullable',
                    function ($attribute, $value, $fail) {
                        // Allow strings (existing paths)
                        if (is_string($value)) {
                            return;
                        }

                        // Allow uploaded files
                        if ($value instanceof \Illuminate\Http\UploadedFile) {
                            if (!in_array($value->getClientOriginalExtension(), ['jpg', 'jpeg', 'png', 'webp'])) {
                                $fail('The ' . $attribute . ' must be a JPG, JPEG, PNG, or WEBP file.');
                            }
                            if ($value->getSize() > 2048 * 1024) {
                                $fail('The ' . $attribute . ' may not be greater than 2MB.');
                            }
                            return;
                        }

                        // Otherwise invalid
                        if (!is_null($value)) {
                            $fail('The ' . $attribute . ' must be a valid file or existing path.');
                        }
                    },
                ],
            ];
        } else {
            //  Create rules
            return [
                'name' => ['required', 'string', 'max:255'],

                'candidate_type_id' => ['required', 'exists:candidate_types,id'],

                'panel_id' => ['required',  'exists:panels,id'],

                'photo_url' => [
                    'required',
                    'file',
                    'mimes:jpg,jpeg,png,webp',
                    'max:2048',
                ],

                // 'symbol' => [
                //     'nullable',
                //     'file',
                //     'mimes:jpg,jpeg,png,webp',
                //     'max:2048',
                // ],
            ];
        }
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Candidate name is required.',
            'candidate_type_id.required' => 'Candidate type is required.',
            'panel_id.required' => 'Panel selection is required.',
            'candidate_type_id.exists' => 'Selected candidate type does not exist.',
            'panel_id.exists' => 'Selected panel does not exist.',
            'photo_url.mimes' => 'Photo must be a JPG, PNG, JPEG, or WEBP file.',
            'symbol.mimes' => 'Symbol must be a JPG, PNG, JPEG, or WEBP file.',
        ];
    }

    /**
     * Normalize request field names if needed.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'candidate_type_id' => $this->candidate_type_id ?? $this->candidate_type_id,
            'panel_id' => $this->panel_id ?? $this->panel_id,
        ]);
    }
}



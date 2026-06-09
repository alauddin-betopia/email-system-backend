<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VoteTransactionsManualRequest  extends FormRequest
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
        $id = $this->route('id'); // For update routes

        return [
            'election_id' => 'nullable|string|max:255',
            'voter_id' => 'nullable|string|max:255',
            'candidate_id' => 'required|string|max:255',
            'device_id' => 'nullable|string|max:255',
            'vote_count' => 'required|integer|min:0',
            'cast_time' => 'nullable|date',
            "attempted_by"=> 'nullable|string|max:255',
        ];
    }
}

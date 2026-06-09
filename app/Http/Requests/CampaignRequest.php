<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CampaignRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }
    public function rules()
    {
        return [
            'attachment' => ['nullable', 'array'],
            'attachment.*' => [
                'file',
                'max:51200', // 51200 KB = 5MB
                // 'mimes:pdf,doc,docx,xls,xlsx,png,jpg,jpeg'
            ],
        ];
    }
}

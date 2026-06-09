<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SettingApplicationRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }
    public function rules()
    {
        return [
            'app_name'        => 'nullable|string|max:255',
            'app_title'       => 'nullable|string|max:255',
            'app_email'       => 'nullable|email',
            'app_phone'       => 'nullable|string|max:20',
            'app_address'     => 'nullable|string',
            'app_description' => 'nullable|string',
            'app_logo'        => 'nullable|mimes:jpg,jpeg,png,svg|max:2048',
            'app_favicon'     => 'nullable|mimes:jpg,jpeg,png,ico|max:1024',
            'company_id'      => 'required|exists:companies,id',
            'email_default_header_status' => 'boolean',
            'email_default_footer_status' => 'boolean',            
            'email_campaign_default_header_status' => 'boolean',
            'email_campaign_default_footer_status' => 'boolean',

        ];
    }
}

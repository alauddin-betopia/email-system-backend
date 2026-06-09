<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SettingSmtpRequest extends FormRequest
{
    public function authorize() { return true; }
    public function rules() { return []; }
}
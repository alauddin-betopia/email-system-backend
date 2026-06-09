<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MetadataRequest extends FormRequest
{
    public function authorize() { return true; }
    public function rules() { return []; }
}
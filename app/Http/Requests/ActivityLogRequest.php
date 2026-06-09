<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ActivityLogRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return ($this->method() === 'POST') ? $this->store() : $this->update();
    }

    protected function store() {}

    protected function update() {}
}

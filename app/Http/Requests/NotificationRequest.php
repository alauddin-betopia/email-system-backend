<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NotificationRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return ($this->method() === 'POST') ? $this->store() : $this->update();
    }

    protected function store()
    {
        return [
            'title' => 'required|string|max:255',
            'body' => 'nullable|string|max:255',
            'created_by' => 'required|integer',
        ];
    }

    protected function update()
    {
        return [
            'title' => 'required|string|max:255',
            'body' => 'nullable|string|max:255',

        ];
    }
}

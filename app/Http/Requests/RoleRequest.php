<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RoleRequest extends FormRequest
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
            // 'name' => 'required|string|max:255',
            'name' => 'required|string|max:255|unique:roles,name',
        ];
    }

    protected function update()
    {
        return [
            'name' => 'required|string|max:255|unique:roles,name,' . $this->route('id'),

        ];
    }
}

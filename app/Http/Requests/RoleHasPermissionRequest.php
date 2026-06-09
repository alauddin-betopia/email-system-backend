<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RoleHasPermissionRequest extends FormRequest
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
            'permission_id' => 'required|integer',
            'role_id' => 'required|integer',
        ];
    }

    protected function update()
    {
        return [
            'permission_id' => 'required|integer',
            'role_id' => 'required|integer',

        ];
    }
}

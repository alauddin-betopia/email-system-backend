<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PermissionRequest extends FormRequest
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
            // 'page_url' => 'required|string|max:255',
            // 'backend_url' => 'required|string|max:255',
            // 'module' => 'required|string|max:255',
            'name' => 'required|string|max:255|unique:permissions,name',
            'module' => 'required|string|max:255',
            'page_url' => 'required|string|max:255|unique:permissions,page_url',
            'backend_url' => 'required|string|max:255|unique:permissions,backend_url',
        ];
    }

    protected function update()
    {
        return [
            // 'name' => 'required|string|max:255',
            // 'module' => 'required|string|max:255',
            // 'page_url' => 'required|string|max:255',
            // 'backend_url' => 'required|string|max:255',

            'name' => 'required|string|max:255|unique:permissions,name,' . $this->route('id'),
            'module' => 'required|string|max:255',
            'page_url' => 'required|string|max:255|unique:permissions,page_url,' . $this->route('id'),
            'backend_url' => 'required|string|max:255|unique:permissions,backend_url,' . $this->route('id'),

        ];
    }
}

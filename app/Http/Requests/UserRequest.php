<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|unique:users,phone',
            'password' => 'required|string|min:8',
            'gender' => 'nullable|string|max:50',
            'profile_image_link' => 'nullable|string',
            'status' => 'nullable|integer|in:0,1',
            'role_id' => 'required|integer',
            'ttl' => 'nullable|integer',
        ];
    }


    protected function update()
    {
        return [
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $this->route('id'),
            'phone' => 'sometimes|string|unique:users,phone,' . $this->route('id'),
            'password' => 'nullable|string|min:8',
            'gender' => 'nullable|string|max:50',
            'profile_image_link' => 'nullable|string',
            'role_id' => 'sometimes|integer', // make optional
            'ttl' => 'nullable|integer',
        ];
    }

    // protected function update()
    // {
    //     return [
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|email|unique:users,email,'  . $this->route('id'),
    //         'phone' => 'required|string|unique:users,phone,'  . $this->route('id'),

    //         'password' => 'nullable|string|min:8',
    //         'gender' => 'nullable|string|max:50',
    //         'profile_image_link' => 'nullable|string',
    //         'role_id' => 'required|integer',
    //         'ttl' => 'nullable|integer',


    //         // 'status' => 'nullable|integer|in:0,1',
    //     ];
    // }
}

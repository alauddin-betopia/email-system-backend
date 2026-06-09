<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Panel;

class PanelRequest extends BaseFormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $model = new Panel();
        // Call the helper from BaseFormRequest
        // 'id' matches your route parameter {id}
        return $this->applyUniqueIgnore($model->getFieldValidationRules(), 'id');
    }

    public function messages()
    {
        // Optional: You can dynamically generate messages too if needed
        return [
            'name.required' => 'Panel name is required.',
            'name.unique' => 'This panel name already exists.',
            'contact_person.required' => 'Contact person is required.',
            'contact_email.required' => 'Contact email is required.',
            'contact_email.email' => 'Please enter a valid email address.',
            'contact_phone.required' => 'Contact phone is required.',
        ];
    }
}

// namespace App\Http\Requests;

// use Illuminate\Foundation\Http\FormRequest;
// use Illuminate\Validation\Rule;

// class PanelRequest extends FormRequest
// {
//     public function authorize()
//     {
//         return true;
//     }

//     public function rules()
//     {
//         // Get the ID from the route parameter
//         $panelId = $this->route('id');
        
//         return [
//             'name' => [
//                 'required',
//                 'string',
//                 'max:255',
//                 Rule::unique('panels', 'name')
//                     ->ignore($panelId) // This will be null for CREATE, and have value for UPDATE
//                     ->whereNull('deleted_at'),
//             ],
//             'contact_person' => 'required|string|max:255',
//             'contact_email' => 'required|email|max:255',
//             'contact_phone' => 'required|string|max:20',
//         ];
//     }

//     public function messages()
//     {
//         return [
//             'name.required' => 'Panel name is required.',
//             'name.unique' => 'This panel name already exists.',
//             'contact_person.required' => 'Contact person is required.',
//             'contact_email.required' => 'Contact email is required.',
//             'contact_email.email' => 'Please enter a valid email address.',
//             'contact_phone.required' => 'Contact phone is required.',
//         ];
//     }
// }
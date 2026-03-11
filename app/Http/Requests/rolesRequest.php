<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class rolesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'role_name'=>'required|string|unique:roles,name',
            'roles'=>'required|array',
          
        ];
    }
    public function messages()
    {
        return[

            'roles.required' => 'يجب اختيار صلاحية واحدة على الأقل',
            'roles.array'    => 'بيانات الصلاحيات غير صحيحة',
           'role_name.required'       => 'اسم الصلاحيه مطلوب',
        'role_name.string'        => 'اسم الصلاحيه يجب أن يكون نص',
            ];
    }
}

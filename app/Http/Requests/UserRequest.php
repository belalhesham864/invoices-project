<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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
            'name'=>'required|string',
    'email'=>"required|unique:users,email",
    'password'=>'required|min:8|max:15|confirmed',
    'Status'=>'required',
  'roles' => 'required|array',
'roles.*' => 'exists:roles,name',
        ];
    }
    public function messages()
    {
        return[
        'name.required'       => 'اسم المستخدم مطلوب',
        'name.string'        => 'اسم المستخدم يجب أن يكون نص',
        'email.required'     => 'البريد الإلكتروني مطلوب',
        'email.email'        => 'صيغة البريد الإلكتروني غير صحيحة',
        'email.unique'       => 'هذا البريد مستخدم بالفعل',
        'password.required'  => 'كلمة المرور مطلوبة',
        'password.min'       => 'كلمة المرور يجب ألا تقل عن 8 أحرف',
        'password.max'       => 'كلمة المرور يجب ألا تزيد عن 15 حرف',
        'password.confirmed' => 'كلمتا المرور غير متطابقتين',
        'Status.required'    => 'يجب اختيار حالة المستخدم',
       'roles.required' => 'يجب اختيار صلاحية واحدة على الأقل',
        'roles.array'    => 'بيانات الصلاحيات غير صحيحة',
        'roles.*.exists' => 'إحدى الصلاحيات المختارة غير موجودة',
        ];
    }
}

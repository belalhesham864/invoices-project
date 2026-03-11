<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class invoicesRequest extends FormRequest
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
            'invoice_number'=>'required|numeric|unique:invoices,invoice_number',
            'invoice_Date'=>'required',
            'Due_date'=>'required',
            'product'=>'required',
            'Section'=>'required',
            'Amount_collection'=>'required|numeric',
            'Amount_Commission'=>'required|numeric',
            'Discount'=>'nullable|numeric',

        ];

    }
    public function messages()
    {
        return[
            'invoice_number.required'=>'يجب ادخال رقم الفاتوره',
           'invoice_Date.required'=>'يجب ادخال تاريخ ادخال الفاتوره',
           'Due_date.required'=>'يجب ادخال تاريخ استلام الفاتوره',
           'product.required'=>'يجب ادخال المنتج',
           'Section.required'=>'يجب ادخال القسم',
           'Amount_collection.required'=>'يجب ادخال مبلغ التحصيل',
           'Amount_Commission.required'=>'يجب ادخال مبلغ العموله',
           

        ];
    }
}

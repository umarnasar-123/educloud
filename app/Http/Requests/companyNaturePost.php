<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class companyNaturePost extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'company_nature_code'=>'required',
            'company_nature_name'=>'required',
//            'company_code'=>'required|unique:company_code',
//            'company_name'=>'required|unique:company_name',

        ];
    }
}

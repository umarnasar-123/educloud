<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class createCompanyCurrencyPost extends FormRequest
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
            'company_currency_code'=>'required',
            'company_currency_name'=>'required',
        ];
    }
}

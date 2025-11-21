<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreQualificationPost extends FormRequest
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
            'qualification_name'=>'required|min:1|max:30',
            'qualification_type'=>'required|min:1|max:30',
            'years_of_edu'=>'required',
            'qualification_priority'=>'required',
        ];
    }
}

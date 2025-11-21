<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubAccHeadPost extends FormRequest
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
           'sub_acc_title'=>'required|min:1|max:30',
            'main_account_id'=>'required|min:1|max:30'
        ];
    }
}

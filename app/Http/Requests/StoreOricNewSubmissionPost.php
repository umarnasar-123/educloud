<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOricNewSubmissionPost extends FormRequest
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
                'emp_name'=>'required',
                'designation'=>'required',
                'dept'=>'required',
                'faculty'=>'required',
                'project'=>'required',
                'research_type'=>'required',
                'title'=>'required',
                'fund_request_amt'=>'required',

        ];
    }
}

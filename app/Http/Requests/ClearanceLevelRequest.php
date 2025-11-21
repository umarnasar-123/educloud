<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClearanceLevelRequest extends FormRequest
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

            'emp_id'                    => 'required',
            'hierarchy.*.department_id' => 'required',
            'hierarchy.*.level_id'      => 'required',
            'hierarchy.*.level_no'      => 'required',
        ];
    }

    public function attributes()
    {
        return [
            
            'emp_id'                    =>  'name of employee',
            'hierarchy.*.department_id' => 'department',
            'hierarchy.*.level_id'      => 'employee of department',
            'hierarchy.*.level_no'      => 'hierarchy level',
        ];
    }
}

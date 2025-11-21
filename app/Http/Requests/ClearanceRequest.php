<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClearanceRequest extends FormRequest
{
    
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [ 

            'emp_id'              => 'required',
            'uuid'                => 'required',
            'emp_name'            => 'required|min:1',
            'father_name'         => 'required|min:1',
            'designation_id'      => 'required',
            'faculty_id'          => 'required',
            'department_id'       => 'required',
            'designation'         => 'required|min:1',
            'cell_no'             => 'required|min:10',
            'permanent_address'   => 'required',
            'last_working_date'   => 'required',
            'exit_interview_date' => 'required',
            'emp_undertake_date'  => 'required',
          
            'question_one'          => 'required',
            'question_one_comment'  => 'nullable',
            'question_two'          => 'required',
            'question_two_comment'  => 'nullable',
            'question_three'        => 'required',
            'question_three_comment'  => 'nullable',
            'question_four'         => 'required',
            'question_five'         => 'required',
            'question_five_comment'    => 'nullable',
            'question_six'          => 'required',
            'you_expected'          => 'required',
            'expected_comment'      => 'nullable',
            'work_load'             => 'required',
            'recommendation'        => 'required',
            'suggestion'            => 'nullable',
            // 'acknowledgement'       => 'nullable',
            'rehire'                => 'required',
            // 'rehire_detail'         => 'nullable'
        ];
    }

    public function attributes()
    {
        return [

            'emp_name' => 'name of employee',
            'father_name' => 'father name',
            'designation' => 'designation',
            'cell_no' => 'phone number',
            'permanent_address' => 'corresponding address',
            'last_working_date' => 'last working day/date',
            'exit_interview_date' => ' exit interview dated',
            'emp_undertake_date' => 'i undertake date',

            'question_one'          => 'question no.1',
            'question_two'          => 'question no.2',
            'question_three'        => 'question no.3',
            'question_four'         => 'question no.4',
            'question_five'         => 'question no.5',
            'question_six'          => 'question no.6',
            'you_expected'          => 'approximately what you',
            'work_load'             => 'work load',
            'recommendation'        => 'would you recommend ',
            'suggestion'            => 'what suggestions',
            'acknowledgement'       => 'employee acknowledgement',
            'rehire'                => 'suitable for rehire',
        ];
    }

 
}

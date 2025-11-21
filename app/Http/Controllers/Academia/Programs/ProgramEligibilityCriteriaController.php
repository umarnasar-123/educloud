<?php

namespace App\Http\Controllers\Academia\Programs;

use App\Http\Controllers\Controller;
use App\Models\ProgramAccessToProject;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProgramEligibilityCriteriaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function ProgramEligibilityCriteria()
    {
//        $qual = DB::select("select qualification,qualification_id
//from emp_qualification
//order by upper(qualification)");
//
//        $sub = DB::select('select sub_name,sub_id
//from emp_qualification_subject
//order by upper(sub_name)');
        $faculties = DB::table('faculties')->select('faculty_id', 'faculty')->get();

//        dd($qual,$sub);
        return view('academia.programs.eligibility_criteria', ['faculties' => $faculties]);
    }

    public function getEligibilityCriteria(Request $request) {

                $qual = DB::select("select qualification,qualification_id
from emp_qualification
order by upper(qualification)");

        $sub = DB::select('select sub_name,sub_id
from emp_qualification_subject
order by upper(sub_name)');

        $data = DB::select('select PROGRAM_ELIGIBILITY_CRIETERIA.*,emp_qualification.qualification,emp_qualification.qualification_id,emp_qualification_subject.sub_name,emp_qualification_subject.sub_id
from PROGRAM_ELIGIBILITY_CRIETERIA
LEFT JOIN emp_qualification ON emp_qualification.qualification_id = PROGRAM_ELIGIBILITY_CRIETERIA.qualification_id
LEFT JOIN emp_qualification_subject ON emp_qualification_subject.sub_id = PROGRAM_ELIGIBILITY_CRIETERIA.sub_id
where program_id = '.$request->pr_id.' ORDER BY PROGRAM_ELIGIBILITY_CRIETERIA.SNO ASC');

        $output = [
            'response' => [
                'code' => 200,
                'data'=>['el_data' =>$data, 'qual' =>$qual,  'subj' => $sub]
            ]
        ];
        return response()->json($output);

    }

    public function update(Request $request) {
//        dd($request);

       $check_data =  DB::table('PROGRAM_ELIGIBILITY_CRIETERIA')->where('program_id', '=', $request->programs)->get();
//dd();

        if (count($check_data) > 0) {
            $delete = DB::table('PROGRAM_ELIGIBILITY_CRIETERIA')->where('program_id',$request->programs)->delete();
        }


        foreach ($request->data as $item) {
//            print_r($item);

            $values = array(
                'sno' => $item[0],
                'program_id' => $request->programs,
                'qualification_id' => $item[1],
                'sub_id' => $item[2],
                'minimum_per' => $item[3],
                'minimum_gpa' => $item[4],
            );

            DB::table('PROGRAM_ELIGIBILITY_CRIETERIA')->insert($values);

        }
        return redirect()->back();

    }

    public function delete(Request $request) {
        dd($request);
    }

}

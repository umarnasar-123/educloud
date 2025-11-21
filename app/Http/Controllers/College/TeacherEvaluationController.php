<?php

namespace App\Http\Controllers\College;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TeacherEvaluationController extends Controller
{
    public function teacherEvaluation(Request $request)
    {
        $userinfo = $request->session()->get('userinfo');

        return view('college_dashboard.clg_evaluation.teacher_evaluation')->with(['userinfo' => $userinfo]);
    }

    public function teacher_evaluation_form($course_id, $course_title, $emp_id, $lecturer, $offer_no, $offer_id)
    {
        $course_id = decrypt($course_id);
        $course_title = decrypt($course_title);
        $lecturer = decrypt($lecturer);
        $offer_no = decrypt($offer_no);
        $offer_id = decrypt($offer_id);
        $emp_id = decrypt($emp_id);
        return view('evaluation.teacher_evaluation_form', compact('course_id', 'course_title', 'emp_id', 'lecturer', 'offer_no', 'offer_id'));
    }

    public function teacher_evaluation_form_store(Request $request)
    {
        $userinfo = $request->session()->get('userinfo');
        $input = $request->all();
        $parameter_id = $input['parameter_id'];
        $course_id = $input['course_id'];
        $parameter = $input['parameter'];
        $type = $input['type'];
        $parameter_sno = $input['parameter_sno'];
        $emp_id = $input['emp_id'];
        $category_sno = $input['category_sno'];
        $category = $input['category'];
        if (isset($input['answer'])) {
            $answer = $input['answer'];
        }

        if (isset($input['given_answer_box'])) {
            $given_answer_box = $input['given_answer_box'];
        }

        for ($i = 0; $i < sizeof($parameter_id); $i++) {
            if (isset($answer[$i])) {
                $given_answer = $answer[$i];
            } else {
                $given_answer = null;
            }

            if (isset($given_answer_box[$i])) {
                $given_answer2_box = $given_answer_box[$i];
            } else {
                $given_answer2_box = null;
            }
            $data = DB::table('clg_teacher_evaluation_done')->insert([
                'gr_no' => $userinfo->gr_no,
                'subject_id' => $course_id[$i],
                'emp_id' => $emp_id,
                'parameter_id' => $parameter_id[$i],
                'parameter_sno' => $parameter_sno[$i],
                'parameter' => $parameter[$i],
                'type' => $type[$i],
                'category' => $category[$i],
                'category_sno' => $category_sno[$i],
                'given_answer' => $given_answer,
                'given_answer_box' => $given_answer2_box
            ]);
        }
        return back()->with(['message' => 'Submitted successfully']);
    }

    public function teacher_evaluation_form_update(Request $request)
    {
        $input = $request->all();
        $studentId = $input['studentId'];
        $recId = $input['rec_id'];

        if (isset($input['answer'])) {
            $answer = $input['answer'];
        }

        if (isset($input['given_answer_box'])) {
            $given_answer_box = $input['given_answer_box'];
        }

        for ($i = 0; $i < sizeof($recId); $i++) {
            if (isset($answer[$i])) {
                $given_answer = $answer[$i];
            } else {
                $given_answer = null;
            }

            if (isset($given_answer_box[$i])) {
                $given_answer2_box = $given_answer_box[$i];
            } else {
                $given_answer2_box = null;
            }
            // if(isset($answer[$i])){
            // $record = DB::statement("update std_teacher_evaluation_done set given_answer='".$given_answer."' , given_answer_box='".$given_answer2_box."' where student_id='".$studentId[$i]."' and rowid='".$recId[$i]."' ");
            $record = DB::table('std_teacher_evaluation_done')
                ->where('student_id', $studentId[$i])
                ->where('rowid', $recId[$i])
                ->update([
                    'given_answer' => $given_answer,
                    'given_answer_box' => $given_answer2_box,
                ]);
            // }
        }
        return back();
    }
}

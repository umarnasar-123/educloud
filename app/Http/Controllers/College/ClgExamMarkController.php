<?php

namespace App\Http\Controllers\College;

use App\Http\Controllers\Controller;
use App\Models\College\ClgExamHead;
use App\Models\College\ClgSubjHead;
use App\Models\College\ClgExamMark;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class ClgExamMarkController extends Controller
{
    public function index()
    {
        $exam = ClgExamHead::all();
        foreach ($exam as $exams) {
            $exam_marks = DB::select("select clg_exam_heads.exam_name,clg_exam_marks.sub_id,clg_exam_marks.marks,clg_subj_heads.sub_name ,clg_exam_marks.id ,clg_exam_marks.exam_id from clg_exam_heads
inner join  clg_exam_marks on clg_exam_heads.id = '" . $exams->id . "'
inner join  clg_subj_heads on clg_exam_marks.sub_id = clg_subj_heads.id");
        }
        return view("college_dashboard.clg_exam_marks.clg_exam_mark_list", ['exam_marks' => $exam_marks]);
    }

    public function create()
    {
        $subjects = ClgSubjHead::all();
        $exams = ClgExamHead::all();
        return view("college_dashboard.clg_exam_marks.clg_exam_mark_create", ['subjects' => $subjects, 'exams' => $exams]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            //            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            dd("error");
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {

            // $dob    = Carbon::parse($request->dob)->format('Y-m-d');
            $clg_program = ClgExamMark::create(
                [
                    'marks' => $request->mark,
                    'exam_id' => $request->exam_id,
                    'sub_id' => $request->sub_id,
                ]
            );

            return redirect()->back()->with('success', 'Exam Marks Created successfully');
        }
    }
}

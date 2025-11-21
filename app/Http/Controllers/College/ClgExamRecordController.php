<?php

namespace App\Http\Controllers\College;

use App\Http\Controllers\Controller;
use App\Models\College\ClgClass;
use App\Models\College\ClgExamHead;
use App\Models\College\ClgExamMark;
use App\Models\College\ClgExamReport;
use App\Models\College\ClgProgram;
use App\Models\College\ClgStudent;
use App\Models\College\ClgStudentAttendance;
use App\Models\College\ClgSubjHead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Session;
use DB;

class ClgExamRecordController extends Controller
{
    //    public function create(){
    //        $students= ClgStudent::all();
    //
    //        $marks= ClgExamMark::all();
    //        return view("college_dashboard.clg_exam_record.clg_create_exam_record",['students' => $students,'marks'=>$marks]);
    //    }

    public function create()
    {
        $posts = [];
        $subs = ClgSubjHead::all();
        $programs = ClgProgram::all();
        $students = ClgStudent::all();
        $exams = ClgExamHead::all();
        $classes = ClgClass::all();

        return view('college_dashboard.clg_exam_record.clg_create_exam_record', ['students' => $students, 'programs' => $programs, 'classes' => $classes, 'exams' => $exams, 'posts' => $posts, 'subs' => $subs]);
    }

    // ********************************************************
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
            $clg_program = ClgExamReport::create(
                [

                    'std_id' => $request->std_id,
                    'mark_id' => $request->mark_id,
                    'obtained_marks' => $request->obtained_marks,
                    'std_percent' => $request->std_percent,
                    'std_grade' => $request->std_grade,


                ]
            );

            return redirect()->back()->with('success', 'Exam Record Created Successfully');
        }
    }

    public function index()
    {
        $exam_reports = ClgExamReport::all();
        return view("college_dashboard.clg_exam_record.clg_exam_record_lists", ['exam_reports' => $exam_reports]);
    }

    public function getExamHead(Request $request)
    {
        // Get the search value from the request
        $classes = ClgClass::all();
        $programs = ClgProgram::all();
        $searchclass = $request->input('searchemp');
        $searchprogram = $request->input('searchprogram');
        $searchexamhead = $request->input('searchexamhead');
        $exams = ClgExamHead::all();
        Session::forget('class');

        Session::put('class', $searchclass);
        // Search in the title and body columns from the posts table
        $exam_head = ClgExamHead::where('class_id', $searchclass)->where('program_id', $searchprogram)->where('id', $searchexamhead)->get();
        $posts = ClgStudent::where('class', $exam_head[0]->class_id)->where('program_id', $exam_head[0]->program_id)->get();
        $subs = DB::select("select clg_subj_heads.id,clg_subj_heads.sub_name,clg_exam_marks.id as exam_id,clg_exam_marks.marks
        from clg_subj_heads
        inner join clg_exam_marks on clg_subj_heads.id = clg_exam_marks.sub_id
        where clg_subj_heads.class_id='" . $searchclass . "' and clg_subj_heads.program_id='" . $searchprogram . "' and clg_exam_marks.exam_id='" . $searchexamhead . "'");

        return view('college_dashboard.clg_exam_record.clg_create_exam_record', ['posts' => $posts, 'classes' => $classes, 'programs' => $programs, 'searchedprogram' => $searchprogram, 'searchedclass' => $searchclass, 'exams' => $exams, 'subs' => $subs]);
    }

    public function storeResult(Request $request)
    {
        $classes = ClgClass::all();
        $programs = ClgProgram::all();
        $contacts = [];
        $program1 = $request->searchedprogram;
        $class1 = $request->searchedclass;
        $marks = $request->get('marks');
        $obtained_marks = $request->get('obt_marks');
        $std_percent = $request->get('std_percent');
        $std_grade = $request->get('std_grade');
        //        $program = $request->get('searchprogram');
        //        $class = $request->get('searchemp');

        foreach ($marks as $i => $mark) {
            $contacts[] = new ClgExamReport([
                'mark_id' => $mark,
                'std_percent' => $std_percent[$i],
                'obt_marks' => $obtained_marks[$i],
                'std_grade' => $std_grade[$i],
                //                'class_id' => $class1[$i],
            ]);
        }

        $con = json_encode($contacts);
        $ter = json_decode($con);

        foreach ($ter as $key => $post) {
            $clg_attendance = ClgStudentAttendance::create(
                [
                    'mark_id' => $post->marks,
                    'std_id' => $request['std_id'],
                    'std_percent' => $post->std_percent,
                    'obtained_marks' => $post->obt_marks,
                    'std_grade' => $post->std_grade,
                    //                    'std_attendances' => $post->attendance
                    // 'phone' => $request->phone,
                ]
            );
        }

        dd($clg_attendance);
        return redirect()->back()->with('success', 'Result  Created Successfully');
    }
}

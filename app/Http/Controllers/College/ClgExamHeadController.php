<?php

namespace App\Http\Controllers\College;

use App\Http\Controllers\Controller;

use App\Models\College\ClgClass;
use App\Models\College\ClgProgram;
use App\Models\College\ClgSubjHead;
use App\Models\College\ClgExamHead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ClgExamHeadController extends Controller
{
    public function index()
    {
        $exam_heads = ClgExamHead::all();
        return view("college_dashboard.clg_exam_head.clg_exam_head_list", ['exam_heads' => $exam_heads]);
    }

    public function create()
    {
        $programs = ClgProgram::all();
        $classes = ClgClass::all();
        return view("college_dashboard.clg_exam_head.clg_exam_head_create", ['programs' => $programs, 'classes' => $classes]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            //            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            //            dd("error");
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {

            // $dob    = Carbon::parse($request->dob)->format('Y-m-d');
            $clg_program = ClgExamHead::create(
                [

                    'exam_name' => $request->exam_name,
                    'program_id' => $request->program_id,
                    'class_id' => $request->class_id,


                ]
            );

            return redirect()->back()->with('success', 'Exam Head Created successfully');
        }
    }
}

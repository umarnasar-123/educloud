<?php

namespace App\Http\Controllers\College;

use App\Http\Controllers\Controller;

use App\Models\College\ClgClass;
use App\Models\College\ClgProgram;
use App\Models\College\ClgSubjHead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ClgSubController extends Controller
{
    public function index()
    {
        $subjects = ClgSubjHead::all();
        return view("college_dashboard.clg_subjects.clg_sub_lists", ['subjects' => $subjects]);
    }

    public function create()
    {
        $programs = ClgProgram::all();
        $classes = ClgClass::all();
        return view("college_dashboard.clg_subjects.clg_create_sub", ['programs' => $programs, 'classes' => $classes]);
    }

    // ********************************************************
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            dd("error");
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {

            // $dob    = Carbon::parse($request->dob)->format('Y-m-d');
            $clg_program = ClgSubjHead::create(
                [
                    'sub_name' => $request->name,
                    'program_id' => $request->program_id,
                    'class_id' => $request->class_id,
                ]
            );

            return redirect()->back()->with('success', 'Subject Created successfully');
        }
    }
}

<?php

namespace App\Http\Controllers\College;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\College\ClgProgram;

class ClgStdProgramController extends Controller
{
    public  function index()
    {
        $program = ClgProgram::All();
        //        print_r($program);die;
        return view("college_dashboard.clg_programs.clg_program_list", ['program' => $program]);
    }

    public function create()
    {
        return view("college_dashboard.clg_programs.clg_program");
    }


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
            $clg_program = ClgProgram::create(
                [
                    'name' => $request->name,

                ]
            );

            return redirect()->back()->with('success', 'Program Created successfully');
        }
    }

    public function edit($id)
    {
        $program = ClgProgram::find($id);
        return view("college_dashboard.clg_programs.clg_edit_program", ['program' => $program]);
    }

    public function update(Request $request, $id)
    {
        $program = ClgProgram::findorfail($id);
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {

            $program->name = $request->name;
            $program->save();

            return redirect()->back()->with('success', 'Program Updated successfully');
        }
    }

    public function destroy($id)
    {
        $program = ClgProgram::find($id);

        if ($program->status == "Y") {
            $program->status = "N";
        } else {
            $program->status = "Y";
        }
        $program->save();

        return redirect()->route('supplier.index')
            ->with('success', 'Program deleted successfully');
    }
}

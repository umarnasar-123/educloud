<?php

namespace App\Http\Controllers\College;

use App\Http\Controllers\Controller;

use App\Models\College\ClgProgram;
use App\Models\College\ClgStdType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ClgStdTypeController extends Controller
{
    //
    public  function index()
    {
        $std_types = ClgStdType::All();
        //        print_r($program);die;

        return view("college_dashboard.clg_std_type.clg_std_type_list", ['std_types' => $std_types]);
    }

    public function create()
    {
        return view("college_dashboard.clg_std_type.clg_std_type_create");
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
            $clg_program = ClgStdType::create(
                [
                    'name' => $request->name,
                    'percentage' => $request->percentage,

                ]
            );

            return redirect()->back()->with('success', 'Student Type Created successfully');
        }
    }

    public function edit($id)
    {
        $std_types = ClgStdType::find($id);
        return view("college_dashboard.clg_std_type.clg_edit_std_type", ['std_types' => $std_types]);
    }

    public function update(Request $request, $id)
    {
        $std_types = ClgStdType::findorfail($id);
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',

        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {

            $std_types->name = $request->name;
            $std_types->percentage = $request->percentage;
            $std_types->save();

            return redirect()->back()->with('success', 'Student Type Updated successfully');
        }
    }
}

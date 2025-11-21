<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\EmpDefaultTiming;

class EmpDefaultTimingController extends Controller
{
    //
    public  function index()
    {
        $ip = EmpDefaultTiming::all();
        return view("emp_default_timing.emp_default_timing_index", ['ip' => $ip]);
    }

    public function edit($id)
    {
        $program = EmpDefaultTiming::find($id);
        //        dd($program->id);

        return view("emp_default_timing.emp_default_timing_edit", ['program' => $program]);
    }

    public function update(Request $request, $id)
    {

        //        dd($program->id);
        $program = EmpDefaultTiming::findorfail($id);

        $validator = Validator::make($request->all(), [
            'time_in' => 'required|string',

        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {

            $program->time_in = $request->time_in;
            $program->time_out = $request->time_out;
            $program->save();

            return redirect()->back()->with('success', 'Timing Updated successfully');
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

<?php

namespace App\Http\Controllers\College;

use App\Http\Controllers\Controller;

use App\Models\College\ClgClass;
use App\Models\College\ClgFeeStructure;
use App\Models\College\ClgProgram;
use App\Models\College\ClgStdSibling;
use App\Models\College\ClgStudent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ClgFeeController extends Controller
{
    public  function index()
    {
        $clg_fees = ClgFeeStructure::All();
        //        $program = ClgProgram::where('id',$clg_fees->program_id)->get();
        //        $class = ClgClass::where('class',$clg_fees->class)->get();
        return view("college_dashboard.clg_fee_structure.clg_fee_list", ['clg_fees' => $clg_fees]);
    }

    public function  create()
    {
        $programs = ClgProgram::all();
        return view("college_dashboard.clg_fee_structure.clg_fee_create_form", ['programs' => $programs]);
    }

    public  function store(Request $request)
    {
        $validator = Validator::make($request->all(), []);
        if ($validator->fails()) {

            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {
            foreach ($request['student_detail'] as $key => $value) {
                $clg_fee = ClgFeeStructure::create([
                    'program_id' => $request->program_id,
                    'class' => $request->class,
                    'name' => $value['name'],
                    'amount' => $value['amount'],
                ]);
            }
            return redirect()->back()->with('success', 'Fee Structure Created Successfully');
        }
    }

    public function edit($id)
    {

        $programs = ClgProgram::all();
        $clg_fees = ClgFeeStructure::findorfail($id);
        //, 'programs' => $programs

        return view("college_dashboard.clg_fee_structure.clg_fee_edit", ['clg_fees' => $clg_fees, 'programs' => $programs]);
    }

    public  function update(Request $request)
    {
        $validator = Validator::make($request->all(), []);
        if ($validator->fails()) {
            dd("error");
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {

            //            *****************************************************************
            foreach ($request['student_detail'] as $key => $value) {
                dd($request['sale_invoice_details']);
                if (isset($value['id'])) {
                    $clg_fee = ClgFeeStructure::findorfail($value['id']);
                    $clg_fee->program_id = $request->program_id;
                    $clg_fee->class = $request->class;
                    $clg_fee->name =   $value['name'];
                    $clg_fee->amount = $value['amount'];
                    $test = $clg_fee->update();
                } else {
                    $clg_fee = ClgFeeStructure::create([
                        'program_id' => $request->program_id,
                        'class' => $request->class,
                        'name' => $value['name'],
                        'amount' => $value['amount'],
                    ]);
                }
            }
            //            ********************************************************************

            return redirect()->back()->with('success', 'Fee Structure Created Successfully');
        }
    }
}

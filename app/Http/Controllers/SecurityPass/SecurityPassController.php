<?php

namespace App\Http\Controllers\SecurityPass;

use App\Http\Controllers\Controller;
use App\Models\SecurityPass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SecurityPassController extends Controller
{
    //['id','name','contact_no','email','pic_path','nic','depart_id','std_cms_id','std_id_expiry'
    //        ,'emp_id','emp_designation','engine_no','vehicle_no','make','chasis_no','model','type','color','previous_vehicle_no'
    //    ];

    public function index()
    {
        $list = SecurityPass::all();
        return view('security_pass.security_pass_list')->with(['list' => $list]);
    }
    public function create()
    {
        $dept = DB::select("select * from departments order by department_name");
        return view('security_pass.security_pass_create')->with(['dept' => $dept]);
    }

    public function store(Request $request)
    {
        //        dd($request);
        //"name" => "Test"
        //      "mobile" => "03453287700"
        //      "model" => "1998"
        //      "type" => "45544545"
        //      "chassis_no" => "021541565"
        //      "cnic" => "422019824849"
        //      "pass_no" => "12345"
        //      "prev_secure_no" => "1234"
        //      "vehicle_no" => "43682"
        //      "engine_no" => "123333"
        //      "department_name" => "Department of Janitorial Services"
        //      "emp_id" => "1005400"
        //      "emp_desig" => "Developer"
        //      "picture" => null
        //      "make" => "1235"
        //      "color" => "123213"
        //      "std_cms_no" => "012252"
        //        dd($request->expiry);
        $dd = SecurityPass::create(
            [
                "name" => strtoupper($request->name),
                "contact_no" => $request->mobile,
                "email" => $request->email,
                "pic_path" => $request->picture,
                "nic" => $request->cnic,
                "depart_id" => $request->department_name,
                "std_cms_id" => $request->std_cms_no,
                "std_id_expiry" => $request->expiry,
                "emp_id" => $request->emp_id,
                "emp_designation" => $request->emp_desig,
                "engine_no" => $request->engine_no,
                "vehicle_no" => $request->vehicle_no,
                "make" => $request->make,
                "chasis_no" => $request->chassis_no,
                "model" => $request->model,
                "type" => $request->type,
                "color" => $request->color,
                "previous_vehicle_no" => $request->prev_secure_no,
                "pass_no" => $request->pass_no
            ]

        );
        return redirect('/security/create')->with('success', 'Entry Create Successfully');
    }
}

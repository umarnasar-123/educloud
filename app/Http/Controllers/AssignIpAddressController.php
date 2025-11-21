<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\AssignIpAddress;
use App\Models\TblIpAddress;

class AssignIpAddressController extends Controller
{
    //
    public  function index()
    {
        $ip = AssignIpAddress::all();
        return view("assign_ip_address.assign_ip_address_index", ['ip' => $ip]);
    }

    public function create()
    {
        $departments = DB::select("select department_id,department_name from departments ");
        $ip = TblIpAddress::select("*")->where('status', 'N')->get();
        // dd($ip[1]->ip_address);die;
        return view("assign_ip_address.assign_ip_address_create", ['departments' => $departments, 'ip' => $ip]);
    }


    public function getemployee(Request $request)
    {
        $input = $request->all();
        // dd('testing');
        // dd($input['depart_id']);
        // dd('test');
        $search_data = DB::select("select * from employees where department_id = '" . $input['depart_id'] . "'");
        $output = [
            'response' => [
                'code' => 200,
                'data' => $search_data
            ]
        ];
        return response()->json($output);
    }

    // ********************************************************
    public function store(Request $request)
    {

        // dd($request);
        $validator = Validator::make($request->all(), [
            'depart_id' => 'required',
        ]);

        if ($validator->fails()) {
            dd("error");
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {


            // $dob    = Carbon::parse($request->dob)->format('Y-m-d');
            $IpAddress = AssignIpAddress::create(
                [
                    'emp_id' => $request->emp_id,
                    'ip_id' => $request->ipaddress
                ]
            );


            return redirect()->back()->with('success', 'IP Assign');
        }
    }
    // ********************************************************

    public function edit($id)
    {
        $program = TblIpAddress::find($id);
        //        dd($program->id);

        return view("ip_address.ip_address_edit", ['program' => $program]);
    }

    public function update(Request $request, $id)
    {

        //        dd($program->id);
        $program = TblIpAddress::findorfail($id);

        $validator = Validator::make($request->all(), [
            'ip' => 'required|string',

        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {

            $program->ip_address = $request->ip;
            $program->status = $request->status;
            $program->save();

            return redirect()->back()->with('success', 'Ip Updated successfully');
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

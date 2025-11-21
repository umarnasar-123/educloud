<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\TblIpAddress;

class IpAddressController extends Controller
{
    public  function index()
    {
        $ip = TblIpAddress::all();
        return view("ip_address.ip_address_index", ['ip' => $ip]);
    }

    public function create()
    {
        return view("ip_address.ip_address_create");
    }

    // ********************************************************
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ip' => 'required|string',
            'status' => 'required|string',
            'emp_id' => 'required|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {

            $IpAddress = TblIpAddress::create(
                [
                    'ip_address' => $request->ip,
                    'status' => $request->status,
                    'mac_address' => $request->mac,
                    'emp_id' => $request->emp_id,

                ]
            );

            return redirect()->back()->with('success', 'IP Registred Successfully !');
        }
    }
    // ********************************************************

    public function edit($id)
    {
        $program = TblIpAddress::find($id);
        return view("ip_address.ip_address_edit", ['program' => $program]);
    }

    public function update(Request $request, $id)
    {

        $program = TblIpAddress::findorfail($id);

        $validator = Validator::make($request->all(), [
            'ip' => 'required|string',
            'status' => 'required|string',
            'emp_id' => 'required|string'

        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {

            $program->ip_address = $request->ip;
            $program->status = $request->status;
            $program->mac_address = $request->mac;
            $program->emp_id = $request->emp_id;
            $program->save();

            return redirect('/ipaddress/index')->with('success', 'IP Updated Successfully !');
        }
    }

    public function destroy($id)
    {
        $program = TblIpAddress::find($id);

        if ($program->status == "Y") {
            $program->status = "N";
        } else {
            $program->status = "N";
        }
        $program->save();
        return redirect('/ipaddress/index')->with('error', 'Status changed successfully !');
    }
}

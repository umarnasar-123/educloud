<?php

namespace App\Http\Controllers\Transport;

// namespace App\Http\Controllers\Dental;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Transports\Transport;
use App\Models\Transports\TransportRequestLocation;
use DB;

class TransportController extends Controller
{
    //
    public function index()
    {
        $transport = Transport::all();
        // dd($transport);
        return view('transport_work.transports.transport_list', ['transport' => $transport]);
    }
    public function create()
    {
        return view('transport_work.transports.create_transports');
    }

    public function store(Request $request)
    {
        $data = Transport::latest('transport_id')->first();
        $t_id = $data->transport_id + 1;
        $validator = Validator::make($request->all(), []);
        if ($validator->fails()) {
            dd('errors');
            return redirect()->back()->withErrors($validator)->withInput();
        } else {
            $transport = Transport::create(
                [
                    'transport_name' => $request->transport_name,
                    'capacity' => $request->capacity,
                    'transport_id' => $t_id
                ]
            );
            return redirect('/transport_list')->with('success', 'Added Successfully');
            //return redirect()->back()->with('success','Successfully added new transport');
        }
    }

    public function edit($id)
    {
        $transport = Transport::find($id);
        return view('transport_work.transports.edit_transport', ['transport' => $transport]);
    }
    public function update(Request $request, $id)
    {
        $transport = Transport::findorfail($id);
        $validator = Validator::make($request->all(), []);
        if ($validator->fails()) {
            dd('errors');
            return redirect()->back()->withErrors($validator)->withInput();
        } else {
            $transport->transport_name = $request->transport_name;
            $transport->capacity = $request->capacity;
            $transport->update();
            return redirect('/transport_list')->with('success', 'Added Successfully');
            //    return redirect()->back()->with('success','Successfully Updated Transport Record');
        }
    }



    //Emergency Transport
    public function transport_req_locationamountList()
    {
        $data_list = DB::table('student_transport_request_amount')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('transport_work.transport_request.list', compact('data_list'));
    }

    public function transport_req_locationamountCreate()
    {
        $data_list = DB::table('student_transport_request_amount')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('transport_work.transport_request.create', compact('data_list'));
    }

    public function transport_req_locationamountStore(Request $request)
    {
        // dd('aa');
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'location_name' => 'required',
                'amount' => 'required'
            ],
            [
                'location_name.required' => 'This Field is Required',
                'amount.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = TransportRequestLocation::create(
            [
                'location_name' => strtoupper($data['location_name']),
                'amount' => strtoupper($data['amount']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/transport/req/locationamount/create')->with('status', 'Record Added Successfully');
    }

    public function transport_req_locationamountEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $data = DB::table('student_transport_request_amount')->select('*')->where('id', $id)->first();

        return view("transport_work.transport_request.edit")->with(['data' => $data]);
    }

    public function transport_req_locationamountUpdate(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'location_name' => 'required',
                'amount' => 'required'
            ],
            [
                'location_name.required' => 'This Field is Required',
                'amount.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = TransportRequestLocation::find($id);
        $edit_data->location_name = strtoupper($input['location_name']);
        $edit_data->amount = strtoupper($input['amount']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/transport/req/locationamount/list')->with('status', 'Record Updated Successfully');
    }
}

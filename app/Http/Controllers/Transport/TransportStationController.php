<?php

namespace App\Http\Controllers\Transport;

use App\Http\Controllers\Controller;
use App\Models\Transports\Transport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Transports\TransportStation;

class TransportStationController extends Controller
{
    //
    public function create()
    {

        return view('transport_work.transport_stations.create_transport_stations');
    }
    public function store(Request $request)
    {
        //         dd($request);
        $data = TransportStation::latest('transport_station_id')->first();
        $t_id = $data->transport_station_id + 1;
        $validator = Validator::make($request->all(), []);
        if ($validator->fails()) {
            dd('errors');
            return redirect()->back()->withErrors($validator)->withInput();
        } else {
            $transport = TransportStation::create(
                [
                    'transport_station' => $request->transport_station,
                    'fee_amount' => $request->fee_amount,
                    'transport_station_id' => $t_id
                ]
            );
            //             dd($transport);
            return redirect()->back()->with('success', 'Successfully added new transport station');
        }
    }
    public function edit($id)
    {
        // dd($id);
        $transport_stations = TransportStation::find($id);
        // dd($transport);
        return view('transport_work.transport_stations.edit_transport_stations', ['transport_stations' => $transport_stations]);
    }
    public function update(Request $request, $id)
    {
        // dd($request);
        $transport = TransportStation::findorfail($id);
        // dd($transport);

        $validator = Validator::make($request->all(), []);
        if ($validator->fails()) {
            dd('errors');
            return redirect()->back()->withErrors($validator)->withInput();
        } else {
            $transport->transport_station = $request->transport_station;
            $transport->fee_amount = $request->fee_amount;
            $transport->update();
            return redirect()->back()->with('success', 'Successfully Updated Transport Station');
        }
    }
    public function index()
    {
        $transport_stations = TransportStation::all();
        // dd($transport);
        return view('transport_work.transport_stations.transport_station_list', ['transport_stations' => $transport_stations]);
    }
}

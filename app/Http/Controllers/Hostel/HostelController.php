<?php

namespace App\Http\Controllers\Hostel;

use App\Http\Controllers\Controller;

use App\Models\Hostel;
use App\Models\HostelRoom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Redirect;

class HostelController extends Controller
{
    //return index page hostel
    public  function index()
    {
        $hostel = Hostel::All();
        return view("hostel.hostel_index", ['hostel' => $hostel]);
    }

    //return a create view
    public  function create()
    {
        return view("hostel.hostel_create");
    }

    //stores a hostel on create view
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'hostel_name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            dd("error");
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {

            $hostel = Hostel::create(
                [
                    'hostel_name' => $request->hostel_name,
                ]
            );

            return Redirect::to('/hostel/index')->with('success', 'Hostel Created Successfully');
        }
    }

    //HOSTEL ROOM INDEX
    public function hostel_room_index()
    {
        // $hostel_room = [];
        $search = "";
        $hostel_room = HostelRoom::all();
        return view("hostel_room.hostel_room_index", ['hostel_room' => $hostel_room, 'search' => $search]);
    }
    //HOSTEL ROOM INDEX RESULT
    public function hostel_room_index_result(Request $request)
    {
        $search = $request->hostel_id;
        $hostel_room = HostelRoom::where('hostel_id', $request->hostel_id)->get();
        return view("hostel_room.hostel_room_index", ['hostel_room' => $hostel_room, 'search' => $search]);
    }
    //HOSTEL ROOM CREATE VIEW
    public function hostel_room_create()
    {
        return view("hostel_room.hostel_room_create");
    }
    //HOSTEL ROOM CREATE VIEW
    public function hostel_room_store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'hostel_id' => 'required',
            'room_no' => 'required|string|max:125',
            'capacity' => 'required|string|max:125'
        ]);

        if ($validator->fails()) {
            // dd("error");
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {
            $hostel = HostelRoom::create(
                [
                    'hostel_id' => $request->hostel_id,
                    'room_no' => $request->room_no,
                    'capacity' => $request->capacity
                ]
            );
            return Redirect::to('hostelroom/index')->with('success', 'Hostel Room Created Successfully');
        }
    }
}

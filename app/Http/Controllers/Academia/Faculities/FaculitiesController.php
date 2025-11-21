<?php

namespace App\Http\Controllers\Academia\Faculities;

use App\Http\Controllers\Controller;
use App\Models\Faculties;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DateTimeZone;
use Illuminate\Support\Facades\Validator;

class FaculitiesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $faculties  =Faculties::with(['programs','department'])->orderByDesc('faculty_id')->get();
        return view('academia.faculities.faculities_defination.index',compact('faculties'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        return view('academia.faculities.faculities_defination.create-form');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'faculty' => 'required',
            'faculty_short_name' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {
            $faculty_last   =Faculties::max('faculty_id');

            $faculty = Faculties::create(
                [
                    'faculty_id' => $faculty_last+1,
                    'faculty' => $request->faculty,
                    'faculty_short_name' => $request->faculty_short_name,
                    'faculty_short_code' => $request->faculty_short_code,
                    'enable_flag' => "Y",
                    'academic_flag' => "Y",
                ]
            );

            return redirect()->back()->with('success', 'Faculty created successfully');
        }

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $faculity   =Faculties::find($id);

        return view('academia.faculities.faculities_defination.update-form', compact( 'faculity'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {

        $faculties = Faculties::findorfail($id);
        // dd(request(['name']));
        $validator = Validator::make($request->all(), [
            'faculty' => 'required',
            'faculty_short_name' => 'required'
        ]);


        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {

            $faculties->faculty = $request->faculty;
            $faculties->faculty_short_name = $request->faculty_short_name;
            $faculties->faculty_short_code = $request->faculty_short_code;

            $faculties->save();
            return redirect()->back()->with('success', 'Faculty Updated successfully');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }


    /**
     *get sub module
     **/
    public function getInstitute(Request $request)
    {
        $html = "";

        if (!is_null($request->faculty_id)) {

            $faculty_id = $request->faculty_id;
            $faculty_institutes = Faculties::where('faculty_id', $faculty_id)->with('institutes')->first();

            $html .= "<option value=''>Select Institute</option>";
            foreach ($faculty_institutes->institutes as $key => $faculty_institute) {
                $html .= "<option value='$faculty_institute->institute_id'>$faculty_institute->institute_name</option>";
            }

            return response()->json([
                'html' => $html,
                'status' => true,
                'code' => 201,
            ]);

        }
        return response()->json([
            'html' => $html,
            'status' => false,
            'code' => 400,
        ]);

    }
}

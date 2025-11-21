<?php

namespace App\Http\Controllers\Academia\Faculities;

use App\Http\Controllers\Controller;
use App\Models\FaculityInstitute;
use App\Models\Faculties;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FacultyInstitutesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $faculty_institutes  =FaculityInstitute::with(['faculty'])->where('enable_flag','Y')->orderByDesc('faculty_id')->get();
        return view('academia.faculities.faculty_institute.index',compact('faculty_institutes'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        $faculties  =Faculties::with(['programs','department'])->orderByDesc('faculty_id')->get();
        return view('academia.faculities.faculty_institute.create-form',compact('faculties'));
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
            'institute_name' => 'required',
            'institute_short_name' => 'required',
            'institute_short_code' => 'required',
            'faculty_id' => 'required',
            'enable_flag' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {
            $institute_last   =FaculityInstitute::max('institute_id');

            $faculty_institute = FaculityInstitute::create(
                [
                    'institute_id' => $institute_last+1,
                    'institute_name' => $request->institute_name,
                    'institute_short_name' => $request->institute_short_name,
                    'institute_short_code' => $request->institute_short_code,
                    'faculty_id' => $request->faculty_id,
                    'institute_category' => $request->institute_category,
                    'enable_flag' => "Y",
                ]
            );

            return redirect()->back()->with('success', 'FaculityInstitute created successfully');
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
        $faculty_institute   =FaculityInstitute::where('institute_id',$id)->first();
        $faculties  =Faculties::with(['programs','department'])->orderByDesc('faculty_id')->get();

        return view('academia.faculities.faculty_institute.update-form', compact( 'faculties','faculty_institute'));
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
        //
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
}

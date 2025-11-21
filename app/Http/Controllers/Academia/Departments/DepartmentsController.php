<?php

namespace App\Http\Controllers\Academia\Departments;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Faculties;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DepartmentsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $departments = Department::with(['faculty'])->orderByDesc('department_id')->get();
        return view('academia.departments.departments_defination.index', compact('departments'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $faculties = Faculties::with(['programs', 'department'])->orderByDesc('faculty_id')->get();

        return view('academia.departments.departments_defination.create-form', compact('faculties'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'department' => 'required',
            'department_short_name' => 'required',
            'department_short_code' => 'required',
            'faculty_id' => 'required',
            'institute_id' => 'required',
            'obe_type' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {
            $department_last = Department::max('department_id');

            $faculty = Department::create(
                [
                    'department_id' => $department_last + 1,
                    'department_name' => $request->department,
                    'department_short_name' => $request->department_short_name,
                    'department_short_code' => $request->department_short_code,
                    'faculty_id' => $request->faculty_id,
                    'institute_id' => $request->institute_id,
                    'enable_flag' => $request->enable_flag,
                    'obe_type' => $request->obe_type,
                ]
            );

            return redirect()->back()->with('success', 'Faculty created successfully');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $department = Department::find($id);
        $faculties = Faculties::with(['programs', 'department'])->orderByDesc('faculty_id')->get();

        return view('academia.departments.departments_defination.update-form', compact('department', 'faculties'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $department = Department::findorfail($id);
        // dd(request(['name']));
        $validator = Validator::make($request->all(), [
            'department' => 'required',
            'department_short_name' => 'required',
            'department_short_code' => 'required',
            'faculty_id' => 'required',
            'institute_id' => 'required'
        ]);


        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {

            $department->department_name = $request->department;
            $department->department_short_name = $request->department_short_name;
            $department->department_short_code = $request->department_short_code;
            $department->faculty_id = $request->faculty_id;
            $department->institute_id = $request->institute_id;
            $department->enable_flag = $request->enable_flag;

            $department->save();
            return redirect()->back()->with('success', 'Department Updated successfully');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}

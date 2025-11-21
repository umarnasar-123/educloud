<?php

namespace App\Http\Controllers\Academia\Campuses;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CampusDefinationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        $projects=DB::select("select projects.project_id, project as project_name, projects.short_code,(select count(*) from students_enrollment
                where status='Active' and class_code_id in
                (select class_code_id from main_class_codes where
                class_status='Running' and project_id=projects.project_id))
                as Active_students,(SELECT count(*) from employees where
                type='Visiting' and emp_status='Active' and projects.project_id = employees.project_id) as visiting_employees,
                projects.project_short_name as project_Short_name, count(*) as active_employees
                FROM projects Left JOIN  employees ON
                projects.project_id = employees.project_id
                and employees.project_id = projects.project_id
                and employees.emp_status='Active'
                group by Project, projects.project_short_name, projects.project_id, projects.short_code");
        // dd($projects);

        // die;

        return view('academia.campuses.campus_defination.index',compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        return view('academia.campuses.campus_defination.create-form');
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
            'project' => 'required',
            'project_short_name' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {
            $project_last   =Project::max('project_id');

            $project = Project::create(
                [
                    'project_id' => $project_last+1,
                    'project' => $request->project,
                    'project_short_name' => $request->project_short_name,
                    'short_code' => $request->project_short_code,
                    'address' => $request->address,
                    'phone_no' => $request->phone_no,
                    'fax_no' => $request->fax_no,
                    'web' => $request->web,
                    'email' => $request->email,
                    'enable_flag' => "Y",
                    'project_status' => "Active",
                ]
            );

            return redirect()->back()->with('success', 'Project created successfully');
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
        //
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

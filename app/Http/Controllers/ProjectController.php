<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\EmployeesTiming;
use App\Models\Project;
use App\Models\Employee;

class ProjectController extends Controller
{
    //
    public  function index()
    {
        $users = Employee::select('projects.project', 'projects.project_short_name')
            ->join('projects', 'employees.project_id', '=', 'projects.project_id')
            ->where('employees.emp_status', '=', 'Active')->where('employees.project_id', '=', '1')
            ->first();


        // die;
        $projects = DB::select("select projects.project_id, project as project_name,(select count(*) from students_enrollment
                where status='Active' and class_code_id in
                (select class_code_id from main_class_codes where
                class_status='Running' and project_id=projects.project_id))
                as Active_students,(SELECT count(*) from employees where
                type='Visiting' and emp_status='Active' and projects.project_id = employees.project_id) as visiting_employees,
                projects.project_short_name as project_Short_name, count(*) as active_employees
                FROM employees INNER JOIN projects ON
                projects.project_id = employees.project_id
                and employees.project_id = projects.project_id
                and employees.emp_status='Active'
                group by Project, projects.project_short_name, projects.project_id");
        // dd($projects);

        // die;

        return view("project.project_index", compact('projects'));
    }

    public function create()
    {
        return view("project.project_create");
    }

    public function edit($id)
    {
        $program = EmployeesTiming::find($id);
        //        dd($program->id);

        return view("emp_indivisual_timing.emp_indivisual_timing_edit", ['program' => $program]);
    }

    public function update(Request $request, $id)
    {

        //        dd($program->id);
        $program = EmployeesTiming::findorfail($id);

        $validator = Validator::make($request->all(), [
            'time_in' => 'required|string',

        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {

            $program->time_in = $request->time_in;
            $program->time_out = $request->time_out;
            $program->save();

            return redirect()->back()->with('success', 'Timing Updated successfully');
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

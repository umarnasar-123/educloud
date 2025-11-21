<?php

namespace App\Http\Controllers\Academia\Campuses;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Project;
use App\Models\ProjectAccessibleToUser;
use App\Models\WebMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;

class CampusAccessToUsersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        $query ="select EMP_ID,
            (select emp_name from employees where emp_id=a.emp_id) as Emp_Name,
            (select designation from employee_current_designation where emp_id=a.emp_id) Designation,
            (select project from projects where project_id=(select project_id from employees where emp_id=a.emp_id)) Project,
            rtrim (xmlagg (xmlelement (b,project  || ',')).extract ('//text()'), ',') Projects,
            count(*) as No_of_Projects
            from PROJECTS_ACCESSIBLE_TO_USER a,projects b
            where a.project_id=b.project_id
            group by emp_id
            order by upper(emp_name)";
        $project_assigned_to_users   = DB::select($query);
        return view('academia.campuses.campuses_access_user.index')
            ->with('project_assigned_to_users',$project_assigned_to_users);;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {

        $projects = Project::where('project_status', 'Active')->get();
        $employee_projects  =   [];

        $permissions_html = "";
        if ($request->permission_emp_id ) {
            $emp_id = $request->permission_emp_id;
            $employee = Employee::where('emp_id', $emp_id)->with('department', 'designation', 'projects')->first();
            $employee_projects  =   $employee->projects->pluck('project_id')->toArray();
            $permission_index=1;

            foreach ($employee->projects as $key => $emp_project) {
                $permissions_html .= "<tr>";
                $permissions_html .= "<td><input type='checkbox' class='all_check' name='program_ids[]' id='program_ids_$permission_index'
                                                onclick='check_row($permission_index)'  value='$emp_project->project_id'></td>";
                $permissions_html .= "<td>$emp_project->project</td>";
                $permissions_html .= "</tr>";
                $permission_index++;

            }
            return view('academia.campuses.campuses_access_user.create-form')
                ->with([
                    'employee_projects' => $employee_projects,
                    'projects' => $projects,
                    'employee' => $employee,
                    'permissions_html' => $permissions_html
                ]);
        }


        return view('academia.campuses.campuses_access_user.create-form')->with([
            'employee_projects' => $employee_projects,
            'projects' => $projects,
            'permissions_html' => $permissions_html
        ]);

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
            'emp_id_permission' => 'required',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        } else {

            $emp_id = $request->emp_id_permission;
            $employee = Employee::where('emp_id', $emp_id)->with('department', 'designation')->first();
            $input = $request->all();
            if ( !empty( $input['program_ids']) ){
                foreach ($input['program_ids'] as $key => $value) {
                   $project_access  =ProjectAccessibleToUser::where('emp_id',$emp_id)->where('project_id',$value)->first();

                    DB::table('projects_accessible_to_user')->where('emp_id',$emp_id)->where('project_id',$value)->delete();


                }


            }else{


            }

            return redirect()->back()->with('success', 'Campus Access Deleted successfully');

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
        //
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
        //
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

    public function getUserPermissions(Request $request)
    {
        if ($request->permission_emp_id) {

            $emp_id = $request->permission_emp_id;
            $employee = Employee::where('emp_id', $emp_id)->with('department', 'designation', 'projects')->first();
            $employee_projects  =   $employee->projects->pluck('project_id')->toArray();
            $projects = Project::where('project_status', 'Active')->get();
            $permissions_html = "";
            if ($employee) {
                $permission_index=1;
                foreach ($employee->projects as $key => $emp_project) {
                        $permissions_html .= "<tr>";
                        $permissions_html .= "<td><input type='checkbox' class='all_check' name='program_ids[]' id='program_ids_$permission_index'
                                                onclick='check_row($permission_index)'  value='$emp_project->project_id'></td>";
                        $permissions_html .= "<td>$emp_project->project</td>";
                        $permissions_html .= "</tr>";
                        $permission_index++;

                }

            }

            return view('academia.campuses.campuses_access_user.create-form')
                ->with([
                    'employee_projects' => $employee_projects,
                    'projects' => $projects,
                    'employee' => $employee,
                    'permissions_html' => $permissions_html
                ]);
            return \Redirect::route('campus.access_to_users.create', ['emp_id' => $emp_id])->with([
                'modules' => $modules,
                'employee' => $employee
            ]);
        }

        if ($request->permission_emp_id && !is_null($request->permission_module_id)) {
            $emp_id = $request->emp_id;
            $employee = Employee::where('emp_id', $emp_id)->with('department', 'designation')->first();

        }
    }

    /**
     *assign module permissions to user
     **/
    public function assignPermissionsToUser(Request $request)
    {
        if (!is_null($request->module_data)) {
            $emp_id = $request->permission_emp_id;
            $project_id = $request->module_data;

            DB::table('projects_accessible_to_user')->insert(
                ['emp_id' => $emp_id, 'project_id' => $project_id]
            );

            return response()->json([
                'MSG' => "Permissions Synced",
                'emp_id' => $emp_id,
                'status' => true,
                'code' => 201,
            ]);

        }
        return response()->json([
            'MSG' => "Error ",
            'status' => false,
            'code' => 400,
        ]);

    }
}

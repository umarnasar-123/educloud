<?php

namespace App\Http\Controllers\Academia\Departments;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\DeptAccessibleToUser;
use App\Models\Employee;
use App\Models\Faculties;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DepartmentsAccessToUsersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $query ="select EMP_ID,
                (select emp_name from employees where emp_id=a.emp_id) as Emp_Name,
                (select designation from employee_current_designation where emp_id=a.emp_id) Designation
                ,(select project from projects where project_id=(select project_id from employees where emp_id=a.emp_id)) Project
                ,b.department_short_name Departments
                ,count(*) as No_of_Departments
                from DEPT_ACCESSIBLE_TO_USER a,departments b
                where a.department_id=b.department_id
                group by emp_id,b.department_short_name
                order by upper(emp_name)";
        $department_assigned_to_users   = DB::select($query);

        return view('academia.departments.departments_access_user.index')
            ->with('department_assigned_to_users',$department_assigned_to_users);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $departments = Department::where('enable_flag', 'Y')->get();
        $employee_department  =   [];

        $permissions_html = "";
        if ($request->permission_emp_id ) {
            $emp_id = $request->permission_emp_id;
            $employee = Employee::where('emp_id', $emp_id)->with('department', 'designation', 'faculities','departments')->first();

            $employee_department  =   DeptAccessibleToUser::where('emp_id',$emp_id)->pluck('department_id')->toArray();
            $employee_departments  =   DeptAccessibleToUser::where('emp_id',$emp_id)->with('department')->get();
            $permission_index=1;

            foreach ($employee_departments as $key => $emp_department) {
                $permissions_html .= "<tr>";
                $permissions_html .= "<td><input type='checkbox' class='all_check' name='department_ids[]' id='department_ids_$permission_index'
                                               value='".$emp_department->department->department_id."'></td>";
                $permissions_html .= "<td>".$emp_department->department->department_name."</td>";
                $permissions_html .= "</tr>";
                $permission_index++;

            }
            return view('academia.departments.departments_access_user.create-form')
                ->with([
                    'employee_department' => $employee_department,
                    'departments' => $departments,
                    'employee' => $employee,
                    'permissions_html' => $permissions_html
                ]);
        }


        return view('academia.departments.departments_access_user.create-form')->with([
            'employee_department' => $employee_department,
            'departments' => $departments,
            'permissions_html' => $permissions_html
        ]);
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
            'emp_id_permission' => 'required',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        } else {
            $emp_id = $request->emp_id_permission;
            $input = $request->all();
            if ( !empty( $input['department_ids']) ){
                foreach ($input['department_ids'] as $key => $value) {
                    DB::table('dept_accessible_to_user')->where('emp_id',$emp_id)->where('department_id',$value)->delete();
                }
            }else{
                return redirect()->back()->with('danger', 'Kindly Select Department');
            }
            return redirect()->back()->with('success', 'Campus Access Deleted successfully');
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

    public function assignPermissionsToUser(Request $request)
    {
        if (!is_null($request->module_data)) {
            $emp_id = $request->permission_emp_id;
            $department_id = $request->module_data;

            DB::table('dept_accessible_to_user')->insert(
                ['emp_id' => $emp_id, 'department_id' => $department_id]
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

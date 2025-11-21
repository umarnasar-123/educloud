<?php

namespace App\Http\Controllers\Academia\Faculities;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\FaculityAccessibleToUser;
use App\Models\Faculties;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class FaculitiesAccessToUsersController extends Controller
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
                (select designation from employee_current_designation where emp_id=a.emp_id) Designation,
                (select project from projects where project_id=(select project_id from employees where emp_id=a.emp_id)) Project,
                rtrim (xmlagg (xmlelement (b,faculty_short_name  || ',')).extract ('//text()'), ',') Faculties,
                count(*) as No_of_Faculties
                from FACULTY_ACCESSIBLE_TO_USER a,faculties b
                where a.faculty_id=b.faculty_id
                group by emp_id
                order by upper(emp_name)";
        $faculities_assigned_to_users   = DB::select($query);
        return view('academia.faculities.faculities_access_user.index')
            ->with('faculities_assigned_to_users',$faculities_assigned_to_users);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $faculties = Faculties::where('enable_flag', 'Y')->where('academic_flag', 'Y')->get();
        $employee_faculities  =   [];

        $permissions_html = "";
        if ($request->permission_emp_id ) {
            $emp_id = $request->permission_emp_id;
            $employee = Employee::where('emp_id', $emp_id)->with('department', 'designation', 'faculities')->first();
            $employee_faculities  =   $employee->faculities->pluck('faculty_id')->toArray();
            $permission_index=1;

            foreach ($employee->faculities as $key => $emp_faculty) {
                $permissions_html .= "<tr>";
                $permissions_html .= "<td><input type='checkbox' class='all_check' name='faculty_ids[]' id='faculty_ids_$permission_index'
                                                onclick='check_row($permission_index)'  value='$emp_faculty->faculty_id'></td>";
                $permissions_html .= "<td>$emp_faculty->faculty</td>";
                $permissions_html .= "</tr>";
                $permission_index++;

            }
            return view('academia.faculities.faculities_access_user.create-form')
                ->with([
                    'employee_faculities' => $employee_faculities,
                    'faculties' => $faculties,
                    'employee' => $employee,
                    'permissions_html' => $permissions_html
                ]);
        }


        return view('academia.faculities.faculities_access_user.create-form')->with([
            'employee_faculities' => $employee_faculities,
            'faculties' => $faculties,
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
            if ( !empty( $input['faculty_ids']) ){
                foreach ($input['faculty_ids'] as $key => $value) {

                    DB::table('faculty_accessible_to_user')->where('emp_id',$emp_id)->where('faculty_id',$value)->delete();

                }

            }else{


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
            $faculty_id = $request->module_data;

            DB::table('faculty_accessible_to_user')->insert(
                ['emp_id' => $emp_id, 'faculty_id' => $faculty_id]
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

    public function getUserPermissions(Request $request)
    {

        $faculties = Faculties::where('enable_flag', 'Y')->where('academic_flag', 'Y')->get();

        if ($request->permission_emp_id) {

            $emp_id = $request->permission_emp_id;
            $employee = Employee::where('emp_id', $emp_id)->with('department', 'designation', 'faculities')->first();
            $employee_faculities  =   $employee->faculities->pluck('faculty_id')->toArray();
            $permissions_html = "";
            if ($employee) {
                $permission_index=1;
                foreach ($employee->faculities as $key => $emp_faculty) {
                    $permissions_html .= "<tr>";
                    $permissions_html .= "<td><input type='checkbox' class='all_check' name='faculty_ids[]' id='faculty_ids_$permission_index'
                                                onclick='check_row($permission_index)'  value='$emp_faculty->faculty_id'></td>";
                    $permissions_html .= "<td>$emp_faculty->faculty</td>";
                    $permissions_html .= "</tr>";
                    $permission_index++;

                }

            }

            return view('academia.faculities.faculities_access_user.create-form')
                ->with([
                    'employee_faculities' => $employee_faculities,
                    'faculties' => $faculties,
                    'employee' => $employee,
                    'permissions_html' => $permissions_html
                ]);
            return \Redirect::route('faculities.access_to_users.create', ['emp_id' => $emp_id])->with([
                'modules' => $modules,
                'employee' => $employee
            ]);
        }

        if ($request->permission_emp_id && !is_null($request->permission_module_id)) {
            $emp_id = $request->emp_id;
            $employee = Employee::where('emp_id', $emp_id)->with('department', 'designation')->first();

        }
    }
}

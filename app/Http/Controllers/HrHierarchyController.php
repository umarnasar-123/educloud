<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class HrHierarchyController extends Controller
{
    public function hrEmpHierarchyList()
    {
        $emp_hierarchy = DB::table('leave_hierarchy as lh')
            ->join('employees as emp', 'lh.emp_id', '=', 'emp.emp_id')
            ->join('employees as rt', 'lh.level_id', '=', 'rt.emp_id')
            ->select('lh.id', 'lh.emp_id', 'lh.level_id', 'lh.level_no', 'lh.created_at', 'emp.emp_id', 'emp.emp_name', 'rt.emp_name as report_to')
            ->groupBy('emp.emp_id', 'lh.emp_id', 'lh.id', 'lh.level_id', 'lh.level_no', 'lh.created_at', 'emp.emp_name', 'rt.emp_name')
            ->get();

        return view('hr_emp_hierarchy.hr_emp_hierarchy_list')->with(['emp_hierarchy' => $emp_hierarchy]);
    }

    public function hrEmpHierarchy()
    {

        $all_emp_data = DB::select("select * from employees where emp_status='Active' order by emp_name ASC");

        return view('hr_emp_hierarchy.hr_emp_hierarchy_form')->with(['all_emp_data' => $all_emp_data]);
    }

    public function hrEmpLevel()
    {

        //$all_emp_data = DB::select("select * from employees where emp_status='Active' order by emp_name ASC");
        $all_emp_data = DB::select("select * from employees order by emp_name ASC");

        return view('hr_emp_hierarchy.hr_emp_level_form')->with(['all_emp_data' => $all_emp_data]);
    }

    public function hrEmpHierarchyCreate(Request $request)
    {

        /*$pendingLeave = DB::table('employee_leaves')
            ->select('*')
            ->where('emp_id', '=', $request->hierarchy[1]['emp_id'])
            ->where('status', '=', 'Pending')
            ->get();

        */

        /*if ( count($pendingLeave) != 0) {
            return redirect('/hr/emp/hierarchy')->with(['errors' => 'Approve pending leaves first then update hierarchy levels.']);
        }*/

        DB::table('leave_hierarchy')->where('emp_id', $request->hierarchy[1]['emp_id'])->delete();

        $count = 1;
        foreach ($request->hierarchy as $row) {

            $post['emp_id'] = $row['emp_id'];
            $post['level_id'] = $row['level_id'];
            $post['level_no'] = $count;
            $post['created_at'] = date('Y-m-d');

            $getHierarch = DB::table('leave_hierarchy')->select('emp_id')->where('emp_id', $row['emp_id'])->count();

            //$row['level_no']
            /*if($getHierarch != null){

                DB::table('leave_hierarchy')->where('emp_id',$row['emp_id'])->delete();

                DB::insert("insert into leave_hierarchy (id,emp_id,level_id,level_no,created_at)
                      values (LEAVE_HIERARCHY_FOREGIN_KEY.nextval, '". $post['emp_id'] ."', '". $post['level_id'] ."',
                       '". $post['level_no'] ."','".$post['created_at']."')");

            } else {*/

            DB::insert("insert into leave_hierarchy (id,emp_id,level_id,level_no,created_at)
                      values (LEAVE_HIERARCHY_FOREGIN_KEY.nextval, '" . $post['emp_id'] . "', '" . $post['level_id'] . "',
                       '" . $post['level_no'] . "','" . $post['created_at'] . "')");

            //}

            /*DB::insert("insert into leave_hierarchy (id,emp_id,level_id,level_no,created_at)
                      values (LEAVE_HIERARCHY_FOREGIN_KEY.nextval, '". $post['emp_id'] ."', '". $post['level_id'] ."',
                       '". $post['level_no'] ."','".$post['created_at']."')");*/


            /*add approval menu to authority*/
            /*$approval_role = "Approval Menu";
            $employee = Employee::where('roles_name', 'not like', "%Approval Menu%")->find($row['level_id']);
            if ($employee) {
                if (!is_null($employee->roles_name)) {

                    $role_names_array = explode(',', $employee->roles_name);
                    $role_names_array[2] = $approval_role;
                    $roles = Role::whereIn('name', $role_names_array)->with('permissions')->get();
                    $roles_name = $employee->roles_name . ',' . $approval_role;
                    $add_permission = [];

                    foreach ($roles as $role) {

                        $add_permission[] = $role->permissions;
                    }

                    $employee->syncPermissions($add_permission);

                    DB::statement("update employees set roles_name='$roles_name' where emp_id='$employee->emp_id'");
                    echo "applied on " . $employee->emp_name . ' as ' . $role->name;
                }
            }*/

            $count++;
        }

        $pendingLeave = DB::table('employee_leaves')
            ->select('*')
            ->where('emp_id', '=', $request->hierarchy[1]['emp_id'])
            ->where('status', '=', 'Pending')
            ->get();


        /*if ( count($pendingLeave) != 0) {

            foreach ($pendingLeave as $item){

                $post = [
                    'level1' => '',
                    'level2' => '',
                    'level3' => '',
                    'level4' => '',
                    'level5' => '',
                    'level6' => '',
                    'level7' => '',
                    'level8' => '',
                    'level9' => '',
                    'level10' => '',
                ];

                DB::table('employee_leaves')
                    ->where('status','Pending')
                    ->where('emp_id',  $request->hierarchy[1]['emp_id'])
                    ->where('id',  $item->id)
                    ->update($post);
            }


            $empId = $request->hierarchy[1]['emp_id'];
            $getHierarch = DB::table('leave_hierarchy')->where('emp_id', $empId)->count();

            $updateFields = [];
            for ($i = 1; $i <= $getHierarch; $i++) {
                $updateFields["level{$i}"] = 'P';
            }


            foreach ($pendingLeave as $rows) {
                DB::table('employee_leaves')
                    ->where('status', 'Pending')
                    ->where('emp_id', $empId)
                    ->where('id', $rows->id)
                    ->update($updateFields);
            }

        }*/

        return redirect('/hr/emp/hierarchy/list')->with('status', 'Leave Hierarchy Created successfully');
    }

    public function hrEmpHierarchyEdit(Request $request)
    {
        $id = $request->route('id');

        $emp_hierarchy = DB::table('leave_hierarchy')->select('*')->where('id', '=', $id)->first();

        $all_emp_data = DB::select("select * from employees where emp_status='Active'");

        $level = array(1, 2, 3, 4, 5, 6);

        return view('hr_emp_hierarchy.hr_emp_hierarchy_form_edit')->with(['all_emp_data' => $all_emp_data, 'emp_hierarchy' => $emp_hierarchy, 'level' => $level]);
    }

    public function hrEmpHierarchyUpdate(Request $request)
    {

        $id = $request->id;
        $post['emp_id'] = $request->emp_id;
        $post['level_id'] = $request->level_id;
        $post['level_no'] = $request->level_no;
        $post['updated_at'] = date('Y-m-d');

        /*add approval menu to authority*/
        $approval_role = "Approval Menu";
        $employee = Employee::where('roles_name', 'not like', "%Approval Menu%")->find($request->level_id);

        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        if ($employee) {
            if (!is_null($employee->roles_name)) {

                $role_names_array = explode(',', $employee->roles_name);
                $role_names_array[2] = $approval_role;
                $roles = Role::whereIn('name', $role_names_array)->with('permissions')->get();
                $roles_name = $employee->roles_name . ',' . $approval_role;
                $add_permission = [];

                foreach ($roles as $role) {

                    $add_permission[] = $role->permissions;
                }

                $employee->syncPermissions($add_permission);

                DB::statement("update employees set roles_name='$roles_name' where emp_id='$employee->emp_id'");
                echo "applied on " . $employee->emp_name . ' as ' . $role->name;
            }
        }

        DB::table('leave_hierarchy')->where('id', $id)->update($post);

        return redirect('/hr/emp/hierarchy/list')->with('status', 'Leave Hierarchy Updated Successfully');
    }


    public function hrEmpLevelUpdate(Request $request)
    {

        $post['level_id'] = $request->level_to;
        $post['status'] = $request->level_status;
        $post['updated_at'] = date('Y-m-d');

        $nPost['hod'] = $request->level_to;

        if ($request->department != null) {

            $department = $request->department;
            $currentLevel = $request->level_from;

            $deptEmp = DB::table('employees e')
                ->join('departments d', 'e.department_id', '=', 'd.department_id')
                ->select('e.emp_id', 'e.emp_name', 'hod', 'e.department_id', 'd.department_name')
                ->where('e.department_id', $department)
                ->where('e.hod', $currentLevel)
                ->get();

            foreach ($deptEmp as $de) {

                if ($post['status'] == 'T') {

                    DB::table('leave_hierarchy')
                        ->where('emp_id', $de->emp_id)
                        ->where('level_id', $request->level_from)
                        ->update($post);
                } elseif ($post['status'] == 'B') {

                    DB::table('leave_hierarchy')
                        ->where('emp_id', $de->emp_id)
                        ->where('level_id', $request->level_from)
                        ->where('status', '=', 'T')
                        ->update($post);
                } elseif ($post['status'] == 'Pr') {

                    DB::table('leave_hierarchy')
                        ->where('emp_id', $de->emp_id)
                        ->where('level_id', $request->level_from)
                        ->update($post);
                }

                DB::table('employees')
                    ->where('emp_id', $de->emp_id)
                    ->where('department_id', $de->department_id)
                    ->where('hod', $currentLevel)
                    ->update($nPost);
            }
        } else {

            if ($post['status'] == 'T') {

                DB::table('leave_hierarchy')
                    ->where('level_id', $request->level_from)
                    ->update($post);
            } elseif ($post['status'] == 'B') {

                DB::table('leave_hierarchy')
                    ->where('level_id', $request->level_from)
                    ->where('status', '=', 'T')
                    ->update($post);
            } elseif ($post['status'] == 'Pr') {

                DB::table('leave_hierarchy')
                    ->where('level_id', $request->level_from)
                    ->update($post);
            }

            DB::table('employees')
                ->where('hod', $request->level_from)
                ->update($nPost);
        }

        /*add approval menu to authority*/
        $approval_role = "Approval Menu";
        $employee = Employee::where('roles_name', 'not like', '%Approval Menu%')->where('emp_id', $request->level_to)->first();

        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        if ($employee) {
            if (!is_null($employee->roles_name)) {

                $role_names_array = explode(',', $employee->roles_name);
                $role_names_array[] = $approval_role;
                $roles = Role::whereIn('name', $role_names_array)->with('permissions')->get();
                $roles_name = $employee->roles_name . ',' . $approval_role;
                $add_permission = [];

                foreach ($roles as $role) {

                    $add_permission[] = $role->permissions;
                }

                $employee->syncPermissions($add_permission);

                DB::statement("update employees set roles_name='$roles_name' where emp_id='$employee->emp_id'");
            }
        }



        return redirect('/hr/emp/level')->with('status', 'Leave Hierarchy Updated Successfully');
    }

    public function hrHierarchyAddEmpHierarchyRow(Request $request)
    {
        $row = $request->row;
        $emp_selected_id = $request->empName;
        $allEmp = '';

        $selectEmp = DB::table('employees')->select('*')->where('emp_id', '=', $emp_selected_id)->first();

        $selectedEmp = '<option value="' . $selectEmp->emp_id . '">' . $selectEmp->emp_name . ' - ' . $selectEmp->emp_id . '</option>';


        $all_emp_data = DB::select("select * from employees where emp_status='Active' order by emp_name ASC");

        foreach ($all_emp_data as $emp) {
            $allEmp .= '<option value="' . $emp->emp_id . '">' . $emp->emp_name . ' - ' . $emp->emp_id . '</option>';
        }

        $entry = '<div class="form-group removeclass' . $row . '">
<div class="row">
                            <div class="col-sm-4 nopadding">
                                <div class="form-group">
                                    <select class="select2 custom-select form-control required" id="" name="hierarchy[' . $row . '][emp_id]">';
        $entry .= $selectedEmp;

        $entry .= '                            </select>
                                </div>
                            </div>
                            <div class="col-sm-4 nopadding">
                                <div class="form-group">
                                    <select class="select2 custom-select form-control required" id="" name="hierarchy[' . $row . '][level_id]">
                                        <option value="">--- Choose Report To ---</option>';

        $entry .= $allEmp;

        $entry .= '                            </select>
                                </div>
                            </div>
                            <div class="col-sm-4 nopadding">
                                <div class="form-group">
                                    <div class="input-group">
                                        <input type="text" class="form-control required" value="' . $row . '" name="hierarchy[' . $row . '][level_no]" readonly>

                                        <div class="input-group-append">
                                            <button class="btn btn-danger" type="button" onclick="remove_education_fields(' . $row . ');"> <i class="fa fa-minus"></i> </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        </div>';

        return $entry;
    }


    public function hrHierarchyGetEmpHierarchy(Request $request)
    {

        $currentLevel = $request->currentLevel;
        $levelRec = '';
        $departmentDropdown = '';

        $distinctRec = DB::select("SELECT DISTINCT e.department_id, d.department_name
                                        FROM employees e, departments d
                                        where
                                            e.hod = '" . $currentLevel . "'
                                            and e.department_id = d.department_id");


        $departmentDropdown = '<select class="select custom-select form-control" id="department" name="department" required onchange="getdeptEmp();">
                                    <option value="">--- Choose Department ---</option>';

        foreach ($distinctRec as $row) {
            $departmentDropdown .= '<option value="' . $row->department_id . '">' . $row->department_name . '</option>';
        }

        $departmentDropdown .= '</select>';


        $selectEmp = DB::table('leave_hierarchy')
            ->join('employees', 'leave_hierarchy.emp_id', '=', 'employees.emp_id')
            ->join('projects', 'projects.project_id', '=', 'employees.project_id')
            ->select('*')
            ->where('level_id', '=', $currentLevel)
            ->orderBy('project', 'asc')
            ->get();


        $levelRec = '<table id="example23"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>Emp ID</th>
                                <th>Project</th>
                                <th>Employee Name</th>
                                <th>Hierarchy Level</th>
                                <th>Current Status</th>
                                <th>Created Date</th>
                            </tr>
                            </thead>
                            <tbody>';


        foreach ($selectEmp as $row) {
            $levelRec .= '<tr>
                                <td>' . $row->emp_id . '</td>
                                <td>' . $row->project . '</td>
                                <td>' . $row->emp_name . '</td>
                                <td>' . $row->level_no . '</td>
                                <td>' . $row->status . '</td>
                                <td>' . date('d-M-y', strtotime($row->created_at)) . '</td>
                            </tr>';
        }

        $levelRec .= '         </tbody>
                        </table>';

        if (count($distinctRec) > 1) {
            return $departmentDropdown;
        } else {
            return $levelRec;
        }
    }


    public function hrHierarchyGetDeptEmp(Request $request)
    {

        $department = $request->department;
        $currentLevel = $request->currentLevel;
        $levelRec = '';

        $deptEmp = DB::table('employees e')
            ->join('departments d', 'e.department_id', '=', 'd.department_id')
            ->select('e.emp_id', 'e.emp_name', 'hod', 'd.department_name')
            ->where('e.department_id', $department)
            ->where('e.hod', $currentLevel)
            ->get();

        $levelRec = '<table id="example23"
                               class="display nowrap table table-hover table-striped table-bordered"
                               cellspacing="0" width="100%">
                            <thead>
                            <tr>
                                <th>Emp ID</th>
                                <th>Employee Name</th>
                                <th>Department</th>
                            </tr>
                            </thead>
                            <tbody>';

        foreach ($deptEmp as $de) {
            $levelRec .= '<tr>
                            <td>' . $de->emp_id . '</td>
                            <td>' . $de->emp_name . '</td>
                            <td>' . $de->department_name . '</td>
                        </tr>';
        }

        $levelRec .= '         </tbody>
                        </table>';

        return $levelRec;
    }


    public function addResultHierarchyRow(Request $request)
    {

        //dd($request);

        $row = $request->row;
        $emp_selected_id = $request->empName;
        $allEmp = '';

        $selectEmp = DB::table('employees')->select('*')->where('emp_id', '=', $emp_selected_id)->first();

        //$selectedEmp = '<option value="'.$selectEmp->emp_id.'">'.$selectEmp->emp_name.' - '.$selectEmp->emp_id.'</option>';
        $selectedEmp = $selectEmp->emp_name . ' - ' . $selectEmp->emp_id;


        $all_emp_data = DB::select("select * from employees where emp_status='Active' order by emp_name ASC");

        foreach ($all_emp_data as $emp) {
            $allEmp .= '<option value="' . $emp->emp_id . '">' . $emp->emp_name . ' - ' . $emp->emp_id . '</option>';
        }

        $entry = '<div class="form-group removeclass' . $row . '">
<div class="row">
                            <div class="col-sm-4 nopadding">
                                <div class="form-group">
                                <input type="hidden" class="form-control required" value="' . $selectEmp->emp_id . '" id="" name="hierarchy[' . $row . '][emp_id]">
                                <input type="text" class="form-control required" value="' . $selectedEmp . '" id="emp">
                                   ';
        //$entry .= $selectedEmp;

        $entry .= '
                                </div>
                            </div>
                            <div class="col-sm-4 nopadding">
                                <div class="form-group">
                                    <select class="select2 custom-select form-control required" id="" name="hierarchy[' . $row . '][level_id]">
                                        <option value="">--- Choose Report To ---</option>';

        $entry .= $allEmp;

        $entry .= '                            </select>
                                </div>
                            </div>
                            <div class="col-sm-4 nopadding">
                                <div class="form-group">
                                    <div class="input-group">
                                        <input type="text" class="form-control required" value="' . $row . '" name="hierarchy[' . $row . '][level_no]" readonly>

                                        <div class="input-group-append">
                                            <button class="btn btn-danger" type="button" onclick="remove_education_fields(' . $row . ');"> <i class="fa fa-minus"></i> </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        </div>';

        return $entry;
    }
}

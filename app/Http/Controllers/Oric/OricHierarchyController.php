<?php

namespace App\Http\Controllers\Oric;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class OricHierarchyController extends Controller
{
    public function oricHierarchyList()
    {

        $emp_hierarchy = DB::table('oric_approval_hierarchy as oah')
            ->join('employees as emp', 'oah.emp_id', '=', 'emp.emp_id')
            ->join('employees as rt', 'oah.level_id', '=', 'rt.emp_id')
            ->select('oah.id', 'oah.emp_id', 'oah.level_id', 'oah.level_no', 'oah.created_at', 'emp.emp_id', 'emp.emp_name', 'rt.emp_name as report_to')
            ->groupBy('emp.emp_id', 'oah.emp_id', 'oah.id', 'oah.level_id', 'oah.level_no', 'oah.created_at', 'emp.emp_name', 'rt.emp_name')
            ->get();
        //dd($emp_hierarchy);
        return view("oric.oric_hierarchy.oric_emp_hierarchy_list")->with(['emp_hierarchy' => $emp_hierarchy]);
    }

    public function oricHierarchyCreate()
    {
        $all_emp_data = DB::select("select * from employees where emp_status='Active' order by emp_name ASC");

        return view("oric.oric_hierarchy.oric_emp_hierarchy_form")->with(['all_emp_data' => $all_emp_data]);
    }

    public function oricEmpHierarchyCreatePost(Request $request)
    {
        // dd($request->hierarchy, $request->hierarchy[1]['emp_id']);

        DB::table('oric_approval_hierarchy')->where('emp_id', $request->hierarchy[1]['emp_id'])->delete();

        foreach ($request->hierarchy as $row) {

            $post['emp_id'] = $row['emp_id'];
            $post['level_id'] = $row['level_id'];
            $post['level_no'] = $row['level_no'];
            $post['created_at'] = date('Y-m-d');

            $getHierarch = DB::table('oric_approval_hierarchy')->select('emp_id')->where('emp_id', $row['emp_id'])->count();

            DB::insert("insert into oric_approval_hierarchy (id,emp_id,level_id,level_no,created_at)
                      values (ORIC_APPROVAL_SEQ.nextval, '" . $post['emp_id'] . "', '" . $post['level_id'] . "',
                       '" . $post['level_no'] . "','" . $post['created_at'] . "')");


            /*add approval menu to authority*/
            //           $approval_role = "Approval Menu";
            //           $employee = Employee::where('roles_name', 'not like', "%Approval Menu%")->find($row['level_id']);
            //           if($employee){
            //               if (!is_null($employee->roles_name)) {
            //
            //                   $role_names_array = explode(',', $employee->roles_name);
            //                   $role_names_array[2] = $approval_role;
            //                   $roles = Role::whereIn('name', $role_names_array)->with('permissions')->get();
            //                   $roles_name = $employee->roles_name . ',' . $approval_role;
            //                   $add_permission = [];
            //
            //                   foreach ($roles as $role) {
            //
            //                       $add_permission[] = $role->permissions;
            //
            //                   }
            //
            //                   $employee->syncPermissions($add_permission);
            //
            //                   DB::statement("update employees set roles_name='$roles_name' where emp_id='$employee->emp_id'");
            //                   echo "applied on " . $employee->emp_name . ' as ' . $role->name;
            //
            //               }
            //           }
        }

        return redirect('/oric/hierarchy/list')->with('status', 'Leave Hierarchy Created successfully');
    }

    public  function oricEmpLevelForm()
    {
        $all_emp_data = DB::select("select * from employees where emp_status='Active' order by emp_name ASC");
        //dd($all_emp_data);
        return view("oric.oric_hierarchy.oric_emp_level_form")->with(['all_emp_data' => $all_emp_data]);
    }

    public function oricEmpLevelUpdate(Request $request)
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

                    DB::table('oric_approval_hierarchy')
                        ->where('emp_id', $de->emp_id)
                        ->where('level_id', $request->level_from)
                        ->update($post);
                } elseif ($post['status'] == 'B') {

                    DB::table('oric_approval_hierarchy')
                        ->where('emp_id', $de->emp_id)
                        ->where('level_id', $request->level_from)
                        ->where('status', '=', 'T')
                        ->update($post);
                } elseif ($post['status'] == 'Pr') {

                    DB::table('oric_approval_hierarchy')
                        ->where('emp_id', $de->emp_id)
                        ->where('level_id', $request->level_from)
                        ->update($post);
                }

                //               DB::table('employees')
                //                   ->where('emp_id', $de->emp_id)
                //                   ->where('department_id', $de->department_id)
                //                   ->where('hod', $currentLevel)
                //                   ->update($nPost);

            }
        } else {

            if ($post['status'] == 'T') {

                DB::table('oric_approval_hierarchy')
                    ->where('level_id', $request->level_from)
                    ->update($post);
            } elseif ($post['status'] == 'B') {

                DB::table('oric_approval_hierarchy')
                    ->where('level_id', $request->level_from)
                    ->where('status', '=', 'T')
                    ->update($post);
            } elseif ($post['status'] == 'Pr') {

                DB::table('oric_approval_hierarchy')
                    ->where('level_id', $request->level_from)
                    ->update($post);
            }

            //           DB::table('employees')
            //               ->where('hod', $request->level_from)
            //               ->update($nPost);

        }

        /*add approval menu to authority*/
        //       $approval_role = "Approval Menu";
        //       $employee = Employee::where('roles_name', 'not like', '%Approval Menu%')->where('emp_id',$request->level_to)->first();

        // Reset cached roles and permissions
        //       app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        //
        //       if($employee){
        //           if (!is_null($employee->roles_name)) {
        //
        //               $role_names_array = explode(',', $employee->roles_name);
        //               $role_names_array[] = $approval_role;
        //               $roles = Role::whereIn('name', $role_names_array)->with('permissions')->get();
        //               $roles_name = $employee->roles_name . ',' . $approval_role;
        //               $add_permission = [];
        //
        //               foreach ($roles as $role) {
        //
        //                   $add_permission[] = $role->permissions;
        //
        //               }
        //
        //               $employee->syncPermissions($add_permission);
        //
        //               DB::statement("update employees set roles_name='$roles_name' where emp_id='$employee->emp_id'");
        //
        //           }
        //       }

        return redirect('/oric/emp/level/form')->with('status', 'Leave Hierarchy Updated Successfully');
    }

    public function oricHierarchyAddEmpHierarchyRow(Request $request)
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
                                        <select class="select2 custom-select form-control required" id="" name="hierarchy[' . $row . '][level_no]">

                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                            <option value="4">4</option>
                                            <option value="5">5</option>
                                        </select>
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

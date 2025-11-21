<?php

namespace App\Http\Controllers\AclON;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Students\StudentEnrollment;
use Session;
use Auth;
use View;
use PDF;
use Carbon\Carbon;
use App\Models\Employee;

class AclONController extends Controller
{

    public function create(Request $request)
    {
if (config('database.default') === 'oracle') {

  $register_already_list = DB::select("
                                            SELECT
                                          ROWIDTOCHAR(rowid) as id,
                                                emp_id,
                                                entry_user,
                                                (SELECT responsibility FROM all_rights WHERE page_no = a.page_no) AS responsibility,
                                                page_no,
                                                view_right,
                                                insert_right,
                                                update_right,
                                                delete_right,
                                                role_id
                                            FROM employee_rights a
                                            WHERE emp_id = ?
                                            ORDER BY page_no
                                        ", [$request->emp_id]);
}else{

  $register_already_list = DB::select("
                                            SELECT
                                           id,
                                                emp_id,
                                                entry_user,
                                                (SELECT responsibility FROM all_rights WHERE page_no = a.page_no) AS responsibility,
                                                page_no,
                                                view_right,
                                                insert_right,
                                                update_right,
                                                delete_right,
                                                role_id
                                            FROM employee_rights a
                                            WHERE emp_id = ?
                                            ORDER BY page_no
                                        ", [$request->emp_id]);
}



        $employee = null;
        $emp_id = "";
        $search_message = true;
        $search_emp = $request->input('emp_id');
        // $employee = Employee::where('emp_id', $search_emp)->with('department', 'designation', 'project', 'faculty')->first();


        if (isset($employee->father_name)) {
            if ($employee->gender == "Female" && $employee->marital_status == "Married") {
                $e_status = 'W/O';
            } elseif ($employee->gender == "Female") {
                $e_status = 'D/O';
            } else {
                $e_status = 'S/O';
            }
        } else {
            $e_status = '';
            $father_name = '';
        }

            // dd($employee->faculty_short_name);

        $emp = DB::table('employees as e')->select('e.emp_id', 'e.emp_name', 'a.designation', 'd.department_name')
            ->leftJoin('emp_designation as a', 'a.designation_id', '=', 'e.designation_id') // Join with projects table
            ->leftJoin('departments as d', 'd.department_id', '=', 'e.department_id') // Join with projects table
            ->where('e.emp_status', 'Active')
            ->orderBy('e.emp_name', 'ASC')
            ->get();


        if (isset($request->submitbtn)) {
            $search_message = false;
            $emp_id = $request->emp_id;
        }
        if ($request->emp_id) {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        // dd($show_all_view);


        return view('acl_old_new.create', compact('employee', 'emp_id', 'emp', 'search_emp', 'e_status', 'search_message', 'show_all_view'));
    }

    public function searchEmployees(Request $request)
    {
        $searchValue = $request->input('search_emp');
        $selectedStatus = $request->input('emp_status');

        $query = Employee::query();

        if ($searchValue) {
            $searchValueLower = strtolower($searchValue);
            $query->where(function ($query) use ($searchValueLower, $searchValue) {
                $query->whereRaw('LOWER(emp_name) LIKE ?', ['%' . $searchValueLower . '%'])
                    ->orWhere('emp_id', 'LIKE', '%' . $searchValue . '%');
            });
        }

        if ($selectedStatus) {
            $query->where('emp_status', $selectedStatus);
        }

        $query
            ->leftJoin('departments', 'employees.department_id', '=', 'departments.department_id')
            ->leftJoin('faculties', 'employees.faculty_id', '=', 'faculties.faculty_id')
            ->leftJoin('projects', 'employees.project_id', '=', 'projects.project_id')
            ->leftJoin('emp_designation', 'employees.designation_id', '=', 'emp_designation.designation_id')
            ->select('employees.*', 'faculties.faculty_short_name', 'projects.project', 'departments.department_name', 'emp_designation.designation')
            ->orderByRaw("CASE WHEN LOWER(emp_name) = ? THEN 0 ELSE 1 END, emp_name", [$searchValueLower]);

        $results = $query->get();
        $data = [];
        foreach ($results as $key => $value) {
            $imageSrc = @getimagesize(url('/public/profile_images/' . $value->emp_id . '.jpg'))
                ? url('/public/profile_images/' . $value->emp_id . '.jpg')
                : asset('/public/profile_images/avatar.png');

            $data[] = [

                'emp_id' => $value->emp_id,
                'emp_name' => $value->emp_name,
                'father_name' => $value->father_name,
                'emp_status' => $value->emp_status,
                'designation' => $value->designation,
                'project' => $value->project,
                'faculty_short_name' => $value->faculty_short_name,
                'department_name' => $value->department_name,
                'web_access' => $value->web_access,

                'image' => '<img style="border: 2px solid #CCC; border-radius: 8px;" src="' . $imageSrc . '" class="img-fluid">',
            ];
        }

        return response()->json($data);
    }

    public function getDeptEmp()
    {
        $departmentId = auth()->user()->department_id;

        $employees = Employee::leftJoin('departments', 'employees.department_id', '=', 'departments.department_id')
            ->leftJoin('faculties', 'employees.faculty_id', '=', 'faculties.faculty_id')
            ->leftJoin('projects', 'employees.project_id', '=', 'projects.project_id')
            ->leftJoin('emp_designation', 'employees.designation_id', '=', 'emp_designation.designation_id')
            ->select(
                'employees.*',
                'faculties.faculty_short_name',
                'projects.project',
                'departments.department_name',
                'emp_designation.designation'
            )
            ->where('employees.department_id', $departmentId)
            ->get();

        $data = [];
        foreach ($employees as $key => $value) {
            $imageSrc = @getimagesize(url('/public/profile_images/' . $value->emp_id . '.jpg'))
                ? url('/public/profile_images/' . $value->emp_id . '.jpg')
                : asset('/public/profile_images/avatar.png');

            $data[] = [

                'emp_id' => $value->emp_id,
                'emp_name' => $value->emp_name,
                'father_name' => $value->father_name,
                'emp_status' => $value->emp_status,
                'designation' => $value->designation,
                'project' => $value->project,
                'faculty_short_name' => $value->faculty_short_name,
                'department_name' => $value->department_name,
                'web_access' => $value->web_access,
                'image' => '<img style="border: 2px solid #CCC; border-radius: 8px;" src="' . $imageSrc . '" class="img-fluid">',
            ];
        }

        return response()->json($data);
    }

    public function store(Request $request)
    {
        $userprofile = session()->get('userinfo');
        if ($request->page_no != null) {

            $data = DB::table('employee_rights')->insert(
                [
                    'emp_id' => $request->emp_id,
                    'page_no' => $request->page_no,
                    'view_right' => 'Y',
                    'insert_right' => 'Y',
                    'update_right' => 'Y',
                    'delete_right' => 'Y',
                    'cms_lock' => 1,
                    'entry_user' => $userprofile->emp_id
                ]
            );

            /*$data = DB::table('employee_rights_approval')->insert(
                [
                    'emp_id' => $request->emp_id,
                    'page_no' => $request->page_no,
                    'view_right' => 'Y',
                    'insert_right' => 'Y',
                    'update_right' => 'Y',
                    'delete_right' => 'Y',
                    'cms_lock' => 1,
                    'entry_user' => $userprofile->emp_id
                ]
            );*/

            $data = DB::table('employee_rights_approval_log')->insert(
                [
                    'emp_id' => $request->emp_id,
                    'page_no' => $request->page_no,
                    'view_right' => 'Y',
                    'insert_right' => 'Y',
                    'update_right' => 'Y',
                    'delete_right' => 'Y',
                    'cms_lock' => 1,
                    'entry_user' => $userprofile->emp_id,
                    'approved_by' => '1004736',
                    'status' => 'Assign'
                ]
            );

        } else {
            return response()->json(['error' => true]);
        }
if (config('database.default') === 'oracle') {
        // GET DATA FOR ALREADY REGISTER
        $register_already_list = DB::select("select
        ROWIDTOCHAR(rowid) as row_id,
        emp_id,
        entry_user,
        (select responsibility from all_rights where page_no=a.page_no) responsibility,
        page_no,
        view_right,
        insert_right,
        update_right,
        delete_right,
        role_id
        from employee_rights a
        where emp_id='" . $request->emp_id . "'
        order by page_no");
 } else{
 $register_already_list = DB::select("select
         id,
        emp_id,
        entry_user,
        (select responsibility from all_rights where page_no=a.page_no) responsibility,
        page_no,
        view_right,
        insert_right,
        update_right,
        delete_right,
        role_id
        from employee_rights a
        where emp_id='" . $request->emp_id . "'
        order by page_no");
$register_already_list = fetchLowercaseResults($register_already_list);

        }
        $itemRow = "";
        foreach ($register_already_list as $key => $value) {

            if ($value->insert_right == 'Y') {
                $insert_check = "checked";
            } else {
                $insert_check = "";
            }

            if ($value->update_right == 'Y') {
                $update_check = "checked";
            } else {
                $update_check = "";
            }

            if ($value->delete_right == 'Y') {
                $delete_check = "checked";
            } else {
                $delete_check = "";
            }

            $itemRow .= '<tr>';
            $itemRow .= '<input type="hidden" name="page_no[]" class="pagenocheckbox" value="' . $value->page_no . '">';
            $itemRow .= '<td><input type="checkbox" class="delete-checkbox checkSingle" value="' . $value->page_no . '"></td>';
            $itemRow .= '<td style="font-weight:400;">' . $value->responsibility . '</td>';
            $itemRow .= '<td>' . $value->role_id . '</td>';
            // $itemRow .= '<td><input type="checkbox" class="insertcheckbox" name="insert_right[]" ' . $insert_check . ' value="Y"></td>';
            // $itemRow .= '<td><input type="checkbox" class="updatecheckbox" name="update_right[]" ' . $update_check . ' value="Y"></td>';
            // $itemRow .= '<td><input type="checkbox" class="deletecheckbox" name="delete_right[]" ' . $delete_check . ' value="Y"></td>';
            $itemRow .= '</tr>';
        }
        // return back()->with('status','You have been assigned new rights.');
        return response()->json(['success' => true, 'itemRow' => $itemRow]);
    }

    public function delete(Request $request)
    {
        $userprofile = session()->get('userinfo');
        $selectedItems = $request->input('selectedItems');

        if ($selectedItems != null) {
            $data = DB::table('employee_rights')->where('emp_id', $request->emp_id)->whereIn('page_no', $selectedItems)->delete();

            foreach ($selectedItems as $item){
                DB::table('employee_rights_approval_log')->insert(
                    [
                        'emp_id' => $request->emp_id,
                        'page_no' => $item,
                        'view_right' => 'Y',
                        'insert_right' => 'Y',
                        'update_right' => 'Y',
                        'delete_right' => 'Y',
                        'cms_lock' => 1,
                        'entry_user' => $userprofile->emp_id,
                        'approved_by' => $userprofile->emp_id,
                        'status' => 'Deleted'
                    ]
                );
            }

        } else {
            return response()->json(['error' => true]);
        }

        // GET MODULE DATA
        $get_module_list = DB::select("select responsibility,module_id from all_Rights
        where child_page_no is null and module_id is not null
        order by module_id");
        $module_list = '';
        $module_list .= '<option value="">Select Module</option>';
        foreach ($get_module_list as $row) {
            $module_list .= '<option value="' . $row->module_id . '">' . $row->responsibility . '</option>';
        }
        // GET MODULE DATA

        return response()->json(['success' => true, 'module_list' => $module_list]);
    }

    public function update_checkboxes(Request $request)
    {
        $insertRight = $request->input('insertitem');
        $updateRight = $request->input('updateitem');
        $deleteRight = $request->input('deleteitem');
        $page_no = $request->input('pagenoitem');
        $emp_id = $request->input('emp_id');
        $userprofile = session()->get('userinfo');

        if ($page_no != null) {
            // $testarr=[];
            for ($i = 0; $i < sizeof($page_no); $i++) {
                if ($insertRight[$i] != 'null') {
                    $insertRight_answer = $insertRight[$i];
                } else {
                    $insertRight_answer = null;
                }

                if ($updateRight[$i] != 'null') {
                    $updateRight_answer = $updateRight[$i];
                } else {
                    $updateRight_answer = null;
                }

                if ($deleteRight[$i] != 'null') {
                    $deleteRight_answer = $deleteRight[$i];
                } else {
                    $deleteRight_answer = null;
                }
                // $testarr[]=DB::select("select * from employee_rights where emp_id='".$emp_id."' and page_no='".$page_no[$i]."' ");
                $record = DB::statement("update employee_rights set insert_right='" . $insertRight_answer . "' , update_right='" . $updateRight_answer . "' , delete_right='" . $deleteRight_answer . "' where emp_id='" . $emp_id . "' and page_no='" . $page_no[$i] . "' ");
                //$record = DB::statement("update employee_rights_approval set insert_right='" . $insertRight_answer . "' , update_right='" . $updateRight_answer . "' , delete_right='" . $deleteRight_answer . "' , status = 'Pending' where emp_id='" . $emp_id . "' and page_no='" . $page_no[$i] . "' ");

                DB::table('employee_rights_approval_log')->insert(
                    [
                        'emp_id' => $emp_id,
                        'page_no' => $page_no[$i],
                        'view_right' => 'Y',
                        'insert_right' => $insertRight_answer,
                        'update_right' => $updateRight_answer,
                        'delete_right' => $deleteRight_answer,
                        'cms_lock' => 1,
                        'entry_user' => $userprofile->emp_id,
                        'approved_by' => $userprofile->emp_id,
                        'status' => 'Update'
                    ]
                );
            }
        } else {
            return response()->json(['error' => true]);
        }
        // Return a response (optional)
        return response()->json(['success' => true]);
    }

    public function get_submudle_by_module_id(Request $request)
    {
        $input = $request->all();
        $module_id = strtoupper($input['module_id']);

        $get_submodule_list = DB::table('all_rights')->select('*')->where(['module_id' => $module_id, 'description' => 'Sub Module'])->orderby('page_no', 'asc')->get();
  $get_submodule_list = fetchLowercaseResults($get_submodule_list);

        $sub_module_dropdown = '';
        $sub_module_dropdown .= '<option value="">Select Sub Module</option>';

        foreach ($get_submodule_list as $row) {
            $sub_module_dropdown .= '<option value="' . $row->page_no . '">' . $row->responsibility . '</option>';
        }

        if ($get_submodule_list) {
            $code   = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'sub_module_dropdown' => $sub_module_dropdown,
                ],
            ];
        } else {
            $code   = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }

    public function get_permisson_by_pageno(Request $request)
    {
        // dd(1);
        $input = $request->all();
        $page_no = strtoupper($input['page_no']);
        $emp_id = strtoupper($input['emp_id']);
        if (config('database.default') === 'oracle') {
        $get_permission_list = DB::select("select responsibility,page_no,'Add' as add_right
        from all_rights a
        ---where module_id=:p9590_module_id
        where child_page_no='" . $page_no . "'
        and description is null
        and page_no not in (select page_no from employee_rights where emp_id='" . $emp_id . "')
        order by child_page_no,page_no");
        }else{
$get_permission_list = DB::table('all_rights as a')
    ->select(
        'a.responsibility',
        'a.page_no',
        DB::raw("'Add' as add_right")
    )
    // ->where('a.module_id', $p9590_module_id) // uncomment if needed
    ->where('a.child_page_no', $page_no)
    ->whereNull('a.description')
    ->whereNotIn('a.page_no', function ($query) use ($emp_id) {
        $query->select('page_no')
              ->from('employee_rights')
              ->where('emp_id', $emp_id);
    })
    ->orderBy('a.child_page_no')
    ->orderBy('a.page_no')
    ->get();

            $get_permission_list = fetchLowercaseResults($get_permission_list);
        }
// dd($get_permission_list);
        $permission_dropdown = '';
        // '.$row->page_no.'
        // $permission_dropdown .= '<td><a href="'.url('/acl/oldnew/assign-rights-to-user/store').'/'.encrypt($row->page_no).'/'.encrypt($emp_id).'" class="btn btn-outline-info">'.$row->add_right.'</a></td>';
        foreach ($get_permission_list as $row) {
            $permission_dropdown .= '<tr>';
            $permission_dropdown .= '<td><Button data-pageno="' . $row->page_no . '" data-empid="' . $emp_id . '" class="btn btn-info assignpermission">' . $row->add_right . '</Button></td>';
            $permission_dropdown .= '<td style="font-weight:400;">' . $row->responsibility . '</td>';
            $permission_dropdown .= '</tr>';
        }
        if ($get_permission_list) {
            $code   = 200;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'permission_dropdown' => $permission_dropdown,
                ],
            ];
        } else {
            $code   = 201;
            $output = [
                'response' =>
                [
                    'code' => $code,
                    'messages' => "Data not found",
                ],
            ];
        }

        return response()->json($output, $code);
    }

    // GET PAGE RIGHTS
    public function page_rights_get(Request $request)
    {
        $current_page_route_name = $request->current_page_route_name;
        $add = '';
        $add2 = '';
        $check1 = DB::table('all_rights')->where('url', $current_page_route_name)->first();

        // Permission Check
        if (isset($check1)) {
            $page_no = $check1->page_no;
            $get_all_emp_rights = DB::select("select * from employee_rights where page_no in (" . $page_no . ")");
        } else {
            $get_all_emp_rights = [];
            $page_no = "";
        }
        // $add .= '<tr style="color: #2587be">
        // <td colspan="4"><label><b></b></label></td>
        // </tr>';
        $img = "";
        foreach ($get_all_emp_rights as $key => $value) {
            $img = @getimagesize(url('/public/profile_images/' . $value->emp_id . '.jpg')) ? (url('/public/profile_images/' . $value->emp_id . '.jpg')) : (asset('/public/profile_images/avatar.png'));
            $add .= '<tr id="page_rights_delete' . $value->emp_id . '">';
            $add .= '<td><img
                style="border: 4px solid #00c282; -moz-border-radius: 4px; -webkit-border-radius: 4px;"
                src="' . $img . '"
                height="85" width="85" alt="Employee picture is missing"
                title="Pic" id="emp_picture"></td>';
            $get_emp_data = DB::select("select a.faculty_id,(select designation from emp_designation where designation_id=a.designation_id) as designation,(select faculty_short_name from faculties where faculty_id=a.faculty_id) as faculty_short_name,(select project from projects where project_id=a.project_id) as project,a.emp_name from employees a where a.emp_id='" . $value->emp_id . "'");
            $add .= '<td><span class="badge badge-cyan">' . $value->emp_id . '</span></td>';
            $add .= '<td>' . (isset($get_emp_data[0]->emp_name) ? $get_emp_data[0]->emp_name : '') . '</td>';
            $add .= '<td>' . (isset($get_emp_data[0]->project) ? $get_emp_data[0]->project : '') . '</td>';
            $add .= '<td class="text-nowrap"><span class="nameBadge">' . (isset($get_emp_data[0]->faculty_short_name) ? $get_emp_data[0]->faculty_short_name : '') . '</span></td>';
            $add .= '<td>' . (isset($get_emp_data[0]->designation) ? $get_emp_data[0]->designation : '') . '</td>';
            $get_entry_emp_data = DB::select("select a.emp_name from employees a where a.emp_id='" . $value->entry_user . "'");
            $add .= '<td><span class="badge badge-success">' . (isset($get_entry_emp_data[0]->emp_name) ? $get_entry_emp_data[0]->emp_name : '') . '</span></td>';
            $add .= '<td><a href="javascript:void(0)" data-page_no="' . $value->page_no . '" data-emp_id="' . $value->emp_id . '" class="btn btn-danger page_rights_delete">Remove</td>';
            $add .= '</tr>';
        }

        // Get Roles Data
        $get_all_role_rights = DB::select("select a.role_id,(select name from aclon_roles where id=a.role_id) as role_name,a.page_no from aclon_role_rights a where a.page_no in ('$page_no')");
        foreach ($get_all_role_rights as $key => $value) {
            $add2 .= '<tr id="page_rights_role_delete' . $value->role_id . '">';
            $add2 .= '<td><a href="#" class="get_role_user" data-role_id="' . $value->role_id . '">' . $value->role_name . '</a></td>';
            $add2 .= '<td></td>';
            $add2 .= '<td></td>';
            $add2 .= '<td></td>';
            $add2 .= '<td></td>';
            $add2 .= '<td></td>';
            $add2 .= '<td></td>';
            $add2 .= '<td><a href="javascript:void(0)" data-page_no_role="' . $value->page_no . '" data-role_id="' . $value->role_id . '" class="btn btn-danger page_rights_role_delete">Remove</td>';
            $add2 .= '</tr>';
        }

        return response()->json([
            'page_rights_append_row' => $add,
            'page_rights_role_tbody' => $add2,
        ]);
    }

    public function page_rights_delete(Request $request)
    {
        $userprofile = session()->get('userinfo');

        if ($request->page_no != null) {
            $data = DB::table('employee_rights')->where('emp_id', $request->emp_id)->where('page_no', $request->page_no)->delete();
            // $data=DB::table('employee_rights')->where('emp_id',$request->emp_id)->where('page_no',$request->page_no)->first();
            DB::table('employee_rights_approval_log')->insert(
                [
                    'emp_id' => $request->emp_id,
                    'page_no' => $request->page_no,
                    'view_right' => 'Y',
                    'insert_right' => 'Y',
                    'update_right' => 'Y',
                    'delete_right' => 'Y',
                    'cms_lock' => 1,
                    'entry_user' => $userprofile->emp_id,
                    'approved_by' => $userprofile->emp_id,
                    'status' => 'Deleted'
                ]
            );
        } else {
            return response()->json(['error' => true]);
        }

        return response()->json(['success' => true]);
    }

    public function page_rights_role_delete(Request $request)
    {
        if ($request->page_no != null) {
            $data = DB::table('aclon_role_rights')->where('role_id', $request->role_id)->where('page_no', $request->page_no)->delete();
            // $data=DB::table('aclon_role_rights')->where('role_id',$request->role_id)->where('page_no',$request->page_no)->first();
        } else {
            return response()->json(['error' => true]);
        }

        return response()->json(['success' => true]);
    }

    public function page_rights_get_role_user(Request $request)
    {
        $role_id = $request->role_id;
        $add = '';

        // Permission Check
        if (isset($role_id)) {
            $get_all_emp = DB::select("select a.emp_id,a.faculty_id,(select designation from emp_designation where designation_id=a.designation_id) as designation,(select faculty_short_name from faculties where faculty_id=a.faculty_id) as faculty_short_name,(select project from projects where project_id=a.project_id) as project,a.emp_name from employees a where a.role_id='" . $role_id . "'");
        } else {
            $get_all_emp = [];
        }
        $img = "";
        foreach ($get_all_emp as $key => $value) {
            $img = @getimagesize(url('/public/profile_images/' . $value->emp_id . '.jpg')) ? (url('/public/profile_images/' . $value->emp_id . '.jpg')) : (asset('/public/profile_images/avatar.png'));
            $add .= '<tr id="page_rights_delete' . $value->emp_id . '">';
            $add .= '<td><img
                style="border: 4px solid #CCC; -moz-border-radius: 4px; -webkit-border-radius: 4px;"
                src="' . $img . '"
                height="85" width="85" alt="Employee picture is missing"
                title="Pic" id="emp_picture"></td>';
            $add .= '<td>' . $value->emp_id . '</td>';
            $add .= '<td>' . (isset($value->emp_name) ? $value->emp_name : '') . '</td>';
            $add .= '<td>' . (isset($value->project) ? $value->project : '') . '</td>';
            $add .= '<td>' . (isset($value->faculty_short_name) ? $value->faculty_short_name : '') . '</td>';
            $add .= '<td>' . (isset($value->designation) ? $value->designation : '') . '</td>';
            $add .= '<td></td>';
            $add .= '<td></td>';
            $add .= '</tr>';
        }

        return response()->json([
            'role_employees_append_row' => $add,
        ]);
    }
}

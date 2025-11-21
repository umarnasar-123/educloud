<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class HrAllLeavesController extends Controller
{
    public function hrAllEmpLeaves(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        //$check_authority = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . $emp_id .' and emp_id!='. $emp_id);

        $check_authority = DB::table('leave_hierarchy as lh')
            ->join('employee_leaves as el', 'el.emp_id', '=', 'lh.emp_id')
            ->select('lh.emp_id', 'lh.level_id', 'lh.level_no', 'el.emp_id', 'el.id')
            ->where('lh.level_id', '=', $emp_id)
            ->where('lh.emp_id', '!=', $emp_id)
            ->orderByDesc('el.id')
            ->get();


        $self_check_lv = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . $emp_id);
        //       dd($self_check_lv);


        if (!empty($self_check_lv)) {
            $self_check_lv = $self_check_lv[0];
            $level = intval($self_check_lv->level_no);

            //if ($level == 1) {
            $previous_level = "el.level" . ($level - 1);
            $current_level = "el.level" . $level;

            $self_check_lv = DB::table('employee_leaves as el')
                ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                ->join('employees as e', 'el.emp_id', '=', 'e.emp_id')
                ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
                ->join('departments as dept', 'e.department_id', '=', 'dept.department_id')
                ->join('leave_hierarchy_view as lh', 'el.emp_id', '=', 'lh.emp_id')
                ->select(
                    'el.id',
                    'el.leave_type',
                    'el.leave_category',
                    'el.emp_id',
                    'el.total_days',
                    'el.start_date',
                    'el.end_date',
                    'el.reason',
                    'el.status',
                    'el.created_at',
                    'el.department_id',
                    'el.level1',
                    'el.level1_remarks',
                    'el.level1_approval_date',
                    'el.level2',
                    'el.level2_remarks',
                    'el.level2_approval_date',
                    'el.level3',
                    'el.level3_remarks',
                    'el.level3_approval_date',
                    'el.level4',
                    'el.level4_remarks',
                    'el.level4_approval_date',
                    'el.level5',
                    'el.level5_remarks',
                    'el.level5_approval_date',
                    'el.level6',
                    'el.level6_remarks',
                    'el.level6_approval_date',
                    'el.level7',
                    'el.level7_remarks',
                    'el.level7_approval_date',
                    'el.level8',
                    'el.level8_remarks',
                    'el.level8_approval_date',
                    'el.level9',
                    'el.level9_remarks',
                    'el.level9_approval_date',
                    'el.level10',
                    'el.level10_remarks',
                    'el.level10_approval_date',
                    'hl.leave_id',
                    'hl.leave_name',
                    'e.emp_id',
                    'e.emp_name',
                    'e.designation_id',
                    'ed.designation_id',
                    'ed.designation',
                    'dept.department_name as department',
                    'dept.department_id',
                    'lh.emp_id',
                    'lh.level_id',
                    'lh.level_no',
                    'lh.authority'
                )
                ->where('lh.level_id', '=', $emp_id)
                ->where($current_level, '=', "P")
                ->where($previous_level, '=', "A")
                ->get();
            //dd($self_check_lv);
            //return view('hr_all_emp_leaves.hr_all_emp_leaves_list')->with(['self_check_lv'=> $self_check_lv]);
            //}
        }
        if (!empty($check_authority)) {
            $check_authority = $check_authority[0];
            $level = intval($check_authority->level_no);

            if ($level != 1) {
                $previous_level = "el.level" . ($level - 1);
                $current_level = "el.level" . $level;

                DB::enableQueryLog();
                $hr_all_leaves_level = DB::table('employee_leaves as el')
                    ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                    ->join('employees as e', 'el.emp_id', '=', 'e.emp_id')
                    ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
                    ->join('departments as dept', 'e.department_id', '=', 'dept.department_id')
                    ->join('leave_hierarchy_view as lh', 'el.emp_id', '=', 'lh.emp_id')
                    ->select(
                        'el.id',
                        'el.leave_type',
                        'el.leave_category',
                        'el.emp_id',
                        'el.total_days',
                        'el.start_date',
                        'el.end_date',
                        'el.reason',
                        'el.status',
                        'el.created_at',
                        'el.department_id',
                        'el.level1',
                        'el.level1_remarks',
                        'el.level1_approval_date',
                        'el.level2',
                        'el.level2_remarks',
                        'el.level2_approval_date',
                        'el.level3',
                        'el.level3_remarks',
                        'el.level3_approval_date',
                        'el.level4',
                        'el.level4_remarks',
                        'el.level4_approval_date',
                        'el.level5',
                        'el.level5_remarks',
                        'el.level5_approval_date',
                        'el.level6',
                        'el.level6_remarks',
                        'el.level6_approval_date',
                        'el.level7',
                        'el.level7_remarks',
                        'el.level7_approval_date',
                        'el.level8',
                        'el.level8_remarks',
                        'el.level8_approval_date',
                        'el.level9',
                        'el.level9_remarks',
                        'el.level9_approval_date',
                        'el.level10',
                        'el.level10_remarks',
                        'el.level10_approval_date',
                        'hl.leave_id',
                        'hl.leave_name',
                        'e.emp_id',
                        'e.emp_name',
                        'e.designation_id',
                        'ed.designation_id',
                        'ed.designation',
                        'dept.department_name as department',
                        'dept.department_id',
                        'lh.emp_id',
                        'lh.level_id',
                        'lh.level_no',
                        'lh.authority'
                    )
                    ->where('lh.level_id', '=', $emp_id)
                    ->where($current_level, '=', "P")
                    ->where($previous_level, '=', "A")
                    ->get();
                return view('hr_all_emp_leaves.hr_all_emp_leaves_list')->with(['hr_all_leaves_level' => $hr_all_leaves_level, 'self_check_lv' => $self_check_lv]);
            } else {

                $current_level = "el.level" . $level;


                $hr_all_leaves_level = DB::table('employee_leaves as el')
                    ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                    ->join('employees as e', 'el.emp_id', '=', 'e.emp_id')
                    ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
                    ->join('leave_hierarchy_view as lh', 'el.emp_id', '=', 'lh.emp_id')
                    ->select(
                        'el.id',
                        'el.leave_type',
                        'el.leave_category',
                        'el.emp_id',
                        'el.total_days',
                        'el.start_date',
                        'el.end_date',
                        'el.reason',
                        'el.status',
                        'el.created_at',
                        'el.department_id',
                        'el.level1',
                        'el.level1_remarks',
                        'el.level1_approval_date',
                        'el.level2',
                        'el.level2_remarks',
                        'el.level2_approval_date',
                        'el.level3',
                        'el.level3_remarks',
                        'el.level3_approval_date',
                        'el.level4',
                        'el.level4_remarks',
                        'el.level4_approval_date',
                        'el.level5',
                        'el.level5_remarks',
                        'el.level5_approval_date',
                        'el.level6',
                        'el.level6_remarks',
                        'el.level6_approval_date',
                        'el.level7',
                        'el.level7_remarks',
                        'el.level7_approval_date',
                        'el.level8',
                        'el.level8_remarks',
                        'el.level8_approval_date',
                        'el.level9',
                        'el.level9_remarks',
                        'el.level9_approval_date',
                        'el.level10',
                        'el.level10_remarks',
                        'el.level10_approval_date',
                        'hl.leave_id',
                        'hl.leave_name',
                        'e.emp_id',
                        'e.emp_name',
                        'e.designation_id',
                        'ed.designation_id',
                        'ed.designation',
                        'lh.emp_id',
                        'lh.level_id',
                        'lh.level_no',
                        'lh.authority'
                    )
                    ->where('lh.level_id', '=', $emp_id)
                    ->where($current_level, '=', "P")
                    ->get();

                return view('hr_all_emp_leaves.hr_all_emp_leaves_list')->with(['hr_all_leaves_level' => $hr_all_leaves_level, 'self_check_lv' => $self_check_lv]);
            }
        } else {
            return view('error_page.error_404');
        }

        // return view('hr_all_emp_leaves.hr_all_emp_leaves_list');
    }

    public function hrAllEmpLeaveslisting(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $query = 'select "EL"."ID", "EL"."LEAVE_TYPE", "EL"."LEAVE_CATEGORY", "EL"."EMP_ID", "EL"."TOTAL_DAYS", "EL"."START_DATE", "EL"."END_DATE", "EL"."REASON", "EL"."STATUS", "EL"."CREATED_AT",
                "EL"."DEPARTMENT_ID", "EL"."LEVEL1", "EL"."LEVEL1_REMARKS", "EL"."LEVEL1_APPROVAL_DATE", "EL"."LEVEL2", "EL"."LEVEL2_REMARKS", "EL"."LEVEL2_APPROVAL_DATE", "EL"."LEVEL3",
                "EL"."LEVEL3_REMARKS", "EL"."LEVEL3_APPROVAL_DATE", "EL"."LEVEL4", "EL"."LEVEL4_REMARKS", "EL"."LEVEL4_APPROVAL_DATE", "EL"."LEVEL5", "EL"."LEVEL5_REMARKS", "EL"."LEVEL5_APPROVAL_DATE",
                "EL"."LEVEL6", "EL"."LEVEL6_REMARKS", "EL"."LEVEL6_APPROVAL_DATE", "EL"."LEVEL7", "EL"."LEVEL7_REMARKS", "EL"."LEVEL7_APPROVAL_DATE", "EL"."LEVEL8", "EL"."LEVEL8_REMARKS",
                "EL"."LEVEL8_APPROVAL_DATE", "EL"."LEVEL9", "EL"."LEVEL9_REMARKS", "EL"."LEVEL9_APPROVAL_DATE", "EL"."LEVEL10", "EL"."LEVEL10_REMARKS", "EL"."LEVEL10_APPROVAL_DATE", "EL"."OD_FILES",
                "HL"."LEAVE_ID", "HL"."LEAVE_NAME", "E"."EMP_ID", "E"."EMP_NAME", "E"."DESIGNATION_ID", "ED"."DESIGNATION_ID", "ED"."DESIGNATION", "DEPT"."DEPARTMENT_NAME" as "DEPARTMENT",
                "DEPT"."DEPARTMENT_ID" from "EMPLOYEE_LEAVES" el
                inner join "HR_LEAVES" hl on "EL"."LEAVE_CATEGORY" = "HL"."LEAVE_ID"
                inner join "EMPLOYEES" e on "EL"."EMP_ID" = "E"."EMP_ID"
                inner join "EMP_DESIGNATION" ed on "E"."DESIGNATION_ID" = "ED"."DESIGNATION_ID"
                inner join "DEPARTMENTS" dept on "E"."DEPARTMENT_ID" = "DEPT"."DEPARTMENT_ID"';
        $hr_all_leaves_level = DB::select($query);
        //dd($hr_all_leaves_level);

        /*$hr_all_leaves_level = DB::table('employee_leaves as el')
            ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
            ->join('employees as e', 'el.emp_id', '=', 'e.emp_id')
            ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
            ->join('departments as dept', 'e.department_id', '=', 'dept.department_id')
            ->select('EL.ID', 'EL.LEAVE_TYPE', 'EL.LEAVE_CATEGORY', 'EL.EMP_ID', 'EL.TOTAL_DAYS', 'EL.START_DATE', 'EL.END_DATE', 'EL.REASON', 'EL.STATUS', 'EL.CREATED_AT',
'EL.DEPARTMENT_ID', 'EL.LEVEL1', 'EL.LEVEL1_REMARKS', 'EL.LEVEL1_APPROVAL_DATE', 'EL.LEVEL2', 'EL.LEVEL2_REMARKS', 'EL.LEVEL2_APPROVAL_DATE', 'EL.LEVEL3',
'EL.LEVEL3_REMARKS', 'EL.LEVEL3_APPROVAL_DATE', 'EL.LEVEL4', 'EL.LEVEL4_REMARKS', 'EL.LEVEL4_APPROVAL_DATE', 'EL.LEVEL5', 'EL.LEVEL5_REMARKS', 'EL.LEVEL5_APPROVAL_DATE',
'EL.LEVEL6', 'EL.LEVEL6_REMARKS', 'EL.LEVEL6_APPROVAL_DATE', 'EL.LEVEL7', 'EL.LEVEL7_REMARKS', 'EL.LEVEL7_APPROVAL_DATE', 'EL.LEVEL8', 'EL.LEVEL8_REMARKS',
'EL.LEVEL8_APPROVAL_DATE', 'EL.LEVEL9', 'EL.LEVEL9_REMARKS', 'EL.LEVEL9_APPROVAL_DATE', 'EL.LEVEL10', 'EL.LEVEL10_REMARKS', 'EL.LEVEL10_APPROVAL_DATE', 'EL.OD_FILES',
'HL.LEAVE_ID', 'HL.LEAVE_NAME', 'E.EMP_ID', 'E.EMP_NAME', 'E.DESIGNATION_ID', 'ED.DESIGNATION_ID', 'ED.DESIGNATION', 'DEPT.DEPARTMENT_NAME as DEPARTMENT',
'DEPT.DEPARTMENT_ID')
            ->get();*/

        //NEW CHANGES
        //$emp = DB::table('employees')->where('emp_status', 'Active')->get();
        $projects_list = DB::select("select project_id
                                                            from projects
                                                            where project_id in (select project_id from table(populate_projects('$emp_id')))
                                                            order by project_id");
        $project_array = [];
        foreach ($projects_list as $row) {
            $project_array[] =  $row->project_id;
        }

        $emp = DB::table('employees as e')
            ->join('projects as p', 'p.project_id', '=', 'e.project_id')
            ->select('e.emp_id', 'e.emp_name', 'p.project_short_name', 'e.project_id')
            ->where('e.emp_status', '=', 'Active')
            ->whereIn('e.project_id', $project_array)
            ->get();

        return view('hr_all_emp_leaves.hr_emp_leaves_listing')->with(['emp' => $emp]);

        //dd($hr_all_leaves_level);
        //return view('hr_all_emp_leaves.hr_all_emp_leaves_listing')->with(['hr_all_leaves_level' => $hr_all_leaves_level,'emp'=>$emp]);

    }


    public function get_approval_authority($emp_id, $level)
    {
        $sql = "select authority from LEAVE_HIERARCHY_VIEW
                where emp_id=$emp_id and level_no=$level";

        $sql = DB::select($sql);

        if (!empty($sql)) {
            return $sql[0]->authority;
        } else {
            return "NA";
        }
    }

    public function hide_next_auth_level($auth_id)
    {
        if ($auth_id == Auth::id()) {
            return true;
        } else {
            return false;
        }
    }


    public function hrAllData()
    {

        $all_emp_data = DB::select("        select e.emp_id, e.emp_name,e.father_name, e.emp_status, e.cell_no, p.project, f.faculty, d.department_name,e.category,e.appointment_date
                                        ,e.gross_salary,e.account_no,e.payment_mode,e.grade,e.payscale,e.house_phone_no,e.office_phone_no,e.nic,e.INSTITUTE,e.gpa_percentage,e.profile_status,
                                         e.name_title_id,e.official_email,e.personal_email,e.type,e.appointment_nature_id,e.transport_facility,e.bank_title,e.branch_code,e.basic_salary,e.name_title_id2,e.hod,e.medical,e.vaccine,
                                         e.nic_expiry_date,e.permanent_address,e.current_address,e.dob,e.gender,e.religion,e.marital_status,desg.DESIGNATION
                                    from employees e, projects p, faculties f, departments d,EMP_DESIGNATION desg
                                    where
                                    p.project_id = e.project_id
                                    and f.faculty_id = e.faculty_id
                                    and d.department_id = e.department_id
                                    and desg.designation_id = e.designation_id
                                    and e.salary_status = 'Active'
                                    ");

        return view('hr_all_emp_data.hr_all_emp_data')->with(['all_emp_data' => $all_emp_data]);
    }


    public function waqarAllEmpLeaves(Request $request)
    {

        $emp = DB::table('employees')->where('emp_status', 'Active')->get();

        $emp_id = $request->input('emp_id');
        $sdate = $request->input('sdate');
        $edate = $request->input('edate');

        $startDate = date('Y-m-d', strtotime($request->input('sdate')));
        $endDate = date('Y-m-d', strtotime($request->input('edate')));

        if ($emp_id == null) {
            $query = 'select "EL"."ID", "EL"."LEAVE_TYPE", "EL"."LEAVE_CATEGORY", "EL"."EMP_ID", "EL"."TOTAL_DAYS", "EL"."START_DATE", "EL"."END_DATE", "EL"."REASON", "EL"."STATUS", "EL"."CREATED_AT",
                    "EL"."DEPARTMENT_ID", "EL"."LEVEL1", "EL"."LEVEL1_REMARKS", "EL"."LEVEL1_APPROVAL_DATE", "EL"."LEVEL2", "EL"."LEVEL2_REMARKS", "EL"."LEVEL2_APPROVAL_DATE", "EL"."LEVEL3",
                    "EL"."LEVEL3_REMARKS", "EL"."LEVEL3_APPROVAL_DATE", "EL"."LEVEL4", "EL"."LEVEL4_REMARKS", "EL"."LEVEL4_APPROVAL_DATE", "EL"."LEVEL5", "EL"."LEVEL5_REMARKS", "EL"."LEVEL5_APPROVAL_DATE",
                    "EL"."LEVEL6", "EL"."LEVEL6_REMARKS", "EL"."LEVEL6_APPROVAL_DATE", "EL"."LEVEL7", "EL"."LEVEL7_REMARKS", "EL"."LEVEL7_APPROVAL_DATE", "EL"."LEVEL8", "EL"."LEVEL8_REMARKS",
                    "EL"."LEVEL8_APPROVAL_DATE", "EL"."LEVEL9", "EL"."LEVEL9_REMARKS", "EL"."LEVEL9_APPROVAL_DATE", "EL"."LEVEL10", "EL"."LEVEL10_REMARKS", "EL"."LEVEL10_APPROVAL_DATE", "EL"."OD_FILES",
                    "HL"."LEAVE_ID", "HL"."LEAVE_NAME", "E"."EMP_ID", "E"."EMP_NAME", "E"."DESIGNATION_ID", "ED"."DESIGNATION_ID", "ED"."DESIGNATION", "DEPT"."DEPARTMENT_NAME" as "DEPARTMENT",
                    "DEPT"."DEPARTMENT_ID" from "EMPLOYEE_LEAVES" el
                    inner join "HR_LEAVES" hl on "EL"."LEAVE_CATEGORY" = "HL"."LEAVE_ID"
                    inner join "EMPLOYEES" e on "EL"."EMP_ID" = "E"."EMP_ID"
                    inner join "EMP_DESIGNATION" ed on "E"."DESIGNATION_ID" = "ED"."DESIGNATION_ID"
                    inner join "DEPARTMENTS" dept on "E"."DEPARTMENT_ID" = "DEPT"."DEPARTMENT_ID"
                    WHERE "EL"."CREATED_AT" between \'' . $startDate . '\' and \'' . $endDate . '\' ';
        } elseif ($sdate == null && $edate == null) {
            $query = 'select "EL"."ID", "EL"."LEAVE_TYPE", "EL"."LEAVE_CATEGORY", "EL"."EMP_ID", "EL"."TOTAL_DAYS", "EL"."START_DATE", "EL"."END_DATE", "EL"."REASON", "EL"."STATUS", "EL"."CREATED_AT",
                    "EL"."DEPARTMENT_ID", "EL"."LEVEL1", "EL"."LEVEL1_REMARKS", "EL"."LEVEL1_APPROVAL_DATE", "EL"."LEVEL2", "EL"."LEVEL2_REMARKS", "EL"."LEVEL2_APPROVAL_DATE", "EL"."LEVEL3",
                    "EL"."LEVEL3_REMARKS", "EL"."LEVEL3_APPROVAL_DATE", "EL"."LEVEL4", "EL"."LEVEL4_REMARKS", "EL"."LEVEL4_APPROVAL_DATE", "EL"."LEVEL5", "EL"."LEVEL5_REMARKS", "EL"."LEVEL5_APPROVAL_DATE",
                    "EL"."LEVEL6", "EL"."LEVEL6_REMARKS", "EL"."LEVEL6_APPROVAL_DATE", "EL"."LEVEL7", "EL"."LEVEL7_REMARKS", "EL"."LEVEL7_APPROVAL_DATE", "EL"."LEVEL8", "EL"."LEVEL8_REMARKS",
                    "EL"."LEVEL8_APPROVAL_DATE", "EL"."LEVEL9", "EL"."LEVEL9_REMARKS", "EL"."LEVEL9_APPROVAL_DATE", "EL"."LEVEL10", "EL"."LEVEL10_REMARKS", "EL"."LEVEL10_APPROVAL_DATE", "EL"."OD_FILES",
                    "HL"."LEAVE_ID", "HL"."LEAVE_NAME", "E"."EMP_ID", "E"."EMP_NAME", "E"."DESIGNATION_ID", "ED"."DESIGNATION_ID", "ED"."DESIGNATION", "DEPT"."DEPARTMENT_NAME" as "DEPARTMENT",
                    "DEPT"."DEPARTMENT_ID" from "EMPLOYEE_LEAVES" el
                    inner join "HR_LEAVES" hl on "EL"."LEAVE_CATEGORY" = "HL"."LEAVE_ID"
                    inner join "EMPLOYEES" e on "EL"."EMP_ID" = "E"."EMP_ID"
                    inner join "EMP_DESIGNATION" ed on "E"."DESIGNATION_ID" = "ED"."DESIGNATION_ID"
                    inner join "DEPARTMENTS" dept on "E"."DEPARTMENT_ID" = "DEPT"."DEPARTMENT_ID"
                    WHERE "EL"."EMP_ID" = \'' . $emp_id . '\' ';
        } else {
            $query = 'select "EL"."ID", "EL"."LEAVE_TYPE", "EL"."LEAVE_CATEGORY", "EL"."EMP_ID", "EL"."TOTAL_DAYS", "EL"."START_DATE", "EL"."END_DATE", "EL"."REASON", "EL"."STATUS", "EL"."CREATED_AT",
                    "EL"."DEPARTMENT_ID", "EL"."LEVEL1", "EL"."LEVEL1_REMARKS", "EL"."LEVEL1_APPROVAL_DATE", "EL"."LEVEL2", "EL"."LEVEL2_REMARKS", "EL"."LEVEL2_APPROVAL_DATE", "EL"."LEVEL3",
                    "EL"."LEVEL3_REMARKS", "EL"."LEVEL3_APPROVAL_DATE", "EL"."LEVEL4", "EL"."LEVEL4_REMARKS", "EL"."LEVEL4_APPROVAL_DATE", "EL"."LEVEL5", "EL"."LEVEL5_REMARKS", "EL"."LEVEL5_APPROVAL_DATE",
                    "EL"."LEVEL6", "EL"."LEVEL6_REMARKS", "EL"."LEVEL6_APPROVAL_DATE", "EL"."LEVEL7", "EL"."LEVEL7_REMARKS", "EL"."LEVEL7_APPROVAL_DATE", "EL"."LEVEL8", "EL"."LEVEL8_REMARKS",
                    "EL"."LEVEL8_APPROVAL_DATE", "EL"."LEVEL9", "EL"."LEVEL9_REMARKS", "EL"."LEVEL9_APPROVAL_DATE", "EL"."LEVEL10", "EL"."LEVEL10_REMARKS", "EL"."LEVEL10_APPROVAL_DATE", "EL"."OD_FILES",
                    "HL"."LEAVE_ID", "HL"."LEAVE_NAME", "E"."EMP_ID", "E"."EMP_NAME", "E"."DESIGNATION_ID", "ED"."DESIGNATION_ID", "ED"."DESIGNATION", "DEPT"."DEPARTMENT_NAME" as "DEPARTMENT",
                    "DEPT"."DEPARTMENT_ID" from "EMPLOYEE_LEAVES" el
                    inner join "HR_LEAVES" hl on "EL"."LEAVE_CATEGORY" = "HL"."LEAVE_ID"
                    inner join "EMPLOYEES" e on "EL"."EMP_ID" = "E"."EMP_ID"
                    inner join "EMP_DESIGNATION" ed on "E"."DESIGNATION_ID" = "ED"."DESIGNATION_ID"
                    inner join "DEPARTMENTS" dept on "E"."DEPARTMENT_ID" = "DEPT"."DEPARTMENT_ID"
                    WHERE "EL"."CREATED_AT" between \'' . $startDate . '\' and \'' . $endDate . '\'
                    AND "EL"."EMP_ID" = \'' . $emp_id . '\' ';
        }

        $hr_all_leaves_level = DB::select($query);

        return view('hr_all_emp_leaves.hr_all_emp_leaves_listing')->with(['emp' => $emp, 'hr_all_leaves_level' => $hr_all_leaves_level]);
    }

    public function waqarAllEmpLeavesAjax(Request $request)
    {

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $query = 'select "EL"."ID", "EL"."LEAVE_TYPE", "EL"."LEAVE_CATEGORY", "EL"."EMP_ID", "EL"."TOTAL_DAYS", "EL"."START_DATE", "EL"."END_DATE", "EL"."REASON", "EL"."STATUS", "EL"."CREATED_AT",
                "EL"."DEPARTMENT_ID", "EL"."LEVEL1", "EL"."LEVEL1_REMARKS", "EL"."LEVEL1_APPROVAL_DATE", "EL"."LEVEL2", "EL"."LEVEL2_REMARKS", "EL"."LEVEL2_APPROVAL_DATE", "EL"."LEVEL3",
                "EL"."LEVEL3_REMARKS", "EL"."LEVEL3_APPROVAL_DATE", "EL"."LEVEL4", "EL"."LEVEL4_REMARKS", "EL"."LEVEL4_APPROVAL_DATE", "EL"."LEVEL5", "EL"."LEVEL5_REMARKS", "EL"."LEVEL5_APPROVAL_DATE",
                "EL"."LEVEL6", "EL"."LEVEL6_REMARKS", "EL"."LEVEL6_APPROVAL_DATE", "EL"."LEVEL7", "EL"."LEVEL7_REMARKS", "EL"."LEVEL7_APPROVAL_DATE", "EL"."LEVEL8", "EL"."LEVEL8_REMARKS",
                "EL"."LEVEL8_APPROVAL_DATE", "EL"."LEVEL9", "EL"."LEVEL9_REMARKS", "EL"."LEVEL9_APPROVAL_DATE", "EL"."LEVEL10", "EL"."LEVEL10_REMARKS", "EL"."LEVEL10_APPROVAL_DATE", "EL"."OD_FILES",
                "HL"."LEAVE_ID", "HL"."LEAVE_NAME", "E"."EMP_ID", "E"."EMP_NAME", "E"."DESIGNATION_ID", "ED"."DESIGNATION_ID", "ED"."DESIGNATION", "DEPT"."DEPARTMENT_NAME" as "DEPARTMENT",
                "DEPT"."DEPARTMENT_ID" from "EMPLOYEE_LEAVES" el
                inner join "HR_LEAVES" hl on "EL"."LEAVE_CATEGORY" = "HL"."LEAVE_ID"
                inner join "EMPLOYEES" e on "EL"."EMP_ID" = "E"."EMP_ID"
                inner join "EMP_DESIGNATION" ed on "E"."DESIGNATION_ID" = "ED"."DESIGNATION_ID"
                inner join "DEPARTMENTS" dept on "E"."DEPARTMENT_ID" = "DEPT"."DEPARTMENT_ID"';
        $hr_all_leaves_level = DB::select($query);

        return Datatables::of($hr_all_leaves_level)

            ->addColumn('emp_id', function ($row) {
                return $row->emp_id;
            })
            ->addColumn('emp_name', function ($row) {
                return $row->emp_name;
            })
            ->addColumn('designation', function ($row) {
                return $row->designation;
            })
            ->addColumn('start_date', function ($row) {
                return date('d-M-Y', strtotime($row->start_date));
            })
            ->addColumn('end_date', function ($row) {
                return date('d-M-Y', strtotime($row->end_date));
            })
            ->addColumn('leave_name', function ($row) {
                return $row->leave_name;
            })
            ->addColumn('total_days', function ($row) {
                return $row->total_days;
            })
            ->addColumn('created_at', function ($row) {
                return date('d-M-Y', strtotime($row->created_at));
            })
            ->addColumn('reason', function ($row) {
                return $row->reason;
            })
            ->addColumn('level1', function ($row) {
                return $row->level1;
            })
            ->addColumn('level1_remarks', function ($row) {
                return $row->level1_remarks;
            })
            ->addColumn('level2', function ($row) {
                return $row->level2;
            })
            ->addColumn('level2_remarks', function ($row) {
                return $row->level2_remarks;
            })
            ->addColumn('level3', function ($row) {
                return $row->level3;
            })
            ->addColumn('level3_remarks', function ($row) {
                return $row->level3_remarks;
            })
            ->addColumn('level4', function ($row) {
                return $row->level4;
            })
            ->addColumn('level4_remarks', function ($row) {
                return $row->level4_remarks;
            })
            ->addColumn('level5', function ($row) {
                return $row->level5;
            })
            ->addColumn('level5_remarks', function ($row) {
                return $row->level5_remarks;
            })
            ->addColumn('od_files', function ($row) {
                return $row->od_files;
            })
            ->make(true);
    }

    public function hrLeaveAdjustment()
    {
        return view("hr_holidays.hr_holiday_add");
    }

    public function get_exam_approval_authority($emp_id, $level, $offer_no, $offer_id)
    {

        $sql = "select authority from EXAM_HIERARCHY_VIEW
                where emp_id='$emp_id' and level_no='$level' and offer_no='$offer_no' and offer_id = '$offer_id' ";

        $sql = DB::select($sql);

        if (!empty($sql)) {
            return $sql[0]->authority;
        } else {
            return "NA";
        }

    }


}

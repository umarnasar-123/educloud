<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\AssignIpAddress;
use App\Models\TblIpAddress;

class EmployeeLeaveReportController extends Controller
{
    //
    public  function index(Request $request)
    {
        $query_report = [];

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        //$faculties = DB::select("select faculty_id,faculty from faculties ");
        //$project = DB::select("select project from projects");

        $faculties = DB::select("select faculty,faculty_id
                                                       from faculties
                                                       where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                                       order by faculty_id");

        $project = DB::select("select project,project_id
                                                            from projects
                                                            where project_id in (select project_id from table(populate_projects('$emp_id')))
                                                            order by project_id");

        return view("emp_leave_report.emp_leave_report_index", ['query_report' => $query_report, 'faculties' => $faculties, 'project' => $project]);
    }


    public function getfaculty(Request $request)
    {
        $input = $request->all();
        // dd('testing');
        // dd($input['depart_id']);
        // dd('test');
        $search_data = DB::select("select department_id,department_name from departments where faculty_id = '" . $input['faculty_id'] . "'");
        $output = [
            'response' => [
                'code' => 200,
                'data' => $search_data
            ]
        ];
        return response()->json($output);
    }

    // ********************************************************

    // ********************************************************

    public function searchreport(Request $request)
    {
        // Get the search value from the request

        $faculties = DB::select("select faculty_id,faculty from faculties ");
        $project = DB::select("select project from projects");
        $depart_id = $request->depart_id;
        //    dd($depart_id);
        $faculty_id = $request->faculty_id;
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $start_date_final = date('Y-M-d', strtotime($start_date));
        $end_date_final = date('Y-M-d', strtotime($end_date));
        // dd($request->start_date,$end_date,$start_date_final,$end_date_final);
        // dd();
        // print_r($d_id);die;
        //faculty_id
        if ($depart_id == "0") {
            $query_report = DB::select("select eas.emp_id,a.emp_name,eas.leave_from_date,eas.leave_to_date
        ,eas.casual_leave,eas.earned_leave,eas.official_duty_leave,
        eas.leave_without_pay,eas.remarks,eas.leave_status
        FROM
        employee_leaves_availed eas
        INNER JOIN
        employees a  on eas.emp_id = a.emp_id
        INNER JOIN
        departments d on a.department_id = d.department_id
        where a.faculty_id = '" . $faculty_id . "'
         and eas.leave_from_date BETWEEN '" . $start_date_final . "' AND  '" . $end_date_final . "'
 ");
        } else {
            $query_report = DB::select("select eas.emp_id,a.emp_name,eas.leave_from_date,eas.leave_to_date
        ,eas.casual_leave,eas.earned_leave,eas.official_duty_leave,
        eas.leave_without_pay,eas.remarks,eas.leave_status
        FROM
        employee_leaves_availed eas
        INNER JOIN
        employees a  on eas.emp_id = a.emp_id
        INNER JOIN
        departments d on a.department_id = d.department_id
        where a.department_id = '" . $depart_id . "'
         and eas.leave_from_date BETWEEN '" . $start_date_final . "' AND  '" . $end_date_final . "'
 ");
        }
        // var_dump($raw);
        // dd($raw);

        // Search in the title and body columns from the posts table
        return view("emp_leave_report.emp_leave_report_index", ['query_report' => $query_report, 'faculties' => $faculties, 'project' => $project]);
    }
    // ********************************************************

    public  function index1(Request $request)
    {
        $query_report = [];
        /*$faculties = DB::select("select faculty_id,faculty from faculties ");
        $project = DB::select("select project from projects");*/

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        //$faculties = DB::select("select faculty_id,faculty from faculties ");
        //$project = DB::select("select project from projects");

        $faculties = DB::select("select faculty,faculty_id
                                                       from faculties
                                                       where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                                       order by faculty_id");

        $project = DB::select("select project,project_id
                                                            from projects
                                                            where project_id in (select project_id from table(populate_projects('$emp_id')))
                                                            order by project_id");

        return view("emp_leave_report.emp_leave_report_consolidated_index", ['query_report' => $query_report, 'faculties' => $faculties, 'project' => $project]);
    }

    public function searchreport1(Request $request)
    {
        // Get the search value from the request
        //dd($request);
        $faculties = DB::select("select faculty_id,faculty from faculties ");
        $project = DB::select("select project from projects");
        $depart_id = $request->depart_id;
        //    dd($depart_id);
        $faculty_id = $request->faculty_id;
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $start_date_final = date('Y-M-d', strtotime($start_date));
        $end_date_final = date('Y-M-d', strtotime($end_date));
        // dd($request->start_date,$end_date,$start_date_final,$end_date_final);
        // dd();
        // print_r($d_id);die;
        //faculty_id
        if ($depart_id == "0") {
            $query_report = DB::select("select eas.emp_id,a.emp_name,count(eas.casual_leave) as casual_leave,
count(eas.earned_leave) as earned_leave,count(eas.official_duty_leave) as official_duty_leave,
        count(eas.leave_without_pay) as leave_without_pay,eas.leave_status
        FROM
        employee_leaves_availed eas
        INNER JOIN
        employees a  on eas.emp_id = a.emp_id
        INNER JOIN
        departments d on a.department_id = d.department_id
        where a.faculty_id = '" . $faculty_id . "'
         and eas.leave_from_date BETWEEN '" . $start_date_final . "' AND  '" . $end_date_final . "'
         and eas.leave_status ='Approved'
         group by eas.emp_id,a.emp_name,eas.leave_status
 ");
        } else {
            $query_report = DB::select("select eas.emp_id,a.emp_name,count(eas.casual_leave) as casual_leave,
count(eas.earned_leave) as earned_leave,count(eas.official_duty_leave) as official_duty_leave,
        count(eas.leave_without_pay) as leave_without_pay,eas.leave_status
        FROM
        employee_leaves_availed eas
        INNER JOIN
        employees a  on eas.emp_id = a.emp_id
        INNER JOIN
        departments d on a.department_id = d.department_id
        where a.department_id = '" . $depart_id . "'
         and eas.leave_from_date BETWEEN '" . $start_date_final . "' AND  '" . $end_date_final . "'
          and eas.leave_status ='Approved'
         group by eas.emp_id,a.emp_name,eas.leave_status
 ");
        }
        // var_dump($raw);
        // dd($raw);

        // Search in the title and body columns from the posts table
        return view("emp_leave_report.emp_leave_report_consolidated_index", ['query_report' => $query_report, 'faculties' => $faculties, 'project' => $project]);
    }
}

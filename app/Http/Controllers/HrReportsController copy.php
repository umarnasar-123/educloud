<?php

namespace App\Http\Controllers;

use App\Http\Middleware\Employees;
use App\Models\EmployeeLeavesDetailHistory1;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Employee;

use Yajra\DataTables\DataTables;
use PDF;

class HrReportsController extends Controller
{
    public function summarizedReport(Request $request)
    {
        $emp_leave_data = [];
        //$getAttendRecords = [];

        /*$projects = DB::table('projects')
            ->select('project_id', 'project')
            ->where('enable_flag', '=', 'Y')
            ->orderBy('project', 'ASC')
            ->get();*/

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $projects = DB::select("select project,project_id
                                                            from projects
                                                            where project_id in (select project_id from table(populate_projects('$emp_id')))
                                                            order by project_id");

        /*$faculties = DB::table('faculties')
            ->select('faculty_id', 'faculty')
            ->orderBy('faculty', 'ASC')
            ->get();*/

        $faculties = DB::select("select faculty,faculty_id
                                                       from faculties
                                                       where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                                       order by faculty_id");

        /*$departments = DB::table('departments')
            ->select('department_id', 'department_name')
            ->orderBy('department_name', 'ASC')
            ->get();*/

        $departments = DB::select("select department_id, department_name
												from departments
												where department_id in (select department_id from  table(populate_departments('$emp_id')))
												order by department_id");

        if ($request->input('summerizeReport') == 'summerizeReport') {
            $input = $request->all();
            $empList = '';
            //$emp_leave_data = [];
            dd('ss');
            $emp = DB::table('employees')
                ->select('emp_id')
                ->where('PROJECT_ID', '=', $input['project'])
                ->where('FACULTY_ID', '=', $input['faculty'])
                ->where('DEPARTMENT_ID', '=', $input['department'])
                ->where('emp_status', '=', 'Active')
                ->orderByDesc('emp_id')
                ->chunk(1, function ($emp) {
                    foreach ($emp as $row) {

                        $empList = null;
                        $emp_id = $row->emp_id;

                        $startdate = date('Y-m-d', strtotime(request()->get('start_date')));
                        $end = date('Y-m-d', strtotime(request()->get('end_date')));

                        $diff = strtotime($end) - strtotime($startdate);
                        $total_days = $diff / 86400 + 1;

                        $empList = DB::select("select emp_id,emp_name,emp_status,project_id,faculty_id
                    from employees
                    where
                    emp_id='" . $emp_id . "'
                    and project_id = '" . request()->get('project') . "'
                    and faculty_id = '" . request()->get('faculty') . "'
                    and emp_status='Active'");

                        $present = DB::select(" select count(attendance_status) present  from TEST_EMPLOYEE_ATTENDANCE_STATUS Where
                                    emp_id ='" . $emp_id . "'
                                    and  current_time_in is not null
                                     and attendance_status != 'Day Off'
                                     and Attend_Date between '$startdate' and '$end'");

                        $absent = DB::select(" select count(attendance_status) absent  from TEST_EMPLOYEE_ATTENDANCE_STATUS Where
                                    emp_id ='" . $emp_id . "' and  attendance_status='Absent' and
                                   Attend_Date between '$startdate' and '$end'");

                        $days_off = DB::select(" select count(attendance_status) day_off  from TEST_EMPLOYEE_ATTENDANCE_STATUS Where
                                    emp_id ='" . $emp_id . "' and  attendance_status='Day Off' and
                                   Attend_Date between '$startdate' and '$end'");

                        $holiday = DB::select(" select count(attendance_status) holiday  from TEST_EMPLOYEE_ATTENDANCE_STATUS Where
                                    emp_id ='" . $emp_id . "' and  attendance_status='Holiday' and
                                   Attend_Date between '$startdate' and '$end'");

                        $casual = DB::select(" select count(attendance_status) casual  from TEST_EMPLOYEE_ATTENDANCE_STATUS Where
                                    emp_id ='" . $emp_id . "' and  attendance_status='Casual Leave' and
                                   Attend_Date between '$startdate' and '$end'");

                        $earned = DB::select(" select count(attendance_status) earned  from TEST_EMPLOYEE_ATTENDANCE_STATUS Where
                                    emp_id ='" . $emp_id . "' and  attendance_status='Earned Leave' and
                                   Attend_Date between '$startdate' and '$end'");

                        $short = DB::select(" select count(attendance_status) short  from TEST_EMPLOYEE_ATTENDANCE_STATUS Where
                                    emp_id ='" . $emp_id . "' and  attendance_status='Short Leave' and
                                   Attend_Date between '$startdate' and '$end'");

                        $leaveWOP = DB::select(" select count(attendance_status) leaveWOP  from TEST_EMPLOYEE_ATTENDANCE_STATUS Where
                                    emp_id ='" . $emp_id . "' and  attendance_status='Leave WOP' and
                                   Attend_Date between '$startdate' and '$end'");

                        $studyLeaveWOP = DB::select(" select count(attendance_status) studyLeaveWOP  from TEST_EMPLOYEE_ATTENDANCE_STATUS Where
                                    emp_id ='" . $emp_id . "' and  attendance_status='Study Leave WOP' and
                                   Attend_Date between '$startdate' and '$end'");

                        $maternityLeaveWOP = DB::select(" select count(attendance_status) maternityLeaveWOP  from TEST_EMPLOYEE_ATTENDANCE_STATUS Where
                                    emp_id ='" . $emp_id . "' and  attendance_status='Maternity Leave WOP' and
                                   Attend_Date between '$startdate' and '$end'");

                        $empList[0]->present = $present[0]->present;
                        $empList[0]->absent = $absent[0]->absent;
                        $empList[0]->day_off = $days_off[0]->day_off;
                        $empList[0]->holiday = $holiday[0]->holiday;
                        $empList[0]->total_days = $total_days;
                        $empList[0]->casual = $casual[0]->casual;
                        $empList[0]->earned = $earned[0]->earned;
                        $empList[0]->short = $short[0]->short;
                        $empList[0]->leaveWOP = $leaveWOP[0]->leavewop;
                        $empList[0]->studyLeaveWOP = $studyLeaveWOP[0]->studyleavewop;
                        $empList[0]->maternityLeaveWOP = $maternityLeaveWOP[0]->maternityleavewop;
                        $emp_leave_data[] = $empList[0];
                    } //Foreach

                });



            return view('hr_reports.summarized_report')
                ->with([
                    'projects' => $projects, 'faculties' => $faculties, 'departments' => $departments, 'emp_leave_data' => $emp_leave_data
                ]);
        }

        return view('hr_reports.summarized_report')->with(['projects' => $projects, 'faculties' => $faculties, 'departments' => $departments, 'emp_leave_data' => $emp_leave_data]);
    }



    public function summarizedReportOnlyProject(Request $request)
    {

        // dd($request);
        $emp_leave_data = [];
        //$getAttendRecords = [];

        $projects = DB::table('projects')
            ->select('project_id', 'project')
            ->where('enable_flag', '=', 'Y')
            ->orderBy('project', 'ASC')
            ->get();
        $faculties = DB::table('faculties')
            ->select('faculty_id', 'faculty')
            ->orderBy('faculty', 'ASC')
            ->get();
        $appointment_nature = DB::table('appointment_nature')->select('*')->orderBy('appointment_nature', 'ASC')->get();


        if ($request->input('summerizeReport') == 'summerizeReport') {
            $input = $request->all();
            //dd($input);
            $empList = '';
            //$emp_leave_data = [];
            dd('ss');
            $emp = DB::table('employees')
                ->select('emp_id')
                ->where('PROJECT_ID', '=', $input['project'])
                ->where('emp_status', '=', 'Active')
                ->orderByDesc('emp_id')
                ->chunk(1, function ($emp) {
                    foreach ($emp as $row) {

                        $empList = null;
                        $emp_id = $row->emp_id;

                        $startdate = date('Y-m-d', strtotime(request()->get('start_date')));
                        $end = date('Y-m-d', strtotime(request()->get('end_date')));

                        $diff = strtotime($end) - strtotime($startdate);
                        $total_days = $diff / 86400 + 1;

                        $empList = DB::select("select emp_id,emp_name,emp_status,project_id,faculty_id
                    from employees
                    where
                    emp_id='" . $emp_id . "'
                    and project_id = '" . request()->get('project') . "'
                    and faculty_id = '" . request()->get('faculty') . "'
                    and emp_status='Active'");

                        $present = DB::select(" select count(attendance_status) present  from TEST_EMPLOYEE_ATTENDANCE_STATUS Where
                                    emp_id ='" . $emp_id . "'
                                    and  current_time_in is not null
                                     and attendance_status != 'Day Off'
                                     and Attend_Date between '$startdate' and '$end'");

                        $absent = DB::select(" select count(attendance_status) absent  from TEST_EMPLOYEE_ATTENDANCE_STATUS Where
                                    emp_id ='" . $emp_id . "' and  attendance_status='Absent' and
                                   Attend_Date between '$startdate' and '$end'");

                        $days_off = DB::select(" select count(attendance_status) day_off  from TEST_EMPLOYEE_ATTENDANCE_STATUS Where
                                    emp_id ='" . $emp_id . "' and  attendance_status='Day Off' and
                                   Attend_Date between '$startdate' and '$end'");

                        $holiday = DB::select(" select count(attendance_status) holiday  from TEST_EMPLOYEE_ATTENDANCE_STATUS Where
                                    emp_id ='" . $emp_id . "' and  attendance_status='Holiday' and
                                   Attend_Date between '$startdate' and '$end'");

                        $casual = DB::select(" select count(attendance_status) casual  from TEST_EMPLOYEE_ATTENDANCE_STATUS Where
                                    emp_id ='" . $emp_id . "' and  attendance_status='Casual Leave' and
                                   Attend_Date between '$startdate' and '$end'");

                        $earned = DB::select(" select count(attendance_status) earned  from TEST_EMPLOYEE_ATTENDANCE_STATUS Where
                                    emp_id ='" . $emp_id . "' and  attendance_status='Earned Leave' and
                                   Attend_Date between '$startdate' and '$end'");

                        $short = DB::select(" select count(attendance_status) short  from TEST_EMPLOYEE_ATTENDANCE_STATUS Where
                                    emp_id ='" . $emp_id . "' and  attendance_status='Short Leave' and
                                   Attend_Date between '$startdate' and '$end'");

                        $leaveWOP = DB::select(" select count(attendance_status) leaveWOP  from TEST_EMPLOYEE_ATTENDANCE_STATUS Where
                                    emp_id ='" . $emp_id . "' and  attendance_status='Leave WOP' and
                                   Attend_Date between '$startdate' and '$end'");

                        $studyLeaveWOP = DB::select(" select count(attendance_status) studyLeaveWOP  from TEST_EMPLOYEE_ATTENDANCE_STATUS Where
                                    emp_id ='" . $emp_id . "' and  attendance_status='Study Leave WOP' and
                                   Attend_Date between '$startdate' and '$end'");

                        $maternityLeaveWOP = DB::select(" select count(attendance_status) maternityLeaveWOP  from TEST_EMPLOYEE_ATTENDANCE_STATUS Where
                                    emp_id ='" . $emp_id . "' and  attendance_status='Maternity Leave WOP' and
                                   Attend_Date between '$startdate' and '$end'");

                        $empList[0]->present = $present[0]->present;
                        $empList[0]->absent = $absent[0]->absent;
                        $empList[0]->day_off = $days_off[0]->day_off;
                        $empList[0]->holiday = $holiday[0]->holiday;
                        $empList[0]->total_days = $total_days;
                        $empList[0]->casual = $casual[0]->casual;
                        $empList[0]->earned = $earned[0]->earned;
                        $empList[0]->short = $short[0]->short;
                        $empList[0]->leaveWOP = $leaveWOP[0]->leavewop;
                        $empList[0]->studyLeaveWOP = $studyLeaveWOP[0]->studyleavewop;
                        $empList[0]->maternityLeaveWOP = $maternityLeaveWOP[0]->maternityleavewop;
                        $emp_leave_data[] = $empList[0];
                    } //Foreach

                });

            return view('hr_reports.summarized_report_project_wise')
                ->with([
                    'projects' => $projects, 'emp_leave_data' => $emp_leave_data
                ]);
        }

        return view('hr_reports.summarized_report_project_wise')->with(['projects' => $projects, 'emp_leave_data' => $emp_leave_data, 'faculties' => $faculties, 'appointment_nature' => $appointment_nature]);
    }



    public function summarizedReportOnlyProjectAjax(Request $request)
    {

        $start_date = date('d-M-y', strtotime($request->input('start_date')));
        $end_date = date('d-M-y', strtotime($request->input('end_date')));
        $project = $request->input('project');
        $appointment_nature = $request->input('appointment_nature');

        $diff = strtotime($end_date) - strtotime($start_date);
        $total_days = $diff / 86400 + 1;


        $query = DB::select("SELECT
    emp.emp_id,emp.project_id,emp.emp_status,emp.att_exemption,emp.emp_name,emp.grade,emp.designation_id,emp.department_id,emp.faculty_id,emp.rebate,emp.tax_credit,emp.type,
    (
        SELECT COUNT(*)
        FROM employee_attendance_status eas
        WHERE eas.emp_id = emp.emp_id
            AND eas.attend_date BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
            AND eas.attendance_status = 'Present'
            AND emp.emp_status = 'Active'
    ) AS day_present,
    (
        SELECT COUNT(*)
        FROM employee_attendance_status eas
        WHERE eas.emp_id = emp.emp_id
            AND eas.attend_date BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
            AND eas.attendance_status = 'Absent'
            AND emp.emp_status = 'Active'
    ) AS day_absent,
    (
        SELECT COUNT(*)
        FROM employee_attendance_status eas
        WHERE eas.emp_id = emp.emp_id
            AND eas.attend_date BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
            AND eas.attendance_status = 'Day Off'
            AND emp.emp_status = 'Active'
    ) AS day_off,
    (
        SELECT COUNT(*)
        FROM employee_attendance_status eas
        WHERE eas.emp_id = emp.emp_id
            AND eas.attend_date BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
            AND eas.attendance_status = 'Holiday'
            AND emp.emp_status = 'Active'
    ) AS holiday,
    (
        SELECT COUNT(*)
        FROM employee_attendance_status eas
        WHERE eas.emp_id = emp.emp_id
            AND eas.attend_date BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
            AND eas.attendance_status = 'Casual Leave'
            AND emp.emp_status = 'Active'
    ) AS casual_leave,
    (
        SELECT COUNT(*)
        FROM employee_attendance_status eas
        WHERE eas.emp_id = emp.emp_id
            AND eas.attend_date BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
            AND eas.attendance_status = 'Earned Leave'
            AND emp.emp_status = 'Active'
    ) AS earned_leave,
    (
        SELECT COUNT(*)
        FROM employee_attendance_status eas
        WHERE eas.emp_id = emp.emp_id
            AND eas.attend_date BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
            AND eas.attendance_status = 'Short Leave'
            AND emp.emp_status = 'Active'
    ) AS short_leave,
    (
        SELECT COUNT(*)
        FROM employee_attendance_status eas
        WHERE eas.emp_id = emp.emp_id
            AND eas.attend_date BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
            AND eas.attendance_status = 'Leave Without Pay'
            AND emp.emp_status = 'Active'
    ) AS leave_wop,
    (
        SELECT COUNT(*)
        FROM employee_attendance_status eas
        WHERE eas.emp_id = emp.emp_id
            AND eas.attend_date BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
            AND eas.attendance_status = 'Study Leave'
            AND emp.emp_status = 'Active'
    ) AS study_leave_wop,
    (
        SELECT COUNT(*)
        FROM employee_attendance_status eas
        WHERE eas.emp_id = emp.emp_id
            AND eas.attend_date BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
            AND eas.attendance_status = 'Maternity Leave'
            AND emp.emp_status = 'Active'
    ) AS maternity_leave_wop,
    (
        SELECT COUNT(*)
        FROM employee_attendance_status eas
        WHERE eas.emp_id = emp.emp_id
            AND eas.attend_date BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
            AND eas.attendance_status = 'Extra_days'
            AND emp.emp_status = 'Active'
    ) AS extra_days,
    (
        SELECT COUNT(*)
        FROM employee_attendance_status eas
        WHERE eas.emp_id = emp.emp_id
            AND eas.attend_date BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
            AND eas.attendance_status = 'Official Duty Leave'
            AND emp.emp_status = 'Active'
    ) AS duty_leave,
    (
        SELECT COUNT(*)
        FROM employee_leaves el
        WHERE el.emp_id = emp.emp_id
            AND el.applied_at BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
            AND el.status = 'Pending'
            AND emp.emp_status = 'Active'
    ) AS pending_leaves,
    (
        SELECT designation
        FROM emp_designation ed
        WHERE ed.designation_id = emp.designation_id
    ) AS designation,
    (
        SELECT gross_pay
        FROM emp_payroll_information pinfo
        WHERE pinfo.emp_id = emp.emp_id
    ) AS gross_salary,
    (
        SELECT department_name
        FROM departments dep
        WHERE dep.department_id = emp.department_id
    ) AS department,
    (
        SELECT faculty
        FROM faculties f
        WHERE f.faculty_id = emp.faculty_id
    ) AS faculty,
    (
        SELECT
            SUM(ROUND(
                (TO_DATE(TO_CHAR(ATTEND_DATE, 'YYYY-MM-DD') || ' ' || TIME_OUT, 'YYYY-MM-DD HH24:MI:SS') -
                 TO_DATE(TO_CHAR(ATTEND_DATE, 'YYYY-MM-DD') || ' ' || TIME_IN, 'YYYY-MM-DD HH24:MI:SS')) * 24,
                    2
            )) AS total_working_hour
        FROM
            EMPLOYEE_ATTENDANCE_STATUS
        WHERE
            EMP_ID = emp.emp_id
            AND TIME_IN != '00:00'
           AND ATTEND_DATE BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
    ) AS total_working_hour,
    (
        SELECT
        SUM(EXTRA_HRS) AS total_extra_hrs
        FROM
            EMPLOYEE_ATTENDANCE_STATUS
        WHERE
            EMP_ID = emp.emp_id
            AND TIME_IN != '00:00'
            AND ATTEND_DATE BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
    ) AS total_extra_hrs,
    (
        SELECT
        SUM(SHORT_HRS) AS total_short_hrs
        FROM
            EMPLOYEE_ATTENDANCE_STATUS
        WHERE
            EMP_ID = emp.emp_id
            AND TIME_IN != '00:00'
            AND ATTEND_DATE BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
    ) AS total_short_hrs,
    (
        SELECT
            SUM(ROUND(
                (TO_DATE(TO_CHAR(ATTEND_DATE, 'YYYY-MM-DD') || ' ' || CURRENT_TIME_OUT, 'YYYY-MM-DD HH24:MI:SS') -
                 TO_DATE(TO_CHAR(ATTEND_DATE, 'YYYY-MM-DD') || ' ' || CURRENT_TIME_IN, 'YYYY-MM-DD HH24:MI:SS')) * 24,
                    2
            )) AS total_working_hour
        FROM
            EMPLOYEE_ATTENDANCE_STATUS
        WHERE
            EMP_ID = emp.emp_id
            AND TIME_IN != '00:00'
          AND ATTEND_DATE BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
    ) AS total_hrs_worked,
    (
        SELECT
            SUM(
                ROUND(
                    (TO_DATE(TO_CHAR(ATTEND_DATE, 'YYYY-MM-DD') || ' ' || TIME_OUT, 'YYYY-MM-DD HH24:MI:SS') -
                     TO_DATE(TO_CHAR(ATTEND_DATE, 'YYYY-MM-DD') || ' ' || TIME_IN, 'YYYY-MM-DD HH24:MI:SS')) * 24,
                    2
                )
            ) AS single_day_hours
        FROM
            EMPLOYEE_ATTENDANCE_STATUS
        WHERE
            EMP_ID = emp.emp_id
            AND TIME_IN != '00:00'
            AND TIME_OUT != '00:00'
            AND ATTEND_DATE = TO_DATE('$end_date', 'DD-MON-YY')
    ) AS single_day
FROM
    employees emp
WHERE
     --emp.emp_id in ('1005748','1006488','1005752','1006492','1006498','1006500','1006639','1003830')
    --emp.emp_id in ('1005306','1005211','1005152')
     emp.emp_status = 'Active'
    AND emp.type = 'Fulltime'
    AND emp.project_id = '$project'");

        //dd($query);

        $record = '';
        $exempt = '';
        foreach ($query as $row) {

            if ($row->att_exemption == 'Y') {
                $exempt = '<span class="btn btn-xs btn-outline-info">' . $row->att_exemption . '</span>';
            } else {
                $exempt = '<span class="btn btn-xs btn-outline-warning">' . $row->att_exemption . '</span>';
            }

            $total_leave_applied = $row->casual_leave + $row->earned_leave + $row->leave_wop + $row->study_leave_wop + $row->maternity_leave_wop + $row->duty_leave + $row->pending_leaves;
            $total_worked_days = $row->day_present + $row->short_leave;
            $total_working_days = $total_days - $row->day_off - $row->holiday;
            $totalCalculation = $total_worked_days + $row->holiday + $total_leave_applied + $row->day_off + $row->extra_days;
            $deduction = $total_days - $totalCalculation;

            $applied_leave_hours = $row->single_day * $total_leave_applied;
            $total_hrs_worked = $row->total_hrs_worked + $applied_leave_hours;

            $record .= '<tr>
                            <td>' . $row->emp_id . '</td>
                            <td>' . $row->grade . '</td>
                            <td>' . $exempt . '</td>
                            <td>' . $row->emp_name . '</td>
                            <td>' . $row->designation . '</td>
                            <td>' . $row->department . '</td>
                            <td>' . $row->faculty . '</td>
                            <td>' . $total_worked_days . '</td>';
//                            <td>' . $row->short_leave . '</td>
            $record .= '<td>' . $total_worked_days . '</td>
                            <td>' . $row->day_absent . '</td>
                            <td>' . $row->extra_days . '</td>
                            <td>' . $total_leave_applied . '</td>
                            <td>' . $total_working_days . '</td>
                            <td>' . $row->day_off . '</td>
                            <td>' . $row->holiday . '</td>
                            <td>' . $row->casual_leave . '</td>
                            <td>' . $row->earned_leave . '</td>
                            <td>' . $row->leave_wop . '</td>
                            <td>' . $row->study_leave_wop . '</td>
                            <td>' . $row->maternity_leave_wop . '</td>
                            <td>' . $row->duty_leave . '</td>
                            <td>' . $row->pending_leaves . '</td>
                            <td>' . $total_days . '</td>
                            <td>' . $deduction . '</td>
                            <td>' . $row->rebate . '</td>
                            <td>' . $row->tax_credit . '</td>
                            <td>' . $row->total_working_hour . '</td>
                            <td>' . $row->total_extra_hrs . '</td>
                            <td>' . $row->total_short_hrs . '</td>
                            <td>' . $total_hrs_worked .'</td>
                        </tr>';
        }

        return array($record, serialize($query));
    }

    public function dataProcessProjectWise(Request $request){

        /*try {*/
            //DB::beginTransaction();

        $dataSet = unserialize($request->input('processData'));

        $start_date = date('d-M-y', strtotime($request->input('start_date')));
        $end_date = date('d-M-y', strtotime($request->input('end_date')));
        $created_at = date('d-M-y');

        //$now = Carbon::now();
        $firstDay = Carbon::createFromFormat('d-M-y', $end_date)->firstOfMonth()->format('d-M-y');
        $lastDay = Carbon::createFromFormat('d-M-y', $end_date)->lastOfMonth()->format('d-M-y');
        //$firstDay = (clone $now)->firstOfMonth()->format('d-M-y');
        //$lastDay = (clone $now)->lastOfMonth()->format('d-M-y');


        $diff = strtotime($end_date) - strtotime($start_date);
        $total_days = $diff / 86400 + 1;

        $exempt = '';
        //$salary_month=date('M');
        $salary_month = Carbon::now('Asia/Karachi')->endOfMonth()->format('d-M-y');

        foreach ($dataSet as $row) {

            if ($row->att_exemption == 'Y') {
                $exempt = $row->att_exemption;
            } else {
                $exempt = $row->att_exemption;
            }
            $total_leave_applied = $row->casual_leave + $row->earned_leave + $row->leave_wop + $row->study_leave_wop + $row->maternity_leave_wop + $row->duty_leave + $row->pending_leaves;
            $total_worked_days = $row->day_present + $row->short_leave;
            $total_working_days = $total_days - $row->day_off - $row->holiday;
            $totalCalculation = $total_worked_days + $row->holiday + $total_leave_applied + $row->day_off + $row->extra_days;
            $deduction = $total_days - $totalCalculation;

            $currentDate = Carbon::now();

            // Get the number of days in the current month
            $daysInMonth = $currentDate->daysInMonth;

            $per_day = $row->gross_salary / $daysInMonth;
            $per_day_final = round($per_day);
            //$per_day_final = number_format($per_day, 2);
            $ded_tot = $per_day * $deduction;
            $ded_tot_final = round($ded_tot);


            $lastInsertedId = DB::table("payrollcalcprojwise")->insertGetId(['EMP_ID'=>$row->emp_id,'GRADE'=> $row->grade,'EXEMPT'=>$exempt,'EMP_NAME'=>$row->emp_name,'DESIG'=>$row->designation,
                'DEPART'=>$row->department,'FACULTY'=>$row->faculty,'TOTAL_WORKED_DAYS_PRESENT'=>$total_worked_days,'TOTAL_WORKED_DAYS'=>$total_worked_days,
                'DAY_ABSENT'=>$row->day_absent,'EXTRA_DAYS'=>$row->extra_days,'TOTAL_LEAVE_APPLIED'=>$total_leave_applied,'TOTAL_WORKING_DAYS'=>$total_working_days,
                'DAY_OFF'=>$row->day_off,'HOLIDAY'=>$row->holiday,'CASUAL_LEAVE'=>$row->casual_leave,'EARNED_LEAVE'=>$row->earned_leave,'LEAVE_WOP'=>$row->leave_wop,
                'STUDY_LEAVE_WOP'=>$row->study_leave_wop,'MATERNITY_LEAVE_WOP'=>$row->maternity_leave_wop,'DUTY_LEAVE'=>$row->duty_leave,'PENDING_LEAVES'=>$row->pending_leaves,
                'TOTAL_DAYS'=>$total_days,'GROSS_SALARY'=>$row->gross_salary,'PER_DAY_SALARY'=>$per_day_final,'DEDUCTION'=>$ded_tot_final,'PROJECT_ID'=>$row->project_id,
                'SALARY_MONTH'=>$salary_month,'ded_days'=>$deduction,'start_date'=>$start_date,'end_date'=>$end_date,'created_at'=>$created_at]);


            //Salary Breakup $row->emp_id
            $emp = DB::table('employees')
                ->select('*')
                ->where('emp_id', '=', $row->emp_id)
                ->where('emp_status', '=','Active')
                ->first();

            $nature = DB::table('appointment_nature')
                ->select('APPOINTMENT_NATURE')
                ->where('appointment_nature_id', $emp->appointment_nature_id)
                ->first();


            $grade = $emp->grade;
            $payscale = $emp->payscale;

            /*if($emp->grade != ''){
                $grade = $emp->grade;
            } else {
                $grade = 1;
            }

            if($emp->payscale != ''){
                $payscale = $emp->payscale;
            } else {
                $payscale = 1;
            }*/

            $salary_active_emp_listing = DB::table('employees')
            ->where('status', 'Active')
            ->get();

            $salary = DB::table('grade_basic_salary')
                ->select('*')
                ->where('grade', '=', $grade)
                ->where('payscale', '=', $payscale)
                ->where('job_type', '=', $emp->category)
                ->where('project_id', '=', $emp->project_id)
                ->first();


            $salary_allowance = DB::table('grade_allowances')
                ->select('*')
                ->join('emp_allowance', 'grade_allowances.allowance_id', '=', 'emp_allowance.allowance_id')
                ->where('grade_allowances.grade', '=', $grade)
                ->where('grade_allowances.job_type', '=', $emp->category)
                ->where('grade_allowances.project_id', '=', $emp->project_id)
                ->where('emp_allowance.allowance_type', '=', 'Basic and Allowances')
                ->where('emp_allowance.allowance_name', '!=', "PHD")
                ->get();


            $salary_allowance_phd = DB::table('grade_allowances')
                ->select('*')
                ->join('emp_allowance', 'grade_allowances.allowance_id', '=', 'emp_allowance.allowance_id')
                ->where('grade_allowances.grade', '=', $grade)
                ->where('grade_allowances.job_type', '=', $emp->category)
                ->where('grade_allowances.project_id', '=', $emp->project_id)
                ->where('emp_allowance.allowance_name', '=', "PHD")
                ->first();

            $constant_allowance = DB::table('employees_allowance')
                ->select('employees_allowance.*', 'emp_allowance.*') // Specify tables to avoid ambiguity
                ->join('emp_allowance', 'employees_allowance.allowance_id', '=', 'emp_allowance.allowance_id')
                ->where('employees_allowance.emp_id', '=', $row->emp_id)
                ->where('emp_allowance.allowance_type', '=', 'Constant Allowances')
                ->get();
//->where('emp_allowance.allowance_type', '=', 'Constant Allowances')  $row->emp_id
//->whereNotIn('employees_allowance.allowance_id', [1, 2, 3, 18, 12]) // Specify table for allowance_id

            //dd($constant_allowance);


            $cAllowanceTotal = 0;
            $bAllowanceTotal = 0;
            foreach ($constant_allowance as $ca) {
                if($ca->allowance_type == 'Basic and Allowances'){
                    $bAllowanceTotal += $ca->amount;
                }

                if($ca->allowance_type == 'Constant Allowances'){
                    $cAllowanceTotal += $ca->amount;
                }

            }


            $deduction = DB::table('employees_deduction')
                ->select('*')
                ->join('emp_deduction', 'employees_deduction.deduction_id', '=', 'emp_deduction.deduction_id')
                ->where('employees_deduction.emp_id', '=', $row->emp_id)
                ->get();
            //->where('emp_deduction.deduction_type', '=', 'Fixed')


            $deductionTotal = 0;
            foreach ($deduction as $deduct) {
                $deductionTotal += $deduct->net_amount;
            }

            $emp_allowance = DB::table('emp_allowance')
                ->select('*')
                ->where('allowance_type', '=', 'Constant Allowances')
                ->get();


            $totalSalary = 0;
            $perAmount = 0;
            foreach ($salary_allowance as $sa) {

                if ($sa->amount == null) {
                    $perAmount += isset($salary->basic_salary) ? $salary->basic_salary : 0.00 / 100 * $sa->per;
                    $totalSalary += $sa->amount + $perAmount;
                } else {
                    $totalSalary += $sa->amount;
                }

            }

            //$basicSalary = $salary->basic_salary;

            $post['STATUS'] = $emp->emp_status;
            $post['BANK_NAME'] = $emp->bank_title;
            $post['ACCOUNT_CAT'] = $emp->account_type;
            $post['ACCOUNT_NO'] = $emp->account_no;
            $post['SALARY_CODE'] = $emp->grade;
            $post['FACULTY_CODE'] = $emp->ums_institute;
            $post['APP_NATURE'] = $nature->appointment_nature;
            //$post['GROSS'] = $emp->gross_salary;
            

            // DB::table('payrollcalcprojwise')->where('id', $lastInsertedId)->update($post);

            $allowances = 0;
            foreach ($salary_active_emp_listing as $item) {

                $get_emp_payroll_info=DB::table('emp_payroll_information')->where('emp_id',$item->emp_id)->first();
               
                $post['BASIC'] = $get_emp_payroll_info->basic_salary;
                $postNT['MEDICAL'] = $get_emp_payroll_info->medical;
                $postNT['HOUSE_RENT'] = $get_emp_payroll_info->house_rent;
                $postNT['UTILITY'] = $get_emp_payroll_info->utility;
                $postT['ALL_NON_PRAC'] = $get_emp_payroll_info->non_practising;
                $postT['ALL_ORDERLY'] = $get_emp_payroll_info->orderly;
                $postT['ALL_ENTER'] = $get_emp_payroll_info->entertainment;
                $postT['ALL_SEN_POST'] = $get_emp_payroll_info->senior_post;
                $postT['ALL_SPECIAL_ALLOWANCE'] = $get_emp_payroll_info->special_pay;
                $post['ALL_PHD'] = $get_emp_payroll_info->phd;
                $postCA['ALL_DEAR'] = $get_emp_payroll_info->dearness;
                $post['OPPORTUNITY'] = $get_emp_payroll_info->opportunity;
                $postNT['ALL_CONVEY'] = $get_emp_payroll_info->conveyance;
                $postCA['transport_reimburs'] = $get_emp_payroll_info->transport_reimburs;
                $postCA['ALL_TRANSP'] = $get_emp_payroll_info->comm_allow;
                $postT['ALL_SPECIAL_ALLOWANCE'] =$get_emp_payroll_info->special_allow;
                $postCA['ALL_ADDITIONAL'] = $get_emp_payroll_info->additional;
                $postCA['OTFIXED_ALLOW'] = $get_emp_payroll_info->otfixed_allow;
                $postCA['HOUSE_RENTREIMBURS'] = $get_emp_payroll_info->house_rentreimburs;
                $postCA['mphil'] = $get_emp_payroll_info->mphil;
                $postCA['total_constantallowances'] = $get_emp_payroll_info->mphil+$get_emp_payroll_info->house_rentreimburs+$get_emp_payroll_info->otfixed_allow+$get_emp_payroll_info->additional+$get_emp_payroll_info->special_allow+$get_emp_payroll_info->comm_allow+$get_emp_payroll_info->transport_reimburs+$get_emp_payroll_info->conveyance;
                $postCA['gross'] = $get_emp_payroll_info->gross_pay;


                $basicSalary = $get_emp_payroll_info->basic_salary;
                $medical = $get_emp_payroll_info->medical;
                $houseRent = $get_emp_payroll_info->house_rent;
                $utility = $get_emp_payroll_info->utility;
                $nonPractising = $get_emp_payroll_info->non_practising;
                $orderly = $get_emp_payroll_info->orderly;
                $entertainment = $get_emp_payroll_info->entertainment;
                $seniorPost = $get_emp_payroll_info->senior_post;
                $specialPay = $get_emp_payroll_info->special_pay;
                $phd = $get_emp_payroll_info->phd;
                $dearness = $get_emp_payroll_info->dearness;
                $opportunity = $get_emp_payroll_info->opportunity;

// Sum all components
$actual_gross= $basicSalary + $medical + $houseRent + $utility + 
               $nonPractising + $orderly + $entertainment + 
               $seniorPost + $specialPay + $phd + 
               $dearness + $opportunity;
                // $post['ACTUAL_GROSS'] =  $item->gross_salary; 


                //$post['NET_SALARY'] = $emp->gross_salary + $cAllowanceTotal;

                    // if($emp->category == 'Non Teaching'){

                    //     if($allowanceName == "CONVEYANCE"){

                    //         if ($sa->amount == null){
                    //             $conveyance = round(isset($salary->basic_salary) ? $salary->basic_salary / 100 * $sa->per : '');
                    //         } else {
                    //             $conveyance = round($sa->amount);
                    //         }

                           

                    //     } elseif ($allowanceName == "HOUSE RENT"){

                    //         if ($sa->amount == null){
                    //             $house_rent = round(isset($salary->basic_salary) ? $salary->basic_salary / 100 * $sa->per : '');
                    //         } else {
                    //             $house_rent = round($sa->amount);
                    //         }

                            

                    //     } elseif ($allowanceName == "MEDICAL") {

                    //         if ($sa->amount == null){
                    //             $medical = round(isset($salary->basic_salary) ? $salary->basic_salary / 100 * $sa->per : '');
                    //         } else {
                    //             $medical = round($sa->amount);
                    //         }

                           

                    //     } elseif ($allowanceName == "UTILITY"){

                    //         if ($sa->amount == null){
                    //             $utility = round(isset($salary->basic_salary) ? $salary->basic_salary / 100 * $sa->per : '');
                    //         } else {
                    //             $utility = round($sa->amount);
                    //         }

                           

                    //     }

                    //     DB::table('payrollcalcprojwise')->where('id', $lastInsertedId)->update($postNT);

                    // }

                    // if($emp->category == 'Teaching') {

                    //     if($allowanceName == "CONVEYANCE"){

                    //         if ($sa->amount == null){
                    //             $conveyance = round(isset($salary->basic_salary) ? $salary->basic_salary / 100 * $sa->per : '');
                    //         } else {
                    //             $conveyance = round($sa->amount);
                    //         }

                            

                    //     } elseif ($allowanceName == "HOUSE RENT"){

                    //         if ($sa->amount == null){
                    //             $house_rent = round(isset($salary->basic_salary) ? $salary->basic_salary / 100 * $sa->per : '');
                    //         } else {
                    //             $house_rent = round($sa->amount);
                    //         }


                    //     } elseif ($allowanceName == "MEDICAL") {

                    //         if ($sa->amount == null){
                    //             $medical = round(isset($salary->basic_salary) ? $salary->basic_salary / 100 * $sa->per : '');
                    //         } else {
                    //             $medical = round($sa->amount);
                    //         }

                    //         $postT['MEDICAL'] = $medical;

                    //     } elseif ($allowanceName == "UTILITY"){

                    //         if ($sa->amount == null){
                    //             $utility = round(isset($salary->basic_salary) ? $salary->basic_salary / 100 * $sa->per : '');
                    //         } else {
                    //             $utility = round($sa->amount);
                    //         }

                    //         $postT['UTILITY'] = $utility;

                    //     } elseif ($allowanceName == "NON PRACTICING"){

                    //         if ($sa->amount == null){
                    //             $non_practicing = round(isset($salary->basic_salary) ? $salary->basic_salary / 100 * $sa->per : '');
                    //         } else {
                    //             $non_practicing = round($sa->amount);
                    //         }

                    //         $postT['ALL_NON_PRAC'] = $non_practicing;

                    //     } elseif ($allowanceName == "ORDERLY"){

                    //         if ($sa->amount == null){
                    //             $orderly = round(isset($salary->basic_salary) ? $salary->basic_salary / 100 * $sa->per : '');
                    //         } else {
                    //             $orderly = round($sa->amount);
                    //         }


                    //     } elseif ($allowanceName == "SENIOR POST"){

                    //         if ($sa->amount == null){
                    //             $seniorPost = round(isset($salary->basic_salary) ? $salary->basic_salary / 100 * $sa->per : '');
                    //         } else {
                    //             $seniorPost = round($sa->amount);
                    //         }

                           

                    //     } elseif ($allowanceName == "DEARNESS"){

                    //         if ($sa->amount == null){
                    //             $dearness = round(isset($salary->basic_salary) ? $salary->basic_salary / 100 * $sa->per : '');
                    //         } else {
                    //             $dearness = round($sa->amount);
                    //         }

                    //         $postT['ALL_DEAR'] = $dearness;

                    //     } elseif ($allowanceName == "SPECIAL PAY"){

                    //         if ($sa->amount == null){
                    //             $specialPay = round(isset($salary->basic_salary) ? $salary->basic_salary / 100 * $sa->per : '');
                    //         } else {
                    //             $specialPay = round($sa->amount);
                    //         }

                    //         $postT['ALL_SPECIAL_ALLOWANCE'] = $specialPay;

                    //     } elseif ($allowanceName == "ENTERTAINMENT"){

                    //         if ($sa->amount == null){
                    //             $entertainment = round(isset($salary->basic_salary) ? $salary->basic_salary / 100 * $sa->per : '');
                    //         } else {
                    //             $entertainment = round($sa->amount);
                    //         }

                    //         $postT['ALL_ENTER'] = $entertainment;

                    //     }

                    //     DB::table('payrollcalcprojwise')->where('id', $lastInsertedId)->update($postT);

                    // }

                // if($emp->name_title_id == 2 || $emp->name_title_id == 3 || $emp->name_title_id == 4 || $emp->name_title_id == 9){
                //     $post['ALL_PHD'] = $salary_allowance_phd->amount;
                // } else {
                    
                // }

                // DB::table('payrollcalcprojwise')->where('id', $lastInsertedId)->update($post);

            } //end foreach


            // foreach ($constant_allowance as $ca) {

            //     $cAllowance = $ca->allowance_name;

            //     if($cAllowance == "PETROL ALLOWANCE" || $cAllowance == "CONVEYANCE"){

            //         $postCA['ALL_CONVEY'] = round($ca->amount);

            //     } elseif ($cAllowance == "COMMUNICATION ALLOWANCE"){

            //         $postCA['ALL_ADDITIONAL'] = round($ca->amount);

            //     } elseif ($cAllowance == "ADDITIONAL CHARGE ALLOWANCE"){

            //         $postCA['ALL_ADDITIONAL'] = round($ca->amount);

            //     } elseif ($cAllowance == "PICK & DROP ALLOW."){

                   

            //     } elseif ($cAllowance == "DEARNESS"){

            //         $postCA['ALL_DEAR'] = round($ca->amount);

            //     }

            //     $postCA['TOTAL_CONSTANT_ALLOWANCES'] = $cAllowanceTotal;

            //     $postCA['GROSS'] = $emp->gross_salary + $cAllowanceTotal;

                $postCA['TOTAL_GROSS_INCLUDING_OT'] = $get_emp_payroll_info->gross_salary;

            //     DB::table('payrollcalcprojwise')->where('id', $lastInsertedId)->update($postCA);

            // }


            $postD = [];
            //dd($deduction,$row->emp_id);
            foreach ($deduction as $deduct) {

                $deductionHead = $deduct->deduction_name;

                if($deductionHead == "Medical Insurance" && $deduct->emp_id == $row->emp_id){

                    $postD['MEDICAL_INSUR'] = $deduct->net_amount;

                }

                if($deductionHead == "Provident Fund" && $deduct->emp_id == $row->emp_id){

                    $postD['PF_EMPCONT'] = $deduct->net_amount;

                }

                if($deductionHead == "Advance Salary" && $deduct->emp_id == $row->emp_id){

                    $postD['ADVANCE_SAL'] = $deduct->net_amount;

                }

                if($deductionHead == "Other Salary Deduction" && $deduct->emp_id == $row->emp_id){

                    $postD['OTHER_SALARY_DED'] = $deduct->net_amount;

                }

                if($deductionHead == "Pick and Drop Deduction" && $deduct->emp_id == $row->emp_id){

                    $postD['DED_PICK_DROP'] = $deduct->net_amount;

                }

                if($deductionHead == "Other Deduction" && $deduct->emp_id == $row->emp_id){

                    $postD['OTHERS_DED'] = $deduct->net_amount;

                }

                if($deductionHead == "PF Loan" && $deduct->emp_id == $row->emp_id){

                    $postD['PF_LOAN_DED'] = $deduct->net_amount;

                }

                if($deductionHead == "Other Loan" && $deduct->emp_id == $row->emp_id){

                    $postD['OTHER_LOAN_DED'] = $deduct->net_amount;

                }

                if($deductionHead == "Education Fee" && $deduct->emp_id == $row->emp_id){

                    $postD['EDUCATIONAL_FEE'] = $deduct->net_amount;

                }

                
                // if($deductionHead == "Education Fee" && $deduct->emp_id == $row->emp_id){
                    
                //     $postD['EDUCATIONAL_FEE'] = $deduct->net_amount;
                
                // }
                
            }
            
            if($get_emp_payroll_info->pf_status=="1"){
                $deductionTotal+=$get_emp_payroll_info->pf;
                $postD['pf_empcont'] = $get_emp_payroll_info->pf;
            }

           
            // if (!empty($postD)) {
                // DB::table('payrollcalcprojwise')->where('id', $lastInsertedId)->update($postD);
            // }

            //TAX

            // $taxslabDate = DB::table('ums_taxslab')->select('*')->where('status', 'ACTIVE')->first();


            $joining_date = $emp->initial_joining_date;
            $current_month = Carbon::now('Asia/Karachi')->subMonths(1);
            //$year_start_month = Carbon::now('Asia/Karachi')->month(7);
            //$year_end_month = Carbon::now('Asia/Karachi')->addMonths(11);
            // $year_start_month = date('Y-m-d', strtotime($taxslabDate->from_date));
            // $year_end_month = date('Y-m-d', strtotime($taxslabDate->to_date));

            // $monthDifference = $current_month->diffInMonths($year_end_month);


            //dd($current_month,$year_start_month,$year_end_month,$monthDifference);

            //$waqar = $row->gross_salary + $row->total_constant_allowances + $row->visiting + $row->examination + $row->house_officers + $row->fcps + $row->trainee + $row->daily_wages + $row->overtime + $row->transport_allowance + $row->all_supp + $row->increment_arrears + $row->gratuity + $row->leave_encashment + $row->other_allowances;

            $waqar = $get_emp_payroll_info->gross_salary;

//dd($row->gross_salary, $ded_tot_final, $deductionTotal, $waqar);
            if($row->att_exemption == 'N'){
                //$dedAmount = $row->gross_salary - $ded_tot_final - $deductionTotal;
                $dedAmount = $waqar - $ded_tot_final - $deductionTotal;
            } elseif($row->att_exemption == 'Y'){
                //$dedAmount = $row->gross_salary - $deductionTotal;
                $dedAmount = $waqar - $deductionTotal;
            }

            /*DB::enableQueryLog();
            $advanceSalary = DB::select("SELECT *
                            FROM ums_pfbal
                            WHERE sdate <= '".$lastDay."'
                            AND edate >= '".$firstDay."'
                            AND emp_code = '".$row->emp_id."'
                            AND type = 'S' ");
            dd(DB::getQueryLog());

           if(!empty($advanceSalary)){
               $advSalary = $advanceSalary[0]->inst;
           } else {
               $advSalary = 0;
           }

           dd($advanceSalary, $advanceSalary[0]->inst);*/


            $otherRemu = DB::select("select * from supp_sal where emp_code = '".$row->emp_id."' ");


            $remuTotal = 0;
            foreach ($otherRemu as $ort) {
                $remuTotal += $ort->supamt;
            }

            $postD['total_otremun_allow'] = $remuTotal;
            $postD['total_grossincluding_ot'] = $remuTotal+$get_emp_payroll_info->gross_salary;
            /* Other Remu */
            $postRemu = [];
            foreach ($otherRemu as $or) {

                $orHead = $or->type;

                if($orHead == "VISITING" && $or->emp_code == $row->emp_id){

                    $postRemu['VISITING'] = $or->supamt;

                }

                if($orHead == "EXAMINATION" && $or->emp_code == $row->emp_id){

                    $postRemu['EXAMINATION'] = $or->supamt;

                }

                if($orHead == "HOUSE_OFFICERS" && $or->emp_code == $row->emp_id){

                    $postRemu['HOUSE_OFFICERS'] = $or->supamt;

                }

                if($orHead == "FCPS" && $or->emp_code == $row->emp_id){

                    $postRemu['FCPS'] = $or->supamt;

                }

                if($orHead == "TRAINEE" && $or->emp_code == $row->emp_id){

                    $postRemu['TRAINEE'] = $or->supamt;

                }

                if($orHead == "DAILY_WAGES" && $or->emp_code == $row->emp_id){

                    $postRemu['DAILY_WAGES'] = $or->supamt;

                }

                if($orHead == "OVERTIME" && $or->emp_code == $row->emp_id){

                    $postRemu['OVERTIME'] = $or->supamt;

                }

                if($orHead == "INCREMENT_ARREARS" && $or->emp_code == $row->emp_id){

                    $postRemu['INCREMENT_ARREARS'] = $or->supamt;

                }

                if($orHead == "OTHER_ALLOWANCES" && $or->emp_code == $row->emp_id){

                    $postRemu['OTHER_ALLOWANCES'] = $or->supamt;

                }

                if($orHead == "TRANSPORT_ALLOWANCE" && $or->emp_code == $row->emp_id){

                    $postRemu['TRANSPORT_ALLOWANCE'] = $or->supamt;

                }

                if($orHead == "ALL_SUPP" && $or->emp_code == $row->emp_id){

                    $postRemu['ALL_SUPP'] = $or->supamt;

                }

                /* Following columns are not availabe in table */
                if($orHead == "gratuity" && $or->emp_code == $row->emp_id){

                    $postRemu['GRATUITY'] = $or->supamt;

                }

                if($orHead == "leave_encashment" && $or->emp_code == $row->emp_id){

                    $postRemu['LEAVE_ENCASHMENT'] = $or->supamt;

                }

            }

            // if (!empty($postRemu)) {
            //     DB::table('payrollcalcprojwise')->where('id', $lastInsertedId)->update($postRemu);
            // }
            /* Other Remu */


            //$taxAbleSalary = $dedAmount*$monthDifference;
            // $taxAbleSalary = $waqar*12;
            // //$taxAbleSalary_forSalarySlab = $taxAbleSalary + $remuTotal;
            // $taxAbleSalary_forSalarySlab = $taxAbleSalary + $remuTotal;


            // $taxslab = DB::select("SELECT *
            //                 FROM ums_taxslab
            //                 WHERE $taxAbleSalary_forSalarySlab BETWEEN FROM_AMOUNT AND TO_AMOUNT
            //                 AND status = 'ACTIVE'");


            // if(!empty($taxslab)){
            //     $yearStartHistory = date('Y-m-d', strtotime($taxslab[0]->from_date));
            //     $yearEndHistory = date('Y-m-d', strtotime($taxslab[0]->to_date));

            //     $sal_history = DB::select("SELECT SUM(ded_itax) as tax_already_paid
            //                 FROM new_wal_history
            //                 WHERE payroll_date BETWEEN '" . $yearStartHistory . "' AND '" . $yearEndHistory . "'
            //                 AND emp_code = '".$row->emp_id."' ");

            // }


//             if (!empty($taxslab) && isset($taxslab[0])) {
//                 //$postTAX['TAXABLE_SALARY'] = $taxAbleSalary;
//                 $postTAX['TAXABLE_SALARY'] = $taxAbleSalary - ($taxslab[0]->from_amount - 1);
//                 $postTAX['TAX_RATE'] = $taxslab[0]->tax_rate;

//                 //$yearlyAmount = $taxslab[0]->exceeding_amount / 100 * $postTAX['TAX_RATE'] ;
//                 $yearlyAmount = $postTAX['TAXABLE_SALARY'] / 100 * $postTAX['TAX_RATE'];


//                 $postTAX['YEARLY_TAX'] = $yearlyAmount + $taxslab[0]->fixed_tax;
//                 //$postTAX['YEARLY_TAX'] = $taxslab[0]->exceeding_amount/100*$postTAX['TAX_RATE'];


//                 if($row->rebate == 1){
//                     $postTAX['TAX_REBATE_AMOUNT'] = $postTAX['YEARLY_TAX']/100*$taxslab[0]->tax_rebate;
//                     $postTAX['CUMULATIVE_TAX_DED'] = $postTAX['YEARLY_TAX'] - $postTAX['TAX_REBATE_AMOUNT'];
//                 } else {
//                     $postTAX['TAX_REBATE_AMOUNT'] = 0;
//                     $postTAX['CUMULATIVE_TAX_DED'] = $postTAX['YEARLY_TAX'];
//                 }

//                 if(isset($row->tax_credit)){
//                     $postTAX['TAX_CREDIT_AMOUNT'] = $postTAX['YEARLY_TAX']/100*$taxslab[0]->tax_creadit;
//                     $postTAX['CUMULATIVE_TAX_DED'] = $postTAX['CUMULATIVE_TAX_DED'] - $postTAX['TAX_CREDIT_AMOUNT'];

//                 } else {
//                     $postTAX['TAX_CREDIT_AMOUNT'] = 0;
//                     $postTAX['CUMULATIVE_TAX_DED'] = $postTAX['CUMULATIVE_TAX_DED'];
//                 }

//                 if(!empty($taxslab)) {
//                     $lessTaxPaid = $postTAX['CUMULATIVE_TAX_DED'] - $sal_history[0]->tax_already_paid;
//                 } else {
//                     $lessTaxPaid = $postTAX['CUMULATIVE_TAX_DED'];
//                 }
// //dd($lessTaxPaid);
//                 //$postTAX['CUMULATIVE_TAX_DED'] = $postTAX['YEARLY_TAX'] - $postTAX['TAX_CREDIT_AMOUNT'] - $postTAX['TAX_REBATE_AMOUNT'];
//                 //$postTAX['MONTHLY_TAX'] = $postTAX['CUMULATIVE_TAX_DED']/$monthDifference;
//                 $postTAX['MONTHLY_TAX'] = $lessTaxPaid/$monthDifference;
// //dd($sal_history[0]->tax_already_paid);
//             } else {
//                 // Handle case where no tax slab is found
//                 $postTAX['TAXABLE_SALARY'] = $taxAbleSalary;
//                 $postTAX['TAX_RATE'] = 0;
//                 $postTAX['YEARLY_TAX'] = 0;
//             }



            /*if($joining_date <= $year_start_month){
                dd('wait');
                $taxAbleSalary = $dedAmount*12;
                $taxAbleSalary_forSalarySlab = $taxAbleSalary + $remuTotal;

                //dd($taxAbleSalary, $dedAmount, $remuTotal);

                $taxslab = DB::select("SELECT *
                            FROM ums_taxslab
                            WHERE $taxAbleSalary_forSalarySlab BETWEEN FROM_AMOUNT AND TO_AMOUNT
                            AND status = 'ACTIVE'");

                if(!empty($taxslab)){
                    $yearStartHistory = date('d-M-y', strtotime($taxslab[0]->from_date));
                    $yearEndHistory = date('d-M-y', strtotime($taxslab[0]->to_date));

                    $sal_history = DB::select("SELECT SUM(ded_itax) as tax_already_paid
                            FROM new_wal_history
                            WHERE payroll_date BETWEEN '" . $yearStartHistory . "' AND '" . $yearEndHistory . "'");
                }


                if (!empty($taxslab) && isset($taxslab[0])) {
                    //$postTAX['TAXABLE_SALARY'] = $taxAbleSalary;
                    $postTAX['TAXABLE_SALARY'] = $taxAbleSalary - $taxslab[0]->from_amount - 1;
                    $postTAX['TAX_RATE'] = $taxslab[0]->tax_rate;

                    //$yearlyAmount = $taxslab[0]->exceeding_amount / 100 * $postTAX['TAX_RATE'];
                    $yearlyAmount = $postTAX['TAXABLE_SALARY'] / 100 * $postTAX['TAX_RATE'];

                    $postTAX['YEARLY_TAX'] = $yearlyAmount + $taxslab[0]->fixed_tax;
                    //$postTAX['YEARLY_TAX'] = $taxslab[0]->exceeding_amount/100*$postTAX['TAX_RATE'];


                    if($row->rebate == 1){
                        $postTAX['TAX_REBATE_AMOUNT'] = $postTAX['YEARLY_TAX']/100*$taxslab[0]->tax_rebate;
                        $postTAX['CUMULATIVE_TAX_DED'] = $postTAX['YEARLY_TAX'] - $postTAX['TAX_REBATE_AMOUNT'];
                    } else {
                        $postTAX['TAX_REBATE_AMOUNT'] = 0;
                        $postTAX['CUMULATIVE_TAX_DED'] = $postTAX['YEARLY_TAX'];
                    }

                    if(isset($row->tax_credit)){
                        $postTAX['TAX_CREDIT_AMOUNT'] = $postTAX['YEARLY_TAX']/100*$taxslab[0]->tax_creadit;
                        $postTAX['CUMULATIVE_TAX_DED'] = $postTAX['CUMULATIVE_TAX_DED'] - $postTAX['TAX_CREDIT_AMOUNT'];
                    } else {
                        $postTAX['TAX_CREDIT_AMOUNT'] = 0;
                        $postTAX['CUMULATIVE_TAX_DED'] = $postTAX['CUMULATIVE_TAX_DED'];
                    }

                    //$postTAX['CUMULATIVE_TAX_DED'] = $postTAX['YEARLY_TAX'] - $postTAX['TAX_CREDIT_AMOUNT'] - $postTAX['TAX_REBATE_AMOUNT'];
                    $postTAX['MONTHLY_TAX'] = $postTAX['CUMULATIVE_TAX_DED']/12;
                } else {
                    // Handle case where no tax slab is found
                    $postTAX['TAXABLE_SALARY'] = $taxAbleSalary;
                    $postTAX['TAX_RATE'] = 0;
                    $postTAX['YEARLY_TAX'] = 0;
                }

            } else {
                dd('waqar');
                $taxAbleSalary = $dedAmount*$monthDifference;
                $taxAbleSalary_forSalarySlab = $taxAbleSalary + $remuTotal;

                $taxslab = DB::select("SELECT *
                            FROM ums_taxslab
                            WHERE $taxAbleSalary_forSalarySlab BETWEEN FROM_AMOUNT AND TO_AMOUNT
                            AND status = 'ACTIVE'");

                if(!empty($taxslab)){
                    $yearStartHistory = date('d-M-y', strtotime($taxslab[0]->from_date));
                    $yearEndHistory = date('d-M-y', strtotime($taxslab[0]->to_date));

                    $sal_history = DB::select("SELECT SUM(ded_itax) as tax_already_paid
                            FROM new_wal_history
                            WHERE payroll_date BETWEEN '" . $yearStartHistory . "' AND '" . $yearEndHistory . "'");
                }


                if (!empty($taxslab) && isset($taxslab[0])) {
                    //$postTAX['TAXABLE_SALARY'] = $taxAbleSalary;
                    $postTAX['TAXABLE_SALARY'] = $taxAbleSalary - $taxslab[0]->from_amount - 1;
                    $postTAX['TAX_RATE'] = $taxslab[0]->tax_rate;

                    //$yearlyAmount = $taxslab[0]->exceeding_amount / 100 * $postTAX['TAX_RATE'] ;
                    $yearlyAmount = $postTAX['TAXABLE_SALARY'] / 100 * $postTAX['TAX_RATE'];

                    $postTAX['YEARLY_TAX'] = $yearlyAmount + $taxslab[0]->fixed_tax;
                    //$postTAX['YEARLY_TAX'] = $taxslab[0]->exceeding_amount/100*$postTAX['TAX_RATE'];


                    if($row->rebate == 1){
                        $postTAX['TAX_REBATE_AMOUNT'] = $postTAX['YEARLY_TAX']/100*$taxslab[0]->tax_rebate;
                        $postTAX['CUMULATIVE_TAX_DED'] = $postTAX['YEARLY_TAX'] - $postTAX['TAX_REBATE_AMOUNT'];
                    } else {
                        $postTAX['TAX_REBATE_AMOUNT'] = 0;
                        $postTAX['CUMULATIVE_TAX_DED'] = $postTAX['YEARLY_TAX'];
                    }

                    if(isset($row->tax_credit)){
                        $postTAX['TAX_CREDIT_AMOUNT'] = $postTAX['YEARLY_TAX']/100*$taxslab[0]->tax_creadit;
                        $postTAX['CUMULATIVE_TAX_DED'] = $postTAX['CUMULATIVE_TAX_DED'] - $postTAX['TAX_CREDIT_AMOUNT'];

                    } else {
                        $postTAX['TAX_CREDIT_AMOUNT'] = 0;
                        $postTAX['CUMULATIVE_TAX_DED'] = $postTAX['CUMULATIVE_TAX_DED'];
                    }

                    if(!empty($taxslab)) {
                        $lessTaxPaid = $postTAX['CUMULATIVE_TAX_DED'];
                    } else {
                        $lessTaxPaid = $postTAX['CUMULATIVE_TAX_DED'] - $sal_history->tax_already_paid;
                    }


                    //$postTAX['CUMULATIVE_TAX_DED'] = $postTAX['YEARLY_TAX'] - $postTAX['TAX_CREDIT_AMOUNT'] - $postTAX['TAX_REBATE_AMOUNT'];
                    //$postTAX['MONTHLY_TAX'] = $postTAX['CUMULATIVE_TAX_DED']/$monthDifference;
                    $postTAX['MONTHLY_TAX'] = $lessTaxPaid/$monthDifference;
                } else {
                    // Handle case where no tax slab is found
                    $postTAX['TAXABLE_SALARY'] = $taxAbleSalary;
                    $postTAX['TAX_RATE'] = 0;
                    $postTAX['YEARLY_TAX'] = 0;
                }


            }*/
            //TAX

            //$postTAX['DED_ITAX'] = $postTAX['MONTHLY_TAX'] + $deductionTotal;
            // $post['TOTAL_DEDUCTIONS'] = $deductionTotal+$get_emp_payroll_info->income_tax;
            
            //dd($postTAX['TAXABLE_SALARY'], $yearlyAmount, $postTAX['YEARLY_TAX'],$postTAX['CUMULATIVE_TAX_DED'], $lessTaxPaid, $sal_history[0]->tax_already_paid, $monthDifference, $postTAX['MONTHLY_TAX'], $postTAX['DED_ITAX'], $deductionTotal);
            
            
            $postTAX['DED_ITAX'] = $get_emp_payroll_info->income_tax;
            $postTAX['TOTAL_DEDUCTIONS'] = $deductionTotal+$get_emp_payroll_info->income_tax;
            $postTAX['NET_SALARY'] = $get_emp_payroll_info->gross_salary + $remuTotal - $deductionTotal;
            //- $advanceSalary[0]->inst

            // DB::table('payrollcalcprojwise')->where('id', $lastInsertedId)->update($postTAX);

            //Salary Breakup

            //DB::commit();

        }
            $msg = 'success';

        /*}catch (\Exception $e) {
            DB::rollBack();

            $msg = 'failed';

        }*/


        return $msg;

    }


    public function individualReport(Request $request)
    {
        $input = $request->all();

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $projects_list = DB::select("select project_id
                                                            from projects
                                                            where project_id in (select project_id from table(populate_projects('$emp_id')))
                                                            order by project_id");

        $project_array = [];
        foreach ($projects_list as $row) {
            $project_array[] =  $row->project_id;
        }

        $startdate = date('Y/m/d', strtotime('-0 days'));
        $prevous = date('Y-m', strtotime("-1 months", strtotime($startdate))) . '-21';
        if (date('d') > 20) {
            $prevous = date('Y-m', strtotime("-0 months", strtotime($startdate))) . '-21';
        }
        $current = date('Y/m/d');
        $search = $request->input('searchemp');
        $employee = Employee::where('emp_id', $search)->with('department', 'designation', 'project', 'faculty')->first();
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
        /*$employees = DB::table('employees as e')
            ->join('projects as p', 'p.project_id', '=', 'e.project_id')
            ->select('e.emp_id', 'e.emp_name', 'p.project_short_name', 'e.project_id')
            //            ->where('e.emp_status', '=', 'Active')
            ->whereIn('e.project_id', $project_array)
            ->get();*/

        $employees = DB::table('employees as e')
            ->join('projects as p', 'p.project_id', '=', 'e.project_id')
            ->join('faculties as f', 'f.faculty_id', '=', 'e.faculty_id')
            ->select('e.emp_id', 'e.emp_name', 'p.project_short_name', 'e.project_id')
            // Uncomment the line below if you want to filter active employees
            // ->where('e.emp_status', '=', 'Active')
            ->whereIn('e.project_id', $project_array)
            ->whereIn('e.project_id', function($query) use ($emp_id) {
                $query->select('project_id')
                    ->from(DB::raw("table(populate_projects('$emp_id'))"));
            })
            ->whereIn('e.faculty_id', function($query) use ($emp_id) {
                $query->select('faculty_id')
                    ->from(DB::raw("table(populate_faculties('$emp_id'))"));
            })
            ->get();


        return view("hr_reports.individual_report")->with(['employees' => $employees, 'employee' => $employee, 'e_status' => $e_status]);
    }


    public function individualTimeReport(Request $request)
    {
        $input = $request->all();

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $projects_list = DB::select("select project_id, project
                                                            from projects
                                                            where project_id in (select project_id from table(populate_projects('$emp_id')))
                                                            and enable_flag = 'Y'
                                                            order by project_id");

        $faculty = DB::select("select faculty,faculty_id
                                                       from faculties
                                                       where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                                       order by faculty_id");

        $departments = DB::select("select department_id, department_name
												from departments
												where department_id in (select department_id from  table(populate_departments('$emp_id')))
												order by department_id");


        $institute = DB::select("select institute_code from acc_institute");


        $project_array = [];
        foreach ($projects_list as $row) {
            $project_array[] =  $row->project_id;
        }

        $startdate = date('Y/m/d', strtotime('-0 days'));
        $prevous = date('Y-m', strtotime("-1 months", strtotime($startdate))) . '-21';
        if (date('d') > 20) {
            $prevous = date('Y-m', strtotime("-0 months", strtotime($startdate))) . '-21';
        }
        $current = date('Y/m/d');
        $search = $request->input('searchemp');
        $employee = Employee::where('emp_id', $search)->with('department', 'designation', 'project', 'faculty')->first();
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


        $employees = DB::table('employees as e')
            ->join('projects as p', 'p.project_id', '=', 'e.project_id')
            ->join('faculties as f', 'f.faculty_id', '=', 'e.faculty_id')
            ->select('e.emp_id', 'e.emp_name', 'p.project_short_name', 'e.project_id')
            // Uncomment the line below if you want to filter active employees
            // ->where('e.emp_status', '=', 'Active')
            ->whereIn('e.project_id', $project_array)
            ->whereIn('e.project_id', function($query) use ($emp_id) {
                $query->select('project_id')
                    ->from(DB::raw("table(populate_projects('$emp_id'))"));
            })
            ->whereIn('e.faculty_id', function($query) use ($emp_id) {
                $query->select('faculty_id')
                    ->from(DB::raw("table(populate_faculties('$emp_id'))"));
            })
            ->get();


        return view("hr_reports.individual_time_report")->with(['employees' => $employees, 'employee' => $employee,
            'e_status' => $e_status, 'project'=>$projects_list, 'faculty'=>$faculty, 'departments'=>$departments,
            'institute'=>$institute]);
    }


    public function individualAttendanceSearch(Request $request, $emp_id)
    {

        $input = $request->all();
        //dd($input);

        $start_date = date('d/m/Y', strtotime($input['start_date']));
        $end_date = date('d/m/Y', strtotime($input['end_date']));
        $userprofile = $request->session()->get('userinfo');
        //        $emp_id = $input['emp_id'];
        //GET EMPLOYEE CODE
        //$emp_id=$userprofile->emp_id;

        $leave_count = DB::table('employee_leaves_entitled')
            ->select('*')
            ->where('emp_id', '=', $emp_id)
            ->first();

        $user_profile = DB::select("select emp.emp_id,emp.project_id,emp.emp_name,emp.father_name,emp.appointment_date,emp.gross_salary,
            emp.account_no,emp.payment_mode,emp.grade,emp.house_phone_no,emp.office_phone_no,emp.cell_no,emp.nic,emp.machine_id,emp.permanent_address,
            emp.current_address,emp.dob,emp.gender,emp.religion,emp.marital_status,emp.emp_status,emp.admin_user,emp.probation_date,emp.nic_expiry_date,
            emp.institute,emp.initial_joining_date,emp.profile_status,emp.official_email,emp.personal_email,emp.payscale,emp.type,emp.category,emp.hod,
            emp.report_to,emp.confirmation_date,emp.vaccine,emp.grade,
            dept.department_name,desig.designation,emp2.emp_name hod,ap_nat.appointment_nature
            from employees emp,departments dept,emp_designation desig,employees emp2,appointment_nature ap_nat
            where
            dept.department_id=emp.department_id
            and desig.designation_id=emp.designation_id
            --and emp2.emp_id=emp.hod
            and emp.APPOINTMENT_NATURE_ID=ap_nat.APPOINTMENT_NATURE_ID
            and emp.emp_id='" . $emp_id . "'");


        /*$last_month_att = DB::select("select eas.emp_id,eas.attend_date,eas.time_in,eas.time_out,eas.current_time_in,eas.current_time_out,eas.extra_hrs,eas.short_hrs,eas.casual_leave,eas.earned_leave,eas.maternity_leave_wp,eas.hajj_leave,
        eas.study_leave_wp,eas.study_leave_wop,eas.leave_wop,eas.attendance_status,h.holiday_for
        from employee_attendance_status eas
        where
            eas.emp_id='" . $emp_id . "'
            and eas.attend_date between TO_DATE('" . $start_date . "','dd/mm/yyyy') and TO_DATE('" . $end_date . "','dd/mm/yyyy') ");*/


        $last_month_att = DB::table('employee_attendance_status as eas')
            ->leftJoin('holiday as h', 'eas.attend_date', '=', 'h.holiday_date') // Changed to leftJoin
            ->select(
                'eas.emp_id',
                'eas.attend_date',
                'eas.time_in',
                'eas.time_out',
                'eas.current_time_in',
                'eas.current_time_out',
                'eas.extra_hrs',
                'eas.short_hrs',
                'eas.casual_leave',
                'eas.earned_leave',
                'eas.maternity_leave_wp',
                'eas.hajj_leave',
                'eas.study_leave_wp',
                'eas.study_leave_wop',
                'eas.leave_wop',
                'eas.attendance_status',
                'h.holiday_for'
            )
            ->where('eas.emp_id', $emp_id)
            ->whereBetween('eas.attend_date', [DB::raw("TO_DATE('$start_date', 'dd/mm/yyyy')"), DB::raw("TO_DATE('$end_date', 'dd/mm/yyyy')")])
            ->orderBy('eas.attend_date','ASC')
            ->get();


        $present = DB::select(" select count(attendance_status) present  from employee_attendance_status Where
                                    emp_id ='" . $emp_id . "' and  attendance_status='Present' and
                                   attend_date between TO_DATE('" . $start_date . "','dd/mm/yyyy') and TO_DATE('" . $end_date . "','dd/mm/yyyy')");

        $cl = DB::select(" select count(attendance_status) CasualLeave  from employee_attendance_status Where
                                    emp_id ='" . $emp_id . "' and  attendance_status='Casual Leave' and
                                   Attend_Date between TO_DATE('" . $start_date . "','dd/mm/yyyy') and TO_DATE('" . $end_date . "','dd/mm/yyyy')");

        $el = DB::select(" select count(attendance_status) EarnedLeave  from employee_attendance_status Where
                                    emp_id ='" . $emp_id . "' and  attendance_status='Earned Leave' and
                                   Attend_Date between TO_DATE('" . $start_date . "','dd/mm/yyyy') and TO_DATE('" . $end_date . "','dd/mm/yyyy')");

        $hl = DB::select(" select count(attendance_status) HolidayLeave  from employee_attendance_status Where
                                    emp_id ='" . $emp_id . "' and  attendance_status='Holiday' and
                                   Attend_Date between TO_DATE('" . $start_date . "','dd/mm/yyyy') and TO_DATE('" . $end_date . "','dd/mm/yyyy')");

        $sl = DB::select(" select count(attendance_status) ShortLeave  from employee_attendance_status Where
                                    emp_id ='" . $emp_id . "' and  attendance_status='Short Leave' and
                                   Attend_Date between TO_DATE('" . $start_date . "','dd/mm/yyyy') and TO_DATE('" . $end_date . "','dd/mm/yyyy')");

        /*$absent = DB::select(" select count(attendance_status) absent  from employee_attendance_status Where
                                    emp_id ='".$emp_id."' and  attendance_status='Absent' and
                                   attend_date between TO_DATE('".$start_date."','dd/mm/yyyy') and TO_DATE('".$end_date."','dd/mm/yyyy')");*/


        $absent = DB::select(" select * from employee_attendance_status Where
                                    emp_id ='" . $emp_id . "' and
                                   attend_date between TO_DATE('" . $start_date . "','dd/mm/yyyy') and TO_DATE('" . $end_date . "','dd/mm/yyyy')");

        $absentDayss = 0;

        $absentCount = DB::select(" select count(attendance_status) absent  from employee_attendance_status Where
                                    emp_id ='" . $emp_id . "' and  attendance_status='Absent' and
                                   attend_date between TO_DATE('" . $start_date . "','dd/mm/yyyy') and TO_DATE('" . $end_date . "','dd/mm/yyyy')");


        foreach ($absent as $row) {

            if ($row->attendance_status == 'Holiday') {

                $prevDate = date('d/m/Y', strtotime("-1 day", strtotime($row->attend_date)));
                $preDateChk = DB::select("select emp_id,attend_date,attendance_status
        from employee_attendance_status
        where emp_id='" . $emp_id . "' and attend_date = TO_DATE('" . $prevDate . "','dd/mm/yyyy') ");

                $nextDate = date('d/m/Y', strtotime("+1 day", strtotime($row->attend_date)));
                $nextDateChk = DB::select("select emp_id,attend_date,attendance_status
        from employee_attendance_status
        where emp_id='" . $emp_id . "' and attend_date = TO_DATE('" . $nextDate . "','dd/mm/yyyy') ");

                $currentDate = date('Y-m-d', strtotime($row->attend_date));

                if (!empty($preDateChk)) {
                    if ($preDateChk[0]->attendance_status == 'Absent' && $nextDateChk[0]->attendance_status == 'Absent') {
                        //$absentDays = $absentCount[0]->absent + 1;
                        $absentDayss = 1;
                    }else{
                        $absentDayss = 0;
                    }
                }
                /*else {
                    $absentDayss = 0;
                }*/
            } else {
                //$absentDays = $absentCount[0]->absent;
                $absentDays = $absentCount[0]->absent + $absentDayss;
            }
        }
        //dd($prevDate, $currentDate, $nextDate, $preDateChk[0]->attendance_status, $nextDateChk[0]->attendance_status, $absentCount, $absentDays);
        //exit;

        if ($absentDayss == 0) {
            $hld = $hl[0]->holidayleave;
        } else {
            $hld = 0;
        }

        $days_off = DB::select(" select count(attendance_status) day_off  from employee_attendance_status Where
                                    emp_id ='" . $emp_id . "' and  attendance_status='Day Off' and
                                   attend_date between TO_DATE('" . $start_date . "','dd/mm/yyyy') and TO_DATE('" . $end_date . "','dd/mm/yyyy')");

        $current = date('Y/m/d');

        $current_year = date('Y');
        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Individual Employee Attendance');
        PDF::SetSubject('TCPDF Tutorial');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);


        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print



        $userutl = public_path("/assets/images/payslip-logo.jpg");



        //$userutl="payslip-logo.jpg";
        PDF::Image($userutl, 48, 0, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
        PDF::SetXY(0, 0);
        // PDF::writeHTML('<img src="'.$userutl.'"  width="30px" height="30px">', true, false, false, false, '');
        //
        //        $image_file = 'images/Footerimage.jpg';



        PDF::SetFont('times', '', 18);
        PDF::Text(67, 3, "HAMDARD UNIVERSITY");

        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('times', '', 15);
        PDF::Text(76, 10, "In Pursuit of Excellence");


        PDF::SetFont('times', '', 13);
        PDF::line(70, 24, 130, 24);
        PDF::Text(70, 18, "Individual Employee Attendance");

        PDF::SetFont('times', '', 10);
        PDF::line(62, 30, 138, 30);
        PDF::Text(62, 26, "From Date: " . date('d M Y', strtotime($input['start_date'])) . "    To    Date: " . date('d M Y', strtotime($input['end_date'])) . " ");




        $style1 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(5, 38, 194, 38, $style1);

        $style2 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(5, 44, 194, 44, $style2);

        $style3 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(5, 50, 205, 50, $style3);

        $style4 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(33, 32, 33, 57, $style4);

        $style5 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(125, 44, 125, 57, $style5);

        $style6 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(140, 44, 140, 57, $style6);

        $style7 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(175, 44, 175, 57, $style7);

        $workhr = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(194, 32, 194, 57, $workhr);


        $style7 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(165, 32, 165, 57, $style7);

        PDF::SetFont('times', 'B', 10);
        PDF::Text(5, 33, "ID                              " .  $user_profile[0]->emp_id . " ");

        PDF::SetFont('times', 'B', 10);
        PDF::Text(5, 39, "Name:                        " .  $user_profile[0]->emp_name . " ");

        PDF::SetFont('times', 'B', 10);
        PDF::Text(5, 45, "Designation:              " .  $user_profile[0]->designation . " ");

        PDF::SetFont('times', 'B', 10);
        PDF::Text(5, 51, "Department:             " .  $user_profile[0]->department_name . " ");


        /*PDF::SetFont('times','B', 10);
        PDF::Text(125, 45, "D.O.A");

        PDF::SetFont('times','B', 10);
        PDF::Text(142, 45, " ". date('d M Y',strtotime( $user_profile[0]->initial_joining_date))." ");*/

        PDF::SetFont('times', 'B', 10);
        PDF::Text(125, 51, "Status");

        PDF::SetFont('times', 'B', 10);
        PDF::Text(142, 51, " " . $user_profile[0]->emp_status . " ");

        PDF::SetFont('times', 'B', 10);
        PDF::Text(164, 33, " " . $user_profile[0]->appointment_nature . " ");

        PDF::SetFont('times', 'B', 10);
        PDF::Text(165, 39, "Grade:  " . $user_profile[0]->grade);

        PDF::SetFont('times', 'B', 10);

        /*PDF::Text(167, 45, "CL          ".$leave_count->casual_leave);


        PDF::SetFont('times','B', 10);


        PDF::Text(167, 51, "EL          ".$leave_count->earned_leave);*/

        PDF::Text(188, 51, "          8 ");

        PDF::SetFont('times', 'B', 10);
        PDF::Text(194, 40, "Work");
        PDF::SetFont('times', 'B', 10);
        PDF::Text(194, 45, "Hour");

        PDF::SetLineStyle(array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0)));
        PDF::RoundedRect(5, 32, 200, 25, 0, '1111', '');

        PDF::SetFont('times', '', 9);
        $tbl = '
                <table cellspacing="0" cellpadding="3" border="1">
                        <tr>
                        <th width="30px"  align="center"><strong>S.No</strong></th>
                        <th width="70px"  align="center"><strong>Date</strong></th>
                        <th width="60px"  align="center"><strong>Day</strong></th>
                        <th width="70px"  align="center"><strong>Roster Time</strong></th>
                        <th width="50px"  align="center"><strong>Time In</strong></th>
                        <th width="50px"  align="center"><strong>Time Out</strong></th>
                         <th width="50px"  align="center"><strong>Work Hr</strong></th>
                         <th width="50px"  align="center"><strong>Extra Hr</strong></th>
                         <th width="50px"  align="center"><strong>Short Hr</strong></th>
                         <th width="130px"  align="center"><strong>Holiday</strong></th>
                        <th width="100px"  align="center"><strong>Status</strong></th>
                        </tr>';
        $totalw = 0;
        $totalHrs = 0;
        $totalShtHrs = 0;
        //$absentDays=0;
        foreach ($last_month_att as $key => $val) {
            $tbl .= '<tr  style="text-align: left;">';
            $tbl .= '<td align="center">' . ++$key . '</td>';
            $tbl .= '<td align="center">' . date('d M Y', strtotime($val->attend_date)) . '</td>';
            $tbl .= '<td align="center">' . htmlspecialchars_decode(date('l', strtotime($val->attend_date))) . '</td>';
            $tbl .= '<td align="center">' . $val->time_in . '-' . $val->time_out . '</td>';
            $tbl .= ' <td align="center">' . $val->current_time_in . '</td>';
            $tbl .= ' <td align="center">' . $val->current_time_out . '</td>';

            if ($val->current_time_out == null) {
                $result = '-';
            } else {

                $otdate = date('d-m-Y', strtotime($val->attend_date)) . ' ' . $val->current_time_out;
                $itdate = date('d-m-Y', strtotime($val->attend_date)) . ' ' . $val->current_time_in;

                $secondsw = strtotime($otdate) - strtotime($itdate);
                $hoursw = floor($secondsw / 3600);
                $minsw = floor($secondsw / 60 % 60);
                // $secs = floor($seconds % 60);
                $result = sprintf('%02d:%02d', $hoursw, $minsw);
                $totalw += $secondsw;
            }

            $totalHrs += $val->extra_hrs;
            $totalShtHrs += $val->short_hrs;

            $tbl .= ' <td align="center">' . $result . '</td>';
            $tbl .= ' <td align="center">' . $val->extra_hrs . '</td>';
            $tbl .= ' <td align="center">' . $val->short_hrs . '</td>';

            if ($val->attendance_status == 'Holiday') {
                $tbl .= ' <td align="center">' . ucfirst(strtolower($val->holiday_for)) . '</td>';
            } else {
                $tbl .= ' <td align="center"></td>';
            }


            //$tbl .= '<td align="center">'.$val->attendance_status.'</td>';

            if ($val->attendance_status == 'Holiday') {

                $prevDate = date('Y-m-d', strtotime("-1 day", strtotime($val->attend_date)));
                $preDateChk = DB::table('employee_attendance_status')
                    ->select('emp_id', 'attend_date', 'attendance_status')
                    ->where('emp_id', $emp_id)
                    ->where('attend_date', $prevDate)
                    ->first();

                $nextDate = date('Y-m-d', strtotime("+1 day", strtotime($val->attend_date)));
                $nextDateChk = DB::table('employee_attendance_status')
                    ->select('emp_id', 'attend_date', 'attendance_status')
                    ->where('emp_id', $emp_id)
                    ->where('attend_date', $nextDate)
                    ->first();

                $currentDate = date('Y-m-d', strtotime($val->attend_date));

                if (!empty($preDateChk)) {
                    if ($preDateChk->attendance_status == 'Absent' && $nextDateChk->attendance_status == 'Absent') {
                        $tbl .= '<td align="center">Absent</td>';
                    } else {
                        $tbl .= '<td align="center">' . $val->attendance_status . '</td>';
                    }
                }
            } else {
                $tbl .= '<td align="center">' . $val->attendance_status . '</td>';
            }

            $tbl .= '</tr>';
        }

        $total_wr_hr = sprintf(
            '%02d:%02d',
            floor($totalw / 3600),
            floor($totalw / 60 % 60)
        );

        $tbl .= '<tr>';
        $tbl .= '<td align="center"></td>';
        $tbl .= '<td align="center"><strong>Days Off</strong></td>';
        $tbl .= '<td align="center"><strong>' . $days_off[0]->day_off . '</strong></td>';
        $tbl .= '<td align="center"><strong></strong></td>';
        $tbl .= '<td align="center"><strong></strong></td>';
        $tbl .= '<td align="center"><strong>T.Work Hr</strong></td>';
        $tbl .= '<td align="center"><strong>' . $total_wr_hr . '</strong></td>';
        $tbl .= '<td align="center"><strong>' . $totalHrs . '</strong></td>';
        $tbl .= '<td align="center"><strong>' . $totalShtHrs . '</strong></td>';
        $tbl .= '<td align="center"><strong></strong></td>';
        $tbl .= '<td align="center"><strong></strong></td>';

        $tbl .= '</tr>';
        $tbl .= '<tr>';
        $tbl .= '<td align="center"></td>';
        $tbl .= '<td align="center"><strong>CL</strong></td>';
        $tbl .= '<td align="center"><strong>' . $cl[0]->casualleave . '</strong></td>';
        $tbl .= '<td align="center"><strong>EL</strong></td>';
        $tbl .= '<td align="center"><strong>' . $el[0]->earnedleave . '</strong></td>';
        $tbl .= '<td align="center"><strong>SL</strong></td>';
        $tbl .= '<td align="center"><strong>' . $sl[0]->shortleave . '</strong></td>';
        $tbl .= '<td align="center"><strong></strong></td>';
        $tbl .= '<td align="center"><strong>Absent</strong></td>';
        //$tbl .= '<td align="center"><strong>'.$absent[0]->absent.'</strong></td>';
        $tbl .= '<td align="center"><strong>' . $absentDays . '</strong></td>';
        $tbl .= '<td align="center"><strong></strong></td>';

        $tbl .= '</tr>';


        $tbl .= '<tr>';
        $tbl .= '<td align="center"></td>';
        $tbl .= '<td align="center"><strong>Present Days</strong></td>';
        $tbl .= '<td align="center"><strong>' . $present[0]->present . '</strong></td>';
        $tbl .= '<td align="center"><strong></strong></td>';
        $tbl .= '<td align="center"><strong></strong></td>';
        $tbl .= '<td align="center"><strong></strong></td>';
        $tbl .= '<td align="center"><strong></strong></td>';
        $tbl .= '<td align="center"><strong></strong></td>';
        $tbl .= '<td align="center"><strong>Holidays</strong></td>';
        $tbl .= '<td align="center"><strong>' . $hld . '</strong></td>';
        $tbl .= '<td align="center"><strong></strong></td>';

        $tbl .= '</tr>';



        $tbl .= '</table>';


        PDF::SetXY(5, 60);
        PDF::writeHTML($tbl, true, false, false, false, '');


        PDF::Output('PH-' . $user_profile[0]->emp_id . '.pdf', 'I');
    }


    public function individualAttendanceTimeSearch(Request $request)
    {
        $input = $request->all();

        $start_date = date('d/m/Y', strtotime($input['start_date']));
        $end_date = date('d/m/Y', strtotime($input['end_date']));
        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $projects_list = DB::select("select project_id, project
                                                            from projects
                                                            where project_id in (select project_id from table(populate_projects('$emp_id')))
                                                            and enable_flag = 'Y'
                                                            order by project_id");

        $faculty_list = DB::select("select faculty,faculty_id
                                                       from faculties
                                                       where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                                       order by faculty_id");

        $department_list = DB::select("select department_id, department_name
												from departments
												where department_id in (select department_id from  table(populate_departments('$emp_id')))
												order by department_id");


        $institute_list = DB::select("select institute_code from acc_institute");


        $project = $input['project'];
        $faculty = $input['faculty'];
        $institute = $input['institute'];
        $department = $input['department'];


        /*$attendanceData = DB::select("
            SELECT
                ea.EMP_ID,
                e.EMP_NAME,
                ea.ATTEND_DATE,
                ea.CURRENT_TIME_IN,
                ea.CURRENT_TIME_OUT
            FROM
                employees_attendance ea
            JOIN
                employees e ON ea.EMP_ID = e.EMP_ID
            WHERE
                ea.ATTEND_DATE BETWEEN TO_DATE('$start_date', 'dd/mm/yyyy') AND TO_DATE('$end_date', 'dd/mm/yyyy')
            AND e.emp_status = 'Active'
            AND e.project_id = '$project'
            AND e.faculty_id = '$faculty'
            AND e.ums_institute = '$institute'
            AND e.department_id = '$department'
            ORDER BY
                ea.EMP_ID,
                ea.ATTEND_DATE
        ");*/


        $attendanceData = DB::select("
            SELECT
                ea.EMP_ID,
                e.EMP_NAME,
                ea.ATTEND_DATE,
                ea.CURRENT_TIME_IN,
                ea.CURRENT_TIME_OUT
            FROM
                employees_attendance ea
            JOIN
                employees e ON ea.EMP_ID = e.EMP_ID
            WHERE
                ea.ATTEND_DATE BETWEEN TO_DATE(:start_date, 'dd/mm/yyyy') AND TO_DATE(:end_date, 'dd/mm/yyyy')
            AND e.emp_status = 'Active'
            AND (e.project_id = :project OR :project IS NULL)
            AND (e.faculty_id = :faculty OR :faculty IS NULL)
            AND (e.ums_institute = :institute OR :institute IS NULL)
            AND (e.department_id = :department OR :department IS NULL)
            ORDER BY
                ea.EMP_ID,
                ea.ATTEND_DATE
        ", [
            'start_date' => $start_date,
            'end_date' => $end_date,
            'project' => $project,
            'faculty' => $faculty,
            'institute' => $institute,
            'department' => $department
        ]);

        $formattedData = [];
        foreach ($attendanceData as $record) {
            $empId = $record->emp_id;
            $empName = $record->emp_name;
            $attendDate = $record->attend_date;
            $inTime = $record->current_time_in;
            $outTime = $record->current_time_out;

            if (!isset($formattedData[$empId])) {
                $formattedData[$empId] = [
                    'name' => $empName,
                    'dates' => []
                ];
            }

            $formattedData[$empId]['dates'][$attendDate] = [
                'in_time' => $inTime,
                'out_time' => $outTime
            ];
        }

        $dates = [];
        $query2 = DB::select("SELECT
                                    ea.EMP_ID,
                                    e.EMP_NAME,
                                    ea.ATTEND_DATE,
                                    ea.CURRENT_TIME_IN,
                                    ea.CURRENT_TIME_OUT
                                FROM
                                    employees_attendance ea
                                JOIN
                                    employees e ON ea.EMP_ID = e.EMP_ID
                                WHERE
                                    ea.ATTEND_DATE BETWEEN TO_DATE('$start_date', 'dd/mm/yyyy') AND TO_DATE('$end_date', 'dd/mm/yyyy')
                                AND e.emp_status = 'Active'
                                AND e.emp_id = '1005306'
                                ORDER BY
                                    ea.EMP_ID,
                                    ea.ATTEND_DATE");

        foreach ($query2 as $row){
           $dates []= $row->attend_date;
        }


        return view("hr_reports.time_report2")->with(['attendanceData' => $formattedData, 'header'=>$query2, 'dates'=>$dates,
            'project'=>$projects_list, 'faculty'=>$faculty_list, 'departments'=>$department_list, 'institute'=>$institute_list]);
    }


    public function individualLeaves(Request $request)
    {

        $leaveBalance = '';
        $leaveDetail = '';
        $input = '';
        $otherLeaves = '';
        $leaveHistory = '';
        $leaveHistory_array = [];

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $projects_list = DB::select("select project_id
                                        from projects
                                        where project_id in (select project_id from table(populate_projects('$emp_id')))
                                        order by project_id");
        $project_array = [];
        foreach ($projects_list as $row) {
            $project_array[] =  $row->project_id;
        }

        /*$employees = DB::table('employees')
            ->select('emp_id','emp_name')
            ->where('emp_status','=', 'Active')
            ->get();*/
        $employees = DB::table('employees as e')
            ->join('projects as p', 'p.project_id', '=', 'e.project_id')
            ->select('e.emp_id', 'e.emp_name', 'p.project_short_name', 'e.project_id')
            ->where('e.emp_status', '=', 'Active')
            ->whereIn('e.project_id', $project_array)
            ->get();

        $employee = Employee::where('emp_id', $request->emp_id)->with('department', 'designation', 'project', 'faculty')->first();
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

        if ($request->input('individualLeave') == 'individualLeave') {
            $input = $request->all();

            $emp = DB::table('employees')
                ->select('emp_id')
                ->where('emp_id', '=', $input['emp_id'])
                ->where('emp_status', '=', 'Active')
                ->first();

            $leaveBalance = DB::table('employee_leaves_entitled')
                ->select('casual_leave', 'earned_leave')
                ->where('emp_id', '=', $emp->emp_id)
                ->first();

            $leaveDetail = DB::select("select extract(year from leave_from_date) as yr,
                                             sum(casual_leave) as casual, sum(earned_leave) as earned
                                            from employee_leaves_availed
                                            where emp_id = '" . $emp->emp_id . "'
                                            group by extract(year from leave_from_date)
                                            order by yr desc");

            //DB::enableQueryLog();
            /*$otherLeaves = DB::select("select leave_from_date, leave_to_date,
                                             MATERNITY_LEAVE_WP, MATERNITY_LEAVE_WOP,
                                             STUDY_LEAVE_WP, STUDY_LEAVE_WOP, HAJJ_LEAVE,
                                             LEAVE_WITHOUT_PAY, LEAVE_ENCASHMENT, SABBATICAL_LEAVE,
                                             IDDAT_LEAVE
                                            from employee_leaves_availed
                                            where emp_id = '".$emp->emp_id."'
                                            and casual_leave is null
                                            and earned_leave is null
                                            and extract(year from leave_from_date) = to_char(sysdate, 'YYYY')");*/

            $otherLeaves = DB::select("select leave_from_date, leave_to_date,
                                             MATERNITY_LEAVE_WP, MATERNITY_LEAVE_WOP,
                                             STUDY_LEAVE_WP, STUDY_LEAVE_WOP, HAJJ_LEAVE,
                                             LEAVE_WITHOUT_PAY, LEAVE_ENCASHMENT, SABBATICAL_LEAVE,
                                             IDDAT_LEAVE
                                            from employee_leaves_availed
                                            where emp_id = '" . $emp->emp_id . "'
                                            and casual_leave is null
                                            and earned_leave is null ");
            //dd(DB::getQueryLog());
            //dd($otherLeaves);

            $leaveHistory = DB::select("select extract(year from leave_from_date) as yr,LEAVE_FROM_DATE,LEAVE_TO_DATE,CASUAL_LEAVE_ENTITLED,EARNED_LEAVE_ENTITLED,
                                                CASUAL_LEAVE_AVAILED,EARNED_LEAVE_AVAILED,LEAVE_ADJUSTMENT
                                              from employee_leaves_detail_history1
                                              where emp_id = '" . $emp->emp_id . "'
                                              order by LEAVE_FROM_DATE desc");

            foreach ($leaveHistory as $key => $value) {
                $leaveHistory_array[$value->yr][]   = $value;
            }

            return view("hr_reports.individual_leave")
                ->with([
                    'employees' => $employees, 'leaveBalance' => $leaveBalance, 'input' => $input, 'leaveDetail' => $leaveDetail,
                    'otherLeaves' => $otherLeaves, 'leaveHistory' => $leaveHistory_array, 'emp_id' => $emp->emp_id, 'employee' => $employee, 'e_status' => $e_status
                ]);
        }

        return view("hr_reports.individual_leave")->with([
            'employees' => $employees, 'leaveBalance' => $leaveBalance, 'input' => $input, 'leaveDetail' => $leaveDetail,
            'otherLeaves' => $otherLeaves, 'leaveHistory' => $leaveHistory_array, 'employee' => $employee, 'e_status' => $e_status
        ]);
    }



    public function individualLeavesDetail(Request $request)
    {

        $emp_id = $request->id;
        $year = $request->year;

        $startDate = $year . '-01-01';
        $endDate = $year . '-12-31';

        //DB::connection()->enableQueryLog();
        $emp_leaves = DB::table('employee_leaves_availed')
            ->select('*')
            ->where('emp_id', $emp_id)
            ->whereBetween('leave_from_date', [$startDate, $endDate])
            ->orderBy('leave_from_date')
            ->get();
        //dd(DB::getQueryLog());

        return view("hr_reports.individual_leave_detail")->with(['emp_id' => $emp_id, 'year' => $year, 'emp_leaves' => $emp_leaves]);
    }



    public function changeIndividualEmpAtt()
    {
        //$emp = DB::table('employees')->where('emp_status', 'Active')->get();
        $emp = DB::table('employees')->get();

        return view('hr_reports.change_individual_employee_attendance')->with(['emp' => $emp]);
    }

    public function changeIndividualEmpAttPost(Request $request)
    {

        $input = $request->all();
        //dd($input);
        $start = $input['start_date'];
        $end = $input['end_date'];
        $emp_id = $input['emp_id'];


        $individual_emp_att = DB::select("select eas.*,emp.emp_name,emp.father_name,emp.emp_status,desig.designation,p.project,dept.department_name,f.faculty_short_name,nt.name_title
                from employee_attendance_status eas,employees emp ,emp_designation desig,projects p,departments dept ,faculties f,name_title nt
                where eas.emp_id = '" . $emp_id . "'
                and eas.emp_id=emp.emp_id
                and desig.designation_id=emp.designation_id
                and dept.department_id=emp.department_id
                and f.faculty_id=emp.faculty_id
                and nt.name_title_id=emp.name_title_id
                and p.project_id=emp.project_id
                and eas.attend_date between TO_DATE('" . $start . "','mm/dd/yyyy') and TO_DATE('" . $end . "','mm/dd/yyyy')
                ");
        //        $individual_emp_att=DB::select("select * from employee_attendance_status where emp_id = '".$emp_id."'
        //                                    and attend_date between  TO_DATE('".$start."','mm/dd/yyyy') and TO_DATE('".$end."','mm/dd/yyyy') ");
        if ($individual_emp_att) {
            $output = [
                'response' => [
                    'code' => 200,

                    'data' => $individual_emp_att
                ]
            ];
        } else {

            $code   = 406;
            $output = [
                'error' => [
                    'code'     => $code,
                    'messages' => "data not found",
                ],
            ];
        }
        return response()->json($output);
    }

    public function changeIndividualEmpAttUpdatePost(Request $request)
    {

        $input = $request->all();

        $attend_date = $input['attend_date'];

        $entry_by = $input['userinfo']->emp_id;
        //dd($entry_by);

        $individual_update = DB::statement("update employees_attendance set time_in='" . $input['r_time_in'] . "',time_out='" . $input['r_time_out'] . "',
        current_time_in='" . $input['c_time_in'] . "',current_time_out='" . $input['c_time_out'] . "', entry_by='" . $entry_by . "'
         where  emp_id='" . $input['emp_id'] . "' and attend_date=TO_DATE('" . $attend_date . "','DD-MM-YYYY') ");

        echo "Attendance updated successfully";
    }


    public function summarizedReportOnlyType()
    {


        $projects = DB::table('projects')
            ->select('project_id', 'project')
            ->where('enable_flag', '=', 'Y')
            ->orderBy('project', 'ASC')
            ->get();

        $faculties = DB::table('faculties')
            ->select('faculty_id', 'faculty')
            ->orderBy('faculty', 'ASC')
            ->get();

        $departments = DB::table('departments')
            ->select('department_id', 'department_name')
            ->orderBy('department_name', 'ASC')
            ->get();
        $appointment_nature = DB::table('appointment_nature')->select('*')->orderBy('appointment_nature', 'ASC')->get();

        return view("hr_reports.summarized_report_type")->with(['projects' => $projects, 'faculties' => $faculties, 'departments' => $departments, 'appointment_nature' => $appointment_nature]);
    }

    public function summarizedReportOnlyAttExemption()
    {

        $projects = DB::table('projects')
            ->select('project_id', 'project')
            ->where('enable_flag', '=', 'Y')
            ->orderBy('project', 'ASC')
            ->get();

        $faculties = DB::table('faculties')
            ->select('faculty_id', 'faculty')
            ->orderBy('faculty', 'ASC')
            ->get();

        $departments = DB::table('departments')
            ->select('department_id', 'department_name')
            ->orderBy('department_name', 'ASC')
            ->get();
        $appointment_nature = DB::table('appointment_nature')->select('*')->orderBy('appointment_nature', 'ASC')->get();


        return view("hr_reports.summarized_report_att_exemption")->with(['projects' => $projects, 'faculties' => $faculties, 'departments' => $departments, 'appointment_nature' => $appointment_nature]);
    }

    public function naimatBegumReport(Request $request)
    {
        $input = $request->all();

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;


        $startdate = date('Y/m/d', strtotime('-0 days'));
        $prevous = date('Y-m', strtotime("-1 months", strtotime($startdate))) . '-21';
        if (date('d') > 20) {
            $prevous = date('Y-m', strtotime("-0 months", strtotime($startdate))) . '-21';
        }
        $current = date('Y/m/d');

        $employees = DB::table('employees')
            ->select('emp_id', 'emp_name')
            //            ->where('emp_status','=', 'Active')
            ->get();

        return view("hr_reports.naimat_begum_report")->with(['employees' => $employees]);
    }

    public function naimatBegumPdf(Request $request)
    {
        //dd($request);
        $input = $request->all();
        $startdate = date('Y/m/d');
        $start_date = date('Y-m', strtotime("-1 months", strtotime($startdate))) . '-21';
        $end_date = date('Y-m', strtotime("-0 months", strtotime($startdate))) . '-20';

        //dd($emp_id, $start_date, $end_date);
        $userprofile = $request->session()->get('userinfo');
        //GET EMPLOYEE CODE
        //$emp_id=$userprofile->emp_id;

        $employees = DB::table('employees')
            ->join('emp_designation', 'employees.designation_id', '=', 'emp_designation.designation_id')
            ->join('departments', 'employees.department_id', '=', 'departments.department_id')
            ->join('APPOINTMENT_NATURE', 'employees.appointment_nature_id', '=', 'APPOINTMENT_NATURE.appointment_nature_id')
            ->select('*')
            ->where('project_id', 8)
            ->where('emp_status', 'Active')
            ->get();

        foreach ($employees as $r) {

            $leave_count = DB::table('employee_leaves_entitled')
                ->select('*')
                ->where('emp_id', '=', $r->emp_id)
                ->first();

            $user_profile = DB::select("select emp.emp_id,emp.project_id,emp.emp_name,emp.father_name,emp.appointment_date,emp.gross_salary,
            emp.account_no,emp.payment_mode,emp.grade,emp.house_phone_no,emp.office_phone_no,emp.cell_no,emp.nic,emp.machine_id,emp.permanent_address,
            emp.current_address,emp.dob,emp.gender,emp.religion,emp.marital_status,emp.emp_status,emp.admin_user,emp.probation_date,emp.nic_expiry_date,
            emp.institute,emp.initial_joining_date,emp.profile_status,emp.official_email,emp.personal_email,emp.payscale,emp.type,emp.category,emp.hod,
            emp.report_to,emp.confirmation_date,emp.vaccine,emp.grade,
            dept.department_name,desig.designation,emp2.emp_name hod,ap_nat.appointment_nature
            from employees emp,departments dept,emp_designation desig,employees emp2,appointment_nature ap_nat
            where
            dept.department_id=emp.department_id
            and desig.designation_id=emp.designation_id
            and emp2.emp_id=emp.hod
            and emp.APPOINTMENT_NATURE_ID=ap_nat.APPOINTMENT_NATURE_ID
            and emp.emp_id='" . $r->emp_id . "'");

            //dd($user_profile[0]->emp_id, $user_profile);


            /*$last_month_att = DB::select("select emp_id,attend_date,time_in,time_out,current_time_in,current_time_out,extra_hrs,short_hrs,casual_leave,earned_leave,maternity_leave_wp,hajj_leave,
        study_leave_wp,study_leave_wop,leave_wop,attendance_status
        from employee_attendance_status
        where emp_id='" . $r->emp_id . "' and attend_date between '$start_date'  and '$end_date' ");*/


            $last_month_att = DB::table('employee_attendance_status as eas')
                ->leftJoin('holiday as h', 'eas.attend_date', '=', 'h.holiday_date') // Changed to leftJoin
                ->select(
                    'eas.emp_id',
                    'eas.attend_date',
                    'eas.time_in',
                    'eas.time_out',
                    'eas.current_time_in',
                    'eas.current_time_out',
                    'eas.extra_hrs',
                    'eas.short_hrs',
                    'eas.casual_leave',
                    'eas.earned_leave',
                    'eas.maternity_leave_wp',
                    'eas.hajj_leave',
                    'eas.study_leave_wp',
                    'eas.study_leave_wop',
                    'eas.leave_wop',
                    'eas.attendance_status',
                    'h.holiday_for'
                )
                ->where('eas.emp_id', $r->emp_id)
                ->whereBetween('eas.attend_date', [DB::raw("TO_DATE('$start_date', 'yyyy/mm/dd')"), DB::raw("TO_DATE('$end_date', 'yyyy/mm/dd')")])
                ->orderBy('eas.attend_date','ASC')
                ->get();


            $present = DB::select(" select count(attendance_status) present  from employee_attendance_status Where
                                    emp_id ='" . $r->emp_id . "' and  attendance_status='Present' and
                                   attend_date between '$start_date'  and '$end_date' ");

            $cl = DB::select(" select count(attendance_status) CasualLeave  from employee_attendance_status Where
                                    emp_id ='" . $r->emp_id . "' and  attendance_status='Casual Leave' and
                                   Attend_Date between '$start_date'  and '$end_date' ");

            $el = DB::select(" select count(attendance_status) EarnedLeave  from employee_attendance_status Where
                                    emp_id ='" . $r->emp_id . "' and  attendance_status='Earned Leave' and
                                   Attend_Date between '$start_date'  and '$end_date' ");

            $hl = DB::select(" select count(attendance_status) HolidayLeave  from employee_attendance_status Where
                                    emp_id ='" . $r->emp_id . "' and  attendance_status='Holiday' and
                                   Attend_Date between '$start_date'  and '$end_date' ");

            $sl = DB::select(" select count(attendance_status) ShortLeave  from employee_attendance_status Where
                                    emp_id ='" . $r->emp_id . "' and  attendance_status='Short Leave' and
                                   Attend_Date between '$start_date'  and '$end_date' ");

            /*$absent = DB::select(" select count(attendance_status) absent  from employee_attendance_status Where
                                        emp_id ='".$emp_id."' and  attendance_status='Absent' and
                                       attend_date between TO_DATE('".$start_date."','dd/mm/yyyy') and TO_DATE('".$end_date."','dd/mm/yyyy')");*/


            $absent = DB::select(" select * from employee_attendance_status Where
                                    emp_id ='" . $r->emp_id . "' and
                                   attend_date between '$start_date'  and '$end_date' ");

            $absentDayss = 0;

            $absentCount = DB::select(" select count(attendance_status) absent  from employee_attendance_status Where
                                    emp_id ='" . $r->emp_id . "' and  attendance_status='Absent' and
                                   attend_date between '$start_date'  and '$end_date' ");


            foreach ($absent as $row) {

                if ($row->attendance_status == 'Holiday') {

                    $prevDate = date('d/m/Y', strtotime("-1 day", strtotime($row->attend_date)));
                    $preDateChk = DB::select("select emp_id,attend_date,attendance_status
        from employee_attendance_status
        where emp_id='" . $r->emp_id . "' and attend_date = TO_DATE('" . $prevDate . "','dd/mm/yyyy') ");

                    $nextDate = date('d/m/Y', strtotime("+1 day", strtotime($row->attend_date)));
                    $nextDateChk = DB::select("select emp_id,attend_date,attendance_status
        from employee_attendance_status
        where emp_id='" . $r->emp_id . "' and attend_date = TO_DATE('" . $nextDate . "','dd/mm/yyyy') ");

                    $currentDate = date('Y-m-d', strtotime($row->attend_date));

                    if (!empty($preDateChk)) {
                        if ($preDateChk[0]->attendance_status == 'Absent' && $nextDateChk[0]->attendance_status == 'Absent') {
                            //$absentDays = $absentCount[0]->absent + 1;
                            $absentDayss = 1;
                        }
                    }
                    /*else {
                        $absentDayss = 0;
                    }*/
                } else {
                    //$absentDays = $absentCount[0]->absent;
                    $absentDays = $absentCount[0]->absent + $absentDayss;
                }
            }
            //dd($prevDate, $currentDate, $nextDate, $preDateChk[0]->attendance_status, $nextDateChk[0]->attendance_status, $absentCount, $absentDays);
            //exit;

            if ($absentDayss == 0) {
                $hld = $hl[0]->holidayleave;
            } else {
                $hld = 0;
            }

            $days_off = DB::select(" select count(attendance_status) day_off  from employee_attendance_status Where
                                    emp_id ='" . $r->emp_id . "' and  attendance_status='Day Off' and
                                   attend_date between '$start_date'  and '$end_date' ");

            $current = date('Y/m/d');

            $current_year = date('Y');
            // set document information
            PDF::SetAuthor('HAMDARD UNIVERSITY');
            PDF::SetTitle('Individual Employee Attendance');
            PDF::SetSubject('TCPDF Tutorial');
            PDF::SetKeywords('TCPDF, PDF, example, test, guide');

            // remove default header/footer
            PDF::setPrintHeader(false);
            PDF::setPrintFooter(false);

            // set default monospaced font
            // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

            // set margins
            PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

            // set auto page breaks
            PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

            // set image scale factor
            PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);


            // ---------------------------------------------------------

            // set font
            //PDF::SetFont('times', 20);

            // add a page
            PDF::AddPage();

            // set some text to print


            $userutl = public_path("/assets/images/payslip-logo.jpg");


            //$userutl="payslip-logo.jpg";
            PDF::Image($userutl, 48, 0, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
            PDF::SetXY(0, 0);
            // PDF::writeHTML('<img src="'.$userutl.'"  width="30px" height="30px">', true, false, false, false, '');
            //
            //        $image_file = 'images/Footerimage.jpg';


            PDF::SetFont('times', '', 18);
            PDF::Text(67, 3, "HAMDARD UNIVERSITY");

            // PDF::setCellHeightRatio(0.1);
            PDF::SetFont('times', '', 15);
            PDF::Text(76, 10, "In Pursuit of Excellence");


            PDF::SetFont('times', '', 13);
            PDF::line(70, 24, 130, 24);
            PDF::Text(70, 18, "Individual Employee Attendance");

            PDF::SetFont('times', '', 10);
            PDF::line(62, 30, 138, 30);
            PDF::Text(62, 26, "From Date: " . $start_date . "    To    Date: " . $end_date . " ");


            $style1 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(5, 38, 194, 38, $style1);

            $style2 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(5, 44, 194, 44, $style2);

            $style3 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(5, 50, 205, 50, $style3);

            $style4 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(33, 32, 33, 57, $style4);

            $style5 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(125, 44, 125, 57, $style5);

            $style6 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(140, 44, 140, 57, $style6);

            $style7 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(175, 44, 175, 57, $style7);

            $workhr = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(194, 32, 194, 57, $workhr);


            $style7 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(165, 32, 165, 57, $style7);

            PDF::SetFont('times', 'B', 10);
            PDF::Text(5, 33, "ID                              " . $r->emp_id . " ");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(5, 39, "Name:                        " . $r->emp_name . " ");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(5, 45, "Designation:              " . $r->designation . " ");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(5, 51, "Department:             " . $r->department_name . " ");


            /*PDF::SetFont('times','B', 10);
            PDF::Text(125, 45, "D.O.A");

            PDF::SetFont('times','B', 10);
            PDF::Text(142, 45, " ". date('d M Y',strtotime( $user_profile[0]->initial_joining_date))." ");*/

            PDF::SetFont('times', 'B', 10);
            PDF::Text(125, 51, "Status");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(142, 51, " " . $r->emp_status . " ");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(164, 33, " " . $r->appointment_nature . " ");

            //dd($user_profile[0]->appointment_nature);

            PDF::SetFont('times', 'B', 10);
            PDF::Text(165, 39, "Grade:  " . $r->grade);

            PDF::SetFont('times', 'B', 10);

            /*PDF::Text(167, 45, "CL          ".$leave_count->casual_leave);


            PDF::SetFont('times','B', 10);


            PDF::Text(167, 51, "EL          ".$leave_count->earned_leave);*/

            PDF::Text(188, 51, "          8 ");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(194, 40, "Work");
            PDF::SetFont('times', 'B', 10);
            PDF::Text(194, 45, "Hour");

            PDF::SetLineStyle(array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0)));
            PDF::RoundedRect(5, 32, 200, 25, 0, '1111', '');

            PDF::SetFont('times', '', 9);
            $tbl = '
                <table cellspacing="0" cellpadding="3" border="1">
                        <tr>
                        <th width="30px"  align="center"><strong>S.No</strong></th>
                        <th width="70px"  align="center"><strong>Date</strong></th>
                        <th width="60px"  align="center"><strong>Day</strong></th>
                        <th width="70px"  align="center"><strong>Roster Time</strong></th>
                        <th width="50px"  align="center"><strong>Time In</strong></th>
                        <th width="50px"  align="center"><strong>Time Out</strong></th>
                         <th width="50px"  align="center"><strong>Work Hr</strong></th>
                         <th width="50px"  align="center"><strong>Extra Hr</strong></th>
                         <th width="50px"  align="center"><strong>Short Hr</strong></th>
                         <th width="130px"  align="center"><strong>Holiday</strong></th>
                        <th width="100px"  align="center"><strong>Status</strong></th>
                        </tr>';
            $totalw = 0;
            $totalHrs = 0;
            foreach ($last_month_att as $key => $val) {
                $tbl .= '<tr  style="text-align: left;">';
                $tbl .= '<td align="center">' . ++$key . '</td>';
                $tbl .= '<td align="center">' . date('d M Y', strtotime($val->attend_date)) . '</td>';
                $tbl .= '<td align="center">' . htmlspecialchars_decode(date('l', strtotime($val->attend_date))) . '</td>';
                $tbl .= '<td align="center">' . $val->time_in . '-' . $val->time_out . '</td>';
                $tbl .= ' <td align="center">' . $val->current_time_in . '</td>';
                $tbl .= ' <td align="center">' . $val->current_time_out . '</td>';

                if ($val->current_time_out == null) {
                    $result = '-';
                } else {

                    $otdate = date('d-m-Y', strtotime($val->attend_date)) . ' ' . $val->current_time_out;
                    $itdate = date('d-m-Y', strtotime($val->attend_date)) . ' ' . $val->current_time_in;

                    $secondsw = strtotime($otdate) - strtotime($itdate);
                    $hoursw = floor($secondsw / 3600);
                    $minsw = floor($secondsw / 60 % 60);
                    // $secs = floor($seconds % 60);
                    $result = sprintf('%02d:%02d', $hoursw, $minsw);
                    $totalw += $secondsw;
                }

                $totalHrs += $val->extra_hrs;

                $tbl .= ' <td align="center">' . $result . '</td>';
                $tbl .= ' <td align="center">' . $val->extra_hrs . '</td>';
                $tbl .= ' <td align="center">' . $val->short_hrs . '</td>';

                if ($val->attendance_status == 'Holiday') {
                    $tbl .= ' <td align="center">' . ucfirst(strtolower($val->holiday_for)) . '</td>';
                } else {
                    $tbl .= ' <td align="center"></td>';
                }


                //$tbl .= '<td align="center">'.$val->attendance_status.'</td>';

                if ($val->attendance_status == 'Holiday') {

                    $prevDate = date('Y-m-d', strtotime("-1 day", strtotime($val->attend_date)));
                    $preDateChk = DB::table('employee_attendance_status')
                        ->select('emp_id', 'attend_date', 'attendance_status')
                        ->where('emp_id', $r->emp_id)
                        ->where('attend_date', $prevDate)
                        ->first();

                    $nextDate = date('Y-m-d', strtotime("+1 day", strtotime($val->attend_date)));
                    $nextDateChk = DB::table('employee_attendance_status')
                        ->select('emp_id', 'attend_date', 'attendance_status')
                        ->where('emp_id', $r->emp_id)
                        ->where('attend_date', $nextDate)
                        ->first();

                    $currentDate = date('Y-m-d', strtotime($val->attend_date));

                    if (!empty($preDateChk)) {
                        if ($preDateChk->attendance_status == 'Absent' && $nextDateChk->attendance_status == 'Absent') {
                            $tbl .= '<td align="center">Absent</td>';
                        } else {
                            $tbl .= '<td align="center">' . $val->attendance_status . '</td>';
                        }
                    }
                } else {
                    $tbl .= '<td align="center">' . $val->attendance_status . '</td>';
                }

                $tbl .= '</tr>';
            }

            $total_wr_hr = sprintf(
                '%02d:%02d',
                floor($totalw / 3600),
                floor($totalw / 60 % 60)
            );
            $tbl .= '<tr>';
            $tbl .= '<td align="center"></td>';
            $tbl .= '<td align="center"><strong>Days Off</strong></td>';
            $tbl .= '<td align="center"><strong>' . $days_off[0]->day_off . '</strong></td>';
            $tbl .= '<td align="center"><strong></strong></td>';
            $tbl .= '<td align="center"><strong></strong></td>';
            $tbl .= '<td align="center"><strong>Total Work Hr</strong></td>';
            $tbl .= '<td align="center"><strong>' . $total_wr_hr . '</strong></td>';
            $tbl .= '<td align="center"><strong>' . $totalHrs . '</strong></td>';
            $tbl .= '<td align="center"><strong>Present Days</strong></td>';
            $tbl .= '<td align="center"><strong>' . $present[0]->present . '</strong></td>';
            $tbl .= '<td align="center"><strong></strong></td>';

            $tbl .= '</tr>';
            $tbl .= '<tr>';
            $tbl .= '<td align="center"></td>';
            $tbl .= '<td align="center"><strong>Casual Leaves</strong></td>';
            $tbl .= '<td align="center"><strong>' . $cl[0]->casualleave . '</strong></td>';
            $tbl .= '<td align="center"><strong>Earned Leaves</strong></td>';
            $tbl .= '<td align="center"><strong>' . $el[0]->earnedleave . '</strong></td>';
            $tbl .= '<td align="center"><strong>Short Leave</strong></td>';
            $tbl .= '<td align="center"><strong>' . $sl[0]->shortleave . '</strong></td>';
            $tbl .= '<td align="center"><strong></strong></td>';
            $tbl .= '<td align="center"><strong>Absent Days</strong></td>';
            //$tbl .= '<td align="center"><strong>'.$absent[0]->absent.'</strong></td>';
            $tbl .= '<td align="center"><strong>' . $absentDays . '</strong></td>';
            $tbl .= '<td align="center"><strong></strong></td>';

            $tbl .= '</tr>';


            $tbl .= '<tr>';
            $tbl .= '<td align="center"></td>';
            $tbl .= '<td align="center"><strong></strong></td>';
            $tbl .= '<td align="center"><strong></strong></td>';
            $tbl .= '<td align="center"><strong></strong></td>';
            $tbl .= '<td align="center"><strong></strong></td>';
            $tbl .= '<td align="center"><strong></strong></td>';
            $tbl .= '<td align="center"><strong></strong></td>';
            $tbl .= '<td align="center"><strong></strong></td>';
            $tbl .= '<td align="center"><strong>Holidays</strong></td>';
            $tbl .= '<td align="center"><strong>' . $hld . '</strong></td>';
            $tbl .= '<td align="center"><strong></strong></td>';

            $tbl .= '</tr>';


            $tbl .= '</table>';


            PDF::SetXY(5, 60);
            PDF::writeHTML($tbl, true, false, false, false, '');
        }

        PDF::Output('HU-' . $user_profile[0]->emp_id . '.pdf', 'I');
    }


    public function allEmpAttendance(Request $request)
    {

        $userprofile = $request->session()->get('userinfo');

        $emp_id = $userprofile->emp_id;

        $records = DB::select("select project,project_id
                                                            from projects
                                                            where project_id in (select project_id from table(populate_projects('$emp_id')))
                                                            order by project_id");

        return view('hr_reports.all_emp_attendance')->with(['records' => $records]);
    }


    public function allEmpAttendanceSubmit(Request $request)
    {

        $start_date = date('d/m/Y', strtotime($request->start_date));
        //$end_date = date('d/m/Y', strtotime( $request->end_date));
        $project = $request->project;

        $last_month_att = DB::select("select es.emp_id,es.attend_date,es.time_in,es.time_out,es.current_time_in,es.current_time_out,es.attendance_status,e.emp_name,
p.project, f.faculty
        from employee_attendance_status es, employees e, projects p, faculties f
        where
        e.project_id = $project
        and e.project_id = p.project_id
        and es.emp_id = e.emp_id
        and e.emp_status = 'Active'
        and f.faculty_id = e.faculty_id
        and es.attend_date = TO_DATE('" . $start_date . "','dd/mm/yyyy')
        order by es.attend_date ASC");

        $result = '';

        foreach ($last_month_att as $item) {
            $result .= '<tr>
                            <td>' . $item->emp_id . '</td>
                            <td>' . $item->emp_name . '</td>
                            <td>' . $item->project . '</td>
                            <td>' . $item->faculty . '</td>
                            <td>' . date('d-M-y', strtotime($item->attend_date)) . '</td>
                            <td>' . $item->current_time_in . '</td>
                            <td>' . $item->current_time_out . '</td>
                        </tr>';
        }

        return $result;
    }


    public function postedDataProjectWise(Request $request){

        $project = DB::table('projects')->select('*')->where('project_status','Active')->get();

        return view('hr_payroll.hr_payroll_process.posted_data_project_wise')->with(['project'=>$project]);
    }


    public function getPostedDataProjectWise(Request $request){

        $start = date('d-M-y', strtotime($request->input('start_date') ));
        $end = date('d-M-y', strtotime($request->input('end_date') ));
        $project_id = $request->input('project_id');

        $project = DB::table('projects')->select('*')->where('project_status','Active')->get();


        $query = DB::table('PAYROLLCALCPROJWISE')
            ->select('*')
            ->where('START_DATE', $start)
            ->where('END_DATE', $end)
            //->where('PROJECT_ID', $project_id)
            ->get();




        return view('hr_payroll.hr_payroll_process.posted_data_project_wise')->with(['project'=>$project, 'record' => $query]);
    }


//    public function getPostedDataProjectWisePost(Request $request){
//        $input=$request->all();
//        dd($input);
//
//    }

    public function getPostedDataProjectWisePost(Request $request)
    {
       // dd($request);
        // Retrieve the record by emp_id
       // $record = ums_pf::where('emp_id', $request->input('emp_id'))->first();
        //$record = employees::where('emp_id', $request->input('emp_id'))->first();
        //$record =DB::select("select * from employees where emp_id='".$request->input('emp_id')."'");
        $record=DB::table('employees')->where('emp_id',$request->input('emp_id'))->first();


//dd($record[0]);
        if ($record) {
            // Update the record with the new values
            $data = [
                'emp_id' => $request->input('emp_id'),
                'total_worked_days_present' => $request->input('total_worked_days_present'),
                'total_worked_days' => $request->input('total_worked_days'),
                'day_absent' => $request->input('day_absent'),
                'extra_days' => $request->input('extra_days'),
                'total_leave_applied' => $request->input('total_leave_applied'),
                'total_working_days' => $request->input('total_working_days'),
                'day_off' => $request->input('day_off'),
                'holiday' => $request->input('holiday'),
                'casual_leave' => $request->input('casual_leave'),
                'earned_leave' => $request->input('earned_leave'),
                'leave_wop' => $request->input('leave_wop'),
                'study_leave_wop' => $request->input('study_leave_wop'),
                'maternity_leave_wop' => $request->input('maternity_leave_wop'),
                'duty_leave' => $request->input('duty_leave'),
                'pending_leaves' => $request->input('pending_leaves'),
                'total_days' => $request->input('total_days'),
                'gross_salary' => $request->input('gross_salary'),
                'per_day_salary' => $request->input('per_day_salary'),
                'ded_days' => $request->input('ded_days'),
                'deduction' => $request->input('deduction'),
                'salary_month' => $request->input('salary_month'),
                'basic' => $request->input('basic'),
                'medical' => $request->input('medical'),
                'house_rent' => $request->input('house_rent'),
                'utility' => $request->input('utility'),
                'all_non_prac' => $request->input('all_non_prac'),
                'all_orderly' => $request->input('all_orderly'),
                'all_enter' => $request->input('all_enter'),
                'all_sen_post' => $request->input('all_sen_post'),
                'all_other' => $request->input('all_other'),
                'all_phd' => $request->input('all_phd'),
                'all_dear' => $request->input('all_dear'),
                'opportunity' => $request->input('opportunity'),
                'actual_gross' => $request->input('actual_gross'),
                'all_convey' => $request->input('all_convey'),
                'transport_reimburs' => $request->input('transport_reimburs'),
                'all_transp' => $request->input('all_transp'),
                'all_special_allowance' => $request->input('all_special_allowance'),
                'all_additional' => $request->input('all_additional'),
                'all_other_fixed_allow' => $request->input('all_other_fixed_allow'),
                'house_rent_reimburs' => $request->input('house_rent_reimburs'),
                'all_mphil' => $request->input('all_mphil'),
                'total_constant_allowances' => $request->input('total_constant_allowances'),
                'visiting' => $request->input('visiting'),
                'examination' => $request->input('examination'),
                'house_officers' => $request->input('house_officers'),
                'fcps' => $request->input('fcps'),
                'trainee' => $request->input('trainee'),
                'daily_wages' => $request->input('daily_wages'),
                'overtime' => $request->input('overtime'),
                'transport_allowance' => $request->input('transport_allowance'),
                'all_supp' => $request->input('all_supp'),
                'other_allowances' => $request->input('other_allowances'),
                'ded_itax' => $request->input('ded_itax'),
                'pf_empcont' => $request->input('pf_empcont'),
                'pf_loan_ded' => $request->input('pf_loan_ded'),
                'of_other_ded' => $request->input('of_other_ded'),
                'other_loan_ded' => $request->input('other_loan_ded'),
                'advance_sal' => $request->input('advance_sal'),
                'other_salary_ded' => $request->input('other_salary_ded'),
                'lwop' => $request->input('lwop'),
                'ded_pick_drop' => $request->input('ded_pick_drop'),
                'educational_fee' => $request->input('educational_fee'),
                'others_ded' => $request->input('others_ded'),
                'medical_insur' => $request->input('medical_insur'),
                'total_deductions' => $request->input('total_deductions'),
                'net_salary' => $request->input('net_salary'),
                'tax_rate' => $request->input('tax_rate'),
                'yearly_tax' => $request->input('yearly_tax'),
                'tax_credit_amount' => $request->input('tax_credit_amount'),
                'tax_rebate_amount' => $request->input('tax_rebate_amount'),
                'cumulative_tax_ded' => $request->input('cumulative_tax_ded'),
                'monthly_tax' => $request->input('monthly_tax')
            ];


            DB::table('PAYROLLCALCPROJWISE')->where('emp_id',$request->input('emp_id'))->update($data);

            return response()->json(['message' => 'Record updated successfully']);
        }

        return response()->json(['message' => 'Record not found'], 404);
    }


    public function timeReport(Request $request){
        $input = $request->all();

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $projects_list = DB::select("select project_id, project
                                                            from projects
                                                            where project_id in (select project_id from table(populate_projects('$emp_id')))
                                                            and enable_flag = 'Y'
                                                            order by project_id");

        $faculty = DB::select("select faculty,faculty_id
                                                       from faculties
                                                       where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                                       order by faculty_id");

        $departments = DB::select("select department_id, department_name
												from departments
												where department_id in (select department_id from  table(populate_departments('$emp_id')))
												order by department_id");


        $institute = DB::select("select institute_code from acc_institute");


        $project_array = [];
        foreach ($projects_list as $row) {
            $project_array[] =  $row->project_id;
        }

        $startdate = date('Y/m/d', strtotime('-0 days'));
        $prevous = date('Y-m', strtotime("-1 months", strtotime($startdate))) . '-21';
        if (date('d') > 20) {
            $prevous = date('Y-m', strtotime("-0 months", strtotime($startdate))) . '-21';
        }
        $current = date('Y/m/d');
        $search = $request->input('searchemp');
        $employee = Employee::where('emp_id', $search)->with('department', 'designation', 'project', 'faculty')->first();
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


        /*$employees = DB::table('employees as e')
            ->join('projects as p', 'p.project_id', '=', 'e.project_id')
            ->join('faculties as f', 'f.faculty_id', '=', 'e.faculty_id')
            ->select('e.emp_id', 'e.emp_name', 'p.project_short_name', 'e.project_id')
            // Uncomment the line below if you want to filter active employees
            // ->where('e.emp_status', '=', 'Active')
            ->whereIn('e.project_id', $project_array)
            ->whereIn('e.project_id', function($query) use ($emp_id) {
                $query->select('project_id')
                    ->from(DB::raw("table(populate_projects('$emp_id'))"));
            })
            ->whereIn('e.faculty_id', function($query) use ($emp_id) {
                $query->select('faculty_id')
                    ->from(DB::raw("table(populate_faculties('$emp_id'))"));
            })
            ->get();*/

        return view("hr_reports.emp_time_report")->with(['employee' => $employee,
            'e_status' => $e_status, 'project'=>$projects_list, 'faculty'=>$faculty, 'departments'=>$departments,
            'institute'=>$institute]);
    }


    public function timeSearch(Request $request){
        $input = $request->all();

        $start_date = date('d/m/Y', strtotime($input['start_date']));
        $end_date = date('d/m/Y', strtotime($input['end_date']));
        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $projects_list = DB::select("select project_id, project
                                                            from projects
                                                            where project_id in (select project_id from table(populate_projects('$emp_id')))
                                                            and enable_flag = 'Y'
                                                            order by project_id");

        $faculty_list = DB::select("select faculty,faculty_id
                                                       from faculties
                                                       where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                                       order by faculty_id");

        $department_list = DB::select("select department_id, department_name
												from departments
												where department_id in (select department_id from  table(populate_departments('$emp_id')))
												order by department_id");


        $institute_list = DB::select("select institute_code from acc_institute");


        $project = $input['project'];
        $faculty = $input['faculty'];
        $institute = $input['institute'];
        $department = $input['department'];


        /*$query = DB::select("SELECT
    ea.EMP_ID,
    e.EMP_NAME,
    ea.ATTEND_DATE,
    ea.TIME_IN,
    ea.TIME_OUT,
    ea.CURRENT_TIME_IN,
    ea.CURRENT_TIME_OUT,
    ROUND((TO_DATE(ea.CURRENT_TIME_OUT, 'HH24:MI:SS') - TO_DATE(ea.CURRENT_TIME_IN, 'HH24:MI:SS')) * 24, 2) AS HOURS_WORKED,
    CASE
        WHEN TO_DATE(ea.TIME_OUT, 'HH24:MI:SS') = TO_DATE('00:00:00', 'HH24:MI:SS') OR ea.TIME_OUT IS NULL THEN
            ROUND((TO_DATE(ea.CURRENT_TIME_OUT, 'HH24:MI:SS') - TO_DATE(ea.CURRENT_TIME_IN, 'HH24:MI:SS')) * 24, 2)
        WHEN TO_DATE(ea.CURRENT_TIME_OUT, 'HH24:MI:SS') > TO_DATE(ea.TIME_OUT, 'HH24:MI:SS') THEN
            ROUND((TO_DATE(ea.CURRENT_TIME_OUT, 'HH24:MI:SS') - TO_DATE(ea.TIME_OUT, 'HH24:MI:SS')) * 24, 2)
        ELSE
            0
    END AS HOURS_AFTER_TIME_OUT,
    ROUND((TO_DATE(ea.CURRENT_TIME_OUT, 'HH24:MI:SS') - TO_DATE(ea.CURRENT_TIME_IN, 'HH24:MI:SS')) * 24, 2) -
    CASE
        WHEN TO_DATE(ea.TIME_OUT, 'HH24:MI:SS') = TO_DATE('00:00:00', 'HH24:MI:SS') OR ea.TIME_OUT IS NULL THEN
            ROUND((TO_DATE(ea.CURRENT_TIME_OUT, 'HH24:MI:SS') - TO_DATE(ea.CURRENT_TIME_IN, 'HH24:MI:SS')) * 24, 2)
        WHEN TO_DATE(ea.CURRENT_TIME_OUT, 'HH24:MI:SS') > TO_DATE(ea.TIME_OUT, 'HH24:MI:SS') THEN
            ROUND((TO_DATE(ea.CURRENT_TIME_OUT, 'HH24:MI:SS') - TO_DATE(ea.TIME_OUT, 'HH24:MI:SS')) * 24, 2)
        ELSE
            0
    END AS HOURS_WITHIN_TIME_LIMIT
FROM
    employees_attendance ea
JOIN
    employees e ON ea.EMP_ID = e.EMP_ID
WHERE
    ea.ATTEND_DATE BETWEEN TO_DATE('$start_date', 'dd/mm/yyyy') AND TO_DATE('$end_date', 'dd/mm/yyyy')
    AND e.emp_status = 'Active'
    AND (e.project_id = :project OR :project IS NULL)
    AND (e.faculty_id = :faculty OR :faculty IS NULL)
    AND (e.ums_institute = :institute OR :institute IS NULL)
    AND (e.department_id = :department OR :department IS NULL)
ORDER BY
    ea.EMP_ID,
    ea.ATTEND_DATE
", [
            'project' => $project,
            'faculty' => $faculty,
            'institute' => $institute,
            'department' => $department
        ]);*/


        $query = DB::select("SELECT
    ea.EMP_ID,
    e.EMP_NAME,
    ea.ATTEND_DATE,
    ea.TIME_IN,
    ea.TIME_OUT,
    ea.CURRENT_TIME_IN,
    ea.CURRENT_TIME_OUT,

    -- Calculate HOURS_WORKED
    CASE
        WHEN ea.CURRENT_TIME_IN IS NULL AND ea.CURRENT_TIME_OUT IS NULL THEN
            0
        WHEN ea.CURRENT_TIME_IN IS NULL OR ea.CURRENT_TIME_OUT IS NULL THEN
            4
        ELSE
            ROUND((TO_DATE(ea.CURRENT_TIME_OUT, 'HH24:MI:SS') - TO_DATE(ea.CURRENT_TIME_IN, 'HH24:MI:SS')) * 24, 2)
    END AS HOURS_WORKED,

    -- Calculate HOURS_AFTER_TIME_OUT
    CASE
        -- Check if TIME_OUT is zero or null
        WHEN TO_DATE(ea.TIME_OUT, 'HH24:MI:SS') = TO_DATE('00:00:00', 'HH24:MI:SS') OR ea.TIME_OUT IS NULL THEN
            CASE
                WHEN ea.CURRENT_TIME_IN IS NULL AND ea.CURRENT_TIME_OUT IS NULL THEN 0
                WHEN ea.CURRENT_TIME_IN IS NULL OR ea.CURRENT_TIME_OUT IS NULL THEN 4
                ELSE ROUND((TO_DATE(ea.CURRENT_TIME_OUT, 'HH24:MI:SS') - TO_DATE(ea.CURRENT_TIME_IN, 'HH24:MI:SS')) * 24, 2)
            END
        -- Otherwise, calculate the extra hours based on TIME_OUT
        WHEN TO_DATE(ea.CURRENT_TIME_OUT, 'HH24:MI:SS') > TO_DATE(ea.TIME_OUT, 'HH24:MI:SS') THEN
            ROUND((TO_DATE(ea.CURRENT_TIME_OUT, 'HH24:MI:SS') - TO_DATE(ea.TIME_OUT, 'HH24:MI:SS')) * 24, 2)
        ELSE
            0
    END AS HOURS_AFTER_TIME_OUT,

    -- Calculate HOURS_WITHIN_TIME_LIMIT
    CASE
        WHEN ea.CURRENT_TIME_IN IS NULL AND ea.CURRENT_TIME_OUT IS NULL THEN
            0
        WHEN ea.CURRENT_TIME_IN IS NULL OR ea.CURRENT_TIME_OUT IS NULL THEN
            4
        ELSE
            ROUND(
                (TO_DATE(ea.CURRENT_TIME_OUT, 'HH24:MI:SS') - TO_DATE(ea.CURRENT_TIME_IN, 'HH24:MI:SS')) * 24, 2
            ) -
            CASE
                -- Check if TIME_OUT is zero or null
                WHEN TO_DATE(ea.TIME_OUT, 'HH24:MI:SS') = TO_DATE('00:00:00', 'HH24:MI:SS') OR ea.TIME_OUT IS NULL THEN
                    ROUND((TO_DATE(ea.CURRENT_TIME_OUT, 'HH24:MI:SS') - TO_DATE(ea.CURRENT_TIME_IN, 'HH24:MI:SS')) * 24, 2)
                -- Otherwise, calculate the extra hours based on TIME_OUT
                WHEN TO_DATE(ea.CURRENT_TIME_OUT, 'HH24:MI:SS') > TO_DATE(ea.TIME_OUT, 'HH24:MI:SS') THEN
                    ROUND((TO_DATE(ea.CURRENT_TIME_OUT, 'HH24:MI:SS') - TO_DATE(ea.TIME_OUT, 'HH24:MI:SS')) * 24, 2)
                ELSE
                    0
            END
    END AS HOURS_WITHIN_TIME_LIMIT

FROM
    employees_attendance ea
JOIN
    employees e ON ea.EMP_ID = e.EMP_ID
WHERE
    ea.ATTEND_DATE BETWEEN TO_DATE('$start_date', 'dd/mm/yyyy') AND TO_DATE('$end_date', 'dd/mm/yyyy')
    AND e.emp_status = 'Active'
    AND (e.project_id = :project OR :project IS NULL)
    AND (e.faculty_id = :faculty OR :faculty IS NULL)
    AND (e.ums_institute = :institute OR :institute IS NULL)
    AND (e.department_id = :department OR :department IS NULL)
ORDER BY
    ea.EMP_ID,
    ea.ATTEND_DATE",
            [
            'project' => $project,
            'faculty' => $faculty,
            'institute' => $institute,
            'department' => $department
        ]);


        return view("hr_reports.time_report")->with(['query'=>$query,
            'project'=>$projects_list, 'faculty'=>$faculty_list, 'departments'=>$department_list, 'institute'=>$institute_list]);
    }


}

<?php

namespace App\Http\Controllers;

use App\Http\Middleware\Employees;
use App\Models\EmployeeLeavesDetailHistory1;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;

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
            //dd('ss');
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
                    'projects' => $projects,
                    'faculties' => $faculties,
                    'departments' => $departments,
                    'emp_leave_data' => $emp_leave_data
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
            //dd('ss');
            $emp = DB::table('employees')
                ->select('emp_id')
                ->where('PROJECT_ID', '=', $input['project'])
                ->where('salary_status', 'Active')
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
                    'projects' => $projects,
                    'emp_leave_data' => $emp_leave_data
                ]);
        }

        return view('hr_reports.summarized_report_project_wise')->with(['projects' => $projects, 'emp_leave_data' => $emp_leave_data, 'faculties' => $faculties, 'appointment_nature' => $appointment_nature]);
    }



    public function summarizedReportOnlyProjectAjax(Request $request)
    {

        $sDate_pending = date('Y-m-d', strtotime($request->input('start_date')));
        $eDate_pending = date('Y-m-d', strtotime($request->input('end_date')));

        $start_date = date('d-M-y', strtotime($request->input('start_date')));
        $end_date = date('d-M-y', strtotime($request->input('end_date')));
        $project = $request->input('project');
        $lwop_deduction = $request->input('lwop_deduction');
        $appointment_nature = $request->input('appointment_nature');
        $sDate_pending = date('Y-m-d', strtotime($request->input('start_date')));
        $eDate_pending = date('Y-m-d', strtotime($request->input('end_date')));
        $diff = strtotime($end_date) - strtotime($start_date);
        $total_days = $diff / 86400 + 1;

        // Check if the record already exists in payrollcalcprojwise
        $existingRecord = DB::table('payrollcalcprojwise')
            ->where('project_id', $project)
            ->first();

        if ($existingRecord) {
            // If a record is found, return a message to the front-end
            return response()->json([
                'status' => 'exists',
                'message' => 'Record already submitted for this project.'
            ]);
        }

        $query = DB::select("SELECT
        emp.emp_id,emp.project_id,emp.emp_status,emp.att_exemption,emp.emp_name,emp.grade,emp.designation_id,emp.department_id,emp.faculty_id,emp.rebate,emp.tax_credit,emp.type,
        (
            SELECT COUNT(*)
            FROM backup_employee_attendance_status eas
            WHERE eas.emp_id = emp.emp_id
                AND eas.attend_date BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
                AND eas.attendance_status = 'Present'
                AND emp.salary_status = 'Active'
        ) AS day_present,
        (
            SELECT COUNT(*)
            FROM backup_employee_attendance_status eas
            WHERE eas.emp_id = emp.emp_id
                AND eas.attend_date BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
                AND eas.attendance_status = 'Absent'
                AND emp.salary_status = 'Active'
        ) AS day_absent,
        (
            SELECT COUNT(*)
            FROM backup_employee_attendance_status eas
            WHERE eas.emp_id = emp.emp_id
                AND eas.attend_date BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
                AND eas.attendance_status = 'Day Off'
                AND emp.salary_status = 'Active'
        ) AS day_off,
        (
            SELECT COUNT(*)
            FROM backup_employee_attendance_status eas
            WHERE eas.emp_id = emp.emp_id
                AND eas.attend_date BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
                AND eas.attendance_status = 'Holiday'
                AND emp.salary_status = 'Active'
        ) AS holiday,
        (
            SELECT COUNT(*)
            FROM backup_employee_attendance_status eas
            WHERE eas.emp_id = emp.emp_id
                AND eas.attend_date BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
                AND eas.attendance_status = 'Casual Leave'
                AND emp.salary_status = 'Active'
        ) AS casual_leave,
        (
            SELECT COUNT(*)
            FROM backup_employee_attendance_status eas
            WHERE eas.emp_id = emp.emp_id
                AND eas.attend_date BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
                AND eas.attendance_status = 'Earned Leave'
                AND emp.salary_status = 'Active'
        ) AS earned_leave,
        (
            SELECT COUNT(*)
            FROM backup_employee_attendance_status eas
            WHERE eas.emp_id = emp.emp_id
                AND eas.attend_date BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
                AND eas.attendance_status = 'Short Leave'
                AND emp.salary_status = 'Active'
        ) AS short_leave,
        (
            SELECT COUNT(*)
            FROM backup_employee_attendance_status eas
            WHERE eas.emp_id = emp.emp_id
                AND eas.attend_date BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
                AND eas.attendance_status = 'Leave Without Pay'
                AND emp.salary_status = 'Active'
        ) AS leave_wop,
        (
            SELECT COUNT(*)
            FROM backup_employee_attendance_status eas
            WHERE eas.emp_id = emp.emp_id
                AND eas.attend_date BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
                AND eas.attendance_status = 'Study Leave'
                AND emp.salary_status = 'Active'
        ) AS study_leave_wop,
        (
            SELECT COUNT(*)
            FROM backup_employee_attendance_status eas
            WHERE eas.emp_id = emp.emp_id
                AND eas.attend_date BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
                AND eas.attendance_status = 'Maternity Leave'
                AND emp.salary_status = 'Active'
        ) AS maternity_leave_wop,
        (
            SELECT COUNT(*)
            FROM backup_employee_attendance_status eas
            WHERE eas.emp_id = emp.emp_id
                AND eas.attend_date BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
                AND eas.attendance_status = 'Extra_days'
                AND emp.salary_status = 'Active'
        ) AS extra_days,
        (
            SELECT COUNT(*)
            FROM backup_employee_attendance_status eas
            WHERE eas.emp_id = emp.emp_id
                AND eas.attend_date BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
                AND eas.attendance_status = 'Official Duty Leave'
                AND emp.salary_status = 'Active'
        ) AS duty_leave,
        (
            SELECT sum(total_days)
            FROM employee_leaves el
           WHERE el.emp_id = emp.emp_id
               AND (el.start_date  BETWEEN '$sDate_pending' AND '$eDate_pending'
                OR el.end_date  BETWEEN '$sDate_pending' AND '$eDate_pending')
                AND el.status = 'Pending'
                AND emp.salary_status = 'Active'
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
                backup_employee_attendance_status
            WHERE
                EMP_ID = emp.emp_id
                AND TIME_IN != '00:00'
               AND ATTEND_DATE BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
        ) AS total_working_hour,
        (
            SELECT
            SUM(EXTRA_HRS) AS total_extra_hrs
            FROM
                backup_employee_attendance_status
            WHERE
                EMP_ID = emp.emp_id
                AND TIME_IN != '00:00'
                AND ATTEND_DATE BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
        ) AS total_extra_hrs,
        (
            SELECT
            SUM(SHORT_HRS) AS total_short_hrs
            FROM
                backup_employee_attendance_status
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
                backup_employee_attendance_status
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
                backup_employee_attendance_status
            WHERE
                EMP_ID = emp.emp_id
                AND TIME_IN != '00:00'
                AND TIME_OUT != '00:00'
                AND ATTEND_DATE = TO_DATE('$end_date', 'DD-MON-YY')
        ) AS single_day
    FROM
        employees emp
    WHERE
        -- emp.emp_id in ('1006234','1006718','1006118','1006719','1006117','1006197','1006711','1006772','1006338',
        -- '1006373','1006369','1006798','1006114','1006336','1006717','1006299','1000023','1003420','1006779',
        -- '1006710','1006769','1006713','1006356','1006773','1006715','1005748','1005920','1006200','1006378','1006716',
        -- '1005367','1006714','1006339','1006770','1006712','1006115','1006364')

                --emp.emp_id in ('1004185','1004194','1004199','1004201','1004224','1004255','1004277','1004297','1004304','1004306','1004360','1004397','1004418','1004447','1004451','1004457','1004472','1004473','1004478','1004500','1004526','1004532','1004534','1004540','1004543','1004544','1004545','1004546','1004556','1004599','1004601','1004606','1004609','1004612','1004613','1004615','1004624','1003273','1003283','1003286','1003346','1003351','1003357','1003374','1003385','1003400','1003401','1003431','1003439','1003440','1003464','1003471','1005166','1005168','1005169','1005173','1005174','1005175','1005177','1005206','1005207','1005208','1005211','1005252','1005253','1005255','1005257','1004628','1004644','1004675','1004677','1004698','1004700','1004710','1004716','1004727','1004728','1004736','1004737','1004746','1004752','1004755','1004770','1004776','1004778','1004801','1004820','1004833','1004834','1004847','1004865','1004870','1004874','1004875','1004880','1004884','1004886','1004891','1004898','1004899','1004917','1004943','1004947','1004948','1004949','1004950','1004951','1004952','1004954','1004955','1004968','1004972','1004995','1004999','1005000','1005001','1005027','1005028','1005063','1005075','1005084','1005085','1005091','1005093','1005094','1005101','1005103','1005109','1005111','1005112','1005122','1005123','1005125','1005127','1005133','1005135','1005136','1005143','1005144','1005148','1005152','1005160','1005162','1005164','1005378','1005397','1005401','1005402','1005429','1005455','1005456','1005458','1005460','1005476','1005478','1005491','1005493','1005494','1005495','1005496','1005497','1005499','1005505','1005506','1005507','1005508','1005510','1005514','1005516','1005518','1005520','1005530','1005531','1005536','1005541','1005542','1005548','1005554','1005555','1005561','1005562','1005572','1005575','1005578','1005628','1005629','1005632','1005633','1005906','1005922','1005948','1005952','1005955','1005881','1005926','1005934','1005814','1005964','1005977','1005896','1005899','1005904','1005866','1005930','1005953','1005870','1005962','1005265','1005274','1005286','1005287','1005288','1005295','1005303','1005305','1005306','1005359','1005365','1005369','1005375','1005986','1006026','1006030','1006063','1005296','1006029','1006034','1006039','1006040','1006049','1006075','1005742','1005800','1005849','1005822','1006119','1005293','1005827','1006056','1006061','1006084','1006125','1005851','1005873','1005993','1006013','1006033','1006041','1006042','1006082','1006089','1004619','1004832','1005384','1006001','1006028','1006036','1006038','1005770','1005990','1005761','1006018','1006071','1005725','1005720','1005753','1005813','1005868','1005869','1005713','1006006','1006011','1006025','1006027','1006070','1006079','1005743','1006096','1005994','1006005','1006008','1006014','1006019','1006020','1006032','1006035','1006046','1006085','1006097','1005846','1005844','1005872','1005718','1005757','1004184','1005776','1005738','1005299','1004702','1005675','1004071','1004382','1005388','1005673','1005671','1005842','1005772','1005298','1005754','1005324','1005734','1004379','1005744','1005840','1005847','1005385','1006166','1006175','1006180','1006195','1006196','1006209','1006212','1006215','1006219','1006222','1006142','1006191','1006207','1006208','1006211','1006217','1006224','1006225','1006226','1006227','1006228','1006230','1005681','1005680','1005550','1005724','1005755','1005723','1005728','1005387','1006139','1006145','1006146','1006150','1006151','1006170','1006171','1006136','1006138','1006152','1006153','1006172','1006177','1006179','1006192','1006205','1006210','1005767','1004896','1005676','1005749','1005762','1005803','1005841','1005763','1005775','1005867','1006134','1006137','1006147','1006148','1006149','1006243','1006249','1006241','1006254','1006257','1006259','1006301','1006315','1006326','1006335','1006346','1006359','1006361','1006368','1006370','1006379','1006283','1006295','1006323','1006332','1006344','1006345','1006353','1006357','1006372','1006387','1006393','1006284','1006286','1006298','1006302','1006314','1006316','1006317','1006318','1006324','1006325','1006333','1006349','1006351','1006355','1006360','1006375','1006376','1006377','1006380','1006396','1006285','1006293','1006294','1006311','1006313','1006327','1006331','1006342','1006347','1006348','1006362','1006367','1006385','1006395','1006398','1006399','1006400','1006322','1006328','1006329','1006352','1006354','1006358','1006363','1006365','1006381','1006383','1006402','1006482','1006595','1006605','1006624','1006634','1006635','1006651','1006652','1006653','1006656','1006660','1006463','1006490','1006603','1006617','1006619','1006623','1006646','1006647','1006650','1006654','1006662','1006474','1006477','1006491','1006626','1006264','1006641','1006661','1006663','1006464','1006476','1006485','1006276','1006505','1006594','1006598','1006601','1006452','1006478','1006575','1006602','1006606','1006608','1006611','1006613','1006614','1006618','1006621','1006632','1006497','1006507','1006546','1006547','1006574','1006599','1006600','1006609','1006610','1006436','1006475','1006484','1006548','1006607','1006612','1006616','1006622','1006625','1006459','1006627','1006628','1006633','1006640','1006642','1006643','1006645','1006648','1006649','1006677','1006679','1006705','1006707','1006733','1006764','1006784','1006800','1006801','1006809','1006839','1006857','1006668','1006709','1006786','1006790','1006811','1006818','80088','1006836','1006837','1006838','1006849','1006853','1006672','1006675','1006676','1006739','1006755','1006777','1006803','1006812','1006816','1006835','1006843','1006850','1006706','1006732','1006736','1006762','1006763','1006765','1006767','1006768','1006778','1006788','1006792','1006831','1006834','80086','80087','1006844','1006847','1006671','1006678','1006734','1006738','1006741','1006742','1006749','1006756','1006760','1006766','1006780','1006785','1006701','1006740','1006748','1006757','1006776','1006787','1006789','1006274','1006793','1006797','1006802','1006817','1006820','1006824','1006825','1006829','1006832','1006833','1005192','1006842','1006845','1001825','1002961','1006223','1004554','1004052','1000509','1002966','1001737','1001819','1002556','1005784','1004797','1001633','1002063','1002026','1004824','1000754','1002184','1004259','1002718','1006846','1006848','1006673','1006674','1006708','1006743','1006746','1006752','1006753','1006761','1006775','1006810','1006813','1006821','1006840','1006841','1006851','1006852','1006854','1006856','1005071','1005748','1006118','1006356','11017','1001053','1002140','1002669','1003601','1004035','1003434','1005182','1004836','1005079','1005752','1005766','1004359','1006206','1005702','1006639','1006492','1006498','1006699','1006698','1006759','1006728','1006758','1006808','1006735','1006815','1000023','1005920','1005367','1003420','1006114','1006115','1006117','1006197','1006200','1006234','1006339','1006378','1006299','1006369','1006336','1006338','1006364','1006373','1006717','1006770','1006772','1006715','1006798','1006710','1006779','1006855','1006716','1006711','1006718','1006719','1006712','1006769','1006713','1006714','1006773','1002042','1002347','1002150','10937','10530','1002434','1002685','1001795','1000230','1000908','1003633','10572','1002103','1005690','1001779','1005042','1006130','1006141','1006160','1006161','1004503','1001957','1005047','1002258','1006202','1006203','1006204','1004791','1001247','1003515','1005040','1004871','1002029','1005689','1003903','1006132','1006155','1006253','1006251','1006321','1006309','1006391','1006312','1006320','1006310','1006502','1006512','1006479','1006489','1006496','1006522','1006506','1006593','1006493','1006521','1006450','1006480','1006481','1006495','1006449','1006447','1006461','1006822','1006702','1006731','1006745','1006730','1006782','1006791','1006703','1006823','1006827','1006828','1006704','1006729','1006774','1006781','1006744','1006826','1006830','1000016','1000150','1000887','1003122','1003233','1003247','1001331','1001924','1002069','1002239','1002763','1002877','1002880','1003784','1004269','1004272','1004302','1004482','1003354','1003410','1003423','1005214','1005258','1004658','1004696','1004781','1004848','1005522','1005923','1005924','1004766','1001480','1001521','1001070','1001486','1001513','1001497','10434','1000619','1002242','10422','1001516','10370','1002845','1003113','1004180','1004893','1005092','1005300','1005339','1005340','1005382','1005386','1005509','1005527','1005528','1005547','1005674','1005698','1005765','1005848','1006021','1006024','1006047','1006048','1006100','1006167','1006486','1006487','1006596','1006597','1006655','1006669','1006683','1006737','1006783','1006814','1004758','1004759','1004921','1005072','1005925','1005928','1005932','1005933','1005967','1005968','1005969','1005937','1005938','1005941','1005942','1005944','1005947','1005970','1005929','1005935','1005936','1005940','1005945','1005946','1005966','1006050','1006099','1006110','1006062','1005474','1006053','1005462','1005473','1005802','1005348','1005471','1005780','1005470','1005792','1005466','1005807','1005524','1005464','1005461','1005469','1004582','1005463','1005467','1006154','1006247','1006236','1006238','1006237','1006235','1006248','1006233','1006303','1006423','1006514','1006517','1006518','1006526','1006604','1006483','1006503','1006535','1006538','1006551','1006510','1006532','1006533')

        --emp.emp_id in ('1005306','1005211','1005152')
        --AND emp.type = 'Fulltime'
        -- AND emp.emp_id in ('1000913','1002220','1002610','1002815','1005578','1006192','1006249','1006293','1000880','1001977','1002997','1003903','1005075','1005103','1005110','1005375','1005507','1005577','1005889','1005911','1006004','1006016','1006044','1006153','1006218','1006230','10599','10707','10790','1000387','1000469','1000527','1000756','1000989','1001077','1001162','1001491','1001633','1001634','1001895','1001924','1001971','1002152','1002159','1002294','1002296','1002332','1002432','1002561','1002585','1002682','1002685','1002791','1002837','1002934','1003132','1003421','1003540','1003626','1003832','1003833','1003904','1004006','1004192','1004269','1004308','1004451','1004457','1004478','1004480','1004482','1004526','1004700','1004781','1004786','1004878','1004972','1005010','1005011','1005058','1005072','1005076','1005083','1005094','1005102','1005122','1005138','1005206','1005252','1005306','1005475','1005508','1005530','1005531','1005557','1005573','1005632','1005718','1005720','1005732','1005752','1005766','1005840','1005860','1005869','1005870','1005872','1005873','1005891','1005907','1005917','1005965','1005995','1006009','1006014','1006017','1006019','1006038','1006040','1006050','1006065','1006080','1006089','1006107','1006110','1006179','1006212','1006257','1006274','1006278','1006279','1006361','1006502','1006546','1006547','1006593','1006626','1006642')
        --AND emp.emp_id in ('1005713','1006151','1005206')
        --emp.emp_id in ('1005385','1004832','1005384','1005324','1005386','1006646','1006683','1006658','1006479','1006024','1006021','1005528','1005527','1005547','1005765','1005698','1005382','1006167','1006596','1006597','1005340','1005339','1006486','1006487','1005674','1004896','1004382','1004619','1004702','1005299','1005293','1004071','1005300','1005296','1005803','1005387','1006070','1005388','1005676','1006047','1006048','1006079')

         emp.salary_status = 'Active'
        AND emp.project_id = '$project'
        ");

        // dd($query);


        $record = '';
        $exempt = '';
        foreach ($query as $row) {

            if ($row->att_exemption == 'Y') {
                $exempt = '<span class="btn btn-xs btn-outline-info">' . $row->att_exemption . '</span>';
            } else {
                $exempt = '<span class="btn btn-xs btn-outline-warning">' . $row->att_exemption . '</span>';
            }
            $pend_leaves = (int) $row->pending_leaves;
            $total_leave_applied = $row->casual_leave + $row->earned_leave + $row->leave_wop + $row->study_leave_wop + $row->maternity_leave_wop + $row->duty_leave + $pend_leaves;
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
                            <td>' . $total_hrs_worked . '</td>
                        </tr>';
        }

        // return array($record, serialize($query));
        // Return the generated data and serialized query
        return response()->json([
            'status' => 'success',
            'data' => $record,
            'query' => serialize($query)
        ]);
    }

    public function dataProcessProjectWise(Request $request)
    {

        $dataSet = unserialize($request->input('processData'));
        $start_date = date('d-M-y', strtotime($request->input('start_date')));
        $end_date = date('d-M-y', strtotime($request->input('end_date')));
        $created_at = date('d-M-y');
        $firstDay = Carbon::createFromFormat('d-M-y', $end_date)->firstOfMonth()->format('d-M-y');
        $lastDay = Carbon::createFromFormat('d-M-y', $end_date)->lastOfMonth()->format('d-M-y');
        $diff = strtotime($end_date) - strtotime($start_date);
        $total_days = $diff / 86400 + 1;
        $exempt = '';
        $userprofile = session()->get('userinfo');
        $login_userid = $userprofile->emp_id;
        $salary_month = Carbon::now('Asia/Karachi')->endOfMonth()->format('d-M-y');

        $taxslabDate = DB::table('ums_taxslab')->select('*')->where('status', 'ACTIVE')->first();
        $current_month = Carbon::now('Asia/Karachi')->subMonths(1);

        $year_start_month = date('Y-m-d', strtotime($taxslabDate->from_date));
        $year_end_month = date('Y-m-d', strtotime($taxslabDate->to_date));
        $monthDifference = $current_month->diffInMonths($year_end_month);
        foreach ($dataSet as $row) {
            //Salary Start
            $get_emp_payroll_info = DB::table('emp_payroll_information')->where('emp_id', $row->emp_id)->first();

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
            $postT['ALL_SPECIAL_ALLOWANCE'] = $get_emp_payroll_info->special_allow;
            $postCA['ALL_ADDITIONAL'] = $get_emp_payroll_info->additional;
            $postCA['OTFIXED_ALLOW'] = $get_emp_payroll_info->otfixed_allow;
            $postCA['HOUSE_RENTREIMBURS'] = $get_emp_payroll_info->house_rentreimburs;
            $postCA['mphil'] = $get_emp_payroll_info->mphil;
            $postCA['total_constantallowances'] = $get_emp_payroll_info->mphil + $get_emp_payroll_info->house_rentreimburs + $get_emp_payroll_info->otfixed_allow + $get_emp_payroll_info->additional + $get_emp_payroll_info->special_allow + $get_emp_payroll_info->comm_allow + $get_emp_payroll_info->transport_reimburs + $get_emp_payroll_info->conveyance;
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
            $actual_gross = $basicSalary + $medical + $houseRent + $utility +
                $nonPractising + $orderly + $entertainment +
                $seniorPost + $specialPay + $phd +
                $dearness + $opportunity;
            //Salary End

            if ($row->att_exemption == 'Y') {
                $exempt = $row->att_exemption;
            } else {
                $exempt = $row->att_exemption;
            }
            $pend_leaves = (int) $row->pending_leaves;
            $total_leave_applied = $row->casual_leave + $row->earned_leave + $row->leave_wop + $row->study_leave_wop + $row->maternity_leave_wop + $row->duty_leave + $pend_leaves;
            $total_worked_days = $row->day_present + $row->short_leave;
            $total_working_days = $total_days - $row->day_off - $row->holiday;
            $totalCalculation = $total_worked_days + $row->holiday + $total_leave_applied + $row->day_off + $row->extra_days;
            $deduction = $total_days - $totalCalculation;
            // dd($total_days,$totalCalculation,$pend_leaves);
            // dd('aa');
            $currentDate = Carbon::now();
            // Get the number of days in the current month
            $daysInMonth = $currentDate->daysInMonth;

            $per_day = $actual_gross / $total_days;
            $per_day_final = round($per_day);
            //$per_day_final = number_format($per_day, 2);
            $ded_tot = $per_day * $deduction;
            $ded_tot_final = round($ded_tot);

            if ($ded_tot_final < 0 || $request->lwop_deduction == "no") {
                $ded_tot_final = 0;
            }

            $lastInsertedId = DB::table("payrollcalcprojwise")->insertGetId([
                'EMP_ID' => $row->emp_id,
                'GRADE' => $row->grade,
                'EXEMPT' => $exempt,
                'EMP_NAME' => $row->emp_name,
                'DESIG' => $row->designation_id,
                'DEPART' => $row->department_id,
                'FACULTY' => $row->faculty_id,
                'TOTAL_WORKED_DAYS_PRESENT' => $total_worked_days,
                'TOTAL_WORKED_DAYS' => $total_worked_days,
                'DAY_ABSENT' => $row->day_absent,
                'EXTRA_DAYS' => $row->extra_days,
                'TOTAL_LEAVE_APPLIED' => $total_leave_applied,
                'TOTAL_WORKING_DAYS' => $total_working_days,
                'DAY_OFF' => $row->day_off,
                'HOLIDAY' => $row->holiday,
                'CASUAL_LEAVE' => $row->casual_leave,
                'earned_leave' => $row->earned_leave,
                'LEAVE_WOP' => $row->leave_wop,
                'STUDY_LEAVE_WOP' => $row->study_leave_wop,
                'MATERNITY_LEAVE_WOP' => $row->maternity_leave_wop,
                'DUTY_LEAVE' => $row->duty_leave,
                'PENDING_LEAVES' => $row->pending_leaves,
                'TOTAL_DAYS' => $total_days,
                'GROSS_SALARY' => $get_emp_payroll_info->gross_pay,
                'PER_DAY_SALARY' => $per_day_final,
                'DEDUCTION' => $ded_tot_final,
                'PROJECT_ID' => $row->project_id,
                'SALARY_MONTH' => $salary_month,
                'ded_days' => $deduction,
                'start_date' => $start_date,
                'end_date' => $end_date,
                'created_at' => $created_at
            ]);

            //Salary Breakup $row->emp_id
            $emp = DB::table('employees')
                ->select('*')
                ->where('emp_id', '=', $row->emp_id)
                ->where('salary_status', '=', 'Active')
                ->first();

            // $nature = DB::table('appointment_nature')
            //     ->select('APPOINTMENT_NATURE')
            //     ->where('appointment_nature_id', $emp->appointment_nature_id)
            //     ->first();

            $grade = $emp->grade;
            $payscale = $emp->payscale;

            // $deduction = DB::table('ums_employees_deduction')
            //     ->select('*')
            //     ->join('emp_deduction', 'ums_employees_deduction.deduction_id', '=', 'emp_deduction.deduction_id')
            //     ->where('ums_employees_deduction.emp_id', '=', $row->emp_id)
            //     ->get();

            // Loan Work Start
            // $loans = DB::table('ums_pfbal as pf')
            // ->join('ums_pfadj as adj', function($join) {
            //     $join->on('pf.emp_code', '=', 'adj.emp_code')
            //          ->on('pf.type', '=', 'adj.type');
            // })
            // ->select(
            //     'pf.sdate',
            //     'pf.edate',
            //     'pf.tmonth',
            //     'pf.type',
            //     'pf.inst',
            //     'pf.tloan',
            //     DB::raw('SUM(adj.adjamt) as total_adjamt')
            // )
            // ->groupBy(
            //     'pf.sdate',
            //     'pf.edate',
            //     'pf.tmonth',
            //     'pf.type',
            //     'pf.inst',
            //     'pf.tloan'
            // )
            // ->having('pf.tloan', '!=', DB::raw('SUM(adj.adjamt)'))
            // ->get();


            // $loans = DB::table('ums_pfbal')
            //     ->select('sdate', 'edate', 'tmonth', 'type', 'inst', 'tloan')
            //     ->where('emp_code', $row->emp_id)
            //     ->get();

            // foreach ($loans as $loan) {
            //     $sdate = date('Y-m-d', strtotime($loan->sdate));
            //     $loanCount = DB::table('ums_pfadj')
            //         ->where('emp_code', $row->emp_id)
            //         ->where('sdate', $sdate)
            //         ->where('type', $loan->type)
            //         ->count();

            //     $loanAmount = DB::table('ums_pfadj')
            //         ->where('emp_code', $row->emp_id)
            //         ->where('sdate', $sdate)
            //         ->where('type', $loan->type)
            //         ->sum('adjamt');
            //     if ($loanAmount == $loan->tloan) {
            //     } else {


            //         $deduction = 0;
            //         if (($loanCount + 1) == $loan->tmonth || ($loanAmount != $loan->tloan && $loanCount >= $loan->tmonth)) {
            //             $deduction = round($loan->tloan - $loanAmount);
            //         } elseif ($loanCount < $loan->tmonth) {
            //             $deduction = $loan->inst;
            //         }

            //         $remarks = '';
            //         if ($loan->type == 'P') {
            //             $remarks = 'PF Loan ADJUSTMENT FOR THE MONTH OF ' . date('M') . ', ' . date('Y');
            //         } elseif ($loan->type == 'O') {
            //             $remarks = 'Other Loan ADJUSTMENT FOR THE MONTH OF ' . date('M') . ', ' . date('Y');
            //         }

            //         if ($deduction > 0) {
            //             $deductionId = ($loan->type == 'P') ? 11 : (($loan->type == 'O') ? 13 : null);
            //             if ($deductionId) {
            //                 DB::table('ums_employees_deduction')->insert([
            //                     'emp_id' => $row->emp_id,
            //                     'amount' => $deduction,
            //                     'net_amount' => $deduction,
            //                     'deduction_id' => $deductionId,
            //                     'created_by' => $login_userid,
            //                     'created_date' => date('Y-m-d'),
            //                     'issue_date' => date('Y-m-d'),
            //                     'loan_sdate' => $sdate
            //                 ]);

            //                 DB::table('ums_pfadj')->insert([
            //                     'emp_code' => $row->emp_id,
            //                     'type' => $loan->type,
            //                     'sdate' => $sdate,
            //                     'adjdate' => date('Y-m-d'),
            //                     'adjamt' => $deduction,
            //                     'remarks' => $remarks
            //                 ]);
            //             }
            //         }
            //     }
            // }

            // Loan Work End

            $deduction = DB::table('ums_employees_deduction')
                ->select('emp_deduction.deduction_name', 'ums_employees_deduction.emp_id', DB::raw('SUM(ums_employees_deduction.net_amount) as total_net_amount'))
                ->join('emp_deduction', 'ums_employees_deduction.deduction_id', '=', 'emp_deduction.deduction_id')
                ->where('ums_employees_deduction.emp_id', '=', $row->emp_id)
                ->groupBy('emp_deduction.deduction_name', 'ums_employees_deduction.emp_id')
                ->get();

            // dd('aa');


            $deductionTotal = 0;
            foreach ($deduction as $deduct) {
                $deductionTotal += round($deduct->total_net_amount);
            }

            $post['STATUS'] = $emp->salary_status;
            $post['BANK_NAME'] = $emp->bank_title;
            $post['ACCOUNT_CAT'] = $emp->account_type;
            $post['ACCOUNT_NO'] = $emp->account_no;
            $post['SALARY_CODE'] = $emp->grade;
            $post['FACULTY_CODE'] = $emp->ums_institute;
            // $post['APP_NATURE'] = $nature->appointment_nature;
            //$post['GROSS'] = $emp->gross_salary;
            $allowances = 0;
            $postCA['TOTAL_GROSS_INCLUDING_OT'] = $get_emp_payroll_info->gross_pay;
            $postD = [];
            $lwop_1 = 0;
            $auto_lwop = 0;
            foreach ($deduction as $deduct) {
                $deductionHead = $deduct->deduction_name;

                if ($deductionHead == "Medical Insurance" && $deduct->emp_id == $row->emp_id) {

                    $postD['MEDICAL_INSUR'] = round($deduct->total_net_amount);
                }

                if ($deductionHead == "Provident Fund" && $deduct->emp_id == $row->emp_id) {

                    $postD['PF_EMPCONT'] = round($deduct->total_net_amount);
                }

                if ($deductionHead == "Advance Salary" && $deduct->emp_id == $row->emp_id) {

                    $postD['ADVANCE_SAL'] = round($deduct->total_net_amount);
                }

                if ($deductionHead == "Other Salary Deduction" && $deduct->emp_id == $row->emp_id) {

                    $postD['OTHER_SALARY_DED'] = round($deduct->total_net_amount);
                }

                if ($deductionHead == "Pick and Drop Deduction" && $deduct->emp_id == $row->emp_id) {

                    $postD['DED_PICK_DROP'] = round($deduct->total_net_amount);
                }

                if ($deductionHead == "Other Deduction" && $deduct->emp_id == $row->emp_id) {

                    $postD['OTHERS_DED'] = round($deduct->total_net_amount);
                }

                if ($deductionHead == "PF Loan" && $deduct->emp_id == $row->emp_id) {

                    $postD['PF_LOAN_DED'] = round($deduct->total_net_amount);
                }

                if ($deductionHead == "Other Loan" && $deduct->emp_id == $row->emp_id) {

                    $postD['OTHER_LOAN_DED'] = round($deduct->total_net_amount);
                }

                if ($deductionHead == "Education Fee" && $deduct->emp_id == $row->emp_id) {

                    $postD['EDUCATIONAL_FEE'] = round($deduct->total_net_amount);
                }

                if ($deductionHead == "Without Pay" && $deduct->emp_id == $row->emp_id) {

                    $postD['lwop'] = round($deduct->total_net_amount);
                    $lwop_1 += round($deduct->total_net_amount);
                }

                if (!empty($postD)) {
                    DB::table('payrollcalcprojwise')->where('id', $lastInsertedId)->update($postD);
                }
            }

            // PF Calculation
            $pf_calc = isset($get_emp_payroll_info->basic_salary) ? ($get_emp_payroll_info->basic_salary * 10 / 100) : 0;
            // PF Calculation

            if ($get_emp_payroll_info->pf_status == "1") {
                $deductionTotal += $pf_calc;
                $postD['pf_empcont'] = $pf_calc;
            }

            if ($get_emp_payroll_info->medical_insurance > 0) {
                $deductionTotal += $get_emp_payroll_info->medical_insurance;
            }


            $joining_date = $emp->initial_joining_date;
            $current_month = Carbon::now('Asia/Karachi')->subMonths(1);

            $act_gross = $actual_gross;

            if ($row->att_exemption == 'N') {
                $dedAmount = $act_gross - $ded_tot_final - $deductionTotal;
                $auto_lwop = $ded_tot_final;
            } elseif ($row->att_exemption == 'Y') {
                $dedAmount = $act_gross - $deductionTotal;
            } else {
                $auto_lwop = 0;
            }

            if ($auto_lwop < 0) {
                $auto_lwop = 0;
            }

            $lwop_1 += $auto_lwop;
            // For without deduction uncommit it
            // $dedAmount = $act_gross - $deductionTotal;

            // $otherRemu = DB::select("select * from supp_sal where emp_code = '".$row->emp_id."' ");
            $otherRemu = DB::select("
            SELECT emp_code,type, SUM(supamt) AS total_supamt
            FROM supp_sal
            WHERE emp_code = '" . $row->emp_id . "'
            GROUP BY emp_code,type");


            $remuTotal = 0;
            foreach ($otherRemu as $ort) {
                $remuTotal += $ort->total_supamt;
            }

            $postD['total_otremun_allow'] = $remuTotal;
            $postD['total_grossincluding_ot'] = $remuTotal + $get_emp_payroll_info->gross_pay; //Not Actual Gross
            /* Other Remu */
            $postRemu = [];
            foreach ($otherRemu as $or) {

                $orHead = $or->type;

                if ($orHead == "VISITING" && $or->emp_code == $row->emp_id) {

                    $postRemu['VISITING'] = $or->total_supamt;
                }

                if ($orHead == "EXAMINATION" && $or->emp_code == $row->emp_id) {

                    $postRemu['EXAMINATION'] = $or->total_supamt;
                }

                if ($orHead == "HOUSE_OFFICERS" && $or->emp_code == $row->emp_id) {

                    $postRemu['HOUSE_OFFICERS'] = $or->total_supamt;
                }

                if ($orHead == "FCPS" && $or->emp_code == $row->emp_id) {

                    $postRemu['FCPS'] = $or->total_supamt;
                }

                if ($orHead == "TRAINEE" && $or->emp_code == $row->emp_id) {

                    $postRemu['TRAINEE'] = $or->total_supamt;
                }

                if ($orHead == "DAILY_WAGES" && $or->emp_code == $row->emp_id) {

                    $postRemu['DAILY_WAGES'] = $or->total_supamt;
                }

                if ($orHead == "OVERTIME" && $or->emp_code == $row->emp_id) {

                    $postRemu['OVERTIME'] = $or->total_supamt;
                }

                if ($orHead == "INCREMENT_ARREARS" && $or->emp_code == $row->emp_id) {

                    $postRemu['INCREMENT_ARREARS'] = $or->total_supamt;
                }

                if ($orHead == "OTHER_ALLOWANCES" && $or->emp_code == $row->emp_id) {

                    $postRemu['OTHER_ALLOWANCES'] = $or->total_supamt;
                }

                if ($orHead == "TRANSPORT_ALLOWANCE" && $or->emp_code == $row->emp_id) {

                    $postRemu['TRANSPORT_ALLOWANCE'] = $or->total_supamt;
                }

                if ($orHead == "ALL_SUPP" && $or->emp_code == $row->emp_id) {

                    $postRemu['ALL_SUPP'] = $or->total_supamt;
                }

                /* Following columns are not availabe in table */
                if ($orHead == "gratuity" && $or->emp_code == $row->emp_id) {

                    $postRemu['GRATUITY'] = $or->total_supamt;
                }

                if ($orHead == "leave_encashment" && $or->emp_code == $row->emp_id) {

                    $postRemu['LEAVE_ENCASHMENT'] = $or->total_supamt;
                }

                if (!empty($postRemu)) {
                    DB::table('payrollcalcprojwise')->where('id', $lastInsertedId)->update($postRemu);
                }
            }

            // Tax Start
            $gr_pay = $get_emp_payroll_info->gross_pay;

            // Tax Addition
            $taxslab = DB::select("SELECT *
            FROM ums_taxslab
            WHERE status = 'ACTIVE'");

            // $yearStartHistory = '2024-07-01';
            //     $yearEndHistory = '2025-06-30';
            $yearStartHistory = date('Y-m-d', strtotime($taxslab[0]->from_date));
            $yearEndHistory = date('Y-m-d', strtotime($taxslab[0]->to_date));

            $sal_history = DB::select("SELECT SUM(all_supp) as all_supp,
            SUM(basic) as basic,
            SUM(all_medical) as all_medical,
            SUM(all_hrent) as all_hrent,
            SUM(all_utility) as all_utility,
            SUM(all_nonprac) as all_nonprac,
            SUM(all_orderly) as all_orderly,
            SUM(all_enter) as all_enter,
            SUM(all_senpost) as all_senpost,
            SUM(all_other) as all_other,
            SUM(all_phd) as all_phd,
            SUM(all_dear) as all_dear,
            SUM(all_opp) as all_opp,
            SUM(all_convey) as all_convey,
            SUM(transport_reimburs) as transport_reimburs,
            SUM(all_transp) as all_transp,
            SUM(all_special_allowance) as all_special_allowance,
            SUM(all_additional) as all_additional,
            SUM(all_other_fixed_allowance) as all_other_fixed_allowance,
            SUM(house_rent_reimburs) as house_rent_reimburs,
            SUM(all_mphil) as all_mphil,
            SUM(examination) as examination,
                SUM(visiting) as visiting,SUM(house_officers) as house_officers,SUM(house_officers) as house_officers,SUM(fcps) as fcps,
                SUM(trainee) as trainee,SUM(daily_wages) as daily_wages,SUM(overtime) as overtime
                ,SUM(transport_allowance) as transport_allowance,SUM(increment_arrears) as increment_arrears
                ,SUM(gratuity) as gratuity
                ,SUM(leave_encashment) as leave_encashment
                ,SUM(other_allowances) as other_allowances,SUM(ded_lwop) as ded_lwop,
                count(*) as total_sprocess
                            FROM new_wal_history
                            WHERE payroll_date BETWEEN '" . $yearStartHistory . "' AND '" . $yearEndHistory . "'
                            AND emp_code = '" . $row->emp_id . "' ");


            // Initialize the previous_gross_salary variable
            $previous_gross_salary = 0;

            // Check if the query returned results
            if (!empty($sal_history)) {
                $salaryData = $sal_history[0];

                // Calculate the total salary
                $previous_gross_salary =
                    $salaryData->basic +
                    $salaryData->all_medical +
                    $salaryData->all_hrent +
                    $salaryData->all_utility +
                    $salaryData->all_nonprac +
                    $salaryData->all_orderly +
                    $salaryData->all_enter +
                    $salaryData->all_senpost +
                    $salaryData->all_other +
                    $salaryData->all_phd +
                    $salaryData->all_dear +
                    $salaryData->all_opp +
                    $salaryData->all_convey +
                    $salaryData->transport_reimburs +
                    $salaryData->all_transp +
                    $salaryData->all_special_allowance +
                    $salaryData->all_additional +
                    $salaryData->all_other_fixed_allowance +
                    $salaryData->house_rent_reimburs +
                    $salaryData->all_mphil; // Subtract deductions
            }

            // NEW CODE START
            $previous_cal_s = $previous_gross_salary;
            $current_cal_s = $gr_pay * $monthDifference;
            // NEW CODE END
            // Tax Addition
            $taxAbleSalary = $previous_cal_s + $current_cal_s;
            // $taxAbleSalary = $gr_pay * ($monthDifference + $sal_history[0]->total_sprocess); //old code
            // $taxAbleSalary = $gr_pay * ($monthDifference + $sal_history[0]->total_sprocess + 1); //uncommitt if run previous month payroll

            // $taxAbleSalary = $gr_pay*(11+$sal_history[0]->total_sprocess);

            $taxAbleSalary_forSalarySlab = $taxAbleSalary + $remuTotal - $lwop_1 + $sal_history[0]->all_supp +
                $sal_history[0]->examination +
                $sal_history[0]->visiting +
                $sal_history[0]->house_officers +
                $sal_history[0]->fcps +
                $sal_history[0]->trainee +
                $sal_history[0]->daily_wages +
                $sal_history[0]->overtime +
                $sal_history[0]->transport_allowance +
                $sal_history[0]->increment_arrears +
                $sal_history[0]->gratuity +
                $sal_history[0]->leave_encashment +
                $sal_history[0]->other_allowances -
                $sal_history[0]->ded_lwop;


            $taxslab = DB::select("SELECT *
                            FROM ums_taxslab
                            WHERE $taxAbleSalary_forSalarySlab BETWEEN FROM_AMOUNT AND TO_AMOUNT
                            AND status = 'ACTIVE'");


            if (!empty($taxslab)) {
                $yearStartHistory = date('Y-m-d', strtotime($taxslab[0]->from_date));
                $yearEndHistory = date('Y-m-d', strtotime($taxslab[0]->to_date));

                $sal_history = DB::select("SELECT SUM(ded_itax) as tax_already_paid
                            FROM new_wal_history
                            WHERE payroll_date BETWEEN '" . $yearStartHistory . "' AND '" . $yearEndHistory . "'
                            AND emp_code = '" . $row->emp_id . "' ");
            }


            if (!empty($taxslab) && isset($taxslab[0])) {
                //$postTAX['TAXABLE_SALARY'] = $taxAbleSalary;
                $postTAX['TAXABLE_SALARY'] = $taxAbleSalary_forSalarySlab - ($taxslab[0]->from_amount - 1);
                $postTAX['TAX_RATE'] = $taxslab[0]->tax_rate;

                //$yearlyAmount = $taxslab[0]->exceeding_amount / 100 * $postTAX['TAX_RATE'] ;
                $yearlyAmount = $postTAX['TAXABLE_SALARY'] / 100 * $postTAX['TAX_RATE'];


                $postTAX['YEARLY_TAX'] = $yearlyAmount + $taxslab[0]->fixed_tax;
                //$postTAX['YEARLY_TAX'] = $taxslab[0]->exceeding_amount/100*$postTAX['TAX_RATE'];


                if ($row->rebate == 1) {
                    $postTAX['TAX_REBATE_AMOUNT'] = $postTAX['YEARLY_TAX'] / 100 * $taxslab[0]->tax_rebate;
                    $postTAX['CUMULATIVE_TAX_DED'] = $postTAX['YEARLY_TAX'] - $postTAX['TAX_REBATE_AMOUNT'];
                } else {
                    $postTAX['TAX_REBATE_AMOUNT'] = 0;
                    $postTAX['CUMULATIVE_TAX_DED'] = $postTAX['YEARLY_TAX'];
                }

                if (isset($row->tax_credit)) {
                    $postTAX['TAX_CREDIT_AMOUNT'] = $postTAX['YEARLY_TAX'] / 100 * $taxslab[0]->tax_creadit;
                    $postTAX['CUMULATIVE_TAX_DED'] = $postTAX['CUMULATIVE_TAX_DED'] - $postTAX['TAX_CREDIT_AMOUNT'];
                } else {
                    $postTAX['TAX_CREDIT_AMOUNT'] = 0;
                    $postTAX['CUMULATIVE_TAX_DED'] = $postTAX['CUMULATIVE_TAX_DED'];
                }
                if (!empty($taxslab)) {
                    $lessTaxPaid = $postTAX['CUMULATIVE_TAX_DED'] - $sal_history[0]->tax_already_paid;
                } else {
                    $lessTaxPaid = $postTAX['CUMULATIVE_TAX_DED'];
                }
                //dd($lessTaxPaid);

                $postTAX['MONTHLY_TAX'] = $lessTaxPaid / $monthDifference;
                // $postTAX['MONTHLY_TAX'] = $lessTaxPaid/11;

                if ($postTAX['MONTHLY_TAX'] < 0) {
                    $postTAX['MONTHLY_TAX'] = 0;
                }


                // dd($postTAX['MONTHLY_TAX'],$lessTaxPaid,$monthDifference);
                //dd($sal_history[0]->tax_already_paid);
            } else {
                // Handle case where no tax slab is found
                $postTAX['TAXABLE_SALARY'] = $taxAbleSalary;
                $postTAX['TAX_RATE'] = 0;
                $postTAX['YEARLY_TAX'] = 0;
                $postTAX['MONTHLY_TAX'] = 0;
            }
            // Tax End
            // dd($taxAbleSalary,$taxslab[0]->tax_rate,$postTAX['MONTHLY_TAX'],$lessTaxPaid,$monthDifference,$sal_history[0]->tax_already_paid,$postTAX['CUMULATIVE_TAX_DED'],$postTAX['YEARLY_TAX'],$taxAbleSalary_forSalarySlab);
            $postTAX['DED_ITAX'] = $postTAX['MONTHLY_TAX'];
            $postTAX['TOTAL_DEDUCTIONS'] = $deductionTotal + $postTAX['MONTHLY_TAX'] + $auto_lwop;
            $postTAX['NET_SALARY'] = $get_emp_payroll_info->gross_pay + $remuTotal - $deductionTotal - $auto_lwop;
            //- $advanceSalary[0]->inst

            $gl_emp_info = DB::table('gl_emp_info_payroll')
                ->where('emp_id', $row->emp_id)
                ->first();
            if ($get_emp_payroll_info->eobi_status == "1") {
                $eobiTotal = $pf_calc;
            } else {
                $eobiTotal = 0;
            }
            DB::table('payrollcalcprojwise')->where('id', $lastInsertedId)
                ->update([
                    'gross_salary' => $actual_gross,
                    'per_day_salary' => $per_day_final,
                    'basic' => $get_emp_payroll_info->basic_salary,
                    'medical' => $get_emp_payroll_info->medical,
                    'house_rent' => $get_emp_payroll_info->house_rent,
                    'utility' => $get_emp_payroll_info->utility,
                    'all_non_prac' => $get_emp_payroll_info->non_practising,
                    'all_orderly' => $get_emp_payroll_info->orderly,
                    'all_enter' => $get_emp_payroll_info->entertainment,
                    'all_sen_post' => $get_emp_payroll_info->senior_post,
                    'all_other' => $get_emp_payroll_info->special_pay,
                    'all_phd' => $get_emp_payroll_info->phd,
                    'all_dear' => $get_emp_payroll_info->dearness,
                    'opportunity' => $get_emp_payroll_info->opportunity,
                    'actual_gross' => $actual_gross,
                    'all_convey' => $get_emp_payroll_info->conveyance,
                    'transport_reimburs' => $get_emp_payroll_info->transport_reimburs,
                    'all_transp' => $get_emp_payroll_info->comm_allow,
                    'all_special_allowance' => $get_emp_payroll_info->special_allow,
                    'all_additional' => $get_emp_payroll_info->additional,
                    'all_other_fixed_allow' => $get_emp_payroll_info->otfixed_allow,
                    'house_rent_reimburs' => $get_emp_payroll_info->house_rentreimburs,
                    'all_mphil' => $get_emp_payroll_info->mphil,
                    'total_constant_allowances' => $get_emp_payroll_info->mphil + $get_emp_payroll_info->house_rentreimburs + $get_emp_payroll_info->otfixed_allow + $get_emp_payroll_info->additional + $get_emp_payroll_info->special_allow + $get_emp_payroll_info->comm_allow + $get_emp_payroll_info->transport_reimburs + $get_emp_payroll_info->conveyance,
                    'gross' => $get_emp_payroll_info->gross_pay,
                    'total_gross_including_ot' => $remuTotal + $get_emp_payroll_info->gross_pay,
                    'ded_itax' => round($postTAX['MONTHLY_TAX']),
                    'total_deductions' => round($deductionTotal + $postTAX['MONTHLY_TAX'] + $auto_lwop),
                    'net_salary' => round($get_emp_payroll_info->gross_pay + $remuTotal - $deductionTotal - $postTAX['MONTHLY_TAX'] - $auto_lwop),
                    'status' => $emp->salary_status,
                    'bank_name' => $gl_emp_info->bank_name,
                    'account_no' => $gl_emp_info->account_no,
                    'account_type' => $gl_emp_info->account_type,
                    'cnic' => $gl_emp_info->cnic,
                    'phone' => $gl_emp_info->phone,
                    'email' => $gl_emp_info->email,
                    'address' => $gl_emp_info->address,
                    'faculty_code' => $emp->ums_institute,
                    'app_nature' => $gl_emp_info->app_nature,
                    'ntn_no' => $gl_emp_info->ntn_no,
                    'pf_loan_ded' => $pf_calc,
                    'pf_empcont' => $eobiTotal,
                    'medical_insur' => $get_emp_payroll_info->medical_insurance,
                    'lwop' => $lwop_1
                ]);

            //Salary Breakup
            // EOBI CHECK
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
            $project_array[] = $row->project_id;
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
        if (Auth::user()->department_id == 206 || Auth::user()->department_id == 201) {
            $employees = DB::table('employees as e')->select('e.emp_id','e.emp_name','a.designation','d.department_name')
            ->leftJoin('emp_designation as a', 'a.designation_id', '=', 'e.designation_id') // Join with projects table
            ->leftJoin('departments as d', 'd.department_id', '=', 'e.department_id') // Join with projects table

            ->orderBy('e.emp_name','ASC')
            ->get();
        } else {
            $employees = DB::table('employees as e')
                ->join('projects as p', 'p.project_id', '=', 'e.project_id')
                ->join('faculties as f', 'f.faculty_id', '=', 'e.faculty_id')
                ->leftJoin('emp_designation as a', 'a.designation_id', '=', 'e.designation_id')
                ->leftJoin('departments as d', 'd.department_id', '=', 'e.department_id')
                ->select('e.emp_id', 'e.emp_name', 'p.project_short_name', 'e.project_id','a.designation','d.department_name')
                // Uncomment the line below if you want to filter active employees
                // ->where('e.emp_status', '=', 'Active')
                ->whereIn('e.project_id', $project_array)
                ->whereIn('e.project_id', function ($query) use ($emp_id) {
                    $query->select('project_id')
                        ->from(DB::raw("table(populate_projects('$emp_id'))"));
                })
                ->whereIn('e.faculty_id', function ($query) use ($emp_id) {
                    $query->select('faculty_id')
                        ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                })
                ->get();

        }


        return view("hr_reports.individual_report")->with(['employees' => $employees, 'employee' => $employee, 'e_status' => $e_status]);
    }


    public function individualTimeReport(Request $request)
    {
        $input = $request->all();

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $projects_list = DB::select("select project_id, project
                                                            from projects
                                                           
                                                            order by project_id");

        $faculty = DB::select("select faculty,faculty_id
                                                       from faculties
                                                      
                                                       order by faculty_id");

        $departments = DB::select("select department_id, department_name
												from departments
											
												order by department_id");


        $institute = DB::select("select institute_code from acc_institute");


        $project_array = [];
        foreach ($projects_list as $row) {
            $project_array[] = $row->project_id;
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
            // ->whereIn('e.project_id', function ($query) use ($emp_id) {
            //     $query->select('project_id')
            //         ->from(DB::raw("table(populate_projects('$emp_id'))"));
            // })
            // ->whereIn('e.faculty_id', function ($query) use ($emp_id) {
            //     $query->select('faculty_id')
            //         ->from(DB::raw("table(populate_faculties('$emp_id'))"));
            // })
            ->get();


        return view("hr_reports.individual_time_report")->with([
            'employees' => $employees,
            'employee' => $employee,
            'e_status' => $e_status,
            'project' => $projects_list,
            'faculty' => $faculty,
            'departments' => $departments,
            'institute' => $institute
        ]);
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


        /* $user_profile = DB::select("select emp.emp_id,emp.project_id,emp.emp_name,emp.father_name,emp.appointment_date,emp.gross_salary,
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
            and emp.appointment_nature_id=ap_nat.appointment_nature_id
            and emp.emp_id='" . $emp_id . "'*/

        $getUser = DB::table('employees')->select('designation_id', 'department_id', 'APPOINTMENT_NATURE_ID')->where('emp_id', $emp_id)->first();

        if (!empty($getUser->designation_id)) {

            $user_profile = DB::select("SELECT emp.emp_id, emp.project_id, emp.emp_name, emp.father_name, emp.appointment_date, emp.gross_salary,
        emp.account_no, emp.payment_mode, emp.grade, emp.house_phone_no, emp.office_phone_no, emp.cell_no, emp.nic, emp.machine_id,
        emp.permanent_address, emp.current_address, emp.dob, emp.gender, emp.religion, emp.marital_status, emp.emp_status, emp.admin_user,
        emp.probation_date, emp.nic_expiry_date, emp.institute, emp.initial_joining_date, emp.profile_status, emp.official_email,
        emp.personal_email, emp.payscale, emp.type, emp.category, emp.hod, emp.report_to, emp.confirmation_date, emp.vaccine, emp.grade,
        dept.department_name, desig.designation, ap_nat.appointment_nature
    FROM employees emp
    LEFT JOIN departments dept ON dept.department_id = emp.department_id
    LEFT JOIN emp_designation desig ON desig.designation_id = emp.designation_id
    LEFT JOIN appointment_nature ap_nat ON ap_nat.appointment_nature_id = emp.appointment_nature_id
    WHERE emp.emp_id ='" . $emp_id . "'");
        } else {

            $user_profile = DB::select("SELECT emp.emp_id, emp.project_id, emp.emp_name, emp.father_name, emp.appointment_date, emp.gross_salary,
        emp.account_no, emp.payment_mode, emp.grade, emp.house_phone_no, emp.office_phone_no, emp.cell_no, emp.nic, emp.machine_id,
        emp.permanent_address, emp.current_address, emp.dob, emp.gender, emp.religion, emp.marital_status, emp.emp_status, emp.admin_user,
        emp.probation_date, emp.nic_expiry_date, emp.institute, emp.initial_joining_date, emp.profile_status, emp.official_email,
        emp.personal_email, emp.payscale, emp.type, emp.category, emp.hod, emp.report_to, emp.confirmation_date, emp.vaccine, emp.grade,
        dept.department_name, desig.designation, ap_nat.appointment_nature
    FROM employees emp
    LEFT JOIN departments dept ON dept.department_id = emp.department_id
    LEFT JOIN emp_designation desig ON desig.designation_id = emp.designation_id
    LEFT JOIN appointment_nature ap_nat ON ap_nat.appointment_nature_id = emp.appointment_nature_id
    WHERE emp.emp_id ='" . $emp_id . "'");
        }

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
            ->orderBy('eas.attend_date', 'ASC')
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
        $absentDays = 0;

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
                    } else {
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
        PDF::Text(5, 33, "ID                              " . $user_profile[0]->emp_id . " ");

        PDF::SetFont('times', 'B', 10);
        PDF::Text(5, 39, "Name:                        " . $user_profile[0]->emp_name . " ");

        PDF::SetFont('times', 'B', 10);
        PDF::Text(5, 45, "Designation:              " . $user_profile[0]->designation . " ");

        PDF::SetFont('times', 'B', 10);
        PDF::Text(5, 51, "Department:             " . $user_profile[0]->department_name . " ");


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

        foreach ($query2 as $row) {
            $dates[] = $row->attend_date;
        }


        return view("hr_reports.time_report2")->with([
            'attendanceData' => $formattedData,
            'header' => $query2,
            'dates' => $dates,
            'project' => $projects_list,
            'faculty' => $faculty_list,
            'departments' => $department_list,
            'institute' => $institute_list
        ]);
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
            $project_array[] = $row->project_id;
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
                $leaveHistory_array[$value->yr][] = $value;
            }

            return view("hr_reports.individual_leave")
                ->with([
                    'employees' => $employees,
                    'leaveBalance' => $leaveBalance,
                    'input' => $input,
                    'leaveDetail' => $leaveDetail,
                    'otherLeaves' => $otherLeaves,
                    'leaveHistory' => $leaveHistory_array,
                    'emp_id' => $emp->emp_id,
                    'employee' => $employee,
                    'e_status' => $e_status
                ]);
        }

        return view("hr_reports.individual_leave")->with([
            'employees' => $employees,
            'leaveBalance' => $leaveBalance,
            'input' => $input,
            'leaveDetail' => $leaveDetail,
            'otherLeaves' => $otherLeaves,
            'leaveHistory' => $leaveHistory_array,
            'employee' => $employee,
            'e_status' => $e_status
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

        $emp = DB::table('employees as e')->select('e.emp_id','e.emp_name','a.designation','d.department_name')
        ->leftJoin('emp_designation as a', 'a.designation_id', '=', 'e.designation_id') // Join with projects table
        ->leftJoin('departments as d', 'd.department_id', '=', 'e.department_id') // Join with projects table
        ->where('e.emp_status', 'Active')
        ->orderBy('e.emp_name','ASC')
        ->get();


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

            $code = 406;
            $output = [
                'error' => [
                    'code' => $code,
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
        //$start_date = date('Y-m', strtotime("-1 months", strtotime($startdate))) . '-1';
        $start_date = date('Y-m', strtotime("-1 months", strtotime($startdate))) . '-21';
        $end_date = date('Y-m', strtotime("-0 months", strtotime($startdate))) . '-20';
        //$end_date = date('Y-m', strtotime("-0 months", strtotime($startdate))) . '-20';


        //dd($start_date, $end_date);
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
            ->where('salary_status', 'Active')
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
                ->orderBy('eas.attend_date', 'ASC')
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




    public function tajPdf(Request $request)
    {
        //dd($request);
        $input = $request->all();
        $startdate = date('Y/m/d');
        //$start_date = date('Y-m', strtotime("-1 months", strtotime($startdate))) . '-1';
        $start_date = date('Y-m', strtotime("-1 months", strtotime($startdate))) . '-21';
        $end_date = date('Y-m', strtotime("-0 months", strtotime($startdate))) . '-20';
        //$end_date = date('Y-m', strtotime("-0 months", strtotime($startdate))) . '-20';


        //dd($start_date, $end_date);
        //dd($emp_id, $start_date, $end_date);
        $userprofile = $request->session()->get('userinfo');
        //GET EMPLOYEE CODE
        //$emp_id=$userprofile->emp_id;

        $employees = DB::table('employees')
            ->join('emp_designation', 'employees.designation_id', '=', 'emp_designation.designation_id')
            ->join('departments', 'employees.department_id', '=', 'departments.department_id')
            ->join('APPOINTMENT_NATURE', 'employees.appointment_nature_id', '=', 'APPOINTMENT_NATURE.appointment_nature_id')
            ->select('*')
            ->where('project_id', 6)
            ->where('emp_status', 'Active')
            ->where('salary_status', 'Active')
            ->whereNotIn('emp_id', array('1005258'))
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
                ->orderBy('eas.attend_date', 'ASC')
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

                    //print_r($preDateChk);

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
                    } else {
                        $absentDayss = 0;
                    }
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


    public function postedDataProjectWise(Request $request)
    {
        $start = date('Y-m-d');
        $end = date('Y-m-d');
        $project = DB::table('projects')->select('*')->where('project_status', 'Active')->get();

        $final_payroll_process = DB::table('projects')
            ->select(
                'projects.project_id',
                'projects.project',
                DB::raw('CASE WHEN EXISTS (SELECT 1 FROM payrollcalcprojwise WHERE payrollcalcprojwise.project_id = projects.project_id) THEN 1 ELSE 0 END as show_status')
            )
            ->where('projects.project_status', '=', 'Active')
            ->orderBy('projects.project', 'ASC')
            ->get();

        // Check if all show_status are 1
        $allShowStatusOne = $final_payroll_process->every(function ($project) {
            return $project->show_status == 1;
        });

        // dd($final_payroll_process,$allShowStatusOne);
        return view('hr_payroll.hr_payroll_process.posted_data_project_wise', compact('project', 'start', 'end', 'allShowStatusOne'));
    }


    public function getPostedDataProjectWise(Request $request)
    {
        $start = date('d-M-y', strtotime($request->input('start_date')));
        $end = date('d-M-y', strtotime($request->input('end_date')));
        $project_id = $request->input('project_id');

        $project = DB::table('projects')->select('*')->where('project_status', 'Active')->get();
        $final_payroll_process = DB::table('projects')
            ->select(
                'projects.project_id',
                'projects.project',
                DB::raw('CASE WHEN EXISTS (SELECT 1 FROM payrollcalcprojwise WHERE payrollcalcprojwise.project_id = projects.project_id) THEN 1 ELSE 0 END as show_status')
            )
            ->where('projects.project_status', '=', 'Active')
            ->orderBy('projects.project', 'ASC')
            ->get();

        // Check if all show_status are 1
        $allShowStatusOne = $final_payroll_process->every(function ($project) {
            return $project->show_status == 1;
        });

        $record = DB::table('PAYROLLCALCPROJWISE')
            ->select('*')
            ->where('START_DATE', $start)
            ->where('END_DATE', $end)
            // ->limit(5)
            ->get();
        // ->paginate(50);
        //->where('PROJECT_ID', $project_id)
        // dd('aa');
        // dd($record);



        return view('hr_payroll.hr_payroll_process.posted_data_project_wise', compact('project', 'record', 'start', 'end', 'allShowStatusOne'));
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
        $record = DB::table('employees')->where('emp_id', $request->input('emp_id'))->first();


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


            DB::table('PAYROLLCALCPROJWISE')->where('emp_id', $request->input('emp_id'))->update($data);

            return response()->json(['message' => 'Record updated successfully']);
        }

        return response()->json(['message' => 'Record not found'], 404);
    }


    public function emp_payroll_done_process(Request $request)
    {
        // Fetching data from PAYROLLCALCPROJWISE
        $payrollData = DB::table('payrollcalcprojwise')->get();
        // dd($payrollData);
        // Check if payroll data is not empty
        if ($payrollData->isEmpty()) {
            return back()->with('error', 'No payroll data found.');
        }

        // Prepare data for insertion into new_wal_history
        // $newWalHistoryData = [];

        foreach ($payrollData as $data) {


            $newWalHistoryData = [
                'emp_code' => $data->emp_id, // Assuming EMP_CODE exists
                'payroll_date' => date('Y-m-d', strtotime($data->salary_month)), // Assuming PAYROLL_DATE exists
                'basic' => $data->basic,
                'all_medical' => $data->medical,
                'all_hrent' => $data->house_rent,
                'all_utility' => $data->utility,
                'all_nonprac' => $data->all_non_prac,
                'all_orderly' => $data->all_orderly,
                'all_enter' => $data->all_enter,
                'all_senpost' => $data->all_sen_post,
                'all_other' => $data->all_other,
                'all_phd' => $data->all_phd,
                'all_dear' => $data->all_dear,
                'all_opp' => $data->opportunity,
                'all_convey' => $data->all_convey,
                'transport_reimburs' => $data->transport_reimburs,
                'all_transp' => $data->all_transp,
                'all_special_allowance' => $data->all_special_allowance,
                'all_additional' => $data->all_additional,
                'all_other_fixed_allowance' => $data->all_other_fixed_allow,
                'house_rent_reimburs' => $data->house_rent_reimburs,
                'all_mphil' => $data->all_mphil,
                'visiting' => $data->visiting,
                'examination' => $data->examination,
                'house_officers' => $data->house_officers,
                'fcps' => $data->fcps,
                'trainee' => $data->trainee,
                'daily_wages' => $data->daily_wages,
                'overtime' => $data->overtime,
                'transport_allowance' => $data->transport_allowance,
                'all_supp' => $data->all_supp,
                'increment_arrears' => $data->increment_arrears,
                'gratuity' => $data->gratuity,
                'leave_encashment' => $data->leave_encashment,
                'other_allowances' => $data->other_allowances,
                'ded_itax' => $data->ded_itax,
                'eobi' => $data->pf_empcont,
                'ded_pf' => $data->pf_loan_ded,
                // 'ded_pfother' => $data->other_loan_ded,
                'ded_loan' => $data->pf_loan_ded,
                'ded_advsal' => $data->advance_sal,
                'ded_lwop' => $data->lwop,
                'ded_medical' => $data->medical_insur,
                'ded_other' => $data->others_ded,
                'earned_leave' => $data->earned_leave,
                'ded_other_loan' => $data->other_loan_ded,
                'other_salary_deduction' => $data->other_salary_ded,
                'ded_pick_drop' => $data->ded_pick_drop,
                // 'joining_date' => $data->joining_date,
                'address' => $data->address,
                'app_nature' => $data->app_nature,
                'status' => 'ACTIVE',
                'bank_name' => $data->bank_name,
                'account_cat' => $data->account_type,
                'account_no' => $data->account_no,
                'faculty_code' => $data->faculty,
                'desig_code' => $data->desig,
                'dept_code' => $data->depart,
                'ntn_no' => $data->ntn_no,
            ];

            try {
                DB::table('new_wal_history')->insert($newWalHistoryData);
            } catch (\Exception $e) {
                // Handle any errors during insertion
                return back()->with('error', 'Error inserting payroll data: ' . $e->getMessage());
            }

        }


        // dd($newWalHistoryData);

        // Check if newWalHistoryData is populated
        if (empty($newWalHistoryData)) {
            return back()->with('error', 'No valid data to insert into new_wal_history.');
        }
        // dd($newWalHistoryData );
        // Insert into new_wal_historya


        // First Transaction: supp_sal to supp_sal_history
        DB::transaction(function () {
            // Step 1: Retrieve all records from supp_sal
            $supp_sal_data = DB::table('supp_sal')->get();

            // Check if supp_sal_data is not empty
            if (!$supp_sal_data->isEmpty()) {
                // Step 2: Insert data into supp_sal_history
                foreach ($supp_sal_data as $row) {
                    DB::table('supp_sal_history')->insert([
                        'emp_code' => $row->emp_code,
                        'sal_for' => $row->sal_for,
                        'sal_paid_mnth' => $row->sal_paid_mnth,
                        'frdate' => $row->frdate,
                        'todate' => $row->todate,
                        'grsal' => $row->grsal,
                        'supamt' => $row->supamt,
                        'remarks' => $row->remarks,
                        'type' => $row->type,
                    ]);
                }

                // Step 3: Clear the supp_sal table
                DB::table('supp_sal')->truncate();
            }
        });

        // Second Transaction: ums_employees_deduction to ums_employees_deduction_history
        DB::transaction(function () {
            // Step 1: Retrieve all records from ums_employees_deduction
            $deductions_data = DB::table('ums_employees_deduction')->get();

            // Check if deductions_data is not empty
            if (!$deductions_data->isEmpty()) {
                // Step 2: Insert data into ums_employees_deduction_history
                foreach ($deductions_data as $row) {
                    DB::table('ums_employees_deduction_history')->insert([
                        'emp_id' => $row->emp_id,
                        'deduction_id' => $row->deduction_id,
                        'amount' => $row->amount,
                        'upto' => $row->upto,
                        'per' => $row->per,
                        'enable_flag' => $row->enable_flag,
                        'created_by' => $row->created_by,
                        'created_date' => $row->created_date,
                        'updated_by' => $row->updated_by,
                        'updated_date' => $row->updated_date,
                        'gross_flag' => $row->gross_flag,
                        'issue_date' => $row->issue_date,
                        'net_amount' => $row->net_amount,
                        'loan_sdate' => $row->loan_sdate,
                    ]);
                }

                DB::table('ums_employees_deduction')->truncate();
            }
        });


        DB::table('payrollcalcprojwise')->truncate();

        return back()->with('success', 'Payroll Submited Successfully');
    }

    public function timeReport(Request $request)
    {
        $input = $request->all();

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $projects_list = DB::select("select project_id, project
                                                            from projects
                                                    
                                                            order by project_id");

        $faculty = DB::select("select faculty,faculty_id
                                                       from faculties
                                                  
                                                       order by faculty_id");

        $departments = DB::select("select department_id, department_name
												from departments
											
												order by department_id");


        $institute = DB::select("select institute_code from acc_institute");


        $project_array = [];
        foreach ($projects_list as $row) {
            $project_array[] = $row->project_id;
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

        return view("hr_reports.emp_time_report")->with([
            'employee' => $employee,
            'e_status' => $e_status,
            'project' => $projects_list,
            'faculty' => $faculty,
            'departments' => $departments,
            'institute' => $institute
        ]);
    }


    public function timeSearch(Request $request)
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


        $query = DB::select(
            "SELECT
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
            ]
        );


        return view("hr_reports.time_report")->with([
            'query' => $query,
            'project' => $projects_list,
            'faculty' => $faculty_list,
            'departments' => $department_list,
            'institute' => $institute_list
        ]);
    }


    public function empLeaveBalanceRequest()
    {
        return view('hr_reports.emp_leave_balance');
    }


    public function empLeaveBalance()
    {
        $query = DB::table('EMPLOYEE_LEAVES_ENTITLED')
            ->join('EMPLOYEES', 'EMPLOYEE_LEAVES_ENTITLED.EMP_ID', '=', 'EMPLOYEES.EMP_ID')
            ->select(
                'EMPLOYEE_LEAVES_ENTITLED.EMP_ID as emp_id',
                'EMPLOYEE_LEAVES_ENTITLED.CASUAL_LEAVE as casual_leave',
                'EMPLOYEE_LEAVES_ENTITLED.EARNED_LEAVE as earned_leave',
                'EMPLOYEE_LEAVES_ENTITLED.DUTY_LEAVE as duty_leave',
            );
//            ->where('EMPLOYEES.EMP_STATUS', 'Active');

        return DataTables::of($query)->make(true);
    }


    public function dailyWages()
    {
        return view('hr_reports.daily_wages_report');
    }


    public function dailyWagesPdf(Request $request)
    {

        $employees = DB::table('employees')
            ->join('emp_designation', 'employees.designation_id', '=', 'emp_designation.designation_id')
            ->join('departments', 'employees.department_id', '=', 'departments.department_id')
            ->join('APPOINTMENT_NATURE', 'employees.appointment_nature_id', '=', 'APPOINTMENT_NATURE.appointment_nature_id')
            ->select('*')
            ->where('employees.appointment_nature_id', '9')
            ->where('employees.emp_status', 'Active')
            ->where('employees.salary_status', 'Active')
            ->get();

        foreach ($employees as $r) {

            $start_date = date('Y/m/d', strtotime($request->start_date));
            $end_date = date('Y/m/d', strtotime($request->end_date));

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
                ->orderBy('eas.attend_date', 'ASC')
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

        PDF::Output('HU-Daily-Wages.pdf', 'I');

    }


    public function college_attendance(){
        return view('hr_reports.college_report');
    }


    public function college_attendance_Pdf(Request $request){

        $employees = DB::table('employees')
            ->join('emp_designation', 'employees.designation_id', '=', 'emp_designation.designation_id')
            ->join('departments', 'employees.department_id', '=', 'departments.department_id')
            ->join('APPOINTMENT_NATURE', 'employees.appointment_nature_id', '=', 'APPOINTMENT_NATURE.appointment_nature_id')
            ->select('*')
            ->where('employees.project_id', 12)
            // ->where('employees.emp_status', 'Active')
            ->where('employees.salary_status', 'Active')
            ->get();

        foreach ($employees as $r) {

            $start_date = date('Y/m/d', strtotime($request->start_date));
            $end_date = date('Y/m/d', strtotime($request->end_date));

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
        from backup_employee_attendance_status
        where emp_id='" . $r->emp_id . "' and attend_date between '$start_date'  and '$end_date' ");*/


            $last_month_att = DB::table('backup_employee_attendance_status as eas')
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
                ->orderBy('eas.attend_date', 'ASC')
                ->get();


            $present = DB::select(" select count(attendance_status) present  from backup_employee_attendance_status Where
                                    emp_id ='" . $r->emp_id . "' and  attendance_status='Present' and
                                   attend_date between '$start_date'  and '$end_date' ");

            $cl = DB::select(" select count(attendance_status) CasualLeave  from backup_employee_attendance_status Where
                                    emp_id ='" . $r->emp_id . "' and  attendance_status='Casual Leave' and
                                   Attend_Date between '$start_date'  and '$end_date' ");

            $el = DB::select(" select count(attendance_status) EarnedLeave  from backup_employee_attendance_status Where
                                    emp_id ='" . $r->emp_id . "' and  attendance_status='Earned Leave' and
                                   Attend_Date between '$start_date'  and '$end_date' ");

            $hl = DB::select(" select count(attendance_status) HolidayLeave  from backup_employee_attendance_status Where
                                    emp_id ='" . $r->emp_id . "' and  attendance_status='Holiday' and
                                   Attend_Date between '$start_date'  and '$end_date' ");

            $sl = DB::select(" select count(attendance_status) ShortLeave  from backup_employee_attendance_status Where
                                    emp_id ='" . $r->emp_id . "' and  attendance_status='Short Leave' and
                                   Attend_Date between '$start_date'  and '$end_date' ");

            /*$absent = DB::select(" select count(attendance_status) absent  from backup_employee_attendance_status Where
                                        emp_id ='".$emp_id."' and  attendance_status='Absent' and
                                       attend_date between TO_DATE('".$start_date."','dd/mm/yyyy') and TO_DATE('".$end_date."','dd/mm/yyyy')");*/


            $absent = DB::select(" select * from backup_employee_attendance_status Where
                                    emp_id ='" . $r->emp_id . "' and
                                   attend_date between '$start_date'  and '$end_date' ");

            $absentDayss = 0;

            $absentCount = DB::select(" select count(attendance_status) absent  from backup_employee_attendance_status Where
                                    emp_id ='" . $r->emp_id . "' and  attendance_status='Absent' and
                                   attend_date between '$start_date'  and '$end_date' ");


            foreach ($absent as $row) {

                if ($row->attendance_status == 'Holiday') {

                    $prevDate = date('d/m/Y', strtotime("-1 day", strtotime($row->attend_date)));
                    $preDateChk = DB::select("select emp_id,attend_date,attendance_status
        from backup_employee_attendance_status
        where emp_id='" . $r->emp_id . "' and attend_date = TO_DATE('" . $prevDate . "','dd/mm/yyyy') ");

                    $nextDate = date('d/m/Y', strtotime("+1 day", strtotime($row->attend_date)));
                    $nextDateChk = DB::select("select emp_id,attend_date,attendance_status
        from backup_employee_attendance_status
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

            $days_off = DB::select(" select count(attendance_status) day_off  from backup_employee_attendance_status Where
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
                    $preDateChk = DB::table('backup_employee_attendance_status')
                        ->select('emp_id', 'attend_date', 'attendance_status')
                        ->where('emp_id', $r->emp_id)
                        ->where('attend_date', $prevDate)
                        ->first();

                    $nextDate = date('Y-m-d', strtotime("+1 day", strtotime($val->attend_date)));
                    $nextDateChk = DB::table('backup_employee_attendance_status')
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

        PDF::Output('HIC-Hamdard-College.pdf', 'I');

    }


    public function summarizedReportOnlyAbsent(Request $request)
    {

        $emp_leave_data = [];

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


        return view('hr_reports.summarized_report_only_absent')->with(['projects' => $projects, 'emp_leave_data' => $emp_leave_data, 'faculties' => $faculties, 'appointment_nature' => $appointment_nature]);
    }


    public function summarizedReportOnlyAbsentAjax(Request $request)
    {

        $sDate_pending = date('Y-m-d', strtotime($request->input('start_date')));
        $eDate_pending = date('Y-m-d', strtotime($request->input('end_date')));

        $start_date = date('d-M-y', strtotime($request->input('start_date')));
        $end_date = date('d-M-y', strtotime($request->input('end_date')));
        $project = $request->input('project');
        $lwop_deduction = $request->input('lwop_deduction');
        $appointment_nature = $request->input('appointment_nature');
        $sDate_pending = date('Y-m-d', strtotime($request->input('start_date')));
        $eDate_pending = date('Y-m-d', strtotime($request->input('end_date')));
        $diff = strtotime($end_date) - strtotime($start_date);
        $total_days = $diff / 86400 + 1;

        // Check if the record already exists in payrollcalcprojwise
        $existingRecord = DB::table('payrollcalcprojwise')
            ->where('project_id', $project)
            ->first();

        if ($existingRecord) {
            // If a record is found, return a message to the front-end
            return response()->json([
                'status' => 'exists',
                'message' => 'Record already submitted for this project.'
            ]);
        }

        $query = DB::select("SELECT
        emp.emp_id,emp.project_id,emp.emp_status,emp.att_exemption,emp.emp_name,emp.grade,emp.designation_id,emp.department_id,emp.faculty_id,emp.rebate,emp.tax_credit,emp.type,
        (
            SELECT COUNT(*)
            FROM employee_attendance_status eas
            WHERE eas.emp_id = emp.emp_id
                AND eas.attend_date BETWEEN TO_DATE('$start_date', 'DD-MON-YY') AND TO_DATE('$end_date', 'DD-MON-YY')
                AND eas.attendance_status = 'Absent'
                AND emp.salary_status = 'Active'
        ) AS day_absent,
        (
            SELECT sum(total_days)
            FROM employee_leaves el
           WHERE el.emp_id = emp.emp_id
               AND (el.start_date  BETWEEN '$sDate_pending' AND '$eDate_pending'
                OR el.end_date  BETWEEN '$sDate_pending' AND '$eDate_pending')
                AND el.status = 'Pending'
                AND emp.salary_status = 'Active'
        ) AS pending_leaves,
        (
            SELECT department_name
            FROM departments dep
            WHERE dep.department_id = emp.department_id
        ) AS department,
        (
            SELECT designation
            FROM emp_designation ed
            WHERE ed.designation_id = emp.designation_id
        ) AS designation,
        (
            SELECT faculty
            FROM faculties f
            WHERE f.faculty_id = emp.faculty_id
        ) AS faculty
    FROM
        employees emp
    WHERE
        -- emp.emp_id in ('1004185','1004194','1004199','1004201','1004224','1004255','1004277','1004297','1004304','1004306','1004360','1004397','1004418','1004447','1004451','1004457','1004472','1004473','1004478','1004500','1004526','1004532','1004534','1004540','1004543','1004544','1004545','1004546','1004556','1004599','1004601','1004606','1004609','1004612','1004613','1004615','1004624','1003273','1003283','1003286','1003346','1003351','1003357','1003374','1003385','1003400','1003401','1003431','1003439','1003440','1003464','1003471','1005166','1005168','1005169','1005173','1005174','1005175','1005177','1005206','1005207','1005208','1005211','1005252','1005253','1005255','1005257','1004628','1004644','1004675','1004677','1004698','1004700','1004710','1004716','1004727','1004728','1004736','1004737','1004746','1004752','1004755','1004770','1004776','1004778','1004801','1004820','1004833','1004834','1004847','1004865','1004870','1004874','1004875','1004880','1004884','1004886','1004891','1004898','1004899','1004917','1004943','1004947','1004948','1004949','1004950','1004951','1004952','1004954','1004955','1004968','1004972','1004995','1004999','1005000','1005001','1005027','1005028','1005063','1005075','1005084','1005085','1005091','1005093','1005094','1005101','1005103','1005109','1005111','1005112','1005122','1005123','1005125','1005127','1005133','1005135','1005136','1005143','1005144','1005148','1005152','1005160','1005162','1005164','1005378','1005397','1005401','1005402','1005429','1005455','1005456','1005458','1005460','1005476','1005478','1005491','1005493','1005494','1005495','1005496','1005497','1005499','1005505','1005506','1005507','1005508','1005510','1005514','1005516','1005518','1005520','1005530','1005531','1005536','1005541','1005542','1005548','1005554','1005555','1005561','1005562','1005572','1005575','1005578','1005628','1005629','1005632','1005633','1005906','1005922','1005948','1005952','1005955','1005881','1005926','1005934','1005814','1005964','1005977','1005896','1005899','1005904','1005866','1005930','1005953','1005870','1005962','1005265','1005274','1005286','1005287','1005288','1005295','1005303','1005305','1005306','1005359','1005365','1005369','1005375','1005986','1006026','1006030','1006063','1005296','1006029','1006034','1006039','1006040','1006049','1006075','1005742','1005800','1005849','1005822','1006119','1005293','1005827','1006056','1006061','1006084','1006125','1005851','1005873','1005993','1006013','1006033','1006041','1006042','1006082','1006089','1004619','1004832','1005384','1006001','1006028','1006036','1006038','1005770','1005990','1005761','1006018','1006071','1005725','1005720','1005753','1005813','1005868','1005869','1005713','1006006','1006011','1006025','1006027','1006070','1006079','1005743','1006096','1005994','1006005','1006008','1006014','1006019','1006020','1006032','1006035','1006046','1006085','1006097','1005846','1005844','1005872','1005718','1005757','1004184','1005776','1005738','1005299','1004702','1005675','1004071','1004382','1005388','1005673','1005671','1005842','1005772','1005298','1005754','1005324','1005734','1004379','1005744','1005840','1005847','1005385','1006166','1006175','1006180','1006195','1006196','1006209','1006212','1006215','1006219','1006222','1006142','1006191','1006207','1006208','1006211','1006217','1006224','1006225','1006226','1006227','1006228','1006230','1005681','1005680','1005550','1005724','1005755','1005723','1005728','1005387','1006139','1006145','1006146','1006150','1006151','1006170','1006171','1006136','1006138','1006152','1006153','1006172','1006177','1006179','1006192','1006205','1006210','1005767','1004896','1005676','1005749','1005762','1005803','1005841','1005763','1005775','1005867','1006134','1006137','1006147','1006148','1006149','1006243','1006249','1006241','1006254','1006257','1006259','1006301','1006315','1006326','1006335','1006346','1006359','1006361','1006368','1006370','1006379','1006283','1006295','1006323','1006332','1006344','1006345','1006353','1006357','1006372','1006387','1006393','1006284','1006286','1006298','1006302','1006314','1006316','1006317','1006318','1006324','1006325','1006333','1006349','1006351','1006355','1006360','1006375','1006376','1006377','1006380','1006396','1006285','1006293','1006294','1006311','1006313','1006327','1006331','1006342','1006347','1006348','1006362','1006367','1006385','1006395','1006398','1006399','1006400','1006322','1006328','1006329','1006352','1006354','1006358','1006363','1006365','1006381','1006383','1006402','1006482','1006595','1006605','1006624','1006634','1006635','1006651','1006652','1006653','1006656','1006660','1006463','1006490','1006603','1006617','1006619','1006623','1006646','1006647','1006650','1006654','1006662','1006474','1006477','1006491','1006626','1006264','1006641','1006661','1006663','1006464','1006476','1006485','1006276','1006505','1006594','1006598','1006601','1006452','1006478','1006575','1006602','1006606','1006608','1006611','1006613','1006614','1006618','1006621','1006632','1006497','1006507','1006546','1006547','1006574','1006599','1006600','1006609','1006610','1006436','1006475','1006484','1006548','1006607','1006612','1006616','1006622','1006625','1006459','1006627','1006628','1006633','1006640','1006642','1006643','1006645','1006648','1006649','1006677','1006679','1006705','1006707','1006733','1006764','1006784','1006800','1006801','1006809','1006839','1006857','1006668','1006709','1006786','1006790','1006811','1006818','80088','1006836','1006837','1006838','1006849','1006853','1006672','1006675','1006676','1006739','1006755','1006777','1006803','1006812','1006816','1006835','1006843','1006850','1006706','1006732','1006736','1006762','1006763','1006765','1006767','1006768','1006778','1006788','1006792','1006831','1006834','80086','80087','1006844','1006847','1006671','1006678','1006734','1006738','1006741','1006742','1006749','1006756','1006760','1006766','1006780','1006785','1006701','1006740','1006748','1006757','1006776','1006787','1006789','1006274','1006793','1006797','1006802','1006817','1006820','1006824','1006825','1006829','1006832','1006833','1005192','1006842','1006845','1001825','1002961','1006223','1004554','1004052','1000509','1002966','1001737','1001819','1002556','1005784','1004797','1001633','1002063','1002026','1004824','1000754','1002184','1004259','1002718','1006846','1006848','1006673','1006674','1006708','1006743','1006746','1006752','1006753','1006761','1006775','1006810','1006813','1006821','1006840','1006841','1006851','1006852','1006854','1006856','1005071','1005748','1006118','1006356','11017','1001053','1002140','1002669','1003601','1004035','1003434','1005182','1004836','1005079','1005752','1005766','1004359','1006206','1005702','1006639','1006492','1006498','1006699','1006698','1006759','1006728','1006758','1006808','1006735','1006815','1000023','1005920','1005367','1003420','1006114','1006115','1006117','1006197','1006200','1006234','1006339','1006378','1006299','1006369','1006336','1006338','1006364','1006373','1006717','1006770','1006772','1006715','1006798','1006710','1006779','1006855','1006716','1006711','1006718','1006719','1006712','1006769','1006713','1006714','1006773','1002042','1002347','1002150','10937','10530','1002434','1002685','1001795','1000230','1000908','1003633','10572','1002103','1005690','1001779','1005042','1006130','1006141','1006160','1006161','1004503','1001957','1005047','1002258','1006202','1006203','1006204','1004791','1001247','1003515','1005040','1004871','1002029','1005689','1003903','1006132','1006155','1006253','1006251','1006321','1006309','1006391','1006312','1006320','1006310','1006502','1006512','1006479','1006489','1006496','1006522','1006506','1006593','1006493','1006521','1006450','1006480','1006481','1006495','1006449','1006447','1006461','1006822','1006702','1006731','1006745','1006730','1006782','1006791','1006703','1006823','1006827','1006828','1006704','1006729','1006774','1006781','1006744','1006826','1006830','1000016','1000150','1000887','1003122','1003233','1003247','1001331','1001924','1002069','1002239','1002763','1002877','1002880','1003784','1004269','1004272','1004302','1004482','1003354','1003410','1003423','1005214','1005258','1004658','1004696','1004781','1004848','1005522','1005923','1005924','1004766','1001480','1001521','1001070','1001486','1001513','1001497','10434','1000619','1002242','10422','1001516','10370','1002845','1003113','1004180','1004893','1005092','1005300','1005339','1005340','1005382','1005386','1005509','1005527','1005528','1005547','1005674','1005698','1005765','1005848','1006021','1006024','1006047','1006048','1006100','1006167','1006486','1006487','1006596','1006597','1006655','1006669','1006683','1006737','1006783','1006814','1004758','1004759','1004921','1005072','1005925','1005928','1005932','1005933','1005967','1005968','1005969','1005937','1005938','1005941','1005942','1005944','1005947','1005970','1005929','1005935','1005936','1005940','1005945','1005946','1005966','1006050','1006099','1006110','1006062','1005474','1006053','1005462','1005473','1005802','1005348','1005471','1005780','1005470','1005792','1005466','1005807','1005524','1005464','1005461','1005469','1004582','1005463','1005467','1006154','1006247','1006236','1006238','1006237','1006235','1006248','1006233','1006303','1006423','1006514','1006517','1006518','1006526','1006604','1006483','1006503','1006535','1006538','1006551','1006510','1006532','1006533')
        --emp.emp_id in ('1005306','1005211','1005152')
        --AND emp.type = 'Fulltime'
        -- AND emp.emp_id in ('1000913','1002220','1002610','1002815','1005578','1006192','1006249','1006293','1000880','1001977','1002997','1003903','1005075','1005103','1005110','1005375','1005507','1005577','1005889','1005911','1006004','1006016','1006044','1006153','1006218','1006230','10599','10707','10790','1000387','1000469','1000527','1000756','1000989','1001077','1001162','1001491','1001633','1001634','1001895','1001924','1001971','1002152','1002159','1002294','1002296','1002332','1002432','1002561','1002585','1002682','1002685','1002791','1002837','1002934','1003132','1003421','1003540','1003626','1003832','1003833','1003904','1004006','1004192','1004269','1004308','1004451','1004457','1004478','1004480','1004482','1004526','1004700','1004781','1004786','1004878','1004972','1005010','1005011','1005058','1005072','1005076','1005083','1005094','1005102','1005122','1005138','1005206','1005252','1005306','1005475','1005508','1005530','1005531','1005557','1005573','1005632','1005718','1005720','1005732','1005752','1005766','1005840','1005860','1005869','1005870','1005872','1005873','1005891','1005907','1005917','1005965','1005995','1006009','1006014','1006017','1006019','1006038','1006040','1006050','1006065','1006080','1006089','1006107','1006110','1006179','1006212','1006257','1006274','1006278','1006279','1006361','1006502','1006546','1006547','1006593','1006626','1006642')
        --AND emp.emp_id in ('1005713','1006151','1005206')
            --emp.emp_id in ('1005385','1004832','1005384','1005324','1005386','1006646','1006683','1006658','1006479','1006024','1006021','1005528','1005527','1005547','1005765','1005698','1005382','1006167','1006596','1006597','1005340','1005339','1006486','1006487','1005674','1004896','1004382','1004619','1004702','1005299','1005293','1004071','1005300','1005296','1005803','1005387','1006070','1005388','1005676','1006047','1006048','1006079')

         --emp.salary_status = 'Active'
         emp.emp_status = 'Active'
        AND emp.project_id = '$project'
        ");

        // dd($query);


        $record = '';
        $exempt = '';
        foreach ($query as $row) {

            if ($row->att_exemption == 'Y') {
                $exempt = '<span class="btn btn-xs btn-outline-info">' . $row->att_exemption . '</span>';
            } else {
                $exempt = '<span class="btn btn-xs btn-outline-warning">' . $row->att_exemption . '</span>';
            }
            $pend_leaves = (int) $row->pending_leaves;
            //$total_leave_applied = $row->casual_leave + $row->earned_leave + $row->leave_wop + $row->study_leave_wop + $row->maternity_leave_wop + $row->duty_leave + $pend_leaves;
            //$total_worked_days = $row->day_present + $row->short_leave;
            //$total_working_days = $total_days - $row->day_off - $row->holiday;
            //$totalCalculation = $total_worked_days + $row->holiday + $total_leave_applied + $row->day_off + $row->extra_days;
            //$deduction = $total_days - $totalCalculation;

            //$applied_leave_hours = $row->single_day * $total_leave_applied;
            //$total_hrs_worked = $row->total_hrs_worked + $applied_leave_hours;

            $record .= '<tr>
                            <td>' . $row->emp_id . '</td>
                            <td>' . $exempt . '</td>
                            <td>' . $row->emp_name . '</td>
                            <td>' . $row->designation . '</td>
                            <td>' . $row->department . '</td>
                            <td>' . $row->faculty . '</td>
                            <td>' . $row->day_absent . '</td>
                            <td>' . $row->pending_leaves . '</td>
                        </tr>';
        }

        return response()->json([
            'status' => 'success',
            'data' => $record,
            'query' => serialize($query)
        ]);
    }




}
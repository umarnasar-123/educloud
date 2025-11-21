<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SandwichController extends Controller
{
    public function sandwichReport(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $projects = DB::select("select project,project_id
                                                            from projects
                                                            where project_id in (select project_id from table(populate_projects('$emp_id')))
                                                            order by project_id");

        $faculties = DB::select("select faculty,faculty_id
                                                       from faculties
                                                       where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                                       order by faculty_id");

        $departments = DB::select("select department_id, department_name
												from departments
												where department_id in (select department_id from  table(populate_departments('$emp_id')))
												order by department_id");

        /*$projects = DB::table('projects')->select('*')->where('enable_flag','=', 'Y')->orderBy('project', 'ASC')->get();

        $faculties = DB::table('faculties')->select('*')->orderBy('faculty', 'ASC')->get();

        $departments = DB::table('departments')->select('*')->orderBy('department_name', 'ASC')->get();*/

        if ($request->input('sandwichReport') == 'sandwichReport') {

            $input = $request->all();

            $emp = DB::table('employees')
                ->select('emp_id')
                ->where('PROJECT_ID', '=', $input['project'])
                ->where('FACULTY_ID', '=', $input['faculty'])
                ->where('DEPARTMENT_ID', '=', $input['department'])
                ->where('emp_status', '=', 'Active')
                ->get();


            $empList = '';
            $emp_leave_data = [];
            foreach ($emp as $row) {

                $emp_id = $row->emp_id;
                //$emp_id = '1004178';
                //$emp_id = '1005306';

                $startdate = date('Y-m-d', strtotime($input['start_date']));

                $end = date('Y-m-d', strtotime($input['end_date']));

                $diff = strtotime($end) - strtotime($startdate);
                $total_days = $diff / 86400 + 1;

                $sandwich = DB::select("select emp_id, attend_date,attendance_status,
                                case when to_char(attend_date,'DY') in ('SAT','SUN') then 'Weekend' end weekend
                                from EMPLOYEE_ATTENDANCE_STATUS
                                where
                                emp_id = '" . $emp_id . "'
                                and attend_date between '$startdate' and '$end'");

                $days_off = DB::select(" SELECT emp_id, attend_date, attendance_status,
                                case when TO_CHAR(attend_date, 'd')IN (1) then 'Weekend' end weekend
                                FROM EMPLOYEE_ATTENDANCE_STATUS
                                where
                                attend_date between '$startdate' and '$end'
                                and emp_id='" . $emp_id . "'");

                //dd($days_off);
                foreach ($days_off as $do) {
                    if ($do->weekend == 'Weekend') {
                        $friday_is_absent = 0;
                        $monday_is_absent = 0;
                        $mark_weekend_absent = [];
                        $mark_weekend_absent_monday = [];

                        //DB::enableQueryLog();

                        $previous_date = date('l', strtotime($do->attend_date . ' - 2 days'));
                        $next_date = date('l', strtotime($do->attend_date . ' + 1 days'));

                        $friday = Carbon::parse($do->attend_date)->subDays(2);
                        $friday = Carbon::parse($friday)->format('Y-M-d');

                        $get_friday_attendance = DB::select("SELECT emp_id, attend_date, attendance_status
                                                FROM EMPLOYEE_ATTENDANCE_STATUS
                                                where attend_date = '$friday' and emp_id='" . $emp_id . "'");


                        $monday_check = Carbon::parse($do->attend_date)->addDays(1);
                        $monday_check = Carbon::parse($monday_check)->format('Y-M-d');

                        $get_monday_check_attendance2 = DB::select("SELECT emp_id, attend_date, attendance_status
                                                FROM EMPLOYEE_ATTENDANCE_STATUS
                                                where attend_date = '$monday_check' and emp_id='" . $emp_id . "'");


                        //dd($previous_date, $next_date, $get_friday_attendance, $monday_check, $get_monday_check_attendance2);

                        if ($previous_date == 'Friday' && $next_date == 'Monday' && !empty($get_friday_attendance) && !empty($get_monday_check_attendance2)) {
                            //if ($get_friday_attendance[0]->attendance_status == 'Absent' && $get_monday_check_attendance2[0]->attendance_status == 'LEAVE WITHOUT PAY') {
                            if ($get_friday_attendance[0]->attendance_status == 'Absent' && $get_monday_check_attendance2[0]->attendance_status != 'Absent') {

                                $saturday_parse = Carbon::parse($friday)->addDays(1);
                                $saturday_format = Carbon::parse($saturday_parse)->format('Y-M-d');

                                $sunday_parse = Carbon::parse($friday)->addDays(2);
                                $sunday_format = Carbon::parse($sunday_parse)->format('Y-M-d');

                                $mark_weekend_absent[] = $sunday_format;
                                $mark_weekend_absent[] = $saturday_format;

                                foreach ($mark_weekend_absent as $absent) {

                                    $absent = Carbon::parse($absent)->format('Y-M-d');

                                    $mark_absent    = DB::statement("update EMPLOYEES_ATTENDANCE
                                                                          set time_in='08:00', time_out='16:00'
                                                                          where attend_date = '" . $absent . "'
                                                                          and emp_id='" . $emp_id . "'");
                                }
                            }
                        } //SANDWICH FROM FRIDAY TO SUNDAY

                        $monday = Carbon::parse($do->attend_date)->addDays(1);
                        $monday = Carbon::parse($monday)->format('Y-M-d');

                        $get_monday_attendance = DB::select("SELECT emp_id, attend_date, attendance_status
                                                FROM EMPLOYEE_ATTENDANCE_STATUS
                                                where attend_date = '$monday' and emp_id='" . $emp_id . "'");


                        $fridayChk = Carbon::parse($do->attend_date)->subDays(2);
                        $fridayChk = Carbon::parse($fridayChk)->format('Y-M-d');

                        $get_fridayChk_attendance = DB::select("SELECT emp_id, attend_date, attendance_status
                                                FROM EMPLOYEE_ATTENDANCE_STATUS
                                                where attend_date = '$fridayChk' and emp_id='" . $emp_id . "'");


                        //dd($previous_date, $next_date, $get_friday_attendance, $monday_check, $get_monday_check_attendance2);

                        if ($next_date == 'Monday' && $previous_date == 'Friday' && !empty($get_monday_attendance) && !empty($get_fridayChk_attendance)) {
                            //if ($get_monday_attendance[0]->attendance_status == 'Absent' && $get_fridayChk_attendance[0]->attendance_status == 'LEAVE WITHOUT PAY') {
                            if ($get_monday_attendance[0]->attendance_status == 'Absent' && $get_fridayChk_attendance[0]->attendance_status != 'Absent') {

                                $saturday_parse_monday = Carbon::parse($monday)->subDays(2);
                                $saturday_format_monday = Carbon::parse($saturday_parse_monday)->format('Y-M-d');

                                $sunday_parse_monday = Carbon::parse($monday)->subDays(1);
                                $sunday_format_monday = Carbon::parse($sunday_parse_monday)->format('Y-M-d');

                                $mark_weekend_absent_monday[] = $sunday_format_monday;
                                $mark_weekend_absent_monday[] = $saturday_format_monday;

                                foreach ($mark_weekend_absent_monday as $absent_monday) {

                                    $absent = Carbon::parse($absent_monday)->format('Y-M-d');

                                    $mark_absent_monday    = DB::statement("update EMPLOYEES_ATTENDANCE
                                                                          set time_in='08:00', time_out='16:00'
                                                                          where attend_date = '" . $absent . "'
                                                                          and emp_id='" . $emp_id . "'");
                                }
                            }
                        } //SANDWICH FROM SATURDAY TO MONDAY

                        $friday_monday = Carbon::parse($do->attend_date)->subDays(2);
                        $friday_monday = Carbon::parse($friday_monday)->format('Y-M-d');

                        $get_friday_monday_attendance = DB::select("SELECT emp_id, attend_date, attendance_status
                                                FROM EMPLOYEE_ATTENDANCE_STATUS
                                                where attend_date = '$friday_monday' and emp_id='" . $emp_id . "'");



                        $monday_friday = Carbon::parse($do->attend_date)->addDays(1);
                        $monday_friday = Carbon::parse($monday_friday)->format('Y-M-d');

                        $get_friday_monday_attendance2 = DB::select("SELECT emp_id, attend_date, attendance_status
                                                FROM EMPLOYEE_ATTENDANCE_STATUS
                                                where attend_date = '$monday_friday' and emp_id='" . $emp_id . "'");

                        if ($previous_date == 'Friday' && $next_date == 'Monday' && !empty($get_friday_monday_attendance) && !empty($get_friday_monday_attendance2)) {
                            if ($get_friday_monday_attendance[0]->attendance_status == 'Absent' && $get_friday_monday_attendance2[0]->attendance_status == 'Absent') {

                                //dd('aa');
                                $saturday_parse = Carbon::parse($friday_monday)->addDays(1);
                                $saturday_format = Carbon::parse($saturday_parse)->format('Y-M-d');

                                $sunday_parse = Carbon::parse($friday_monday)->addDays(2);
                                $sunday_format = Carbon::parse($sunday_parse)->format('Y-M-d');

                                $mark_weekend_absent[] = $sunday_format;
                                $mark_weekend_absent[] = $saturday_format;

                                foreach ($mark_weekend_absent as $absent) {

                                    $absent = Carbon::parse($absent)->format('Y-M-d');

                                    $mark_absent    = DB::statement("update EMPLOYEES_ATTENDANCE
                                                                          set time_in='08:00', time_out='16:00'
                                                                          where attend_date = '" . $absent . "'
                                                                          and emp_id='" . $emp_id . "'");
                                }
                            }
                        } //SANDWICH FROM FRIDAY TO MONDAY

                    }

                    /*if ($do->attendance_status == 'Holiday') {

                        $mark_holiday_absent = [];

                        $holidayOff = Carbon::parse($do->attend_date)->subDay('1');
                        $holidayOff = Carbon::parse($holidayOff)->format('Y-M-d');


                        $get_holidayOff_attendance = DB::select("SELECT emp_id, attend_date, attendance_status
                                                FROM EMPLOYEE_ATTENDANCE_STATUS
                                                where attend_date = '$holidayOff' and emp_id='" . $emp_id . "'");



                        if (!empty($get_holidayOff_attendance)) {
                            if ($get_holidayOff_attendance[0]->attendance_status == 'Absent') {

                                $pre_parse = Carbon::parse($holidayOff)->addDays(1);
                                $pre_parse = Carbon::parse($pre_parse)->format('Y-M-d');

                                $mark_holiday_absent[] = $pre_parse;

                                foreach ($mark_holiday_absent as $absent){

                                    $absent = Carbon::parse($absent)->format('Y-M-d');

                                    $mark_absent    =DB::statement("update EMPLOYEES_ATTENDANCE
                                                                          set time_in='08:00', time_out='16:00'
                                                                          where attend_date = '".$absent."'
                                                                          and emp_id='".$emp_id."'");

                                }


                            }
                        }

                    }*/
                } //day off foreach


            }
        }

        return view('sandwich.sandwich')
            ->with([
                'projects' => $projects, 'faculties' => $faculties, 'departments' => $departments
            ]);
    }

    public function sandwichReportProjectWise(Request $request)
    {

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        /*$projects = DB::table('projects')->select('*')->orderBy('project', 'ASC')->get();*/

        $projects = DB::select("select project,project_id
                                                            from projects
                                                            where project_id in (select project_id from table(populate_projects('$emp_id')))
                                                            order by project_id");

        if ($request->input('sandwichReport') == 'sandwichReport') {

            $input = $request->all();

            $emp = DB::table('employees')
                ->select('emp_id')
                ->where('PROJECT_ID', '=', $input['project'])
                ->where('emp_status', '=', 'Active')
                ->get();


            $empList = '';
            $emp_leave_data = [];
            foreach ($emp as $row) {

                $emp_id = $row->emp_id;
                //$emp_id = '1004178';
                //$emp_id = '1005306';

                $startdate = date('Y-m-d', strtotime($input['start_date']));

                $end = date('Y-m-d', strtotime($input['end_date']));

                $diff = strtotime($end) - strtotime($startdate);
                $total_days = $diff / 86400 + 1;

                $sandwich = DB::select("select emp_id, attend_date,attendance_status,
                                case when to_char(attend_date,'DY') in ('SAT','SUN') then 'Weekend' end weekend
                                from EMPLOYEE_ATTENDANCE_STATUS
                                where
                                emp_id = '" . $emp_id . "'
                                and attend_date between '$startdate' and '$end'");

                $days_off = DB::select(" SELECT emp_id, attend_date, attendance_status,
                                case when TO_CHAR(attend_date, 'd')IN (1) then 'Weekend' end weekend
                                FROM EMPLOYEE_ATTENDANCE_STATUS
                                where
                                attend_date between '$startdate' and '$end'
                                and emp_id='" . $emp_id . "'");
                //dd($days_off);
                foreach ($days_off as $do) {
                    if ($do->weekend == 'Weekend') {
                        $friday_is_absent = 0;
                        $monday_is_absent = 0;
                        $mark_weekend_absent = [];
                        $mark_weekend_absent_monday = [];

                        //DB::enableQueryLog();

                        $previous_date = date('l', strtotime($do->attend_date . ' - 2 days'));
                        $next_date = date('l', strtotime($do->attend_date . ' + 1 days'));

                        $friday = Carbon::parse($do->attend_date)->subDays(2);
                        $friday = Carbon::parse($friday)->format('Y-M-d');

                        $get_friday_attendance = DB::select("SELECT emp_id, attend_date, attendance_status
                                                FROM EMPLOYEE_ATTENDANCE_STATUS
                                                where attend_date = '$friday' and emp_id='" . $emp_id . "'");

                        $monday_check = Carbon::parse($do->attend_date)->addDays(1);
                        $monday_check = Carbon::parse($monday_check)->format('Y-M-d');

                        $get_monday_check_attendance2 = DB::select("SELECT emp_id, attend_date, attendance_status
                                                FROM EMPLOYEE_ATTENDANCE_STATUS
                                                where attend_date = '$monday_check' and emp_id='" . $emp_id . "'");


                        if ($previous_date == 'Friday' && $next_date == 'Monday' && !empty($get_friday_attendance) && !empty($get_monday_check_attendance2)) {
                            //if ($get_friday_attendance[0]->attendance_status == 'Absent' && $get_monday_check_attendance2[0]->attendance_status == 'LEAVE WITHOUT PAY') {
                            if ($get_friday_attendance[0]->attendance_status == 'Absent' && $get_monday_check_attendance2[0]->attendance_status != 'Absent') {

                                $saturday_parse = Carbon::parse($friday)->addDays(1);
                                $saturday_format = Carbon::parse($saturday_parse)->format('Y-M-d');

                                $sunday_parse = Carbon::parse($friday)->addDays(2);
                                $sunday_format = Carbon::parse($sunday_parse)->format('Y-M-d');

                                $mark_weekend_absent[] = $sunday_format;
                                $mark_weekend_absent[] = $saturday_format;

                                foreach ($mark_weekend_absent as $absent) {

                                    $absent = Carbon::parse($absent)->format('Y-M-d');

                                    $mark_absent    = DB::statement("update EMPLOYEES_ATTENDANCE
                                                                          set time_in='08:00', time_out='16:00'
                                                                          where attend_date = '" . $absent . "'
                                                                          and emp_id='" . $emp_id . "'");
                                }
                            }
                        } //SANDWICH FROM FRIDAY TO SUNDAY

                        $monday = Carbon::parse($do->attend_date)->addDays(1);
                        $monday = Carbon::parse($monday)->format('Y-M-d');

                        $get_monday_attendance = DB::select("SELECT emp_id, attend_date, attendance_status
                                                FROM EMPLOYEE_ATTENDANCE_STATUS
                                                where attend_date = '$monday' and emp_id='" . $emp_id . "'");


                        $fridayChk = Carbon::parse($do->attend_date)->subDays(2);
                        $fridayChk = Carbon::parse($fridayChk)->format('Y-M-d');

                        $get_fridayChk_attendance = DB::select("SELECT emp_id, attend_date, attendance_status
                                                FROM EMPLOYEE_ATTENDANCE_STATUS
                                                where attend_date = '$fridayChk' and emp_id='" . $emp_id . "'");

                        if ($next_date == 'Monday' && $previous_date == 'Friday' && !empty($get_monday_attendance) && !empty($get_fridayChk_attendance)) {
                            //if ($get_monday_attendance[0]->attendance_status == 'Absent' && $get_fridayChk_attendance[0]->attendance_status == 'LEAVE WITHOUT PAY') {
                            if ($get_monday_attendance[0]->attendance_status == 'Absent' && $get_fridayChk_attendance[0]->attendance_status != 'Absent') {

                                $saturday_parse_monday = Carbon::parse($monday)->subDays(2);
                                $saturday_format_monday = Carbon::parse($saturday_parse_monday)->format('Y-M-d');

                                $sunday_parse_monday = Carbon::parse($monday)->subDays(1);
                                $sunday_format_monday = Carbon::parse($sunday_parse_monday)->format('Y-M-d');

                                $mark_weekend_absent_monday[] = $sunday_format_monday;
                                $mark_weekend_absent_monday[] = $saturday_format_monday;

                                foreach ($mark_weekend_absent_monday as $absent_monday) {

                                    $absent = Carbon::parse($absent_monday)->format('Y-M-d');

                                    $mark_absent_monday    = DB::statement("update EMPLOYEES_ATTENDANCE
                                                                          set time_in='08:00', time_out='16:00'
                                                                          where attend_date = '" . $absent . "'
                                                                          and emp_id='" . $emp_id . "'");
                                }
                            }
                        } //SANDWICH FROM SATURDAY TO MONDAY

                        $friday_monday = Carbon::parse($do->attend_date)->subDays(2);
                        $friday_monday = Carbon::parse($friday_monday)->format('Y-M-d');

                        $get_friday_monday_attendance = DB::select("SELECT emp_id, attend_date, attendance_status
                                                FROM EMPLOYEE_ATTENDANCE_STATUS
                                                where attend_date = '$friday_monday' and emp_id='" . $emp_id . "'");



                        $monday_friday = Carbon::parse($do->attend_date)->addDays(1);
                        $monday_friday = Carbon::parse($monday_friday)->format('Y-M-d');

                        $get_friday_monday_attendance2 = DB::select("SELECT emp_id, attend_date, attendance_status
                                                FROM EMPLOYEE_ATTENDANCE_STATUS
                                                where attend_date = '$monday_friday' and emp_id='" . $emp_id . "'");

                        if ($previous_date == 'Friday' && $next_date == 'Monday' && !empty($get_friday_monday_attendance) && !empty($get_friday_monday_attendance2)) {
                            if ($get_friday_monday_attendance[0]->attendance_status == 'Absent' && $get_friday_monday_attendance2[0]->attendance_status == 'Absent') {

                                //dd('aa');
                                $saturday_parse = Carbon::parse($friday_monday)->addDays(1);
                                $saturday_format = Carbon::parse($saturday_parse)->format('Y-M-d');

                                $sunday_parse = Carbon::parse($friday_monday)->addDays(2);
                                $sunday_format = Carbon::parse($sunday_parse)->format('Y-M-d');

                                $mark_weekend_absent[] = $sunday_format;
                                $mark_weekend_absent[] = $saturday_format;

                                foreach ($mark_weekend_absent as $absent) {

                                    $absent = Carbon::parse($absent)->format('Y-M-d');

                                    $mark_absent    = DB::statement("update EMPLOYEES_ATTENDANCE
                                                                          set time_in='08:00', time_out='16:00'
                                                                          where attend_date = '" . $absent . "'
                                                                          and emp_id='" . $emp_id . "'");
                                }
                            }
                        } //SANDWICH FROM FRIDAY TO MONDAY

                    }
                }
            }
        }

        return view('sandwich.sandwich_project_wise')
            ->with([
                'projects' => $projects
            ]);
    }
}

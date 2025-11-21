<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PDF;

class AttendanceSheetController extends Controller
{
    public function attendanceSheet(Request $request)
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


        $attendance_sheet = DB::select("select emp_id,attend_date,time_in,time_out,current_time_in,current_time_out,extra_hrs,short_hrs,casual_leave,earned_leave,maternity_leave_wp,hajj_leave,
        study_leave_wp,study_leave_wop,leave_wop,attendance_status
        from employee_attendance_status
        where emp_id='" . $emp_id . "' and attend_date between '$prevous' and '$current' order by attend_date desc");
        //dd($attendance_sheet);

        return view("emp_dashboard.attendance_sheet")->with(['attendance_sheet' => $attendance_sheet]);
    }

    public function attendanceSheetSearchPost(Request $request)
    {
        $input = $request->all();

        $start_date = date('d/m/Y', strtotime($input['start_date']));
        $end_date = date('d/m/Y', strtotime($input['end_date']));

       $start =date('d-M-Y',strtotime($request->start_date));
       $end =date('d-M-Y',strtotime($request->end_date));


        //dd($start_date);
        $userprofile = $request->session()->get('userinfo');
        //GET EMPLOYEE CODE
        $emp_id = $userprofile->emp_id;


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
        //dd($user_profile);


        /*$last_month_att = DB::select("select emp_id,attend_date,time_in,time_out,current_time_in,current_time_out,extra_hrs,short_hrs,casual_leave,earned_leave,maternity_leave_wp,hajj_leave,
        study_leave_wp,study_leave_wop,leave_wop,attendance_status
        from employee_attendance_status
        where emp_id='" . $emp_id . "' and attend_date between TO_DATE('" . $start_date . "','dd/mm/yyyy') and TO_DATE('" . $end_date . "','dd/mm/yyyy') ");*/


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
        PDF::SetTitle('Last Month Employee Attendance');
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

        PDF::Text(62, 26, "From Date: " .$start . "    To    Date: " . $end . " ");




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


        PDF::Output('HU-' . $user_profile[0]->emp_id . '.pdf', 'I');


    }

    public function attendanceSheetLastMonth(Request $request)
    {

//        $input = $request->all();

        $userprofile = $request->session()->get('userinfo');
        //GET EMPLOYEE CODE

        $emp_id = $userprofile->emp_id;
        //dd($emp_id);

        $start_dateee = date('Y/m/d', strtotime('-20 days'));
        $start_date = date('21-m-Y', strtotime("-1 months", strtotime($start_dateee)));
        $end_date = date('20-m-Y', strtotime("-0 months", strtotime($start_dateee)));
        //dd($start_date);
        //        if(date('d')>20){
        //            $prevous = date('Y-m', strtotime("-0 months", strtotime($startdate))) . '-21';
        //        }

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
        //dd($user_profile);


        /*$last_month_att = DB::select("select emp_id,attend_date,time_in,time_out,current_time_in,current_time_out,extra_hrs,short_hrs,casual_leave,earned_leave,maternity_leave_wp,hajj_leave,
        study_leave_wp,study_leave_wop,leave_wop,attendance_status
        from employee_attendance_status
        where emp_id='" . $emp_id . "' and attend_date between TO_DATE('" . $start_date . "','dd/mm/yyyy') and TO_DATE('" . $end_date . "','dd/mm/yyyy') ");*/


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
        PDF::SetTitle('Last Month Employee Attendance');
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
        PDF::Text(62, 26, "From Date: " . date('d M Y', strtotime($start_date)) . "    To    Date: " . date('d M Y', strtotime($end_date)) . " ");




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


        PDF::Output('HU-' . $user_profile[0]->emp_id . '.pdf', 'I');
    }



    public function attendanceSheetNaimatBegum()
    {

        return view("hr_reports.att_report-naimat-begum.att_report_naimat_begu_all_emp");
    }

    public function attendanceSheetNaimatBegumPost(Request $request)
    {
        $input = $request->all();
        //dd($input);
        $prevous = date('Y-m-d', strtotime($input['start_date']));
        $end = date('Y-m-d', strtotime($input['end_date']));
        // $input = $request->all();

        //$naimat_Begum_all_emp21212=DB::select(" select emp_id from employees where project_id='8' and emp_status='Active'");

        //$naimat_Begum_all_emp_count=DB::select(" select count(emp_id) from employees where project_id='8' and emp_status='Active'");

        $naimat_Begum_all_emp = DB::table('employees')->select('*')->where('project_id', '8')->where('emp_status', '=', 'Active')->whereIn('emp_id', ['1005552', '1003725', '1005121', '1005131', '10727', '1004918', '1002307', '1005099', '1005142', '1005130', '1005076', '1005102', '1005376', '1005294', '1005134', '1005379', '1004480', '1004983', '1003444', '1005149'])->get();


        foreach ($naimat_Begum_all_emp as $key => $val) {

            $emp_id = $val->emp_id;

            $user_profile = DB::select("select emp.emp_id,emp.project_id,emp.emp_name,emp.father_name,emp.appointment_date,emp.gross_salary,
            emp.account_no,emp.payment_mode,emp.grade,emp.house_phone_no,emp.office_phone_no,emp.cell_no,emp.nic,emp.machine_id,emp.permanent_address,
            emp.current_address,emp.dob,emp.gender,emp.religion,emp.marital_status,emp.emp_status,emp.admin_user,emp.probation_date,emp.nic_expiry_date,
            emp.institute,emp.initial_joining_date,emp.profile_status,emp.official_email,emp.personal_email,emp.payscale,emp.type,emp.category,emp.hod,
            emp.report_to,emp.confirmation_date,emp.vaccine,
            dept.department_name,desig.designation,emp2.emp_name hod,ap_nat.appointment_nature
            from employees emp,departments dept,emp_designation desig,employees emp2,appointment_nature ap_nat
            where
            dept.department_id=emp.department_id
            and desig.designation_id=emp.designation_id
            and emp2.emp_id=emp.hod
            and emp.APPOINTMENT_NATURE_ID=ap_nat.APPOINTMENT_NATURE_ID
            and emp.emp_id='" . $emp_id . "'");


            $last_month_att = DB::select("select emp_id,attend_date,time_in,time_out,current_time_in,current_time_out,extra_hrs,short_hrs,casual_leave,earned_leave,maternity_leave_wp,hajj_leave,
        study_leave_wp,study_leave_wop,leave_wop,attendance_status
        from employee_attendance_status
        where emp_id='" . $emp_id . "' and attend_date between '$prevous' and '$end' order by attend_date desc");
            //dd($last_month_att);
            $present = DB::select(" select count(attendance_status) present  from employee_attendance_status Where
                                    emp_id ='" . $emp_id . "' and  attendance_status='Present' and
                                   Attend_Date between '$prevous' and '$end'");
            $absent = DB::select(" select count(attendance_status) absent  from employee_attendance_status Where
                                    emp_id ='" . $emp_id . "' and  attendance_status='Absent' and
                                   Attend_Date between '$prevous' and '$end'");
            $days_off = DB::select(" select count(attendance_status) day_off  from employee_attendance_status Where
                                    emp_id ='" . $emp_id . "' and  attendance_status='Day Off' and
                                   Attend_Date between '$prevous' and '$end'");

            $leaveBal = DB::table('employee_leaves_entitled')->select('casual_leave', 'earned_leave')->where('emp_id', $emp_id)->first();
            //dd($leaveBal);
            $current = date('Y/m/d');

            $current_year = date('Y');
            // set document information
            PDF::SetAuthor('HAMDARD UNIVERSITY');
            PDF::SetTitle('Time Sheet');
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


            $userutl = public_path("assets/images/payslip-logo.jpg");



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
            PDF::Text(66, 10, "A Project of Hamdard University");


            PDF::SetFont('times', '', 13);
            PDF::line(70, 24, 130, 24);
            PDF::Text(70, 18, "Employee Monthly Time Sheet");

            PDF::SetFont('times', '', 10);
            PDF::line(62, 30, 138, 30);
            PDF::Text(62, 26, "From Date: " . date('d M Y', strtotime($prevous)) . "    To    Date: " . date('d M Y', strtotime($end)) . " ");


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
            PDF::Text(5, 33, "ID:                              " . $user_profile[0]->emp_id);

            PDF::SetFont('times', 'B', 10);
            PDF::Text(5, 39, "Name:                        " . $user_profile[0]->emp_name);

            PDF::SetFont('times', 'B', 10);
            PDF::Text(5, 45, "Designation:              " .  $user_profile[0]->designation . " ");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(5, 51, "Department:             " . $user_profile[0]->department_name  . " ");


            PDF::SetFont('times', 'B', 10);
            PDF::Text(125, 45, "D.O.A");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(142, 45, " " . isset($user_profile[0]->initial_joining_date) ? date('d M Y', strtotime($user_profile[0]->initial_joining_date)) : '-' . " ");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(125, 51, "Status");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(142, 51, " " . isset($user_profile[0]->emp_status) ? $user_profile[0]->emp_status : '-' . " ");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(164, 33, " " .  $user_profile[0]->appointment_nature . " ");

            PDF::SetFont('times', 'B', 10);
            PDF::Text(165, 39, "Current Balance");

            PDF::SetFont('times', 'B', 10);

            PDF::Text(167, 45, "CL          " . $leaveBal->casual_leave . " ");


            PDF::SetFont('times', 'B', 10);


            PDF::Text(167, 51, "EL          " . $leaveBal->earned_leave . " ");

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
                        <th width="40px"  align="center"><strong>S.No</strong></th>
                        <th width="90px"  align="center"><strong>Day</strong></th>
                        <th width="90px"  align="center"><strong>Date</strong></th>
                        <th width="90px"  align="center"><strong>In Time</strong></th>
                        <th width="90px"  align="center"><strong>Out Time</strong></th>
                         <th width="80px"  align="center"><strong>Work Hr</strong></th>
                        <th width="100px"  align="center"><strong>Roster Time</strong></th>
                        <th width="130px"  align="center"><strong>Attendance Status</strong></th>
                        </tr>';
            $totalw = 0;
            foreach ($last_month_att as $key => $val) {

                $tbl .= '<tr  style="text-align: left;">';
                $tbl .= '<td align="center">' . ++$key . '</td>';
                $tbl .= '<td align="center">' . htmlspecialchars_decode(date('l', strtotime($val->attend_date))) . '</td>';
                $tbl .= '<td align="center">' . date('d M Y', strtotime($val->attend_date)) . '</td>';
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
                $tbl .= ' <td align="center">' . $result . '</td>';
                $tbl .= '<td align="center">' . $val->time_in . '-' . $val->time_out . '</td>';
                $tbl .= '<td align="center">' . $val->attendance_status . '</td>';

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
            $tbl .= '<td align="center"><strong>Total Work Hr</strong></td>';
            $tbl .= '<td align="center"><strong>' . $total_wr_hr . '</strong></td>';
            $tbl .= '<td align="center"><strong>Present Days</strong></td>';
            $tbl .= '<td align="center"><strong>' . $present[0]->present . '</strong></td>';

            $tbl .= '</tr>';
            $tbl .= '<tr>';
            $tbl .= '<td align="center"></td>';
            $tbl .= '<td align="center"><strong></strong></td>';
            $tbl .= '<td align="center"><strong></strong></td>';
            $tbl .= '<td align="center"><strong></strong></td>';
            $tbl .= '<td align="center"><strong></strong></td>';
            $tbl .= '<td align="center"><strong></strong></td>';
            $tbl .= '<td align="center"><strong>Absent Days</strong></td>';
            $tbl .= '<td align="center"><strong>' . $absent[0]->absent . '</strong></td>';

            $tbl .= '</tr>';

            $tbl .= '</table>';




            PDF::SetXY(5, 60);
            PDF::writeHTML($tbl, true, false, false, false, '');
        }

        PDF::Output('HU-' . $user_profile[0]->emp_id . '.pdf', 'I');



        //$userprofile = $request->session()->get('userinfo');
        //GET EMPLOYEE CODE
        //$emp_id = $userprofile->emp_id;




    }
}

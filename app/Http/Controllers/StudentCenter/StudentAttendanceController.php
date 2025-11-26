<?php

namespace App\Http\Controllers\StudentCenter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Students\StudentEnrollment;
use View;
use App\Traits\SearchStudentSessionData;
use Carbon\Carbon;
use PDF;
use Auth;

class StudentAttendanceController extends Controller
{
    use SearchStudentSessionData;
    public function view_student_attendance(Request $request)
    {
        $attendance_list = [];
        $offer_type = [];
        $data = "";
        $student_id = "";
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
        // $student_id = $request->searchstudents;
        //        input('searchstudents');
        $data = "";
        //        $student_id=$request->std_id;
        //    $student_id="";
        $search_message = true;
        //        $existing_limit="";
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        // if (isset( $SubmitBtn)) {
        // dd($request);
        $search_message = false;
        // $student_id = $student_id;
        // $data=StudentEnrollment::where('student_id',$student_id)->first();
        $emp_id = Auth::user()->emp_id;
        $data = DB::table('students_enrollment_report')
            ->where('student_id', $student_id)
            ->first();
          $data = fetchLowercaseResults($data);

        // }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        $attendance_list = DB::select("select course_id,
        offer_id,base_offer_id,'Print' as Print,
        (select offer_type from course_offering where offer_id=a.base_offer_id) as Offer_type,
        (select course_title from courses where course_id=a.course_id) course_title,
        (select credit_hrs from courses where course_id=a.course_id) as Credit_Hrs,
        (select emp_id from course_offering_detail where offer_no=a.offer_no) Emp_id,
        (select emp_name from employees where emp_id=(select emp_id from course_offering_detail where offer_no=a.offer_no)) LECTURER,
        offer_no,
        (select per from individual_std_attendance_per where student_id=a.student_id and offer_no=a.offer_no) as Attend_percentage
        from STUDENT_COURSE_REGISTERATION a
        where student_id='" . $student_id . "'
        and base_offer_id in (select offer_id from all_offerings)
        order by base_offer_id desc,course_title");
        //    dd($attendance_list);
          $attendance_list = fetchLowercaseResults($attendance_list);

        $offer_type = DB::select("SELECT base_offer_id
        FROM STUDENT_COURSE_REGISTERATION a
        WHERE student_id='" . $student_id . "'
            AND base_offer_id IN (SELECT offer_id FROM all_offerings)
        GROUP BY base_offer_id order by base_offer_id desc");

          $offer_type = fetchLowercaseResults($offer_type);


        // dd($offer_type);
        return view('student_center.student_attendance.view_student_attendance', [
            'attendance_list' => $attendance_list,
            'offer_type' => $offer_type,
            'student_id' => $student_id,
            'data' => $data
        ]);
    }
    public function student_attendance_list(Request $request)
    {
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
        // $student_id = $request->searchstudents;
        //        input('searchstudents');
        $data = "";
        //        $student_id=$request->std_id;
        //    $student_id="";
        $search_message = true;
        //        $existing_limit="";
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        if (isset($SubmitBtn)) {
            // dd($request);
            $search_message = false;
            $student_id = $student_id;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                ->where('student_id', $student_id)
                ->first();
          $data = fetchLowercaseResults($data);

        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
     $attendance_list = DB::select("select course_id,
        offer_id,base_offer_id,'Print' as Print,
        (select offer_type from course_offering where offer_id=a.base_offer_id) as Offer_type,
        (select course_title from courses where course_id=a.course_id) course_title,
        (select credit_hrs from courses where course_id=a.course_id) as Credit_Hrs,
        (select emp_id from course_offering_detail where offer_no=a.offer_no) Emp_id,
        (select emp_name from employees where emp_id=(select emp_id from course_offering_detail where offer_no=a.offer_no)) LECTURER,
        offer_no,
        (select per from individual_std_attendance_per where student_id=a.student_id and offer_no=a.offer_no) as Attend_percentage
        from STUDENT_COURSE_REGISTERATION a
        where student_id='" . $student_id . "'
        and base_offer_id in (select offer_id from all_offerings)
        order by base_offer_id desc,course_title");
        //    dd($attendance_list);
          $attendance_list = fetchLowercaseResults($attendance_list);
        //    dd($attendance_list);

        $offer_type = DB::select("SELECT base_offer_id
        FROM STUDENT_COURSE_REGISTERATION a
        WHERE student_id='" . $student_id . "'
            AND base_offer_id IN (SELECT offer_id FROM all_offerings)
        GROUP BY base_offer_id order by base_offer_id desc");

          $offer_type = fetchLowercaseResults($offer_type);

        // dd($offer_type);
        return view('student_center.student_attendance.view_student_attendance', [
            'attendance_list' => $attendance_list,
            'offer_type' => $offer_type,
            'student_id' => $student_id,
            'data' => $data
        ]);
    }

    public function appendrow_forattendancedetail(Request $request)
    {
        $offer_no = $request->offer_no;
        $student_id = $request->student_id;
        $add = '';
        $attendance_detail_list = DB::select("
    SELECT
        a.STUDENT_ID,
        a.OFFER_ID,
        a.OFFER_NO,
        a.ATTENDANCE_DATE,
        DATE_FORMAT(a.ATTENDANCE_DATE, '%d-%b-%Y') AS attendance_date_formatted,
        'Day' AS Day_Name,
        a.COURSE_ID,

        (SELECT course_title FROM courses WHERE course_id = a.course_id) AS course_title,

        (SELECT emp_name FROM employees WHERE emp_id = a.entry_user) AS entered_by,

        a.EMP_ID,
        a.ENTRY_USER,

        (SELECT emp_name FROM employees WHERE emp_id = a.emp_id) AS emp_name,

        a.ATTENDANCE_STATUS,

        CASE
            WHEN a.attendance_status = 'P' THEN 'black'
            WHEN a.attendance_status = 'A' THEN 'red'
        END AS the_color

    FROM STUDENT_ATTENDANCE a
    WHERE a.student_id = ?
      AND a.offer_no = ?
    ORDER BY a.attendance_date DESC
", [
    $student_id,
    $offer_no
]);

$attendance_detail_list = fetchLowercaseResults($attendance_detail_list);

        // dd($attendance_detail_list);

        $add .= '<tr style="color: #2587be">
            <td colspan="4"><label><b>' . $attendance_detail_list[0]->course_title . '</b></label></td>
            </tr>';

        foreach ($attendance_detail_list as $key => $value) {
            $add .= '<tr style="color:' . $value->the_color . '">';
            $add .= '<td>' . $value->emp_name . '</td>';
            $add .= '<td>' . date('d-F-Y', strtotime($value->attendance_date)) . '</td>';
            $add .= '<td>' . $value->day_name . '</td>';
            $add .= '<td>' . $value->attendance_status . '</td>';
            $add .= '</tr>';
        }

        // dd($attendance_detail_list);

        return response()->json([
            'attendance_detail_append_row' => $add
        ]);
    }

    public function edit_student_attendance(Request $request)
    {
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
        // $student_id = $request->input('searchstudents');
        $offer_type1 = DB::select("select offer_id,base_offer_id,
        (select offer_type from course_offering where offer_id=a.base_offer_id) as Offer_type
        from STUDENT_COURSE_REGISTERATION a
                        where student_id='" . $student_id . "'");
$offer_type1 = fetchLowercaseResults($offer_type1);

        // dd($offer_type1);
        $attendance_list = DB::select("select course_id,
        offer_id,base_offer_id,'Print' as Print,
        (select offer_type from course_offering where offer_id=a.base_offer_id) as Offer_type,
        (select course_title from courses where course_id=a.course_id) course_title,
        (select credit_hrs from courses where course_id=a.course_id) as Credit_Hrs,
        (select emp_id from course_offering_detail where offer_no=a.offer_no) Emp_id,
        (select emp_name from employees where emp_id=(select emp_id from course_offering_detail where offer_no=a.offer_no)) LECTURER,
        offer_no,
        (select per from individual_std_attendance_per where student_id=a.student_id and offer_no=a.offer_no) as Attend_percentage
        from STUDENT_COURSE_REGISTERATION a
        where student_id='" . $student_id . "'
        and base_offer_id in (select offer_id from all_offerings)
        order by base_offer_id desc,course_title");
$attendance_list = fetchLowercaseResults($attendance_list);

        //    dd($attendance_list);
        $data = "";
        //        $student_id=$request->std_id;
        //    $student_id="";
        $search_message = true;
        //        $existing_limit="";
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        if (isset($SubmitBtn)) {
            // dd($request);
            $search_message = false;
            $student_id = $student_id;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')

                ->where('student_id', $student_id)
                ->first();
$data = fetchLowercaseResults($data);

        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }

        return view('student_center.student_attendance.edit_student_attendance', [
            'attendance_list' => $attendance_list,
            'student_id' => $student_id,
            'offer_type1' => $offer_type1,
            'data' => $data
        ]);
    }

    // PDF
    public function student_attendance_view_pdf($id, $bi)
    {
        $student_id = decrypt($id);
        $base_offer_id = decrypt($bi);
        // dd($base_offer_id);
        // $student_id="277-2017";

        // $std_att_list = DB::select("select
        // a.student_id,
        // to_char(b.attendance_Date,'DD-FMmonth-YYYY') as day,
        // to_number(to_char(b.attendance_Date,'YYMMDD')) as for_order,
        // a.course_id,
        // a.offer_type,
        // a.course_title,
        // a.emp_id,
        // a.teacher as lecturer,
        // a.offer_no,
        // a.offer_id,
        // a.base_offer_id,
        // nvl(b.attendance_status,'-') as attendance_status,
        // b.occurance,
        // b.sessions,
        // (select project from projects where project_id=(select project_id from students_enrollment_report where student_id=a.student_id)) project,
        // (select Faculty from faculties where faculty_id=(select faculty_id from students_enrollment_report where student_id=a.student_id)) Faculty,
        // (select Program_name from programs where program_id=(select program_id from students_enrollment_report where student_id=a.student_id)) as Program,
        // (select department_name from departments where department_id=(select department_id from students_enrollment_report where student_id=a.student_id)) as Department
        // from student_course_Reg_report a,student_attendance b
        // where a.offer_no=b.offer_no(+)
        // and a.student_id=b.student_id(+)
        // and a.student_id='$student_id'
        // and a.base_offer_id='$base_offer_id'");

        $get_offer_type = DB::table('student_course_Reg_report')->select('offer_type')->where(['student_id' => $student_id, 'offer_id' => $base_offer_id])->first();
$get_offer_type = fetchLowercaseResults($get_offer_type);
// dd($get_offer_type);
        // $std_offer_no_list = DB::select("select
        // a.student_id,
        // a.course_title,
        // a.offer_no
        // from student_course_Reg_report a,student_attendance b
        // where a.offer_no=b.offer_no(+)
        // and a.student_id=b.student_id(+)
        // and a.student_id='$student_id'
        // and a.base_offer_id='$base_offer_id' GROUP BY
        // a.student_id,
        // a.course_title,
        // a.offer_no order by course_title asc");

        $std_offer_no_list = DB::select("
    SELECT
        a.student_id,
        a.course_title,
        a.offer_no
    FROM student_course_reg_report a
    LEFT JOIN student_attendance b
        ON a.offer_no = b.offer_no
        AND a.student_id = b.student_id
    WHERE a.student_id = ?
      AND a.base_offer_id = ?
    GROUP BY
        a.student_id,
        a.course_title,
        a.offer_no
    ORDER BY a.course_title ASC
", [
    $student_id,
    $base_offer_id
]);


$std_offer_no_list = fetchLowercaseResults($std_offer_no_list);

        // dd($std_offer_no_list,$student_id);
        $offer_type_for_heading = $get_offer_type->offer_type;
        // dd($get_offer_type->offer_type);
        //Trial
        //Get Student Data
        //Get Student Data
        // set document information
        //AR
        //***SET HEADER***
        $userprofile = session()->get('userinfo');
        $login_username = $userprofile->emp_name;
        $data = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
$data = fetchLowercaseResults($data);

        PDF::setHeaderCallback(function ($pdf) use ($data, $login_username, $offer_type_for_heading) {

            PDF::SetFont('times', '', 9);
            PDF::Text(230, 15, "From the Desk of");
            PDF::SetFont('times', 'B', 9);
            PDF::Text(254, 15, $login_username);

            PDF::SetFont('times', '', 9);
            PDF::Text(266, 6, " " . date('D d M Y') . "");

            PDF::SetFont('times', '', 9);
            PDF::Text(272, 10, "(" . date('h:m a') . ")");
            // Set font
            $userutl = public_path("/assets/images/payslip-logo.jpg");
            PDF::Image($userutl, 0, 0, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
            PDF::SetXY(0, 0);

            PDF::SetFont('times', '', 18);
            PDF::Text(20, 3, "HAMDARD UNIVERSITY");

            PDF::SetFont('times', '', 10);
            PDF::Text(20, 10, "" . $data->project . "");

            PDF::SetFont('times', '', 10);
            PDF::Text(20, 14, "" . $data->faculty . "");

            PDF::SetFont('times', '', 10);
            PDF::Text(20, 18, "" . $data->program . "");

            PDF::SetFont('times', 'B', 13);
            PDF::Text(120, 15, "Attendance " . $offer_type_for_heading . "");

            PDF::SetFont('times', 'B', 10);
            if ($data->gender == "Female") {
                PDF::Text(105, 23, "" . $data->student_name . " (" . $data->student_id . ") D/O " . $data->father_name . "");
            } else {
                PDF::Text(105, 23, "" . $data->student_name . " S/O " . $data->father_name . "");
            }

            // Set font
            $pdf->SetY(-500);
            $pdf->SetFont('helvetica', 'I', 8);
            PDF::Cell(517, 1, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
        });

        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Student Attendance');
        PDF::SetSubject('Student Attendance');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // set margins
        PDF::SetMargins(24, 60);
        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        PDF::AddPage('L', 'A4');
        PDF::SetFont('times', '', 8);
        // Trial


        PDF::SetFont('times', '', 8);
        $loop_count = 12;
        $serial_count = 0;
        foreach ($std_offer_no_list as $key => $value) {

            $att_color = "";
            $att_p_total = 0;
            $att_p_session_total = 0;
            $att_total_session = 0;
            $att_a_total = 0;
            $att_per = 0;

            $tbl = '<table border="1">
            <tr>
            <th align="center" style="width:25px;"><b>Sno</b></th>
            <th align="center" style="width:45px;"><b>Offer no</b></th>
            <th align="start" style="width:250px;"> <b>Subject Name</b></th>';

            // $std_att_list = DB::select("select
            // a.student_id,
            // b.attendance_Date,'DDMM' as day,
            // b.attendance_Date,'YYMMDD' as for_order,
            // a.course_id,
            // a.offer_type,
            // a.course_title,
            // a.emp_id,
            // a.teacher as lecturer,
            // a.offer_no,
            // a.offer_id,
            // a.base_offer_id,
            // nvl(b.attendance_status,'-') as attendance_status,
            // b.occurance,
            // b.sessions,
            // (select project from projects where project_id=(select project_id from students_enrollment_report where student_id=a.student_id)) project,
            // (select Faculty from faculties where faculty_id=(select faculty_id from students_enrollment_report where student_id=a.student_id)) Faculty,
            // (select Program_name from programs where program_id=(select program_id from students_enrollment_report where student_id=a.student_id)) as Program,
            // (select department_name from departments where department_id=(select department_id from students_enrollment_report where student_id=a.student_id)) as Department
            // from student_course_Reg_report a,student_attendance b
            // where a.offer_no=b.offer_no(+)
            // and a.student_id=b.student_id(+)
            // and a.student_id='$student_id'
            // and a.offer_no='$value->offer_no'
            // and a.base_offer_id='$base_offer_id'");

            $std_att_list = DB::select("
    SELECT
        a.student_id,
        b.attendance_Date,
        DATE_FORMAT(b.attendance_Date, '%d%m') AS day,
        DATE_FORMAT(b.attendance_Date, '%y%m%d') AS for_order,

        a.course_id,
        a.offer_type,
        a.course_title,
        a.emp_id,
        a.teacher AS lecturer,
        a.offer_no,
        a.offer_id,
        a.base_offer_id,

        COALESCE(b.attendance_status, '-') AS attendance_status,
        b.occurance,
        b.sessions,

        (SELECT project
         FROM projects
         WHERE project_id = (
               SELECT project_id
               FROM students_enrollment_report
               WHERE student_id = a.student_id
         )) AS project,

        (SELECT Faculty
         FROM faculties
         WHERE faculty_id = (
               SELECT faculty_id
               FROM students_enrollment_report
               WHERE student_id = a.student_id
         )) AS Faculty,

        (SELECT Program_name
         FROM programs
         WHERE program_id = (
               SELECT program_id
               FROM students_enrollment_report
               WHERE student_id = a.student_id
         )) AS Program,

        (SELECT department_name
         FROM departments
         WHERE department_id = (
               SELECT department_id
               FROM students_enrollment_report
               WHERE student_id = a.student_id
         )) AS Department

    FROM student_course_Reg_report a
    LEFT JOIN student_attendance b
           ON a.offer_no = b.offer_no
          AND a.student_id = b.student_id

    WHERE a.student_id = '$student_id'
      AND a.offer_no = '$value->offer_no'
      AND a.base_offer_id = '$base_offer_id'
");


$std_att_list = fetchLowercaseResults($std_att_list);


            foreach ($std_att_list as $key => $item) {
                $tbl .= '<th align="center" style="width:13px;">' . $item->day . $item->sessions . '</th>';
            }
            $tbl .= '
        <th align="center" style="width:25px;color:red;"><b>A</b></th>
        <th align="center" style="width:25px;"><b>P</b></th>
        <th align="center" style="width:35px;"><b>Att %</b></th>  </tr> ';



            $tbl .= '<tr>';
            $tbl .= '<td align="center">' . ++$serial_count . '</td>';
            $tbl .= '<td align="center"><span style="color:#008000;" colspan="5">' . $value->offer_no . '</span></td>';
            $tbl .= '<td align="start" style="width:250px;"> ' . $value->course_title . ' </td>';


            foreach ($std_att_list as $key => $item) {

                if ($item->attendance_status == "P") {
                    $att_p_total += 1;
                    $att_p_session_total += $item->sessions;
                    $att_color = "";
                } elseif ($item->attendance_status == "A") {
                    $att_a_total += 1;
                    $att_color = "red";
                } else {
                }

                $att_total_session += $item->sessions;
                $tbl .= '<td align="center" style="color:' . $att_color . '">' . $item->attendance_status . '</td>';
            }

            if ($att_total_session != 0 && $att_p_session_total != 0) {
                $att_per = $att_p_session_total / $att_total_session * 100;
            }

            $tbl .= '<td align="center" style="color:red"><b>' . $att_a_total . '</b></td>';
            $tbl .= '<td align="center"><b>' . $att_p_total . '</b></td>';
            $tbl .= '<td align="center"><b>' . ceil($att_per) . '</b></td>';

            $tbl .= '</tr>';


            $tbl .= '</table>';
            $loop_count += 17;
            // dd($tbl);
            // PDF::SetXY(5, 60);
            PDF::writeHTMLCell(210, 8, 4, $loop_count, $tbl, 0, 0, 0, true, 'C', true);
        }





        // Trial

        // $tbl = '<table>';



        // For Offer no
        //     foreach ($std_offer_no_list as $key => $value) {

        // $att_color="";
        // $att_p_total=0;
        // $att_total_days=0;
        // $att_a_total=0;
        // $att_per=0;

        //         $std_att_list = DB::select("select
        //         a.student_id,
        //         to_char(b.attendance_Date,'DD-FMmonth-YYYY') as day,
        //         to_number(to_char(b.attendance_Date,'YYMMDD')) as for_order,
        //         a.course_id,
        //         a.offer_type,
        //         a.course_title,
        //         a.emp_id,
        //         a.teacher as lecturer,
        //         a.offer_no,
        //         a.offer_id,
        //         a.base_offer_id,
        //         nvl(b.attendance_status,'-') as attendance_status,
        //         b.occurance,
        //         b.sessions,
        //         (select project from projects where project_id=(select project_id from students_enrollment_report where student_id=a.student_id)) project,
        //         (select Faculty from faculties where faculty_id=(select faculty_id from students_enrollment_report where student_id=a.student_id)) Faculty,
        //         (select Program_name from programs where program_id=(select program_id from students_enrollment_report where student_id=a.student_id)) as Program,
        //         (select department_name from departments where department_id=(select department_id from students_enrollment_report where student_id=a.student_id)) as Department
        //         from student_course_Reg_report a,student_attendance b
        //         where a.offer_no=b.offer_no(+)
        //         and a.student_id=b.student_id(+)
        //         and a.student_id='$student_id'
        //         and a.offer_no='$value->offer_no'
        //         and a.base_offer_id='$base_offer_id'");


        //     $tbl .= '<tr> <td colspan="5" style="height: 10px;color:red;font-size:11px;border-bottom:1px solid black;border-top:1px solid black"><span style="color:#008000;" colspan="5">'.$value->offer_no.'</span> '.$value->course_title.'</td></tr>';
        //     // $tbl .= '<tr>';
        //     // $tbl .= '<td align="center" style=""><strong><span style="color:#008000;" colspan="5">'.$value->offer_no.'</span> '.$value->course_title.'</strong></td>';
        //     // $tbl .='</tr>';

        //     // For Att
        //     foreach ($std_att_list as $key => $item) {
        //    if ($item->attendance_status == "P") {
        //     $att_p_total+=1;
        //     $att_color="";
        //    } elseif($item->attendance_status == "A") {
        //     $att_a_total+=1;
        //     $att_color="red";
        //    }
        //    else {
        //    }

        //    $att_total_days+=1;


        //     $tbl .= '<tr>';
        //     $tbl .= '<td align="start">' . date('d-M-y', strtotime($item->day)) . '</td>';
        //     $tbl .= '<td align="start">'.$item->sessions.'</td>';
        //     $tbl .= '<td align="start">'.$item->offer_no.'</td>';
        //     $tbl .= ' <td align="start">'.$item->course_title.'</td>';
        //     $tbl .= '<td align="center" style="color:'.$att_color.'">'.$item->attendance_status.'</td>';
        //     $tbl .= '</tr>';
        //     // $tbl .= '<tr> <td colspan="5" style="height: 10px;"></td></tr>';
        // }

        // if ($att_total_days !=0 && $att_p_total !=0) {
        //     $att_per=$att_p_total/$att_total_days*100;
        // }

        //     // For Att
        //     $tbl .= '<tr >';
        //     $tbl .= '<td align="start" style="border-top: 1px solid black;border-bottom: 1px solid black;height:15px;"><strong>Total:</strong></td>';
        //     $tbl .= '<td align="center" style="border-top: 1px solid black;color:red;border-bottom: 1px solid black;"></td>';
        //     $tbl .= '<td align="center" colspan="" style="border-top: 1px solid black;border-bottom: 1px solid black;"></td>';
        //     $tbl .= '<td align="center" style="border-top: 1px solid black;border-bottom: 1px solid black;"></td>';
        //     $tbl .= '<td align="center" style="border-top: 1px solid black;border-bottom: 1px solid black; "><strong><span style="color:red;">A : '.$att_a_total.' </span>, P : '.$att_p_total.' , <span style="color:#008000;">Att % : '.round($att_per,2).' % </span></strong></td>';
        //     $tbl .='</tr>';
        // }

        // For Offer no

        // $tbl .= '</table>';
        // // dd($tbl);
        // // PDF::SetXY(5, 60);
        // PDF::writeHTMLCell(210, 8, 5, 60, $tbl, 0, 0, 0, true, 'C', true);

        PDF::Output('Student_Attendance-' . $student_id . '.pdf', 'I');
        // Trial

    }


    public function edit_student_attedance_view()
    {
        $attendance_list = [];
        $offer_type = [];
        $student_id = "";
        $data = "";
        return view('student_center.student_attendance.edit_student_attendance', [
            'attendance_list' => $attendance_list,
            'offer_type' => $offer_type,
            'student_id' => $student_id,
            'data' => $data
        ]);
    }
    public function edit_attendance_by_offerno(Request $request)
    {
        //        dd($request);
        $attendance_list = [];
        $offer_type = [];
        $offer_no = $request->std_offer_no;
        //        dd($offer_no);
        $student_id = $request->std_id;;
        $data = "";
        //        $student_id=$request->std_id;
        //    $student_id="";
        $search_message = true;
        //        $existing_limit="";
        if (isset($request->submitbtn)) {
            // dd($request);
            $search_message = false;
            $student_id = $student_id;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                ->where('student_id', $student_id)
                ->first();
$data = fetchLowercaseResults($data);

        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        $std_attendance = DB::select("
    SELECT
        a.student_id,
        a.offer_id,
        a.offer_no,
        a.attendance_date,
        a.sessions,

        -- MySQL: Day name
        DAYNAME(a.attendance_date) AS Day_Name,

        a.course_id,

        -- Course title
        (SELECT course_title
         FROM courses
         WHERE course_id = a.course_id) AS course_title,

        -- Entered by
        (SELECT CONCAT(UCASE(LEFT(emp_name, 1)), SUBSTRING(emp_name, 2))
         FROM employees
         WHERE emp_id = a.entry_user) AS Enter_by,

        a.emp_id,
        a.entry_user,

        -- Teacher name
        (SELECT CONCAT(UCASE(LEFT(emp_name, 1)), SUBSTRING(emp_name, 2))
         FROM employees
         WHERE emp_id = a.emp_id) AS emp_name,

        a.attendance_status,

        -- Color based on status
        CASE
            WHEN a.attendance_status = 'P' THEN 'black'
            WHEN a.attendance_status = 'A' THEN 'red'
        END AS the_color

    FROM student_attendance a
    WHERE a.student_id = '" . $request->std_id . "'
      AND a.offer_no = '" . $request->std_offer_no . "'
    ORDER BY a.attendance_date DESC
");


$std_attendance = fetchLowercaseResults($std_attendance);

        //        dd($std_attendance);
        $std_id = $request->std_id;
        return view(
            'student_center.student_attendance.update_student_attendance',
            [
                'attendance_list' => $attendance_list,
                'offer_type' => $offer_type,
                'std_attendance' => $std_attendance,
                'offer_no' => $offer_no,
                'std_id' => $std_id,
                'data' => $data
            ]
        );
    }
    public function updateStudentAttendance(Request $request)
    {
        $attendance_list = [];
        $offer_type = [];
        $offer_no = $request->offer_no;
        $std_id = $request->std_id;
        $attendance_date = $request->attendance_date;
        $attendance_status = $request->attendance_type;



        $attendance_date = date('Y-m-d',strtotime($request->attendance_date));
if (!strtotime($attendance_date)) {
    // Prevent MySQL error
    return false;
}
        $testings = DB::table('student_attendance')
            ->where('student_id', '=', $std_id)
            ->where('offer_no', '=', $offer_no)
            ->where('attendance_date',$attendance_date)
            ->update(['attendance_status' => $attendance_status]);

$testings = fetchLowercaseResults($testings);

//   $std_attendance = DB::select("select STUDENT_ID,OFFER_ID,OFFER_NO,ATTENDANCE_DATE,SESSIONS,
//         to_char(attendance_date,'Day') as Day_Name,
//         COURSE_ID,
//         (select course_title from courses where course_id=a.course_id) as Course_title,
//         (select initcap(emp_name) from employees where emp_id=a.entry_user) as Enter_by,
//         EMP_ID,
//         ENTRY_USER,
//         (select initcap(emp_name) from employees where emp_id=a.emp_id) emp_name,
//         ATTENDANCE_STATUS,
//         case when attendance_Status='P' then 'black'
//              when attendance_status='A' then 'red'
//         end the_color
//         from STUDENT_ATTENDANCE a
//         where student_id='" . $std_id . "'
//         and offer_no='" . $offer_no . "'
//         order by attendance_date desc");

$std_attendance = DB::select("
    SELECT
        a.student_id,
        a.offer_id,
        a.offer_no,
        a.attendance_date,
        a.sessions,

        -- MySQL equivalent of to_char(date, 'Day')
        DAYNAME(a.attendance_date) AS Day_Name,

        a.course_id,

        -- Course title
        (SELECT course_title
         FROM courses
         WHERE course_id = a.course_id) AS course_title,

        -- Entered by (INITCAP equivalent)
        (SELECT CONCAT(UCASE(LEFT(emp_name, 1)), SUBSTRING(emp_name, 2))
         FROM employees
         WHERE emp_id = a.entry_user) AS Enter_by,

        a.emp_id,
        a.entry_user,

        -- Teacher name
        (SELECT CONCAT(UCASE(LEFT(emp_name, 1)), SUBSTRING(emp_name, 2))
         FROM employees
         WHERE emp_id = a.emp_id) AS emp_name,

        a.attendance_status,

        -- Color logic
        CASE
            WHEN a.attendance_status = 'P' THEN 'black'
            WHEN a.attendance_status = 'A' THEN 'red'
        END AS the_color

    FROM student_attendance a
    WHERE a.student_id = '$std_id'
      AND a.offer_no = '$offer_no'
    ORDER BY a.attendance_date DESC
");


$std_attendance = fetchLowercaseResults($std_attendance);

// dd($std_attendance);
        return redirect()->back()->with('success', 'Attendance Successfully Updated');
    }
    public function deleteStudentAttendance(Request $request)
    {
        DB::table('student_attendance')
            ->where('student_id', '=', $request->std_id)
            ->where('offer_no', '=', $request->offer_no)
            ->where('attendance_date',  'like', '%' . $request->attendance_date . '%')
            ->delete();
        return redirect()->back()->with('success', 'Attendance Successfully Deleted');
    }
}

<?php

namespace App\Http\Controllers\StudentCenter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Students\StudentEnrollment;
use View;
use App\Traits\SearchStudentSessionData;
use Carbon\Carbon;
use Elibyy\TCPDF\Facades\TCPDF as PDF;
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
    try {

        $offer_no   = $request->offer_no;
        $student_id = $request->student_id;

        // Validate inputs
        if (empty($offer_no) || empty($student_id)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid request. Missing student_id or offer_no.'
            ], 400);
        }

        // Fetch records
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
        ", [$student_id, $offer_no]);

        // Convert keys to lowercase
        $attendance_detail_list = fetchLowercaseResults($attendance_detail_list);

        // Handle empty results
        if (empty($attendance_detail_list)) {
            return response()->json([
                'status' => 'success',
                'attendance_detail_append_row' => '
                    <tr>
                        <td colspan="4" style="color:red; text-align:center;">
                            No attendance record found.
                        </td>
                    </tr>'
            ]);
        }

        // Build table rows
        $add = '';

        // Safe check for course_title in first row
        $course_title = $attendance_detail_list[0]->course_title ?? 'Course Title Not Available';

        $add .= '
            <tr style="color: #2587be">
                <td colspan="4">
                    <label><b>' . htmlspecialchars($course_title) . '</b></label>
                </td>
            </tr>';

        foreach ($attendance_detail_list as $value) {
            $add .= '<tr style="color:' . ($value->the_color ?? 'black') . '">';
            $add .= '<td>' . htmlspecialchars($value->emp_name ?? '-') . '</td>';
            $add .= '<td>' . (!empty($value->attendance_date) ? date('d-F-Y', strtotime($value->attendance_date)) : '-') . '</td>';
            $add .= '<td>' . htmlspecialchars($value->day_name ?? '-') . '</td>';
            $add .= '<td>' . htmlspecialchars($value->attendance_status ?? '-') . '</td>';
            $add .= '</tr>';
        }

        return response()->json([
            'status' => 'success',
            'attendance_detail_append_row' => $add
        ]);

    } catch (\Throwable $e) {

        // Log the real error for debugging
        \Log::error('Attendance Detail Error: ' . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => 'Something went wrong while loading attendance.',
        ], 500);
    }
}



//     public function appendrow_forattendancedetail(Request $request)
//     {
//         $offer_no = $request->offer_no;
//         $student_id = $request->student_id;
//         $add = '';
//         $attendance_detail_list = DB::select("
//     SELECT
//         a.STUDENT_ID,
//         a.OFFER_ID,
//         a.OFFER_NO,
//         a.ATTENDANCE_DATE,
//         DATE_FORMAT(a.ATTENDANCE_DATE, '%d-%b-%Y') AS attendance_date_formatted,
//         'Day' AS Day_Name,
//         a.COURSE_ID,

//         (SELECT course_title FROM courses WHERE course_id = a.course_id) AS course_title,

//         (SELECT emp_name FROM employees WHERE emp_id = a.entry_user) AS entered_by,

//         a.EMP_ID,
//         a.ENTRY_USER,

//         (SELECT emp_name FROM employees WHERE emp_id = a.emp_id) AS emp_name,

//         a.ATTENDANCE_STATUS,

//         CASE
//             WHEN a.attendance_status = 'P' THEN 'black'
//             WHEN a.attendance_status = 'A' THEN 'red'
//         END AS the_color

//     FROM STUDENT_ATTENDANCE a
//     WHERE a.student_id = ?
//       AND a.offer_no = ?
//     ORDER BY a.attendance_date DESC
// ", [
//     $student_id,
//     $offer_no
// ]);

// $attendance_detail_list = fetchLowercaseResults($attendance_detail_list);

//         dd($attendance_detail_list);

//         $add .= '<tr style="color: #2587be">
//             <td colspan="4"><label><b>' . $attendance_detail_list[0]->course_title . '</b></label></td>
//             </tr>';

//         foreach ($attendance_detail_list as $key => $value) {
//             $add .= '<tr style="color:' . $value->the_color . '">';
//             $add .= '<td>' . $value->emp_name . '</td>';
//             $add .= '<td>' . date('d-F-Y', strtotime($value->attendance_date)) . '</td>';
//             $add .= '<td>' . $value->day_name . '</td>';
//             $add .= '<td>' . $value->attendance_status . '</td>';
//             $add .= '</tr>';
//         }

//         // dd($attendance_detail_list);

//         return response()->json([
//             'attendance_detail_append_row' => $add
//         ]);
//     }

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

    public function student_attendance_view_pdf($id, $bi)
{
    // --- 1. UNIVERSITY DATA FETCHING (Moved Inside) ---
    $university = DB::table('universities')->select('name', 'logo')->where('id', 1)->first();
    if (function_exists('fetchLowercaseResults')) {
        $university = fetchLowercaseResults($university);
    }
    $university_name = $university->name ?? 'University Name Missing';
    $logo = public_path($university->logo ?? '');
    $university_info = (object) ['name' => $university_name, 'logo_path' => $logo];
    // ----------------------------------------------------

    $student_id = decrypt($id);
    $base_offer_id = decrypt($bi);
    
    // Define Color Palette
    $NAVY_BLUE = '#1D3557';
    $UNIVERSITY_GOLD = '#FCA311';
    $ACCENT_POS = '#38A752';
    $ACCENT_NEG = '#D63030';
    $TABLE_HEADER_BG = '#F1FAEE'; // Light Blue-Green

    $get_offer_type = DB::table('student_course_reg_report')->select('offer_type')->where(['student_id' => $student_id, 'offer_id' => $base_offer_id])->first();
    $get_offer_type = fetchLowercaseResults($get_offer_type);

    // 1. Fetch Subject List with Credit Hours
    $std_offer_no_list = DB::select("
        SELECT
            a.student_id,
            a.course_title,
            a.offer_no,
            a.credit_hrs,
            (SELECT COUNT(DISTINCT b.attendance_date) FROM student_attendance b WHERE b.student_id = a.student_id AND b.offer_no = a.offer_no) AS total_days_offered
        FROM student_course_reg_report a
        WHERE a.student_id = ?
        AND a.base_offer_id = ?
        GROUP BY
            a.student_id,
            a.course_title,
            a.offer_no,
            a.credit_hrs
        ORDER BY a.course_title ASC
    ", [
        $student_id,
        $base_offer_id
    ]);

    $std_offer_no_list = fetchLowercaseResults($std_offer_no_list);

    $offer_type_for_heading = $get_offer_type->offer_type;
    $userprofile = session()->get('userinfo');
    $login_username = $userprofile->emp_name;
    $data = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
    $data = fetchLowercaseResults($data);


    // ---------------------------------------------------------------------
    // 2. PDF CONFIGURATION
    // ---------------------------------------------------------------------
    PDF::SetAuthor('HAMDARD UNIVERSITY');
    PDF::SetTitle('Official Student Attendance Report');
    PDF::SetSubject('Student Attendance');
    PDF::SetKeywords('TCPDF, university, attendance, report');

    PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
    // FIX: Set AutoPageBreak margin to 18mm to allow space for the new two-line footer
    PDF::SetAutoPageBreak(TRUE, 18);
    PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
    // FIX: Set Top margin to 40mm to ensure main content starts below header block
    PDF::SetMargins(12, 40, 12);
    
    PDF::SetFont('helvetica', '', 10);

    // ---------------------------------------------------------------------
    // 3. HEADER CALLBACK (MODIFIED: Removed Report Date/Generated By)
    // ---------------------------------------------------------------------
    // FIX: Added $TABLE_HEADER_BG to use list. Removed Report Date/Generated By from info block.
    PDF::setHeaderCallback(function ($pdf) use ($data, $NAVY_BLUE, $UNIVERSITY_GOLD, $university_info, $TABLE_HEADER_BG) {
        $page_width = $pdf->getPageWidth();
        $left_margin = $pdf->getOriginalMargins()['left'];
        $right_margin = $pdf->getOriginalMargins()['right'];
        $content_width = $page_width - $left_margin - $right_margin;

        // University Logo and Name (Left-Aligned)
        $logo_y = 1;
        $logo_height = 22;
        $logo_width = 22;
        if (file_exists($university_info->logo_path)) {
            $pdf->Image($university_info->logo_path, $left_margin, $logo_y, $logo_width, $logo_height, '', '', 'T', false, 0, '', false, false, 0, false, false, false);
        }
        
        // University Name (Below Logo)
        $pdf->SetY($logo_y + 6); // Position below the logo
        $pdf->SetTextColor(hexdec(substr($NAVY_BLUE, 1, 2)), hexdec(substr($NAVY_BLUE, 3, 2)), hexdec(substr($NAVY_BLUE, 5, 2)));
        $pdf->SetFont('times', 'B', 20); // Large, dominant font
        $pdf->Cell(0, 8, strtoupper($university_info->name), 0, 1, 'C', 0, '', 0, false, 'T', 'M');
        
        // 3. --- REPORT TITLE (Centered, Slightly Smaller) ---
        $pdf->SetFont('times', 'I', 12);
        $pdf->SetTextColor(0, 0, 0); // Reset color to black for contrast
        $report_title = "Student Attendance Report";
        $pdf->Cell(0, 5, $report_title, 0, 1, 'C', 0, '', 0, false, 'T', 'M');
        // Horizontal Separator Line
        $pdf->SetDrawColor(hexdec(substr($UNIVERSITY_GOLD, 1, 2)), hexdec(substr($UNIVERSITY_GOLD, 3, 2)), hexdec(substr($UNIVERSITY_GOLD, 5, 2)));
        $pdf->SetLineWidth(0.5);
        $pdf->Line($left_margin, $pdf->GetY(), $page_width - $right_margin, $pdf->GetY());
        
        // Student Info Block (Formal Grid) - REMOVED LAST ROW
        $info_html = '
            <style>
                .info-table { width: 100%; border-collapse: collapse; }
                .info-table td { padding: 3px; font-size: 9pt; border: 1px solid #ddd; }
                .info-label { background-color: ' . $TABLE_HEADER_BG . '; font-weight: bold; color: ' . $NAVY_BLUE . '; width: 20%; }
                .info-data { width: 30%; }
            </style>
            <table class="info-table" cellpadding="2" cellspacing="0">
                <tr>
                    <td class="info-label">Student Name:</td>
                    <td class="info-data">' . $data->student_name . '</td>
                    <td class="info-label">Program:</td>
                    <td class="info-data">' . $data->program . '</td>
                </tr>
                <tr>
                    <td class="info-label">Student ID:</td>
                    <td class="info-data">' . $data->student_id . '</td>
                    <td class="info-label">Faculty/Project:</td>
                    <td class="info-data">' . $data->faculty . ' / ' . $data->project . '</td>
                </tr>
            </table>';
        
        // Output info table and move Y down
        PDF::writeHTMLCell(0, 0, $left_margin, $pdf->GetY() + 1, $info_html, 0, 1, false, true, 'L', true);
        
        // Set Y position for main content start (SetMargin Top is 40, we're confirming the cursor is below the header)
        $pdf->SetY($pdf->GetY() + 3); 
    });

    // ---------------------------------------------------------------------
    // 4. FOOTER CALLBACK (MODIFIED: Added Authorization Text, Generated By, and Date)
    // ---------------------------------------------------------------------
    // FIX: Added $NAVY_BLUE to use list for styling separator and text.
    PDF::setFooterCallback(function ($pdf) use ($login_username, $NAVY_BLUE) {
        $page_width = $pdf->getPageWidth();
        $left_margin = $pdf->getOriginalMargins()['left'];
        $right_margin = $pdf->getOriginalMargins()['right'];
        $content_width = $page_width - $left_margin - $right_margin;
        
        $pdf->SetY(-18); // Position 18 mm from bottom

        // 1. Separator line (Light Grey)
        $pdf->SetDrawColor(200, 200, 200);
        $pdf->SetLineWidth(0.2);
        $pdf->Line($left_margin, $pdf->GetY(), $page_width - $right_margin, $pdf->GetY());
        
        // 2. Authorization Text (Top Line - Bold, Navy Blue, Centered)
        $pdf->SetY($pdf->GetY() + 1);
        $pdf->SetFont('helvetica', 'B', 8);
        $pdf->SetTextColor(hexdec(substr($NAVY_BLUE, 1, 2)), hexdec(substr($NAVY_BLUE, 3, 2)), hexdec(substr($NAVY_BLUE, 5, 2)));
        $auth_text = 'THIS IS AN AUTHORIZED SYSTEM-GENERATED STUDENT ATTENDANCE REPORT';
        $pdf->Cell(0, 4, $auth_text, 0, 1, 'C', 0, '', 0, false, 'T', 'M');

        // 3. Metadata (Bottom Line - Split Left/Center/Right, Small Italic Grey)
        $pdf->SetFont('helvetica', 'I', 7);
        $pdf->SetTextColor(100, 100, 100); 
        $col_width = $content_width / 3;

        // Generated By (Left Aligned)
        $pdf->Cell($col_width, 4, 'Generated By: ' . $login_username, 0, 0, 'L');
        
        // Report Date (Center Aligned)
        $pdf->Cell($col_width, 4, 'Report Date: ' . date('d-M-Y H:i:s'), 0, 0, 'C'); 
        
        // Page number (Right Aligned)
        $pdf->Cell($col_width, 4, 'Page '.$pdf->getAliasNumPage().'/'.$pdf->getAliasNbPages(), 0, 0, 'R');
    });

    // ---------------------------------------------------------------------
    // 5. MAIN BODY CONTENT (No changes needed, margin is set by header callback)
    // ---------------------------------------------------------------------
    PDF::AddPage('P', 'A4');
    $pdf = PDF::getFacadeRoot();

    // ---------------------------------------------------------------------
    // 6. GLOBAL ATTENDANCE SUMMARY (Ensuring consistent TABLE_HEADER_BG usage)
    // ---------------------------------------------------------------------
    $global_summary_html = '<h4 style="color: ' . $NAVY_BLUE . '; font-weight: bold">I. Attendance Summary</h4>';
    
    // FIX: Using $TABLE_HEADER_BG variable in the table style
    $global_summary_html .= '
    <table border="1" cellpadding="5" cellspacing="0" style="width: 100%; font-size: 8pt; border: 1px solid #ccc;">
        <tr style="background-color: ' . $TABLE_HEADER_BG . '; font-weight: bold; color: ' . $NAVY_BLUE . ';">
            <th style="width: 5%; text-align: center;">#</th>
            <th style="width: 35%;">Course Title (Offer No)</th>
            <th style="width: 10%; text-align: center;">Credit Hrs</th>
            <th style="width: 10%; text-align: center;">Sessions Held</th>
            <th style="width: 10%; text-align: center;">Sessions Present</th>
            <th style="width: 10%; text-align: center;">Attendance %</th>
            <th style="width: 20%; text-align: center;">Status / Remark</th>
        </tr>
    <tbody>';
    
    $global_serial = 0;
    foreach ($std_offer_no_list as $value) {
        // Recalculate Attendance Metrics for Global Summary
        $att_metrics = DB::select("
            SELECT
                SUM(sessions) AS total_sessions,
                SUM(CASE WHEN UPPER(attendance_status) = 'P' THEN sessions ELSE 0 END) AS present_sessions
            FROM student_attendance
            WHERE student_id = '$student_id'
              AND offer_no = '$value->offer_no'
        ");
        $att_metrics = fetchLowercaseResults($att_metrics)[0];
        
        $total_sessions = $att_metrics->total_sessions ?? 0;
        $present_sessions = $att_metrics->present_sessions ?? 0;
        $att_per = ($total_sessions > 0) ? ($present_sessions / $total_sessions * 100) : 0;
        $att_per_display = number_format($att_per, 1);
        $status_remark = ($att_per >= 75) ? 
                            '<span style="color: ' . $ACCENT_POS . '; font-weight: bold;">PASS (>= 75%)</span>' : 
                            '<span style="color: ' . $ACCENT_NEG . '; font-weight: bold;">FAIL (< 75%)</span>';
        
        $global_serial++;
        $row_bg = ($global_serial % 2 == 0) ? '#FFFFFF' : '#FAFAFA';

        $global_summary_html .= '
        <tr style="background-color: ' . $row_bg . ';">
            <td style="width: 5%; text-align: center;">' . $global_serial . '</td>
            <td style="width: 35%;">' . htmlspecialchars($value->course_title) . ' (' . htmlspecialchars($value->offer_no) . ')</td>
            <td style="width: 10%; text-align: center;">' . htmlspecialchars($value->credit_hrs) . '</td>
            <td style="width: 10%; text-align: center;">' . $total_sessions . '</td>
            <td style="width: 10%; text-align: center;">' . $present_sessions . '</td>
            <td style="width: 10%; text-align: center; font-weight: bold; color: ' . (($att_per >= 75) ? $ACCENT_POS : $ACCENT_NEG) . ';">' . $att_per_display . '%</td>
            <td style="width: 20%; text-align: center;">' . $status_remark . '</td>
        </tr>';
    }

    $global_summary_html .= '</tbody></table><br>';
    PDF::writeHTMLCell(0, 0, '', '', $global_summary_html, 0, 1, 0, true, 'L', true);

    // Add a page break if the next section starts too low
    if ($pdf->GetY() > 250) {  
        PDF::AddPage('P', 'A4');
    }
    
    // ---------------------------------------------------------------------
    // 7. DETAILED ATTENDANCE LOGS (COURSE-BY-COURSE)
    // ---------------------------------------------------------------------
    $serial_count = 0;
    
    foreach ($std_offer_no_list as $value) {

        // 2. Fetch Detailed Attendance Data (including time and room)
        $std_att_list = DB::select("
            SELECT
                b.attendance_Date,
                COALESCE(UPPER(b.attendance_status), '-') AS attendance_status,
                b.sessions,
                COALESCE(b.from_time, '-') AS from_time,
                COALESCE(b.to_time, '-') AS to_time,
                COALESCE(b.room_id, '-') AS room_id
            FROM student_course_Reg_report a
            LEFT JOIN student_attendance b
                ON a.offer_no = b.offer_no
                AND a.student_id = b.student_id
            WHERE a.student_id = '$student_id'
              AND a.offer_no = '$value->offer_no'
              AND a.base_offer_id = '$base_offer_id'
            ORDER BY b.attendance_Date ASC, b.from_time ASC
        ");
        $std_att_list = fetchLowercaseResults($std_att_list);

        // 3. Process Data for Summary & Detail Table
        $att_p_session_total = 0;
        $att_total_session = 0;
        $absent_days = 0; // Count of occurrences marked Absent (A)
        $detail_rows_html = '';
        $detail_count = 0;

        foreach ($std_att_list as $item) {
            $status = $item->attendance_status ?? '-';
            $sessions = $item->sessions ?? 0;
            $att_total_session += $sessions;

            $att_color = "black";
            if ($status == "P") {
                $att_p_session_total += $sessions;
                $att_color = $ACCENT_POS;
            } elseif ($status == "A") {
                $att_color = $ACCENT_NEG;
                $absent_days++;
            }
            
            if($sessions > 0) {
                $detail_count++;
                $row_bg = ($detail_count % 2 == 0) ? '#FFFFFF' : '#F7F7F7';
                
                // Detailed Log Row
                $detail_rows_html .= '
                <tr style="background-color: ' . $row_bg . ';">
                    <td align="center" style="width: 5%; border-right: 1px solid #eee;">' . $detail_count . '</td>
                    <td align="center" style="width: 15%; border-right: 1px solid #eee;">' . date('d-M-Y', strtotime($item->attendance_date)) . '</td>
                    <td align="center" style="width: 15%; border-right: 1px solid #eee;">' . $item->from_time . ' - ' . $item->to_time . '</td>
                    <td align="center" style="width: 10%; border-right: 1px solid #eee;">' . $sessions . '</td>
                    <td align="center" style="width: 15%; border-right: 1px solid #eee;">' . $item->room_id . '</td>
                    <td align="center" style="width: 10%; color:' . $att_color . '; font-weight: bold; font-size: 10pt; border-right: 1px solid #eee;">' . $status . '</td>
                    <td style="width: 30%;"></td>
                </tr>';
            }
        }

        $att_per = ($att_total_session > 0) ? ($att_p_session_total / $att_total_session * 100) : 0;
        $att_per_display = number_format($att_per, 1);

        $serial_count++;
        
        // Ensure space for the next section title
        if ($pdf->GetY() > 255) {  
            PDF::AddPage('P', 'A4');
        }

        // Section Title
        $subject_title = '<h4 style="color: ' . $NAVY_BLUE . '; font-weight: bold; margin-top: 10px; border-bottom: 1px solid #ccc;">II.' . $serial_count . ' Course Detail: ' . htmlspecialchars($value->course_title) . ' (Offer No: ' . htmlspecialchars($value->offer_no) . ')</h4>';
        PDF::writeHTMLCell(0, 0, '', '', $subject_title, 0, 1, 0, true, 'L', true);

        // 5.1. Detailed Attendance Table
        $tbl = '
        <style>
            .detail-table th { background-color: ' . $NAVY_BLUE . '; color: white; padding: 5px; }
            .detail-table { border: 1px solid ' . $NAVY_BLUE . '; }
        </style>
        <table border="0" cellpadding="4" cellspacing="0" style="width: 100%; font-size: 8pt;" class="detail-table">
            <thead>
                <tr>
                    <th align="center" style="width: 5%;">#</th>
                    <th align="center" style="width: 15%;">Date</th>
                    <th align="center" style="width: 15%;">Time Slot</th>
                    <th align="center" style="width: 10%;">Sessions</th>
                    <th align="center" style="width: 15%;">Room ID</th>
                    <th align="center" style="width: 10%;">Status</th>
                    <th style="width: 30%;">Remarks/Notes</th>
                </tr>
            </thead>
            <tbody>
                ' . $detail_rows_html . '
            </tbody>
        </table>';
        
        PDF::writeHTMLCell(0, 0, '', '', $tbl, 0, 1, 0, true, 'L', true);

        // 5.2. Course Summary Block (Below the table, using two columns)
        $start_y = $pdf->GetY() + 3;
        $page_width = PDF::GetPageWidth();

        $cell_width = ($page_width - 24) / 2;
        
        // Left Column: Summary Metrics
        // FIX: Using $TABLE_HEADER_BG variable
        $summary_left = '
        <div style="background-color: ' . $TABLE_HEADER_BG . '; border: 1px solid #ccc; padding: 5px; font-size: 9pt;">
            <div style="color: ' . $NAVY_BLUE . '; font-weight: bold; padding-bottom: 3px; border-bottom: 1px solid #ddd;text-align: center">Course Attendance Summary</div>
           <table cellpadding="3" cellspacing="0" style="width: 100%; border: 1px solid #ccc; border-collapse: collapse;">
    <tr>
        <td style="width: 70%; border: 1px solid #ccc;">Total Sessions Held:</td>
        <td style="width: 30%; border: 1px solid #ccc; text-align: right; font-weight: bold;">
            ' . $att_total_session . '
        </td>
    </tr>

    <tr>
        <td style="width: 70%; border: 1px solid #ccc; color: ' . $ACCENT_POS . ';">Sessions Attended (P):</td>
        <td style="width: 30%; border: 1px solid #ccc; text-align: right; font-weight: bold; color: ' . $ACCENT_POS . ';">
            ' . $att_p_session_total . '
        </td>
    </tr>

    <tr>
        <td style="width: 70%; border: 1px solid #ccc; color: ' . $ACCENT_NEG . ';">Absent Occurrences (A):</td>
        <td style="width: 30%; border: 1px solid #ccc; text-align: right; font-weight: bold; color: ' . $ACCENT_NEG . ';">
            ' . $absent_days . '
        </td>
    </tr>
</table>

        </div>';

        // Right Column: Final Percentage and Requirement
        // FIX: Using $TABLE_HEADER_BG variable
        $summary_right = '
        <div style="background-color: ' . $TABLE_HEADER_BG . '; border: 1px solid #ccc; padding: 5px; font-size: 9pt;">
            <div style="color: ' . $NAVY_BLUE . '; font-weight: bold; padding-bottom: 3px; border-bottom: 1px solid #ddd;text-align: center">Final Score & Requirement</div>
           <table cellpadding="3" cellspacing="0" style="width: 100%; border: 1px solid #ccc; border-collapse: collapse;">
    <tr>
        <td style="width: 50%; border: 1px solid #ccc;">Minimum Required (%):</td>
        <td style="width: 50%; border: 1px solid #ccc; text-align: right; font-weight: bold;">75.0%</td>
    </tr>

    <tr>
        <td style="width: 50%; border: 1px solid #ccc;">Final Attendance Score</td>
        <td style="width: 50%; border: 1px solid #ccc; text-align: right; font-weight: bold; font-size: 11pt; color: ' . (($att_per >= 75) ? $ACCENT_POS : $ACCENT_NEG) . ';">
            ' . $att_per_display . '%
        </td>
    </tr>
</table>

        </div>';

        // Output two columns side-by-side
        PDF::writeHTMLCell($cell_width, 0, 12, $start_y, $summary_left, 0, 0, false, true, 'L', true);
        PDF::writeHTMLCell($cell_width, 0, 12 + $cell_width + 5, $start_y, $summary_right, 0, 1, false, true, 'L', true);

        // Add a section separator
        $pdf->SetY($pdf->GetY() + 5);
        $pdf->SetDrawColor(200, 200, 200);  
        $pdf->Line(12, $pdf->GetY(), $pdf->getPageWidth() - 12, $pdf->GetY());
        $pdf->SetY($pdf->GetY() + 3);
    }

    // ---------------------------------------------------------------------
    // 8. OUTPUT
    // ---------------------------------------------------------------------
    PDF::Output('Student_Attendance_Official-' . $student_id . '.pdf', 'I');
    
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

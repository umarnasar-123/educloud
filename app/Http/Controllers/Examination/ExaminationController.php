<?php


namespace App\Http\Controllers\Examination;

use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Models\Dental\Department;
use App\Models\Dental\HospitalPatient;
use App\Models\Dental\HospitalPatientTreatment;
use App\Models\Dental\HospitalTreatmentsList;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Session;
use PDF;
use TCPDF_FONTS;
use NumberFormatter;
use App\Traits\SearchStudentSessionData;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;



use TCPDF;

class CustomTCPDF extends TCPDF
{
    public $headerDataArray = [];

    public function Header()
    {
        $this->SetFont('helvetica', '', 9);

        $date = Carbon::now()->format('D d M Y (g:i A)');
        $pageNo = $this->getAliasNumPage();
        $totalPages = $this->getAliasNbPages();

        // Top-right corner: Date and Page
        $this->SetXY(230, 5);
        $this->Cell(0, 5, $date, 0, 1, 'R');
        $this->SetXY(230, 10);
        $this->Cell(0, 5, "Page $pageNo of $totalPages", 0, 1, 'R');

        // Logo (optional)
        $this->Image(public_path("/assets/images/payslip-logo.jpg"), 5, 0, 35, 35, 'JPG', '', 'T', false, 0, '', false, false, 0);

        // University info
        $this->SetFont('helvetica', 'B', 15);
        $this->Text(36, 8, 'HAMDARD UNIVERSITY');

        $this->SetFont('helvetica', '', 9);
        $this->Text(36, 16, 'Main Campus');
        $this->Text(36, 20, $this->headerDataArray['faculty'] ?? '');
        $this->Text(36, 24, $this->headerDataArray['program'] ?? '');
        $this->Text(36, 28, $this->headerDataArray['semester'] ?? '');

        // Title and dashed line
        $this->SetFont('helvetica', 'B', 12);
        $this->SetXY(0, 35);
        $this->Cell(0, 10, 'SUMMARY OF COHORT & PROGRAM OUTCOMES ATTAINMENT', 0, 1, 'C');

        $this->SetLineStyle(['width' => 0.3, 'dash' => '2,2', 'color' => [0, 0, 0]]);
        $this->Line(10, 43, 285, 43);
    }
}



class ExaminationController extends Controller
{

    use SearchStudentSessionData;

    public function unofficialTranscriptView(Request $request)
    {
        // dd(Session::get('search_student'));

        $data = "";
        $semester = "";
        $semester1 = [];
        $student_id = '';
        $cgpa = [];
        $cgpa_including = [];
        $offer_type = [];
        $degree_completion_status = [];
        $grading_criteria = [];
        $assm_gpa = [];

        $assm_gpa = [];
        // $student_id = $request->input('searchstudents');
        $this->SearchStudentRequestSession($request);
        // dd(1);

        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
        $year = explode('-', $student_id);

        $semester1 = DB::select("select
        distinct semester_id,
         (select semester_name from semesters where semester_id=a.semester_id) as Semester
        from students_pass_and_fail_exams a
        where a.student_id='" . $student_id . "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "')
                            )
        order by semester_id");

        $offer_type = DB::select("select
        semester_id,a.offer_type
        from students_pass_and_fail_exams a
        where a.student_id='" . $student_id . "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "'))
        order by semester_id ");

        // dd($offer_type);


        $vab = '';
        //        $blnc_type=DB::select("select offer_type as v_offer_type,fbalance as v_fbalance,hbalance as v_hbalance,tbalance as v_tbalance
        //        from student_balance_on_offer_type
        //        where  student_id=''");

        //        $offer_type=DB::select("select offer_type as v_offer_type,fbalance as v_fbalance,hbalance as v_hbalance,tbalance as v_tbalance
        //        from student_balance_on_offer_type
        //        where  student_id='".$userinfo->student_id."'");
        //        dd($offer_type);

        //        $blnc_type=DB::select("select * from student_balance_on_offer_type where student_id = ''
        //");
        //        dd($blnc_type);
        $cgpa = DB::select("select
        semester_id,
        (select semester_name from semesters where semester_id=a.semester_id) as Semester,
        sum(credit_hrs) as credit_hrs,
        round(sum(gpa*credit_hrs)/sum(credit_hrs),2) as Semester_GPA
        from students_pass_and_fail_exams a
        where student_id='" . $student_id . "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "')
                            )
        and grade not in ('I','W','E')
        group by student_id,semester_id
        order by semester_id");


        $grading_criteria = DB::select("select
                MIN_GRADE,
                MAX_GRADE,
                GRADE,
                GPA
                from CLASS_CODE_GRADE_CRIETERIA
                where class_code_id in ( select class_code_id from students_enrollment_report where student_id='" . $student_id . "')
                order by min_grade desc
                ");


        //dd($grading_criteria);

        $cgpa_including = DB::select("select 'CGPA Including Fail Courses' label,cgpa value,null pct
                from cgpa_students_including_f
                where student_id='" . $student_id . "'
                union all
                select 'CGPA excluding Fail Courses' as label,cgpa,1 pct
                from cgpa_students_excluding_f
                where student_id='" . $student_id . "' ");
        // dd($cgpa_including);
        $degree_completion_status = DB::select("    select 'Required Credit Hrs ' as ALERT_TITLE,'No of credit hours required for degree completion' as ALERT_DESC,to_char(credit_hrs) ALERT_ACTION
        from main_class_codes
        where class_code_id=(select class_code_id from students_enrollment where student_id='" . $student_id . "')
        union all
        select 'Passed Credit Hrs ','No of credit hours passed by the student',to_char(sum(credit_hrs)) from students_pass_exams
        where student_id='" . $student_id . "'
        union all
        select
         'Degree Status','Either student elgible for degree or not',
        case
          when (select sum(credit_hrs) from students_pass_exams where student_id='" . $student_id . "')>=(select credit_hrs from main_class_codes where class_code_id=(select class_code_id from students_enrollment where student_id='" . $student_id . "')) then
           'Eligible For Degree (completed)'
        else
           'Not Eligible For Degree (Incomplete)'
        end alert_action
        from dual
    ");
        //dd($degree_completion_status);
        //
        //        return view('examination.marksheet',['cgpa'=>$cgpa,'grading_criteria'=>$grading_criteria,
        //            'cgpa_including'=>$cgpa_including,'semester'=>$semester,'offer_type'=>$offer_type,
        //            'degree_completion_status'=>$degree_completion_status]);
        $data = "";
        $search_message = true;
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        // if (isset( $SubmitBtn)) {
        // dd($request);
        $search_message = false;
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
        // $data=StudentEnrollment::where('student_id',$student_id)->first();
        $emp_id = Auth::user()->emp_id;
        $data = DB::table('students_enrollment_report')
            ->whereIn('project_id', function ($query) use ($emp_id) {
                $query->select('project_id')
                    ->from(DB::raw("table(populate_projects('$emp_id'))"));
            })
            ->whereIn('faculty_id', function ($query) use ($emp_id) {
                $query->select('faculty_id')
                    ->from(DB::raw("table(populate_faculties('$emp_id'))"));
            })
            ->where('student_id', $student_id)
            ->first();


        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        return view('examination.unofficial_transcript.unofficial_transcript', compact(
            'student_id',
            'semester',
            'data',
            'cgpa',
            'cgpa_including',
            'degree_completion_status',
            'offer_type',
            'grading_criteria',
            'semester1',
            'assm_gpa'
        ));
    }
    public function unofficialTranscript(Request $request)
    {
        //        dd($blnc_type);
        //dd($request);
        $assm_gpa = [];
        // $student_id = $request->input('searchstudents');
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
        $year = explode('-', $student_id);

        $semester1 = DB::select("select
        distinct semester_id,
         (select semester_name from semesters where semester_id=a.semester_id) as Semester
        from students_pass_and_fail_exams a
        where a.student_id='" . $student_id . "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "')
                            )
        order by semester_id");

        $offer_type = DB::select("select
        semester_id,a.offer_type
        from students_pass_and_fail_exams a
        where a.student_id='" . $student_id . "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "'))
        order by semester_id ");

        // dd($offer_type);


        $vab = '';
        //        $blnc_type=DB::select("select offer_type as v_offer_type,fbalance as v_fbalance,hbalance as v_hbalance,tbalance as v_tbalance
        //        from student_balance_on_offer_type
        //        where  student_id=''");

        //        $offer_type=DB::select("select offer_type as v_offer_type,fbalance as v_fbalance,hbalance as v_hbalance,tbalance as v_tbalance
        //        from student_balance_on_offer_type
        //        where  student_id='".$userinfo->student_id."'");
        //        dd($offer_type);

        //        $blnc_type=DB::select("select * from student_balance_on_offer_type where student_id = ''
        //");
        //        dd($blnc_type);
        $cgpa = DB::select("select
        semester_id,
        (select semester_name from semesters where semester_id=a.semester_id) as Semester,
        sum(credit_hrs) as credit_hrs,
        round(sum(gpa*credit_hrs)/sum(credit_hrs),2) as Semester_GPA
        from students_pass_and_fail_exams a
        where student_id='" . $student_id . "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "')
                            )
        and grade not in ('I','W','E')
        group by student_id,semester_id
        order by semester_id");


        $grading_criteria = DB::select("select
                MIN_GRADE,
                MAX_GRADE,
                GRADE,
                GPA
                from CLASS_CODE_GRADE_CRIETERIA
                where class_code_id in ( select class_code_id from students_enrollment_report where student_id='" . $student_id . "')
                order by min_grade desc
                ");


        //dd($grading_criteria);

        $cgpa_including = DB::select("select 'CGPA Including Fail Courses' label,cgpa value,null pct
                from cgpa_students_including_f
                where student_id='" . $student_id . "'
                union all
                select 'CGPA excluding Fail Courses' as label,cgpa,1 pct
                from cgpa_students_excluding_f
                where student_id='" . $student_id . "' ");
        // dd($cgpa_including);
        $degree_completion_status = DB::select("    select 'Required Credit Hrs ' as ALERT_TITLE,'No of credit hours required for degree completion' as ALERT_DESC,to_char(credit_hrs) ALERT_ACTION
        from main_class_codes
        where class_code_id=(select class_code_id from students_enrollment where student_id='" . $student_id . "')
        union all
        select 'Passed Credit Hrs ','No of credit hours passed by the student',to_char(sum(credit_hrs)) from students_pass_exams
        where student_id='" . $student_id . "'
        union all
        select
         'Degree Status','Either student elgible for degree or not',
        case
          when (select sum(credit_hrs) from students_pass_exams where student_id='" . $student_id . "')>=(select credit_hrs from main_class_codes where class_code_id=(select class_code_id from students_enrollment where student_id='" . $student_id . "')) then
           'Eligible For Degree (completed)'
        else
           'Not Eligible For Degree (Incomplete)'
        end alert_action
        from dual
    ");
        //dd($degree_completion_status);
        //
        //        return view('examination.marksheet',['cgpa'=>$cgpa,'grading_criteria'=>$grading_criteria,
        //            'cgpa_including'=>$cgpa_including,'semester'=>$semester,'offer_type'=>$offer_type,
        //            'degree_completion_status'=>$degree_completion_status]);
        $data = "";
        $search_message = true;
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        if (isset($SubmitBtn)) {
            // dd($request);
            $search_message = false;
            $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                ->whereIn('project_id', function ($query) use ($emp_id) {
                    $query->select('project_id')
                        ->from(DB::raw("table(populate_projects('$emp_id'))"));
                })
                ->whereIn('faculty_id', function ($query) use ($emp_id) {
                    $query->select('faculty_id')
                        ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                })
                ->where('student_id', $student_id)
                ->first();
        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        // $semester = DB::select("select
        // distinct semester_id,
        //  (select semester_name from semesters where semester_id=a.semester_id) as Semester
        // from students_pass_and_fail_exams a
        // where a.student_id='".$student_id."'
        // and offer_type not in (select offer_type from temporary_not_showing_result
        //                      where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='".$student_id."')
        //                     )
        // order by semester_id");
        return view('examination.unofficial_transcript.unofficial_transcript', compact(
            'student_id',
            'data',
            'cgpa',
            'cgpa_including',
            'degree_completion_status',
            'offer_type',
            'grading_criteria',
            'semester1',
            'assm_gpa',
            'show_all_view'
        ));
    }
    public function unofficial_assessment_report_pdf(Request $request, $id)
    {
        //dd('sadsd');
        $student_id = $id;
        $cgpa_including = DB::select("select 'CGPA Including Fail Courses' label,cgpa value,null pct
        from cgpa_students_including_f
        where student_id='" . $student_id . "'
        union all
        select 'CGPA excluding Fail Courses' as label,cgpa,1 pct
        from cgpa_students_excluding_f
        where student_id='" . $student_id . "' ");
        // dd($cgpa_including);
        $degree_completion_status = DB::select("    select 'Required Credit Hrs ' as ALERT_TITLE,'No of credit hours required for degree completion' as ALERT_DESC,to_char(credit_hrs) ALERT_ACTION
        from main_class_codes
        where class_code_id=(select class_code_id from students_enrollment where student_id='" . $student_id . "')
        union all
        select 'Passed Credit Hrs ','No of credit hours passed by the student',to_char(sum(credit_hrs)) from students_pass_exams
        where student_id='" . $student_id . "'
        union all
        select
         'Degree Status','Either student elgible for degree or not',
        case
          when (select sum(credit_hrs) from students_pass_exams where student_id='" . $student_id . "')>=(select credit_hrs from main_class_codes where class_code_id=(select class_code_id from students_enrollment where student_id='" . $student_id . "')) then
           'Degree Requirements Completed'
        else
           'Degree Requirements Incomplete'
        end alert_action
        from dual
    ");

        // Trial
        //Trial
        //***SET HEADER***
        $userprofile = session()->get('userinfo');
        $login_username = $userprofile->emp_name;
        $data = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
        $std_name = $data->student_name;
        $class_code_id = $data->class_code_id;

        $image_blob = DB::table('students_pictures')
            ->where('student_id', $student_id)
            ->first();
        if (isset($image_blob)) {
            $std_pic = $image_blob->pic;
        } else {
            $std_pic = "";
        }

        PDF::setHeaderCallback(function ($pdf) use ($data, $std_pic, $login_username) {

            PDF::SetFont('times', 'B', 10);
            PDF::Text(70, 0, "UNOFFICIAL ASSESSMENT REPORT");
            PDF::line(70, 4, 132, 4);
            // Set font


            $userutl = public_path("/assets/images/payslip-logo.jpg");


            PDF::Image($userutl, 48, 2, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
            PDF::SetXY(0, 0);

            PDF::SetFont('times', 'B', 13);
            PDF::Text(67, 5, "HAMDARD UNIVERSITY");

            PDF::SetFont('times', '', 10);
            PDF::Text(67, 10, "" . $data->project . "");

            PDF::SetFont('times', '', 10);
            PDF::Text(67, 14, "" . $data->faculty . "");

            PDF::SetFont('times', '', 10);
            PDF::Text(67, 18, "" . $data->program . "");



            // PDF::Text(85, 24, "". isset($get_offer_data_forheading2[0]->exam_type) ? $get_offer_data_forheading2[0]->exam_type : '' ."");
            // PDF::Text(85, 30, "". isset($get_offer_data_forheading[0]->offer_type) ? $get_offer_data_forheading[0]->offer_type : '' .")");
            PDF::SetFont('times', 'B', 10);
            PDF::Text(1, 22, "Enrollment No: " . $data->reg_no . "");
            PDF::Text(1, 27, "Student ID:       (" . $data->student_id . ") ");

            if ($data->gender == "Female") {
                PDF::Text(43, 27, "" . $data->student_name . " D/O " . $data->father_name . "");
            } else {
                PDF::Text(43, 27, "" . $data->student_name . " S/O " . $data->father_name . "");
            }

            PDF::SetFont('times', '', 9);
            PDF::Text(145, 30, "From the Desk of:");
            PDF::SetFont('times', 'B', 9);
            PDF::Text(169, 30, $login_username);

            PDF::SetFont('times', 'B', 13);
            $pdf->Image('@' . $std_pic, 188, 10, 20, 20, '', '', '', false, 300, '', false, false, 0, false, false, false);

            $PgNo = "Page " . PDF::getAliasNumPage() . " of " . PDF::getAliasNbPages();
            PDF::SetFont('times', '', 9);
            PDF::Text(180, 2, " " . $PgNo . " ");

            PDF::SetFont('times', '', 9);
            PDF::Text(170, 6, " " . date('D d M Y') . "");

            PDF::SetFont('times', '', 9);
            PDF::Text(195, 6, "(" . date('h:m a') . ")");

            $pdf->SetY(-500);
            $pdf->SetFont('helvetica', 'I', 8);
            PDF::Cell(517, 1, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
            $style = array(
                'border' => 0,
                'vpadding' => 'auto',
                'hpadding' => 'auto',
                'fgcolor' => array(0, 0, 0),
                'bgcolor' => false, //array(255,255,255)
                'module_width' => 1, // width of a single module in points
                'module_height' => 1 // height of a single module in points
            );
            $code = $data->student_id . '-' . $data->student_name;
            PDF::write2DBarcode($code, 'QRCODE,Q', 0, 2, 20, 20, $style, 'N');
        });

        //***SET Footer***
        PDF::setFooterCallback(function ($pdf) use ($cgpa_including, $degree_completion_status) {
            $pdf->SetY(-20);
            $pdf->SetFont('helvetica', 'B', 9);

            // Extract CrHrs total and CrHrs passed from $degree_completion_status
            $crhrs_total = isset($degree_completion_status[0]->alert_action) ? $degree_completion_status[0]->alert_action : '-';
            $crhrs_passed = isset($degree_completion_status[1]->alert_action) ? $degree_completion_status[1]->alert_action : '-';

            // Get the CGPA safely
            $cgpa = isset($cgpa_including[0]->value) ? $cgpa_including[0]->value : '-';

            // Footer text
            $footerText = "CrHrs: {$crhrs_passed}/{$crhrs_total}      CGPA: {$cgpa}      " . (isset($degree_completion_status[2]->alert_action) ? $degree_completion_status[2]->alert_action : '-');



            $pdf->Text(2, 280, $footerText);

            // Set Italic font
            $pdf->SetFont('helvetica', 'I', 9);

            // Notes
            $pdf->Text(1, 287, "Note: 1- This is a computer generated document and it does not require signature.");
            $pdf->Text(9, 291, "2- If however, any clarification/error is observed must be brought to the notice of originator.");

            // Reset to normal font if needed
            $pdf->SetFont('helvetica', '', 10); // (or whatever your normal font size is)

        });


        //AR
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Student Unofficial Transcript');
        PDF::SetSubject('Student Unofficial Transcript');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // set margins
        PDF::SetMargins(24, 60);
        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        PDF::AddPage();
        // Set the font size and type of the watermark text
        //        PDF::SetFont('helvetica', 'Italic', 20);
        //
        //// Set the color of the watermark text
        //        PDF::SetTextColor(0, 0, 0);
        //
        //// Add the watermark text to the PDF document
        //        PDF::Cell(0, 100, 'Unofficial Transcript', 0, 0, 'C');
        PDF::SetFont('times', '', 7.3);

        // First get NON-ZERO semesters
        $get_semester_list_non_zero = DB::select("
SELECT semester_id,
(SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS semester
FROM students_pass_and_fail_exams a
WHERE student_id = '" . $student_id . "'
AND semester_id != 0
AND offer_type NOT IN (
    SELECT offer_type
    FROM temporary_not_showing_result
    WHERE (project_id,faculty_id) IN (
        SELECT project_id,faculty_id
        FROM students_enrollment_report
        WHERE student_id = '" . $student_id . "'
    )
)
GROUP BY semester_id
ORDER BY semester_id ASC
");

        // Then get ZERO semester
        $get_semester_list_zero = DB::select("
SELECT semester_id,
(SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS semester
FROM students_pass_and_fail_exams a
WHERE student_id = '" . $student_id . "'
AND semester_id = 0
AND offer_type NOT IN (
    SELECT offer_type
    FROM temporary_not_showing_result
    WHERE (project_id,faculty_id) IN (
        SELECT project_id,faculty_id
        FROM students_enrollment_report
        WHERE student_id = '" . $student_id . "'
    )
)
GROUP BY semester_id
");

        // Merge both arrays: non-zero semesters first, then zero semester
        $get_semester_list = array_merge($get_semester_list_non_zero, $get_semester_list_zero);

        $tbl_alignment = 35;
        $pageBreak = false;
        foreach ($get_semester_list as $key => $data) {

            // NEW CODE
            if ($pageBreak) {
                PDF::AddPage(); // Add a page break
                $tbl_alignment = 35; // Reset the alignment for the new page
                $pageBreak = false;
            }
            // NEW CODE


            $tbl = '<table border="1" cellspacing="0" cellpadding="1">
        <tr style="background-color: #cccccc;height: 18px;">
                <th colspan="6"><b style="font-size:13px;font-weight:800;">' . $data->semester . ' Semester</b></th>
        </tr>
        <tr>
        <th align="start" style="width:55px;height:25px;"> <b>CCode</b></th>
        <th align="start" style="width:178px;"> <b>Course Title</b></th>
        <th align="center" style="width:32px;"><b>Cr Hrs</b></th>
        <th align="center" style="width:32px;"><b>Marks Obt</b></th>
        <th align="center" style="width:32px;"><b>Grade Obt</b></th>
        <th align="center" style="width:32px;"><b>Grd Points</b></th>
        </tr>';

            $std_exam_detail = DB::table('students_pass_and_fail_exams')
                ->leftJoin('courses', 'students_pass_and_fail_exams.course_id', '=', 'courses.course_id')
                ->select('students_pass_and_fail_exams.*')
                ->where('students_pass_and_fail_exams.student_id', $student_id)
                ->where('students_pass_and_fail_exams.semester_id', $data->semester_id)
                ->orderby('courses.course_title', 'ASC')
                ->get();
            // dd($std_exam_detail);

            $grd_points_total = 0;
            $credit_hrs_total = 0;
            $obtained_marks_total = 0;


            $per = 0;
            foreach ($std_exam_detail as $item) {

                // $tbl_alignment += 15;

                $obtained_marks_total += $item->obtained_marks;
                $credit_hrs_total += $item->credit_hrs;
                $grd_points_total += $item->gpa * $item->credit_hrs;

                if ($item->course_id) {
                    $get_course_code = DB::table('courses')->where('course_id', $item->course_id)->first();
                    $course_code = $get_course_code->course_code;
                    $course_title = $get_course_code->course_title;
                } else {
                    $course_code = "";
                    $course_title = "";
                }
                if ($grd_points_total != 0 && $credit_hrs_total != 0) {
                    $per = $grd_points_total / $credit_hrs_total;
                }


                $check_class_code_courses = DB::table('class_code_semester_courses')
                    ->where('course_id', $item->course_id)
                    ->where('class_code_id', $class_code_id)
                    ->exists(); // Check if record exists
// dd($check_class_code_courses);
                if ($check_class_code_courses == false) {
                    $text_color_line_through = "color:red";
                } else {
                    $text_color_line_through = "";
                }


                $tbl .= '<tr style="' . $text_color_line_through . '">';
                $tbl .= '<td align="start" style="width:55px;height:15px;"> ' . $course_code . '</td>';
                $tbl .= '<td align="left" style="width:178px;"> ' . $course_title . '</td>';
                $tbl .= '<td align="center" style="width:32px;">' . $item->credit_hrs . '</td>';
                $tbl .= '<td align="center" style="width:32px;">' . $item->obtained_marks . '</td>';
                $tbl .= '<td align="center" style="width:32px;">' . $item->grade . '</td>';
                $tbl .= '<td align="center" style="width:32px;">' . number_format($item->gpa * $item->credit_hrs, 2) . '</td>';
                $tbl .= '</tr>';
            }
            // For
            $tbl .= '<tr>';
            $tbl .= '<td><b>Total</b></td>';
            $tbl .= '<td></td>';
            $tbl .= '<td><b>' . $credit_hrs_total . '</b></td>';
            $tbl .= '<td><b>' . $obtained_marks_total . '</b></td>';
            $tbl .= '<td></td>';
            $tbl .= '<td><b>' . number_format($grd_points_total, 2) . '</b></td>';
            $tbl .= '</tr>';

            $tbl .= '<tr>';
            $tbl .= '<td colspan="5" class="text-center"><b>Semester GPA</b></td>';
            $tbl .= '<td><b>' . number_format($per, 2) . '</b></td>';
            $tbl .= '</tr>';

            $tbl .= '</table>';

            if ($key == 0 || $key % 2 == 0) {
                PDF::writeHTMLCell(104, 8, 0, $tbl_alignment, $tbl, 0, 0, 0, true, 'C', true);
            } else {
                PDF::writeHTMLCell(104, 8, 105, $tbl_alignment, $tbl, 0, 0, 0, true, 'C', true);
                // $tbl_alignment+=$std_exam_detail_count+8*9;
                $tbl_alignment += 82;
            }

            // New Code
            // Check if the next iteration will go to a new page
            if ($key == 5) {
                $pageBreak = true;
            }
            // New Code
        }



        //        $style = array(
        //            'border' => 0,
        //            'vpadding' => 'auto',
        //            'hpadding' => 'auto',
        //            'fgcolor' => array(0, 0, 0),
        //            'bgcolor' => false, //array(255,255,255)
        //            'module_width' => 1, // width of a single module in points
        //            'module_height' => 1 // height of a single module in points
        //        );
        //        $code = $student_id.'-'.$std_name;
        //        PDF::write2DBarcode($code, 'QRCODE,Q', 0, 2, 20, 20, $style, 'N');

        PDF::Output('UNOFFICIAL-ASSESSMENT-REPORT-' . $student_id . '.pdf', 'I');
        // Trial

        // return view('student_center.exams.unofficial_assessment_report_pdf',compact('student_id'));
    }
    public function exam_assessment_report_pdf(Request $request, $id)
    {
        $student_id = $id;
        //Trial
        //***SET HEADER***
        $userprofile = session()->get('userinfo');
        $login_username = $userprofile->emp_name;
        $data = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
        $std_name = $data->student_name;
        $image_blob = DB::table('students_pictures')
            ->where('student_id', $student_id)
            ->first();
        if (isset($image_blob)) {
            $std_pic = $image_blob->pic;
        } else {
            $std_pic = "";
        }

        PDF::setHeaderCallback(function ($pdf) use ($data, $std_pic, $login_username) {

            PDF::SetFont('times', 'B', 10);
            PDF::Text(70, 0, "UNOFFICIAL ASSESSMENT REPORT");
            PDF::line(70, 4, 132, 4);
            // Set font


            $userutl = public_path("/assets/images/payslip-logo.jpg");

            PDF::Image($userutl, 48, 2, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
            PDF::SetXY(0, 0);

            PDF::SetFont('times', 'B', 13);
            PDF::Text(67, 5, "HAMDARD UNIVERSITY");

            PDF::SetFont('times', '', 10);
            PDF::Text(67, 10, "" . $data->project . "");

            PDF::SetFont('times', '', 10);
            PDF::Text(67, 14, "" . $data->faculty . "");

            PDF::SetFont('times', '', 10);
            PDF::Text(67, 18, "" . $data->program . "");



            // PDF::Text(85, 24, "". isset($get_offer_data_forheading2[0]->exam_type) ? $get_offer_data_forheading2[0]->exam_type : '' ."");
            // PDF::Text(85, 30, "". isset($get_offer_data_forheading[0]->offer_type) ? $get_offer_data_forheading[0]->offer_type : '' .")");
            PDF::SetFont('times', 'B', 10);
            PDF::Text(1, 22, "Enrollment No: " . $data->reg_no . "");
            PDF::Text(1, 27, "Student ID:       (" . $data->student_id . ") ");

            if ($data->gender == "Female") {
                PDF::Text(43, 27, "" . $data->student_name . " D/O " . $data->father_name . "");
            } else {
                PDF::Text(43, 27, "" . $data->student_name . " S/O " . $data->father_name . "");
            }

            PDF::SetFont('times', '', 9);
            PDF::Text(145, 30, "From the Desk of:");
            PDF::SetFont('times', 'B', 9);
            PDF::Text(169, 30, $login_username);

            PDF::SetFont('times', 'B', 13);
            $pdf->Image('@' . $std_pic, 188, 10, 20, 20, '', '', '', false, 300, '', false, false, 0, false, false, false);

            $PgNo = "Page " . PDF::getAliasNumPage() . " of " . PDF::getAliasNbPages();
            PDF::SetFont('times', '', 9);
            PDF::Text(180, 2, " " . $PgNo . " ");

            PDF::SetFont('times', '', 9);
            PDF::Text(170, 6, " " . date('D d M Y') . "");

            PDF::SetFont('times', '', 9);
            PDF::Text(195, 6, "(" . date('h:m a') . ")");

            $pdf->SetY(-500);
            $pdf->SetFont('helvetica', 'I', 8);
            PDF::Cell(517, 1, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');


            $style = array(
                'border' => 0,
                'vpadding' => 'auto',
                'hpadding' => 'auto',
                'fgcolor' => array(0, 0, 0),
                'bgcolor' => false, //array(255,255,255)
                'module_width' => 1, // width of a single module in points
                'module_height' => 1 // height of a single module in points
            );
            $code = $data->student_id . '-' . $data->student_name;

            PDF::write2DBarcode($code, 'QRCODE,Q', 0, 2, 20, 20, $style, 'N');
        });

        //***SET Footer***
        PDF::setFooterCallback(function ($pdf) {
            $pdf->SetY(-15);
            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(1, 287, "Note: 1- This is a computer generated document and it does not require signature.");
            PDF::Text(9, 291, "2- If however, any clarification/error is observed must be brought to the notice of originator.");
        });
        //AR
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Student Exam Assessment Report');
        PDF::SetSubject('Student Exam Assessment Report');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // set margins
        PDF::SetMargins(24, 60);
        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        PDF::AddPage();

        PDF::SetFont('times', '', 7);

        $get_offertype_list = DB::select("select offer_type
                                from students_exams_history a
                                where student_id='" . $student_id . "'
                                and offer_type not in (select offer_type from temporary_not_showing_result where (project_id,faculty_id) in (select project_id,faculty_id from students_enrollment_report where student_id='" . $student_id . "')) group by offer_type order by offer_type asc");
        // dd($get_offertype_list);
        $tbl_alignment = 35;
        $pageBreak = false;
        foreach ($get_offertype_list as $key => $data) {

            // if ($data->offer_type != null) {
            // NEW CODE
            if ($pageBreak) {
                PDF::AddPage(); // Add a page break
                $tbl_alignment = 35; // Reset the alignment for the new page
                $pageBreak = false;
            }
            // NEW CODE

            $tbl = '<table border="1">
        <tr style="background-color: #cccccc;height: 18px;">
                <th colspan="6"><b>' . $data->offer_type . '</b></th>
        </tr>
        <tr>
        <th align="start" style="width:55px;height:25px;"> <b>CCode</b></th>
        <th align="start" style="width:178px;"> <b>Course Title</b></th>
        <th align="center" style="width:32px;"><b>Cr Hrs</b></th>
        <th align="center" style="width:32px;"><b>Marks Obt</b></th>
        <th align="center" style="width:32px;"><b>Grade Obt</b></th>
        <th align="center" style="width:32px;"><b>Grd Points</b></th>
        </tr>';

            $std_exam_detail = DB::table('students_exams_history')
                ->join('courses', 'students_exams_history.course_id', '=', 'courses.course_id')
                ->select('students_exams_history.*')
                ->where('students_exams_history.student_id', $student_id)
                ->where('students_exams_history.offer_type', $data->offer_type)
                ->orderby('courses.course_title', 'ASC')
                ->get();

            $grd_points_total = 0;
            $credit_hrs_total = 0;
            $obtained_marks_total = 0;

            $per = 0;
            foreach ($std_exam_detail as $item) {

                $obtained_marks_total += $item->obtained_marks;
                $credit_hrs_total += $item->credit_hrs;
                $grd_points_total += $item->gpa * $item->credit_hrs;

                if ($item->course_id) {
                    $get_course_code = DB::table('courses')->where('course_id', $item->course_id)->first();
                    $course_code = $get_course_code->course_code;
                    $course_title = $get_course_code->course_title;
                } else {
                    $course_code = "";
                    $course_title = "";
                }
                if ($grd_points_total != 0 && $credit_hrs_total != 0) {
                    $per = $grd_points_total / $credit_hrs_total;
                }

                $tbl .= '<tr>';
                $tbl .= '<td align="start" style="width:55px;height:12px;"> ' . $course_code . '</td>';
                $tbl .= '<td align="start" style="width:178px;"> ' . $course_title . '</td>';
                $tbl .= '<td align="center" style="width:32px;">' . $item->credit_hrs . '</td>';
                $tbl .= '<td align="center" style="width:32px;">' . $item->obtained_marks . '</td>';
                $tbl .= '<td align="center" style="width:32px;">' . $item->grade . '</td>';
                $tbl .= '<td align="center" style="width:32px;">' . number_format($item->gpa * $item->credit_hrs, 2) . '</td>';
                $tbl .= '</tr>';
            }
            // For
            $tbl .= '<tr>';
            $tbl .= '<td><b>Total</b></td>';
            $tbl .= '<td></td>';
            $tbl .= '<td><b>' . $credit_hrs_total . '</b></td>';
            $tbl .= '<td><b>' . $obtained_marks_total . '</b></td>';
            $tbl .= '<td></td>';
            $tbl .= '<td><b>' . number_format($grd_points_total, 2) . '</b></td>';
            $tbl .= '</tr>';

            $tbl .= '<tr>';
            $tbl .= '<td colspan="5" class="text-center"><b>Semester GPA</b></td>';
            $tbl .= '<td><b>' . number_format($per, 2) . '</b></td>';
            $tbl .= '</tr>';

            $tbl .= '</table>';

            if ($key == 0 || $key % 2 == 0) {
                PDF::writeHTMLCell(104, 8, 0, $tbl_alignment, $tbl, 0, 0, 0, true, 'C', true);
            } else {
                PDF::writeHTMLCell(104, 8, 105, $tbl_alignment, $tbl, 0, 0, 0, true, 'C', true);
                $tbl_alignment += 82;
            }

            // New Code
            // Check if the next iteration will go to a new page
            if ($key == 5) {
                $pageBreak = true;
            }
            // New Code
        }




        PDF::Output('UNOFFICIAL-ASSESSMENT-REPORT-' . $student_id . '.pdf', 'I');
        // Trial
        //        dd($student_id);
        // return view('student_center.exams.exam_assessment_report_pdf',compact('student_id'));
    }
    public function unofficialTranscriptbreakupView(Request $request)
    {
        //        dd($blnc_type);
        //dd($request);
        $assm_gpa = [];
        // $student_id = $request->input('searchstudents');
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
        $year = explode('-', $student_id);

        $semester1 = DB::select("select
        distinct semester_id,
         (select semester_name from semesters where semester_id=a.semester_id) as Semester
        from students_pass_and_fail_exams a
        where a.student_id='" . $student_id . "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "')
                            )
        order by semester_id");

        $offer_type = DB::select("select
        semester_id,a.offer_type
        from students_pass_and_fail_exams a
        where a.student_id='" . $student_id . "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "'))
        order by semester_id ");

        // dd($offer_type);


        $vab = '';
        //        $blnc_type=DB::select("select offer_type as v_offer_type,fbalance as v_fbalance,hbalance as v_hbalance,tbalance as v_tbalance
        //        from student_balance_on_offer_type
        //        where  student_id=''");

        //        $offer_type=DB::select("select offer_type as v_offer_type,fbalance as v_fbalance,hbalance as v_hbalance,tbalance as v_tbalance
        //        from student_balance_on_offer_type
        //        where  student_id='".$userinfo->student_id."'");
        //        dd($offer_type);

        //        $blnc_type=DB::select("select * from student_balance_on_offer_type where student_id = ''
        //");
        //        dd($blnc_type);
        $cgpa = DB::select("select
        semester_id,
        (select semester_name from semesters where semester_id=a.semester_id) as Semester,
        sum(credit_hrs) as credit_hrs,
        round(sum(gpa*credit_hrs)/sum(credit_hrs),2) as Semester_GPA
        from students_pass_and_fail_exams a
        where student_id='" . $student_id . "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "')
                            )
        and grade not in ('I','W','E')
        group by student_id,semester_id
        order by semester_id");


        $grading_criteria = DB::select("select
                MIN_GRADE,
                MAX_GRADE,
                GRADE,
                GPA
                from CLASS_CODE_GRADE_CRIETERIA
                where class_code_id in ( select class_code_id from students_enrollment_report where student_id='" . $student_id . "')
                order by min_grade desc
                ");


        //dd($grading_criteria);

        $cgpa_including = DB::select("select 'CGPA Including Fail Courses' label,cgpa value,null pct
                from cgpa_students_including_f
                where student_id='" . $student_id . "'
                union all
                select 'CGPA excluding Fail Courses' as label,cgpa,1 pct
                from cgpa_students_excluding_f
                where student_id='" . $student_id . "' ");
        // dd($cgpa_including);
        $degree_completion_status = DB::select("    select 'Required Credit Hrs ' as ALERT_TITLE,'No of credit hours required for degree completion' as ALERT_DESC,to_char(credit_hrs) ALERT_ACTION
        from main_class_codes
        where class_code_id=(select class_code_id from students_enrollment where student_id='" . $student_id . "')
        union all
        select 'Passed Credit Hrs ','No of credit hours passed by the student',to_char(sum(credit_hrs)) from students_pass_exams
        where student_id='" . $student_id . "'
        union all
        select
         'Degree Status','Either student elgible for degree or not',
        case
          when (select sum(credit_hrs) from students_pass_exams where student_id='" . $student_id . "')>=(select credit_hrs from main_class_codes where class_code_id=(select class_code_id from students_enrollment where student_id='" . $student_id . "')) then
           'Eligible For Degree (completed)'
        else
           'Not Eligible For Degree (Incomplete)'
        end alert_action
        from dual
    ");
        //dd($degree_completion_status);
        //
        //        return view('examination.marksheet',['cgpa'=>$cgpa,'grading_criteria'=>$grading_criteria,
        //            'cgpa_including'=>$cgpa_including,'semester'=>$semester,'offer_type'=>$offer_type,
        //            'degree_completion_status'=>$degree_completion_status]);
        $data = "";
        $search_message = true;
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        if (isset($SubmitBtn)) {
            // dd($request);
            $search_message = false;
            $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                ->whereIn('project_id', function ($query) use ($emp_id) {
                    $query->select('project_id')
                        ->from(DB::raw("table(populate_projects('$emp_id'))"));
                })
                ->whereIn('faculty_id', function ($query) use ($emp_id) {
                    $query->select('faculty_id')
                        ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                })
                ->where('student_id', $student_id)
                ->first();
        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        // $semester = DB::select("select
        // distinct semester_id,
        //  (select semester_name from semesters where semester_id=a.semester_id) as Semester
        // from students_pass_and_fail_exams a
        // where a.student_id='".$student_id."'
        // and offer_type not in (select offer_type from temporary_not_showing_result
        //                      where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='".$student_id."')
        //                     )
        // order by semester_id");
        return view('examination.unofficial_transcript.unofficial_transcript_breakup', compact(
            'student_id',
            'data',
            'cgpa',
            'cgpa_including',
            'degree_completion_status',
            'offer_type',
            'grading_criteria',
            'semester1',
            'assm_gpa',
            'search_message',
            'show_all_view'
        ));
    }

    public function getOfferDetails(Request $request)
    {
        $offer_no = $request->input('offer_no');
        $student_id = $request->input('student_id');

        // Query to fetch the data based on the offer_no
        $offerDetails = DB::table('sessional_exams as a')
            ->select(
                DB::raw('(select class_code from students_enrollment_report where student_id=a.student_id) as class_code'),
                'a.student_id',
                DB::raw('(select student_name from students_enrollment_report where student_id=a.student_id) as student_name'),
                'a.offer_no',
                DB::raw('(select course_title from courses where course_id=a.course_id) as course_title'),
                DB::raw('(select exam_title from sessional_exam_types where sessional_exam_id=a.sessional_exam_id) as exam_title'),
                'a.total_marks',
                'a.obtained_marks',
                'a.sub_activity'
            )
            ->where('a.student_id', $student_id)  // Adjust based on your actual filtering logic
            ->where('a.offer_no', $offer_no)
            ->orderBy('exam_title')  // Order by exam_title
            ->get();


        // Return a view with the offer details (to be shown inside the modal)
        return view('examination.unofficial_transcript.offer_details_modal', compact('offerDetails'));
    }



    public function index()
    {
        $result_sheet = [];
        $offer_type = DB::select('select year a,year b from offer_types order by to_number(substr(year,-4)) desc,sno');
        $project = DB::select('select project,project_id from projects order by project_id');
        $faculty = DB::select('select faculty,faculty_id from faculties order by faculty');
        //        $program = DB::select("select (select program_short_name from programs where program_id=a.program_id) as program,
        //offer_id from course_offering A where project_id='1' and program_id in (select program_id from programs where faculty_id='1')
        //and offer_type='Summer-2020' order by upper(program)");
        return view('examination.sessional_exam_management.create', [
            'offer_type' => $offer_type,
            'project' => $project,
            'faculty' => $faculty,
            'result_sheet' => $result_sheet
        ]);
    }

    public function getResultSheet(Request $request)
    {
        //dd($request->program);
        $emp_id = Auth::user()->emp_id;
        $offer_type = DB::select('select year a,year b from offer_types order by to_number(substr(year,-4)) desc,sno');
        //$project = DB::select('select project,project_id from projects order by project_id');
        //$faculty = DB::select('select faculty,faculty_id from faculties order by faculty');

        $project = DB::select("select project,project_id
                                                            from projects
                                                            where project_id in (select project_id from table(populate_projects('$emp_id')))
                                                            order by project_id");

        $faculty = DB::select("select faculty,faculty_id
                                                       from faculties
                                                       where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                                       order by faculty_id");


        //        $program = DB::select("select (select program_short_name from programs where program_id=a.program_id) as program,
        //offer_id from course_offering A where project_id='1' and program_id in (select program_id from programs where faculty_id='1')
        //and offer_type='Summer-2020' order by upper(program)");

        //dd($request);
        /*$result_sheet = DB::select("select
course_id,
(select course_title from courses where course_id=a.course_id) as course_title,
emp_id,
Teacher,
offer_id,
a.offer_no,
offer_type,
total_marks,
Result_status,
'OBE Sheet' Print_Sheet,
'Non OBE Sheet' Print_Sheet2
from all_offerings a
where offer_id='" . $request->program . "'
--and ( emp_id in (select emp_id from employees where instr(upper(emp_name),upper(:P13_search_teacher),1,1)>=1) or nvl(:p13_search_teacher,'0')='0')
order by teacher,course_title");*/


        /*$result_sheet = DB::select("select
course_id,
(select course_title from courses where course_id=a.course_id) as course_title,
emp_id,
Teacher,
offer_id,
a.offer_no,
offer_type,
total_marks,
Result_status,
'OBE Sheet' Print_Sheet,
'Non OBE Sheet' Print_Sheet2,
eh.level_no
from all_offerings a, exam_hierarchy eh
where a.offer_type='" . $request->offer_type . "'
and a.project_id='" . $request->project_id . "'
and a.faculty_id='" . $request->faculty_id . "'
and a.offer_no = eh.offer_no
--and ( emp_id in (select emp_id from employees where instr(upper(emp_name),upper(:P13_search_teacher),1,1)>=1) or nvl(:p13_search_teacher,'0')='0')
order by a.teacher,a.course_title");*/


        //         $result_sheet = DB::select("
        // SELECT
        //     a.course_id,
        //     c.course_title,
        //     a.emp_id,
        //     a.teacher,
        //     a.offer_id,
        //     a.offer_no,
        //     a.offer_type,
        //     a.total_marks,
        //     a.result_status,
        //     'OBE Sheet' AS print_sheet,
        //     'Non OBE Sheet' AS print_sheet2,
        //     eh.level_id,
        //     e.emp_name
        // FROM
        //     all_offerings a
        // JOIN
        //     courses c ON c.course_id = a.course_id
        // JOIN
        //     exam_hierarchy eh ON a.offer_no = eh.offer_no
        // JOIN
        //     employees e ON e.emp_id = eh.level_id
        // WHERE
        //     a.offer_type = :offer_type
        //     AND a.project_id = :project_id
        //     AND a.faculty_id = :faculty_id
        //      AND a.offer_id = :offer_id
        // AND eh.level_no = '1'
        // ORDER BY
        //     a.teacher,
        //     c.course_title
        // ", [
        //             'offer_type' => $request->offer_type,
        //             'project_id' => $request->project_id,
        //             'faculty_id' => $request->faculty_id,
        //             'offer_id' => $request->program
        //         ]);

        $query = "
    SELECT
        a.course_id,
        c.course_title,
        a.emp_id,
        a.teacher,
        a.offer_id,
        a.offer_no,
        a.offer_type,
        a.total_marks,
        a.result_status,
        'OBE Sheet' AS print_sheet,
        'Non OBE Sheet' AS print_sheet2,
        eh.level_id,
        e.emp_name
    FROM
        all_offerings a
    JOIN
        courses c ON c.course_id = a.course_id
    JOIN
        exam_hierarchy eh ON a.offer_no = eh.offer_no
    JOIN
        employees e ON e.emp_id = eh.level_id
    WHERE
        a.offer_type = :offer_type
        AND a.project_id = :project_id
        AND a.faculty_id = :faculty_id
        AND eh.level_no = '1'
";

        $params = [
            'offer_type' => $request->offer_type,
            'project_id' => $request->project_id,
            'faculty_id' => $request->faculty_id
        ];

        // Check if program is provided
        if (!empty($request->program)) {
            $query .= " AND a.offer_id = :offer_id";
            $params['offer_id'] = $request->program;
        }

        $query .= " ORDER BY a.teacher, c.course_title";

        $result_sheet = DB::select($query, $params);


        $data = array($request->offer_type, $request->project_id, $request->faculty_id);

        // dd($result_sheet);
        return view('examination.sessional_exam_management.create', [
            'offer_type' => $offer_type,
            'project' => $project,
            'faculty' => $faculty,
            'result_sheet' => $result_sheet,
            'data' => $data
        ]);
    }

    public function getexamprogram(Request $request)
    {
        //dd($request);
        //        $input=$request->all();
        $search_data = DB::select("select (select program_short_name from programs where program_id=a.program_id) as program,
offer_id from course_offering A where project_id='" . $request->project_id . "' and program_id in (select program_id from programs where faculty_id='" . $request->faculty_id . "')
and offer_type='" . $request->offer_btn . "' order by upper(program)");

        //dd($search_data);
        $output = [
            'response' => [
                'code' => 200,
                'data' => $search_data
            ]
        ];
        return response()->json($output);
    }


    //****************************************||Header Footer TCPDF****************************************************

    public function Header()
    {
        // Logo
        //        $image_file = K_PATH_IMAGES.'logo_example.jpg';
        //        $this->Image($image_file, 10, 10, 15, '', 'JPG', '', 'T', false, 300, '', false, false, 0, false, false, false);
        // Set font

        $this->SetFont('helvetica', 'B', 20);
        $this->Text(11, 80, 'testing');
        // Title
        $this->Cell(11, 60, '<< TCPDF Example 003 >>', 0, false, 'C', 0, '', 0, false, 'M', 'M');
    }

    // Page footer
    public function Footer()
    {
        // Position at 15 mm from bottom
        $this->SetY(-15);
        // Set font
        $this->SetFont('helvetica', 'I', 8);
        // Page number
        $this->Cell(0, 10, 'Page ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }

    //************************************************************************************
    //    **********************Print Obe Sheet***************************************************************
    public function printObeSheet()
    {
        \Illuminate\Support\Facades\Config::set('tcpdf.page_orientation', 'L');
        PDF::reset();
        //        PDF::SetCreator(PDF_CREATOR);

        //****************SET HEADER***************8**************************

        PDF::setHeaderCallback(function ($pdf) {

            // Set font
            $pdf->SetFont('helvetica', 'B', 10);
            // Title
            $logo = url("/public/assets/images/favicon.png");
            $pdf->Image($logo, -2, -4, 30, 28, 'PNG', '', 'T', false, 10, '', false, false, 10, false, false, false);
            //            $pdf->Cell(25, 6, 'Something new right here!!!', 0, false, 'C', 0, '', 0, false, false, false);
            PDF::SetFont('helvetica', 'B', 12);
            $pdf->Text(24, 4, "HAMDARD UNIVERSITY");
            //
            // PDF::setCellHeightRatio(0.1);
            $pdf->SetFont('helvetica', 'R', 9);
            $pdf->Text(24, 9, "Main Campus");

            $pdf->SetFont('helvetica', 'R', 9);
            $pdf->Text(24, 13, "Faculty of Engineering Sciences & Technology ");

            $pdf->SetFont('helvetica', 'R', 9);
            $pdf->Text(24, 17, "Bachelor of Science In Computer Science");

            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(120, 1, "HAMDARD UNIVERSITY");
            PDF::Text(132, 4, "BY");
            PDF::Text(120, 7, "HAMDARD UNIVERSITY");
            $pdf->SetY(-500);
            $pdf->SetFont('helvetica', 'I', 8);
            PDF::Cell(517, 1, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
        });


        // Custom Footer
        PDF::setFooterCallback(function ($pdf) {

            // Position at 15 mm from bottom
            $pdf->SetY(-15);
            // Set font
            $pdf->SetFont('helvetica', 'I', 8);
            // Page number
            //            $pdf->Cell(0, 10, 'Page '.$pdf->getAliasNumPage().'/'.$pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
            $style28 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(5, 201, 40, 201, $style28);

            $style29 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(65, 201, 100, 201, $style29);
            $style31 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(130, 201, 165, 201, $style31);
            $style16 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(195, 201, 230, 201, $style16);
            $style3751 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(255, 201, 296, 201, $style3751);

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(11, 203, "Examiner");

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(201, 203, "Chairperson");

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(71, 203, "Director / Principal ");

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(136, 203, "Dean");
            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(259, 203, "Controller of Examinations");
        });

        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle(' Profile');
        PDF::SetSubject('Employee Profile');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        //        PDF::setPrintHeader(false);
        //        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        //        PDF::SetHeaderData(PDF_HEADER_LOGO, 96, 'testing', "testtt");

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        // set font
        PDF::AddPage();
        PDF::SetFont('helvetica', 'B', 10);


        // get the current page break margin
        $bMargin = PDF::getBreakMargin();
        $dates = date('Y-m-d', time());
        //        dd(date('Y-m-d', strtotime('+7 days)));
        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        //PDF::Rect(0, 0, PDF::getPageWidth(),    PDF::getPageHeight(), 'DF', "",  array(220, 220, 200));
        //        PDF::Rect(0, 28, PDF::getPageWidth(),   49, 'DF', "",  array(209, 226, 216));

        $designation = '';
        $designationN = '';

        $designation = '<table border="1" cellpadding="3">

    <tr style="font-size: 12px;">
    <td colspan="2" style="height: 60px;" ><strong>Assessment Result Sheet</strong></td>
    </tr>';
        $designation .= "<tr><td style='' >Student ID </td>
        <td style=''>Student Name</td></tr>";

        $i = 0;
        //        foreach ($print_vcno as $od) {
        //            $test += $od->amount;
        $designation .= '<tr style="font-size: 10px;">
                            <td >">testing</td>
                            <td >test</td>

                        </tr>';
        ;
        $i++;
        //                    }
        //        dd($clg_std_fees[0]->balance);
        //        $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Total Amount</th>
        //<th style='font-weight:bold;font-size:12px' colspan='8' align='center'>hhg</th></tr>";
        $designation .= '</table>';
        PDF::writeHTMLCell(97, 55, 2, 24, $designation, 0, 0, 0, true, '', true);

        //        ****************************************************************************
        $obe = '';
        $obe = '';

        $obe = '<table border="1" cellpadding="3">

    <tr style="font-size: 12px;">
        <td style="width: 147px;" colspan="3"><strong>PLO-2</strong></td>
    <td style="width: 147px;" colspan="3"><strong>PLO-4</strong></td>
    <td style="width: 147px;" colspan="3"><strong>PLO-5</strong></td>
    </tr>';
        $obe .= "<tr>
        <td style='' >Student ID </td>
        <td style=''>Student Name</td>
        <td style='' rowspan='2' >Student ID </td>
        <td style=''>Student Name</td>
        <td style='' >Student ID </td>
        <td style=''>Student Name</td>
        <td style='' >Student ID </td>
        <td style=''>Student Name</td>

        </tr>";


        $i = 0;
        //        foreach ($print_vcno as $od) {
        //            $test += $od->amount;
        $obe .= '<tr style="font-size: 10px;">
                            <td >testing</td>
                            <td >test</td>
                            <td >test</td>
                            <td >testing</td>
                             <td >testing</td>
                            <td >test</td>
                        </tr>';
        ;
        $i++;
        //                    }
        //        dd($clg_std_fees[0]->balance);
        //        $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Total Amount</th>
        //<th style='font-weight:bold;font-size:12px' colspan='8' align='center'>hhg</th></tr>";
        $obe .= '</table>';
        PDF::writeHTMLCell(97, 55, 97, 24, $obe, 0, 0, 0, true, '', true);
        //        *********************************************************************

        //        ****************************************************************************
        $obt = '';
        $obt = '';

        $obt = '<table border="1" cellpadding="3">

    <tr style="font-size: 12px;">
        <td  colspan="2" style="width: 135px;"><strong>Grade Summary</strong></td>
    </tr>';
        $obt .= "<tr><td style='' >Total Marks </td>
        <td style=''>Grade </td></tr>";

        $i = 0;
        //        foreach ($print_vcno as $od) {
        //            $test += $od->amount;
        $obt .= '<tr style="font-size: 10px;">
                            <td >testing</td>

                        </tr>';
        ;
        $i++;
        //                    }
        //        dd($clg_std_fees[0]->balance);
        //        $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Total Amount</th>
        //<th style='font-weight:bold;font-size:12px' colspan='8' align='center'>hhg</th></tr>";
        $obt .= '</table>';
        PDF::writeHTMLCell(97, 55, 221.5, 24, $obt, 0, 0, 0, true, '', true);
        //        *********************************************************************

        //        **********************BORDER BOX**************************************************
        PDF::Write(1, 'Example of SetLineStyle() method', '', 0, 'L', true, 0, 0, 65, 0);

        PDF::Ln();

        PDF::SetLineStyle(array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'SOLID' => 4, 'color' => array(0, 0, 0)));
        PDF::SetFillColor(255, 255, 255);
        PDF::SetTextColor(0, 0, 128);

        $text = "DUMMY";

        PDF::Cell(100, 50, $text, 1, 1, 'L', 0, 0);

        //        ***********************************************************************

        PDF::Output('OBE Sheet.pdf', 'I');
    }

    //***************************************************************************************************

    //************************************************************************************
    //    **********************Print Non Obe Sheet***************************************************************
    public function printnonObeSheet(Request $request)
    {

        $results = DB::table('sessional_exams AS a')
            ->join('clo_plo_attainment AS b', 'a.activity_rowid', '=', 'b.activity_rowid')
            ->select(
                'b.sno',
                'a.student_id',
                DB::raw("(SELECT initcap(student_name) FROM students_enrollment WHERE
                student_id = a.student_id) AS Student_Name"),
                'a.offer_no',
                'plo_outcomes',
                'clo_outcomes',
                'bloom_level',
                'a.sub_activity AS Activity',
                'a.total_marks',
                'a.obtained_marks',
                DB::raw("NVL(a.total_marks, 0) AS total_marks2"),
                DB::raw("ROUND(NVL(a.obtained_marks, 0) / a.total_marks * 100) AS obtained_per"),
                DB::raw("(SELECT per FROM sessional_exam_grade WHERE offer_no = a.offer_no AND
                student_id = a.student_id) AS Result_Per"),
                DB::raw("(SELECT grade FROM sessional_exam_grade WHERE offer_no = a.offer_no AND
                student_id = a.student_id) AS Result_Grade")
            )
            ->where('a.offer_no', '=', 38977)
            ->get();

        \Illuminate\Support\Facades\Config::set('tcpdf.page_orientation', 'L');
        PDF::reset();
        //        PDF::SetCreator(PDF_CREATOR);

        //****************SET HEADER***************8**************************

        PDF::setHeaderCallback(function ($pdf) {

            // Set font
            $pdf->SetFont('helvetica', 'B', 10);
            // Title
            $logo = url("/public/assets/images/favicon.png");
            $pdf->Image($logo, -2, -4, 30, 28, 'PNG', '', 'T', false, 10, '', false, false, 10, false, false, false);
            //            $pdf->Cell(25, 6, 'Something new right here!!!', 0, false, 'C', 0, '', 0, false, false, false);
            PDF::SetFont('helvetica', 'B', 12);
            $pdf->Text(24, 4, "HAMDARD UNIVERSITY");
            //
            // PDF::setCellHeightRatio(0.1);
            $pdf->SetFont('helvetica', 'R', 9);
            $pdf->Text(24, 9, "Main Campus");

            $pdf->SetFont('helvetica', 'R', 9);
            $pdf->Text(24, 13, "Faculty of Engineering Sciences & Technology ");

            $pdf->SetFont('helvetica', 'R', 9);
            $pdf->Text(24, 17, "Bachelor of Science In Computer Science");

            PDF::SetFont('helvetica', 'R', 8);
            PDF::Text(120, 1, "HAMDARD UNIVERSITY");
            PDF::Text(132, 4, "BY");
            PDF::Text(120, 7, "HAMDARD UNIVERSITY");
            $pdf->SetY(-500);
            $pdf->SetFont('helvetica', 'I', 8);
            PDF::Cell(517, 1, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
        });


        // Custom Footer
        PDF::setFooterCallback(function ($pdf) {

            // Position at 15 mm from bottom
            $pdf->SetY(-15);
            // Set font
            $pdf->SetFont('helvetica', 'I', 8);
            // Page number
            //            $pdf->Cell(0, 10, 'Page '.$pdf->getAliasNumPage().'/'.$pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
            $style28 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(5, 201, 40, 201, $style28);

            $style29 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(65, 201, 100, 201, $style29);
            $style31 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(130, 201, 165, 201, $style31);
            $style16 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(195, 201, 230, 201, $style16);
            $style3751 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(255, 201, 296, 201, $style3751);

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(11, 203, "Examiner");

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(201, 203, "Chairperson");

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(71, 203, "Director / Principal ");

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(136, 203, "Dean");
            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(259, 203, "Controller of Examinations");
        });

        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle(' Profile');
        PDF::SetSubject('Employee Profile');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        //        PDF::setPrintHeader(false);
        //        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        //        PDF::SetHeaderData(PDF_HEADER_LOGO, 96, 'testing', "testtt");

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        // set font
        PDF::AddPage();
        PDF::SetFont('helvetica', 'B', 10);


        // get the current page break margin
        $bMargin = PDF::getBreakMargin();
        $dates = date('Y-m-d', time());
        //        dd(date('Y-m-d', strtotime('+7 days)));
        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        //PDF::Rect(0, 0, PDF::getPageWidth(),    PDF::getPageHeight(), 'DF', "",  array(220, 220, 200));
        //        PDF::Rect(0, 28, PDF::getPageWidth(),   49, 'DF', "",  array(209, 226, 216));

        $designation = '';
        $designationN = '';

        $designation = '<table border="1" cellpadding="3">

    <tr style="font-size: 12px;">
    <td colspan="2" style="height: 60px;" ><strong>Assessment Result Sheet</strong></td>
    </tr>';
        $designation .= "<tr><td style='' >Student ID </td>
        <td style=''>Student Name</td></tr>";

        $i = 0;
        //        foreach ($print_vcno as $od) {
        //            $test += $od->amount;
        $designation .= '<tr style="font-size: 10px;">
                            <td >">testing</td>
                            <td >test</td>

                        </tr>';
        ;
        $i++;
        //                    }
        //        dd($clg_std_fees[0]->balance);
        //        $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Total Amount</th>
        //<th style='font-weight:bold;font-size:12px' colspan='8' align='center'>hhg</th></tr>";
        $designation .= '</table>';
        PDF::writeHTMLCell(97, 55, 2, 24, $designation, 0, 0, 0, true, '', true);

        //        ****************************************************************************
        $obe = '';
        $obe = '';

        $obe = '<table border="1" cellpadding="3">

    <tr style="font-size: 12px;">
        <td style="width: 147px;" colspan="3"><strong>PLO-2</strong></td>
    <td style="width: 147px;" colspan="3"><strong>PLO-4</strong></td>
    <td style="width: 147px;" colspan="3"><strong>PLO-5</strong></td>
    </tr>';
        $obe .= "<tr>
        <td style='' >Student ID </td>
        <td style=''>Student Name</td>
        <td style='' rowspan='2' >Student ID </td>
        <td style=''>Student Name</td>
        <td style='' >Student ID </td>
        <td style=''>Student Name</td>
        <td style='' >Student ID </td>
        <td style=''>Student Name</td>

        </tr>";

        $i = 0;
        //        foreach ($print_vcno as $od) {
        //            $test += $od->amount;
        $obe .= '<tr style="font-size: 10px;">
                            <td >testing</td>
                            <td >test</td>
                            <td >test</td>
                            <td >testing</td>
                             <td >testing</td>
                            <td >test</td>
                        </tr>';
        ;
        $i++;
        //                    }
        //        dd($clg_std_fees[0]->balance);
        //        $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Total Amount</th>
        //<th style='font-weight:bold;font-size:12px' colspan='8' align='center'>hhg</th></tr>";
        $obe .= '</table>';
        PDF::writeHTMLCell(97, 55, 97, 24, $obe, 0, 0, 0, true, '', true);
        //        *********************************************************************

        //        ****************************************************************************
        $obt = '';
        $obt = '';

        $obt = '<table border="1" cellpadding="3">

    <tr style="font-size: 12px;">
        <td  colspan="2" style="width: 135px;"><strong>Grade Summary</strong></td>
    </tr>';
        $obt .= "<tr><td style='' >Total Marks </td>
        <td style=''>Grade </td></tr>";

        $i = 0;
        //        foreach ($print_vcno as $od) {
        //            $test += $od->amount;
        $obt .= '<tr style="font-size: 10px;">
                            <td >testing</td>

                        </tr>';
        ;
        $i++;
        //                    }
        //        dd($clg_std_fees[0]->balance);
        //        $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Total Amount</th>
        //<th style='font-weight:bold;font-size:12px' colspan='8' align='center'>hhg</th></tr>";
        $obt .= '</table>';
        PDF::writeHTMLCell(97, 55, 221.5, 24, $obt, 0, 0, 0, true, '', true);
        //        *********************************************************************

        //        **********************BORDER BOX**************************************************
        PDF::Write(1, 'Example of SetLineStyle() method', '', 0, 'L', true, 0, 0, 65, 0);

        PDF::Ln();

        PDF::SetLineStyle(array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'SOLID' => 4, 'color' => array(0, 0, 0)));
        PDF::SetFillColor(255, 255, 255);
        PDF::SetTextColor(0, 0, 128);

        $text = "DUMMY";

        PDF::Cell(100, 50, $text, 1, 1, 'L', 0, 0);

        //        ***********************************************************************

        PDF::Output('Non OBE Sheet.pdf', 'I');
    }

    //***************************************************************************************************

    public function degreeTitle()
    {
        $query = DB::table('degree_title')
            ->leftJoin('faculties', 'degree_title.faculty_id', '=', 'faculties.faculty_id')
            ->select('degree_title.*', 'faculties.*')
            ->get();

        return view('examination.degree_title.degree_title_listing')->with(['degree' => $query]);
    }

    public function addDegreeTitle(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $faculty = DB::select("select faculty,faculty_id
                                   from faculties
                                   where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                   order by faculty_id");

        return view('examination.degree_title.add_degree_title')->with(['faculty' => $faculty]);
    }

    public function saveDegreeTitle(Request $request)
    {

        $query = DB::table('degree_title')->select('*')->count();

        $post['id'] = $query + 1;
        $post['degree_title'] = $request->input('degreeTitle');
        $post['faculty_id'] = $request->input('faculties');
        $post['academic_council_no'] = $request->input('academicCouncilNo');
        $post['approval_date'] = $request->input('approvalDate');
        $post['agenda_item_no'] = $request->input('agendaItemNo');
        $post['program_start'] = $request->input('program_start');
        $post['program_end'] = $request->input('program_end');

        DB::table('degree_title')->insert($post);

        return redirect('/degree/title')->with('status', 'Degree Title added Successfully');
    }

    public function editDegreeTitle(Request $request)
    {
        $id = base64_decode($request->id);
        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $faculty = DB::select("select faculty,faculty_id
                                   from faculties
                                   where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                   order by faculty_id");

        $query = DB::table('degree_title')->select('*')->where('id', $id)->first();

        return view('examination.degree_title.edit_degree_title')->with(['record' => $query, 'faculty' => $faculty]);
    }

    public function updateDegreeTitle(Request $request)
    {
        $id = base64_decode($request->input('degree_id'));
        $post['degree_title'] = $request->input('degreeTitle');
        $post['faculty_id'] = $request->input('faculties');
        $post['academic_council_no'] = $request->input('academicCouncilNo');
        $post['approval_date'] = $request->input('approvalDate');
        $post['agenda_item_no'] = $request->input('agendaItemNo');
        $post['program_start'] = $request->input('program_start');
        $post['program_end'] = $request->input('program_end');

        DB::table('degree_title')->where('id', $id)->update($post);

        return redirect('/degree/title')->with('status', 'Degree Title updated Successfully');
    }

    public function stdInformationForm()
    {
        $std_enrollment = DB::table('students_enrollment')
            ->select('student_id', 'student_name', 'reg_no')
            ->where('status', 'Alumni')
            ->get();

        return view('examination.student_information_form.student_information_form')->with(['std_enrollment' => $std_enrollment]);
    }

    public function viewStdInformationForm(Request $request)
    {
        $std_id = $request->input('std_id');

        /*DB::table('students_enrollment')
                ->join('students_pictures', 'students_pictures.student_id', '=', 'students_enrollment.student_id')
                ->join('degree_title', 'degree_title.id', '=', 'students_enrollment.degree_title_id')
                ->select('students_enrollment.degree_title_id', 'students_enrollment.attachments', 'students_enrollment.reg_no', 'degree_title.*', 'students_pictures.*')
                ->where('students_enrollment.reg_no', '=',  $std_id)
                ->first();*/

        //        $std_enrollment = DB::table('students_enrollment as se')
        //            ->select('se.degree_title_id', 'se.attachments', 'se.reg_no', 'se.student_id', 'dt.*', 'sp.*')
        //            ->leftJoin('students_pictures as sp', 'se.student_id', '=', 'sp.student_id')
        //            ->leftJoin('degree_title as dt', 'se.degree_title_id', '=', 'dt.id')
        //            ->where('se.reg_no', $std_id)
        //            ->orWhere('se.student_id', $std_id)
        //            ->first();

        /*$std_enrollment = DB::table('students_enrollment')->where('reg_no', $std_id)
            ->orWhere('student_id', $std_id)
            ->first();*/


        $std_enrollment = DB::table('students_enrollment')
            ->where('reg_no', $std_id)
            ->orWhere('student_id', $std_id)
            ->first();


        // dd($std_enrollment);

        $std_query = DB::table('students_enrollment_report')
            ->select('*')
            ->where('student_id', $std_enrollment->student_id)
            ->first();


        $degree_title = DB::table('degree_title')
            ->select('*')
            ->where('id', $std_enrollment->degree_title_id)
            ->first();

        $fileName = '';

        if (isset($std_enrollment->attachments)) {
            //$attachments = json_decode($std_enrollment->attachments);
            //            $attachments = json_decode($std_enrollment->attachments, true, JSON_UNESCAPED_UNICODE);
            $attachments = json_decode($std_enrollment->attachments);

            foreach ($attachments as $item) {

                $extension = explode('.', $item);

                if (strcmp($extension[1], 'pdf') !== 0) {
                    /*$fileName .=  "<br><a href = '".url('/') . '/students/university/' . $std_id . '/' . $item."'
                    target = '_blank' ><i class='fa fa-image'
                    style = 'font-size:48px;' ></i >  ".$item."</a >";*/
                    $fileName .= '<br><a href="' . url('/') . '/public/students/university/' . $std_id . '/' . $item . '" target="_blank"><i class="fa fa-image" style="font-size:48px;"></i>' . htmlspecialchars($item) . '</a>';
                } else {
                    /*$fileName .= "<a href = '".url('/') . '/students/university/' . $std_id . '/' . $item."'
                        target = '_blank' ><i class='fas fa-file-pdf'
                        style = 'font-size:48px;color:red' ></i >  ".$item."</a >";*/
                    $fileName .= '<br><a href="' . url('/') . '/public/students/university/' . $std_id . '/' . $item . '" target="_blank"><i class="fas fa-file-pdf" style="font-size:48px;"></i> ' . htmlspecialchars($item) . '</a>';
                }
            }

            $data = $fileName;
        } else {
            $data = '';
        }

        $convocation = DB::table('student_convocation')
            ->select('*')
            ->where('convocation_id', $std_enrollment->convocation_id)
            ->first();

        $std_picture = DB::table('students_pictures')
            ->select('*')
            ->where('student_id', $std_enrollment->student_id)
            ->first();

        // dd($std_picture);

        if ($std_picture) {
            $imageData = base64_encode($std_picture->pic);
            //$imageMimeType = $std_picture->picture_mime_type;
        } else {
            $imageData = null;
            //$imageMimeType = null;
        }

        if ($imageData) {
            $image = "data:image/gif;base64," . $imageData;
        } else {
            $image = '';
        }

        return array($std_query, $convocation, $std_enrollment, $data, $degree_title, $image);
    }


    public function alumniDataVerificationList()
    {

        $data = DB::select("select * from student_convocation order by convocation_year desc ");
        //dd($data);


        return view('examination.std_degree_verification.std_alumni_data')->with(['data' => $data]);
    }

    public function stdDegreeBackSide(Request $request)
    {
        try {
            $id = decrypt($request->id);

            $data = DB::select("select * from student_verification_data where convocation_id='$id' order by enrollment_no ");

            return view('examination.std_degree_verification.degree_qr_code_std_list')->with(['data' => $data]);
        } catch (Exception $e) {
            return view('examination.std_degree_verification.degree_qr_code_std_list')->with(['error' => 'Data Not Found']);
        }
    }


    public function stdDegreeBackSidePDF(Request $request)
    {

        //$enrollment_no=decrypt($request->enrollment_no);
        $enrollment_no = decrypt($request->enrollment_no);
        // dd($enrollment_no);

        $data = DB::select("select * from student_verification_data where enrollment_no='$enrollment_no' order by enrollment_no ");

        $qr_string = encrypt($data[0]->enrollment_no);
        if ($data[0]->url == null) {

            DB::table("student_verification_data")->where('enrollment_no', $enrollment_no)->update(['url' => $qr_string]);
        }
        //    $data_code=DB::select("select * from student_verification_data where enrollment_no='$enrollment_no' order by enrollment_no ");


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

        $fontname = TCPDF_FONTS::addTTFfont('public/font_degree/comic.ttf', 'TrueTypeUnicode', 'B', 32);
        // ---------------------------------------------------------
        //dd(url('/public/font_degree/comic.ttf'));
        // set font
        //PDF::SetFont('times', 20);
        PDF::SetPageOrientation('L');
        // add a page
        PDF::AddPage();

        // set some text to print



        // PDF::writeHTML('<img src="'.$userutl.'"  width="30px" height="30px">', true, false, false, false, '');
        //
        //        $image_file = 'images/Footerimage.jpg';



        PDF::SetFont($fontname, 'B', 14);
        //PDF::Text(10, 30, "Date of Birth:");
        PDF::Text(46, 21, date('F d, Y', strtotime($data[0]->dob)));

        //
        //    // PDF::setCellHeightRatio(0.1);
        //    PDF::SetFont('times', '', 15);
        //    PDF::Text(76, 10, "In Pursuit of Excellence");
        //
        //
        //    PDF::SetFont('times', '', 13);
        //    PDF::line(70, 24, 130, 24);
        //    PDF::Text(70, 18, "Individual Employee Attendance");


        $style = array(
            'border' => 0,
            'vpadding' => 'auto',
            'hpadding' => 'auto',
            'fgcolor' => array(0, 0, 0),
            'bgcolor' => false, //array(255,255,255)
            'module_width' => 1, // width of a single module in points
            'module_height' => 1 // height of a single module in points
        );
        //$code = 'Enrollment No :' . $data[0]->enrollment_no . '- Student Name :' . $data[0]->student_name . '- Father Name :' . $data[0]->father_name . '- DOB :' . $data[0]->dob . '- Last Exam :' . $data[0]->last_exam . '- Program :' . $data[0]->program;
        //    $code = url('/verification/data/'. $data_code[0]->url );
        $code = url('/verification/data/' . encrypt($data[0]->enrollment_no));
        //dd($code);
        PDF::write2DBarcode($code, 'QRCODE,Q', 240, 15, 35, 35, $style, 'N');

        PDF::Output($data[0]->enrollment_no . '.pdf', 'I');
    }


    public function stdDegreeFrontSidePDF(Request $request)
    {
        $enrollment_no = $request->enrollmentNo;
        $program_name = $request->programName;
        $degreeCode = $request->degreeCode;
        $degreeDate = date('d-m-Y', strtotime($request->degreeDate));

        //$request->session()->put(['degreeSession' => $degreeDate]);
        //dd($degreeDate, Session::get('degreeSession'));


        $carbonDate = Carbon::createFromFormat('d-m-Y', $degreeDate);

        $day = intval($carbonDate->format('d'));
        $daySuffix = [
            1 => 'First',
            2 => 'Second',
            3 => 'Third',
            4 => 'Fourth',
            5 => 'Fifth',
            6 => 'Sixth',
            7 => 'Seventh',
            8 => 'Eighth',
            9 => 'Ninth',
            10 => 'Tenth',
            11 => 'Eleventh',
            12 => 'Twelfth',
            13 => 'Thirteenth',
            14 => 'Fourteenth',
            15 => 'Fifteenth',
            16 => 'Sixteenth',
            17 => 'Seventeenth',
            18 => 'Eighteenth',
            19 => 'Nineteenth',
            20 => 'Twentieth',
            21 => 'Twenty-First',
            22 => 'Twenty-Second',
            23 => 'Twenty-Third',
            24 => 'Twenty-Fourth',
            25 => 'Twenty-Fifth',
            26 => 'Twenty-Sixth',
            27 => 'Twenty-Seventh',
            28 => 'Twenty-Eighth',
            29 => 'Twenty-Ninth',
            30 => 'Thirtieth',
            31 => 'Thirty-First'
        ];

        $month = $carbonDate->format('F'); // Full month name
        $year = $carbonDate->format('Y'); // Full year as number
        $formatter = new NumberFormatter('en', NumberFormatter::SPELLOUT);
        $yearInWords = $formatter->format($year);

        $dayInWords = $daySuffix[$day] . ' Day of ' . $month . ' ' . ucwords($yearInWords);


        $data = DB::select("select * from students_enrollment_report where reg_no='$enrollment_no' order by reg_no ");

        $data2 = DB::select("select * from student_verification_data where enrollment_no='$enrollment_no' order by enrollment_no ");

        $post['student_id'] = $data[0]->student_id;
        $post['enrollment_no'] = $enrollment_no;
        $post['degree_serial_no'] = $degreeCode;
        $post['print_status'] = $data2[0]->degree_status;
        $post['degree_print_date'] = $degreeDate;

        DB::table('degree_serial')->insert($post);

        DB::table('student_verification_data')->where('enrollment_no', $enrollment_no)->update(['degree_status' => 'Duplicate']);

        $qr_string = encrypt($data[0]->reg_no);
        /*if ($data[0]->url == null) {
            DB::table("student_verification_data")->where('enrollment_no', $enrollment_no)->update(['url' => $qr_string]);
        }*/

        if ($data2[0]->degree_status == 'Original') {

            $tbl = '<div class="waqar" style="text-align: left; font-size: 16px;  padding-left:845px">' . $data[0]->reg_no . '</div>
        <div class="waqar" style="margin-top: -29px; text-align: left; font-size: 16px;  padding-left:845px">' . $data[0]->reg_no . '</div>
        <div class="waqar" style="margin-top: -30px; text-align: left; font-size: 16px;  padding-left:845px">' . $data[0]->reg_no . '</div>
        <div class="waqar" style="margin-top: -31px; text-align: left; font-size: 16px;  padding-left:845px">' . $data[0]->reg_no . '</div>
        <div class="waqar" style="margin-top: -32px; text-align: left; font-size: 16px;  padding-left:845px">' . $data[0]->reg_no . '</div>
<table border="0" cellpadding="0" cellspacing="0" style="margin-left: 130px;" width="590">
<tr>
    <td style="height: 5px;"></td>
</tr>
<tr>
    <td style="text-align: left; font-size: 16px;  padding-left:690px ">
    </td>
</tr>
<tr>
    <td style="height: 15px;"></td>
</tr>
<tr>
    <td style="text-align: left; font-size: 16px;  padding-left:690px ">
&nbsp;
    </td>
</tr>
<tr>
    <td style="height: 134px;"></td>
</tr>
<tr>
    <td style="text-align: center; font-size: 25px; ">
        <div class="waqar" style="text-align: center">held in ' . $data[0]->year . '</div>
        <div class="waqar" style="margin-top: -45px; text-align: center">held in ' . $data[0]->year . '</div>
        <div class="waqar" style="margin-top: -46px; text-align: center">held in ' . $data[0]->year . '</div>
        <div class="waqar" style="margin-top: -47px; text-align: center">held in ' . $data[0]->year . '</div>
    </td>
</tr>
<tr>
    <td style="height: 24px;"></td>
</tr>
<tr>
    <td style="text-align: center; font-size: 25px; ">
        <div class="waqar" style="text-align: center">' . $data[0]->faculty . '</div>
        <div class="waqar" style="margin-top: -44.5px; text-align: center">' . $data[0]->faculty . '</div>
        <div class="waqar" style="margin-top: -46px; text-align: center">' . $data[0]->faculty . '</div>
        <div class="waqar" style="margin-top: -47px; text-align: center">' . $data[0]->faculty . '</div>
    </td>
</tr>
<tr>
    <td style="height: 70px;"></td>
</tr>
<tr>
    <td style="text-align: center; font-size: 25px;">
        <div class="waqar" style="text-align: center">' . $data[0]->student_name . '</div>
        <div class="waqar" style="margin-top: -44.5px; text-align: center">' . $data[0]->student_name . '</div>
        <div class="waqar" style="margin-top: -46px; text-align: center">' . $data[0]->student_name . '</div>
        <div class="waqar" style="margin-top: -47px; text-align: center">' . $data[0]->student_name . '</div>

        <div class="waqar" style="text-align: center; margin-top: -10px;">Son/Daughter of ' . $data[0]->father_name . '</div>
        <div class="waqar" style="margin-top: -45px; text-align: center">Son/Daughter of ' . $data[0]->father_name . '</div>
        <div class="waqar" style="margin-top: -46px; text-align: center">Son/Daughter of ' . $data[0]->father_name . '</div>
        <div class="waqar" style="margin-top: -47px; text-align: center">Son/Daughter of ' . $data[0]->father_name . '</div>
    </td>
</tr>
<tr>
    <td style="text-align: center; font-size: 25px;">

    </td>
</tr>
<tr>
    <td style="height: 29px;"></td>
</tr>
<tr>
    <td style="text-align: center; font-size: 25px;">';

            $word = 'Associate Degree in';
            //str_replace($word,' ', $data[0]->program)

            if (strpos($data[0]->program, $word) !== false) {
                $tbl .= '<div class="waqar" style="text-align: center">' . str_replace($word, ' ', $program_name) . '</div>
        <div class="waqar" style="margin-top: -45px; text-align: center">' . str_replace($word, ' ', $program_name) . '</div>
        <div class="waqar" style="margin-top: -46px; text-align: center">' . str_replace($word, ' ', $program_name) . '</div>
        <div class="waqar" style="margin-top: -47px; text-align: center">' . str_replace($word, ' ', $program_name) . '</div>';
            } else {
                $tbl .= '<div class="waqar" style="text-align: center">' . $program_name . '</div>
        <div class="waqar" style="margin-top: -45px; text-align: center">' . $program_name . '</div>
        <div class="waqar" style="margin-top: -46px; text-align: center">' . $program_name . '</div>
        <div class="waqar" style="margin-top: -47px; text-align: center">' . $program_name . '</div>';
            }

            $tbl .= '</td>
</tr>
<tr>
    <td style="height: 70px;"></td>
</tr>
<tr>
    <td style="font-size: 23px; padding-left: 12%;">
        <div class="waqar">' . $dayInWords . '</div>
        <div class="waqar" style="margin-top: -41px;">' . $dayInWords . '</div>
        <div class="waqar" style="margin-top: -42px;">' . $dayInWords . '</div>
        <div class="waqar" style="margin-top: -43px;">' . $dayInWords . '</div>

    </td>
</tr>
</table>';


            $data = [
                'tbl' => $tbl
            ];

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.degree_front', $data)->setPaper('a4', 'landscape');


            return $pdf->stream('degree.pdf');

        } else {


            $tbl = '<div class="waqar" style="text-align: left; font-size: 16px;  padding-left:845px">' . $data[0]->reg_no . '</div>
        <div class="waqar" style="margin-top: -29px; text-align: left; font-size: 16px;  padding-left:845px">' . $data[0]->reg_no . '</div>
        <div class="waqar" style="margin-top: -30px; text-align: left; font-size: 16px;  padding-left:845px">' . $data[0]->reg_no . '</div>
        <div class="waqar" style="margin-top: -31px; text-align: left; font-size: 16px;  padding-left:845px">' . $data[0]->reg_no . '</div>
        <div class="waqar" style="margin-top: -32px; text-align: left; font-size: 16px;  padding-left:845px">' . $data[0]->reg_no . '</div>
<table border="0" cellpadding="0" cellspacing="0" style="margin-left: 130px;" width="590">
<tr>
    <td style="height: 5px;"></td>
</tr>
<tr>
    <td style="text-align: left; font-size: 16px;  padding-left:690px ">
    </td>
</tr>
<tr>
    <td style="height: 15px;"></td>
</tr>
<tr>
    <td style="text-align: left; font-size: 18px;  padding-left:690px ">
        <div class="waqar" style="text-align: center;"><u>Duplicate</u></div>
        <div class="waqar" style="margin-top: -33px; text-align: center"><u>Duplicate</u></div>
        <div class="waqar" style="margin-top: -33px; text-align: center"><u>Duplicate</u></div>
        <div class="waqar" style="margin-top: -33px; text-align: center"><u>Duplicate</u></div>
    </td>
</tr>
<tr>
    <td style="height: 119px;"></td>
</tr>
<tr>
    <td style="text-align: center; font-size: 25px; ">
        <div class="waqar" style="text-align: center">held in ' . $data[0]->year . '</div>
        <div class="waqar" style="margin-top: -45px; text-align: center">held in ' . $data[0]->year . '</div>
        <div class="waqar" style="margin-top: -46px; text-align: center">held in ' . $data[0]->year . '</div>
        <div class="waqar" style="margin-top: -47px; text-align: center">held in ' . $data[0]->year . '</div>
    </td>
</tr>
<tr>
    <td style="height: 24px;"></td>
</tr>
<tr>
    <td style="text-align: center; font-size: 25px; ">
        <div class="waqar" style="text-align: center">' . $data[0]->faculty . '</div>
        <div class="waqar" style="margin-top: -44.5px; text-align: center">' . $data[0]->faculty . '</div>
        <div class="waqar" style="margin-top: -46px; text-align: center">' . $data[0]->faculty . '</div>
        <div class="waqar" style="margin-top: -47px; text-align: center">' . $data[0]->faculty . '</div>

    </td>
</tr>
<tr>
    <td style="height: 70px;"></td>
</tr>
<tr>
    <td style="text-align: center; font-size: 25px;">
        <div class="waqar" style="text-align: center">' . $data[0]->student_name . '</div>
        <div class="waqar" style="margin-top: -44.5px; text-align: center">' . $data[0]->student_name . '</div>
        <div class="waqar" style="margin-top: -46px; text-align: center">' . $data[0]->student_name . '</div>
        <div class="waqar" style="margin-top: -47px; text-align: center">' . $data[0]->student_name . '</div>

        <div class="waqar" style="text-align: center; margin-top: -10px;">Son/Daughter of ' . $data[0]->father_name . '</div>
        <div class="waqar" style="margin-top: -45px; text-align: center">Son/Daughter of ' . $data[0]->father_name . '</div>
        <div class="waqar" style="margin-top: -46px; text-align: center">Son/Daughter of ' . $data[0]->father_name . '</div>
        <div class="waqar" style="margin-top: -47px; text-align: center">Son/Daughter of ' . $data[0]->father_name . '</div>
    </td>
</tr>
<tr>
    <td style="text-align: center; font-size: 25px;">


    </td>
</tr>
<tr>
    <td style="height: 29px;"></td>
</tr>
<tr>
    <td style="text-align: center; font-size: 25px;">
        <div class="waqar" style="text-align: center">' . $program_name . '</div>
        <div class="waqar" style="margin-top: -45px; text-align: center">' . $program_name . '</div>
        <div class="waqar" style="margin-top: -46px; text-align: center">' . $program_name . '</div>
        <div class="waqar" style="margin-top: -47px; text-align: center">' . $program_name . '</div>

    </td>
</tr>
<tr>
    <td style="height: 70px;"></td>
</tr>
<tr>
    <td style="font-size: 23px; padding-left: 12%;">
        <div class="waqar">' . $dayInWords . '</div>
        <div class="waqar" style="margin-top: -41px;">' . $dayInWords . '</div>
        <div class="waqar" style="margin-top: -42px;">' . $dayInWords . '</div>
        <div class="waqar" style="margin-top: -43px;">' . $dayInWords . '</div>

    </td>
</tr>
</table>';


            $data = [
                'tbl' => $tbl
            ];


            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.degree_front', $data)->setPaper('a4', 'landscape');

            $pdf->set_option('isFontSubsettingEnabled', true);
            return $pdf->stream('degree.pdf');

        }



    }


    public function stdVerificationDataUrl(Request $request)
    {

        //    $enrollment_no =$request->enrollment_no);
        $enrollment_no = decrypt($request->enrollment_no);


        //dd($enrollment_no);


        //    $data=DB::select("select * from student_verification_data where url='$enrollment_no' order by enrollment_no ");
        $data = DB::select("select * from student_verification_data where enrollment_no='$enrollment_no' order by enrollment_no ");
        //dd('s',$enrollment_no);
        return view('examination.std_degree_verification.verification_student')->with(['data' => $data]);
    }

    public function examinationScroll()
    {


        $year = DB::select("select CONVOCATION_YEAR as display_value, CONVOCATION_ID as return_value
  from STUDENT_CONVOCATION
 order by 1");

        $fac = DB::select("SELECT faculty AS d, faculty_id AS r FROM faculties WHERE ACADEMIC_FLAG = 'Y'");
        $ss = DB::select('
 SELECT \'Running\' AS R, \'Running\' AS D FROM dual
 UNION ALL
 SELECT \'Recipients\' AS R, \'Recipients\' AS D FROM dual
 UNION ALL
 SELECT \'Absentia\' AS R, \'Absentia\' AS D FROM dual
');

        $proj = DB::select('select project , project_id from projects');

        $prog = DB::select('select PROGRAM_NAME as display_value, PROGRAM_ID as return_value, faculty_id
from PROGRAMS order by 1');

        return view('examination.scroll.scroll')->with(['year' => $year, 'ss' => $ss, 'fac' => $fac, 'proj' => $proj, 'prog' => $prog]);
    }



    public function studentConvocation()
    {

        $program = DB::select("select PROGRAM_NAME as display_value, PROGRAM_ID as return_value
  from PROGRAMS
 order by 1");

        $year = DB::select("select CONVOCATION_YEAR as display_value, CONVOCATION_ID as return_value
  from STUDENT_CONVOCATION
 order by 1");

        return view('examination.student_convocation.student_convocation_form')->with(['program' => $program, 'year' => $year]);
    }

    public function examinationDegreeScroll(Request $request)
    {



        $faculty_id = $request->input('faculty_id');
        $convocation_id = $request->input('convocation_id');
        $program_id = $request->input('program_id');
        $project_id = $request->input('project_id');
        $scroll_status = $request->input('scroll_status');
        $action_type = $request->input('action_type');

        $degreeScroll = DB::select("
            SELECT
                pg.PROGRAM_NAME,
                se.REG_NO,
                se.STUDENT_ID,
                se.STUDENT_NAME,
                se.FATHER_NAME,
                TO_CHAR(se.DOB, 'dd-MON-RRRR') AS DOB,
                (SELECT TO_CHAR(MAX(entry_date), 'dd-MON-RRRR')
                 FROM students_exams
                 WHERE student_id = se.student_id) AS POSTING_DATE,
                se.SCROLL_STATUS AS Remarks,
                pg.faculty_id,
                mcc.project_id,
                pg.PROGRAM_TYPE,
                pg.program_id,
                TO_NUMBER(SUBSTR(REGEXP_REPLACE(se.REG_NO, '[^0-9]', ''), 1, 2)) AS ENYear,
                TO_NUMBER(SUBSTR(REGEXP_REPLACE(se.REG_NO, '[^0-9]', ''), 3, 25)) AS ENINNUMB
            FROM
                students_enrollment se
                INNER JOIN main_class_codes mcc ON se.CLASS_CODE_ID = mcc.CLASS_CODE_ID
                INNER JOIN programs pg ON mcc.PROGRAM_ID = pg.PROGRAM_ID
            WHERE
                (:V_FACULTY_ID IS NULL OR pg.FACULTY_ID = :V_FACULTY_ID)
                AND (:V_PROJECT_ID IS NULL OR mcc.PROJECT_ID = :V_PROJECT_ID)
                AND se.CONVOCATION_ID = :V_CONVOCATION_ID
                AND (:V_PROGRAM_ID IS NULL OR mcc.PROGRAM_ID = :V_PROGRAM_ID)
                AND (:V_SCROLL_STATUS IS NULL OR se.SCROLL_STATUS = :V_SCROLL_STATUS)
            ORDER BY
                pg.faculty_id,
                mcc.project_id,
                pg.PROGRAM_TYPE,
                pg.program_id,
                TO_NUMBER(SUBSTR(REGEXP_REPLACE(se.REG_NO, '[^0-9]', ''), 1, 2)),
                TO_NUMBER(SUBSTR(REGEXP_REPLACE(se.REG_NO, '[^0-9]', ''), 3, 25)) ASC
        ", [
            'V_FACULTY_ID' => $faculty_id,
            'V_PROJECT_ID' => $project_id,
            'V_CONVOCATION_ID' => $convocation_id,
            'V_PROGRAM_ID' => $program_id,
            'V_SCROLL_STATUS' => $scroll_status
        ]);

        if (empty($degreeScroll)) {
            return response()->view('errors.custom', [
                'title' => 'Degree Scroll Not Found',
                'message' => 'The system could not locate the Degree Scroll. Please verify your filters and try again.',
                'emoji' => '🎓❌',
                'back_url' => route('examination-scroll')
            ]);
        }

        $groupedDegreeScroll = collect($degreeScroll)->groupBy('program_name');



        $data = [
            'degreeScrollGrouped' => $groupedDegreeScroll,
            'action_type' => $action_type
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.scroll.degree_scroll_pdf', $data)->setPaper('a4', 'landscape');

        return $pdf->stream('degree_scroll.pdf');
    }
    public function studentConvocationBatch(Request $request)
    {
        $record_id = $request->input('record_id');

        $userprofile = $request->session()->get('userinfo');
        $project = $userprofile->project_id;
        $emp_id = $userprofile->emp_id;

        $dean = DB::table('deans')->where('emp_id', $emp_id)->where('project_id', $project)->first();

        $option = '<option value="">Choose Batch</option>';

        if (!empty($dean)) {
            $batch = DB::select("select CLASS_CODE as display_value, CLASS_CODE_ID as return_value
          from MAIN_CLASS_CODES
        WHERE PROGRAM_ID = '$record_id' and project_id = '$project'
         order by 1");
        } else {
            $batch = DB::select("select CLASS_CODE as display_value, CLASS_CODE_ID as return_value
          from MAIN_CLASS_CODES
        WHERE PROGRAM_ID = '$record_id'
         order by 1");
        }


        foreach ($batch as $b) {
            $option .= '<option value="' . $b->return_value . '">' . $b->display_value . '</option>';
        }

        return $option;
    }


    public function studentConvocationSearch(Request $request)
    {
        $batch = $request->input('batch');

        $query = DB::select("select
se.STUDENT_ID,
sh.total_credit total_credit_hours,
sh.credit_hrs credit_hours,
se.CLASS_CODE_ID,
se.STUDENT_ID STUDENT_ID_DISPLAY,
se.STUDENT_NAME,
se.FATHER_NAME,
se.REG_NO,
se.ADMISSION_STATUS,
se.ROLL_NO,
se.STATUS,
se.TABULAR_FLAG,
se.TABULAR_FLAG_SIGN,
se.CONVOCATION_ID,
mcc.CLASS_CODE
from STUDENTS_ENROLLMENT se left outer join std_hrs sh on sh.STUDENT_ID = se.STUDENT_ID, main_class_codes mcc
where se.class_code_id = '$batch' and (convocation_id  not in (9,1,4,2,8,20,21,22,5,6,7) or convocation_id is null)
and se.class_code_id = mcc.class_code_id  and se.status in ('Active','Alumni','Passout')");

        $year = DB::select("select CONVOCATION_YEAR as display_value, CONVOCATION_ID as return_value
  from STUDENT_CONVOCATION
 order by 1");


        $data = '';

        foreach ($query as $key => $row) {
            $data .= '<tr><td>';

            if ($row->tabular_flag == 'N') {
                $data .= '<input type="checkbox" name="convocation[' . $key . '][checked]" class="checkItem">';
            }

            $data .= '</td>
                      <td>' . $row->class_code_id . '<input type="hidden" name="convocation[' . $key . '][class_code_id]" value="' . $row->class_code_id . '"></td>
                      <td>' . $row->student_id . '<input type="hidden" name="convocation[' . $key . '][student_id]" value="' . $row->student_id . '" class="selected_student_id"></td>
                      <td>' . $row->student_name . '</td>
                      <td>' . $row->father_name . '</td>
                      <td>' . $row->reg_no . '<input type="hidden" name="convocation[' . $key . '][reg_no]" value="' . $row->reg_no . '"></td>
                      <td>' . $row->admission_status . '</td>
                      <td>' . $row->roll_no . '</td>
                      <td>' . $row->status . '</td>
                      <td>';

            if ($row->tabular_flag == 'N') {
                $data .= '<select id="tabular_flag" name="convocation[' . $key . '][tabular_flag]" class="form-control custom-select tabular_flag">';

                if ($row->tabular_flag == 'N') {
                    $data .= '<option value="N" selected>No</option>
                          <option value="Y">Yes</option>';
                } else {
                    $data .= '<option value="N">No</option>
                          <option value="Y" selected>Yes</option>';
                }

                $data .= '</select>';
            }


            $data .= '</td>
                      <td>' . $row->class_code . '</td>
                      <td><select id="convocation_id" name="convocation[' . $key . '][convocation_id]" class="form-control custom-select select2 convocation_id" ><option value="">Choose Year</option>';


            foreach ($year as $y) {
                $data .= '<option value="' . $y->return_value . '"';

                if ($y->return_value == $row->convocation_id) {
                    $data .= 'selected';
                }

                $data .= ' type="number">' . str_replace("Convocation-", "", $y->display_value) . '</option>';
            }


            $data .= '</select></td>
                      <td>' . $row->credit_hours . '</td>
                      <td>' . $row->total_credit_hours . '</td>
                      <td>';

            if ($row->tabular_flag_sign == 'N') {
                $data .= '<select id="tabular_flag_sign" name="convocation[' . $key . '][tabular_flag_sign]" class="form-control custom-select tabular_flag_sign">';

                if ($row->tabular_flag_sign == 'N') {
                    $data .= '<option value="N" selected>No</option>
                          <option value="Y">Yes</option>';
                } else {
                    $data .= '<option value="N">No</option>
                          <option value="Y" selected>Yes</option>';
                }

                $data .= '</select>';
            }


            $data .= '</td></tr>';
        }

        return $data;
    }


    public function studentConvocationDataUpdate(Request $request)
    {
        $convocation = $request->record;
        $batch = $request->batch;
        $student_id = $convocation[0]['selected_student_id'];

        /*'main_class_codes.*',
                'deans.FACULTY_ID',*/

        /*$results = DB::table('main_class_codes')
            ->join('deans_tabulation', 'main_class_codes.PROJECT_ID', '=', 'deans_tabulation.PROJECT_ID')
            ->select(
                'deans.EMP_ID'
            )
            ->first();*/

        $getFaculty = DB::select("select faculty_id, project_id from students_enrollment_report where student_id = '$student_id'");
        $faculty_id = $getFaculty[0]->faculty_id;
        $project_id = $getFaculty[0]->project_id;


        $getDean = DB::select("select emp_id as dean from deans_tabulation where faculty_id = '$faculty_id' and project_id = '$project_id' ");
        $dean = $getDean[0]->dean;

        foreach ($convocation as $key => $value) {
            $dt['tabular_flag'] = $value['tabular_flag'] ?? '';
            $dt['convocation_id'] = $value['convocation_id'] ?? '';
            $dt['tabular_flag_sign'] = $value['tabular_flag_sign'] ?? '';

            DB::table('students_enrollment')
                ->where('class_code_id', $batch)
                ->where('student_id', $value['selected_student_id'])
                ->update($dt);

            $post['STUDENT_ID'] = $value['selected_student_id'];
            $post['DEAN_ID'] = $dean;
            $post['CONTROLLER_ID'] = '1003113';
            $post['VC_ID'] = '1003808';
            $post['CREATED_AT'] = date('Y-m-d H:i:s');
            $post['PROGRAM_NAME'] = $value['program_name'];
            $post['BATCH_ID'] = $value['batch'];

            DB::table('tabulation_hierarchy')->insert($post);
        }


        //Notification
        $assign_id = $dean;
        // dd($assign_id);
        if (isset($assign_id)) {
            $id_not = DB::table('ums_event_notification')->max('id') + 1;
            $n_id = DB::table('ums_event_notification')->max('notification_id') + 1;
            $title = 'STUDENT TABULATION APPROVAL PENDING !';
            $description = 'You have received student tabulation for approval, please check it.';
            NotificationHelper::notification($id_not, $n_id, $assign_id, 'medium', $title, $description, Auth::user()->emp_id);
        }
        //Notification


        $query = DB::select("select
se.STUDENT_ID,
sh.total_credit total_credit_hours,
sh.credit_hrs credit_hours,
se.CLASS_CODE_ID,
se.STUDENT_ID STUDENT_ID_DISPLAY,
se.STUDENT_NAME,
se.FATHER_NAME,
se.REG_NO,
se.ADMISSION_STATUS,
se.ROLL_NO,
se.STATUS,
se.TABULAR_FLAG,
se.TABULAR_FLAG_SIGN,
se.CONVOCATION_ID,
mcc.CLASS_CODE
from STUDENTS_ENROLLMENT se left outer join std_hrs sh on sh.STUDENT_ID = se.STUDENT_ID, main_class_codes mcc
where se.class_code_id = '$batch' and (convocation_id  not in (9,1,4,2,8,20,21,22,5,6,7) or convocation_id is null)
and se.class_code_id = mcc.class_code_id  and se.status in ('Active','Alumni','Passout')");

        $year = DB::select("select CONVOCATION_YEAR as display_value, CONVOCATION_ID as return_value
  from STUDENT_CONVOCATION
 order by 1");


        $data = '';

        foreach ($query as $key => $row) {
            $data .= '<tr><td>';

            if ($row->tabular_flag == 'N') {
                $data .= '<input type="checkbox" name="convocation[' . $key . '][checked]" class="checkItem">';
            }

            $data .= '</td>
                      <td>' . $row->class_code_id . '<input type="hidden" name="convocation[' . $key . '][class_code_id]" value="' . $row->class_code_id . '"></td>
                      <td>' . $row->student_id . '<input type="hidden" name="convocation[' . $key . '][student_id]" value="' . $row->student_id . '" class="selected_student_id"></td>
                      <td>' . $row->student_name . '</td>
                      <td>' . $row->father_name . '</td>
                      <td>' . $row->reg_no . '<input type="hidden" name="convocation[' . $key . '][reg_no]" value="' . $row->reg_no . '"></td>
                      <td>' . $row->admission_status . '</td>
                      <td>' . $row->roll_no . '</td>
                      <td>' . $row->status . '</td>
                      <td>';


            if ($row->tabular_flag == 'N') {
                $data .= '<select id="tabular_flag" name="convocation[' . $key . '][tabular_flag]" class="form-control custom-select tabular_flag">';

                if ($row->tabular_flag == 'N') {
                    $data .= '<option value="N" selected>No</option>
                          <option value="Y">Yes</option>';
                } else {
                    $data .= '<option value="N">No</option>
                          <option value="Y" selected>Yes</option>';
                }

                $data .= '</select>';
            }



            $data .= '</td>
                      <td>' . $row->class_code . '</td>
                      <td><select id="convocation_id" name="convocation[' . $key . '][convocation_id]" class="form-control custom-select select2 convocation_id" ><option value="">Choose Year</option>';


            foreach ($year as $y) {
                $data .= '<option value="' . $y->return_value . '"';

                if ($y->return_value == $row->convocation_id) {
                    $data .= 'selected';
                }

                $data .= ' type="number">' . str_replace("Convocation-", "", $y->display_value) . '</option>';
            }


            $data .= '</select></td>
                      <td>' . $row->credit_hours . '</td>
                      <td>' . $row->total_credit_hours . '</td>
                      <td>';


            if ($row->tabular_flag_sign == 'N') {
                $data .= '<select id="tabular_flag_sign" name="convocation[' . $key . '][tabular_flag_sign]" class="form-control custom-select tabular_flag_sign">';

                if ($row->tabular_flag_sign == 'N') {
                    $data .= '<option value="N" selected>No</option>
                          <option value="Y">Yes</option>';
                } else {
                    $data .= '<option value="N">No</option>
                          <option value="Y" selected>Yes</option>';
                }

                $data .= '</select>';
            }


            $data .= '</td>';

            $data .= '</tr>';
        }

        return $data;
    }



    public function approvedTabulationReportPDF(Request $request)
    {

        $input = $request->all();
        //dd($input['batch']);
        $class_code_id = $input['class_code'];
        $convo_year = $input['cyear'];
        $single_std_id = $input['single_std_id'];

        $prg_sht_nam = DB::select("
SELECT TRIM(SUBSTR(PROGRAM_SHORT_NAME, 1, INSTR(PROGRAM_SHORT_NAME, '-') - 1)) as prog_sht_name
FROM PROGRAMS P
WHERE PROGRAM_ID = (
    SELECT PROGRAM_ID
    FROM MAIN_CLASS_CODES
    WHERE CLASS_CODE_ID = '$class_code_id'
)");



        $year = DB::select("select CONVOCATION_YEAR as display_value, CONVOCATION_ID as return_value
  from STUDENT_CONVOCATION where CONVOCATION_ID='$convo_year' ");


        $faculty = DB::select("SELECT FACULTY FROM FACULTIES   WHERE FACULTY_ID =  (SELECT FACULTY_ID FROM PROGRAMS   WHERE PROGRAM_ID =  (SELECT PROGRAM_ID FROM MAIN_CLASS_CODES   WHERE CLASS_CODE_ID =  '$class_code_id'   )   )");
        //dd($faculty[0]->faculty);

        $session = DB::select("SELECT

   'Session - '||STARTSESSION || STARTYEAR ||' - ' ||(case when STATUS = 'I' then STARTSESSION else   END_SESSION end )|| (case when END_SESSION = 'FA' then  ceil(ENDYEAR) else floor(ENDYEAR) end ) || ' ( ' ||  to_char(duration_in_years)  || ' Years Program ) '
       abc
                      FROM tabulation_session_vl
                      WHERE class_code_id = '$class_code_id'");
        //dd($session[0]->abc);

        if ($single_std_id != null) {
            $tabulation = DB::select("select SEMESTER_ID,semester_name,STUDENT_ID, reg_no, student_name,sgpa,marks,written_test,Enrollment,CLASS_CODE,PROJECT_ID,FACULTY_ID,PROGRAM_ID,CLASS_CODE_ID,CONVOCATION_ID , Father_Name  from (
SELECT
a.STUDENT_ID, semester_name,
(select  father_name from students_enrollment where   student_id = a.STUDENT_ID) Father_Name ,
(select  TABULAR_FLAG_SIGN from students_enrollment where   student_id = a.STUDENT_ID)  TABULAR_FLAG_SIGN,
reg_no, student_name, reg_no Enrollment,
         ROUND (SUM (sgpa * credit_hrs) / SUM (credit_hrs), 3) sgpa,
         SUM (a.marks) marks, SUM (written_test) written_test,a.CLASS_CODE,a.PROJECT_ID,a.FACULTY_ID,a.PROGRAM_ID,a.CLASS_CODE_ID,a.CONVOCATION_ID,SEMESTER_ID
    FROM tabular_exam_result_vl a  where    a.TABULAR_FLAG = 'Y' and a.sgpa > 0
GROUP BY semester_name, reg_no, student_name,a.CLASS_CODE,a.PROJECT_ID,a.FACULTY_ID,a.PROGRAM_ID,a.STUDENT_ID,a.CLASS_CODE_ID,a.CONVOCATION_ID,SEMESTER_ID
ORDER BY 1
)
where   (class_code_id = '$class_code_id' or '$class_code_id' is null)
and     (CONVOCATION_ID = '$convo_year')
and (TABULAR_FLAG_SIGN = 'Y')
and student_id = '$single_std_id'
---and semester_id != 0
ORDER BY 1");
        } else {
            $tabulation = DB::select("select SEMESTER_ID,semester_name,STUDENT_ID, reg_no, student_name,sgpa,marks,written_test,Enrollment,CLASS_CODE,PROJECT_ID,FACULTY_ID,PROGRAM_ID,CLASS_CODE_ID,CONVOCATION_ID , Father_Name  from (
SELECT
a.STUDENT_ID, semester_name,
(select  father_name from students_enrollment where   student_id = a.STUDENT_ID) Father_Name ,
(select  TABULAR_FLAG_SIGN from students_enrollment where   student_id = a.STUDENT_ID)  TABULAR_FLAG_SIGN,
reg_no, student_name, reg_no Enrollment,
         ROUND (SUM (sgpa * credit_hrs) / SUM (credit_hrs), 3) sgpa,
         SUM (a.marks) marks, SUM (written_test) written_test,a.CLASS_CODE,a.PROJECT_ID,a.FACULTY_ID,a.PROGRAM_ID,a.CLASS_CODE_ID,a.CONVOCATION_ID,SEMESTER_ID
    FROM tabular_exam_result_vl a  where    a.TABULAR_FLAG = 'Y' and a.sgpa > 0
GROUP BY semester_name, reg_no, student_name,a.CLASS_CODE,a.PROJECT_ID,a.FACULTY_ID,a.PROGRAM_ID,a.STUDENT_ID,a.CLASS_CODE_ID,a.CONVOCATION_ID,SEMESTER_ID
ORDER BY 1
)
where   (class_code_id = '$class_code_id' or '$class_code_id' is null)
and     (CONVOCATION_ID = '$convo_year')
and (TABULAR_FLAG_SIGN = 'Y')
--and student_id = '792-2010'
---and semester_id != 0
ORDER BY 1");
        }

        $reverse_array = array_reverse($tabulation);
        if ($reverse_array == null) {

            exit;
        }

        $total_no_semesters = $reverse_array[0]->semester_id;

        $roman_semesters = [
            1 => 'I',
            2 => 'II',
            3 => 'III',
            4 => 'IV',
            5 => 'V',
            6 => 'VI',
            7 => 'VII',
            8 => 'VIII',
            9 => 'IX',
            10 => 'X'
        ];


        $html = '<table border="1" cellspacing="0" cellpadding="5" style="font-size: 9px;">';
        $html .= '<thead>
    <tr>
        <th rowspan="3" style="background-color: #ccc;">S.No</th>
        <th rowspan="3" style="background-color: #ccc;">Date</th>
        <th rowspan="3" style="background-color: #ccc;">Enroll No</th>
        <th rowspan="3" style="background-color: #ccc;">Stud.ID</th>
        <th rowspan="3" style="background-color: #ccc; width: 50px;">Name</th>
        <th rowspan="3" style="background-color: #ccc; width: 50px;">Father Name</th>';


        for ($i = 1; $i <= $total_no_semesters; $i++) {
            $html .= '<th colspan="2">' . $roman_semesters[$i] . ' Semester</th>
        <th rowspan="3" style="background-color: #ccc;">S<br>
G<br>
P<br>
A</th>';
        }


        $html .= '<th rowspan="3">Total Marks</th>
        <th rowspan="3" style="background-color: #ccc;">C<br>G<br>P<br>A</th>
    </tr><tr>';

        for ($i = 1; $i <= $total_no_semesters; $i++) {
            $html .= '<th colspan="2">Obt. Marks</th>';
        }

        $html .= '</tr><tr>';

        for ($i = 1; $i <= $total_no_semesters; $i++) {
            $html .= '<th colspan="2">Tot. Marks</th>';
        }

        $html .= '</tr>
  </thead>';

        /*$record[$row->student_id][] = [
            'semester_id' => $row->semester_id,
            'semester_name' => $row->semester_name,
            'reg_no' => $row->reg_no,
            'student_name' => $row->student_name,
            'sgpa' => $row->sgpa,
            'marks' => $row->marks,
            'written_test' => $row->written_test,
            'enrollment' => $row->enrollment,
            'class_code' => $row->class_code,
            'project_id' => $row->project_id,
            'faculty_id' => $row->faculty_id,
            'program_id' => $row->program_id,
            'class_code_id' => $row->class_code_id,
            'convocation_id' => $row->convocation_id,
            'father_name' => $row->father_name
        ];*/

        $html .= '<tbody>';

        $sno = 1; // Serial number initialization


        $record = [];

        // Loop through each row in the $tabulation result
        foreach ($tabulation as $row) {
            // Initialize the array for the student if not already done
            if (!isset($record[$row->student_id])) {
                $record[$row->student_id] = [];
            }

            // Add the current row to the respective student_id's array
            $record[$row->student_id][] = [
                'semester_id' => $row->semester_id,
                'semester_name' => $row->semester_name,
                'reg_no' => $row->reg_no,
                'student_name' => $row->student_name,
                'sgpa' => $row->sgpa,
                'marks' => $row->marks,
                'written_test' => $row->written_test,
                'enrollment' => $row->enrollment,
                'father_name' => $row->father_name
            ];
        }

        // You can now access the student records grouped by their student_id
        //dd($record);

        // Loop through each student
        foreach ($record as $student_id => $semesters) {
            // Initialize variables to store semester data
            $marks = [];
            $obt_marks = 0;
            $gpa = [];
            $total_marks = [];
            $total_mark = 0;
            $total_gpa = 0;
            $total_credit_hours = 0;



            // Collect semester-wise data
            for ($i = 1; $i <= $total_no_semesters; $i++) {

                $marks[$i] = 0;  // Default to 0 if no data for the semester
                $gpa[$i] = 0;    // Default GPA to 0
                $total_marks[$i] = 0;

                foreach ($semesters as $semester) {
                    if ($semester['semester_name'] == $roman_semesters[$i] . " Semester") {
                        $marks[$i] = $semester['marks'];
                        $gpa[$i] = $semester['sgpa'];
                        $total_marks[$i] = $semester['written_test'];
                        $total_mark += $semester['written_test'];
                        $obt_marks += $semester['marks'];
                        $total_gpa += $semester['sgpa'];
                        $total_credit_hours++;
                    }
                }
            }

            // Calculate CGPA
            //$cgpa = ($total_credit_hours > 0) ? round($total_gpa / $total_credit_hours, 2) : 0;
            $cgpa = DB::table('cgpa_students_excluding_f')->select('cgpa')->where('student_id', $student_id)->first();

            $getFinalDate = DB::table('tabulation_hierarchy')
                ->select('vc_approval_date')
                ->where('student_id', $student_id)
                ->where('final_status', 'Y')
                ->first();

            if (isset($getFinalDate)) {
                $finalDate = date('d-M-y', strtotime($getFinalDate->vc_approval_date));
            } else {
                $finalDate = '';
            }

            // Add a row for each student
            $html .= '<tr>
        <td rowspan="2" style="text-align: center;">' . $sno++ . '</td>
        <td rowspan="2" style="text-align: center;">' . $finalDate . '</td>
        <td rowspan="2">' . $semesters[0]['enrollment'] . '</td>
        <td rowspan="2">' . $student_id . '</td>
        <td rowspan="2">' . $semesters[0]['student_name'] . '</td>
        <td rowspan="2">' . $semesters[0]['father_name'] . '</td>';

            // Add semester-wise marks and GPA
            for ($i = 1; $i <= $total_no_semesters; $i++) {
                $html .= '<td colspan="2" style="text-align: center;">' . $marks[$i] . '</td><td rowspan="2">' . $gpa[$i] . '</td>';
            }

            $html .= '<td style="text-align: center;">' . $obt_marks . '</td>
        <td rowspan="2">' . $cgpa->cgpa . '</td></tr><tr>';
            // Add total marks and CGPA
            for ($i = 1; $i <= $total_no_semesters; $i++) {
                $html .= '<td colspan="2" style="text-align: center;">' . $total_marks[$i] . '</td>';
            }

            $html .= '<td style="text-align: center;">' . $total_mark . '</td></tr>';
        }

        $html .= '</tbody></table>';

        // Output the generated HTML table

        /*echo $html;
        exit;*/

        $data = [
            'pcv' => $html,
            'year' => $year,
            'prg_sht_nam' => $prg_sht_nam,
            'faculty' => $faculty,
            'session' => $session
        ];


        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.student_convocation.approved_tabulation_report', $data)->setPaper('legal', 'landscape');

        return $pdf->stream('approved_tabulation_report.pdf');


        //        } else {
        //
        //            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.not_found')->setPaper('a4', 'landscape');
        // return $pdf->stream('tabulation_report.pdf');
        //            return $pdf->stream('attendance.pdf');
        //
        //        }


    }
    public function pendingTabulationReportPDF(Request $request)
    {

        $input = $request->all();
        // dd($request->all());
        //dd($input['batch']);
        $class_code_id = $input['class_code'];
        $convo_year = $input['cyear'];
        $single_std_id = $input['single_std_id'];

        $prg_sht_nam = DB::select("
SELECT TRIM(SUBSTR(PROGRAM_SHORT_NAME, 1, INSTR(PROGRAM_SHORT_NAME, '-') - 1)) as prog_sht_name
FROM PROGRAMS P
WHERE PROGRAM_ID = (
    SELECT PROGRAM_ID
    FROM MAIN_CLASS_CODES
    WHERE CLASS_CODE_ID = '$class_code_id'
)");



        $year = DB::select("select CONVOCATION_YEAR as display_value, CONVOCATION_ID as return_value
  from STUDENT_CONVOCATION where CONVOCATION_ID='$convo_year' ");


        $faculty = DB::select("SELECT FACULTY FROM FACULTIES   WHERE FACULTY_ID =  (SELECT FACULTY_ID FROM PROGRAMS   WHERE PROGRAM_ID =  (SELECT PROGRAM_ID FROM MAIN_CLASS_CODES   WHERE CLASS_CODE_ID =  '$class_code_id'   )   )");
        //dd($faculty[0]->faculty);

        $session = DB::select("SELECT

   'Session - '||STARTSESSION || STARTYEAR ||' - ' ||(case when STATUS = 'I' then STARTSESSION else   END_SESSION end )|| (case when END_SESSION = 'FA' then  ceil(ENDYEAR) else floor(ENDYEAR) end ) || ' ( ' ||  to_char(duration_in_years)  || ' Years Program ) '
       abc
                      FROM tabulation_session_vl
                      WHERE class_code_id = '$class_code_id'");
        //dd($session[0]->abc);

        if ($single_std_id != null) {
            $tabulation = DB::select("select SEMESTER_ID,semester_name,STUDENT_ID, reg_no, student_name,sgpa,marks,written_test,Enrollment,CLASS_CODE,PROJECT_ID,FACULTY_ID,PROGRAM_ID,CLASS_CODE_ID,CONVOCATION_ID , Father_Name  from (
SELECT
a.STUDENT_ID, semester_name,
(select  father_name from students_enrollment where   student_id = a.STUDENT_ID) Father_Name ,
(select  TABULAR_FLAG_SIGN from students_enrollment where   student_id = a.STUDENT_ID)  TABULAR_FLAG_SIGN,
reg_no, student_name, reg_no Enrollment,
         ROUND (SUM (sgpa * credit_hrs) / SUM (credit_hrs), 3) sgpa,
         SUM (a.marks) marks, SUM (written_test) written_test,a.CLASS_CODE,a.PROJECT_ID,a.FACULTY_ID,a.PROGRAM_ID,a.CLASS_CODE_ID,a.CONVOCATION_ID,SEMESTER_ID
    FROM tabular_exam_result_vl a  where    a.TABULAR_FLAG = 'N' and a.sgpa > 0
GROUP BY semester_name, reg_no, student_name,a.CLASS_CODE,a.PROJECT_ID,a.FACULTY_ID,a.PROGRAM_ID,a.STUDENT_ID,a.CLASS_CODE_ID,a.CONVOCATION_ID,SEMESTER_ID
ORDER BY 1
)
where   (class_code_id = '$class_code_id' or '$class_code_id' is null)
and     (CONVOCATION_ID = '$convo_year')
and (TABULAR_FLAG_SIGN = 'N')
and student_id = '$single_std_id'
---and semester_id != 0
ORDER BY 1");
        } else {
            $tabulation = DB::select("select SEMESTER_ID,semester_name,STUDENT_ID, reg_no, student_name,sgpa,marks,written_test,Enrollment,CLASS_CODE,PROJECT_ID,FACULTY_ID,PROGRAM_ID,CLASS_CODE_ID,CONVOCATION_ID , Father_Name  from (
SELECT
a.STUDENT_ID, semester_name,
(select  father_name from students_enrollment where   student_id = a.STUDENT_ID) Father_Name ,
(select  TABULAR_FLAG_SIGN from students_enrollment where   student_id = a.STUDENT_ID)  TABULAR_FLAG_SIGN,
reg_no, student_name, reg_no Enrollment,
         ROUND (SUM (sgpa * credit_hrs) / SUM (credit_hrs), 3) sgpa,
         SUM (a.marks) marks, SUM (written_test) written_test,a.CLASS_CODE,a.PROJECT_ID,a.FACULTY_ID,a.PROGRAM_ID,a.CLASS_CODE_ID,a.CONVOCATION_ID,SEMESTER_ID
    FROM tabular_exam_result_vl a  where    a.TABULAR_FLAG = 'N' and a.sgpa > 0
GROUP BY semester_name, reg_no, student_name,a.CLASS_CODE,a.PROJECT_ID,a.FACULTY_ID,a.PROGRAM_ID,a.STUDENT_ID,a.CLASS_CODE_ID,a.CONVOCATION_ID,SEMESTER_ID
ORDER BY 1
)
where   (class_code_id = '$class_code_id' or '$class_code_id' is null)
and     (CONVOCATION_ID = '$convo_year')
and (TABULAR_FLAG_SIGN = 'N')
--and student_id = '792-2010'
---and semester_id != 0
ORDER BY 1");
        }
        // dd($tabulation);
        $reverse_array = array_reverse($tabulation);
        if ($reverse_array == null) {

            exit;
        }

        $total_no_semesters = $reverse_array[0]->semester_id;

        $roman_semesters = [
            1 => 'I',
            2 => 'II',
            3 => 'III',
            4 => 'IV',
            5 => 'V',
            6 => 'VI',
            7 => 'VII',
            8 => 'VIII',
            9 => 'IX',
            10 => 'X'
        ];


        $html = '<table border="1" cellspacing="0" cellpadding="5" style="font-size: 9px;">';
        $html .= '<thead>
    <tr>
        <th rowspan="3" style="background-color: #ccc;">S.No</th>
        <th rowspan="3" style="background-color: #ccc;">Enroll No</th>
        <th rowspan="3" style="background-color: #ccc;">Stud.ID</th>
        <th rowspan="3" style="background-color: #ccc; width: 50px;">Name</th>
        <th rowspan="3" style="background-color: #ccc; width: 50px;">Father Name</th>';


        for ($i = 1; $i <= $total_no_semesters; $i++) {
            $html .= '<th colspan="2">' . $roman_semesters[$i] . ' Semester</th>
        <th rowspan="3" style="background-color: #ccc;">S<br>
G<br>
P<br>
A</th>';
        }


        $html .= '<th rowspan="3">Total Marks</th>
        <th rowspan="3" style="background-color: #ccc;">C<br>G<br>P<br>A</th>
    </tr><tr>';

        for ($i = 1; $i <= $total_no_semesters; $i++) {
            $html .= '<th colspan="2">Obt. Marks</th>';
        }

        $html .= '</tr><tr>';

        for ($i = 1; $i <= $total_no_semesters; $i++) {
            $html .= '<th colspan="2">Tot. Marks</th>';
        }

        $html .= '</tr>
  </thead>';

        /*$record[$row->student_id][] = [
            'semester_id' => $row->semester_id,
            'semester_name' => $row->semester_name,
            'reg_no' => $row->reg_no,
            'student_name' => $row->student_name,
            'sgpa' => $row->sgpa,
            'marks' => $row->marks,
            'written_test' => $row->written_test,
            'enrollment' => $row->enrollment,
            'class_code' => $row->class_code,
            'project_id' => $row->project_id,
            'faculty_id' => $row->faculty_id,
            'program_id' => $row->program_id,
            'class_code_id' => $row->class_code_id,
            'convocation_id' => $row->convocation_id,
            'father_name' => $row->father_name
        ];*/

        $html .= '<tbody>';

        $sno = 1; // Serial number initialization


        $record = [];

        // Loop through each row in the $tabulation result
        foreach ($tabulation as $row) {
            // Initialize the array for the student if not already done
            if (!isset($record[$row->student_id])) {
                $record[$row->student_id] = [];
            }

            // Add the current row to the respective student_id's array
            $record[$row->student_id][] = [
                'semester_id' => $row->semester_id,
                'semester_name' => $row->semester_name,
                'reg_no' => $row->reg_no,
                'student_name' => $row->student_name,
                'sgpa' => $row->sgpa,
                'marks' => $row->marks,
                'written_test' => $row->written_test,
                'enrollment' => $row->enrollment,
                'father_name' => $row->father_name
            ];
        }

        // You can now access the student records grouped by their student_id
        //dd($record);

        // Loop through each student
        foreach ($record as $student_id => $semesters) {
            // Initialize variables to store semester data
            $marks = [];
            $obt_marks = 0;
            $gpa = [];
            $total_marks = [];
            $total_mark = 0;
            $total_gpa = 0;
            $total_credit_hours = 0;



            // Collect semester-wise data
            for ($i = 1; $i <= $total_no_semesters; $i++) {

                $marks[$i] = 0;  // Default to 0 if no data for the semester
                $gpa[$i] = 0;    // Default GPA to 0
                $total_marks[$i] = 0;

                foreach ($semesters as $semester) {
                    if ($semester['semester_name'] == $roman_semesters[$i] . " Semester") {
                        $marks[$i] = $semester['marks'];
                        $gpa[$i] = $semester['sgpa'];
                        $total_marks[$i] = $semester['written_test'];
                        $total_mark += $semester['written_test'];
                        $obt_marks += $semester['marks'];
                        $total_gpa += $semester['sgpa'];
                        $total_credit_hours++;
                    }
                }
            }

            // Calculate CGPA
            //$cgpa = ($total_credit_hours > 0) ? round($total_gpa / $total_credit_hours, 2) : 0;
            $cgpa = DB::table('cgpa_students_excluding_f')->select('cgpa')->where('student_id', $student_id)->first();

            // $getFinalDate = DB::table('tabulation_hierarchy')
            //                 ->select('vc_approval_date')
            //                 ->where('student_id', $student_id)
            //                 ->where('final_status', 'Y')
            //                 ->first();

            // if(isset($getFinalDate)){
            //     $finalDate = date('d-M-y',strtotime($getFinalDate->vc_approval_date));
            // } else {
            //     $finalDate = '';
            // }

            // Add a row for each student
            $html .= '<tr>
        <td rowspan="2" style="text-align: center;">' . $sno++ . '</td>
        <td rowspan="2">' . $semesters[0]['enrollment'] . '</td>
        <td rowspan="2">' . $student_id . '</td>
        <td rowspan="2">' . $semesters[0]['student_name'] . '</td>
        <td rowspan="2">' . $semesters[0]['father_name'] . '</td>';

            // Add semester-wise marks and GPA
            for ($i = 1; $i <= $total_no_semesters; $i++) {
                $html .= '<td colspan="2" style="text-align: center;">' . $marks[$i] . '</td><td rowspan="2">' . $gpa[$i] . '</td>';
            }

            $html .= '<td style="text-align: center;">' . $obt_marks . '</td>
        <td rowspan="2">' . $cgpa->cgpa . '</td></tr><tr>';
            // Add total marks and CGPA
            for ($i = 1; $i <= $total_no_semesters; $i++) {
                $html .= '<td colspan="2" style="text-align: center;">' . $total_marks[$i] . '</td>';
            }

            $html .= '<td style="text-align: center;">' . $total_mark . '</td></tr>';
        }

        $html .= '</tbody></table>';

        // Output the generated HTML table

        /*echo $html;
        exit;*/

        $data = [
            'pcv' => $html,
            'year' => $year,
            'prg_sht_nam' => $prg_sht_nam,
            'faculty' => $faculty,
            'session' => $session
        ];


        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.student_convocation.pending_tabulation_report', $data)->setPaper('legal', 'landscape');

        return $pdf->stream('pending_tabulation_report.pdf');


        //        } else {
        //
        //            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.not_found')->setPaper('a4', 'landscape');
        // return $pdf->stream('tabulation_report.pdf');
        //            return $pdf->stream('attendance.pdf');
        //
        //        }


    }
    public function studentConvocationApproval(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $program = DB::table('PROGRAMS as p')
            ->join('faculties as f', 'f.faculty_id', '=', 'p.faculty_id')
            ->select('p.program_id', 'p.program_name')
            ->whereIn('p.faculty_id', function ($query) use ($emp_id) {
                $query->select('faculty_id')
                    ->from(DB::raw("table(populate_faculties('$emp_id'))"));
            })
            ->get();

        $data = DB::select("
    SELECT th.*,
           p.PROGRAM_NAME AS program_name,
           p.PROGRAM_ID AS program_id,
           mcc.class_code AS class_code
    FROM tabulation_hierarchy th
    LEFT JOIN PROGRAMS p ON p.PROGRAM_ID = th.program_name
    LEFT JOIN MAIN_CLASS_CODES mcc ON mcc.class_code_id = th.batch_id
    WHERE th.final_status = 'N' and
p.faculty_id IN (
    SELECT faculty_id
    FROM populate_faculties('$emp_id'))
");

        return view('examination.student_convocation.student_convocation_approval')->with(['program' => $program, 'data' => $data]);
    }


    public function individualStudentConvocation(Request $request)
    {

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;


        return view('examination.student_convocation.individual_student_convocation');
    }



    public function studentConvocationApprovalSearch(Request $request)
    {
        $batch = $request->input('batch');

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $year = DB::table('student_convocation')->select('convocation_id')->orderByDesc('creation_date')->first();
        $convo_year = $year->convocation_id;


        /*$tabulation=DB::select("select SEMESTER_ID,semester_name,STUDENT_ID, reg_no, student_name,sgpa,marks,written_test,Enrollment,CLASS_CODE,PROJECT_ID,FACULTY_ID,PROGRAM_ID,CLASS_CODE_ID,CONVOCATION_ID , Father_Name  from (
SELECT
a.STUDENT_ID, semester_name,
(select  father_name from students_enrollment where   student_id = a.STUDENT_ID) Father_Name ,
(select  TABULAR_FLAG_SIGN from students_enrollment where   student_id = a.STUDENT_ID)  TABULAR_FLAG_SIGN,
reg_no, student_name, reg_no Enrollment,
         ROUND (SUM (sgpa * credit_hrs) / SUM (credit_hrs), 3) sgpa,
         SUM (a.marks) marks, SUM (written_test) written_test,a.CLASS_CODE,a.PROJECT_ID,a.FACULTY_ID,a.PROGRAM_ID,a.CLASS_CODE_ID,a.CONVOCATION_ID,SEMESTER_ID
    FROM tabular_exam_result_vl a  where    a.TABULAR_FLAG = 'Y' and a.sgpa > 0
GROUP BY semester_name, reg_no, student_name,a.CLASS_CODE,a.PROJECT_ID,a.FACULTY_ID,a.PROGRAM_ID,a.STUDENT_ID,a.CLASS_CODE_ID,a.CONVOCATION_ID,SEMESTER_ID
ORDER BY 1
)
where   (class_code_id = '$batch' or '$batch' is null)
and     (CONVOCATION_ID = '27')
and (TABULAR_FLAG_SIGN = 'Y')
--and student_id = '792-2010'
---and semester_id != 0
ORDER BY 1");*/


        $tabulation = DB::select("SELECT
  tabulation.SEMESTER_ID,
  tabulation.semester_name,
  tabulation.STUDENT_ID,
  tabulation.reg_no,
  tabulation.student_name,
  tabulation.sgpa,
  tabulation.marks,
  tabulation.written_test,
  tabulation.Enrollment,
  tabulation.CLASS_CODE,
  tabulation.PROJECT_ID,
  tabulation.FACULTY_ID,
  tabulation.PROGRAM_ID,
  tabulation.CLASS_CODE_ID,
  tabulation.CONVOCATION_ID,
  tabulation.Father_Name,
  approval.DEAN_ID,
  approval.DEAN_APPROVED_DATE,
  approval.DEAN_STATUS,
  approval.CONTROLLER_ID,
  approval.CONTROLLER_STATUS,
  approval.CONTROLLER_APPROVED_DATE,
  approval.VC_ID,
  approval.VC_STATUS,
  approval.VC_APPROVAL_DATE,
  approval.final_status
FROM (
  SELECT
    a.STUDENT_ID,
    a.semester_name,
    (SELECT father_name FROM students_enrollment WHERE student_id = a.STUDENT_ID) AS Father_Name,
    (SELECT TABULAR_FLAG_SIGN FROM students_enrollment WHERE student_id = a.STUDENT_ID) AS TABULAR_FLAG_SIGN,
    a.reg_no,
    a.student_name,
    a.reg_no AS Enrollment,
    ROUND(SUM(a.sgpa * a.credit_hrs) / SUM(a.credit_hrs), 3) AS sgpa,
    SUM(a.marks) AS marks,
    SUM(a.written_test) AS written_test,
    a.CLASS_CODE,
    a.PROJECT_ID,
    a.FACULTY_ID,
    a.PROGRAM_ID,
    a.CLASS_CODE_ID,
    a.CONVOCATION_ID,
    a.SEMESTER_ID
  FROM tabular_exam_result_vl a
  WHERE a.TABULAR_FLAG = 'Y'
    AND a.sgpa > 0
  GROUP BY a.semester_name, a.reg_no, a.student_name, a.CLASS_CODE, a.PROJECT_ID, a.FACULTY_ID, a.PROGRAM_ID, a.STUDENT_ID, a.CLASS_CODE_ID, a.CONVOCATION_ID, a.SEMESTER_ID
) tabulation
LEFT JOIN tabulation_hierarchy approval ON tabulation.STUDENT_ID = approval.STUDENT_ID
WHERE
--tabulation.student_id = '792-2010'
    (tabulation.CLASS_CODE_ID = '$batch' or '$batch' IS NULL)
  AND tabulation.CONVOCATION_ID = '$convo_year'
  AND tabulation.TABULAR_FLAG_SIGN = 'Y'
  --AND approval.final_status = 'N'
ORDER BY tabulation.SEMESTER_ID");

        //dd($tabulation);

        $reverse_array = array_reverse($tabulation);
        if ($reverse_array == null) {
            exit;
        }

        $total_no_semesters = $reverse_array[0]->semester_id;

        $roman_semesters = [
            1 => 'I',
            2 => 'II',
            3 => 'III',
            4 => 'IV',
            5 => 'V',
            6 => 'VI',
            7 => 'VII',
            8 => 'VIII',
            9 => 'IX',
            10 => 'X'
        ];


        $html = '<table border="1" cellspacing="0" cellpadding="5" width="100%" style="font-size: 9px;">';
        $html .= '<thead>
    <tr>
        <th rowspan="3" style="background-color: #ccc;">S.No</th>
        <th rowspan="3" style="background-color: #ccc;">Enroll No</th>
        <th rowspan="3" style="background-color: #ccc;">Stud.ID</th>
        <th rowspan="3" style="background-color: #ccc;">Name</th>
        <th rowspan="3" style="background-color: #ccc;">Father Name</th>';


        for ($i = 1; $i <= $total_no_semesters; $i++) {
            $html .= '<th colspan="2">' . $roman_semesters[$i] . ' Semester</th>
        <th rowspan="3" style="background-color: #ccc;">S<br>
G<br>
P<br>
A</th>';
        }


        $html .= '<th rowspan="3">Total Marks</th>
        <th rowspan="3" style="background-color: #ccc;">C<br>G<br>P<br>A</th>
        <th rowspan="3">Action</th>
    </tr><tr>';

        for ($i = 1; $i <= $total_no_semesters; $i++) {
            $html .= '<th colspan="2">Obt. Marks</th>';
        }

        $html .= '</tr><tr>';

        for ($i = 1; $i <= $total_no_semesters; $i++) {
            $html .= '<th colspan="2">Tot. Marks</th>';
        }

        $html .= '</tr>
  </thead>';

        $html .= '<tbody>';

        $sno = 1; // Serial number initialization


        $record = [];

        // Loop through each row in the $tabulation result
        foreach ($tabulation as $row) {

            // Initialize the array for the student if not already done
            if (!isset($record[$row->student_id])) {
                $record[$row->student_id] = [];
            }

            // Add the current row to the respective student_id's array
            $record[$row->student_id][] = [
                'semester_id' => $row->semester_id,
                'semester_name' => $row->semester_name,
                'reg_no' => $row->reg_no,
                'student_name' => $row->student_name,
                'sgpa' => $row->sgpa,
                'marks' => $row->marks,
                'written_test' => $row->written_test,
                'enrollment' => $row->enrollment,
                'father_name' => $row->father_name
            ];
        }

        // You can now access the student records grouped by their student_id
        //dd($record);

        // Loop through each student
        foreach ($record as $student_id => $semesters) {
            // Initialize variables to store semester data
            $marks = [];
            $obt_marks = 0;
            $gpa = [];
            $total_marks = [];
            $total_mark = 0;
            $total_gpa = 0;
            $total_credit_hours = 0;



            // Collect semester-wise data
            for ($i = 1; $i <= $total_no_semesters; $i++) {

                $marks[$i] = 0;  // Default to 0 if no data for the semester
                $gpa[$i] = 0;    // Default GPA to 0
                $total_marks[$i] = 0;

                foreach ($semesters as $semester) {
                    if ($semester['semester_name'] == $roman_semesters[$i] . " Semester") {
                        $marks[$i] = $semester['marks'];
                        $gpa[$i] = $semester['sgpa'];
                        $total_marks[$i] = $semester['written_test'];
                        $total_mark += $semester['written_test'];
                        $obt_marks += $semester['marks'];
                        $total_gpa += $semester['sgpa'];
                        $total_credit_hours++;
                    }
                }
            }

            // Calculate CGPA
            //$cgpa = ($total_credit_hours > 0) ? round($total_gpa / $total_credit_hours, 2) : 0;
            $cgpa = DB::table('cgpa_students_excluding_f')->select('cgpa')->where('student_id', $student_id)->first();

            // Add a row for each student
            $html .= '<tr>
        <td rowspan="2" style="text-align: center;">' . $sno++ . '</td>
        <td rowspan="2">' . $semesters[0]['enrollment'] . '</td>
        <td rowspan="2">' . $student_id . '</td>
        <td rowspan="2">' . $semesters[0]['student_name'] . '</td>
        <td rowspan="2">' . $semesters[0]['father_name'] . '</td>';

            // Add semester-wise marks and GPA
            for ($i = 1; $i <= $total_no_semesters; $i++) {
                $html .= '<td colspan="2" style="text-align: center;">' . $marks[$i] . '</td><td rowspan="2">' . $gpa[$i] . '</td>';
            }

            $html .= '<td style="text-align: center;">' . $obt_marks . '</td>
        <td rowspan="2">' . $cgpa->cgpa . '</td>
        <td rowspan="2">';

            $approvalCheck = DB::table('tabulation_hierarchy')->where('student_id', $student_id)->first();

            if ($approvalCheck->dean_status == 'Pending' && $approvalCheck->dean_id == $emp_id) {
                $html .= '<button class="btn btn-success btn-sm" onclick="tabulationApprovalDean(this);"><i class="fa fa-check"></i></button>
                          <button class="btn btn-danger btn-sm" onclick="tabulationRejectDean(this);"><i class="fa fa-times"></i></button>';
            } elseif ($approvalCheck->controller_status == 'Pending' && $approvalCheck->controller_id == $emp_id) {
                $html .= '<button class="btn btn-success btn-sm" onclick="tabulationApprovalController(this);"><i class="fa fa-check"></i></button>
                          <button class="btn btn-danger btn-sm"  onclick="tabulationRejectController(this);"><i class="fa fa-times"></i></button>';
            } elseif ($approvalCheck->vc_status == 'Pending' && $approvalCheck->vc_id == $emp_id) {
                $html .= '<button class="btn btn-success btn-sm" onclick="tabulationApprovalVc(this);"><i class="fa fa-check"></i></button>
                         <button class="btn btn-danger btn-sm"  onclick="tabulationRejectVc(this);"><i class="fa fa-times"></i></button>';
            }

            $html .= '</td>
        </tr><tr>';
            // Add total marks and CGPA
            for ($i = 1; $i <= $total_no_semesters; $i++) {
                $html .= '<td colspan="2" style="text-align: center;">' . $total_marks[$i] . '</td>';
            }

            $html .= '<td style="text-align: center;">' . $total_mark . '</td></tr>';
        }

        $html .= '</tbody></table>';

        return $html;
    }



    public function individualStudentConvocationSearch(Request $request)
    {
        $student_id = $request->input('student_id');


        $tabulation = DB::select("SELECT
  tabulation.SEMESTER_ID,
  tabulation.semester_name,
  tabulation.STUDENT_ID,
  tabulation.reg_no,
  tabulation.student_name,
  tabulation.sgpa,
  tabulation.marks,
  tabulation.written_test,
  tabulation.Enrollment,
  tabulation.CLASS_CODE,
  tabulation.PROJECT_ID,
  tabulation.FACULTY_ID,
  tabulation.PROGRAM_ID,
  tabulation.CLASS_CODE_ID,
  tabulation.CONVOCATION_ID,
  tabulation.Father_Name,
  approval.DEAN_ID,
  approval.DEAN_APPROVED_DATE,
  approval.DEAN_STATUS,
  approval.CONTROLLER_ID,
  approval.CONTROLLER_STATUS,
  approval.CONTROLLER_APPROVED_DATE,
  approval.VC_ID,
  approval.VC_STATUS,
  approval.VC_APPROVAL_DATE,
  approval.final_status
FROM (
  SELECT
    a.STUDENT_ID,
    a.semester_name,
    (SELECT father_name FROM students_enrollment WHERE student_id = a.STUDENT_ID) AS Father_Name,
    (SELECT TABULAR_FLAG_SIGN FROM students_enrollment WHERE student_id = a.STUDENT_ID) AS TABULAR_FLAG_SIGN,
    a.reg_no,
    a.student_name,
    a.reg_no AS Enrollment,
    ROUND(SUM(a.sgpa * a.credit_hrs) / SUM(a.credit_hrs), 3) AS sgpa,
    SUM(a.marks) AS marks,
    SUM(a.written_test) AS written_test,
    a.CLASS_CODE,
    a.PROJECT_ID,
    a.FACULTY_ID,
    a.PROGRAM_ID,
    a.CLASS_CODE_ID,
    a.CONVOCATION_ID,
    a.SEMESTER_ID
  FROM tabular_exam_result_vl a
  WHERE a.TABULAR_FLAG = 'Y'
    AND a.sgpa > 0
  GROUP BY a.semester_name, a.reg_no, a.student_name, a.CLASS_CODE, a.PROJECT_ID, a.FACULTY_ID, a.PROGRAM_ID, a.STUDENT_ID, a.CLASS_CODE_ID, a.CONVOCATION_ID, a.SEMESTER_ID
) tabulation
LEFT JOIN tabulation_hierarchy approval ON tabulation.STUDENT_ID = approval.STUDENT_ID
WHERE
tabulation.student_id = '$student_id'
ORDER BY tabulation.SEMESTER_ID");

        //dd($tabulation);

        $reverse_array = array_reverse($tabulation);
        if ($reverse_array == null) {
            exit;
        }

        $total_no_semesters = $reverse_array[0]->semester_id;

        $roman_semesters = [
            1 => 'I',
            2 => 'II',
            3 => 'III',
            4 => 'IV',
            5 => 'V',
            6 => 'VI',
            7 => 'VII',
            8 => 'VIII',
            9 => 'IX',
            10 => 'X'
        ];


        $html = '<table border="1" cellspacing="0" cellpadding="5" width="100%" style="font-size: 9px;">';
        $html .= '<thead>
    <tr>
        <th rowspan="3" style="background-color: #ccc;">S.No</th>
        <th rowspan="3" style="background-color: #ccc;">Enroll No</th>
        <th rowspan="3" style="background-color: #ccc;">Stud.ID</th>
        <th rowspan="3" style="background-color: #ccc;">Name</th>
        <th rowspan="3" style="background-color: #ccc;">Father Name</th>';


        for ($i = 1; $i <= $total_no_semesters; $i++) {
            $html .= '<th colspan="2">' . $roman_semesters[$i] . ' Semester</th>
        <th rowspan="3" style="background-color: #ccc;">S<br>
G<br>
P<br>
A</th>';
        }


        $html .= '<th rowspan="3">Total Marks</th>
        <th rowspan="3" style="background-color: #ccc;">C<br>G<br>P<br>A</th>
    </tr><tr>';

        for ($i = 1; $i <= $total_no_semesters; $i++) {
            $html .= '<th colspan="2">Obt. Marks</th>';
        }

        $html .= '</tr><tr>';

        for ($i = 1; $i <= $total_no_semesters; $i++) {
            $html .= '<th colspan="2">Tot. Marks</th>';
        }

        $html .= '</tr>
  </thead>';

        $html .= '<tbody>';

        $sno = 1; // Serial number initialization


        $record = [];

        // Loop through each row in the $tabulation result
        foreach ($tabulation as $row) {

            // Initialize the array for the student if not already done
            if (!isset($record[$row->student_id])) {
                $record[$row->student_id] = [];
            }

            // Add the current row to the respective student_id's array
            $record[$row->student_id][] = [
                'semester_id' => $row->semester_id,
                'semester_name' => $row->semester_name,
                'reg_no' => $row->reg_no,
                'student_name' => $row->student_name,
                'sgpa' => $row->sgpa,
                'marks' => $row->marks,
                'written_test' => $row->written_test,
                'enrollment' => $row->enrollment,
                'father_name' => $row->father_name
            ];
        }

        // You can now access the student records grouped by their student_id
        //dd($record);

        // Loop through each student
        foreach ($record as $student_id => $semesters) {
            // Initialize variables to store semester data
            $marks = [];
            $obt_marks = 0;
            $gpa = [];
            $total_marks = [];
            $total_mark = 0;
            $total_gpa = 0;
            $total_credit_hours = 0;



            // Collect semester-wise data
            for ($i = 1; $i <= $total_no_semesters; $i++) {

                $marks[$i] = 0;  // Default to 0 if no data for the semester
                $gpa[$i] = 0;    // Default GPA to 0
                $total_marks[$i] = 0;

                foreach ($semesters as $semester) {
                    if ($semester['semester_name'] == $roman_semesters[$i] . " Semester") {
                        $marks[$i] = $semester['marks'];
                        $gpa[$i] = $semester['sgpa'];
                        $total_marks[$i] = $semester['written_test'];
                        $total_mark += $semester['written_test'];
                        $obt_marks += $semester['marks'];
                        $total_gpa += $semester['sgpa'];
                        $total_credit_hours++;
                    }
                }
            }

            // Calculate CGPA
            //$cgpa = ($total_credit_hours > 0) ? round($total_gpa / $total_credit_hours, 2) : 0;
            $cgpa = DB::table('cgpa_students_excluding_f')->select('cgpa')->where('student_id', $student_id)->first();

            // Add a row for each student
            $html .= '<tr>
        <td rowspan="2" style="text-align: center;">' . $sno++ . '</td>
        <td rowspan="2">' . $semesters[0]['enrollment'] . '</td>
        <td rowspan="2">' . $student_id . '</td>
        <td rowspan="2">' . $semesters[0]['student_name'] . '</td>
        <td rowspan="2">' . $semesters[0]['father_name'] . '</td>';

            // Add semester-wise marks and GPA
            for ($i = 1; $i <= $total_no_semesters; $i++) {
                $html .= '<td colspan="2" style="text-align: center;">' . $marks[$i] . '</td><td rowspan="2">' . $gpa[$i] . '</td>';
            }

            $html .= '<td style="text-align: center;">' . $obt_marks . '</td>
        <td rowspan="2">' . $cgpa->cgpa . '</td>';



            $html .= '</tr><tr>';
            // Add total marks and CGPA
            for ($i = 1; $i <= $total_no_semesters; $i++) {
                $html .= '<td colspan="2" style="text-align: center;">' . $total_marks[$i] . '</td>';
            }

            $html .= '<td style="text-align: center;">' . $total_mark . '</td></tr>';
        }

        $html .= '</tbody></table>';

        return $html;
    }



    public function studentConvocationApprovalPostDean(Request $request)
    {
        $emp_id = $request->input('emp_id');
        $student_id = $request->input('thirdCell');

        $post['dean_status'] = 'Approved';
        $post['dean_approved_date'] = date('Y-m-d');
        $post['controller_status'] = 'Pending';

        DB::table('tabulation_hierarchy')
            ->where('student_id', $student_id)
            ->where('dean_id', $emp_id)
            ->update($post);

        return 'Y';
    }


    public function studentConvocationRejectPostDean(Request $request)
    {
        $emp_id = $request->input('emp_id');
        $student_id = $request->input('thirdCell');

        $post['dean_status'] = 'Reject';
        $post['dean_approved_date'] = date('Y-m-d');

        $sePost['tabular_flag'] = 'N';
        $sePost['convocation_id'] = '';
        $sePost['tabular_flag_sign'] = 'N';

        DB::table('students_enrollment')
            ->where('student_id', $student_id)
            ->update($sePost);

        DB::table('tabulation_hierarchy')
            ->where('student_id', $student_id)
            ->where('dean_id', $emp_id)
            ->update($post);

        return 'Y';
    }


    public function studentConvocationApprovalPostController(Request $request)
    {
        $emp_id = $request->input('emp_id');
        $student_id = $request->input('thirdCell');

        $post['controller_status'] = 'Approved';
        $post['controller_approved_date'] = date('Y-m-d');
        $post['vc_status'] = 'Pending';

        DB::table('tabulation_hierarchy')
            ->where('student_id', $student_id)
            ->where('controller_id', $emp_id)
            ->update($post);

        return 'Y';
    }


    public function studentConvocationRejectPostController(Request $request)
    {
        $emp_id = $request->input('emp_id');
        $student_id = $request->input('thirdCell');

        $post['controller_status'] = 'Reject';
        $post['controller_approved_date'] = date('Y-m-d');

        $sePost['tabular_flag'] = 'N';
        $sePost['convocation_id'] = '';
        $sePost['tabular_flag_sign'] = 'N';

        DB::table('students_enrollment')
            ->where('student_id', $student_id)
            ->update($sePost);

        DB::table('tabulation_hierarchy')
            ->where('student_id', $student_id)
            ->where('controller_id', $emp_id)
            ->update($post);

        return 'Y';
    }


    public function studentConvocationApprovalPostVc(Request $request)
    {
        $emp_id = $request->input('emp_id');
        $student_id = $request->input('thirdCell');

        $post['vc_status'] = 'Approved';
        $post['final_status'] = 'Y';
        $post['vc_approval_date'] = date('Y-m-d');

        DB::table('tabulation_hierarchy')
            ->where('student_id', $student_id)
            ->where('vc_id', $emp_id)
            ->update($post);

        return 'Y';
    }


    public function studentConvocationRejectPostVc(Request $request)
    {
        $emp_id = $request->input('emp_id');
        $student_id = $request->input('thirdCell');

        $post['vc_status'] = 'Reject';
        $post['vc_approval_date'] = date('Y-m-d');

        $sePost['tabular_flag'] = 'N';
        $sePost['convocation_id'] = '';
        $sePost['tabular_flag_sign'] = 'N';

        DB::table('students_enrollment')
            ->where('student_id', $student_id)
            ->update($sePost);

        DB::table('tabulation_hierarchy')
            ->where('student_id', $student_id)
            ->where('vc_id', $emp_id)
            ->update($post);

        return 'Y';
    }


    public function postedSessionalExamSheet()
    {
        return view('examination.posted_exam_result.sessional_result');
    }


    public function addSessionalExamDean()
    {
        return view('examination.posted_exam_result.sessional_result_dean');
    }

    public function postedSessionalExamSheetSearch(Request $request)
    {
        $student_id = $request->input('student_id');
        $offer_no = $request->input('offer_no');
        $emp_id = $request->input('emp_id');
        $project_id = $request->input('project_id');

        $checkOfferNoLaw = DB::select("select * from all_offerings where offer_no = '$offer_no' and faculty_id = '7'");


        $projects = DB::select("select project,project_id
                                                            from projects
                                                            where project_id in (select project_id from table(populate_projects('$emp_id')))
                                                            order by project_id");

        if (count($projects) > 0) {

            if (count($checkOfferNoLaw) > 0) {

                $tabulationLaw = DB::select("select
    student_id,
offer_no,
written_test,
written_test_obt,
course_id,
exam_date
from STUDENTS_EXAMS A
where offer_no='$offer_no'
and student_id='$student_id'
and '$offer_no' is not null and '$student_id' is not null
and offer_no=(select offer_no from course_offering_detail where offer_no=a.offer_no and result_status='Posted')
");

                $html = '<form method="post" action="' . url('/posted/sessional/exam/sheet/update') . '" enctype="multipart/form-data">
<input type="file" name="approvalDocument" id="approvalDocument" required>
<table border="1" cellspacing="10" cellpadding="10" width="100%">';

                $html .= csrf_field();
                $html .= '<thead>
        <tr>
            <th style="background-color: #ccc;">S.No</th>
            <th style="background-color: #ccc;">Total Marks</th>
            <th style="background-color: #ccc;">Obtained Marks</th>
        </tr>
    </thead>';

                $html .= '<tbody>';

                $sno = 1; // Serial number initialization
                $tMarks = 0;
                $oMarks = 0;

                foreach ($tabulationLaw as $key => $item) {
                    $html .= '<tr>
                        <th>' . $sno . '
                        <input type="hidden" name="marks[' . $key . '][course_id]" value="' . $item->course_id . '">
                        <input type="hidden" name="marks[' . $key . '][old_obtain_marks]" value="' . $item->written_test_obt . '">
                        </th>
                        <th>' . $item->written_test . ' <input type="hidden" name="marks[' . $key . '][total_marks]" value="' . $item->written_test . '"></th>
                        <th><input type="number" step="any" name="marks[' . $key . '][obtain_marks]" onblur="validateMarks(this, ' . $item->written_test . ')" value="' . $item->written_test_obt . '"> </th>
                    </tr>';

                    $tMarks += $item->written_test;
                    $oMarks += $item->written_test_obt;
                    $sno++;
                }

                $html .= '<tr>
                        <th></th>
                        <th><strong>' . $tMarks . '</strong></th>
                        <th><strong>' . $oMarks . '</strong></th>
                    </tr>';


                $html .= '</tbody></table>
                        <input type="hidden" name="offer_no" value="' . $tabulationLaw[0]->offer_no . '">
                        <input type="hidden" name="student_id" value="' . $tabulationLaw[0]->student_id . '">
                        <button type="submit" class="btn btn-success mt-2">Update</button></form>';

            } else {

                $tabulation = DB::select("select
    student_id,
offer_no,
activity_rowid,
sessional_exam_id,
(select exam_title from sessional_exam_types where sessional_exam_id=a.sessional_exam_id) as Exam,
sub_activity,
obtained_marks,
total_marks,
course_id,
exam_date,
offer_no_sno
from SESSIONAL_EXAMS A
where offer_no='$offer_no'
and student_id='$student_id'
and '$offer_no' is not null and '$student_id' is not null
and offer_no=(select offer_no from course_offering_detail where offer_no=a.offer_no and result_status='Posted')
order by sessional_exam_id
");

                //dd($tabulation);

                $html = '<form method="post" action="' . url('/posted/sessional/exam/sheet/update') . '" enctype="multipart/form-data">
<input type="file" name="approvalDocument" id="approvalDocument" required>
<table border="1" cellspacing="10" cellpadding="10" width="100%">';

                $html .= csrf_field();
                $html .= '<thead>
        <tr>
            <th style="background-color: #ccc;">S.No</th>
            <th style="background-color: #ccc;">Exam</th>
            <th style="background-color: #ccc;">Activity</th>
            <th style="background-color: #ccc;">Total Marks</th>
            <th style="background-color: #ccc;">Obtained Marks</th>
        </tr>
    </thead>';

                $html .= '<tbody>';

                $sno = 1; // Serial number initialization
                $tMarks = 0;
                $oMarks = 0;

                foreach ($tabulation as $key => $item) {
                    $html .= '<tr>
                        <th>' . $sno . '
                        <input type="hidden" name="marks[' . $key . '][course_id]" value="' . $item->course_id . '">
                        <input type="hidden" name="marks[' . $key . '][exam_date]" value="' . date('y-M-d', strtotime($item->exam_date)) . '">
                        <input type="hidden" name="marks[' . $key . '][activity_rowid]" value="' . $item->activity_rowid . '">
                        <input type="hidden" name="marks[' . $key . '][offer_no_sno]" value="' . $item->offer_no_sno . '">
                        <input type="hidden" name="marks[' . $key . '][old_obtain_marks]" value="' . $item->obtained_marks . '">
                        </th>
                        <th>' . $item->exam . ' <input type="hidden" name="marks[' . $key . '][sessional_exam_id]" value="' . $item->sessional_exam_id . '"></th>
                        <th>' . $item->sub_activity . '</th>
                        <th>' . $item->total_marks . ' <input type="hidden" name="marks[' . $key . '][total_marks]" value="' . $item->total_marks . '"></th>
                        <th><input type="number" step="any" name="marks[' . $key . '][obtain_marks]" onblur="validateMarks(this, ' . $item->total_marks . ')" value="' . $item->obtained_marks . '"> </th>
                    </tr>';

                    $tMarks += $item->total_marks;
                    $oMarks += $item->obtained_marks;
                    $sno++;
                }

                $html .= '<tr>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th><strong>' . $tMarks . '</strong></th>
                        <th><strong>' . $oMarks . '</strong></th>
                    </tr>';


                $html .= '</tbody></table>
                        <input type="hidden" name="offer_no" value="' . $tabulation[0]->offer_no . '">
                        <input type="hidden" name="student_id" value="' . $tabulation[0]->student_id . '">
                        <button type="submit" class="btn btn-success mt-2">Update</button></form>';

            }



        } else {
            $html = 'You dont have rights to update marks again' . $offer_no . 'offer no';
        }

        return $html;
    }
    //<input type="hidden" name="total_obtn_marks" value="' . $oMarks . '">


    public function addSessionalExamSheetSearch(Request $request)
    {
        $student_id = $request->input('student_id');
        $offer_no = $request->input('offer_no');
        $emp_id = $request->input('emp_id');
        $project_id = $request->input('project_id');

        $checkOfferNoLaw = DB::select("select * from all_offerings where offer_no = '$offer_no' and faculty_id = '7'");


        $projects = DB::select("select project,project_id
                                                            from projects
                                                            where project_id in (select project_id from table(populate_projects('$emp_id')))
                                                            order by project_id");

        if (count($projects) > 0) {

            if (count($checkOfferNoLaw) > 0) {

                $tabulationLaw = DB::select("select
    student_id,
offer_no,
written_test,
written_test_obt,
course_id,
exam_date
from STUDENTS_EXAMS A
where offer_no='$offer_no'
and student_id='$student_id'
and '$offer_no' is not null and '$student_id' is not null
and offer_no=(select offer_no from course_offering_detail where offer_no=a.offer_no and result_status='Posted')
");


            } else {

                $tabulation = DB::select("select
    student_id,
offer_no,
activity_rowid,
sessional_exam_id,
(select exam_title from sessional_exam_types where sessional_exam_id=a.sessional_exam_id) as Exam,
sub_activity,
obtained_marks,
total_marks,
course_id,
exam_date,
offer_no_sno
from SESSIONAL_EXAMS A
where offer_no='$offer_no'
and student_id='$student_id'
and '$offer_no' is not null and '$student_id' is not null
and offer_no=(select offer_no from course_offering_detail where offer_no=a.offer_no and result_status='Posted')
order by sessional_exam_id
");

                //dd($tabulation);

                $html = '<form method="post" action="' . url('/add/sessional/exam/sheet/update') . '" enctype="multipart/form-data">
<input type="file" name="approvalDocument" id="approvalDocument" required>
<table border="1" cellspacing="10" cellpadding="10" width="100%">';

                $html .= csrf_field();
                $html .= '<thead>
        <tr>
            <th style="background-color: #ccc;">S.No</th>
            <th style="background-color: #ccc;">Exam</th>
            <th style="background-color: #ccc;">Activity</th>
            <th style="background-color: #ccc;">Total Marks</th>
            <th style="background-color: #ccc;">Obtained Marks</th>
        </tr>
    </thead>';

                $html .= '<tbody>';

                $sno = 1; // Serial number initialization
                $tMarks = 0;
                $oMarks = 0;

                foreach ($tabulation as $key => $item) {
                    $html .= '<tr>
                        <th>' . $sno . '
                        <input type="hidden" name="marks[' . $key . '][course_id]" value="' . $item->course_id . '">
                        <input type="hidden" name="marks[' . $key . '][exam_date]" value="' . date('y-M-d', strtotime($item->exam_date)) . '">
                        <input type="hidden" name="marks[' . $key . '][activity_rowid]" value="' . $item->activity_rowid . '">
                        <input type="hidden" name="marks[' . $key . '][offer_no_sno]" value="' . $item->offer_no_sno . '">
                        <input type="hidden" name="marks[' . $key . '][old_obtain_marks]" value="' . $item->obtained_marks . '">
                        </th>
                        <th>' . $item->exam . ' <input type="hidden" name="marks[' . $key . '][sessional_exam_id]" value="' . $item->sessional_exam_id . '"></th>
                        <th>' . $item->sub_activity . '</th>
                        <th>' . $item->total_marks . ' <input type="hidden" name="marks[' . $key . '][total_marks]" value="' . $item->total_marks . '"></th>
                        <th>';

                    if ($item->obtained_marks == '') {
                        $html .= '<input type="number" step="any" name="marks[' . $key . '][obtain_marks]" onblur="validateMarks(this, ' . $item->total_marks . ')" value="' . $item->obtained_marks . '">';
                    } else {
                        $html .= $item->obtained_marks;
                    }

                    $html .= '</th>
                    </tr>';

                    $tMarks += $item->total_marks;
                    $oMarks += $item->obtained_marks;
                    $sno++;
                }

                $html .= '<tr>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th><strong>' . $tMarks . '</strong></th>
                        <th><strong>' . $oMarks . '</strong></th>
                    </tr>';


                $html .= '</tbody></table>
                        <input type="hidden" name="offer_no" value="' . $tabulation[0]->offer_no . '">
                        <input type="hidden" name="student_id" value="' . $tabulation[0]->student_id . '">
                        <button type="submit" class="btn btn-success mt-2">Update</button></form>';

            }



        } else {
            $html = 'You dont have rights to update marks again' . $offer_no . 'offer no';
        }

        return $html;
    }





    public function postedSessionalExamSheetUpdate(Request $request)
    {
        $emp_id = $request->input('userinfo')->emp_id;
        $offer_no = $request->input('offer_no');
        $student_id = $request->input('student_id');
        $entry_date = date('y-M-d');

        $check_offer_no = DB::table('sessional_exams_approval')
            ->select('*')
            ->where('offer_no', $offer_no)
            ->where('student_id', $student_id)
            ->where('final_status', 'Pending')
            ->first();

        if (!empty($check_offer_no)) {
            return redirect('/posted/sessional/exam/sheet')->with(['errors' => 'The provided offer number has already been submitted for approval.']);
        }

        $filename = $request->file('approvalDocument')->getClientOriginalName();
        $filename = $offer_no . '_' . $student_id . '_' . uniqid() . '.' . $request->file('approvalDocument')->getClientOriginalExtension();

        $destinationPath = public_path('/sessional_exam_approval/');
        $request->file('approvalDocument')->move($destinationPath, $filename);

        $totalMarks = 0;
        foreach ($request->marks as $row) {
            $post['course_id'] = $row['course_id'];
            $post['total_marks'] = $row['total_marks'];
            $post['obtained_marks'] = $row['obtain_marks'];
            $post['emp_id'] = $emp_id;
            $post['entry_user'] = $emp_id;
            $post['offer_no'] = $offer_no;
            $post['student_id'] = $student_id;
            $post['entry_date'] = $entry_date;
            $post['base_course_id'] = $row['course_id'];
            $post['old_obtained_marks'] = $row['old_obtain_marks'];
            //$post['final_status'] = 'Approved';
            $post['final_status'] = 'Pending';

            $getDean = DB::select("select
                        ao.faculty_id, ao.project_id,d.*
                        from all_offerings ao, deans d
                        where ao.offer_no = '$offer_no' and ao.project_id = d.project_id and ao.faculty_id = d.faculty_id");

            $post['dean_emp_id'] = $getDean[0]->emp_id;
            $post['dean_status'] = 'Pending';
            $post['document'] = $filename;

            DB::table('sessional_exams_approval')->insert($post);

            /*$obtained_marks = $row['obtain_marks'];
            $student_id_2 = $student_id;
            $offer_no_2 = $offer_no;
            $course_id_2 = $row['course_id'];
            $activity_rowid = $row['activity_rowid'];

            $totalMarks += $obtained_marks;

            DB::statement("UPDATE sessional_exams SET obtained_marks = '$obtained_marks' WHERE student_id = '$student_id_2' AND offer_no = '$offer_no_2' AND course_id = '$course_id_2' AND activity_rowid = '$activity_rowid' ");*/

        }

        //DB::statement("UPDATE students_exams SET written_test_obt = '$totalMarks' WHERE student_id = '$student_id' AND offer_no = '$offer_no' ");

        return redirect('/posted/sessional/exam/sheet')->with(['status' => 'Marks update successfully and pending for approval']);
    }




    public function addSessionalExamSheetUpdate(Request $request)
    {
        $emp_id = $request->input('userinfo')->emp_id;
        $offer_no = $request->input('offer_no');
        $student_id = $request->input('student_id');
        $entry_date = date('y-M-d');

        $check_offer_no = DB::table('sessional_exams_approval_dean')
            ->select('*')
            ->where('offer_no', $offer_no)
            ->where('student_id', $student_id)
            ->where('final_status', 'Pending')
            ->first();

        if (!empty($check_offer_no)) {
            return redirect('/add/sessional/exam/dean')->with(['errors' => 'The provided offer number has already been submitted for approval.']);
        }

        $filename = $request->file('approvalDocument')->getClientOriginalName();
        $filename = $offer_no . '_' . $student_id . '_' . uniqid() . '.' . $request->file('approvalDocument')->getClientOriginalExtension();

        $destinationPath = public_path('/sessional_exam_approval/');
        $request->file('approvalDocument')->move($destinationPath, $filename);

        $totalMarks = 0;
        foreach ($request->marks as $row) {
            $post['course_id'] = $row['course_id'];
            $post['total_marks'] = $row['total_marks'];
            $post['obtained_marks'] = $row['obtain_marks'];
            $post['emp_id'] = $emp_id;
            $post['entry_user'] = $emp_id;
            $post['offer_no'] = $offer_no;
            $post['student_id'] = $student_id;
            $post['entry_date'] = $entry_date;
            $post['base_course_id'] = $row['course_id'];
            $post['old_obtained_marks'] = $row['old_obtain_marks'];
            $post['final_status'] = 'Pending';

            $post['controller_emp_id'] = '1003113';
            $post['controller_status'] = 'Pending';
            $post['document'] = $filename;


            DB::table('sessional_exams_approval_dean')->insert($post);

            /*$obtained_marks = $row['obtain_marks'];
            $student_id_2 = $student_id;
            $offer_no_2 = $offer_no;
            $course_id_2 = $row['course_id'];
            $activity_rowid = $row['activity_rowid'];

            $totalMarks += $obtained_marks;

            DB::statement("UPDATE sessional_exams SET obtained_marks = '$obtained_marks' WHERE student_id = '$student_id_2' AND offer_no = '$offer_no_2' AND course_id = '$course_id_2' AND activity_rowid = '$activity_rowid' ");*/

        }

        //DB::statement("UPDATE students_exams SET written_test_obt = '$totalMarks' WHERE student_id = '$student_id' AND offer_no = '$offer_no' ");

        return redirect('/add/sessional/exam/dean')->with(['status' => 'Marks update successfully and pending for approval']);
    }





    public function postedSessionalExamSheetApproval()
    {
        $query = DB::select("SELECT
    sea.STUDENT_ID,
    MAX(sea.ROLL_NO) AS ROLL_NO,
    MAX(sea.CLASS_CODE_ID) AS CLASS_CODE_ID,
    MAX(sea.SEMESTER_ID) AS SEMESTER_ID,
    MAX(sea.COURSE_ID) AS COURSE_ID,
    sea.OFFER_NO,
    MAX(sea.SESSIONAL_EXAM_ID) AS SESSIONAL_EXAM_ID,
    MAX(sea.EMP_ID) AS EMP_ID,
    MAX(sea.EXAM_DATE) AS EXAM_DATE,
    MAX(sea.ENTRY_DATE) AS ENTRY_DATE,
    MAX(sea.UPDATE_DATE) AS UPDATE_DATE,
    MAX(sea.UPDATE_USER) AS UPDATE_USER,
    MAX(sea.TOTAL_MARKS) AS TOTAL_MARKS,
    MAX(sea.OBTAINED_MARKS) AS OBTAINED_MARKS,
    MAX(sea.ENTRY_USER) AS ENTRY_USER,
    MAX(sea.BASE_COURSE_ID) AS BASE_COURSE_ID,
    MAX(sea.OFFER_NO_SNO) AS OFFER_NO_SNO,
    MAX(sea.SUB_ACTIVITY) AS SUB_ACTIVITY,
    MAX(sea.ACTIVITY_ROWID) AS ACTIVITY_ROWID,
    MAX(sea.DEAN_EMP_ID) AS DEAN_EMP_ID,
    MAX(sea.DEAN_STATUS) AS DEAN_STATUS,
    MAX(sea.DEAN_APPROVAL_DATE) AS DEAN_APPROVAL_DATE,
    MAX(sea.REGISTRAR_EMP_ID) AS REGISTRAR_EMP_ID,
    MAX(sea.REGISTRAR_STATUS) AS REGISTRAR_STATUS,
    MAX(sea.REGISTRAR_APPROVAL_DATE) AS REGISTRAR_APPROVAL_DATE,
    MAX(sea.CONTROLLER_EMP_ID) AS CONTROLLER_EMP_ID,
    MAX(sea.CONTROLLER_STATUS) AS CONTROLLER_STATUS,
    MAX(sea.CONTROLLER_APPROVAL_DATE) AS CONTROLLER_APPROVAL_DATE,
    sea.document,
    ser.student_name,
    ser.program_short_name,
    ser.class_offer_type,
    ser.project
FROM
    sessional_exams_approval sea, students_enrollment_report ser
WHERE
    sea.FINAL_STATUS = 'Pending'
AND
    sea.STUDENT_ID = ser.student_id
GROUP BY
    sea.OFFER_NO,
    sea.STUDENT_ID,
    sea.document,
    ser.student_name,
    ser.program_short_name,
    ser.class_offer_type,
    ser.project
    ");


        return view('examination.posted_exam_result.sessional_result_approval')->with(['data' => $query]);
    }




    public function addSessionalExamSheetApproval()
    {
        $query = DB::select("SELECT
    --MAX(STUDENT_ID) AS STUDENT_ID,
    sea.STUDENT_ID,
    MAX(sea.ROLL_NO) AS ROLL_NO,
    MAX(sea.CLASS_CODE_ID) AS CLASS_CODE_ID,
    MAX(sea.SEMESTER_ID) AS SEMESTER_ID,
    MAX(sea.COURSE_ID) AS COURSE_ID,
    sea.OFFER_NO,
    MAX(sea.SESSIONAL_EXAM_ID) AS SESSIONAL_EXAM_ID,
    MAX(sea.EMP_ID) AS EMP_ID,
    MAX(sea.EXAM_DATE) AS EXAM_DATE,
    MAX(sea.ENTRY_DATE) AS ENTRY_DATE,
    MAX(sea.UPDATE_DATE) AS UPDATE_DATE,
    MAX(sea.UPDATE_USER) AS UPDATE_USER,
    MAX(sea.TOTAL_MARKS) AS TOTAL_MARKS,
    MAX(sea.OBTAINED_MARKS) AS OBTAINED_MARKS,
    MAX(sea.ENTRY_USER) AS ENTRY_USER,
    MAX(sea.BASE_COURSE_ID) AS BASE_COURSE_ID,
    MAX(sea.OFFER_NO_SNO) AS OFFER_NO_SNO,
    MAX(sea.SUB_ACTIVITY) AS SUB_ACTIVITY,
    MAX(sea.ACTIVITY_ROWID) AS ACTIVITY_ROWID,
    MAX(sea.CONTROLLER_EMP_ID) AS CONTROLLER_EMP_ID,
    MAX(sea.CONTROLLER_STATUS) AS CONTROLLER_STATUS,
    MAX(sea.CONTROLLER_APPROVAL_DATE) AS CONTROLLER_APPROVAL_DATE,
    sea.document,
    ser.student_name,
    ser.program_short_name,
    ser.class_offer_type,
    ser.project
FROM
    sessional_exams_approval_dean sea, students_enrollment_report ser
WHERE
    sea.FINAL_STATUS = 'Pending'
AND
    sea.STUDENT_ID = ser.student_id
GROUP BY
    sea.OFFER_NO,
    sea.STUDENT_ID,
    sea.document,
    ser.student_name,
    ser.program_short_name,
    ser.class_offer_type,
    ser.project
    ");

        return view('examination.posted_exam_result.sessional_result_approval_dean')->with(['data' => $query]);
    }



    public function postedSessionalExamSheetApprovalSingleStudent(Request $request)
    {

        $student_id = $request->input('student_id');
        $offer_no = $request->input('offer_no');
        $course_id = $request->input('course_id');

        $checkOfferNoLaw = DB::select("select * from all_offerings where offer_no = '$offer_no' and faculty_id = '7'");


        if (count($checkOfferNoLaw) > 0) {

            /*$tabulationLaw = DB::select("select
    student_id,
offer_no,
written_test,
written_test_obt,
course_id,
exam_date
from STUDENTS_EXAMS A
where offer_no='$offer_no'
and student_id='$student_id'
and '$offer_no' is not null and '$student_id' is not null
and offer_no=(select offer_no from course_offering_detail where offer_no=a.offer_no and result_status='Posted')
");*/

            $tabulationLaw = DB::select("SELECT
    se.STUDENT_ID,
    se.ROLL_NO,
    se.CLASS_CODE_ID,
    se.SEMESTER_ID,
    se.COURSE_ID,
    se.OFFER_NO,
    se.EMP_ID AS STUDENT_EMP_ID,
    se.EXAM_DATE AS STUDENT_EXAM_DATE,
    se.WRITTEN_TEST,
    se.WRITTEN_TEST_OBT AS old_obtained_marks,
    se.OTHER_GRADE,
    sea.SESSIONAL_EXAM_ID,
    sea.TOTAL_MARKS,
    sea.OBTAINED_MARKS,
    sea.DEAN_STATUS,
    sea.REGISTRAR_STATUS,
    sea.CONTROLLER_STATUS,
    sea.FINAL_STATUS
FROM
    students_exams se
JOIN
    sessional_exams_approval sea
    ON  se.STUDENT_ID = sea.STUDENT_ID
    AND se.COURSE_ID = sea.COURSE_ID
    AND se.OFFER_NO = sea.OFFER_NO
WHERE
    se.STUDENT_ID = '$student_id'
    AND se.OFFER_NO = '$offer_no'");

            //updated code
            $html = '<table border="1" cellspacing="10" cellpadding="10" width="100%"><thead>
    <tr>
        <th style="background-color: #ccc;">S.No</th>
        <th style="background-color: #ccc;">Total Marks</th>
        <th style="background-color: #ccc;">Old Obtained Marks</th>
        <th style="background-color: #ccc;">New Obtained Marks</th>
    </tr>
  </thead>';

            $html .= '<tbody>';

            $sno = 1; // Serial number initialization
            $tMarks = 0;
            $obMarks = 0;
            $oMarks = 0;

            foreach ($tabulationLaw as $key => $item) {
                $html .= '<tr>
                        <th style="text-align: center;">' . $sno . '</th>
                        <th style="text-align: center">' . $item->written_test . '</th>
                        <th style="text-align: center">' . $item->old_obtained_marks . '</th>';
                if ($item->old_obtained_marks == $item->obtained_marks) {
                    $html .= '<th style="text-align: center; color:#fff; background: green;">' . $item->obtained_marks . '</th>';
                } else {
                    $html .= '<th style="text-align: center; color:#fff; background: red;">' . $item->obtained_marks . '</th>';
                }

                $html .= '</tr>';

                $tMarks += $item->written_test;
                $obMarks += $item->old_obtained_marks;
                $oMarks += $item->obtained_marks;
                $sno++;
            }

            $html .= '<tr>
                        <th></th>
                        <th style="text-align: center;"><strong>' . $tMarks . '</strong></th>
                        <th style="text-align: center;"><strong>' . $obMarks . '</strong></th>
                        <th style="text-align: center;"><strong>' . $oMarks . '</strong></th>
                    </tr>';

            $html .= '</tbody></table>';
            //updated code

        } else {

            /*DB::enableQueryLog();
            $tabulation = DB::select("
    SELECT
        s.STUDENT_ID AS STUDENT_ID,
        s.ROLL_NO AS ROLL_NO,
        s.CLASS_CODE_ID AS CLASS_CODE_ID,
        s.SEMESTER_ID AS SEMESTER_ID,
        s.COURSE_ID AS COURSE_ID,
        s.OFFER_NO,
        s.SESSIONAL_EXAM_ID AS SESSIONAL_EXAM_ID,
        s.EMP_ID AS EMP_ID,
        s.EXAM_DATE AS EXAM_DATE,
        s.ENTRY_DATE AS ENTRY_DATE,
        s.UPDATE_DATE AS UPDATE_DATE,
        s.UPDATE_USER AS UPDATE_USER,
        s.TOTAL_MARKS AS TOTAL_MARKS,
        s.OBTAINED_MARKS AS OBTAINED_MARKS,
        s.ENTRY_USER AS ENTRY_USER,
        s.BASE_COURSE_ID AS BASE_COURSE_ID,
        s.OFFER_NO_SNO AS OFFER_NO_SNO,
        s.SUB_ACTIVITY AS SUB_ACTIVITY,
        s.ACTIVITY_ROWID AS ACTIVITY_ROWID,
        s.DEAN_EMP_ID AS DEAN_EMP_ID,
        s.DEAN_STATUS AS DEAN_STATUS,
        s.DEAN_APPROVAL_DATE AS DEAN_APPROVAL_DATE,
        s.REGISTRAR_EMP_ID AS REGISTRAR_EMP_ID,
        s.REGISTRAR_STATUS AS REGISTRAR_STATUS,
        s.REGISTRAR_APPROVAL_DATE AS REGISTRAR_APPROVAL_DATE,
        s.OLD_OBTAINED_MARKS AS OLD_OBTAINED_MARKS,
        se.exam_title AS exam
    FROM
        sessional_exams_approval s
    JOIN
        sessional_exam_types se
    ON
        s.sessional_exam_id = se.sessional_exam_id
    WHERE
        s.FINAL_STATUS = 'Pending'
    AND
        s.STUDENT_ID = '$student_id'
    AND
        s.OFFER_NO = '$offer_no'
    AND
        s.COURSE_ID = '$course_id'
    GROUP BY
        s.STUDENT_ID, s.ROLL_NO, s.CLASS_CODE_ID, s.SEMESTER_ID, s.COURSE_ID, s.OFFER_NO,
        s.SESSIONAL_EXAM_ID, s.EMP_ID, s.EXAM_DATE, s.ENTRY_DATE, s.UPDATE_DATE, s.UPDATE_USER,
        s.TOTAL_MARKS, s.OBTAINED_MARKS, s.ENTRY_USER, s.BASE_COURSE_ID, s.OFFER_NO_SNO,
        s.SUB_ACTIVITY, s.ACTIVITY_ROWID, s.DEAN_EMP_ID, s.DEAN_STATUS, s.DEAN_APPROVAL_DATE,
        s.REGISTRAR_EMP_ID, s.REGISTRAR_STATUS, s.REGISTRAR_APPROVAL_DATE, s.OLD_OBTAINED_MARKS, se.exam_title
");
            dd(DB::getQueryLog());*/

            $tabulation = DB::select("SELECT
    s.STUDENT_ID,
    s.ROLL_NO,
    s.CLASS_CODE_ID,
    s.SEMESTER_ID,
    s.COURSE_ID,
    s.OFFER_NO,
    s.SESSIONAL_EXAM_ID,
    s.EMP_ID,
    s.EXAM_DATE,
    s.ENTRY_DATE,
    s.UPDATE_DATE,
    s.UPDATE_USER,
    s.TOTAL_MARKS,
    s.OBTAINED_MARKS,
    s.ENTRY_USER,
    s.BASE_COURSE_ID,
    s.OFFER_NO_SNO,
    s.SUB_ACTIVITY,
    s.ACTIVITY_ROWID,
    s.DEAN_EMP_ID,
    s.DEAN_STATUS,
    s.DEAN_APPROVAL_DATE,
    s.REGISTRAR_EMP_ID,
    s.REGISTRAR_STATUS,
    s.REGISTRAR_APPROVAL_DATE,
    s.OLD_OBTAINED_MARKS,
    se.exam_title AS exam
FROM sessional_exams_approval s
LEFT JOIN sessional_exam_types se
    ON s.sessional_exam_id = se.sessional_exam_id
WHERE s.STUDENT_ID = '$student_id'
  AND s.OFFER_NO = '$offer_no'
  AND s.COURSE_ID = '$course_id'
  AND UPPER(s.FINAL_STATUS) = 'PENDING'");


            $html = '<table border="1" cellspacing="10" cellpadding="10" width="100%"><thead>
    <tr>
        <th style="background-color: #ccc;">S.No</th>
        <th style="background-color: #ccc;">Exam</th>
        <th style="background-color: #ccc;">Activity</th>
        <th style="background-color: #ccc;">Total Marks</th>
        <th style="background-color: #ccc;">Old Obtained Marks</th>
        <th style="background-color: #ccc;">New Obtained Marks</th>
    </tr>
  </thead>';

            $html .= '<tbody>';

            $sno = 1; // Serial number initialization
            $tMarks = 0;
            $obMarks = 0;
            $oMarks = 0;

            foreach ($tabulation as $key => $item) {
                $html .= '<tr>
                        <th style="text-align: center;">' . $sno . '</th>
                        <th>' . $item->exam . '</th>
                        <th>' . $item->sub_activity . '</th>
                        <th style="text-align: center">' . $item->total_marks . '</th>
                        <th style="text-align: center">' . $item->old_obtained_marks . '</th>';
                if ($item->old_obtained_marks == $item->obtained_marks) {
                    $html .= '<th style="text-align: center; color:#fff; background: green;">' . $item->obtained_marks . '</th>';
                } else {
                    $html .= '<th style="text-align: center; color:#fff; background: red;">' . $item->obtained_marks . '</th>';
                }

                $html .= '</tr>';

                $tMarks += $item->total_marks;
                $obMarks += $item->old_obtained_marks;
                $oMarks += $item->obtained_marks;
                $sno++;
            }

            $html .= '<tr>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th style="text-align: center;"><strong>' . $tMarks . '</strong></th>
                        <th style="text-align: center;"><strong>' . $obMarks . '</strong></th>
                        <th style="text-align: center;"><strong>' . $oMarks . '</strong></th>
                    </tr>';

            $html .= '</tbody></table>';

        }

        return $html;
    }



    public function addSessionalExamSheetApprovalSingleStudent(Request $request)
    {

        $student_id = $request->input('student_id');
        $offer_no = $request->input('offer_no');
        $course_id = $request->input('course_id');

        $checkOfferNoLaw = DB::select("select * from all_offerings where offer_no = '$offer_no' and faculty_id = '7'");


        if (count($checkOfferNoLaw) > 0) {

            $tabulationLaw = DB::select("select
    student_id,
offer_no,
written_test,
written_test_obt,
course_id,
exam_date
from STUDENTS_EXAMS A
where offer_no='$offer_no'
and student_id='$student_id'
and '$offer_no' is not null and '$student_id' is not null
and offer_no=(select offer_no from course_offering_detail where offer_no=a.offer_no and result_status='Posted')
");

            $html = '<form method="post" action="' . url('/add/sessional/exam/sheet/update') . '" enctype="multipart/form-data">
<input type="file" name="approvalDocument" id="approvalDocument" required>
<table border="1" cellspacing="10" cellpadding="10" width="100%">';

            $html .= csrf_field();
            $html .= '<thead>
        <tr>
            <th style="background-color: #ccc;">S.No</th>
            <th style="background-color: #ccc;">Total Marks</th>
            <th style="background-color: #ccc;">Obtained Marks</th>
        </tr>
    </thead>';

            $html .= '<tbody>';

            $sno = 1; // Serial number initialization
            $tMarks = 0;
            $oMarks = 0;

            foreach ($tabulationLaw as $key => $item) {
                $html .= '<tr>
                        <th>' . $sno . '
                        <input type="hidden" name="marks[' . $key . '][course_id]" value="' . $item->course_id . '">
                        <input type="hidden" name="marks[' . $key . '][old_obtain_marks]" value="' . $item->written_test_obt . '">
                        </th>
                        <th>' . $item->written_test . ' <input type="hidden" name="marks[' . $key . '][total_marks]" value="' . $item->written_test . '"></th>
                        <th><input type="number" step="any" name="marks[' . $key . '][obtain_marks]" onblur="validateMarks(this, ' . $item->written_test . ')" value="' . $item->written_test_obt . '"> </th>
                    </tr>';

                $tMarks += $item->written_test;
                $oMarks += $item->written_test_obt;
                $sno++;
            }

            $html .= '<tr>
                        <th></th>
                        <th><strong>' . $tMarks . '</strong></th>
                        <th><strong>' . $oMarks . '</strong></th>
                    </tr>';


            $html .= '</tbody></table>
                        <input type="hidden" name="offer_no" value="' . $tabulationLaw[0]->offer_no . '">
                        <input type="hidden" name="student_id" value="' . $tabulationLaw[0]->student_id . '">
                        <button type="submit" class="btn btn-success mt-2">Update</button></form>';

        } else {

            $tabulation = DB::select("
     SELECT
        s.STUDENT_ID,
        s.ROLL_NO,
        s.CLASS_CODE_ID,
        s.SEMESTER_ID,
        s.COURSE_ID,
        s.OFFER_NO,
        s.SESSIONAL_EXAM_ID,
        s.EMP_ID,
        s.EXAM_DATE,
        s.ENTRY_DATE,
        s.UPDATE_DATE,
        s.UPDATE_USER,
        s.TOTAL_MARKS,
        s.OBTAINED_MARKS,
        s.ENTRY_USER,
        s.BASE_COURSE_ID,
        s.OFFER_NO_SNO,
        s.SUB_ACTIVITY,
        s.ACTIVITY_ROWID,
        s.DEAN_EMP_ID,
        s.DEAN_STATUS,
        s.DEAN_APPROVAL_DATE,
        s.REGISTRAR_EMP_ID,
        s.REGISTRAR_STATUS,
        s.REGISTRAR_APPROVAL_DATE,
        s.CONTROLLER_EMP_ID,
        s.CONTROLLER_STATUS,
        s.CONTROLLER_APPROVAL_DATE,
        s.OLD_OBTAINED_MARKS,
        se.exam_title AS exam
    FROM
        sessional_exams_approval_dean s
    LEFT JOIN
        sessional_exam_types se
        ON s.SESSIONAL_EXAM_ID = se.SESSIONAL_EXAM_ID
    WHERE
        TRIM(s.FINAL_STATUS) = 'Pending'
        AND TRIM(s.STUDENT_ID) = '$student_id'
        AND TRIM(s.OFFER_NO) = '$offer_no'
        AND TRIM(s.COURSE_ID) = '$course_id'
");

            //dd($tabulation);
            $html = '<table border="1" cellspacing="10" cellpadding="10" width="100%"><thead>
    <tr>
        <th style="background-color: #ccc;">S.No</th>
        <th style="background-color: #ccc;">Exam</th>
        <th style="background-color: #ccc;">Activity</th>
        <th style="background-color: #ccc;">Total Marks</th>
        <th style="background-color: #ccc;">Old Obtained Marks</th>
        <th style="background-color: #ccc;">New Obtained Marks</th>
    </tr>
  </thead>';

            $html .= '<tbody>';

            $sno = 1; // Serial number initialization
            $tMarks = 0;
            $obMarks = 0;
            $oMarks = 0;

            foreach ($tabulation as $key => $item) {
                $html .= '<tr>
                        <th style="text-align: center;">' . $sno . '</th>
                        <th>' . $item->exam . '</th>
                        <th>' . $item->sub_activity . '</th>
                        <th style="text-align: center">' . $item->total_marks . '</th>
                        <th style="text-align: center">' . $item->old_obtained_marks . '</th>';
                if ($item->old_obtained_marks == $item->obtained_marks) {
                    $html .= '<th style="text-align: center; color:#fff; background: green;">' . $item->obtained_marks . '</th>';
                } else {
                    $html .= '<th style="text-align: center; color:#fff; background: red;">' . $item->obtained_marks . '</th>';
                }

                $html .= '</tr>';

                $tMarks += $item->total_marks;
                $obMarks += $item->old_obtained_marks;
                $oMarks += $item->obtained_marks;
                $sno++;
            }

            $html .= '<tr>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th style="text-align: center;"><strong>' . $tMarks . '</strong></th>
                        <th style="text-align: center;"><strong>' . $obMarks . '</strong></th>
                        <th style="text-align: center;"><strong>' . $oMarks . '</strong></th>
                    </tr>';

            $html .= '</tbody></table>';

        }

        return $html;
    }



    public function tabulationSheetApprovalSingleStudent(Request $request)
    {
        $batch = $request->input('batch');
        $std_id = $request->input('student_id');

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $getConvoId = DB::table("students_enrollment")->select("convocation_id")->where('student_id', $request->student_id)->first();

        //$year = DB::table('student_convocation')->select('convocation_id')->orderByDesc('creation_date')->first();
        $convo_year = $getConvoId->convocation_id;

        $tabulation = DB::select("SELECT
  tabulation.SEMESTER_ID,
  tabulation.semester_name,
  tabulation.STUDENT_ID,
  tabulation.reg_no,
  tabulation.student_name,
  tabulation.sgpa,
  tabulation.marks,
  tabulation.written_test,
  tabulation.Enrollment,
  tabulation.CLASS_CODE,
  tabulation.PROJECT_ID,
  tabulation.FACULTY_ID,
  tabulation.PROGRAM_ID,
  tabulation.CLASS_CODE_ID,
  tabulation.CONVOCATION_ID,
  tabulation.Father_Name,
  approval.DEAN_ID,
  approval.DEAN_APPROVED_DATE,
  approval.DEAN_STATUS,
  approval.CONTROLLER_ID,
  approval.CONTROLLER_STATUS,
  approval.CONTROLLER_APPROVED_DATE,
  approval.VC_ID,
  approval.VC_STATUS,
  approval.VC_APPROVAL_DATE,
  approval.final_status
FROM (
  SELECT
    a.STUDENT_ID,
    a.semester_name,
    (SELECT father_name FROM students_enrollment WHERE student_id = a.STUDENT_ID) AS Father_Name,
    (SELECT TABULAR_FLAG_SIGN FROM students_enrollment WHERE student_id = a.STUDENT_ID) AS TABULAR_FLAG_SIGN,
    a.reg_no,
    a.student_name,
    a.reg_no AS Enrollment,
    ROUND(SUM(a.sgpa * a.credit_hrs) / SUM(a.credit_hrs), 3) AS sgpa,
    SUM(a.marks) AS marks,
    SUM(a.written_test) AS written_test,
    a.CLASS_CODE,
    a.PROJECT_ID,
    a.FACULTY_ID,
    a.PROGRAM_ID,
    a.CLASS_CODE_ID,
    a.CONVOCATION_ID,
    a.SEMESTER_ID
  FROM tabular_exam_result_vl a
  WHERE a.TABULAR_FLAG = 'Y'
    AND a.sgpa > 0
  GROUP BY a.semester_name, a.reg_no, a.student_name, a.CLASS_CODE, a.PROJECT_ID, a.FACULTY_ID, a.PROGRAM_ID, a.STUDENT_ID, a.CLASS_CODE_ID, a.CONVOCATION_ID, a.SEMESTER_ID
) tabulation
LEFT JOIN tabulation_hierarchy approval ON tabulation.STUDENT_ID = approval.STUDENT_ID
WHERE
 tabulation.student_id = '$std_id'
  AND  (tabulation.CLASS_CODE_ID = '$batch' or '$batch' IS NULL)
  AND tabulation.CONVOCATION_ID = '$convo_year'
  AND tabulation.TABULAR_FLAG_SIGN = 'Y'
  --AND approval.final_status = 'N'
ORDER BY tabulation.SEMESTER_ID");

        //dd($tabulation);

        $reverse_array = array_reverse($tabulation);
        if ($reverse_array == null) {
            exit;
        }

        $total_no_semesters = $reverse_array[0]->semester_id;

        $roman_semesters = [
            1 => 'I',
            2 => 'II',
            3 => 'III',
            4 => 'IV',
            5 => 'V',
            6 => 'VI',
            7 => 'VII',
            8 => 'VIII',
            9 => 'IX',
            10 => 'X'
        ];


        $html = '<table border="1" cellspacing="0" cellpadding="5" width="100%" style="font-size: 9px;">';
        $html .= '<thead>
    <tr>
        <th rowspan="3" style="background-color: #ccc;">S.No</th>
        <th rowspan="3" style="background-color: #ccc;">Enroll No</th>
        <th rowspan="3" style="background-color: #ccc;">Stud.ID</th>
        <th rowspan="3" style="background-color: #ccc;">Name</th>
        <th rowspan="3" style="background-color: #ccc;">Father Name</th>';


        for ($i = 1; $i <= $total_no_semesters; $i++) {
            $html .= '<th colspan="2">' . $roman_semesters[$i] . ' Semester</th>
        <th rowspan="3" style="background-color: #ccc;">S<br>
G<br>
P<br>
A</th>';
        }


        $html .= '<th rowspan="3">Total Marks</th>
        <th rowspan="3" style="background-color: #ccc;">C<br>G<br>P<br>A</th>
        <th rowspan="3">Action</th>
    </tr><tr>';

        for ($i = 1; $i <= $total_no_semesters; $i++) {
            $html .= '<th colspan="2">Obt. Marks</th>';
        }

        $html .= '</tr><tr>';

        for ($i = 1; $i <= $total_no_semesters; $i++) {
            $html .= '<th colspan="2">Tot. Marks</th>';
        }

        $html .= '</tr>
  </thead>';

        $html .= '<tbody>';

        $sno = 1; // Serial number initialization


        $record = [];

        // Loop through each row in the $tabulation result
        foreach ($tabulation as $row) {

            // Initialize the array for the student if not already done
            if (!isset($record[$row->student_id])) {
                $record[$row->student_id] = [];
            }

            // Add the current row to the respective student_id's array
            $record[$row->student_id][] = [
                'semester_id' => $row->semester_id,
                'semester_name' => $row->semester_name,
                'reg_no' => $row->reg_no,
                'student_name' => $row->student_name,
                'sgpa' => $row->sgpa,
                'marks' => $row->marks,
                'written_test' => $row->written_test,
                'enrollment' => $row->enrollment,
                'father_name' => $row->father_name
            ];
        }

        // You can now access the student records grouped by their student_id
        //dd($record);

        // Loop through each student
        foreach ($record as $student_id => $semesters) {
            // Initialize variables to store semester data
            $marks = [];
            $obt_marks = 0;
            $gpa = [];
            $total_marks = [];
            $total_mark = 0;
            $total_gpa = 0;
            $total_credit_hours = 0;

            // Collect semester-wise data
            for ($i = 1; $i <= $total_no_semesters; $i++) {

                $marks[$i] = 0;  // Default to 0 if no data for the semester
                $gpa[$i] = 0;    // Default GPA to 0
                $total_marks[$i] = 0;

                foreach ($semesters as $semester) {
                    if ($semester['semester_name'] == $roman_semesters[$i] . " Semester") {
                        $marks[$i] = $semester['marks'];
                        $gpa[$i] = $semester['sgpa'];
                        $total_marks[$i] = $semester['written_test'];
                        $total_mark += $semester['written_test'];
                        $obt_marks += $semester['marks'];
                        $total_gpa += $semester['sgpa'];
                        $total_credit_hours++;
                    }
                }
            }

            // Calculate CGPA
            //$cgpa = ($total_credit_hours > 0) ? round($total_gpa / $total_credit_hours, 2) : 0;
            $cgpa = DB::table('cgpa_students_excluding_f')->select('cgpa')->where('student_id', $student_id)->first();

            // Add a row for each student
            $html .= '<tr>
        <td rowspan="2" style="text-align: center;">' . $sno++ . '</td>
        <td rowspan="2">' . $semesters[0]['enrollment'] . '</td>
        <td rowspan="2">' . $student_id . '</td>
        <td rowspan="2">' . $semesters[0]['student_name'] . '</td>
        <td rowspan="2">' . $semesters[0]['father_name'] . '</td>';

            // Add semester-wise marks and GPA
            for ($i = 1; $i <= $total_no_semesters; $i++) {
                $html .= '<td colspan="2" style="text-align: center;">' . $marks[$i] . '</td><td rowspan="2">' . $gpa[$i] . '</td>';
            }

            $html .= '<td style="text-align: center;">' . $obt_marks . '</td>
        <td rowspan="2">' . $cgpa->cgpa . '</td>
        <td rowspan="2">';

            $approvalCheck = DB::table('tabulation_hierarchy')->where('student_id', $student_id)->first();

            //dd($approvalCheck);
            //dd($student_id, $approvalCheck->dean_status, $approvalCheck->dean_id, $emp_id);

            if ($approvalCheck->dean_status == 'Pending' && $approvalCheck->dean_id == $emp_id) {
                $html .= '<button class="btn btn-success btn-sm" onclick="tabulationApprovalDean(this);"><i class="fa fa-check"></i></button>
                          <button class="btn btn-danger btn-sm" onclick="tabulationRejectDean(this);"><i class="fa fa-times"></i></button>';
            } elseif ($approvalCheck->controller_status == 'Pending' && $approvalCheck->controller_id == $emp_id) {
                $html .= '<button class="btn btn-success btn-sm" onclick="tabulationApprovalController(this);"><i class="fa fa-check"></i></button>
                          <button class="btn btn-danger btn-sm"  onclick="tabulationRejectController(this);"><i class="fa fa-times"></i></button>';
            } elseif ($approvalCheck->vc_status == 'Pending' && $approvalCheck->vc_id == $emp_id) {
                $html .= '<button class="btn btn-success btn-sm" onclick="tabulationApprovalVc(this);"><i class="fa fa-check"></i></button>
                         <button class="btn btn-danger btn-sm"  onclick="tabulationRejectVc(this);"><i class="fa fa-times"></i></button>';
            }

            $html .= '</td>
        </tr><tr>';
            // Add total marks and CGPA
            for ($i = 1; $i <= $total_no_semesters; $i++) {
                $html .= '<td colspan="2" style="text-align: center;">' . $total_marks[$i] . '</td>';
            }

            $html .= '<td style="text-align: center;">' . $total_mark . '</td></tr>';
        }

        $html .= '</tbody></table>';

        return $html;
    }



    /*public function postedSessionalExamSheetApprovalSearch(Request $request){
        $emp_id = $request->input('emp_id');
        $student_id = $request->input('student_id');
        $offer_no = $request->input('offer_no');
        $course_id = $request->input('course_id');

        $post['dean_status'] = 'Approved';
        $post['dean_approval_date'] = date('Y-m-d');
        $post['registrar_emp_id'] = '1004736';
        $post['registrar_status'] = 'Pending';

        DB::table('sessional_exams_approval')
            ->where('student_id', $student_id)
            ->where('dean_id', $emp_id)
            ->where('offer_no', $offer_no)
            ->update($post);

        return 'Y';
    }*/


    public function postedSessionalExamSheetApprovalDean(Request $request)
    {
        $emp_id = $request->input('emp_id');
        $student_id = $request->input('student_id');
        $offer_no = $request->input('offer_no');
        $course_id = $request->input('course_id');

        $post['dean_status'] = 'Approved';
        $post['DEAN_APPROVAL_DATE'] = date('Y-m-d');
        $post['REGISTRAR_EMP_ID'] = '1004736';
        $post['REGISTRAR_STATUS'] = 'Pending';

        DB::table('sessional_exams_approval')
            ->where('student_id', $student_id)
            ->where('dean_emp_id', $emp_id)
            ->where('offer_no', $offer_no)
            ->where('course_id', $course_id)
            ->update($post);

        return 'Y';
    }


    public function postedSessionalExamSheetRejectDean(Request $request)
    {
        $emp_id = $request->input('emp_id');
        $student_id = $request->input('student_id');
        $offer_no = $request->input('offer_no');
        $course_id = $request->input('course_id');

        $post['dean_status'] = 'Reject';
        $post['dean_approval_date'] = date('Y-m-d');
        $post['final_status'] = 'Reject';

        DB::table('sessional_exams_approval')
            ->where('student_id', $student_id)
            ->where('dean_emp_id', $emp_id)
            ->where('offer_no', $offer_no)
            ->where('course_id', $course_id)
            ->update($post);

        return 'Y';
    }


    public function postedSessionalExamSheetApprovalRegistrar(Request $request)
    {
        $emp_id = $request->input('emp_id');
        $student_id = $request->input('student_id');
        $offer_no = $request->input('offer_no');
        $course_id = $request->input('course_id');

        $checkOfferNoLaw = DB::select("select * from all_offerings where offer_no = '$offer_no' and faculty_id = '7'");

        $post['registrar_status'] = 'Approved';
        $post['REGISTRAR_APPROVAL_DATE'] = date('Y-m-d');
        $post['FINAL_STATUS'] = 'Approved';

        DB::table('sessional_exams_approval')
            ->where('student_id', $student_id)
            ->where('registrar_emp_id', $emp_id)
            ->where('offer_no', $offer_no)
            ->where('course_id', $course_id)
            ->update($post);

        $record = DB::table('sessional_exams_approval')
            ->select('student_id', 'course_id', 'offer_no', 'exam_date', 'total_marks', 'obtained_marks', 'activity_rowid', 'old_obtained_marks')
            ->where('student_id', $student_id)
            ->where('offer_no', $offer_no)
            ->where('course_id', $course_id)
            ->where('final_status', 'Approved')
            ->get();
        $obtained_marks = 0;
        $totalMarks = 0;
        foreach ($record as $item) {
            $obtained_marks = $item->obtained_marks;
            $student_id_2 = $item->student_id;
            $offer_no_2 = $item->offer_no;
            $course_id_2 = $item->course_id;
            $activity_rowid = $item->activity_rowid;
            /*echo "<pre>";
            print_r($item);*/

            $totalMarks += $obtained_marks;


            if (count($checkOfferNoLaw) == 0) {
                DB::statement("UPDATE sessional_exams SET obtained_marks = '$obtained_marks' WHERE student_id = '$student_id' AND offer_no = '$offer_no_2' AND course_id = '$course_id_2' AND activity_rowid = '$activity_rowid' ");
            }

        }


        DB::statement("UPDATE students_exams SET written_test_obt = '$totalMarks' WHERE student_id = '$student_id' AND offer_no = '$offer_no' AND course_id = '$course_id_2' ");


        return 'Y';
    }


    public function postedSessionalExamSheetRejectRegistrar(Request $request)
    {
        $emp_id = $request->input('emp_id');
        $student_id = $request->input('student_id');
        $offer_no = $request->input('offer_no');
        $course_id = $request->input('course_id');

        $post['registrar_status'] = 'Reject';
        $post['REGISTRAR_APPROVAL_DATE'] = date('Y-m-d');
        $post['final_status'] = 'Reject';

        DB::table('sessional_exams_approval')
            ->where('student_id', $student_id)
            ->where('registrar_emp_id', $emp_id)
            ->where('offer_no', $offer_no)
            ->where('course_id', $course_id)
            ->update($post);

        return 'Y';
    }


    public function postedSessionalExamSheetApprovalController(Request $request)
    {
        $emp_id = $request->input('emp_id');
        $student_id = $request->input('student_id');
        $offer_no = $request->input('offer_no');
        $course_id = $request->input('course_id');


        $post['controller_status'] = 'Approved';
        $post['controller_approval_date'] = date('Y-m-d');
        $post['FINAL_STATUS'] = 'Approved';

        DB::table('sessional_exams_approval_dean')
            ->where('student_id', $student_id)
            ->where('controller_emp_id', $emp_id)
            ->where('offer_no', $offer_no)
            ->where('course_id', $course_id)
            ->update($post);

        $record = DB::table('sessional_exams_approval_dean')
            ->select('student_id', 'course_id', 'offer_no', 'exam_date', 'total_marks', 'obtained_marks', 'activity_rowid', 'old_obtained_marks')
            ->where('student_id', $student_id)
            ->where('offer_no', $offer_no)
            ->where('course_id', $course_id)
            ->where('controller_emp_id', $emp_id)
            ->where('final_status', 'Approved')
            ->get();
        $obtained_marks = 0;
        $totalMarks = 0;
        foreach ($record as $item) {
            $obtained_marks = $item->obtained_marks;
            $student_id_2 = $item->student_id;
            $offer_no_2 = $item->offer_no;
            $course_id_2 = $item->course_id;
            $activity_rowid = $item->activity_rowid;
            /*echo "<pre>";
            print_r($item);*/

            $totalMarks += $obtained_marks;

            DB::statement("UPDATE sessional_exams SET obtained_marks = '$obtained_marks' WHERE student_id = '$student_id' AND offer_no = '$offer_no_2' AND course_id = '$course_id_2' AND activity_rowid = '$activity_rowid' ");

        }

        DB::statement("UPDATE students_exams SET written_test_obt = '$totalMarks' WHERE student_id = '$student_id' AND offer_no = '$offer_no' AND course_id = '$course_id_2' ");

        return 'Y';
    }


    public function postedSessionalExamSheetRejectController(Request $request)
    {
        $emp_id = $request->input('emp_id');
        $student_id = $request->input('student_id');
        $offer_no = $request->input('offer_no');
        $course_id = $request->input('course_id');

        $post['controller_status'] = 'Reject';
        $post['controller_approval_date'] = date('Y-m-d');
        $post['final_status'] = 'Reject';

        DB::table('sessional_exams_approval_dean')
            ->where('student_id', $student_id)
            ->where('controller_emp_id', $emp_id)
            ->where('offer_no', $offer_no)
            ->where('course_id', $course_id)
            ->update($post);

        return 'Y';
    }




    public function attRestricationAdmitCard()
    {

        $emp_id = Auth::user()->emp_id;


        $offer_type = DB::select("select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type1,
       to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual union all select
       to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type1,
       to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual union all select
       to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type1,
       to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual union all select
       'Spring-'||to_char(sysdate,'YYYY') type1,
       'Spring-'||to_char(sysdate,'YYYY') type2 from dual union all
       select 'Summer-'||to_char(sysdate,'YYYY'),
       'Summer-'||to_char(sysdate,'YYYY') from dual union all
       select 'Fall-'||to_char(sysdate,'YYYY'),'Fall-'||to_char(sysdate,'YYYY') from dual");

        $project = DB::select("select project,project_id
                                                            from projects
                                                            where project_id in (select project_id from table(populate_projects('$emp_id')))
                                                            order by project_id");

        $faculty = DB::select("select faculty,faculty_id
                                                       from faculties
                                                       where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                                       order by faculty_id");

        //        $input=$request->all();
//        dd($input);
        return view('examination.attendance_restriction_admit_card.att_restriction_admitcard')->with(['project' => $project, 'faculty' => $faculty, 'offer_type' => $offer_type]);
    }



    public function attRestricationAdmitCardPost(Request $request)
    {
        $input = $request->all();
        //dd($input['project_id']);

        $std_admitcard = DB::select("select
ROWIDTOCHAR(ROWID) as id,
OFFER_ID,
REG_START_DATE,
REG_END_DATE,
EVALUATION_DATE,
ACTIVITY_END_DATE,
Req_Attendance_Per,
SHOW_ROOM_IN_ADMITCARD,
(select nvl(program_short_name,program_name) from programs where program_id=a.program_id) program
from COURSE_OFFERING a
where offer_type='" . $input['offer_type'] . "'
and   project_id='" . $input['project_id'] . "'
and   program_id in (select program_id from programs where faculty_id='" . $input['faculty_id'] . "')
");
        //dd($std_admitcard);


        $data = '';

        foreach ($std_admitcard as $key => $row) {
            $data .= '<tr>';

            $data .= '
                      <td>' . $row->offer_id . '</td>
                      <td>' . $row->program . '</td>
                      <td>' . date('d-M-Y', strtotime($row->reg_start_date)) . '</td>
                      <td>' . date('d-M-Y', strtotime($row->reg_end_date)) . '</td>
                      <td>' . date('d-M-Y', strtotime($row->evaluation_date)) . '</td>
                      <td>' . date('d-M-Y', strtotime($row->activity_end_date)) . '</td>

                      <td><input type="text" name="admitcard[' . $key . '][req_attendance_per]" value="' . $row->req_attendance_per . '"></td>

                     <td><select name="admitcard[' . $key . '][show_room_in_admitcard]" class="form-control custom-select">';

            if ($row->show_room_in_admitcard == '') {
                $data .= '<option value="" selected>Select</option>
                            <option value="No">No</option>
                          <option value="Yes">Yes</option>';
            } elseif ($row->show_room_in_admitcard == 'Yes') {
                $data .= '<option value="Yes" selected>Yes</option>';
                $data .= '<option value="Yes">Yes</option>';
            } else {
                $data .= '<option value="No" selected>No</option>';
                $data .= '<option value="Yes">Yes</option>';

            }

            $data .= '</select></td>';

            $data .= '<td><button type="button" class="btn btn-primary" onclick="admitcardData(this)">Update</button></td>';

            $data .= '</tr>';
        }

        return $data;

    }


    public function attRestricationAdmitCardDataPost(Request $request)
    {
        $input = $request->all();

        $data = DB::update("UPDATE course_offering SET req_attendance_per = '" . $input['percentage_value'] . "', show_room_in_admitcard = '" . $input['show_room_value'] . "'
        WHERE offer_id='" . $input['offer_id'] . "' ");


        $std_admitcard = DB::select("select
ROWIDTOCHAR(ROWID) as id,
OFFER_ID,
REG_START_DATE,
REG_END_DATE,
EVALUATION_DATE,
ACTIVITY_END_DATE,
Req_Attendance_Per,
SHOW_ROOM_IN_ADMITCARD,
(select nvl(program_short_name,program_name) from programs where program_id=a.program_id) program
from COURSE_OFFERING a
where offer_type='" . $input['offer_type'] . "'
and   project_id='" . $input['project_id'] . "'
and   program_id in (select program_id from programs where faculty_id='" . $input['faculty_id'] . "')
");
        //dd($std_admitcard);


        $data = '';

        foreach ($std_admitcard as $key => $row) {
            $data .= '<tr>';

            $data .= '
                      <td>' . $row->offer_id . '</td>
                      <td>' . $row->program . '</td>
                      <td>' . date('d-M-Y', strtotime($row->reg_start_date)) . '</td>
                      <td>' . date('d-M-Y', strtotime($row->reg_end_date)) . '</td>
                      <td>' . date('d-M-Y', strtotime($row->evaluation_date)) . '</td>
                      <td>' . date('d-M-Y', strtotime($row->activity_end_date)) . '</td>

                      <td><input type="text" name="admitcard[' . $key . '][req_attendance_per]" value="' . $row->req_attendance_per . '"></td>

                     <td><select name="admitcard[' . $key . '][show_room_in_admitcard]" class="form-control custom-select">';

            if ($row->show_room_in_admitcard == '') {
                $data .= '<option value="" selected>Select</option>
                            <option value="No">No</option>
                          <option value="Yes">Yes</option>';
            } elseif ($row->show_room_in_admitcard == 'Yes') {
                $data .= '<option value="Yes" selected>Yes</option>';
                $data .= '<option value="Yes">Yes</option>';
            } else {
                $data .= '<option value="No" selected>No</option>';
                $data .= '<option value="Yes">Yes</option>';

            }


            $data .= '</select></td>';

            $data .= '<td><button type="button" class="btn btn-primary" onclick="admitcardData(this)">Update</button></td>';

            $data .= '</tr>';
        }

        return $data;

    }

    public function reqAttainmentPer()
    {

        $req_attainment = DB::select('select ROWIDTOCHAR(ROWID) as id ,ATTAINMENT_PER from REQUIRED_ATTAINMENT_PER');
        //dd($req_attainment[0]->attainment_per);
        return view('attainment_reports.req_attainment_per')->with(['req_attainment' => $req_attainment]);
    }


    public function reqAttainmentPerPost(Request $request)
    {

        $input = $request->all();
        //dd($input['attainment_per_id']);
        $req_attainment_update = DB::statement("update required_attainment_per set attainment_per='" . $input['attainment_per'] . "' where  ROWIDTOCHAR(ROWID)='" . $input['attainment_per_id'] . "' ");
        //dd($req_attainment[0]->attainment_per);
        return redirect('req/attainment/per')->with(['success' => 'Attainment Per update successfully !']);
    }


    public function offered_courses_attainment_sheets()
    {

        $offer_type = DB::select("select year a,year b from offer_types order by to_number(substr(year,-5)) desc,sno");

        $emp_id = Auth::user()->emp_id;
        $projects_list = DB::select("select project,project_id
                                                            from projects
                                                            where project_id in (select project_id from table(populate_projects('$emp_id')))
                                                            order by project_id");

        $faculty = DB::select("select faculty,faculty_id
                                                       from faculties
                                                       where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                                       order by faculty_id");
        $attainment_per = DB::select("select attainment_per from required_attainment_per");
        $offered_list = [];
        $offer_id = "";
        $r_project_id = "";
        $r_offer_type = "";
        $r_faculty = "";
        $r_dept = "";
        //$req_attainment=DB::select('select ROWIDTOCHAR(ROWID) as id ,ATTAINMENT_PER from REQUIRED_ATTAINMENT_PER');
        //dd($req_attainment[0]->attainment_per);
        return view('attainment_reports.offered_courses_attainment_sheets')->with([
            'projects' => $projects_list,
            'faculties' => $faculty,
            'offer_type' => $offer_type,
            'offered_list' => $offered_list,
            'offer_id' => $offer_id,
            'r_project_id' => $r_project_id,
            'r_offer_type' => $r_offer_type,
            'r_faculty' => $r_faculty,
            'r_dept' => $r_dept,
            'attainment_per' => $attainment_per
        ]);
    }

    public function offered_courses_program(Request $request)
    {
        $input = $request->all();

        $program = DB::select("select Program_name||' ('||program_short_name||')' as program,program_id
from programs
where program_status='Active'
and (department_id='" . $input['dept_id'] . "' or '" . $input['dept_id'] . "' is null)
order by 1");
        //dd($program);
        $prog = '<option value="">Choose a Program</option>';
        foreach ($program as $p) {
            $prog .= '<option value="' . $p->program_id . '">' . $p->program . '</option>';
        }

        return $prog;

    }
    public function offered_courses_attainment_sheet_data(Request $request)
    {

        $input = $request->all();

        $offer_courses_attainment = DB::select("select
course_id,
(select course_title from courses where course_id=a.course_id) as course_title,
(select credit_hrs from courses where course_id=a.course_id) as Credit_Hours,
emp_id,
Teacher,
offer_id,
a.offer_no,
a.offer_type,
nvl(result_status,'Pending') as result_status,
'Simple Result Sheet'  as  Print_Simple_Sheet,
'OBE Sheet A4 Size'    as  Print_A4_Sheet,
'OBE Sheet Legal Size' as  Print_Legal_Sheet,
'CQI Sheet' as Print_CQI_sheet
from all_offerings a
where offer_type='" . $input['offer_type'] . "'
and project_id='" . $input['project'] . "'
and faculty_id='" . $input['faculty'] . "'
and (department_id='" . $input['dept'] . "' or '" . $input['dept'] . "' is null)
and program_id='" . $input['prog'] . "'
order by course_title,teacher,offer_no");
        //dd($offer_courses_attainment);
        $data = '';
        foreach ($offer_courses_attainment as $key => $su) {
            //dd($su);

            $data .= '<tr>
                                    <td>' . ++$key . '</td>
                                    <td>' . $su->course_title . '</td>
                                    <td>' . $su->teacher . '</td>
                                    <td>' . $su->credit_hours . '</td>
                                    <td>' . $su->offer_no . '</td>
                                    <td>' . $su->result_status . '</td>
                                    <td><a class="btn btn-outline-success" target="_blank" href="' . url('/print/non/obe/sheet/' . $su->offer_no . '/' . $su->course_id . '/' . $su->offer_type) . '">' . $su->print_simple_sheet . '</a></td>
                                    <td><a class="btn btn-outline-success" target="_blank" href="' . url('/print/obe/sheet/A4size/' . $su->offer_no . '/' . $su->course_id . '/' . $su->offer_type) . '">' . $su->print_a4_sheet . '</a></td>
                                    <td><a class="btn btn-outline-success" target="_blank" href="' . url('/print/obe/sheet/A4size/' . $su->offer_no . '/' . $su->course_id . '/' . $su->offer_type) . '">' . $su->print_legal_sheet . '</a></td>
                                    <td><a class="btn btn-outline-success" target="_blank" href="' . url('/print/CQI/form/' . $su->offer_no . '/' . $su->course_id . '/' . $su->offer_type) . '">' . $su->print_cqi_sheet . '</a></td>

                                </tr>';
        }

        return $data;


    }

    // ================================================== sa start ========================
    // public function generateReport(Request $request)
    // {
    //     $baseUrl = "http://cms.hamdard.edu.pk:8889/reports/rwservlet?login1&destype=CACHE&desformat=PDF";

    //     $params = [
    //         'report' => "d:/CMS/Reports/OBE/" . $request->report_path,
    //         'vtvidvu' => $request->vtvidvu,
    //         'v_project_id' => $request->v_project_id,
    //         'v_faculty_id' => $request->v_faculty_id,
    //         'v_department_id' => $request->v_department_id,
    //         'v_program_id' => $request->v_program_id,
    //         'v_offer_type' => $request->v_offer_type,
    //     ];

    //     if ($request->v_class_code_id) {
    //         $params['v_class_code_id'] = $request->v_class_code_id;
    //     }

    //     if ($request->v_plo_outcome !== null) {
    //         $params['v_plo_outcome'] = $request->v_plo_outcome;
    //     }

    //     $query = http_build_query($params);
    //     return redirect()->away($baseUrl . '&' . $query);
    // }

    public function reportViewer(Request $request)
    {
        $report = $request->get('report');
        $class = $request->get('class');
        $plo = $request->get('plo');
        $project = $request->get('v_project_id');
        $faculty = $request->get('v_faculty_id');
        $dept = $request->get('v_department_id');
        $prog = $request->get('v_program_id');
        $offer_type = $request->get('v_offer_type');

        $token = DB::table('clo_session')->pluck('key')->first();

        // Build external report URL
        $url = 'http://cms.hamdard.edu.pk:8889/reports/rwservlet?login1&destype=CACHE&desformat=PDF' .
            '&report=d:/CMS/Reports/OBE/' . $report .
            '&vtvidvu=' . $token .
            '&v_project_id=' . $project .
            '&v_faculty_id=' . $faculty .
            '&v_department_id=' . $dept .
            '&v_program_id=' . $prog .
            '&v_offer_type=' . $offer_type;

        if (!empty($class)) {
            $url .= '&v_class_code_id=' . $class;
        } elseif (in_array($report, ['Batch_Wise_PLO_Attainment.rep', 'Batch_Wise_PLO_Attainment_In_Specific_Semester.rep'])) {
            $url .= '&v_class_code_id=';
        }

        if (!empty($plo)) {
            $url .= '&v_plo_outcome=' . $plo;
        } elseif ($report == 'Student_List_Fail_To_Acheive_PLO.rep') {
            $url .= '&v_plo_outcome=';
        }

        // Fetch the PDF content
        $response = Http::withoutVerifying()->get($url);

        if ($response->successful()) {
            return response($response->body(), 200)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'inline; filename="' . $report . '.pdf"');
        } else {
            abort(404, 'Report not found.');
        }
    }


    // public function getBatchesByProgram(Request $request)
    // {
    //     dd($request->all);
    //     $programId = $request->input('program_id');

    //     // Hardcoded project_id = 1 (as per your requirement)
    //     $batches = DB::table('main_class_codes')
    //                 ->select('class_code_id', 'class_code')
    //                 ->where('project_id', 1)
    //                 ->where('program_id', $programId)
    //                 ->orderBy('class_code_id')
    //                 ->get();

    //     return response()->json($batches);
    // }


    public function get_batches_by_program(Request $request)
    {
        // dd($request->all());

        $input = $request->all();

        $batches = DB::select("
            SELECT class_code || ' (' || class_code_id || ')' AS batch_name, class_code_id
            FROM main_class_codes
            WHERE project_id = '" . $input['project'] . "'
            AND program_id = '" . $input['program_id'] . "'
            ORDER BY class_code_id
        ");
        // dd($batches);

        $batchOptions = '<option value="0">- Select -</option>';
        foreach ($batches as $batch) {
            $batchOptions .= '<option value="' . $batch->class_code_id . '">' . $batch->batch_name . '</option>';
        }

        return $batchOptions;
    }



    // ================================================== sa start ========================

    public function ploAttainmentReports()
    {

        $offer_type = DB::select("select year a,year b from offer_types order by to_number(substr(year,-5)) desc,sno");

        $emp_id = Auth::user()->emp_id;
        $projects_list = DB::select("select project,project_id
                                                            from projects
                                                            where project_id in (select project_id from table(populate_projects('$emp_id')))
                                                            order by project_id");

        $faculty = DB::select("select faculty,faculty_id
                                                       from faculties
                                                       where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                                       order by faculty_id");

        $attainment_per = DB::select("select attainment_per from required_attainment_per");


        $offered_list = [];
        $offer_id = "";
        $r_project_id = "";
        $r_offer_type = "";
        $r_faculty = "";
        $r_dept = "";



        return view('attainment_reports.plo_attainment_reports')->with([
            'projects' => $projects_list,
            'faculties' => $faculty,
            'offer_type' => $offer_type,
            'offered_list' => $offered_list,
            'offer_id' => $offer_id,
            'r_project_id' => $r_project_id,
            'r_offer_type' => $r_offer_type,
            'r_faculty' => $r_faculty,
            'r_dept' => $r_dept,
            'attainment_per' => $attainment_per
        ]);
        ;
    }

    public function getprogramData(Request $request)
    {
        // dd()
        $program = DB::table('programs')->where('program_id', $request->id)->pluck('obe_type')->first();
        $pos = DB::table('po_description')->where('po_type', $program)->get();

        return response()->json([
            'pos' => $pos
        ]);
    }
    public function courseWisePLOAttainmentReports($offer_type, $project, $faculty, $dept, $prog)
    {
        $data = DB::select("SELECT a.offer_no,
                           a.course_id,
                           a.course_title,
                           a.course_code,
                           a.credit_hrs,
                           a.plo_outcomes AS outcomes,
                           ROUND(CASE WHEN a.reg_students > 0 THEN a.acheived / a.reg_students * 100 ELSE 0 END, 2) AS attainment_Per,
                           s.semester_name AS semester,
                           e.emp_name AS Teacher
                    FROM Individual_Course_PLO_Outcomes a
                    LEFT JOIN course_offering_detail cod ON a.offer_no = cod.offer_no
                    LEFT JOIN semesters s ON cod.semester_id = s.semester_id
                    LEFT JOIN employees e ON cod.emp_id = e.emp_id
                    WHERE a.offer_no IN (SELECT offer_no
                                         FROM all_offerings
                                         WHERE project_id = '" . $project . "'

                                         AND (department_id = '" . $dept . "' OR department_id IS NULL)
                                         AND program_id = '" . $prog . "'
                                         AND offer_type = '" . $offer_type . "')
                    ORDER BY a.course_title");

        $faculty = DB::select("select * from faculties where faculty_id='" . $faculty . "'");

        $department = DB::select("select * from departments where department_id='" . $dept . "' ");

        $ploData = [];

        foreach ($data as $row) {

            $offer_no = $row->offer_no;
            $ploData[$offer_no][] = [
                'course_id' => $row->course_id,
                'course_title' => $row->course_title,
                'course_code' => $row->course_code,
                'credit_hrs' => $row->credit_hrs,
                'outcomes' => $row->outcomes,
                'attainment_per' => $row->attainment_per,
                'offer_no' => $row->offer_no,
                'semester' => $row->semester, 
                'teacher' => $row->teacher,   
            ];
        }
    $program_names = DB::select("select * from programs where program_id='" . $prog . "'");

   $pdf = new CustomTCPDF('L', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

$pdf->SetAuthor('HAMDARD UNIVERSITY');
$pdf->SetTitle('Course Wise PLO Attainment');
$pdf->SetSubject('Course PLO Report');
$pdf->SetKeywords('TCPDF, PDF, report');

$pdf->headerDataArray = [
    'faculty' => $faculty[0]->faculty ?? '',
    'program' => $program_names[0]->program_name ?? '',
    'semester' => $offer_type,
];

$pdf->setPrintHeader(true);
$pdf->setPrintFooter(false);
$pdf->SetPageOrientation('L');
$pdf->SetMargins(PDF_MARGIN_LEFT, 45, PDF_MARGIN_RIGHT);
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

$pdf->AddPage();

$usedPLOs = [];

foreach ($ploData as $rows) {
    foreach ($rows as $item) {
        if (!empty($item['outcomes'])) {
            $usedPLOs[$item['outcomes']] = true;
        }
    }
}

$usedPLOs = array_keys($usedPLOs);

usort($usedPLOs, function ($a, $b) {
    return intval(str_replace('PLO-', '', $a)) - intval(str_replace('PLO-', '', $b));
});


$ploTotals = [];
$ploCounts = [];

foreach ($ploData as $key => $row) {
    $ploMatch = [];
    foreach ($row as $item) {
        $ploMatch[$item['outcomes']] = $item['attainment_per'];
    }

    // Collect totals
    foreach ($usedPLOs as $plo) {
        if (isset($ploMatch[$plo])) {
            if (!isset($ploTotals[$plo])) {
                $ploTotals[$plo] = 0;
                $ploCounts[$plo] = 0;
            }
            $ploTotals[$plo] += $ploMatch[$plo];
            $ploCounts[$plo]++;
        }
    }
}

$tbl = '
<style>
    table {
        width: 100%;
        border-collapse: collapse;
        font-family: "Times New Roman", Times, serif;
        font-size: 9pt;
    }
    
    tbody {
        display: table-row-group;
    }
    tr {
    
        page-break-inside: avoid;
    }
    th {
        border: 0.5px solid #000;
        background-color: #e6e6e6;
        padding: 4px;
        text-align: center;
        font-weight: bold;
        vertical-align: middle;
    }
    td {
        border: 0.5px solid #000;
        padding: 3px 4px;
        text-align: center;
        vertical-align: middle;
    }
    .course-title {
        text-align: left;
        padding-left: 5px;
    }
    .plo-cell {
        font-weight: bold;
        line-height: 1.4;
    }
    tfoot td {
        border: 0.5px solid #000;
        background-color: #e6e6e6;
        text-align: center;
        padding: 4px;
    }
</style>
';

$rowCount = 0;
$sNo = 0;
$tbl .= '<table>';
$tbl .= '<tr>
<th style="width:3.2%;">S.No</th>
<th style="width:7%;">Course Code</th>
<th style="width:22%;">Course Title</th>
<th style="width:4.1%;">Credit</th>
<th style="width:5%;">Offer No</th>
<th style="width:3%;">Sem</th>';

foreach ($usedPLOs as $plo) {
    $tbl .= '<th style="width: 4.8%;">' . $plo . '</th>';
}
$tbl .= '</tr><tbody>';

foreach ($ploData as $key => $row) {
    if ($rowCount > 0 && $rowCount % 16 === 0) {
        
        $tbl .= '</tbody></table>';
        $tbl .= '<table>';
        $tbl .= '<tr>
        <th style="width:3.2%;">S.No</th>
        <th style="width:7%;">Course Code</th>
        <th style="width:22%;">Course Title</th>
        <th style="width:4.1%;">Credit</th>
        <th style="width:5%;">Offer No</th>
        <th style="width:3%;">Sem</th>';
        foreach ($usedPLOs as $plo) {
            $tbl .= '<th style="width: 4.8%;">' . $plo . '</th>';
        }
        $tbl .= '</tr><tbody>';
    }

    $tbl .= '<tr>';
    $tbl .= '<td style="width:3.2%;"><span style="font-weight:normal;">' . ++$sNo . '</span></td>';
    $tbl .= '<td style="width:7%;"><span style="font-weight:normal;">' . $row[0]['course_code'] . '</span></td>';
    $tbl .= '<td class="course-title" style="font-weight:normal;width:22%;">' . $row[0]['course_title'] . '</td>';
    $tbl .= '<td style="font-weight:normal;width:4.1%;">' . $row[0]['credit_hrs'] . '</td>';
    $tbl .= '<td style="font-weight:normal;width:5%;">' . $key . '</td>';
    $tbl .= '<td style="font-weight:normal;width:3%;">' . $row[0]['semester'] . '</td>';

    $ploMatch = [];
    foreach ($row as $item) {
        $ploMatch[$item['outcomes']] = $item['attainment_per'];
    }

    foreach ($usedPLOs as $plo) {
        if (isset($ploMatch[$plo]) && $ploMatch[$plo] < 50) {
            $tbl .= '<td style="width:4.8%; background-color:#a3a3a3;">';
            $tbl .= '<strong style="color:red;">N</strong><br><span style="color:red;font-weight:normal;">' . $ploMatch[$plo] . '</span>';
        } else {
            $tbl .= '<td style="width:4.8%;">';
            if (isset($ploMatch[$plo])) {
                $tbl .= '<strong>Y</strong><br><span style="font-weight:normal;">' . $ploMatch[$plo] . '</span>';
            } else {
                $tbl .= '-';
            }
        }
        $tbl .= '</td>';
    }

    $tbl .= '</tr>';
    $rowCount++;
}

$tbl .= '</tbody></table>'; 




$tbl .= '<table><tfoot><tr>
    <td colspan="6" style="text-align:right; font-weight:bold;width:44.3%;">Average</td>';

foreach ($usedPLOs as $plo) {
    if (!empty($ploCounts[$plo])) {
        $average = round($ploTotals[$plo] / $ploCounts[$plo], 2);
        $tbl .= '<td style="font-weight:bold;width: 4.8%;">' . round($average) . '</td>';
    } else {
        $tbl .= '<td style="width: 4.8%;">-</td>';
    }
}

$tbl .= '</tr></tfoot></table>';


$pdf->SetXY(8, 45);
$pdf->writeHTML($tbl, true, false, false, false, '');

$signatureHTML = '
<br><br>
<div nobr="true">
<table style="width:100%; font-family:Times New Roman, serif; font-size:11pt; text-align:center;">
    <tr>
        <td style="width:50%;">
            ___________________<br>
            <strong>Chairperson</strong>
        </td>
        <td style="width:50%;">
            ___________________<br>
            <strong>Dean</strong>
        </td>
    </tr>
</table>
</div>
';

$pdf->SetXY(120, 164);
$pdf->writeHTML($signatureHTML, true, false, false, false, '');


$u = 'sda';
$pdf->Output('HU-' . $u . '.pdf', 'I');

    }

    public function studentPLOAttainmentReports(Request $request)
    {
        $offer_type = $request->offer_type;
        $project = $request->project;
        $faculty = $request->faculty;
        $dept = $request->dept;
        $prog = $request->prog;
        dd($request->offer_type);

    }


    public function studentCourseEvaStatisticReport(Request $request)
    {
        $offer_type = $request->offer_type;
        $project = $request->project;
        $faculty = $request->faculty;
        $prog = $request->prog;

        $program_detail = DB::table('all_offerings')
            // ->join('departments','departments.department_id','=','all_offerings.department_id')
            ->join('projects', 'projects.project_id', '=', 'all_offerings.project_id')
            ->join('faculties', 'faculties.faculty_id', '=', 'all_offerings.faculty_id')
            ->join('faculties', 'faculties.faculty_id', '=', 'all_offerings.faculty_id')
            ->join('courses', 'courses.course_id', '=', 'all_offerings.course_id')
            ->select('all_offerings.*', 'projects.project', 'faculties.faculty', 'courses.course_code')
            ->where('all_offerings.program_id', $prog)
            ->first();

        $query = DB::select("SELECT
    a.student_id,
    se.student_name AS student_name,
    se.student_cell_no AS student_cell_no,
     ( SELECT program_name
        FROM programs
        WHERE faculty_id = '$faculty'
          AND (program_id = '$prog' OR NVL('$prog', 0) = 0)
    ) AS program_name,
    COUNT(a.offer_no) AS total_courses,
   (
    SELECT COUNT(DISTINCT sce.offer_no)
    FROM std_course_eva_statistics sce
    JOIN course_offering co ON sce.offer_id = co.offer_id
    WHERE sce.student_id = a.student_id
      AND sce.status = 'Completed'
      AND co.offer_type = '$offer_type'
      AND co.project_id = '$project'
      AND co.program_id IN (
          SELECT program_id
          FROM programs
          WHERE faculty_id = '$faculty'
            AND (program_id = '$prog' OR NVL('$prog', 0) = 0)
      )
) AS evaluated_courses

FROM
    student_course_reg_report a
JOIN
    students_enrollment_report ser ON ser.student_id = a.student_id
JOIN
    students_enrollment se ON se.student_id = a.student_id
LEFT JOIN
    main_class_codes mcc ON mcc.class_code_id = se.class_code_id
WHERE
    a.base_offer_id IN (
        SELECT offer_id
        FROM course_offering
        WHERE offer_type = '$offer_type'
          AND project_id = '$project'
    )
    AND ser.program_id IN (
        SELECT program_id
        FROM programs
        WHERE faculty_id = '$faculty'
          AND (program_id = '$prog' OR NVL('$prog', 0) = 0)
    )
GROUP BY
    a.student_id, ser.program_id, se.student_name, se.status, se.student_cell_no, mcc.class_code, mcc.semester_id
ORDER BY
    mcc.semester_id
");

        $total_courses = 0;
        $eva_courses = 0;
        $differenceNo = 0;

        $table = '<table border="1" cellspacing="0" cellpadding="5" style="font-size: 12px;">
                    <tr style="background: #000; color:#fff">
                        <td>Student ID</td>
                        <td>Student Name</td>
                        <td>Student Cell No</td>
                        <td>Reg Courses</td>
                        <td>Evaluated Courses</td>
                        <td>Difference Courses</td>
                    </tr>';

        foreach ($query as $item) {
            $difference = $item->total_courses - $item->evaluated_courses;
            $total_courses += $item->total_courses;
            $eva_courses += $item->evaluated_courses;
            $differenceNo += $difference;

            $table .= '<tr>
                            <td>' . $item->student_id . '</td>
                            <td>' . $item->student_name . '</td>
                            <td>' . $item->student_cell_no . '</td>
                            <td align="center">' . $item->total_courses . '</td>
                            <td align="center">' . $item->evaluated_courses . '</td>
                            <td align="center">' . $difference . '</td>
                       </tr>';
        }

        $table .= '<tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td align="center"><strong>' . $total_courses . '</strong></td>
                            <td align="center"><strong>' . $eva_courses . '</strong></td>
                            <td align="center"><strong>' . $differenceNo . '</strong></td>
                       </tr>
                    </table>';

        $data = [
            'pcv' => $table,
            'programs' => $program_detail,
            'programName' => $query[0]->program_name
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.student_course_eva_statistic', $data)->setPaper('a4', 'portrait');


        return $pdf->stream('report.pdf');

    }


    public function studentScroll(Request $request)
    {
        //$query = DB::table('old_sys_scroll')->select('*')->get();
        $query = DB::table('old_sys_scroll')
            ->join('old_sys_degree_title', 'old_sys_scroll.degree_code', '=', 'old_sys_degree_title.code')
            ->select(
                'old_sys_scroll.*',
                'old_sys_degree_title.short_name as short_name',
                'old_sys_degree_title.code as degree_title_code' // Changed alias to avoid conflict
            )
            ->get();
        //dd($query);
        return view('examination.scroll.scroll_student_listing')->with(['table' => $query]);

    }


    public function studentScrollSave(Request $request)
    {
        if (!empty($request->data)) {

            foreach ($request->data as $item) {
                $post['ENROLL_NO'] = $item['enrollment_no'];
                $post['STUDENT_NAME'] = $item['student_name'];
                $post['F_NAME'] = $item['father_name'];
                $post['DOB'] = $item['dob'];
                $post['DEGREE_CODE'] = $item['code'];
                $post['DEGREE_SHORT_NAME'] = $item['d_name'];
                $post['INSTITUTE'] = $item['institute'];
                $post['EXAM_YEAR'] = $item['year'];
                $post['SESSION'] = $item['session'];
                $post['DEGREE_NUMBER'] = $item['d_number'];
                $post['DEGREE_DATE'] = $item['d_date'];
                $post['STATUS'] = $item['status'];
                $post['CONVO_NUMBER'] = $item['convo_number'];
                $post['CONVO_DATE'] = $item['convo_date'];
                $post['CGPA_MARKS'] = $item['cgpa'];
                $post['STD_BATCH'] = $item['student_batch'];
                $post['PRINT_STATUS'] = $item['degree_print'];

                DB::table('STDSCROLL')->insert($post);

            }


        }


        $query = DB::table('STDSCROLL')->select('*')->get();

        $table = '';

        foreach ($query as $row) {
            $table .= '<tr>
                        <td>' . $row['ENROLL_NO'] . '</td>
                        <td>' . $row['STUDENT_NAME'] . '</td>
                        <td>' . $row['F_NAME'] . '</td>
                        <td>' . $row['DOB'] . '</td>
                        <td>' . $row['DEGREE_CODE'] . '</td>
                        <td>' . $row['DEGREE_SHORT_NAME'] . '</td>
                        <td>' . $row['INSTITUTE'] . '</td>
                        <td>' . $row['EXAM_YEAR'] . '</td>
                        <td>' . $row['SESSION'] . '</td>
                        <td>' . $row['DEGREE_NUMBER'] . '</td>
                        <td>' . $row['DEGREE_DATE'] . '</td>
                        <td>' . $row['STATUS'] . '</td>
                        <td>' . $row['CONVO_NUMBER'] . '</td>
                        <td>' . $row['CONVO_DATE'] . '</td>
                        <td>' . $row['CGPA_MARKS'] . '</td>
                        <td>' . $row['STD_BATCH'] . '</td>
                        <td>' . $row['PRINT_STATUS'] . '</td>
                    </tr>';
        }

        return $table;


    }



    public function studentGuestList()
    {

        $std_guest_list = DB::select("select guest_id,
        student_id,
        guest01,
        guest02,
        student_card_no,
        guest01_card_no,
        guest02_card_no,
        guest01_nic,
        guest02_nic
        from students_guest");
        return view('examination.student_convocation.guest_list')->with(['std_guest_list' => $std_guest_list]);

    }


    public function oldStudentDMC()
    {

        return view('examination.student_convocation.student_dmc');

    }

    public function oldStudentDMCAjax(Request $request)
    {
        //dd($request->std_id);
        $std_id = $request->std_id;

        $search_std = DB::select("  select ser.student_id,ser.student_name,ser.father_name,ser.class_code,
         ser.semester,ser.department,ser.faculty,ser.project from students_enrollment_report ser
                                        where ser.student_id='" . $std_id . "'");
        //dd($search_std);

        $html = '<h4><strong>Unofficial DMC</strong></h4><ul>
            <li><a href="' . url('/student/DMC/Unofficial/Combine/Sample2/' . $std_id) . '" target="_blank">Unofficial Combine Sample 2</a></li>
            <li><a href="">Unofficial Combine Sample 3</a></li>
            <li><a href="">Unofficial Combine Sample 4</a></li>
            <li><a href="' . url('/student/academic/history-as-per/curriculum/' . $std_id) . '" target="_blank">Student Academic History as Per Curriculum</a></li>
            <li><a href="">Student Academic History as Per Curriculum updated</a></li>
            </ul>';


        return array($search_std[0], $html);
    }




    public function oldReportSample2(Request $request)
    {



        $student_id = $request->student_id;

        $tot_cr = DB::select("select  nvl(mcc.CREDIT_HRS,0) cr_actual from  main_class_codes mcc where  mcc.CLASS_CODE_ID =
            (select  se.CLASS_CODE_ID from  students_enrollment se  where   se.STUDENT_ID = '$student_id')");

        $cgpa = DB::select(" select cgpa from cgpa_students_excluding_f where student_id='$student_id'");

        // Trial
        //Trial
        //***SET HEADER***
        $userprofile = session()->get('userinfo');
        $login_username = $userprofile->emp_name;
        $data = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
        $std_name = $data->student_name;

        $image_blob = DB::table('students_pictures')
            ->where('student_id', $student_id)
            ->first();
        if (isset($image_blob)) {
            $std_pic = $image_blob->pic;
        } else {
            $std_pic = "";
        }

        PDF::setHeaderCallback(function ($pdf) use ($data, $std_pic, $login_username) {

            PDF::SetFont('times', 'B', 10);
            PDF::Text(70, 0, "UNOFFICIAL ASSESSMENT REPORT");
            PDF::line(70, 4, 132, 4);
            // Set font


            $userutl = public_path("/assets/images/payslip-logo.jpg");


            PDF::Image($userutl, 48, 2, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
            PDF::SetXY(0, 0);

            PDF::SetFont('times', 'B', 13);
            PDF::Text(67, 5, "HAMDARD UNIVERSITY");

            PDF::SetFont('times', '', 10);
            PDF::Text(67, 10, "" . $data->project . "");

            PDF::SetFont('times', '', 10);
            PDF::Text(67, 14, "" . $data->faculty . "");

            PDF::SetFont('times', '', 10);
            PDF::Text(67, 18, "" . $data->program . "");



            // PDF::Text(85, 24, "". isset($get_offer_data_forheading2[0]->exam_type) ? $get_offer_data_forheading2[0]->exam_type : '' ."");
            // PDF::Text(85, 30, "". isset($get_offer_data_forheading[0]->offer_type) ? $get_offer_data_forheading[0]->offer_type : '' .")");
            PDF::SetFont('times', 'B', 10);
            PDF::Text(1, 22, "Enrollment No: " . $data->reg_no . "");
            PDF::Text(1, 27, "Student ID:       (" . $data->student_id . ") ");

            if ($data->gender == "Female") {
                PDF::Text(43, 27, "" . $data->student_name . " D/O " . $data->father_name . "");
            } else {
                PDF::Text(43, 27, "" . $data->student_name . " S/O " . $data->father_name . "");
            }

            PDF::SetFont('times', '', 9);
            PDF::Text(145, 30, "From the Desk of:");
            PDF::SetFont('times', 'B', 9);
            PDF::Text(169, 30, $login_username);

            PDF::SetFont('times', 'B', 13);
            $pdf->Image('@' . $std_pic, 188, 10, 20, 20, '', '', '', false, 300, '', false, false, 0, false, false, false);

            $PgNo = "Page " . PDF::getAliasNumPage() . " of " . PDF::getAliasNbPages();
            PDF::SetFont('times', '', 9);
            PDF::Text(180, 2, " " . $PgNo . " ");

            PDF::SetFont('times', '', 9);
            PDF::Text(170, 6, " " . date('D d M Y') . "");

            PDF::SetFont('times', '', 9);
            PDF::Text(195, 6, "(" . date('h:m a') . ")");

            $pdf->SetY(-500);
            $pdf->SetFont('helvetica', 'I', 8);
            PDF::Cell(517, 1, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
            $style = array(
                'border' => 0,
                'vpadding' => 'auto',
                'hpadding' => 'auto',
                'fgcolor' => array(0, 0, 0),
                'bgcolor' => false, //array(255,255,255)
                'module_width' => 1, // width of a single module in points
                'module_height' => 1 // height of a single module in points
            );
            $code = $data->student_id . '-' . $data->student_name;
            PDF::write2DBarcode($code, 'QRCODE,Q', 0, 2, 20, 20, $style, 'N');
        });

        //***SET Footer***
        PDF::setFooterCallback(function ($pdf) {
            $pdf->SetY(-15);
            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(1, 287, "Note: 1- This is a computer generated document and it does not require signature.");
            PDF::Text(9, 291, "2- If however, any clarification/error is observed must be brought to the notice of originator.");



        });
        //AR
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Student Unofficial Transcript');
        PDF::SetSubject('Student Unofficial Transcript');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // set margins
        PDF::SetMargins(24, 60);
        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        PDF::AddPage();
        // Set the font size and type of the watermark text
        //        PDF::SetFont('helvetica', 'Italic', 20);
        //
        //// Set the color of the watermark text
        //        PDF::SetTextColor(0, 0, 0);
        //
        //// Add the watermark text to the PDF document
        //        PDF::Cell(0, 100, 'Unofficial Transcript', 0, 0, 'C');
        PDF::SetFont('times', '', 7.3);

        $get_semester_list = DB::select("select semester_id,
        (select semester_name from semesters where semester_id=a.semester_id) as semester
        from students_pass_and_fail_exams a
        where student_id='" . $student_id . "'
        and offer_type not in (select offer_type from temporary_not_showing_result where (project_id,faculty_id) in (select project_id,faculty_id from students_enrollment_report where student_id='" . $student_id . "')) group by semester_id order by semester_id asc");
        // dd($get_offertype_list);
        $tbl_alignment = 35;
        $tbl_alignment2 = 30;
        $pageBreak = false;
        $tot_std_cr = 0;

        foreach ($get_semester_list as $key => $data) {

            // NEW CODE
            if ($pageBreak) {
                PDF::AddPage(); // Add a page break
                $tbl_alignment = 35; // Reset the alignment for the new page
                $pageBreak = false;
            }
            // NEW CODE


            $tbl = '<table border="1" cellspacing="0" cellpadding="1">
        <tr style="background-color: #cccccc;height: 18px;">
                <th colspan="6"><b>' . $data->semester . '</b></th>
        </tr>
        <tr>
        <th align="start" style="width:55px;height:25px;"> <b>CCode</b></th>
        <th align="start" style="width:178px;"> <b>Course Title</b></th>
        <th align="center" style="width:32px;"><b>Cr Hrs</b></th>
        <th align="center" style="width:32px;"><b>Marks Obt</b></th>
        <th align="center" style="width:32px;"><b>Grade Obt</b></th>
        <th align="center" style="width:32px;"><b>Grd Points</b></th>
        </tr>';

            $std_exam_detail = DB::table('students_pass_and_fail_exams')
                ->join('courses', 'students_pass_and_fail_exams.course_id', '=', 'courses.course_id')
                ->select('students_pass_and_fail_exams.*')
                ->where('students_pass_and_fail_exams.student_id', $student_id)
                ->where('students_pass_and_fail_exams.semester_id', $data->semester_id)
                ->orderby('courses.course_title', 'ASC')
                ->get();


            $grd_points_total = 0;
            $credit_hrs_total = 0;
            $obtained_marks_total = 0;


            $per = 0;

            foreach ($std_exam_detail as $item) {

                // $tbl_alignment += 15;

                $obtained_marks_total += $item->obtained_marks;
                $credit_hrs_total += $item->credit_hrs;
                $grd_points_total += $item->gpa * $item->credit_hrs;

                if ($item->course_id) {
                    $get_course_code = DB::table('courses')->where('course_id', $item->course_id)->first();
                    $course_code = $get_course_code->course_code;
                    $course_title = $get_course_code->course_title;
                } else {
                    $course_code = "";
                    $course_title = "";
                }
                if ($grd_points_total != 0 && $credit_hrs_total != 0) {
                    $per = $grd_points_total / $credit_hrs_total;
                }


                $check_class_code_courses = DB::table('class_code_semester_courses')
                    ->where('course_id', $item->course_id)
                    ->exists(); // Check if record exists

                if ($check_class_code_courses) {
                    $text_color_line_through = "";
                } else {
                    $text_color_line_through = "color:red;text-decoration: line-through;";
                }


                $tbl .= '<tr style="' . $text_color_line_through . '">';
                $tbl .= '<td align="start" style="width:55px;height:15px;"> ' . $course_code . '</td>';
                $tbl .= '<td align="left" style="width:178px;"> ' . $course_title . '</td>';
                $tbl .= '<td align="center" style="width:32px;">' . $item->credit_hrs . '</td>';
                $tbl .= '<td align="center" style="width:32px;">' . $item->obtained_marks . '</td>';
                $tbl .= '<td align="center" style="width:32px;">' . $item->grade . '</td>';
                $tbl .= '<td align="center" style="width:32px;">' . number_format($item->gpa * $item->credit_hrs, 2) . '</td>';
                $tbl .= '</tr>';

                $tot_std_cr += $item->credit_hrs;
            }
            // For
            $tbl .= '<tr>';
            $tbl .= '<td><b>Total</b></td>';
            $tbl .= '<td></td>';
            $tbl .= '<td><b>' . $credit_hrs_total . '</b></td>';
            $tbl .= '<td><b>' . $obtained_marks_total . '</b></td>';
            $tbl .= '<td></td>';
            $tbl .= '<td><b>' . number_format($grd_points_total, 2) . '</b></td>';
            $tbl .= '</tr>';
            $tbl .= '<tr>';
            $tbl .= '<td colspan="5" class="text-center"><b>Semester GPA</b></td>';
            $tbl .= '<td><b>' . number_format($per, 2) . '</b></td>';


            $tbl .= '</tr>';

            $tbl .= '</table>';

            if ($key == 0 || $key % 2 == 0) {
                PDF::writeHTMLCell(104, 8, 0, $tbl_alignment, $tbl, 0, 0, 0, true, 'C', true);
            } else {
                PDF::writeHTMLCell(104, 8, 105, $tbl_alignment, $tbl, 0, 0, 0, true, 'C', true);
                // $tbl_alignment+=$std_exam_detail_count+8*9;
                $tbl_alignment += 82;
                $tbl_alignment2 += 150;
            }

            // New Code
            // Check if the next iteration will go to a new page
            if ($key == 5) {
                $pageBreak = true;
            }
            // New Code
        }
        //dd();

        $tbl_tot_cr = '<table><tr>
                        <td><h3>CrHrs</h3></td>
                        <td><h3>' . $tot_std_cr . '/' . $tot_cr[0]->cr_actual . '</h3></td>
                        <td><h3>CGPA</h3></td>
                        <td><h3>' . $cgpa[0]->cgpa . '</h3></td>
                        </tr> </table>';
        PDF::writeHTMLCell(104, 8, 0, $tbl_alignment2, $tbl_tot_cr, 0, 0, 0, true, 'C', true);

        //        $style = array(
        //            'border' => 0,
        //            'vpadding' => 'auto',
        //            'hpadding' => 'auto',
        //            'fgcolor' => array(0, 0, 0),
        //            'bgcolor' => false, //array(255,255,255)
        //            'module_width' => 1, // width of a single module in points
        //            'module_height' => 1 // height of a single module in points
        //        );
        //        $code = $student_id.'-'.$std_name;
        //        PDF::write2DBarcode($code, 'QRCODE,Q', 0, 2, 20, 20, $style, 'N');

        PDF::Output('UNOFFICIAL-ASSESSMENT-REPORT-' . $student_id . '.pdf', 'I');

    }


    public function studentAcademicHistoryAsPerCurriculum(Request $request)
    {


        $student_id = $request->student_id;
        $userprofile = session()->get('userinfo');
        $login_username = $userprofile->emp_name;

        $std_academic_history = DB::select(" SELECT se.student_id, se.student_name, c.course_code, c.course_title,
(select  nvl(to_char(max(sex.WRITTEN_TEST_OBT)),'N/A') from  students_exams sex
where   sex.STUDENT_ID = se.STUDENT_ID and  sex.COURSE_ID = c.COURSE_ID ) ExamMarks,
    s.SEMESTER_NAME
  FROM class_code_semester_courses ccsc, students_enrollment se, courses c , semesters s
  WHERE se.class_code_id = ccsc.class_code_id
   AND  ccsc.course_id = c.course_id
   and  s.SEMESTER_ID = ccsc.SEMESTER_ID
   AND  se.student_id = '$student_id'
   order by Case
            when ccsc.semester_id < 0 then
             1
            else
             0
          end,ccsc.semester_id");

        $semester = $std_academic_history[0]->semester_name;

        //dd($semester);

        $data = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
        $std_name = $data->student_name;

        $image_blob = DB::table('students_pictures')
            ->where('student_id', $student_id)
            ->first();
        if (isset($image_blob)) {
            $std_pic = $image_blob->pic;
        } else {
            $std_pic = "";
        }

        PDF::setHeaderCallback(function ($pdf) use ($data, $std_pic, $login_username, $semester) {

            PDF::SetFont('times', 'B', 10);
            PDF::Text(70, 0, "Student Academic History as Per Curriculum");
            PDF::line(70, 4, 139, 4);
            // Set font


            $userutl = public_path("/assets/images/payslip-logo.jpg");


            PDF::Image($userutl, 48, 2, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
            PDF::SetXY(0, 0);

            PDF::SetFont('times', 'B', 13);
            PDF::Text(67, 5, "HAMDARD UNIVERSITY");

            PDF::SetFont('times', '', 10);
            PDF::Text(67, 10, "" . $data->project . "");

            PDF::SetFont('times', '', 10);
            PDF::Text(67, 14, "" . $data->faculty . "");

            PDF::SetFont('times', '', 10);
            PDF::Text(67, 18, "" . $data->program . "");



            // PDF::Text(85, 24, "". isset($get_offer_data_forheading2[0]->exam_type) ? $get_offer_data_forheading2[0]->exam_type : '' ."");
            // PDF::Text(85, 30, "". isset($get_offer_data_forheading[0]->offer_type) ? $get_offer_data_forheading[0]->offer_type : '' .")");
            PDF::SetFont('times', 'B', 10);
            PDF::Text(1, 22, "Semester: " . $semester . "");
            PDF::Text(1, 27, "Student ID:  (" . $data->student_id . ") ");

            if ($data->gender == "Female") {
                PDF::Text(40, 27, "" . $data->student_name . " " . " D/O " . $data->father_name . "");
            } else {
                PDF::Text(40, 27, "" . $data->student_name . " " . " S/O " . $data->father_name . "");
            }

            PDF::SetFont('times', '', 9);
            PDF::Text(145, 30, "From the Desk of:");
            PDF::SetFont('times', 'B', 9);
            PDF::Text(169, 30, $login_username);

            PDF::SetFont('times', 'B', 13);
            $pdf->Image('@' . $std_pic, 188, 10, 20, 20, '', '', '', false, 300, '', false, false, 0, false, false, false);

            $PgNo = "Page " . PDF::getAliasNumPage() . " of " . PDF::getAliasNbPages();
            PDF::SetFont('times', '', 9);
            PDF::Text(180, 2, " " . $PgNo . " ");

            PDF::SetFont('times', '', 9);
            PDF::Text(170, 6, " " . date('D d M Y') . "");

            PDF::SetFont('times', '', 9);
            PDF::Text(195, 6, "(" . date('h:m a') . ")");

            $pdf->SetY(-500);
            $pdf->SetFont('helvetica', 'I', 8);
            PDF::Cell(517, 1, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
            $style = array(
                'border' => 0,
                'vpadding' => 'auto',
                'hpadding' => 'auto',
                'fgcolor' => array(0, 0, 0),
                'bgcolor' => false, //array(255,255,255)
                'module_width' => 1, // width of a single module in points
                'module_height' => 1 // height of a single module in points
            );
            $code = $data->student_id . '-' . $data->student_name;
            PDF::write2DBarcode($code, 'QRCODE,Q', 0, 2, 20, 20, $style, 'N');
        });

        //***SET Footer***
        PDF::setFooterCallback(function ($pdf) {
            $pdf->SetY(-15);
            PDF::SetFont('helvetica', 'B', 8);
            PDF::Text(1, 287, "Note: 1- This is a computer generated document and it does not require signature.");
            PDF::Text(9, 291, "2- If however, any clarification/error is observed must be brought to the notice of originator.");



        });
        //AR
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Student Unofficial Transcript');
        PDF::SetSubject('Student Unofficial Transcript');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // set margins
        PDF::SetMargins(24, 60);
        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        PDF::AddPage();
        // Set the font size and type of the watermark text
        //        PDF::SetFont('helvetica', 'Italic', 20);
        //
        //// Set the color of the watermark text
        //        PDF::SetTextColor(0, 0, 0);
        //
        //// Add the watermark text to the PDF document
        //        PDF::Cell(0, 100, 'Unofficial Transcript', 0, 0, 'C');
        PDF::SetFont('times', '', 7.3);

        //            PDF::line(0, 40, 210, 40);

        $tbl = '<table border="1" cellspacing="0" cellpadding="1">

        <tr>
        <th align="start" style="width:55px;height:25px;"> <b>Serial #</b></th>
        <th align="start" style="width:178px;"> <b>Course Code</b></th>
        <th align="center" style="width:32px;"><b>Course Title</b></th>
        <th align="center" style="width:32px;"><b>Exammarks</b></th>

        </tr>';


        $tbl .= '</table>';


        PDF::writeHTMLCell(104, 8, 0, 0, $tbl, 0, 0, 0, true, 'C', true);








        PDF::Output('UNOFFICIAL-ASSESSMENT-REPORT-' . $student_id . '.pdf', 'I');

    }


    public function postedSessionalExamSheetView(Request $request)
    {
        $query = DB::select("SELECT
    sea.STUDENT_ID,
    MAX(sea.ROLL_NO) AS ROLL_NO,
    MAX(sea.CLASS_CODE_ID) AS CLASS_CODE_ID,
    MAX(sea.SEMESTER_ID) AS SEMESTER_ID,
    MAX(sea.COURSE_ID) AS COURSE_ID,
    sea.OFFER_NO,
    MAX(sea.SESSIONAL_EXAM_ID) AS SESSIONAL_EXAM_ID,
    MAX(sea.EMP_ID) AS EMP_ID,
    MAX(sea.EXAM_DATE) AS EXAM_DATE,
    MAX(sea.ENTRY_DATE) AS ENTRY_DATE,
    MAX(sea.UPDATE_DATE) AS UPDATE_DATE,
    MAX(sea.UPDATE_USER) AS UPDATE_USER,
    MAX(sea.TOTAL_MARKS) AS TOTAL_MARKS,
    MAX(sea.OBTAINED_MARKS) AS OBTAINED_MARKS,
    MAX(emp.emp_name) AS ENTRY_USER,  -- Fixed this part with a join
    MAX(sea.BASE_COURSE_ID) AS BASE_COURSE_ID,
    MAX(sea.OFFER_NO_SNO) AS OFFER_NO_SNO,
    MAX(sea.SUB_ACTIVITY) AS SUB_ACTIVITY,
    MAX(sea.ACTIVITY_ROWID) AS ACTIVITY_ROWID,
    MAX(sea.DEAN_EMP_ID) AS DEAN_EMP_ID,
    MAX(emp_dean.emp_name) AS DEAN_NAME,  -- Fetching Dean's Name
    MAX(sea.DEAN_STATUS) AS DEAN_STATUS,
    MAX(sea.DEAN_APPROVAL_DATE) AS DEAN_APPROVAL_DATE,
    MAX(sea.REGISTRAR_EMP_ID) AS REGISTRAR_EMP_ID,
    MAX(emp_registrar.emp_name) AS REGISTRAR_NAME,  -- Fetching Registrar's Name
    MAX(sea.REGISTRAR_STATUS) AS REGISTRAR_STATUS,
    MAX(sea.REGISTRAR_APPROVAL_DATE) AS REGISTRAR_APPROVAL_DATE,
    sea.document,
    ser.student_name,
    ser.program_short_name,
    ser.class_offer_type,
    ser.project
FROM sessional_exams_approval sea
JOIN students_enrollment_report ser ON sea.STUDENT_ID = ser.student_id
LEFT JOIN employees emp ON emp.emp_id = sea.ENTRY_USER  -- Proper JOIN instead of subquery
LEFT JOIN employees emp_dean ON emp_dean.emp_id = sea.DEAN_EMP_ID  -- Joining to get DEAN's name
LEFT JOIN employees emp_registrar ON emp_registrar.emp_id = sea.REGISTRAR_EMP_ID  -- Joining to get REGISTRAR's name
WHERE sea.FINAL_STATUS = 'Pending'
GROUP BY sea.OFFER_NO, sea.STUDENT_ID, sea.document, ser.student_name, ser.program_short_name, ser.class_offer_type, ser.project
ORDER BY MAX(sea.EXAM_DATE) DESC  -- Ordering by EXAM_DATE in descending order");


        return view('examination.posted_exam_result.sessional_result_view')->with(['data' => $query]);
    }




    public function studentForExamModification()
    {


        return view("examination.old_cms.student_for_exam_modification");
    }




    public function tabulationSheetView(Request $request)
    {
        $query = DB::select("SELECT
                        th.*,
                        p.PROGRAM_NAME AS program_name,
                        p.PROGRAM_ID AS program_id,
                        mcc.class_code AS class_code,
                        emp_dean.emp_name AS DEAN_NAME,
                        emp_controller.emp_name AS CONTROLLER_NAME,
                        emp_vc.emp_name AS VC_NAME,
                        ser.student_name AS student_name,
                        p.program_short_name AS program_name
                    FROM tabulation_hierarchy th
                    JOIN students_enrollment_report ser ON th.STUDENT_ID = ser.student_id
                    LEFT JOIN PROGRAMS p ON p.PROGRAM_ID = th.program_name
                    LEFT JOIN MAIN_CLASS_CODES mcc ON mcc.class_code_id = th.batch_id
                    LEFT JOIN employees emp_dean ON emp_dean.emp_id = th.DEAN_ID  -- Joining to get DEAN's name
                    LEFT JOIN employees emp_controller ON emp_controller.emp_id = th.CONTROLLER_ID  -- Joining to get CONTROLLER's name
                    LEFT JOIN employees emp_vc ON emp_vc.emp_id = th.VC_ID  -- Joining to get VC's name
                    WHERE th.FINAL_STATUS = 'N'");

        return view('examination.posted_exam_result.tabulation_result_view')->with(['data' => $query]);
    }


    public function tabulationSheetApprovedView(Request $request)
    {
        $query = DB::select("SELECT
                        th.*,
                        p.PROGRAM_NAME AS program_name,
                        p.PROGRAM_ID AS program_id,
                        mcc.class_code AS class_code,
                        emp_dean.emp_name AS DEAN_NAME,
                        emp_controller.emp_name AS CONTROLLER_NAME,
                        emp_vc.emp_name AS VC_NAME,
                        ser.student_name AS student_name,
                        p.program_short_name AS program_name
                    FROM tabulation_hierarchy th
                    JOIN students_enrollment_report ser ON th.STUDENT_ID = ser.student_id
                    LEFT JOIN PROGRAMS p ON p.PROGRAM_ID = th.program_name
                    LEFT JOIN MAIN_CLASS_CODES mcc ON mcc.class_code_id = th.batch_id
                    LEFT JOIN employees emp_dean ON emp_dean.emp_id = th.DEAN_ID  -- Joining to get DEAN's name
                    LEFT JOIN employees emp_controller ON emp_controller.emp_id = th.CONTROLLER_ID  -- Joining to get CONTROLLER's name
                    LEFT JOIN employees emp_vc ON emp_vc.emp_id = th.VC_ID  -- Joining to get VC's name
                    WHERE th.FINAL_STATUS = 'Y'");

        return view('examination.posted_exam_result.tabulation_approved_result_view')->with(['data' => $query]);
    }


}
//controller bracket

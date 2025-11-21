<?php

namespace App\Http\Controllers\Examination\PostedExamManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PDF;
use Exception;

class PaperPercentInYearController extends Controller
{
    public function index(Request $request)
    {
        $emp_id = $request->session()->get('userinfo');
        $project = DB::select("select project,project_id
        from projects
        where project_id in (select project_id from table(populate_projects('" . $emp_id->emp_id . "')))
        order by project_id");
        $faculty = DB::select("select faculty as faculty,faculty_id
        from faculties
        where faculty_id in (select faculty_id from table(populate_faculties('" . $emp_id->emp_id . "')))
        order by faculty
        ");
        //        $program=DB::select("select program_short_name,program_id
        //        from programs
        //        where   faculty_id=:p2210_faculty_id
        //        order by 1
        //        ");
        //        $class_code=DB::select("select class_Code,class_code_id
        //        from main_class_codes
        //        where program_id=:p2210_program_id
        //        and  project_id=:p2210_project_id
        //        and class_status='Running'
        //        order by semester_id,class_Code_id
        //        ");
        $paper_list = [];
        return view(
            'examination.posted_exam_result.paper_percent_in_year',
            [
                'project' => $project, 'faculty' => $faculty
                //                ,'program'=>$program
                , 'paper_list' => $paper_list
            ]
        );
    }

    public function getPercentProgram(Request $request)
    {
        //        dd($request);
        //        $program=DB::select("
        //        ");
        $search_data = DB::select("select program_short_name,program_id
        from programs
        where   faculty_id='" . $request->faculty_id . "'
     order by 1");
        $output = [
            'response' => [
                'code' => 200,
                'data' => $search_data
            ]
        ];
        return response()->json($output);
    }

    public function getPercentBatch(Request $request)
    {
        //        dd($request);
        //        $program=DB::select("
        //        ");
        $search_data = DB::select("select class_Code,class_code_id
    from main_class_codes
    where program_id='" . $request->program . "'
    and  project_id='" . $request->project_id . "'
    and class_status='Running'
    order by semester_id,class_Code_id");
        $output = [
            'response' => [
                'code' => 200,
                'data' => $search_data
            ]
        ];
        return response()->json($output);
    }

    public function getPaperPassingPercentList(Request $request)
    {

        $emp_id = $request->session()->get('userinfo');
        $project = DB::select("select project,project_id
        from projects
        where project_id in (select project_id from table(populate_projects('" . $emp_id->emp_id . "')))
        order by project_id");

        $faculty = DB::select("select faculty as faculty,faculty_id
        from faculties
        where faculty_id in (select faculty_id from table(populate_faculties('" . $emp_id->emp_id . "')))
        order by faculty");

        /*$paper_list=DB::select("select student_id,
(select student_name from students_enrollment where student_id=a.student_id) as Student_Name,
class_code_id,
total_pass,
total_fail,
offer_type,
nvl(total_pass,0)+nvl(total_fail,0) as Total_courses,
nvl(round(total_pass/(nvl(total_pass,0)+nvl(total_fail,0))*100),0) as Per
from total_pass_total_fail a
where class_code_id='".$request->batches."'
and year='".$request->year."'
order by per");*/

        $paper_list = DB::select("SELECT
    a.student_id,
    (SELECT student_name FROM students_enrollment WHERE student_id = a.student_id) AS Student_Name,
    a.class_code_id,
    a.offer_type,
    asa.faculty_id,
    a.total_pass,
    a.total_fail,
    NVL(a.total_pass, 0) + NVL(a.total_fail, 0) AS Total_courses,
    NVL(ROUND(a.total_pass / (NVL(a.total_pass, 0) + NVL(a.total_fail, 0)) * 100), 0) AS Per
FROM
    total_pass_total_fail a
JOIN
    all_student_active_vl asa ON a.student_id = asa.student_id
WHERE
    --a.class_code_id = '2903'
    --AND a.year = '2022'
    asa.faculty_id = '$request->faculty_id'
    AND a.offer_type = '$request->year'
ORDER BY
    Per");


        return view(
            'examination.posted_exam_result.paper_percent_in_year',
            [
                'project' => $project, 'faculty' => $faculty
                //                ,'program'=>$program
                , 'paper_list' => $paper_list
            ]
        );
    }

    public function offeredCoursesResultSummary(Request $request)
    {
        //dd($request);
        try {
            $offer_types = $request->offer_type;
            $project_id = $request->project_id;
            $faculty_id = $request->faculty_id;

            // Query to get the data
            $query = DB::select("SELECT
                a.student_id,
                (SELECT program_id FROM students_enrollment_report WHERE student_id = a.student_id) AS Program_id,
                (SELECT program_Short_name FROM programs WHERE program_id = (SELECT program_id FROM students_enrollment_report WHERE student_id = a.student_id)) AS Program,
                (SELECT gr_no FROM students_enrollment WHERE student_id = a.student_id) AS Gr_No,
                (SELECT student_name FROM students_enrollment WHERE student_id = a.student_id) AS Student_Name,
                (SELECT reg_no FROM students_enrollment WHERE student_id = a.student_id) AS reg_no,
                a.class_code_id,
                a.offer_type,
                asa.faculty_id,
                a.total_pass,
                a.total_fail,
                NVL(a.total_pass, 0) + NVL(a.total_fail, 0) AS Total_courses,
                (SELECT no_of_credit_hrs FROM students_offered_semester_gpa WHERE STUDENT_ID =  a.student_id and offer_type = '$offer_types') AS credit_hrs,
                (SELECT gpa FROM students_offered_semester_gpa WHERE STUDENT_ID =  a.student_id and offer_type = '$offer_types') AS GPA,
                (SELECT MAX (CGPA) FROM CGPA_STUDENTS_EXCLUDING_F   WHERE STUDENT_ID =  a.student_id) AS CGPA,
                NVL(ROUND(a.total_pass / (NVL(a.total_pass, 0) + NVL(a.total_fail, 0)) * 100), 0) AS Per,
                (SELECT project FROM projects WHERE project_id = '$project_id') AS project,
                (SELECT faculty FROM faculties WHERE faculty_id = '$faculty_id') AS faculty
            FROM
                total_pass_total_fail a
            JOIN
                all_student_active_vl asa ON a.student_id = asa.student_id
            WHERE
                asa.faculty_id = '$faculty_id'
                AND a.offer_type = '$offer_types'
                AND asa.project_id = '$project_id'");

            if (empty($query)) {
                throw new Exception("No data found for the provided filters.");
            }

            $faculty = $query[0]->faculty;
            $project = $query[0]->project;

            PDF::SetAuthor('HAMDARD UNIVERSITY');
            PDF::SetTitle('Semester GPA -' . $offer_types);
            PDF::SetSubject('Semester GPA');
            PDF::SetKeywords('TCPDF, PDF, example, test, guide');

            PDF::setPrintHeader(false);
            PDF::setPrintFooter(false);
            PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
            PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
            PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
            PDF::SetPageOrientation('P');

            PDF::AddPage();

            $image = public_path("/hr_emp_official_image/avatar.png");
            $img_base64_encoded = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
            $imageContent = file_get_contents($img_base64_encoded);
            $path = tempnam(sys_get_temp_dir(), 'prefix');
            file_put_contents($path, $imageContent);

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(2, 3, "Date: ");
            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(10, 3, date('d-M-y'));

            $logo = public_path("/assets/images/hu_emp_profile.jpg");
            PDF::Image($logo, 50, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

            $bMargin = PDF::getBreakMargin();
            $auto_page_break = PDF::getAutoPageBreak();
            PDF::SetAutoPageBreak(false, 0);
            $img_file = public_path("/assets/images/logo-hu-20.jpg");
            PDF::Image($img_file, 20, 65, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

            PDF::SetAutoPageBreak($auto_page_break, $bMargin);
            PDF::setPageMark();

            PDF::SetFont('helvetica', 'B', 23);
            PDF::Text(62, 3, "HAMDARD UNIVERSITY");
            PDF::SetFont('helvetica', '', 10);
            PDF::Text(95, 13, $project);
            PDF::SetFont('helvetica', '', 10);
            PDF::Text(90, 18, $faculty);
            PDF::SetFont('helvetica', 'B', 12);
            PDF::Text(2, 24, "Semester GPA between 0 and 4 for " . $offer_types);

            $record = '';
            $record .= '<table cellpadding="3" border="1" style="font-size: 10px">';

            $query2 = DB::select("SELECT distinct
                (SELECT program_Short_name FROM programs WHERE program_id = (SELECT program_id FROM students_enrollment_report WHERE student_id = a.student_id)) AS Program
            FROM
                total_pass_total_fail a
            JOIN
                all_student_active_vl asa ON a.student_id = asa.student_id
            WHERE
                asa.faculty_id = '$faculty_id'
                AND a.offer_type = '$offer_types'
                AND asa.project_id = '$project_id'");

            if (empty($query2)) {
                $record .= '<tr><td colspan="10" style="text-align:center;">No data found</td></tr>';
            } else {
                foreach ($query2 as $row) {
                    $record .= '<tr style="background-color:#ccc;">
                                    <td colspan="10"><strong>' . $row->program . '</strong></td>
                                </tr>';

                    $record .= '<tr>
                                    <td width="9%"><strong>Student ID</strong></td>
                                    <td width="7%" style="text-align: center"><strong>Gr No</strong></td>
                                    <td width="13%"><strong>Enrollment No</strong></td>
                                    <td width="35%"><strong>Student Name</strong></td>
                                    <td width="6%" style="text-align: center"><strong>No Of Subj</strong></td>
                                    <td width="6%" style="text-align: center"><strong>No Of CrHrs</strong></td>
                                    <td width="6%" style="text-align: center"><strong>No Of Pass</strong></td>
                                    <td width="6%" style="text-align: center"><strong>No Of Fail</strong></td>
                                    <td width="6%" style="text-align: center"><strong>Sem GPA</strong></td>
                                    <td width="6%" style="text-align: center"><strong>Std CGPA</strong></td>
                                </tr>';

                    foreach ($query as $key => $rec) {
                        if ($rec->program == $row->program) {
                            $record .= '<tr style="font-weight: normal;">
                                        <td>' . $rec->student_id . '</td>
                                        <td>' . $rec->gr_no . '</td>
                                        <td>' . $rec->reg_no . '</td>
                                        <td>' . $rec->student_name . '</td>
                                        <td style="text-align: center">' . $rec->total_courses . '</td>
                                        <td style="text-align: center">' . $rec->credit_hrs . '</td>
                                        <td style="text-align: center">' . $rec->total_pass . '</td>
                                        <td style="text-align: center">' . $rec->total_fail . '</td>
                                        <td style="text-align: center">' . $rec->gpa . '</td>
                                        <td style="text-align: center">' . $rec->cgpa . '</td>
                                    </tr>';
                        }
                    }
                }
            }

            $record .= '<tr style="background-color:#ccc;">
                            <td colspan="2"><strong>Total No Of Records</strong></td>
                            <td><strong>' . sizeof($query) . '</strong></td>
                            <td colspan="7"></td>
                        </tr>';

            $record .= '</table>';

            PDF::writeHTMLCell(205, 120, 2, 30, $record, 0, 0, 0, true, '', true);

            // Close and output PDF document
            PDF::Output('Semester GPA -' . $offer_types . '.pdf', 'I');

        } catch (\Exception $e) {
            // Handle any exception that occurs during the execution
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function offeredCoursesResultPassingPercentage(Request $request)
    {
        $offer_types = $request->offer_type;
        $project_id = $request->project_id;
        $faculty_id = $request->faculty_id;

        $query = DB::select("SELECT
  offer_id,
  offer_no,
  course_id,
  (SELECT course_code FROM courses WHERE course_id = a.course_id) AS Course_Code,
  (SELECT course_title FROM courses WHERE course_id = a.course_id) AS Course_Title,
  (SELECT emp_name FROM employees WHERE emp_id = a.emp_id) AS Teacher,
  (SELECT designation FROM emp_designation where designation_id = (SELECT designation_id FROM employees WHERE emp_id = a.emp_id)) AS designation,
  (SELECT COUNT(student_id) FROM student_course_reg_report WHERE offer_no = a.offer_no) AS Total_Registered,
  (SELECT COUNT(*) FROM student_course_reg_report WHERE offer_no = a.offer_no AND NVL(final_attendance_status, 'P') = 'P') AS Present_students,
  (SELECT COUNT(*) FROM sessional_exam_grade WHERE offer_no = a.offer_no AND grade = 'F') AS Fail_Students,
  (SELECT COUNT(*) FROM sessional_exam_grade WHERE offer_no = a.offer_no AND grade <> 'F') AS Pass_Students,
  (SELECT project FROM projects WHERE project_id = '$project_id') AS project,
    (SELECT faculty FROM faculties WHERE faculty_id = '$faculty_id') AS faculty
FROM
  COURSE_OFFERING_DETAIL a
WHERE
  offer_id IN (
    SELECT offer_id
    FROM course_offering
    WHERE
      project_id = '$project_id'
      AND program_id IN (
        SELECT program_id
        FROM programs
        WHERE faculty_id = '$faculty_id'
      )
      AND offer_type = '$offer_types'
  )
  order by teacher, Course_Title ASC");

        $faculty = $query[0]->faculty;
        $project = $query[0]->project;

        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Offered Courses Result Passing Percentage -' . $offer_types);
        PDF::SetSubject('Offered Courses Result Passing Percentage');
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

        // Set the page orientation to landscape
        PDF::SetPageOrientation('L');

        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        $image = public_path("/hr_emp_official_image/avatar.png");

        $img_base64_encoded = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
        $imageContent = file_get_contents($img_base64_encoded);
        $path = tempnam(sys_get_temp_dir(), 'prefix');

        file_put_contents($path, $imageContent);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 3, "Date: ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(10, 3, date('d-M-y'));

        $logo = public_path("/assets/images/hu_emp_profile.jpg");

        PDF::Image($logo, 90, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        $img_file = public_path("/assets/images/logo-hu-20.jpg");

        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 20, 65, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        PDF::SetFont('helvetica', 'B', 23);
        PDF::Text(102, 3, "HAMDARD UNIVERSITY");

        PDF::SetFont('helvetica', '', 10);
        PDF::Text(135, 13, $project);
        //PDF::Text(135, 13, 'a');

        PDF::SetFont('helvetica', '', 10);
        PDF::Text(135, 18, $faculty);
        //PDF::Text(135, 18, 'b');

        PDF::SetFont('helvetica', 'B', 12);
        PDF::Text(2, 24, "Courses Passing Percentage for " . $offer_types);

        $record = '';

        // Display the attendance report
        $record .= '<table cellpadding="3" border="1" style="font-size: 11px">';

        $query2 = DB::select("SELECT distinct
  (SELECT emp_name FROM employees WHERE emp_id = a.emp_id) AS Teacher,
  (SELECT designation FROM emp_designation where designation_id = (SELECT designation_id FROM employees WHERE emp_id = a.emp_id)) AS designation

FROM
  COURSE_OFFERING_DETAIL a
WHERE
  offer_id IN (
    SELECT offer_id
    FROM course_offering
    WHERE
      project_id = '$project_id'
      AND program_id IN (
        SELECT program_id
        FROM programs
        WHERE faculty_id = '$faculty_id'
      )
      AND offer_type = '$offer_types'
  )
  order by teacher ASC");

        foreach ($query2 as $row) {
            $record .= '<tr style="background-color:#ccc;">
                            <td width="68%" style="border-left-color: #ccc;"><strong>' . $row->teacher . ' (' . $row->designation . ')</strong></td>
                            <td width="11%" style="border-left-color: #ccc;"></td>
                            <td width="8%" style="border-left-color: #ccc;"></td>
                            <td width="8%" style="border-left-color: #ccc;"></td>
                            <td width="8%" style="border-left-color: #ccc;"></td>
                            <td width="8%" style="border-left-color: #ccc;"></td>
                            <td width="8%" style="border-left-color: #ccc;"></td>
                            <td width="8%" style="border-left-color: #ccc;"></td>
                            <td width="8%" style="border-left-color: #ccc;"></td>
                            <td width="8%" style="border-left-color: #ccc;"></td>
                        </tr>';

            $record .= '<tr>
                            <td width="8%"><strong>Offer No</strong></td>
                            <td width="60%"><strong>Course Name</strong></td>
                            <td width="10%" style="text-align: center"><strong>No. Of Students Registered In Course</strong></td>
                            <td width="10%" style="text-align: center"><strong>No. Of Students Absent In Final Exam</strong></td>
                            <td width="10%" style="text-align: center"><strong>No. Of Students Appeared In Final Exam</strong></td>
                            <td width="9%" style="text-align: center"><strong>No. Of Students Declared Pass</strong></td>
                            <td width="10%" style="text-align: center"><strong>No. Of Students Fail With Absentees</strong></td>
                            <td width="10%" style="text-align: center"><strong>%age Of Failure Including Absentees</strong></td>
                            <td width="10%" style="text-align: center"><strong>%age Of Failure Excluding Absentees</strong></td>
                            <td width="6%" style="text-align: center"><strong>Pass %age</strong></td>
                        </tr>';


            foreach ($query as $key => $rec) {
                if ($rec->teacher == $row->teacher) {

                    $record .= '<tr style="font-weight: normal;">
                                <td>' . $rec->offer_no . '</td>
                                <td>' . $rec->course_title . '</td>
                                <td style="text-align: center">' . $rec->total_registered . '</td>
                                <td style="text-align: center">';
                    $record .= round($rec->total_registered - $rec->present_students);
                    $record .= '</td>
                                <td style="text-align: center">' . $rec->present_students . '</td>
                                <td style="text-align: center">' . $rec->pass_students . '</td>
                                <td style="text-align: center">' . $rec->fail_students . '</td>
                                <td style="text-align: center">';
                    if ($rec->total_registered != 0) {
                        $record .= round($rec->fail_students / $rec->total_registered * 100);
                    }
                    $record .= ' %</td>
                                <td style="text-align: center">';
                    if ($rec->total_registered != 0) {
                        $record .= round($rec->fail_students / $rec->total_registered * 100);
                    }
                    $record .= ' %</td>
                                <td style="text-align: center">';
                    if ($rec->total_registered != 0) {
                        $record .= round(100 - $rec->fail_students / $rec->total_registered * 100);
                    }
                    $record .= ' %</td>
                            </tr>';
                }
            }
        }

        $record .= '<tr style="background-color:#ccc;">
                            <td colspan="2"><strong>Total No Of Records</strong></td>
                            <td><strong>' . sizeof($query) . '</strong></td>
                            <td colspan="7"></td>
                        </tr>';

        $record .= '</table>';

        PDF::writeHTMLCell(205, 120, 2, 30, $record, 0, 0, 0, true, '', true);

        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('Offered Courses Result Passing Percentage -' . $offer_types . '.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+
    }

    public function offeredCoursesResultDetails(Request $request)
    {

        $offer_types = $request->offer_type;
        $project_id = $request->project_id;
        $faculty_id = $request->faculty_id;

        $query = DB::select("SELECT
    STUDENT_ID,
    offer_type,
    (SELECT initcap(student_name) FROM students_enrollment WHERE student_id = a.student_id) AS Student_Name,
    (SELECT class_code FROM students_enrollment_report WHERE student_id = a.student_id) AS Class_code,
    Program_id,
    (SELECT program_short_name FROM programs WHERE program_id = a.program_id) AS program,
    CLASS_CODE_ID,
    (SELECT semester_name FROM semesters WHERE semester_id = (SELECT semester_id FROM main_class_codes WHERE class_code_id = a.class_Code_id)) AS Semester,
    NO_OF_SUBJECTS,
    NO_OF_CREDIT_HRS,
    NO_OF_PASS_SUBJECTS,
    NO_OF_FAIL_SUBJECTS,
    (SELECT project FROM projects WHERE project_id = '$project_id') AS project,
    (SELECT faculty FROM faculties WHERE faculty_id = '$faculty_id') AS faculty
FROM students_offered_semester_gpa a
WHERE
    project_id = '$project_id'
    AND faculty_id = '$faculty_id'
    AND offer_type = '$offer_types'
order by program
    --AND (department_id = :v_department_id OR :v_department_id IS NULL)
    --AND (program_id = :v_program_id OR :v_program_id IS NULL)");


        //dd($query);

        $faculty = $query[0]->faculty;
        $project = $query[0]->project;

        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Offered Courses Result Passing Percentage -' . $offer_types);
        PDF::SetSubject('Offered Courses Result Passing Percentage');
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

        // Set the page orientation to landscape
        PDF::SetPageOrientation('L');

        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        $image = public_path("/hr_emp_official_image/avatar.png");

        $img_base64_encoded = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
        $imageContent = file_get_contents($img_base64_encoded);
        $path = tempnam(sys_get_temp_dir(), 'prefix');

        file_put_contents($path, $imageContent);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 3, "Date: ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(10, 3, date('d-M-y'));

        $logo = public_path("/assets/images/hu_emp_profile.jpg");

        PDF::Image($logo, 90, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        $img_file = public_path("/assets/images/logo-hu-20.jpg");

        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 55, 30, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        PDF::SetFont('helvetica', 'B', 23);
        PDF::Text(102, 3, "HAMDARD UNIVERSITY");

        PDF::SetFont('helvetica', '', 10);
        PDF::Text(135, 13, $project);
        //PDF::Text(135, 13, 'a');

        PDF::SetFont('helvetica', '', 10);
        PDF::Text(135, 18, $faculty);
        //PDF::Text(135, 18, 'b');

        PDF::SetFont('helvetica', 'B', 12);
        PDF::Text(2, 24, "Examination Result for " . $offer_types);

        $record = '';

        // Display the attendance report
        $record .= '<table cellpadding="3" border="1" style="font-size: 11px">';

        $query2 = DB::select("SELECT distinct
     (SELECT class_code FROM students_enrollment_report WHERE student_id = a.student_id) AS Class_code,
    (SELECT program_short_name FROM programs WHERE program_id = a.program_id) AS program,
    (SELECT semester_name FROM semesters WHERE semester_id = (SELECT semester_id FROM main_class_codes WHERE class_code_id = a.class_Code_id)) AS Semester
FROM students_offered_semester_gpa a
WHERE
    project_id = '$project_id'
    AND faculty_id = '$faculty_id'
    AND offer_type = '$offer_types'
    order by program");


        foreach ($query2 as $row) {
            $record .= '<tr style="background-color:#ccc;">
                            <td width="65%" style="border-left-color: #ccc;"><strong>' . $row->program . '</strong></td>
                            <td width="10%" style="border-left-color: #ccc;"></td>
                            <td width="10%" style="border-left-color: #ccc;"></td>
                            <td width="8%" style="border-left-color: #ccc;"></td>
                            <td width="8%" style="border-left-color: #ccc;"></td>
                            <td width="35%" style="border-left-color: #ccc;">' . $row->class_code . ' (' . $row->semester . ')</td>
                            <td width="2%" style="border-left-color: #ccc;"></td>
                            <td width="2%" style="border-left-color: #ccc;"></td>
                            <td width="1%" style="border-left-color: #ccc;"></td>
                            <td width="1%" style="border-left-color: #ccc;"></td>
                            <td width="1%" style="border-left-color: #ccc;"></td>
                        </tr>';

            $record .= '<tr>
                            <td width="5%"><strong>S.No</strong></td>
                            <td width="10%"><strong>Student ID</strong></td>
                            <td width="20%"><strong>Student Name</strong></td>
                            <td width="66%"><strong>Class Code Batch</strong></td>
                            <td width="6%" style="text-align: center"><strong>Subj in Sem</strong></td>
                            <td width="6%" style="text-align: center"><strong>CrHrs In Sem</strong></td>
                            <td width="6%" style="text-align: center"><strong>Pass Sub</strong></td>
                            <td width="6%" style="text-align: center"><strong>Fail Sub</strong></td>
                            <td width="6%" style="text-align: center"><strong>Sem GPA</strong></td>
                            <td width="6%" style="text-align: center"><strong>CGPA Inc. F</strong></td>
                            <td width="6%" style="text-align: center"><strong>CGPA Exc. F</strong></td>
                        </tr>';

            $i = 1;
            $avgGPA = 0;
            $w = 0;
            foreach ($query as $key => $rec) {
                if ($rec->program == $row->program && $rec->class_code == $row->class_code) {

                    $record .= '<tr style="font-weight: normal;">
                                <td>' . $i . '</td>
                                <td>' . $rec->student_id . '</td>
                                <td>' . $rec->student_name . '</td>
                                <td>';

                    $marks = DB::select("SELECT
    se.course_id,
    se.written_test_obt,
    se.written_test,
    round(se.written_test_obt / se.written_test * 100, 2) per,
    se.class_code_id,
    (select COURSE_TITLE FROM COURSES    WHERE COURSE_ID =  se.course_id  ) AS course_title
    --( SELECT gpa FROM class_code_grade_crieteria WHERE class_code_id = se.class_code_id AND se.written_test_obt  BETWEEN min_grade AND max_grade) AS gpa
FROM
    students_exams se
WHERE
        se.offer_type = '$offer_types'
    AND se.student_id = '$rec->student_id'
ORDER BY
    se.course_ID ");
                    $totalGPA = 0;

                    foreach ($marks as $g) {

                        $record .= $g->course_title . '(' . $g->written_test_obt . '/' . $g->written_test . '=' . $g->written_test_obt / $g->written_test * 100 . '%';

                        $gpa = DB::select("
    SELECT
        gpa
    FROM
        class_code_grade_crieteria
    WHERE
        (NVL(CAST(? AS NUMBER), 0) / NULLIF(CAST(? AS NUMBER), 0) * 100 ) BETWEEN min_grade AND max_grade
        AND class_code_id = CAST(? AS NUMBER)
", [$g->written_test_obt, $g->written_test, $g->class_code_id]);

                        $record .= ' gpa=' . $gpa[0]->gpa . ')';
                        $record .= '<br>';

                        $totalGPA += $gpa[0]->gpa;
                    }

                    $semGPA = $totalGPA / $rec->no_of_subjects;

                    $avgGPA += $semGPA;

                    $cgpa_std_inc_f = DB::select("SELECT cgpa FROM cgpa_students_including_f WHERE student_id =  '$rec->student_id'");

                    $cgpa_std_exc_f = DB::select("SELECT cgpa FROM cgpa_students_excluding_f WHERE student_id =  '$rec->student_id'");

                    $record .= '</td>
                                <td style="text-align: center">' . $rec->no_of_subjects . '</td>
                                <td style="text-align: center">' . $rec->no_of_credit_hrs . '</td>
                                <td style="text-align: center">' . $rec->no_of_pass_subjects . '</td>
                                <td style="text-align: center">' . $rec->no_of_fail_subjects . '</td>
                                <td style="text-align: center">' . number_format((float)$semGPA, 2, '.', '') . '</td>
                                <td style="text-align: center">' . number_format((float)$cgpa_std_inc_f[0]->cgpa, 2, '.', '') . '</td>
                                <td style="text-align: center">' . number_format((float)$cgpa_std_exc_f[0]->cgpa, 2, '.', '') . '</td>
                            </tr>';

                    $i++;
                    $w += 1;
                }
            }

            $totalAvgGPA = $avgGPA / $w;

            $record .= '<tr style="background-color:#ccc;">
                            <td colspan="4"></td>
                            <td colspan="4" style="text-align: center">Avg GPA</td>
                            <td style="text-align: center">' . number_format((float)$totalAvgGPA, 2, '.', '') . '</td>
                            <td colspan="2"></td>
                        </tr>
                        <tr>
                            <td colspan="3" style="border-left-color: #fff;"></td>
                            <td style="border-left-color: #fff;"></td>
                            <td colspan="7" style="border-left-color: #fff;"></td>
                        </tr>';
        }

        $record .= '<tr>
                            <td colspan="3" style="border-left-color: #fff;"></td>
                            <td style="border-left-color: #fff;"></td>
                            <td colspan="7" style="border-left-color: #fff;"></td>
                        </tr>
                        <tr>
                            <td colspan="3" style="border-left-color: #fff;"></td>
                            <td style="border-left-color: #fff;"></td>
                            <td colspan="7" style="border-left-color: #fff;"></td>
                        </tr>
                        <tr style="background-color:#ccc;">
                            <td colspan="3"><strong>Total No Of Records</strong></td>
                            <td><strong>' . sizeof($query) . '</strong></td>
                            <td colspan="7"></td>
                        </tr>';

        $record .= '</table>';

        PDF::writeHTMLCell(205, 120, 2, 30, $record, 0, 0, 0, true, '', true);

        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('Offered Courses Result Passing Percentage -' . $offer_types . '.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+
    }
}

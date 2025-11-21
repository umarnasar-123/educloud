<?php

namespace App\Http\Controllers\Examination\PostedExamManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Session;
use PDF;

class EditPreviousExamDataController extends Controller
{
    public function index(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $employee_id = $userprofile->emp_id;
        $project = DB::select("select project,project_id from projects where project_id in
                                              (select project_id from table(populate_projects('" . $employee_id . "'))) order by project_id");
        $offer_type = [];
        $faculty = DB::select("select faculty as faculty,faculty_id from faculties
                                     where faculty_id in (select faculty_id from table(populate_faculties('" . $employee_id . "')))
                                     order by faculty");
        $program = [];
        $result_sheet = [];
        $queries = [];
        return view('examination.add_edit_prev_exam_data.add_edit_prev_exam_data', [
            'offer_type' => $offer_type, 'project' => $project,
            'faculty' => $faculty, 'program' => $program, 'result_sheet' => $result_sheet, 'queries' => $queries
        ]);
    }

    public function getPreviousExamData(Request $request)
    {
        // dd($request);
        $result_sheet = DB::select("select
        ROWID,
        STUDENT_ID,
        (select initcap(student_name) from students_enrollment where student_id=a.student_id) as Student_Name,
        OFFER_NO,
        offer_type,
        offer_no as offer_no_Display,
        CLASS_CODE_ID,
        ENTRY_DATE,
        entry_date as entry_date_display,
        EXAM_DATE,
        SEMESTER_ID,
        COURSE_ID,
        EMP_ID,
        ENTRY_USER,
        (select course_title from courses where course_id=a.course_id) as Course,
        (select credit_hrs from courses where course_id=a.course_id) as CrHrs,
        (select emp_name from employees where emp_id=a.emp_id) emp_name,
        (select emp_name from employees where emp_id=a.entry_user) Entry_User_Display,
        written_test,
        written_test_obt,
        case when update_date is null then 'black'
             when update_Date is not null then 'red'
        end the_color
        from STUDENTS_EXAMS a
        where class_Code_id='" . $request->batch . "'
        and   course_id='" . $request->course . "'
        order by student_name
        ");
    }

    public function offered_courses(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $employee_id = $userprofile->emp_id;
        $offer_type = DB::select('select year a,year b from offer_types order by to_number(substr(year,-4)) desc,sno');
        $project = DB::select("select project,project_id from projects where project_id in
                                              (select project_id from table(populate_projects('" . $employee_id . "'))) order by project_id");

        $faculty = DB::select("select faculty as faculty,faculty_id from faculties
                                     where faculty_id in (select faculty_id from table(populate_faculties('" . $employee_id . "')))
                                     order by faculty");
        $program = [];
        $result_sheet = [];
        return view('examination.posted_exam.offered_courses_list', [
            'offer_type' => $offer_type, 'project' => $project,
            'faculty' => $faculty, 'program' => $program, 'result_sheet' => $result_sheet
        ]);
    }

    public function getCourseDepartment(Request $request)
    {
        $emp_id = $request->session()->get('userinfo');
        $search_data = DB::select("select department_name,department_id
        from departments
        where faculty_id='" . $request->faculty_id . "'
        and department_id in (select department_id from table(populate_departments('" . $emp_id->emp_id . "')))
        order by 1");
        $output = [
            'response' => [
                'code' => 200,
                'data' => $search_data
            ]
        ];
        return response()->json($output);
    }

    public function getCourseProgram(Request $request)
    {
        $emp_id = $request->session()->get('userinfo');
        $search_data = DB::select("select program_short_name,program_id
        from programs
        where program_status='Active'
        and  (program_id in (select program_id from Programs_accessible_in_Project where project_id='" . $request->project_id . "')
              and (department_id='" . $request->department . "' or ('" . $request->department . "' is null and faculty_id='" . $request->faculty_id . "'))
             )
        order by 1");

        $output = [
            'response' => [
                'code' => 200,
                'data' => $search_data
            ]
        ];
        return response()->json($output);
    }

    public function addPreviousExamData(Request $request)
    {
        // dd($request);
        $add_previous_exam = DB::insert("select total_marks as v_total_marks from courses where course_id=:p2110_search_course_id;
   insert into students_exams(student_id,class_Code_id,course_id,entry_Date,exam_Date,entry_user,written_test)
   select student_id,:p2110_search_class_code_id,:p2110_search_course_id,to_Date(sysdate),to_Date(sysdate),:app_user,v_total_marks
   from students_enrollment_report
   where class_code_id=:p2110_search_class_code_id
     and student_id not in (select distinct student_id from students_exams where class_code_id=:p2110_search_class_code_id and course_id=:p2110_search_course_id");
    }

    public function offered_result(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $employee_id = $userprofile->emp_id;
        $offer_type = DB::select('select year a,year b from offer_types order by to_number(substr(year,-4)) desc,sno');
        $project = DB::select("select project,project_id from projects where project_id in
                                              (select project_id from table(populate_projects('" . $employee_id . "'))) order by project_id");

        $faculty = DB::select("select faculty as faculty,faculty_id from faculties
                                     where faculty_id in (select faculty_id from table(populate_faculties('" . $employee_id . "')))
                                     order by faculty");
        $program = [];
        $project_id = $request->project_id;
        $faculty_id = $request->faculty_id;
        $offertype = $request->offer_type;
        $program_id = $request->programs;
        $department = $request->department;
        $batch = $request->batch;
        $request->session()->put(['projectid' => $project_id]);
        $request->session()->put(['facultyid' => $faculty_id]);
        $request->session()->put(['offer_type' => $offertype]);
        $request->session()->put(['programid' => $program_id]);
        $request->session()->put(['department' => $department]);
        $request->session()->put(['batch' => $batch]);

        if ($request->department != null && $request->programs != null && $request->batch != null) {
            //            dd('ye idhr agaya jidhr department and program and batch null nhi hai');
            $result_sheet = DB::select("
        SELECT
  student_id,
  (SELECT student_name FROM students_enrollment WHERE student_id = a.student_id) AS Student_Name,
  (SELECT gr_no FROM students_enrollment WHERE student_id = a.student_id) AS Gr_No,
  (SELECT MAX (CGPA) FROM CGPA_STUDENTS_EXCLUDING_F   WHERE STUDENT_ID = a.student_id) AS CGPA,
  gpa,
  (SELECT program_id FROM students_enrollment_report WHERE student_id = a.student_id) AS Program_id,
  (SELECT program_Short_name FROM programs WHERE program_id = (SELECT program_id FROM students_enrollment_report WHERE student_id = a.student_id)) AS Program,
  CLASS_CODE_ID,
  NO_OF_SUBJECTS,
  No_of_pass_subjects,
  NO_OF_CREDIT_HRS,
  No_of_fail_subjects,
  no_of_credit_hrs
FROM students_offered_semester_gpa a
  where Project_id='" . $request->project_id . "'
  and  program_id ='" . $request->programs . "'
  and faculty_id = '" . $request->faculty_id . "'
 and   offer_type='" . $request->offer_type . "'
 and department_id = '" . $request->department . "'
 and class_code_id = '" . $request->batch . "'
        ");
        } elseif ($request->batch == null && $request->programs == null && $request->department != null) {
            //            dd('ye idhr agaya jidhr program and batch null hai');
            $result_sheet = DB::select("
        SELECT
  student_id,
  (SELECT student_name FROM students_enrollment WHERE student_id = a.student_id) AS Student_Name,
  (SELECT gr_no FROM students_enrollment WHERE student_id = a.student_id) AS Gr_No,
  (SELECT MAX (CGPA) FROM CGPA_STUDENTS_EXCLUDING_F   WHERE STUDENT_ID = a.student_id) AS CGPA,
  gpa,
  (SELECT program_id FROM students_enrollment_report WHERE student_id = a.student_id) AS Program_id,
  (SELECT program_Short_name FROM programs WHERE program_id = (SELECT program_id FROM students_enrollment_report WHERE student_id = a.student_id)) AS Program,
  CLASS_CODE_ID,
  NO_OF_SUBJECTS,
  No_of_pass_subjects,
  NO_OF_CREDIT_HRS,
  No_of_fail_subjects,
  no_of_credit_hrs
FROM students_offered_semester_gpa a
  where Project_id='" . $request->project_id . "'
  and faculty_id = '" . $request->faculty_id . "'
 and   offer_type='" . $request->offer_type . "'
 and department_id = '" . $request->department . "'
        ");
        } elseif ($request->batch == null && $request->programs != null) {
            //            dd('ye idhr agaya jidhr batch null hai');
            $result_sheet = DB::select("
        SELECT
  student_id,
  (SELECT student_name FROM students_enrollment WHERE student_id = a.student_id) AS Student_Name,
  (SELECT gr_no FROM students_enrollment WHERE student_id = a.student_id) AS Gr_No,
  (SELECT MAX (CGPA) FROM CGPA_STUDENTS_EXCLUDING_F   WHERE STUDENT_ID = a.student_id) AS CGPA,
  gpa,
  (SELECT program_id FROM students_enrollment_report WHERE student_id = a.student_id) AS Program_id,
  (SELECT program_Short_name FROM programs WHERE program_id = (SELECT program_id FROM students_enrollment_report WHERE student_id = a.student_id)) AS Program,
  CLASS_CODE_ID,
  NO_OF_SUBJECTS,
  No_of_pass_subjects,
  NO_OF_CREDIT_HRS,
  No_of_fail_subjects,
  no_of_credit_hrs
FROM students_offered_semester_gpa a
  where Project_id='" . $request->project_id . "'
  and faculty_id = '" . $request->faculty_id . "'
 and   offer_type='" . $request->offer_type . "'
 and department_id = '" . $request->department . "'
  and  program_id ='" . $request->programs . "'
        ");
        } else {
            //            dd('ye idhr agaya sukoon sai');
            $result_sheet = DB::select("
        SELECT
  student_id,
  (SELECT student_name FROM students_enrollment WHERE student_id = a.student_id) AS Student_Name,
  (SELECT gr_no FROM students_enrollment WHERE student_id = a.student_id) AS Gr_No,
  (SELECT MAX (CGPA) FROM CGPA_STUDENTS_EXCLUDING_F   WHERE STUDENT_ID = a.student_id) AS CGPA,
  gpa,
  (SELECT program_id FROM students_enrollment_report WHERE student_id = a.student_id) AS Program_id,
  (SELECT program_Short_name FROM programs WHERE program_id = (SELECT program_id FROM students_enrollment_report WHERE student_id = a.student_id)) AS Program,
  CLASS_CODE_ID,
  NO_OF_SUBJECTS,
  No_of_pass_subjects,
  NO_OF_CREDIT_HRS,
  No_of_fail_subjects,
  no_of_credit_hrs
FROM students_offered_semester_gpa a
  where Project_id='" . $request->project_id . "'
  and faculty_id = '" . $request->faculty_id . "'
 and   offer_type='" . $request->offer_type . "'
        ");
        }
        return view('examination.posted_exam.offered_courses_list', [
            'offer_type' => $offer_type, 'project' => $project,
            'faculty' => $faculty, 'program' => $program, 'result_sheet' => $result_sheet
        ]);
    }

    public  function offered_course_result(Request $request)
    {
        $projectid = $request->session()->get('projectid');
        $facultyid  = $request->session()->get('facultyid');
        $offer_type = $request->session()->get('offer_type');
        $programid = $request->session()->get('programid');
        $department = $request->session()->get('department');
        $batch = $request->session()->get('batch');
        $faculties = DB::select("select faculty_id,faculty from faculties where faculty_id = '" . $facultyid . "' ");
        $project = DB::select("select project_id,project from projects where project_id = '" . $projectid . "' ");
        if ($programid != null && $department != null && $batch != null) {
            //            dd('all params are null');
            $query_report = DB::select("
        SELECT
  student_id,
  (SELECT student_name FROM students_enrollment WHERE student_id = a.student_id) AS Student_Name,
  (SELECT gr_no FROM students_enrollment WHERE student_id = a.student_id) AS Gr_No,
  (SELECT MAX (CGPA) FROM CGPA_STUDENTS_EXCLUDING_F   WHERE STUDENT_ID = a.student_id) AS CGPA,
  gpa,
  (SELECT program_id FROM students_enrollment_report WHERE student_id = a.student_id) AS Program_id,
  (SELECT program_Short_name FROM programs WHERE program_id = (SELECT program_id FROM students_enrollment_report WHERE student_id = a.student_id)) AS Program,
  CLASS_CODE_ID,
  NO_OF_SUBJECTS,
  No_of_pass_subjects,
  NO_OF_CREDIT_HRS,
  No_of_fail_subjects,
  no_of_credit_hrs
FROM students_offered_semester_gpa a
  where Project_id='" . $projectid . "'
  and  program_id ='" . $programid . "'
  and faculty_id = '" . $facultyid . "'
 and   offer_type='" . $offer_type . "'
 and department_id = '" . $department . "'
 and class_code_id = '" . $batch . "'
 ORDER BY Program
 ");
        } elseif ($programid == null && $batch == null && $department != null) {
            //            dd('all $programid && $batch are null');
            $query_report = DB::select("
        SELECT
  student_id,
  (SELECT student_name FROM students_enrollment WHERE student_id = a.student_id) AS Student_Name,
  (SELECT gr_no FROM students_enrollment WHERE student_id = a.student_id) AS Gr_No,
  (SELECT MAX (CGPA) FROM CGPA_STUDENTS_EXCLUDING_F   WHERE STUDENT_ID = a.student_id) AS CGPA,
  gpa,
  (SELECT program_id FROM students_enrollment_report WHERE student_id = a.student_id) AS Program_id,
  (SELECT program_Short_name FROM programs WHERE program_id = (SELECT program_id FROM students_enrollment_report WHERE student_id = a.student_id)) AS Program,
  CLASS_CODE_ID,
  NO_OF_SUBJECTS,
  No_of_pass_subjects,
  NO_OF_CREDIT_HRS,
  No_of_fail_subjects,
  no_of_credit_hrs
FROM students_offered_semester_gpa a
  where Project_id='" . $projectid . "'
  and faculty_id = '" . $facultyid . "'
 and   offer_type='" . $offer_type . "'
 and department_id = '" . $department . "'
 ORDER BY Program
 ");
        } elseif ($batch == null && $programid != null) {
            //            dd('all $batch are null');
            $query_report = DB::select("
        SELECT
  student_id,
  (SELECT student_name FROM students_enrollment WHERE student_id = a.student_id) AS Student_Name,
  (SELECT gr_no FROM students_enrollment WHERE student_id = a.student_id) AS Gr_No,
  (SELECT MAX (CGPA) FROM CGPA_STUDENTS_EXCLUDING_F   WHERE STUDENT_ID = a.student_id) AS CGPA,
  gpa,
  (SELECT program_id FROM students_enrollment_report WHERE student_id = a.student_id) AS Program_id,
  (SELECT program_Short_name FROM programs WHERE program_id = (SELECT program_id FROM students_enrollment_report WHERE student_id = a.student_id)) AS Program,
  CLASS_CODE_ID,
  NO_OF_SUBJECTS,
  No_of_pass_subjects,
  NO_OF_CREDIT_HRS,
  No_of_fail_subjects,
  no_of_credit_hrs
FROM students_offered_semester_gpa a
  where Project_id='" . $projectid . "'
  and faculty_id = '" . $facultyid . "'
 and   offer_type='" . $offer_type . "'
 and department_id = '" . $department . "'
  and  program_id ='" . $programid . "'
 ORDER BY Program
 ");
        } else {

            //            dd('all $programid && $batch and department are null');
            $query_report = DB::select("
        SELECT
  student_id,
  (SELECT student_name FROM students_enrollment WHERE student_id = a.student_id) AS Student_Name,
  (SELECT gr_no FROM students_enrollment WHERE student_id = a.student_id) AS Gr_No,
  (SELECT MAX (CGPA) FROM CGPA_STUDENTS_EXCLUDING_F   WHERE STUDENT_ID = a.student_id) AS CGPA,
  gpa,
  (SELECT program_id FROM students_enrollment_report WHERE student_id = a.student_id) AS Program_id,
  (SELECT program_Short_name FROM programs WHERE program_id = (SELECT program_id FROM students_enrollment_report WHERE student_id = a.student_id)) AS Program,
  CLASS_CODE_ID,
  NO_OF_SUBJECTS,
  No_of_pass_subjects,
  NO_OF_CREDIT_HRS,
  No_of_fail_subjects,
  no_of_credit_hrs
FROM students_offered_semester_gpa a
  where Project_id='" . $projectid . "'
  and faculty_id = '" . $facultyid . "'
 and   offer_type='" . $offer_type . "'
 ORDER BY Program
 ");
        }

        \Illuminate\Support\Facades\Config::set('tcpdf.page_orientation', 'L');
        PDF::reset();
        //****************SET HEADER*****************************************
        PDF::setHeaderCallback(function ($pdf) {
            $projectid = Session::get('projectid');
            $facultyid  = Session::get('facultyid');
            $offer_type = Session::get('offer_type');
            $faculties = DB::select("select faculty_id,faculty from faculties where faculty_id = '" . $facultyid . "' ");
            $project = DB::select("select project_id,project from projects where project_id = '" . $projectid . "' ");
            // Set font
            $pdf->SetFont('helvetica', 'B', 10);
            // Title
            $logo = url("/public/assets/images/favicon.png");
            $pdf->Image($logo, -2, -4, 30, 28, 'PNG', '', 'T', false, 10, '', false, false, 10, false, false, false);
            PDF::SetFont('helvetica', 'B', 12);
            $pdf->Text(23, 4, "HAMDARD UNIVERSITY");
            $pdf->SetFont('helvetica', 'R', 9);
            if ($project != null) {
                $pdf->Text(23, 9, $project[0]->project);
            }

            $pdf->SetFont('helvetica', 'R', 9);
            if ($faculties != null) {
                $pdf->Text(23, 13, $faculties[0]->faculty);
            }
            $pdf->SetFont('helvetica', 'R', 9);
            if ($facultyid != null) {
                $pdf->Text(23, 17, $offer_type);
            }
            $pdf->SetY(-500);
            $pdf->SetFont('helvetica', 'I', 8);
            PDF::Cell(517, 1, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
            $designation = '';
            $designationN = '';
            $designation = '<table border="1" cellpadding="3">';
            $designation .= '<tr style="font-size: 12px;font-weight: bolder;height: 100px;font-style: italic;">
            <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 35px;"><strong>S.No</strong></td>
     <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 59px;"><strong>Student Id</strong></td>
     <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 100px;"><strong>Student Gr No</strong></td>
      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 185px;"><strong>Student Name</strong></td>
      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 40px;"><strong>No. Of Subj</strong></td>
      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 40px;"><strong>No. Of CrHrs</strong></td>
      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 40px;"><strong>No. Of Pass</strong></td>
      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 40px;"><strong>No. Of Fail</strong></td>
      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 60px;"><strong>Std GPA</strong></td>
      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 60px;"><strong>Sem GPA</strong></td>
      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 90px;"><strong>Program</strong></td>
          </tr>';
        });

        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Convocation Report');
        PDF::SetSubject('Convocation Report');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        // set font
        PDF::AddPage();
        //        PDF::setPrintHeader(true);
        PDF::SetFont('helvetica', 'B', 10);


        // get the current page break margin
        $bMargin = PDF::getBreakMargin();
        $dates = date('Y-m-d', time());
        $auto_page_break = PDF::getAutoPageBreak();
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        $designation = '';
        $designationN = '';

        $designation = '<table border="1" cellpadding="3">';
        //        foreach($semester as $sem) {
        $designation .= '<tr style="font-size: 12px;font-weight: bolder;height: 100px;font-style: italic;">
            <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 35px;"><strong>S.No</strong></td>
     <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 59px;"><strong>Student Id</strong></td>
     <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 100px;"><strong>Student Gr No</strong></td>
      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 185px;"><strong>Student Name</strong></td>
      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 40px;"><strong>No. Of Subj</strong></td>
      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 40px;"><strong>No. Of CrHrs</strong></td>
      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 40px;"><strong>No. Of Pass</strong></td>
      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 40px;"><strong>No. Of Fail</strong></td>
      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 60px;"><strong>Std GPA</strong></td>
      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 60px;"><strong>Sem GPA</strong></td>
      <td style="font-size: 12px;font-weight: bolder;height: 30px;background-color: #2C3E50;color: white;text-align: center;width: 90px;"><strong>Program</strong></td>
          </tr>';

        $i = 0;
        $test = 0;

        foreach ($query_report as $key => $val) {
            $designation .= '<tr style="font-size: 10px;padding: 1rem;text-align: center;">

                            <td style="width: 35px;">' . ++$key . '</td>
                            <td style="width: 59px;">' . $val->student_id . '</td>
                            <td style="width: 100px;">' . $val->gr_no . '</td>
                             <td style="width: 185px;">' . $val->student_name . '</td>
                                                                                   <td style="width: 40px;">' . $val->no_of_subjects . '</td>
                                                        <td style="width: 40px;">' . $val->no_of_credit_hrs . '</td>
                            <td style="width: 40px;">' . $val->no_of_pass_subjects . '</td>
                            <td style="width: 40px;">' . $val->no_of_fail_subjects . '</td>
                            <td style="width: 60px;">' . $val->cgpa . '</td>
                            <td style="width: 60px;">' . $val->gpa . '</td>
                            <td style="width: 90px;">' . $val->program . '</td>
                        </tr>';
            $i++;
        }
        $designation .= '</table>';

        PDF::writeHTMLCell(182, 155, 39, 32, $designation, 0, 0, 0, true, '', true);
        PDF::Output('Convocation Report Position.pdf', 'I');
    }

    public function search_result(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $employee_id = $userprofile->emp_id;
        $project = DB::select("select project,project_id from projects where project_id in
                                              (select project_id from table(populate_projects('" . $employee_id . "'))) order by project_id");
        $offer_type = [];
        $faculty = DB::select("select faculty as faculty,faculty_id from faculties
                                     where faculty_id in (select faculty_id from table(populate_faculties('" . $employee_id . "')))
                                     order by faculty");
        $program = [];
        $result_sheet = [];
        $queries = DB::select("
        select
STUDENT_ID,
(select initcap(student_name) from students_enrollment where student_id=a.student_id) as Student_Name,
OFFER_NO,
offer_type,
offer_no as offer_no_Display,
CLASS_CODE_ID,
ENTRY_DATE,
entry_date as entry_date_display,
EXAM_DATE,
SEMESTER_ID,
COURSE_ID,
EMP_ID,
ENTRY_USER,
(select course_title from courses where course_id=a.course_id) as Course,
(select credit_hrs from courses where course_id=a.course_id) as CrHrs,
(select emp_name from employees where emp_id=a.emp_id) emp_name,
(select emp_name from employees where emp_id=a.entry_user) Entry_User_Display,
written_test,
written_test_obt
from STUDENTS_EXAMS a
where class_Code_id='" . $request->batch . "'
and   course_id='" . $request->course . "'
order by student_name

        ");
        return view('examination.add_edit_prev_exam_data.add_edit_prev_exam_data', [
            'offer_type' => $offer_type, 'project' => $project,
            'faculty' => $faculty, 'program' => $program, 'result_sheet' => $result_sheet, 'queries' => $queries
        ]);
    }

    // Ajax calls
    public function getexamdept(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $employee_id = $userprofile->emp_id;
        $search_data = DB::select("select department_name,department_id from departments where
                                                          faculty_id='" . $request->faculty_id . "' order by 1");
        $output = [
            'response' => [
                'code' => 200,
                'data' => $search_data
            ]
        ];
        return response()->json($output);
    }

    public function getexamprg(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $employee_id = $userprofile->emp_id;
        $search_data = DB::select("select program_short_name,program_name,program_id from programs where
                                                       department_id='" . $request->department . "'");
        $output = [
            'response' => [
                'code' => 200,
                'data' => $search_data
            ]
        ];
        return response()->json($output);
    }

    public function getexambatch(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $employee_id = $userprofile->emp_id;
        $search_data = DB::select("select class_Code,class_code_id from main_class_codes where program_id='" . $request->program . "'
                                                        and  project_id='" . $request->project_id . "' order by semester_id,class_Code_id");
        $output = [
            'response' => [
                'code' => 200,
                'data' => $search_data
            ]
        ];
        return response()->json($output);
    }

    public function getexamcourse(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $employee_id = $userprofile->emp_id;
        $search_data = DB::select("select course_title,course_id
from courses
where course_id in (select course_id from class_code_Semester_courses
                    where class_Code_id='" . $request->batch . "'
                    )
order by course_title");
        $output = [
            'response' => [
                'code' => 200,
                'data' => $search_data
            ]
        ];
        return response()->json($output);
    }
}

<?php

namespace App\Http\Controllers\Examination\PostedExamManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PassoutListController extends Controller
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
        $not_yet_passout = [];
        $passout_list = [];
        return view(
            'examination.posted_exam_result.passout_list',
            [
                'project' => $project, 'faculty' => $faculty, 'passout_list' => $passout_list, 'not_yet_passout' => $not_yet_passout
            ]
        );
    }
    public function getPassBatch(Request $request)
    {
        //        dd($request);
        //        $program=DB::select("
        //        ");
        $search_data = DB::select("SELECT class_code||'  ('||(select semester_name from semesters where semester_id=a.semester_id)||')' as Class_code,class_code_id
from main_class_codes a
 where program_id='" . $request->program . "'
        and  project_id='" . $request->project_id . "'
order by semester_id,class_code_id desc");

        $output = [
            'response' => [
                'code' => 200,
                'data' => $search_data
            ]
        ];
        return response()->json($output);
    }
    public function notYetPassoutList(Request $request)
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
        $not_yet_passout = DB::select("select STUDENT_ID,
       (select reg_no from students_enrollment where student_id=a.student_id) as Reg_No,
       (select student_name from students_enrollment where student_id=a.student_id) as Name,
       (select student_email from students_enrollment where student_id=a.student_id) as Email,
       (select gender from students_enrollment where student_id=a.student_id) as Gender,
       (select father_name from students_enrollment where student_id=a.student_id) as FName,
       (select student_cell_no from students_enrollment where student_id=a.student_id) as Cell_No,
        CLASS_CODE_ID,
       MIN_CREDIT_HRS,
       PASS_CREDIT_HRS,
       EXAM_DATE,
       NO_OF_SUBJECTS,
       obtained_marks,
       total_marks,
       CGPA,
       PROJECT_ID,
       PROGRAM_ID,
       CLASS_CODE,
       BATCH_ENROLLMENT_DATE,
'View DMC' as DMC
  from PASSOUT_STUDENTS a
where  pass_Credit_hrs<min_credit_hrs
and trim(class_code_id)='" . $request->batches . "'
and student_id not in (select student_id from students_pass_and_fail_exams where student_id=a.student_id and grade='F')
and   '" . $request->batches . "' is not null
order by cgpa desc");

        $passout_list = DB::select("select STUDENT_ID,
       (select reg_no from students_enrollment where student_id=a.student_id) as Reg_No,
       (select student_name from students_enrollment where student_id=a.student_id) as Name,
       (select student_email from students_enrollment where student_id=a.student_id) as Email,
       (select gender from students_enrollment where student_id=a.student_id) as Gender,
       (select father_name from students_enrollment where student_id=a.student_id) as FName,
       (select student_cell_no from students_enrollment where student_id=a.student_id) as Cell_No,
        CLASS_CODE_ID,
       MIN_CREDIT_HRS,
       PASS_CREDIT_HRS,
       EXAM_DATE,
       NO_OF_SUBJECTS,
       obtained_marks,
       total_marks,
       CGPA,
       PROJECT_ID,
       PROGRAM_ID,
       CLASS_CODE,
       BATCH_ENROLLMENT_DATE,
'View DMC' as DMC
  from PASSOUT_STUDENTS a
where  pass_Credit_hrs>=min_credit_hrs
and trim(class_code_id)='" . $request->batches . "'
and student_id not in (select student_id from students_pass_and_fail_exams where student_id=a.student_id and grade='F')
and  '" . $request->batches . "'  is not null
order by cgpa desc");

        return view(
            'examination.posted_exam_result.passout_list',
            [
                'project' => $project, 'not_yet_passout' => $not_yet_passout, 'passout_list' => $passout_list, 'faculty' => $faculty
            ]
        );
    }
}

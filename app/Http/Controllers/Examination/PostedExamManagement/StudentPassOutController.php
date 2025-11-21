<?php

namespace App\Http\Controllers\Examination\PostedExamManagement;

use Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Session;

class StudentPassOutController extends Controller
{
    public function index(Request $request)
    {
        $emp_id = Auth::user()->emp_id;
        $offer_type_input = "";
        $project_id_input = "";
        $faculty_id_input = "";
        $offer_type = DB::select('select year a,year b from offer_types order by to_number(substr(year,-4)) desc,sno');
        // dd($offer_type);
        $projects_list = DB::select("select project,project_id from projects
                                    where project_id in (select project_id from table(populate_projects('$emp_id')))
                                    order by project_id");

        $faculty = DB::select("select faculty,faculty_id from faculties
                                where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                order by faculty_id");

                                $passoutStudents = DB::select("
                                SELECT a.STUDENT_ID,
                                       (SELECT reg_no FROM students_enrollment WHERE student_id = a.student_id) AS Reg_No,
                                       (SELECT student_name FROM students_enrollment WHERE student_id = a.student_id) AS Name,
                                       (SELECT student_email FROM students_enrollment WHERE student_id = a.student_id) AS Email,
                                       (SELECT gender FROM students_enrollment WHERE student_id = a.student_id) AS Gender,
                                       (SELECT father_name FROM students_enrollment WHERE student_id = a.student_id) AS FName,
                                       (SELECT student_cell_no FROM students_enrollment WHERE student_id = a.student_id) AS Cell_No,
                                       a.CLASS_CODE_ID,
                                       a.MIN_CREDIT_HRS,
                                       a.PASS_CREDIT_HRS,
                                       a.EXAM_DATE,
                                       a.NO_OF_SUBJECTS,
                                       a.obtained_marks,
                                       a.total_marks,
                                       a.CGPA,
                                       a.PROJECT_ID,
                                       a.PROGRAM_ID,
                                       a.CLASS_CODE,
                                       a.BATCH_ENROLLMENT_DATE,
                                       'View DMC' AS DMC
                                FROM PASSOUT_STUDENTS a
                                WHERE a.pass_Credit_hrs >= a.min_credit_hrs 
                                AND TRIM(a.class_code_id) = ?
                                AND a.student_id NOT IN (
                                    SELECT student_id 
                                    FROM students_pass_and_fail_exams 
                                    WHERE student_id = a.student_id AND grade = 'F'
                                )
                                AND ? IS NOT NULL
                                ORDER BY a.CGPA DESC
                            ", [$request->class_code, $request->class_code]);
                            
                            

                                $NotYetPassoutStudents = DB::select("
    SELECT a.STUDENT_ID,
           (SELECT reg_no FROM students_enrollment WHERE student_id = a.student_id) AS Reg_No,
           (SELECT student_name FROM students_enrollment WHERE student_id = a.student_id) AS Name,
           (SELECT student_email FROM students_enrollment WHERE student_id = a.student_id) AS Email,
           (SELECT gender FROM students_enrollment WHERE student_id = a.student_id) AS Gender,
           (SELECT father_name FROM students_enrollment WHERE student_id = a.student_id) AS FName,
           (SELECT student_cell_no FROM students_enrollment WHERE student_id = a.student_id) AS Cell_No,
           a.CLASS_CODE_ID,
           a.MIN_CREDIT_HRS,
           a.PASS_CREDIT_HRS,
           a.EXAM_DATE,
           a.NO_OF_SUBJECTS,
           a.obtained_marks,
           a.total_marks,
           a.CGPA,
           a.PROJECT_ID,
           a.PROGRAM_ID,
           a.CLASS_CODE,
           a.BATCH_ENROLLMENT_DATE,
           'View DMC' AS DMC
    FROM PASSOUT_STUDENTS a
    WHERE a.pass_Credit_hrs < a.min_credit_hrs 
    AND TRIM(a.class_code_id) = ?
    AND a.student_id NOT IN (
        SELECT student_id 
        FROM students_pass_and_fail_exams 
        WHERE student_id = a.student_id AND grade = 'F'
    )
    AND ? IS NOT NULL
    ORDER BY a.CGPA DESC
", [$request->class_code, $request->class_code]);

                            
                            

        // dd($NotYetPassoutStudents);
        return view(
            'examination.posted_exam.passout_list.passout',
            [
                'offer_type' => $offer_type,
                'offer_type_input' => $offer_type_input,
                'project_id_input' => $project_id_input,
                'faculty_id_input' => $faculty_id_input,
                'projects_list' => $projects_list,
                'passoutStudents' => $passoutStudents,
                'NotYetPassoutStudents' => $NotYetPassoutStudents,
                'faculty' => $faculty
            ]
        );
    }

}
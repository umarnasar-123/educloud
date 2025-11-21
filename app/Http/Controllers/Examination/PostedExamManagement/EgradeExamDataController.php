<?php

namespace App\Http\Controllers\Examination\PostedExamManagement;

use Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Session;

class EgradeExamDataController extends Controller
{
    public function create()
    {
        $data = [];
        $searchstudent = [];
        $student_id = "";
        $dataset = [];
        return view('examination.posted_exam.edit_egrade_exam_data.edit_egrade_exam_data', [
            'data' => $data,
            'searchstudent' => $searchstudent, 'student_id' => $student_id, 'dataset' => $dataset
        ]);
    }

    public function new_data()
    {
        $data = DB::select("select course_title,course_id from courses
where course_id in (select course_id from class_code_Semester_courses where class_Code_id=
(select class_code_id from students_enrollment where student_id='" . Session::get('students_id') . "'))
order by course_title");
        return view('examination.posted_exam.edit_egrade_exam_data.create', ['data' => $data]);
    }

    public function index(Request $request)
    {
        $searchstudent = $request->input('searchstudents');
        Session::put('students_id', $searchstudent);
        $data = "";
        $student_id = $request->searchstudents;
        //    $student_id="";
        $search_message = true;
        //        $existing_limit="";
        if (isset($request->submitbtn)) {
            $search_message = false;
            $student_id = $student_id;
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
        $dataset = DB::select("select
semester_id,
 (select semester_name from semesters where semester_id=a.semester_id) as Semester,
course_id,
(select course_code from courses where course_id=a.course_id) course_Code,
(select initcap(course_title) from courses where course_id=a.course_id) course_title,
(select to_number(credit_hrs) from courses where course_id=a.course_id) credit_hrs,
obtained_marks,
total_marks,
grade,
gpa,
gpa*(select to_number(credit_hrs) from courses where course_id=a.course_id) Grade_Point,
case
  when grade='E' then
       'Edit'
  else
       null
end Edit,
(select count(*) from students_exams where course_id=a.course_id and student_id=a.student_id) as Occurrence
from students_pass_and_fail_exams a
where student_id='" . $student_id . "'
and grade='E'
order by semester_id,upper(course_title)");

        return view('examination.posted_exam.edit_egrade_exam_data.edit_egrade_exam_data', [
            'data' => $data,
            'searchstudent' => $searchstudent, 'student_id' => $student_id, 'dataset' => $dataset
        ]);
    }
}

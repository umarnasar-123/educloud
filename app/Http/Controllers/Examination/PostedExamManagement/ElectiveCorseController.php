<?php

namespace App\Http\Controllers\Examination\PostedExamManagement;

use Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Session;

class ElectiveCorseController extends Controller
{
    public function create(Request $request)
    {
        $searchstudent = $request->input('searchstdid');
        $data = [];
        $student_id = "";
        $dataset = [];
        $semester = [];
        return view('examination.posted_exam.elective_course.index', [
            'data' => $data,
            'searchstudent' => $searchstudent, 'dataset' => $dataset, 'semester' => $semester, 'student_id' => $student_id
        ]);
    }

    public function result(Request $request)
    {
        $searchstudent = $request->input('searchstudents');
        $data = "";
        $search_message = true;
        $student_id = $request->searchstudents;
        $emp_id = $request->session()->get('userinfo');
        $id_emp  = $emp_id->emp_name;
        if (isset($request->submitbtn)) {
            $search_message = false;
            $student_id = $request->searchstudents;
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
        $semester = DB::select("select
distinct semester_id,
 (select semester_name from semesters where semester_id=a.semester_id) as Semester
from students_pass_and_fail_exams a
where a.student_id='" . $request->searchstudents . "'
and offer_type not in (select offer_type from temporary_not_showing_result
                     where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $request->searchstudents . "')
                    )
order by semester_id");
        $dataset = DB::select("
        select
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
  when grade<>'E' then
       'Edit'
  else
       null
end Edit,
(select count(*) from students_exams where course_id=a.course_id and student_id=a.student_id) as Occurrence
from students_pass_and_fail_exams a
where student_id='" . $request->searchstudents . "'
order by semester_id,upper(course_title)
        ");
        return view('examination.posted_exam.elective_course.index', [
            'data' => $data,
            'searchstudent' => $searchstudent, 'dataset' => $dataset, 'semester' => $semester, 'student_id' => $student_id
        ]);
    }
    public function editElectiveCourse(Request $request)
    {
        $edit_elective_courrse = DB::select("select STUDENT_ID,OFFER_NO,offer_no as offer_no_Display,
        CLASS_CODE_ID,EXAM_DATE,ENTRY_DATE,ENTRY_DATE AS ENTRY_DATE_DISPLAY,
        OFFER_TYPE,SEMESTER_ID,COURSE_ID,EMP_ID,ENTRY_USER,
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
        where student_id='" . $request->student_id . "'
        and (entry_date=to_date(sysdate) or course_id='" . $request->course_id . "')
        order by EXAM_date desc");
        $semester = DB::select("select semester_name,semester_id
        from semesters
        where semester_id<>-1
        and semester_id in (select semester_id from program_Semesters
                              where program_id=(select program_id from students_enrollment_report where student_id='" . $request->student_id . "')
                             )
        order by semester_id");

        $data = "";
        $search_message = true;

        $student_id = "";
        $student_id = $request->student_id;
        if (isset($request->submitbtn)) {
            $search_message = false;
            $student_id = $request->student_id;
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

        $searchstudent = $request->student_id;
        $dataset = [];
        $emp_id = $request->session()->get('userinfo');

        $id_emp  = $emp_id->emp_name;
        return view('examination.posted_exam.elective_course.edit_elective_course_semester', [
            'data' => $data,
            'searchstudent' => $searchstudent, 'dataset' => $dataset, 'semester' => $semester, 'student_id' => $student_id, 'edit_elective_courrse' => $edit_elective_courrse
        ]);
    }
    public function updateElectiveSemester(Request $request)
    {
        $update_semester = DB::statement("
        UPDATE students_exams
        SET semester_id='{$request->semester_id}'
        WHERE student_id='{$request->student_id}' AND course_id='{$request->course_id}'
        ");
        return redirect('/set/elective/course/result?searchstudents=' . $request->student_id . '&submitbtn=submitbtn')->with('success', 'Updated Successfully');
    }
}

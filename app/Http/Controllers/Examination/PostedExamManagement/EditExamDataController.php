<?php

namespace App\Http\Controllers\Examination\PostedExamManagement;

use App\Models\Academia\AdmissionInquiryFollowup;
use Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Session;

class EditExamDataController extends Controller
{
    public function create(Request $request)
    {
        $searchstudent = $request->input('searchstdid');
        $data = [];
        $student_id = "";
        $courses = [];
        $dataset = [];
        $semester = [];
        $id_emp = "";
        $edit_exam = [];
        return view('examination.posted_exam.add_exam_data.index', [
            'data' => $data,
            'searchstudent' => $searchstudent, 'student_id' => $student_id, 'dataset' => $dataset, 'semester' => $semester, 'courses' => $courses, 'id_emp' => $id_emp, 'edit_exam' => $edit_exam
        ]);
    }

    public function result(Request $request)
    {
        $searchstudent = $request->input('searchstudents');
        $emp_id = $request->session()->get('userinfo');
        $id_emp = $emp_id->emp_id;
        $data = "";
        $search_message = true;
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
        where a.student_id='" . $searchstudent . "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $request->searchstdid . "')
                            )
        order by semester_id");

        $dataset = DB::select("select semester_id,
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
        where student_id='" . $searchstudent . "'
        order by semester_id,upper(course_title)");

        $courses = DB::select("
        select course_title,course_id from courses
        where course_id in (select course_id from class_code_Semester_courses where class_Code_id=(select class_code_id from students_enrollment where student_id='" . $searchstudent . "'))
        order by course_title");

        $edit_exam = DB::select("select * from students_exams where course_id='" . $request->course_id . "'
        and student_id='" . $request->student_id . "'");
        return view('examination.posted_exam.add_exam_data.index', [
            'data' => $data,
            'searchstudent' => $searchstudent, 'student_id' => $student_id, 'dataset' => $dataset, 'semester' => $semester, 'courses' => $courses, 'id_emp' => $id_emp, 'edit_exam' => $edit_exam
        ]);
    }

    public function addNewExamData(Request $request)
    {

        foreach ($request['student_detail'] as $key => $val) {
            //            $due_date=date('Y-m-d', $val['entry_date']);
            $exam_date = date('Y-m-d', strtotime($val['entry_date']));
            $entry_date = date('Y-m-d', strtotime($val['entry_date']));

            $class_code = DB::select(" select class_code_id as v_class_code_id from students_enrollment where student_id='" . $request->student_id . "'");

            $value = DB::table('students_exams')
                ->insert([
                    'student_id' => $request->student_id,
                    'written_test' => $val['written_test'],
                    'exam_date' => $exam_date,
                    'entry_user' => $val['entry_user'],
                    'entry_date' => $entry_date,
                    'written_test_obt' => $val['written_test_obt'],
                    'semester_id' => $val['semester_id'],
                    'offer_type' => $val['offer_type'],
                    'course_id' => $val['course_id'],
                    'class_code_id' => $class_code[0]->v_class_code_id,
                ]);
        }
        return redirect()->back()->with('success', 'Successfully Added New Exam');
    }

    public function editExamData(Request $request)
    {
        dd(1);
        $searchstudent = $request->student_id;
        $emp_id = $request->session()->get('userinfo');
        $id_emp = $emp_id->emp_id;

        $data = [];
        $student_id = "";
        $semester = DB::select("select
        distinct semester_id,
         (select semester_name from semesters where semester_id=a.semester_id) as Semester
        from students_pass_and_fail_exams a
        where a.student_id='" . $searchstudent . "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $request->searchstdid . "')
                            )
        order by semester_id");

        $data = "";
        $search_message = true;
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

        $courses = DB::select("
        select course_title,course_id from courses
        where course_id in (select course_id from class_code_Semester_courses where class_Code_id=(select class_code_id from students_enrollment where student_id='" . $searchstudent . "'))
        order by course_title");

        $edit_exam = DB::select("select * from students_exams where course_id='" . $request->course_id . "'
        and student_id='" . $request->student_id . "'");

        $dataset = [];
        return view('examination.posted_exam.add_exam_data.edit_exam_data', [
            'data' => $data,
            'searchstudent' => $searchstudent, 'student_id' => $student_id, 'dataset' => $dataset, 'semester' => $semester, 'courses' => $courses, 'id_emp' => $id_emp, 'edit_exam' => $edit_exam
        ]);
    }

    public function updateExamData(Request $request)
    {
        $exam_date = date('Y-m-d', strtotime($request->exam_date));
        $entry_date = date('Y-m-d', strtotime($request->entry_date));
        $class_code = DB::select(" select class_code_id as v_class_code_id from students_enrollment where student_id='" . $request->student_id . "'");
        $value = DB::statement("
    UPDATE students_exams
    SET student_id = '{$request->student_id}', written_test = '{$request->written_test}', exam_date = '{$exam_date}', entry_user = '{$request->entry_user}',
        entry_date = '{$entry_date}', written_test_obt = '{$request->written_test_obt}', semester_id = '{$request->semester_id}',
        offer_type = '{$request->offer_type}', course_id = '{$request->course_id}', class_code_id = '{$class_code[0]->v_class_code_id}'
    WHERE course_id = '{$request->course_id}' AND student_id = '{$request->student_id}'");

        return redirect('/add/exam/data/result?searchstudents=' . $request->student_id . '&submitbtn=submitbtn')->with('success', 'Updated Successfully');
    }
}

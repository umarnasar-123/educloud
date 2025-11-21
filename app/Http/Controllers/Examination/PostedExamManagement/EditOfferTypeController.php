<?php

namespace App\Http\Controllers\Examination\PostedExamManagement;

use Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Session;

class EditOfferTypeController extends Controller
{
    public function create(Request $request)
    {
        $searchstudent = $request->input('searchstdid');
        $data = [];
        $student_id = "";
        $dataset = [];
        $semester = [];
        return view('examination.posted_exam.edit_offer_type.index', [
            'data' => $data,
            'searchstudent' => $searchstudent, 'student_id' => $student_id, 'dataset' => $dataset, 'semester' => $semester
        ]);
    }

    public function result(Request $request)
    {

        $searchstudent = $request->input('searchstudents');
        $data = "";
        $search_message = true;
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
        where a.student_id='" . $searchstudent . "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $request->searchstdid . "')
                            )
        order by semester_id");
        $dataset = DB::select("
                select
        semester_id,
        offer_type,
        offer_no,
         (select semester_name from semesters where semester_id=a.semester_id) as Semester,
        course_id,
        (select course_code from courses where course_id=a.course_id) course_Code,
        (select initcap(course_title) from courses where course_id=a.course_id) course_title,
        (select to_number(credit_hrs) from courses where course_id=a.course_id) credit_hrs,
        obtained_marks,
        total_marks,
        grade,
        exam_date,
        (select emp_name from employees where emp_id=a.entry_user) as Entry_By,
        'Edit' as Edit
        from students_exams_history a
        where student_id='" . $searchstudent . "'
        order by substr(offer_type,-4) desc,
        decode(substr(offer_type,1,2),'Sp','A'||offer_type,'Su','B'||offer_type,'Fa','C'||offer_type,null,'D') desc,
        exam_Date desc,upper(course_title),grade desc
                ");
        return view('examination.posted_exam.edit_offer_type.index', [
            'data' => $data,
            'searchstudent' => $searchstudent, 'student_id' => $student_id, 'dataset' => $dataset, 'id_emp' => $id_emp, 'semester' => $semester
        ]);
    }

    public function editOfferType(Request $request)
    {
        $edit_exam = DB::select("select STUDENT_ID,OFFER_NO,offer_no as offer_no_Display,CLASS_CODE_ID,EXAM_DATE,
        ENTRY_DATE,ENTRY_DATE AS ENTRY_DATE_DISPLAY,OFFER_TYPE,SEMESTER_ID,COURSE_ID,EMP_ID,ENTRY_USER,
        (select course_title from courses where course_id=a.course_id) as Course,
        (select credit_hrs from courses where course_id=a.course_id) as CrHrs,
        (select emp_name from employees where emp_id=a.emp_id) emp_name,
        (select emp_name from employees where emp_id=a.entry_user) Entry_User_Display,
        written_test,written_test_obt
        from STUDENTS_EXAMS a
        where student_id='" . $request->student_id . "'
        and (entry_date=to_date(sysdate) or course_id='" . $request->course_id . "')
        order by EXAM_date desc");
        $data = "";
        $search_message = true;
        $student_id = "";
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
        return view('examination.posted_exam.edit_offer_type.edit_offer_type', [
            'edit_exam' => $edit_exam, 'data' => $data, 'searchstudent' => $searchstudent, 'student_id' => $student_id, 'dataset' => $dataset, 'id_emp' => $id_emp
        ]);
    }

    public function updateOfferType(Request $request)
    {
        $value = DB::statement("
        UPDATE students_exams
        SET offer_type = '{$request->offer_type}'
        WHERE course_id = '{$request->course_id}' AND student_id = '{$request->student_id}'");
        return redirect('/add/offer/type/result?searchstudents=' . $request->student_id . '&submitbtn=submitbtn')->with('success', 'Updated Successfully');
    }
}

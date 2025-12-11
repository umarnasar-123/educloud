<?php

namespace App\Http\Controllers\StudentCenter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Students\StudentEnrollment;
use App\Traits\SearchStudentSessionData;
use Auth;
use Carbon\Carbon;
use Session;
use View;
use App\Models\User;

class StudentCourcesRegistrationController extends Controller
{
    use SearchStudentSessionData;
    public function student_curriculum()
    {
        return view('student_center.cources_registration.student_curriculum');
    }

    public function all_registered_cources()
    {
        return view('student_center.cources_registration.all_registered_cources');
    }

    public function change_std_offerno_section()
    {
        return view('student_center.cources_registration.change_std_offerno_section');
    }

    public function index(Request $request)
    {
        $course_curriculm = [];
        $semester = [];
        $grading_criteria = [];
        $data = "";
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;

        // $student_id = $request->searchstudents;
        //            $request->input('searchstudents');
        //        dd($student_id);
        $data = "";
        //    $student_id="";
        $search_message = true;
        //        $existing_limit="";
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        // if (isset($SubmitBtn)) {
        $search_message = false;
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
        // $data=StudentEnrollment::where('student_id',$student_id)->first();
        $emp_id = Auth::user()->emp_id;
        $data = DB::table('students_enrollment_report')
            ->where('student_id', $student_id)
            ->first();
$data = fetchLowercaseResults($data);


        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }

      // Course Curriculum
$course_curriculum = DB::table('class_code_semester_courses as a')
    ->leftJoin('course_prerequisite as b', 'a.course_id', '=', 'b.course_id')
    ->select(
        'a.semester_id',
        DB::raw("(select semester_name from semesters where semester_id = a.semester_id) as Semester"),
        'a.course_id',
        DB::raw("(select course_code from courses where course_id = a.course_id) as course_code"),
        DB::raw("(select course_title from courses where course_id = a.course_id) as course_title"),
        DB::raw("(select credit_hrs from courses where course_id = a.course_id) as credit_hrs"),
        DB::raw("(select total_marks from courses where course_id = a.course_id) as total_marks"),
        DB::raw("GROUP_CONCAT(b.prerequisite_course_id SEPARATOR ',') as PreReq")
    )
    ->where('a.class_code_id', function($query) use ($student_id) {
        $query->select('class_code_id')
              ->from('students_enrollment')
              ->where('student_id', $student_id)
              ->limit(1);
    })
    ->groupBy('a.semester_id', 'a.course_id')
    ->get();
$course_curriculum = fetchLowercaseResults($course_curriculum);

// Grading Criteria
$grading_criteria = DB::table('class_code_grade_crieteria')
    ->select('min_grade', 'max_grade', 'grade', 'gpa')
    ->whereIn('class_code_id', function($query) use ($student_id) {
        $query->select('class_code_id')
              ->from('students_enrollment_report')
              ->where('student_id', $student_id);
    })
    ->orderBy('min_grade', 'desc')
    ->get();
$grading_criteria = fetchLowercaseResults($grading_criteria);

// Semester PreRequisites
$semester = DB::table('class_code_semester_courses as a')
    ->leftJoin('course_prerequisite as b', 'a.course_id', '=', 'b.course_id')
    ->select(
        DB::raw("(select semester_name from semesters where semester_id = a.semester_id) as Semester"),
        DB::raw("GROUP_CONCAT(b.prerequisite_course_id SEPARATOR ',') as PreReq")
    )
    ->where('a.class_code_id', function($query) use ($student_id) {
        $query->select('class_code_id')
              ->from('students_enrollment')
              ->where('student_id', $student_id)
              ->limit(1);
    })
    ->groupBy('a.semester_id')
    ->get();
$semester = fetchLowercaseResults($semester);


        return view('student_center.course_registration.student_curriculum', [
            'course_curriculm' => $course_curriculm,
            'grading_criteria' => $grading_criteria,
            'semester' => $semester,
            'data' => $data,
            'student_id' => $student_id
        ]);
    }

    public function studentCurriculum(Request $request)
    {
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;

        // $student_id = $request->searchstudents;
        //            $request->input('searchstudents');
        //        dd($student_id);
        $data = "";
        //    $student_id="";
        $search_message = true;
        //        $existing_limit="";
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;

        if (isset($SubmitBtn)) {
            $search_message = false;
            $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                
                ->where('student_id', $student_id)
                ->first();
        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }

        $course_curriculm = DB::select("select a.semester_id,
                    (select semester_name from semesters where semester_id=a.semester_id) as Semester,
                    a.course_id,
                    (select course_code from courses where course_id=a.course_id) as course_Code,
                    (select course_title from courses where course_id=a.course_id) as course_Title,
                    (select to_number(credit_hrs) from courses where course_id=a.course_id) as credit_hrs,
                    (select total_marks from courses where course_id=a.course_id) as total_marks,
                    rtrim (xmlagg (xmlelement (e, b.PREREQUISITE_COURSE_ID||',')).extract ('//text()'), ',') PreReq
                    from class_code_semester_courses a,COURSE_PREREQUISITE b
                    where a.course_id=b.course_id(+)
                    and a.class_code_id=(select class_code_id from students_enrollment where student_id='" . $student_id . "')
                    group by a.semester_id,a.course_id
        ");

        $grading_criteria = DB::select("select
        MIN_GRADE,
        MAX_GRADE,
        GRADE,
        GPA
        from CLASS_CODE_GRADE_CRIETERIA
        where class_code_id in ( select class_code_id from students_enrollment_report where student_id='" . $student_id . "')
        order by min_grade desc
        ");

        $semester = DB::select("select (select semester_name from semesters where semester_id=a.semester_id) as Semester,
                    rtrim (xmlagg (xmlelement (e, b.PREREQUISITE_COURSE_ID||',')).extract ('//text()'), ',') PreReq
                    from class_code_semester_courses a,COURSE_PREREQUISITE b where a.course_id=b.course_id(+)
                    and a.class_code_id=(select class_code_id from students_enrollment where student_id='" . $student_id . "')
                    group by a.semester_id");

        return view('student_center.course_registration.student_curriculum', [
            'course_curriculm' => $course_curriculm,
            'grading_criteria' => $grading_criteria,
            'semester' => $semester,
            'data' => $data,
            'student_id' => $student_id
        ]);
    }

    public function registeredCoursesList(Request $request)
    {
        $registred_courses = [];
        $data = "";
        $student_id = "";
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;

      $registred_courses = DB::table('student_course_registeration as a')
    ->leftJoin('course_offering as co', 'co.offer_id', '=', 'a.base_offer_id')
    ->leftJoin('courses as c', 'c.course_id', '=', 'a.course_id')
    ->leftJoin('course_offering_detail as cod', 'cod.offer_no', '=', 'a.offer_no')
    ->leftJoin('employees as e', 'e.emp_id', '=', DB::raw('(select emp_id from course_offering_detail where offer_no = a.offer_no)'))
    ->select(
        'a.course_id',
        'a.offer_id',
        'a.base_offer_id',
        'co.offer_type as Offer_type',
        DB::raw('c.course_title as course_title'),
        DB::raw('c.credit_hrs as CrHrs'),
        DB::raw('(select emp_id from course_offering_detail where offer_no = a.offer_no) as Emp_id'),
        DB::raw('(select section from course_offering_detail where offer_no = a.offer_no) as section'),
        DB::raw('(select emp_name from employees where emp_id=(select emp_id from course_offering_detail where offer_no = a.offer_no)) as LECTURER'),
        'a.offer_no',
        'a.amount',
        'a.reg_type',
        'a.trans_date',
        'a.entry_user'
    )
    ->where('a.student_id', $student_id)
    ->whereIn('a.base_offer_id', function($query) {
        $query->select('offer_id')->from('all_offerings');
    })
    ->orderByRaw('COALESCE(a.base_offer_id,0) DESC')
    ->orderBy('c.course_title')
    ->get();

$registred_courses = fetchLowercaseResults($registred_courses);

        $data = "";
        //    $student_id="";
        $search_message = true;
        //        $existing_limit="";
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;

        $search_message = false;
        // $student_id = $student_id;
        // $data=StudentEnrollment::where('student_id',$student_id)->first();
        $emp_id = Auth::user()->emp_id;
        $data = DB::table('students_enrollment_report')
            
            ->where('student_id', $student_id)
            ->first();

$data = fetchLowercaseResults($data);


        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }

        return view('student_center.course_registration.all_registered_courses', [
            'search_message' => $search_message,
            'show_all_view' => $show_all_view,
            'registred_courses' => $registred_courses,
            'student_id' => $student_id,
            'data' => $data
        ]);
    }

    public function registeredCourses(Request $request)
    {
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;

        //    dd($student_id);
        // $registred_courses = DB::select("select
        //                                                                                             course_id,
        //                                                                                             offer_id,
        //                                                                                             base_offer_id,
        //                                                                                             (select offer_type from course_offering where offer_id=a.base_offer_id) as Offer_type,
        //                                                                                             (select initcap(course_title) from courses where course_id=a.course_id) course_title,
        //                                                                                             (select to_number(credit_hrs) from courses where course_id=a.course_id) CrHrs,
        //                                                                                             (select emp_id from course_offering_detail where offer_no=a.offer_no) Emp_id,
        //                                                         (select section from course_offering_detail where offer_no=a.offer_no) section,

        //                                                                                             (select initcap(emp_name) from employees where emp_id=(select emp_id from course_offering_detail where offer_no=a.offer_no)) LECTURER,
        //                                                                                             offer_no,
        //                                                                                             amount,
        //                                                                                             reg_type,
        //                                                                                             trans_date,
        //                                                                                             entry_user
        //                                                                                             from STUDENT_COURSE_REGISTERATION a
        //                                                                                             where student_id='" .
        //     $student_id .
        //     "'
        //                             and base_offer_id in (select offer_id from all_offerings)
        //                             order by nvl(base_offer_id,0) desc,course_title");

$registered_courses = DB::table('student_course_registeration as a')
    ->select(
        'a.course_id',
        'a.offer_id',
        'a.base_offer_id',
        DB::raw('(select offer_type from course_offering where offer_id = a.base_offer_id) as offer_type'),
        DB::raw('(select course_title from courses where course_id = a.course_id) as course_title'),
        DB::raw('(select credit_hrs from courses where course_id = a.course_id) as CrHrs'),
        DB::raw('(select emp_id from course_offering_detail where offer_no = a.offer_no) as emp_id'),
        DB::raw('(select section from course_offering_detail where offer_no = a.offer_no) as section'),
        DB::raw('(select emp_name from employees where emp_id = (select emp_id from course_offering_detail where offer_no = a.offer_no)) as lecturer'),
        'a.offer_no',
        'a.amount',
        'a.reg_type',
        'a.trans_date',
        'a.entry_user'
    )
    ->where('a.student_id', $student_id)
    ->whereIn('a.base_offer_id', function($query) {
        $query->select('offer_id')->from('all_offerings');
    })
    ->orderByRaw('IFNULL(a.base_offer_id, 0) DESC')
    ->orderBy('course_title')
    ->get();


        $data = "";
        //    $student_id="";
        $search_message = true;
        //        $existing_limit="";
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;

        $search_message = false;
        // $student_id = $student_id;
        // $data=StudentEnrollment::where('student_id',$student_id)->first();
        $emp_id = Auth::user()->emp_id;
        $data = DB::table('students_enrollment_report')
            
            ->where('student_id', $student_id)
            ->first();

        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        return view('student_center.course_registration.all_registered_courses', [
            'search_message' => $search_message,
            'show_all_view' => $show_all_view,
            'registred_courses' => $registred_courses,
            'student_id' => $student_id,
            'data' => $data
        ]);
    }

    public function coreseRegistrationView()
    {
        return view('student_center.course_registration.course_registration');
    }

    public function removeCourseList()
    {
        $data = "";
        $registered_courses = [];
        $std_id = "";
        $searchStudent = session('search_student');
        $student_id = isset($searchStudent) ? $searchStudent : null;
        $emp_id = Auth::user()->emp_id;
        if (isset($student_id)) {

            $data = DB::table('students_enrollment_report')
                ->where('student_id', $student_id)
                ->first();

$data = fetchLowercaseResults($data);


            $lockFinancialYearForm = DB::table('lock_packages_and_transactions')->select('*')->first();

$lockFinancialYearForm = fetchLowercaseResults($lockFinancialYearForm);

            $lock_year_date = date('Y-m-d', strtotime($lockFinancialYearForm->lock_date));

            // $registered_courses = DB::select("
            // select
            // STUDENT_ID,OFFER_NO,
            // (select offer_id from course_offering_detail where offer_no=a.offer_no) Offer_ID,
            // (select section from course_offering_detail where offer_no=a.offer_no) section,
            // (select offer_type from course_offering where offer_id in (select offer_id from course_offering_detail where offer_no=a.offer_no)) Offer_Type,
            // (select semester_name from semesters where semester_id=a.semester_id) as Semester,
            // (select course_title from courses where course_id=(select course_id from course_offering_detail where offer_no=a.offer_no)) Course,
            // (select credit_hrs from courses where course_id=(select course_id from course_offering_detail where offer_no=a.offer_no)) Credit_Hrs,
            // case
            //    when instr(entry_user,'-')>1 then
            //        'By Student itself'
            //   else
            //        (select emp_name from employees where emp_id=a.entry_user)
            // end Reg_By,
            // TRANS_DATE,
            // DETAIL_ACCOUNT_ID,
            // AMOUNT,
            // amount_remarks,
            // STATUS,
            // 'X' Remove
            // from STUDENT_COURSE_REGISTERATION a
            // where student_id='" . $student_id . "'
            // and '" . $student_id . "' is not null
            // and trans_date>'" . $lock_year_date . "'
            // order by offer_id Desc,course");

            $registered_courses = DB::table('student_course_registeration as a')
    ->selectRaw("
        a.STUDENT_ID,
        a.OFFER_NO,

        -- Offer IDs / Section
        (SELECT offer_id FROM course_offering_detail WHERE offer_no = a.offer_no) AS Offer_ID,
        (SELECT section FROM course_offering_detail WHERE offer_no = a.offer_no) AS section,

        -- Offer Type
        (SELECT offer_type 
            FROM course_offering 
            WHERE offer_id IN (
                SELECT offer_id FROM course_offering_detail WHERE offer_no = a.offer_no
            )
        ) AS Offer_Type,

        -- Semester
        (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS Semester,

        -- Course Title
        (SELECT course_title 
            FROM courses 
            WHERE course_id = (SELECT course_id FROM course_offering_detail WHERE offer_no = a.offer_no)
        ) AS Course,

        -- Credit Hours
        (SELECT credit_hrs 
            FROM courses 
            WHERE course_id = (SELECT course_id FROM course_offering_detail WHERE offer_no = a.offer_no)
        ) AS Credit_Hrs,

        -- Registered By
        CASE 
            WHEN instr(a.entry_user, '-') > 1 THEN 'By Student itself'
            ELSE (SELECT emp_name FROM employees WHERE emp_id = a.entry_user)
        END AS Reg_By,

        a.TRANS_DATE,
        a.DETAIL_ACCOUNT_ID,
        a.AMOUNT,
        a.amount_remarks,
        a.STATUS,
        'X' AS Remove
    ")
    ->where('a.student_id', $student_id)
    ->whereNotNull(DB::raw("'" . $student_id . "'"))
    ->where('a.trans_date', '>', $lock_year_date)
    ->orderByDesc('Offer_ID')
    ->orderBy('Course')
    ->get();


}
$registered_courses = fetchLowercaseResults($registered_courses);

   
        return view('student_center.course_registration.remove_registered_courses', [
            'data' => $data,
            'std_id' => $std_id,
            'registered_courses' => $registered_courses,
            'student_id' => $student_id
        ]);
    }

    public function removeRegisteredCourseList(Request $request)
    {
        //         Session::put('student_id', $request->searchstd);
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $print_vcno = [];
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
        //         input('searchstd');
        //         $std_id=$request->session()->get('student_id');
        $data = "";
        //    $student_id="";
        $search_message = true;
        //        $existing_limit="";
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        // if (isset( $SubmitBtn)) {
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

        $lockFinancialYearForm = DB::table('lock_packages_and_transactions')->select('*')->first();

$lockFinancialYearForm = fetchLowercaseResults($lockFinancialYearForm);

        $lock_year_date = date('Y-m-d', strtotime($lockFinancialYearForm->lock_date));
        $today = Carbon::today();
        $cutoffDate = ($today->gt(Carbon::create($today->year, 6, 30)))

            ? Carbon::create($today->year, 6, 30)
            : Carbon::create($today->year - 1, 6, 30);

        $cutoffDate_1 = $cutoffDate->format('Y-m-d');


        // $registered_courses = DB::select("
        //     select
        //     STUDENT_ID,OFFER_NO,
        //     (select offer_id from course_offering_detail where offer_no=a.offer_no) offer_id,
        //     (select section from course_offering_detail where offer_no=a.offer_no) section,
        //     (select offer_type from course_offering where offer_id in (select offer_id from course_offering_detail where offer_no=a.offer_no)) Offer_Type,
        //     (select semester_name from semesters where semester_id=a.semester_id) as Semester,
        //     (select course_title from courses where course_id=(select course_id from course_offering_detail where offer_no=a.offer_no)) Course,
        //     (select credit_hrs from courses where course_id=(select course_id from course_offering_detail where offer_no=a.offer_no)) Credit_Hrs,
        //     case
        //        when instr(entry_user,'-')>1 then
        //            'By Student itself'
        //       else
        //            (select emp_name from employees where emp_id=a.entry_user)
        //     end Reg_By,
        //     TRANS_DATE,
        //     DETAIL_ACCOUNT_ID,
        //     AMOUNT,
        //     amount_remarks,
        //     STATUS,
        //     'X' Remove
        //     from STUDENT_COURSE_REGISTERATION a
        //     where student_id='" . $student_id . "'
        //     and '" . $student_id . "' is not null
        //      and trans_date>'" . $lock_year_date . "'
        //      and trans_date>'" . $cutoffDate_1 . "'
        //     order by offer_id Desc,course");

        // $registered_courses_delete_history = DB::select("
        //     select
        //     a.STUDENT_ID,a.OFFER_NO,entry_date,delete_reason,
        //     (select offer_type from course_offering where offer_id in (select offer_id from course_offering_detail where offer_no=a.offer_no)) Offer_Type,
        //     (select course_title from courses where course_id=(select course_id from course_offering_detail where offer_no=a.offer_no)) course_title,
        //     (select credit_hrs from courses where course_id=(select course_id from course_offering_detail where offer_no=a.offer_no)) credit_hrs,
        //     case
        //        when instr(entry_user,'-')>1 then
        //            'By Student itself'
        //       else
        //            (select emp_name from employees where emp_id=a.entry_user)
        //     end reg_by
        //     from student_course_reg_delete_history a
        //     where student_id='" . $student_id . "'
        //     and '" . $student_id . "' is not null
        //     order by entry_date desc");

 $registered_courses = DB::select("
    SELECT
        STUDENT_ID,
        OFFER_NO,
        (SELECT offer_id FROM course_offering_detail WHERE offer_no = a.offer_no LIMIT 1) AS offer_id,
        (SELECT section FROM course_offering_detail WHERE offer_no = a.offer_no LIMIT 1) AS section,
        (SELECT offer_type FROM course_offering WHERE offer_id IN (SELECT offer_id FROM course_offering_detail WHERE offer_no = a.offer_no) LIMIT 1) AS Offer_Type,
        (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id LIMIT 1) AS Semester,
        (SELECT course_title FROM courses WHERE course_id = (SELECT course_id FROM course_offering_detail WHERE offer_no = a.offer_no LIMIT 1) LIMIT 1) AS Course,
        (SELECT credit_hrs FROM courses WHERE course_id = (SELECT course_id FROM course_offering_detail WHERE offer_no = a.offer_no LIMIT 1) LIMIT 1) AS Credit_Hrs,

        CASE
            WHEN INSTR(entry_user, '-') > 1 THEN 'By Student itself'
            ELSE (SELECT emp_name FROM employees WHERE emp_id = a.entry_user LIMIT 1)
        END AS Reg_By,

        TRANS_DATE,
        DETAIL_ACCOUNT_ID,
        AMOUNT,
        amount_remarks,
        STATUS,
        'X' AS Remove
    FROM student_course_registeration a
    WHERE student_id = '" . $student_id . "'
      AND '" . $student_id . "' IS NOT NULL
      AND trans_date > '" . $lock_year_date . "'
      AND trans_date > '" . $cutoffDate_1 . "'
    ORDER BY offer_id DESC, Course
");


$registered_courses_delete_history = DB::select("
    SELECT
        a.STUDENT_ID,
        a.OFFER_NO,
        entry_date,
        delete_reason,

        (SELECT offer_type FROM course_offering 
         WHERE offer_id IN (SELECT offer_id FROM course_offering_detail WHERE offer_no = a.offer_no) LIMIT 1
        ) AS Offer_Type,

        (SELECT course_title FROM courses 
         WHERE course_id = (SELECT course_id FROM course_offering_detail WHERE offer_no = a.offer_no LIMIT 1)
         LIMIT 1
        ) AS course_title,

        (SELECT credit_hrs FROM courses 
         WHERE course_id = (SELECT course_id FROM course_offering_detail WHERE offer_no = a.offer_no LIMIT 1)
         LIMIT 1
        ) AS credit_hrs,

        CASE
            WHEN INSTR(entry_user, '-') > 1 THEN 'By Student itself'
            ELSE (SELECT emp_name FROM employees WHERE emp_id = a.entry_user LIMIT 1)
        END AS reg_by

    FROM student_course_reg_delete_history a
    WHERE student_id = '" . $student_id . "'
      AND '" . $student_id . "' IS NOT NULL
    ORDER BY entry_date DESC
");

// dd($registered_courses_delete_history);

        return view('student_center.course_registration.remove_registered_courses', [
            'data' => $data,
            'registered_courses' => $registered_courses,
            'registered_courses_delete_history' => $registered_courses_delete_history,
            'student_id' => $student_id
        ]);
    }

    public function removeRegisteredCoursedocs(Request $request)
    {
        $student_attendance = DB::table('student_attendance')
            ->join('employees', 'employees.emp_id', '=', 'student_attendance.entry_user')
            ->where('student_id', $request->student_id)
            ->where('offer_no', $request->offer_no)
            ->select('student_attendance.*', 'employees.emp_name')
            ->get();

        $students_exams = DB::table('students_exams')->where('student_id', $request->student_id)->where('offer_no', $request->offer_no)->get();
        $sessional_exams = DB::table('sessional_exams')
            ->join('sessional_exam_types', 'sessional_exam_types.sessional_exam_id', '=', 'sessional_exams.sessional_exam_id')
            ->where('student_id', $request->student_id)
            ->where('offer_no', $request->offer_no)
            ->get();
        $html_stu_at = '';

        foreach ($student_attendance as $index => $st) {
            $html_stu_at .= '<tr>';
            $html_stu_at .= '<td>' . $st->emp_name . '</td>';
            $html_stu_at .= '<td>' . \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $st->attendance_date)->format('j-M-Y') . '</td>';
            $html_stu_at .= '<td>' . \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $st->attendance_date)->format('l') . '</td>'; // Optional: Add day name
            $html_stu_at .= '<td>' . $st->attendance_status . '</td>';
            $html_stu_at .= '</tr>';
        }

        $html_exam = '';
        $obt = 0;
        $total = 0;
        $offer_no = '';
        foreach ($sessional_exams as $index => $st) {
            $html_exam .= '<tr>';
            $html_exam .= '<td>' . $st->exam_title . '</td>';
            $html_exam .= '<td>' . $st->obtained_marks . '</td>'; // Optional: Add day name
            $html_exam .= '<td>' . $st->total_marks . '</td>';
            $html_exam .= '</tr>';
            $obt +=  $st->obtained_marks;
            $total +=  $st->total_marks;
            $offer_no = $st->offer_no;
        }

        $html_student = '';
        $html_student .= '<tr>';
        $html_student .= '<td>' . $offer_no . '</td>';
        $html_student .= '<td>' .  $obt . '</td>'; // Optional: Add day name
        $html_student .= '<td>' . $total . '</td>';
        $html_student .= '</tr>';

        return response()->json([
            'student_attendance' => $html_stu_at,
            'sessional_exams' => $html_exam,
            'students_exams' => $html_student,
            'offer_no' => $request->offer_no
        ]);
    }

    public function removeRegisteredCourse(Request $request)
    {
        $std_id = "";
        $data = "";
        $userinfo = session()->get('userinfo');
        $deleteReason = $request->input('delete_reason');
        $studentId = $request->input('student_id');
        $offerNos = $request->input('offer_nos');

        if (isset($studentId)) {
            // DB::table('student_attendance')->where('student_id',  $student_id)->where('offer_no', $request->offer_no)->delete();
            // DB::table('students_exams')->where('student_id',  $student_id)->where('offer_no', $request->offer_no)->delete();
            // DB::table('sessional_exams')->where('student_id',  $student_id)->where('offer_no', $request->offer_no)->delete();
            foreach ($offerNos as $offerNo) {


                DB::table('student_course_reg_delete_history')->insert([
                    'STUDENT_ID' => $studentId,
                    'OFFER_NO' => $offerNo,
                    'delete_reason' => $deleteReason,
                    'entry_date' => date('Y-m-d H:i:s'),
                    'entry_user' => $userinfo->emp_id
                ]);
                DB::table('student_course_registeration')->where('student_id',  $studentId)->where('offer_no', $offerNo)->delete();
            }
        }

        return response()->json([
            'message' => 'Removed successfully'
        ]);

        // return back()->with('errors','Removed successfully');
    }

    public function changeOfferNo()
    {
        $data = "";
        $registered_courses = [];
        $new_schedule = [];
        $std_id = "";
        $class_schedule = [];
        $student_id = "";
        $new_offer_no = "";
        $old_offer_no = "";

        return view('student_center.course_registration.change_offerno', [
            'data' => $data,
            'std_id' => $std_id,
            'registered_courses' => $registered_courses,
            'new_schedule' => $new_schedule,
            'class_schedule' => $class_schedule,
            'old_offer_no' => $old_offer_no,
            'new_offer_no' => $new_offer_no,
            'student_id' => $student_id
        ]);
    }

    public function changeOfferNoList(Request $request)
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
        // if (isset($SubmitBtn)) {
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
        $new_schedule = [];
        $class_schedule = [];
        $new_offer_no = "";
        $old_offer_no = "";

        return view('student_center.course_registration.change_offerno', [
            'search_message' => $search_message,
            'show_all_view' => $show_all_view,
            'new_schedule' => $new_schedule,
            'data' => $data,
            'student_id' => $student_id,
            'class_schedule' => $class_schedule,
            'old_offer_no' => $old_offer_no,
            'new_offer_no' => $new_offer_no
        ]);
    }

    public function getOfferNo(Request $request)
    {
        $student_id = $request->std_id;
        $old_offer_no = $request->input('old_offer_no');
        $new_offer_no = $request->input('new_offer_no');
        // $new_schedule = DB::select("
        // select
        // a.offer_no,
        // (select offer_type from all_offerings where offer_no=a.offer_no) as Offer_type,
        // (select course_title from all_offerings where offer_no=a.offer_no) course_title,
        // (select emp_id from course_offering_detail where offer_no=a.offer_no) Emp_id,
        // (select emp_name from employees where emp_id=(select emp_id from course_offering_detail where offer_no=a.offer_no)) LECTURER,
        // TIME,
        // DAY,
        // ROOM,
        // SESSION_IDS
        // from  course_offering_timetable a
        // where a.offer_no='" . $new_offer_no . "'
        // order by a.offer_no desc, decode(day,'Monday',1,'Tuesday',2,'Wednesday',3,'Thursday',4,'Friday',5,'Saturday',6,'Sunday',7),replace(replace(time,':',null),'-',null)
        // ");

        $new_schedule = DB::select("
    SELECT
        a.offer_no,
        (SELECT offer_type FROM all_offerings WHERE offer_no = a.offer_no) AS offer_type,
        (SELECT course_title FROM all_offerings WHERE offer_no = a.offer_no) AS course_title,
        (SELECT emp_id FROM course_offering_detail WHERE offer_no = a.offer_no) AS emp_id,
        (SELECT emp_name FROM employees WHERE emp_id = (SELECT emp_id FROM course_offering_detail WHERE offer_no = a.offer_no)) AS LECTURER,
        TIME,
        DAY,
        ROOM,
        SESSION_IDS
    FROM course_offering_timetable a
    WHERE a.offer_no = '" . $new_offer_no . "'
    ORDER BY 
        a.offer_no DESC,
        CASE DAY
            WHEN 'Monday' THEN 1
            WHEN 'Tuesday' THEN 2
            WHEN 'Wednesday' THEN 3
            WHEN 'Thursday' THEN 4
            WHEN 'Friday' THEN 5
            WHEN 'Saturday' THEN 6
            WHEN 'Sunday' THEN 7
            ELSE 8
        END,
        REPLACE(REPLACE(TIME, ':', ''), '-', '')
");


$new_schedule = fetchLowercaseResults($new_schedule);


        $data = "";
        //        $student_id=$request->std_id;
        //    $student_id="";
        $search_message = true;
        //        $existing_limit="";

        if (isset($request->submitbtn)) {
            $search_message = false;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                
                ->where('student_id', $student_id)
                ->first();
$data = fetchLowercaseResults($data);
// dd($data);
        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        // $class_schedule = DB::select("select
        // a.student_id,
        // a.course_id,
        // a.offer_id,
        // a.base_offer_id,
        // a.offer_no,
        // (select offer_type from course_offering where offer_id=a.base_offer_id) as Offer_type,
        // (select course_title from courses where course_id=a.course_id) course_title,
        // (select emp_id from course_offering_detail where offer_no=a.offer_no) Emp_id,
        // (select emp_name from employees where emp_id=(select emp_id from course_offering_detail where offer_no=a.offer_no)) LECTURER,
        // 'Print' Print,
        // TIME,
        // DAY,
        // ROOM,
        // SESSION_IDS
        // from STUDENT_COURSE_REGISTERATION a,course_offering_timetable b
        // where a.offer_no=b.offer_no
        // and   a.student_id='" . $student_id . "'
        // and   (a.offer_no='" . $old_offer_no . "' or a.offer_no='" . $new_offer_no . "')
        // order by base_offer_id desc, decode(day,'Monday',1,'Tuesday',2,'Wednesday',3,'Thursday',4,'Friday',5,'Saturday',6,'Sunday',7),replace(replace(time,':',null),'-',null)
        // ");

        $class_schedule = DB::select("
    SELECT
        a.student_id,
        a.course_id,
        a.offer_id,
        a.base_offer_id,
        a.offer_no,
        (SELECT offer_type FROM course_offering WHERE offer_id = a.base_offer_id) AS offer_type,
        (SELECT course_title FROM courses WHERE course_id = a.course_id) AS course_title,
        (SELECT emp_id FROM course_offering_detail WHERE offer_no = a.offer_no) AS emp_id,
        (SELECT emp_name FROM employees WHERE emp_id = (SELECT emp_id FROM course_offering_detail WHERE offer_no = a.offer_no)) AS LECTURER,
        'Print' AS Print,
        b.TIME,
        b.DAY,
        b.ROOM,
        b.SESSION_IDS
    FROM STUDENT_COURSE_REGISTERATION a
    JOIN course_offering_timetable b 
        ON a.offer_no = b.offer_no
    WHERE 
        a.student_id = '" . $student_id . "'
        AND (a.offer_no = '" . $old_offer_no . "' 
             OR a.offer_no = '" . $new_offer_no . "')
    ORDER BY 
        a.base_offer_id DESC,
        CASE b.DAY
            WHEN 'Monday' THEN 1
            WHEN 'Tuesday' THEN 2
            WHEN 'Wednesday' THEN 3
            WHEN 'Thursday' THEN 4
            WHEN 'Friday' THEN 5
            WHEN 'Saturday' THEN 6
            WHEN 'Sunday' THEN 7
            ELSE 8
        END,
        REPLACE(REPLACE(b.TIME, ':', ''), '-', '')
");

$class_schedule = fetchLowercaseResults($class_schedule);
// dd($class_schedule);

        return view('student_center.course_registration.change_offerno', [
            'new_schedule' => $new_schedule,
            'data' => $data,
            'show_all_view' => $show_all_view,
            'student_id' => $student_id,
            'class_schedule' => $class_schedule,
            'new_offer_no' => $new_offer_no,
            'old_offer_no' => $old_offer_no
        ]);
    }

    public function updateOfferNo(Request $request)
    {
        $data = "";
        $registered_courses = [];
        $new_schedule = [];
        $student_id = $request->std_d;
        $class_schedule = [];
        $new_offer_no = $request->new_no;
        $old_offer_no = $request->old_no;

        if ($request->std_id != null and $request->new_no != null and $request->old_no != null) {
            // dd('umar');
            DB::table('student_attendance')
                ->where('student_id', '=', $request->std_id)
                ->where('offer_no', '=', $request->old_no)
                ->update(['offer_no' => $request->new_no]);

            DB::table('student_course_registeration')
                ->where('student_id', '=', $request->std_id)
                ->where('offer_no', '=', $request->old_no)
                ->update(['offer_no' => $request->new_no]);
        }
        //        $student_id=$request->std_id;
        //    $student_id="";
   
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                
                ->where('student_id', $request->std_id)
                ->first();
$data = fetchLowercaseResults($data);


  
            $show_all_view = true;
    
        $class_schedule = DB::select("
    SELECT
        a.student_id,
        a.course_id,
        a.offer_id,
        a.base_offer_id,
        a.offer_no,
        (SELECT offer_type FROM course_offering WHERE offer_id = a.base_offer_id) AS offer_type,
        (SELECT course_title FROM courses WHERE course_id = a.course_id) AS course_title,
        (SELECT emp_id FROM course_offering_detail WHERE offer_no = a.offer_no) AS emp_id,
        (SELECT emp_name FROM employees WHERE emp_id = (SELECT emp_id FROM course_offering_detail WHERE offer_no = a.offer_no)) AS LECTURER,
        'Print' AS Print,
        b.TIME,
        b.DAY,
        b.ROOM,
        b.SESSION_IDS
    FROM STUDENT_COURSE_REGISTERATION a
    JOIN course_offering_timetable b 
        ON a.offer_no = b.offer_no
    WHERE 
        a.student_id = '" . $request->std_id . "'
        AND (a.offer_no = '" . $request->old_no . "' 
             OR a.offer_no = '" . $request->new_no . "')
    ORDER BY 
        a.base_offer_id DESC,
        CASE b.DAY
            WHEN 'Monday' THEN 1
            WHEN 'Tuesday' THEN 2
            WHEN 'Wednesday' THEN 3
            WHEN 'Thursday' THEN 4
            WHEN 'Friday' THEN 5
            WHEN 'Saturday' THEN 6
            WHEN 'Sunday' THEN 7
            ELSE 8
        END,
        REPLACE(REPLACE(b.TIME, ':', ''), '-', '')
");

$class_schedule = fetchLowercaseResults($class_schedule);

// dd($show_all_view,$data);

        return view('student_center.course_registration.change_offerno', [
            'new_schedule' => $new_schedule,
            'data' => $data,
            'show_all_view' => $show_all_view,
            'student_id' => $student_id,
            'class_schedule' => $class_schedule,
            'new_offer_no' => $new_offer_no,
            'old_offer_no' => $old_offer_no
        ])->with('success', 'Offer No Updated Successfully');
    }

    public function preCourseRegistration(Request $request)
    {
        // dd(Session::get('search_student'));
        $data = "";
        $student_id = Session::get('search_student');
        // $student_id = '';

        $search_message = true;
        $search_message = false;

        if (isset($request->search_student)) {
            $student_id = $request->search_student;
        }
        // $data=StudentEnrollment::where('student_id',$student_id)->first();
        $emp_id = Auth::user()->emp_id;
        $data = DB::table('students_enrollment_report')
            
            ->where('student_id', $student_id)
            ->first();
$data = fetchLowercaseResults($data);

        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        // register_courses
        return view('student_center.course_registration.go_for_course_registration', compact('data', 'student_id', 'show_all_view', 'search_message'));
    }

    public function preCourseRegistration_mbbs_bds(Request $request)
    {
        // dd(Session::get('search_student'));

        $data = "";
        $student_id = Session::get('search_student');
        // $student_id = '';

        $search_message = true;
        $search_message = false;

        if (isset($request->search_student)) {
            $student_id = $request->search_student;
        }

        // $data=StudentEnrollment::where('student_id',$student_id)->first();
        $emp_id = Auth::user()->emp_id;
        $data = DB::table('students_enrollment_report')
            
            ->where('student_id', $student_id)
            ->first();

             $data = fetchLowercaseResults($data);


        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        // register_courses
        return view('student_center.course_registration.go_for_course_registration_mbbs_bds', compact('data', 'student_id', 'show_all_view', 'search_message'));
    }

    public function preCourseRegistration_failure(Request $request)
    {
        $data = "";
        $student_id = Session::get('search_student');
        // $student_id = '';

        $search_message = true;
        $search_message = false;

        if (isset($request->search_student)) {
            $student_id = $request->search_student;
        }
        // $data=StudentEnrollment::where('student_id',$student_id)->first();
        $emp_id = Auth::user()->emp_id;
        $data = DB::table('students_enrollment_report')
            
            ->where('student_id', $student_id)
            ->first();

$data = fetchLowercaseResults($data);


        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        // register_courses
        return view('student_center.course_registration.go_for_course_registration_failure', compact('data', 'student_id', 'show_all_view', 'search_message'));
    }

    public function preCourseRegistration_unattempted(Request $request)
    {
        // dd(Session::get('search_student'));

        $data = "";
        $student_id = Session::get('search_student');
        // $student_id = '';

        $search_message = true;
        $search_message = false;

        if (isset($request->search_student)) {
            $student_id = $request->search_student;
        }

        // $data=StudentEnrollment::where('student_id',$student_id)->first();
        $emp_id = Auth::user()->emp_id;
        $data = DB::table('students_enrollment_report')
            
            ->where('student_id', $student_id)
            ->first();
$data = fetchLowercaseResults($data);

        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        // register_courses
        return view('student_center.course_registration.go_for_course_registration_unattempted', compact('data', 'student_id', 'show_all_view', 'search_message'));
    }

    public function preCourseRegistration_improvement(Request $request)
    {
        // dd(Session::get('search_student'));

        $data = "";
        $student_id = Session::get('search_student');
        // $student_id = '';

        $search_message = true;
        $search_message = false;

        if (isset($request->search_student)) {
            $student_id = $request->search_student;
        }
        // $data=StudentEnrollment::where('student_id',$student_id)->first();
        $emp_id = Auth::user()->emp_id;
        $data = DB::table('students_enrollment_report')
            
            ->where('student_id', $student_id)
            ->first();

$data = fetchLowercaseResults($data);


        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        // register_courses
        return view('student_center.course_registration.go_for_course_registration_improvement', compact('data', 'student_id', 'show_all_view', 'search_message'));
    }

    public function preCourseRegistration_igrade(Request $request)
    {
        // dd(Session::get('search_student'));

        $data = "";
        $student_id = Session::get('search_student');
        // $student_id = '';

        $search_message = true;

        $search_message = false;
        if (isset($request->search_student)) {
            $student_id = $request->search_student;
        }
        // $data=StudentEnrollment::where('student_id',$student_id)->first();
        $emp_id = Auth::user()->emp_id;
        $data = DB::table('students_enrollment_report')
            
            ->where('student_id', $student_id)
            ->first();
$data = fetchLowercaseResults($data);

        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        // register_courses
        return view('student_center.course_registration.go_for_course_registration_igrade', compact('data', 'student_id', 'show_all_view', 'search_message'));
    }

    public function go_for_course_registration($id)
    {
        $student_id = decrypt($id);
        $data = StudentEnrollment::where('student_id', $student_id)->first();

        return view('student_center.course_registration.go_for_course_registration', compact('student_id', 'data'));
    }

    public function go_for_equivalency_course_registration($id, Request $request)
    {
        $student_id = decrypt($id);
        $search_data_list = [];
        $find_course = "";

        if (isset($request->find_course)) {
            $find_course = $request->find_course;
            $search_data_list = DB::select("select
            a.offer_id,
            (select program_short_name from programs where program_id=(select program_id from course_offering where offer_id=a.offer_id)) Program,
            a.offer_no,
            a.emp_id,
            a.course_id,
            a.max_capacity,
            nvl(a.max_capacity,0)-nvl((select count(*) from student_course_registeration where offer_no=a.offer_no),0) as RSeats,
            (select initcap(course_title) from courses where course_id=a.course_id) course,
            (SELECT COURSE_code FROM COURSES WHERE COURSE_ID=A.COURSE_ID) COURSE_code,
            (select credit_hrs from courses where course_id=a.course_id) as CrHrs,
            (select initcap(emp_name) from employees where emp_id=a.emp_id) Teacher,
            a.SEMESTER_ID,
            (SELECT SEMESTER_NAME FROM SEMESTERS WHERE SEMESTER_ID=A.SEMESTER_ID) Semester,
            rtrim (xmlagg (xmlelement (e, substr(day,1,3)||'('||session_ids||')' || ',')).extract ('//text()'), ',') TimeTable
         from   course_offering_detail a,course_offering_timetable b
         --where a.offer_no=b.offer_no
         where a.offer_no=b.offer_no(+) -- and a.offer_no='42455'
         and (offer_id='" . $request->offer_id . "'
            or offer_id in (select offer_id from course_offering
                        where project_id='" . $request->project_id . "'
                     and program_id in (select program_id from programs where faculty_id='" . $request->faculty_id . "' and mapping_id='" . $request->mapping_id . "')
                       and offer_type=''
                      )
          )
         and instr(upper((select course_title from courses where course_id=a.course_id)),upper('" . $request->find_course . "'))>0
         group by a.offer_id,a.offer_no,a.emp_id,a.course_id,a.max_capacity,a.semester_id
         order by program,a.semester_id,a.course_id,Timetable");
        }
        $data = StudentEnrollment::where('student_id', $student_id)->first();

        return view('student_center.course_registration.go_for_equivalency_course_registration', compact('student_id', 'data', 'search_data_list', 'find_course'));
    }

    public function go_for_equivalency_register_course_now($id, Request $request)
    {
        // dd($request->find_course);
        $student_id = decrypt($id);
        $find_course = "";

        if (isset($request->find_course)) {
            $find_course = $request->find_course;
            $data_list = DB::select("select
            a.offer_id,
            (select program_short_name from programs where program_id=(select program_id from course_offering where offer_id=a.offer_id)) Program,
            a.offer_no,
            a.emp_id,
            a.course_id,
            a.max_capacity,
            nvl(a.max_capacity,0)-nvl((select count(*) from student_course_registeration where offer_no=a.offer_no),0) as RSeats,
            (select initcap(course_title) from courses where course_id=a.course_id) course,
            (SELECT COURSE_code FROM COURSES WHERE COURSE_ID=A.COURSE_ID) COURSE_code,
            (select credit_hrs from courses where course_id=a.course_id) as CrHrs,
            (select initcap(emp_name) from employees where emp_id=a.emp_id) Teacher,
            a.SEMESTER_ID,
            (SELECT SEMESTER_NAME FROM SEMESTERS WHERE SEMESTER_ID=A.SEMESTER_ID) Semester,
            rtrim (xmlagg (xmlelement (e, substr(day,1,3)||'('||session_ids||')' || ',')).extract ('//text()'), ',') TimeTable
         from   course_offering_detail a,course_offering_timetable b
         --where a.offer_no=b.offer_no
         where a.offer_no=b.offer_no(+) -- and a.offer_no='42455'
         and (offer_id='" . $request->offer_id . "'
            or offer_id in (select offer_id from course_offering
                        where project_id='" . $request->project_id . "'
                     and program_id in (select program_id from programs where faculty_id='" . $request->faculty_id . "' and mapping_id='" . $request->mapping_id . "')
                       and offer_type=''
                      )
          )
         and instr(upper((select course_title from courses where course_id=a.course_id)),upper('" . $request->find_course . "'))>0
         group by a.offer_id,a.offer_no,a.emp_id,a.course_id,a.max_capacity,a.semester_id
         order by program,a.semester_id,a.course_id,Timetable");
        }
        $data = StudentEnrollment::where('student_id', $student_id)->first();

        return view('student_center.course_registration.go_for_equivalency_register_course_now', compact('student_id', 'data', 'data_list'));
    }

    public function equivalency_course_registration_store(Request $request)
    {
        $student_id = decrypt($request->student_id);
        $offer_no = decrypt($request->offer_no);
        $offer_id = decrypt($request->offer_id);
        $to_course_id = decrypt($request->to_course_id);
        $to_course = decrypt($request->to_course);
        $offer_type = decrypt($request->offer_type);
        $base_course_id = $request->base_course_id;
        // if :p8842_base_course_id is not null and :p8842_to_course_id is not null and :p8842_to_course is not null and :p8842_offer_no is not null then
        // v_reg_type:='Equivalency';
        if ($base_course_id != null && $to_course_id != null && $to_course != null && $offer_no != null) {
            $v_reg_type = 'Equivalency';
        }

        $std_data_list = DB::select("select per_paper_fee as v_paper_fee,per_crhr_fee as v_crhr_fee,class_code_id as v_class_code_id from students_enrollment
        where student_id='" . $student_id . "'");

        // -------for summer semester settings only

        if (trim(substr($offer_type, 1, 6)) == 'Summer') {
            $check1 = DB::select("select summer_per_paper_fee as v_paper_fee2,summer_per_crhr_fee as v_crhr_fee2,summer_per_paper_lab as v_lab_fee2 from course_offering
                where offer_id='" . $offer_id . "'");

            $check2 = DB::select("select  thy_or_lab as v_thy_or_lab
            from courses where course_id in ( select course_id from course_offering_detail where offer_no='" . $offer_no . "')");
            if ($check1[0]->v_paper_fee2 != null && $check1[0]->v_paper_fee2 > 0 && $check2[0]->v_thy_or_lab == 'Theory') {
                $v_paper_fee = $check1[0]->v_paper_fee2;
                $v_crhr_fee = null;
            } elseif ($check1[0]->v_paper_fee2 != null && $check1[0]->v_paper_fee2 > 0 && $check2[0]->v_thy_or_lab == 'Lab') {
                $v_paper_fee = nvl($check1[0]->v_lab_fee2, $check1[0]->v_paper_fee2);
                $v_crhr_fee = null;
            } else {
            }

            if ($check1[0]->v_crhr_fee2 != null && $check1[0]->v_crhr_fee2 > 0) {
                $v_crhr_fee = $check1[0]->v_crhr_fee2;
                $v_paper_fee = null;
            }
        }
        //     --------end summer check

        $check3 = DB::select("select max(Tuition_fee_id) as v_Tuition_fee_id from account_general_Settings");
        $check4 = DB::select("select semester_id as v_semester_id from main_class_codes where class_code_id='" . $std_data_list[0]->v_class_code_id . "'");
        $check5 = DB::select("select without_fee_course as v_fee_or_not,credit_hrs as v_credit_hrs from courses where course_id=(select course_id from course_offering_detail where offer_no='" . $offer_no . "')");
        if ($check5[0]->v_fee_or_not == 'Y') {
            $v_paper_fee = 0;
        } elseif ($std_data_list[0]->v_crhr_fee > 0) {
            $v_paper_fee = $check5[0]->v_credit_hrs * $v_crhr_fee;
        } else {
            // New Code
            $v_paper_fee = 0;
            // New Code
        }

        // ---------find the course id and base course id first

        $check6 = DB::select("select offer_id as v_offer_id,course_id as v_course_id from course_offering_detail where offer_no='" . $offer_no . "'");
        $v_base_course_id = $base_course_id;

        // --------pre req check chk1

        if ($v_base_course_id != null) {
            $v_base_course_id_ncheck = $v_base_course_id;
        } else {
            $v_base_course_id_ncheck = 0;
        }

        // GET Student Info
        $std_info = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();

        $userprofile = $request->session()->get('userinfo');

        //********Pending Condition Start*********
        // --------pre req check chk1
        //     if Reg_prereqClash(:p8842_v_student_id,:p8842_offer_id,:p8842_offer_no,nvl(v_base_course_id,0)) then
        //      v_chk1_clear:='N';
        //      htp.p('<script language="javascript">');
        //      htp.p('alert("Sorry! Your Pre Req for this course is not clear");');
        //      htp.p('</script>');
        //   else
        //      v_chk1_clear:='Y';
        //   end if;


        // ----time clashcheck chk2
        // if v_chk1_clear='Y' then

        //     if Reg_TimeClash(:p8842_v_student_id,:p8842_offer_id,:p8842_offer_no) then
        //           v_chk2_clear:='N';
        //           htp.p('<script language="javascript">');
        //           htp.p('alert("Sorry! You can not Register two courses in same Day and Time slot");');
        //           htp.p('</script>');
        //      else
        //           v_chk2_clear:='Y';
        //      end if;
        // end if;

        // ----credit hrs limit chk3
        // if v_chk2_clear='Y' then

        //     if Reg_CrHrsClash(:p8842_v_student_id,:p8842_offer_id,:p8842_offer_no) then
        //           v_chk3_clear:='N';
        //           htp.p('<script language="javascript">');
        //           htp.p('alert("Sorry! You can not Register more Credit Hrs than the limit specified");');
        //           htp.p('</script>');
        //      else
        //           v_chk3_clear:='Y';
        //      end if;
        // end if;

        // ----Balance Clash chk4
        // if v_chk3_clear='Y' then
        // /*
        //     if Reg_BalanceClash(:p8842_v_student_id,:p8842_offer_id,:p8842_offer_no) then
        //           v_chk4_clear:='N';
        //           htp.p('<script language="javascript">');
        //           htp.p('alert("Sorry! You have previous outstanding balance Course Registration Denied....");');
        //           htp.p('</script>');
        //      else
        //           v_chk4_clear:='Y';
        //      end if;
        // */
        //         v_chk4_clear:='Y';

        // end if;

        // ----SummerNew chk5
        // if v_chk4_clear='Y' then

        //   if substr(:p2090_offer_type,1,6)='Summer' then
        //     if Reg_SummerNew(:p8842_v_student_id,:p8842_offer_id,:p8842_offer_no,v_base_course_id) then
        //           v_chk5_clear:='N';
        //           htp.p('<script language="javascript">');
        //           htp.p('alert("Sorry! You Can Assign new course in Summer....");');
        //           htp.p('</script>');
        //      else
        //           v_chk5_clear:='Y';
        //      end if;
        //  else
        //        v_chk5_clear:='Y';
        //  end if;

        // end if;

        // ----Prior Cour chk chk6
        // if v_chk5_clear='Y' then

        //   if Reg_EquivalencyNew(:p8842_v_student_id,:p8842_offer_id,:p8842_offer_no,v_base_course_id) then
        //           v_chk6_clear:='N';
        //           htp.p('<script language="javascript">');
        //           htp.p('alert("Sorry! You Can not Assign Prior Semester course....");');
        //           htp.p('</script>');
        //      else
        //           v_chk6_clear:='Y';
        //      end if;

        // end if;

        // ----if all the chk clear then insert
        //  if v_Chk1_clear='Y' and v_Chk2_clear='Y' and v_Chk3_clear='Y' and  v_Chk4_clear='Y' and v_chk5_clear='Y' and v_chk6_clear='Y' then
        //    insert into student_course_registeration(STUDENT_ID,OFFER_NO,TRANS_DATE,DETAIL_ACCOUNT_ID,AMOUNT,STATUS,semester_id,entry_user,offer_id,base_offer_id,course_id,base_course_id,reg_type)
        //     values(:p8842_v_student_id,:p8842_offer_no,sysdate,v_Tuition_fee_id,v_paper_fee,'Valid',v_semester_id,:app_user,v_offer_id,:p8842_offer_id,v_course_id,v_base_course_id,v_reg_type);
        //  end if;
        //********Pending Condition End*********

        // **Test**
        // dd($v_paper_fee);
        $data[] = [
            'student_id' => $std_info->student_id,
            'offer_no' => $offer_no,
            'trans_date' => date('Y-m-d'),
            'detail_account_id' => $check3[0]->v_tuition_fee_id,
            'amount' => $v_paper_fee,
            'status' => 'Valid',
            'semester_id' => $check4[0]->v_semester_id,
            'entry_user' => $userprofile->emp_id,
            'offer_id' => $check6[0]->v_offer_id,
            'base_offer_id' => $offer_id,
            'course_id' => $check6[0]->v_course_id,
            'base_course_id' => $v_base_course_id,
            'reg_type' => 'Equivalency'
        ];

        // **Test**

        dd($data);
        // DB::table('student_course_registeration')->insert([
        // 'student_id' =>  $std_info->student_id,
        // 'offer_no' =>  $offer_no,
        // 'trans_date' =>  date('Y-m-d'),
        // 'detail_account_id' =>  $check3[0]->v_Tuition_fee_id,
        // 'amount' =>  $v_paper_fee,
        // 'status' =>  'Valid',
        // 'semester_id' =>  $check4[0]->v_semester_id,
        // 'entry_user' =>  $userprofile->emp_id,
        // 'offer_id' =>  $check6[0]->v_offer_id,
        // 'base_offer_id' =>  $offer_id,
        // 'course_id' =>  $check6[0]->v_course_id,
        // 'base_course_id' =>  $v_base_course_id,
        // 'reg_type' =>  'Equivalency'
        // ]);
    }

    public function go_for_course_registration_store(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $std_id = decrypt($request->student_id_1);
        $checked_offer_no = $request->checked_offer_no;
        $top_base_offer_id = decrypt($request->top_base_offer_id);
        $userRights_with_balance = User::userhaspermission(10167);

        $std_info = DB::table('students_enrollment_report')->where('student_id', $std_id)->first();
$std_info = fetchLowercaseResults($std_info);

        $course_data_list = $this->getStudentCourseDataList($std_id, $std_info->program_id, $std_info->project_id);
        $fee_due_payment = $this->calculateDuePayment($std_id, $course_data_list, $std_info);
        $hostel_due_payment = $this->getHostelDuePayment($std_id);
        $transport_due_payment = $this->getTransportDuePayment($std_id);
        $p8841_message = "";

        if (isset($checked_offer_no)) {
            foreach ($checked_offer_no as $value) {
                $get_offer_no = decrypt($value);
                if ($get_offer_no && $this->registerCourse($std_id, $get_offer_no, $top_base_offer_id, $std_info, $userRights_with_balance, $fee_due_payment, $hostel_due_payment, $transport_due_payment, $p8841_message)) {
                    $p8841_message .= 'Courses Registered Successfully';
                }
            }
        } else {
            return back()->with('error_message', 'Please Select the check boxes in front of Courses');
        }

        return back()->with('success_message', $p8841_message);
    }

    public function go_for_course_registration_store_igrade(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $std_id = decrypt($request->student_id_1);
        $checked_offer_no = $request->checked_offer_no;
        $top_base_offer_id = decrypt($request->top_base_offer_id);
        $userRights_with_balance = User::userhaspermission(10167);

        $std_info = DB::table('students_enrollment_report')->where('student_id', $std_id)->first();
        $p8841_message = "";

        if (isset($checked_offer_no)) {
            foreach ($checked_offer_no as $value) {
                $get_offer_no = decrypt($value);
                $course = DB::table('courses')->join('course_offering_detail', 'courses.course_id', '=', 'course_offering_detail.course_id')->select('courses.thy_or_lab', 'without_fee_course', 'credit_hrs', 'courses.course_id', 'courses.course_title')->where('course_offering_detail.offer_no', $get_offer_no)->first();
                DB::table('student_course_registeration')->insert([
                    'STUDENT_ID' => $std_id,
                    'OFFER_NO' => $get_offer_no,
                    'TRANS_DATE' => date('Y-m-d H:i:s'),
                    'DETAIL_ACCOUNT_ID' => DB::table('account_general_Settings')->max('Tuition_fee_id'),
                    'AMOUNT' => 0,
                    'STATUS' => 'Valid',
                    'semester_id' => DB::table('main_class_codes')->where('class_code_id', $std_info->class_code_id)->value('semester_id'),
                    'entry_user' => $userprofile->emp_id,
                    'offer_id' => DB::table('course_offering_detail')->where('offer_no', $get_offer_no)->value('offer_id'),
                    'base_offer_id' => $top_base_offer_id,
                    'course_id' => $course->course_id,
                    'base_course_id' => DB::table('courses')
                        ->join('class_code_semester_courses', 'class_code_semester_courses.course_id', '=', 'courses.course_id')
                        ->where('courses.course_title', $course->course_title)
                        ->where('class_code_semester_courses.class_code_id', $std_info->class_code_id)
                        ->max('courses.course_id'),
                    'reg_type' => 'Normal'
                ]);
            }
            $p8841_message .= 'Courses Registered Successfully';
        } else {
            return back()->with('error_message', 'Please Select the check boxes in front of Courses');
        }

        return back()->with('success_message', $p8841_message);
    }

    private function getStudentCourseDataList($std_id, $program_id, $project_id)
    {
        return DB::table('student_course_registeration')
            ->select(DB::raw('SUM(amount) as amount'))
            ->where('student_id', $std_id)
            ->where('base_offer_id', '!=', function ($query) use ($program_id, $project_id) {
                $query->from('course_offering')
                    ->where('program_id', $program_id)
                    ->where('project_id', $project_id)
                    ->orderBy('offer_id', 'desc')
                    ->select('offer_id')
                    ->limit(1); // Limits to a single row to avoid "too many values" error
            })
            ->get();
            
    }

    private function calculateDuePayment($std_id, $course_data_list, $std_info)
    {
        $dummyloop = DB::select("SELECT transaction_Date, transaction_id, dr, cr FROM student_ledger WHERE student_id = ? AND offer_Type IS NULL ORDER BY transaction_Date, semester_id", [$std_id]);

$dummyloop = fetchLowercaseResults($dummyloop);

        $dr_total = $cr_total = 0;
        foreach ($dummyloop as $entry) {
            // if ($entry->semester_id != $std_info->semester_id) {
            $dr_total += $entry->dr;
            // }
            $cr_total += $entry->cr;
        }
        $installment_due_payment = DB::table('students_installment_v')->where('student_id', $std_id)->sum(DB::raw('nvl(dr, 0) - nvl(cr, 0)'));
$installment_due_payment = fetchLowercaseResults($installment_due_payment);

        return $dr_total - $cr_total + $course_data_list[0]->amount + $installment_due_payment;
    }

    private function getHostelDuePayment($std_id)
    {
        return DB::table('student_hostel_ledger')->where('student_id', $std_id)
            ->whereDate('transaction_date', '<', now()->startOfMonth())
            ->sum(DB::raw('NVL(dr, 0) - NVL(cr, 0)'));
    }

    private function getTransportDuePayment($std_id)
    {
        return DB::table('student_transport_ledger')->where('student_id', $std_id)
            ->whereDate('transaction_date', '<', now()->startOfMonth())
            ->sum(DB::raw('NVL(dr, 0) - NVL(cr, 0)'));
    }

    private function registerCourse($std_id, $offer_no, $top_base_offer_id, $std_info, $userRights_with_balance, $fee_due_payment, $hostel_due_payment, $transport_due_payment, &$p8841_message)
    {
        $userprofile = session()->get('userinfo');
        $enrollment = DB::table('students_enrollment')->select('per_paper_fee', 'per_crhr_fee', 'class_code_id')->where('student_id', $std_id)->first();
        $course_offering = DB::table('course_offering')->select('*')->where('offer_id', $top_base_offer_id)->first();
        $course = DB::table('courses')->join('course_offering_detail', 'courses.course_id', '=', 'course_offering_detail.course_id')->select('courses.thy_or_lab', 'without_fee_course', 'credit_hrs', 'courses.course_id', 'courses.course_title')->where('course_offering_detail.offer_no', $offer_no)->first();

        $v_paper_fee = $this->calculatePaperFee($course_offering, $course, $enrollment,$offer_no);
        $total_crhr_register = $this->getTotalCrHrRegistered($std_id, $top_base_offer_id, $course->credit_hrs);

        $course_reg_limit_get = DB::table('course_reg_credit_hr')->where(['program_type' => $std_info->program_type, 'program_id' => $std_info->program_id, 'semester_id' => $std_info->semester_id])->first();
        //    dd($course_reg_limit_get,$std_info->program_id);
        $std_program_type = $std_info->program_type;
        if (!$this->validateCourseRegistration($userRights_with_balance, $fee_due_payment, $hostel_due_payment, $transport_due_payment, $course_reg_limit_get, $total_crhr_register, $course_offering, $std_id, $offer_no, $p8841_message, $top_base_offer_id, $std_program_type)) {
            return false;
        }

        DB::table('student_course_registeration')->insert([
            'STUDENT_ID' => $std_id,
            'OFFER_NO' => $offer_no,
            'TRANS_DATE' => date('Y-m-d H:i:s'),
            'DETAIL_ACCOUNT_ID' => DB::table('account_general_Settings')->max('Tuition_fee_id'),
            'AMOUNT' => $v_paper_fee,
            'STATUS' => 'Valid',
            'semester_id' => DB::table('main_class_codes')->where('class_code_id', $enrollment->class_code_id)->value('semester_id'),
            'entry_user' => $userprofile->emp_id,
            'offer_id' => DB::table('course_offering_detail')->where('offer_no', $offer_no)->value('offer_id'),
            'base_offer_id' => $top_base_offer_id,
            'course_id' => $course->course_id,
            'base_course_id' => DB::table('courses')
                ->join('class_code_semester_courses', 'class_code_semester_courses.course_id', '=', 'courses.course_id')
                ->where('courses.course_title', $course->course_title)
                ->where('class_code_semester_courses.class_code_id', $enrollment->class_code_id)
                ->max('courses.course_id'),
            'reg_type' => 'Normal'
        ]);

        return true;
    }

    private function calculatePaperFee($course_offering, $course, $enrollment, $offer_no)
    {
        $v_paper_fee = $enrollment->per_paper_fee;
        $v_crhr_fee = $enrollment->per_crhr_fee;
        $v_class_code_id = $enrollment->class_code_id;
        // dd($course_offering);
        // for summer semester settings only


        $course = DB::table('courses')
        ->select('without_fee_course', 'credit_hrs')
        ->where('course_id', function ($query) use ($offer_no) {
            $query->select('course_id')
                ->from('course_offering_detail')
                ->where('offer_no', $offer_no);
        })
        ->first();
        $v_fee_or_not = $course->without_fee_course;
        $v_credit_hrs = $course->credit_hrs;

        if (substr($course_offering->offer_type, 0, 6) === 'Summer') {
            $courses = DB::table('courses')
                ->join('course_offering_detail', 'courses.course_id', '=', 'course_offering_detail.course_id')
                ->select('courses.thy_or_lab')
                ->where('course_offering_detail.offer_no', $offer_no)
                ->first();

            $v_thy_or_lab = $courses->thy_or_lab;

            if (!is_null($course_offering->summer_per_paper_fee) && $course_offering->summer_per_paper_fee > 0 && $v_thy_or_lab === 'Theory') {
                $v_paper_fee = $course_offering->summer_per_paper_fee;
                $v_crhr_fee = null;
            } elseif (!is_null($course_offering->summer_per_paper_fee) && $course_offering->summer_per_paper_fee > 0 && $v_thy_or_lab === 'Lab') {
                $v_paper_fee = $course_offering->summer_per_paper_lab ?? $course_offering->summer_per_paper_fee;
                $v_crhr_fee = null;
            }

            if (!is_null($course_offering->summer_per_crhr_fee) && $course_offering->summer_per_crhr_fee > 0) {
                $v_crhr_fee = $course_offering->summer_per_crhr_fee;
                $v_paper_fee = null;
            }

            // if ($total_crhr_register>8) {
            //     $reg_std_course=false;
            // }

        }

        if ($v_fee_or_not === 'Y') {
            $v_paper_fee = 0;
        } elseif ($v_crhr_fee > 0) {
            $v_paper_fee = $v_credit_hrs * $v_crhr_fee;
        }

        return $v_paper_fee;
        // return $course->credit_hrs * $enrollment->per_crhr_fee;
    }

    private function getTotalCrHrRegistered($std_id, $top_base_offer_id, $new_course_credits)
    {
        $total_crhr_register = DB::table('student_course_registeration as a')
            ->join('courses as c', 'c.course_id', '=', 'a.course_id')  // Join courses table
            ->where('a.student_id', $std_id)
            ->where('a.base_offer_id', $top_base_offer_id)
            ->sum('c.credit_hrs');
        return $total_crhr_register + $new_course_credits;
    }

    private function validateCourseRegistration(
        $userRights_with_balance,
        $fee_due_payment,
        $hostel_due_payment,
        $transport_due_payment,
        $course_reg_limit_get,
        $total_crhr_register,
        $course_offering,
        $std_id,
        $offer_no,
        &$p8841_message,
        $top_base_offer_id,
        $std_program_type
    ) {
        // Validate credit hour limit
        $userprofile = session()->get('userinfo');

        if ($userprofile->emp_id!="10362" || $userprofile->emp_id!="1005771") {

       if (isset($course_reg_limit_get->credit_hr)) {

        if ($total_crhr_register > $course_reg_limit_get->credit_hr) {
            $p8841_message .= 'Sorry! You cannot register more Crhrs.';
            return false;
        }
       } else {
        if (
            ($std_program_type == "Graduate" && $total_crhr_register > 12) ||
            ($std_program_type == "Undergraduate" && $total_crhr_register > 18) ||
            ($std_program_type == "Post-Graduate" && $total_crhr_register > 9)
        ) {
            $p8841_message .= 'Sorry! You cannot register more Crhrs.';
            return false;
        }

       }

    }


        // Retrieve registered courses
        $std_register_courses = DB::select("
            SELECT
                student_id,
                offer_no,
                offer_id,
                course_id,
                trans_date,
                (SELECT INITCAP(course_title) FROM courses WHERE course_id = (SELECT course_id FROM course_offering_detail WHERE offer_no = a.offer_no)) AS course_title,
                (SELECT TO_NUMBER(credit_hrs) FROM courses WHERE course_id = (SELECT course_id FROM course_offering_detail WHERE offer_no = a.offer_no)) AS crhrs,
                (SELECT section FROM course_offering_detail WHERE offer_no = a.offer_no) AS section,
                (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS semester,
                (SELECT INITCAP(emp_name) FROM employees WHERE emp_id = (SELECT emp_id FROM course_offering_detail WHERE offer_no = a.offer_no)) AS lecturer,
                (SELECT RTRIM(XMLAGG(XMLELEMENT(e, SUBSTR(day, 1, 3) || '(' || session_ids || ')' || ',')).EXTRACT('//text()'), ',')
                    FROM course_offering_timetable WHERE offer_no = a.offer_no) AS timetable,
                detail_account_id,
                amount,
                status,
                (SELECT COUNT(*) FROM student_attendance WHERE offer_no = a.offer_no AND student_id = a.student_id) AS attendance,
                (SELECT COUNT(*) FROM students_exams WHERE offer_no = a.offer_no AND student_id = a.student_id) AS exams
            FROM student_course_registeration a
            WHERE student_id = ?
              AND offer_no IN (SELECT offer_no FROM course_offering_detail WHERE base_offer_id = ?)
            ORDER BY course_title
        ", [$std_id, $top_base_offer_id]);

        // Initialize arrays for time and day conflicts
        $total_crhr_register = 0;
        $time_arr_test = [];
        $day_arr = [];

        // Collect timetable details for registered courses
        foreach ($std_register_courses as $item1) {
            $total_crhr_register += $item1->crhrs;

            $timetable_data = DB::table('course_offering_timetable')
                ->where('offer_no', $item1->offer_no)
                ->get();

            foreach ($timetable_data as $value2) {
                $time_arr_test[] = $value2->time . $value2->day;
                $day_arr[] = $value2->day;
            }
        }

        // Collect timetable details for the course being registered
        $get_timetable_data = DB::table('course_offering_timetable')
            ->where('offer_no', $offer_no)
            ->get();

        $time_arr2_test = [];
        $day_arr2 = [];

        foreach ($get_timetable_data as $item3) {
            $time_arr2_test[] = $item3->time . $item3->day;
            $day_arr2[] = $item3->day;
        }

        // Check for time and day conflicts
        $get_std_program=DB::table('students_enrollment_report')->where('student_id',$std_id)->first();
        if (!empty(array_intersect($time_arr2_test, $time_arr_test)) && $get_std_program->program_id!=14 && $get_std_program->program_id!=15) {
            $p8841_message = 'Sorry! You cannot register two courses in the same Day and Time slot';
            return false;
        }

        // Validate prerequisites
        $hasPrerequisite = DB::table('course_prerequisite')->where('course_id', $offer_no)->exists();
        $prerequisiteCleared = DB::table('students_pass_exams')->where('student_id', $std_id)->where('course_id', $offer_no)->exists();

        if ($hasPrerequisite && !$prerequisiteCleared) {
            $p8841_message .= "Sorry! Your Pre Req for this course is not clear";
            return false;
        }

        // All validations passed
        return true;
    }


    public function go_for_course_registration_delete(Request $request)
    {
        $std_id = decrypt($request->student_id_5);
        $userprofile = session()->get('userinfo');
        // GET Student Info
        $std_info = DB::table('students_enrollment_report')
            ->where('student_id', $std_id)
            ->first();

$std_info = fetchLowercaseResults($std_info);


        $checked_offer_no = $request->checked_offer_no;
        $course_id = $request->course_id;
        $offer_id = $request->offer_id;
        $offer_no = $request->offer_no;
        $data = [];

        if (isset($checked_offer_no)) {
            $data[] = DB::table('student_course_registeration')->whereIn('offer_no', $checked_offer_no)->where('student_id', $std_id)->delete();
$data = fetchLowercaseResults($data);


            foreach ($checked_offer_no as $offer_no) {
                DB::table('student_course_reg_delete_history')->insert([
                    'STUDENT_ID' => $std_id,
                    'OFFER_NO' => $offer_no,
                    'entry_date' => date('Y-m-d H:i:s'),
                    'entry_user' => $userprofile->emp_id,
                ]);
            }
            // dd($data);
            // foreach ($checked_offer_no as $key => $value) {
            //     $offer_id=decrypt($offer_id[$key]);
            //     $get_course_id=decrypt($course_id[$key]);
            //     $get_offer_no=decrypt($value);
            // $data[]=DB::table('student_course_registeration')->where([
            //     'student_id' =>  $std_info->student_id,
            //     'offer_no' =>  $get_offer_no,
            //     // 'detail_account_id' =>  '2',
            //     'offer_id' =>  $offer_id,
            //     // 'base_offer_id' =>  $offer_id,
            //     'course_id' =>  $get_course_id
            //     // 'base_course_id' =>  $get_course_id
            // ])->delete();
            // }
            // dd($data);
        } else {
            return back()->with('error_message', 'Please Select the check boxes in front of Courses');
        }

        return back()->with('success_message', 'Courses Deleted Successfully');
    }


    public function registeredCoursesView(Request $request)
    {
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;

        //    dd($student_id);
        $registred_courses = DB::select("select
                                                                                                    course_id,
                                                                                                    offer_id,
                                                                                                    base_offer_id,
                                                                                                    (select offer_type from course_offering where offer_id=a.base_offer_id) as Offer_type,
                                                                                                    (select course_title from courses where course_id=a.course_id) course_title,
                                                                                                    (select credit_hrs from courses where course_id=a.course_id) CrHrs,
                                                                                                    (select emp_id from course_offering_detail where offer_no=a.offer_no) Emp_id,
                                                                (select section from course_offering_detail where offer_no=a.offer_no) section,

                                                                                                    (select emp_name from employees where emp_id=(select emp_id from course_offering_detail where offer_no=a.offer_no)) LECTURER,
                                                                                                    offer_no,
                                                                                                    amount,
                                                                                                    reg_type,
                                                                                                    trans_date,
                                                                                                    entry_user
                                                                                                    from STUDENT_COURSE_REGISTERATION a
                                                                                                    where student_id='" .
            $student_id .
            "'
                                    and base_offer_id in (select offer_id from all_offerings)
                                    order by nvl(base_offer_id,0) desc,course_title");
$registred_courses = fetchLowercaseResults($registred_courses);



        $account_ledger = DB::select("select
transaction_Date,transaction_id,narration,
offer_type,
semester_id,
class_code_id,
(select semester_name from semesters where semester_id=a.semester_id) as class,
detail_account_id,
(select detail_account_title from detail_chart_of_accounts
 where detail_account_id=a.detail_account_id) as account,
dr,
cr,
sum(nvl(dr,0)-nvl(cr,0)) over (order by transaction_date,
semester_id,transaction_id,detail_account_id,narration,offer_type,dr,cr) as balance
from student_ledger a
where student_id='$student_id'
order by transaction_Date,semester_id,transaction_id,detail_account_id,narration,offer_type,dr,cr");

$account_ledger = fetchLowercaseResults($account_ledger);

        /*$exam_history = DB::select("SELECT
       *
    FROM sessional_exams_vl a
    WHERE a.student_id = '$student_id'");*/

        if(empty($account_ledger)){
            $class_code = '';
        } else {
            $class_code = $account_ledger[0]->class_code_id;
        }

        /*$batch_wise = DB::select("select a.semester_id,
(select semester_name from semesters where semester_id=a.semester_id) as Semester,
a.course_id,
(select course_code from courses where course_id=a.course_id) as course_Code,
(select course_title from courses where course_id=a.course_id) as course_Title,
(select to_number(credit_hrs) from courses where course_id=a.course_id) as credit_hrs,
(select total_marks from courses where course_id=a.course_id) as total_marks,
rtrim (xmlagg (xmlelement (e, b.PREREQUISITE_COURSE_ID||',')).extract ('//text()'), ',') PreReq
from class_code_semester_courses a,COURSE_PREREQUISITE b
where a.course_id=b.course_id(+)
and a.class_code_id= '$class_code'
group by a.semester_id,a.course_id
order by decode(semester_id,-1,100,semester_id),course_title");*/

        // $batch_wise = DB::select("
        //     SELECT
        //         CASE
        //             WHEN a.semester_id = -1 THEN 'Electives'
        //             ELSE 'Semester ' || a.semester_id
        //         END AS category,
        //         a.semester_id,
        //         a.course_id,
        //         (SELECT course_code FROM courses WHERE course_id = a.course_id) AS course_code,
        //         (SELECT course_title FROM courses WHERE course_id = a.course_id) AS course_title,
        //         (SELECT credit_hrs FROM courses WHERE course_id = a.course_id) AS credit_hrs,
        //         (SELECT total_marks FROM courses WHERE course_id = a.course_id) AS total_marks,
        //         COALESCE(
        //             RTRIM(XMLAGG(XMLELEMENT(E, b.prerequisite_course_id || ',')).EXTRACT('//text()'), ','),
        //             'None'
        //         ) AS prerequisites
        //     FROM
        //         class_code_semester_courses a
        //     LEFT JOIN
        //         course_prerequisite b ON a.course_id = b.course_id
        //     WHERE
        //         a.class_code_id = ?
        //     GROUP BY
        //         a.semester_id, a.course_id
        //     ORDER BY
        //         DECODE(a.semester_id, -1, 100, a.semester_id), a.course_id
        // ", [$class_code]);

        $batch_wise = DB::select("
    SELECT
        CASE
            WHEN a.semester_id = -1 THEN 'Electives'
            ELSE CONCAT('Semester ', a.semester_id)
        END AS category,
        a.semester_id,
        a.course_id,
        (SELECT course_code FROM courses WHERE course_id = a.course_id) AS course_code,
        (SELECT course_title FROM courses WHERE course_id = a.course_id) AS course_title,
        (SELECT credit_hrs FROM courses WHERE course_id = a.course_id) AS credit_hrs,
        (SELECT total_marks FROM courses WHERE course_id = a.course_id) AS total_marks,

        COALESCE(
            TRIM(TRAILING ',' FROM GROUP_CONCAT(b.prerequisite_course_id SEPARATOR ',')),
            'None'
        ) AS prerequisites

    FROM class_code_semester_courses a
    LEFT JOIN course_prerequisite b 
        ON a.course_id = b.course_id

    WHERE a.class_code_id = ?

    GROUP BY a.semester_id, a.course_id

    ORDER BY 
        CASE WHEN a.semester_id = -1 THEN 100 ELSE a.semester_id END,
        a.course_id
", [$class_code]);

$batch_wise = fetchLowercaseResults($batch_wise);


        // Group courses by category
        $groupedCourses = [];
        foreach ($batch_wise as $course) {
            $groupedCourses[$course->category][] = $course;
        }


        $batch_grade = DB::select("select
 id,
CLASS_CODE_ID,
MIN_GRADE,
MAX_GRADE,
GRADE,
GPA
from CLASS_CODE_GRADE_CRIETERIA
where class_code_id='$class_code'
order by min_grade");
$batch_grade = fetchLowercaseResults($batch_grade);

       // dd($batch_grade,$class_code);


        $data = "";
        //    $student_id="";
        $search_message = true;
        //        $existing_limit="";
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;

        $search_message = false;
        // $student_id = $student_id;
        // $data=StudentEnrollment::where('student_id',$student_id)->first();
        $emp_id = Auth::user()->emp_id;
        $data = DB::table('students_enrollment_report')
            
            ->where('student_id', $student_id)
            ->first();
$data = fetchLowercaseResults($data);

        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        return view('student_center.course_registration.all_registered_courses_view', [
            'search_message' => $search_message,
            'show_all_view' => $show_all_view,
            'registred_courses' => $registred_courses,
            'student_id' => $student_id,
            'data' => $data,
            'account_ledger' => $account_ledger,
            'batch_wise' => $groupedCourses,
            'batch_grade' => $batch_grade
        ]);
    }


    public function studentSemesterStarts(Request $request)
    {
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;

        //    dd($student_id);
        $registred_courses = DB::select("select
                                                course_id,
                                                offer_id,
                                                base_offer_id,
                                                (select offer_type from course_offering where offer_id=a.base_offer_id) as Offer_type,
                                                (select course_title from courses where course_id=a.course_id) course_title,
                                                (select credit_hrs from courses where course_id=a.course_id) CrHrs,
                                                (select emp_id from course_offering_detail where offer_no=a.offer_no) Emp_id,
                                                (select section from course_offering_detail where offer_no=a.offer_no) section,
                                                (select emp_name from employees where emp_id=(select emp_id from course_offering_detail where offer_no=a.offer_no)) LECTURER,
                                                offer_no,
                                                amount,
                                                reg_type,
                                                trans_date,
                                                entry_user
                                                from STUDENT_COURSE_REGISTERATION a
                                                where student_id='" .
            $student_id .
            "'
                                    and base_offer_id in (select offer_id from all_offerings)
                                    order by nvl(base_offer_id,0) desc,course_title");

$registred_courses = fetchLowercaseResults($registred_courses);

        $data = "";
        //    $student_id="";
        $search_message = true;
        //        $existing_limit="";
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;

        $search_message = false;
        // $student_id = $student_id;
        // $data=StudentEnrollment::where('student_id',$student_id)->first();
        $emp_id = Auth::user()->emp_id;
        $data = DB::table('students_enrollment_report')
            
            ->where('student_id', $student_id)
            ->first();
$data = fetchLowercaseResults($data);

        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        return view('student_center.course_registration.registered_semester_date', [
            'search_message' => $search_message,
            'show_all_view' => $show_all_view,
            'registred_courses' => $registred_courses,
            'student_id' => $student_id,
            'data' => $data
        ]);
    }





}

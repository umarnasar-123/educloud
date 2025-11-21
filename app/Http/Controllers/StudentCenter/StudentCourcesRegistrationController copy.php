<?php

namespace App\Http\Controllers\StudentCenter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Students\StudentEnrollment;
use App\Traits\SearchStudentSessionData;
use Auth;
use Session;
use View;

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
        //        dd($request->searchstudents);
        //        dd($request);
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
            // dd($request);
            $search_message = false;
            $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                // ->whereIn('project_id', function ($query) use ($emp_id) {
                //     $query->select('project_id')
                //         ->from(DB::raw("table(populate_projects('$emp_id'))"));
                // })
                // ->whereIn('faculty_id', function ($query) use ($emp_id) {
                //     $query->select('faculty_id')
                //         ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                // })
                ->where('student_id', $student_id)
                ->first();
        // }
        // dd($data);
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
        //        dd($course_curriculm);
        //        dd($grading_criteria);
        $semester = DB::select("                    select
                    (select semester_name from semesters where semester_id=a.semester_id) as Semester,
                    rtrim (xmlagg (xmlelement (e, b.PREREQUISITE_COURSE_ID||',')).extract ('//text()'), ',') PreReq
                    from class_code_semester_courses a,COURSE_PREREQUISITE b
                    where a.course_id=b.course_id(+)
                    and a.class_code_id=(select class_code_id from students_enrollment where student_id='" . $student_id . "')
                    group by a.semester_id");

                    // dd($semester);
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
        //        dd($request->searchstudents);
        //        dd($request);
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
            // dd($request);
            $search_message = false;
            $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                // ->whereIn('project_id', function ($query) use ($emp_id) {
                //     $query->select('project_id')
                //         ->from(DB::raw("table(populate_projects('$emp_id'))"));
                // })
                // ->whereIn('faculty_id', function ($query) use ($emp_id) {
                //     $query->select('faculty_id')
                //         ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                // })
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
        //        dd($course_curriculm);
        //        dd($grading_criteria);
        $semester = DB::select("                    select
                    (select semester_name from semesters where semester_id=a.semester_id) as Semester,
                    rtrim (xmlagg (xmlelement (e, b.PREREQUISITE_COURSE_ID||',')).extract ('//text()'), ',') PreReq
                    from class_code_semester_courses a,COURSE_PREREQUISITE b
                    where a.course_id=b.course_id(+)
                    and a.class_code_id=(select class_code_id from students_enrollment where student_id='" . $student_id . "')
                    group by a.semester_id");
        //        dd($semester);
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

            //    dd($student_id);
        $registred_courses = DB::select("select
                                                                                                    course_id,
                                                                                                    offer_id,
                                                                                                    base_offer_id,
                                                                                                    (select offer_type from course_offering where offer_id=a.base_offer_id) as Offer_type,
                                                                                                    (select initcap(course_title) from courses where course_id=a.course_id) course_title,
                                                                                                    (select to_number(credit_hrs) from courses where course_id=a.course_id) CrHrs,
                                                                                                    (select emp_id from course_offering_detail where offer_no=a.offer_no) Emp_id,
                                                                (select section from course_offering_detail where offer_no=a.offer_no) section,

                                                                                                    (select initcap(emp_name) from employees where emp_id=(select emp_id from course_offering_detail where offer_no=a.offer_no)) LECTURER,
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

        // dd($registred_courses);
        $data = "";
        //    $student_id="";
        $search_message = true;
        //        $existing_limit="";
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;

            // dd($request);
            $search_message = false;
            // $student_id = $student_id;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                // ->whereIn('project_id', function ($query) use ($emp_id) {
                //     $query->select('project_id')
                //         ->from(DB::raw("table(populate_projects('$emp_id'))"));
                // })
                // ->whereIn('faculty_id', function ($query) use ($emp_id) {
                //     $query->select('faculty_id')
                //         ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                // })
                ->where('student_id', $student_id)
                ->first();
        // dd($data);
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        return view('student_center.course_registration.all_registered_courses', ['search_message' => $search_message,
            'show_all_view' => $show_all_view,
            'registred_courses' => $registred_courses,
            'student_id' => $student_id,
            'data' => $data]);
    }
    public function registeredCourses(Request $request)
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
                                                                                                    (select initcap(course_title) from courses where course_id=a.course_id) course_title,
                                                                                                    (select to_number(credit_hrs) from courses where course_id=a.course_id) CrHrs,
                                                                                                    (select emp_id from course_offering_detail where offer_no=a.offer_no) Emp_id,
                                                                (select section from course_offering_detail where offer_no=a.offer_no) section,

                                                                                                    (select initcap(emp_name) from employees where emp_id=(select emp_id from course_offering_detail where offer_no=a.offer_no)) LECTURER,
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

        // dd($registred_courses);
        $data = "";
        //    $student_id="";
        $search_message = true;
        //        $existing_limit="";
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;

            // dd($request);
            $search_message = false;
            // $student_id = $student_id;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                // ->whereIn('project_id', function ($query) use ($emp_id) {
                //     $query->select('project_id')
                //         ->from(DB::raw("table(populate_projects('$emp_id'))"));
                // })
                // ->whereIn('faculty_id', function ($query) use ($emp_id) {
                //     $query->select('faculty_id')
                //         ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                // })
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
                // ->whereIn('project_id', function ($query) use ($emp_id) {
                //     $query->select('project_id')
                //         ->from(DB::raw("table(populate_projects('$emp_id'))"));
                // })
                // ->whereIn('faculty_id', function ($query) use ($emp_id) {
                //     $query->select('faculty_id')
                //         ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                // })
                ->where('student_id', $student_id)
                ->first();
            $registered_courses = DB::select("
            select
            STUDENT_ID,OFFER_NO,
            (select offer_id from course_offering_detail where offer_no=a.offer_no) Offer_ID,
            (select offer_type from course_offering where offer_id in (select offer_id from course_offering_detail where offer_no=a.offer_no)) Offer_Type,
            (select semester_name from semesters where semester_id=a.semester_id) as Semester,
            (select course_title from courses where course_id=(select course_id from course_offering_detail where offer_no=a.offer_no)) Course,
            (select to_number(credit_hrs) from courses where course_id=(select course_id from course_offering_detail where offer_no=a.offer_no)) Credit_Hrs,
            case
               when instr(entry_user,'-')>1 then
                   'By Student itself'
              else
                   (select initcap(emp_name) from employees where emp_id=a.entry_user)
            end Reg_By,
            TRANS_DATE,
            DETAIL_ACCOUNT_ID,
            AMOUNT,
            amount_remarks,
            STATUS,
            'X' Remove
            from STUDENT_COURSE_REGISTERATION a
            where student_id='" . $student_id . "'
            and '" . $student_id . "' is not null
            order by offer_id Desc,course");

        }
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
        //        dd($std_id);
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $print_vcno = [];
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
        // dd($student_id);
        //         input('searchstd');
        //         $std_id=$request->session()->get('student_id');
        //        dd($userinfo);
        $data = "";
        //    $student_id="";
        $search_message = true;
        //        $existing_limit="";
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        // if (isset( $SubmitBtn)) {
        // dd($request);
        $search_message = false;
        // $student_id = $student_id;
        // $data=StudentEnrollment::where('student_id',$student_id)->first();
        $emp_id = Auth::user()->emp_id;
        $data = DB::table('students_enrollment_report')
            // ->whereIn('project_id', function ($query) use ($emp_id) {
            //     $query->select('project_id')
            //         ->from(DB::raw("table(populate_projects('$emp_id'))"));
            // })
            // ->whereIn('faculty_id', function ($query) use ($emp_id) {
            //     $query->select('faculty_id')
            //         ->from(DB::raw("table(populate_faculties('$emp_id'))"));
            // })
            ->where('student_id', $student_id)
            ->first();
        // }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        $registered_courses = DB::select("
            select
            STUDENT_ID,OFFER_NO,
            (select offer_id from course_offering_detail where offer_no=a.offer_no) Offer_ID,
            (select offer_type from course_offering where offer_id in (select offer_id from course_offering_detail where offer_no=a.offer_no)) Offer_Type,
            (select semester_name from semesters where semester_id=a.semester_id) as Semester,
            (select course_title from courses where course_id=(select course_id from course_offering_detail where offer_no=a.offer_no)) Course,
            (select to_number(credit_hrs) from courses where course_id=(select course_id from course_offering_detail where offer_no=a.offer_no)) Credit_Hrs,
            case
               when instr(entry_user,'-')>1 then
                   'By Student itself'
              else
                   (select initcap(emp_name) from employees where emp_id=a.entry_user)
            end Reg_By,
            TRANS_DATE,
            DETAIL_ACCOUNT_ID,
            AMOUNT,
            amount_remarks,
            STATUS,
            'X' Remove
            from STUDENT_COURSE_REGISTERATION a
            where student_id='" . $student_id . "'
            and '" . $student_id . "' is not null
            order by offer_id Desc,course");
        //         dd($registered_courses);
        return view('student_center.course_registration.remove_registered_courses', [
            'data' => $data,
            'registered_courses' => $registered_courses,
            'student_id' => $student_id
        ]);
    }
    public function removeRegisteredCoursedocs(Request $request)
    {
        //    dd($request->all());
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
        // dd($sessional_exams);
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
        //    dd($request->all());
        //         dd($request->std_id);
        //         dd($request->std_id);
        $std_id = "";
        $data = "";
        //        dd($request);
        $student_id = isset($request->student_id) ? $request->student_id : null;
        $offer_no = isset($request->offer_no) ? $request->offer_no : null;
        if(isset($student_id) && isset($offer_no)){
            // dd(1);
            // DB::table('student_attendance')->where('student_id',  $student_id)->where('offer_no', $request->offer_no)->delete();
            // DB::table('students_exams')->where('student_id',  $student_id)->where('offer_no', $request->offer_no)->delete();
            // DB::table('sessional_exams')->where('student_id',  $student_id)->where('offer_no', $request->offer_no)->delete();
            DB::table('student_course_registeration')->where('student_id',  $student_id)->where('offer_no', $request->offer_no)->delete();
        }

       return response()->json([
        'message' => 'Removed successfully'
       ]);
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
        //dd($request);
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
            // dd($request);
            $search_message = false;
            // $student_id = $student_id;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                // ->whereIn('project_id', function ($query) use ($emp_id) {
                //     $query->select('project_id')
                //         ->from(DB::raw("table(populate_projects('$emp_id'))"));
                // })
                // ->whereIn('faculty_id', function ($query) use ($emp_id) {
                //     $query->select('faculty_id')
                //         ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                // })
                ->where('student_id', $student_id)
                ->first();
        // }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        $new_schedule = [];
        //        dd($std_id);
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
        //        dd($request);
        $student_id = $request->std_id;
        $old_offer_no = $request->input('old_offer_no');
        $new_offer_no = $request->input('new_offer_no');
        $new_schedule = DB::select("
        select
        a.offer_no,
        (select offer_type from all_offerings where offer_no=a.offer_no) as Offer_type,
        (select initcap(course_title) from all_offerings where offer_no=a.offer_no) course_title,
        (select emp_id from course_offering_detail where offer_no=a.offer_no) Emp_id,
        (select initcap(emp_name) from employees where emp_id=(select emp_id from course_offering_detail where offer_no=a.offer_no)) LECTURER,
        TIME,
        DAY,
        ROOM,
        SESSION_IDS
        from  course_offering_timetable a
        where a.offer_no='" . $new_offer_no . "'
        order by a.offer_no desc, decode(day,'Monday',1,'Tuesday',2,'Wednesday',3,'Thursday',4,'Friday',5,'Saturday',6,'Sunday',7),replace(replace(time,':',null),'-',null)

        ");
        $data = "";
        //        $student_id=$request->std_id;
        //    $student_id="";
        $search_message = true;
        //        $existing_limit="";
        if (isset($request->submitbtn)) {
            // dd($request);
            $search_message = false;
            $student_id = $student_id;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                // ->whereIn('project_id', function ($query) use ($emp_id) {
                //     $query->select('project_id')
                //         ->from(DB::raw("table(populate_projects('$emp_id'))"));
                // })
                // ->whereIn('faculty_id', function ($query) use ($emp_id) {
                //     $query->select('faculty_id')
                //         ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                // })
                ->where('student_id', $student_id)
                ->first();
        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        //        dd($new_schedule);
        $class_schedule = DB::select("select
        a.student_id,
        a.course_id,
        a.offer_id,
        a.base_offer_id,
        a.offer_no,
        (select offer_type from course_offering where offer_id=a.base_offer_id) as Offer_type,
        (select initcap(course_title) from courses where course_id=a.course_id) course_title,
        (select emp_id from course_offering_detail where offer_no=a.offer_no) Emp_id,
        (select initcap(emp_name) from employees where emp_id=(select emp_id from course_offering_detail where offer_no=a.offer_no)) LECTURER,
        'Print' Print,
        TIME,
        DAY,
        ROOM,
        SESSION_IDS
        from STUDENT_COURSE_REGISTERATION a,course_offering_timetable b
        where a.offer_no=b.offer_no
        and   a.student_id='" . $student_id . "'
        and   (a.offer_no='" . $old_offer_no . "' or a.offer_no='" . $new_offer_no . "')
        order by base_offer_id desc, decode(day,'Monday',1,'Tuesday',2,'Wednesday',3,'Thursday',4,'Friday',5,'Saturday',6,'Sunday',7),replace(replace(time,':',null),'-',null)
        ");
        //        dd($class_schedule);
        return view('student_center.course_registration.change_offerno', [
            'new_schedule' => $new_schedule,
            'data' => $data,
            'student_id' => $student_id,
            'class_schedule' => $class_schedule,
            'new_offer_no' => $new_offer_no,
            'old_offer_no' => $old_offer_no
        ]);
    }
    public function updateOfferNo(Request $request)
    {
        //        dd($request);
        $registered_courses = [];
        $new_schedule = [];
        $student_id = $request->std_d;
        $class_schedule = [];
        $new_offer_no = $request->new_no;
        $old_offer_no = $request->old_no;
        if ($request->std_id != null and $request->new_no != null and $request->old_no != null) {


            DB::table('student_attendance')
                ->where('student_id', '=', $request->std_id)
                ->where('offer_no', '=', $request->old_no)
                ->update(['offer_no' => $request->new_no]);

            DB::table('student_course_registeration')
                ->where('student_id', '=', $request->std_id)
                ->where('offer_no', '=', $request->old_no)
                ->update(['offer_no' => $request->new_no]);
        }
        $data = "";
        //        $student_id=$request->std_id;
        //    $student_id="";
        $search_message = true;
        //        $existing_limit="";
        if (isset($request->submitbtn)) {
            // dd($request);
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
        //        dd($new_schedule);
        $class_schedule = DB::select("select
        a.student_id,
        a.course_id,
        a.offer_id,
        a.base_offer_id,
        a.offer_no,
        (select offer_type from course_offering where offer_id=a.base_offer_id) as Offer_type,
        (select initcap(course_title) from courses where course_id=a.course_id) course_title,
        (select emp_id from course_offering_detail where offer_no=a.offer_no) Emp_id,
        (select initcap(emp_name) from employees where emp_id=(select emp_id from course_offering_detail where offer_no=a.offer_no)) LECTURER,
        'Print' Print,
        TIME,
        DAY,
        ROOM,
        SESSION_IDS
        from STUDENT_COURSE_REGISTERATION a,course_offering_timetable b
        where a.offer_no=b.offer_no
        and   a.student_id='" . $request->std_id . "'
        and   (a.offer_no='" . $request->old_no . "' or a.offer_no='" . $request->new_no . "')
        order by base_offer_id desc, decode(day,'Monday',1,'Tuesday',2,'Wednesday',3,'Thursday',4,'Friday',5,'Saturday',6,'Sunday',7),replace(replace(time,':',null),'-',null)
        ");
        //        dd($class_schedule);
        return view('student_center.course_registration.change_offerno', [
            'new_schedule' => $new_schedule,
            'data' => $data,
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
            // ->whereIn('project_id', function ($query) use ($emp_id) {
            //     $query->select('project_id')
            //         ->from(DB::raw("table(populate_projects('$emp_id'))"));
            // })
            // ->whereIn('faculty_id', function ($query) use ($emp_id) {
            //     $query->select('faculty_id')
            //         ->from(DB::raw("table(populate_faculties('$emp_id'))"));
            // })
            ->where('student_id', $student_id)
            ->first();

        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }

        return view('student_center.course_registration.register_courses', compact('data', 'student_id', 'show_all_view', 'search_message'));
    }

    public function go_for_course_registration($id)
    {
        $student_id = decrypt($id);
        // dd($student_id);
        $data = StudentEnrollment::where('student_id', $student_id)->first();

        return view('student_center.course_registration.go_for_course_registration', compact('student_id', 'data'));
    }


    public function go_for_equivalency_course_registration($id, Request $request)
    {
        $student_id = decrypt($id);
        $search_data_list = [];
        $find_course = "";
        // dd($request->student_id);
        if (isset($request->find_course)) {
            // dd($request->find_course);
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
            //  dd($search_data_list);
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
            //  dd($data_list);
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
        // GET Student Info
        $std_info = DB::table('students_enrollment_report')
            ->where('student_id', $std_id)
            ->first();

        $checked_offer_no = $request->checked_offer_no;
        // $course_id = $request->course_id;
        // $offer_id = $request->offer_id;
        $top_base_offer_id = decrypt($request->top_base_offer_id);
        // dd($std_info);
        $p8841_message = "";


        // Balance Chk start

        // NEW WORK **START**

        // Trial
        $dummy2 = DB::table('student_course_registeration')->where('student_id', $std_id)->orderby('transaction_id', 'desc')->first();
        // $course_data_list = DB::select("select sum(amount) as amount from student_course_registeration where student_id='" . $std_id . "' and trans_date<to_date('01-'||to_char(sysdate,'Mon-YYYY')) order by trans_date,semester_id,transaction_id,detail_account_id");
        $std_info = DB::table('students_enrollment_report')
            ->where('student_id', $std_id)
            ->first();
        $course_offering_info = DB::table('course_offering')
            ->where('project_id', $std_info->project_id)
            ->where('program_id', $std_info->program_id)
            ->orderby('offer_id', 'desc')
            ->first();
        $course_data_list = DB::table('student_course_registeration')
            ->select(DB::raw('SUM(amount) as amount'))
            ->where('student_id', $std_id)
            ->where('base_offer_id', '!=', $course_offering_info->offer_id)
            // ->whereDate('trans_date', '<', date('Y-m') . '-01')
            ->orderBy('trans_date')
            ->orderBy('semester_id')
            ->orderBy('transaction_id')
            ->orderBy('detail_account_id')
            ->get();


        $dummyloop = DB::select("select
                            transaction_Date,transaction_id,narration,
                                semester_id,
                                offer_Type,
                                (select semester_name from semesters where semester_id=a.semester_id) as class,
                                detail_account_id,
                                (select detail_account_title from detail_chart_of_accounts
                                where detail_account_id=a.detail_account_id) as account,
                                dr,
                                cr,
                                sum(nvl(CASE WHEN transaction_date < '" . date('Y-m' . '-01') . "' THEN dr ELSE 0 END,0)-nvl(cr,0)) over (order by
                                semester_id,transaction_id,detail_account_id,narration,dr,cr) as balance
                                from student_ledger a
                                where student_id='" . $std_id . "' and offer_Type is null
                                order by transaction_Date,semester_id,transaction_id,detail_account_id,narration,dr,cr");

        $dr_total = 0;
        $cr_total = 0;
        foreach ($dummyloop as $key => $value) {
            if ($value->semester_id != $std_info->semester_id) {
                $dr_total += $value->dr;
            }
            $cr_total += $value->cr;
        }

        $installment_v_due_payment = DB::select("select nvl(sum(dr),0)-nvl(sum(cr),0) as installment_due_payment from students_installment_v where student_id='" . $std_id . "'");

        $fee_due_payment = $dr_total - $cr_total + $course_data_list[0]->amount + $installment_v_due_payment[0]->installment_due_payment;
        // $fee_due_payment=$dr_total-$cr_total+$course_data_list[0]->amount;

        // OLD START
        $hostel_due_payment = DB::select("select NVL(SUM(CASE WHEN transaction_date < '" . date('Y-m' . '-01') . "' THEN dr ELSE 0 END), 0)-NVL(SUM(cr), 0) as hostel_due_payment from student_hostel_ledger where student_id='" . $std_id . "'");
        $transport_due_payment = DB::select("select NVL(SUM(CASE WHEN transaction_date < '" . date('Y-m' . '-01') . "' THEN dr ELSE 0 END), 0)-NVL(SUM(cr), 0) as transport_due_payment from student_transport_ledger where student_id='" . $std_id . "'");
        // OLD END

        // NEW WORK **END**

        // Balance Chk end

        // Testing Top
         // Testing Start
         $std_register_courses = DB::select("select
         student_id,
         offer_no,
         offer_id,
         course_id,
         trans_date,
         (select initcap(course_title) from courses where course_id=(select course_id from course_offering_detail where offer_no=a.offer_no)) course_title,
         (select to_number(credit_hrs) from courses where course_id=(select course_id from course_offering_detail where offer_no=a.offer_no)) as crhrs,
         (select section from course_offering_detail where offer_no=a.offer_no) as section,
         (select semester_name from semesters where semester_id=a.semester_id) as semester,
         (select initcap(emp_name) from employees where emp_id=(select emp_id from course_offering_detail where offer_no=a.offer_no)) lecturar,
         (select rtrim (xmlagg (xmlelement (e, substr(day,1,3)||'('||session_ids||')' || ',')).extract ('//text()'), ',')
          from course_offering_timetable where offer_no=a.offer_no) timetable,
          detail_account_id,
         amount,
         status,
         (select count(*) from student_attendance where offer_no=a.offer_no and student_id=a.student_id) att,
         (select count(*) from students_exams where offer_no=a.offer_no and student_id=a.student_id) exam
         from student_course_registeration a
         where student_id='" . $std_id . "'
         and offer_no in (select offer_no from course_offering_detail where base_offer_id='" . $top_base_offer_id . "')
         order by  course_title");
         $day_arr = [];
         $time_arr = [];
         $time_arr_test = [];
         $total_crhr_register = 0;
         foreach ($std_register_courses as $item1) {
             $total_crhr_register += $item1->crhrs;

             $get_timetable_data_2 = DB::table('course_offering_timetable')
                 ->where('offer_no', $item1->offer_no)
                 ->get();
             foreach ($get_timetable_data_2 as $value) {
                 // $time_arr[]=$value->time;
                 $time_arr_test[] = $value->time . $value->day;
                 $day_arr[] = $value->day;
             }
         }



         // dd($std_register_courses,$time_arr,$day_arr);

         // Testing END
         // Testing Top

         $data = [];
         if (isset($checked_offer_no)) {
             foreach ($checked_offer_no as $key => $value) {




                 // $offer_id=decrypt($offer_id[$key]);
                 // $get_course_id=decrypt($course_id[$key]);
                 $get_offer_no = decrypt($value);

                 // Testing Start
                 if (!is_null($get_offer_no)) {
                     $v_reg_type = 'Normal';

                     $enrollment = DB::table('students_enrollment')
                         ->select('per_paper_fee', 'per_crhr_fee', 'class_code_id')
                         ->where('student_id', $std_id)
                         ->first();

                     $get_class_code_id = DB::table('students_enrollment_report')
                         ->where('student_id', $std_id)
                         ->first();

                     $p8841_student_class_code_id = $get_class_code_id->class_code_id;

                     $v_paper_fee = $enrollment->per_paper_fee;
                     $v_crhr_fee = $enrollment->per_crhr_fee;
                     $v_class_code_id = $enrollment->class_code_id;

                     // for summer semester settings only
                     $course_offering = DB::table('course_offering')
                         ->select('summer_per_paper_fee', 'summer_per_crhr_fee', 'summer_per_paper_lab', 'offer_type')
                         ->where('offer_id', $top_base_offer_id)
                         ->first();
                     $reg_std_course = true;
                     if (substr($course_offering->offer_type, 0, 6) === 'Summer') {
                         $courses = DB::table('courses')
                             ->join('course_offering_detail', 'courses.course_id', '=', 'course_offering_detail.course_id')
                             ->select('courses.thy_or_lab')
                             ->where('course_offering_detail.offer_no', $get_offer_no)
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
                     // --------end summer check
                     $v_semester_id = DB::table('main_class_codes')
                         ->where('class_code_id', $v_class_code_id)
                         ->value('semester_id');

                     $v_Tuition_fee_id = DB::table('account_general_Settings')->max('Tuition_fee_id');

                     $course = DB::table('courses')
                         ->select('without_fee_course', 'credit_hrs')
                         ->where('course_id', function ($query) use ($get_offer_no) {
                             $query->select('course_id')
                                 ->from('course_offering_detail')
                                 ->where('offer_no', $get_offer_no);
                         })
                         ->first();

                     $v_fee_or_not = $course->without_fee_course;
                     $v_credit_hrs = $course->credit_hrs;

                     // NEW CODE CRHR LIMIT START
                     $std_register_courses = DB::select("select
                 student_id,
                 offer_no,
                 offer_id,
                 course_id,
                 trans_date,
                 (select initcap(course_title) from courses where course_id=(select course_id from course_offering_detail where offer_no=a.offer_no)) course_title,
                 (select to_number(credit_hrs) from courses where course_id=(select course_id from course_offering_detail where offer_no=a.offer_no)) as crhrs,
                 (select section from course_offering_detail where offer_no=a.offer_no) as section,
                 (select semester_name from semesters where semester_id=a.semester_id) as semester,
                 (select initcap(emp_name) from employees where emp_id=(select emp_id from course_offering_detail where offer_no=a.offer_no)) lecturar,
                 (select rtrim (xmlagg (xmlelement (e, substr(day,1,3)||'('||session_ids||')' || ',')).extract ('//text()'), ',')
                  from course_offering_timetable where offer_no=a.offer_no) timetable,
                  detail_account_id,
                 amount,
                 status,
                 (select count(*) from student_attendance where offer_no=a.offer_no and student_id=a.student_id) att,
                 (select count(*) from students_exams where offer_no=a.offer_no and student_id=a.student_id) exam
                 from student_course_registeration a
                 where student_id='" . $std_id . "'
                 and offer_no in (select offer_no from course_offering_detail where base_offer_id='" . $top_base_offer_id . "')
                 order by  course_title");

                     $day_arr = [];
                     $time_arr = [];
                     $time_arr_test = [];
                     $total_crhr_register = 0;
                     foreach ($std_register_courses as $item1) {
                         $total_crhr_register += $item1->crhrs;

                         $get_timetable_data_2 = DB::table('course_offering_timetable')
                             ->where('offer_no', $item1->offer_no)
                             ->get();
                         foreach ($get_timetable_data_2 as $value2) {
                             // $time_arr[]=$value->time;
                             $time_arr_test[] = $value2->time . $value2->day;
                             $day_arr[] = $value2->day;
                         }
                     }

                     $total_crhr_register += $v_credit_hrs;

                     // For Summer
                     if (substr($course_offering->offer_type, 0, 6) === 'Summer') {

                         if ($total_crhr_register > 8) {
                             $reg_std_course = false;
                         }
                     }
                     // NEW CODE CRHR LIMIT END

                     if ($v_fee_or_not === 'Y') {
                         $v_paper_fee = 0;
                     } elseif ($v_crhr_fee > 0) {
                         $v_paper_fee = $v_credit_hrs * $v_crhr_fee;
                     }
                     // ---------find the course id and base course id first
                     $course_offering_detail = DB::table('course_offering_detail')
                         ->select('offer_id', 'course_id')
                         ->where('offer_no', $get_offer_no)
                         ->first();

                     $v_offer_id = $course_offering_detail->offer_id;
                     $v_course_id = $course_offering_detail->course_id;

                     $v_course_title = DB::table('courses')
                         ->where('course_id', $v_course_id)
                         ->value('course_title');

                     // dd($p8841_student_class_code_id);

                     // $v_base_course_id = DB::table('courses')
                     //     ->where('course_title', $v_course_title)
                     //     ->where('course_id', function ($query) use ($p8841_student_class_code_id) {
                     //         $query->select('course_id')
                     //             ->from('class_code_semester_courses')
                     //             ->join('courses', 'class_code_semester_courses.course_id', '=', 'courses.course_id')
                     //             ->where('class_code_semester_courses.class_code_id', $p8841_student_class_code_id)
                     //             ->where('courses.course_title', $v_course_title);
                     //     })
                     //     ->max('course_id');

                     $v_base_course_id = DB::table('courses')
                         ->join('class_code_semester_courses', 'class_code_semester_courses.course_id', '=', 'courses.course_id')
                         ->where('courses.course_title', $v_course_title)
                         ->where('class_code_semester_courses.class_code_id', $p8841_student_class_code_id)
                         ->max('courses.course_id');

                     // --------pre req check chk1
                     // Testing Time Clash

                     $get_timetable_data = DB::table('course_offering_timetable')
                         ->where('offer_no', $get_offer_no)
                         ->get();
                     $time_arr2 = [];
                     $time_arr2_test = [];
                     $day_arr2 = [];
                     foreach ($get_timetable_data as $item3) {
                         $time_arr2[] = $item3->time;
                         $time_arr2_test[] = $item3->time . $item3->day;
                         $day_arr2[] = $item3->day;
                     }
                     // Testing Time Clash

                     // if (Reg_prereqClash($std_id, $offer_id, $get_offer_no, $v_base_course_id)) {
                     // $v_chk1_clear = 'N';
                     // $get_offer_no = null;
                     // $p8841_message .= ' Sorry! Your Pre Req for this course is not clear';
                     // } else {
                     //     $v_chk1_clear = 'Y';
                     // }

                     // if ($v_chk1_clear === 'Y') {
                     //     if (Reg_TimeClash($std_id, $offer_id, $get_offer_no)) {
                     //         $v_chk2_clear = 'N';
                     //         $get_offer_no = null;
                     //         $p8841_message .= ' Sorry! You cannot register two courses in the same Day and Time slot';
                     //     } else {
                     //         $v_chk2_clear = 'Y';
                     //     }
                     // }
                     //    dd(Reg_TimeClash($std_id, $offer_id, $get_offer_no));

                     // if ($v_chk2_clear === 'Y') {
                     //     if (Reg_CrHrsClash($std_id, $offer_id, $get_offer_no)) {
                     //         $v_chk3_clear = 'N';
                     //         $get_offer_no = null;
                     //         $p8841_message .= ' Sorry! You cannot register more Credit Hrs than the limit specified';
                     //     } else {
                     //         $v_chk3_clear = 'Y';
                     //     }
                     // }

                     // if ($v_chk3_clear === 'Y') {
                     //     if (Reg_BalanceClash($std_id, $offer_id, $get_offer_no)) {
                     //         $v_chk4_clear = 'N';
                     //         $get_offer_no = null;
                     //         $p8841_message .= ' Sorry! You have previous outstanding balance. Course Registration Denied...';
                     //     } else {
                     //         $v_chk4_clear = 'Y';
                     //     }
                     // }

                     // if ($v_chk1_clear === 'Y' && $v_chk2_clear === 'Y' && $v_chk3_clear === 'Y' && $v_chk4_clear === 'Y') {
                     // // DB::table('student_course_registeration')->insert([
                     //     $data[]=[
                     //     'STUDENT_ID' => $std_id,
                     //     'OFFER_NO' => $get_offer_no,
                     //     'TRANS_DATE' => Carbon::now(),
                     //     'DETAIL_ACCOUNT_ID' => $v_Tuition_fee_id,
                     //     'AMOUNT' => $v_paper_fee,
                     //     'STATUS' => 'Valid',
                     //     'semester_id' => $v_semester_id,
                     //     'entry_user' => $std_info->student_id,
                     //     'offer_id' => $v_offer_id,
                     //     'base_offer_id' => $offer_id,
                     //     'course_id' => $v_course_id,
                     //     'base_course_id' => $v_base_course_id,
                     //     'reg_type' => $v_reg_type
                     //     ];
                     // // ]);
                     // }
                     // else {
                     //     return back()->with('error_message',$p8841_message);
                     // }

                     // dd($time_arr,$day_arr,$time_arr2,$day_arr2);

                     // Prereq Check START

                     $pre_req_check = DB::table('course_prerequisite')->where('course_id', $v_base_course_id)->first();
                     $pre_req_check_status = true;
                     if (isset($pre_req_check->prerequisite_course_id)) {
                         $check_pre_req_pass = DB::table('students_fail_exams')->where('student_id', $std_id)->where('course_id', $pre_req_check->prerequisite_course_id)->first();
                         $check_pre_req_pass2 = DB::table('students_pass_exams')->where('student_id', $std_id)->where('course_id', $pre_req_check->prerequisite_course_id)->first();

                         if (!empty($check_pre_req_pass) || empty($check_pre_req_pass2)) {
                             $pre_req_check_status = false;
                         } else {
                             $pre_req_check_status = true;
                         }
                     }

                     // dd($check_pre_req_pass2);
                     // Prereq Check END

                     if ($time_arr2 != null && isset($time_arr)) {
                         $diff = array_intersect($time_arr2, $time_arr);
                     }

                     if ($day_arr2 != null && isset($day_arr)) {
                         $diff1 = array_intersect($day_arr2, $day_arr);
                     }

                     if ($time_arr2_test != null && isset($time_arr_test)) {
                         $diff_test = array_intersect($time_arr2_test, $time_arr_test);
                     }
                     // dd($day_arr2[$get_offer_no], $day_arr,$time_arr2[$get_offer_no], $time_arr,$diff,$diff1);
                     // $course_reg_limit_get=DB::table('course_reg_limits')->where('program_type',$std_info->program_type)->first();
                     $course_reg_limit_get = DB::table('course_reg_credit_hr')->where(['program_type' => $std_info->program_type, 'program_id' => $std_info->program_id, 'semester_id' => $std_info->semester_id])->first();
                     // dd($course_reg_limit_get);
                     // $course_reg_limit_get->crhrs_limit

                     // if (!empty($diff) && !empty($diff1)) {
                     if (isset($course_reg_limit_get)) {

                         if (!empty($diff_test)) {
                             // dd('diff');
                             $p8841_message = 'Sorry! You cannot register two courses in the same Day and Time slot';
                             // dd('ab');
                             // return back()->with('error_message','Sorry! You cannot register two courses in the same Day and Time slot');
                         } elseif ($total_crhr_register > $course_reg_limit_get->credit_hr || $reg_std_course == false) {
                             $p8841_message .= 'Sorry! You cannot register more Crhrs.';
                         } elseif ($fee_due_payment > 0 || $hostel_due_payment[0]->hostel_due_payment > 0  || $transport_due_payment[0]->transport_due_payment > 0) {
                             $p8841_message .= "Sorry! You have previous outstanding balance. Course Registration Denied. Fee='" . $fee_due_payment . "' Hostel='" . $hostel_due_payment[0]->hostel_due_payment . "' Transport='" . $transport_due_payment[0]->transport_due_payment . "'";
                         } elseif ($pre_req_check_status == false) {
                             $p8841_message .= "Sorry! Your Pre Req for this course is not clear";
                         } else {

                             DB::table('student_course_registeration')->insert([
                                 //$data[]=[
                                 'STUDENT_ID' => $std_id,
                                 'OFFER_NO' => $get_offer_no,
                                 'TRANS_DATE' => date('Y-m-d'),
                                 'DETAIL_ACCOUNT_ID' => $v_Tuition_fee_id,
                                 'AMOUNT' => $v_paper_fee,
                                 'STATUS' => 'Valid',
                                 'semester_id' => $v_semester_id,
                                 'entry_user' => $userprofile->emp_id,
                                 'offer_id' => $v_offer_id,
                                 'base_offer_id' => $top_base_offer_id,
                                 'course_id' => $v_course_id,
                                 'base_course_id' => $v_base_course_id,
                                 'reg_type' => $v_reg_type
                                 // ];
                             ]);
                         }
                     } else {
                         $p8841_message .= 'Sorry! You cannot register Courses.Please contact SFC to enter your Program & Current Semester Crhr Limit.';
                     }

                     // $get_offer_no = null;
                     $v_chk1_clear = 'N';
                     $v_chk2_clear = 'N';
                     $v_chk3_clear = 'N';
                     $v_chk4_clear = 'N';
                 }
                 // Testing END

                // OLD CODE PLACE
            }
        } else {
            return back()->with('error_message', 'Please Select the check boxes in front of Courses');
        }

        if ($p8841_message == "") {
            return back()->with('success_message', 'Courses Registered Successfully');
        } else {
            return back()->with('error_message2', $p8841_message);
        }
    }


    public function go_for_course_registration_delete(Request $request)
    {
        $std_id = $request->student_id;
        // GET Student Info
        $std_info = DB::table('students_enrollment_report')
            ->where('student_id', $std_id)
            ->first();

        $checked_offer_no = $request->checked_offer_no;
        $course_id = $request->course_id;
        $offer_id = $request->offer_id;
        $offer_no = $request->offer_no;
        $data = [];
        if (isset($checked_offer_no)) {
            $data[] = DB::table('student_course_registeration')->whereIn('offer_no', $checked_offer_no)->whereIn('offer_no', $offer_no)->whereIn('offer_id', $offer_id)->whereIn('course_id', $course_id)->where('student_id', $std_id)->delete();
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
}

<?php

namespace App\Http\Controllers\StudentCenter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Students\StudentEnrollment;
use Session;
use Auth;
use View;
use App\Traits\SearchStudentSessionData;
use Elibyy\TCPDF\Facades\TCPDF as PDF;

use Carbon\Carbon;

class StudentExamController extends Controller
{
    use SearchStudentSessionData;


    public function manual_exam_entry()
    {

        $data = "";
        $semester = "";
        $student_id = "";
        return view('student_center.exams.manual_exam_entry', compact('data', 'student_id', 'semester'));
    }
    public function manualExamList(Request $request)
    {
        // $student_id = $request->input('searchstudents');
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;

        //        dd($student_id);
        $marksheet = DB::select("
    SELECT
        a.semester_id,
        (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS Semester,
        a.course_id,
        (SELECT course_code FROM courses WHERE course_id = a.course_id) AS course_Code,
        (SELECT course_title FROM courses WHERE course_id = a.course_id) AS course_title,
        (SELECT credit_hrs FROM courses WHERE course_id = a.course_id) AS credit_hrs,
        a.obtained_marks,
        a.total_marks,
        a.grade,
        a.gpa,
        a.gpa * CAST((SELECT credit_hrs FROM courses WHERE course_id = a.course_id) AS DECIMAL(5,2)) AS Grade_Point,
        CASE
            WHEN a.grade <> 'E' THEN 'Edit'
            ELSE NULL
        END AS Edit,
        (SELECT COUNT(*) FROM students_exams se WHERE se.course_id = a.course_id AND se.student_id = a.student_id) AS Occurrence
    FROM students_pass_and_fail_exams a
    WHERE a.student_id = ?
    ORDER BY a.semester_id, UPPER((SELECT course_title FROM courses WHERE course_id = a.course_id))
", [$student_id]);


        $marksheet = fetchLowercaseResults($marksheet);

        //        dd($marksheet);
        $data = "";
        $search_message = true;
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        if (isset($SubmitBtn)) {
            // dd($request);
            $search_message = false;
            $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')

                ->where('student_id', $student_id)
                ->first();

            $data = fetchLowercaseResults($data);
        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        //        dd($data);
        $semester = DB::select("select
distinct semester_id,
 (select semester_name from semesters where semester_id=a.semester_id) as Semester
from students_pass_and_fail_exams a
where a.student_id='" . $student_id . "'
and offer_type not in (select offer_type from temporary_not_showing_result
                     where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "')
                    )
order by semester_id");
        $semester = fetchLowercaseResults($semester);

        return view('student_center.exams.manual_exam_entry', compact('data', 'student_id', 'marksheet', 'semester'));
    }
    public function editManualExam(Request $request)
    {
        //    dd($request);
        //        dd($request->c_id);
        $student_id = $request->student_id;
        //        dd($student_id);
        $marksheet = "";
        $edit_exam = DB::select("
    SELECT
        a.STUDENT_ID,
        a.OFFER_NO,
        a.OFFER_NO AS offer_no_Display,
        a.CLASS_CODE_ID,
        a.EXAM_DATE,
        a.ENTRY_DATE,
        a.ENTRY_DATE AS ENTRY_DATE_DISPLAY,
        a.OFFER_TYPE,
        a.SEMESTER_ID,
        a.COURSE_ID,
        a.EMP_ID,
        a.ENTRY_USER,
        (SELECT course_title FROM courses WHERE course_id = a.course_id) AS Course,
        (SELECT credit_hrs FROM courses WHERE course_id = a.course_id) AS CrHrs,
        (SELECT emp_name FROM employees WHERE emp_id = a.emp_id) AS emp_name,
        (SELECT emp_name FROM employees WHERE emp_id = a.entry_user) AS Entry_User_Display,
        a.written_test,
        a.written_test_obt,
        CASE
            WHEN a.update_date IS NULL THEN 'black'
            ELSE 'red'
        END AS the_color
    FROM STUDENTS_EXAMS a
    WHERE a.student_id = ?
      AND (DATE(a.entry_date) = CURDATE() OR a.course_id = ?)
    ORDER BY a.EXAM_DATE DESC
", [$request->student_id, $request->c_id]);
        $edit_exam = fetchLowercaseResults($edit_exam);
        if (empty($edit_exam) || count($edit_exam) === 0) {
            return redirect()->back()->with('errors', 'No record found to edit.');
        }
        //        $data="";
        //        $search_message=true;
        //        if (isset($request->submitbtn)) {
        //            // dd($request);
        //            $search_message=false;
        //            $student_id=$request->searchstudents;
        //            $data=StudentEnrollment::where('student_id',$student_id)->first();
        //        }
        //        if ($data != "") {
        //            $show_all_view=true;
        //        }
        //        else{
        //            $show_all_view=false;
        //        }

        $data = DB::table('students_enrollment')

            ->where('student_id', $student_id)
            ->first();
        $data = fetchLowercaseResults($data);

        //        dd($data);
        //        dd($edit_exam);

        //        Session::put('student_id', $request->student_id);
        $semester = DB::select("select
distinct semester_id,
 (select semester_name from semesters where semester_id=a.semester_id) as Semester
from students_pass_and_fail_exams a
where a.student_id='" . $student_id . "'
and offer_type not in (select offer_type from temporary_not_showing_result
                     where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "')
                    )
order by semester_id");
        $semester = fetchLowercaseResults($semester);

        //        dd($edit_exam);
        $emp_id = DB::select("select emp_name from employees where emp_id='" . $edit_exam[0]->entry_user . "'");
        $emp_id = fetchLowercaseResults($emp_id);

        //        dd($emp_id[0]->emp_name);
        $emp_name = $emp_id[0]->emp_name;
        $semster_id = DB::select("select semester_name from semesters where semester_id='" . $edit_exam[0]->semester_id . "'");
        $semster_id = fetchLowercaseResults($semster_id);

        //        dd($semster_id[0]->semester_name);
        return view('student_center.exams.edit_manual_exam', compact(
            'data',
            'student_id',
            'marksheet',
            'semester',
            'edit_exam',
            'emp_id',
            'emp_name',
            'semster_id'
        ));
    }
    //         public function updateManualExams(Request $request)
    //     {
    //         //dd($request->obtain_marks);
    //         $emp_name = $request->session()->get('userinfo');
    //         //dd($emp_name->emp_id);
    //         $std_id = $request->student_id;
    //         $obt_m = $request->obtain_marks;
    //         $obt_mm = intval($obt_m);
    //         $t_m = $request->total_marks;
    //         $t_mm = intval($t_m);
    //         $of_n = $request->offer_no;
    //         $offer = intval($of_n);
    //         $s_id = $request->semester_id;
    //         //        dd($s_id);
    //         $sem_id = intval($s_id);
    //         //           dd($sem_id);
    //                $int_value = str_replace("'", "", $std_id);
    //                dd($int_value);

    //                    $updt= DB::update("UPDATE students_exams
    //         SET written_test = '".$t_mm."', written_test_obt = '".$obt_mm."', update_user = '".$emp_name->emp_id."'_
    //         WHERE student_id = '".$std_id."' AND offer_no = '".$offer."'");

    //                       DB::table('students_exams')
    //                    ->where('student_id', '=', $std_id)
    //                    ->where('offer_no', '=', $offer)
    //                    ->where('semester_id','=', $sem_id)
    //                    ->update(['written_test'=>$t_mm
    //                        ,'written_test_obt'=>$obt_mm
    //                        ,'update_user'=>$emp_name->emp_id
    //                        ]);
    //         $updt = DB::update(DB::raw("
    //     UPDATE students_exams
    //     SET written_test = '" . $t_mm . "', written_test_obt = '" . $obt_mm . "', update_user = '" . $emp_name->emp_id . "'
    //     WHERE student_id =  '" . $std_id . "' AND offer_no = '" . $offer . "'
    // "));

    //             //        dd($updt);
    //         return redirect()->back()->with('success', 'Updated Successfully');
    //     }

    public function updateManualExams(Request $request)
    {
        try {
            // -------------------------
            // 1. VALIDATION
            // -------------------------
            $request->validate([
                'student_id'    => 'required|integer',
                'offer_no'      => 'required|integer',
                'semester_id'   => 'required',
                'obtain_marks'  => 'required|numeric|min:0',
                'total_marks'   => 'required|numeric|min:0|gte:obtain_marks',
            ]);

            // -------------------------
            // 2. CLEAN INPUTS
            // -------------------------
            $studentId   = (int) $request->student_id;
            $offerNo     = (int) $request->offer_no;
            $semesterId  = (int) $request->semester_id;
            $obtMarks    = (float) $request->obtain_marks;
            $totalMarks  = (float) $request->total_marks;

            $emp = $request->session()->get('userinfo');

            if (!$emp) {
                return redirect()->back()->with('error', 'Session expired. Please login again.');
            }

            if ($obtMarks > $request->totalMarks) {
                return redirect()->back()->with('error', 'Obtain marks cannot be greater than total marks!');
            }
            // -------------------------
            // 3. UPDATE QUERY
            // -------------------------
            $affected = DB::table('students_exams')
                ->where('student_id', $studentId)
                ->where('offer_no', $offerNo)
                ->where('semester_id', $semesterId)
                ->update([
                    'written_test'      => $totalMarks,
                    'written_test_obt'  => $obtMarks,
                    'update_user'       => $emp->emp_id,
                    'updated_at'        => now()
                ]);

            // If record not found:
            if ($affected === 0) {
                return redirect()->back()->with('error', 'No matching exam record found to update.');
            }

            // -------------------------
            // 4. SUCCESS RESPONSE
            // -------------------------
            return redirect()->back()->with('success', 'Exam entry updated successfully.');
        } catch (\Exception $e) {
            // -------------------------
            // 5. ERROR HANDLING
            // -------------------------
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function addManualExam(Request $request)
    {
        //$std_id=$request->session()->get('student_id');
        //dd($request);
        $data = DB::table('students_enrollment')
            ->where('student_id', $request->student_id)
            ->first();
        $data = fetchLowercaseResults($data);

        //dd($data);
        $student_id = $request->student_id;
        //        dd($student_id);
        $emp_name = $request->session()->get('userinfo');
        //        dd($emp_name->emp_name);
        $emp_id = $emp_name->emp_name;
        $semester = DB::select("select semester_name,semester_id
        from semesters
        where semester_id<>-1
        and semester_id in (select semester_id from program_Semesters
                              where program_id=(select program_id from students_enrollment_report where student_id='" . $student_id . "')
                             )
        order by semester_id
        ");

        $semester = fetchLowercaseResults($semester);

        $course_title = DB::select("select course_title,course_id from courses
where course_id in (select course_id from class_code_Semester_courses where class_Code_id=(select class_code_id from students_enrollment where student_id='" . $student_id . "'))
order by course_title");
        $course_title = fetchLowercaseResults($course_title);

        return view('student_center.exams.add_new_manual_exam', compact(
            'data',
            'student_id',
            'emp_id',
            'semester',
            'course_title'
        ));
    }

    public function storeManualExam(Request $request)
    {
        // Validate incoming request
        $request->validate([
            'student_id' => 'required', // Ensure student exists
        ]);

        try {
            // Start transaction
            DB::beginTransaction();

            // Fetch class code for the student
            $courseCodeResult = DB::select(
                "SELECT class_code_id AS v_class_code_id
             FROM students_enrollment
             WHERE student_id = ?",
                [$request->student_id]
            );

            $courseCodeResult = fetchLowercaseResults($courseCodeResult);


            // If no class code found, throw error
            if (empty($courseCodeResult)) {
                return redirect()->back()->with('error', 'Class code not found for the selected student.');
            }

            $courseCode = fetchLowercaseResults($courseCodeResult);

            // Get employee info from session
            $emp_name = $request->session()->get('userinfo');
            if (!$emp_name) {
                return redirect()->back()->with('error', 'Employee information not found in session.');
            }

            $todayDate = date('Y-m-d'); // Use standard date format for DB

            // Insert exam entry
            DB::table('students_exams')->insert([
                'student_id'    => $request->student_id,
                'class_code_id' => $courseCode[0]->v_class_code_id,
                'exam_date'     => $todayDate,
                'entry_user'    => $emp_name->emp_id,
                'entry_date'    => $todayDate,
            ]);

            // Commit transaction
            DB::commit();

            return redirect()->back()->with('success', 'Exam added successfully.');
        } catch (\Exception $e) {
            // Rollback on error
            DB::rollBack();

            // Log the error for debugging
            \Log::error('Error adding manual exam: ' . $e->getMessage(), [
                'student_id' => $request->student_id,
                'session_user' => $request->session()->get('userinfo'),
            ]);

            return redirect()->back()->with('error', 'An error occurred while adding the exam. Please try again.');
        }
    }

    public function deleteManualExam(Request $request)
    {
        dd($request);
        $std_id = $request->student_id;

        $limit = DB::delete(" delete from students_exams
        WHERE student_id =  '" . $std_id . "' AND offer_no = '" . $offer . "'");
    }
    public function l_grade_exam_entry()
    {
        return view('student_center.exams.l_grade_exam_entry');
    }

    public function additionalGrdeView()
    {
        $additional_grade = [];
        $data = "";
        $semester = "";
        $student_id = "";
        return view('student_center.exams.additional_grade_view', compact('additional_grade', 'student_id', 'semester', 'data'));
    }
    public function additionalGradeList(Request $request)
    {
        //        dd($request);
        //        $student_id=$request->input('searchstudents');
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;

        // $exams_list = DB::select("select
        // semester_id,
        //  (select semester_name from semesters where semester_id=a.semester_id) as Semester,
        // course_id,
        // (select course_code from courses where course_id=a.course_id) course_Code,
        // (select initcap(course_title) from courses where course_id=a.course_id) course_title,
        // (select to_number(credit_hrs) from courses where course_id=a.course_id) credit_hrs,
        // obtained_marks,
        // total_marks,
        // grade,
        // gpa,
        // gpa*(select to_number(credit_hrs) from courses where course_id=a.course_id) Grade_Point,
        // case
        //   when grade<>'E' then
        //        'Edit'
        //   else
        //        null
        // end Edit,
        // (select count(*) from students_exams where course_id=a.course_id and student_id=a.student_id) as Occurrence
        // from students_pass_and_fail_exams a
        // where student_id='" . $student_id . "'
        // order by semester_id,upper(course_title)");

        $exams_list = DB::select("
    SELECT
        a.semester_id,

        /* Semester Name */
        (SELECT semester_name
         FROM semesters
         WHERE semester_id = a.semester_id) AS Semester,

        a.course_id,

        /* Course Code */
        (SELECT course_code
         FROM courses
         WHERE course_id = a.course_id) AS course_Code,

        /* Course Title capitalized */
        (SELECT CONCAT(UPPER(SUBSTRING(course_title,1,1)), LOWER(SUBSTRING(course_title,2)))
         FROM courses
         WHERE course_id = a.course_id) AS course_title,

        /* Credit Hours as number */
        (SELECT CAST(credit_hrs AS DECIMAL(10,2))
         FROM courses
         WHERE course_id = a.course_id) AS credit_hrs,

        a.obtained_marks,
        a.total_marks,
        a.grade,
        a.gpa,

        /* Grade Point */
        a.gpa * (SELECT CAST(credit_hrs AS DECIMAL(10,2))
                 FROM courses
                 WHERE course_id = a.course_id) AS Grade_Point,

        CASE
            WHEN a.grade <> 'E' THEN 'Edit'
            ELSE NULL
        END AS Edit,

        /* Occurrence count */
        (SELECT COUNT(*)
         FROM students_exams
         WHERE course_id = a.course_id
           AND student_id = a.student_id) AS Occurrence

    FROM students_pass_and_fail_exams a
    WHERE a.student_id = ?
    ORDER BY a.semester_id, UPPER(course_title)
", [$student_id]);



        $exams_list = fetchLowercaseResults($exams_list);

        //        dd($exams_list);
        $semester = DB::select("select
distinct semester_id,
 (select semester_name from semesters where semester_id=a.semester_id) as Semester
from students_pass_and_fail_exams a
where a.student_id='" . $student_id . "'
and offer_type not in (select offer_type from temporary_not_showing_result
                     where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "')
                    )
order by semester_id");
        $semester = fetchLowercaseResults($semester);

        //        dd($semester);
        $data = "";
        $search_message = true;
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        if (isset($SubmitBtn)) {
            // dd($request);
            $search_message = false;
            $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')

                ->where('student_id', $student_id)
                ->first();
            $data = fetchLowercaseResults($data);
        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        //        dd($exams_list);
        //         $additional_grade = DB::select("select
        // semester_id,
        //  (select semester_name from semesters where semester_id=a.semester_id) as Semester,
        // course_id,
        // (select course_code from courses where course_id=a.course_id) course_Code,
        // (select initcap(course_title) from courses where course_id=a.course_id) course_title,
        // (select to_number(credit_hrs) from courses where course_id=a.course_id) credit_hrs,
        // written_test_obt as obtained_marks,
        // written_test as total_marks,
        // 'Edit' Edit
        // from students_exams a
        // where student_id='" . $student_id . "'
        // and other_grade='A'
        // order by semester_id,upper(course_title)");

        $additional_grade = DB::select("
    SELECT
        a.semester_id,

        /* Semester Name */
        (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS Semester,

        a.course_id,

        /* Course Code */
        (SELECT course_code FROM courses WHERE course_id = a.course_id) AS course_Code,

        /* Course Title capitalized */
        (SELECT CONCAT(UPPER(SUBSTRING(course_title,1,1)), LOWER(SUBSTRING(course_title,2)))
         FROM courses
         WHERE course_id = a.course_id) AS course_title,

        /* Credit Hours as number */
        (SELECT CAST(credit_hrs AS DECIMAL(10,2)) FROM courses WHERE course_id = a.course_id) AS credit_hrs,

        a.written_test_obt AS obtained_marks,
        a.written_test AS total_marks,
        'Edit' AS Edit

    FROM students_exams a
    WHERE a.student_id = ?
      AND a.other_grade = 'A'
    ORDER BY a.semester_id, UPPER(course_title)
", [$student_id]);


        $additional_grade = fetchLowercaseResults($additional_grade);

        //        dd($additional_grade);
        return view('student_center.exams.additional_grade_view', compact('student_id', 'semester', 'data', 'exams_list', 'additional_grade'));
    }
    public function editAdditionalGrade(Request $request)
    {
        //        dd($request);
        $student_id = $request->student_id;
        //        dd($student_id);
        // $edit_exam = DB::select("select STUDENT_ID,OFFER_NO,offer_no as offer_no_Display,CLASS_CODE_ID,EXAM_DATE,
        // ENTRY_DATE,ENTRY_DATE AS ENTRY_DATE_DISPLAY,OFFER_TYPE,SEMESTER_ID,COURSE_ID,
        // EMP_ID,ENTRY_USER,OTHER_GRADE,
        // (select course_title from courses where course_id=a.course_id) as Course,
        // (select semester_name from semesters where semester_id=a.semester_id) as semester,
        // (select credit_hrs from courses where course_id=a.course_id) as CrHrs,
        // (select emp_name from employees where emp_id=a.emp_id) emp_name,
        // (select emp_name from employees where emp_id=a.entry_user) Entry_User_Display,
        // written_test,written_test_obt,
        // case when update_date is null then 'black'
        //      when update_Date is not null then 'red'
        // end the_color
        // from STUDENTS_EXAMS a
        // where student_id='" . $request->student_id . "'
        // and course_id='" . $request->c_id . "'
        // --and (other_grade is null or other_grade='X')
        // order by EXAM_date desc");

        $edit_exam = DB::select("
    SELECT
        a.STUDENT_ID,
        a.OFFER_NO,
        a.OFFER_NO AS offer_no_Display,
        a.CLASS_CODE_ID,
        a.EXAM_DATE,
        a.ENTRY_DATE,
        a.ENTRY_DATE AS ENTRY_DATE_DISPLAY,
        a.OFFER_TYPE,
        a.SEMESTER_ID,
        a.COURSE_ID,
        a.EMP_ID,
        a.ENTRY_USER,
        a.OTHER_GRADE,
        c.course_title AS Course,
        s.semester_name AS semester,
        c.credit_hrs AS CrHrs,
        e.emp_name AS emp_name,
        eu.emp_name AS Entry_User_Display,
        a.written_test,
        a.written_test_obt,
        CASE
            WHEN a.update_date IS NULL THEN 'black'
            ELSE 'red'
        END AS the_color
    FROM STUDENTS_EXAMS a
    LEFT JOIN courses c ON c.course_id = a.course_id
    LEFT JOIN semesters s ON s.semester_id = a.semester_id
    LEFT JOIN employees e ON e.emp_id = a.emp_id
    LEFT JOIN employees eu ON eu.emp_id = a.entry_user
    WHERE a.student_id = ?
      AND a.course_id = ?
    ORDER BY a.EXAM_DATE DESC
", [$request->student_id, $request->c_id]);


        $edit_exam = fetchLowercaseResults($edit_exam);


        if (empty($edit_exam) || count($edit_exam) === 0) {
            return redirect()->back()->with('errors', 'No record found to edit.');
        }
        $data = DB::table('students_enrollment')

            ->where('student_id', $student_id)
            ->first();

        $data = fetchLowercaseResults($data);

        // $semester = DB::select("                    select
        //             (select semester_name from semesters where semester_id=a.semester_id) as Semester,
        //             rtrim (xmlagg (xmlelement (e, b.PREREQUISITE_COURSE_ID||',')).extract ('//text()'), ',') PreReq
        //             from class_code_semester_courses a,COURSE_PREREQUISITE b
        //             where a.course_id=b.course_id(+)
        //             and a.class_code_id=(select class_code_id from students_enrollment where student_id='" . $student_id . "')
        //             group by a.semester_id");

        $semester = DB::select("
    SELECT
        s.semester_name AS Semester,
        GROUP_CONCAT(cp.PREREQUISITE_COURSE_ID ORDER BY cp.PREREQUISITE_COURSE_ID SEPARATOR ',') AS PreReq
    FROM class_code_semester_courses a
    LEFT JOIN COURSE_PREREQUISITE cp ON a.course_id = cp.course_id
    JOIN students_enrollment se ON se.class_code_id = a.class_code_id
    JOIN semesters s ON s.semester_id = a.semester_id
    WHERE se.student_id = ?
    GROUP BY a.semester_id, s.semester_name
", [$student_id]);


        $data = fetchLowercaseResults($data);

        $semster_id = DB::select("select semester_name from semesters where semester_id='" . $edit_exam[0]->semester_id . "'");
        $semster_id = fetchLowercaseResults($semster_id);

        $emp_id = DB::select("select emp_name from employees where emp_id='" . $edit_exam[0]->entry_user . "'");
        $emp_id = fetchLowercaseResults($emp_id);

        //        dd($emp_id[0]->emp_name);
        $emp_name = $emp_id[0]->emp_name ?? null;
        return view('student_center.exams.edit_additional_grade', compact('student_id', 'semester', 'data', 'edit_exam', 'semster_id', 'emp_name'));
    }
    public function updateAdditionalGrade(Request $request)
    {
        $request->validate([
            'student_id'   => 'required',
            'offer_no'     => 'required',
            'other_exams'  => 'required', // adjust max length as per your DB
        ]);

        $emp = $request->session()->get('userinfo');
        $empId = $emp->emp_id ?? null;
        $studentId = $request->student_id;
        $offerNo = intval($request->offer_no);
        $otherGrade = $request->other_exams;
        $todayDate = date('Y-m-d'); // Use standard Y-m-d format for DB

        // Check if empId exists
        if (!$empId) {
            return redirect()->back()->with('errors', 'User session expired. Please login again.');
        }

        try {
            DB::beginTransaction();

            $updated = DB::table('students_exams')
                ->where('student_id', $studentId)
                ->where('offer_no', $offerNo)
                ->update([
                    'other_grade' => $otherGrade,
                    'update_user' => $empId,
                    'exam_date'   => $todayDate,
                ]);

            DB::commit();

            if ($updated) {
                return redirect()->back()->with('success', 'Updated Successfully.');
            } else {
                return redirect()->back()->with('errors', 'No record found to update.');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('errors', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function egradeExamEntry()
    {
        $data = "";
        $egrade_list = [];
        $course_title_list = [];
        $semester = "";
        $student_id = "";
        return view('student_center.exams.e_grde_exam_entry', compact('student_id', 'course_title_list', 'semester', 'data', 'egrade_list'));
    }
    public function egradeExamList(Request $request)
    {
        //        dd($request);
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
        //        dd($student_id);
        $data = "";
        $course_title_list = [];
        $search_message = true;
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        if (isset($SubmitBtn)) {
            // dd($request);
            $search_message = false;
            $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                ->where('student_id', $student_id)
                ->first();
            $data = fetchLowercaseResults($data);

            $course_title_list = DB::select("select course_title,course_id from courses
                where course_id in (select course_id from class_code_Semester_courses where class_Code_id=(select class_code_id from students_enrollment where student_id='" . $student_id . "'))
                order by course_title");
            $course_title_list = fetchLowercaseResults($course_title_list);
        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        //        dd($data);
        // $egrade_list = DB::table('students_exams as a')
        //     ->select(
        //         'semester_id',
        //         DB::raw("(select semester_name from semesters where semester_id=a.semester_id) as Semester"),
        //         'course_id',
        //         DB::raw("(select course_code from courses where course_id=a.course_id) course_Code"),
        //         DB::raw("(select initcap(course_title) from courses where course_id=a.course_id) course_title"),
        //         DB::raw("(select to_number(credit_hrs) from courses where course_id=a.course_id) credit_hrs"),
        //         'obtained_marks',
        //         'total_marks',
        //         'grade',
        //         'gpa',
        //         DB::raw("gpa*(select to_number(credit_hrs) from courses where course_id=a.course_id) as Grade_Point"),
        //         DB::raw("case when grade='E' then 'Edit' else null end as Edit"),
        //         DB::raw("(select count(*) from students_exams where course_id=a.course_id and student_id=a.student_id) as Occurrence")
        //     )
        //     ->where('student_id', '=', $student_id)
        //     ->where('grade', '=', 'E')
        //     ->orderBy('semester_id')
        //     ->orderBy(DB::raw('upper(course_title)'))
        //     ->get();

        // $egrade_list = DB::select(
        //     "SELECT
        //         STUDENT_ID,
        //         OFFER_NO,
        //         OFFER_NO AS offer_no_Display,
        //         CLASS_CODE_ID,
        //         EXAM_DATE,
        //         entry_date,
        //         ENTRY_DATE AS ENTRY_DATE_DISPLAY,
        //         OFFER_TYPE,
        //         SEMESTER_ID,
        //         COURSE_ID,
        //         EMP_ID,
        //         ENTRY_USER,
        //         OTHER_GRADE,
        //         (select course_title from courses where course_id=a.course_id) as course,
        //         (SELECT emp_name FROM employees WHERE emp_id = a.emp_id) AS emp_name,
        //         (SELECT emp_name FROM employees WHERE emp_id = a.entry_user) AS entry_user_display,
        //         written_test,
        //         written_test_obt,
        //         CASE
        //             WHEN update_date IS NULL THEN 'black'
        //             WHEN update_Date IS NOT NULL THEN 'red'
        //         END AS the_color
        //     FROM STUDENTS_EXAMS a
        //     WHERE student_id = :student_id
        //     AND other_grade = 'E'
        //     ORDER BY EXAM_DATE DESC",
        //     [
        //         'student_id' => $student_id
        //         // 'course_id' => $P8915_v_course_id
        //     ]
        // );

        $egrade_list = DB::select(
            "SELECT
        a.STUDENT_ID,
        a.OFFER_NO,
        a.OFFER_NO AS offer_no_display,
        a.CLASS_CODE_ID,
        a.EXAM_DATE,
        a.entry_date,
        a.ENTRY_DATE AS entry_date_display,
        a.OFFER_TYPE,
        a.SEMESTER_ID,
        a.COURSE_ID,
        a.EMP_ID,
        a.ENTRY_USER,
        a.OTHER_GRADE,
        (SELECT course_title FROM courses WHERE course_id = a.course_id LIMIT 1) AS course,
        (SELECT emp_name FROM employees WHERE emp_id = a.emp_id LIMIT 1) AS emp_name,
        (SELECT emp_name FROM employees WHERE emp_id = a.entry_user LIMIT 1) AS entry_user_display,
        a.written_test,
        a.written_test_obt,
        CASE
            WHEN a.update_date IS NULL THEN 'black'
            ELSE 'red'
        END AS the_color
    FROM students_exams a
    WHERE a.student_id = :student_id
      AND a.other_grade = 'E'
    ORDER BY a.EXAM_DATE DESC",
            [
                'student_id' => $student_id
            ]
        );


        $egrade_list = fetchLowercaseResults($egrade_list);

        //    dd($egrade_list);

        //            DB::select("select
        //        semester_id,
        //         (select semester_name from semesters where semester_id=a.semester_id) as Semester,
        //        course_id,
        //        (select course_code from courses where course_id=a.course_id) course_Code,
        //        (select initcap(course_title) from courses where course_id=a.course_id) course_title,
        //        (select to_number(credit_hrs) from courses where course_id=a.course_id) credit_hrs,
        //        obtained_marks,
        //        total_marks,
        //        grade,
        //        gpa,
        //        gpa*(select to_number(credit_hrs) from courses where course_id=a.course_id) Grade_Point,
        //        case
        //          when grade='E' then
        //               'Edit'
        //          else
        //               null
        //        end Edit,
        //        (select count(*) from students_exams where course_id=a.course_id and student_id=a.student_id) as Occurrence
        //        from students_pass_and_fail_exams a
        //        where student_id='3080-2022'
        //        and grade='E'
        //        order by semester_id,upper(course_title)");
        $semester = DB::select("select
        distinct semester_id,
         (select semester_name from semesters where semester_id=a.semester_id) as Semester
        from students_pass_and_fail_exams a
        where a.student_id='" . $student_id . "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "')
                            )
        order by semester_id");
        $semester = fetchLowercaseResults($semester);


        return view('student_center.exams.e_grde_exam_entry', compact('course_title_list', 'student_id', 'semester', 'data', 'egrade_list'));
    }
    public function editEgradeExam(Request $request)
    {
        //        dd($request->c_id);
        $edit_exam = DB::select("select STUDENT_ID,OFFER_NO,offer_no as offer_no_Display,CLASS_CODE_ID,to_char(EXAM_DATE,'DD-FMMonth-YYYY') as examm_date,
            to_char(ENTRY_DATE,'DD-FMMonth-YYYY') as entr_day,OFFER_TYPE,SEMESTER_ID,COURSE_ID,EMP_ID,ENTRY_USER,OTHER_GRADE,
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
                and other_grade='E'
                and (entry_date=to_date(sysdate) or course_id='" . $request->c_id . "')
        order by EXAM_date desc");
        //        dd($edit_exam);
        //        dd($edit_exam[0]->entry_user);
        //        $date = Carbon::createFromFormat('m/d/Y', $edit_exam[0]->entry_date)->format('Y');
        //        dd($date);
        if (empty($edit_exam) || count($edit_exam) === 0) {
            return redirect()->back()->with('errors', 'No record found to edit.');
        }
        Session::put($request->student_id, 'std_id');

        $data = StudentEnrollment::where('student_id', $request->student_id)->first();
        //        dd($data);
        $semester = DB::select("select
        distinct semester_id,
         (select semester_name from semesters where semester_id=a.semester_id) as Semester
        from students_pass_and_fail_exams a
        where a.student_id='" . $request->student_id . "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $request->student_id . "')
                            )
        order by semester_id");
        //        dd($edit_exam);
        //        dd($semester);
        $emp_id = DB::select("select emp_name from employees where emp_id='" . $edit_exam[0]->entry_user . "'");
        //        dd($emp_id[0]->emp_name);
        $emp_name = $emp_id[0]->emp_name;
        //        dd($emp_name);
        $student_id = $request->student_id;
        $course_title = DB::select("select course_title,course_id from courses
        where course_id in (select course_id from class_code_Semester_courses where class_Code_id=(select class_code_id from students_enrollment where student_id='" . $request->student_id . "'))
        order by course_title");
        return view('student_center.exams.edit_e_grde_exam_entry', compact('student_id', 'semester', 'data', 'edit_exam', 'emp_name', 'course_title'));
    }


    public function updateEGradeExam(Request $request)
    {
        // dd($request);
        $emp_name = $request->session()->get('userinfo');
        $value_of_emp_id = $emp_name->emp_id;

        $testss = DB::table('students_exams')
            ->where('student_id', $request->student_id)
            ->where('course_id', $request->course_id)
            ->update([
                'course_id' => $request->course_id,
                'update_user' => $value_of_emp_id,
                'exam_date' => $request->exam_date
            ]);

        return redirect('/studentcenter/studentexam/e-grade-exam-entry-list?searchstudents=' . $request->student_id . '&submitbtn=submitbtn')->with('success', 'Updated Successfully');
    }

    public function createEGradeEntry(Request $request)
    {
        //        dd($request);
        //        $std_id=$request->session()->get('student_id');
        $std = $request->session()->get('std_id');
        //        dd($std);
        $data = StudentEnrollment::where('student_id', $request->student_id)->first();
        //dd($data);
        $student_id = $request->student_id;
        //        dd($student_id);
        $emp_name = $request->session()->get('userinfo');
        //        dd($emp_name->emp_name);
        $emp_id = $emp_name->emp_name;
        //        $semester = DB::select("select
        //        distinct semester_id,
        //          semester_name from semesters where semester_id=a.semester_id) as Semester
        //        from students_pass_and_fail_exams a
        //        where a.student_id='".$request->student_id."'
        //        and offer_type not in (select offer_type from temporary_not_showing_result
        //                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='".$request->student_id."')
        //                            )
        //        order by semester_id");
        //        $semester=DB::select("select distinct semester_id,semester_name from semesters");
        $course_title_list = DB::select("select course_title,course_id from courses
where course_id in (select course_id from class_code_Semester_courses where class_Code_id=(select class_code_id from students_enrollment where student_id='" . $request->student_id . "'))
order by course_title");
        //        $course_title=DB::select("select course_title,course_id from courses");
        //        dd($course_title);
        dd($course_title_list);
        return view('student_center.exams.add_egrade_entry', compact(
            'data',
            'student_id',
            'emp_id',
            'course_title_list'
        ));
    }

    //Commit Funcction B/C of Conditions

    // public function storeEgradeExamEntry(Request $request)
    // {

    //     $request->validate([
    //         'student_id' => 'required',
    //         'course_title' => 'required|array',
    //         'exam_date' => 'required|array',
    //     ]);

    //     $emp_name = auth()->user()->emp_id;
    //     $today_date = date('Y-m-d');

    //     foreach ($request->course_title as $key => $course_id) {

    //         if (!empty($course_id)) {
    //             $semester = DB::selectOne("
    //                 SELECT DISTINCT semester_id
    //                 FROM students_pass_and_fail_exams
    //                 WHERE student_id = ?
    //                 AND offer_type NOT IN (
    //                     SELECT offer_type
    //                     FROM temporary_not_showing_result
    //                     WHERE (project_id, faculty_id) IN (
    //                         SELECT project_id, faculty_id
    //                         FROM students_Enrollment_report
    //                         WHERE student_id = ?
    //                     )
    //                 )
    //                 ORDER BY semester_id
    //                 FETCH FIRST 1 ROWS ONLY
    //             ", [$request->student_id, $request->student_id]);

    //             $semester_id = $semester->semester_id ?? null;

    //             $offer_no = DB::selectOne("
    //                 SELECT offer_no, class_code_id FROM student_course_registeration
    //                 WHERE course_id = ? AND student_id = ?
    //             ", [$course_id, $request->student_id]);

    //             if ($offer_no) {
    //                 // Check if the record exists
    //                 $existingRecord = DB::table('students_exams')
    //                     ->where('student_id', $request->student_id)
    //                     ->where('class_code_id', $offer_no->class_code_id)
    //                     ->where('course_id', $course_id)
    //                     ->first();

    //                 if ($existingRecord) {
    //                     // Update existing record
    //                     DB::table('students_exams')
    //                         ->where('student_id', $request->student_id)
    //                         ->where('class_code_id', $offer_no->class_code_id)
    //                         ->where('course_id', $course_id)
    //                         ->update([
    //                             'course_id' => $course_id,
    //                             'exam_date' => $request->exam_date[$key],
    //                             'entry_user' => $emp_name,
    //                             'entry_date' => $today_date,
    //                             'other_grade' => $request->other_grade[$key] ?? 'E',
    //                             'semester_id' => $semester_id,
    //                             'offer_no' => $offer_no->offer_no
    //                         ]);
    //                 } else {
    //                     // Insert new record if not exists
    //                     DB::table('students_exams')->insert([
    //                         'student_id' => $request->student_id,
    //                         'class_code_id' => $offer_no->class_code_id,
    //                         'exam_date' => $request->exam_date[$key],
    //                         'entry_user' => $emp_name,
    //                         'entry_date' => $today_date,
    //                         'other_grade' => $request->other_grade[$key] ?? 'E',
    //                         'course_id' => $course_id,
    //                         'semester_id' => $semester_id,
    //                         'offer_no' => $offer_no->offer_no
    //                     ]);
    //                 }
    //             }
    //         }


    //     }


    //     return redirect()->back()->with('success', 'E-Grade Exam Entry saved successfully.');
    // }


    //     public function storeEgradeExamEntry(Request $request)
    //     {
    //         $request->validate([
    //             'student_id' => 'required',
    //             'course_title' => 'required|array',
    //             'exam_date' => 'required|array',
    //         ]);

    //         $empId = auth()->user()->emp_id;
    //         $today = date('Y-m-d H:i');

    //         DB::beginTransaction();

    //         try {

    //             foreach ($request->course_title as $key => $courseId) {
    //                 if (empty($courseId)) {
    //                     DB::rollBack();
    //                     return redirect()->back()->with('errors', 'Please select a course.');
    //                 }


    //              $semester = DB::selectOne("
    //     SELECT semester_id
    //     FROM students_pass_and_fail_exams spf
    //     WHERE student_id = ?
    //       AND offer_type NOT IN (
    //           SELECT tnsr.offer_type
    //           FROM temporary_not_showing_result tnsr
    //           JOIN students_enrollment_report ser
    //             ON tnsr.project_id = ser.project_id
    //            AND tnsr.faculty_id = ser.faculty_id
    //           WHERE ser.student_id = ?
    //       )
    //     ORDER BY semester_id
    //     LIMIT 1
    // ", [$request->student_id, $request->student_id]);

    // $semester = fetchLowercaseResults($semester);
    // $semesterId = $semester->semester_id ?? null;

    // $classCode = DB::selectOne("
    //     SELECT class_code_id
    //     FROM students_enrollment_report
    //     WHERE student_id = ?
    // ", [$request->student_id]);

    // $classCode = fetchLowercaseResults($classCode);


    //                 if (!$classCode) {
    //                     DB::rollBack();
    //                     return redirect()->back()->with('errors', 'Class Code not found for the selected student.');
    //                 }

    //                 $existing = DB::table('students_exams')
    //                     ->where('student_id', $request->student_id)
    //                     ->where('class_code_id', $classCode->class_code_id)
    //                     ->where('course_id', $courseId)
    //                     ->first();

    //                 if ($existing) {
    //                     // Update existing record
    //                     DB::table('students_exams')
    //                         ->where('student_id', $request->student_id)
    //                         ->where('class_code_id', $classCode->class_code_id)
    //                         ->where('course_id', $courseId)
    //                         ->update([
    //                             'exam_date'   => $request->exam_date[$key],
    //                             'other_grade' => $request->other_grade[$key] ?? 'E',
    //                             'update_user' => $empId,
    //                             'update_date' => $today,
    //                             // 'semester_id' => $semesterId,
    //                             // 'offer_no'    => $offerNo->offer_no
    //                         ]);
    //                 } else {
    //                     // Insert new record
    //                     DB::table('students_exams')->insert([
    //                         'student_id'    => $request->student_id,
    //                         'class_code_id' => $classCode->class_code_id,
    //                         'course_id'     => $courseId,
    //                         'exam_date'     => $request->exam_date[$key],
    //                         'other_grade'   => $request->other_grade[$key] ?? 'E',
    //                         'entry_user'    => $empId,
    //                         'entry_date'    => $today,
    //                         // 'semester_id' => $semesterId,
    //                         // 'offer_no'    => $offerNo->offer_no
    //                     ]);
    //                 }
    //             }

    //             DB::commit();
    //             return redirect()->back()->with('success', 'E-Grade Exam Entry saved successfully.');

    //         } catch (\Exception $e) {
    //             DB::rollBack();
    //             return redirect()->back()->with('errors', 'An error occurred while saving entries. Please try again.');
    //         }
    //     }

    public function storeEgradeExamEntry(Request $request)
    {
        $request->validate([
            'student_id'   => 'required|string',
            'course_title' => 'required|array',
            'exam_date'    => 'required|array',
        ]);

        $empId = auth()->user()->emp_id;
        $today = now(); // Laravel helper for current datetime

        DB::beginTransaction();

        try {
            $studentId = $request->student_id;

            // Fetch Class Code
            $classCode = DB::table('students_enrollment_report')
                ->where('student_id', $studentId)
                ->select('class_code_id')
                ->first();
            $classCode = fetchLowercaseResults($classCode);


            if (!$classCode) {
                DB::rollBack();
                return redirect()->back()->with('errors', 'Class Code not found for the selected student.');
            }

            // Fetch Semester
            $semester = DB::selectOne("
            SELECT semester_id
            FROM students_pass_and_fail_exams spf
            WHERE student_id = ?
              AND offer_type NOT IN (
                  SELECT tnsr.offer_type
                  FROM temporary_not_showing_result tnsr
                  JOIN students_enrollment_report ser
                    ON tnsr.project_id = ser.project_id
                   AND tnsr.faculty_id = ser.faculty_id
                  WHERE ser.student_id = ?
              )
            ORDER BY semester_id
            LIMIT 1
        ", [$studentId, $studentId]);

            $semester = fetchLowercaseResults($semester);


            $semesterId = $semester->semester_id ?? null;

            foreach ($request->course_title as $key => $courseId) {

                if (empty($courseId)) {
                    DB::rollBack();
                    return redirect()->back()->with('errors', 'Please select a valid course.');
                }

                $examDate = $request->exam_date[$key] ?? null;
                $otherGrade = $request->other_grade[$key] ?? 'E';

                if (!$examDate) {
                    DB::rollBack();
                    return redirect()->back()->with('errors', "Exam date missing for course ID {$courseId}.");
                }

                // Check if record exists
                $existing = DB::table('students_exams')
                    ->where('student_id', $studentId)
                    ->where('class_code_id', $classCode->class_code_id)
                    ->where('course_id', $courseId)
                    ->first();

                if ($existing) {
                    // Update existing record
                    DB::table('students_exams')
                        ->where('student_id', $studentId)
                        ->where('class_code_id', $classCode->class_code_id)
                        ->where('course_id', $courseId)
                        ->update([
                            'exam_date'   => $examDate,
                            'other_grade' => $otherGrade,
                            'update_user' => $empId,
                            'update_date' => $today,
                            'semester_id' => $semesterId,
                        ]);
                } else {
                    // Insert new record
                    DB::table('students_exams')->insert([
                        'student_id'    => $studentId,
                        'class_code_id' => $classCode->class_code_id,
                        'course_id'     => $courseId,
                        'exam_date'     => $examDate,
                        'other_grade'   => $otherGrade,
                        'entry_user'    => $empId,
                        'entry_date'    => $today,
                        'semester_id'   => $semesterId,
                    ]);
                }
            }

            DB::commit();
            return redirect()->back()->with('success', 'E-Grade Exam Entry saved successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('E-Grade Exam Entry Error: ' . $e->getMessage(), [
                'student_id' => $request->student_id,
                'request'    => $request->all()
            ]);
            return redirect()->back()->with('errors', 'An error occurred while saving entries. Please try again.');
        }
    }


    // Delete Exam Entry
    public function destroyEgradeExamEntry(Request $request)
    {
        try {
            DB::table('students_exams')
                ->where('student_id', $request->student_id)
                ->where('course_id', $request->course_id)
                ->delete();

            return response()->json(['success' => 'Record deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to delete record.'], 500);
        }
    }




    //*******************I-Grade Exam Entry****************************************
    public function igradeExamView()
    {
        $data = "";
        $semester = "";
        $student_id = "";
        return view('student_center.exams.i_grade_exam_entry', compact('student_id', 'semester', 'data'));
    }
    public function igradeExamList(Request $request)
    {
        // $student_id = $request->input('search_student');
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
        $data = "";
        $search_message = true;
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        if (isset($SubmitBtn)) {
            // dd($request);
            $search_message = false;
            $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')

                ->where('student_id', $student_id)
                ->first();

            $data = fetchLowercaseResults($data);
        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        //         $igrade_list = DB::select(DB::raw("
        //     SELECT
        //         semester_id,
        //         (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS Semester,
        //         course_id,
        //         (SELECT course_code FROM courses WHERE course_id = a.course_id) AS course_Code,
        //         (SELECT INITCAP(course_title) FROM courses WHERE course_id = a.course_id) AS course_title,
        //         (SELECT TO_NUMBER(credit_hrs) FROM courses WHERE course_id = a.course_id) AS credit_hrs,
        //         obtained_marks,
        //         total_marks,
        //         grade,
        //         gpa,
        //         gpa * (SELECT TO_NUMBER(credit_hrs) FROM courses WHERE course_id = a.course_id) AS Grade_Point,
        //         CASE
        //             WHEN grade <> 'E' THEN 'Edit'
        //             ELSE NULL
        //         END AS Edit,
        //         (SELECT COUNT(*) FROM students_exams WHERE course_id = a.course_id AND student_id = a.student_id) AS Occurrence
        //     FROM students_pass_and_fail_exams a
        //     WHERE student_id = '" . $student_id . "'
        //     ORDER BY semester_id, UPPER(course_title)
        // "));

        $igrade_list = DB::select("
    SELECT
        a.semester_id,
        (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS Semester,

        a.course_id,
        (SELECT course_code FROM courses WHERE course_id = a.course_id) AS course_Code,

        -- INITCAP alternative for MySQL
        CONCAT(UCASE(LEFT((SELECT course_title FROM courses WHERE course_id = a.course_id), 1)),
               LCASE(SUBSTRING((SELECT course_title FROM courses WHERE course_id = a.course_id), 2))
        ) AS course_title,

        -- TO_NUMBER alternative (MySQL stores numeric as numeric automatically)
        (SELECT credit_hrs FROM courses WHERE course_id = a.course_id) AS credit_hrs,

        a.obtained_marks,
        a.total_marks,
        a.grade,
        a.gpa,

        -- GPA * credit hours
        a.gpa * (SELECT credit_hrs FROM courses WHERE course_id = a.course_id) AS Grade_Point,

        CASE
            WHEN a.grade <> 'E' THEN 'Edit'
            ELSE NULL
        END AS Edit,

        (SELECT COUNT(*)
         FROM students_exams
         WHERE course_id = a.course_id
         AND student_id = a.student_id
        ) AS Occurrence

    FROM students_pass_and_fail_exams a
    WHERE a.student_id = ?
    ORDER BY a.semester_id,
             (SELECT course_title FROM courses WHERE course_id = a.course_id) ASC
", [$student_id]);

        $igrade_list = fetchLowercaseResults($igrade_list);

        //        dd($igrade_list);

        //            DB::select("select
        //        semester_id,
        //         (select semester_name from semesters where semester_id=a.semester_id) as Semester,
        //        course_id,
        //        (select course_code from courses where course_id=a.course_id) course_Code,
        //        (select initcap(course_title) from courses where course_id=a.course_id) course_title,
        //        (select to_number(credit_hrs) from courses where course_id=a.course_id) credit_hrs,
        //        obtained_marks,
        //        total_marks,
        //        grade,
        //        gpa,
        //        gpa*(select to_number(credit_hrs) from courses where course_id=a.course_id) Grade_Point,
        //        case
        //          when grade='E' then
        //               'Edit'
        //          else
        //               null
        //        end Edit,
        //        (select count(*) from students_exams where course_id=a.course_id and student_id=a.student_id) as Occurrence
        //        from students_pass_and_fail_exams a
        //        where student_id='3080-2022'
        //        and grade='E'
        //        order by semester_id,upper(course_title)");
        $semester = DB::select("select
        distinct semester_id,
         (select semester_name from semesters where semester_id=a.semester_id) as Semester
        from students_pass_and_fail_exams a
        where a.student_id='" . $student_id . "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "')
                            )
        order by semester_id");

        $semester = fetchLowercaseResults($semester);

        //        dd($egrade_list);
        return view('student_center.exams.i_grade_exam_entry', compact('student_id', 'semester', 'data', 'igrade_list'));
    }
    public function editIGradeExamEntry(Request $request)
    {
        //    dd($request->all());
        // $edit_exam = DB::select("select

        //     STUDENT_ID,
        //     OFFER_NO,
        //     offer_no as offer_no_Display,
        //     CLASS_CODE_ID,
        //     EXAM_DATE,
        //     ENTRY_DATE,
        //     ENTRY_DATE AS ENTRY_DATE_DISPLAY,
        //     OFFER_TYPE,
        //     SEMESTER_ID,
        //     COURSE_ID,
        //     EMP_ID,
        //     ENTRY_USER,
        //     OTHER_GRADE,
        //     (select course_title from courses where course_id=a.course_id) as Course,
        //     (select semester_name from semesters where semester_id=a.semester_id) as semester,
        //     (select credit_hrs from courses where course_id=a.course_id) as CrHrs,
        //     (select emp_name from employees where emp_id=a.emp_id) emp_name,
        //     (select emp_name from employees where emp_id=a.entry_user) Entry_User_Display,
        //     written_test,
        //     written_test_obt,
        //     case when update_date is null then 'black'
        //          when update_Date is not null then 'red'
        //     end the_color
        //     from STUDENTS_EXAMS a
        //     where student_id='" . $request->student_id . "'
        //     and course_id='" . $request->c_id . "'
        //     --and (other_grade is null or other_grade='X')
        //     order by EXAM_date desc");

        $edit_exam = DB::select("
    SELECT
        a.STUDENT_ID,
        a.OFFER_NO,
        a.OFFER_NO AS offer_no_Display,
        a.CLASS_CODE_ID,
        a.EXAM_DATE,
        a.ENTRY_DATE,
        a.ENTRY_DATE AS ENTRY_DATE_DISPLAY,
        a.OFFER_TYPE,
        a.SEMESTER_ID,
        a.COURSE_ID,
        a.EMP_ID,
        a.ENTRY_USER,
        a.OTHER_GRADE,

        (SELECT course_title FROM courses WHERE course_id = a.course_id) AS Course,
        (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS semester,
        (SELECT credit_hrs FROM courses WHERE course_id = a.course_id) AS CrHrs,
        (SELECT emp_name FROM employees WHERE emp_id = a.emp_id) AS emp_name,
        (SELECT emp_name FROM employees WHERE emp_id = a.entry_user) AS Entry_User_Display,

        a.written_test,
        a.written_test_obt,

        CASE
            WHEN a.update_date IS NULL THEN 'black'
            WHEN a.update_date IS NOT NULL THEN 'red'
        END AS the_color

    FROM students_exams a
    WHERE a.student_id = ?
      AND a.course_id = ?
    ORDER BY a.EXAM_DATE DESC
", [
            $request->student_id,
            $request->c_id
        ]);

        $edit_exam = fetchLowercaseResults($edit_exam);
        if (empty($edit_exam) || count($edit_exam) === 0) {
            return redirect()->back()->with('errors', 'No record found to edit.');
        }

        $data = DB::table('students_enrollment')
            ->where('student_id', $request->student_id)
            ->first();
        $data = fetchLowercaseResults($data);

        $semester = DB::select("select
        distinct semester_id,
         (select semester_name from semesters where semester_id=a.semester_id) as Semester
        from students_pass_and_fail_exams a
        where a.student_id='" . $request->student_id . "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $request->student_id . "')
                            )
        order by semester_id");
        $semester = fetchLowercaseResults($semester);

        $empRecord = DB::select("
    SELECT emp_name
    FROM employees
    WHERE emp_id = ?
", [$edit_exam[0]->entry_user]);

        $empRecord = fetchLowercaseResults($empRecord);

        // If employee not found, set null or default
        $emp_name = $empRecord[0]->emp_name ?? null;

        $student_id = $request->student_id;
        $course_title = DB::select("select course_title,course_id from courses
        where course_id in (select course_id from class_code_Semester_courses where class_Code_id=(select class_code_id from students_enrollment where student_id='" . $request->student_id . "'))
        order by course_title");
        $course_title = fetchLowercaseResults($course_title);

        //        dd($edit_exam);
        $semster_id = DB::select("select semester_name from semesters where semester_id='" . $edit_exam[0]->semester_id . "'");
        $semster_id = fetchLowercaseResults($semster_id);


        return view('student_center.exams.edit_igrade_exam_entry', compact('student_id', 'semester', 'data', 'edit_exam', 'emp_name', 'course_title', 'emp_name', 'semster_id'));
    }
    public function updateIGradeExamEntry(Request $request)
    {
        // Validate incoming data
        $request->validate([
            'student_id'   => 'required',
            'course_id1'   => 'required',   // This is offer_no ??
            'other_exams'  => 'required',
        ]);

        try {
            DB::beginTransaction();

            // Logged-in user
            $empName = $request->session()->get('userinfo');
            $loggedEmpId = $empName->emp_id ?? null;

            // If not found
            if (!$loggedEmpId) {
                return redirect()->back()->with('error', 'User session expired.');
            }

            // Offer no (course_id1)
            $offerNo = intval($request->course_id1);

            // Student ID
            $studentId = $request->student_id;

            // Update Query
            $update = DB::table('students_exams')
                ->where('student_id', $studentId)
                ->where('course_id', $offerNo)
                ->update([
                    'update_user' => $loggedEmpId,
                    'other_grade' => $request->other_exams,
                    'update_date' => now(),
                ]);

            if (!$update) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Record not found or no changes made.');
            }

            DB::commit();

            return redirect()->back()->with('success', 'Updated Successfully');
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }
    public function xgradeExamView()
    {
        $data = "";
        $semester = "";
        $student_id = "";
        return view('student_center.exams.xgrade_cancel_exam', compact('student_id', 'semester', 'data'));
    }
    public function xgradeExamList(Request $request)
    {
        // $student_id = $request->input('searchstudents');
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
        $xgrade_list = DB::select("
    SELECT
        a.semester_id,

        /* Semester Name */
        (SELECT semester_name
         FROM semesters
         WHERE semester_id = a.semester_id) AS Semester,

        a.course_id,

        /* Course Code */
        (SELECT course_code
         FROM courses
         WHERE course_id = a.course_id) AS course_Code,

        /* Course Title (initcap in MySQL) */
        (SELECT CONCAT(UCASE(LEFT(course_title,1)), LCASE(SUBSTRING(course_title,2)))
         FROM courses
         WHERE course_id = a.course_id) AS course_title,

        /* credit_hrs numeric */
        (SELECT credit_hrs + 0
         FROM courses
         WHERE course_id = a.course_id) AS credit_hrs,

        obtained_marks,
        total_marks,
        grade,
        gpa,

        /* Grade Point */
        gpa * (
            SELECT credit_hrs + 0
            FROM courses
            WHERE course_id = a.course_id
        ) AS Grade_Point,

        /* Edit Column */
        CASE
            WHEN grade <> 'E' THEN 'Edit'
            ELSE NULL
        END AS Edit,

        /* Occurrence Count */
        (SELECT COUNT(*)
         FROM students_exams
         WHERE course_id = a.course_id
           AND student_id = a.student_id
        ) AS Occurrence

    FROM students_pass_and_fail_exams a
    WHERE a.student_id = ?
    ORDER BY a.semester_id, UPPER(course_title)
", [$student_id]);


        $xgrade_list = fetchLowercaseResults($xgrade_list);

        $data = "";
        $search_message = true;
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        if (isset($SubmitBtn)) {
            // dd($request);
            $search_message = false;
            $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')

                ->where('student_id', $student_id)
                ->first();
            $data = fetchLowercaseResults($data);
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
        where a.student_id='" . $student_id . "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "')
                            )
        order by semester_id");
        $semester = fetchLowercaseResults($semester);

        //        dd($egrade_list);
        return view('student_center.exams.xgrade_cancel_exam', compact('student_id', 'semester', 'data', 'xgrade_list'));
        //        dd($xgrade_list);
    }
    public function editXgradeCancelExam(Request $request)
    {
        //        dd($request);
        $student_id = $request->student_id;
        $course_id = $request->c_id;
        // $edit_exam = DB::select("select
        // STUDENT_ID,
        // OFFER_NO,
        // offer_no as offer_no_Display,
        // CLASS_CODE_ID,
        // EXAM_DATE,
        // ENTRY_DATE,
        // ENTRY_DATE AS ENTRY_DATE_DISPLAY,
        // OFFER_TYPE,
        // SEMESTER_ID,
        // COURSE_ID,
        // EMP_ID,
        // ENTRY_USER,
        // OTHER_GRADE,
        // (select course_title from courses where course_id=a.course_id) as Course,
        // (select semester_name from semesters where semester_id=a.semester_id) as semester,
        // (select credit_hrs from courses where course_id=a.course_id) as CrHrs,
        // (select emp_name from employees where emp_id=a.emp_id) emp_name,
        // (select emp_name from employees where emp_id=a.entry_user) Entry_User_Display,
        // written_test,
        // written_test_obt,
        // case when update_date is null then 'black'
        //      when update_Date is not null then 'red'
        // end the_color
        // from STUDENTS_EXAMS a
        // where student_id='" . $student_id . "'
        // and course_id='" . $course_id . "'
        // --and (other_grade is null or other_grade='X')
        // order by EXAM_date desc
        // ");

        $edit_exam = DB::select("
    SELECT
        a.STUDENT_ID,
        a.OFFER_NO,
        a.OFFER_NO AS offer_no_Display,
        a.CLASS_CODE_ID,
        a.EXAM_DATE,
        a.ENTRY_DATE,
        a.ENTRY_DATE AS ENTRY_DATE_DISPLAY,
        a.OFFER_TYPE,
        a.SEMESTER_ID,
        a.COURSE_ID,
        a.EMP_ID,
        a.ENTRY_USER,
        a.OTHER_GRADE,

        /* Course Title */
        (SELECT course_title
         FROM courses
         WHERE course_id = a.course_id) AS Course,

        /* Semester Name */
        (SELECT semester_name
         FROM semesters
         WHERE semester_id = a.semester_id) AS semester,

        /* Credit Hours */
        (SELECT credit_hrs
         FROM courses
         WHERE course_id = a.course_id) AS CrHrs,

        /* Employee Name */
        (SELECT emp_name
         FROM employees
         WHERE emp_id = a.emp_id) AS emp_name,

        /* Entry User Name */
        (SELECT emp_name
         FROM employees
         WHERE emp_id = a.entry_user) AS Entry_User_Display,

        a.written_test,
        a.written_test_obt,

        /* Color Condition */
        CASE
            WHEN a.update_date IS NULL THEN 'black'
            ELSE 'red'
        END AS the_color

    FROM students_exams a
    WHERE a.student_id = ?
      AND a.course_id = ?
    ORDER BY a.EXAM_DATE DESC
", [$student_id, $course_id]);

        $edit_exam = fetchLowercaseResults($edit_exam);

        // dd($edit_exam);
        if (empty($edit_exam) || count($edit_exam) === 0) {
            return redirect()->back()->with('errors', 'No record found to edit.');
        }
        $data = DB::table('students_enrollment_report')

            ->where('student_id', $request->student_id)
            ->first();
        $data = fetchLowercaseResults($data);
        $semester = DB::select("select
        distinct semester_id,
         (select semester_name from semesters where semester_id=a.semester_id) as Semester
        from students_pass_and_fail_exams a
        where a.student_id='" . $request->student_id . "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $request->student_id . "')
                            )
        order by semester_id");
        $semester = fetchLowercaseResults($semester);

        //    dd($edit_exam);
        $empRecord = DB::select("
    SELECT emp_name
    FROM employees
    WHERE emp_id = ?
", [$edit_exam[0]->entry_user]);

        $empRecord = fetchLowercaseResults($empRecord);

        // If employee not found, set null or default
        $emp_name = $empRecord[0]->emp_name ?? null;
        $student_id = $request->student_id;
        $course_title = DB::select("select course_title,course_id from courses
        where course_id in (select course_id from class_code_Semester_courses where class_Code_id=(select class_code_id from students_enrollment where student_id='" . $request->student_id . "'))
        order by course_title");
        $course_title = fetchLowercaseResults($course_title);

        //        dd($edit_exam);
        $semster_id = DB::select("select semester_name from semesters where semester_id='" . $edit_exam[0]->semester_id . "'");
        $semster_id = fetchLowercaseResults($semster_id);

        return view('student_center.exams.edit_xgrade', compact('student_id', 'semester', 'data', 'edit_exam', 'emp_name', 'course_title', 'emp_name', 'semster_id'));
    }
    // public function updateXGradeExam(Request $request)
    // {
    //     //         dd($request);
    //     $of_n = $request->offer_no;
    //     $offer = intval($of_n);
    //     $emp_name = $request->session()->get('userinfo');
    //     $of_n = $request->course_id1;
    //     $offer = intval($of_n);
    //     $course = $request->course_id;
    //     $course_id = intval($course);
    //     //        dd($course_id);
    //     //        $exam_date=date('d-m-Y', strtotime($request->exam_date));
    //     //        $exam_date=\Carbon\Carbon::createFromFormat('Y-m-d', $request->exam_date)->format('d-M-Y');
    //     //dd($exam_date);

    //     $value_of_course_id = $course_id;
    //     $value_of_emp_id = $emp_name->emp_id;
    //     //        $value_of_exam_date = $exam_date;
    //     $value_of_student_id = $request->student_id;
    //     $value_of_offer = $offer;
    //     //

    //     //dd($value_of_offer);


    //     $testss = DB::table('students_exams')
    //         ->where('student_id', $value_of_student_id)
    //         ->where('course_id', $value_of_offer)
    //         ->update([

    //             'update_user' => $value_of_emp_id,
    //             'other_grade' => $request->other_exams
    //         ]);

    //     //        dd($testss);
    //     return redirect()->back()->with('success', 'Updated Successfully');
    // }

    public function updateXGradeExam(Request $request)
    {
        $emp_name = $request->session()->get('userinfo');
        $emp_id = $emp_name->emp_id; // If emp_name not exists, set null

        $student_id = $request->student_id;
        $course_id = intval($request->course_id);
        $offer_no = intval($request->course_id1);
        $other_grade = $request->other_exams;

        DB::beginTransaction();

        try {
            $updated = DB::table('students_exams')
                ->where('student_id', $student_id)
                ->where('course_id', $offer_no)
                ->update([
                    'update_user' => $emp_id,       // Can be null
                    'other_grade' => $other_grade,  // Can be null
                ]);

            if (!$updated) {
                // Nothing was updated, rollback
                DB::rollBack();
                return redirect()->back()->with('errors', 'No record was updated.');
            }

            DB::commit();
            return redirect()->back()->with('success', 'Updated Successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            // Log the exception
            \Log::error('Error updating XGradeExam: ' . $e->getMessage());

            return redirect()->back()->with('errors', 'An error occurred while updating. Please try again.');
        }
    }

    public function unofficialTranscriptView(Request $request)
    {
        // dd(Session::get('search_student'));
        $data = "";
        $semester = "";
        $semester1 = [];
        $student_id = '';
        $cgpa = [];
        $cgpa_including = [];
        $offer_type = [];
        $degree_completion_status = [];
        $grading_criteria = [];
        $assm_gpa = [];

        $assm_gpa = [];
        // $student_id = $request->input('searchstudents');
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
        $year = explode('-', $student_id);

        $semester1 = DB::select("select
        distinct semester_id,
         (select semester_name from semesters where semester_id=a.semester_id) as Semester
        from students_pass_and_fail_exams a
        where a.student_id='" . $student_id . "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "')
                            )
        order by semester_id");
        $semester1 = fetchLowercaseResults($semester1);

        $offer_type = DB::select("select
        semester_id,a.offer_type
        from students_pass_and_fail_exams a
        where a.student_id='" . $student_id . "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "'))
        order by semester_id ");


        $offer_type = fetchLowercaseResults($offer_type);


        $vab = '';
        //        $blnc_type=DB::select("select offer_type as v_offer_type,fbalance as v_fbalance,hbalance as v_hbalance,tbalance as v_tbalance
        //        from student_balance_on_offer_type
        //        where  student_id=''");

        //        $offer_type=DB::select("select offer_type as v_offer_type,fbalance as v_fbalance,hbalance as v_hbalance,tbalance as v_tbalance
        //        from student_balance_on_offer_type
        //        where  student_id='".$userinfo->student_id."'");
        //        dd($offer_type);

        //        $blnc_type=DB::select("select * from student_balance_on_offer_type where student_id = ''
        //");
        //        dd($blnc_type);
        $cgpa = DB::select("
    SELECT
        a.semester_id,
        s.semester_name AS Semester,
        SUM(c.credit_hrs) AS credit_hrs,
        ROUND(SUM(a.gpa * c.credit_hrs) / SUM(c.credit_hrs), 2) AS Semester_GPA
    FROM students_pass_and_fail_exams a
    JOIN courses c ON c.course_id = a.course_id
    JOIN semesters s ON s.semester_id = a.semester_id
    WHERE a.student_id = ?
      AND a.offer_type NOT IN (
            SELECT offer_type
            FROM temporary_not_showing_result t
            WHERE (t.project_id, t.faculty_id) IN (
                SELECT project_id, faculty_id
                FROM students_enrollment_report
                WHERE student_id = ?
            )
        )
      AND a.grade NOT IN ('I','W','E')
    GROUP BY a.semester_id, s.semester_name
    ORDER BY a.semester_id
", [$student_id, $student_id]);

        $cgpa = fetchLowercaseResults($cgpa);


        $grading_criteria = DB::select("select
                MIN_GRADE,
                MAX_GRADE,
                GRADE,
                GPA
                from CLASS_CODE_GRADE_CRIETERIA
                where class_code_id in ( select class_code_id from students_enrollment_report where student_id='" . $student_id . "')
                order by min_grade desc
                ");

        $grading_criteria = fetchLowercaseResults($grading_criteria);

        //dd($grading_criteria);

        $cgpa_including = DB::select("
    SELECT 'CGPA Including Fail Courses' AS label, cgpa AS value, NULL AS pct
    FROM cgpa_students_including_f
    WHERE student_id = ?

    UNION ALL

    SELECT 'CGPA Excluding Fail Courses' AS label, cgpa AS value, 1 AS pct
    FROM cgpa_students_excluding_f
    WHERE student_id = ?
", [$student_id, $student_id]);

        $cgpa_including = fetchLowercaseResults($cgpa_including);

        // dd($cgpa_including);
        $degree_completion_status = DB::select("
    SELECT
        'Required Credit Hrs' AS ALERT_TITLE,
        'No of credit hours required for degree completion' AS ALERT_DESC,
        credit_hrs AS ALERT_ACTION
    FROM main_class_codes
    WHERE class_code_id = (
        SELECT class_code_id
        FROM students_enrollment
        WHERE student_id = ?
    )

    UNION ALL

    SELECT
        'Passed Credit Hrs' AS ALERT_TITLE,
        'No of credit hours passed by the student' AS ALERT_DESC,
        SUM(credit_hrs) AS ALERT_ACTION
    FROM students_pass_exams
    WHERE student_id = ?

    UNION ALL

    SELECT
        'Degree Status' AS ALERT_TITLE,
        'Either student eligible for degree or not' AS ALERT_DESC,
        CASE
            WHEN (
                SELECT SUM(credit_hrs)
                FROM students_pass_exams
                WHERE student_id = ?
            ) >= (
                SELECT credit_hrs
                FROM main_class_codes
                WHERE class_code_id = (
                    SELECT class_code_id
                    FROM students_enrollment
                    WHERE student_id = ?
                )
            )
            THEN 'Eligible For Degree (Completed)'
            ELSE 'Not Eligible For Degree (Incomplete)'
        END AS ALERT_ACTION
", [$student_id, $student_id, $student_id, $student_id]);

        $degree_completion_status = fetchLowercaseResults($degree_completion_status);

        //dd($degree_completion_status);
        //
        //        return view('examination.marksheet',['cgpa'=>$cgpa,'grading_criteria'=>$grading_criteria,
        //            'cgpa_including'=>$cgpa_including,'semester'=>$semester,'offer_type'=>$offer_type,
        //            'degree_completion_status'=>$degree_completion_status]);
        $data = "";
        $search_message = true;
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        // if (isset( $SubmitBtn)) {
        // dd($request);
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
        return view('student_center.exams.unofficial_transcript', compact(
            'student_id',
            'semester',
            'data',
            'cgpa',
            'cgpa_including',
            'degree_completion_status',
            'offer_type',
            'grading_criteria',
            'semester1',
            'assm_gpa'
        ));
    }
    public function unofficialTranscript(Request $request)
    {
        //        dd($blnc_type);
        //dd($request);
        $assm_gpa = [];
        // $student_id = $request->input('searchstudents');
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
        $year = explode('-', $student_id);

        $semester1 = DB::select("select
        distinct semester_id,
         (select semester_name from semesters where semester_id=a.semester_id) as Semester
        from students_pass_and_fail_exams a
        where a.student_id='" . $student_id . "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "')
                            )
        order by semester_id");
        $semester1 = fetchLowercaseResults($semester1);

        $offer_type = DB::select("select
        semester_id,a.offer_type
        from students_pass_and_fail_exams a
        where a.student_id='" . $student_id . "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "'))
        order by semester_id ");


        $offer_type = fetchLowercaseResults($offer_type);


        $vab = '';
        //        $blnc_type=DB::select("select offer_type as v_offer_type,fbalance as v_fbalance,hbalance as v_hbalance,tbalance as v_tbalance
        //        from student_balance_on_offer_type
        //        where  student_id=''");

        //        $offer_type=DB::select("select offer_type as v_offer_type,fbalance as v_fbalance,hbalance as v_hbalance,tbalance as v_tbalance
        //        from student_balance_on_offer_type
        //        where  student_id='".$userinfo->student_id."'");
        //        dd($offer_type);

        //        $blnc_type=DB::select("select * from student_balance_on_offer_type where student_id = ''
        //");
        //        dd($blnc_type);
        $cgpa = DB::select("
    SELECT
        a.semester_id,
        s.semester_name AS Semester,
        SUM(c.credit_hrs) AS credit_hrs,
        ROUND(SUM(a.gpa * c.credit_hrs) / SUM(c.credit_hrs), 2) AS Semester_GPA
    FROM students_pass_and_fail_exams a
    JOIN courses c ON c.course_id = a.course_id
    JOIN semesters s ON s.semester_id = a.semester_id
    WHERE a.student_id = ?
      AND a.offer_type NOT IN (
            SELECT offer_type
            FROM temporary_not_showing_result t
            WHERE (t.project_id, t.faculty_id) IN (
                SELECT project_id, faculty_id
                FROM students_enrollment_report
                WHERE student_id = ?
            )
        )
      AND a.grade NOT IN ('I','W','E')
    GROUP BY a.semester_id, s.semester_name
    ORDER BY a.semester_id
", [$student_id, $student_id]);

        $cgpa = fetchLowercaseResults($cgpa);


        $grading_criteria = DB::select("select
                MIN_GRADE,
                MAX_GRADE,
                GRADE,
                GPA
                from CLASS_CODE_GRADE_CRIETERIA
                where class_code_id in ( select class_code_id from students_enrollment_report where student_id='" . $student_id . "')
                order by min_grade desc
                ");

        $grading_criteria = fetchLowercaseResults($grading_criteria);

        //dd($grading_criteria);

        $cgpa_including = DB::select("
    SELECT 'CGPA Including Fail Courses' AS label, cgpa AS value, NULL AS pct
    FROM cgpa_students_including_f
    WHERE student_id = ?

    UNION ALL

    SELECT 'CGPA Excluding Fail Courses' AS label, cgpa AS value, 1 AS pct
    FROM cgpa_students_excluding_f
    WHERE student_id = ?
", [$student_id, $student_id]);

        $cgpa_including = fetchLowercaseResults($cgpa_including);

        // dd($cgpa_including);
        $degree_completion_status = DB::select("
    SELECT
        'Required Credit Hrs' AS ALERT_TITLE,
        'No of credit hours required for degree completion' AS ALERT_DESC,
        credit_hrs AS ALERT_ACTION
    FROM main_class_codes
    WHERE class_code_id = (
        SELECT class_code_id
        FROM students_enrollment
        WHERE student_id = ?
    )

    UNION ALL

    SELECT
        'Passed Credit Hrs' AS ALERT_TITLE,
        'No of credit hours passed by the student' AS ALERT_DESC,
        SUM(credit_hrs) AS ALERT_ACTION
    FROM students_pass_exams
    WHERE student_id = ?

    UNION ALL

    SELECT
        'Degree Status' AS ALERT_TITLE,
        'Either student eligible for degree or not' AS ALERT_DESC,
        CASE
            WHEN (
                SELECT SUM(credit_hrs)
                FROM students_pass_exams
                WHERE student_id = ?
            ) >= (
                SELECT credit_hrs
                FROM main_class_codes
                WHERE class_code_id = (
                    SELECT class_code_id
                    FROM students_enrollment
                    WHERE student_id = ?
                )
            )
            THEN 'Eligible For Degree (Completed)'
            ELSE 'Not Eligible For Degree (Incomplete)'
        END AS ALERT_ACTION
", [$student_id, $student_id, $student_id, $student_id]);

        $degree_completion_status = fetchLowercaseResults($degree_completion_status);

        //dd($degree_completion_status);
        //
        //        return view('examination.marksheet',['cgpa'=>$cgpa,'grading_criteria'=>$grading_criteria,
        //            'cgpa_including'=>$cgpa_including,'semester'=>$semester,'offer_type'=>$offer_type,
        //            'degree_completion_status'=>$degree_completion_status]);
        $data = "";
        $search_message = true;
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        // if (isset( $SubmitBtn)) {
        // dd($request);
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
        // $semester = DB::select("select
        // distinct semester_id,
        //  (select semester_name from semesters where semester_id=a.semester_id) as Semester
        // from students_pass_and_fail_exams a
        // where a.student_id='".$student_id."'
        // and offer_type not in (select offer_type from temporary_not_showing_result
        //                      where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='".$student_id."')
        //                     )
        // order by semester_id");
        return view('student_center.exams.unofficial_transcript', compact(
            'student_id',
            'data',
            'cgpa',
            'cgpa_including',
            'degree_completion_status',
            'offer_type',
            'grading_criteria',
            'semester1',
            'assm_gpa',
            'show_all_view'
        ));
    }

    public function unofficial_assessment_report_pdf(Request $request, $id)
{
    $student_id = $id;

    // --- UNIVERSITY & STUDENT DATA FETCH (Retained) ---
    $university = DB::table('universities')->select('name', 'logo')->where('id', 1)->first();

    if (function_exists('fetchLowercaseResults')) {
        $university = fetchLowercaseResults($university);
    }
    $university_name = $university->name ?? 'University Name Missing';
    $logo_path = !empty($university->logo) ? public_path($university->logo) : '';
    $university_info = (object) ['name' => $university_name, 'logo_path' => $logo_path];

    $userprofile = session()->get('userinfo');
    $login_username = $userprofile->emp_name;
    $data = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
    $data = fetchLowercaseResults($data);

    $std_name = $data->student_name;
    $class_code_id = $data->class_code_id;
    $s_o_d_o = ($data->gender == "Female") ? "D/O" : "S/O";

    $image_blob = DB::table('students_pictures')
        ->where('student_id', $student_id)
        ->first();
    $image_blob = fetchLowercaseResults($image_blob);

    if (isset($image_blob)) {
        $std_pic = $image_blob->pic;
    } else {
        $std_pic = "";
    }

    // --- DESIGN PALETTE: BASED ON ATTACHED PDF (Navy/Professional) ---
    $primary_color = '#003366'; // Deep Navy Blue (Primary Brand Color)
    $accent_color = '#00AEEF'; // Bright Light Blue (Highlight/Accent Color)
    $background_light = '#F0F5F9'; // Very light grey/blue background
    $text_dark = '#333333'; // Dark text
    $error_color = '#CC0000'; // Dark Red for course errors
    // --- END DESIGN PALETTE ---

    // AR (Configuration)
    PDF::SetAuthor($university_info->name);
    PDF::SetTitle('Student Unofficial Assessment Report');
    PDF::SetSubject('Student Unofficial Transcript');
    PDF::SetKeywords('TCPDF, PDF, Transcript, Official, Report, Executive');

    // Margins (Increased top margin for the new professional header)
    PDF::SetMargins(15, 60, 15); // Top margin set to 60
    PDF::SetAutoPageBreak(TRUE, 25);
    PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);


    // Pass all necessary dynamic variables and colors to the callback
    PDF::setHeaderCallback(function ($pdf) use ($data, $std_pic, $university_info, $s_o_d_o, $primary_color, $accent_color, $background_light) {

        // --- INLINE CSS FOR OUTSTANDING PROFESSIONAL HEADER & STUDENT PANEL (V7) ---
        $html = '
        <style>
            .header-main {
                font-family: helvetica;
                padding-bottom: 5px;
            }
            .uni-title {
                font-weight: bold;
                font-size: 14pt;
                color: '.$primary_color.';
                text-align: center;
                margin-bottom: 2px;
            }
            .uni-program {
                font-size: 9pt;
                color: #555555;
                text-align: center;
                padding-bottom: 5px;
                border-bottom: 1px solid #DDDDDD;
            }
            .doc-subtitle {
                font-size: 16pt;
                color: '.$primary_color.';
                font-weight: 900;
                text-align: center;
                padding: 5px 0 10px 0;
            }
            
            /* --- OUTSTANDING PROFESSIONAL STUDENT PANEL STYLING (V7: Border moved here) --- */
            .student-panel {
                padding: 10px 0 5px 0; /* Vertical padding inside the panel */
                font-family: helvetica;
                font-size: 9pt;
                color: #333333;
                /* V7 FIX: Strong line is now the bottom border of the student panel */
                border-bottom: 3px solid '.$primary_color.'; 
                margin-bottom: 5px; /* Adds space between the line and the main course table */
            }
            .name-row {
                background-color: white; 
                padding: 8px 15px 8px 10px; 
                border-left: 5px solid '.$accent_color.'; 
                margin-bottom: 5px;
            }
            .student-name {
                font-size: 11pt; 
                font-weight: 800; 
                color: '.$primary_color.';
            }
            .father-detail {
                font-size: 9pt;
                font-weight: 600;
                color: #666666;
                padding-left: 10px;
            }

            /* ID CONTAINER DESIGN (V6 Retained) */
            .id-container-v6 {
                background-color: '.$background_light.'; 
                border: 1px solid #DDDDDD;
                padding: 8px 15px;
            }
            .id-table-v6 {
                width: 100%;
            }
            .id-label-v6 {
                font-weight: bold;
                color: '.$primary_color.'; 
                font-size: 8pt;
                padding-right: 15px;
                text-align: left;
                width: 30%;
            }
            .id-value-v6 {
                font-size: 10pt;
                font-weight: 800; 
                color: '.$accent_color.'; 
                text-align: left;
                width: 70%;
            }
        </style>

        <div class="header-main">
            <table border="0" cellpadding="0" cellspacing="0" style="width: 100%;">
                <tr>
                    <td width="20%" align="left" valign="top">
                        </td>

                    <td width="60%" align="center" valign="top">
                        <div class="uni-title">'.$university_info->name.'</div>
                        <div class="uni-program">'.$data->project.' / '.$data->faculty.' / '.$data->program.'</div>
                        <div class="doc-subtitle">UNOFFICIAL ASSESSMENT REPORT</div>
                    </td>

                    <td width="20%" align="right" valign="top">
                        </td>
                </tr>
            </table>

            <div class="student-panel">
                <div class="name-row">
                    <span class="student-name">'.$data->student_name.'</span>
                    <span class="father-detail">'.$s_o_d_o.' '.$data->father_name.'</span>
                </div>

                <div class="id-container-v6">
                    <table border="0" cellpadding="2" cellspacing="0" class="id-table-v6">
                        <tr>
                            <td class="id-label-v6">ENROLLMENT NO:</td>
                            <td class="id-value-v6">'.($data->reg_no ?: '-').'</td>
                        </tr>
                        <tr>
                            <td class="id-label-v6">STUDENT ID:</td>
                            <td class="id-value-v6">'.$data->student_id.'</td>
                        </tr>
                    </table>
                </div>
            </div> </div>';

        // Write the header HTML block
        $pdf->writeHTML($html, true, false, true, false, '');

        // --- Floating Elements (drawn outside HTML for precision - Retained) ---

        // 1. DYNAMIC LOGO (Positioned top-left)
        if (!empty($university_info->logo_path) && file_exists($university_info->logo_path)) {
            $ext = strtolower(pathinfo($university_info->logo_path, PATHINFO_EXTENSION));
            $file_type = ($ext === 'png') ? 'PNG' : 'JPG';
            PDF::Image($university_info->logo_path, 15, 5, 25, 25, $file_type, '', 'T', false, 300, '', false, false, 0, false, false, false);
        }

        // 2. Student Picture (Positioned top-right with border)
        if ($std_pic) {
            $pdf->SetLineWidth(0.5);
            $pdf->SetDrawColor(hexdec(substr($primary_color, 1, 2)), hexdec(substr($primary_color, 3, 2)), hexdec(substr($primary_color, 5, 2)));
            PDF::Rect(172, 10, 23, 25, 'D'); // Draw rectangle border
            $pdf->Image('@' . $std_pic, 173, 11, 21, 23, '', '', '', false, 300, 'T', false, false, 0, false, false, false); // Image inside the border
        }
    });

    //***SET Footer (Retained)***
    PDF::setFooterCallback(function ($pdf) use ($primary_color, $login_username) {
        
        // 1. Draw Separator Line
        $pdf->SetY(-15);
        PDF::SetLineStyle(array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(150, 150, 150)));
        PDF::Line(15, $pdf->GetY(), 195, $pdf->GetY());
        
        // Set Font/Color for main text
        PDF::SetFont('helvetica', '', 7.5);
        PDF::SetTextColor(80, 80, 80);

        $pdf->SetY($pdf->GetY() + 2);

        // 2. Consolidated Professional Footer Content 
        $date_time = date('d-M-Y H:i');
        $page_info = 'Page '.PDF::getAliasNumPage().' of '.PDF::getAliasNbPages();

        $footer_content = '
            <table border="0" cellpadding="0" cellspacing="0" style="width: 100%;">
                <tr>
                    <td width="75%" style="text-align: left; font-size: 7.5pt; color: #666666; line-height: 1;">
                        Generated By: <b>'.$login_username.'</b> | Date: '.$date_time.' hrs 
                        <span style="color: '.$primary_color.'; font-weight: bold;">| This is an UNOFFICIAL document. </span>
                        <span style="font-style: italic;">Errors & Omissions Excepted (E&OE).</span>
                    </td>
                    <td width="25%" style="text-align: right; font-size: 8pt; font-weight: bold; color: #333333; line-height: 1;">
                        '.$page_info.'
                    </td>
                </tr>
            </table>
        ';
        
        // Write the full professional line using a single cell (180mm width)
        PDF::writeHTMLCell(180, 0, 15, $pdf->GetY(), $footer_content, 0, 0, 0, true, 'L', true);

    });

    // Add the first page
    PDF::AddPage();
    // Set default font for the body content
    PDF::SetFont('helvetica', '', 8);

    // --- INITIALIZE ACADEMIC SUMMARY TRACKERS (Retained) ---
    $grand_credit_hrs_total = 0;
    $grand_grd_points_total = 0;
    // --- END TRACKERS ---

    // --- BODY CONTENT: SEMESTER DATA (Retained) ---
    $get_semester_list = DB::select("select semester_id,
        (select semester_name from semesters where semester_id=a.semester_id) as semester
        from students_pass_and_fail_exams a
        where student_id='" . $student_id . "'
        and offer_type not in (select offer_type from temporary_not_showing_result where (project_id,faculty_id) in (select project_id,faculty_id from students_enrollment_report where student_id='" . $student_id . "')) group by semester_id order by semester_id asc");

    $get_semester_list = fetchLowercaseResults($get_semester_list);

    // Single column setup
    $col_width = 180;
    $x_pos = 15; // Matches left margin

    // Loop through Semesters
    foreach ($get_semester_list as $key => $data) {

        $std_exam_detail = DB::table('students_pass_and_fail_exams')
            ->join('courses', 'students_pass_and_fail_exams.course_id', '=', 'courses.course_id')
            ->select('students_pass_and_fail_exams.*')
            ->where('students_pass_and_fail_exams.student_id', $student_id)
            ->where('students_pass_and_fail_exams.semester_id', $data->semester_id)
            ->orderby('courses.course_title', 'ASC')
            ->get();

        $std_exam_detail = fetchLowercaseResults($std_exam_detail);

        $semester_grd_points_total = 0;
        $semester_credit_hrs_total = 0;
        $semester_gpa = 0;

        // Update current Y position
        PDF::SetY(PDF::GetY() + 12);

        // --- Check for Page Break before writing a new semester block ---
        $estimated_height = 15 + (count($std_exam_detail) * 6);
        $remaining_height = PDF::getPageHeight() - PDF::GetY() - PDF::getFooterMargin() - 5;

        if ($remaining_height < $estimated_height && $key > 0) {
              PDF::AddPage();
              PDF::SetY(15);
        }
        // --- END Page Break Check ---

        // --- SEMESTER BLOCK: EXECUTIVE TABULAR LAYOUT (Retained) ---
        $tbl = '
        <style>
            .semester-table {
                width: 100%;
                font-family: helvetica;
                border-collapse: collapse;
                margin-bottom: 15px;
                border: 1px solid #CCCCCC;
            }
            .semester-name-header {
                background-color: '.$primary_color.';
                color: white;
                font-weight: bold;
                padding: 8px 10px;
                font-size: 10pt;
                text-align: left;
            }
            .course-table-header {
                background-color: #E6EBF0;
                color: '.$primary_color.';
                font-weight: bold;
                font-size: 7.5pt;
                text-align: center;
                line-height: 1.4;
            }
            .course-table-header td {
                 border-bottom: 1px solid #CCCCCC;
            }
            .course-row-data {
                border-bottom: 1px dotted #DDDDDD;
                font-size: 7.5pt;
                color: '.$text_dark.';
                line-height: 1.6;
            }
            .course-row-data td {
                padding: 3px 0;
                text-align: center;
                vertical-align: top;
            }
            .course-title-col {
                text-align: left !important;
                padding-left: 5px !important;
                font-weight: normal;
                color: '.$text_dark.';
            }
            .grade-highlight {
                font-weight: bold;
                color: '.$primary_color.';
            }
            .points-highlight {
                font-weight: bold;
                color: '.$accent_color.';
            }
            .strike-through {
                color: '.$error_color.';
                text-decoration: line-through;
            }
            .summary-row {
                background-color: '.$background_light.';
                font-weight: bold;
                font-size: 8pt;
                border-top: 1px solid '.$primary_color.';
            }
            .gpa-label-cell {
                font-size: 9pt;
                font-weight: bold;
                color: '.$primary_color.';
                text-align: right;
            }
            .gpa-value-cell {
                font-size: 11pt;
                font-weight: 800;
                color: '.$accent_color.';
                text-align: center;
            }
        </style>

        <div class="semester-name-header">'.$data->semester.'</div>

        <table class="semester-table" cellpadding="3" cellspacing="0" border="0">
            <thead>
                <tr class="course-table-header">
                    <td width="15%">Course Code</td>
                    <td width="40%" style="text-align: left;">Course Title</td>
                    <td width="10%">Cr Hrs</td>
                    <td width="10%">Marks Obt</td>
                    <td width="10%">Grade</td>
                    <td width="15%">Grd Points</td>
                </tr>
            </thead>
            <tbody>';

        foreach ($std_exam_detail as $item) {

            $semester_credit_hrs_total += $item->credit_hrs;
            $semester_grd_points_total += $item->gpa * $item->credit_hrs;

            $grand_credit_hrs_total += $item->credit_hrs;
            $grand_grd_points_total += $item->gpa * $item->credit_hrs;

            $get_course_code = DB::table('courses')->where('course_id', $item->course_id)->first();
            $get_course_code = fetchLowercaseResults($get_course_code);

            $course_code = $get_course_code ? $get_course_code->course_code : "N/A";
            $course_title = $get_course_code ? $get_course_code->course_title : "N/A";

            $check_class_code_courses_result = DB::table('class_code_semester_courses')
                ->where('course_id', $item->course_id)
                ->where('class_code_id', $class_code_id)
                ->exists();

            $style_class = $check_class_code_courses_result ? "" : "strike-through";

            $tbl .= '<tr class="course-row-data '.$style_class.'">';
            $tbl .= '<td width="15%">'.$course_code.'</td>';
            $tbl .= '<td width="40%" class="course-title-col">'.$course_title.'</td>';
            $tbl .= '<td width="10%"><span class="grade-highlight">'.$item->credit_hrs.'</span></td>';
            $tbl .= '<td width="10%">'.$item->obtained_marks.'</td>';
            $tbl .= '<td width="10%"><span class="grade-highlight">'.$item->grade.'</span></td>';
            $tbl .= '<td width="15%"><span class="points-highlight">'.number_format($item->gpa * $item->credit_hrs, 2).'</span></td>';
            $tbl .= '</tr>';
        }

        if ($semester_grd_points_total != 0 && $semester_credit_hrs_total != 0) {
            $semester_gpa = $semester_grd_points_total / $semester_credit_hrs_total;
        }

        // Semester Summary Row
        $tbl .= '
            <tr class="summary-row">
                <td colspan="2" style="text-align: left; padding: 5px;">
                    SEMESTER TOTALS
                </td>
                <td style="text-align: center;">'.$semester_credit_hrs_total.'</td>
                <td colspan="2" class="gpa-label-cell">SEMESTER GPA:</td>
                <td class="gpa-value-cell">'.number_format($semester_gpa, 2).'</td>
            </tr>';

        $tbl .= '</tbody></table>';

        // Write the single column block
        PDF::writeHTMLCell($col_width, 0, $x_pos, '', $tbl, 0, 1, 0, true, 'L', true);
    }

    // --- FINAL ACADEMIC SUMMARY BLOCK (Retained) ---

    // Calculate CGPA
    $cgpa = ($grand_grd_points_total > 0 && $grand_credit_hrs_total > 0)
                ? $grand_grd_points_total / $grand_credit_hrs_total
                : 0;

    PDF::SetY(PDF::GetY() + 8);

    $summary_html = '
    <style>
        .final-summary-box {
            border: 2px solid '.$primary_color.';
            font-family: helvetica;
            border-radius: 4px;
            overflow: hidden;
            width: 100%;
        }
        .summary-title-band {
            background-color: '.$primary_color.';
            color: white;
            font-size: 13pt;
            font-weight: 800;
            padding: 8px 12px;
            text-align: center;
        }
        .metric-container {
            background-color: white;
            padding: 15px 10px;
            text-align: center;
        }
        .metric-cell {
            border-right: 1px solid #DDDDDD;
            padding: 0 5px;
        }
        .metric-cell:last-child {
            border-right: none;
        }
        .metric-label-final {
            font-weight: bold;
            color: #555555;
            font-size: 8pt;
            display: block;
            margin-bottom: 5px;
        }
        .metric-value-lg {
            font-size: 24pt;
            font-weight: 900;
            color: '.$accent_color.';
            line-height: 1;
        }
        .metric-value-sm {
            font-size: 14pt;
            font-weight: bold;
            color: '.$primary_color.';
            line-height: 1;
        }
    </style>

    <div class="final-summary-box">
        <div class="summary-title-band">ACADEMIC CUMULATIVE SUMMARY</div>
        <table border="0" cellpadding="0" cellspacing="0" class="metric-container" style="width: 100%;">
            <tr>
                <td width="33%" class="metric-cell">
                    <span class="metric-label-final">TOTAL CREDITS EARNED:</span>
                    <span class="metric-value-sm">'.$grand_credit_hrs_total.'</span>
                </td>
                <td width="34%" class="metric-cell">
                    <span class="metric-label-final">TOTAL GRADE POINTS:</span>
                    <span class="metric-value-sm">'.number_format($grand_grd_points_total, 2).'</span>
                </td>
                <td width="33%">
                    <span class="metric-label-final">CUMULATIVE GPA (CGPA):</span>
                    <span class="metric-value-lg">'.number_format($cgpa, 2).'</span>
                </td>
            </tr>
        </table>
    </div>';

    // Write the Final Summary block
    PDF::writeHTMLCell($col_width, 0, $x_pos, '', $summary_html, 0, 1, 0, true, 'C', true);

    // --- PDF OUTPUT ---
    PDF::Output('UNOFFICIAL-ASSESSMENT-REPORT-' . $student_id . '.pdf', 'I');
}


    public function exam_assessment_report_pdf(Request $request, $id)
{
    $student_id = $id;

    // --- UNIVERSITY & STUDENT DATA FETCH (Retained) ---
    $university = DB::table('universities')->select('name', 'logo')->where('id', 1)->first();

    if (function_exists('fetchLowercaseResults')) {
        $university = fetchLowercaseResults($university);
    }
    $university_name = $university->name ?? 'University Name Missing';
    $logo_path = !empty($university->logo) ? public_path($university->logo) : '';
    $university_info = (object) ['name' => $university_name, 'logo_path' => $logo_path];

    $userprofile = session()->get('userinfo');
    $login_username = $userprofile->emp_name;
    $data = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
    $data = fetchLowercaseResults($data);

    $std_name = $data->student_name;
    $class_code_id = $data->class_code_id;
    $s_o_d_o = ($data->gender == "Female") ? "D/O" : "S/O";

    $image_blob = DB::table('students_pictures')
        ->where('student_id', $student_id)
        ->first();
    $image_blob = fetchLowercaseResults($image_blob);

    if (isset($image_blob)) {
        $std_pic = $image_blob->pic;
    } else {
        $std_pic = "";
    }

    // --- DESIGN PALETTE: BASED ON ATTACHED PDF (Navy/Professional) ---
    $primary_color = '#003366'; // Deep Navy Blue (Primary Brand Color)
    $accent_color = '#00AEEF'; // Bright Light Blue (Highlight/Accent Color)
    $background_light = '#F0F5F9'; // Very light grey/blue background
    $text_dark = '#333333'; // Dark text
    $error_color = '#CC0000'; // Dark Red for course errors
    // --- END DESIGN PALETTE ---

    // AR (Configuration)
    PDF::SetAuthor($university_info->name);
    PDF::SetTitle('Student Unofficial Exam Assessment Report');
    PDF::SetSubject('Student Unofficial Transcript');
    PDF::SetKeywords('TCPDF, PDF, Transcript, Official, Report, Executive');

    // Margins (Increased top margin for the new professional header)
    PDF::SetMargins(15, 60, 15); // Top margin set to 60
    PDF::SetAutoPageBreak(TRUE, 25);
    PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);


    // Pass all necessary dynamic variables and colors to the callback
    PDF::setHeaderCallback(function ($pdf) use ($data, $std_pic, $university_info, $s_o_d_o, $primary_color, $accent_color, $background_light) {

        // --- INLINE CSS FOR OUTSTANDING PROFESSIONAL HEADER & STUDENT PANEL (V7) ---
        $html = '
        <style>
            .header-main {
                font-family: helvetica;
                padding-bottom: 5px;
            }
            .uni-title {
                font-weight: bold;
                font-size: 14pt;
                color: '.$primary_color.';
                text-align: center;
                margin-bottom: 2px;
            }
            .uni-program {
                font-size: 9pt;
                color: #555555;
                text-align: center;
                padding-bottom: 5px;
                border-bottom: 1px solid #DDDDDD;
            }
            .doc-subtitle {
                font-size: 14pt;
                color: '.$primary_color.';
                font-weight: 600;
                text-align: center;
                padding: 5px 0 10px 0;
            }
            
            /* --- OUTSTANDING PROFESSIONAL STUDENT PANEL STYLING (V7: Border moved here) --- */
            .student-panel {
                padding: 10px 0 5px 0; /* Vertical padding inside the panel */
                font-family: helvetica;
                font-size: 9pt;
                color: #333333;
                /* V7 FIX: Strong line is now the bottom border of the student panel */
                border-bottom: 3px solid '.$primary_color.'; 
                margin-bottom: 5px; /* Adds space between the line and the main course table */
            }
            .name-row {
                background-color: white; 
                padding: 8px 15px 8px 10px; 
                border-left: 5px solid '.$accent_color.'; 
                margin-bottom: 5px;
            }
            .student-name {
                font-size: 11pt; 
                font-weight: 800; 
                color: '.$primary_color.';
            }
            .father-detail {
                font-size: 9pt;
                font-weight: 600;
                color: #666666;
                padding-left: 10px;
            }

            /* ID CONTAINER DESIGN (V6 Retained) */
            .id-container-v6 {
                background-color: '.$background_light.'; 
                border: 1px solid #DDDDDD;
                padding: 8px 15px;
            }
            .id-table-v6 {
                width: 100%;
            }
            .id-label-v6 {
                font-weight: bold;
                color: '.$primary_color.'; 
                font-size: 8pt;
                padding-right: 15px;
                text-align: left;
                width: 30%;
            }
            .id-value-v6 {
                font-size: 10pt;
                font-weight: 800; 
                color: '.$accent_color.'; 
                text-align: left;
                width: 70%;
            }
        </style>

        <div class="header-main">
            <table border="0" cellpadding="0" cellspacing="0" style="width: 100%;">
                <tr>
                    <td width="20%" align="left" valign="top">
                        </td>

                    <td width="60%" align="center" valign="top">
                        <div class="uni-title">'.$university_info->name.'</div>
                        <div class="uni-program">'.$data->project.' / '.$data->faculty.' / '.$data->program.'</div>
                        <div class="doc-subtitle">UNOFFICIAL EXAM ASSESSMENT REPORT</div>
                    </td>

                    <td width="20%" align="right" valign="top">
                        </td>
                </tr>
            </table>

            <div class="student-panel">
                <div class="name-row">
                    <span class="student-name">'.$data->student_name.'</span>
                    <span class="father-detail">'.$s_o_d_o.' '.$data->father_name.'</span>
                </div>

                <div class="id-container-v6">
                    <table border="0" cellpadding="2" cellspacing="0" class="id-table-v6">
                        <tr>
                            <td class="id-label-v6">ENROLLMENT NO:</td>
                            <td class="id-value-v6">'.($data->reg_no ?: '-').'</td>
                        </tr>
                        <tr>
                            <td class="id-label-v6">STUDENT ID:</td>
                            <td class="id-value-v6">'.$data->student_id.'</td>
                        </tr>
                    </table>
                </div>
            </div> </div>';

        // Write the header HTML block
        $pdf->writeHTML($html, true, false, true, false, '');

        // --- Floating Elements (drawn outside HTML for precision - Retained) ---

        // 1. DYNAMIC LOGO (Positioned top-left)
        if (!empty($university_info->logo_path) && file_exists($university_info->logo_path)) {
            $ext = strtolower(pathinfo($university_info->logo_path, PATHINFO_EXTENSION));
            $file_type = ($ext === 'png') ? 'PNG' : 'JPG';
            PDF::Image($university_info->logo_path, 15, 5, 25, 25, $file_type, '', 'T', false, 300, '', false, false, 0, false, false, false);
        }

        // 2. Student Picture (Positioned top-right with border)
        if ($std_pic) {
            $pdf->SetLineWidth(0.5);
            $pdf->SetDrawColor(hexdec(substr($primary_color, 1, 2)), hexdec(substr($primary_color, 3, 2)), hexdec(substr($primary_color, 5, 2)));
            PDF::Rect(172, 10, 23, 25, 'D'); // Draw rectangle border
            $pdf->Image('@' . $std_pic, 173, 11, 21, 23, '', '', '', false, 300, 'T', false, false, 0, false, false, false); // Image inside the border
        }
    });

    //***SET Footer (Retained)***
    PDF::setFooterCallback(function ($pdf) use ($primary_color, $login_username) {
        
        // 1. Draw Separator Line
        $pdf->SetY(-15);
        PDF::SetLineStyle(array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(150, 150, 150)));
        PDF::Line(15, $pdf->GetY(), 195, $pdf->GetY());
        
        // Set Font/Color for main text
        PDF::SetFont('helvetica', '', 7.5);
        PDF::SetTextColor(80, 80, 80);

        $pdf->SetY($pdf->GetY() + 2);

        // 2. Consolidated Professional Footer Content 
        $date_time = date('d-M-Y H:i');
        $page_info = 'Page '.PDF::getAliasNumPage().' of '.PDF::getAliasNbPages();

        $footer_content = '
            <table border="0" cellpadding="0" cellspacing="0" style="width: 100%;">
                <tr>
                    <td width="75%" style="text-align: left; font-size: 7.5pt; color: #666666; line-height: 1;">
                        Generated By: <b>'.$login_username.'</b> | Date: '.$date_time.' hrs 
                        <span style="color: '.$primary_color.'; font-weight: bold;">| This is an UNOFFICIAL document. </span>
                        <span style="font-style: italic;">Errors & Omissions Excepted (E&OE).</span>
                    </td>
                    <td width="25%" style="text-align: right; font-size: 8pt; font-weight: bold; color: #333333; line-height: 1;">
                        '.$page_info.'
                    </td>
                </tr>
            </table>
        ';
        
        // Write the full professional line using a single cell (180mm width)
        PDF::writeHTMLCell(180, 0, 15, $pdf->GetY(), $footer_content, 0, 0, 0, true, 'L', true);

    });

    // Add the first page
    PDF::AddPage();
    // Set default font for the body content
    PDF::SetFont('helvetica', '', 8);

    // --- INITIALIZE ACADEMIC SUMMARY TRACKERS (Retained) ---
    $grand_credit_hrs_total = 0;
    $grand_grd_points_total = 0;
    // --- END TRACKERS ---

    // --- BODY CONTENT: SEMESTER DATA (Retained) ---
$get_offertype_list = DB::select("select offer_type
                                from students_exams_history a
                                where student_id='" . $student_id . "'
                                and offer_type not in (select offer_type from temporary_not_showing_result where (project_id,faculty_id) in (select project_id,faculty_id from students_enrollment_report where student_id='" . $student_id . "')) group by offer_type order by offer_type asc");
    $get_semester_list = fetchLowercaseResults($get_offertype_list);

    // Single column setup
    $col_width = 180;
    $x_pos = 15; // Matches left margin

    // Loop through Semesters
    foreach ($get_semester_list as $key => $data) {

                   $std_exam_detail = DB::table('students_exams_history')
                ->join('courses', 'students_exams_history.course_id', '=', 'courses.course_id')
                ->select('students_exams_history.*')
                ->where('students_exams_history.student_id', $student_id)
                ->where('students_exams_history.offer_type', $data->offer_type)
                ->orderby('courses.course_title', 'ASC')
                ->get();

        $std_exam_detail = fetchLowercaseResults($std_exam_detail);

        $semester_grd_points_total = 0;
        $semester_credit_hrs_total = 0;
        $semester_gpa = 0;

        // Update current Y position
        PDF::SetY(PDF::GetY() + 12);

        // --- Check for Page Break before writing a new semester block ---
        $estimated_height = 15 + (count($std_exam_detail) * 6);
        $remaining_height = PDF::getPageHeight() - PDF::GetY() - PDF::getFooterMargin() - 5;

        if ($remaining_height < $estimated_height && $key > 0) {
              PDF::AddPage();
              PDF::SetY(15);
        }
        // --- END Page Break Check ---

        // --- SEMESTER BLOCK: EXECUTIVE TABULAR LAYOUT (Retained) ---
        $tbl = '
        <style>
            .semester-table {
                width: 100%;
                font-family: helvetica;
                border-collapse: collapse;
                margin-bottom: 15px;
                border: 1px solid #CCCCCC;
            }
            .semester-name-header {
                background-color: '.$primary_color.';
                color: white;
                font-weight: bold;
                padding: 8px 10px;
                font-size: 10pt;
                text-align: left;
            }
            .course-table-header {
                background-color: #E6EBF0;
                color: '.$primary_color.';
                font-weight: bold;
                font-size: 7.5pt;
                text-align: center;
                line-height: 1.4;
            }
            .course-table-header td {
                 border-bottom: 1px solid #CCCCCC;
            }
            .course-row-data {
                border-bottom: 1px dotted #DDDDDD;
                font-size: 7.5pt;
                color: '.$text_dark.';
                line-height: 1.6;
            }
            .course-row-data td {
                padding: 3px 0;
                text-align: center;
                vertical-align: top;
            }
            .course-title-col {
                text-align: left !important;
                padding-left: 5px !important;
                font-weight: normal;
                color: '.$text_dark.';
            }
            .grade-highlight {
                font-weight: bold;
                color: '.$primary_color.';
            }
            .points-highlight {
                font-weight: bold;
                color: '.$accent_color.';
            }
            .strike-through {
                color: '.$error_color.';
                text-decoration: line-through;
            }
            .summary-row {
                background-color: '.$background_light.';
                font-weight: bold;
                font-size: 8pt;
                border-top: 1px solid '.$primary_color.';
            }
            .gpa-label-cell {
                font-size: 9pt;
                font-weight: bold;
                color: '.$primary_color.';
                text-align: right;
            }
            .gpa-value-cell {
                font-size: 11pt;
                font-weight: 800;
                color: '.$accent_color.';
                text-align: center;
            }
        </style>

        <div class="semester-name-header">'.$data->offer_type.'</div>

        <table class="semester-table" cellpadding="3" cellspacing="0" border="0">
            <thead>
                <tr class="course-table-header">
                    <td width="15%">Course Code</td>
                    <td width="40%" style="text-align: left;">Course Title</td>
                    <td width="10%">Cr Hrs</td>
                    <td width="10%">Marks Obt</td>
                    <td width="10%">Grade</td>
                    <td width="15%">Grd Points</td>
                </tr>
            </thead>
            <tbody>';

        foreach ($std_exam_detail as $item) {

            $semester_credit_hrs_total += $item->credit_hrs;
            $semester_grd_points_total += $item->gpa * $item->credit_hrs;

            $grand_credit_hrs_total += $item->credit_hrs;
            $grand_grd_points_total += $item->gpa * $item->credit_hrs;

            $get_course_code = DB::table('courses')->where('course_id', $item->course_id)->first();
            $get_course_code = fetchLowercaseResults($get_course_code);

            $course_code = $get_course_code ? $get_course_code->course_code : "N/A";
            $course_title = $get_course_code ? $get_course_code->course_title : "N/A";

            $check_class_code_courses_result = DB::table('class_code_semester_courses')
                ->where('course_id', $item->course_id)
                ->where('class_code_id', $class_code_id)
                ->exists();

            $style_class = $check_class_code_courses_result ? "" : "strike-through";

            $tbl .= '<tr class="course-row-data '.$style_class.'">';
            $tbl .= '<td width="15%">'.$course_code.'</td>';
            $tbl .= '<td width="40%" class="course-title-col">'.$course_title.'</td>';
            $tbl .= '<td width="10%"><span class="grade-highlight">'.$item->credit_hrs.'</span></td>';
            $tbl .= '<td width="10%">'.$item->obtained_marks.'</td>';
            $tbl .= '<td width="10%"><span class="grade-highlight">'.$item->grade.'</span></td>';
            $tbl .= '<td width="15%"><span class="points-highlight">'.number_format($item->gpa * $item->credit_hrs, 2).'</span></td>';
            $tbl .= '</tr>';
        }

        if ($semester_grd_points_total != 0 && $semester_credit_hrs_total != 0) {
            $semester_gpa = $semester_grd_points_total / $semester_credit_hrs_total;
        }

        // Semester Summary Row
        $tbl .= '
            <tr class="summary-row">
                <td colspan="2" style="text-align: left; padding: 5px;">
                    SEMESTER TOTALS
                </td>
                <td style="text-align: center;">'.$semester_credit_hrs_total.'</td>
                <td colspan="2" class="gpa-label-cell">SEMESTER GPA:</td>
                <td class="gpa-value-cell">'.number_format($semester_gpa, 2).'</td>
            </tr>';

        $tbl .= '</tbody></table>';

        // Write the single column block
        PDF::writeHTMLCell($col_width, 0, $x_pos, '', $tbl, 0, 1, 0, true, 'L', true);
    }

    // --- FINAL ACADEMIC SUMMARY BLOCK (Retained) ---

    // Calculate CGPA
    $cgpa = ($grand_grd_points_total > 0 && $grand_credit_hrs_total > 0)
                ? $grand_grd_points_total / $grand_credit_hrs_total
                : 0;

    PDF::SetY(PDF::GetY() + 8);

    $summary_html = '
    <style>
        .final-summary-box {
            border: 2px solid '.$primary_color.';
            font-family: helvetica;
            border-radius: 4px;
            overflow: hidden;
            width: 100%;
        }
        .summary-title-band {
            background-color: '.$primary_color.';
            color: white;
            font-size: 13pt;
            font-weight: 800;
            padding: 8px 12px;
            text-align: center;
        }
        .metric-container {
            background-color: white;
            padding: 15px 10px;
            text-align: center;
        }
        .metric-cell {
            border-right: 1px solid #DDDDDD;
            padding: 0 5px;
        }
        .metric-cell:last-child {
            border-right: none;
        }
        .metric-label-final {
            font-weight: bold;
            color: #555555;
            font-size: 8pt;
            display: block;
            margin-bottom: 5px;
        }
        .metric-value-lg {
            font-size: 24pt;
            font-weight: 900;
            color: '.$accent_color.';
            line-height: 1;
        }
        .metric-value-sm {
            font-size: 14pt;
            font-weight: bold;
            color: '.$primary_color.';
            line-height: 1;
        }
    </style>

    <div class="final-summary-box">
        <div class="summary-title-band">ACADEMIC CUMULATIVE SUMMARY</div>
        <table border="0" cellpadding="0" cellspacing="0" class="metric-container" style="width: 100%;">
            <tr>
                <td width="33%" class="metric-cell">
                    <span class="metric-label-final">TOTAL CREDITS EARNED:</span>
                    <span class="metric-value-sm">'.$grand_credit_hrs_total.'</span>
                </td>
                <td width="34%" class="metric-cell">
                    <span class="metric-label-final">TOTAL GRADE POINTS:</span>
                    <span class="metric-value-sm">'.number_format($grand_grd_points_total, 2).'</span>
                </td>
                <td width="33%">
                    <span class="metric-label-final">CUMULATIVE GPA (CGPA):</span>
                    <span class="metric-value-lg">'.number_format($cgpa, 2).'</span>
                </td>
            </tr>
        </table>
    </div>';

    // Write the Final Summary block
    PDF::writeHTMLCell($col_width, 0, $x_pos, '', $summary_html, 0, 1, 0, true, 'C', true);

    // --- PDF OUTPUT ---
    PDF::Output('UNOFFICIAL-EXAM-ASSESSMENT-REPORT-' . $student_id . '.pdf', 'I');
}


    // public function exam_assessment_report_pdf(Request $request, $id)
    // {
    //     $student_id = $id;
    //     //Trial
    //     //***SET HEADER***
    //     $userprofile = session()->get('userinfo');
    //     $login_username = $userprofile->emp_name;
    //     $data = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
    //     $data = fetchLowercaseResults($data);

    //     $std_name = $data->student_name;
    //     $image_blob = DB::table('students_pictures')
    //         ->where('student_id', $student_id)
    //         ->first();
    //     $image_blob = fetchLowercaseResults($image_blob);

    //     if (isset($image_blob)) {
    //         $std_pic = $image_blob->pic;
    //     } else {
    //         $std_pic = "";
    //     }

    //     PDF::setHeaderCallback(function ($pdf) use ($data, $std_pic, $login_username) {

    //         PDF::SetFont('times', 'B', 10);
    //         PDF::Text(70, 0, "UNOFFICIAL ASSESSMENT REPORT");
    //         PDF::line(70, 4, 132, 4);
    //         // Set font


    //         $userutl = public_path("/assets/images/payslip-logo.jpg");

    //         PDF::Image($userutl, 48, 2, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
    //         PDF::SetXY(0, 0);

    //         PDF::SetFont('times', 'B', 13);
    //         PDF::Text(67, 5, "HAMDARD UNIVERSITY");

    //         PDF::SetFont('times', '', 10);
    //         PDF::Text(67, 10, "" . $data->project . "");

    //         PDF::SetFont('times', '', 10);
    //         PDF::Text(67, 14, "" . $data->faculty . "");

    //         PDF::SetFont('times', '', 10);
    //         PDF::Text(67, 18, "" . $data->program . "");



    //         // PDF::Text(85, 24, "". isset($get_offer_data_forheading2[0]->exam_type) ? $get_offer_data_forheading2[0]->exam_type : '' ."");
    //         // PDF::Text(85, 30, "". isset($get_offer_data_forheading[0]->offer_type) ? $get_offer_data_forheading[0]->offer_type : '' .")");
    //         PDF::SetFont('times', 'B', 10);
    //         PDF::Text(1, 22, "Enrollment No: " . $data->reg_no . "");
    //         PDF::Text(1, 27, "Student ID:       (" . $data->student_id . ") ");

    //         if ($data->gender == "Female") {
    //             PDF::Text(43, 27, "" . $data->student_name . " D/O " . $data->father_name . "");
    //         } else {
    //             PDF::Text(43, 27, "" . $data->student_name . " S/O " . $data->father_name . "");
    //         }

    //         PDF::SetFont('times', '', 9);
    //         PDF::Text(145, 30, "From the Desk of:");
    //         PDF::SetFont('times', 'B', 9);
    //         PDF::Text(169, 30, $login_username);

    //         PDF::SetFont('times', 'B', 13);
    //         $pdf->Image('@' . $std_pic, 188, 10, 20, 20, '', '', '', false, 300, '', false, false, 0, false, false, false);

    //         $PgNo = "Page " . PDF::getAliasNumPage() . " of " . PDF::getAliasNbPages();
    //         PDF::SetFont('times', '', 9);
    //         PDF::Text(180, 2, " " . $PgNo . " ");

    //         PDF::SetFont('times', '', 9);
    //         PDF::Text(170, 6, " " . date('D d M Y') . "");

    //         PDF::SetFont('times', '', 9);
    //         PDF::Text(195, 6, "(" . date('h:m a') . ")");

    //         $pdf->SetY(-500);
    //         $pdf->SetFont('helvetica', 'I', 8);
    //         PDF::Cell(517, 1, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');


    //         $style = array(
    //             'border' => 0,
    //             'vpadding' => 'auto',
    //             'hpadding' => 'auto',
    //             'fgcolor' => array(0, 0, 0),
    //             'bgcolor' => false, //array(255,255,255)
    //             'module_width' => 1, // width of a single module in points
    //             'module_height' => 1 // height of a single module in points
    //         );
    //         $code = $data->student_id . '-' . $data->student_name;

    //         PDF::write2DBarcode($code, 'QRCODE,Q', 0, 2, 20, 20, $style, 'N');
    //     });

    //     //***SET Footer***
    //     PDF::setFooterCallback(function ($pdf) {
    //         $pdf->SetY(-15);
    //         PDF::SetFont('helvetica', 'B', 8);
    //         PDF::Text(1, 287, "Note: 1- This is a computer generated document and it does not require signature.");
    //         PDF::Text(9, 291, "2- If however, any clarification/error is observed must be brought to the notice of originator.");
    //     });
    //     //AR
    //     PDF::SetAuthor('HAMDARD UNIVERSITY');
    //     PDF::SetTitle('Student Exam Assessment Report');
    //     PDF::SetSubject('Student Exam Assessment Report');
    //     PDF::SetKeywords('TCPDF, PDF, example, test, guide');

    //     // set margins
    //     PDF::SetMargins(24, 60);
    //     // set auto page breaks
    //     PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

    //     // set image scale factor
    //     PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
    //     PDF::AddPage();

    //     PDF::SetFont('times', '', 7);

        
    //     $get_offertype_list = fetchLowercaseResults($get_offertype_list);

    //     $tbl_alignment = 35;
    //     $pageBreak = false;
    //     foreach ($get_offertype_list as $key => $data) {

    //         // if ($data->offer_type != null) {
    //         // NEW CODE
    //         if ($pageBreak) {
    //             PDF::AddPage(); // Add a page break
    //             $tbl_alignment = 35; // Reset the alignment for the new page
    //             $pageBreak = false;
    //         }
    //         // NEW CODE

    //         $tbl = '<table border="1">
    //     <tr style="background-color: #cccccc;height: 18px;">
    //             <th colspan="6"><b>' . $data->offer_type . '</b></th>
    //     </tr>
    //     <tr>
    //     <th align="start" style="width:55px;height:25px;"> <b>CCode</b></th>
    //     <th align="start" style="width:178px;"> <b>Course Title</b></th>
    //     <th align="center" style="width:32px;"><b>Cr Hrs</b></th>
    //     <th align="center" style="width:32px;"><b>Marks Obt</b></th>
    //     <th align="center" style="width:32px;"><b>Grade Obt</b></th>
    //     <th align="center" style="width:32px;"><b>Grd Points</b></th>
    //     </tr>';

    //         $std_exam_detail = DB::table('students_exams_history')
    //             ->join('courses', 'students_exams_history.course_id', '=', 'courses.course_id')
    //             ->select('students_exams_history.*')
    //             ->where('students_exams_history.student_id', $student_id)
    //             ->where('students_exams_history.offer_type', $data->offer_type)
    //             ->orderby('courses.course_title', 'ASC')
    //             ->get();
    //         $std_exam_detail = fetchLowercaseResults($std_exam_detail);

    //         $grd_points_total = 0;
    //         $credit_hrs_total = 0;
    //         $obtained_marks_total = 0;

    //         $per = 0;
    //         foreach ($std_exam_detail as $item) {

    //             $obtained_marks_total += $item->obtained_marks;
    //             $credit_hrs_total += $item->credit_hrs;
    //             $grd_points_total += $item->gpa * $item->credit_hrs;

    //             if ($item->course_id) {
    //                 $get_course_code = DB::table('courses')->where('course_id', $item->course_id)->first();
    //                 $get_course_code = fetchLowercaseResults($get_course_code);

    //                 $course_code = $get_course_code->course_code;
    //                 $course_title = $get_course_code->course_title;
    //             } else {
    //                 $course_code = "";
    //                 $course_title = "";
    //             }
    //             if ($grd_points_total != 0 && $credit_hrs_total != 0) {
    //                 $per = $grd_points_total / $credit_hrs_total;
    //             }

    //             $tbl .= '<tr>';
    //             $tbl .= '<td align="start" style="width:55px;height:12px;"> ' . $course_code . '</td>';
    //             $tbl .= '<td align="start" style="width:178px;"> ' . $course_title . '</td>';
    //             $tbl .= '<td align="center" style="width:32px;">' . $item->credit_hrs . '</td>';
    //             $tbl .= '<td align="center" style="width:32px;">' . $item->obtained_marks . '</td>';
    //             $tbl .= '<td align="center" style="width:32px;">' . $item->grade . '</td>';
    //             $tbl .= '<td align="center" style="width:32px;">' . number_format($item->gpa * $item->credit_hrs, 2) . '</td>';
    //             $tbl .= '</tr>';
    //         }
    //         // For
    //         $tbl .= '<tr>';
    //         $tbl .= '<td><b>Total</b></td>';
    //         $tbl .= '<td></td>';
    //         $tbl .= '<td><b>' . $credit_hrs_total . '</b></td>';
    //         $tbl .= '<td><b>' . $obtained_marks_total . '</b></td>';
    //         $tbl .= '<td></td>';
    //         $tbl .= '<td><b>' . number_format($grd_points_total, 2) . '</b></td>';
    //         $tbl .= '</tr>';

    //         $tbl .= '<tr>';
    //         $tbl .= '<td colspan="5" class="text-center"><b>Semester GPA</b></td>';
    //         $tbl .= '<td><b>' . number_format($per, 2) . '</b></td>';
    //         $tbl .= '</tr>';

    //         $tbl .= '</table>';

    //         if ($key == 0 || $key % 2 == 0) {
    //             PDF::writeHTMLCell(104, 8, 0, $tbl_alignment, $tbl, 0, 0, 0, true, 'C', true);
    //         } else {
    //             PDF::writeHTMLCell(104, 8, 105, $tbl_alignment, $tbl, 0, 0, 0, true, 'C', true);
    //             $tbl_alignment += 82;
    //         }

    //         // New Code
    //         // Check if the next iteration will go to a new page
    //         if ($key == 5) {
    //             $pageBreak = true;
    //         }
    //         // New Code
    //     }




    //     PDF::Output('UNOFFICIAL-ASSESSMENT-REPORT-' . $student_id . '.pdf', 'I');
    //     // Trial
    //     //        dd($student_id);
    //     // return view('student_center.exams.exam_assessment_report_pdf',compact('student_id'));
    // }

    //    *****************OBE Dashboard*************************************************
    public function obeDashboarrdView()
    {
        $data = "";
        $summary = [];
        $activity_wise = [];
        $plo_attainment_sem_wise = [];
        $semester = "";
        $subject_wise = [];
        $student_id = "";
        $offer = [];
        $mid = [];
        return view('student_center.exams.obe_dashboard', compact(
            'student_id',
            'data',
            'semester',
            'offer',
            'mid',
            'plo_attainment_sem_wise',
            'summary',
            'subject_wise'
        ));
    }
    public function obeDashboardList(Request $request)
    {
        // dd($offer);
        //    dd($request);
        $activity_wise = [];
        $data = "";
        $search_message = true;
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
        //            $request->search_student;
        //        dd($student_id);
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        if (isset($SubmitBtn)) {
            //     dd($request);
            $search_message = false;
            $student_id = $request->search_student;
            //            dd($request->search_student);
            // $data=StudentEnrollment::where('student_id',$request->search_student)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')

                ->where('student_id', $student_id)
                ->first();
            $data = fetchLowercaseResults($data);
        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        //    dd($data);
        $semester = DB::select("select
        distinct semester_id,
         (select semester_name from semesters where semester_id=a.semester_id) as Semester
        from students_pass_and_fail_exams a
        where a.student_id='" . $student_id . "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "')
                            )
        order by semester_id");

        $semester = fetchLowercaseResults($semester);

        $plo_attainment_sem_wise = DB::select("
    SELECT
        offer_type,
        plo_outcomes,
        IFNULL(ROUND(SUM(obtained_marks) / SUM(total_marks) * 100, 0), 0) AS PLO_Per
    FROM Individual_Student_PLO_Outcomes a
    WHERE student_id = ?
    GROUP BY offer_type, plo_outcomes
    ORDER BY
        SUBSTRING(offer_type, -4) DESC,
        offer_type,
        REPLACE(plo_outcomes, 'PLO-', '')
", [$student_id]);


        $plo_attainment_sem_wise = fetchLowercaseResults($plo_attainment_sem_wise);

        $summary = DB::select("
    SELECT plo_outcomes,
           IFNULL(ROUND(SUM(obtained_marks) / SUM(total_marks) * 100, 0), 0) AS plo_per,
           Grade,
           GPA
    FROM individual_student_plo_outcomes a
    JOIN class_code_grade_crieteria b ON a.class_code_id = b.class_code_id
    WHERE student_id = ?
      AND course_id IN (
          SELECT course_id
          FROM students_pass_exams
          WHERE student_id = ?
      )
    GROUP BY plo_outcomes, grade, gpa, min_grade, max_grade
    HAVING plo_per BETWEEN min_grade AND max_grade
    ORDER BY REPLACE(plo_outcomes, 'PLO-', '')
", [$student_id, $student_id]);

        $summary = fetchLowercaseResults($summary);


        $subject_wise = DB::select("
    SELECT
        a.offer_type,
        a.offer_no,
        c.course_title AS Course_title,
        MAX(CASE WHEN a.plo_outcomes = 'PLO-1' THEN a.obtained_per END) AS PLO1,
        MAX(CASE WHEN a.plo_outcomes = 'PLO-2' THEN a.obtained_per END) AS PLO2,
        MAX(CASE WHEN a.plo_outcomes = 'PLO-3' THEN a.obtained_per END) AS PLO3,
        MAX(CASE WHEN a.plo_outcomes = 'PLO-4' THEN a.obtained_per END) AS PLO4,
        MAX(CASE WHEN a.plo_outcomes = 'PLO-5' THEN a.obtained_per END) AS PLO5,
        MAX(CASE WHEN a.plo_outcomes = 'PLO-6' THEN a.obtained_per END) AS PLO6,
        MAX(CASE WHEN a.plo_outcomes = 'PLO-7' THEN a.obtained_per END) AS PLO7,
        MAX(CASE WHEN a.plo_outcomes = 'PLO-8' THEN a.obtained_per END) AS PLO8,
        MAX(CASE WHEN a.plo_outcomes = 'PLO-9' THEN a.obtained_per END) AS PLO9,
        MAX(CASE WHEN a.plo_outcomes = 'PLO-10' THEN a.obtained_per END) AS PLO10,
        MAX(CASE WHEN a.plo_outcomes = 'PLO-11' THEN a.obtained_per END) AS PLO11,
        MAX(CASE WHEN a.plo_outcomes = 'PLO-12' THEN a.obtained_per END) AS PLO12
    FROM individual_student_plo_outcomes a
    LEFT JOIN courses c ON c.course_id = a.course_id
    WHERE a.student_id = ?
    GROUP BY a.offer_type, a.offer_no, a.course_id, c.course_title
    ORDER BY RIGHT(a.offer_type, 4) DESC, c.course_title
", [$student_id]);


        $subject_wise = fetchLowercaseResults($subject_wise);
        // dd($subject_wise);
        $offer = DB::select("
    SELECT DISTINCT offer_type
    FROM Individual_Student_PLO_Outcomes
    WHERE student_id = ?
    ORDER BY substr(offer_type, -4) DESC, offer_type
", [$student_id]);
        $offer = fetchLowercaseResults($offer);

        return view('student_center.exams.obe_dashboard', compact(
            'student_id',
            'data',
            'semester',
            'activity_wise',
            'plo_attainment_sem_wise',
            'search_message',
            'show_all_view',
            'subject_wise',
            'summary',
            'offer'
        ));
    }
    public function appendrow_forobedetail(Request $request)
    {
        //        dd($request);
        $offer_no = $request->offer_no;

        $student_id = $request->student_id;

        $add = '';


        $plo_list = DB::select("
    SELECT DISTINCT
        b.plo_outcomes,
        CONCAT(
            (SELECT course_title FROM courses WHERE course_id = a.course_id),
            ' (Offer No ',
            a.offer_no,
            ') For ',
            b.plo_outcomes
        ) AS Subject
    FROM sessional_exams a
    JOIN clo_plo_attainment b ON a.activity_rowid = b.activity_rowid
    WHERE a.offer_no = ?
      AND a.student_id = ?
    ORDER BY b.plo_outcomes
", [$offer_no, $student_id]);
        $plo_list = fetchLowercaseResults($plo_list);

        $t_amount = 0;
        $all_cr = 0;
        $obt_mark = 0;
        $obtained_marks = 0;

        // Modern modal header with course info
        $course_info = DB::select("SELECT DISTINCT 
        (SELECT course_title FROM courses WHERE course_id = a.course_id) as course_title,
        (SELECT offer_type FROM course_offering WHERE offer_id = a.base_offer_id) as offer_type
        FROM student_course_registeration a 
        WHERE a.offer_no = '" . $offer_no . "' 
        AND a.student_id = '" . $student_id . "'");

        $course_info = fetchLowercaseResults($course_info);

        $course_title = isset($course_info[0]->course_title) ? $course_info[0]->course_title : 'N/A';
        $offer_type = isset($course_info[0]->offer_type) ? $course_info[0]->offer_type : 'N/A';

        $add .= '<div class="modal-header-modern">
                <div class="modal-header-content">
                    <div class="modal-header-icon">
                        <i class="material-icons-round">analytics</i>
                    </div>
                    <div>
                        <h5 class="modal-title-modern">CLO & PLO Attainment Details</h5>
                        <p class="modal-subtitle">' . $course_title . ' - ' . $offer_type . ' (Offer No: ' . $offer_no . ')</p>
                    </div>
                </div>
                <button type="button" class="close-modern" data-dismiss="modal" aria-label="Close">
                    <i class="material-icons-round">close</i>
                </button>
            </div>';

        $add .= '<div class="modal-body-modern">';

        foreach ($plo_list as $key => $value) {
            $add .= '<div class="plo-section-modern" data-aos="fade-up">';
            $add .= '<div class="plo-header-modern">
                    <i class="material-icons-round">track_changes</i>
                    <h6 class="plo-title">' . $value->subject . '</h6>
                 </div>';

            $add .= '<div class="table-responsive">';
            $add .= '<table class="table-modern table-detailed">';

            $add .= '<thead>
                    <tr>
                        <th>Exam Name</th>
                        <th>Activity Name</th>
                        <th>CLO</th>
                        <th>Bloom Level</th>
                        <th>Total Marks</th>
                        <th>Obtained Marks</th>
                        <th>Obtained %</th>
                        <th>Progress</th>
                    </tr>
                 </thead>
                 <tbody>';

            $obe_detail_list = DB::select("
    SELECT
        CONCAT(
            (SELECT course_title FROM courses WHERE course_id = a.course_id),
            ' (Offer No ',
            a.offer_no,
            ') For ',
            b.plo_outcomes
        ) AS Subject,
        (SELECT exam_title FROM sessional_exam_types WHERE sessional_exam_id = a.sessional_exam_id) AS Exam,
        a.offer_no,
        b.plo_outcomes,
        b.clo_outcomes,
        b.bloom_level,
        a.sub_activity AS Activity,
        a.obtained_marks,
        IFNULL(a.total_marks, 0) AS total_marks,
        ROUND(IFNULL(a.obtained_marks, 0) / a.total_marks * 100) AS obtained_per
    FROM sessional_exams a
    JOIN clo_plo_attainment b ON a.activity_rowid = b.activity_rowid
    WHERE a.offer_no = ?
      AND b.plo_outcomes = ?
      AND a.student_id = ?
    ORDER BY b.plo_outcomes, b.clo_outcomes, Exam
", [$offer_no, $value->plo_outcomes, $student_id]);

            $obe_detail_list = fetchLowercaseResults($obe_detail_list);

            $section_total = 0;
            $section_obtained = 0;

            foreach ($obe_detail_list as $item) {
                $section_total += $item->total_marks;
                $section_obtained += $item->obtained_marks;

                $progress_class = $item->obtained_per >= 80 ? 'progress-high' : ($item->obtained_per >= 60 ? 'progress-medium' : 'progress-low');

                $add .= '<tr class="activity-row">';
                $add .= '<td><span class="exam-badge">' . $item->exam . '</span></td>';
                $add .= '<td>' . $item->activity . '</td>';
                $add .= '<td><span class="clo-badge">' . $item->clo_outcomes . '</span></td>';
                $add .= '<td><span class="bloom-badge bloom-' . strtolower($item->bloom_level) . '">' . $item->bloom_level . '</span></td>';
                $add .= '<td class="text-center">' . $item->total_marks . '</td>';
                $add .= '<td class="text-center">' . $item->obtained_marks . '</td>';
                $add .= '<td class="text-center">' . $item->obtained_per . '%</td>';
                $add .= '<td>
                        <div class="progress-container">
                            <div class="progress-bar-modern ' . $progress_class . '" style="width: ' . $item->obtained_per . '%">
                                <span class="progress-text">' . $item->obtained_per . '%</span>
                            </div>
                        </div>
                     </td>';
                $add .= '</tr>';
            }

            $section_percentage = $section_total > 0 ? round(($section_obtained / $section_total) * 100) : 0;

            $add .= '<tr class="section-total-row">';
            $add .= '<td colspan="4" class="text-right"><strong>Section Total:</strong></td>';
            $add .= '<td class="text-center"><strong>' . number_format($section_total) . '</strong></td>';
            $add .= '<td class="text-center"><strong>' . number_format($section_obtained) . '</strong></td>';
            $add .= '<td class="text-center"><strong>' . $section_percentage . '%</strong></td>';
            $add .= '<td>
                    <div class="progress-container">
                        <div class="progress-bar-modern progress-total" style="width: ' . $section_percentage . '%">
                            <span class="progress-text">' . $section_percentage . '%</span>
                        </div>
                    </div>
                 </td>';
            $add .= '</tr>';

            $add .= '</tbody></table></div></div>';

            $t_amount += $section_total;
            $obt_mark += $section_obtained;
        }

        $overall_percentage = $t_amount > 0 ? round(($obt_mark / $t_amount) * 100) : 0;

        $add .= '<div class="overall-summary-modern" data-aos="fade-up">';
        $add .= '<div class="summary-header">';
        $add .= '<i class="material-icons-round">summarize</i>';
        $add .= '<h6>Overall Course Summary</h6>';
        $add .= '</div>';
        $add .= '<div class="summary-stats">';
        $add .= '<div class="stat-item">';
        $add .= '<div class="stat-value">' . number_format($t_amount) . '</div>';
        $add .= '<div class="stat-label">Total Marks</div>';
        $add .= '</div>';
        $add .= '<div class="stat-item">';
        $add .= '<div class="stat-value">' . number_format($obt_mark) . '</div>';
        $add .= '<div class="stat-label">Obtained Marks</div>';
        $add .= '</div>';
        $add .= '<div class="stat-item">';
        $add .= '<div class="stat-value">' . $overall_percentage . '%</div>';
        $add .= '<div class="stat-label">Overall Percentage</div>';
        $add .= '</div>';
        $add .= '</div>';
        $add .= '<div class="overall-progress">';
        $add .= '<div class="progress-container-large">';
        $add .= '<div class="progress-bar-modern progress-overall" style="width: ' . $overall_percentage . '%">';
        $add .= '<span class="progress-text-large">' . $overall_percentage . '% Overall Attainment</span>';
        $add .= '</div>';
        $add .= '</div>';
        $add .= '</div>';
        $add .= '</div>';

        $add .= '</div>'; // Close modal-body-modern

        return response()->json([
            'obe_detail_list' => $add
        ]);
    }

    public function ploAttainmentActivityWise(Request $request)
    {
        //        dd($request);

        $activity_wise = DB::select("
    SELECT 
        CONCAT(
            (SELECT course_title FROM courses WHERE course_id = a.course_id),
            ' (Offer No ',
            a.offer_no,
            ') For ',
            plo_outcomes
        ) AS Subject,
        (SELECT exam_title FROM sessional_exam_types WHERE sessional_exam_id = a.sessional_exam_id) AS Exam,
        a.offer_no,
        plo_outcomes,
        clo_outcomes,
        bloom_level,
        a.sub_activity AS Activity,
        a.obtained_marks,
        IFNULL(a.total_marks, 0) AS total_marks,
        ROUND(IFNULL(a.obtained_marks, 0) / a.total_marks * 100) AS obtained_per
    FROM sessional_exams a
    INNER JOIN clo_plo_attainment b ON a.activity_rowid = b.activity_rowid
    WHERE a.offer_no = ?
      AND a.student_id = ?
    ORDER BY plo_outcomes, clo_outcomes, Exam
", [$request->offer_no, $request->student_id]);

        $activity_wise = fetchLowercaseResults($activity_wise);

        //        dd($activity_wise);
        $data = "";
        $summary = [];
        $plo_attainment_sem_wise = [];
        $semester = "";
        $subject_wise = [];
        $student_id = "";
        $offer = [];
        $mid = [];
        $data = "";
        $search_message = true;
        $student_id = $request->input('search_student');
        //            $request->search_student;
        //        dd($student_id);
        if (isset($request->submitbtn)) {
            //     dd($request);
            $search_message = false;
            $student_id = $request->search_student;
            //            dd($request->search_student);
            // $data=StudentEnrollment::where('student_id',$request->search_student)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')

                ->where('student_id', $student_id)
                ->first();

            $data = fetchLowercaseResults($data);
        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        $plo = DB::select("select distinct(plo_outcomes) from clo_plo_attainment");

        $plo = fetchLowercaseResults($plo);

        return view('student_center.exams.obe_dashboard', compact(
            'student_id',
            'activity_wise',
            'data',
            'semester',
            'plo_attainment_sem_wise',
            'search_message',
            'show_all_view',
            'plo',
            'subject_wise',
            'summary',
            'offer'
        ));
        //        return redirect()->back()->with('success','Acticity Subject Wise');
    }
    //*******************************************************
    public function midtermAdmitcardView(Request $request)
    {
        $data = "";
        $semester = "";
        $student_id = "";
        $offer = [];
        $mid = [];
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
        // dd($student_id);
        // NEW WORK **START**

        $course_data_list = DB::table('student_course_registeration')
            ->select(DB::raw('SUM(amount) as amount'))
            ->where('student_id', $student_id)
            ->get();

        $course_data_list = fetchLowercaseResults($course_data_list);

        // dd($dummy2);
        $dummyloop = DB::select("
    SELECT
        transaction_Date,
        transaction_id,
        narration,
        semester_id,
        offer_Type,
        (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS class,
        detail_account_id,
        (SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = a.detail_account_id) AS account,
        dr,
        cr,
        SUM(IFNULL(dr, 0) - IFNULL(cr, 0)) OVER (
            ORDER BY semester_id, transaction_id, detail_account_id, narration, dr, cr
        ) AS balance
    FROM student_ledger a
    WHERE student_id = ?
      AND offer_Type IS NULL
    ORDER BY transaction_Date, semester_id, transaction_id, detail_account_id, narration, dr, cr
", [$student_id]);


        $dummyloop = fetchLowercaseResults($dummyloop);

        // dd($dummyloop);
        $dr_total = 0;
        $cr_total = 0;
        foreach ($dummyloop as $key => $value) {
            // $transactionDate = date('Y-m-d', strtotime($value->transaction_date));
            // if ($value->semester_id != $std_info->semester_id) {
            $dr_total += $value->dr;
            // }
            $cr_total += $value->cr;
        }

        $fee_due_payment = $dr_total - $cr_total + $course_data_list[0]->amount;

        $hostel_due_payment = DB::select("select NVL(SUM(CASE WHEN transaction_date < '" . date('Y-m' . '-01') . "' THEN dr ELSE 0 END), 0)-NVL(SUM(cr), 0) as hostel_due_payment from student_hostel_ledger where student_id='" . $student_id . "'");

        $hostel_due_payment = fetchLowercaseResults($hostel_due_payment);

        $transport_due_payment = DB::select("select NVL(SUM(CASE WHEN transaction_date < '" . date('Y-m' . '-01') . "' THEN dr ELSE 0 END), 0)-NVL(SUM(cr), 0) as transport_due_payment from student_transport_ledger where student_id='" . $student_id . "'");

        $transport_due_payment = fetchLowercaseResults($transport_due_payment);


        $installment_v_due_payment = DB::select("select nvl(sum(dr),0)-nvl(sum(cr),0) as installment_due_payment from students_installment_v where student_id='" . $student_id . "'");
        $installment_v_due_payment = fetchLowercaseResults($installment_v_due_payment);

        $balance_total = 0;
        if ($fee_due_payment > 0 || $hostel_due_payment[0]->hostel_due_payment > 0 || $transport_due_payment[0]->transport_due_payment > 0) {
            $course_registeration_btn_show = false;
            $balance_total = $fee_due_payment + $hostel_due_payment[0]->hostel_due_payment + $transport_due_payment[0]->transport_due_payment + $installment_v_due_payment[0]->installment_due_payment;
        }

        $mid = DB::select("
    SELECT
        a.OFFER_NO,
        a.student_id,
        (SELECT class_code_id FROM students_enrollment WHERE student_id = a.student_id) AS class_code_id,
        a.course_id,
        a.base_course_id,
        b.exam_id AS exam_id,
        (SELECT exam_type FROM examtimetable_header WHERE exam_id = b.exam_id) AS Exam_type,
        a.offer_id,
        a.base_offer_id,
        CONCAT(
            (SELECT offer_type FROM course_offering WHERE offer_id = a.base_offer_id),
            ' (',
            (SELECT exam_type FROM examtimetable_header WHERE exam_id = b.exam_id),
            ')'
        ) AS Offer_type,
        a.TRANS_DATE,
        (SELECT course_title FROM courses WHERE course_id = a.course_id) AS course_title,
        (SELECT credit_hrs FROM courses WHERE course_id = a.course_id) AS CrHrs,
        (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS Semester,
        (SELECT emp_name FROM employees WHERE emp_id = (SELECT emp_id FROM course_offering_detail WHERE offer_no = a.offer_no)) AS Lecturar,
        CASE
            WHEN b.status_for_student = 'Show' AND b.mid_final = 'Mid Term' THEN b.exam_date
            ELSE NULL
        END AS exam_date,
        CASE
            WHEN b.status_for_student = 'Show' AND b.mid_final = 'Mid Term' THEN DAYNAME(b.exam_date)
            ELSE NULL
        END AS Exam_Day,
        CASE
            WHEN b.status_for_student = 'Show' AND b.mid_final = 'Mid Term' THEN b.exam_time
            ELSE NULL
        END AS Exam_Time,
        CASE
            WHEN b.status_for_student = 'Show' AND b.mid_final = 'Mid Term' THEN a.student_exam_room
            ELSE NULL
        END AS exam_room,
        CASE
            WHEN (SELECT status FROM std_teacher_evaluation_status WHERE student_id = a.student_id AND offer_no = a.offer_no) = 'Y' THEN 'v'
            ELSE 'x'
        END AS TE,
        CASE
            WHEN (SELECT status FROM std_course_evaluation_status WHERE student_id = a.student_id AND offer_no = a.offer_no) = 'Y' THEN 'v'
            ELSE 'x'
        END AS CE,
        CASE
            WHEN (SELECT status FROM std_teacher_evaluation_status WHERE student_id = a.student_id AND offer_no = a.offer_no) = 'Y'
                 AND (SELECT status FROM std_course_evaluation_status WHERE student_id = a.student_id AND offer_no = a.offer_no) = 'Y'
            THEN 'black'
            ELSE 'red'
        END AS the_color,
        IFNULL(a.Mid_admitcard_Status, 'N') AS Mid,
        CASE
            WHEN IFNULL(a.Mid_admitcard_Status, 'N') = 'N' 
                 AND b.exam_date IS NOT NULL 
                 AND b.exam_time IS NOT NULL 
                 AND b.status_for_student = 'Show' 
                 AND b.mid_final = 'Mid Term' 
                 AND ? <= 0 THEN 'Issue'
            ELSE NULL
        END AS Issue,
        a.mid_admitcard_user,
        CASE
            WHEN IFNULL(a.Mid_admitcard_Status, 'N') <> 'N' THEN 'Print'
            ELSE NULL
        END AS PrintS
    FROM STUDENT_COURSE_Reg_Report a
    LEFT JOIN examtimetable b ON a.offer_no = b.offer_no
    WHERE a.student_id = ?
      AND a.base_offer_id IN (SELECT offer_id FROM active_offerings)
    ORDER BY a.base_offer_id DESC, exam_date
", [$balance_total, $student_id]);


        $mid = fetchLowercaseResults($mid);

        $mid_with_balance = DB::select("
    SELECT
        a.OFFER_NO,
        a.student_id,
        (SELECT class_code_id FROM students_enrollment WHERE student_id = a.student_id) AS class_code_id,
        a.course_id,
        a.base_course_id,
        b.exam_id AS exam_id,
        (SELECT exam_type FROM examtimetable_header WHERE exam_id = b.exam_id) AS Exam_type,
        a.offer_id,
        a.base_offer_id,
        CONCAT(
            (SELECT offer_type FROM course_offering WHERE offer_id = a.base_offer_id),
            ' (',
            (SELECT exam_type FROM examtimetable_header WHERE exam_id = b.exam_id),
            ')'
        ) AS Offer_type,
        a.TRANS_DATE,
        (SELECT course_title FROM courses WHERE course_id = a.course_id) AS course_title,
        (SELECT credit_hrs FROM courses WHERE course_id = a.course_id) AS CrHrs,
        (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS Semester,
        (SELECT emp_name FROM employees WHERE emp_id = (SELECT emp_id FROM course_offering_detail WHERE offer_no = a.offer_no)) AS Lecturar,
        CASE
            WHEN b.status_for_student = 'Show' AND b.mid_final = 'Mid Term' THEN b.exam_date
            ELSE NULL
        END AS exam_date,
        CASE
            WHEN b.status_for_student = 'Show' AND b.mid_final = 'Mid Term' THEN DAYNAME(b.exam_date)
            ELSE NULL
        END AS Exam_Day,
        CASE
            WHEN b.status_for_student = 'Show' AND b.mid_final = 'Mid Term' THEN b.exam_time
            ELSE NULL
        END AS Exam_Time,
        CASE
            WHEN b.status_for_student = 'Show' AND b.mid_final = 'Mid Term' THEN a.student_exam_room
            ELSE NULL
        END AS exam_room,
        CASE
            WHEN (SELECT status FROM std_teacher_evaluation_status WHERE student_id = a.student_id AND offer_no = a.offer_no) = 'Y' THEN 'v'
            ELSE 'x'
        END AS TE,
        CASE
            WHEN (SELECT status FROM std_course_evaluation_status WHERE student_id = a.student_id AND offer_no = a.offer_no) = 'Y' THEN 'v'
            ELSE 'x'
        END AS CE,
        CASE
            WHEN (SELECT status FROM std_teacher_evaluation_status WHERE student_id = a.student_id AND offer_no = a.offer_no) = 'Y'
                 AND (SELECT status FROM std_course_evaluation_status WHERE student_id = a.student_id AND offer_no = a.offer_no) = 'Y'
            THEN 'black'
            ELSE 'red'
        END AS the_color,
        IFNULL(a.Mid_admitcard_Status, 'N') AS Mid,
        CASE
            WHEN IFNULL(a.Mid_admitcard_Status, 'N') = 'N' 
                 AND b.exam_date IS NOT NULL 
                 AND b.exam_time IS NOT NULL 
                 AND b.status_for_student = 'Show' 
                 AND b.mid_final = 'Mid Term' THEN 'Issue'
            ELSE NULL
        END AS Issue,
        a.mid_admitcard_user,
        CASE
            WHEN IFNULL(a.Mid_admitcard_Status, 'N') <> 'N' THEN 'Print'
            ELSE NULL
        END AS PrintS
    FROM STUDENT_COURSE_Reg_Report a
    LEFT JOIN examtimetable b ON a.offer_no = b.offer_no
    WHERE a.student_id = ?
      AND a.base_offer_id IN (SELECT offer_id FROM active_offerings)
    ORDER BY a.base_offer_id DESC, exam_date
", [$student_id]);


        $mid_with_balance = fetchLowercaseResults($mid_with_balance);

        $mid_cancel = DB::select("
    SELECT
        a.OFFER_NO,
        a.student_id,
        (SELECT class_code_id FROM students_enrollment WHERE student_id = a.student_id) AS class_code_id,
        a.course_id,
        a.base_course_id,
        b.exam_id AS exam_id,
        (SELECT exam_type FROM examtimetable_header WHERE exam_id = b.exam_id) AS Exam_type,
        a.offer_id,
        a.base_offer_id,
        CONCAT(
            (SELECT offer_type FROM course_offering WHERE offer_id = a.base_offer_id),
            ' (',
            (SELECT exam_type FROM examtimetable_header WHERE exam_id = b.exam_id),
            ')'
        ) AS Offer_type,
        a.TRANS_DATE,
        (SELECT course_title FROM courses WHERE course_id = a.course_id) AS course_title,
        (SELECT credit_hrs FROM courses WHERE course_id = a.course_id) AS CrHrs,
        (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS Semester,
        (SELECT emp_name FROM employees WHERE emp_id = (SELECT emp_id FROM course_offering_detail WHERE offer_no = a.offer_no)) AS Lecturar,
        CASE
            WHEN b.status_for_student = 'Show' AND b.mid_final = 'Mid Term' THEN b.exam_date
            ELSE NULL
        END AS exam_date,
        CASE
            WHEN b.status_for_student = 'Show' AND b.mid_final = 'Mid Term' THEN DAYNAME(b.exam_date)
            ELSE NULL
        END AS Exam_Day,
        CASE
            WHEN b.status_for_student = 'Show' AND b.mid_final = 'Mid Term' THEN b.exam_time
            ELSE NULL
        END AS Exam_Time,
        CASE
            WHEN b.status_for_student = 'Show' AND b.mid_final = 'Mid Term' THEN a.student_exam_room
            ELSE NULL
        END AS exam_room,
        CASE
            WHEN (SELECT status FROM std_teacher_evaluation_status WHERE student_id = a.student_id AND offer_no = a.offer_no) = 'Y' THEN 'v'
            ELSE 'x'
        END AS TE,
        CASE
            WHEN (SELECT status FROM std_course_evaluation_status WHERE student_id = a.student_id AND offer_no = a.offer_no) = 'Y' THEN 'v'
            ELSE 'x'
        END AS CE,
        CASE
            WHEN (SELECT status FROM std_teacher_evaluation_status WHERE student_id = a.student_id AND offer_no = a.offer_no) = 'Y'
                 AND (SELECT status FROM std_course_evaluation_status WHERE student_id = a.student_id AND offer_no = a.offer_no) = 'Y'
            THEN 'black'
            ELSE 'red'
        END AS the_color,
        IFNULL(a.Mid_admitcard_Status, 'N') AS Mid,
        CASE
            WHEN IFNULL(a.Mid_admitcard_Status, 'N') = 'N' 
                 AND b.exam_date IS NOT NULL 
                 AND b.exam_time IS NOT NULL 
                 AND b.status_for_student = 'Show' 
                 AND b.mid_final = 'Mid Term' THEN 'Issue'
            ELSE NULL
        END AS Issue,
        a.mid_admitcard_user,
        CASE
            WHEN IFNULL(a.Mid_admitcard_Status, 'N') = 'Y' THEN 'Cancel'
            ELSE NULL
        END AS Cancel,
        CASE
            WHEN IFNULL(a.Mid_admitcard_Status, 'N') <> 'N' THEN 'Print'
            ELSE NULL
        END AS PrintS
    FROM STUDENT_COURSE_Reg_Report a
    LEFT JOIN examtimetable b ON a.offer_no = b.offer_no
    WHERE a.student_id = ?
      AND a.base_offer_id IN (SELECT offer_id FROM active_offerings)
    ORDER BY a.base_offer_id DESC, exam_date
", [$student_id]);


        $mid_cancel = fetchLowercaseResults($mid_cancel);

        $offer = DB::select("
    SELECT DISTINCT
        a.base_offer_id,
        b.exam_id,
        CONCAT(
            (SELECT offer_type FROM course_offering WHERE offer_id = a.base_offer_id),
            ' (',
            (SELECT exam_type FROM examtimetable_header WHERE exam_id = b.exam_id),
            ')'
        ) AS Offer_type
    FROM STUDENT_COURSE_Reg_Report a
    LEFT JOIN examtimetable b ON a.offer_no = b.offer_no
    WHERE a.student_id = ?
      AND a.base_offer_id IN (SELECT offer_id FROM active_offerings)
    ORDER BY Offer_type DESC
", [$student_id]);


        $offer = fetchLowercaseResults($offer);

        // dd($offer);
        $data = "";
        $search_message = true;
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        // if (isset( $SubmitBtn)) {
        //     dd($request);
        $search_message = false;
        // $student_id = $request->search_student;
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
        $semester = DB::select("select
        distinct semester_id,
         (select semester_name from semesters where semester_id=a.semester_id) as Semester
        from students_pass_and_fail_exams a
        where a.student_id='" . $student_id . "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "')
                            )
        order by semester_id");

        $semester = fetchLowercaseResults($semester);

        // dd($show_all_view);
        return view('student_center.exams.midterm_admitcard')->with(['mid' => $mid, 'mid_cancel' => $mid_cancel, 'mid_with_balance' => $mid_with_balance, 'offer' => $offer, 'semester' => $semester, 'data' => $data, 'student_id' => $student_id, 'show_all_view' => $show_all_view, 'search_message' => $search_message, 'balance_total' => $balance_total]);
    }
    //     public function midtermAdmitcard(Request $request)
    //     {
    //         $this->SearchStudentRequestSession($request);
    //         $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
    //         $searchStudent = session('search_student');
    //         $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
    //         // NEW WORK **START**

    //         $course_data_list = DB::table('student_course_registeration')
    //             ->select(DB::raw('SUM(amount) as amount'))
    //             ->where('student_id', $student_id)
    //             // ->where('base_offer_id','!=', $course_offering_info->offer_id)
    //             // ->whereDate('trans_date', '<', date('Y-m') . '-01')

    //             ->get();
    //         // dd($dummy2);
    //         $dummyloop = DB::select(
    //             "select
    // transaction_Date,transaction_id,narration,
    // semester_id,
    // offer_Type,
    // (select semester_name from semesters where semester_id=a.semester_id)
    // as class,
    // detail_account_id,
    // (select detail_account_title from detail_chart_of_accounts
    // where detail_account_id=a.detail_account_id) as account,
    // dr,
    // cr,
    // sum(nvl(dr,0)-nvl(cr,0)) over (order by
    // semester_id,transaction_id,detail_account_id,narration,dr,cr) as balance
    // from student_ledger a
    // where student_id='" .
    //                 $student_id .
    //                 "' and offer_Type is null
    // order by transaction_Date,semester_id,transaction_id,detail_account_id,narration,dr,cr",
    //         );




    //         // dd($dummyloop);
    //         $dr_total = 0;
    //         $cr_total = 0;
    //         foreach ($dummyloop as $key => $value) {
    //             // $transactionDate = date('Y-m-d', strtotime($value->transaction_date));
    //             // if ($value->semester_id != $std_info->semester_id) {
    //             $dr_total += $value->dr;
    //             // }
    //             $cr_total += $value->cr;
    //         }

    //         $fee_due_payment = $dr_total - $cr_total + $course_data_list[0]->amount;
    //         // } else {
    //         //     $fee_due_payment=0;
    //         // }

    //         // Trial
    //         // OLD START
    //         // and transaction_date<'" . date('Y-m'.'-01') . "'
    //         // $hostel_due_payment = DB::select("select nvl(sum(dr),0)-nvl(sum(cr),0) as hostel_due_payment from student_hostel_ledger where student_id='" . $student_id . "'");
    //         // $transport_due_payment = DB::select("select nvl(sum(dr),0)-nvl(sum(cr),0) as transport_due_payment from student_transport_ledger where student_id='" . $student_id . "'");
    //         $hostel_due_payment = DB::select("select NVL(SUM(CASE WHEN transaction_date < '" . date('Y-m' . '-01') . "' THEN dr ELSE 0 END), 0)-NVL(SUM(cr), 0) as hostel_due_payment from student_hostel_ledger where student_id='" . $student_id . "'");
    //         $transport_due_payment = DB::select("select NVL(SUM(CASE WHEN transaction_date < '" . date('Y-m' . '-01') . "' THEN dr ELSE 0 END), 0)-NVL(SUM(cr), 0) as transport_due_payment from student_transport_ledger where student_id='" . $student_id . "'");

    //         // ====Transport Minus Current Month Amount Conditon===


    //         //   $transport_due_payment = DB::select("select NVL(SUM(CASE WHEN transaction_date != '2024-02-01' THEN 0 ELSE dr END), 0)-NVL(SUM(cr), 0) as transport_due_payment from student_transport_ledger where student_id='" . $student_id . "'");

    //         // OLD END
    //         $installment_v_due_payment = DB::select("select nvl(sum(dr),0)-nvl(sum(cr),0) as installment_due_payment from students_installment_v where student_id='" . $student_id . "'");

    //         $balance_total = 0;
    //         if ($fee_due_payment > 0 || $hostel_due_payment[0]->hostel_due_payment > 0 || $transport_due_payment[0]->transport_due_payment > 0) {
    //             $course_registeration_btn_show = false;
    //             $balance_total = $fee_due_payment + $hostel_due_payment[0]->hostel_due_payment + $transport_due_payment[0]->transport_due_payment + $installment_v_due_payment[0]->installment_due_payment;
    //         }

    //         // dd($balance_total);
    //         // NEW WORK **END**

    //         $mid = DB::select("select
    //         a.OFFER_NO,
    //         a.student_id,
    //         (select class_code_id from students_enrollment where student_id=a.student_id) as class_code_id,
    //         a.course_id,
    //         a.base_course_id,
    //         b.exam_id as exam_id,
    //         (select exam_type from examtimetable_header where exam_id=b.exam_id) as Exam_type,
    //         offer_id,
    //         base_offer_id,
    //         (select offer_type from course_offering where offer_id=a.base_offer_id)||' ('||
    //         (select exam_type from examtimetable_header where exam_id=b.exam_id)||')' as Offer_type,
    //         TRANS_DATE,
    //         (select course_title from courses where course_id=a.course_id) course_title,
    //         (select credit_hrs from courses where course_id=a.course_id) as CrHrs,
    //         (select semester_name from semesters where semester_id=a.semester_id) as Semester,
    //         (select emp_name from employees where emp_id=(select emp_id from course_offering_detail where offer_no=a.offer_no)) Lecturar,
    //         case
    //             when ('Show','Mid Term')=(select distinct status_for_student,mid_final from examtimetable_header where exam_id=b.exam_id)  then
    //                   b.exam_Date
    //             else
    //                   null
    //         end exam_date,
    //         case
    //             when ('Show','Mid Term')=(select distinct status_for_student,mid_final from examtimetable_header where exam_id=b.exam_id)  then
    //                to_char(b.exam_date,'Day')
    //              else
    //                null
    //         end Exam_Day,
    //         case
    //             when ('Show','Mid Term')=(select distinct status_for_student,mid_final from examtimetable_header where exam_id=b.exam_id)  then
    //                 b.exam_time
    //               else
    //                  null
    //         end Exam_Time,
    //         case
    //             when ('Show','Mid Term')=(select distinct status_for_student,mid_final from examtimetable_header where exam_id=b.exam_id)  then
    //                student_exam_room
    //           else
    //               null
    //         end exam_room,
    //         case
    //          when std_teacher_evaluation_status(a.student_id,a.offer_no)='Y' then
    //               'v'
    //          else
    //               'x'
    //         end TE,
    //         case
    //          when std_course_evaluation_status(a.student_id,a.offer_no)='Y' then
    //               'v'
    //         else
    //               'x'
    //         end CE,
    //         case
    //          when std_teacher_evaluation_status(a.student_id,a.offer_no)='Y'
    //               and std_course_evaluation_status(a.student_id,a.offer_no)='Y' then

    //              'black'
    //          else
    //                'red'
    //         end the_color,
    //         nvl(Mid_admitcard_Status,'N') as Mid,
    //         case
    //           when nvl(Mid_admitcard_Status,'N')='N' and b.exam_date is not null and b.exam_time is not null
    //                and 'Show'=(select distinct status_for_student from examtimetable_header where exam_id=b.exam_id)
    //                and ('Show','Mid Term')=(select distinct status_for_student,mid_final from examtimetable_header where exam_id=b.exam_id)
    //                and  '" . $balance_total . "'<=0 then
    //                'Issue'
    //           else
    //                 null
    //         end Issue,
    //         mid_admitcard_user,
    //         case
    //           when nvl(Mid_admitcard_Status,'N')<>'N' then
    //                'Print'
    //           else
    //                 null
    //         end PrintS
    //         from STUDENT_COURSE_Reg_Report a,examtimetable b
    //         where a.offer_no=b.offer_no(+)
    //         and student_id='" . $student_id . "'
    //         and base_offer_id in (select offer_id from active_offerings)
    //         order by base_offer_id desc,exam_date");

    //         // dd($mid);

    //         $mid_with_balance = DB::select("select
    //         a.OFFER_NO,
    //         a.student_id,
    //         (select class_code_id from students_enrollment where student_id=a.student_id) as class_code_id,
    //         a.course_id,
    //         a.base_course_id,
    //         b.exam_id as exam_id,
    //         (select exam_type from examtimetable_header where exam_id=b.exam_id) as Exam_type,
    //         offer_id,
    //         base_offer_id,
    //         (select offer_type from course_offering where offer_id=a.base_offer_id)||' ('||
    //         (select exam_type from examtimetable_header where exam_id=b.exam_id)||')' as Offer_type,
    //         TRANS_DATE,
    //         (select course_title from courses where course_id=a.course_id) course_title,
    //         (select credit_hrs from courses where course_id=a.course_id) as CrHrs,
    //         (select semester_name from semesters where semester_id=a.semester_id) as Semester,
    //         (select emp_name from employees where emp_id=(select emp_id from course_offering_detail where offer_no=a.offer_no)) Lecturar,
    //         case
    //             when ('Show','Mid Term')=(select distinct status_for_student,mid_final from examtimetable_header where exam_id=b.exam_id)  then
    //                   b.exam_Date
    //             else
    //                   null
    //         end exam_date,
    //         case
    //             when ('Show','Mid Term')=(select distinct status_for_student,mid_final from examtimetable_header where exam_id=b.exam_id)  then
    //                to_char(b.exam_date,'Day')
    //              else
    //                null
    //         end Exam_Day,
    //         case
    //             when ('Show','Mid Term')=(select distinct status_for_student,mid_final from examtimetable_header where exam_id=b.exam_id)  then
    //                 b.exam_time
    //               else
    //                  null
    //         end Exam_Time,
    //         case
    //             when ('Show','Mid Term')=(select distinct status_for_student,mid_final from examtimetable_header where exam_id=b.exam_id)  then
    //                student_exam_room
    //           else
    //               null
    //         end exam_room,
    //         case
    //          when std_teacher_evaluation_status(a.student_id,a.offer_no)='Y' then
    //               'v'
    //          else
    //               'x'
    //         end TE,
    //         case
    //          when std_course_evaluation_status(a.student_id,a.offer_no)='Y' then
    //               'v'
    //         else
    //               'x'
    //         end CE,
    //         case
    //          when std_teacher_evaluation_status(a.student_id,a.offer_no)='Y'
    //               and std_course_evaluation_status(a.student_id,a.offer_no)='Y' then

    //              'black'
    //          else
    //                'red'
    //         end the_color,
    //         nvl(Mid_admitcard_Status,'N')   as Mid,
    //         case
    //           when nvl(Mid_admitcard_Status,'N')='N' and b.exam_date is not null and b.exam_time is not null
    //                and 'Show'=(select distinct status_for_student from examtimetable_header where exam_id=b.exam_id)
    //                and ('Show','Mid Term')=(select distinct status_for_student,mid_final from examtimetable_header where exam_id=b.exam_id)
    //                 then
    //                'Issue'
    //           else
    //                 null
    //         end Issue,
    //         mid_admitcard_user,
    //         case
    //           when nvl(Mid_admitcard_Status,'N')<>'N' then
    //                'Print'
    //           else
    //                 null
    //         end PrintS
    //         from STUDENT_COURSE_Reg_Report a,examtimetable b
    //         where a.offer_no=b.offer_no(+)
    //         and student_id='" . $student_id . "'
    //         and base_offer_id in (select offer_id from active_offerings)
    //         order by base_offer_id desc,exam_date");

    //         // dd($mid_with_balance);

    //         $mid_cancel = DB::select("select
    //         a.OFFER_NO,
    //         a.student_id,
    //         (select class_code_id from students_enrollment where student_id=a.student_id) as class_code_id,
    //         a.course_id,
    //         a.base_course_id,
    //         b.exam_id as exam_id,
    //         (select exam_type from examtimetable_header where exam_id=b.exam_id) as Exam_type,
    //         offer_id,
    //         base_offer_id,
    //         (select offer_type from course_offering where offer_id=a.base_offer_id)||' ('||
    //         (select exam_type from examtimetable_header where exam_id=b.exam_id)||')' as Offer_type,
    //         TRANS_DATE,
    //         (select course_title from courses where course_id=a.course_id) course_title,
    //         (select credit_hrs from courses where course_id=a.course_id) as CrHrs,
    //         (select semester_name from semesters where semester_id=a.semester_id) as Semester,
    //         (select emp_name from employees where emp_id=(select emp_id from course_offering_detail where offer_no=a.offer_no)) Lecturar,
    //         case
    //             when ('Show','Mid Term')=(select distinct status_for_student,mid_final from examtimetable_header where exam_id=b.exam_id)  then
    //                   b.exam_Date
    //             else
    //                   null
    //         end exam_date,
    //         case
    //             when ('Show','Mid Term')=(select distinct status_for_student,mid_final from examtimetable_header where exam_id=b.exam_id)  then
    //                to_char(b.exam_date,'Day')
    //              else
    //                null
    //         end Exam_Day,
    //         case
    //             when ('Show','Mid Term')=(select distinct status_for_student,mid_final from examtimetable_header where exam_id=b.exam_id)  then
    //                 b.exam_time
    //               else
    //                  null
    //         end Exam_Time,
    //         case
    //             when ('Show','Mid Term')=(select distinct status_for_student,mid_final from examtimetable_header where exam_id=b.exam_id)  then
    //                student_exam_room
    //           else
    //               null
    //         end exam_room,
    //         case
    //          when std_teacher_evaluation_status(a.student_id,a.offer_no)='Y' then
    //               'v'
    //          else
    //               'x'
    //         end TE,
    //         case
    //          when std_course_evaluation_status(a.student_id,a.offer_no)='Y' then
    //               'v'
    //         else
    //               'x'
    //         end CE,
    //         case
    //          when std_teacher_evaluation_status(a.student_id,a.offer_no)='Y'
    //               and std_course_evaluation_status(a.student_id,a.offer_no)='Y' then

    //              'black'
    //          else
    //                'red'
    //         end the_color,
    //         nvl(Mid_admitcard_Status,'N')   as Mid,
    //         case
    //           when nvl(Mid_admitcard_Status,'N')='N' and b.exam_date is not null and b.exam_time is not null
    //                and 'Show'=(select distinct status_for_student from examtimetable_header where exam_id=b.exam_id)
    //                and ('Show','Mid Term')=(select distinct status_for_student,mid_final from examtimetable_header where exam_id=b.exam_id)
    //                 then
    //                'Issue'
    //           else
    //                 null
    //         end Issue,
    //         mid_admitcard_user,
    //         case
    //         when nvl(Mid_admitcard_Status,'N')='Y' then
    //                 'Cancel'
    //         else
    //                 null
    //         end Cancel,
    //         case
    //           when nvl(Mid_admitcard_Status,'N')<>'N' then
    //                'Print'
    //           else
    //                 null
    //         end PrintS
    //         from STUDENT_COURSE_Reg_Report a,examtimetable b
    //         where a.offer_no=b.offer_no(+)
    //         and student_id='" . $student_id . "'
    //         and base_offer_id in (select offer_id from active_offerings)
    //         order by base_offer_id desc,exam_date");

    //         $offer = DB::select("SELECT DISTINCT
    //         base_offer_id,
    //         b.exam_id,
    //         (select offer_type from course_offering where offer_id=a.base_offer_id)||' ('||
    //         (select exam_type from examtimetable_header where exam_id=b.exam_id)||')' as  Offer_type
    //         FROM STUDENT_COURSE_Reg_Report a,examtimetable b
    //         WHERE a.offer_no=b.offer_no(+)
    //         AND student_id='" . $student_id . "'
    //         AND base_offer_id IN (SELECT offer_id FROM active_offerings)
    //         ORDER BY Offer_type DESC");

    //         // dd($offer);
    //         $data = "";
    //         $search_message = true;
    //         $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
    //         if (isset($SubmitBtn)) {
    //             //     dd($request);
    //             $search_message = false;
    //             $student_id = $request->search_student;
    //             // $data=StudentEnrollment::where('student_id',$student_id)->first();
    //             $emp_id = Auth::user()->emp_id;
    //             $data = DB::table('students_enrollment_report')

    //                 ->where('student_id', $student_id)
    //                 ->first();
    //         }

    //         if ($data != "") {
    //             $show_all_view = true;
    //         } else {
    //             $show_all_view = false;
    //         }
    //         $semester = DB::select("select
    //         distinct semester_id,
    //          (select semester_name from semesters where semester_id=a.semester_id) as Semester
    //         from students_pass_and_fail_exams a
    //         where a.student_id='" . $student_id . "'
    //         and offer_type not in (select offer_type from temporary_not_showing_result
    //                              where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "')
    //                             )
    //         order by semester_id");

    //         // dd($show_all_view);
    //         return view('student_center.exams.midterm_admitcard')->with(['mid' => $mid, 'mid_cancel' => $mid_cancel, 'mid_with_balance' => $mid_with_balance, 'offer' => $offer, 'semester' => $semester, 'data' => $data, 'student_id' => $student_id, 'show_all_view' => $show_all_view, 'search_message' => $search_message, 'balance_total' => $balance_total]);
    //     }

    public function midtermAdmitcard(Request $request)
    {
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;

        // --- course_data_list (sum of amounts) ---
        $course_data_row = DB::table('student_course_registeration')
            ->selectRaw('COALESCE(SUM(amount),0) as amount')
            ->where('student_id', $student_id)
            ->first();
        $course_data_row = fetchLowercaseResults($course_data_row);

        $course_amount = $course_data_row->amount ?? 0;

        // --- ledger details (converted from Oracle analytic to simplified list) ---
        // note: MySQL supports window functions, but the original used NVL and window SUM; 
        // here you were only iterating dr/cr totals later so we can keep the raw rows:
        $dummyloop = DB::select("
        SELECT
            transaction_date,
            transaction_id,
            narration,
            semester_id,
            offer_type,
            (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS class,
            detail_account_id,
            (SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = a.detail_account_id) AS account,
            dr,
            cr
        FROM student_ledger a
        WHERE student_id = ?
          AND (offer_type IS NULL OR offer_type = '')
        ORDER BY transaction_date, semester_id, transaction_id, detail_account_id, narration, dr, cr
    ", [$student_id]);

        $dummyloop = fetchLowercaseResults($dummyloop);

        $dr_total = 0;
        $cr_total = 0;
        foreach ($dummyloop as $value) {
            // ensure numeric
            $dr_total += floatval($value->dr ?? 0);
            $cr_total += floatval($value->cr ?? 0);
        }

        $fee_due_payment = $dr_total - $cr_total + $course_amount;

        // hostel and transport due payments (converted NVL logic to IFNULL + conditional sums)
        $first_of_month = date('Y-m') . '-01';
        $hostel_due_row = DB::selectOne("
        SELECT
          IFNULL(SUM(CASE WHEN transaction_date < ? THEN dr ELSE 0 END),0)
          - IFNULL(SUM(cr),0) AS hostel_due_payment
        FROM student_hostel_ledger
        WHERE student_id = ?
    ", [$first_of_month, $student_id]);

        $hostel_due_row = fetchLowercaseResults($hostel_due_row);

        $hostel_due_payment = $hostel_due_row->hostel_due_payment ?? 0;

        $transport_due_row = DB::selectOne("
        SELECT
          IFNULL(SUM(CASE WHEN transaction_date < ? THEN dr ELSE 0 END),0)
          - IFNULL(SUM(cr),0) AS transport_due_payment
        FROM student_transport_ledger
        WHERE student_id = ?
    ", [$first_of_month, $student_id]);

        $transport_due_row = fetchLowercaseResults($transport_due_row);

        $transport_due_payment = $transport_due_row->transport_due_payment ?? 0;

        $installment_v_row = DB::selectOne("
        SELECT IFNULL(SUM(dr),0) - IFNULL(SUM(cr),0) AS installment_due_payment
        FROM students_installment_v
        WHERE student_id = ?
    ", [$student_id]);

        $installment_v_row = fetchLowercaseResults($installment_v_row);

        $installment_v_due_payment = $installment_v_row->installment_due_payment ?? 0;

        $balance_total = 0;
        $course_registeration_btn_show = true;
        if ($fee_due_payment > 0 || $hostel_due_payment > 0 || $transport_due_payment > 0) {
            $course_registeration_btn_show = false;
            $balance_total = $fee_due_payment + $hostel_due_payment + $transport_due_payment + $installment_v_due_payment;
        }

        // --- Helper subqueries used repeatedly:
        // We'll use subqueries to retrieve teacher/course evaluation statuses.
        // Note: if you expect many rows consider converting these subqueries to LEFT JOINs for performance.

        // --- mid (uses balance_total to decide "Issue") ---
        $mid = DB::select("
        SELECT
            a.offer_no,
            a.student_id,
            (SELECT class_code_id FROM students_enrollment WHERE student_id = a.student_id) AS class_code_id,
            a.course_id,
            a.base_course_id,
            b.exam_id AS exam_id,
            (SELECT exam_type FROM examtimetable_header WHERE exam_id = b.exam_id) AS exam_type,
            a.offer_id,
            a.base_offer_id,
            CONCAT(
                (SELECT offer_type FROM course_offering WHERE offer_id = a.base_offer_id),
                ' (',
                (SELECT exam_type FROM examtimetable_header WHERE exam_id = b.exam_id),
                ')'
            ) AS offer_type_display,
            a.trans_date,
            (SELECT course_title FROM courses WHERE course_id = a.course_id) AS course_title,
            (SELECT credit_hrs FROM courses WHERE course_id = a.course_id) AS crhrs,
            (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS semester,
            (SELECT emp_name FROM employees WHERE emp_id = (SELECT emp_id FROM course_offering_detail WHERE offer_no = a.offer_no LIMIT 1)) AS lecturar,
            CASE
                WHEN eh.status_for_student = 'Show' AND eh.mid_final = 'Mid Term' THEN b.exam_date
                ELSE NULL
            END AS exam_date,
            CASE
                WHEN eh.status_for_student = 'Show' AND eh.mid_final = 'Mid Term' THEN DAYNAME(b.exam_date)
                ELSE NULL
            END AS exam_day,
            CASE
                WHEN eh.status_for_student = 'Show' AND eh.mid_final = 'Mid Term' THEN b.exam_time
                ELSE NULL
            END AS exam_time,
            CASE
                WHEN eh.status_for_student = 'Show' AND eh.mid_final = 'Mid Term' THEN a.student_exam_room
                ELSE NULL
            END AS exam_room,
            CASE WHEN (SELECT status FROM std_teacher_evaluation_status WHERE student_id = a.student_id AND offer_no = a.offer_no LIMIT 1) = 'Y' THEN 'v' ELSE 'x' END AS TE,
            CASE WHEN (SELECT status FROM std_course_evaluation_status WHERE student_id = a.student_id AND offer_no = a.offer_no LIMIT 1) = 'Y' THEN 'v' ELSE 'x' END AS CE,
            CASE
                WHEN (SELECT status FROM std_teacher_evaluation_status WHERE student_id = a.student_id AND offer_no = a.offer_no LIMIT 1) = 'Y'
                     AND (SELECT status FROM std_course_evaluation_status WHERE student_id = a.student_id AND offer_no = a.offer_no LIMIT 1) = 'Y'
                THEN 'black'
                ELSE 'red'
            END AS the_color,
            IFNULL(a.mid_admitcard_status, 'N') AS Mid,
            CASE
                WHEN IFNULL(a.mid_admitcard_status, 'N') = 'N'
                     AND b.exam_date IS NOT NULL
                     AND b.exam_time IS NOT NULL
                     AND eh.status_for_student = 'Show'
                     AND eh.mid_final = 'Mid Term'
                     AND ? <= 0
                THEN 'Issue'
                ELSE NULL
            END AS Issue,
            a.mid_admitcard_user,
            CASE WHEN IFNULL(a.mid_admitcard_status, 'N') <> 'N' THEN 'Print' ELSE NULL END AS PrintS
        FROM student_course_reg_report a
        LEFT JOIN examtimetable b ON a.offer_no = b.offer_no
        LEFT JOIN examtimetable_header eh ON b.exam_id = eh.exam_id
        WHERE a.student_id = ?
          AND a.base_offer_id IN (SELECT offer_id FROM active_offerings)
        ORDER BY a.base_offer_id DESC, exam_date
    ", [$balance_total, $student_id]);

        $mid = fetchLowercaseResults($mid);

        // --- mid_with_balance (same but Issue condition without comparing balance_total) ---
        $mid_with_balance = DB::select("
        SELECT
            a.offer_no,
            a.student_id,
            (SELECT class_code_id FROM students_enrollment WHERE student_id = a.student_id) AS class_code_id,
            a.course_id,
            a.base_course_id,
            b.exam_id AS exam_id,
            (SELECT exam_type FROM examtimetable_header WHERE exam_id = b.exam_id) AS exam_type,
            a.offer_id,
            a.base_offer_id,
            CONCAT(
                (SELECT offer_type FROM course_offering WHERE offer_id = a.base_offer_id),
                ' (',
                (SELECT exam_type FROM examtimetable_header WHERE exam_id = b.exam_id),
                ')'
            ) AS offer_type_display,
            a.trans_date,
            (SELECT course_title FROM courses WHERE course_id = a.course_id) AS course_title,
            (SELECT credit_hrs FROM courses WHERE course_id = a.course_id) AS crhrs,
            (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS semester,
            (SELECT emp_name FROM employees WHERE emp_id = (SELECT emp_id FROM course_offering_detail WHERE offer_no = a.offer_no LIMIT 1)) AS lecturar,
            CASE
                WHEN eh.status_for_student = 'Show' AND eh.mid_final = 'Mid Term' THEN b.exam_date
                ELSE NULL
            END AS exam_date,
            CASE
                WHEN eh.status_for_student = 'Show' AND eh.mid_final = 'Mid Term' THEN DAYNAME(b.exam_date)
                ELSE NULL
            END AS exam_day,
            CASE
                WHEN eh.status_for_student = 'Show' AND eh.mid_final = 'Mid Term' THEN b.exam_time
                ELSE NULL
            END AS exam_time,
            CASE
                WHEN eh.status_for_student = 'Show' AND eh.mid_final = 'Mid Term' THEN a.student_exam_room
                ELSE NULL
            END AS exam_room,
            CASE WHEN (SELECT status FROM std_teacher_evaluation_status WHERE student_id = a.student_id AND offer_no = a.offer_no LIMIT 1) = 'Y' THEN 'v' ELSE 'x' END AS TE,
            CASE WHEN (SELECT status FROM std_course_evaluation_status WHERE student_id = a.student_id AND offer_no = a.offer_no LIMIT 1) = 'Y' THEN 'v' ELSE 'x' END AS CE,
            CASE
                WHEN (SELECT status FROM std_teacher_evaluation_status WHERE student_id = a.student_id AND offer_no = a.offer_no LIMIT 1) = 'Y'
                     AND (SELECT status FROM std_course_evaluation_status WHERE student_id = a.student_id AND offer_no = a.offer_no LIMIT 1) = 'Y'
                THEN 'black'
                ELSE 'red'
            END AS the_color,
            IFNULL(a.mid_admitcard_status, 'N') AS Mid,
            CASE
                WHEN IFNULL(a.mid_admitcard_status, 'N') = 'N'
                     AND b.exam_date IS NOT NULL
                     AND b.exam_time IS NOT NULL
                     AND eh.status_for_student = 'Show'
                     AND eh.mid_final = 'Mid Term'
                THEN 'Issue'
                ELSE NULL
            END AS Issue,
            a.mid_admitcard_user,
            CASE WHEN IFNULL(a.mid_admitcard_status, 'N') <> 'N' THEN 'Print' ELSE NULL END AS PrintS
        FROM student_course_reg_report a
        LEFT JOIN examtimetable b ON a.offer_no = b.offer_no
        LEFT JOIN examtimetable_header eh ON b.exam_id = eh.exam_id
        WHERE a.student_id = ?
          AND a.base_offer_id IN (SELECT offer_id FROM active_offerings)
        ORDER BY a.base_offer_id DESC, exam_date
    ", [$student_id]);

        $mid_with_balance = fetchLowercaseResults($mid_with_balance);

        // --- mid_cancel (similar; Cancel column logic kept) ---
        $mid_cancel = DB::select("
        SELECT
            a.offer_no,
            a.student_id,
            (SELECT class_code_id FROM students_enrollment WHERE student_id = a.student_id) AS class_code_id,
            a.course_id,
            a.base_course_id,
            b.exam_id AS exam_id,
            (SELECT exam_type FROM examtimetable_header WHERE exam_id = b.exam_id) AS exam_type,
            a.offer_id,
            a.base_offer_id,
            CONCAT(
                (SELECT offer_type FROM course_offering WHERE offer_id = a.base_offer_id),
                ' (',
                (SELECT exam_type FROM examtimetable_header WHERE exam_id = b.exam_id),
                ')'
            ) AS offer_type_display,
            a.trans_date,
            (SELECT course_title FROM courses WHERE course_id = a.course_id) AS course_title,
            (SELECT credit_hrs FROM courses WHERE course_id = a.course_id) AS crhrs,
            (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS semester,
            (SELECT emp_name FROM employees WHERE emp_id = (SELECT emp_id FROM course_offering_detail WHERE offer_no = a.offer_no LIMIT 1)) AS lecturar,
            CASE
                WHEN eh.status_for_student = 'Show' AND eh.mid_final = 'Mid Term' THEN b.exam_date
                ELSE NULL
            END AS exam_date,
            CASE
                WHEN eh.status_for_student = 'Show' AND eh.mid_final = 'Mid Term' THEN DAYNAME(b.exam_date)
                ELSE NULL
            END AS exam_day,
            CASE
                WHEN eh.status_for_student = 'Show' AND eh.mid_final = 'Mid Term' THEN b.exam_time
                ELSE NULL
            END AS exam_time,
            CASE
                WHEN eh.status_for_student = 'Show' AND eh.mid_final = 'Mid Term' THEN a.student_exam_room
                ELSE NULL
            END AS exam_room,
            CASE WHEN (SELECT status FROM std_teacher_evaluation_status WHERE student_id = a.student_id AND offer_no = a.offer_no LIMIT 1) = 'Y' THEN 'v' ELSE 'x' END AS TE,
            CASE WHEN (SELECT status FROM std_course_evaluation_status WHERE student_id = a.student_id AND offer_no = a.offer_no LIMIT 1) = 'Y' THEN 'v' ELSE 'x' END AS CE,
            CASE
                WHEN (SELECT status FROM std_teacher_evaluation_status WHERE student_id = a.student_id AND offer_no = a.offer_no LIMIT 1) = 'Y'
                     AND (SELECT status FROM std_course_evaluation_status WHERE student_id = a.student_id AND offer_no = a.offer_no LIMIT 1) = 'Y'
                THEN 'black'
                ELSE 'red'
            END AS the_color,
            IFNULL(a.mid_admitcard_status, 'N') AS Mid,
            CASE
                WHEN IFNULL(a.mid_admitcard_status, 'N') = 'N'
                     AND b.exam_date IS NOT NULL
                     AND b.exam_time IS NOT NULL
                     AND eh.status_for_student = 'Show'
                     AND eh.mid_final = 'Mid Term'
                THEN 'Issue'
                ELSE NULL
            END AS Issue,
            a.mid_admitcard_user,
            CASE WHEN IFNULL(a.mid_admitcard_status, 'N') = 'Y' THEN 'Cancel' ELSE NULL END AS Cancel,
            CASE WHEN IFNULL(a.mid_admitcard_status, 'N') <> 'N' THEN 'Print' ELSE NULL END AS PrintS
        FROM student_course_reg_report a
        LEFT JOIN examtimetable b ON a.offer_no = b.offer_no
        LEFT JOIN examtimetable_header eh ON b.exam_id = eh.exam_id
        WHERE a.student_id = ?
          AND a.base_offer_id IN (SELECT offer_id FROM active_offerings)
        ORDER BY a.base_offer_id DESC, exam_date
    ", [$student_id]);

        $mid_cancel = fetchLowercaseResults($mid_cancel);

        // --- offer list ---
        $offer = DB::select("
        SELECT DISTINCT
            a.base_offer_id,
            b.exam_id,
            CONCAT(
                (SELECT offer_type FROM course_offering WHERE offer_id = a.base_offer_id),
                ' (',
                (SELECT exam_type FROM examtimetable_header WHERE exam_id = b.exam_id),
                ')'
            ) AS offer_type_display
        FROM student_course_reg_report a
        LEFT JOIN examtimetable b ON a.offer_no = b.offer_no
        LEFT JOIN examtimetable_header eh ON b.exam_id = eh.exam_id
        WHERE a.student_id = ?
          AND a.base_offer_id IN (SELECT offer_id FROM active_offerings)
        ORDER BY offer_type_display DESC
    ", [$student_id]);

        $offer = fetchLowercaseResults($offer);

        // --- student data block (when search submitted) ---
        $data = "";
        $search_message = true;
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        if (isset($SubmitBtn)) {
            $search_message = false;
            $student_id = $request->search_student;
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                ->where('student_id', $student_id)
                ->first();
            $data = fetchLowercaseResults($data);
        }

        $show_all_view = ($data != "") ? true : false;

        // semester list (converted)
        $semester = DB::select("
        SELECT DISTINCT a.semester_id,
               (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS semester
        FROM students_pass_and_fail_exams a
        WHERE a.student_id = ?
          AND a.offer_type NOT IN (
            SELECT offer_type
            FROM temporary_not_showing_result t
            WHERE (t.project_id, t.faculty_id) IN (
                SELECT ser.project_id, ser.faculty_id
                FROM students_enrollment_report ser
                WHERE ser.student_id = ?
            )
          )
        ORDER BY a.semester_id
    ", [$student_id, $student_id]);

        $semester = fetchLowercaseResults($semester);

        // return view (same as your original)
        return view('student_center.exams.midterm_admitcard')->with([
            'mid' => $mid,
            'mid_cancel' => $mid_cancel,
            'mid_with_balance' => $mid_with_balance,
            'offer' => $offer,
            'semester' => $semester,
            'data' => $data,
            'student_id' => $student_id,
            'show_all_view' => $show_all_view,
            'search_message' => $search_message,
            'balance_total' => $balance_total
        ]);
    }


    public function midtermAdmitcard_issue($base_offer_id, $sid)
    {
        $base_offer_id = decrypt($base_offer_id);
        $student_id = decrypt($sid);
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        // Verification Code START
        $length = 4;
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $code = '';
        for ($i = 0; $i < $length; $i++) {
            $randomIndex = mt_rand(0, strlen($characters) - 1);
            $code .= $characters[$randomIndex];
        }
        $verification_code = $code . '-' . $student_id . '-' . date('ymd') . 'E' . $emp_id;

        if ($base_offer_id != null) {
            $data = DB::table('student_course_registeration')->where('student_id', $student_id)->where('base_offer_id', $base_offer_id)->update(
                [
                    'mid_admitcard_status' => 'Y',
                    'mid_admitcard_verify' => $verification_code,
                    'mid_admitcard_user' => $emp_id
                ]
            );
        }

        return back()->with('status', 'Issued Midterm Admit Card Successfully');
    }

    public function midtermAdmitcard_cancel($base_offer_id, $sid)
    {
        // dd($base_offer_id,$sid);
        $base_offer_id = decrypt($base_offer_id);
        $student_id = decrypt($sid);
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        //  status marks to N when you click on issue link mid_admitcard_user will show who cancel the issued admitcard
        if ($base_offer_id != null) {
            $data = DB::table('student_course_registeration')->where('student_id', $student_id)->where('base_offer_id', $base_offer_id)->update(
                [
                    'mid_admitcard_status' => 'N',
                    'mid_admitcard_user' => $emp_id
                ]
            );
        }

        return back()->with('status', 'Record Added Successfully');
    }
    public function midterm_admitcard_pdf($base_offer_id, $exam_id, $sid)
    {
        $base_offer_id = decrypt($base_offer_id);
        $exam_id = decrypt($exam_id);
        $student_id = decrypt($sid);
        // Trial
        // dd($student_id);


        $fee_ledger_list = DB::select("
    SELECT 
        transaction_Date,
        transaction_id,
        voucher_type,
        narration,
        offer_type,
        semester_id,
        (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS class,
        detail_account_id,
        (SELECT detail_account_title FROM detail_chart_of_accounts
            WHERE detail_account_id = a.detail_account_id) AS account,
        dr,
        cr,
        SUM(IFNULL(dr,0) - IFNULL(cr,0)) OVER (
            ORDER BY transaction_date, semester_id, transaction_id, detail_account_id, narration, offer_type, dr, cr
        ) AS balance
    FROM student_ledger a
    WHERE student_id = '$student_id'
      AND offer_Type IS NULL
      AND '$student_id' IS NOT NULL
    ORDER BY transaction_Date, semester_id, transaction_id, detail_account_id, narration, offer_type, dr, cr
");
        $fee_ledger_list = fetchLowercaseResults($fee_ledger_list);

        $course_data_list = DB::select("select * from student_course_registeration where student_id='" . $student_id . "' order by trans_date,semester_id,transaction_id,detail_account_id");

        $course_data_list = fetchLowercaseResults($course_data_list);


        $midterm_exam_list = DB::select("
    SELECT 
        a.student_id,
        a.offer_no,
        a.course_id,
        a.course_title,
        b.exam_Date,
        DATE_FORMAT(b.exam_date, '%W') AS Day,
        a.student_exam_room AS room_no,
        b.exam_time,

        CASE WHEN std_teacher_evaluation_status(a.student_id, a.offer_no) = 'Y'
             THEN 'Y'
             ELSE 'N'
        END AS TE,

        CASE WHEN std_course_evaluation_status(a.student_id, a.offer_no) = 'Y'
             THEN 'Y'
             ELSE 'N'
        END AS CE

    FROM student_course_reg_report a
    LEFT JOIN examtimetable b
        ON a.offer_no = b.offer_no
    WHERE (b.exam_id = '$exam_id' OR b.offer_no IS NULL)
      AND a.base_offer_id = '$base_offer_id'
      AND a.student_id = '$student_id'
    ORDER BY base_offer_id DESC, exam_date
");

        $midterm_exam_list = fetchLowercaseResults($midterm_exam_list);


        $get_offer_data_forheading = DB::select("SELECT offer_type FROM course_offering WHERE offer_id='" . $base_offer_id . "'");
        $get_offer_data_forheading2 = DB::select("SELECT exam_type FROM examtimetable_header WHERE exam_id='" . $exam_id . "'");

        $get_offer_data_forheading = fetchLowercaseResults($get_offer_data_forheading);
        $get_offer_data_forheading2 = fetchLowercaseResults($get_offer_data_forheading2);


        //Trial
        //***SET HEADER***
        $userprofile = session()->get('userinfo');
        $login_username = $userprofile->emp_name;
        $data = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
        $data = fetchLowercaseResults($data);

        $std_faculty_id = $data->faculty_id;
        $std_name = $data->student_name;
        $image_blob = DB::table('students_pictures')
            ->where('student_id', $student_id)
            ->first();
        $image_blob = fetchLowercaseResults($image_blob);

        if (isset($image_blob)) {
            $std_pic = $image_blob->pic;
        } else {
            $std_pic = "";
        }

        PDF::setHeaderCallback(function ($pdf) use ($data, $std_pic, $get_offer_data_forheading, $get_offer_data_forheading2) {

            // Set font


            $userutl = public_path("/assets/images/payslip-logo.jpg");


            PDF::Image($userutl, 48, 0, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
            PDF::SetXY(0, 0);

            PDF::SetFont('times', '', 18);
            PDF::Text(67, 3, "HAMDARD UNIVERSITY");

            PDF::SetFont('times', '', 10);
            PDF::Text(67, 10, "" . $data->project . "");

            PDF::SetFont('times', '', 10);
            PDF::Text(67, 14, "" . $data->faculty . "");

            PDF::SetFont('times', '', 10);
            PDF::Text(67, 18, "" . $data->program . "");


            PDF::SetFont('times', 'B', 13);
            PDF::Text(60, 24, "Admit Card");
            PDF::Text(85, 24, "" . isset($get_offer_data_forheading2[0]->exam_type) ? $get_offer_data_forheading2[0]->exam_type : '' . "");
            PDF::Text(85, 30, "" . isset($get_offer_data_forheading[0]->offer_type) ? $get_offer_data_forheading[0]->offer_type : '' . ")");
            PDF::SetFont('times', 'B', 10);
            PDF::Text(1, 38, "Enrollment No: " . $data->reg_no . "");
            PDF::Text(1, 44, "Student ID:       " . $data->student_id . " ");

            if ($data->gender == "Female") {
                PDF::Text(1, 49, "Student Name:  " . $data->student_name . " D/O " . $data->father_name . "");
            } else {
                PDF::Text(1, 49, "Student Name:  " . $data->student_name . " S/O " . $data->father_name . "");
            }


            PDF::Text(130, 38, "Sem/Year:");
            PDF::Text(150, 38, $data->semester);

            PDF::Text(130, 44, "ClassCode:");
            PDF::Text(150, 44, $data->class_code);

            PDF::Text(130, 49, "Seat No:");

            $pdf->Image('@' . $std_pic, 182, 15, 23, 25, '', '', '', false, 300, '', false, false, 0, false, false, false);

            $PgNo = "Page " . PDF::getAliasNumPage() . " of " . PDF::getAliasNbPages();
            PDF::SetFont('times', '', 9);
            PDF::Text(180, 2, " " . $PgNo . " ");

            PDF::SetFont('times', '', 9);
            PDF::Text(180, 6, " " . date('D d M Y') . "");

            PDF::SetFont('times', '', 9);
            PDF::Text(182, 10, "(" . date('h:m a') . ")");
            $pdf->SetY(-500);
            $pdf->SetFont('helvetica', 'I', 8);
            PDF::Cell(517, 1, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
        });

        //***SET Footer***
        PDF::setFooterCallback(function ($pdf) {
            $pdf->SetY(-15);
            $style16 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(150, 285, 209, 285, $style16);
            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(160, 287, "Controller of Examinations");
        });
        //AR
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Mid Term Admit Card');
        PDF::SetSubject('Mid Term Admit Card');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // set margins
        PDF::SetMargins(24, 60);
        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        PDF::AddPage();

        PDF::SetFont('times', '', 10);

        $tbl = '<table border="1">
        <tr>
        <th align="start" style="width:326px;height:22px;"> <b>Subject Title</b></th>
        <th align="center" style="width:23px;"><b>Att</b></th>
        <th align="center" style="width:23px;"><b>TE</b></th>
        <th align="center" style="width:23px;"><b>CE</b></th>
        <th align="center" style="width:80px;"><b>Exam Date</b></th>
        <th align="center" style="width:80px;"><b>Exam Day</b></th>
        <th align="center" style="width:107px;"><b>Time</b></th>
        <th align="center" style="width:75px;"><b>Room</b></th>
        </tr>';
        // dd($std_faculty_id);
        foreach ($midterm_exam_list as $key => $data) {
            // if ($data->offer_no) {
            //     $std_att=DB::table('individual_std_attendance_per')->where('student_id',$data->student_id)->where('offer_no',$data->offer_no)->first();
            //     $std_attendance="Y";
            // } else {
            //     $std_attendance="N";
            // }
            $std_att = fetchLowercaseResults($std_att);

            // Trial Start
            $text_color_line_through = "";
            if ($data->offer_no) {
                $std_att = DB::table('individual_std_attendance_per')->where('student_id', $data->student_id)->where('offer_no', $data->offer_no)->first();
                $get_req_att_per = DB::table('course_offering')->where('offer_id', $base_offer_id)->first();
                $std_att = fetchLowercaseResults($std_att);
                $get_req_att_per = fetchLowercaseResults($get_req_att_per);


                if (isset($get_req_att_per)) {
                    $required_per = $get_req_att_per->req_attendance_per;
                } else {
                    $required_per = null;
                }

                // dd($std_att,$get_req_att_per);
                if (isset($std_att->per) && $required_per != null) {

                    if ($std_att->per >= $required_per || $std_faculty_id == 1 && $std_att->per >= 70) {
                        $std_attendance = "Y";
                        $text_color_line_through = "";
                    } else {
                        $std_attendance = "N";
                        $text_color_line_through = "color:red;text-decoration: line-through;";
                    }
                } else {
                    $std_attendance = "Y";
                }
            } else {
                $std_attendance = "N";
            }

            // Trial End

            if (isset($data->exam_date)) {
                $exam_date_view = date('d-M-Y', strtotime($data->exam_date));
            } else {
                $exam_date_view = "";
            }

            $tbl .= '<tr style="' . $text_color_line_through . '">';
            $tbl .= '<td align="start" style="width:326px;height:18px;"> ' . $data->course_title . '</td>';
            $tbl .= '<td align="center" style="width:23px;">' . $std_attendance . '</td>';
            $tbl .= '<td align="center" style="width:23px;">' . $data->te . '</td>';
            $tbl .= '<td align="center" style="width:23px;">' . $data->ce . '</td>';
            $tbl .= '<td align="center" style="width:80px;">' . $exam_date_view . '</td>';
            $tbl .= '<td align="center" style="width:80px;">' . $data->day . '</td>';
            $tbl .= '<td align="center" style="width:107px;">' . $data->exam_time . '</td>';
            $tbl .= '<td align="center" style="width:75px;">' . $data->room_no . '</td>';
            $tbl .= '</tr>';
        }
        // For Mid Term
        $tbl .= '<tr>';
        $tbl .= '<td align="center" style="background-color:#cdcfcf;height:37px;" colspan="8"><strong>Note: Please bring your Admit Card to the hall positively, otherwise a fine of Rs 500/- will be levied for issuance of a duplicate.
        Student are not allowed in paper if Att,TE,CE not meet Att: Attendance Criteria TE: Teacher Evaluation CE: Course Evaluation</strong></td>';
        $tbl .= '</tr>';

        $tbl .= '</table>';

        PDF::SetXY(5, 60);
        PDF::writeHTMLCell(210, 8, 0, 56, $tbl, 0, 0, 0, true, 'C', true);
        $style = array(
            'border' => 0,
            'vpadding' => 'auto',
            'hpadding' => 'auto',
            'fgcolor' => array(0, 0, 0),
            'bgcolor' => false, //array(255,255,255)
            'module_width' => 1, // width of a single module in points
            'module_height' => 1 // height of a single module in points
        );

        $get_verification_code = DB::table('student_course_registeration')->where(['base_offer_id' => $base_offer_id, 'student_id' => $student_id])->first();
        $get_verification_code = fetchLowercaseResults($get_verification_code);


        if (isset($get_verification_code->mid_admitcard_verify)) {
            $code = $get_verification_code->mid_admitcard_verify;
        } else {
            $code = "";
        }
        PDF::write2DBarcode($code, 'QRCODE,Q', 0, 5, 25, 25, $style, 'N');

        PDF::Output('Midterm_admitCard-' . $student_id . '.pdf', 'I');
        // Trial
        // return view('pdf.midterm_admitcard_pdf',compact('base_offer_id','exam_id','student_id'));
    }
    //    **********************Final Term AdmitCard**********************************************
    public function finalTermAdmitCardView(Request $request)
    {
        $final = [];
        $final_cancel = [];
        $final_with_balance = [];
        $offer = [];
        $semester = [];
        $data = [];
        $student_id = [];
        $show_all_view = [];
        $search_message = [];
        $balance_total = '';

        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        // dd($searchStudent);
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
        // NEW WORK **START**
        // Trial
        $course_data_list = DB::table('student_course_registeration')
            ->select(DB::raw('SUM(amount) as amount'))
            ->where('student_id', $student_id)
            // ->where('base_offer_id','!=', $course_offering_info->offer_id)
            // ->whereDate('trans_date', '<', date('Y-m') . '-01')

            ->get();
        $course_data_list = fetchLowercaseResults($course_data_list);

        // dd($dummy2);
        $dummyloop = DB::select(
            "SELECT
        transaction_Date,
        transaction_id,
        narration,
        semester_id,
        offer_Type,
        (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS class,
        detail_account_id,
        (SELECT detail_account_title FROM detail_chart_of_accounts
            WHERE detail_account_id = a.detail_account_id) AS account,
        dr,
        cr,
        SUM(IFNULL(dr, 0) - IFNULL(cr, 0)) OVER (ORDER BY semester_id, transaction_id, detail_account_id, narration, dr, cr) AS balance
    FROM student_ledger a
    WHERE student_id = '" . $student_id . "'
      AND offer_Type IS NULL
    ORDER BY transaction_Date, semester_id, transaction_id, detail_account_id, narration, dr, cr"
        );

        $dummyloop = fetchLowercaseResults($dummyloop);

        // dd($dummyloop);
        $dr_total = 0;
        $cr_total = 0;
        foreach ($dummyloop as $key => $value) {
            // $transactionDate = date('Y-m-d', strtotime($value->transaction_date));
            // if ($value->semester_id != $std_info->semester_id) {
            $dr_total += $value->dr;
            // }
            $cr_total += $value->cr;
        }

        $fee_due_payment = $dr_total - $cr_total + $course_data_list[0]->amount;
        // } else {
        //     $fee_due_payment=0;
        // }

        // Trial
        // OLD START
        // and transaction_date<'" . date('Y-m'.'-01') . "'
        // $hostel_due_payment = DB::select("select nvl(sum(dr),0)-nvl(sum(cr),0) as hostel_due_payment from student_hostel_ledger where student_id='" . $student_id . "'");
        // $transport_due_payment = DB::select("select nvl(sum(dr),0)-nvl(sum(cr),0) as transport_due_payment from student_transport_ledger where student_id='" . $student_id . "'");
        $hostel_due_payment = DB::select("select NVL(SUM(CASE WHEN transaction_date < '" . date('Y-m' . '-01') . "' THEN dr ELSE 0 END), 0)-NVL(SUM(cr), 0) as hostel_due_payment from student_hostel_ledger where student_id='" . $student_id . "'");
        $transport_due_payment = DB::select("select NVL(SUM(CASE WHEN transaction_date < '" . date('Y-m' . '-01') . "' THEN dr ELSE 0 END), 0)-NVL(SUM(cr), 0) as transport_due_payment from student_transport_ledger where student_id='" . $student_id . "'");

        // ====Transport Minus Current Month Amount Conditon===
        $hostel_due_payment = fetchLowercaseResults($hostel_due_payment);
        $transport_due_payment = fetchLowercaseResults($transport_due_payment);



        //   $transport_due_payment = DB::select("select NVL(SUM(CASE WHEN transaction_date != '2024-02-01' THEN 0 ELSE dr END), 0)-NVL(SUM(cr), 0) as transport_due_payment from student_transport_ledger where student_id='" . $student_id . "'");

        // OLD END
        $installment_v_due_payment = DB::select("select nvl(sum(dr),0)-nvl(sum(cr),0) as installment_due_payment from students_installment_v where student_id='" . $student_id . "'");
        $installment_v_due_payment = fetchLowercaseResults($installment_v_due_payment);

        $balance_total = 0;
        if ($fee_due_payment > 0 || $hostel_due_payment[0]->hostel_due_payment > 0 || $transport_due_payment[0]->transport_due_payment > 0) {
            $course_registeration_btn_show = false;
            $balance_total = $fee_due_payment + $hostel_due_payment[0]->hostel_due_payment + $transport_due_payment[0]->transport_due_payment + $installment_v_due_payment[0]->installment_due_payment;
        }
        // dd($balance_total);
        // NEW WORK **END**

        $final = DB::select(
            "SELECT
        a.OFFER_NO,
        a.student_id,
        (SELECT class_code_id FROM students_enrollment WHERE student_id = a.student_id) AS class_code_id,
        a.course_id,
        a.base_course_id,
        b.exam_id AS exam_id,
        (SELECT exam_type FROM examtimetable_header WHERE exam_id = b.exam_id) AS Exam_type,
        offer_id,
        base_offer_id,
        CONCAT(
            (SELECT offer_type FROM course_offering WHERE offer_id = a.base_offer_id),
            ' (',
            (SELECT exam_type FROM examtimetable_header WHERE exam_id = b.exam_id),
            ')'
        ) AS Offer_type,
        TRANS_DATE,
        (SELECT CONCAT(UPPER(LEFT(course_title,1)), LOWER(SUBSTRING(course_title,2)))
            FROM courses WHERE course_id = a.course_id) AS course_title,
        (SELECT CAST(credit_hrs AS DECIMAL(10,2)) FROM courses WHERE course_id = a.course_id) AS CrHrs,
        (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS Semester,
        (SELECT CONCAT(UPPER(LEFT(emp_name,1)), LOWER(SUBSTRING(emp_name,2)))
            FROM employees
            WHERE emp_id = (SELECT emp_id FROM course_offering_detail WHERE offer_no = a.offer_no)
            LIMIT 1) AS Lecturar,
        CASE
            WHEN (SELECT status_for_student FROM examtimetable_header WHERE exam_id = b.exam_id) = 'Show'
                 AND (SELECT mid_final FROM examtimetable_header WHERE exam_id = b.exam_id) = 'Final Term'
            THEN b.exam_Date
            ELSE NULL
        END AS exam_date,
        CASE
            WHEN (SELECT status_for_student FROM examtimetable_header WHERE exam_id = b.exam_id) = 'Show'
                 AND (SELECT mid_final FROM examtimetable_header WHERE exam_id = b.exam_id) = 'Final Term'
            THEN DATE_FORMAT(b.exam_date, '%W')
            ELSE NULL
        END AS Exam_Day,
        CASE
            WHEN (SELECT status_for_student FROM examtimetable_header WHERE exam_id = b.exam_id) = 'Show'
                 AND (SELECT mid_final FROM examtimetable_header WHERE exam_id = b.exam_id) = 'Final Term'
            THEN b.exam_time
            ELSE NULL
        END AS Exam_Time,
        CASE
            WHEN (SELECT status_for_student FROM examtimetable_header WHERE exam_id = b.exam_id) = 'Show'
                 AND (SELECT mid_final FROM examtimetable_header WHERE exam_id = b.exam_id) = 'Final Term'
            THEN student_exam_room
            ELSE NULL
        END AS exam_room,
        CASE
            WHEN (SELECT status FROM std_teacher_evaluation_status_view WHERE student_id = a.student_id AND offer_no = a.offer_no LIMIT 1) = 'Y'
            THEN 'v'
            ELSE 'x'
        END AS TE,
        CASE
            WHEN (SELECT status FROM std_course_evaluation_status_view WHERE student_id = a.student_id AND offer_no = a.offer_no LIMIT 1) = 'Y'
            THEN 'v'
            ELSE 'x'
        END AS CE,
        CASE
            WHEN (SELECT status FROM std_teacher_evaluation_status_view WHERE student_id = a.student_id AND offer_no = a.offer_no LIMIT 1) = 'Y'
                 AND (SELECT status FROM std_course_evaluation_status_view WHERE student_id = a.student_id AND offer_no = a.offer_no LIMIT 1) = 'Y'
            THEN 'black'
            ELSE 'red'
        END AS the_color,
        IFNULL(Final_admitcard_Status, 'N') AS Final,
        CASE
            WHEN IFNULL(Final_admitcard_Status, 'N') = 'N'
                 AND b.exam_date IS NOT NULL
                 AND b.exam_time IS NOT NULL
                 AND (SELECT status_for_student FROM examtimetable_header WHERE exam_id = b.exam_id) = 'Show'
                 AND (SELECT mid_final FROM examtimetable_header WHERE exam_id = b.exam_id) = 'Final Term'
                 AND '" . $balance_total . "' <= 0
                 AND (SELECT status FROM std_course_evaluation_status_view WHERE student_id = a.student_id AND offer_no = a.offer_no LIMIT 1) = 'Y'
                 AND (SELECT status FROM std_course_evaluation_status_view WHERE student_id = a.student_id AND offer_no = a.offer_no LIMIT 1) = 'Y'
            THEN 'Issue'
            ELSE NULL
        END AS Issue,
        final_admitcard_user,
        CASE
            WHEN IFNULL(Final_admitcard_Status, 'N') <> 'N' THEN 'Print'
            ELSE NULL
        END AS PrintS
    FROM STUDENT_COURSE_Reg_Report a
    LEFT JOIN examtimetable b ON a.offer_no = b.offer_no
    WHERE student_id = '" . $student_id . "'
      AND base_offer_id IN (SELECT offer_id FROM active_offerings)
    ORDER BY base_offer_id DESC, exam_date"
        );

        $final = fetchLowercaseResults($final);

        //     dd($final);

        $final_with_balance = DB::select("
SELECT
    a.OFFER_NO,
    a.student_id,

    (SELECT class_code_id FROM students_enrollment WHERE student_id=a.student_id) AS class_code_id,

    a.course_id,
    a.base_course_id,

    b.exam_id AS exam_id,

    (SELECT exam_type FROM examtimetable_header WHERE exam_id=b.exam_id) AS Exam_type,

    offer_id,
    base_offer_id,

    CONCAT(
        (SELECT offer_type FROM course_offering WHERE offer_id=a.base_offer_id),
        ' (',
        (SELECT exam_type FROM examtimetable_header WHERE exam_id=b.exam_id),
        ')'
    ) AS Offer_type,

    TRANS_DATE,

    (SELECT UPPER(SUBSTRING(course_title,1,1)) 
        + LOWER(SUBSTRING(course_title,2))
     FROM courses WHERE course_id=a.course_id
    ) AS course_title,

    (SELECT credit_hrs FROM courses WHERE course_id=a.course_id) AS CrHrs,

    (SELECT semester_name FROM semesters WHERE semester_id=a.semester_id) AS Semester,

    (SELECT CONCAT(UCASE(LEFT(emp_name,1)), LCASE(SUBSTRING(emp_name,2)))
     FROM employees 
     WHERE emp_id=(SELECT emp_id FROM course_offering_detail WHERE offer_no=a.offer_no)
    ) AS Lecturar,

    CASE
        WHEN 
            (SELECT status_for_student FROM examtimetable_header WHERE exam_id=b.exam_id)='Show'
            AND (SELECT mid_final FROM examtimetable_header WHERE exam_id=b.exam_id)='Final Term'
        THEN b.exam_date
        ELSE NULL
    END AS exam_date,

    CASE
        WHEN 
            (SELECT status_for_student FROM examtimetable_header WHERE exam_id=b.exam_id)='Show'
            AND (SELECT mid_final FROM examtimetable_header WHERE exam_id=b.exam_id)='Final Term'
        THEN DATE_FORMAT(b.exam_date,'%W')
        ELSE NULL
    END AS Exam_Day,

    CASE
        WHEN 
            (SELECT status_for_student FROM examtimetable_header WHERE exam_id=b.exam_id)='Show'
            AND (SELECT mid_final FROM examtimetable_header WHERE exam_id=b.exam_id)='Final Term'
        THEN b.exam_time
        ELSE NULL
    END AS Exam_Time,

    CASE
        WHEN 
            (SELECT status_for_student FROM examtimetable_header WHERE exam_id=b.exam_id)='Show'
            AND (SELECT mid_final FROM examtimetable_header WHERE exam_id=b.exam_id)='Final Term'
        THEN student_exam_room
        ELSE NULL
    END AS exam_room,

    CASE
        WHEN (SELECT status FROM std_teacher_evaluation_status 
              WHERE student_id=a.student_id AND offer_no=a.offer_no LIMIT 1)='Y'
        THEN 'v'
        ELSE 'x'
    END AS TE,

    CASE
        WHEN (SELECT status FROM std_course_evaluation_status 
              WHERE student_id=a.student_id AND offer_no=a.offer_no LIMIT 1)='Y'
        THEN 'v'
        ELSE 'x'
    END AS CE,

    CASE
        WHEN 
            (SELECT status FROM std_teacher_evaluation_status 
                WHERE student_id=a.student_id AND offer_no=a.offer_no LIMIT 1)='Y'
            AND
            (SELECT status FROM std_course_evaluation_status 
                WHERE student_id=a.student_id AND offer_no=a.offer_no LIMIT 1)='Y'
        THEN 'black'
        ELSE 'red'
    END AS the_color,

    IFNULL(Final_admitcard_Status,'N') AS Final,

    CASE
        WHEN
            IFNULL(Final_admitcard_Status,'N')='N'
            AND b.exam_date IS NOT NULL
            AND b.exam_time IS NOT NULL
            AND (SELECT status_for_student FROM examtimetable_header WHERE exam_id=b.exam_id)='Show'
            AND (SELECT mid_final FROM examtimetable_header WHERE exam_id=b.exam_id)='Final Term'
        THEN 'Issue'
        ELSE NULL
    END AS Issue,

    final_admitcard_user,

    CASE
        WHEN IFNULL(final_admitcard_Status,'N')<>'N'
        THEN 'Print'
        ELSE NULL
    END AS PrintS

FROM STUDENT_COURSE_Reg_Report a

LEFT JOIN examtimetable b ON a.offer_no=b.offer_no

WHERE student_id='$student_id'
AND base_offer_id IN (SELECT offer_id FROM active_offerings)

ORDER BY base_offer_id DESC, exam_date
");
        $final_with_balance = fetchLowercaseResults($final_with_balance);

        //     dd($final_with_balance);

        $final_cancel = DB::select("
SELECT
    a.OFFER_NO,
    a.student_id,

    (SELECT class_code_id 
     FROM students_enrollment 
     WHERE student_id=a.student_id) AS class_code_id,

    a.course_id,
    a.base_course_id,

    b.exam_id AS exam_id,

    (SELECT exam_type 
     FROM examtimetable_header 
     WHERE exam_id=b.exam_id) AS Exam_type,

    offer_id,
    base_offer_id,

    CONCAT(
        (SELECT offer_type FROM course_offering WHERE offer_id=a.base_offer_id),
        ' (',
        (SELECT exam_type FROM examtimetable_header WHERE exam_id=b.exam_id),
        ')'
    ) AS Offer_type,

    TRANS_DATE,

    (SELECT CONCAT(UCASE(LEFT(course_title,1)), LCASE(SUBSTRING(course_title,2)))
     FROM courses WHERE course_id=a.course_id) AS course_title,

    (SELECT credit_hrs FROM courses WHERE course_id=a.course_id) AS CrHrs,

    (SELECT semester_name FROM semesters WHERE semester_id=a.semester_id) AS Semester,

    (SELECT CONCAT(UCASE(LEFT(emp_name,1)), LCASE(SUBSTRING(emp_name,2)))
     FROM employees 
     WHERE emp_id=(SELECT emp_id FROM course_offering_detail WHERE offer_no=a.offer_no)
    ) AS Lecturar,


    CASE
        WHEN 
            (SELECT status_for_student FROM examtimetable_header WHERE exam_id=b.exam_id)='Show'
            AND 
            (SELECT mid_final FROM examtimetable_header WHERE exam_id=b.exam_id)='Final Term'
        THEN b.exam_date
        ELSE NULL
    END AS exam_date,


    CASE
        WHEN 
            (SELECT status_for_student FROM examtimetable_header WHERE exam_id=b.exam_id)='Show'
            AND 
            (SELECT mid_final FROM examtimetable_header WHERE exam_id=b.exam_id)='Final Term'
        THEN DATE_FORMAT(b.exam_date,'%W')
        ELSE NULL
    END AS Exam_Day,


    CASE
        WHEN 
            (SELECT status_for_student FROM examtimetable_header WHERE exam_id=b.exam_id)='Show'
            AND 
            (SELECT mid_final FROM examtimetable_header WHERE exam_id=b.exam_id)='Final Term'
        THEN b.exam_time
        ELSE NULL
    END AS Exam_Time,


    CASE
        WHEN 
            (SELECT status_for_student FROM examtimetable_header WHERE exam_id=b.exam_id)='Show'
            AND 
            (SELECT mid_final FROM examtimetable_header WHERE exam_id=b.exam_id)='Final Term'
        THEN student_exam_room
        ELSE NULL
    END AS exam_room,


    CASE
        WHEN (SELECT status FROM std_teacher_evaluation_status 
              WHERE student_id=a.student_id AND offer_no=a.offer_no LIMIT 1)='Y'
        THEN 'v'
        ELSE 'x'
    END AS TE,


    CASE
        WHEN (SELECT status FROM std_course_evaluation_status 
              WHERE student_id=a.student_id AND offer_no=a.offer_no LIMIT 1)='Y'
        THEN 'v'
        ELSE 'x'
    END AS CE,


    CASE
        WHEN 
            (SELECT status FROM std_teacher_evaluation_status 
             WHERE student_id=a.student_id AND offer_no=a.offer_no LIMIT 1)='Y'
        AND 
            (SELECT status FROM std_course_evaluation_status 
             WHERE student_id=a.student_id AND offer_no=a.offer_no LIMIT 1)='Y'
        THEN 'black'
        ELSE 'red'
    END AS the_color,


    IFNULL(Final_admitcard_Status,'N') AS Final,


    CASE
        WHEN 
            IFNULL(Final_admitcard_Status,'N')='N'
            AND b.exam_date IS NOT NULL
            AND b.exam_time IS NOT NULL
            AND (SELECT status_for_student FROM examtimetable_header WHERE exam_id=b.exam_id)='Show'
            AND (SELECT mid_final FROM examtimetable_header WHERE exam_id=b.exam_id)='Final Term'
        THEN 'Issue'
        ELSE NULL
    END AS Issue,


    final_admitcard_user,


    CASE
        WHEN IFNULL(Final_admitcard_Status,'N')='Y' THEN 'Cancel'
        ELSE NULL
    END AS Cancel,


    CASE
        WHEN IFNULL(final_admitcard_Status,'N')<>'N'
        THEN 'Print'
        ELSE NULL
    END AS PrintS


FROM STUDENT_COURSE_Reg_Report a

LEFT JOIN examtimetable b 
    ON a.offer_no = b.offer_no

WHERE student_id='$student_id'
AND base_offer_id IN (SELECT offer_id FROM active_offerings)

ORDER BY base_offer_id DESC, exam_date
");



        $final_with_balance = fetchLowercaseResults($final_with_balance);

        //     dd($final_cancel);
        $offer = DB::select("
SELECT DISTINCT
    base_offer_id,
    b.exam_id,
    CONCAT(
        (SELECT offer_type FROM course_offering WHERE offer_id=a.base_offer_id),
        ' (',
        (SELECT exam_type FROM examtimetable_header WHERE exam_id=b.exam_id),
        ')'
    ) AS Offer_type
FROM STUDENT_COURSE_Reg_Report a
LEFT JOIN examtimetable b
    ON a.offer_no = b.offer_no
WHERE student_id='$student_id'
AND base_offer_id IN (SELECT offer_id FROM active_offerings)
ORDER BY Offer_type DESC
");

        // dd($offer);
        $data = "";
        $search_message = true;
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        // if (isset($SubmitBtn)) {
        //     dd($request);

        $search_message = false;
        // dd($search_message);
        // $student_id = $request->search_student;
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
        $semester = DB::select("select
            distinct semester_id,
             (select semester_name from semesters where semester_id=a.semester_id) as Semester
            from students_pass_and_fail_exams a
            where a.student_id='" . $student_id . "'
            and offer_type not in (select offer_type from temporary_not_showing_result
                                 where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "')
                                )
            order by semester_id");

        $semester = fetchLowercaseResults($semester);

        //     dd($mid);
        return view('student_center.exams.finalterm_admitcard')->with(['final' => $final, 'final_cancel' => $final_cancel, 'final_with_balance' => $final_with_balance, 'offer' => $offer, 'semester' => $semester, 'data' => $data, 'student_id' => $student_id, 'show_all_view' => $show_all_view, 'search_message' => $search_message, 'balance_total' => $balance_total]);
    }

    public function finaltermAdmintCard(Request $request)
    {
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
        // NEW WORK **START**
        $course_data_list = DB::table('student_course_registeration')
            ->select(DB::raw('SUM(amount) as amount'))
            ->where('student_id', $student_id)
            // ->where('base_offer_id','!=', $course_offering_info->offer_id)

            ->get();
        $course_data_list = fetchLowercaseResults($course_data_list);

        // dd($dummy2);
        $dummyloop = DB::select(
            "SELECT
        transaction_Date,
        transaction_id,
        narration,
        semester_id,
        offer_Type,
        (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS class,
        detail_account_id,
        (SELECT detail_account_title FROM detail_chart_of_accounts
            WHERE detail_account_id = a.detail_account_id) AS account,
        dr,
        cr,
        SUM(IFNULL(dr, 0) - IFNULL(cr, 0)) OVER (ORDER BY semester_id, transaction_id, detail_account_id, narration, dr, cr) AS balance
    FROM student_ledger a
    WHERE student_id = '" . $student_id . "'
      AND offer_Type IS NULL
    ORDER BY transaction_Date, semester_id, transaction_id, detail_account_id, narration, dr, cr"
        );

        $dummyloop = fetchLowercaseResults($dummyloop);
        // dd($dummyloop);
        $dr_total = 0;
        $cr_total = 0;
        foreach ($dummyloop as $key => $value) {
            // $transactionDate = date('Y-m-d', strtotime($value->transaction_date));
            // if ($value->semester_id != $std_info->semester_id) {
            $dr_total += $value->dr;
            // }
            $cr_total += $value->cr;
        }

        $fee_due_payment = $dr_total - $cr_total + $course_data_list[0]->amount;
        // } else {
        //     $fee_due_payment=0;
        // }

        // Trial
        // OLD START
        // and transaction_date<'" . date('Y-m'.'-01') . "'
        // $hostel_due_payment = DB::select("select nvl(sum(dr),0)-nvl(sum(cr),0) as hostel_due_payment from student_hostel_ledger where student_id='" . $student_id . "'");
        // $transport_due_payment = DB::select("select nvl(sum(dr),0)-nvl(sum(cr),0) as transport_due_payment from student_transport_ledger where student_id='" . $student_id . "'");
        $hostel_due_payment = DB::select("select NVL(SUM(CASE WHEN transaction_date < '" . date('Y-m' . '-01') . "' THEN dr ELSE 0 END), 0)-NVL(SUM(cr), 0) as hostel_due_payment from student_hostel_ledger where student_id='" . $student_id . "'");
        $transport_due_payment = DB::select("select NVL(SUM(CASE WHEN transaction_date < '" . date('Y-m' . '-01') . "' THEN dr ELSE 0 END), 0)-NVL(SUM(cr), 0) as transport_due_payment from student_transport_ledger where student_id='" . $student_id . "'");
        $hostel_due_payment = fetchLowercaseResults($hostel_due_payment);
        $transport_due_payment = fetchLowercaseResults($transport_due_payment);

        // ====Transport Minus Current Month Amount Conditon===


        //   $transport_due_payment = DB::select("select NVL(SUM(CASE WHEN transaction_date != '2024-02-01' THEN 0 ELSE dr END), 0)-NVL(SUM(cr), 0) as transport_due_payment from student_transport_ledger where student_id='" . $student_id . "'");

        // OLD END
        $installment_v_due_payment = DB::select("select nvl(sum(dr),0)-nvl(sum(cr),0) as installment_due_payment from students_installment_v where student_id='" . $student_id . "'");
        $installment_v_due_payment = fetchLowercaseResults($installment_v_due_payment);

        $balance_total = 0;
        if ($fee_due_payment > 0 || $hostel_due_payment[0]->hostel_due_payment > 0 || $transport_due_payment[0]->transport_due_payment > 0) {
            $course_registeration_btn_show = false;
            $balance_total = $fee_due_payment + $hostel_due_payment[0]->hostel_due_payment + $transport_due_payment[0]->transport_due_payment + $installment_v_due_payment[0]->installment_due_payment;
        }
        // dd($balance_total);
        // NEW WORK **END**

        $final = DB::select(
            "SELECT
        a.OFFER_NO,
        a.student_id,
        (SELECT class_code_id FROM students_enrollment WHERE student_id = a.student_id) AS class_code_id,
        a.course_id,
        a.base_course_id,
        b.exam_id AS exam_id,
        (SELECT exam_type FROM examtimetable_header WHERE exam_id = b.exam_id) AS Exam_type,
        offer_id,
        base_offer_id,
        CONCAT(
            (SELECT offer_type FROM course_offering WHERE offer_id = a.base_offer_id),
            ' (',
            (SELECT exam_type FROM examtimetable_header WHERE exam_id = b.exam_id),
            ')'
        ) AS Offer_type,
        TRANS_DATE,
        (SELECT CONCAT(UPPER(LEFT(course_title,1)), LOWER(SUBSTRING(course_title,2)))
            FROM courses WHERE course_id = a.course_id) AS course_title,
        (SELECT CAST(credit_hrs AS DECIMAL(10,2)) FROM courses WHERE course_id = a.course_id) AS CrHrs,
        (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS Semester,
        (SELECT CONCAT(UPPER(LEFT(emp_name,1)), LOWER(SUBSTRING(emp_name,2)))
            FROM employees
            WHERE emp_id = (SELECT emp_id FROM course_offering_detail WHERE offer_no = a.offer_no)
            LIMIT 1) AS Lecturar,
        CASE
            WHEN (SELECT status_for_student FROM examtimetable_header WHERE exam_id = b.exam_id) = 'Show'
                 AND (SELECT mid_final FROM examtimetable_header WHERE exam_id = b.exam_id) = 'Final Term'
            THEN b.exam_Date
            ELSE NULL
        END AS exam_date,
        CASE
            WHEN (SELECT status_for_student FROM examtimetable_header WHERE exam_id = b.exam_id) = 'Show'
                 AND (SELECT mid_final FROM examtimetable_header WHERE exam_id = b.exam_id) = 'Final Term'
            THEN DATE_FORMAT(b.exam_date, '%W')
            ELSE NULL
        END AS Exam_Day,
        CASE
            WHEN (SELECT status_for_student FROM examtimetable_header WHERE exam_id = b.exam_id) = 'Show'
                 AND (SELECT mid_final FROM examtimetable_header WHERE exam_id = b.exam_id) = 'Final Term'
            THEN b.exam_time
            ELSE NULL
        END AS Exam_Time,
        CASE
            WHEN (SELECT status_for_student FROM examtimetable_header WHERE exam_id = b.exam_id) = 'Show'
                 AND (SELECT mid_final FROM examtimetable_header WHERE exam_id = b.exam_id) = 'Final Term'
            THEN student_exam_room
            ELSE NULL
        END AS exam_room,
        CASE
            WHEN (SELECT status FROM std_teacher_evaluation_status_view WHERE student_id = a.student_id AND offer_no = a.offer_no LIMIT 1) = 'Y'
            THEN 'v'
            ELSE 'x'
        END AS TE,
        CASE
            WHEN (SELECT status FROM std_course_evaluation_status_view WHERE student_id = a.student_id AND offer_no = a.offer_no LIMIT 1) = 'Y'
            THEN 'v'
            ELSE 'x'
        END AS CE,
        CASE
            WHEN (SELECT status FROM std_teacher_evaluation_status_view WHERE student_id = a.student_id AND offer_no = a.offer_no LIMIT 1) = 'Y'
                 AND (SELECT status FROM std_course_evaluation_status_view WHERE student_id = a.student_id AND offer_no = a.offer_no LIMIT 1) = 'Y'
            THEN 'black'
            ELSE 'red'
        END AS the_color,
        IFNULL(Final_admitcard_Status, 'N') AS Final,
        CASE
            WHEN IFNULL(Final_admitcard_Status, 'N') = 'N'
                 AND b.exam_date IS NOT NULL
                 AND b.exam_time IS NOT NULL
                 AND (SELECT status_for_student FROM examtimetable_header WHERE exam_id = b.exam_id) = 'Show'
                 AND (SELECT mid_final FROM examtimetable_header WHERE exam_id = b.exam_id) = 'Final Term'
                 AND '" . $balance_total . "' <= 0
                 AND (SELECT status FROM std_course_evaluation_status_view WHERE student_id = a.student_id AND offer_no = a.offer_no LIMIT 1) = 'Y'
                 AND (SELECT status FROM std_course_evaluation_status_view WHERE student_id = a.student_id AND offer_no = a.offer_no LIMIT 1) = 'Y'
            THEN 'Issue'
            ELSE NULL
        END AS Issue,
        final_admitcard_user,
        CASE
            WHEN IFNULL(Final_admitcard_Status, 'N') <> 'N' THEN 'Print'
            ELSE NULL
        END AS PrintS
    FROM STUDENT_COURSE_Reg_Report a
    LEFT JOIN examtimetable b ON a.offer_no = b.offer_no
    WHERE student_id = '" . $student_id . "'
      AND base_offer_id IN (SELECT offer_id FROM active_offerings)
    ORDER BY base_offer_id DESC, exam_date"
        );

        $final = fetchLowercaseResults($final);


        $final_with_balance = DB::select("
SELECT
    a.OFFER_NO,
    a.student_id,

    (SELECT class_code_id FROM students_enrollment WHERE student_id=a.student_id) AS class_code_id,

    a.course_id,
    a.base_course_id,

    b.exam_id AS exam_id,

    (SELECT exam_type FROM examtimetable_header WHERE exam_id=b.exam_id) AS Exam_type,

    offer_id,
    base_offer_id,

    CONCAT(
        (SELECT offer_type FROM course_offering WHERE offer_id=a.base_offer_id),
        ' (',
        (SELECT exam_type FROM examtimetable_header WHERE exam_id=b.exam_id),
        ')'
    ) AS Offer_type,

    TRANS_DATE,

    (SELECT UPPER(SUBSTRING(course_title,1,1)) 
        + LOWER(SUBSTRING(course_title,2))
     FROM courses WHERE course_id=a.course_id
    ) AS course_title,

    (SELECT credit_hrs FROM courses WHERE course_id=a.course_id) AS CrHrs,

    (SELECT semester_name FROM semesters WHERE semester_id=a.semester_id) AS Semester,

    (SELECT CONCAT(UCASE(LEFT(emp_name,1)), LCASE(SUBSTRING(emp_name,2)))
     FROM employees 
     WHERE emp_id=(SELECT emp_id FROM course_offering_detail WHERE offer_no=a.offer_no)
    ) AS Lecturar,

    CASE
        WHEN 
            (SELECT status_for_student FROM examtimetable_header WHERE exam_id=b.exam_id)='Show'
            AND (SELECT mid_final FROM examtimetable_header WHERE exam_id=b.exam_id)='Final Term'
        THEN b.exam_date
        ELSE NULL
    END AS exam_date,

    CASE
        WHEN 
            (SELECT status_for_student FROM examtimetable_header WHERE exam_id=b.exam_id)='Show'
            AND (SELECT mid_final FROM examtimetable_header WHERE exam_id=b.exam_id)='Final Term'
        THEN DATE_FORMAT(b.exam_date,'%W')
        ELSE NULL
    END AS Exam_Day,

    CASE
        WHEN 
            (SELECT status_for_student FROM examtimetable_header WHERE exam_id=b.exam_id)='Show'
            AND (SELECT mid_final FROM examtimetable_header WHERE exam_id=b.exam_id)='Final Term'
        THEN b.exam_time
        ELSE NULL
    END AS Exam_Time,

    CASE
        WHEN 
            (SELECT status_for_student FROM examtimetable_header WHERE exam_id=b.exam_id)='Show'
            AND (SELECT mid_final FROM examtimetable_header WHERE exam_id=b.exam_id)='Final Term'
        THEN student_exam_room
        ELSE NULL
    END AS exam_room,

    CASE
        WHEN (SELECT status FROM std_teacher_evaluation_status 
              WHERE student_id=a.student_id AND offer_no=a.offer_no LIMIT 1)='Y'
        THEN 'v'
        ELSE 'x'
    END AS TE,

    CASE
        WHEN (SELECT status FROM std_course_evaluation_status 
              WHERE student_id=a.student_id AND offer_no=a.offer_no LIMIT 1)='Y'
        THEN 'v'
        ELSE 'x'
    END AS CE,

    CASE
        WHEN 
            (SELECT status FROM std_teacher_evaluation_status 
                WHERE student_id=a.student_id AND offer_no=a.offer_no LIMIT 1)='Y'
            AND
            (SELECT status FROM std_course_evaluation_status 
                WHERE student_id=a.student_id AND offer_no=a.offer_no LIMIT 1)='Y'
        THEN 'black'
        ELSE 'red'
    END AS the_color,

    IFNULL(Final_admitcard_Status,'N') AS Final,

    CASE
        WHEN
            IFNULL(Final_admitcard_Status,'N')='N'
            AND b.exam_date IS NOT NULL
            AND b.exam_time IS NOT NULL
            AND (SELECT status_for_student FROM examtimetable_header WHERE exam_id=b.exam_id)='Show'
            AND (SELECT mid_final FROM examtimetable_header WHERE exam_id=b.exam_id)='Final Term'
        THEN 'Issue'
        ELSE NULL
    END AS Issue,

    final_admitcard_user,

    CASE
        WHEN IFNULL(final_admitcard_Status,'N')<>'N'
        THEN 'Print'
        ELSE NULL
    END AS PrintS

FROM STUDENT_COURSE_Reg_Report a

LEFT JOIN examtimetable b ON a.offer_no=b.offer_no

WHERE student_id='$student_id'
AND base_offer_id IN (SELECT offer_id FROM active_offerings)

ORDER BY base_offer_id DESC, exam_date
");
        $final_with_balance = fetchLowercaseResults($final_with_balance);

        //     dd($final_with_balance);

        $final_cancel = DB::select("
SELECT
    a.OFFER_NO,
    a.student_id,

    (SELECT class_code_id 
     FROM students_enrollment 
     WHERE student_id=a.student_id) AS class_code_id,

    a.course_id,
    a.base_course_id,

    b.exam_id AS exam_id,

    (SELECT exam_type 
     FROM examtimetable_header 
     WHERE exam_id=b.exam_id) AS Exam_type,

    offer_id,
    base_offer_id,

    CONCAT(
        (SELECT offer_type FROM course_offering WHERE offer_id=a.base_offer_id),
        ' (',
        (SELECT exam_type FROM examtimetable_header WHERE exam_id=b.exam_id),
        ')'
    ) AS Offer_type,

    TRANS_DATE,

    (SELECT CONCAT(UCASE(LEFT(course_title,1)), LCASE(SUBSTRING(course_title,2)))
     FROM courses WHERE course_id=a.course_id) AS course_title,

    (SELECT credit_hrs FROM courses WHERE course_id=a.course_id) AS CrHrs,

    (SELECT semester_name FROM semesters WHERE semester_id=a.semester_id) AS Semester,

    (SELECT CONCAT(UCASE(LEFT(emp_name,1)), LCASE(SUBSTRING(emp_name,2)))
     FROM employees 
     WHERE emp_id=(SELECT emp_id FROM course_offering_detail WHERE offer_no=a.offer_no)
    ) AS Lecturar,


    CASE
        WHEN 
            (SELECT status_for_student FROM examtimetable_header WHERE exam_id=b.exam_id)='Show'
            AND 
            (SELECT mid_final FROM examtimetable_header WHERE exam_id=b.exam_id)='Final Term'
        THEN b.exam_date
        ELSE NULL
    END AS exam_date,


    CASE
        WHEN 
            (SELECT status_for_student FROM examtimetable_header WHERE exam_id=b.exam_id)='Show'
            AND 
            (SELECT mid_final FROM examtimetable_header WHERE exam_id=b.exam_id)='Final Term'
        THEN DATE_FORMAT(b.exam_date,'%W')
        ELSE NULL
    END AS Exam_Day,


    CASE
        WHEN 
            (SELECT status_for_student FROM examtimetable_header WHERE exam_id=b.exam_id)='Show'
            AND 
            (SELECT mid_final FROM examtimetable_header WHERE exam_id=b.exam_id)='Final Term'
        THEN b.exam_time
        ELSE NULL
    END AS Exam_Time,


    CASE
        WHEN 
            (SELECT status_for_student FROM examtimetable_header WHERE exam_id=b.exam_id)='Show'
            AND 
            (SELECT mid_final FROM examtimetable_header WHERE exam_id=b.exam_id)='Final Term'
        THEN student_exam_room
        ELSE NULL
    END AS exam_room,


    CASE
        WHEN (SELECT status FROM std_teacher_evaluation_status 
              WHERE student_id=a.student_id AND offer_no=a.offer_no LIMIT 1)='Y'
        THEN 'v'
        ELSE 'x'
    END AS TE,


    CASE
        WHEN (SELECT status FROM std_course_evaluation_status 
              WHERE student_id=a.student_id AND offer_no=a.offer_no LIMIT 1)='Y'
        THEN 'v'
        ELSE 'x'
    END AS CE,


    CASE
        WHEN 
            (SELECT status FROM std_teacher_evaluation_status 
             WHERE student_id=a.student_id AND offer_no=a.offer_no LIMIT 1)='Y'
        AND 
            (SELECT status FROM std_course_evaluation_status 
             WHERE student_id=a.student_id AND offer_no=a.offer_no LIMIT 1)='Y'
        THEN 'black'
        ELSE 'red'
    END AS the_color,


    IFNULL(Final_admitcard_Status,'N') AS Final,


    CASE
        WHEN 
            IFNULL(Final_admitcard_Status,'N')='N'
            AND b.exam_date IS NOT NULL
            AND b.exam_time IS NOT NULL
            AND (SELECT status_for_student FROM examtimetable_header WHERE exam_id=b.exam_id)='Show'
            AND (SELECT mid_final FROM examtimetable_header WHERE exam_id=b.exam_id)='Final Term'
        THEN 'Issue'
        ELSE NULL
    END AS Issue,


    final_admitcard_user,


    CASE
        WHEN IFNULL(Final_admitcard_Status,'N')='Y' THEN 'Cancel'
        ELSE NULL
    END AS Cancel,


    CASE
        WHEN IFNULL(final_admitcard_Status,'N')<>'N'
        THEN 'Print'
        ELSE NULL
    END AS PrintS


FROM STUDENT_COURSE_Reg_Report a

LEFT JOIN examtimetable b 
    ON a.offer_no = b.offer_no

WHERE student_id='$student_id'
AND base_offer_id IN (SELECT offer_id FROM active_offerings)

ORDER BY base_offer_id DESC, exam_date
");
        $final_cancel = fetchLowercaseResults($final_cancel);


        $offer = DB::select("
SELECT DISTINCT
    base_offer_id,
    b.exam_id,
    CONCAT(
        (SELECT offer_type FROM course_offering WHERE offer_id=a.base_offer_id),
        ' (',
        (SELECT exam_type FROM examtimetable_header WHERE exam_id=b.exam_id),
        ')'
    ) AS Offer_type
FROM STUDENT_COURSE_Reg_Report a
LEFT JOIN examtimetable b
    ON a.offer_no = b.offer_no
WHERE student_id='$student_id'
AND base_offer_id IN (SELECT offer_id FROM active_offerings)
ORDER BY Offer_type DESC
");
        $offer = fetchLowercaseResults($offer);


        // dd($offer);
        $data = "";
        $search_message = true;
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        if (isset($SubmitBtn)) {
            //     dd($request);

            $search_message = false;
            $student_id = $request->search_student;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')

                ->where('student_id', $student_id)
                ->first();
            $data = fetchLowercaseResults($data);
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
            where a.student_id='" . $student_id . "'
            and offer_type not in (select offer_type from temporary_not_showing_result
                                 where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "')
                                )
            order by semester_id");
        $semester = fetchLowercaseResults($semester);

        //     dd($mid);
        return view('student_center.exams.finalterm_admitcard')->with(['final' => $final, 'final_cancel' => $final_cancel, 'final_with_balance' => $final_with_balance, 'offer' => $offer, 'semester' => $semester, 'data' => $data, 'student_id' => $student_id, 'show_all_view' => $show_all_view, 'search_message' => $search_message, 'balance_total' => $balance_total]);
    }

    public function finaltermAdmitcard_issue($base_offer_id, $sid)
    {
        $base_offer_id = decrypt($base_offer_id);
        $student_id = decrypt($sid);
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        // Verification Code START
        $length = 4;
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $code = '';
        for ($i = 0; $i < $length; $i++) {
            $randomIndex = mt_rand(0, strlen($characters) - 1);
            $code .= $characters[$randomIndex];
        }
        $verification_code = $code . '-' . $student_id . '-' . date('ymd') . 'E' . $emp_id;
        // Verification Code END

        // dd($base_offer_id,$student_id,$emp_id);
        // status marks to Y when you click on issue link
        if ($base_offer_id != null) {
            $data = DB::table('student_course_registeration')->where('student_id', $student_id)->where('base_offer_id', $base_offer_id)->update(
                [
                    'final_admitcard_status' => 'Y',
                    'final_admitcard_verify' => $verification_code,
                    'final_admitcard_user' => $emp_id
                ]
            );
        }

        return back()->with('status', 'Record Added Successfully');
    }

    public function finaltermAdmitcard_cancel($base_offer_id, $sid)
    {
        // dd($base_offer_id,$sid);
        $base_offer_id = decrypt($base_offer_id);
        $student_id = decrypt($sid);
        $userprofile = session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        //  status marks to N when you click on issue link mid_admitcard_user will show who cancel the issued admitcard
        if ($base_offer_id != null) {
            $data = DB::table('student_course_registeration')->where('student_id', $student_id)->where('base_offer_id', $base_offer_id)->update(
                [
                    'final_admitcard_status' => 'N',
                    'final_admitcard_user' => $emp_id
                ]
            );
        }

        return back()->with('status', 'Record Added Successfully');
    }
    public function finalterm_admitcard_pdf($base_offer_id, $exam_id, $sid)
    {
        $base_offer_id = decrypt($base_offer_id);
        $exam_id = decrypt($exam_id);
        $student_id = decrypt($sid);

        $finalterm_exam_list = DB::select("
    SELECT 
        a.student_id,
        a.offer_no,
        a.course_id,
        a.course_title,
        b.exam_Date,
        DAYNAME(b.exam_date) AS Day,
        a.student_exam_room AS room_no,
        b.exam_time,
        CASE
            WHEN t.status='Y' THEN 'Y'
            ELSE 'N'
        END AS TE,
        CASE
            WHEN c.status='Y' THEN 'Y'
            ELSE 'N'
        END AS CE
    FROM student_course_reg_Report a
    LEFT JOIN examtimetable b ON a.offer_no = b.offer_no
    LEFT JOIN std_teacher_evaluation_status_view t 
        ON t.student_id = a.student_id AND t.offer_no = a.offer_no
    LEFT JOIN std_course_evaluation_status_view c 
        ON c.student_id = a.student_id AND c.offer_no = a.offer_no
    WHERE (b.exam_id = '" . $exam_id . "' OR b.offer_no IS NULL)
      AND a.base_offer_id = '" . $base_offer_id . "'
      AND a.student_id = '" . $student_id . "'
    ORDER BY a.base_offer_id DESC, b.exam_date
");

        $finalterm_exam_list = fetchLowercaseResults($finalterm_exam_list);


        $get_offer_data_forheading = DB::select("SELECT offer_type FROM course_offering WHERE offer_id='" . $base_offer_id . "'");
        $get_offer_data_forheading2 = DB::select("SELECT exam_type FROM examtimetable_header WHERE exam_id='" . $exam_id . "'");
        //Trial
        $get_offer_data_forheading = fetchLowercaseResults($get_offer_data_forheading);
        $get_offer_data_forheading2 = fetchLowercaseResults($get_offer_data_forheading2);

        //***SET HEADER***
        $userprofile = session()->get('userinfo');
        $login_username = $userprofile->emp_name;
        $data = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
        $data = fetchLowercaseResults($data);

        $std_name = $data->student_name;
        //dd($std_name);
        $std_faculty_id = $data->faculty_id;

        $image_blob = DB::table('students_pictures')
            ->where('student_id', $student_id)
            ->first();
        $image_blob = fetchLowercaseResults($image_blob);

        if (isset($image_blob)) {
            $std_pic = $image_blob->pic;
        } else {
            $std_pic = "";
        }

        PDF::setHeaderCallback(function ($pdf) use ($data, $std_pic, $get_offer_data_forheading, $get_offer_data_forheading2) {

            // Set font


            $userutl = public_path("/assets/images/payslip-logo.jpg");

            PDF::Image($userutl, 48, 0, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
            PDF::SetXY(0, 0);

            PDF::SetFont('times', '', 18);
            PDF::Text(67, 3, "HAMDARD UNIVERSITY");

            PDF::SetFont('times', '', 10);
            PDF::Text(67, 10, "" . $data->project . "");

            PDF::SetFont('times', '', 10);
            PDF::Text(67, 14, "" . $data->faculty . "");

            PDF::SetFont('times', '', 10);
            PDF::Text(67, 18, "" . $data->program . "");


            PDF::SetFont('times', 'B', 13);
            PDF::Text(60, 24, "Admit Card");
            PDF::Text(85, 24, "" . isset($get_offer_data_forheading2[0]->exam_type) ? $get_offer_data_forheading2[0]->exam_type : '' . "");
            PDF::Text(85, 30, "" . isset($get_offer_data_forheading[0]->offer_type) ? $get_offer_data_forheading[0]->offer_type : '' . ")");
            PDF::SetFont('times', 'B', 10);
            PDF::Text(1, 38, "Enrollment No: " . $data->reg_no . "");
            PDF::Text(1, 44, "Student ID:       " . $data->student_id . " ");

            if ($data->gender == "Female") {
                PDF::Text(1, 49, "Student Name:  " . $data->student_name . " D/O " . $data->father_name . "");
            } else {
                PDF::Text(1, 49, "Student Name:  " . $data->student_name . " S/O " . $data->father_name . "");
            }

            PDF::Text(130, 38, "Sem/Year:");
            PDF::Text(150, 38, $data->semester);

            PDF::Text(130, 44, "ClassCode:");
            PDF::Text(150, 44, $data->class_code);

            PDF::Text(130, 49, "Seat No:");

            $pdf->Image('@' . $std_pic, 182, 15, 23, 25, '', '', '', false, 300, '', false, false, 0, false, false, false);

            $PgNo = "Page " . PDF::getAliasNumPage() . " of " . PDF::getAliasNbPages();
            PDF::SetFont('times', '', 9);
            PDF::Text(180, 2, " " . $PgNo . " ");

            PDF::SetFont('times', '', 9);
            PDF::Text(180, 6, " " . date('D d M Y') . "");

            PDF::SetFont('times', '', 9);
            PDF::Text(182, 10, "(" . date('h:m a') . ")");

            $pdf->SetY(-500);
            $pdf->SetFont('helvetica', 'I', 8);
            PDF::Cell(517, 1, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
        });

        //***SET Footer***
        PDF::setFooterCallback(function ($pdf) {
            $pdf->SetY(-15);
            $style16 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(150, 285, 209, 285, $style16);
            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(160, 287, "Controller of Examinations");
        });
        //AR
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Final Term Admit Card');
        PDF::SetSubject('Final Term Admit Card');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // set margins
        PDF::SetMargins(24, 60);
        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        PDF::AddPage();

        PDF::SetFont('times', '', 10);

        $tbl = '<table border="1">
        <tr>
        <th align="start" style="width:326px;height:22px;"> <b>Subject Title</b></th>
        <th align="center" style="width:23px;"><b>Att</b></th>
        <th align="center" style="width:23px;"><b>TE</b></th>
        <th align="center" style="width:23px;"><b>CE</b></th>
        <th align="center" style="width:80px;"><b>Exam Date</b></th>
        <th align="center" style="width:80px;"><b>Exam Day</b></th>
        <th align="center" style="width:107px;"><b>Time</b></th>
        <th align="center" style="width:75px;"><b>Room</b></th>
        </tr>';

        foreach ($finalterm_exam_list as $key => $data) {

            // if ($data->offer_no) {
            //     $std_att=DB::table('individual_std_attendance_per')->where('student_id',$data->student_id)->where('offer_no',$data->offer_no)->first();
            //     $std_attendance="Y";
            // } else {
            //     $std_attendance="N";
            // }
            // Trial Start
            $text_color_line_through = "";
            if ($data->offer_no) {
                $std_att = DB::table('individual_std_attendance_per')->where('student_id', $data->student_id)->where('offer_no', $data->offer_no)->first();
                $get_req_att_per = DB::table('course_offering')->where('offer_id', $base_offer_id)->first();

                $std_att = fetchLowercaseResults($std_att);
                $get_req_att_per = fetchLowercaseResults($get_req_att_per);

                if (isset($get_req_att_per)) {
                    $required_per = $get_req_att_per->req_attendance_per;
                } else {
                    $required_per = null;
                }

                // dd($std_att,$get_req_att_per);
                if (isset($std_att->per) && $required_per != null) {

                    if ($std_att->per >= $required_per || $std_faculty_id == 1 && $std_att->per >= 70) {
                        $std_attendance = "Y";
                        $text_color_line_through = "";
                    } else {
                        $std_attendance = "N";
                        $text_color_line_through = "color:red;text-decoration: line-through;";
                    }
                } else {
                    $std_attendance = "Y";
                }
            } else {
                $std_attendance = "N";
            }

            // Trial End

            if (isset($data->exam_date)) {
                $exam_date_view = date('d-M-Y', strtotime($data->exam_date));
            } else {
                $exam_date_view = "";
            }

            $tbl .= '<tr style="' . $text_color_line_through . '">';
            $tbl .= '<td align="start" style="width:326px;height:18px;"> ' . $data->course_title . '</td>';
            $tbl .= '<td align="center" style="width:23px;">' . $std_attendance . '</td>';
            $tbl .= '<td align="center" style="width:23px;">' . $data->te . '</td>';
            $tbl .= '<td align="center" style="width:23px;">' . $data->ce . '</td>';
            $tbl .= '<td align="center" style="width:80px;">' . $exam_date_view . '</td>';
            $tbl .= '<td align="center" style="width:80px;">' . $data->day . '</td>';
            $tbl .= '<td align="center" style="width:107px;">' . $data->exam_time . '</td>';
            $tbl .= '<td align="center" style="width:75px;">' . $data->room_no . '</td>';
            $tbl .= '</tr>';
        }
        // For Final Term
        $tbl .= '<tr>';
        $tbl .= '<td align="center" style="background-color:#cdcfcf;height:37px;" colspan="8"><strong>Note: Please bring your Admit Card to the hall positively, otherwise a fine of Rs 500/- will be levied for issuance of a duplicate.
        Student are not allowed in paper if Att,TE,CE not meet Att: Attendance Criteria TE: Teacher Evaluation CE: Course Evaluation</strong></td>';
        $tbl .= '</tr>';


        $tbl .= '</table>';

        PDF::SetXY(5, 60);
        PDF::writeHTMLCell(210, 8, 0, 56, $tbl, 0, 0, 0, true, 'C', true);
        $style = array(
            'border' => 0,
            'vpadding' => 'auto',
            'hpadding' => 'auto',
            'fgcolor' => array(0, 0, 0),
            'bgcolor' => false, //array(255,255,255)
            'module_width' => 1, // width of a single module in points
            'module_height' => 1 // height of a single module in points
        );

        $get_verification_code = DB::table('student_course_registeration')->where(['base_offer_id' => $base_offer_id, 'student_id' => $student_id])->first();

        $get_verification_code = fetchLowercaseResults($get_verification_code);

        if (isset($get_verification_code->mid_admitcard_verify)) {
            $code = $get_verification_code->mid_admitcard_verify;
        } else {
            $code = "";
        }
        PDF::write2DBarcode($code, 'QRCODE,Q', 0, 5, 25, 25, $style, 'N');
        PDF::Output('Finalterm_admitCard-' . $student_id . '.pdf', 'I');
        // Trial
        // return view('pdf.finalterm_admitcard_pdf',compact('base_offer_id','exam_id','student_id'));
    }




    // public function unofficialTranscriptbreakupView(Request $request)
    // {
    //     // dd(Session::get('search_student'));
    //     $data = "";
    //     $semester = "";
    //     $semester1 = [];
    //     $student_id = '';
    //     $cgpa = [];
    //     $cgpa_including = [];
    //     $offer_type = [];
    //     $degree_completion_status = [];
    //     $grading_criteria = [];
    //     $assm_gpa = [];

    //     $assm_gpa = [];
    //     // $student_id = $request->input('searchstudents');
    //     $this->SearchStudentRequestSession($request);
    //     $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
    //     $searchStudent = session('search_student');
    //     $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
    //     $year = explode('-', $student_id);

    //     $semester1 = DB::select("select
    //     distinct semester_id,
    //      (select semester_name from semesters where semester_id=a.semester_id) as Semester
    //     from students_pass_and_fail_exams a
    //     where a.student_id='" . $student_id . "'
    //     and offer_type not in (select offer_type from temporary_not_showing_result
    //                          where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "')
    //                         )
    //     order by semester_id");

    //     $offer_type = DB::select("select
    //     semester_id,a.offer_type
    //     from students_pass_and_fail_exams a
    //     where a.student_id='" . $student_id . "'
    //     and offer_type not in (select offer_type from temporary_not_showing_result
    //                          where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "'))
    //     order by semester_id ");

    //     // dd($offer_type);


    //     $vab = '';
    //     //        $blnc_type=DB::select("select offer_type as v_offer_type,fbalance as v_fbalance,hbalance as v_hbalance,tbalance as v_tbalance
    //     //        from student_balance_on_offer_type
    //     //        where  student_id=''");

    //     //        $offer_type=DB::select("select offer_type as v_offer_type,fbalance as v_fbalance,hbalance as v_hbalance,tbalance as v_tbalance
    //     //        from student_balance_on_offer_type
    //     //        where  student_id='".$userinfo->student_id."'");
    //     //        dd($offer_type);

    //     //        $blnc_type=DB::select("select * from student_balance_on_offer_type where student_id = ''
    //     //");
    //     //        dd($blnc_type);
    //     $cgpa = DB::select("select
    //     semester_id,
    //     (select semester_name from semesters where semester_id=a.semester_id) as Semester,
    //     sum(credit_hrs) as credit_hrs,
    //     round(sum(gpa*credit_hrs)/sum(credit_hrs),2) as Semester_GPA
    //     from students_pass_and_fail_exams a
    //     where student_id='" . $student_id . "'
    //     and offer_type not in (select offer_type from temporary_not_showing_result
    //                          where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "')
    //                         )
    //     and grade not in ('I','W','E')
    //     group by student_id,semester_id
    //     order by semester_id");


    //     $grading_criteria = DB::select("select
    //             MIN_GRADE,
    //             MAX_GRADE,
    //             GRADE,
    //             GPA
    //             from CLASS_CODE_GRADE_CRIETERIA
    //             where class_code_id in ( select class_code_id from students_enrollment_report where student_id='" . $student_id . "')
    //             order by min_grade desc
    //             ");


    //     //dd($grading_criteria);

    //     $cgpa_including = DB::select("select 'CGPA Including Fail Courses' label,cgpa value,null pct
    //             from cgpa_students_including_f
    //             where student_id='" . $student_id . "'
    //             union all
    //             select 'CGPA excluding Fail Courses' as label,cgpa,1 pct
    //             from cgpa_students_excluding_f
    //             where student_id='" . $student_id . "' ");
    //     // dd($cgpa_including);
    //     $degree_completion_status = DB::select("    select 'Required Credit Hrs ' as ALERT_TITLE,'No of credit hours required for degree completion' as ALERT_DESC,to_char(credit_hrs) ALERT_ACTION
    //     from main_class_codes
    //     where class_code_id=(select class_code_id from students_enrollment where student_id='" . $student_id . "')
    //     union all
    //     select 'Passed Credit Hrs ','No of credit hours passed by the student',to_char(sum(credit_hrs)) from students_pass_exams
    //     where student_id='" . $student_id . "'
    //     union all
    //     select
    //      'Degree Status','Either student elgible for degree or not',
    //     case
    //       when (select sum(credit_hrs) from students_pass_exams where student_id='" . $student_id . "')>=(select credit_hrs from main_class_codes where class_code_id=(select class_code_id from students_enrollment where student_id='" . $student_id . "')) then
    //        'Eligible For Degree (completed)'
    //     else
    //        'Not Eligible For Degree (Incomplete)'
    //     end alert_action
    //     from dual
    // ");
    //     //dd($degree_completion_status);
    //     //
    //     //        return view('examination.marksheet',['cgpa'=>$cgpa,'grading_criteria'=>$grading_criteria,
    //     //            'cgpa_including'=>$cgpa_including,'semester'=>$semester,'offer_type'=>$offer_type,
    //     //            'degree_completion_status'=>$degree_completion_status]);
    //     $data = "";
    //     $search_message = true;
    //     $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
    //     // if (isset( $SubmitBtn)) {
    //     // dd($request);
    //     $search_message = false;
    //     $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
    //     // $data=StudentEnrollment::where('student_id',$student_id)->first();
    //     $emp_id = Auth::user()->emp_id;
    //     $data = DB::table('students_enrollment_report')
    //         ->whereIn('project_id', function ($query) use ($emp_id) {
    //             $query->select('project_id')
    //                 ->from(DB::raw("table(populate_projects('$emp_id'))"));
    //         })
    //         ->whereIn('faculty_id', function ($query) use ($emp_id) {
    //             $query->select('faculty_id')
    //                 ->from(DB::raw("table(populate_faculties('$emp_id'))"));
    //         })
    //         ->where('student_id', $student_id)
    //         ->first();


    //     if ($data != "") {
    //         $show_all_view = true;
    //     } else {
    //         $show_all_view = false;
    //     }
    //     return view('student_center.exams.unofficial_transcript_breakup', compact(
    //         'student_id',
    //         'semester',
    //         'data',
    //         'cgpa',
    //         'cgpa_including',
    //         'degree_completion_status',
    //         'offer_type',
    //         'grading_criteria',
    //         'semester1',
    //         'assm_gpa'
    //     ));
    // }




    public function unofficialTranscriptbreakupView(Request $request)
    {
        //        dd($blnc_type);
        //dd($request);
        $assm_gpa = [];
        // $student_id = $request->input('searchstudents');
        $this->SearchStudentRequestSession($request);
        $submitbtn = session('submitbtn'); // 'submitbtn' ki value retrieve karna
        $searchStudent = session('search_student');
        $student_id = isset($request->search_student) ? $request->search_student : $searchStudent;
        $year = explode('-', $student_id);

        $semester1 = DB::select("select
        distinct semester_id,
         (select semester_name from semesters where semester_id=a.semester_id) as Semester
        from students_pass_and_fail_exams a
        where a.student_id='" . $student_id . "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "')
                            )
        order by semester_id");

        $offer_type = DB::select("select
        semester_id,a.offer_type
        from students_pass_and_fail_exams a
        where a.student_id='" . $student_id . "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "'))
        order by semester_id ");

        // dd($offer_type);


        $vab = '';
        //        $blnc_type=DB::select("select offer_type as v_offer_type,fbalance as v_fbalance,hbalance as v_hbalance,tbalance as v_tbalance
        //        from student_balance_on_offer_type
        //        where  student_id=''");

        //        $offer_type=DB::select("select offer_type as v_offer_type,fbalance as v_fbalance,hbalance as v_hbalance,tbalance as v_tbalance
        //        from student_balance_on_offer_type
        //        where  student_id='".$userinfo->student_id."'");
        //        dd($offer_type);

        //        $blnc_type=DB::select("select * from student_balance_on_offer_type where student_id = ''
        //");
        //        dd($blnc_type);
        $cgpa = DB::select("select
        semester_id,
        (select semester_name from semesters where semester_id=a.semester_id) as Semester,
        sum(credit_hrs) as credit_hrs,
        round(sum(gpa*credit_hrs)/sum(credit_hrs),2) as Semester_GPA
        from students_pass_and_fail_exams a
        where student_id='" . $student_id . "'
        and offer_type not in (select offer_type from temporary_not_showing_result
                             where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='" . $student_id . "')
                            )
        and grade not in ('I','W','E')
        group by student_id,semester_id
        order by semester_id");


        $grading_criteria = DB::select("select
                MIN_GRADE,
                MAX_GRADE,
                GRADE,
                GPA
                from CLASS_CODE_GRADE_CRIETERIA
                where class_code_id in ( select class_code_id from students_enrollment_report where student_id='" . $student_id . "')
                order by min_grade desc
                ");


        //dd($grading_criteria);

        $cgpa_including = DB::select("select 'CGPA Including Fail Courses' label,cgpa value,null pct
                from cgpa_students_including_f
                where student_id='" . $student_id . "'
                union all
                select 'CGPA excluding Fail Courses' as label,cgpa,1 pct
                from cgpa_students_excluding_f
                where student_id='" . $student_id . "' ");
        // dd($cgpa_including);
        $degree_completion_status = DB::select("    select 'Required Credit Hrs ' as ALERT_TITLE,'No of credit hours required for degree completion' as ALERT_DESC,to_char(credit_hrs) ALERT_ACTION
        from main_class_codes
        where class_code_id=(select class_code_id from students_enrollment where student_id='" . $student_id . "')
        union all
        select 'Passed Credit Hrs ','No of credit hours passed by the student',to_char(sum(credit_hrs)) from students_pass_exams
        where student_id='" . $student_id . "'
        union all
        select
         'Degree Status','Either student elgible for degree or not',
        case
          when (select sum(credit_hrs) from students_pass_exams where student_id='" . $student_id . "')>=(select credit_hrs from main_class_codes where class_code_id=(select class_code_id from students_enrollment where student_id='" . $student_id . "')) then
           'Eligible For Degree (completed)'
        else
           'Not Eligible For Degree (Incomplete)'
        end alert_action
        from dual
    ");
        //dd($degree_completion_status);
        //
        //        return view('examination.marksheet',['cgpa'=>$cgpa,'grading_criteria'=>$grading_criteria,
        //            'cgpa_including'=>$cgpa_including,'semester'=>$semester,'offer_type'=>$offer_type,
        //            'degree_completion_status'=>$degree_completion_status]);
        $data = "";
        $search_message = true;
        $SubmitBtn = isset($request->submitbtn) ? $request->submitbtn : $submitbtn;
        if (isset($SubmitBtn)) {
            // dd($request);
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
        // $semester = DB::select("select
        // distinct semester_id,
        //  (select semester_name from semesters where semester_id=a.semester_id) as Semester
        // from students_pass_and_fail_exams a
        // where a.student_id='".$student_id."'
        // and offer_type not in (select offer_type from temporary_not_showing_result
        //                      where (project_id,faculty_id) in (select project_id,faculty_id from students_Enrollment_report where student_id='".$student_id."')
        //                     )
        // order by semester_id");
        return view('student_center.exams.unofficial_transcript_breakup', compact(
            'student_id',
            'data',
            'cgpa',
            'cgpa_including',
            'degree_completion_status',
            'offer_type',
            'grading_criteria',
            'semester1',
            'assm_gpa',
            'search_message',
            'show_all_view'
        ));
    }

    public function getOfferDetails(Request $request)
    {
        $offer_no = $request->input('offer_no');
        $student_id = $request->input('student_id');

        // Query to fetch the data based on the offer_no
        $offerDetails = DB::table('sessional_exams as a')
            ->select(
                DB::raw('(select class_code from students_enrollment_report where student_id=a.student_id) as class_code'),
                'a.student_id',
                DB::raw('(select student_name from students_enrollment_report where student_id=a.student_id) as student_name'),
                'a.offer_no',
                DB::raw('(select course_title from courses where course_id=a.course_id) as course_title'),
                DB::raw('(select exam_title from sessional_exam_types where sessional_exam_id=a.sessional_exam_id) as exam_title'),
                'a.total_marks',
                'a.obtained_marks',
                'a.sub_activity'
            )
            ->where('a.student_id', $student_id)  // Adjust based on your actual filtering logic
            ->where('a.offer_no', $offer_no)
            ->orderBy('exam_title')  // Order by exam_title
            ->get();


        // Return a view with the offer details (to be shown inside the modal)
        return view('student_center.exams.offer_details_modal', compact('offerDetails'));
    }
}

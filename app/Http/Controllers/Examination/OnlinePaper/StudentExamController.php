<?php

namespace App\Http\Controllers\Examination\OnlinePaper;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpParser\Node\Stmt\Foreach_;
use Session;
use PDF;
use Auth;
use App\Traits\SearchStudentSessionData;
use stdClass;

class StudentExamController extends Controller
{
    use SearchStudentSessionData;
    public function semesterModification(Request $request)
    {
        $searchstudent = $request->input('searchstdid');
        $data = [];
        $student_id = "";
        $courses = [];
        $dataset = [];
        $semester = [];
        $id_emp = "";
        $edit_exam = [];
        $semester_wise_cgpa = [];
        return view('examination.student_semester_modification.index', [
            'data' => $data,
            'semester_wise_cgpa' => $semester_wise_cgpa,
            'searchstudent' => $searchstudent,
            'student_id' => $student_id,
            'dataset' => $dataset,
            'semester' => $semester,
            'courses' => $courses,
            'id_emp' => $id_emp,
            'edit_exam' => $edit_exam
        ]);
    }

    public function semesterModificationResult(Request $request)
    {
        // dd($request->all());
        $searchstudent = strtoupper($request->input('searchstudents'));
        $emp_id = $request->session()->get('userinfo');
        $id_emp = $emp_id->emp_id;
        $data = "";
        $semester_wise_cgpa = [];
        $search_message = true;
        if (isset($request->submitbtn)) {
            $search_message = false;
            $student_id = $request->searchstudents;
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

        //     $dataset = DB::select("
        //     SELECT
        //         a.semester_id,
        //         s.semester_name AS Semester,
        //         a.course_id,
        //         a.class_code_id,
        //         c.class_code,
        //         b.reg_no,
        //         co.course_code,
        //         INITCAP(co.course_title) AS course_title,
        //         CAST(co.credit_hrs AS NUMBER) AS credit_hrs,
        //         a.obtained_marks,
        //         a.total_marks,
        //         a.grade,
        //         a.gpa,
        //         a.gpa * CAST(co.credit_hrs AS NUMBER) AS Grade_Point,
        //         CASE
        //             WHEN a.grade <> 'E' THEN 'Edit'
        //             ELSE NULL
        //         END AS Edit,
        //         NVL(se_data.occurrence, 0) AS Occurrence
        //     FROM students_pass_and_fail_exams a
        //     INNER JOIN students_enrollment b ON a.student_id = b.student_id
        //     INNER JOIN main_class_codes c ON a.class_code_id = c.class_code_id
        //     INNER JOIN semesters s ON a.semester_id = s.semester_id
        //     INNER JOIN courses co ON a.course_id = co.course_id
        //     LEFT JOIN (
        //         SELECT student_id, course_id, COUNT(*) AS occurrence
        //         FROM students_exams
        //         GROUP BY student_id, course_id
        //     ) se_data ON se_data.student_id = a.student_id AND se_data.course_id = a.course_id
        //     WHERE
        //         (:searchstudent IS NULL
        //         OR UPPER(b.student_name) LIKE '%' || UPPER(:searchstudent) || '%'
        //         OR UPPER(a.student_id) LIKE '%' || UPPER(:searchstudent) || '%'
        //         OR UPPER(c.class_code) LIKE '%' || UPPER(:searchstudent) || '%'
        //         OR UPPER(b.reg_no) LIKE '%' || UPPER(:searchstudent) || '%')
        // ", ['searchstudent' => $searchstudent]);


        $dataset = DB::select("
    SELECT
        se_s.semester_id AS semester_id,
        se_s.semester_name AS Semester,
        a.course_id,
        a.class_code_id,
        c.class_code,
        b.reg_no,
        co.course_code,
        INITCAP(co.course_title) AS course_title,
        CAST(co.credit_hrs AS NUMBER) AS credit_hrs,
        a.obtained_marks,
        a.total_marks,
        a.grade,
        a.gpa,
        a.gpa * CAST(co.credit_hrs AS NUMBER) AS Grade_Point,
        CASE
            WHEN a.grade <> 'E' THEN 'Edit'
            ELSE NULL
        END AS Edit,
        NVL(se_data.occurrence, 0) AS Occurrence
    FROM students_pass_and_fail_exams a
    LEFT JOIN students_enrollment b ON a.student_id = b.student_id
    LEFT JOIN main_class_codes c ON a.class_code_id = c.class_code_id
    LEFT JOIN semesters s ON a.semester_id = s.semester_id
    LEFT JOIN courses co ON a.course_id = co.course_id
    LEFT JOIN (
        SELECT student_id, course_id, COUNT(*) AS occurrence
        FROM students_pass_and_fail_exams
        GROUP BY student_id, course_id
    ) se_data ON se_data.student_id = a.student_id AND se_data.course_id = a.course_id
    LEFT JOIN students_pass_and_fail_exams se ON se.student_id = a.student_id AND se.course_id = a.course_id
    LEFT JOIN semesters se_s ON se.semester_id = se_s.semester_id
    WHERE
        (:searchstudent IS NULL
        OR UPPER(b.student_name) LIKE '%' || UPPER(:searchstudent) || '%'
        OR UPPER(a.student_id) LIKE '%' || UPPER(:searchstudent) || '%'
        OR UPPER(c.class_code) LIKE '%' || UPPER(:searchstudent) || '%'
        OR UPPER(b.reg_no) LIKE '%' || UPPER(:searchstudent) || '%')
", ['searchstudent' => $searchstudent]);




        // dd($dataset);




        $courses = DB::select("
        select course_title,course_id from courses
        where course_id in (select course_id from class_code_Semester_courses where class_Code_id=(select class_code_id from students_enrollment where student_id='" . $searchstudent . "'))
        order by course_title");

        $edit_exam = DB::select("select * from students_exams where course_id='" . $request->course_id . "'
        and student_id='" . $request->student_id . "'");



        $semester_wise_cgpa = DB::select("
            SELECT
                semester_id,
                (SELECT semester_name FROM semesters WHERE semester_id = a.semester_id) AS Semester,
                SUM(credit_hrs) AS credit_hrs,
                ROUND(SUM(gpa * NVL(credit_hrs, 0)) / SUM(credit_hrs), 2) AS Semester_GPA
            FROM students_pass_and_fail_exams a
            WHERE student_id = :searchstudent
                AND (
                    SELECT se.CLASS_CODE_ID
                    FROM students_enrollment se
                    WHERE se.STUDENT_ID = :searchstudent
                ) IN (
                    SELECT mcc.CLASS_CODE_ID
                    FROM main_class_codes mcc
                    WHERE mcc.GRADING_POLICY = 'GPA'
                )
                AND grade <> 'E'
            GROUP BY student_id, semester_id

            UNION ALL

            SELECT
                semester_id,
                (SELECT semester_name FROM semesters WHERE semester_id = spfe.semester_id) AS Semester,
                NULL,
                ROUND(SUM(NVL(spfe.OBTAINED_MARKS, 0)) * 100 / SUM(NVL(spfe.TOTAL_MARKS, 0)), 1) AS Percentage
            FROM students_pass_and_fail_exams spfe
            WHERE spfe.STUDENT_ID = :searchstudent
                AND (
                    SELECT se.CLASS_CODE_ID
                    FROM students_enrollment se
                    WHERE se.STUDENT_ID = :searchstudent
                ) IN (
                    SELECT mcc.CLASS_CODE_ID
                    FROM main_class_codes mcc
                    WHERE mcc.GRADING_POLICY = 'PER'
                )
                AND grade <> 'E'
            GROUP BY spfe.semester_id
            ORDER BY semester_id
        ", ['searchstudent' => $searchstudent]);

        // dd($semester_wise_cgpa);


        return view('examination.student_semester_modification.index', [
            'data' => $data,
            'semester_wise_cgpa' => $semester_wise_cgpa,
            'show_all_view' => $show_all_view,
            'searchstudent' => $searchstudent,
            'student_id' => $student_id,
            'dataset' => $dataset,
            'semester' => $semester,
            'courses' => $courses,
            'id_emp' => $id_emp,
            'edit_exam' => $edit_exam
        ]);
    }

    public function editStudentSemesterModification(Request $request)
    {
        // dd($request->all());
        $searchstudent = $request->student_id;
        $emp_id = $request->session()->get('userinfo');
        $id_emp = $emp_id->emp_id;

        $data = [];
        $student_id = "";
        $studentId = $request->input('student_id');
        $courseId = $request->input('course_id');
        $courses = DB::table('courses')
            ->select('course_title', 'course_id')
            ->whereIn('course_id', function ($query) use ($studentId) {
                $query->select('course_id')
                    ->from('class_code_semester_courses')
                    ->where('class_code_id', function ($subQuery) use ($studentId) {
                        $subQuery->select('class_code_id')
                            ->from('students_enrollment')
                            ->where('student_id', $studentId)
                            ->limit(1); // in case there's more than one
                    });
            })
            ->get();
        // dd($courses);
        $semester = DB::table('semesters')
            ->select('semester_name', 'semester_id')
            ->where('semester_id', '<>', -1)
            ->whereIn('semester_id', function ($query) use ($studentId) {
                $query->select('semester_id')
                    ->from('program_semesters')
                    ->where('program_id', function ($subQuery) use ($studentId) {
                        $subQuery->select('program_id')
                            ->from('students_enrollment_report')
                            ->where('student_id', $studentId)
                            ->limit(1);
                    });
            })
            ->orderBy('semester_id')
            ->get();
        $results = DB::select("
            SELECT
                ROWIDTOCHAR(ROWID) AS row_id,
                STUDENT_ID,
                OFFER_NO,
                CLASS_CODE_ID,
                EXAM_DATE,
                SEMESTER_ID,
                COURSE_ID,
                EMP_ID,
                ENTRY_USER,
                ENTRY_DATE,
                (SELECT course_title FROM courses WHERE course_id = a.course_id) AS Course,
                (SELECT credit_hrs FROM courses WHERE course_id = a.course_id) AS CrHrs,
                (SELECT emp_name FROM employees WHERE emp_id = a.emp_id) AS emp_name,
                (SELECT emp_name FROM employees WHERE emp_id = a.entry_user) AS Entry_User_Display,
                written_test,
                written_test_obt,
                CASE
                    WHEN update_date IS NULL THEN 'black'
                    WHEN update_date IS NOT NULL THEN 'red'
                END AS the_color
            FROM STUDENTS_EXAMS a
            WHERE student_id = :student_id
              AND (
                  (course_id = :course_id AND :course_id IS NOT NULL)
                  OR (:course_id IS NULL AND TO_DATE(exam_date) = TO_DATE(SYSDATE))
                  OR (course_id IS NULL)
              )
            ORDER BY EXAM_DATE DESC
        ", [
            'student_id' => $studentId,
            'course_id' => $courseId,
        ]);

        // dd($results);
        $dataset = [];
        return view('examination.student_semester_modification.edit', [
            'data' => $data,
            'courses' => $courses,
            'semester' => $semester,
            'searchstudent' => $searchstudent,
            'student_id' => $student_id,
            'dataset' => $dataset,
            'id_emp' => $id_emp,
            'results' => $results
        ]);
    }
    public function updateStudentSemesterModification(Request $request)
    {

        // dd($request->all());
        // Update Rows
        if ($request->has('rows')) {
            foreach ($request->rows as $row) {
                DB::table('students_exams')
                    ->where('student_id', $row['student_id'])
                    ->where('offer_no', $row['offer_no'])
                    ->update([
                        'course_id'    => $row['course_id'],
                        'semester_id'  => $row['semester_id'],
                    ]);
            }
        }

        // if ($request->has('delete_rows')) {
        //     foreach ($request->delete_rows as $rowKey) {
        //         [$student_id, $offer_no, $course_id] = explode('_', $rowKey);

        //         DB::table('students_exams')
        //             ->where('student_id', $student_id)
        //             ->where('offer_no', $offer_no)
        //             ->delete();
        //     }
        // }

        return redirect()->back()->with('success', 'Records updated successfully');
    }

    public function index(Request $request)
    {
        $user = Session::get('userinfo');

        $emp_code = $user->emp_id;

        $current = DB::select("SELECT
            course_id,
            (SELECT course_title FROM courses WHERE course_id = a.course_id) AS course_title,
            emp_id,
            Teacher,
            offer_id,
            a.offer_no,
            a.credit_Hrs AS CrHrs,
            total_marks,
            NVL((SELECT COUNT(offer_no) FROM sessional_exams_activities WHERE offer_no = a.offer_no), 0) AS Exams_Set,
            NVL((SELECT SUM(total_marks) FROM sessional_exams_activities WHERE offer_no = a.offer_no), 0) AS Marks_Set,
            (SELECT COUNT(DISTINCT sessional_exam_id) FROM sessional_exams WHERE offer_no = a.offer_no) AS Exams_Entered,
            ROUND(
                (SELECT SUM(total_marks) FROM sessional_exams WHERE offer_no = a.offer_no) /
                (SELECT COUNT(DISTINCT student_id) FROM sessional_exams WHERE offer_no = a.offer_no)
            ) AS Marks_Entered,
            CASE
                WHEN total_marks = (SELECT SUM(total_marks) FROM sessional_exams_activities WHERE offer_no = a.offer_no) THEN 'Add'
                ELSE NULL
            END AS Add_Exam,
            (SELECT program_short_name FROM programs WHERE program_id = a.program_id) AS Program,
            'Print' AS Print,
            CASE
                WHEN (SELECT obe_implementation FROM programs WHERE program_id IN (SELECT program_id FROM all_offerings WHERE offer_no = a.offer_no)) = 'Y' THEN 'CQI'
                ELSE NULL
            END AS CQI,
            NVL(Result_status, 'Pending') AS Result_status,
            offer_type
            FROM
            active_offerings a
            WHERE
            emp_id = '$emp_code'
            ORDER BY
            course_title, a.offer_id DESC");

        // $offer = DB::select(
        //     "
        //     select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-6)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-6)) type2 from dual
        //     union all
        //     select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-4)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-4)) type2 from dual
        //     union all
        //     select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-4)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-4)) type2 from dual
        //     union all
        //     select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-3)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-3)) type2 from dual
        //     union all
        //     select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-3)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-3)) type2 from dual
        //     union all
        //     select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
        //     union all
        //     select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
        //     union all
        //     select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
        //     union all
        //     select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
        //     union all
        //     select to_char('Spring-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual
        //     union all
        //     select to_char('Summer-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual
        //     union all
        //     select to_char('Fall-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual"
        // );

      $offer = DB::select("
    SELECT CONCAT('Spring-', YEAR(CURDATE()) - 6) AS type1, CONCAT('Spring-', YEAR(CURDATE()) - 6) AS type2
    UNION ALL
    SELECT CONCAT('Spring-', YEAR(CURDATE()) - 4) AS type1, CONCAT('Spring-', YEAR(CURDATE()) - 4) AS type2
    UNION ALL
    SELECT CONCAT('Fall-', YEAR(CURDATE()) - 4) AS type1, CONCAT('Fall-', YEAR(CURDATE()) - 4) AS type2
    UNION ALL
    SELECT CONCAT('Spring-', YEAR(CURDATE()) - 3) AS type1, CONCAT('Spring-', YEAR(CURDATE()) - 3) AS type2
    UNION ALL
    SELECT CONCAT('Fall-', YEAR(CURDATE()) - 3) AS type1, CONCAT('Fall-', YEAR(CURDATE()) - 3) AS type2
    UNION ALL
    SELECT CONCAT('Spring-', YEAR(CURDATE()) - 2) AS type1, CONCAT('Spring-', YEAR(CURDATE()) - 2) AS type2
    UNION ALL
    SELECT CONCAT('Fall-', YEAR(CURDATE()) - 2) AS type1, CONCAT('Fall-', YEAR(CURDATE()) - 2) AS type2
    UNION ALL
    SELECT CONCAT('Spring-', YEAR(CURDATE()) - 1) AS type1, CONCAT('Spring-', YEAR(CURDATE()) - 1) AS type2
    UNION ALL
    SELECT CONCAT('Fall-', YEAR(CURDATE()) - 1) AS type1, CONCAT('Fall-', YEAR(CURDATE()) - 1) AS type2
    UNION ALL
    SELECT CONCAT('Spring-', YEAR(CURDATE())) AS type1, CONCAT('Spring-', YEAR(CURDATE())) AS type2
    UNION ALL
    SELECT CONCAT('Summer-', YEAR(CURDATE())) AS type1, CONCAT('Summer-', YEAR(CURDATE())) AS type2
    UNION ALL
    SELECT CONCAT('Fall-', YEAR(CURDATE())) AS type1, CONCAT('Fall-', YEAR(CURDATE())) AS type2
");
        $employees = DB::table('employees as e')->select('e.emp_id', 'e.emp_name', 'a.designation', 'd.department_name')
            ->leftJoin('emp_designation as a', 'a.designation_id', '=', 'e.designation_id') // Join with projects table
            ->leftJoin('departments as d', 'd.department_id', '=', 'e.department_id') // Join with projects table
            ->where('e.emp_status', 'Active')
            ->orderBy('e.emp_name', 'ASC')
            ->get();


        $kube_pass = DB::select("select * from kube_teachers_password where emp_id='" . $emp_code . "' ");
        //dd($kube_pass[0]->emp_id);
        $result = [];
        return view('examination.online_paper.student_exam', [
            'result' => $result,
            'offer' => $offer,
            'current' => $current,
            'emp' => $employees,
            'kube_pass' => $kube_pass
        ]);
    }

    public function result(Request $request)
    {
        $offer_type = $request->offer_type;
        $user = Session::get('userinfo');

        $emp_code = $user->emp_id;
        $current = DB::select("SELECT
  course_id,
  (SELECT course_title FROM courses WHERE course_id = a.course_id) AS course_title,
  emp_id,
  Teacher,
  offer_id,
  a.offer_no,
  a.credit_Hrs AS CrHrs,
  total_marks,
  NVL((SELECT COUNT(offer_no) FROM sessional_exams_activities WHERE offer_no = a.offer_no), 0) AS Exams_Set,
  NVL((SELECT SUM(total_marks) FROM sessional_exams_activities WHERE offer_no = a.offer_no), 0) AS Marks_Set,
  (SELECT COUNT(DISTINCT sessional_exam_id) FROM sessional_exams WHERE offer_no = a.offer_no) AS Exams_Entered,
  ROUND(
    (SELECT SUM(total_marks) FROM sessional_exams WHERE offer_no = a.offer_no) /
    (SELECT COUNT(DISTINCT student_id) FROM sessional_exams WHERE offer_no = a.offer_no)
  ) AS Marks_Entered,
  CASE
    WHEN total_marks = (SELECT SUM(total_marks) FROM sessional_exams_activities WHERE offer_no = a.offer_no) THEN 'Add'
    ELSE NULL
  END AS Add_Exam,
  (SELECT program_short_name FROM programs WHERE program_id = a.program_id) AS Program,
  'Print' AS Print,
  CASE
    WHEN (SELECT obe_implementation FROM programs WHERE program_id IN (SELECT program_id FROM all_offerings WHERE offer_no = a.offer_no)) = 'Y' THEN 'CQI'
    ELSE NULL
  END AS CQI,
  NVL(Result_status, 'Pending') AS Result_status,
  offer_type
FROM
  all_offerings a
WHERE
  emp_id = '" . $emp_code . "'
  and offer_type = '" . $offer_type . "'
ORDER BY
  course_title, a.offer_id DESC
        ");

        $offer = DB::select(
            "
select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-6)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-6)) type2 from dual
union all
select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-4)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-4)) type2 from dual
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-4)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-4)) type2 from dual
union all
select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-3)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-3)) type2 from dual
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-3)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-3)) type2 from dual
union all
select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
union all
select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
union all
select to_char('Spring-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual
union all
select to_char('Summer-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual"
        );
        $result = DB::select("

        SELECT
            course_id,
            (SELECT course_title FROM courses WHERE course_id = a.course_id) AS course_title,
            emp_id,
            Teacher,
            offer_id,
            a.offer_no,
            a.credit_Hrs AS CrHrs,
            total_marks,
            NVL((SELECT COUNT(offer_no) FROM sessional_exams_activities WHERE offer_no = a.offer_no), 0) AS Exams_Set,
            NVL((SELECT SUM(total_marks) FROM sessional_exams_activities WHERE offer_no = a.offer_no), 0) AS Marks_Set,
            (SELECT COUNT(DISTINCT sessional_exam_id) FROM sessional_exams WHERE offer_no = a.offer_no) AS Exams_Entered,
            ROUND(
                (SELECT SUM(total_marks) FROM sessional_exams WHERE offer_no = a.offer_no) /
                (SELECT COUNT(DISTINCT student_id) FROM sessional_exams WHERE offer_no = a.offer_no)
            ) AS Marks_Entered,
            CASE
                WHEN total_marks = (SELECT SUM(total_marks) FROM sessional_exams_activities WHERE offer_no = a.offer_no) THEN 'Add'
                ELSE NULL
            END AS Add_Exam,
            (SELECT program_short_name FROM programs WHERE program_id = a.program_id) AS Program,
            'Print' AS Print,
            CASE
                WHEN (SELECT obe_implementation FROM programs WHERE program_id IN (SELECT program_id FROM all_offerings WHERE offer_no = a.offer_no)) = 'Y' THEN 'CQI'
                ELSE NULL
            END AS CQI,
            NVL(Result_status, 'Pending') AS Result_status,
            CASE
                WHEN NVL(Result_status, 'Pending') = 'Pending' THEN 'Edit Content'
                ELSE NULL
            END AS Edit_content,
            offer_type
        FROM all_offerings a
        WHERE offer_type = '" . $request->offer_id . "'
        AND emp_id = '" . $emp_code . "'
        ORDER BY course_title, a.offer_id DESC
        ");

        $table = '<thead>
                    <tr>
                        <th>Course Title</th>
                        <th>Program</th>
                        <th>Credit Hours</th>
                        <th>Course ID</th>
                        <th>Offer No</th>
                        <th>Total Marks</th>
                        <th>Mark Set</th>
                        <th>Add Exam</th>
                        <th>Result Status</th>
                        <th>CQI</th>
                        <th>Print</th>
                        <th>Edit Content</th>
                    </tr>
                    </thead>
                    <tbody>';
        foreach ($current as $results) {

            $table .= '<tr>
                    <td>' . $results->course_title . '</td>
                    <td>' . $results->program . '</td>
                    <td>' . ($results->crhrs == null ? "--" : $results->crhrs) . '</td>
                    <td>' . $results->course_id . '</td>
                    <td style="font-weight: 700;"><a href="javascript:void(0)"
                                                     class=""
                                                     data-course_id="' . $results->course_id . '"
                                                     data-offer_no="' . $results->offer_no . '" onclick="checkOfferNo(' . $results->offer_no . ', ' . $results->course_id . ')">' . $results->offer_no . '</a>
                    </td>
                    <td>' . $results->total_marks . '</td>';

            if ($results->result_status == 'Pending') {

                $table .= '<td>
                        <form method="post" action="' . route('assesment_types') . '" target="_blank">';
                $table .= csrf_field();
                $table .= '<input type="hidden" name="offer_no" value="' . $results->offer_no . '">
                        <input type="hidden" name="course_id" value="' . $results->course_id . '">
                            <button type="submit" class="btn btn-outline-success">' . $results->marks_set . '</button>
                        </form>
                    </td>';
            } else {
                $table .= '<td><button type="submit" class="btn btn-outline-success">' . $results->marks_set . '</button></td>';
            }

            $table .= '<td>';
            if ($results->add_exam != null) {
                if ($results->result_status == 'Pending') {
                    $table .= '<a href="' . url('/add/student/exam/' . $results->offer_no) . '" target="_blank"
                                 class="btn waves-effect waves-light btn-outline-primary">' . $results->add_exam . '</a>';
                }
            }

            $table .= '</td>
                    <td style="font-weight: 700;">';

            if ($results->result_status == 'Pending') {

                $table .= '<a href="javascript:void(0)" class=""
                                                     data-offer="' . $results->offer_no . '"
                                                     data-course="' . $results->course_id . '"
                                                     data-offer-id="' . $results->offer_id . '"
                                                     result_status="' . $results->result_status . '"
                                                     marks_set="' . $results->marks_set . '"
                                                     modal_mark_entered="' . $results->marks_entered . '" onclick="chechResultStatus(' . $results->offer_no . ',' . $results->course_id . ',' . $results->offer_id . ',\'' . $results->result_status . '\',' . $results->marks_set . ',' . $results->marks_entered . ')">' . $results->result_status . '</a>';
            } else {
                $table .= '<a href="javascript:">' . $results->result_status . '</a>';
            }

            $table .= '</td>
                    <td style="font-weight: 700;"><a
                            href="' . url('/cqi/form/' . $results->course_id . '/' . $results->offer_no) . '">' . $results->cqi . '</a></td>
                    <td style="font-weight: 700;">
                        <button class="btn btn-primary"
                                data-offer="' . $results->offer_no . '"
                                data-course="' . $results->course_id . '"
                                data-offer-type="' . $results->offer_type . '" onclick="printPrevious(' . $results->offer_no . ',' . $results->course_id . ',\'' . $results->offer_type . '\')">' . $results->print . '</button>
                    </td>
                    <td>--</td>
                </tr>';
        }

        $table .= '</tbody>';

        return $table;

        //return view('examination.online_paper.student_exam', ['result' => $result, 'offer' => $offer, 'current' => $current]);
    }

    // copy_exam_set
    public function copy_exam_set(Request $request)
    {

        if ($request->from_offer_no != null) {
            $course_off_data = DB::select("select course_id as v_course_id from course_offering_detail where offer_no='" . $request->from_offer_no . "'");
            $sessional_exam_data = DB::select("select count(*) as v_total from sessional_exams_activities where offer_no='" . $request->dup_offer_no . "'");
            //  ----avoid department  following departmen from obe
            $obe_implementation_data = DB::select("select obe_implementation as v_obe_implementation from programs
      where program_id in (select program_id from all_offerings where offer_no='" . $request->from_offer_no . "')");

            // dd($course_off_data,$sessional_exam_data,$obe_implementation_data);
            if (($course_off_data[0]->v_course_id == $request->dup_course_id || $obe_implementation_data[0]->v_obe_implementation != 'Y') && $sessional_exam_data[0]->v_total == 0) {

                $dataToInsert = DB::table('sessional_exams_activities')
                    ->select(
                        'sno',
                        'sessional_exam_id',
                        'sub_activity',
                        'total_marks'
                    )
                    ->where('offer_no', $request->from_offer_no)
                    ->get();
            }
        }

        return back()->with('success', 'Copy Created Successfully');
    }

    public function teacherOfferApplied(Request $request)
    {
        $offer = DB::select(
            "select distinct offer_type as type1,offer_type as type2 from STUDENTS_EXAMS_WITHHELD
union all
select to_char('Fall-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual
union all
select to_char('Spring-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY'))) type2  from dual
--select 'Spring-'||to_char(sysdate,'YYYY') type1,'Spring-'||to_char(sysdate,'YYYY') type2 from dual
union all
select 'Summer-'||to_char(sysdate,'YYYY'),'Summer-'||to_char(sysdate,'YYYY') from dual
union all
select 'Fall-'||to_char(sysdate,'YYYY'),'Fall-'||to_char(sysdate,'YYYY') from dual
"
        );
        return view('systems_dept.teacher_offer.teacher_offer_update', ['offer' => $offer]);
    }

    public function teacherOfferAppliedUpdate(Request $request)
    {
        DB::statement("UPDATE teacher_fall_types
    SET offer_type = '" . $request->offer_type . "', created_by = '" . $request->userinfo->emp_id . "'
    WHERE id = 1");
        return redirect()->back()->with('success', 'offer Update Successfully');
    }

    public function assesment_type(Request $request)
    {
        $req_offer_no = $request->offer_no;
        $current = [];
        $offer = [];
        $result = [];

        $checkOfferNo = DB::table("all_offerings")->select("*")->where('offer_no', $req_offer_no)->first();

        if ($checkOfferNo->result_status != 'Pending' && $checkOfferNo->result_status != null) {
            return redirect('/enter/student/exam');
        }

        $assesment_type = DB::select("
        select
ROWIDTOCHAR(ROWID) as row_id,
SNO,
OFFER_NO,
SESSIONAL_EXAM_ID,
SUB_ACTIVITY,
TOTAL_MARKS,
PEROUTOF100,
CO_ID_PO_ID_BT
from SESSIONAL_EXAMS_ACTIVITIES
where offer_no='" . $request->offer_no . "'
order by sno asc
        ");

        $subject_detail = DB::table('active_offerings')->select('*')->where('offer_no', $request->offer_no)->first();
        $view_exam_summary = DB::select("select sessional_exam_id,
        (select sno from sessional_exam_types where sessional_exam_id=a.sessional_exam_id) as sno,
        (select exam_title from sessional_exam_types where sessional_exam_id=a.sessional_exam_id) as exam_type,
        sum(total_marks) as marks
        from sessional_exams_activities a
        where offer_no='" . $request->offer_no . "'
        group by sessional_exam_id
        order by sno");

        $clo = DB::select("
        select
(select sno from sessional_exam_types where sessional_exam_id=a.sessional_exam_id) as sno,
(select exam_title from sessional_exam_types where sessional_exam_id=a.sessional_exam_id) as Exam_Type,
(select sum(total_marks) from sessional_exams_activities where sessional_exam_id=a.sessional_exam_id and offer_no='" . $request->offer_no . "') Total_Marks,
max(decode(CLOS,'(CLO-1)',total_marks))  CLO1,
max(decode(CLOS,'(CLO-2)',total_marks))  CLO2,
max(decode(CLOS,'(CLO-3)',total_marks))  CLO3,
max(decode(CLOS,'(CLO-4)',total_marks))  CLO4,
max(decode(CLOS,'(CLO-5)',total_marks))  CLO5,
max(decode(CLOS,'(CLO-6)',total_marks))  CLO6,
max(decode(CLOS,'(CLO-7)',total_marks))  CLO7,
max(decode(CLOS,'(CLO-8)',total_marks))  CLO8,
max(decode(CLOS,'(CLO-9)',total_marks))  CLO9,
max(decode(CLOS,'(CLO-10)',total_marks)) CLO10
from
(select sessional_exam_id,substr(co_id_po_id_bt,1,7) CLOS,
 round(sum(total_marks)/(select sum(total_marks) from sessional_exams_activities where offer_no='" . $request->offer_no . "' and total_marks is not null and substr(co_id_po_id_bt,1,7)=substr(ss.co_id_po_id_bt,1,7) )*100,2) total_marks,
           row_number() OVER ( partition by sessional_exam_id order by 2) rn
from sessional_exams_activities ss
where offer_no='" . $request->offer_no . "'
group by sessional_exam_id,substr(co_id_po_id_bt,1,7)
) a
group by sessional_exam_id
order by sno");
        //        dd($subject_detail->course_title);
        //        DB::table('active_offerings');

        //$p211_v_course_id = '8433'; // Replace with your actual course ID
        //$p211_v_course_id = '6875'; // Replace with your actual course ID
        $p211_v_course_id = $request->course_id; // Replace with your actual course ID

        //dd($p211_v_course_id);


        $resultClo = DB::table('course_outcomes')
            ->select(
                DB::raw(
                    "(
            '(' ||
            co_id ||
            ')' ||
            CASE WHEN PO1DomainID IS NOT NULL THEN '(PLO-1)' ELSE '' END ||
            CASE WHEN PO2DomainID IS NOT NULL THEN '(PLO-2)' ELSE '' END ||
            CASE WHEN PO3DomainID IS NOT NULL THEN '(PLO-3)' ELSE '' END ||
            CASE WHEN PO4DomainID IS NOT NULL THEN '(PLO-4)' ELSE '' END ||
            CASE WHEN PO5DomainID IS NOT NULL THEN '(PLO-5)' ELSE '' END ||
            CASE WHEN PO6DomainID IS NOT NULL THEN '(PLO-6)' ELSE '' END ||
            CASE WHEN PO7DomainID IS NOT NULL THEN '(PLO-7)' ELSE '' END ||
            CASE WHEN PO8DomainID IS NOT NULL THEN '(PLO-8)' ELSE '' END ||
            CASE WHEN PO9DomainID IS NOT NULL THEN '(PLO-9)' ELSE '' END ||
            CASE WHEN PO10DomainID IS NOT NULL THEN '(PLO-10)' ELSE '' END ||
            CASE WHEN PO11DomainID IS NOT NULL THEN '(PLO-11)' ELSE '' END ||
            CASE WHEN PO12DomainID IS NOT NULL THEN '(PLO-12)' ELSE '' END ||

            '(' ||
            COALESCE(PO1DomainID, '') ||
            COALESCE(PO2DomainID, '') ||
            COALESCE(PO3DomainID, '') ||
            COALESCE(PO4DomainID, '') ||
            COALESCE(PO5DomainID, '') ||
            COALESCE(PO6DomainID, '') ||
            COALESCE(PO7DomainID, '') ||
            COALESCE(PO8DomainID, '') ||
            COALESCE(PO9DomainID, '') ||
            COALESCE(PO10DomainID, '') ||
            COALESCE(PO11DomainID, '') ||
            COALESCE(PO12DomainID, '') ||
            ')'
        ) as result"
                )
            )
            ->where('course_id', '=', $p211_v_course_id)
            ->orderByRaw('TO_NUMBER(SUBSTR(co_id, INSTR(co_id, \'-\')+1))')
            ->get();

        //dd($resultClo);

        //$output = $result->pluck('result')->implode('');
        //dd($resultClo[0]->result);


        return view('examination.online_paper.assesment_types', [
            'current' => $current,
            'assesment_type' => $assesment_type,
            'offer' => $offer,
            'result' => $result,
            'req_offer_no' => $req_offer_no,
            'subject_detail' => $subject_detail,
            'clo' => $clo,
            'view_exam_summary' => $view_exam_summary,
            'resultClo' => $resultClo,
            'course_id' => $request->course_id
        ]);
    }


    public function assesment_typePost(Request $request)
    {

        $offer_no = $request->offer_no;

        try {
            DB::beginTransaction();

            DB::table('SESSIONAL_EXAMS_ACTIVITIES')->where('offer_no', '=', $offer_no)->delete();

            foreach ($request->exam_type as $key => $item) {

                $post['SESSIONAL_EXAM_ID'] = $item;
                $post['SUB_ACTIVITY'] = $request->sub_activity[$key];
                $post['TOTAL_MARKS'] = $request->marks[$key];
                $post['SNO'] = $request->sno[$key];
                $post['OFFER_NO'] = $offer_no;
                $post['CO_ID_PO_ID_BT'] = $request->mapping[$key];

                DB::table('SESSIONAL_EXAMS_ACTIVITIES')
                    ->insert($post);
            }

            DB::commit();


            /*foreach ($request->exam_type as $key => $item) {
                $post['SESSIONAL_EXAM_ID'] = $item;
                $post['SUB_ACTIVITY'] = $request->sub_activity[$key];
                $post['TOTAL_MARKS'] = $request->marks[$key];
                $post['SNO'] = $request->sno[$key];
                $post['OFFER_NO'] = $offer_no;
                $post['CO_ID_PO_ID_BT'] = $request->mapping[$key];

                if (!empty($request->row_id[$key])) {
                    DB::table('SESSIONAL_EXAMS_ACTIVITIES')
                        ->where('ROWID', '=', $request->row_id[$key])
                        ->update($post);
                } else {
                    DB::table('SESSIONAL_EXAMS_ACTIVITIES')
                        ->insert($post);
                }
            }*/

            return redirect('/enter/student/exam');
        } catch (Exception $e) {
            DB::rollBack();

            return redirect('/enter/student/exam')->with('errors', 'Check your internet connection!');
        }
    }


    public function assessment_type_row_get(Request $request)
    {
        $rowCount = $request->rowCount + 1;
        $courseId = $request->courseId;
        $offer_no = $request->offer_no;

        $add = '';
        $sessional_exam_types_list = DB::table('sessional_exam_types')->get();
        $sessional_exam_types_list_dropdown = '';
        $sessional_exam_types_list_dropdown .= '<option value="">&nbsp;</option>';
        foreach ($sessional_exam_types_list as $key => $item) {
            $sessional_exam_types_list_dropdown .= '<option value="' . $item->sessional_exam_id . '">&nbsp;' . $item->exam_title . '</option>';
        }

        $assesment_type = DB::select("
        select
            ROWIDTOCHAR(ROWID) as row_id,
            SNO,
            OFFER_NO,
            SESSIONAL_EXAM_ID,
            SUB_ACTIVITY,
            TOTAL_MARKS,
            PEROUTOF100,
            CO_ID_PO_ID_BT
            from SESSIONAL_EXAMS_ACTIVITIES
            where offer_no='" . $offer_no . "'
            order by sno asc
                    ");

        $resultClo = DB::table('course_outcomes')
            ->select(
                DB::raw(
                    "(
            '(' ||
            co_id ||
            ')' ||
            CASE WHEN PO1DomainID IS NOT NULL THEN '(PLO-1)' ELSE '' END ||
            CASE WHEN PO2DomainID IS NOT NULL THEN '(PLO-2)' ELSE '' END ||
            CASE WHEN PO3DomainID IS NOT NULL THEN '(PLO-3)' ELSE '' END ||
            CASE WHEN PO4DomainID IS NOT NULL THEN '(PLO-4)' ELSE '' END ||
            CASE WHEN PO5DomainID IS NOT NULL THEN '(PLO-5)' ELSE '' END ||
            CASE WHEN PO6DomainID IS NOT NULL THEN '(PLO-6)' ELSE '' END ||
            CASE WHEN PO7DomainID IS NOT NULL THEN '(PLO-7)' ELSE '' END ||
            CASE WHEN PO8DomainID IS NOT NULL THEN '(PLO-8)' ELSE '' END ||
            CASE WHEN PO9DomainID IS NOT NULL THEN '(PLO-9)' ELSE '' END ||
            CASE WHEN PO10DomainID IS NOT NULL THEN '(PLO-10)' ELSE '' END ||
            CASE WHEN PO11DomainID IS NOT NULL THEN '(PLO-11)' ELSE '' END ||
            CASE WHEN PO12DomainID IS NOT NULL THEN '(PLO-12)' ELSE '' END ||

            '(' ||
            COALESCE(PO1DomainID, '') ||
            COALESCE(PO2DomainID, '') ||
            COALESCE(PO3DomainID, '') ||
            COALESCE(PO4DomainID, '') ||
            COALESCE(PO5DomainID, '') ||
            COALESCE(PO6DomainID, '') ||
            COALESCE(PO7DomainID, '') ||
            COALESCE(PO8DomainID, '') ||
            COALESCE(PO9DomainID, '') ||
            COALESCE(PO10DomainID, '') ||
            COALESCE(PO11DomainID, '') ||
            COALESCE(PO12DomainID, '') ||
            ')'
        ) as result"
                )
            )
            ->where('course_id', '=', $courseId)
            ->orderByRaw('TO_NUMBER(SUBSTR(co_id, INSTR(co_id, \'-\')+1))')
            ->get();


        $add .= '<tr>';
        $add .= '<td style="width: 50px;">';
        $add .= '<input type="checkbox" class="delete-checkbox checkSingle">';
        $add .= '</td>';
        $add .= '<td style="width: 50px;">';
        $add .= '<input type="number" name="sno[]" value="' . $rowCount . '" style="width: 40px;text-align: center;">';
        $add .= '<input type="hidden" name="row_id[]">';
        $add .= '</td>';
        $add .= '<td>';
        $add .= '<select name="exam_type[]" class="u-TF-item u-TF-item--select " id="" autocomplete="off" required>' . $sessional_exam_types_list_dropdown . '</select>';
        $add .= '</td>';
        $add .= '<td>';
        $add .= '<input type="text" name="sub_activity[]" class="sub_activity" placeholder="Input Unique Value" required>';
        $add .= '</td>';
        $add .= '<td style="width: 50px;">';
        $add .= '<input type="text" name="marks[]" required class="assessment-input" style="width: 40px;text-align: center; ">';
        $add .= '</td>';
        $add .= '<td>';
        $add .= '<select name="mapping[]" class="u-TF-item u-TF-item--select " id="">
                                                            <option value=""></option>';

        foreach ($resultClo as $item) {
            $add .= '<option value="' . $item->result . '"';

            $add .= '>' . $item->result . '</option>';
        }
        $add .= '</select>';
        $add .= '</td>';
        $add .= '<td>';
        $add .= '</td>';
        $add .= '</tr>';

        return response()->json([
            'append_row' => $add,
            'rowCount' => $rowCount
        ]);
    }


    public function addStudentExam(Request $request)
    {
        $req_offer_no = $request->offer_no;

        $checkOfferNo = DB::table("all_offerings")->select("*")->where('offer_no', $req_offer_no)->first();

        if ($checkOfferNo->result_status != 'Pending' && $checkOfferNo->result_status != null) {
            return redirect('/enter/student/exam');
        }

        $examNameDD = DB::select("select
        (select exam_title from sessional_exam_types where sessional_exam_id=a.sessional_exam_id)||' '||sub_activity|| ' ('||total_marks||')'  as Exam_type,
        ROWIDTOCHAR(ROWID) id
        from sessional_exams_activities a
        where offer_no='" . $req_offer_no . "'
        and rowid not in (select distinct activity_rowid from sessional_exams where offer_no='" . $req_offer_no . "')
        order by sno");


        $already_entered = DB::select("select (select exam_title from sessional_exam_types where sessional_exam_id=a.sessional_exam_id)||' '||sub_activity as exam_type,
        total_marks,
        sessional_exam_id,
        exam_date,
        activity_rowid,
        sub_activity,
        (select exam_title from sessional_exam_types where sessional_exam_id=a.sessional_exam_id)||' '||sub_activity|| ' on '||exam_Date as narration
        from sessional_exams a
        where offer_no='" . $req_offer_no . "'
        group by offer_no_sno,activity_rowid,sub_activity,exam_Date,total_marks,sessional_exam_id
        order by exam_Date,offer_no_sno,sessional_exam_id

        ");

        $exam_name = DB::select("select
        (select exam_title from sessional_exam_types where sessional_exam_id=a.sessional_exam_id)||' '||sub_activity|| ' ('||total_marks||')'  as Exam_type,
        ROWIDTOCHAR(ROWID) as id
        from sessional_exams_activities a
        where offer_no='$req_offer_no'
        and rowid not in (select distinct activity_rowid from sessional_exams where offer_no='$req_offer_no')
        order by sno");
        $already_entered_exam = DB::select("select (select exam_title from sessional_exam_types where sessional_exam_id=a.sessional_exam_id)||' '||sub_activity as exam_type,
        total_marks,
        sessional_exam_id,
        exam_date,
        activity_rowid,
        (select exam_title from sessional_exam_types where sessional_exam_id=a.sessional_exam_id)||' '||sub_activity|| ' on '||exam_Date as narration
        from sessional_exams a
        where offer_no='$req_offer_no'
        group by offer_no_sno,activity_rowid,sub_activity,exam_Date,total_marks,sessional_exam_id
        order by exam_Date,offer_no_sno,sessional_exam_id");
        //         dd($already_entered);
        return view('examination.online_paper.enter_new_exam')->with([
            'req_offer_no' => $req_offer_no,
            'exam_name' => $exam_name,
            'already_entered_exam' => $already_entered_exam,
            'already_entered' => $already_entered,
            'examNameDD' => $examNameDD
        ]);
    }

    public function addStudentExamMarks(Request $request)
    {
        try {
            DB::beginTransaction();

            $offer_no = $request->offer_no;
            $exam_id = $request->exam_id;
            $emp_id = $request->userinfo->emp_id;
            //$exam_date = date('Y-M-d', strtotime($request->exam_date));
            //$exam_date = date('y-M-d', strtotime($request->exam_date));
            $exam_date = Carbon::createFromFormat('Y-m-d', $request->exam_date);
            $entry_date = date('y-M-d');
            $date_time_log = date('Y-m-d H:i:s');
            $entry_user = $request->userinfo->emp_id;

            //For registered student against offer no
            $registered_std = DB::select("select * from student_course_Registeration where offer_no='$offer_no'");

            $sessional_exams_activities = DB::select("select ROWIDTOCHAR(ROWID) id, OFFER_NO, SNO, SESSIONAL_EXAM_ID, TOTAL_MARKS from sessional_exams_activities where offer_no='$offer_no' and rowid='$exam_id' ");
            $sessional_exam_id = $sessional_exams_activities[0]->sessional_exam_id;
            $total_marks = $sessional_exams_activities[0]->total_marks;
            $sno = $sessional_exams_activities[0]->sno;
            $rowid = $sessional_exams_activities[0]->id;

            //For Exam Title
            $sessional_exam_types = DB::select("select sno, sessional_exam_id, exam_title, total_marks from sessional_exam_types where sessional_exam_id='$sessional_exam_id'");

            $exam_name = $sessional_exam_types[0]->exam_title;
            //dd($registered_std,$sessional_exams_activities,$sessional_exam_id,$sessional_exam_types);

            foreach ($registered_std as $row) {

                $student_id = $row->student_id;
                $course_id = $row->course_id;
                $base_course_id = $row->base_course_id;

                DB::insert("insert into sessional_exams (student_id,course_id,offer_no,sessional_exam_id,emp_id,exam_date,entry_date,total_marks,entry_user,base_course_id,offer_no_sno,activity_rowid)
            values ('" . $student_id . "','" . $course_id . "','" . $offer_no . "','" . $sessional_exam_id . "','" . $emp_id . "',
            '" . $exam_date . "','" . $entry_date . "','" . $total_marks . "','" . $entry_user . "','" . $base_course_id . "',
            '" . $sno . "','" . $rowid . "')");


                DB::insert("insert into sessional_exams_log (student_id,course_id,offer_no,sessional_exam_id,emp_id,exam_date,entry_date,total_marks,entry_user,base_course_id,offer_no_sno,activity_rowid,status,date_time_log)
            values ('" . $student_id . "','" . $course_id . "','" . $offer_no . "','" . $sessional_exam_id . "','" . $emp_id . "',
            '" . $exam_date . "','" . $entry_date . "','" . $total_marks . "','" . $entry_user . "','" . $base_course_id . "',
            '" . $sno . "','" . $rowid . "', 'insert', '" . $date_time_log . "')");

                //dd($student_id, $course_id, $offer_no, $sessional_exam_id, $emp_id, $exam_date, $entry_date, $total_marks, $entry_user, $base_course_id, $sno, $rowid );
            }

            DB::commit();

            return redirect('/exam/entry/form?id=' . encrypt($rowid) . '&offer_no=' . $offer_no . '&exam_type=' . encrypt($exam_name) . '&date=' . $exam_date);
        } catch (Exception $e) {
            DB::rollBack();

            return redirect()->back()->with('errors', 'Check your internet connection!');
        }
    }


    public function examEntryForm(Request $request)
    {
        $input = $request->all();
        $date = date('y-M-d', strtotime($input['date']));
        $exam_type = decrypt($input['exam_type']);
        $id = decrypt($input['id']);
        $offer_no = $input['offer_no'];
        // dd($request);
        $list = DB::select("select
            ROWIDTOCHAR(rowid) as id,
            STUDENT_ID,
            (SELECT GR_NO from students_enrollment where student_id=a.student_id) as GR_NO,
            (select initcap(student_name) from students_enrollment where student_id=a.student_id) as student_name,
            (select initcap(father_name) from students_enrollment where student_id=a.student_id) as father_name,
            COURSE_ID,
            EXAM_DATE,
            EMP_ID,
            (select emp_name from employees where emp_id=a.emp_id) emp_name,
            (select emp_name from employees where emp_id=a.entry_user) Entry_User_Display,
            ENTRY_USER,
            entry_Date,
            update_date,
            update_user,
            total_marks,
            obtained_marks,
            obtained_marks obtained_marks_display,
            case
            when sessional_exam_id=6 then
                (select mid_attendance_status from student_course_Registeration where student_id=a.student_id and offer_no=a.offer_no)
            else
                null
            end Mid_Attendance,
            case
            when sessional_exam_id=7 then
                (select final_attendance_status from student_course_Registeration where student_id=a.student_id and offer_no=a.offer_no)
            else
                null
            end Final_Attendance
            from SESSIONAL_EXAMS a
            where activity_rowid='" . $id . "'
            and  offer_no='" . $offer_no . "' order by student_name asc");

        $with_held = DB::select("select * from students_exams_withheld");
        //dd($with_held);
        return view('examination.online_paper.exam_entry_form', compact('list', 'exam_type', 'date', 'with_held'));
    }


    public function examEntryMarksDelete(Request $request)
    {
        $offer_no = $request['offer_no'];
        $activity_rowid = $request['activity_rowid'];

        $userprofile = $request->session()->get('userinfo');
        $entry_user = $userprofile->emp_id;

        $date_time_log = date('Y-m-d H:i:s');

        $list_delete = DB::delete("DELETE FROM sessional_exams WHERE offer_no='$offer_no'  and activity_rowid='$activity_rowid'");

        /*DB::insert("insert into sessional_exams (student_id,course_id,offer_no,sessional_exam_id,emp_id,exam_date,entry_date,total_marks,entry_user,base_course_id,offer_no_sno,activity_rowid,status,date_time_log)
            values ('','','" . $offer_no . "','','',
            '','','','" . $entry_user . "','',
            '','" . $activity_rowid . "', 'delete', '" . $date_time_log . "')");*/

        return redirect('/add/student/exam/' . $offer_no);
    }

    public function enterStudentMarksObtained(Request $request)
    {
        try {

            DB::beginTransaction();

            $input = $request->all();
            $offer_no = $input['offer_no'];
            $activity_id = decrypt($input['activity_id']);

            $userprofile = $request->session()->get('userinfo');
            $emp_id = $userprofile->emp_id;

            $date_time_log = date('Y-m-d H:i:s');

            $entry_date = date('y-M-d');

            foreach ($input['obtMarks'] as $val) {
                DB::statement("update sessional_exams set obtained_marks='" . $val['marks'] . "' where offer_no='" . $offer_no . "' and
                                                        activity_rowid='" . $activity_id . "' and student_id='" . $val['std_id'] . "' ");


                DB::insert("insert into sessional_exams_log (student_id,course_id,offer_no,sessional_exam_id,emp_id,exam_date,entry_date,total_marks,entry_user,base_course_id,offer_no_sno,activity_rowid,status,date_time_log,obtained_marks)
            values ('" . $val['std_id'] . "','','" . $offer_no . "','','',
            '','" . $entry_date . "','','" . $emp_id . "','',
            '','" . $activity_id . "', 'update', '" . $date_time_log . "','" . $val['marks'] . "')");
            }

            DB::commit();

            return redirect('/enter/student/exam')->with(["success" => "Marks insert successfully"]);
        } catch (Exception $e) {

            DB::rollBack();
            return back()->with('errors', 'Check your internet connection!');
        }
    }


    public function printNonObeSheet(Request $request)
    {
        // dd(1);
        $offer_no = $request->offer_no;
        $course_id = $request->course_id;
        $program_detail = DB::table('all_offerings')
            //        ->join('projects','projects.project_id','=','all_offerings.project_id')
            //        ->join('faculties','faculties.faculty_id','=','all_offerings.faculty_id')
            //            ->join('programs','programs.faculty_id','=','faculties.faculty_id')
            //            ->join('courses','courses.course_id','=','all_offerings.course_id')
            //        ->select('all_offerings.*','projects.project','faculties.faculty','courses.course_code','programs.program_name as program')
            ->where('all_offerings.offer_no', $offer_no)
            ->where('all_offerings.course_id', $course_id)
            ->where('all_offerings.offer_type', $request->offer_type)

            ->first();

        $program_detail = DB::table('all_offerings as ao')
            ->leftJoin('projects as pr', 'pr.project_id', '=', 'ao.project_id')
            ->leftJoin('faculties as f', 'f.faculty_id', '=', 'ao.faculty_id')
            ->leftJoin('programs as p', 'p.program_id', '=', 'ao.program_id')
            ->select('ao.*', 'f.faculty', 'p.program_name', 'pr.project')
            ->where('ao.offer_no', $offer_no)
            ->first();

        $course_name = DB::table('courses')
            ->select(DB::raw("course_code || ' ' || course_title as v_title, total_marks as v_total_marks"))
            ->where('course_id', function ($query) use ($offer_no) {
                $query->select('course_id')
                    ->from('course_offering_detail')
                    ->where('offer_no', $offer_no);
            })->first();

        $offer_types = $request->offer_type;
        $faculty = $program_detail->faculty;
        $course_title = $course_name->v_title;
        $lecturer = $program_detail->teacher;
        $project = $program_detail->project;
        $program = $program_detail->program_name;
        $expect = [
            '1741-2022',
            '1744-2022',
            '1729-2022',
            '1752-2022',
            '1028-2022',
            '1757-2022',
            '1750-2022',
            '1715-2022',
            '1740-2022',
            '1716-2022',
            '1912-2022',
            '1754-2022',
            '1734-2022',
            '1747-2022',
            '1749-2022'
        ];

        $absent = 0;
        $pass = 0;
        $fail = 0;
        $list = DB::select(
            "
SELECT  sessional_exams.*, students_enrollment.student_name
FROM sessional_exams
JOIN students_enrollment ON students_enrollment.student_id = sessional_exams.student_id
WHERE offer_no = :offer_no
order by students_enrollment.student_name
",
            ['offer_no' => $offer_no]
        );

        $columns_of_sheet = DB::select(
            "
        SELECT  sessional_exams_activities.sno,sessional_exams_activities.total_marks, sessional_exam_types.exam_title,sessional_exams_activities.sub_activity
        FROM sessional_exams_activities
        LEFT JOIN sessional_exam_types ON sessional_exam_types.sessional_exam_id = sessional_exams_activities.sessional_exam_id
WHERE sessional_exams_activities.offer_no = :offer_no ",
            ['offer_no' => $offer_no]
        );

        foreach ($columns_of_sheet as $offer) {
            $examDate = DB::table('sessional_exams')->where('offer_no', $offer_no)
                ->where('course_id', $course_id)
                ->where('offer_no_sno', $offer->sno)
                ->value('exam_date');
            $offer->exam_date = Carbon::parse($examDate)->format('d-M-Y');;
        }

        $unique_student_ids = array_values(array_unique(array_column($list, "student_id")));

        foreach ($columns_of_sheet as $index => $item) {
            $count = DB::table('sessional_exams')->where('offer_no', $offer_no)->where('offer_no_sno', $item->sno)->count();
            if ($count <= 0) {
                unset($columns_of_sheet[$index]);
            }
        }

        array_values($columns_of_sheet);
        $absent = [];

        $no_of_rows = count($unique_student_ids);
        $ranges_rows = array_chunk(range(0, $no_of_rows - 1), 27);
        $ranges_cols = array_chunk(range(0, count($columns_of_sheet) - 1), 10);
        $html = '';
        $marks = [];
        $Absent = [];
        $class_code = 0;
        if ($unique_student_ids != null) {
            $getClassCode = $unique_student_ids[0];
            // dd($getClassCode);
            $classCodeCrieteria = DB::select("SELECT *
            FROM CLASS_CODE_GRADE_CRIETERIA
            WHERE
            CLASS_CODE_ID = (
                SELECT CLASS_CODE_ID
                FROM STUDENTS_ENROLLMENT
                WHERE STUDENT_ID = '$getClassCode'
            )");
            // dd($classCodeCrieteria);

            $class_codeZeroIndex = $classCodeCrieteria[0]->class_code_id;
            $classCodeCrieteriaZeroIndex = DB::select("SELECT min_grade,max_grade FROM CLASS_CODE_GRADE_CRIETERIA WHERE CLASS_CODE_ID = '$class_codeZeroIndex'");
            // dd($classCodeCrieteriaZeroIndex);
            // function isCloseToNextGrade($obtainedMarks, $grades) {
            //     foreach ($grades as $grade) {
            //         $maxGrade = floatval(intval($grade->max_grade));

            //         // Check if the difference is between 0.1 and 1.99

            //         if ($obtainedMarks > $maxGrade - 2 && $obtainedMarks <= $maxGrade - 1) {
            //             return true;
            //         }
            //     }
            //     return false;
            // }

            function isCloseToNextGrade($obtainedMarks, $grades)
            {
                //    dd($obtainedMarks);
                foreach ($grades as $grade) {
                    $maxGrade = floatval($grade->max_grade);

                    // Check if the difference is between 0.1 and 1.99
                    if ($obtainedMarks > $maxGrade - 1 && $obtainedMarks <= $maxGrade - 0.1) {
                        return true;
                    }
                }
                return false;
            }

            // function isCloseToNextGrade($obtainedMarks, $grades) {
            //     foreach ($grades as $grade) {
            //         $maxGrade = intval($grade->max_grade); // Ensure max_grade is a float value
            // // dd($maxGrade);
            //         // Check if the difference is between 0.1 and 1
            //         $difference = $maxGrade - $obtainedMarks;
            //         if ($difference >= 0.1 && $difference <= 1) {
            //             return true;
            //         }
            //     }
            //     return false;
            // }

            // function isCloseToNextGrade($obtainedMarks, $grades) {
            //     foreach ($grades as $grade) {
            //         $minGrade = floatval($grade->min_grade); // Ensure min_grade is a float value
            //         $maxGrade = floatval($grade->max_grade); // Ensure max_grade is a float value

            //         // Check if the difference with min_grade is between 0.1 and 1
            //                                                 // 53.99-50 =3.99
            //         $differenceWithMin = $obtainedMarks - ($maxGrade - $minGrade);
            //         if ($differenceWithMin >= 0.1 && $differenceWithMin <= 1) {
            //             return true;
            //         }

            //         // Check if the difference with max_grade is between 0.1 and 1

            //     }

            //     return false;
            // }


            // function isCloseToNextGrade($obtainedMarks, $grades) {
            //     $counter = 0; // Initialize counter

            //     foreach ($grades as $grade) {
            //         $counter++; // Increment counter for each iteration

            //         if ($counter == 4) { // Check on the 4th iteration
            //             $maxGrade = intval($grade->min_grade); // Access the max_grade correctly
            //             dd($maxGrade); // Output the value on the 4th iteration

            //             // Check if the difference is between 0.1 and 1
            //             $difference = $maxGrade - $obtainedMarks;
            //             if ($difference >= 0.1 && $difference <= 1) {
            //                 return true;
            //             }
            //         }
            //     }

            //     return false;
            // }


            $students_with_grade = [];
            $grades = [];
            //            foreach ($classCodeCrieteria as $gradeObject) {
            //                if (!in_array($gradeObject->grade, $grades)) {
            //                    $grades[] = $gradeObject->grade;
            //                    $students_with_grade[$gradeObject->grade] = 0;
            //
            //                }
            //            }
            sort($grades);
            // dd($columns_of_sheet);
            usort($columns_of_sheet, function ($a, $b) {
                return strtotime($a->exam_date) - strtotime($b->exam_date);
            });

            for ($i = 0; $i < count($ranges_rows); $i++) {

                for ($j = 0; $j < count($ranges_cols); $j++) {
                    $html .= '<table class="table-container"><thead><tr><th style="font-size:11.5px !important; ">SNO</th><th style="font-size:11.5px !important; ">Student ID</th>';
                    $html .= "<th style='font-size:11.5px !important;;text-align:left !important'>Student Name</th><th style='font-size:11.5px !important;'>Seat No</th>";

                    for ($k = 0; $k < count($ranges_cols[$j]); $k++) {
                        if ($columns_of_sheet[$ranges_cols[$j][$k]]) {
                            $html .= '<th><span style="font-size:11.5px; font-weight:700;">' . $columns_of_sheet[$ranges_cols[$j][$k]]->exam_title . '<br>(' . $columns_of_sheet[$ranges_cols[$j][$k]]->sub_activity . ')</span><br><br><span>' . $columns_of_sheet[$ranges_cols[$j][$k]]->exam_date . '</span> <br><br><span style="font-size:11.5px; font-weight:700;">' . $columns_of_sheet[$ranges_cols[$j][$k]]->total_marks . '</span></th>';
                        }
                    }

                    for ($l = 0; $l < count($ranges_rows[$i]); $l++) {
                        $student_id = $unique_student_ids[$ranges_rows[$i][$l]];
                        $student_name = DB::table('students_enrollment')->where('student_id', $student_id)->pluck('student_name')->first();
                        $sno = $ranges_rows[$i][$l] + 1;
                        if (!isset($marks[$student_id])) {
                            // dd($student_id);
                            $marks[$student_id] = [
                                'total' => 0,
                                'obt' => 0
                            ];
                            // dd($marks);
                        }

                        $seat_no = DB::select(
                            "
                    SELECT ROUND(P + A) || '-' || P || '-' || per as seat FROM individual_std_attendance_per WHERE student_id = :student_id AND offer_no = :offer_no
                    ",
                            [
                                'offer_no' => $offer_no,
                                'student_id' => $student_id
                            ]
                        );
                        // dd($seat_no);
                        $seat = isset($seat_no[0]->seat) ?? '';
                        $html .= "<tbody><tr><td style='font-size:11.5px !important; '>" . $sno . "</td><td style='font-size:11.5px !important; '><b>" . $student_id . "</b></td>";
                        $html .= "<td style='font-size:11.5px !important;text-align:left !important '><b>" . $student_name . "</b></td>";
                        $html .= "<td style='font-size:11.5px !important; '>" . $seat . "</td>";

                        for ($k = 0; $k < count($ranges_cols[$j]); $k++) {
                            foreach ($list as $entry) {
                                //                                     dd($entry);
                                if ($entry->student_id === $student_id && $entry->offer_no_sno === $columns_of_sheet[$ranges_cols[$j][$k]]->sno) {
                                    //                                     dd($entry);
                                    if ($entry->sessional_exam_id == 7 && $entry->obtained_marks === null) {
                                        //                                        dd($entry);
                                        $Absent[$entry->student_id] = $entry->offer_no_sno;
                                    }
                                    if ($entry->sessional_exam_id == 9 && $entry->obtained_marks === null) {
                                        //                                        dd($entry);
                                        $Absent[$entry->student_id] = $entry->offer_no_sno;
                                    }
                                    if (isset($entry->obtained_marks)) {
                                        // dd($marks[$student_id]['total']);
                                        $obt = $marks[$student_id]['obt'];
                                        $marks[$student_id]['obt'] = $obt + $entry->obtained_marks;

                                        $html .= '<td style="font-size:11.5px; ">' . $entry->obtained_marks . '</td>';
                                    } else {
                                        $html .= '<td style="color:red ;font-size:11.5px;">A</td>';
                                    }
                                    $tot = $marks[$student_id]['total'];
                                    $marks[$student_id]['total'] = $tot + $entry->total_marks;
                                }
                            }
                        }
                    }
                    $html .= '</tr></tbody></table>';
                    $html .= '<div style="page-break-inside:avoid;page-break-after:always"></div>';
                }
            }

            for ($i = 0; $i < count($ranges_rows); $i++) {


                for ($j = 0; $j < 1; $j++) {
                    $html .= '<table class="table-container"><thead><tr><th style="font-size:11.5px !important;border-bottom:0px !important ">SNO</th><th style="font-size:11.5px !important;border-bottom:0px !important  ">Student ID</th>';
                    $html .= "<th style='font-size:11.5px !important;border-bottom:0px !important;text-align:left !important '>Student Name</th><th style='font-size:11.5px !important;border-bottom:0px !important '>Seat No</th><th style='font-size:11.5px !important;' colspan='5'>Exam Summary</th>";
                    $html .= "<tr><th style='font-size:11.5px !important;' colspan='4'></th>";
                    $html .= "<th style='font-size:11.5px !important;'>Obt</th><th style='font-size:11.5px !important;'>Total</th><th style='font-size:11.5px !important;'>Grd</th><th style='font-size:11.5px !important;'>GPA</th><th style='font-size:11.5px !important;'>RES</th><tr>";
                    // dd($html);

                    for ($l = 0; $l < count($ranges_rows[$i]); $l++) {

                        //                    for ($l = 0; $l < count($ranges_rows[$i]); $l++) {
                        $student_id = $unique_student_ids[$ranges_rows[$i][$l]];
                        $student_name = DB::table('students_enrollment')->where('student_id', $student_id)->pluck('student_name')->first();
                        $sno = $ranges_rows[$i][$l] + 1;
                        $seat_no = DB::select(
                            "
                    SELECT ROUND(P + A) || '-' || P || '-' || per as seat FROM individual_std_attendance_per WHERE student_id = :student_id AND offer_no = :offer_no
                    ",
                            [
                                'offer_no' => $offer_no,
                                'student_id' => $student_id
                            ]
                        );
                        // dd($seat_no);
                        $seat = isset($seat_no[0]->seat) ?? '';
                        $html .= "<tbody><tr><td style='font-size:11.5px !important; '>" . $sno . "</td><td style='font-size:11.5px !important; '><b>" . $student_id . "</b></td>";
                        $html .= "<td style='font-size:11.5px !important;;text-align:left !important '><b>" . $student_name . "</b></td>";
                        $html .= "<td style='font-size:11.5px !important; '>" . $seat . "</td>";

                        $totalObtMarks = round($marks[$student_id]['obt']) != null ? round($marks[$student_id]['obt']) : 0;

                        $totalMarks = round($marks[$student_id]['total']);
                        $check = array_search($student_id, $expect);

                        if ($check == true) {
                            //dd(1);
                            $gpa = DB::select("SELECT GPA,GRADE,CLASS_CODE_ID
        FROM CLASS_CODE_GRADE_CRIETERIA
        WHERE CLASS_CODE_ID = 3073
        AND '$totalObtMarks'/'$totalMarks'*100 BETWEEN MIN_GRADE AND MAX_GRADE
        ");
                        } else {
                            //dd($student_id);
                            $gpa = DB::select("SELECT GPA,GRADE,CLASS_CODE_ID
        FROM CLASS_CODE_GRADE_CRIETERIA
        WHERE '$totalObtMarks'/'$totalMarks'*100 BETWEEN MIN_GRADE AND MAX_GRADE
        AND CLASS_CODE_ID = (
            SELECT CLASS_CODE_ID
            FROM STUDENTS_ENROLLMENT
            WHERE STUDENT_ID = '$student_id'
        )");
                        }
                        //dd($check);
                        //                        dd($gpa);


                        //                         dd($gpa,$gpa[0]->grade);

                        //                        if($l == 14)
                        //                        {
                        //dd($gpa);
                        //                        }
                        // dd($gpa);
                        if (isset($gpa[0]->grade)) {
                            $class_code =  $gpa[0]->class_code_id;
                            //                            dd(1);
                            $color = $gpa[0]->grade == 'F' ? 'red' : 'black';
                            $grade = $gpa[0]->grade;
                            $gpa = $gpa[0]->gpa;
                        } else {
                            $color = 'red';
                            $grade = 'A';
                            $gpa = 0;
                        }

                        if (isCloseToNextGrade($totalObtMarks, $classCodeCrieteriaZeroIndex)) {
                            $color = '#8B0000'; // Apply blue color
                            $textDecoration = 'underline'; // Apply underline
                        } else {
                            $color = 'black'; // Default color
                            $textDecoration = 'none'; // Default style
                        }
                        //
                        // $html .= "<td style='font-size:11.5px !important; 'style='font-size:11.5px !important;color:$color '>" . $totalObtMarks . "</td>";
                        $html .= "<td style='font-size:11.5px !important; color:$color; text-decoration:$textDecoration;'>" . $totalObtMarks . "</td>";
                        $html .= "<td style='font-size:11.5px !important; font-weight: 700;'>" . $totalMarks . "</td>";
                        if (isset($grade)) {
                            //                            dd(1);
                            if (isset($students_with_grade[$grade])) {
                                $students_with_grade[$grade] += 1;
                            } else {
                                $students_with_grade[$grade] = 1;
                            }
                        }
                        $html .= "<td style='font-size:11.5px !important;color:$color '>" . $grade . "</td>";
                        // dd( $html);
                        $html .= "<td style='font-size:11.5px !important; '>" . $gpa . "</td>";
                        if ($totalObtMarks == 0 || (isset($gpa[0]) && $grade == 'F')) {
                            $fail += 1;
                            $html .= "<td style='font-size:11.5px !important; color:red'>Fail</td>";
                        } else {
                            $pass += 1;

                            $html .= "<td style='font-size:11.5px !important;color:green '>Pass</td>";
                        }
                    }
                    $html .= '</tr></tbody></table>';
                    $html .= '<div style="page-break-inside:avoid;page-break-after:always"></div>';
                }
            }
            //            dd($marks);
            ksort($students_with_grade);
            $getClassCode = $unique_student_ids[0];

            $class_code = DB::table('students_enrollment')->where('student_id', $getClassCode)->pluck('class_code_id')->first();
            //            dd($class_code);
            //            $grades_all = DB::table('CLASS_CODE_GRADE_CRIETERIA')
            //                ->select('GRADE')  // Include the columns you want to select
            //                ->where('CLASS_CODE_ID', $class_code)
            //                ->distinct()  // Use distinct after all necessary columns are selected
            //                ->orderBy('MIN_GRADE', 'desc')  // Order by MIN_GRADE after selecting it
            //                ->pluck('GRADE')
            //                ->all();
            $gradingNew = DB::table('CLASS_CODE_GRADE_CRIETERIA')
                ->select('GRADE', DB::raw('MIN(MIN_GRADE) AS MIN_GRADE'))
                ->where('CLASS_CODE_ID', $class_code)
                ->groupBy('GRADE')
                ->orderBy('MIN_GRADE', 'desc')
                ->get();
            $grade_all = [];
            foreach ($gradingNew as $key => $result) {
                $grades_all[$key] = $result->grade;
            }
            //             dd($grades_all);
            $classCodeCrieteria = DB::select("SELECT *
FROM CLASS_CODE_GRADE_CRIETERIA
WHERE
 CLASS_CODE_ID = '$class_code'");
            //table
            //            dd($absent);
            $exclude = intval($fail) - count($Absent);
            //            dd($exclude);
            $html .= '<div class="grid-container">
                    <div class="grid-item" style="width: 30%">
                    <h3 style="  text-decoration: underline;"> Result Statistics: </h3>
                        <p>Registered Students :' . count($unique_student_ids) . '</p>

                        <p>Absent In Final Exam :' . count($Absent) . '</p>

                        <p>Fail Including
                            Absent Students :' . $fail . '</p>

                        <p>Fail Excluding
                            Absent Students :' . $exclude . '</p>

                        <p>Pass Students :' . $pass . '</p>

                    </div>
                    <div class="grid-item" tyle="width: 70%">
                    <h3 style="width: 30% ;   text-decoration: underline;">  Grading Scheme:</h3>

                        <table class="table-container1" >
                            <thead>
                                <th>From</th>
                                <th>To</th>
                                <th>Grade</th>
                                <th>GPA</th>
                            </thead>
                            <tbody>';
            foreach ($classCodeCrieteria as $ccc) {

                $html .= '<tr>
                                                <td>' . $ccc->min_grade . '</td>
                                                <td>' . $ccc->max_grade . '</td>
                                                <td>' . $ccc->grade . '</td>
                                                <td>' . $ccc->gpa . '</td>
                                            </tr>';
            }
            $html .= '</tbody>
                        </table>
                    </div>
                </div>';



            $numStudents = array_values($students_with_grade);
            //                        dd($students_with_grade);

            $maxCount = max($students_with_grade);
            //        dd(count($students_with_grade));
            $grades = array_keys($students_with_grade);
            $height_chart = count($grades) * 40;

            //        dd($height_chart);
            $html .= '<div class="chart" style="width:' . $height_chart . ' ">';
            $html .= '<h3 style="text-decoration: underline;"> Bar Graph: </h3>'; // non obe sheet
            $html .= '<div class="y-axis-label">Number of Students</div>'; // Add y-axis label
            //   dd($grades);
            // Loop through each grade and generate corresponding bar and label
            for ($i = 0; $i < count($grades); $i++) {
                //                dd($students_with_grade);
                $d_index = $students_with_grade[$grades[$i]] ?? 0;
                //                dd(   $d_index);
                $height = ($d_index / $maxCount) * 200; // Calculate bar height relative to the maximum count
                $left = 10 + $i * 50; // Set the horizontal position of the bar and label
                $lefts = $left + 15;
                $html .= '<div class="bar" style="height: ' .
                    $height .
                    'px; left: ' .
                    $left .
                    'px;">';

                // Check if the number of students is greater than zero
                if ($d_index  > 0) {
                    $html .= $d_index;
                }

                $html .= '</div>';
                $html .= '<div class="label" style="left: ' . $lefts . 'px;"><span style="text-align:center ">' . $grades[$i] . '</span></div>';
            }


            $html .= '</div>';
            $html .= '<div class="x-axis-title">Grades</div>';

            // dd($grades_all);
            $data = [
                'pcv' => $html,
                'students' => $numStudents,
                'grading' => $students_with_grade,

                'grades' => $grades,
                'programs' => $program_detail

                // 'percentage' => $percentage
            ];
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.obe_marks', $data)->setPaper('a4', 'landscape');
            return $pdf->stream('NonOBE.pdf');
        } else {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.not_found_result')->setPaper('a4', 'landscape');

            return $pdf->stream('NonOBE.pdf');
        }
    }

    /*public function printNonObeSheetSummary(Request $request)
    {
        $offer_no = $request->offer_no;
        $course_id = $request->course_id;

        $active_offering = DB::table('active_offerings as ao')
            ->join('projects as pr', 'pr.project_id', '=', 'ao.project_id')
            ->join('faculties as f', 'f.faculty_id', '=', 'ao.faculty_id')
            ->join('programs as p', 'p.program_id', '=', 'ao.program_id')
            ->select('ao.*', 'f.faculty', 'p.program_name', 'pr.project')
            ->where('ao.offer_no', $offer_no)
            ->first();

        $course_name = DB::table('courses')
            ->select(DB::raw("course_code || ' ' || course_title as v_title, total_marks as v_total_marks"))
            ->where('course_id', function ($query) use ($offer_no) {
                $query->select('course_id')
                    ->from('course_offering_detail')
                    ->where('offer_no', $offer_no);
            })->first();

        $offer_types = $request->offer_type;
        $faculty = $active_offering->faculty;
        $course_title = $course_name->v_title;
        $lecturer = $active_offering->teacher;
        $project = $active_offering->project;
        $program = $active_offering->program_name;


        $nonObeSheet = DB::select("select student_id,
 (select roll_no from students_enrollment where student_id=a.student_id) as roll_no,
 (select gr_no from students_enrollment where student_id=a.student_id) as Gr_no,
 (select credit_hrs from courses where course_id=a.course_id) Credit_hrs,
 SESSIONAL_EXAM_ID,
 (select EXAM_TITLE from sessional_exam_types where sessional_exam_id=a.sessional_exam_id)||chr(10)||sub_activity Exam_Name,
 obtained_marks,
 total_marks,
 total_marks as  total_marks_for_sum,
 decode(sign(7-sessional_exam_id),1,obtained_marks,-1,obtained_marks) Mid,
 decode(sign(7-sessional_exam_id),1,total_marks,-1,total_marks) Mid_Total,
 decode(sign(7-sessional_exam_id),0,obtained_marks) Final,
 decode(sign(7-sessional_exam_id),0,total_marks) Final_Total,
 exam_date,
 (select nvl(Result_Status,'Pending') from course_offering_detail where offer_no=a.offer_no) as Result_Status,
 (select mid_attendance_status from student_course_Registeration where student_id=a.student_id and offer_no=a.offer_no) as mid_attendance_Status,
 (select final_attendance_status from student_course_Registeration where student_id=a.student_id and offer_no=a.offer_no) as Final_Attendance_Status,
 (select  round(P+A)||'-'||P||'-'||per from individual_std_attendance_per where student_id=a.student_id and offer_no=a.offer_no)  as  Attend_percentage
 from sessional_exams a
 where   offer_no = '$offer_no'");

        $result_status = DB::select("select nvl(Result_Status,'Pending')  as Result_Status from course_offering_detail where offer_no='$offer_no'");

        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Semester Exam Sheet -' . $offer_types);
        PDF::SetSubject('Semester Exam Sheet');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // Set the page orientation to landscape
        PDF::SetPageOrientation('L');

        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print


        $image = public_path("/hr_emp_official_image/avatar.png");

        $img_base64_encoded = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
        $imageContent = file_get_contents($img_base64_encoded);
        $path = tempnam(sys_get_temp_dir(), 'prefix');

        file_put_contents($path, $imageContent);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 3, "Date: ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(23, 3, date('d-M-y'));

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 8, "Offer No: ");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(23, 8, $offer_no);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 13, "Campus");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(23, 13, $project);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 18, "Program");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(23, 18, $program);

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text('220%', 6, $course_title);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text('240%', 11, 'By');

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text('232%', 16, $lecturer);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 23, "Result Status:");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(23, 23, $result_status[0]->result_status);

        $logo = public_path("/assets/images/hu_emp_profile.jpg");

        PDF::Image($logo, 85, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        $img_file = public_path("/assets/images/logo-hu-20.jpg");

        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 60, 35, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        PDF::SetFont('helvetica', 'B', 23);
        PDF::Text(98, 3, "HAMDARD UNIVERSITY");

        PDF::SetFont('helvetica', '', 10);
        PDF::Text(108, 13, $faculty);

        PDF::SetFont('helvetica', '', 10);
        PDF::Text(110, 18, "Semester Exam Sheet - " . $offer_types);

        $record = '<table border="1" cellspacing="0" cellpadding="0" style="font-size: 10px; text-align: center;">
                        <tr>
                            <td rowspan="2" width="2%"><strong>SNo</strong></td>
                            <td rowspan="2" width="6%"><strong>Student ID</strong></td>
                            <td rowspan="2" width="20%"><strong>Student Name</strong></td>
                            <td rowspan="2" width="10%"><strong>Student Seat No</strong></td>
                            <td width="6%"><strong>Attendance</strong></td>
                        </tr>
                        <tr>
                            <td><table border="1" width="100%">
                                    <tr>
                                        <td><strong>MID</strong> <br></td>
                                        <td><strong>FINAL</strong> <br></td>
                                    </tr>
                                </table></td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>938-2022</td>
                            <td>Maryam Anwar Arain</td>
                            <td>-19-17-90</td>
                            <td><table border="1" width="100%">
                                    <tr>
                                        <td>-</td>
                                        <td>-</td>
                                    </tr>
                                </table></td>
                        </tr>
                    </table>';

        PDF::writeHTMLCell(420, 85, 2, 35, $record, 0, 0, 0, true, '', true);

        $exam_summary = '<table border="1" cellspacing="0" cellpadding="0" style="font-size: 10px; text-align: center;">
                        <tr>
                            <td width="10%"><strong>Exam <br> Summary</strong></td>
                        </tr>
                        <tr>
                            <td><table border="1" width="100%">
                                    <tr>
                                        <td><strong>Obt</strong></td>
                                        <td><strong>Total</strong></td>
                                        <td><strong>Grd</strong></td>
                                        <td><strong>GPA</strong></td>
                                        <td><strong>Res</strong></td>
                                    </tr>
                                    <tr>
                                        <td>75</td>
                                        <td>100</td>
                                        <td>B+</td>
                                        <td>3.33</td>
                                        <td>Pass</td>
                                    </tr>
                                </table></td>
                        </tr>
                    </table>';

        PDF::writeHTMLCell(500, 85, 240, 35, $exam_summary, 0, 0, 0, true, '', true);
        //   writeHTMLCell($w,  $h, $x,  $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)

        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('Student Attendance Percentage ' . $offer_types . '.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+
    }*/

    public function printNonObeSheetSummary(Request $request)
    {
        $offer_no = $request->offer_no;
        $course_id = $request->course_id;
        $program_detail = DB::table('all_offerings')
            ->join('departments', 'departments.department_id', '=', 'all_offerings.department_id')
            ->join('projects', 'projects.project_id', '=', 'all_offerings.project_id')
            ->join('faculties', 'faculties.faculty_id', '=', 'all_offerings.faculty_id')
            ->join('faculties', 'faculties.faculty_id', '=', 'all_offerings.faculty_id')
            ->join('courses', 'courses.course_id', '=', 'all_offerings.course_id')
            ->select('all_offerings.*', 'departments.department_name as department', 'projects.project', 'faculties.faculty', 'courses.course_code')
            ->where('all_offerings.offer_no', $offer_no)
            ->first();

        $active_offering = DB::table('all_offerings as ao')
            ->join('projects as pr', 'pr.project_id', '=', 'ao.project_id')
            ->join('faculties as f', 'f.faculty_id', '=', 'ao.faculty_id')
            ->join('programs as p', 'p.program_id', '=', 'ao.program_id')
            ->select('ao.*', 'f.faculty', 'p.program_name', 'pr.project')
            ->where('ao.offer_no', $offer_no)
            ->first();


        $course_name = DB::table('courses')
            ->select(DB::raw("course_code || ' ' || course_title as v_title, total_marks as v_total_marks"))
            ->where('course_id', function ($query) use ($offer_no) {
                $query->select('course_id')
                    ->from('course_offering_detail')
                    ->where('offer_no', $offer_no);
            })->first();

        $offer_types = $request->offer_type;
        $faculty = $active_offering->faculty;
        $course_title = $course_name->v_title;
        $lecturer = $active_offering->teacher;
        $project = $active_offering->project;
        $program = $active_offering->program_name;


        $absent = 0;
        $pass = 0;
        $fail = 0;
        $list = DB::select(
            "
SELECT  sessional_exams.*, students_enrollment.student_name
FROM sessional_exams
JOIN students_enrollment ON students_enrollment.student_id = sessional_exams.student_id
WHERE offer_no = :offer_no
order by students_enrollment.student_name
",
            ['offer_no' => $offer_no]
        );

        $columns_of_sheet = DB::select(
            "
        SELECT  sessional_exams_activities.sno,sessional_exams_activities.total_marks, sessional_exam_types.exam_title
        FROM sessional_exams_activities
        LEFT JOIN sessional_exam_types ON sessional_exam_types.sessional_exam_id = sessional_exams_activities.sessional_exam_id
WHERE sessional_exams_activities.offer_no = :offer_no ",
            ['offer_no' => $offer_no]
        );
        //        dd($columns_of_sheet);

        foreach ($columns_of_sheet as $offer) {
            // dd($offer);
            $examDate = DB::table('sessional_exams')->where('offer_no', $offer_no)
                ->where('course_id', $course_id)
                ->where('offer_no_sno', $offer->sno)
                ->value('exam_date');
            $offer->exam_date = Carbon::parse($examDate)->format('d-M-Y');;
        }
        // dd($nonObeSheet);

        $unique_student_ids = array_values(array_unique(array_column($list, "student_id")));
        // dd($unique_student_ids);
        $no_of_rows = count($unique_student_ids);
        $ranges_rows = array_chunk(range(0, $no_of_rows - 1), 28);
        $ranges_cols = array_chunk(range(0, count($columns_of_sheet) - 1), 10);
        //         dd($ranges_cols);
        $html = '';
        $marks = [];
        $getClassCode = $unique_student_ids[0];

        $classCodeCrieteria = DB::select("SELECT *
FROM CLASS_CODE_GRADE_CRIETERIA
WHERE
 CLASS_CODE_ID = (
    SELECT CLASS_CODE_ID
    FROM STUDENTS_ENROLLMENT
    WHERE STUDENT_ID = '$getClassCode'
)");
        $grades = [];
        $students_with_grade = [];
        foreach ($classCodeCrieteria as $gradeObject) {
            if (!in_array($gradeObject->grade, $grades)) {
                $grades[] = $gradeObject->grade;
                $students_with_grade[$gradeObject->grade] = 0;
            }
        }
        sort($grades);
        // dd($columns_of_sheet);
        usort($columns_of_sheet, function ($a, $b) {
            return strtotime($a->exam_date) - strtotime($b->exam_date);
        });
        // dd($grades);
        // dd($classCodeCrieteria);
        for ($i = 0; $i < count($ranges_rows); $i++) {


            for ($j = 0; $j < count($ranges_cols); $j++) {
                $html .= '<table class="table-container"><thead><tr><th style="font-size:11.5px !important; ">SNO</th><th style="font-size:11.5px !important; ">Student ID</th>';
                $html .= "<th style='font-size:11.5px !important;;text-align:left !important'>Student Name</th><th style='font-size:11.5px !important;'>Seat No</th>";
                // dd($html);
                for ($k = 0; $k < count($ranges_cols[$j]); $k++) {
                    if ($columns_of_sheet[$ranges_cols[$j][$k]]) {
                        $html .= '<th><span style="font-size:11.5px; font-weight:700;">' . $columns_of_sheet[$ranges_cols[$j][$k]]->exam_title . '</span><br><br><span>' . $columns_of_sheet[$ranges_cols[$j][$k]]->exam_date . '</span> <br><br><span style="font-size:11.5px; font-weight:700;">' . $columns_of_sheet[$ranges_cols[$j][$k]]->total_marks . '</span></th>';
                    }
                }

                for ($l = 0; $l < count($ranges_rows[$i]); $l++) {
                    $student_id = $unique_student_ids[$ranges_rows[$i][$l]];
                    $student_name = DB::table('students_enrollment')->where('student_id', $student_id)->pluck('student_name')->first();
                    $sno = $ranges_rows[$i][$l] + 1;
                    if (!isset($marks[$student_id])) {
                        // dd($student_id);
                        $marks[$student_id] = [
                            'total' => 0,
                            'obt' => 0
                        ];
                        // dd($marks);
                    }

                    $seat_no = DB::select(
                        "
                    SELECT ROUND(P + A) || '-' || P || '-' || per as seat FROM individual_std_attendance_per WHERE student_id = :student_id AND offer_no = :offer_no
                    ",
                        [
                            'offer_no' => $offer_no,
                            'student_id' => $student_id
                        ]
                    );
                    // dd($seat_no);
                    $html .= "<tbody><tr><td style='font-size:11.5px !important; '>" . $sno . "</td><td style='font-size:11.5px !important; '><b>" . $student_id . "</b></td>";
                    $html .= "<td style='font-size:11.5px !important;text-align:left !important '><b>" . $student_name . "</b></td>";
                    $html .= "<td style='font-size:11.5px !important; '>" . $seat_no[0]->seat . "</td>";

                    for ($k = 0; $k < count($ranges_cols[$j]); $k++) {
                        foreach ($list as $entry) {
                            if ($entry->student_id === $student_id && $entry->offer_no_sno === $columns_of_sheet[$ranges_cols[$j][$k]]->sno) {
                                // dd($entry);
                                if (isset($entry->obtained_marks)) {
                                    // dd($marks[$student_id]['total']);
                                    $obt = $marks[$student_id]['obt'];
                                    $marks[$student_id]['obt'] = $obt + $entry->obtained_marks;

                                    $html .= '<td style="font-size:11.5px; ">' . $entry->obtained_marks . '</td>';
                                } else {
                                    $html .= '<td style="color:red ;font-size:11.5px;">A</td>';
                                }
                                $tot = $marks[$student_id]['total'];
                                $marks[$student_id]['total'] = $tot + $entry->total_marks;
                            }
                        }
                    }
                }
                $html .= '</tr></tbody></table>';
                $html .= '<div style="page-break-inside:avoid;page-break-after:always"></div>';
            }
        }

        for ($i = 0; $i < count($ranges_rows); $i++) {


            for ($j = 0; $j < 1; $j++) {
                $html .= '<table class="table-container"><thead><tr><th style="font-size:11.5px !important;border-bottom:0px !important ">SNO</th><th style="font-size:11.5px !important;border-bottom:0px !important  ">Student ID</th>';
                $html .= "<th style='font-size:11.5px !important;border-bottom:0px !important;text-align:left !important '>Student Name</th><th style='font-size:11.5px !important;border-bottom:0px !important '>Seat No</th><th style='font-size:11.5px !important;' colspan='5'>Exam Summary</th>";
                $html .= "<tr><th style='font-size:11.5px !important;' colspan='4'></th>";
                $html .= "<th style='font-size:11.5px !important;'>Obt</th><th style='font-size:11.5px !important;'>Total</th><th style='font-size:11.5px !important;'>Grd</th><th style='font-size:11.5px !important;'>GPA</th><th style='font-size:11.5px !important;'>RES</th><tr>";
                // dd($html);


                for ($l = 0; $l < count($ranges_rows[$i]); $l++) {
                    $student_id = $unique_student_ids[$ranges_rows[$i][$l]];
                    $student_name = DB::table('students_enrollment')->where('student_id', $student_id)->pluck('student_name')->first();
                    $sno = $ranges_rows[$i][$l] + 1;
                    $seat_no = DB::select(
                        "
                    SELECT ROUND(P + A) || '-' || P || '-' || per as seat FROM individual_std_attendance_per WHERE student_id = :student_id AND offer_no = :offer_no
                    ",
                        [
                            'offer_no' => $offer_no,
                            'student_id' => $student_id
                        ]
                    );
                    // dd($seat_no);
                    $html .= "<tbody><tr><td style='font-size:11.5px !important; '>" . $sno . "</td><td style='font-size:11.5px !important; '><b>" . $student_id . "</b></td>";
                    $html .= "<td style='font-size:11.5px !important;;text-align:left !important '><b>" . $student_name . "</b></td>";
                    $html .= "<td style='font-size:11.5px !important; '>" . $seat_no[0]->seat . "</td>";

                    $totalObtMarks = round($marks[$student_id]['obt']);
                    $totalMarks = round($marks[$student_id]['total']);
                    $gpa = DB::select("SELECT GPA,GRADE
        FROM CLASS_CODE_GRADE_CRIETERIA
        WHERE '$totalObtMarks'/'$totalMarks'*100 BETWEEN MIN_GRADE AND MAX_GRADE
        AND CLASS_CODE_ID = (
            SELECT CLASS_CODE_ID
            FROM STUDENTS_ENROLLMENT
            WHERE STUDENT_ID = '$student_id'
        )");
                    // dd($gpa);
                    $color = $gpa[0]->grade == 'F' ? 'red' : 'black';
                    $html .= "<td style='font-size:11.5px !important; 'style='font-size:11.5px !important;color:$color '>" . $totalObtMarks . "</td>";
                    $html .= "<td style='font-size:11.5px !important; font-weight: 700;'>" . $totalMarks . "</td>";
                    $students_with_grade[$gpa[0]->grade] += 1;

                    $html .= "<td style='font-size:11.5px !important;color:$color '>" . $gpa[0]->grade . "</td>";
                    // dd( $html);
                    $html .= "<td style='font-size:11.5px !important; '>" . $gpa[0]->gpa . "</td>";
                    if ($totalObtMarks == 0 || (isset($gpa[0]) && $gpa[0]->grade == 'F')) {
                        $fail += 1;
                        $html .= "<td style='font-size:11.5px !important; color:red'>Fail</td>";
                    } else {
                        $pass += 1;

                        $html .= "<td style='font-size:11.5px !important;color:green '>Pass</td>";
                    }
                }
                $html .= '</tr></tbody></table>';
                $html .= '<div style="page-break-inside:avoid;page-break-after:always"></div>';
            }
        }
        ksort($students_with_grade);
        $getClassCode = $unique_student_ids[0];

        $classCodeCrieteria = DB::select("SELECT *
FROM CLASS_CODE_GRADE_CRIETERIA
WHERE
 CLASS_CODE_ID = (
    SELECT CLASS_CODE_ID
    FROM STUDENTS_ENROLLMENT
    WHERE STUDENT_ID = '$getClassCode'
)");
        //table
        $html .= '<div class="grid-container">
                    <div class="grid-item" style="width: 30%">
                    <h3 style="  text-decoration: underline;"> Result Statistics: </h3>
                        <p>Registered Students ' . count($unique_student_ids) . '</p>

                        <p>Absent In Final Exam 0</p>

                        <p>Fail Including
                            Absent Students ' . $fail . '</p>

                        <p>Fail Excluding
                            Absent Students 25</p>

                        <p>Pass Students ' . $pass . '</p>

                    </div>
                    <div class="grid-item" tyle="width: 70%">
                    <h3 style="width: 30% ;   text-decoration: underline;">  Grading Scheme:</h3>

                        <table class="table-container1" >
                            <thead>
                                <th>From</th>
                                <th>To</th>
                                <th>Grade</th>
                                <th>GPA</th>
                            </thead>
                            <tbody>';
        foreach ($classCodeCrieteria as $ccc) {

            $html .= '<tr>
                                                <td>' . $ccc->min_grade . '</td>
                                                <td>' . $ccc->max_grade . '</td>
                                                <td>' . $ccc->grade . '</td>
                                                <td>' . $ccc->gpa . '</td>
                                            </tr>';
        }
        $html .= '</tbody>
                        </table>
                    </div>
                </div>';



        $numStudents = array_values($students_with_grade);
        $maxCount = max($students_with_grade);
        //        dd(count($students_with_grade));
        $height_chart = count($students_with_grade) * 40;
        //        dd($height_chart);
        $html .= '<div class="chart" style="width:' . $height_chart . ' ">';
        $html .= '<h3 style="text-decoration: underline;"> Bar Graph: </h3>';
        $html .= '<div class="y-axis-label">Number of Students</div>'; // Add y-axis label

        // Loop through each grade and generate corresponding bar and label
        for ($i = 0; $i < count($grades); $i++) {
            $height = ($students_with_grade[$grades[$i]] / $maxCount) * 200; // Calculate bar height relative to the maximum count
            $left = 10 + $i * 50; // Set the horizontal position of the bar and label
            $lefts = $left + 15;
            $html .= '<div class="bar" style="height: ' .
                $height .
                'px; left: ' .
                $left .
                'px;">';

            // Check if the number of students is greater than zero
            if ($students_with_grade[$grades[$i]] > 0) {
                $html .= $students_with_grade[$grades[$i]];
            }

            $html .= '</div>';
            $html .= '<div class="label" style="left: ' . $lefts . 'px;"><span style="text-align:center ">' . $grades[$i] . '</span></div>';
        }


        $html .= '</div>';
        $html .= '<div class="x-axis-title">Grades</div>';


        $data = [
            'pcv' => $html,
            'students' => $numStudents,
            'grades' => $grades,
            'programs' => $program_detail

            // 'percentage' => $percentage
        ];
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.obe_marks', $data)->setPaper('a4', 'landscape');
        return $pdf->stream('NonOBE.pdf');
    }
    public function printObeSheetA4size1(Request $request)
    {
        $offer_no = $request->offer_no;
        $course_id = $request->course_id;
        // dd( $offer_no);

        //DB::enableQueryLog();
        $program_detail = DB::table('all_offerings')
            ->leftJoin('departments', 'departments.department_id', '=', 'all_offerings.department_id')
            ->leftJoin('projects', 'projects.project_id', '=', 'all_offerings.project_id')
            ->leftJoin('faculties', 'faculties.faculty_id', '=', 'all_offerings.faculty_id')
            ->leftJoin('faculties', 'faculties.faculty_id', '=', 'all_offerings.faculty_id')
            ->leftJoin('courses', 'courses.course_id', '=', 'all_offerings.course_id')
            ->select('all_offerings.*', 'departments.department_name as department', 'projects.project', 'faculties.faculty', 'courses.course_code')
            ->where('all_offerings.offer_no', $offer_no)
            ->first();
        //dd(DB::getQueryLog());


        $active_offering = DB::table('active_offerings as ao')
            ->join('projects as pr', 'pr.project_id', '=', 'ao.project_id')
            ->join('faculties as f', 'f.faculty_id', '=', 'ao.faculty_id')
            ->join('programs as p', 'p.program_id', '=', 'ao.program_id')
            ->select('ao.*', 'f.faculty', 'p.program_name', 'pr.project')
            ->where('ao.offer_no', $offer_no)
            ->first();

        $course_name = DB::table('courses')
            ->select(DB::raw("course_code || ' ' || course_title as v_title, total_marks as v_total_marks"))
            ->where('course_id', function ($query) use ($offer_no) {
                $query->select('course_id')
                    ->from('course_offering_detail')
                    ->where('offer_no', $offer_no);
            })->first();

        $resultStatusQuery = DB::table('course_offering_detail')->select('result_status')->where('offer_no', $offer_no)->first();

        if ($resultStatusQuery->result_status == null) {
            $resultStatus = 'Pending';
        } else {
            $resultStatus = $resultStatusQuery->result_status;
        }

        //        $offer_types = $request->offer_type;
        //        $faculty = $active_offering->faculty;
        //        $course_title = $course_name->v_title;
        //        $lecturer = $active_offering->teacher;
        //        $project = $active_offering->project;
        //        $program = $active_offering->program_name;


        $getClassCodeId = DB::select("select class_code_id from course_offering_detail where offer_no = '$offer_no'");

        $class_code_id = $getClassCodeId[0]->class_code_id;

        $classCodeCrieteriaZeroIndex = DB::select("SELECT min_grade,max_grade FROM CLASS_CODE_GRADE_CRIETERIA WHERE CLASS_CODE_ID = '$class_code_id'");
        // dd($classCodeCrieteriaZeroIndex);
        function isCloseToNextGrade($obtainedMarks, $grades)
        {

            foreach ($grades as $index => $grade) {
                $maxGrade = floatval($grade->max_grade);
                //                        dd($maxGrade);

                // Check if the difference is between 0.1 and 1.99
                if ($obtainedMarks > $maxGrade - 1 && $obtainedMarks <= $maxGrade - 0.1) {

                    return true;
                }
            }
            return false;
        }
        $ObeSheet = DB::select("
        SELECT
            b.sno,
            a.student_id,
            INITCAP((SELECT student_name FROM students_enrollment WHERE student_id = a.student_id)) AS student_name,
            a.offer_no,
            plo_outcomes,
            clo_outcomes,
            b.bloom_level,
            a.sub_activity,
            a.offer_no_sno,
            a.total_marks,
            a.obtained_marks,
            NVL(a.total_marks, 0) AS total_marks2,
            ROUND(NVL(a.obtained_marks, 0) / a.total_marks * 100) AS obtained_per,
            (SELECT per FROM sessional_exam_grade WHERE offer_no = a.offer_no AND student_id = a.student_id) AS Result_Per,
            (SELECT grade FROM sessional_exam_grade WHERE offer_no = a.offer_no AND student_id = a.student_id) AS Result_Grade
        FROM
            sessional_exams a,
            clo_plo_attainment b
        WHERE
            a.offer_no_sno = b.sno
            AND a.offer_no = '$offer_no'
        AND b.offer_no = '$offer_no'
        ORDER BY
            a.exam_date ASC,  -- or DESC for descending order
            student_name ASC  -- or DESC for descending order
    ");

        //                dd($ObeSheet);

        $unique_student_ids = array_values(array_unique(array_column($ObeSheet, "student_id")));
        $clo_plo_mapping = [];

        // Iterate through each data entry
        foreach ($ObeSheet as $entry) {
            $clo = $entry->plo_outcomes;
            $plo = $entry->clo_outcomes;

            // Check if the CLO outcome already exists in the mapping
            if (!isset($clo_plo_mapping[$clo])) {
                // Initialize the array for this CLO outcome
                $clo_plo_mapping[$clo] = [];
            }

            // Add the PLO outcome if it's not already in the array
            if (!in_array($plo, $clo_plo_mapping[$clo])) {
                $clo_plo_mapping[$clo][] = $plo;
            }
        }
        $clos = $clo_plo_mapping;
        //dd($clos);
        $no_of_rows = count($unique_student_ids);
        $ranges_rows = array_chunk(range(0, $no_of_rows - 1), 25);
        if (!empty($ObeSheet)) {

            // dd( $std_id);
            $ObeSheetHeadQuery = DB::select("
    SELECT
        b.sno,
        a.student_id,
        INITCAP((SELECT student_name FROM students_enrollment WHERE student_id = a.student_id)) AS student_name,
        a.offer_no,
        plo_outcomes,
        clo_outcomes,
        b.bloom_level,
        a.sub_activity,
        a.offer_no_sno,
        a.total_marks,
        a.exam_date,
        a.obtained_marks,
        a.sessional_exam_id,
        NVL(a.total_marks, 0) AS total_marks2,
        ROUND(NVL(a.obtained_marks, 0) / a.total_marks * 100) AS obtained_per,
        (SELECT per FROM sessional_exam_grade WHERE offer_no = a.offer_no AND student_id = a.student_id) AS Result_Per,
        (SELECT grade FROM sessional_exam_grade WHERE offer_no = a.offer_no AND student_id = a.student_id) AS Result_Grade
    FROM
        sessional_exams a,
        clo_plo_attainment b
    WHERE
         a.offer_no_sno = b.sno
        AND a.offer_no = '$offer_no'
    AND b.offer_no = '$offer_no'
    ORDER BY
        a.exam_date ASC  -- or DESC for descending order
");


            //dd( $ObeSheetHeadQuery);
            $plo_clo_mapping = [];

            // Iterate through each data entry
            foreach ($ObeSheetHeadQuery as $entry) {
                $plo = $entry->plo_outcomes;
                $clo = $entry->clo_outcomes;
                $offer_no_sno = $entry->offer_no_sno;

                // Check if the PLO outcome already exists in the mapping
                if (!isset($plo_clo_mapping[$plo])) {
                    // Initialize the array for this PLO outcome
                    $plo_clo_mapping[$plo] = [];
                }

                // Check if the CLO outcome already exists in the mapping for this PLO
                if (!isset($plo_clo_mapping[$plo][$clo])) {
                    // Initialize the array for this CLO under the PLO
                    $plo_clo_mapping[$plo][$clo] = [];
                }

                // Add the offer_no_sno if it's not already in the array
                if (!in_array($offer_no_sno, $plo_clo_mapping[$plo][$clo])) {
                    $plo_clo_mapping[$plo][$clo][] = $offer_no_sno;
                }
            }
            //             dd($plo_clo_mapping);
            $clo_pass = [];
            $clo_fail = [];
            $plo_pass = [];
            $plo_fail = [];
            $plo_total = [];
            $total_col_plo = [];
            $class_code = '';
            $plo_clo_keys = array_keys($plo_clo_mapping);
            $count = 0;
            foreach ($plo_clo_mapping as $index => $item) {
                $total_col_plo[$count] = 0;
                $plo_fail[$count] = 0;

                $plo_pass[$count] = 0;
                foreach ($item as $index1 => $value) {
                    $clo_fail[$index1] = 0;
                    $clo_pass[$index1] = 0;
                }
                $count++;
            }
            //            dd($clo_fail);
            // Chunk the key    s into groups of 3
            $ranges_cols = array_chunk($plo_clo_keys, 4);
            // dd($ranges_cols);

            $total_col = [];
            $value = 0;
            $Absent = [];
            $student_total = [];
            $html = '';
            for ($i = 0; $i < count($ranges_rows); $i++) {
                for ($j = 0; $j < count($ranges_cols); $j++) {
                    $html .= '<table class="table-container" border="1"><thead><tr><th colspan="2" rowspan="3" style="font-size:11.5px !important; ">Assesment Result Sheet</th>';

                    for ($k = 0; $k < count($ranges_cols[$j]); $k++) {
                        if ($plo_clo_mapping[$ranges_cols[$j][$k]]) {
                            foreach ($plo_clo_mapping[$ranges_cols[$j][$k]] as $index => $plo) {


                                $size = count($plo_clo_mapping[$ranges_cols[$j][$k]][$index]) + 3;
                                $html .= '<th colspan="' . $size . '"><span  style="font-size:11.5px; font-weight:700;">' . $ranges_cols[$j][$k] . '</span></th>';
                            }
                            $html .= '<th colspan="2" rowspan="3"><span style="font-size:11.5px; font-weight:700;">PLO (KPI%)</span></th>';
                        }
                    }
                    $html .= '</tr><tr>';
                    for ($k = 0; $k < count($ranges_cols[$j]); $k++) {
                        if ($plo_clo_mapping[$ranges_cols[$j][$k]]) {

                            foreach ($plo_clo_mapping[$ranges_cols[$j][$k]] as $index => $plo) {
                                $size = count($plo_clo_mapping[$ranges_cols[$j][$k]][$index]) + 3;
                                $html .= '<th colspan="' . $size . '"><span style="font-size:11.5px; font-weight:700;">' . $index . '</span></th>';
                            }
                        }
                    }
                    $html .= '</tr>';
                    $html .= '<tr>';

                    for ($k = 0; $k < count($ranges_cols[$j]); $k++) {
                        if ($plo_clo_mapping[$ranges_cols[$j][$k]]) {
                            foreach ($plo_clo_mapping[$ranges_cols[$j][$k]] as $index => $plo) {

                                $clo = $index;
                                $plo = $ranges_cols[$j][$k];
                                //   dd($plo);
                                $c1 = DB::table('clo_plo_attainment')
                                    ->where('clo_outcomes', $clo)
                                    ->where('plo_outcomes', $plo)
                                    ->where('offer_no', $offer_no)
                                    ->pluck('bloom_level')
                                    ->first();
                                $domain = DB::table('taxonomy_domain')->where('domain_id', $c1)->pluck('domain')->first();
                                // dd($domain );


                                $size = (count($plo_clo_mapping[$ranges_cols[$j][$k]][$clo]) + 1);
                                $html .= '<th colspan="' . $size . '"><span style="font-size:11.5px; font-weight:700;">' . $c1 . ' ' . $domain . '</span></th>';
                                $html .= '<th colspan="2" ><span style="font-size:11.5px; font-weight:700;">KPI(50%)</span></th>';
                            }
                        }
                    }
                    $html .= '</tr>';
                    $html .= '<tr>';

                    for ($k = 0; $k < count($ranges_cols[$j]); $k++) {
                        $total_col_plo[$k] = 0;

                        if ($plo_clo_mapping[$ranges_cols[$j][$k]]) {
                            if ($k == 0) {
                                $html .= '<th><span style="font-size:11.5px; font-weight:700;">Student ID</span></th>';
                                $html .= '<th><span style="font-size:11.5px; font-weight:700;">Student Name</span></th>';
                            }


                            foreach ($plo_clo_mapping[$ranges_cols[$j][$k]] as $index => $plo) {
                                $total = 0;

                                for ($l = 0; $l < count($plo_clo_mapping[$ranges_cols[$j][$k]][$index]); $l++) {

                                    $query = DB::table('sessional_exams')
                                        ->where('offer_no', $offer_no)
                                        ->where('course_id', $course_id)
                                        ->where('offer_no_sno', $plo_clo_mapping[$ranges_cols[$j][$k]][$index][$l])
                                        ->first();

                                    $query1 = DB::table('clo_plo_attainment')
                                        ->where('offer_no', $offer_no)

                                        ->where('sno', $plo_clo_mapping[$ranges_cols[$j][$k]][$index][$l])
                                        ->select('sub_activity')->first();
                                    //                                    dd(  $query1);


                                    $html .= '<th><span class="header-style">(' . $query1->sub_activity . ')<br>' . $query->total_marks . '</span></th>';


                                    $total += $query->total_marks;
                                }
                                $total_col[$index] = $total;

                                $total_col_plo[$k] += $total;

                                $html .= '<th><span style="font-size:11.5px; font-weight:700;">' . $total . '</span></th>';
                                $html .= '<th><span style="font-size:11.5px; font-weight:700;">%</span></th>';
                                $html .= '<th><span style="font-size:11.5px; font-weight:700;">CLO</span></th>';
                            }
                            $html .= '<th><span style="font-size:11.5px; font-weight:700;">%</span></th>';
                            $html .= '<th><span style="font-size:11.5px; font-weight:700;">PLO</span></th>';
                        }
                    }
                    //                    dd($total_col);

                    for ($m = 0; $m < count($ranges_rows[$i]); $m++) {

                        $student_id = $unique_student_ids[$ranges_rows[$i][$m]];
                        $student_name = DB::table('students_enrollment')->where('student_id', $student_id)->pluck('student_name')->first();
                        $html .= "<tbody><tr><td style='font-size:11.5px !important; '><b>" . $student_id . "</b></td>";
                        $html .= "<td style='font-size:11.5px !important;;text-align:left !important '><b>" . $student_name . "</b></td>";
                        for ($k = 0; $k < count($ranges_cols[$j]); $k++) {
                            if ($plo_clo_mapping[$ranges_cols[$j][$k]]) {
                                $plo_total = 0;
                                foreach ($plo_clo_mapping[$ranges_cols[$j][$k]] as $index => $plo) {

                                    $total_row = 0;
                                    //$Absent = 0;
                                    for ($l = 0; $l < count($plo_clo_mapping[$ranges_cols[$j][$k]][$index]); $l++) {
                                        foreach ($ObeSheetHeadQuery as $entry) {
                                            //                                            dd($entry);
                                            if ($entry->student_id == $student_id && $entry->offer_no_sno == $plo_clo_mapping[$ranges_cols[$j][$k]][$index][$l]) {
                                                $plo_total  += $entry->obtained_marks;
                                                $total_row += $entry->obtained_marks;

                                                if ($entry->student_id == $student_id &&  $entry->obtained_marks == null &&  $entry->sessional_exam_id == 7) {
                                                    $Absent[$entry->student_id] = $entry->offer_no_sno;
                                                }
                                                if ($entry->student_id == $student_id &&  $entry->obtained_marks == null &&  $entry->sessional_exam_id == 9) {
                                                    $Absent[$entry->student_id] = $entry->offer_no_sno;
                                                }
                                                $html .= '<td><span style="font-size:11.5px; font-weight:700;">' . $entry->obtained_marks . '</span></td>';
                                            }
                                        }
                                    }
                                    //                                     dd(count($ranges_cols[$j]));


                                    $per = ($total_row / $total_col[$index]) * 100;
                                    //                                 dd($total_col_plo);
                                    $msg = floor($per) < 50 ? 'N' : 'Y';

                                    if ($msg == 'N') {
                                        if (isset($clo_fail[$index])) {
                                            $clo_fail[$index] += 1;
                                        } else {
                                            $clo_fail[$index] = 1;
                                        }
                                    } else {
                                        if (isset($clo_pass[$index])) {
                                            $clo_pass[$index] += 1;
                                        } else {
                                            $clo_pass[$index] = 1;
                                        }
                                    }

                                    $color = floor($per) < 50 ? 'red' : 'black';
                                    if (isset($student_total[$student_id])) {
                                        $student_total[$student_id] += $total_row;
                                    } else {
                                        $student_total[$student_id] = $total_row;
                                    }

                                    $html .= '<th><span style="font-size:11.5px; font-weight:700;color:' . $color . '">' . $total_row . '</span></th>';


                                    $html .= '<th><span style="font-size:11.5px; font-weight:700;color:' . $color . '">' . floor($per) . '</span></th>';
                                    $html .= '<th><span style="font-size:11.5px; font-weight:700;color:' . $color . '">' . $msg . '</span></th>';
                                }

                                $per_plo = ($plo_total / $total_col_plo[$k]) * 100;
                                $color = floor($per_plo) < 50 ? 'red' : 'black';

                                $msg1 = floor($per_plo) < 50 ? 'N' : 'Y';
                                if ($k == 1 && $msg1 == 'N') {
                                    $value++;
                                }


                                if ($msg1 === 'N') {
                                    if (isset($plo_fail[$k])) {
                                        $plo_fail[$k] += 1;
                                    } else {
                                        $plo_fail[$k] = 1;
                                    }
                                } else {
                                    if (isset($plo_pass[$k])) {
                                        $plo_pass[$k] += 1;
                                    } else {
                                        $plo_pass[$k] = 1;
                                    }
                                }
                                $html .= '<th><span style="font-size:11.5px; font-weight:700;color:' . $color . '">' . floor($per_plo) . '</span></th>';
                                $html .= '<th><span style="font-size:11.5px; font-weight:700;color:' . $color . '">' . $msg1 . '</span></th>';
                            }
                        }
                        //                        $total_col_plo[$k] = 0;
                    }


                    $html .= '</tr></tbody></table>';
                    $html .= '<div style="page-break-inside:avoid;page-break-after:always"></div>';
                }
            }
            //            dd($html);


            for ($i = 0; $i < count($ranges_rows); $i++) {
                $html .= '<table class="table-container" border="1"><thead><tr><th style="font-size:11.5px !important;border-bottom:0px !important  ">Student ID</th>';
                $html .= "<th style='font-size:11.5px !important;border-bottom:0px !important;text-align:left !important '>Student Name</th><th style='font-size:11.5px !important;' colspan='2'>Grade Summary</th></tr>";
                $html .= "<tr><th style='font-size:11.5px !important;' colspan='2'></th>";
                $html .= "<th style='font-size:11.5px !important;'>Total Marks</th><th style='font-size:11.5px !important;'>Grade</th></tr></thead><tbody>";

                for ($j = 0; $j < count($ranges_cols); $j++) {
                    for ($m = 0; $m < count($ranges_rows[$i]); $m++) {
                        $student_id = $unique_student_ids[$ranges_rows[$i][$m]];
                        $student_name = DB::table('students_enrollment')->where('student_id', $student_id)->pluck('student_name')->first();
                        $html .= "<tr><td style='font-size:11.5px !important; '><b>" . $student_id . "</b></td>";
                        $html .= "<td style='font-size:11.5px !important;text-align:left !important '><b>" . $student_name . "</b></td>";

                        if (isCloseToNextGrade($student_total[$student_id], $classCodeCrieteriaZeroIndex)) {
                            $color = '#8B0000'; // Apply red color
                            $textDecoration = 'underline'; // Apply underline
                        } else {
                            $color = 'black'; // Default color
                            $textDecoration = 'none'; // Default style
                        }

                        $html .= "<td style='font-size:11.5px !important; text-align:center !important; color: $color; text-decoration: $textDecoration;'><b>" . round($student_total[$student_id]) . "</b></td>";

                        $total_marks = DB::table('courses')->where('course_id', $course_id)->pluck('total_marks')->first();
                        $obtain = round($student_total[$student_id]);
                        //                        if($obtain == 0)
                        //                        {
                        //                            $Absent++;
                        //                        }
                        $gpa = DB::select("SELECT GPA, GRADE,CLASS_CODE_ID
                FROM CLASS_CODE_GRADE_CRIETERIA
                WHERE '$obtain' / '$total_marks' * 100 BETWEEN MIN_GRADE AND MAX_GRADE
                AND CLASS_CODE_ID = (
                    SELECT CLASS_CODE_ID
                    FROM STUDENTS_ENROLLMENT
                    WHERE STUDENT_ID = '$student_id'
                )");

                        if (isset($gpa[0]->grade)) {
                            $class_code =  $gpa[0]->class_code_id;

                            $grade = $gpa[0]->grade;
                            if ($obtain == 0) {
                                $html .= "<td style='font-size:11.5px !important;text-align:center !important '><b>F</b></td>";
                            } else {
                                $html .= "<td style='font-size:11.5px !important;text-align:center !important '><b>" . $gpa[0]->grade . "</b></td>";
                            }
                        } else {
                            $grade = 'F';

                            $html .= "<td style='font-size:11.5px !important;text-align:center !important '><b>F</b></td>";
                        }

                        if (isset($students_with_grade[$grade])) {
                            if ($obtain != 0) {
                                $students_with_grade[$grade] += 1;
                            }
                            if ($obtain == 0) {
                                $students_with_grade['F'] += 1;
                            }
                        } else {
                            $students_with_grade[$grade] = 1;
                            if ($obtain == 0) {
                                $students_with_grade['F'] = 1;
                            }
                        }
                    }
                    $html .= '</tr>';
                }

                $html .= '</tbody></table>';
                $html .= '<div style="page-break-inside:avoid;page-break-after:always"></div>';
            }

            //            dd($html);


            ksort($students_with_grade);
            //            dd(1);
            $numStudents = array_values($students_with_grade);
            // dd($students_with_grade);
            // dd($students_with_grade);
            $maxCount = max($students_with_grade);
            //dd($students_with_grade);
            $grades_all = DB::table('class_code_grade_crieteria')->where('class_code_id', $class_code)->orderBy('min_grade', 'desc')->pluck('grade')->all();
            //            dd($grades_all);
            $height_chart = count($grades_all) * 40;

            $getClassCode = $unique_student_ids[0];
            // dd(1);
            $classCodeCrieteria = DB::select("SELECT *
                FROM CLASS_CODE_GRADE_CRIETERIA
                WHERE
                CLASS_CODE_ID = '$class_code'");
            //            dd($classCodeCrieteria);

            // dd($classCodeCrieteriaZeroIndex);
            //table
            $grades = array_keys($students_with_grade);
            //            dd($grades_all);
            // dd($grades);
            // $grades = [];
            // $students_with_grade = [];
            // foreach ($classCodeCrieteria as $gradeObject) {
            //     if (!in_array($gradeObject->grade, $grades)) {
            //         $grades[] = $gradeObject->grade;
            //         $students_with_grade[$gradeObject->grade] = 0;

            //     }
            // }
            // sort($grades);
            // // dd($columns_of_sheet);
            // usort($ObeSheetHeadQuery, function($a, $b) {
            //     return strtotime($a->exam_date) - strtotime($b->exam_date);
            // });
            // dd($grades);
            $fail = isset($students_with_grade['F']) ? $students_with_grade['F'] : 0;
            $pass = count($unique_student_ids) - intval($fail);
            $exclud = $fail - count($Absent);
            $html .= '<div class="grid-container">
            <div class="grid-item" style="width: 30%">
            <h3 style="  text-decoration: underline;"> Result Statistics: </h3>
                <p>Registered Students ' . count($unique_student_ids) . '</p>

                <p>Absent Students ' . count($Absent) . ' </p>

                <p>Fail Including
                    Absent Students ' . $fail . ' </p>

                <p>Fail Excluding
                    Absent Students ' . $exclud . ' </p>

                <p>Pass Students ' . $pass . '</p>

            </div>

            <div class="grid-item" tyle="width: 35%">
            <h3 style="width: 30% ;   text-decoration: underline;">  Grading Scheme:</h3>

                <table class="table-container1" border="1" >
                    <thead>
                        <th>From</th>
                        <th>To</th>
                        <th>Grade</th>
                        <th>GPA</th>
                    </thead>
                    <tbody>';
            foreach ($classCodeCrieteria as $ccc) {

                $html .= '<tr>
                                        <td>' . $ccc->min_grade . '</td>
                                        <td>' . $ccc->max_grade . '</td>
                                        <td>' . $ccc->grade . '</td>
                                        <td>' . $ccc->gpa . '</td>
                                    </tr>';
            }
            $html .= '</tbody>
                </table>
            </div>
             <div class="grid-item" tyle="width: 35%">
            <h3 style="width: 30% ;   text-decoration: underline;">  CLO & PLO Attainment (KPI 50%):</h3>

                <table class="table-container1" border="1" >
                    <thead>
                        <th>Outcome</th>
                        <th> NO. Stud Achieved</th>
                        <th>NO. Stud Not Achieved</th>

                    </thead>
                    <tbody>';
            foreach ($clo_pass as $index => $ccc) {
                $per = ($clo_pass[$index] / count($unique_student_ids)) * 100;
                $per1 = ($clo_fail[$index] / count($unique_student_ids)) * 100;

                $html .= '<tr>
                                        <td>' . $index . '</td>
                                        <td>' . $clo_pass[$index] . '(' . floor($per) . '%)</td>
                                        <td>' . $clo_fail[$index]  . '(' . floor($per1) . '%)</td>

                                    </tr>';
            }
            $index = 0;
            foreach ($plo_clo_mapping as $key => $ccc) {
                //                dd($plo_pass);
                $per = ($plo_pass[$index] / count($unique_student_ids)) * 100;
                $per1 = ($plo_fail[$index] / count($unique_student_ids)) * 100;

                $html .= '<tr>
                                        <td>' . $key . '</td>
                                        <td>' . $plo_pass[$index] . '(' . floor($per) . '%)</td>
                                        <td>' . $plo_fail[$index]  . '(' . floor($per1) . '%)</td>

                                    </tr>';
                $index++;
            }
            $html .= '</tbody>
                </table>
            </div>
        </div>';
            // dd(1);

            // dd( $height_chart);

            //        dd(count($students_with_grade));
            //        dd($height_chart);
            $html .= '<div class="chart" style="width:' . $height_chart . ' ">';
            $html .= '<h3 style="text-decoration: underline;"> Bar Graph: </h3>';
            $html .= '<div class="y-axis-label">Number of Students</div>'; // Add y-axis label

            // Loop through each grade and generate corresponding bar and label
            for ($i = 0; $i < count($grades_all); $i++) {
                //                dd($students_with_grade);
                $d_index = $students_with_grade[$grades_all[$i]] ?? 0;
                //                dd(   $d_index);
                $height = ($d_index / $maxCount) * 200; // Calculate bar height relative to the maximum count
                $left = 10 + $i * 50; // Set the horizontal position of the bar and label
                $lefts = $left + 15;
                $html .= '<div class="bar" style="height: ' .
                    $height .
                    'px; left: ' .
                    $left .
                    'px;">';

                // Check if the number of students is greater than zero
                if ($d_index  > 0) {
                    $html .= $d_index;
                }

                $html .= '</div>';
                $html .= '<div class="label" style="left: ' . $lefts . 'px;"><span style="text-align:center ">' . $grades_all[$i] . '</span></div>';
            }


            $html .= '</div>';
            $html .= '<div class="x-axis-title">Grades</div>';
            // dd($plo_clo_mapping);




            $data = [
                'pcv' => $html,
                // 'students' => $numStudents,
                // 'grades' => $grades,
                'programs' => $program_detail

                // 'percentage' => $percentage
            ];
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.obe_clo_plot_sheet', $data)->setPaper('a4', 'landscape');
            return $pdf->stream('OBE.pdf');
        } else {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.not_found_result')->setPaper('a4', 'landscape');

            return $pdf->stream('NonOBE.pdf');
        }
    }
    public function printObeSheetA4size(Request $request)
    {
        $offer_no = $request->offer_no;
        $course_id = $request->course_id;

        $active_offering = DB::table('active_offerings as ao')
            ->join('projects as pr', 'pr.project_id', '=', 'ao.project_id')
            ->join('faculties as f', 'f.faculty_id', '=', 'ao.faculty_id')
            ->join('programs as p', 'p.program_id', '=', 'ao.program_id')
            ->select('ao.*', 'f.faculty', 'p.program_name', 'pr.project')
            ->where('ao.offer_no', $offer_no)
            ->first();

        $course_name = DB::table('courses')
            ->select(DB::raw("course_code || ' ' || course_title as v_title, total_marks as v_total_marks"))
            ->where('course_id', function ($query) use ($offer_no) {
                $query->select('course_id')
                    ->from('course_offering_detail')
                    ->where('offer_no', $offer_no);
            })->first();

        $resultStatusQuery = DB::table('course_offering_detail')->select('result_status')->where('offer_no', $offer_no)->first();

        if ($resultStatusQuery->result_status == null) {
            $resultStatus = 'Pending';
        } else {
            $resultStatus = $resultStatusQuery->result_status;
        }


        $offer_types = $request->offer_type;
        $faculty = $active_offering->faculty;
        $course_title = $course_name->v_title;
        $lecturer = $active_offering->teacher;
        $project = $active_offering->project;
        $program = $active_offering->program_name;


        $getClassCodeId = DB::select("select class_code_id from course_offering_detail where offer_no = '$offer_no'");

        $class_code_id = $getClassCodeId[0]->class_code_id;

        $ObeSheet = DB::select("SELECT b.sno, a.student_id,
    (SELECT INITCAP(student_name) FROM students_enrollment WHERE student_id = a.student_id) AS student_name,
    a.offer_no, plo_outcomes, clo_outcomes, b.bloom_level, a.sub_activity,
    a.total_marks, a.obtained_marks, NVL(a.total_marks, 0) AS total_marks2,
    ROUND(NVL(a.obtained_marks, 0) / a.total_marks * 100) AS obtained_per,
    (SELECT per FROM sessional_exam_grade WHERE offer_no = a.offer_no AND student_id = a.student_id) AS Result_Per,
    (SELECT grade FROM sessional_exam_grade WHERE offer_no = a.offer_no AND student_id = a.student_id) AS Result_Grade
    FROM sessional_exams a, clo_plo_attainment b
    WHERE a.activity_rowid = b.activity_rowid
    AND a.offer_no = '$offer_no'
    --AND a.student_id in ('1223-2020','1968-2020','1924-2020')
    ORDER BY b.sno, student_name ASC
    ");


        if (!empty($ObeSheet)) {

            $std_id = $ObeSheet[0]->student_id;

            $ObeSheetHeadQuery = DB::select("SELECT b.sno, a.student_id,
    (SELECT INITCAP(student_name) FROM students_enrollment WHERE student_id = a.student_id) AS student_name,
    a.offer_no, plo_outcomes, clo_outcomes, b.bloom_level, a.sub_activity,
    a.total_marks, a.obtained_marks, NVL(a.total_marks, 0) AS total_marks2,
    ROUND(NVL(a.obtained_marks, 0) / a.total_marks * 100) AS obtained_per,
    (SELECT per FROM sessional_exam_grade WHERE offer_no = a.offer_no AND student_id = a.student_id) AS Result_Per,
    (SELECT grade FROM sessional_exam_grade WHERE offer_no = a.offer_no AND student_id = a.student_id) AS Result_Grade
    FROM sessional_exams a, clo_plo_attainment b
    WHERE a.activity_rowid = b.activity_rowid
    AND   a.student_id = '$std_id'
    AND a.offer_no = '$offer_no'
    ");

            $studentArray = [];
            $studentArray2 = [];
            $studentArrayHeader = [];
            $bloomLevels = [];

            //dd($ObeSheet);

            foreach ($ObeSheet as $row) {

                $studentId2 = $row->student_id;

                // Create an array for each student
                $student = [
                    'student_id' => $studentId2,
                    'student_name' => $row->student_name,
                    'offer_no' => $row->offer_no,
                    'plo_outcomes' => $row->plo_outcomes,
                    'clo_outcomes' => $row->clo_outcomes,
                    'bloom_level' => $row->bloom_level,
                    'activity' => $row->sub_activity,
                    'total_marks' => $row->total_marks,
                    'obtained_marks' => $row->obtained_marks,
                    'total_marks2' => $row->total_marks2,
                    'obtained_per' => $row->obtained_per,
                    'result_per' => $row->result_per,
                    'result_grade' => $row->result_grade,
                ];

                // Add the student array to the main array using plo_outcomes and clo_outcomes as keys
                $key = $row->plo_outcomes . '*' . $row->clo_outcomes;
                $studentArray2[$key][$studentId2] = $student;

                // Store bloom_level separately
                $bloomLevels[$key] = $row->bloom_level;
            }

            //dd($studentArray2);


            foreach ($ObeSheet as $row) {

                $studentId = $row->student_id;
                $plo = $row->plo_outcomes;
                $total_marks = $row->total_marks;
                $obtained_marks = $row->obtained_marks;
                $bloom_level = $row->bloom_level;

                // Create an array for each student
                $student = [
                    'student_id' => $studentId,
                    'student_name' => $row->student_name,
                    'offer_no' => $row->offer_no,
                    'plo_outcomes' => $row->plo_outcomes,
                    'clo_outcomes' => $row->clo_outcomes,
                    'bloom_level' => $row->bloom_level,
                    'activity' => $row->sub_activity,
                    'total_marks' => $row->total_marks,
                    'obtained_marks' => $row->obtained_marks,
                    'total_marks2' => $row->total_marks2,
                    'obtained_per' => $row->obtained_per,
                    'result_per' => $row->result_per,
                    'result_grade' => $row->result_grade,
                ];

                $studentArray[$studentId]['student_name'] = $student['student_name'];
                $studentArray[$studentId]['student_id'] = $studentId;
                //$studentArray[$studentId]['plo_outcomes'][$plo] = [];

                $studentArray[$studentId]['total_marks'][$plo][] = $total_marks;
                $studentArray[$studentId]['obtained_marks'][$plo][] = $obtained_marks;
                $studentArray[$studentId]['bloom_level'][$plo] = $bloom_level;
            }


            foreach ($ObeSheetHeadQuery as $row) {

                $studentId = $row->student_id;
                $plo = $row->plo_outcomes;
                $total_marks = $row->total_marks;
                $obtained_marks = $row->obtained_marks;
                $bloom_level = $row->bloom_level;

                // Create an array for each student
                $student = [
                    'student_id' => $studentId,
                    'student_name' => $row->student_name,
                    'offer_no' => $row->offer_no,
                    'plo_outcomes' => $row->plo_outcomes,
                    'clo_outcomes' => $row->clo_outcomes,
                    'bloom_level' => $row->bloom_level,
                    'activity' => $row->sub_activity,
                    'total_marks' => $row->total_marks,
                    'obtained_marks' => $row->obtained_marks,
                    'total_marks2' => $row->total_marks2,
                    'obtained_per' => $row->obtained_per,
                    'result_per' => $row->result_per,
                    'result_grade' => $row->result_grade,
                ];

                $studentArrayHeader[$studentId]['student_name'] = $student['student_name'];
                $studentArrayHeader[$studentId]['student_id'] = $studentId;
                //$studentArray[$studentId]['plo_outcomes'][$plo] = [];

                $studentArrayHeader[$studentId]['total_marks'][$plo][] = $total_marks;
                $studentArrayHeader[$studentId]['obtained_marks'][$plo][] = $obtained_marks;
                $studentArrayHeader[$studentId]['bloom_level'][$plo] = $bloom_level;
            }

            //dd($studentArrayHeader);

            $result_status = DB::select("select nvl(Result_Status,'Pending')  as Result_Status from course_offering_detail where offer_no='$offer_no'");

            // set document information
            PDF::SetAuthor('HAMDARD UNIVERSITY');
            PDF::SetTitle('Semester Exam Sheet -' . $offer_types);
            PDF::SetSubject('Semester Exam Sheet');
            PDF::SetKeywords('TCPDF, PDF, example, test, guide');

            // remove default header/footer
            PDF::setPrintHeader(false);
            PDF::setPrintFooter(false);

            // set default monospaced font
            // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

            // set margins
            PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

            // set auto page breaks
            PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

            // set image scale factor
            PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

            // Set the page orientation to landscape
            PDF::SetPageOrientation('L');

            // ---------------------------------------------------------

            // set font
            //PDF::SetFont('times', 20);

            // add a page
            PDF::AddPage();

            // set some text to print
            $image = public_path("/hr_emp_official_image/avatar.png");

            $img_base64_encoded = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
            $imageContent = file_get_contents($img_base64_encoded);
            $path = tempnam(sys_get_temp_dir(), 'prefix');

            file_put_contents($path, $imageContent);

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(2, 3, "Date: ");

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(23, 3, date('d-M-y'));

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(2, 8, "Offer No: ");

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(23, 8, $offer_no);

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(2, 13, "Campus");

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(23, 13, $project);

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(2, 18, "Program");

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(23, 18, $program);

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text('220%', 6, $course_title);

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text('240%', 11, 'By');

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text('232%', 16, $lecturer);

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(2, 23, "Result Status:");

            PDF::SetFont('helvetica', 'B', 9);
            PDF::Text(23, 23, $result_status[0]->result_status);

            $logo = public_path("/assets/images/hu_emp_profile.jpg");

            PDF::Image($logo, 85, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

            // get the current page break margin
            $bMargin = PDF::getBreakMargin();

            $auto_page_break = PDF::getAutoPageBreak();

            PDF::SetAutoPageBreak(false, 0);

            $img_file = public_path("/assets/images/logo-hu-20.jpg");

            //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
            PDF::Image($img_file, 60, 35, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

            PDF::SetAutoPageBreak($auto_page_break, $bMargin);

            PDF::setPageMark();

            PDF::SetFont('helvetica', 'B', 23);
            PDF::Text(98, 3, "HAMDARD UNIVERSITY");

            PDF::SetFont('helvetica', '', 10);
            PDF::Text(108, 13, $faculty);

            PDF::SetFont('helvetica', '', 10);
            PDF::Text(110, 18, "Semester Exam Sheet - " . $offer_types);


            $record = '<table style="border-collapse:collapse;" cellspacing="0" style="font-size:9px;">
         <tr>
            <td style="width:155pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt" colspan="2" rowspan="4" bgcolor="#F4F4F4">
            <strong style="font-size: 14px;">Assessment Result Sheet</strong><br><br>
            Semester: ' . $offer_types . ' <br>
            Offer No:  ' . $offer_no . ' <br>
            Result Status: ' . $resultStatus . '
            </td>';


            foreach ($studentArrayHeader as $key => $totRow) {
                foreach ($totRow['total_marks'] as $key => $ploRow) {
                    $ploCloumnCount = 5 + count($ploRow);
                    $record .= '<td style="width:158pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-right-style:solid;border-right-width:1pt" colspan="' . $ploCloumnCount . '" bgcolor="#F4F4F4"><strong>' . $key . '</strong></td>';
                }
            }

            $record .= '<td style="width:54pt;border-top-style:solid;border-top-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt" colspan="2" rowspan="3" bgcolor="#CCCCCC">Grade Summary</td>
         </tr>
         <tr>';


            foreach ($studentArrayHeader as $key => $totRow) {
                $c = 1;
                foreach ($totRow['total_marks'] as $key => $ploRow) {
                    $cloCloumnCount = 3 + count($ploRow);
                    $record .= '<td style="width:113pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt" colspan="' . $cloCloumnCount . '" bgcolor="#FFFFFF"><strong>CLO-' . $c . '</strong></td>
                            <td style="width:45pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt;text-align:center;line-height:30px" colspan="2" rowspan="0" bgcolor="#F4F4F4"><strong>KPI (50%)</strong></td>';
                    $c++;
                }
            }

            $record .= '</tr>
                    <tr>';


            $bloomLevelName = [];
            foreach ($bloomLevels as $key => $value) {
                $domainId = DB::select("select * from TAXONOMY_DOMAIN where domain_id = '$value' ");

                $bloomLevelName[] = $domainId[0]->domain_id . ' - ' . $domainId[0]->domain;
            }


            $b = 0;
            foreach ($totRow['total_marks'] as $ploRow) {
                $bloomCloumnCount = 3 + count($ploRow);
                $record .= '<td style="width:113pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-right-style:solid;border-right-width:1pt" colspan="' . $bloomCloumnCount . '" bgcolor="#FFFFFF"><strong>' . $bloomLevelName[$b] . '</strong></td>
<td style="width:45pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt" bgcolor="#FFFFFF"></td>';
                $b++;
            }

            $record .= '</tr>
         <tr>';


            foreach ($studentArrayHeader as $key => $totRow) {
                foreach ($totRow['total_marks'] as $key => $ploRow) {
                    $m = 0;
                    foreach ($ploRow as $pr) {
                        $record .= '<td style="width:20pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt" bgcolor="#FFFFFF"></td>';
                        $m++;
                    }

                    $record .= '<td style="width:22pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt" bgcolor="#CCCCCC"><strong>Tot</strong></td>
            <td style="width:45pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt" colspan="2" bgcolor="#CCCCCC"><strong>KPI (50%)</strong></td>
            <td style="width:45pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt;text-align:center;" colspan="2" bgcolor="#F4F4F4"><strong></strong></td>';
                }
            }

            $record .= '<td style="width:27pt;border-top-style:solid;border-top-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt" rowspan="2" bgcolor="#CCCCCC"><strong>Total Marks</strong></td>
            <td style="width:27pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt" rowspan="2" bgcolor="#CCCCCC"><strong>Grade</strong></td>
        </tr>
         <tr>';


            $record .= '<td style="width:45pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt" bgcolor="#F4F4F4"><strong>Student ID</strong></td>
            <td style="width:110pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt" bgcolor="#F4F4F4"><strong>Student Name</strong></td>';


            foreach ($studentArrayHeader as $key => $totRow) {
                foreach ($totRow['total_marks'] as $key => $ploRow) {
                    $m = 0;
                    $totalMarks = 0;
                    foreach ($ploRow as $pr) {
                        $record .= '<td style="width:20pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt" bgcolor="#F4F4F4">' . $ploRow[$m] . '</td>';

                        $totalMarks += $ploRow[$m];
                        $m++;
                    }

                    $record .= '<td style="width:23pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt" bgcolor="#CCCCCC"><strong>' . $totalMarks . '</strong></td>
            <td style="width:22pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt" bgcolor="#CCCCCC"><strong>%</strong></td>
            <td style="width:23pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt" bgcolor="#CCCCCC"><strong>CLO</strong></td>
            <td style="width:22pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt" bgcolor="#F4F4F4"><strong>%</strong></td>
            <td style="width:23pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt" bgcolor="#F4F4F4"><strong>PLO</strong></td>';
                }
            }

            $record .= '</tr>';

            $stdGrade = [];
            foreach ($studentArray as $key => $totRow) {

                $student_id = $totRow['student_id'];
                $student_name = $totRow['student_name'];


                $record .= '<tr><td style="width:45pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt" bgcolor="">' . $student_id . '</td>
            <td style="width:110pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt" bgcolor="">' . $student_name . '</td>';

                /* Foreach to get Total Marks */
                $totalMarkss = [];  // Initialize as an empty array
                foreach ($totRow['total_marks'] as $key => $ploRows) {
                    $tM = 0;
                    foreach ($ploRows as $pr) {
                        $tM += $pr;
                    }
                    $totalMarkss[] = $tM;
                }
                /* Foreach to get Total Marks */


                $percentage = 0;
                $grandTotalObtainedMarks = 0;
                $mp = 0;
                foreach ($totRow['obtained_marks'] as $key => $ploRow) {
                    $m = 0;
                    $totalObtainedMarks = 0;
                    foreach ($ploRow as $pr) {
                        $totalObtainedMarks += $ploRow[$m];
                        $grandTotalObtainedMarks += $ploRow[$m];

                        $percentage = round($totalObtainedMarks / $totalMarkss[$mp] * 100);
                        //$percentage = $totalObtainedMarks/$totalMarkss[$mp]*100;

                        if ($percentage > 50) {
                            $outCome = 'Y';
                            $style = 'color:#000';
                        } else {
                            $outCome = 'N';
                            $style = 'color:red';
                        }


                        $record .= '<td style="width:20pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt; " bgcolor="#FFFFFF">' . $ploRow[$m] . '</td>';


                        $gradeQuery = DB::select("SELECT grade
        FROM class_code_grade_crieteria
        WHERE '$grandTotalObtainedMarks' BETWEEN min_grade AND max_grade
        AND class_code_id = '$class_code_id' ");
                        $finalGrade = $gradeQuery[0]->grade;

                        $m++;
                    }

                    $record .= '<td style="width:23pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt; ' . $style . '" bgcolor="">' . $totalObtainedMarks . '</td>
            <td style="width:22pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt; ' . $style . '" bgcolor="">' . $percentage . '</td>
            <td style="width:23pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt; ' . $style . '" bgcolor="">' . $outCome . '</td>
            <td style="width:22pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt; ' . $style . '" bgcolor="#F4F4F4">' . $percentage . '</td>
            <td style="width:23pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt; ' . $style . '" bgcolor="#F4F4F4">' . $outCome . '</td>';

                    $mp++;
                }

                $stdGrade[] = [
                    'student_id' => $student_id,
                    'grade' => $gradeQuery[0]->grade,
                ];

                $record .= '<td style="width:27pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt" bgcolor="#CCCCCC">' . round($grandTotalObtainedMarks) . '</td>
                   <td style="width:27pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt" bgcolor="#CCCCCC">' . $finalGrade . '</td>
            </tr>';
            }

            $record .= '</table>';

            //        echo $record;
            //        exit;

            PDF::writeHTMLCell(420, 85, 2, 35, $record, 0, 0, 0, true, '', true);



            PDF::AddPage();
            //PDF::AddPage();



            $getClassCode = $ObeSheet[0]->student_id;

            $classCodeCrieteria = DB::select("SELECT *
FROM CLASS_CODE_GRADE_CRIETERIA
WHERE
 CLASS_CODE_ID = (
    SELECT CLASS_CODE_ID
    FROM STUDENTS_ENROLLMENT
    WHERE STUDENT_ID = '$getClassCode'
)");

            //dd($classCodeCrieteria);

            // Initialize an empty associative array to store the counts
            $gradeCounts = [];

            // Iterate through the gradesArray and count occurrences
            foreach ($stdGrade as $entry) {
                $grade = $entry['grade'];
                if (isset($gradeCounts[$grade])) {
                    $gradeCounts[$grade]++;
                } else {
                    $gradeCounts[$grade] = 1;
                }
            }

            // Transform the associative array into the desired format
            $chartData = [];
            foreach ($gradeCounts as $grade => $count) {
                $chartData[] = ['label' => $grade, 'value' => $count, 'color' => array(0, 128, 0)];
            }


            // Data for the bar chart
            $data = [
                ['label' => 'A', 'value' => 3, 'color' => array(0, 128, 255)], // Blue
                ['label' => 'B+', 'value' => 2, 'color' => array(255, 0, 0)], // Red
                ['label' => 'A-', 'value' => 1, 'color' => array(0, 255, 0)], // Green
            ];

            // Set the starting position for the chart
            $startX = 20;
            $startY = 50;
            $barWidth = 10;
            $barSpacing = 5;

            // Loop through the data and draw bars
            foreach ($chartData as $bar) {
                $label = $bar['label'];
                $value = $bar['value'];
                $color = $bar['color'];

                // Calculate bar height proportional to the value
                $barHeight = $value * 10;

                // Set the fill color
                PDF::SetFillColor($color[0], $color[1], $color[2]);

                // Draw the bar
                PDF::Rect($startX, $startY - $barHeight, $barWidth, $barHeight, 'F');

                //dd($startX, $startY, $barWidth, $barHeight);
                // Add label above the bar
                //PDF::SetXY($startX, $startY - $barHeight - 10);
                PDF::SetXY($startX, $startY - $barHeight / 2);
                PDF::Cell($barWidth, 10, $value, 0, 0, 'C');


                // Add label below the bar
                PDF::SetXY($startX - $barWidth / 2, $startY);
                PDF::Cell($barWidth, 10, $label, 0, 0, 'C');

                // Move to the next bar position
                $startX += $barWidth + $barSpacing;
            }

            //dd($gradeCounts, $gradeCounts['F'], count($stdGrade));

            $totalStudent = count($stdGrade);
            $failStudent = $gradeCounts['F'];
            $passStudent = count($stdGrade) - $gradeCounts['F'];


            $stats = '<table border="1" cellspacing="0" cellpadding="2" style="font-size: 10px; text-align: center; width: 200px">
                        <tr>
                            <td colspan="2"><strong>Result Statistics</strong></td>
                        </tr>
                        <tr>
                            <td width="80%" style="text-align: left;">Registered Students</td>
                            <td width="20%">' . $totalStudent . '</td>
                        </tr>
                        <tr>
                            <td style="text-align: left;">Absent In Final Exam</td>
                            <td>0</td>
                        </tr>
                        <tr>
                            <td style="text-align: left;">Fail Including Absent Students</td>
                            <td>' . $failStudent . '</td>
                        </tr>
                        <tr>
                            <td style="text-align: left;">Fail Excluding Absent Students</td>
                            <td>' . $failStudent . '</td>
                        </tr>
                        <tr>
                            <td style="text-align: left;">Pass Students</td>
                            <td>' . $passStudent . '</td>
                        </tr>';

            $stats .= '</table>';

            PDF::writeHTMLCell(80, 85, 150, 5, $stats, 0, 0, 0, true, '', true);


            $midterm = '<table border="1" cellspacing="0" cellpadding="2" style="font-size: 10px; text-align: center;">
                        <tr>
                            <td colspan="4"><strong>Grading Scheme</strong></td>
                        </tr>
                        <tr>
                            <td><strong>From</strong></td>
                            <td><strong>To</strong></td>
                            <td><strong>Grade</strong></td>
                            <td><strong>GPA</strong></td>
                        </tr>';

            foreach ($classCodeCrieteria as $ccc) {

                $midterm .= '<tr>
                            <td>' . $ccc->min_grade . '</td>
                            <td>' . $ccc->max_grade . '</td>
                            <td>' . $ccc->grade . '</td>
                            <td>' . $ccc->gpa . '</td>
                        </tr>';
            }

            $midterm .= '</table>';

            PDF::writeHTMLCell(80, 85, 212, 5, $midterm, 0, 0, 0, true, '', true);
            //   writeHTMLCell($w,  $h, $x,  $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)



            // ---------------------------------------------------------

            //Close and output PDF document
            PDF::Output('Student Attendance Percentage ' . $offer_types . '.pdf', 'I');
        } else {
            //Close and output PDF document
            PDF::Output('Student Attendance Percentage ' . $offer_types . '.pdf', 'I');
        }



        //============================================================+
        // END OF FILE
        //============================================================+
    }

    public function printObeSheetLegalSize(Request $request)
    {
        $offer_no = $request->offer_no;
        $course_id = $request->course_id;

        $active_offering = DB::table('active_offerings as ao')
            ->join('projects as pr', 'pr.project_id', '=', 'ao.project_id')
            ->join('faculties as f', 'f.faculty_id', '=', 'ao.faculty_id')
            ->join('programs as p', 'p.program_id', '=', 'ao.program_id')
            ->select('ao.*', 'f.faculty', 'p.program_name', 'pr.project')
            ->where('ao.offer_no', $offer_no)
            ->first();

        $course_name = DB::table('courses')
            ->select(DB::raw("course_code || ' ' || course_title as v_title, total_marks as v_total_marks"))
            ->where('course_id', function ($query) use ($offer_no) {
                $query->select('course_id')
                    ->from('course_offering_detail')
                    ->where('offer_no', $offer_no);
            })->first();

        $offer_types = $request->offer_type;
        $faculty = $active_offering->faculty;
        $course_title = $course_name->v_title;
        $lecturer = $active_offering->teacher;
        $project = $active_offering->project;
        $program = $active_offering->program_name;

        $nonObeSheet = DB::select("select student_id,
 (select roll_no from students_enrollment where student_id=a.student_id) as roll_no,
 (select gr_no from students_enrollment where student_id=a.student_id) as Gr_no,
 (select credit_hrs from courses where course_id=a.course_id) Credit_hrs,
 SESSIONAL_EXAM_ID,
 (select EXAM_TITLE from sessional_exam_types where sessional_exam_id=a.sessional_exam_id)||chr(10)||sub_activity Exam_Name,
 obtained_marks,
 total_marks,
 total_marks as  total_marks_for_sum,
 decode(sign(7-sessional_exam_id),1,obtained_marks,-1,obtained_marks) Mid,
 decode(sign(7-sessional_exam_id),1,total_marks,-1,total_marks) Mid_Total,
 decode(sign(7-sessional_exam_id),0,obtained_marks) Final,
 decode(sign(7-sessional_exam_id),0,total_marks) Final_Total,
 exam_date,
 (select nvl(Result_Status,'Pending') from course_offering_detail where offer_no=a.offer_no) as Result_Status,
 (select mid_attendance_status from student_course_Registeration where student_id=a.student_id and offer_no=a.offer_no) as mid_attendance_Status,
 (select final_attendance_status from student_course_Registeration where student_id=a.student_id and offer_no=a.offer_no) as Final_Attendance_Status,
 (select  round(P+A)||'-'||P||'-'||per from individual_std_attendance_per where student_id=a.student_id and offer_no=a.offer_no)  as  Attend_percentage
 from sessional_exams a
 where   offer_no = '$offer_no'");

        $result_status = DB::select("select nvl(Result_Status,'Pending')  as Result_Status from course_offering_detail where offer_no='$offer_no'");

        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Semester Exam Sheet -' . $offer_types);
        PDF::SetSubject('Semester Exam Sheet');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // Set the page orientation to landscape
        PDF::SetPageOrientation('L');

        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        $image = public_path("/hr_emp_official_image/avatar.png");

        $img_base64_encoded = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
        $imageContent = file_get_contents($img_base64_encoded);
        $path = tempnam(sys_get_temp_dir(), 'prefix');

        file_put_contents($path, $imageContent);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 3, "Date: ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(23, 3, date('d-M-y'));

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 8, "Offer No: ");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(23, 8, $offer_no);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 13, "Campus");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(23, 13, $project);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 18, "Program");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(23, 18, $program);

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text('220%', 6, $course_title);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text('240%', 11, 'By');

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text('232%', 16, $lecturer);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 23, "Result Status:");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(23, 23, $result_status[0]->result_status);

        $logo = public_path("/assets/images/hu_emp_profile.jpg");

        PDF::Image($logo, 85, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        $img_file = public_path("/assets/images/logo-hu-20.jpg");

        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 60, 35, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        PDF::SetFont('helvetica', 'B', 23);
        PDF::Text(98, 3, "HAMDARD UNIVERSITY");

        PDF::SetFont('helvetica', '', 10);
        PDF::Text(108, 13, $faculty);

        PDF::SetFont('helvetica', '', 10);
        PDF::Text(110, 18, "Semester Exam Sheet - " . $offer_types);

        $record = '<table border="1" cellspacing="0" cellpadding="0" style="font-size: 10px; text-align: center;">
                        <tr>
                            <td rowspan="2" width="2%"><strong>SNo</strong></td>
                            <td rowspan="2" width="6%"><strong>Student ID</strong></td>
                            <td rowspan="2" width="20%"><strong>Student Name</strong></td>
                            <td width="6%"><strong>Grade Summary</strong></td>
                        </tr>
                        <tr>
                            <td><table border="1" width="100%">
                                    <tr>
                                        <td><strong>Total Mark</strong> <br></td>
                                        <td><strong>Grade</strong> <br></td>
                                    </tr>
                                </table></td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>938-2022</td>
                            <td>Maryam Anwar Arain</td>
                            <td><table border="1" width="100%">
                                    <tr>
                                        <td>-</td>
                                        <td>-</td>
                                    </tr>
                                </table></td>
                        </tr>
                    </table>';

        PDF::writeHTMLCell(420, 85, 2, 35, $record, 0, 0, 0, true, '', true);

        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('Student Attendance Percentage ' . $offer_types . '.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+
    }

    public function printCQIForm(Request $request)
    {
        $offer_no = $request->offer_no;
        $course_id = $request->course_id;

        $active_offering = DB::table('all_offerings as ao')
            ->join('projects as pr', 'pr.project_id', '=', 'ao.project_id')
            ->join('faculties as f', 'f.faculty_id', '=', 'ao.faculty_id')
            ->join('programs as p', 'p.program_id', '=', 'ao.program_id')
            ->select('ao.*', 'f.faculty', 'p.program_name', 'pr.project')
            ->where('ao.offer_no', $offer_no)
            ->first();

        $course_name = DB::table('courses')
            ->select(DB::raw("course_code || ' ' || course_title as v_title, total_marks as v_total_marks"))
            ->where('course_id', function ($query) use ($offer_no) {
                $query->select('course_id')
                    ->from('course_offering_detail')
                    ->where('offer_no', $offer_no);
            })->first();


        $cqi = DB::table('course_offering_detail')->select('*')->where('offer_no', $offer_no)->where('course_id', $course_id)->first();

        $offer_types = $request->offer_type;
        $faculty = $active_offering->faculty;
        $course_title = $course_name->v_title;
        $lecturer = $active_offering->teacher;
        $project = $active_offering->project;
        $program = $active_offering->program_name;

        $result_status = DB::select("select nvl(Result_Status,'Pending')  as Result_Status from course_offering_detail where offer_no='$offer_no'");

        $course_result = DB::select("select Grade,round(count(*)) total from sessional_exam_grade where offer_no='$offer_no' group by grade");

        $clo_query = DB::select("SELECT
    clo_outcomes outcome,
    COUNT(decode(sign(obtained_per - 50), - 1, 1)) not_achieved,
    (
        SELECT
            co_description
        FROM
            course_outcomes
        WHERE
                course_id = a.course_id
            AND co_id = a.clo_outcomes
    ) AS clo_description,
    (
        SELECT
            remarks
        FROM
            offer_no_cqi
        WHERE
                course_id = a.course_id
            AND co_id = a.clo_outcomes
            AND offer_no = '$offer_no'
    ) AS remarks
FROM
    batchstd_wise_courses_clo_outcomes a
WHERE
    offer_no = '$offer_no'
GROUP BY
    clo_outcomes,
    course_id
ORDER BY
    outcome ASC");


        $plo_query = DB::select("SELECT
    plo_outcomes                                                    outcome,
    COUNT(decode(sign(obtained_per - 50), - 1, 1))                   not_achieved,
    (
        SELECT
            remarks
        FROM
            offer_no_cqi
        WHERE
                course_id = a.course_id
            AND co_id = a.plo_outcomes
            AND offer_no = '$offer_no'
    )                                                               AS remarks
FROM
    batchstd_wise_courses_plo_outcomes a
WHERE
    offer_no = '$offer_no'
GROUP BY
    plo_outcomes,
    course_id
ORDER BY
    outcome ASC");

        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('COURSE CONTINUAL QUALITY IMPROVEMENT (CQI) FORM');
        PDF::SetSubject('COURSE CONTINUAL QUALITY IMPROVEMENT (CQI) FORM');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // Set the page orientation to landscape
        PDF::SetPageOrientation('L');

        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        $image = public_path("/hr_emp_official_image/avatar.png");

        $img_base64_encoded = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
        $imageContent = file_get_contents($img_base64_encoded);
        $path = tempnam(sys_get_temp_dir(), 'prefix');

        file_put_contents($path, $imageContent);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 3, "Date: ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(23, 3, date('d-M-y'));

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 8, "Offer No: ");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(23, 8, $offer_no);


        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 13, "Campus");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(23, 13, $project);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 18, "Program");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(23, 18, $program);


        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text('220%', 6, $course_title);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text('240%', 11, 'By');

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text('232%', 16, $lecturer);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 23, "Result Status:");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(23, 23, $result_status[0]->result_status);

        $logo = public_path("/assets/images/hu_emp_profile.jpg");

        PDF::Image($logo, 85, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);


        $img_file = public_path("/assets/images/logo-hu-20.jpg");

        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 60, 35, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        PDF::SetFont('helvetica', 'B', 23);
        PDF::Text(98, 3, "HAMDARD UNIVERSITY");

        PDF::SetFont('helvetica', '', 10);
        PDF::Text(108, 13, $faculty);

        PDF::SetFont('helvetica', '', 10);
        PDF::Text(115, 18, "Semester Exam Sheet - " . $offer_types);

        $regStd = 0;
        foreach ($course_result as $cr) {
            $regStd += $cr->total;
        }

        if ($regStd != 0) {
            $record = '<table border="1" cellspacing="0" cellpadding="3" style="font-size: 10px;">
                        <tr>
                            <td colspan="2"><strong>COURSE RESULT</strong></td>
                        </tr>
                        <tr>
                            <td width="10%"><table border="1" cellspacing="0" cellpadding="3" style="text-align: center">
                                    <tr>
                                        <td>Number of Students Registered<br>' . $regStd . '</td>
                                    </tr>
                                </table>
                            </td>
                            <td><table border="1" cellspacing="0" cellpadding="3" style="text-align: center">
                                    <tr>';

            foreach ($course_result as $cr) {
                $record .= '<td>' . $cr->grade . '<br>' . $cr->total . '<br>(' . round($cr->total / $regStd * 100) . ' %)</td>';
            }

            $record .= '</tr>
                                </table></td>
                        </tr>
                        <tr>
                            <td width="10%"><table border="1" cellspacing="0" cellpadding="3" style="text-align: center">
                                    <tr>
                                        <td>Reason(s) if F\'s percentage is more than 20</td>
                                    </tr>
                                </table>
                            </td>
                            <td>' . $cqi->comment_fgrade . '</td>
                        </tr>
                    </table>';

            PDF::writeHTMLCell(290, 85, 2, 35, $record, 0, 0, 0, true, '', true);
        }

        $record2 = '<table border="1" cellspacing="0" cellpadding="3" style="font-size: 10px;">
                        <tr>
                            <td colspan="5"><strong>CLO & PLO Attainment (KPI 50%)</strong></td>
                        </tr>
                        <tr>
                            <td width="5%"><strong>Outcome</strong></td>
                            <td width="8%"><strong>No. of Students Achieved</strong></td>
                            <td width="8%"><strong>No. of Students Not Achieved</strong></td>
                            <td width="40%"><strong>Outcome<br> Description</strong></td>
                            <td width="39%"><strong>Remarks<br> If CLO / PLO not achieved</strong></td>
                        </tr>';

        foreach ($clo_query as $item) {
            $record2 .= '<tr>
                            <td>' . $item->outcome . '</td>
                            <td>' . $item->not_achieved . '</td>
                            <td>' . $item->not_achieved . '</td>
                            <td>' . $item->clo_description . '</td>
                            <td>' . $item->remarks . '</td>
                        </tr>';
        }

        foreach ($plo_query as $item) {
            $record2 .= '<tr>
                            <td>' . $item->outcome . '</td>
                            <td>' . $item->not_achieved . '</td>
                            <td>' . $item->not_achieved . '</td>
                            <td></td>
                            <td>' . $item->remarks . '</td>
                        </tr>';
        }

        $record2 .= '</table>';

        PDF::writeHTMLCell(290, 85, 2, 75, $record2, 0, 0, 0, true, '', true);

        $record3 = '<table border="1" cellspacing="0" cellpadding="3" style="font-size: 10px;">
                        <tr>
                            <td colspan="2"><strong>COMMENTS</strong></td>
                        </tr>
                        <tr>
                            <td>1. Explain how you incorporated suggestions by previous teacher. If any suggestion was not
considered, then please justify.</td>
                            <td>2. Suggest any changes for future delivery of the course to improve student\'s performance.</td>
                        </tr>
                        <tr>
                            <td>' . $cqi->previous_cqi_action_taken . '</td>
                            <td>' . $cqi->suggestion_for_further_cqi . '</td>
                        </tr>
                    </table>';

        PDF::writeHTMLCell(290, 85, 2, 140, $record3, 0, 0, 0, true, '', true);

        $record4 = '<table border="0" cellspacing="0" cellpadding="3" style="font-size: 10px; text-align: center">
                        <tr>
                            <td><table border="0" cellspacing="0" cellpadding="3" >
                            <tr><td width="15%">Name &<br>Designation:</td>
                            <td width="40%">_______________________________<br>(Course Instructor)</td>
                            <td width="15%">Signature<br>with date:</td>
                            <td width="30%">________________________</td></tr>
</table></td>
                            <td><table border="0" cellspacing="0" cellpadding="3" >
                            <tr><td width="15%">Name &<br>Designation:</td>
                            <td width="40%">_______________________________<br>(Course Instructor)</td>
                            <td width="15%">Signature<br>with date:</td>
                            <td width="30%">________________________</td></tr>
</table></td>
                        </tr>
                    </table>';

        PDF::writeHTMLCell(290, 85, 2, 175, $record4, 0, 0, 0, true, '', true);

        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('Student Attendance Percentage ' . $offer_types . '.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+
    }

    public function printCourseProfile(Request $request)
    {
        $user = Session::get('userinfo');

        $course_id = $request->course_id;
        $offer_no = $request->offer_no;

        $project = DB::select(" SELECT PROJECT FROM PROJECTS   WHERE PROJECT_ID = '$user->project_id'  ");
        $fac = DB::select("SELECT FACULTY FROM FACULTIES   WHERE FACULTY_ID =  '$user->faculty_id'  ");


        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Print Course Profile');
        PDF::SetSubject('Print Course Profile');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // Set the page orientation to landscape
        PDF::SetPageOrientation('p');

        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        $image = public_path("/hr_emp_official_image/avatar.png");

        $img_base64_encoded = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
        $imageContent = file_get_contents($img_base64_encoded);
        $path = tempnam(sys_get_temp_dir(), 'prefix');

        file_put_contents($path, $imageContent);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 3, "Date: ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(10, 3, date('d-M-y D H:i A'));

        $name_email = DB::select("SELECT EMP_NAME , OFFICIAL_EMAIL  FROM EMPLOYEES   WHERE EMP_ID =
                                                         (SELECT EMP_ID FROM COURSE_OFFERING_DETAIL   WHERE OFFER_NO =  '$request->offer_no') ");

        $course_detail = DB::select("select
 COURSE_ID,
 COURSE_TITLE||' ('||credit_hrs||' CH)' as COURSE_TITLE,
 CREDIT_HRS,
 COURSE_TYPE,
 COURSE_DESCRIPTION,
 COURSE_STATUS,
 FACULTY_ID,
 COURSE_CODE,
 COURSE_OBJECTIVES,
 COURSE_TOPICS,
 RECOMENDED_BOOKS,
 DELIVERY_METHODS,
 ASSESSMENT_METHODS,
 CONTACT_HRS
 from courses a
 where course_id='$course_id'");
        //dd($course_detail);

        $col_query = DB::select("select co_id,co_description,course_id as course_id1,
  PO1DOMAINID,
  PO2DOMAINID,
  PO3DOMAINID,
  PO4DOMAINID,
  PO5DOMAINID,
  PO6DOMAINID,
  PO7DOMAINID,
  PO8DOMAINID,
  PO9DOMAINID,
  PO10DOMAINID,
  PO11DOMAINID,
  PO12DOMAINID,
  PO13DOMAINID,
  PO14DOMAINID,
  PO15DOMAINID
 from course_outcomes
 where course_id='$course_id'");
        //dd($col_query);

        $prereq_course = DB::select(" SELECT
     cr.PREREQUISITE_COURSE_ID,
     (SELECT COURSE_TITLE || ' (' || CREDIT_HRS || ' CH)' FROM COURSES WHERE COURSE_ID = cr.PREREQUISITE_COURSE_ID ) AS pre_course
 FROM
    COURSE_PREREQUISITE  cr
 WHERE
    COURSE_ID = '$course_id'");


        $lecture = DB::select("select * from course_outline
 where course_id='$course_id' order by week_no");

        $logo = public_path("/assets/images/hu_emp_profile.jpg");

        PDF::Image($logo, 51, 1, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        $img_file = public_path("/assets/images/logo-hu-20.jpg");

        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 25, 45, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();


        PDF::SetFont('helvetica', 'B', 23);
        PDF::Text(70, 3, "HAMDARD UNIVERSITY");

        PDF::SetFont('helvetica', '', 11);
        PDF::Text(70, 13, $project[0]->project);

        PDF::SetFont('helvetica', '', 11);
        PDF::Text(70, 18, $fac[0]->faculty);

        $style1 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(0, 25, 210, 25, $style1);

        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(8, 30, "Course Title: ");

        PDF::SetFont('helvetica', 'B', 12);
        PDF::Text(35, 30, $course_detail[0]->course_title);







        $checkProgramId = DB::table('all_offerings')->select('program_id')->where('offer_no', $offer_no)->first();

        $checkObeOrNonObe = DB::table('programs')->select('obe_implementation')->where('program_id', $checkProgramId->program_id)->first();

        if ($checkObeOrNonObe->obe_implementation == 'Y') {

            PDF::SetFont('helvetica', 'B', 10);
            PDF::Text(8, 38, "Pre-requisites: ");

            PDF::SetFont('helvetica', 'B', 10);
            PDF::Text(35, 38, $prereq_course[0]->pre_course);

            PDF::SetFont('helvetica', 'B', 10);
            PDF::Text(8, 46, "Instructor: ");

            PDF::SetFont('helvetica', 'B', 10);
            PDF::Text(35, 46, $name_email[0]->emp_name . '-(' . $name_email[0]->official_email . ')');

            PDF::SetFont('helvetica', 'B', 13);
            PDF::Text(8, 60, "Course Objectives: ");

            PDF::SetFont('helvetica', '', 10);
            //PDF::Text(8, 67, "Lorem Ipsum es simplemente el texto de relleno de las imprentas y archivos de texto.<br> Lorem Ipsum ha sido el texto de rellenoestándar de las industrias desde el año 1500, cuando un impresor ");

            $html1 = nl2br($course_detail[0]->course_objectives);

            PDF::writeHTML($html1, true, false, true, false, '');

            PDF::SetFont('helvetica', 'B', 13);
            PDF::Text(8, 95, "Course Topics / Major Contents:");

            PDF::SetFont('helvetica', '', 10);
            $html2 = nl2br($course_detail[0]->course_topics);

            PDF::writeHTML($html2, true, false, true, false, '');

            PDF::SetFont('helvetica', 'B', 13);
            PDF::Text(8, 153, "Recomended Books:");
            PDF::SetFont('helvetica', '', 10);
            $html3 = nl2br($course_detail[0]->recomended_books);

            PDF::writeHTML($html3, true, false, true, false, '');

            PDF::SetFont('helvetica', 'B', 13);
            PDF::Text(8, 220, "Delivery Methods:");
            PDF::SetFont('helvetica', '', 10);
            $html5 = nl2br($course_detail[0]->delivery_methods);

            PDF::writeHTML($html5, true, false, true, false, '');

            PDF::AddPage();

            // get the current page break margin
            $bMargin = PDF::getBreakMargin();

            $auto_page_break = PDF::getAutoPageBreak();

            PDF::SetAutoPageBreak(false, 0);

            $img_file = public_path("/assets/images/logo-hu-20.jpg");

            PDF::Image($img_file, 25, 70, 150, 150, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

            PDF::SetAutoPageBreak($auto_page_break, $bMargin);

            PDF::setPageMark();



            PDF::SetFont('helvetica', 'B', 13);
            PDF::Text(8, 8, "Course Learning Outcomes (CLOs)");

            PDF::SetFont('helvetica', '', 8);
            $html4 = '<table border="1" cellpadding="5">
                        <tr>
                            <td><strong>CLOs</strong></td>
                            <td><strong>CLO Description</strong></td>
                            <td><strong>PLOs</strong></td>
                        </tr>';

            foreach ($col_query as $key => $row) {

                $number = $key + 1;
                $html4 .= '<tr>
                            <td>' . $row->co_id . '</td>
                            <td>' . $row->co_description . '</td>
                            <td>' . $row->po1domainid . 'waleed</td>
                        </tr>';
            }

            $html4 .= '</table>';

            PDF::writeHTMLCell(200, 85, 8, 14, $html4, 0, 0, 0, true, '', true);
            //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)



            PDF::SetFont('helvetica', 'B', 13);
            PDF::Text(8, 240, "CLOs Assessment Mechanism & Grading Policy");

            PDF::SetFont('helvetica', '', 8);
            $html6 = '<table border="1" cellpadding="5">
                        <tr>
                            <td><strong>Assessment Method</strong></td>
                            <td><strong>Marks (%)</strong></td>
                            <td><strong>CLO-1 (%)</strong></td>
                            <td><strong>CLO-2 (%)</strong></td>
                            <td><strong>CLO-3 (%)</strong></td>
                            <td><strong>CLO-4 (%)</strong></td>
                            <td><strong>CLO-5 (%)</strong></td>
                            <td><strong>CLO-6 (%)</strong></td>
                            <td><strong>CLO-7 (%)</strong></td>
                            <td><strong>CLO-8 (%)</strong></td>
                        </tr>';


            $html6 .= '</table>';

            PDF::writeHTMLCell(200, 85, 8, 247, $html6, 0, 0, 0, true, '', true);
            //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)

            PDF::AddPage();

            // get the current page break margin
            $bMargin = PDF::getBreakMargin();

            $auto_page_break = PDF::getAutoPageBreak();

            PDF::SetAutoPageBreak(false, 0);

            $img_file = public_path("/assets/images/logo-hu-20.jpg");

            PDF::Image($img_file, 25, 70, 150, 150, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

            PDF::SetAutoPageBreak($auto_page_break, $bMargin);

            PDF::setPageMark();

            PDF::SetFont('helvetica', 'B', 13);
            PDF::Text(8, 8, "Lecture Breakdown");

            PDF::SetFont('helvetica', '', 8);
            $html7 = '<table border="1" cellpadding="5">
                        <tr>
                            <td width="50"><strong>Week</strong></td>
                            <td width="450"><strong>Topic</strong></td>
                            <td width="200"><strong>Lab Topic</strong></td>
                        </tr>';

            foreach ($lecture as $lec) {
                $html7 .= '<tr>
                            <td>' . $lec->week_no . '</td>
                            <td>' . $lec->topic . '</td>
                            <td>' . $lec->lab_topic . '</td>
                        </tr>';
            }

            $html7 .= '</table>';

            PDF::writeHTMLCell(200, 85, 8, 14, $html7, 0, 0, 0, true, '', true);
            //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)


        } else {

            PDF::SetFont('helvetica', 'B', 10);
            PDF::Text(8, 38, "Pre-requisites: ");

            PDF::SetFont('helvetica', 'B', 10);
            PDF::Text(35, 38, 'Not Required');

            PDF::SetFont('helvetica', 'B', 10);
            PDF::Text(8, 46, "Instructor: ");

            PDF::SetFont('helvetica', 'B', 10);
            PDF::Text(35, 46, $name_email[0]->emp_name . '-(' . $name_email[0]->official_email . ')');

            PDF::SetFont('helvetica', 'B', 13);
            PDF::Text(8, 60, "Course Objectives: ");

            PDF::SetFont('helvetica', '', 10);
            //PDF::Text(8, 67, "Lorem Ipsum es simplemente el texto de relleno de las imprentas y archivos de texto.<br> Lorem Ipsum ha sido el texto de rellenoestándar de las industrias desde el año 1500, cuando un impresor ");

            $html1 = nl2br($course_detail[0]->course_objectives);

            PDF::writeHTML($html1, true, false, true, false, '');

            PDF::SetFont('helvetica', 'B', 13);
            PDF::Text(8, 95, "Course Topics / Major Contents:");

            PDF::SetFont('helvetica', '', 10);
            $html2 = nl2br($course_detail[0]->course_topics);

            PDF::writeHTML($html2, true, false, true, false, '');

            PDF::SetFont('helvetica', 'B', 13);
            PDF::Text(8, 153, "Recomended Books:");
            PDF::SetFont('helvetica', '', 10);
            $html3 = nl2br($course_detail[0]->recomended_books);

            PDF::writeHTML($html3, true, false, true, false, '');

            PDF::SetFont('helvetica', 'B', 13);
            PDF::Text(8, 220, "Delivery Methods:");
            PDF::SetFont('helvetica', '', 10);
            $html5 = nl2br($course_detail[0]->delivery_methods);

            PDF::writeHTML($html5, true, false, true, false, '');
        }

        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('Course Profile ' . $offer_no . '.pdf', 'I');
    }

    public function cqiForm(Request $request)
    {
        $course_id = $request->course_id;
        $offer_no = $request->offer_no;

        $enter_clo_plo = DB::select("select ROWIDTOCHAR(rowid) as id,OFFER_NO,COURSE_ID,EMP_ID,CO_ID,REMARKS,ACTION_PLAN from OFFER_NO_CQI
                                            where offer_no='" . $offer_no . "' order by co_id");
        $enter_clo_plo_list = DB::select("select co_id,co_id as co_id_display
from course_outcomes
where course_id='" . $course_id . "'
group by co_id
union
select 'PLO-1','PLO-1' from course_outcomes where course_id='" . $course_id . "' and PO1DomainID is not null
union
select 'PLO-2','PLO-2' from course_outcomes where course_id='" . $course_id . "' and PO2DomainID is not null
union
select 'PLO-3','PLO-3' from course_outcomes where course_id='" . $course_id . "' and PO3DomainID is not null
union
select 'PLO-4','PLO-4' from course_outcomes where course_id='" . $course_id . "' and PO4DomainID is not null
union
select 'PLO-5','PLO-5' from course_outcomes where course_id='" . $course_id . "' and PO5DomainID is not null
union
select 'PLO-6','PLO-6' from course_outcomes where course_id='" . $course_id . "' and PO6DomainID is not null
union
select 'PLO-7','PLO-7' from course_outcomes where course_id='" . $course_id . "' and PO7DomainID is not null
union
select 'PLO-8','PLO-8' from course_outcomes where course_id='" . $course_id . "' and PO8DomainID is not null
union
select 'PLO-9','PLO-9' from course_outcomes where course_id='" . $course_id . "' and PO9DomainID is not null
union
select 'PLO-10','PLO-10' from course_outcomes where course_id='" . $course_id . "' and PO10DomainID is not null
union
select 'PLO-11','PLO-11' from course_outcomes where course_id='" . $course_id . "' and PO11DomainID is not null
union
select 'PLO-12','PLO-12' from course_outcomes where course_id='" . $course_id . "' and PO12DomainID is not null
union
select 'PLO-13','PLO-13' from course_outcomes where course_id='" . $course_id . "' and PO12DomainID is not null
union
select 'PLO-14','PLO-14' from course_outcomes where course_id='" . $course_id . "' and PO12DomainID is not null
union
select 'PLO-15','PLO-15' from course_outcomes where course_id='" . $course_id . "' and PO12DomainID is not null

");

        $suggestion = DB::select("select * from COURSE_OFFERING_DETAIL where course_id='" . $course_id . "' and offer_no='" . $offer_no . "'");

        $clo = DB::select("select course_id,co_id,co_Description,
            PO1DomainID,PO2DomainID,PO3DomainID,PO4DomainID,PO5DomainID,PO6DomainID,
            PO7DomainID,PO8DomainID,PO9DomainID,PO10DomainID,PO11DomainID,PO12DomainID,PO13DomainID,PO14DomainID,PO15DomainID
            from course_outcomes
            where  course_id='" . $course_id . "'
            order by to_number(substr(co_id,instr(co_id,'-')+1))");

        $co = DB::select("select COURSE_ID,
            WEEK_NO,
            TOPIC,
            COS,
            DELIVERY_METHOD,
            ASSESSMENT_METHOD
            from course_outline a
            where  course_id='" . $course_id . "'
            order by week_no");

        return view("examination.online_paper.cqi.cqi_form")->with([
            'suggestion' => $suggestion,
            'clo' => $clo,
            'co' => $co,
            'enter_clo_plo' => $enter_clo_plo,
            'enter_clo_plo_list' => $enter_clo_plo_list
        ]);
    }

    public function cqiFormPost(Request $request)
    {
        $input = $request->all();
        $f_grade = str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($input['f_grade']));
        $pre_cqi_action = str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($input['pre_cqi_action']));
        $sugg_for_further = str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($input['sugg_for_further']));
        $update_data = DB::statement("update COURSE_OFFERING_DETAIL set COMMENT_FGRADE='" . $f_grade . "',
                                  PREVIOUS_CQI_ACTION_TAKEN='" . $pre_cqi_action . "',SUGGESTION_FOR_FURTHER_CQI='" . $sugg_for_further . "'
                                    where course_id='" . $input['course_id'] . "' and offer_no='" . $input['offer_no'] . "'");

        return redirect('/cqi/form/' . $input['course_id'] . '/' . $input['offer_no']);
    }

    public function cloPloPost(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;

        $input = $request->all();

        $del = DB::delete("DELETE FROM OFFER_NO_CQI WHERE OFFER_NO='" . $input['offer_no'] . "' and COURSE_ID='" . $input['course_id'] . "' ");

        if (isset($input['cqi'])) {
            foreach ($input['cqi'] as $val) {
                $insert_data = DB::insert("insert into OFFER_NO_CQI (offer_no,course_id,co_id,remarks,emp_id) values ('" . $input['offer_no'] . "','" . $input['course_id'] . "','" . $val['clo_plo'] . "','" . $val['remarks'] . "','" . $emp_id . "')");
            }
        } else {
            return redirect('/cqi/form/' . $input['course_id'] . '/' . $input['offer_no'])->with(['error' => 'Please Insert Data']);
        }
        return redirect('/cqi/form/' . $input['course_id'] . '/' . $input['offer_no']);
    }

    public function currentResult(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        //$hod = $userprofile->hod;
        $hod = $request->hod;
        $date = date('y-M-d');

        $model_course_id = $request->model_course_id;
        $model_offer_id = $request->model_offer_id;
        $model_offer_no_id = $request->model_offer_no_id;

        $submit_date = date('y-M-d');
        $status = 'Submitted';


        $alreadyExist = DB::table('submitted_exam')
            ->select('*')
            ->where('offer_no', $model_offer_no_id)
            ->where('status', $status)
            ->count();

        //dd($model_offer_no_id,$alreadyExist);

        if ($alreadyExist > 0) {
            //dd('s');
            return redirect('enter/student/exam')->with(['errors' => 'Result already submitted']);
        }

        //dd('a');

        $result_hierarchy = DB::table('exam_hierarchy')
            ->select('*')
            ->where('emp_id', $emp_id)
            ->where('offer_no', $request->model_offer_no_id)
            ->where('offer_id', $request->model_offer_id)
            ->first();


        if (empty($result_hierarchy)) {

            $getOfferNo = DB::table('all_offerings')->select('faculty_id', 'project_id')->where('offer_no', '=', $model_offer_no_id)->first();

            $dean = DB::table('deans')
                ->select('*')
                ->where('faculty_id', $getOfferNo->faculty_id)
                ->where('project_id', $getOfferNo->project_id)
                ->first();

            $faculty_dean = $dean->emp_id;

            $examHierarchy = array(
                array("emp_id" => $emp_id, "level_id" => $hod, "level_no" => "1", "created_at" => $date, "offer_no" => $model_offer_no_id, "offer_id" => $model_offer_id),
                array("emp_id" => $emp_id, "level_id" => $faculty_dean, "level_no" => "2", "created_at" => $date, "offer_no" => $model_offer_no_id, "offer_id" => $model_offer_id),
            );

            DB::table('exam_hierarchy')->insert($examHierarchy);
        }

        DB::insert("insert into submitted_exam (id,offer_id,offer_no,course_id,emp_id,submit_date,status)
                      values (EMPLOYEES_AVAILED_LINE_SEQ.nextval, '" . $model_offer_id . "', '" . $model_offer_no_id . "',
                       '" . $model_course_id . "', '" . $emp_id . "', '" . $submit_date . "', '" . $status . "' )");

        DB::table('course_offering_detail')
            ->where('offer_no', '=', $model_offer_no_id)
            ->update(['result_status' => 'Submitted']);

        $lastInsertId = DB::table('submitted_exam')
            ->select('*')
            ->orderBy('id', 'DESC')
            ->first();

        $checkHierarchy = DB::table('exam_hierarchy')
            ->select('emp_id')
            ->where('emp_id', '=', $emp_id)
            ->where('offer_no', $request->model_offer_no_id)
            ->where('offer_id', $request->model_offer_id)
            ->count();

        if ($checkHierarchy > 0) {

            for ($i = 1; $i <= $checkHierarchy; $i++) {
                if ($i == 1) {
                    DB::table('submitted_exam')
                        ->where('id', '=', $lastInsertId->id)
                        ->update(['level1' => 'P']);
                } elseif ($i == 2) {
                    DB::table('submitted_exam')
                        ->where('id', '=', $lastInsertId->id)
                        ->update(['level2' => 'P']);
                } elseif ($i == 3) {
                    DB::table('submitted_exam')
                        ->where('id', '=', $lastInsertId->id)
                        ->update(['level3' => 'P']);
                } elseif ($i == 4) {
                    DB::table('submitted_exam')
                        ->where('id', '=', $lastInsertId->id)
                        ->update(['level4' => 'P']);
                } elseif ($i == 5) {
                    DB::table('submitted_exam')
                        ->where('id', '=', $lastInsertId->id)
                        ->update(['level5' => 'P']);
                }
            }
        }

        return redirect('enter/student/exam')->with(['success' => 'Result submitted successfully']);
    }

    /*public function printPreviousNonObeSheet(Request $request)
    {
        $offer_no = $request->offer_no;
        $course_id = $request->course_id;

        $active_offering = DB::table('all_offerings as ao')
            ->join('projects as pr', 'pr.project_id', '=', 'ao.project_id')
            ->join('faculties as f', 'f.faculty_id', '=', 'ao.faculty_id')
            ->join('programs as p', 'p.program_id', '=', 'ao.program_id')
            ->select('ao.*', 'f.faculty', 'p.program_name', 'pr.project')
            ->where('ao.offer_no', $offer_no)
            ->first();

        $course_name = DB::table('courses')
            ->select(DB::raw("course_code || ' ' || course_title as v_title, total_marks as v_total_marks"))
            ->where('course_id', function ($query) use ($offer_no) {
                $query->select('course_id')
                    ->from('course_offering_detail')
                    ->where('offer_no', $offer_no);
            })->first();

        $offer_types = $request->offer_type;
        $faculty = $active_offering->faculty;
        $course_title = $course_name->v_title;
        $lecturer = $active_offering->teacher;
        $project = $active_offering->project;
        $program = $active_offering->program_name;

        $nonObeSheet = DB::select("select student_id,
       (select student_name from students_enrollment where student_id=a.student_id) as student_name,
 (select roll_no from students_enrollment where student_id=a.student_id) as roll_no,
 (select gr_no from students_enrollment where student_id=a.student_id) as Gr_no,
 (select credit_hrs from courses where course_id=a.course_id) Credit_hrs,
 SESSIONAL_EXAM_ID,
 (select EXAM_TITLE from sessional_exam_types where sessional_exam_id=a.sessional_exam_id)||chr(10)||sub_activity Exam_Name,
 obtained_marks,
 total_marks,
 total_marks as  total_marks_for_sum,
 decode(sign(7-sessional_exam_id),1,obtained_marks,-1,obtained_marks) Mid,
 decode(sign(7-sessional_exam_id),1,total_marks,-1,total_marks) Mid_Total,
 decode(sign(7-sessional_exam_id),0,obtained_marks) Final,
 decode(sign(7-sessional_exam_id),0,total_marks) Final_Total,
 exam_date,
 (select nvl(Result_Status,'Pending') from course_offering_detail where offer_no=a.offer_no) as Result_Status,
 (select mid_attendance_status from student_course_Registeration where student_id=a.student_id and offer_no=a.offer_no) as mid_attendance_Status,
 (select final_attendance_status from student_course_Registeration where student_id=a.student_id and offer_no=a.offer_no) as Final_Attendance_Status,
 (select  round(P+A)||'-'||P||'-'||per from individual_std_attendance_per where student_id=a.student_id and offer_no=a.offer_no)  as  Attend_percentage
 from sessional_exams a
 where   offer_no = '$offer_no'
");

        $result_status = DB::select("select nvl(Result_Status,'Pending')  as Result_Status from course_offering_detail where offer_no='$offer_no'");

        // Initialize an empty array to store aggregated data for each student
        $aggregatedData = [];

        // Process the fetched data to aggregate marks for each student
        foreach ($nonObeSheet as $row) {
            $studentId = $row->student_id; // Access property using object notation

            // If the student ID is not already in the aggregated data array, initialize it
            if (!isset($aggregatedData[$studentId])) {
                $aggregatedData[$studentId] = (object) [ // Create an object
                    'student_name' => $row->student_name,
                    'roll_no' => $row->roll_no,
                    'gr_no' => $row->gr_no,
                    'credit_hrs' => $row->credit_hrs,
                    'sessional_exam_id' => [],
                    'exam_name' => [],
                    'obtained_marks' => [],
                    'total_marks' => [],
                    'mid' => [],
                    'mid_total' => [],
                    'final' => [],
                    'final_total' => [],
                    'exam_date' => [],
                    'result_status' => [],
                    'mid_attendance_status' => [],
                    'final_attendance_status' => [],
                    'attend_percentage' => []
                ];
            }

            // Store the specific data for each sessional exam
            $aggregatedData[$studentId]->sessional_exam_id[] = $row->sessional_exam_id;
            $aggregatedData[$studentId]->exam_names[] = $row->exam_name;
            $aggregatedData[$studentId]->obtained_marks[] = $row->obtained_marks;
            $aggregatedData[$studentId]->total_marks[] = $row->total_marks;
            $aggregatedData[$studentId]->mid[] = $row->mid;
            $aggregatedData[$studentId]->mid_total[] = $row->mid_total;
            $aggregatedData[$studentId]->final[] = $row->final;
            $aggregatedData[$studentId]->final_total[] = $row->final_total;
            $aggregatedData[$studentId]->exam_date[] = $row->exam_date;
            $aggregatedData[$studentId]->result_status[] = $row->result_status;
            $aggregatedData[$studentId]->mid_attendance_status[] = $row->mid_attendance_status;
            $aggregatedData[$studentId]->final_attendance_status[] = $row->final_attendance_status;
            $aggregatedData[$studentId]->attend_percentage[] = $row->attend_percentage;

            $examDate = date('d-M-y', strtotime($row->exam_date));
        }

        // Calculate the total marks for each student
        foreach ($aggregatedData as $studentId => $data) {
            $aggregatedData[$studentId]->TotalMarks = array_sum($data->obtained_marks);
        }

        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Semester Exam Sheet -' . $offer_types);
        PDF::SetSubject('Semester Exam Sheet');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // Set the page orientation to landscape
        PDF::SetPageOrientation('L');

        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();


        // set some text to print

        $image = public_path("/hr_emp_official_image/avatar.png");

        $img_base64_encoded = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
        $imageContent = file_get_contents($img_base64_encoded);
        $path = tempnam(sys_get_temp_dir(), 'prefix');

        file_put_contents($path, $imageContent);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 3, "Date: ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(23, 3, date('d-M-y'));

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 8, "Offer No: ");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(23, 8, $offer_no);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 13, "Campus");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(23, 13, $project);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 18, "Program");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(23, 18, $program);

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text('220%', 6, $course_title);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text('240%', 11, 'By');

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text('232%', 16, $lecturer);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 23, "Result Status:");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(23, 23, $result_status[0]->result_status);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 28, "Exam Date:");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(23, 28, $examDate);

        $logo = public_path("/assets/images/hu_emp_profile.jpg");

        PDF::Image($logo, 85, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(true, 0);

        $img_file = public_path("/assets/images/logo-hu-20.jpg");

        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 60, 35, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        PDF::SetFont('helvetica', 'B', 23);
        PDF::Text(98, 3, "HAMDARD UNIVERSITY");

        PDF::SetFont('helvetica', '', 10);
        PDF::Text(108, 13, $faculty);

        PDF::SetFont('helvetica', '', 10);
        PDF::Text(110, 18, "Semester Exam Sheet - " . $offer_types);

        $record = '<table border="1" cellspacing="0" cellpadding="2" style="font-size: 11.5px;">
                        <tr>
            <th width="2%"><strong>SNo</strong></th>
            <th width="5%"><strong>Student ID </strong></th>
            <th width="15%"><strong>Student Name</strong></th>
            <th width="6%"><strong>Seat No</strong></th>
            <th width="20%"><strong>Exam Names</strong></th>
            <th width="6%"><strong>Marks</strong></th>
            <td width="3%"><strong>Obt</strong></td>
            <td width="3%"><strong>Total</strong></td>
            <td width="3%"><strong>Grd</strong></td>
            <td width="3%"><strong>GPA</strong></td>
            <td width="3%"><strong>Res</strong></td>
        </tr>';

        $count = 1;
        foreach ($aggregatedData as $studentId => $data) {

            $record .= '<tr>
                <td>' . $count . '</td>
                <td>' . $studentId . '</td>
                <td>' . $data->student_name . '</td>
                <td>' . $data->attend_percentage[0] . '</td>
                <td>';
            $examNamesWithMarks = [];
            $obtMarks = 0;
            $totalMarks = 0;
            foreach ($data->exam_names as $index => $examName) {
                $examNamesWithMarks[] = "$examName ({$data->total_marks[$index]})";
                $obtMarks += round($data->obtained_marks[$index]);
                $totalMarks += round($data->total_marks[$index]);
            }
            $gpa = DB::select("SELECT GPA
FROM CLASS_CODE_GRADE_CRIETERIA
WHERE '$obtMarks'/'$totalMarks'*100 BETWEEN MIN_GRADE AND MAX_GRADE
AND CLASS_CODE_ID = (
    SELECT CLASS_CODE_ID
    FROM STUDENTS_ENROLLMENT
    WHERE STUDENT_ID = '$studentId'
)");

            $grade = DB::select("SELECT GRADE
FROM CLASS_CODE_GRADE_CRIETERIA
WHERE '$obtMarks'/'$totalMarks'*100 BETWEEN MIN_GRADE AND MAX_GRADE
AND CLASS_CODE_ID = (
    SELECT CLASS_CODE_ID
    FROM STUDENTS_ENROLLMENT
    WHERE STUDENT_ID = '$studentId'
)");

            if ($obtMarks == 0 || $grade[0]->grade == 'F') {
                $result = 'Fail';
            } else {
                $result = 'Pass';
            }

            $record .= implode(', ', $examNamesWithMarks);
            $record .= '</td>
                <td>' . implode(', ', $data->obtained_marks) . '</td>
                <td>' . $obtMarks . '</td>
                <td>' . $totalMarks . '</td>
                <td>' . $grade[0]->grade . '</td>
                <td>' . $gpa[0]->gpa . '</td>
                <td>' . $result . '</td>
            </tr>';
            $count++;
        }

        $record .= '<tr style="border-width: 0px;">
                    <td colspan="2" style="text-align: center;border-color: white;border-width: 0px;"></td>
                    <td style="text-align: right;border-width: 0px;"></td>

                    <td colspan="2" style="text-align: center;border-width: 0px;"></td>
                    <td style="text-align: left;border-width: 0px;"></td>
                    <td style="border-width: 0px;"></td>

                    <td colspan="4" style="text-align: center;border-width: 0px;"></td>
                    </tr>';

        $record .= '<tr style="border-width: 0px;">
                    <td colspan="2" style="text-align: center;border-color: white;border-width: 0px;"></td>
                    <td style="text-align: right;border-width: 0px;"></td>

                    <td colspan="2" style="text-align: center;border-width: 0px;"></td>
                    <td style="text-align: left;border-width: 0px;"></td>
                    <td style="border-width: 0px;"></td>

                    <td colspan="4" style="text-align: center;border-width: 0px;"></td>
                    </tr>';

        $record .= '<tr style="border-width: 0px;">
                    <td colspan="2" style="text-align: center;border-color: white;border-width: 0px;"></td>
                    <td style="text-align: right;border-width: 0px;"></td>

                    <td colspan="2" style="text-align: center;border-width: 0px;"></td>
                    <td style="text-align: left;border-width: 0px;"></td>
                    <td style="border-width: 0px;"></td>

                    <td colspan="4" style="text-align: center;border-width: 0px;"></td>
                    </tr>';

        $record .= '<tr style="border-width: 0px;">
                    <td colspan="2" style="text-align: center;border-color: white;border-width: 0px;">____________</td>
                    <td style="text-align: center;border-width: 0px;">_______________</td>

                    <td colspan="2" style="text-align: center;border-width: 0px;">________________________</td>
                    <td style="text-align: left;border-width: 0px;">____________</td>
                    <td style="border-width: 0px;"></td>

                    <td colspan="4" style="text-align: center;border-width: 0px;">________________________</td>
                    </tr>';

        $record .= '<tr style="border-width: 0px;">
                    <td colspan="2" style="text-align: center;border-color: white;border-width: 0px;">Examiner</td>
                    <td style="text-align: center;border-width: 0px;">Chairperson</td>

                    <td colspan="2" style="text-align: center;border-width: 0px;">Director/Principal</td>
                    <td style="text-align: center;border-width: 0px;">Dean</td>
                    <td style="border-width: 0px;"></td>

                    <td colspan="4" style="text-align: center;border-width: 0px;">Controller of Examinations</td>
                    </tr>';

        $record .= '            </table>';




        PDF::writeHTMLCell(420, 85, 2, 35, $record, 0, 0, 0, true, '', true);



        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('Student Attendance Percentage ' . $offer_types . '.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+
    }*/

    public function printPreviousNonObeSheet(Request $request)
    {
        $offer_no = $request->offer_no;
        $course_id = $request->course_id;
        $program_detail = DB::table('all_offerings')
            ->join('projects', 'projects.project_id', '=', 'all_offerings.project_id')
            ->join('faculties', 'faculties.faculty_id', '=', 'all_offerings.faculty_id')
            ->join('programs', 'programs.faculty_id', '=', 'faculties.faculty_id')
            ->join('courses', 'courses.course_id', '=', 'all_offerings.course_id')
            ->select('all_offerings.*', 'projects.project', 'faculties.faculty', 'courses.course_code', 'programs.program_name as program')
            ->where('all_offerings.offer_no', $offer_no)
            ->first();

        $active_offering = DB::table('all_offerings as ao')
            ->join('projects as pr', 'pr.project_id', '=', 'ao.project_id')
            ->join('faculties as f', 'f.faculty_id', '=', 'ao.faculty_id')
            ->join('programs as p', 'p.program_id', '=', 'ao.program_id')
            ->select('ao.*', 'f.faculty', 'p.program_name', 'pr.project')
            ->where('ao.offer_no', $offer_no)
            ->first();


        $course_name = DB::table('courses')
            ->select(DB::raw("course_code || ' ' || course_title as v_title, total_marks as v_total_marks"))
            ->where('course_id', function ($query) use ($offer_no) {
                $query->select('course_id')
                    ->from('course_offering_detail')
                    ->where('offer_no', $offer_no);
            })->first();

        $offer_types = $request->offer_type;
        $faculty = $active_offering->faculty;
        $course_title = $course_name->v_title;
        $lecturer = $active_offering->teacher;
        $project = $active_offering->project;
        $program = $active_offering->program_name;


        $absent = 0;
        $pass = 0;
        $fail = 0;
        $list = DB::select(
            "
SELECT  sessional_exams.*, students_enrollment.student_name
FROM sessional_exams
JOIN students_enrollment ON students_enrollment.student_id = sessional_exams.student_id
WHERE offer_no = :offer_no
order by students_enrollment.student_name
",
            ['offer_no' => $offer_no]
        );

        $columns_of_sheet = DB::select(
            "
        SELECT  sessional_exams_activities.sno,sessional_exams_activities.total_marks, sessional_exam_types.exam_title
        FROM sessional_exams_activities
        LEFT JOIN sessional_exam_types ON sessional_exam_types.sessional_exam_id = sessional_exams_activities.sessional_exam_id
WHERE sessional_exams_activities.offer_no = :offer_no ",
            ['offer_no' => $offer_no]
        );
        //        dd($columns_of_sheet);

        foreach ($columns_of_sheet as $offer) {
            // dd($offer);
            $examDate = DB::table('sessional_exams')->where('offer_no', $offer_no)
                ->where('course_id', $course_id)
                ->where('offer_no_sno', $offer->sno)
                ->value('exam_date');
            $offer->exam_date = Carbon::parse($examDate)->format('d-M-Y');;
        }
        // dd($nonObeSheet);

        $unique_student_ids = array_values(array_unique(array_column($list, "student_id")));
        // dd($unique_student_ids);
        $no_of_rows = count($unique_student_ids);
        $ranges_rows = array_chunk(range(0, $no_of_rows - 1), 28);
        $ranges_cols = array_chunk(range(0, count($columns_of_sheet) - 1), 10);
        //         dd($ranges_cols);
        $html = '';
        $marks = [];
        $getClassCode = $unique_student_ids[0];

        $classCodeCrieteria = DB::select("SELECT *
FROM CLASS_CODE_GRADE_CRIETERIA
WHERE
 CLASS_CODE_ID = (
    SELECT CLASS_CODE_ID
    FROM STUDENTS_ENROLLMENT
    WHERE STUDENT_ID = '$getClassCode'
)");
        $grades = [];
        $students_with_grade = [];
        foreach ($classCodeCrieteria as $gradeObject) {
            if (!in_array($gradeObject->grade, $grades)) {
                $grades[] = $gradeObject->grade;
                $students_with_grade[$gradeObject->grade] = 0;
            }
        }
        sort($grades);
        // dd($columns_of_sheet);
        usort($columns_of_sheet, function ($a, $b) {
            return strtotime($a->exam_date) - strtotime($b->exam_date);
        });
        // dd($grades);
        // dd($classCodeCrieteria);
        for ($i = 0; $i < count($ranges_rows); $i++) {


            for ($j = 0; $j < count($ranges_cols); $j++) {
                $html .= '<table class="table-container"><thead><tr><th style="font-size:11.5px !important; ">SNO</th><th style="font-size:11.5px !important; ">Student ID</th>';
                $html .= "<th style='font-size:11.5px !important;;text-align:left !important'>Student Name</th><th style='font-size:11.5px !important;'>Seat No</th>";
                // dd($html);
                for ($k = 0; $k < count($ranges_cols[$j]); $k++) {
                    if ($columns_of_sheet[$ranges_cols[$j][$k]]) {
                        $html .= '<th><span style="font-size:11.5px; font-weight:700;">' . $columns_of_sheet[$ranges_cols[$j][$k]]->exam_title . '</span><br><br><span>' . $columns_of_sheet[$ranges_cols[$j][$k]]->exam_date . '</span> <br><br><span style="font-size:11.5px; font-weight:700;">' . $columns_of_sheet[$ranges_cols[$j][$k]]->total_marks . '</span></th>';
                    }
                }

                for ($l = 0; $l < count($ranges_rows[$i]); $l++) {
                    $student_id = $unique_student_ids[$ranges_rows[$i][$l]];
                    $student_name = DB::table('students_enrollment')->where('student_id', $student_id)->pluck('student_name')->first();
                    $sno = $ranges_rows[$i][$l] + 1;
                    if (!isset($marks[$student_id])) {
                        // dd($student_id);
                        $marks[$student_id] = [
                            'total' => 0,
                            'obt' => 0
                        ];
                        // dd($marks);
                    }

                    $seat_no = DB::select(
                        "
                    SELECT ROUND(P + A) || '-' || P || '-' || per as seat FROM individual_std_attendance_per WHERE student_id = :student_id AND offer_no = :offer_no
                    ",
                        [
                            'offer_no' => $offer_no,
                            'student_id' => $student_id
                        ]
                    );
                    // dd($seat_no);
                    $html .= "<tbody><tr><td style='font-size:11.5px !important; '>" . $sno . "</td><td style='font-size:11.5px !important; '><b>" . $student_id . "</b></td>";
                    $html .= "<td style='font-size:11.5px !important;text-align:left !important '><b>" . $student_name . "</b></td>";
                    $html .= "<td style='font-size:11.5px !important; '>" . $seat_no[0]->seat . "</td>";

                    for ($k = 0; $k < count($ranges_cols[$j]); $k++) {
                        foreach ($list as $entry) {
                            if ($entry->student_id === $student_id && $entry->offer_no_sno === $columns_of_sheet[$ranges_cols[$j][$k]]->sno) {
                                // dd($entry);
                                if (isset($entry->obtained_marks)) {
                                    // dd($marks[$student_id]['total']);
                                    $obt = $marks[$student_id]['obt'];
                                    $marks[$student_id]['obt'] = $obt + $entry->obtained_marks;

                                    $html .= '<td style="font-size:11.5px; ">' . $entry->obtained_marks . '</td>';
                                } else {
                                    $html .= '<td style="color:red ;font-size:11.5px;">A</td>';
                                }
                                $tot = $marks[$student_id]['total'];
                                $marks[$student_id]['total'] = $tot + $entry->total_marks;
                            }
                        }
                    }
                }
                $html .= '</tr></tbody></table>';
                $html .= '<div style="page-break-inside:avoid;page-break-after:always"></div>';
            }
        }

        for ($i = 0; $i < count($ranges_rows); $i++) {


            for ($j = 0; $j < 1; $j++) {
                $html .= '<table class="table-container"><thead><tr><th style="font-size:11.5px !important;border-bottom:0px !important ">SNO</th><th style="font-size:11.5px !important;border-bottom:0px !important  ">Student ID</th>';
                $html .= "<th style='font-size:11.5px !important;border-bottom:0px !important;text-align:left !important '>Student Name</th><th style='font-size:11.5px !important;border-bottom:0px !important '>Seat No</th><th style='font-size:11.5px !important;' colspan='5'>Exam Summary</th>";
                $html .= "<tr><th style='font-size:11.5px !important;' colspan='4'></th>";
                $html .= "<th style='font-size:11.5px !important;'>Obt</th><th style='font-size:11.5px !important;'>Total</th><th style='font-size:11.5px !important;'>Grd</th><th style='font-size:11.5px !important;'>GPA</th><th style='font-size:11.5px !important;'>RES</th><tr>";
                // dd($html);


                for ($l = 0; $l < count($ranges_rows[$i]); $l++) {
                    $student_id = $unique_student_ids[$ranges_rows[$i][$l]];
                    $student_name = DB::table('students_enrollment')->where('student_id', $student_id)->pluck('student_name')->first();
                    $sno = $ranges_rows[$i][$l] + 1;
                    $seat_no = DB::select(
                        "
                    SELECT ROUND(P + A) || '-' || P || '-' || per as seat FROM individual_std_attendance_per WHERE student_id = :student_id AND offer_no = :offer_no
                    ",
                        [
                            'offer_no' => $offer_no,
                            'student_id' => $student_id
                        ]
                    );
                    // dd($seat_no);
                    $html .= "<tbody><tr><td style='font-size:11.5px !important; '>" . $sno . "</td><td style='font-size:11.5px !important; '><b>" . $student_id . "</b></td>";
                    $html .= "<td style='font-size:11.5px !important;;text-align:left !important '><b>" . $student_name . "</b></td>";
                    $html .= "<td style='font-size:11.5px !important; '>" . $seat_no[0]->seat . "</td>";

                    $totalObtMarks = $marks[$student_id]['obt'];
                    //                    dd($totalObtMarks);
                    $totalMarks = $marks[$student_id]['total'];
                    $gpa = DB::select("SELECT GPA,GRADE
        FROM CLASS_CODE_GRADE_CRIETERIA
        WHERE '$totalObtMarks'/'$totalMarks'*100 BETWEEN MIN_GRADE AND MAX_GRADE
        AND CLASS_CODE_ID = (
            SELECT CLASS_CODE_ID
            FROM STUDENTS_ENROLLMENT
            WHERE STUDENT_ID = '$student_id'
        )");
                    // dd($gpa);
                    $color = $gpa[0]->grade == 'F' ? 'red' : 'black';
                    $html .= "<td style='font-size:11.5px !important; 'style='font-size:11.5px !important;color:$color '>" . $totalObtMarks . "</td>";
                    $html .= "<td style='font-size:11.5px !important; font-weight: 700;'>" . $totalMarks . "</td>";
                    $students_with_grade[$gpa[0]->grade] += 1;

                    $html .= "<td style='font-size:11.5px !important;color:$color '>" . $gpa[0]->grade . "</td>";
                    // dd( $html);
                    $html .= "<td style='font-size:11.5px !important; '>" . $gpa[0]->gpa . "</td>";
                    if ($totalObtMarks == 0 || (isset($gpa[0]) && $gpa[0]->grade == 'F')) {
                        $fail += 1;
                        $html .= "<td style='font-size:11.5px !important; color:red'>Fail</td>";
                    } else {
                        $pass += 1;

                        $html .= "<td style='font-size:11.5px !important;color:green '>Pass</td>";
                    }
                }
                $html .= '</tr></tbody></table>';
                $html .= '<div style="page-break-inside:avoid;page-break-after:always"></div>';
            }
        }
        ksort($students_with_grade);
        $getClassCode = $unique_student_ids[0];

        $classCodeCrieteria = DB::select("SELECT *
FROM CLASS_CODE_GRADE_CRIETERIA
WHERE
 CLASS_CODE_ID = (
    SELECT CLASS_CODE_ID
    FROM STUDENTS_ENROLLMENT
    WHERE STUDENT_ID = '$getClassCode'
)");
        //table
        $html .= '<div class="grid-container">
                    <div class="grid-item" style="width: 30%">
                    <h3 style="  text-decoration: underline;"> Result Statistics: </h3>
                        <p>Registered Students ' . count($unique_student_ids) . '</p>

                        <p>Absent In Final Exam 0</p>

                        <p>Fail Including
                            Absent Students ' . $fail . '</p>

                        <p>Fail Excluding
                            Absent Students 25</p>

                        <p>Pass Students ' . $pass . '</p>

                    </div>
                    <div class="grid-item" tyle="width: 70%">
                    <h3 style="width: 30% ;   text-decoration: underline;">  Grading Scheme:</h3>

                        <table class="table-container1" >
                            <thead>
                                <th>From</th>
                                <th>To</th>
                                <th>Grade</th>
                                <th>GPA</th>
                            </thead>
                            <tbody>';
        foreach ($classCodeCrieteria as $ccc) {

            $html .= '<tr>
                                                <td>' . $ccc->min_grade . '</td>
                                                <td>' . $ccc->max_grade . '</td>
                                                <td>' . $ccc->grade . '</td>
                                                <td>' . $ccc->gpa . '</td>
                                            </tr>';
        }
        $html .= '</tbody>
                        </table>
                    </div>
                </div>';



        $numStudents = array_values($students_with_grade);
        $maxCount = max($students_with_grade);
        //        dd(count($students_with_grade));
        $height_chart = count($students_with_grade) * 40;
        //        dd($height_chart);
        $html .= '<div class="chart" style="width:' . $height_chart . ' ">';
        $html .= '<h3 style="text-decoration: underline;"> Bar Graph: </h3>';
        $html .= '<div class="y-axis-label">Number of Students</div>'; // Add y-axis label

        // Loop through each grade and generate corresponding bar and label
        for ($i = 0; $i < count($grades); $i++) {
            $height = ($students_with_grade[$grades[$i]] / $maxCount) * 200; // Calculate bar height relative to the maximum count
            $left = 10 + $i * 50; // Set the horizontal position of the bar and label
            $lefts = $left + 15;
            $html .= '<div class="bar" style="height: ' .
                $height .
                'px; left: ' .
                $left .
                'px;">';

            // Check if the number of students is greater than zero
            if ($students_with_grade[$grades[$i]] > 0) {
                $html .= $students_with_grade[$grades[$i]];
            }

            $html .= '</div>';
            $html .= '<div class="label" style="left: ' . $lefts . 'px;"><span style="text-align:center ">' . $grades[$i] . '</span></div>';
        }


        $html .= '</div>';
        $html .= '<div class="x-axis-title">Grades</div>';


        $data = [
            'pcv' => $html,
            'students' => $numStudents,
            'grades' => $grades,
            'programs' => $program_detail

            // 'percentage' => $percentage
        ];
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.obe_marks', $data)->setPaper('a4', 'landscape');
        return $pdf->stream('NonOBE.pdf');
    }

    public function printPreviousObeSheetA4size(Request $request)
    {
        $offer_no = $request->offer_no;
        $course_id = $request->course_id;

        $active_offering = DB::table('all_offerings as ao')
            ->join('projects as pr', 'pr.project_id', '=', 'ao.project_id')
            ->join('faculties as f', 'f.faculty_id', '=', 'ao.faculty_id')
            ->join('programs as p', 'p.program_id', '=', 'ao.program_id')
            ->select('ao.*', 'f.faculty', 'p.program_name', 'pr.project')
            ->where('ao.offer_no', $offer_no)
            ->first();

        $course_name = DB::table('courses')
            ->select(DB::raw("course_code || ' ' || course_title as v_title, total_marks as v_total_marks"))
            ->where('course_id', function ($query) use ($offer_no) {
                $query->select('course_id')
                    ->from('course_offering_detail')
                    ->where('offer_no', $offer_no);
            })->first();

        $offer_types = $request->offer_type;
        $faculty = $active_offering->faculty;
        $course_title = $course_name->v_title;
        $lecturer = $active_offering->teacher;
        $project = $active_offering->project;
        $program = $active_offering->program_name;

        $nonObeSheet = DB::select("select student_id,
 (select roll_no from students_enrollment where student_id=a.student_id) as roll_no,
 (select gr_no from students_enrollment where student_id=a.student_id) as Gr_no,
 (select credit_hrs from courses where course_id=a.course_id) Credit_hrs,
 SESSIONAL_EXAM_ID,
 (select EXAM_TITLE from sessional_exam_types where sessional_exam_id=a.sessional_exam_id)||chr(10)||sub_activity Exam_Name,
 obtained_marks,
 total_marks,
 total_marks as  total_marks_for_sum,
 decode(sign(7-sessional_exam_id),1,obtained_marks,-1,obtained_marks) Mid,
 decode(sign(7-sessional_exam_id),1,total_marks,-1,total_marks) Mid_Total,
 decode(sign(7-sessional_exam_id),0,obtained_marks) Final,
 decode(sign(7-sessional_exam_id),0,total_marks) Final_Total,
 exam_date,
 (select nvl(Result_Status,'Pending') from course_offering_detail where offer_no=a.offer_no) as Result_Status,
 (select mid_attendance_status from student_course_Registeration where student_id=a.student_id and offer_no=a.offer_no) as mid_attendance_Status,
 (select final_attendance_status from student_course_Registeration where student_id=a.student_id and offer_no=a.offer_no) as Final_Attendance_Status,
 (select  round(P+A)||'-'||P||'-'||per from individual_std_attendance_per where student_id=a.student_id and offer_no=a.offer_no)  as  Attend_percentage
 from sessional_exams a
 where   offer_no = '$offer_no'");

        $result_status = DB::select("select nvl(Result_Status,'Pending')  as Result_Status from course_offering_detail where offer_no='$offer_no'");

        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Semester Exam Sheet -' . $offer_types);
        PDF::SetSubject('Semester Exam Sheet');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // Set the page orientation to landscape
        PDF::SetPageOrientation('L');

        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        $image = public_path("/hr_emp_official_image/avatar.png");

        $img_base64_encoded = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
        $imageContent = file_get_contents($img_base64_encoded);
        $path = tempnam(sys_get_temp_dir(), 'prefix');

        file_put_contents($path, $imageContent);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 3, "Date: ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(23, 3, date('d-M-y'));

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 8, "Offer No: ");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(23, 8, $offer_no);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 13, "Campus");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(23, 13, $project);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 18, "Program");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(23, 18, $program);

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text('220%', 6, $course_title);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text('240%', 11, 'By');

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text('232%', 16, $lecturer);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 23, "Result Status:");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(23, 23, $result_status[0]->result_status);

        $logo = public_path("/assets/images/hu_emp_profile.jpg");

        PDF::Image($logo, 85, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        $img_file = public_path("/assets/images/logo-hu-20.jpg");

        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 60, 35, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        PDF::SetFont('helvetica', 'B', 23);
        PDF::Text(98, 3, "HAMDARD UNIVERSITY");

        PDF::SetFont('helvetica', '', 10);
        PDF::Text(108, 13, $faculty);

        PDF::SetFont('helvetica', '', 10);
        PDF::Text(110, 18, "Semester Exam Sheet - " . $offer_types);

        $record = '<table border="1" cellspacing="0" cellpadding="0" style="font-size: 10px; text-align: center;">
                        <tr>
                            <td rowspan="2" width="2%"><strong>SNo</strong></td>
                            <td rowspan="2" width="6%"><strong>Student ID</strong></td>
                            <td rowspan="2" width="20%"><strong>Student Name</strong></td>
                            <td width="6%"><strong>Grade Summary</strong></td>
                        </tr>
                        <tr>
                            <td><table border="1" width="100%">
                                    <tr>
                                        <td><strong>Total Mark</strong> <br></td>
                                        <td><strong>Grade</strong> <br></td>
                                    </tr>
                                </table></td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td>938-2022</td>
                            <td>Maryam Anwar Arain</td>
                            <td><table border="1" width="100%">
                                    <tr>
                                        <td>-</td>
                                        <td>-</td>
                                    </tr>
                                </table></td>
                        </tr>
                    </table>';

        PDF::writeHTMLCell(420, 85, 2, 35, $record, 0, 0, 0, true, '', true);

        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('Student Attendance Percentage ' . $offer_types . '.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+
    }

    public function printPreviousCQIForm(Request $request)
    {
        $offer_no = $request->offer_no;
        $course_id = $request->course_id;

        $active_offering = DB::table('all_offerings as ao')
            ->join('projects as pr', 'pr.project_id', '=', 'ao.project_id')
            ->join('faculties as f', 'f.faculty_id', '=', 'ao.faculty_id')
            ->join('programs as p', 'p.program_id', '=', 'ao.program_id')
            ->select('ao.*', 'f.faculty', 'p.program_name', 'pr.project')
            ->where('ao.offer_no', $offer_no)
            ->first();

        $course_name = DB::table('courses')
            ->select(DB::raw("course_code || ' ' || course_title as v_title, total_marks as v_total_marks"))
            ->where('course_id', function ($query) use ($offer_no) {
                $query->select('course_id')
                    ->from('course_offering_detail')
                    ->where('offer_no', $offer_no);
            })->first();

        $offer_types = $request->offer_type;
        $faculty = $active_offering->faculty;
        $course_title = $course_name->v_title;
        $lecturer = $active_offering->teacher;
        $project = $active_offering->project;
        $program = $active_offering->program_name;

        $result_status = DB::select("select nvl(Result_Status,'Pending')  as Result_Status from course_offering_detail where offer_no='$offer_no'");

        $course_result = DB::select("select Grade,round(count(*)) total from sessional_exam_grade where offer_no='$offer_no' group by grade");

        $clo_query = DB::select("SELECT
    clo_outcomes outcome,
    COUNT(decode(sign(obtained_per - 50), - 1, 1)) not_achieved,
    (
        SELECT
            co_description
        FROM
            course_outcomes
        WHERE
                course_id = a.course_id
            AND co_id = a.clo_outcomes
    ) AS clo_description,
    (
        SELECT
            remarks
        FROM
            offer_no_cqi
        WHERE
                course_id = a.course_id
            AND co_id = a.clo_outcomes
            AND offer_no = '$offer_no'
    ) AS remarks
FROM
    batchstd_wise_courses_clo_outcomes a
WHERE
    offer_no = '$offer_no'
GROUP BY
    clo_outcomes,
    course_id
ORDER BY
    outcome ASC");

        $plo_query = DB::select("SELECT
    plo_outcomes                                                    outcome,
    COUNT(decode(sign(obtained_per - 50), - 1, 1))                   not_achieved,
    (
        SELECT
            remarks
        FROM
            offer_no_cqi
        WHERE
                course_id = a.course_id
            AND co_id = a.plo_outcomes
            AND offer_no = '$offer_no'
    )                                                               AS remarks
FROM
    batchstd_wise_courses_plo_outcomes a
WHERE
    offer_no = '$offer_no'
GROUP BY
    plo_outcomes,
    course_id
ORDER BY
    outcome ASC");

        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('COURSE CONTINUAL QUALITY IMPROVEMENT (CQI) FORM');
        PDF::SetSubject('COURSE CONTINUAL QUALITY IMPROVEMENT (CQI) FORM');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // Set the page orientation to landscape
        PDF::SetPageOrientation('L');

        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        $image = public_path("/hr_emp_official_image/avatar.png");

        $img_base64_encoded = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
        $imageContent = file_get_contents($img_base64_encoded);
        $path = tempnam(sys_get_temp_dir(), 'prefix');

        file_put_contents($path, $imageContent);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 3, "Date: ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(23, 3, date('d-M-y'));

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 8, "Offer No: ");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(23, 8, $offer_no);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 13, "Campus");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(23, 13, $project);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 18, "Program");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(23, 18, $program);

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text('220%', 6, $course_title);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text('240%', 11, 'By');

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text('232%', 16, $lecturer);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 23, "Result Status:");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(23, 23, $result_status[0]->result_status);

        $logo = public_path("/assets/images/hu_emp_profile.jpg");

        PDF::Image($logo, 85, 1, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        $img_file = public_path("/assets/images/logo-hu-20.jpg");

        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 60, 35, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        PDF::SetFont('helvetica', 'B', 23);
        PDF::Text(98, 3, "HAMDARD UNIVERSITY");

        PDF::SetFont('helvetica', '', 10);
        PDF::Text(108, 13, $faculty);

        PDF::SetFont('helvetica', '', 10);
        PDF::Text(110, 18, "Semester Exam Sheet - " . $offer_types);

        $regStd = 0;
        foreach ($course_result as $cr) {
            $regStd += $cr->total;
        }

        $record = '<table border="1" cellspacing="0" cellpadding="3" style="font-size: 10px;">
                        <tr>
                            <td colspan="2"><strong>COURSE RESULT</strong></td>
                        </tr>
                        <tr>
                            <td width="10%"><table border="1" cellspacing="0" cellpadding="3" style="text-align: center">
                                    <tr>
                                        <td>Number of Students Registered<br>' . $regStd . '</td>
                                    </tr>
                                </table>
                            </td>
                            <td><table border="1" cellspacing="0" cellpadding="3" style="text-align: center">
                                    <tr>';

        foreach ($course_result as $cr) {
            $record .= '<td>' . $cr->grade . '<br>' . $cr->total . '<br>(' . round($cr->total / $regStd * 100) . ' %)</td>';
        }

        $record .= '</tr>
                                </table></td>
                        </tr>
                        <tr>
                            <td width="10%"><table border="1" cellspacing="0" cellpadding="3" style="text-align: center">
                                    <tr>
                                        <td>Reason(s) if F\'s percentage is more than 20</td>
                                    </tr>
                                </table>
                            </td>
                            <td></td>
                        </tr>
                    </table>';

        PDF::writeHTMLCell(290, 85, 2, 35, $record, 0, 0, 0, true, '', true);

        $record2 = '<table border="1" cellspacing="0" cellpadding="3" style="font-size: 10px;">
                        <tr>
                            <td colspan="5"><strong>CLO & PLO Attainment (KPI 50%)</strong></td>
                        </tr>
                        <tr>
                            <td width="5%"><strong>Outcome</strong></td>
                            <td width="8%"><strong>No. of Students Achieved</strong></td>
                            <td width="8%"><strong>No. of Students Not Achieved</strong></td>
                            <td width="40%"><strong>Outcome<br> Description</strong></td>
                            <td width="39%"><strong>Remarks<br> If CLO / PLO not achieved</strong></td>
                        </tr>';

        foreach ($clo_query as $item) {
            $record2 .= '<tr>
                            <td>' . $item->outcome . '</td>
                            <td>' . $item->not_achieved . '</td>
                            <td>' . $item->not_achieved . '</td>
                            <td>' . $item->clo_description . '</td>
                            <td>' . $item->remarks . '</td>
                        </tr>';
        }

        foreach ($plo_query as $item) {
            $record2 .= '<tr>
                            <td>' . $item->outcome . '</td>
                            <td>' . $item->not_achieved . '</td>
                            <td>' . $item->not_achieved . '</td>
                            <td></td>
                            <td>' . $item->remarks . '</td>
                        </tr>';
        }

        $record2 .= '</table>';

        PDF::writeHTMLCell(290, 85, 2, 75, $record2, 0, 0, 0, true, '', true);

        $record3 = '<table border="1" cellspacing="0" cellpadding="3" style="font-size: 10px;">
                        <tr>
                            <td colspan="2"><strong>COMMENTS</strong></td>
                        </tr>
                        <tr>
                            <td>1. Explain how you incorporated suggestions by previous teacher. If any suggestion was not
considered, then please justify.</td>
                            <td>2. Suggest any changes for future delivery of the course to improve student\'s performance.</td>
                        </tr>
                    </table>';

        PDF::writeHTMLCell(290, 85, 2, 140, $record3, 0, 0, 0, true, '', true);

        $record4 = '<table border="0" cellspacing="0" cellpadding="3" style="font-size: 10px; text-align: center">
                        <tr>
                            <td><table border="0" cellspacing="0" cellpadding="3" >
                            <tr><td width="15%">Name &<br>Designation:</td>
                            <td width="40%">_______________________________<br>(Course Instructor)</td>
                            <td width="15%">Signature<br>with date:</td>
                            <td width="30%">________________________</td></tr>
</table></td>
                            <td><table border="0" cellspacing="0" cellpadding="3" >
                            <tr><td width="15%">Name &<br>Designation:</td>
                            <td width="40%">_______________________________<br>(Course Instructor)</td>
                            <td width="15%">Signature<br>with date:</td>
                            <td width="30%">________________________</td></tr>
</table></td>
                        </tr>
                    </table>';

        PDF::writeHTMLCell(290, 85, 2, 175, $record4, 0, 0, 0, true, '', true);

        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('Student Attendance Percentage ' . $offer_types . '.pdf', 'I');

        //============================================================+
        // END OF FILE
        //============================================================+
    }

    public function printPreviousCourseProfile(Request $request)
    {
        $user = Session::get('userinfo');

        $course_id = $request->course_id;
        $offer_no = $request->offer_no;

        $project = DB::select(" SELECT PROJECT FROM PROJECTS   WHERE PROJECT_ID = '$user->project_id'  ");
        $fac = DB::select("SELECT FACULTY FROM FACULTIES   WHERE FACULTY_ID =  '$user->faculty_id'  ");
        // set document information
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Print Course Profile');
        PDF::SetSubject('Print Course Profile');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // Set the page orientation to landscape
        PDF::SetPageOrientation('p');

        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        $image = public_path("/hr_emp_official_image/avatar.png");

        $img_base64_encoded = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
        $imageContent = file_get_contents($img_base64_encoded);
        $path = tempnam(sys_get_temp_dir(), 'prefix');

        file_put_contents($path, $imageContent);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(2, 3, "Date: ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(10, 3, date('d-M-y D H:i A'));

        $name_email = DB::select("SELECT EMP_NAME , OFFICIAL_EMAIL  FROM EMPLOYEES   WHERE EMP_ID =
                                                         (SELECT EMP_ID FROM COURSE_OFFERING_DETAIL   WHERE OFFER_NO =  '$request->offer_no') ");


        $course_detail = DB::select("select
 COURSE_ID,
 COURSE_TITLE||' ('||credit_hrs||' CH)' as COURSE_TITLE,
 CREDIT_HRS,
 COURSE_TYPE,
 COURSE_DESCRIPTION,
 COURSE_STATUS,
 FACULTY_ID,
 COURSE_CODE,
 COURSE_OBJECTIVES,
 COURSE_TOPICS,
 RECOMENDED_BOOKS,
 DELIVERY_METHODS,
 ASSESSMENT_METHODS,
 CONTACT_HRS
 from courses a
 where course_id='$course_id'");

        $col_query = DB::select("select co_id,co_description,course_id as course_id1,
  PO1DOMAINID,
  PO2DOMAINID,
  PO3DOMAINID,
  PO4DOMAINID,
  PO5DOMAINID,
  PO6DOMAINID,
  PO7DOMAINID,
  PO8DOMAINID,
  PO9DOMAINID,
  PO10DOMAINID,
  PO11DOMAINID,
  PO12DOMAINID,
  PO13DOMAINID,
  PO14DOMAINID,
  PO15DOMAINID
 from course_outcomes
 where course_id='$course_id'");

        $lecture = DB::select("select * from course_outline
 where course_id='$course_id'");


        $clos = DB::select("select
 (select sno from sessional_exam_types where sessional_exam_id=a.sessional_exam_id) as sno,
 (select exam_title from sessional_exam_types where sessional_exam_id=a.sessional_exam_id) as Exam_Type,
 (select sum(total_marks) from sessional_exams_activities where sessional_exam_id=a.sessional_exam_id and offer_no='$request->offer_no') Total_Marks,
 max(decode(CLOS,'(CLO-1)',total_marks))  CLO1,
 max(decode(CLOS,'(CLO-2)',total_marks))  CLO2,
 max(decode(CLOS,'(CLO-3)',total_marks))  CLO3,
 max(decode(CLOS,'(CLO-4)',total_marks))  CLO4,
 max(decode(CLOS,'(CLO-5)',total_marks))  CLO5,
 max(decode(CLOS,'(CLO-6)',total_marks))  CLO6,
 max(decode(CLOS,'(CLO-7)',total_marks))  CLO7,
 max(decode(CLOS,'(CLO-8)',total_marks))  CLO8,
 max(decode(CLOS,'(CLO-9)',total_marks))  CLO9,
 max(decode(CLOS,'(CLO-10)',total_marks)) CLO10
 from
 (select sessional_exam_id,substr(co_id_po_id_bt,1,7) CLOS,
  round(sum(total_marks)/(select sum(total_marks) from sessional_exams_activities where offer_no='$request->offer_no' and total_marks is not null and substr(co_id_po_id_bt,1,7)=substr(ss.co_id_po_id_bt,1,7) )*100,2) total_marks,
            row_number() OVER ( partition by sessional_exam_id order by 2) rn
 from sessional_exams_activities ss
 where offer_no='$request->offer_no'
 group by sessional_exam_id,substr(co_id_po_id_bt,1,7)) a
 group by sessional_exam_id
 order by sno");

        $logo = public_path("/assets/images/hu_emp_profile.jpg");

        PDF::Image($logo, 51, 1, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        $img_file = public_path("/assets/images/logo-hu-20.jpg");

        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        PDF::Image($img_file, 25, 45, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        PDF::SetFont('helvetica', 'B', 23);
        PDF::Text(70, 3, "HAMDARD UNIVERSITY");

        PDF::SetFont('helvetica', '', 11);
        PDF::Text(70, 13, $project[0]->project);

        PDF::SetFont('helvetica', '', 11);
        PDF::Text(70, 18, $fac[0]->faculty);

        $style1 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(0, 25, 210, 25, $style1);

        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(8, 30, "Course Title: " . $course_detail[0]->course_title);

        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(8, 38, "Pre-requisites: " . $course_detail[0]->course_title);

        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(8, 46, "Instructor: " . $name_email[0]->emp_name . '-(' . $name_email[0]->official_email . ')');

        PDF::SetFont('helvetica', 'B', 13);
        PDF::Text(8, 60, "Course Objectives: ");

        PDF::SetFont('helvetica', '', 10);
        //PDF::Text(8, 67, "Lorem Ipsum es simplemente el texto de relleno de las imprentas y archivos de texto.<br> Lorem Ipsum ha sido el texto de rellenoestándar de las industrias desde el año 1500, cuando un impresor ");

        $html1 = nl2br($course_detail[0]->course_objectives);

        PDF::writeHTML($html1, true, false, true, false, '');

        PDF::SetFont('helvetica', 'B', 13);
        PDF::Text(8, 95, "Course Topics / Major Contents:");

        PDF::SetFont('helvetica', '', 10);
        $html2 = nl2br($course_detail[0]->course_topics);

        PDF::writeHTML($html2, true, false, true, false, '');

        PDF::SetFont('helvetica', 'B', 13);
        PDF::Text(8, 153, "Recomended Books:");
        PDF::SetFont('helvetica', '', 10);
        $html3 = nl2br($course_detail[0]->recomended_books);

        PDF::writeHTML($html3, true, false, true, false, '');

        PDF::SetFont('helvetica', 'B', 13);
        PDF::Text(8, 180, "Course Learning Outcomes (CLOs)");

        PDF::SetFont('helvetica', '', 8);
        $html4 = '<table border="1" cellpadding="5">
                        <tr>
                            <td width="8%"><strong>CLOs</strong></td>
                            <td width="62%"><strong>CLO Description</strong></td>
                            <td width="30%"><strong>PLOs</strong></td>
                        </tr>';

        foreach ($col_query as $object) {
            $plos = '';
            foreach ($object as $key => $value) {
                if (strpos($key, 'po') === 0 && $value !== null) {

                    $taxonomy = DB::select("select * from taxonomy_domain where domain_id = '$value' ");


                    // Extract the number from the key
                    $poNumber = substr($key, 2, -8); // This removes 'po' from the start and 'domainid' from the end
                    $ploName = "PLO-" . $poNumber; // Create the PLO name

                    // Append the new PLO name and its value to the list of PLOs for this object
                    $plos .= !empty($plos) ? ', ' : ''; // Add a comma between PLOs
                    $plos .= $ploName . ' (' . $value . ' - ' . $taxonomy[0]->domain . ')';
                }
            }
            $html4 .= '<tr>
                            <td>' . htmlspecialchars($object->co_id) . '</td>
                            <td>' . htmlspecialchars($object->co_description) . '</td>
                            <td>' . htmlspecialchars($plos) . '</td>
                        </tr>';
        }

        $html4 .= '</table>';

        PDF::writeHTMLCell(200, 85, 8, 190, $html4, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)


        PDF::AddPage();

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        $img_file = public_path("/assets/images/logo-hu-20.jpg");

        PDF::Image($img_file, 25, 70, 150, 150, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        PDF::SetFont('helvetica', 'B', 13);
        PDF::Text(8, 8, "Delivery Methods:");
        PDF::SetFont('helvetica', '', 10);
        $html5 = nl2br($course_detail[0]->delivery_methods);

        PDF::writeHTML($html5, true, false, true, false, '');

        PDF::SetFont('helvetica', 'B', 13);
        PDF::Text(8, 25, "CLOs Assessment Mechanism & Grading Policy");

        PDF::SetFont('helvetica', '', 8);
        $html6 = '<table border="1" cellpadding="5">
                        <tr>
                            <td width="18%"><strong>Assessment Method</strong></td>
                            <td width="9%" align="center"><strong>Marks (%)</strong></td>
                            <td width="9%" align="center"><strong>CLO-1 (%)</strong></td>
                            <td width="9%" align="center"><strong>CLO-2 (%)</strong></td>
                            <td width="9%" align="center"><strong>CLO-3 (%)</strong></td>
                            <td width="9%" align="center"><strong>CLO-4 (%)</strong></td>
                            <td width="9%" align="center"><strong>CLO-5 (%)</strong></td>
                            <td width="9%" align="center"><strong>CLO-6 (%)</strong></td>
                            <td width="9%" align="center"><strong>CLO-7 (%)</strong></td>
                            <td width="9%" align="center"><strong>CLO-8 (%)</strong></td>
                        </tr>';

        $totalMarks = 0;
        $clo1 = 0;
        $clo2 = 0;
        $clo3 = 0;
        $clo4 = 0;
        $clo5 = 0;
        $clo6 = 0;
        $clo7 = 0;
        $clo8 = 0;
        foreach ($clos as $row) {

            $totalMarks += $row->total_marks;
            $clo1 += $row->clo1;
            $clo2 += $row->clo2;
            $clo3 += $row->clo3;
            $clo4 += $row->clo4;
            $clo5 += $row->clo5;
            $clo6 += $row->clo6;
            $clo7 += $row->clo7;
            $clo8 += $row->clo8;

            $html6 .= '<tr>
                            <td>' . $row->exam_type . '</td>
                            <td align="center">' . $row->total_marks . '</td>
                            <td align="center">' . $row->clo1 . '</td>
                            <td align="center">' . $row->clo2 . '</td>
                            <td align="center">' . $row->clo3 . '</td>
                            <td align="center">' . $row->clo4 . '</td>
                            <td align="center">' . $row->clo5 . '</td>
                            <td align="center">' . $row->clo6 . '</td>
                            <td align="center">' . $row->clo7 . '</td>
                            <td align="center">' . $row->clo8 . '</td>
                        </tr>';
        }

        $html6 .= '<tr>
                        <td>&nbsp;</td>
                        <td align="center">' . $totalMarks . '</td>
                        <td align="center">' . $clo1 . '</td>
                        <td align="center">' . $clo2 . '</td>
                        <td align="center">' . $clo3 . '</td>
                        <td align="center">' . $clo4 . '</td>
                        <td align="center">' . $clo5 . '</td>
                        <td align="center">' . $clo6 . '</td>
                        <td align="center">' . $clo7 . '</td>
                        <td align="center">' . $clo8 . '</td>
                    </tr>';


        $html6 .= '</table>';

        PDF::writeHTMLCell(200, 85, 8, 33, $html6, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)

        PDF::SetFont('helvetica', 'B', 13);
        PDF::Text(8, 110, "Lecture Breakdown");

        PDF::SetFont('helvetica', '', 8);
        $html7 = '<table border="1" cellpadding="5">
                        <tr>
                            <td width="50"><strong>Week</strong></td>
                            <td width="450"><strong>Topic</strong></td>
                            <td width="200"><strong>Lab Topic</strong></td>
                        </tr>';

        foreach ($lecture as $lec) {
            $html7 .= '<tr>
                            <td>' . $lec->week_no . '</td>
                            <td>' . $lec->topic . '</td>
                            <td>' . $lec->lab_topic . '</td>
                        </tr>';
        }

        $html7 .= '</table>';

        PDF::writeHTMLCell(200, 85, 8, 118, $html7, 0, 0, 0, true, '', true);
        //PDF::writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)

        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('Course Profile ' . $offer_no . '.pdf', 'I');
    }

    public function assessment_type_row_delete(Request $request)
    {
        $rowId = $request->row_id;

        DB::table('sessional_exams_activities')->where('rowid', $rowId)->delete();

        return redirect('/enter/student/exam')->with('success', 'Row Deleted Successfully');
    }

    public function assessment_type_delete(Request $request)
    {
        $userprofile = session()->get('userinfo');
        $selectedItems = $request->input('selectedItems');
        $selectedItemsOffer = $request->input('selectedItemsOffer')[0];

        foreach ($selectedItems as $item) {
            DB::table('sessional_exams_activities')->where('rowid', $item)->delete();

            $sessional_exam = DB::table('sessional_exams')
                ->select('*')
                ->where('activity_rowid', $item)
                ->where('offer_no', $selectedItemsOffer)
                ->count();

            if ($sessional_exam > 0) {
                DB::table('sessional_exams')
                    ->where('activity_rowid', $item)
                    ->where('offer_no', $selectedItemsOffer)
                    ->delete();
            }
        }

        /*if ($selectedItems != null) {
            // dd($request->selectedItems,$request->emp_id,$data);

            //$data = DB::table('sessional_exams_activities')->whereIn('rowid', $rowId)->delete();

            $sessional_exam = DB::table('sessional_exams')
                ->select('*')
                ->where('activity_rowid', $rowId)
                ->where('offer_no', $offer_no)
                ->count();
            dd($sessional_exam);

            if($sessional_exam > 0){

            }

        } else {
            return response()->json(['error' => true]);
        }*/

        return response()->json(['success' => true]);
    }

    public function getCourseFaculty(Request $request)
    {
        $offer_no = $request->input('offer_no');

        $sql = DB::table('all_offerings')->select('faculty_id')->where('offer_no', '=', $offer_no)->first();

        if ($sql->faculty_id == 7) {
            $id = '1002892';
        } else {
            $id = '';
        }

        return $id;
    }
}
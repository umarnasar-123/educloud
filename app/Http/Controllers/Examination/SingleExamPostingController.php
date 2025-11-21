<?php

namespace App\Http\Controllers\Examination;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Session;

class SingleExamPostingController extends Controller
{
    public function index()
    {
        $searchofferno = [];
        return view('examination.single_exam_posting.single_exam_posting', ['searchofferno' => $searchofferno]);
    }
    public function exam_posting_result(Request $request)
    {
        //        dd($request->searchofferno);
        $result_query = DB::select("
        select
        offer_type,
        course_id,
        (select course_title from courses where course_id=a.course_id) as course_title,
        emp_id,
        Teacher,
        offer_id,
        a.offer_no,
        total_marks,
        'OBE Sheet' Print_Sheet,
        'Non OBE Sheet' Print_Sheet2,
        nvl(Result_status,'Pending') as Result_Status,
        case
        when  Result_status='Completed' then
                'Post Me'
        else
                null
        end Post_Me
        from all_offerings a
        where offer_no='" . $request->searchofferno . "'
        --or    emp_id=:p2030_emp_id_for_search
        order by teacher,course_title
                ");
        //        dd($result_query);
        return view('examination.single_exam_posting.single_exam_posting', ['searchofferno' => $result_query]);
    }
    
    public function singlePosting(Request $request)
    {
        //        dd($request->offer_no);
        $ofertype = Session::get('ofer_type');
        //        dd($ofertype);
        $user   = Session::get('userinfo');
        $emp_code = $user->emp_id;
        //            dd($ofer);
        DB::statement("
        INSERT INTO students_exams(
            roll_no, STUDENT_ID, CLASS_CODE_id, SEMESTER_ID, offer_no, offer_type, COURSE_ID, EMP_ID,
            entry_date, entry_user, EXAM_DATE, WRITTEN_TEST, WRITTEN_TEST_OBT, other_Grade
        )
        SELECT
            MAX(roll_no),
            student_id,
            (SELECT class_code_id FROM students_enrollment WHERE student_id = a.student_id),
            (SELECT semester_id FROM main_class_codes
             WHERE class_code_id = (SELECT class_code_id FROM students_enrollment WHERE student_id = a.student_id)
            ),
            offer_no,
            '" . $request->offer_type . "',
            (SELECT NVL(base_course_id, course_id)
             FROM student_course_reg_report
             WHERE offer_no = a.offer_no AND student_id = a.student_id
            ) AS course_id,
            MAX(emp_id),
            SYSDATE,
            '" . $emp_code . "',
            SYSDATE,
            SUM(total_marks),
            ROUND(SUM(obtained_marks)),
            CASE
                WHEN (SELECT COUNT(*) FROM I_Grade_Semester_students
                      WHERE offer_no = a.offer_no AND student_id = a.student_id) > 0
                THEN 'I'
                WHEN (SELECT COUNT(*) FROM w_Grade_Semester_students
                      WHERE offer_no = a.offer_no AND student_id = a.student_id) > 0
                THEN 'W'
            END AS other_grade
        FROM sessional_exams a
        WHERE offer_no = '" . $request->offer_no . "'
        GROUP BY student_id, offer_no
    ");

        // Run UPDATE query separately
        DB::statement("
        UPDATE course_offering_detail
        SET result_status = 'Posted'
        WHERE offer_no = '" . $request->offer_no . "'
    ");

        return redirect()->back()->with('message', 'All Exam Posted Successfully!');
    }
}

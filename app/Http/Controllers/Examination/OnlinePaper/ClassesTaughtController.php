<?php

namespace App\Http\Controllers\Examination\OnlinePaper;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Session;

class ClassesTaughtController extends Controller
{
    public function index(Request $request)
    {
        $user   = Session::get('userinfo');
        $emp_code = $user->emp_id;
        // dd(1);
        //         $result = DB::select(
        //             "
        // select a.offer_type,
        // a.course_id,
        // (select credit_hrs from courses where course_id=a.course_id) as Credit_Hrs,
        // case
        //  when (select credit_hrs from courses where course_id=a.course_id)=1 then
        //     (select 16*nvl(contact_hrs,3) from courses where course_id=a.course_id)
        //  else
        //     16*(select credit_hrs from courses where course_id=a.course_id)
        // end Contact_Hrs,
        // a.emp_id,a.offer_no,
        // (select course_title from courses where course_id=a.course_id) as Course,
        // sum(decode(class_type,'Regular',calculate_hrs(timings),'Regular2',calculate_hrs(timings),'Regular3',calculate_hrs(timings))) as Schedule_Hrs,
        // sum(decode(class_type,'Makeup',calculate_hrs(timings),'Makeup1',calculate_hrs(timings),'Makup2',calculate_hrs(timings))) as Makup_Hrs,
        // sum(decode(status,'P',calculate_hrs(timings))) as Thought_Hrs,
        // sum(decode(status,'A',calculate_hrs(timings))) - nvl(sum(decode(class_type,'Makeup',calculate_hrs(timings),'Makeup1',calculate_hrs(timings),'Makup2',calculate_hrs(timings))),0) as Missing_Hrs,
        // 'Show Detail' as Show_Detail
        // from saved_monitoring_Sheet a
        // where offer_type in (Select distinct offer_type from active_offerings)
        // and received_in_edp='Yes'
        // and (
        //       a.emp_id='" . $emp_code . "'
        //       or (a.emp_id='" . $emp_code . "')
        //      )
        // group by emp_id,offer_no,course_id,offer_type
        // order by to_number(substr(a.offer_type,-4)) desc,to_number( decode(substr(a.offer_type,1,2),'Sp',1,'Su',2,'Fa',3)),course
        // "
        //         );

        $result = DB::select("
SELECT
    a.offer_type,
    a.course_id,
    (SELECT credit_hrs FROM courses WHERE course_id = a.course_id) AS Credit_Hrs,
    CASE
        WHEN (SELECT credit_hrs FROM courses WHERE course_id = a.course_id) = 1 THEN
            (SELECT 16 * IFNULL(contact_hrs, 3) FROM courses WHERE course_id = a.course_id)
        ELSE
            16 * (SELECT credit_hrs FROM courses WHERE course_id = a.course_id)
    END AS Contact_Hrs,
    a.emp_id,
    a.offer_no,
    (SELECT course_title FROM courses WHERE course_id = a.course_id) AS Course,
    SUM(
        CASE
            WHEN a.class_type IN ('Regular', 'Regular2', 'Regular3')
            THEN CAST(a.timings AS DECIMAL(5,2))
            ELSE 0
        END
    ) AS Schedule_Hrs,
    SUM(
        CASE
            WHEN a.class_type IN ('Makeup', 'Makeup1', 'Makup2')
            THEN CAST(a.timings AS DECIMAL(5,2))
            ELSE 0
        END
    ) AS Makup_Hrs,
    SUM(
        CASE
            WHEN a.status = 'P'
            THEN CAST(a.timings AS DECIMAL(5,2))
            ELSE 0
        END
    ) AS Thought_Hrs,
    (
        SUM(CASE WHEN a.status = 'A' THEN CAST(a.timings AS DECIMAL(5,2)) ELSE 0 END) -
        IFNULL(SUM(CASE WHEN a.class_type IN ('Makeup', 'Makeup1', 'Makup2') THEN CAST(a.timings AS DECIMAL(5,2)) ELSE 0 END), 0)
    ) AS Missing_Hrs,
    'Show Detail' AS Show_Detail
FROM
    saved_monitoring_Sheet a
WHERE
    a.offer_type IN (SELECT DISTINCT offer_type FROM active_offerings)
    AND a.received_in_edp = 'Yes'
    AND a.emp_id = '" . $emp_code . "'
GROUP BY
    a.emp_id, a.offer_no, a.course_id, a.offer_type
ORDER BY
    CAST(SUBSTR(a.offer_type, -4) AS UNSIGNED) DESC,
    FIELD(SUBSTR(a.offer_type, 1, 2), 'Sp', 'Su', 'Fa'),
    Course
");


        return view('examination.online_paper.class_taughts', ['result' => $result]);
    }

    public function result(Request $request)
    {
        $user   = Session::get('userinfo');
        //dd($user);
        $emp_code = $user->emp_id;
        //        $subject = DB::select("select * from active_offerings where emp_id = '".$emp_code."'");
        $subject = DB::select("select * from active_offerings where emp_id = '1004884'");
        foreach ($subject as $key => $item) {
            dd($subject);
            $insert_request_item = DB::insert("
        INSERT INTO employee_online_paper (offer_type, offer_no, course_title, activity, total_marks,
submission_start_from_date,submission_due_date,submission_due_time,uploaded_on_date,
teacher_submission_due_date,emp_id,id,name,mime_type,paper_type)
VALUES ('','','','',null,'','',null,'','','" . $emp_code . "','','','','')
                    ");
        }
    }
}

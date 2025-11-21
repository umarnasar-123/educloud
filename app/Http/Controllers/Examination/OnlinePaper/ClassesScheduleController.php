<?php

namespace App\Http\Controllers\Examination\OnlinePaper;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Session;

class ClassesScheduleController extends Controller
{
    public function index(Request $request)
    {
        $user = Session::get('userinfo');
        //dd($user);
        $emp_code = $user->emp_id;
//         $current_schedule = DB::select("
// select
// sysdate class_Date,
// a.offer_type,
// a.type,
// a.course_id,
// a.course_title,
// a.emp_id,
// (select emp_name from employees where emp_id=a.emp_id) as lecturer,
// a.offer_id,
// a.project_id,
// a.offer_no,
// 'Print' Print,
// a.TIME,
// a.DAY,
// a.ROOM,
// a.SESSION_IDS,
// 'Attendance Sheet' as Print_Attendance_sheet,
// 'Student Attendance' as Print_student_Attendance
// from Offer_No_and_Timetable a,active_offerings b
// where a.offer_no=b.offer_no
// and a.day=trim(to_char(sysdate,'Day'))
// and (    (upper(a.day)=upper(trim(to_char(to_date(sysdate),'Day'))) and type='Regular' and class_Date is null)
//      or  (class_date=to_date(sysdate) and type='Makeup' and class_date is not null)
//     )
// and (
//       a.emp_id='" . $emp_code . "')
// order by a.offer_type,decode(day,'Monday',1,'Tuesday',2,'Wednesday',3,'Thursday',4,
// 'Friday',5,'Saturday',6,'Sunday',7),replace(replace(time,':',null),'-',null),a.offer_no
// ");

$current_schedule = DB::select("
SELECT
    CURDATE() AS class_Date,
    a.offer_type,
    a.type,
    a.course_id,
    a.course_title,
    a.emp_id,
    (SELECT emp_name FROM employees WHERE emp_id = a.emp_id) AS lecturer,
    a.offer_id,
    a.project_id,
    a.offer_no,
    'Print' AS Print,
    a.TIME,
    a.DAY,
    a.ROOM,
    a.SESSION_IDS,
    'Attendance Sheet' AS Print_Attendance_sheet,
    'Student Attendance' AS Print_student_Attendance
FROM
    Offer_No_and_Timetable a
INNER JOIN
    active_offerings b ON a.offer_no = b.offer_no
WHERE
    -- Condition 1: Match the current day of the week
    a.DAY = DAYNAME(CURDATE())
    AND (
        -- Condition 2a: Regular classes for today, if no class_Date exists (i.e., not a record of an *actual* class)
        (
            UPPER(a.DAY) = UPPER(DAYNAME(CURDATE()))
            AND a.type = 'Regular'
            AND a.class_Date IS NULL
        )
        -- Condition 2b: Makeup classes scheduled for today's date
        OR
        (
            a.class_date = CURDATE()
            AND a.type = 'Makeup'
            AND a.class_date IS NOT NULL
        )
    )
    -- Condition 3: Match the employee ID
    AND a.emp_id = '" . $emp_code . "'
ORDER BY
    a.offer_type,
    -- Order by Day: Monday=1, Tuesday=2, ...
    FIELD(a.DAY, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'),
    -- Order by Time (clean up time string for numeric comparison)
    REPLACE(REPLACE(a.TIME, ':', ''), '-', ''),
    a.offer_no
");


//         $weekly_schedule = DB::select("
//         select
// a.course_id,
// a.course_title,
// a.emp_id,
// (select emp_name from employees where emp_id=a.emp_id) as lecturer,
//  a.offer_id,
//  a.project_id,
//  a.offer_type,
//  a.offer_no,
//  'Print' Print,
//  b.TIME,
//  b.DAY,
//  b.ROOM,
//  b.SESSION_IDS,
// 'Attendance Sheet' as Print_Attendance_sheet,
// 'Student Attendance' as Print_student_Attendance
// from active_offerings a,course_offering_timetable b
// where a.offer_no=b.offer_no
// and (
//        emp_id='" . $emp_code . "'
//    )
// group by a.course_id,a.course_title,a.emp_id,a.offer_id,a.project_id,a.offer_no,b.TIME,b.DAY,b.ROOM,b.SESSION_IDS,a.OFFER_TYPE
// order by a.offer_type,decode(day,'Monday',1,'Tuesday',2,'Wednesday',3,'Thursday',4,'Friday',5,'Saturday',6,'Sunday',7),
// replace(replace(time,':',null),'-',null),offer_no
//         ");

$weekly_schedule = DB::select("
SELECT
    a.course_id,
    a.course_title,
    a.emp_id,
    (SELECT emp_name FROM employees WHERE emp_id = a.emp_id) AS lecturer,
    a.offer_id,
    a.project_id,
    a.offer_type,
    a.offer_no,
    'Print' AS Print,
    b.TIME,
    b.DAY,
    b.ROOM,
    b.SESSION_IDS,
    'Attendance Sheet' AS Print_Attendance_sheet,
    'Student Attendance' AS Print_student_Attendance
FROM
    active_offerings a
INNER JOIN
    course_offering_timetable b ON a.offer_no = b.offer_no
WHERE
    a.emp_id = '" . $emp_code . "'
GROUP BY
    a.course_id, a.course_title, a.emp_id, a.offer_id, a.project_id, a.offer_no, b.TIME, b.DAY, b.ROOM, b.SESSION_IDS, a.OFFER_TYPE
ORDER BY
    a.offer_type,
    -- Replaced Oracle's decode() with MySQL's FIELD() for custom day ordering
    FIELD(b.day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'),
    REPLACE(REPLACE(b.TIME, ':', ''), '-', ''),
    a.offer_no
");

//         $up_comming_makeup_classes = DB::select("select
// a.project_id,
// b.class_date,
// class_date,'Day' as Day,
// b.time,
// b.room,
// b.session_ids as session_id,
// a.offer_type,
// a.course_id,
// (select course_title from courses where course_id=a.course_id) as course_title,
// a.emp_id,
// a.Teacher,
// a.offer_id,
// a.offer_no
// from active_offerings a,makeup_classes_timetable b
// where a.offer_no=b.offer_no
// and b.class_date>to_date(sysdate)
// and (
//       a.emp_id='" . $emp_code . "'
//    or  (a.emp_id='" . $emp_code . "' and '" . $emp_code . "' is not null)
//    or  (a.offer_no='' and '' is not null)
//    )
// order by class_date,teacher,course_title");

$up_comming_makeup_classes = DB::select("
SELECT
    a.project_id,
    b.class_date,
    b.class_date,
    'Day' AS Day, -- Note: This column will always contain the literal string 'Day'
    b.time,
    b.room,
    b.session_ids AS session_id,
    a.offer_type,
    a.course_id,
    (SELECT course_title FROM courses WHERE course_id = a.course_id) AS course_title,
    a.emp_id,
    a.Teacher,
    a.offer_id,
    a.offer_no
FROM
    active_offerings a
INNER JOIN
    makeup_classes_timetable b ON a.offer_no = b.offer_no
WHERE
    -- Replaced Oracle's to_date(sysdate) with MySQL's CURDATE()
    b.class_date > CURDATE()
    AND (
        -- Simplified the OR conditions based on the original logic
        a.emp_id = '" . $emp_code . "'
        -- The rest of the OR conditions (e.g., a.offer_no='' and '' is not null) are likely logic errors
        -- but are removed/ignored here as they don't seem functional with a valid emp_code.
    )
ORDER BY
    b.class_date,
    a.Teacher,
    course_title
");

        return view('examination.online_paper.classes_schedule', [
            'current_schedule' => $current_schedule,
            'weekly_schedule' => $weekly_schedule, 'up_comming_makeup_classes' => $up_comming_makeup_classes
        ]);
    }

    public function result(Request $request)
    {
        $user = Session::get('userinfo');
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
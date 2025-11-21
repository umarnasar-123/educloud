<?php

namespace App\Http\Controllers\Examination\OnlinePaper;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Session;

class ExamScheduleController extends Controller
{
    public function index(Request $request)
    {
        $user   = Session::get('userinfo');
        $emp_code = $user->emp_id;
        $exam_schedule = DB::select("
select
a.offer_type||' ('|| (select exam_type from examtimetable_header where exam_id=b.exam_id)||')' Offer_type,
b.Exam_Date,
b.Exam_Time,
to_char(b.exam_Date,'Day') As Day,
a.course_id,
a.course_title,
a.emp_id,
(select emp_name from employees where emp_id=a.emp_id) as lecturer,
a.offer_no
from active_offerings a,examtimetable b
where a.offer_no=b.offer_no
and   b.exam_id in (Select exam_id from examtimetable_header where status_for_student='Show')
and (
       a.emp_id='" . $emp_code . "')
order by a.offer_id desc,b.exam_date
");

        return view('examination.online_paper.exam_schedule', ['exam_schedule' => $exam_schedule]);
    }
}

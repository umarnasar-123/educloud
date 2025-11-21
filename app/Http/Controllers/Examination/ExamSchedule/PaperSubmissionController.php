<?php

namespace App\Http\Controllers\Examination\ExamSchedule;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Session;

class PaperSubmissionController extends Controller
{
    // public function create(Request $request)
    // {
    //     $offers = [];
    //     $offer_type = DB::select("select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type1,
    //    to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual union all select
    //    to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type1,
    //    to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual union all select
    //    to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type1,
    //    to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual union all select
    //    'Spring-'||to_char(sysdate,'YYYY') type1,
    //    'Spring-'||to_char(sysdate,'YYYY') type2 from dual union all
    //    select 'Summer-'||to_char(sysdate,'YYYY'),
    //    'Summer-'||to_char(sysdate,'YYYY') from dual union all
    //    select 'Fall-'||to_char(sysdate,'YYYY'),'Fall-'||to_char(sysdate,'YYYY') from dual");
    //     $project = DB::select("select project,project_id from projects order by project_id");
    //     $faculty = DB::select("select faculty,faculty_id from faculties order by faculty");
    //     $activity = DB::select("select distinct activity a,activity b from ONLINE_PAPER_SUBMISSION_SCHEDULE");

    //     return view('examination.exam_schedule.paper_submission.index', [
    //         'offers' => $offers, 'offer_type' => $offer_type,
    //         'project' => $project, 'faculty' => $faculty, 'activity' => $activity
    //     ]);
    // }

//     public function result(Request $request)
//     {
//         $offers = DB::select("
//        select a.offer_type, a.OFFER_NO, a.COURSE_TITLE, a.TEACHER, b.PAPER_TYPE,b.uploaded_on_date,
// case
//  when (select count(*) from employee_online_paper where offer_no = b.offer_no)>0 THEN
//   'Submitted'
//  else
//     'Not Submitted'
// end Status
// from ALL_OFFERINGS a, EMPLOYEE_ONLINE_PAPER b
// where b.OFFER_no(+) = a.OFFER_NO and a.FACULTY_ID ='" . $request->faculty . "' and a.PROJECT_ID ='" . $request->project . "'
//  and a.OFFER_TYPE ='" . $request->offer . "' and b.activity (+) ='" . $request->activity . "'
// and a.course_id in (select course_id from courses where thy_or_lab='Theory')
//        ");

//         //        $offers = DB::select("
//         //        select a.ID,a.NAME,b.offer_type,b.offer_no,c.activity,b.COURSE_TITLE,b.teacher,c.UPLOADED_ON_DATE,c.paper_type,
//         //        case when (select count(*) from employee_online_paper where offer_no = b.offer_no)>0 then
//         //        'Download' else 'None' end Download, case
//         //        when (select count(*) from employee_online_paper where offer_no = b.offer_no)>0 then 'X'
//         //        else
//         //        'None' end del from apex_application_files a,employee_online_paper c,  all_offerings b
//         //        where  c.offer_no(+) = b.offer_no
//         //        and  a.id (+)=c.id
//         //        and b.faculty_id='".$request->faculty."'
//         //        and b.project_id='".$request->project."'
//         //        and b.offer_type='".$request->offer."'
//         //        and c.activity='".$request->activity."'
//         //        order by c.UPLOADED_ON_DATE asc
//         //        ");

//         $offer_type = DB::select("select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type1,
//        to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual union all select
//        to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type1,
//        to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual union all select
//        to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type1,
//        to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual union all select
//        'Spring-'||to_char(sysdate,'YYYY') type1,
//        'Spring-'||to_char(sysdate,'YYYY') type2 from dual union all
//        select 'Summer-'||to_char(sysdate,'YYYY'),
//        'Summer-'||to_char(sysdate,'YYYY') from dual union all
//        select 'Fall-'||to_char(sysdate,'YYYY'),'Fall-'||to_char(sysdate,'YYYY') from dual");
//         $project = DB::select("select project,project_id from projects order by project_id");
//         $faculty = DB::select("select faculty,faculty_id from faculties order by faculty");
//         $activity = DB::select("select distinct activity a,activity b from ONLINE_PAPER_SUBMISSION_SCHEDULE");

//         return view('examination.exam_schedule.paper_submission.index', [
//             'offers' => $offers, 'offer_type' => $offer_type,
//             'project' => $project, 'faculty' => $faculty, 'activity' => $activity
//         ]);
//     }
}

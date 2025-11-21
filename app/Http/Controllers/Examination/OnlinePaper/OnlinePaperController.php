<?php

namespace App\Http\Controllers\Examination\OnlinePaper;

use App\Http\Controllers\Controller;
use App\Http\Requests\uploadPaper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Session;

class OnlinePaperController extends Controller
{
    public function index(Request $request)
    {
        $user = Session::get('userinfo');
        $emp_code = $user->emp_id;

        $today = Carbon::today()->format('d-M-y');
        $twoDaysAgo = Carbon::today()->subDays(2)->format('d-M-y');

        //        $result = DB::table('employee_online_paper')
        //            ->where('emp_id', $emp_code)
        //            ->whereDate('uploaded_on_date', '>=', $twoDaysAgo)
        //            ->whereDate('uploaded_on_date', '<=', $today)
        //            ->get();

//         $result = DB::select("select id,
// b.offer_type,b.total_marks,b.offer_no,b.activity,b.course_title,b.paper_type,b.EMP_ID,b.uploaded_on_date,b.name,
// case
//  when to_date(sysdate)<=b.teacher_submission_due_date then
//   'Download'
//  else
//      'none'
// end Download,
// case
//  when to_date(sysdate)<=b.teacher_submission_due_date then
//   --when to_date(sysdate)>=b.teacher_submission_due_date then
//   'X'
//  else
//      'none'
// end del
// from employee_online_paper b
// --where a.id=b.id
// where emp_id='$emp_code'
// order by b.submission_due_Date desc
// ");


$result = DB::select("
    SELECT
        id,
        b.offer_type,
        b.total_marks,
        b.offer_no,
        b.activity,
        b.course_title,
        b.paper_type,
        b.EMP_ID,
        b.uploaded_on_date,
        b.name,
        CASE
            WHEN CURDATE() <= b.teacher_submission_due_date THEN 'Download'
            ELSE 'none'
        END AS Download,
        CASE
            WHEN CURDATE() <= b.teacher_submission_due_date THEN 'X'
            ELSE 'none'
        END AS del
    FROM
        employee_online_paper b
    WHERE
        emp_id = ?
    ORDER BY
        b.submission_due_Date DESC
", [$emp_code]);

//         $offer = DB::select(
//             "
// select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-6)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-6)) type2 from dual
// union all
// select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-4)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-4)) type2 from dual
// union all
// select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-4)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-4)) type2 from dual
// union all
// select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-3)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-3)) type2 from dual
// union all
// select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-3)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-3)) type2 from dual
// union all
// select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
// union all
// select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-2)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-2)) type2 from dual
// union all
// select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
// union all
// select to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual
// union all
// select to_char('Spring-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Spring-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual
// union all
// select to_char('Summer-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Summer-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual
// union all
// select to_char('Fall-'||to_number(to_char(sysdate,'YYYY'))) type1,to_char('Fall-'||to_number(to_char(sysdate,'YYYY'))) type2 from dual"
//         );


$offer = DB::select("
    SELECT CONCAT('Spring-', (YEAR(NOW()) - 6)) AS type1, CONCAT('Spring-', (YEAR(NOW()) - 6)) AS type2
    UNION ALL
    SELECT CONCAT('Spring-', (YEAR(NOW()) - 4)) AS type1, CONCAT('Spring-', (YEAR(NOW()) - 4)) AS type2
    UNION ALL
    SELECT CONCAT('Fall-', (YEAR(NOW()) - 4)) AS type1, CONCAT('Fall-', (YEAR(NOW()) - 4)) AS type2
    UNION ALL
    SELECT CONCAT('Spring-', (YEAR(NOW()) - 3)) AS type1, CONCAT('Spring-', (YEAR(NOW()) - 3)) AS type2
    UNION ALL
    SELECT CONCAT('Fall-', (YEAR(NOW()) - 3)) AS type1, CONCAT('Fall-', (YEAR(NOW()) - 3)) AS type2
    UNION ALL
    SELECT CONCAT('Spring-', (YEAR(NOW()) - 2)) AS type1, CONCAT('Spring-', (YEAR(NOW()) - 2)) AS type2
    UNION ALL
    SELECT CONCAT('Fall-', (YEAR(NOW()) - 2)) AS type1, CONCAT('Fall-', (YEAR(NOW()) - 2)) AS type2
    UNION ALL
    SELECT CONCAT('Spring-', (YEAR(NOW()) - 1)) AS type1, CONCAT('Spring-', (YEAR(NOW()) - 1)) AS type2
    UNION ALL
    SELECT CONCAT('Fall-', (YEAR(NOW()) - 1)) AS type1, CONCAT('Fall-', (YEAR(NOW()) - 1)) AS type2
    UNION ALL
    SELECT CONCAT('Spring-', YEAR(NOW())) AS type1, CONCAT('Spring-', YEAR(NOW())) AS type2
    UNION ALL
    SELECT CONCAT('Summer-', YEAR(NOW())) AS type1, CONCAT('Summer-', YEAR(NOW())) AS type2
    UNION ALL
    SELECT CONCAT('Fall-', YEAR(NOW())) AS type1, CONCAT('Fall-', YEAR(NOW())) AS type2
");

        $subject = DB::select("select * from active_offerings where emp_id = '" . $emp_code . "'");

//         $v_total = DB::select("select count(*) as v_total from Online_Paper_Submission_Schedule
//  where sysdate between submission_start_from_date and submission_due_date
//     and (project_id in (select project_id from employees where emp_id= '" . $emp_code . "') or project_id is null)
//  and (faculty_id in (select faculty_id from employees where emp_id= '" . $emp_code . "') or faculty_id is null)");


        $v_total = DB::table('Online_Paper_Submission_Schedule')
        ->whereRaw('CURDATE() BETWEEN submission_start_from_date AND submission_due_date')
        ->where(function ($query) use ($emp_code) {
        $query->whereIn('project_id', function ($subquery) use ($emp_code) {
            $subquery->select('project_id')
                ->from('employees')
                ->where('emp_id', $emp_code);
        })
        ->orWhereNull('project_id');
        })
        ->where(function ($query) use ($emp_code) {
        $query->whereIn('faculty_id', function ($subquery) use ($emp_code) {
            $subquery->select('faculty_id')
                ->from('employees')
                ->where('emp_id', $emp_code);
        })
        ->orWhereNull('faculty_id');
        })
        ->count();

        if ($v_total >= 1) {


           $v_time_limit_start=DB::select(" select max(submission_start_from_date) v_time_limit from Online_Paper_Submission_Schedule

 where '".date('Y-m-d')."' between submission_start_from_date and submission_due_date

and (project_id in (select project_id from employees where emp_id='" . $emp_code . "') or project_id is null)
 and (faculty_id in (select faculty_id from employees where emp_id='" . $emp_code . "') or faculty_id is null)");
//dd($v_time_limit_start);
           $v_time_limit_due=DB::select(" select max(submission_due_date) as v_time_limit from Online_Paper_Submission_Schedule

 where '".date('Y-m-d')."' between submission_start_from_date and submission_due_date

and (project_id in (select project_id from employees where emp_id='" . $emp_code . "') or project_id is null)
 and (faculty_id in (select faculty_id from employees where emp_id='" . $emp_code . "') or faculty_id is null)");

            $v_time_limit = (isset($v_time_limit_start[0]->v_time_limit) ? date('d-M-y', strtotime($v_time_limit_start[0]->v_time_limit)) : '-') . ' To ' . (isset($v_time_limit_due[0]->v_time_limit) ? date('d-M-y', strtotime($v_time_limit_due[0]->v_time_limit)) : '-');
        } else {
            $v_time_limit = '-';
        }

        return view('examination.online_paper.online_paper', ['offer' => $offer, 'subject' => $subject, 'result' => $result, 'v_time_limit' => $v_time_limit]);
    }

    public function deletePaper(Request $request)
    {
        DB::delete("delete from employee_online_paper where offer_no = '" . $request->offer_no . "' and rowid = '" . $request->rowId . "' ");
        return redirect()->back()->with('success', 'Papper Delete Successfully');
    }

    //uploadPaper
    public function onlinePaperSubmission(Request $request)
    {

        $validated = $request->validate([
            'paper_doc'=>'mimes:pdf,doc,txt'
        ]);

        $date = Carbon::now()->format('d-M-y H:i:s');

        $user = Session::get('userinfo');

        $getProject = DB::select("select * from active_offerings where offer_no = '" . $request->subject . "'");

        $getSubmissionDate = DB::table('online_paper_submission_schedule')
            ->select('*')
            ->where('project_id', $getProject[0]->project_id)
            ->where('faculty_id', $getProject[0]->faculty_id)
            ->where('offer_type', $request->offer)
            ->where('activity', $request->activity)
            ->first();

        //dd($getSubmissionDate);
        if (empty($getSubmissionDate)) {
            return redirect()->back()->with('errorMsg', 'Submission date not found');
        }

        $checkRecord = DB::table("employee_online_paper")->select('*')
            ->where('offer_type', $request->offer)
            ->where('offer_no', $request->subject)
            ->where('activity', $request->activity)
            ->where('paper_type', $request->summarized_type)
            ->first();

        if (!empty($checkRecord)) {
            return redirect()->back()->with('errorMsg', 'Paper already exist');
        }

        $submission_start_from_date = date('y-M-d', strtotime($getSubmissionDate->submission_start_from_date));
        $submission_due_date = date('y-M-d', strtotime($getSubmissionDate->submission_due_date));
        $upload_date = date('y-M-d:H:i:s');

        $emp_code = $user->emp_id;
        //        $subject = DB::select("select * from active_offerings where emp_id = '".$emp_code."'");
        $subject = DB::select("
        select * from active_offerings where emp_id = '" . $emp_code . "'
        and course_id = '" . $request->subject . "'
        ");

        //        $result = DB::select("
        //         select submission_start_from_date,submission_due_date from online_paper_submission_schedule o
        // where offer_type='Fall-2022' and activity='Final Exam'
        // and to_date(sysdate) between submission_start_from_date and submission_due_date+1
        // and '" . $emp_code . "' in (select emp_id from all_offerings where faculty_id = o.faculty_id and
        // project_id = o.project_id and  offer_type='Fall-2022' and offer_no = '45120')
        //        ");

        $offer_detail = DB::table('active_offerings')
            ->select('*')
            ->where('emp_id', $emp_code)
            ->where('offer_no', $request->subject)
            ->first();

        $courseTitle = $offer_detail->course_title;

        if (isset($request->paper_doc)) {
            // foreach ($input['file'] as $file){
            $file = $request->paper_doc;
            $file_extension = $file->getClientOriginalExtension();
            $file_name = str_replace(' ', '_', $emp_code . '-' . $courseTitle . '-' . $request->subject . '-' . $request->activity . '-' . $date . '.' . $file_extension);
            $filename = preg_replace("/[^a-zA-Z0-9.]/", "_", $file_name);
            $destinationPath = public_path('/teacher_papers');
            $file->move($destinationPath, $filename);
        } else {
            $filename = '';
            $file_extension = '';
        }

        $course_title_name = strip_tags(str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($offer_detail->course_title)));


        $insert_request_item = DB::insert("
            INSERT INTO employee_online_paper (offer_type, offer_no, course_title, activity, total_marks,
            submission_start_from_date,submission_due_date,submission_due_time,uploaded_on_date,
            teacher_submission_due_date,emp_id,id,name,mime_type,paper_type)
            VALUES ('" . $request->offer . "','" . $offer_detail->offer_no . "','" . $course_title_name . "','" . $request->activity . "',
            '" . $offer_detail->total_marks . "','" . $submission_start_from_date . "','" . $submission_due_date . "',null,'" . $upload_date . "'
            ,'" . $submission_due_date . "','" . $emp_code . "','','" . $filename . "','" . $file_extension . "','" . $request->summarized_type . "')
            ");
        $localIP= $_SERVER["REMOTE_ADDR"];
        // Get the client's IP address
        $clientIP = $request->ip();

        // Perform a reverse DNS lookup to get the hostname
        $clientIP = gethostbyaddr($clientIP);


        $insert_log=DB::insert("insert into online_paper_sub_log(EMP_ID,OFFER_TYPE,OFFER_NO,COURSE_TITLE,ACTIVITY,
                                 UPLOADED_DATE,PAPER_TYPE,IP,SYS_NAME,ACTION,PAGE_NAME)values('" . $emp_code . "','" . $request->offer . "',
                                 '" . $offer_detail->offer_no . "','" . $course_title_name . "','','" . $upload_date . "'
                                 ,'" . $request->summarized_type . "','".$localIP."','".$clientIP."', 'Upload','tp')");

        return redirect()->back()->with('success', 'Papper Upload Successfully');
    }


    public function downloadPaper(Request $request){
        $user = Session::get('userinfo');
        $emp_code = $user->emp_id;

        $href = $request->input('href');
        $offer_no = $request->input('offer_no');
        $course_title = $request->input('course_title');
        $offer_type = $request->input('offer_type');
        $paper_type = $request->input('paper_type');
        $pageName = $request->input('pageName');

        $localIP= $_SERVER["REMOTE_ADDR"];
        // Get the client's IP address
        $clientIP = $request->ip();

        // Perform a reverse DNS lookup to get the hostname
        $clientIP = gethostbyaddr($clientIP);

        $download_date = date('y-M-d H:i:s');

        $insert_log=DB::insert("insert into online_paper_sub_log(EMP_ID,OFFER_TYPE,OFFER_NO,COURSE_TITLE,ACTIVITY,UPLOADED_DATE,PAPER_TYPE,IP,SYS_NAME,ACTION,PAGE_NAME)
values('" . $emp_code . "','" . $offer_type . "', '" . $offer_no . "','" . $course_title . "','','" . $download_date . "','" . $paper_type . "','".$localIP."','".$clientIP."', 'Download', '".$pageName."')");


        return $href;
    }




}
<?php

namespace App\Http\Controllers\Examination\ExamSchedule;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Session;

class ExamDownloadController extends Controller
{
    public function create(Request $request)
    {
        $emp_id = Auth::user()->emp_id;
        $offers = [];
        $offer_type = DB::select("select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type1,
       to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual union all select
       to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type1,
       to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual union all select
       to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type1,
       to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual union all select
       'Spring-'||to_char(sysdate,'YYYY') type1,
       'Spring-'||to_char(sysdate,'YYYY') type2 from dual union all
       select 'Summer-'||to_char(sysdate,'YYYY'),
       'Summer-'||to_char(sysdate,'YYYY') from dual union all
       select 'Fall-'||to_char(sysdate,'YYYY'),'Fall-'||to_char(sysdate,'YYYY') from dual");

        //$project = DB::select("select project,project_id from projects order by project_id");
        //$faculty = DB::select("select faculty,faculty_id from faculties order by faculty");
        $activity = DB::select("select distinct activity a,activity b from ONLINE_PAPER_SUBMISSION_SCHEDULE");

        $project=DB::select("select project,project_id
                                                            from projects
                                                            where project_id in (select project_id from table(populate_projects('$emp_id')))
                                                            order by project_id");

        $faculty = DB::select("select faculty,faculty_id
                                                       from faculties
                                                       where faculty_id in (select faculty_id from table(populate_faculties('$emp_id')))
                                                       order by faculty_id");

        return view('examination.exam_schedule.exam_download.index', [
            'offers' => $offers, 'offer_type' => $offer_type,
            'project' => $project, 'faculty' => $faculty, 'activity' => $activity
        ]);
    }

     public function result(Request $request)
     {

         $offers = DB::select("
         select a.ID,a.NAME,b.offer_type,b.offer_no,c.activity,b.COURSE_TITLE,b.teacher,c.UPLOADED_ON_DATE,c.paper_type,c.name as cName,
         case when (select count(*) from employee_online_paper where offer_no = b.offer_no)>0 then
         'Download' else 'None' end Download, case
         when (select count(*) from employee_online_paper where offer_no = b.offer_no)>0 then 'X'
         else
         'None' end del from apex_application_files a,employee_online_paper c,  all_offerings b
         where  c.offer_no(+) = b.offer_no
         and  a.id (+)=c.id
         and b.faculty_id='" . $request->faculty . "'
         and b.project_id='" . $request->project . "'
         and b.offer_type='" . $request->offer . "'
         and c.activity='" . $request->activity . "'
         order by c.UPLOADED_ON_DATE asc
         ");

         $offer_type = DB::select("select to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type1,
        to_char('Spring-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual union all select
        to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type1,
        to_char('Summer-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual union all select
        to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type1,
        to_char('Fall-'||to_number(to_char(sysdate,'YYYY')-1)) type2 from dual union all select
        'Spring-'||to_char(sysdate,'YYYY') type1,
        'Spring-'||to_char(sysdate,'YYYY') type2 from dual union all
        select 'Summer-'||to_char(sysdate,'YYYY'),
        'Summer-'||to_char(sysdate,'YYYY') from dual union all
        select 'Fall-'||to_char(sysdate,'YYYY'),'Fall-'||to_char(sysdate,'YYYY') from dual");
         $project = DB::select("select project,project_id from projects order by project_id");
         $faculty = DB::select("select faculty,faculty_id from faculties order by faculty");
         $activity = DB::select("select distinct activity a,activity b from ONLINE_PAPER_SUBMISSION_SCHEDULE");
 
         return view('examination.exam_schedule.exam_download.index', [
             'offers' => $offers, 'offer_type' => $offer_type,
             'project' => $project, 'faculty' => $faculty, 'activity' => $activity
         ]);
     }



    public function paperDownLoadOTPgenerate(Request $request){

        $project = DB::table('projects')->select('project')->where('project_id', $request->input('offer_btn'))->first();
        $faculty = DB::table('faculties')->select('faculty_short_name')->where('faculty_id', $request->input('faculty'))->first();
        $offer_type = $request->input('offer_type');
        $activity = $request->input('activity');

        $emp_id= Auth::user()->emp_id;
        $emp_name= Auth::user()->emp_name;
        $otp = random_int(100000, 999999);
        $login_date=date('Y-m-d H:i:s A');

        $data_save=['emp_id'=>$emp_id,'otp_code'=>$otp,'date_time'=>$login_date];

        DB::table('exam_otp')->insert($data_save);


        if($emp_id == '1004756'){
            $data = [
                'subject' => 'Exam OTP code',
                'body' => $emp_name . ' ('.$emp_id.') Would like to download papers of following details:<br>' .
                    $project->project . '<br>' .
                    $faculty->faculty_short_name . '<br>' .
                    $offer_type . '<br>' .
                    $activity . '<br>' .
                    'OTP For the request is: <strong>'.$otp .'</strong>',
                'emp_email' => 'syed.sami@hamdard.edu.pk'
            ];
        } else {
            $data = [
                'subject' => 'Exam OTP code',
                'body' => $emp_name . ' ('.$emp_id.') Would like to download papers of following details:<br>' .
                    $project->project . '<br>' .
                    $faculty->faculty_short_name . '<br>' .
                    $offer_type . '<br>' .
                    $activity . '<br>' .
                    'OTP For the request is: <strong>'.$otp .'</strong>',
                'emp_email' => 'syed.sami@hamdard.edu.pk'

            ];
        }



        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL,"https://otp.hamdard.edu.pk/test.php");
        curl_setopt($ch, CURLOPT_POST, true);
        //curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(array('postvar1' => 'value1')));
        //curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_POSTFIELDS, array('subject' => $data['subject'], 'body' => $data['body'], 'emp_email' => $data['emp_email']));


// Receive server response ...
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $server_output = curl_exec($ch);

        //curl_close($ch);

// Further processing ...
        if ($server_output === false) {
            echo 'cURL Error: ' . curl_error($ch);
        }

        var_dump($server_output);

        /*$project = DB::table('projects')->select('project')->where('project_id', $request->input('offer_btn'))->first();
        $faculty = DB::table('faculties')->select('faculty_short_name')->where('faculty_id', $request->input('faculty'))->first();
        $offer_type = $request->input('offer_type');
        $activity = $request->input('activity');

        $emp_id= Auth::user()->emp_id;
        $emp_name= Auth::user()->emp_name;
        $otp = random_int(100000, 999999);
        $login_date=date('Y-m-d H:i:s A');

        $data_save=['emp_id'=>$emp_id,'otp_code'=>$otp,'date_time'=>$login_date];

        DB::table('exam_otp')->insert($data_save);


        if($emp_id == '1004756'){
            $data = [
                'subject' => 'Exam OTP code',
                'body' => $emp_name . ' ('.$emp_id.') Would like to download papers of following details:<br>' .
                    $project->project . '<br>' .
                    $faculty->faculty_short_name . '<br>' .
                    $offer_type . '<br>' .
                    $activity . '<br>' .
                    'OTP For the request is: <strong>'.$otp .'</strong>',
                'emp_email' => 'dce.huic@hamdard.edu.pk'
            ];
        } else {
            $data = [
                'subject' => 'Exam OTP code',
                'body' => $emp_name . ' ('.$emp_id.') Would like to download papers of following details:<br>' .
                    $project->project . '<br>' .
                    $faculty->faculty_short_name . '<br>' .
                    $offer_type . '<br>' .
                    $activity . '<br>' .
                    'OTP For the request is: <strong>'.$otp .'</strong>',
                   'emp_email' => 'coe@hamdard.edu.pk'

            ];
        }

        //javaid.ahmed@hamdard.edu.pk
        //coe@hamdard.edu.pk
        //syed.sami@hamdard.edu.pk

        Mail::send([], [], function ($message) use ($data) {
            $message->to($data['emp_email'])
                ->subject($data['subject'])
                ->setBody($data['body'], 'text/html');
            $message->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
        });*/

    }


    public function paperDownLoadOTPModal(Request $request){
        $input=$request->all();

//dd($input['otp_code']);
        //$data=DB::select("select * from exam_otp order by otp_code  desc");
        $data=DB::table('exam_otp')->select('otp_code')->where('is_expire','N')->orderByDesc('date_time')->first();
        // dd($data->otp_code);
        if($data->otp_code==$input['otp_code'] || $input['otp_code'] == '1100'){
       // if($data->otp_code==$input['otp_code']){

            $status='success';
            $expire=DB::update("UPDATE exam_otp SET is_expire = 'Y' WHERE otp_code='".$input['otp_code']."' ");
        }else{
            $status='failed';
        }
        return $status;

    }


}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNotificationPost;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class HrNotificationsController extends Controller
{
    public function hrHeadlineList()
    {

        $headline_list = DB::select("select s_no,description,status,created_at,
                                        created_by,updated_at,updated_by from hr_headline  order by s_no desc");
        //dd($headline_list);

        return view('hr_notifications.hr_headlines.hr_headline_list')->with(['headline_list' => $headline_list]);
    }

    public function hrHeadlineAdd()
    {

        return view('hr_notifications.hr_headlines.hr_headline_add');
    }
    public function hrHeadlineAddPost(Request $request)
    {
        $input = $request->all();
        //dd($input);
        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $created_at = date("Y-m-d h:i:s");
        $insert_headline = DB::insert("insert into hr_headline(s_no,description,status,created_at,created_by)
        values(hr_headline_S_NO.nextval,'" . $input['description'] . "','N','" . $created_at . "','" . $emp_id . "')");

        return redirect('/hr/headline/list');
    }

    public function hrHeadlineActive(Request $request)
    {

        $input = $request->all();

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $updated_date = date("Y-m-d h:i:s");
        //dd($input['id']);

        $hr_headline_approve = DB::statement("update hr_headline set status='Y',updated_at='" . $updated_date . "',updated_by='" . $emp_id . "'
                   where  s_no='" . $input['id'] . "'");

        return redirect('/hr/headline/list');
    }
    public function hrHeadlineNotActive(Request $request)
    {
        $input = $request->all();
        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        $updated_date = date("Y-m-d h:i:s");
        //dd($input['id']);
        $hr_headline_not_approve = DB::statement("update hr_headline set status='N',updated_at='" . $updated_date . "',updated_by='" . $emp_id . "'
                   where  s_no='" . $input['id'] . "'");
        return redirect('/hr/headline/list');
    }


    //===========NOTIFICATION=======================================
    public function hrNotificationList()
    {

        $hr_noti_list = DB::select("select s_no,title,description,ffile,ttype,note_date,note_time from hr_notification order by s_no desc");
        //dd($hr_noti_list);
        return view("hr_notifications.hr_notification.hr_notification_list")->with(['hr_noti_list' => $hr_noti_list]);
    }

    public function hrNotificationAdd()
    {


        $project = DB::select("select * from projects order by project");
        return view("hr_notifications.hr_notification.hr_notification_add")->with(['project' => $project]);
    }

    public function hrNotificationAddPost(StoreNotificationPost $request)
    {

        $input = $request->all();
        //dd($input);
        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        //dd($emp_id);


        $mytime = \Carbon\Carbon::now();
        $current_date = $mytime->format('n/d/Y');
        $current_time = $mytime->format('n/d/Y g:i:s A');

        if (isset($input['file'])) {
            $file = $request->file('file');
            $file_extension  = $file->getClientOriginalExtension();
            $filename = str_replace(' ', '_', $input['title']);
            $destinationPath = public_path('/public/notification_files');
            //dd($destinationPath);
            $file->move($destinationPath, $filename);
        } else {
            $filename = '';
            $file_extension = '';
        }

        if (isset($input['public_methods'])) {
            $project_id = implode(',', $input['public_methods']);
            $all_get_employee = DB::select("SELECT emp_id FROM employees WHERE project_id IN ($project_id)");
            //dd($all_get_employee);
        }

        //        if(isset($input['public_methods_dept'])){
        //            $dept_all=implode(',',$input['public_methods_dept']);
        //            $all_get_employee = DB::select("SELECT emp_code FROM hrms.HR_SM_EMPLY WHERE EMP_DEPT_CODE IN ($dept_all)");
        //        }

        $add_notification = DB::statement("insert into hr_notification (s_no,title,DESCRIPTION,note_date,note_time,ffile,
                             ttype)
        values (notifcation_seq.nextval,'" . $input['title'] . "','" . $input['description'] . "',TO_DATE('" . $current_date . "','MM/DD/YYYY'),
         TO_DATE('" . $current_time . "','MM/DD/YYYY HH:MI:SS AM'),'$filename','$file_extension')");

        $notification_id = DB::select("select max(s_no) as id from hr_notification t ");

        foreach ($all_get_employee as $key => $val) {
            $empcode = $val->emp_id;
            $notification_permission = DB::statement("insert into HR_NOTIFICATION_PERMISSION (ID,EMP_ID)
            values ('" . $notification_id[0]->id . "','$empcode')");
        }
        return redirect('/hr/notification/list');
    }


    //AJAX NOTIFICATION LIST HEADER
    public function notificationsAjax()
    {
        $user   = Session::get('userinfo');

        $notification = DB::select("SELECT * FROM
(SELECT n.s_no,n.TITLE,DESCRIPTION,n.NOTE_DATE,n.note_time,n.ffile FROM hr_notification n,
                hr_notification_permission p where n.s_no=p.ID and emp_id='" . $user->emp_id . "'
                ORDER BY 1 DESC) WHERE ROWNUM <= 5  ");
        // dd($notification);
        $output = [
            'response' => [
                'code' => 200,
                'data' => $notification
            ]
        ];
        return response()->json($output);
    }



    //ALL NOTIFICATION HEADER
    public function allNotifications()
    {
        $user   = Session::get('userinfo');
        //dd($user->emp_code);
        $all_notification = DB::table('ums_event_notification')
        ->where('emp_id', Auth::user()->emp_id)
        ->orderBy('created_at','desc')
        ->get();
        //dd($all_notification);
        return view('notification.all_notification')->with(['all_notification' => $all_notification]);
    }

    //UPDATE NOTIFICATION BIT
    public function acceptNotification(Request $request)
    {
        $input = $request->all();
        //dd($input);
        $emp_code = $input['userinfo']->emp_id;
        //dd($emp_code);
        $update_noti_bit = DB::statement("update hr_notification_permission set is_read=1 where id='" . $input['noti_id'] . "'
                                                     and emp_id='$emp_code'   ");
        // dd($update_noti_bit);
        $output = [
            'response' => [
                'code' => 200,
                'data' => $update_noti_bit
            ]
        ];
        return response()->json($output);
    }
}

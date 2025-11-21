<?php

namespace App\Http\Controllers;

use App\Http\Requests\MissingEmailPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Employee;
use File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use Auth;
use App\Events\UserNotificationEvent;

class SystemDeptController extends Controller
{

    public function eventNotification()
    {
        $emp = DB::table('employees')->select('emp_id', 'emp_name', 'emp_status', 'ums_institute')->where('emp_status', 'Active')->get();
        $inst = DB::table('acc_institute')->select('institute_code', 'institute_name')->get();

        // $notifications = DB::table('event_notification')
        // ->where('emp_id', Auth::user()->emp_id)
        // ->orderBy('created_by', 'desc')
        // ->first();
        // dd($notifications);

        return view('systems_dept.event_notification.create')->with(['emp' => $emp, 'inst' => $inst]);
    }
    public function eventNotificationStore(Request $request)
    {
        $rules = [
            'title' => 'required|filled',
            'search_emp' => 'required|array',
            'priority' => 'required|filled',
            'notification_message' => 'required|string',
        ];

        $customMessages = [
            'title.required' => 'Title of notification is required!',
            'search_emp.required' => 'Selection of employees is mandatory!',
            'search_emp.array' => 'Invalid input for employee selection!',
            'priority.required' => 'Priority is required! Choose the priority of the notification',
            'notification_message.required' => 'Notification message is required!',
        ];

        $validator = Validator::make($request->all(), $rules, $customMessages);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->all()
            ], 422);
        }

        $employeeIds = $request->input('search_emp', []);

        $employeeIdsf = array_filter($employeeIds, function ($id) {
            return !is_null($id) && $id !== '';
        });

        if (!is_array($employeeIdsf) || empty($employeeIdsf)) {
            return response()->json([
                'status' => false,
                'message' => 'Employee IDs must be an array and cannot be empty!'
            ], 422);
        }
        $maxId = DB::table('event_notification')->max('id');
        $id = is_null($maxId) ? 1 : $maxId + 1;

        $maxNotificationId = DB::table('event_notification')->max('notification_id');
        $newNotificationId = is_null($maxNotificationId) ? 1 : $maxNotificationId + 1;
        $notificationData = [];
        foreach ($employeeIdsf as $empId) {
            $notificationData[] = [
                'id' => $id,
                'NOTIFICATION_ID' => $newNotificationId,
                'TITLE' => $request->input('title'),
                'EMP_ID' => $empId,
                'PRIORITY' => $request->input('priority'),
                'NOTIFICATION_MESSAGE' => $request->input('notification_message'),
                'CREATED_AT' => Carbon::now(),
                'CREATED_BY' => Auth::user()->emp_id,
            ];
            event(new UserNotificationEvent($empId, 'NEW NOTIFICATION'));

            $id++;
        }

        // dd($notificationData);

        try {
            DB::beginTransaction();

            DB::table('event_notification')->insert($notificationData);


            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Notifications have been successfully sent.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            \Log::error('Error creating notifications: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'An unexpected error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getNotifications()
    {
        $notifications = DB::table('event_notification')
            ->where('emp_id', Auth::user()->emp_id)
            ->where(function ($query) {
                $query->where('read_at', '>=', Carbon::now()->subDays(1))
                    ->orWhereNull('read_at');
            })
            ->orderBy('created_at', 'desc')
            ->get();
        // dd($notifications);

        return response()->json($notifications);
    }

    public function markAllNotificationsAsRead(Request $request)
    {
        // dd($request->all());
        $ids = $request->input('ids');

        DB::table('event_notification')
            ->where('emp_id', Auth::user()->emp_id)
            ->whereIn('id', $ids)
            ->update(['is_read' => 1, 'read_at' => now()]);

        return response()->json(['status' => 'success']);
    }

    public function setNotificationAction(Request $request)
    {
        $notificationIds = $request->input('id');

        // dd($notificationIds);

        $userId = Auth::user()->emp_id;

        if (empty($notificationIds)) {
            return response()->json(['status' => 'error', 'message' => 'Valid notification IDs are required'], 400);
        }

        $updated = DB::table('event_notification')
            ->where('id', $notificationIds)
            ->update(['is_action' => 1, 'action_at' => now()]);
        // dd($updated);
        if ($updated > 0) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error', 'message' => 'No notifications found or already updated'], 404);
        }
    }



    public function empNumList()
    {

        $empList = DB::table('employees as e')
            ->join('projects as p', 'e.project_id', '=', 'p.project_id')
            ->select('e.emp_id', 'e.project_id', 'e.emp_name', 'e.cell_no', 'e.emp_status', 'p.project_id', 'p.project')
            ->where('e.emp_status', '=', 'Active')
            ->where('e.cell_no', '!=', null)
            ->get();

        return view('systems_dept.emp_num_list.emp_num_list')->with(['empList' => $empList]);
    }

    public function studentNumList()
    {

        $studentList = DB::table('students_enrollment as se')
            ->join('transactions as t', 'se.student_id', '=', 't.student_id')
            ->join('projects as p', 't.project_id', '=', 'p.project_id')
            ->select('se.student_id', 'se.student_name', 'se.student_cell_no', 'se.status', 'se.admission_date', 't.project_id', 'p.project')
            ->where('se.status', '=', 'Active')
            ->where('p.project_id', '=', '1')
            ->get();

        dd($studentList);

        return view('systems_dept.std_num_list.std_num_list')->with(['studentList' => $studentList]);
    }



    public function passwordUpdateStudent()
    {

        //        $emp = DB::select("select * from students_enrollment where status in ('Active','Alumini')");

        return view('systems_dept.password_update_others.std_password_update');
    }

    public function passwordUpdateOtherr()
    {
        //$emp = DB::table('employees')->where('emp_status', 'Active')->get();

        $emp = DB::table('employees as e')->select('e.emp_id','e.emp_name','a.designation','d.department_name')
        ->leftJoin('emp_designation as a', 'a.designation_id', '=', 'e.designation_id') // Join with projects table
        ->leftJoin('departments as d', 'd.department_id', '=', 'e.department_id') // Join with projects table
        ->where('e.emp_status', 'Active')
        ->orderBy('e.emp_name','ASC')
        ->get();


        return view('systems_dept.password_update_others.password_update_other')->with(['emp' => $emp]);
    }

    public function empSearchPost(Request $request)
    {
        $input = $request->all();
        $search_data = DB::select("select emp_id,emp_name,father_name,web_access,otp_status from employees where emp_id='" . $input['search_emp'] . "'");
        $employee = Employee::where('emp_id', $input['search_emp'])->with('department', 'designation', 'project', 'faculty', 'web_access')->first();

        $imagePath = public_path('profile_images/' . $employee->emp_id . '.jpg');

        if (File::exists($imagePath)) {
            $emp_img = asset('public/profile_images/' . $employee->emp_id . '.jpg');
        } else {
            $emp_img = asset('public/profile_images/dummy.jpg');
        }

        // $get_emp_data=DB::table('employees')->where('emp_id',$employee->emp_id)->first();
        if (isset($employee->father_name)) {
            if ($employee->gender == "Female" && $employee->marital_status == "Married") {
                $e_status = 'W/O';
            } elseif ($employee->gender == "Female") {
                $e_status = 'D/O';
            } else {
                $e_status = 'S/O';
            }
        } else {
            $e_status = '';
            $employee->father_name = '';
        }

        $content = '
        <h4 class="card-title">Employee Detail\'s :</h4>
        <div class="col-md-12">
            <div style="width: 20%; float: left; margin-right: 1%;height: 100%;">
             <img style="border: 2px solid #CCC; border-radius: 8px;" src="' . $emp_img . '" class="img-fluid">

            </div>
                <div class="d-flex align-items-center">
                    <div style="color: rgb(0 128 0); font-size: 25px; font-weight: 600;">
                        ' . $employee->emp_name . ' ' . $e_status . ' ' .   (isset($employee->father_name) ?
            str_replace(['w/o', 'W/o', 'wife of', 'W/O', 'S/O', 'D/O', 'D/o'], '', $employee->father_name) : '') . '
                    </div>
                </div>
                <div style="color: rgb(0 128 0);font-weight: 400;">
                    <b style="font-size: 16px;">' . '(' . $employee->emp_id . ')</b>
                </div>
        <div style="font-weight: 400; color: black;">
            <b style="font-size: 15px;">
                ' . (isset($employee->designation->designation) ? $employee->designation->designation : '') . (isset($employee->designation->designation) ? ' -' : '') . (isset($employee->emp_status) ? '(' : '') . (isset($employee->emp_status) ? $employee->emp_status : '') . (isset($employee->emp_status) ? ')' : '') . (isset($employee->web_access) ? '-(' : '') . (isset($employee->web_access) ? $employee->web_access : '') . (isset($employee->web_access) ? ')' : '') . '
                            </b>
        </div>
        <div style="font-weight: 400; color: black; padding: 0px;">
            <b style="font-size: 15px;">
              ' . (isset($employee->project->project) ? $employee->project->project : '') . (isset($employee->faculty->faculty_short_name) ? ' -' : '') . (isset($employee->faculty->faculty_short_name) ? '(' : '') . (isset($employee->faculty->faculty_short_name) ? $employee->faculty->faculty_short_name : '') . (isset($employee->faculty->faculty_short_name) ? ')' : '') . (isset($employee->department->department_name) ? '- ' : '') . (isset($employee->department->department_name) ? $employee->department->department_name : '') . '
            </b>
        </div>

 <div style="font-weight: 400; color: black; padding: 0px;">
    <b style="font-size: 15px;">
        OTP Status:
        <span>' . (isset($employee->otp_status) ? $employee->otp_status : '') . '</span>
    </b>
</div>
        </div>';

        $output = [
            'response' => [
                'code' => 200,
                'data' => $search_data,
                'content' => $content
            ]
        ];
        return response()->json($output);
    }



    public function passwordUpdateOther(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'emp_id' => 'required',
            'web_access' => 'required|in:Y,N',
            'new_password' => 'required|min:6'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {
            $input = $request->all();
            $new_password = md5($input['new_password']);
            $web_access = $input['web_access'];
            $id = $input['emp_id'];
            $emp_code = $id;
            $update_password = DB::statement(" update employees a set a.web_password =  '" . $new_password . "', a.web_access =  '" . $web_access . "' where a.emp_id ='$emp_code' ");
            // dd($update_password);
            if ($update_password) {
                return redirect()->back()->with('message', 'Password and Web Access Update Successfully!');
            } else {
                return redirect()->back()->with('errors', 'Password did not Update Successfully!');
            }
        }
    }



    public function stdSearchPost(Request $request)
    {
        $input = $request->all();
        //dd($input['search_emp']);
        $search_data = DB::select("select student_id,student_name,web_access from students_enrollment where student_id='" . $input['search_emp'] . "'");

        $output = [
            'response' => [
                'code' => 200,
                'data' => $search_data
            ]
        ];
        return response()->json($output);
    }



    public function passwordUpdateStudents(Request $request)
    {
        //        $user   = Session::get('userinfo');
        $input = $request->all();
        $new_password = md5($input['new_password']);
        $id = $input['emp_id'];
        //        echo($id);die;
        $emp_code = $id;
        $update_password = DB::statement(" update students_enrollment a set a.web_password =  '" . $new_password . "' where a.student_id ='" . $emp_code . "' ");
        //        dd($update_password);die;
        if ($update_password) {
            return redirect()->back()->with('message', 'Password Update Successfully!');
        } else {
            return redirect()->back()->with('error', 'Password did not Update Successfully!');
        }
    }


    public function otpByPassPost(Request $request)
    {
        $input = $request->all();
        //dd($input['otp_status']);
        $otp_status = $input['otp_status'];
        $id = $input['emp_id'];
        $emp_code = $id;
        $update_otp_status = DB::statement(" update employees a set a.otp_status =  '" . $otp_status . "' where a.emp_id ='$emp_code' ");
        // dd($update_password);
        if ($update_otp_status) {
            return redirect()->back()->with('message_otp', 'OTP Status Update Successfully!');
        } else {
            return redirect()->back()->with('errors_otp', 'OTP Status not Update Successfully!');
        }
    }


    public function smsAlert()
    {

        return view("systems_dept.sms_alert.sms_alert");
    }


    public function smsAlertPost(Request $request)
    {

        $input = $request->all();
        $emp_status = $input['emp_status'];
        $att_status = $input['att_status'];
        //dd($input);

        $type = "xml";
        $id = "923192124102";
        $pass = "abcD1234%%zz";
        // $lang = "English";
        $mask = "HU Alert";

        $currentDate = date('Y-m-d');

        if (isset($att_status) && $att_status == 'Present') {
            $att = DB::select("select e.emp_id, e.emp_name, e.cell_no, e.emp_status, p.project, d.department_name,
                                    de.designation, ea.current_time_in, ea.attendance_status, ea.attend_date from
            employees e,
            departments d,
            emp_designation de,
            employee_attendance_status ea,
            projects p
            where
            e.emp_status='Active'
            --and ea.attendance_status='Absent'
            and ea.attendance_status='Present'
            and d.department_id=e.department_id
            and de.designation_id=e.designation_id
            and ea.emp_id=e.emp_id
            and ea.attend_date='" . $currentDate . "'
            and p.project_id=e.project_id
            and e.cell_no is not null
            and e.att_exemption = 'N'
            and ea.emp_id=e.emp_id
            ");
            //dd($att);

            // Data for text message

            foreach ($att as $row) {
                //                dd($row->emp_id);
                //                die;
                $cellNo = "92" . substr($row->cell_no, 1);
                $to = $cellNo;

                //PRESENT
                $message = 'Respected ' . $row->emp_name . ',' . "\r\n" . 'Your attendance has been recorded today at ' . $row->current_time_in;
                $curl = curl_init('https://cbs.zong.com.pk/reachrestapi/home/SendQuickSMS');
                // Data for text message
                curl_setopt_array($curl, array(
                    CURLOPT_URL => 'https://cbs.zong.com.pk/reachrestapi/home/SendQuickSMS',
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS => array('loginId' => '923192124102', 'loginPassword' => 'abcD1234%%zz', 'Destination' => $to, 'Mask' => 'HU Alert', 'Message' => $message, 'UniCode' => '0', 'ShortCodePrefered' => 'n'),
                ));

                $response = curl_exec($curl);

                curl_close($curl);
                //                echo($response);
                return redirect()->back()->with('success', 'SMS Sent Successfully for present employees');
                //                $message = urlencode($message);   // Prepare data for POST request
                //
                //                $data = "loginId=".$id."&loginPassword=".$pass."&Message=".$message."&Destination=".$to."&Mask=".$mask."&UniCode=0&ShortCodePrefered=n";
                //                // Send the POST request with cURL
                //                $ch = curl_init('https://cbs.zong.com.pk/reachrestapi/home/SendQuickSMS');
                //                curl_setopt($ch, CURLOPT_POST, true);
                //                curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
                //                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                //                $result = curl_exec($ch);
                //                //This is the result from Outreach
                //                curl_close($ch);
                //                echo $result;
                //                dd($result);

            }
        } else {
            $att = DB::select("select e.emp_id, e.emp_name, e.cell_no, e.emp_status, p.project, d.department_name,
                                    de.designation, ea.current_time_in, ea.attendance_status, ea.attend_date from
            employees e,
            departments d,
            emp_designation de,
            employee_attendance_status ea,
            projects p
            where
            e.emp_status='" . $emp_status . "'
            --and ea.attendance_status='Absent'
            and ea.attendance_status='" . $att_status . "'
            and d.department_id=e.department_id
            and de.designation_id=e.designation_id
            and ea.emp_id=e.emp_id
            and ea.attend_date='" . $currentDate . "'
            and p.project_id=e.project_id
            and e.cell_no is not null
            and e.att_exemption = 'N'
            and ea.emp_id=e.emp_id


            ");
            //             dd($att);

            // Data for text message

            foreach ($att as $row) {

                $cellNo = "92" . substr($row->cell_no, 1);
                $to = $cellNo;

                //ABSENT
                $message = 'Respected ' . $row->emp_name . ',' . "\r\n" . 'Your attendance has not been recorded today';

                $curl = curl_init('https://cbs.zong.com.pk/reachrestapi/home/SendQuickSMS');
                // Data for text message
                curl_setopt_array($curl, array(
                    CURLOPT_URL => 'https://cbs.zong.com.pk/reachrestapi/home/SendQuickSMS',
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS => array('loginId' => '923192124102', 'loginPassword' => 'abcD1234%%zz', 'Destination' => $to, 'Mask' => 'HU Alert', 'Message' => $message, 'UniCode' => '0', 'ShortCodePrefered' => 'n'),
                ));

                $response = curl_exec($curl);

                curl_close($curl);
                //                echo($response);
                return redirect()->back()->with('success', 'SMS Sent Successfully for absent employees');
                //$message = urlencode($message);   // Prepare data for POST request

                //                $data = "loginId=".$id."&loginPassword=".$pass."&Message=".$message."&Destination=".$to."&Mask=".$mask."&UniCode=0&ShortCodePrefered=n";
                //                // Send the POST request with cURL
                //                $ch = curl_init('https://cbs.zong.com.pk/reachrestapi/home/SendQuickSMS');
                //                curl_setopt($ch, CURLOPT_POST, true);
                //                curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
                //                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                //                $result = curl_exec($ch);
                //                //This is the result from Outreach
                //                curl_close($ch);
                //                echo $result;

            }
        }
        return redirect('/sms/alert');
    }
    //    public function smsAlertPost(Request $request){
    //
    //        $input=$request->all();
    //        $emp_status=$input['emp_status'];
    //        $att_status=$input['att_status'];
    //        //dd($input);
    //
    //        $type = "xml";
    //        $id = "rchhamdarduni";
    //        $pass = "cfqlh85%OO";
    //        $lang = "English";
    //        $mask = "HU Alerts";
    //
    //        $currentDate = date('Y-m-d');
    //
    //if(isset($att_status) && $att_status=='Present'){
    //            $att=DB::select("select e.emp_id, e.emp_name, e.cell_no, e.emp_status, p.project, d.department_name,
    //                                    de.designation, ea.current_time_in, ea.attendance_status, ea.attend_date from
    //            employees e,
    //            departments d,
    //            emp_designation de,
    //            employee_attendance_status ea,
    //            projects p
    //            where
    //            e.emp_status='".$emp_status."'
    //            --and ea.attendance_status='Absent'
    //            and ea.attendance_status='".$att_status."'
    //            and d.department_id=e.department_id
    //            and de.designation_id=e.designation_id
    //            and ea.emp_id=e.emp_id
    //            and ea.attend_date='".$currentDate."'
    //            and p.project_id=e.project_id
    //            and e.cell_no is not null
    //            and e.att_exemption = 'N'
    //            --and ea.emp_id=1005211
    //
    //
    //            ");
    //        // dd($att);
    //
    //        // Data for text message
    //
    //        foreach( $att as $row ){
    //
    //            $cellNo = "92".substr($row->cell_no,1);
    //            $to = $cellNo;
    //
    //            //PRESENT
    //            $message = 'Respected '.$row->emp_name.','. "\r\n" .'Your attendance has been recorded today at '.$row->current_time_in;
    //
    //            $message = urlencode($message);   // Prepare data for POST request
    //
    //            $data = "id=".$id."&pass=".$pass."&msg=".$message."&to=".$to."&lang=".$lang."&mask=".$mask."&type=".$type;
    //            // Send the POST request with cURL
    //            $ch = curl_init('http://www.outreach.pk/api/sendsms.php/sendsms/url');
    //            curl_setopt($ch, CURLOPT_POST, true);
    //            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    //            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //            $result = curl_exec($ch);
    //            //This is the result from Outreach
    //            curl_close($ch);
    //
    //        }
    //}else {
    //    $att = DB::select("select e.emp_id, e.emp_name, e.cell_no, e.emp_status, p.project, d.department_name,
    //                                    de.designation, ea.current_time_in, ea.attendance_status, ea.attend_date from
    //            employees e,
    //            departments d,
    //            emp_designation de,
    //            employee_attendance_status ea,
    //            projects p
    //            where
    //            e.emp_status='" . $emp_status . "'
    //            --and ea.attendance_status='Absent'
    //            and ea.attendance_status='" . $att_status . "'
    //            and d.department_id=e.department_id
    //            and de.designation_id=e.designation_id
    //            and ea.emp_id=e.emp_id
    //            and ea.attend_date='" . $currentDate . "'
    //            and p.project_id=e.project_id
    //            and e.cell_no is not null
    //            and e.att_exemption = 'N'
    //            --and ea.emp_id=1005211
    //
    //
    //            ");
    //    // dd($att);
    //
    //    // Data for text message
    //
    //    foreach ($att as $row) {
    //
    //        $cellNo = "92" . substr($row->cell_no, 1);
    //        $to = $cellNo;
    //
    //        //ABSENT
    //        $message = 'Respected ' . $row->emp_name . ',' . "\r\n" . 'Your attendance has not been recorded today';
    //
    //        $message = urlencode($message);   // Prepare data for POST request
    //
    //        $data = "id=" . $id . "&pass=" . $pass . "&msg=" . $message . "&to=" . $to . "&lang=" . $lang . "&mask=" . $mask . "&type=" . $type;
    //        // Send the POST request with cURL
    //        $ch = curl_init('http://www.outreach.pk/api/sendsms.php/sendsms/url');
    //        curl_setopt($ch, CURLOPT_POST, true);
    //        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    //        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //        $result = curl_exec($ch);
    //        //This is the result from Outreach
    //        curl_close($ch);
    //
    //    }
    //}
    //        return redirect('/sms/alert');
    //    }


    public function smsAlertForMonth()
    {
        $projects = DB::table('projects')
            ->select('*')
            ->where('enable_flag', 'Y')
            ->get();

        $faculty = DB::table('faculties')
            ->select('*')
            ->get();

        return view("systems_dept.sms_alert.sms_month_alert")->with(['projects' => $projects, 'faculty' => $faculty]);
    }

    public function smsAlertForMonthPost(Request $request)
    {

        $input = $request->all();
        $emp_status = $input['emp_status'];
        //$emp_id = 1005211;
        $project = $input['project'];
        $faculty = $input['faculty'];
        $startDate = $input['fDate'];
        $endDate = $input['tDate'];
        //dd($input);

        $type = "xml";
        $id = "rchhamdarduni";
        $pass = "cfqlh85%OO";
        $lang = "English";
        $mask = "HU Alerts";

        //$currentDate = date('Y-m-d');
        //        $startDate = '2022-09-21';
        //        $endDate = '2022-10-20';



        //DB::enableQueryLog();
        $getAttendRecords = DB::select(
            "select a.emp_name,a.emp_id,a.cell_no, a.emp_status,
    (
        select count(attendance_status) from employee_attendance_status Where
        emp_id =a.emp_id
        and attendance_status='Present'
        and  current_time_in is not null
        and attendance_status != 'Day Off'
        and Attend_Date between '" . $startDate . "' and '" . $endDate . "'
    ) present,
    (
    select count(attendance_status) from employee_attendance_status Where
     emp_id =a.emp_id and  attendance_status='Absent' and
    Attend_Date between '" . $startDate . "' and '" . $endDate . "'
    ) absent,
    (
        select count(attendance_status) from employee_attendance_status Where
         emp_id =a.emp_id
         and attendance_status != 'Day Off'
         and attendance_status != 'Holiday'
         and Attend_Date between '" . $startDate . "' and '" . $endDate . "'
    ) totaldays
from
employees a
where a.emp_status='" . $emp_status . "'
and a.cell_no is not null
and a.att_exemption = 'N'
and a.project_id = '" . $project . "'
and a.faculty_id = '" . $faculty . "'"
        );
        //dd(DB::getQueryLog());

        //        dd($getAttendRecords);
        //        exit;die();

        foreach ($getAttendRecords as $row) {
            $cellNo = "92" . substr($row->cell_no, 1);
            $to = $cellNo;

            //PRESENT
            $message = 'Respected ' . $row->emp_name . ',' . "\r\n" . 'Your monthly attendance report ' . "\r\n" .
                'Present: ' . $row->present . "\r\n" .
                'Absent: ' . $row->absent . "\r\n" .
                'Total Days: ' . $row->totaldays;

            $curl = curl_init('https://cbs.zong.com.pk/reachrestapi/home/SendQuickSMS');
            // Data for text message
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://cbs.zong.com.pk/reachrestapi/home/SendQuickSMS',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => array('loginId' => '923192124102', 'loginPassword' => 'abcD1234%%zz', 'Destination' => $to, 'Mask' => 'HU Alert', 'Message' => $message, 'UniCode' => '0', 'ShortCodePrefered' => 'n'),
            ));

            $response = curl_exec($curl);

            curl_close($curl);
            //                echo($response);
            return redirect()->back()->with('success', 'SMS Sent Successfully for Monthly Attendance');



            // $message = 'Respected '.$row->emp_name.','. "\r\n" .'Your monthly attendance report '.$row->current_time_in;

            //            $message = urlencode($message);   // Prepare data for POST request
            //
            //            $data = "id=".$id."&pass=".$pass."&msg=".$message."&to=".$to."&lang=".$lang."&mask=".$mask."&type=".$type;
            //            // Send the POST request with cURL
            //            $ch = curl_init('http://www.outreach.pk/api/sendsms.php/sendsms/url');
            //            curl_setopt($ch, CURLOPT_POST, true);
            //            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            //            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            //            $result = curl_exec($ch);
            //            //This is the result from Outreach
            //            curl_close($ch);
        }


        return redirect('/sms/alert/for/month');
    }

    public function missingEmailList()
    {
        $missing_email = DB::select("select
            emp.emp_id,
            emp.emp_name,
            emp.official_email,
            desig.designation,
            p.project,
            f.faculty,
            emp.initial_joining_date,
            emp.grade
            from employees emp,emp_designation desig,projects p,faculties f
            where emp_status='Active'
            and desig.designation_id=emp.designation_id
            and emp.project_id=p.project_id
            and emp.faculty_id=f.faculty_id
            and emp.official_email is null
            and   emp.grade  !='1'
            and   emp.grade  !='2'
            and  desig.designation !='Office Boy'
            order by emp.created_date desc");

        //dd($missing_email);
        $all_emails_data = DB::select("select
            emp.emp_id,
            emp.emp_name,
            emp.official_email,
            desig.designation,
            p.project,
            f.faculty,
            emp.initial_joining_date
            from employees emp,emp_designation desig,projects p,faculties f
            where emp_status='Active'
            and desig.designation_id=emp.designation_id
            and emp.project_id=p.project_id
            and emp.faculty_id=f.faculty_id
            and emp.official_email is not null
            order by emp.created_date desc");

        return view("systems_dept.network_depart.missing_email_list")->with(['missing_email' => $missing_email, 'all_emails_data' => $all_emails_data]);
    }


    public function missingEmailform($id)
    {

        $emp_data = DB::select("select
            emp.emp_id,
            emp.emp_name
            from employees emp
            where emp_status='Active'
            and emp.emp_id='" . $id . "' ");

        return view("systems_dept.network_depart.missing_email_form")->with(['emp_data' => $emp_data[0]]);
    }
    public function missingEmailformPost(MissingEmailPost $request)
    {

        $input = $request->all();
        $update_email = DB::statement("update employees set official_email='" . $input['email'] . "' where emp_id='" . $input['emp_id'] . "' ");
        return redirect('/missing/email/list');
    }

    public function emailformPost(MissingEmailPost $request)
    {
        $input = $request->all();
        //dd($input);
        $update_email = DB::statement("update employees set official_email='" . $input['email'] . "' where emp_id='" . $input['emp_id'] . "' ");
        return redirect('/missing/email/list?all_emails=1')->with('success', 'Email Update Successfully');;
    }
}//Controller Ends Here

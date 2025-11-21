<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use Carbon\Carbon;
use Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\JWTAuth;

class AuthController extends Controller
{
    /**
     * Create a new AuthController instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->guard = "api"; // add
    }

    /**
     * Get a JWT via given credentials.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function testing(Request $request)
    {
        if ($request->abcd == "12345") {
            $employee = Employee::all()->first();
            return $employee;
        } else {
            return 'okey';
        }
    }
    public function login(Request $request)
    {
        $input = $request->only('emp_id', 'password');
        //dd($input);
        $user = $input['emp_id'];
        $pass = md5($input['password']);
        // $userdata .= '' ;
        $userdata = DB::select("select * from employees a where a.emp_id='" . $user . "' and a.web_password = '" . $pass . "' and a.web_access ='Y'  ");
        // $userdata = DB::table('employees')
        $natureid = '';
        // ->join('appointment_nature','employees.APPOINTMENT_NATURE_ID','=','appointment_nature.APPOINTMENT_NATURE_ID')
        // ->select("select * from employees a where a.emp_id='".$user."' and a.web_password = '".$pass. "' and a.web_access ='Y'  ");
        // print_r($userdata[0]->appointment_nature_id);die;


        // print_r(  $appointment_nature[0]);die;
        if (isset($userdata) && is_array($userdata) && count($userdata) > 0) {
            $appointment_nature = DB::select("select * from appointment_nature where APPOINTMENT_NATURE_ID = '" . $userdata[0]->appointment_nature_id . "' ");
            //    print_r($userdata[0]->appointment_nature_id);die;
            $natureid = $userdata[0]->appointment_nature_id;
            $user = Employee::where([
                'emp_id' => $request->emp_id
            ])->first();
            if (!$user) return response()->json(['emp_id' => ['Unauthorized']], 401);

            if (!$token = auth($this->guard)->login($user)) {
                return response()->json(['emp_id' => ['Unauthorized']], 401);
            }
            return $this->respondWithToken($appointment_nature, $user);
            // return response()->json($token,$user,$appointment_nature);
        } else {
            $code = 406;
            $output = [
                'error' => [
                    'code' => $code,
                    'messages' => "User not found",
                ],
            ];

            return response()->json($output, $code);
        }
    }

    /**
     * Get the authenticated User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function me()
    {
        return response()->json(auth()->user());
    }

    /**
     * Log the user out (Invalidate the token).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout()
    {
        auth()->logout();

        return response()->json(['message' => 'Successfully logged out']);
    }

    /**
     * Refresh a token.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function refresh()
    {
        return $this->respondWithToken(auth()->refresh());
    }

    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function respondWithToken($token, $user)
    {
        //        return response()->json([
        //            'user' => $user,
        //            'access_token' => $token,
        //            'token_type' => 'bearer',
        //            'expires_in' => auth()->factory()->getTTL() * 60
        //        ]);

        return response()->json([
            'user' => $user,
            'access_token' => $token,
            'token_type' => 'bearer',
            //'expires_in' => auth()->factory()->getTTL() * 60
            'expires_in' => auth('api')->factory()->getTTL() * 60
        ]);
    }

    public function update_image_profile(Request $request)
    {
        $input = $request->only('emp_id');
        //dd($input);
        $code = 'success';
        $user = $input['emp_id'];
        $url = "/public/profile_images/" . $user . ".jpg";
        //        $pass = md5($input['password']);
        //        $var = DB::select("select emp_id as image from employees a where a.emp_id='".$user."' and a.web_password = '".$pass. "' and a.web_access ='Y'  ");
        //            '/public/profile_images/'.$user_profile->emp_id.'.jpg';
        //        $image = '/public/profile_images/'.$var.'.jpg';
        //        echo ($image);die;
        //        echo($var['emp_id']);die;
        return response()->json(['code' => $code, 'profile_image' => $url]);
    }

    public function phone_book()
    {
        $code = 'success';
        $phone_ext = DB::select("select * from phone_ext");
        return response()->json(['status' => $code, 'phone' => $phone_ext]);
    }

    public function updatePassword(Request $request)
    {
        $input = $request->only('emp_id', 'password', 'new_password');
        //dd($input);
        $emp_code = $input['emp_id'];

        $old_password = md5($input['password']);
        $new_password = md5($input['new_password']);
        $old_password_check = DB::select("select * from employees a where a.emp_id='" . $emp_code . "' and a.web_password = '" . $old_password . "'  ");

        if (count($old_password_check) > 0) {

            $update_password = DB::statement(" update employees a set a.web_password =  '" . $new_password . "' where a.emp_id ='$emp_code' ");
        } else {
            return response()->json(['status' => 'Failed', 'message' => 'Enter your correct old password!']);
        }
        return response()->json(['status' => 'success', 'message' => 'Password Update Successfully!']);
    }

    public function hr_policies()
    {
        $code = 'success';
        $policy = DB::select('select * from hr_policy');
        return response()->json(['status' => $code, 'phone' => $policy]);
    }

    public function attendance_list(Request $request)
    {
        $input = $request->only('emp_id');
        //dd($input);
        $emp_id = $input['emp_id'];
        $startdate = date('Y/m/d', strtotime('-0 days'));
        $prevous = date('Y-m', strtotime("-1 months", strtotime($startdate))) . '-21';
        if (date('d') > 20) {
            $prevous = date('Y-m', strtotime("-0 months", strtotime($startdate))) . '-21';
        }
        $current = date('Y/m/d');
        $code = 'success';
        $atndnc =  DB::select("select emp_id,attend_date,time_in,time_out,current_time_in,current_time_out,extra_hrs,short_hrs,casual_leave,earned_leave,maternity_leave_wp,hajj_leave,
        study_leave_wp,study_leave_wop,leave_wop,attendance_status
        from employee_attendance_status
        where emp_id='" . $emp_id . "' and attend_date between '$prevous' and '$current' order by attend_date desc");
        return response()->json(['status' => $code, 'attendance' => $atndnc]);
    }

    public function headline()
    {
        $code = 'success';
        $headline = DB::select("select s_no,description,status from hr_headline where status='Y'");
        return response()->json(['status' => $code, 'phone' => $headline]);
    }

    public function leavelist(Request $request)
    {
        $input = $request->only('emp_id');
        $emp_id = $input['emp_id'];
        $code = 'success';
        $user_leaves = DB::table('employee_leaves')
            ->join('hr_leaves', 'employee_leaves.leave_category', '=', 'hr_leaves.leave_id')
            ->select('employee_leaves.*', 'hr_leaves.*')->where(['emp_id' => $emp_id])->get();

        return response()->json(['status' => $code, 'Leaves' => $user_leaves]);
    }

    public function saveLeave(Request $request)
    {

        $validator = Validator::make($request->all(), [ // <---
            'leave_category' => 'required|int',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => '400', 'failed' => 'Leave category must be in int']);
        }

        $validator = Validator::make($request->all(), [ // <---

            'department_id' => 'required|int',

        ]);

        if ($validator->fails()) {
            return response()->json(['status' => '400', 'failed' => 'Department category must be in int']);
        }
        $validator = Validator::make($request->all(), [ // <---

            'user_id' => 'required|int'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => '400', 'failed' => 'User id must be in int']);
        }

        // print_r($request->department_id);die;
        $now = Carbon::now('Asia/Karachi');
        $dayStart = Carbon::now('Asia/Karachi')->startofDay()->addHours(9);
        $dayHalf = Carbon::now('Asia/Karachi')->startofDay()->addHours(11);

        // $userprofile = $request->session()->get('userinfo');

        $startdate = date('Y/m/d', strtotime('-0 days'));
        // print_r($startdate);die;
        $prevous = date('Y-m', strtotime("-1 months", strtotime($startdate))) . '-21';
        if (date('d') > 20) {
            $prevous = date('Y-m', strtotime("-0 months", strtotime($startdate))) . '-21';
        }
        $current = date('Y/m/d');

        $leave_type = $request->leave_type;
        $leave_category = $request->leave_category;
        $emp_id = $request->user_id;
        $leave_reason = str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($request->reason));

        $emp_leaves_balance = DB::table('employee_leaves_entitled')
            ->select('*')
            ->where(['emp_id' => $emp_id])
            ->first();


        $start_date = date('l', strtotime($request->start_date));
        $end_date = date('l', strtotime($request->end_date));


        if ($now <= $dayHalf) {
            $leave_type = 'Normal';
        } else {
            $leave_type = 'Short';
        }


        if ($request->end_date == null) {
            $endDate = $request->start_date;
        } else {
            $endDate = $request->end_date;
        }

        $alreadyapp = DB::select("select * from employee_leaves  where EMP_ID='" . $emp_id . "' and start_date='$request->start_date'");
        //dd($alreadyapp);
        if (count($alreadyapp) >= 1) {
            // return redirect('/add/leave')->with(['errors'=>'You have already applied']);
            return response()->json(['status' => '403', 'error' => 'You have already applied']);
        }

        $emp_hierarchy = DB::table('leave_hierarchy')
            ->select('*')
            ->where('emp_id', '=', $emp_id)
            ->get();

        if ($request->end_date == null) {
            $to = $request->start_date;
            $from = Carbon::createFromFormat('Y-m-d', $request->start_date);
            $diff_in_days = 0.5;
        } else {
            $to = Carbon::createFromFormat('Y-m-d', $request->end_date);
            $from = Carbon::createFromFormat('Y-m-d', $request->start_date);
            $diff_in_days = $to->diffInDays($from) + 1;
        }

        if ($request->days == null) {
            $nfd = 0.5;
        } else {
            $nfd = $diff_in_days;
        }

        //To check casual leaves
        $emp_leaves_balance = DB::table('employee_leaves_entitled')
            ->select('*')
            ->where(['emp_id' => $request->user_id])->first();


        //CHECK USER ENTRY IN THE TABLE
        if ($emp_leaves_balance == null) {
            // return redirect('/add/leave')->with(['errors'=>'No record found against Employee ID '.$request->user_id]);
            return response()->json(['status' => '403', 'error' => 'No record found against Employee ID ' . $request->user_id]);
        }

        //Check previously applied casual leaves for sufficient balance
        if ($leave_category == 8) {

            $emp_casual_leaves_balance = DB::table('employee_leaves')
                ->select('*')
                ->where(['emp_id' => $emp_id])
                ->where(['LEAVE_CATEGORY' => 8])
                ->sum('total_days');

            if ($emp_leaves_balance->casual_leave <= $emp_casual_leaves_balance) {
                // return redirect('/add/leave')->with(['errors'=>'You have zero casual leave balance.']);
                return response()->json(['status' => '403', 'error' => 'You have zero casual leave balance']);
            }

            if ($emp_leaves_balance->casual_leave < $diff_in_days) {
                // return redirect('/add/leave')->with(['errors'=>'Kindly check your casual leave balance and apply again.']);
                return response()->json(['status' => '403', 'error' => 'Kindly check your casual leave balance and apply again']);
            }

            $alreadyAppliedCasual = DB::select("select * from employee_leaves  where EMP_ID='" . $emp_id . "'  and start_date='" . $request->start_date . "' ");

            if (count($alreadyAppliedCasual) >= 1) {
                // return redirect('/add/leave')->with(['errors'=>'You have already applied for leaves in these days']);
                return response()->json(['status' => '403', 'error' => 'You have already applied for leaves in these days']);
            }

            //To check max 7 days Casual leave
            if ($diff_in_days > 7) {
                // return redirect('/add/leave')->with(['errors'=>'At once you can not apply leave for more than 7 days.']);
                return response()->json(['status' => '403', 'error' => 'At once you can not apply leave for more than 7 days.']);
            }
        }

        //Check previously applied earned leaves for sufficient balance
        if ($leave_category == 6) {

            $emp_earned_leaves_balance = DB::table('employee_leaves')
                ->select('*')
                ->where(['emp_id' => $emp_id])
                ->where(['LEAVE_CATEGORY' => 6])
                ->sum('total_days');


            if ($emp_leaves_balance->earned_leave <= $emp_earned_leaves_balance) {
                // return redirect('/add/leave')->with(['errors'=>'You have zero earned leave balance.']);
                return response()->json(['status' => '403', 'error' => 'You have zero earned leave balance']);
            }

            $alreadyAppliedEarned = DB::select("select * from employee_leaves  where EMP_ID='" . $emp_id . "'  and start_date='" . $request->start_date . "' ");

            if (count($alreadyAppliedEarned) >= 1) {
                // return redirect('/add/leave')->with(['errors'=>'You have already applied for leaves in these days']);
                return response()->json(['status' => '403', 'error' => 'You have already applied for leaves in these days']);
            }

            //To check max 7 days Earned leave
            if ($emp_leaves_balance->casual_leave != 0) {
                $earned_to = Carbon::createFromFormat('Y-m-d', $request->start_date);
                $earned_from = Carbon::now('Asia/Karachi');
                $diff_in_days_earned = $earned_to->diffInDays($earned_from) + 1;

                if ($diff_in_days_earned < 7) {
                    // return redirect('/add/leave')->with(['errors' => 'Earned leave must be applied 7 days prior to the availing date if your casual leave balance exists.']);
                    return response()->json(['status' => '403', 'error' => 'Earned leave must be applied 7 days prior to the availing date if your casual leave balance exists.']);
                }
            }
        }

        //Study Leave Master's (With Pay)
        $master_to = Carbon::createFromFormat('Y-m-d', $request->start_date);
        $master_from = Carbon::now('Asia/Karachi');
        $diff_in_days_master = $master_to->diffInDays($master_from) + 1;

        if ($leave_category == 11 && $diff_in_days_master <= 730) {
            $alreadyapp_master = DB::select("select * from employee_leaves  where emp_id='" . $emp_id . "' and leave_category='11' ");
            if (count($alreadyapp_master) > 1) {
                // return redirect('/add/leave')->with(['errors'=>'You can avail Study Leave Master once in an entire service.']);
                return response()->json(['status' => '403', 'error' => 'You can avail Study Leave Master once in an entire service.']);
            }
        }

        //Study Leave PHD (With Pay)
        $phd_to = Carbon::createFromFormat('Y-m-d', $request->start_date);
        $phd_from = Carbon::now('Asia/Karachi');
        $diff_in_days_phd = $phd_to->diffInDays($phd_from) + 1;

        if ($leave_category == 12 && $diff_in_days_phd <= 1460) {
            $alreadyapp_phd = DB::select("select * from employee_leaves  where emp_id='" . $emp_id . "' and leave_category='12' ");
            if (count($alreadyapp_phd) > 1) {
                // return redirect('/add/leave')->with(['errors'=>'You can avail Study Leave PHD once in an entire service.']);
                return response()->json(['status' => '403', 'error' => 'You can avail Study Leave PHD once in an entire service.']);
            }
        }

        //$post['id'] = EMPLOYEES_AVAILED_LINE_SEQ.nextval;
        $post['leave_type'] = $request->leave_type;
        if ($request->leave_category) {
        }
        $post['leave_category'] = $request->leave_category;
        $post['emp_id'] = $request->user_id;
        $post['total_days'] = $nfd;
        $post['start_date'] = $request->start_date;
        $post['end_date'] = $request->end_date;
        $post['reason'] = $leave_reason;
        $post['status'] = 'Pending';
        $post['created_at'] = Carbon::now('Asia/Karachi');
        $post['SANDWICH_STATUS'] = '';
        $post['HOD_LV_STATUS'] = 'P';
        $post['HOD_APPROVAL_DATE'] = '';
        $post['HOD_REMARKS'] = '';
        $post['DEAN_LV_STATUS'] = 'P';
        $post['DEAN_APPROVAL_DATE'] = '';
        $post['DEAN_REMARKS'] = '';
        $post['REGISTRAR_LV_STATUS'] = 'P';
        $post['REGISTRAR_APPROVAL_DATE'] = '';
        $post['REGISTRAR_REMARKS'] = '';
        $post['HR_LV_STATUS'] = 'P';
        $post['HR_APPROVAL_DATE'] = '';
        $post['HR_REMARKS'] = '';
        $post['DEPARTMENT_ID'] = $request->department_id;
        $level = 'P';


        $addLeave = DB::insert("insert into employee_leaves (id,leave_type,leave_category,emp_id,total_days,
                             start_date,end_date,reason,status,created_at,SANDWICH_STATUS,HOD_LV_STATUS,HOD_APPROVAL_DATE,
                             HOD_REMARKS,DEAN_LV_STATUS,DEAN_APPROVAL_DATE,DEAN_REMARKS,REGISTRAR_LV_STATUS,REGISTRAR_APPROVAL_DATE,
                             REGISTRAR_REMARKS,HR_LV_STATUS,HR_APPROVAL_DATE,HR_REMARKS,DEPARTMENT_ID,OD_FILES,PLATFORM)
                      values (EMPLOYEES_AVAILED_LINE_SEQ.nextval, '" . $request->leave_type . "', '" . $request->leave_category . "',
                       '" . $request->user_id . "', '" . $nfd . "', '" . $request->start_date . "', '" . $request->end_date . "', '" . $leave_reason . "',
                        'Pending', '" . $post['created_at'] . "', '', 'P', '', '', 'P', '', '', 'P', '', '', 'P', '', '', '" . $request->department_id . "','','app')");


        //Insert Pending Status according to employee hierarchy level
        $lastInsertId = DB::table('employee_leaves')->select('*')->orderBy('id', 'DESC')->first();

        $emp_hierarchy_level = DB::table('leave_hierarchy')
            ->select('*')
            ->where('emp_id', '=', $emp_id)
            ->count();

        for ($i = 1; $i <= $emp_hierarchy_level; $i++) {
            if ($i == 1) {
                DB::table('employee_leaves')
                    ->where('id', '=', $lastInsertId->id)
                    ->update(['level1' => 'P']);
            } elseif ($i == 2) {
                DB::table('employee_leaves')
                    ->where('id', '=', $lastInsertId->id)
                    ->update(['level2' => 'P']);
            } elseif ($i == 3) {
                DB::table('employee_leaves')
                    ->where('id', '=', $lastInsertId->id)
                    ->update(['level3' => 'P']);
            } elseif ($i == 4) {
                DB::table('employee_leaves')
                    ->where('id', '=', $lastInsertId->id)
                    ->update(['level4' => 'P']);
            } elseif ($i == 5) {
                DB::table('employee_leaves')
                    ->where('id', '=', $lastInsertId->id)
                    ->update(['level5' => 'P']);
            } elseif ($i == 6) {
                DB::table('employee_leaves')
                    ->where('id', '=', $lastInsertId->id)
                    ->update(['level6' => 'P']);
            } elseif ($i == 7) {
                DB::table('employee_leaves')
                    ->where('id', '=', $lastInsertId->id)
                    ->update(['level7' => 'P']);
            } elseif ($i == 8) {
                DB::table('employee_leaves')
                    ->where('id', '=', $lastInsertId->id)
                    ->update(['level8' => 'P']);
            } elseif ($i == 9) {
                DB::table('employee_leaves')
                    ->where('id', '=', $lastInsertId->id)
                    ->update(['level9' => 'P']);
            } elseif ($i == 10) {
                DB::table('employee_leaves')
                    ->where('id', '=', $lastInsertId->id)
                    ->update(['level10' => 'P']);
            }
        }

        return response()->json(['status' => '200', 'success' => 'Leave request submitted successfully']);
    }

    public function leavecategory()
    {
        $leaves = DB::table('hr_leaves')->select('Leave_Id', 'Leave_Name')->where('web_status', 'Y')->get();
        return response()->json(['status' => '200', 'Leave_Type' => $leaves]);
    }

    public function leavecount(Request $request)
    {

        // $userprofile = $request->session()->get('userinfo');
        //dd($userprofile);
        $emp_id = $request->emp_id;

        //$user_leaves= DB::table('employee_leaves_availed')->select('*')->where(['emp_id'=>$emp_id])->get();
        $user_leaves = DB::table('employee_leaves')
            ->join('hr_leaves', 'employee_leaves.leave_category', '=', 'hr_leaves.leave_id')
            ->select('employee_leaves.*', 'hr_leaves.*')
            ->where(['emp_id' => $emp_id])->get();

        return response()->json(['status' => '200', 'message' => $user_leaves]);
        // return view("emp_leave.leave_listing")->with(['user_leaves'=>$user_leaves]);

    }

    /////////////////////////////////////////////////////

    public function leavecount1(Request $request)
    {

        //printf("Now: %s", Carbon::now('Asia/Karachi'));
        //echo 'tomorrow'. Carbon::now('Asia/Karachi')->addDay();
        //echo 'lastWeek'. Carbon::now('Asia/Karachi')->subWeek();
        // $newDateTime = Carbon::now('Asia/Karachi')->subHours(2);
        // $endTime = Carbon::now('Asia/Karachi')->addHours(5);
        // $endTime->Format('d-m-Y g:ia');
        //$dayStart = Carbon::now('Asia/Karachi')->startofDay()->addHours(9);
        //$dayHalf = Carbon::now('Asia/Karachi')->startofDay()->addHours(11);


        // $userprofile = $request->session()->get('userinfo');
        $emp_id = $request->emp_id;

        // print_r($emp_id);die;
        //$emp_leaves_availed = DB::table('leave_approval_ids')->select('*')->where(['apply_by_emp_id'=>$emp_id])->where('proforma_type_id','=',8)->count();

        $emp_casual_leaves = DB::table('employee_leaves')
            ->select('*')
            ->where(['emp_id' => $emp_id])
            ->where('leave_category', '=', 8)
            ->where('leave_type', '=', 'Normal')
            ->where('status', '=', 'Approved')
            ->sum('total_days');


        $emp_short_leaves = DB::table('employee_leaves')
            ->select('*')
            ->where(['emp_id' => $emp_id])
            ->where('leave_category', '=', 8)
            ->where('leave_type', '=', 'Short')
            ->where('status', '=', 'Approved')
            ->sum('total_days');

        $leave_cal_casual = $emp_casual_leaves * 1;
        $leave_cal_short  = $emp_short_leaves * 0.5;
        $availed_casual_leaves = $leave_cal_casual + $leave_cal_short;

        $emp_earned_leaves = DB::table('employee_leaves')
            ->select('*')
            ->where(['emp_id' => $emp_id])
            ->where('leave_category', '=', 6)
            ->where('status', '=', 'Approved')
            ->count();

        $emp_leaves_balance = DB::table('employee_leaves_entitled')
            ->select('*')
            ->where(['emp_id' => $emp_id])
            ->first();

        if ($emp_leaves_balance == null) {
            $emp_leave_default = 0;
        } else {
            $emp_leave_default = $emp_leaves_balance->casual_leave;
        }

        if ($emp_leaves_balance == null) {
            $emp_earned_leave_default = 0;
        } else {
            $emp_earned_leave_default = $emp_leaves_balance->earned_leave;
        }

        $total_casual_leaves = $emp_leave_default + $availed_casual_leaves;
        //$total_casual_leaves = $emp_leave_default;
        $total_earned_leaves = $emp_earned_leave_default + $emp_earned_leaves;

        $emp_attendance = DB::table('employees_attendance')
            ->select('*')
            ->where(['emp_id' => $emp_id, 'attend_date' => '2017-11-06 00:00:00'])
            ->first();


        $leaves_category = DB::table('hr_leaves')
            ->select('*')
            ->where('web_status', '=', 'Y')
            ->get();

        $department = DB::table('departments')
            ->select('department_id', 'department_name')
            ->where(['department_id' => $request->department_id])
            ->first();

        $alreadyapp_master = DB::table('employee_leaves')
            ->select('*')
            ->where('emp_id', '=', $emp_id)
            ->where('leave_category', '=', 11)
            ->count();

        $alreadyapp_phd = DB::table('employee_leaves')
            ->select('*')
            ->where('emp_id', '=', $emp_id)
            ->where('leave_category', '=', 12)
            ->count();

        $alreadyapp_hajj = DB::table('employee_leaves')
            ->select('*')
            ->where('emp_id', '=', $emp_id)
            ->where('leave_category', '=', 3)
            ->count();

        $emp_pending_earned_leaves = DB::table('employee_leaves')
            ->select('*')
            ->where(['emp_id' => $emp_id])
            ->where(['LEAVE_CATEGORY' => 6])
            ->where(['status' => 'Pending'])
            ->sum('total_days');

        $emp_pending_casual_leaves = DB::table('employee_leaves')
            ->select('*')
            ->where(['emp_id' => $emp_id])
            ->where(['LEAVE_CATEGORY' => 8])
            ->where(['status' => 'Pending'])
            ->sum('total_days');


        // return view("emp_leave.leave_form")
        //     ->with(['leave_category'=>$leaves_category, 'user_profile'=>$userprofile,
        //         'department'=>$department, 'emp_attendance'=>$emp_attendance,
        //         'emp_leaves_balance'=>$emp_leaves_balance, 'total_casual_leaves'=>$total_casual_leaves,
        //         'emp_casual_leaves'=>$availed_casual_leaves, 'emp_earned_leaves'=>$emp_earned_leaves,
        //         'total_earned_leaves'=>$total_earned_leaves, 'alreadyapp_master'=>$alreadyapp_master,
        //         'alreadyapp_phd'=>$alreadyapp_phd, 'alreadyapp_hajj'=>$alreadyapp_hajj,
        //         'emp_pending_earned_leaves'=>$emp_pending_earned_leaves, 'emp_pending_casual_leaves'=>$emp_pending_casual_leaves]);
        return response()->json([
            'status' => '200',
            'leave_category' => $leaves_category,
            'department' => $department,
            'emp_attendance' => $emp_attendance,
            'emp_leaves_balance' => $emp_leaves_balance,
            'total_casual_leaves' => $total_casual_leaves,
            'emp_casual_leaves' => $availed_casual_leaves,
            'emp_earned_leaves' => $emp_earned_leaves,
            'total_earned_leaves' => $total_earned_leaves,
            'alreadyapp_master' => $alreadyapp_master,
            'alreadyapp_phd' => $alreadyapp_phd,
            'alreadyapp_hajj' => $alreadyapp_hajj,
            'emp_pending_earned_leaves' => $emp_pending_earned_leaves,
            'emp_pending_casual_leaves' => $emp_pending_casual_leaves
        ]);
    }

    /////////////////////////////////////////////////////


    public function leave_hierarchy(Request $request)
    {
        $validator = Validator::make($request->all(), [ // <---
            'emp_id' => 'required|int',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => '400', 'failed' => 'Employee id must be in int']);
        }
        try {
            $db_query = DB::select("select leave_hierarchy.emp_id,leave_hierarchy.level_id,leave_hierarchy.level_no
,employees.emp_name from leave_hierarchy inner join
employees on employees.emp_id = leave_hierarchy.level_id
where leave_hierarchy.emp_id='" . $request->emp_id . "'");
            return response()->json(['status' => '200', 'db_query' => $db_query]);
        } catch (\Exception $e) {
            throw ($e);
        }
    }

    public function hodleavelist(Request $request)
    {
        $validator = Validator::make($request->all(), [ // <---
            'emp_id' => 'required|int',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => '400', 'failed' => 'Employee id must be in int']);
        }

        //        $userprofile = $request->session()->get('userinfo');
        $emp_id = $request->emp_id;

        //$check_authority = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . $emp_id .' and emp_id!='. $emp_id );
        $check_authority = DB::table('leave_hierarchy as lh')
            ->join('employee_leaves as el', 'el.emp_id', '=', 'lh.emp_id')
            ->select('lh.emp_id', 'lh.level_id', 'lh.level_no', 'el.emp_id', 'el.id')
            ->where('lh.level_id', '=', $emp_id)
            ->where('lh.emp_id', '!=', $emp_id)
            ->orderByDesc('el.id')
            ->get();
        try {
            if (!empty($check_authority)) {

                $hod_team_leaves_level = collect([]);
                $status = "P";
                for ($level_no = 1; $level_no <= 5; $level_no++) {

                    $hod_team_leaves_level = $hod_team_leaves_level->merge($this->getPendingLeavesToHod($emp_id, $level_no, $status)); // Contains foo and bar.
                }
                /*exit;
            foreach ($check_authority as $key => $value) {
                $hod_team_leaves_level = $hod_team_leaves_level->merge($this->getPendingLeavesToHod($emp_id, $value->level_no)); // Contains foo and bar.
            }*/

                //$hod_team_leaves_level = $hod_team_leaves_level->unique();
                return response()->json(['status' => '200', 'result' => $hod_team_leaves_level]);
                //            return view('hod_pages.hod_leave_approval.hod_leave_approval_list')->with('hod_team_leaves', $hod_team_leaves_level);


            }
        } catch (\Exception $e) {
            throw ($e);
        }
    }
    public function getPendingLeavesToHod($emp_id, $level, $status = "P")
    {

        if ($level != 1) {
            $previous_level = "el.level" . ($level - 1);
            $current_level = "el.level" . $level;

            $hod_team_leaves_level = DB::table('employee_leaves as el')
                ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                ->join('employees as e', 'el.emp_id', '=', 'e.emp_id')
                ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
                ->join('departments as dept', 'e.department_id', '=', 'dept.department_id')
                ->join('leave_hierarchy as lh', 'el.emp_id', '=', 'lh.emp_id')
                ->select(
                    'el.id',
                    'el.leave_type',
                    'el.leave_category',
                    'el.emp_id',
                    'el.total_days',
                    'el.start_date',
                    'el.end_date',
                    'el.reason',
                    'el.status',
                    'el.created_at',
                    'el.department_id',
                    'el.level1',
                    'el.level1_remarks',
                    'el.level1_approval_date',
                    'el.level2',
                    'el.level2_remarks',
                    'el.level2_approval_date',
                    'el.level3',
                    'el.level3_remarks',
                    'el.level3_approval_date',
                    'el.level4',
                    'el.level4_remarks',
                    'el.level4_approval_date',
                    'el.level5',
                    'el.level5_remarks',
                    'el.level5_approval_date',
                    'el.level6',
                    'el.level6_remarks',
                    'el.level6_approval_date',
                    'el.level7',
                    'el.level7_remarks',
                    'el.level7_approval_date',
                    'el.level8',
                    'el.level8_remarks',
                    'el.level8_approval_date',
                    'el.level9',
                    'el.level9_remarks',
                    'el.level9_approval_date',
                    'el.level10',
                    'el.level10_remarks',
                    'el.level10_approval_date',
                    'hl.leave_id',
                    'hl.leave_name',
                    'e.emp_id',
                    'e.emp_name',
                    'e.designation_id',
                    'ed.designation_id',
                    'ed.designation',
                    'dept.department_name as department',
                    'dept.department_id',
                    'lh.emp_id',
                    'lh.level_id',
                    'lh.level_no'
                )
                ->where('lh.level_id', '=', $emp_id)
                ->where($previous_level, '=', "A")
                ->where($current_level, '=', $status)
                ->where('lh.level_no', '=', $level)
                ->get();

            return $hod_team_leaves_level;
        } else if ($level == 1) {

            $current_level = "el.level" . $level;
            $hod_team_leaves_level_1 = collect([]);
            $hod_team_leaves_level = DB::table('employee_leaves as el')
                ->join('hr_leaves as hl', 'el.leave_category', '=', 'hl.leave_id')
                ->join('employees as e', 'el.emp_id', '=', 'e.emp_id')
                ->join('emp_designation as ed', 'e.designation_id', '=', 'ed.designation_id')
                ->join('leave_hierarchy as lh', 'el.emp_id', '=', 'lh.emp_id')
                ->select(
                    'el.id',
                    'el.leave_type',
                    'el.leave_category',
                    'el.emp_id',
                    'el.total_days',
                    'el.start_date',
                    'el.end_date',
                    'el.reason',
                    'el.status',
                    'el.created_at',
                    'el.department_id',
                    'el.level1',
                    'el.level1_remarks',
                    'el.level1_approval_date',
                    'el.level2',
                    'el.level2_remarks',
                    'el.level2_approval_date',
                    'el.level3',
                    'el.level3_remarks',
                    'el.level3_approval_date',
                    'el.level4',
                    'el.level4_remarks',
                    'el.level4_approval_date',
                    'el.level5',
                    'el.level5_remarks',
                    'el.level5_approval_date',
                    'el.level6',
                    'el.level6_remarks',
                    'el.level6_approval_date',
                    'el.level7',
                    'el.level7_remarks',
                    'el.level7_approval_date',
                    'el.level8',
                    'el.level8_remarks',
                    'el.level8_approval_date',
                    'el.level9',
                    'el.level9_remarks',
                    'el.level9_approval_date',
                    'el.level10',
                    'el.level10_remarks',
                    'el.level10_approval_date',
                    'hl.leave_id',
                    'hl.leave_name',
                    'e.emp_id',
                    'e.emp_name',
                    'e.designation_id',
                    'ed.designation_id',
                    'ed.designation',
                    'lh.emp_id',
                    'lh.level_id',
                    'lh.level_no'
                )
                ->where('lh.level_id', '=', $emp_id)
                ->where($current_level, '=', $status)
                ->where('lh.level_no', '=', $level)
                ->get();

            foreach ($hod_team_leaves_level as $key => $value) {
                if ($value->level_no == 1) {
                    $hod_team_leaves_level_1[$key] = $value;
                }
            }
            return $hod_team_leaves_level_1;
        }
    }

    public function hodTeamApprovedLeaveList(Request $request)
    {

        $validator = Validator::make($request->all(), [ // <---
            'emp_id' => 'required|int',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => '400', 'failed' => 'Employee id must be in int']);
        }

        //        $userprofile = $request->session()->get('userinfo');
        $emp_id = $request->emp_id;

        //$check_authority = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . $emp_id .' and emp_id!='. $emp_id );
        $check_authority = DB::table('leave_hierarchy as lh')
            ->join('employee_leaves as el', 'el.emp_id', '=', 'lh.emp_id')
            ->select('lh.emp_id', 'lh.level_id', 'lh.level_no', 'el.emp_id', 'el.id')
            ->where('lh.level_id', '=', $emp_id)
            ->where('lh.emp_id', '!=', $emp_id)
            ->orderByDesc('el.id')
            ->get();

        try {
            if (!empty($check_authority)) {

                $hod_team_leaves_level = collect([]);
                $status = "A";
                for ($level_no = 1; $level_no <= 5; $level_no++) {

                    $hod_team_leaves_level = $hod_team_leaves_level->merge($this->getPendingLeavesToHod($emp_id, $level_no, $status)); // Contains foo and bar.
                }


                //$hod_team_leaves_level = $hod_team_leaves_level->unique();
                return response()->json(['status' => '200', 'result' => $hod_team_leaves_level]);
            }
        } catch (\Exception $e) {
            throw ($e);
        }
    }

    public function hodTeamRejectedLeaveList(Request $request)
    {

        $validator = Validator::make($request->all(), [ // <---
            'emp_id' => 'required|int',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => '400', 'failed' => 'Employee id must be in int']);
        }

        //        $userprofile = $request->session()->get('userinfo');
        $emp_id = $request->emp_id;

        //$check_authority = DB::select('select * from LEAVE_HIERARCHY where LEVEL_ID =' . $emp_id .' and emp_id!='. $emp_id );
        $check_authority = DB::table('leave_hierarchy as lh')
            ->join('employee_leaves as el', 'el.emp_id', '=', 'lh.emp_id')
            ->select('lh.emp_id', 'lh.level_id', 'lh.level_no', 'el.emp_id', 'el.id')
            ->where('lh.level_id', '=', $emp_id)
            ->where('lh.emp_id', '!=', $emp_id)
            ->orderByDesc('el.id')
            ->get();

        try {
            if (!empty($check_authority)) {

                $hod_team_leaves_level = collect([]);
                $status = "R";
                for ($level_no = 1; $level_no <= 5; $level_no++) {

                    $hod_team_leaves_level = $hod_team_leaves_level->merge($this->getPendingLeavesToHod($emp_id, $level_no, $status)); // Contains foo and bar.
                }


                //$hod_team_leaves_level = $hod_team_leaves_level->unique();
                return response()->json(['status' => '200', 'result' => $hod_team_leaves_level]);
            }
        } catch (\Exception $e) {
            throw ($e);
        }
    }


    //    ============================================================================

    public function student_bank_voucher(Request $request)
    {
        //dd($request);

        $validator = Validator::make($request->all(), [
            'challan_no' => 'required|int',
        ]);

        if ($validator->fails()) {
            //dd('sd');
            return response()->json(['status' => '400', 'result' => $validator->errors()]);
        }

        if ($request->plateform == 'kuickpay') {
            if ($request->username != 'kuickpay@hamdard.edu.pk' && $request->password != '$abc.KUIckPay||') {
                return response()->json(['status' => '003', 'result' => 'Invalid User Name or Password']);
            }

            try {

                $student_detail = DB::table('student_bank_voucher_detail as voucher')
                    ->select(
                        'voucher.student_id as studentID',
                        'voucher.voucher_no as ChallanID',
                        'voucher.status as PaidStatus',
                        DB::raw("TO_CHAR(voucher.issue_date, 'MM/DD/YYYY') AS issue_date"),
                        DB::raw("TO_CHAR(voucher.due_date, 'MM/DD/YYYY') AS due_date"),
                        DB::raw("TO_CHAR(voucher.issue_date,'MM') AS VoucherMonth"),
                        DB::raw("(SELECT student_name FROM students_enrollment_report WHERE student_id = voucher.student_id) AS studentName")
                    )
                    ->where('voucher.voucher_no', '=', $request->challan_no)
                    ->whereExists(function ($query) use ($request) {
                        $query->select(DB::raw(1))
                            ->from('student_bank_voucher_detail')
                            ->where('voucher.voucher_no', '=', $request->challan_no);
                    })
                    ->groupBy('voucher.student_id', 'voucher.voucher_no', 'voucher.status', 'voucher.issue_date', 'voucher.due_date')
                    ->get();

                $challan_detail = DB::table('student_bank_voucher_detail as voucher')
                    //                ->leftJoin('students_enrollment as std_enr', 'std_enr.student_id', '=', 'voucher.student_id')
                    ->select(
                        'voucher.student_id as studentID',
                        'voucher.voucher_no as ChallanID',
                        'voucher.voucher_no as PVC_Code',
                        'voucher.amount as Amount',
                        //                    'voucher.amount as PayableAmountAfterDueDate',
                        'voucher.status as PaidStatus',
                        DB::raw("TO_CHAR(voucher.issue_date, 'MM/DD/YYYY') AS issue_date"),
                        DB::raw("TO_CHAR(voucher.due_date, 'MM/DD/YYYY') AS due_date"),
                        DB::raw("TO_CHAR(voucher.issue_date,'MM/DD/YYYY') AS VoucherMonth"),
                        // DB::raw("(SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = voucher.detail_account_id) AS account_head"),
                        DB::raw("(SELECT student_name FROM students_enrollment_report WHERE student_id = voucher.student_id) AS studentName"),
                        //                    DB::raw("(SELECT emp_name FROM employees WHERE emp_id = voucher.entry_user) AS entry_user")
                    )
                    ->where('voucher.voucher_no', '=', $request->challan_no)
                    ->whereExists(function ($query) use ($request) {
                        $query->select(DB::raw(1))
                            ->from('student_bank_voucher_detail')
                            ->where('voucher.voucher_no', '=', $request->challan_no);
                    })
                    ->get();


                $tot = 0;
                foreach ($challan_detail as $val) {

                    $total = $tot += $val->amount;
                }

                if ($challan_detail->isEmpty()) {
                    return response()->json(['status' => '001', 'result' => 'Invalid Challan ID or Studentid/formno']);
                } else {

                    $due_date = date('Y-m-d', strtotime($challan_detail[0]->due_date));
                    $current_date = date('Y-m-d');
                    //dd($current_date,$due_date);
                    if ($current_date > $due_date) {
                        //dd('check date');
                        return response()->json(['result' => 'The fee challan has expired, please contact your academy for a new bill']);
                    } else {

                        // dd($detail);
                        $challan_detail[0]->paidstatus == 'Pending' ? $challan_detail[0]->paidstatus = 'U' : $challan_detail[0]->paidstatus = 'P';


                        if ($challan_detail[0]->paidstatus == 'P') {
                            $challan_detail[0]->amountPaid = $total;
                            $challan_detail[0]->PaidDate = $challan_detail[0]->issue_date;
                            $challan_detail[0]->payableamount = $total;
                            $challan_detail[0]->PayableAmountAfterDueDate = $total;
                            $challan_detail[0]->status = '000';
                            $challan_detail[0]->messege = 'Paid marked successfully';
                            $challan_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';

                            return response()->json($challan_detail[0]);
                        } else {

                            $challan_detail[0]->amountPaid = '';
                            $challan_detail[0]->PaidDate = '';
                            $challan_detail[0]->payableamount = $total;
                            $challan_detail[0]->PayableAmountAfterDueDate = $total;
                            $challan_detail[0]->status = '000';
                            $challan_detail[0]->messege = 'UnPaid Voucher';
                            $challan_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';

                            return response()->json($challan_detail[0]);
                        }


                        $student_detail[0]->status = '000';
                        $student_detail[0]->messege = 'Paid marked successfully';
                        $student_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';
                        return response()->json($student_detail[0]);
                    }
                }
            } catch (\Exception $e) {
                //            throw $e;
                return response()->json(['status' => '002', 'Error' => 'Exception/Error']);
            }
        } elseif ($request->plateform == 'ubl') {
            if ($request->username != 'ubl@hamdard.edu.pk' && $request->password != '3g[f_#pBVW-jrcY/3eoM&<%L4dQ)c1;<') {
                return response()->json(['status' => '003', 'result' => 'Invalid User Name or Password']);
            }
            //dd('meezan');
            try {

                $student_detail = DB::table('student_bank_voucher_detail as voucher')
                    ->select(
                        'voucher.student_id as studentID',
                        'voucher.voucher_no as ChallanID',
                        'voucher.status as PaidStatus',
                        DB::raw("TO_CHAR(voucher.issue_date, 'MM/DD/YYYY') AS issue_date"),
                        DB::raw("TO_CHAR(voucher.due_date, 'MM/DD/YYYY') AS due_date"),
                        DB::raw("TO_CHAR(voucher.issue_date,'MM') AS VoucherMonth"),
                        DB::raw("(SELECT student_name FROM students_enrollment_report WHERE student_id = voucher.student_id) AS studentName")
                    )
                    ->where('voucher.voucher_no', '=', $request->challan_no)
                    ->whereExists(function ($query) use ($request) {
                        $query->select(DB::raw(1))
                            ->from('student_bank_voucher_detail')
                            ->where('voucher.voucher_no', '=', $request->challan_no);
                    })
                    ->groupBy('voucher.student_id', 'voucher.voucher_no', 'voucher.status', 'voucher.issue_date', 'voucher.due_date')
                    ->get();

                $challan_detail = DB::table('student_bank_voucher_detail as voucher')
                    //                ->leftJoin('students_enrollment as std_enr', 'std_enr.student_id', '=', 'voucher.student_id')
                    ->select(
                        'voucher.student_id as studentID',
                        'voucher.voucher_no as ChallanID',
                        'voucher.voucher_no as PVC_Code',
                        'voucher.amount as Amount',
                        //                    'voucher.amount as PayableAmountAfterDueDate',
                        'voucher.status as PaidStatus',
                        DB::raw("TO_CHAR(voucher.issue_date, 'MM/DD/YYYY') AS issue_date"),
                        DB::raw("TO_CHAR(voucher.due_date, 'MM/DD/YYYY') AS due_date"),
                        DB::raw("TO_CHAR(voucher.issue_date,'MM/DD/YYYY') AS VoucherMonth"),
                        // DB::raw("(SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = voucher.detail_account_id) AS account_head"),
                        DB::raw("(SELECT student_name FROM students_enrollment_report WHERE student_id = voucher.student_id) AS studentName"),
                        //                    DB::raw("(SELECT emp_name FROM employees WHERE emp_id = voucher.entry_user) AS entry_user")
                    )
                    ->where('voucher.voucher_no', '=', $request->challan_no)
                    ->whereExists(function ($query) use ($request) {
                        $query->select(DB::raw(1))
                            ->from('student_bank_voucher_detail')
                            ->where('voucher.voucher_no', '=', $request->challan_no);
                    })
                    ->get();


                $tot = 0;
                foreach ($challan_detail as $val) {

                    $total = $tot += $val->amount;
                }

                if ($challan_detail->isEmpty()) {
                    return response()->json(['status' => '001', 'result' => 'Invalid Challan ID or Studentid/formno']);
                } else {

                    $due_date = date('Y-m-d', strtotime($challan_detail[0]->due_date));
                    $current_date = date('Y-m-d');
                    //dd($current_date,$due_date);
                    if ($current_date > $due_date) {
                        //dd('check date');
                        return response()->json(['result' => 'The fee challan has expired, please contact your academy for a new bill']);
                    } else {

                        // dd($detail);
                        $challan_detail[0]->paidstatus == 'Pending' ? $challan_detail[0]->paidstatus = 'U' : $challan_detail[0]->paidstatus = 'P';


                        if ($challan_detail[0]->paidstatus == 'P') {
                            $challan_detail[0]->amountPaid = $total;
                            $challan_detail[0]->PaidDate = $challan_detail[0]->issue_date;
                            $challan_detail[0]->payableamount = $total;
                            $challan_detail[0]->PayableAmountAfterDueDate = $total;
                            $challan_detail[0]->status = '000';
                            $challan_detail[0]->messege = 'Paid marked successfully';
                            $challan_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';

                            return response()->json($challan_detail[0]);
                        } else {

                            $challan_detail[0]->amountPaid = '';
                            $challan_detail[0]->PaidDate = '';
                            $challan_detail[0]->payableamount = $total;
                            $challan_detail[0]->PayableAmountAfterDueDate = $total;
                            $challan_detail[0]->status = '000';
                            $challan_detail[0]->messege = 'UnPaid Voucher';
                            $challan_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';

                            return response()->json($challan_detail[0]);
                        }


                        $student_detail[0]->status = '000';
                        $student_detail[0]->messege = 'Paid marked successfully';
                        $student_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';
                        return response()->json($student_detail[0]);
                    }
                }
            } catch (\Exception $e) {
                //            throw $e;
                return response()->json(['status' => '002', 'Error' => 'Exception/Error']);
            }
        } elseif ($request->plateform == 'MeezanBank') {
            if ($request->username != 'meezanbank@hamdard.edu.pk' && $request->password != '$abc.MeeZanBanK||') {
                return response()->json(['status' => '003', 'result' => 'Invalid User Name or Password']);
            }
            //dd('meezan');
            try {

                $student_detail = DB::table('student_bank_voucher_detail as voucher')
                    ->select(
                        'voucher.student_id as studentID',
                        'voucher.voucher_no as ChallanID',
                        'voucher.status as PaidStatus',
                        DB::raw("TO_CHAR(voucher.issue_date, 'MM/DD/YYYY') AS issue_date"),
                        DB::raw("TO_CHAR(voucher.due_date, 'MM/DD/YYYY') AS due_date"),
                        DB::raw("TO_CHAR(voucher.issue_date,'MM') AS VoucherMonth"),
                        DB::raw("(SELECT student_name FROM students_enrollment_report WHERE student_id = voucher.student_id) AS studentName")
                    )
                    ->where('voucher.voucher_no', '=', $request->challan_no)
                    ->whereExists(function ($query) use ($request) {
                        $query->select(DB::raw(1))
                            ->from('student_bank_voucher_detail')
                            ->where('voucher.voucher_no', '=', $request->challan_no);
                    })
                    ->groupBy('voucher.student_id', 'voucher.voucher_no', 'voucher.status', 'voucher.issue_date', 'voucher.due_date')
                    ->get();

                $challan_detail = DB::table('student_bank_voucher_detail as voucher')
                    //                ->leftJoin('students_enrollment as std_enr', 'std_enr.student_id', '=', 'voucher.student_id')
                    ->select(
                        'voucher.student_id as studentID',
                        'voucher.voucher_no as ChallanID',
                        'voucher.voucher_no as PVC_Code',
                        'voucher.amount as Amount',
                        //                    'voucher.amount as PayableAmountAfterDueDate',
                        'voucher.status as PaidStatus',
                        DB::raw("TO_CHAR(voucher.issue_date, 'MM/DD/YYYY') AS issue_date"),
                        DB::raw("TO_CHAR(voucher.due_date, 'MM/DD/YYYY') AS due_date"),
                        DB::raw("TO_CHAR(voucher.issue_date,'MM/DD/YYYY') AS VoucherMonth"),
                        // DB::raw("(SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = voucher.detail_account_id) AS account_head"),
                        DB::raw("(SELECT student_name FROM students_enrollment_report WHERE student_id = voucher.student_id) AS studentName"),
                        //                    DB::raw("(SELECT emp_name FROM employees WHERE emp_id = voucher.entry_user) AS entry_user")
                    )
                    ->where('voucher.voucher_no', '=', $request->challan_no)
                    ->whereExists(function ($query) use ($request) {
                        $query->select(DB::raw(1))
                            ->from('student_bank_voucher_detail')
                            ->where('voucher.voucher_no', '=', $request->challan_no);
                    })
                    ->get();


                $tot = 0;
                foreach ($challan_detail as $val) {

                    $total = $tot += $val->amount;
                }

                if ($challan_detail->isEmpty()) {
                    return response()->json(['status' => '001', 'result' => 'Invalid Challan ID or Studentid/formno']);
                } else {

                    $due_date = date('Y-m-d', strtotime($challan_detail[0]->due_date));
                    $current_date = date('Y-m-d');
                    //dd($current_date,$due_date);
                    if ($current_date > $due_date) {
                        //dd('check date');
                        return response()->json(['result' => 'The fee challan has expired, please contact your academy for a new bill']);
                    } else {

                        // dd($detail);
                        $challan_detail[0]->paidstatus == 'Pending' ? $challan_detail[0]->paidstatus = 'U' : $challan_detail[0]->paidstatus = 'P';


                        if ($challan_detail[0]->paidstatus == 'P') {
                            $challan_detail[0]->amountPaid = $total;
                            $challan_detail[0]->PaidDate = $challan_detail[0]->issue_date;
                            $challan_detail[0]->payableamount = $total;
                            $challan_detail[0]->PayableAmountAfterDueDate = $total;
                            $challan_detail[0]->status = '000';
                            $challan_detail[0]->messege = 'Paid marked successfully';
                            $challan_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';

                            return response()->json($challan_detail[0]);
                        } else {

                            $challan_detail[0]->amountPaid = '';
                            $challan_detail[0]->PaidDate = '';
                            $challan_detail[0]->payableamount = $total;
                            $challan_detail[0]->PayableAmountAfterDueDate = $total;
                            $challan_detail[0]->status = '000';
                            $challan_detail[0]->messege = 'UnPaid Voucher';
                            $challan_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';

                            return response()->json($challan_detail[0]);
                        }


                        $student_detail[0]->status = '000';
                        $student_detail[0]->messege = 'Paid marked successfully';
                        $student_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';
                        return response()->json($student_detail[0]);
                    }
                }
            } catch (\Exception $e) {
                //            throw $e;
                return response()->json(['status' => '002', 'Error' => 'Exception/Error']);
            }
        } else {

            if ($request->username != 'alfalah@hamdard.edu.pk' && $request->password != '$abc.HUAlfalah||') {
                return response()->json(['status' => '003', 'result' => 'Invalid User Name or Password']);
            }


            try {

                $student_detail = DB::table('student_bank_voucher_detail as voucher')
                    ->select(
                        'voucher.student_id as studentID',
                        'voucher.voucher_no as ChallanID',
                        'voucher.status as PaidStatus',
                        DB::raw("TO_CHAR(voucher.issue_date, 'MM/DD/YYYY') AS issue_date"),
                        DB::raw("TO_CHAR(voucher.due_date, 'MM/DD/YYYY') AS due_date"),
                        DB::raw("TO_CHAR(voucher.issue_date,'MM') AS VoucherMonth"),
                        DB::raw("(SELECT student_name FROM students_enrollment_report WHERE student_id = voucher.student_id) AS studentName")
                    )
                    ->where('voucher.voucher_no', '=', $request->challan_no)
                    ->whereExists(function ($query) use ($request) {
                        $query->select(DB::raw(1))
                            ->from('student_bank_voucher_detail')
                            ->where('voucher.voucher_no', '=', $request->challan_no);
                    })
                    ->groupBy('voucher.student_id', 'voucher.voucher_no', 'voucher.status', 'voucher.issue_date', 'voucher.due_date')
                    ->get();



                $challan_detail = DB::table('student_bank_voucher_detail as voucher')
                    //                ->leftJoin('students_enrollment as std_enr', 'std_enr.student_id', '=', 'voucher.student_id')
                    ->select(
                        'voucher.student_id as studentID',
                        'voucher.voucher_no as ChallanID',
                        'voucher.voucher_no as PVC_Code',
                        'voucher.amount as Amount',
                        //                    'voucher.amount as PayableAmountAfterDueDate',
                        'voucher.status as PaidStatus',
                        DB::raw("TO_CHAR(voucher.issue_date, 'MM/DD/YYYY') AS issue_date"),
                        DB::raw("TO_CHAR(voucher.due_date, 'MM/DD/YYYY') AS due_date"),
                        DB::raw("TO_CHAR(voucher.issue_date,'MM/DD/YYYY') AS VoucherMonth"),
                        // DB::raw("(SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = voucher.detail_account_id) AS account_head"),
                        DB::raw("(SELECT student_name FROM students_enrollment_report WHERE student_id = voucher.student_id) AS studentName"),
                        //                    DB::raw("(SELECT emp_name FROM employees WHERE emp_id = voucher.entry_user) AS entry_user")
                    )
                    ->where('voucher.voucher_no', '=', $request->challan_no)
                    ->whereExists(function ($query) use ($request) {
                        $query->select(DB::raw(1))
                            ->from('student_bank_voucher_detail')
                            ->where('voucher.voucher_no', '=', $request->challan_no);
                    })
                    ->get();


                $tot = 0;
                foreach ($challan_detail as $val) {

                    $total = $tot += $val->amount;
                }


                if ($challan_detail->isEmpty()) {
                    return response()->json(['status' => '001', 'result' => 'Invalid Challan ID or Studentid/formno']);
                } else {

                    $due_date = date('Y-m-d', strtotime($challan_detail[0]->due_date));
                    $current_date = date('Y-m-d');
                    //dd($current_date,$due_date);
                    if ($current_date > $due_date) {
                        //dd('check date');
                        return response()->json(['result' => 'The fee challan has expired, please contact your academy for a new bill']);
                    } else {

                        // dd($detail);
                        $challan_detail[0]->paidstatus == 'Pending' ? $challan_detail[0]->paidstatus = 'U' : $challan_detail[0]->paidstatus = 'P';


                        if ($challan_detail[0]->paidstatus == 'P') {
                            $challan_detail[0]->amountPaid = $total;
                            $challan_detail[0]->PaidDate = $challan_detail[0]->issue_date;
                            $challan_detail[0]->payableamount = $total;
                            $challan_detail[0]->PayableAmountAfterDueDate = $total;
                            $challan_detail[0]->status = '000';
                            $challan_detail[0]->messege = 'Paid marked successfully';
                            $challan_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';

                            return response()->json($challan_detail[0]);
                        } else {

                            $challan_detail[0]->amountPaid = '';
                            $challan_detail[0]->PaidDate = '';
                            $challan_detail[0]->payableamount = $total;
                            $challan_detail[0]->PayableAmountAfterDueDate = $total;
                            $challan_detail[0]->status = '000';
                            $challan_detail[0]->messege = 'UnPaid Voucher';
                            $challan_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';

                            return response()->json($challan_detail[0]);
                        }


                        $student_detail[0]->status = '000';
                        $student_detail[0]->messege = 'Paid marked successfully';
                        $student_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';
                        return response()->json($student_detail[0]);
                    }
                }
            } catch (\Exception $e) {
                //            throw $e;
                return response()->json(['status' => '002', 'Error' => 'Exception/Error']);
            }
        }
    }


    public function student_bank_post_voucher(Request $request)
    {

        $input = $request->all();
        //dd($input);


        $validator = Validator::make($request->all(), [ // <---
            'challan_no' => 'required|int',
            //            'merchant_id' => 'required|int'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => '400',
                'result' => $validator->errors()
            ]);
        }


        if ($request->plateform == 'kuickpay') {

            if ($request->username != 'kuickpay@hamdard.edu.pk' && $request->password != '$abc.KUIckPay||') {
                return response()->json(['status' => '003', 'result' => 'Invalid User Name or Password']);
            }


            try {
                $transaction = DB::table('transactions')
                    ->select(DB::raw('MAX(transaction_id) as transaction_id'))
                    ->first();
                //dd('try');
                $transaction_id = $transaction->transaction_id + 1;

                $challan_detail = DB::table('student_bank_voucher_detail as voucher')
                    ->where('voucher.voucher_no', '=', $request->challan_no)
                    ->get();
                //            dd($challan_detail);

                //print_r($challan_detail);die;
                if ($challan_detail->isEmpty()) {
                    return response()->json(['status' => '001', 'result' => 'Invalid Challan ID or Studentid/formno']);
                } else {

                    foreach ($challan_detail as $detail) {

                        //                    return response()->json(['status' => '400', 'result'=>$detail->voucher_no]);
                        //                    die();

                        if ($detail->status == 'Posted') {
                            return response()->json(['paidstatus' => '010', 'result' => 'Voucher is already paid']);
                        } else {


                            // Fetching the student id, bank id, and other details from pending voucher posting

                            $voucherNo = $detail->voucher_no;
                            //dd($voucherNo);





                            $pendingVoucherDetails = DB::table('student_bank_voucher_detail')
                                ->select('project_id', 'student_id', 'bank_id', 'ledger_type', 'general_remarks')
                                ->where('voucher_no', $voucherNo)
                                //                            ->where('detail_account_id',23)

                                ->where('status', 'Pending')
                                ->distinct()
                                ->first();



                            if (!$pendingVoucherDetails) {

                                // Handle the case when the pending voucher details are not found

                                //                            return back()->with('error','Only Admission related vouchers are allowed here!.');
                                return response()->json(['status' => '0156', 'result' => 'Only Admission related vouchers are allowed here!.']);
                                //                            dd($pendingVoucherDetails);

                            }


                            $pre_bank_detail_id = $pendingVoucherDetails->bank_id;
                            //dd($pre_bank_detail_id);


                            DB::table('student_bank_voucher_detail')

                                ->where('voucher_no', $voucherNo)

                                ->update(['bank_id' => 2745]);

                            $pendingVoucherDetails = DB::table('student_bank_voucher_detail')
                                ->select('project_id', 'student_id', 'bank_id', 'ledger_type', 'general_remarks')
                                ->where('voucher_no', $voucherNo)
                                //                            ->where('detail_account_id',23)

                                ->where('status', 'Pending')
                                ->distinct()
                                ->first();

                            $vProjectId = $pendingVoucherDetails->project_id;

                            $vBankId = $pendingVoucherDetails->bank_id;

                            $vLedgerType = $pendingVoucherDetails->ledger_type;

                            $vGeneralRemarks = $pendingVoucherDetails->general_remarks;
                            $student_id_1 = $pendingVoucherDetails->student_id;


                            // Posting the voucher

                            $vTransactionId = DB::table('transactions')->max('transaction_id') + 1;

                            //  $request->merge(['p3190_v_transaction_id' => $vTransactionId]);


                            $vNarration = 'Received Issued Voucher No ' . $voucherNo . ' ' . $vGeneralRemarks . ' ' . '(Pay through KUICKPAY app)';

                            $currentDate = date('Y-m-d');

                            $previousDate = date('Y-m-d', strtotime($currentDate . ' -1 day'));

                            //Inserting into transactions table
                            //dd($currentDate);
                            DB::table('transactions')->insert([

                                'project_id' => $vProjectId,

                                'transaction_id' => $vTransactionId,

                                'transaction_date' => $previousDate,

                                'voucher_type' => 'BR',

                                'entry_user' => 1002899,

                                'entry_time' => date('h:i'),

                                'transaction_narration' => $vNarration,

                                'student_id' => $student_id_1,

                                'ledger_type' => $vLedgerType,

                                'entry_date' => date('Y-m-d'),

                                'issued_voucher_no' => $voucherNo

                            ]);


                            // Inserting into transactions_detail for credit entries

                            $creditEntries = DB::table('student_bank_voucher_detail')
                                ->select('sno', DB::raw($vTransactionId . ' as transaction_id'), 'student_id', DB::raw('NULL as emp_id'), DB::raw("'" . $vNarration . "' as detail_narration"), 'detail_account_id', 'amount as cr')
                                ->where('voucher_no', $voucherNo)
                                ->where('amount', '>', 0)
                                ->get();

                            //dd($creditEntries);
                            if ($creditEntries->isNotEmpty()) {

                                foreach ($creditEntries as $creditEntry) {

                                    DB::table('transactions_detail')->insert([

                                        'sno' => $creditEntry->sno,

                                        'transaction_id' => $creditEntry->transaction_id,

                                        'student_id' => $creditEntry->student_id,

                                        // 'semester_id' => $creditEntry->semester_id,

                                        'emp_id' => null,

                                        'detail_narration' => $creditEntry->detail_narration,

                                        'detail_account_id' => $creditEntry->detail_account_id,

                                        'cr' => $creditEntry->cr

                                    ]);
                                }
                            }


                            $vSno = DB::table('student_bank_voucher_detail')
                                ->where('voucher_no', $voucherNo)
                                ->where('amount', '>', 0)
                                ->max('sno') + 1;


                            $debitEntries = DB::table('student_bank_voucher_detail')
                                ->select(DB::raw($vSno . ' as sno'), DB::raw($vTransactionId . ' as transaction_id'), DB::raw("'" . $vNarration . "' as detail_narration"), DB::raw("'" . $vBankId . "' as detail_account_id"), DB::raw('SUM(amount) as dr'))
                                ->where('voucher_no', $voucherNo)
                                ->where('amount', '>', 0)
                                ->get();



                            if ($debitEntries->isNotEmpty()) {

                                foreach ($debitEntries as $debitEntry) {

                                    DB::table('transactions_detail')->insert([

                                        'sno' => $debitEntry->sno,

                                        'transaction_id' => $debitEntry->transaction_id,

                                        'detail_narration' => $debitEntry->detail_narration,

                                        'detail_account_id' => $debitEntry->detail_account_id,

                                        'dr' => $debitEntry->dr

                                    ]);
                                }
                            }


                            // Update the student voucher entry status to 'Posted'

                            DB::table('student_bank_voucher_detail')

                                ->where('voucher_no', $voucherNo)

                                ->update(['status' => 'Posted']);
                            //dd($input['PaidDate']);
                            $paid_date = date('Y-m-d', strtotime($input['PaidDate']));
                            //dd($paid_date);

                            DB::table('bafl_online_fees_details')->insert([
                                'student_id' => $input['StudentIDOrFormNo'],
                                'challan_no' => $input['challan_no'],
                                'paiddate' => $paid_date,
                                'amountpaid' => $input['AmountPaid'],
                                'branchnameorcode' => $input['BranchNameOrCode'],
                                'pre_bank_id' => $pre_bank_detail_id,
                                'change_bank_msg' => 'student pay through KUICKPAY',
                                'created_at' => date('Y-m-d'), // Assuming 'created_at' is a timestamp field
                                'type' => 'KUICKPAY'
                            ]);


                            // Nullify the barcode id field

                            $voucherNo = null;

                            //                        $challan_detailss = DB::table('student_bank_voucher_detail as voucher')
                            //                            ->where('voucher.voucher_no', '=', $request->challan_no)
                            //                            ->get();
                            $challan_detail = DB::table('student_bank_voucher_detail as voucher')
                                //                ->leftJoin('students_enrollment as std_enr', 'std_enr.student_id', '=', 'voucher.student_id')
                                ->select(
                                    'voucher.student_id as studentID',
                                    'voucher.voucher_no as ChallanID',
                                    'voucher.voucher_no as PVC_Code',
                                    'voucher.amount as PayableAmount',
                                    'voucher.amount as PayableAmountAfterDueDate',
                                    'voucher.status as PaidStatus',
                                    DB::raw("TO_CHAR(voucher.issue_date, 'MM/DD/YYYY') AS issue_date"),
                                    DB::raw("TO_CHAR(voucher.due_date, 'MM/DD/YYYY') AS due_date"),
                                    DB::raw("TO_CHAR(voucher.issue_date,'MM/DD/YYYY') AS VoucherMonth"),
                                    // DB::raw("(SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = voucher.detail_account_id) AS account_head"),
                                    DB::raw("(SELECT student_name FROM students_enrollment_report WHERE student_id = voucher.student_id) AS studentName"),
                                    //                    DB::raw("(SELECT emp_name FROM employees WHERE emp_id = voucher.entry_user) AS entry_user")
                                )
                                ->where('voucher.voucher_no', '=', $request->challan_no)
                                ->whereExists(function ($query) use ($request) {
                                    $query->select(DB::raw(1))
                                        ->from('student_bank_voucher_detail')
                                        ->where('voucher.voucher_no', '=', $request->challan_no);
                                })
                                ->get();


                            $tot = 0;
                            foreach ($challan_detail as $val) {

                                $total = $tot += $val->payableamount;
                            }
                            //dd($challan_detail[0]->payableamount);


                            // dd($total);
                            //$challan_detail = DB::table('student_bank_voucher_detail')->where('voucher_no', '=', $request->challan_no)->fi

                            if ($challan_detail->isEmpty()) {
                                return response()->json(['paidstatus' => '001', 'result' => 'Invalid Challan ID or Studentid/formno']);
                            } else {
                                $final = [];
                                //dd($challan_detail);
                                foreach ($challan_detail as  $detail) {

                                    // dd($detail);
                                    $detail->paidstatus == 'Pending' ? $detail->paidstatus = 'U' : $detail->paidstatus = 'P';


                                    if ($detail->paidstatus == 'P') {
                                        //                                        $challan_detail[0]->amountPaid=$challan_detail[0]->payableamount;
                                        //                                        $challan_detail[0]->PaidDate=$challan_detail[0]->issue_date;
                                        //                                        $challan_detail[0]->t_payableamount= $total;
                                        $challan_detail[0]->status = '000';
                                        $challan_detail[0]->messege = 'Paid marked successfully';
                                        $challan_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';
                                        $final['paidstatus'] =  $challan_detail[0]->status;
                                        $final['StatusCodeDescription'] =  $challan_detail[0]->messege;

                                        return response()->json($final);

                                        //                                        return response()->json(['status' => 'P', 'result'=>'Voucher is already paid']);
                                    } else if ($detail->paidstatus == 'U') {

                                        //                                        $challan_detail[0]->amountPaid='';
                                        //                                        $challan_detail[0]->PaidDate='';
                                        //                                        $challan_detail[0]->t_payableamount= $total;
                                        $challan_detail[0]->status = '000';
                                        $challan_detail[0]->messege = 'UnPaid Voucher';
                                        $challan_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';
                                        $final['paidstatus'] =  $challan_detail[0]->status;
                                        $final['StatusCodeDescription'] =  $challan_detail[0]->messege;
                                        return response()->json($final);
                                    }
                                }


                                //                             dd($detail);
                                $challan_detail[0]->paidstatus == 'Pending' ? $challan_detail[0]->paidstatus = 'U' : $challan_detail[0]->paidstatus = 'P';


                                if ($challan_detail[0]->paidstatus == 'P') {
                                    $challan_detail[0]->amountPaid = $challan_detail[0]->payableamount;
                                    $challan_detail[0]->PaidDate = $challan_detail[0]->issue_date;
                                    $challan_detail[0]->t_payableamount = $total;
                                    $challan_detail[0]->status = '000';
                                    $challan_detail[0]->messege = 'Paid marked successfully';
                                    $challan_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';


                                    return response()->json($challan_detail[0]);

                                    //                                        return response()->json(['status' => 'P', 'result'=>'Voucher is already paid']);
                                } else {

                                    $challan_detail[0]->amountPaid = '';
                                    $challan_detail[0]->PaidDate = '';
                                    $challan_detail[0]->t_payableamount = $total;
                                    $challan_detail[0]->status = '000';
                                    $challan_detail[0]->messege = 'UnPaid Voucher';
                                    $challan_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';

                                    return response()->json($challan_detail[0]);
                                }

                                //
                                //                            $student_detail[0]->status = '000';
                                //                            $student_detail[0]->messege = 'Paid marked successfully';
                                //                            $student_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';
                                //                            return response()->json($student_detail[0]);
                            }
                        }
                    }
                }
            } catch (\Exception $e) {
                //dd('walssss');
                //            throw ($e);
                return response()->json(['status' => '002', 'Error' => 'Exception/Error']);
            }
        } elseif ($request->plateform == 'MeezanBank') {

            if ($request->username != 'meezanbank@hamdard.edu.pk' && $request->password != '$abc.MeeZanBanK||') {
                return response()->json(['status' => '003', 'result' => 'Invalid User Name or Password']);
            }


            try {
                $transaction = DB::table('transactions')
                    ->select(DB::raw('MAX(transaction_id) as transaction_id'))
                    ->first();

                $transaction_id = $transaction->transaction_id + 1;

                $challan_detail = DB::table('student_bank_voucher_detail as voucher')
                    ->where('voucher.voucher_no', '=', $request->challan_no)
                    ->get();

                if ($challan_detail->isEmpty()) {
                    return response()->json(['status' => '001', 'result' => 'Invalid Challan ID or Studentid/formno']);
                } else {

                    foreach ($challan_detail as $detail) {

                        //                    return response()->json(['status' => '400', 'result'=>$detail->voucher_no]);
                        //                    die();

                        if ($detail->status == 'Posted') {
                            return response()->json(['paidstatus' => '010', 'result' => 'Voucher is already paid']);
                        } else {


                            // Fetching the student id, bank id, and other details from pending voucher posting

                            $voucherNo = $detail->voucher_no;
                            //dd($voucherNo);

                            $pendingVoucherDetails = DB::table('student_bank_voucher_detail')
                                ->select('project_id', 'student_id', 'bank_id', 'ledger_type', 'general_remarks')
                                ->where('voucher_no', $voucherNo)
                                //                            ->where('detail_account_id',23)

                                ->where('status', 'Pending')
                                ->distinct()
                                ->first();



                            if (!$pendingVoucherDetails) {

                                // Handle the case when the pending voucher details are not found

                                //                            return back()->with('error','Only Admission related vouchers are allowed here!.');
                                return response()->json(['status' => '0156', 'result' => 'Only Admission related vouchers are allowed here!.']);
                                //                            dd($pendingVoucherDetails);

                            }


                            $pre_bank_detail_id = $pendingVoucherDetails->bank_id;
                            //dd($pre_bank_detail_id);


                            DB::table('student_bank_voucher_detail')

                                ->where('voucher_no', $voucherNo)

                                ->update(['bank_id' => 2745]);

                            $pendingVoucherDetails = DB::table('student_bank_voucher_detail')
                                ->select('project_id', 'student_id', 'bank_id', 'ledger_type', 'general_remarks')
                                ->where('voucher_no', $voucherNo)
                                //                            ->where('detail_account_id',23)

                                ->where('status', 'Pending')
                                ->distinct()
                                ->first();

                            $vProjectId = $pendingVoucherDetails->project_id;

                            $vBankId = $pendingVoucherDetails->bank_id;

                            $vLedgerType = $pendingVoucherDetails->ledger_type;

                            $vGeneralRemarks = $pendingVoucherDetails->general_remarks;
                            $student_id_1 = $pendingVoucherDetails->student_id;


                            // Posting the voucher

                            $vTransactionId = DB::table('transactions')->max('transaction_id') + 1;

                            //  $request->merge(['p3190_v_transaction_id' => $vTransactionId]);


                            $vNarration = 'Received Issued Voucher No ' . $voucherNo . ' ' . $vGeneralRemarks . ' ' . '(Pay through Meezan Bank app)';

                            $currentDate = date('Y-m-d');

                            $previousDate = date('Y-m-d', strtotime($currentDate . ' -1 day'));

                            //Inserting into transactions table
                            //dd($currentDate);
                            DB::table('transactions')->insert([

                                'project_id' => $vProjectId,

                                'transaction_id' => $vTransactionId,

                                'transaction_date' => $previousDate,

                                'voucher_type' => 'BR',

                                'entry_user' => 1002899,

                                'entry_time' => date('h:i'),

                                'transaction_narration' => $vNarration,

                                'student_id' => $student_id_1,

                                'ledger_type' => $vLedgerType,

                                'entry_date' => date('Y-m-d'),

                                'issued_voucher_no' => $voucherNo

                            ]);


                            // Inserting into transactions_detail for credit entries

                            $creditEntries = DB::table('student_bank_voucher_detail')
                                ->select('sno', DB::raw($vTransactionId . ' as transaction_id'), 'student_id', DB::raw('NULL as emp_id'), DB::raw("'" . $vNarration . "' as detail_narration"), 'detail_account_id', 'amount as cr')
                                ->where('voucher_no', $voucherNo)
                                ->where('amount', '>', 0)
                                ->get();

                            //dd($creditEntries);
                            if ($creditEntries->isNotEmpty()) {

                                foreach ($creditEntries as $creditEntry) {

                                    DB::table('transactions_detail')->insert([

                                        'sno' => $creditEntry->sno,

                                        'transaction_id' => $creditEntry->transaction_id,

                                        'student_id' => $creditEntry->student_id,

                                        // 'semester_id' => $creditEntry->semester_id,

                                        'emp_id' => null,

                                        'detail_narration' => $creditEntry->detail_narration,

                                        'detail_account_id' => $creditEntry->detail_account_id,

                                        'cr' => $creditEntry->cr

                                    ]);
                                }
                            }


                            $vSno = DB::table('student_bank_voucher_detail')
                                ->where('voucher_no', $voucherNo)
                                ->where('amount', '>', 0)
                                ->max('sno') + 1;


                            $debitEntries = DB::table('student_bank_voucher_detail')
                                ->select(DB::raw($vSno . ' as sno'), DB::raw($vTransactionId . ' as transaction_id'), DB::raw("'" . $vNarration . "' as detail_narration"), DB::raw("'" . $vBankId . "' as detail_account_id"), DB::raw('SUM(amount) as dr'))
                                ->where('voucher_no', $voucherNo)
                                ->where('amount', '>', 0)
                                ->get();



                            if ($debitEntries->isNotEmpty()) {

                                foreach ($debitEntries as $debitEntry) {

                                    DB::table('transactions_detail')->insert([

                                        'sno' => $debitEntry->sno,

                                        'transaction_id' => $debitEntry->transaction_id,

                                        'detail_narration' => $debitEntry->detail_narration,

                                        'detail_account_id' => $debitEntry->detail_account_id,

                                        'dr' => $debitEntry->dr

                                    ]);
                                }
                            }


                            // Update the student voucher entry status to 'Posted'

                            DB::table('student_bank_voucher_detail')

                                ->where('voucher_no', $voucherNo)

                                ->update(['status' => 'Posted']);
                            //dd($input['PaidDate']);
                            $paid_date = date('Y-m-d', strtotime($input['PaidDate']));
                            //dd($paid_date);

                            DB::table('bafl_online_fees_details')->insert([
                                'student_id' => $input['StudentIDOrFormNo'],
                                'challan_no' => $input['challan_no'],
                                'paiddate' => $paid_date,
                                'amountpaid' => $input['AmountPaid'],
                                'branchnameorcode' => $input['BranchNameOrCode'],
                                'pre_bank_id' => $pre_bank_detail_id,
                                'change_bank_msg' => 'student pay through Meezan App',
                                'created_at' => date('Y-m-d'), // Assuming 'created_at' is a timestamp field
                                'type' => 'MeezanBank'
                            ]);


                            // Nullify the barcode id field

                            $voucherNo = null;

                            //                        $challan_detailss = DB::table('student_bank_voucher_detail as voucher')
                            //                            ->where('voucher.voucher_no', '=', $request->challan_no)
                            //                            ->get();
                            $challan_detail = DB::table('student_bank_voucher_detail as voucher')
                                //                ->leftJoin('students_enrollment as std_enr', 'std_enr.student_id', '=', 'voucher.student_id')
                                ->select(
                                    'voucher.student_id as studentID',
                                    'voucher.voucher_no as ChallanID',
                                    'voucher.voucher_no as PVC_Code',
                                    'voucher.amount as PayableAmount',
                                    'voucher.amount as PayableAmountAfterDueDate',
                                    'voucher.status as PaidStatus',
                                    DB::raw("TO_CHAR(voucher.issue_date, 'MM/DD/YYYY') AS issue_date"),
                                    DB::raw("TO_CHAR(voucher.due_date, 'MM/DD/YYYY') AS due_date"),
                                    DB::raw("TO_CHAR(voucher.issue_date,'MM/DD/YYYY') AS VoucherMonth"),
                                    // DB::raw("(SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = voucher.detail_account_id) AS account_head"),
                                    DB::raw("(SELECT student_name FROM students_enrollment_report WHERE student_id = voucher.student_id) AS studentName"),
                                    //                    DB::raw("(SELECT emp_name FROM employees WHERE emp_id = voucher.entry_user) AS entry_user")
                                )
                                ->where('voucher.voucher_no', '=', $request->challan_no)
                                ->whereExists(function ($query) use ($request) {
                                    $query->select(DB::raw(1))
                                        ->from('student_bank_voucher_detail')
                                        ->where('voucher.voucher_no', '=', $request->challan_no);
                                })
                                ->get();


                            $tot = 0;
                            foreach ($challan_detail as $val) {

                                $total = $tot += $val->payableamount;
                            }
                            //dd($challan_detail[0]->payableamount);


                            // dd($total);
                            //$challan_detail = DB::table('student_bank_voucher_detail')->where('voucher_no', '=', $request->challan_no)->fi

                            if ($challan_detail->isEmpty()) {
                                return response()->json(['paidstatus' => '001', 'result' => 'Invalid Challan ID or Studentid/formno']);
                            } else {
                                $final = [];
                                //dd($challan_detail);
                                foreach ($challan_detail as  $detail) {

                                    // dd($detail);
                                    $detail->paidstatus == 'Pending' ? $detail->paidstatus = 'U' : $detail->paidstatus = 'P';


                                    if ($detail->paidstatus == 'P') {
                                        //                                        $challan_detail[0]->amountPaid=$challan_detail[0]->payableamount;
                                        //                                        $challan_detail[0]->PaidDate=$challan_detail[0]->issue_date;
                                        //                                        $challan_detail[0]->t_payableamount= $total;
                                        $challan_detail[0]->status = '000';
                                        $challan_detail[0]->messege = 'Paid marked successfully';
                                        $challan_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';
                                        $final['paidstatus'] =  $challan_detail[0]->status;
                                        $final['StatusCodeDescription'] =  $challan_detail[0]->messege;

                                        return response()->json($final);

                                        //                                        return response()->json(['status' => 'P', 'result'=>'Voucher is already paid']);
                                    } else if ($detail->paidstatus == 'U') {

                                        //                                        $challan_detail[0]->amountPaid='';
                                        //                                        $challan_detail[0]->PaidDate='';
                                        //                                        $challan_detail[0]->t_payableamount= $total;
                                        $challan_detail[0]->status = '000';
                                        $challan_detail[0]->messege = 'UnPaid Voucher';
                                        $challan_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';
                                        $final['paidstatus'] =  $challan_detail[0]->status;
                                        $final['StatusCodeDescription'] =  $challan_detail[0]->messege;
                                        return response()->json($final);
                                    }
                                }


                                //                             dd($detail);
                                $challan_detail[0]->paidstatus == 'Pending' ? $challan_detail[0]->paidstatus = 'U' : $challan_detail[0]->paidstatus = 'P';


                                if ($challan_detail[0]->paidstatus == 'P') {
                                    $challan_detail[0]->amountPaid = $challan_detail[0]->payableamount;
                                    $challan_detail[0]->PaidDate = $challan_detail[0]->issue_date;
                                    $challan_detail[0]->t_payableamount = $total;
                                    $challan_detail[0]->status = '000';
                                    $challan_detail[0]->messege = 'Paid marked successfully';
                                    $challan_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';


                                    return response()->json($challan_detail[0]);

                                    //                                        return response()->json(['status' => 'P', 'result'=>'Voucher is already paid']);
                                } else {

                                    $challan_detail[0]->amountPaid = '';
                                    $challan_detail[0]->PaidDate = '';
                                    $challan_detail[0]->t_payableamount = $total;
                                    $challan_detail[0]->status = '000';
                                    $challan_detail[0]->messege = 'UnPaid Voucher';
                                    $challan_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';

                                    return response()->json($challan_detail[0]);
                                }

                                //
                                //                            $student_detail[0]->status = '000';
                                //                            $student_detail[0]->messege = 'Paid marked successfully';
                                //                            $student_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';
                                //                            return response()->json($student_detail[0]);
                            }
                        }
                    }
                }
            } catch (\Exception $e) {
                //dd('walssss');
                //            throw ($e);
                return response()->json(['status' => '002', 'Error' => 'Exception/Error']);
            }
        } elseif ($request->plateform == 'ubl') {

            if ($request->username != 'ubl@hamdard.edu.pk' && $request->password != '3g[f_#pBVW-jrcY/3eoM&<%L4dQ)c1;<') {
                return response()->json(['status' => '003', 'result' => 'Invalid User Name or Password']);
            }


            try {
                $transaction = DB::table('transactions')
                    ->select(DB::raw('MAX(transaction_id) as transaction_id'))
                    ->first();

                $transaction_id = $transaction->transaction_id + 1;

                $challan_detail = DB::table('student_bank_voucher_detail as voucher')
                    ->where('voucher.voucher_no', '=', $request->challan_no)
                    ->get();

                if ($challan_detail->isEmpty()) {
                    return response()->json(['status' => '001', 'result' => 'Invalid Challan ID or Studentid/formno']);
                } else {

                    foreach ($challan_detail as $detail) {

                        //                    return response()->json(['status' => '400', 'result'=>$detail->voucher_no]);
                        //                    die();

                        if ($detail->status == 'Posted') {
                            return response()->json(['paidstatus' => '010', 'result' => 'Voucher is already paid']);
                        } else {


                            // Fetching the student id, bank id, and other details from pending voucher posting

                            $voucherNo = $detail->voucher_no;
                            //dd($voucherNo);

                            $pendingVoucherDetails = DB::table('student_bank_voucher_detail')
                                ->select('project_id', 'student_id', 'bank_id', 'ledger_type', 'general_remarks')
                                ->where('voucher_no', $voucherNo)
                                //                            ->where('detail_account_id',23)

                                ->where('status', 'Pending')
                                ->distinct()
                                ->first();



                            if (!$pendingVoucherDetails) {

                                // Handle the case when the pending voucher details are not found

                                //                            return back()->with('error','Only Admission related vouchers are allowed here!.');
                                return response()->json(['status' => '0156', 'result' => 'Only Admission related vouchers are allowed here!.']);
                                //                            dd($pendingVoucherDetails);

                            }


                            $pre_bank_detail_id = $pendingVoucherDetails->bank_id;
                            //dd($pre_bank_detail_id);


                            DB::table('student_bank_voucher_detail')

                                ->where('voucher_no', $voucherNo)

                                ->update(['bank_id' => 2745]);

                            $pendingVoucherDetails = DB::table('student_bank_voucher_detail')
                                ->select('project_id', 'student_id', 'bank_id', 'ledger_type', 'general_remarks')
                                ->where('voucher_no', $voucherNo)
                                //                            ->where('detail_account_id',23)

                                ->where('status', 'Pending')
                                ->distinct()
                                ->first();

                            $vProjectId = $pendingVoucherDetails->project_id;

                            $vBankId = $pendingVoucherDetails->bank_id;

                            $vLedgerType = $pendingVoucherDetails->ledger_type;

                            $vGeneralRemarks = $pendingVoucherDetails->general_remarks;
                            $student_id_1 = $pendingVoucherDetails->student_id;


                            // Posting the voucher

                            $vTransactionId = DB::table('transactions')->max('transaction_id') + 1;

                            //  $request->merge(['p3190_v_transaction_id' => $vTransactionId]);


                            $vNarration = 'Received Issued Voucher No ' . $voucherNo . ' ' . $vGeneralRemarks . ' ' . '(Pay through Ubl Bank app)';

                            $currentDate = date('Y-m-d');

                            $previousDate = date('Y-m-d', strtotime($currentDate . ' -1 day'));

                            //Inserting into transactions table
                            //dd($currentDate);
                            DB::table('transactions')->insert([

                                'project_id' => $vProjectId,

                                'transaction_id' => $vTransactionId,

                                'transaction_date' => $previousDate,

                                'voucher_type' => 'BR',

                                'entry_user' => 1002899,

                                'entry_time' => date('h:i'),

                                'transaction_narration' => $vNarration,

                                'student_id' => $student_id_1,

                                'ledger_type' => $vLedgerType,

                                'entry_date' => date('Y-m-d'),

                                'issued_voucher_no' => $voucherNo

                            ]);


                            // Inserting into transactions_detail for credit entries

                            $creditEntries = DB::table('student_bank_voucher_detail')
                                ->select('sno', DB::raw($vTransactionId . ' as transaction_id'), 'student_id', DB::raw('NULL as emp_id'), DB::raw("'" . $vNarration . "' as detail_narration"), 'detail_account_id', 'amount as cr')
                                ->where('voucher_no', $voucherNo)
                                ->where('amount', '>', 0)
                                ->get();

                            //dd($creditEntries);
                            if ($creditEntries->isNotEmpty()) {

                                foreach ($creditEntries as $creditEntry) {

                                    DB::table('transactions_detail')->insert([

                                        'sno' => $creditEntry->sno,

                                        'transaction_id' => $creditEntry->transaction_id,

                                        'student_id' => $creditEntry->student_id,

                                        // 'semester_id' => $creditEntry->semester_id,

                                        'emp_id' => null,

                                        'detail_narration' => $creditEntry->detail_narration,

                                        'detail_account_id' => $creditEntry->detail_account_id,

                                        'cr' => $creditEntry->cr

                                    ]);
                                }
                            }


                            $vSno = DB::table('student_bank_voucher_detail')
                                ->where('voucher_no', $voucherNo)
                                ->where('amount', '>', 0)
                                ->max('sno') + 1;


                            $debitEntries = DB::table('student_bank_voucher_detail')
                                ->select(DB::raw($vSno . ' as sno'), DB::raw($vTransactionId . ' as transaction_id'), DB::raw("'" . $vNarration . "' as detail_narration"), DB::raw("'" . $vBankId . "' as detail_account_id"), DB::raw('SUM(amount) as dr'))
                                ->where('voucher_no', $voucherNo)
                                ->where('amount', '>', 0)
                                ->get();



                            if ($debitEntries->isNotEmpty()) {

                                foreach ($debitEntries as $debitEntry) {

                                    DB::table('transactions_detail')->insert([

                                        'sno' => $debitEntry->sno,

                                        'transaction_id' => $debitEntry->transaction_id,

                                        'detail_narration' => $debitEntry->detail_narration,

                                        'detail_account_id' => $debitEntry->detail_account_id,

                                        'dr' => $debitEntry->dr

                                    ]);
                                }
                            }


                            // Update the student voucher entry status to 'Posted'

                            DB::table('student_bank_voucher_detail')

                                ->where('voucher_no', $voucherNo)

                                ->update(['status' => 'Posted']);
                            //dd($input['PaidDate']);
                            $paid_date = date('Y-m-d', strtotime($input['PaidDate']));
                            //dd($paid_date);

                            DB::table('bafl_online_fees_details')->insert([
                                'student_id' => $input['StudentIDOrFormNo'],
                                'challan_no' => $input['challan_no'],
                                'paiddate' => $paid_date,
                                'amountpaid' => $input['AmountPaid'],
                                'branchnameorcode' => $input['BranchNameOrCode'],
                                'pre_bank_id' => $pre_bank_detail_id,
                                'change_bank_msg' => 'student pay through Ubl App',
                                'created_at' => date('Y-m-d'), // Assuming 'created_at' is a timestamp field
                                'type' => 'ubl'
                            ]);


                            // Nullify the barcode id field

                            $voucherNo = null;

                            //                        $challan_detailss = DB::table('student_bank_voucher_detail as voucher')
                            //                            ->where('voucher.voucher_no', '=', $request->challan_no)
                            //                            ->get();
                            $challan_detail = DB::table('student_bank_voucher_detail as voucher')
                                //                ->leftJoin('students_enrollment as std_enr', 'std_enr.student_id', '=', 'voucher.student_id')
                                ->select(
                                    'voucher.student_id as studentID',
                                    'voucher.voucher_no as ChallanID',
                                    'voucher.voucher_no as PVC_Code',
                                    'voucher.amount as PayableAmount',
                                    'voucher.amount as PayableAmountAfterDueDate',
                                    'voucher.status as PaidStatus',
                                    DB::raw("TO_CHAR(voucher.issue_date, 'MM/DD/YYYY') AS issue_date"),
                                    DB::raw("TO_CHAR(voucher.due_date, 'MM/DD/YYYY') AS due_date"),
                                    DB::raw("TO_CHAR(voucher.issue_date,'MM/DD/YYYY') AS VoucherMonth"),
                                    // DB::raw("(SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = voucher.detail_account_id) AS account_head"),
                                    DB::raw("(SELECT student_name FROM students_enrollment_report WHERE student_id = voucher.student_id) AS studentName"),
                                    //                    DB::raw("(SELECT emp_name FROM employees WHERE emp_id = voucher.entry_user) AS entry_user")
                                )
                                ->where('voucher.voucher_no', '=', $request->challan_no)
                                ->whereExists(function ($query) use ($request) {
                                    $query->select(DB::raw(1))
                                        ->from('student_bank_voucher_detail')
                                        ->where('voucher.voucher_no', '=', $request->challan_no);
                                })
                                ->get();


                            $tot = 0;
                            foreach ($challan_detail as $val) {

                                $total = $tot += $val->payableamount;
                            }
                            //dd($challan_detail[0]->payableamount);


                            // dd($total);
                            //$challan_detail = DB::table('student_bank_voucher_detail')->where('voucher_no', '=', $request->challan_no)->fi

                            if ($challan_detail->isEmpty()) {
                                return response()->json(['paidstatus' => '001', 'result' => 'Invalid Challan ID or Studentid/formno']);
                            } else {
                                $final = [];
                                //dd($challan_detail);
                                foreach ($challan_detail as  $detail) {

                                    // dd($detail);
                                    $detail->paidstatus == 'Pending' ? $detail->paidstatus = 'U' : $detail->paidstatus = 'P';


                                    if ($detail->paidstatus == 'P') {
                                        //                                        $challan_detail[0]->amountPaid=$challan_detail[0]->payableamount;
                                        //                                        $challan_detail[0]->PaidDate=$challan_detail[0]->issue_date;
                                        //                                        $challan_detail[0]->t_payableamount= $total;
                                        $challan_detail[0]->status = '000';
                                        $challan_detail[0]->messege = 'Paid marked successfully';
                                        $challan_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';
                                        $final['paidstatus'] =  $challan_detail[0]->status;
                                        $final['StatusCodeDescription'] =  $challan_detail[0]->messege;

                                        return response()->json($final);

                                        //                                        return response()->json(['status' => 'P', 'result'=>'Voucher is already paid']);
                                    } else if ($detail->paidstatus == 'U') {

                                        //                                        $challan_detail[0]->amountPaid='';
                                        //                                        $challan_detail[0]->PaidDate='';
                                        //                                        $challan_detail[0]->t_payableamount= $total;
                                        $challan_detail[0]->status = '000';
                                        $challan_detail[0]->messege = 'UnPaid Voucher';
                                        $challan_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';
                                        $final['paidstatus'] =  $challan_detail[0]->status;
                                        $final['StatusCodeDescription'] =  $challan_detail[0]->messege;
                                        return response()->json($final);
                                    }
                                }


                                //                             dd($detail);
                                $challan_detail[0]->paidstatus == 'Pending' ? $challan_detail[0]->paidstatus = 'U' : $challan_detail[0]->paidstatus = 'P';


                                if ($challan_detail[0]->paidstatus == 'P') {
                                    $challan_detail[0]->amountPaid = $challan_detail[0]->payableamount;
                                    $challan_detail[0]->PaidDate = $challan_detail[0]->issue_date;
                                    $challan_detail[0]->t_payableamount = $total;
                                    $challan_detail[0]->status = '000';
                                    $challan_detail[0]->messege = 'Paid marked successfully';
                                    $challan_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';


                                    return response()->json($challan_detail[0]);

                                    //                                        return response()->json(['status' => 'P', 'result'=>'Voucher is already paid']);
                                } else {

                                    $challan_detail[0]->amountPaid = '';
                                    $challan_detail[0]->PaidDate = '';
                                    $challan_detail[0]->t_payableamount = $total;
                                    $challan_detail[0]->status = '000';
                                    $challan_detail[0]->messege = 'UnPaid Voucher';
                                    $challan_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';

                                    return response()->json($challan_detail[0]);
                                }

                                //
                                //                            $student_detail[0]->status = '000';
                                //                            $student_detail[0]->messege = 'Paid marked successfully';
                                //                            $student_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';
                                //                            return response()->json($student_detail[0]);
                            }
                        }
                    }
                }
            } catch (\Exception $e) {
                //dd('walssss');
                //            throw ($e);
                return response()->json(['status' => '002', 'Error' => 'Exception/Error']);
            }
        } else {


            if ($request->username != 'alfalah@hamdard.edu.pk' && $request->password != '$abc.HUAlfalah||') {
                return response()->json(['status' => '003', 'result' => 'Invalid User Name or Password']);
            }

            // dd('bafl');
            try {
                $transaction = DB::table('transactions')
                    ->select(DB::raw('MAX(transaction_id) as transaction_id'))
                    ->first();

                $transaction_id = $transaction->transaction_id + 1;
                //            print_r($transaction_id);



                $challan_detail = DB::table('student_bank_voucher_detail as voucher')
                    ->where('voucher.voucher_no', '=', $request->challan_no)
                    ->get();
                //            dd($challan_detail);

                //print_r($challan_detail);die;
                if ($challan_detail->isEmpty()) {
                    return response()->json(['status' => '001', 'result' => 'Invalid Challan ID or Studentid/formno']);
                } else {

                    foreach ($challan_detail as $detail) {

                        //                    return response()->json(['status' => '400', 'result'=>$detail->voucher_no]);
                        //                    die();

                        if ($detail->status == 'Posted') {
                            return response()->json(['paidstatus' => '010', 'result' => 'Voucher is already paid']);
                        } else {


                            // Fetching the student id, bank id, and other details from pending voucher posting

                            $voucherNo = $detail->voucher_no;
                            //dd($voucherNo);





                            $pendingVoucherDetails = DB::table('student_bank_voucher_detail')
                                ->select('project_id', 'student_id', 'bank_id', 'ledger_type', 'general_remarks')
                                ->where('voucher_no', $voucherNo)
                                //                            ->where('detail_account_id',23)

                                ->where('status', 'Pending')
                                ->distinct()
                                ->first();
                            //dd($pendingVoucherDetails);


                            if (!$pendingVoucherDetails) {

                                // Handle the case when the pending voucher details are not found

                                //                            return back()->with('error','Only Admission related vouchers are allowed here!.');
                                return response()->json(['status' => '0156', 'result' => 'Only Admission related vouchers are allowed here!.']);
                                //                            dd($pendingVoucherDetails);

                            }


                            $pre_bank_detail_id = $pendingVoucherDetails->bank_id;
                            //dd($pre_bank_detail_id);


                            DB::table('student_bank_voucher_detail')

                                ->where('voucher_no', $voucherNo)

                                ->update(['bank_id' => 2250]);

                            $pendingVoucherDetails = DB::table('student_bank_voucher_detail')
                                ->select('project_id', 'student_id', 'bank_id', 'ledger_type', 'general_remarks')
                                ->where('voucher_no', $voucherNo)
                                //                            ->where('detail_account_id',23)

                                ->where('status', 'Pending')
                                ->distinct()
                                ->first();
                            //dd($pendingVoucherDetails);

                            $vProjectId = $pendingVoucherDetails->project_id;

                            $vBankId = $pendingVoucherDetails->bank_id;

                            $vLedgerType = $pendingVoucherDetails->ledger_type;

                            $vGeneralRemarks = $pendingVoucherDetails->general_remarks;
                            $student_id_1 = $pendingVoucherDetails->student_id;


                            // Posting the voucher

                            $vTransactionId = DB::table('transactions')->max('transaction_id') + 1;
                            //dd($vTransactionId);
                            //  $request->merge(['p3190_v_transaction_id' => $vTransactionId]);


                            $vNarration = 'Received Issued Voucher No ' . $voucherNo . ' ' . $vGeneralRemarks . ' ' . '(Pay through Bank Alfalah app)';

                            $currentDate = date('Y-m-d');

                            $previousDate = date('Y-m-d');

                            //Inserting into transactions table

                            DB::table('transactions')->insert([

                                'project_id' => $vProjectId,

                                'transaction_id' => $vTransactionId,

                                'transaction_date' => $previousDate,

                                'voucher_type' => 'BR',

                                'entry_user' => 1002899,

                                'entry_time' => date('h:i'),

                                'transaction_narration' => $vNarration,

                                'student_id' => $student_id_1,

                                'ledger_type' => $vLedgerType,

                                'entry_date' => date('Y-m-d'),

                                'issued_voucher_no' => $voucherNo

                            ]);


                            // Inserting into transactions_detail for credit entries

                            $creditEntries = DB::table('student_bank_voucher_detail')
                                ->select('sno', DB::raw($vTransactionId . ' as transaction_id'), 'student_id', DB::raw('NULL as emp_id'), DB::raw("'" . $vNarration . "' as detail_narration"), 'detail_account_id', 'amount as cr')
                                ->where('voucher_no', $voucherNo)
                                ->where('amount', '>', 0)
                                ->get();


                            if ($creditEntries->isNotEmpty()) {

                                foreach ($creditEntries as $creditEntry) {

                                    DB::table('transactions_detail')->insert([

                                        'sno' => $creditEntry->sno,

                                        'transaction_id' => $creditEntry->transaction_id,

                                        'student_id' => $creditEntry->student_id,

                                        // 'semester_id' => $creditEntry->semester_id,

                                        'emp_id' => null,

                                        'detail_narration' => $creditEntry->detail_narration,

                                        'detail_account_id' => $creditEntry->detail_account_id,

                                        'cr' => $creditEntry->cr

                                    ]);
                                }
                            }


                            $vSno = DB::table('student_bank_voucher_detail')
                                ->where('voucher_no', $voucherNo)
                                ->where('amount', '>', 0)
                                ->max('sno') + 1;

                            $debitEntries = DB::table('student_bank_voucher_detail')
                                ->select(DB::raw($vSno . ' as sno'), DB::raw($vTransactionId . ' as transaction_id'), DB::raw("'" . $vNarration . "' as detail_narration"), DB::raw("'" . $vBankId . "' as detail_account_id"), DB::raw('SUM(amount) as dr'))
                                ->where('voucher_no', $voucherNo)
                                ->where('amount', '>', 0)
                                ->get();



                            if ($debitEntries->isNotEmpty()) {

                                foreach ($debitEntries as $debitEntry) {

                                    DB::table('transactions_detail')->insert([

                                        'sno' => $debitEntry->sno,

                                        'transaction_id' => $debitEntry->transaction_id,

                                        'detail_narration' => $debitEntry->detail_narration,

                                        'detail_account_id' => $debitEntry->detail_account_id,

                                        'dr' => $debitEntry->dr

                                    ]);
                                }
                            }


                            // Update the student voucher entry status to 'Posted'

                            DB::table('student_bank_voucher_detail')

                                ->where('voucher_no', $voucherNo)

                                ->update(['status' => 'Posted']);
                            //dd($input['PaidDate']);
                            $paid_date = date('Y-m-d', strtotime($input['PaidDate']));
                            //dd($paid_date);

                            DB::table('bafl_online_fees_details')->insert([
                                'student_id' => $input['StudentIDOrFormNo'],
                                'challan_no' => $input['challan_no'],
                                'paiddate' => $paid_date,
                                'amountpaid' => $input['AmountPaid'],
                                'branchnameorcode' => $input['BranchNameOrCode'],
                                'pre_bank_id' => $pre_bank_detail_id,
                                'change_bank_msg' => 'student pay through ALFA app',
                                'created_at' => date('Y-m-d'), // Assuming 'created_at' is a timestamp field
                                'type' => 'ALFA'
                            ]);


                            // Nullify the barcode id field

                            $voucherNo = null;

                            //                        $challan_detailss = DB::table('student_bank_voucher_detail as voucher')
                            //                            ->where('voucher.voucher_no', '=', $request->challan_no)
                            //                            ->get();
                            $challan_detail = DB::table('student_bank_voucher_detail as voucher')
                                //                ->leftJoin('students_enrollment as std_enr', 'std_enr.student_id', '=', 'voucher.student_id')
                                ->select(
                                    'voucher.student_id as studentID',
                                    'voucher.voucher_no as ChallanID',
                                    'voucher.voucher_no as PVC_Code',
                                    'voucher.amount as PayableAmount',
                                    'voucher.amount as PayableAmountAfterDueDate',
                                    'voucher.status as PaidStatus',
                                    DB::raw("TO_CHAR(voucher.issue_date, 'MM/DD/YYYY') AS issue_date"),
                                    DB::raw("TO_CHAR(voucher.due_date, 'MM/DD/YYYY') AS due_date"),
                                    DB::raw("TO_CHAR(voucher.issue_date,'MM/DD/YYYY') AS VoucherMonth"),
                                    // DB::raw("(SELECT detail_account_title FROM detail_chart_of_accounts WHERE detail_account_id = voucher.detail_account_id) AS account_head"),
                                    DB::raw("(SELECT student_name FROM students_enrollment_report WHERE student_id = voucher.student_id) AS studentName"),
                                    //                    DB::raw("(SELECT emp_name FROM employees WHERE emp_id = voucher.entry_user) AS entry_user")
                                )
                                ->where('voucher.voucher_no', '=', $request->challan_no)
                                ->whereExists(function ($query) use ($request) {
                                    $query->select(DB::raw(1))
                                        ->from('student_bank_voucher_detail')
                                        ->where('voucher.voucher_no', '=', $request->challan_no);
                                })
                                ->get();


                            $tot = 0;
                            foreach ($challan_detail as $val) {

                                $total = $tot += $val->payableamount;
                            }
                            //dd($challan_detail[0]->payableamount);


                            // dd($total);
                            //$challan_detail = DB::table('student_bank_voucher_detail')->where('voucher_no', '=', $request->challan_no)->fi

                            if ($challan_detail->isEmpty()) {
                                return response()->json(['paidstatus' => '001', 'result' => 'Invalid Challan ID or Studentid/formno']);
                            } else {
                                $final = [];
                                //dd($challan_detail);
                                foreach ($challan_detail as  $detail) {

                                    // dd($detail);
                                    $detail->paidstatus == 'Pending' ? $detail->paidstatus = 'U' : $detail->paidstatus = 'P';


                                    if ($detail->paidstatus == 'P') {
                                        //                                        $challan_detail[0]->amountPaid=$challan_detail[0]->payableamount;
                                        //                                        $challan_detail[0]->PaidDate=$challan_detail[0]->issue_date;
                                        //                                        $challan_detail[0]->t_payableamount= $total;
                                        $challan_detail[0]->status = '000';
                                        $challan_detail[0]->messege = 'Paid marked successfully';
                                        $challan_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';
                                        $final['paidstatus'] =  $challan_detail[0]->status;
                                        $final['StatusCodeDescription'] =  $challan_detail[0]->messege;

                                        return response()->json($final);

                                        //                                        return response()->json(['status' => 'P', 'result'=>'Voucher is already paid']);
                                    } else if ($detail->paidstatus == 'U') {

                                        //                                        $challan_detail[0]->amountPaid='';
                                        //                                        $challan_detail[0]->PaidDate='';
                                        //                                        $challan_detail[0]->t_payableamount= $total;
                                        $challan_detail[0]->status = '000';
                                        $challan_detail[0]->messege = 'UnPaid Voucher';
                                        $challan_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';
                                        $final['paidstatus'] =  $challan_detail[0]->status;
                                        $final['StatusCodeDescription'] =  $challan_detail[0]->messege;
                                        return response()->json($final);
                                    }
                                }


                                //                             dd($detail);
                                $challan_detail[0]->paidstatus == 'Pending' ? $challan_detail[0]->paidstatus = 'U' : $challan_detail[0]->paidstatus = 'P';


                                if ($challan_detail[0]->paidstatus == 'P') {
                                    $challan_detail[0]->amountPaid = $challan_detail[0]->payableamount;
                                    $challan_detail[0]->PaidDate = $challan_detail[0]->issue_date;
                                    $challan_detail[0]->t_payableamount = $total;
                                    $challan_detail[0]->status = '000';
                                    $challan_detail[0]->messege = 'Paid marked successfully';
                                    $challan_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';


                                    return response()->json($challan_detail[0]);

                                    //                                        return response()->json(['status' => 'P', 'result'=>'Voucher is already paid']);
                                } else {

                                    $challan_detail[0]->amountPaid = '';
                                    $challan_detail[0]->PaidDate = '';
                                    $challan_detail[0]->t_payableamount = $total;
                                    $challan_detail[0]->status = '000';
                                    $challan_detail[0]->messege = 'UnPaid Voucher';
                                    $challan_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';

                                    return response()->json($challan_detail[0]);
                                }

                                //
                                //                            $student_detail[0]->status = '000';
                                //                            $student_detail[0]->messege = 'Paid marked successfully';
                                //                            $student_detail[0]->StatusCodeDescription = 'Record Found / Challan ID is valid';
                                //                            return response()->json($student_detail[0]);
                            }
                        }
                    }
                }
            } catch (\Exception $e) {
                //            throw ($e);
                return response()->json(['status' => '002', 'Error' => 'Exception/Error']);
            }
        }
    }
}

<?php

namespace App\Http\Controllers;

use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;

class EmpLeaveController extends Controller
{
    public function index(Request $request)
    {

        $userprofile = $request->session()->get('userinfo');
        //dd($userprofile);
        $emp_id = $userprofile->emp_id;

        //$user_leaves= DB::table('employee_leaves_availed')->select('*')->where(['emp_id'=>$emp_id])->get();
        $user_leaves = DB::table('employee_leaves')
            ->join('hr_leaves', 'employee_leaves.leave_category', '=', 'hr_leaves.leave_id')
            ->select('employee_leaves.*', 'hr_leaves.*')
            ->where(['emp_id' => $emp_id])
            ->orderBy('created_at', 'desc')
            ->get();
        //dd($user_leaves);
        //->orderBy('applied_at', 'desc')

        return view("emp_leave.leave_listing")->with(['user_leaves' => $user_leaves]);
    }

    public function leaveForm(Request $request)
    {

        //printf("Now: %s", Carbon::now('Asia/Karachi'));
        //echo 'tomorrow'. Carbon::now('Asia/Karachi')->addDay();
        //echo 'lastWeek'. Carbon::now('Asia/Karachi')->subWeek();
        // $newDateTime = Carbon::now('Asia/Karachi')->subHours(2);
        // $endTime = Carbon::now('Asia/Karachi')->addHours(5);
        // $endTime->Format('d-m-Y g:ia');
        //$dayStart = Carbon::now('Asia/Karachi')->startofDay()->addHours(9);
        //$dayHalf = Carbon::now('Asia/Karachi')->startofDay()->addHours(11);

        //Thu Oct 20 2022
        //$userprofile = $request->session()->get('userinfo');
        //$emp_id=$userprofile->emp_id;

        /*$empLeaves = DB::table('EMPLOYEE_LEAVES')->select('start_date','end_date')->where('emp_id',$emp_id)->get();
        $dates = [];

        foreach ($empLeaves as $eLeave){

            $period = CarbonPeriod::create($eLeave->start_date, $eLeave->end_date);

            foreach ($period as $date) {
                $dates []= $date->format('Y-m-d');
            }
        }*/

        //$dates = $period->toArray();

        $lastYear = (date('Y-m-d', strtotime(Carbon::now('Asia/Karachi')->endOfYear()->subYear(1))));

        $userprofile = $request->session()->get('userinfo');
        $emp_id = $userprofile->emp_id;
        //dd($userprofile);

        //$emp_leaves_availed = DB::table('leave_approval_ids')->select('*')->where(['apply_by_emp_id'=>$emp_id])->where('proforma_type_id','=',8)->count();


        //Casual Leaves
        $emp_casual_leaves = DB::table('employee_leaves')
            ->select('*')
            ->where(['emp_id' => $emp_id])
            ->where('leave_category', '=', 8)
            ->where('leave_type', '=', 'Normal')
            ->where('status', '=', 'Approved')
            ->where('end_date', '>', $lastYear)
            ->sum('total_days');


        $emp_short_leaves = DB::table('employee_leaves')
            ->select('*')
            ->where(['emp_id' => $emp_id])
            ->where('leave_category', '=', 8)
            ->where('leave_type', '=', 'Short')
            ->where('status', '=', 'Approved')
            ->where('end_date', '>', $lastYear)
            ->sum('total_days');

        $leave_cal_casual = $emp_casual_leaves * 1;
        $leave_cal_short  = $emp_short_leaves * 0.5;
        $availed_casual_leaves = $leave_cal_casual + $leave_cal_short;



        //Earned Leaves
        $emp_earned_leaves = DB::table('employee_leaves')
            ->select('*')
            ->where(['emp_id' => $emp_id])
            ->where('leave_category', '=', 6)
            ->where('status', '=', 'Approved')
            ->where('end_date', '>', $lastYear)
            ->sum('total_days');


        $emp_leaves_balance = DB::table('employee_leaves_entitled')
            ->select('*')
            ->where(['emp_id' => $emp_id])
            ->first();


        //Official Duty Leaves
        $emp_duty_leaves = DB::table('employee_leaves')
            ->select('*')
            ->where(['emp_id' => $emp_id])
            ->where('leave_category', '=', 14)
            ->where('status', '=', 'Approved')
            ->where('end_date', '>', $lastYear)
            ->sum('total_days');


        //Compensatory Leaves
        $emp_compensatory_leaves = DB::table('employee_leaves')
            ->select('*')
            ->where(['emp_id' => $emp_id])
            ->where('leave_category', '=', 17)
            ->where('status', '=', 'Approved')
            ->where('end_date', '>', $lastYear)
            ->sum('total_days');


        if ($emp_leaves_balance == null) {
            $emp_leave_default = 0;
        } else {
            $emp_leave_default = $emp_leaves_balance->casual_leave;
            $emp_earned_leave_default = $emp_leaves_balance->earned_leave;
            $emp_duty_leave_default = $emp_leaves_balance->duty_leave;
            $emp_compensatory_leave_default = $emp_leaves_balance->compensatory_leave;
        }

        /*if($emp_leaves_balance == null){
            $emp_earned_leave_default = 0;
        } else {
            $emp_earned_leave_default = $emp_leaves_balance->earned_leave;
        }*/

        $total_casual_leaves = $emp_leave_default + $availed_casual_leaves;
        //$total_casual_leaves = $emp_leave_default;
        $total_earned_leaves = $emp_earned_leave_default + $emp_earned_leaves;
        $total_duty_leaves = $emp_duty_leave_default + $emp_duty_leaves;
        $total_compensatory_leaves = $emp_compensatory_leave_default + $emp_compensatory_leaves;


        /*$emp_attendance = DB::table('employees_attendance')
                                    ->select('*')
                                    ->where(['emp_id'=>$emp_id, 'attend_date'=>'2017-11-06 00:00:00'])
                                    ->first();*/


        $leaves_category = DB::table('hr_leaves')
            ->select('*')
            ->where('web_status', '=', 'Y')
            ->get();

        $department = DB::table('departments')
            ->select('department_id', 'department_name')
            ->where(['department_id' => $userprofile->department_id])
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
            ->where('end_date', '>', $lastYear)
            ->sum('total_days');

        $emp_pending_casual_leaves = DB::table('employee_leaves')
            ->select('*')
            ->where(['emp_id' => $emp_id])
            ->where(['LEAVE_CATEGORY' => 8])
            ->where(['status' => 'Pending'])
            ->where('end_date', '>', $lastYear)
            ->sum('total_days');

        $emp_pending_duty_leaves = DB::table('employee_leaves')
            ->select('*')
            ->where(['emp_id' => $emp_id])
            ->where(['LEAVE_CATEGORY' => 14])
            ->where(['status' => 'Pending'])
            ->where('end_date', '>', $lastYear)
            ->sum('total_days');


        $emp_pending_compensatory_leaves = DB::table('employee_leaves')
            ->select('*')
            ->where(['emp_id' => $emp_id])
            ->where(['LEAVE_CATEGORY' => 17])
            ->where(['status' => 'Pending'])
            ->where('end_date', '>', $lastYear)
            ->sum('total_days');


        /*return view("emp_leave.leave_form")
            ->with(['leave_category'=>$leaves_category, 'user_profile'=>$userprofile,
                'department'=>$department,
                'emp_leaves_balance'=>$emp_leaves_balance, 'total_casual_leaves'=>$total_casual_leaves,
                'emp_casual_leaves'=>$availed_casual_leaves, 'emp_earned_leaves'=>$emp_earned_leaves,
                'total_earned_leaves'=>$total_earned_leaves, 'alreadyapp_master'=>$alreadyapp_master,
                'alreadyapp_phd'=>$alreadyapp_phd, 'alreadyapp_hajj'=>$alreadyapp_hajj,
                'emp_pending_earned_leaves'=>$emp_pending_earned_leaves, 'emp_pending_casual_leaves'=>$emp_pending_casual_leaves,
                'dates'=>json_encode($dates)]);*/

        return view("emp_leave.leave_form")
            ->with([
                'leave_category' => $leaves_category, 'user_profile' => $userprofile,
                'department' => $department,
                'emp_leaves_balance' => $emp_leaves_balance, 'total_casual_leaves' => $total_casual_leaves,
                'emp_casual_leaves' => $availed_casual_leaves, 'emp_earned_leaves' => $emp_earned_leaves,
                'total_earned_leaves' => $total_earned_leaves, 'alreadyapp_master' => $alreadyapp_master,
                'alreadyapp_phd' => $alreadyapp_phd, 'alreadyapp_hajj' => $alreadyapp_hajj,
                'emp_pending_earned_leaves' => $emp_pending_earned_leaves, 'emp_pending_casual_leaves' => $emp_pending_casual_leaves,
                'userprofile' => $userprofile, 'emp_duty_leaves' => $emp_duty_leaves, 'total_duty_leaves' => $total_duty_leaves,
                'emp_pending_duty_leaves' => $emp_pending_duty_leaves, 'emp_compensatory_leaves' => $emp_compensatory_leaves,
                'total_compensatory_leaves'=>$total_compensatory_leaves, 'emp_pending_compensatory_leaves' =>$emp_pending_compensatory_leaves
            ]);
    }

    public function saveLeave(Request $request)
    {

        $leaveHierarchy = DB::table('leave_hierarchy')->select('*')->where('emp_id', '=', $request->input('user_id'))->get();

        if ( count($leaveHierarchy) == 0) {
            return redirect('/add/leave')->with(['errors' => 'Your leave hierarchy is missing kindly contact HR.']);
        }


        $now = Carbon::now('Asia/Karachi');
        $dayStart = Carbon::now('Asia/Karachi')->startofDay()->addHours(9);
        $dayHalf = Carbon::now('Asia/Karachi')->startofDay()->addHours(11);

        $lastYear = (date('Y-m-d', strtotime(Carbon::now('Asia/Karachi')->endOfYear()->subYear(1))));

        //$server_time = Carbon::parse(Carbon::now())->timezone('Asia/Karachi');
        //$st = $server_time->Format('D M d Y g:ia');

        $userprofile = $request->session()->get('userinfo');

        $startdate = date('Y/m/d', strtotime('-0 days'));
        $prevous = date('Y-m', strtotime("-1 months", strtotime($startdate))) . '-21';
        //$today = Carbon::today()->subDay(2);
        $current = date('Y-m-d', strtotime('-3 days'));
        $selected_date = $request->input('start_date');

        //dd('a',$today,$current);

        if ($selected_date < $current) {
            return redirect('/add/leave')->with(['errors' => 'You have selected wrong date please check and try again']);
        }

        //dd(aa);

        /*$systemDate = Carbon::parse(Carbon::now())->timezone('Asia/Karachi')->subDay(3);

        $servereDate = Carbon::parse(Carbon::now())->timezone('Asia/Karachi')->subDay(3);*/

        /*if($servereDate == )

            dd($pastDate);*/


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

        //To check sandwhich
        //        $previous_date = date('l', strtotime($request->start_date. ' - 1 days') );
        //        $next_date = date('l', strtotime($request->end_date. ' + 1 days') );
        $start_date = date('l', strtotime($request->start_date));
        $end_date = date('l', strtotime($request->end_date));

        //        if( $start_date == 'Friday' && $end_date == 'Monday'){
        //            echo "sandwich";
        //        } else {
        //            echo "normal";
        //        }
        //exit;
        //dd($end_date);

        //        if( $previous_date == "Sunday" ){
        //            $new_start_date = date('Y-m-d', strtotime($request->start_date. ' - 2 days') );
        //        } else {
        //            $new_start_date = $request->start_date;
        //        }


        /*if( $now <= $dayHalf ) {
            $leave_type = 'Normal';
         } else {
             $leave_type = 'Short';
        }*/


        /*if( $request->end_date == null ){
            $endDate = $request->start_date;
        } else if( $next_date == "Saturday" ){
            //$endDate = $request->end_date;
            $endDate = date('Y-m-d', strtotime($request->end_date. ' + 2 days') );
        } else {
            $endDate = $request->end_date;
        }*/

        if ($request->end_date == null) {
            $endDate = $request->start_date;
        } else {
            $endDate = $request->end_date;
        }

        $alreadyapp = DB::select("select * from employee_leaves  where EMP_ID='" . $emp_id . "' and start_date='$request->start_date'");
        //dd($alreadyapp);
        if (count($alreadyapp) >= 1) {
            return redirect('/add/leave')->with(['errors' => 'You have already applied']);
        }

        $emp_hierarchy = DB::table('leave_hierarchy')
            ->select('*')
            ->where('emp_id', '=', $emp_id)
            ->get();

        //dd($emp_hierarchy);

        if ($request->end_date == null) {
            $to = Carbon::createFromFormat('Y-m-d', $request->start_date);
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
            return redirect('/add/leave')->with(['errors' => 'No record found against Employee ID ' . $request->user_id]);
        }
        //CHECK USER ENTRY IN THE TABLE END


        //if casual leave available can't apply earned leave
        /*if( $emp_leaves_balance->casual_leave > 0 && $request->leave_category == 6){
            return redirect('/add/leave')->with(['errors'=>'Earned leave can be applied if and only if your casual leave balance becomes zero.']);
        }*/

        //Check previously applied casual leaves for sufficient balance
        if ($leave_category == 8) {

            $emp_casual_leaves_balance = DB::table('employee_leaves')
                ->select('*')
                ->where(['emp_id' => $emp_id])
                ->where(['LEAVE_CATEGORY' => 8])
                ->sum('total_days');

            $emp_casual_leaves_pending_balance = DB::table('employee_leaves')
                ->select('*')
                ->where(['emp_id' => $emp_id])
                ->where(['LEAVE_CATEGORY' => 8])
                ->where(['status' => 'Pending'])
                ->where('end_date', '>', $lastYear)
                ->sum('total_days');

            //dd($emp_leaves_balance, $emp_leaves_balance->casual_leave, $emp_casual_leaves_balance, $emp_casual_leaves_pending_balance);

            if ($emp_leaves_balance->casual_leave <= 0) {
                return redirect('/add/leave')->with(['errors' => 'You have zero casual leave balance.']);
            }
            //            if ( $emp_leaves_balance->casual_leave <= $emp_casual_leaves_balance ){
            //                return redirect('/add/leave')->with(['errors'=>'You have zero casual leave balance.']);
            //            }

            if ($emp_leaves_balance->casual_leave <= $emp_casual_leaves_pending_balance) {
                return redirect('/add/leave')->with(['errors' => 'You have insufficient Casual leave balance']);
            }

            if ($emp_leaves_balance->casual_leave < $diff_in_days) {
                return redirect('/add/leave')->with(['errors' => 'Kindly check your casual leave balance and apply again.']);
            }

            $alreadyAppliedCasual = DB::select("select * from employee_leaves  where EMP_ID='" . $emp_id . "'  and start_date='" . $request->start_date . "' ");

            if (count($alreadyAppliedCasual) >= 1) {
                return redirect('/add/leave')->with(['errors' => 'You have already applied for leaves in these days']);
            }

            //To check max 7 days Casual leave
            if ($diff_in_days > 7) {
                return redirect('/add/leave')->with(['errors' => 'At once you can not apply leave for more than 7 days.']);
            }
        }


        //Check previously applied earned leaves for sufficient balance
        if ($leave_category == 6) {

            $emp_earned_leaves_balance = DB::table('employee_leaves')
                ->select('*')
                ->where(['emp_id' => $emp_id])
                ->where(['LEAVE_CATEGORY' => 6])
                ->sum('total_days');


            $emp_earned_leaves_pending_balance = DB::table('employee_leaves')
                ->select('*')
                ->where(['emp_id' => $emp_id])
                ->where(['LEAVE_CATEGORY' => 6])
                ->where(['status' => 'Pending'])
                ->where('end_date', '>', $lastYear)
                ->sum('total_days');

            //dd($emp_leaves_balance->earned_leave, $emp_earned_leaves_balance, $request->days);

            //dd($emp_earned_leaves_balance, $emp_earned_leaves_pending_balance);

            if ($emp_leaves_balance->earned_leave <= 0) {
                return redirect('/add/leave')->with(['errors' => 'You have zero Earned leave balance.']);
            }

            /*if ( $emp_leaves_balance->earned_leave <= $emp_earned_leaves_balance ){
                return redirect('/add/leave')->with(['errors'=>'You have zero Earned leave balance.']);
            }*/

            if ( $request->days > $emp_leaves_balance->earned_leave ){
                return redirect('/add/leave')->with(['errors'=>'Please check your leave balance and apply again.']);
            }

            if ($emp_leaves_balance->earned_leave <= $emp_earned_leaves_pending_balance) {
                return redirect('/add/leave')->with(['errors' => 'You have insufficient Earned leave balance']);
            }

            $alreadyAppliedEarned = DB::select("select * from employee_leaves  where EMP_ID='" . $emp_id . "'  and start_date='" . $request->start_date . "' ");

            if (count($alreadyAppliedEarned) >= 1) {
                return redirect('/add/leave')->with(['errors' => 'You have already applied for leaves in these days']);
            }

            //To check max 7 days Earned leave
            //if ($emp_leaves_balance->casual_leave != 0) {
                $earned_to = Carbon::createFromFormat('Y-m-d', $request->start_date);
                $earned_from = Carbon::now('Asia/Karachi');
                $diff_in_days_earned = $earned_to->diffInDays($earned_from) + 1;

                if ($diff_in_days_earned < 7) {
                    return redirect('/add/leave')->with(['errors' => 'Earned leave must be applied 7 days prior to the availing date.']);
                }
            //}
        }



        //Check previously applied Duty leaves for sufficient balance
        if ($leave_category == 14) {

            $emp_duty_leaves_balance = DB::table('employee_leaves')
                ->select('*')
                ->where(['emp_id' => $emp_id])
                ->where(['LEAVE_CATEGORY' => 14])
                ->sum('total_days');


            if ($emp_leaves_balance->duty_leave <= 0) {
                return redirect('/add/leave')->with(['errors' => 'You have zero duty leave balance.']);
            }
            /*if ( $emp_leaves_balance->earned_leave <= $emp_earned_leaves_balance ){
                return redirect('/add/leave')->with(['errors'=>'You have zero earned leave balance.']);
            }*/

            $alreadyAppliedDuty = DB::select("select * from employee_leaves  where EMP_ID='" . $emp_id . "'  and start_date='" . $request->start_date . "' ");

            if (count($alreadyAppliedDuty) >= 1) {
                return redirect('/add/leave')->with(['errors' => 'You have already applied for leaves in these days']);
            }

            $validator = Validator::make($request->all(), [
                'official_doc' => 'required|mimes:jpeg,jpg,docx,doc,png,pdf|max:4000', // Add any other validation rules as needed
            ]);

            if ($validator->fails()) {
                return redirect()->back()->with(['errors' => 'Please add attachment.']);
            }
        }


        //Check previously applied compensatory leaves for sufficient balance
        if ($leave_category == 17) {

            $emp_compensatory_leaves_pending_balance = DB::table('employee_leaves')
                ->select('*')
                ->where(['emp_id' => $emp_id])
                ->where(['LEAVE_CATEGORY' => 17])
                ->where(['status' => 'Pending'])
                ->where('end_date', '>', $lastYear)
                ->sum('total_days');

            $currentDate =  Carbon::now('Asia/Karachi')->format('Y-m-d');

            $checkExpiry = DB::table('compensatory_leave_logs')
                ->select('*')
                ->where('check_expiry_status','=', 'Alive')
                ->whereNull('leave_status')
                ->orderBy('expire_date','ASC')
                ->get();


            if ($emp_leaves_balance->compensatory_leave <= 0) {
                return redirect('/add/leave')->with(['errors' => 'You have zero Compensatory leave balance.']);
            }

            if ($emp_leaves_balance->compensatory_leave <= $emp_compensatory_leaves_pending_balance) {
                return redirect('/add/leave')->with(['errors' => 'You have insufficient Compensatory leave balance']);
            }

            if ($emp_leaves_balance->compensatory_leave < $diff_in_days) {
                return redirect('/add/leave')->with(['errors' => 'Kindly check your Compensatory leave balance and apply again.']);
            }

            $alreadyAppliedCompensatory = DB::select("select * from employee_leaves  where EMP_ID='" . $emp_id . "'  and start_date='" . $request->start_date . "' ");

            if (count($alreadyAppliedCompensatory) >= 1) {
                return redirect('/add/leave')->with(['errors' => 'You have already applied for leaves in these days']);
            }

            foreach ($checkExpiry as $row){
                $compensatoryToDate = Carbon::createFromFormat('Y-m-d', $row->expire_date);
                $compensatoryDiffInDays = $compensatoryToDate->diffInDays($currentDate) + 1;

                if($compensatoryDiffInDays > 0){
                    DB::table('compensatory_leave_logs')
                        ->where('expire_date','=', $row->expire_date)
                        ->where('check_expiry_status','=', 'Alive')
                        ->whereNull('leave_status')
                        ->orderBy('expire_date','ASC')
                        ->update(['leave_status'=>'Pending']);
                }

            }


        }


        /*//To check max 7 days Casual leave
        if( $diff_in_days > 7 && $leave_category == 8 ){
            return redirect('/add/leave')->with(['errors'=>'At once you can not apply leave for more than 7 days.']);
        }*/

        /*//To check max 7 days Earned leave
        $earned_to = Carbon::createFromFormat('Y-m-d', $request->start_date);
        $earned_from = Carbon::now('Asia/Karachi');
        $diff_in_days_earned = $earned_to->diffInDays($earned_from) + 1;

        if($diff_in_days_earned < 7  && $leave_category == 6 ){
            return redirect('/add/leave')->with(['errors'=>'Earned leave must be applied 7 days prior to the availing date if your casual leave balance exists.']);
        }*/

        //Study Leave Master's (With Pay)
        $master_to = Carbon::createFromFormat('Y-m-d', $request->end_date);
        $master_from = Carbon::now('Asia/Karachi');
        $diff_in_days_master = $master_to->diffInDays($master_from) + 1;

        if ($leave_category == 11 && $diff_in_days_master <= 730) {
            $alreadyapp_master = DB::select("select * from employee_leaves  where emp_id='" . $emp_id . "' and leave_category='11' ");
            if (count($alreadyapp_master) > 1) {
                return redirect('/add/leave')->with(['errors' => 'You can avail Study Leave Master once in an entire service.']);
            }
        }

        //Study Leave PHD (With Pay)
        $phd_to = Carbon::createFromFormat('Y-m-d', $request->end_date);
        $phd_from = Carbon::now('Asia/Karachi');
        $diff_in_days_phd = $phd_to->diffInDays($phd_from) + 1;

        if ($leave_category == 12 && $diff_in_days_phd <= 1460) {
            $alreadyapp_phd = DB::select("select * from employee_leaves  where emp_id='" . $emp_id . "' and leave_category='12' ");
            if (count($alreadyapp_phd) > 1) {
                return redirect('/add/leave')->with(['errors' => 'You can avail Study Leave PHD once in an entire service.']);
            }
        }

        //Maternity Leave
        $maternity_to = Carbon::createFromFormat('Y-m-d', $request->end_date);
        $maternity_from = Carbon::now('Asia/Karachi');
        $diff_in_days_maternity = $maternity_to->diffInDays($maternity_from) + 1;


        //dd($leave_category, $maternity_to, $maternity_from, $diff_in_days_maternity);
        if ($leave_category == 2) {
            //dd('Leave category is 2', $diff_in_days_maternity); // This will show you the value of $diff_in_days_maternity
            if ($diff_in_days_maternity <> 60) {
                //dd('w'); // This should only trigger if $diff_in_days_maternity <= 60
                $alreadyapp_maternity = DB::select("select * from employee_leaves where emp_id='" . $emp_id . "' and leave_category='2' ");
                if (count($alreadyapp_maternity) > 2) {
                    return redirect('/add/leave')->with(['errors' => 'You can avail Maternity Leave twice in an entire service.']);
                } else {
                    return redirect('/add/leave')->with(['errors' => 'You are not allowed more than 60 days Maternity Leave.']);
                }
            }
        }

        /*if ($leave_category == 2 && $diff_in_days_maternity <= 60) {
            dd('w');
            $alreadyapp_maternity = DB::select("select * from employee_leaves  where emp_id='" . $emp_id . "' and leave_category='2' ");
            if (count($alreadyapp_maternity) > 2) {
                return redirect('/add/leave')->with(['errors' => 'You can avail Maternity Leave twice in an entire service.']);
            }
        }*/


        //Check previously applied Vacation leaves for sufficient balance
        if ($leave_category == 16) {

            //Vacation Days Count
            $sv_to = Carbon::createFromFormat('Y-m-d', $request->start_date);
            $sv_from = Carbon::createFromFormat('Y-m-d', $request->end_date);
            $diff_in_days_sv = $sv_to->diffInDays($sv_from) + 1;

            if ($emp_leaves_balance->vacation == 'Yes' && $diff_in_days_sv <= $emp_leaves_balance->vacation_days) {

                $update['VACATION'] = 'No';
                $update['VACATION_DAYS'] = 0;

                DB::table('employee_leaves_entitled')->where('emp_id', $emp_id)->update($update);
            } else {
                return redirect('/add/leave')->with(['errors' => 'You are not allowed to avail Vacations.']);
            }

            //dd('Vacation',$diff_in_days_sv,$emp_leaves_balance);
            //$emp_leaves_balance->casual_leave
        }

        //dd('a');
        //$post['id'] = EMPLOYEES_AVAILED_LINE_SEQ.nextval;
        $post['leave_type'] = $request->leave_type;
        $post['leave_category'] = $request->leave_category;
        $post['emp_id'] = $request->user_id;
        $post['total_days'] = $nfd;
        $post['start_date'] = $from;
        $post['end_date'] = $to;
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
        $post['DEPARTMENT_ID'] = $userprofile->department_id;
        $level = 'P';
        $mytime = \Carbon\Carbon::now();
        $random_number = '';
        if (isset($request->official_doc)) {
            // foreach ($input['file'] as $file){
            $file = $request->official_doc;
            $file_extension = $file->extension();
            $filename = str_replace(' ', '_', $random_number . rand(1, 999) . '-' . $post['emp_id'] . '.' . $file_extension);
            $destinationPath = public_path('/official_duty_document');
            //dd($destinationPath);
            $file->move($destinationPath, $filename);
            // $files[] = $filename;
            // }


        } else {
            $filename = '';
            $file_extension = '';
        }

        $applied_at = date('Y-m-d', strtotime($post['created_at']));

        /*$addLeave = DB::insert("insert into employee_leaves (id,leave_type,leave_category,emp_id,total_days,
                             start_date,end_date,reason,status,created_at,SANDWICH_STATUS,HOD_LV_STATUS,HOD_APPROVAL_DATE,
                             HOD_REMARKS,DEAN_LV_STATUS,DEAN_APPROVAL_DATE,DEAN_REMARKS,REGISTRAR_LV_STATUS,REGISTRAR_APPROVAL_DATE,
                             REGISTRAR_REMARKS,HR_LV_STATUS,HR_APPROVAL_DATE,HR_REMARKS,DEPARTMENT_ID,LEVEL1,LEVEL2,LEVEL3,LEVEL4,LEVEL5,
                             LEVEL6,LEVEL7,LEVEL8,LEVEL9,LEVEL10)
                      values (EMPLOYEES_AVAILED_LINE_SEQ.nextval, '". $request->leave_type ."', '". $request->leave_category ."',
                       '". $request->user_id ."', '". $nfd ."', '". $request->start_date ."', '". $request->end_date ."', '". $request->reason ."',
                        'Pending', '". $post['created_at'] ."', '', 'P', '', '', 'P', '', '', 'P', '', '', 'P', '', '', '". $userprofile->department_id ."', '".$level."',
                        '".$level."', '".$level."', '".$level."', '".$level."', '".$level."', '".$level."', '".$level."', '".$level."', '".$level."')");*/


        $addLeave = DB::insert("insert into employee_leaves (id,leave_type,leave_category,emp_id,total_days,
                             start_date,end_date,reason,status,created_at,SANDWICH_STATUS,HOD_LV_STATUS,HOD_APPROVAL_DATE,
                             HOD_REMARKS,DEAN_LV_STATUS,DEAN_APPROVAL_DATE,DEAN_REMARKS,REGISTRAR_LV_STATUS,REGISTRAR_APPROVAL_DATE,

                             REGISTRAR_REMARKS,HR_LV_STATUS,HR_APPROVAL_DATE,HR_REMARKS,DEPARTMENT_ID,OD_FILES, APPLIED_AT)
                      values (EMPLOYEES_AVAILED_LINE_SEQ.nextval, '" . $request->leave_type . "', '" . $request->leave_category . "',
                       '" . $request->user_id . "', '" . $nfd . "', '" . $request->start_date . "', '" . $request->end_date . "', '" . $leave_reason . "',
                        'Pending', '" . $post['created_at'] . "', '', 'P', '', '', 'P', '', '', 'P', '', '', 'P', '', '', '" . $userprofile->department_id . "', '" . $filename . "', '" . $applied_at . "' )");



        //Insert Pending Status according to employee hierarchy level
        $lastInsertId = DB::table('employee_leaves')
            ->select('id')
            ->where('emp_id', $request->user_id)
            ->orderBy('created_at', 'desc')
            ->first();

        //dd($lastInsertId);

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

        return redirect('/leave/listing')->with('status', 'Leave request submitted successfully');
    }

    public function deanFacultyList(Request $request)
    {

        $userprofile = $request->session()->get('userinfo');
        //dd($userprofile);
        $emp_id = $userprofile->emp_id;


        $listing = DB::select("select
e.emp_id, e.emp_name, d.designation, dept.department_name, f.faculty, ele.casual_leave, ele.earned_leave
from
employees e,
faculties f,
emp_designation d,
departments dept,
employee_leaves_entitled ele
where
e.faculty_id = " . $userprofile->faculty_id . "
and e.faculty_id = f.faculty_id
and e.designation_id = d.designation_id
and e.department_id = dept.department_id
and e.emp_id = ele.emp_id
and e.department_id is not null
and e.emp_status = 'Active'
order by e.department_id");

        return view("emp_leave.dean_faculty_list")->with(['listing' => $listing]);
    }
}

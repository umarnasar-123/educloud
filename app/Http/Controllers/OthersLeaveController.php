<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;

class OthersLeaveController extends Controller
{
    public function index(Request $request)
    {
        $submitForm = $request->input('submitForm');
        $userprofile = $request->session()->get('userinfo');

        $employee = Employee::where('emp_id', $request->emp_id)->with('department', 'designation', 'project', 'faculty')->first();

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
            $father_name = '';
        }

        
        $eemp = DB::table('employees as e')->select('e.emp_id','e.emp_name','a.designation','d.department_name')
        ->leftJoin('emp_designation as a', 'a.designation_id', '=', 'e.designation_id') // Join with projects table
        ->leftJoin('departments as d', 'd.department_id', '=', 'e.department_id') // Join with projects table
        ->where('e.emp_status', 'Active')
        ->orderBy('e.emp_name','ASC')
        ->get();

        $emp_id = $userprofile->emp_id;
        $projects_list = DB::select("select project_id from projects where project_id in (select project_id from table(populate_projects('$emp_id')))
                                    order by project_id");
        $project_array = [];
        foreach ($projects_list as $row) {
            $project_array[] =  $row->project_id;
        }

        $emp = DB::table('employees as e')
            ->join('projects as p', 'p.project_id', '=', 'e.project_id')
            ->select('e.emp_id', 'e.emp_name', 'p.project_short_name', 'e.project_id')
            ->where('e.emp_status', '=', 'Active')
            ->whereIn('e.project_id', $project_array)
            ->get();

        $lastYear = (date('Y-m-d', strtotime(Carbon::now('Asia/Karachi')->endOfYear()->subYear(1))));

        if (isset($submitForm)) {

            $emp_id = $request->input('emp_id');
            $getSearchedUser = DB::table('employees')->select('*')->where('emp_id', '=', $emp_id)->first();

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

            $emp_earned_leaves = DB::table('employee_leaves')
                ->select('*')
                ->where(['emp_id' => $emp_id])
                ->where('leave_category', '=', 6)
                ->where('status', '=', 'Approved')
                ->where('end_date', '>', $lastYear)
                ->sum('total_days');

            $emp_duty_leaves = DB::table('employee_leaves')
                ->select('*')
                ->where(['emp_id' => $emp_id])
                ->where('leave_category', '=', 14)
                ->where('status', '=', 'Approved')
                ->where('end_date', '>', $lastYear)
                ->sum('total_days');

            $emp_leaves_balance = DB::table('employee_leaves_entitled')
                ->select('*')
                ->where(['emp_id' => $emp_id])
                ->first();

            if ($emp_leaves_balance == null) {
                $emp_leave_default = 0;
                $emp_earned_leave_default = 0;
                $emp_duty_leave_default = 0;
            } else {
                $emp_leave_default = $emp_leaves_balance->casual_leave;
                $emp_earned_leave_default = $emp_leaves_balance->earned_leave;
                $emp_duty_leave_default = $emp_leaves_balance->duty_leave;

                /*if($userprofile->designation == 'Lecturer' || $userprofile->designation == 'Junior Lecturer' || $userprofile->designation == 'Senior Lecturer'  || $userprofile->designation == 'Professor' || $userprofile->designation == 'Associate Professor' || $userprofile->designation == 'Assistant Professor'){
                    $emp_duty_leave_default = $emp_leaves_balance->duty_leave;
                } else {
                    $emp_duty_leave_default = 0;
                }*/
            }

            /*if($emp_leaves_balance == null){
                $emp_earned_leave_default = 0;
            } else {
                $emp_earned_leave_default = $emp_leaves_balance->earned_leave;
            }*/

            $total_casual_leaves = $emp_leave_default + $availed_casual_leaves;
            $total_earned_leaves = $emp_earned_leave_default + $emp_earned_leaves;
            $total_duty_leaves = $emp_duty_leave_default + $emp_duty_leaves;

            $leaves_category = DB::table('hr_leaves')
                ->select('*')
                ->where('web_status', '=', 'Y')
                ->get();

            $alreadyapp_hajj = DB::table('employee_leaves')
                ->select('*')
                ->where('emp_id', '=', $emp_id)
                ->where('leave_category', '=', 3)
                ->count();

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

            $department = DB::table('departments')
                ->select('department_id', 'department_name')
                ->where(['department_id' => $getSearchedUser->department_id])
                ->first();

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

            return view('others_leaves.others_leaves_form')
                ->with([
                    'leave_category' => $leaves_category,
                    'alreadyapp_master' => $alreadyapp_master,
                    'alreadyapp_phd' => $alreadyapp_phd,
                    'alreadyapp_hajj' => $alreadyapp_hajj,
                    'user_profile' => $userprofile,
                    'department' => $department,
                    'emp_leaves_balance' => $emp_leaves_balance,
                    'total_casual_leaves' => $total_casual_leaves,
                    'emp_casual_leaves' => $availed_casual_leaves,
                    'emp_earned_leaves' => $emp_earned_leaves,
                    'total_earned_leaves' => $total_earned_leaves,
                    'emp_pending_earned_leaves' => $emp_pending_earned_leaves,
                    'emp_pending_casual_leaves' => $emp_pending_casual_leaves,
                    'getSearchedUser' => $getSearchedUser,
                    'emp' => $emp,
                    'eemp' => $eemp,
                    'emp_duty_leaves' => $emp_duty_leaves,
                    'emp_pending_duty_leaves' => $emp_pending_duty_leaves,
                    'total_duty_leaves' => $total_duty_leaves,
                    'employee' => $employee,
                    'e_status' => $e_status
                ]);
        } else {

            $getSearchedUser = $request->session()->get('userinfo');
            $emp_id = $getSearchedUser->emp_id;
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

            $emp_earned_leaves = DB::table('employee_leaves')
                ->select('*')
                ->where(['emp_id' => $emp_id])
                ->where('leave_category', '=', 6)
                ->where('status', '=', 'Approved')
                ->where('end_date', '>', $lastYear)
                ->sum('total_days');

            $emp_duty_leaves = DB::table('employee_leaves')
                ->select('*')
                ->where(['emp_id' => $emp_id])
                ->where('leave_category', '=', 14)
                ->where('status', '=', 'Approved')
                ->where('end_date', '>', $lastYear)
                ->sum('total_days');

            $emp_leaves_balance = DB::table('employee_leaves_entitled')
                ->select('*')
                ->where(['emp_id' => $emp_id])
                ->first();

            if ($emp_leaves_balance == null) {
                $emp_leave_default = 0;
                $emp_earned_leave_default = 0;
                $emp_duty_leave_default = 0;
            } else {
                $emp_leave_default = $emp_leaves_balance->casual_leave;
                $emp_earned_leave_default = $emp_leaves_balance->earned_leave;
                $emp_duty_leave_default = $emp_leaves_balance->duty_leave;
            }

            /*if($emp_leaves_balance == null){
                $emp_earned_leave_default = 0;
            } else {
                $emp_earned_leave_default = $emp_leaves_balance->earned_leave;
            }*/

            $total_casual_leaves = $emp_leave_default + $availed_casual_leaves;
            $total_earned_leaves = $emp_earned_leave_default + $emp_earned_leaves;
            $total_duty_leaves = $emp_duty_leave_default + $emp_duty_leaves;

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

            $emp_pending_duty_leaves = DB::table('employee_leaves')
                ->select('*')
                ->where(['emp_id' => $emp_id])
                ->where(['LEAVE_CATEGORY' => 14])
                ->where(['status' => 'Pending'])
                ->sum('total_days');

            $department = DB::table('departments')
                ->select('department_id', 'department_name')
                ->where(['department_id' => 109])
                ->first();

            $leaves_category = DB::table('hr_leaves')
                ->select('*')
                ->where('web_status', '=', 'Y')
                ->get();

            $alreadyapp_hajj = DB::table('employee_leaves')
                ->select('*')
                ->where('emp_id', '=', $emp_id)
                ->where('leave_category', '=', 3)
                ->count();

            $alreadyapp_phd = DB::table('employee_leaves')
                ->select('*')
                ->where('emp_id', '=', $emp_id)
                ->where('leave_category', '=', 12)
                ->count();

            $alreadyapp_master = DB::table('employee_leaves')
                ->select('*')
                ->where('emp_id', '=', $emp_id)
                ->where('leave_category', '=', 11)
                ->count();

            return view('others_leaves.others_leaves_form')
                ->with([
                    'leave_category' => $leaves_category,
                    'user_profile' => $userprofile,
                    'department' => $department,
                    'emp_casual_leaves' => $availed_casual_leaves,
                    'emp_earned_leaves' => $emp_earned_leaves,
                    'emp_leaves_balance' => $emp_leaves_balance,
                    'total_casual_leaves' => $total_casual_leaves,
                    'total_earned_leaves' => $total_earned_leaves,
                    'alreadyapp_hajj' => $alreadyapp_hajj,
                    'alreadyapp_phd' => $alreadyapp_phd,
                    'alreadyapp_master' => $alreadyapp_master,
                    'emp_pending_earned_leaves' => $emp_pending_earned_leaves,
                    'emp_pending_casual_leaves' => $emp_pending_casual_leaves,
                    'getSearchedUser' => $getSearchedUser,
                    'emp' => $emp,
                    'eemp' => $eemp,
                    'emp_duty_leaves' => $emp_duty_leaves,
                    'emp_pending_duty_leaves' => $emp_pending_duty_leaves,
                    'total_duty_leaves' => $total_duty_leaves,
                    'employee' => $employee
                ]);
        }
    }

    public function saveOthersLeave(Request $request)
    {
        $now = Carbon::now('Asia/Karachi');
        $dayStart = Carbon::now('Asia/Karachi')->startofDay()->addHours(9);
        $dayHalf = Carbon::now('Asia/Karachi')->startofDay()->addHours(11);

        $userprofile = $request->session()->get('userinfo');
        $applyed_by = $userprofile->emp_id;


        $startdate = date('Y/m/d', strtotime('-0 days'));
        $prevous = date('Y-m', strtotime("-1 months", strtotime($startdate))) . '-21';
        if (date('d') > 20) {
            $prevous = date('Y-m', strtotime("-0 months", strtotime($startdate))) . '-21';
        }
        $current = date('Y/m/d');

        $leave_type = $request->leave_type;
        $leave_category = $request->leave_category;
        $emp_id = $request->user_id;
        $leave_reason = str_replace(array("'", "\"", "&quot;"), "", htmlspecialchars($request->reason));


        $leaveHierarchy = DB::table('leave_hierarchy')->select('*')->where('emp_id', '=', $emp_id)->get();

        if (count($leaveHierarchy) == 0) {
            return redirect('/others/leaves')->with(['errors' => 'Your leave hierarchy is missing kindly contact HR.']);
        }

        $emp_leaves_balance = DB::table('employee_leaves_entitled')
            ->select('*')
            ->where(['emp_id' => $emp_id])
            ->first();

        $alreadyapp = DB::select("select * from employee_leaves  where EMP_ID='" . $emp_id . "' and start_date='$request->start_date'");

        if (count($alreadyapp) >= 1) {
            return redirect('/others/leaves')->with(['errors' => 'You have already applied']);
        }

        $emp_hierarchy = DB::table('leave_hierarchy')
            ->select('*')
            ->where('emp_id', '=', $emp_id)
            ->get();

        //dd($emp_hierarchy);

        /*$to = Carbon::createFromFormat('Y-m-d', $request->end_date);
        $from = Carbon::createFromFormat('Y-m-d', $request->start_date);
        $diff_in_days = $to->diffInDays($from) + 1;*/

        if ($request->days == null) {
            $nfd = 0.5;
        } else {
            $to = Carbon::createFromFormat('Y-m-d', $request->end_date);
            $from = Carbon::createFromFormat('Y-m-d', $request->start_date);
            $diff_in_days = $to->diffInDays($from) + 1;

            $nfd = $diff_in_days;
        }

        //To check casual leaves
        $emp_leaves_balance = DB::table('employee_leaves_entitled')
            ->select('*')
            ->where(['emp_id' => $request->user_id])->first();

        //CHECK USER ENTRY IN THE TABLE
        if ($emp_leaves_balance == null) {
            return redirect('/others/leaves')->with(['errors' => 'No record found against Employee ID ' . $request->user_id]);
        }
        //CHECK USER ENTRY IN THE TABLE END


        //if casual leave available can't apply earned leave
        /*if( $emp_leaves_balance->casual_leave > 0 && $request->leave_category == 6){
            return redirect('/add/leave')->with(['errors'=>'Earned leave can be applied if and only if your casual leave balance becomes zero.']);
        }*/

        //Check previously applied casual leaves for sufficient balance
        if ($leave_category == 8 && $leave_type == 'Normal') {

            $emp_casual_leaves_balance = DB::table('employee_leaves')
                ->select('*')
                ->where(['emp_id' => $emp_id])
                ->where(['LEAVE_CATEGORY' => 8])
                ->where(['status' => 'Pending'])
                ->sum('total_days');

            //if ( $emp_leaves_balance->casual_leave == $emp_casual_leaves_balance ){
            if ($emp_leaves_balance->casual_leave <= 0) {
                return redirect('/others/leaves')->with(['errors' => 'You have zero casual leave balance.']);
            }

            if ($emp_leaves_balance->casual_leave < $diff_in_days) {
                return redirect('/others/leaves')->with(['errors' => 'Kindly check your casual leave balance and apply again.']);
            }

            $alreadyAppliedCasual = DB::select("select * from employee_leaves  where EMP_ID='" . $emp_id . "'  and start_date='" . $request->start_date . "' ");

            if (count($alreadyAppliedCasual) >= 1) {
                return redirect('/others/leaves')->with(['errors' => 'You have already applied for leaves in these days']);
            }

            //To check max 7 days Casual leave
            if ($diff_in_days > 7) {
                return redirect('/others/leaves')->with(['errors' => 'At once you can not apply leave for more than 7 days.']);
            }
        }

        if ($leave_category == 8 && $leave_type == 'Short') {

            $emp_casual_leaves_balance = DB::table('employee_leaves')
                ->select('*')
                ->where(['emp_id' => $emp_id])
                ->where(['LEAVE_CATEGORY' => 8])
                ->sum('total_days');

            //if ( $emp_leaves_balance->casual_leave == $emp_casual_leaves_balance ){
            if ($emp_leaves_balance->casual_leave <= 0) {
                return redirect('/others/leaves')->with(['errors' => 'You have zero casual leave balance.']);
            }

            if ($emp_leaves_balance->casual_leave < $nfd) {
                return redirect('/others/leaves')->with(['errors' => 'Kindly check your casual leave balance and apply again.']);
            }

            $alreadyAppliedCasual = DB::select("select * from employee_leaves  where EMP_ID='" . $emp_id . "'  and start_date='" . $request->start_date . "' ");

            if (count($alreadyAppliedCasual) >= 1) {
                return redirect('/others/leaves')->with(['errors' => 'You have already applied for leaves in these days']);
            }

            //To check max 7 days Casual leave
            if ($nfd > 7) {
                return redirect('/others/leaves')->with(['errors' => 'At once you can not apply leave for more than 7 days.']);
            }
        }


        //Check previously applied earned leaves for sufficient balance
        if ($leave_category == 6) {

            $emp_earned_leaves_balance = DB::table('employee_leaves')
                ->select('*')
                ->where(['emp_id' => $emp_id])
                ->where(['LEAVE_CATEGORY' => 6])
                ->sum('total_days');

            //if ( $emp_leaves_balance->earned_leave <= $emp_earned_leaves_balance ){
            if ($emp_leaves_balance->earned_leave <= 0) {
                return redirect('/others/leaves')->with(['errors' => 'You have zero earned leave balance.']);
            }

            $alreadyAppliedEarned = DB::select("select * from employee_leaves  where EMP_ID='" . $emp_id . "'  and start_date='" . $request->start_date . "' ");

            if (count($alreadyAppliedEarned) >= 1) {
                return redirect('/others/leaves')->with(['errors' => 'You have already applied for leaves in these days']);
            }

            //To check max 7 days Earned leave
            $earned_to = Carbon::createFromFormat('Y-m-d', $request->start_date);
            $earned_from = Carbon::now('Asia/Karachi');
            $diff_in_days_earned = $earned_to->diffInDays($earned_from) + 1;

            /*if( $diff_in_days_earned < 7 ){
                return redirect('/others/leaves')->with(['errors'=>'Earned leave must be applied 7 days prior to the availing date if your casual leave balance exists.']);
            }*/
        }


        //Check previously applied Duty leaves for sufficient balance
        if ($leave_category == 14) {

            $emp_duty_leaves_balance = DB::table('employee_leaves')
                ->select('*')
                ->where(['emp_id' => $emp_id])
                ->where(['LEAVE_CATEGORY' => 14])
                ->sum('total_days');


            if ($emp_leaves_balance->duty_leave <= 0) {
                return redirect('/others/leaves')->with(['errors' => 'You have zero duty leave balance.']);
            }
            /*if ( $emp_leaves_balance->earned_leave <= $emp_earned_leaves_balance ){
                return redirect('/add/leave')->with(['errors'=>'You have zero earned leave balance.']);
            }*/

            $alreadyAppliedDuty = DB::select("select * from employee_leaves  where EMP_ID='" . $emp_id . "'  and start_date='" . $request->start_date . "' ");

            if (count($alreadyAppliedDuty) >= 1) {
                return redirect('/others/leaves')->with(['errors' => 'You have already applied for leaves in these days']);
            }
        }





        //Study Leave Master's (With Pay)
        $master_to = Carbon::createFromFormat('Y-m-d', $request->start_date);
        $master_from = Carbon::now('Asia/Karachi');
        $diff_in_days_master = $master_to->diffInDays($master_from) + 1;

        if ($leave_category == 11 && $diff_in_days_master <= 730) {
            $alreadyapp_master = DB::select("select * from employee_leaves  where emp_id='" . $emp_id . "' and leave_category='11' ");
            if (count($alreadyapp_master) > 1) {
                return redirect('/others/leaves')->with(['errors' => 'You can avail Study Leave Master once in an entire service.']);
            }
        }

        //Study Leave PHD (With Pay)
        $phd_to = Carbon::createFromFormat('Y-m-d', $request->start_date);
        $phd_from = Carbon::now('Asia/Karachi');
        $diff_in_days_phd = $phd_to->diffInDays($phd_from) + 1;

        if ($leave_category == 12 && $diff_in_days_phd <= 1460) {
            $alreadyapp_phd = DB::select("select * from employee_leaves  where emp_id='" . $emp_id . "' and leave_category='12' ");
            if (count($alreadyapp_phd) > 1) {
                return redirect('/others/leaves')->with(['errors' => 'You can avail Study Leave PHD once in an entire service.']);
            }
        }

        //dd('a');
        //$post['id'] = EMPLOYEES_AVAILED_LINE_SEQ.nextval;
        $post['leave_type'] = $request->leave_type;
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
        $post['DEPARTMENT_ID'] = $userprofile->department_id;
        $level = 'P';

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
                             REGISTRAR_REMARKS,HR_LV_STATUS,HR_APPROVAL_DATE,HR_REMARKS,DEPARTMENT_ID, APPLIED_AT, CREATED_BY)
                      values (EMPLOYEES_AVAILED_LINE_SEQ.nextval, '" . $request->leave_type . "', '" . $request->leave_category . "',
                       '" . $request->user_id . "', '" . $nfd . "', '" . $request->start_date . "', '" . $request->end_date . "', '" . $leave_reason . "',
                        'Pending', '" . $post['created_at'] . "', '', 'P', '', '', 'P', '', '', 'P', '', '', 'P', '', '', '" . $userprofile->department_id . "', '" . $applied_at . "', '" . $applyed_by . "')");

        //Insert Pending Status according to employee hierarchy level
        /*$lastInsertId = DB::table('employee_leaves')->select('*')->orderBy('id', 'DESC')->first();*/

        $lastInsertId = DB::table('employee_leaves')
            ->select('id')
            ->where('emp_id', $request->user_id)
            ->orderBy('created_at', 'desc')
            ->first();

        $emp_hierarchy_level = DB::table('leave_hierarchy')
            ->select('*')
            ->where('emp_id', '=', $request->user_id)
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

        return redirect('/others/leaves')->with('status', 'Leave request submitted successfully');
    }
}

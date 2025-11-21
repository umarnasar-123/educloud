<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeaveManagementController extends Controller
{
   public function earnedLeave(){

       //$all_emp=DB::select("select * from employees where emp_status='Active' and emp_id=1005306");
      // dd($all_emp->emp_id);
       $all_emp= DB::table('employees')->select('*')
           ->where('emp_status','=','Active')
           ->get();

       $dayNow = Carbon::now('Asia/Karachi');
       $nDay = $dayNow->format('Y-m-d');
       $firstDayOfYear = $dayNow->startOfYear();

       $dayNowF = Carbon::now('Asia/Karachi');
       $fDay = $dayNowF->startOfMonth()->addDays(14)->format('Y-m-d');

       //$toDate = Carbon::parse("2023-01-01");
       //$fromDate = Carbon::parse("2023-04-01");

       //$days = $toDate->diffInDays($fromDate);
       $months = $firstDayOfYear->diffInMonths($nDay);
       //$years = $toDate->diffInYears($fromDate);

       $leavesStatus = '';

       foreach ($all_emp as $key => $val){
           $emp_id=$val->emp_id;

       $get_leave= DB::table('employee_leaves_entitled_bk_testing')
           ->select('*')
           ->where('emp_id','=',$emp_id)
           ->first();

       if($val->category == "Non Teaching")
       {
           if( $fDay >  $val->appointment_date) {
               //$leavesStatus = $diff_in_days*2;
               $leavesStatus=$get_leave->earned_leave+2;
           }
       }
       elseif ( $val->category == "Teaching" )
       {
           echo "<pre>";
var_dump($emp_id, $get_leave->vacation, $fDay, $val->appointment_date);
           if( $fDay >  $val->appointment_date) {

               if ($get_leave->vacation == 'No') {
                   $leavesStatus=$get_leave->earned_leave+2;
               } elseif($get_leave->vacation == 'Yes' || $get_leave->vacation == null) {
                   if ($months <= 10) {
                       //$leavesStatus = $diff_in_days;
                       $leavesStatus=$get_leave->earned_leave+1;
                   }

               }
           }
       }

       $leaveEntitled['EARNED_LEAVE'] = $leavesStatus;
       //dd($leaveEntitled, $emp_id);

           DB::table('employee_leaves_entitled_bk_testing')->where('emp_id','=', $emp_id)
               ->update($leaveEntitled);

       /*DB::table('employee_leaves_entitled')->where('emp_id','=',$all_emp->emp_id)
           ->update($leaveEntitled);*/
       }
   }
}

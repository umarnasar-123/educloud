<?php

namespace App\Console;

use Carbon\Carbon;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();

        $schedule->call(function () {
            /* Earned Leave Automation */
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

            $emp_id = '';
            $leavesStatus = '';

            foreach ($all_emp as $key => $val){
                $emp_id = $val->emp_id;

                $get_leave= DB::table('employee_leaves_entitled')
                    ->select('*')
                    ->where('emp_id','=',$emp_id)
                    ->first();

                if (!empty($get_leave)) {

                    if ($val->category == "Non Teaching") {
                        if ($fDay > $val->appointment_date) {
                            //$leavesStatus = $diff_in_days*2;
                            $leavesStatus = $get_leave->earned_leave + 2;
                        }
                    } elseif ($val->category == "Teaching") {
                        if ($fDay > $val->appointment_date) {
                            if ($get_leave->vacation == 'Yes') {
                                if ($months <= 10) {
                                    //$leavesStatus = $diff_in_days;
                                    $leavesStatus = $get_leave->earned_leave + 1;
                                }
                            } else {
                                $leavesStatus = $get_leave->earned_leave + 2;
                            }
                        }
                    }

                }

                $leaveEntitled['EARNED_LEAVE'] = $leavesStatus;
                //dd($leaveEntitled);

                DB::table('employee_leaves_entitled')->where('emp_id','=',$emp_id)
                    ->update($leaveEntitled);

                /*DB::table('employee_leaves_entitled')->where('emp_id','=',$all_emp->emp_id)
                    ->update($leaveEntitled);*/
            }

            DB::statement("update employee_leaves_entitled set earned_leave='180' where earned_leave > 180");
            /* Earned Leave Automation */
        })->everyMinute();

    }

    protected function nicExpiry(Schedule $schedule){
        $schedule->call(function () {

            $query = DB::select("SELECT e.emp_id, e.emp_name, e.nic_expiry_date, e.emp_status, p.project
                    FROM employees e
                    JOIN projects p ON p.project_id = e.project_id
                    WHERE e.emp_status = 'Active'
                    AND nic_expiry_date <= to_date(sysdate)");

        })->everyMinute();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}

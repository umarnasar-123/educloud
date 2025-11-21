<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HrAllDepartmentController extends Controller
{
    public function hrAllDeptList()
    {
        $hr_all_dept_list = DB::select("    select dept.department_name,dept.department_short_name,dept.enable_flag,dept.department_id,count(1) as emp_count
       from employees emp,departments dept
       where emp.emp_status='Active' and emp.department_id =dept.department_id
       and emp.department_id =dept.department_id and dept.enable_flag='Y'
       group by department_name,dept.enable_flag,dept.department_short_name,dept.department_id ");
        //$hr_all_dept_list=DB::select("select department_name,department_short_name,enable_flag,created_date from departments where enable_flag='Y' order by department_name");
        //dd($hr_all_dept_list);
        return view('hr_all_dept_list.hr_all_dept_list')->with(['hr_all_dept_list' => $hr_all_dept_list]);
    }


    public function allEmp(Request $request)
    {
        $input = $request->all();
        //dd($input['id']);
        $dept_emp = DB::select(" select emp.emp_id,emp.emp_name,emp.initial_joining_date,emp.gross_salary
        from employees emp
        where emp.department_id ='" . base64_decode($input['id']) . "'
        and emp.emp_status='Active'
        order by emp.gross_salary Desc");
        //dd($dept_emp);
        return view('hr_all_dept_list.hr_dept_wise_emp')->with(['dept_emp' => $dept_emp]);
    }

    public function allEmpLeaves(Request $request)
    {
        $emp_id = $request->route('id');

        /*$getEmpLeavesCasual = DB::table('employee_leaves_entitled')
            ->select('casual_leave', DB::raw('count(*) as totalCasualLeaves'))
            ->where('emp_id', '=', $emp_id)
            ->whereBetween('leave_from_date', ['2022-01-01', '2022-12-31'])
            ->groupBy('casual_leave')
            ->get();*/

        $getEmpLeavesBalance = DB::table('employee_leaves_entitled')
            ->select('*')
            ->where('emp_id', '=', $emp_id)
            ->orderBy('leave_from_date', 'DESC')
            ->first();

        return view('hr_all_dept_list.hr_all_emp_leaves')->with(['getEmpLeavesBalance' => $getEmpLeavesBalance]);
    }

    public function allEmpLeavesSave(Request $request)
    {
        $emp_id = $request->input('emp_id');
        $casual_leave = $request->input('casual_leave');
        $earned_leave = $request->input('earned_leave');
        $compensatory_leave = $request->input('compensatory_leave');
        $duty_leave = $request->input('duty_leave');


        //$lastYear = (date('Y-m-d',strtotime(Carbon::now('Asia/Karachi')->endOfYear()->subYear(1))));
        //['EMP_ID' => $emp_id, 'LEAVE_FROM_DATE' => '2022-01-01', 'LEAVE_TO_DATE' => '2022-12-31', 'CASUAL_LEAVE' => $casual_leave, 'EARNED_LEAVE' => $earned_leave]
        $startOfYear = (date('Y-m-d', strtotime(Carbon::now('Asia/Karachi')->startOfYear())));
        $endOfYear = (date('Y-m-d', strtotime(Carbon::now('Asia/Karachi')->endOfYear())));


        if ($earned_leave <= 180) {
            $getCurrentRecords = DB::table('employee_leaves_entitled')
                ->select('*')
                ->where('emp_id', '=', $emp_id)
                ->get();

            foreach ($getCurrentRecords as $row) {
                DB::table('employee_leaves_entitled')
                    ->where('emp_id', $row->emp_id)
                    ->delete();
            }

            DB::table('employee_leaves_entitled')->insert(
                ['EMP_ID' => $emp_id, 'LEAVE_FROM_DATE' => $startOfYear, 'LEAVE_TO_DATE' => $endOfYear, 'CASUAL_LEAVE' => $casual_leave,
                    'EARNED_LEAVE' => $earned_leave, 'COMPENSATORY_LEAVE' => $compensatory_leave, 'DUTY_LEAVE' => $duty_leave]
            );

            return redirect('/hr/all/dept/wise/emp/leaves/' . $emp_id)->with(['status' => 'Leaves updated successfully.']);
        } else {
            return redirect('/hr/all/dept/wise/emp/leaves/' . $emp_id)->with(['errors' => 'Earned leaves must be under 180']);
        }
    }
}

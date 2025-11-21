<?php

namespace App\Http\Controllers\PayrollProcess;

use App\Imports\SuppSal;
use App\Imports\UmsTaxRecordImport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use App\Models\Accounts\Finance\UtilityGroup;
use App\Models\Accounts\Finance\RequestForLoan;
use App\Models\Accounts\Finance\RequestForAdvanceSalary;
use Maatwebsite\Excel\Facades\Excel;
use PDF;


class PayrollProcessController extends Controller
{
    public function postOtherRemunerationForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        //dd($companies);

        return view('hr_payroll.hr_payroll_process.post_other_remuneration')->with(['companies' => $companies]);
    }
    public function postOtherRemunerationFormPost(Request $request)
    {


        return redirect('/post/other/remuneration/form');
    }

    public function processForIncrement()
    {

        $companies = DB::table('acc_companies')->select('*')->get();
        return view('hr_payroll.hr_payroll_process.process_for_increment')->with(['companies' => $companies]);
    }

    public function reqForPaymentOfOtherRemuneration()
    {

        $companies = DB::table('acc_companies')->select('*')->get();
        return view('hr_payroll.hr_payroll_process.req_for_payment_of_other_remuneration')->with(['companies' => $companies]);
    }

    public function payrollCheckEdit()
    {

        return view('hr_payroll.hr_payroll_process.payroll_calc_edit');
    }

    public function payrollCheckEditPost(Request $request)
    {

        $start_date = date('d-M-y', strtotime($request->singledate1));
        $end_date = date('d-M-y', strtotime($request->singledate2));


        $data = DB::select("select ROWIDTOCHAR(ROWID) id, emp_id, grade,exempt,emp_name,desig,depart,faculty,project_id,
       total_worked_days_present,total_worked_days,day_absent,extra_days,total_leave_applied,total_working_days,day_off,holiday,
       casual_leave,earned_leave,leave_wop,study_leave_wop,maternity_leave_wop,duty_leave,pending_leaves,total_days,gross_salary,
       per_day_salary,ded_days,deduction,salary_month
       from payrollcalcprojwise where start_date>='" . $start_date . "' and end_date<='" . $end_date . "' ");

        $html = '';
        foreach ($data as $key => $val) {

            /*$html .= '<tr>
                        <td>' . ++$key . '</td>
                        <td>' . $val->emp_id . '</td>
                        <td>' . $val->grade . '</td>
                        <td>' . $val->exempt . '</td>
                        <td>' . $val->emp_name . '</td>
                        <td>' . $val->desig . '</td>
                        <td>' . $val->depart . '</td>
                        <td>' . $val->faculty . '</td>
                        <td>' . $val->project_id . '</td>
                        <td><input type="text" class="form-control" name="total_worked_days_present" id="total_worked_days_present_' . $key . '" value="' . $val->total_worked_days_present . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="total_worked_days" id="total_worked_days_' . $key . '" value="' . $val->total_worked_days . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="day_absent" id="day_absent_' . $key . '" value="' . $val->day_absent . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="extra_days" id="extra_days_' . $key . '" value="' . $val->extra_days . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="total_leave_applied" id="total_leave_applied_' . $key . '" value="' . $val->total_leave_applied . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="total_working_days"  id="total_working_days_' . $key . '" value="' . $val->total_working_days . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="day_off" id="day_off_' . $key . '" value="' . $val->day_off . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="holiday" id="holiday_' . $key . '" value="' . $val->holiday . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="casual_leave" id="casual_leave_' . $key . '" value="' . $val->casual_leave . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="earned_leave" id="earned_leave_' . $key . '" value="' . $val->earned_leave . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="leave_wop" id="leave_wop_' . $key . '" value="' . $val->leave_wop . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="study_leave_wop" id="study_leave_wop_' . $key . '" value="' . $val->study_leave_wop . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="maternity_leave_wop" id="maternity_leave_wop_' . $key . '" value="' . $val->maternity_leave_wop . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="duty_leave" id="duty_leave_' . $key . '" value="' . $val->duty_leave . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="pending_leaves" id="pending_leaves_' . $key . '" value="' . $val->pending_leaves . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="total_days" id="total_days_' . $key . '" value="' . $val->total_days . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="gross_salary" id="gross_salary_' . $key . '" value="' . $val->gross_salary . '" style="width: 100px;"></td>
                        <td><input type="text" class="form-control" name="per_day_salary" id="per_day_salary_' . $key . '" value="' . $val->per_day_salary . '" style="width: 100px;"></td>
                        <td><input type="text" class="form-control" name="ded_days" id="ded_days_' . $key . '" value="' . $val->ded_days . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="deduction" id="deduction_' . $key . '" value="' . $val->deduction . '" style="width: 50px;"></td>
                        <td>' . $val->salary_month . '</td>';*/

            $html .= '<tr>
                        <td>' . ++$key . '</td>
                        <td>' . $val->emp_id . '</td>
                        <td>' . $val->grade . '</td>
                        <td>' . $val->exempt . '</td>
                        <td>' . $val->emp_name . '</td>
                        <td>' . $val->desig . '</td>
                        <td>' . $val->depart . '</td>
                        <td>' . $val->faculty . '</td>
                        <td>' . $val->project_id . '</td>
                        <td>' . $val->total_worked_days_present . '</td>
                        <td>' . $val->total_worked_days . '</td>
                        <td>' . $val->day_absent . '</td>
                        <td>' . $val->extra_days . '</td>
                        <td>' . $val->total_leave_applied . '</td>
                        <td>' . $val->total_working_days . '</td>
                        <td>' . $val->day_off . '</td>
                        <td>' . $val->holiday . '</td>
                        <td>' . $val->casual_leave . '</td>
                        <td>' . $val->earned_leave . '</td>
                        <td>' . $val->leave_wop . '</td>
                        <td>' . $val->study_leave_wop . '</td>
                        <td>' . $val->maternity_leave_wop . '</td>
                        <td>' . $val->duty_leave . '</td>
                        <td>' . $val->pending_leaves . '</td>
                        <td>' . $val->total_days . '</td>
                        <td>' . $val->gross_salary . '</td>
                        <td>' . $val->per_day_salary . '</td>
                        <td>' . $val->ded_days . '</td>
                        <td>' . $val->deduction . '</td>
                        <td>' . $val->salary_month . '</td>';


            $html .= '<td><button class="btn btn-primary btn-sm" onclick="updatePayrollRow(\'' . $val->id . '\',' . $key . ');">Update</button></td>
                            </tr>';
        }
        return $html;


        $html = '';
        foreach ($data as $key => $val) {
            $html .= '<tr>
                        <td>' . ++$key . '</td>
                        <td>' . $val->emp_id . '</td>
                        <td>' . $val->grade . '</td>
                        <td>' . $val->exempt . '</td>
                        <td>' . $val->emp_name . '</td>
                        <td>' . $val->desig . '</td>
                        <td>' . $val->depart . '</td>
                        <td>' . $val->faculty . '</td>
                        <td>' . $val->project_id . '</td>
                        <td><input type="text" class="form-control" name="total_worked_days_present" id="total_worked_days_present_' . $key . '" value="' . $val->total_worked_days_present . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="total_worked_days" id="total_worked_days_' . $key . '" value="' . $val->total_worked_days . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="day_absent" id="day_absent_' . $key . '" value="' . $val->day_absent . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="extra_days" id="extra_days_' . $key . '" value="' . $val->extra_days . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="total_leave_applied" id="total_leave_applied_' . $key . '" value="' . $val->total_leave_applied . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="total_working_days"  id="total_working_days_' . $key . '" value="' . $val->total_working_days . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="day_off" id="day_off_' . $key . '" value="' . $val->day_off . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="holiday" id="holiday_' . $key . '" value="' . $val->holiday . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="casual_leave" id="casual_leave_' . $key . '" value="' . $val->casual_leave . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="earned_leave" id="earned_leave_' . $key . '" value="' . $val->earned_leave . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="leave_wop" id="leave_wop_' . $key . '" value="' . $val->leave_wop . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="study_leave_wop" id="study_leave_wop_' . $key . '" value="' . $val->study_leave_wop . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="maternity_leave_wop" id="maternity_leave_wop_' . $key . '" value="' . $val->maternity_leave_wop . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="duty_leave" id="duty_leave_' . $key . '" value="' . $val->duty_leave . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="pending_leaves" id="pending_leaves_' . $key . '" value="' . $val->pending_leaves . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="total_days" id="total_days_' . $key . '" value="' . $val->total_days . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="gross_salary" id="gross_salary_' . $key . '" value="' . $val->gross_salary . '" style="width: 100px;"></td>
                        <td><input type="text" class="form-control" name="per_day_salary" id="per_day_salary_' . $key . '" value="' . $val->per_day_salary . '" style="width: 100px;"></td>
                        <td><input type="text" class="form-control" name="ded_days" id="ded_days_' . $key . '" value="' . $val->ded_days . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="deduction" id="deduction_' . $key . '" value="' . $val->deduction . '" style="width: 50px;"></td>
                        <td>' . $val->salary_month . '</td>
                        <td><button class="btn btn-primary btn-sm" onclick="updatePayrollRow(\'' . $val->id . '\',' . $key . ');">Update</button></td>
                            </tr>';
        }
        return $html;
    }


    public function payrollCheckEditPostUpdate(Request $request)
    {
        $post['total_worked_days_present'] = $request->input('total_worked_days_present');
        $post['total_worked_days'] = $request->input('total_worked_days');
        $post['day_absent'] = $request->input('day_absent');
        $post['extra_days'] = $request->input('extra_days');
        $post['total_leave_applied'] = $request->input('total_leave_applied');
        $post['total_working_days'] = $request->input('total_working_days');
        $post['day_off'] = $request->input('day_off');
        $post['holiday'] = $request->input('holiday');
        $post['casual_leave'] = $request->input('casual_leave');
        $post['earned_leave'] = $request->input('earned_leave');
        $post['leave_wop'] = $request->input('leave_wop');
        $post['study_leave_wop'] = $request->input('study_leave_wop');
        $post['maternity_leave_wop'] = $request->input('maternity_leave_wop');
        $post['duty_leave'] = $request->input('duty_leave');
        $post['pending_leaves'] = $request->input('pending_leaves');
        $post['total_days'] = $request->input('total_days');
        $post['gross_salary'] = $request->input('gross_salary');
        $post['per_day_salary'] = $request->input('per_day_salary');
        $post['ded_days'] = $request->input('ded_days');
        $post['deduction'] = $request->input('deduction');

        $rowid = $request->input('rowid');


        DB::table('payrollcalcprojwise')->where('rowid', $rowid)->update($post);


        $start_date = date('d-M-y', strtotime($request->input('singledate1')));
        $end_date = date('d-M-y', strtotime($request->input('singledate2')));


        $data = DB::select("select ROWIDTOCHAR(ROWID) id, emp_id, grade,exempt,emp_name,desig,depart,faculty,project_id,
       total_worked_days_present,total_worked_days,day_absent,extra_days,total_leave_applied,total_working_days,day_off,holiday,
       casual_leave,earned_leave,leave_wop,study_leave_wop,maternity_leave_wop,duty_leave,pending_leaves,total_days,gross_salary,
       per_day_salary,ded_days,deduction,salary_month
       from payrollcalcprojwise where start_date>='" . $start_date . "' and end_date<='" . $end_date . "'");

        $html = '';
        foreach ($data as $key => $val) {
            $html .= '<tr>
                        <td>' . ++$key . '</td>
                        <td>' . $val->emp_id . '</td>
                        <td>' . $val->grade . '</td>
                        <td>' . $val->exempt . '</td>
                        <td>' . $val->emp_name . '</td>
                        <td>' . $val->desig . '</td>
                        <td>' . $val->depart . '</td>
                        <td>' . $val->faculty . '</td>
                        <td>' . $val->project_id . '</td>
                        <td><input type="text" class="form-control" name="total_worked_days_present" id="total_worked_days_present_' . $key . '" value="' . $val->total_worked_days_present . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="total_worked_days" id="total_worked_days_' . $key . '" value="' . $val->total_worked_days . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="day_absent" id="day_absent_' . $key . '" value="' . $val->day_absent . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="extra_days" id="extra_days_' . $key . '" value="' . $val->extra_days . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="total_leave_applied" id="total_leave_applied_' . $key . '" value="' . $val->total_leave_applied . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="total_working_days"  id="total_working_days_' . $key . '" value="' . $val->total_working_days . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="day_off" id="day_off_' . $key . '" value="' . $val->day_off . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="holiday" id="holiday_' . $key . '" value="' . $val->holiday . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="casual_leave" id="casual_leave_' . $key . '" value="' . $val->casual_leave . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="earned_leave" id="earned_leave_' . $key . '" value="' . $val->earned_leave . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="leave_wop" id="leave_wop_' . $key . '" value="' . $val->leave_wop . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="study_leave_wop" id="study_leave_wop_' . $key . '" value="' . $val->study_leave_wop . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="maternity_leave_wop" id="maternity_leave_wop_' . $key . '" value="' . $val->maternity_leave_wop . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="duty_leave" id="duty_leave_' . $key . '" value="' . $val->duty_leave . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="pending_leaves" id="pending_leaves_' . $key . '" value="' . $val->pending_leaves . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="total_days" id="total_days_' . $key . '" value="' . $val->total_days . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="gross_salary" id="gross_salary_' . $key . '" value="' . $val->gross_salary . '" style="width: 100px;"></td>
                        <td><input type="text" class="form-control" name="per_day_salary" id="per_day_salary_' . $key . '" value="' . $val->per_day_salary . '" style="width: 100px;"></td>
                        <td><input type="text" class="form-control" name="ded_days" id="ded_days_' . $key . '" value="' . $val->ded_days . '" style="width: 50px;"></td>
                        <td><input type="text" class="form-control" name="deduction" id="deduction_' . $key . '" value="' . $val->deduction . '" style="width: 50px;"></td>
                        <td>' . $val->salary_month . '</td>
                        <td><button class="btn btn-primary btn-sm" onclick="updatePayrollRow(\'' . $val->id . '\',' . $key . ');">Update</button></td>
                            </tr>';
        }
        return $html;
    }

    public function reqForloanSalary()
    {
        $salary_id = DB::table('ums_pfbal')->max('id');
        if (!isset($salary_id)) {
            $salary_id = 1;
        } else {
            $salary_id = $salary_id + 1;
        }

        $companies = DB::table('acc_companies')->get();
        $departments = DB::table('acc_department')->get();
        $natures = DB::table('appointment_nature')->get();
        $designations = DB::table('emp_designation')->get();
        $net_salaries = DB::table('emp_payroll_information')->get();

        $users = DB::table('employees')->get();
        $companies = DB::table('acc_companies')->get();

        return view('hr_payroll.hr_payroll_process.loan_salary')->with(['salary_id' => $salary_id, 'companies' => $companies, 'departments' => $departments, 'natures' => $natures, 'designations' => $designations, 'net_salaries' => $net_salaries, 'users' => $users]);
    }


    public function reqForloanSalarySubmit(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $data = $request->all();
        // dd($data);
        if ($data['advance_type'] == 'P') {


            $emp_id = $data['emp_id'];
            $loan = $data['adv_salary_req'];
            $type = $data['advance_type'];
            $sdate = date('Y-m-d', strtotime($data['start_date']));
            $edate = date('Y-m-d', strtotime($data['end_date']));
            $remarks = $data['reason_adv_salary'];
            $guranter_code = $data['guranter_code'];
            $advance_type = $data['adv_type'];
            $inst = $data['installment_amount'];

            DB::table('ums_pfbal')->insert([
                'EMP_CODE'      => $emp_id,
                'LOAN'          => $loan,
                'TYPE'          => $type,
                'TLOAN'         => $loan,
                'INST'          => $inst,
                'TMONTH'        => $advance_type,
                'SDATE'         => $sdate,
                'EDATE'         => $edate,
                'REMARKS'       => $remarks,
                'GURANTER_CODE' => $guranter_code
            ]);
            // $emp_id = $data['emp_id'];
            // $loan = $data['adv_salary_req'];
            // $type = $data['advance_type'];
            // $sdate = $data['date'];
            // $edate = $data['date'];
            // $remarks = $data['reason_adv_salary'];
            // $guranter_code = $data['guranter_code'];

            // DB::table('ums_pfbal')->insert([
            //     'EMP_CODE'      => $emp_id,
            //     'LOAN'          => $loan,
            //     'TYPE'          => $type,
            //     'TLOAN'         => $loan,
            //     'INST'          => $loan,
            //     'TMONTH'        => 1,
            //     'SDATE'         => $sdate,
            //     'EDATE'         => $edate,
            //     'REMARKS'       => $remarks,
            //     'GURANTER_CODE' => $guranter_code
            // ]);


        } elseif ($data['advance_type'] == 'O') {

            $emp_id = $data['emp_id'];
            $loan = $data['adv_salary_req'];
            $type = $data['advance_type'];
            $sdate = date('Y-m-d', strtotime($data['start_date']));
            $edate = date('Y-m-d', strtotime($data['end_date']));
            $remarks = $data['reason_adv_salary'];
            $guranter_code = $data['guranter_code'];
            $advance_type = $data['adv_type'];
            $inst = $data['installment_amount'];

            DB::table('ums_pfbal')->insert([
                'EMP_CODE'      => $emp_id,
                'LOAN'          => $loan,
                'TYPE'          => $type,
                'TLOAN'         => $loan,
                'INST'          => $inst,
                'TMONTH'        => $advance_type,
                'SDATE'         => $sdate,
                'EDATE'         => $edate,
                'REMARKS'       => $remarks,
                'GURANTER_CODE' => $guranter_code
            ]);
        } else {
        }


        return redirect('/request/for-loan-salary')->with('success', 'Record Added Successfully');
    }




    public function reqForLoan()
    {
        $loan_id = DB::table('request_for_loan')->max('id');
        if (!isset($loan_id)) {
            $loan_id = 1;
        } else {
            $loan_id = $loan_id + 1;
        }

        $users = DB::table('employees')->where('emp_status', 'Active')->get();
        $companies = DB::table('acc_companies')->get();
        $departments = DB::table('acc_department')->get();
        $natures = DB::table('appointment_nature')->get();
        $designations = DB::table('emp_designation')->get();
        $net_salaries = DB::table('payroll_history')->get();

        return view('hr_payroll.hr_payroll_process.request_for_loan')->with(['loan_id' => $loan_id, 'net_salaries' => $net_salaries, 'designations' => $designations, 'natures' => $natures, 'departments' => $departments, 'companies' => $companies, 'users' => $users]);
    }


    public function reqForLoanSubmit(Request $request)
    {
        dd($request->all());
        $validator = Validator::make(
            $request->all(),
            [
                'company_code' => 'required',
            ],
            [
                'company_code.required' => 'This Field is Required',
            ]
        );

        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = RequestForLoan::create(
            [
                'company_code' => strtoupper($data['company_code']),
                'designation_id' => strtoupper($data['designation_id']),
                'institute_id' => strtoupper($data['institute_id']),
                'department_id' => strtoupper($data['department_id']),
                'grade' => strtoupper($data['grade']),
                'gra_balance_1' => strtoupper($data['gra_balance_1']),
                'job_nature_id_1' => strtoupper($data['job_nature_id_1']),
                'job_nature_id_2' => strtoupper($data['job_nature_id_2']),
                'gua_emp_id_1' => strtoupper($data['gua_emp_id_1']),
                'monthly_installment' => strtoupper($data['monthly_installment']),
                'gross_salary' => strtoupper($data['gross_salary']),
                'job_nature_id' => strtoupper($data['job_nature_id']),
                'no_of_installment' => strtoupper($data['no_of_installment']),
                'net_salary' => strtoupper($data['net_salary']),
                'pre_loan_balance' => strtoupper($data['pre_loan_balance']),
                'loan_required' => strtoupper($data['loan_required']),
                'gua_emp_id_2' => strtoupper($data['gua_emp_id_2']),
                'gra_balance_2' => strtoupper($data['gra_balance_2']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/request/for-loan')->with('success', 'Record Added Successfully');
    }

    public function reqForLoanPurchaseItems()
    {
        $users = DB::table('employees')->get();
        $companies = DB::table('acc_companies')->get();

        return view('hr_payroll.hr_payroll_process.request_for_loan_to_purchase_items')->with(['companies' => $companies, 'users' => $users]);
    }

    public function reqForProvidentFundLoan()
    {
        $users = DB::table('employees')->get();
        $companies = DB::table('acc_companies')->get();

        return view('hr_payroll.hr_payroll_process.request_for_provident_fund_loan')->with(['companies' => $companies, 'users' => $users]);
    }


    //
    //    public function supp_sal_listAjax(){
    //
    //        $supp_sal=DB::select("select * from supp_sal order by sal_for desc");
    //        //dd($supp_sal);
    //        return $supp_sal;
    ////        return view('payroll.ums_supp_sal_list')->with(['supp_sal'=>$supp_sal]);
    //
    //    }

    public function supp_sal_form()
    {
        $supp_sal = DB::select("
        SELECT supp_sal.*, employees.emp_name 
        FROM supp_sal 
        LEFT JOIN employees ON employees.emp_id = supp_sal.emp_code 
        ORDER BY supp_sal.sal_for DESC
    ");


        //dd($tabledata);
        return view("payroll.ums_supp_sal_form")->with(['supp_sal' => $supp_sal]);
    }


    public function emp_leave_insert_form()
    {
        $leave_ded = DB::select("select * from ums_leave_ded");

        return view("payroll.ums_insert_leave_form")->with(['leave_ded' => $leave_ded]);
    }


    public function emp_other_deduction_form()
    {
        $other_ded = DB::select("SELECT 
        ued.emp_id, 
        e.emp_name,
        ed.deduction_name, 
        ued.net_amount AS amount
    FROM 
        ums_employees_deduction ued
    JOIN 
        emp_deduction ed ON ed.deduction_id = ued.deduction_id
    JOIN 
        employees e ON e.emp_id = ued.emp_id where ed.deduction_id not in ('11','13')
        ");

        return view("payroll.ums_other_deduction_form")->with(['other_ded' => $other_ded]);
    }

    public function emp_loan_adjustment_form()
    {
        // $check_current_loan_adj=DB::table('ums_pfadj')->where('adjdate','>=',date('Y-m-01'))->count();
        // if ($check_current_loan_adj>0) {
        //   $current_month_loan=true;
        // }else {
        //   $current_month_loan=false;
        // }
        $loan_adjustment = DB::table('ums_pfadj')
            ->select('emp_code', 'type', 'sdate', 'adjdate', 'adjamt', 'remarks')
            ->where('adjdate', '>=', date('Y-m-01'))
            ->orderby('type', 'asc')
            ->get();
        // dd('a');

        return view("payroll.emp_loan_adjustment_form")->with(['loan_adjustment' => $loan_adjustment]);
    }

    public function emp_loan_process()
    {
        // Loan Work Start
        $userprofile = session()->get('userinfo');
        $login_userid = $userprofile->emp_id;


        $loans = DB::table('ums_pfbal as pf')
        ->leftJoin('ums_pfadj as adj', function ($join) {
            $join->on('pf.emp_code', '=', 'adj.emp_code')
                 ->on('pf.type', '=', 'adj.type');
        })
        ->select(
            'pf.emp_code',
            'pf.sdate',
            'pf.edate',
            'pf.tmonth',
            'pf.type',
            'pf.inst',
            'pf.tloan',
            DB::raw('SUM(adj.adjamt) as total_adjamt')
        )
        ->whereIn('pf.emp_code', function($query) {
            $query->select('emp_id')
                  ->from('employees')
                  ->where('salary_status', 'Active');
        })
        ->groupBy(
            'pf.emp_code',
            'pf.sdate',
            'pf.edate',
            'pf.tmonth',
            'pf.type',
            'pf.inst',
            'pf.tloan'
        )
        ->having('pf.tloan', '!=', DB::raw('COALESCE(SUM(adj.adjamt), 0)'))
        ->get();
    
        // dd($loans);

        foreach ($loans as $loan) {
            $sdate = date('Y-m-d', strtotime($loan->sdate));
            $loanCount = DB::table('ums_pfadj')
                ->where('emp_code', $loan->emp_code)
                ->where('sdate', $sdate)
                ->where('type', $loan->type)
                ->count();

            $loanAmount = DB::table('ums_pfadj')
                ->where('emp_code', $loan->emp_code)
                ->where('sdate', $sdate)
                ->where('type', $loan->type)
                ->sum('adjamt');
            if ($loanAmount == $loan->tloan) {
            } else {


                $deduction = 0;
                if (($loanCount + 1) == $loan->tmonth || ($loanAmount != $loan->tloan && $loanCount >= $loan->tmonth)) {
                    $deduction = round($loan->tloan - $loanAmount);
                } elseif ($loanCount < $loan->tmonth) {
                    $deduction = $loan->inst;
                }

                $remarks = '';
                if ($loan->type == 'P') {
                    $remarks = 'PF Loan ADJUSTMENT FOR THE MONTH OF ' . date('M') . ', ' . date('Y');
                } elseif ($loan->type == 'O') {
                    $remarks = 'Other Loan ADJUSTMENT FOR THE MONTH OF ' . date('M') . ', ' . date('Y');
                }

                if ($deduction > 0) {
                    $deductionId = ($loan->type == 'P') ? 11 : (($loan->type == 'O') ? 13 : null);
                    if ($deductionId) {
                        DB::table('ums_employees_deduction')->insert([
                            'emp_id' => $loan->emp_code,
                            'amount' => $deduction,
                            'net_amount' => $deduction,
                            'deduction_id' => $deductionId,
                            'created_by' => $login_userid,
                            'created_date' => date('Y-m-d'),
                            'issue_date' => date('Y-m-d'),
                            'loan_sdate' => $sdate
                        ]);

                        DB::table('ums_pfadj')->insert([
                            'emp_code' => $loan->emp_code,
                            'type' => $loan->type,
                            'sdate' => $sdate,
                            'adjdate' => date('Y-m-d'),
                            'adjamt' => $deduction,
                            'remarks' => $remarks
                        ]);
                    }
                }
            }
        }

        // Loan Work End

        return back()->with('success', 'Loan Process Run Successfully');
    }

    public function emp_payroll_information_form()
    {
        $supp_sal = DB::select("select * from supp_sal order by sal_for desc");


        return view("payroll.ums_payroll_information_form")->with(['supp_sal' => $supp_sal]);
    }


    public function supp_sal_form_post(Request $request)
    {
        $input = $request->all();
        // dd($input->emp_id);
        $aa = DB::select("select emp_name,gross_salary from employees where emp_id='" . $input['emp_id'] . "' ");
        //dd($aa);
        return $aa;
    }


    public function emp_leave_insert_form_faculty(Request $request)
    {
        $emp_id = $request->input('emp_id');

        $query = DB::select("select e.emp_name,e.gross_salary,f.faculty_short_name,d.designation
                                    from
                                        employees e, faculties f, emp_designation d
                                    where
                                        e.emp_id='" . $emp_id . "'
                                        and e.faculty_id = f.faculty_id
                                        and e.designation_id= d.designation_id");

        return $query;
    }


    public function supp_sal_form_postSave(Request $request)
    {

        $input = $request->all();
        //dd($input['data']);
        foreach ($input['data'] as $key => $val) {


            $salfor = isset($val['salary_for']) ? date('Y-m-d', strtotime($val['salary_for'] . '-01')) : '';
            $paidmonth = isset($val['paid_month']) ? date('Y-m-d', strtotime($val['paid_month'] . '-01')) : '';
            $frdate = isset($val['from_date']) ? date('Y-m-d', strtotime($val['from_date'])) : '';
            $tdate = isset($val['to_date']) ? date('Y-m-d', strtotime($val['to_date'])) : '';
            if ($val['emp_id'] != null) {
                DB::table('supp_sal')->insert([
                    'emp_code' => $val['emp_id'],
                    'sal_for' => $salfor,
                    'sal_paid_mnth' => $paidmonth,
                    'frdate' => $frdate,
                    'todate' => $tdate,
                    'grsal' => $val['grsal'],
                    'supamt' => $val['supp_amount'],
                    'remarks' => $val['remarks'],
                    'type' => $val['type'],
                ]);
            }
        }

        $tabledata = '';
        $supp_sal = DB::select("
        SELECT supp_sal.*, employees.emp_name 
        FROM supp_sal 
        LEFT JOIN employees ON employees.emp_id = supp_sal.emp_code 
        ORDER BY supp_sal.sal_for DESC
    ");
        // dd($supp_sal);
        foreach ($supp_sal as $key => $val) {
            $emp_code = isset($val->emp_code) ? $val->emp_code . '(' . $val->emp_name . ')' : '-';
            $sal_for = isset($val->sal_for) ? date('d-M-Y', strtotime($val->sal_for)) : '-';
            $sal_paid_mnth = isset($val->sal_paid_mnth) ? date('d-M-Y', strtotime($val->sal_paid_mnth)) : '-';
            $frdate = isset($val->frdate) ? date('d-M-Y', strtotime($val->frdate)) : '-';
            $todate = isset($val->todate) ? date('d-M-Y', strtotime($val->todate)) : '-';
            $grsal = isset($val->grsal) ? number_format($val->grsal) : '0';
            $supamt = isset($val->supamt) ? number_format($val->supamt) : '0';
            $remarks = isset($val->remarks) ? $val->remarks : '-';
            $type = isset($val->type) ? $val->type : '-';

            $tabledata .= '<tr>
        <td>' . ++$key . '</td>
        <td>' . $emp_code . '</td>
        <td>' . $sal_for . '</td>
        <td>' . $sal_paid_mnth . '</td>
        <td>' . $frdate . '</td>
        <td>' . $todate . '</td>
        <td>' . $grsal . '</td>
        <td>' . $supamt . '</td>
        <td>' . $remarks . '</td>
        <td>' . $type . '</td>
    </tr>';
        }

        return $tabledata;
    }


    public function emp_leave_insert_form_faculty_save(Request $request)
    {

        $input = $request->all();

        foreach ($input['data'] as $key => $val) {
            $emp_code = $val['emp_id'];
            $leave_days = $val['leave_days'];
            $amount = $val['amount'];

            if ($val['emp_id'] != null) {
                DB::insert("insert into ums_leave_ded (emp_code,lev_days,lev_amount) values ('" . $emp_code . "', '" . $leave_days . "', '" . $amount . "')");
            }
        }

        $tabledata = '';
        $supp_sal = DB::select("select * from ums_leave_ded");

        foreach ($supp_sal as $key => $val) {

            $tabledata .= '<tr>
        <td>' . ++$key . '</td>
        <td>' . $val->emp_code . '</td>
        <td>' . $val->lev_days . '</td>
        <td>' . $val->lev_amount . '</td>
    </tr>';
        }

        return $tabledata;
    }


    public function emp_other_deduction_form_save(Request $request)
    {

        $input = $request->all();
        $userprofile = session()->get('userinfo');
        $login_userid = $userprofile->emp_id;

        foreach ($input['data'] as $key => $val) {
            $emp_code = $val['emp_id'];
            $amount = $val['amount'];
            $type = $val['type'];

            if ($val['emp_id'] != null) {

                // NEW START
                //             $deduction = $amount;

                //             $remarks = '';
                // if ($type == 11) {
                //     $remarks = 'PF Loan ADJUSTMENT FOR THE MONTH OF ' . date('M') . ', ' . date('Y');
                // } elseif ($type == 13) {
                //     $remarks = 'Other Loan ADJUSTMENT FOR THE MONTH OF ' . date('M') . ', ' . date('Y');
                // }

                //             if ($deduction > 0) {
                //                 $deductiontype = ($type == 11) ? 'P' : (($type == 13) ? 'O' : null);
                //                 if ($deductiontype) {
                //                     DB::table('ums_pfadj')->insert([
                //                         'emp_code' => $emp_code,
                //                         'type' => $deductiontype,
                //                         'sdate' => $sdate,
                //                         'adjdate' => date('Y-m-d'),
                //                         'adjamt' => $amount,
                //                         'remarks' => $remarks
                //                     ]);
                //                 }
                //             } 
                // NEW END
                DB::table('ums_employees_deduction')->insert([
                    'emp_id' => $emp_code,
                    'amount' => $amount,
                    'net_amount' => $amount,
                    'deduction_id' => $type,
                    'created_by' => $login_userid,
                    'created_date' => date('Y-m-d'),
                    'issue_date' => date('Y-m-d')
                ]);
            }
        }

        $tabledata = '';
        $supp_sal = DB::select("SELECT 
        ued.emp_id, 
        e.emp_name,
        ed.deduction_name, 
        ued.net_amount AS amount
    FROM 
        ums_employees_deduction ued
    JOIN 
        emp_deduction ed ON ed.deduction_id = ued.deduction_id
    JOIN 
        employees e ON e.emp_id = ued.emp_id where ed.deduction_id not in ('11','13')");

        foreach ($supp_sal as $key => $val) {

            $tabledata .= '<tr>
        <td>' . ++$key . '</td>
        <td>' . $val->emp_id . ' (' . $val->emp_name . ')' . '</td>
        <td>' . $val->amount . '</td>
        <td>' . $val->deduction_name . '</td>
    </tr>';
        }

        return $tabledata;
    }


    public function emp_loan_adjustment_form_save(Request $request)
    {

        $input = $request->all();
        // dd($input);
        $userprofile = session()->get('userinfo');
        $login_userid = $userprofile->emp_id;

        foreach ($input['data'] as $key => $val) {
            $emp_code = $val['emp_id'];
            $amount = $val['amount'];
            $type = $val['type'];
            $sdate = date('Y-m-d', strtotime($val['sdate']));
            $deduction_id = $val['deduction_id'];
            $remarks = $val['remarks'];

            if ($val['emp_id'] != null) {

                // NEW START

                DB::table('ums_pfadj')->where('emp_code', $emp_code)->where('type', $type)->where('sdate', $sdate)->where('adjdate', '>=', date('Y-m-01'))->update([
                    'adjamt' => $amount,
                    'remarks' => $remarks
                ]);

                DB::table('ums_employees_deduction')->where('emp_id', $emp_code)->where('deduction_id', $deduction_id)->where('loan_sdate', $sdate)->update([
                    'amount' => $amount,
                    'net_amount' => $amount
                ]);

                // NEW END

            }
        }

        return 'success';
    }


    public function printPayrollSheet(Request $request)
    {

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('examination.templates.payrollSheet')->setPaper('a4', 'landscape');

        return $pdf->stream('PayrollReport.pdf');
    }


    public function supp_sal_ExcelUpload()
    {

        return view('payroll.supp_sal_excel_view');
    }


    public function supp_sal_ExcelUploadPost()
    {
        //dd(0);
        Excel::import(new SuppSal, request()->file('file'));

        return redirect()->back()->with('success', 'Data Imported Successfully');
    }


    public function reqForSupp() {}


    public function advance_loan_form()
    {
        $supp_sal = DB::select("select * from supp_sal order by sal_for desc");

        return view("payroll.ums_advance_loan_form")->with(['supp_sal' => $supp_sal]);
    }

    public function payrollAllReports()
    {

        $pdate = DB::select("select payroll_date from NEW_WAL_HISTORY where payroll_date is not null group by payroll_date order by payroll_date desc");

        $faculty_code = DB::select("select faculty_code from NEW_WAL_HISTORY where faculty_code is not null  group by faculty_code order by faculty_code asc");
        $bank_name = DB::select(" select bank_name from NEW_WAL_HISTORY where  bank_name is not null  group by bank_name order by bank_name asc");
        //dd($bank_name);

        return view("payroll.payroll_all_reports.payroll_all_reports_list")->with(['faculty_code' => $faculty_code, 'pdate' => $pdate, 'bank_name' => $bank_name]);
    }

    public function cashListReport(Request $request)
    {

        $input = $request->all();
        $pdate = date('Y-M-d', strtotime($input['pdate']));
        //dd();
        $cash = DB::select("select * from NEW_WAL_HISTORY where payroll_date='" . $pdate . "' and faculty_code='" . $input['faculty_code'] . "' and account_cat='CASH'");
        //dd($cash[0]->emp_code);

        foreach ($cash as $val) {
            $paydate = date('Y-M-d', strtotime($val->payroll_date));
            $stdi = DB::select("SELECT
    e.emp_name,
    h.emp_code,
    h.payroll_date,
    h.ACCOUNT_CAT,
    h.ACCOUNT_NO,
    h.APP_NATURE,
    h.STATUS,
    h.SALARY_CODE,
    h.basic,
    h.all_convey,
    h.all_hrent,
    h.all_medical,
    h.all_utility,
    h.all_other,
    h.all_dear,
    h.all_opp,
    h.all_senpost,
    h.ALL_ENTER,
    h.ALL_ORDERLY,
    h.ALL_PHD,
    (NVL(h.basic, 0) + NVL(h.all_medical, 0) + NVL(h.all_hrent, 0) + NVL(h.all_utility, 0) + NVL(h.all_other, 0) +
     NVL(h.all_dear, 0) + NVL(h.all_opp, 0) + NVL(h.all_senpost, 0) + NVL(h.ALL_ENTER, 0) + NVL(h.ALL_ORDERLY, 0) +
     NVL(h.ALL_PHD, 0)) AS gross,

    NVL(h.all_convey, 0) AS convience,
    NVL(h.all_transp, 0) AS communication,
    NVL(h.all_additional, 0) AS additional,
    NVL(h.house_rent_reimburs, 0) AS house_rent_reimb,
    NVL(h.transport_reimburs, 0) AS transport_reimburs,
    NVL(h.all_special_allowance, 0) AS all_special_allowance,
    NVL(h.all_other_fixed_allowance, 0) AS all_other_fixed_allowance,

    (NVL(h.all_convey, 0) + NVL(h.all_transp, 0) + NVL(h.all_additional, 0) + NVL(h.house_rent_reimburs, 0) +
     NVL(h.transport_reimburs, 0) + NVL(h.all_special_allowance, 0) + NVL(h.all_other_fixed_allowance, 0)) AS tot_constant_allow,

    (NVL(h.basic, 0) + NVL(h.all_medical, 0) + NVL(h.all_hrent, 0) + NVL(h.all_utility, 0) + NVL(h.all_other, 0) +
     NVL(h.all_dear, 0) + NVL(h.all_opp, 0)) +
    (NVL(h.all_convey, 0) + NVL(h.all_transp, 0) + NVL(h.all_additional, 0) + NVL(h.house_rent_reimburs, 0) +
     NVL(h.transport_reimburs, 0) + NVL(h.all_special_allowance, 0) + NVL(h.all_other_fixed_allowance, 0) +
     NVL(h.all_senpost, 0) + NVL(h.ALL_ENTER, 0) + NVL(h.ALL_ORDERLY, 0) + NVL(h.ALL_PHD, 0)) AS tot_gross,

    NVL(h.visiting, 0) AS visiting,
    NVL(h.examination, 0) AS examination,
    NVL(h.house_officers, 0) AS house_officers,
    NVL(h.fcps, 0) AS fcps,
    NVL(h.trainee, 0) AS stipend,
    NVL(h.daily_wages, 0) AS daily_wages,
    NVL(h.overtime, 0) AS overtime,
    NVL(h.transport_allowance, 0) AS transport_allowance,
    NVL(h.all_supp, 0) AS all_supp,
    NVL(h.increment_arrears, 0) AS increment_arrears,
    NVL(h.gratuity, 0) AS gratuity,
    NVL(h.leave_encashment, 0) AS leave_encashment,
    NVL(h.other_allowances, 0) AS other_allowances,

    (NVL(h.visiting, 0) + NVL(h.examination, 0) + NVL(h.house_officers, 0) + NVL(h.fcps, 0) + NVL(h.trainee, 0) +
     NVL(h.daily_wages, 0) + NVL(h.overtime, 0) + NVL(h.transport_allowance, 0) + NVL(h.all_supp, 0) +
     NVL(h.increment_arrears, 0) + NVL(h.gratuity, 0) + NVL(h.leave_encashment, 0) + NVL(h.other_allowances, 0)) AS tot_unpaid_salaries_other_remu,

    (NVL(h.visiting, 0) + NVL(h.examination, 0) + NVL(h.house_officers, 0) + NVL(h.fcps, 0) + NVL(h.trainee, 0) +
     NVL(h.daily_wages, 0) + NVL(h.overtime, 0) + NVL(h.transport_allowance, 0) + NVL(h.all_supp, 0) + NVL(h.increment_arrears, 0) +
     NVL(h.gratuity, 0) + NVL(h.leave_encashment, 0) + NVL(h.other_allowances, 0) + NVL(h.basic, 0) + NVL(h.all_medical, 0) +
     NVL(h.all_hrent, 0) + NVL(h.all_utility, 0) + NVL(h.all_other, 0) + NVL(h.all_dear, 0) + NVL(h.all_opp, 0)) +
    (NVL(h.all_convey, 0) + NVL(h.all_transp, 0) + NVL(h.all_additional, 0) + NVL(h.house_rent_reimburs, 0) +
     NVL(h.transport_reimburs, 0) + NVL(h.all_special_allowance, 0) + NVL(h.all_other_fixed_allowance, 0) + NVL(h.all_nonprac, 0) +
     NVL(h.all_senpost, 0) + NVL(h.ALL_ENTER, 0) + NVL(h.ALL_ORDERLY, 0) + NVL(h.ALL_PHD, 0)) AS tot_gross_including_other_remu,

    NVL(h.ded_itax, 0) AS ded_itax,
    NVL(h.ded_pf, 0) AS ded_pf,
    NVL(h.ded_loan, 0) AS ded_loan,
    NVL(h.ded_pfother, 0) AS ded_pfother,
    NVL(h.ded_ask, 0) AS ded_ask,
    NVL(h.ded_other_loan, 0) AS ded_other_loan,
    NVL(h.other_salary_deduction, 0) AS other_salary_deduction,
    NVL(h.ded_advsal, 0) AS ded_advsal,
    NVL(h.ded_lwop, 0) AS ded_lwop,
    NVL(h.ded_pick_drop, 0) AS ded_pick_drop,
    NVL(h.ded_tr, 0) AS ded_tr,
    NVL(h.ded_other, 0) AS ded_other,
    NVL(h.ded_medical, 0) AS ded_medical,

    (NVL(h.ded_itax, 0) + NVL(h.ded_pf, 0) + NVL(h.ded_loan, 0) + NVL(h.ded_pfother, 0) + NVL(h.ded_ask, 0) +
     NVL(h.ded_other_loan, 0) + NVL(h.other_salary_deduction, 0) + NVL(h.ded_advsal, 0) + NVL(h.ded_lwop, 0) +
     NVL(h.ded_pick_drop, 0) + NVL(h.ded_tr, 0) + NVL(h.ded_other, 0) + NVL(h.ded_medical, 0)) AS tot_ded

FROM
    NEW_WAL_HISTORY h
JOIN
    employees e
ON
    h.emp_code = e.emp_id
WHERE
    h.emp_code = '" . $val->emp_code . "'
    AND h.payroll_date = '" . $paydate . "'");
        }

        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('BANK LIST');
        PDF::SetSubject('TCPDF Tutorial');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        //$userutl=url("https://ums.hamdard.edu.pk/public/assets/images/payslip-logo.jpg");
        $userutl = public_path('assets/images/payslip-logo.jpg');


        //$userutl="payslip-logo.jpg";
        PDF::Image($userutl, 48, 0, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
        PDF::SetXY(0, 0);
        // PDF::writeHTML('<img src="'.$userutl.'"  width="30px" height="30px">', true, false, false, false, '');
        //
        //        $image_file = 'images/Footerimage.jpg';


        PDF::SetFont('times', '', 18);
        PDF::Text(67, 3, "HAMDARD UNIVERSITY");

        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('times', '', 15);
        PDF::Text(66, 10, "A Project of Hamdard University");


        PDF::SetFont('times', '', 13);
        //        PDF::line(70,24,130,24);
        PDF::Text(75, 18, "BANK LIST OF " . $input['faculty_code']);

        PDF::SetFont('times', '', 13);
        //        PDF::line(70,24,130,24);
        PDF::Text(75, 24, "FOR THE MONTH OF " . date("d-M-Y", strtotime($input['pdate'])));

        PDF::SetFont('times', '', 10);
        //            PDF::line(62,30,138,30);
        PDF::Text(5, 5, "Date: " . date('d-M-Y'));

        //
        //        $style1 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //        PDF::line(5, 38, 205, 38, $style1);
        //
        //        $style2 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //        PDF::line(5, 50, 205, 50, $style2);

        //
        //        PDF::SetFont('times', 'B', 15);
        //        PDF::Text(10, 39, "Code");
        //
        //        PDF::SetFont('times', 'B', 15);
        //        PDF::Text(50, 39, "Name");
        //
        //        PDF::SetFont('times', 'B', 15);
        //        PDF::Text(120, 39, "Signature");
        //
        //        PDF::SetFont('times', 'B', 15);
        //        PDF::Text(180, 39, "Amount");
        //
        //        PDF::SetFont('times', 'B', 10);
        //        PDF::Text(5, 51, "Department             asasa ");
        //
        //
        //        PDF::SetFont('times', 'B', 10);
        //        PDF::Text(125, 45, "D.O.A");
        //
        //        PDF::SetFont('times', 'B', 10);
        //        PDF::Text(142, 45, "  asasasasasa ");
        //
        //        PDF::SetFont('times', 'B', 10);
        //        PDF::Text(125, 51, "Status");
        //
        //        PDF::SetFont('times', 'B', 10);
        //        PDF::Text(142, 51, " dadaadsas");
        //
        //        PDF::SetFont('times', 'B', 10);
        //        PDF::Text(164, 33, " ");



        //        PDF::SetLineStyle(array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0)));
        //        PDF::RoundedRect(5, 32, 200, 25, 0, '1111', '');
        //
        //        PDF::SetFont('times', 'B', 20);
        //        PDF::Text(65, 60, "Research Type :  ");
        //        $Research = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //        PDF::line(65, 69, 167, 69, 'research');
        //
        //        PDF::SetFont('times', 'B', 15);
        //        PDF::Text(88, 70, "Attributes");
        //
        //        //        PDF::SetFont('times','B', 15);
        //        PDF::Text(5, 78, "");
        //
        //
        //        PDF::SetFont('times', 'R', 10);
        //        $html='';
        //        $html .= '
        //   <tr>
        //   <td>1005211</td>
        //   <td>1005211</td>
        //   <td>1005211</td>
        //   <td>1005211</td>
        //   <td>1005211</td>
        //
        //
        //
        //</tr>
        //  ';
        //
        //        PDF::writeHTML($html, false, false, true, false, '');

        //
        //        $html='<table border="1">';
        //        foreach ($stdi as $v1){
        //          $html.'=<tr>
        //            <td style="color: black">'.$v1->emp_code.'</td>
        //            <td>sdaSD</td>
        //            <td>DFSDFS</td>
        //            <td>SDFDSF</td>
        //            </tr>';
        //        }
        //        $html.='</table>';
        //        PDF::SetXY(5, 60);
        //        PDF::writeHTML($html, true, false, false, false, '');



        PDF::SetFont('times', '', 13);
        $tbl = '
                        <table cellspacing="0" cellpadding="3" border="1">
                                <tr>
                                <th width="40px"  align="center"><strong>S.No</strong></th>
                                <th width="90px"  align="center"><strong>Code</strong></th>
                                <th width="380px"  align="center"><strong>Name</strong></th>
                                <th width="90px"  align="center"><strong>Signature</strong></th>
                                <th width="110px"  align="center"><strong>Amount</strong></th>
                                </tr>';
        $total_salary = 0;
        foreach ($stdi as $key => $val) {

            $tbl .= '<tr  style="text-align: left;">';
            $tbl .= '<td align="center">' . ++$key . '</td>';
            $tbl .= '<td align="center">' . $val->emp_code . '</td>';
            $tbl .= '<td align="center">' . $val->emp_name . '</td>';
            $tbl .= ' <td align="center">' . $val->emp_code . '</td>';
            $current_salary = $val->tot_gross_including_other_remu - $val->tot_ded;
            $total_salary += $current_salary;
            $tbl .= ' <td align="center">' . number_format($current_salary) . '</td>';
            $tbl .= '</tr>';
        }


        $tbl .= '<tr>';
        $tbl .= '<td align="center"></td>';
        $tbl .= '<td align="center"><strong></strong></td>';
        $tbl .= '<td align="center"><strong></strong></td>';
        $tbl .= '<td align="center"><strong>Total Amount</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($total_salary) . '</strong></td>';
        $tbl .= '</tr>';

        $tbl .= '</table>';


        PDF::SetXY(5, 35);
        PDF::writeHTML($tbl, true, false, false, false, '');

        PDF::Output('HU.pdf', 'I');
    }

    public function chequeListReport(Request $request)
    {

        $input = $request->all();
        $pdate = date('Y-M-d', strtotime($input['pdate']));
        //dd($input);
        $cash = DB::select("select * from NEW_WAL_HISTORY where payroll_date='" . $pdate . "' and  account_cat='CHEQUE'");

        //dd($cash);
        $stdi = [];
        foreach ($cash as $val) {
            $paydate = date('Y-M-d', strtotime($val->payroll_date));
            $results = DB::select("SELECT
    e.emp_name,
    h.emp_code,
    h.faculty_code,
    h.payroll_date,
    h.ACCOUNT_CAT,
    h.ACCOUNT_NO,
    h.APP_NATURE,
    h.STATUS,
    h.SALARY_CODE,
    h.basic,
    h.all_convey,
    h.all_hrent,
    h.all_medical,
    h.all_utility,
    h.all_other,
    h.all_dear,
    h.all_opp,
    h.all_senpost,
    h.ALL_ENTER,
    h.ALL_ORDERLY,
    h.ALL_PHD,
    (NVL(h.basic, 0) + NVL(h.all_medical, 0) + NVL(h.all_hrent, 0) + NVL(h.all_utility, 0) + NVL(h.all_other, 0) +
     NVL(h.all_dear, 0) + NVL(h.all_opp, 0) + NVL(h.all_senpost, 0) + NVL(h.ALL_ENTER, 0) + NVL(h.ALL_ORDERLY, 0) +
     NVL(h.ALL_PHD, 0)) AS gross,

    NVL(h.all_convey, 0) AS convience,
    NVL(h.all_transp, 0) AS communication,
    NVL(h.all_additional, 0) AS additional,
    NVL(h.house_rent_reimburs, 0) AS house_rent_reimb,
    NVL(h.transport_reimburs, 0) AS transport_reimburs,
    NVL(h.all_special_allowance, 0) AS all_special_allowance,
    NVL(h.all_other_fixed_allowance, 0) AS all_other_fixed_allowance,

    (NVL(h.all_convey, 0) + NVL(h.all_transp, 0) + NVL(h.all_additional, 0) + NVL(h.house_rent_reimburs, 0) +
     NVL(h.transport_reimburs, 0) + NVL(h.all_special_allowance, 0) + NVL(h.all_other_fixed_allowance, 0)) AS tot_constant_allow,

    (NVL(h.basic, 0) + NVL(h.all_medical, 0) + NVL(h.all_hrent, 0) + NVL(h.all_utility, 0) + NVL(h.all_other, 0) +
     NVL(h.all_dear, 0) + NVL(h.all_opp, 0)) +
    (NVL(h.all_convey, 0) + NVL(h.all_transp, 0) + NVL(h.all_additional, 0) + NVL(h.house_rent_reimburs, 0) +
     NVL(h.transport_reimburs, 0) + NVL(h.all_special_allowance, 0) + NVL(h.all_other_fixed_allowance, 0) +
     NVL(h.all_senpost, 0) + NVL(h.ALL_ENTER, 0) + NVL(h.ALL_ORDERLY, 0) + NVL(h.ALL_PHD, 0)) AS tot_gross,

    NVL(h.visiting, 0) AS visiting,
    NVL(h.examination, 0) AS examination,
    NVL(h.house_officers, 0) AS house_officers,
    NVL(h.fcps, 0) AS fcps,
    NVL(h.trainee, 0) AS stipend,
    NVL(h.daily_wages, 0) AS daily_wages,
    NVL(h.overtime, 0) AS overtime,
    NVL(h.transport_allowance, 0) AS transport_allowance,
    NVL(h.all_supp, 0) AS all_supp,
    NVL(h.increment_arrears, 0) AS increment_arrears,
    NVL(h.gratuity, 0) AS gratuity,
    NVL(h.leave_encashment, 0) AS leave_encashment,
    NVL(h.other_allowances, 0) AS other_allowances,

    (NVL(h.visiting, 0) + NVL(h.examination, 0) + NVL(h.house_officers, 0) + NVL(h.fcps, 0) + NVL(h.trainee, 0) +
     NVL(h.daily_wages, 0) + NVL(h.overtime, 0) + NVL(h.transport_allowance, 0) + NVL(h.all_supp, 0) +
     NVL(h.increment_arrears, 0) + NVL(h.gratuity, 0) + NVL(h.leave_encashment, 0) + NVL(h.other_allowances, 0)) AS tot_unpaid_salaries_other_remu,

    (NVL(h.visiting, 0) + NVL(h.examination, 0) + NVL(h.house_officers, 0) + NVL(h.fcps, 0) + NVL(h.trainee, 0) +
     NVL(h.daily_wages, 0) + NVL(h.overtime, 0) + NVL(h.transport_allowance, 0) + NVL(h.all_supp, 0) + NVL(h.increment_arrears, 0) +
     NVL(h.gratuity, 0) + NVL(h.leave_encashment, 0) + NVL(h.other_allowances, 0) + NVL(h.basic, 0) + NVL(h.all_medical, 0) +
     NVL(h.all_hrent, 0) + NVL(h.all_utility, 0) + NVL(h.all_other, 0) + NVL(h.all_dear, 0) + NVL(h.all_opp, 0)) +
    (NVL(h.all_convey, 0) + NVL(h.all_transp, 0) + NVL(h.all_additional, 0) + NVL(h.house_rent_reimburs, 0) +
     NVL(h.transport_reimburs, 0) + NVL(h.all_special_allowance, 0) + NVL(h.all_other_fixed_allowance, 0) + NVL(h.all_nonprac, 0) +
     NVL(h.all_senpost, 0) + NVL(h.ALL_ENTER, 0) + NVL(h.ALL_ORDERLY, 0) + NVL(h.ALL_PHD, 0)) AS tot_gross_including_other_remu,

    NVL(h.ded_itax, 0) AS ded_itax,
    NVL(h.ded_pf, 0) AS ded_pf,
    NVL(h.ded_loan, 0) AS ded_loan,
    NVL(h.ded_pfother, 0) AS ded_pfother,
    NVL(h.ded_ask, 0) AS ded_ask,
    NVL(h.ded_other_loan, 0) AS ded_other_loan,
    NVL(h.other_salary_deduction, 0) AS other_salary_deduction,
    NVL(h.ded_advsal, 0) AS ded_advsal,
    NVL(h.ded_lwop, 0) AS ded_lwop,
    NVL(h.ded_pick_drop, 0) AS ded_pick_drop,
    NVL(h.ded_tr, 0) AS ded_tr,
    NVL(h.ded_other, 0) AS ded_other,
    NVL(h.ded_medical, 0) AS ded_medical,

    (NVL(h.ded_itax, 0) + NVL(h.ded_pf, 0) + NVL(h.ded_loan, 0) + NVL(h.ded_pfother, 0) + NVL(h.ded_ask, 0) +
     NVL(h.ded_other_loan, 0) + NVL(h.other_salary_deduction, 0) + NVL(h.ded_advsal, 0) + NVL(h.ded_lwop, 0) +
     NVL(h.ded_pick_drop, 0) + NVL(h.ded_tr, 0) + NVL(h.ded_other, 0) + NVL(h.ded_medical, 0)) AS tot_ded

FROM
    NEW_WAL_HISTORY h
JOIN
    employees e
ON
    h.emp_code = e.emp_id
WHERE
    h.emp_code = '" . $val->emp_code . "'
    AND h.payroll_date = '" . $paydate . "'");

            $stdi = array_merge($stdi, $results);
        }

        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('BANK LIST');
        PDF::SetSubject('TCPDF Tutorial');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        //$userutl=url("https://ums.hamdard.edu.pk/public/assets/images/payslip-logo.jpg");
        $userutl = public_path('assets/images/payslip-logo.jpg');


        //$userutl="payslip-logo.jpg";
        PDF::Image($userutl, 48, 0, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
        PDF::SetXY(0, 0);
        // PDF::writeHTML('<img src="'.$userutl.'"  width="30px" height="30px">', true, false, false, false, '');
        //
        //        $image_file = 'images/Footerimage.jpg';


        PDF::SetFont('times', '', 18);
        PDF::Text(67, 3, "HAMDARD UNIVERSITY");

        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('times', '', 15);
        PDF::Text(66, 10, "A Project of Hamdard University");


        PDF::SetFont('times', '', 13);
        //        PDF::line(70,24,130,24);
        //PDF::Text(75, 18, "BANK LIST OF ".$input['faculty_code']);
        PDF::Text(75, 18, "CHEQUE LIST");

        PDF::SetFont('times', '', 13);
        //        PDF::line(70,24,130,24);
        PDF::Text(75, 24, "FOR THE MONTH OF " . date("d-M-Y", strtotime($input['pdate'])));

        PDF::SetFont('times', '', 10);
        //            PDF::line(62,30,138,30);
        PDF::Text(5, 5, "Date: " . date('d-M-Y'));

        //
        //        $style1 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //        PDF::line(5, 38, 205, 38, $style1);
        //
        //        $style2 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //        PDF::line(5, 50, 205, 50, $style2);

        //
        //        PDF::SetFont('times', 'B', 15);
        //        PDF::Text(10, 39, "Code");
        //
        //        PDF::SetFont('times', 'B', 15);
        //        PDF::Text(50, 39, "Name");
        //
        //        PDF::SetFont('times', 'B', 15);
        //        PDF::Text(120, 39, "Signature");
        //
        //        PDF::SetFont('times', 'B', 15);
        //        PDF::Text(180, 39, "Amount");
        //
        //        PDF::SetFont('times', 'B', 10);
        //        PDF::Text(5, 51, "Department             asasa ");
        //
        //
        //        PDF::SetFont('times', 'B', 10);
        //        PDF::Text(125, 45, "D.O.A");
        //
        //        PDF::SetFont('times', 'B', 10);
        //        PDF::Text(142, 45, "  asasasasasa ");
        //
        //        PDF::SetFont('times', 'B', 10);
        //        PDF::Text(125, 51, "Status");
        //
        //        PDF::SetFont('times', 'B', 10);
        //        PDF::Text(142, 51, " dadaadsas");
        //
        //        PDF::SetFont('times', 'B', 10);
        //        PDF::Text(164, 33, " ");



        //        PDF::SetLineStyle(array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0)));
        //        PDF::RoundedRect(5, 32, 200, 25, 0, '1111', '');
        //
        //        PDF::SetFont('times', 'B', 20);
        //        PDF::Text(65, 60, "Research Type :  ");
        //        $Research = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //        PDF::line(65, 69, 167, 69, 'research');
        //
        //        PDF::SetFont('times', 'B', 15);
        //        PDF::Text(88, 70, "Attributes");
        //
        //        //        PDF::SetFont('times','B', 15);
        //        PDF::Text(5, 78, "");
        //
        //
        //        PDF::SetFont('times', 'R', 10);
        //        $html='';
        //        $html .= '
        //   <tr>
        //   <td>1005211</td>
        //   <td>1005211</td>
        //   <td>1005211</td>
        //   <td>1005211</td>
        //   <td>1005211</td>
        //
        //
        //
        //</tr>
        //  ';
        //
        //        PDF::writeHTML($html, false, false, true, false, '');



        PDF::SetFont('times', '', 13);
        $tbl = '<table cellspacing="0" cellpadding="3" border="1">
                                <tr>
                                <th width="40px"  align="center"><strong>S.No</strong></th>
                                <th width="90px"  align="center"><strong>Code</strong></th>
                                <th width="380px"  align="center"><strong>Name</strong></th>
                                <th width="90px"  align="center"><strong>Faculty</strong></th>
                                <th width="110px"  align="center"><strong>Amount</strong></th>
                                </tr>';
        $total_salary = 0;
        foreach ($stdi as $key => $val) {

            $tbl .= '<tr  style="text-align: left;">';
            $tbl .= '<td align="center">' . ++$key . '</td>';
            $tbl .= '<td align="center">' . $val->emp_code . '</td>';
            $tbl .= '<td align="center">' . $val->emp_name . '</td>';
            $tbl .= ' <td align="center">' . $val->faculty_code . '</td>';
            $current_salary = $val->tot_gross_including_other_remu - $val->tot_ded;
            $total_salary += $current_salary;
            $tbl .= ' <td align="center">' . number_format($current_salary) . '</td>';
            $tbl .= '</tr>';
        }


        $tbl .= '<tr>';
        $tbl .= '<td align="center"></td>';
        $tbl .= '<td align="center"><strong></strong></td>';
        $tbl .= '<td align="center"><strong></strong></td>';
        $tbl .= '<td align="center"><strong>Total Amount</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($total_salary) . '</strong></td>';
        $tbl .= '</tr>';

        $tbl .= '</table>';



        PDF::SetXY(5, 35);
        PDF::writeHTML($tbl, false, false, false, false, '');

        PDF::Output('HU.pdf', 'I');
    }

    public function bankListReport(Request $request)
    {

        $input = $request->all();
        $pdate = date('Y-M-d', strtotime($input['pdate']));
        //dd($input['acc_cat']);
        //$bank_list=DB::select("select * from NEW_WAL_HISTORY where payroll_date='".$pdate."' and  account_cat='".$input['acc_cat']."' and bank_name='".$input['bank_name']."' ");
        $bank_list = DB::select("SELECT *
        FROM NEW_WAL_HISTORY n
        JOIN employees e ON n.emp_code = e.emp_id
        WHERE n.payroll_date = '" . $pdate . "'
        AND n.account_cat = '" . $input['acc_cat'] . "'
        AND n.bank_name = '" . $input['bank_name'] . "' order by e.emp_name");

        //dd($input);

        //dd($cash);
        $stdi = [];
        foreach ($bank_list as $val) {
            $paydate = date('Y-M-d', strtotime($val->payroll_date));
            $results = DB::select("SELECT
    e.emp_name,
    h.emp_code,
    h.faculty_code,
    h.payroll_date,
    h.ACCOUNT_CAT,
    h.ACCOUNT_NO,
    h.APP_NATURE,
    h.STATUS,
    h.SALARY_CODE,
    h.basic,
    h.all_convey,
    h.all_hrent,
    h.all_medical,
    h.all_utility,
    h.all_other,
    h.all_dear,
    h.all_opp,
    h.all_senpost,
    h.ALL_ENTER,
    h.ALL_ORDERLY,
    h.ALL_PHD,
    (NVL(h.basic, 0) + NVL(h.all_medical, 0) + NVL(h.all_hrent, 0) + NVL(h.all_utility, 0) + NVL(h.all_other, 0) +
     NVL(h.all_dear, 0) + NVL(h.all_opp, 0) + NVL(h.all_senpost, 0) + NVL(h.ALL_ENTER, 0) + NVL(h.ALL_ORDERLY, 0) +
     NVL(h.ALL_PHD, 0)) AS gross,

    NVL(h.all_convey, 0) AS convience,
    NVL(h.all_transp, 0) AS communication,
    NVL(h.all_additional, 0) AS additional,
    NVL(h.house_rent_reimburs, 0) AS house_rent_reimb,
    NVL(h.transport_reimburs, 0) AS transport_reimburs,
    NVL(h.all_special_allowance, 0) AS all_special_allowance,
    NVL(h.all_other_fixed_allowance, 0) AS all_other_fixed_allowance,

    (NVL(h.all_convey, 0) + NVL(h.all_transp, 0) + NVL(h.all_additional, 0) + NVL(h.house_rent_reimburs, 0) +
     NVL(h.transport_reimburs, 0) + NVL(h.all_special_allowance, 0) + NVL(h.all_other_fixed_allowance, 0)) AS tot_constant_allow,

    (NVL(h.basic, 0) + NVL(h.all_medical, 0) + NVL(h.all_hrent, 0) + NVL(h.all_utility, 0) + NVL(h.all_other, 0) +
     NVL(h.all_dear, 0) + NVL(h.all_opp, 0)) +
    (NVL(h.all_convey, 0) + NVL(h.all_transp, 0) + NVL(h.all_additional, 0) + NVL(h.house_rent_reimburs, 0) +
     NVL(h.transport_reimburs, 0) + NVL(h.all_special_allowance, 0) + NVL(h.all_other_fixed_allowance, 0) +
     NVL(h.all_senpost, 0) + NVL(h.ALL_ENTER, 0) + NVL(h.ALL_ORDERLY, 0) + NVL(h.ALL_PHD, 0)) AS tot_gross,

    NVL(h.visiting, 0) AS visiting,
    NVL(h.examination, 0) AS examination,
    NVL(h.house_officers, 0) AS house_officers,
    NVL(h.fcps, 0) AS fcps,
    NVL(h.trainee, 0) AS stipend,
    NVL(h.daily_wages, 0) AS daily_wages,
    NVL(h.overtime, 0) AS overtime,
    NVL(h.transport_allowance, 0) AS transport_allowance,
    NVL(h.all_supp, 0) AS all_supp,
    NVL(h.increment_arrears, 0) AS increment_arrears,
    NVL(h.gratuity, 0) AS gratuity,
    NVL(h.leave_encashment, 0) AS leave_encashment,
    NVL(h.other_allowances, 0) AS other_allowances,

    (NVL(h.visiting, 0) + NVL(h.examination, 0) + NVL(h.house_officers, 0) + NVL(h.fcps, 0) + NVL(h.trainee, 0) +
     NVL(h.daily_wages, 0) + NVL(h.overtime, 0) + NVL(h.transport_allowance, 0) + NVL(h.all_supp, 0) +
     NVL(h.increment_arrears, 0) + NVL(h.gratuity, 0) + NVL(h.leave_encashment, 0) + NVL(h.other_allowances, 0)) AS tot_unpaid_salaries_other_remu,

    (NVL(h.visiting, 0) + NVL(h.examination, 0) + NVL(h.house_officers, 0) + NVL(h.fcps, 0) + NVL(h.trainee, 0) +
     NVL(h.daily_wages, 0) + NVL(h.overtime, 0) + NVL(h.transport_allowance, 0) + NVL(h.all_supp, 0) + NVL(h.increment_arrears, 0) +
     NVL(h.gratuity, 0) + NVL(h.leave_encashment, 0) + NVL(h.other_allowances, 0) + NVL(h.basic, 0) + NVL(h.all_medical, 0) +
     NVL(h.all_hrent, 0) + NVL(h.all_utility, 0) + NVL(h.all_other, 0) + NVL(h.all_dear, 0) + NVL(h.all_opp, 0)) +
    (NVL(h.all_convey, 0) + NVL(h.all_transp, 0) + NVL(h.all_additional, 0) + NVL(h.house_rent_reimburs, 0) +
     NVL(h.transport_reimburs, 0) + NVL(h.all_special_allowance, 0) + NVL(h.all_other_fixed_allowance, 0) + NVL(h.all_nonprac, 0) +
     NVL(h.all_senpost, 0) + NVL(h.ALL_ENTER, 0) + NVL(h.ALL_ORDERLY, 0) + NVL(h.ALL_PHD, 0)) AS tot_gross_including_other_remu,

    NVL(h.ded_itax, 0) AS ded_itax,
    NVL(h.ded_pf, 0) AS ded_pf,
    NVL(h.ded_loan, 0) AS ded_loan,
    NVL(h.ded_pfother, 0) AS ded_pfother,
    NVL(h.ded_ask, 0) AS ded_ask,
    NVL(h.ded_other_loan, 0) AS ded_other_loan,
    NVL(h.other_salary_deduction, 0) AS other_salary_deduction,
    NVL(h.ded_advsal, 0) AS ded_advsal,
    NVL(h.ded_lwop, 0) AS ded_lwop,
    NVL(h.ded_pick_drop, 0) AS ded_pick_drop,
    NVL(h.ded_tr, 0) AS ded_tr,
    NVL(h.ded_other, 0) AS ded_other,
    NVL(h.ded_medical, 0) AS ded_medical,

    (NVL(h.ded_itax, 0) + NVL(h.ded_pf, 0) + NVL(h.ded_loan, 0) + NVL(h.ded_pfother, 0) + NVL(h.ded_ask, 0) +
     NVL(h.ded_other_loan, 0) + NVL(h.other_salary_deduction, 0) + NVL(h.ded_advsal, 0) + NVL(h.ded_lwop, 0) +
     NVL(h.ded_pick_drop, 0) + NVL(h.ded_tr, 0) + NVL(h.ded_other, 0) + NVL(h.ded_medical, 0)) AS tot_ded

FROM
    NEW_WAL_HISTORY h
JOIN
    employees e
ON
    h.emp_code = e.emp_id
WHERE
    h.emp_code = '" . $val->emp_code . "'
    AND h.payroll_date = '" . $paydate . "'");

            $stdi = array_merge($stdi, $results);
        }

        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('BANK LIST');
        PDF::SetSubject('TCPDF Tutorial');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        //$userutl=url("https://ums.hamdard.edu.pk/public/assets/images/payslip-logo.jpg");
        $userutl = public_path('assets/images/payslip-logo.jpg');


        //$userutl="payslip-logo.jpg";
        PDF::Image($userutl, 48, 0, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
        PDF::SetXY(0, 0);
        // PDF::writeHTML('<img src="'.$userutl.'"  width="30px" height="30px">', true, false, false, false, '');
        //
        //        $image_file = 'images/Footerimage.jpg';


        PDF::SetFont('times', '', 18);
        PDF::Text(67, 3, "HAMDARD UNIVERSITY");

        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('times', '', 15);
        PDF::Text(66, 10, "A Project of Hamdard University");


        PDF::SetFont('times', '', 13);
        //        PDF::line(70,24,130,24);
        //PDF::Text(75, 18, "BANK LIST OF ".$input['faculty_code']);
        PDF::Text(75, 18, "BANK LIST OF " . $input['bank_name'] . " - " . $input['acc_cat'] . " ACCOUNT");

        PDF::SetFont('times', '', 13);
        //        PDF::line(70,24,130,24);
        PDF::Text(75, 24, "FOR THE MONTH OF " . date("d-M-Y", strtotime($input['pdate'])));

        PDF::SetFont('times', '', 10);
        //            PDF::line(62,30,138,30);
        PDF::Text(5, 5, "Date: " . date('d-M-Y'));

        //
        //        $style1 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //        PDF::line(5, 38, 205, 38, $style1);
        //
        //        $style2 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //        PDF::line(5, 50, 205, 50, $style2);

        //
        //        PDF::SetFont('times', 'B', 15);
        //        PDF::Text(10, 39, "Code");
        //
        //        PDF::SetFont('times', 'B', 15);
        //        PDF::Text(50, 39, "Name");
        //
        //        PDF::SetFont('times', 'B', 15);
        //        PDF::Text(120, 39, "Signature");
        //
        //        PDF::SetFont('times', 'B', 15);
        //        PDF::Text(180, 39, "Amount");
        //
        //        PDF::SetFont('times', 'B', 10);
        //        PDF::Text(5, 51, "Department             asasa ");
        //
        //
        //        PDF::SetFont('times', 'B', 10);
        //        PDF::Text(125, 45, "D.O.A");
        //
        //        PDF::SetFont('times', 'B', 10);
        //        PDF::Text(142, 45, "  asasasasasa ");
        //
        //        PDF::SetFont('times', 'B', 10);
        //        PDF::Text(125, 51, "Status");
        //
        //        PDF::SetFont('times', 'B', 10);
        //        PDF::Text(142, 51, " dadaadsas");
        //
        //        PDF::SetFont('times', 'B', 10);
        //        PDF::Text(164, 33, " ");



        //        PDF::SetLineStyle(array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0)));
        //        PDF::RoundedRect(5, 32, 200, 25, 0, '1111', '');
        //
        //        PDF::SetFont('times', 'B', 20);
        //        PDF::Text(65, 60, "Research Type :  ");
        //        $Research = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //        PDF::line(65, 69, 167, 69, 'research');
        //
        //        PDF::SetFont('times', 'B', 15);
        //        PDF::Text(88, 70, "Attributes");
        //
        //        //        PDF::SetFont('times','B', 15);
        //        PDF::Text(5, 78, "");
        //
        //
        //        PDF::SetFont('times', 'R', 10);
        //        $html='';
        //        $html .= '
        //   <tr>
        //   <td>1005211</td>
        //   <td>1005211</td>
        //   <td>1005211</td>
        //   <td>1005211</td>
        //   <td>1005211</td>
        //
        //
        //
        //</tr>
        //  ';
        //
        //        PDF::writeHTML($html, false, false, true, false, '');



        PDF::SetFont('times', '', 11);
        $tbl = '<table cellspacing="0" cellpadding="3" border="1">
                                <tr>
                                <th width="40px"  align="center"><strong>S.No</strong></th>
                                <th width="90px"  align="center"><strong>Code</strong></th>
                                <th width="290px"  align="center"><strong>Name</strong></th>
                                <th width="200px"  align="center"><strong>ACCOUNT NO</strong></th>
                                <th width="100px"  align="center"><strong>Amount</strong></th>
                                </tr>';
        $total_salary = 0;
        foreach ($stdi as $key => $val) {

            $tbl .= '<tr  style="text-align: left;">';
            $tbl .= '<td align="center">' . ++$key . '</td>';
            $tbl .= '<td align="center">' . $val->emp_code . '</td>';
            $tbl .= '<td align="center">' . $val->emp_name . '</td>';
            $tbl .= ' <td align="center">' . $val->account_no . '</td>';
            $current_salary = $val->tot_gross_including_other_remu - $val->tot_ded;
            $total_salary += $current_salary;
            $tbl .= ' <td align="center">' . number_format($current_salary) . '</td>';
            $tbl .= '</tr>';
        }


        $tbl .= '<tr>';
        $tbl .= '<td align="center"></td>';
        $tbl .= '<td align="center"><strong></strong></td>';
        $tbl .= '<td align="center"><strong></strong></td>';
        $tbl .= '<td align="center"><strong>Total Amount</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($total_salary) . '</strong></td>';
        $tbl .= '</tr>';

        $tbl .= '</table>';



        PDF::SetXY(5, 35);
        PDF::writeHTML($tbl, false, false, false, false, '');

        PDF::Output('HU.pdf', 'I');
    }



    public function advSalaryPFReport(Request $request)
    {

        $input = $request->all();
        //dd($input);
        $pdate = date('Y-M-d', strtotime($input['pdate']));
        //dd($input['acc_cat']);
        //$bank_list=DB::select("select * from NEW_WAL_HISTORY where payroll_date='".$pdate."' and  account_cat='".$input['acc_cat']."' and bank_name='".$input['bank_name']."' ");
        //        $bank_list=DB::select("SELECT *
        //        FROM NEW_WAL_HISTORY n
        //        JOIN employees e ON n.emp_code = e.emp_id
        //        WHERE n.payroll_date = '".$pdate."'
        //        AND n.account_cat = '".$input['acc_cat']."'
        //        AND n.bank_name = '".$input['bank_name']."' order by e.emp_name");
        //
        //        //dd($input);
        //
        ////dd($cash);
        //        $stdi = [];
        //        foreach ($bank_list as $val){
        //            $paydate=date('Y-M-d',strtotime($val->payroll_date));
        //            $results = DB::select("SELECT
        //    e.emp_name,
        //    h.emp_code,
        //    h.faculty_code,
        //    h.payroll_date,
        //    h.ACCOUNT_CAT,
        //    h.ACCOUNT_NO,
        //    h.APP_NATURE,
        //    h.STATUS,
        //    h.SALARY_CODE,
        //    h.basic,
        //    h.all_convey,
        //    h.all_hrent,
        //    h.all_medical,
        //    h.all_utility,
        //    h.all_other,
        //    h.all_dear,
        //    h.all_opp,
        //    h.all_senpost,
        //    h.ALL_ENTER,
        //    h.ALL_ORDERLY,
        //    h.ALL_PHD,
        //    (NVL(h.basic, 0) + NVL(h.all_medical, 0) + NVL(h.all_hrent, 0) + NVL(h.all_utility, 0) + NVL(h.all_other, 0) +
        //     NVL(h.all_dear, 0) + NVL(h.all_opp, 0) + NVL(h.all_senpost, 0) + NVL(h.ALL_ENTER, 0) + NVL(h.ALL_ORDERLY, 0) +
        //     NVL(h.ALL_PHD, 0)) AS gross,
        //
        //    NVL(h.all_convey, 0) AS convience,
        //    NVL(h.all_transp, 0) AS communication,
        //    NVL(h.all_additional, 0) AS additional,
        //    NVL(h.house_rent_reimburs, 0) AS house_rent_reimb,
        //    NVL(h.transport_reimburs, 0) AS transport_reimburs,
        //    NVL(h.all_special_allowance, 0) AS all_special_allowance,
        //    NVL(h.all_other_fixed_allowance, 0) AS all_other_fixed_allowance,
        //
        //    (NVL(h.all_convey, 0) + NVL(h.all_transp, 0) + NVL(h.all_additional, 0) + NVL(h.house_rent_reimburs, 0) +
        //     NVL(h.transport_reimburs, 0) + NVL(h.all_special_allowance, 0) + NVL(h.all_other_fixed_allowance, 0)) AS tot_constant_allow,
        //
        //    (NVL(h.basic, 0) + NVL(h.all_medical, 0) + NVL(h.all_hrent, 0) + NVL(h.all_utility, 0) + NVL(h.all_other, 0) +
        //     NVL(h.all_dear, 0) + NVL(h.all_opp, 0)) +
        //    (NVL(h.all_convey, 0) + NVL(h.all_transp, 0) + NVL(h.all_additional, 0) + NVL(h.house_rent_reimburs, 0) +
        //     NVL(h.transport_reimburs, 0) + NVL(h.all_special_allowance, 0) + NVL(h.all_other_fixed_allowance, 0) +
        //     NVL(h.all_senpost, 0) + NVL(h.ALL_ENTER, 0) + NVL(h.ALL_ORDERLY, 0) + NVL(h.ALL_PHD, 0)) AS tot_gross,
        //
        //    NVL(h.visiting, 0) AS visiting,
        //    NVL(h.examination, 0) AS examination,
        //    NVL(h.house_officers, 0) AS house_officers,
        //    NVL(h.fcps, 0) AS fcps,
        //    NVL(h.trainee, 0) AS stipend,
        //    NVL(h.daily_wages, 0) AS daily_wages,
        //    NVL(h.overtime, 0) AS overtime,
        //    NVL(h.transport_allowance, 0) AS transport_allowance,
        //    NVL(h.all_supp, 0) AS all_supp,
        //    NVL(h.increment_arrears, 0) AS increment_arrears,
        //    NVL(h.gratuity, 0) AS gratuity,
        //    NVL(h.leave_encashment, 0) AS leave_encashment,
        //    NVL(h.other_allowances, 0) AS other_allowances,
        //
        //    (NVL(h.visiting, 0) + NVL(h.examination, 0) + NVL(h.house_officers, 0) + NVL(h.fcps, 0) + NVL(h.trainee, 0) +
        //     NVL(h.daily_wages, 0) + NVL(h.overtime, 0) + NVL(h.transport_allowance, 0) + NVL(h.all_supp, 0) +
        //     NVL(h.increment_arrears, 0) + NVL(h.gratuity, 0) + NVL(h.leave_encashment, 0) + NVL(h.other_allowances, 0)) AS tot_unpaid_salaries_other_remu,
        //
        //    (NVL(h.visiting, 0) + NVL(h.examination, 0) + NVL(h.house_officers, 0) + NVL(h.fcps, 0) + NVL(h.trainee, 0) +
        //     NVL(h.daily_wages, 0) + NVL(h.overtime, 0) + NVL(h.transport_allowance, 0) + NVL(h.all_supp, 0) + NVL(h.increment_arrears, 0) +
        //     NVL(h.gratuity, 0) + NVL(h.leave_encashment, 0) + NVL(h.other_allowances, 0) + NVL(h.basic, 0) + NVL(h.all_medical, 0) +
        //     NVL(h.all_hrent, 0) + NVL(h.all_utility, 0) + NVL(h.all_other, 0) + NVL(h.all_dear, 0) + NVL(h.all_opp, 0)) +
        //    (NVL(h.all_convey, 0) + NVL(h.all_transp, 0) + NVL(h.all_additional, 0) + NVL(h.house_rent_reimburs, 0) +
        //     NVL(h.transport_reimburs, 0) + NVL(h.all_special_allowance, 0) + NVL(h.all_other_fixed_allowance, 0) + NVL(h.all_nonprac, 0) +
        //     NVL(h.all_senpost, 0) + NVL(h.ALL_ENTER, 0) + NVL(h.ALL_ORDERLY, 0) + NVL(h.ALL_PHD, 0)) AS tot_gross_including_other_remu,
        //
        //    NVL(h.ded_itax, 0) AS ded_itax,
        //    NVL(h.ded_pf, 0) AS ded_pf,
        //    NVL(h.ded_loan, 0) AS ded_loan,
        //    NVL(h.ded_pfother, 0) AS ded_pfother,
        //    NVL(h.ded_ask, 0) AS ded_ask,
        //    NVL(h.ded_other_loan, 0) AS ded_other_loan,
        //    NVL(h.other_salary_deduction, 0) AS other_salary_deduction,
        //    NVL(h.ded_advsal, 0) AS ded_advsal,
        //    NVL(h.ded_lwop, 0) AS ded_lwop,
        //    NVL(h.ded_pick_drop, 0) AS ded_pick_drop,
        //    NVL(h.ded_tr, 0) AS ded_tr,
        //    NVL(h.ded_other, 0) AS ded_other,
        //    NVL(h.ded_medical, 0) AS ded_medical,
        //
        //    (NVL(h.ded_itax, 0) + NVL(h.ded_pf, 0) + NVL(h.ded_loan, 0) + NVL(h.ded_pfother, 0) + NVL(h.ded_ask, 0) +
        //     NVL(h.ded_other_loan, 0) + NVL(h.other_salary_deduction, 0) + NVL(h.ded_advsal, 0) + NVL(h.ded_lwop, 0) +
        //     NVL(h.ded_pick_drop, 0) + NVL(h.ded_tr, 0) + NVL(h.ded_other, 0) + NVL(h.ded_medical, 0)) AS tot_ded
        //
        //FROM
        //    NEW_WAL_HISTORY h
        //JOIN
        //    employees e
        //ON
        //    h.emp_code = e.emp_id
        //WHERE
        //    h.emp_code = '" . $val->emp_code . "'
        //    AND h.payroll_date = '".$paydate."'");
        //
        //            $stdi = array_merge($stdi, $results);
        //        }

        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('BANK LIST');
        PDF::SetSubject('TCPDF Tutorial');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // ---------------------------------------------------------
        PDF::SetPageOrientation('L');
        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        //$userutl=url("https://ums.hamdard.edu.pk/public/assets/images/payslip-logo.jpg");
        $userutl = public_path('assets/images/payslip-logo.jpg');


        //$userutl="payslip-logo.jpg";
        PDF::Image($userutl, 48, 0, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
        PDF::SetXY(0, 0);
        // PDF::writeHTML('<img src="'.$userutl.'"  width="30px" height="30px">', true, false, false, false, '');
        //
        //        $image_file = 'images/Footerimage.jpg';


        PDF::SetFont('times', '', 18);
        PDF::Text(67, 3, "HAMDARD UNIVERSITY");

        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('times', '', 15);
        PDF::Text(66, 10, "A Project of Hamdard University");


        PDF::SetFont('times', '', 13);
        //        PDF::line(70,24,130,24);
        //PDF::Text(75, 18, "BANK LIST OF ".$input['faculty_code']);
        PDF::Text(75, 18, "OHTER LOAN ADJUSTMENT FOR THE MONTH OF JUL-2024");

        PDF::SetFont('times', '', 13);
        //        PDF::line(70,24,130,24);
        PDF::Text(75, 24, "FOR THE MONTH OF " . date("d-M-Y", strtotime($input['pdate'])));

        PDF::SetFont('times', '', 10);
        //            PDF::line(62,30,138,30);
        PDF::Text(5, 5, "Date: " . date('d-M-Y'));

        //
        //        $style1 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //        PDF::line(5, 38, 205, 38, $style1);
        //
        //        $style2 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //        PDF::line(5, 50, 205, 50, $style2);

        //
        //        PDF::SetFont('times', 'B', 15);
        //        PDF::Text(10, 39, "Code");
        //
        //        PDF::SetFont('times', 'B', 15);
        //        PDF::Text(50, 39, "Name");
        //
        //        PDF::SetFont('times', 'B', 15);
        //        PDF::Text(120, 39, "Signature");
        //
        //        PDF::SetFont('times', 'B', 15);
        //        PDF::Text(180, 39, "Amount");
        //
        //        PDF::SetFont('times', 'B', 10);
        //        PDF::Text(5, 51, "Department             asasa ");
        //
        //
        //        PDF::SetFont('times', 'B', 10);
        //        PDF::Text(125, 45, "D.O.A");
        //
        //        PDF::SetFont('times', 'B', 10);
        //        PDF::Text(142, 45, "  asasasasasa ");
        //
        //        PDF::SetFont('times', 'B', 10);
        //        PDF::Text(125, 51, "Status");
        //
        //        PDF::SetFont('times', 'B', 10);
        //        PDF::Text(142, 51, " dadaadsas");
        //
        //        PDF::SetFont('times', 'B', 10);
        //        PDF::Text(164, 33, " ");



        //        PDF::SetLineStyle(array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0)));
        //        PDF::RoundedRect(5, 32, 200, 25, 0, '1111', '');
        //
        //        PDF::SetFont('times', 'B', 20);
        //        PDF::Text(65, 60, "Research Type :  ");
        //        $Research = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //        PDF::line(65, 69, 167, 69, 'research');
        //
        //        PDF::SetFont('times', 'B', 15);
        //        PDF::Text(88, 70, "Attributes");
        //
        //        //        PDF::SetFont('times','B', 15);
        //        PDF::Text(5, 78, "");
        //
        //
        //        PDF::SetFont('times', 'R', 10);
        //        $html='';
        //        $html .= '
        //   <tr>
        //   <td>1005211</td>
        //   <td>1005211</td>
        //   <td>1005211</td>
        //   <td>1005211</td>
        //   <td>1005211</td>
        //
        //
        //
        //</tr>
        //  ';
        //
        //        PDF::writeHTML($html, false, false, true, false, '');



        PDF::SetFont('times', '', 9);
        $tbl = '<table border="1" cellpadding="4" cellspacing="0">
    <tr>
        <th rowspan="2" width="80" align="center">Code</th>
        <th rowspan="2" width="150" align="center">Name of Employee</th>
        <th colspan="3" align="center">ADVANCE</th>
        <th rowspan="2" width="100" align="center">Amt. Adj. upto Last Mnth</th>
        <th rowspan="2" width="100" align="center">Opening Balance</th>
        <th rowspan="2" width="100" align="center">Curr. Mnth Adjustment</th>
        <th rowspan="2" width="100" align="center">Closing Balance</th>
        <th rowspan="2" width="100" align="center">Rem. Install.</th>
    </tr>
    <tr>
        <th width="100" align="center">Date</th>
        <th width="100" align="center">Amount</th>
        <th width="95" align="center">Installment</th>
    </tr>';

        // Add the title row
        $tbl .= '<tr>
    <td colspan="10" align="center"><strong>FOP</strong></td>
</tr>';

        // Add the rows with employee data
        $tbl .= '
<tr>
    <td align="center">10012</td>
    <td>SYED KAMRAN ALI</td>
    <td align="center">01-JUL-24</td>
    <td align="right">60,000</td>
    <td align="right">60,000</td>
    <td align="right">0</td>
    <td align="right">60,000</td>
    <td align="right">60,000</td>
    <td align="right">0</td>
    <td align="right">0</td>
</tr>
<tr>
    <td align="center">10362</td>
    <td>MUHAMMAD ABID RAFI</td>
    <td align="center">01-JUL-24</td>
    <td align="right">54,000</td>
    <td align="right">54,000</td>
    <td align="right">0</td>
    <td align="right">54,000</td>
    <td align="right">54,000</td>
    <td align="right">0</td>
    <td align="right">0</td>
</tr>
<tr>
    <td align="center">1001077</td>
    <td>RAHIM BUX</td>
    <td align="center">01-JUN-24</td>
    <td align="right">30,000</td>
    <td align="right">15,000</td>
    <td align="right">14,699</td>
    <td align="right">15,301</td>
    <td align="right">15,000</td>
    <td align="right">301</td>
    <td align="right">0</td>
</tr>
<tr>
    <td align="center">1003683</td>
    <td>FAREEHA IMTIAZ</td>
    <td align="center">01-JUL-24</td>
    <td align="right">415</td>
    <td align="right">415</td>
    <td align="right">0</td>
    <td align="right">415</td>
    <td align="right">415</td>
    <td align="right">0</td>
    <td align="right">0</td>
</tr>
<tr>
    <td align="center">1004578</td>
    <td>MUHAMMAD ZOHAIB KHAN</td>
    <td align="center">01-JUL-24</td>
    <td align="right">86,000</td>
    <td align="right">86,000</td>
    <td align="right">0</td>
    <td align="right">86,000</td>
    <td align="right">86,000</td>
    <td align="right">0</td>
    <td align="right">0</td>
</tr>
<tr>
    <td align="center">1004880</td>
    <td>SHAHERYAR AHMED KHAN</td>
    <td align="center">01-JUL-24</td>
    <td align="right">256</td>
    <td align="right">256</td>
    <td align="right">0</td>
    <td align="right">256</td>
    <td align="right">256</td>
    <td align="right">0</td>
    <td align="right">0</td>
</tr>
<tr>
    <td align="center">1005499</td>
    <td>FARAZ MAHBOOB</td>
    <td align="center">01-JUL-24</td>
    <td align="right">17,000</td>
    <td align="right">17,000</td>
    <td align="right">0</td>
    <td align="right">17,000</td>
    <td align="right">17,000</td>
    <td align="right">0</td>
    <td align="right">0</td>
</tr>';

        // Close the table
        $tbl .= '</table>';



        //        $total_salary = 0;
        //        foreach ($stdi as $key => $val) {
        //
        //            $tbl .= '<tr  style="text-align: left;">';
        //            $tbl .= '<td align="center">'.++$key.'</td>';
        //            $tbl .= '<td align="center">'.$val->emp_code.'</td>';
        //            $tbl .= '<td align="center">'.$val->emp_name.'</td>';
        //            $tbl .= ' <td align="center">'.$val->account_no.'</td>';
        //            $current_salary = $val->tot_gross_including_other_remu - $val->tot_ded;
        //            $total_salary+=$current_salary;
        //            $tbl .= ' <td align="center">'.number_format($current_salary).'</td>';
        //            $tbl .= '</tr>';
        //        }


        //        $tbl .= '<tr>';
        //        $tbl .= '<td align="center"></td>';
        //        $tbl .= '<td align="center"><strong></strong></td>';
        //        $tbl .= '<td align="center"><strong></strong></td>';
        //        $tbl .= '<td align="center"><strong>Total Amount</strong></td>';
        //        $tbl .= '<td align="center"><strong>'.number_format($total_salary).'</strong></td>';
        //        $tbl .='</tr>';

        //$tbl .= '</table>';



        PDF::SetXY(5, 35);
        PDF::writeHTML($tbl, false, false, false, false, '');

        PDF::Output('HU.pdf', 'I');
    }


    public function advSalaryGuaranterDetailsReport(Request $request)
    {

        $input = $request->all();
        //dd($input);
        $pdate = date('Y-M-d', strtotime($input['pdate']));
        //dd($input['acc_cat']);
        //$bank_list=DB::select("select * from NEW_WAL_HISTORY where payroll_date='".$pdate."' and  account_cat='".$input['acc_cat']."' and bank_name='".$input['bank_name']."' ");
        //        $bank_list=DB::select("SELECT *
        //        FROM NEW_WAL_HISTORY n
        //        JOIN employees e ON n.emp_code = e.emp_id
        //        WHERE n.payroll_date = '".$pdate."'
        //        AND n.account_cat = '".$input['acc_cat']."'
        //        AND n.bank_name = '".$input['bank_name']."' order by e.emp_name");
        //
        //        //dd($input);


        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('BANK LIST');
        PDF::SetSubject('TCPDF Tutorial');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // ---------------------------------------------------------
        PDF::SetPageOrientation('L');
        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        //$userutl=url("https://ums.hamdard.edu.pk/public/assets/images/payslip-logo.jpg");
        $userutl = public_path('assets/images/payslip-logo.jpg');


        //$userutl="payslip-logo.jpg";
        PDF::Image($userutl, 48, 0, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
        PDF::SetXY(0, 0);
        // PDF::writeHTML('<img src="'.$userutl.'"  width="30px" height="30px">', true, false, false, false, '');
        //
        //        $image_file = 'images/Footerimage.jpg';


        PDF::SetFont('times', '', 18);
        PDF::Text(67, 3, "HAMDARD UNIVERSITY");

        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('times', '', 15);
        PDF::Text(66, 10, "A Project of Hamdard University");


        PDF::SetFont('times', '', 13);
        //        PDF::line(70,24,130,24);
        //PDF::Text(75, 18, "BANK LIST OF ".$input['faculty_code']);
        PDF::Text(75, 18, "OHTER LOAN ADJUSTMENT FOR THE MONTH OF JUL-2024");

        PDF::SetFont('times', '', 13);
        //        PDF::line(70,24,130,24);
        PDF::Text(75, 24, "FOR THE MONTH OF " . date("d-M-Y", strtotime($input['pdate'])));

        PDF::SetFont('times', '', 10);
        //            PDF::line(62,30,138,30);
        PDF::Text(5, 5, "Date: " . date('d-M-Y'));

        //
        //        $style1 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //        PDF::line(5, 38, 205, 38, $style1);
        //
        //        $style2 = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //        PDF::line(5, 50, 205, 50, $style2);

        //
        //        PDF::SetFont('times', 'B', 15);
        //        PDF::Text(10, 39, "Code");
        //
        //        PDF::SetFont('times', 'B', 15);
        //        PDF::Text(50, 39, "Name");
        //
        //        PDF::SetFont('times', 'B', 15);
        //        PDF::Text(120, 39, "Signature");
        //
        //        PDF::SetFont('times', 'B', 15);
        //        PDF::Text(180, 39, "Amount");
        //
        //        PDF::SetFont('times', 'B', 10);
        //        PDF::Text(5, 51, "Department             asasa ");
        //
        //
        //        PDF::SetFont('times', 'B', 10);
        //        PDF::Text(125, 45, "D.O.A");
        //
        //        PDF::SetFont('times', 'B', 10);
        //        PDF::Text(142, 45, "  asasasasasa ");
        //
        //        PDF::SetFont('times', 'B', 10);
        //        PDF::Text(125, 51, "Status");
        //
        //        PDF::SetFont('times', 'B', 10);
        //        PDF::Text(142, 51, " dadaadsas");
        //
        //        PDF::SetFont('times', 'B', 10);
        //        PDF::Text(164, 33, " ");



        //        PDF::SetLineStyle(array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0)));
        //        PDF::RoundedRect(5, 32, 200, 25, 0, '1111', '');
        //
        //        PDF::SetFont('times', 'B', 20);
        //        PDF::Text(65, 60, "Research Type :  ");
        //        $Research = array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //        PDF::line(65, 69, 167, 69, 'research');
        //
        //        PDF::SetFont('times', 'B', 15);
        //        PDF::Text(88, 70, "Attributes");
        //
        //        //        PDF::SetFont('times','B', 15);
        //        PDF::Text(5, 78, "");
        //
        //
        //        PDF::SetFont('times', 'R', 10);
        //        $html='';
        //        $html .= '
        //   <tr>
        //   <td>1005211</td>
        //   <td>1005211</td>
        //   <td>1005211</td>
        //   <td>1005211</td>
        //   <td>1005211</td>
        //
        //
        //
        //</tr>
        //  ';
        //
        //        PDF::writeHTML($html, false, false, true, false, '');



        PDF::SetFont('times', '', 11);
        $tbl = '<table cellspacing="0" cellpadding="3" border="1">
                                <tr>
                                <th width="40px"  align="center"><strong>S.No</strong></th>
                                <th width="90px"  align="center"><strong>Code</strong></th>
                                <th width="300px"  align="center"><strong>Name</strong></th>
                                <th width="80px"  align="center"><strong>Adv Date</strong></th>
                                <th width="70px"  align="center"><strong>Adv Amt</strong></th>
                                <th width="70px"  align="center"><strong>Adv Installment</strong></th>
                                <th width="70px"  align="center"><strong>Adv.Adj.UPTO Last Month</strong></th>
                                <th width="70px"  align="center"><strong>Opening Balance</strong></th>
                                <th width="70px"  align="center"><strong>Curr Month Adj</strong></th>
                                <th width="70px"  align="center"><strong>Closing Balance</strong></th>
                                <th width="70px"  align="center"><strong>Rem. Install</strong></th>
                                </tr>';






        //        $total_salary = 0;
        //        foreach ($stdi as $key => $val) {
        //
        //            $tbl .= '<tr  style="text-align: left;">';
        //            $tbl .= '<td align="center">'.++$key.'</td>';
        //            $tbl .= '<td align="center">'.$val->emp_code.'</td>';
        //            $tbl .= '<td align="center">'.$val->emp_name.'</td>';
        //            $tbl .= ' <td align="center">'.$val->account_no.'</td>';
        //            $current_salary = $val->tot_gross_including_other_remu - $val->tot_ded;
        //            $total_salary+=$current_salary;
        //            $tbl .= ' <td align="center">'.number_format($current_salary).'</td>';
        //            $tbl .= '</tr>';
        //        }


        //        $tbl .= '<tr>';
        //        $tbl .= '<td align="center"></td>';
        //        $tbl .= '<td align="center"><strong></strong></td>';
        //        $tbl .= '<td align="center"><strong></strong></td>';
        //        $tbl .= '<td align="center"><strong>Total Amount</strong></td>';
        //        $tbl .= '<td align="center"><strong>'.number_format($total_salary).'</strong></td>';
        //        $tbl .='</tr>';

        $tbl .= '</table>';



        PDF::SetXY(5, 35);
        PDF::writeHTML($tbl, false, false, false, false, '');

        PDF::Output('HU.pdf', 'I');
    }


    public function historyIndividualEmp(Request $request)
    {
        $input = $request->all();
        //dd($input['from_date']);

        $report_reader = DB::select("SELECT * FROM (
    SELECT DISTINCT h.emp_code, e.emp_name, h.app_nature,d.designation,de.department_name, h.status, e.grade, h.faculty_code, h.joining_date, h.payroll_date
    FROM new_wal_history h, employees e,emp_designation d , departments de
    WHERE e.emp_id = h.emp_code
    and e.designation_id=d.designation_id
    and de.department_id=e.department_id
    AND h.emp_code = '1005211'
    ORDER BY h.payroll_date DESC
)
WHERE ROWNUM = 1");
        //dd($report_reader);


        $from_date = date('Y-M-d', strtotime($input['from_date']));
        $to_date = date('Y-M-d', strtotime($input['to_date']));

        //dd($input);

        //dd($cash);


        $results = DB::select("SELECT
    e.emp_name,
    h.emp_code,
    h.faculty_code,
    h.payroll_date,
    h.ACCOUNT_CAT,
    h.ACCOUNT_NO,
    h.APP_NATURE,
    h.STATUS,
    h.SALARY_CODE,
    h.basic,
    h.all_convey,
    h.all_hrent,
    h.all_medical,
    h.all_utility,
    h.all_other,
    h.all_dear,
    h.all_opp,
    h.all_senpost,
    h.ALL_ENTER,
    h.ALL_ORDERLY,
    h.ALL_PHD,
    (NVL(h.basic, 0) + NVL(h.all_medical, 0) + NVL(h.all_hrent, 0) + NVL(h.all_utility, 0) + NVL(h.all_other, 0) +
     NVL(h.all_dear, 0) + NVL(h.all_opp, 0) + NVL(h.all_senpost, 0) + NVL(h.ALL_ENTER, 0) + NVL(h.ALL_ORDERLY, 0) +
     NVL(h.ALL_PHD, 0)) AS gross,

    NVL(h.all_convey, 0) AS convience,
    NVL(h.all_transp, 0) AS communication,
    NVL(h.all_additional, 0) AS additional,
    NVL(h.house_rent_reimburs, 0) AS house_rent_reimb,
    NVL(h.transport_reimburs, 0) AS transport_reimburs,
    NVL(h.all_special_allowance, 0) AS all_special_allowance,
    NVL(h.all_other_fixed_allowance, 0) AS all_other_fixed_allowance,

    (NVL(h.all_convey, 0) + NVL(h.all_transp, 0) + NVL(h.all_additional, 0) + NVL(h.house_rent_reimburs, 0) +
     NVL(h.transport_reimburs, 0) + NVL(h.all_special_allowance, 0) + NVL(h.all_other_fixed_allowance, 0)) AS tot_constant_allow,

    (NVL(h.basic, 0) + NVL(h.all_medical, 0) + NVL(h.all_hrent, 0) + NVL(h.all_utility, 0) + NVL(h.all_other, 0) +
     NVL(h.all_dear, 0) + NVL(h.all_opp, 0)) +
    (NVL(h.all_convey, 0) + NVL(h.all_transp, 0) + NVL(h.all_additional, 0) + NVL(h.house_rent_reimburs, 0) +
     NVL(h.transport_reimburs, 0) + NVL(h.all_special_allowance, 0) + NVL(h.all_other_fixed_allowance, 0) +
     NVL(h.all_senpost, 0) + NVL(h.ALL_ENTER, 0) + NVL(h.ALL_ORDERLY, 0) + NVL(h.ALL_PHD, 0)) AS tot_gross,

    NVL(h.visiting, 0) AS visiting,
    NVL(h.examination, 0) AS examination,
    NVL(h.house_officers, 0) AS house_officers,
    NVL(h.fcps, 0) AS fcps,
    NVL(h.trainee, 0) AS stipend,
    NVL(h.daily_wages, 0) AS daily_wages,
    NVL(h.overtime, 0) AS overtime,
    NVL(h.transport_allowance, 0) AS transport_allowance,
    NVL(h.all_supp, 0) AS all_supp,
    NVL(h.increment_arrears, 0) AS increment_arrears,
    NVL(h.gratuity, 0) AS gratuity,
    NVL(h.leave_encashment, 0) AS leave_encashment,
    NVL(h.other_allowances, 0) AS other_allowances,

    (NVL(h.visiting, 0) + NVL(h.examination, 0) + NVL(h.house_officers, 0) + NVL(h.fcps, 0) + NVL(h.trainee, 0) +
     NVL(h.daily_wages, 0) + NVL(h.overtime, 0) + NVL(h.transport_allowance, 0) + NVL(h.all_supp, 0) +
     NVL(h.increment_arrears, 0) + NVL(h.gratuity, 0) + NVL(h.leave_encashment, 0) + NVL(h.other_allowances, 0)) AS tot_unpaid_salaries_other_remu,

    (NVL(h.visiting, 0) + NVL(h.examination, 0) + NVL(h.house_officers, 0) + NVL(h.fcps, 0) + NVL(h.trainee, 0) +
     NVL(h.daily_wages, 0) + NVL(h.overtime, 0) + NVL(h.transport_allowance, 0) + NVL(h.all_supp, 0) + NVL(h.increment_arrears, 0) +
     NVL(h.gratuity, 0) + NVL(h.leave_encashment, 0) + NVL(h.other_allowances, 0) + NVL(h.basic, 0) + NVL(h.all_medical, 0) +
     NVL(h.all_hrent, 0) + NVL(h.all_utility, 0) + NVL(h.all_other, 0) + NVL(h.all_dear, 0) + NVL(h.all_opp, 0)) +
    (NVL(h.all_convey, 0) + NVL(h.all_transp, 0) + NVL(h.all_additional, 0) + NVL(h.house_rent_reimburs, 0) +
     NVL(h.transport_reimburs, 0) + NVL(h.all_special_allowance, 0) + NVL(h.all_other_fixed_allowance, 0) + NVL(h.all_nonprac, 0) +
     NVL(h.all_senpost, 0) + NVL(h.ALL_ENTER, 0) + NVL(h.ALL_ORDERLY, 0) + NVL(h.ALL_PHD, 0)) AS tot_gross_including_other_remu,

    NVL(h.ded_itax, 0) AS ded_itax,
    NVL(h.ded_pf, 0) AS ded_pf,
    NVL(h.ded_loan, 0) AS ded_loan,
    NVL(h.ded_pfother, 0) AS ded_pfother,
    NVL(h.ded_ask, 0) AS ded_ask,
    NVL(h.ded_other_loan, 0) AS ded_other_loan,
    NVL(h.other_salary_deduction, 0) AS other_salary_deduction,
    NVL(h.ded_advsal, 0) AS ded_advsal,
    NVL(h.ded_lwop, 0) AS ded_lwop,
    NVL(h.ded_pick_drop, 0) AS ded_pick_drop,
    NVL(h.ded_tr, 0) AS ded_tr,
    NVL(h.ded_other, 0) AS ded_other,
    NVL(h.ded_medical, 0) AS ded_medical,

    (NVL(h.ded_itax, 0) + NVL(h.ded_pf, 0) + NVL(h.ded_loan, 0) + NVL(h.ded_pfother, 0) + NVL(h.ded_ask, 0) +
     NVL(h.ded_other_loan, 0) + NVL(h.other_salary_deduction, 0) + NVL(h.ded_advsal, 0) + NVL(h.ded_lwop, 0) +
     NVL(h.ded_pick_drop, 0) + NVL(h.ded_tr, 0) + NVL(h.ded_other, 0) + NVL(h.ded_medical, 0)) AS tot_ded

FROM
    NEW_WAL_HISTORY h
JOIN
    employees e
ON
    h.emp_code = e.emp_id
WHERE
    h.emp_code = '" . $input['emp_code'] . "'
    AND h.payroll_date between '" . $from_date . "' and '" . $to_date . "' ");

        //dd($results);

        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('History of Emp');
        PDF::SetSubject('TCPDF Tutorial');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // ---------------------------------------------------------

        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        //$userutl=url("https://ums.hamdard.edu.pk/public/assets/images/payslip-logo.jpg");
        $userutl = public_path('assets/images/payslip-logo.jpg');


        //$userutl="payslip-logo.jpg";
        PDF::Image($userutl, 48, 0, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
        PDF::SetXY(0, 0);
        // PDF::writeHTML('<img src="'.$userutl.'"  width="30px" height="30px">', true, false, false, false, '');
        //
        //        $image_file = 'images/Footerimage.jpg';


        PDF::SetFont('times', '', 18);
        PDF::Text(67, 3, "HAMDARD UNIVERSITY");

        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('times', '', 15);
        PDF::Text(66, 10, "A Project of Hamdard University");


        PDF::SetFont('times', '', 13);
        //        PDF::line(70,24,130,24);
        //PDF::Text(75, 18, "BANK LIST OF ".$input['faculty_code']);
        PDF::Text(75, 18, "History of Indivisual Employee ");

        PDF::SetFont('times', '', 13);
        //        PDF::line(70,24,130,24);
        PDF::Text(75, 24, "FOR THE MONTH OF ");

        PDF::SetFont('times', '', 10);
        //            PDF::line(62,30,138,30);
        PDF::Text(5, 5, "Date: ");


        //
        PDF::SetFont('times', 'B', 11);
        PDF::Text(10, 35, "Code : " . $report_reader[0]->emp_code);
        //
        PDF::SetFont('times', 'B', 11);
        PDF::Text(10, 40, "Name : " . $report_reader[0]->emp_name);
        //
        PDF::SetFont('times', 'B', 11);
        PDF::Text(10, 45, "Desig : " . $report_reader[0]->designation);
        //
        PDF::SetFont('times', 'B', 11);
        PDF::Text(10, 50, "App Nature : " . $report_reader[0]->app_nature);
        //
        PDF::SetFont('times', 'B', 11);
        PDF::Text(10, 55, "Department : " . $report_reader[0]->department_name);
        //
        //
        PDF::SetFont('times', 'B', 11);
        PDF::Text(127, 35, "Status : " . $report_reader[0]->status);
        //
        PDF::SetFont('times', 'B', 11);
        PDF::Text(125, 40, "  Grade : " . $report_reader[0]->grade);
        //
        PDF::SetFont('times', 'B', 11);
        PDF::Text(127, 45, "Faculty : " . $report_reader[0]->faculty_code);
        //
        PDF::SetFont('times', 'B', 11);
        PDF::Text(126, 50, " Date of Joining : " . date('d M Y', strtotime($report_reader[0]->joining_date)));


        PDF::SetFont('times', '', 11);
        $tbl = '<table cellspacing="0" cellpadding="3" border="1">
                                <tr>
                                <th width="40px"  align="center"><strong>S.No</strong></th>
                                <th width="130px"  align="center"><strong>Grade</strong></th>
                                <th width="130px"  align="center"><strong>Designation</strong></th>
                                <th width="130px"  align="center"><strong>Basic</strong></th>
                                <th width="130px"  align="center"><strong>Payroll Date</strong></th>
                                <th width="130px"  align="center"><strong>Salary </strong></th>
                                </tr>';
        $total_salary = 0;
        foreach ($results as $key => $val) {

            $tbl .= '<tr  style="text-align: left;">';
            $tbl .= '<td align="center">' . ++$key . '</td>';
            $tbl .= '<td align="center">' . $val->salary_code . '</td>';
            $tbl .= '<td align="center">' . $report_reader[0]->designation . '</td>';
            $tbl .= ' <td align="center">' . number_format($val->basic) . '</td>';
            $tbl .= ' <td align="center">' . date('d M Y', strtotime($val->payroll_date)) . '</td>';
            $current_salary = $val->tot_gross_including_other_remu;
            $total_salary += $current_salary;
            $tbl .= ' <td align="center">' . number_format($current_salary) . '</td>';
            $tbl .= '</tr>';
        }


        $tbl .= '<tr>';
        $tbl .= '<td align="center"></td>';
        $tbl .= '<td align="center"><strong></strong></td>';
        $tbl .= '<td align="center"><strong></strong></td>';
        $tbl .= '<td align="center"><strong></strong></td>';
        $tbl .= '<td align="center"><strong>Total Amount</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($total_salary) . '</strong></td>';
        $tbl .= '</tr>';

        $tbl .= '</table>';



        PDF::SetXY(5, 65);
        PDF::writeHTML($tbl, false, false, false, false, '');

        PDF::Output('HU.pdf', 'I');
    }



    public function emp_payroll_information_form_post(Request $request)
    {
        $emp_id = $request->emp_id;

        $query = DB::select("select * from new_wal_history h, employees e where h.emp_code = :emp_id and e.emp_id = :emp_id order by h.payroll_date desc fetch first 1 row only", ['emp_id' => $emp_id]);

        return $query[0];
    }



    public function historyOfSalaryIndividualEmp(Request $request)
    {

        $input = $request->all();
        //dd($input);
        $from_date = date('Y-M-d', strtotime($input['from_date']));
        $to_date = date('Y-M-d', strtotime($input['to_date']));

        $report_reader = DB::select("SELECT * FROM (
    SELECT DISTINCT h.emp_code, e.emp_name, h.app_nature,d.designation,de.department_name, h.status, e.grade, h.faculty_code, h.joining_date, h.payroll_date
    FROM new_wal_history h, employees e,emp_designation d , departments de
    WHERE e.emp_id = h.emp_code
    and e.designation_id=d.designation_id
    and de.department_id=e.department_id
    AND h.emp_code = '" . $input['emp_code'] . "'
    ORDER BY h.payroll_date DESC
)
WHERE ROWNUM = 1");
        //dd($report_reader);


        $results = DB::select("SELECT
    e.emp_name,
    h.emp_code,
    h.faculty_code,
    h.payroll_date,
    h.ACCOUNT_CAT,
    h.ACCOUNT_NO,
    h.APP_NATURE,
    h.STATUS,
    h.SALARY_CODE,
    h.basic,
    h.all_convey,
    h.all_hrent,
    h.all_medical,
    h.all_utility,
    h.all_other,
    h.all_dear,
    h.all_opp,
    h.all_senpost,
    h.ALL_ENTER,
    h.ALL_ORDERLY,
    h.ALL_PHD,
    h.ALL_NONPRAC,
    h.ALL_SUPP,
    h.ALL_TRANSP,
    (NVL(h.basic, 0) + NVL(h.all_medical, 0) + NVL(h.all_hrent, 0) + NVL(h.all_utility, 0) + NVL(h.all_other, 0) +
     NVL(h.all_dear, 0) + NVL(h.all_opp, 0) + NVL(h.all_senpost, 0) + NVL(h.ALL_ENTER, 0) + NVL(h.ALL_ORDERLY, 0) +
     NVL(h.ALL_PHD, 0)) AS gross,

    NVL(h.all_convey, 0) AS convience,
    NVL(h.all_transp, 0) AS communication,
    NVL(h.all_additional, 0) AS additional,
    NVL(h.house_rent_reimburs, 0) AS house_rent_reimb,
    NVL(h.transport_reimburs, 0) AS transport_reimburs,
    NVL(h.all_special_allowance, 0) AS all_special_allowance,
    NVL(h.all_other_fixed_allowance, 0) AS all_other_fixed_allowance,

    (NVL(h.all_convey, 0) + NVL(h.all_transp, 0) + NVL(h.all_additional, 0) + NVL(h.house_rent_reimburs, 0) +
     NVL(h.transport_reimburs, 0) + NVL(h.all_special_allowance, 0) + NVL(h.all_other_fixed_allowance, 0)) AS tot_constant_allow,

    (NVL(h.basic, 0) + NVL(h.all_medical, 0) + NVL(h.all_hrent, 0) + NVL(h.all_utility, 0) + NVL(h.all_other, 0) +
     NVL(h.all_dear, 0) + NVL(h.all_opp, 0)) +
    (NVL(h.all_convey, 0) + NVL(h.all_transp, 0) + NVL(h.all_additional, 0) + NVL(h.house_rent_reimburs, 0) +
     NVL(h.transport_reimburs, 0) + NVL(h.all_special_allowance, 0) + NVL(h.all_other_fixed_allowance, 0) +
     NVL(h.all_senpost, 0) + NVL(h.ALL_ENTER, 0) + NVL(h.ALL_ORDERLY, 0) + NVL(h.ALL_PHD, 0)) AS tot_gross,

    NVL(h.visiting, 0) AS visiting,
    NVL(h.examination, 0) AS examination,
    NVL(h.house_officers, 0) AS house_officers,
    NVL(h.fcps, 0) AS fcps,
    NVL(h.trainee, 0) AS stipend,
    NVL(h.daily_wages, 0) AS daily_wages,
    NVL(h.overtime, 0) AS overtime,
    NVL(h.transport_allowance, 0) AS transport_allowance,
    NVL(h.all_supp, 0) AS all_supp,
    NVL(h.increment_arrears, 0) AS increment_arrears,
    NVL(h.gratuity, 0) AS gratuity,
    NVL(h.leave_encashment, 0) AS leave_encashment,
    NVL(h.other_allowances, 0) AS other_allowances,

    (NVL(h.visiting, 0) + NVL(h.examination, 0) + NVL(h.house_officers, 0) + NVL(h.fcps, 0) + NVL(h.trainee, 0) +
     NVL(h.daily_wages, 0) + NVL(h.overtime, 0) + NVL(h.transport_allowance, 0) + NVL(h.all_supp, 0) +
     NVL(h.increment_arrears, 0) + NVL(h.gratuity, 0) + NVL(h.leave_encashment, 0) + NVL(h.other_allowances, 0)) AS tot_unpaid_salaries_other_remu,

    (NVL(h.visiting, 0) + NVL(h.examination, 0) + NVL(h.house_officers, 0) + NVL(h.fcps, 0) + NVL(h.trainee, 0) +
     NVL(h.daily_wages, 0) + NVL(h.overtime, 0) + NVL(h.transport_allowance, 0) + NVL(h.all_supp, 0) + NVL(h.increment_arrears, 0) +
     NVL(h.gratuity, 0) + NVL(h.leave_encashment, 0) + NVL(h.other_allowances, 0) + NVL(h.basic, 0) + NVL(h.all_medical, 0) +
     NVL(h.all_hrent, 0) + NVL(h.all_utility, 0) + NVL(h.all_other, 0) + NVL(h.all_dear, 0) + NVL(h.all_opp, 0)) +
    (NVL(h.all_convey, 0) + NVL(h.all_transp, 0) + NVL(h.all_additional, 0) + NVL(h.house_rent_reimburs, 0) +
     NVL(h.transport_reimburs, 0) + NVL(h.all_special_allowance, 0) + NVL(h.all_other_fixed_allowance, 0) + NVL(h.all_nonprac, 0) +
     NVL(h.all_senpost, 0) + NVL(h.ALL_ENTER, 0) + NVL(h.ALL_ORDERLY, 0) + NVL(h.ALL_PHD, 0)) AS tot_gross_including_other_remu,

    NVL(h.ded_itax, 0) AS ded_itax,
    NVL(h.ded_pf, 0) AS ded_pf,
    NVL(h.ded_loan, 0) AS ded_loan,
    NVL(h.ded_pfother, 0) AS ded_pfother,
    NVL(h.ded_ask, 0) AS ded_ask,
    NVL(h.ded_other_loan, 0) AS ded_other_loan,
    NVL(h.other_salary_deduction, 0) AS other_salary_deduction,
    NVL(h.ded_advsal, 0) AS ded_advsal,
    NVL(h.ded_lwop, 0) AS ded_lwop,
    NVL(h.ded_pick_drop, 0) AS ded_pick_drop,
    NVL(h.ded_tr, 0) AS ded_tr,
    NVL(h.ded_other, 0) AS ded_other,
    NVL(h.ded_medical, 0) AS ded_medical,

    (NVL(h.ded_itax, 0) + NVL(h.ded_pf, 0) + NVL(h.ded_loan, 0) + NVL(h.ded_pfother, 0) + NVL(h.ded_ask, 0) +
     NVL(h.ded_other_loan, 0) + NVL(h.other_salary_deduction, 0) + NVL(h.ded_advsal, 0) + NVL(h.ded_lwop, 0) +
     NVL(h.ded_pick_drop, 0) + NVL(h.ded_tr, 0) + NVL(h.ded_other, 0) + NVL(h.ded_medical, 0)) AS tot_ded

FROM
    NEW_WAL_HISTORY h
JOIN
    employees e
ON
    h.emp_code = e.emp_id
WHERE
    h.emp_code = '" . $input['emp_code'] . "'
    AND h.payroll_date between '" . $from_date . "' and '" . $to_date . "' ");

        //dd($results);

        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('History of Emp');
        PDF::SetSubject('TCPDF Tutorial');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // ---------------------------------------------------------
        PDF::SetPageOrientation('L');
        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        //$userutl=url("https://ums.hamdard.edu.pk/public/assets/images/payslip-logo.jpg");
        $userutl = public_path('assets/images/payslip-logo.jpg');


        //$userutl="payslip-logo.jpg";
        PDF::Image($userutl, 48, 0, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
        PDF::SetXY(0, 0);
        // PDF::writeHTML('<img src="'.$userutl.'"  width="30px" height="30px">', true, false, false, false, '');
        //
        //        $image_file = 'images/Footerimage.jpg';


        PDF::SetFont('times', '', 18);
        PDF::Text(67, 3, "HAMDARD UNIVERSITY");

        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('times', '', 15);
        PDF::Text(66, 10, "A Project of Hamdard University");


        PDF::SetFont('times', '', 13);
        //        PDF::line(70,24,130,24);
        //PDF::Text(75, 18, "BANK LIST OF ".$input['faculty_code']);
        PDF::Text(75, 18, "History of Indivisual Employee ");

        PDF::SetFont('times', '', 13);
        //        PDF::line(70,24,130,24);
        PDF::Text(75, 24, "FOR THE MONTH OF " . date('M-Y', strtotime($from_date)) . '  -  ' . date('M-Y', strtotime($to_date)));

        PDF::SetFont('times', '', 10);
        //            PDF::line(62,30,138,30);
        PDF::Text(5, 5, "Date: " . date('d-M-Y'));


        //
        PDF::SetFont('times', 'B', 11);
        PDF::Text(10, 35, "Code : " . $report_reader[0]->emp_code);
        //
        PDF::SetFont('times', 'B', 11);
        PDF::Text(10, 40, "Name : " . $report_reader[0]->emp_name);
        //
        PDF::SetFont('times', 'B', 11);
        PDF::Text(10, 45, "Desig : " . $report_reader[0]->designation);
        //
        PDF::SetFont('times', 'B', 11);
        PDF::Text(10, 50, "App Nature : " . $report_reader[0]->app_nature);
        //
        PDF::SetFont('times', 'B', 11);
        PDF::Text(10, 55, "Department : " . $report_reader[0]->department_name);
        //
        //
        PDF::SetFont('times', 'B', 11);
        PDF::Text(127, 35, "Status : " . $report_reader[0]->status);
        //
        PDF::SetFont('times', 'B', 11);
        PDF::Text(125, 40, "  Grade : " . $report_reader[0]->grade);
        //
        PDF::SetFont('times', 'B', 11);
        PDF::Text(127, 45, "Faculty : " . $report_reader[0]->faculty_code);
        //
        PDF::SetFont('times', 'B', 11);
        PDF::Text(126, 50, " Date of Joining : " . date('d M Y', strtotime($report_reader[0]->joining_date)));
        //dd($results);

        PDF::SetFont('times', '', 7);
        $tbl = '<table cellspacing="0" cellpadding="3" border="1">
                                <tr>
                                <th width="40px"  align="center"><strong>P-Month</strong></th>
                                <th width="45px"  align="center"><strong>Basic</strong></th>
                                <th width="45px"  align="center"><strong>Convey</strong></th>
                                <th width="45px"  align="center"><strong>H.Rent</strong></th>
                                <th width="45px"  align="center"><strong>Medical</strong></th>
                                <th width="45px"  align="center"><strong>Utility </strong></th>
                                <th width="45px"  align="center"><strong>Entert </strong></th>
                                <th width="45px"  align="center"><strong>Non Prac/Dearness </strong></th>
                                <th width="45px"  align="center"><strong>PHD/Supp</strong></th>
                                <th width="45px"  align="center"><strong>Sr.Po/Trans </strong></th>
                                <th width="45px"  align="center"><strong>Orderly/Oppor </strong></th>
                                <th width="45px"  align="center"><strong>Sp.Pay</strong></th>
                                <th width="45px"  align="center"><strong>Gr.Pay</strong></th>
                                <th width="45px"  align="center"><strong>Inc.Tax</strong></th>
                                <th width="45px"  align="center"><strong>PF</strong></th>
                                <th width="45px"  align="center"><strong>Loan</strong></th>
                                <th width="45px"  align="center"><strong>Tr.Rec. </strong></th>
                                <th width="45px"  align="center"><strong>PF.Oth</strong></th>
                                <th width="45px"  align="center"><strong>Adv.Sal</strong></th>
                                <th width="45px"  align="center"><strong>LWOP</strong></th>
                                <th width="45px"  align="center"><strong>Oth.Ded/Med</strong></th>
                                <th width="45px"  align="center"><strong>Tot.Ded</strong></th>
                                <th width="45px"  align="center"><strong>Net.Sal</strong></th>

                               </tr>';


        $total_salary = 0;
        $tot_basic = 0;
        $tot_all_convey = 0;
        $tot_all_hrent = 0;
        $tot_all_medical = 0;
        $tot_all_utility = 0;
        $tot_all_enter = 0;
        $tot_all_nonprac = 0;
        $tot_all_dear = 0;
        $tot_all_phd = 0;
        $tot_all_supp = 0;
        $tot_all_senpost = 0;
        $tot_all_transp = 0;
        $tot_all_orderly = 0;
        $tot_all_opp = 0;
        $tot_all_special_allowance = 0;
        $tot_gross = 0;
        $tot_ded_itax = 0;
        $tot_ded_pf = 0;
        $tot_ded_loan = 0;
        $tot_transport_reimburs = 0;
        $tot_ded_pfother = 0;
        $tot_ded_advsal = 0;
        $tot_ded_lwop = 0;
        $tot_ded_other = 0;
        $tot_ded_medical = 0;
        $tot_tot_ded = 0;

        foreach ($results as $key => $val) {

            $tbl .= '<tr  style="text-align: left;">';

            $tbl .= '<td align="center">' . date('d M Y', strtotime($val->payroll_date)) . '</td>';
            $tbl .= '<td align="center">' . number_format($val->basic) . '</td>';
            $tot_basic += $val->basic;
            $tbl .= ' <td align="center">' . number_format($val->all_convey) . '</td>';
            $tot_all_convey += $val->all_convey;
            $tbl .= ' <td align="center">' . number_format($val->all_hrent) . '</td>';
            $tot_all_hrent += $val->all_hrent;
            $tbl .= ' <td align="center">' . number_format($val->all_medical) . '</td>';
            $tot_all_medical += $val->all_medical;
            $tbl .= ' <td align="center">' . number_format($val->all_utility) . '</td>';
            $tot_all_utility += $val->all_utility;
            $tbl .= ' <td align="center">' . number_format($val->all_enter) . '</td>';
            $tot_all_enter += $val->all_enter;
            $tbl .= ' <td align="center">' . number_format($val->all_nonprac) . '/' . number_format($val->all_dear) . '</td>';
            $tot_all_nonprac += $val->all_nonprac;
            $tot_all_dear += $val->all_dear;
            $tbl .= ' <td align="center">' . number_format($val->all_phd) . '/' . number_format($val->all_supp) . '</td>';
            $tot_all_phd += $val->all_phd;
            $tot_all_supp += $val->all_supp;
            $tbl .= ' <td align="center">' . number_format($val->all_senpost) . '/' . number_format($val->all_transp) . '</td>';
            $tot_all_senpost += $val->all_senpost;
            $tot_all_transp += $val->all_transp;
            $tbl .= ' <td align="center">' . number_format($val->all_orderly) . '/' . number_format($val->all_opp) . '</td>';
            $tot_all_orderly += $val->all_orderly;
            $tot_all_opp += $val->all_opp;
            $tbl .= ' <td align="center">' . number_format($val->all_special_allowance) . '</td>';
            $tot_all_special_allowance += $val->all_special_allowance;
            $tbl .= ' <td align="center">' . number_format($val->gross) . '</td>';
            $tot_gross += $val->gross;
            $tbl .= ' <td align="center">' . number_format($val->ded_itax) . '</td>';
            $tot_ded_itax += $val->ded_itax;
            $tbl .= ' <td align="center">' . number_format($val->ded_pf) . '</td>';
            $tot_ded_pf += $val->ded_pf;
            $tbl .= ' <td align="center">' . number_format($val->ded_loan) . '</td>';
            $tot_ded_loan += $val->ded_loan;
            $tbl .= ' <td align="center">' . number_format($val->transport_reimburs) . '</td>';
            $tot_transport_reimburs += $val->transport_reimburs;
            $tbl .= ' <td align="center">' . number_format($val->ded_pfother) . '</td>';
            $tot_ded_pfother += $val->ded_pfother;
            $tbl .= ' <td align="center">' . number_format($val->ded_advsal) . '</td>';
            $tot_ded_advsal += $val->ded_advsal;
            $tbl .= ' <td align="center">' . number_format($val->ded_lwop) . '</td>';
            $tot_ded_lwop += $val->ded_lwop;
            $tbl .= ' <td align="center">' . number_format($val->ded_other) . '/' . number_format($val->ded_medical) . '</td>';
            $tot_ded_other += $val->ded_other;
            $tot_ded_medical += $val->ded_medical;
            $tbl .= ' <td align="center">' . number_format($val->tot_ded) . '</td>';
            $tot_tot_ded += $val->tot_ded;
            //$tbl .= ' <td align="center">'.number_format($val->tot_ded).'</td>';
            $current_salary = $val->tot_gross_including_other_remu - $val->tot_ded;
            $total_salary += $current_salary;
            $tbl .= ' <td align="center">' . number_format($current_salary) . '</td>';
            $tbl .= '</tr>';
        }


        $tbl .= '<tr>';
        $tbl .= '<td align="center"><strong></strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($tot_basic) . '</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($tot_all_convey) . '</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($tot_all_hrent) . '</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($tot_all_medical) . '</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($tot_all_utility) . '</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($tot_all_enter) . '</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($tot_all_nonprac) . '/' . number_format($tot_all_dear) . '</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($tot_all_phd) . '/' . number_format($tot_all_supp) . '</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($tot_all_senpost) . '/' . number_format($tot_all_transp) . '</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($tot_all_orderly) . '/' . number_format($tot_all_opp) . '</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($tot_all_special_allowance) . '</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($tot_gross) . '</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($tot_ded_itax) . '</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($tot_ded_pf) . '</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($tot_ded_loan) . '</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($tot_transport_reimburs) . '</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($tot_ded_pfother) . '</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($tot_ded_advsal) . '</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($tot_ded_lwop) . '</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($tot_ded_other) . '/' . number_format($tot_ded_medical) . '</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($tot_tot_ded) . '</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($total_salary) . '</strong></td>';
        $tbl .= '</tr>';

        $tbl .= '</table>';



        PDF::SetXY(5, 65);
        PDF::writeHTML($tbl, false, false, false, false, '');

        PDF::Output('HU.pdf', 'I');
    }

    public function detailGrosspayIncomeTax(Request $request)
    {

        $input = $request->all();
        //dd($input);
        $from_date = date('Y-M-d', strtotime($input['from_date']));
        $to_date = date('Y-M-d', strtotime($input['to_date']));

        //        $report_reader=DB::select("SELECT * FROM (
        //    SELECT DISTINCT h.emp_code, e.emp_name, h.app_nature,d.designation,de.department_name, h.status, e.grade, h.faculty_code, h.joining_date, h.payroll_date
        //    FROM new_wal_history h, employees e,emp_designation d , departments de
        //    WHERE e.emp_id = h.emp_code
        //    and e.designation_id=d.designation_id
        //    and de.department_id=e.department_id
        //    AND h.emp_code = '".$input['emp_code']."'
        //    ORDER BY h.payroll_date DESC
        //)
        //WHERE ROWNUM = 1");
        //dd($report_reader);


        $results = DB::select("SELECT
    e.emp_name,
    h.emp_code,
    h.faculty_code,
    h.payroll_date,
    h.ACCOUNT_CAT,
    h.ACCOUNT_NO,
    h.APP_NATURE,
    h.STATUS,
    h.SALARY_CODE,
    h.basic,
    h.all_convey,
    h.all_hrent,
    h.all_medical,
    h.all_utility,
    h.all_other,
    h.all_dear,
    h.all_opp,
    h.all_senpost,
    h.ALL_ENTER,
    h.ALL_ORDERLY,
    h.ALL_PHD,
    h.ALL_NONPRAC,
    h.ALL_SUPP,
    h.ALL_TRANSP,
    (NVL(h.basic, 0) + NVL(h.all_medical, 0) + NVL(h.all_hrent, 0) + NVL(h.all_utility, 0) + NVL(h.all_other, 0) +
     NVL(h.all_dear, 0) + NVL(h.all_opp, 0) + NVL(h.all_senpost, 0) + NVL(h.ALL_ENTER, 0) + NVL(h.ALL_ORDERLY, 0) +
     NVL(h.ALL_PHD, 0)) AS gross,

    NVL(h.all_convey, 0) AS convience,
    NVL(h.all_transp, 0) AS communication,
    NVL(h.all_additional, 0) AS additional,
    NVL(h.house_rent_reimburs, 0) AS house_rent_reimb,
    NVL(h.transport_reimburs, 0) AS transport_reimburs,
    NVL(h.all_special_allowance, 0) AS all_special_allowance,
    NVL(h.all_other_fixed_allowance, 0) AS all_other_fixed_allowance,

    (NVL(h.all_convey, 0) + NVL(h.all_transp, 0) + NVL(h.all_additional, 0) + NVL(h.house_rent_reimburs, 0) +
     NVL(h.transport_reimburs, 0) + NVL(h.all_special_allowance, 0) + NVL(h.all_other_fixed_allowance, 0)) AS tot_constant_allow,

    (NVL(h.basic, 0) + NVL(h.all_medical, 0) + NVL(h.all_hrent, 0) + NVL(h.all_utility, 0) + NVL(h.all_other, 0) +
     NVL(h.all_dear, 0) + NVL(h.all_opp, 0)) +
    (NVL(h.all_convey, 0) + NVL(h.all_transp, 0) + NVL(h.all_additional, 0) + NVL(h.house_rent_reimburs, 0) +
     NVL(h.transport_reimburs, 0) + NVL(h.all_special_allowance, 0) + NVL(h.all_other_fixed_allowance, 0) +
     NVL(h.all_senpost, 0) + NVL(h.ALL_ENTER, 0) + NVL(h.ALL_ORDERLY, 0) + NVL(h.ALL_PHD, 0)) AS tot_gross,

    NVL(h.visiting, 0) AS visiting,
    NVL(h.examination, 0) AS examination,
    NVL(h.house_officers, 0) AS house_officers,
    NVL(h.fcps, 0) AS fcps,
    NVL(h.trainee, 0) AS stipend,
    NVL(h.daily_wages, 0) AS daily_wages,
    NVL(h.overtime, 0) AS overtime,
    NVL(h.transport_allowance, 0) AS transport_allowance,
    NVL(h.all_supp, 0) AS all_supp,
    NVL(h.increment_arrears, 0) AS increment_arrears,
    NVL(h.gratuity, 0) AS gratuity,
    NVL(h.leave_encashment, 0) AS leave_encashment,
    NVL(h.other_allowances, 0) AS other_allowances,

    (NVL(h.visiting, 0) + NVL(h.examination, 0) + NVL(h.house_officers, 0) + NVL(h.fcps, 0) + NVL(h.trainee, 0) +
     NVL(h.daily_wages, 0) + NVL(h.overtime, 0) + NVL(h.transport_allowance, 0) + NVL(h.all_supp, 0) +
     NVL(h.increment_arrears, 0) + NVL(h.gratuity, 0) + NVL(h.leave_encashment, 0) + NVL(h.other_allowances, 0)) AS tot_unpaid_salaries_other_remu,

    (NVL(h.visiting, 0) + NVL(h.examination, 0) + NVL(h.house_officers, 0) + NVL(h.fcps, 0) + NVL(h.trainee, 0) +
     NVL(h.daily_wages, 0) + NVL(h.overtime, 0) + NVL(h.transport_allowance, 0) + NVL(h.all_supp, 0) + NVL(h.increment_arrears, 0) +
     NVL(h.gratuity, 0) + NVL(h.leave_encashment, 0) + NVL(h.other_allowances, 0) + NVL(h.basic, 0) + NVL(h.all_medical, 0) +
     NVL(h.all_hrent, 0) + NVL(h.all_utility, 0) + NVL(h.all_other, 0) + NVL(h.all_dear, 0) + NVL(h.all_opp, 0)) +
    (NVL(h.all_convey, 0) + NVL(h.all_transp, 0) + NVL(h.all_additional, 0) + NVL(h.house_rent_reimburs, 0) +
     NVL(h.transport_reimburs, 0) + NVL(h.all_special_allowance, 0) + NVL(h.all_other_fixed_allowance, 0) + NVL(h.all_nonprac, 0) +
     NVL(h.all_senpost, 0) + NVL(h.ALL_ENTER, 0) + NVL(h.ALL_ORDERLY, 0) + NVL(h.ALL_PHD, 0)) AS tot_gross_including_other_remu,

    NVL(h.ded_itax, 0) AS ded_itax,
    NVL(h.ded_pf, 0) AS ded_pf,
    NVL(h.ded_loan, 0) AS ded_loan,
    NVL(h.ded_pfother, 0) AS ded_pfother,
    NVL(h.ded_ask, 0) AS ded_ask,
    NVL(h.ded_other_loan, 0) AS ded_other_loan,
    NVL(h.other_salary_deduction, 0) AS other_salary_deduction,
    NVL(h.ded_advsal, 0) AS ded_advsal,
    NVL(h.ded_lwop, 0) AS ded_lwop,
    NVL(h.ded_pick_drop, 0) AS ded_pick_drop,
    NVL(h.ded_tr, 0) AS ded_tr,
    NVL(h.ded_other, 0) AS ded_other,
    NVL(h.ded_medical, 0) AS ded_medical,

    (NVL(h.ded_itax, 0) + NVL(h.ded_pf, 0) + NVL(h.ded_loan, 0) + NVL(h.ded_pfother, 0) + NVL(h.ded_ask, 0) +
     NVL(h.ded_other_loan, 0) + NVL(h.other_salary_deduction, 0) + NVL(h.ded_advsal, 0) + NVL(h.ded_lwop, 0) +
     NVL(h.ded_pick_drop, 0) + NVL(h.ded_tr, 0) + NVL(h.ded_other, 0) + NVL(h.ded_medical, 0)) AS tot_ded

FROM
    NEW_WAL_HISTORY h
JOIN
    employees e
ON
    h.emp_code = e.emp_id
WHERE
     h.payroll_date between '" . $from_date . "' and '" . $to_date . "' and h.ded_itax!='0' order by h.faculty_code ");
        //h.emp_code = '" . $input['emp_code'] . "'
        // AND h.faculty_code='".."';

        //dd($results);

        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('History of Emp');
        PDF::SetSubject('TCPDF Tutorial');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // ---------------------------------------------------------
        PDF::SetPageOrientation('L');
        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        //$userutl=url("https://ums.hamdard.edu.pk/public/assets/images/payslip-logo.jpg");
        $userutl = public_path('assets/images/payslip-logo.jpg');


        //$userutl="payslip-logo.jpg";
        PDF::Image($userutl, 48, 0, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
        PDF::SetXY(0, 0);
        // PDF::writeHTML('<img src="'.$userutl.'"  width="30px" height="30px">', true, false, false, false, '');
        //
        //        $image_file = 'images/Footerimage.jpg';


        PDF::SetFont('times', '', 18);
        PDF::Text(67, 3, "HAMDARD UNIVERSITY");

        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('times', '', 15);
        PDF::Text(66, 10, "A Project of Hamdard University");


        PDF::SetFont('times', '', 13);
        //        PDF::line(70,24,130,24);
        //PDF::Text(75, 18, "BANK LIST OF ".$input['faculty_code']);
        PDF::Text(75, 18, "Summary of Employees Grosspay and Income Tax Deducted");

        PDF::SetFont('times', '', 13);
        //        PDF::line(70,24,130,24);
        PDF::Text(75, 24, "FOR THE MONTH OF " . date('M-Y', strtotime($from_date)) . '  -  ' . date('M-Y', strtotime($to_date)));

        PDF::SetFont('times', '', 10);
        //            PDF::line(62,30,138,30);
        PDF::Text(5, 5, "Date: " . date('d-M-Y'));


        ////
        //        PDF::SetFont('times', 'B', 11);
        //        PDF::Text(10, 35, "Code : ". $report_reader[0]->emp_code);
        ////
        //        PDF::SetFont('times', 'B', 11);
        //        PDF::Text(10, 40, "Name : ". $report_reader[0]->emp_name);
        ////
        //        PDF::SetFont('times', 'B', 11);
        //        PDF::Text(10, 45, "Desig : ". $report_reader[0]->designation);
        ////
        //        PDF::SetFont('times', 'B', 11);
        //        PDF::Text(10, 50, "App Nature : ". $report_reader[0]->app_nature);
        ////
        //        PDF::SetFont('times', 'B', 11);
        //        PDF::Text(10, 55, "Department : ". $report_reader[0]->department_name);
        ////
        ////
        //        PDF::SetFont('times', 'B', 11);
        //        PDF::Text(127, 35, "Status : ". $report_reader[0]->status);
        ////
        //        PDF::SetFont('times', 'B', 11);
        //        PDF::Text(125, 40, "  Grade : ". $report_reader[0]->grade);
        ////
        //        PDF::SetFont('times', 'B', 11);
        //        PDF::Text(127, 45, "Faculty : ". $report_reader[0]->faculty_code);
        ////
        //        PDF::SetFont('times', 'B', 11);
        //        PDF::Text(126, 50, " Date of Joining : ". date('d M Y',strtotime($report_reader[0]->joining_date)));
        //dd($results);

        PDF::SetFont('times', '', 10);
        $tbl = '<table cellspacing="0" cellpadding="3" border="1">
                                <tr>
                                <th width="40px"  align="center"><strong>S.No</strong></th>
                                <th width="190px"  align="center"><strong>Emp Code</strong></th>
                                <th width="190px"  align="center"><strong>Emp Name</strong></th>
                                <th width="190px"  align="center"><strong>Faculty </strong></th>
                                <th width="190px"  align="center"><strong>Gross Salary</strong></th>
                                <th width="190px"  align="center"><strong>Income Tax</strong></th>


                               </tr>';

        $tot_gross = 0;
        $tot_ded_itax = 0;

        foreach ($results as $key => $val) {

            $tbl .= '<tr  style="text-align: left;">';

            $tbl .= '<td align="center">' . ++$key . '</td>';
            $tbl .= '<td align="center">' . $val->emp_code . '</td>';
            $tbl .= ' <td align="center">' . $val->emp_name . '</td>';
            $tbl .= ' <td align="center">' . $val->faculty_code . '</td>';
            $tbl .= ' <td align="center">' . number_format($val->gross) . '</td>';
            $tot_gross += $val->gross;
            $tbl .= ' <td align="center">' . number_format($val->ded_itax) . '</td>';
            $tot_ded_itax += $val->ded_itax;
            $tbl .= '</tr>';
        }


        $tbl .= '<tr>';
        $tbl .= '<td align="center"><strong></strong></td>';
        $tbl .= '<td align="center"><strong></strong></td>';
        $tbl .= '<td align="center"><strong></strong></td>';
        $tbl .= '<td align="center"><strong>Total Amount</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($tot_gross) . '</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($tot_ded_itax) . '</strong></td>';

        $tbl .= '</tr>';

        $tbl .= '</table>';



        PDF::SetXY(5, 35);
        PDF::writeHTML($tbl, false, false, false, false, '');

        PDF::Output('HU.pdf', 'I');
    }


    public function detailEmpEmolumentsIncomeTaxDed(Request $request)
    {

        $input = $request->all();
        //dd($input);
        $from_date = date('Y-M-d', strtotime($input['from_date']));
        $to_date = date('Y-M-d', strtotime($input['to_date']));

        //        $report_reader=DB::select("SELECT * FROM (
        //    SELECT DISTINCT h.emp_code, e.emp_name, h.app_nature,d.designation,de.department_name, h.status, e.grade, h.faculty_code, h.joining_date, h.payroll_date
        //    FROM new_wal_history h, employees e,emp_designation d , departments de
        //    WHERE e.emp_id = h.emp_code
        //    and e.designation_id=d.designation_id
        //    and de.department_id=e.department_id
        //    AND h.emp_code = '".$input['emp_code']."'
        //    ORDER BY h.payroll_date DESC
        //)
        //WHERE ROWNUM = 1");
        //dd($report_reader);


        $results = DB::select("SELECT
    e.emp_name,
    h.emp_code,
    h.faculty_code,
    h.payroll_date,
    h.ACCOUNT_CAT,
    h.ACCOUNT_NO,
    h.APP_NATURE,
    h.STATUS,
    h.SALARY_CODE,
    h.basic,
    h.all_convey,
    h.all_hrent,
    h.all_medical,
    h.all_utility,
    h.all_other,
    h.all_dear,
    h.all_opp,
    h.all_senpost,
    h.ALL_ENTER,
    h.ALL_ORDERLY,
    h.ALL_PHD,
    h.ALL_NONPRAC,
    h.ALL_SUPP,
    h.ALL_TRANSP,
    (NVL(h.basic, 0) + NVL(h.all_medical, 0) + NVL(h.all_hrent, 0) + NVL(h.all_utility, 0) + NVL(h.all_other, 0) +
     NVL(h.all_dear, 0) + NVL(h.all_opp, 0) + NVL(h.all_senpost, 0) + NVL(h.ALL_ENTER, 0) + NVL(h.ALL_ORDERLY, 0) +
     NVL(h.ALL_PHD, 0)) AS gross,

    NVL(h.all_convey, 0) AS convience,
    NVL(h.all_transp, 0) AS communication,
    NVL(h.all_additional, 0) AS additional,
    NVL(h.house_rent_reimburs, 0) AS house_rent_reimb,
    NVL(h.transport_reimburs, 0) AS transport_reimburs,
    NVL(h.all_special_allowance, 0) AS all_special_allowance,
    NVL(h.all_other_fixed_allowance, 0) AS all_other_fixed_allowance,

    (NVL(h.all_convey, 0) + NVL(h.all_transp, 0) + NVL(h.all_additional, 0) + NVL(h.house_rent_reimburs, 0) +
     NVL(h.transport_reimburs, 0) + NVL(h.all_special_allowance, 0) + NVL(h.all_other_fixed_allowance, 0)) AS tot_constant_allow,

    (NVL(h.basic, 0) + NVL(h.all_medical, 0) + NVL(h.all_hrent, 0) + NVL(h.all_utility, 0) + NVL(h.all_other, 0) +
     NVL(h.all_dear, 0) + NVL(h.all_opp, 0)) +
    (NVL(h.all_convey, 0) + NVL(h.all_transp, 0) + NVL(h.all_additional, 0) + NVL(h.house_rent_reimburs, 0) +
     NVL(h.transport_reimburs, 0) + NVL(h.all_special_allowance, 0) + NVL(h.all_other_fixed_allowance, 0) +
     NVL(h.all_senpost, 0) + NVL(h.ALL_ENTER, 0) + NVL(h.ALL_ORDERLY, 0) + NVL(h.ALL_PHD, 0)) AS tot_gross,

    NVL(h.visiting, 0) AS visiting,
    NVL(h.examination, 0) AS examination,
    NVL(h.house_officers, 0) AS house_officers,
    NVL(h.fcps, 0) AS fcps,
    NVL(h.trainee, 0) AS stipend,
    NVL(h.daily_wages, 0) AS daily_wages,
    NVL(h.overtime, 0) AS overtime,
    NVL(h.transport_allowance, 0) AS transport_allowance,
    NVL(h.all_supp, 0) AS all_supp,
    NVL(h.increment_arrears, 0) AS increment_arrears,
    NVL(h.gratuity, 0) AS gratuity,
    NVL(h.leave_encashment, 0) AS leave_encashment,
    NVL(h.other_allowances, 0) AS other_allowances,

    (NVL(h.visiting, 0) + NVL(h.examination, 0) + NVL(h.house_officers, 0) + NVL(h.fcps, 0) + NVL(h.trainee, 0) +
     NVL(h.daily_wages, 0) + NVL(h.overtime, 0) + NVL(h.transport_allowance, 0) + NVL(h.all_supp, 0) +
     NVL(h.increment_arrears, 0) + NVL(h.gratuity, 0) + NVL(h.leave_encashment, 0) + NVL(h.other_allowances, 0)) AS tot_unpaid_salaries_other_remu,

    (NVL(h.visiting, 0) + NVL(h.examination, 0) + NVL(h.house_officers, 0) + NVL(h.fcps, 0) + NVL(h.trainee, 0) +
     NVL(h.daily_wages, 0) + NVL(h.overtime, 0) + NVL(h.transport_allowance, 0) + NVL(h.all_supp, 0) + NVL(h.increment_arrears, 0) +
     NVL(h.gratuity, 0) + NVL(h.leave_encashment, 0) + NVL(h.other_allowances, 0) + NVL(h.basic, 0) + NVL(h.all_medical, 0) +
     NVL(h.all_hrent, 0) + NVL(h.all_utility, 0) + NVL(h.all_other, 0) + NVL(h.all_dear, 0) + NVL(h.all_opp, 0)) +
    (NVL(h.all_convey, 0) + NVL(h.all_transp, 0) + NVL(h.all_additional, 0) + NVL(h.house_rent_reimburs, 0) +
     NVL(h.transport_reimburs, 0) + NVL(h.all_special_allowance, 0) + NVL(h.all_other_fixed_allowance, 0) + NVL(h.all_nonprac, 0) +
     NVL(h.all_senpost, 0) + NVL(h.ALL_ENTER, 0) + NVL(h.ALL_ORDERLY, 0) + NVL(h.ALL_PHD, 0)) AS tot_gross_including_other_remu,

    NVL(h.ded_itax, 0) AS ded_itax,
    NVL(h.ded_pf, 0) AS ded_pf,
    NVL(h.ded_loan, 0) AS ded_loan,
    NVL(h.ded_pfother, 0) AS ded_pfother,
    NVL(h.ded_ask, 0) AS ded_ask,
    NVL(h.ded_other_loan, 0) AS ded_other_loan,
    NVL(h.other_salary_deduction, 0) AS other_salary_deduction,
    NVL(h.ded_advsal, 0) AS ded_advsal,
    NVL(h.ded_lwop, 0) AS ded_lwop,
    NVL(h.ded_pick_drop, 0) AS ded_pick_drop,
    NVL(h.ded_tr, 0) AS ded_tr,
    NVL(h.ded_other, 0) AS ded_other,
    NVL(h.ded_medical, 0) AS ded_medical,

    (NVL(h.ded_itax, 0) + NVL(h.ded_pf, 0) + NVL(h.ded_loan, 0) + NVL(h.ded_pfother, 0) + NVL(h.ded_ask, 0) +
     NVL(h.ded_other_loan, 0) + NVL(h.other_salary_deduction, 0) + NVL(h.ded_advsal, 0) + NVL(h.ded_lwop, 0) +
     NVL(h.ded_pick_drop, 0) + NVL(h.ded_tr, 0) + NVL(h.ded_other, 0) + NVL(h.ded_medical, 0)) AS tot_ded

FROM
    NEW_WAL_HISTORY h
JOIN
    employees e
ON
    h.emp_code = e.emp_id
WHERE
     h.payroll_date between '" . $from_date . "' and '" . $to_date . "' and h.ded_itax!='0' order by h.faculty_code ");
        //h.emp_code = '" . $input['emp_code'] . "'
        // AND h.faculty_code='".."';

        //dd($results);

        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('History of Emp');
        PDF::SetSubject('TCPDF Tutorial');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // ---------------------------------------------------------
        PDF::SetPageOrientation('L');
        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        //$userutl=url("https://ums.hamdard.edu.pk/public/assets/images/payslip-logo.jpg");
        $userutl = public_path('assets/images/payslip-logo.jpg');


        //$userutl="payslip-logo.jpg";
        PDF::Image($userutl, 48, 0, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
        PDF::SetXY(0, 0);
        // PDF::writeHTML('<img src="'.$userutl.'"  width="30px" height="30px">', true, false, false, false, '');
        //
        //        $image_file = 'images/Footerimage.jpg';


        PDF::SetFont('times', '', 18);
        PDF::Text(67, 3, "HAMDARD UNIVERSITY");

        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('times', '', 15);
        PDF::Text(66, 10, "A Project of Hamdard University");


        PDF::SetFont('times', '', 13);
        //        PDF::line(70,24,130,24);
        //PDF::Text(75, 18, "BANK LIST OF ".$input['faculty_code']);
        PDF::Text(75, 18, "Details of Employees Emoulments and Income Tax Deducted");

        PDF::SetFont('times', '', 13);
        //        PDF::line(70,24,130,24);
        PDF::Text(75, 24, "FOR THE MONTH OF " . date('M-Y', strtotime($from_date)) . '  -  ' . date('M-Y', strtotime($to_date)));

        PDF::SetFont('times', '', 10);
        //            PDF::line(62,30,138,30);
        PDF::Text(5, 5, "Date: " . date('d-M-Y'));


        ////
        //        PDF::SetFont('times', 'B', 11);
        //        PDF::Text(10, 35, "Code : ". $report_reader[0]->emp_code);
        ////
        //        PDF::SetFont('times', 'B', 11);
        //        PDF::Text(10, 40, "Name : ". $report_reader[0]->emp_name);
        ////
        //        PDF::SetFont('times', 'B', 11);
        //        PDF::Text(10, 45, "Desig : ". $report_reader[0]->designation);
        ////
        //        PDF::SetFont('times', 'B', 11);
        //        PDF::Text(10, 50, "App Nature : ". $report_reader[0]->app_nature);
        ////
        //        PDF::SetFont('times', 'B', 11);
        //        PDF::Text(10, 55, "Department : ". $report_reader[0]->department_name);
        ////
        ////
        //        PDF::SetFont('times', 'B', 11);
        //        PDF::Text(127, 35, "Status : ". $report_reader[0]->status);
        ////
        //        PDF::SetFont('times', 'B', 11);
        //        PDF::Text(125, 40, "  Grade : ". $report_reader[0]->grade);
        ////
        //        PDF::SetFont('times', 'B', 11);
        //        PDF::Text(127, 45, "Faculty : ". $report_reader[0]->faculty_code);
        ////
        //        PDF::SetFont('times', 'B', 11);
        //        PDF::Text(126, 50, " Date of Joining : ". date('d M Y',strtotime($report_reader[0]->joining_date)));
        //dd($results);

        PDF::SetFont('times', '', 10);
        $tbl = '<table cellspacing="0" cellpadding="3" border="1">
                                <tr>
                                <th width="40px"  align="center"><strong>S.No</strong></th>
                                <th width="100px"  align="center"><strong>Emp Code</strong></th>
                                <th width="200px"  align="center"><strong>Emp Name</strong></th>
                                <th width="100px"  align="center"><strong>Faculty </strong></th>
                                <th width="130px"  align="center"><strong>Basic Salary </strong></th>
                                <th width="130px"  align="center"><strong>Allowances</strong></th>
                                <th width="130px"  align="center"><strong>Total</strong></th>
                                <th width="130px"  align="center"><strong>Income Tax</strong></th>


                               </tr>';

        $tot_basic = 0;
        $tot_allowances = 0;
        $add_allowances = 0;
        $tot_ded_itax = 0;
        $tot_total = 0;

        foreach ($results as $key => $val) {

            $tbl .= '<tr  style="text-align: left;">';

            $tbl .= '<td align="center">' . ++$key . '</td>';
            $tbl .= '<td align="center">' . $val->emp_code . '</td>';
            $tbl .= ' <td align="center">' . $val->emp_name . '</td>';
            $tbl .= ' <td align="center">' . $val->faculty_code . '</td>';
            $tbl .= ' <td align="center">' . number_format($val->basic) . '</td>';
            $tot_basic += $val->basic;
            $add_allowances = $val->all_convey + $val->all_hrent + $val->all_medical + $val->all_utility + $val->all_enter + $val->all_nonprac + $val->all_phd + $val->all_senpost + $val->all_orderly + $val->all_other;
            $tbl .= ' <td align="center">' . number_format($add_allowances) . '</td>';
            $tot_allowances += $add_allowances;
            $total = $val->basic + $add_allowances;
            $tbl .= ' <td align="center">' . number_format($total) . '</td>';
            $tot_total += $total;

            $tbl .= ' <td align="center">' . number_format($val->ded_itax) . '</td>';
            $tot_ded_itax += $val->ded_itax;
            $tbl .= '</tr>';
        }


        $tbl .= '<tr>';
        $tbl .= '<td align="center"><strong></strong></td>';
        $tbl .= '<td align="center"><strong></strong></td>';
        $tbl .= '<td align="center"><strong></strong></td>';
        $tbl .= '<td align="center"><strong>Total</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($tot_basic) . '</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($tot_allowances) . '</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($tot_total) . '</strong></td>';
        $tbl .= '<td align="center"><strong>' . number_format($tot_ded_itax) . '</strong></td>';

        $tbl .= '</tr>';

        $tbl .= '</table>';



        PDF::SetXY(5, 35);
        PDF::writeHTML($tbl, false, false, false, false, '');

        PDF::Output('HU.pdf', 'I');
    }


    public function incomeTaxList(Request $request)
    {


        $input = $request->all();
        $payroll_date = date('Y-M-d', strtotime($input['payroll_date']));

        $faculty_code = DB::select("select faculty_code from new_wal_history where payroll_date='2024-JUL-31' group by faculty_code");

        //dd($faculty_code);
        //        foreach ($faculty_code as $val){
        //
        //            echo '<pre>';
        //            print_r($val->faculty_code);
        //
        //        }
        //exit;
        //        $report_reader=DB::select("SELECT * FROM (
        //    SELECT DISTINCT h.emp_code, e.emp_name, h.app_nature,d.designation,de.department_name, h.status, e.grade, h.faculty_code, h.joining_date, h.payroll_date
        //    FROM new_wal_history h, employees e,emp_designation d , departments de
        //    WHERE e.emp_id = h.emp_code
        //    and e.designation_id=d.designation_id
        //    and de.department_id=e.department_id
        //    AND h.emp_code = '".$input['emp_code']."'
        //    ORDER BY h.payroll_date DESC
        //)
        //WHERE ROWNUM = 1");
        //dd($report_reader);



        //h.emp_code = '" . $input['emp_code'] . "'
        // AND h.faculty_code='".."';

        //dd($results);

        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('History of Emp');
        PDF::SetSubject('TCPDF Tutorial');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // ---------------------------------------------------------
        PDF::SetPageOrientation('L');
        // set font
        //PDF::SetFont('times', 20);

        // add a page
        PDF::AddPage();

        // set some text to print

        //$userutl=url("https://ums.hamdard.edu.pk/public/assets/images/payslip-logo.jpg");
        $userutl = public_path('assets/images/payslip-logo.jpg');


        //$userutl="payslip-logo.jpg";
        PDF::Image($userutl, 48, 0, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
        PDF::SetXY(0, 0);
        // PDF::writeHTML('<img src="'.$userutl.'"  width="30px" height="30px">', true, false, false, false, '');
        //
        //        $image_file = 'images/Footerimage.jpg';


        PDF::SetFont('times', '', 18);
        PDF::Text(67, 3, "HAMDARD UNIVERSITY");

        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('times', '', 15);
        PDF::Text(66, 10, "A Project of Hamdard University");


        PDF::SetFont('times', '', 13);
        //        PDF::line(70,24,130,24);
        //PDF::Text(75, 18, "BANK LIST OF ".$input['faculty_code']);
        PDF::Text(75, 18, "Income Tax List");

        PDF::SetFont('times', '', 13);
        //        PDF::line(70,24,130,24);
        PDF::Text(75, 24, "FOR THE MONTH OF " . date('M-Y', strtotime($payroll_date)));

        PDF::SetFont('times', '', 10);
        //            PDF::line(62,30,138,30);
        PDF::Text(5, 5, "Date: " . date('d-M-Y'));


        ////
        //        PDF::SetFont('times', 'B', 11);
        //        PDF::Text(10, 35, "Code : ". $report_reader[0]->emp_code);
        ////
        //        PDF::SetFont('times', 'B', 11);
        //        PDF::Text(10, 40, "Name : ". $report_reader[0]->emp_name);
        ////
        //        PDF::SetFont('times', 'B', 11);
        //        PDF::Text(10, 45, "Desig : ". $report_reader[0]->designation);
        ////
        //        PDF::SetFont('times', 'B', 11);
        //        PDF::Text(10, 50, "App Nature : ". $report_reader[0]->app_nature);
        ////
        //        PDF::SetFont('times', 'B', 11);
        //        PDF::Text(10, 55, "Department : ". $report_reader[0]->department_name);
        ////
        ////
        //        PDF::SetFont('times', 'B', 11);
        //        PDF::Text(127, 35, "Status : ". $report_reader[0]->status);
        ////
        //        PDF::SetFont('times', 'B', 11);
        //        PDF::Text(125, 40, "  Grade : ". $report_reader[0]->grade);
        ////
        //        PDF::SetFont('times', 'B', 11);
        //        PDF::Text(127, 45, "Faculty : ". $report_reader[0]->faculty_code);
        ////
        //        PDF::SetFont('times', 'B', 11);
        //        PDF::Text(126, 50, " Date of Joining : ". date('d M Y',strtotime($report_reader[0]->joining_date)));
        //dd($results);

        //dd($faculty_code);

        PDF::SetFont('times', '', 10);


        //dd($faculty_code[0]->faculty_code);

        $tbl = '';

        foreach ($faculty_code as $val) {
            //    dd($val->faculty_code);
            $tbl .= '<table cellspacing="0" cellpadding="3" border="1">';
            $tbl .= '  <tr>
        <th width="100px"  align="center"><strong>Faculty Code</strong></th>
        <th width="100px"  align="center"><strong>' . $val->faculty_code . '</strong></th>
       </tr>';


            $tbl .= '        <tr>
                                <th width="40px"  align="center"><strong>S.No</strong></th>
                                <th width="159px"  align="center"><strong>Emp Code</strong></th>
                                <th width="500px"  align="center"><strong>Emp Name</strong></th>
                                <th width="300px"  align="center"><strong>Amount </strong></th>

                               </tr>';


            $results = DB::select("SELECT
    e.emp_name,
    h.emp_code,
    h.faculty_code,
    h.payroll_date,
    h.ACCOUNT_CAT,
    h.ACCOUNT_NO,
    h.APP_NATURE,
    h.STATUS,
    h.SALARY_CODE,
    h.basic,
    h.all_convey,
    h.all_hrent,
    h.all_medical,
    h.all_utility,
    h.all_other,
    h.all_dear,
    h.all_opp,
    h.all_senpost,
    h.ALL_ENTER,
    h.ALL_ORDERLY,
    h.ALL_PHD,
    h.ALL_NONPRAC,
    h.ALL_SUPP,
    h.ALL_TRANSP,
    (NVL(h.basic, 0) + NVL(h.all_medical, 0) + NVL(h.all_hrent, 0) + NVL(h.all_utility, 0) + NVL(h.all_other, 0) +
     NVL(h.all_dear, 0) + NVL(h.all_opp, 0) + NVL(h.all_senpost, 0) + NVL(h.ALL_ENTER, 0) + NVL(h.ALL_ORDERLY, 0) +
     NVL(h.ALL_PHD, 0)) AS gross,

    NVL(h.all_convey, 0) AS convience,
    NVL(h.all_transp, 0) AS communication,
    NVL(h.all_additional, 0) AS additional,
    NVL(h.house_rent_reimburs, 0) AS house_rent_reimb,
    NVL(h.transport_reimburs, 0) AS transport_reimburs,
    NVL(h.all_special_allowance, 0) AS all_special_allowance,
    NVL(h.all_other_fixed_allowance, 0) AS all_other_fixed_allowance,

    (NVL(h.all_convey, 0) + NVL(h.all_transp, 0) + NVL(h.all_additional, 0) + NVL(h.house_rent_reimburs, 0) +
     NVL(h.transport_reimburs, 0) + NVL(h.all_special_allowance, 0) + NVL(h.all_other_fixed_allowance, 0)) AS tot_constant_allow,

    (NVL(h.basic, 0) + NVL(h.all_medical, 0) + NVL(h.all_hrent, 0) + NVL(h.all_utility, 0) + NVL(h.all_other, 0) +
     NVL(h.all_dear, 0) + NVL(h.all_opp, 0)) +
    (NVL(h.all_convey, 0) + NVL(h.all_transp, 0) + NVL(h.all_additional, 0) + NVL(h.house_rent_reimburs, 0) +
     NVL(h.transport_reimburs, 0) + NVL(h.all_special_allowance, 0) + NVL(h.all_other_fixed_allowance, 0) +
     NVL(h.all_senpost, 0) + NVL(h.ALL_ENTER, 0) + NVL(h.ALL_ORDERLY, 0) + NVL(h.ALL_PHD, 0)) AS tot_gross,

    NVL(h.visiting, 0) AS visiting,
    NVL(h.examination, 0) AS examination,
    NVL(h.house_officers, 0) AS house_officers,
    NVL(h.fcps, 0) AS fcps,
    NVL(h.trainee, 0) AS stipend,
    NVL(h.daily_wages, 0) AS daily_wages,
    NVL(h.overtime, 0) AS overtime,
    NVL(h.transport_allowance, 0) AS transport_allowance,
    NVL(h.all_supp, 0) AS all_supp,
    NVL(h.increment_arrears, 0) AS increment_arrears,
    NVL(h.gratuity, 0) AS gratuity,
    NVL(h.leave_encashment, 0) AS leave_encashment,
    NVL(h.other_allowances, 0) AS other_allowances,

    (NVL(h.visiting, 0) + NVL(h.examination, 0) + NVL(h.house_officers, 0) + NVL(h.fcps, 0) + NVL(h.trainee, 0) +
     NVL(h.daily_wages, 0) + NVL(h.overtime, 0) + NVL(h.transport_allowance, 0) + NVL(h.all_supp, 0) +
     NVL(h.increment_arrears, 0) + NVL(h.gratuity, 0) + NVL(h.leave_encashment, 0) + NVL(h.other_allowances, 0)) AS tot_unpaid_salaries_other_remu,

    (NVL(h.visiting, 0) + NVL(h.examination, 0) + NVL(h.house_officers, 0) + NVL(h.fcps, 0) + NVL(h.trainee, 0) +
     NVL(h.daily_wages, 0) + NVL(h.overtime, 0) + NVL(h.transport_allowance, 0) + NVL(h.all_supp, 0) + NVL(h.increment_arrears, 0) +
     NVL(h.gratuity, 0) + NVL(h.leave_encashment, 0) + NVL(h.other_allowances, 0) + NVL(h.basic, 0) + NVL(h.all_medical, 0) +
     NVL(h.all_hrent, 0) + NVL(h.all_utility, 0) + NVL(h.all_other, 0) + NVL(h.all_dear, 0) + NVL(h.all_opp, 0)) +
    (NVL(h.all_convey, 0) + NVL(h.all_transp, 0) + NVL(h.all_additional, 0) + NVL(h.house_rent_reimburs, 0) +
     NVL(h.transport_reimburs, 0) + NVL(h.all_special_allowance, 0) + NVL(h.all_other_fixed_allowance, 0) + NVL(h.all_nonprac, 0) +
     NVL(h.all_senpost, 0) + NVL(h.ALL_ENTER, 0) + NVL(h.ALL_ORDERLY, 0) + NVL(h.ALL_PHD, 0)) AS tot_gross_including_other_remu,

    NVL(h.ded_itax, 0) AS ded_itax,
    NVL(h.ded_pf, 0) AS ded_pf,
    NVL(h.ded_loan, 0) AS ded_loan,
    NVL(h.ded_pfother, 0) AS ded_pfother,
    NVL(h.ded_ask, 0) AS ded_ask,
    NVL(h.ded_other_loan, 0) AS ded_other_loan,
    NVL(h.other_salary_deduction, 0) AS other_salary_deduction,
    NVL(h.ded_advsal, 0) AS ded_advsal,
    NVL(h.ded_lwop, 0) AS ded_lwop,
    NVL(h.ded_pick_drop, 0) AS ded_pick_drop,
    NVL(h.ded_tr, 0) AS ded_tr,
    NVL(h.ded_other, 0) AS ded_other,
    NVL(h.ded_medical, 0) AS ded_medical,

    (NVL(h.ded_itax, 0) + NVL(h.ded_pf, 0) + NVL(h.ded_loan, 0) + NVL(h.ded_pfother, 0) + NVL(h.ded_ask, 0) +
     NVL(h.ded_other_loan, 0) + NVL(h.other_salary_deduction, 0) + NVL(h.ded_advsal, 0) + NVL(h.ded_lwop, 0) +
     NVL(h.ded_pick_drop, 0) + NVL(h.ded_tr, 0) + NVL(h.ded_other, 0) + NVL(h.ded_medical, 0)) AS tot_ded

FROM
    NEW_WAL_HISTORY h
JOIN
    employees e
ON
    h.emp_code = e.emp_id
WHERE
     h.payroll_date ='" . $payroll_date . "' and h.ded_itax!='0' and faculty_code='" . $val->faculty_code . "' order by h.faculty_code ");



            $tot_basic = 0;
            $tot_allowances = 0;
            $add_allowances = 0;
            $tot_ded_itax = 0;
            $tot_total = 0;

            foreach ($results as $key => $val) {

                $tbl .= '<tr  style="text-align: left;">';

                $tbl .= '<td align="center">' . ++$key . '</td>';
                $tbl .= '<td align="center">' . $val->emp_code . '</td>';
                $tbl .= ' <td align="center">' . $val->emp_name . '</td>';


                $tbl .= ' <td align="center">' . number_format($val->ded_itax) . '</td>';

                $tbl .= '</tr>';
            }


            //        $tbl .= '<tr>';
            //        $tbl .= '<td align="center"><strong></strong></td>';
            //        $tbl .= '<td align="center"><strong></strong></td>';
            //        $tbl .= '<td align="center"><strong></strong></td>';
            //        $tbl .= '<td align="center"><strong>Total</strong></td>';
            //        $tbl .= '<td align="center"><strong>'.number_format($tot_basic).'</strong></td>';
            //        $tbl .= '<td align="center"><strong>'.number_format($tot_allowances).'</strong></td>';
            //        $tbl .= '<td align="center"><strong>'.number_format($tot_total).'</strong></td>';
            //        $tbl .= '<td align="center"><strong>'.number_format($tot_ded_itax).'</strong></td>';
            //
            //        $tbl .='</tr>';

            $tbl .= '<tr><td colspan="4" style="border: none">&nbsp;</td></tr>';
            $tbl .= '</table>';
        }

        PDF::SetXY(5, 50);
        PDF::writeHTML($tbl, false, false, false, false, '');

        PDF::Output('HU.pdf', 'I');
    }
}

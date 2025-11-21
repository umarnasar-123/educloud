<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeDetailsBKController extends Controller
{
    public function emptdetails(Request $request)
    {
        $usersss = DB::table('employees')->where('emp_status', 'Active')->get();
        $users = DB::table('employees')->get();
        $companies = DB::table('acc_companies')->get();
        $departments = DB::table('acc_department')->get();
        $natures = DB::table('appointment_nature')->get();
        $designations = DB::table('emp_designation')->get();
        $net_salaries = DB::table('payroll_history')->get();
        $bloods = DB::table('blood_groups')->get();
        $nationalities = DB::table('nationality')->get();
        $provinces = DB::table('province')->get();
        $cities = DB::table('city')->get();

        return view(
            'hr_emp_payroll_info.emp-details',
            compact(
                'users',
                'companies',
                'departments',
                'natures',
                'designations',
                'net_salaries',
                'bloods',
                'nationalities',
                'provinces',
                'cities',
            )
        );
    }

    public function emppayrollInfo(Request $request)
    {
        $emp_id = $request->input('emp_id');
        $emp_payroll_info = DB::table('emp_payroll_information')->get();

        $users = DB::table('employees')->where('salary_status', 'Active')->get();
        $usersss = DB::table('employees')->get();
        $companies = DB::table('acc_companies')->get();
        $departments = DB::table('acc_department')->get();
        $olddepartments = DB::table('departments')->get();
        $natures = DB::table('appointment_nature')->get();
        $designations = DB::table('emp_designation')->get();
        $net_salaries = DB::table('payroll_history')->get();
        $bloods = DB::table('blood_groups')->get();
        $nationalities = DB::table('nationality')->get();
        $provinces = DB::table('province')->get();
        $projects = DB::table('projects')->get();
        $cities = DB::table('city')->get();
        $name_title = DB::table('name_title')->get();

        return view(
            'hr_emp_payroll_info.create',
            compact(
                'emp_payroll_info',
                'users',
                'companies',
                'departments',
                'olddepartments',
                'natures',
                'designations',
                'projects',
                'name_title',
                'net_salaries',
                'bloods',
                'nationalities',
                'provinces',
                'cities',
            )
        );
    }

    public function emppayrollEdit(Request $request)
    {
        $emp_id = $request->input('emp_id');
        $emp_payroll_edit = DB::table('payrollcalcprojwise')->get();

        $users = DB::table('employees')->where('salary_status', 'Active')->get();
        $usersss = DB::table('employees')->get();
        $companies = DB::table('acc_companies')->get();
        $departments = DB::table('acc_department')->get();
        $olddepartments = DB::table('departments')->get();
        $natures = DB::table('appointment_nature')->get();
        $designations = DB::table('emp_designation')->get();
        $net_salaries = DB::table('payroll_history')->get();
        $bloods = DB::table('blood_groups')->get();
        $nationalities = DB::table('nationality')->get();
        $provinces = DB::table('province')->get();
        $projects = DB::table('projects')->get();
        $name_title = DB::table('name_title')->get();
        $cities = DB::table('city')->get();

        return view(
            'hr_emp_payroll_info.payroll-edit',
            compact(
                'emp_payroll_edit',
                'users',
                'companies',
                'departments',
                'olddepartments',
                'natures',
                'projects',
                'designations',
                'net_salaries',
                'bloods',
                'nationalities',
                'provinces',
                'cities',
                'name_title',
            )
        );
    }


    public function updatePayrollinformation(Request $request)
    {
        //dd($request->all());

        DB::table('emp_payroll_information')
            ->where('emp_id', $request->emp_id)
            ->update([
                'basic_salary' => $request->basic_salary,
                'non_practising' => $request->non_practising,
                'special_pay' => $request->special_pay,
                'medical' => $request->medical,
                'orderly' => $request->orderly,
                'phd' => $request->phd,
                'house_rent' => $request->house_rent,
                'entertainment' => $request->entertainment,
                'dearness' => $request->dearness,
                'utility' => $request->utility,
                'senior_post' => $request->senior_post,
                'opportunity' => $request->opportunity,
                'conveyance' => $request->conveyance,
                'comm_allow' => $request->comm_allow,
                'additional' => $request->additional,
                'house_rentreimburs' => $request->house_rent_reimburs,
                'transport_reimburs' => $request->transport_reimburs,
                'special_allow' => $request->special_allow,
                'otfixed_allow' => $request->ot_fixed_allow,
                'mphil' => $request->mphil,
                //'eobi' => $request->eobi ?? 0,
                //'seesi' => $request->seesi ?? 0,
                'pf_status' => $request->pf_status ?? 0,
                'pf' => $request->pf,
                //'income_tax' => $request->income_tax,
                'medical_insurance' => $request->medical_insurance,
                'gross_pay' => $request->gross_pay,
                'actual_gross' => $request->actual_gross,
            ]);

        DB::table('employees')
            ->where('emp_id', $request->emp_id)
            ->update([
                'rebate' => $request->rebate ?? 0,
            ]);

        return back()->with('status', 'Employees Payroll Information Updated Successfully')->with('emp_id', $request->emp_id);
    }

    public function updatePayrollUpdate(Request $request)
    {
        //dd($request->all());
        DB::table('payrollcalcprojwise')->where('emp_id', $request->emp_id)->update([
            'basic' => $request->input('basic'),
            'medical' => $request->input('medical'),
            'house_rent' => $request->input('house_rent'),
            'utility' => $request->input('utility'),
            'all_non_prac' => $request->input('all_non_prac'),
            'all_orderly' => $request->input('all_orderly'),
            'all_enter' => $request->input('all_enter'),
            'all_sen_post' => $request->input('all_sen_post'),
            'all_other' => $request->input('all_other'),
            'all_phd' => $request->input('all_phd'),
            'all_dear' => $request->input('all_dear'),
            'opportunity' => $request->input('opportunity'),
            'actual_gross' => $request->input('actual_gross'),
            'all_convey' => $request->input('all_convey'),
            'transport_reimburs' => $request->input('transport_reimburs'),
            'all_transp' => $request->input('all_transp'),
            'all_special_allowance' => $request->input('all_special_allowance'),
            'all_additional' => $request->input('all_additional'),
            'all_other_fixed_allow' => $request->input('all_other_fixed_allow'),
            'house_rent_reimburs' => $request->input('house_rent_reimburs'),
            'all_mphil' => $request->input('all_mphil'),
            'total_constant_allowances' => $request->input('total_constant_allowances'),
            'gross' => $request->input('gross_pay'),
            'visiting' => $request->input('visiting'),
            'examination' => $request->input('examination'),
            'house_officers' => $request->input('house_officers'),
            'fcps' => $request->input('fcps'),
            'trainee' => $request->input('trainee'),
            'daily_wages' => $request->input('daily_wages'),
            'overtime' => $request->input('overtime'),
            'transport_allowance' => $request->input('transport_allowance'),
            'all_supp' => $request->input('all_supp'),
            'increment_arrears' => $request->input('increment_arrears'),
            'gratuity' => $request->input('gratuity'),
            'leave_encashment' => $request->input('leave_encashment'),
            'other_allowances' => $request->input('other_allowances'),
            'total_gross_including_ot' => $request->input('total_gross_including_ot'),
            'ded_itax' => $request->input('ded_itax'),
            'pf_empcont' => $request->input('pf_empcont'),
            'pf_loan_ded' => $request->input('pf_loan_ded'),
            'of_other_ded' => $request->input('of_other_ded'),
            'home_app' => $request->input('home_app'),
            'other_loan_ded' => $request->input('other_loan_ded'),
            'advance_sal' => $request->input('advance_sal'),
            'other_salary_ded' => $request->input('other_salary_ded'),
            'lwop' => $request->input('lwop'),
            'ded_pick_drop' => $request->input('ded_pick_drop'),
            'educational_fee' => $request->input('educational_fee'),
            'others_ded' => $request->input('others_ded'),
            'medical_insur' => $request->input('medical_insur'),
            'total_deductions' => $request->input('total_deductions'),
            'net_salary' => $request->input('net_pay'),
        ]);

        return back()->with('status', 'Employees Payroll Edit Updated Successfully')->with('emp_id', $request->emp_id);
    }

    public function glEmpInfoPayrollUpdate(Request $request)
    {
        //dd($request->all());
        DB::table('gl_emp_info_payroll')->where('emp_id', $request->emp_id)->update([
            'cnic' => $request->input('cnic'),
            'ntn_no' => $request->input('ntn_no'),
            'phone' => $request->input('phone'),
            'email' => $request->input('email'),
            'app_nature' => $request->input('app_nature'),
            'address' => $request->input('address'),
            'bank_name' => $request->input('bank_name'),
            'account_no' => $request->input('account_no'),
            'account_type' => $request->input('account_type'),
        ]);

        return back()->with('status', 'Gl Employees Information Payroll Edit Updated Successfully')->with('emp_id', $request->emp_id);
    }


    public function glEmpInfoPayrollEdit(Request $request)
    {
        $emp_id = $request->input('emp_id');
        $gl_emp_info_payroll = DB::table('GL_EMP_INFO_PAYROLL')->get();

        $users = DB::table('employees')->where('salary_status', 'Active')->get();
        $usersss = DB::table('employees')->get();
        $companies = DB::table('acc_companies')->get();
        $appointment_nature = DB::table('appointment_nature')->get();
        $banks = DB::table('appointment_nature')->get();
        $banks_type = DB::table('appointment_nature')->get();
        $departments = DB::table('acc_department')->get();
        $olddepartments = DB::table('departments')->get();
        $natures = DB::table('appointment_nature')->get();
        $designations = DB::table('emp_designation')->get();
        $net_salaries = DB::table('payroll_history')->get();
        $bloods = DB::table('blood_groups')->get();
        $nationalities = DB::table('nationality')->get();
        $provinces = DB::table('province')->get();
        $projects = DB::table('projects')->get();
        $name_title = DB::table('name_title')->get();
        $cities = DB::table('city')->get();

        return view(
            'hr_emp_payroll_info.gl-emp-info-payroll',
            compact(
                'gl_emp_info_payroll',
                'users',
                'companies',
                'appointment_nature',
                'banks_type',
                'banks',
                'departments',
                'olddepartments',
                'natures',
                'projects',
                'designations',
                'net_salaries',
                'name_title',
            )
        );
    }

    public function glEmpPayrollHistory(Request $request)
    {
        $emp_id = $request->input('emp_id');
        // $gl_emp_payroll_history = DB::table('new_wal_history')->get();
        // dd('aa');

        $users = DB::table('employees')->where('salary_status', 'Active')->get();
        $usersss = DB::table('employees')->get();
        $companies = DB::table('acc_companies')->get();
        $departments = DB::table('acc_department')->get();
        $olddepartments = DB::table('departments')->get();
        $natures = DB::table('appointment_nature')->get();
        $designations = DB::table('emp_designation')->get();
        $projects = DB::table('projects')->get();
        $name_title = DB::table('name_title')->get();

        $users = DB::table('employees')->where('salary_status', 'Active')->get();

        return view(
            'hr_emp_payroll_info.gl-emp-payroll-history',
            compact(
                // 'gl_emp_payroll_history',
                'users',
                'companies',
                'departments',
                'olddepartments',
                'natures',
                'projects',
                'designations',
                'name_title',
            )
        );
    }

    public function glEmpPayrollHistorygetdata(Request $request)
    {
        $emp_id = $request->input('emp_code'); // Ensure the key matches your request
        $gl_emp_payroll_history = DB::table('new_wal_history')->where('emp_code', $emp_id)->orderby('payroll_date', 'desc')->get();
        $actualGross = 0;
        $totalConstantAllow = 0;
        $totalUnpaidSalaries = 0;
        $totalDeduction = 0;

        $rows = ''; // Initialize an empty string to hold rows
        foreach ($gl_emp_payroll_history as $history) {
            $actualGross = $history->basic + $history->all_medical + $history->all_hrent + $history->all_utility +
                $history->all_nonprac + $history->all_orderly + $history->all_enter + $history->all_senpost +
                $history->all_other + $history->all_phd + $history->all_dear + $history->all_opp;

            $totalConstantAllow = $history->all_convey +
                $history->transport_reimburs +
                $history->all_transp +
                $history->all_special_allowance +
                $history->all_additional +
                $history->all_other_fixed_allowance +
                $history->house_rent_reimburs +
                $history->all_mphil;

            $totalUnpaidSalaries = $history->visiting
                + $history->examination
                + $history->house_officers
                + $history->fcps
                + $history->trainee
                + $history->daily_wages
                + $history->overtime
                + $history->transport_allowance
                + $history->all_supp
                + $history->increment_arrears
                + $history->gratuity
                + $history->leave_encashment
                + $history->other_allowances;

            $totalDeduction = $history->ded_itax +
                $history->ded_pf +
                $history->ded_pfother +
                $history->ded_loan +
                $history->ded_ask +
                $history->ded_other_loan +
                $history->ded_advsal +
                $history->other_salary_deduction +
                $history->ded_lwop +
                $history->ded_pick_drop +
                $history->ded_other +
                $history->ded_medical;


            $rows .= '<tr>';
            $rows .= '<td class="text-nowrap">' . date('d-M-Y', strtotime($history->payroll_date)) . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->basic . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->all_medical . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->all_hrent . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->all_utility . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->all_nonprac . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->all_orderly . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->all_enter . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->all_senpost . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->all_other . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->all_phd . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->all_dear . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->all_opp . '</td>';
            $rows .= '<td class="text-nowrap">' . round($actualGross) . '</td>';

            $rows .= '<td class="text-nowrap">' . $history->all_convey . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->transport_reimburs . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->all_transp . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->all_special_allowance . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->all_additional . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->all_other_fixed_allowance . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->house_rent_reimburs . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->all_mphil . '</td>';
            $rows .= '<td class="text-nowrap">' . $totalConstantAllow . '</td>';
            $rows .= '<td class="text-nowrap">' . round($actualGross + $totalConstantAllow) . '</td>';

            $rows .= '<td class="text-nowrap">' . $history->visiting . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->examination . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->house_officers . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->fcps . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->trainee . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->daily_wages . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->overtime . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->transport_allowance . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->all_supp . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->increment_arrears . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->gratuity . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->leave_encashment . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->other_allowances . '</td>';
            $rows .= '<td class="text-nowrap">' . round($totalUnpaidSalaries) . '</td>';
            $rows .= '<td class="text-nowrap">' . round($actualGross + $totalConstantAllow + $totalUnpaidSalaries) . '</td>';

            $rows .= '<td class="text-nowrap">' . $history->ded_itax . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->ded_pf . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->ded_pfother . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->ded_loan . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->ded_ask . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->ded_other_loan . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->ded_advsal . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->other_salary_deduction . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->ded_lwop . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->ded_pick_drop . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->ded_other . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->ded_medical . '</td>';
            $rows .= '<td class="text-nowrap">' . round($totalDeduction) . '</td>';
            $rows .= '<td class="text-nowrap">' . round($actualGross + $totalConstantAllow + $totalUnpaidSalaries - $totalDeduction) . '</td>';

            //$rows .= '<td class="text-nowrap">' . $history->ded_tr . '</td>';
            //$rows .= '<td class="text-nowrap">' . $history->eobi . '</td>';

            $rows .= '<td class="text-nowrap">' . $history->app_nature . '</td>';
            $rows .= '<td class="text-nowrap"><span class="badge badge-success">' . $history->status . '</span></td>';
            $rows .= '<td class="text-nowrap">' . $history->bank_name . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->account_cat . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->account_no . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->remarks . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->faculty_code . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->dept_code . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->desig_code . '</td>';
            $rows .= '<td class="text-nowrap">' . $history->salary_code . '</td>';
            //$rows .= '<td class="text-nowrap">' . $history->expiry_date . '</td>';
            //$rows .= '<td class="text-nowrap">' . $history->renewal_date . '</td>';
            //$rows .= '<td class="text-nowrap">' . $history->non_teaching . '</td>';
            //$rows .= '<td class="text-nowrap">' . $history->study_leave . '</td>';
            //$rows .= '<td class="text-nowrap">' . $history->earned_leave . '</td>';
            //$rows .= '<td class="text-nowrap">' . $history->leave_frdate . '</td>';
            //$rows .= '<td class="text-nowrap">' . $history->leave_todate . '</td>';
            //$rows .= '<td class="text-nowrap">' . $history->sessi . '</td>';

            //$rows .= '<td class="text-nowrap">' . $history->teaching . '</td>';
            //$rows .= '<td class="text-nowrap">' . $history->joining_date . '</td>';
            //$rows .= '<td class="text-nowrap">' . $history->address . '</td>';
            //$rows .= '<td class="text-nowrap">' . $history->ntn_no . '</td>';
            $rows .= '</tr>';
        }

        return response()->json([
            'append_row' => $rows
        ]);
    }
}

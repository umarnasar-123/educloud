<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Auth;

class EmployeeDetailsController extends Controller
{
    public function emptdetails(Request $request)
    {
        // dd($request->all());
        // $userId = Auth::user()->emp_id;
        $userId = auth()->user()->emp_id;

        $people = array("1006642", "1006151", "1005713", "1006192", "1005152");

        if (in_array($userId, $people)) {
            $usersss = DB::table('employees')->where('emp_status', 'Active')->get();
            $users = DB::table('employees')
                ->join('faculties', 'employees.faculty_id', '=', 'faculties.faculty_id')
                // ->join('acc_department', 'acc_department.emp_id', '=', 'acc_department.faculty_id')
                ->select('employees.*', 'faculties.faculty', 'faculties.faculty_short_name')
                ->get();

            $companies = DB::table('acc_companies')->get();
            $departments = DB::table('acc_department')->get();
            $natures = DB::table('appointment_nature')->get();
            $designations = DB::table('emp_designation')->get();
            $net_salaries = DB::table('payroll_history')->get();
            $bloods = DB::table('blood_groups')->get();
            $faculties = DB::table('faculties')->get();
            $nationalities = DB::table('nationality')->get();
            $provinces = DB::table('province')->get();
            $cities = DB::table('city')->get();

            // $rights = DB::table('employee_rights')
            //     ->join('all_rights', 'employee_rights.page_no', '=', 'all_rights.page_no')
            //     ->select('employee_rights.*', 'all_rights.*')
            //     ->get();

            // $currentDate = Carbon::now();
            // $startDate = $currentDate->copy()->subMonth()->day(20); // Previous month ka 20
            // $endDate = $currentDate->day(20); // Current month ka 20

            // // Attendance data fetch karna
            // $attendances = DB::table('employees_attendance')
            //     ->whereBetween('attend_date', [$startDate, $endDate])
            //     ->get();

            return view(
                'hr_emp_payroll_info.emp-details',
                compact(
                    'users',
                    'companies',
                    'departments',
                    'natures',
                    'faculties',
                    'designations',
                    'net_salaries',
                    'bloods',
                    'nationalities',
                    'provinces',
                    'cities',
                    // 'rights',
                    // 'attendances',
                )
            );
        } else {
            return redirect()->back();
        }
    }

    public function getEmployeeRights(Request $request)
    {
        $employeeId = $request->employee_id;

        $rights = DB::table('employee_rights')->where('emp_id', $employeeId)
            ->join('all_rights', 'employee_rights.page_no', '=', 'all_rights.page_no')
            ->select('employee_rights.*', 'all_rights.*')
            ->get();

        return response()->json(['rights' => $rights]);
    }

    public function getEmployeeAttendance(Request $request)
    {
        $employeeId = $request->employee_id;

        $currentDate = Carbon::now();
        $startDate = $currentDate->copy()->subMonth()->day(20); // Previous month ka 20
        $endDate = $currentDate->day(20); // Current month ka 20

        // Attendance Data Fetch
        $attendances = DB::table('employees_attendance')->where('emp_id', $employeeId)
            ->whereBetween('attend_date', [$startDate, $endDate])
            ->get();

        return response()->json(['rights' => $attendances]);
    }

    public function stddetails(Request $request)
    {
        $userId = Auth::user()->emp_id;

        $people = array("1006642", "1006151", "1005713", "1006192", "1005152");
        if (in_array($userId, $people)) {
            $students = DB::table('students_enrollment_report')->where('status', 'Active')->cursor();
            $bloods = DB::table('blood_groups')->get();
            $student_pictures = DB::table('students_pictures')->first();

            return view(
                'hr_emp_payroll_info.std-details',
                compact(
                    'student_pictures',
                    'students',
                    'bloods',
                )
            );
        } else {
            return redirect()->back();
        }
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
        // dd($request->all());
        $payroll = DB::table('emp_payroll_information')->get();

        DB::table('emp_payroll_information_see')
            ->insert([
                'emp_id' => $payroll->emp_id,
                'basic_salary' => $payroll->basic_salary,
                'non_practising' => $payroll->non_practising,
                'special_pay' => $payroll->special_pay,
                'medical' => $payroll->medical,
                'orderly' => $payroll->orderly,
                'phd' => $payroll->phd,
                'house_rent' => $payroll->house_rent,
                'entertainment' => $payroll->entertainment,
                'dearness' => $payroll->dearness,
                'utility' => $payroll->utility,
                'senior_post' => $payroll->senior_post,
                'opportunity' => $payroll->opportunity,
                'conveyance' => $payroll->conveyance,
                'comm_allow' => $payroll->comm_allow,
                'additional' => $payroll->additional,
                'house_rentreimburs' => $payroll->house_rent_reimburs,
                'transport_reimburs' => $payroll->transport_reimburs,
                'special_allow' => $payroll->special_allow,
                'otfixed_allow' => $payroll->ot_fixed_allow,
                'mphil' => $payroll->mphil,
                'eobi_status' => $payroll->eobi_staus ?? 0,
                'seesi_status' => $payroll->seesi_status ?? 0,
                'pf_status' => $payroll->pf_status ?? 0,
                'pf' => $payroll->pf,
                //'income_tax' => $request->income_tax,
                'medical_insurance' => $payroll->medical_insurance,
                'gross_pay' => $payroll->gross_pay,
                'actual_gross' => $payroll->actual_gross,
            ]);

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
                'eobi_status' => $request->eobi_staus ?? 0,
                'seesi_status' => $request->seesi_status ?? 0,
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
        dd($request->all());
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
            'eobi' => $request->input('eobi'),
            'seesi' => $request->input('seesi'),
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
            'remarks' => $request->input('remarks'),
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
        //$gl_emp_payroll_history = DB::table('new_wal_history')->get();

        $users = DB::table('employees')->where('salary_status', 'Active')->get();
        $usersss = DB::table('employees')->get();
        $companies = DB::table('acc_companies')->get();
        $olddepartments = DB::table('departments')->get();
        $natures = DB::table('appointment_nature')->get();
        $departments = DB::table('acc_department')->get();
        $designations = DB::table('emp_designation')->get();
        $projects = DB::table('projects')->get();
        $name_title = DB::table('name_title')->get();

        $users = DB::table('employees')->where('salary_status', 'Active')->get();

        return view(
            'hr_emp_payroll_info.gl-emp-payroll-history',
            compact(
                //  'gl_emp_payroll_history',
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
            $rows .= '<td class="text-nowrap">';
            $userRights_edit_payrollhis = User::userhaspermission(10475);
            if ($userRights_edit_payrollhis == true) {
                $rows .= '<a href="' . route('employee.glEmpPayrollHistoryEdit', ['payroll_date' => $history->payroll_date, 'emp_code' => $history->emp_code]) . '" class="btn btn-clr btn-sm btn-primary" target="_blank">Edit</a>';
            } else {
                $rows .= '----';
            }
            $rows .= '</td>';

            //$rows .= '<td class="text-nowrap">' . $history->expiry_date . '</td>';
            //$rows .= '<td class="text-nowrap">' . $history->renewal_date . '</td>';
            //$rows .= '<td class="text-nowrap">' . $history->non_teaching . '</td>';
            //$rows .= '<td class="text-nowrap">' . $history->study_leave . '</td>';
            //$rows .= '<td class="text-nowrap">' . $history->earned_leave . '</td>';
            //$rows .= '<td class="text-nowrap">' . $history->leave_frdate . '</td>';
            //$rows .= '<td class="text-nowrap">' . $history->leave_todate . '</td>';
            //$rows .= '<td class="text-nowrap">' . $history->seesi . '</td>';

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

    public function glEmpPayrollHistoryEdit($payroll_date, $emp_code)
    {
        $glEmpPayrollHistoryEdit = DB::table('new_wal_history')->where('payroll_date', $payroll_date)->where('emp_code', $emp_code)->get();
        $appointment_nature = DB::table('appointment_nature')->get();
        $faculties = DB::table('faculties')->get();
        $departments = DB::table('departments')->get();
        $designations = DB::table('emp_designation')->get();
        $users = DB::table('employees')->where('salary_status', 'Active')->get();
        $name_title = DB::table('name_title')->get();
        $projects = DB::table('projects')->get();
        $olddepartments = DB::table('departments')->get();
        $natures = DB::table('appointment_nature')->get();


        return view(
            'hr_emp_payroll_info.gl-emp-payroll-history-edit',
            compact(
                'glEmpPayrollHistoryEdit',
                'appointment_nature',
                'designations',
                'departments',
                'olddepartments',
                'faculties',
                'natures',
                'users',
                'name_title',
                'projects',
            )
        );
    }


    public function glEmpPayrollHistoryUpdate(Request $request)
    {
        // dd('Sha');
        dd($request->all());
        $glEmpPayrollHistoryEdit = DB::table('new_wal_history')->where('payroll_date', $request->payroll_date)->where('emp_code', $request->emp_code)->update([
            'basic' => $request->input('basic'),
            'all_medical' => $request->input('all_medical'),
            'all_hrent' => $request->input('all_hrent'),
            'all_utility' => $request->input('all_utility'),
            'all_nonprac' => $request->input('all_nonprac'),
            'all_orderly' => $request->input('all_orderly'),
            'all_enter' => $request->input('all_enter'),
            'all_senpost' => $request->input('all_senpost'),
            'all_other' => $request->input('all_other'),
            'all_phd' => $request->input('all_phd'),
            'all_opp' => $request->input('all_opp'),


            'all_convey' => $request->input('all_convey'),
            'transport_reimburs' => $request->input('transport_reimburs'),
            'all_transp' => $request->input('all_transp'),
            'all_special_allowance' => $request->input('all_special_allowance'),
            'all_additional' => $request->input('all_additional'),
            'all_other_fixed_allowance' => $request->input('all_other_fixed_allowance'),
            'house_rent_reimburs' => $request->input('house_rent_reimburs'),
            'all_mphil' => $request->input('all_mphil'),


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


            'ded_itax' => $request->input('ded_itax'),
            'ded_pf' => $request->input('ded_pf'),
            'ded_pfother' => $request->input('ded_pfother'),
            'ded_loan' => $request->input('ded_loan'),
            'ded_ask' => $request->input('ded_ask'),
            'ded_other_loan' => $request->input('ded_other_loan'),
            'ded_advsal' => $request->input('ded_advsal'),
            'other_salary_deduction' => $request->input('other_salary_deduction'),
            'ded_lwop' => $request->input('ded_lwop'),
            'ded_pick_drop' => $request->input('ded_pick_drop'),
            'ded_other' => $request->input('ded_other'),
            'ded_medical' => $request->input('ded_medical'),


            'app_nature' => $request->input('app_nature'),
            // 'status' => $request->input('status'),
            'bank_name' => $request->input('bank_name'),
            'account_cat' => $request->input('account_cat'),
            'account_no' => $request->input('account_no'),
            'remarks' => $request->input('remarks'),
            'faculty_code' => $request->input('faculty_code'),
            'dept_code' => $request->input('dept_code'),
            'desig_code' => $request->input('desig_code'),
            'salary_code' => $request->input('salary_code'),

        ]);

        return back()->with('status', 'Gl Employees Information Payroll Edit Updated Successfully')->with('emp_id', $request->emp_id);
    }

    public function glEmpPayrollMonthHistorygetdata(Request $request)
    {
        //$emp_id = $request->input('emp_code');
        // $payroll_date = Carbon::parse($request->input('payroll_date'))->format('d-M-Y');
        $payroll_date = date('Y-m-d', strtotime($request->input('payroll_date')));

        // $gl_emp_payroll_history = DB::table('new_wal_history')
        //     ->whereRaw("TO_CHAR(TO_DATE(payroll_date, 'DD-MON-YY'), 'MON-YY') = ?", [$payroll_date])
        //     ->orderby('payroll_date', 'desc')
        //     ->get();

        $gl_emp_payroll_history = DB::table('new_wal_history')->where('payroll_date', $payroll_date)->orderby('emp_code', 'desc')->get();
        // dd($gl_emp_payroll_history);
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
            $rows .= '<td class="text-nowrap">' . $history->emp_code . '</td>';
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
            //$rows .= '<td class="text-nowrap">' . $history->seesi . '</td>';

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

    public function glEmpPayrollMonthHistory(Request $request)
    {
        $emp_id = $request->input('emp_id');
        $payroll_date = Carbon::parse($request->input('payroll_date'))->format('d-M-Y');
        // dd($payroll_date);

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
            'hr_emp_payroll_info.gl-emp-payroll-month-history',
            compact(
                //  'gl_emp_payroll_history',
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
}

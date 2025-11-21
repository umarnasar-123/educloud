<?php

namespace App\Http\Controllers\Transport;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TransportApplyLatePackageController extends Controller
{
    public  function index()
    {

//  $results = DB::table('student_ledger')->where('student_id','277-2017')->get();
// dd($results);

//   $data = [];
//         $addedClassCodeIds = [];
//         foreach ($results as $key => $value) {

//             $amount=DB::table('student_ledger')->where('student_id',$value->student_id)->sum('cr');
//             $get_1=DB::table('students_enrollment_report')->where('student_id',$value->student_id)->where('status','Active')->first();

//             if (!in_array($value->class_code_id, $addedClassCodeIds)) {
//                     $data[] = [
//                         'student_id' => $value->student_id,
//                     ];

//                     // Add the class_code_id to the tracking array
//                     $addedClassCodeIds[] = $value->student_id;
//                 }
//         }

        // *************************************************************************
        // $results = DB::table('students_enrollment_report')
        //     // ->whereNotIn('semester_id',[0,1,2])
        //     // ->where('faculty_id',1)
        //     ->where('semester_id', 10)
        //     ->where('status', 'Active')
        //     ->where('class_status', 'Running')
        //     ->orderby('class_code_id', 'desc')
        //     ->get();

        // $data = [];
        // $addedClassCodeIds = [];
        // foreach ($results as $key => $value) {

        //     // $semester_3=DB::table('student_course_registeration')->where('semester_id',3)->sum('amount');
        //     // $maxCreditHrs_1 = DB::table('student_course_registeration')
        //     // ->join('courses', 'student_course_registeration.course_id', '=', 'courses.course_id')
        //     // ->where('student_course_registeration.student_id', $value->student_id)
        //     // ->where('student_course_registeration.semester_id', 1)
        //     // ->max(DB::raw('CAST(courses.credit_hrs AS NUMBER)'));

        //     $maxCreditHrs_2 = DB::table('student_course_registeration')
        //         ->join('courses', 'student_course_registeration.course_id', '=', 'courses.course_id')
        //         ->where('student_course_registeration.student_id', $value->student_id)
        //         ->where('student_course_registeration.semester_id', 6)
        //         ->max(DB::raw('CAST(courses.credit_hrs AS NUMBER)'));

        //     $maxCreditHrs_2_fee = DB::table('student_course_registeration')
        //         ->join('courses', 'student_course_registeration.course_id', '=', 'courses.course_id')
        //         ->where('student_course_registeration.student_id', $value->student_id)
        //         ->where('student_course_registeration.semester_id', 6)
        //         ->where('courses.credit_hrs', $maxCreditHrs_2)
        //         ->max(DB::raw('CAST(student_course_registeration.amount AS NUMBER)'));

        //     $maxCreditHrs_3 = DB::table('student_course_registeration')
        //         ->join('courses', 'student_course_registeration.course_id', '=', 'courses.course_id')
        //         ->where('student_course_registeration.student_id', $value->student_id)
        //         ->where('student_course_registeration.semester_id', 7)
        //         ->max(DB::raw('CAST(courses.credit_hrs AS NUMBER)'));

        //     $maxCreditHrs_3_fee = DB::table('student_course_registeration')
        //         ->join('courses', 'student_course_registeration.course_id', '=', 'courses.course_id')
        //         ->where('student_course_registeration.student_id', $value->student_id)
        //         ->where('student_course_registeration.semester_id', 7)
        //         ->where('courses.credit_hrs', $maxCreditHrs_3)
        //         ->max(DB::raw('CAST(student_course_registeration.amount AS NUMBER)'));

        //     if ($maxCreditHrs_2_fee == $maxCreditHrs_3_fee && $maxCreditHrs_3_fee != null) {
        //         // Check if the class_code_id is not already in the $addedClassCodeIds array
        //         if (!in_array($value->class_code_id, $addedClassCodeIds)) {
        //             $data[] = [
        //                 // 'semester_1' => $maxCreditHrs_1,
        //                 'student_id' => $value->student_id,
        //                 'class_code_id' => $value->class_code_id,
        //                 'class_code' => $value->class_code,
        //                 'semester_2' => $maxCreditHrs_2,
        //                 'semester_2_fee' => $maxCreditHrs_2_fee,
        //                 'semester_3' => $maxCreditHrs_3,
        //                 'semester_3_fee' => $maxCreditHrs_3_fee
        //             ];

        //             // Add the class_code_id to the tracking array
        //             $addedClassCodeIds[] = $value->class_code_id;
        //         }
        //     }
        // }

        // dd($data);
        // $results = DB::table('bafl_online_fees_details')
        // ->join('student_bank_voucher_detail', 'student_bank_voucher_detail.voucher_no', '=', 'bafl_online_fees_details.challan_no')
        // ->join('transactions', 'transactions.issued_voucher_no', '=', 'student_bank_voucher_detail.voucher_no')
        // ->where('student_bank_voucher_detail.issue_date', '>=', '2024-07-01')
        // ->whereNull('transactions.student_id')
        // ->get();

        // // dd($results);
        // $data2 = [];

        // foreach ($results as $data) {
        //     // Fetch the student's ID based on `challan_no` from `student_bank_voucher_detail` table
        //     $std_id_get = DB::table('student_bank_voucher_detail')->where('voucher_no', $data->challan_no)->first();

        //     // Fetch the transaction detail based on `challan_no` from `transactions` table
        //     $transaction_detail = DB::table('transactions')->where('issued_voucher_no', $data->challan_no)
        //     ->where('transaction_date','>=','2024-07-01')
        //     ->first();

        //     if ($transaction_detail) {
        //         if (!isset($transaction_detail->student_id) && isset($std_id_get->student_id)) {
        //             // Optionally update the transaction's student_id if not set
        //             DB::table('transactions')->where('transaction_id', $transaction_detail->transaction_id)->update([
        //                 'student_id' => $std_id_get->student_id,
        //             ]);
        //             // $data2[] = $std_id_get->student_id . ' ' . $transaction_detail->transaction_id;
        //         } else {
        //             // $data2[] = $transaction_detail->student_id . ' ' . $transaction_detail->transaction_id;
        //             // Optional debugging dump if needed
        //             // dd($data2);
        //         }
        //     }
        // }

        // dd($data2);
        // $results=DB::table('new_wal_history')->where('payroll_date','2024-10-31')->get();
        // // dd($results);
        // $data55=[];
        // $data2=[];

        // foreach ($results as $key => $data) {
        //     $data55 = [
        //         'BASIC_SALARY' => $data->basic,
        //         'MEDICAL' => $data->all_medical,
        //         'HOUSE_RENT' => $data->all_hrent,
        //         'UTILITY' => $data->all_utility,
        //         'NON_PRACTISING' => $data->all_nonprac,
        //         'ORDERLY' => $data->all_orderly,
        //         'ENTERTAINMENT' => $data->all_enter,
        //         'SENIOR_POST' => $data->all_senpost,
        //         'SPECIAL_PAY' => $data->all_other,
        //         'PHD' => $data->all_phd,
        //         'DEARNESS' => $data->all_dear,
        //         'OPPORTUNITY' => $data->all_opp,
        //         'CONVEYANCE' => $data->all_convey,
        //         'TRANSPORT_REIMBURS' => $data->transport_reimburs,
        //         'COMM_ALLOW' => $data->all_transp,
        //         'SPECIAL_ALLOW' => $data->all_special_allowance,
        //         'ADDITIONAL' => $data->all_additional,
        //         'OTFIXED_ALLOW' => $data->all_other_fixed_allowance,
        //         'HOUSE_RENTREIMBURS' => $data->house_rent_reimburs,
        //         'MPHIL' => $data->all_mphil,
        //         'MEDICAL_INSURANCE' => $data->ded_medical,
        //         'PF' => $data->ded_pf,

        //     ];

        //        $abc= DB::table('emp_payroll_information')->where('emp_id',$data->emp_code)->first();
        //        if (isset($abc)) {
        //         $abc1= DB::table('emp_payroll_information')->where('emp_id',$data->emp_code)
        //         ->update($data55);
        //        }else {

        //         $abc1= DB::table('emp_payroll_information')->insert([
        //         'emp_id' => $data->emp_code,
        //         'BASIC_SALARY' => $data->basic,
        //         'MEDICAL' => $data->all_medical,
        //         'HOUSE_RENT' => $data->all_hrent,
        //         'UTILITY' => $data->all_utility,
        //         'NON_PRACTISING' => $data->all_nonprac,
        //         'ORDERLY' => $data->all_orderly,
        //         'ENTERTAINMENT' => $data->all_enter,
        //         'SENIOR_POST' => $data->all_senpost,
        //         'SPECIAL_PAY' => $data->all_other,
        //         'PHD' => $data->all_phd,
        //         'DEARNESS' => $data->all_dear,
        //         'OPPORTUNITY' => $data->all_opp,
        //         'CONVEYANCE' => $data->all_convey,
        //         'TRANSPORT_REIMBURS' => $data->transport_reimburs,
        //         'COMM_ALLOW' => $data->all_transp,
        //         'SPECIAL_ALLOW' => $data->all_special_allowance,
        //         'ADDITIONAL' => $data->all_additional,
        //         'OTFIXED_ALLOW' => $data->all_other_fixed_allowance,
        //         'HOUSE_RENTREIMBURS' => $data->house_rent_reimburs,
        //         'MPHIL' => $data->all_mphil,
        //         'MEDICAL_INSURANCE' => $data->ded_medical,
        //         'PF' => $data->ded_pf,
        //     ]);
        //         $data2[]=$data->emp_code;
        //        }
        // }

        //         dd($data2);
        /*
|--------------------------------------------------------------------------
|Student Fall Fee Change Change
|--------------------------------------------------------------------------
|
*/
        //         $results = DB::select("select * from update_transactions_query");
        //         // dd($results);
        //             $data=[];
        // //             $data2=[];
        //             foreach ($results as $key => $value) {

        // //         $checkit=DB::table('class_code_semester_fee')->where('class_code_id',$value->class_code_id)->min('per_crhr_fee');
        // //         if ($checkit==0) {

        // //             $data['info'][$key]='Old Amount: ' . $value->class_code_id.' New Amount: ' . round(1);
        // //         }     

        // //                 $data['other'][$key]=DB::table('class_code_semester_fee')->where('class_code_id',$value->class_code_id)->min('per_crhr_fee') . ' !!!!!!!Name: ' . $value->class_code_id;

        // //             $per_crhr_fee=0;
        // //         if ($value->semester_id=="3" || $value->semester_id=="4") {
        // //             $v_total_increment=$checkit * 10/100;
        // //             $per_crhr_fee=round($checkit+$v_total_increment);
        // //         } 
        // //         elseif ($value->semester_id=="5" || $value->semester_id=="6") {
        // //             $v_total_increment=$checkit * 20/100;
        // //             $per_crhr_fee=round($checkit+$v_total_increment);
        // //         }
        // //         elseif ($value->semester_id=="7" || $value->semester_id=="8") {
        // //             $v_total_increment=$checkit * 30/100;
        // //             $per_crhr_fee=round($checkit+$v_total_increment);
        // //         }
        // //         elseif ($value->semester_id=="9" || $value->semester_id=="10") {
        // //             $v_total_increment=$checkit * 40/100;
        // //             $per_crhr_fee=round($checkit+$v_total_increment);
        // //         }
        // //         else {
        // //             $data2[]='Class Code Id: ' . $value->class_code_id . ' Semester Id: ' . $value->semester_id;
        // //         }

        // //         $data['fee_increase'][$key]='Class Code ID: ' . $value->class_code_id.' Fee: ' . $per_crhr_fee;
        // // $data['fee_increase'][$key]= DB::table('transactions_detail')->where('transaction_id', $value->transaction_id)->where('cr', $value->cr)->where('cr','!=', null)
        // //         ->update([
        // //             'detail_account_id' => $value->detail_account_id
        // //         ]);

        //         }
        //             dd($data,$results);
        // Trial 

        // Get Student Fee By Class Code id & Semester id


        
        // $get_std_feeses=DB::table('clg_std_fee_update')->get();

        // // dd($get_std_feeses);

        // foreach ($get_std_feeses as $key => $value) {
        //     DB::table('student_extra_fee')->insert([
        //         'student_id' => $value->student_id,
        //         'semester_id' => 2,
        //         'transaction_date' => date('Y-m-d'),
        //         'detail_account_id' => 2,
        //         'narration' => 'College Recieved Amount',
        //         'cr' => $value->cr,
        //         'entry_date' => date('Y-m-d'),
        //         'entry_user' => '1005211'
        //     ]);
        //     DB::table('student_semester_fee')->insert(
        //         [
        //             'student_id'     => $value->student_id,
        //             'semester_id'     => 2,
        //             'installment_no'     => 1,
        //             'month'     => date('Y-m-d'),
        //             'detail_account_id'     => 2,
        //             'amount'     => $value->dr,
        //             'entry_date'     => date('Y-m-d'),
        //             'entry_user'     => '1005211'
        //          ]
        //         );
        // }
        // dd($get_std_feeses);
        // Get Student Fee By Class Code id & Semester id

        /*
|--------------------------------------------------------------------------
|Budget
|--------------------------------------------------------------------------
|
*/
        //     $results = DB::select("select * from proposed_annual_budget_items");
        //     // dd($results);
        // foreach ($results as $key => $value) {

        //     $get_sub_gl=DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code',$value->sub_gl_acc_code)->first();
        // DB::table('proposed_annual_budget_items')
        //  ->where(['sub_gl_acc_code' => $value->sub_gl_acc_code])
        //  ->update(['sub_gl_acc_title' => $get_sub_gl->sub_gl_acc]);
        // }
        // dd($results);
        //       $results = DB::select("select * from proposed_annual_budget_vacant_items");
        //     // dd($results);
        // foreach ($results as $key => $value) {

        //     $amount_t=$value->month_salary*6;
        // DB::table('proposed_annual_budget_vacant_items')
        //  ->where(['id' => $value->id])
        //  ->update(['total_annua_budget' => $amount_t]);
        // }
        // dd($results);

        /*
|--------------------------------------------------------------------------
|Student Fall Fee Change Change
|--------------------------------------------------------------------------
|
*/

        // $results = DB::select("select * from emp_salary_update");
        
        // $results = DB::select("select * from proposed_annual_budget_salaries_items");


         // dd($results);

        //     foreach ($results as $key => $value) {

            //  DB::table('proposed_annual_budget_salaries_items')
            //  ->where(['emp_id' => $value->emp_id])
            //  ->update(['gross_salary' => $value->gross_salary,'actual_gross_salary' => $value->actual_gross_salary]);
       


             //         $v_total_increment=$value->actual_gross_salary * $value->increment_rate/100;
        // $after_increment=$v_total_increment+$value->gross_salary;
        // $annual_salary=$after_increment*12;
        // DB::table('proposed_annual_budget_salaries_items')
        //      ->where(['emp_id' => $value->emp_id])
        //      ->update(['total_increment' => round($v_total_increment),'after_increment' => round($after_increment),'annual_gross_salary' =>round($annual_salary)]);
      


            //     }

            // dd($results);
        // Trial
        // $userinfo = session()->get('userinfo');

        // $rs = DB::table('students_enrollment_report')
        //             ->where('class_code', 'YMC-2021-BDS-MC')
        //             ->where('hostel_status', 'Active')
        //             ->get();

        //         dd($rs);

        // $data=[];
        //         foreach ($rs as $j) {

        //             $std_transport_status=DB::table('students_enrollment')
        //             ->where('student_id',$j->student_id)
        //             ->update([
        //                 'transport_status' => 'Active',
        //                 'transport_station_id' => 184
        //             ]);

        //                 // $v_semester_id = DB::table('main_class_codes')
        //                 //     ->where('class_code_id', DB::table('students_enrollment')
        //                 //         ->where('student_id', $j->student_id)
        //                 //         ->value('class_code_id'))
        //                 //     ->value('semester_id');


        //                 // $v_semester_id=16;
        //                 // $v_month_1='2024-02-01';
        //                 // $v_month_2='2024-03-01';
        //                 // $v_month_3='2024-04-01';
        //                 // $v_month_4='2024-05-01';

        //                 //     DB::table('student_transport_fee')->insert([
        //                 //         'student_id' => $j->student_id,
        //                 //         'semester_id' => $v_semester_id,
        //                 //         'for_month' => $v_month_1,
        //                 //         'installment_no' => 1,
        //                 //         'month' => $v_month_1,
        //                 //         'detail_account_id' => 398,
        //                 //         'amount' => '3100',
        //                 //         'entry_user' => $userinfo->emp_id,
        //                 //         'entry_date' => date('Y-m-d')
        //                 //     ]);

        //                 //     DB::table('student_transport_fee')->insert([
        //                 //         'student_id' => $j->student_id,
        //                 //         'semester_id' => $v_semester_id,
        //                 //         'for_month' => $v_month_2,
        //                 //         'installment_no' => 1,
        //                 //         'month' => $v_month_2,
        //                 //         'detail_account_id' => 398,
        //                 //         'amount' => '3100',
        //                 //         'entry_user' => $userinfo->emp_id,
        //                 //         'entry_date' => date('Y-m-d')
        //                 //     ]);

        //                 //     DB::table('student_transport_fee')->insert([
        //                 //         'student_id' => $j->student_id,
        //                 //         'semester_id' => $v_semester_id,
        //                 //         'for_month' => $v_month_3,
        //                 //         'installment_no' => 1,
        //                 //         'month' => $v_month_3,
        //                 //         'detail_account_id' => 398,
        //                 //         'amount' => '3100',
        //                 //         'entry_user' => $userinfo->emp_id,
        //                 //         'entry_date' => date('Y-m-d')
        //                 //     ]);

        //                 //      DB::table('student_transport_fee')->insert([
        //                 //         'student_id' => $j->student_id,
        //                 //         'semester_id' => $v_semester_id,
        //                 //         'for_month' => $v_month_4,
        //                 //         'installment_no' => 1,
        //                 //         'month' => $v_month_4,
        //                 //         'detail_account_id' => 398,
        //                 //         'amount' => '3100',
        //                 //         'entry_user' => $userinfo->emp_id,
        //                 //         'entry_date' => date('Y-m-d')
        //                 //     ]);

        //                 //     // *******

        //                 //     $data[]=[
        //                 //         'student_id' => $j->student_id,
        //                 //         'semester_id' => $v_semester_id,
        //                 //         'for_month' => '2024-02-01',
        //                 //         'installment_no' => 1,
        //                 //         'month' => '2024-02-01',
        //                 //         'detail_account_id' => 398,
        //                 //         'amount' => '3100',
        //                 //         'entry_user' => $userinfo->emp_id,
        //                 //         'entry_date' => date('Y-m-d')
        //                 //     ];
        //                     // Adjust the skip value and continue to the next batch
        //         }
        //         dd($data);

        $apply_package = DB::select("select max(month) as month,count(distinct student_id) Apply_On_Students,
        (select count(distinct student_id) from students_enrollment where transport_status='Active') as Current_Active_stds
        from student_transport_fee
        group by month
        order by month desc");
        return view('transport_work.apply_transport_late_fee.apply_transport_late_fee', ['apply_package' => $apply_package]);
    }

    public function store(Request $request)
    {
        ini_set('max_execution_time', 600);
        $validator = Validator::make($request->all(), [
            'no_of_month' => 'required',
            'faculty_id' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        } else {
            $start = Carbon::now()->startOfMonth();
            $due_date = $start->addDays(5);
            $current_date = Carbon::now();
            $data = [];

            if ($current_date >= $due_date) {
                $userinfo = $request->session()->get('userinfo');
                $v_no = null;
                $v_month = null;
                $v_for_month = null;
                $v_student_id = null;
                $v_semester_id = null;
                $v_amount = null;
                $v_transport_fee_id = null;

                DB::table('faculty_applied_transport_late_fee')->insert([
                    'faculty_id' => $request->faculty_id,
                    'month' => date('Y-m-d', strtotime($request->searchmonth)),
                ]);

                $rs = DB::table('students_enrollment')
                    ->join('main_class_codes', 'students_enrollment.class_code_id', '=', 'main_class_codes.class_code_id')
                    ->join('programs', 'main_class_codes.program_id', '=', 'programs.program_id')
                    ->whereNotNull('students_enrollment.transport_id')
                    ->where('students_enrollment.transport_status', 'Active')
                    ->where('main_class_codes.project_id', '1')
                    ->where('programs.faculty_id', $request->faculty_id)
                    ->select('students_enrollment.student_id', 'students_enrollment.transport_station_id')
                    ->get();

                foreach ($rs as $j) {
                    $v_amount = DB::select("select sum(nvl(dr,0)-nvl(cr,0)) as balance
                from student_transport_ledger a where student_id='" . $j->student_id . "'");

                    if ($request->searchmonth && $request->searchmonth && $v_amount[0]->balance > 0) {
                        $v_no = $request->no_of_month;

                        $v_semester_id = DB::table('main_class_codes')
                            ->where('class_code_id', DB::table('students_enrollment')
                                ->where('student_id', $j->student_id)
                                ->value('class_code_id'))
                            ->value('semester_id');
                        for ($i = 1; $i <= $v_no; $i++) {

                            DB::table('student_extra_transport_fee')->insert([
                                'student_id' => $j->student_id,
                                'semester_id' => $v_semester_id,
                                'transaction_date' => date('Y-m-d'),
                                'detail_account_id' => 2766,
                                'narration' => 'Late Fee Of' . ' ' . date('F-Y', strtotime($request->searchmonth)),
                                'dr' => '1000',
                                'entry_user' => $userinfo->emp_id,
                                'entry_date' => date('Y-m-d')
                            ]);

                            // $data=[
                            //     'student_id' => $j->student_id,
                            //     'semester_id' => $v_semester_id,
                            //     'transaction_date' => date('Y-m-d',strtotime($request->searchmonth)),
                            //     'detail_account_id' => 2766,
                            //     'narration' => 'Late Fee Of' . ' ' . date('F-Y',strtotime($request->searchmonth)),
                            //     'dr' => '1000',
                            //     'entry_user' => $userinfo->emp_id,
                            //     'entry_date' => date('Y-m-d')
                            // ];

                            // Adjust the skip value and continue to the next batch
                        }
                    }
                }
            } else {
                return redirect()->back()->with('error', "Package Can't Apply Before 15 Of Month");
            }
        }
        ini_set('max_execution_time', 120);
        return redirect()->back()->with('success', 'Late Fee Applied successfully');
    }

    public function get_faculty(Request $request)
    {
        $input = $request->all();

        $searchMonth = date('Y-m-d', strtotime($request->month));

        $faculty_list_dropdown = DB::select("
    SELECT faculties.faculty, faculties.faculty_id
    FROM students_enrollment
    JOIN main_class_codes ON students_enrollment.class_code_id = main_class_codes.class_code_id
    JOIN programs ON main_class_codes.program_id = programs.program_id
    JOIN faculties ON programs.faculty_id = faculties.faculty_id
    WHERE students_enrollment.transport_project_id IS NOT NULL
    AND students_enrollment.transport_id IS NOT NULL
    AND students_enrollment.transport_status = 'Active'
    GROUP BY faculties.faculty_id, faculties.faculty
    HAVING faculties.faculty_id NOT IN (
        SELECT DISTINCT faculty_id FROM faculty_applied_transport_late_fee WHERE month = ?
    )
", [$searchMonth]);

        $faculty_dropdown = '';
        $faculty_dropdown .= '<option value="">Select</option>';
        foreach ($faculty_list_dropdown as $row) {
            $faculty_dropdown .= '<option value="' . $row->faculty_id . '">' . $row->faculty . '</option>';
        }

        return response()->json([
            'faculty_dropdown' => $faculty_dropdown
        ]);
    }
}

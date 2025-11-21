<?php

namespace App\Http\Controllers\Transport;

use App\Http\Controllers\Controller;
use App\Models\Transports\StudentBankVoucherDetail;
use App\Models\Transports\Transport;
use App\Models\Transports\Transaction;
use App\Models\Transports\StudentTransportFee;
use Illuminate\Support\Facades\Validator;
use App\Models\Transports\TransportStation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Auth;

class TransportRegisterController extends Controller
{
    //
    public function edit($id)
    {


        $data = "";
        $emp_id = Auth::user()->emp_id;
        $student_id = $id;
        $search_message = true;

        if (isset($request->submitbtn)) {

            // dd($request);

            $search_message = false;


            $student_id = $request->searchstudents;

            $data = StudentEnrollment::whereIn('project_id', function ($query) use ($emp_id) {
                $query->select('project_id')
                    ->from(DB::raw("table(populate_projects('$emp_id'))"));
            })
                ->whereIn('faculty_id', function ($query) use ($emp_id) {
                    $query->select('faculty_id')
                        ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                })
                ->where('student_id', $id)->first();

            $data = StudentEnrollment::where('student_id', $id)->first();
        }

        if ($data != "") {

            $show_all_view = true;
        } else {

            $show_all_view = false;
        }

        $student_data = DB::select("select faculty_short_name,student_id,student_name,project_short_name,program_short_name,semester,class_code as class,current_address,student_cell_no

,transport_station_id,transport_id,transport_status,project_id

from students_enrollment_report

where student_id = '" . $id . "'");


        $transports = Transport::where('project_id', $student_data[0]->project_id)->get();

        $transport_stations = TransportStation::where('project_id', $student_data[0]->project_id)->get();

        $ledgers = DB::select("select

        rownum,

        transaction_Date,transaction_id,narration,

        semester_id,

        (select semester_name from semesters where semester_id=a.semester_id) as class,

        detail_account_id,

        (select detail_account_title from detail_chart_of_accounts

         where detail_account_id=a.detail_account_id) as account,

        dr,

        cr,

        sum(nvl(dr,0)-nvl(cr,0)) over (order by rownum,transaction_date,transaction_id,semester_id,detail_account_id,narration,dr,cr) as balance

        from student_transport_ledger a

        where student_id='" . $id . "'

        order by 1,transaction_Date,transaction_id,semester_id,detail_account_id,narration,dr,cr");

        $transport_station = DB::select("select transport_station,transport_station_id from transport_station where transport_station_id='" . $student_data[0]->transport_station_id . "'");

        $transport_id = DB::select("select transport_id,transport_name from transports where transport_id='" . $student_data[0]->transport_id . "'");

        return view('transport_work.transport_register_student.register_student', [
            'student_data' => $student_data,
            'transports' => $transports,
            'transport_stations' => $transport_stations,
            'ledgers' => $ledgers,
            'transport_id' => $transport_id,
            'transport_station' => $transport_station,
            'data' => $data,
            'student_id' => $student_id
        ]);
    }
    public function getCapacity(Request $request)
    {
        //                dd($request);
        $userprofile = $request->session()->get('userinfo');
        //        dd($request);
        //    dd($userprofile);
        $employee_id = $userprofile->emp_id;
        $search_data = DB::select("SELECT COUNT(a.student_id) as active_std, b.capacity
FROM transports b
INNER JOIN students_enrollment a ON b.transport_id = a.transport_id
WHERE b.transport_id = '" . $request->transport_id . "' AND a.transport_status = 'Active'
GROUP BY b.capacity");

        $output = [
            'response' => [
                'code' => 200,
                'data' => $search_data
            ]
        ];

        return response()->json($output);
    }

    public function update(Request $request)
    {

        $userprofile = $request->session()->get('userinfo');
        $transport_fee = DB::select("select * from students_enrollment_report where student_id = '" . $request->student_id . "'");
        $get_bank_id = DB::select("select detail_account_title,detail_account_id
        from detail_chart_of_accounts
        where detail_account_id in (select bank_id from transport_vouchers_banks where project_id='" . $transport_fee[0]->project_id . "')");
        $transport_id = DB::select("select fee_amount from transport_station where transport_station_id = '" . $request->transport_station_id . "'");
        $date = strtotime("+7 day");
        $v_c_no = DB::select('select voucher_no20.nextval from dual');
        $vv_nno = $v_c_no[0]->nextval . '' . date('y');
        $date = strtotime("+7 day");

        $student = DB::table('students_enrollment')
            ->where('student_id', $request->student_id)
            ->update([
                'transport_id' => $request->transport_id,
                'transport_station_id' => $request->transport_station_id,
                'transport_admission_date' => date('Y-m-d'),
                'transport_status' => $request->transport_status,
                //'transport_dropped_date'=>$request->transport_dropped_date,
                //'transport_dropped_reason'=>$request->transport_dropped_reason,
                'update_user' => $userprofile->emp_id,
                'update_date' => date('Y-m-d')
            ]);

        // $transport_fee_apply = StudentTransportFee::create([
        //     'student_id' => $request->student_id,
        //     'semester_id' => $transport_fee[0]->semester_id,
        //     'for_month' => date('Y-m-d'),
        //     'installment_no' => '1',
        //     'month' => date('Y-m-d'),
        //     'detail_account_id' => '2609',
        //     'amount' => 5000,
        //     'entry_date' => date('Y-m-d'),
        //     'entry_user' => $userprofile->emp_id,
        //     'remarks' => 'Registration Fee',
        //     'transaction_id' => null
        // ]);

        // $bankvoucher = StudentBankVoucherDetail::create([
        //     'student_id' => $request->student_id,
        //     'project_id' => $transport_fee[0]->project_id,
        //     'bank_id' => $get_bank_id[0]->detail_account_id,
        //     'entry_date' => date('Y-m-d'),
        //     'issue_date' => date('Y-m-d'),
        //     'due_date' => date('Y-m-d', $date),
        //     'voucher_no' => $vv_nno,

        //     'sno' => '1',
        //     'detail_account_id' => '2609',
        //     'amount' => $request->registration_fee,
        //     'status' => 'Pending',
        //     'class_code_id' =>$transport_fee[0]->class_code_id,
        //     'general_remarks' => 'Transport Registration Fee',
        //     'entry_user' => $userprofile->emp_id,
        //     'ledger_type' => 'Transport Related',
        //     'payment_method' => 'Voucher',
        //     'faculty_id' => $transport_fee[0]->faculty_id
        // ]);

        if ($request->monthly != null) {
            $transport_fee_apply2 = StudentTransportFee::create([
                'student_id' => $request->student_id,
                'semester_id' => $transport_fee[0]->semester_id,
                'for_month' => date('Y-m-d'),
                'installment_no' => '1',
                'month' => date('Y-m-d'),
                'detail_account_id' => '398',
                'amount' => $transport_id[0]->fee_amount,
                'entry_date' => date('Y-m-d'),
                'entry_user' => $userprofile->emp_id,
                'remarks' => 'First Month Fee',
                'transaction_id' => null
            ]);
            $bankvoucher = StudentBankVoucherDetail::create([
                'student_id' => $request->student_id,
                'project_id' => $transport_fee[0]->project_id,
                'bank_id' => $get_bank_id[0]->detail_account_id,
                'entry_date' => date('Y-m-d'),
                'issue_date' => date('Y-m-d'),
                'due_date' => date('Y-m-d', $date),
                'voucher_no' => $vv_nno,
                'sno' => '1',
                'detail_account_id' => '398',
                'amount' => $transport_id[0]->fee_amount,
                'status' => 'Pending',
                'class_code_id' => $transport_fee[0]->class_code_id,
                'general_remarks' => date('F-Y'),
                'entry_user' => $userprofile->emp_id,
                'ledger_type' => 'Transport Related',
                'payment_method' => 'Voucher',
                'faculty_id' => $transport_fee[0]->faculty_id
            ]);
        }
        // $std_balances=DB::select("select student_id,semester_id,detail_account_id,for_month,amount,remarks from student_transport_fee where student_id = '".$request->student_id."'
        // and transaction_id is null");
        //     foreach ($std_balances as $std_balancess){
        //         $detail_account_id = DB::select("select * from detail_chart_of_accounts where detail_account_id='" . $std_balancess->detail_account_id . "'");

        //     }
        return redirect('/studentcenter/vouchers/issuing-transport-vouchers?search_student=' . $request->student_id . '&submitbtn=submitbtn')->with('success', 'Registered Successfully');
    }
    public function transportListAgainstStudent(Request $request)
    {
        //        dd($request);
        $transport_list = DB::select("select transport_id,transport_name,capacity,
        (select count(*) from students_enrollment where transport_id=a.transport_id and transport_status='Active') Reg_Active_Stds
        from transports a");
        //        dd($transport_list);
        return view('transport_work.transport_gainst_std.transport_gainst_std', ['transport_list' => $transport_list]);
    }
    public function transportStationListAgainstStudent(Request $request)
    {
        //        dd($request);
        $transport_station_list = DB::select("   select transport_station_id,transport_station,
        (select count(*) from students_enrollment where transport_station_id=a.transport_station_id and transport_status='Active') Reg_Active_Stds
        from transport_station a");
        //        dd($transport_list);
        return view('transport_work.transport_station_against_student.transport_station_against_student', ['transport_station_list' => $transport_station_list]);
    }
    public function transportSummarizeReport(Request $request)
    {
        //        dd($request);
        $summarize = DB::select("SELECT COUNT(a.student_id) AS student_count,
       b.transport_station_id,
       b.transport_station,
       c.transport_id,
       c.transport_name
FROM students_enrollment a
INNER JOIN transport_station b
    ON a.transport_station_id = b.transport_station_id
INNER JOIN transports c
    ON a.transport_id = c.transport_id
WHERE a.transport_status = 'Active'
GROUP BY b.transport_station_id, b.transport_station, c.transport_id, c.transport_name");
        //        dd($summarize);
        return view('transport_work.transport_summarize_report.transport_summarize_report', ['summarize' => $summarize]);
    }
}

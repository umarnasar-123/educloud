<?php

namespace App\Http\Controllers\Hostel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Session;

class HostelVoucherController extends Controller
{
    //
    public function index()
    {
        $pending_balances = [];
        $transport_ledgers = [];
        $transport_fee_pacakge = [];
        $voucher_history = [];
        $extra_fee_pkg = [];
        return view('hostel.hostel_voucher.issuing_voucher', [
            'transport_ledgers' => $transport_ledgers, 'pending_balances' => $pending_balances, 'transport_fee_pacakge' => $transport_fee_pacakge, 'voucher_history' => $voucher_history, 'extra_fee_pkg' => $extra_fee_pkg
        ]);
    }
    public function getStudentHostelHistory(Request $request)
    {
        //        dd($request->searchstd);
        Session::put('student_id', $request->searchstd);
        //        dd($std_id);
        $print_vcno = [];

        $std_id = $request->session()->get('student_id');
        //        dd($userinfo);
        $data = DB::select("select student_name, father_name, a.student_id, gender, b.student_id picstdid,
    case
     when gender='Male' then
          student_name||' S/O '||father_name
     else
          student_name||' D/O '||father_name
     end name_display,
    admission_Status, status,
    case
      when hostel_status='Active' then
           hostel_status
       else
           hostel_status||' '||hostel_dropped_date
    end hostel_status,
    case
      when transport_status='Check' then
           transport_Status
       else
           transport_status||' '||transport_dropped_date
    end transport_status,
    class_code||' ('||semester||') - '||class_code_id||' - '||project||' - '||faculty as class
     from students_enrollment_report a, students_pictures b
     where a.student_id=b.student_id(+)
     and a.student_id='" . $request->searchstd . "'");
        //        dd($data);
        //        $data = StudentBankVoucherDetail::latest('voucher_no')->first();

        $pending_balances = DB::select("select detail_account_id,
        (select detail_account_title from detail_chart_of_accounts
         where detail_account_id=a.detail_account_id) account,
        nvl(sum(dr),0)-nvl(sum(cr),0) as balance
          from student_hostel_ledger1 a
         where student_id='" . $request->searchstd . "'
        and '" . $request->searchstd . "' is not null
         group by detail_account_id
        order by  detail_account_id");
        //        dd($pending_balances);
        //        *************************TRANSPORT LEGDGER***************************************
        $transport_ledgers = DB::select("select
transaction_Date,transaction_id,narration,
semester_id,
(select semester_name from semesters where semester_id=a.semester_id) as class,
detail_account_id,
(select detail_account_title from detail_chart_of_accounts
 where detail_account_id=a.detail_account_id) as account,
dr,
cr,
sum(nvl(dr,0)-nvl(cr,0)) over (order by transaction_date,transaction_id,semester_id,detail_account_id,narration,dr,cr) as balance
from student_hostel_ledger a
        where student_id='" . $std_id . "'
        and '" . $std_id . "' is not null
        order by transaction_Date,transaction_id,semester_id,detail_account_id,narration,dr,cr
        ");
        //        ******************************************************************
        //        ************************TRANSPORT FEE PACKAGE***********************************************
        $transport_fee_pacakge = DB::select("select
SEMESTER_ID,
(select semester_name from semesters where semester_id=a.semester_id) as semester,
INSTALLMENT_NO,
MONTH,
for_month,
remarks,
detail_account_id,
(select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id) as Account,
Amount
from STUDENT_HOSTEL_FEE a
where  student_id='" . $std_id . "'
and '" . $std_id . "' is not null
order by month,installment_no,semester");
        //        *****************************************************************
        //        ******************************VOUCHER HISTORY*************************************
        $voucher_history = DB::select("SELECT ENTRY_DATE,VOUCHER_NO,SNO,BANK_ID,ISSUE_DATE,DUE_DATE,status,
DETAIL_ACCOUNT_ID,
(select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id) as Account,
AMOUNT,
(select emp_name from employees where emp_id=a.entry_user) as Entry_By,
Payment_Method
from student_bank_voucher_detail a
where student_id='" . $std_id . "'
and ledger_type='Hostel Related'
and '" . $std_id . "' is not null
order by to_Date(entry_Date) desc,voucher_no desc,sno
");
        //        dd($voucher_history);
        //        ****************************************************************************************
        //        *******************EXTRA FEE HOSTEK PACKAGE******************************************************
        $extra_fee_pkg = DB::select("select
student_id,
transaction_Date,
semester_id,
(select semester_name from semesters where semester_id=a.semester_id) semester,
detail_account_id,
(select detail_account_title from detail_chart_of_accounts where detail_Account_id=a.detail_account_id) as Account,
narration,
dr,
cr,
entry_user,
(select emp_name from employees where emp_id=a.entry_user) as Entry_by
from STUDENT_EXTRA_HOSTEL_FEE a
where  student_id='" . $std_id . "'
and '" . $std_id . "' is not null
order by transaction_Date desc");
        //        **********************************************************
        return view('hostel.hostel_voucher.issuing_voucher', [
            'data' => $data, 'print_vcno' => $print_vcno,
            'pending_balances' => $pending_balances, 'transport_ledgers' => $transport_ledgers,
            'transport_fee_pacakge' => $transport_fee_pacakge, 'print_vcno' => $print_vcno, 'voucher_history' => $voucher_history, 'extra_fee_pkg' => $extra_fee_pkg
        ]);
    }
}

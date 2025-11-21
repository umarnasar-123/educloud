<?php

namespace App\Http\Controllers\Transport;

use App\Models\Transports\Transaction;
use App\Models\Transports\StudentBankVoucherDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Session;
use App\Http\Controllers\Controller;
use PDF;

class TransportAllStudentVoucherController extends Controller
{
    //
    public function index()
    {
        $data = [];
        $pending_balances = [];
        $print_vcno = [];
        $transport_ledgers = [];
        $voucher_history = [];
        $transport_fee_pacakge = [];
        return view('transport_work.transport_all_std_voucher.transport_all_std_voucher', ['data' => $data, 'print_vcno' => $print_vcno, 'pending_balances' => $pending_balances, 'transport_ledgers' => $transport_ledgers, 'transport_fee_pacakge' => $transport_fee_pacakge, 'voucher_history' => $voucher_history]);
    }
    public function getStudentTransportHistory(Request $request)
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
      when transport_status='Active' then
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
          from student_transport_ledger1 a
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
        from student_transport_ledger a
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
detail_account_id,
(select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id) as Account,
Amount
from STUDENT_TRANSPORT_FEE a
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
and ledger_type='Transport Related'
and '" . $std_id . "' is not null
order by to_Date(entry_Date) desc,voucher_no desc,sno");
        //        dd($voucher_history);
        //        ****************************************************************************************
        return view('transport_work.transport_all_std_voucher.transport_all_std_voucher', ['data' => $data, 'print_vcno' => $print_vcno, 'pending_balances' => $pending_balances, 'transport_ledgers' => $transport_ledgers, 'transport_fee_pacakge' => $transport_fee_pacakge, 'print_vcno' => $print_vcno, 'voucher_history' => $voucher_history]);
    }
    public function generateAllStudentVoucher(Request $request)
    {
        //        dd($request);
        $std_id = $request->session()->get('student_id');
        $voucher_no = DB::select("
        select max(voucher_no) as v_no from student_bank_voucher_detail
        ");
        //        dd($voucher_no[0]->v_no);
        //        ("SELECT voucher_no FROM STUDENT_BANK_VOUCHER_DETAIL
        //        WHERE voucher_no = (
        //                SELECT MAX(voucher_no)
        //                FROM STUDENT_BANK_VOUCHER_DETAIL
        //        )");
        //        $vcno_f=substr($voucher_no[0]->v_no,0,6);
        ////        dd($vcno_f+1);
        //        $v_c_no=$vcno_f+1;
        //        dd($v_c_no);
        $v_c_no = DB::select('select voucher_no20.nextval from dual');
        //        dd($v_c_no[0]->nextval);
        $req_vcno = $v_c_no[0]->nextval . '' . '23';
        //        dd($req_vcno);
        $student_in = DB::select("select * from students_enrollment_report where student_id = '" . $std_id . "'");
        $genrate_voucher = DB::select("select * from student_transport_fee where student_id = '" . $std_id . "'
        and transaction_id is null");
        //        dd($student_in[0]->department_id);
        $userinfo = $request->session()->get('userinfo');
        $date = strtotime("+7 day");
        //dd($date);
        $student_name = DB::select("select student_name from students_enrollment where student_id = '" . $std_id . "'");
        $amount = DB::select("select sum(nvl(dr,0)-nvl(cr,0)) as balance
        from student_transport_ledger a
        where student_id='" . $std_id . "'");
        //        dd($amount[0]->balance);
        //$testd=DB::select("select DATEFROMPARTS(YEAR(@mydate),MONTH(@mydate),1)");
        //dd($testd);
        //        dd($student_in[0]->student_id);
        $voucher_no = [];
        $print_vcno = [];
        $bankvoucher = StudentBankVoucherDetail::create([
            'student_id' => $student_in[0]->student_id,
            'project_id' => $student_in[0]->project_id,
            'bank_id' => '1',
            'entry_date' => date('Y-m-d'),
            'issue_date' => date('Y-m-d'),
            'due_date' => date('Y-m-d', $date),
            'voucher_no' => $req_vcno,
            'sno' => '209',
            'detail_account_id' => '398',
            'amount' => $amount[0]->balance,
            'status' => 'Pending',
            'class_code_id' => $student_in[0]->class_code_id,
            'general_remarks' => $request->general_remarks,
            'entry_user' => $userinfo->emp_id,
            'ledger_type' => 'Transport Related',
            'payment_method' => 'Voucher',
            'faculty_id' => $student_in[0]->faculty_id,
            'department_id' => $student_in[0]->department_id,
            //            'student_email' =>$student_in[0]->father_email

        ]);
        //dd($bankvoucher->voucher_no);
        $voucher = DB::select("select STUDENT_ID,BANK_ID,ISSUE_DATE,DUE_DATE,entry_Date,sno,DETAIL_ACCOUNT_ID,
(select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id) Account,AMOUNT,
amount as amount_display
from STUDENT_BANK_VOUCHER_DETAIL a
where student_id='" . $std_id . "'
and   voucher_no='" . $bankvoucher->voucher_no . "'
and '" . $std_id . "' is not null
order by sno
");
        //dd($voucher);
        $bank_title = DB::select("select detail_account_id,detail_account_title from detail_chart_of_accounts
where detail_account_id='209'
or detail_account_id='212'
or detail_account_id='1112'");
        //        dd($bank_title);
        //        $date = strtotime("+7 day");

        return view('transport_work.transport_all_std_voucher.generate_indivisual_std_voucher', ['voucher' => $voucher, 'bank_title' => $bank_title, 'bankvoucher' => $bankvoucher, 'voucher_no' => $voucher_no, 'print_vcno' => $print_vcno, 'date' => $date]);
    }
    public function updateVoucher(Request $request)
    {
        //        dd($request->voucher_no);
        $std_id = $request->session()->get('student_id');
        //        dd($std_id);
        $userinfo = $request->session()->get('userinfo');
        $date = strtotime("+7 day");
        //        dd($date);

        $validator = Validator::make($request->all(), [
            //            'general_remarks' => 'string|max:255',
        ]);
        //        dd($validator);
        if ($validator->fails()) {
            dd('errors');
            return redirect()->back()->withErrors($validator)->withInput();
        } else {

            $student = DB::table('Student_Bank_Voucher_Detail')
                ->where('voucher_no', $request->voucher_no)
                ->update([
                    //                'student_id' =>$student_in[0]->student_id ,
                    //                'project_id' => $student_in[0]->project_id,
                    'bank_id' => '1',
                    'entry_date' => date('Y-m-d'),
                    'issue_date' => date('Y-m-d'),
                    'due_date' => date('Y-m-d', $date),
                    //                    'voucher_no' => $request->voucher_no,
                    //                'sno' => '209' ,
                    //                'detail_account_id' =>'398' ,
                    'amount' => $request->amount,
                    //                'status' => 'Pending',
                    //                'class_code_id' => $student_in[0]->class_code_id,
                    'general_remarks' => $request->general_remarks,
                    'entry_user' => $userinfo->emp_id,
                    'ledger_type' => 'Transport Related',
                    'payment_method' => $request->payment_method,
                    //                'faculty_id' => $student_in[0]->faculty_id,
                    //                'department_id' => $student_in[0]->department_id,
                    //            'student_email' =>$student_in[0]->father_email
                ]);
            //        dd($student);
            //        ********************************************************************************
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
      when transport_status='Active' then
           transport_Status
       else
           transport_status||' '||transport_dropped_date
    end transport_status,
    class_code||' ('||semester||') - '||class_code_id||' - '||project||' - '||faculty as class
     from students_enrollment_report a, students_pictures b
     where a.student_id=b.student_id(+)
     and a.student_id='" . $std_id . "'");
            //        dd($data);
            //        $data = StudentBankVoucherDetail::latest('voucher_no')->first();
            $print_vcno = DB::select("SELECT voucher_no,amount,issue_date,due_date FROM
        STUDENT_BANK_VOUCHER_DETAIL
        WHERE voucher_no = (
        SELECT MAX(voucher_no)
        FROM STUDENT_BANK_VOUCHER_DETAIL
        where student_id = '" . $std_id . "'
)");
            //        dd($print_vcno[0]->issue_date);
            $acc_title = DB::select("select detail_account_title from detail_chart_of_accounts where detail_account_id = '398'");
            //        dd($acc_title[0]->detail_account_title);
            //        ******************************************************************
            //        *************************PENDING BALANCES****************************
            $pending_balances = DB::select("select detail_account_id,
(select detail_account_title from detail_chart_of_accounts
 where detail_account_id=a.detail_account_id) account,
nvl(sum(dr),0)-nvl(sum(cr),0) as balance
  from student_transport_ledger1 a
 where student_id='" . $std_id . "'
and '" . $std_id . "' is not null
 group by detail_account_id
order by  detail_account_id");
            //        (************************************************************************?*)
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
        from student_transport_ledger a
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
        detail_account_id,
        (select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id) as Account,
        Amount
        from STUDENT_TRANSPORT_FEE a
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
        and ledger_type='Transport Related'
        and '" . $std_id . "' is not null
        order by to_Date(entry_Date) desc,voucher_no desc,sno");
            //        dd($voucher_history[0]->voucher_no);
            //        ****************************************************************************************
        }
        return view('transport_work.transport_all_std_voucher.transport_all_std_voucher', ['student' => $student, 'data' => $data, 'print_vcno' => $print_vcno, 'acc_title' => $acc_title, 'pending_balances' => $pending_balances, 'transport_ledgers' => $transport_ledgers, 'transport_fee_pacakge' => $transport_fee_pacakge, 'voucher_history' => $voucher_history, 'std_id' => $std_id]);
    }
    public function printAllStudentVoucher(Request $request)
    {
        //        dd($request);
        //        *************************TRANSPORT LEGDGER***************************************
        \Illuminate\Support\Facades\Config::set('tcpdf.page_orientation', 'L');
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
        from student_transport_ledger a
        where student_id='" . $request->student_id . "'
        and '" . $request->student_id . "' is not null
        order by transaction_Date,transaction_id,semester_id,detail_account_id,narration,dr,cr
        ");
        //        ******************************************************************
        //        dd($transport_ledgers[0]->class);
        //        *************************PENDING BALANCES****************************
        $pending_balances = DB::select("select detail_account_id,
        (select detail_account_title from detail_chart_of_accounts
         where detail_account_id=a.detail_account_id) account,
        nvl(sum(dr),0)-nvl(sum(cr),0) as balance
          from student_transport_ledger1 a
         where student_id='" . $request->student_id . "'
        and '" . $request->student_id . "' is not null
         group by detail_account_id
        order by  detail_account_id");
        //        (************************************************************************?*)
        //        dd($pending_balances[0]->account);
        //*******************************Voucher No************************************************
        $print_vcno = DB::select("SELECT voucher_no,amount,issue_date,due_date FROM
        STUDENT_BANK_VOUCHER_DETAIL
        WHERE voucher_no = (
        SELECT MAX(voucher_no)
        FROM STUDENT_BANK_VOUCHER_DETAIL
        where student_id = '" . $request->student_id . "'
)");
        //        *******************************************************************
        //dd($print_vcno);

        $userinfo = $request->session()->get('userinfo');
        PDF::reset();
        //        PDF::SetCreator(PDF_CREATOR);
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle(' Profile');
        PDF::SetSubject('Employee Profile');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // remove default header/footer
        PDF::setPrintHeader(false);
        PDF::setPrintFooter(false);

        // set default monospaced font
        // PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

        // set auto page breaks
        PDF::SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        // set font
        PDF::AddPage();
        PDF::SetFont('helvetica', 'B', 8);
        PDF::Text(55, 2, "Bank Copy");
        //        PDF::SetFont('helvetica','R', 9);

        //        PDF::Text(2, 3, "Emp No: HU/EP/".$clg_std_fee[0]->std_id);
        //        PDF::Text(2, 8, "Date: ".date('d-M-y'));

        $logo = url("/public/assets/images/favicon.png");
        PDF::Image($logo, -1, 0, 29, 28, 'PNG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();
        $dates = date('Y-m-d', time());
        //        dd(date('Y-m-d', strtotime('+7 days)));
        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        // $img_file = url("/public/assets/images/logo-hu-20.jpg");
        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        // PDF::Image($img_file, 18, 90, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        //PDF::Rect(0, 0, PDF::getPageWidth(),    PDF::getPageHeight(), 'DF', "",  array(220, 220, 200));
        //        PDF::Rect(0, 28, PDF::getPageWidth(),   49, 'DF', "",  array(209, 226, 216));

        PDF::SetFont('helvetica', 'B', 9.5);
        PDF::Text(249, 9, "HAMDARD  UNIVERSITY");
        //
        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 7.5);
        PDF::Text(249, 13, "IN PURSUIT OF EXCELLENCE");
        PDF::Text(249, 17, '' . $student_in[0]->class_code);
        PDF::SetFont('helvetica', 'B', 9.5);
        PDF::Text(23, 9, "HAMDARD  UNIVERSITY");
        //
        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 7.5);
        PDF::Text(23, 13, "IN PURSUIT OF EXCELLENCE");
        PDF::Text(23, 17, '' . $student_in[0]->class_code);
        PDF::SetFont('helvetica', 'B', 9.5);
        PDF::Text(100, 9, "HAMDARD  UNIVERSITY");
        //
        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 7.5);
        PDF::Text(100, 13, "IN PURSUIT OF EXCELLENCE");
        PDF::Text(100, 17, '' . $student_in[0]->class_code);
        PDF::SetFont('helvetica', 'B', 9.5);
        PDF::Text(180, 9, "HAMDARD  UNIVERSITY");
        //
        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 7.5);
        PDF::Text(180, 13, "IN PURSUIT OF EXCELLENCE");
        PDF::Text(180, 17, '' . $student_in[0]->class_code);

        PDF::SetFont('helvetica', 'R', 9);
        //        PDF::Text(4, 18, "Acc title :  ");
        PDF::Text(1, 24, "Acc# : ");
        PDF::Text(1, 33, "PV No : ");
        //        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229,229,229));
        //        PDF::line(0,28,210,28,$style7);


        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(20, 43, "Issued Date : " . date('Y-m-d', time()));
        //    PDF::Text(18, 40, "Due Date : ");
        PDF::Text(20, 48, "Due Date     : " . date('Y-m-d', $date));

        PDF::SetFont('helvetica', 'B', 9);
        //        PDF::Text(18, 18, 'Handard University Karachi');
        PDF::Text(18, 24, '0605-88300266');
        PDF::Text(18, 28, 'United Bank Limited');
        PDF::Text(18, 33, '' . $req_vcno);


        PDF::SetFont('helvetica', 'R', 9);
        //    PDF::Text(4, 52, "Payment Method : ");
        //        *****************Payment Method*******************************************
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(1, 56, "Payment  ");
        PDF::Text(18, 56, '' . $payment[0]->payment_method);
        PDF::Text(1, 61, "Method: ");
        if ($payment[0]->instrument_no != null) {
            PDF::Text(20, 61, "Instrument No: ");
            PDF::Text(45, 61, '' . $payment[0]->instrument_no);
            PDF::Text(20, 66, "Instrument Bank: ");
            PDF::Text(45, 66, '' . $payment[0]->instrument_bank);
        }
        if ($payment[0]->general_remarks != null) {
            PDF::Text(1, 75, "General");
            PDF::Text(1, 80, "Remarks:  ");
            PDF::Text(18, 75, '' . $payment[0]->general_remarks);
        }


        //
        //        PDF::SetFont('helvetica','R', 9);
        //        PDF::Text(23, 62, ''.$student_in[0]->class_code);
        //        PDF::Text(23, 107, ''.$bankvoucher->student_id);
        //        PDF::Text(23, 112, ''.$student_name[0]->student_name);
        //************************************************************************************
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(1, 94, "Batch : ");
        PDF::Text(1, 100, "Std-ID  : ");
        PDF::Text(1, 105, "Name  : ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(20, 94, '' . $student_in[0]->class_code);
        PDF::Text(20, 100, '' . $bankvoucher->student_id);
        PDF::Text(20, 105, '' . $student_name[0]->student_name);

        $designation = '';
        $designationN = '';

        $designation = '<table border="0" cellpadding="3" style="border-collapse: collapse;">

        <tr style="font-size: 12px;background-color: #ECEFF1;">
         <td style="border: 1px solid black;width: 205px;"><strong>Description</strong></td>
          <td style="border: 1px solid black;width:52px;"><strong>Amount</strong></td>



          </tr>';

        $i = 0;
        $test = 0;
        foreach ($genrate_voucher as $od) {
            $detail_account_id = DB::select("select * from detail_chart_of_accounts where detail_account_id='" . $od->detail_account_id . "'");

            foreach ($detail_account_id as $ot) {

                $test += $od->balance;
                $designation .= '<tr style="font-size: 10px;" >
                            <td style="border: 1px solid black;" >' . $ot->detail_account_title . '</td>
                            <td style="border: 1px solid black;">' . $od->balance . '</td>

                        </tr>';;
                $i++;
            }
        }
        $amountInWords = ucwords((new NumberFormatter('en_IN', NumberFormatter::SPELLOUT))->format($test));
        $designation .= '<tr><th style="font-weight:bold;font-size:12px;border: 1px solid black;" ><b>Total Amount</b></th>
<th style="font-weight:bold;font-size:12px;border: 1px solid black;"  ><b>' . $test . '</b></th></tr>';
        //        $designation .= "<tr><td style='font-weight:bold;font-size:12px' colspan='16' align='center'>$amountInWords</td>
        //</tr>";
        //
        //
        ////
        //        $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Remaning Amount</th>
        //<th style='font-weight:bold;font-size:12px' colspan='8' align='center'> ".$clg_std_fees[0]->balance." </th></tr>";
        $designation .= '<tr >
<th style="font-weight:bold;font-size:9px;border-left: 1px solid black;border-bottom: 1px solid black;width: 100px;" align="center " > <b>Amount In Wordss</b> </th><th style="font-weight:bold;font-size:9px;border-right: 1px solid black;border-bottom: 1px solid black;width: 157px;" align="right">' . $amountInWords . '</th></tr>';
        $designation .= '</table>';

        PDF::writeHTMLCell(75, 75, 1, 110, $designation, 0, 0, 0, true, '', true);
        //    PDF::SetFont('helvetica','R', 9);
        //        PDF::Text(5, 97, "Total Amount  ");
        //        PDF::SetFont('helvetica','R', 9);
        //        PDF::Text(45, 97, ''.$test);

        PDF::SetFont('helvetica', 'R', 9);
        //        PDF::Text(4, 56, "Payment  ");
        //        PDF::Text(4, 148, '' . $amountInWords);

        $style7 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(5, 169, 28, 169, $style7);
        $style8 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(70, 169, 46, 169, $style8);
        //
        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(5, 171, "Cashier's  Sign  ");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(45, 171, "Depositor's  Sign ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(5, 177, '' . "By  " . $userinfo->emp_name);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(4, 187, "For Bank related query/issue contact:");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(4, 190, "Aqeel Khan (Cash Management UBL))");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(4, 193, "Email: aqeel.khan@ubl.compk");


        $style7 = array('width' => 0.2, 'cap' => 'round', 'dash' => '2,2,2,2', 'phase' => 0, 'color' => array(0, 0, 0));
        PDF::line(75.5, 0, 95, 100004, $style7);

        //Close and output PDF document

        // ***************************************************************
        PDF::SetFont('helvetica', 'B', 8);
        PDF::Text(130, 2, "Office Copy");
        //        PDF::etFont('helvetica','R', 9);

        //        PDF::Text(2, 3, "Emp No: HU/EP/".$clg_std_fee[0]->std_id);
        //        PDF::Text(2, 8, "Date: ".date('d-M-y'));

        $logo = url("/public/assets/images/favicon.png");
        PDF::Image($logo, 77, 0, 29, 28, 'PNG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        // $img_file = url("/public/assets/images/logo-hu-20.jpg");
        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        // PDF::Image($img_file, 18, 90, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        //PDF::Rect(0, 0, PDF::getPageWidth(),    PDF::getPageHeight(), 'DF', "",  array(220, 220, 200));
        //        PDF::Rect(0, 28, PDF::getPageWidth(),   49, 'DF', "",  array(209, 226, 216));


        PDF::SetFont('helvetica', 'B', 8);
        //        PDF::Text(239, 7, "HAMDARD  UNIVERSITY");
        //
        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 8);
        //        PDF::Text(240, 10, "IN PURSUIT OF EXCELLENCE");

        PDF::SetFont('helvetica', 'R', 9);
        //        PDF::Text(83, 18, "Acc title :  ");
        PDF::Text(76, 24, "Acc# : ");
        PDF::Text(76, 33, "PV No : ");
        //        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229,229,229));
        //        PDF::line(0,28,210,28,$style7);
        //***********************************************************************


        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(98, 43, "Issued Date : " . date('Y-m-d', time()));
        //    PDF::Text(18, 40, "Due Date : ");
        PDF::Text(98, 48, "Due Date     : " . date('Y-m-d', $date));


        PDF::SetFont('helvetica', 'B', 9);
        //        PDF::Text(95, 18, 'Hamdard University Karachi');
        PDF::Text(95, 24, '0605-88300266');
        PDF::Text(95, 28, 'United Bank Limited');
        //    PDF::Text(94, 40, "Due Date : ");
        PDF::Text(95, 33, '' . $req_vcno);
        PDF::SetFont('helvetica', 'R', 9);
        //    PDF::Text(83, 52, "Payment Method : ");


        PDF::SetFont('helvetica', 'R', 9);
        //    PDF::Text(4, 52, "Payment Method : ");
        //        *****************Payment Method*******************************************
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(76, 56, "Payment  ");
        PDF::Text(95, 56, '' . $payment[0]->payment_method);
        PDF::Text(76, 61, "Method: ");
        if ($payment[0]->instrument_no != null) {
            PDF::Text(98, 61, "Instrument No: ");
            PDF::Text(120, 61, '' . $payment[0]->instrument_no);
            PDF::Text(98, 66, "Instrument Bank: ");
            PDF::Text(124, 66, '' . $payment[0]->instrument_bank);
        }
        if ($payment[0]->general_remarks != null) {
            PDF::Text(76, 75, "General");
            PDF::Text(76, 80, "Remarks: ");
            PDF::Text(95, 75, '' . $payment[0]->general_remarks);
        }
        //        *************************************************

        //    PDF::Text(18, 40, "Due Date : ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(76, 94, "Batch  : ");
        PDF::Text(76, 100, "Std-ID  : ");
        PDF::Text(76, 105, "Name  : ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(98, 94, '' . $student_in[0]->class_code);
        PDF::Text(98, 100, '' . $bankvoucher->student_id);
        PDF::Text(98, 105, '' . $student_name[0]->student_name);

        $designation = '';
        $designationN = '';

        $designation = '<table border="1" cellpadding="3">

    <tr style="font-size: 12px;background-color: #ECEFF1;">
    <td style="border: 1px solid black;width:205px;"><strong>Description</strong></td>
    <td style="border: 1px solid black;width:52px;"><strong>Amount</strong></td>


    </tr>';
        $i = 0;
        $test2 = 0;
        foreach ($genrate_voucher as $od) {
            $detail_account_id = DB::select("select * from detail_chart_of_accounts where detail_account_id='" . $od->detail_account_id . "'");

            foreach ($detail_account_id as $ot) {
                $test2 += $od->balance;
                $designation .= '<tr style="font-size: 10px;">
                            <td>' . $ot->detail_account_title . '</td>
                            <td>' . $od->balance . '</td>

                        </tr>';
                $i++;
            }
        }
        $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'><b>Total Amount</b></th>
<th style='font-weight:bold;font-size:12px' colspan='8' align='center'><b>$test2</b></th></tr>";
        $designation .= '<tr >
<th style="font-weight:bold;font-size:9px;border-left: 1px solid black;border-bottom: 1px solid black;width: 100px;" align="center " > <b>Amount In Wordss</b> </th><th style="font-weight:bold;font-size:9px;border-right: 1px solid black;border-bottom: 1px solid black;width: 157px;" align="right">' . $amountInWords . '</th></tr>';
        $designation .= '</table>';
        PDF::writeHTMLCell(75, 75, 76, 110, $designation, 0, 0, 0, true, '', true);

        //        PDF::SetFont('helvetica','R', 9);
        //        PDF::Text(83, 97, "Total Amount  ");
        //        PDF::SetFont('helvetica','R', 9);
        //        PDF::Text(129, 97, ''.$test);
        //

        PDF::SetFont('helvetica', 'R', 9);
        //        PDF::Text(4, 56, "Payment  ");
        //        PDF::Text(83, 148, '' . $amountInWords);
        $style9 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(77, 168, 106, 168, $style9);
        $style10 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(120, 168, 145, 168, $style10);

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(76, 170, "Cashier's  Sign  ");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(120, 170, "Depositor's  Sign ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(76, 176, '' . "By  " . $userinfo->emp_name);
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(76, 187, "For Bank related query/issue contact:");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(76, 190, "Aqeel Khan (Cash Management UBL))");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(76, 193, "Email: aqeel.khan@ubl.compk");


        $style7 = array('width' => 0.2, 'cap' => 'round', 'dash' => '2,2,2,2', 'phase' => 0, 'color' => array(0, 0, 0));
        PDF::line(150.5, 0, 175, 9000, $style7);
        // ***************************************************************
        // ***************************************************************
        PDF::SetFont('helvetica', 'B', 8);
        PDF::Text(205, 2, "Student File ");
        //        PDF::SetFont('helvetica','R', 9);

        //        PDF::Text(2, 3, "Emp No: HU/EP/".$clg_std_fee[0]->std_id);
        //        PDF::Text(2, 8, "Date: ".date('d-M-y'));

        $logo = url("/public/assets/images/favicon.png");
        PDF::Image($logo, 157, 0, 29, 28, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        // $img_file = url("/public/assets/images/logo-hu-20.jpg");
        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        // PDF::Image($img_file, 18, 90, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        //PDF::Rect(0, 0, PDF::getPageWidth(),    PDF::getPageHeight(), 'DF', "",  array(220, 220, 200));
        //        PDF::Rect(0, 28, PDF::getPageWidth(),   49, 'DF', "",  array(209, 226, 216));


        PDF::SetFont('helvetica', 'B', 8);
        //        PDF::Text(239, 7, "HAMDARD  UNIVERSITY");
        //
        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 8);
        //        PDF::Text(240, 10, "IN PURSUIT OF EXCELLENCE");

        PDF::SetFont('helvetica', 'R', 9);
        //        PDF::Text(163, 18, "Acc title :  ");
        PDF::Text(151, 24, "Acc# : ");
        PDF::Text(151, 33, "PV No : ");
        //        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229,229,229));
        //        PDF::line(0,28,210,28,$style7);


        //        ********************************************************************

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(178, 43, "Issued Date : " . date('Y-m-d', time()));
        //    PDF::Text(18, 40, "Due Date : ");
        PDF::Text(178, 48, "Due Date     : " . date('Y-m-d', $date));

        PDF::SetFont('helvetica', 'B', 9);
        //        PDF::Text(175, 18, 'Handard University Karachi');
        PDF::Text(175, 24, '0605-88300266');
        PDF::Text(175, 28, 'United Bank Limited');
        //    PDF::Text(172, 40, "Due Date : ");
        PDF::Text(175, 33, '' . $req_vcno);
        //    PDF::Text(83, 52, "Payment Method : ");


        PDF::SetFont('helvetica', 'R', 9);
        //    PDF::Text(4, 52, "Payment Method : ");
        //        *****************Payment Method*******************************************
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(151, 56, "Payment  ");
        PDF::Text(172, 56, '' . $payment[0]->payment_method);
        PDF::Text(151, 61, "Method: ");
        if ($payment[0]->instrument_no != null) {
            PDF::Text(178, 61, "Instrument No: ");
            PDF::Text(200, 61, '' . $payment[0]->instrument_no);
            PDF::Text(178, 66, "Instrument Bank: ");
            PDF::Text(203, 66, '' . $payment[0]->instrument_bank);
        }
        if ($payment[0]->general_remarks != null) {
            PDF::Text(151, 75, "General");
            PDF::Text(151, 80, "Remarks:  ");
            PDF::Text(172, 75, '' . $payment[0]->general_remarks);
        }
        //        *************************************************

        //    PDF::Text(18, 40, "Due Date : ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(151, 94, "Batch  : ");
        PDF::Text(151, 100, "Std-ID  : ");
        PDF::Text(151, 105, "Name  : ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(180, 94, '' . $student_in[0]->class_code);
        PDF::Text(180, 100, '' . $bankvoucher->student_id);
        PDF::Text(180, 105, '' . $student_name[0]->student_name);
        //        *********************************************************
        $designation = '';
        $designationN = '';

        $designation = '<table border="1" cellpadding="3">

    <tr style="font-size: 12px;background-color: #ECEFF1;">
    <td style="border: 1px solid black;width:205px;"><strong>Description</strong></td>
    <td style="border: 1px solid black;width:52px;"><strong>Amount</strong></td>

    </tr>';
        $i = 0;
        $test2 = 0;
        foreach ($genrate_voucher as $od) {
            $detail_account_id = DB::select("select * from detail_chart_of_accounts where detail_account_id='" . $od->detail_account_id . "'");

            foreach ($detail_account_id as $ot) {
                $test2 += $od->balance;
                $designation .= '<tr style="font-size: 10px;">
                            <td>' . $ot->detail_account_title . '</td>
                            <td>' . $od->balance . '</td>

                        </tr>';;
                $i++;
            }
        }
        $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'><b>Total Amount</b></th>
<th style='font-weight:bold;font-size:12px' colspan='8' align='center'><b>$test2</b></th></tr>";
        //      dd($clg_std_fees);
        //        foreach( $clg_std_fees as $od ) {
        //        if($clg_std_fees[0]->balance == 0){
        //            $designation .= "<tr class='d-none' ><th style='font-weight:bold;font-size:12px' colspan='8' align='center' class='d-none'>Remaning Amount</th>
        //<th style='font-weight:bold;font-size:12px' colspan='8' align='center' class='d-none'> ".$clg_std_fees[0]->balance."</th></tr>";
        //        }
        //        else{
        //            $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Remaning Amount</th>
        //<th style='font-weight:bold;font-size:12px' colspan='8' align='center' > ".$clg_std_fees[0]->balance."</th></tr>";
        //        }
        $designation .= '<tr >
<th style="font-weight:bold;font-size:9px;border-left: 1px solid black;border-bottom: 1px solid black;width: 100px;" align="center " > <b>Amount In Wordss</b> </th><th style="font-weight:bold;font-size:9px;border-right: 1px solid black;border-bottom: 1px solid black;width: 157px;" align="right">' . $amountInWords . '</th></tr>';
        $designation .= '</table>';
        PDF::writeHTMLCell(75, 75, 150.5, 110, $designation, 0, 0, 0, true, '', true);
        //        PDF::SetFont('helvetica','R', 9);
        //        PDF::Text(163, 97, "Total Amount  ");
        //        PDF::SetFont('helvetica','R', 9);
        //        PDF::Text(200, 97, ''.$test);
        PDF::SetFont('helvetica', 'R', 9);
        //        PDF::Text(4, 56, "Payment  ");
        //        PDF::Text(163, 148, ''.$amountInWords);
        $style22 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(153, 168, 182, 168, $style22);
        $style27 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(225, 168, 192, 168, $style27);

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(151, 170, "Cashier's  Sign  ");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(192, 170, "Depositor's  Sign ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(151, 176, '' . "By  " . $userinfo->emp_name);

        PDF::SetFont('helvetica', 'R', 9);
        //        PDF::Text(83, 176,''. "By  ".$userinfo->emp_name);
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(151, 187, "For Bank related query/issue contact:");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(151, 190, "Aqeel Khan (Cash Management UBL))");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(151, 193, "Email: aqeel.khan@ubl.compk");

        $style7 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //    PDF::line(230,0,64,1000,$style7);
        // ***************************************************************
        // ***************************************************************
        PDF::SetFont('helvetica', 'B', 8);
        PDF::Text(272, 2, "Student Copy");
        //        PDF::SetFont('helvetica','R', 9);

        //        PDF::Text(2, 3, "Emp No: HU/EP/".$clg_std_fee[0]->std_id);
        //        PDF::Text(2, 8, "Date: ".date('d-M-y'));

        $logo = url("/public/assets/images/favicon.png");
        PDF::Image($logo, 226, 0, 29, 28, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

        // get the current page break margin
        $bMargin = PDF::getBreakMargin();

        $auto_page_break = PDF::getAutoPageBreak();

        PDF::SetAutoPageBreak(false, 0);

        // $img_file = url("/public/assets/images/logo-hu-20.jpg");
        //PDF::Image($img_file, 25, 70, 150, 150, 'PNG', '', 'T', false, 300, '', false, false, 0);
        // PDF::Image($img_file, 18, 90, 170, 170, '', '', 'T', false, 0, '', false, false, 0, false, false, false);

        PDF::SetAutoPageBreak($auto_page_break, $bMargin);

        PDF::setPageMark();

        //PDF::Rect(0, 0, PDF::getPageWidth(),    PDF::getPageHeight(), 'DF', "",  array(220, 220, 200));
        //        PDF::Rect(0, 28, PDF::getPageWidth(),   49, 'DF', "",  array(209, 226, 216));


        PDF::SetFont('helvetica', 'B', 8);
        //        PDF::Text(239, 7, "HAMDARD  UNIVERSITY");
        //
        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 8);
        //        PDF::Text(240, 10, "IN PURSUIT OF EXCELLENCE");

        PDF::SetFont('helvetica', 'R', 9);
        //        PDF::Text(232, 18, "Acc title :  ");
        PDF::Text(226, 24, "Acc# : ");
        PDF::Text(226, 33, "PV No : ");
        //        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229,229,229));
        //        PDF::line(0,28,210,28,$style7);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(241, 43, "Issued Date : " . date('Y-m-d', time()));
        //    PDF::Text(18, 40, "Due Date : ");
        PDF::Text(241, 48, "Due Date     : " . date('Y-m-d', $date));

        PDF::SetFont('helvetica', 'B', 9);
        //        PDF::Text(245, 18, 'Handard University Karachi');
        PDF::Text(241, 24, '0605-88300266');
        PDF::Text(241, 28, 'United Bank Limited');
        //    PDF::Text(238, 40, "Due Date : ");
        PDF::Text(241, 33, '' . $req_vcno);
        PDF::SetFont('helvetica', 'R', 9);
        //    PDF::Text(232, 52, "Payment Method : ");

        //        *****************Payment Method*******************************************
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(226, 56, "Payment  ");
        PDF::Text(241, 56, '' . $payment[0]->payment_method);
        PDF::Text(226, 61, "Method: ");
        if ($payment[0]->instrument_no != null) {
            PDF::Text(247, 61, "Instrument No: ");
            PDF::Text(268, 61, '' . $payment[0]->instrument_no);
            PDF::Text(247, 66, "Instrument Bank: ");
            PDF::Text(272, 66, '' . $payment[0]->instrument_bank);
        }
        if ($payment[0]->general_remarks != null) {
            PDF::Text(226, 75, "General");
            PDF::Text(226, 80, "Remarks:  ");
            PDF::Text(241, 75, '' . $payment[0]->general_remarks);
        }
        //        *************************************************
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(226, 94, "Batch : ");
        PDF::Text(226, 100, "Std-ID  : ");
        PDF::Text(226, 105, "Name  : ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(245, 94, '' . $student_in[0]->class_code);
        PDF::Text(245, 100, '' . $bankvoucher->student_id);
        PDF::Text(245, 105, '' . $student_name[0]->student_name);

        $designation = '';
        $designationN = '';

        $designation = '<table border="1" cellpadding="3">

    <tr style="font-size: 12px;background-color: #ECEFF1;">
    <td style="border: 1px solid black;width:205px;"><strong>Description</strong></td>
    <td style="border: 1px solid black;width:52px;"><strong>Amount</strong></td>

    </tr>';

        $i = 0;
        $test4 = 0;
        foreach ($genrate_voucher as $od) {
            $detail_account_id = DB::select("select * from detail_chart_of_accounts where detail_account_id='" . $od->detail_account_id . "'");

            foreach ($detail_account_id as $ot) {
                $test4 += $od->balance;
                $designation .= '<tr style="font-size: 10px;">
                            <td>' . $ot->detail_account_title . '</td>
                            <td>' . $od->balance . '</td>

                        </tr>';;
                $i++;
            }
        }
        //        dd($clg_std_fees[0]->balance);
        $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'><b>Total Amount</b></th>
<th style='font-weight:bold;font-size:12px' colspan='8' align='center'><b>$test4</b></th></tr>";
        //        $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center' border='none'>Total Amount</th>
        //<th style='font-weight:bold;font-size:12px' colspan='8' align='center'>$test</th></tr>";
        //        $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Remaning Amount</th>
        //<th style='font-weight:bold;font-size:12px' colspan='8' align='center'> ".$clg_std_fees[0]->balance." </th></tr>";
        $designation .= '<tr >
<th style="font-weight:bold;font-size:9px;border-left: 1px solid black;border-bottom: 1px solid black;width: 100px;" align="center " > <b>Amount In Wordss</b> </th><th style="font-weight:bold;font-size:9px;border-right: 1px solid black;border-bottom: 1px solid black;width: 157px;" align="right">' . $amountInWords . '</th></tr>';
        $designation .= '</table>';
        PDF::writeHTMLCell(75, 75, 225, 110, $designation, 0, 0, 0, true, '', true);
        //        PDF::SetFont('helvetica','R', 9);
        //        PDF::Text(232, 97, "Total Amount  ");
        //        PDF::SetFont('helvetica','R', 9);
        //        PDF::Text(270, 97, ''.$test);

        PDF::SetFont('helvetica', 'R', 9);
        //        PDF::Text(4, 56, "Payment  ");
        //        PDF::Text(232, 148, ''.$amountInWords);
        $style28 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(226, 168, 255, 168, $style28);
        $style16 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(264, 168, 295, 168, $style16);

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(226, 170, "Cashier's  Sign  ");

        PDF::SetFont('helvetica', 'B', 9);
        PDF::Text(264, 170, "Depositor's  Sign ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(226, 176, '' . "By  " . $userinfo->emp_name);


        //        PDF::SetFont('helvetica','R', 9);
        //        PDF::Text(83, 176,''. "By  ".$userinfo->emp_name);
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(226, 187, "For Bank related query/issue contact:");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(226, 190, "Aqeel Khan (Cash Management UBL))");
        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(226, 193, "Email: aqeel.khan@ubl.compk");

        $style7 = array('width' => 0.2, 'cap' => 'round', 'dash' => '2,2,2,2', 'phase' => 0, 'color' => array(0, 0, 0));
        //        PDF::line(80,0,200,15000,$style7);
        PDF::line(225, 0, 242, 15000, $style7);
        // ***************************************************************
        PDF::Output('College Student.pdf', 'I');
    }
}

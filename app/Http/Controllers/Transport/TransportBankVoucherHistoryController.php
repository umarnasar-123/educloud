<?php

namespace App\Http\Controllers\Transport;

use Auth;
use App\Http\Controllers\Controller;
use App\Models\College\ClgClass;
use App\Models\College\ClgStudent;
use App\Models\College\ClgStudentFee;
use App\Models\Transports\StudentBankVoucherDetail;
use App\Models\Transports\Transaction;
use App\Models\Transports\TransactionsDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PDF;
use Carbon\Carbon;
use NumberFormatter;

class TransportBankVoucherHistoryController extends Controller
{
    //
    public function getStudentSearch(Request $request)
    {
        $searchstudent = $request->input('searchstudents');
        $data = "";
        $student_id = $searchstudent;
        $search_message = true;
        if (isset($request->submitbtn)) {
            $search_message = false;
            $student_id = $student_id;
            // $data=StudentEnrollment::where('student_id',$student_id)->first();
            $emp_id = Auth::user()->emp_id;
            $data = DB::table('students_enrollment_report')
                ->whereIn('project_id', function ($query) use ($emp_id) {
                    $query->select('project_id')
                        ->from(DB::raw("table(populate_projects('$emp_id'))"));
                })
                ->whereIn('faculty_id', function ($query) use ($emp_id) {
                    $query->select('faculty_id')
                        ->from(DB::raw("table(populate_faculties('$emp_id'))"));
                })
                ->where('student_id', $student_id)
                ->first();
        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }
        $transport = DB::select("select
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
where student_id='" . $searchstudent . "'
AND transaction_Date IS NOT NULL
order by transaction_Date,transaction_id,semester_id,detail_account_id,narration,dr,cr");
        //        **************************************Posted Vouvcher*****************************************
        $voucher_history2 = DB::select("SELECT ENTRY_DATE,VOUCHER_NO,SNO,BANK_ID,ISSUE_DATE,DUE_DATE,status,
DETAIL_ACCOUNT_ID,
(select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id) as Account,
AMOUNT,
(select emp_name from employees where emp_id=a.entry_user) as Entry_By,
Payment_Method
from student_bank_voucher_detail a
where student_id='" . $searchstudent . "'
and ledger_type='Transport Related'
and status='Posted'
order by to_Date(entry_Date) desc,voucher_no desc,sno");
        //        dd($voucher_history);
        $grand_totalss = 0;
        foreach ($voucher_history2 as $total_dr) {
            $total_value = $total_dr->amount;
            $grand_totalss += $total_value;
        }
        //        **********************************************************************
        $voucher_history = DB::select("SELECT ENTRY_DATE,VOUCHER_NO,SNO,BANK_ID,ISSUE_DATE,DUE_DATE,status,
DETAIL_ACCOUNT_ID,
(select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id) as Account,
AMOUNT,
(select emp_name from employees where emp_id=a.entry_user) as Entry_By,
Payment_Method
from student_bank_voucher_detail a
where student_id='" . $searchstudent . "'
and ledger_type='Transport Related'
and status='Pending'
order by to_Date(entry_Date) desc,voucher_no desc,sno");
        //        dd($voucher_history);
        $grand_totals = 0;
        foreach ($voucher_history as $total_dr) {
            $total_value = $total_dr->amount;
            $grand_totals += $total_value;
        }

        return view('transport_work.transport_bank_voucher.transport_bank_voucher_history', [
            'transport' => $transport,
            'searchstudent' => $searchstudent,
            'voucher_history' => $voucher_history,
            'grand_totals' => $grand_totals,
            'voucher_history2' => $voucher_history2,
            'grand_totalss' => $grand_totalss,
            'data' => $data,
            'student_id' => $student_id
        ]);
    }
    public function index()
    {
        $voucher_history = [];
        $transport = [];
        $grand_totals = 0;
        $student_id = "";
        $voucher_history2 = [];
        $grand_totalss = 0;
        $data = "";
        return view('transport_work.transport_bank_voucher.transport_bank_voucher_history', [
            'transport' => $transport,
            'voucher_history' => $voucher_history,
            'grand_totals' => $grand_totals,
            'voucher_history2' => $voucher_history2,
            'grand_totalss' => $grand_totalss,
            'data' => $data,
            'student_id' => $student_id
        ]);
    }

    public function generateNewStdVoucher(Request $request)
    {
        // set document information
        \Illuminate\Support\Facades\Config::set('tcpdf.page_orientation', 'L');

        //        dd($request->student_id[0]);
        //        print_r($request);die;
        //        dd($request);
        $student_in = DB::select("select * from students_enrollment_report where student_id = '" . $request->student_id[0] . "'");
        //dd($student_in);
        //dd($student_in[0]->project_id);
        $acc_no = "";
        $acc_title = "";
        if (isset($request->bank_id)) {
            $get_acc_no = DB::table('detail_chart_of_accounts')->where('detail_account_id', $request->bank_id)->first();
            if ($get_acc_no) {
                $acc_no = $get_acc_no->account_no;
                $acc_title = $get_acc_no->branch_name;
            } else {
                $acc_no = "";
                $acc_title = "";
            }
        }

        $genrate_voucher = DB::select("select detail_account_id,
        (select detail_account_title from detail_chart_of_accounts
         where detail_account_id=a.detail_account_id) account,
         nvl(sum(dr),0)-nvl(sum(cr),0) as balance
         from student_transport_ledger1 a
         where student_id='" . $request->student_id[0] . "' and detail_account_id is not null
         having nvl(sum(dr),0)-nvl(sum(cr),0)>0
         group by detail_account_id
         order by  detail_account_id");
        //****************************new process***********************************************
        $amount = DB::select("select sum(nvl(dr,0)-nvl(cr,0)) as balance
        from student_transport_ledger a
        where student_id='" . $request->student_id[0] . "'");
        //        dd($amount[0]->balance);
        //        ***********************************************************************
        $userinfo = $request->session()->get('userinfo');
        //        dd($genrate_voucher);
        //        dd(date('Y-m-d', time()));
        $date = strtotime("+7 day");
        //        dd(date('Y-m-d', $date));
        $testing = 0;
        foreach ($amount as $t_amount) {
            $test = $t_amount->balance;
            $testing += $test;
        }
        //dd($testing);
        $student_name = DB::select("select student_name from students_enrollment where student_id = '" . $request->student_id[0] . "'");
        //dd($student_name[0]->student_name);
        $voucher_no = DB::select("select max(voucher_no) as v_no from student_bank_voucher_detail");
        //        $vcno_f=substr($voucher_no[0]->v_no,0,6);
        ////        dd($vcno_f+1);
        //        $v_c_no=$vcno_f+1;
        ////        dd($v_c_no);
        //        $v_c_no = DB::select('select voucher_no20.nextval from dual');
        ////        dd($v_c_no);
        ////        $req_vcno=$v_c_no.''.'23';
        //
        //
        ////        dd($req_vcno);
        ////        dd($request->payment_method);
        //        $req_vcno = $v_c_no[0]->nextval . '' . '23';
        ////        dd($req_vcno);
        //        $vv_nno=intval($req_vcno);

        $v_c_no = DB::select('select voucher_no20.nextval from dual');

        $vv_nno = $v_c_no[0]->nextval . '' . date('y');



        $d_no = '398';
        $detail_no = intval($d_no);
        $c_code = intval($student_in[0]->class_code_id);
        $cc_code = intval($c_code);
        $emop_id = $userinfo->emp_id;
        $empp_id = intval($emop_id);
        $f_id = $student_in[0]->faculty_id;
        $ff_id = intval($f_id);
        $d_id = $student_in[0]->department_id;
        $dd_id = intval($d_id);
        $b_id = $request->bank_id;
        $bb_id = intval($b_id);
        $p_id = $student_in[0]->project_id;
        $p_id = intval($p_id);
        $bankvoucher = StudentBankVoucherDetail::create([
            'student_id' => $student_in[0]->student_id,
            'project_id' => $p_id,
            'bank_id' => $bb_id,
            'entry_date' => date('Y-m-d'),
            'issue_date' => date('Y-m-d'),
            'due_date' => date('Y-m-d', $date),
            'voucher_no' => $vv_nno,
            'sno' => '209',
            'detail_account_id' => $detail_no,
            'amount' => $testing,
            'status' => 'Pending',
            'class_code_id' => $cc_code,
            'general_remarks' => $request->general_remarks,
            'entry_user' => $empp_id,
            'ledger_type' => 'Transport Related',
            'payment_method' => $request->payment_method,
            'faculty_id' => $ff_id,
            'department_id' => $dd_id,
            'student_email' => $student_in[0]->father_email,
            'instrument_no' => $request->instrument_no,
            'instrument_bank' => $request->instrument_bank


        ]);
        //        dd($bankvoucher->student_id);
        //        dd($bankvoucher->voucher_no);
        $payment = DB::select("select * from student_bank_voucher_detail where voucher_no ='" . $bankvoucher->voucher_no . "'
        and student_id ='" . $student_in[0]->student_id . "'");
        //dd($payment);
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
        PDF::Text(18, 24, '' . $acc_no);
        PDF::Text(18, 28, '' . $acc_title);
        PDF::Text(18, 33, '' . $vv_nno);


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
        PDF::Text(95, 24, '' . $acc_no);
        PDF::Text(95, 28, '' . $acc_title);
        //    PDF::Text(94, 40, "Due Date : ");
        PDF::Text(95, 33, '' . $vv_nno);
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
        PDF::Text(175, 24, '' . $acc_no);
        PDF::Text(175, 28, '' . $acc_title);
        //    PDF::Text(172, 40, "Due Date : ");
        PDF::Text(175, 33, '' . $vv_nno);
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
        PDF::Text(241, 24, '' . $acc_no);
        PDF::Text(241, 28, '' . $acc_title);
        //    PDF::Text(238, 40, "Due Date : ");
        PDF::Text(241, 33, '' . $vv_nno);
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



    //    **********************POSTING VOUCHER********************************************************
    public  function getPostingWindow()
    {
        $transaction_detail_id = [];
        $voucher_history = [];
        return view('transport_work.transport_bank_voucher.post_transport_voucher', ['transaction_detail_id' => $transaction_detail_id, 'voucher_history' => $voucher_history]);
    }
    public function postTransportVoucher(Request $request)
    {
        //        dd($request->searchcoucher_no);
        $userinfo = $request->session()->get('userinfo');
        //        dd($userinfo->emp_id);
        $employee = (int)$userinfo->emp_id;

        $student_voucher_no = DB::select("select student_id,amount from Student_Bank_Voucher_Detail where voucher_no = '" . $request->searchcoucher_no . "'");
        //        dd($student_voucher_no[0]->student_id);
        $student_in = DB::select("select * from students_enrollment_report where student_id = '" . $student_voucher_no[0]->student_id . "'");
        //dd($student_in);
        $student_name = DB::select("select student_name from students_enrollment where student_id = '" . $student_voucher_no[0]->student_id . "'");
        $detail_account_id = DB::select("select * from student_transport_fee where student_id = '" . $student_voucher_no[0]->student_id . "'");
        //        dd($detail_account_id[0]->detail_account_id);
        $detail_account_title = DB::select("select detail_account_title from detail_chart_of_accounts where detail_account_id = '" . $detail_account_id[0]->detail_account_id . "'");
        //        dd($detail_account_title[0]->detail_account_title);
        $data = Transaction::latest('transaction_id')->first();
        $t_id = $data->transaction_id + 1;
        //        dd($detail_account_id[0]->detail_account_id);
        $title = '';
        foreach ($detail_account_title as $detail_account_titles) {
            $title = $detail_account_title[0]->detail_account_title;
        }
        //        dd($title);
        $voucher_history = [];
        $student = DB::table('Student_Bank_Voucher_Detail')
            ->where('voucher_no', $request->searchcoucher_no)
            ->update([
                'status' => 'Posted',
            ]);
        $transaction = Transaction::create([
            'project_id' => $student_in[0]->project_id,
            'transaction_id' => $t_id,
            'transaction_date' => date('Y-m-d', time()),
            'voucher_type' => 'BR',
            'entry_user' => $userinfo->emp_id,
            'entry_date' => date('Y-m-d', time()),
            'entry_time' => now()->format('H:i'),
            'transaction_narration' => 'Received Issued Voucher No  ' . '' . $request->searchcoucher_no,
            'ledger_type' => 'Transport Related',
            'student_id' => $student_voucher_no[0]->student_id,
            'issued_voucher_no' => $request->searchcoucher_no,
            'status' => 'A',
            'creation_date' => date('Y-m-d', time()),
            'created_by' => $userinfo->emp_id,
            'export_flag' => '0'
        ]);
        //                    dd()
        $sno = 0;
        $userinfo = $request->session()->get('userinfo');
        //        dd($userinfo->emp_id);
        $employee_id = (array)$userinfo->emp_id;
        //        dd($employee_id[0]);
        $transaction_detail = TransactionsDetail::create([
            'transaction_id' => $t_id,
            'sno' => $sno,
            'detail_account_id' => $detail_account_id[0]->detail_account_id,
            'detail_narration' => 'Received Issued Voucher No ' . '' . $request->searchcoucher_no,
            'faculty_id' => $student_in[0]->faculty_id,
            'department_id' => $student_in[0]->department_id,
            'student_id' => $student_in[0]->student_id,
            'semester_id' => $student_in[0]->semester_id,
            'dr' => null,
            'cr' => $student_voucher_no[0]->amount,
            //            'pay_to' =>,
            //            'cheque_date' =>,
            //            'bank_clr_date' =>,
            //            'tax_status' =>,
            //            'quantity' =>,
            //            'item_id' =>,
            //            'period_name' =>,
            //            'status','entered_dr','entered_cr' =>,
            //            'accounted_dr',
            //            'accounted_cr',
            //            'invoice_date' =>,
            //            'invoice_no' =>,
            //            'recon_status' =>,
            //            'recon_date' =>,
            //            'party_id' =>,
            'creation_date' => date('Y-m-d', time()),
            'created_by' => $employee_id[0]

        ]);


        //dd($transaction_detail);
        $transaction_detail2 = TransactionsDetail::create([
            'transaction_id' => $t_id,
            'sno' => $sno,
            'detail_account_id' => $detail_account_id[0]->detail_account_id,
            'detail_narration' => 'Received Issued Voucher No ' . '' . $request->searchcoucher_no,
            'faculty_id' => $student_in[0]->faculty_id,
            'department_id' => $student_in[0]->department_id,
            'student_id' => $student_in[0]->student_id,
            'semester_id' => $student_in[0]->semester_id,
            //            'cr' =>null,
            'dr' => $student_voucher_no[0]->amount,
            //            'creation_date' => date('Y-m-d', time()),
            'creation_date' => date('Y-m-d', time()),
            'created_by' => $employee_id[0]
            //            'created_by' => $userinfo->emp_id,
            //            'last_update_login' =>,
            //            'last_update_date' =>,
            //            'last_updated_by' =>,
            //            'pay_type' =>,
            //            'delivery_date' =>,
            //            'je_line_num' =>,
            //            'tax_amount' =>,
            //            'withholding_tax_id' =>,
            //            'withholding_psid' =>,
            //            'withholding_cpr' =>,
            //            'withholding_bank' =>,
            //            'withholding_cheque_no' =>,
            //            'withholding_payment_date' =>,
            //            'withholding_city' =>,
            //            'export_flag' =>
        ]);
        //        dd($transaction_detail2);
        $transaction_detail_id = DB::select("select * from transactions_detail where transaction_id='" . $t_id . "'");
        //dd($transaction_detail_id);
        return view('transport_work.transport_bank_voucher.post_transport_voucher', ['detail_account_title' => $detail_account_title, 'transaction_detail_id' => $transaction_detail_id, 'title' => $title, 'voucher_history' => $voucher_history]);
    }

    //    ****************************VOUCHER HISTORY*************************************************************
    public  function getVoucherHistory(Request $request)
    {
        //        dd($request->searchcoucher_no4);
        $transaction_detail_id = [];
        //    $row->transaction_ID
        $voucher_history = DB::select("select * from student_bank_voucher_detail where voucher_no = '" . $request->searchcoucher_no4 . "'");
        //dd($voucher_history[0]->status);
        $test = $voucher_history[0]->status;
        if ($test == 'Posted') {
            $voucher_history = DB::select("select vd.student_id,vd.entry_date,vd.issue_date,vd.due_date,vd.voucher_no,vd.amount,vd.status,vd.ledger_type,t.transaction_id,t.transaction_date
from student_bank_voucher_detail vd
inner join transactions t on vd.voucher_no = t.issued_voucher_no
        where vd.voucher_no = '" . $request->searchcoucher_no4 . "'");
            //    dd($voucher_history);
        } else {
            $voucher_history = DB::select("select * from student_bank_voucher_detail where voucher_no = '" . $request->searchcoucher_no4 . "'");
        }
        //dd($voucher_history[0]->entry_date);
        //$dat=$voucher_history[0]->entry_date;
        ////dd($dat);
        //$datt=$dat->format('d-m-Y');
        ////dd($datt);
        //    $format = 'd/m/Y';
        //
        //    $date = \Carbon\Carbon::createFromFormat($format, $voucher_history[0]->entry_date);


        //dd($date);
        return view('transport_work.transport_bank_voucher.post_transport_voucher', ['voucher_history' => $voucher_history, 'transaction_detail_id' => $transaction_detail_id]);
    }
}

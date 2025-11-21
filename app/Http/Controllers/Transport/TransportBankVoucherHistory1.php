<?php

namespace App\Http\Controllers\Transport;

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

class TransportBankVoucherHistory extends Controller
{
    //
    public function getStudentSearch(Request $request)
    {
        //        dd($request->transaction_id);
        // Get the search value from the request
        $searchstudent = $request->input('searchstudents');
        //        dd($searchstudent);

        //inner join hospital_patients b on a.emp_id = b.doctor_id
        //where b.patient_id = '1313621';");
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
        //dd($transport);

        //        dd($ledgers);
        $voucher_history = DB::select("SELECT ENTRY_DATE,VOUCHER_NO,SNO,BANK_ID,ISSUE_DATE,DUE_DATE,status,
DETAIL_ACCOUNT_ID,
(select detail_account_title from detail_chart_of_accounts where detail_account_id=a.detail_account_id) as Account,
AMOUNT,
(select emp_name from employees where emp_id=a.entry_user) as Entry_By,
Payment_Method
from student_bank_voucher_detail a
where student_id='" . $searchstudent . "'
and ledger_type='Transport Related'
order by to_Date(entry_Date) desc,voucher_no desc,sno");
        //        dd($voucher_history);
        $grand_totals = 0;
        foreach ($voucher_history as $total_dr) {
            $total_value = $total_dr->amount;
            $grand_totals += $total_value;
        }
        return view('transport_work.transport_bank_voucher.transport_bank_voucher_history', ['transport' => $transport, 'searchstudent' => $searchstudent, 'voucher_history' => $voucher_history, 'grand_totals' => $grand_totals]);
    }
    public function index()
    {
        $voucher_history = [];
        $transport = [];
        $grand_totals = 0;
        return view('transport_work.transport_bank_voucher.transport_bank_voucher_history', ['transport' => $transport, 'voucher_history' => $voucher_history, 'grand_totals' => $grand_totals]);
    }

    public function generateNewStdVoucher(Request $request)
    {
        // set document information
        \Illuminate\Support\Facades\Config::set('tcpdf.page_orientation', 'L');

        //        dd($request->student_id[0]);
        //        dd($request);
        $student_in = DB::select("select * from students_enrollment_report where student_id = '" . $request->student_id[0] . "'");
        $genrate_voucher = DB::select("select * from student_transport_fee where student_id = '" . $request->student_id[0] . "'
and transaction_id is null");
        //        dd($student_in[0]->student_id);
        $userinfo = $request->session()->get('userinfo');
        //        dd($genrate_voucher);
        //        dd(date('Y-m-d', time()));
        $date = strtotime("+7 day");
        //        dd(date('Y-m-d', $date));
        $testing = 0;
        foreach ($genrate_voucher as $t_amount) {
            $test = $t_amount->amount;
            $testing += $test;
        }
        //dd($testing);
        $student_name = DB::select("select student_name from students_enrollment where student_id = '" . $request->student_id[0] . "'");
        //dd($student_name[0]->student_name);
        $voucher_no = DB::select(" SELECT MAX(voucher_no) as vcno FROM Student_Bank_Voucher_Detail");
        $vcno_f = substr($voucher_no[0]->vcno, 0, 6);
        //        dd($vcno_f);
        $req_vcno = $vcno_f . '' . '22';
        //        dd($req_vcno);

        $bankvoucher = StudentBankVoucherDetail::create([
            'student_id' => $student_in[0]->student_id,
            'project_id' => $student_in[0]->project_id,
            'bank_id' => '1',
            'entry_date' => date('Y-m-d', time()),
            'issue_date' => date('Y-m-d', time()),
            'due_date' => date('Y-m-d', $date),
            'voucher_no' => $req_vcno,
            'sno' => '209',
            'detail_account_id' => '398',
            'amount' => $testing,
            'status' => 'Pending',
            'class_code_id' => $student_in[0]->class_code_id,
            'general_remarks' => $request->general_remarks,
            'entry_user' => $userinfo->emp_id,
            'ledger_type' => 'Transport Related',
            'payment_method' => 'Voucher',
            'faculty_id' => $student_in[0]->faculty_id,
            'department_id' => $student_in[0]->department_id,
            'student_email' => $student_in[0]->father_email

        ]);
        //        dd($bankvoucher->student_id);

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
        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(55, 2, "Bank Copy");
        //        PDF::SetFont('helvetica','R', 9);

        //        PDF::Text(2, 3, "Emp No: HU/EP/".$clg_std_fee[0]->std_id);
        //        PDF::Text(2, 8, "Date: ".date('d-M-y'));

        $logo = url("/public/assets/images/clg.png");
        PDF::Image($logo, 2, 3, 17, 15, 'PNG', '', 'T', false, 0, '', false, false, 0, false, false, false);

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

        PDF::SetFont('helvetica', 'B', 8);
        PDF::Text(15, 7, "HAMDARD INTERMEDIATE COLLEGE");
        //
        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 8);
        PDF::Text(16, 10, "HAMDARD UNIVERSITY");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(4, 18, "Acc title :  ");
        PDF::Text(4, 24, "Acc# : ");
        PDF::Text(4, 33, "PV No : ");
        //        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229,229,229));
        //        PDF::line(0,28,210,28,$style7);



        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(18, 43, "Issued Date : " . date('Y-m-d', time()));
        //    PDF::Text(18, 40, "Due Date : ");
        PDF::Text(18, 48, "Due Date     : " . date('Y-m-d', $date));

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(18, 18, 'Handard University Karachi');
        PDF::Text(18, 24, '01310102804485');
        PDF::Text(18, 28, '(Meezan Bank)');
        PDF::Text(18, 33, '' . $req_vcno);


        PDF::SetFont('helvetica', 'R', 9);
        //    PDF::Text(4, 52, "Payment Method : ");


        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(4, 62, "Semester : ");
        PDF::Text(4, 67, "CMS-ID  : ");
        PDF::Text(4, 72, "Name  : ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(18, 62, '' . $student_in[0]->semester);
        PDF::Text(18, 67, '' . $bankvoucher->student_id);
        PDF::Text(18, 72, '' . $student_name[0]->student_name);

        $designation = '';
        $designationN = '';

        $designation = '<table border="1" cellpadding="3">

        <tr style="font-size: 10px;">
         <td><strong>Description</strong></td>
          <td><strong>Amount</strong></td>



          </tr>';

        $i = 0;
        $test = 0;

        foreach ($genrate_voucher as $od) {
            $test += $od->amount;
            $designation .= '<tr style="font-size: 10px;">
                            <td>' . $od->remarks . '</td>
                            <td>' . $od->amount . '</td>

                        </tr>';;
            $i++;
        }
        $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Total Amount</th>
<th style='font-weight:bold;font-size:12px' colspan='8' align='center'>$testing</th></tr>";


        //
        //        $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Remaning Amount</th>
        //<th style='font-weight:bold;font-size:12px' colspan='8' align='center'> ".$clg_std_fees[0]->balance." </th></tr>";
        $designation .= '</table>';

        PDF::writeHTMLCell(75, 75, 4, 78, $designation, 0, 0, 0, true, '', true);
        //    PDF::SetFont('helvetica','R', 9);
        //        PDF::Text(5, 97, "Total Amount  ");
        //        PDF::SetFont('helvetica','R', 9);
        //        PDF::Text(45, 97, ''.$test);



        $style7 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(5, 139, 28, 139, $style7);
        $style8 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(70, 139, 46, 139, $style8);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(5, 141, "Cashier's  Sign  ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(45, 141, "Depositor's  Sign ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(5, 147, "By AI Department ");


        $style7 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(80, 0, 45, 100005, $style7);

        //Close and output PDF document

        // ***************************************************************
        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(130, 2, "Office Copy");
        //        PDF::SetFont('helvetica','R', 9);

        //        PDF::Text(2, 3, "Emp No: HU/EP/".$clg_std_fee[0]->std_id);
        //        PDF::Text(2, 8, "Date: ".date('d-M-y'));

        $logo = url("/public/assets/images/clg.png");
        PDF::Image($logo, 81, 4, 17, 15, 'PNG', '', 'T', false, 0, '', false, false, 0, false, false, false);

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
        PDF::Text(93, 7, "HAMDARD INTERMEDIATE COLLEGE");
        //
        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 8);
        PDF::Text(95, 10, "HAMDARD UNIVERSITY");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(83, 18, "Acc title :  ");
        PDF::Text(83, 24, "Acc# : ");
        PDF::Text(83, 33, "PV No : ");
        //        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229,229,229));
        //        PDF::line(0,28,210,28,$style7);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(95, 43, "Issued Date : " . date('Y-m-d', time()));
        PDF::Text(95, 48, "Due Date     : " . date('Y-m-d', $date));
        //    PDF::Text(18, 40, "Due Date : ");


        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(95, 18, 'Hamdard University Karachi');
        PDF::Text(95, 24, '01310102804485');
        PDF::Text(95, 28, '(Meezan Bank)');
        //    PDF::Text(94, 40, "Due Date : ");
        PDF::Text(95, 33, '' . $req_vcno);
        PDF::SetFont('helvetica', 'R', 9);
        //    PDF::Text(83, 52, "Payment Method : ");


        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(83, 62, "Semester  : ");
        PDF::Text(83, 67, "CMS-ID  : ");
        PDF::Text(83, 72, "Name  : ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(95, 62, '' . $student_in[0]->semester);
        PDF::Text(95, 67, '' . $bankvoucher->student_id);
        PDF::Text(95, 72, '' . $student_name[0]->student_name);

        $designation = '';
        $designationN = '';

        $designation = '<table border="1" cellpadding="3">

    <tr style="font-size: 10px;">
    <td><strong>Description</strong></td>
    <td><strong>Amount</strong></td>


    </tr>';
        $i = 0;
        foreach ($genrate_voucher as $od) {
            $test += $od->amount;
            $designation .= '<tr style="font-size: 10px;">
                            <td>' . $od->remarks . '</td>
                            <td>' . $od->amount . '</td>

                        </tr>';;
            $i++;
        }
        $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Total Amount</th>
<th style='font-weight:bold;font-size:12px' colspan='8' align='center'>$testing</th></tr>";
        //        $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Remaning Amount</th>
        //<th style='font-weight:bold;font-size:12px' colspan='8' align='center'> ".$clg_std_fees[0]->balance." </th></tr>";
        $designation .= '</table>';
        PDF::writeHTMLCell(75, 75, 83, 78, $designation, 0, 0, 0, true, '', true);

        //        PDF::SetFont('helvetica','R', 9);
        //        PDF::Text(83, 97, "Total Amount  ");
        //        PDF::SetFont('helvetica','R', 9);
        //        PDF::Text(129, 97, ''.$test);
        //
        $style9 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(84, 139, 106, 139, $style9);
        $style10 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(152, 139, 130, 139, $style10);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(83, 141, "Cashier's  Sign  ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(129, 141, "Depositor's  Sign ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(83, 147, "By AI Department ");



        $style7 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(159, 0, 45, 9000, $style7);
        // ***************************************************************
        // ***************************************************************
        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(205, 2, "Student File ");
        //        PDF::SetFont('helvetica','R', 9);

        //        PDF::Text(2, 3, "Emp No: HU/EP/".$clg_std_fee[0]->std_id);
        //        PDF::Text(2, 8, "Date: ".date('d-M-y'));

        $logo = url("/public/assets/images/clg.png");
        PDF::Image($logo, 159, 4, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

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
        PDF::Text(170, 7, "HAMDARD INTERMEDIATE COLLEGE");
        //
        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 8);
        PDF::Text(171, 10, "HAMDARD UNIVERSITY");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(163, 18, "Acc title :  ");
        PDF::Text(163, 24, "Acc# : ");
        PDF::Text(163, 33, "PV No : ");
        //        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229,229,229));
        //        PDF::line(0,28,210,28,$style7);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(175, 43, "Issued Date : " . date('Y-m-d', time()));
        //    PDF::Text(18, 40, "Due Date : ");
        PDF::Text(175, 48, "Due Date     : " . date('Y-m-d', $date));

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(175, 18, 'Handard University Karachi');
        PDF::Text(175, 24, '01310102804485');
        PDF::Text(175, 28, '(Meezan Bank)');
        //    PDF::Text(172, 40, "Due Date : ");
        PDF::Text(175, 33, '' . $req_vcno);

        PDF::SetFont('helvetica', 'R', 9);
        //    PDF::Text(163, 52, "Payment Method : ");


        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(163, 62, "Semester : ");
        PDF::Text(163, 67, "CMS-ID  : ");
        PDF::Text(163, 72, "Name  : ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(175, 62, '' . $student_in[0]->semester);
        PDF::Text(175, 67, '' . $bankvoucher->student_id);
        PDF::Text(175, 72, '' . $student_name[0]->student_name);

        $designation = '';
        $designationN = '';

        $designation = '<table border="1" cellpadding="3">

    <tr style="font-size: 10px;">
    <td><strong>Description</strong></td>
    <td><strong>Amount</strong></td>

    </tr>';
        $i = 0;
        foreach ($genrate_voucher as $od) {
            $test += $od->amount;
            $designation .= '<tr style="font-size: 10px;">
                            <td>' . $od->remarks . '</td>
                            <td>' . $od->amount . '</td>

                        </tr>';;
            $i++;
        }
        $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Total Amount</th>
<th style='font-weight:bold;font-size:12px' colspan='8' align='center'>$testing</th></tr>";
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
        $designation .= '</table>';
        PDF::writeHTMLCell(65, 55, 163, 78, $designation, 0, 0, 0, true, '', true);
        //        PDF::SetFont('helvetica','R', 9);
        //        PDF::Text(163, 97, "Total Amount  ");
        //        PDF::SetFont('helvetica','R', 9);
        //        PDF::Text(200, 97, ''.$test);
        $style22 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(180, 139, 162, 139, $style22);
        $style27 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(225, 139, 200, 139, $style27);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(163, 141, "Cashier's  Sign  ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(200, 141, "Depositor's  Sign ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(163, 147, "By AI Department ");



        $style7 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //    PDF::line(230,0,64,1000,$style7);
        // ***************************************************************
        // ***************************************************************
        PDF::SetFont('helvetica', 'B', 10);
        PDF::Text(272, 2, "Student Copy");
        //        PDF::SetFont('helvetica','R', 9);

        //        PDF::Text(2, 3, "Emp No: HU/EP/".$clg_std_fee[0]->std_id);
        //        PDF::Text(2, 8, "Date: ".date('d-M-y'));

        $logo = url("/public/assets/images/clg.png");
        PDF::Image($logo, 228, 4, 15, 15, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);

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
        PDF::Text(239, 7, "HAMDARD INTERMEDIAIE COLLEGE");
        //
        // PDF::setCellHeightRatio(0.1);
        PDF::SetFont('helvetica', '', 8);
        PDF::Text(240, 10, "HAMDARD UNIVERSITY");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(232, 18, "Acc title :  ");
        PDF::Text(232, 24, "Acc# : ");
        PDF::Text(232, 33, "PV No : ");
        //        $style7 = array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(229,229,229));
        //        PDF::line(0,28,210,28,$style7);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(245, 43, "Issued Date : " . date('Y-m-d', time()));
        //    PDF::Text(18, 40, "Due Date : ");
        PDF::Text(245, 48, "Due Date     : " . date('Y-m-d', $date));

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(245, 18, 'Handard University Karachi');
        PDF::Text(245, 24, '01310102804485');
        PDF::Text(245, 28, '(Meezan Bank)');
        //    PDF::Text(238, 40, "Due Date : ");
        PDF::Text(245, 33, '' . $req_vcno);
        PDF::SetFont('helvetica', 'R', 9);
        //    PDF::Text(232, 52, "Payment Method : ");


        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(232, 62, "Semester : ");
        PDF::Text(232, 67, "CMS-ID  : ");
        PDF::Text(232, 72, "Name  : ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(245, 62, '' . $student_in[0]->semester);
        PDF::Text(245, 67, '' . $bankvoucher->student_id);
        PDF::Text(245, 72, '' . $student_name[0]->student_name);

        $designation = '';
        $designationN = '';

        $designation = '<table border="1" cellpadding="3">

    <tr style="font-size: 10px;">
    <td><strong>Description</strong></td>
    <td><strong>Amount</strong></td>

    </tr>';

        $i = 0;
        foreach ($genrate_voucher as $od) {
            $test += $od->amount;
            $designation .= '<tr style="font-size: 10px;">
                            <td>' . $od->remarks . '</td>
                            <td>' . $od->amount . '</td>

                        </tr>';;
            $i++;
        }
        //        dd($clg_std_fees[0]->balance);
        $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Total Amount</th>
<th style='font-weight:bold;font-size:12px' colspan='8' align='center'>$testing</th></tr>";
        //        $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center' border='none'>Total Amount</th>
        //<th style='font-weight:bold;font-size:12px' colspan='8' align='center'>$test</th></tr>";
        //        $designation .= "<tr><th style='font-weight:bold;font-size:12px' colspan='8' align='center'>Remaning Amount</th>
        //<th style='font-weight:bold;font-size:12px' colspan='8' align='center'> ".$clg_std_fees[0]->balance." </th></tr>";
        $designation .= '</table>';
        PDF::writeHTMLCell(65, 55, 232, 78, $designation, 0, 0, 0, true, '', true);
        //        PDF::SetFont('helvetica','R', 9);
        //        PDF::Text(232, 97, "Total Amount  ");
        //        PDF::SetFont('helvetica','R', 9);
        //        PDF::Text(270, 97, ''.$test);
        $style28 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(233, 139, 255, 139, $style28);
        $style16 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(270, 139, 295, 139, $style16);

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(232, 141, "Cashier's  Sign  ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(270, 141, "Depositor's  Sign ");

        PDF::SetFont('helvetica', 'R', 9);
        PDF::Text(232, 147, "By AI Department ");



        $style7 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        PDF::line(230, 0, 64, 11000, $style7);
        // ***************************************************************
        PDF::Output('College Student.pdf', 'I');
    }



    //    **********************POSTING VOUCHER********************************************************
    public  function getPostingWindow()
    {
        return view('transport_work.transport_bank_voucher.post_transport_voucher');
    }
    public function postTransportVoucher(Request $request)
    {
        //        dd($request->searchcoucher_no);
        $userinfo = $request->session()->get('userinfo');
        //        dd($userinfo->emp_id);
        //        $employee=(int)$userinfo->emp_id;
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
            'entry_time' => now()->format('d-m-Y H:i'),
            'transaction_narration' => 'Received Issued Voucher No 18228922 ' . '' . $request->searchcoucher_no,
            'ledger_type' => 'Transport Related',
            'student_id' => $student_voucher_no[0]->student_id,
            'issued_voucher_no' => $request->searchcoucher_no,
            'status' => 'A',
            'creation_date' => date('Y-m-d', time()),
            'created_by' => $userinfo->emp_id,
            'export_flag' => '0'
        ]);
        $sno = 0;
        $userinfo = $request->session()->get('userinfo');
        //        dd($userinfo->emp_id);
        $employee_id = (array)$userinfo->emp_id;
        //        dd($employee_id[0]);
        $transaction_detail = TransactionsDetail::create([
            'transaction_id' => $t_id,
            'sno' => $sno,
            'detail_account_id' => $detail_account_id,
            'detail_narration' => 'Received Issued Voucher No ' . '' . $request->searchcoucher_no,
            'faculty_id' => $student_in[0]->faculty_id,
            'department_id' => $student_in[0]->department_id,
            'student_id' => $student_in[0]->student_id,
            'semester_id' => $student_in[0]->semester_id,
            //            'dr' =>null,
            'cr' => $student_voucher_no[0]->student_id,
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
            //            'created_by' =>$employee_id[0]

        ]);

        $transaction_detail2 = TransactionsDetail::create([
            'transaction_id' => $t_id,
            'sno' => $sno,
            'detail_account_id' => $detail_account_id,
            'detail_narration' => 'Received Issued Voucher No ' . '' . $request->searchcoucher_no,
            'faculty_id' => $student_in[0]->faculty_id,
            'department_id' => $student_in[0]->department_id,
            'student_id' => $student_in[0]->student_id,
            'semester_id' => $student_in[0]->semester_id,
            //            'cr' =>null,
            'dr' => $student_voucher_no[0]->student_id,
            'creation_date' => date('Y-m-d', time()),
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
        dd($transaction_detail2);
        $transaction_detail_id = DB::select("select * from transactions_detail where transaction_id='" . $t_id . "'");
        return view('transport_work.transport_bank_voucher.post_transport_voucher', ['detail_account_title' => $detail_account_title, 'transaction_detail_id' => $transaction_detail_id]);
    }
}

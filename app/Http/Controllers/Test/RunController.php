<?php

namespace App\Http\Controllers\Test;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Redirect;
use PDF;
use App\Models\Test\TestModel;

class RunController extends Controller
{
    public function testRun()
    {

        $bk = DB::select("select emp_id,leave_balance from test_table ");

        dd($bk);
        $add = 0;
        foreach ($bk as $key => $val) {

            //dd($val);
            //$new = DB::table('employee_leaves_entitled')->select('emp_id','duty_leave')
            //$new = DB::table('employee_leaves_entitled')->select('emp_id','casual_leave')
            $new = DB::table('employee_leaves_entitled')->select('emp_id', 'earned_leave')
                ->where('emp_id', $val->emp_id)->first();

            //dd($new);

            $newBal = $new->earned_leave - $val->leave_balance;

            //dd($newBal, $new->emp_id);

            DB::statement("update employee_leaves_entitled set earned_leave='" . $newBal . "' where emp_id='" . $new->emp_id . "'");

            //echo $new->emp_id . '<br>' . $new[0]->earned_leave;
        }

        echo "done";
    }

    public function checkEL()
    {

        $emp_check = DB::select("select emp_id from employees where emp_status='Active' ");
        //dd($emp_check);
        $sno = 1;
        $new = '';
        foreach ($emp_check as $val) {
            /* $new=DB::select("select bk.emp_id,bk.earned_leave
                from employee_leaves_entitled_bk_16_3_23 bk where bk.emp_id = '$val->emp_id' ");*/

            $new = DB::select("select *
                from employee_leaves_entitled_bk_16_3_23 bk where bk.emp_id > 1 ");


            //echo $sno.'-'.$new[$key]->emp_id;

            $sno++;
        }

        echo $sno . '<br>';
    }




    public function elProblem()
    {
        $emp = DB::select("select emp_id from employees where emp_status='Active' and  emp_id is not null");
        //dd($emp);
        $emp_leaves_balance = [];
        /*      $table = "<table>
<tr>
<td>EMP ID</td>
<td>EL</td>
</tr>";
        $i = 0;*/
        foreach ($emp as $key => $val) {
            $emp_leaves_balance[] = DB::table('employee_leaves_entitled')
                ->select('emp_id', 'earned_leave')
                ->where(['emp_id' => $val->emp_id])
                ->whereNotNull('emp_id')
                ->first();
        }

        echo "<pre>";
        print_r($emp_leaves_balance);

        //dd($emp_leaves_balance);

        /*$table .= "<tr>
<td>'".$emp_leaves_balance[$i]->emp_id."'</td>
<td>'".$emp_leaves_balance[$i]->earned_leave."'</td>
</tr>";

       $i++; }
        $table .= "</table>";

        echo $table;*/
    }




    public function test_page()
    {

        $files = DB::table('test_table')->select('*')->get();

        return view('test.form')->with(['files' => $files]);
    }

    public function insertFile(Request $request)
    {
        //dd($request);
        // return "------------------";
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'filee' => 'required'
            ],
            [
                'filee.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();


        $file = $request->file('filee');
        $fileSize = $file->getSize();
        if ($fileSize > 50000) {
            return back()->with('error', 'The image size should be no more than 16KB.');
        }
        $fileContent = file_get_contents($file->getRealPath());
        $hexContent = bin2hex($fileContent);

        if ($request->hasfile('filee')) {

            try {
                $data = DB::table('test_table')->insert(
                    [

                        'filee' => $hexContent
                    ]
                );
            } catch (\Illuminate\Database\QueryException $e) {
                //dd($e->getMessage());
            }
        }


        return back()->with('status', 'Student Picture Updated Successfully');
    }

    public function getFile() {}



    public function store(Request $request)
    {
        $file = $request->file('file');

        $model = new TestModel;
        $model->filee = $file->getClientOriginalName();
        $model->file_content = file_get_contents($file->getRealPath());
        $model->save();

        return redirect()->back()->with('success', 'File stored successfully');
    }

    public function retrieve($id)
    {
        $model = TestModel::find($id);

        if (!$model) {
            abort(404);
        }

        return response($model->file_content)
            ->header('Content-Type', 'application/pdf'); // Adjust the Content-Type based on your file type

    }


    //Page header
    public function Header()
    {
        // Logo
        $image_file = K_PATH_IMAGES . 'logo_example.jpg';
        PDF::mage($image_file, 10, 10, 15, '', 'JPG', '', 'T', false, 300, '', false, false, 0, false, false, false);
        // Set font
        PDF::SetFont('helvetica', 'B', 20);
        // Title
        PDF::Cell(0, 15, '<< TCPDF Example 003 >>', 0, false, 'C', 0, '', 0, false, 'M', 'M');
    }

    // Page footer
    public function Footer()
    {
        // Position at 15 mm from bottom
        PDF::SetY(-15);
        // Set font
        PDF::SetFont('helvetica', 'I', 8);
        // Page number
        PDF::Cell(0, 10, 'Page ' . PDF::getAliasNumPage() . '/' . PDF::getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }

    public function testTcpdf()
    {

        //dd('tcpdf');


        //============================================================+
        // File name   : example_003.php
        // Begin       : 2008-03-04
        // Last Update : 2013-05-14
        //
        // Description : Example 003 for TCPDF class
        //               Custom Header and Footer
        //
        // Author: Nicola Asuni
        //
        // (c) Copyright:
        //               Nicola Asuni
        //               Tecnick.com LTD
        //               www.tecnick.com
        //               info@tecnick.com
        //============================================================+

        /**
         * Creates an example PDF TEST document using TCPDF
         * @package com.tecnick.tcpdf
         * @abstract TCPDF - Example: Custom Header and Footer
         * @author Nicola Asuni
         * @since 2008-03-04
         */

        // Include the main TCPDF library (search for installation path).
        //        require_once('tcpdf_include.php');


        // Extend the TCPDF class to create custom Header and Footer





        // create new PDF document
        $pdf =  PDF::MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

        // set document information
        PDF::SetCreator(PDF_CREATOR);
        PDF::SetAuthor('Nicola Asuni');
        PDF::SetTitle('TCPDF Example 003');
        PDF::SetSubject('TCPDF Tutorial');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // set default header data
        PDF::SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);

        // set header and footer fonts
        PDF::setHeaderFont(array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
        PDF::setFooterFont(array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

        // set default monospaced font
        PDF::SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        PDF::SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        PDF::SetHeaderMargin(PDF_MARGIN_HEADER);
        PDF::SetFooterMargin(PDF_MARGIN_FOOTER);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);

        // set some language-dependent strings (optional)
        //        if (@file_exists(dirname(__FILE__) . '/lang/eng.php')) {
        //            require_once(dirname(__FILE__) . '/lang/eng.php');
        //            PDF::setLanguageArray($l);
        //        }

        // ---------------------------------------------------------

        // set font
        PDF::SetFont('times', 'BI', 12);

        // add a page
        PDF::AddPage();

        // set some text to print
        $txt = <<<EOD
TCPDF Example 003

Custom page header and footer are defined by extending the TCPDF class and overriding the Header() and Footer() methods.
EOD;

        // print a block of text using Write()
        PDF::Write(0, $txt, '', 0, 'C', true, 0, false, false, 0);

        // ---------------------------------------------------------

        //Close and output PDF document
        PDF::Output('example_003.pdf', 'I');
    }

    public function testReport()
    {


        return view('test.test_report');
    }


    public function payrollData()
    {

        $emp_id = array('1002655', '11017', '10280', '1000023', '1000924', '1002837', '1002978', '1003058', '1003067', '1003093', '1003094', '1003097', '1003098', '1003104', '1003010', '1003018', '1003302', '1003304', '1003161', '1003167', '1003170', '1003180', '1003187', '1003420', '1003421', '1003425', '1003434', '1003576', '1003313', '1003703', '1003772', '1003529', '1003815', '1003977', '1003994', '1004887', '1005138', '1004191', '1004204', '1004183', '1004741', '1004890', '1004251', '1004661', '1004241', '1004765', '1004805', '1004841', '1004252', '1004840', '1004672', '1004541', '1004528', '1004763', '1004803', '1004806', '1004542', '1005055', '1005200', '1005202', '1004493', '1005197', '1005199', '1004809', '1005316', '1005319', '1004193', '1004928', '1005198', '1004359', '1004878', '1004888', '1002140', '1004237', '1004392', '1004666', '1003266', '1004067', '1005318', '1005260', '1005315', '1005201', '1004398', '1004440', '1005189', '1004512', '1005079', '1005317', '1004035', '1004742', '1004987', '1004662', '1004663', '1004671', '1005195', '1001053', '1004764', '1004802', '1005203', '1004839', '1005712', '1002669', '10233', '1005644', '1002892', '1005545', '1003579', '1004399', '1004838', '1005432', '1004670', '1005871', '1000576', '1004190', '1005645', '1005721', '1005652', '1003527', '1004923', '1005702', '1005651', '1004195', '1005654', '1005818', '1005544', '1005648', '1005766', '1005748', '1003096', '1005752', '1005543');
        //dd($emp_id);
        foreach ($emp_id as $val) {
            //dd($val);
            $data = DB::statement("insert into employees_attendance (attend_date,time_in,time_out,current_time_in,current_time_out,emp_id)values('2024-01-28','00:00','00:00','','','" . $val . "') ");
        }
        return 'completed';
    }


    public function getIP(Request $request)
    {

        $localIP = $_SERVER["REMOTE_ADDR"];
        // Get the client's IP address
        $clientIP = $request->ip();

        // Perform a reverse DNS lookup to get the hostname
        $clientIP = gethostbyaddr($clientIP);




        if (!function_exists('getMacAddress')) {
            function getMacAddress()
            {
                $macAddress = null;

                if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                    // Windows OS
                    @exec('getmac /NH /FO CSV', $output, $resultCode);
                    if ($resultCode === 0) {
                        $macAddress = explode(',', $output[0])[0];
                        $macAddress = str_replace('"', '', $macAddress);
                    }
                } else {
                    // Unix-based OS (Linux, macOS)
                    @exec('ifconfig -a', $output, $resultCode);
                    if ($resultCode === 0) {
                        foreach ($output as $line) {
                            if (preg_match('/([0-9A-Fa-f]{2}[:-]){5}([0-9A-Fa-f]{2})/', $line, $matches)) {
                                $macAddress = $matches[0];
                                break;
                            }
                        }
                    }
                }

                return $macAddress ?: 'MAC address not found';
            }
        }


        $macAddress = getMacAddress();
        dd($localIP, $clientIP, $clientIP, $macAddress);
        echo $localIP;
    }


    public function problem()
    {

        $query = DB::select("SELECT TRANS_STUDENT_ID,
STUDENT_NAME,
faculty_id,
(select faculty from faculties where faculty_id = x.faculty_id) faculty,
(select project from projects where project_id = (select project_id from students_enrollment_report ser where ser.student_id = trans_student_id) ) project,
(select project_id from students_enrollment_report ser where ser.student_id = trans_student_id)
as project_id,
(select transport_name from transports
 where transport_id = (select transport_id from students_enrollment  se
 where se.student_id = trans_student_id))
 transport,
(select transport_station from transport_station where transport_station_id = (
(select transport_station_id from students_enrollment_report ser where ser.student_id = trans_student_id)))
 as ROUTE,
TRANSPORT_STATUS,GENDER, TRANSPORT_DROPPED_DATE,TRANSPORT_ADMISSION_DATE,
MIN(DUE_DATE) Charged_From,
MAX(DUE_DATE) Charged_To,
ROUND(-
(SUM(NVL(DR_TRANSPORT_INCOME,0)) - SUM(NVL(CR_TRANSPORT_INCOME,0))/
decode( nvl(
ROUND(MONTHS_BETWEEN(MAX(DUE_DATE),MIN(DUE_DATE))),0),0,1,ROUND(MONTHS_BETWEEN(MAX(DUE_DATE),MIN(DUE_DATE)))+1))
)
 TRANSPORT_RATE,
decode(sign(sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0))),1,
sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0)),
0) opening_TRANSPORT_receivable,
decode(sign(sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0))),-1,
sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0)),
0)
 opening_TRANSPORT_payable,
SUM(NVL(CR_TRANSPORT_INCOME,0)) - SUM(NVL(DR_TRANSPORT_INCOME,0)) Transport_INCOME,
SUM(NVL(CR_TRANSPORT_ADD,0)) - SUM(NVL(DR_TRANSPORT_ADD,0)) Transport_ADDITIONS,
SUM(NVL(CR_TRANSPORT_WO,0)) - SUM(NVL(DR_TRANSPORT_WO,0)) Transport_WRITE_OFF,
(-SUM(NVL(TRANSPORT_DISCOUNT,0))) TRANSPORT_DISCOUNT,           -- Changes on 16-Dec by Ovais minus sign addition
(-SUM(NVL(TRANSPORT_RECEIPT,0))) TRANSPORT_RECEIPT,
(SUM(NVL(TRANSPORT_REFUNDS,0)) + (SUM(NVL(DR_TRANSPORT_REFUNDS,0)) - SUM(NVL(CR_TRANSPORT_REFUNDS,0)))) TRANSPORT_REFUNDS,
CASE WHEN
(decode(sign(sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0))),1,
sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0)),
0) +
decode(sign(sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0))),-1,
sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0)),
0)
 +
SUM(NVL(CR_TRANSPORT_INCOME,0)) - SUM(NVL(DR_TRANSPORT_INCOME,0)) +
SUM(NVL(CR_TRANSPORT_ADD,0)) - SUM(NVL(DR_TRANSPORT_ADD,0)) +
SUM(NVL(CR_TRANSPORT_WO,0)) - SUM(NVL(DR_TRANSPORT_WO,0)) +
(-SUM(NVL(TRANSPORT_RECEIPT,0))) +
(-SUM(NVL(Transport_DISCOUNT,0))) +
(SUM(NVL(TRANSPORT_REFUNDS,0)) + (SUM(NVL(DR_TRANSPORT_REFUNDS,0)) - SUM(NVL(CR_Transport_REFUNDS,0)))))
>0 THEN
(decode(sign(sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0))),1,
sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0)),
0) +
decode(sign(sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0))),-1,
sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0)),
0)
 +
SUM(NVL(CR_TRANSPORT_INCOME,0)) - SUM(NVL(DR_TRANSPORT_INCOME,0)) +
SUM(NVL(CR_TRANSPORT_ADD,0)) - SUM(NVL(DR_TRANSPORT_ADD,0)) +
SUM(NVL(CR_TRANSPORT_WO,0)) - SUM(NVL(DR_TRANSPORT_WO,0)) +
(-SUM(NVL(TRANSPORT_RECEIPT,0))) +
(-SUM(NVL(Transport_DISCOUNT,0))) +      -- Changes on 16-Dec by Ovais addition
(SUM(NVL(TRANSPORT_REFUNDS,0)) + (SUM(NVL(DR_TRANSPORT_REFUNDS,0)) - SUM(NVL(CR_TRANSPORT_REFUNDS,0)))))
 else 0 end  Closing_TRANSPORT_receivable,
 ---
 CASE WHEN
(decode(sign(sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0))),1,
sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0)),
0) +
decode(sign(sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0))),-1,
sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0)),
0)
 +
SUM(NVL(CR_TRANSPORT_INCOME,0)) - SUM(NVL(DR_TRANSPORT_INCOME,0)) +
SUM(NVL(CR_TRANSPORT_ADD,0)) - SUM(NVL(DR_TRANSPORT_ADD,0)) +
SUM(NVL(CR_TRANSPORT_WO,0)) - SUM(NVL(DR_TRANSPORT_WO,0)) +
(-SUM(NVL(TRANSPORT_RECEIPT,0))) +
(-SUM(NVL(Transport_DISCOUNT,0))) +
(SUM(NVL(TRANSPORT_REFUNDS,0)) + (SUM(NVL(DR_TRANSPORT_REFUNDS,0)) - SUM(NVL(CR_TRANSPORT_REFUNDS,0)))))
<0 THEN
(decode(sign(sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0))),1,
sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0)),
0) +
decode(sign(sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0))),-1,
sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0)),
0)
 +
SUM(NVL(CR_Transport_INCOME,0)) - SUM(NVL(DR_Transport_INCOME,0)) +
SUM(NVL(CR_Transport_ADD,0)) - SUM(NVL(DR_Transport_ADD,0)) +
SUM(NVL(CR_Transport_WO,0)) - SUM(NVL(DR_Transport_WO,0)) +
(-SUM(NVL(Transport_RECEIPT,0))) +
(-SUM(NVL(Transport_DISCOUNT,0))) +      -- Changes on 16-Dec by Ovais addition
(SUM(NVL(Transport_REFUNDS,0)) + (SUM(NVL(DR_Transport_REFUNDS,0)) - SUM(NVL(CR_Transport_REFUNDS,0)))))
 else 0 end  Closing_Transport_payable ,
   (select max(transaction_date)  from drcr_transactions DCT where student_id = x.TRANS_STUDENT_ID and detail_account_id =1079 and voucher_type ='BR') max_date,
      (select status from students_enrollment_report ser where student_id = TRANS_STUDENT_ID) main_status,
   (select semester from students_enrollment_report ser where student_id = TRANS_STUDENT_ID) semester
      --,SUM(NVL(DR_Transport_INCOME,0)) - SUM(NVL(CR_Transport_INCOME,0)) DIV,decode( nvl(
---ROUND(MONTHS_BETWEEN(MAX(DUE_DATE),MIN(DUE_DATE))),0),0,1,ROUND(MONTHS_BETWEEN(MAX(DUE_DATE),MIN(DUE_DATE)))+1) b
  FROM (
  select a.transaction_date,a.transaction_id, a.trans_student_id,SE.STUDENT_NAME,
SE.Transport_STATUS,SE.GENDER, SE.Transport_DROPPED_DATE,SE.Transport_ADMISSION_DATE,
a.detail_account_id,b.detail_account_title,
(select distinct faculty_id from students_enrollment_report ser where ser.student_id = a.trans_student_id) Faculty_id,
a.voucher_type,a.dr,a.cr  ,
case when A.voucher_tYpe in ('ATV','PTV','BR','JV','BP') AND to_datE(A.transaction_date,'DD-MON-RRRR') < '01-NOV-24'  AND B.DETAIL_ACCOUNT_ID IN ( 1081,677,782) THEN NVL(DR,0) ELSE 0 END DR_opening_balance,
case when A.voucher_tYpe in ('ATV','PTV','BR','JV','BP') AND to_datE(A.transaction_date,'DD-MON-RRRR') < '02-NOV-24'  AND B.DETAIL_ACCOUNT_ID IN ( 1081,677,782) THEN NVL(CR,0) ELSE 0 END CR_opening_balance,
case when  A.voucher_tYpe in ('PTV') AND A.TRANSACTION_DATE BETWEEN to_datE('01-NOV-24','DD-MON-RRRR') and to_datE('02-NOV-24','DD-MON-RRRR') THEN TRANSACTION_DATE ELSE NULL END DUE_DATE,
case when A.voucher_tYpe in ('PTV','ATV') AND B.DETAIL_ACCOUNT_ID IN (3,398,961) AND A.TRANSACTION_DATE BETWEEN to_datE('01-NOV-24','DD-MON-RRRR') and to_datE('02-NOV-24','DD-MON-RRRR') THEN DR ELSE 0 END DR_TRANSPORT_INCOME,
case when A.voucher_tYpe in ('PTV','ATV') AND B.DETAIL_ACCOUNT_ID IN (3,398,961) AND A.TRANSACTION_DATE BETWEEN to_datE('01-NOV-24','DD-MON-RRRR') and to_datE('02-NOV-24','DD-MON-RRRR') THEN CR ELSE 0 END CR_TRANSPORT_INCOME,
case when A.voucher_tYpe in ('ATV','PTV') AND B.DETAIL_ACCOUNT_ID IN (1054,671,2609) AND A.TRANSACTION_DATE BETWEEN to_datE('01-NOV-24','DD-MON-RRRR') and to_datE('02-NOV-24','DD-MON-RRRR') THEN DR ELSE 0 END DR_TRANSPORT_ADD,
case when A.voucher_tYpe in ('ATV','PTV') AND B.DETAIL_ACCOUNT_ID IN (1054,671,2609) AND A.TRANSACTION_DATE BETWEEN to_datE('01-NOV-24','DD-MON-RRRR') and to_datE('02-NOV-24','DD-MON-RRRR') THEN CR ELSE 0 END CR_TRANSPORT_ADD,
case when A.voucher_tYpe in ('ATV') AND B.DETAIL_ACCOUNT_ID = 230 AND A.TRANSACTION_DATE BETWEEN to_datE('01-NOV-24','DD-MON-RRRR') and to_datE('02-NOV-24','DD-MON-RRRR') THEN DR ELSE 0 END DR_TRANSPORT_WO,
case when A.voucher_tYpe in ('ATV') AND B.DETAIL_ACCOUNT_ID = 230 AND A.TRANSACTION_DATE BETWEEN to_datE('01-NOV-24','DD-MON-RRRR') and to_datE('02-NOV-24','DD-MON-RRRR') THEN CR ELSE 0 END CR_TRANSPORT_WO,
case when A.voucher_tYpe in ('ATV') AND B.DETAIL_ACCOUNT_ID = 399 AND A.TRANSACTION_DATE BETWEEN to_datE('01-NOV-24','DD-MON-RRRR') and to_datE('02-NOV-24','DD-MON-RRRR') THEN DR ELSE 0 END TRANSPORT_DISCOUNT,
case when A.voucher_tYpe in ('BR') AND B.DETAIL_ACCOUNT_ID = 1081 AND A.TRANSACTION_DATE BETWEEN to_datE('01-NOV-24','DD-MON-RRRR') and to_datE('02-NOV-24','DD-MON-RRRR') THEN CR ELSE 0 END TRANSPORT_RECEIPT,
case when A.voucher_tYpe in ('BR') AND B.DETAIL_ACCOUNT_ID IN (1081,677,782) AND A.TRANSACTION_DATE BETWEEN to_datE('01-NOV-24','DD-MON-RRRR') and to_datE('02-NOV-24','DD-MON-RRRR') THEN DR ELSE 0 END TRANSPORT_REFUNDS,
case when A.voucher_tYpe in ('BP','JV') AND B.DETAIL_ACCOUNT_ID IN (1081,677,782)  AND A.TRANSACTION_DATE BETWEEN to_datE('01-NOV-24','DD-MON-RRRR') and to_datE('02-NOV-24','DD-MON-RRRR') THEN DR ELSE 0 END DR_TRANSPORT_REFUNDS,
case when A.voucher_tYpe in ('BP','JV') AND B.DETAIL_ACCOUNT_ID IN (1081,677,782)AND A.TRANSACTION_DATE BETWEEN to_datE('01-NOV-24','DD-MON-RRRR') and to_datE('02-NOV-24','DD-MON-RRRR') THEN CR ELSE 0 END CR_TRANSPORT_REFUNDS,
a.detail_narration from drcr_transactions a, detail_chart_of_accounts B, students_enrollment SE
where a.detail_account_id=b.detail_account_id
--and a.trans_student_id in ( '988-2014' , '75-2016' )
 and a.ledger_type='Transport Related'
 and b.detail_account_id in (3,398,399,961,1054,230,1081,677,782,671,2609)
 ---AND A.TRANSACTION_DATE BETWEEN :p217_v_fromdate and :p217_v_todate
 AND A.TRANS_STUDENT_ID=SE.STUDENT_ID
order by  detail_account_id
) x
GROUP BY TRANS_STUDENT_ID,STUDENT_NAME, faculty_id,TRANSPORT_STATUS,GENDER,TRANSPORT_DROPPED_DATE,TRANSPORT_ADMISSION_DATE
ORDER BY  TRANS_STUDENT_ID");
        dd($query);
    }


    public function testing()
    {
        return view('abc');
    }


    public function def(Request $request)
    {
        $user_id = $request->input('user_id');

        $user_profile_session = DB::select("select emp.emp_id,emp.project_id,emp.emp_name,emp.father_name,emp.appointment_date,emp.gross_salary,
            emp.account_no,emp.payment_mode,emp.grade,emp.house_phone_no,emp.office_phone_no,emp.cell_no,emp.nic,emp.machine_id,emp.permanent_address,
            emp.current_address,emp.dob,emp.gender,emp.religion,emp.marital_status,emp.emp_status,emp.admin_user,emp.probation_date,emp.nic_expiry_date,
            emp.institute,emp.initial_joining_date,emp.profile_status,emp.official_email,emp.personal_email,emp.payscale,emp.type,emp.category,emp.hod,
            emp.report_to,emp.confirmation_date,emp.department_id, emp.appointment_nature_id, emp.faculty_id,
            dept.department_name,dept.department_short_name,desig.designation,
            nat.appointment_nature_id, nat.appointment_nature,p.project,f.faculty,emp.role_id,f.faculty_short_name
            from employees emp,departments dept,emp_designation desig, appointment_nature nat,projects p,faculties f
            where
            dept.department_id=emp.department_id
            and desig.designation_id=emp.designation_id
            and emp.appointment_nature_id=nat.appointment_nature_id
              and emp.project_id=p.project_id
              and emp.faculty_id=f.faculty_id
            and emp.emp_id='" . $user_id . "' ");

        dd($user_profile_session);

        if (count($user_profile_session) <= 0) {

            return redirect()->route('login')->withErrors(['message' => 'Employee Status Not Working!']);
        }


        $ishod = DB::table('leave_hierarchy')->where('level_id', '=', $user_id)->count();

        $report_to = DB::table('employees')->select('emp_name', 'emp_id', 'designation_id', 'department_id', 'report_to')
            ->where('report_to', '=', $user_id)
            ->count();

        $request->session()->put(['report_to' => $report_to]);

        $request->session()->put(['ishod' => $ishod]);

        $request->session()->put(['userinfo' => $user_profile_session[0]]);


        return redirect()->route('dashboard');
    }
}

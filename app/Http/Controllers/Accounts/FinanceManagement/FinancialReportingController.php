<?php

namespace App\Http\Controllers\Accounts\FinanceManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Accounts\Finance\ActiveTaxPayerListFBRIncomeTax;
use App\Models\User;
use Redirect;
use App\Imports\ActiveTaxPayerListFBRIncomeTaxImport;
use App\Models\Accounts\Finance\AssignCodeRangeToVendors;
use App\Models\Accounts\Finance\CreateHeadOfVendor;
use App\Models\Accounts\Finance\CreateGroupOfVendor;
use App\Models\Accounts\Finance\CreateVendorType;
use App\Models\Accounts\Finance\CreateBusinessClassOfVendor;
use App\Models\Accounts\Finance\RequestToCreateVendor;
use App\Models\Accounts\Finance\CreateVendorsandProfile;
use PDF;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Exports\BalancesheetannexureExport;
use Carbon\Carbon;

class FinancialReportingController extends Controller
{
    // **Reports**
    // INCOME STATEMENT 

    public function income_statement_report(Request $request)
    {
        // $data=DB::table('student_course_registeration')->where('student_id','820-2019')
        // ->whereDate('trans_date','2023-09-18')
        // ->get();
        $gl_report_data_list = [];
        $r_comp_code = null;
        $vendor_profile_code = null;
        $r_vendor_profile_code = null;
        $r_project_id = null;
        $r_faculty_id = null;
        $r_institute_id = null;
        $r_department_id = null;
        $from_date = null;
        $to_date = null;
        $from_month = null;
        $to_month = null;
        $from_year = null;
        $to_year = null;
        if (isset($request->submitbtn)) {

            // GET SUB GL ACC OLD IDS
            // GET FACULTIES OLD IDS
            $get_faculty_old_ids = DB::table('acc_faculties')->where('faculty_code', $request->faculty_id)->first();
            $old_faculty_ids = [];
            if ($get_faculty_old_ids) {
                for ($i = 1; $i <= 6; $i++) {
                    $column_name = "old_faculty_id" . $i;
                    if ($get_faculty_old_ids->$column_name) {
                        $old_faculty_ids[] = $get_faculty_old_ids->$column_name;
                    }
                }
            }

            // GET FACULTIES OLD IDS

            // GET Project OLD IDS
            $get_project_old_ids = DB::table('acc_operating_units')->where('project_code', $request->project_id)->first();
            $old_project_ids = [];
            if ($get_project_old_ids) {
                $old_project_ids[] = $get_project_old_ids->old_project_id;
            }

            // GET Project OLD IDS

            // GET Department OLD IDS
            $get_department_old_ids = DB::table('acc_department')->where('department_code', $request->department_id)->first();
            $department_old_ids = [];
            if ($get_department_old_ids) {
                for ($i = 1; $i <= 9; $i++) {
                    $column_name = "old_departments_id" . $i;
                    if ($get_department_old_ids->$column_name) {
                        $department_old_ids[] = $get_department_old_ids->$column_name;
                    }
                }
            }

            $placeholders = implode(',', $department_old_ids);

            // GET Department OLD IDS

            $from_date = date('Y-m-d', strtotime($request->from_date));
            $to_date = date('Y-m-d', strtotime($request->to_date));
            $from_month = date('Y-m', strtotime($request->from_month));
            $to_month = date('Y-m', strtotime($request->to_month));

            $from_year = $request->from_year;
            $to_year = $request->to_year;
            $r_comp_code = $request->comp_code;
            $r_vendor_profile_code = $request->vendor_profile_code;
            $r_project_id = $request->project_id;
            $r_faculty_id = $request->faculty_id;
            $r_institute_id = $request->institute_id;
            $r_department_id = $request->department_id;
            // (select project from projects where project_id = a.project_id) project,
            // and (FACULTY_id=:p700_FACULTY_id or nvl(:p700_FACULTY_id,0)=0)
            $gl_report_data_list = DB::select("select 
            to_date('" . $from_date . "')-1 as transaction_date
            ,0 as transaction_id,
            'Opening' as Detail_narration,
            'OP' as voucher_type,
            null as ledger_type,
            null as project,
            null as faculty,
            null as project_id,
            --null as pay_to,
            null as voucher_no,
            null as cheque_no,
            --null Student_name,
            '' GENERAL_REMARKS,
            --(select STUDENT_NAME from students_enrollment where   STUDENT_ID = a.STUDENT_ID) Student_name,
            --(select  GENERAL_REMARKS from  student_bank_voucher_detail sbvd where  sbvd.VOUCHER_NO = transactions_drcr_ums.ISSUED_VOUCHER_NO ) GENERAL_REMARKS,
            (case when (nvl(sum(dr),0)-nvl(sum(cr),0) > 0) then nvl(sum(dr),0)-nvl(sum(cr),0) else 0 end) as Dr
            ,(case when (nvl(sum(dr),0)-nvl(sum(cr),0) < 0) then (nvl(sum(dr),0)-nvl(sum(cr),0))* (-1) else 0 end) as Cr
            --,to_number(null) as Dr
            --,to_number(null) as Cr
            ,null as student_id,
            nvl(sum(dr),0)-nvl(sum(cr),0) as balance
            from transactions_drcr_ums a ,  char_of_accounts_vl coa 
            where 
            (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('" . implode(',', $old_project_ids) . "',0)=0) and
            (a.detail_account_id='" . $r_vendor_profile_code . "' or nvl('" . $r_vendor_profile_code . "',0)=0)
            and TRUNC(transaction_date)<'" . $from_date . "'
            and (faculty_id in ('" . implode(',', $old_faculty_ids) . "') or nvl('" . implode(',', $old_faculty_ids) . "',0)=0)
            " . (!empty($placeholders) ? " AND (department_id IN (" . $placeholders . "))" : "") . "
            and     a.DETAIL_ACCOUNT_ID = coa.DETAIL_ACCOUNT_ID
            and     coa.OPENING_FLAG = 'Y'
            --and :P700_WITHOUT_OPENING='N'
            having nvl(sum(dr),0)-nvl(sum(cr),0)<>0
            union all
            select transaction_date,transaction_id,detail_narration,voucher_type,project_id,ledger_type,
            (select project from projects where project_id = transactions_drcr_ums.project_id) project,
            (select faculty from faculties where faculty_id = transactions_drcr_ums.faculty_id) faculty,
            --(SELECT DISTINCT PAY_TO FROM TRANSACTIONS_DETAIL TD WHERE TRANSACTION_ID =transactions_drcr_ums.transaction_id AND 
            --DETAIL_ACCOUNT_ID = transactions_drcr_ums.DETAIL_ACCOUNT_ID) pay_to,
            (select max(voucher_type_sno) from transactions where transaction_id=transactions_drcr_ums.transaction_id),cheque_no,
            --(select  se.STUDENT_NAME from students_enrollment se  where   se.STUDENT_ID = transactions_drcr_ums.STUDENT_ID)Student_name,
            (select  max(GENERAL_REMARKS) from  student_bank_voucher_detail sbvd where  sbvd.VOUCHER_NO = transactions_drcr_ums.ISSUED_VOUCHER_NO ) GENERAL_REMARKS
            ,dr,cr,
            --(select student_id from transactions where transaction_id=transactions_drcr_ums.transaction_id) as student_id,
            trans_student_id as student_id,
            nvl((select nvl(sum(dr),0)-nvl(sum(cr),0) as balance
            from transactions_drcr_ums ab ,  char_of_accounts_vl coab 
            where 
            (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('" . implode(',', $old_project_ids) . "',0)=0) and
            (ab.detail_account_id='" . $r_vendor_profile_code . "' or nvl('" . $r_vendor_profile_code . "',0)=0)
            and TRUNC(transaction_date)<'" . $from_date . "'
            and (faculty_id in ('" . implode(',', $old_faculty_ids) . "') or nvl('" . implode(',', $old_faculty_ids) . "',0)=0)
            " . (!empty($placeholders) ? " AND (department_id IN (" . $placeholders . "))" : "") . "
            and     ab.DETAIL_ACCOUNT_ID = coab.DETAIL_ACCOUNT_ID
            and     coab.OPENING_FLAG = 'Y'
            --and :P700_WITHOUT_OPENING='N'
            ),0)
            +
            sum(nvl(dr,0)-nvl(cr,0)) 
            over (partition by 1 order by transaction_Date,transaction_id,voucher_type,detail_narration,dr,cr,rownum) 
            as balance
            from transactions_drcr_ums
            where 
            (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('" . implode(',', $old_project_ids) . "',0)=0) and
            (detail_account_id='" . $r_vendor_profile_code . "' or nvl('" . $r_vendor_profile_code . "',0)=0)
            and TRUNC(transaction_date) between '" . $from_date . "' and '" . $to_date . "'
            and (faculty_id in ('" . implode(',', $old_faculty_ids) . "') or nvl('" . implode(',', $old_faculty_ids) . "',0)=0)
            " . (!empty($placeholders) ? " AND (department_id IN (" . $placeholders . "))" : "") . "
            order by  transaction_date,transaction_id,voucher_type,detail_narration,dr,cr");

            // $builder = DB::table('table_name');
            // if (!empty($request->name)) {
            //     $builder->where('name', '=', $request->name);
            // }

            // if (!empty($request->f_name)) {
            //     $builder->where('f_name', '=', $request->f_name);
            // }

            // $gl_data_list = $builder->orderBy('id')->get();
            //
        }
        return view('accounts.finance.financial_reporting.income_statement_report', compact(
            'gl_report_data_list',
            'r_comp_code',
            'r_vendor_profile_code',
            'r_project_id',
            'r_faculty_id',
            'r_institute_id',
            'r_department_id',
            'from_date',
            'to_date',
            'from_month',
            'to_month',
            'from_year',
            'to_year'
        ));
    }

    public function income_statement_report_pdf(Request $request)
    {
        $from_date = date('Y-m-d', strtotime($request->pdf_report_from_date));
        $to_date = date('Y-m-d', strtotime($request->pdf_report_to_date));
        // $r_comp_code=$request->comp_code;
        $r_vendor_profile_code = $request->pdf_report_r_vendor_profile_code;
        $r_project_id = $request->pdf_report_project_id;
        $r_faculty_id = $request->pdf_report_faculty_id;
        $r_institute_id = $request->pdf_report_institute_id;
        $r_department_id = $request->pdf_report_department_id;

        $get_project_old_ids = DB::table('acc_operating_units')->where('project_code', $request->pdf_report_project_id)->first();

        // (select project from projects where project_id = a.project_id) project,
        // and (FACULTY_id=:p700_FACULTY_id or nvl(:p700_FACULTY_id,0)=0)
        $data_list = DB::select("select 
        to_date('" . $from_date . "')-1 as transaction_date
        ,0 as transaction_id,
        'Opening' as Detail_narration,
        'OP' as voucher_type,
        null as ledger_type,
        null as project,
        null as faculty,
        null as project_id,
        --null as pay_to,
        null as voucher_no,
        null as cheque_no,
        --null Student_name,
        '' GENERAL_REMARKS,
        --(select STUDENT_NAME from students_enrollment where   STUDENT_ID = a.STUDENT_ID) Student_name,
        --(select  GENERAL_REMARKS from  student_bank_voucher_detail sbvd where  sbvd.VOUCHER_NO = transactions_drcr_ums.ISSUED_VOUCHER_NO ) GENERAL_REMARKS,
        (case when (nvl(sum(dr),0)-nvl(sum(cr),0) > 0) then nvl(sum(dr),0)-nvl(sum(cr),0) else 0 end) as dr
        ,(case when (nvl(sum(dr),0)-nvl(sum(cr),0) < 0) then (nvl(sum(dr),0)-nvl(sum(cr),0))* (-1) else 0 end) as cr
        --,to_number(null) as Dr
        --,to_number(null) as Cr
        ,null as student_id,
        nvl(sum(dr),0)-nvl(sum(cr),0) as balance
        from transactions_drcr_ums a ,  char_of_accounts_vl coa 
        where 
        (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0) and
        (a.detail_account_id='" . $r_vendor_profile_code . "' or nvl('" . $r_vendor_profile_code . "',0)=0)
        and TRUNC(transaction_date)<'" . $from_date . "'
        and (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
        and (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
        and     a.DETAIL_ACCOUNT_ID = coa.DETAIL_ACCOUNT_ID
        and     coa.OPENING_FLAG = 'Y'
        --and :P700_WITHOUT_OPENING='N'
        having nvl(sum(dr),0)-nvl(sum(cr),0)<>0
        union all
        select transaction_date,transaction_id,detail_narration,voucher_type,project_id,ledger_type,
        (select project from projects where project_id = transactions_drcr_ums.project_id) project,
        (select faculty from faculties where faculty_id = transactions_drcr_ums.faculty_id) faculty,
        --(SELECT DISTINCT PAY_TO FROM TRANSACTIONS_DETAIL TD WHERE TRANSACTION_ID =transactions_drcr_ums.transaction_id AND 
        --DETAIL_ACCOUNT_ID = transactions_drcr_ums.DETAIL_ACCOUNT_ID) pay_to,
        (select max(voucher_type_sno) from transactions where transaction_id=transactions_drcr_ums.transaction_id),cheque_no,
        --(select  se.STUDENT_NAME from students_enrollment se  where   se.STUDENT_ID = transactions_drcr_ums.STUDENT_ID)Student_name,
        (select  max(GENERAL_REMARKS) from  student_bank_voucher_detail sbvd where  sbvd.VOUCHER_NO = transactions_drcr_ums.ISSUED_VOUCHER_NO ) GENERAL_REMARKS
        ,dr,cr,
        --(select student_id from transactions where transaction_id=transactions_drcr_ums.transaction_id) as student_id,
        trans_student_id as student_id,
        nvl((select nvl(sum(dr),0)-nvl(sum(cr),0) as balance
        from transactions_drcr_ums ab ,  char_of_accounts_vl coab 
        where 
        (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0) and
        (ab.detail_account_id='" . $r_vendor_profile_code . "' or nvl('" . $r_vendor_profile_code . "',0)=0)
        and TRUNC(transaction_date)<'" . $from_date . "'
        and (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
        and (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
        and     ab.DETAIL_ACCOUNT_ID = coab.DETAIL_ACCOUNT_ID
        and     coab.OPENING_FLAG = 'Y'
        --and :P700_WITHOUT_OPENING='N'
        ),0)
        +
        sum(nvl(dr,0)-nvl(cr,0)) 
        over (partition by 1 order by transaction_Date,transaction_id,voucher_type,detail_narration,dr,cr,rownum) 
        as balance
        from transactions_drcr_ums
        where 
        (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0) and
        (detail_account_id='" . $r_vendor_profile_code . "' or nvl('" . $r_vendor_profile_code . "',0)=0)
        and TRUNC(transaction_date) between '" . $from_date . "' and '" . $to_date . "'
        and (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
        and (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
        order by  transaction_date,transaction_id,voucher_type,detail_narration,dr,cr");

        // " . (!empty($placeholders) ? " AND (department_id IN (" . $placeholders . "))" : "") . "

        // $data_list = [
        //     (object) [
        //         'sort_order' => 1,
        //         'detail_account_id' => 'ACC001',
        //         'account' => 'Dummy Account 1',
        //         'op_dr' => 1000,
        //         'op_cr' => 500,
        //         'dr' => 700,
        //         'cr' => 200,
        //     ],
        //     (object) [
        //         'sort_order' => 2,
        //         'detail_account_id' => 'ACC002',
        //         'account' => 'Dummy Account 2',
        //         'op_dr' => 800,
        //         'op_cr' => 300,
        //         'dr' => 400,
        //         'cr' => 600,
        //     ],
        // ];
        //Trial
        //Get Student Data
        //Get Student Data
        // set document information
        //AR

        //***SET HEADER***
        $userprofile = session()->get('userinfo');
        $login_username = $userprofile->emp_name;
        $data = [];
        if (isset($get_project_old_ids)) {
            $project_name_title = $get_project_old_ids->project_name;
        } else {
            $project_name_title = "HAMDARD UNIVERSITY";
        }

        PDF::setHeaderCallback(function ($pdf) use ($from_date, $to_date, $login_username, $project_name_title) {

            PDF::SetFont('times', '', 9);
            PDF::Text(226, 20, "From the Desk of");
            PDF::SetFont('times', 'B', 9);
            PDF::Text(250, 20, $login_username);
            // Set font
            $userutl = public_path("/assets/images/payslip-logo.jpg");
            PDF::Image($userutl, 85, 0, 25, 25, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
            PDF::SetXY(0, 0);

            PDF::SetFont('times', '', 18);
            PDF::Text(109, 6, $project_name_title);

            // PDF::SetFont('times','', 15);
            // PDF::Text(123, 10, $get_project_old_ids->project_name);

            // PDF::SetFont('times','', 10);
            // PDF::Text(67, 14, "". $data->faculty ."");

            // PDF::SetFont('times','', 10);
            // PDF::Text(67, 18, "". $data->program ."");

            PDF::SetFont('times', '', 13);
            PDF::Text(109, 20, "VENDOR ACCOUNT STATEMENT");
            PDF::line(109, 26, 180, 26);

            PDF::SetFont('times', 'B', 10);
            PDF::Text(109, 28, "Period From " . date('d-M-Y', strtotime($from_date)) . " To " . date('d-M-Y', strtotime($to_date)) . "");

            // PDF::Text(1, 38, "Student ID:       ". $data->student_id ." ");

            // if ($data->gender=="Female") {
            //     // PDF::Text(1, 43, "Student Name:  ".$data->student_name." D/O ".$data->father_name."");
            // } else {
            //     // PDF::Text(1, 43, "Student Name:  ".$data->student_name." S/O ".$data->father_name."");
            // }

            // $PgNo= "Page " . PDF::getAliasNumPage() . " of " . PDF::getAliasNbPages();
            // PDF::SetFont('times','', 9);
            // PDF::Text(230, 2, " ".$PgNo." ");

            PDF::SetFont('times', '', 9);
            PDF::Text(265, 6, " " . date('D d M Y') . "");

            PDF::SetFont('times', '', 9);
            PDF::Text(270, 10, "(" . date('h:m a') . ")");

            PDF::SetFont('times', '', 10);
            // PDF::setCellPaddings(5, 0, 0, 5);
            $tbl = '<table border="1">
       
            <tr>
        <th align="center" bgcolor="#CCCCCC" width="110px" valign="M">Date <br></th>
        <th align="center" bgcolor="#CCCCCC" width="110px">Voucher Type</th>
        <th align="center" bgcolor="#CCCCCC" width="110px">Transaction ID</th>
        <th align="center" bgcolor="#CCCCCC" width="350px">Description</th>
        <th align="center" bgcolor="#CCCCCC" width="90px">Instrument No.</th>
        <th align="center" bgcolor="#CCCCCC" width="90px">Debit</th>
        <th align="center" bgcolor="#CCCCCC" width="90px">Credit</th>
        <th align="center" bgcolor="#CCCCCC" width="90px">Balance</th>
        </tr>
        ';
            $tbl .= '</table>';
            $pdf->SetXY(5, 60);
            $pdf->writeHTMLCell(295, 0, 1, 35, $tbl, 0, 0, 0, true, 'C', true);

            // $style3 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 3, 'color' => array(0,0,0));
            // PDF::line(1,56,215,56,$style3);
            // Set font

            $pdf->SetY(-500);
            $pdf->SetFont('helvetica', 'I', 8);
            PDF::Cell(560, 8, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
        });

        //***SET Footer***
        // PDF::setFooterCallback(function($pdf) {

        //     // Position at 15 mm from bottom
        //     $pdf->SetY(-15);
        //     // Set font
        //     $pdf->SetFont('helvetica', 'I', 8);
        //     // Page number
        //     $style28 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(5, 285, 40, 285, $style28);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(11, 287, "Checked By");

        //     $style29 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(65, 285, 100, 285, $style29);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(73, 287, "Prepared By");

        //     $style31 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(125, 285, 160, 285, $style31);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(135, 287, "Verified By");

        //     $style16 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(175, 285, 209, 285, $style16);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(190, 287, "Auditor");

        // });
        //AR
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Vendor Account Statement Report');
        PDF::SetSubject('Vendor Account Statement Report');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        PDF::setPageOrientation('L');

        // Disable auto page breaks
        // PDF::SetAutoPageBreak(false, 0);

        // Set margins
        PDF::SetMargins(0, 45, 0);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, 1);
        // PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        PDF::AddPage();

        PDF::SetFont('times', '', 9);

        $tbl = '<table border="1">';

        // $style3 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 3, 'color' => array(0,0,0));
        // PDF::line(1,56,215,56,$style3);
        $balance_total = 0;
        $t_dr = 0;
        $t_cr = 0;

        $after_loop = 0;
        foreach ($data_list as $key => $item) {
            $after_loop = $key + 1;

            $tbl .= '<tr>';
            $tbl .= '<td align="center" width="110px">&nbsp;' . date('d-M-Y', strtotime($item->transaction_date)) . '</td>';
            $tbl .= '<td align="center" width="110px">&nbsp;' . $item->voucher_type . '</td>';
            $tbl .= '<td align="center" width="110px">&nbsp;' . $item->transaction_id . '</td>';
            $tbl .= '<td align="left" width="350px" valign="middle">&nbsp;' . $item->detail_narration . '</td>';
            $tbl .= '<td align="center" width="90px"></td>';

            if ($item->dr != 0) {
                $tbl .= '<td align="center" width="90px">' . number_format($item->dr) . '</td>';
            } else {
                $tbl .= '<td align="center" width="90px"></td>';
            }

            if ($item->cr != 0) {
                $tbl .= '<td align="center" width="90px">' . number_format($item->cr) . '</td>';
            } else {
                $tbl .= '<td align="center" width="90px"></td>';
            }

            $tbl .= '<td align="center" width="90px">' . number_format($item->balance) . '</td>';
            $tbl .= '</tr>';
            $t_dr += $item->dr;
            $t_cr += $item->cr;
        }

        // Report Total
        $tbl .= '<tr>';
        $tbl .= '<td align="left" style="border-top: 1px solid black;" width="110px"><strong>&nbsp;Grand Total:</strong></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;" width="110px"></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;" width="110px"></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;" width="320px"></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;" width="90px"></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;" width="90px"><strong>' . number_format($t_dr) . '</strong></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;" width="90px"><strong>' . number_format($t_cr) . '</strong></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;" width="90px"><strong></strong></td>';
        $tbl .= '</tr>';
        $tbl .= '</table>';

        // PDF::SetXY(5, 50);
        PDF::writeHTMLCell(309, 0, 0, 45, $tbl, 0, 0, 0, true, 'C', true);

        PDF::Output('Vendor-Account-Statement-Report' . $from_date . 'To' . $to_date . '.pdf', 'I');
        // Trial
    }

    // Income Statement Annexures Notes

    public function income_statement_annexures_notes_report(Request $request)
    {
        $old_ids = [];
        $sub_gl_old_ids = [];
        $report_data_list = [];
        $r_comp_code = null;
        $vendor_profile_code = null;
        $r_vendor_profile_code = null;
        $r_project_id = null;
        $r_faculty_id = null;
        $r_institute_id = null;
        $r_department_id = null;
        $data = [];
        $sub_gl_data = [];

        // Year Filter
        $from_year = null;
        $to_year = null;
        $years = [];

        // Month Filter
        $from_month = null;
        $to_month = null;
        $months = [];

        // Date Filter
        $from_date = null;
        $to_date = null;

        $r_old_project_id = null;
        $r_old_faculty_id = null;
        $r_old_department_id = null;
        if (isset($request->submitbtn)) {

            // GET SUB GL ACC OLD IDS

            // GET FACULTIES OLD IDS
            $get_faculty_old_ids = DB::table('acc_faculties')->where('faculty_code', $request->faculty_id)->first();
            $old_faculty_ids = [];
            if ($get_faculty_old_ids) {
                for ($i = 1; $i <= 6; $i++) {
                    $column_name = "old_faculty_id" . $i;
                    if ($get_faculty_old_ids->$column_name) {
                        $old_faculty_ids[] = $get_faculty_old_ids->$column_name;
                    }
                }
            }

            // GET FACULTIES OLD IDS

            // GET Project OLD IDS
            $get_project_old_ids = DB::table('acc_operating_units')->where('project_code', $request->project_id)->first();
            $old_project_ids = [];
            if ($get_project_old_ids) {
                $old_project_ids[] = $get_project_old_ids->old_project_id;
            }

            // GET Project OLD IDS

            // GET Department OLD IDS
            $get_department_old_ids = DB::table('acc_department')->where('department_code', $request->department_id)->first();
            $department_old_ids = [];
            if ($get_department_old_ids) {
                for ($i = 1; $i <= 9; $i++) {
                    $column_name = "old_departments_id" . $i;
                    if ($get_department_old_ids->$column_name) {
                        $department_old_ids[] = $get_department_old_ids->$column_name;
                    }
                }
            }

            $placeholders = implode(',', $department_old_ids);

            // GET Department OLD IDS

            $r_old_project_id = $old_project_ids;
            $r_old_faculty_id = $old_faculty_ids;
            $r_old_department_id = $department_old_ids;

            if (isset($request->from_date) && isset($request->to_date)) {
                $from_year = null;
                $to_year = null;
                $from_month = null;
                $to_month = null;
                $from_date = date('Y-m-d', strtotime($request->from_date));
                $to_date = date('Y-m-d', strtotime($request->to_date));
            } else {
                $from_date = null;
                $to_date = null;
            }

            // if (isset($request->to_date)) {
            //     $to_date=date('Y-m-d',strtotime($request->to_date));
            // }else {
            //     $to_date = null;
            // }

            if (isset($request->from_month) && isset($request->to_month)) {
                $from_year = null;
                $to_year = null;
                $from_date = null;
                $to_date = null;
                $from_month = date('Y-m', strtotime($request->from_month)) . '-01';
                $to_month = date('Y-m', strtotime($request->to_month)) . '-01';
                $months = $this->getMonthsBetween($request->from_month, $request->to_month);
            } else {
                $from_month = null;
                $to_month = null;
            }

            // if (isset($request->to_month)) {
            //     $to_month=$request->to_month;
            // }else {
            //     $to_month = null;
            // }
            // dd($from_month,$to_month);
            if (isset($request->from_year) && isset($request->to_year)) {
                $from_month = null;
                $to_month = null;
                $from_date = null;
                $to_date = null;
                $from_year = $request->from_year;
                $to_year = $request->to_year;
            } else {
                $from_year = null;
                $to_year = null;
            }

            $r_comp_code = $request->comp_code;
            $r_vendor_profile_code = $request->vendor_profile_code;
            $r_project_id = $request->project_id;
            $r_faculty_id = $request->faculty_id;
            $r_institute_id = $request->institute_id;
            $r_department_id = $request->department_id;

            // For Month 

            // $month_from = $from_month;
            // $month_to = $to_month;
            // list($from_year, $from_month) = explode("-", $month_from);
            // list($to_year, $to_month) = explode("-", $month_to);
            // $months = [];
            // for ($year = $from_year; $year <= $to_year; $year++) {
            //     $start = ($year == $from_year) ? $from_month : 1;
            //     $end = ($year == $to_year) ? $to_month : 12;
            //     for ($month = $start; $month <= $end; $month++) {
            //         $months[] = sprintf('%s-%02d', date('M', mktime(0, 0, 0, $month, 1)), $year);
            //     }
            // }

            // For Month 

            // START

            $years = range($from_year, $to_year);

            $get_annexure_gl_accounts = DB::table('acc_gl_accounts')
                ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                ->select(
                    'acc_group_accounts.group_acc',
                    'acc_gl_accounts.gl_acc_code',
                    'acc_gl_accounts.gl_acc',
                    'acc_sub_gl_accounts.sub_gl_acc_code',
                    DB::raw('JSON_ARRAY(' . implode(',', array_map(function ($i) {
                        return 'acc_sub_gl_accounts.old_gl_id' . $i;
                    }, range(1, 17))) . ') as old_gl_ids')
                )
                ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                ->where('acc_gl_accounts.report_class', 'HUISA0001')
                ->where('acc_gl_accounts.status', 'Active')
                ->get();

            $unique_glacccode_old_ids = [];
            $unique_sub_glacccode_old_ids = [];

            foreach ($get_annexure_gl_accounts as $key => $value) {
                $arr_data = str_replace(['[', ']'], '', $value->old_gl_ids);
                if ($arr_data != "") {
                    $unique_glacccode_old_ids[$value->gl_acc_code][] = $arr_data;
                }
            }

            $old_ids = [];

            foreach ($unique_glacccode_old_ids as $key => $value) {
                $old_ids[$key] = implode(',', $value);
            }

            // Sub Gl 

            foreach ($get_annexure_gl_accounts as $key => $value) {
                $arr_data = str_replace(['[', ']'], '', $value->old_gl_ids);
                if ($arr_data != "") {
                    $unique_sub_glacccode_old_ids[$value->sub_gl_acc_code][] = $arr_data;
                }
            }

            $sub_gl_old_ids = [];

            foreach ($unique_sub_glacccode_old_ids as $key => $value) {
                $sub_gl_old_ids[$key] = implode(',', $value);
            }

            $pageSize = 5;
            $totalRecords = DB::table('acc_gl_accounts')
                ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                ->select('acc_gl_accounts.gl_acc_code')
                ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                ->where('acc_gl_accounts.report_class', 'HUISA0001')

                ->groupBy('acc_gl_accounts.gl_acc_code')
                ->get()
                ->count();

            $pages = ceil($totalRecords / $pageSize);
            $data = [];
            $sub_gl_data = [];
            // for ($page = 1; $page <= $pages; $page++) { // For Loop Start
            // $offset = ($page - 1) * $pageSize;
            // Output the result
            $get_annexure_gl_accounts_dataget = DB::table('acc_gl_accounts')
                ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                ->select('acc_gl_accounts.gl_acc_code')
                ->addSelect(DB::raw('MAX(acc_group_accounts.group_acc) as group_acc'))
                ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
                ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                ->where('acc_gl_accounts.report_class', 'HUISA0001')
                ->groupBy('acc_gl_accounts.gl_acc_code')
                // ->skip($offset)
                // ->take($pageSize)
                ->get();

            // $data=[];
            foreach ($get_annexure_gl_accounts_dataget as $key => $value) {
                // Gl data
                $data[] = [
                    'group_acc'    => $value->group_acc,
                    'gl_acc_code'  => $value->gl_acc_code,
                    'gl_acc'       => $value->gl_acc,
                    // 'cms_old_ids'  => $cms_old_ids,
                ];
            }

            // Sub Gl data
            foreach ($get_annexure_gl_accounts_dataget as $key => $value) {
                $get_sub_gl = DB::table('acc_sub_gl_accounts')->where(['gl_acc' => $value->gl_acc_code])->get();
                foreach ($get_sub_gl as $subgldata) {
                    $sub_gl_data[] = [
                        'group_acc'    => $value->group_acc,
                        'gl_acc_code'  => $value->gl_acc_code,
                        'gl_acc'       => $value->gl_acc,
                        'sub_gl_acc_code'       => $subgldata->sub_gl_acc_code,
                        'sub_gl_acc'       => $subgldata->sub_gl_acc
                        // 'cms_old_ids'  => $cms_old_ids,
                    ];
                }
            }

            // } // For Loop End

            // $sub_gl_data=[];
            // $data=[];
        }

        return view('accounts.finance.financial_reporting.income_statement_annexures_notes_report', compact(
            'report_data_list',
            'r_comp_code',
            'r_vendor_profile_code',
            'r_project_id',
            'r_faculty_id',
            'r_institute_id',
            'r_department_id',
            'from_date',
            'to_date',
            'from_month',
            'to_month',
            'from_year',
            'to_year',
            'data',
            'sub_gl_data',
            'old_ids',
            'sub_gl_old_ids',
            'years',
            'r_old_project_id',
            'r_old_faculty_id',
            'months',
            'r_old_department_id'
        ));
    }

    //   ***GL PDF Start*** 

    public function income_statement_annexures_notes_report_gl_pdf(Request $request)
    {
        $r_pdf_report_from_year = $request->pdf_report_from_year;
        $r_pdf_report_to_year = $request->pdf_report_to_year;
        $r_pdf_report_from_month = $request->pdf_report_from_month;
        $r_pdf_report_to_month = $request->pdf_report_to_month;
        $r_pdf_report_from_date = $request->pdf_report_from_date;
        $r_pdf_report_to_date = $request->pdf_report_to_date;
        $r_project_id = $request->pdf_report_project_id;
        $r_faculty_id = $request->pdf_report_faculty_id;
        $r_institute_id = $request->pdf_report_institute_id;
        $r_department_id = $request->pdf_report_department_id;

        if (isset($request->pdf_report_from_date) && isset($request->pdf_report_to_date)) {
            $from_year = null;
            $to_year = null;
            $from_month = null;
            $to_month = null;
            $from_date = date('Y-m-d', strtotime($request->pdf_report_from_date));
            $to_date = date('Y-m-d', strtotime($request->pdf_report_to_date));
        } else {
            $from_date = null;
            $to_date = null;
        }

        if (isset($request->pdf_report_from_month) && isset($request->pdf_report_to_month)) {
            $from_year = null;
            $to_year = null;
            $from_date = null;
            $to_date = null;
            $from_month = date('Y-m', strtotime($request->pdf_report_from_month)) . '-01';
            $to_month = date('Y-m', strtotime($request->pdf_report_to_month)) . '-01';
            $months = $this->getMonthsBetween($request->pdf_report_from_month, $request->pdf_report_to_month);
        } else {
            $from_month = null;
            $to_month = null;
        }

        if (isset($request->pdf_report_from_year) && isset($request->pdf_report_to_year)) {
            $from_month = null;
            $to_month = null;
            $from_date = null;
            $to_date = null;
            $from_year = $request->pdf_report_from_year;
            $to_year = $request->pdf_report_to_year;
        } else {
            $from_year = null;
            $to_year = null;
        }

        $get_project_old_ids = DB::table('acc_operating_units')->where('project_code', $request->pdf_report_project_id)->first();

        // (select project from projects where project_id = a.project_id) project,
        // and (FACULTY_id=:p700_FACULTY_id or nvl(:p700_FACULTY_id,0)=0)

        $get_annexure_gl_accounts = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->select(
                'acc_group_accounts.group_acc',
                'acc_gl_accounts.gl_acc_code',
                'acc_gl_accounts.gl_acc',
                'acc_sub_gl_accounts.sub_gl_acc_code',
                DB::raw('JSON_ARRAY(' . implode(',', array_map(function ($i) {
                    return 'acc_sub_gl_accounts.old_gl_id' . $i;
                }, range(1, 17))) . ') as old_gl_ids')
            )
            ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
            ->where('acc_gl_accounts.report_class', 'HUISA0001')
            ->where('acc_gl_accounts.status', 'Active')
            ->get();

        $unique_glacccode_old_ids = [];
        $unique_sub_glacccode_old_ids = [];

        foreach ($get_annexure_gl_accounts as $key => $value) {
            $arr_data = str_replace(['[', ']'], '', $value->old_gl_ids);
            if ($arr_data != "") {
                $unique_glacccode_old_ids[$value->gl_acc_code][] = $arr_data;
            }
        }

        $old_ids = [];

        foreach ($unique_glacccode_old_ids as $key => $value) {
            $old_ids[$key] = implode(',', $value);
        }

        // Sub Gl
        foreach ($get_annexure_gl_accounts as $key => $value) {
            $arr_data = str_replace(['[', ']'], '', $value->old_gl_ids);
            if ($arr_data != "") {
                $unique_sub_glacccode_old_ids[$value->sub_gl_acc_code][] = $arr_data;
            }
        }

        $sub_gl_old_ids = [];

        foreach ($unique_sub_glacccode_old_ids as $key => $value) {
            $sub_gl_old_ids[$key] = implode(',', $value);
        }

        $pageSize = 5;
        $totalRecords = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
            ->where('acc_gl_accounts.report_class', 'HUISA0001')
            ->groupBy('acc_gl_accounts.gl_acc_code')
            ->count();

        $pages = ceil($totalRecords / $pageSize);
        $data = [];
        $sub_gl_data = [];

        //***SET HEADER***
        $userprofile = session()->get('userinfo');
        $login_username = $userprofile->emp_name;
        $data = [];
        if (isset($get_project_old_ids)) {
            $project_name_title = $get_project_old_ids->project_name;
        } else {
            $project_name_title = "HAMDARD UNIVERSITY";
        }

        // Sub Gl Year Start
        if ($from_year != null && $to_year != null) {

            $years = range($r_pdf_report_from_year, $r_pdf_report_to_year);
            PDF::setHeaderCallback(function ($pdf) use ($r_pdf_report_from_year, $r_pdf_report_to_year, $years, $login_username, $project_name_title) {

                PDF::SetFont('times', '', 9);
                PDF::Text(226, 20, "From The Desk Of");
                PDF::SetFont('times', 'B', 9);
                PDF::Text(250, 20, $login_username);
                // Set font
                $userutl = public_path("/assets/images/payslip-logo.jpg");
                PDF::Image($userutl, 85, 0, 25, 25, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
                PDF::SetXY(0, 0);

                PDF::SetFont('times', '', 18);
                PDF::Text(109, 6, $project_name_title);

                PDF::SetFont('times', '', 13);
                PDF::Text(75, 20, "INCOME STATEMENT ANNEXURES / NOTES (AS PER GL)");
                PDF::line(75, 26, 205, 26);

                PDF::SetFont('times', 'B', 10);
                PDF::Text(109, 28, "Period From " . $r_pdf_report_from_year . " To " . $r_pdf_report_to_year . "");
                PDF::SetFont('times', '', 9);
                PDF::Text(265, 6, " " . date('D d M Y') . "");

                PDF::SetFont('times', '', 9);
                PDF::Text(270, 10, "(" . date('h:m a') . ")");
                PDF::SetFont('times', '', 10);

                $tbl = '<table>
                <tr>
                <th style="text-align:left;color:red;width:150px;border-bottom:1px solid black;">Group Account / <span style="text-align:left;color:blue;width:190px;border-bottom:1px solid black;">Gl Account</span></th>
                <th style="text-align:left;color:blue;width:290px;border-bottom:1px solid black;"></th>
                ';

                foreach ($years as $year) {
                    $tbl .= '<th style="text-align:center;border-bottom:1px solid black;">' . $year . '</th>';
                }

                $tbl .= '</tr></table>';

                $pdf->SetXY(5, 60);
                $pdf->writeHTMLCell(295, 0, 20, 35, $tbl, 0, 0, 0, true, 'C', true);
                $pdf->SetY(-500);
                $pdf->SetFont('helvetica', 'I', 8);
                PDF::Cell(560, 8, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
            });
            // Sub Gl Year End
        } elseif ($from_month != null && $to_month != null) {
            // Sub Gl Month Start
            PDF::setHeaderCallback(function ($pdf) use ($r_pdf_report_from_month, $r_pdf_report_to_month, $months, $login_username, $project_name_title) {

                PDF::SetFont('times', '', 9);
                PDF::Text(226, 20, "From The Desk Of");
                PDF::SetFont('times', 'B', 9);
                PDF::Text(253, 20, $login_username);

                // Set font
                $userutl = public_path("/assets/images/payslip-logo.jpg");
                PDF::Image($userutl, 85, 0, 25, 25, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
                PDF::SetXY(0, 0);

                PDF::SetFont('times', '', 18);
                PDF::Text(112, 8, $project_name_title);

                PDF::SetFont('times', '', 13);
                PDF::Text(87, 22, "INCOME STATEMENT ANNEXURES / NOTES (AS PER GL)");
                PDF::line(87, 28, 205, 28);

                PDF::SetFont('times', 'B', 10);
                PDF::Text(116, 30, "Period From " . date('F-Y', strtotime($r_pdf_report_from_month)) . " To " . date('F-Y', strtotime($r_pdf_report_to_month)) . "");
                PDF::SetFont('times', '', 9);
                PDF::Text(265, 6, " " . date('D d M Y') . "");

                PDF::SetFont('times', '', 9);
                PDF::Text(270, 10, "(" . date('h:m a') . ")");
                PDF::SetFont('times', '', 10);

                $tbl = '<table>
                <tr>
                <th style="text-align:left;color:red;width:306px;border-bottom:1px solid black;">Group Account / <span style="text-align:left;color:blue;border-bottom:1px solid black;">Gl Account</span></th>
                <th style="text-align:left;color:blue;width:1px;border-bottom:1px solid black;"></th>
                ';

                foreach ($months as $month) {
                    $tbl .= '<th style="text-align:center;border-bottom:1px solid black;width:100px;">' . date('F-Y', strtotime($month)) . '</th>';
                }

                $tbl .= '</tr></table>';

                $pdf->SetXY(5, 60);
                $pdf->writeHTMLCell(295, 0, 23, 38, $tbl, 0, 0, 0, true, 'C', true);
                $pdf->SetY(-500);
                $pdf->SetFont('helvetica', 'I', 8);
                PDF::Cell(565, 8, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
            });
            // Sub Gl Month End
        } elseif ($from_date != null && $to_date != null) {
            // Sub Gl Date Start
            PDF::setHeaderCallback(function ($pdf) use ($from_date, $to_date, $login_username, $project_name_title) {

                PDF::SetFont('times', '', 9);
                PDF::Text(225, 20, "From The Desk Of");
                PDF::SetFont('times', 'B', 9);
                PDF::Text(252, 20, $login_username);

                // Set fontTT
                $userutl = public_path("/assets/images/payslip-logo.jpg");
                PDF::Image($userutl, 85, 0, 25, 25, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
                PDF::SetXY(0, 0);

                PDF::SetFont('times', '', 18);
                PDF::Text(112, 7, $project_name_title);

                PDF::SetFont('times', '', 13);
                PDF::Text(80, 22, "INCOME STATEMENT ANNEXURES / NOTES (AS PER GL)");
                PDF::line(80, 28, 200, 28);

                PDF::SetFont('times', 'B', 10);
                PDF::Text(102, 29, "Period From " . date('d-F-Y', strtotime($from_date)) . " To " . date('d-F-Y', strtotime($to_date)) . "");
                PDF::SetFont('times', '', 9);
                PDF::Text(265, 6, " " . date('D d M Y') . "");

                PDF::SetFont('times', '', 9);
                PDF::Text(270, 10, "(" . date('h:m a') . ")");
                PDF::SetFont('times', '', 10);
                $tbl = '<table>
                <tr>
                <th style="text-align:left;color:red;width:180px;border-bottom:1px solid black;">Group Account / <span style="text-align:left;color:blue;width:190px;border-bottom:1px solid black;">Gl Account</span></th>
                <th style="text-align:center;color:blue;border-bottom:1px solid black;width:1px;"></th>
                ';
                $tbl .= '<th style="text-align:right;border-bottom:1px solid black;width:180px;"></th>';
                $tbl .= '</tr></table>';
                $pdf->SetXY(5, 60);
                $pdf->writeHTMLCell(309, 0, 52, 35, $tbl, 0, 0, 0, true, 'C', true);
                $pdf->SetY(-500);
                $pdf->SetFont('helvetica', 'I', 8);
                PDF::Cell(560, 8, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
            });
            // Sub Gl Date End
        } else {
            # code...
        }

        //***SET Footer***
        // PDF::setFooterCallback(function($pdf) {

        //     // Position at 15 mm from bottom
        //     $pdf->SetY(-15);
        //     // Set font
        //     $pdf->SetFont('helvetica', 'I', 8);
        //     // Page number
        //     $style28 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(5, 285, 40, 285, $style28);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(11, 287, "Checked By");

        //     $style29 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(65, 285, 100, 285, $style29);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(73, 287, "Prepared By");

        //     $style31 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(125, 285, 160, 285, $style31);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(135, 287, "Verified By");

        //     $style16 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(175, 285, 209, 285, $style16);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(190, 287, "Auditor");

        // });

        //AR
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('INCOME STATEMENT ANNEXURES / NOTES Report');
        PDF::SetSubject('INCOME STATEMENT ANNEXURES / NOTES Report');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        PDF::setPageOrientation('L');

        // Disable auto page breaks
        // PDF::SetAutoPageBreak(false, 0);

        // Set margins
        PDF::SetMargins(0, 45, 0);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, 1);
        // PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        PDF::AddPage();

        PDF::SetFont('times', '', 9);
        if ($from_year != null && $to_year != null) {
            // Sub Gl Year Start
            $tbl = $this->getHtmlTable_income_statement_annexures_notes_report_gl_pdf_year($sub_gl_data, $r_pdf_report_from_year, $r_pdf_report_to_year, $old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id);
            PDF::writeHTMLCell(309, 0, 20, 45, $tbl, 0, 0, 0, true, 'C', true);
            PDF::Output('INCOME-STATEMENT-ANNEXURES-NOTES-Report' . $r_pdf_report_from_year . 'To' . $r_pdf_report_to_year . '.pdf', 'I');
            // Sub Gl Year End
        } elseif ($from_month != null && $to_month != null) {
            // Sub Gl Month Start
            $tbl = $this->getHtmlTable_income_statement_annexures_notes_report_gl_pdf_month($sub_gl_data, $from_month, $to_month, $old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id);
            PDF::writeHTMLCell(200, 0, 22, 45, $tbl, 0, 0, 0, true, 'C', true);
            PDF::Output('INCOME-STATEMENT-ANNEXURES-NOTES-Report' . date('F-Y', strtotime($from_month)) . ' To ' . date('F-Y', strtotime($to_month)) . '.pdf', 'I');
            // Sub Gl Month End
        } elseif ($from_date != null && $to_date != null) {
            // Sub Gl Date Start
            $tbl = $this->getHtmlTable_income_statement_annexures_notes_report_gl_pdf_date($sub_gl_data, $from_date, $to_date, $old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id);
            PDF::writeHTMLCell(270, 0, 50, 45, $tbl, 0, 0, 0, true, 'C', true);
            PDF::Output('INCOME-STATEMENT-ANNEXURES-NOTES-Report' . date('d-F-Y', strtotime($from_date)) . ' To ' . date('d-F-Y', strtotime($to_date)) . '.pdf', 'I');
            // Sub Gl Date End
        } else {
        }
    }

    private function getHtmlTable_income_statement_annexures_notes_report_gl_pdf_year($sub_gl_data, $r_pdf_report_from_year, $r_pdf_report_to_year, $old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id)
    {
        function getValueForKey($key, $old_ids)
        {
            // Check if the key exists in the array
            if (array_key_exists($key, $old_ids)) {
                // Return the corresponding value
                return $old_ids[$key];
            } else {
                // Key not found
                return "Key not found";
            }
        }

        $years = range($r_pdf_report_from_year, $r_pdf_report_to_year);
        $get_group_acc_data = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->select('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
            ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
            ->where('acc_gl_accounts.report_class', 'HUISA0001')
            ->where('acc_gl_accounts.status', 'Active')
            ->groupBy('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')

            ->get();

        ob_start();
?>
        <table>

            <tbody>

                <?php
                $group_total = [];
                $gl_total = [];
                foreach ($years as $key => $year) {
                    $group_total[$year] = 0;
                    $gl_total[$year] = 0;
                }

                // Group Account 

                foreach ($get_group_acc_data as $item1): ?>
                    <tr>
                        <td style="color:red;text-align:left;width:150px;"><?php echo $item1->group_acc; ?></td>
                        <td></td>
                        <?php foreach ($years as $year): ?>
                            <td style="text-align:left;"></td>
                        <?php endforeach; ?>
                    </tr>

                    <?php $get_gl_acc_data = DB::table('acc_gl_accounts')
                        ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                        ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                        ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                        ->select('acc_gl_accounts.gl_acc_code')
                        ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
                        ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                        ->where('acc_gl_accounts.report_class', 'HUISA0001')
                        ->where('acc_gl_accounts.status', 'Active')
                        ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
                        ->groupBy('acc_gl_accounts.gl_acc_code')
                        ->get();
                    ?>

                    <!-- Gl  -->
                    <?php
                    foreach ($get_gl_acc_data as $item2):
                        $cms_old_ids = getValueForKey($item2->gl_acc_code, $old_ids);
                        $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                            ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                            ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                            ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                            ->select('acc_head_of_accounts.head_acc as main_acc_type', 'acc_head_of_acc_type.head_of_acc_type as main_account_title', 'acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                            ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                            ->first();
                    ?>
                        <tr>
                            <td style="text-align:left;width:300px;color:blue;"><?php echo $item2->gl_acc; ?></td>
                            <td></td>
                            <?php foreach ($years as $key => $year): ?>
                                <td style="text-align:center;">
                                    <?php
                                    if ($cms_old_ids != "Key not found") {
                                        if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                            $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                            FROM transactions_drcr_ums
                                            WHERE detail_account_id IN ($cms_old_ids)
                                            AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                            AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                            AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                            AND TRUNC(transaction_date) BETWEEN
                                            (SELECT month_range_from
                                            FROM acc_financialyear_month_range 
                                            WHERE financial_year_code = ?)
                                            AND
                                            (SELECT month_range_to
                                            FROM acc_financialyear_month_range 
                                            WHERE financial_year_code = ?)", [$year, $year]);
                                        } else {
                                            $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                                            FROM transactions_drcr_ums
                                            WHERE detail_account_id IN ($cms_old_ids)
                                            AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                            AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                            AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                            AND TRUNC(transaction_date) BETWEEN
                                            (SELECT month_range_from
                                            FROM acc_financialyear_month_range 
                                            WHERE financial_year_code = ?)
                                            AND
                                            (SELECT month_range_to
                                            FROM acc_financialyear_month_range 
                                            WHERE financial_year_code = ?)", [$year, $year]);
                                        }
                                        $total_amount = $total_show[0]->balance;
                                        // $total_amount=1;

                                    } else {
                                        $total_amount = 0;
                                    }
                                    echo number_format($total_amount);

                                    $group_total[$year] += $total_amount;
                                    $gl_total[$year] += $total_amount;
                                    ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>

                    <?php endforeach; ?>
                    <!--Gl Total -->
                    <tr>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;"> Sub Total</td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;"></td>
                        <?php foreach ($years as $key => $year): ?>
                            <td style="text-align:center;border-top:1px solid black;border-bottom:1px solid black;">
                                <?php
                                echo number_format($gl_total[$year]);
                                $gl_total[$year] = 0;
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <!--Gl Total -->


                    <!--Group Total -->
                    <tr>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;background-color:gray;color:white;"> Total</td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:gray"></td>
                        <?php foreach ($years as $key => $year): ?>
                            <td style="text-align:center;border-top:1px solid black;border-bottom:1px solid black;background-color:gray;color:white;">
                                <?php
                                echo number_format($group_total[$year]);
                                $group_total[$year] = 0;
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <!--Group Total -->

                    <!-- Group  -->
                <?php endforeach; ?>
            </tbody>

        </table>
    <?php
        return ob_get_clean();
    }

    private function getHtmlTable_income_statement_annexures_notes_report_gl_pdf_month($sub_gl_data, $from_month, $to_month, $old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id)
    {
        function getValueForKey($key, $old_ids)
        {
            // Check if the key exists in the array
            if (array_key_exists($key, $old_ids)) {
                // Return the corresponding value
                return $old_ids[$key];
            } else {
                // Key not found
                return "Key not found";
            }
        }

        $months = $this->getMonthsBetween($from_month, $to_month);
        $get_group_acc_data = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->select('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
            ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
            ->where('acc_gl_accounts.report_class', 'HUISA0001')
            ->where('acc_gl_accounts.status', 'Active')
            ->groupBy('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
            ->get();

        ob_start();
    ?>
        <table>

            <tbody>

                <?php
                $group_total = [];
                $gl_total = [];
                foreach ($months as $month) {
                    $group_total[$month] = 0;
                    $gl_total[$month] = 0;
                }

                // Group Account 

                foreach ($get_group_acc_data as $item1): ?>
                    <tr>
                        <td style="color:red;text-align:left;width:150px;"><?php echo $item1->group_acc; ?></td>
                        <td style="width:1px;"></td>
                        <?php foreach ($months as $month): ?>
                            <td style="text-align:left;"></td>
                        <?php endforeach; ?>
                    </tr>

                    <?php $get_gl_acc_data = DB::table('acc_gl_accounts')
                        ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                        ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                        ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                        ->select('acc_gl_accounts.gl_acc_code')
                        ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
                        ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                        ->where('acc_gl_accounts.report_class', 'HUISA0001')
                        ->where('acc_gl_accounts.status', 'Active')
                        ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
                        ->groupBy('acc_gl_accounts.gl_acc_code')
                        ->get();
                    ?>

                    <!-- Gl  -->
                    <?php
                    foreach ($get_gl_acc_data as $item2):
                        $cms_old_ids = getValueForKey($item2->gl_acc_code, $old_ids);
                        $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                            ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                            ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                            ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                            ->select('acc_head_of_accounts.head_acc as main_acc_type', 'acc_head_of_acc_type.head_of_acc_type as main_account_title', 'acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                            ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                            ->first(); ?>
                        <tr>
                            <td style="text-align:left;width:300px;color:blue;"><?php echo $item2->gl_acc; ?></td>
                            <td></td>
                            <?php foreach ($months as $key => $month): ?>
                                <td style="text-align:center;width:100px;">
                                    <?php
                                    if ($cms_old_ids != "Key not found") {
                                        if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                            $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                            FROM transactions_drcr_ums
                                            WHERE detail_account_id IN ($cms_old_ids)
                                            AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                            AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                            AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                            AND TRUNC(transaction_date) BETWEEN '" . $from_month . "' and '" . $to_month . "'");
                                        } else {
                                            $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                                            FROM transactions_drcr_ums
                                            WHERE detail_account_id IN ($cms_old_ids)
                                            AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                            AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                            AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                            AND TRUNC(transaction_date) BETWEEN '" . $from_month . "' and '" . $to_month . "'");
                                        }
                                        $total_amount = $total_show[0]->balance;
                                        // $total_amount=1;

                                    } else {
                                        $total_amount = 0;
                                    }
                                    echo number_format($total_amount);

                                    $group_total[$month] += $total_amount;
                                    $gl_total[$month] += $total_amount;
                                    ?>
                                </td>
                            <?php endforeach; ?>

                        </tr>
                    <?php endforeach; ?>
                    <!--Gl Total -->
                    <tr>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;background-color:#00c292;"> Sub Total</td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:#00c292;"></td>
                        <?php foreach ($months as $key => $month): ?>
                            <td style="text-align:center;border-top:1px solid black;border-bottom:1px solid black;background-color:#00c292;">
                                <?php
                                echo number_format($gl_total[$month]);
                                $gl_total[$month] = 0;
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <!--Gl Total -->

                    <!--Group Total -->
                    <tr>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;background-color:#03a9f3;color:#fff;"> Total</td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:#03a9f3;"></td>
                        <?php foreach ($months as $key => $month): ?>
                            <td style="text-align:center;border-top:1px solid black;border-bottom:1px solid black;background-color:#03a9f3;color:#fff;">
                                <?php
                                echo number_format($group_total[$month]);
                                $group_total[$month] = 0;
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <!--Group Total -->

                    <!-- Group  -->
                <?php endforeach; ?>
            </tbody>

        </table>
    <?php
        return ob_get_clean();
    }

    private function getHtmlTable_income_statement_annexures_notes_report_gl_pdf_date($sub_gl_data, $from_date, $to_date, $old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id)
    {
        function getValueForKey($key, $old_ids)
        {
            // Check if the key exists in the array
            if (array_key_exists($key, $old_ids)) {
                // Return the corresponding value
                return $old_ids[$key];
            } else {
                // Key not found
                return "Key not found";
            }
        }

        $get_group_acc_data = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->select('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
            ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
            ->where('acc_gl_accounts.report_class', 'HUISA0001')
            ->where('acc_gl_accounts.status', 'Active')
            ->groupBy('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
            ->get();

        ob_start();
    ?>
        <table>

            <tbody>

                <?php

                $group_total = 0;
                $gl_total = 0;

                // Group Account 

                foreach ($get_group_acc_data as $item1): ?>
                    <tr>
                        <td style="color:red;text-align:left;width:200px;"><?php echo $item1->group_acc; ?></td>
                        <td style="width:1px;"></td>
                        <td style="text-align:left;"></td>
                    </tr>
                    <?php $get_gl_acc_data = DB::table('acc_gl_accounts')
                        ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                        ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                        ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                        ->select('acc_gl_accounts.gl_acc_code')
                        ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
                        ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                        ->where('acc_gl_accounts.report_class', 'HUISA0001')
                        ->where('acc_gl_accounts.status', 'Active')
                        ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
                        ->groupBy('acc_gl_accounts.gl_acc_code')
                        ->get();
                    ?>

                    <!-- Gl  -->
                    <?php
                    foreach ($get_gl_acc_data as $item2):
                        $cms_old_ids = getValueForKey($item2->gl_acc_code, $old_ids);
                        $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                            ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                            ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                            ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                            ->select('acc_head_of_accounts.head_acc as main_acc_type', 'acc_head_of_acc_type.head_of_acc_type as main_account_title', 'acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                            ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                            ->first(); ?>
                        <tr>
                            <td style="text-align:left;width:300px;color:blue;"><?php echo $item2->gl_acc; ?></td>
                            <td></td>

                            <!-- Year  -->
                            <td style="text-align:right;">
                                <?php
                                if ($cms_old_ids != "Key not found") {
                                    if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                        $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                        FROM transactions_drcr_ums
                                        WHERE detail_account_id IN ($cms_old_ids)
                                        AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                        AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                        AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                        AND TRUNC(transaction_date) BETWEEN '" . $from_date . "' and '" . $to_date . "'");
                                    } else {
                                        $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                                        FROM transactions_drcr_ums
                                        WHERE detail_account_id IN ($cms_old_ids)
                                        AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                        AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                        AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                        AND TRUNC(transaction_date) BETWEEN '" . $from_date . "' and '" . $to_date . "'");
                                    }
                                    $total_amount = $total_show[0]->balance;
                                    // $total_amount=1;

                                } else {
                                    $total_amount = 0;
                                }
                                echo number_format($total_amount);

                                $group_total += $total_amount;
                                $gl_total += $total_amount;
                                ?>
                            </td>

                        </tr>
                        <!-- Year  -->
                    <?php endforeach; ?>
                    <!--Gl Total Shariq-->
                    <tr>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;background-color:#00c292"> Sub Total</td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:#00c292"></td>
                        <td style="text-align:right;border-top:1px solid black;border-bottom:1px solid black;background-color:#00c292">
                            <?php
                            echo number_format($gl_total);
                            $gl_total = 0;
                            ?>
                        </td>
                    </tr>
                    <!--Gl Total -->

                    <!--Group Total -->
                    <tr>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;background-color:#03a9f3;color:white;"> Total</td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:gray"></td>
                        <td style="text-align:right;border-top:1px solid black;border-bottom:1px solid black;background-color:#03a9f3;color:white;">
                            <?php
                            echo number_format($group_total);
                            $group_total = 0;
                            ?>
                        </td>
                    </tr>
                    <!--Group Total -->

                    <!-- Group  -->
                <?php endforeach; ?>
            </tbody>

        </table>
    <?php
        return ob_get_clean();
    }

    //   ***GL PDF End***

    //  Sub Gl PDF Start
    public function income_statement_annexures_notes_report_sub_gl_pdf(Request $request)
    {
        $r_pdf_report_from_year = $request->pdf_report_from_year;
        $r_pdf_report_to_year = $request->pdf_report_to_year;
        $r_pdf_report_from_month = $request->pdf_report_from_month;
        $r_pdf_report_to_month = $request->pdf_report_to_month;
        $r_pdf_report_from_date = $request->pdf_report_from_date;
        $r_pdf_report_to_date = $request->pdf_report_to_date;
        $r_project_id = $request->pdf_report_project_id;
        $r_faculty_id = $request->pdf_report_faculty_id;
        $r_institute_id = $request->pdf_report_institute_id;
        $r_department_id = $request->pdf_report_department_id;

        if (isset($request->pdf_report_from_date) && isset($request->pdf_report_to_date)) {
            $from_year = null;
            $to_year = null;
            $from_month = null;
            $to_month = null;
            $from_date = date('Y-m-d', strtotime($request->pdf_report_from_date));
            $to_date = date('Y-m-d', strtotime($request->pdf_report_to_date));
        } else {
            $from_date = null;
            $to_date = null;
        }

        if (isset($request->pdf_report_from_month) && isset($request->pdf_report_to_month)) {
            $from_year = null;
            $to_year = null;
            $from_date = null;
            $to_date = null;
            $from_month = date('Y-m', strtotime($request->pdf_report_from_month)) . '-01';
            $to_month = date('Y-m', strtotime($request->pdf_report_to_month)) . '-01';
            $months = $this->getMonthsBetween($request->pdf_report_from_month, $request->pdf_report_to_month);
        } else {
            $from_month = null;
            $to_month = null;
        }

        if (isset($request->pdf_report_from_year) && isset($request->pdf_report_to_year)) {
            $from_month = null;
            $to_month = null;
            $from_date = null;
            $to_date = null;
            $from_year = $request->pdf_report_from_year;
            $to_year = $request->pdf_report_to_year;
        } else {
            $from_year = null;
            $to_year = null;
        }

        $get_project_old_ids = DB::table('acc_operating_units')->where('project_code', $request->pdf_report_project_id)->first();

        // (select project from projects where project_id = a.project_id) project,
        // and (FACULTY_id=:p700_FACULTY_id or nvl(:p700_FACULTY_id,0)=0)

        $get_annexure_gl_accounts = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->select(
                'acc_group_accounts.group_acc',
                'acc_gl_accounts.gl_acc_code',
                'acc_gl_accounts.gl_acc',
                'acc_sub_gl_accounts.sub_gl_acc_code',
                DB::raw('JSON_ARRAY(' . implode(',', array_map(function ($i) {
                    return 'acc_sub_gl_accounts.old_gl_id' . $i;
                }, range(1, 17))) . ') as old_gl_ids')
            )
            ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
            ->where('acc_gl_accounts.report_class', 'HUISA0001')
            ->where('acc_gl_accounts.status', 'Active')
            ->get();

        $unique_glacccode_old_ids = [];
        $unique_sub_glacccode_old_ids = [];

        foreach ($get_annexure_gl_accounts as $key => $value) {
            $arr_data = str_replace(['[', ']'], '', $value->old_gl_ids);
            if ($arr_data != "") {
                $unique_glacccode_old_ids[$value->gl_acc_code][] = $arr_data;
            }
        }

        $old_ids = [];

        foreach ($unique_glacccode_old_ids as $key => $value) {
            $old_ids[$key] = implode(',', $value);
        }

        // Sub Gl
        foreach ($get_annexure_gl_accounts as $key => $value) {
            $arr_data = str_replace(['[', ']'], '', $value->old_gl_ids);
            if ($arr_data != "") {
                $unique_sub_glacccode_old_ids[$value->sub_gl_acc_code][] = $arr_data;
            }
        }

        $sub_gl_old_ids = [];

        foreach ($unique_sub_glacccode_old_ids as $key => $value) {
            $sub_gl_old_ids[$key] = implode(',', $value);
        }

        $pageSize = 5;
        $totalRecords = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
            ->where('acc_gl_accounts.report_class', 'HUISA0001')
            ->groupBy('acc_gl_accounts.gl_acc_code')
            ->count();

        $pages = ceil($totalRecords / $pageSize);
        $data = [];
        $sub_gl_data = [];

        //***SET HEADER***
        $userprofile = session()->get('userinfo');
        $login_username = $userprofile->emp_name;
        $data = [];

        if (isset($get_project_old_ids)) {
            $project_name_title = $get_project_old_ids->project_name;
        } else {
            $project_name_title = "HAMDARD UNIVERSITY";
        }

        // Sub Gl Year Start
        if ($from_year != null && $to_year != null) {

            $years = range($r_pdf_report_from_year, $r_pdf_report_to_year);
            PDF::setHeaderCallback(function ($pdf) use ($r_pdf_report_from_year, $r_pdf_report_to_year, $years, $login_username, $project_name_title) {

                PDF::SetFont('times', '', 9);
                PDF::Text(226, 20, "From The Desk Of");
                PDF::SetFont('times', 'B', 9);
                PDF::Text(250, 20, $login_username);

                // Set font
                $userutl = public_path("/assets/images/payslip-logo.jpg");
                PDF::Image($userutl, 85, 0, 25, 25, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
                PDF::SetXY(0, 0);

                PDF::SetFont('times', '', 18);
                PDF::Text(109, 6, $project_name_title);

                PDF::SetFont('times', '', 13);
                PDF::Text(75, 20, "INCOME STATEMENT ANNEXURES / NOTES (AS PER SUB GL)");
                PDF::line(75, 26, 205, 26);

                PDF::SetFont('times', 'B', 10);
                PDF::Text(109, 28, "Period From " . $r_pdf_report_from_year . " To " . $r_pdf_report_to_year . "");
                PDF::SetFont('times', '', 9);
                PDF::Text(265, 6, " " . date('D d M Y') . "");

                PDF::SetFont('times', '', 9);
                PDF::Text(270, 10, "(" . date('h:m a') . ")");
                PDF::SetFont('times', '', 10);

                $tbl = '<table>
                <tr>
                <th style="text-align:left;color:red;width:250px;border-bottom:1px solid black;">Group Account/<span style="color:blue;">Gl Account</span>/ <span style="color:green;">Sub Gl Account</span></th>
                <th style="text-align:left;color:blue;border-bottom:1px solid black;"></th>
                <th style="text-align:left;color:green;border-bottom:1px solid black;"></th>
                ';

                foreach ($years as $year) {
                    $tbl .= '<th style="text-align:left;border-bottom:1px solid black;">' . $year . '</th>';
                }

                $tbl .= '</tr></table>';
                $pdf->SetXY(5, 60);
                $pdf->writeHTMLCell(295, 0, 1, 35, $tbl, 0, 0, 0, true, 'C', true);
                $pdf->SetY(-500);
                $pdf->SetFont('helvetica', 'I', 8);
                PDF::Cell(560, 8, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
            });
            // Sub Gl Year End
        } elseif ($from_month != null && $to_month != null) {
            // Sub Gl Month Start
            PDF::setHeaderCallback(function ($pdf) use ($r_pdf_report_from_month, $r_pdf_report_to_month, $months, $login_username, $project_name_title) {

                PDF::SetFont('times', '', 9);
                PDF::Text(226, 20, "From The Desk Of");
                PDF::SetFont('times', 'B', 9);
                PDF::Text(252, 20, $login_username);

                // Set font
                $userutl = public_path("/assets/images/payslip-logo.jpg");
                PDF::Image($userutl, 85, 0, 25, 25, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
                PDF::SetXY(0, 0);

                PDF::SetFont('times', '', 18);
                PDF::Text(109, 6, $project_name_title);

                PDF::SetFont('times', '', 13);
                PDF::Text(75, 22, "INCOME STATEMENT ANNEXURES / NOTES (AS PER SUB GL)");
                PDF::line(75, 28, 205, 28);

                PDF::SetFont('times', 'B', 10);
                PDF::Text(109, 30, "Period From " . date('F-Y', strtotime($r_pdf_report_from_month)) . " To " . date('F-Y', strtotime($r_pdf_report_to_month)) . "");
                PDF::SetFont('times', '', 9);
                PDF::Text(265, 6, " " . date('D d M Y') . "");

                PDF::SetFont('times', '', 9);
                PDF::Text(270, 10, "(" . date('h:m a') . ")");
                PDF::SetFont('times', '', 10);

                $tbl = '<table>
                <tr>
                <th style="text-align:left;color:red;width:320px;border-bottom:1px solid black;">Group Account /<span style="color:blue;"> Gl Account</span> / <span style="color:green;">Sub Gl Account</span></th>
                <th style="text-align:left;color:blue;border-bottom:1px solid black;width:5px;"></th>
                <th style="text-align:left;color:green;border-bottom:1px solid black;width:1px;"></th>
                ';

                foreach ($months as $month) {
                    $tbl .= '<th style="text-align:center;border-bottom:1px solid black;width:100px;">' . date('F-Y', strtotime($month)) . '</th>';
                }

                $tbl .= '</tr></table>';

                $pdf->SetXY(5, 60);
                $pdf->writeHTMLCell(295, 0, 21, 40, $tbl, 0, 0, 0, true, 'C', true);
                $pdf->SetY(-500);
                $pdf->SetFont('helvetica', 'I', 8);
                PDF::Cell(560, 8, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
            });
            // Sub Gl Month End
        } elseif ($from_date != null && $to_date != null) {
            // Sub Gl Date Start
            PDF::setHeaderCallback(function ($pdf) use ($from_date, $to_date, $login_username, $project_name_title) {

                PDF::SetFont('times', '', 9);
                PDF::Text(226, 20, "From The Desk Of");
                PDF::SetFont('times', 'B', 9);
                PDF::Text(252, 20, $login_username);

                // Set font
                $userutl = public_path("/assets/images/payslip-logo.jpg");
                PDF::Image($userutl, 85, 0, 25, 25, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
                PDF::SetXY(0, 0);

                PDF::SetFont('times', '', 18);
                PDF::Text(109, 6, $project_name_title);

                PDF::SetFont('times', '', 13);
                PDF::Text(75, 21, "INCOME STATEMENT ANNEXURES / NOTES (AS PER SUB GL)");
                PDF::line(75, 27, 205, 26);

                PDF::SetFont('times', 'B', 10);
                PDF::Text(109, 28, "Period From " . date('d-F-Y', strtotime($from_date)) . " To " . date('d-F-Y', strtotime($to_date)) . "");
                PDF::SetFont('times', '', 9);
                PDF::Text(265, 6, " " . date('D d M Y') . "");

                PDF::SetFont('times', '', 9);
                PDF::Text(270, 10, "(" . date('h:m a') . ")");
                PDF::SetFont('times', '', 10);

                $tbl = '<table>
                <tr>
                <th style="text-align:left;color:red;width:250px;border-bottom:1px solid black;">Group Account / <span style="color:blue;">Gl Account </span> / <span style="color:green;">Sub Gl Account</span></th>
                <th style="text-align:left;color:blue;border-bottom:1px solid black;width:30px;"></th>
                <th style="text-align:left;color:green;border-bottom:1px solid black;width:1px;"></th>
                ';

                $tbl .= '<th style="text-align:left;border-bottom:1px solid black;width:290px;"></th>';
                $tbl .= '</tr></table>';

                $pdf->SetXY(5, 60);
                $pdf->writeHTMLCell(295, 0, 60, 35, $tbl, 0, 0, 0, true, 'C', true);
                $pdf->SetY(-500);
                $pdf->SetFont('helvetica', 'I', 8);
                PDF::Cell(560, 8, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
            });
            // Sub Gl Date End
        } else {
            # code...
        }

        //***SET Footer***
        // PDF::setFooterCallback(function($pdf) {

        //     // Position at 15 mm from bottom
        //     $pdf->SetY(-15);
        //     // Set font
        //     $pdf->SetFont('helvetica', 'I', 8);
        //     // Page number
        //     $style28 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(5, 285, 40, 285, $style28);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(11, 287, "Checked By");

        //     $style29 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(65, 285, 100, 285, $style29);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(73, 287, "Prepared By");

        //     $style31 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(125, 285, 160, 285, $style31);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(135, 287, "Verified By");

        //     $style16 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(175, 285, 209, 285, $style16);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(190, 287, "Auditor");

        // });
        //AR
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('INCOME STATEMENT ANNEXURES / NOTES Report');
        PDF::SetSubject('INCOME STATEMENT ANNEXURES / NOTES Report');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        PDF::setPageOrientation('L');

        // Disable auto page breaks
        // PDF::SetAutoPageBreak(false, 0);

        // Set margins
        PDF::SetMargins(0, 45, 0);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, 1);
        // PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        PDF::AddPage();

        PDF::SetFont('times', '', 9);
        if ($from_year != null && $to_year != null) {
            // Sub Gl Year Start
            $tbl = $this->getHtmlTable_income_statement_annexures_notes_report_sub_gl_pdf_year($sub_gl_data, $r_pdf_report_from_year, $r_pdf_report_to_year, $sub_gl_old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id);
            PDF::writeHTMLCell(309, 0, 0, 45, $tbl, 0, 0, 0, true, 'C', true);
            PDF::Output('INCOME-STATEMENT-ANNEXURES-NOTES-Report' . $r_pdf_report_from_year . ' To ' . $r_pdf_report_to_year . '.pdf', 'I');
            // Sub Gl Year End
        } elseif ($from_month != null && $to_month != null) {
            // Sub Gl Month Start
            $tbl = $this->getHtmlTable_income_statement_annexures_notes_report_sub_gl_pdf_month($sub_gl_data, $from_month, $to_month, $sub_gl_old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id);
            PDF::writeHTMLCell(309, 0, 20, 45, $tbl, 0, 0, 0, true, 'C', true);
            PDF::Output('INCOME-STATEMENT-ANNEXURES-NOTES-Report' . date('F-Y', strtotime($from_month)) . ' To ' . date('F-Y', strtotime($to_month)) . '.pdf', 'I');
            // Sub Gl Month End
        } elseif ($from_date != null && $to_date != null) {
            // Sub Gl Date Start
            $tbl = $this->getHtmlTable_income_statement_annexures_notes_report_sub_gl_pdf_date($sub_gl_data, $from_date, $to_date, $sub_gl_old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id);
            PDF::writeHTMLCell(309, 0, 44, 45, $tbl, 0, 0, 0, true, 'C', true);
            PDF::Output('INCOME-STATEMENT-ANNEXURES-NOTES-Report' . date('d-F-Y', strtotime($from_date)) . ' To ' . date('d-F-Y', strtotime($to_date)) . '.pdf', 'I');
            // Sub Gl Date End
        } else {
        }
    }

    private function getHtmlTable_income_statement_annexures_notes_report_sub_gl_pdf_year($sub_gl_data, $r_pdf_report_from_year, $r_pdf_report_to_year, $sub_gl_old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id)
    {
        function getValueForKey($key, $old_ids)
        {
            // Check if the key exists in the array
            if (array_key_exists($key, $old_ids)) {
                // Return the corresponding value
                return $old_ids[$key];
            } else {
                // Key not found
                return "Key not found";
            }
        }

        $years = range($r_pdf_report_from_year, $r_pdf_report_to_year);
        $get_group_acc_data = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->select('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
            ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
            ->where('acc_gl_accounts.report_class', 'HUISA0001')
            ->groupBy('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
            ->get();

        ob_start();
    ?>
        <table>

            <tbody>

                <?php
                $group_total = [];
                $gl_total = [];
                foreach ($years as $key => $year) {
                    $group_total[$year] = 0;
                    $gl_total[$year] = 0;
                }

                // Group Account 

                foreach ($get_group_acc_data as $item1): ?>
                    <tr>
                        <td style="color:red;text-align:left;width:220px;"><?php echo $item1->group_acc; ?></td>
                        <td></td>
                        <td></td>
                        <?php foreach ($years as $year): ?>
                            <td style="text-align:left;"></td>
                        <?php endforeach; ?>
                    </tr>

                    <?php $get_gl_acc_data = DB::table('acc_gl_accounts')
                        ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                        ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                        ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                        ->select('acc_gl_accounts.gl_acc_code')
                        ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
                        ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                        ->where('acc_gl_accounts.report_class', 'HUISA0001')
                        ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
                        ->groupBy('acc_gl_accounts.gl_acc_code')
                        ->get();
                    ?>

                    <!-- Gl  -->
                    <?php
                    foreach ($get_gl_acc_data as $item2): ?>
                        <tr>
                            <td style="color:blue;width:220px;text-align:left;"><?php echo $item2->gl_acc; ?></td>
                            <td></td>
                            <td></td>
                            <?php foreach ($years as $year): ?>
                                <td style="text-align:left;"></td>
                            <?php endforeach; ?>
                        </tr>

                        <!-- Sub Gl  -->
                        <?php

                        $get_sub_gl = DB::table('acc_sub_gl_accounts')->where(['gl_acc' => $item2->gl_acc_code])->get();
                        ?>

                        <?php
                        foreach ($get_sub_gl as $item3):

                            $cms_old_ids = getValueForKey($item3->sub_gl_acc_code, $sub_gl_old_ids);
                            $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                                ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                                ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                                ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                                ->select('acc_head_of_accounts.head_acc as main_acc_type', 'acc_head_of_acc_type.head_of_acc_type as main_account_title', 'acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                                ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                                ->first();
                            //     $get_gl_report_class = DB::table('acc_gl_accounts')
                            //    ->join('acc_report_class', 'acc_report_class.define_class_code', '=', 'acc_gl_accounts.report_class')
                            //    ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                            //    ->select('acc_report_class.define_class')
                            //    ->first();
                        ?>
                            <tr>
                                <td style="width:220px;text-align:left;">
                                    <span style="color:green;"><?php echo '(' . $item3->sub_gl_acc_code . ') '; ?> </span>
                                    <?php echo $item3->sub_gl_acc; ?>
                                </td>
                                <td></td>
                                <td style="text-align:left;">
                                </td>
                                <!-- Year  -->

                                <?php foreach ($years as $key => $year): ?>
                                    <td style="text-align:left;">
                                        <?php
                                        if ($cms_old_ids != "Key not found") {
                                            if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                                $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
            FROM transactions_drcr_ums
            WHERE detail_account_id IN ($cms_old_ids)
            AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
            AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
            AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
            AND TRUNC(transaction_date) BETWEEN
            (SELECT month_range_from
            FROM acc_financialyear_month_range 
            WHERE financial_year_code = ?)
            AND
            (SELECT month_range_to
            FROM acc_financialyear_month_range 
            WHERE financial_year_code = ?)", [$year, $year]);
                                            } else {
                                                $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
            FROM transactions_drcr_ums
            WHERE detail_account_id IN ($cms_old_ids)
            AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
            AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
            AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
            AND TRUNC(transaction_date) BETWEEN
            (SELECT month_range_from
            FROM acc_financialyear_month_range 
            WHERE financial_year_code = ?)
            AND
            (SELECT month_range_to
            FROM acc_financialyear_month_range 
            WHERE financial_year_code = ?)", [$year, $year]);
                                            }
                                            $total_amount = $total_show[0]->balance;
                                            // $total_amount=1;

                                        } else {
                                            $total_amount = 0;
                                        }
                                        echo number_format($total_amount);

                                        $group_total[$year] += $total_amount;
                                        $gl_total[$year] += $total_amount;
                                        ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                            <!-- Year  -->
                            <!-- Sub Gl  -->
                        <?php endforeach; ?>
                        <!--Gl Total -->
                        <tr>
                            <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;">Sub Total</td>
                            <td style="border-top:1px solid black;border-bottom:1px solid black;"></td>
                            <td style="border-top:1px solid black;border-bottom:1px solid black;"></td>
                            <?php foreach ($years as $key => $year): ?>
                                <td style="text-align:left;border-top:1px solid black;border-bottom:1px solid black;">
                                    <?php
                                    echo number_format($gl_total[$year]);
                                    $gl_total[$year] = 0;
                                    ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                        <!--Gl Total -->
                        <!-- Gl  -->
                    <?php endforeach; ?>

                    <!--Group Total -->
                    <tr>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;background-color:gray;color:white;"> Total</td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:gray"></td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:gray"></td>
                        <?php foreach ($years as $key => $year): ?>
                            <td style="text-align:left;border-top:1px solid black;border-bottom:1px solid black;background-color:gray;color:white;">
                                <?php
                                echo number_format($group_total[$year]);
                                $group_total[$year] = 0;
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <!--Group Total -->

                    <!-- Group  -->
                <?php endforeach; ?>
            </tbody>

        </table>
    <?php
        return ob_get_clean();
    }

    private function getHtmlTable_income_statement_annexures_notes_report_sub_gl_pdf_month($sub_gl_data, $from_month, $to_month, $sub_gl_old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id)
    {
        function getValueForKey($key, $old_ids)
        {
            // Check if the key exists in the array
            if (array_key_exists($key, $old_ids)) {
                // Return the corresponding value
                return $old_ids[$key];
            } else {
                // Key not found
                return "Key not found";
            }
        }

        $months = $this->getMonthsBetween($from_month, $to_month);
        $get_group_acc_data = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->select('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
            ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
            ->where('acc_gl_accounts.report_class', 'HUISA0001')
            ->groupBy('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
            ->get();

        ob_start();
    ?>
        <table>

            <tbody>

                <?php
                $group_total = [];
                $gl_total = [];
                foreach ($months as $month) {
                    $group_total[$month] = 0;
                    $gl_total[$month] = 0;
                }

                // Group Account 

                foreach ($get_group_acc_data as $item1): ?>
                    <tr>
                        <td style="color:red;text-align:left;width:220px;"><?php echo $item1->group_acc; ?></td>
                        <td style="width:5px;"></td>
                        <td style="width:1px;"></td>
                        <?php foreach ($months as $month): ?>
                            <td style="text-align:left;"></td>
                        <?php endforeach; ?>
                    </tr>

                    <?php $get_gl_acc_data = DB::table('acc_gl_accounts')
                        ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                        ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                        ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                        ->select('acc_gl_accounts.gl_acc_code')
                        ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
                        ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                        ->where('acc_gl_accounts.report_class', 'HUISA0001')
                        ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
                        ->groupBy('acc_gl_accounts.gl_acc_code')
                        ->get();
                    ?>

                    <!-- Gl  -->
                    <?php
                    foreach ($get_gl_acc_data as $item2): ?>
                        <tr>
                            <td style="text-align:left;width:220px;color:blue;"><?php echo $item2->gl_acc; ?></td>
                            <td></td>
                            <td></td>
                            <?php foreach ($months as $month): ?>
                                <td style="text-align:left;"></td>
                            <?php endforeach; ?>
                        </tr>

                        <!-- Sub Gl  -->
                        <?php

                        $get_sub_gl = DB::table('acc_sub_gl_accounts')->where(['gl_acc' => $item2->gl_acc_code])->get();
                        ?>

                        <?php
                        foreach ($get_sub_gl as $item3):

                            $cms_old_ids = getValueForKey($item3->sub_gl_acc_code, $sub_gl_old_ids);
                            $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                                ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                                ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                                ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                                ->select('acc_head_of_accounts.head_acc as main_acc_type', 'acc_head_of_acc_type.head_of_acc_type as main_account_title', 'acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                                ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                                ->first(); ?>
                            <tr>
                                <td style="text-align:left;width:320px;">
                                    <span style="color:green;"><?php echo '(' . $item3->sub_gl_acc_code . ')'; ?></span>
                                    <?php echo $item3->sub_gl_acc; ?>
                                </td>
                                <td></td>
                                <td></td>

                                <!-- Year  -->

                                <?php foreach ($months as $key => $month): ?>
                                    <td style="width:100px;text-align:center;">
                                        <?php
                                        if ($cms_old_ids != "Key not found") {
                                            if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                                $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                                FROM transactions_drcr_ums
                                                WHERE detail_account_id IN ($cms_old_ids)
                                                AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                                AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                                AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                                AND TRUNC(transaction_date) BETWEEN '" . $from_month . "' and '" . $to_month . "'");
                                            } else {
                                                $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                                                FROM transactions_drcr_ums
                                                WHERE detail_account_id IN ($cms_old_ids)
                                                AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                                AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                                AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                                AND TRUNC(transaction_date) BETWEEN '" . $from_month . "' and '" . $to_month . "'");
                                            }
                                            $total_amount = $total_show[0]->balance;
                                            // $total_amount=1;

                                        } else {
                                            $total_amount = 0;
                                        }
                                        echo number_format($total_amount);

                                        $group_total[$month] += $total_amount;
                                        $gl_total[$month] += $total_amount;
                                        ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                            <!-- Year  -->
                            <!-- Sub Gl  -->
                        <?php endforeach; ?>
                        <!--Gl Total -->
                        <tr>
                            <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;background-color:#00c292;"> Sub Total</td>
                            <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:#00c292;"></td>
                            <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:#00c292;"></td>
                            <?php foreach ($months as $key => $month): ?>
                                <td style="text-align:center;border-top:1px solid black;border-bottom:1px solid black;background-color:#00c292;">
                                    <?php
                                    echo number_format($gl_total[$month]);
                                    $gl_total[$month] = 0;
                                    ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                        <!--Gl Total -->
                        <!-- Gl  -->
                    <?php endforeach; ?>

                    <!--Group Total -->
                    <!-- huuuh -->
                    <tr>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;background-color:#03a9f3;color:white;"> Total</td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:#03a9f3;"></td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:#03a9f3;"></td>
                        <?php foreach ($months as $key => $month): ?>
                            <td style="text-align:center;border-top:1px solid black;border-bottom:1px solid black;background-color:#03a9f3;color:white;">
                                <?php
                                echo number_format($group_total[$month]);
                                $group_total[$month] = 0;
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <!--Group Total -->

                    <!-- Group  -->
                <?php endforeach; ?>
            </tbody>

        </table>
    <?php
        return ob_get_clean();
    }

    private function getHtmlTable_income_statement_annexures_notes_report_sub_gl_pdf_date($sub_gl_data, $from_date, $to_date, $sub_gl_old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id)
    {
        function getValueForKey($key, $old_ids)
        {
            // Check if the key exists in the array
            if (array_key_exists($key, $old_ids)) {
                // Return the corresponding value
                return $old_ids[$key];
            } else {
                // Key not found
                return "Key not found";
            }
        }

        $get_group_acc_data = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->select('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
            ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
            ->where('acc_gl_accounts.report_class', 'HUISA0001')
            ->groupBy('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
            ->get();

        ob_start();
    ?>
        <table>

            <tbody>

                <?php

                $group_total = 0;
                $gl_total = 0;

                // Group Account 

                foreach ($get_group_acc_data as $item1): ?>
                    <tr>
                        <td style="color:red;text-align:left;width:220px;"><?php echo $item1->group_acc; ?></td>
                        <td style="width:80px;"></td>
                        <td style="width:1px;"></td>
                        <td style="text-align:left;"><?php date('d-F-Y', strtotime($from_date)) . 'To' . date('d-F-Y', strtotime($to_date)) ?></td>
                    </tr>

                    <?php $get_gl_acc_data = DB::table('acc_gl_accounts')
                        ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                        ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                        ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                        ->select('acc_gl_accounts.gl_acc_code')
                        ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
                        ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                        ->where('acc_gl_accounts.report_class', 'HUISA0001')
                        ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
                        ->groupBy('acc_gl_accounts.gl_acc_code')
                        ->get();
                    ?>

                    <!-- Gl  -->
                    <?php
                    foreach ($get_gl_acc_data as $item2): ?>
                        <tr>
                            <td style="text-align:left;width:220px;color:blue;"><?php echo $item2->gl_acc; ?></td>
                            <td></td>
                            <td></td>
                            <td style="text-align:left;"></td>
                        </tr>

                        <!-- Sub Gl  -->
                        <?php

                        $get_sub_gl = DB::table('acc_sub_gl_accounts')->where(['gl_acc' => $item2->gl_acc_code])->get();
                        ?>

                        <?php
                        foreach ($get_sub_gl as $item3):

                            $cms_old_ids = getValueForKey($item3->sub_gl_acc_code, $sub_gl_old_ids);
                            $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                                ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                                ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                                ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                                ->select('acc_head_of_accounts.head_acc as main_acc_type', 'acc_head_of_acc_type.head_of_acc_type as main_account_title', 'acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                                ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                                ->first(); ?>
                            <tr>
                                <td style="text-align:left;width:320px;">
                                    <span style="color:green;"><?php echo '(' . $item3->sub_gl_acc_code . ') '; ?> </span>
                                    <?php echo $item3->sub_gl_acc; ?>
                                </td>
                                <td></td>
                                <td></td>

                                <!-- Month  -->

                                <td style="text-align:right;">
                                    <?php
                                    if ($cms_old_ids != "Key not found") {
                                        if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                            $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                            FROM transactions_drcr_ums
                                            WHERE detail_account_id IN ($cms_old_ids)
                                            AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                            AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                            AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                            AND TRUNC(transaction_date) BETWEEN '" . $from_date . "' and '" . $to_date . "'");
                                        } else {
                                            $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                                            FROM transactions_drcr_ums
                                            WHERE detail_account_id IN ($cms_old_ids)
                                            AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                            AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                            AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                            AND TRUNC(transaction_date) BETWEEN '" . $from_date . "' and '" . $to_date . "'");
                                        }
                                        $total_amount = $total_show[0]->balance;
                                        // $total_amount=1;

                                    } else {
                                        $total_amount = 0;
                                    }
                                    echo number_format($total_amount);

                                    $group_total += $total_amount;
                                    $gl_total += $total_amount;
                                    ?>
                                </td>

                            </tr>
                            <!-- Year  -->
                            <!-- Sub Gl  -->
                        <?php endforeach; ?>
                        <!--Gl Total -->
                        <tr>
                            <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;background-color:#00c292"> Sub Total</td>
                            <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:#00c292"></td>
                            <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:#00c292"></td>
                            <td style="text-align:right;border-top:1px solid black;border-bottom:1px solid black;background-color:#00c292">
                                <?php
                                echo number_format($gl_total);
                                $gl_total = 0;
                                ?>
                            </td>

                        </tr>
                        <!--Gl Total -->
                        <!-- Gl  -->
                    <?php endforeach; ?>

                    <!--Group Total -->
                    <tr>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;background-color:#03a9f3;color:white;"> Total</td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:#03a9f3;"></td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:#03a9f3;"></td>
                        <td style="text-align:right;border-top:1px solid black;border-bottom:1px solid black;background-color:#03a9f3;color:white;">
                            <?php
                            echo number_format($group_total);
                            $group_total = 0;
                            ?>
                        </td>

                    </tr>
                    <!--Group Total -->

                    <!-- Group  -->
                <?php endforeach; ?>
            </tbody>

        </table>
    <?php
        return ob_get_clean();
    }

    // Sub Gl PDF End

    private function getMonthsBetween($fromMonth, $toMonth)
    {
        $fromDate = Carbon::parse($fromMonth);
        $toDate = Carbon::parse($toMonth);

        $months = [];

        while ($fromDate->lte($toDate)) {
            $months[] = $fromDate->format('Y-m');
            $fromDate->addMonth();
        }

        return $months;
    }

    // Income Statement Summarized Notes

    public function income_statement_summarized_notes_report(Request $request)
    {
        $old_ids = [];
        $sub_gl_old_ids = [];
        $report_data_list = [];
        $r_comp_code = null;
        $vendor_profile_code = null;
        $r_vendor_profile_code = null;
        $r_project_id = null;
        $r_faculty_id = null;
        $r_institute_id = null;
        $r_department_id = null;
        $data = [];
        $sub_gl_data = [];

        // Year Filter
        $from_year = null;
        $to_year = null;
        $years = [];

        // Month Filter
        $from_month = null;
        $to_month = null;
        $months = [];

        // Date Filter
        $from_date = null;
        $to_date = null;

        $r_old_project_id = null;
        $r_old_faculty_id = null;
        $r_old_department_id = null;
        if (isset($request->submitbtn)) {

            // GET SUB GL ACC OLD IDS

            // GET FACULTIES OLD IDS
            $get_faculty_old_ids = DB::table('acc_faculties')->where('faculty_code', $request->faculty_id)->first();
            $old_faculty_ids = [];
            if ($get_faculty_old_ids) {
                for ($i = 1; $i <= 6; $i++) {
                    $column_name = "old_faculty_id" . $i;
                    if ($get_faculty_old_ids->$column_name) {
                        $old_faculty_ids[] = $get_faculty_old_ids->$column_name;
                    }
                }
            }

            // GET FACULTIES OLD IDS

            // GET Project OLD IDS
            $get_project_old_ids = DB::table('acc_operating_units')->where('project_code', $request->project_id)->first();
            $old_project_ids = [];
            if ($get_project_old_ids) {
                $old_project_ids[] = $get_project_old_ids->old_project_id;
            }

            // GET Project OLD IDS

            // GET Department OLD IDS
            $get_department_old_ids = DB::table('acc_department')->where('department_code', $request->department_id)->first();
            $department_old_ids = [];
            if ($get_department_old_ids) {
                for ($i = 1; $i <= 9; $i++) {
                    $column_name = "old_departments_id" . $i;
                    if ($get_department_old_ids->$column_name) {
                        $department_old_ids[] = $get_department_old_ids->$column_name;
                    }
                }
            }

            $placeholders = implode(',', $department_old_ids);

            // GET Department OLD IDS

            $r_old_project_id = $old_project_ids;
            $r_old_faculty_id = $old_faculty_ids;
            $r_old_department_id = $department_old_ids;

            if (isset($request->from_date) && isset($request->to_date)) {
                $from_year = null;
                $to_year = null;
                $from_month = null;
                $to_month = null;
                $from_date = date('Y-m-d', strtotime($request->from_date));
                $to_date = date('Y-m-d', strtotime($request->to_date));
            } else {
                $from_date = null;
                $to_date = null;
            }

            // if (isset($request->to_date)) {
            //     $to_date=date('Y-m-d',strtotime($request->to_date));
            // }else {
            //     $to_date = null;
            // }

            if (isset($request->from_month) && isset($request->to_month)) {
                $from_year = null;
                $to_year = null;
                $from_date = null;
                $to_date = null;
                $from_month = date('Y-m', strtotime($request->from_month)) . '-01';
                $to_month = date('Y-m', strtotime($request->to_month)) . '-01';
                $months = $this->getMonthsBetween($request->from_month, $request->to_month);
            } else {
                $from_month = null;
                $to_month = null;
            }

            // if (isset($request->to_month)) {
            //     $to_month=$request->to_month;
            // }else {
            //     $to_month = null;
            // }

            if (isset($request->from_year) && isset($request->to_year)) {
                $from_month = null;
                $to_month = null;
                $from_date = null;
                $to_date = null;
                $from_year = $request->from_year;
                $to_year = $request->to_year;
            } else {
                $from_year = null;
                $to_year = null;
            }

            $r_comp_code = $request->comp_code;
            $r_vendor_profile_code = $request->vendor_profile_code;
            $r_project_id = $request->project_id;
            $r_faculty_id = $request->faculty_id;
            $r_institute_id = $request->institute_id;
            $r_department_id = $request->department_id;

            // For Month 

            // $month_from = $from_month;
            // $month_to = $to_month;
            // list($from_year, $from_month) = explode("-", $month_from);
            // list($to_year, $to_month) = explode("-", $month_to);
            // $months = [];
            // for ($year = $from_year; $year <= $to_year; $year++) {
            //     $start = ($year == $from_year) ? $from_month : 1;
            //     $end = ($year == $to_year) ? $to_month : 12;
            //     for ($month = $start; $month <= $end; $month++) {
            //         $months[] = sprintf('%s-%02d', date('M', mktime(0, 0, 0, $month, 1)), $year);
            //     }
            // }

            // For Month 
            // dd('a');

            // START

            $years = range($from_year, $to_year);

            $get_annexure_gl_accounts = DB::table('acc_gl_accounts')
                ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                ->select(
                    'acc_group_accounts.group_acc',
                    'acc_gl_accounts.gl_acc_code',
                    'acc_gl_accounts.gl_acc',
                    'acc_sub_gl_accounts.sub_gl_acc_code',
                    DB::raw('JSON_ARRAY(' . implode(',', array_map(function ($i) {
                        return 'acc_sub_gl_accounts.old_gl_id' . $i;
                    }, range(1, 17))) . ') as old_gl_ids')
                )
                ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                ->where('acc_gl_accounts.report_class', 'HUISA0001')
                ->where('acc_gl_accounts.status', 'Active')
                ->get();

            $unique_glacccode_old_ids = [];
            $unique_sub_glacccode_old_ids = [];

            foreach ($get_annexure_gl_accounts as $key => $value) {
                $arr_data = str_replace(['[', ']'], '', $value->old_gl_ids);
                if ($arr_data != "") {
                    $unique_glacccode_old_ids[$value->gl_acc_code][] = $arr_data;
                }
            }

            $old_ids = [];

            foreach ($unique_glacccode_old_ids as $key => $value) {
                $old_ids[$key] = implode(',', $value);
            }

            // Sub Gl 

            foreach ($get_annexure_gl_accounts as $key => $value) {
                $arr_data = str_replace(['[', ']'], '', $value->old_gl_ids);
                if ($arr_data != "") {
                    $unique_sub_glacccode_old_ids[$value->sub_gl_acc_code][] = $arr_data;
                }
            }

            $sub_gl_old_ids = [];

            foreach ($unique_sub_glacccode_old_ids as $key => $value) {
                $sub_gl_old_ids[$key] = implode(',', $value);
            }

            $pageSize = 5;
            $totalRecords = DB::table('acc_gl_accounts')
                ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                ->select('acc_gl_accounts.gl_acc_code')
                ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                ->where('acc_gl_accounts.report_class', 'HUISA0001')
                ->groupBy('acc_gl_accounts.gl_acc_code')
                ->get()
                ->count();

            $pages = ceil($totalRecords / $pageSize);
            $data = [];
            $sub_gl_data = [];
            // for ($page = 1; $page <= $pages; $page++) { // For Loop Start
            // $offset = ($page - 1) * $pageSize;
            // Output the result
            $get_annexure_gl_accounts_dataget = DB::table('acc_gl_accounts')
                ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                ->select('acc_gl_accounts.gl_acc_code')
                ->addSelect(DB::raw('MAX(acc_group_accounts.group_acc) as group_acc'))
                ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
                ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                ->where('acc_gl_accounts.report_class', 'HUISA0001')
                ->groupBy('acc_gl_accounts.gl_acc_code')
                // ->skip($offset)
                // ->take($pageSize)
                ->get();
            // dd($get_annexure_gl_accounts_dataget);
            // $data=[];
            foreach ($get_annexure_gl_accounts_dataget as $key => $value) {
                // Gl data
                $data[] = [
                    'group_acc'    => $value->group_acc,
                    'gl_acc_code'  => $value->gl_acc_code,
                    'gl_acc'       => $value->gl_acc,
                    // 'cms_old_ids'  => $cms_old_ids,
                ];
            }

            // Sub Gl data
            foreach ($get_annexure_gl_accounts_dataget as $key => $value) {
                $get_sub_gl = DB::table('acc_sub_gl_accounts')->where(['gl_acc' => $value->gl_acc_code,])->get();
                foreach ($get_sub_gl as $subgldata) {
                    $sub_gl_data[] = [
                        'group_acc'    => $value->group_acc,
                        'gl_acc_code'  => $value->gl_acc_code,
                        'gl_acc'       => $value->gl_acc,
                        'sub_gl_acc_code'       => $subgldata->sub_gl_acc_code,
                        'sub_gl_acc'       => $subgldata->sub_gl_acc
                        // 'cms_old_ids'  => $cms_old_ids,
                    ];
                }
            }
        }
        return view('accounts.finance.financial_reporting.income_statement_summarized_notes_report', compact(
            'report_data_list',
            'r_comp_code',
            'r_vendor_profile_code',
            'r_project_id',
            'r_faculty_id',
            'r_institute_id',
            'r_department_id',
            'from_date',
            'to_date',
            'from_month',
            'to_month',
            'from_year',
            'to_year',
            'data',
            'sub_gl_data',
            'old_ids',
            'sub_gl_old_ids',
            'years',
            'months',
            'r_old_project_id',
            'r_old_faculty_id',
            'r_old_department_id'
        ));
    }

    //   ***GL PDF Start***

    public function income_statement_summarized_notes_report_pdf(Request $request)
    {
        $r_pdf_report_from_year = $request->pdf_report_from_year;
        $r_pdf_report_to_year = $request->pdf_report_to_year;
        $r_pdf_report_from_month = $request->pdf_report_from_month;
        $r_pdf_report_to_month = $request->pdf_report_to_month;
        $r_pdf_report_from_date = $request->pdf_report_from_date;
        $r_pdf_report_to_date = $request->pdf_report_to_date;
        $r_project_id = $request->pdf_report_project_id;
        $r_faculty_id = $request->pdf_report_faculty_id;
        $r_institute_id = $request->pdf_report_institute_id;
        $r_department_id = $request->pdf_report_department_id;

        if (isset($request->pdf_report_from_date) && isset($request->pdf_report_to_date)) {
            $from_year = null;
            $to_year = null;
            $from_month = null;
            $to_month = null;
            $from_date = date('Y-m-d', strtotime($request->pdf_report_from_date));
            $to_date = date('Y-m-d', strtotime($request->pdf_report_to_date));
        } else {
            $from_date = null;
            $to_date = null;
        }

        if (isset($request->pdf_report_from_month) && isset($request->pdf_report_to_month)) {
            $from_year = null;
            $to_year = null;
            $from_date = null;
            $to_date = null;
            $from_month = date('Y-m', strtotime($request->pdf_report_from_month)) . '-01';
            $to_month = date('Y-m', strtotime($request->pdf_report_to_month)) . '-01';
            $months = $this->getMonthsBetween($request->pdf_report_from_month, $request->pdf_report_to_month);
        } else {
            $from_month = null;
            $to_month = null;
        }

        if (isset($request->pdf_report_from_year) && isset($request->pdf_report_to_year)) {
            $from_month = null;
            $to_month = null;
            $from_date = null;
            $to_date = null;
            $from_year = $request->pdf_report_from_year;
            $to_year = $request->pdf_report_to_year;
        } else {
            $from_year = null;
            $to_year = null;
        }

        $get_project_old_ids = DB::table('acc_operating_units')->where('project_code', $request->pdf_report_project_id)->first();

        // (select project from projects where project_id = a.project_id) project,
        // and (FACULTY_id=:p700_FACULTY_id or nvl(:p700_FACULTY_id,0)=0)

        $get_annexure_gl_accounts = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->select(
                'acc_group_accounts.group_acc',
                'acc_gl_accounts.gl_acc_code',
                'acc_gl_accounts.gl_acc',
                'acc_sub_gl_accounts.sub_gl_acc_code',
                DB::raw('JSON_ARRAY(' . implode(',', array_map(function ($i) {
                    return 'acc_sub_gl_accounts.old_gl_id' . $i;
                }, range(1, 17))) . ') as old_gl_ids')
            )
            ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
            ->where('acc_gl_accounts.report_class', 'HUISA0001')
            ->where('acc_gl_accounts.status', 'Active')
            ->get();

        $unique_glacccode_old_ids = [];
        $unique_sub_glacccode_old_ids = [];

        foreach ($get_annexure_gl_accounts as $key => $value) {
            $arr_data = str_replace(['[', ']'], '', $value->old_gl_ids);
            if ($arr_data != "") {
                $unique_glacccode_old_ids[$value->gl_acc_code][] = $arr_data;
            }
        }

        $old_ids = [];

        foreach ($unique_glacccode_old_ids as $key => $value) {
            $old_ids[$key] = implode(',', $value);
        }

        // Sub Gl

        foreach ($get_annexure_gl_accounts as $key => $value) {
            $arr_data = str_replace(['[', ']'], '', $value->old_gl_ids);
            if ($arr_data != "") {
                $unique_sub_glacccode_old_ids[$value->sub_gl_acc_code][] = $arr_data;
            }
        }

        $sub_gl_old_ids = [];

        foreach ($unique_sub_glacccode_old_ids as $key => $value) {
            $sub_gl_old_ids[$key] = implode(',', $value);
        }

        $pageSize = 5;
        $totalRecords = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
            ->where('acc_gl_accounts.report_class', 'HUISA0001')
            ->groupBy('acc_gl_accounts.gl_acc_code')
            ->count();

        $pages = ceil($totalRecords / $pageSize);
        $data = [];
        $sub_gl_data = [];

        //***SET HEADER***
        $userprofile = session()->get('userinfo');
        $login_username = $userprofile->emp_name;
        $data = [];

        if (isset($get_project_old_ids)) {
            $project_name_title = $get_project_old_ids->project_name;
        } else {
            $project_name_title = "HAMDARD UNIVERSITY";
        }

        // Sub Gl Year Start
        if ($from_year != null && $to_year != null) {

            $years = range($r_pdf_report_from_year, $r_pdf_report_to_year);
            PDF::setHeaderCallback(function ($pdf) use ($r_pdf_report_from_year, $r_pdf_report_to_year, $years, $login_username, $project_name_title) {
                PDF::SetFont('times', '', 9);
                PDF::Text(170, 17, "From the Desk of");
                PDF::SetFont('times', 'B', 9);
                PDF::Text(170, 20, $login_username);

                // Set font
                $userutl = public_path("/assets/images/payslip-logo.jpg");
                PDF::Image($userutl, 70, 0, 25, 25, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
                PDF::SetXY(0, 0);

                PDF::SetFont('times', '', 18);
                PDF::Text(93, 6, $project_name_title);

                PDF::SetFont('times', '', 10);
                PDF::Text(78, 22, "INCOME STATEMENT SUMMARIZED / NOTES");
                PDF::line(78, 26, 153, 26);

                PDF::SetFont('times', 'B', 10);
                PDF::Text(98, 28, "Period From " . $r_pdf_report_from_year . " To " . $r_pdf_report_to_year . "");
                PDF::SetFont('times', '', 9);
                PDF::Text(170, 6, " " . date('D d M Y') . "");

                PDF::SetFont('times', '', 9);
                PDF::Text(170, 10, "(" . date('h:m a') . ")");
                PDF::SetFont('times', '', 10);
                $tbl = '<table>
                <tr>
                <th style="width:300px;"></th>';

                foreach ($years as $year) {
                    $tbl .= '<th style="text-align:center;border-bottom:1px solid black;width:120px;">' . $year . '</th>';
                }

                $tbl .= '</tr></table>';

                $pdf->SetXY(5, 60);
                $pdf->writeHTMLCell(295, 0, 20, 35, $tbl, 0, 0, 0, true, 'C', true);
                $pdf->SetY(-500);
                $pdf->SetFont('helvetica', 'I', 8);
                PDF::Cell(560, 8, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
            });
            // Sub Gl Year End
        } elseif ($from_month != null && $to_month != null) {
            // Sub Gl Month Start
            PDF::setHeaderCallback(function ($pdf) use ($r_pdf_report_from_month, $r_pdf_report_to_month, $months, $login_username, $project_name_title) {

                PDF::SetFont('times', '', 9);
                PDF::Text(170, 17, "From The Desk Of");
                PDF::SetFont('times', 'B', 9);
                PDF::Text(170, 20, $login_username);

                // Set font
                $userutl = public_path("/assets/images/payslip-logo.jpg");
                PDF::Image($userutl, 70, 0, 25, 25, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
                PDF::SetXY(0, 0);

                PDF::SetFont('times', '', 18);
                PDF::Text(93, 6, $project_name_title);

                PDF::SetFont('times', '', 12);
                PDF::Text(78, 22, "INCOME STATEMENT SUMMARIZED / NOTES");
                PDF::line(78, 27, 168, 27);

                PDF::SetFont('times', 'B', 10);
                PDF::Text(87, 28, "Period From " . date('F-Y', strtotime($r_pdf_report_from_month)) . " To " . date('F-Y', strtotime($r_pdf_report_to_month)) . "");
                PDF::SetFont('times', '', 9);
                PDF::Text(170, 6, " " . date('D d M Y') . "");

                PDF::SetFont('times', '', 9);
                PDF::Text(170, 10, "(" . date('h:m a') . ")");
                PDF::SetFont('times', '', 10);
                $tbl = '<table>
                <tr>
                <th style="width:300px;"></th>';

                foreach ($months as $month) {
                    $tbl .= '<th style="text-align:center;border-bottom:1px solid black;width:120px;">' . date('F-Y', strtotime($month)) . '</th>';
                }

                $tbl .= '</tr></table>';

                $pdf->SetXY(5, 60);
                $pdf->writeHTMLCell(295, 0, 20, 35, $tbl, 0, 0, 0, true, 'C', true);
                $pdf->SetY(-500);
                $pdf->SetFont('helvetica', 'I', 8);
                PDF::Cell(560, 8, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
            });
            // Sub Gl Month End
        } elseif ($from_date != null && $to_date != null) {
            // Sub Gl Date Start
            PDF::setHeaderCallback(function ($pdf) use ($from_date, $to_date, $login_username, $project_name_title) {

                PDF::SetFont('times', '', 9);
                PDF::Text(170, 17, "From The Desk Of");
                PDF::SetFont('times', 'B', 9);
                PDF::Text(170, 20, $login_username);

                // Set font
                $userutl = public_path("/assets/images/payslip-logo.jpg");
                PDF::Image($userutl, 52, 0, 25, 25, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
                PDF::SetXY(0, 0);

                PDF::SetFont('times', '', 18);
                PDF::Text(76, 6, $project_name_title);

                PDF::SetFont('times', '', 12);
                PDF::Text(60, 22, "INCOME STATEMENT SUMMARIZED / NOTES");
                PDF::line(60, 27, 150, 27);

                PDF::SetFont('times', 'B', 10);
                PDF::Text(64, 28, "Period From " . date('d-F-Y', strtotime($from_date)) . " To " . date('d-F-Y', strtotime($to_date)) . "");
                PDF::SetFont('times', '', 9);
                PDF::Text(176, 6, " " . date('D d M Y') . "");

                PDF::SetFont('times', '', 9);
                PDF::Text(170, 10, "(" . date('h:m a') . ")");
                PDF::SetFont('times', '', 10);
                $tbl = '<table>
                <tr>
                
                <th style="width:300px;"></th>';
                $tbl .= '<th style="text-align:center;width:160px;"></th>';
                $tbl .= '</tr></table>';

                $pdf->SetXY(5, 60);
                $pdf->writeHTMLCell(295, 0, 20, 35, $tbl, 0, 0, 0, true, 'C', true);
                $pdf->SetY(-500);
                $pdf->SetFont('helvetica', 'I', 8);
                PDF::Cell(560, 8, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
            });
            // Sub Gl Date End
        } else {
            # code...
        }

        //***SET Footer***
        // PDF::setFooterCallback(function($pdf) {

        //     // Position at 15 mm from bottom
        //     $pdf->SetY(-15);
        //     // Set font
        //     $pdf->SetFont('helvetica', 'I', 8);
        //     // Page number
        //     $style28 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(5, 285, 40, 285, $style28);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(11, 287, "Checked By");

        //     $style29 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(65, 285, 100, 285, $style29);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(73, 287, "Prepared By");

        //     $style31 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(125, 285, 160, 285, $style31);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(135, 287, "Verified By");

        //     $style16 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(175, 285, 209, 285, $style16);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(190, 287, "Auditor");

        // });
        //AR
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('INCOME STATEMENT SUMMARIZED / NOTES Report');
        PDF::SetSubject('INCOME STATEMENT SUMMARIZED / NOTES Report');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        PDF::setPageOrientation('P');

        // Disable auto page breaks
        // PDF::SetAutoPageBreak(false, 0);

        // Set margins
        PDF::SetMargins(0, 45, 0);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, 1);
        // PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        PDF::AddPage();

        PDF::SetFont('times', '', 9);
        if ($from_year != null && $to_year != null) {
            // Sub Gl Year Start
            $tbl = $this->getHtmlTable_income_statement_summarized_notes_report_pdf_year($sub_gl_data, $r_pdf_report_from_year, $r_pdf_report_to_year, $old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id);
            PDF::writeHTMLCell(309, 0, 20, 45, $tbl, 0, 0, 0, true, 'C', true);
            PDF::Output('INCOME-STATEMENT-SUMMARIZED-NOTES-Report' . $r_pdf_report_from_year . 'To' . $r_pdf_report_to_year . '.pdf', 'I');
            // Sub Gl Year End
        } elseif ($from_month != null && $to_month != null) {
            // Sub Gl Month Start
            $tbl = $this->getHtmlTable_income_statement_summarized_notes_report_pdf_month($sub_gl_data, $from_month, $to_month, $old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id);
            PDF::writeHTMLCell(309, 0, 20, 45, $tbl, 0, 0, 0, true, 'C', true);
            PDF::Output('INCOME-STATEMENT-SUMMARIZED-NOTES-Report' . date('F-Y', strtotime($from_month)) . 'To' . date('F-Y', strtotime($to_month)) . '.pdf', 'I');
            // Sub Gl Month End
        } elseif ($from_date != null && $to_date != null) {
            // Sub Gl Date Start
            $tbl = $this->getHtmlTable_income_statement_summarized_notes_report_pdf_date($sub_gl_data, $from_date, $to_date, $old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id);
            PDF::writeHTMLCell(309, 0, 39, 45, $tbl, 0, 0, 0, true, 'C', true);
            PDF::Output('INCOME-STATEMENT-SUMMARIZED-NOTES-Report' . date('d-F-Y', strtotime($from_date)) . 'To' . date('d-F-Y', strtotime($to_date)) . '.pdf', 'I');

            // Sub Gl Date End

        } else {
        }
    }

    private function getHtmlTable_income_statement_summarized_notes_report_pdf_year($sub_gl_data, $r_pdf_report_from_year, $r_pdf_report_to_year, $old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id)
    {
        $years = range($r_pdf_report_from_year, $r_pdf_report_to_year);
        $data_check = [];
        $get_head_acc_data = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            // ->join('acc_group_accounts', 'acc_head_of_accounts.head_acc_code', '=', 'acc_group_accounts.assign_head_acc')
            ->select('acc_group_accounts.assign_head_acc')
            ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
            ->where('acc_gl_accounts.report_class', 'HUISA0001')
            ->where('acc_gl_accounts.status', 'Active')
            ->groupBy('acc_group_accounts.assign_head_acc')
            ->orderby('acc_group_accounts.assign_head_acc', 'asc')
            ->get();

        //head Acc
        $previousTotal = [];
        foreach ($years as $year) {
            $previousTotal[$year] = 0;
        }
        ob_start(); ?>

        <table>

            <tbody>
                <?php foreach ($get_head_acc_data as $key => $headacc) :
                    $grand_group_total = [];
                    $group_total = [];
                    foreach ($years as $year) {
                        $difference[$year] = 0;
                        // $group_total[$year]=0;
                        $grand_group_total[$year] = 0;
                    }

                    // if ($key==1) {
                    //     dd($group_total);
                    //     # code...
                    // }

                    $get_head_title = DB::table('acc_head_of_accounts')->where('head_acc_code', $headacc->assign_head_acc)->first();
                ?>
                    <tr>
                        <td style="color:red;text-align:left;width:300px;height:18px;text-decoration:underline;font-size:18px;"><?php echo $get_head_title->head_acc; ?></td>
                        <?php foreach ($years as $year): ?>
                            <td style="text-align:left;width:120px;"></td>
                        <?php endforeach; ?>
                    </tr>
                    <?php

                    $get_group_acc_data = DB::table('acc_gl_accounts')
                        ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                        ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                        ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                        ->select('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
                        ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                        ->where('acc_gl_accounts.report_class', 'HUISA0001')
                        ->where('acc_gl_accounts.status', 'Active')
                        ->where('acc_group_accounts.assign_head_acc', $headacc->assign_head_acc)
                        ->groupBy('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
                        ->get();
                    ?>

                    <?php
                    // $group_total=[];
                    // $gl_total=[];
                    // foreach ($years as $key => $year) {
                    //     $group_total[$year]=0;
                    //     $gl_total[$year]=0;
                    // }

                    // Group Account 

                    foreach ($get_group_acc_data as $item1):
                        foreach ($years as $year) {
                            $group_total[$year] = 0;
                        }
                    ?>
                        <?php $get_gl_acc_data = DB::table('acc_gl_accounts')
                            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                            ->select('acc_gl_accounts.gl_acc_code')
                            ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
                            ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                            ->where('acc_gl_accounts.report_class', 'HUISA0001')
                            ->where('acc_gl_accounts.status', 'Active')
                            ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
                            ->groupBy('acc_gl_accounts.gl_acc_code')
                            ->get();
                        ?>

                        <!-- Gl  -->
                        <?php
                        foreach ($get_gl_acc_data as $item2):
                            // $cms_old_ids = getValueForKey($item2->gl_acc_code, $old_ids);
                            $get_cms_old_ids = \App\Models\User::get_cms_old_ids_by_gl($item2->gl_acc_code);
                            if (!empty($get_cms_old_ids)) {
                                $cms_old_ids = implode(',', $get_cms_old_ids);
                            } else {
                                $cms_old_ids = "";
                            }

                            $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                                ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                                ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                                ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                                ->select('acc_head_of_accounts.head_acc as main_acc_type', 'acc_head_of_acc_type.head_of_acc_type as main_account_title', 'acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                                ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                                ->first();
                        ?>
                            <?php foreach ($years as $key => $year): ?>

                                <?php
                                if (!empty($cms_old_ids)) {
                                    if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                        $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
        FROM transactions_drcr_ums
        WHERE detail_account_id IN ($cms_old_ids)
        AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
        AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
        AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
        AND TRUNC(transaction_date) BETWEEN
        (SELECT month_range_from
        FROM acc_financialyear_month_range 
        WHERE financial_year_code = ?)
        AND
        (SELECT month_range_to
        FROM acc_financialyear_month_range 
        WHERE financial_year_code = ?)", [$year, $year]);
                                    } else {
                                        $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
        FROM transactions_drcr_ums
        WHERE detail_account_id IN ($cms_old_ids)
        AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
        AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
        AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
        AND TRUNC(transaction_date) BETWEEN
        (SELECT month_range_from
        FROM acc_financialyear_month_range 
        WHERE financial_year_code = ?)
        AND
        (SELECT month_range_to
        FROM acc_financialyear_month_range 
        WHERE financial_year_code = ?)", [$year, $year]);
                                    }
                                    $total_amount = $total_show[0]->balance;
                                    // $total_amount=1;

                                } else {
                                    $total_amount = 0;
                                }
                                //   echo number_format($total_amount);

                                $group_total[$year] += $total_amount;

                                $data_check[] = $total_amount;
                                //   dd($group_total,$item1->group_acc,$cms_old_ids,$data_check);
                                ?>

                            <?php endforeach; ?>

                        <?php endforeach; ?>
                        <!--Gl Total -->

                        <!--Group Total -->
                        <tr>
                            <td style="text-align:left;height:14px;border-bottom:1px solid black;"><?php echo $item1->group_acc; ?></td>
                            <?php foreach ($years as $key => $year): ?>
                                <td style="border-bottom:1px solid black;">
                                    <?php
                                    $grand_group_total[$year] += $group_total[$year];
                                    echo number_format($group_total[$year]);
                                    // $group_total[$year]=0;

                                    ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                        <!--Group Total -->

                        <!-- Group  -->
                    <?php endforeach; ?>

                    <!--Head Total -->
                    <tr>
                        <td style="font-weight:bold;border-top:1px solid black;height:14px;text-align:right;background-color:gray;color:white;">Total</td>
                        <?php foreach ($years as $key => $year): ?>
                            <td style="font-weight:bold;border-top:1px solid black;background-color:gray;color:white;">
                                <?php
                                $currentTotal = $grand_group_total[$year]; // Store the current total in a variable
                                $difference[$year] = $previousTotal[$year] - $currentTotal; // Calculate the difference
                                $previousTotal[$year] = $currentTotal;
                                echo number_format($grand_group_total[$year]);
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <!--Head Total -->

                <?php endforeach; //head Acc 
                ?>

                <!--Total -->
                <tr>
                    <td style="font-weight:bold;border-top:1px solid black;height:14px;font-size:9px;text-align:left;">Excess of Expenditure Over Income Before Allocation To Specific Reserve</td>
                    <?php foreach ($years as $key => $year): ?>
                        <td style="font-weight:bold;border-top:1px solid black">
                            <?php
                            echo number_format($difference[$year]);
                            ?>
                        </td>
                    <?php endforeach; ?>
                </tr>
                <!--Total -->
            </tbody>
        </table>
    <?php
        return ob_get_clean();
    }

    private function getHtmlTable_income_statement_summarized_notes_report_pdf_month($sub_gl_data, $from_month, $to_month, $old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id)
    {
        function getValueForKey($key, $old_ids)
        {
            // Check if the key exists in the array
            if (array_key_exists($key, $old_ids)) {
                // Return the corresponding value
                return $old_ids[$key];
            } else {
                // Key not found
                return "Key not found";
            }
        }

        $months = $this->getMonthsBetween($from_month, $to_month);
        $get_head_acc_data = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            // ->join('acc_group_accounts', 'acc_head_of_accounts.head_acc_code', '=', 'acc_group_accounts.assign_head_acc')
            ->select('acc_group_accounts.assign_head_acc')
            ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
            ->where('acc_gl_accounts.report_class', 'HUISA0001')
            ->where('acc_gl_accounts.status', 'Active')
            ->groupBy('acc_group_accounts.assign_head_acc')
            ->orderby('acc_group_accounts.assign_head_acc', 'asc')
            ->get();

        //head Acc
        $previousTotal = [];
        foreach ($months as $key => $month) {
            $previousTotal[$month] = 0;
        }
        ob_start(); ?>

        <table>

            <tbody>
                <?php foreach ($get_head_acc_data as $key => $headacc) :
                    $grand_group_total = [];
                    $group_total = [];
                    foreach ($months as $key => $month) {
                        $difference[$month] = 0;
                        // $group_total[$month]=0;
                        $grand_group_total[$month] = 0;
                    }
                    $get_head_title = DB::table('acc_head_of_accounts')->where('head_acc_code', $headacc->assign_head_acc)->first();

                ?>
                    <tr>
                        <td style="color:red;text-align:left;width:300px;height:18px;text-decoration:underline;font-size:18px;"><?php echo $get_head_title->head_acc; ?></td>
                        <?php foreach ($months as $month): ?>
                            <td style="text-align:left;width:120px;"></td>
                        <?php endforeach; ?>
                    </tr>
                    <?php
                    $get_group_acc_data = DB::table('acc_gl_accounts')
                        ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                        ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                        ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                        ->select('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
                        ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                        ->where('acc_gl_accounts.report_class', 'HUISA0001')
                        ->where('acc_gl_accounts.status', 'Active')
                        ->where('acc_group_accounts.assign_head_acc', $headacc->assign_head_acc)
                        ->groupBy('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
                        ->get();
                    ?>

                    <?php
                    $gl_total = [];
                    foreach ($months as $key => $month) {
                        $gl_total[$month] = 0;
                    }

                    // Group Account 

                    foreach ($get_group_acc_data as $item1):
                        foreach ($months as $key => $month) {
                            $group_total[$month] = 0;
                        }
                    ?>

                        <?php $get_gl_acc_data = DB::table('acc_gl_accounts')
                            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                            ->select('acc_gl_accounts.gl_acc_code')
                            ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
                            ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                            ->where('acc_gl_accounts.report_class', 'HUISA0001')
                            ->where('acc_gl_accounts.status', 'Active')
                            ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
                            ->groupBy('acc_gl_accounts.gl_acc_code')
                            ->get();
                        ?>

                        <!-- Gl  -->
                        <?php
                        foreach ($get_gl_acc_data as $item2):
                            // $cms_old_ids = getValueForKey($item2->gl_acc_code, $old_ids);
                            $get_cms_old_ids = \App\Models\User::get_cms_old_ids_by_gl($item2->gl_acc_code);
                            if (!empty($get_cms_old_ids)) {
                                $cms_old_ids = implode(',', $get_cms_old_ids);
                            } else {
                                $cms_old_ids = "";
                            }
                            $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                                ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                                ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                                ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                                ->select('acc_head_of_accounts.head_acc as main_acc_type', 'acc_head_of_acc_type.head_of_acc_type as main_account_title', 'acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                                ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                                ->first();
                        ?>

                            <?php foreach ($months as $key => $month): ?>

                                <?php
                                if (!empty($cms_old_ids)) {
                                    if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                        $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
        FROM transactions_drcr_ums
        WHERE detail_account_id IN ($cms_old_ids)
        AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
        AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
        AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
        AND TRUNC(transaction_date) BETWEEN '" . $from_month . "' and '" . $to_month . "'");
                                    } else {
                                        $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
        FROM transactions_drcr_ums
        WHERE detail_account_id IN ($cms_old_ids)
        AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
        AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
        AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
        AND TRUNC(transaction_date) BETWEEN '" . $from_month . "' and '" . $to_month . "'");
                                    }
                                    $total_amount = $total_show[0]->balance;
                                    // $total_amount=1;

                                } else {
                                    $total_amount = 0;
                                }
                                //   echo number_format($total_amount);

                                $group_total[$month] += $total_amount;
                                $gl_total[$month] += $total_amount;
                                ?>

                            <?php endforeach; ?>

                        <?php endforeach; ?>
                        <!--Gl Total -->

                        <!--Group Total -->
                        <tr>
                            <td style="text-align:left;height:14px;border-bottom:1px solid black;"><?php echo $item1->group_acc; ?></td>
                            <?php foreach ($months as $key => $month): ?>
                                <td style="border-bottom:1px solid black;">
                                    <?php
                                    $grand_group_total[$month] += $group_total[$month];
                                    echo number_format($group_total[$month]);
                                    // $group_total[$month]=0;
                                    ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                        <!--Group Total -->

                        <!-- Group  -->
                    <?php endforeach; ?>

                    <!--Head Total -->
                    <tr>
                        <td style="font-weight:bold;border-top:1px solid black;height:14px;text-align:right;background-color:gray;color:white;">Total</td>
                        <?php foreach ($months as $key => $month): ?>
                            <td style="font-weight:bold;border-top:1px solid black;background-color:gray;color:white;">
                                <?php
                                $currentTotal = $grand_group_total[$month]; // Store the current total in a variable
                                $difference[$month] = $previousTotal[$month] - $currentTotal; // Calculate the difference
                                $previousTotal[$month] = $currentTotal;
                                echo number_format($grand_group_total[$month]);
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <!--Head Total -->

                <?php endforeach; //head Acc
                ?>

                <!--Total -->
                <tr>
                    <td style="font-weight:bold;border-top:1px solid black;height:14px;font-size:9px;text-align:left;">Excess of Expenditure Over Income Before Allocation To Specific Reserve</td>
                    <?php foreach ($months as $key => $month): ?>
                        <td style="font-weight:bold;border-top:1px solid black">
                            <?php
                            echo number_format($difference[$month]);
                            ?>
                        </td>
                    <?php endforeach; ?>
                </tr>
                <!--Total -->
            </tbody>
        </table>
    <?php
        return ob_get_clean();
    }

    private function getHtmlTable_income_statement_summarized_notes_report_pdf_date($sub_gl_data, $from_date, $to_date, $old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id)
    {
        function getValueForKey($key, $old_ids)
        {
            // Check if the key exists in the array
            if (array_key_exists($key, $old_ids)) {
                // Return the corresponding value
                return $old_ids[$key];
            } else {
                // Key not found
                return "Key not found";
            }
        }

        $get_head_acc_data = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            // ->join('acc_group_accounts', 'acc_head_of_accounts.head_acc_code', '=', 'acc_group_accounts.assign_head_acc')
            ->select('acc_group_accounts.assign_head_acc')
            ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
            ->where('acc_gl_accounts.report_class', 'HUISA0001')
            ->where('acc_gl_accounts.status', 'Active')
            ->groupBy('acc_group_accounts.assign_head_acc')
            ->orderby('acc_group_accounts.assign_head_acc', 'asc')
            ->get();

        //head Acc
        $previousTotal = [];
        $previousTotal = 0;
        ob_start(); ?>

        <table>

            <tbody>
                <?php foreach ($get_head_acc_data as $key => $headacc) :
                    $grand_group_total = [];
                    $group_total = [];
                    $difference = 0;

                    $grand_group_total = 0;
                    $get_head_title = DB::table('acc_head_of_accounts')->where('head_acc_code', $headacc->assign_head_acc)->first();
                ?>
                    <tr>
                        <td style="color:red;text-align:left;width:300px;height:18px;text-decoration:underline;font-size:16px;"><?php echo $get_head_title->head_acc; ?></td>
                        <td style="text-align:left;width:160px;"></td>
                    </tr>
                    <?php
                    $get_group_acc_data = DB::table('acc_gl_accounts')
                        ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                        ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                        ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                        ->select('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
                        ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                        ->where('acc_gl_accounts.report_class', 'HUISA0001')
                        ->where('acc_gl_accounts.status', 'Active')
                        ->where('acc_group_accounts.assign_head_acc', $headacc->assign_head_acc)
                        ->groupBy('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
                        ->get();
                    ?>

                    <?php

                    $gl_total = 0;

                    // Group Account 

                    foreach ($get_group_acc_data as $item1):
                        $group_total = 0;
                    ?>
                        <?php $get_gl_acc_data = DB::table('acc_gl_accounts')
                            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                            ->select('acc_gl_accounts.gl_acc_code')
                            ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
                            ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                            ->where('acc_gl_accounts.report_class', 'HUISA0001')
                            ->where('acc_gl_accounts.status', 'Active')
                            ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
                            ->groupBy('acc_gl_accounts.gl_acc_code')
                            ->get();
                        ?>

                        <!-- Gl  -->
                        <?php
                        foreach ($get_gl_acc_data as $item2):
                            // $cms_old_ids = getValueForKey($item2->gl_acc_code, $old_ids);
                            $get_cms_old_ids = \App\Models\User::get_cms_old_ids_by_gl($item2->gl_acc_code);
                            if (!empty($get_cms_old_ids)) {
                                $cms_old_ids = implode(',', $get_cms_old_ids);
                            } else {
                                $cms_old_ids = "";
                            }
                            $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                                ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                                ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                                ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                                ->select('acc_head_of_accounts.head_acc as main_acc_type', 'acc_head_of_acc_type.head_of_acc_type as main_account_title', 'acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                                ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                                ->first();
                        ?>
                            <?php
                            if (!empty($cms_old_ids)) {
                                if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                    $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                    FROM transactions_drcr_ums
                                    WHERE detail_account_id IN ($cms_old_ids)
                                    AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                    AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                    AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                    AND TRUNC(transaction_date) BETWEEN '" . $from_date . "' and '" . $to_date . "'");
                                } else {
                                    $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                                    FROM transactions_drcr_ums
                                    WHERE detail_account_id IN ($cms_old_ids)
                                    AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                    AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                    AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                    AND TRUNC(transaction_date) BETWEEN '" . $from_date . "' and '" . $to_date . "'");
                                }
                                $total_amount = $total_show[0]->balance;
                                // $total_amount=1;

                            } else {
                                $total_amount = 0;
                            }
                            //   echo number_format($total_amount);

                            $group_total += $total_amount;
                            $gl_total += $total_amount;
                            ?>

                        <?php endforeach; ?>
                        <!--Gl Total -->

                        <!--Group Total -->
                        <tr>
                            <td style="text-align:left;height:14px;border-bottom:1px solid black;">
                                <?php echo $item1->group_acc; ?>
                            </td>
                            <td style="border-bottom:1px solid black;text-align:right;">
                                <?php
                                $grand_group_total += $group_total;
                                echo number_format($group_total);
                                // $group_total[$month]=0;
                                ?>
                            </td>
                        </tr>
                        <!--Group Total -->

                        <!-- Group  -->
                    <?php endforeach; ?>

                    <!--Head Total -->
                    <tr>
                        <td style="font-weight:bold;border-top:1px solid black;height:14px;text-align:left;background-color:#00c292;color:#fff;">Total</td>
                        <td style="font-weight:bold;border-top:1px solid black;color:white;text-align:right;background-color:#00c292">
                            <?php
                            $currentTotal = $grand_group_total; // Store the current total in a variable
                            $difference = $previousTotal - $currentTotal; // Calculate the difference
                            $previousTotal = $currentTotal;
                            echo number_format($grand_group_total);
                            ?>
                        </td>
                    </tr>
                    <!--Head Total -->

                <?php endforeach; //head Acc 
                ?>

                <!--Total Mamo-->
                <tr>
                    <td style="font-weight:bold;border-top:1px solid black;height:12px;font-size:9px;text-align:left;background-color:#03a9f3;color:#fff;">Excess of Expenditure Over Income Before Allocation To Specific Reserve</td>
                    <td style="font-weight:bold;border-top:1px solid black;background-color:#03a9f3;text-align:right;color:#fff;">
                        <?php
                        echo number_format($difference);
                        ?>
                    </td>
                </tr>
                <!--Total -->
            </tbody>
        </table>
    <?php
        return ob_get_clean();
    }

    //   ***Summarized PDF End***

    // Balance Sheet Annexures / Notes

    public function balance_sheet_annexures_notes_report(Request $request)
    {
        $old_ids = [];
        $sub_gl_old_ids = [];
        $report_data_list = [];
        $r_comp_code = null;
        $vendor_profile_code = null;
        $r_vendor_profile_code = null;
        $r_project_id = null;
        $r_faculty_id = null;
        $r_institute_id = null;
        $r_department_id = null;
        $data = [];
        $sub_gl_data = [];

        // Year Filter
        $from_year = null;
        $to_year = null;
        $years = [];

        // Month Filter
        $from_month = null;
        $to_month = null;
        $months = [];

        // Date Filter
        $from_date = null;
        $to_date = null;

        $r_old_project_id = null;
        $r_old_faculty_id = null;
        $r_old_department_id = null;
        if (isset($request->submitbtn)) {

            // GET SUB GL ACC OLD IDS

            // GET FACULTIES OLD IDS
            $get_faculty_old_ids = DB::table('acc_faculties')->where('faculty_code', $request->faculty_id)->first();
            $old_faculty_ids = [];
            if ($get_faculty_old_ids) {
                for ($i = 1; $i <= 6; $i++) {
                    $column_name = "old_faculty_id" . $i;
                    if ($get_faculty_old_ids->$column_name) {
                        $old_faculty_ids[] = $get_faculty_old_ids->$column_name;
                    }
                }
            }

            // GET FACULTIES OLD IDS

            // GET Project OLD IDS
            $get_project_old_ids = DB::table('acc_operating_units')->where('project_code', $request->project_id)->first();
            $old_project_ids = [];
            if ($get_project_old_ids) {
                $old_project_ids[] = $get_project_old_ids->old_project_id;
            }

            // GET Project OLD IDS

            // GET Department OLD IDS
            $get_department_old_ids = DB::table('acc_department')->where('department_code', $request->department_id)->first();
            $department_old_ids = [];
            if ($get_department_old_ids) {
                for ($i = 1; $i <= 9; $i++) {
                    $column_name = "old_departments_id" . $i;
                    if ($get_department_old_ids->$column_name) {
                        $department_old_ids[] = $get_department_old_ids->$column_name;
                    }
                }
            }

            $placeholders = implode(',', $department_old_ids);

            // GET Department OLD IDS

            $r_old_project_id = $old_project_ids;
            $r_old_faculty_id = $old_faculty_ids;
            $r_old_department_id = $department_old_ids;

            if (isset($request->from_date) && isset($request->to_date)) {
                $from_year = null;
                $to_year = null;
                $from_month = null;
                $to_month = null;
                $from_date = date('Y-m-d', strtotime($request->from_date));
                $to_date = date('Y-m-d', strtotime($request->to_date));
            } else {
                $from_date = null;
                $to_date = null;
            }

            // if (isset($request->to_date)) {
            //     $to_date=date('Y-m-d',strtotime($request->to_date));
            // }else {
            //     $to_date = null;
            // }

            if (isset($request->from_month) && isset($request->to_month)) {
                $from_year = null;
                $to_year = null;
                $from_date = null;
                $to_date = null;
                $from_month = date('Y-m', strtotime($request->from_month)) . '-01';
                $to_month = date('Y-m', strtotime($request->to_month)) . '-01';
                $months = $this->getMonthsBetween($request->from_month, $request->to_month);
            } else {
                $from_month = null;
                $to_month = null;
            }

            // if (isset($request->to_month)) {
            //     $to_month=$request->to_month;
            // }else {
            //     $to_month = null;
            // }

            if (isset($request->from_year) && isset($request->to_year)) {
                $from_month = null;
                $to_month = null;
                $from_date = null;
                $to_date = null;
                $from_year = $request->from_year;
                $to_year = $request->to_year;
            } else {
                $from_year = null;
                $to_year = null;
            }

            $r_comp_code = $request->comp_code;
            $r_vendor_profile_code = $request->vendor_profile_code;
            $r_project_id = $request->project_id;
            $r_faculty_id = $request->faculty_id;
            $r_institute_id = $request->institute_id;
            $r_department_id = $request->department_id;

            // For Month 

            // $month_from = $from_month;
            // $month_to = $to_month;
            // list($from_year, $from_month) = explode("-", $month_from);
            // list($to_year, $to_month) = explode("-", $month_to);
            // $months = [];
            // for ($year = $from_year; $year <= $to_year; $year++) {
            //     $start = ($year == $from_year) ? $from_month : 1;
            //     $end = ($year == $to_year) ? $to_month : 12;
            //     for ($month = $start; $month <= $end; $month++) {
            //         $months[] = sprintf('%s-%02d', date('M', mktime(0, 0, 0, $month, 1)), $year);
            //     }
            // }

            // For Month 
            // dd('a');

            // START

            $years = range($from_year, $to_year);

            // $get_annexure_gl_accounts = DB::table('acc_gl_accounts')
            // ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            // ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            // ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            // ->select('acc_group_accounts.group_acc','acc_gl_accounts.gl_acc_code','acc_gl_accounts.gl_acc','acc_sub_gl_accounts.sub_gl_acc_code',
            // DB::raw('JSON_ARRAY(' . implode(',', array_map(function ($i) {
            //     return 'acc_sub_gl_accounts.old_gl_id' . $i;
            // }, range(1, 17))) . ') as old_gl_ids')
            // )
            // // ->where('acc_report_class.summarized_or_annexure_report','ANNEXURE')
            // // ->whereIn('acc_group_accounts.assign_head_acc',[1,2,3])
            // ->where('acc_gl_accounts.report_class','HUBSA0001')
            // ->where('acc_gl_accounts.status','Active')
            // ->get();

            // $unique_glacccode_old_ids=[];
            // $unique_sub_glacccode_old_ids=[];

            // foreach ($get_annexure_gl_accounts as $key => $value) {
            //     $arr_data=str_replace(['[', ']'], '', $value->old_gl_ids);
            //     if ($arr_data != "") {
            //     $unique_glacccode_old_ids[$value->gl_acc_code][]=$arr_data;
            //     }
            // }

            $old_ids = [];

            // foreach ($unique_glacccode_old_ids as $key => $value) {
            //         $old_ids[$key]=implode(',',$value);
            // }

            // Sub Gl 

            // foreach ($get_annexure_gl_accounts as $key => $value) {
            //     $arr_data=str_replace(['[', ']'], '', $value->old_gl_ids);
            //     if ($arr_data != "") {
            //     $unique_sub_glacccode_old_ids[$value->sub_gl_acc_code][]=$arr_data;
            //     }
            // }

            $sub_gl_old_ids = [];

            // foreach ($unique_sub_glacccode_old_ids as $key => $value) {
            //         $sub_gl_old_ids[$key]=implode(',',$value);
            // }
            // dd($sub_gl_old_ids);

            $pageSize = 5;
            $totalRecords = DB::table('acc_gl_accounts')
                ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                ->select('acc_gl_accounts.gl_acc_code')
                // ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                // ->whereIn('acc_group_accounts.assign_head_acc',[1,2,3])
                ->where('acc_gl_accounts.report_class', 'HUBSA0001')

                ->groupBy('acc_gl_accounts.gl_acc_code')
                ->get()
                ->count();

            $pages = ceil($totalRecords / $pageSize);
            $data = [];
            $sub_gl_data = [];
            // for ($page = 1; $page <= $pages; $page++) { // For Loop Start
            // $offset = ($page - 1) * $pageSize;
            // Output the result
            $get_annexure_gl_accounts_dataget = DB::table('acc_gl_accounts')
                ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                ->select('acc_gl_accounts.gl_acc_code')
                ->addSelect(DB::raw('MAX(acc_group_accounts.group_acc) as group_acc'))
                ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
                // ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                // ->whereIn('acc_group_accounts.assign_head_acc',[1,2,3])
                ->where('acc_gl_accounts.report_class', 'HUBSA0001')

                ->groupBy('acc_gl_accounts.gl_acc_code')
                // ->skip($offset)
                // ->take($pageSize)
                // ->take(1)
                ->get();

            // $data=[];
            foreach ($get_annexure_gl_accounts_dataget as $key => $value) {
                // Gl data
                $data[] = [
                    'group_acc'    => $value->group_acc,
                    'gl_acc_code'  => $value->gl_acc_code,
                    'gl_acc'       => $value->gl_acc,
                    // 'cms_old_ids'  => $cms_old_ids,
                ];
            }

            // Sub Gl data
            foreach ($get_annexure_gl_accounts_dataget as $key => $value) {
                $get_sub_gl = DB::table('acc_sub_gl_accounts')->where(['gl_acc' => $value->gl_acc_code])->get();
                foreach ($get_sub_gl as $subgldata) {
                    $sub_gl_data[] = [
                        'group_acc'    => $value->group_acc,
                        'gl_acc_code'  => $value->gl_acc_code,
                        'gl_acc'       => $value->gl_acc,
                        'sub_gl_acc_code'       => $subgldata->sub_gl_acc_code,
                        'sub_gl_acc'       => $subgldata->sub_gl_acc
                        // 'cms_old_ids'  => $cms_old_ids,
                    ];
                }
            }

            // } // For Loop End

            // $sub_gl_data=[];
            // $data=[];
        }

        return view('accounts.finance.financial_reporting.balance_sheet_annexures_notes_report', compact(
            'report_data_list',
            'r_comp_code',
            'r_vendor_profile_code',
            'r_project_id',
            'r_faculty_id',
            'r_institute_id',
            'r_department_id',
            'from_date',
            'to_date',
            'from_month',
            'to_month',
            'from_year',
            'to_year',
            'data',
            'sub_gl_data',
            'old_ids',
            'sub_gl_old_ids',
            'years',
            'r_old_project_id',
            'r_old_faculty_id',
            'months',
            'r_old_department_id'
        ));
    }

    //   ***GL PDF Start*** 

    public function balance_sheet_annexures_notes_report_gl_pdf(Request $request)
    {
        $r_pdf_report_from_year = $request->pdf_report_from_year;
        $r_pdf_report_to_year = $request->pdf_report_to_year;
        $r_pdf_report_from_month = $request->pdf_report_from_month;
        $r_pdf_report_to_month = $request->pdf_report_to_month;
        $r_pdf_report_from_date = $request->pdf_report_from_date;
        $r_pdf_report_to_date = $request->pdf_report_to_date;
        $r_project_id = $request->pdf_report_project_id;
        $r_faculty_id = $request->pdf_report_faculty_id;
        $r_institute_id = $request->pdf_report_institute_id;
        $r_department_id = $request->pdf_report_department_id;

        if (isset($request->pdf_report_from_date) && isset($request->pdf_report_to_date)) {
            $from_year = null;
            $to_year = null;
            $from_month = null;
            $to_month = null;
            $from_date = date('Y-m-d', strtotime($request->pdf_report_from_date));
            $to_date = date('Y-m-d', strtotime($request->pdf_report_to_date));
        } else {
            $from_date = null;
            $to_date = null;
        }

        if (isset($request->pdf_report_from_month) && isset($request->pdf_report_to_month)) {
            $from_year = null;
            $to_year = null;
            $from_date = null;
            $to_date = null;
            $from_month = date('Y-m', strtotime($request->pdf_report_from_month)) . '-01';
            $to_month = date('Y-m', strtotime($request->pdf_report_to_month)) . '-01';
            $months = $this->getMonthsBetween($request->pdf_report_from_month, $request->pdf_report_to_month);
        } else {
            $from_month = null;
            $to_month = null;
        }

        if (isset($request->pdf_report_from_year) && isset($request->pdf_report_to_year)) {
            $from_month = null;
            $to_month = null;
            $from_date = null;
            $to_date = null;
            $from_year = $request->pdf_report_from_year;
            $to_year = $request->pdf_report_to_year;
        } else {
            $from_year = null;
            $to_year = null;
        }

        $get_project_old_ids = DB::table('acc_operating_units')->where('project_code', $request->pdf_report_project_id)->first();

        // (select project from projects where project_id = a.project_id) project,
        // and (FACULTY_id=:p700_FACULTY_id or nvl(:p700_FACULTY_id,0)=0)

        $get_annexure_gl_accounts = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->select(
                'acc_group_accounts.group_acc',
                'acc_gl_accounts.gl_acc_code',
                'acc_gl_accounts.gl_acc',
                'acc_sub_gl_accounts.sub_gl_acc_code',
                DB::raw('JSON_ARRAY(' . implode(',', array_map(function ($i) {
                    return 'acc_sub_gl_accounts.old_gl_id' . $i;
                }, range(1, 17))) . ') as old_gl_ids')
            )
            ->where('acc_gl_accounts.report_class', 'HUBSA0001')
            ->where('acc_gl_accounts.status', 'Active')
            ->get();

        $unique_glacccode_old_ids = [];
        $unique_sub_glacccode_old_ids = [];

        foreach ($get_annexure_gl_accounts as $key => $value) {
            $arr_data = str_replace(['[', ']'], '', $value->old_gl_ids);
            if ($arr_data != "") {
                $unique_glacccode_old_ids[$value->gl_acc_code][] = $arr_data;
            }
        }

        $old_ids = [];

        foreach ($unique_glacccode_old_ids as $key => $value) {
            $old_ids[$key] = implode(',', $value);
        }

        // Sub Gl

        foreach ($get_annexure_gl_accounts as $key => $value) {
            $arr_data = str_replace(['[', ']'], '', $value->old_gl_ids);
            if ($arr_data != "") {
                $unique_sub_glacccode_old_ids[$value->sub_gl_acc_code][] = $arr_data;
            }
        }

        $sub_gl_old_ids = [];

        foreach ($unique_sub_glacccode_old_ids as $key => $value) {
            $sub_gl_old_ids[$key] = implode(',', $value);
        }

        $pageSize = 5;
        $totalRecords = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->where('acc_gl_accounts.report_class', 'HUBSA0001')
            ->groupBy('acc_gl_accounts.gl_acc_code')
            ->count();

        $pages = ceil($totalRecords / $pageSize);
        $data = [];
        $sub_gl_data = [];

        //***SET HEADER***
        $userprofile = session()->get('userinfo');
        $login_username = $userprofile->emp_name;
        $data = [];

        if (isset($get_project_old_ids)) {
            $project_name_title = $get_project_old_ids->project_name;
        } else {
            $project_name_title = "HAMDARD UNIVERSITY";
        }

        // Sub Gl Year Start
        if ($from_year != null && $to_year != null) {

            $years = range($r_pdf_report_from_year, $r_pdf_report_to_year);
            PDF::setHeaderCallback(function ($pdf) use ($r_pdf_report_from_year, $r_pdf_report_to_year, $years, $login_username, $project_name_title) {

                PDF::SetFont('times', '', 9);
                PDF::Text(226, 20, "From the Desk of");
                PDF::SetFont('times', 'B', 9);
                PDF::Text(250, 20, $login_username);

                // Set Font
                $userutl = public_path("/assets/images/payslip-logo.jpg");
                PDF::Image($userutl, 85, 0, 25, 25, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
                PDF::SetXY(0, 0);

                PDF::SetFont('times', '', 18);
                PDF::Text(109, 6, $project_name_title);

                PDF::SetFont('times', '', 13);
                PDF::Text(75, 20, "BALANCE SHEET ANNEXURES / NOTES (AS PER GL)");
                PDF::line(75, 26, 187, 26);

                PDF::SetFont('times', 'B', 10);
                PDF::Text(109, 28, "Period From " . $r_pdf_report_from_year . " To " . $r_pdf_report_to_year . "");
                PDF::SetFont('times', '', 9);
                PDF::Text(265, 6, " " . date('D d M Y') . "");

                PDF::SetFont('times', '', 9);
                PDF::Text(270, 10, "(" . date('h:m a') . ")");
                PDF::SetFont('times', '', 10);
                $tbl = '<table>
                <tr>
                <th style="text-align:left;color:red;width:150px;border-bottom:1px solid black;">Group Account / <span style="text-align:left;color:blue;width:190px;border-bottom:1px solid black;">Gl Account</span></th>
                <th style="text-align:left;color:blue;width:290px;border-bottom:1px solid black;"></th>
                ';

                foreach ($years as $year) {
                    $tbl .= '<th style="text-align:center;border-bottom:1px solid black;">' . $year . '</th>';
                }

                $tbl .= '</tr></table>';

                $pdf->SetXY(5, 60);
                $pdf->writeHTMLCell(295, 0, 20, 35, $tbl, 0, 0, 0, true, 'C', true);
                $pdf->SetY(-500);
                $pdf->SetFont('helvetica', 'I', 8);
                PDF::Cell(560, 8, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
            });
            // Sub Gl Year End
        } elseif ($from_month != null && $to_month != null) {
            // Sub Gl Month Start
            PDF::setHeaderCallback(function ($pdf) use ($r_pdf_report_from_month, $r_pdf_report_to_month, $months, $login_username, $project_name_title) {

                PDF::SetFont('times', '', 9);
                PDF::Text(226, 20, "From the Desk of");
                PDF::SetFont('times', 'B', 9);
                PDF::Text(250, 20, $login_username);

                // Set font
                $userutl = public_path("/assets/images/payslip-logo.jpg");
                PDF::Image($userutl, 85, 0, 25, 25, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
                PDF::SetXY(0, 0);

                PDF::SetFont('times', '', 18);
                PDF::Text(109, 6, $project_name_title);

                PDF::SetFont('times', '', 13);
                PDF::Text(75, 20, "BALANCE SHEET ANNEXURES / NOTES (AS PER GL)");
                PDF::line(75, 26, 187, 26);

                PDF::SetFont('times', 'B', 10);
                PDF::Text(109, 28, "Period From " . date('F-Y', strtotime($r_pdf_report_from_month)) . " To " . date('F-Y', strtotime($r_pdf_report_to_month)) . "");
                PDF::SetFont('times', '', 9);
                PDF::Text(265, 6, " " . date('D d M Y') . "");

                PDF::SetFont('times', '', 9);
                PDF::Text(270, 10, "(" . date('h:m a') . ")");
                PDF::SetFont('times', '', 10);

                $tbl = '<table>
                <tr>
                <th style="text-align:left;color:red;width:150px;border-bottom:1px solid black;"> Group Account / <span style="text-align:left;color:blue;width:190px;border-bottom:1px solid black;">Gl Account</span></th>
                <th style="text-align:left;color:blue;width:1px;border-bottom:1px solid black;"></th>
                ';

                foreach ($months as $month) {
                    $tbl .= '<th style="text-align:center;border-bottom:1px solid black;">' . date('F-Y', strtotime($month)) . '</th>';
                }
                $tbl .= '</tr></table>';

                $pdf->SetXY(5, 60);
                $pdf->writeHTMLCell(295, 0, 20, 35, $tbl, 0, 0, 0, true, 'C', true);
                $pdf->SetY(-500);
                $pdf->SetFont('helvetica', 'I', 8);
                PDF::Cell(560, 8, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
            });
            // Sub Gl Month End
        } elseif ($from_date != null && $to_date != null) {
            // Sub Gl Date Start
            PDF::setHeaderCallback(function ($pdf) use ($from_date, $to_date, $login_username, $project_name_title) {

                PDF::SetFont('times', '', 9);
                PDF::Text(230, 18, "From The Desk Of");
                PDF::SetFont('times', 'B', 9);
                PDF::Text(256, 18, $login_username);

                // Set font
                $userutl = public_path("/assets/images/payslip-logo.jpg");
                PDF::Image($userutl, 90, 0, 25, 25, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
                PDF::SetXY(0, 0);

                PDF::SetFont('times', '', 18);
                PDF::Text(115, 9, $project_name_title);

                PDF::SetFont('times', '', 13);
                PDF::Text(92, 22, "BALANCE SHEET ANNEXURES / NOTES (AS PER GL)");
                PDF::line(92, 28, 202, 28);

                PDF::SetFont('times', 'B', 10);
                PDF::Text(111, 28, "Period From " . date('d-F-Y', strtotime($from_date)) . " To " . date('d-F-Y', strtotime($to_date)) . "");
                PDF::SetFont('times', '', 9);
                PDF::Text(265, 7, " " . date('D d M Y') . "");

                PDF::SetFont('times', '', 9);
                PDF::Text(270, 10, "(" . date('h:m a') . ")");
                PDF::SetFont('times', '', 10);
                $tbl = '<table>
                <tr>
                <th style="text-align:left;color:red;width:200px;border-bottom:1px solid black;">Group Account / <span style="text-align:left;color:blue;width:190px;border-bottom:1px solid black;">Gl Account</span></th>
                <th style="text-align:center;color:blue;border-bottom:1px solid black;width:1px;"></th>
                ';
                $tbl .= '<th style="text-align:right;width:350px;"></th>';
                $tbl .= '</tr></table>';

                $pdf->SetXY(5, 60);
                $pdf->writeHTMLCell(309, 0, 70, 35, $tbl, 0, 0, 0, true, 'C', true);
                $pdf->SetY(-500);
                $pdf->SetFont('helvetica', 'I', 8);
                PDF::Cell(560, 8, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
            });
            // Sub Gl Date End
        } else {
            # code...
        }

        //***SET Footer***
        // PDF::setFooterCallback(function($pdf) {

        //     // Position at 15 mm from bottom
        //     $pdf->SetY(-15);
        //     // Set font
        //     $pdf->SetFont('helvetica', 'I', 8);
        //     // Page number
        //     $style28 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(5, 285, 40, 285, $style28);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(11, 287, "Checked By");

        //     $style29 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(65, 285, 100, 285, $style29);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(73, 287, "Prepared By");

        //     $style31 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(125, 285, 160, 285, $style31);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(135, 287, "Verified By");

        //     $style16 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(175, 285, 209, 285, $style16);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(190, 287, "Auditor");

        // });

        //AR
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('BALANCE SHEET ANNEXURES / NOTES Report');
        PDF::SetSubject('BALANCE SHEET ANNEXURES / NOTES Report');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        PDF::setPageOrientation('L');

        // Disable auto page breaks
        // PDF::SetAutoPageBreak(false, 0);

        // Set margins
        PDF::SetMargins(0, 45, 0);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, 1);
        // PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        PDF::AddPage();

        PDF::SetFont('times', '', 9);
        if ($from_year != null && $to_year != null) {
            // Sub Gl Year Start
            $tbl = $this->getHtmlTable_balance_sheet_annexures_notes_report_gl_pdf_year($sub_gl_data, $r_pdf_report_from_year, $r_pdf_report_to_year, $old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id);
            PDF::writeHTMLCell(309, 0, 20, 45, $tbl, 0, 0, 0, true, 'C', true);
            PDF::Output('BALANCE-SHEET-ANNEXURES-NOTES-Report' . $r_pdf_report_from_year . 'To' . $r_pdf_report_to_year . '.pdf', 'I');
            // Sub Gl Year End
        } elseif ($from_month != null && $to_month != null) {
            // Sub Gl Month Start
            $tbl = $this->getHtmlTable_balance_sheet_annexures_notes_report_gl_pdf_month($sub_gl_data, $from_month, $to_month, $old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id);
            PDF::writeHTMLCell(309, 0, 20, 45, $tbl, 0, 0, 0, true, 'C', true);
            PDF::Output('BALANCE-SHEET-ANNEXURES-NOTES-Report' . date('F-Y', strtotime($from_month)) . 'To' . date('F-Y', strtotime($to_month)) . '.pdf', 'I');
            // Sub Gl Month End
        } elseif ($from_date != null && $to_date != null) {
            // Sub Gl Date Start
            $tbl = $this->getHtmlTable_balance_sheet_annexures_notes_report_gl_pdf_date($sub_gl_data, $from_date, $to_date, $old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id);
            PDF::writeHTMLCell(309, 0, 75, 45, $tbl, 0, 0, 0, true, 'C', true);
            PDF::Output('BALANCE-SHEET-ANNEXURES-NOTES-Report' . date('d-F-Y', strtotime($from_date)) . 'To' . date('d-F-Y', strtotime($to_date)) . '.pdf', 'I');
            // Sub Gl Date End
        } else {
        }
    }

    private function getHtmlTable_balance_sheet_annexures_notes_report_gl_pdf_year($sub_gl_data, $r_pdf_report_from_year, $r_pdf_report_to_year, $old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id)
    {
        function getValueForKey($key, $old_ids)
        {
            // Check if the key exists in the array
            if (array_key_exists($key, $old_ids)) {
                // Return the corresponding value
                return $old_ids[$key];
            } else {
                // Key not found
                return "Key not found";
            }
        }

        $get_department_old_ids = DB::table('acc_department')->where('department_code', $r_department_id)->first();
        $department_old_ids = [];
        if ($get_department_old_ids) {
            for ($i = 1; $i <= 9; $i++) {
                $column_name = "old_departments_id" . $i;
                if ($get_department_old_ids->$column_name) {
                    $department_old_ids[] = $get_department_old_ids->$column_name;
                }
            }
        }

        $r_department_old_ids = implode(',', $department_old_ids);

        // GET FACULTIES OLD IDS
        $get_faculty_old_ids = DB::table('acc_faculties')->where('faculty_code', $r_faculty_id)->first();
        $old_faculty_ids = [];
        if ($get_faculty_old_ids) {
            for ($i = 1; $i <= 6; $i++) {
                $column_name = "old_faculty_id" . $i;
                if ($get_faculty_old_ids->$column_name) {
                    $old_faculty_ids[] = $get_faculty_old_ids->$column_name;
                }
            }
        }

        // GET FACULTIES OLD IDS

        // GET Project OLD IDS
        $get_project_old_ids = DB::table('acc_operating_units')->where('project_code', $r_project_id)->first();
        $old_project_ids = [];
        if ($get_project_old_ids) {
            $old_project_ids[] = $get_project_old_ids->old_project_id;
        }

        $years = range($r_pdf_report_from_year, $r_pdf_report_to_year);
        $get_group_acc_data = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->select('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
            ->where('acc_gl_accounts.report_class', 'HUBSA0001')
            ->groupBy('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
            ->get();

        ob_start();
    ?>
        <table>

            <tbody>

                <?php
                $group_total = [];
                $gl_total = [];
                foreach ($years as $key => $year) {
                    $group_total[$year] = 0;
                    $gl_total[$year] = 0;
                }

                // Group Account 

                foreach ($get_group_acc_data as $item1): ?>
                    <tr>
                        <td style="color:red;text-align:left;width:150px;"><?php echo $item1->group_acc; ?></td>
                        <td></td>
                        <?php foreach ($years as $year): ?>
                            <td style="text-align:left;"></td>
                        <?php endforeach; ?>
                    </tr>

                    <?php $get_gl_acc_data = DB::table('acc_gl_accounts')
                        ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                        ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                        ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                        ->select('acc_gl_accounts.gl_acc_code')
                        ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
                        ->where('acc_gl_accounts.report_class', 'HUBSA0001')
                        ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
                        ->groupBy('acc_gl_accounts.gl_acc_code')
                        ->get();
                    ?>

                    <!-- Gl  -->
                    <?php
                    foreach ($get_gl_acc_data as $item2):
                        $get_cms_old_ids = User::get_cms_old_ids_by_gl($item2->gl_acc_code);
                        if (!empty($get_cms_old_ids)) {
                            $cms_old_ids = implode(',', $get_cms_old_ids);
                        } else {
                            $cms_old_ids = "";
                        }
                        // $cms_old_ids = getValueForKey($item2->gl_acc_code, $old_ids);
                        $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                            ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                            ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                            ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                            ->select('acc_head_of_accounts.head_acc as main_acc_type', 'acc_head_of_acc_type.head_of_acc_type as main_account_title', 'acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                            ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                            ->first();
                    ?>
                        <tr>
                            <td style="text-align:left;width:150px;color:blue;"><?php echo $item2->gl_acc; ?></td>
                            <td></td>
                            <?php foreach ($years as $key => $year): ?>
                                <td style="text-align:center;">
                                    <?php
                                    if (!empty($cms_old_ids)) {
                                        if ($cms_old_ids != "vendor") {

                                            if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                                $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                FROM transactions_drcr_ums
                WHERE detail_account_id IN ($cms_old_ids)
                AND (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('" . implode(',', $old_project_ids) . "',0)=0)
                AND (faculty_id in ('" . implode(',', $old_faculty_ids) . "') or nvl('" . implode(',', $old_faculty_ids) . "',0)=0)
                AND (department_id in ('" . implode(',', $department_old_ids) . "') or nvl('" . implode(',', $department_old_ids) . "',0)=0)
                AND TRUNC(transaction_date) BETWEEN
                '1992-01-01'
                AND
                    (SELECT month_range_to
                    FROM acc_financialyear_month_range 
                    WHERE financial_year_code = ?)", [$year]);
                                            } else {
                                                $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                FROM transactions_drcr_ums
                WHERE detail_account_id IN ($cms_old_ids)
                AND (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('" . implode(',', $old_project_ids) . "',0)=0)
                AND (faculty_id in ('" . implode(',', $r_old_faculty_id) . "') or nvl('" . implode(',', $r_old_faculty_id) . "',0)=0)
                AND (department_id in ('" . implode(',', $department_old_ids) . "') or nvl('" . implode(',', $r_old_department_id) . "',0)=0)
                AND TRUNC(transaction_date) BETWEEN
                '1992-01-01'
                AND
                    (SELECT month_range_to
                    FROM acc_financialyear_month_range 
                    WHERE financial_year_code = ?)", [$year]);
                                            }
                                        } else {
                                            $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                FROM transactions_drcr_ums
                WHERE detail_account_id IN (SELECT id FROM acc_vendor_profile)
                AND (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('" . implode(',', $old_project_ids) . "',0)=0)
                AND (faculty_id in ('" . implode(',', $r_old_faculty_id) . "') or nvl('" . implode(',', $r_old_faculty_id) . "',0)=0)
                AND (department_id in ('" . implode(',', $department_old_ids) . "') or nvl('" . implode(',', $department_old_ids) . "',0)=0)
                AND TRUNC(transaction_date) BETWEEN
                '1992-01-01'
                AND
                    (SELECT month_range_to
                    FROM acc_financialyear_month_range 
                    WHERE financial_year_code = ?)", [$year]);
                                        }
                                        $total_amount = $total_show[0]->balance;
                                        // $total_amount=1;

                                    } else {
                                        $total_amount = 0;
                                    }
                                    echo number_format($total_amount);

                                    $group_total[$year] += $total_amount;
                                    $gl_total[$year] += $total_amount;
                                    ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>

                    <?php endforeach; ?>
                    <!--Gl Total -->
                    <tr>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;"> Sub Total</td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;"></td>
                        <?php foreach ($years as $key => $year): ?>
                            <td style="text-align:center;border-top:1px solid black;border-bottom:1px solid black;">
                                <?php
                                echo number_format($gl_total[$year]);
                                $gl_total[$year] = 0;
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <!--Gl Total -->

                    <!--Group Total -->
                    <tr>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;background-color:gray;color:white;"> Total</td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:gray"></td>
                        <?php foreach ($years as $key => $year): ?>
                            <td style="text-align:center;border-top:1px solid black;border-bottom:1px solid black;background-color:gray;color:white;">
                                <?php
                                echo number_format($group_total[$year]);
                                $group_total[$year] = 0;
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <!--Group Total -->

                    <!-- Group  -->
                <?php endforeach; ?>
            </tbody>

        </table>
    <?php
        return ob_get_clean();
    }

    private function getHtmlTable_balance_sheet_annexures_notes_report_gl_pdf_month($sub_gl_data, $from_month, $to_month, $old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id)
    {
        function getValueForKey($key, $old_ids)
        {
            // Check if the key exists in the array
            if (array_key_exists($key, $old_ids)) {
                // Return the corresponding value
                return $old_ids[$key];
            } else {
                // Key not found
                return "Key not found";
            }
        }
        $get_department_old_ids = DB::table('acc_department')->where('department_code', $r_department_id)->first();
        $department_old_ids = [];
        if ($get_department_old_ids) {
            for ($i = 1; $i <= 9; $i++) {
                $column_name = "old_departments_id" . $i;
                if ($get_department_old_ids->$column_name) {
                    $department_old_ids[] = $get_department_old_ids->$column_name;
                }
            }
        }

        $r_department_old_ids = implode(',', $department_old_ids);

        // GET FACULTIES OLD IDS
        $get_faculty_old_ids = DB::table('acc_faculties')->where('faculty_code', $r_faculty_id)->first();
        $old_faculty_ids = [];
        if ($get_faculty_old_ids) {
            for ($i = 1; $i <= 6; $i++) {
                $column_name = "old_faculty_id" . $i;
                if ($get_faculty_old_ids->$column_name) {
                    $old_faculty_ids[] = $get_faculty_old_ids->$column_name;
                }
            }
        }

        // GET FACULTIES OLD IDS

        // GET Project OLD IDS
        $get_project_old_ids = DB::table('acc_operating_units')->where('project_code', $r_project_id)->first();
        $old_project_ids = [];
        if ($get_project_old_ids) {
            $old_project_ids[] = $get_project_old_ids->old_project_id;
        }

        $months = $this->getMonthsBetween($from_month, $to_month);
        $get_group_acc_data = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->select('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
            ->where('acc_gl_accounts.report_class', 'HUBSA0001')
            ->groupBy('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
            ->get();

        ob_start();
    ?>
        <table>

            <tbody>

                <?php
                $group_total = [];
                $gl_total = [];
                foreach ($months as $month) {
                    $group_total[$month] = 0;
                    $gl_total[$month] = 0;
                }

                // Group Account 

                foreach ($get_group_acc_data as $item1): ?>
                    <tr>
                        <td style="color:red;text-align:left;width:150px;"><?php echo $item1->group_acc; ?></td>
                        <td style="width:1px;"></td>
                        <?php foreach ($months as $month): ?>
                            <td style="text-align:left;"></td>
                        <?php endforeach; ?>
                    </tr>

                    <?php $get_gl_acc_data = DB::table('acc_gl_accounts')
                        ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                        ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                        ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                        ->select('acc_gl_accounts.gl_acc_code')
                        ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
                        ->where('acc_gl_accounts.report_class', 'HUBSA0001')
                        ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
                        ->groupBy('acc_gl_accounts.gl_acc_code')
                        ->get();
                    ?>

                    <!-- Gl  -->
                    <?php
                    foreach ($get_gl_acc_data as $item2):
                        // $cms_old_ids = getValueForKey($item2->gl_acc_code, $old_ids);
                        $get_cms_old_ids = User::get_cms_old_ids_by_gl($item2->gl_acc_code);

                        if (!empty($get_cms_old_ids)) {
                            $cms_old_ids = implode(',', $get_cms_old_ids);
                        } else {
                            $cms_old_ids = "";
                        }

                        $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                            ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                            ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                            ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                            ->select('acc_head_of_accounts.head_acc as main_acc_type', 'acc_head_of_acc_type.head_of_acc_type as main_account_title', 'acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                            ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                            ->first(); ?>
                        <tr>
                            <td style="text-align:left;width:150px;color:blue;"><?php echo $item2->gl_acc; ?></td>
                            <td></td>
                            <?php foreach ($months as $key => $month): ?>
                                <td style="text-align:center;">
                                    <?php
                                    if (!empty($cms_old_ids)) {
                                        if ($cms_old_ids != "vendor") {
                                            if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                                $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                FROM transactions_drcr_ums
                WHERE detail_account_id IN ($cms_old_ids)
                AND (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('" . implode(',', $old_project_ids) . "',0)=0)
                AND (faculty_id in ('" . implode(',', $old_faculty_ids) . "') or nvl('" . implode(',', $old_faculty_ids) . "',0)=0)
                AND (department_id in ('" . implode(',', $department_old_ids) . "') or nvl('" . implode(',', $department_old_ids) . "',0)=0)
                AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_month . "'");
                                            } else {
                                                $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                FROM transactions_drcr_ums
                WHERE detail_account_id IN ($cms_old_ids)
                AND (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('" . implode(',', $old_project_ids) . "',0)=0)
                AND (faculty_id in ('" . implode(',', $old_faculty_ids) . "') or nvl('" . implode(',', $old_faculty_ids) . "',0)=0)
                AND (department_id in ('" . implode(',', $department_old_ids) . "') or nvl('" . implode(',', $department_old_ids) . "',0)=0)
                AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_month . "'");
                                            }
                                        } else {
                                            $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                FROM transactions_drcr_ums
                WHERE detail_account_id IN (SELECT id FROM acc_vendor_profile)
                AND (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('" . implode(',', $old_project_ids) . "',0)=0)
                AND (faculty_id in ('" . implode(',', $old_faculty_ids) . "') or nvl('" . implode(',', $old_faculty_ids) . "',0)=0)
                AND (department_id in ('" . implode(',', $department_old_ids) . "') or nvl('" . implode(',', $department_old_ids) . "',0)=0)
                AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_month . "'");
                                        }
                                        $total_amount = $total_show[0]->balance;
                                        // $total_amount=1;

                                    } else {
                                        $total_amount = 0;
                                    }
                                    echo number_format($total_amount);

                                    $group_total[$month] += $total_amount;
                                    $gl_total[$month] += $total_amount;
                                    ?>
                                </td>
                            <?php endforeach; ?>

                        </tr>
                    <?php endforeach; ?>
                    <!--Gl Total -->
                    <tr>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;"> Sub Total</td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;"></td>
                        <?php foreach ($months as $key => $month): ?>
                            <td style="text-align:center;border-top:1px solid black;border-bottom:1px solid black;">
                                <?php
                                echo number_format($gl_total[$month]);
                                $gl_total[$month] = 0;
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <!--Gl Total -->

                    <!--Group Total -->
                    <tr>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;background-color:gray;color:white;"> Total</td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:gray"></td>
                        <?php foreach ($months as $key => $month): ?>
                            <td style="text-align:center;border-top:1px solid black;border-bottom:1px solid black;background-color:gray;color:white;">
                                <?php
                                echo number_format($group_total[$month]);
                                $group_total[$month] = 0;
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <!--Group Total -->

                    <!-- Group  -->
                <?php endforeach; ?>
            </tbody>

        </table>
    <?php
        return ob_get_clean();
    }

    private function getHtmlTable_balance_sheet_annexures_notes_report_gl_pdf_date($sub_gl_data, $from_date, $to_date, $old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id)
    {
        function getValueForKey($key, $old_ids)
        {
            // Check if the key exists in the array
            if (array_key_exists($key, $old_ids)) {
                // Return the corresponding value
                return $old_ids[$key];
            } else {
                // Key not found
                return "Key not found";
            }
        }

        $get_department_old_ids = DB::table('acc_department')->where('department_code', $r_department_id)->first();
        $department_old_ids = [];
        if ($get_department_old_ids) {
            for ($i = 1; $i <= 9; $i++) {
                $column_name = "old_departments_id" . $i;
                if ($get_department_old_ids->$column_name) {
                    $department_old_ids[] = $get_department_old_ids->$column_name;
                }
            }
        }

        $r_department_old_ids = implode(',', $department_old_ids);

        // GET FACULTIES OLD IDS
        $get_faculty_old_ids = DB::table('acc_faculties')->where('faculty_code', $r_faculty_id)->first();
        $old_faculty_ids = [];
        if ($get_faculty_old_ids) {
            for ($i = 1; $i <= 6; $i++) {
                $column_name = "old_faculty_id" . $i;
                if ($get_faculty_old_ids->$column_name) {
                    $old_faculty_ids[] = $get_faculty_old_ids->$column_name;
                }
            }
        }

        // GET FACULTIES OLD IDS

        // GET Project OLD IDS
        $get_project_old_ids = DB::table('acc_operating_units')->where('project_code', $r_project_id)->first();
        $old_project_ids = [];
        if ($get_project_old_ids) {
            $old_project_ids[] = $get_project_old_ids->old_project_id;
        }

        $get_group_acc_data = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->select('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
            ->where('acc_gl_accounts.report_class', 'HUBSA0001')
            ->groupBy('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
            ->get();

        ob_start();
    ?>
        <table>

            <tbody>

                <?php

                $group_total = 0;
                $gl_total = 0;

                // Group Account 

                foreach ($get_group_acc_data as $item1): ?>
                    <tr>
                        <td style="color:red;text-align:left;width:250px;"><?php echo $item1->group_acc; ?></td>
                        <td style="width:1px;"></td>
                        <td style="text-align:left;"></td>
                    </tr>
                    <?php $get_gl_acc_data = DB::table('acc_gl_accounts')
                        ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                        ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                        ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                        ->select('acc_gl_accounts.gl_acc_code')
                        ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
                        ->where('acc_gl_accounts.report_class', 'HUBSA0001')
                        ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
                        ->groupBy('acc_gl_accounts.gl_acc_code')
                        ->get();
                    ?>

                    <!-- Gl  -->
                    <?php
                    foreach ($get_gl_acc_data as $item2):
                        // $cms_old_ids = getValueForKey($item2->gl_acc_code, $old_ids);
                        $get_cms_old_ids = User::get_cms_old_ids_by_gl($item2->gl_acc_code);
                        if (!empty($get_cms_old_ids)) {
                            $cms_old_ids = implode(',', $get_cms_old_ids);
                        } else {
                            $cms_old_ids = "";
                        }
                        $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                            ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                            ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                            ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                            ->select('acc_head_of_accounts.head_acc as main_acc_type', 'acc_head_of_acc_type.head_of_acc_type as main_account_title', 'acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                            ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                            ->first(); ?>
                        <tr>
                            <td style="text-align:left;width:300px;color:blue;"><?php echo $item2->gl_acc; ?></td>
                            <td></td>

                            <!-- Year  -->

                            <td style="width:200px;text-align:right;">
                                <?php
                                if (!empty($cms_old_ids)) {

                                    if ($cms_old_ids != "vendor") {

                                        if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                            $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                            FROM transactions_drcr_ums
                                            WHERE detail_account_id IN ($cms_old_ids)
                                            AND (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('" . implode(',', $old_project_ids) . "',0)=0)
                                            AND (faculty_id in ('" . implode(',', $old_faculty_ids) . "') or nvl('" . implode(',', $old_faculty_ids) . "',0)=0)
                                            AND (department_id in ('" . implode(',', $department_old_ids) . "') or nvl('" . implode(',', $department_old_ids) . "',0)=0)
                                            AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_date . "'");
                                        } else {
                                            $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                                            FROM transactions_drcr_ums
                                            WHERE detail_account_id IN ($cms_old_ids)
                                            AND (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('" . implode(',', $old_project_ids) . "',0)=0)
                                            AND (faculty_id in ('" . implode(',', $old_faculty_ids) . "') or nvl('" . implode(',', $old_faculty_ids) . "',0)=0)
                                            AND (department_id in ('" . implode(',', $department_old_ids) . "') or nvl('" . implode(',', $department_old_ids) . "',0)=0)
                                            AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_date . "'");
                                        }
                                    } else {
                                        $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                        FROM transactions_drcr_ums
                                        WHERE detail_account_id IN (SELECT id FROM acc_vendor_profile)
                                        AND (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('" . implode(',', $old_project_ids) . "',0)=0)
                                        AND (faculty_id in ('" . implode(',', $old_faculty_ids) . "') or nvl('" . implode(',', $old_faculty_ids) . "',0)=0)
                                        AND (department_id in ('" . implode(',', $department_old_ids) . "') or nvl('" . implode(',', $department_old_ids) . "',0)=0)
                                        AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_date . "'");
                                    }
                                    $total_amount = $total_show[0]->balance;
                                    // $total_amount=1;

                                } else {
                                    $total_amount = 0;
                                }
                                echo number_format($total_amount);

                                $group_total += $total_amount;
                                $gl_total += $total_amount;
                                ?>
                            </td>

                        </tr>
                        <!-- Year  -->
                    <?php endforeach; ?>
                    <!--Gl Total -->
                    <tr>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;background-color:#03a9f3"> Sub Total</td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:#03a9f3"></td>
                        <td style="width:205px;text-align:right;border-top:1px solid black;border-bottom:1px solid black;background-color:#03a9f3">
                            <?php
                            echo number_format($gl_total);
                            $gl_total = 0;
                            ?>
                        </td>
                    </tr>
                    <!--Gl Total -->

                    <!--Group Total -->
                    <tr>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;background-color:#00c292;color:white;"> Total</td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:#00c292"></td>
                        <td style="width:205px;text-align:right;border-top:1px solid black;border-bottom:1px solid black;background-color:#00c292;color:white;">
                            <?php
                            echo number_format($group_total);
                            $group_total = 0;
                            ?>
                        </td>
                    </tr>
                    <!--Group Total -->

                    <!-- Group  -->
                <?php endforeach; ?>
            </tbody>

        </table>
    <?php
        return ob_get_clean();
    }

    //   ***Balance Sheet GL PDF End***
    //  Sub Gl PDF Start
    public function balance_sheet_annexures_notes_report_sub_gl_pdf(Request $request)
    {
        $r_pdf_report_from_year = $request->pdf_report_from_year;
        $r_pdf_report_to_year = $request->pdf_report_to_year;
        $r_pdf_report_from_month = $request->pdf_report_from_month;
        $r_pdf_report_to_month = $request->pdf_report_to_month;
        $r_pdf_report_from_date = $request->pdf_report_from_date;
        $r_pdf_report_to_date = $request->pdf_report_to_date;
        $r_project_id = $request->pdf_report_project_id;
        $r_faculty_id = $request->pdf_report_faculty_id;
        $r_institute_id = $request->pdf_report_institute_id;
        $r_department_id = $request->pdf_report_department_id;

        if (isset($request->pdf_report_from_date) && isset($request->pdf_report_to_date)) {
            $from_year = null;
            $to_year = null;
            $from_month = null;
            $to_month = null;
            $from_date = date('Y-m-d', strtotime($request->pdf_report_from_date));
            $to_date = date('Y-m-d', strtotime($request->pdf_report_to_date));
        } else {
            $from_date = null;
            $to_date = null;
        }

        if (isset($request->pdf_report_from_month) && isset($request->pdf_report_to_month)) {
            $from_year = null;
            $to_year = null;
            $from_date = null;
            $to_date = null;
            $from_month = date('Y-m', strtotime($request->pdf_report_from_month)) . '-01';
            $to_month = date('Y-m', strtotime($request->pdf_report_to_month)) . '-01';
            $months = $this->getMonthsBetween($request->pdf_report_from_month, $request->pdf_report_to_month);
        } else {
            $from_month = null;
            $to_month = null;
        }

        if (isset($request->pdf_report_from_year) && isset($request->pdf_report_to_year)) {
            $from_month = null;
            $to_month = null;
            $from_date = null;
            $to_date = null;
            $from_year = $request->pdf_report_from_year;
            $to_year = $request->pdf_report_to_year;
        } else {
            $from_year = null;
            $to_year = null;
        }

        $get_project_old_ids = DB::table('acc_operating_units')->where('project_code', $request->pdf_report_project_id)->first();

        // (select project from projects where project_id = a.project_id) project,
        // and (FACULTY_id=:p700_FACULTY_id or nvl(:p700_FACULTY_id,0)=0)

        $get_annexure_gl_accounts = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->select(
                'acc_group_accounts.group_acc',
                'acc_gl_accounts.gl_acc_code',
                'acc_gl_accounts.gl_acc',
                'acc_sub_gl_accounts.sub_gl_acc_code',
                DB::raw('JSON_ARRAY(' . implode(',', array_map(function ($i) {
                    return 'acc_sub_gl_accounts.old_gl_id' . $i;
                }, range(1, 17))) . ') as old_gl_ids')
            )
            ->where('acc_gl_accounts.report_class', 'HUBSA0001')
            // ->whereIn('acc_group_accounts.assign_head_acc',[1,2,3])
            ->where('acc_gl_accounts.status', 'Active')
            ->get();

        $unique_glacccode_old_ids = [];
        $unique_sub_glacccode_old_ids = [];

        foreach ($get_annexure_gl_accounts as $key => $value) {
            $arr_data = str_replace(['[', ']'], '', $value->old_gl_ids);
            if ($arr_data != "") {
                $unique_glacccode_old_ids[$value->gl_acc_code][] = $arr_data;
            }
        }

        $old_ids = [];

        foreach ($unique_glacccode_old_ids as $key => $value) {
            $old_ids[$key] = implode(',', $value);
        }

        // Sub Gl

        foreach ($get_annexure_gl_accounts as $key => $value) {
            $arr_data = str_replace(['[', ']'], '', $value->old_gl_ids);
            if ($arr_data != "") {
                $unique_sub_glacccode_old_ids[$value->sub_gl_acc_code][] = $arr_data;
            }
        }

        $sub_gl_old_ids = [];

        foreach ($unique_sub_glacccode_old_ids as $key => $value) {
            $sub_gl_old_ids[$key] = implode(',', $value);
        }

        $pageSize = 5;
        $totalRecords = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->where('acc_gl_accounts.report_class', 'HUBSA0001')
            ->where('acc_gl_accounts.status', 'Active')
            ->groupBy('acc_gl_accounts.gl_acc_code')
            ->count();

        $pages = ceil($totalRecords / $pageSize);
        $data = [];
        $sub_gl_data = [];

        //***SET HEADER***
        $userprofile = session()->get('userinfo');
        $login_username = $userprofile->emp_name;
        $data = [];

        if (isset($get_project_old_ids)) {
            $project_name_title = $get_project_old_ids->project_name;
        } else {
            $project_name_title = "HAMDARD UNIVERSITY";
        }

        // Sub Gl Year Start
        if ($from_year != null && $to_year != null) {

            $years = range($r_pdf_report_from_year, $r_pdf_report_to_year);
            PDF::setHeaderCallback(function ($pdf) use ($r_pdf_report_from_year, $r_pdf_report_to_year, $years, $login_username, $project_name_title) {

                PDF::SetFont('times', '', 9);
                PDF::Text(226, 20, "From The Desk Of");
                PDF::SetFont('times', 'B', 9);
                PDF::Text(250, 20, $login_username);
                // Set font
                $userutl = public_path("/assets/images/payslip-logo.jpg");
                PDF::Image($userutl, 85, 0, 25, 25, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
                PDF::SetXY(0, 0);

                PDF::SetFont('times', '', 18);
                PDF::Text(109, 6, $project_name_title);

                PDF::SetFont('times', '', 13);
                PDF::Text(75, 20, "BALANCE SHEET ANNEXURES / NOTES (AS PER SUB GL)");
                PDF::line(75, 26, 196, 26);

                PDF::SetFont('times', 'B', 10);
                PDF::Text(109, 28, "Period From " . $r_pdf_report_from_year . " To " . $r_pdf_report_to_year . "");
                PDF::SetFont('times', '', 9);
                PDF::Text(265, 6, " " . date('D d M Y') . "");

                PDF::SetFont('times', '', 9);
                PDF::Text(270, 10, "(" . date('h:m a') . ")");
                PDF::SetFont('times', '', 10);
                $tbl = '<table>
                <tr>
                <th style="text-align:left;color:red;width:250px;border-bottom:1px solid black;">Group Account/<span style="color:blue;">Gl Account</span>/ <span style="color:green;">Sub Gl Account</span></th>
                <th style="text-align:left;color:blue;border-bottom:1px solid black;"></th>
                <th style="text-align:left;color:green;border-bottom:1px solid black;"></th>
                ';
                foreach ($years as $year) {
                    $tbl .= '<th style="text-align:left;border-bottom:1px solid black;">' . $year . '</th>';
                }

                $tbl .= '</tr></table>';

                $pdf->SetXY(5, 60);
                $pdf->writeHTMLCell(295, 0, 1, 35, $tbl, 0, 0, 0, true, 'C', true);
                $pdf->SetY(-500);
                $pdf->SetFont('helvetica', 'I', 8);
                PDF::Cell(560, 8, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
            });
            // Sub Gl Year End
        } elseif ($from_month != null && $to_month != null) {
            // Sub Gl Month Start
            PDF::setHeaderCallback(function ($pdf) use ($r_pdf_report_from_month, $r_pdf_report_to_month, $months, $login_username, $project_name_title) {

                PDF::SetFont('times', '', 9);
                PDF::Text(226, 20, "From The Desk Of");
                PDF::SetFont('times', 'B', 9);
                PDF::Text(250, 20, $login_username);

                // Set font
                $userutl = public_path("/assets/images/payslip-logo.jpg");
                PDF::Image($userutl, 85, 0, 25, 25, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
                PDF::SetXY(0, 0);

                PDF::SetFont('times', '', 18);
                PDF::Text(109, 6, $project_name_title);

                PDF::SetFont('times', '', 13);
                PDF::Text(75, 20, "BALANCE SHEET ANNEXURES / NOTES (AS PER SUB GL)");
                PDF::line(75, 26, 196, 26);

                PDF::SetFont('times', 'B', 10);
                PDF::Text(109, 28, "Period From " . date('F-Y', strtotime($r_pdf_report_from_month)) . " To " . date('F-Y', strtotime($r_pdf_report_to_month)) . "");
                PDF::SetFont('times', '', 9);
                PDF::Text(265, 6, " " . date('D d M Y') . "");

                PDF::SetFont('times', '', 9);
                PDF::Text(270, 10, "(" . date('h:m a') . ")");
                PDF::SetFont('times', '', 10);
                $tbl = '<table>
                <tr>  
                <th style="text-align:left;color:red;width:250px;border-bottom:1px solid black;">Group Account/<span style="color:blue;">Gl Account</span>/ <span style="color:green;">Sub Gl Account</span></th>
                <th style="text-align:left;color:blue;border-bottom:1px solid black;width:5px;"></th>
                <th style="text-align:left;color:green;border-bottom:1px solid black;width:1px;"></th>
                ';

                foreach ($months as $month) {
                    $tbl .= '<th style="text-align:center;border-bottom:1px solid black;">' . date('F-Y', strtotime($month)) . '</th>';
                }
                $tbl .= '</tr></table>';

                $pdf->SetXY(5, 60);
                $pdf->writeHTMLCell(295, 0, 1, 35, $tbl, 0, 0, 0, true, 'C', true);
                $pdf->SetY(-500);
                $pdf->SetFont('helvetica', 'I', 8);
                PDF::Cell(560, 8, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
            });
            // Sub Gl Month End
        } elseif ($from_date != null && $to_date != null) {
            // Sub Gl Date Start
            PDF::setHeaderCallback(function ($pdf) use ($from_date, $to_date, $login_username, $project_name_title) {

                PDF::SetFont('times', '', 9);
                PDF::Text(228, 20, "From The Desk Of");
                PDF::SetFont('times', 'B', 9);
                PDF::Text(255, 20, $login_username);

                // Set font
                $userutl = public_path("/assets/images/payslip-logo.jpg");
                PDF::Image($userutl, 85, 0, 25, 25, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
                PDF::SetXY(0, 0);

                PDF::SetFont('times', '', 18);
                PDF::Text(116, 9, $project_name_title);

                PDF::SetFont('times', '', 13);
                PDF::Text(90, 22, "BALANCE SHEET ANNEXURES / NOTES (AS PER SUB GL)");
                PDF::line(90, 28, 210, 28);

                PDF::SetFont('times', 'B', 10);
                PDF::Text(115, 29, "Period From " . date('d-F-Y', strtotime($from_date)) . " To " . date('d-F-Y', strtotime($to_date)) . "");
                PDF::SetFont('times', '', 9);
                PDF::Text(265, 6, " " . date('D d M Y') . "");

                PDF::SetFont('times', '', 9);
                PDF::Text(270, 10, "(" . date('h:m a') . ")");
                PDF::SetFont('times', '', 10);

                $tbl = '<table>
                <tr>
                    <th style="text-align:left;color:red;width:250px;border-bottom:1px solid black;"> Group Account / <span style="color:blue;">Gl Account </span>/ <span style="color:green;">Sub Gl Account</span></th>
                    <th style="text-align:left;color:blue;border-bottom:1px solid black;width:160px;"></th>
                    <th style="text-align:left;color:green;border-bottom:1px solid black;width:1px;"></th>
                ';

                $tbl .= '<th style="text-align:right;border-bottom:1px solid black;"></th>';
                //$tbl .= '<th style="text-align:right;border-bottom:1px solid black;width:290px;">' . date('d-F-Y', strtotime($from_date)) . ' To ' . date('d-F-Y', strtotime($to_date)) . '</th>';
                $tbl .= '</tr></table>';

                $pdf->SetXY(5, 60);
                $pdf->writeHTMLCell(190, 0, 65, 35, $tbl, 0, 0, 0, true, 'C', true);
                $pdf->SetY(-500);
                $pdf->SetFont('helvetica', 'I', 8);
                PDF::Cell(560, 8, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
            });
            // Sub Gl Date End
        } else {
            # code...
        }

        //***SET Footer***
        // PDF::setFooterCallback(function($pdf) {

        //     // Position at 15 mm from bottom
        //     $pdf->SetY(-15);
        //     // Set font
        //     $pdf->SetFont('helvetica', 'I', 8);
        //     // Page number
        //     $style28 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(5, 285, 40, 285, $style28);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(11, 287, "Checked By");

        //     $style29 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(65, 285, 100, 285, $style29);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(73, 287, "Prepared By");

        //     $style31 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(125, 285, 160, 285, $style31);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(135, 287, "Verified By");

        //     $style16 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(175, 285, 209, 285, $style16);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(190, 287, "Auditor");

        // });

        //AR
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('BALANCE SHEET ANNEXURES / NOTES Report');
        PDF::SetSubject('BALANCE SHEET ANNEXURES / NOTES Report');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        PDF::setPageOrientation('L');

        // Disable auto page breaks
        // PDF::SetAutoPageBreak(false, 0);

        // Set margins
        PDF::SetMargins(0, 45, 0);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, 1);
        // PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        PDF::AddPage();

        PDF::SetFont('times', '', 9);
        if ($from_year != null && $to_year != null) {
            // Sub Gl Year Start
            $tbl = $this->getHtmlTable_balance_sheet_annexures_notes_report_sub_gl_pdf_year($sub_gl_data, $r_pdf_report_from_year, $r_pdf_report_to_year, $sub_gl_old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id);
            PDF::writeHTMLCell(309, 0, 0, 45, $tbl, 0, 0, 0, true, 'C', true);
            PDF::Output('BALANCE-SHEET-ANNEXURES-NOTES-Report' . $r_pdf_report_from_year . 'To' . $r_pdf_report_to_year . '.pdf', 'I');
            // Sub Gl Year End
        } elseif ($from_month != null && $to_month != null) {
            // Sub Gl Month Start
            $tbl = $this->getHtmlTable_balance_sheet_annexures_notes_report_sub_gl_pdf_month($sub_gl_data, $from_month, $to_month, $sub_gl_old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id);
            PDF::writeHTMLCell(309, 0, 0, 45, $tbl, 0, 0, 0, true, 'C', true);
            PDF::Output('BALANCE-SHEET-ANNEXURES-NOTES-Report' . date('F-Y', strtotime($from_month)) . 'To' . date('F-Y', strtotime($to_month)) . '.pdf', 'I');
            // Sub Gl Month End
        } elseif ($from_date != null && $to_date != null) {
            // Sub Gl Date Start
            $tbl = $this->getHtmlTable_balance_sheet_annexures_notes_report_sub_gl_pdf_date($sub_gl_data, $from_date, $to_date, $sub_gl_old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id);
            PDF::writeHTMLCell(0, 0, 54, 45, $tbl, 0, 0, 0, true, 'C', true);
            PDF::Output('BALANCE-SHEET-ANNEXURES-NOTES-Report' . date('d-F-Y', strtotime($from_date)) . 'To' . date('d-F-Y', strtotime($to_date)) . '.pdf', 'I');
            // Sub Gl Date End
        } else {
        }
    }

    private function getHtmlTable_balance_sheet_annexures_notes_report_sub_gl_pdf_year($sub_gl_data, $r_pdf_report_from_year, $r_pdf_report_to_year, $sub_gl_old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id)
    {
        function getValueForKey($key, $old_ids)
        {
            // Check if the key exists in the array
            if (array_key_exists($key, $old_ids)) {
                // Return the corresponding value
                return $old_ids[$key];
            } else {
                // Key not found
                return "Key not found";
            }
        }

        $years = range($r_pdf_report_from_year, $r_pdf_report_to_year);
        $get_group_acc_data = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->select('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
            ->where('acc_gl_accounts.report_class', 'HUBSA0001')
            ->where('acc_gl_accounts.status', 'Active')
            ->groupBy('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
            ->get();

        ob_start();
    ?>
        <table>

            <tbody>

                <?php
                $group_total = [];
                $gl_total = [];
                foreach ($years as $key => $year) {
                    $group_total[$year] = 0;
                    $gl_total[$year] = 0;
                }

                // Group Account 

                foreach ($get_group_acc_data as $item1): ?>
                    <tr>
                        <td style="color:red;text-align:left;width:220px;"><?php echo $item1->group_acc; ?></td>
                        <td></td>
                        <td></td>
                        <?php foreach ($years as $year): ?>
                            <td style="text-align:left;"></td>
                        <?php endforeach; ?>
                    </tr>

                    <?php $get_gl_acc_data = DB::table('acc_gl_accounts')
                        ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                        ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                        ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                        ->select('acc_gl_accounts.gl_acc_code')
                        ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
                        ->where('acc_gl_accounts.report_class', 'HUBSA0001')
                        ->where('acc_gl_accounts.status', 'Active')
                        ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
                        ->groupBy('acc_gl_accounts.gl_acc_code')
                        ->get();
                    ?>

                    <!-- Gl  -->
                    <?php
                    foreach ($get_gl_acc_data as $item2): ?>
                        <tr>
                            <td style="color:blue;width:220px;text-align:left;"><?php echo $item2->gl_acc; ?></td>
                            <td></td>
                            <td></td>
                            <?php foreach ($years as $year): ?>
                                <td style="text-align:left;"></td>
                            <?php endforeach; ?>
                        </tr>

                        <!-- Sub Gl  -->
                        <?php

                        $get_sub_gl = DB::table('acc_sub_gl_accounts')->where(['gl_acc' => $item2->gl_acc_code])->get();
                        ?>

                        <?php
                        foreach ($get_sub_gl as $item3):

                            // $cms_old_ids = getValueForKey($item3->sub_gl_acc_code, $sub_gl_old_ids);
                            $get_cms_old_ids = User::get_cms_old_ids_by_subgl($item3->sub_gl_acc_code);

                            if (!empty($get_cms_old_ids)) {
                                $cms_old_ids = implode(',', $get_cms_old_ids);
                            } else {
                                $cms_old_ids = "";
                            }

                            $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                                ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                                ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                                ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                                ->select('acc_head_of_accounts.head_acc as main_acc_type', 'acc_head_of_acc_type.head_of_acc_type as main_account_title', 'acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                                ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                                ->first(); ?>
                            <tr>
                                <td style="width:220px;text-align:left;">
                                    <span style="color:green;"><?php echo '(' . $item3->sub_gl_acc_code . ') '; ?> </span>
                                    <?php echo $item3->sub_gl_acc; ?>
                                </td>
                                <td></td>
                                <td style="text-align:left;">
                                </td>
                                <!-- Year  -->
                                <?php foreach ($years as $key => $year): ?>
                                    <td style="text-align:left;">
                                        <?php
                                        if (!empty($cms_old_ids)) {
                                            if ($cms_old_ids != "vendor") {

                                                if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                                    $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                                    FROM transactions_drcr_ums
                                                    WHERE detail_account_id IN ($cms_old_ids)
                                                    AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                                    AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                                    AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                                    AND TRUNC(transaction_date) BETWEEN
                                                    '1992-01-01'
                                                    AND
                                                    (SELECT month_range_to
                                                    FROM acc_financialyear_month_range 
                                                    WHERE financial_year_code = ?)", [$year]);
                                                } else {
                                                    $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                                                    FROM transactions_drcr_ums
                                                    WHERE detail_account_id IN ($cms_old_ids)
                                                    AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                                    AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                                    AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                                    AND TRUNC(transaction_date) BETWEEN
                                                    '1992-01-01'
                                                    AND
                                                    (SELECT month_range_to
                                                    FROM acc_financialyear_month_range 
                                                    WHERE financial_year_code = ?)", [$year]);
                                                }
                                            } else {
                                                $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                                FROM transactions_drcr_ums
                                                WHERE detail_account_id IN (SELECT id FROM acc_vendor_profile)
                                                AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                                AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                                AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                                AND TRUNC(transaction_date) BETWEEN
                                                '1992-01-01'
                                                AND
                                                (SELECT month_range_to
                                                FROM acc_financialyear_month_range 
                                                WHERE financial_year_code = ?)", [$year]);
                                            }
                                            $total_amount = $total_show[0]->balance;
                                            // $total_amount=1;

                                        } else {
                                            $total_amount = 0;
                                        }
                                        echo number_format($total_amount);

                                        $group_total[$year] += $total_amount;
                                        $gl_total[$year] += $total_amount;
                                        ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                            <!-- Year  -->
                            <!-- Sub Gl  -->
                        <?php endforeach; ?>
                        <!--Gl Total -->
                        <tr>
                            <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;">Sub Total</td>
                            <td style="border-top:1px solid black;border-bottom:1px solid black;"></td>
                            <td style="border-top:1px solid black;border-bottom:1px solid black;"></td>
                            <?php foreach ($years as $key => $year): ?>
                                <td style="text-align:left;border-top:1px solid black;border-bottom:1px solid black;">
                                    <?php
                                    echo number_format($gl_total[$year]);
                                    $gl_total[$year] = 0;
                                    ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                        <!--Gl Total -->
                        <!-- Gl  -->
                    <?php endforeach; ?>

                    <!--Group Total -->
                    <tr>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;background-color:gray;color:white;"> Total</td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:gray"></td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:gray"></td>
                        <?php foreach ($years as $key => $year): ?>
                            <td style="text-align:left;border-top:1px solid black;border-bottom:1px solid black;background-color:gray;color:white;">
                                <?php
                                echo number_format($group_total[$year]);
                                $group_total[$year] = 0;
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <!--Group Total -->

                    <!-- Group  -->
                <?php endforeach; ?>
            </tbody>

        </table>
    <?php
        return ob_get_clean();
    }

    private function getHtmlTable_balance_sheet_annexures_notes_report_sub_gl_pdf_month($sub_gl_data, $from_month, $to_month, $sub_gl_old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id)
    {
        function getValueForKey($key, $old_ids)
        {
            // Check if the key exists in the array
            if (array_key_exists($key, $old_ids)) {
                // Return the corresponding value
                return $old_ids[$key];
            } else {
                // Key not found
                return "Key not found";
            }
        }

        $months = $this->getMonthsBetween($from_month, $to_month);
        $get_group_acc_data = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->select('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
            ->where('acc_gl_accounts.report_class', 'HUBSA0001')
            ->where('acc_gl_accounts.status', 'Active')
            ->groupBy('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
            ->get();

        ob_start();
    ?>
        <table>

            <tbody>

                <?php
                $group_total = [];
                $gl_total = [];
                foreach ($months as $month) {
                    $group_total[$month] = 0;
                    $gl_total[$month] = 0;
                }

                // Group Account 

                foreach ($get_group_acc_data as $item1): ?>
                    <tr>
                        <td style="color:red;text-align:left;width:220px;"><?php echo $item1->group_acc; ?></td>
                        <td style="width:5px;"></td>
                        <td style="width:1px;"></td>
                        <?php foreach ($months as $month): ?>
                            <td style="text-align:left;"></td>
                        <?php endforeach; ?>
                    </tr>

                    <?php $get_gl_acc_data = DB::table('acc_gl_accounts')
                        ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                        ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                        ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                        ->select('acc_gl_accounts.gl_acc_code')
                        ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
                        ->where('acc_gl_accounts.report_class', 'HUBSA0001')
                        ->where('acc_gl_accounts.status', 'Active')
                        ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
                        ->groupBy('acc_gl_accounts.gl_acc_code')
                        ->get();
                    ?>

                    <!-- Gl  -->
                    <?php
                    foreach ($get_gl_acc_data as $item2): ?>
                        <tr>
                            <td style="text-align:left;width:220px;color:blue;"><?php echo $item2->gl_acc; ?></td>
                            <td></td>
                            <td></td>
                            <?php foreach ($months as $month): ?>
                                <td style="text-align:left;"></td>
                            <?php endforeach; ?>
                        </tr>

                        <!-- Sub Gl  -->
                        <?php

                        $get_sub_gl = DB::table('acc_sub_gl_accounts')->where(['gl_acc' => $item2->gl_acc_code])->get();
                        ?>

                        <?php
                        foreach ($get_sub_gl as $item3):

                            // $cms_old_ids = getValueForKey($item3->sub_gl_acc_code, $sub_gl_old_ids);
                            $get_cms_old_ids = User::get_cms_old_ids_by_subgl($item3->sub_gl_acc_code);
                            if (!empty($get_cms_old_ids)) {
                                $cms_old_ids = implode(',', $get_cms_old_ids);
                            } else {
                                $cms_old_ids = "";
                            }

                            $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                                ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                                ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                                ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                                ->select('acc_head_of_accounts.head_acc as main_acc_type', 'acc_head_of_acc_type.head_of_acc_type as main_account_title', 'acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                                ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                                ->first(); ?>
                            <tr>
                                <td style="text-align:left;width:220px;">
                                    <span style="color:green;"><?php echo '(' . $item3->sub_gl_acc_code . ') '; ?> </span>
                                    <?php echo $item3->sub_gl_acc; ?>
                                </td>
                                <td></td>
                                <td></td>

                                <!-- Year  -->

                                <?php foreach ($months as $key => $month): ?>
                                    <td style="text-align:center;">
                                        <?php
                                        if (!empty($cms_old_ids)) {
                                            if ($cms_old_ids != "vendor") {

                                                if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                                    $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                                    FROM transactions_drcr_ums
                                                    WHERE detail_account_id IN ($cms_old_ids)
                                                    AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                                    AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                                    AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                                    AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_month . "'");
                                                } else {
                                                    $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                                                    FROM transactions_drcr_ums
                                                    WHERE detail_account_id IN ($cms_old_ids)
                                                    AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                                    AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                                    AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                                    AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_month . "'");
                                                }
                                            } else {
                                                $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                                FROM transactions_drcr_ums
                                                WHERE detail_account_id IN (SELECT id FROM acc_vendor_profile)
                                                AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                                AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                                AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                                AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_month . "'");
                                            }
                                            $total_amount = $total_show[0]->balance;
                                            // $total_amount=1;

                                        } else {
                                            $total_amount = 0;
                                        }
                                        echo number_format($total_amount);

                                        $group_total[$month] += $total_amount;
                                        $gl_total[$month] += $total_amount;
                                        ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                            <!-- Year  -->
                            <!-- Sub Gl  -->
                        <?php endforeach; ?>
                        <!--Gl Total -->
                        <tr>
                            <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;">Sub Total</td>
                            <td style="border-top:1px solid black;border-bottom:1px solid black;"></td>
                            <td style="border-top:1px solid black;border-bottom:1px solid black;"></td>
                            <?php foreach ($months as $key => $month): ?>
                                <td style="text-align:center;border-top:1px solid black;border-bottom:1px solid black;">
                                    <?php
                                    echo number_format($gl_total[$month]);
                                    $gl_total[$month] = 0;
                                    ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                        <!--Gl Total -->
                        <!-- Gl  -->
                    <?php endforeach; ?>

                    <!--Group Total -->
                    <tr>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;background-color:gray;color:white;"> Total</td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:gray"></td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:gray"></td>
                        <?php foreach ($months as $key => $month): ?>
                            <td style="text-align:center;border-top:1px solid black;border-bottom:1px solid black;background-color:gray;color:white;">
                                <?php
                                echo number_format($group_total[$month]);
                                $group_total[$month] = 0;
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <!--Group Total -->

                    <!-- Group  -->
                <?php endforeach; ?>
            </tbody>

        </table>
    <?php
        return ob_get_clean();
    }

    private function getHtmlTable_balance_sheet_annexures_notes_report_sub_gl_pdf_date($sub_gl_data, $from_date, $to_date, $sub_gl_old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id)
    {
        function getValueForKey($key, $old_ids)
        {
            // Check if the key exists in the array
            if (array_key_exists($key, $old_ids)) {
                // Return the corresponding value
                return $old_ids[$key];
            } else {
                // Key not found
                return "Key not found";
            }
        }

        $get_group_acc_data = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->select('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
            ->where('acc_gl_accounts.report_class', 'HUBSA0001')
            ->where('acc_gl_accounts.status', 'Active')
            ->groupBy('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
            ->get();

        ob_start();
    ?>
        <table>

            <tbody>

                <?php

                $group_total = 0;
                $gl_total = 0;

                // Group Account 

                foreach ($get_group_acc_data as $item1): ?>
                    <tr>
                        <td style="color:red;text-align:left;width:220px;"><?php echo $item1->group_acc; ?></td>
                        <td style="width:80px;"></td>
                        <td style="width:1px;"></td>
                        <td style="text-align:left;"><?php date('d-F-Y', strtotime($from_date)) . 'To' . date('d-F-Y', strtotime($to_date)) ?></td>
                    </tr>

                    <?php $get_gl_acc_data = DB::table('acc_gl_accounts')
                        ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                        ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                        ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                        ->select('acc_gl_accounts.gl_acc_code')
                        ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
                        ->where('acc_gl_accounts.report_class', 'HUBSA0001')
                        ->where('acc_gl_accounts.status', 'Active')
                        ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
                        ->groupBy('acc_gl_accounts.gl_acc_code')
                        ->get();
                    ?>

                    <!-- Gl  -->
                    <?php
                    foreach ($get_gl_acc_data as $item2): ?>
                        <tr>
                            <td style="text-align:left;width:auto;padding:5px;border-radius:5px;"><span style="color: #fff;background-color: blue;"> <?php echo $item2->gl_acc; ?> </span></td>
                            <td></td>
                            <td></td>
                            <td style="text-align:left;"></td>
                        </tr>

                        <!-- Sub Gl  -->
                        <?php

                        $get_sub_gl = DB::table('acc_sub_gl_accounts')->where(['gl_acc' => $item2->gl_acc_code])->get();
                        ?>

                        <?php
                        foreach ($get_sub_gl as $item3):

                            // $cms_old_ids = getValueForKey($item3->sub_gl_acc_code, $sub_gl_old_ids);
                            $get_cms_old_ids = User::get_cms_old_ids_by_subgl($item3->sub_gl_acc_code);
                            if (!empty($get_cms_old_ids)) {
                                $cms_old_ids = implode(',', $get_cms_old_ids);
                            } else {
                                $cms_old_ids = "";
                            }

                            $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                                ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                                ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                                ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                                ->select('acc_head_of_accounts.head_acc as main_acc_type', 'acc_head_of_acc_type.head_of_acc_type as main_account_title', 'acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                                ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                                ->first(); ?>
                            <tr>
                                <td style="text-align:left;width:450px;">
                                    <span style="color:green;"><?php echo '( ' . $item3->sub_gl_acc_code . ' ) '; ?></span>
                                    <?php echo $item3->sub_gl_acc; ?>
                                </td>
                                <td></td>
                                <td></td>

                                <!-- Month  -->

                                <td style="text-align:right;">
                                    <?php
                                    if (!empty($cms_old_ids)) {

                                        if ($cms_old_ids != "vendor") {
                                            if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                                $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                            FROM transactions_drcr_ums
                                            WHERE detail_account_id IN ($cms_old_ids)
                                            AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                            AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                            AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                            AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_date . "'");
                                            } else {
                                                $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                                            FROM transactions_drcr_ums
                                            WHERE detail_account_id IN ($cms_old_ids)
                                            AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                            AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                            AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                            AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_date . "'");
                                            }
                                        } else {
                                            $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                            FROM transactions_drcr_ums
                                            WHERE detail_account_id IN (SELECT id FROM acc_vendor_profile)
                                            AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                            AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                            AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                            AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_date . "'");
                                        }
                                        $total_amount = $total_show[0]->balance;
                                        // $total_amount=1;

                                    } else {
                                        $total_amount = 0;
                                    }
                                    // $total_amount = 0;
                                    echo number_format($total_amount);

                                    $group_total += $total_amount;
                                    $gl_total += $total_amount;
                                    ?>
                                </td>

                            </tr>
                            <!-- Year  -->
                            <!-- Sub Gl  -->
                        <?php endforeach; ?>
                        <!--Gl Total -->
                        <tr>
                            <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;background-color:#00C292;color:#fff;padding:10px !important;"> Sub Total</td>
                            <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:#00C292;"></td>
                            <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:#00C292;"></td>
                            <td style="text-align:right;border-top:1px solid black;border-bottom:1px solid black;background-color:#00C292;">
                                <?php
                                echo number_format($gl_total);
                                $gl_total = 0;
                                ?>
                            </td>

                        </tr>
                        <!--Gl Total -->
                        <!-- Gl  -->
                    <?php endforeach; ?>

                    <!--Group Total -->
                    <tr>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;background-color:#03a9f3;color:white;"> Total</td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:#03a9f3"></td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:#03a9f3"></td>
                        <td style="text-align:right;border-top:1px solid black;border-bottom:1px solid black;background-color:#03a9f3;color:white;">
                            <?php
                            echo number_format($group_total);
                            $group_total = 0;
                            ?>
                        </td>
                    </tr>
                    <!--Group Total -->

                    <!-- Group  -->
                <?php endforeach; ?>
            </tbody>

        </table>
    <?php
        return ob_get_clean();
    }

    //Balance Sheet Sub Gl PDF End



    public function balance_sheet_annexures_notes_report_pdf(Request $request)
    {
        // $from_date=date('Y-m-d',strtotime($request->pdf_report_from_date));
        // $to_date=date('Y-m-d',strtotime($request->pdf_report_to_date));
        // $r_comp_code=$request->comp_code;
        $r_pdf_report_from_year = $request->pdf_report_from_year;
        $r_pdf_report_to_year = $request->pdf_report_to_year;
        $r_project_id = $request->pdf_report_project_id;
        $r_faculty_id = $request->pdf_report_faculty_id;
        $r_institute_id = $request->pdf_report_institute_id;
        $r_department_id = $request->pdf_report_department_id;

        $get_project_old_ids = DB::table('acc_operating_units')->where('project_code', $request->pdf_report_project_id)->first();

        // (select project from projects where project_id = a.project_id) project,
        // and (FACULTY_id=:p700_FACULTY_id or nvl(:p700_FACULTY_id,0)=0)
        $years = range($r_pdf_report_from_year, $r_pdf_report_to_year);

        $get_annexure_gl_accounts = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->select(
                'acc_group_accounts.group_acc',
                'acc_gl_accounts.gl_acc_code',
                'acc_gl_accounts.gl_acc',
                'acc_sub_gl_accounts.sub_gl_acc_code',
                DB::raw('JSON_ARRAY(' . implode(',', array_map(function ($i) {
                    return 'acc_sub_gl_accounts.old_gl_id' . $i;
                }, range(1, 17))) . ') as old_gl_ids')
            )
            ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
            ->whereIn('acc_group_accounts.assign_head_acc', [1, 2, 3])
            ->where('acc_gl_accounts.status', 'Active')
            ->get();

        $unique_glacccode_old_ids = [];
        $unique_sub_glacccode_old_ids = [];

        foreach ($get_annexure_gl_accounts as $key => $value) {
            $arr_data = str_replace(['[', ']'], '', $value->old_gl_ids);
            if ($arr_data != "") {
                $unique_glacccode_old_ids[$value->gl_acc_code][] = $arr_data;
            }
        }

        $old_ids = [];

        foreach ($unique_glacccode_old_ids as $key => $value) {
            $old_ids[$key] = implode(',', $value);
        }

        // Sub Gl

        foreach ($get_annexure_gl_accounts as $key => $value) {
            $arr_data = str_replace(['[', ']'], '', $value->old_gl_ids);
            if ($arr_data != "") {
                $unique_sub_glacccode_old_ids[$value->sub_gl_acc_code][] = $arr_data;
            }
        }

        $sub_gl_old_ids = [];

        foreach ($unique_sub_glacccode_old_ids as $key => $value) {
            $sub_gl_old_ids[$key] = implode(',', $value);
        }

        $pageSize = 5;
        $totalRecords = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
            ->whereIn('acc_group_accounts.assign_head_acc', [1, 2, 3])
            ->groupBy('acc_gl_accounts.gl_acc_code')
            ->count();

        //         $get_annexure_gl_accounts_dataget = DB::table('acc_gl_accounts')
        //     ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
        //     ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
        //     ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
        //     ->select('acc_gl_accounts.gl_acc_code')
        //     ->addSelect(DB::raw('MAX(acc_group_accounts.group_acc) as group_acc'))
        //     ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
        //     ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
        //     ->whereIn('acc_group_accounts.assign_head_acc',[1,2,3])
        //     
        //     ->groupBy('acc_gl_accounts.gl_acc_code')
        //    //  ->skip($offset)
        //    //  ->take($pageSize)
        //     ->get();
        //  dd($get_annexure_gl_accounts_dataget);

        $pages = ceil($totalRecords / $pageSize);
        $data = [];
        $sub_gl_data = [];
        // for ($page = 1; $page <= $pages; $page++) {
        // $offset = ($page - 1) * $pageSize;
        // ->skip($offset)
        // ->take($pageSize)
        // ->addSelect(DB::raw('MAX(acc_group_accounts.group_acc) as group_acc'))
        // ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
        // Output the result


        // }

        // " . (!empty($placeholders) ? " AND (department_id IN (" . $placeholders . "))" : "") . "

        // dd($data_list);
        // $data_list = [
        //     (object) [
        //         'sort_order' => 1,
        //         'detail_account_id' => 'ACC001',
        //         'account' => 'Dummy Account 1',
        //         'op_dr' => 1000,
        //         'op_cr' => 500,
        //         'dr' => 700,
        //         'cr' => 200,
        //     ],
        //     (object) [
        //         'sort_order' => 2,
        //         'detail_account_id' => 'ACC002',
        //         'account' => 'Dummy Account 2',
        //         'op_dr' => 800,
        //         'op_cr' => 300,
        //         'dr' => 400,
        //         'cr' => 600,
        //     ],
        // ];
        //Trial
        //Get Student Data
        //Get Student Data
        // set document information
        //AR

        //***SET HEADER***
        $userprofile = session()->get('userinfo');
        $login_username = $userprofile->emp_name;
        $data = [];

        if (isset($get_project_old_ids)) {
            $project_name_title = $get_project_old_ids->project_name;
        } else {
            $project_name_title = "HAMDARD UNIVERSITY";
        }

        PDF::setHeaderCallback(function ($pdf) use ($r_pdf_report_from_year, $r_pdf_report_to_year, $years, $login_username, $project_name_title) {

            PDF::SetFont('times', '', 9);
            PDF::Text(226, 20, "From the Desk of");
            PDF::SetFont('times', 'B', 9);
            PDF::Text(250, 20, $login_username);
            // Set font
            $userutl = public_path("/assets/images/payslip-logo.jpg");
            PDF::Image($userutl, 85, 0, 25, 25, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
            PDF::SetXY(0, 0);

            PDF::SetFont('times', '', 18);
            PDF::Text(109, 6, $project_name_title);

            // PDF::SetFont('times','', 15);
            // PDF::Text(123, 10, $get_project_old_ids->project_name);

            // PDF::SetFont('times','', 10);
            // PDF::Text(67, 14, "". $data->faculty ."");

            // PDF::SetFont('times','', 10);
            // PDF::Text(67, 18, "". $data->program ."");

            PDF::SetFont('times', '', 13);
            PDF::Text(75, 20, "BALANCE SHEET ANNEXURES / NOTES (AS PER SUB GL)");
            PDF::line(75, 26, 196, 26);

            PDF::SetFont('times', 'B', 10);
            PDF::Text(109, 28, "Period From " . $r_pdf_report_from_year . " To " . $r_pdf_report_to_year . "");

            // PDF::Text(1, 38, "Student ID:       ". $data->student_id ." ");

            // if ($data->gender=="Female") {
            //     // PDF::Text(1, 43, "Student Name:  ".$data->student_name." D/O ".$data->father_name."");
            // } else {
            //     // PDF::Text(1, 43, "Student Name:  ".$data->student_name." S/O ".$data->father_name."");
            // }

            // $PgNo= "Page " . PDF::getAliasNumPage() . " of " . PDF::getAliasNbPages();
            // PDF::SetFont('times','', 9);
            // PDF::Text(230, 2, " ".$PgNo." ");

            PDF::SetFont('times', '', 9);
            PDF::Text(265, 6, " " . date('D d M Y') . "");

            PDF::SetFont('times', '', 9);
            PDF::Text(270, 10, "(" . date('h:m a') . ")");

            PDF::SetFont('times', '', 10);
            // PDF::setCellPaddings(5, 0, 0, 5); border="1"
            $tbl = '<table>
            <tr>
            <th style="text-align:left;color:red;width:150px;border-bottom:1px solid black;">Group Account</th>
            <th style="text-align:left;color:blue;width:190px;border-bottom:1px solid black;">Gl Account</th>
            <th style="text-align:left;width:250px;color:green;border-bottom:1px solid black;">Sub Gl Account</th>
            ';

            foreach ($years as $year) {
                $tbl .= '<th style="text-align:center;border-bottom:1px solid black;">' . $year . '</th>';
            }

            $tbl .= '</tr></table>';
            $pdf->SetXY(5, 60);
            $pdf->writeHTMLCell(295, 0, 1, 35, $tbl, 0, 0, 0, true, 'C', true);

            // $style3 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 3, 'color' => array(0,0,0));
            // PDF::line(1,56,215,56,$style3);
            // Set font

            $pdf->SetY(-500);
            $pdf->SetFont('helvetica', 'I', 8);
            PDF::Cell(560, 8, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
        });

        //***SET Footer***
        // PDF::setFooterCallback(function($pdf) {

        //     // Position at 15 mm from bottom
        //     $pdf->SetY(-15);
        //     // Set font
        //     $pdf->SetFont('helvetica', 'I', 8);
        //     // Page number
        //     $style28 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(5, 285, 40, 285, $style28);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(11, 287, "Checked By");

        //     $style29 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(65, 285, 100, 285, $style29);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(73, 287, "Prepared By");

        //     $style31 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(125, 285, 160, 285, $style31);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(135, 287, "Verified By");

        //     $style16 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(175, 285, 209, 285, $style16);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(190, 287, "Auditor");

        // });

        //AR
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('BALANCE SHEET ANNEXURES / NOTES Report');
        PDF::SetSubject('BALANCE SHEET ANNEXURES / NOTES Report');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        PDF::setPageOrientation('L');

        // Disable auto page breaks
        // PDF::SetAutoPageBreak(false, 0);

        // Set margins
        PDF::SetMargins(0, 45, 0);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, 1);
        // PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        PDF::AddPage();

        PDF::SetFont('times', '', 9);

        $tbl = $this->getHtmlTable($sub_gl_data, $r_pdf_report_from_year, $r_pdf_report_to_year, $sub_gl_old_ids);

        // PDF::SetXY(5, 50);
        PDF::writeHTMLCell(309, 0, 0, 45, $tbl, 0, 0, 0, true, 'C', true);

        PDF::Output('BALANCE-SHEET-ANNEXURES-NOTES-Report' . $r_pdf_report_from_year . 'To' . $r_pdf_report_to_year . '.pdf', 'I');
        // Trial

    }
    private function getHtmlTable($sub_gl_data, $r_pdf_report_from_year, $r_pdf_report_to_year, $sub_gl_old_ids)
    {
        function getValueForKey($key, $old_ids)
        {
            // Check if the key exists in the array
            if (array_key_exists($key, $old_ids)) {
                // Return the corresponding value
                return $old_ids[$key];
            } else {
                // Key not found
                return "Key not found";
            }
        }

        $years = range($r_pdf_report_from_year, $r_pdf_report_to_year);
        $get_group_acc_data = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->select('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
            ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
            ->whereIn('acc_group_accounts.assign_head_acc', [1, 2, 3])
            ->groupBy('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
            ->get();

        // $get_gl_acc_data = DB::table('acc_gl_accounts')
        // ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
        // ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
        // ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
        // ->select('acc_gl_accounts.gl_acc')
        // ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
        // ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
        // ->whereIn('acc_group_accounts.assign_head_acc',[1,2,3])
        // ->groupBy('acc_gl_accounts.gl_acc')
        // ->get();

        // Sub Gl data
        // foreach ($get_annexure_gl_accounts_dataget as $key => $value) {
        //     $get_sub_gl=DB::table('acc_sub_gl_accounts')->where(['gl_acc'=>$value->gl_acc_code])->get();
        //     foreach ($get_sub_gl as $subgldata) {
        //         $sub_gl_data[] = [
        //             'group_acc'    => $value->group_acc,
        //             'gl_acc_code'  => $value->gl_acc_code,
        //             'gl_acc'       => $value->gl_acc,
        //             'sub_gl_acc_code' => $subgldata->sub_gl_acc_code,
        //             'sub_gl_acc' => $subgldata->sub_gl_acc
        //         ];       
        //     }
        // }

        ob_start();
    ?>
        <table>

            <tbody>

                <?php
                $group_total = [];
                $gl_total = [];
                foreach ($years as $key => $year) {
                    $group_total[$year] = 0;
                    $gl_total[$year] = 0;
                }
                // $chunkSize = 5;
                // foreach (array_chunk($sub_gl_data, $chunkSize) as $chunk) {

                // Group Account 

                foreach ($get_group_acc_data as $item1): ?>
                    <tr>
                        <td style="color:red;text-align:left;width:150px;"><?php echo $item1->group_acc; ?></td>
                        <td></td>
                        <td></td>
                        <?php foreach ($years as $year): ?>
                            <td style="text-align:left;"></td>
                        <?php endforeach; ?>
                    </tr>

                    <?php $get_gl_acc_data = DB::table('acc_gl_accounts')
                        ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                        ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                        ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                        ->select('acc_gl_accounts.gl_acc_code')
                        ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
                        ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                        ->whereIn('acc_group_accounts.assign_head_acc', [1, 2, 3])
                        ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
                        ->groupBy('acc_gl_accounts.gl_acc_code')
                        ->get();
                    ?>

                    <!-- Gl  -->
                    <?php
                    foreach ($get_gl_acc_data as $item2): ?>
                        <tr>
                            <td></td>
                            <td style="text-align:left;width:190px;color:blue;"><?php echo $item2->gl_acc; ?></td>
                            <td></td>
                            <?php foreach ($years as $year): ?>
                                <td style="text-align:left;"></td>
                            <?php endforeach; ?>
                        </tr>

                        <!-- Sub Gl  -->
                        <?php

                        $get_sub_gl = DB::table('acc_sub_gl_accounts')->where(['gl_acc' => $item2->gl_acc_code])->get();
                        ?>

                        <?php
                        foreach ($get_sub_gl as $item3):

                            $cms_old_ids = getValueForKey($item3->sub_gl_acc_code, $sub_gl_old_ids);
                            $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                                ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                                ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                                ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                                ->select('acc_head_of_accounts.head_acc as main_acc_type', 'acc_head_of_acc_type.head_of_acc_type as main_account_title', 'acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                                ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                                ->first(); ?>
                            <tr>
                                <td></td>
                                <td></td>
                                <td style="text-align:left;width:250px;">
                                    <span style="color:green;"><?php echo '(' . $item3->sub_gl_acc_code . ') '; ?> </span>
                                    <?php echo $item3->sub_gl_acc; ?>
                                </td>

                                <?php foreach ($years as $year): ?>
                                    <td style="text-align:left;"></td>
                                <?php endforeach; ?>
                            </tr>
                            <!-- Year  -->

                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <?php foreach ($years as $key => $year): ?>
                                    <td style="text-align:center;">
                                        <?php
                                        if ($cms_old_ids != "Key not found") {
                                            if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                                $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
            FROM transactions_drcr_ums
            WHERE detail_account_id IN ($cms_old_ids)
            AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
            AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
            AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
            AND TRUNC(transaction_date) BETWEEN
                '1992-01-01'
            AND
                (SELECT month_range_to
                FROM acc_financialyear_month_range 
                WHERE financial_year_code = ?)", [$year]);
                                            } else {
                                                $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
            FROM transactions_drcr_ums
            WHERE detail_account_id IN ($cms_old_ids)
            AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
            AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
            AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
            AND TRUNC(transaction_date) BETWEEN
            '1992-01-01'
            AND
                (SELECT month_range_to
                FROM acc_financialyear_month_range 
                WHERE financial_year_code = ?)", [$year]);
                                            }
                                            $total_amount = $total_show[0]->balance;
                                            // $total_amount=1;

                                        } else {
                                            $total_amount = 0;
                                        }
                                        echo number_format($total_amount);

                                        $group_total[$year] += $total_amount;
                                        $gl_total[$year] += $total_amount;
                                        ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                            <!-- Year  -->
                            <!-- Sub Gl  -->
                        <?php endforeach; ?>
                        <!--Gl Total -->
                        <tr>
                            <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;">Sub Total</td>
                            <td style="border-top:1px solid black;border-bottom:1px solid black;"></td>
                            <td style="border-top:1px solid black;border-bottom:1px solid black;"></td>
                            <?php foreach ($years as $key => $year): ?>
                                <td style="text-align:center;border-top:1px solid black;border-bottom:1px solid black;">
                                    <?php
                                    echo number_format($gl_total[$year]);
                                    $gl_total[$year] = 0;
                                    ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                        <!--Gl Total -->
                        <!-- Gl  -->
                    <?php endforeach; ?>

                    <!--Group Total -->
                    <tr>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;background-color:gray;color:white;"> Total</td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:gray"></td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:gray"></td>
                        <?php foreach ($years as $key => $year): ?>
                            <td style="text-align:center;border-top:1px solid black;border-bottom:1px solid black;background-color:gray;color:white;">
                                <?php
                                echo number_format($group_total[$year]);
                                $group_total[$year] = 0;
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <!--Group Total -->

                    <!-- Group  -->
                <?php endforeach; ?>
            </tbody>

        </table>
    <?php
        return ob_get_clean();
    }

    // }
    // Request $request
    public function export_excel_balance_sheet_annexure()
    {
        $years = range(2022, 2023);
        // $years = range($request->excel_from_year, $request->excel_to_year);

        $get_annexure_gl_accounts = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->select(
                'acc_group_accounts.group_acc',
                'acc_gl_accounts.gl_acc_code',
                'acc_gl_accounts.gl_acc',
                'acc_sub_gl_accounts.sub_gl_acc_code',
                DB::raw('JSON_ARRAY(' . implode(',', array_map(function ($i) {
                    return 'acc_sub_gl_accounts.old_gl_id' . $i;
                }, range(1, 17))) . ') as old_gl_ids')
            )
            ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
            ->whereIn('acc_group_accounts.assign_head_acc', [1, 2, 3])
            ->get();

        $unique_glacccode_old_ids = [];
        $unique_sub_glacccode_old_ids = [];

        foreach ($get_annexure_gl_accounts as $key => $value) {
            $arr_data = str_replace(['[', ']'], '', $value->old_gl_ids);
            if ($arr_data != "") {
                $unique_glacccode_old_ids[$value->gl_acc_code][] = $arr_data;
            }
        }

        $old_ids = [];

        foreach ($unique_glacccode_old_ids as $key => $value) {
            $old_ids[$key] = implode(',', $value);
        }

        // Sub Gl
        foreach ($get_annexure_gl_accounts as $key => $value) {
            $arr_data = str_replace(['[', ']'], '', $value->old_gl_ids);
            if ($arr_data != "") {
                $unique_sub_glacccode_old_ids[$value->sub_gl_acc_code][] = $arr_data;
            }
        }

        $sub_gl_old_ids = [];

        foreach ($unique_sub_glacccode_old_ids as $key => $value) {
            $sub_gl_old_ids[$key] = implode(',', $value);
        }

        $pageSize = 5;
        $totalRecords = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
            ->whereIn('acc_group_accounts.assign_head_acc', [1, 2, 3])
            ->groupBy('acc_gl_accounts.gl_acc_code')
            ->count();

        $pages = ceil($totalRecords / $pageSize);
        $data = [];
        $sub_gl_data = [];

        for ($page = 1; $page <= $pages; $page++) {
            $offset = ($page - 1) * $pageSize;

            // Output the result
            $get_annexure_gl_accounts_dataget = DB::table('acc_gl_accounts')
                ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                ->select('acc_gl_accounts.gl_acc_code')
                ->addSelect(DB::raw('MAX(acc_group_accounts.group_acc) as group_acc'))
                ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
                ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                ->whereIn('acc_group_accounts.assign_head_acc', [1, 2, 3])
                ->groupBy('acc_gl_accounts.gl_acc_code')
                ->skip($offset)
                ->take($pageSize)
                ->get();

            foreach ($get_annexure_gl_accounts_dataget as $key => $value) {
                // Gl data
                $data[] = [
                    'group_acc'    => $value->group_acc,
                    'gl_acc_code'  => $value->gl_acc_code,
                    'gl_acc'       => $value->gl_acc,
                ];
            }

            // Sub Gl data
            foreach ($get_annexure_gl_accounts_dataget as $key => $value) {
                $get_sub_gl = DB::table('acc_sub_gl_accounts')->where(['gl_acc' => $value->gl_acc_code, 'status' => 'Active'])->get();
                foreach ($get_sub_gl as $subgldata) {
                    $sub_gl_data[] = [
                        'group_acc'         => $value->group_acc,
                        'gl_acc_code'       => $value->gl_acc_code,
                        'gl_acc'            => $value->gl_acc,
                        'sub_gl_acc_code'   => $subgldata->sub_gl_acc_code,
                        'sub_gl_acc'        => $subgldata->sub_gl_acc
                    ];
                }
            }
        }

        // Number of items per page
        $perPage = 4;

        // Current page from the query string or default to 1
        $page = request()->get('page', 1);

        // Slice the array to get the items for the current page
        $currentPageItems = array_slice($sub_gl_data, ($page - 1) * $perPage, $perPage);

        // Create a LengthAwarePaginator instance
        $sub_gl_data_paginator = new LengthAwarePaginator($currentPageItems, count($sub_gl_data), $perPage, $page);

        // You can customize the paginator as needed, such as setting path, query parameters, etc.
        // For example:
        $sub_gl_data_paginator->setPath(request()->url())->appends(['sub_page' => $page]);

        // Your Blade view data
        $viewData = [
            'sub_gl_data_paginator' => $sub_gl_data_paginator,
            'years' => $years,
        ];

        // Return the view or export to Excel
        if ($request->has('export')) {
            return Excel::download(new BalancesheetannexureExport($viewData), 'balance_sheet_annexure.xlsx');
        } else {
            return view('your_blade_view', $viewData);
        }
    }

    // Balance Sheet Annexures / Notes

    public function balance_sheet_summarized_notes_report(Request $request)
    {
        $old_ids = [];
        $sub_gl_old_ids = [];
        $report_data_list = [];
        $r_comp_code = null;
        $vendor_profile_code = null;
        $r_vendor_profile_code = null;
        $r_project_id = null;
        $r_faculty_id = null;
        $r_institute_id = null;
        $r_department_id = null;
        $data = [];
        $sub_gl_data = [];

        // Year Filter
        $from_year = null;
        $to_year = null;
        $years = [];

        // Month Filter
        $from_month = null;
        $to_month = null;
        $months = [];

        // Date Filter
        $from_date = null;
        $to_date = null;

        $r_old_project_id = null;
        $r_old_faculty_id = null;
        $r_old_department_id = null;
        if (isset($request->submitbtn)) {

            // GET SUB GL ACC OLD IDS

            // GET FACULTIES OLD IDS
            $get_faculty_old_ids = DB::table('acc_faculties')->where('faculty_code', $request->faculty_id)->first();
            $old_faculty_ids = [];
            if ($get_faculty_old_ids) {
                for ($i = 1; $i <= 6; $i++) {
                    $column_name = "old_faculty_id" . $i;
                    if ($get_faculty_old_ids->$column_name) {
                        $old_faculty_ids[] = $get_faculty_old_ids->$column_name;
                    }
                }
            }

            // GET FACULTIES OLD IDS

            // GET Project OLD IDS
            $get_project_old_ids = DB::table('acc_operating_units')->where('project_code', $request->project_id)->first();
            $old_project_ids = [];
            if ($get_project_old_ids) {
                $old_project_ids[] = $get_project_old_ids->old_project_id;
            }

            // GET Project OLD IDS

            // GET Department OLD IDS
            $get_department_old_ids = DB::table('acc_department')->where('department_code', $request->department_id)->first();
            $department_old_ids = [];
            if ($get_department_old_ids) {
                for ($i = 1; $i <= 9; $i++) {
                    $column_name = "old_departments_id" . $i;
                    if ($get_department_old_ids->$column_name) {
                        $department_old_ids[] = $get_department_old_ids->$column_name;
                    }
                }
            }

            $placeholders = implode(',', $department_old_ids);

            // GET Department OLD IDS

            $r_old_project_id = $old_project_ids;
            $r_old_faculty_id = $old_faculty_ids;
            $r_old_department_id = $department_old_ids;

            if (isset($request->from_date) && isset($request->to_date)) {
                $from_year = null;
                $to_year = null;
                $from_month = null;
                $to_month = null;
                $from_date = date('Y-m-d', strtotime($request->from_date));
                $to_date = date('Y-m-d', strtotime($request->to_date));
            } else {
                $from_date = null;
                $to_date = null;
            }

            // if (isset($request->to_date)) {
            //     $to_date=date('Y-m-d',strtotime($request->to_date));
            // }else {
            //     $to_date = null;
            // }

            if (isset($request->from_month) && isset($request->to_month)) {
                $from_year = null;
                $to_year = null;
                $from_date = null;
                $to_date = null;
                $from_month = date('Y-m', strtotime($request->from_month)) . '-01';
                $to_month = date('Y-m', strtotime($request->to_month)) . '-01';
                $months = $this->getMonthsBetween($request->from_month, $request->to_month);
            } else {
                $from_month = null;
                $to_month = null;
            }

            // if (isset($request->to_month)) {
            //     $to_month=$request->to_month;
            // }else {
            //     $to_month = null;
            // }

            if (isset($request->from_year) && isset($request->to_year)) {
                $from_month = null;
                $to_month = null;
                $from_date = null;
                $to_date = null;
                $from_year = $request->from_year;
                $to_year = $request->to_year;
            } else {
                $from_year = null;
                $to_year = null;
            }

            $r_comp_code = $request->comp_code;
            $r_vendor_profile_code = $request->vendor_profile_code;
            $r_project_id = $request->project_id;
            $r_faculty_id = $request->faculty_id;
            $r_institute_id = $request->institute_id;
            $r_department_id = $request->department_id;

            // For Month 

            // $month_from = $from_month;
            // $month_to = $to_month;
            // list($from_year, $from_month) = explode("-", $month_from);
            // list($to_year, $to_month) = explode("-", $month_to);
            // $months = [];
            // for ($year = $from_year; $year <= $to_year; $year++) {
            //     $start = ($year == $from_year) ? $from_month : 1;
            //     $end = ($year == $to_year) ? $to_month : 12;
            //     for ($month = $start; $month <= $end; $month++) {
            //         $months[] = sprintf('%s-%02d', date('M', mktime(0, 0, 0, $month, 1)), $year);
            //     }
            // }

            // For Month 
            // dd('a');

            // START

            $years = range($from_year, $to_year);

            // $get_annexure_gl_accounts = DB::table('acc_gl_accounts')
            // ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            // ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            // ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            // ->select('acc_group_accounts.group_acc','acc_gl_accounts.gl_acc_code','acc_gl_accounts.gl_acc','acc_sub_gl_accounts.sub_gl_acc_code',
            // DB::raw('JSON_ARRAY(' . implode(',', array_map(function ($i) {
            //     return 'acc_sub_gl_accounts.old_gl_id' . $i;
            // }, range(1, 17))) . ') as old_gl_ids')
            // )
            // // ->where('acc_report_class.summarized_or_annexure_report','ANNEXURE')
            // // ->whereIn('acc_group_accounts.assign_head_acc',[1,2,3])
            // ->where('acc_gl_accounts.report_class','HUBSA0001')
            // ->where('acc_gl_accounts.status','Active')
            // ->get();

            // $unique_glacccode_old_ids=[];
            // $unique_sub_glacccode_old_ids=[];

            // foreach ($get_annexure_gl_accounts as $key => $value) {
            //     $arr_data=str_replace(['[', ']'], '', $value->old_gl_ids);
            //     if ($arr_data != "") {
            //     $unique_glacccode_old_ids[$value->gl_acc_code][]=$arr_data;
            //     }
            // }

            $old_ids = [];

            // foreach ($unique_glacccode_old_ids as $key => $value) {
            //         $old_ids[$key]=implode(',',$value);
            // }

            // Sub Gl 

            // foreach ($get_annexure_gl_accounts as $key => $value) {
            //     $arr_data=str_replace(['[', ']'], '', $value->old_gl_ids);
            //     if ($arr_data != "") {
            //     $unique_sub_glacccode_old_ids[$value->sub_gl_acc_code][]=$arr_data;
            //     }
            // }

            $sub_gl_old_ids = [];

            // foreach ($unique_sub_glacccode_old_ids as $key => $value) {
            //         $sub_gl_old_ids[$key]=implode(',',$value);
            // }
            // dd($sub_gl_old_ids);

            $pageSize = 5;
            $totalRecords = DB::table('acc_gl_accounts')
                ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                ->select('acc_gl_accounts.gl_acc_code')
                // ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                // ->whereIn('acc_group_accounts.assign_head_acc',[1,2,3])
                ->where('acc_gl_accounts.report_class', 'HUBSA0001')

                ->groupBy('acc_gl_accounts.gl_acc_code')
                ->get()
                ->count();

            $pages = ceil($totalRecords / $pageSize);
            $data = [];
            $sub_gl_data = [];
            // for ($page = 1; $page <= $pages; $page++) { // For Loop Start
            // $offset = ($page - 1) * $pageSize;
            // Output the result
            $get_annexure_gl_accounts_dataget = DB::table('acc_gl_accounts')
                ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                ->select('acc_gl_accounts.gl_acc_code')
                ->addSelect(DB::raw('MAX(acc_group_accounts.group_acc) as group_acc'))
                ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
                // ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                // ->whereIn('acc_group_accounts.assign_head_acc',[1,2,3])
                ->where('acc_gl_accounts.report_class', 'HUBSA0001')

                ->groupBy('acc_gl_accounts.gl_acc_code')
                // ->skip($offset)
                // ->take($pageSize)
                // ->take(1)
                ->get();
            // dd($get_annexure_gl_accounts_dataget);
            // $data=[];
            foreach ($get_annexure_gl_accounts_dataget as $key => $value) {
                // Gl data
                $data[] = [
                    'group_acc'    => $value->group_acc,
                    'gl_acc_code'  => $value->gl_acc_code,
                    'gl_acc'       => $value->gl_acc,
                    // 'cms_old_ids'  => $cms_old_ids,
                ];
            }

            // Sub Gl data
            foreach ($get_annexure_gl_accounts_dataget as $key => $value) {
                $get_sub_gl = DB::table('acc_sub_gl_accounts')->where(['gl_acc' => $value->gl_acc_code])->get();
                foreach ($get_sub_gl as $subgldata) {
                    $sub_gl_data[] = [
                        'group_acc'    => $value->group_acc,
                        'gl_acc_code'  => $value->gl_acc_code,
                        'gl_acc'       => $value->gl_acc,
                        'sub_gl_acc_code'       => $subgldata->sub_gl_acc_code,
                        'sub_gl_acc'       => $subgldata->sub_gl_acc
                        // 'cms_old_ids'  => $cms_old_ids,
                    ];
                }
            }
            // } // For Loop End

            // $sub_gl_data=[];
            // $data=[];
        }

        return view('accounts.finance.financial_reporting.balance_sheet_summarized_notes_report', compact(
            'report_data_list',
            'r_comp_code',
            'r_vendor_profile_code',
            'r_project_id',
            'r_faculty_id',
            'r_institute_id',
            'r_department_id',
            'from_date',
            'to_date',
            'from_month',
            'to_month',
            'from_year',
            'to_year',
            'data',
            'sub_gl_data',
            'old_ids',
            'sub_gl_old_ids',
            'years',
            'r_old_project_id',
            'r_old_faculty_id',
            'months',
            'r_old_department_id'
        ));
    }

    //   ***GL PDF Start*** 

    public function balance_sheet_summarized_notes_report_pdf(Request $request)
    {
        $r_pdf_report_from_year = $request->pdf_report_from_year;
        $r_pdf_report_to_year = $request->pdf_report_to_year;
        $r_pdf_report_from_month = $request->pdf_report_from_month;
        $r_pdf_report_to_month = $request->pdf_report_to_month;
        $r_pdf_report_from_date = $request->pdf_report_from_date;
        $r_pdf_report_to_date = $request->pdf_report_to_date;
        $r_project_id = $request->pdf_report_project_id;
        $r_faculty_id = $request->pdf_report_faculty_id;
        $r_institute_id = $request->pdf_report_institute_id;
        $r_department_id = $request->pdf_report_department_id;

        if (isset($request->pdf_report_from_date) && isset($request->pdf_report_to_date)) {
            $from_year = null;
            $to_year = null;
            $from_month = null;
            $to_month = null;
            $from_date = date('Y-m-d', strtotime($request->pdf_report_from_date));
            $to_date = date('Y-m-d', strtotime($request->pdf_report_to_date));
        } else {
            $from_date = null;
            $to_date = null;
        }

        if (isset($request->pdf_report_from_month) && isset($request->pdf_report_to_month)) {
            $from_year = null;
            $to_year = null;
            $from_date = null;
            $to_date = null;
            $from_month = date('Y-m', strtotime($request->pdf_report_from_month)) . '-01';
            $to_month = date('Y-m', strtotime($request->pdf_report_to_month)) . '-01';
            $months = $this->getMonthsBetween($request->pdf_report_from_month, $request->pdf_report_to_month);
        } else {
            $from_month = null;
            $to_month = null;
        }

        if (isset($request->pdf_report_from_year) && isset($request->pdf_report_to_year)) {
            $from_month = null;
            $to_month = null;
            $from_date = null;
            $to_date = null;
            $from_year = $request->pdf_report_from_year;
            $to_year = $request->pdf_report_to_year;
        } else {
            $from_year = null;
            $to_year = null;
        }

        $get_project_old_ids = DB::table('acc_operating_units')->where('project_code', $request->pdf_report_project_id)->first();

        // (select project from projects where project_id = a.project_id) project,
        // and (FACULTY_id=:p700_FACULTY_id or nvl(:p700_FACULTY_id,0)=0)

        $get_annexure_gl_accounts = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->select(
                'acc_group_accounts.group_acc',
                'acc_gl_accounts.gl_acc_code',
                'acc_gl_accounts.gl_acc',
                'acc_sub_gl_accounts.sub_gl_acc_code',
                DB::raw('JSON_ARRAY(' . implode(',', array_map(function ($i) {
                    return 'acc_sub_gl_accounts.old_gl_id' . $i;
                }, range(1, 17))) . ') as old_gl_ids')
            )
            ->where('acc_gl_accounts.report_class', 'HUBSA0001')
            ->where('acc_gl_accounts.status', 'Active')
            ->get();

        $unique_glacccode_old_ids = [];
        $unique_sub_glacccode_old_ids = [];

        foreach ($get_annexure_gl_accounts as $key => $value) {
            $arr_data = str_replace(['[', ']'], '', $value->old_gl_ids);
            if ($arr_data != "") {
                $unique_glacccode_old_ids[$value->gl_acc_code][] = $arr_data;
            }
        }

        $old_ids = [];

        foreach ($unique_glacccode_old_ids as $key => $value) {
            $old_ids[$key] = implode(',', $value);
        }

        // Sub Gl

        foreach ($get_annexure_gl_accounts as $key => $value) {
            $arr_data = str_replace(['[', ']'], '', $value->old_gl_ids);
            if ($arr_data != "") {
                $unique_sub_glacccode_old_ids[$value->sub_gl_acc_code][] = $arr_data;
            }
        }

        $sub_gl_old_ids = [];

        foreach ($unique_sub_glacccode_old_ids as $key => $value) {
            $sub_gl_old_ids[$key] = implode(',', $value);
        }

        $pageSize = 5;
        $totalRecords = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->where('acc_gl_accounts.report_class', 'HUBSA0001')

            ->groupBy('acc_gl_accounts.gl_acc_code')
            ->count();

        $pages = ceil($totalRecords / $pageSize);
        $data = [];
        $sub_gl_data = [];

        //***SET HEADER***
        $userprofile = session()->get('userinfo');
        $login_username = $userprofile->emp_name;
        $data = [];

        if (isset($get_project_old_ids)) {
            $project_name_title = $get_project_old_ids->project_name;
        } else {
            $project_name_title = "HAMDARD UNIVERSITY";
        }

        // Sub Gl Year Start
        if ($from_year != null && $to_year != null) {

            $years = range($r_pdf_report_from_year, $r_pdf_report_to_year);
            PDF::setHeaderCallback(function ($pdf) use ($r_pdf_report_from_year, $r_pdf_report_to_year, $years, $login_username, $project_name_title) {

                PDF::SetFont('times', '', 9);
                PDF::Text(170, 17, "From the Desk of");
                PDF::SetFont('times', 'B', 9);
                PDF::Text(170, 20, $login_username);

                // Set font
                $userutl = public_path("/assets/images/payslip-logo.jpg");
                PDF::Image($userutl, 65, 0, 25, 25, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
                PDF::SetXY(0, 0);

                PDF::SetFont('times', '', 18);
                PDF::Text(89, 6, $project_name_title);

                PDF::SetFont('times', '', 12);
                PDF::Text(70, 22, "BALANCE SHEET SUMMARIZED / NOTES");
                PDF::line(70, 27, 151, 27);

                PDF::SetFont('times', 'B', 10);
                PDF::Text(76, 28, "Period From " . $r_pdf_report_from_year . " To " . $r_pdf_report_to_year . "");
                PDF::SetFont('times', '', 9);
                PDF::Text(170, 6, " " . date('D d M Y') . "");

                PDF::SetFont('times', '', 9);
                PDF::Text(170, 10, "(" . date('h:m a') . ")");
                PDF::SetFont('times', '', 10);
                $tbl = '<table>
                <tr>
                <th style="text-align:left;color:red;width:340px;"></th>
                <th style="text-align:left;color:blue;width:1px;"></th>
                ';

                foreach ($years as $year) {
                    $tbl .= '<th style="text-align:center;border-bottom:1px solid black;width:110px;">' . $year . '</th>';
                }

                $tbl .= '</tr></table>';
                $pdf->SetXY(5, 60);
                $pdf->writeHTMLCell(295, 0, 20, 35, $tbl, 0, 0, 0, true, 'C', true);
                $pdf->SetY(-500);
                $pdf->SetFont('helvetica', 'I', 8);
                PDF::Cell(560, 8, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
            });
            // Sub Gl Year End
        } elseif ($from_month != null && $to_month != null) {
            // Sub Gl Month Start
            PDF::setHeaderCallback(function ($pdf) use ($r_pdf_report_from_month, $r_pdf_report_to_month, $months, $login_username, $project_name_title) {

                PDF::SetFont('times', '', 9);
                PDF::Text(170, 17, "From the Desk of");
                PDF::SetFont('times', 'B', 9);
                PDF::Text(170, 20, $login_username);

                // Set font
                $userutl = public_path("/assets/images/payslip-logo.jpg");
                PDF::Image($userutl, 65, 0, 25, 25, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
                PDF::SetXY(0, 0);

                PDF::SetFont('times', '', 18);
                PDF::Text(89, 6, $project_name_title);

                PDF::SetFont('times', '', 12);
                PDF::Text(70, 22, "BALANCE SHEET SUMMARIZED / NOTES");
                PDF::line(70, 27, 151, 27);

                PDF::SetFont('times', 'B', 10);
                PDF::Text(76, 28, "Period From " . date('F-Y', strtotime($r_pdf_report_from_month)) . " To " . date('F-Y', strtotime($r_pdf_report_to_month)) . "");
                PDF::SetFont('times', '', 9);
                PDF::Text(170, 6, " " . date('D d M Y') . "");

                PDF::SetFont('times', '', 9);
                PDF::Text(170, 10, "(" . date('h:m a') . ")");
                PDF::SetFont('times', '', 10);
                $tbl = '<table>
                <tr>
                <th style="text-align:left;color:red;width:340px;"></th>
                <th style="text-align:left;color:blue;width:1px;"></th>
                ';

                foreach ($months as $month) {
                    $tbl .= '<th style="text-align:center;border-bottom:1px solid black;width:110px;">' . date('F-Y', strtotime($month)) . '</th>';
                }

                $tbl .= '</tr></table>';

                $pdf->SetXY(5, 60);
                $pdf->writeHTMLCell(295, 0, 20, 35, $tbl, 0, 0, 0, true, 'C', true);
                $pdf->SetY(-500);
                $pdf->SetFont('helvetica', 'I', 8);
                PDF::Cell(560, 8, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
            });
            // Sub Gl Month End
        } elseif ($from_date != null && $to_date != null) {
            // Sub Gl Date Start
            PDF::setHeaderCallback(function ($pdf) use ($from_date, $to_date, $login_username, $project_name_title) {

                PDF::SetFont('times', '', 9);
                PDF::Text(170, 17, "From the Desk of");
                PDF::SetFont('times', 'B', 9);
                PDF::Text(170, 20, $login_username);

                // Set font
                $userutl = public_path("/assets/images/payslip-logo.jpg");
                PDF::Image($userutl, 52, 0, 25, 25, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
                PDF::SetXY(0, 0);

                PDF::SetFont('times', '', 18);
                PDF::Text(76, 6, $project_name_title);

                PDF::SetFont('times', '', 12);
                PDF::Text(65, 22, "BALANCE SHEET SUMMARIZED / NOTES");
                PDF::line(65, 27, 147, 27);

                PDF::SetFont('times', 'B', 10);
                PDF::Text(64, 28, "Period From " . date('d-F-Y', strtotime($from_date)) . " To " . date('d-F-Y', strtotime($to_date)) . "");
                PDF::SetFont('times', '', 9);
                PDF::Text(170, 6, " " . date('D d M Y') . "");

                PDF::SetFont('times', '', 9);
                PDF::Text(170, 10, "(" . date('h:m a') . ")");
                PDF::SetFont('times', '', 10);
                $tbl = '<table>
                <tr>
                <th style="text-align:left;color:red;width:340px;"></th>
                <th style="text-align:left;color:blue;width:1px;"></th>
                ';
                $tbl .= '<th style="text-align:center;idth:170px;"></th>';
                $tbl .= '</tr></table>';

                $pdf->SetXY(5, 60);
                $pdf->writeHTMLCell(295, 0, 20, 35, $tbl, 0, 0, 0, true, 'C', true);
                $pdf->SetY(-500);
                $pdf->SetFont('helvetica', 'I', 8);
                PDF::Cell(560, 8, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
            });
            // Sub Gl Date End
        } else {
            # code...
        }

        //***SET Footer***
        // PDF::setFooterCallback(function($pdf) {

        //     // Position at 15 mm from bottom
        //     $pdf->SetY(-15);
        //     // Set font
        //     $pdf->SetFont('helvetica', 'I', 8);
        //     // Page number
        //     $style28 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(5, 285, 40, 285, $style28);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(11, 287, "Checked By");

        //     $style29 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(65, 285, 100, 285, $style29);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(73, 287, "Prepared By");

        //     $style31 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(125, 285, 160, 285, $style31);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(135, 287, "Verified By");

        //     $style16 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
        //     PDF::line(175, 285, 209, 285, $style16);

        //     PDF::SetFont('helvetica', 'R', 9);
        //     PDF::Text(190, 287, "Auditor");

        // });
        //AR
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('BALANCE SHEET SUMMARIZED / NOTES Report');
        PDF::SetSubject('BALANCE SHEET SUMMARIZED / NOTES Report');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        PDF::setPageOrientation('P');

        // Disable auto page breaks
        // PDF::SetAutoPageBreak(false, 0);

        // Set margins
        PDF::SetMargins(0, 45, 0);

        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, 1);
        // PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        PDF::AddPage();

        PDF::SetFont('times', '', 9);
        if ($from_year != null && $to_year != null) {
            // Sub Gl Year Start
            $tbl = $this->getHtmlTable_balance_sheet_summarized_notes_report_pdf_year($sub_gl_data, $r_pdf_report_from_year, $r_pdf_report_to_year, $old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id);
            PDF::writeHTMLCell(309, 0, 20, 45, $tbl, 0, 0, 0, true, 'C', true);
            PDF::Output('BALANCE-SHEET-SUMMARIZED-NOTES-Report' . $r_pdf_report_from_year . 'To' . $r_pdf_report_to_year . '.pdf', 'I');
            // Sub Gl Year End
        } elseif ($from_month != null && $to_month != null) {
            $tbl = $this->getHtmlTable_balance_sheet_summarized_notes_report_pdf_month($sub_gl_data, $from_month, $to_month, $old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id);
            PDF::writeHTMLCell(309, 0, 20, 45, $tbl, 0, 0, 0, true, 'C', true);
            PDF::Output('BALANCE-SHEET-SUMMARIZED-NOTES-Report' . date('F-Y', strtotime($from_month)) . 'To' . date('F-Y', strtotime($to_month)) . '.pdf', 'I');
        } elseif ($from_date != null && $to_date != null) {
            // Sub Gl Date Start
            $tbl = $this->getHtmlTable_balance_sheet_summarized_notes_report_pdf_date($sub_gl_data, $from_date, $to_date, $old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id);
            PDF::writeHTMLCell(309, 0, 41, 45, $tbl, 0, 0, 0, true, 'C', true);
            PDF::Output('BALANCE-SHEET-SUMMARIZED-NOTES-Report' . date('d-F-Y', strtotime($from_date)) . 'To' . date('d-F-Y', strtotime($to_date)) . '.pdf', 'I');
            // Sub Gl Date End
        } else {
        }
    }

    private function getHtmlTable_balance_sheet_summarized_notes_report_pdf_year($sub_gl_data, $r_pdf_report_from_year, $r_pdf_report_to_year, $old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id)
    {
        function getValueForKey($key, $old_ids)
        {
            // Check if the key exists in the array
            if (array_key_exists($key, $old_ids)) {
                // Return the corresponding value
                return $old_ids[$key];
            } else {
                // Key not found
                return "Key not found";
            }
        }

        $years = range($r_pdf_report_from_year, $r_pdf_report_to_year);

        $previous_general_reserve = [];
        foreach ($years as $key => $year) {
            $previous_general_reserve[$year] = 0;
            $pre_general_reserve = DB::select("SELECT
                ABS((SELECT NVL(SUM(dr), 0) - NVL(SUM(cr), 0) AS balance
                FROM transactions_drcr_ums
                WHERE TRUNC(transaction_date)<'" . ($year - 1) . "-07-01'
                AND detail_account_id IN (SELECT detail_account_id
                FROM coa_heads
                WHERE main_account_type IN ('Revenue', 'Expense')))) AS op_cr,
                TO_NUMBER(NULL) AS Dr,
                TO_NUMBER(NULL) AS Cr
                FROM dual");

            $previous_general_reserve[$year] = $pre_general_reserve[0]->op_cr;
        }

        $get_head_acc_data = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->select('acc_gl_accounts.head_acc_type')
            ->where('acc_gl_accounts.report_class', 'HUBSA0001')
            ->whereIn('acc_gl_accounts.head_acc_type', ['301', '302'])
            ->where('acc_gl_accounts.status', 'Active')
            ->groupBy('acc_gl_accounts.head_acc_type')
            ->orderby('acc_gl_accounts.head_acc_type', 'asc')
            ->limit(2)
            ->get();
        $previousTotal = [];

        foreach ($years as $key => $year) {
            $previousTotal[$year] = 0;
        }

        ob_start();
    ?>
        <table>

            <tbody>

                <?php
                foreach ($get_head_acc_data as $key => $headacc) { //Head Account Type

                    $grand_group_total = [];
                    $group_total = [];
                    foreach ($years as $key => $year) {
                        $difference[$year] = 0;
                        $grand_group_total[$year] = 0;
                    }

                    $get_group_acc_data = DB::table('acc_gl_accounts')
                        ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                        ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                        ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                        ->select('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
                        ->where('acc_gl_accounts.report_class', 'HUBSA0001')
                        ->where('acc_gl_accounts.status', 'Active')
                        ->where('acc_gl_accounts.head_acc_type', $headacc->head_acc_type)
                        ->groupBy('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
                        ->get();

                    $gl_total = [];
                    foreach ($years as $year) {
                        $gl_total[$year] = 0;
                    }
                ?>
                    <!-- //    Head Account  -->
                    <tr>
                        <td style="text-align:left;width:340px;font-size:16px;text-decoration:underline;"><?php
                                                                                                            $get_head_acc_type_title = DB::table('acc_head_of_acc_type')->where('head_of_acc_type_code', $headacc->head_acc_type)->first();
                                                                                                            echo $get_head_acc_type_title->head_of_acc_type; ?></td>
                        <td></td>
                        <?php foreach ($years as $year): ?>
                            <td style="text-align:left;"></td>
                        <?php endforeach; ?>
                    </tr>

                    <!-- // Group Account  -->
                    <?php
                    foreach ($get_group_acc_data as $item1):
                        foreach ($years as $key => $year) {
                            $group_total[$year] = 0;
                        }
                    ?>
                        <tr>
                            <td style="text-align:left;width:340px;border-bottom:1px solid black;"><?php echo $item1->group_acc; ?></td>
                            <td style="width:1px;border-bottom:1px solid black;"></td>
                            <?php $get_gl_acc_data = DB::table('acc_gl_accounts')
                                ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                                ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                                ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                                ->select('acc_gl_accounts.gl_acc_code')
                                ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
                                ->where('acc_gl_accounts.report_class', 'HUBSA0001')
                                ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
                                ->groupBy('acc_gl_accounts.gl_acc_code')
                                ->get();
                            ?>

                            <!-- Gl  -->
                            <?php
                            foreach ($get_gl_acc_data as $item2):
                                // $cms_old_ids = getValueForKey($item2->gl_acc_code, $old_ids);
                                $get_cms_old_ids = User::get_cms_old_ids_by_gl($item2->gl_acc_code);
                                if (!empty($get_cms_old_ids)) {
                                    $cms_old_ids = implode(',', $get_cms_old_ids);
                                } else {
                                    $cms_old_ids = "";
                                }
                                $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                                    ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                                    ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                                    ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                                    ->select('acc_head_of_accounts.head_acc as main_acc_type', 'acc_head_of_acc_type.head_of_acc_type as main_account_title', 'acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                                    ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                                    ->first(); ?>
                                <?php foreach ($years as $key => $year): ?>
                                    <?php
                                    if (!empty($cms_old_ids)) {
                                        if ($cms_old_ids != "vendor") {

                                            if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                                $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
           FROM transactions_drcr_ums
           WHERE detail_account_id IN ($cms_old_ids)
           AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
           AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
           AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
           AND TRUNC(transaction_date) BETWEEN
                '1992-01-01'
                AND
                    (SELECT month_range_to
                    FROM acc_financialyear_month_range 
                    WHERE financial_year_code = ?)", [$year]);
                                            } else {
                                                $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
           FROM transactions_drcr_ums
           WHERE detail_account_id IN ($cms_old_ids)
           AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
           AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
           AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
           AND TRUNC(transaction_date) BETWEEN
                '1992-01-01'
                AND
                    (SELECT month_range_to
                    FROM acc_financialyear_month_range 
                    WHERE financial_year_code = ?)", [$year]);
                                            }
                                        } else {
                                            $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
           FROM transactions_drcr_ums
           WHERE detail_account_id IN (SELECT id FROM acc_vendor_profile)
           AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
           AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
           AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
           AND TRUNC(transaction_date) BETWEEN
                '1992-01-01'
                AND
                    (SELECT month_range_to
                    FROM acc_financialyear_month_range 
                    WHERE financial_year_code = ?)", [$year]);
                                        }
                                        $total_amount = $total_show[0]->balance;
                                        // $total_amount=1;

                                    } else {
                                        $total_amount = 0;
                                    }
                                    //  echo number_format($total_amount);


                                    $group_total[$year] += $total_amount;
                                    ?>

                                <?php endforeach; ?>
                            <?php endforeach; ?>
                            <!--Gl Total -->

                            <?php foreach ($years as $key => $year):
                                $grand_group_total[$year] += $group_total[$year]; ?>
                                <td style="text-align:center;border-bottom:1px solid black;width:110px;">
                                    <?php echo number_format($group_total[$year]); ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>

                        <!-- Group  -->
                    <?php endforeach; ?>
                    <!--Group Total -->
                    <tr>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:right;background-color:gray;color:white;"> Total</td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:gray"></td>
                        <?php foreach ($years as $key => $year):
                            $currentTotal = $grand_group_total[$year]; // Store the current total in a variable
                            $difference[$year] = $currentTotal + $previousTotal[$year]; // Calculate the difference
                            $previousTotal[$year] = $currentTotal; ?>
                            <td style="text-align:center;border-top:1px solid black;border-bottom:1px solid black;background-color:gray;color:white;">
                                <?php
                                echo number_format($grand_group_total[$year]);
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <!--Group Total -->
                <?php } ?> <!--Head Account Type-->

                <tr>
                    <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;"> Total Assets</td>
                    <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:gray"></td>
                    <?php foreach ($years as $key => $year): ?>
                        <td style="text-align:center;border-top:1px solid black;border-bottom:1px solid black;">
                            <?php
                            echo number_format($difference[$year]);
                            ?>
                        </td>
                    <?php endforeach; ?>
                </tr>

                <tr>
                    <td style="font-weight:900;text-align:left;width:340px;font-size:13px;" colspan="2"> TOTAL FUND BALANCE,RESERVES AND LIABILITIES</td>
                </tr>

                <!-- {{-- *******Second Loop Start****** --}} -->

                <?php
                //   {{-- REVENUE MINUS EXPENSE START  --}}

                $get_head_acc_data = DB::table('acc_gl_accounts')
                    ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                    ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                    ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                    // ->join('acc_group_accounts', 'acc_head_of_accounts.head_acc_code', '=', 'acc_group_accounts.assign_head_acc')
                    ->select('acc_group_accounts.assign_head_acc')
                    ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                    ->where('acc_gl_accounts.report_class', 'HUISA0001')
                    ->where('acc_gl_accounts.status', 'Active')
                    ->groupBy('acc_group_accounts.assign_head_acc')
                    ->orderby('acc_group_accounts.assign_head_acc', 'asc')
                    ->get();

                //Head Acc
                $previousTotal = [];
                foreach ($years as $year) {
                    $previousTotal[$year] = 0;
                }

                foreach ($get_head_acc_data as $key => $headacc) :
                    $grand_group_total = [];
                    $group_total = [];
                    foreach ($years as $year) {
                        $difference[$year] = 0;
                        // $group_total[$year]=0;
                        $grand_group_total[$year] = 0;
                    }

                    $get_head_title = DB::table('acc_head_of_accounts')->where('head_acc_code', $headacc->assign_head_acc)->first();

                    foreach ($years as $year):
                    endforeach;

                    $get_group_acc_data = DB::table('acc_gl_accounts')
                        ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                        ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                        ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                        ->select('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
                        ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                        ->where('acc_gl_accounts.report_class', 'HUISA0001')
                        ->where('acc_gl_accounts.status', 'Active')
                        ->where('acc_group_accounts.assign_head_acc', $headacc->assign_head_acc)
                        ->groupBy('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
                        ->get();

                    // Group Account 

                    foreach ($get_group_acc_data as $item1):

                        foreach ($years as $year) {
                            $group_total[$year] = 0;
                        }

                        $get_gl_acc_data = DB::table('acc_gl_accounts')
                            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                            ->select('acc_gl_accounts.gl_acc_code')
                            ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
                            ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                            ->where('acc_gl_accounts.report_class', 'HUISA0001')
                            ->where('acc_gl_accounts.status', 'Active')
                            ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
                            ->groupBy('acc_gl_accounts.gl_acc_code')
                            ->get();

                        // <!-- Gl  -->

                        foreach ($get_gl_acc_data as $item2):
                            // $cms_old_ids = getValueForKey($item2->gl_acc_code, $old_ids);
                            $get_cms_old_ids = \App\Models\User::get_cms_old_ids_by_gl($item2->gl_acc_code);

                            if (!empty($get_cms_old_ids)) {
                                $cms_old_ids = implode(',', $get_cms_old_ids);
                            } else {
                                $cms_old_ids = "";
                            }

                            $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                                ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                                ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                                ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                                ->select('acc_head_of_accounts.head_acc as main_acc_type', 'acc_head_of_acc_type.head_of_acc_type as main_account_title', 'acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                                ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                                ->first();

                            foreach ($years as $key => $year):

                                if (!empty($cms_old_ids)) {
                                    if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                        $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                    FROM transactions_drcr_ums
                                    WHERE detail_account_id IN ($cms_old_ids)
                                    AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                    AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                    AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                    AND TRUNC(transaction_date) BETWEEN
                                    (SELECT month_range_from
                                    FROM acc_financialyear_month_range 
                                    WHERE financial_year_code = ?)
                                    AND
                                    (SELECT month_range_to
                                    FROM acc_financialyear_month_range 
                                    WHERE financial_year_code = ?)", [$year, $year]);
                                    } else {
                                        $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                                    FROM transactions_drcr_ums
                                    WHERE detail_account_id IN ($cms_old_ids)
                                    AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                    AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                    AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                    AND TRUNC(transaction_date) BETWEEN
                                    (SELECT month_range_from
                                    FROM acc_financialyear_month_range 
                                    WHERE financial_year_code = ?)
                                    AND
                                    (SELECT month_range_to
                                    FROM acc_financialyear_month_range 
                                    WHERE financial_year_code = ?)", [$year, $year]);
                                    }
                                    $total_amount = $total_show[0]->balance;
                                    // $total_amount=1;

                                } else {
                                    $total_amount = 0;
                                }
                                //   echo number_format($total_amount);

                                $group_total[$year] += $total_amount;

                                $data_check[] = $total_amount;

                            endforeach;

                        endforeach;
                        // <!--Gl Total -->

                        // <!--Group Total -->
                        foreach ($years as $key => $year):

                            $grand_group_total[$year] += $group_total[$year];
                        // echo number_format($group_total[$year]);
                        // $group_total[$year]=0;

                        endforeach;
                    // <!--Group Total -->

                    // <!-- Group  -->
                    endforeach;

                    // <!--Head Total -->
                    foreach ($years as $key => $year):
                        $currentTotal = $grand_group_total[$year]; // Store the current total in a variable
                        $difference[$year] = $previousTotal[$year] - $currentTotal; // Calculate the difference
                        $previousTotal[$year] = $currentTotal;
                    // echo number_format($grand_group_total[$year]);
                    endforeach;
                // <!--Head Total -->

                endforeach; //head Acc 
                //   {{-- REVENUE MINUS EXPENSE END  --}}
                ?>

                <?php

                $get_head_acc_data = DB::table('acc_gl_accounts')
                    ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                    ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                    ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                    ->select('acc_gl_accounts.head_acc_type')
                    ->where('acc_gl_accounts.report_class', 'HUBSA0001')
                    ->whereNotIn('acc_gl_accounts.head_acc_type', ['301', '302'])
                    ->where('acc_gl_accounts.status', 'Active')
                    ->groupBy('acc_gl_accounts.head_acc_type')
                    ->orderby('acc_gl_accounts.head_acc_type', 'desc')
                    ->get();
                $second_loop_Total = [];

                foreach ($years as $key => $year) {
                    $second_loop_Total[$year] = 0;
                }

                foreach ($get_head_acc_data as $key => $headacc) { //Head Account Type

                    $grand_group_total = [];
                    $group_total = [];
                    foreach ($years as $key => $year) {
                        // $difference[$year]=0;
                        $grand_group_total[$year] = 0;
                    }

                    $get_group_acc_data = DB::table('acc_gl_accounts')
                        ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                        ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                        ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                        ->select('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
                        ->where('acc_gl_accounts.report_class', 'HUBSA0001')
                        ->where('acc_gl_accounts.status', 'Active')
                        ->where('acc_gl_accounts.head_acc_type', $headacc->head_acc_type)
                        ->groupBy('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
                        ->get();

                    $gl_total = [];
                    foreach ($years as $year) {
                        $gl_total[$year] = 0;
                    }
                ?>
                    <!-- //    Head Account  -->
                    <tr>
                        <td style="text-align:left;width:340px;font-size:16px;text-decoration:underline;"><?php
                                                                                                            $get_head_acc_type_title = DB::table('acc_head_of_acc_type')->where('head_of_acc_type_code', $headacc->head_acc_type)->first();
                                                                                                            echo $get_head_acc_type_title->head_of_acc_type; ?></td>
                        <td></td>
                        <?php foreach ($years as $year): ?>
                            <td style="text-align:left;"></td>
                        <?php endforeach; ?>
                    </tr>

                    <!-- // Group Account  -->
                    <?php
                    foreach ($get_group_acc_data as $item1):
                        foreach ($years as $key => $year) {
                            $group_total[$year] = 0;
                        }
                    ?>
                        <tr>
                            <td style="text-align:left;width:340px;border-bottom:1px solid black;"><?php echo $item1->group_acc; ?></td>
                            <td style="width:1px;border-bottom:1px solid black;"></td>
                            <?php $get_gl_acc_data = DB::table('acc_gl_accounts')
                                ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                                ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                                ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                                ->select('acc_gl_accounts.gl_acc_code')
                                ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
                                ->where('acc_gl_accounts.report_class', 'HUBSA0001')
                                ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
                                ->groupBy('acc_gl_accounts.gl_acc_code')
                                ->get();
                            ?>

                            <!-- Gl  -->
                            <?php
                            foreach ($get_gl_acc_data as $item2):
                                // $cms_old_ids = getValueForKey($item2->gl_acc_code, $old_ids);
                                $get_cms_old_ids = User::get_cms_old_ids_by_gl($item2->gl_acc_code);

                                if (!empty($get_cms_old_ids)) {
                                    $cms_old_ids = implode(',', $get_cms_old_ids);
                                } else {
                                    $cms_old_ids = "";
                                }
                                $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                                    ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                                    ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                                    ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                                    ->select('acc_head_of_accounts.head_acc as main_acc_type', 'acc_head_of_acc_type.head_of_acc_type as main_account_title', 'acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                                    ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                                    ->first(); ?>
                                <?php foreach ($years as $key => $year): ?>
                                    <?php
                                    if (!empty($cms_old_ids)) {
                                        if ($cms_old_ids != "vendor") {


                                            if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                                $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                                FROM transactions_drcr_ums
                                                WHERE detail_account_id IN ($cms_old_ids)
                                                AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                                AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                                AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                                AND TRUNC(transaction_date) BETWEEN
                                                        '1992-01-01'
                                                        AND
                                                            (SELECT month_range_to
                                                            FROM acc_financialyear_month_range 
                                                            WHERE financial_year_code = ?)", [$year]);
                                            } else {
                                                $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                                                FROM transactions_drcr_ums
                                                WHERE detail_account_id IN ($cms_old_ids)
                                                AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                                AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                                AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                                AND TRUNC(transaction_date) BETWEEN
                                                        '1992-01-01'
                                                        AND
                                                            (SELECT month_range_to
                                                            FROM acc_financialyear_month_range 
                                                            WHERE financial_year_code = ?)", [$year]);
                                            }
                                        } else {
                                            $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                                FROM transactions_drcr_ums
                                                WHERE detail_account_id IN (SELECT id FROM acc_vendor_profile)
                                                AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                                AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                                AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                                AND TRUNC(transaction_date) BETWEEN
                                                        '1992-01-01'
                                                        AND
                                                            (SELECT month_range_to
                                                            FROM acc_financialyear_month_range 
                                                            WHERE financial_year_code = ?)", [$year]);
                                        }
                                        $total_amount = $total_show[0]->balance;
                                        // $total_amount=1;

                                    } else {
                                        $total_amount = 0;
                                    }
                                    //  echo number_format($total_amount);

                                    $group_total[$year] += $total_amount;

                                    if ($item2->gl_acc_code == "10001") {
                                        $group_total[$year] += $previous_general_reserve[$year];
                                    }
                                    ?>

                                <?php endforeach; ?>
                            <?php endforeach; ?>
                            <!--Gl Total -->

                            <?php foreach ($years as $key => $year):
                                $grand_group_total[$year] += $group_total[$year]; ?>
                                <td style="text-align:center;border-bottom:1px solid black;width:110px;">
                                    <?php echo number_format($group_total[$year]); ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>

                        <!-- Group  -->
                    <?php endforeach; ?>
                    <!--Group Total -->
                    <tr>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:right;background-color:gray;color:white;"> Total</td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:gray"></td>
                        <?php foreach ($years as $key => $year):

                            $second_loop_Total[$year] += $grand_group_total[$year]; ?>
                            <td style="text-align:center;border-top:1px solid black;border-bottom:1px solid black;background-color:gray;color:white;">
                                <?php
                                echo number_format($grand_group_total[$year]);
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <!--Group Total -->
                <?php } ?> <!--Head Account Type-->


                <tr>
                    <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;font-size:11px;">Total Fund Balance,Reserves and Liabilities w/o Income Statement Balance</td>
                    <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:gray"></td>
                    <?php foreach ($years as $key => $year): ?>
                        <td style="text-align:center;border-top:1px solid black;border-bottom:1px solid black;">
                            <?php
                            echo number_format($second_loop_Total[$year]);
                            ?>
                        </td>
                    <?php endforeach; ?>
                </tr>

                <tr>
                    <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;">Income and Expenditure Account (Excess / Loss)</td>
                    <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:gray"></td>
                    <?php foreach ($years as $key => $year): ?>
                        <td style="text-align:center;border-top:1px solid black;border-bottom:1px solid black;">
                            <?php
                            echo number_format($difference[$year]);
                            ?>
                        </td>
                    <?php endforeach; ?>
                </tr>

                <tr>
                    <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;">Total Fund Balance,Reserves and Liabilities</td>
                    <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:gray"></td>
                    <?php foreach ($years as $key => $year): ?>
                        <td style="text-align:center;border-top:1px solid black;border-bottom:1px solid black;">
                            <?php
                            echo number_format($second_loop_Total[$year] + $difference[$year]);
                            ?>
                        </td>
                    <?php endforeach; ?>
                </tr>

            </tbody>

        </table>
    <?php
        return ob_get_clean();
    }

    private function getHtmlTable_balance_sheet_summarized_notes_report_pdf_month($sub_gl_data, $from_month, $to_month, $old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id)
    {
        function getValueForKey($key, $old_ids)
        {
            // Check if the key exists in the array
            if (array_key_exists($key, $old_ids)) {
                // Return the corresponding value
                return $old_ids[$key];
            } else {
                // Key not found
                return "Key not found";
            }
        }

        $months = $this->getMonthsBetween($from_month, $to_month);
        $previous_general_reserve = [];
        foreach ($months as $key => $month) {
            $previous_general_reserve[$month] = 0;
            $pre_general_reserve = DB::select("SELECT
                ABS((SELECT NVL(SUM(dr), 0) - NVL(SUM(cr), 0) AS balance
                FROM transactions_drcr_ums
                WHERE TRUNC(transaction_date)<'" . date('Y-m', strtotime($month)) . '-01' . "'
                AND detail_account_id IN (SELECT detail_account_id
                FROM coa_heads
                WHERE main_account_type IN ('Revenue', 'Expense')))) AS op_cr,
                TO_NUMBER(NULL) AS Dr,
                TO_NUMBER(NULL) AS Cr
                FROM dual");

            $previous_general_reserve[$month] = $pre_general_reserve[0]->op_cr;
        }

        $get_head_acc_data = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->select('acc_gl_accounts.head_acc_type')
            ->where('acc_gl_accounts.report_class', 'HUBSA0001')
            ->whereIn('acc_gl_accounts.head_acc_type', ['301', '302'])
            ->where('acc_gl_accounts.status', 'Active')
            ->groupBy('acc_gl_accounts.head_acc_type')
            ->orderby('acc_gl_accounts.head_acc_type', 'asc')
            ->limit(2)
            ->get();

        $previousTotal = [];
        foreach ($months as $key => $month) {
            $previousTotal[$month] = 0;
        }

        ob_start();
    ?>
        <table>

            <tbody>

                <?php
                foreach ($get_head_acc_data as $key => $headacc) { //Head Account Type

                    $grand_group_total = [];
                    // $group_total=[];
                    foreach ($months as $key => $month) {
                        $difference[$month] = 0;
                        // $group_total[$month]=0;
                        $grand_group_total[$month] = 0;
                    }

                    $get_group_acc_data = DB::table('acc_gl_accounts')
                        ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                        ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                        ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                        ->select('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
                        ->where('acc_gl_accounts.report_class', 'HUBSA0001')
                        ->where('acc_gl_accounts.status', 'Active')
                        ->where('acc_gl_accounts.head_acc_type', $headacc->head_acc_type)
                        ->groupBy('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
                        ->get();

                    //    $group_total=[];
                    $gl_total = [];
                    foreach ($months as $month) {
                        //    $group_total[$month]=0;
                        $gl_total[$month] = 0;
                    }
                ?>
                    <!-- //    Head Account  -->
                    <tr>
                        <td style="text-align:left;width:340px;font-size:16px;text-decoration:underline;"><?php
                                                                                                            $get_head_acc_type_title = DB::table('acc_head_of_acc_type')->where('head_of_acc_type_code', $headacc->head_acc_type)->first();
                                                                                                            echo $get_head_acc_type_title->head_of_acc_type; ?></td>
                        <td></td>
                        <?php foreach ($months as $month): ?>
                            <td style="text-align:left;"></td>
                        <?php endforeach; ?>
                    </tr>

                    <!-- // Group Account  -->
                    <?php
                    foreach ($get_group_acc_data as $item1):
                        foreach ($months as $key => $month) {
                            $group_total[$month] = 0;
                        }
                    ?>
                        <tr>
                            <td style="text-align:left;width:340px;border-bottom:1px solid black;"><?php echo $item1->group_acc; ?></td>
                            <td style="width:1px;border-bottom:1px solid black;"></td>
                            <?php $get_gl_acc_data = DB::table('acc_gl_accounts')
                                ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                                ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                                ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                                ->select('acc_gl_accounts.gl_acc_code')
                                ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
                                ->where('acc_gl_accounts.report_class', 'HUBSA0001')
                                ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
                                ->groupBy('acc_gl_accounts.gl_acc_code')
                                ->get();
                            ?>

                            <!-- Gl  -->
                            <?php
                            foreach ($get_gl_acc_data as $item2):
                                // $cms_old_ids = getValueForKey($item2->gl_acc_code, $old_ids);
                                $get_cms_old_ids = User::get_cms_old_ids_by_gl($item2->gl_acc_code);

                                if (!empty($get_cms_old_ids)) {
                                    $cms_old_ids = implode(',', $get_cms_old_ids);
                                } else {
                                    $cms_old_ids = "";
                                }

                                $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                                    ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                                    ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                                    ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                                    ->select('acc_head_of_accounts.head_acc as main_acc_type', 'acc_head_of_acc_type.head_of_acc_type as main_account_title', 'acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                                    ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                                    ->first(); ?>
                                <?php foreach ($months as $key => $month): ?>
                                    <?php
                                    if (!empty($cms_old_ids)) {
                                        if ($cms_old_ids != "vendor") {


                                            if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                                $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                                FROM transactions_drcr_ums
                                                WHERE detail_account_id IN ($cms_old_ids)
                                                AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                                AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                                AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                                AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_month . "'");
                                            } else {
                                                $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                                                FROM transactions_drcr_ums
                                                WHERE detail_account_id IN ($cms_old_ids)
                                                AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                                AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                                AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                                AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_month . "'");
                                            }
                                        } else {
                                            $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                                FROM transactions_drcr_ums
                                                WHERE detail_account_id IN (SELECT id FROM acc_vendor_profile)
                                                AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                                AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                                AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                                AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_month . "'");
                                        }
                                        $total_amount = $total_show[0]->balance;
                                        // $total_amount=1;

                                    } else {
                                        $total_amount = 0;
                                    }
                                    //  echo number_format($total_amount);

                                    $group_total[$month] += $total_amount;
                                    ?>

                                <?php endforeach; ?>
                            <?php endforeach; ?>
                            <!--Gl Total -->

                            <?php foreach ($months as $key => $month):
                                $grand_group_total[$month] += $group_total[$month]; ?>
                                <td style="text-align:center;border-bottom:1px solid black;width:110px;">
                                    <?php echo number_format($group_total[$month]); ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>

                        <!-- Group  -->
                    <?php endforeach; ?>
                    <!--Group Total -->
                    <tr>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:right;background-color:gray;color:white;"> Total</td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:gray"></td>
                        <?php foreach ($months as $key => $month):
                            $currentTotal = $grand_group_total[$month]; // Store the current total in a variable
                            $difference[$month] = $currentTotal + $previousTotal[$month]; // Calculate the difference
                            $previousTotal[$month] = $currentTotal; ?>
                            <td style="text-align:center;border-top:1px solid black;border-bottom:1px solid black;background-color:gray;color:white;">
                                <?php
                                echo number_format($grand_group_total[$month]);
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <!--Group Total -->
                <?php } ?> <!--Head Account Type-->

                <tr>
                    <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;"> Total Assets</td>
                    <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:gray"></td>
                    <?php foreach ($months as $key => $month): ?>
                        <td style="text-align:center;border-top:1px solid black;border-bottom:1px solid black;">
                            <?php
                            echo number_format($difference[$month]);
                            ?>
                        </td>
                    <?php endforeach; ?>
                </tr>

                <tr>
                    <td style="font-weight:900;text-align:left;width:340px;font-size:13px;" colspan="2"> TOTAL FUND BALANCE,RESERVES AND LIABILITIES</td>
                </tr>

                <!-- {{-- *******Second Loop Start****** --}} -->
                <?php

                // {{-- REVENUE MINUS EXPENSE START  --}}

                $get_head_acc_data = DB::table('acc_gl_accounts')
                    ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                    ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                    ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                    // ->join('acc_group_accounts', 'acc_head_of_accounts.head_acc_code', '=', 'acc_group_accounts.assign_head_acc')
                    ->select('acc_group_accounts.assign_head_acc')
                    ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                    ->where('acc_gl_accounts.report_class', 'HUISA0001')
                    ->where('acc_gl_accounts.status', 'Active')
                    ->groupBy('acc_group_accounts.assign_head_acc')
                    ->orderby('acc_group_accounts.assign_head_acc', 'asc')
                    ->get();

                //Head Acc
                $previousTotal = [];
                foreach ($months as $month) {
                    $previousTotal[$month] = 0;
                }

                foreach ($get_head_acc_data as $key => $headacc) :
                    $grand_group_total = [];
                    $group_total = [];
                    foreach ($months as $month) {
                        $difference[$month] = 0;
                        // $group_total[$year]=0;
                        $grand_group_total[$month] = 0;
                    }

                    // if ($key==1) {
                    //     dd($group_total);
                    //     # code...
                    // }

                    $get_head_title = DB::table('acc_head_of_accounts')->where('head_acc_code', $headacc->assign_head_acc)->first();

                    foreach ($months as $month):
                    endforeach;

                    $get_group_acc_data = DB::table('acc_gl_accounts')
                        ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                        ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                        ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                        ->select('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
                        ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                        ->where('acc_gl_accounts.report_class', 'HUISA0001')
                        ->where('acc_gl_accounts.status', 'Active')
                        ->where('acc_group_accounts.assign_head_acc', $headacc->assign_head_acc)
                        ->groupBy('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
                        ->get();

                    // Group Account 

                    foreach ($get_group_acc_data as $item1):

                        foreach ($months as $month) {
                            $group_total[$month] = 0;
                        }

                        $get_gl_acc_data = DB::table('acc_gl_accounts')
                            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                            ->select('acc_gl_accounts.gl_acc_code')
                            ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
                            ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                            ->where('acc_gl_accounts.report_class', 'HUISA0001')
                            ->where('acc_gl_accounts.status', 'Active')
                            ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
                            ->groupBy('acc_gl_accounts.gl_acc_code')
                            ->get();

                        // <!-- Gl  -->

                        foreach ($get_gl_acc_data as $item2):
                            // $cms_old_ids = getValueForKey($item2->gl_acc_code, $old_ids);
                            $get_cms_old_ids = \App\Models\User::get_cms_old_ids_by_gl($item2->gl_acc_code);
                            if (!empty($get_cms_old_ids)) {
                                $cms_old_ids = implode(',', $get_cms_old_ids);
                            } else {
                                $cms_old_ids = "";
                            }

                            $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                                ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                                ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                                ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                                ->select('acc_head_of_accounts.head_acc as main_acc_type', 'acc_head_of_acc_type.head_of_acc_type as main_account_title', 'acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                                ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                                ->first();


                            foreach ($months as $key => $month):

                                if (!empty($cms_old_ids)) {
                                    if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                        $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                        FROM transactions_drcr_ums
                                        WHERE detail_account_id IN ($cms_old_ids)
                                        AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                        AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                        AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                        AND TRUNC(transaction_date) BETWEEN '" . $from_month . "' and '" . $to_month . "'");
                                    } else {
                                        $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                                        FROM transactions_drcr_ums
                                        WHERE detail_account_id IN ($cms_old_ids)
                                        AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                        AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                        AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                        AND TRUNC(transaction_date) BETWEEN '" . $from_month . "' and '" . $to_month . "'");
                                    }
                                    $total_amount = $total_show[0]->balance;
                                    // $total_amount=1;

                                } else {
                                    $total_amount = 0;
                                }
                                //   echo number_format($total_amount);

                                $group_total[$month] += $total_amount;

                                $data_check[] = $total_amount;
                            //   dd($group_total,$item1->group_acc,$cms_old_ids,$data_check);

                            endforeach;

                        endforeach;
                        // <!--Gl Total -->

                        // <!--Group Total -->
                        foreach ($months as $key => $month):

                            $grand_group_total[$month] += $group_total[$month];
                        // echo number_format($group_total[$year]);
                        // $group_total[$year]=0;

                        endforeach;
                    // <!--Group Total -->

                    // <!-- Group  -->
                    endforeach;

                    // <!--Head Total -->
                    foreach ($months as $key => $month):
                        $currentTotal = $grand_group_total[$month]; // Store the current total in a variable
                        $difference[$month] = $previousTotal[$month] - $currentTotal; // Calculate the difference
                        $previousTotal[$month] = $currentTotal;
                    // echo number_format($grand_group_total[$year]);
                    endforeach;
                // <!--Head Total -->

                endforeach; //head Acc 
                //    {{-- REVENUE MINUS EXPENSE END  --}}

                ?>
                <?php
                $get_head_acc_data = DB::table('acc_gl_accounts')
                    ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                    ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                    ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                    ->select('acc_gl_accounts.head_acc_type')
                    ->where('acc_gl_accounts.report_class', 'HUBSA0001')
                    ->whereNotIn('acc_gl_accounts.head_acc_type', ['301', '302'])
                    ->where('acc_gl_accounts.status', 'Active')
                    ->groupBy('acc_gl_accounts.head_acc_type')
                    ->orderby('acc_gl_accounts.head_acc_type', 'desc')
                    ->get();

                $second_loop_Total = [];
                foreach ($months as $key => $month) {
                    $second_loop_Total[$month] = 0;
                }

                foreach ($get_head_acc_data as $key => $headacc) { //Head Account Type

                    $grand_group_total = [];
                    $group_total = [];
                    foreach ($months as $key => $month) {
                        // $difference[$month]=0;
                        // $group_total[$month]=0;
                        $grand_group_total[$month] = 0;
                    }

                    $get_group_acc_data = DB::table('acc_gl_accounts')
                        ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                        ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                        ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                        ->select('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
                        ->where('acc_gl_accounts.report_class', 'HUBSA0001')
                        ->where('acc_gl_accounts.status', 'Active')
                        ->where('acc_gl_accounts.head_acc_type', $headacc->head_acc_type)
                        ->groupBy('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
                        ->get();

                    $gl_total = [];
                    foreach ($months as $month) {
                        $gl_total[$month] = 0;
                    }
                ?>
                    <!-- //    Head Account  -->
                    <tr>
                        <td style="text-align:left;width:340px;font-size:16px;text-decoration:underline;"><?php
                                                                                                            $get_head_acc_type_title = DB::table('acc_head_of_acc_type')->where('head_of_acc_type_code', $headacc->head_acc_type)->first();
                                                                                                            echo $get_head_acc_type_title->head_of_acc_type; ?></td>
                        <td></td>
                        <?php foreach ($months as $month): ?>
                            <td style="text-align:left;"></td>
                        <?php endforeach; ?>
                    </tr>

                    <!-- // Group Account  -->
                    <?php
                    foreach ($get_group_acc_data as $item1):
                        foreach ($months as $key => $month) {
                            $group_total[$month] = 0;
                        }
                    ?>
                        <tr>
                            <td style="text-align:left;width:340px;border-bottom:1px solid black;"><?php echo $item1->group_acc; ?></td>
                            <td style="width:1px;border-bottom:1px solid black;"></td>
                            <?php $get_gl_acc_data = DB::table('acc_gl_accounts')
                                ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                                ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                                ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                                ->select('acc_gl_accounts.gl_acc_code')
                                ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
                                ->where('acc_gl_accounts.report_class', 'HUBSA0001')
                                ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
                                ->groupBy('acc_gl_accounts.gl_acc_code')
                                ->get();
                            ?>

                            <!-- Gl  -->
                            <?php
                            foreach ($get_gl_acc_data as $item2):
                                // $cms_old_ids = getValueForKey($item2->gl_acc_code, $old_ids);
                                $get_cms_old_ids = User::get_cms_old_ids_by_gl($item2->gl_acc_code);
                                if (!empty($get_cms_old_ids)) {
                                    $cms_old_ids = implode(',', $get_cms_old_ids);
                                } else {
                                    $cms_old_ids = "";
                                }

                                $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                                    ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                                    ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                                    ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                                    ->select('acc_head_of_accounts.head_acc as main_acc_type', 'acc_head_of_acc_type.head_of_acc_type as main_account_title', 'acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                                    ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                                    ->first(); ?>
                                <?php foreach ($months as $key => $month): ?>
                                    <?php
                                    if (!empty($cms_old_ids)) {
                                        if ($cms_old_ids != "vendor") {


                                            if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                                $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                            FROM transactions_drcr_ums
                                            WHERE detail_account_id IN ($cms_old_ids)
                                            AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                            AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                            AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                            AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_month . "'");
                                            } else {
                                                $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                                            FROM transactions_drcr_ums
                                            WHERE detail_account_id IN ($cms_old_ids)
                                            AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                            AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                            AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                            AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_month . "'");
                                            }
                                        } else {
                                            $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                            FROM transactions_drcr_ums
                                            WHERE detail_account_id IN (SELECT id FROM acc_vendor_profile)
                                            AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                            AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                            AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                            AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_month . "'");
                                        }
                                        $total_amount = $total_show[0]->balance;
                                        // $total_amount=1;

                                    } else {
                                        $total_amount = 0;
                                    }
                                    //  echo number_format($total_amount);

                                    $group_total[$month] += $total_amount;

                                    if ($item2->gl_acc_code == "10001") {
                                        $group_total[$month] += $previous_general_reserve[$month];
                                    }
                                    ?>

                                <?php endforeach; ?>
                            <?php endforeach; ?>
                            <!--Gl Total -->

                            <?php foreach ($months as $key => $month):
                                $grand_group_total[$month] += $group_total[$month]; ?>
                                <td style="text-align:center;border-bottom:1px solid black;width:110px;">
                                    <?php echo number_format($group_total[$month]); ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>

                        <!-- Group  -->
                    <?php endforeach; ?>
                    <!--Group Total -->
                    <tr>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:right;background-color:gray;color:white;"> Total</td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:gray"></td>
                        <?php foreach ($months as $key => $month):

                            $second_loop_Total[$month] += $grand_group_total[$month]; ?>
                            <td style="text-align:center;border-top:1px solid black;border-bottom:1px solid black;background-color:gray;color:white;">
                                <?php
                                echo number_format($grand_group_total[$month]);
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <!--Group Total -->
                <?php } ?> <!--Head Account Type-->

                <tr>
                    <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;font-size:11px;">Total Fund Balance,Reserves and Liabilities w/o Income Statement Balance</td>
                    <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:gray"></td>
                    <?php foreach ($months as $key => $month): ?>
                        <td style="text-align:center;border-top:1px solid black;border-bottom:1px solid black;">
                            <?php
                            echo number_format($second_loop_Total[$month]);
                            ?>
                        </td>
                    <?php endforeach; ?>
                </tr>

                <tr>
                    <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;">Income and Expenditure Account (Excess / Loss)</td>
                    <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:gray"></td>
                    <?php foreach ($months as $key => $month): ?>
                        <td style="text-align:center;border-top:1px solid black;border-bottom:1px solid black;">
                            <?php
                            echo number_format($difference[$month]);
                            ?>
                        </td>
                    <?php endforeach; ?>
                </tr>

                <tr>
                    <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;">Total Fund Balance,Reserves and Liabilities</td>
                    <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:gray"></td>
                    <?php foreach ($months as $key => $month): ?>
                        <td style="text-align:center;border-top:1px solid black;border-bottom:1px solid black;">
                            <?php
                            echo number_format($second_loop_Total[$month] + $difference[$month]);
                            ?>
                        </td>
                    <?php endforeach; ?>
                </tr>

            </tbody>

        </table>
    <?php
        return ob_get_clean();
    }

    private function getHtmlTable_balance_sheet_summarized_notes_report_pdf_date($sub_gl_data, $from_date, $to_date, $old_ids, $r_project_id, $r_faculty_id, $r_institute_id, $r_department_id)
    {
        function getValueForKey($key, $old_ids)
        {
            // Check if the key exists in the array
            if (array_key_exists($key, $old_ids)) {
                // Return the corresponding value
                return $old_ids[$key];
            } else {
                // Key not found
                return "Key not found";
            }
        }

        $previous_general_reserve = 0;
        $pre_general_reserve = DB::select("SELECT
                    ABS((SELECT NVL(SUM(dr), 0) - NVL(SUM(cr), 0) AS balance
                         FROM transactions_drcr_ums
                         WHERE TRUNC(transaction_date)<'" . date('Y-m-d', strtotime($from_date)) . "'
                           AND detail_account_id IN (SELECT detail_account_id
                           FROM coa_heads
                           WHERE main_account_type IN ('Revenue', 'Expense')))) AS op_cr,
                    TO_NUMBER(NULL) AS Dr,
                    TO_NUMBER(NULL) AS Cr
                FROM dual");

        $previous_general_reserve = $pre_general_reserve[0]->op_cr;

        $get_head_acc_data = DB::table('acc_gl_accounts')
            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
            ->select('acc_gl_accounts.head_acc_type')
            ->where('acc_gl_accounts.report_class', 'HUBSA0001')
            ->whereIn('acc_gl_accounts.head_acc_type', ['301', '302'])
            ->where('acc_gl_accounts.status', 'Active')
            ->groupBy('acc_gl_accounts.head_acc_type')
            ->orderby('acc_gl_accounts.head_acc_type', 'asc')
            ->limit(2)
            ->get();

        $previousTotal = [];
        $previousTotal = 0;

        ob_start();
    ?>
        <table>

            <tbody>

                <?php
                foreach ($get_head_acc_data as $key => $headacc) { //Head Account Type

                    $difference = 0;
                    $grand_group_total = 0;

                    $get_group_acc_data = DB::table('acc_gl_accounts')
                        ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                        ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                        ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                        ->select('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
                        ->where('acc_gl_accounts.report_class', 'HUBSA0001')
                        ->where('acc_gl_accounts.status', 'Active')
                        ->where('acc_gl_accounts.head_acc_type', $headacc->head_acc_type)
                        ->groupBy('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
                        ->get();

                    $gl_total = [];
                    $gl_total = 0;
                ?>
                    <!-- //    Head Account  -->
                    <tr>
                        <td style="text-align:left;width:340px;font-size:16px;text-decoration:underline;color:red;">
                            <?php
                            $get_head_acc_type_title = DB::table('acc_head_of_acc_type')->where('head_of_acc_type_code', $headacc->head_acc_type)->first();
                            echo $get_head_acc_type_title->head_of_acc_type; ?>
                        </td>
                        <td></td>
                        <td style="text-align:left;"></td>
                    </tr>

                    <!-- // Group Account  -->
                    <?php
                    foreach ($get_group_acc_data as $item1):

                        $group_total = 0;
                    ?>
                        <tr>
                            <td style="text-align:left;width:340px;border-bottom:1px solid black;"><?php echo $item1->group_acc; ?></td>
                            <td style="width:1px;border-bottom:1px solid black;"></td>
                            <?php $get_gl_acc_data = DB::table('acc_gl_accounts')
                                ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                                ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                                ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                                ->select('acc_gl_accounts.gl_acc_code')
                                ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
                                ->where('acc_gl_accounts.report_class', 'HUBSA0001')
                                ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
                                ->groupBy('acc_gl_accounts.gl_acc_code')
                                ->get();
                            ?>

                            <!-- Gl  -->
                            <?php
                            foreach ($get_gl_acc_data as $item2):
                                // $cms_old_ids = getValueForKey($item2->gl_acc_code, $old_ids);
                                $get_cms_old_ids = User::get_cms_old_ids_by_gl($item2->gl_acc_code);

                                if (!empty($get_cms_old_ids)) {
                                    $cms_old_ids = implode(',', $get_cms_old_ids);
                                } else {
                                    $cms_old_ids = "";
                                }

                                $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                                    ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                                    ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                                    ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                                    ->select('acc_head_of_accounts.head_acc as main_acc_type', 'acc_head_of_acc_type.head_of_acc_type as main_account_title', 'acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                                    ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                                    ->first(); ?>
                                <?php
                                if (!empty($cms_old_ids)) {
                                    if ($cms_old_ids != "vendor") {

                                        if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                            $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                    FROM transactions_drcr_ums
                                    WHERE detail_account_id IN ($cms_old_ids)
                                    AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                    AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                    AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                    AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_date . "'");
                                        } else {
                                            $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                                    FROM transactions_drcr_ums
                                    WHERE detail_account_id IN ($cms_old_ids)
                                    AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                    AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                    AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                    AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_date . "'");
                                        }
                                    } else {
                                        $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                    FROM transactions_drcr_ums
                                    WHERE detail_account_id IN (SELECT id FROM acc_vendor_profile)
                                    AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                    AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                    AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                    AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_date . "'");
                                    }
                                    $total_amount = $total_show[0]->balance;
                                    // $total_amount=1;

                                } else {
                                    $total_amount = 0;
                                }
                                //  echo number_format($total_amount);

                                $group_total += $total_amount;
                                ?>

                            <?php endforeach; ?>
                            <!--Gl Total -->

                            <?php
                            $grand_group_total += $group_total; ?>
                            <td style="text-align:right;border-bottom:1px solid black;width:110px;">
                                <?php echo number_format($group_total); ?>
                            </td>
                        </tr>

                        <!-- Group  -->
                    <?php endforeach; ?>
                    <!--Group Total -->
                    <tr>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;background-color:#00c292;color:#fff;"> Total</td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:#00c292;text-align:right;"></td>
                        <?php
                        $currentTotal = $grand_group_total; // Store the current total in a variable
                        $difference = $currentTotal + $previousTotal; // Calculate the difference
                        $previousTotal = $currentTotal; ?>
                        <td style="text-align:right;border-top:1px solid black;border-bottom:1px solid black;background-color:#00c292;color:#fff;">
                            <?php
                            echo number_format($grand_group_total);
                            ?>
                        </td>
                    </tr>
                    <!--Group Total -->
                <?php } ?> <!--Head Account Type-->

                <tr>
                    <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;background-color:#03a9f3;color:#000;"> Total Assets</td>
                    <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:#03a9f3;text-align:right;color:#000;"></td>
                    <td style="text-align:right;border-top:1px solid black;border-bottom:1px solid black;background-color:#03a9f3;color:#000;">
                        <?php
                        echo number_format($difference);
                        ?>
                    </td>
                </tr>

                <tr>
                    <td style="font-weight:900;text-align:left;width:340px;font-size:13px;background-color:#00c292;" colspan="2"> TOTAL FUND BALANCE,RESERVES AND LIABILITIES</td>
                </tr>

                <!-- {{-- *******Second Loop Start****** --}} -->

                <?php

                // {{-- REVENUE MINUS EXPENSE START  --}}

                $get_head_acc_data = DB::table('acc_gl_accounts')
                    ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                    ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                    ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                    // ->join('acc_group_accounts', 'acc_head_of_accounts.head_acc_code', '=', 'acc_group_accounts.assign_head_acc')
                    ->select('acc_group_accounts.assign_head_acc')
                    ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                    ->where('acc_gl_accounts.report_class', 'HUISA0001')
                    ->where('acc_gl_accounts.status', 'Active')
                    ->groupBy('acc_group_accounts.assign_head_acc')
                    ->orderby('acc_group_accounts.assign_head_acc', 'asc')
                    ->get();

                //head Acc
                $previousTotal = [];
                $previousTotal = 0;

                foreach ($get_head_acc_data as $key => $headacc) :
                    $grand_group_total = [];
                    $group_total = [];
                    $difference = 0;
                    // $group_total[$year]=0;
                    $grand_group_total = 0;

                    // if ($key==1) {
                    //     dd($group_total);
                    //     # code...
                    // }

                    $get_head_title = DB::table('acc_head_of_accounts')->where('head_acc_code', $headacc->assign_head_acc)->first();

                    $get_group_acc_data = DB::table('acc_gl_accounts')
                        ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                        ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                        ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                        ->select('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
                        ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                        ->where('acc_gl_accounts.report_class', 'HUISA0001')
                        ->where('acc_gl_accounts.status', 'Active')
                        ->where('acc_group_accounts.assign_head_acc', $headacc->assign_head_acc)
                        ->groupBy('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
                        ->get();

                    // Group Account 

                    foreach ($get_group_acc_data as $item1):

                        $group_total = 0;

                        $get_gl_acc_data = DB::table('acc_gl_accounts')
                            ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                            ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                            ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                            ->select('acc_gl_accounts.gl_acc_code')
                            ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
                            ->where('acc_report_class.summarized_or_annexure_report', 'ANNEXURE')
                            ->where('acc_gl_accounts.report_class', 'HUISA0001')
                            ->where('acc_gl_accounts.status', 'Active')
                            ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
                            ->groupBy('acc_gl_accounts.gl_acc_code')
                            ->get();

                        // <!-- Gl  -->

                        foreach ($get_gl_acc_data as $item2):
                            // $cms_old_ids = getValueForKey($item2->gl_acc_code, $old_ids);
                            $get_cms_old_ids = \App\Models\User::get_cms_old_ids_by_gl($item2->gl_acc_code);
                            if (!empty($get_cms_old_ids)) {
                                $cms_old_ids = implode(',', $get_cms_old_ids);
                            } else {
                                $cms_old_ids = "";
                            }

                            $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                                ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                                ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                                ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                                ->select('acc_head_of_accounts.head_acc as main_acc_type', 'acc_head_of_acc_type.head_of_acc_type as main_account_title', 'acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                                ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                                ->first();

                            if (!empty($cms_old_ids)) {
                                if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                    $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                FROM transactions_drcr_ums
                                WHERE detail_account_id IN ($cms_old_ids)
                                AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                AND TRUNC(transaction_date) BETWEEN '" . $from_date . "' and '" . $to_date . "'");
                                } else {
                                    $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                                FROM transactions_drcr_ums
                                WHERE detail_account_id IN ($cms_old_ids)
                                AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                AND TRUNC(transaction_date) BETWEEN '" . $from_date . "' and '" . $to_date . "'");
                                }
                                $total_amount = $total_show[0]->balance;
                                // $total_amount=1;

                            } else {
                                $total_amount = 0;
                            }
                            //   echo number_format($total_amount);

                            $group_total += $total_amount;

                            $data_check[] = $total_amount;

                        endforeach;
                        // <!--Gl Total -->

                        // <!--Group Total -->

                        $grand_group_total += $group_total;
                    // echo number_format($group_total[$year]);
                    // $group_total[$year]=0;

                    // <!--Group Total -->

                    // <!-- Group  -->
                    endforeach;

                    // <!--Head Total -->
                    $currentTotal = $grand_group_total; // Store the current total in a variable
                    $difference = $previousTotal - $currentTotal; // Calculate the difference
                    $previousTotal = $currentTotal;
                // echo number_format($grand_group_total[$year]);
                // <!--Head Total -->

                endforeach; //head Acc 
                //    {{-- REVENUE MINUS EXPENSE END  --}}

                ?>

                <?php
                $get_head_acc_data = DB::table('acc_gl_accounts')
                    ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                    ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                    ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                    ->select('acc_gl_accounts.head_acc_type')
                    ->where('acc_gl_accounts.report_class', 'HUBSA0001')
                    ->whereNotIn('acc_gl_accounts.head_acc_type', ['301', '302'])
                    ->where('acc_gl_accounts.status', 'Active')
                    ->groupBy('acc_gl_accounts.head_acc_type')
                    ->orderby('acc_gl_accounts.head_acc_type', 'desc')
                    ->get();

                $second_loop_Total = [];
                $second_loop_Total = 0;
                foreach ($get_head_acc_data as $key => $headacc) { //Head Account Type

                    // $difference=0;
                    $grand_group_total = 0;

                    $get_group_acc_data = DB::table('acc_gl_accounts')
                        ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                        ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                        ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                        ->select('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
                        ->where('acc_gl_accounts.report_class', 'HUBSA0001')
                        ->where('acc_gl_accounts.status', 'Active')
                        ->where('acc_gl_accounts.head_acc_type', $headacc->head_acc_type)
                        ->groupBy('acc_group_accounts.group_acc', 'acc_group_accounts.group_acc_code')
                        ->get();

                    $gl_total = [];

                    $gl_total = 0;
                ?>
                    <!-- //    Head Account  -->
                    <tr>
                        <td style="text-align:left;width:340px;font-size:16px;text-decoration:underline;color:red;">
                            <?php
                            $get_head_acc_type_title = DB::table('acc_head_of_acc_type')->where('head_of_acc_type_code', $headacc->head_acc_type)->first();
                            echo $get_head_acc_type_title->head_of_acc_type; ?>
                        </td>
                        <td></td>
                        <td style="text-align:left;"></td>
                    </tr>

                    <!-- // Group Account  -->
                    <?php
                    foreach ($get_group_acc_data as $item1):
                        $group_total = 0;
                    ?>
                        <tr>
                            <td style="text-align:left;width:340px;border-bottom:1px solid black;"><?php echo $item1->group_acc; ?></td>
                            <td style="width:1px;border-bottom:1px solid black;"></td>
                            <?php $get_gl_acc_data = DB::table('acc_gl_accounts')
                                ->join('acc_group_accounts', 'acc_gl_accounts.group_acc_is_bs', '=', 'acc_group_accounts.group_acc_code')
                                ->join('acc_report_class', 'acc_gl_accounts.report_class', '=', 'acc_report_class.define_class_code')
                                ->join('acc_sub_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                                ->select('acc_gl_accounts.gl_acc_code')
                                ->addSelect(DB::raw('MAX(acc_gl_accounts.gl_acc) as gl_acc'))
                                ->where('acc_gl_accounts.report_class', 'HUBSA0001')
                                ->where('acc_group_accounts.group_acc_code', $item1->group_acc_code)
                                ->groupBy('acc_gl_accounts.gl_acc_code')
                                ->get();
                            ?>

                            <!-- Gl  -->
                            <?php
                            foreach ($get_gl_acc_data as $item2):
                                // $cms_old_ids = getValueForKey($item2->gl_acc_code, $old_ids);
                                $get_cms_old_ids = User::get_cms_old_ids_by_gl($item2->gl_acc_code);
                                if (!empty($get_cms_old_ids)) {
                                    $cms_old_ids = implode(',', $get_cms_old_ids);
                                } else {
                                    $cms_old_ids = "";
                                }

                                $get_gl_report_class = DB::table('acc_sub_gl_accounts')
                                    ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
                                    ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                                    ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                                    ->select('acc_head_of_accounts.head_acc as main_acc_type', 'acc_head_of_acc_type.head_of_acc_type as main_account_title', 'acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                                    ->where('acc_gl_accounts.gl_acc_code', $item2->gl_acc_code)
                                    ->first(); ?>
                                <?php
                                if (!empty($cms_old_ids)) {
                                    if ($cms_old_ids != "vendor") {


                                        if ($get_gl_report_class->main_acc_type == 'RESERVE' || $get_gl_report_class->main_acc_type == 'LIABILITIES' || $get_gl_report_class->main_acc_type == 'REVENUE') {
                                            $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                    FROM transactions_drcr_ums
                                    WHERE detail_account_id IN ($cms_old_ids)
                                    AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                    AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                    AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                    AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_date . "'");
                                        } else {
                                            $total_show = DB::select("SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                                    FROM transactions_drcr_ums
                                    WHERE detail_account_id IN ($cms_old_ids)
                                    AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                    AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                    AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                    AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_date . "'");
                                        }
                                    } else {
                                        $total_show = DB::select("SELECT nvl(sum(cr),0)-nvl(sum(dr),0) as balance
                                    FROM transactions_drcr_ums
                                    WHERE detail_account_id IN (SELECT id FROM acc_vendor_profile)
                                    AND (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0)
                                    AND (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
                                    AND (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
                                    AND TRUNC(transaction_date) BETWEEN '1992-01-01' and '" . $to_date . "'");
                                    }
                                    $total_amount = $total_show[0]->balance;
                                    // $total_amount=1;

                                } else {
                                    $total_amount = 0;
                                }
                                //  echo number_format($total_amount);

                                $group_total += $total_amount;

                                if ($item2->gl_acc_code == "10001") {
                                    $group_total += $previous_general_reserve;
                                }
                                ?>

                            <?php endforeach; ?>
                            <!--Gl Total -->

                            <?php
                            $grand_group_total += $group_total; ?>
                            <td style="text-align:right;border-bottom:1px solid black;width:110px;">
                                <?php echo number_format($group_total); ?>
                            </td>
                        </tr>

                        <!-- Group  -->
                    <?php endforeach; ?>
                    <!--Group Total -->
                    <tr>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:right;background-color:#00c292;color:#000;text-align:left;"> Total</td>
                        <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:#00c292;color:#000;text-align:right;"></td>
                        <?php

                        $second_loop_Total += $grand_group_total; ?>
                        <td style="text-align:center;border-top:1px solid black;border-bottom:1px solid black;background-color:#00c292;color:#000;text-align:right;">
                            <?php
                            echo number_format($grand_group_total);
                            ?>
                        </td>
                    </tr>
                    <!--Group Total -->
                <?php } ?> <!--Head Account Type-->

                <tr>
                    <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;font-size:11px;background-color:#03a9f3;color:#fff;"> Total Fund Balance,Reserves & Liabilities w/o Income Statement Balance</td>
                    <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:#03a9f3;color:#fff;text-align:right;"></td>
                    <td style="text-align:center;border-top:1px solid black;border-bottom:1px solid black;background-color:#03a9f3;color:#fff;text-align:right;">
                        <?php
                        echo number_format($second_loop_Total);
                        ?>
                    </td>
                </tr>

                <tr>
                    <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;background-color:#03a9f3;color:#fff;"> Income & Expenditure Account (Excess / Loss)</td>
                    <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:#03a9f3;color:#fff;text-align:right;"></td>
                    <td style="text-align:center;border-top:1px solid black;border-bottom:1px solid black;background-color:#03a9f3;color:#fff;text-align:right;">
                        <?php
                        echo number_format($difference);
                        ?>
                    </td>
                </tr>

                <tr>
                    <td style="border-top:1px solid black;border-bottom:1px solid black;font-weight:900;text-align:left;background-color:#03a9f3;color:#fff;"> Total Fund Balance,Reserves and Liabilities</td>
                    <td style="border-top:1px solid black;border-bottom:1px solid black;background-color:#03a9f3;color:#fff;"></td>
                    <td style="text-align:right;border-top:1px solid black;border-bottom:1px solid black;background-color:#03a9f3;color:#fff;">
                        <?php
                        echo number_format($second_loop_Total + $difference);
                        ?>
                    </td>
                </tr>

            </tbody>

        </table>
<?php
        return ob_get_clean();
    }
    //   ***Balance Sheet Summarized
}

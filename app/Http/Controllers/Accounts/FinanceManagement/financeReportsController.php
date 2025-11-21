<?php

namespace App\Http\Controllers\Accounts\FinanceManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Accounts\Finance\HeadChartOfAccount;
use App\Models\Accounts\Finance\ChartOfAccount;
use App\Models\Accounts\Finance\AssignChartOfAccountToCompany;
use App\Models\Accounts\Finance\AssignChartOfAccountToHead;
use App\Models\Accounts\Finance\ReportHeadTitle;
use App\Models\Accounts\Finance\ReportClass;
use App\Models\Accounts\Finance\ParticularsForReportClass;
use App\Models\Accounts\Finance\AssignParticularsToReportClass;
use App\Models\Accounts\Finance\HeadOfAccount;
use App\Models\Accounts\Finance\AssignHeadAccountReportHC;
use App\Models\Accounts\Finance\HeadAccountType;
use App\Models\Accounts\Finance\AssignAccountTypeReportHC;
use App\Models\Accounts\Finance\GroupAccounts;
use App\Models\Accounts\Finance\AssignGroupAccountType;
use App\Models\Accounts\Finance\GlAccountsNature;
use App\Models\Accounts\Finance\GLAccountCodeRange;
use App\Models\Accounts\Finance\SubGLAccountCodeRange;
use App\Models\Accounts\Finance\AssignNoRangeDeptACodeC;
use App\Models\Accounts\Finance\AssignNoRangeGroupDeptACodeC;
use App\Models\Accounts\Finance\GLAccounts;
use App\Models\Accounts\Finance\SubGLAccounts;
use App\Models\Accounts\Finance\AssignGLAccToReportChartoaStr;
use App\Models\User;
use Redirect;
use PDF;

class financeReportsController extends Controller
{

    public function ReportsRevenue()
    {
        return view('accounts.finance.purchase_management_system.reports');
    }



    public function gl_report_ajax(Request $request)
    {
        //    dd($request->all());
        $rules = [
            'from_date' => 'required',
            'to_date' => 'required',
            'gl_acc_code' => 'required',
            'comp_code' => 'required',
            'sub_gl_acc_code' => 'required',
        ];

        $messages = [
            'from_date.required' => 'The from date is required.',
            'to_date.required' => 'The to date is required.',
            'gl_acc_code.required' => 'The GL is required.',
            'comp_code.required' => 'The company is required.',
            'sub_gl_acc_code' => 'The SUB GL is required.',
        ];
        //  dd($request->all());
        $validator = Validator::make($request->all(), $rules, $messages);
        $from_date = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->from_date)));
        $to_date = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->to_date)));
        if ($validator->fails()) {

            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first()
            ]);
        }

        //    dd(1);
        $db_query = DB::table('drcr_transactions')
            // ->select('')
            ->leftJoin('projects', 'projects.project_id', '=', 'drcr_transactions.project_id')
            ->leftJoin('faculties', 'faculties.faculty_id', '=', 'drcr_transactions.faculty_id')
            ->leftJoin('departments', 'departments.department_id', '=', 'drcr_transactions.department_id')

            ->where('drcr_transactions.detail_account_id', DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $request->sub_gl_acc_code)->pluck('old_gl_id1')->first())
            ->whereBetween('drcr_transactions.transaction_date', [$from_date, $to_date]);
            // dd($db_query->get() );
        if (isset($request->faculty_id)) {
            // dd($request->faculty_id);
            $db_query->where('drcr_transactions.faculty_id', $request->faculty_id);
        }
        if (isset($request->department_id)) {
            $db_query->where('drcr_transactions.department_id', $request->department_id);
        }
        if (isset($request->project_id)) {
            $db_query->where('drcr_transactions.project_id', $request->project_id);
        }

        $db_query->orderBy('drcr_transactions.transaction_date', 'asc');
        $dat_val =$db_query->get();
        foreach ($dat_val  as $key => $value) {
      
            $value->ums_transaction_id = DB::table('transactions')->where('transaction_id',$value->transaction_id)->pluck('ums_transaction_id')->first();
            # code...
            // dd($value);
            // dd($value->transaction_id );
        }

        // $db_query->distinct();

        // dd($db_query->get()) ;


        return response()->json([
            'status' => true,
            'array' => $dat_val,
            'count' => count($db_query->get()),
            'r_sub_gl_acc_code' => $request->sub_gl_acc_code,
            'r_project_id' => $request->project_id,
            'r_faculty_id' => $request->faculty_id,
            'r_institute_id' => $request->vendor_profile_code,
            'r_department_id' => $request->department_id,
            'from_date' => $from_date,
            'to_date' => $to_date
        ]);



    }
    // GL Reports
    public function gl_reports(Request $request)
    {
        // $data=DB::table('student_course_registeration')->where('student_id','820-2019')
        // ->whereDate('trans_date','2023-09-18')
        // ->get();
        // dd($data);
        $gl_report_data_list = [];
        $r_comp_code = null;
        $r_gl_acc_code = null;
        $r_sub_gl_acc_code = null;
        $r_project_id = null;
        $r_faculty_id = null;
        $r_institute_id = null;
        $r_department_id = null;
        $from_date = null;
        $to_date = null;
        if (isset($request->submitbtn)) {

            // GET SUB GL ACC OLD IDS
            $get_sub_gl_old_ids = DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $request->sub_gl_acc_code)->first();
            if ($get_sub_gl_old_ids) {
                $old_gl_ids = [];
                for ($i = 1; $i <= 17; $i++) {
                    $column_name = "old_gl_id" . $i;
                    if ($get_sub_gl_old_ids->$column_name) {
                        $old_gl_ids[] = $get_sub_gl_old_ids->$column_name;
                    }
                }
            }
            // dd($old_gl_ids);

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

            // dd($old_project_ids);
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
            //    $placeholders = (implode(',', $department_old_ids) or nvl(implode(',', $department_old_ids),0)=0);

            // Convert the comma-separated string into an array of numeric values
            //    $department_id_array = array_map('intval', explode(',', $department_old_ids_str));

            // Create a placeholder string for the IN clause
            //    $placeholders = implode(',', array_fill(0, count($department_id_array), '?'));

            //   dd($get_department_old_ids,$department_old_ids,$department_id_array);

            // GET Department OLD IDS

            $from_date = date('Y-m-d', strtotime($request->from_date));
            $to_date = date('Y-m-d', strtotime($request->to_date));
            $r_comp_code = $request->comp_code;
            $r_gl_acc_code = $request->gl_acc_code;
            $r_sub_gl_acc_code = $request->sub_gl_acc_code;
            $r_project_id = $request->project_id;
            $r_faculty_id = $request->faculty_id;
            $r_institute_id = $request->institute_id;
            $r_department_id = $request->department_id;
            // (select project from projects where project_id = a.project_id) project,
            if (!empty($r_sub_gl_acc_code)) {
                $get_cms_old_ids = User::get_cms_old_ids_by_subgl($r_sub_gl_acc_code);
            } else {
                $get_cms_old_ids = User::get_cms_old_ids_by_gl($r_gl_acc_code);
            }

            if (!empty($get_cms_old_ids)) {
                $cms_old_ids = implode(',', $get_cms_old_ids);
            } else {
                $cms_old_ids = "";
            }
            // dd($request);

            if (!empty($cms_old_ids)) {
                // dd($cms_old_ids);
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
        a.detail_account_id IN ($cms_old_ids)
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
        ab.detail_account_id IN ($cms_old_ids)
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
        detail_account_id IN ($cms_old_ids)
        and TRUNC(transaction_date) between '" . $from_date . "' and '" . $to_date . "'
        and (faculty_id in ('" . implode(',', $old_faculty_ids) . "') or nvl('" . implode(',', $old_faculty_ids) . "',0)=0)
        " . (!empty($placeholders) ? " AND (department_id IN (" . $placeholders . "))" : "") . "
        order by transaction_date,transaction_id,voucher_type,detail_narration,dr,cr");
            } else {
                $gl_report_data_list = [];
            }
            // dd($gl_report_data_list);
        }
        return view('accounts.finance.reports.gl_reports.gl_reports', compact(
            'gl_report_data_list',
            'r_comp_code',
            'r_gl_acc_code',
            'r_sub_gl_acc_code',
            'r_project_id',
            'r_faculty_id',
            'r_institute_id',
            'r_department_id',
            'from_date',
            'to_date'
        ));
    }

    public function gl_reports_pdf(Request $request)
    {

        // dd($request->all());
        $from_date = date('Y-m-d', strtotime($request->pdf_report_from_date));
        $to_date = date('Y-m-d', strtotime($request->pdf_report_to_date));
        // $r_comp_code=$request->comp_code;
        // $r_vendor_profile_code=$request->pdf_report_r_vendor_profile_code;
        $r_gl_acc_code = $request->pdf_report_r_gl_acc_code;

        $from_date = date('Y-m-d', strtotime($request->pdf_report_from_date));
        $to_date = date('Y-m-d', strtotime($request->pdf_report_to_date));
        // $r_comp_code=$request->comp_code;
        $pdf_report_r_sub_gl_acc_code = $request->pdf_report_r_sub_gl_acc_code;
        $r_project_id = $request->pdf_report_project_id;
        $r_faculty_id = $request->pdf_report_faculty_id;
        $r_institute_id = $request->pdf_report_institute_id;
        $r_department_id = $request->pdf_report_department_id;
        // dd($r_project_id );
        $from_date = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $from_date)));
        $to_date = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $to_date)));

        // dd($from_date);
        // dd( $to_date );
        $get_project_old_ids = DB::table('acc_operating_units')->where('project_code', $request->pdf_report_project_id)->first();

        $db_query = DB::table('drcr_transactions')
            ->where('drcr_transactions.detail_account_id', DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $pdf_report_r_sub_gl_acc_code )->pluck('old_gl_id1')->first())
            ->whereBetween('drcr_transactions.transaction_date', [$from_date, $to_date]);

        // dd($db_query->get());    
        if (isset($request->pdf_report_faculty_id)) {
            // dd($request->faculty_id);

            $db_query->where('drcr_transactions.faculty_id', $request->pdf_report_faculty_id);
        }
        if (isset($request->pdf_report_department_id)) {

            $db_query->where('drcr_transactions.department_id', $request->pdf_report_department_id);
        }
        if (isset($request->pdf_report_project_id)) {
            // dd(1);

            $db_query->where('drcr_transactions.project_id', $request->pdf_report_project_id);
        }

        // $db_query->distinct();
        $db_query->orderBy('drcr_transactions.transaction_date', 'asc');
         $data_val = $db_query->get();
        foreach ( $data_val as $key => $value) {
            $value->ums_transaction_id = DB::table('transactions')->where('transaction_id',$value->transaction_id)->pluck('ums_transaction_id')->first();
            # code...
        }

        // dd($db_query->get()[0]);
        $data = [
            'query' => $data_val,
            'vendor_name' => DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $pdf_report_r_sub_gl_acc_code)->pluck('sub_gl_acc')->first(),
            'from_date' => $from_date,
            'to_date' => $to_date,
            'report' => 1

        ];

        //   dd($db_query->get());

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.templates.vendor_statement_pdf', $data)->setPaper('a4', 'landscape');

        return $pdf->stream('gl_report.pdf');
        if (!empty($r_sub_gl_acc_code)) {
            $get_cms_old_ids = User::get_cms_old_ids_by_subgl($r_sub_gl_acc_code);
        } else {
            $get_cms_old_ids = User::get_cms_old_ids_by_gl($r_gl_acc_code);
        }

        if (!empty($get_cms_old_ids)) {
            $cms_old_ids = implode(',', $get_cms_old_ids);
        } else {
            $cms_old_ids = "";
        }
        // (select project from projects where project_id = a.project_id) project,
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

        // dd($old_project_ids);
        // GET Project OLD IDS
        // and (FACULTY_id=:p700_FACULTY_id or nvl(:p700_FACULTY_id,0)=0)
        if (!empty($cms_old_ids)) {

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
    (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('" . implode(',', $old_project_ids) . "',0)=0) and
    a.detail_account_id IN ($cms_old_ids)
    and TRUNC(transaction_date)<'" . $from_date . "'
    and (faculty_id in ('" . implode(',', $old_faculty_ids) . "') or nvl('" . implode(',', $old_faculty_ids) . "',0)=0)
   " . (!empty($r_department_old_ids) ? " AND (department_id IN (" . $r_department_old_ids . "))" : "") . "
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
    ab.detail_account_id IN ($cms_old_ids)
    and TRUNC(transaction_date)<'" . $from_date . "'
    and (faculty_id in ('" . implode(',', $old_faculty_ids) . "') or nvl('" . implode(',', $old_faculty_ids) . "',0)=0)
   " . (!empty($r_department_old_ids) ? " AND (department_id IN (" . $r_department_old_ids . "))" : "") . "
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
    detail_account_id IN ($cms_old_ids)
    and TRUNC(transaction_date) between '" . $from_date . "' and '" . $to_date . "'
    and (faculty_id in ('" . implode(',', $old_faculty_ids) . "') or nvl('" . implode(',', $old_faculty_ids) . "',0)=0)
    " . (!empty($r_department_old_ids) ? " AND (department_id IN (" . $r_department_old_ids . "))" : "") . "
    order by transaction_date,transaction_id,voucher_type,detail_narration,dr,cr");
        } else {
            $data_list = [];
        }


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
            PDF::Text(109, 20, "GENERAL LEDGER REPORT");
            PDF::line(109, 26, 170, 26);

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
        PDF::SetTitle('General Ledger Report');
        PDF::SetSubject('General Ledger Report');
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
        // dd('aa');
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
        $tbl .= '<td align="center" style="border-top: 1px solid black;" width="350px"></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;" width="90px"></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;" width="90px"><strong>' . number_format($t_dr) . '</strong></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;" width="90px"><strong>' . number_format($t_cr) . '</strong></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;" width="90px"><strong></strong></td>';
        $tbl .= '</tr>';
        $tbl .= '</table>';

        // PDF::SetXY(5, 50);

        PDF::writeHTMLCell(309, 0, 0, 45, $tbl, 0, 0, 0, true, 'C', true);
        PDF::Output('General-Ledger-Report ' . $from_date . ' To ' . $to_date . '.pdf', 'I');
        // Trial

    }

    public function get_sub_gl_dropdown(Request $request)
    {
        $input = $request->all();

        $sub_gl_accounts_list = DB::table('acc_sub_gl_accounts')->where('gl_acc', $input['gl_acc_code'])->where('status', 'Active')->get();

        $sub_gl_accounts_dropdown = '';
        $sub_gl_accounts_dropdown .= '<option value="">Select Sub GL</option>';
        foreach ($sub_gl_accounts_list as $row) {
            $sub_gl_accounts_dropdown .= '<option value="' . $row->sub_gl_acc_code . '">' . $row->sub_gl_acc . ' - (' . $row->sub_gl_acc_code . ')</option>';
        }

        return response()->json([
            'sub_gl_accounts' => $sub_gl_accounts_dropdown
        ]);
    }


    public function get_getinstitutebyproject_dropdown(Request $request)
    {
        $input = $request->all();

        $institute = DB::table('acc_institute')->where('project_code', $input['p_code'])->get();

        $institute_dropdown = '';
        $institute_dropdown .= '<option value="">Select Institute</option>';
        foreach ($institute as $row) {
            $institute_dropdown .= '<option value="' . $row->institute_code . '">' . $row->institute_name . ' - (' . $row->institute_code . ')</option>';
        }

        return response()->json([
            'institute' => $institute_dropdown
        ]);
    }


    public function get_getdeptbyfaculty_dropdown(Request $request)
    {
        $input = $request->all();

        $dept = DB::table('acc_department')->where('faculty_code', $input['f_code'])->get();

        $dept_dropdown = '';
        $dept_dropdown .= '<option value="">Select Department</option>';
        foreach ($dept as $row) {
            $dept_dropdown .= '<option value="' . $row->department_code . '">' . $row->department_name . ' - (' . $row->department_code . ')</option>';
        }

        return response()->json([
            'dept' => $dept_dropdown
        ]);
    }




    // Financial Statements Report

    public function financial_statements_reports(Request $request)
    {
        // $data=DB::table('student_course_registeration')->where('student_id','820-2019')
        // ->whereDate('trans_date','2023-09-18')
        // ->get();
        // dd($data);
        $sub_gl_report_data_list = [];
        $vendor_report_data_list = [];
        $old_project_ids = [];
        $r_comp_code = null;
        $r_gl_acc_code = null;
        $r_sub_gl_acc_code = null;
        $r_project_id = null;
        $r_faculty_id = null;
        $r_institute_id = null;
        $r_department_id = null;
        $from_date = null;
        $to_date = null;
        if (isset($request->submitbtn)) {

            // GET Project OLD IDS
            $get_project_old_ids = DB::table('acc_operating_units')->where('project_code', $r_project_id)->first();
            // dd($get_project_old_ids);
            $old_project_ids = [];
            if ($get_project_old_ids) {
                $old_project_ids[] = $get_project_old_ids->old_project_id;
            }

            // GET SUB GL ACC OLD IDS
            $get_sub_gl_old_ids = DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $request->sub_gl_acc_code)->first();
            if ($get_sub_gl_old_ids) {
                $old_gl_ids = [];
                for ($i = 1; $i <= 17; $i++) {
                    $column_name = "old_gl_id" . $i;
                    if ($get_sub_gl_old_ids->$column_name) {
                        $old_gl_ids[] = $get_sub_gl_old_ids->$column_name;
                    }
                }
            }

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
            $r_comp_code = $request->comp_code;
            $r_gl_acc_code = $request->gl_acc_code;
            $r_sub_gl_acc_code = $request->sub_gl_acc_code;
            $r_project_id = $request->project_id;
            $r_faculty_id = $request->faculty_id;
            $r_institute_id = $request->institute_id;
            $r_department_id = $request->department_id;

            $sub_gl_report_data_list = DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', '!=', '250000')->get();



            $vendor_report_data_list = DB::select("SELECT
    a.detail_account_id,
    (SELECT SUM(dr)
     FROM transactions_drcr_ums
     WHERE detail_account_id = a.detail_account_id
     AND (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('" . implode(',', $old_project_ids) . "',0)=0)
       AND TRUNC(transaction_date) between '" . $from_date . "' and '" . $to_date . "') as dr,
    (SELECT SUM(cr)
     FROM transactions_drcr_ums
     WHERE detail_account_id = a.detail_account_id
     AND (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('" . implode(',', $old_project_ids) . "',0)=0)
       AND TRUNC(transaction_date) between '" . $from_date . "' and '" . $to_date . "') as cr
FROM transactions_drcr_ums a where a.detail_account_id in (select id from acc_vendor_profile)
GROUP BY a.detail_account_id");

            //           $gl_report_data_list = DB::table('transactions_drcr_ums as a')
            // ->leftJoin('acc_sub_gl_accounts', 'a.detail_account_id', '=', 'acc_sub_gl_accounts.old_gl_id1')
            // ->whereNotIn('a.detail_account_id', function($query) {
            //     $query->select('id')->from('acc_vendor_profile');
            // })
            // ->whereIn('a.project_id', $old_project_ids)
            // ->orWhereNull('a.project_id')
            // ->whereBetween(DB::raw('TRUNC(a.transaction_date)'), [$from_date, $to_date])
            // ->groupBy('a.detail_account_id')
            // ->selectRaw('a.detail_account_id,
            //              SUM(a.dr) as dr,
            //              SUM(a.cr) as cr')
            // ->orderBy('acc_sub_gl_accounts.head_acc_type', 'asc')
            // ->get();


            // dd($gl_report_data_list);
            // $gl_report_data_list = DB::table('transactions_drcr_ums as a')
            // ->select('a.detail_account_id',
            //          DB::raw('(SELECT SUM(dr) FROM transactions_drcr_ums WHERE detail_account_id = a.detail_account_id AND (project_id IN (' . implode(',', $old_project_ids ?: [0]) . ') OR COALESCE(' . implode(',', $old_project_ids ?: [0]) . ', 0) = 0) AND TRUNC(transaction_date) BETWEEN \'' . $from_date . '\' AND \'' . $to_date . '\') AS dr'),
            //          DB::raw('(SELECT SUM(cr) FROM transactions_drcr_ums WHERE detail_account_id = a.detail_account_id AND (project_id IN (' . implode(',', $old_project_ids ?: [0]) . ') OR COALESCE(' . implode(',', $old_project_ids ?: [0]) . ', 0) = 0) AND TRUNC(transaction_date) BETWEEN \'' . $from_date . '\' AND \'' . $to_date . '\') AS cr'))
            // ->groupBy('a.detail_account_id')
            // ->paginate(50);

            //   Trial
            // $chunkSize = 1000; // Adjust this based on your needs

            // $chunkSize = 100; // Adjust this based on your needs

            // New Trial
            // dd(date('Y-m-d'));
            // $gl_report_data_list = DB::table('ums_trial_balance_year_23')->paginate(50);
            // dd($dataarra);
            // New Trial


            // dd($gl_report_data_list);
            //   Trial

            // $perPage = 20;
            // $projectIdsCondition = empty($old_project_ids) ? '1' : implode(',', $old_project_ids);

            // $gl_report_data_list = DB::table('ums_transactions_drcr_ums_trialbalance as a')
            //     ->select('a.detail_account_id',
            //         DB::raw('(SELECT SUM(dr) FROM ums_transactions_drcr_ums_trialbalance WHERE detail_account_id = a.detail_account_id AND (project_id IN (' . $projectIdsCondition . ') OR COALESCE(' . $projectIdsCondition . ', 0) = 0) AND TRUNC(transaction_date) BETWEEN ? AND ?) AS dr'),
            //         DB::raw('(SELECT SUM(cr) FROM ums_transactions_drcr_ums_trialbalance WHERE detail_account_id = a.detail_account_id AND (project_id IN (' . $projectIdsCondition . ') OR COALESCE(' . $projectIdsCondition . ', 0) = 0) AND TRUNC(transaction_date) BETWEEN ? AND ?) AS cr')
            //     )
            //     ->groupBy('a.detail_account_id')
            //     ->setBindings([$from_date, $to_date, $from_date, $to_date], 'select')
            //     ->paginate(20);

            // dd($gl_report_data_list);

            // Trial
            // $gl_report_data_list=DB::table('ums_trial_balance_year_23')->get();
            // ->where('detail_account_id',247)
            // Trial

            //   --WHERE (a.project_id in ('" . implode(',', $old_project_ids) . "') or nvl('".implode(',', $old_project_ids)."',0)=0)
            //   --LEFT JOIN previous_balance_for_trial_22 b ON a.detail_account_id = b.detail_account_id


            //   dd($gl_report_data_list);
            //
            // $builder = DB::table('table_name');
            // if (!empty($request->name)) {
            //     $builder->where('name', '=', $request->name);
            // }
            // if (!empty($request->f_name)) {
            //     $builder->where('f_name', '=', $request->f_name);
            // }
            // $gl_data_list = $builder->orderBy('id')->get();
            //
        } elseif (isset($request->submitpdf_sub_gl_btn)) {
            $this->account_trial_balance_sample_for_cfy_pdf($request);
        } else {
        }

        return view('accounts.finance.reports.financial_statements_reports.financial_statements_reports', compact(
            'sub_gl_report_data_list',
            'vendor_report_data_list',
            'old_project_ids',
            'r_comp_code',
            'r_gl_acc_code',
            'r_sub_gl_acc_code',
            'r_project_id',
            'r_faculty_id',
            'r_institute_id',
            'r_department_id',
            'from_date',
            'to_date'
        ));
    }

    public function account_trial_balance_sample_for_cfy_pdf(Request $request)
    {
        $from_date = date('Y-m-d', strtotime($request->from_date));
        $to_date = date('Y-m-d', strtotime($request->to_date));
        $r_project_id = $request->project_id;
        // dd($request);

        $r_comp_code = $request->comp_code;
        $r_gl_acc_code = $request->gl_acc_code;
        $r_sub_gl_acc_code = $request->sub_gl_acc_code;
        $r_faculty_id = $request->faculty_id;
        $r_institute_id = $request->institute_id;
        $r_department_id = $request->department_id;

        // (select project from projects where project_id = a.project_id) project,
        // GET Project OLD IDS
        $get_project_old_ids = DB::table('acc_operating_units')->where('project_code', $r_project_id)->first();
        // dd($get_project_old_ids);
        $old_project_ids = [];
        if ($get_project_old_ids) {
            $old_project_ids[] = $get_project_old_ids->old_project_id;
        }

        // dd($old_project_ids);
        // $data_list=DB::select("SELECT
        //           a.detail_account_id,
        //           (SELECT SUM(dr)
        //            FROM transactions_drcr_ums
        //            WHERE detail_account_id = a.detail_account_id
        //            AND (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('".implode(',', $old_project_ids)."',0)=0)
        //              AND TRUNC(transaction_date) between '".$from_date."' and '".$to_date."') as dr,
        //           (SELECT SUM(cr)
        //            FROM transactions_drcr_ums
        //            WHERE detail_account_id = a.detail_account_id
        //            AND (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('".implode(',', $old_project_ids)."',0)=0)
        //              AND TRUNC(transaction_date) between '".$from_date."' and '".$to_date."') as cr
        //       FROM transactions_drcr_ums a 
        //       LEFT JOIN acc_sub_gl_accounts ON a.detail_account_id = acc_sub_gl_accounts.old_gl_id1
        //       where a.detail_account_id not in (select id from acc_vendor_profile)
        //       GROUP BY a.detail_account_id,acc_sub_gl_accounts.head_acc_type ORDER BY acc_sub_gl_accounts.head_acc_type ASC");

        $sub_gl_report_data_list = DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', '!=', '250000')->get();



        // dd($data_list);

        $vendor_report_data_list = DB::select("SELECT
              a.detail_account_id,
              (SELECT SUM(dr)
               FROM transactions_drcr_ums
               WHERE detail_account_id = a.detail_account_id
               AND (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('" . implode(',', $old_project_ids) . "',0)=0)
                 AND TRUNC(transaction_date) between '" . $from_date . "' and '" . $to_date . "') as dr,
              (SELECT SUM(cr)
               FROM transactions_drcr_ums
               WHERE detail_account_id = a.detail_account_id
               AND (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('" . implode(',', $old_project_ids) . "',0)=0)
                 AND TRUNC(transaction_date) between '" . $from_date . "' and '" . $to_date . "') as cr
          FROM transactions_drcr_ums a where a.detail_account_id in (select id from acc_vendor_profile)
          GROUP BY a.detail_account_id");

        // GET Project OLD IDS

        //     $data_list = DB::select("SELECT
        //     333 AS detail_account_id,
        //     '4-Equity' AS sort_order,
        //     (SELECT sub_account_title
        //      FROM sub_Chart_of_accounts
        //      WHERE sub_account_id = (SELECT sub_account_id
        //                             FROM detail_chart_of_accounts
        //                             WHERE detail_account_id = 333)) AS Sub_Account,
        //     (SELECT detail_account_title
        //      FROM detail_chart_of_accounts
        //      WHERE detail_account_id = 333) AS Account,
        //     TO_NUMBER(NULL) AS Op_Dr,
        //     ABS((SELECT NVL(SUM(dr), 0) - NVL(SUM(cr), 0) AS balance
        //          FROM transactions_drcr_ums
        //          WHERE TRUNC(transaction_date)<'" . $from_date . "'
        //            AND detail_account_id IN (SELECT detail_account_id
        //            FROM coa_heads
        //            WHERE main_account_type IN ('Revenue', 'Expense')))) AS Op_Cr,
        //     TO_NUMBER(NULL) AS Dr,
        //     TO_NUMBER(NULL) AS Cr
        // FROM dual
        // UNION ALL
        // SELECT
        //     a.detail_account_id,
        //     CASE
        //         WHEN (SELECT main_account_type FROM coa_heads WHERE detail_account_id = a.detail_account_id) = 'Revenue' THEN '1-Revenue'
        //         WHEN (SELECT main_account_type FROM coa_heads WHERE detail_account_id = a.detail_account_id) = 'Expense' THEN '2-Expense'
        //         WHEN (SELECT main_account_type FROM coa_heads WHERE detail_account_id = a.detail_account_id) = 'Asset' THEN '3-Asset'
        //         WHEN (SELECT main_account_type FROM coa_heads WHERE detail_account_id = a.detail_account_id) = 'Equity' THEN '4-Equity'
        //         ELSE '5-Other'
        //     END AS sort_order,
        //     (SELECT sub_account_title
        //      FROM sub_Chart_of_accounts
        //      WHERE sub_account_id = (SELECT sub_account_id
        //                             FROM detail_chart_of_accounts
        //                             WHERE detail_account_id = a.detail_account_id)) AS Sub_Account,
        //     (SELECT detail_account_title
        //      FROM detail_chart_of_accounts
        //      WHERE detail_account_id = a.detail_account_id) AS account,
        //     CASE WHEN b.balance > 0 THEN b.balance END AS Op_Dr,
        //     CASE WHEN b.balance < 0 THEN ABS(b.balance) END AS Op_Cr,
        //     (SELECT SUM(dr)
        //      FROM transactions_drcr_ums
        //      WHERE detail_account_id = a.detail_account_id
        //      AND (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('" . implode(',', $old_project_ids) . "',0)=0)
        //        AND TRUNC(transaction_date) between '" . $from_date . "' and '" . $to_date . "'),
        //     (SELECT SUM(cr)
        //      FROM transactions_drcr_ums
        //      WHERE detail_account_id = a.detail_account_id
        //      AND (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('" . implode(',', $old_project_ids) . "',0)=0)
        //        AND TRUNC(transaction_date) between '" . $from_date . "' and '" . $to_date . "')
        // FROM transactions_drcr_ums a
        // LEFT JOIN previous_balance_for_trial_22 b ON a.detail_account_id = b.detail_account_id

        // --WHERE (a.project_id in ('" . implode(',', $old_project_ids) . "') or nvl('" . implode(',', $old_project_ids) . "',0)=0)
        // GROUP BY a.detail_account_id, b.balance
        // order by sort_order,account");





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
            PDF::Text(125, 20, "Trial Balance");
            PDF::line(125, 26, 151, 26);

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
        <th align="center" bgcolor="#CCCCCC" width="80px">Head Of Account <br></th>
        <th align="center" bgcolor="#CCCCCC" width="100px">Head Of Account Type</th>
        <th align="center" bgcolor="#CCCCCC" width="50px">Sub GL Code</th>
        <th align="center" bgcolor="#CCCCCC" width="260px">Title of Sub GL Account</th>
        <th align="center" bgcolor="#CCCCCC" width="90px">Opening Balance Dr</th>
        <th align="center" bgcolor="#CCCCCC" width="90px">Opening Balance Cr</th>
        <th align="center" bgcolor="#CCCCCC" width="90px">During the Year Dr</th>
        <th align="center" bgcolor="#CCCCCC" width="90px">During the Year Cr</th>
        <th align="center" bgcolor="#CCCCCC" width="90px">Closing Balance Dr</th>
        <th align="center" bgcolor="#CCCCCC" width="90px">Closing Balance Cr</th>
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
        PDF::SetTitle('Trial Balance Current FY');
        PDF::SetSubject('Trial Balance Current FY');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        PDF::setPageOrientation('L');

        // Disable auto page breaks
        // PDF::SetAutoPageBreak(false, 0);

        // Set margins
        PDF::SetMargins(0, 50, 0);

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
        $dr_total = 0;
        $cr_total = 0;
        $balance_total = 0;
        $std_balance = 0;
        $balance_total = 0;
        $balance_dr = 0;
        $balance_cr = 0;
        $t_op_dr = 0;
        $t_op_cr = 0;
        $t_dr = 0;
        $t_cr = 0;
        $t_balance_dr = 0;
        $t_balance_cr = 0;
        $vendor_t_op_dr = 0;
        $vendor_t_op_cr = 0;
        $vendor_t_dr = 0;
        $vendor_t_cr = 0;
        $vendor_t_balance_dr = 0;
        $vendor_t_balance_cr = 0;
        $transaction_dr = 0;
        $transaction_cr = 0;

        $after_loop = 0;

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
        // For Fee Ledger
        foreach ($sub_gl_report_data_list as $key => $item) {

            // NEW 
            $get_sub_gl_old_ids = DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $item->sub_gl_acc_code)->first();
            $get_sub_gl_old_ids = DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $item->sub_gl_acc_code)->first();
            $get_cms_old_ids = User::get_cms_old_ids_by_subgl($item->sub_gl_acc_code);
            if (!empty($get_cms_old_ids)) {
                $cms_old_ids = implode(',', $get_cms_old_ids);
            } else {
                $cms_old_ids = "";
            }

            if (!empty($cms_old_ids)) {
                $get_transactions_dr_cr = DB::select("SELECT
    SUM(dr) as dr,
    SUM(cr) as cr
FROM transactions_drcr_ums a
    WHERE detail_account_id IN ($cms_old_ids)
AND (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('" . implode(',', $old_project_ids) . "',0)=0)
    AND TRUNC(transaction_date) BETWEEN '" . $from_date . "' AND '" . $to_date . "'");
                $transaction_dr = isset($get_transactions_dr_cr[0]->dr) ? $get_transactions_dr_cr[0]->dr : 0;
                $transaction_cr = isset($get_transactions_dr_cr[0]->cr) ? $get_transactions_dr_cr[0]->cr : 0;
            } else {
                $transaction_dr = 0;
                $transaction_cr = 0;
            }

            $get_sub_gl_data = DB::table('acc_sub_gl_accounts')
                ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                ->select('acc_head_of_accounts.head_acc as main_acc_type', 'acc_head_of_acc_type.head_of_acc_type as main_account_title', 'acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                ->where('acc_sub_gl_accounts.sub_gl_acc_code', $item->sub_gl_acc_code)
                ->first();
            // NEW 
            // $check_party=DB::table('acc_vendor_profile')->where('id',$item->detail_account_id)->first();

            // $get_sub_gl_data = DB::table('acc_sub_gl_accounts')
            // ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
            // ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
            // ->select('acc_head_of_accounts.head_acc as main_acc_type','acc_head_of_acc_type.head_of_acc_type as main_account_title','acc_sub_gl_accounts.sub_gl_acc_code','acc_sub_gl_accounts.sub_gl_acc')
            // ->where('acc_sub_gl_accounts.old_gl_id1', $item->detail_account_id)
            // ->first();

            // if (isset($check_party)) {
            //     $get_sub_gl_data = DB::table('acc_sub_gl_accounts')
            //     ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
            //     ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
            //     ->select('acc_head_of_accounts.head_acc as main_acc_type','acc_head_of_acc_type.head_of_acc_type as main_account_title','acc_sub_gl_accounts.sub_gl_acc_code','acc_sub_gl_accounts.sub_gl_acc')
            //     ->where('acc_sub_gl_accounts.sub_gl_acc_code', '250000')
            //     ->first();
            // }

            // $main_acc_type = DB::table('ums_transactions_drcr_ums_trialbalance')
            // ->join('acc_coa_heads', 'ums_transactions_drcr_ums_trialbalance.gl_acc', '=', 'acc_coa_heads.gl_acc_code')
            // ->where('ums_transactions_drcr_ums_trialbalance.detail_account_id', $item->detail_account_id)
            // ->select('acc_coa_heads.main_acc_type as main_acc_type', 'acc_coa_heads.main_account_title as main_account_title')
            // ->first();

            if (isset($get_sub_gl_data->main_acc_type)) {
                if ($get_sub_gl_data->main_acc_type == 'ASSETS' || $get_sub_gl_data->main_acc_type == 'LIABILITIES' || $get_sub_gl_data->main_acc_type == 'RESERVE') {
                    if (!empty($get_cms_old_ids)) {
                        $op_balance = DB::table('transactions_drcr_ums')
                            ->selectRaw('NVL(SUM(dr), 0) - NVL(SUM(cr), 0) AS balance')
                            ->where(DB::raw('TRUNC(transaction_date)'), '<', $from_date)
                            ->whereIn('detail_account_id', $get_cms_old_ids)
                            ->value('balance');
                    } else {
                        $op_balance = 0;
                    }
                } else {
                    $op_balance = 0;
                }
            } else {
                $op_balance = 0;
            }





            if ($op_balance > 0) {
                $op_dr = $op_balance;
                $op_cr = 0;
            }

            if ($op_balance < 0) {

                $op_cr = abs($op_balance);
                $op_dr = 0;
            }

            if ($op_balance == 0) {
                $op_dr = 0;
                $op_cr = 0;
            }

            if ($item->sub_gl_acc_code == "100003") {
                $op_cr = abs($previous_general_reserve);
            }

            $dr_total = $transaction_dr + $op_dr;
            $cr_total = $transaction_cr + $op_cr;

            $balance_total = $dr_total - $cr_total;

            if ($balance_total > 0) {
                $balance_dr = abs($balance_total);
                $balance_cr = 0;
            } else {
                $balance_cr = abs($balance_total);
                $balance_dr = 0;
            }

            // Calculate Total
            $t_op_dr += $op_dr;
            $t_op_cr += $op_cr;
            $t_dr += $transaction_dr;
            $t_cr += $transaction_cr;
            $t_balance_dr += $balance_dr;
            $t_balance_cr += $balance_cr;


            // $after_loop = $key + 1;

            // $dr_total = $item->dr + $item->op_dr;
            // $cr_total = $item->cr + $item->op_cr;
            // $balance_total = $dr_total - $cr_total;

            // if ($balance_total > 0) {
            //     $balance_dr = abs($balance_total);
            //     $balance_cr = 0;
            // } else {
            //     $balance_cr = abs($balance_total);
            //     $balance_dr = 0;
            // }
            if (isset($get_sub_gl_data->main_acc_type)) {
                if ($get_sub_gl_data->main_acc_type == 'REVENUE') {
                    $head_of_acc = '4-REVENUE';
                } elseif ($get_sub_gl_data->main_acc_type == 'EXPENSES') {
                    $head_of_acc = '5-EXPENSES';
                } elseif ($get_sub_gl_data->main_acc_type == 'ASSETS') {
                    $head_of_acc = '3-ASSETS';
                } else {
                    $head_of_acc = '5-Other';
                }
            } else {
                $head_of_acc = '5-Other';
            }

            $tbl .= '<tr>';
            $tbl .= '<td align="left" width="80px">&nbsp;' . $head_of_acc . '</td>';
            $tbl .= '<td align="left" width="100px">&nbsp;' . (isset($get_sub_gl_data->main_account_title) ? $get_sub_gl_data->main_account_title : '') . '</td>';
            $tbl .= '<td align="left" width="50px" valign="middle">&nbsp;' . (isset($get_sub_gl_data->sub_gl_acc_code) ? $get_sub_gl_data->sub_gl_acc_code : '') . '</td>';
            $tbl .= '<td align="left" width="260px" valign="middle">&nbsp;' . (isset($get_sub_gl_data->sub_gl_acc) ? $get_sub_gl_data->sub_gl_acc : '') . '</td>';
            if ($op_dr != 0) {
                $tbl .= '<td align="center" width="90px">' . number_format($op_dr) . '</td>';
            } else {
                $tbl .= '<td align="center" width="90px"></td>';
            }

            if ($op_cr != 0) {
                $tbl .= '<td align="center" width="90px">' . number_format($op_cr) . '</td>';
            } else {
                $tbl .= '<td align="center" width="90px"></td>';
            }

            if ($transaction_dr != 0) {
                $tbl .= '<td align="center" width="90px">' . number_format($transaction_dr) . '</td>';
            } else {
                $tbl .= '<td align="center" width="90px"></td>';
            }

            if ($transaction_cr != 0) {
                $tbl .= '<td align="center" width="90px">' . number_format($transaction_cr) . '</td>';
            } else {
                $tbl .= '<td align="center" width="90px"></td>';
            }

            if ($balance_dr != 0) {
                $tbl .= '<td align="center" width="90px">' . number_format($balance_dr) . '</td>';
            } else {
                $tbl .= '<td align="center" width="90px"></td>';
            }

            if ($balance_cr != 0) {
                $tbl .= '<td align="center" width="90px">' . number_format($balance_cr) . '</td>';
            } else {
                $tbl .= '<td align="center" width="90px"></td>';
            }

            $tbl .= '</tr>';

            // Calculate Total
            // $t_op_dr += $op_dr;
            // $t_op_cr += $op_cr;
            // $t_dr += $transaction_dr;
            // $t_cr += $transaction_cr;
            // $t_balance_dr += $balance_dr;
            // $t_balance_cr += $balance_cr;
        }

        // Report Total


        // Vendor Total Start
        foreach ($vendor_report_data_list as $key => $item) {
            $after_loop = $key + 1;

            $get_sub_gl_data = DB::table('acc_sub_gl_accounts')
                ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                ->select('acc_head_of_accounts.head_acc as main_acc_type', 'acc_head_of_acc_type.head_of_acc_type as main_account_title', 'acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                ->where('acc_sub_gl_accounts.sub_gl_acc_code', '250000')
                ->first();
            $get_vendor_data = DB::table('acc_vendor_profile')->where('id', $item->detail_account_id)->first();
            if (isset($get_sub_gl_data->main_acc_type)) {
                if ($get_sub_gl_data->main_acc_type == 'ASSETS' || $get_sub_gl_data->main_acc_type == 'LIABILITIES' || $get_sub_gl_data->main_acc_type == 'RESERVE') {
                    $op_balance = DB::table('transactions_drcr_ums')
                        ->selectRaw('NVL(SUM(dr), 0) - NVL(SUM(cr), 0) AS balance')
                        ->where(DB::raw('TRUNC(transaction_date)'), '<', $from_date)
                        ->where('detail_account_id', $item->detail_account_id)
                        ->value('balance');
                    // $op_balance = null;
                } else {
                    $op_balance = 0;
                }
            } else {
                $op_balance = 0;
            }



            if ($op_balance > 0) {
                $op_dr = $op_balance;
                $op_cr = 0;
            }

            if ($op_balance < 0) {
                $op_cr = abs($op_balance);
                $op_dr = 0;
            }

            if ($op_balance == 0) {
                $op_dr = 0;
                $op_cr = 0;
            }
            $dr_total = $item->dr + $op_dr;
            $cr_total = $item->cr + $op_cr;
            $balance_total = $dr_total - $cr_total;

            if ($balance_total > 0) {
                $balance_dr = abs($balance_total);
                $balance_cr = 0;
            } else {
                $balance_cr = abs($balance_total);
                $balance_dr = 0;
            }

            // Calculate Total 
            // $t_op_dr+=$op_dr;
            // $t_op_cr+=$op_cr;
            // $t_dr+=$item->dr;
            // $t_cr+=$item->cr;
            // $t_balance_dr+=$balance_dr;
            // $t_balance_cr+=$balance_cr;

            if (isset($get_sub_gl_data->main_acc_type)) {
                if ($get_sub_gl_data->main_acc_type == 'REVENUE') {
                    $head_of_acc = '4-REVENUE';
                } elseif ($get_sub_gl_data->main_acc_type == 'EXPENSES') {
                    $head_of_acc = '5-EXPENSES';
                } elseif ($get_sub_gl_data->main_acc_type == 'ASSETS') {
                    $head_of_acc = '3-ASSETS';
                } else {
                    $head_of_acc = '5-Other';
                }
            } else {
                $head_of_acc = '5-Other';
            }

            // Calculate Total 
            $vendor_t_op_dr += $op_dr;
            $vendor_t_op_cr += $op_cr;
            $vendor_t_dr += $item->dr;
            $vendor_t_cr += $item->cr;
            $vendor_t_balance_dr += $balance_dr;
            $vendor_t_balance_cr += $balance_cr;
        }


        $tbl .= '<tr>';
        $tbl .= '<td align="left" width="80px">&nbsp;' . $head_of_acc . '</td>';
        $tbl .= '<td align="left" width="100px">&nbsp;' . (isset($get_sub_gl_data->main_account_title) ? $get_sub_gl_data->main_account_title : '') . '</td>';
        $tbl .= '<td align="left" width="50px" valign="middle">&nbsp;' . (isset($get_sub_gl_data->sub_gl_acc_code) ? $get_sub_gl_data->sub_gl_acc_code : '') . '</td>';
        $tbl .= '<td align="left" width="260px" valign="middle">&nbsp;' . (isset($get_sub_gl_data->sub_gl_acc) ? $get_sub_gl_data->sub_gl_acc : '') . '</td>';
        if ($vendor_t_op_dr != 0) {
            $tbl .= '<td align="center" width="90px">' . number_format($vendor_t_op_dr) . '</td>';
        } else {
            $tbl .= '<td align="center" width="90px"></td>';
        }

        if ($vendor_t_op_cr != 0) {
            $tbl .= '<td align="center" width="90px">' . number_format($vendor_t_op_cr) . '</td>';
        } else {
            $tbl .= '<td align="center" width="90px"></td>';
        }

        if ($vendor_t_dr != 0) {
            $tbl .= '<td align="center" width="90px">' . number_format($vendor_t_dr) . '</td>';
        } else {
            $tbl .= '<td align="center" width="90px"></td>';
        }

        if ($vendor_t_cr != 0) {
            $tbl .= '<td align="center" width="90px">' . number_format($vendor_t_cr) . '</td>';
        } else {
            $tbl .= '<td align="center" width="90px"></td>';
        }

        if ($vendor_t_balance_dr != 0) {
            $tbl .= '<td align="center" width="90px">' . number_format($vendor_t_balance_dr) . '</td>';
        } else {
            $tbl .= '<td align="center" width="90px"></td>';
        }

        if ($vendor_t_balance_cr != 0) {
            $tbl .= '<td align="center" width="90px">' . number_format($vendor_t_balance_cr) . '</td>';
        } else {
            $tbl .= '<td align="center" width="90px"></td>';
        }

        $tbl .= '</tr>';

        $t_op_dr += $vendor_t_op_dr;
        $t_op_cr += $vendor_t_op_cr;
        $t_dr += $vendor_t_dr;
        $t_cr += $vendor_t_cr;
        $t_balance_dr += $vendor_t_balance_dr;
        $t_balance_cr += $vendor_t_balance_cr;
        // Vendor Total End
        $tbl .= '<tr>';
        $tbl .= '<td align="left" style="border-top: 1px solid black;" width="80px"><strong>Grand Total:</strong></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;" width="100px"></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;" width="50px"></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;" width="260px"></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;" width="90px"><strong>' . number_format($t_op_dr) . '</strong></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;" width="90px"><strong>' . number_format($t_op_cr) . '</strong></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;" width="90px"><strong>' . number_format($t_dr) . '</strong></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;" width="90px"><strong>' . number_format($t_cr) . '</strong></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;" width="90px"><strong>' . number_format($t_balance_dr) . '</strong></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;" width="90px"><strong>' . number_format($t_balance_cr) . '</strong></td>';
        $tbl .= '</tr>';
        $tbl .= '</table>';

        // PDF::SetXY(5, 50);
        PDF::writeHTMLCell(309, 0, 0, 50, $tbl, 0, 0, 0, true, 'C', true);

        PDF::Output('Trial-Balance-Current-FY-From' . $from_date . 'To' . $to_date . '.pdf', 'I');
        // Trial

    }


    // withholding_sales_taxon_services_report Reports
    public function withholding_sales_taxon_services_report(Request $request)
    {
        $data_list = [];
        $from_date = null;
        $to_date = null;
        if (isset($request->submitbtn)) {
            $from_date = date('Y-m-d', strtotime($request->from_date));
            $to_date = date('Y-m-d', strtotime($request->to_date));
            //     $data_list = DB::select("select 
            // (select project from projects where project_id=transactions.project_id) as project,
            // transactions.ums_transaction_id,
            // transactions.transaction_id,
            // transactions.transaction_date,
            // transactions.invoice_date,
            // transactions.invoice_no,
            // withholding_tax_rate.tax_year,
            // withholding_tax_rate.tax_payment_category,
            // withholding_tax_rate.tax_payment_nature,
            // withholding_tax_rate.tax_section,
            // withholding_tax_rate.tax_code,
            // withholding_tax_rate.tax_rate,
            // transactions_detail.dr taxable_amount,
            // round(transactions_detail.dr*withholding_tax_rate.tax_rate/100,0) as tax_amount,
            // transactions_detail.withholding_psid,
            // transactions_detail.withholding_cpr,
            // transactions_detail.withholding_bank,
            // transactions_detail.withholding_cheque_no,
            // transactions_detail.withholding_payment_date,
            // to_char(detail_chart_of_accounts.detail_account_id) as party_code,
            // detail_chart_of_accounts.detail_account_title as party_name,
            // detail_chart_of_accounts.vender_type as vender_type,
            // transactions_detail.pay_to,
            // transactions_detail.cr,
            // to_char(detail_chart_of_accounts.cnic) cnic,
            // detail_chart_of_accounts.ntn_no,
            // detail_chart_of_accounts.ftn_no,
            // detail_chart_of_accounts.passport_no,
            // detail_chart_of_accounts.phone_no,
            // detail_chart_of_accounts.cell_no,
            // detail_chart_of_accounts.fax_no,
            // detail_chart_of_accounts.email,
            // detail_chart_of_accounts.city,
            // detail_chart_of_accounts.address,
            // transactions_detail.cheque_no as cheque_no_display,
            // detail_chart_of_accounts.business_type as tax_payer_status,
            // audited,audited_date
            // from transactions,transactions_detail,withholding_tax_rate,detail_chart_of_accounts
            // where transactions.transaction_id=transactions_detail.transaction_id
            // and transactions_detail.detail_account_id=detail_chart_of_accounts.detail_account_id
            // and transactions_detail.withholding_tax_id=withholding_tax_rate.withholding_tax_id
            // and TRUNC(transactions.transaction_date) between '" . $from_date . "' and '" . $to_date . "'
            // and detail_chart_of_accounts.detail_account_id in (2959,2958)
            // order by transactions.transaction_date asc");
            $data_list = DB::select("select 
        (select project from projects where project_id=transactions.project_id) as project,
        transactions.ums_transaction_id,
        transactions.transaction_id,
        transactions.transaction_date,
        transactions.invoice_date,
        transactions.invoice_no,
        transactions_detail.withholding_psid,
        transactions_detail.withholding_cpr,
        transactions_detail.withholding_bank,
        transactions_detail.withholding_cheque_no,
        transactions_detail.withholding_payment_date,
        to_char(detail_chart_of_accounts.detail_account_id) as party_code,
        detail_chart_of_accounts.detail_account_title as party_name,
        detail_chart_of_accounts.vender_type as vender_type,
        transactions_detail.pay_to,
        transactions_detail.cr,
        
        to_char(detail_chart_of_accounts.cnic) cnic,
        detail_chart_of_accounts.ntn_no,
        detail_chart_of_accounts.ftn_no,
        detail_chart_of_accounts.passport_no,
        detail_chart_of_accounts.phone_no,
        detail_chart_of_accounts.cell_no,
        detail_chart_of_accounts.fax_no,
        detail_chart_of_accounts.email,
        detail_chart_of_accounts.city,
        detail_chart_of_accounts.address,
        transactions_detail.cheque_no as cheque_no_display,
        detail_chart_of_accounts.business_type as tax_payer_status,
        audited,audited_date
        from transactions,transactions_detail,detail_chart_of_accounts
        where transactions.transaction_id=transactions_detail.transaction_id
        and transactions_detail.detail_account_id=detail_chart_of_accounts.detail_account_id
        and TRUNC(transactions.transaction_date) between '" . $from_date . "' and '" . $to_date . "'
        and detail_chart_of_accounts.detail_account_id in (2959,2958)
        order by transactions.transaction_date asc");
            // dd($data_list);
        }
        return view('accounts.finance.reports.withholding_sales_taxon_services.withholding_sales_taxon_services_report', compact(
            'data_list',
            'from_date',
            'to_date'
        ));
    }

    public function withholding_sales_taxon_services_submit(Request $request)
    {
        // dd($request->all());
        if (
            !is_null($request->p3036_psid) &&
            !is_null($request->p3036_cpr) &&
            !is_null($request->p3036_bank) &&
            !is_null($request->p3036_cheque_no) &&
            !is_null($request->p3036_payment_date) &&
            !is_null($request->p3036_trans_ids)
        ) {
            // Convert the comma-separated transaction IDs to an array
            $transIds = explode(',', $request->p3036_trans_ids);

            DB::table('transactions_detail')
                ->where(function ($query) {
                    $query->where('dr', '>', 0)
                        ->whereNotNull('withholding_tax_id')
                        ->orWhere(function ($query) {
                            $query->where('cr', '>', 0)
                                ->whereNotNull('student_id');
                        });
                })
                ->whereIn('transaction_id', $transIds)
                ->update([
                    'wh_saletax_psid' => $request->p3036_psid,
                    'wh_saletax_cpr' => $request->p3036_cpr,
                    'wh_saletax_bank' => $request->p3036_bank,
                    'wh_saletax_city' => $request->p3036_city,
                    'wh_saletax_cheque_no' => $request->p3036_cheque_no,
                    'wh_saletax_payment_date' => $request->p3036_payment_date,
                ]);
        }
        return response()->json(['success' => true, 'message' => 'Data Updated Successfully!']);
    }


    public function sales_taxon_services_report(Request $request)
    {
        // dd($request->all());
        $data_list = [];
        $from_date = null;
        $to_date = null;

        if (isset($request->submitbtn)) {
            $from_date = date('Y-m-d', strtotime($request->from_date));
            $to_date = date('Y-m-d', strtotime($request->to_date));
            $data_list = DB::select("select 
        (select project from projects where project_id=transactions.project_id) as project,
        transactions.ums_transaction_id,
        transactions.transaction_id,
        transactions.transaction_date,
        transactions.invoice_date,
        transactions.invoice_no,
        transactions.student_id,
      
        transactions_detail.dr taxable_amount,
    
        transactions_detail.saletax_psid,
        transactions_detail.saletax_cpr,
        transactions_detail.saletax_bank,
        transactions_detail.saletax_city,
        transactions_detail.saletax_cheque_no,
        transactions_detail.saletax_payment_date,
        to_char(detail_chart_of_accounts.detail_account_id) as party_code,
        detail_chart_of_accounts.detail_account_title as party_name,
        detail_chart_of_accounts.vender_type as vender_type,
        transactions_detail.pay_to,
        transactions_detail.cr,
        to_char(detail_chart_of_accounts.cnic) cnic,
        detail_chart_of_accounts.ntn_no,
        detail_chart_of_accounts.ftn_no,
        detail_chart_of_accounts.passport_no,
        detail_chart_of_accounts.phone_no,
        detail_chart_of_accounts.cell_no,
        detail_chart_of_accounts.fax_no,
        detail_chart_of_accounts.email,
        detail_chart_of_accounts.city,
        detail_chart_of_accounts.address,
        transactions.ledger_type,
        transactions_detail.cheque_no as cheque_no_display,
        detail_chart_of_accounts.business_type as tax_payer_status,
        audited,audited_date
        from transactions,transactions_detail,detail_chart_of_accounts
        where transactions.transaction_id=transactions_detail.transaction_id
        and transactions_detail.detail_account_id=detail_chart_of_accounts.detail_account_id

        and TRUNC(transactions.transaction_date) between '" . $from_date . "' and '" . $to_date . "'
        and detail_chart_of_accounts.detail_account_id in (3111)
        order by transactions.transaction_date asc");
            // dd($data_list);
        }

        return view('accounts.finance.reports.withholding_sales_taxon_services.sales_taxon_services_report', compact(
            'data_list',
            'from_date',
            'to_date'
        ));
    }

    public function sales_taxon_services_submit(Request $request)
    {
        // dd($request->all());
        if (
            !is_null($request->p3036_psid) &&
            !is_null($request->p3036_cpr) &&
            !is_null($request->p3036_bank) &&
            !is_null($request->p3036_cheque_no) &&
            !is_null($request->p3036_payment_date) &&
            !is_null($request->p3036_trans_ids)
        ) {
            // Convert the comma-separated transaction IDs to an array
            $transIds = explode(',', $request->p3036_trans_ids);

            DB::table('transactions_detail')
                ->where(function ($query) {
                    $query->where('dr', '>', 0)
                        ->whereNotNull('withholding_tax_id')
                        ->orWhere(function ($query) {
                            $query->where('cr', '>', 0)
                                ->whereNotNull('student_id');
                        });
                })
                ->whereIn('transaction_id', $transIds)
                ->update([
                    'saletax_psid' => $request->p3036_psid,
                    'saletax_cpr' => $request->p3036_cpr,
                    'saletax_bank' => $request->p3036_bank,
                    'saletax_city' => $request->p3036_city,
                    'saletax_cheque_no' => $request->p3036_cheque_no,
                    'saletax_payment_date' => $request->p3036_payment_date,
                ]);
        }
        return response()->json(['success' => true, 'message' => 'Data Updated Successfully!']);
    }
}

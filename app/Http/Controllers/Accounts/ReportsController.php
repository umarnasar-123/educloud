<?php

namespace App\Http\Controllers\Accounts;

use App\Exports\AccountsExport;
use App\Exports\TransactionExport;
use App\Http\Controllers\Controller;
use App\Models\Accounts\AccountImport;
use App\Models\Accounts\TransactionsDetailsImport;
use Illuminate\Http\Request;
use App\Imports\AccountsImport;
use App\Imports\TransactionImport;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Auth;

class ReportsController extends Controller
{
    public function finance_student_report(Request $request)
    {
        $data = [];
        $start_date = null;
        $end_date = null;
        $search_message = true;
        if (isset($request->submitbtn)) {
            $search_message = false;
            $start_date = date('Y-m-d', strtotime($request->start_date));
            $end_date = date('Y-m-d', strtotime($request->end_date));

            $data = DB::select("select STUDENT_ID,
            (select student_name from STUDENTS_ENROLLMENT_REPORT where student_id = c.STUDENT_ID) name,
            (select father_name from STUDENTS_ENROLLMENT_REPORT where student_id = c.STUDENT_ID) father_name,
            (select program from STUDENTS_ENROLLMENT_REPORT where student_id = c.STUDENT_ID) program,
            (select reg_no from STUDENTS_ENROLLMENT_REPORT where student_id = c.STUDENT_ID) reg_no,
            (select current_address from STUDENTS_ENROLLMENT_REPORT where student_id = c.STUDENT_ID) address,
            (select student_cell_no from STUDENTS_ENROLLMENT_REPORT where student_id = c.STUDENT_ID) cell_no,
            (select FACULTY from STUDENTS_ENROLLMENT_REPORT where student_id = c.STUDENT_ID) faculty,
            (select PROJECT from STUDENTS_ENROLLMENT_REPORT where student_id = c.STUDENT_ID) project,
            NARRATION, cr,con_date,
            transaction_date
            from student_concession_fee c where transaction_date BETWEEN '" . $start_date . "' and  '" . $end_date . "'
            ORDER BY faculty,PROJECT");

            // dd($data);
        }
        if ($data != "") {
            $show_all_view = true;
        } else {
            $show_all_view = false;
        }

        return view('accounts.report', compact('data', 'start_date', 'end_date', 'show_all_view', 'search_message'));
    }

    public function incomeScheduleEducation(Request $request)
    {
        $fromDate = '';
        $toDate = '';
        if (!empty($request->input('fromDate')) && !empty($request->input('toDate')) &&
        Carbon::createFromFormat('Y-m-d', $request->input('fromDate')) && 
        Carbon::createFromFormat('Y-m-d', $request->input('toDate'))) {
            $fromDateInput = $request->input('fromDate');

            $toDateInput = $request->input('toDate');
     
            // $fromDate = date('Y-m-d', strtotime($fromDateInput));
            // $toDate = date('Y-m-d', strtotime($toDateInput));

            $fromDate = Carbon::createFromFormat('Y-m-d', $fromDateInput)->format('d-M-y');
            $toDate = Carbon::createFromFormat('Y-m-d', $toDateInput)->format('d-M-y');
    
    }
            
            // dd($fromDate);

          
 if ($request->ajax()) {
                $query = DB::select("SELECT TRANS_STUDENT_ID, 
STUDENT_NAME, 
faculty_id,
(select class_code from main_class_codes where class_code_id = (select parent_class_Code_id from students_enrollment where student_id = TRANS_STUDENT_ID)) as
CLASS_CODE,
(select faculty from faculties where faculty_id = x.faculty_id) as faculty,
(select project from projects where project_id = (select project_id from students_enrollment_report ser where ser.student_id = trans_student_id) ) as project,
(select project_id from students_enrollment_report ser where ser.student_id = trans_student_id) 
as project_id,CLASS_CODE_ID,SESSION_TYPE,PROGRAM_SHORT_NAME,

STATUS,GENDER, DROPPED_DATE,ADMISSION_DATE,ADMISSION_TYPE,
MIN(DUE_DATE) as  Charged_From,
MAX(DUE_DATE) as Charged_To,

decode(sign(sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0))),1,
sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0)),
0) as opening_educational_receivable ,
decode(sign(sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0))),-1,
sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0)),0) as
 opening_educational_payable,
SUM(NVL(CR_ADMISSION_INCOME,0)) - SUM(NVL(DR_ADMISSION_INCOME,0)) as ADMISSION_INCOME,
SUM(NVL(CR_TUITION_INCOME,0)) - SUM(NVL(DR_TUITION_INCOME,0)) as TUITION_INCOME,
SUM(NVL(CR_ANNUAL_INCOME,0)) - SUM(NVL(DR_ANNUAL_INCOME,0)) as OTHER_CHARGES,
SUM(NVL(CR_educational_ADD,0)) - SUM(NVL(DR_educational_ADD,0)) as educational_ADDITIONS,
SUM(NVL(CR_educational_WO,0)) - SUM(NVL(DR_educational_WO,0)) as educational_WRITE_OFF,
SUM(NVL(educational_DISCOUNT,0)) as educational_DISCOUNT,
(-SUM(NVL(educational_RECEIPT,0))) as educational_RECEIPT,
(SUM(NVL(educational_REFUNDS,0)) + (SUM(NVL(DR_educational_REFUNDS,0)) - SUM(NVL(CR_educational_REFUNDS,0)))) as educational_REFUNDS,
CASE WHEN 
(decode(sign(sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0))),1,
sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0)),
0) +
decode(sign(sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0))),-1,
sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0)),
0)
 +
SUM(NVL(CR_ADMISSION_INCOME,0)) - SUM(NVL(DR_ADMISSION_INCOME,0)) +
SUM(NVL(CR_TUITION_INCOME,0)) - SUM(NVL(DR_TUITION_INCOME,0)) +
SUM(NVL(CR_ANNUAL_INCOME,0)) - SUM(NVL(DR_ANNUAL_INCOME,0)) +
SUM(NVL(CR_educational_ADD,0)) - SUM(NVL(DR_educational_ADD,0)) +
SUM(NVL(CR_educational_WO,0)) - SUM(NVL(DR_educational_WO,0)) +
(-SUM(NVL(educational_RECEIPT,0))) +
(SUM(NVL(educational_REFUNDS,0)) + (SUM(NVL(DR_educational_REFUNDS,0)) - SUM(NVL(CR_educational_REFUNDS,0))
+SUM(NVL(educational_DISCOUNT,0)))))
>0 THEN 
(decode(sign(sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0))),1,
sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0)),
0) +
decode(sign(sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0))),-1,
sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0)),
0)
 +
SUM(NVL(CR_ADMISSION_INCOME,0)) - SUM(NVL(DR_ADMISSION_INCOME,0)) +
SUM(NVL(CR_TUITION_INCOME,0)) - SUM(NVL(DR_TUITION_INCOME,0)) +
SUM(NVL(CR_ANNUAL_INCOME,0)) - SUM(NVL(DR_ANNUAL_INCOME,0)) +
SUM(NVL(CR_educational_ADD,0)) - SUM(NVL(DR_educational_ADD,0)) +
SUM(NVL(CR_educational_WO,0)) - SUM(NVL(DR_educational_WO,0)) +
(-SUM(NVL(educational_RECEIPT,0))) +
(SUM(NVL(educational_REFUNDS,0)) + (SUM(NVL(DR_educational_REFUNDS,0)) - SUM(NVL(CR_educational_REFUNDS,0))
+SUM(NVL(educational_DISCOUNT,0))))) 
 else 0 end as Closing_educational_receivable ,
 CASE WHEN 
(decode(sign(sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0))),1,
sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0)),
0) +
decode(sign(sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0))),-1,
sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0)),
0)
 +
SUM(NVL(CR_ADMISSION_INCOME,0)) - SUM(NVL(DR_ADMISSION_INCOME,0)) +
SUM(NVL(CR_TUITION_INCOME,0)) - SUM(NVL(DR_TUITION_INCOME,0)) +
SUM(NVL(CR_ANNUAL_INCOME,0)) - SUM(NVL(DR_ANNUAL_INCOME,0)) +
SUM(NVL(CR_educational_ADD,0)) - SUM(NVL(DR_educational_ADD,0)) +
SUM(NVL(CR_educational_WO,0)) - SUM(NVL(DR_educational_WO,0)) +
(-SUM(NVL(educational_RECEIPT,0))) +
(SUM(NVL(educational_REFUNDS,0)) + (SUM(NVL(DR_educational_REFUNDS,0)) - SUM(NVL(CR_educational_REFUNDS,0))
+SUM(NVL(educational_DISCOUNT,0)))))
<0 THEN 
(decode(sign(sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0))),1,
sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0)),
0) +
decode(sign(sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0))),-1,
sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0)),
0)
 +
SUM(NVL(CR_ADMISSION_INCOME,0)) - SUM(NVL(DR_ADMISSION_INCOME,0)) +
SUM(NVL(CR_TUITION_INCOME,0)) - SUM(NVL(DR_TUITION_INCOME,0)) +
SUM(NVL(CR_ANNUAL_INCOME,0)) - SUM(NVL(DR_ANNUAL_INCOME,0)) +
SUM(NVL(CR_educational_ADD,0)) - SUM(NVL(DR_educational_ADD,0)) +
SUM(NVL(CR_educational_WO,0)) - SUM(NVL(DR_educational_WO,0)) +
(-SUM(NVL(educational_RECEIPT,0))) +
(SUM(NVL(educational_REFUNDS,0)) + (SUM(NVL(DR_educational_REFUNDS,0)) - SUM(NVL(CR_educational_REFUNDS,0))+
SUM(NVL(educational_DISCOUNT,0))
))) 
 else 0 end as  Closing_educational_payable,
 SUM(NVL(CR_EDUCATIONAL_DEPOSIT,0)) as SECURITY_DEPOSIT,
   (select semester_id from students_enrollment_report ser where ser.student_id = trans_student_id) as semester_id
FROM ( 
    select a.transaction_date,a.transaction_id, a.trans_student_id,SE.STUDENT_NAME, SE.STATUS,SE.GENDER, SE.DROPPED_DATE,
    SE.ADMISSION_DATE,SE.ADMISSION_TYPE,CC.CLASS_CODE_ID, CC.SESSION_TYPE,CC.PROGRAM_SHORT_NAME,
a.detail_account_id,b.detail_account_title,
(select distinct faculty_id from students_enrollment_report ser where ser.student_id = a.trans_student_id) as Faculty_id,a.voucher_type,a.dr,a.cr,
case when A.voucher_tYpe in ('AFV','PFV','CFV','BR','JV','BP','RFV') AND trunc(A.transaction_date) < '" . $fromDate . "'  AND B.DETAIL_ACCOUNT_ID IN (223,295,1079) THEN NVL(DR,0) ELSE 0 END as DR_opening_balance,
case when A.voucher_tYpe in ('AFV','PFV','CFV','BR','JV','BP','RFV') AND trunc(A.transaction_date) < '" . $fromDate . "'  AND B.DETAIL_ACCOUNT_ID IN (223,295,1079) THEN NVL(CR,0) ELSE 0 END as CR_opening_balance,
case when A.voucher_tYpe in ('PFV','RFV') AND A.TRANSACTION_DATE BETWEEN '" . $fromDate . "' and '" . $toDate . "' THEN TRANSACTION_DATE ELSE NULL END as DUE_DATE,
case when A.voucher_tYpe in ('PFV','AFV') AND B.DETAIL_ACCOUNT_ID IN (337) AND A.TRANSACTION_DATE BETWEEN '" . $fromDate . "' and '" . $toDate . "' THEN DR ELSE 0 END as DR_ADMISSION_INCOME,
case when A.voucher_tYpe in ('PFV','AFV') AND B.DETAIL_ACCOUNT_ID IN (337) AND A.TRANSACTION_DATE BETWEEN '" . $fromDate . "' and '" . $toDate . "' THEN CR ELSE 0 END as CR_ADMISSION_INCOME,
case when A.voucher_tYpe in ('PFV','AFV','RFV') AND B.DETAIL_ACCOUNT_ID IN (2) AND A.TRANSACTION_DATE BETWEEN '" . $fromDate . "' and '" . $toDate . "' THEN DR ELSE 0 END as DR_TUITION_INCOME,
case when A.voucher_tYpe in ('PFV','AFV','RFV') AND B.DETAIL_ACCOUNT_ID IN (2) AND A.TRANSACTION_DATE BETWEEN '" . $fromDate . "' and '" . $toDate . "' THEN CR ELSE 0 END as CR_TUITION_INCOME,
case when A.voucher_tYpe in ('PFV','AFV') AND B.DETAIL_ACCOUNT_ID IN (7,12,14,25,339,340,371,372,373,374,376,377,389,2779,2780,2781,2725,2683) AND A.TRANSACTION_DATE BETWEEN '" . $fromDate . "' and '" . $toDate . "' THEN DR ELSE 0 END as DR_ANNUAL_INCOME,
case when A.voucher_tYpe in ('PFV','AFV') AND B.DETAIL_ACCOUNT_ID IN (7,12,14,25,339,340,371,372,373,374,376,377,389,2779,2780,2781,2725,2683) AND A.TRANSACTION_DATE BETWEEN '" . $fromDate . "' and '" . $toDate . "' THEN CR ELSE 0 END as CR_ANNUAL_INCOME,
case when A.voucher_tYpe in ('AFV') AND B.DETAIL_ACCOUNT_ID IN (961,1054) AND A.TRANSACTION_DATE BETWEEN '" . $fromDate . "' and '" . $toDate . "' THEN DR ELSE 0 END as DR_educational_ADD,
Case when A.voucher_tYpe in ('AFV') AND B.DETAIL_ACCOUNT_ID IN (961,1054) AND A.TRANSACTION_DATE BETWEEN '" . $fromDate . "' and '" . $toDate . "' THEN CR ELSE 0 END as CR_educational_ADD,
case when A.voucher_tYpe in ('AFV') AND B.DETAIL_ACCOUNT_ID = 230 AND A.TRANSACTION_DATE BETWEEN '" . $fromDate . "' and '" . $toDate . "' THEN DR ELSE 0 END as DR_educational_WO,
case when A.voucher_tYpe in ('AFV') AND B.DETAIL_ACCOUNT_ID = 230 AND A.TRANSACTION_DATE BETWEEN '" . $fromDate . "' and '" . $toDate . "' THEN CR ELSE 0 END as CR_educational_WO,
case when A.voucher_tYpe in ('CFV') AND B.DETAIL_ACCOUNT_ID IN (648,642,645,644,647,646,641,643,639,651,1102,1101,640,1192) AND A.TRANSACTION_DATE BETWEEN '" . $fromDate . "' and '" . $toDate . "' THEN -nvl(DR,0) ELSE 0 END as educational_DISCOUNT,
case when A.voucher_tYpe in ('BR') AND B.DETAIL_ACCOUNT_ID IN (295,1079,223) AND A.TRANSACTION_DATE BETWEEN '" . $fromDate . "' and '" . $toDate . "' THEN CR ELSE 0 END as educational_RECEIPT,
case when A.voucher_tYpe in ('BR') AND B.DETAIL_ACCOUNT_ID IN (295,1079,223) AND A.TRANSACTION_DATE BETWEEN '" . $fromDate . "' and '" . $toDate . "' THEN DR ELSE 0 END as educational_REFUNDS,
case when A.voucher_tYpe in ('BP','JV') AND B.DETAIL_ACCOUNT_ID IN (295,1079,223)  AND A.TRANSACTION_DATE BETWEEN '" . $fromDate . "' and '" . $toDate . "' THEN DR ELSE 0 END as DR_educational_REFUNDS,
case when A.voucher_tYpe in ('BP','JV') AND B.DETAIL_ACCOUNT_ID IN (295,1079,223) AND A.TRANSACTION_DATE BETWEEN '" . $fromDate . "' and '" . $toDate . "' THEN CR ELSE 0 END as CR_educational_REFUNDS,
case when A.voucher_tYpe in ('BR') AND B.DETAIL_ACCOUNT_ID IN (573) AND A.TRANSACTION_DATE BETWEEN '" . $fromDate . "' and '" . $toDate . "' THEN CR ELSE 0 END as CR_EDUCATIONAL_DEPOSIT,
a.detail_narration from drcr_transactions a, detail_chart_of_accounts B, students_enrollment SE,(
SELECT MCC.CLASS_CODE_ID, MCC.YEAR||'-'||DECODE(MCC.SESSIONS,'Spring',1,2) AS SESSION_TYPE, P.PROGRAM_SHORT_NAME FROM MAIN_CLASS_CODES MCC, PROGRAMS P
WHERE MCC.PROGRAM_ID= P.PROGRAM_ID
) CC
where a.detail_account_id=b.detail_account_id
 and a.ledger_type='Fee Related' 
 and b.detail_account_id in (648,642,645,644,647,646,641,643,639,651,1102,1101,640,295,1079,223,230,961,1054,
  7,12,14,25,339,340,371,372,373,374,376,377,389,2,337,573,1192,2779,2780,2781,2683,2725)
 AND A.TRANS_STUDENT_ID=SE.STUDENT_ID
AND SE.CLASS_CODE_ID=CC.CLASS_CODE_ID(+)
order by  detail_account_id
  ) x
GROUP BY TRANS_STUDENT_ID,STUDENT_NAME, faculty_id,STATUS,GENDER,DROPPED_DATE,ADMISSION_DATE,ADMISSION_TYPE,
CLASS_CODE_ID,SESSION_TYPE,PROGRAM_SHORT_NAME
ORDER BY  TRANS_STUDENT_ID");
                // dd($query);
 return DataTables::of(collect($query)) // Convert the raw query result to a collection
        ->addIndexColumn() // Add the index column
        ->make(true);
           
 }




 
 return view('accounts.revenue.income_schedule_education');
        

    }


    public function incomeScheduleTransport (Request $request)
    {
        $fromDate = '';
        $toDate = '';
        
        if (!empty($request->input('fromDate')) && !empty($request->input('toDate'))) {
            try {
                // Parse and format dates consistently
                $fromDate = Carbon::createFromFormat('Y-m-d', $request->input('fromDate'))->format('d-M-Y');
                $toDate = Carbon::createFromFormat('Y-m-d', $request->input('toDate'))->format('d-M-Y');
                
                // Ensure the month abbreviation is in uppercase (Oracle expects this)
                $fromDate = strtoupper($fromDate);
                $toDate = strtoupper($toDate);
            } catch (\Exception $e) {
                return response()->json(['error' => 'Invalid date format'], 400);
            }
        }
            
            // dd($fromDate,$toDate);

          
 if ($request->ajax()) {
    try {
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
       case when A.voucher_tYpe in ('ATV','PTV','BR','JV','BP') AND a.transaction_date < TO_DATE(:fromDate, 'DD-MON-YYYY') AND B.DETAIL_ACCOUNT_ID IN (1081,677,782) THEN NVL(DR,0) ELSE 0 END DR_opening_balance,
 case when A.voucher_tYpe in ('ATV','PTV','BR','JV','BP') AND a.transaction_date < TO_DATE(:fromDate, 'DD-MON-YYYY') AND B.DETAIL_ACCOUNT_ID IN (1081,677,782) THEN NVL(CR,0) ELSE 0 END CR_opening_balance,
              case when A.voucher_tYpe in ('PTV') AND A.TRANSACTION_DATE BETWEEN TO_DATE(:fromDate, 'DD-MON-YYYY') and TO_DATE(:toDate, 'DD-MON-YYYY') THEN TRANSACTION_DATE ELSE NULL END DUE_DATE,
              case when A.voucher_tYpe in ('PTV','ATV') AND B.DETAIL_ACCOUNT_ID IN (3,398,961) AND A.TRANSACTION_DATE BETWEEN TO_DATE(:fromDate, 'DD-MON-YYYY') and TO_DATE(:toDate, 'DD-MON-YYYY') THEN DR ELSE 0 END DR_TRANSPORT_INCOME,
case when A.voucher_tYpe in ('PTV','ATV') AND B.DETAIL_ACCOUNT_ID IN (3,398,961) AND A.TRANSACTION_DATE BETWEEN TO_DATE(:fromDate, 'DD-MON-YYYY') and TO_DATE(:toDate, 'DD-MON-YYYY') THEN CR ELSE 0 END CR_TRANSPORT_INCOME,
case when A.voucher_tYpe in ('ATV','PTV') AND B.DETAIL_ACCOUNT_ID IN (1054,671,2609,2766) AND A.TRANSACTION_DATE BETWEEN TO_DATE(:fromDate, 'DD-MON-YYYY') and TO_DATE(:toDate, 'DD-MON-YYYY') THEN DR ELSE 0 END DR_TRANSPORT_ADD,
case when A.voucher_tYpe in ('ATV','PTV') AND B.DETAIL_ACCOUNT_ID IN (1054,671,2609,2766) AND A.TRANSACTION_DATE BETWEEN TO_DATE(:fromDate, 'DD-MON-YYYY') and TO_DATE(:toDate, 'DD-MON-YYYY') THEN CR ELSE 0 END CR_TRANSPORT_ADD,
case when A.voucher_tYpe in ('ATV') AND B.DETAIL_ACCOUNT_ID = 230 AND A.TRANSACTION_DATE BETWEEN TO_DATE(:fromDate, 'DD-MON-YYYY') and TO_DATE(:toDate, 'DD-MON-YYYY') THEN DR ELSE 0 END DR_TRANSPORT_WO,
case when A.voucher_tYpe in ('ATV') AND B.DETAIL_ACCOUNT_ID = 230 AND A.TRANSACTION_DATE BETWEEN TO_DATE(:fromDate, 'DD-MON-YYYY') and TO_DATE(:toDate, 'DD-MON-YYYY') THEN CR ELSE 0 END CR_TRANSPORT_WO,
case when A.voucher_tYpe in ('ATV') AND B.DETAIL_ACCOUNT_ID = 399 AND A.TRANSACTION_DATE BETWEEN TO_DATE(:fromDate, 'DD-MON-YYYY') and TO_DATE(:toDate, 'DD-MON-YYYY') THEN DR ELSE 0 END TRANSPORT_DISCOUNT,
case when A.voucher_tYpe in ('BR') AND B.DETAIL_ACCOUNT_ID = 1081 AND A.TRANSACTION_DATE BETWEEN TO_DATE(:fromDate, 'DD-MON-YYYY') and TO_DATE(:toDate, 'DD-MON-YYYY') THEN CR ELSE 0 END TRANSPORT_RECEIPT,
case when A.voucher_tYpe in ('BR') AND B.DETAIL_ACCOUNT_ID IN (1081,677,782) AND A.TRANSACTION_DATE BETWEEN TO_DATE(:fromDate, 'DD-MON-YYYY') and TO_DATE(:toDate, 'DD-MON-YYYY') THEN DR ELSE 0 END TRANSPORT_REFUNDS,
case when A.voucher_tYpe in ('BP','JV') AND B.DETAIL_ACCOUNT_ID IN (1081,677,782) AND A.TRANSACTION_DATE BETWEEN TO_DATE(:fromDate, 'DD-MON-YYYY') and TO_DATE(:toDate, 'DD-MON-YYYY') THEN DR ELSE 0 END DR_TRANSPORT_REFUNDS,
case when A.voucher_tYpe in ('BP','JV') AND B.DETAIL_ACCOUNT_ID IN (1081,677,782) AND A.TRANSACTION_DATE BETWEEN TO_DATE(:fromDate, 'DD-MON-YYYY') and TO_DATE(:toDate, 'DD-MON-YYYY') THEN CR ELSE 0 END CR_TRANSPORT_REFUNDS,
                 a.detail_narration 
                  from drcr_transactions a, detail_chart_of_accounts B, students_enrollment SE
                  where a.detail_account_id=b.detail_account_id
                  and a.ledger_type='Transport Related' 
               and b.detail_account_id in (3,398,399,961,1054,230,1081,677,782,671,2609,2766)
                  AND A.TRANS_STUDENT_ID=SE.STUDENT_ID
                  order by detail_account_id
                ) x
                 GROUP BY TRANS_STUDENT_ID,STUDENT_NAME, faculty_id,TRANSPORT_STATUS,GENDER,TRANSPORT_DROPPED_DATE,TRANSPORT_ADMISSION_DATE
                ORDER BY TRANS_STUDENT_ID
            ", [
                'fromDate' => $fromDate,
                'toDate' => $toDate
            ]);
                // dd($query);
 return DataTables::of(collect($query)) 
        ->addIndexColumn() 
        ->make(true);
    } catch (\Exception $e) {
        return response()->json(['error' => 'Database error: ' . $e->getMessage()], 500);
    }
           
 }

 
 return view('accounts.revenue.income_schedule_transport');
        

    }









    public function incomeScheduleHostel(Request $request)
    {
        $fromDate = '';
        $toDate = '';
        
        if (!empty($request->input('fromDate')) && !empty($request->input('toDate'))) {
            try {
                $fromDate = Carbon::createFromFormat('Y-m-d', $request->input('fromDate'))->format('d-M-Y');
                $toDate = Carbon::createFromFormat('Y-m-d', $request->input('toDate'))->format('d-M-Y');
                
                $fromDate = strtoupper($fromDate);
                $toDate = strtoupper($toDate);
            } catch (\Exception $e) {
                return response()->json(['error' => 'Invalid date format'], 400);
            }
        }
            
            // dd($fromDate,$toDate);

          
 if ($request->ajax()) {
    try {
                $query = DB::select("SELECT TRANS_STUDENT_ID, 
STUDENT_NAME, HOSTEL_ROOM_NO,
faculty_id,
(select faculty from faculties where faculty_id = x.faculty_id) faculty,
(select project from projects where project_id = (select project_id from students_enrollment_report ser where ser.student_id = trans_student_id) ) project,

(select project_id from students_enrollment_report ser where ser.student_id = trans_student_id) as project_id,
HOSTEL_STATUS,GENDER, HOSTEL_DROPPED_DATE,HOSTEL_ADMISSION_DATE,
MIN(DUE_DATE) Charged_From,
MAX(DUE_DATE) Charged_To,
ROUND(-
(SUM(NVL(DR_HOSTEL_INCOME,0)) - SUM(NVL(CR_HOSTEL_INCOME,0))/
decode( nvl(
ROUND(MONTHS_BETWEEN(MAX(DUE_DATE),MIN(DUE_DATE))),0),0,1,ROUND(MONTHS_BETWEEN(MAX(DUE_DATE),MIN(DUE_DATE)))+1))
)
 HOSTEL_RATE,
decode(sign(sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0))),1,
sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0)),
0) opening_hostel_receivable, 
decode(sign(sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0))),-1,
sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0)),
0)
 opening_hostel_payable,
SUM(NVL(CR_HOSTEL_INCOME,0)) - SUM(NVL(DR_HOSTEL_INCOME,0)) HOSTEL_INCOME,
SUM(NVL(CR_HOSTEL_ADD,0)) - SUM(NVL(DR_HOSTEL_ADD,0)) HOSTEL_ADDITIONS,
SUM(NVL(CR_HOSTEL_WO,0)) - SUM(NVL(DR_HOSTEL_WO,0)) HOSTEL_WRITE_OFF,
(-SUM(NVL(HOSTEL_RECEIPT,0))) HOSTEL_RECEIPT,
(SUM(NVL(HOSTEL_REFUNDS,0)) + (SUM(NVL(DR_HOSTEL_REFUNDS,0)) - SUM(NVL(CR_HOSTEL_REFUNDS,0)))) HOSTEL_REFUNDS,
CASE WHEN 
(decode(sign(sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0))),1,
sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0)),
0) +
decode(sign(sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0))),-1,
sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0)),
0)
 +
SUM(NVL(CR_HOSTEL_INCOME,0)) - SUM(NVL(DR_HOSTEL_INCOME,0)) +
SUM(NVL(CR_HOSTEL_ADD,0)) - SUM(NVL(DR_HOSTEL_ADD,0)) +
SUM(NVL(CR_HOSTEL_WO,0)) - SUM(NVL(DR_HOSTEL_WO,0)) +
(-SUM(NVL(HOSTEL_RECEIPT,0))) +
(SUM(NVL(HOSTEL_REFUNDS,0)) + (SUM(NVL(DR_HOSTEL_REFUNDS,0)) - SUM(NVL(CR_HOSTEL_REFUNDS,0)))))
>0 THEN 
(decode(sign(sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0))),1,
sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0)),
0) +
decode(sign(sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0))),-1,
sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0)),
0)
 +
SUM(NVL(CR_HOSTEL_INCOME,0)) - SUM(NVL(DR_HOSTEL_INCOME,0)) +
SUM(NVL(CR_HOSTEL_ADD,0)) - SUM(NVL(DR_HOSTEL_ADD,0)) +
SUM(NVL(CR_HOSTEL_WO,0)) - SUM(NVL(DR_HOSTEL_WO,0)) +
(-SUM(NVL(HOSTEL_RECEIPT,0))) +
(SUM(NVL(HOSTEL_REFUNDS,0)) + (SUM(NVL(DR_HOSTEL_REFUNDS,0)) - SUM(NVL(CR_HOSTEL_REFUNDS,0))))) 
 else 0 end  Closing_hostel_receivable,
 ---
 CASE WHEN 
(decode(sign(sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0))),1,
sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0)),
0) +
decode(sign(sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0))),-1,
sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0)),
0)
 +
SUM(NVL(CR_HOSTEL_INCOME,0)) - SUM(NVL(DR_HOSTEL_INCOME,0)) +
SUM(NVL(CR_HOSTEL_ADD,0)) - SUM(NVL(DR_HOSTEL_ADD,0)) +
SUM(NVL(CR_HOSTEL_WO,0)) - SUM(NVL(DR_HOSTEL_WO,0)) +
(-SUM(NVL(HOSTEL_RECEIPT,0))) +
(SUM(NVL(HOSTEL_REFUNDS,0)) + (SUM(NVL(DR_HOSTEL_REFUNDS,0)) - SUM(NVL(CR_HOSTEL_REFUNDS,0)))))
<0 THEN 
(decode(sign(sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0))),1,
sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0)),
0) +
decode(sign(sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0))),-1,
sum(nvl(DR_opening_balance,0)) - sum(nvl(CR_opening_balance,0)),
0)
 +
SUM(NVL(CR_HOSTEL_INCOME,0)) - SUM(NVL(DR_HOSTEL_INCOME,0)) +
SUM(NVL(CR_HOSTEL_ADD,0)) - SUM(NVL(DR_HOSTEL_ADD,0)) +
SUM(NVL(CR_HOSTEL_WO,0)) - SUM(NVL(DR_HOSTEL_WO,0)) +
(-SUM(NVL(HOSTEL_RECEIPT,0))) +
(SUM(NVL(HOSTEL_REFUNDS,0)) + (SUM(NVL(DR_HOSTEL_REFUNDS,0)) - SUM(NVL(CR_HOSTEL_REFUNDS,0))))) 
 else 0 end  Closing_hostel_payable,
    
  ---
  SUM(NVL(HOSTEL_DEPOSIT,0)) HOSTEL_DEPOSIT,HOSTEL_TYPE,
    (select max(transaction_date)  from drcr_transactions DCT where student_id = x.TRANS_STUDENT_ID and detail_account_id =1079 and voucher_type ='BR') max_date,
      (select status from students_enrollment_report ser where student_id = TRANS_STUDENT_ID) main_status,
   (select semester from students_enrollment_report ser where student_id = TRANS_STUDENT_ID) semester
  
--,SUM(NVL(DR_HOSTEL_INCOME,0)) - SUM(NVL(CR_HOSTEL_INCOME,0)) DIV,decode( nvl(
---ROUND(MONTHS_BETWEEN(MAX(DUE_DATE),MIN(DUE_DATE))),0),0,1,ROUND(MONTHS_BETWEEN(MAX(DUE_DATE),MIN(DUE_DATE)))+1) b
  FROM ( select a.transaction_date,a.transaction_id, a.trans_student_id,SE.STUDENT_NAME, SE.HOSTEL_ROOM_NO,
SE.HOSTEL_STATUS,SE.GENDER, SE.HOSTEL_DROPPED_DATE,SE.HOSTEL_ADMISSION_DATE,
a.detail_account_id,b.detail_account_title,
(select distinct faculty_id from students_enrollment_report ser where ser.student_id = a.trans_student_id) Faculty_id,
a.voucher_type,a.dr,a.cr,
case when A.voucher_tYpe in ('AHV','PHV','BR','BP','JV') AND a.transaction_date < TO_DATE(:fromDate, 'DD-MON-YYYY')  AND B.DETAIL_ACCOUNT_ID IN ( 1080,417,381)  THEN NVL(DR,0) ELSE 0 END DR_opening_balance,
case when A.voucher_tYpe in ('AHV','PHV','BR','BP','JV') AND a.transaction_date < TO_DATE(:fromDate, 'DD-MON-YYYY')  AND B.DETAIL_ACCOUNT_ID IN ( 1080,417,381) THEN NVL(CR,0) ELSE 0 END CR_opening_balance,
case when  A.voucher_tYpe in ('PHV') AND A.TRANSACTION_DATE BETWEEN TO_DATE(:fromDate, 'DD-MON-YYYY') and TO_DATE(:toDate, 'DD-MON-YYYY') THEN TRANSACTION_DATE ELSE NULL END DUE_DATE,
case when A.voucher_tYpe in ('PHV','AHV') AND B.DETAIL_ACCOUNT_ID IN (22,961) AND A.TRANSACTION_DATE BETWEEN TO_DATE(:fromDate, 'DD-MON-YYYY') and TO_DATE(:toDate, 'DD-MON-YYYY') THEN DR ELSE 0 END DR_HOSTEL_INCOME,
case when A.voucher_tYpe in ('PHV','AHV') AND B.DETAIL_ACCOUNT_ID IN (22,961) AND A.TRANSACTION_DATE BETWEEN TO_DATE(:fromDate, 'DD-MON-YYYY') and TO_DATE(:toDate, 'DD-MON-YYYY') THEN CR ELSE 0 END CR_HOSTEL_INCOME,
case when A.voucher_tYpe in ('AHV') AND B.DETAIL_ACCOUNT_ID in (1054,397) AND A.TRANSACTION_DATE BETWEEN TO_DATE(:fromDate, 'DD-MON-YYYY') and TO_DATE(:toDate, 'DD-MON-YYYY') THEN DR ELSE 0 END DR_HOSTEL_ADD,
case when A.voucher_tYpe in ('AHV') AND B.DETAIL_ACCOUNT_ID in (1054,397) AND A.TRANSACTION_DATE BETWEEN TO_DATE(:fromDate, 'DD-MON-YYYY') and TO_DATE(:toDate, 'DD-MON-YYYY') THEN CR ELSE 0 END CR_HOSTEL_ADD,
case when A.voucher_tYpe in ('AHV') AND B.DETAIL_ACCOUNT_ID = 230 AND A.TRANSACTION_DATE BETWEEN TO_DATE(:fromDate, 'DD-MON-YYYY') and TO_DATE(:toDate, 'DD-MON-YYYY') THEN DR ELSE 0 END DR_HOSTEL_WO,
case when A.voucher_tYpe in ('AHV') AND B.DETAIL_ACCOUNT_ID = 230 AND A.TRANSACTION_DATE BETWEEN TO_DATE(:fromDate, 'DD-MON-YYYY') and TO_DATE(:toDate, 'DD-MON-YYYY') THEN CR ELSE 0 END CR_HOSTEL_WO,
case when A.voucher_tYpe in ('BR') AND B.DETAIL_ACCOUNT_ID = 1080 AND A.TRANSACTION_DATE BETWEEN TO_DATE(:fromDate, 'DD-MON-YYYY') and TO_DATE(:toDate, 'DD-MON-YYYY') THEN CR ELSE 0 END HOSTEL_RECEIPT,
case when A.voucher_tYpe in ('BR') AND B.DETAIL_ACCOUNT_ID IN (1080,417,381) AND A.TRANSACTION_DATE BETWEEN TO_DATE(:fromDate, 'DD-MON-YYYY') and TO_DATE(:toDate, 'DD-MON-YYYY') THEN DR ELSE 0 END HOSTEL_REFUNDS,
case when A.voucher_tYpe in ('BP','JV') AND B.DETAIL_ACCOUNT_ID IN (1080,417,381)  AND A.TRANSACTION_DATE BETWEEN TO_DATE(:fromDate, 'DD-MON-YYYY') and TO_DATE(:toDate, 'DD-MON-YYYY') THEN DR ELSE 0 END DR_HOSTEL_REFUNDS,
case when A.voucher_tYpe in ('BP','JV') AND B.DETAIL_ACCOUNT_ID IN (1080,417,381) AND A.TRANSACTION_DATE BETWEEN TO_DATE(:fromDate, 'DD-MON-YYYY') and TO_DATE(:toDate, 'DD-MON-YYYY') THEN CR ELSE 0 END CR_HOSTEL_REFUNDS,
case when A.voucher_tYpe in ('BR') AND B.DETAIL_ACCOUNT_ID = 574 AND A.TRANSACTION_DATE BETWEEN TO_DATE(:fromDate, 'DD-MON-YYYY') and TO_DATE(:toDate, 'DD-MON-YYYY') THEN CR ELSE 0 END HOSTEL_DEPOSIT, 
 (select HOSTEL_NAME  from HOSTEL WHERE HOSTEL_ID = (SELECT  HOSTEL_ID FROM STUDENTS_ENROLLMENT WHERE STUDENT_ID = A.trans_student_id)  ) HOSTEL_TYPE,                                                                                
                              a.detail_narration from drcr_transactions a, detail_chart_of_accounts B, students_enrollment SE
where a.detail_account_id=b.detail_account_id
---and a.trans_student_id= '500-2011'
 and a.ledger_type='Hostel Related' 
 and b.detail_account_id in (22,961,1054,230,1080,417,381,574,397)
 ---AND A.TRANSACTION_DATE BETWEEN :p216_v_fromdate and :p216_v_todate
 AND A.TRANS_STUDENT_ID=SE.STUDENT_ID
order by  detail_account_id
   ) x
GROUP BY TRANS_STUDENT_ID,STUDENT_NAME, HOSTEL_ROOM_NO,faculty_id,HOSTEL_STATUS,GENDER,HOSTEL_DROPPED_DATE,HOSTEL_ADMISSION_DATE,HOSTEL_TYPE
ORDER BY  TRANS_STUDENT_ID
            ", [
                'fromDate' => $fromDate,
                'toDate' => $toDate
            ]);
                // dd($query);
 return DataTables::of(collect($query)) // Convert the raw query result to a collection
        ->addIndexColumn() // Add the index column
        ->make(true);
    } catch (\Exception $e) {
        return response()->json(['error' => 'Database error: ' . $e->getMessage()], 500);
    }
           
 }




 
 return view('accounts.revenue.income_schedule_hostel');
        

    }







}





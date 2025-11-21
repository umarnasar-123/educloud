<?php

namespace App\Http\Controllers\Accounts\FinanceManagement;

use Carbon\Carbon;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use App\Models\Accounts\Finance\CreateTaxNature;
use App\Models\Accounts\Finance\CreateTaxSection;
use App\Models\Accounts\Finance\CreateHeadOfTaxation;
use App\Models\Accounts\Finance\CreateTaxPayerStatus;
use App\Models\Accounts\Finance\CreateTypeOfTaxation;
use App\Models\Accounts\Finance\CreateHeadOfTaxSection;

class TaxController extends Controller
{
    ///////////////   HEAD OF TAXATION   \\\\\\\\\\\\\\\\\\\\
     public function index()
     {
       return view('accounts.tax_report.index');
     }

     public function psidupdate(Request $request)
     {
        $validator = Validator::make($request->all(), [
            'transaction_ids' => 'required|string',
            'psid' => 'required|string',
            'cpr' => 'required|string',
            'city' => 'required|string',
            'bank' => 'required|string',
            // 'cheque_no' => 'required|string',
            'payment_date' => 'required|date',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first(),
            ]);
        }
        try {
        DB::beginTransaction();

        $transactionIds = explode(',', $request->transaction_ids);
        // Check if all transaction IDs exist in the database
        $existingIds = DB::table('transactions_detail')
            ->whereIn('transaction_id', $transactionIds)
            ->select('transaction_id')
            ->groupBy('transaction_id')
            ->get();
            // dd($existingIds);
    
        if (count($existingIds) !== count($transactionIds)) {
            return response()->json(['status'=> false ,'message' => 'Some Transaction IDs do not exist. No changes were made.'], 400);
        }
    
        // Use Database Transaction to ensure atomicity
  
         \DB::table('transactions_detail')
            ->whereIn('transaction_id', $transactionIds)
            ->update([
                'WITHHOLDING_PSID' => $request->psid,
                'WITHHOLDING_CPR' => $request->cpr,
                'WITHHOLDING_CITY' => $request->city,
                'WITHHOLDING_BANK' => $request->bank,
                'WITHHOLDING_CHEQUE_NO' => $request->cheque_no,
                'WITHHOLDING_PAYMENT_DATE' => $request->payment_date
            ]);
    
    
            DB::commit();
            return response()->json(['status'=> true ,'message' => 'Transactions updated successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status'=> false ,'message' => 'Database error: ' . $e->getMessage()], 500);
        }
      
        // return response()->json(['message' => 'Transactions updated successfully']);
     }
     public function getTransactions(Request $request)
{
    $fromDate = $request->input('from_date');
    $toDate = $request->input('to_date');

    // Fetch data based on the query logic
    $query = "
   select
(select project from projects where project_id=transactions.project_id) as Project,
transactions.transaction_id,
transactions.transaction_date,
withholding_tax_rate.tax_year,
withholding_tax_rate.tax_payment_category,
withholding_tax_rate.tax_payment_nature,
withholding_tax_rate.tax_section,
withholding_tax_rate.tax_code,
withholding_tax_rate.tax_rate,
transactions_detail.dr taxable_amount,
round(transactions_detail.dr*withholding_tax_rate.tax_rate/100,0) as Tax_Amount,
transactions_detail.withholding_psid,
transactions_detail.withholding_cpr,
transactions_detail.withholding_bank,
transactions_detail.withholding_cheque_no,
transactions_detail.withholding_payment_date,
to_char(detail_chart_of_accounts.detail_account_id) as Party_Code,
detail_chart_of_accounts.detail_account_title as Party_Name,
detail_chart_of_accounts.vender_type as Vender_Type,
transactions_detail.pay_to,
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
detail_chart_of_accounts.business_type as tax_payer_Status,
audited,audited_date,
(select payment_date from acc_transactions where transaction_id=transactions.ums_transaction_id) as clearing_date
from transactions,transactions_detail,withholding_tax_rate,detail_chart_of_accounts
where transactions.transaction_id=transactions_detail.transaction_id
and transactions_detail.detail_account_id=detail_chart_of_accounts.detail_account_id
and transactions_detail.withholding_tax_id=withholding_tax_rate.withholding_tax_id
and transactions.transaction_date between to_date(:p3036_from_Date) and to_date(:p3036_to_Date)
and transactions_detail.dr>0
and transactions.voucher_type='BP'
and withholding_tax_rate.tax_rate>0
union all
select
(select project from projects where project_id=transactions.project_id) as Project,
transactions.transaction_id,
transactions.transaction_date,
withholding_tax_rate.tax_year,
withholding_tax_rate.tax_payment_category,
withholding_tax_rate.tax_payment_nature,
withholding_tax_rate.tax_section,
withholding_tax_rate.tax_code,
withholding_tax_rate.tax_rate,
round(transactions_detail.cr*100/5) as taxable_amount,
round(transactions_detail.cr) as Tax_Amount,
transactions_detail.withholding_psid,
transactions_detail.withholding_cpr,
transactions_detail.withholding_bank,
transactions_detail.withholding_cheque_no,
transactions_detail.withholding_payment_date,
students_enrollment.student_id as Party_Code,
students_enrollment.guardian_name as Party_Name,
null,
null,
students_enrollment.guardian_nic as cnic,
null,
null,
null,
null,
null,
null,
null,
null,
null,
null,
transactions_detail.cheque_no as cheque_no_display,
audited,audited_date,
(select payment_date from acc_transactions where transaction_id=transactions.ums_transaction_id) as clearing_date
from transactions,transactions_detail,withholding_tax_rate,students_enrollment
where transactions.transaction_id=transactions_detail.transaction_id
and transactions_detail.student_id=students_enrollment.student_id
and withholding_tax_rate.withholding_tax_id=14
and transactions.issued_voucher_no is not null
and transactions_detail.detail_account_id=321
and transactions_Detail.cr>0
and transactions.transaction_date between to_date(:p3036_from_Date) and to_date(:p3036_to_Date)
order by 3
";

$data = DB::select($query, [
    'p3036_from_Date' => $fromDate,
    'p3036_to_Date' => $toDate
]);
 foreach ($data as $key => $value) {
    // dd($value->project);
    $value->head_of_tax_section = DB::table('acc_withholding_tr_detail')->where('tax_code',$value->tax_code)->pluck('head_of_tax_section')->first();
    // dd($value->tax_code);
    $value->transaction_date = \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $value->transaction_date)->format('j-M-Y');

    # code...
 }
// dd($data);

    return DataTables::of($data)->make(true);
}

    public function headoftaxationCreate()
    {
        $data_acc = DB::table('acc_head_of_taxation')
            ->select('acc_head_of_taxation.*', 'acc_companies.company_name as company_name')
            ->join('acc_companies', 'acc_head_of_taxation.assign_company', '=', 'acc_companies.company_code')
            ->where('acc_head_of_taxation.status', 'Active')
            ->orderby('acc_head_of_taxation.id', 'DESC')
            ->get();

        return view('accounts.finance.tax_management.create_head_of_taxation.create', compact('data_acc'));
    }

    public function headoftaxationList()
    {
        $data_acc = DB::table('acc_head_of_taxation')
            ->select('acc_head_of_taxation.*', 'acc_companies.company_name as company_name')
            ->join('acc_companies', 'acc_head_of_taxation.assign_company', '=', 'acc_companies.company_code')
            ->where('acc_head_of_taxation.status', 'Active')
            ->orderby('acc_head_of_taxation.id', 'DESC')
            ->get();

        return view('accounts.finance.tax_management.create_head_of_taxation.index', compact('data_acc'));
    }

    public function headoftaxationStore(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_taxation_code' => 'required',
                'head_of_taxation' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_taxation_code.required' => 'This Field is Required',
                'head_of_taxation.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');
        $data = $request->all();

        $save_data = CreateHeadOfTaxation::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'head_of_taxation_code' => strtoupper($data['head_of_taxation_code']),
                'head_of_taxation' => strtoupper($data['head_of_taxation']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/acc/headoftaxation/create')->with('success', 'Record Added Successfully');
    }

    public function headoftaxationEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);
        $data = DB::table('acc_head_of_taxation')->select('*')->where('id', $id)->first();

        return view("accounts.finance.tax_management.create_head_of_taxation.edit")->with(['data' => $data]);
    }

    public function headoftaxationUpdate(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                // 'head_of_taxation_code' => 'required',
                'head_of_taxation' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                // 'head_of_taxation_code.required'=>'This Field is Required',
                'head_of_taxation.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = CreateHeadOfTaxation::find($id);
        $edit_data->assign_company = strtoupper($input['assign_company']);
        // $edit_data->head_of_taxation_code=strtoupper($input['head_of_taxation_code']);
        $edit_data->head_of_taxation = strtoupper($input['head_of_taxation']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/headoftaxation/list')->with('success', 'Record Updated Successfully');
    }

    public function get_companytitlebyid_forheadoftaxation(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $head_of_taxation = strtoupper($input['head_of_taxation']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_head_of_taxation where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and head_of_taxation='" . $head_of_taxation . "'");
        $check_duplicate_1 = DB::select("select * from acc_head_of_taxation where head_of_taxation_code='" . $head_of_taxation_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_head_of_taxation where head_of_taxation='" . $head_of_taxation . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'duplicate_error' => $duplicate_error
            ],
        ];

        return response()->json($output);
    }

    public function checkduplicate_forheadoftaxation(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $head_of_taxation = strtoupper($input['head_of_taxation']);

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_head_of_taxation where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and head_of_taxation='" . $head_of_taxation . "'");
        $check_duplicate_1 = DB::select("select * from acc_head_of_taxation where head_of_taxation_code='" . $head_of_taxation_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_head_of_taxation where head_of_taxation='" . $head_of_taxation . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'duplicate_error' => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }


    ///////////////   TYPE OF TAXATION   \\\\\\\\\\\\\\\\\\\\

    public function typeoftaxationCreate()
    {
        //    $data_acc=DB::table('acc_type_of_taxation')->where('status','Active')->orderby('id','DESC')->get();
        $data_acc = DB::table('acc_type_of_taxation')
            ->select('acc_type_of_taxation.*', 'acc_companies.company_name as company_name', 'acc_head_of_taxation.head_of_taxation as head_of_taxation')
            ->join('acc_companies', 'acc_type_of_taxation.assign_company', '=', 'acc_companies.company_code')
            ->join('acc_head_of_taxation', 'acc_type_of_taxation.head_of_taxation_code', '=', 'acc_head_of_taxation.head_of_taxation_code')
            ->where('acc_type_of_taxation.status', 'Active')
            ->orderby('acc_type_of_taxation.id', 'DESC')
            ->get();

        return view('accounts.finance.tax_management.create_type_of_taxation.create', compact('data_acc'));
    }

    public function typeoftaxationList()
    {
        //    $data_acc=DB::table('acc_type_of_taxation')->where('status','Active')->orderby('id','DESC')->get();
        $data_acc = DB::table('acc_type_of_taxation')
            ->select('acc_type_of_taxation.*', 'acc_companies.company_name as company_name', 'acc_head_of_taxation.head_of_taxation as head_of_taxation')
            ->join('acc_companies', 'acc_type_of_taxation.assign_company', '=', 'acc_companies.company_code')
            ->join('acc_head_of_taxation', 'acc_type_of_taxation.head_of_taxation_code', '=', 'acc_head_of_taxation.head_of_taxation_code')
            ->where('acc_type_of_taxation.status', 'Active')
            ->orderby('acc_type_of_taxation.id', 'DESC')
            ->get();

        return view('accounts.finance.tax_management.create_type_of_taxation.index', compact('data_acc'));
    }

    public function typeoftaxationStore(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_taxation_code' => 'required',
                'type_of_taxation_code' => 'required',
                'type_of_taxation' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_taxation_code.required' => 'This Field is Required',
                'type_of_taxation_code.required' => 'This Field is Required',
                'type_of_taxation.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');
        $data = $request->all();

        $save_data = CreateTypeOfTaxation::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'head_of_taxation_code' => strtoupper($data['head_of_taxation_code']),
                'type_of_taxation_code' => strtoupper($data['type_of_taxation_code']),
                'type_of_taxation' => strtoupper($data['type_of_taxation']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/acc/typeoftaxation/create')->with('success', 'Record Added Successfully');
    }

    public function typeoftaxationEdit(Request $request)
    {
        $input = $request->all();
        $id = base64_decode($input['id']);
        $data = DB::table('acc_type_of_taxation')->select('*')->where('id', $id)->first();

        return view("accounts.finance.tax_management.create_type_of_taxation.edit")->with(['data' => $data]);
    }

    public function typeoftaxationUpdate(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_taxation_code' => 'required',
                //    'type_of_taxation_code' => 'required'
                'type_of_taxation' => 'required'

            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_taxation_code.required' => 'This Field is Required',
                'type_of_taxation.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = CreateTypeOfTaxation::find($id);
        $edit_data->assign_company = strtoupper($input['assign_company']);
        $edit_data->head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        //    $edit_data->type_of_taxation_code=strtoupper($input['type_of_taxation_code']);
        $edit_data->type_of_taxation = strtoupper($input['type_of_taxation']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/typeoftaxation/list')->with('success', 'Record Updated Successfully');
    }

    public function get_companytitlebyid_fortypeoftaxation(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $type_of_taxation = strtoupper($input['type_of_taxation']);
        $type_of_taxation_code = strtoupper($input['type_of_taxation_code']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }
        $headoftaxation_list = DB::table('acc_head_of_taxation')->where('assign_company', $company_code)->get();

        $headoftaxation_dropdown = '';
        $headoftaxation_dropdown .= '<option value="">Select Head Of Taxation</option>';
        foreach ($headoftaxation_list as $row) {
            $headoftaxation_dropdown .= '<option value="' . $row->head_of_taxation_code . '">' . $row->head_of_taxation_code . ' - (' . $row->head_of_taxation . ')</option>';
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_type_of_taxation where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and type_of_taxation='" . $type_of_taxation . "' and type_of_taxation_code='" . $type_of_taxation_code . "'");
        $check_duplicate_1 = DB::select("select * from acc_type_of_taxation where type_of_taxation_code='" . $type_of_taxation_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_type_of_taxation where type_of_taxation='" . $type_of_taxation . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'headoftaxation_dropdown' => $headoftaxation_dropdown,
                'duplicate_error' => $duplicate_error
            ],
        ];

        return response()->json($output);
    }


    public function get_headoftaxationtitlebyid_fortypeoftaxation(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $type_of_taxation = strtoupper($input['type_of_taxation']);
        $type_of_taxation_code = strtoupper($input['type_of_taxation_code']);
        $get_headtaxation_title = DB::select("select * from acc_head_of_taxation where head_of_taxation_code='" . $head_of_taxation_code . "'");
        if ($get_headtaxation_title) {
            $headtaxation_title = $get_headtaxation_title[0]->head_of_taxation;
        } else {
            $headtaxation_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_type_of_taxation where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and type_of_taxation='" . $type_of_taxation . "' and type_of_taxation_code='" . $type_of_taxation_code . "'");
        $check_duplicate_1 = DB::select("select * from acc_type_of_taxation where type_of_taxation_code='" . $type_of_taxation_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_type_of_taxation where type_of_taxation='" . $type_of_taxation . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'headtaxation_title' => $headtaxation_title,
                'duplicate_error' => $duplicate_error
            ],
        ];
        return response()->json($output);
    }

    public function checkduplicate_fortypeoftaxation(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $type_of_taxation = strtoupper($input['type_of_taxation']);
        $type_of_taxation_code = strtoupper($input['type_of_taxation_code']);

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_type_of_taxation where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and type_of_taxation='" . $type_of_taxation . "' and type_of_taxation_code='" . $type_of_taxation_code . "'");
        $check_duplicate_1 = DB::select("select * from acc_type_of_taxation where type_of_taxation_code='" . $type_of_taxation_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_type_of_taxation where type_of_taxation='" . $type_of_taxation . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'duplicate_error' => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    ///////////////   HEAD OF TAX SECTION   \\\\\\\\\\\\\\\\\\\\

    public function headoftaxsectionCreate()
    {
        // $data_acc = DB::table('acc_head_of_tax_section')->where('status', 'Active')->orderby('id', 'DESC')->get();
        $data_acc = DB::table('acc_head_of_tax_section')
            ->select('acc_head_of_tax_section.*', 'acc_companies.company_name as company_name', 'acc_head_of_taxation.head_of_taxation as head_of_taxation', 'acc_type_of_taxation.type_of_taxation as type_of_taxation')
            ->join('acc_companies', 'acc_head_of_tax_section.assign_company', '=', 'acc_companies.company_code')
            ->join('acc_head_of_taxation', 'acc_head_of_tax_section.head_of_taxation_code', '=', 'acc_head_of_taxation.head_of_taxation_code')
            ->join('acc_type_of_taxation', 'acc_head_of_tax_section.type_of_taxation_code', '=', 'acc_type_of_taxation.type_of_taxation_code')
            ->where('acc_head_of_tax_section.status', 'Active')
            ->orderby('acc_head_of_tax_section.id', 'DESC')
            ->get();

        return view('accounts.finance.tax_management.create_head_of_tax_section.create', compact('data_acc'));
    }

    public function headoftaxsectionList()
    {
        // $data_acc=DB::table('acc_head_of_tax_section')->where('status','Active')->orderby('id','DESC')->get();
        $data_acc = DB::table('acc_head_of_tax_section')
            ->select('acc_head_of_tax_section.*', 'acc_companies.company_name as company_name', 'acc_head_of_taxation.head_of_taxation as head_of_taxation', 'acc_type_of_taxation.type_of_taxation as type_of_taxation')
            ->join('acc_companies', 'acc_head_of_tax_section.assign_company', '=', 'acc_companies.company_code')
            ->join('acc_head_of_taxation', 'acc_head_of_tax_section.head_of_taxation_code', '=', 'acc_head_of_taxation.head_of_taxation_code')
            ->join('acc_type_of_taxation', 'acc_head_of_tax_section.type_of_taxation_code', '=', 'acc_type_of_taxation.type_of_taxation_code')
            ->where('acc_head_of_tax_section.status', 'Active')
            ->orderby('acc_head_of_tax_section.id', 'DESC')
            ->get();
        return view('accounts.finance.tax_management.create_head_of_tax_section.index', compact('data_acc'));
    }

    public function headoftaxsectionStore(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_taxation_code' => 'required',
                'type_of_taxation_code' => 'required',
                'head_of_tax_section' => 'required',
                'head_of_tax_section_code' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_taxation_code.required' => 'This Field is Required',
                'type_of_taxation_code.required' => 'This Field is Required',
                'head_of_tax_section.required' => 'This Field is Required',
                'head_of_tax_section_code.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');
        $data = $request->all();

        $save_data = CreateHeadOfTaxSection::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'head_of_taxation_code' => strtoupper($data['head_of_taxation_code']),
                'type_of_taxation_code' => strtoupper($data['type_of_taxation_code']),
                'head_of_tax_section_code' => strtoupper($data['head_of_tax_section_code']),
                'head_of_tax_section' => strtoupper($data['head_of_tax_section']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/acc/headoftaxsection/create')->with('success', 'Record Added Successfully');
    }

    public function headoftaxsectionEdit(Request $request)
    {
        $input = $request->all();
        $id = base64_decode($input['id']);
        $data = DB::table('acc_head_of_tax_section')->select('*')->where('id', $id)->first();

        return view("accounts.finance.tax_management.create_head_of_tax_section.edit")->with(['data' => $data]);
    }

    public function headoftaxsectionUpdate(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_taxation_code' => 'required',
                'type_of_taxation_code' => 'required',
                'head_of_tax_section' => 'required'
                // 'head_of_tax_section_code' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_taxation_code.required' => 'This Field is Required',
                'type_of_taxation.required' => 'This Field is Required',
                'head_of_tax_section.required' => 'This Field is Required'
                // 'head_of_tax_section_code.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = CreateHeadOfTaxSection::find($id);
        $edit_data->assign_company = strtoupper($input['assign_company']);
        $edit_data->head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $edit_data->type_of_taxation_code = strtoupper($input['type_of_taxation_code']);
        // $edit_data->head_of_tax_section_code = strtoupper($input['head_of_tax_section_code']);
        $edit_data->head_of_tax_section = strtoupper($input['head_of_tax_section']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Inactive";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/headoftaxsection/list')->with('success', 'Record Updated Successfully');
    }

    public function get_companytitlebyid_forheadoftaxsection(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $type_of_taxation_code = strtoupper($input['type_of_taxation_code']);
        $head_of_tax_section_code = strtoupper($input['head_of_tax_section_code']);
        $head_of_tax_section = strtoupper($input['head_of_tax_section']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }

        $headoftaxation_list = DB::table('acc_head_of_taxation')->where('assign_company', $company_code)->get();

        $headoftaxation_dropdown = '';
        $headoftaxation_dropdown .= '<option value="">Select Head Of Taxation</option>';
        foreach ($headoftaxation_list as $row) {
            $headoftaxation_dropdown .= '<option value="' . $row->head_of_taxation_code . '">' . $row->head_of_taxation_code . ' - (' . $row->head_of_taxation . ')</option>';
        }

        $typeoftaxation_list = DB::table('acc_type_of_taxation')->where('assign_company', $company_code)->get();

        $typeoftaxation_dropdown = '';
        $typeoftaxation_dropdown .= '<option value="">Select Type Of Taxation</option>';
        foreach ($typeoftaxation_list as $row) {
            $typeoftaxation_dropdown .= '<option value="' . $row->type_of_taxation_code . '">' . $row->type_of_taxation_code . ' - (' . $row->type_of_taxation . ')</option>';
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_head_of_tax_section where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and type_of_taxation_code='" . $type_of_taxation_code . "' and head_of_tax_section_code='" . $head_of_tax_section_code . "' and head_of_tax_section='" . $head_of_tax_section . "'");
        $check_duplicate_1 = DB::select("select * from acc_head_of_tax_section where head_of_tax_section_code='" . $head_of_tax_section_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_head_of_tax_section where head_of_tax_section='" . $head_of_tax_section . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'headoftaxation_dropdown' => $headoftaxation_dropdown,
                'typeoftaxation_dropdown' => $typeoftaxation_dropdown,
                'duplicate_error' => $duplicate_error
            ],
        ];

        return response()->json($output);
    }


    public function get_headoftaxationtitlebyid_forheadoftaxsection(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $type_of_taxation_code = strtoupper($input['type_of_taxation_code']);
        $head_of_tax_section_code = strtoupper($input['head_of_tax_section_code']);
        $head_of_tax_section = strtoupper($input['head_of_tax_section']);
        $get_headtaxation_title = DB::select("select * from acc_head_of_taxation where head_of_taxation_code='" . $head_of_taxation_code . "'");
        if ($get_headtaxation_title) {
            $headtaxation_title = $get_headtaxation_title[0]->head_of_taxation;
        } else {
            $headtaxation_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_head_of_tax_section where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and type_of_taxation_code='" . $type_of_taxation_code . "' and head_of_tax_section_code='" . $head_of_tax_section_code . "' and head_of_tax_section='" . $head_of_tax_section . "'");
        $check_duplicate_1 = DB::select("select * from acc_head_of_tax_section where head_of_tax_section_code='" . $head_of_tax_section_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_head_of_tax_section where head_of_tax_section='" . $head_of_tax_section . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'headtaxation_title' => $headtaxation_title,
                'duplicate_error' => $duplicate_error
            ],
        ];

        return response()->json($output);
    }


    public function get_typeoftaxationtitlebyid_forheadoftaxsection(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $type_of_taxation_code = strtoupper($input['type_of_taxation_code']);
        $head_of_tax_section_code = strtoupper($input['head_of_tax_section_code']);
        $head_of_tax_section = strtoupper($input['head_of_tax_section']);
        $get_typetaxation_title = DB::select("select * from acc_type_of_taxation where type_of_taxation_code='" . $type_of_taxation_code . "'");
        if ($get_typetaxation_title) {
            $typetaxation_title = $get_typetaxation_title[0]->type_of_taxation;
        } else {
            $typetaxation_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_head_of_tax_section where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and type_of_taxation_code='" . $type_of_taxation_code . "' and head_of_tax_section_code='" . $head_of_tax_section_code . "' and head_of_tax_section='" . $head_of_tax_section . "'");
        $check_duplicate_1 = DB::select("select * from acc_head_of_tax_section where head_of_tax_section_code='" . $head_of_tax_section_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_head_of_tax_section where head_of_tax_section='" . $head_of_tax_section . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'typetaxation_title' => $typetaxation_title,
                'duplicate_error' => $duplicate_error
            ],
        ];

        return response()->json($output);
    }

    public function checkduplicate_forheadoftaxsection(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $type_of_taxation_code = strtoupper($input['type_of_taxation_code']);
        $head_of_tax_section_code = strtoupper($input['head_of_tax_section_code']);
        $head_of_tax_section = strtoupper($input['head_of_tax_section']);

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_head_of_tax_section where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and type_of_taxation_code='" . $type_of_taxation_code . "' and head_of_tax_section_code='" . $head_of_tax_section_code . "' and head_of_tax_section='" . $head_of_tax_section . "'");
        $check_duplicate_1 = DB::select("select * from acc_head_of_tax_section where head_of_tax_section_code='" . $head_of_tax_section_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_head_of_tax_section where head_of_tax_section='" . $head_of_tax_section . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'duplicate_error' => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }


    ///////////////   TAX SECTION   \\\\\\\\\\\\\\\\\\\\


    public function taxsectionCreate()
    {
        $data_acc = DB::table('acc_tax_section')
            ->select('acc_tax_section.*', 'acc_companies.company_name as company_name', 'acc_head_of_taxation.head_of_taxation as head_of_taxation', 'acc_type_of_taxation.type_of_taxation as type_of_taxation', 'acc_head_of_tax_section.head_of_tax_section as head_of_tax_section')
            ->join('acc_companies', 'acc_tax_section.assign_company', '=', 'acc_companies.company_code')
            ->join('acc_head_of_taxation', 'acc_tax_section.head_of_taxation_code', '=', 'acc_head_of_taxation.head_of_taxation_code')
            ->join('acc_type_of_taxation', 'acc_tax_section.type_of_taxation_code', '=', 'acc_type_of_taxation.type_of_taxation_code')
            ->join('acc_head_of_tax_section', 'acc_tax_section.head_of_tax_section_code', '=', 'acc_head_of_tax_section.head_of_tax_section_code')
            ->where('acc_tax_section.status', 'Active')
            ->orderby('acc_tax_section.id', 'DESC')
            ->get();

        return view('accounts.finance.tax_management.create_tax_section.create', compact('data_acc'));
    }

    public function taxsectionList()
    {
        $data_acc = DB::table('acc_tax_section')
            ->select('acc_tax_section.*', 'acc_companies.company_name as company_name', 'acc_head_of_taxation.head_of_taxation as head_of_taxation', 'acc_type_of_taxation.type_of_taxation as type_of_taxation', 'acc_head_of_tax_section.head_of_tax_section as head_of_tax_section')
            ->join('acc_companies', 'acc_tax_section.assign_company', '=', 'acc_companies.company_code')
            ->join('acc_head_of_taxation', 'acc_tax_section.head_of_taxation_code', '=', 'acc_head_of_taxation.head_of_taxation_code')
            ->join('acc_type_of_taxation', 'acc_tax_section.type_of_taxation_code', '=', 'acc_type_of_taxation.type_of_taxation_code')
            ->join('acc_head_of_tax_section', 'acc_tax_section.head_of_tax_section_code', '=', 'acc_head_of_tax_section.head_of_tax_section_code')
            ->where('acc_tax_section.status', 'Active')
            ->orderby('acc_tax_section.id', 'DESC')
            ->get();

        return view('accounts.finance.tax_management.create_tax_section.index', compact('data_acc'));
    }

    public function taxsectionStore(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_taxation_code' => 'required',
                'type_of_taxation_code' => 'required',
                'head_of_tax_section_code' => 'required',
                'tax_section_code' => 'required',
                'tax_section' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_taxation_code.required' => 'This Field is Required',
                'type_of_taxation_code.required' => 'This Field is Required',
                'head_of_tax_section_code.required' => 'This Field is Required',
                'tax_section_code.required' => 'This Field is Required',
                'tax_section.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');
        $data = $request->all();

        $save_data = CreateTaxSection::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'head_of_taxation_code' => strtoupper($data['head_of_taxation_code']),
                'type_of_taxation_code' => strtoupper($data['type_of_taxation_code']),
                'head_of_tax_section_code' => strtoupper($data['head_of_tax_section_code']),
                'tax_section_code' => strtoupper($data['tax_section_code']),
                'tax_section' => strtoupper($data['tax_section']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/acc/taxsection/create')->with('success', 'Record Added Successfully');
    }


    public function taxsectionEdit(Request $request)
    {
        $input = $request->all();
        $id = base64_decode($input['id']);
        $data = DB::table('acc_tax_section')->select('*')->where('id', $id)->first();

        return view("accounts.finance.tax_management.create_tax_section.edit")->with(['data' => $data]);
    }

    public function taxsectionUpdate(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_taxation_code' => 'required',
                'type_of_taxation_code' => 'required',
                'head_of_tax_section_code' => 'required',
                // 'tax_section_code' => 'required',
                'tax_section' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_taxation_code.required' => 'This Field is Required',
                'type_of_taxation_code.required' => 'This Field is Required',
                'head_of_tax_section_code.required' => 'This Field is Required',
                //  'tax_section_code.required'=>'This Field is Required',
                'tax_section.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = CreateTaxSection::find($id);
        $edit_data->assign_company = strtoupper($input['assign_company']);
        $edit_data->head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $edit_data->type_of_taxation_code = strtoupper($input['type_of_taxation_code']);
        $edit_data->head_of_tax_section_code = strtoupper($input['head_of_tax_section_code']);
        //  $edit_data->tax_section_code=strtoupper($input['tax_section_code']);
        $edit_data->tax_section = strtoupper($input['tax_section']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/taxsection/list')->with('success', 'Record Updated Successfully');
    }

    public function get_companytitlebyid_fortaxsection(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $type_of_taxation_code = strtoupper($input['type_of_taxation_code']);
        $head_of_tax_section_code = strtoupper($input['head_of_tax_section_code']);
        $tax_section_code = strtoupper($input['tax_section_code']);
        $tax_section = strtoupper($input['tax_section']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
       
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }
        $headoftaxation_list = DB::table('acc_head_of_taxation')->where('assign_company', $company_code)->get();

        $headoftaxation_dropdown = '';
        $headoftaxation_dropdown .= '<option value="">Select Head Of Taxation</option>';
        foreach ($headoftaxation_list as $row) {
            $headoftaxation_dropdown .= '<option value="' . $row->head_of_taxation_code . '">' . $row->head_of_taxation_code . ' - (' . $row->head_of_taxation . ')</option>';
        }

        $typeoftaxation_list = DB::table('acc_type_of_taxation')->where('assign_company', $company_code)->get();

        $typeoftaxation_dropdown = '';
        $typeoftaxation_dropdown .= '<option value="">Select Type Of Taxation</option>';
        foreach ($typeoftaxation_list as $row) {
            $typeoftaxation_dropdown .= '<option value="' . $row->type_of_taxation_code . '">' . $row->type_of_taxation_code . ' - (' . $row->type_of_taxation . ')</option>';
        }

        $headOfTaxSection_list = DB::table('acc_head_of_tax_section')->where('assign_company', $company_code)->get();

        $headoftaxsection_dropdown = '';
        $headoftaxsection_dropdown .= '<option value="">Select Head Of Tax Section</option>';
        foreach ($headOfTaxSection_list as $row) {
            $headoftaxsection_dropdown .= '<option value="' . $row->head_of_tax_section_code . '">' . $row->head_of_tax_section_code . ' - (' . $row->head_of_tax_section . ')</option>';
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_tax_section where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and type_of_taxation_code='" . $type_of_taxation_code . "' and head_of_tax_section_code='" . $head_of_tax_section_code . "' and tax_section_code='" . $tax_section_code . "' and tax_section='" . $tax_section . "'");
        $check_duplicate_1 = DB::select("select * from acc_tax_section where tax_section_code='" . $tax_section_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_tax_section where tax_section='" . $tax_section . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'headoftaxation_dropdown' => $headoftaxation_dropdown,
                'typeoftaxation_dropdown' => $typeoftaxation_dropdown,
                'headoftaxsection_dropdown' => $headoftaxsection_dropdown,
                'duplicate_error' => $duplicate_error
            ],
        ];

        return response()->json($output);
    }

    public function get_headoftaxationtitlebyid_fortaxsection(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $type_of_taxation_code = strtoupper($input['type_of_taxation_code']);
        $head_of_tax_section_code = strtoupper($input['head_of_tax_section_code']);
        $tax_section_code = strtoupper($input['tax_section_code']);
        $tax_section = strtoupper($input['tax_section']);
        $get_headtaxation_title = DB::select("select * from acc_head_of_taxation where head_of_taxation_code='" . $head_of_taxation_code . "'");
        if ($get_headtaxation_title) {
            $headtaxation_title = $get_headtaxation_title[0]->head_of_taxation;
        } else {
            $headtaxation_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_tax_section where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and type_of_taxation_code='" . $type_of_taxation_code . "' and head_of_tax_section_code='" . $head_of_tax_section_code . "' and tax_section_code='" . $tax_section_code . "' and tax_section='" . $tax_section . "'");
        $check_duplicate_1 = DB::select("select * from acc_tax_section where tax_section_code='" . $tax_section_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_tax_section where tax_section='" . $tax_section . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'headtaxation_title' => $headtaxation_title,
                'duplicate_error' => $duplicate_error
            ],
        ];

        return response()->json($output);
    }

    public function get_typeoftaxationtitlebyid_fortaxsection(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $type_of_taxation_code = strtoupper($input['type_of_taxation_code']);
        $head_of_tax_section_code = strtoupper($input['head_of_tax_section_code']);
        $tax_section_code = strtoupper($input['tax_section_code']);
        $tax_section = strtoupper($input['tax_section']);
        $get_typetaxation_title = DB::select("select * from acc_type_of_taxation where type_of_taxation_code='" . $type_of_taxation_code . "'");
        if ($get_typetaxation_title) {
            $typetaxation_title = $get_typetaxation_title[0]->type_of_taxation;
        } else {
            $typetaxation_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_tax_section where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and type_of_taxation_code='" . $type_of_taxation_code . "' and head_of_tax_section_code='" . $head_of_tax_section_code . "' and tax_section_code='" . $tax_section_code . "' and tax_section='" . $tax_section . "'");
        $check_duplicate_1 = DB::select("select * from acc_tax_section where tax_section_code='" . $tax_section_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_tax_section where tax_section='" . $tax_section . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'typetaxation_title' => $typetaxation_title,
                'duplicate_error' => $duplicate_error
            ],
        ];

        return response()->json($output);
    }

    public function get_headofsectiontitlebyid_fortaxsection(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $type_of_taxation_code = strtoupper($input['type_of_taxation_code']);
        $head_of_tax_section_code = strtoupper($input['head_of_tax_section_code']);
        $tax_section_code = strtoupper($input['tax_section_code']);
        $tax_section = strtoupper($input['tax_section']);
        $get_headsection_title = DB::select("select * from acc_head_of_tax_section where head_of_tax_section_code='" . $head_of_tax_section_code . "'");
        if ($get_headsection_title) {
            $headsection_title = $get_headsection_title[0]->head_of_tax_section;
        } else {
            $headsection_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_tax_section where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and type_of_taxation_code='" . $type_of_taxation_code . "' and head_of_tax_section_code='" . $head_of_tax_section_code . "' and tax_section_code='" . $tax_section_code . "' and tax_section='" . $tax_section . "'");
        $check_duplicate_1 = DB::select("select * from acc_tax_section where tax_section_code='" . $tax_section_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_tax_section where tax_section='" . $tax_section . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'headsection_title' => $headsection_title,
                'duplicate_error' => $duplicate_error
            ],
        ];

        return response()->json($output);
    }

    public function checkduplicate_fortaxsection(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $type_of_taxation_code = strtoupper($input['type_of_taxation_code']);
        $head_of_tax_section_code = strtoupper($input['head_of_tax_section_code']);
        $tax_section_code = strtoupper($input['tax_section_code']);
        $tax_section = strtoupper($input['tax_section']);
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_tax_section where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and type_of_taxation_code='" . $type_of_taxation_code . "' and head_of_tax_section_code='" . $head_of_tax_section_code . "' and tax_section_code='" . $tax_section_code . "' and tax_section='" . $tax_section . "'");
        $check_duplicate_1 = DB::select("select * from acc_tax_section where tax_section_code='" . $tax_section_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_tax_section where tax_section='" . $tax_section . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'duplicate_error' => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }


    ///////////////   TAX NATURE   \\\\\\\\\\\\\\\\\\\\

    public function taxnatureCreate()
    {
        $data_acc = DB::table('acc_tax_nature')
            ->select('acc_tax_nature.*', 'acc_companies.company_name as company_name', 'acc_head_of_taxation.head_of_taxation as head_of_taxation', 'acc_type_of_taxation.type_of_taxation as type_of_taxation')
            ->join('acc_companies', 'acc_tax_nature.assign_company', '=', 'acc_companies.company_code')
            ->join('acc_head_of_taxation', 'acc_tax_nature.head_of_taxation_code', '=', 'acc_head_of_taxation.head_of_taxation_code')
            ->join('acc_type_of_taxation', 'acc_tax_nature.type_of_taxation_code', '=', 'acc_type_of_taxation.type_of_taxation_code')
            ->where('acc_tax_nature.status', 'Active')
            ->orderby('acc_tax_nature.id', 'DESC')
            ->get();

        return view('accounts.finance.tax_management.create_tax_nature.create', compact('data_acc'));
    }

    public function taxnatureList()
    {
        $data_acc = DB::table('acc_tax_nature')
            ->select('acc_tax_nature.*', 'acc_companies.company_name as company_name', 'acc_head_of_taxation.head_of_taxation as head_of_taxation', 'acc_type_of_taxation.type_of_taxation as type_of_taxation')
            ->join('acc_companies', 'acc_tax_nature.assign_company', '=', 'acc_companies.company_code')
            ->join('acc_head_of_taxation', 'acc_tax_nature.head_of_taxation_code', '=', 'acc_head_of_taxation.head_of_taxation_code')
            ->join('acc_type_of_taxation', 'acc_tax_nature.type_of_taxation_code', '=', 'acc_type_of_taxation.type_of_taxation_code')
            ->where('acc_tax_nature.status', 'Active')
            ->orderby('acc_tax_nature.id', 'DESC')
            ->get();

        return view('accounts.finance.tax_management.create_tax_nature.index', compact('data_acc'));
    }

    public function taxnatureStore(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_taxation_code' => 'required',
                'type_of_taxation_code' => 'required',
                'tax_nature_code' => 'required',
                'tax_nature' => 'required'

            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_taxation_code.required' => 'This Field is Required',
                'type_of_taxation_code.required' => 'This Field is Required',
                'tax_nature_code.required' => 'This Field is Required',
                'tax_nature.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');
        $data = $request->all();

        $save_data = CreateTaxNature::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'head_of_taxation_code' => strtoupper($data['head_of_taxation_code']),
                'type_of_taxation_code' => strtoupper($data['type_of_taxation_code']),
                'tax_nature_code' => strtoupper($data['tax_nature_code']),
                'tax_nature' => strtoupper($data['tax_nature']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/acc/taxnature/create')->with('success', 'Record Added Successfully');
    }


    public function taxnatureEdit(Request $request)
    {
        $input = $request->all();
        $id = base64_decode($input['id']);
        $data = DB::table('acc_tax_nature')->select('*')->where('id', $id)->first();

        return view("accounts.finance.tax_management.create_tax_nature.edit")->with(['data' => $data]);
    }


    public function taxnatureUpdate(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_taxation_code' => 'required',
                'type_of_taxation_code' => 'required',
                // 'tax_nature_code' => 'required',
                'tax_nature' => 'required'

            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_taxation_code.required' => 'This Field is Required',
                'type_of_taxation_code.required' => 'This Field is Required',
                //  'tax_nature_code.required'=>'This Field is Required',
                'tax_nature.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = CreateTaxNature::find($id);
        $edit_data->assign_company = strtoupper($input['assign_company']);
        $edit_data->head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $edit_data->type_of_taxation_code = strtoupper($input['type_of_taxation_code']);
        //  $edit_data->tax_nature_code=strtoupper($input['tax_nature_code']);
        $edit_data->tax_nature = strtoupper($input['tax_nature']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/taxnature/list')->with('success', 'Record Updated Successfully');
    }

    public function get_companytitlebyid_fortaxnature(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $type_of_taxation_code = strtoupper($input['type_of_taxation_code']);
        $tax_nature_code = strtoupper($input['tax_nature_code']);
        $tax_nature = strtoupper($input['tax_nature']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }
        $headoftaxation_list = DB::table('acc_head_of_taxation')->where('assign_company', $company_code)->get();

        $headoftaxation_dropdown = '';
        $headoftaxation_dropdown .= '<option value="">Select Head Of Taxation</option>';
        foreach ($headoftaxation_list as $row) {
            $headoftaxation_dropdown .= '<option value="' . $row->head_of_taxation_code . '">' . $row->head_of_taxation_code . ' - (' . $row->head_of_taxation . ')</option>';
        }

        $typeoftaxation_list = DB::table('acc_type_of_taxation')->where('assign_company', $company_code)->get();

        $typeoftaxation_dropdown = '';
        $typeoftaxation_dropdown .= '<option value="">Select Type Of Taxation</option>';
        foreach ($typeoftaxation_list as $row) {
            $typeoftaxation_dropdown .= '<option value="' . $row->type_of_taxation_code . '">' . $row->type_of_taxation_code . ' - (' . $row->type_of_taxation . ')</option>';
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_tax_nature where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and type_of_taxation_code='" . $type_of_taxation_code . "' and tax_nature_code='" . $tax_nature_code . "' and tax_nature='" . $tax_nature . "'");
        $check_duplicate_1 = DB::select("select * from acc_tax_nature where tax_nature_code='" . $tax_nature_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_tax_nature where tax_nature='" . $tax_nature . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'headoftaxation_dropdown' => $headoftaxation_dropdown,
                'typeoftaxation_dropdown' => $typeoftaxation_dropdown,
                'duplicate_error' => $duplicate_error
            ],
        ];

        return response()->json($output);
    }

    public function get_headoftaxationtitlebyid_fortaxnature(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $type_of_taxation_code = strtoupper($input['type_of_taxation_code']);
        $tax_nature_code = strtoupper($input['tax_nature_code']);
        $tax_nature = strtoupper($input['tax_nature']);
        $get_headtaxation_title = DB::select("select * from acc_head_of_taxation where head_of_taxation_code='" . $head_of_taxation_code . "'");
        if ($get_headtaxation_title) {
            $headtaxation_title = $get_headtaxation_title[0]->head_of_taxation;
        } else {
            $headtaxation_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_tax_nature where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and type_of_taxation_code='" . $type_of_taxation_code . "' and tax_nature_code='" . $tax_nature_code . "' and tax_nature='" . $tax_nature . "'");
        $check_duplicate_1 = DB::select("select * from acc_tax_nature where tax_nature_code='" . $tax_nature_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_tax_nature where tax_nature='" . $tax_nature . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'headtaxation_title' => $headtaxation_title,
                'duplicate_error' => $duplicate_error
            ],
        ];

        return response()->json($output);
    }

    public function get_typeoftaxationtitlebyid_fortaxnature(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $type_of_taxation_code = strtoupper($input['type_of_taxation_code']);
        $tax_nature_code = strtoupper($input['tax_nature_code']);
        $tax_nature = strtoupper($input['tax_nature']);
        $get_typetaxation_title = DB::select("select * from acc_type_of_taxation where type_of_taxation_code='" . $type_of_taxation_code . "'");
        if ($get_typetaxation_title) {
            $typetaxation_title = $get_typetaxation_title[0]->type_of_taxation;
        } else {
            $typetaxation_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_tax_nature where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and type_of_taxation_code='" . $type_of_taxation_code . "' and tax_nature_code='" . $tax_nature_code . "' and tax_nature='" . $tax_nature . "'");
        $check_duplicate_1 = DB::select("select * from acc_tax_nature where tax_nature_code='" . $tax_nature_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_tax_nature where tax_nature='" . $tax_nature . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'typetaxation_title' => $typetaxation_title,
                'duplicate_error' => $duplicate_error
            ],
        ];

        return response()->json($output);
    }

    public function checkduplicate_fortaxnature(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $type_of_taxation_code = strtoupper($input['type_of_taxation_code']);
        $tax_nature_code = strtoupper($input['tax_nature_code']);
        $tax_nature = strtoupper($input['tax_nature']);
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_tax_nature where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and type_of_taxation_code='" . $type_of_taxation_code . "' and tax_nature_code='" . $tax_nature_code . "' and tax_nature='" . $tax_nature . "'");
        $check_duplicate_1 = DB::select("select * from acc_tax_nature where tax_nature_code='" . $tax_nature_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_tax_nature where tax_nature='" . $tax_nature . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'duplicate_error' => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    ///////////////   TAX PAYER STATUS   \\\\\\\\\\\\\\\\\\\\

    public function taxpayerstatusCreate()
    {

        $data_acc = DB::table('acc_tax_payer_status')
            ->select('acc_tax_payer_status.*', 'acc_companies.company_name as company_name', 'acc_head_of_taxation.head_of_taxation as head_of_taxation')
            ->join('acc_companies', 'acc_tax_payer_status.assign_company', '=', 'acc_companies.company_code')
            ->join('acc_head_of_taxation', 'acc_tax_payer_status.head_of_taxation_code', '=', 'acc_head_of_taxation.head_of_taxation_code')
            ->where('acc_tax_payer_status.status', 'Active')
            ->orderby('acc_tax_payer_status.id', 'DESC')
            ->get();

        return view('accounts.finance.tax_management.create_tax_payer_status.create', compact('data_acc'));
    }

    public function taxpayerstatusList()
    {

        $data_acc = DB::table('acc_tax_payer_status')
            ->select('acc_tax_payer_status.*', 'acc_companies.company_name as company_name', 'acc_head_of_taxation.head_of_taxation as head_of_taxation')
            ->join('acc_companies', 'acc_tax_payer_status.assign_company', '=', 'acc_companies.company_code')
            ->join('acc_head_of_taxation', 'acc_tax_payer_status.head_of_taxation_code', '=', 'acc_head_of_taxation.head_of_taxation_code')
            ->where('acc_tax_payer_status.status', 'Active')
            ->orderby('acc_tax_payer_status.id', 'DESC')
            ->get();

        return view('accounts.finance.tax_management.create_tax_payer_status.index', compact('data_acc'));
    }





    public function taxpayerstatusStore(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_taxation_code' => 'required',
                'tax_payer_status_code' => 'required',
                'tax_payer_status' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_taxation_code.required' => 'This Field is Required',
                'tax_payer_status_code.required' => 'This Field is Required',
                'tax_payer_status.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');
        $data = $request->all();

        $save_data = CreateTaxPayerStatus::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'head_of_taxation_code' => strtoupper($data['head_of_taxation_code']),
                'tax_payer_status_code' => strtoupper($data['tax_payer_status_code']),
                'tax_payer_status' => strtoupper($data['tax_payer_status']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/acc/taxpayerstatus/create')->with('success', 'Record Added Successfully');
    }


    public function taxpayerstatusEdit(Request $request)
    {
        $input = $request->all();
        $id = base64_decode($input['id']);
        $data = DB::table('acc_tax_payer_status')->select('*')->where('id', $id)->first();

        return view("accounts.finance.tax_management.create_tax_payer_status.edit")->with(['data' => $data]);
    }


    public function taxpayerstatusUpdate(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_taxation_code' => 'required',
                //    'tax_payer_status_code' => 'required'
                'tax_payer_status' => 'required'

            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_taxation_code.required' => 'This Field is Required',
                'tax_payer_status.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = CreateTaxPayerStatus::find($id);
        $edit_data->assign_company = strtoupper($input['assign_company']);
        $edit_data->head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        //    $edit_data->tax_payer_status_code=strtoupper($input['tax_payer_status_code']);
        $edit_data->tax_payer_status = strtoupper($input['tax_payer_status']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/taxpayerstatus/list')->with('success', 'Record Updated Successfully');
    }

    public function get_companytitlebyid_fortaxpayerstatus(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $tax_payer_status = strtoupper($input['tax_payer_status']);
        $tax_payer_status_code = strtoupper($input['tax_payer_status_code']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }
        $headoftaxation_list = DB::table('acc_head_of_taxation')->where('assign_company', $company_code)->get();

        $headoftaxation_dropdown = '';
        $headoftaxation_dropdown .= '<option value="">Select Head Of Taxation</option>';
        foreach ($headoftaxation_list as $row) {
            $headoftaxation_dropdown .= '<option value="' . $row->head_of_taxation_code . '">' . $row->head_of_taxation_code . ' - (' . $row->head_of_taxation . ')</option>';
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_tax_payer_status where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and tax_payer_status='" . $tax_payer_status . "' and tax_payer_status_code='" . $tax_payer_status_code . "'");
        $check_duplicate_1 = DB::select("select * from acc_tax_payer_status where tax_payer_status_code='" . $tax_payer_status_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_tax_payer_status where tax_payer_status='" . $tax_payer_status . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'headoftaxation_dropdown' => $headoftaxation_dropdown,
                'duplicate_error' => $duplicate_error
            ],
        ];

        return response()->json($output);
    }

    public function get_headoftaxationtitlebyid_fortaxpayerstatus(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $tax_payer_status = strtoupper($input['tax_payer_status']);
        $tax_payer_status_code = strtoupper($input['tax_payer_status_code']);
        $get_headtaxation_title = DB::select("select * from acc_head_of_taxation where head_of_taxation_code='" . $head_of_taxation_code . "'");
        if ($get_headtaxation_title) {
            $headtaxation_title = $get_headtaxation_title[0]->head_of_taxation;
        } else {
            $headtaxation_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_tax_payer_status where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and tax_payer_status='" . $tax_payer_status . "' and tax_payer_status_code='" . $tax_payer_status_code . "'");
        $check_duplicate_1 = DB::select("select * from acc_tax_payer_status where tax_payer_status_code='" . $tax_payer_status_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_tax_payer_status where tax_payer_status='" . $tax_payer_status . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'headtaxation_title' => $headtaxation_title,
                'duplicate_error' => $duplicate_error
            ],
        ];

        return response()->json($output);
    }

    public function checkduplicate_fortaxpayerstatus(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $tax_payer_status = strtoupper($input['tax_payer_status']);
        $tax_payer_status_code = strtoupper($input['tax_payer_status_code']);
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_tax_payer_status where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and tax_payer_status='" . $tax_payer_status . "' and tax_payer_status_code='" . $tax_payer_status_code . "'");
        $check_duplicate_1 = DB::select("select * from acc_tax_payer_status where tax_payer_status_code='" . $tax_payer_status_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_tax_payer_status where tax_payer_status='" . $tax_payer_status . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'duplicate_error' => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    //WITHHOLDING TAX RATE

    ///withholding tax controller code


    public function withholdingtaxrateCreate()
    {

        $wtr_no = DB::table('acc_withholding_tax_rate')->max('id');
        if ($wtr_no == null) {
            $wtr_no = 1;
        } else {
            $wtr_no = $wtr_no + 1;
        }

        $wtr = DB::table('acc_withholding_tax_rate as wtr')
            ->join('acc_companies as acc_comp', 'wtr.company_code', '=', 'acc_comp.company_code')
            ->join('acc_head_of_taxation as acc_hot', 'wtr.head_of_taxation_code', '=', 'acc_hot.head_of_taxation_code')
            ->join('acc_type_of_taxation as acc_tot', 'wtr.type_of_taxation_code', '=', 'acc_tot.type_of_taxation_code')
            ->where('type', 'WTR')
            ->select(
                'wtr.*',
                'acc_comp.company_name as company_name',
                'acc_hot.head_of_taxation as head_of_taxation_name',
                'acc_tot.type_of_taxation as type_of_taxation_name',
            )->get();

        $r_comp_code = '';

        $companyList = DB::table('acc_companies')->get();

        $latestBudgetYear = DB::table('acc_financial_year')
            ->where('status', 'Active')
            ->orderByDesc('id')
            ->skip(1)
            ->first();

        $headOfTaxation = DB::table('acc_head_of_taxation')
            ->select('head_of_taxation_code', 'head_of_taxation', 'assign_company')
            ->where('status', 'Active')
            ->get();

        $typeOfTaxation = DB::table('acc_type_of_taxation')
            ->select('head_of_taxation_code', 'type_of_taxation_code', 'type_of_taxation', 'assign_company')
            ->where('status', 'Active')
            ->get();

        $sub_gl_accounts = DB::table('acc_sub_gl_accounts')
            ->select('company', 'sub_gl_acc_code', 'sub_gl_acc')
            ->where('status', 'Active')
            ->whereIn('gl_acc', [25013, 25019])
            ->get();

        // dd($sub_gl_accounts);

        $vendor_type = DB::table('acc_vendor_type')
            ->select('assign_company', 'vendor_type_code', 'vendor_type',)
            ->where('status', 'Active')
            ->get();

        $taxPayerStatus = DB::table('acc_tax_payer_status')
            ->select('assign_company', 'tax_payer_status_code', 'tax_payer_status')
            ->where('status', 'Active')
            ->get();

        $taxNature = DB::table('acc_tax_nature')
            ->select('assign_company', 'head_of_taxation_code', 'tax_nature_code', 'tax_nature')
            ->where('status', 'Active')
            ->get();

        $headOfTaxSection = DB::table('acc_head_of_tax_section')
            ->select('assign_company', 'head_of_taxation_code', 'head_of_tax_section_code', 'head_of_tax_section')
            ->where('status', 'Active')
            ->get();
        // dd($headOfTaxSection);

        $taxSection = DB::table('acc_tax_section')
            ->select('assign_company', 'head_of_taxation_code', 'tax_section_code', 'tax_section', 'head_of_tax_section_code')
            ->where('status', 'Active')
            ->get();

        return view("accounts.finance.tax_management.create_withholding_tax_rate.create", compact('wtr_no', 'wtr', 'taxSection', 'taxNature', 'taxPayerStatus', 'vendor_type', 'sub_gl_accounts', 'companyList', 'r_comp_code', 'latestBudgetYear', 'typeOfTaxation', 'headOfTaxation', 'headOfTaxSection'));
    }

    public function withholdingtaxrateInner(Request $request, $id)
    {
        $wtr = DB::table('acc_withholding_tr_detail')
            ->where('acc_wtr_id', $id)
            ->orderBy('id', 'DESC')
            ->get();

        $wtr = $wtr->map(function ($detail) {
            $sub_gl_acc_name = DB::table('acc_sub_gl_accounts')
                ->where('sub_gl_acc_code', $detail->sub_gl_acc_code)
                ->value('sub_gl_acc');

            $vendor_type_name = DB::table('acc_vendor_type')
                ->where('vendor_type_code', $detail->vendor_type_code)
                ->value('vendor_type');

            $tax_payer_status_name = DB::table('acc_tax_payer_status')
                ->where('tax_payer_status_code', $detail->tax_payer_status_code)
                ->value('tax_payer_status');

            $tax_nature_name = DB::table('acc_tax_nature')
                ->where('tax_nature_code', $detail->tax_nature_code)
                ->value('tax_nature');

            $tax_section_name = DB::table('acc_tax_section')
                ->where('tax_section_code', $detail->tax_section_code)
                ->value('tax_section');

            $head_of_tax_section_name = DB::table('acc_head_of_tax_section')
                ->where('head_of_tax_section_code', $detail->head_of_tax_section)
                ->value('head_of_tax_section');

            $detail->sub_gl_acc_name = $sub_gl_acc_name;
            $detail->vendor_type_name = $vendor_type_name;
            $detail->tax_payer_status_name = $tax_payer_status_name;
            $detail->tax_nature_name = $tax_nature_name;
            $detail->tax_section_name = $tax_section_name;
            $detail->head_of_tax_section_name = $head_of_tax_section_name;

            return $detail;
        });

        // dd($wtr);

        return view("accounts.finance.tax_management.create_withholding_tax_rate.inner")->with(['wtr' => $wtr]);
    }

    public function withholdingtaxratePdf($id)
    {

        $wtr = DB::table('acc_withholding_tax_rate as wtr')
            ->join('acc_companies as ac', 'ac.company_code', '=', 'wtr.company_code')
            ->join('acc_head_of_taxation as acc_hot', 'wtr.head_of_taxation_code', '=', 'acc_hot.head_of_taxation_code')
            ->join('acc_type_of_taxation as acc_tot', 'wtr.type_of_taxation_code', '=', 'acc_tot.type_of_taxation_code')
            ->select(
                'wtr.*',
                'ac.company_name',
                'acc_hot.head_of_taxation as head_of_taxation_name',
                'acc_tot.type_of_taxation as type_of_taxation_name',
            )
            ->where('wtr.id', $id)
            ->get();

        foreach ($wtr as $key => $item) {
            $items = DB::table('acc_withholding_tr_detail as wtrd')
                ->join('acc_sub_gl_accounts as acc_subglacc', 'wtrd.sub_gl_acc_code', '=', 'acc_subglacc.sub_gl_acc_code')
                ->join('acc_tax_section as acc_ts', 'wtrd.tax_section_code', '=', 'acc_ts.tax_section_code')
                ->join('acc_tax_nature as acc_tn', 'wtrd.tax_nature_code', '=', 'acc_tn.tax_nature_code')
                ->join('acc_tax_payer_status as acc_tps', 'wtrd.tax_payer_status_code', '=', 'acc_tps.tax_payer_status_code')
                ->join('acc_vendor_type as acc_vt', 'wtrd.vendor_type_code', '=', 'acc_vt.vendor_type_code')
                ->where('wtrd.acc_wtr_id', $item->id)->get();

            // Convert the $items collection to an array and assign it to a new property
            $wtr[$key]->items = $items->toArray();
        }

        $wtr[0]->emp_name = Auth::user()->emp_name;
        $wtr[0]->emp_id = Auth::user()->emp_id;

        $data = [
            'wtr' => $wtr[0]
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.tax_management.create_withholding_tax_rate.withholding_tax_rate_pdf', $data)->setPaper('a4', 'landscape');

        return $pdf->download('withholding_tax_rate.pdf');
    }


    public function changeWTRStatus(Request $request)
    {
        try {

            DB::beginTransaction();

            $selectedValue = $request->input('selectedValue');
            $TaxId = $request->input('TaxId');

            $userprofile = $request->session()->get('userinfo');
            $empId = $userprofile->emp_id;

            $statusUpdateDetail = DB::table('acc_withholding_tr_detail')
                ->where('id', $TaxId)
                ->update([
                    'status' => $selectedValue,
                    'updated_by' => $empId,
                    'updated_at' => Carbon::now()
                ]);

            $oldWtrId = DB::table('acc_withholding_tr_detail')->where('id', $TaxId)->value('old_wtr_id');

            $statusUpdateRate = DB::table('withholding_tax_rate')
                ->where('withholding_tax_id', $oldWtrId)
                ->update([
                    'status' => $selectedValue,
                    'updated_by' => $empId,
                    'updated_at' => Carbon::now()
                ]);

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Status Changed Successfully',
                'data' => $statusUpdateDetail
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }




    public function submitwithholdingtaxrate(Request $request)
    {
        $rules = [];
        $customMessages = [];

        $validator = Validator::make($request->all(), $rules, $customMessages);

        if ($validator->fails()) {
            $errors = $validator->errors();
            $rowErrors = [];

            foreach ($errors->keys() as $key) {
                $row = explode('.', $key);
                $rowIndex = count($row) > 1 ? $row[1] + 1 : null;
                $rowErrors[$key] = str_replace(':row', $rowIndex, $errors->first($key));
            }

            return redirect()->back()->withErrors($rowErrors)->withInput();
        }

        $userprofile = $request->session()->get('userinfo');
        $currentDateTime = now()->format('d-M-y h.i.s.u A');

        $formData = [
            'posting_date' => $request->input('posting_date') ? Carbon::parse($request->input('posting_date'))->format('Y-m-d') : null,
            'company_code' => $request->input('company_code') ?: null,
            'head_of_taxation_code' => $request->input('head_of_taxation_code') ?: null,
            'type_of_taxation_code' => $request->input('type_of_taxation_code') ?: null,
            'type' => 'WTR',
            'created_at' => $currentDateTime,
            'updated_at' => $currentDateTime,
            'created_by' => $userprofile->emp_id,
            'updated_by' => $userprofile->emp_id,
        ];

        $taxId_old = DB::table('withholding_tax_rate')->max('WITHHOLDING_TAX_ID') + 1;
        $taxId_new = DB::table('ACC_WITHHOLDING_TR_DETAIL')->max('TAX_ID');
        $taxId = $taxId_new !== null ? $taxId_new + 1 : 1;

        try {
            DB::beginTransaction();

            if ($request->has('tax') && is_array($request->tax)) {

                $insertedId = DB::table('acc_withholding_tax_rate')->insertGetId($formData);
                // Checking if 'tax_year' is not empty
                $filteredTax = array_filter($request->tax, function ($row) {
                    return !empty($row['tax_year']) && count(array_filter($row)) > 1;
                });

                foreach ($filteredTax as $index => $row) {

                    $row['withholding_tax_id'] = $taxId_old++;

                    $oldGlId1 = DB::table('acc_sub_gl_accounts')
                        ->where('sub_gl_acc_code', $row['sub_gl_acc_code'])
                        ->value('old_gl_id1');

                    $taxNature = DB::table('acc_tax_nature')
                        ->where('tax_nature_code', $row['tax_nature_code'])
                        ->value('tax_nature');

                    if ($oldGlId1 !== null) {
                        $tableData = [
                            'acc_wtr_id' => $insertedId,
                            'withholding_tax_id' => $row['withholding_tax_id'],
                            'detail_account_id' => $oldGlId1,
                            'tax_year' => $row['tax_year'],
                            'tax_payment_category' => $row['tax_item'],
                            'vendor_type_code' => $row['vendor_type_code'],
                            'atl_status_code' => $row['tax_payer_status_code'],
                            'tax_payment_nature' => $taxNature,
                            'tax_section' => $row['tax_section_code'],
                            'tax_code' => $row['tax_code'],
                            'tax_rate' => $row['tax_rate'],
                            'status' => 'Active'
                        ];
                    } else {

                        throw new \Exception('old_gl_id1 not found for sub_gl_acc_code: ' . $row['sub_gl_acc_code']);
                    }

                    $insertedTableData = DB::table('withholding_tax_rate')->insert($tableData);

                    if (!$insertedTableData) {
                        throw new \Exception('Failed to insert data into withholding_tax_rate ' . ($index + 1));
                    }

                    $row['tax_id'] = $taxId++;
                    $tableData2 = [
                        'acc_wtr_id' => $insertedId,
                        'old_wtr_id' => $row['withholding_tax_id'],
                        'sub_gl_acc_code' => $row['sub_gl_acc_code'],
                        'tax_year' => $row['tax_year'],
                        'tax_item' => $row['tax_item'],
                        'vendor_type_code' => $row['vendor_type_code'],
                        'tax_payer_status_code' => $row['tax_payer_status_code'],
                        'tax_nature_code' => $row['tax_nature_code'],
                        'head_of_tax_section' => $row['head_of_tax_section'],
                        'tax_section_code' => $row['tax_section_code'],
                        'tax_code' => $row['tax_code'],
                        'tax_rate' => $row['tax_rate'],
                        'status' => 'Active',
                        'tax_id' => $row['tax_id'],
                        'created_at' => $currentDateTime,
                        'updated_at' => $currentDateTime
                    ];
                    // dd($tableData2);

                    $insertedTableData_2 = DB::table('ACC_WITHHOLDING_TR_DETAIL')->insert($tableData2);
                    if (!$insertedTableData_2) {
                        throw new \Exception('Failed to insert data into ACC_WITHHOLDING_TR_DETAIL' . ($index + 1));
                    }
                }
            }

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Withholding Tax Rate Created'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $error = [
                'message' => 'Unexpected Exception'
            ];

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    //     public function get_headoftaxation_dropdown(Request $request)
    //     {
    //         $input = $request->all();

    //         $headOfTaxation = DB::table('acc_head_of_taxation')
    //         ->select('head_of_taxation_code', 'head_of_taxation')
    //         ->where([
    //             ['assign_company', '=', $input['company_code']],
    //             ['status', '=', 'Active'],
    //         ])
    //         ->get();

    //         $dropdownOptions = '<option value="">Select Head Of Taxation</option>';
    //         foreach ($headOfTaxation as $row) {
    //             $dropdownOptions .= '<option value="' . $row->head_of_taxation_code . '">' . $row->head_of_taxation . ' - (' . $row->head_of_taxation_code . ')</option>';
    //         }

    //         return response()->json([
    //             'head_of_taxation' => $dropdownOptions
    //         ]);
    //     }

    //     public function get_typeoftaxation_dropdown(Request $request)
    //     {
    //         $input = $request->all();

    //         $typeOfTaxation = DB::table('acc_type_of_taxation')
    //             ->select('type_of_taxation_code', 'type_of_taxation')
    //             ->where([
    //                 ['assign_company', '=', $input['company_code']],
    //                 ['head_of_taxation_code', '=', $input['head_of_taxation']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->get();

    //         $dropdownOptions = '<option value="">Select Type Of Taxation</option>';
    //         foreach ($typeOfTaxation as $row) {
    //             $dropdownOptions .= '<option value="' . $row->type_of_taxation_code . '">' . $row->type_of_taxation . ' - (' . $row->type_of_taxation_code . ')</option>';
    //         }

    //         return response()->json([
    //             'type_of_taxation' => $dropdownOptions
    //         ]);
    //     }

    //     public function get_subglaccfortax_dropdown(Request $request)
    //     {
    //         $input = $request->all();

    //         $subGlacc = DB::table('acc_sub_gl_accounts')
    //             ->select('sub_gl_acc_code', 'sub_gl_acc','old_gl_id1')
    //             ->where([
    //                 ['company', '=', $input['company_code']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->where(function ($query) {
    //                 $query->where('gl_acc', 25013);
    //             })
    //             ->get();

    //         $dropdownOptions = '<option value="">Select Sub GL Accounts</option>';
    //         foreach ($subGlacc as $row) {
    //             $dropdownOptions .= '<option value="' . $row->old_gl_id1 . '">' . $row->sub_gl_acc . ' - (' . $row->sub_gl_acc_code . ')</option>';
    //         }

    //         return response()->json([
    //             'sub_gl_acc' => $dropdownOptions
    //         ]);
    //     }

    //     public function get_vendortype_dropdown(Request $request)
    //     {
    //         $input = $request->all();

    //         $vendorType = DB::table('acc_vendor_type')
    //             ->select('vendor_type_code', 'vendor_type')
    //             ->where([
    //                 ['assign_company', '=', $input['company_code']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->get();

    //         $dropdownOptions = '<option value="">Select Vendor Type</option>';
    //         foreach ($vendorType as $row) {
    //             $dropdownOptions .= '<option value="' . $row->vendor_type_code . '">' . $row->vendor_type . ' - (' . $row->vendor_type_code . ')</option>';
    //         }

    //         return response()->json([
    //             'vendor_type' => $dropdownOptions
    //         ]);
    //     }

    //     public function get_taxpayerstatus_dropdown(Request $request)
    //     {
    //         $input = $request->all();

    //         $taxPayerStatus = DB::table('acc_tax_payer_status')
    //             ->select('tax_payer_status_code', 'tax_payer_status')
    //             ->where([
    //                 ['assign_company', '=', $input['company_code']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->get();

    //         $dropdownOptions = '<option value="">Select Tax Payer Status</option>';
    //         foreach ($taxPayerStatus as $row) {
    //             $dropdownOptions .= '<option value="' . $row->tax_payer_status_code . '">' . $row->tax_payer_status . ' - (' . $row->tax_payer_status_code . ')</option>';
    //         }

    //         return response()->json([
    //             'tax_payer_status' => $dropdownOptions
    //         ]);
    //     }

    //     public function get_taxnature_dropdown(Request $request)
    //     {
    //         $input = $request->all();

    //         $TaxNature = DB::table('acc_tax_nature')
    //             ->select('tax_nature_code', 'tax_nature')
    //             ->where([
    //                 ['assign_company', '=', $input['company_code']],
    //                 ['head_of_taxation_code', '=', $input['head_of_taxation']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->get();

    //         $dropdownOptions = '<option value="">Select Tax Nature</option>';
    //         foreach ($TaxNature as $row) {
    //             $dropdownOptions .= '<option value="' . $row->tax_nature . '">' . $row->tax_nature . ' - (' . $row->tax_nature_code . ')</option>';
    //         }

    //         return response()->json([
    //             'tax_nature' => $dropdownOptions
    //         ]);
    //     }

    //     public function get_taxsection_dropdown(Request $request)
    //     {
    //         $input = $request->all();

    //         $TaxSection = DB::table('acc_tax_section')
    //             ->select('tax_section_code', 'tax_section')
    //             ->where([
    //                 ['assign_company', '=', $input['company_code']],
    //                 ['head_of_taxation_code', '=', $input['head_of_taxation']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->get();

    //         $dropdownOptions = '<option value="">Select Tax Section</option>';
    //         foreach ($TaxSection as $row) {
    //             $dropdownOptions .= '<option value="' . $row->tax_section_code . '">' . $row->tax_section . ' - (' . $row->tax_section_code . ')</option>';
    //         }

    //         return response()->json([
    //             'tax_section' => $dropdownOptions
    //         ]);
    //     }


    //     public function withholdingtaxrate_appendrow(Request $request)
    //     {
    //         $add = '';
    //         $randnumber = rand() . time();
    //         $input = $request->all();

    //         $subglacc_dropdown = '<option value="">Select Sub GL Accounts</option>';
    //         $vendortype_dropdown = '<option value="">Select Vendor Type</option>';
    //         $atl_dropdown = '<option value="">Select Tax Payer Status</option>';
    //         $tn_dropdown = '<option value="">Select Tax Nature</option>';
    //         $ts_dropdown = '<option value="">Select Tax Section</option>';

    //         if (isset($input['company_code'])) {

    //             $subGlacc = DB::table('acc_sub_gl_accounts')
    //             ->select('sub_gl_acc_code', 'sub_gl_acc','old_gl_id1')
    //             ->where([
    //                 ['company', '=', $input['company_code']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->where(function ($query) {
    //                 $query->where('gl_acc', 25013);
    //             })
    //             ->get();


    //             foreach ($subGlacc as $row) {
    //                 $subglacc_dropdown .= '<option value="' . $row->old_gl_id1 . '">' . $row->sub_gl_acc . ' - (' . $row->sub_gl_acc_code . ')</option>';
    //             }


    //             $vendorType = DB::table('acc_vendor_type')
    //             ->select('vendor_type_code', 'vendor_type')
    //             ->where([
    //                 ['assign_company', '=', $input['company_code']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->get();

    //             foreach ($vendorType as $row) {
    //                 $vendortype_dropdown .= '<option value="' . $row->vendor_type_code . '">' . $row->vendor_type . ' - (' . $row->vendor_type_code . ')</option>';
    //             }

    //             $taxPayerStatus = DB::table('acc_tax_payer_status')
    //             ->select('tax_payer_status_code', 'tax_payer_status')
    //             ->where([
    //                 ['assign_company', '=', $input['company_code']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->get();

    //             foreach ($taxPayerStatus as $row) {
    //                 $atl_dropdown .= '<option value="' . $row->tax_payer_status_code . '">' . $row->tax_payer_status . ' - (' . $row->tax_payer_status_code . ')</option>';
    //             }

    //         }

    //         if (isset($input['company_code']) && ($input['head_of_taxation'])) {
    //             $TaxNature = DB::table('acc_tax_nature')
    //             ->select('tax_nature_code', 'tax_nature')
    //             ->where([
    //                 ['assign_company', '=', $input['company_code']],
    //                 ['head_of_taxation_code', '=', $input['head_of_taxation']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->get();

    //             foreach ($TaxNature as $row) {
    //                 $tn_dropdown .= '<option value="' . $row->tax_nature . '">' . $row->tax_nature . ' - (' . $row->tax_nature_code . ')</option>';
    //             }

    //             $TaxSection = DB::table('acc_tax_section')
    //             ->select('tax_section_code', 'tax_section')
    //             ->where([
    //                 ['assign_company', '=', $input['company_code']],
    //                 ['head_of_taxation_code', '=', $input['head_of_taxation']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->get();

    //             foreach ($TaxSection as $row) {
    //                 $ts_dropdown .= '<option value="' . $row->tax_section_code . '">' . $row->tax_section . ' - (' . $row->tax_section_code . ')</option>';
    //             }
    //         }

    //         // $latestTaxId = DB::table('acc_withholding_tax_rate_detail')->max('tax_id') + 1;

    //         $latestBudgetYear = DB::table('acc_financial_year')->where('status', 'Active')
    //         ->orderByDesc('id', 'desc')
    //         ->first();


    //         $add .= '<tr>';
    //         $add .= '<td style="text-align:center;padding: 18px;">';
    //         $add .= '<input type="checkbox" class="deleteRowbyCheckbox">';
    //         $add .= '</td>';
    //         // $add .= '<td align="center">';
    //         // $add .= '<input type="number" name="tax[' . $randnumber . '][tax_id]" style="min-width: 124px" placeholder="Tax ID" class="form-control" >';
    //         // $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<select class="form-select custom-select select2 sub_gl_listing" id="sub_gl_code' . $randnumber . '" style="text-align:center;" name="tax[' . $randnumber . '][sub_gl_acc_code]">';
    //         $add .= $subglacc_dropdown;
    //         $add .= '</select>';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<input type="text" placeholder="Tax Year" class="expened-text" name="tax[' . $randnumber . '][tax_year]" value="' . $latestBudgetYear->financial_year_code . '" readonly>';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<input type="text" name="tax[' . $randnumber . '][tax_item]" placeholder="Tax Item" class="expened-text">';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<select class="form-select custom-select select2 vt_listing" id="vt_code' . $randnumber . '" style="text-align:center;" name="tax[' . $randnumber . '][vendor_type_code]">';
    //         $add .= $vendortype_dropdown;
    //         $add .= '</select>';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<select class="form-select custom-select select2 atl_listing" id="atl_code' . $randnumber . '" style="text-align:center;" name="tax[' . $randnumber . '][tax_payer_status_code]">';
    //         $add .= $atl_dropdown;
    //         $add .= '</select>';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<select class="form-select custom-select select2 tax_nature_listing" id="tn_code' . $randnumber . '" style="text-align:center;" name="tax[' . $randnumber . '][tax_nature]">';
    //         $add .= $tn_dropdown;
    //         $add .= '</select>';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<select class="form-select custom-select select2 tax_section_listing" id="ts_code' . $randnumber . '" style="text-align:center;" name="tax[' . $randnumber . '][tax_section_code]">';
    //         $add .= $ts_dropdown;
    //         $add .= '</select>';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<input type="text" name="tax[' . $randnumber . '][tax_code]" placeholder="Tax Code" class="expened-text">';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<input type="text" name="tax[' . $randnumber . '][tax_rate]" placeholder="Tax Rate" class="expened-text">';
    //         $add .= '</td>';
    //         $add .= '</tr>';
    // // dd($add);
    //         return response()->json([
    //             'append_row' => $add,
    //             'randnumber' => $randnumber,
    //             // 'latestTaxId' => $latestTaxId,
    //             'random_number' => rand() // Generating a random number
    //         ]);
    //     }




    //     public function get_headoftaxation_dropdown(Request $request)
    //     {
    //         $input = $request->all();


    //         $headOfTaxation = DB::table('acc_head_of_taxation')
    //         ->select('head_of_taxation_code', 'head_of_taxation')
    //         ->where([
    //             ['assign_company', '=', $input['company_code']],
    //             ['status', '=', 'Active'],
    //         ])
    //         ->get();


    //         $dropdownOptions = '<option value="">Select Head Of Taxation</option>';
    //         foreach ($headOfTaxation as $row) {
    //             $dropdownOptions .= '<option value="' . $row->head_of_taxation_code . '">' . $row->head_of_taxation . ' - (' . $row->head_of_taxation_code . ')</option>';
    //         }

    //         return response()->json([
    //             'head_of_taxation' => $dropdownOptions
    //         ]);
    //     }

    //     public function get_typeoftaxation_dropdown(Request $request)
    //     {
    //         $input = $request->all();

    //         $typeOfTaxation = DB::table('acc_type_of_taxation')
    //             ->select('type_of_taxation_code', 'type_of_taxation')
    //             ->where([
    //                 ['assign_company', '=', $input['company_code']],
    //                 ['head_of_taxation_code', '=', $input['head_of_taxation']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->get();

    //         $dropdownOptions = '<option value="">Select Type Of Taxation</option>';
    //         foreach ($typeOfTaxation as $row) {
    //             $dropdownOptions .= '<option value="' . $row->type_of_taxation_code . '">' . $row->type_of_taxation . ' - (' . $row->type_of_taxation_code . ')</option>';
    //         }

    //         return response()->json([
    //             'type_of_taxation' => $dropdownOptions
    //         ]);
    //     }

    //     public function get_subglaccfortax_dropdown(Request $request)
    //     {
    //         $input = $request->all();

    //         $subGlacc = DB::table('acc_sub_gl_accounts')
    //             ->select('sub_gl_acc_code', 'sub_gl_acc','old_gl_id1')
    //             ->where([
    //                 ['company', '=', $input['company_code']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->where(function ($query) {
    //                 $query->where('gl_acc', 25013);
    //             })
    //             ->get();

    //         $dropdownOptions = '<option value="">Select Sub GL Accounts</option>';
    //         foreach ($subGlacc as $row) {
    //             $dropdownOptions .= '<option value="' . $row->old_gl_id1 . '">' . $row->sub_gl_acc . ' - (' . $row->sub_gl_acc_code . ')</option>';
    //         }

    //         return response()->json([
    //             'sub_gl_acc' => $dropdownOptions
    //         ]);
    //     }

    //     public function get_vendortype_dropdown(Request $request)
    //     {
    //         $input = $request->all();

    //         $vendorType = DB::table('acc_vendor_type')
    //             ->select('vendor_type_code', 'vendor_type')
    //             ->where([
    //                 ['assign_company', '=', $input['company_code']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->get();

    //         $dropdownOptions = '<option value="">Select Vendor Type</option>';
    //         foreach ($vendorType as $row) {
    //             $dropdownOptions .= '<option value="' . $row->vendor_type_code . '">' . $row->vendor_type . ' - (' . $row->vendor_type_code . ')</option>';
    //         }

    //         return response()->json([
    //             'vendor_type' => $dropdownOptions
    //         ]);
    //     }

    //     public function get_taxpayerstatus_dropdown(Request $request)
    //     {
    //         $input = $request->all();

    //         $taxPayerStatus = DB::table('acc_tax_payer_status')
    //             ->select('tax_payer_status_code', 'tax_payer_status')
    //             ->where([
    //                 ['assign_company', '=', $input['company_code']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->get();

    //         $dropdownOptions = '<option value="">Select Tax Payer Status</option>';
    //         foreach ($taxPayerStatus as $row) {
    //             $dropdownOptions .= '<option value="' . $row->tax_payer_status_code . '">' . $row->tax_payer_status . ' - (' . $row->tax_payer_status_code . ')</option>';
    //         }

    //         return response()->json([
    //             'tax_payer_status' => $dropdownOptions
    //         ]);
    //     }

    //     public function get_taxnature_dropdown(Request $request)
    //     {
    //         $input = $request->all();

    //         $TaxNature = DB::table('acc_tax_nature')
    //             ->select('tax_nature_code', 'tax_nature')
    //             ->where([
    //                 ['assign_company', '=', $input['company_code']],
    //                 ['head_of_taxation_code', '=', $input['head_of_taxation']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->get();

    //         $dropdownOptions = '<option value="">Select Tax Nature</option>';
    //         foreach ($TaxNature as $row) {
    //             $dropdownOptions .= '<option value="' . $row->tax_nature . '">' . $row->tax_nature . ' - (' . $row->tax_nature_code . ')</option>';
    //         }

    //         return response()->json([
    //             'tax_nature' => $dropdownOptions
    //         ]);
    //     }

    //     public function get_taxsection_dropdown(Request $request)
    //     {
    //         $input = $request->all();

    //         $TaxSection = DB::table('acc_tax_section')
    //             ->select('tax_section_code', 'tax_section')
    //             ->where([
    //                 ['assign_company', '=', $input['company_code']],
    //                 ['head_of_taxation_code', '=', $input['head_of_taxation']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->get();

    //         $dropdownOptions = '<option value="">Select Tax Section</option>';
    //         foreach ($TaxSection as $row) {
    //             $dropdownOptions .= '<option value="' . $row->tax_section_code . '">' . $row->tax_section . ' - (' . $row->tax_section_code . ')</option>';
    //         }

    //         return response()->json([
    //             'tax_section' => $dropdownOptions
    //         ]);
    //     }


    //     public function withholdingtaxrate_appendrow(Request $request)
    //     {
    //         $add = '';
    //         $randnumber = rand() . time();
    //         $input = $request->all();

    //         $subglacc_dropdown = '<option value="">Select Sub GL Accounts</option>';
    //         $vendortype_dropdown = '<option value="">Select Vendor Type</option>';
    //         $atl_dropdown = '<option value="">Select Tax Payer Status</option>';
    //         $tn_dropdown = '<option value="">Select Tax Nature</option>';
    //         $ts_dropdown = '<option value="">Select Tax Section</option>';

    //         if (isset($input['company_code'])) {

    //             $subGlacc = DB::table('acc_sub_gl_accounts')
    //             ->select('sub_gl_acc_code', 'sub_gl_acc','old_gl_id1')
    //             ->where([
    //                 ['company', '=', $input['company_code']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->where(function ($query) {
    //                 $query->where('gl_acc', 25013);
    //             })
    //             ->get();


    //             foreach ($subGlacc as $row) {
    //                 $subglacc_dropdown .= '<option value="' . $row->old_gl_id1 . '">' . $row->sub_gl_acc . ' - (' . $row->sub_gl_acc_code . ')</option>';
    //             }


    //             $vendorType = DB::table('acc_vendor_type')
    //             ->select('vendor_type_code', 'vendor_type')
    //             ->where([
    //                 ['assign_company', '=', $input['company_code']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->get();

    //             foreach ($vendorType as $row) {
    //                 $vendortype_dropdown .= '<option value="' . $row->vendor_type_code . '">' . $row->vendor_type . ' - (' . $row->vendor_type_code . ')</option>';
    //             }

    //             $taxPayerStatus = DB::table('acc_tax_payer_status')
    //             ->select('tax_payer_status_code', 'tax_payer_status')
    //             ->where([
    //                 ['assign_company', '=', $input['company_code']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->get();

    //             foreach ($taxPayerStatus as $row) {
    //                 $atl_dropdown .= '<option value="' . $row->tax_payer_status_code . '">' . $row->tax_payer_status . ' - (' . $row->tax_payer_status_code . ')</option>';
    //             }

    //         }

    //         if (isset($input['company_code']) && ($input['head_of_taxation'])) {
    //             $TaxNature = DB::table('acc_tax_nature')
    //             ->select('tax_nature_code', 'tax_nature')
    //             ->where([
    //                 ['assign_company', '=', $input['company_code']],
    //                 ['head_of_taxation_code', '=', $input['head_of_taxation']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->get();

    //             foreach ($TaxNature as $row) {
    //                 $tn_dropdown .= '<option value="' . $row->tax_nature . '">' . $row->tax_nature . ' - (' . $row->tax_nature_code . ')</option>';
    //             }

    //             $TaxSection = DB::table('acc_tax_section')
    //             ->select('tax_section_code', 'tax_section')
    //             ->where([
    //                 ['assign_company', '=', $input['company_code']],
    //                 ['head_of_taxation_code', '=', $input['head_of_taxation']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->get();

    //             foreach ($TaxSection as $row) {
    //                 $ts_dropdown .= '<option value="' . $row->tax_section_code . '">' . $row->tax_section . ' - (' . $row->tax_section_code . ')</option>';
    //             }
    //         }

    //         // $latestTaxId = DB::table('acc_withholding_tax_rate_detail')->max('tax_id') + 1;

    //         $latestBudgetYear = DB::table('acc_financial_year')->where('status', 'Active')
    //         ->orderByDesc('id', 'desc')
    //         ->first();


    //         $add .= '<tr>';
    //         $add .= '<td style="text-align:center;padding: 18px;">';
    //         $add .= '<input type="checkbox" class="deleteRowbyCheckbox">';
    //         $add .= '</td>';
    //         // $add .= '<td align="center">';
    //         // $add .= '<input type="number" name="tax[' . $randnumber . '][tax_id]" style="min-width: 124px" placeholder="Tax ID" class="form-control" >';
    //         // $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<select class="form-select custom-select select2 sub_gl_listing" id="sub_gl_code' . $randnumber . '" style="text-align:center;" name="tax[' . $randnumber . '][sub_gl_acc_code]">';
    //         $add .= $subglacc_dropdown;
    //         $add .= '</select>';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<input type="text" placeholder="Tax Year" class="expened-text" name="tax[' . $randnumber . '][tax_year]" value="' . $latestBudgetYear->financial_year_code . '" readonly>';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<input type="text" name="tax[' . $randnumber . '][tax_item]" placeholder="Tax Item" class="expened-text">';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<select class="form-select custom-select select2 vt_listing" id="vt_code' . $randnumber . '" style="text-align:center;" name="tax[' . $randnumber . '][vendor_type_code]">';
    //         $add .= $vendortype_dropdown;
    //         $add .= '</select>';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<select class="form-select custom-select select2 atl_listing" id="atl_code' . $randnumber . '" style="text-align:center;" name="tax[' . $randnumber . '][tax_payer_status_code]">';
    //         $add .= $atl_dropdown;
    //         $add .= '</select>';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<select class="form-select custom-select select2 tax_nature_listing" id="tn_code' . $randnumber . '" style="text-align:center;" name="tax[' . $randnumber . '][tax_nature]">';
    //         $add .= $tn_dropdown;
    //         $add .= '</select>';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<select class="form-select custom-select select2 tax_section_listing" id="ts_code' . $randnumber . '" style="text-align:center;" name="tax[' . $randnumber . '][tax_section_code]">';
    //         $add .= $ts_dropdown;
    //         $add .= '</select>';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<input type="text" name="tax[' . $randnumber . '][tax_code]" placeholder="Tax Code" class="expened-text">';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<input type="text" name="tax[' . $randnumber . '][tax_rate]" placeholder="Tax Rate" class="expened-text">';
    //         $add .= '</td>';
    //         $add .= '</tr>';
    // // dd($add);
    //         return response()->json([
    //             'append_row' => $add,
    //             'randnumber' => $randnumber,
    //             // 'latestTaxId' => $latestTaxId,
    //             'random_number' => rand() // Generating a random number
    //         ]);
    //     }


    //  public function submitwithholdingtaxrate(Request $request)
    //  {
    //      // dd($request->all());
    //      $rules = [];

    //      $customMessages = [];

    //      $validator = Validator::make($request->all(), $rules, $customMessages);

    //      if ($validator->fails()) {
    //          $errors = $validator->errors();
    //          $rowErrors = [];

    //          foreach ($errors->keys() as $key) {
    //              $row = explode('.', $key);
    //              $rowIndex = count($row) > 1 ? $row[1] + 1 : null;
    //              $rowErrors[$key] = str_replace(':row', $rowIndex, $errors->first($key));
    //          }

    //          return redirect()->back()->withErrors($rowErrors)->withInput();
    //      }

    //      $userprofile = $request->session()->get('userinfo');
    //      $currentDateTime = now()->format('d-M-y h.i.s.u A');
    //      // dd($currentDateTime);
    //      $formData = [
    //          'posting_date' => $request->input('posting_date') ? Carbon::parse($request->input('posting_date'))->format('Y-m-d') : null,
    //          'company_code' => $request->input('company_code') ?: null,
    //          'head_of_taxation_code' => $request->input('head_of_taxation_code') ?: null,
    //          'type_of_taxation_code' => $request->input('type_of_taxation_code') ?: null,
    //          'created_at' => $currentDateTime,
    //          'updated_at' => $currentDateTime,
    //          'created_by' => $userprofile->emp_id,
    //          'updated_by' => $userprofile->emp_id,
    //      ];

    //      $taxId_old = DB::table('withholding_tax_rate')->max('WITHHOLDING_TAX_ID') + 1;
    //      $taxId_new = DB::table('ACC_WITHHOLDING_TR_DETAIL')->max('TAX_ID');
    //      $taxId = $taxId_new !== null ? $taxId_new + 1 : 1;

    //      try {
    //          DB::beginTransaction();

    //          if ($request->has('tax') && is_array($request->tax)) {

    //              $insertedId = DB::table('acc_withholding_tax_rate')->insertGetId($formData);
    //               // Checking if 'tax_year' is not empty
    //              $filteredTax = array_filter($request->tax, function($row) {
    //                  return !empty($row['tax_year']) && count(array_filter($row)) > 1;
    //              });

    //              foreach ($filteredTax as $index => $row) {

    //                  $row['withholding_tax_id'] = $taxId_old++;

    //                  $oldGlId1 = DB::table('acc_sub_gl_accounts')
    //                  ->where('sub_gl_acc_code', $row['sub_gl_acc_code'])
    //                  ->value('old_gl_id1');

    //                  $taxNature = DB::table('acc_tax_nature')
    //                  ->where('tax_nature_code', $row['tax_nature_code'])
    //                  ->value('tax_nature');

    //                  if ($oldGlId1 !== null) {
    //                      $tableData = [
    //                          'acc_wtr_id' => $insertedId,
    //                          'withholding_tax_id' => $row['withholding_tax_id'],
    //                          'detail_account_id' => $oldGlId1,
    //                          'tax_year' => $row['tax_year'],
    //                          'tax_payment_category' => $row['tax_item'],
    //                          'vendor_type_code' => $row['vendor_type_code'],
    //                          'atl_status_code' => $row['tax_payer_status_code'],
    //                          'tax_payment_nature' => $taxNature,
    //                          'tax_section' => $row['tax_section_code'],
    //                          'tax_code' => $row['tax_code'],
    //                          'tax_rate' => $row['tax_rate'],
    //                          'status' => 'Active'
    //                      ];

    //                  } else {

    //                      throw new \Exception('old_gl_id1 not found for sub_gl_acc_code: ' . $row['sub_gl_acc_code']);
    //                  }

    //                  $insertedTableData = DB::table('withholding_tax_rate')->insert($tableData);

    //                  if (!$insertedTableData) {
    //                      throw new \Exception('Failed to insert data into withholding_tax_rate ' . ($index + 1));
    //                  }

    //                  $row['tax_id'] = $taxId++;
    //                  $tableData2 = [
    //                      'acc_wtr_id' => $insertedId,
    //                      'old_wtr_id' => $row['withholding_tax_id'],
    //                      'sub_gl_acc_code' => $row['sub_gl_acc_code'],
    //                      'tax_year' => $row['tax_year'],
    //                      'tax_item' => $row['tax_item'],
    //                      'vendor_type_code' => $row['vendor_type_code'],
    //                      'tax_payer_status_code' => $row['tax_payer_status_code'],
    //                      'tax_nature_code' => $row['tax_nature_code'],
    //                      'head_of_tax_section' => $row['head_of_tax_section'],
    //                      'tax_section_code' => $row['tax_section_code'],
    //                      'tax_code' => $row['tax_code'],
    //                      'tax_rate' => $row['tax_rate'],
    //                      'status' => 'Active',
    //                      'tax_id' => $row['tax_id'],
    //                      'created_at' => $currentDateTime,
    //                      'updated_at' => $currentDateTime
    //                  ];


    //                  $insertedTableData_2 = DB::table('ACC_WITHHOLDING_TR_DETAIL')->insert($tableData2);
    //                  if (!$insertedTableData_2) {
    //                      throw new \Exception('Failed to insert data into ACC_WITHHOLDING_TR_DETAIL'. ($index + 1));
    //                  }

    //              }

    //          }

    //          DB::commit();
    //          return redirect()->back()->with('success', 'Withholding Tax Rate is Saved Successfully!');
    //      } catch (\Exception $e) {
    //          report($e);
    //          DB::rollBack();
    //          return redirect()->back()->withErrors(['error' => $e->getMessage()]);
    //      }

    //     }

    //ASSIGN WITHHOLDING TAX RATE TO SUD GL ACCOUNT

    public function assignwithholdingtaxratetosubglaccCreate()
    {
        $r_comp_code = '';

        $companyList = DB::table('acc_companies')->get();

        $exp_id = DB::table('acc_withholding_tax_rate')->max('id');

        //  dd($exp_id);
        if ($exp_id == null) {
            $exp_id = 1;
        } else {
            $exp_id = $exp_id + 1;
        }


        $latestBudgetYear = DB::table('acc_financial_year')
            ->select('company_code', 'financial_year_code', 'financial_year')
            ->where('status', 'Active')
            ->orderByDesc('id')
            ->get();

        $headOfTaxation = DB::table('acc_head_of_taxation')
            ->select('head_of_taxation_code', 'head_of_taxation', 'assign_company')
            ->where('status', 'Active')
            ->get();

        $typeOfTaxation = DB::table('acc_type_of_taxation')
            ->select('head_of_taxation_code', 'type_of_taxation_code', 'type_of_taxation', 'assign_company')
            ->where('status', 'Active')
            ->get();

        $sub_gl_accounts = DB::table('acc_sub_gl_accounts')
            ->select('company', 'sub_gl_acc_code', 'sub_gl_acc',)
            ->where('status', 'Active')
            //            ->where('head_acc_type', 501)
            ->orderBy('id', 'ASC')
            ->get();

        $headTaxSection = DB::table('acc_head_of_tax_section')
            ->select('assign_company', 'head_of_taxation_code', 'type_of_taxation_code', 'head_of_tax_section', 'head_of_tax_section_code')
            ->where('status', 'Active')
            ->get();

        $taxRate = DB::table('acc_withholding_tr_detail')
            ->select('tax_section_code', 'tax_code', 'tax_rate', 'status')
            ->where('status', 'Active')
            ->get();

        $expWtrListing = DB::table('acc_withholding_tax_rate as wtr')
            ->join('acc_companies as acc_comp', 'wtr.company_code', '=', 'acc_comp.company_code')
            ->join('acc_head_of_taxation as acc_hot', 'wtr.head_of_taxation_code', '=', 'acc_hot.head_of_taxation_code')
            ->join('acc_type_of_taxation as acc_tot', 'wtr.type_of_taxation_code', '=', 'acc_tot.type_of_taxation_code')
            ->where('wtr.type', 'Expense')
            ->select(
                'wtr.*',
                'acc_comp.company_name as company_name',
                'acc_hot.head_of_taxation as head_of_taxation_name',
                'acc_tot.type_of_taxation as type_of_taxation_name',
            )
            ->orderBy('wtr.id', 'DESC')
            ->get();

        //  dd($expWtrListing);

        return view("accounts.finance.tax_management.assign_withholding_tax_rate_to_sub_gl_account.create", compact('exp_id', 'expWtrListing', 'taxRate', 'headTaxSection', 'sub_gl_accounts', 'companyList', 'r_comp_code', 'latestBudgetYear', 'typeOfTaxation', 'headOfTaxation'));
    }

    public function assignwithholdingtaxratetosubglaccInner(Request $request, $id)
    {
        $expWtrDtlListing = DB::table('acc_withholding_tr_detail as wtr_dtl')
            ->leftJoin('acc_sub_gl_accounts as acc_subglacc', 'wtr_dtl.sub_gl_acc_code', '=', 'acc_subglacc.sub_gl_acc_code')
            ->leftJoin('acc_head_of_tax_section as acc_ts', 'wtr_dtl.head_of_tax_section', '=', 'acc_ts.head_of_tax_section_code')
            ->where('acc_wtr_id', $id)
            ->select(
                'acc_subglacc.sub_gl_acc as sub_gl_acc_name',
                'acc_ts.head_of_tax_section as head_of_tax_section_name',
                'wtr_dtl.id',
                'wtr_dtl.acc_wtr_id',
                'wtr_dtl.sub_gl_acc_code',
                'wtr_dtl.tax_year',
                'wtr_dtl.head_of_tax_section',
                'wtr_dtl.created_at',
                // 'wtr_dtl.CREATED_AT',
                'wtr_dtl.status AS wtr_dtl_status',
            )
            ->orderBy('wtr_dtl.id', 'DESC')
            ->get();


        //  dd($expWtrDtlListing);

        return view("accounts.finance.tax_management.assign_withholding_tax_rate_to_sub_gl_account.inner")->with(['expWtrDtlListing' => $expWtrDtlListing]);
    }

    public function changeassignWTRtoSubglaccStatus(Request $request)
    {
        $selectedValue = $request->input('selectedValue');
        $TaxId = $request->input('TaxId');

        // Update the status in the custom_plan table
        // $select_tax = DB::table('acc_withholding_tax_rate')->where('id', $TaxId)->first();

        $status_update = DB::table('acc_withholding_tr_detail')->where('id', $TaxId)->update(['status' => $selectedValue]);

        return response()->json(['success' => true, 'data' => $status_update]);
    }

    public function assignwithholdingtaxratetosubglaccPdf($id)
    {
        // dd($id);
        $expWtr = DB::table('acc_withholding_tax_rate as wtr')
            ->join('acc_companies as acc_comp', 'wtr.company_code', '=', 'acc_comp.company_code')
            ->join('acc_head_of_taxation as acc_hot', 'wtr.head_of_taxation_code', '=', 'acc_hot.head_of_taxation_code')
            ->join('acc_type_of_taxation as acc_tot', 'wtr.type_of_taxation_code', '=', 'acc_tot.type_of_taxation_code')
            ->where('wtr.id', $id)
            ->where('wtr.type', 'Expense')
            ->select(
                'wtr.id',
                'wtr.posting_date',
                'wtr.type_of_taxation_code',
                'wtr.head_of_taxation_code',
                'wtr.company_code',
                'wtr.created_at',
                'wtr.created_by',
                'wtr.status',
                'acc_comp.company_name as company_name',
                'acc_hot.head_of_taxation as head_of_taxation_name',
                'acc_tot.type_of_taxation as type_of_taxation_name',
                // 'acc_tot.head_of_taxation as head_of_taxation_name',
                // 'acc_tot.assign_company as company_name',
            )->get();
        // dd($expWtr);


        foreach ($expWtr as $key => $item) {
            $items = DB::table('acc_withholding_tr_detail as wtr_dtl')
                ->leftJoin('acc_sub_gl_accounts as acc_subglacc', 'wtr_dtl.sub_gl_acc_code', '=', 'acc_subglacc.sub_gl_acc_code')
                ->leftJoin('acc_head_of_tax_section as acc_ts', 'wtr_dtl.head_of_tax_section', '=', 'acc_ts.head_of_tax_section_code')
                ->select(
                    'acc_subglacc.sub_gl_acc as sub_gl_acc_name',
                    'acc_ts.head_of_tax_section as head_of_tax_section_name',
                    'wtr_dtl.id',
                    'wtr_dtl.acc_wtr_id',
                    'wtr_dtl.SUB_GL_ACC_CODE',
                    'wtr_dtl.TAX_YEAR',
                    'wtr_dtl.head_of_tax_section',
                    // 'wtr_dtl.TAX_CODE',
                    // 'wtr_dtl.TAX_RATE',
                    'wtr_dtl.CREATED_AT',
                    'wtr_dtl.status AS wtr_dtl_status',
                )->where('wtr_dtl.acc_wtr_id', $item->id)->get();

            $expWtr[$key]->items = $items->toArray();
        }

        $expWtr[0]->emp_name = Auth::user()->emp_name;
        $expWtr[0]->emp_id = Auth::user()->emp_id;
        // dd($expWtr);

        $data = [
            'expWtr' => $expWtr[0]
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.tax_management.assign_withholding_tax_rate_to_sub_gl_account.pdf', $data)->setPaper('a4', 'potrait');

        return $pdf->stream('assign-wtr-to-subglacc.pdf');
    }



    public function submitassignwithholdingtaxratetosubglacc(Request $request)
    {
        //  dd($request->all());
        $rules = [];

        $customMessages = [];

        $validator = Validator::make($request->all(), $rules, $customMessages);

        if ($validator->fails()) {
            $errors = $validator->errors();
            $rowErrors = [];

            foreach ($errors->keys() as $key) {
                $row = explode('.', $key);
                $rowIndex = count($row) > 1 ? $row[1] + 1 : null;
                $rowErrors[$key] = str_replace(':row', $rowIndex, $errors->first($key));
            }

            return redirect()->back()->withErrors($rowErrors)->withInput();
        }

        $userprofile = $request->session()->get('userinfo');
        // dd($currentDateTime);
        $formData = [
            'company_code' => $request->input('company_code') ?: null,
            'head_of_taxation_code' => $request->input('head_of_taxation_code') ?: null,
            'type_of_taxation_code' => $request->input('type_of_taxation_code') ?: null,
            'type' => 'Expense',
            'created_at' => Carbon::now(),
            'created_by' => $userprofile->emp_id
        ];

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->all()
            ]);
        }

        try {
            DB::beginTransaction();

            if ($request->has('tax') && is_array($request->tax)) {

                $insertedId = DB::table('acc_withholding_tax_rate')->insertGetId($formData);

                $filteredTax = array_filter($request->tax, function ($row) {
                    return !empty($row['status']) && count(array_filter($row)) > 1;
                });

                foreach ($filteredTax as $index => $row) {

                    $tableData2 = [
                        'acc_wtr_id' => $insertedId,
                        'sub_gl_acc_code' => $row['sub_gl_acc_code'],
                        'tax_year' => $request->input('tax_year') ?: null,
                        'head_of_tax_section' => $row['head_of_tax_section'],
                        // 'tax_code' => $row['tax_code'],
                        // 'tax_rate' => $row['tax_rate'],
                        'status' => $row['status'],
                        'created_at' => Carbon::now()
                    ];

                    $insertedTableData_2 = DB::table('ACC_WITHHOLDING_TR_DETAIL')->insert($tableData2);
                    if (!$insertedTableData_2) {
                        throw new \Exception('Failed to insert data into ACC_WITHHOLDING_TR_DETAIL' . ($index + 1));
                    }
                }
            }

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Assign WTR To Sub GL Accounts is Saved Successfully!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $error = [
                'message' => 'unexpected Exception'
            ];

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function tax_reports(Request $request)
    {
        // $tax_report_data_list = null;
        $r_comp_code = null;
        $from_date = date('Y-m-d', strtotime($request->from_date));
        $to_date = date('Y-m-d', strtotime($request->to_date));


        $tax_report_data_list = [];
        if ($from_date != null && $to_date != null) {
            $from_date = date('Y-m-d', strtotime($request->from_date));
            $to_date = date('Y-m-d', strtotime($request->to_date));

            // First Union Query
            $firstQuery = DB::table('transactions')
                ->select([
                    DB::raw('(SELECT project FROM projects WHERE project_id = transactions.project_id) AS Project'),
                    DB::raw('(SELECT payment_date FROM acc_transactions WHERE transaction_id = transactions.ums_transaction_id) AS payment_date'),
                    'transactions.transaction_id',
                    'transactions.transaction_date',
                    'withholding_tax_rate.tax_year',
                    'withholding_tax_rate.tax_payment_category',
                    'withholding_tax_rate.tax_payment_nature',
                    'withholding_tax_rate.tax_section',
                    'withholding_tax_rate.tax_code',
                    'withholding_tax_rate.tax_rate',
                    'transactions_detail.dr AS taxable_amount',
                    DB::raw('ROUND(transactions_detail.dr * withholding_tax_rate.tax_rate / 100, 0) AS tax_amount'),
                    'transactions_detail.withholding_psid',
                    'transactions_detail.withholding_cpr',
                    'transactions_detail.withholding_bank',
                    'transactions_detail.withholding_cheque_no',
                    'transactions_detail.withholding_payment_date',
                    DB::raw('TO_CHAR(detail_chart_of_accounts.detail_account_id) AS party_code'),
                    'detail_chart_of_accounts.detail_account_title AS party_name',
                    'detail_chart_of_accounts.vender_type AS Vender_Type',
                    'transactions_detail.pay_to',
                    DB::raw('TO_CHAR(detail_chart_of_accounts.cnic) AS cnic'),
                    'detail_chart_of_accounts.ntn_no',
                    'detail_chart_of_accounts.ftn_no',
                    'detail_chart_of_accounts.passport_no',
                    'detail_chart_of_accounts.phone_no',
                    'detail_chart_of_accounts.cell_no',
                    'detail_chart_of_accounts.fax_no',
                    'detail_chart_of_accounts.email',
                    'detail_chart_of_accounts.city',
                    'detail_chart_of_accounts.address',
                    'transactions_detail.cheque_no AS cheque_no_display',
                    'detail_chart_of_accounts.business_type AS tax_payer_Status'
                    // 'transactions.audited'
                    // 'transactions.audited_date'
                ])
                ->join('transactions_detail', 'transactions.transaction_id', '=', 'transactions_detail.transaction_id')
                ->join('detail_chart_of_accounts', 'transactions_detail.detail_account_id', '=', 'detail_chart_of_accounts.detail_account_id')
                ->join('withholding_tax_rate', 'transactions_detail.withholding_tax_id', '=', 'withholding_tax_rate.withholding_tax_id')
                ->whereBetween('transactions.transaction_date', [$from_date,  $to_date])
                ->where('transactions_detail.dr', '>', 0)
                ->where('transactions.voucher_type', '=', 'BP')
                ->where('withholding_tax_rate.tax_rate', '>', 0);

            // Second Union Query
            $secondQuery = DB::table('transactions')
                ->select([
                    DB::raw('(SELECT project FROM projects WHERE project_id = transactions.project_id) AS Project'),
                    DB::raw('(SELECT payment_date FROM acc_transactions WHERE transaction_id = transactions.ums_transaction_id) AS payment_date'),
                    'transactions.transaction_id',
                    'transactions.transaction_date',
                    'withholding_tax_rate.tax_year',
                    'withholding_tax_rate.tax_payment_category',
                    'withholding_tax_rate.tax_payment_nature',
                    'withholding_tax_rate.tax_section',
                    'withholding_tax_rate.tax_code',
                    'withholding_tax_rate.tax_rate',
                    DB::raw('ROUND(transactions_detail.cr * 100 / 5) AS taxable_amount'),
                    DB::raw('ROUND(transactions_detail.cr) AS tax_amount'),
                    'transactions_detail.withholding_psid',
                    'transactions_detail.withholding_cpr',
                    'transactions_detail.withholding_bank',
                    'transactions_detail.withholding_cheque_no',
                    'transactions_detail.withholding_payment_date',
                    'students_enrollment.student_id AS party_code',
                    'students_enrollment.guardian_name AS party_name',
                    DB::raw('NULL'),
                    DB::raw('NULL'),
                    'students_enrollment.guardian_nic AS cnic',
                    DB::raw('NULL'),
                    DB::raw('NULL'),
                    DB::raw('NULL'),
                    DB::raw('NULL'),
                    DB::raw('NULL'),
                    DB::raw('NULL'),
                    DB::raw('NULL'),
                    DB::raw('NULL'),
                    DB::raw('NULL'),
                    'transactions_detail.cheque_no AS cheque_no_display',
                    DB::raw('NULL')
                    // 'transactions.audited'
                    // 'transactions.audited_date'
                ])
                ->join('transactions_detail', 'transactions.transaction_id', '=', 'transactions_detail.transaction_id')
                ->join('students_enrollment', 'transactions_detail.student_id', '=', 'students_enrollment.student_id')
                ->join('withholding_tax_rate', 'withholding_tax_rate.withholding_tax_id', '=', DB::raw('14'))
                ->whereNotNull('transactions.issued_voucher_no')
                ->where('transactions_detail.detail_account_id', '=', DB::raw('321'))
                ->where('transactions_detail.cr', '>', 0)
                ->whereBetween('transactions.transaction_date', [$from_date,  $to_date]);

            // Union both queries
            $tax_report_data_list = $firstQuery->unionAll($secondQuery)->orderBy(3)->get();
            // dd($tax_report_data_list);
        }
        return view('accounts.finance.reports.tax_reports.tax_reports', compact(
            'tax_report_data_list',
            'r_comp_code',
            'from_date',
            'to_date'
        ));
    }

    public function gl_reports_pdf(Request $request)
    {
        $from_date = date('Y-m-d', strtotime($request->pdf_report_from_date));
        $to_date = date('Y-m-d', strtotime($request->pdf_report_to_date));
        // $r_comp_code=$request->comp_code;
        // $r_vendor_profile_code=$request->pdf_report_r_vendor_profile_code;
        $r_gl_acc_code = $request->pdf_report_r_gl_acc_code;
        $r_sub_gl_acc_code = $request->pdf_report_r_sub_gl_acc_code;
        $r_project_id = $request->pdf_report_project_id;
        $r_faculty_id = $request->pdf_report_faculty_id;
        $r_institute_id = $request->pdf_report_institute_id;
        $r_department_id = $request->pdf_report_department_id;

        $get_project_old_ids = DB::table('acc_operating_units')->where('project_code', $request->pdf_report_project_id)->first();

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

        // GET Project OLD IDS
        $get_project_old_ids = DB::table('acc_operating_units')->where('project_code', $r_project_id)->first();
        $old_project_ids = [];

        if ($get_project_old_ids) {
            $old_project_ids[] = $get_project_old_ids->old_project_id;
        }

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
}

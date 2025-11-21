<?php

namespace App\Http\Controllers;

use App\Models\User;
use DataTables;
use Exception;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use App\Models\Accounts\Finance\FinancialYear;
use Illuminate\Support\Facades\Mail;
use Response;

class ManualTransactionController extends Controller
{

    public function index()
    {
        $detailAccounts = DB::table('detail_chart_of_accounts')->get(); // Fetch detail accounts
        return view('accounts.finance.manual_transaction.report_gl_old', compact('detailAccounts'));
    }
    public function fetchAccounts(Request $request)
    {
        $search = $request->input('q');

        $accounts = DB::table('detail_chart_of_accounts')
            ->select('detail_account_id', 'detail_account_title')
            ->where('detail_account_title', 'like', '%' . $search . '%')
            ->limit(50)
            ->get();

        return response()->json($accounts);
    }
    public function getTransactions(Request $request)
    {
        if (isset($request->detail_account_id)) {
            $fromDate = request()->input('from_date');
            $toDate = request()->input('to_date');
            $detailAccountId = request()->input('detail_account_id');
            $detailAccountIdString = implode(':', $detailAccountId);
            $query = "
          select  DETAIL_ACCOUNT_ID, 
(select detail_account_title from detail_chart_of_accounts where detail_account_id = a.detail_account_id) title,
pay_to,
issued_voucher_no,
to_date(:P1642_FROM_DATE)-1 as Transaction_date,null as transaction_id,'Opening' as Detail_narration,
null as voucher_type,
null as voucher_no,
null as cheque_no,
'' Student_name,
'' GENERAL_REMARKS,
--(select STUDENT_NAME from students_enrollment where   STUDENT_ID = a.STUDENT_ID) Student_name,
--(select  GENERAL_REMARKS from  student_bank_voucher_detail sbvd where  sbvd.VOUCHER_NO = dr_cr_transactions.ISSUED_VOUCHER_NO ) GENERAL_REMARKS,
to_number(null) as Dr,to_number(null) as Cr,null as student_id,
(select project_short_name from projects where a.project_id = project_id) project,
(select faculty_short_name from faculties where a.faculty_id = faculty_id) faculty,
(select department_name from departments where a.department_id=department_id) Department,
nvl(sum(dr),0)-nvl(sum(cr),0) as Balance
from dr_cr_transactions a
where (project_id=:P1642_PROJECT_ID or nvl(:P1642_PROJECT_ID,0)=0)
and (detail_account_id = (select to_char(regexp_substr(:P1642_DETAIL_ACCOUNT_ID,'[^:,]+', 1, level)) from dual
                      connect by to_char(regexp_substr(:P1642_DETAIL_ACCOUNT_ID, '[^:,]+', 1, level)) is not null) or :P1642_DETAIL_ACCOUNT_ID is null )
and transaction_date<:P1642_FROM_DATE
and (department_id=:P1642_DEPARTMENT_ID or nvl(:P1642_DEPARTMENT_ID,0)=0)
and :P700_WITHOUT_OPENING='N'
having nvl(sum(dr),0)-nvl(sum(cr),0)<>0
group by pay_to,DETAIL_ACCOUNT_ID,transaction_Date,transaction_id,detail_narration,voucher_type,cheque_no,dr,cr,student_id,ISSUED_VOUCHER_NO,
project_id,faculty_id,department_id
union all
select DETAIL_ACCOUNT_ID ,
(select detail_account_title from detail_chart_of_accounts where detail_account_id = dr_cr_transactions.detail_account_id) title,
pay_to,
issued_voucher_no,
transaction_Date,transaction_id,detail_narration,voucher_type,
(select max(voucher_type_sno) from transactions where transaction_id=dr_cr_transactions.transaction_id),cheque_no,
(select  se.STUDENT_NAME from students_enrollment se  where   se.STUDENT_ID = dr_cr_transactions.STUDENT_ID) Student_name,
(select  distinct GENERAL_REMARKS from  student_bank_voucher_detail sbvd where  sbvd.VOUCHER_NO = dr_cr_transactions.ISSUED_VOUCHER_NO ) GENERAL_REMARKS,
dr,cr,(select student_id from transactions where transaction_id=dr_cr_transactions.transaction_id) as student_id,
(select project_short_name from projects where dr_cr_transactions.project_id = project_id) project,
(select faculty_short_name from faculties where dr_cr_transactions.faculty_id = faculty_id) faculty,
(select department_name from departments where dr_cr_transactions.department_id=department_id) Department,
nvl((select nvl(sum(dr),0)-nvl(sum(cr),0) as Balance
from dr_cr_transactions a
where (project_id=:P1642_PROJECT_ID or nvl(:P1642_PROJECT_ID,0)=0)
and (detail_account_id in (select to_char(regexp_substr(:P1642_DETAIL_ACCOUNT_ID,'[^:,]+', 1, level)) from dual
                      connect by to_char(regexp_substr(:P1642_DETAIL_ACCOUNT_ID, '[^:,]+', 1, level)) is not null) or :P1642_DETAIL_ACCOUNT_ID is null )
and transaction_date<:P1642_FROM_DATE
and (department_id=:P1642_DEPARTMENT_ID or nvl(:P1642_DEPARTMENT_ID,0)=0)
and :P700_WITHOUT_OPENING='N'
),0)
+
sum(nvl(dr,0)-nvl(cr,0)) over (order by transaction_date,student_id,
transaction_id,detail_account_id,detail_narration,cheque_no,dr,cr,rowid) as balance
from dr_cr_transactions
where (project_id=:P1642_PROJECT_ID or nvl(:P1642_PROJECT_ID,0)=0)
and (detail_account_id in (select to_char(regexp_substr(:P1642_DETAIL_ACCOUNT_ID,'[^:,]+', 1, level)) from dual
                      connect by to_char(regexp_substr(:P1642_DETAIL_ACCOUNT_ID, '[^:,]+', 1, level)) is not null) or :P1642_DETAIL_ACCOUNT_ID is null )
and transaction_date between :P1642_FROM_DATE and :P1642_TO_DATE
and (department_id=:P1642_DEPARTMENT_ID or nvl(:P1642_DEPARTMENT_ID,0)=0)
group by pay_to,DETAIL_ACCOUNT_ID,transaction_Date,transaction_id,detail_narration,voucher_type,cheque_no,dr,cr,student_id,ISSUED_VOUCHER_NO,rowid , project_id,faculty_id,department_id
ORDER BY project DESC
        ";

            $transactions = DB::select($query, [
                'P1642_PROJECT_ID' => $filters['project_id'] ?? null,
                'P1642_DETAIL_ACCOUNT_ID' => $detailAccountIdString,
                'P1642_DEPARTMENT_ID' => $filters['department_id'] ?? null,
                'P1642_FROM_DATE' => $fromDate,
                'P1642_TO_DATE' => $toDate,
                'P700_WITHOUT_OPENING' => null,
            ]);
            $transactionsCollection = collect($transactions);

            return DataTables::of($transactionsCollection)->toJson();
            // dd($results);
        } else {
            return DataTables::of(collect([]))->toJson();
        }

        // return DataTables::of($query)->make(true);
    }

    public function Manual_jv_create()
    {
        $company_list = DB::select('select * from acc_companies');
        $employee = DB::select('SELECT emp_id, emp_name FROM employees WHERE emp_status = ?', ['Active']);
        $vendor = DB::select('SELECT id,assign_company, owner_name, vendor_company_name FROM acc_vendor_profile WHERE status = ?', ['Active']);
        $sub_gl_accounts = DB::select('SELECT company, sub_gl_acc, sub_gl_acc_code FROM acc_sub_gl_accounts WHERE status = ?', ['Active']);
        $sub_gl = [];



        $count = 0;
        foreach ($sub_gl_accounts as $key => $value) {
            $sub_gl[$count]['company'] = $value->company;
            $sub_gl[$count]['sub_gl_acc_code'] = $value->sub_gl_acc_code;
            $sub_gl[$count]['sub_gl_acc'] = $value->sub_gl_acc;
            $sub_gl[$count]['type'] = 'sub_gl';
            $count++;
        }
        foreach ($vendor as $key => $value) {
            $sub_gl[$count]['company'] = $value->assign_company;
            $sub_gl[$count]['sub_gl_acc_code'] = $value->id;
            $sub_gl[$count]['sub_gl_acc'] = $value->vendor_company_name;
            $sub_gl[$count]['type'] = 'vendor';
            $count++;

        }
        //  dd($sub_gl);
        $institute = DB::select('SELECT company_code, institute_code, institute_name FROM acc_institute');
        $institute_department_list = DB::table('acc_institute as i')
            ->select('i.company_code', 'i.institute_code', 'i.institute_name', 'd.department_code', 'd.department_name')
            ->leftJoin('acc_department as d', 'i.faculty_code', '=', 'd.faculty_code')
            ->get();
        $wtr = DB::table('acc_withholding_tr_detail')
            ->where('tax_rate', '!=', null)
            ->where('tax_item', 'not like', '%SST%')

            ->where('status', 'Active')->get();

        // dd($wht);
        // $std = DB::table('students_enrollment')
        // ->where('status', '!=', 'Inactive')
        // ->select('student_id', 'student_name')
        // ->get();

        //    dd($std);
        return view('accounts.finance.manual_transaction.jv_create', compact('company_list', 'wtr', 'employee', 'vendor', 'sub_gl', 'institute_department_list', 'institute'));
    }

    public function getStudents(Request $request)
    {
        $search = $request->input('q');

        $students = DB::table('students_enrollment')
            ->select('student_id', DB::raw('MIN(TRIM(student_name)) as student_name'))
            ->groupBy('student_id')
            ->when($search, function ($query, $search) {
                $search = trim(strtolower($search));

                return $query->where(function ($subQuery) use ($search) {
                    $subQuery->whereRaw("LOWER(TRIM(student_name)) LIKE ?", ["%$search%"])
                        ->orWhere('student_id', 'LIKE', "%$search%");
                });
            })
            ->where('status', '!=', 'Inactive')
            ->limit(50)
            ->get();

        return response()->json($students->isNotEmpty() ? $students : []);
    }


    public function all_trans()
    {
        // dd(1);
        
    // dd($response);
            return view('accounts.finance.manual_transaction.transaction_all');
    }

     public function getTransactions1(Request $request)
    {
        // dd( $request->all());
        $query = DB::table('acc_transactions_view');
            

        return DataTables::of($query)
            ->addColumn('action', function ($row) {
                $userRights_edit_enrolment_no = User::userhaspermission(10434);
                $userRights_edit_enrolment_no1 = User::userhaspermission(10438);
                $userRights_edit_enrolment_no2 = User::userhaspermission(10551);

                $buttons = '';

                // Print button based on voucher type
                // if ($row->voucher_type == 'JV') {
                //     $buttons .= '<a target="_blank" href="/acc/pettycash/journalvoucher/pdf/' . $row->transaction_id . '" class="btn btn-sm btn-info"><i class="fas fa-print"></i></a> ';
                // } elseif ($row->voucher_type == 'INV') {
                //     $buttons .= '<a target="_blank" href="/pdf/vendorinvoice/' . $row->transaction_id . '" class="btn btn-sm btn-info"><i class="fas fa-print"></i></a> ';
                // } elseif ($row->voucher_type == 'BP') {
                //     $buttons .= '<a target="_blank" href="/acc/bankpayment/pdf/' . $row->transaction_id . '" class="btn btn-sm btn-info"><i class="fas fa-print"></i></a> ';
                // } elseif ($row->voucher_type == 'BR') {
                //     $buttons .= '<a target="_blank" href="/acc/bankreceipt/pdf/' . $row->transaction_id . '" class="btn btn-sm btn-info"><i class="fas fa-print"></i></a> ';
                // } else {
                //     $buttons .= '<a target="_blank" href="/pdf/vendorinvoice/' . $row->transaction_id . '" class="btn btn-sm btn-info"><i class="fas fa-print"></i></a> ';
                // }

                // Action buttons based on user rights
                if ($userRights_edit_enrolment_no) {
                    $buttons .= '<button style="background-color: #e46a76 !important" class="btn btn-sm btn-danger" onclick="delete_transaction(' . $row->transaction_id . ')">Delete</button> ';
                }

                if ($userRights_edit_enrolment_no1) {
                    $buttons .= '<a target="_blank" class="btn btn-sm btn-primary" href="' . route('voucher-edit', $row->transaction_id) . '">Edit</a> ';
                }

                if ($userRights_edit_enrolment_no2 && $row->voucher_type == 'BP') {
                    $buttons .= '<a target="_blank" class="btn btn-sm btn-primary" href="' . route('addchequeNo', $row->transaction_id) . '">Add cheques</a> ';
                }

                if ($userRights_edit_enrolment_no2) {
                    $buttons .= '<button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#exampleModalCenter_' . $row->transaction_id . '">Additional Docs</button>';
                }

                return $buttons;
            })
            ->addColumn('modal_content', function ($row) {
                $array = json_decode($row->additional_docs, true);
                $url2 = asset('public/bank_payment/docs');

                $modalContent = '
            <div class="modal fade" id="exampleModalCenter_' . $row->transaction_id . '" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4>Voucher No ' . $row->transaction_id . ' - <strong>' . $row->voucher_type . '</strong></h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <h5>Upload Documents</h5>
                            <input accept=".pdf" type="file" id="uploadDocs_' . $row->transaction_id . '" multiple>
                            <button onclick="updateDoc(' . $row->transaction_id . ')" class="btn btn-primary uploadBtn">Upload</button>
                            <h6>Uploaded Documents:</h6>
                            <ul id="docList_' . $row->transaction_id . '"></ul>
                            <ul id="existingDocList">';

                if (isset($array) && !empty($array)) {
                    foreach ($array as $key => $doc) {
                        $filenameWithoutExtension = pathinfo($doc, PATHINFO_FILENAME);
                        $modalContent .= '<li id="ar' . $filenameWithoutExtension . '">
                        <a target="_blank" href="' . $url2 . '/' . $doc . '">' . $doc . '</a>
                        <button data-tid="' . $row->transaction_id . '" onclick="removeDoc(\'' . $doc . '\',' . $row->transaction_id . ')" class="btn btn-danger removeDoc" data-filename="' . $doc . '">X</button>
                    </li>';
                    }
                } else {
                    $modalContent .= '<p>No Documents Found</p>';
                }

                $modalContent .= '</ul>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>';

                return $modalContent;
            })
            ->filter(function ($query) use ($request) {
            // Global search
            if ($request->has('search') && !empty($request->input('search.value'))) {
                $searchTerm = $request->input('search.value');
                $query->where(function ($q) use ($searchTerm) {
                    $q->where('transaction_id', 'like', '%' . $searchTerm . '%')
                        ->orWhere('voucher_type', 'like', '%' . $searchTerm . '%')
                        ->orWhere('ben_name', 'like', '%' . $searchTerm . '%')
                        ->orWhere('form_type', 'like', '%' . $searchTerm . '%')
                        ->orWhere('payment_mode', 'like', '%' . $searchTerm . '%')
                        ->orWhere('student_id', 'like', '%' . $searchTerm . '%');
                });
            }

            // Column-specific search
            $columnSearch = $request->input('columns');
            if (!empty($columnSearch)) {
                foreach ($columnSearch as $column) {
                    if ($column['searchable'] === 'true' && isset($column['search']['value']) && $column['search']['value'] !== '') {
                        $searchValue = $column['search']['value'];
                        $searchValue = preg_replace('/[\\^\\$\\\\]/', '', $searchValue);

                        switch ($column['data']) {
                            case 'transaction_id':
                                $query->where('transaction_id', 'like', '%' . $searchValue . '%');
                                break;
                            case 'voucher_type':
                                $query->where('voucher_type', 'like', '%' . $searchValue . '%');
                                break;
                            case 'ben_name':
                                $query->where('ben_name', 'like', '%' . $searchValue . '%');
                                break;
                            case 'form_type':
                                $query->where('form_type', 'like', '%' . $searchValue . '%');
                                break;
                            case 'payment_mode':
                                $query->where('payment_mode', 'like', '%' . $searchValue . '%');
                                break;
                            case 'student_id':
                                $query->where('student_id', 'like', '%' . $searchValue . '%');
                                break;
                        }
                    }
                }
            }
        })
        ->orderColumn('transaction_id', 'transaction_id $1')
        ->orderColumn('voucher_type', 'voucher_type $1')
        ->orderColumn('ben_name', 'ben_name $1')
        ->orderColumn('form_type', 'form_type $1')
        ->orderColumn('payment_mode', 'payment_mode $1')
        ->orderColumn('student_id', 'student_id $1')
        ->rawColumns(['action', 'modal_content'])
        ->make(true);

    }

    public function all_trans_cms(Request $request)
    {
        if ($request->ajax()) {
            $columns = ['transaction_id', 'ums_transaction_id', 'voucher_type', 'emp_name', 'transaction_date', 'entry_date'];

            $query = DB::table('transactions')->join('employees', 'employees.emp_id', '=', 'transactions.entry_user')
                ->select(
                    'transactions.transaction_id',
                    'transactions.ums_transaction_id',

                    'transactions.voucher_type',
                    'employees.emp_name',
                    'transactions.transaction_date',
                    'transactions.entry_date'
                );

            // **Handling Search**
            if (!empty($request->search['value'])) {
                $search = $request->search['value'];
                $query->where(function ($q) use ($search) {
                    $q->where('transactions.transaction_id', 'like', "%{$search}%")
                        ->orWhere('transactions.ums_transaction_id', 'like', "%{$search}%")

                        ->orWhere('transactions.voucher_type', 'like', "%{$search}%")
                        ->orWhere('employees.emp_name', 'like', "%{$search}%");
                });
            }

            // **Handling Sorting**
            if ($request->order) {
                $orderColumn = $columns[$request->order[0]['column']];
                $orderDir = $request->order[0]['dir'];
                $query->orderBy($orderColumn, $orderDir);
            } else {
                $query->orderBy('transactions.transaction_id', 'desc');
            }

            // **Pagination**
            $totalRecords = $query->count();
            $filteredRecords = $totalRecords;
            $query->skip($request->start)->take($request->length);

            $data = $query->get()->map(function ($row) {
                return [
                    'transaction_id' => $row->transaction_id,
                    'ums_transaction_id' => $row->ums_transaction_id,

                    'voucher_type' => $row->voucher_type,
                    'emp_name' => $row->emp_name,
                    'transaction_date' => Carbon::parse($row->transaction_date)->format('j-M-Y'),
                    'entry_date' => Carbon::parse($row->entry_date)->format('j-M-Y'),
                    'print' => '<a href="' . route('transaction-show', $row->transaction_id) . '" target="_blank" class="btn btn-sm btn-primary">
                               View
                            </a>'
                ];
            });

            return response()->json([
                'draw' => intval($request->draw),
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $filteredRecords,
                'data' => $data
            ]);
        }

        return view('accounts.finance.manual_transaction.transaction_all_cms');
    }

    public function show($transactionId)
    {
        $transactionDetails = DB::table('transactions_detail')
            ->leftJoin('faculties', 'transactions_detail.faculty_id', '=', 'faculties.faculty_id')
            ->leftJoin('departments', 'departments.department_id', '=', 'transactions_detail.department_id')
            ->leftJoin('detail_chart_of_accounts', 'detail_chart_of_accounts.detail_account_id', '=', 'transactions_detail.detail_account_id')
            ->leftJoin('students_enrollment', 'students_enrollment.student_id', '=', 'transactions_detail.student_id')
            ->leftJoin('item_detail', 'item_detail.item_id', '=', 'transactions_detail.item_id')
            ->leftJoin('withholding_tax_rate', 'withholding_tax_rate.withholding_tax_id', '=', 'transactions_detail.withholding_tax_id')

            // ->leftJoin('employees as e', 'td.EMP_ID', '=', 'e.EMP_ID')
            ->select(
                'transactions_detail.*',
                'faculties.FACULTY_SHORT_NAME',
                'departments.DEPARTMENT_NAME',
                'students_enrollment.STUDENT_NAME',
                'detail_chart_of_accounts.detail_account_title',
                'item_detail.item_detail_name',
                'withholding_tax_rate.tax_payment_category'
                // 'e.EMP_NAME'
            )
            ->where('transactions_detail.TRANSACTION_ID', $transactionId)
            ->get();

        $transaction = DB::table('transactions')->where('transaction_id', $transactionId)->first();
        // dd($transactionDetails);

        return view('accounts.finance.manual_transaction.detail', compact('transactionDetails', 'transaction'));
    }

    public function store_manual(Request $request)
    {
        // dd($request->t_type);

        $rules = [
            'value_date' => 'required|date',
            'posting_date' => 'required|date',
            'assign_company' => 'required|string',
            'assign_payment_mode' => 'required|string',
            'items.*.sub_gl_acc_code' => 'required|string',
            't_type' => 'required|string',
            'items.*.credit_amount' => 'nullable|numeric|min:0',
            'items.*.debit_amount' => 'nullable|numeric|min:0',
            'items.*.description' => 'required',
            'pay_to' => $request->t_type === 'BR' ? 'nullable' : 'required',

        ];

        $all_document = $request->all_documents;
        // dd($all_document);
        //   dd(isset($request->vendor_id) ? $request->vendor_id:$request->emp_id);
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {

            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first()
            ]);
        }

        $total_debit = 0;
        $total_credit = 0;

        $project_credit_distriution = [];
        // dd($request->voucher);  
        foreach ($request->items as $key => $value) {
            # code...

            $total_debit += isset($value['debit_amount']) ? $value['debit_amount'] : 0;
            $total_credit += isset($value['credit_amount']) ? $value['credit_amount'] : 0;



        }

        // dd($ttal_debit);

        if ($total_debit != $total_credit) {
            return response()->json([
                'status' => false,
                'message' => 'CREDIT AND DEBIT IS NOT BALANCED'
            ]);
        }
        // dd(1);
        try {
            DB::beginTransaction();

            $transaction = [];
            $transaction_details = [];

            $transaction_id = DB::table('transactions')->max('transaction_id');

            if ($transaction_id == null) {
                $transaction_id = 1;
            } else {
                $transaction_id = $transaction_id + 1;
            }
            // $ums_transaction_id = DB::table('transactions')->max('ums_transaction_id');
            // $split = explode('-', $ums_transaction_id);

            // $id = $ums_transaction_id != null ? $split[1] + 1 : 1;
            // $ums_transaction_id = 'JV-' . $id;
            $value = DB::table('transactions')
                ->select(DB::raw('MAX(TO_NUMBER(UMS_TRANSACTION_ID)) as UMS_TRANSACTION_ID'))
                ->value('UMS_TRANSACTION_ID');

            $voucher_type = '';
            if ($request->t_type == 'BR') {
                $voucher_type = 'BR';
            } else if ($request->t_type == 'JV' || $request->t_type == 'VI') {
                $voucher_type = 'JV';
            } else {
                $voucher_type = 'BP';

            }

            // dd(1);
            // $ums_transaction_id = 
            $ums_transaction_id = $value + 1;
            // $ums_transaction_id = $request->jv_no;
            $filename1 = null;
            if ($request->hasFile('fbr_docs')) {
                $file = $request->file('fbr_docs');

                $ext = $file->getClientOriginalExtension();
                $filename1 = time() . '.' . $ext;

                $file->move(public_path() . '/vendor/invoice/', $filename1);
            }
            $docs = [];
            if (isset($all_document)) {


                foreach ($all_document as $key => $value) {
                    // Check if the current key exists in the uploaded files array
                    if ($request->hasFile('all_documents.' . $key)) {
                        $file = $request->file('all_documents.' . $key); // Access the specific file

                        // Debugging output for $file


                        // Get the file extension
                        $ext = $file->getClientOriginalExtension();
                        $filename = time() . '-' . $key . '.' . $ext; // Name the file with time and key for uniqueness
                        $docs[] = $filename;
                        // Move the file to the desired directory
                        $file->move(public_path() . '/bank_payment/docs/', $filename);

                        // If you want to store the filename in the database or further process it, do it here.
                    }
                }
            }
            //    dd($request->items);
            foreach ($request->items as $index => $item) {
                // dd($request->items);
                $project_code = DB::table('acc_institute')->where('institute_code', '=', $item['institute_id'])->pluck('project_code')->first();

                // dd($project_code);
                $project_id = DB::table('acc_operating_units')->where('project_code', '=', $project_code)->pluck('old_project_id')->first();
                //    dd($project_id);
                $voucher_type_serial = DB::table('transactions')->where('voucher_type', $voucher_type)
                    ->where('project_id', $project_id)
                    ->max('voucher_type_sno');

                // Use project_id as the key in the $transaction array
                $projectKey = intval($project_id);
                $v_voucher_type_sno = 0;

                // Check if the project_id already exists in the $transaction array
                if (isset($transaction[$projectKey])) {


                } else {


                    $transaction_id = $transaction_id + 1;

                    $voucher_type_serial = $voucher_type_serial + 1;

                    $transaction[$projectKey] = [
                        'transaction_id' => $transaction_id,
                        'company_code' => $request->assign_company,
                        'ums_transaction_id' => $ums_transaction_id,
                        't_type' => $request->t_type,
                        'transaction_date' => date('Y-m-d', strtotime($request->value_date)),
                        'project_id' => $project_id,
                        'voucher_type' => $voucher_type,
                        'voucher_type_sno' => $voucher_type_serial,
                        'transaction_narration' => $item['description'],
                        'entry_user' => auth()->id(),
                        'entry_date' => date('Y-m-d', strtotime($request->posting_date)),
                        'entry_time' => now()->format('H:i'),
                        'ledger_type' => 'Normal',
                        'payment_mode' => $request->assign_payment_mode,
                        'beneficiary_id' => isset($request->vendor_id) ? $request->vendor_id : $request->emp_id,


                    ];
                }

                // Add the transaction data to the $transaction array using project_id as the key


                $result = DB::table('transactions')
                    ->select(DB::raw('COALESCE(MAX(voucher_type_sno), 0) + 1 as v_voucher_type_sno'))
                    ->where('voucher_type', $transaction[$projectKey]['voucher_type'])
                    ->where('project_id', $transaction[$projectKey]['project_id'])
                    ->first();

                $transaction[$projectKey]['voucher_type_sno'] = $result->v_voucher_type_sno;
            }

            $transaction = array_values($transaction);
            // dd( $transaction);
            foreach ($transaction as $key => $value) {

                DB::table('transactions')->insert($value);
            }

            $acc_transaction = [
                'transaction_id' => $ums_transaction_id,
                'voucher_type' => $request->t_type == 'VI' ? 'INV' : $voucher_type,
                'entry_user' => auth()->id(),
                'entry_date' => date('Y-m-d'),
                'entry_time' => now()->format('H:i'),
                'ledger_type' => 'Normal',
                'beneficiary_id' => isset($request->vendor_id) ? $request->vendor_id : $request->emp_id,
                'created_by' => auth()->id(),
                'company_code' => $request->assign_company,
                'transaction_date' => date('Y-m-d', strtotime($request->value_date)),
                'docs' => $filename1,
                'submit_type' => 'manual',
                'additional_docs' => json_encode($docs)

            ];
            DB::table('acc_transactions')->insert($acc_transaction);
            $acc_transaction_detail = [];
            foreach ($request->items as $index => $item) {

                $acc_transaction_detail[$index]['transaction_id'] = $ums_transaction_id;
                if (isset($request->ref_type) && $request->link == 'single') {

                    $acc_transaction_detail[$index][$request->ref_type . '_no'] = $request->ref_no ?? null;

                } else if ($request->link == 'multiple') {
                    $acc_transaction_detail[$index]['voucher_no'] = $item['ref_no'];

                }

                $acc_transaction_detail[$index]['project_code'] = DB::table('acc_institute')->where('institute_code', '=', $item['institute_id'])->pluck('project_code')->first() ?? null;
                $acc_transaction_detail[$index]['department_code'] = $item['department_id'] ?? null;
                $acc_transaction_detail[$index]['sub_gl_acc_code'] = $item['sub_gl_acc_code'] ?? null;
                $acc_transaction_detail[$index]['institute_code'] = $item['institute_id'] ?? null;
                $acc_transaction_detail[$index]['debit_amount'] = $item['debit_amount'] ?? null;
                $acc_transaction_detail[$index]['credit_amount'] = $item['credit_amount'] ?? null;
                $acc_transaction_detail[$index]['wht'] = $item['tax_rate'] ?? null;
                $acc_transaction_detail[$index]['remarks'] = $item['description'] ?? null;
            }
            // dd($transaction);
            foreach ($request->items as $k => $v) {
                // dd($request->items);
                $project_code = DB::table('acc_institute')->where('institute_code', '=', $v['institute_id'])->pluck('project_code')->first();

                $project_id = DB::table('acc_operating_units')->where('project_code', '=', $project_code)->pluck('old_project_id')->first();

                $filteredTransactions = array_filter($transaction, function ($transaction) use ($project_id) {
                    return $transaction['project_id'] == $project_id;
                });

                $transactionIds = array_column($filteredTransactions, 'transaction_id');

                $department_id = DB::table('acc_department')
                    ->where('department_code', '=', $v['department_id'])
                    ->pluck('old_departments_id1')
                    ->first();

                $ums_faculty_code = DB::table('acc_department')
                    ->where('department_code', $v['department_id'])
                    ->pluck('faculty_code')
                    ->first();

                $faculty_id = DB::table('acc_faculties')
                    ->join('faculties', 'faculties.faculty_id', '=', 'acc_faculties.old_faculty_id1')
                    ->where('acc_faculties.faculty_code', $ums_faculty_code)
                    ->pluck('faculties.faculty_id')
                    ->first();

                $account_id = DB::table('acc_sub_gl_accounts')
                    ->join('detail_chart_of_accounts', 'detail_chart_of_accounts.detail_account_id', '=', 'acc_sub_gl_accounts.old_gl_id1')
                    ->where('acc_sub_gl_accounts.sub_gl_acc_code', '=', $v['sub_gl_acc_code'])
                    ->pluck('detail_chart_of_accounts.detail_account_id')
                    ->first();


                $sub_gl = intval($account_id) ? intval($account_id) : intval($v['sub_gl_acc_code']);
                //  dd($sub_gl);

                $transaction_details[$k] = [
                    'transaction_id' => reset($transactionIds),
                    'DR' => $v['debit_amount'] ? intval($v['debit_amount']) : null,
                    'CR' => $v['credit_amount'] ? intval($v['credit_amount']) : null,
                    'DETAIL_NARRATION' => $v['description'],
                    'DEPARTMENT_ID' => intval($department_id) ?? null,
                    'FACULTY_ID' => intval($faculty_id) ?? null,
                    'DETAIL_ACCOUNT_ID' => $sub_gl,
                    'WITHHOLDING_TAX_ID' => intval($v['old_wtr_id']) > 0 ? intval($v['old_wtr_id']) : null,
                    'EMP_ID' => isset($request->vendor_id) ? $request->vendor_id : $request->emp_id,
                    'PAY_TO' => $request->pay_to,
                    'TRANSACTION_TYPE' => 'unclear',
                    'ITEM_ID' => $v['item_id'] ?? null,
                    'QUANTITY' => $v['quantity'] ?? null,
                    'DELIVERY_DATE' => isset($v['delivery_date']) ? date('Y-m-d', strtotime($v['delivery_date'])) : null,
                    'INVOICE_NO' => isset($v['invoice']) ? $v['invoice'] : null,
                    'INVOICE_DATE' => isset($v['invoice_date']) ? date('Y-m-d', strtotime($v['invoice_date'])) : null,

                ];
            }

            // dd($transaction_details);
            $max = DB::table('signing')->where('form_type', $request->t_type == 'BPV' ? 'bpv' : strtolower($request->t_type))->max('step');
            $id = DB::table('signing_form')->max('id');
            for ($i = 0; $i < $max; $i++) {
                DB::table('signing_form')->insert(
                    [
                        'id' => $id + $i + 1,
                        'form_type' => $request->t_type == 'BPV' ? 'bpv' : strtolower($request->t_type),
                        'form_no' => $ums_transaction_id,
                        'step' => $i + 1,
                        'status' => $i == 0 ? 'pending' : 'wait',
                        'created_at' => date('Y-m-d'),
                        'updated_at' => date('Y-m-d'),
                    ]
                );
            }
            foreach ($transaction_details as $k => $v) {
                DB::table('transactions_detail')->insert($v);
            }
            foreach ($acc_transaction_detail as $k => $v) {
                DB::table('acc_transactions_detail')->insert($v);
            }
            DB::commit();
            return response()->json([
                'status' => true,
                'id' => $ums_transaction_id,
                'message' => 'Successfully Manual Voucher Created'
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

    public function BankReceiptVoucherPdf($id)
    {


        $transacton = DB::table('acc_transactions')
            ->leftJoin('acc_companies', 'acc_companies.company_code', '=', 'acc_transactions.company_code')
            ->select('acc_transactions.*', 'acc_companies.company_name')
            ->where('acc_transactions.transaction_id', $id)
            ->first();
        // dd($transacton);
        $transacton->cms_ids = DB::table('transactions')->where('ums_transaction_id', $id)->get()->toArray();
        // dd($transacton);
        $transactionIds = [];

        // Loop through the data array to extract transaction IDs
        foreach ($transacton->cms_ids as $item) {
            if (isset($item->transaction_id)) {
                $transactionIds[] = $item->transaction_id;
            }
        }
        $transacton->cms_ids = $transactionIds;
        $beneficiary_name = '';
        $beneficiary_name = DB::table('acc_vendor_profile')->where('id', $transacton->beneficiary_id)->pluck('vendor_company_name')->first();
        $pay_to = DB::table('transactions')
            ->join('transactions_detail', 'transactions_detail.transaction_id', '=', 'transactions.transaction_id')
            ->where('ums_transaction_id', $id)
            ->pluck('pay_to')->first();
        $voucher_type_sno = DB::table('transactions')
            ->where('ums_transaction_id', $id)
            ->pluck('voucher_type_sno')->first();

        if (!isset($beneficiary_name)) {
            $beneficiary_name = DB::table('employees')->where('emp_id', $transacton->beneficiary_id)->pluck('emp_name')->first();

        }
        $beneficiary_name .= '(' . $transacton->beneficiary_id . ')';
        $transacton->beneficiary_name = $beneficiary_name;
        $transacton->pay_to = $pay_to;
        $transacton->voucher_type_sno = $voucher_type_sno;

        $transacton_detail = DB::table('acc_transactions_detail')
            ->join('acc_transactions', 'acc_transactions.transaction_id', 'acc_transactions_detail.transaction_id')
            ->leftjoin('acc_sub_gl_accounts', 'acc_sub_gl_accounts.sub_gl_acc_code', '=', 'acc_transactions_detail.sub_gl_acc_code')
            ->leftjoin('acc_vendor_profile', 'acc_vendor_profile.id', '=', 'acc_transactions_detail.sub_gl_acc_code')
            ->where('acc_transactions.transaction_id', $id)
            ->select('acc_transactions_detail.*', 'acc_sub_gl_accounts.sub_gl_acc', 'acc_vendor_profile.vendor_company_name')
            ->orderBy('acc_transactions_detail.id', 'asc')
            ->get();
        // 302001
        // dd($transacton_detail);
        $bank_receipt = 0;
        foreach ($transacton_detail as $key => $value) {
            $group = DB::table('acc_sub_gl_accounts')
                ->join('acc_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                ->where('acc_sub_gl_accounts.sub_gl_acc_code', $value->sub_gl_acc_code)
                ->pluck('group_acc_is_bs')
                ->first();
            $input = isset($gl) ? $gl : $value->sub_gl_acc_code;
            //    dd(($transacton));
            $gl_acc = DB::table('acc_sub_gl_accounts')
                ->join('acc_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                ->where('acc_sub_gl_accounts.sub_gl_acc_code', $value->sub_gl_acc_code)
                ->pluck('acc_sub_gl_accounts.gl_acc')
                ->first();
            if ($gl_acc == '25013') {
                $value->wht = 0;

            }
            if ($transacton->form_type == 'student_refund') {
                $input = DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $value->sub_gl_acc_code)->pluck('old_gl_id1')->first();
                $data = DB::table('transactions_detail')
                    ->join('transactions', 'transactions.transaction_id', '=', 'transactions_detail.transaction_id')
                    ->where('transactions.ums_transaction_id', $id)
                    ->where('transactions_detail.detail_account_id', (int) $input)
                    ->where('transactions_detail.student_id', $value->student_id)
                    // // ->where('transactions_detail.detail_narration', 'like', '%' . $value->remarks . '%') // Adjusted for partial matches
                    // ->where(function ($query) use ($value) {
                    //     $debitAmount = $value->debit_amount;
                    //     if ($debitAmount === 0) {
                    //         $query->whereNull('transactions_detail.dr')->orWhere('transactions_detail.dr', 0);
                    //     } else {
                    //         $query->where('transactions_detail.dr', $debitAmount);
                    //     }
                    // })
                    // ->where(function ($query) use ($value): void {
                    //     $creditAmount = floatval($value->credit_amount);
                    //     if ($creditAmount === 0) {
                    //         $query->whereNull('transactions_detail.cr')->orWhere('transactions_detail.cr', 0);
                    //     } else {
                    //         $query->where('transactions_detail.cr', $creditAmount);
                    //     }
                    // })
                    ->select(
                        DB::raw('ROWIDTOCHAR(transactions_detail.ROWID) as cms_id'),
                        'transactions_detail.withholding_tax_id',
                        'transactions_detail.transaction_id as trans_cms_id',
                        'transactions_detail.pay_to'
                    )

                    ->first();
                // dd($data);

                $value->pay_to = $data;
            }
            if ($group == 302001) {
                // dd( $group);

                // dd($value->credit_amount);
                $bank_receipt += $value->credit_amount;
            }
            # code...
        }


        foreach ($transacton_detail as $td) {
            $depart = '';
            if (isset($td->department_code)) {
                $depart = DB::table('acc_department')->where('department_code', $td->department_code)->select('department_name', 'faculty_name', 'faculty_code')->first();
                $td->department_name = $depart->department_name;
                $td->faculty_name = $depart->faculty_name;
                $td->faculty_code = $depart->faculty_code;

            }
        }

        $transacton->emp_id = $transacton->created_by;
        $dateString1 = $transacton->transaction_date;
        $date1 = Carbon::createFromFormat('Y-m-d H:i:s', $dateString1);

        $transacton->created_date = isset($transacton->created_at) ? $date1->format('j-M-Y') : null;
        // dd( $transacton->created_at);
        $transacton->emp_name = DB::table('employees')->where('emp_id', $transacton->created_by)->pluck('emp_name')->first();
        // dd( $transacton->created_by );
        $uniqueSigningSteps = DB::table('signing')
            ->select('step', DB::raw('MAX(id) as id'), DB::raw('MAX(form_type) as form_type'), DB::raw('MAX(sign_name) as sign_name')) // Adjust columns as necessary
            ->where('form_type', '=', 'br')
            ->groupBy('step')
            ->orderBy('step', 'asc')
            ->get();

        // $ids =  explode('-',$transacton->transaction_id);
        // dd($id);

        try {

            foreach ($uniqueSigningSteps as $step) {
                $status = DB::table('signing_form')
                    ->where('form_type', 'br')
                    ->where('form_no', $transacton->transaction_id)
                    ->where('step', $step->step)
                    ->first();

                if (!$status) {
                    $step->image = null;
                    $step->emp_name = null;
                    $step->status = 'No Record Found';
                    $step->updated_at = null;
                    continue;
                }

                if ($status->status != 'approved') {
                    $step->image = null;
                    $step->emp_name = null;
                    $step->status = $status->status;
                    $step->updated_at = null;
                } else {
                    $statusWithEmployee = DB::table('signing_form')
                        ->join('employees', 'employees.emp_id', '=', 'signing_form.sign_by')
                        ->select('signing_form.*', 'employees.emp_name')
                        ->where('form_type', 'br')
                        ->where('form_no', $transacton->transaction_id)
                        ->where('step', $step->step)
                        ->first();

                    if (!$statusWithEmployee) {
                        $step->emp_name = null;
                        $step->status = $status->status;
                        $step->updated_at = null;
                        continue;
                    }

                    $step->emp_name = $statusWithEmployee->emp_name ?? null;
                    $step->status = $statusWithEmployee->status ?? null;

                    $step->updated_at = $statusWithEmployee->updated_at
                        ? Carbon::parse($statusWithEmployee->updated_at)->format('j-M-Y')
                        : null;

                    $step->created_at = $statusWithEmployee->created_at
                        ? Carbon::parse($statusWithEmployee->created_at)->format('j-M-Y')
                        : null;
                }
            }
        } catch (\Exception $e) {
            \Log::error('Error processing signing steps: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['error' => 'An unexpected error occurred while processing signing steps. Please try again later.'], 500);
        }
        // dd($uniqueSigningSteps);

        $data = [
            'bpv' => $transacton_detail,
            'id' => $id,
            'trans' => $transacton,
            'signing' => $uniqueSigningSteps,
            'bank_receipt' => $bank_receipt ?? null

        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.templates.bank_receipt_voucher_pdf', $data)->setPaper('a4', 'potrait');

        return $pdf->stream('bank-payment-voucehr.pdf');
    }
    public function transaction_delete($id)
    {
        $check = DB::table('acc_transactions_detail')->where('voucher_no', $id)->first();
        $type = DB::table('acc_transactions')->where('transaction_id', $id)->pluck('voucher_type')->first();
        if ($type == 'BP') {
            $approval_check = DB::table('signing_form')
                ->where('form_type', 'bpv')
                ->where('form_no', $id)
                ->where('status', 'approved')
                ->where('step', 3)
                ->first();
            if (isset($approval_check)) {


                return response()->json([
                    'status' => false,
                    'msg' => 'You cannot delete voucher because it has been approved by Audit'

                ]);
            }

        }


        // dd($check);

        if (isset($check)) {
            $bpv = DB::table('acc_transactions')->where('transaction_id', $check->transaction_id)->first();

            return response()->json([
                'status' => false,
                'msg' => 'The bank payment of this voucher is already created'

            ]);
        } else {
            try {
                DB::beginTransaction();
                $check = DB::table('accounts_log')->insert([
                    'ID' => DB::table('accounts_log')->max('id') + 1,
                    'action_by' => auth()->user()->emp_id,
                    'type' => $type,
                    'no' => $id,
                    'created_at' => date('y-m-d'),
                    'updated_at' => date('y-m-d'),
                    'action' => 'delete',

                ]);
                $ums_t = DB::table('acc_transactions')->where('transaction_id', $id)->delete();
                $ums_t_d = DB::table('acc_transactions_detail')->where('transaction_id', $id)->delete();
                // dd( $ums_t_d );
                // dd($cms_t_delete);

                $cms_t = DB::table('transactions')->where('ums_transaction_id', $id)->get();
                $signing = DB::table('signing_form')->where('form_type', 'bpv')->where('form_no', $id)->delete();
                foreach ($cms_t as $key => $value) {
                    # code...
                    $cms_t_d = DB::table('transactions_detail')->where('transaction_id', $value->transaction_id)->delete();
                    // dd( $cms_t_d );

                }
                $cms_t_delete = DB::table('transactions')->where('ums_transaction_id', $id)->delete();

                DB::commit();
                return response()->json([
                    'status' => true,
                    'msg' => 'Successfully   Voucher No: ' . $id . ' Deleted'
                ]);

            } catch (\Exception $e) {
                DB::rollBack();
                $error = [
                    'msg' => 'Unexpected Exception'
                ];

                return response()->json([
                    'status' => false,
                    'msg' => $e->getMessage()
                ]);
            }

        }
    }


    public function documentRecieved()
    {
        $rapv = [];
        $list = [];

        $pcra = DB::table('petty_cash_reimbursement_advice')
            ->leftJoin('acc_transactions_detail', 'acc_transactions_detail.pcra_no', '=', 'petty_cash_reimbursement_advice.pcra_no')
            ->join('signing_form', 'signing_form.form_no', '=', 'petty_cash_reimbursement_advice.pcra_no')
            ->leftJoin('petty_cash_reimbursement_advice_items', 'petty_cash_reimbursement_advice.id', '=', 'petty_cash_reimbursement_advice_items.pcra_id')
            ->where('petty_cash_reimbursement_advice.is_active', '=', 1)
            ->where('signing_form.form_type', '=', 'pcra')
            ->where('signing_form.step', '=', 2)
            ->where('signing_form.status', '=', 'approved')
            ->whereNull('acc_transactions_detail.pcra_no')
            ->select(
                'petty_cash_reimbursement_advice.pcra_no',
                DB::raw('SUM(petty_cash_reimbursement_advice_items.total_budget_amount) as total_budget_amount'),
                'signing_form.created_at as date',
                'petty_cash_reimbursement_advice.emp_id as beneficiary_id'
            )
            ->groupBy(
                'petty_cash_reimbursement_advice.pcra_no',
                'signing_form.created_at',
                'petty_cash_reimbursement_advice.emp_id'
            )
            ->orderBy('petty_cash_reimbursement_advice.pcra_no', 'asc')
            ->get();


        $rapv = DB::table('request_for_advance_payment')
            ->leftJoin('acc_transactions_detail', 'acc_transactions_detail.rapv_no', '=', 'request_for_advance_payment.rapv_no')
            ->leftJoin('request_for_advance_paymt_item', 'request_for_advance_payment.id', '=', 'request_for_advance_paymt_item.rapv_id')
            ->whereNull('acc_transactions_detail.rapv_no')
            ->select(
                'request_for_advance_payment.rapv_no',
                DB::raw('SUM(request_for_advance_paymt_item.total_purchase_price) as total_purchase_price'),
                'request_for_advance_payment.created_at',
                'request_for_advance_payment.vendor_id as beneficiary_id'
            )
            ->groupBy(
                'request_for_advance_payment.rapv_no',
                'request_for_advance_payment.created_at',
                'request_for_advance_payment.vendor_id'
            )
            ->orderBy('request_for_advance_payment.rapv_no', 'asc')
            ->get();

        // dd($rapv);

        $fa = DB::table('financial_advice')
            ->leftJoin('financial_advice_detail', 'financial_advice.id', '=', 'financial_advice_detail.fa_id')
            ->leftJoin('acc_transactions_detail', 'acc_transactions_detail.fa_no', '=', 'financial_advice.fa_no')
            ->whereNull('acc_transactions_detail.fa_no')
            ->where('financial_advice.bill_type', '=', null)
            ->where('financial_advice.type', '=', null)

            ->select(
                'financial_advice.fa_no',
                DB::raw('SUM(financial_advice_detail.total_purchase_amount) as total_purchase_amount'),
                'financial_advice.status',
                'financial_advice.remarks_by_fd',
                'financial_advice.created_at',
                'financial_advice.vendor_id as beneficiary_id'
            )
            ->groupBy(
                'financial_advice.fa_no',
                'financial_advice.status',
                'financial_advice.remarks_by_fd',
                'financial_advice.created_at',
                'financial_advice.vendor_id'
            )
            ->orderBy('financial_advice.fa_no', 'asc')
            ->get();
        // dd($fa);

        $fa2 = DB::table('financial_advice')
            ->leftJoin('financial_advice_detail', 'financial_advice.id', '=', 'financial_advice_detail.fa_id')
            ->leftJoin('acc_transactions_detail', 'acc_transactions_detail.fa_no', '=', 'financial_advice.fa_no')
            ->leftjoin('signing_form', 'signing_form.form_no', '=', 'financial_advice.fa_no')

            ->whereNull('acc_transactions_detail.fa_no')
            ->where('financial_advice.bill_type', '=', 1)

            ->select(
                'financial_advice.fa_no',
                DB::raw('SUM(financial_advice_detail.total_purchase_amount) as total_purchase_amount'),
                'financial_advice.status',
                'financial_advice.remarks_by_fd',
                'financial_advice.created_at',
                'financial_advice.vendor_id as beneficiary_id'
            )
            ->groupBy(
                'financial_advice.fa_no',
                'financial_advice.status',
                'financial_advice.remarks_by_fd',
                'financial_advice.created_at',
                'financial_advice.vendor_id'
            )
            ->orderBy('financial_advice.fa_no', 'asc')
            ->get();
        // dd($fa2);

        $fa3 = DB::table('financial_advice AS fa')
            // ->select('fa.fa_no')
            ->leftJoin('acc_transactions_detail', 'acc_transactions_detail.fa_no', '=', 'fa.fa_no')

            ->join('signing_form AS sf', 'sf.form_no', '=', 'fa.fa_no')
            ->where('fa.bill_type', '=', 2)
            ->whereNull('acc_transactions_detail.fa_no')

            ->where('sf.form_type', '=', 'fa')
            ->where('sf.step', '=', 3)

            ->where('sf.status', '=', 'approved')
            ->distinct()
            ->get();


        $fa4 = DB::table('financial_advice AS fa')
            // ->select('fa.fa_no')
            ->leftJoin('acc_transactions_detail', 'acc_transactions_detail.fa_no', '=', 'fa.fa_no')

            ->join('signing_form AS sf', 'sf.form_no', '=', 'fa.fa_no')
            ->where('fa.bill_type', '=', 3)
            ->whereNull('acc_transactions_detail.fa_no')

            ->where('sf.form_type', '=', 'fa')
            ->where('sf.step', '=', 1)

            ->where('sf.status', '=', 'approved')
            ->distinct()
            ->get();
        // dd($fa3);


        foreach ($pcra as $key => $value) {
            $list[] = [
                'no' => $value->pcra_no,
                'type' => 'PETTY CASH REIMBURSEMENT ADVICE',
                'print' => 'pcra',
                'recieved_date' => Carbon::createFromFormat('Y-m-d H:i:s', $value->date)->format('j-M-Y'),
                'beneficiary' => DB::table('employees')->where('emp_id', $value->beneficiary_id)->pluck('emp_name')->first(),
                'total_amount' => $value->total_budget_amount,
                'edit' => 0
            ];
        }


        foreach ($rapv as $key => $value) {
            $list[] = [
                'no' => $value->rapv_no,
                'type' => 'REQUEST FOR ADVANCE PAYMENT',
                'print' => 'rapv',
                'recieved_date' => Carbon::createFromFormat('Y-m-d H:i:s', $value->created_at)->format('j-M-Y'),
                'beneficiary' => DB::table('acc_vendor_profile')->where('id', $value->beneficiary_id)->pluck('vendor_company_name')->first(),
                'total_amount' => $value->total_purchase_price,
                'edit' => 0

            ];
        }


        foreach ($fa as $key => $value) {
            $list[] = [
                'no' => $value->fa_no,
                'type' => 'FINANCIAL ADVICE',
                'print' => 'fa',
                'status' => $value->status,
                'remarks' => $value->remarks_by_fd,
                'recieved_date' => Carbon::createFromFormat('Y-m-d H:i:s', $value->created_at)->format('j-M-Y'),
                'beneficiary' => DB::table('acc_vendor_profile')->where('id', $value->beneficiary_id)->pluck('vendor_company_name')->first(),
                'total_amount' => $value->total_purchase_amount,
                'edit' => 0

            ];
        }
        foreach ($fa2 as $key => $value) {
            $list[] = [
                'no' => $value->fa_no,
                'type' => 'FINANCIAL ADVICE UTILITY',
                'print' => 'fa',
                'status' => $value->status,
                'remarks' => $value->remarks_by_fd,
                'recieved_date' => Carbon::createFromFormat('Y-m-d H:i:s', $value->created_at)->format('j-M-Y'),
                'beneficiary' => DB::table('acc_vendor_profile')->where('id', $value->beneficiary_id)->pluck('vendor_company_name')->first(),
                'total_amount' => $value->total_purchase_amount,
                'edit' => 1

            ];
        }
        foreach ($fa3 as $key => $value) {
            $list[] = [
                'no' => $value->form_no,
                'type' => 'FINANCIAL ADVICE MANUAL',
                'print' => 'fa',
                'status' => $value->status,
                'remarks' => $value->remarks_by_fd,
                'recieved_date' => Carbon::createFromFormat('Y-m-d H:i:s', $value->created_at)->format('j-M-Y'),
                'beneficiary' => DB::table('acc_vendor_profile')->where('id', $value->vendor_id)->pluck('vendor_company_name')->first(),
                'total_amount' => $value->total_of_total_purchase_amount,
                'edit' => 1

            ];
        }

        foreach ($fa4 as $key => $value) {
            $list[] = [
                'no' => $value->form_no,
                'type' => 'FINANCIAL ADVICE MANUAL',
                'print' => 'fa',
                'status' => $value->status,
                'remarks' => $value->remarks_by_fd,
                'recieved_date' => Carbon::createFromFormat('Y-m-d H:i:s', $value->created_at)->format('j-M-Y'),
                'beneficiary' => DB::table('acc_vendor_profile')->where('id', $value->vendor_id)->pluck('vendor_company_name')->first(),
                'total_amount' => $value->total_of_total_purchase_amount,
                'edit' => 1

            ];
        }
        //   dd($list);

        return view('accounts.finance.manual_transaction.pending_document', compact('list'));

    }





    public function manualFinancialAdvice()
    {

        $vendor = DB::select('SELECT id,assign_company, owner_name, owner_cnic_number, vendor_company_name, vendor_type_code, ntn_number FROM acc_vendor_profile WHERE status = ?', ['Active']);
        $institute = DB::select('SELECT company_code, institute_code, institute_name, project_code,faculty_code FROM acc_institute');
        $itemsListing = DB::table('acc_items as i')
            ->join('acc_sub_gl_accounts as sub_gl', 'i.SUB_GL_ACC_CODE', '=', 'sub_gl.SUB_GL_ACC_CODE')
            ->select('i.item_code', 'i.status', 'i.item', 'i.manual_fa_flag', 'sub_gl.gl_acc', 'i.assign_company', 'i.measurement_of_unit_code', 'i.sub_gl_acc_code', 'sub_gl.sub_gl_acc')
            ->where('i.status', 'Active')
            ->where('i.manual_fa_flag', 'Y')
            ->get()->toArray();
        $institute_department_list = DB::table('acc_institute as i')
            ->select('i.company_code', 'i.institute_code', 'i.institute_name', 'd.department_code', 'd.department_name')
            ->leftJoin('acc_department as d', 'i.faculty_code', '=', 'd.faculty_code')
            ->get();


        $fa_no = DB::table('financial_advice')->max('fa_no');
        $fa_no = $fa_no + 1;

        $itemswtr = DB::table('acc_items as i')
            ->select(
                'i.ID as item_id',
                'i.ASSIGN_COMPANY as item_assign_company',
                'i.SUB_GL_ACC_CODE as item_sub_gl_acc_code',
                'i.HEAD_OF_ITEM_CODE as item_head_of_item_code',
                'i.HEAD_OF_ITEM_TYPE_CODE as item_head_of_item_type_code',
                'i.GROUP_OF_ITEM_CODE as item_group_of_item_code',
                'i.ITEM_CODE as item_code',
                'i.ITEM as item_name',
                'i.STATUS as item_status',
                'i.CREATED_BY as item_created_by',
                'i.UPDATED_BY as item_updated_by',
                'i.CREATED_AT as item_created_at',
                'i.UPDATED_AT as item_updated_at',
                'i.MEASUREMENT_OF_UNIT_CODE as item_measurement_of_unit_code',
                'i.CMS_ITEM_ID as item_cms_item_id',

                'awtd.ID as tr_detail_id',
                'awtd.ACC_WTR_ID as tr_detail_acc_wtr_id',
                'awtd.OLD_WTR_ID as tr_detail_old_wtr_id',
                'awtd.SUB_GL_ACC_CODE as tr_detail_sub_gl_acc_code',
                'awtd.TAX_YEAR as tr_detail_tax_year',
                'awtd.TAX_ITEM as tr_detail_tax_item',
                'awtd.VENDOR_TYPE_CODE as tr_detail_vendor_type_code',
                'awtd.TAX_PAYER_STATUS_CODE as tr_detail_tax_payer_status_code',
                'awtd.TAX_NATURE_CODE as tr_detail_tax_nature_code',
                'awtd.TAX_SECTION_CODE as tr_detail_tax_section_code',
                'awtd.TAX_CODE as tr_detail_tax_code',
                'awtd.TAX_RATE as tr_detail_tax_rate',
                'awtd.CREATED_AT as tr_detail_created_at',
                'awtd.UPDATED_AT as tr_detail_updated_at',
                'awtd.STATUS as tr_detail_status',
                'awtd.TAX_ID as tr_detail_tax_id',
                'awtd.HEAD_OF_TAX_SECTION as tr_detail_head_of_tax_section',
                'awtd.UPDATED_BY as tr_detail_updated_by',

                'awtr.ID as tax_rate_id',
                'awtr.POSTING_DATE as tax_rate_posting_date',
                'awtr.COMPANY_CODE as tax_rate_company_code',
                'awtr.HEAD_OF_TAXATION_CODE as tax_rate_head_of_taxation_code',
                'awtr.TYPE_OF_TAXATION_CODE as tax_rate_type_of_taxation_code',
                'awtr.CREATED_BY as tax_rate_created_by',
                'awtr.UPDATED_BY as tax_rate_updated_by',
                'awtr.CREATED_AT as tax_rate_created_at',
                'awtr.UPDATED_AT as tax_rate_updated_at',
                'awtr.STATUS as tax_rate_status',
                'awtr.TYPE as tax_rate_type',
                'awtr.FINANCIAL_YEAR as tax_rate_financial_year'
            )
            ->join('acc_withholding_tr_detail as awtd', 'awtd.SUB_GL_ACC_CODE', '=', 'i.SUB_GL_ACC_CODE')
            ->join('acc_withholding_tax_rate as awtr', 'awtd.acc_wtr_id', '=', 'awtr.id')
            ->where('awtd.status', 'Active')
            ->whereNotNull('awtd.tax_rate')
            ->get()
            ->toArray();



        $tax_rate_wtr = DB::table('acc_withholding_tax_rate as awtr')
            ->select(

                'awtr.ID as tax_rate_id',
                'awtr.POSTING_DATE as tax_rate_posting_date',
                'awtr.COMPANY_CODE as tax_rate_company_code',
                'awtr.HEAD_OF_TAXATION_CODE as tax_rate_head_of_taxation_code',
                'awtr.TYPE_OF_TAXATION_CODE as tax_rate_type_of_taxation_code',
                'awtr.CREATED_BY as tax_rate_created_by',
                'awtr.UPDATED_BY as tax_rate_updated_by',
                'awtr.CREATED_AT as tax_rate_created_at',
                'awtr.UPDATED_AT as tax_rate_updated_at',
                'awtr.STATUS as tax_rate_status',
                'awtr.TYPE as tax_rate_type',
                'awtr.FINANCIAL_YEAR as tax_rate_financial_year',

                'awtd.ID as tr_detail_id',
                'awtd.ACC_WTR_ID as tr_detail_acc_wtr_id',
                'awtd.OLD_WTR_ID as tr_detail_old_wtr_id',
                'awtd.SUB_GL_ACC_CODE as tr_detail_sub_gl_acc_code',
                'awtd.TAX_YEAR as tr_detail_tax_year',
                'awtd.TAX_ITEM as tr_detail_tax_item',
                'awtd.VENDOR_TYPE_CODE as tr_detail_vendor_type_code',
                'awtd.TAX_PAYER_STATUS_CODE as tr_detail_tax_payer_status_code',
                'awtd.TAX_NATURE_CODE as tr_detail_tax_nature_code',
                'awtd.TAX_SECTION_CODE as tr_detail_tax_section_code',
                'awtd.TAX_CODE as tr_detail_tax_code',
                'awtd.TAX_RATE as tr_detail_tax_rate',
                'awtd.CREATED_AT as tr_detail_created_at',
                'awtd.UPDATED_AT as tr_detail_updated_at',
                'awtd.STATUS as tr_detail_status',
                'awtd.TAX_ID as tr_detail_tax_id',
                'awtd.HEAD_OF_TAX_SECTION as tr_detail_head_of_tax_section',
                'awtd.UPDATED_BY as tr_detail_updated_by'

            )
            ->leftJoin('acc_withholding_tr_detail as awtd', 'awtd.acc_wtr_id', '=', 'awtr.id')
            ->where('awtd.status', 'Active')
            ->where('awtr.type', 'WTR')
            ->get()->toArray();

        $tax_rate_expense = DB::table('acc_withholding_tax_rate as awtr')
            ->select(

                'awtr.ID as tax_rate_id',
                'awtr.POSTING_DATE as tax_rate_posting_date',
                'awtr.COMPANY_CODE as tax_rate_company_code',
                'awtr.HEAD_OF_TAXATION_CODE as tax_rate_head_of_taxation_code',
                'awtr.TYPE_OF_TAXATION_CODE as tax_rate_type_of_taxation_code',
                'awtr.CREATED_BY as tax_rate_created_by',
                'awtr.UPDATED_BY as tax_rate_updated_by',
                'awtr.CREATED_AT as tax_rate_created_at',
                'awtr.UPDATED_AT as tax_rate_updated_at',
                'awtr.STATUS as tax_rate_status',
                'awtr.TYPE as tax_rate_type',
                'awtr.FINANCIAL_YEAR as tax_rate_financial_year',

                'awtd.ID as tr_detail_id',
                'awtd.ACC_WTR_ID as tr_detail_acc_wtr_id',
                'awtd.OLD_WTR_ID as tr_detail_old_wtr_id',
                'awtd.SUB_GL_ACC_CODE as tr_detail_sub_gl_acc_code',
                'awtd.TAX_YEAR as tr_detail_tax_year',
                'awtd.TAX_ITEM as tr_detail_tax_item',
                'awtd.VENDOR_TYPE_CODE as tr_detail_vendor_type_code',
                'awtd.TAX_PAYER_STATUS_CODE as tr_detail_tax_payer_status_code',
                'awtd.TAX_NATURE_CODE as tr_detail_tax_nature_code',
                'awtd.TAX_SECTION_CODE as tr_detail_tax_section_code',
                'awtd.TAX_CODE as tr_detail_tax_code',
                'awtd.TAX_RATE as tr_detail_tax_rate',
                'awtd.CREATED_AT as tr_detail_created_at',
                'awtd.UPDATED_AT as tr_detail_updated_at',
                'awtd.STATUS as tr_detail_status',
                'awtd.TAX_ID as tr_detail_tax_id',
                'awtd.HEAD_OF_TAX_SECTION as tr_detail_head_of_tax_section',
                'awtd.UPDATED_BY as tr_detail_updated_by'

            )
            ->leftJoin('acc_withholding_tr_detail as awtd', 'awtd.acc_wtr_id', '=', 'awtr.id')
            ->where('awtd.status', 'Active')
            ->where('awtr.type', 'Expense')
            ->get()->toArray();

        $activeWTRTaxpayerlist = DB::table('ACC_ACTIVETAXPAYERLIST_OFFBR_INCOMETAX as wtr')
            ->select('wtr.ID as wtr_id', 'wtr.SR_NO as wtr_srno', 'wtr.NTN as wtr_ntn')
            ->get()->toArray();
        $activeSRBTaxpayerlist = DB::table('ACC_SRB_ACTIVETAXPAYERLIST as srb')
            ->select('srb.ID as srb_id', 'srb.SR_NO as srb_srno', 'srb.NTN as srb_ntn')
            ->get()->toArray();

        //  dd($activeSRBTaxpayerlist); 

        $financialAdvice = DB::table('financial_advice as fa')
            ->leftJoin('acc_vendor_profile as vnd', 'fa.vendor_id', '=', 'vnd.id')
            // ->leftJoin('acc_gl_accounts as gl_code' , 'grn.gl_acc_code', '=', 'gl_code.gl_acc_code') 
            ->select('fa.*', 'vnd.vendor_company_name')
            ->orderBy('fa.id', 'DESC')
            // ->where('fa.status', 'Active')
            ->where('fa.created_by', Auth::user()->emp_id)
            ->get();

        $fa_category = DB::table('fa_category')->get();

        return view('accounts.finance.store.manual_financial_advice', compact('fa_category', 'activeSRBTaxpayerlist', 'activeWTRTaxpayerlist', 'tax_rate_wtr', 'tax_rate_expense', 'itemsListing', 'institute_department_list', 'vendor', 'fa_no', 'institute', 'financialAdvice'));
    }

    public function editManualFinancialAdvice($id)
    {
        $fa_no = $id;

        $vendor = DB::select('SELECT id,assign_company, owner_name, owner_cnic_number, vendor_company_name, vendor_type_code, ntn_number FROM acc_vendor_profile WHERE status = ?', ['Active']);
        $institute = DB::select('SELECT company_code, institute_code, institute_name, project_code,faculty_code FROM acc_institute');
        $itemsListing = DB::table('acc_items as i')
            ->join('acc_sub_gl_accounts as sub_gl', 'i.SUB_GL_ACC_CODE', '=', 'sub_gl.SUB_GL_ACC_CODE')
            ->select('i.item_code', 'i.status', 'i.item', 'i.manual_fa_flag', 'sub_gl.gl_acc', 'i.assign_company', 'i.measurement_of_unit_code', 'i.sub_gl_acc_code', 'sub_gl.sub_gl_acc')
            ->where('i.status', 'Active')
            ->where('i.manual_fa_flag', 'Y')
            ->get()->toArray();
        // dd($itemsListing);
        $institute_department_list = DB::table('acc_institute as i')
            ->select('i.company_code', 'i.institute_code', 'i.institute_name', 'd.department_code', 'd.department_name')
            ->leftJoin('acc_department as d', 'i.faculty_code', '=', 'd.faculty_code')
            ->get();

        $tax_rate_wtr = DB::table('acc_withholding_tax_rate as awtr')
            ->select(

                'awtr.ID as tax_rate_id',
                'awtr.POSTING_DATE as tax_rate_posting_date',
                'awtr.COMPANY_CODE as tax_rate_company_code',
                'awtr.HEAD_OF_TAXATION_CODE as tax_rate_head_of_taxation_code',
                'awtr.TYPE_OF_TAXATION_CODE as tax_rate_type_of_taxation_code',
                'awtr.CREATED_BY as tax_rate_created_by',
                'awtr.UPDATED_BY as tax_rate_updated_by',
                'awtr.CREATED_AT as tax_rate_created_at',
                'awtr.UPDATED_AT as tax_rate_updated_at',
                'awtr.STATUS as tax_rate_status',
                'awtr.TYPE as tax_rate_type',
                'awtr.FINANCIAL_YEAR as tax_rate_financial_year',

                'awtd.ID as tr_detail_id',
                'awtd.ACC_WTR_ID as tr_detail_acc_wtr_id',
                'awtd.OLD_WTR_ID as tr_detail_old_wtr_id',
                'awtd.SUB_GL_ACC_CODE as tr_detail_sub_gl_acc_code',
                'awtd.TAX_YEAR as tr_detail_tax_year',
                'awtd.TAX_ITEM as tr_detail_tax_item',
                'awtd.VENDOR_TYPE_CODE as tr_detail_vendor_type_code',
                'awtd.TAX_PAYER_STATUS_CODE as tr_detail_tax_payer_status_code',
                'awtd.TAX_NATURE_CODE as tr_detail_tax_nature_code',
                'awtd.TAX_SECTION_CODE as tr_detail_tax_section_code',
                'awtd.TAX_CODE as tr_detail_tax_code',
                'awtd.TAX_RATE as tr_detail_tax_rate',
                'awtd.CREATED_AT as tr_detail_created_at',
                'awtd.UPDATED_AT as tr_detail_updated_at',
                'awtd.STATUS as tr_detail_status',
                'awtd.TAX_ID as tr_detail_tax_id',
                'awtd.HEAD_OF_TAX_SECTION as tr_detail_head_of_tax_section',
                'awtd.UPDATED_BY as tr_detail_updated_by'

            )
            ->leftJoin('acc_withholding_tr_detail as awtd', 'awtd.acc_wtr_id', '=', 'awtr.id')
            ->where('awtd.status', 'Active')
            ->where('awtr.type', 'WTR')
            ->get()->toArray();

        $tax_rate_expense = DB::table('acc_withholding_tax_rate as awtr')
            ->select(

                'awtr.ID as tax_rate_id',
                'awtr.POSTING_DATE as tax_rate_posting_date',
                'awtr.COMPANY_CODE as tax_rate_company_code',
                'awtr.HEAD_OF_TAXATION_CODE as tax_rate_head_of_taxation_code',
                'awtr.TYPE_OF_TAXATION_CODE as tax_rate_type_of_taxation_code',
                'awtr.CREATED_BY as tax_rate_created_by',
                'awtr.UPDATED_BY as tax_rate_updated_by',
                'awtr.CREATED_AT as tax_rate_created_at',
                'awtr.UPDATED_AT as tax_rate_updated_at',
                'awtr.STATUS as tax_rate_status',
                'awtr.TYPE as tax_rate_type',
                'awtr.FINANCIAL_YEAR as tax_rate_financial_year',

                'awtd.ID as tr_detail_id',
                'awtd.ACC_WTR_ID as tr_detail_acc_wtr_id',
                'awtd.OLD_WTR_ID as tr_detail_old_wtr_id',
                'awtd.SUB_GL_ACC_CODE as tr_detail_sub_gl_acc_code',
                'awtd.TAX_YEAR as tr_detail_tax_year',
                'awtd.TAX_ITEM as tr_detail_tax_item',
                'awtd.VENDOR_TYPE_CODE as tr_detail_vendor_type_code',
                'awtd.TAX_PAYER_STATUS_CODE as tr_detail_tax_payer_status_code',
                'awtd.TAX_NATURE_CODE as tr_detail_tax_nature_code',
                'awtd.TAX_SECTION_CODE as tr_detail_tax_section_code',
                'awtd.TAX_CODE as tr_detail_tax_code',
                'awtd.TAX_RATE as tr_detail_tax_rate',
                'awtd.CREATED_AT as tr_detail_created_at',
                'awtd.UPDATED_AT as tr_detail_updated_at',
                'awtd.STATUS as tr_detail_status',
                'awtd.TAX_ID as tr_detail_tax_id',
                'awtd.HEAD_OF_TAX_SECTION as tr_detail_head_of_tax_section',
                'awtd.UPDATED_BY as tr_detail_updated_by'

            )
            ->leftJoin('acc_withholding_tr_detail as awtd', 'awtd.acc_wtr_id', '=', 'awtr.id')
            ->where('awtd.status', 'Active')
            ->where('awtr.type', 'Expense')
            ->get()->toArray();

        $activeWTRTaxpayerlist = DB::table('ACC_ACTIVETAXPAYERLIST_OFFBR_INCOMETAX as wtr')
            ->select('wtr.ID as wtr_id', 'wtr.SR_NO as wtr_srno', 'wtr.NTN as wtr_ntn')
            ->get()->toArray();
        $activeSRBTaxpayerlist = DB::table('ACC_SRB_ACTIVETAXPAYERLIST as srb')
            ->select('srb.ID as srb_id', 'srb.SR_NO as srb_srno', 'srb.NTN as srb_ntn')
            ->get()->toArray();

        //  dd($activeSRBTaxpayerlist); 

        $financialAdvice = DB::table('financial_advice as fa')
            ->leftJoin('acc_vendor_profile as vnd', 'fa.vendor_id', '=', 'vnd.id')
            // ->leftJoin('acc_gl_accounts as gl_code' , 'grn.gl_acc_code', '=', 'gl_code.gl_acc_code') 
            ->select('fa.*', 'vnd.vendor_company_name')
            ->orderBy('fa.id', 'DESC')
            ->where('fa.status', 'Active')
            ->get();



        $faEditData = DB::table('financial_advice as fa')
            ->leftJoin('acc_vendor_profile as avp', 'avp.id', '=', 'fa.vendor_id')
            ->leftJoin('acc_companies as ac', 'ac.company_code', '=', 'fa.company_code')
            ->leftJoin('employees as e', 'e.emp_id', '=', 'fa.created_by')
            ->select('fa.*', 'avp.vendor_company_name', 'ac.company_name', 'e.emp_name as created_emp_name')
            ->where('fa.fa_no', $fa_no)
            ->get();

        foreach ($faEditData as $key => $item) {
            $items = DB::table('financial_advice_detail as fad')
                ->select('fad.*', 'ac.department_name', 'ac_gl.gl_acc', 'i.institute_name')
                ->leftJoin('acc_department as ac', 'ac.department_code', 'fad.department_id')
                ->leftJoin('acc_gl_accounts as ac_gl', 'fad.gl_acc_code', 'ac_gl.gl_acc_code')
                ->leftJoin('acc_institute as i', 'i.institute_code', 'fad.institute_id')
                ->where('fad.fa_id', $item->id)
                ->get();

            $faEditData[$key]->items = $items->toArray();
        }
        $faEditData = $faEditData[0];
        // dd($faEditData);    

        $fa_category = DB::table('fa_category')->get();



        return view('accounts.finance.store.manual_financial_advice', compact('fa_category', 'activeSRBTaxpayerlist', 'activeWTRTaxpayerlist', 'tax_rate_wtr', 'tax_rate_expense', 'itemsListing', 'institute_department_list', 'vendor', 'institute', 'financialAdvice', 'faEditData'));
    }

    private function updateSigningSteps($oldBillType, $newBillType, $formNo)
    {
        $formType = 'fa';
        try {

            if ($oldBillType == 1 && $newBillType == 2) {
                $this->ensureStepsUpTo($formNo, $formType, 3);
            } elseif ($oldBillType == 1 && $newBillType == 3) {
                $this->ensureStepsUpTo($formNo, $formType, 1);
            } elseif ($oldBillType == 2 && $newBillType == 1) {
                $this->deleteSteps($formNo, $formType, [1, 2, 3]);
                // $this->ensureStepsUpTo($formNo, $formType, 3);
            } elseif ($oldBillType == 2 && $newBillType == 3) {
                $this->ensureStepsUpTo($formNo, $formType, 3);

                $this->deleteSteps($formNo, $formType, [2, 3]);
            } elseif ($oldBillType == 3 && $newBillType == 1) {
                $this->deleteSteps($formNo, $formType, [1]);
                // $this->ensureStepsUpTo($formNo, $formType, 3);
            } elseif ($oldBillType == 3 && $newBillType == 2) {
                $this->ensureStepsUpTo($formNo, $formType, 3);
            }

        } catch (Exception $e) {
            \Log::error('Error updating signing steps: ' . $e->getMessage());
            throw $e;
        }
    }

    private function ensureStepsUpTo($formNo, $formType, $maxStep)
    {
        $existingSteps = DB::table('signing_form')
            ->where('form_no', $formNo)
            ->where('form_type', $formType)
            ->pluck('step')
            ->toArray();

        for ($step = 1; $step <= $maxStep; $step++) {
            if (!in_array($step, $existingSteps)) {
                try {
                    $newId = DB::table('signing_form')->max('id') + 1;
                    DB::table('signing_form')->insert([
                        'id' => $newId,
                        'form_type' => $formType,
                        'form_no' => $formNo,
                        'step' => $step,
                        'status' => $step == 1 ? 'pending' : 'wait',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } catch (Exception $e) {
                    \Log::error("Error inserting step {$step} for form {$formNo}: " . $e->getMessage());
                    throw $e;
                }
                $existingSteps[] = $step;
            }
        }
    }

    private function deleteSteps($formNo, $formType, $steps)
    {
        try {
            DB::table('signing_form')
                ->where('form_no', $formNo)
                ->where('form_type', $formType)
                ->whereIn('step', $steps)
                ->delete();
        } catch (Exception $e) {
            \Log::error("Error deleting steps for form {$formNo}: " . $e->getMessage());
            throw $e;
        }
    }
    public function manualFinancialAdviceStore(Request $request)
    {
        // dd($request->files);
        try {

            $itemCodes = array_filter($request->input('items'), function ($items) {
                return !empty($items['item_code']);
            });

            $dptCode = array_filter($request->input('items'), function ($items) {
                return !empty($items['department_id']);
            });
            $invoiceNo = array_filter($request->input('items'), function ($items) {
                return !empty($items['invoice_no']);
            });
            $invoiceDate = array_filter($request->input('items'), function ($items) {
                return !empty($items['invoice_date']);
            });

            if (empty($itemCodes)) {
                return response()->json([
                    'status' => false,
                    'message' => ['Item is Required! Please select Item in the table..']
                ]);
            }

            if (empty($dptCode)) {
                return response()->json([
                    'status' => false,
                    'message' => ['Department is Required! Please select Department in the table..']
                ]);
            }

            if (empty($invoiceNo)) {
                return response()->json([
                    'status' => false,
                    'message' => ['Invoice No is Required! Please enter Invoice No. in the table!']
                ]);
            }

            if (empty($invoiceDate)) {
                return response()->json([
                    'status' => false,
                    'message' => ['Invoice Date is Required! Please select Invoice Date in the table!']
                ]);
            }

            $rules = [
                'vendor_id' => 'required',
            ];

            $customMessages = [
                'vendor_id.required' => 'The vendor is required.',
            ];

            $validator = Validator::make($request->all(), $rules, $customMessages);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->all(),
                ]);
            }
            // dd($request->all());

            // Prepare form data
            $formData = [
                'posting_date' => $request->input('posting_date') ? Carbon::parse($request->input('posting_date'))->format('Y-m-d') : null,
                'company_code' => $request->input('company_code') ?: null,
                'vendor_id' => $request->input('vendor_id') ?: null,
                'bill_type' => $request->input('bill_type') ?: null,  // This will get from hidden field
                'specify_type' => $request->input('specify_type') ?: null,  // This is the selected id
                'total_of_total_purchase_amount' => $request->input('total_of_total_purchase_amount') ?: null,
                'type' => 'manual',
            ];


            if (!$request->has('editfa') || $request->editfa !== 'edit_fa') {
                $fa_no = DB::table('financial_advice')->max('fa_no');
                $fa_no = ($fa_no ?: 0) + 1;
            } elseif ($request->has('editfa') && $request->editfa === 'edit_fa') {
                $fa_no = $request->input('fa_no');
            }

            DB::beginTransaction();


            $uploadedFiles = [];
            $invoiceFileFound = false;

            if ($request->hasFile('files')) {
                $files = is_array($request->file('files')) ? $request->file('files') : [$request->file('files')];

                foreach ($files as $file) {
                    if (is_object($file)) {
                        $originalFileName = $file->getClientOriginalName();
                        $uploadPath = public_path('financial_advice');
                        $date = date('dmY');
                        $timestamp = str_replace('.', '', microtime(true)); // Microsecond timestamp

                        if (preg_match('/invoice/i', $originalFileName)) {
                            $customFileName = "fa_no_{$fa_no}_invoice_{$date}_{$timestamp}";
                            $invoiceFileFound = true;
                        } elseif (preg_match('/delivery[_]?challan/i', $originalFileName)) {
                            $customFileName = "fa_no_{$fa_no}_dc_{$date}_{$timestamp}";
                        } else {
                            // Custom naming for Other Documents
                            $customFileName = "fa_no_{$fa_no}_other_{$date}_{$timestamp}";
                        }

                        $extension = $file->getClientOriginalExtension();
                        $fileName = "{$customFileName}.{$extension}";

                        $counter = 1;
                        while (file_exists($uploadPath . '/' . $fileName)) {
                            $fileName = "{$customFileName}_{$counter}.{$extension}";
                            $counter++;
                        }
                        $file->move($uploadPath, $fileName);
                        $uploadedFiles[] = $fileName;
                    }
                }

                if (!$request->has('editfa') || $request->editfa !== 'edit_fa') {
                    if (!$invoiceFileFound) {
                        return response()->json([
                            'status' => false,
                            'message' => ['Please upload an Invoice document that starts with "invoice"!']
                        ]);
                    }
                }
            }

            if (!$request->has('editfa') || $request->editfa !== 'edit_fa') {
                if (empty($uploadedFiles)) {
                    return response()->json([
                        'status' => false,
                        'message' => ['Document is Required! Please upload document.']
                    ]);
                }
            }

            if ($request->has('editfa') && $request->editfa === 'edit_fa') {
                // dd(1);
                $formData['fa_no'] = $fa_no;
                // $formData['fa_no'] = $fa_no;

                $formData['updated_by'] = Auth::user()->emp_id;
                $formData['updated_at'] = Carbon::now();

                $deletedFiles = $request->input('deletedFiles') ?: [];
                $folderPath = public_path('financial_advice');

                foreach ($deletedFiles as $file) {
                    $filePath = $folderPath . '/' . $file;
                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }
                }

                $fetchFiles = $request->input('uploadedFiles') ?: [];
                $uploadedFiles = $uploadedFiles ?? [];
                $combinedFiles = array_merge($fetchFiles, $uploadedFiles);

                $combinedFiles = array_diff($combinedFiles, $deletedFiles);
                $missingFiles = [];
                foreach ($combinedFiles as $file) {
                    $filePath = $folderPath . '/' . $file;
                    if (!file_exists($filePath)) {
                        $missingFiles[] = $file;
                    }
                }


                $formData['file'] = implode(',', $combinedFiles);
            } else {
                $formData['fa_no'] = $fa_no;
                $formData['created_by'] = Auth::user()->emp_id;
                $formData['created_at'] = Carbon::now();

                $formData['file'] = implode(',', $uploadedFiles);
            }



            if ($request->has('items') && is_array($request->items)) {
                $filteredProducts = array_filter($request->items, function ($row) {
                    return count(array_filter($row)) > 0;
                });
                // dd($request->items);

                if ($request->has('editfa') && $request->editfa === 'edit_fa') {
                    $faId = DB::table('financial_advice')
                        ->where('fa_no', $formData['fa_no'])
                        ->value('id');

                    if (!$faId) {
                        return response()->json([
                            'status' => false,
                            'message' => 'Fa no. not found.'
                        ]);
                    }


                    $oldBillType = DB::table('financial_advice')
                        ->where('id', $faId)
                        ->value('bill_type');

                    $newBillType = $request->input('bill_type');

                    if ($oldBillType != $newBillType) {
                        $this->updateSigningSteps($oldBillType, $newBillType, $formData['fa_no']);
                    }


                    $deletedRowIds = json_decode($request->input('deletedRowIds'));
                    if (!empty($deletedRowIds)) {
                        if (count($deletedRowIds) == 1) {
                            \DB::table('financial_advice_detail')->where('id', $deletedRowIds[0])->delete();
                        } else {
                            \DB::table('financial_advice_detail')->whereIn('id', $deletedRowIds)->delete();
                        }
                    }

                    DB::table('financial_advice')->where('id', $faId)->update($formData);
                    // dd($filteredProducts);
                    foreach ($filteredProducts as $index => $row) {
                        if ($request->editfa === 'edit_fa') {
                            if (isset($row['fa_row_id'])) {
                                // dd($row['fa_row_id']);
                                DB::table('financial_advice_detail')->where('fa_id', $faId)->where('id', $row['fa_row_id'])->update([
                                    'gl_acc_code' => $row['gl_acc_code'] ?? null,
                                    'project_id' => $row['project_id'] ?? null,
                                    'faculty_id' => $row['faculty_id'] ?? null,
                                    'institute_id' => $row['institute_id'] ?? null,
                                    'department_id' => $row['department_id'] ?? null,
                                    'item_code' => $row['item_code'] ?? null,
                                    'item' => $row['item'] ?? null,
                                    'measurement_of_unit_code' => $row['mou'] ?? null,
                                    'qty_price' => (float) ($row['unit_price_including_taxes'] ?? 0),
                                    'qty' => (int) ($row['qty'] ?? 0),
                                    'total_purchase_amount' => (float) ($row['total_purchased_amount'] ?? 0),
                                    'description' => $row['description'] ?? null,
                                    'invoice_no' => $row['invoice_no'] ?? null,
                                    'invoice_date' => $row['invoice_date'] ?? null,
                                    'delivery_date' => $row['delivery_date'] ?? null,
                                    'dc_no' => $row['dc_no'] ?? null,
                                ]);




                            } else {
                                DB::table('financial_advice_detail')->insert([
                                    'id' => DB::table('financial_advice_detail')->max('id') + 1,
                                    'fa_id' => $faId,
                                    'gl_acc_code' => $row['gl_acc_code'] ?? null,
                                    'project_id' => $row['project_id'] ?? null,
                                    'faculty_id' => $row['faculty_id'] ?? null,
                                    'institute_id' => $row['institute_id'] ?? null,
                                    'department_id' => $row['department_id'] ?? null,
                                    'item_code' => $row['item_code'] ?? null,
                                    'item' => $row['item'] ?? null,
                                    'measurement_of_unit_code' => $row['mou'] ?? null,
                                    'qty_price' => (float) ($row['unit_price_including_taxes'] ?? 0),
                                    'qty' => (int) ($row['qty'] ?? 0),
                                    'total_purchase_amount' => (float) ($row['total_purchased_amount'] ?? 0),
                                    'description' => $row['description'] ?? null,
                                    'invoice_no' => $row['invoice_no'] ?? null,
                                    'invoice_date' => $row['invoice_date'] ?? null,
                                    'delivery_date' => $row['delivery_date'] ?? null,
                                    'dc_no' => $row['dc_no'] ?? null,
                                ]);
                            }
                        }
                    }



                } else {
                    $insertedId = DB::table('financial_advice')->insertGetId($formData);
                    $max = DB::table('signing')->where('form_type', 'fa')->max('step');
                    $id = DB::table('signing_form')->max('id');
                    if ($request->bill_type == 3) {
                        for ($i = 0; $i < $max - 2; $i++) {
                            DB::table('signing_form')->insert(
                                [
                                    'id' => $id + $i + 1,
                                    'form_type' => 'fa',
                                    'form_no' => $fa_no,
                                    'step' => $i + 1,
                                    'status' => $i == 0 ? 'pending' : 'wait',
                                    'created_at' => date('Y-m-d'),
                                    'updated_at' => date('Y-m-d'),
                                ]
                            );
                        }
                    } else if ($request->bill_type == 2) {
                        for ($i = 0; $i < $max; $i++) {
                            DB::table('signing_form')->insert(
                                [
                                    'id' => $id + $i + 1,
                                    'form_type' => 'fa',
                                    'form_no' => $fa_no,
                                    'step' => $i + 1,
                                    'status' => $i == 0 ? 'pending' : 'wait',
                                    'created_at' => date('Y-m-d'),
                                    'updated_at' => date('Y-m-d'),
                                ]
                            );
                        }
                    }

                    // dd($max);
                    foreach ($filteredProducts as $index => $row) {
                        $tableData = $this->prepareTableData($row, $insertedId);
                        if (!DB::table('financial_advice_detail')->insert($tableData)) {
                            throw new \Exception('Failed to insert row ' . ($index + 1));
                        }
                    }
                }
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => $request->has('editfa') && $request->editfa === 'edit_fa'
                    ? 'Manual Financial Advice Successfully Updated'
                    : 'Manual Financial Advice Successfully Created',
            ]);
        } catch (\Exception $e) {
            // Rollback transaction on error
            DB::rollBack();

            foreach ($uploadedFiles as $file) {
                $filePath = public_path('financial_advice/' . $file);
                if (file_exists($filePath)) {
                    if (!unlink($filePath)) {
                        \Log::error("Failed to delete file: " . $filePath);
                    } else {
                        \Log::info("Successfully deleted file: " . $filePath);
                    }
                } else {
                    \Log::warning("File not found for deletion: " . $filePath);
                }
            }

            return response()->json([
                'status' => false,
                'message' => 'An unexpected error occurred: ' . $e->getMessage(),
            ]);
        }

    }
    /**
     * Prepare table data for insertion.
     * 
     * @param array $row
     * @param int $faId
     * @return array
     */


    private function prepareTableData($row, $insertedId)
    {
        // dd($row);
        return [
            'fa_id' => $insertedId,
            'gl_acc_code' => $row['gl_acc_code'] ?? null,
            'project_id' => $row['project_id'] ?? null,
            'faculty_id' => $row['faculty_id'] ?? null,
            'institute_id' => $row['institute_id'] ?? null,
            'department_id' => $row['department_id'] ?? null,
            'item_code' => $row['item_code'] ?? null,
            'item' => $row['item'] ?? null,
            'measurement_of_unit_code' => $row['mou'] ?? null,
            // 'unit_price_before_sst' => (int) ($row['unit_price_before_sst'] ?? 0),
            // 'sst_rate' => $row['sst_rate'] ?? null,
            // 'wht_rate' => $row['wht_rate'] ?? null,
            'qty_price' => (int) ($row['unit_price_including_taxes'] ?? 0),
            'qty' => (int) ($row['qty'] ?? 0),
            'total_purchase_amount' => (int) ($row['total_purchased_amount'] ?? 0),
            'description' => $row['description'] ?? null,
            'invoice_no' => $row['invoice_no'] ?? null,
            'invoice_date' => $row['invoice_date'] ?? null,
            'delivery_date' => $row['delivery_date'] ?? null,
            'dc_no' => $row['dc_no'] ?? null,
            // 'sub_gl_acc' => $row['sub_gl_acc'] ?? null,
        ];
    }


    public function ManualFAApproval()
    {
        $emp_id = Auth::user()->emp_id;

        // Pending FAs needing approval
        $pendingFAs = DB::select("
        SELECT DISTINCT
            fa.fa_no,
            fa.created_by,
            fa.total_of_total_purchase_amount,
            fa.company_code,
            av.vendor_company_name,
            ah.level_id,
            emp.emp_id,
            sf.status AS signing_status,
            sf.step,
            sf.sign_by,
            CASE WHEN sf.status = 'pending' THEN 0 ELSE 1 END AS status_order
        FROM
            financial_advice fa
        JOIN
            fa_hierarchy ah ON fa.created_by = ah.emp_id
        JOIN
            signing_form sf ON fa.fa_no = sf.form_no
        JOIN
            acc_vendor_profile av ON fa.vendor_id = av.id
        JOIN
            employees emp ON emp.emp_id = ah.level_id
        WHERE
            sf.form_type = 'fa'
            AND fa.bill_type != 1
            AND sf.status = 'pending'
            AND ah.level_id = $emp_id 
            AND sf.step = ah.level_no
    ");


        // Approved FAs (final approval by this user)
        $approvedFAs = DB::select("
        SELECT DISTINCT
            fa.fa_no,
            fa.created_by,
            fa.total_of_total_purchase_amount,
            fa.company_code,
            av.vendor_company_name,
            ah.level_id,
            emp.emp_id,
            sf.status AS signing_status,
            sf.step,
            sf.sign_by,
            CASE WHEN sf.status = 'pending' THEN 0 ELSE 1 END AS status_order
        FROM
            financial_advice fa
        JOIN
            fa_hierarchy ah ON fa.created_by = ah.emp_id
        JOIN
            signing_form sf ON fa.fa_no = sf.form_no
        JOIN
            acc_vendor_profile av ON fa.vendor_id = av.id
        JOIN
            employees emp ON emp.emp_id = ah.level_id
        WHERE
            sf.form_type = 'fa'
            AND fa.bill_type != 1
            AND sf.status = 'approved'
            AND sf.sign_by = $emp_id 
             AND ah.level_id = $emp_id 
            AND sf.step = ah.level_no
    ");

        // Merge and sort
        $list = collect(array_merge($pendingFAs, $approvedFAs))
            ->sortBy('status_order')
            ->values();

        // Enrich each item
        foreach ($list as $key => $value) {
            $value->file = DB::table('financial_advice')->where('fa_no', $value->fa_no)->pluck('file')->first();

            if ($value->step != 1) {
                $last_step = DB::table('signing_form')
                    ->where('form_no', $value->fa_no)
                    ->where('form_type', 'fa')
                    ->where('step', $value->step - 1)
                    ->pluck('sign_by')
                    ->first();

                $status = DB::table('signing_form')
                    ->where('form_no', $value->fa_no)
                    ->where('step', $value->step - 1)
                    ->where('form_type', 'fa')
                    ->pluck('status')
                    ->first();

                $value->last_status = $status;
                $value->last_emp_name = DB::table('employees')->where('emp_id', $last_step)->pluck('emp_name')->first();
            } else {
                $value->last_status = null;
                $value->last_emp_name = 'N/A';
            }
        }

        return view('accounts.finance.store.Approvaloffa', compact('list'));
    }

    public function changeMultipleStatus(Request $request)
    {
        $item = $request->item;
        $action = $request->action;
        $max_step = DB::table('signing')->where('form_type', 'fa')->max('step');

        if ($action == 'approved') {
            foreach ($item as $val) {
                $value = $val['value'];
                DB::table('signing_form')
                    ->where('form_type', 'fa')
                    ->where('form_no', $value)
                    ->where('step', $val['step'])
                    ->update([
                        'status' => $action,
                        'sign_by' => Auth::user()->emp_id,
                        'updated_at' => date('Y-m-d')
                    ]);
                if ($val['step'] == $max_step) {

                } else if ($val['step'] < $max_step) {
                    // dd(1);
                    DB::table('signing_form')
                        ->where('form_type', 'fa')
                        ->where('form_no', $value)
                        ->where('step', $val['step'] + 1)
                        ->update([
                            'status' => 'pending',
                            'updated_at' => date('Y-m-d')
                        ]);
                }
            }

        }
        if ($action == 'reject') {
            foreach ($item as $val) {
                $value = explode('-', $val['value']);

                DB::table('signing_form')
                    ->where('form_type', 'fa')
                    ->where('form_no', $value)
                    ->where('step', $val['step'])
                    ->update([
                        'status' => $action,
                        'sign_by' => Auth::user()->emp_id,
                        'updated_at' => date('Y-m-d')
                    ]);
                // dd($val['value']);

            }

        }

    }

    public function upload_additional_docs(Request $request)
    {
        // Check if the request contains a file
        if ($request->hasFile('documents')) {

            // Retrieve the existing documents for the transaction
            $docs = DB::table('acc_transactions')->where('transaction_id', $request->t_id)->pluck('additional_docs')->first();

            // Decode existing documents or initialize as an empty array
            $decode_docs = $docs ? json_decode($docs, true) : [];
            // dd( $decode_docs );

            // Process the uploaded file
            $file = $request->file('documents');
            $ext = $file->getClientOriginalExtension();
            $filename = time() . '.' . $ext;

            // Move the file to the designated directory
            $file->move(public_path('bank_payment/docs'), $filename);

            // Append the new filename to the existing documents array
            $decode_docs[] = $filename; // This line is safe now
            // dd($decode_docs);

            // Update the database with the new documents array
            DB::table('acc_transactions')->where('transaction_id', $request->t_id)->update([
                'additional_docs' => json_encode($decode_docs) // Encode the updated array
            ]);
            // dd($filename);
            // Return success response
            return response()->json([
                'msg' => 'File uploaded successfully',
                'status' => true,
                'docs' => $filename
            ]);


        } else {

            return response()->json([
                'msg' => 'File upload failed',
                'status' => false,
            ]);
        }
    }
    public function remove_additional_docs(Request $request)
    {
        // Check if the request contains a file
        $file = $request->filename;
        // dd($file);
        $docs = DB::table('acc_transactions')->where('transaction_id', $request->t_id)->pluck('additional_docs')->first();

        $decode_docs = [];
        foreach (json_decode($docs, true) as $key => $value) {
            if ($request->filename !== $value) {
                $decode_docs[] = $value;
            }
        }
        // dd($decode_docs);
        DB::table('acc_transactions')->where('transaction_id', $request->t_id)->update([
            'additional_docs' => json_encode($decode_docs) // Encode the updated array
        ]);

        return response()->json([
            'msg' => 'remove successfully',
            'status' => true,
        ]);
    }



}

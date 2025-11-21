<?php

namespace App\Http\Controllers;


use Carbon\Carbon;
use App\Exports\BPVTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;
use Webklex\PDFMerger\Facades\PDFMergerFacade as PDFMerger;

class BPVController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
{
     $emp_id = Auth::user()->emp_id;
        //        $financialAdvice = DB::table('financial_advice AS fa')->select('fa.fa_no')->get();
  $ums_ins = DB::table('employees')->where('emp_id', $emp_id)->pluck('project_id')->first();
        if ($ums_ins == 4) {
 $jvQuery = DB::table('acc_transactions')
 ->join('employees as emp', 'emp.emp_id', '=', 'acc_transactions.created_by')
            ->where('emp.project_id', $ums_ins)
        ->select('transaction_id', 'voucher_type', 'submit_type')
        ->whereNotNull('transaction_id')
        ->where('voucher_type', 'not like', 'BP');

    // $rapvQuery = DB::table('request_for_advance_payment')
    //     ->select('rapv_no')
    //     ->where('approval_status', 'approved');

    $rfapQuery = DB::table('acc_advance_payment_to_employee');
    
    $bpvQuery = DB::table('acc_transactions as tr')
    ->join('employees as emp', 'emp.emp_id', '=', 'tr.created_by')
            ->where('emp.project_id', $ums_ins)
        ->where('voucher_type', '=', 'BP')
        ->select('tr.*')
        ->orderBy('transaction_id', 'desc');
        }
        else{
 $jvQuery = DB::table('acc_transactions')
        ->select('transaction_id', 'voucher_type', 'submit_type')
        
        ->whereNotNull('transaction_id')
        ->where('voucher_type', 'not like', 'BP');

    // $rapvQuery = DB::table('request_for_advance_payment')
    //     ->select('rapv_no')
    //     ->where('approval_status', 'approved');

    $rfapQuery = DB::table('acc_advance_payment_to_employee');
    
    $bpvQuery = DB::table('acc_transactions as tr')
        ->where('voucher_type', '=', 'BP')
        ->select('tr.*')
        ->orderBy('transaction_id', 'desc');
        }
    // Fetch all data in parallel where possible
   

    // Execute queries in parallel
    $jv = $jvQuery->get();
    // $rapv = $rapvQuery->get();
    $RFAP_LIST = $rfapQuery->get();
    $bpv = $bpvQuery->get();

    // Process RAPV list
    // $rapv_list = $rapv->map(function($item) {
    //     return [
    //         'id' => $item->rapv_no,
    //         'voucher_type' => 'RAPV',
    //         'submit_type' => null
    //     ];
    // })->all();

    // Process JV list with filtering
    $List = [];
    if ($jv->isNotEmpty()) {
        $jvIds = $jv->pluck('transaction_id')->all();
        
        // Check which JVs have details in a single query
        $jvsWithDetails = DB::table('acc_transactions_detail')
            ->whereIn('voucher_no', $jvIds)
            ->select('voucher_no')
            ->distinct()
            ->pluck('voucher_no')
            ->all();
            
        $jvsWithDetails = array_flip($jvsWithDetails);

        foreach ($jv as $item) {
            if (!isset($jvsWithDetails[$item->transaction_id])) {
                $List[] = [
                    'id' => $item->transaction_id,
                    'voucher_type' => $item->voucher_type,
                    'submit_type' => $item->submit_type
                ];
            }
        }
    }

    // Process RFAP list
    $rfapList = $RFAP_LIST->map(function($item) {
        return [
            'id' => $item->rfap_no,
            'voucher_type' => 'RFAP',
            'submit_type' => 'auto'
        ];
    })->all();

    $mergedList = array_merge($List, $rfapList);

    // Optimize BPV processing
    if ($bpv->isNotEmpty()) {
        $bpvIds = $bpv->pluck('transaction_id')->all();
        $beneficiaryIds = $bpv->pluck('beneficiary_id')->unique()->filter()->values()->all();

        // Preload signing forms for all BPVs
        $signingForms = DB::table('signing_form')
            ->where('form_type', 'bpv')
            ->whereIn('form_no', $bpvIds)
            ->orderBy('step', 'asc')
            ->get()
            ->groupBy('form_no');

        // Preload beneficiary names
        $vendorNames = DB::table('acc_vendor_profile')
            ->whereIn('id', $beneficiaryIds)
            ->pluck('vendor_company_name', 'id');

        $employeeNames = DB::table('employees')
            ->whereIn('emp_id', $beneficiaryIds)
            ->pluck('emp_name', 'emp_id');

        // Preload totals for all BPVs
        $totals = DB::table('acc_transactions_detail')
            ->whereIn('transaction_id', $bpvIds)
            ->select('transaction_id', 
                DB::raw('SUM(debit_amount) as total_dr'), 
                DB::raw('SUM(credit_amount) as total_cr'))
            ->groupBy('transaction_id')
            ->get()
            ->keyBy('transaction_id');

        // Process BPVs
        foreach ($bpv as $item) {
            $item->level = $signingForms[$item->transaction_id] ?? collect();
            
            $beneficiaryId = $item->beneficiary_id;
            $beneficiaryName = $vendorNames[$beneficiaryId] ?? $employeeNames[$beneficiaryId] ?? '';
            $item->beneficiary_name = $beneficiaryName ? "$beneficiaryName($beneficiaryId)" : '';
            
            $item->total_amount = $totals[$item->transaction_id]->total_cr ?? 0;
        }
    }

    // Fetch other reference data
    $sub_gl_acc = DB::table('acc_sub_gl_accounts')->where('status', 'Active')->get();
    $inst = DB::select('SELECT company_code, institute_code, institute_name, project_code, faculty_code FROM acc_institute');
    $p = DB::table('acc_operating_units')->get();
    
    $d = DB::table('acc_institute as i')
        ->select('i.company_code', 'i.institute_code', 'i.institute_name', 'd.department_code', 'd.department_name')
        ->leftJoin('acc_department as d', 'i.faculty_code', '=', 'd.faculty_code')
        ->get();

    $wtr = DB::table('acc_withholding_tr_detail')
        ->whereNotNull('tax_rate')
        ->whereNotNull('tax_item')
        ->where('status', 'Active')
        ->get();

    return view('accounts.finance.bank_payment.voucher_create', [
        'List' => $mergedList,
        'bpv' => $bpv,
        'sub_gl' => $sub_gl_acc,
        'inst' => $inst,
        'p' => $p,
        'd' => $d,
        'wtr' => $wtr
    ]);
}

    function getData(Request $request)
    {
        $showAddRowButton = false;
        $data = [];
        $debit_row = [];
        $debit_total = 0;
        $amount = 0;
        $sum_of_cr = DB::table('transactions as t')
            ->join('transactions_detail as td', 'td.transaction_id', '=', 't.transaction_id')
            ->where('t.ums_transaction_id', '=', $request->id)
            ->sum('td.CR');
        $yearResult = DB::select("
            SELECT financial_year
            FROM acc_withholding_tax_rate
            WHERE LENGTH(financial_year) = 7
              AND INSTR(financial_year, '-') = 5
              AND type = 'WTR'
              AND type_of_taxation_code = 'IT01'
            ORDER BY TO_NUMBER(SUBSTR(financial_year, 1, 4)) DESC, TO_NUMBER(SUBSTR(financial_year, 6, 2)) DESC
            FETCH FIRST 1 ROWS ONLY
        ");

        $year = $yearResult[0]->financial_year;
        $data['debit_amount'] = $sum_of_cr;

        $faculty = '';
        $status = DB::table('acc_transactions')->where('transaction_id', $request->id)->first();
        // dd($request->type);

        if ($request->type == 'JV' && $status->submit_type == 'auto') {
            // dd(1);
            $showAddRowButton = false;
            $credit_total = 0;

            $document = '';
            $beneficiary_id = DB::table('transactions as t')
                ->join('employees as e', 'e.emp_id', '=', 't.beneficiary_id')
                ->where('t.ums_transaction_id', '=', $request->id)
                ->select('t.beneficiary_id', 'e.*', 't.payment_mode as mode')
                ->first();

            $data['beneficiary_id'] = $beneficiary_id->beneficiary_id;
            $data['beneficiary_name'] = $beneficiary_id->emp_name;
            $data['beneficiary_bank_title'] = $beneficiary_id->emp_name;
            $data['beneficiary_account_no'] = $beneficiary_id->account_no;
            $data['beneficiary_branch_code'] = $beneficiary_id->branch_code;
            $data['beneficiary_type'] = 'employee';
            $data['payment_mode'] = $beneficiary_id->mode;
            $count = 0;
            $total_count_row = $request->count;

            $transaction = DB::table('transactions as t')
                ->join('transactions_detail as td', 'td.transaction_id', '=', 't.transaction_id')
                ->where('t.ums_transaction_id', '=', $request->id)
                ->where('td.cr', '!=', null)
                ->get();

            foreach ($transaction as $index => $item) {
                $debit_row[$index]['no'] = $request->id;
                $debit_row[$index]['debit_amount'] = $item->cr;
                $amount += $item->cr;
                $debit_row[$index]['credit_amount'] = 0;

                $sub_gl = DB::table('acc_sub_gl_accounts')
                    ->join('detail_chart_of_accounts', 'detail_chart_of_accounts.detail_account_id', '=', 'acc_sub_gl_accounts.old_gl_id1')
                    ->where('detail_chart_of_accounts.detail_account_id', '=', $item->detail_account_id)
                    ->select('acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                    ->first();

                $debit_row[$index]['sub_gl_acc_code'] = $sub_gl->sub_gl_acc_code;
                $debit_row[$index]['sub_gl_acc'] = $sub_gl->sub_gl_acc;
                $project_id = DB::table('acc_operating_units')->where('old_project_id', '=', $item->project_id)->pluck('project_code')->first();
                $department = DB::table('acc_department')
                    ->where('old_departments_id1', '=', $item->department_id)
                    ->select('department_code', 'department_name', 'faculty_code')
                    ->first();
                // dd($department);

                $institute = DB::table('acc_transactions_detail')->where('project_code', $project_id)
                    ->where('department_code', $department->department_code)
                    ->where('transaction_id', $request->id)
                    ->select('institute_code')
                    ->first();
                // dd( $project_id);
                $faculty = $department->faculty_code;
                $debit_row[$index]['project_code'] = $project_id;
                $debit_row[$index]['faculty'] = $department->faculty_code;
                $debit_row[$index]['department_id'] = $department->department_code;
                $debit_row[$index]['department_name'] = $department->department_name;
                $debit_row[$index]['institute_code'] = $institute->institute_code;
                $debit_row[$index]['institute_code'] = $institute->institute_code;
                $debit_row[$index]['remarks'] = $item->transaction_narration;
                $count = $index;
            }

            // dd($debit_row);

            $credit = [];
            $amount_credit = 0;
            foreach ($debit_row as $index => $item) {
                $projectKey = $item['project_code'];
                $amount_credit += $item['debit_amount'];

                $range = DB::table('acc_sub_gl_accounts')
                    ->where(function ($query) {
                        $query->whereRaw('LOWER(TRIM(sub_gl_acc)) LIKE LOWER(TRIM(?))', ['%bank%'])
                            ->orWhereRaw('LOWER(TRIM(sub_gl_acc)) LIKE LOWER(TRIM(?))', ['%ubl%']);
                    })
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%bank charges%'])
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%interest%'])
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%profit%'])
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%receivable%'])
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%tax%'])
                    ->get();


                // $dean_office = DB::table('acc_department')->where('department_name', '=', 'DEAN OFFICE')
                //     ->where('faculty_code', '=', $item['faculty'])
                //     ->select('department_code', 'department_name')
                //     ->first();
                if ($item['faculty'] != 'ADMIN') {
                    $dean_office = DB::table('acc_department')->where('department_name', '=', 'DEAN OFFICE')
                        ->where('faculty_code', '=', $item['faculty'])
                        // ->pluck('department_code')
                        ->first();
                } else {
                    $dean_office = DB::table('acc_department')->where('department_code', '=', $item['department_id'])->first();
                }
                // dd( $item['department_id']);
                if (!empty($range)) {
                    if (!isset($credit[$projectKey])) {
                        $credit[$projectKey] = [
                            'project_code' => $projectKey,
                            'no' => $request->id,
                            'debit_amount' => 0,
                            'credit_amount' => 0,
                            'amount' => $amount_credit,
                            'sub_gl_acc_code' => $range[0]->sub_gl_acc_code,
                            'sub_gl_acc' => DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $range[0]->sub_gl_acc_code)->pluck('sub_gl_acc')->first(),
                            'department_id' => $dean_office->department_code,
                            'department_name' => $dean_office->department_name,
                            'faculty' => $item['faculty'],
                        ];
                    }
                } else {
                    return response()->json(['status', false, 'message' => 'Your bank is not assign to this range: ' . $amount_credit . '', 'type' => 'Bank error']);
                }

                $credit[$projectKey]['credit_amount'] += $item['debit_amount'];

                $amount_credit = 0;
            }
            $itemsArray = array_map(function ($item) {
                return (array) $item;
            }, $debit_row);

            $result = array_merge($itemsArray, array_values($credit));

            // Sort the result array by project_id
            usort($result, function ($a, $b) {
                $projectComparison = strcmp($a['project_code'], $b['project_code']);
                if ($projectComparison !== 0) {
                    return $projectComparison;
                }

                // If project_id is the same, sort by debit_amount in descending order
                return $b['debit_amount'] - $a['debit_amount'];
            });
            $sub_gl_acc = DB::table('acc_sub_gl_accounts')->get();
            //    dd($result);
            $row = '';
            foreach ($debit_row as $index => $item) {
                // if ($index == 0) {
                //     dd($item['department_id']);

                // }
                // dd( $item);
                $departments = DB::table('acc_department')
                    ->join('acc_faculties', 'acc_faculties.faculty_code', '=', 'acc_department.faculty_code')
                    ->select('acc_department.department_code', 'acc_department.department_name')
                    ->where('acc_department.faculty_code', $item['faculty'])
                    ->get();

                $debit_total += $item['debit_amount'];
                $credit_total += $item['credit_amount'];
                $row .= '<tr>';
                $row .= '<td style="text-align:center;pdebit_rowing: 18px;">';
                // $row .= '<input type="checkbox" class="deleteRowbyCheckbox">';
                $row .= '</td>';
                // $row  .= '<input type="text" name="voucher[' . $count . '][budget_group_acc_code]" value="' . $product->group_acc_id . '">';
                // $row  .= '<input type="text" name="voucher[' . $count . '][group_acc_code]" value="' . $group_acc_code . '">';
                $row .= '<td align="center">';
                $row .= '<input type="text" value="' . ($item['no'] ?? '') . '"  name="voucher[' . $total_count_row . '][invoice_no]" readonly placeholder="Invoice No." class="form-control" style="min-width: 100px">';
                $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<select  class="form-select custom-select select2 group_acc_listing"  name="voucher[' . $total_count_row . '][sub_gl_acc_code] >" ';
                foreach ($sub_gl_acc as $val) {
                    if ($item['sub_gl_acc_code'] == $val->sub_gl_acc_code) {
                        $row .= '<option value="' . $val->sub_gl_acc_code . '"  selected  >' . $val->sub_gl_acc . ' - (' . $val->sub_gl_acc_code . ')</option>';
                    } else {
                        $row .= '<option value="' . $val->sub_gl_acc_code . '"   >' . $val->sub_gl_acc . ' - (' . $val->sub_gl_acc_code . ')</option>';
                    }
                }
                $row .= '</select>';
                $row .= '</td>';
                // $row .= '<td align="center">';
                // $row .= '<input type="text" class="expened-text" style="min-width: 200px" readonly value="' . ($item['sub_gl_acc']) . '" />';
                // $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<input type="text" class="expened-text" name="voucher[' . $total_count_row . '][project_code]" value="' . ($item['project_code']) . '" readonly>';
                $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<input type="text" class="expened-text" name="voucher[' . $total_count_row . '][institute_code]" value="' . ($item['institute_code'] ?? '') . '" readonly>';
                $row .= '</td>';
                $row .= '<td align="center">';
                // $row .= '<select class="form-select custom-select select2 dept_listing" style="text-align:center;" name="voucher[' . $total_count_row . '][department_code]">';

                // foreach ($departments as $department) {
                //     if ($item['department_id'] === $department->department_code) {

                //         $row .= '<option value="' . $department->department_code . '" selected >' . $department->department_name . ' - (' . $department->department_code . ')</option>';
                //     } else {
                //         $row .= '<option value="' . $department->department_code . '">' . $department->department_name . ' - (' . $department->department_code . ')</option>';
                //     }
                // }
                // $row .= '</select>';
                $row .= '<h6><strong>' . $item['department_name'] . '</strong>( ' . $item['faculty'] . ' )</h6>';
                $row .= '<input type="hidden" name="voucher[' . $total_count_row . '][department_code]" value="' . $item['department_id'] . '">';
                $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<input type="text" name="voucher[' . $total_count_row . '][cash]" value=""  placeholder="cheque no" value="0" class="form-control input5" style="min-width: 100px" >';
                $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<input type="text" class="form-control" style="min-width: 100px" name="voucher[' . $total_count_row . '][wht_rate]" value=0 placeholder="WHT Rate" readonly>';
                $row .= '</td>';
                // $row .= '<td align="center">';
                // $row .= '<input type="text" name="voucher[' . $total_count_row . '][wht_amount_dr]" placeholder="WHT Amount CR" class="form-control" readonly style="min-width: 100px">';
                // $row .= '</td>';
                // $row .= '<td align="center">';
                // $row .= '<input type="text" name="voucher[' . $total_count_row . '][wht_amount_cr]" placeholder="WHT Amount CR" readonly class="form-control" readonly style="min-width: 100px">';
                // $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<input type="number" name="voucher[' . $total_count_row . '][debit_amount]" placeholder="0.00" value="' . ($item['debit_amount'] ?? '') . '" readonly class="form-control input4" style="min-width: 100px">';
                $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<input type="number" name="voucher[' . $total_count_row . '][credit_amount]" value="' . ($item['credit_amount'] ?? '') . '"  placeholder="0.00" value="0" class="form-control input5" style="min-width: 100px" readonly>';
                $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<input type="text" name="voucher[' . $total_count_row . '][description]" value="" placeholder="Description" class="expened-text">';
                $row .= '<input type="hidden" name="voucher[' . $total_count_row . '][type]" value="non-bank" placeholder="Description" class="expened-text">';

                $row .= '</td>';
                $row .= '</tr>';
                $total_count_row++;
            }

            if (isset($request->debit_total)) {
                $debit_total += $request->debit_total;
                $range = DB::table('acc_sub_gl_accounts')
                    ->where(function ($query) {
                        $query->whereRaw('LOWER(TRIM(sub_gl_acc)) LIKE LOWER(TRIM(?))', ['%bank%'])
                            ->orWhereRaw('LOWER(TRIM(sub_gl_acc)) LIKE LOWER(TRIM(?))', ['%ubl%']);
                    })
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%bank charges%'])
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%interest%'])
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%profit%'])
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%receivable%'])
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%tax%'])
                    ->get();

                if ($range) {
                    $credit_row = [
                        'banks' => $range,
                        'project_code' => 'HUMC'
                    ];
                    // foreach ($result as $index => $item) {
                    //     // dd($result);
                    //     if ($result[$index]['debit_amount'] == 0) {
                    //         $result[$index]['sub_gl_acc_code'] = $range[0]->sub_gl_acc_code;
                    //         $result[$index]['sub_gl_acc'] = DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $range[0]->sub_gl_acc_code)->pluck('sub_gl_acc')->first();
                    //     }
                    // }
                } else {
                    return response()->json(['status', false, 'message' => 'Your bank is not assign to this range: ' . $amount_credit . '', 'type' => 'Bank error']);
                }
            }

            $company_list = DB::select('select * from acc_companies');
            $employee_list = DB::table('employees')->where('emp_status', 'Active')->get();
            $c_list = '<select class="form-select custom-select select2 dept_listing" style="text-align:center;" name="voucher[' . $count . '][department_code]">';
            $c_name = '';

            foreach ($company_list as $item) {
                if ($transaction[0]->company_code === $item->company_code) {
                    $c_name = $item->company_name;

                    $c_list .= '<option value="' . $item->company_code . '" selected >' . $item->company_code . '</option>';
                } else {
                    $c_list .= '<option value="' . $item->company_code . '">' . $item->company_code . '</option>';
                }
            }

            $c_list .= '</select>';
            $e_list = '<select class="form-select custom-select select2 dept_listing" style="text-align:center;" name="voucher[' . $count . '][department_code]">';
            $e_detail = '';

            foreach ($employee_list as $item) {
                if ($transaction[0]->beneficiary_id === $item->emp_id) {
                    $e_detail = [
                        'name' => $item->emp_name,
                        'bank_title' => $item->emp_name,
                        'account_no' => $item->account_no,
                        'branch_code' => $item->branch_code
                    ];

                    $e_list .= '<option value="' . $item->emp_id . '" selected >' . $item->emp_id . '</option>';
                } else {
                    $e_list .= '<option value="' . $item->emp_id . '">' . $item->emp_id . '</option>';
                }
            }

            $e_list .= '</select>';
            $payment_mode = '<select class="form-select custom-select select2 dept_listing" style="text-align:center;" name="voucher[' . $count . '][department_code]">';
            $payments = [
                'online',
                'cash',
                'cheque'
            ];

            foreach ($payments as $item) {
                if ($transaction[0]->payment_mode === $item) {

                    $payment_mode .= '<option value="' . $item . '" selected >' . $item . '</option>';
                } else {
                    $payment_mode .= '<option value="' . $item . '">' . $item . '</option>';
                }
            }

            $payment_mode .= '</select>';
            $transaction_list = [];
              
            if ($request->isfirst == 1) {
                $transaction_list = DB::table('transactions as t')
                    ->join('transactions_detail as td', 'td.transaction_id', '=', 't.transaction_id')
                    ->where('t.t_type', 'like', 'JV')  // Corrected 'like' condition
                    ->where('t.ums_transaction_id', '!=', $request->id)
                    ->where('t.company_code', $transaction[0]->company_code)
                    ->where('t.payment_mode', $transaction[0]->payment_mode)
                    ->select('t.ums_transaction_id')
                    ->distinct()
                    ->get();
                // dd( $transaction_list);
            }
                  
            return response()->json([
                'result' => $result,
                'showAddRowButton' => $showAddRowButton,
                'debit_total' => $debit_total,
                'credit_total' => $credit_total,
                'company_list' => $c_list,
                'beneficiary_list' => $e_list,
                'seleted_company' => $c_name,
                'payment_list' => $payment_mode,
                'selected_beneficiary' => $e_detail,
                'row' => $row,
                'is_first' =>$request->isfirst,
                'status' => true,
                't_list' => $transaction_list,
                'type' => 'JV',
                'credit_row' => $credit_row,
                'count' => $total_count_row,
                'document' => $document,
            ]);

        } else if ($request->type == 'VI' || $status->submit_type == 'manual' || $request->type == 'INV') {
            // dd(2);
            // dd($request->type);
            $showAddRowButton = true;
            $credit_total = 0;
            $beneficiary_id = DB::table('transactions as t')
                ->join('acc_vendor_profile as e', 'e.id', '=', 't.beneficiary_id')
                ->where('t.ums_transaction_id', '=', $request->id)
                ->select('t.beneficiary_id', 'e.*', 't.payment_mode as mode')
                ->first();

            $account_title = DB::table('acc_vendor_profile')->where('id', $beneficiary_id->beneficiary_id)->pluck('account_title')->first();
            $data['beneficiary_id'] = $beneficiary_id->beneficiary_id;
            $data['beneficiary_name'] = $beneficiary_id->vendor_company_name;
            $data['beneficiary_bank_title'] = $account_title;
            $data['beneficiary_account_no'] = $beneficiary_id->bank_acc_number;
            $data['beneficiary_type'] = 'vendor';
            $data['payment_mode'] = $beneficiary_id->mode;
            $count = 0;

            $transaction = DB::table('transactions as t')
                ->join('transactions_detail as td', 'td.transaction_id', '=', 't.transaction_id')
                ->leftJoin('detail_chart_of_accounts as dca', 'dca.detail_account_id', '=', 'td.detail_account_id')

                ->where('t.ums_transaction_id', '=', $request->id)
                ->where('td.cr', '!=', null)
                ->where('dca.category', '=', 'PARTIES')

                ->where('td.cr', '!=', 0)
                ->get();
            //   dd($transaction) ;

            foreach ($transaction as $index => $item) {
                // dd($item);
                $debit_row[$index]['no'] = $request->id;
                $debit_row[$index]['debit_amount'] = $item->cr;
                $amount += $item->cr;
                $debit_row[$index]['credit_amount'] = 0;

                $sub_gl = DB::table('acc_sub_gl_accounts')
                    ->join('acc_vendor_profile', 'acc_vendor_profile.sub_gl_acc_code', '=', 'acc_sub_gl_accounts.sub_gl_acc_code')
                    ->where('acc_vendor_profile.id', $item->beneficiary_id)
                    ->select('acc_sub_gl_accounts.sub_gl_acc_code', 'acc_vendor_profile.vendor_company_name')
                    ->first();

                $debit_row[$index]['sub_gl_acc_code'] = $item->beneficiary_id;
                $debit_row[$index]['sub_gl_acc'] = $sub_gl->vendor_company_name;
                $project_id = DB::table('acc_operating_units')->where('old_project_id', '=', $item->project_id)->pluck('project_code')->first();
                $department = DB::table('acc_department')
                    ->where('old_departments_id1', '=', $item->department_id)
                    ->select('department_code', 'department_name', 'faculty_code')
                    ->first();
                $institute = DB::table('acc_transactions_detail')->where('project_code', $project_id)
                    ->where('department_code', $department->department_code)
                    ->where('transaction_id', $request->id)
                    ->select('institute_code')
                    ->first();
                // dd($institute);
                //    dd($item->withholding_tax_id);
                $faculty = $department->faculty_code;
                $debit_row[$index]['project_code'] = $project_id;
                $debit_row[$index]['faculty'] = $department->faculty_code;

                $debit_row[$index]['department_id'] = $department->department_code;
                $debit_row[$index]['wht_rate'] = DB::table('withholding_tax_rate')->where('tax_rate', '!=', 0)->where('withholding_tax_id', $item->withholding_tax_id)->pluck('tax_rate')->first() ?? 0;
                // dd($debit_row[$index]['wht_rate']);
                $debit_row[$index]['tax_id'] = $item->withholding_tax_id == 214 ? null : $item->withholding_tax_id;

                $debit_row[$index]['department_name'] = $department->department_name;
                $debit_row[$index]['institute_code'] = $institute->institute_code;
                $debit_row[$index]['institute_code'] = $institute->institute_code;
                $debit_row[$index]['remarks'] = $item->transaction_narration;
                $count = $index;
                // dd($debit_row);
            }

            //  dd($debit_row);
            $credit = [];
            $amount_credit = 0;
            $counts = 0;
            $amountsss = 0;
            $total_count_row = $request->count;
// dd($debit_row );
            foreach ($debit_row as $index => $item) {
                // dd($item);
                $projectKey = $item['project_code'];
                $counts = $counts + $index;
                $amount_credit = $item['debit_amount'];

                // $range = DB::select("
                // SELECT *
                // FROM acc_range_assign_bank_for_payment
                // WHERE ($amount_credit BETWEEN min_range AND max_range)
                //     AND status = 'Active' FETCH FIRST 1 ROW ONLY");
                $range = DB::table('acc_sub_gl_accounts')
                    ->where(function ($query) {
                        $query->whereRaw('LOWER(TRIM(sub_gl_acc)) LIKE LOWER(TRIM(?))', ['%bank%'])
                            ->orWhereRaw('LOWER(TRIM(sub_gl_acc)) LIKE LOWER(TRIM(?))', ['%ubl%']);
                    })
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%bank charges%'])
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%interest%'])
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%profit%'])
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%receivable%'])
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%tax%'])
                    ->get();

                // dd($range);
                if ($item['faculty'] != 'ADMIN') {
                    $dean_office = DB::table('acc_department')->where('department_name', '=', 'DEAN OFFICE')
                        ->where('faculty_code', '=', $item['faculty'])
                        // ->pluck('department_code')
                        ->first();
                } else {
                    $dean_office = DB::table('acc_department')->where('department_code', '=', $item['department_id'])->first();
                }
                // dd($item);
                if ($range) {
                    if (!isset($credit[$projectKey])) {
                        $credit[$projectKey] = [
                            'project_code' => $projectKey,
                            'no' => $request->id,
                            'debit_amount' => 0,
                            'credit_amount' => 0,
                            'amount' => $amount_credit,
                            'banks' => $range,
                           
                            'department_id' => $dean_office->department_code,
                            'wht_rate' => $item['wht_rate'],
                            'tax_id' => $item['tax_id'],
                            'department_name' => $dean_office->department_name,
                            'faculty' => $item['faculty'],
                        ];
                    }
                } else {
                    return response()->json(['status', false, 'message' => 'Your bank is not assign to this range: ' . $amount_credit . '', 'type' => 'Bank error']);
                }
                $amount_credit = 0;
                $credit[$projectKey]['credit_amount'] += $item['debit_amount'];
            }

            // $total_count_row = 0;
            // $total_count_row += count($debit_row);

            $itemsArray = array_map(function ($item) {
                return (array) $item;
            }, $debit_row);
                //  dd($itemsArray);
            $result = array_merge($itemsArray, array_values($credit));
        //   dd($result );
            // Sort the result array by project_id
            usort($result, function ($a, $b) {
                $projectComparison = strcmp($a['project_code'], $b['project_code']);
                if ($projectComparison !== 0) {
                    return $projectComparison;
                }

                // If project_id is the same, sort by debit_amount in descending order
                return $b['debit_amount'] - $a['debit_amount'];
            });

            $tax_credit_amount = 0;
            foreach ($debit_row as $key => $value) {
                $tax_sub_gl = DB::table('acc_withholding_tr_detail')
                    ->where('OLD_WTR_ID', $value['tax_id'])
                    ->pluck('sub_gl_acc_code')
                    ->first();
                // dd($tax_sub_gl );
                if (($value['wht_rate'] / 100) * $value['debit_amount'] != 0) {


                    $debit_row[] = [
                        'project_code' => $value['project_code'],
                        'no' => $value['no'],
                        'debit_amount' => 0,
                        'credit_amount' => ($value['wht_rate'] / 100) * $value['debit_amount'],
                        'amount' => $amount_credit,
                        'sub_gl_acc_code' => $tax_sub_gl,
                        'sub_gl_acc' => DB::table('acc_sub_gl_Accounts')->where('sub_gl_acc_code', $tax_sub_gl)->pluck('sub_gl_acc')->first(),
                        'department_id' => $value['department_id'],
                        'wht_rate' => $item['wht_rate'],
                        'tax_id' => null,
                        'department_name' => $value['department_name'],
                        'faculty' => $value['faculty'],
                        'institute_code' => $value['institute_code'],
                        'remarks' => $value['remarks'],
                    ];

                    $tax_credit_amount += ($value['wht_rate'] / 100) * $value['debit_amount'];

                }
            }

            // dd($debit_row);


            $row = '';

            foreach ($debit_row as $index => $item) {


                $departments = DB::table('acc_department')
                    ->join('acc_faculties', 'acc_faculties.faculty_code', '=', 'acc_department.faculty_code')
                    ->select('acc_department.department_code', 'acc_department.department_name')
                    ->where('acc_department.faculty_code', $item['faculty'])
                    ->get();

                $debit_total += $item['debit_amount'];
                $credit_total += $item['credit_amount'];
                $row .= '<tr>';
                $row .= '<td style="text-align:center;pdebit_rowing: 18px;">';
                // $row .= '<input type="checkbox" class="deleteRowbyCheckbox">';
                $row .= '</td>';
                // $row  .= '<input type="text" name="voucher[' . $count . '][budget_group_acc_code]" value="' . $product->group_acc_id . '">';
                // $row  .= '<input type="text" name="voucher[' . $count . '][group_acc_code]" value="' . $group_acc_code . '">';
                $row .= '<td align="center">';
                $row .= '<input type="text" value="' . ($item['no']) . '"  name="voucher[' . $total_count_row . '][invoice_no]" readonly placeholder="Invoice No." class="form-control" style="min-width: 100px">';
                $row .= '</td>';
                $row .= '';
                $row .= '<input type="hidden" value="' . ($item['sub_gl_acc_code']) . '" name="voucher[' . $total_count_row . '][sub_gl_acc_code]" class="form-control" style="min-width: 100px" readonly >';
                $row .= '';
                $row .= '<td align="center">';
                $row .= '<input type="text" class="expened-text" style="min-width: 200px" name="voucher[' . $total_count_row . '][sub_gl_acc]" readonly value="' . ($item['sub_gl_acc']) . '" />';
                $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<input type="text" class="expened-text" name="voucher[' . $total_count_row . '][project_code]" value="' . ($item['project_code']) . '" readonly>';
                $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<input type="text" class="expened-text" name="voucher[' . $total_count_row . '][institute_code]" value="' . ($item['institute_code'] ?? '') . '" readonly>';
                $row .= '</td>';
                $row .= '<td align="center">';
                // $row .= '<select class="form-select custom-select select2 dept_listing" style="text-align:center;" name="voucher[' . $total_count_row . '][department_code]">';

                // foreach ($departments as $department) {
                //     if ($item['department_id'] === $department->department_code) {

                //         $row .= '<option value="' . $department->department_code . '" selected >' . $department->department_name . ' - (' . $department->department_code . ')</option>';
                //     } else {
                //         $row .= '<option value="' . $department->department_code . '">' . $department->department_name . ' - (' . $department->department_code . ')</option>';
                //     }
                // }
                // $row .= '</select>';
                $row .= '<h6><strong>' . $item['department_name'] . '</strong>( ' . $item['faculty'] . ' )</h6>';
                $row .= '<input type="hidden" name="voucher[' . $total_count_row . '][department_code]" value="' . $item['department_id'] . '">';
                $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<input type="text" name="voucher[' . $total_count_row . '][cash]" value=""  placeholder="cheque no" value="0" class="form-control" style="min-width: 100px" >';
                $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<input type="hidden" class="form-control" style="min-width: 100px" name="voucher[' . $total_count_row . '][tax_id]" value="' . ($item['tax_id']) . '"  placeholder="WHT Rate" readonly>
                <input type="text" class="form-control" style="min-width: 100px" name="voucher[' . $total_count_row . '][wht_rate]" value="' . ($item['wht_rate']) . '"  placeholder="WHT Rate" readonly>';
                $row .= '</td>';
                // $row .= '<td align="center">';
                // $row .= '<input type="text" name="voucher[' . $total_count_row . '][wht_amount_dr]" placeholder="WHT Amount CR" class="form-control" readonly style="min-width: 100px">';
                // $row .= '</td>';
                // $row .= '<td align="center">';
                // $row .= '<input type="text" name="voucher[' . $total_count_row . '][wht_amount_cr]" placeholder="WHT Amount CR" readonly class="form-control" readonly style="min-width: 100px">';
                // $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<input type="number" name="voucher[' . $total_count_row . '][debit_amount]" placeholder="0.00" value="' . (round($item['debit_amount']) ?? '') . '"  class="form-control input4" style="min-width: 100px">';
                $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<input type="number" name="voucher[' . $total_count_row . '][credit_amount]" value="' . (round($item['credit_amount']) ?? '') . '"  placeholder="0.00" value="0" class="form-control input5" style="min-width: 100px" >';
                $row .= '</td>';
                // dd($item['description']);
                $row .= '<td align="center">';
                $row .= '<input type="text" name="voucher[' . $total_count_row . '][description]" value="' . (isset($item['remarks']) ? htmlspecialchars($item['remarks']) : '') . '" placeholder="Description" class="expened-text">';
                $row .= '<input type="hidden" name="voucher[' . $total_count_row . '][type]" value="non-bank" placeholder="Description" class="expened-text">';

                $row .= '</td>';
                $row .= '</tr>';
                $total_count_row++;
            }

            if (isset($request->debit_total)) {

                $debit_total += $request->debit_total;

                $range = DB::table('acc_sub_gl_accounts')
                    ->where(function ($query) {
                        $query->whereRaw('LOWER(TRIM(sub_gl_acc)) LIKE LOWER(TRIM(?))', ['%bank%'])
                            ->orWhereRaw('LOWER(TRIM(sub_gl_acc)) LIKE LOWER(TRIM(?))', ['%ubl%']);
                    })
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%bank charges%'])
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%interest%'])
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%profit%'])
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%receivable%'])
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%tax%'])
                    ->get();
                    //    dd($result);
                if ($range) {
                    if ($range) {
                        $credit_row = [
                            'banks' => $range,
                            'project_code' => 'HUMC',
                            'remarks' => $result[0]['remarks'],
                        ];
                    }
                    // dd( $beneficiary_id );

                } else {
                    return response()->json(['status', false, 'message' => 'Your bank is not assign to this range: ' . $amount_credit . '', 'type' => 'Bank error']);
                }
            }

            $company_list = DB::select('select * from acc_companies');
            $vendor_list = DB::table('acc_vendor_profile')->get();
            $c_list = '<select class="form-select custom-select select2 dept_listing" style="text-align:center;" name="voucher[' . $count . '][department_code]">';
            $c_name = '';
            // dd($transaction[0]->company_code );

            foreach ($company_list as $item) {
                if ($transaction[0]->company_code === $item->company_code) {
                    $c_name = $item->company_name;

                    $c_list .= '<option value="' . $item->company_code . '" selected >' . $item->company_code . '</option>';
                } else {
                    $c_list .= '<option value="' . $item->company_code . '">' . $item->company_code . '</option>';
                }
            }

            $c_list .= '</select>';

            $e_list = '<select class="form-select custom-select select2 dept_listing" style="text-align:center;" name="voucher[' . $count . '][department_code]">';
            $e_detail = '';
            foreach ($vendor_list as $item) {
                if ($transaction[0]->beneficiary_id === $item->id) {
                    $e_detail = [
                        'name' => $item->vendor_company_name,
                        'bank_title' => $item->account_title ?? 'Not defined',
                        'account_no' => $item->bank_acc_number ?? 'Not defined',
                        'branch_code' => 'Not defined'
                    ];

                    $e_list .= '<option value="' . $item->id . '" selected >' . $item->id . '</option>';
                } else {
                    $e_list .= '<option value="' . $item->id . '">' . $item->id . '</option>';
                }
            }
            $e_list .= '</select>';

            $payment_mode = '<select class="form-select custom-select select2 dept_listing" style="text-align:center;" name="voucher[' . $count . '][department_code]">';
            $payments = [
                'online',
                'cash',
                'cheque'
            ];

            foreach ($payments as $item) {
                if ($transaction[0]->payment_mode === $item) {


                    $payment_mode .= '<option value="' . $item . '" selected >' . $item . '</option>';
                } else {
                    $payment_mode .= '<option value="' . $item . '">' . $item . '</option>';
                }
            }
            $payment_mode .= '</select>';
            $transaction_list = [];

            if ($request->isfirst == 1) {
                $transaction_list = DB::table('transactions as t')
                    ->where('t.t_type', '=', 'VI')  // Corrected 'like' condition
                    ->where('t.ums_transaction_id', '!=', $request->id)
                    ->where('t.beneficiary_id', $transaction[0]->beneficiary_id)
                    ->where('t.company_code', $transaction[0]->company_code)
                    // ->where('t.payment_mode', $transaction[0]->payment_mode)
                    ->get();
            }


            $acc_transaction_detail = DB::table('acc_transactions_detail')->where('transaction_id', $request->id)->get()->toArray();
            $document = '';
            $grn_nos = array_values(array_unique(array_column($acc_transaction_detail, "grn_no")));
            $fa_nos = array_values(array_unique(array_column($acc_transaction_detail, "fa_no")));
            $document .= ' <h2 style="text-align: center;text-decoration:underline">Vendor Invoice ' . $request->id . '</h2>';

            $document .= ' <h4 style="text-align: center;text-decoration:underline">Financial Advice</h4>';
            foreach ($fa_nos as $item) {
                $document .= ' <a  target="_blank" style="text-align:center;margin-bottom:5px" href="/pdf/financialadvice/' . $item . '">

                                <i style="color: #3a825f;" class="fas fa-print mr-4">  FA NO ' . $item . '</i>
                            </a>';
            }

            $document .= ' <h4 style="text-align: center;text-decoration:underline">Good Recieved Notes</h4>';
            $array = [];

            foreach ($grn_nos as $item) {
                $document .= ' <a  target="_blank" style="text-align:center;margin-bottom:5px" href="/goods/received/notes/pdf/' . $item . '">

                                <i style="color: #3a825f;" class="fas fa-print mr-4">  GRN NO ' . $item . '</i>
                            </a>';

                $grn_voucher = DB::table('goods_received_note')
                    ->join('goods_received_note_voucher', 'goods_received_note_voucher.grn_id', '=', 'goods_received_note.id')
                    ->where('goods_received_note.grn_no', $item)
                    ->get()->toArray();


                $array = array_merge($array, $grn_voucher);



            }
            //  dd($array);
            $rfq_nos = array_values(array_unique(array_column($grn_voucher, "rfq_no")));
            $loi_nos = array_values(array_unique(array_column($grn_voucher, "loi_no")));
            $po_nos = array_values(array_unique(array_column($grn_voucher, "po_no")));

            $document .= ' <h4 style="text-align: center;text-decoration:underline">Purchase Order</h4>';

            foreach ($po_nos as $item) {
                $document .= ' <a  target="_blank" style="text-align:center;margin-bottom:5px" href="/purchase_order/view/' . $item . '">

                                <i style="color: #3a825f;" class="fas fa-print mr-4">  PO NO ' . $item . '</i>
                            </a><br>';
            }
            $document .= ' <h4 style="text-align: center;text-decoration:underline">Request for Quotation</h4>';

            foreach ($rfq_nos as $item) {
                $document .= ' <a  target="_blank" style="text-align:center;margin-bottom:5px" href="/request/for/quotation/pdf/' . $item . '">

                                <i style="color: #3a825f;" class="fas fa-print mr-4">  RFQ NO ' . $item . '</i>
                            </a><br>';
            }

            $document .= ' <h4 style="text-align: center;text-decoration:underline">Letter of Indent</h4>';

            foreach ($loi_nos as $item) {
                $document .= ' <a  target="_blank" style="text-align:center;margin-bottom:5px" href="/letter/indent/pdf/' . $item . '">

                                <i style="color: #3a825f;" class="fas fa-print mr-4">  LOI NO ' . $item . '</i>
                            </a><br>';
            }


            $credit_total = (int) round($credit_total);


            return response()->json([
                'tax_credit_amount' => $tax_credit_amount,
                'result' => $result,
                'showAddRowButton' => $showAddRowButton,
                'debit_total' => $debit_total,
                'credit_total' => $credit_total,
                'company_list' => $c_list,
                'beneficiary_list' => $e_list,
                'seleted_company' => $c_name,
                'payment_list' => $payment_mode,
                'selected_beneficiary' => $e_detail,
                'row' => $row,
                'status' => true,
                't_list' => $transaction_list,
                'type' => 'VI',
                'credit_row' => $credit_row,
                'count' => $total_count_row,
                'document' => $document,
            ]);
        } else if ($request->type == 'RAPV') {
            // dd(1);
            $showAddRowButton = false;
            $credit_total = 0;
            $beneficiary_id = DB::table('request_for_advance_payment as t')
                ->join('acc_vendor_profile as e', 'e.id', '=', 't.vendor_id')
                ->where('t.rapv_no', '=', $request->id)
                ->select('t.vendor_id', 'e.*')
                ->first();
            $data['beneficiary_id'] = $beneficiary_id->vendor_id;
            $data['beneficiary_name'] = $beneficiary_id->vendor_company_name;
            $data['beneficiary_bank_title'] = $beneficiary_id->bank_title;
            $data['beneficiary_account_no'] = $beneficiary_id->bank_acc_number;
            $data['beneficiary_type'] = 'vendor';
            $data['payment_mode'] = '';
            $vendor_type = $beneficiary_id->vendor_type_code;
            $filer_status = DB::table('acc_activetaxpayerlist_offbr_incometax')
                ->where('ntn', $beneficiary_id->ntn_number)
                ->first();
            $cnic = str_replace("-", "", $beneficiary_id->owner_cnic_number);
            if (!isset($filer_status)) {
                $filer_status = DB::table('acc_activetaxpayerlist_offbr_incometax')
                    ->where('ntn', $cnic)
                    ->first();

                if (!isset($filer_status)) {
                    $filer_status = 'non_filer';

                }
            } else {
                $filer_status = 'filer';
            }

            $status = $filer_status == 'filer' ? 'TF' : 'TNF';
            $income_code = $beneficiary_id->income_code;
            // dd($status);
            $count = 0;
            $transaction = DB::table('request_for_advance_payment as t')
                ->join('request_for_advance_paymt_item as td', 'td.rapv_id', '=', 't.id')
                ->join('acc_items as item', 'item.item_code', '=', 'td.item_code')
                ->join('acc_sub_gl_accounts as sub', 'item.sub_gl_acc_code', '=', 'sub.sub_gl_acc_code')
                ->where('t.rapv_no', '=', $request->id)
                ->select('t.*', 'td.*', 'item.*', 'sub.sub_gl_acc as item_subgl', 'sub.sub_gl_acc_code as item_subgl_code', 't.sub_gl_acc_code as advance_code')
                ->get();
            $debit_row = []; // Initialize an empty array to store the final results
            $aggregated = []; // Associative array to track and aggregate values
            // dd($transaction);
            foreach ($transaction as $index => $item) {
                // dd($item);
                // Fetch the tax rate details based on conditions
                if (isset($income_code)) {
                    $tax_rate = DB::table('acc_withholding_tr_detail')
                        ->where('head_of_tax_section', $income_code)
                        ->where('tax_payer_status_code', $status)
                        ->where('vendor_type_code', $vendor_type)
                        ->where('tax_year', $year)
                        ->select('tax_rate', 'old_wtr_id')
                        ->first();

                    $item->tax_id = $tax_rate->old_wtr_id;
                    $item->tax_rate = $tax_rate->tax_rate;
                } else {
                    $expense = DB::table('acc_withholding_tr_detail')
                        ->where('sub_gl_acc_code', $item->item_subgl_code)
                        ->first();
                    // dd($vendor_type);

                    if (isset($expense)) {
                        $tax_rate = DB::table('acc_withholding_tr_detail')
                            ->where('head_of_tax_section', $expense->head_of_tax_section)
                            ->where('tax_payer_status_code', $status)
                            ->where('tax_rate', '!=', 0)
                            ->where('vendor_type_code', $vendor_type)
                            ->where('tax_year', $year)
                            ->select('tax_rate', 'old_wtr_id')
                            ->first();
                    } else {
                        $tax_rate = (object) ['tax_rate' => 0, 'old_wtr_id' => null]; // Default values
                    }
                    $item->tax_rate = $tax_rate->tax_rate;
                    $item->tax_id = $tax_rate->old_wtr_id;
                }
                $sub_gl = DB::table('acc_sub_gl_accounts')
                    ->where('sub_gl_acc_code', $item->advance_code)
                    ->select('acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                    ->first();

                $project_id = DB::table('acc_operating_units')
                    ->where('project_code', $item->project_id)
                    ->pluck('project_code')
                    ->first();

                $department = DB::table('acc_department')
                    ->where('department_code', $item->department_id)
                    ->select('department_code', 'department_name', 'faculty_code')
                    ->first();
                // dd($item);

                $institute = DB::table('acc_institute')
                    ->where('project_code', $project_id)
                    ->where('faculty_code', $department->faculty_code)
                    ->select('institute_code', 'institute_name')
                    ->first();
                //  dd($item->item_subgl_code);
                // Unique key based on the combination of relevant fields
                $key = $item->item_subgl_code . '-' . $item->tax_id . '-' . $item->tax_rate . '-' . $project_id . '-' . $department->department_code;

                // Check if the combination already exists in the aggregated array
                if (isset($aggregated[$key])) {
                    //  dd(1);
                    $aggregated[$key]['debit_amount'] += $item->total_purchase_price;
                } else {
                    // dd(2);
                    // Initialize a new entry in the aggregated array
                    $aggregated[$key] = [
                        'wht_rate' => $item->tax_rate,
                        'tax_id' => $item->tax_id,
                        'no' => $request->id,
                        'debit_amount' => $item->total_purchase_price,
                        'credit_amount' => 0,
                        'sub_gl_acc_code' => $item->advance_code,
                        'sub_gl_acc' => $sub_gl->sub_gl_acc,
                        'project_code' => $project_id,
                        'faculty' => $department->faculty_code,
                        'department_id' => $department->department_code,
                        'department_name' => $department->department_name,
                        'institute_code' => $institute->institute_code,
                        'remarks' => $item->description
                    ];
                }
            }
            // Convert the aggregated array to a list
            $debit_row = array_values($aggregated);
            // dd($debit_row);

            // dd($debit_row);
            $credit = [];
            $amount_credit = 0;
            $counts = 0;
            $amountsss = 0;
            $total_count_row = $request->count;
            foreach ($debit_row as $index => $item) {
                // dd($item);
                $projectKey = $item['project_code'];
                $counts = $counts + $index;
                $amount_credit = $item['debit_amount'];

                $range = DB::select("
                SELECT *
                FROM acc_range_assign_bank_for_payment
                WHERE ($amount_credit BETWEEN min_range AND max_range)
                    AND status = 'Active' FETCH FIRST 1 ROW ONLY");

                $dean_office = DB::table('acc_department')->where('department_name', '=', 'DEAN OFFICE')
                    ->where('faculty_code', '=', $item['faculty'])
                    ->select('department_code', 'department_name')
                    ->first();

                if ($range) {
                    if (!isset($credit[$projectKey])) {
                        $credit[$projectKey] = [
                            'project_code' => $projectKey,
                            'no' => $request->id,
                            'debit_amount' => 0,
                            'credit_amount' => 0,
                            'amount' => $amount_credit,
                            'sub_gl_acc_code' => $range[0]->sub_gl_acc_code,
                            'sub_gl_acc' => DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $range[0]->sub_gl_acc_code)->pluck('sub_gl_acc')->first(),
                            'department_id' => '',
                            'wht_rate' => $item['wht_rate'],
                            'tax_id' => $item['tax_id'],
                            'department_name' => '',
                            'faculty' => $item['faculty'],
                        ];
                    }
                } else {
                    return response()->json(['status', false, 'message' => 'Your bank is not assign to this range: ' . $amount_credit . '', 'type' => 'Bank error']);
                }
                $amount_credit = 0;
                $credit[$projectKey]['credit_amount'] += $item['debit_amount'];
            }
            //   dd($credit);
            foreach ($debit_row as $index => $item) {
                // dd($item);
                $projectKey = $item['project_code'];
                $counts = $counts + $index;
                $amount_credit = $item['debit_amount'];

                $range = DB::select("
            SELECT *
            FROM acc_range_assign_bank_for_payment
            WHERE ($amount_credit BETWEEN min_range AND max_range)
                AND status = 'Active' FETCH FIRST 1 ROW ONLY");

                $dean_office = DB::table('acc_department')->where('department_name', '=', 'DEAN OFFICE')
                    ->where('faculty_code', '=', $item['faculty'])
                    ->select('department_code', 'department_name')
                    ->first();

                if ($range) {
                    if (!isset($credit[$projectKey])) {
                        $credit[$projectKey] = [
                            'project_code' => $projectKey,
                            'no' => $request->id,
                            'debit_amount' => 0,
                            'credit_amount' => 0,
                            'amount' => $amount_credit,
                            'sub_gl_acc_code' => $range[0]->sub_gl_acc_code,
                            'sub_gl_acc' => DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $range[0]->sub_gl_acc_code)->pluck('sub_gl_acc')->first(),
                            'department_id' => $dean_office->department_code,
                            'wht_rate' => $item['wht_rate'],
                            'tax_id' => $item['tax_id'],
                            'department_name' => $dean_office->department_name,
                            'faculty' => $item['faculty'],
                        ];
                    }
                } else {
                    return response()->json(['status', false, 'message' => 'Your bank is not assign to this range: ' . $amount_credit . '', 'type' => 'Bank error']);
                }
                $amount_credit = 0;
                $credit[$projectKey]['credit_amount'] += $item['debit_amount'];
            }
            // $total_count_row = 0;
            // $total_count_row += count($debit_row);

            $itemsArray = array_map(function ($item) {
                return (array) $item;
            }, $debit_row);

            $result = array_merge($itemsArray, array_values($credit));

            // Sort the result array by project_id
            usort($result, function ($a, $b) {
                $projectComparison = strcmp($a['project_code'], $b['project_code']);
                if ($projectComparison !== 0) {
                    return $projectComparison;
                }

                // If project_id is the same, sort by debit_amount in descending order
                return $b['debit_amount'] - $a['debit_amount'];
            });

            $row = '';
            foreach ($debit_row as $index => $item) {
                // dd($item);
                // if ($index == 0) {
                //     dd($item['department_id']);

                // }
                $departments = DB::table('acc_department')
                    ->join('acc_faculties', 'acc_faculties.faculty_code', '=', 'acc_department.faculty_code')
                    ->select('acc_department.department_code', 'acc_department.department_name')
                    ->where('acc_department.faculty_code', $item['faculty'])
                    ->get();

                $debit_total += $item['debit_amount'];
                $credit_total += $item['credit_amount'];
                $row .= '<tr>';
                $row .= '<td style="text-align:center;pdebit_rowing: 18px;">';
                $row .= '<input type="hidden" name="voucher[' . $total_count_row . '][indicate]" value="rapv">';

                // $row .= '<input type="checkbox" class="deleteRowbyCheckbox">';
                $row .= '</td>';
                // $row  .= '<input type="text" name="voucher[' . $count . '][budget_group_acc_code]" value="' . $product->group_acc_id . '">';
                // $row  .= '<input type="text" name="voucher[' . $count . '][group_acc_code]" value="' . $group_acc_code . '">';
                $row .= '<td align="center">';
                $row .= '<input type="text" value="' . ($item['no']) . '"  name="voucher[' . $total_count_row . '][invoice_no]" readonly placeholder="Invoice No." class="form-control" style="min-width: 100px">';
                $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<input type="text" value="' . ($item['sub_gl_acc_code']) . '" name="voucher[' . $total_count_row . '][sub_gl_acc_code]" class="form-control" style="min-width: 100px" readonly >';
                $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<input type="text" class="expened-text" style="min-width: 200px" readonly value="' . ($item['sub_gl_acc']) . '" />';
                $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<input type="text" class="expened-text" name="voucher[' . $total_count_row . '][project_code]" value="' . ($item['project_code']) . '" readonly>';
                $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<input type="text" class="expened-text" name="voucher[' . $total_count_row . '][institute_code]" value="' . ($item['institute_code'] ?? '') . '" readonly>';
                $row .= '</td>';
                $row .= '<td align="center">';
                // $row .= '<select class="form-select custom-select select2 dept_listing" style="text-align:center;" name="voucher[' . $total_count_row . '][department_code]">';

                // foreach ($departments as $department) {
                //     if ($item['department_id'] === $department->department_code) {

                //         $row .= '<option value="' . $department->department_code . '" selected >' . $department->department_name . ' - (' . $department->department_code . ')</option>';
                //     } else {
                //         $row .= '<option value="' . $department->department_code . '">' . $department->department_name . ' - (' . $department->department_code . ')</option>';
                //     }
                // }
                // $row .= '</select>';
                $row .= '<h6><strong>' . $item['department_name'] . '</strong>( ' . $item['faculty'] . ' )</h6>';
                $row .= '<input type="hidden" name="voucher[' . $total_count_row . '][department_code]" value="' . $item['department_id'] . '">';
                $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<input type="text" name="voucher[' . $total_count_row . '][cash]" value=""  placeholder="cheque no" value="0" class="form-control input5" style="min-width: 100px" >';
                $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<input type="hidden" class="form-control" style="min-width: 100px" name="voucher[' . $total_count_row . '][tax_id]" value="' . ($item['tax_id']) . '"  placeholder="WHT Rate" readonly>
            <input type="text" class="form-control" style="min-width: 100px" name="voucher[' . $total_count_row . '][wht_rate]" value="' . ($item['wht_rate']) . '"  placeholder="WHT Rate" readonly>';
                $row .= '</td>';
                // $row .= '<td align="center">';
                // $row .= '<input type="text" name="voucher[' . $total_count_row . '][wht_amount_dr]" placeholder="WHT Amount CR" class="form-control" readonly style="min-width: 100px">';
                // $row .= '</td>';
                // $row .= '<td align="center">';
                // $row .= '<input type="text" name="voucher[' . $total_count_row . '][wht_amount_cr]" placeholder="WHT Amount CR" readonly class="form-control" readonly style="min-width: 100px">';
                // $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<input type="number" name="voucher[' . $total_count_row . '][debit_amount]" placeholder="0.00" value="' . ($item['debit_amount'] ?? '') . '" readonly class="form-control input4" style="min-width: 100px">';
                $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<input type="number" name="voucher[' . $total_count_row . '][credit_amount]" value="' . ($item['credit_amount'] ?? '') . '"  placeholder="0.00" value="0" class="form-control input5" style="min-width: 100px" readonly>';
                $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<input type="text" name="voucher[' . $total_count_row . '][description]" value="" placeholder="Description" class="expened-text">';
                $row .= '<input type="hidden" name="voucher[' . $total_count_row . '][type]" value="non-bank" placeholder="Description" class="expened-text">';

                $row .= '</td>';
                $row .= '</tr>';
                $total_count_row++;
            }

            if (isset($request->debit_total)) {
                $debit_total += $request->debit_total;
                $range = DB::table('acc_sub_gl_accounts')
                    ->where(function ($query) {
                        $query->whereRaw('LOWER(TRIM(sub_gl_acc)) LIKE LOWER(TRIM(?))', ['%bank%'])
                            ->orWhereRaw('LOWER(TRIM(sub_gl_acc)) LIKE LOWER(TRIM(?))', ['%ubl%']);
                    })
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%bank charges%'])
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%interest%'])
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%profit%'])
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%receivable%'])
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%tax%'])
                    ->get();

                // dd($range);
                if ($range) {
                    $credit_row = [
                        'banks' => $range,
                        'project_code' => 'HUMC'
                    ];
                    // foreach ($result as $index => $item) {
                    //     // dd($result);
                    //     if ($result[$index]['debit_amount'] == 0) {
                    //         $result[$index]['sub_gl_acc_code'] = $range[0]->sub_gl_acc_code;
                    //         $result[$index]['sub_gl_acc'] = DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $range[0]->sub_gl_acc_code)->pluck('sub_gl_acc')->first();
                    //     }
                    // }
                } else {
                    return response()->json(['status', false, 'message' => 'Your bank is not assign to this range: ' . $amount_credit . '', 'type' => 'Bank error']);
                }
            }

            $company_list = DB::select('select * from acc_companies');
            $vendor_list = DB::table('acc_vendor_profile')->get();
            $c_list = '<select class="form-select custom-select select2 dept_listing" style="text-align:center;" name="voucher[' . $count . '][department_code]">';
            $c_name = '';
            foreach ($company_list as $item) {
                if ($transaction[0]->company_code === $item->company_code) {
                    $c_name = $item->company_name;

                    $c_list .= '<option value="' . $item->company_code . '" selected >' . $item->company_code . '</option>';
                } else {
                    $c_list .= '<option value="' . $item->company_code . '">' . $item->company_code . '</option>';
                }
            }

            $c_list .= '</select>';

            $e_list = '<select class="form-select custom-select select2 dept_listing" style="text-align:center;" name="voucher[' . $count . '][department_code]">';
            $e_detail = '';
            foreach ($vendor_list as $item) {
                if ($transaction[0]->vendor_id === $item->id) {
                    $e_detail = [
                        'name' => $item->vendor_company_name,
                        'bank_title' => $item->bank_title ?? 'Not defined',
                        'account_no' => $item->bank_acc_number ?? 'Not defined',
                        'branch_code' => 'Not defined'
                    ];

                    $e_list .= '<option value="' . $item->id . '" selected >' . $item->id . '</option>';
                } else {
                    $e_list .= '<option value="' . $item->id . '">' . $item->id . '</option>';
                }
            }
            $e_list .= '</select>';

            // $payment_mode = '<select class="form-select custom-select select2 dept_listing" style="text-align:center;" name="voucher[' . $count . '][department_code]">';
            // $payments = [
            //     'online',
            //     'cash',
            //     'cheque'
            // ];

            // foreach ($payments as $item) {
            //     if ($transaction[0]->payment_mode === $item) {


            //         $payment_mode .= '<option value="' . $item . '" selected >' . $item . '</option>';
            //     } else {
            //         $payment_mode .= '<option value="' . $item . '">' . $item . '</option>';
            //     }
            // }
            // $payment_mode .= '</select>';
            $transaction_list = [];



            $acc_transaction_detail = DB::table('acc_transactions_detail')->where('transaction_id', $request->id)->get()->toArray();
            $document = '';
            $grn_nos = array_values(array_unique(array_column($acc_transaction_detail, "grn_no")));
            $fa_nos = array_values(array_unique(array_column($acc_transaction_detail, "fa_no")));
            $document .= ' <h2 style="text-align: center;text-decoration:underline">Vendor Invoice ' . $request->id . '</h2>';

            $document .= ' <h4 style="text-align: center;text-decoration:underline">Financial Advice</h4>';
            foreach ($fa_nos as $item) {
                $document .= ' <a  target="_blank" style="text-align:center;margin-bottom:5px" href="/pdf/financialadvice/' . $item . '">

                            <i style="color: #3a825f;" class="fas fa-print mr-4">  FA NO ' . $item . '</i>
                        </a>';
            }

            $document .= ' <h4 style="text-align: center;text-decoration:underline">Good Recieved Notes</h4>';
            $array = [];

            foreach ($grn_nos as $item) {
                $document .= ' <a  target="_blank" style="text-align:center;margin-bottom:5px" href="/goods/received/notes/pdf/' . $item . '">

                            <i style="color: #3a825f;" class="fas fa-print mr-4">  GRN NO ' . $item . '</i>
                        </a>';

                $grn_voucher = DB::table('goods_received_note')
                    ->join('goods_received_note_voucher', 'goods_received_note_voucher.grn_id', '=', 'goods_received_note.id')
                    ->where('goods_received_note.grn_no', $item)
                    ->get()->toArray();


                $array = array_merge($array, $grn_voucher);



            }
            //  dd($array);
            $rfq_nos = array_values(array_unique(array_column($grn_voucher, "rfq_no")));
            $loi_nos = array_values(array_unique(array_column($grn_voucher, "loi_no")));
            $po_nos = array_values(array_unique(array_column($grn_voucher, "po_no")));

            $document .= ' <h4 style="text-align: center;text-decoration:underline">Purchase Order</h4>';

            foreach ($po_nos as $item) {
                $document .= ' <a  target="_blank" style="text-align:center;margin-bottom:5px" href="/purchase_order/view/' . $item . '">

                            <i style="color: #3a825f;" class="fas fa-print mr-4">  PO NO ' . $item . '</i>
                        </a><br>';
            }
            $document .= ' <h4 style="text-align: center;text-decoration:underline">Request for Quotation</h4>';

            foreach ($rfq_nos as $item) {
                $document .= ' <a  target="_blank" style="text-align:center;margin-bottom:5px" href="/request/for/quotation/pdf/' . $item . '">

                            <i style="color: #3a825f;" class="fas fa-print mr-4">  RFQ NO ' . $item . '</i>
                        </a><br>';
            }

            $document .= ' <h4 style="text-align: center;text-decoration:underline">Letter of Indent</h4>';

            foreach ($loi_nos as $item) {
                $document .= ' <a  target="_blank" style="text-align:center;margin-bottom:5px" href="/letter/indent/pdf/' . $item . '">

                            <i style="color: #3a825f;" class="fas fa-print mr-4">  LOI NO ' . $item . '</i>
                        </a><br>';
            }


            // dd($result);

            return response()->json([
                'result' => $result,
                'debit_total' => $debit_total,
                'credit_total' => $credit_total,
                'company_list' => $c_list,
                'beneficiary_list' => $e_list,
                'seleted_company' => $c_name,
                'showAddRowButton' => $showAddRowButton,
                // 'payment_list' => $payment_mode,
                'selected_beneficiary' => $e_detail,
                'row' => $row,
                'status' => true,
                't_list' => $transaction_list,
                'type' => 'RAPV',
                'credit_row' => $credit_row,
                'count' => $total_count_row,
                'document' => $document,
            ]);
        } else if ($request->type == 'RFAP' && $status->submit_type == 'auto') {
            $showAddRowButton = false;
            $credit_total = 0;

            $document = '';
            $beneficiary_id = DB::table('acc_advance_payment_to_employee as t')
                ->join('employees as e', 'e.emp_id', '=', 't.emp_id')
                ->where('t.rfap_no', '=', $request->id)
                ->select('t.emp_id as beneficiary_id', 't.company_code', 'e.*')
                ->first();
            // dd( $beneficiary_id);

            $data['beneficiary_id'] = $beneficiary_id->beneficiary_id;
            $data['beneficiary_name'] = $beneficiary_id->emp_name;
            $data['beneficiary_bank_title'] = $beneficiary_id->emp_name;
            $data['beneficiary_account_no'] = $beneficiary_id->account_no;
            $data['beneficiary_branch_code'] = $beneficiary_id->branch_code;
            $data['beneficiary_type'] = 'employee';
            $data['payment_mode'] = 'online';
            $count = 0;
            $total_count_row = $request->count;

            $item = DB::table('acc_advance_payment_to_employee as t')
                ->where('t.rfap_no', '=', $request->id)
                ->first();
            $index = 0;

            $debit_row[$index]['no'] = $request->id;
            $debit_row[$index]['debit_amount'] = $item->advance_amount;
            $amount = $item->advance_amount;
            $debit_row[$index]['credit_amount'] = 0;

            $sub_gl = DB::table('acc_sub_gl_accounts')
                ->join('detail_chart_of_accounts', 'detail_chart_of_accounts.detail_account_id', '=', 'acc_sub_gl_accounts.old_gl_id1')
                ->where('acc_sub_gl_accounts.sub_gl_acc_code', '=', $item->sub_gl_acc_code)
                ->select('acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                ->first();
            // dd($sub_gl );

            $debit_row[$index]['sub_gl_acc_code'] = $item->sub_gl_acc_code;
            $debit_row[$index]['sub_gl_acc'] = $sub_gl->sub_gl_acc;
            $project = DB::table('acc_institute')->where('institute_code', $beneficiary_id->ums_institute)->first();

            $debit_row[$index]['project_code'] = $project->project_code;
            $debit_row[$index]['faculty'] = $project->faculty_code;
            $debit_row[$index]['department_id'] = '';
            $debit_row[$index]['department_name'] = '';
            $debit_row[$index]['institute_code'] = $beneficiary_id->ums_institute;
            // $debit_row[$index]['institute_code'] = $institute->institute_code;
            $debit_row[$index]['remarks'] = $item->description;
            $count = $index;


            // dd($debit_row);

            $credit = [];
            $amount_credit = 0;
            foreach ($debit_row as $index => $item) {
                $projectKey = $item['project_code'];
                $amount_credit += $item['debit_amount'];

                $range = DB::table('acc_sub_gl_accounts')
                    ->where(function ($query) {
                        $query->whereRaw('LOWER(TRIM(sub_gl_acc)) LIKE LOWER(TRIM(?))', ['%bank%'])
                            ->orWhereRaw('LOWER(TRIM(sub_gl_acc)) LIKE LOWER(TRIM(?))', ['%ubl%']);
                    })
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%bank charges%'])
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%interest%'])
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%profit%'])
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%receivable%'])
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%tax%'])
                    ->get();


                // $dean_office = DB::table('acc_department')->where('department_name', '=', 'DEAN OFFICE')
                //     ->where('faculty_code', '=', $item['faculty'])
                //     ->select('department_code', 'department_name')
                //     ->first();
                if ($item['faculty'] != 'ADMIN') {
                    $dean_office = DB::table('acc_department')->where('department_name', '=', 'DEAN OFFICE')
                        ->where('faculty_code', '=', $item['faculty'])
                        // ->pluck('department_code')
                        ->first();
                } else {
                    $dean_office = DB::table('acc_department')->where('department_code', '=', $item['department_id'])->first();
                }
                // dd( $item['department_id']);
                if (!empty($range)) {
                    if (!isset($credit[$projectKey])) {
                        $credit[$projectKey] = [
                            'project_code' => $projectKey,
                            'no' => $request->id,
                            'debit_amount' => 0,
                            'credit_amount' => 0,
                            'amount' => $amount_credit,
                            'sub_gl_acc_code' => $range[0]->sub_gl_acc_code,
                            'sub_gl_acc' => DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $range[0]->sub_gl_acc_code)->pluck('sub_gl_acc')->first(),
                            'department_id' => '',
                            'department_name' => '',
                            'faculty' => $item['faculty'],
                        ];
                    }
                } else {
                    return response()->json(['status', false, 'message' => 'Your bank is not assign to this range: ' . $amount_credit . '', 'type' => 'Bank error']);
                }

                $credit[$projectKey]['credit_amount'] = $item['debit_amount'];

                $amount_credit = 0;
            }
            $itemsArray = array_map(function ($item) {
                return (array) $item;
            }, $debit_row);

            $result = array_merge($itemsArray, array_values($credit));

            // Sort the result array by project_id
            usort($result, function ($a, $b) {
                $projectComparison = strcmp($a['project_code'], $b['project_code']);
                if ($projectComparison !== 0) {
                    return $projectComparison;
                }

                // If project_id is the same, sort by debit_amount in descending order
                return $b['debit_amount'] - $a['debit_amount'];
            });
            $sub_gl_acc = DB::table('acc_sub_gl_accounts')->get();
            //    dd($sub_gl_acc);
            $row = '';
            foreach ($debit_row as $index => $item) {
                // if ($index == 0) {
                //     dd($item['department_id']);

                // }
                // dd( $item);
                $departments = DB::table('acc_department')
                    ->join('acc_faculties', 'acc_faculties.faculty_code', '=', 'acc_department.faculty_code')
                    ->select('acc_department.department_code', 'acc_department.department_name')
                    ->where('acc_department.faculty_code', $item['faculty'])
                    ->get();

                $debit_total += $item['debit_amount'];
                $credit_total += $item['credit_amount'];
                $row .= '<tr>';
                $row .= '<td style="text-align:center;pdebit_rowing: 18px;">';
                // $row .= '<input type="checkbox" class="deleteRowbyCheckbox">';
                $row .= '</td>';
                // $row  .= '<input type="text" name="voucher[' . $count . '][budget_group_acc_code]" value="' . $product->group_acc_id . '">';
                // $row  .= '<input type="text" name="voucher[' . $count . '][group_acc_code]" value="' . $group_acc_code . '">';
                $row .= '<td align="center">';
                $row .= '<input type="text" value="' . ($item['no'] ?? '') . '"  name="voucher[' . $total_count_row . '][invoice_no]" readonly placeholder="Invoice No." class="form-control" style="min-width: 100px">';
                $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<select  class="form-select custom-select select2 group_acc_listing"  name="voucher[' . $total_count_row . '][sub_gl_acc_code] >" ';
                foreach ($sub_gl_acc as $val) {
                    if ($item['sub_gl_acc_code'] == $val->sub_gl_acc_code) {
                        $row .= '<option value="' . $val->sub_gl_acc_code . '"  selected  >' . $val->sub_gl_acc . ' - (' . $val->sub_gl_acc_code . ')</option>';
                    } else {
                        $row .= '<option value="' . $val->sub_gl_acc_code . '"   >' . $val->sub_gl_acc . ' - (' . $val->sub_gl_acc_code . ')</option>';
                    }
                }
                $row .= '</select>';
                $row .= '</td>';
                // $row .= '<td align="center">';
                // $row .= '<input type="text" class="expened-text" style="min-width: 200px" readonly value="' . ($item['sub_gl_acc']) . '" />';
                // $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<input type="text" class="expened-text" name="voucher[' . $total_count_row . '][project_code]" value="' . ($item['project_code']) . '" readonly>';
                $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<input type="text" class="expened-text" name="voucher[' . $total_count_row . '][institute_code]" value="' . ($item['institute_code'] ?? '') . '" readonly>';
                $row .= '</td>';
                $row .= '<td align="center">';
                // $row .= '<select class="form-select custom-select select2 dept_listing" style="text-align:center;" name="voucher[' . $total_count_row . '][department_code]">';

                // foreach ($departments as $department) {
                //     if ($item['department_id'] === $department->department_code) {

                //         $row .= '<option value="' . $department->department_code . '" selected >' . $department->department_name . ' - (' . $department->department_code . ')</option>';
                //     } else {
                //         $row .= '<option value="' . $department->department_code . '">' . $department->department_name . ' - (' . $department->department_code . ')</option>';
                //     }
                // }
                // $row .= '</select>';
                $row .= '<h6><strong>' . $item['department_name'] . '</strong>( ' . $item['faculty'] . ' )</h6>';
                $row .= '<input type="hidden" name="voucher[' . $total_count_row . '][department_code]" value="' . $item['department_id'] . '">';
                $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<input type="text" name="voucher[' . $total_count_row . '][cash]" value=""  placeholder="cheque no" value="0" class="form-control input5" style="min-width: 100px" >';
                $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<input type="text" class="form-control" style="min-width: 100px" name="voucher[' . $total_count_row . '][wht_rate]" value=0 placeholder="WHT Rate" readonly>';
                $row .= '</td>';
                // $row .= '<td align="center">';
                // $row .= '<input type="text" name="voucher[' . $total_count_row . '][wht_amount_dr]" placeholder="WHT Amount CR" class="form-control" readonly style="min-width: 100px">';
                // $row .= '</td>';
                // $row .= '<td align="center">';
                // $row .= '<input type="text" name="voucher[' . $total_count_row . '][wht_amount_cr]" placeholder="WHT Amount CR" readonly class="form-control" readonly style="min-width: 100px">';
                // $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<input type="number" name="voucher[' . $total_count_row . '][debit_amount]" placeholder="0.00" value="' . ($item['debit_amount'] ?? '') . '" readonly class="form-control input4" style="min-width: 100px">';
                $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<input type="number" name="voucher[' . $total_count_row . '][credit_amount]" value="' . ($item['credit_amount'] ?? '') . '"  placeholder="0.00" value="0" class="form-control input5" style="min-width: 100px" readonly>';
                $row .= '</td>';
                $row .= '<td align="center">';
                $row .= '<input type="text" name="voucher[' . $total_count_row . '][description]" value="" placeholder="Description" class="expened-text">';
                $row .= '<input type="hidden" name="voucher[' . $total_count_row . '][type]" value="non-bank" placeholder="Description" class="expened-text">';

                $row .= '</td>';
                $row .= '</tr>';
                $total_count_row++;
            }
            // dd($row);
            if (isset($request->debit_total)) {
                $debit_total += $request->debit_total;
                $range = DB::table('acc_sub_gl_accounts')
                    ->where(function ($query) {
                        $query->whereRaw('LOWER(TRIM(sub_gl_acc)) LIKE LOWER(TRIM(?))', ['%bank%'])
                            ->orWhereRaw('LOWER(TRIM(sub_gl_acc)) LIKE LOWER(TRIM(?))', ['%ubl%']);
                    })
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%bank charges%'])
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%interest%'])
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%profit%'])
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%receivable%'])
                    ->whereRaw('LOWER(TRIM(sub_gl_acc)) NOT LIKE LOWER(TRIM(?))', ['%tax%'])
                    ->get();

                if ($range) {
                    $credit_row = [
                        'banks' => $range,
                        'project_code' => 'HUMC'
                    ];
                    // foreach ($result as $index => $item) {
                    //     // dd($result);
                    //     if ($result[$index]['debit_amount'] == 0) {
                    //         $result[$index]['sub_gl_acc_code'] = $range[0]->sub_gl_acc_code;
                    //         $result[$index]['sub_gl_acc'] = DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $range[0]->sub_gl_acc_code)->pluck('sub_gl_acc')->first();
                    //     }
                    // }
                } else {
                    return response()->json(['status', false, 'message' => 'Your bank is not assign to this range: ' . $amount_credit . '', 'type' => 'Bank error']);
                }
            }

            $company_list = DB::select('select * from acc_companies');
            $employee_list = DB::table('employees')->where('emp_status', 'Active')->get();
            $c_list = '<select class="form-select custom-select select2 dept_listing" style="text-align:center;" name="voucher[' . $count . '][department_code]">';
            $c_name = '';

            foreach ($company_list as $item) {
                if ($beneficiary_id->company_code === $item->company_code) {
                    $c_name = $item->company_name;

                    $c_list .= '<option value="' . $item->company_code . '" selected >' . $item->company_code . '</option>';
                } else {
                    $c_list .= '<option value="' . $item->company_code . '">' . $item->company_code . '</option>';
                }
            }

            $c_list .= '</select>';
            $e_list = '<select class="form-select custom-select select2 dept_listing" style="text-align:center;" name="voucher[' . $count . '][department_code]">';
            $e_detail = '';

            foreach ($employee_list as $item) {
                if ($beneficiary_id->beneficiary_id === $item->emp_id) {
                    $e_detail = [
                        'name' => $item->emp_name,
                        'bank_title' => $item->emp_name,
                        'account_no' => $item->account_no,
                        'branch_code' => $item->branch_code
                    ];

                    $e_list .= '<option value="' . $item->emp_id . '" selected >' . $item->emp_id . '</option>';
                } else {
                    $e_list .= '<option value="' . $item->emp_id . '">' . $item->emp_id . '</option>';
                }
            }

            $e_list .= '</select>';
            $payment_mode = '<select class="form-select custom-select select2 dept_listing" style="text-align:center;" name="voucher[' . $count . '][department_code]">';
            $payments = [
                'online',
                'cash',
                'cheque'
            ];

            foreach ($payments as $item) {
                if ($data['payment_mode'] === $item) {

                    $payment_mode .= '<option value="' . $item . '" selected >' . $item . '</option>';
                } else {
                    $payment_mode .= '<option value="' . $item . '">' . $item . '</option>';
                }
            }

            $payment_mode .= '</select>';
            $transaction_list = [];

            if ($request->isfirst == 1) {
                $transaction_list = DB::table('acc_advance_payment_to_employee as t')
                    ->where('t.rfap_no', '!=', $request->id)
                    ->where('t.emp_id', $beneficiary_id->beneficiary_id)
                    ->where('t.company_code', $beneficiary_id->company_code)

                    ->select('t.rfap_no as ums_transaction_id')
                    ->distinct()
                    ->get();
                // dd( $transaction_list);
            }

            return response()->json([
                'result' => $result,
                'showAddRowButton' => $showAddRowButton,
                'debit_total' => $debit_total,
                'credit_total' => $credit_total,
                'company_list' => $c_list,
                'beneficiary_list' => $e_list,
                'seleted_company' => $c_name,
                'payment_list' => $payment_mode,
                'selected_beneficiary' => $e_detail,
                'row' => $row,
                'status' => true,
                't_list' => $transaction_list,
                'type' => 'RAFP',
                'credit_row' => $credit_row,
                'count' => $total_count_row,
                'document' => $document,
            ]);
        }
    }

    function store(Request $request)
    {
        // dd( $request->all() );

        $result_cms = json_decode($request->cms_result, true);
        $all_document = $request->all_documents;
        $rules = [
            // "date" => 'required',
            'assign_company' => 'required',
            'assign_beneficiary_id' => 'required',
            'voucher' => 'required',
            'pay_to' => 'required'
        ];

        $messages = [
            'pay_to.required' => 'The Pay to field is not generated.',
            'budget_year.required' => 'The budget year field is required.',
            'date.required' => 'The date field is required.',
            'assign_company.required' => 'The company field is required.',
            'assign_beneficiary_id.required' => 'The beneficiaryfield is required.',
            'assign_faculty.required' => 'The faculty field is required.',
            'voucher.required' => 'The Voucher data required',
        ];
        //  dd($request->all());
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {

            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first()
            ]);
        }

        try {
            DB::beginTransaction();
            // dd($request->all());
            $transaction_id = DB::table('transactions')->max('transaction_id');
            // $bpv = DB::table('transactions')->max('ums_transaction_id');
            // $bpv_id = explode("-", $bpv);
            // $new_ums_transaction_id = $bpv != null && $bpv_id[0] == 'BPV' ? $bpv_id[1] + 1 : 1;
            // $new_ums_transaction_id = 'BPV-' . $new_ums_transaction_id;
            $transaction = [];
            $transaction_details = [];
            $value = DB::table('transactions')
                ->select(DB::raw('MAX(TO_NUMBER(UMS_TRANSACTION_ID)) as UMS_TRANSACTION_ID'))
                ->value('UMS_TRANSACTION_ID');

            // $ums_transaction_id =
            $new_ums_transaction_id = $value + 1;
            $resultArray = [];
            $resultArray1 = [];
            $total_debit = 0;
            $total_credit = 0;

            $project_credit_distriution = [];
            // dd($request->voucher);
            foreach ($request->voucher as $key => $value) {
                # code...

                if (!isset($project_credit_distriution[$value['project_code']])) {
                    $total_debit += isset($value['debit_amount']) ? $value['debit_amount'] : 0;
                    $total_credit += isset($value['credit_amount']) ? $value['credit_amount'] : 0;
                    $project_credit_distriution[$value['project_code']]['debit'] = isset($value['debit_amount']) ? $value['debit_amount'] : 0;
                    $project_credit_distriution[$value['project_code']]['credit'] = isset($value['credit_amount']) ? $value['credit_amount'] : 0;

                } else {
                    $total_debit += isset($value['debit_amount']) ? $value['debit_amount'] : 0;
                    $total_credit += isset($value['credit_amount']) ? $value['credit_amount'] : 0;
                    $project_credit_distriution[$value['project_code']]['debit'] += isset($value['debit_amount']) ? $value['debit_amount'] : 0;
                    $project_credit_distriution[$value['project_code']]['credit'] += isset($value['credit_amount']) ? $value['credit_amount'] : 0;


                }
            }
            // dd($total_debit);

            if ($total_debit != $total_credit) {
                return response()->json([
                    'status' => false,
                    'message' => 'CREDIT AND DEBIT IS NOT BALANCED'
                ]);
            }
            //    dd(1);
            foreach ($request->voucher as $key => $value) {
                # code...
                if ($value['type'] == 'non-bank') {
                    $resultArray1[] = [
                        "invoice_no" => $value['invoice_no'],
                        "sub_gl_acc_code" => $value['sub_gl_acc_code'],
                        "project_code" => $value['project_code'],
                        "institute_code" => $value['institute_code'],
                        "department_code" => $value['department_code'],
                        "tax_id" => $value['tax_id'] ?? null,
                        "wht_rate" => $value['wht_rate'],
                        "debit_amount" => $value['debit_amount'],
                        "credit_amount" => $value['credit_amount'],
                        "remarks" => $value['description'],
                        "type" => $value['type'],


                    ];
                }

            }
            $bank_subgl_code = '';
            $bank_subgl = '';
            $description = '';
            $cash = '';
            foreach ($request->voucher as $key => $entry) {

                $projectCode = $entry['project_code'];


                if ($entry['type'] === 'non-bank') {
                    if (!isset($resultArray[$projectCode])) {
                        $resultArray[$projectCode] = [
                            'credit_value' => 0,
                            "sub_gl_acc_code" => 0,
                            "sub_gl_acc" => 0,

                        ];
                    }



                    $resultArray[$projectCode]['credit_value'] += $entry['debit_amount'] - $entry['credit_amount'];
                } else {
                    $bank_subgl_code = $entry['sub_gl_acc_code'];
                    $bank_subgl = $entry['sub_gl_acc'];
                    $description = $entry['description'];
                    $cash = $entry['cash'];


                }



            }
            foreach ($resultArray as $key => $value) {
                # code...
                // dd($value);
                $resultArray[$key]['sub_gl_acc_code'] = $bank_subgl_code;
                $resultArray[$key]['sub_gl_acc'] = $bank_subgl;
                $resultArray[$key]['description'] = $description;
                $resultArray[$key]['cash'] = $cash;

            }

            // dd($resultArray);
            $cms_bank = [];
            foreach ($resultArray as $projectCode => $data) {
                $count = count($request->voucher);
                // dd($request->voucher);

                $cms_bank[] = [
                    "project_code" => $projectCode,
                    "credit_amount" => $data['credit_value'],
                    "debit_amount" => 0,
                    "sub_gl_acc_code" => $data['sub_gl_acc_code'],
                    "remarks" => $data['description'],
                    "sub_gl_acc" => $data['sub_gl_acc'],
                    "cash" => $data['cash'],


                ];
            }
            // dd($cms_bank);

            $result_cms_1 = array_merge($resultArray1, $cms_bank);
            // dd( $result_cms_1);
            foreach ($result_cms_1 as $index => $item) {

                $project_id = DB::table('acc_operating_units')->where('project_code', '=', $item['project_code'])->pluck('old_project_id')->first();
                $voucher_type_serial = DB::table('transactions')->where('voucher_type', 'JV')
                    ->where('project_id', $project_id)
                    ->max('voucher_type_sno');
                // Use project_id as the key in the $transaction array
                $projectKey = $project_id;
                $v_voucher_type_sno = 0;

                // Check if the project_id already exists in the $transaction array
                if (isset($transaction[$projectKey])) {
                } else {
                    $transaction_id = $transaction_id + 1;
                    $voucher_type_serial = $voucher_type_serial + 1;
                    $transaction[$projectKey] = [
                        'invoice_no' => $item['invoice_no'] ?? null,
                        'company_code' => $request->assign_company,
                        'transaction_id' => $transaction_id,
                        'ums_transaction_id' => $new_ums_transaction_id,
                        't_type' => 'BPV',
                        // 'transaction_date' => date('Y-m-d', strtotime($request->posting_date)),
                        'project_id' => $project_id,
                        'voucher_type' => 'BP',
                        'beneficiary_id' => $request->assign_beneficiary_id,
                        'payment_mode' => $request->assign_payment_mode,
                        'voucher_type_sno' => $voucher_type_serial,
                        'transaction_narration' => $item['remarks'] ?? null,
                        'entry_user' => auth()->id(),
                        'entry_date' => date('Y-m-d'),
                        'transaction_date' => date('Y-m-d', strtotime($request->posting_date)),
                        'entry_time' => now()->format('H:i'),
                        'ledger_type' => 'Normal', // Use transaction_id as voucher_type_sno or adjust as needed
                    ];
                }

                // Add the trans    action data to the $transaction array using project_id as the key


                $result = DB::table('transactions')
                    ->select(DB::raw('COALESCE(MAX(voucher_type_sno), 0) + 1 as v_voucher_type_sno'))
                    ->where('voucher_type', $transaction[$projectKey]['voucher_type'])
                    ->where('project_id', $transaction[$projectKey]['project_id'])
                    ->first();

                $transaction[$projectKey]['voucher_type_sno'] = $result->v_voucher_type_sno;
            }

            $transaction = array_values($transaction);
            //    dd($transaction);
            foreach ($transaction as $key => $value) {
                DB::table('transactions')->insert($value);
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
                        $file->move(public_path() . '/bank_payment/docs/', $filename);

                    }
                }
            }
            // dd($result_cms_1);/
            foreach ($result_cms_1 as $k => $v) {
                // dd($result_cms_1);

                $project_id = DB::table('acc_operating_units')->where('project_code', '=', $v['project_code'])->pluck('old_project_id')->first();

                $filteredTransactions = array_filter($transaction, function ($transaction) use ($project_id) {
                    return $transaction['project_id'] == $project_id;
                });

                $transactionIds = array_column($filteredTransactions, 'transaction_id');
                // dd($transactionIds);
                if (isset($v['department_code'])) {


                    $department_id = DB::table('acc_department')
                        ->where('department_code', '=', $v['department_code'])
                        ->pluck('old_departments_id1')
                        ->first();

                    $ums_faculty_code = DB::table('acc_department')
                        ->where('department_code', $v['department_code'])
                        ->pluck('faculty_code')
                        ->first();

                    $faculty_id = DB::table('acc_faculties')
                        ->join('faculties', 'faculties.faculty_id', '=', 'acc_faculties.old_faculty_id1')
                        ->where('acc_faculties.faculty_code', $ums_faculty_code)
                        ->pluck('faculties.faculty_id')
                        ->first();
                } else {

                    if (isset($v['institute_code'])) {
                        $faculty_id = DB::table('acc_institute')->where('institute_code', $v['institute_code'])->pluck('faculty_code')->first();
                        $faculty_id = DB::table('acc_faculties')->where('faculty_code', $faculty_id)->pluck('old_faculty_id1')->first();
                    }

                }
                $account_id = DB::table('acc_sub_gl_accounts')
                    ->join('detail_chart_of_accounts', 'detail_chart_of_accounts.detail_account_id', '=', 'acc_sub_gl_accounts.old_gl_id1')
                    ->where('acc_sub_gl_accounts.sub_gl_acc_code', '=', $v['sub_gl_acc_code'])
                    ->pluck('detail_chart_of_accounts.detail_account_id')
                    ->first();

                if ($account_id == 0) {
                    $account_id = $request->assign_beneficiary_id;
                }

                // dd( json_encode($docs));

                $transaction_details[$k] = [
                    'transaction_id' => reset($transactionIds),
                    'DR' => $v['debit_amount'] ?? null,
                    'CR' => $v['credit_amount'] ?? null,
                    'DETAIL_NARRATION' => $v['remarks'] ?? null,
                    'DEPARTMENT_ID' => isset($department_id) ? intval($department_id) : null,
                    'FACULTY_ID' => isset($faculty_id) ? intval($faculty_id) : null,
                    'WITHHOLDING_TAX_ID' => $v['tax_id'] ?? null,
                    'DETAIL_ACCOUNT_ID' => intval($account_id),
                    'EMP_ID' => intval($request->assign_code),
                    'PAY_TO' => $request->pay_to,
                    'Creation_Date' => date('Y-m-d'),
                    'TRANSACTION_TYPE' => 'unclear',
                    'Cheque_no' => $v['cash'] ?? null,
                    'created_by' => auth()->id(),
                ];


            }

            // dd($transaction_details);
            foreach ($transaction_details as $k => $v) {
                DB::table('transactions_detail')->insert($v);
            }

            $acc_transaction = [
                'transaction_id' => $new_ums_transaction_id,
                'voucher_type' => 'BP',
                'entry_user' => auth()->id(),
                'entry_date' => date('Y-m-d'),
                'entry_time' => now()->format('H:i'),
                'ledger_type' => 'Normal',
                'beneficiary_id' => $request->assign_beneficiary_id,
                'payment_mode' => $request->assign_payment_mode,
                'created_by' => auth()->id(),
                'company_code' => $request->assign_company,
                'created_at' => date('Y-m-d'),
                'updated_at' => date('Y-m-d'),
                'transaction_date' => date('Y-m-d', strtotime($request->posting_date)),
                'recieving_date' => date('Y-m-d', strtotime($request->recieing_date)),
                'additional_docs' => json_encode($docs)


            ];

            DB::table('acc_transactions')->insert($acc_transaction);

            $acc_transaction_detail = [];

            foreach ($request->voucher as $index => $item) {
                if (isset($item['indicate'])) {
                    if ($item['indicate'] == 'rapv') {
                        DB::table('request_for_advance_payment')->where('rapv_no', $item['invoice_no'])
                            ->update([
                                'paid_status' => 'paid',
                                'status' => 'Inactive',

                            ]);
                    }
                }

                $acc_transaction_detail[$index]['transaction_id'] = $new_ums_transaction_id;
                if ($request->type_of_voucher == 'RFAP') {

                    $acc_transaction_detail[$index]['rfap_no'] = $item['invoice_no'] ?? null;
                } else {
                    $acc_transaction_detail[$index]['voucher_no'] = $item['invoice_no'] ?? null;

                }
                $acc_transaction_detail[$index]['cheque_no'] = $item['cash'] ?? null;
                $acc_transaction_detail[$index]['project_code'] = $item['project_code'] ?? null;
                $acc_transaction_detail[$index]['department_code'] = $item['department_code'] ?? null;
                $acc_transaction_detail[$index]['sub_gl_acc_code'] = $item['sub_gl_acc_code'] ?? null;
                $acc_transaction_detail[$index]['institute_code'] = $item['institute_code'] ?? null;
                $acc_transaction_detail[$index]['debit_amount'] = $item['debit_amount'] ?? null;
                $acc_transaction_detail[$index]['credit_amount'] = $item['credit_amount'] ?? null;
                $acc_transaction_detail[$index]['wht'] = $item['wht_rate'] ?? null;
                $acc_transaction_detail[$index]['wht_debit_amount'] = $item['wht_amount_dr'] ?? null;
                $acc_transaction_detail[$index]['wht_credit_amount'] = $item['wht_amount_cr'] ?? null;
                $acc_transaction_detail[$index]['remarks'] = $item['description'] ?? null;
            }

            $max = DB::table('signing')->where('form_type', 'bpv')->max('step');
            $id = DB::table('signing_form')->max('id');
            for ($i = 0; $i < $max; $i++) {
                DB::table('signing_form')->insert(
                    [
                        'id' => $id + $i + 1,
                        'form_type' => 'bpv',
                        'form_no' => $new_ums_transaction_id,
                        'step' => $i + 1,
                        'status' => $i == 0 ? 'pending' : 'wait',
                        'created_at' => date('Y-m-d'),
                        'updated_at' => date('Y-m-d'),
                    ]
                );
            }

            foreach ($acc_transaction_detail as $k => $v) {
                DB::table('acc_transactions_detail')->insert($v);
            }

            DB::commit();
            return response()->json([
                'status' => true,
                'id' => $new_ums_transaction_id,
                'message' => 'Successfully Bank Payment Voucher Created'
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
    public function edit($id)
    {
        // dd(345);
        // $audit = '';
        $company_list = DB::select('select * from acc_companies');
        $employee = DB::select('SELECT emp_id, emp_name FROM employees WHERE emp_status = ?', ['Active']);
        $vendor = DB::select('SELECT id,assign_company, owner_name, vendor_company_name FROM acc_vendor_profile WHERE status = ?', ['Active']);
        $sub_gl_accounts = DB::select('SELECT company, sub_gl_acc, sub_gl_acc_code FROM acc_sub_gl_accounts WHERE status = ?', ['Active']);
        // $sub_gl_accounts = DB::select('SELECT company, sub_gl_acc, sub_gl_acc_code FROM acc_sub_gl_accounts WHERE status = ?', ['Active']);
        $sub_gl_account = [];
        $audit = 0;
        $check_tax_payed = DB::table('transactions_detail')
            ->join('transactions', 'transactions.transaction_id', '=', 'transactions_detail.transaction_id')
            ->where('transactions.ums_transaction_id', $id)
            ->where('withholding_cpr', '!=', null)
            ->first();

            $tax_check = isset($check_tax_payed) ? 1:0;
        $allowed_edit_of_tax = DB::table('access_to_edit_voucher')->where('emp_id', Auth::user()->emp_id)->first();
        // dd( $check_tax_payed);
        if (isset($check_tax_payed) && !isset($allowed_edit_of_tax)) {
            return 'tax already payed you cannot edit this voucher';
        }
        $type = DB::table('acc_transactions')->where('transaction_id', $id)->pluck('voucher_type')->first();
        if ($type == 'BP') {
            $approval_check = DB::table('signing_form')
                ->where('form_type', 'bpv')
                ->where('form_no', $id)
                ->where('status', 'approved')
                ->where('step', 3)
                ->first();
            if (isset($approval_check)) {

                $audit = 1;
                // return 'You cannot edit this voucher because it has been approved by audit';
            }

        }
        // dd($audit);
        $count = 0;
        foreach ($sub_gl_accounts as $key => $value) {
            $sub_gl_account[$count]['company'] = $value->company;
            $sub_gl_account[$count]['sub_gl_acc_code'] = $value->sub_gl_acc_code;
            $sub_gl_account[$count]['sub_gl_acc'] = $value->sub_gl_acc;
            $sub_gl_account[$count]['type'] = 'sub_gl';
            $count++;
        }
        foreach ($vendor as $key => $value) {
            $sub_gl_account[$count]['company'] = $value->assign_company;
            $sub_gl_account[$count]['sub_gl_acc_code'] = $value->id;
            $sub_gl_account[$count]['sub_gl_acc'] = $value->vendor_company_name;
            $sub_gl_account[$count]['type'] = 'vendor';
            $count++;

        }
        // dd()

        $institute = DB::select('SELECT * FROM acc_institute');
        $items_all = DB::select('
        SELECT acc_items.*, acc_sub_gl_accounts.sub_gl_acc
        FROM acc_items
        Left JOIN acc_sub_gl_accounts
        ON acc_items.sub_gl_acc_code = acc_sub_gl_accounts.sub_gl_acc_code
        WHERE acc_items.cms_item_id IS NOT NULL
    ');

        $institute_department_list = DB::table('acc_institute as i')
            ->select('i.company_code', 'i.institute_code', 'i.institute_name', 'd.department_code', 'd.department_name')
            ->leftJoin('acc_department as d', 'i.faculty_code', '=', 'd.faculty_code')
            ->get();
        // dd($institute_department);

        $wtr = DB::select('SELECT id, old_wtr_id, tax_item, sub_gl_acc_code, tax_rate, tax_id FROM acc_withholding_tr_detail WHERE status = ? AND acc_wtr_id = ?', ['Active', 116]);
        //For ums data
        $ums_transaction = DB::table('acc_transactions')
            ->leftJoin('acc_companies', 'acc_companies.company_code', '=', 'acc_transactions.company_code')
            ->where('acc_transactions.transaction_id', $id)
            ->select('acc_transactions.*', 'acc_companies.company_name')
            ->first();

        if ($ums_transaction) {

            $beneficiary_name = DB::table('acc_vendor_profile')
                ->where('id', $ums_transaction->beneficiary_id)
                ->pluck('owner_name')
                ->first() ?: DB::table('employees')
                    ->where('emp_id', $ums_transaction->beneficiary_id)
                    ->pluck('emp_name')
                    ->first();

            $ums_transaction->beneficiary_name = $beneficiary_name
                ? $beneficiary_name . ' (' . $ums_transaction->beneficiary_id . ')'
                : 'Unknown Beneficiary (' . $ums_transaction->beneficiary_id . ')';


            $transaction_details = DB::table('acc_transactions_detail')
                ->leftJoin('acc_sub_gl_accounts', 'acc_sub_gl_accounts.sub_gl_acc_code', '=', 'acc_transactions_detail.sub_gl_acc_code')
                ->leftJoin('acc_vendor_profile', 'acc_vendor_profile.id', '=', 'acc_transactions_detail.sub_gl_acc_code')
                ->leftJoin('acc_department', 'acc_department.department_code', '=', 'acc_transactions_detail.department_code')
                ->where('acc_transactions_detail.transaction_id', $ums_transaction->transaction_id)
                ->orderBy('acc_transactions_detail.id', 'asc')
                ->select(
                    'acc_transactions_detail.*',
                    'acc_sub_gl_accounts.gl_acc',
                    'acc_vendor_profile.owner_name as vendor_name',
                    'acc_department.department_name',
                    DB::raw("DBMS_LOB.SUBSTR(acc_transactions_detail.remarks, 500, 1) AS remarks")
                )
                ->get();


            $ums_transaction->ums_child_data = $transaction_details;
            foreach ($ums_transaction->ums_child_data as $key => $value) {
                $gl = DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $value->sub_gl_acc_code)->pluck('old_gl_id1')->first();
                $input = isset($gl) ? $gl : $value->sub_gl_acc_code;
                $data = [];
                $bank_detail = DB::table('detail_chart_of_accounts')->where('detail_account_id', $input)->first();

                $bank = '';
                $bank_t_id = '';


                $bank_check = 0;
                if (isset($gl) && $bank_detail->category == 'CASH AND BANK') {


                    if ($ums_transaction->submit_type == 'auto') {
                        $array = DB::table('transactions_detail')
                            ->join('detail_chart_of_accounts', 'detail_chart_of_accounts.detail_account_id', '=', 'transactions_detail.detail_account_id')
                            ->join('transactions', 'transactions.transaction_id', '=', 'transactions_detail.transaction_id')
                            ->where('transactions.ums_transaction_id', $id)
                            ->where('transactions_detail.detail_account_id', $input)

                            ->where('detail_chart_of_accounts.category', 'CASH AND BANK')

                            ->select(
                                DB::raw('ROWIDTOCHAR(transactions_detail.ROWID) as cms_id'),
                                'transactions_detail.transaction_id as trans_cms_id',
                            )
                            ->get();
                        // dd($array);
                        $count = count($array);
                        foreach ($array as $index => $as) {
                            // dd($array);

                            $bank .= $as->cms_id;
                            $bank_t_id .= $as->trans_cms_id;
                            $bank_check = 1;

                            if ($index != $count - 1) {
                                $bank .= ',';
                                $bank_t_id .= ',';
                            }

                        }
                        // dd( $bank);

                    } else {
                        $project_old_id = DB::table('acc_operating_units')->where('project_code', $value->project_code)->pluck('old_project_id');
                        $array = DB::table('transactions_detail')
                            ->join('transactions', 'transactions.transaction_id', '=', 'transactions_detail.transaction_id')
                            ->where('transactions.ums_transaction_id', $id)
                            ->where('transactions_detail.detail_account_id', $input)
                            ->where('transactions.project_id', $project_old_id)
                            ->select(
                                DB::raw('ROWIDTOCHAR(transactions_detail.ROWID) as cms_id'),
                                'transactions_detail.transaction_id as trans_cms_id',
                            )
                            ->first();
                        $bank = $array->cms_id;
                        $bank_t_id .= $array->trans_cms_id;
                    }

                } else if (isset($value->credit_amount) && $value->credit_amount != 0 && empty($bank)) {
                    // dd($value->credit_amount != 0);

                    $data = DB::table('transactions_detail')
                        ->join('transactions', 'transactions.transaction_id', '=', 'transactions_detail.transaction_id')
                        ->where('transactions.ums_transaction_id', $id)
                        ->where('transactions_detail.detail_account_id', (int) $input)

                        ->where('transactions_detail.detail_narration', 'like', '%' . $value->remarks . '%') // Adjusted for partial matches
                        ->where(function ($query) use ($value) {
                            $debitAmount = $value->debit_amount;
                            // dd( $debitAmount);
                            if ($debitAmount == 0) {
                                $query->whereNull('transactions_detail.dr')->orWhere('transactions_detail.dr', 0);
                            } else {
                                $query->where('transactions_detail.dr', $debitAmount);
                            }
                        })
                        ->where(function ($query) use ($value) {
                            $creditAmount = floatval($value->credit_amount);
                            // dd($creditAmount);
                            if ($creditAmount === 0) {
                                $query->whereNull('transactions_detail.cr')->orWhere('transactions_detail.cr', 0);
                            } else {
                                $query->where('transactions_detail.cr', $creditAmount);
                            }
                        })
                        ->select(
                            DB::raw('ROWIDTOCHAR(transactions_detail.ROWID) as cms_id'),
                            'transactions_detail.withholding_tax_id',
                            'transactions_detail.transaction_id as trans_cms_id',
                            'transactions_detail.item_id',
                            'transactions_detail.quantity',
                            'transactions_detail.delivery_date'
                        )
                        ->first();

                        // dd($data );
                          
                } else {
                    // dd(1);
                    $data = DB::table('transactions_detail')
                        ->join('transactions', 'transactions.transaction_id', '=', 'transactions_detail.transaction_id')
                        ->where('transactions.ums_transaction_id', $id)
                        ->where('transactions_detail.detail_narration', 'like', '%' . $value->remarks . '%')

                        ->where('transactions_detail.detail_account_id', floatval($input) == 0 ? null : $input)
                        ->where('transactions_detail.dr', $value->debit_amount)
                        // ->where('transactions_detail.cr', floatval($value->credit_amount) == 0 ? null : $value->credit_amount)
                        // ->where('transactions_detail.dr', 7170)
                        // ->where('transactions_detail.cr', null)
                        ->select(
                            DB::raw('ROWIDTOCHAR(transactions_detail.ROWID) as cms_id'),
                            'transactions_detail.withholding_tax_id',
                            'transactions_detail.transaction_id as trans_cms_id',

                            'transactions_detail.item_id',
                            'transactions_detail.quantity',
                            'transactions_detail.delivery_date'
                        )
                        ->first();

                }


                //    dd(floatval($value->credit_amount) == 0 ? null : $value->credit_amount );
                $ums_transaction->ums_child_data[$key]->old_tax_id = $data->withholding_tax_id ?? '';
                $ums_transaction->ums_child_data[$key]->item_id = $data->item_id ?? '';
                $ums_transaction->ums_child_data[$key]->quantity = $data->quantity ?? '';
                $ums_transaction->ums_child_data[$key]->cms_id = isset($data->cms_id) ? $data->cms_id : $bank;
                // $ums_transaction->ums_child_data[$key]->delivery_date = $data->delivery_date;

                $ums_transaction->ums_child_data[$key]->trans_cms_id = isset($data->trans_cms_id) ? $data->trans_cms_id : $bank_t_id;
                $ums_transaction->ums_child_data[$key]->bank_check = $bank_check;



                // dd( $data->delivery_date);
                $ums_transaction->ums_child_data[$key]->delivery_date = isset($data->delivery_date) ? $data->delivery_date : null;
                //  dd($ums_transaction->ums_child_data[$key]->delivery_date);
            }
            //   dd($ums_transaction->ums_child_data);
            //For cms data
            $cms_transactions = DB::table('transactions')
                ->select('transactions.ums_transaction_id', 'transactions.transaction_id', 'transactions.payment_mode as pay_mode', 'transactions.transaction_date')
                ->where('ums_transaction_id', $id)
                ->first();

            if ($cms_transactions) {

                $cms_transaction_detail = DB::table('transactions_detail')
                    ->where('transaction_id', $cms_transactions->transaction_id)
                    ->distinct()
                    ->pluck('pay_to');

                $cms_transactions->cms_child_data = $cms_transaction_detail;


                $ums_transaction->cms_data = $cms_transactions;
                // $ums_transaction->cms_data = $cms_transactions;

            }
        }

        // dd($ums_transaction);


        return view('accounts.finance.bank_payment.edit', compact('tax_check','audit', 'wtr', 'ums_transaction', 'institute_department_list', 'institute', 'sub_gl_account', 'company_list', 'employee', 'vendor', 'items_all'));
    }
    public function deleteVouchers(Request $request)
    {
        // dd($request->vouchers[0]['child_id']);

        // $validated = $request->validate([
        //     'vouchers' => 'required|array',
        //     'vouchers.*.old_tran_id' => 'required|string',
        //     'vouchers.*.old_child_id' => 'required|string',
        //     'vouchers.*.transaction_id' => 'required|string',
        //     'vouchers.*.child_id' => 'required|string',
        // ]);
        foreach ($request->vouchers as $key1 => $value1) {
            # code...

            $explode = explode(',', $request->vouchers[$key1]['old_child_id']);
            DB::table('acc_transactions_detail')->where('id', $request->vouchers[$key1]['child_id'])->delete();
            foreach ($explode as $key => $value) {
                # code...
                $check = DB::table('transactions_detail')
                    ->where('ROWID', $value)
                    ->delete();
            }
        }

        // dd($check );
        // Process each voucher (Example: Log or Save to DB)
        // foreach ($validated['vouchers'] as $voucher) {
        //     // Your logic here (e.g., updating database)
        //     // Example: Log data
        //     Log::info("Processing Voucher: ", $voucher);
        // }

        return response()->json(['message' => 'Vouchers processed successfully!']);
    }
    public function BankPaymentVoucherPdf($id)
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

        if (!isset($beneficiary_name)) {
            $beneficiary_name = DB::table('employees')->where('emp_id', $transacton->beneficiary_id)->pluck('emp_name')->first();

        }
        $beneficiary_name .= '(' . $transacton->beneficiary_id . ')';
        $transacton->beneficiary_name = $beneficiary_name;
        $transacton->pay_to = $pay_to;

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
        $bank_payment = 0;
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
                $bank_payment += $value->credit_amount;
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
            ->where('form_type', '=', 'bpv')
            ->groupBy('step')
            ->orderBy('step', 'asc')
            ->get();

        // $ids =  explode('-',$transacton->transaction_id);
        // dd($id);

        try {

            foreach ($uniqueSigningSteps as $step) {
                $status = DB::table('signing_form')
                    ->where('form_type', 'bpv')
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
                        ->where('form_type', 'bpv')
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
            'bank_payment' => $bank_payment ?? null

        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.templates.bank_payment_voucher_pdf', $data)->setPaper('a4', 'potrait');

        return $pdf->stream('bank-payment-voucehr.pdf');
    }

    // public function BankPaymentVoucherPdf($id)
    // {
    //     $bpv = DB::table('transactions as jv')
    //         ->join('acc_companies as ac', 'ac.company_code', '=', 'jv.company_code')
    //         // ->join('acc_institute as aip', 'aip.project_code', 'jv.project_code')
    //         // ->join('acc_institute as ai', 'ai.institute_code', 'jv.institute_code')
    //         // ->select('jv.*', 'ac.company_name', 'ai.institute_name', 'aip.project_name')
    //         ->select('jv.*', 'ac.company_name')
    //         ->where('bpv.ums_transaction_id', $id)->get();

    //     // dd($jv);

    //     // foreach ($jv as $key => $item) {

    //     $list = DB::table('transactions_detail as jvd')
    //         // ->join('acc_department as ad', 'ad.department_code', 'jvd.department_id')
    //         // ->select('jvd.*', 'ad.department_name')
    //         ->where('jvd.transaction_id', $jv->transaction_id)->get();
    //     // dd($items);

    //     // Convert the $items collection to an array and assign it to a new property
    //     // $jv[$key]->items = $items->toArray();
    //     // }

    //     // $list->emp_name = Auth::user()->emp_name;
    //     // $list->emp_id = Auth::user()->emp_id;

    //     $data = [
    //         'jv' => $jv
    //     ];

    //     $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.petty_cash.journal_voucher_pdf', $data)->setPaper('a4', 'potrait');

    //     return $pdf->download('journalt-voucher.pdf');
    // }
    public function approvalofBPV(Request $request)
    {
        $emp_id = Auth::user()->emp_id;
        $results = DB::select("
        SELECT DISTINCT
    at.transaction_id,
    at.return_type,
    at.company_code,
    at.voucher_type,
    at.transaction_date,
    emp.emp_name AS current_step_emp_name,
    sf.status AS current_step_status,
    sf.form_no,
    sf.step,
    sf.status,
    CASE
        WHEN sf.step > 1 THEN
            COALESCE((SELECT emp2.emp_name
                      FROM signing_form sf2
                      JOIN signing s2 ON sf2.form_type = s2.form_type AND sf2.step = s2.step
                      JOIN signing_assign sa2 ON s2.id = sa2.signing_id
                      JOIN employees emp2 ON sa2.emp_id = emp2.emp_id
                      WHERE sf2.form_no = sf.form_no
                      AND sf2.step = sf.step - 1
                      AND sf.form_type = 'bpv'
                       AND sf2.form_type = 'bpv'
                      FETCH FIRST 1 ROW ONLY), 'N/A')
        ELSE 'N/A'
    END AS previous_step_emp_name,
    CASE
        WHEN sf.step > 1 THEN
            COALESCE((SELECT sf2.status
                      FROM signing_form sf2
                      WHERE sf2.form_no = sf.form_no
                      AND sf2.step = sf.step - 1
                      AND sf.form_type = 'bpv'
                      AND sf2.form_type = 'bpv'
                      FETCH FIRST 1 ROW ONLY), 'N/A')
        ELSE 'N/A'
    END AS previous_step_status
FROM
    acc_transactions at
JOIN
    signing_form sf ON transaction_id = sf.form_no AND sf.form_type = 'bpv'
JOIN
    signing s ON sf.form_type = s.form_type AND sf.step = s.step
JOIN
    signing_assign sa ON s.id = sa.signing_id
JOIN
    employees emp ON sa.emp_id = emp.emp_id
WHERE
    sa.emp_id = $emp_id
    AND sf.status = 'pending'
    AND at.voucher_type = 'BP'
    AND EXISTS (
        SELECT 1
        FROM signing_form sf2
        WHERE sf2.form_no = sf.form_no
          AND sf2.step >= sf.step
          AND sf2.status = 'pending'
    )
ORDER BY
    sf.form_no, sf.step");

        foreach ($results as $key => $value) {
            $jv = DB::table('acc_transactions_detail')->where('transaction_id', $value->transaction_id)->where('voucher_no', '!=', null)->pluck('voucher_no')->first();
            $value->pay_to = DB::table('transactions_detail')
                ->join('transactions', 'transactions.transaction_id', '=', 'transactions_detail.transaction_id')
                ->where('transactions.ums_transaction_id', $value->transaction_id)


                ->pluck('pay_to')
                ->first();
            $detail = DB::table('acc_transactions as at')
                ->select(
                    'at.transaction_id AS bp_transaction_id',
                    'at.voucher_type AS bp_voucher_type',
                    'atd.fa_no',
                    'atd.pcra_no',
                    'atd.rapv_no',
                    DB::raw("CASE
                        WHEN at.voucher_type = 'BP' AND linked_voucher.voucher_type IN ('JV', 'INV') THEN linked_voucher.transaction_id
                    END AS linked_transaction_id"),
                    'linked_voucher.voucher_type AS linked_voucher_type',
                    DB::raw("COALESCE(vp.vendor_company_name, e.emp_name) AS beneficiary_name")
                )
                ->leftJoin('acc_transactions_detail as atd', 'at.transaction_id', '=', 'atd.transaction_id')
                ->leftJoin('acc_transactions as linked_voucher', function ($join) {
                    $join->on('atd.transaction_id', '=', 'linked_voucher.transaction_id')
                        ->where('at.voucher_type', 'BP')
                        ->whereIn('linked_voucher.voucher_type', ['JV', 'INV']);
                })
                ->leftJoin('acc_vendor_profile as vp', 'at.beneficiary_id', '=', 'vp.id')
                ->leftJoin('employees as e', 'at.beneficiary_id', '=', 'e.emp_id')
                ->where('at.voucher_type', 'JV')
                ->where('at.transaction_id', $jv)
                ->where(function ($query) {
                    $query->whereNotNull('atd.fa_no')
                        ->orWhereNotNull('atd.pcra_no')
                        ->orWhereNotNull('atd.rapv_no')
                        ->orWhereNotNull('at.transaction_id');

                })
                ->orderBy('at.transaction_id')
                ->first();
            // dd($detail);
            $value->beneficiary = isset($detail->beneficiary_name) ? $detail->beneficiary_name : null;
            $value->type = 'DIRECT PAYMENT';

            if (isset($detail->fa_no)) {
                $value->type = 'FINANCIAL ADVICE';
            }
            if (isset($detail->pcra_no)) {

                $value->type = 'PETTY CASH REIMBURSEMENT ADVICE';
            }
            if (isset($detail->rapv_no)) {
                $value->type = 'REQUEST TO ADVANCE PAYMENT';
            }
            # code...
            $value->amount = DB::table('acc_transactions_detail')->where('transaction_id', $value->transaction_id)->sum('debit_amount');
        }
        // dd($results);
        return view('accounts.finance.bank_payment.approval_bpv', compact('results'));


    }

    public function changeMultipleStatus(Request $request)
    {
        $item = $request->item;
        $action = $request->action;
        $max_step = DB::table('signing')->where('form_type', 'bpv')->max('step');

        if ($action == 'approved') {
            foreach ($item as $val) {
                $value = $val['value'];
                DB::table('signing_form')
                    ->where('form_type', 'bpv')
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
                        ->where('form_type', 'bpv')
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
                    ->where('form_type', 'bpv')
                    ->where('form_no', $value[1])
                    ->where('step', $val['step'])
                    ->update([
                        'status' => $action,
                        'sign_by' => Auth::user()->emp_id,
                        'updated_at' => date('Y-m-d')
                    ]);
            }

        }

    }


    public function BankPaymentVoucherAllPdf($id)
    {
        $transacton = DB::table('acc_transactions')
            ->join('acc_companies', 'acc_companies.company_code', '=', 'acc_transactions.company_code')
            ->where('acc_transactions.transaction_id', $id)
            ->first();
        // dd($transacton);
        $beneficiary_name = '';
        $beneficiary_name = DB::table('acc_vendor_profile')->where('id', $transacton->beneficiary_id)->pluck('owner_name')->first();

        if (!isset($beneficiary_name)) {
            $beneficiary_name = DB::table('employees')->where('emp_id', $transacton->beneficiary_id)->pluck('emp_name')->first();

        }
        $beneficiary_name .= '(' . $transacton->beneficiary_id . ')';
        $transacton->beneficiary_name = $beneficiary_name;
        $transacton_detail = DB::table('acc_transactions_detail')
            ->join('acc_transactions', 'acc_transactions.transaction_id', 'acc_transactions_detail.transaction_id')
            ->leftjoin('acc_sub_gl_accounts', 'acc_sub_gl_accounts.sub_gl_acc_code', '=', 'acc_transactions_detail.sub_gl_acc_code')
            ->leftjoin('acc_vendor_profile', 'acc_vendor_profile.id', '=', 'acc_transactions_detail.sub_gl_acc_code')

            ->where('acc_transactions.transaction_id', $id)
            ->orderBy('acc_transactions_detail.id', 'asc')
            ->get();

        foreach ($transacton_detail as $td) {
            $depart = '';
            if (isset($td->department_code)) {
                $depart = DB::table('acc_department')->where('department_code', $td->department_code)->select('department_name', 'faculty_name')->first();
                $td->department_name = $depart->department_name;
                $td->faculty_name = $depart->faculty_name;
            }
        }
        $transacton->emp_id = $transacton->created_by;
        $dateString1 = $transacton->transaction_date;
        $date1 = Carbon::createFromFormat('Y-m-d H:i:s', $dateString1);
        $transacton->created_date = isset($transacton->created_at) ? $date1->format('j-F-Y') : null;
        // dd( $transacton->created_at);
        $transacton->emp_name = DB::table('employees')->where('emp_id', $transacton->emp_id)->pluck('emp_name')->first();
        $uniqueSigningSteps = DB::table('signing')
            ->select('step', DB::raw('MAX(id) as id'), DB::raw('MAX(form_type) as form_type'), DB::raw('MAX(sign_name) as sign_name')) // Adjust columns as necessary
            ->where('form_type', '=', 'bpv')
            ->groupBy('step')
            ->orderBy('step', 'asc')
            ->get();

        $ids = explode('-', $transacton->transaction_id);
        // dd($id);

        foreach ($uniqueSigningSteps as $step) {
            $status = DB::table('signing_form')
                ->where('form_type', 'bpv')
                ->where('form_no', $transacton->transaction_id)
                ->where('step', $step->step)
                ->first();
            // dd($status );

            if ($status->status != 'approved') {
                $step->image = null;
                $step->emp_name = null;
                $step->status = $status->status;
                $status->status;
            } else {
                $status = DB::table('signing_form')
                    ->join('employees', 'employees.emp_id', '=', 'signing_form.sign_by')
                    ->where('form_type', 'bpv')
                    ->where('form_no', $transacton->transaction_id)
                    ->where('step', $step->step)
                    ->first();
                // dd($status);
                $step->emp_name = isset($status->emp_name) ? $status->emp_name : null;
                $step->status = isset($status->status) ? $status->status : null;
                $dateString = $status->updated_at;

                // Convert the date string to a Carbon instance
                $date = Carbon::createFromFormat('Y-m-d H:i:s', $dateString);

                $dateString1 = $status->created_at;

                // Convert the date string to a Carbon instance
                $date1 = Carbon::createFromFormat('Y-m-d H:i:s', $dateString1);

                $step->updated_at = isset($status->updated_at) ? $date->format('j-F-Y') : null;



            }
        }

        // dd($uniqueSigningSteps);
        // dd($transacton_detail);

        $data = [
            'bpv' => $transacton_detail,
            'id' => $id,
            'trans' => $transacton,
            'signing' => $uniqueSigningSteps

        ];
        $pdf1 = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.templates.bank_payment_voucher_pdf', $data)->setPaper('a4', 'potrait');

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.templates.bank_payment_voucher_pdf', $data)->setPaper('a4', 'potrait');

        $merge = $pdf->stream('bank-payment-voucehr.pdf')->original;
        $merge .= $pdf1->stream('bank-payment-voucehr.pdf')->original;
        // dd($merge);
    }
    public function downloadEmptyExcel()
    {
        return Excel::download(new BPVTemplate(), 'BPVtemplate.xlsx');
    }

    public function UploadExcelforPaymentForm(Request $request)
    {
        return view('accounts.finance.bank_payment.upload_payment_date');
    }
    public function changeMultipleStatusRapv(Request $request)
    {
        $item = $request->item;
        $action = $request->action;
        // $max_step = DB::table('signing')->where('form_type', 'bpv')->max('step');
        // dd($action);

        foreach ($item as $it) {
            DB::table('request_for_advance_payment')->where('rapv_no', $it['value'])->update([
                'approval_status' => $action
            ]);
        }


    }
    public function UploadExcelforPayment(Request $request)
    {
        $rules = [
            "file" => 'required',
        ];

        $messages = [
            'file.required' => 'The excel file is required.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {

            return redirect()->back()->withInput();
        }

        try {
            DB::beginTransaction();
            $file = $request->file('file');
            $path = $file->getRealPath();
            $data = Excel::toArray([], $path)[0];
            $uploadedHeaders = $data[0];
            $expectedHeaders = (new BPVTemplate())->headings();

            if ($uploadedHeaders !== $expectedHeaders) {
                return redirect()->back()->withInput()->with('errors', 'Uploaded file headers do not match the template.');
            }
            $array = [];

            foreach ($data as $index => $item) {

                if ($index !== 0) {
                    $unixTimestamp = ($item[1] - 25569) * 86400;
                    $array[$index]['transaction_id'] = $item[0];
                    $array[$index]['payment_date'] = date('Y-m-d', $unixTimestamp);
                    $exist = DB::table('acc_transactions')->where('transaction_id', $item[0])->get();
                    if (count($exist) < 1) {
                        $value = $index + 1;
                        return redirect()->back()->withInput()->with('errors', ' column: ' . $value . ' | transaction_id: ' . $item[0] . ' | doesnot exist in records');
                    }
                }
            }

            $array = array_values($array);
            foreach ($array as $item) {
                DB::table('acc_transactions')->where('transaction_id', $item['transaction_id'])->update([
                    'payment_date' => $item['payment_date']
                ]);

                // DB::table('transactions')
                //     ->where('ums_transaction_id', $item['transaction_id'])
                //     ->update(['transaction_date' => $item['payment_date']]);
            }

            DB::commit();

            return redirect()->back()->withInput()->with('status', 'succesfully upload the payment date into records ');
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['errors' => 'unexpected exception'], 500);
        }
    }


    public function ApprovalofRAPV()
    {
        return view(
            'accounts.finance.banking_management.request_for_advance_payment_to_vendor.approval'
        );
    }
    public function AdvanceAdjustment()
    {
        $rapv_no = DB::table('request_for_advance_payment')->max('rapv_no');
        $rapv_no_no = $rapv_no + 1;
        $rapv = DB::table('request_for_advance_payment')
            ->where('status', '=', 'Active')
            ->select('rapv_no')
            ->orderBy('rapv_no', 'asc')
            ->get();

        return view(
            'accounts.finance.banking_management.advance_adjustment.create',
            compact('rapv')
        );

    }
    public function AdvanceAdjustmentgetData(Request $request)
    {
        $department = DB::table('acc_department as ad')->join('acc_institute as ai', 'ai.faculty_code', '=', 'ad.faculty_code')
            ->select('ad.*', 'ai.institute_code', 'ai.institute_name')
            ->get();
        $all_items = DB::table('acc_items');
        $projects = DB::table('acc_institute')->select('*')->get();
        $companies = DB::table('acc_companies')->get();
        $institutes = DB::table('acc_institute')->select('*')->get();
        $sub_gl = DB::table('acc_sub_gl_accounts')
            ->where('gl_acc', '=', '35031')
            ->where('gl_acc', '=', '35033')
            ->get();

        $rapv = $request->rapv;
        $company = isset($request->company) ? $request->company : null;
        $expense_account = isset($request->check_expense_account) ? $request->check_expense_account : null;
        $assign_vendor_id = isset($request->assign_vendor_id) ? $request->assign_vendor_id : null;
        $description = isset($request->description) ? $request->description : null;


        if (isset($company) && isset($expense_account) && isset($assign_vendor_id)) {

            $reimbursement_advice = DB::table('request_for_advance_payment')
                ->join('acc_companies', 'acc_companies.company_code', '=', 'request_for_advance_payment.company_code')
                ->join('acc_institute', 'acc_institute.project_code', '=', 'request_for_advance_payment.project_code')
                ->join('acc_faculties', 'acc_faculties.faculty_code', '=', 'acc_institute.faculty_code')
                ->join('acc_sub_gl_accounts', 'acc_sub_gl_accounts.sub_gl_acc_code', '=', 'petty_cash_reimbursement_advice.petty_cash_account_code')
                ->select('request_for_advance_payment.*', 'acc_institute.project_name', 'acc_institute.institute_name', 'acc_sub_gl_accounts.sub_gl_acc as petty_cash_account_name', 'acc_faculties.faculty_code', 'acc_companies.company_name')
                ->where('pcra_no', '=', $request->pcra)->get();

            foreach ($reimbursement_advice as $key => $item) {
                $items = DB::table('acc_sub_gl_accounts as sub')
                    ->join('acc_items as i', 'i.sub_gl_acc_code', '=', 'sub.sub_gl_acc_code')
                    ->join('petty_cash_reimbursement_advice_items as pi', 'pi.item_code', '=', 'i.item_code')
                    ->join('petty_cash_reimbursement_advice as p', 'p.id', '=', 'pi.pcra_id')
                    ->groupBy('sub.sub_gl_acc_code', 'pi.department_code', 'sub.sub_gl_acc')
                    ->select(
                        'sub.sub_gl_acc_code',
                        'pi.department_code',
                        'sub.sub_gl_acc',
                        DB::raw('SUM(pi.total_budget_amount) as debit_amount')
                        // Include other columns from "pi" table as needed
                    )
                    ->where('pi.pcra_id', '=', $item->id)
                    ->orderBy('sub.sub_gl_acc_code', 'asc')
                    ->get();

                $dean_office = DB::table('acc_department')->where('department_name', '=', 'DEAN OFFICE')
                    ->where('faculty_code', '=', $item->faculty_code)
                    ->pluck('department_code')
                    ->first();

                $reimbursement_advice[$key]->dean_office_id = $dean_office;

                $reimbursement_advice[$key]->items = $items->toArray();
            }

            foreach ($reimbursement_advice as $key => $item) {
                $items = DB::table('petty_cash_reimbursement_advice_items')
                    ->join('acc_department', 'acc_department.department_code', '=', 'petty_cash_reimbursement_advice_items.department_code')
                    ->where('pcra_id', '=', $item->id)
                    ->select('petty_cash_reimbursement_advice_items.*', 'acc_department.department_name')
                    ->get();

                $item_pcv = DB::table('petty_cash_reimbursement_advice_items')
                    ->select('pcv_no')
                    ->where('pcra_id', $item->id)
                    ->groupBy('pcv_no')
                    ->get()
                    ->pluck('pcv_no');

                foreach ($item_pcv as $pcvValue) {
                    $pcv = DB::table('petty_cash_voucher_items as i')
                        ->join('acc_department', 'acc_department.department_code', '=', 'i.department_code')
                        ->join('petty_cash_voucher as pcv', 'pcv.id', '=', 'i.pcv_id')
                        ->select('i.*', 'acc_department.department_name', 'pcv.pcv_no')
                        ->where('pcv.pcv_no', '=', $pcvValue)
                        ->get();

                    $reimbursement_advice[$key]->register_items = array_merge($reimbursement_advice[$key]->register_items ?? [], $pcv->toArray());
                }
                $reimbursement_advice[$key]->advice_items = $items->toArray();
            }

            return response()->json([
                'status' => true,
                'data' => $reimbursement_advice,
                'companies' => $companies,
                'department' => $department,
                'all_items' => $all_items,
                'projects' => $projects,
                'institutes' => $institutes,
                // 'petty_cash_acc' => $petty_cash_accounts,
                'is_first' => 0
            ]);
        } else {
            // dd(1);
            $advance_payment = DB::table('request_for_advance_payment')
                ->join('acc_companies', 'acc_companies.company_code', '=', 'request_for_advance_payment.company_code')
                // ->join('acc_institute', 'acc_institute.project_code', '=', 'petty_cash_reimbursement_advice.project_code')
                // ->join('acc_faculties', 'acc_faculties.faculty_code', '=', 'acc_institute.faculty_code')
                ->join('acc_vendor_profile', 'acc_vendor_profile.id', '=', 'request_for_advance_payment.vendor_id')
                ->join('acc_sub_gl_accounts', 'acc_sub_gl_accounts.sub_gl_acc_code', '=', 'request_for_advance_payment.sub_gl_acc_code')
                ->select('request_for_advance_payment.*', 'acc_vendor_profile.vendor_company_name', 'acc_sub_gl_accounts.sub_gl_acc as petty_cash_account_name', 'acc_companies.company_name')
                ->where('rapv_no', '=', $request->rapv)
                ->get();
            $rapv_list = DB::table('request_for_advance_payment')
                ->where('SUB_GL_ACC_CODE', $advance_payment[0]->sub_gl_acc_code)
                ->where('company_code', $advance_payment[0]->company_code)
                ->where('vendor_id', $advance_payment[0]->vendor_id)->get();

            if ($advance_payment[0]->rapv_no == $request->rapv) {
                foreach ($rapv_list as $key => $rapv_item) {
                    if ($rapv_item->rapv_no == $request->rapv) {
                        unset($rapv_list[$key]); // Remove the element from the array
                        break; // Stop iterating after finding and unsetting the element
                    }
                }
            }
            // dd($advance_payment);

            foreach ($advance_payment as $key => $item) {
                $items = DB::table('acc_sub_gl_accounts as sub')
                    ->join('acc_items as i', 'i.sub_gl_acc_code', '=', 'sub.sub_gl_acc_code')
                    ->join('request_for_advance_pymt_item as pi', 'pi.item_code', '=', 'i.item_code')
                    ->join('request_for_advance_payment as p', 'p.id', '=', 'pi.rapv_id')
                    ->groupBy('sub.sub_gl_acc_code', 'pi.department_code', 'sub.sub_gl_acc')
                    ->select(
                        'sub.sub_gl_acc_code',
                        'pi.department_code',
                        'sub.sub_gl_acc',
                        DB::raw('SUM(p.ADVANCE_AMOUNT) as debit_amount')
                        // Include other columns from "pi" table as needed
                    )
                    ->where('pi.rapv_id', '=', $item->id)
                    ->orderBy('sub.sub_gl_acc_code', 'asc')->get();
                $dean_office = DB::table('acc_department')->where('department_name', '=', 'DEAN OFFICE')
                    ->where('faculty_code', '=', $item->faculty_code)
                    ->pluck('department_code')->first();

                $item->dean_office_id = $dean_office;
                $item->items = $items->toArray();
                dd($item);

            }

            // $advice_items = DB::table('petty_cash_reimbursement_advice')
            //     ->where('pcra_no', '=', $request->pcra)
            //     ->get();



            return response()->json([
                'status' => true,
                'data' => $advance_payment,
                // 'user' => $employees,
                'companies' => $companies,
                'department' => $department,
                'all_items' => $all_items,
                'projects' => $projects,
                'institutes' => $institutes,
                // 'petty_cash_acc' => $petty_cash_accounts,
                'is_first' => 1,
                'list' => $rapv_list
            ]);
        }
    }

    public function getDocs(Request $request)
    {
        // dd(1);
        $transaction = DB::table('acc_transactions_detail')->where('transaction_id', $request->id)->select('voucher_no')
            ->where('voucher_no', '!=', null)
            ->groupBy('voucher_no')->get();
        $loi = [];
        $cs = [];
        $po = [];
        $vend_doc = [];
        $grn = [];
        $vi_s = [];
        $fa = [];
        $jv_s = [];
        $bills = [];
        $po = [];
        $loi = [];
        $cs = [];
        $vend_doc = [];
        $Additional_docs = [];
        $israpv = 0;
        $pcra_list = [];
        $fbr_doc = '';
        $grn_file = [];
        $fa_file = [];
        $type = '';
        $transaction_docs = DB::table('acc_transactions')->where('transaction_id', $request->id)->pluck('additional_docs')->first();
        if (isset($transaction_docs)) {
            foreach (json_decode($transaction_docs, true) as $key => $value) {
                # code...
                $Additional_docs[] = $value;
            }
        }
        // dd($transaction);

        $vi = [];

        foreach ($transaction as $item) {
            $result = DB::table('acc_transactions_detail')
                ->where('transaction_id', $item->voucher_no)
                ->select('fa_no')
                ->groupBy('fa_no')
                ->get()
                ->toArray();

            $vi = array_merge($vi, $result);
        }

        // dd($vi);
        $fa = [];
        $fa_file = [];
        $count = 0;

        foreach ($vi as $item) {
            if (isset($item->fa_no)) {
                $fa[] = $item->fa_no;

                $fileData = DB::table('financial_advice')
                    ->where('fa_no', $item->fa_no)
                    ->pluck('file')
                    ->first();

                if (!empty($fileData)) {
                    $files = explode(',', $fileData);

                    foreach ($files as $value) {
                        $fa_file[$count] = $value;
                        $count++;
                    }
                }
            }
        }

        // dd($fa, $fa_file);


        foreach ($transaction as $key => $value) {


            # code...
            $count = 0;
            $type = DB::table('acc_transactions')->where('transaction_id', $value->voucher_no)->pluck('voucher_type')->first();
            // dd(  $type );
            if ($type == 'INV') {
                // dd(1); 
                $vc_no = $value->voucher_no;
                // dd($vc_no);
                $fbr_doc = DB::table('acc_transactions')->where('transaction_id', $value->voucher_no)
                    ->pluck('docs')->first();
                // dd($fbr_doc);

                $vii = DB::table('acc_transactions_detail')->where('transaction_id', $value->voucher_no)
                    ->select('fa_no')
                    ->groupBy('fa_no')
                    ->get()->toArray();

                // dd($vi);

                $transaction_docs = DB::table('acc_transactions')->where('transaction_id', $vc_no)->pluck('additional_docs')->first();
                if (isset($transaction_docs)) {
                    foreach (json_decode($transaction_docs, true) as $key => $value) {
                        # code...
                        $Additional_docs[] = $value;
                    }
                }
                // dd($transaction_docs);
                // dd($transaction_docs);
                // dd($vi);
                $vi_s[] = $vc_no;

                foreach ($vii as $key => $value) {

                    $FinA = DB::table('financial_advice')
                        ->join('financial_advice_detail', 'financial_advice_detail.fa_id', '=', 'financial_advice.id')
                        ->where('fa_no', $value->fa_no)
                        ->get()
                        ->toArray();
                    //    dd($fa);
                    foreach ($FinA as $item) {

                        // dd($item);  

                        // dd($item);   

                        // $fa[] = $item->fa_no;
                        // $loi[] = $item->loi_no;
                        // $grn[] = $item->grn_no;
                        // $po[] = $item->po_no;
                        // if (isset($item->fa_no)) {
                        //     $fa[] = $item->fa_no;
                        //     $file = explode(',', DB::table('financial_advice')->where('fa_no', $item->fa_no)->pluck('file')->first());

                        //     foreach ($file as $key => $value) {
                        //         # code...
                        //         $fa_file[$count] = $value;
                        //         $count++;
                        //     }


                        // }
                        if (isset($item->loi_no)) {
                            $loi[] = $item->loi_no;

                        }
                        if (isset($item->grn_no)) {
                            $grn[] = $item->grn_no;


                            $grn_file[] = DB::table('goods_received_note')->where('grn_no', $item->grn_no)->pluck('file')->first();



                            $grn_file[] = DB::table('goods_received_note')->where('grn_no', $item->grn_no)->pluck('file')->first();


                        }
                        if (isset($item->po_no)) {
                            $po[] = $item->po_no;
                        }
                        // $grn_file[] = DB::table('goods_received_note')->where('grn_no', $item->grn_no)->pluck('file')->first();
                        $comp = DB::table('purchase_order')
                            ->join('purchase_order_items', 'purchase_order_items.po_id', '=', 'purchase_order.id')
                            ->where('po_no', $item->po_no)
                            ->select('purchase_order_items.cs_no')
                            ->get();
                        foreach ($comp as $item) {
                            $cs[] = $item->cs_no;

                        }

                    }
                }
                // dd($vi_s);
                // dd($cs);
                // $vendors = array_values(array_unique($vi));
                $cs = array_values(array_unique($cs));
                // dd($fa);
                $vi_s = array_values(array_unique($vi_s));

                $fa = array_values(array_unique($fa));

                $loi = array_values(array_unique($loi));
                $po = array_values(array_unique($po));
                $grn = array_values(array_unique($grn));
                $fa_file = array_values(array_unique($fa_file));
                $grn_file = array_values(array_unique($grn_file));
                // dd($cs);
                if (!empty($cs)) {
                    foreach ($cs as $item) {
                        // dd($item);
                        $vendors = DB::table('purchase_comparative_statement_vendors')
                            ->join('purchase_comparative_statement', 'purchase_comparative_statement_vendors.cs_id', '=', 'purchase_comparative_statement.id')
                            ->where('cs_no', $item)
                            ->select('vendor_id', 'rfq_no')
                            ->distinct()
                            ->get();
                    }

                    // dd($vendors);
                    foreach ($vendors as $item) {
                        $vend_doc[] = DB::table('request_for_quotation_by_vendor')
                            ->where('rfq_no', $item->rfq_no)
                            ->where('vendor_id', $item->vendor_id)
                            ->pluck('vendor_file')
                            ->first();

                    }

                    array_values(array_unique($vend_doc));

                }

            } else if ($type == 'JV') {
                // $pcra = DB::table('acc_transactions_detail')->where('transaction_id', $value->voucher_no)->select('pcra_no')->groupBy('pcra_no')->get();
                $jv_s[] = $value->voucher_no;
                // dd($value->voucher_no);
                $vc_no = $value->voucher_no;
                $fbr_doc = DB::table('acc_transactions')->where('transaction_id', $vc_no)
                    ->pluck('docs')->first();
                // dd($fbr_doc);
                $transaction_docs = DB::table('acc_transactions')->where('transaction_id', $vc_no)->pluck('additional_docs')->first();
                if (isset($transaction_docs)) {
                    foreach (json_decode($transaction_docs, true) as $key => $value) {
                        # code...
                        $Additional_docs[] = $value;
                    }
                }
                // $Additional_docs = ;

                $pcra = DB::table('acc_transactions_detail')->where('transaction_id', $vc_no)->where('pcra_no', '!=', null)->select('pcra_no')->groupBy('pcra_no')->get();
                $rapv = DB::table('acc_transactions_detail')->where('transaction_id', $vc_no)->where('rapv_no', '!=', null)->select('rapv_no')->groupBy('rapv_no')->get();
                // dd($rapv);
                // dd($vc_no);
                if (count($rapv) > 0) {
                    // dd(1);
                    $israpv = 1;
                    foreach ($rapv as $key => $value) {
                        $po_s = DB::table('request_for_advance_payment')
                            ->join('request_for_advance_paymt_item', 'request_for_advance_paymt_item.rapv_id', '=', 'request_for_advance_payment.id')
                            ->where('rapv_no', $value->rapv_no)->pluck('po_no');
                        // dd($po_s );
                        foreach ($po_s as $key => $value) {
                            # code...
                            $po[] = $value;
                            $css = DB::table('purchase_order_items')->where('po_id', $value)->select('cs_no', 'loi_no')->get();
                            foreach ($css as $key1 => $value1) {
                                $cs[] = $value1->cs_no;
                                $loi[] = $value1->loi_no;
                            }
    
                        }
                      
                       
                    }
                    $cs = array_values(array_unique($cs));
                    $loi = array_values(array_unique($loi));
                    $po = array_values(array_unique($po));
                    $vendors = [];
                    // dd($po);
                    foreach ($cs as $item) {
                        // dd($item);
                        $vendors[] = DB::table('purchase_comparative_statement_vendors')
                            ->join('purchase_comparative_statement', 'purchase_comparative_statement_vendors.cs_id', '=', 'purchase_comparative_statement.id')
                            ->where('cs_no', $item)
                            ->select('vendor_id', 'rfq_no')
                            ->distinct()
                            ->get();
                           
                    }
                    // dd($vendors);
                    foreach ($vendors as $item) {

                        foreach ($item as $key => $value) {
                            # code...
                            $vend_doc[] = DB::table('request_for_quotation_by_vendor')
                            ->where('rfq_no', $value->rfq_no)
                            ->where('vendor_id', $value->vendor_id)
                            ->pluck('vendor_file')
                            ->first();
                        }
                       
                    }
                    // dd($transaction_docs);

                    $vend_doc = array_values(array_unique($vend_doc));
                    array_values(array_unique($jv_s));

                    // return response()->json([
                    //     'status' => true,
                    //     'loi' => $loi,
                    //     'cs' => $cs,
                    //     'po' => $po,
                    //     'vend_doc' => $vend_doc,
                    //     'type' => 'rapv',
                    //     'jv_s' => $jv_s,
                    //     'fbr_doc' => $fbr_doc,
                    //     'add' => $Additional_docs


                    // ]);
                } else {
                    $israpv = 0;

                    foreach ($pcra as $key => $value) {
                        $pcra_list[] = $value->pcra_no;

                        $bills[] = DB::table('petty_cash_reimbursement_advice_items')
                            ->select('petty_cash_reimbursement_advice_items.bill', 'petty_cash_reimbursement_advice.pcra_no')
                            ->join('petty_cash_reimbursement_advice', 'petty_cash_reimbursement_advice_items.pcra_id', '=', 'petty_cash_reimbursement_advice.id')
                            ->where('pcra_no', $value->pcra_no)
                            ->where('petty_cash_reimbursement_advice_items.bill', '!=', null)
                            ->where('petty_cash_reimbursement_advice_items.bill', '!=', 'null')
                            ->get();
                        //  dd( $bills);

                    }
                    // dd($vc_no);

                    $transaction_docs = DB::table('acc_transactions')->where('transaction_id', $vc_no)->pluck('additional_docs')->first();
                    if (isset($transaction_docs)) {
                        foreach (json_decode($transaction_docs, true) as $key => $value) {
                            # code...
                            $Additional_docs[] = $value;
                        }
                    }
                    array_values(array_unique($jv_s));
                    //    dd($jv_s);
                    // dd($bills);
                    // return response()->json([
                    //     'status' => true,
                    //     'data' => $bills,
                    //     'pcra' => $pcra,
                    //     'type' => 'jv',
                    //     'jv_s' => $jv_s,
                    //     'fbr_doc' => $fbr_doc,
                    //     'add' => $Additional_docs

                    // ]);
                }

            }
            // dd(1);

        }

        // dd($fa_file);


        if ($type == 'INV') {

            return response()->json([
                'status' => true,
                'fa' => $fa,
                'loi' => $loi,
                'cs' => $cs,
                'po' => $po,
                'vend_doc' => $vend_doc,
                'grn' => $grn,
                'fbr_doc' => $fbr_doc,
                'type' => 'INV',
                'vi_s' => $vi_s,
                'add' => $Additional_docs,
                'fa_file' => $fa_file,
                'grn_file' => $grn_file


            ]);
        } else if ($type == 'JV') {


            if ($israpv == 1) {
                // dd(1);

                return response()->json([
                    'status' => true,
                    'loi' => $loi,
                    'cs' => $cs,
                    'po' => $po,
                    'vend_doc' => $vend_doc,
                    'type' => 'rapv',
                    'jv_s' => $jv_s,
                    'fbr_doc' => $fbr_doc,
                    'add' => $Additional_docs


                ]);

            } else {
                array_values(array_unique($pcra_list));
                //   dd(1);

                return response()->json([
                    'status' => true,
                    'data' => $bills,
                    'pcra' => $pcra_list,
                    'type' => 'jv',
                    'jv_s' => $jv_s,
                    'fbr_doc' => $fbr_doc,
                    'add' => array_values(array_unique($Additional_docs))

                ]);
            }

        } else {
            $fbr_doc = DB::table('acc_transactions')->where('transaction_id', $request->id)
                ->pluck('docs')->first();
            return response()->json([
                'status' => true,

                'type' => 'manual',
                'fbr_doc' => $fbr_doc,
                'add' => $Additional_docs

            ]);
        }




        // dd($bills);


    }




    public function getDocsjv(Request $request)
    {
        $pcra = DB::table('acc_transactions_detail')->where('transaction_id', $request->jv)->select('pcra_no')->groupBy('pcra_no')->get();
        $bills = [];
        foreach ($pcra as $key => $value) {
            $bills[] = DB::table('petty_cash_reimbursement_advice_items')
                ->select('petty_cash_reimbursement_advice_items.bill', 'petty_cash_reimbursement_advice.pcra_no')
                ->join('petty_cash_reimbursement_advice', 'petty_cash_reimbursement_advice_items.pcra_id', '=', 'petty_cash_reimbursement_advice.id')
                ->where('pcra_no', $value->pcra_no)
                ->where('petty_cash_reimbursement_advice_items.bill', '!=', null)
                ->where('petty_cash_reimbursement_advice_items.bill', '!=', 'null')

                ->get();
            //  dd( $bills);

        }
        // dd($bills);
        return response()->json([
            'status' => true,
            'data' => $bills,
            'pcra' => $pcra
        ]);
    }


    public function update(Request $request)
    {
        $rules = [
            // "date" => 'required',
            'assign_company' => 'required',
            // 'assign_beneficiary_id' => 'required',
            'voucher' => 'required',
            'pay_to' => 'required'
        ];

        $messages = [
            'pay_to.required' => 'The Pay to field is not generated.',
            'budget_year.required' => 'The budget year field is required.',
            'date.required' => 'The date field is required.',
            'assign_company.required' => 'The company field is required.',
            'assign_beneficiary_id.required' => 'The beneficiaryfield is required.',
            'assign_faculty.required' => 'The faculty field is required.',
            'voucher.required' => 'The Voucher data required',
        ];
        //  dd($request->all());
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            // dd($validator->errors()->all());

            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first()
            ]);
        }
        try {
            DB::beginTransaction();

            $acc_transaction = [
                'beneficiary_id' => isset($request->emp_id) ? $request->emp_id : $request->vendor_id,
                'payment_mode' => $request->assign_payment_mode,
                'company_code' => $request->assign_company,
                'updated_at' => date('Y-m-d'),
                'transaction_date' => date('Y-m-d', strtotime($request->posting_date)),
                'recieving_date' => date('Y-m-d', strtotime($request->recieing_date)),
            ];
            $total_debit = 0;
            $total_credit = 0;

            $project_credit_distriution = [];
            foreach ($request->voucher as $key => $value) {
                // dd($request->voucher);
                # code...
                if (!isset($project_credit_distriution[$value['project_code']])) {

                    $project_credit_distriution[$value['project_code']]['project'] = $value['project_code'];
                    $project_credit_distriution[$value['project_code']]['debit'] = $value['debit_amount'];
                    $project_credit_distriution[$value['project_code']]['credit'] = $value['credit_amount'];

                    if ($value['bank_check'] == 0) {

                        $project_credit_distriution[$value['project_code']]['total'] = $value['debit_amount'] - $value['credit_amount'];

                    }




                } else {

                    $project_credit_distriution[$value['project_code']]['debit'] += $value['debit_amount'];
                    $project_credit_distriution[$value['project_code']]['credit'] += $value['credit_amount'];
                    if (!isset($project_credit_distriution[$value['project_code']]['total']) && $value['bank_check'] == 0) {
                        $project_credit_distriution[$value['project_code']]['total'] = $value['debit_amount'] - $value['credit_amount'];

                    }
                    if ($value['bank_check'] == 0) {

                        $project_credit_distriution[$value['project_code']]['total'] += $value['debit_amount'] - $value['credit_amount'];


                    }


                }

                $total_debit += $value['debit_amount'];
                $total_credit += $value['credit_amount'];
            }
            if ($total_debit != $total_credit) {
                return response()->json([
                    'status' => false,
                    'message' => 'CREDIT AND DEBIT IS NOT BALANCED'
                ]);
            }
            // dd($project_credit_distriution);
            DB::table('acc_transactions')->where('transaction_id', $request->voucher_id)->update($acc_transaction);
            $acc_transaction_detail = [];
            foreach ($request->voucher as $key => $item) {
                // dd($request->voucher );



                $acc_transaction_detail['voucher_no'] = $item['transaction_id'] ?? null;

                $acc_transaction_detail['cheque_no'] = $item['cash'] ?? null;
                ;
                $acc_transaction_detail['sub_gl_acc_code'] = $item['sub_gl_acc_code'] ?? null;
                $acc_transaction_detail['debit_amount'] = $item['debit_amount'] ?? null;
                $acc_transaction_detail['credit_amount'] = $item['credit_amount'] ?? null;
                $acc_transaction_detail['wht'] = isset($item['wht_rate']) ? DB::table('acc_withholding_tr_detail')->where('old_wtr_id', $item['wht_rate'])->pluck('tax_rate')->first() : null;
                $acc_transaction_detail['wht_debit_amount'] = $item['wht_amount_dr'] ?? null;
                $acc_transaction_detail['wht_credit_amount'] = $item['wht_amount_cr'] ?? null;
                $acc_transaction_detail['remarks'] = $item['remarks'] ?? null;
                if (isset($item['child_id'])) {
                    DB::table('acc_transactions_detail')->where('id', $item['child_id'])->update($acc_transaction_detail);

                } else if (isset($item['new_row'])) {
                    $acc_transaction_detail['project_code'] = $item['project_code'] ?? null;
                    $acc_transaction_detail['department_code'] = $item['department_code'] ?? null;
                    $acc_transaction_detail['institute_code'] = $item['institute_code'] ?? null;

                    $acc_transaction_detail['transaction_id'] = $request->voucher_id;
                    DB::table('acc_transactions_detail')->where('transaction_id', $request->voucher_id)->insert($acc_transaction_detail);

                }
                $acc_transaction_detail = [];
            }

            $cms_trans = DB::table('transactions')->where('ums_transaction_id', $request->voucher_id)->get();

            foreach ($cms_trans as $key => $value) {
                // dd($value);
                $transaction = [
                    'beneficiary_id' => isset($request->emp_id) ? $request->emp_id : $request->vendor_id,
                    'payment_mode' => $request->assign_payment_mode,
                    'company_code' => $request->assign_company,
                    'LAST_UPDATE_DATE' => date('Y-m-d'),
                    'transaction_date' => date('Y-m-d', strtotime($request->posting_date)),
                    'update_user' => Auth::user()->emp_id
                ];
                DB::table('transactions')->where('transaction_id', $value->transaction_id)->update($transaction);

            }
            $check = DB::table('accounts_log')->insert([
                'ID' => DB::table('accounts_log')->max('id') + 1,
                'action_by' => auth()->user()->emp_id,
                'type' => DB::table('acc_transactions')->where('transaction_id', $request->voucher_id)->pluck('voucher_type')->first(),
                'no' => $request->voucher_id,
                'created_at' => date('y-m-d'),
                'updated_at' => date('y-m-d'),
                'action' => 'update',
            ]);
            $transaction_detail = [];
            // dd(1);
            foreach ($request->voucher as $key => $item) {
                $gl = DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $item['sub_gl_acc_code'])->pluck('old_gl_id1')->first();
                $input = isset($gl) ? $gl : $item['sub_gl_acc_code'];
                // if($key == 0)
                // {
                //     dd($input);
                // }
                if (isset($item['old_child_id'])) {
                    $break = explode(',', $item['old_child_id']);


                    // if($key == 1)
                    // {
                    // dd($input);

                    // }
                    if (count($break) > 1) {
                        foreach ($project_credit_distriution as $key => $br_val) {
                            //   dd($br_val);
                            $project_id = DB::table('acc_operating_units')->where('project_code', '=', $br_val['project'])->pluck('old_project_id')->first();
                            $transaction_old_id = DB::table('transactions')
                                ->where('ums_transaction_id', $request->voucher_id)
                                ->where('transactions.project_id', $project_id)
                                ->pluck('transaction_id')->first();
                            // dd($transaction_old_id);
                            if (isset($transaction_old_id)) {

                                DB::statement("
    UPDATE transactions_detail td
    SET
        td.detail_account_id = :input,
        td.dr = 0,
        td.pay_to = :pay_to,
        td.detail_narration = :detail_narration,
        td.cr = :cr
    WHERE td.transaction_id = :transaction_id
    AND EXISTS (
        SELECT 1
        FROM detail_chart_of_accounts dca
        WHERE dca.DETAIL_ACCOUNT_ID = td.DETAIL_ACCOUNT_ID
        AND dca.category = 'CASH AND BANK'
    )
", [
                                    'input' => $input,
                                    'pay_to' => $request->pay_to,
                                    'detail_narration' => $item['remarks'] ?? null,
                                    'cr' => $br_val['total'] ?? null,
                                    'transaction_id' => $transaction_old_id,
                                ]);
                            }

                        }
                    } else {
                        $transaction_detail['cheque_no'] = $item['cash'] ?? null;
                        // $transaction_detail['project_code'] = $item['project_code'] ?? null;
                        // $transaction_detail['department_code'] = $item['department_code'] ?? null;
                        $transaction_detail['detail_account_id'] = $input ?? null;

                        // $transaction_detail['institute_code'] = $item['institute_code'] ?? null;
                        $transaction_detail['dr'] = $item['debit_amount'] ?? null;
                        $transaction_detail['pay_to'] = $request->pay_to;

                        $transaction_detail['cr'] = $item['credit_amount'] ?? null;
                        $transaction_detail['withholding_tax_id'] = $item['wht_rate'] ?? null;
                        $transaction_detail['detail_narration'] = $item['remarks'] ?? null;
                        $transaction_detail['item_id'] = $item['item_id'] ?? null;
                        $transaction_detail['quantity'] = $item['quantity'] ?? null;
                        $transaction_detail['delivery_date'] = isset($item['delivery_date']) ? $item['delivery_date'] : null;
                        //   dd($item['old_child_id']);
                        DB::table('transactions_detail')
                            ->where(DB::raw('ROWIDTOCHAR(ROWID)'), $item['old_child_id'])
                            ->where('transaction_id', $item['old_tran_id'])
                            ->update($transaction_detail);

                    }

                    $transaction_detail = [];
                } else if (isset($item['new_row'])) {
                    $project_id = DB::table('acc_operating_units')->where('project_code', '=', $item['project_code'])->pluck('old_project_id')->first();
                    $transaction_old_id = DB::table('transactions')
                        ->where('ums_transaction_id', $request->voucher_id)
                        ->where('project_id', $project_id)
                        ->pluck('transaction_id')->first();
                    // dd(1);
                    if (isset($transaction_old_id)) {
                        $transaction_detail['cheque_no'] = $item['cash'] ?? null;
                        $transaction_detail['transaction_id'] = $transaction_old_id ?? null;
                        $data6 = DB::table('acc_department')->where('department_code',$item['department_code'])->select('old_departments_id1','faculty_code')->first();
                        // $transaction_detail['project_code'] = $item['project_code'] ?? null;
                        // dd($data6->old_departments_id1);
                        $transaction_detail['department_id'] = $data6->old_departments_id1;
                        $transaction_detail['faculty_id'] =DB::table('acc_faculties')->where('faculty_code',$data6->faculty_code)->pluck('old_faculty_id1')->first() ;

                        $transaction_detail['detail_account_id'] = $input ?? null;
                                                                              
                        // $transaction_detail['institute_code'] = $item['institute_code'] ?? null;
                        $transaction_detail['dr'] = $item['debit_amount'] ?? null;
                        $transaction_detail['pay_to'] = $request->pay_to;

                        $transaction_detail['cr'] = $item['credit_amount'] ?? null;
                        $transaction_detail['withholding_tax_id'] = $item['wht_rate'] ?? null;
                        $transaction_detail['detail_narration'] = $item['remarks'] ?? null;
                        $transaction_detail['item_id'] = $item['item_id'] ?? null;
                        $transaction_detail['quantity'] = $item['quantity'] ?? null;
                        $transaction_detail['delivery_date'] = isset($item['delivery_date']) ? $item['delivery_date'] : null;

                        DB::table('transactions_detail')
                            ->insert($transaction_detail);
                    } else {
                        return response()->json([
                            'status' => false,
                            'message' => 'CANNOT ADD NEW PROJECT'
                        ]);
                    }

                }

                // dd($request->voucher );


            }
            // dd($acc_transaction);
            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Voucher update Successfully!'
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

    public function addchequeNo($id)
    {
        $ums_transaction = DB::table('acc_transactions')
            ->leftJoin('acc_companies', 'acc_companies.company_code', '=', 'acc_transactions.company_code')
            ->where('acc_transactions.transaction_id', $id)
            ->select('acc_transactions.*', 'acc_companies.company_name')
            ->first();
        // dd($ums_transaction);

        if ($ums_transaction) {

            $beneficiary_name = DB::table('acc_vendor_profile')
                ->where('id', (int) $ums_transaction->beneficiary_id)
                ->pluck('vendor_company_name')
                ->first() ? DB::table('acc_vendor_profile')
                    ->where('id', (int) $ums_transaction->beneficiary_id)
                    ->pluck('vendor_company_name')
                    ->first() : DB::table('employees')
                    ->where('emp_id', (int) $ums_transaction->beneficiary_id)
                    ->pluck('emp_name')
                    ->first();

            $ums_transaction->beneficiary_name = $beneficiary_name
                ? $beneficiary_name . ' (' . $ums_transaction->beneficiary_id . ')'
                : 'Unknown Beneficiary (' . $ums_transaction->beneficiary_id . ')';

            $transaction_details = DB::table('acc_transactions_detail')
                ->leftJoin('acc_sub_gl_accounts', 'acc_sub_gl_accounts.sub_gl_acc_code', '=', 'acc_transactions_detail.sub_gl_acc_code')
                ->leftJoin('acc_vendor_profile', 'acc_vendor_profile.id', '=', 'acc_transactions_detail.sub_gl_acc_code')
                ->leftJoin('acc_department', 'acc_department.department_code', '=', 'acc_transactions_detail.department_code')
                ->where('acc_transactions_detail.transaction_id', $ums_transaction->transaction_id)
                ->orderBy('acc_transactions_detail.id', 'asc')
                ->select('acc_transactions_detail.*', 'acc_sub_gl_accounts.sub_gl_acc', 'acc_vendor_profile.owner_name as vendor_name', 'acc_department.department_name')
                ->get();

        }
        return view('accounts.finance.bank_payment.add_cheque', compact('ums_transaction', 'transaction_details'));
    }

    public function storecheque(Request $request)
    {
        // dd($request->all());

        foreach ($request->voucher as $key => $value) {
            DB::table('acc_transactions_detail')
                ->where('id', $value['detail_id'])
                ->where('transaction_id', $request->id)->update([
                        'cheque_no' => $value['cheque_no'],
                    ]);
            # code...
        }

        session()->flash('status', 'Successfully updated cheques');
        return redirect()->back()->with('successfully update cheques');
    }

    public function paymentreport(Request $request)
    {
        $transactions = DB::select("
      WITH transactions AS (
    SELECT
        at.transaction_id,
        at.beneficiary_id,
        at.payment_date
    FROM
        acc_transactions at
    WHERE
        at.payment_mode = 'cheque'
        AND at.voucher_type = 'BP'
        AND at.payment_date IS NOT NULL
),
gl_accounts AS (
    SELECT
        atd.transaction_id,
        LISTAGG(asg.sub_gl_acc, ', ') WITHIN GROUP (ORDER BY asg.sub_gl_acc) AS gl_acc
    FROM
        acc_transactions_detail atd
    JOIN
        acc_sub_gl_accounts asg ON asg.sub_gl_acc_code = atd.sub_gl_acc_code
    JOIN
        acc_gl_accounts ag ON ag.gl_acc_code = asg.gl_acc
    JOIN
        acc_group_accounts aga ON aga.group_acc_code = ag.group_acc_is_bs
    WHERE
        aga.group_acc_code = 302001
    GROUP BY
        atd.transaction_id
),
remarks AS (
    SELECT
        atd.transaction_id,
        LISTAGG(atd.remarks, ', ') WITHIN GROUP (ORDER BY atd.remarks) AS remarks
    FROM
        acc_transactions_detail atd
    JOIN
        acc_sub_gl_accounts asg ON asg.sub_gl_acc_code = atd.sub_gl_acc_code
    JOIN
        acc_gl_accounts ag ON ag.gl_acc_code = asg.gl_acc
    JOIN
        acc_group_accounts aga ON aga.group_acc_code = ag.group_acc_is_bs
    WHERE
        aga.group_acc_code = 302001
    GROUP BY
        atd.transaction_id
),
cheques AS (
    SELECT
        transaction_id,
        LISTAGG(remarks, ', ') WITHIN GROUP (ORDER BY remarks) AS cheques
    FROM
        acc_transactions_detail
    WHERE
        cheque_no IS NOT NULL
    GROUP BY
        transaction_id
),
amounts AS (
    SELECT
        transaction_id,
        SUM(debit_amount) AS total_amount
    FROM
        acc_transactions_detail
    GROUP BY
        transaction_id
),
beneficiaries AS (
    SELECT
        id,
        vendor_company_name AS name
    FROM
        acc_vendor_profile
    UNION ALL
    SELECT
        emp_id AS id,
        emp_name AS name
    FROM
        employees
)
SELECT
    t.transaction_id,
    t.payment_date,
    COALESCE(b.name , '') AS beneficiary_name,
    c.cheques,
    g.gl_acc,
    a.total_amount AS amount,
    r.remarks
FROM
    transactions t
LEFT JOIN
    beneficiaries b ON b.id = t.beneficiary_id
LEFT JOIN
    gl_accounts g ON g.transaction_id = t.transaction_id
LEFT JOIN
    remarks r ON r.transaction_id = t.transaction_id
LEFT JOIN
    cheques c ON c.transaction_id = t.transaction_id
LEFT JOIN
    amounts a ON a.transaction_id = t.transaction_id
");
        // dd($transactions);

        return view('accounts.finance.bank_payment.payment_report', compact('transactions'));
    }

    public function payment_report_pdf(Request $request)
    {
        // Get the dates from the request
        $min_Date = $request->min;
        $max_Date = $request->max;

        // Convert the dates to a standard format
        $min_Date = \Carbon\Carbon::createFromFormat('F jS Y', $min_Date)->format('Y-m-d');
        $max_Date = \Carbon\Carbon::createFromFormat('F jS Y', $max_Date)->format('Y-m-d');

        // Run the query with the formatted dates
        $transactions = DB::select("
        WITH transactions AS (
            SELECT
                at.transaction_id,
                at.beneficiary_id,
                at.payment_date
            FROM
                acc_transactions at
            WHERE
                at.payment_mode = 'cheque'
                AND at.voucher_type = 'BP'
                AND at.payment_date IS NOT NULL
                AND at.payment_date BETWEEN ? AND ?
        ),
        gl_accounts AS (
            SELECT
                atd.transaction_id,
                LISTAGG(asg.sub_gl_acc, ', ') WITHIN GROUP (ORDER BY asg.sub_gl_acc) AS gl_acc
            FROM
                acc_transactions_detail atd
            JOIN
                acc_sub_gl_accounts asg ON asg.sub_gl_acc_code = atd.sub_gl_acc_code
            JOIN
                acc_gl_accounts ag ON ag.gl_acc_code = asg.gl_acc
            JOIN
                acc_group_accounts aga ON aga.group_acc_code = ag.group_acc_is_bs
            WHERE
                aga.group_acc_code = 302001
            GROUP BY
                atd.transaction_id
        ),
        remarks AS (
            SELECT
                atd.transaction_id,
                LISTAGG(atd.remarks, ', ') WITHIN GROUP (ORDER BY atd.remarks) AS remarks
            FROM
                acc_transactions_detail atd
            JOIN
                acc_sub_gl_accounts asg ON asg.sub_gl_acc_code = atd.sub_gl_acc_code
            JOIN
                acc_gl_accounts ag ON ag.gl_acc_code = asg.gl_acc
            JOIN
                acc_group_accounts aga ON aga.group_acc_code = ag.group_acc_is_bs
            WHERE
                aga.group_acc_code = 302001
            GROUP BY
                atd.transaction_id
        ),
        cheques AS (
            SELECT
                transaction_id,
                LISTAGG(remarks, ', ') WITHIN GROUP (ORDER BY remarks) AS cheques
            FROM
                acc_transactions_detail
            WHERE
                cheque_no IS NOT NULL
            GROUP BY
                transaction_id
        ),
        amounts AS (
            SELECT
                transaction_id,
                SUM(debit_amount) AS total_amount
            FROM
                acc_transactions_detail
            GROUP BY
                transaction_id
        ),
        beneficiaries AS (
            SELECT
                id,
                vendor_company_name AS name
            FROM
                acc_vendor_profile
            UNION ALL
            SELECT
                emp_id AS id,
                emp_name AS name
            FROM
                employees
        )
        SELECT
            t.transaction_id,
            t.payment_date,
            COALESCE(b.name, '') AS beneficiary_name,
            c.cheques,
            g.gl_acc,
            a.total_amount AS amount,
            r.remarks
        FROM
            transactions t
        LEFT JOIN
            beneficiaries b ON b.id = t.beneficiary_id
        LEFT JOIN
            gl_accounts g ON g.transaction_id = t.transaction_id
        LEFT JOIN
            remarks r ON r.transaction_id = t.transaction_id
        LEFT JOIN
            cheques c ON c.transaction_id = t.transaction_id
        LEFT JOIN
            amounts a ON a.transaction_id = t.transaction_id
    ", [$min_Date, $max_Date]);
        // dd($transactions);
        $data = [
            'transactions' => $transactions,
            'min' => $min_Date,
            'max' => $max_Date,

        ];
        // dd($data);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.templates.payment_report', $data)->setPaper('a4', 'portrait');

        return $pdf->stream('bank-payment-voucher.pdf');
    }


}

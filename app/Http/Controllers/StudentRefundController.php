<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Validator;
class StudentRefundController extends Controller
{
    // List all refund types
    public function index()
    {
        $refundTypes = DB::table('refund_types')
            // ->whereNull('deleted_at')
            ->orderBy('id', 'asc')
            ->get();

        return view('accounts.finance.student_refund.refund_types.index', compact('refundTypes'));
    }

    // Show form to create or edit a refund type
    public function form($id = null)
    {
        $refundType = null;

        if ($id) {
            $refundType = DB::table('refund_types')->find($id);

            if (!$refundType) {
                return redirect()->route('accounts.finance.student_refund.refund_types.index')->with('error', 'Refund type not found!');
            }
        }

        return view('accounts.finance.student_refund.refund_types.form', compact('refundType'));
    }

    // Handle create or update
    public function save(Request $request, $id = null)
    {
        // Validate the input fields manually
        $validator = Validator::make($request->all(), [
            'company_code' => 'required',
            'refund_type' => 'required|string|max:255',
        ]);

        // Check for validation errors
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            // Check if refund_type already exists
            $existingRefundType = DB::table('REFUND_TYPES')
                ->where('refund_type', $request->refund_type)
                ->where('id', '!=', $id)
                ->first();

            if ($existingRefundType) {
                return back()->withErrors(['refund_type' => 'Refund Type already exists. Please use a different one.'])->withInput();
            }

            // If we are updating an existing record
            if ($id) {
                // Update the record
                DB::table('REFUND_TYPES')
                    ->where('id', $id)
                    ->update([
                        'company_code' => $request->company_code,
                        'refund_type' => $request->refund_type,
                        'updated_at' => now(),
                    ]);

                return redirect()->route('refund_types.index')->with('success', 'Refund Type Updated Successfully!');
            } else {
                // Insert a new record
                DB::table('REFUND_TYPES')->insert([
                    'company_code' => $request->company_code,
                    'refund_type' => $request->refund_type,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                return redirect()->route('refund_types.index')->with('success', 'Refund Type Created Successfully!');
            }

        } catch (\Exception $e) {
            // Catch any other exceptions (e.g. database errors)
            return back()->withErrors(['error' => 'Something went wrong. Please try again.'])->withInput();
        }
    }



    // Soft delete a refund type
    public function destroy($id)
    {
        DB::table('refund_types')->where('id', $id)->update(['deleted_at' => now()]);

        return redirect()->route('refund_types.index')->with('success', 'Refund type deleted successfully!');
    }


    public function assign_subgl_index()
    {
        $refundTypes = DB::table('refund_types_assign_subgl')
            ->join('refund_types', 'refund_types_assign_subgl.refund_types_id', '=', 'refund_types.id')
            ->leftJoin('acc_sub_gl_accounts as debit', 'refund_types_assign_subgl.sub_gl_debit', '=', 'debit.sub_gl_acc_code')
            ->leftJoin('acc_sub_gl_accounts as credit', 'refund_types_assign_subgl.sub_gl_credit', '=', 'credit.sub_gl_acc_code')
            ->leftJoin('acc_sub_gl_accounts as bank', 'refund_types_assign_subgl.sub_gl_bank', '=', 'bank.sub_gl_acc_code')
            ->select(
                'refund_types_assign_subgl.*',
                'debit.sub_gl_acc as sub_gl_debit_name',
                'credit.sub_gl_acc as sub_gl_credit_name',
                'bank.sub_gl_acc as sub_gl_bank_name',
                'refund_types.refund_type',
                'refund_types.company_code',


            )
            ->orderBy('refund_types_assign_subgl.sub_gl_debit', 'asc')
            ->get();
        // dd($refundTypes);


        return view('accounts.finance.student_refund.refund_types_assign_subgl.index', compact('refundTypes'));
    }

    public function assign_subgl_form($id = null, $r_id = null)
    {
        // dd($id);
        $refundType = null;

        if ($id) {
            $refundType = DB::table('refund_types_assign_subgl')
                ->where('sub_gl_debit', $id)
                ->where('refund_types_id', $r_id)
                ->first();
            // dd($r_id);

            if (!$refundType) {
                return redirect()->route('accounts.finance.student_refund.refund_types_assign_subgl.index')->with('error', 'Refund type not found!');
            }
        }

        return view('accounts.finance.student_refund.refund_types_assign_subgl.form', compact('refundType'));
    }

    public function assign_subgl_save(Request $request, $id = null)
    {
        // Validate the input fields manually
        $validator = Validator::make($request->all(), [
            'refund_types' => 'required',
            'sub_gl_debit' => 'required',
            'sub_gl_credit' => 'required',
            'sub_gl_bank' => 'required',
            'student_status' => 'required',
            'con_type' => 'required',
            'ledger_type' => 'required',
            'remarks' => 'required',

        ]);

        // Check for validation errors
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        // dd(1);
// dd($request->all()); 

        try {

            // Check if refund_type already exists



            // If we are updating an existing record
            if (isset($id)) {
                // Update the record
                DB::table('refund_types_assign_subgl')
                    ->where('sub_gl_debit', $request->sub_gl_debit)
                    ->where('REFUND_TYPES_ID', $request->refund_types)

                    ->update([
                        'ledger_type' => $request->ledger_type,
                        'remarks' => $request->remarks,

                        'student_status' => $request->student_status,
                        'condition_type' => $request->con_type,

                        'sub_gl_credit' => $request->sub_gl_credit,
                        'sub_gl_bank' => $request->sub_gl_bank,
                        'updated_at' => now(),
                    ]);

                return redirect()->route('refund_types_assign_subgl.index')->with('success', 'Assign to return types changes Successfully!');
            } else {
                $existingRefundType = DB::table('refund_types_assign_subgl')
                    ->where('refund_types_id', '=', $request->refund_types)
                    ->where('sub_gl_debit', '=', $request->sub_gl_debit)
                    ->first();

                // dd($existingRefundType);
                if (isset($existingRefundType)) {
                    return back()->withErrors(['sub_gl_debit' => 'Refund Type already exists to sub gl. Please use a different one.'])->withInput();
                }
                // Insert a new record
                DB::table('refund_types_assign_subgl')->insert([
                    'REFUND_TYPES_ID' => $request->refund_types,
                    'ledger_type' => $request->ledger_type,
                    'remarks' => $request->remarks,

                    'sub_gl_debit' => $request->sub_gl_debit,
                    'sub_gl_credit' => $request->sub_gl_credit,
                    'sub_gl_bank' => $request->sub_gl_bank,
                    'student_status' => $request->student_status,
                    'condition_type' => $request->con_type,

                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                return redirect()->route('refund_types_assign_subgl.index')->with('success', 'Assign to return types Successfully!');
            }

        } catch (\Exception $e) {
            // Catch any other exceptions (e.g. database errors)
            return back()->withErrors(['DUPLICATE ENTRY CANNOT PROCESS'])->withInput();
        }
    }

    public function student_refund_voucher_index()
    {
        $refundTypes = DB::table('refund_types')->where('deleted_at', '=', null)->get();
        $company = DB::table('acc_companies')->get();
        // $students = DB::table('students_enrollment')
        // ->where('status','Alumni')
        // ->select('student_id','student_name')
        // ->get();


        return view('accounts.finance.student_refund.voucher.student_refund_voucher', compact('refundTypes', 'company'));
    }
    public function student_refund_voucher_get(Request $request)
    {
        // dd($request->all()); 

        try {



            if ($request->refund_types == 6) {
                $student_id = $request->student_id;
                $comine_balance = DB::select("select 'Account Fee' as Description,nvl(sum(dr),0)-nvl(sum(cr),0) Balance
        from student_ledger
        where student_id='" . $student_id . "'
        and '" . $student_id . "' is not null
        union all
        select 'Hostel Fee' as Description,nvl(sum(dr),0)-nvl(sum(cr),0) Balance
        from student_hostel_ledger
        where student_id='" . $student_id . "'
        and '" . $student_id . "' is not null
        union all
        select 'Transport Fee' as Description,nvl(sum(dr),0)-nvl(sum(cr),0) Balance
        from student_transport_ledger
        where student_id='" . $student_id . "'
        and '" . $student_id . "' is not null");
                $student_report = DB::table('students_enrollment_report')->where('student_id', $request->student_id)
                    ->join('acc_operating_units', 'acc_operating_units.old_project_id', '=', 'students_enrollment_report.project_id')
                    ->join('acc_faculties', 'acc_faculties.old_faculty_id1', '=', 'students_enrollment_report.faculty_id')
                    ->select('students_enrollment_report.student_id', 'students_enrollment_report.project_id', 'students_enrollment_report.faculty_id', 'students_enrollment_report.department_id', 'acc_operating_units.project_code', 'acc_faculties.faculty_code')
                    ->first();
                    $student_report->student_name = DB::table('students_enrollment')->where('student_id', $student_report->student_id)->pluck('student_name')->first();
                $total_balance = 0;
                $credit_balance = 0;
                $sub_gl = DB::table('refund_types_assign_subgl')
                ->leftJoin('acc_sub_gl_accounts as debit', 'refund_types_assign_subgl.sub_gl_debit', '=', 'debit.sub_gl_acc_code')
                ->leftJoin('acc_sub_gl_accounts as credit', 'refund_types_assign_subgl.sub_gl_credit', '=', 'credit.sub_gl_acc_code')
                ->leftJoin('acc_sub_gl_accounts as bank', 'refund_types_assign_subgl.sub_gl_bank', '=', 'bank.sub_gl_acc_code')
                ->where('refund_types_id', $request->refund_types)
                ->select('refund_types_assign_subgl.refund_types_id', 'refund_types_assign_subgl.remarks', 'refund_types_assign_subgl.ledger_type', 'refund_types_assign_subgl.student_status', 'refund_types_assign_subgl.condition_type', 'refund_types_assign_subgl.sub_gl_debit', 'refund_types_assign_subgl.sub_gl_credit', 'debit.old_gl_id1 as old_id_debit', 'credit.old_gl_id1 as old_id_credit', 'bank.old_gl_id1 as old_id_bank')
                ->first();
                foreach ($comine_balance as $fee) {
                    $total_balance += $fee->balance;
                    if ($fee->balance < 0) {
                        $credit_balance += (int) abs($fee->balance);
            
                        // Create the array dynamically
                        $array[] = [
                            'sub_gl_acc' => DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $fee->description == 'Account Fee' ? 350112 : ($fee->description == 'Hostel Fee' ? 350113 : 350114))->pluck('sub_gl_acc')->first(),
                            'sub_gl_acc_code' => $fee->description == 'Account Fee' ? 350112 : ($fee->description == 'Hostel Fee' ? 350113 : 350114),
                            'student_id' => $student_report->student_id,
                            'institute_code' => DB::table('acc_institute')
                            ->where('project_code', $student_report->project_code)
                            ->where('faculty_code', $student_report->faculty_code)->pluck('institute_code')->first(),
                            'student_name' => $student_report->student_name,
                            'debit_amount' => (int) abs($fee->balance),
                            'credit_amount' => 0,
                            'description' => $sub_gl->remarks . ''.strtoupper($fee->description).'-'.$student_report->student_name . '(' . $student_report->student_id . ')'
                        ];
                    }
                }
            
                // Check if all balances are 0 or greater
                if ($credit_balance == 0 && $total_balance == 0) {
                    return response()->json([
                        'status' => false,
                        'msg' => 'There is no balance for this student'
                    ]);
                }
            
                // Include refund type record
                if ($credit_balance > 0 && $total_balance != 0) {
                    $array[] = [
                        'sub_gl_acc' => DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', 250069)->pluck('sub_gl_acc')->first(),
                        'sub_gl_acc_code' => 250069,
                        'student_id' => $student_report->student_id,
                        'institute_code' => DB::table('acc_institute')
                        ->where('project_code', $student_report->project_code)
                        ->where('faculty_code', $student_report->faculty_code)->pluck('institute_code')->first(),
                        'student_name' => $student_report->student_name,
                        'debit_amount' => 0,
                        'credit_amount' => $credit_balance,
                        'description' => $sub_gl->remarks . '' . $student_report->student_name . '(' . $student_report->student_id . ')'
                    ];
                }
            
                return response()->json([
                    'status' => true,
                    'array' => $array,
                    'ledger_type' => $sub_gl->ledger_type
                ]);

            } else {


                $sub_gl = DB::table('refund_types_assign_subgl')
                    ->leftJoin('acc_sub_gl_accounts as debit', 'refund_types_assign_subgl.sub_gl_debit', '=', 'debit.sub_gl_acc_code')
                    ->leftJoin('acc_sub_gl_accounts as credit', 'refund_types_assign_subgl.sub_gl_credit', '=', 'credit.sub_gl_acc_code')
                    ->leftJoin('acc_sub_gl_accounts as bank', 'refund_types_assign_subgl.sub_gl_bank', '=', 'bank.sub_gl_acc_code')
                    ->where('refund_types_id', $request->refund_types)
                    ->select('refund_types_assign_subgl.refund_types_id', 'refund_types_assign_subgl.remarks', 'refund_types_assign_subgl.ledger_type', 'refund_types_assign_subgl.student_status', 'refund_types_assign_subgl.condition_type', 'refund_types_assign_subgl.sub_gl_debit', 'refund_types_assign_subgl.sub_gl_credit', 'debit.old_gl_id1 as old_id_debit', 'credit.old_gl_id1 as old_id_credit', 'bank.old_gl_id1 as old_id_bank')
                    ->first();
                //   dd($sub_gl->condition_type);
                $check = DB::table('students_enrollment_report')
                    ->where('student_id', $request->student_id)
                    ->where($sub_gl->condition_type, $sub_gl->student_status)
                    ->first();
                // dd($sub_gl);

                if (isset($check)) {


                    $credit = 0;
                    $debit = 0;
                    $debit_row = DB::table('transactions_detail')
                        ->where('detail_account_id', $sub_gl->old_id_debit)
                        ->where('student_id', $request->student_id)
                        ->get();
                    // dd( $debit_row );

                    foreach ($debit_row as $key => $value) {
                        # code...
                        $credit += (float) $value->cr;
                        $debit += (float) $value->dr;

                    }

                    $total = $credit - $debit;
                    //   dd($total);
                    if ($total > 0) {
                        // dd( $debit_row);
                        $student_report = DB::table('students_enrollment_report')->where('student_id', $request->student_id)
                            ->join('acc_operating_units', 'acc_operating_units.old_project_id', '=', 'students_enrollment_report.project_id')
                            ->join('acc_faculties', 'acc_faculties.old_faculty_id1', '=', 'students_enrollment_report.faculty_id')
                            ->select('students_enrollment_report.student_id', 'students_enrollment_report.project_id', 'students_enrollment_report.faculty_id', 'students_enrollment_report.department_id', 'acc_operating_units.project_code', 'acc_faculties.faculty_code')
                            ->first();

                        // dd($credit);
                        $student_report->student_name = DB::table('students_enrollment')->where('student_id', $student_report->student_id)->pluck('student_name')->first();
                        $array[0]['sub_gl_acc'] = DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $sub_gl->sub_gl_debit)->pluck('sub_gl_acc')->first();
                        $array[0]['sub_gl_acc_code'] = $sub_gl->sub_gl_debit;
                        $array[0]['institute_code'] = DB::table('acc_institute')
                            ->where('project_code', $student_report->project_code)
                            ->where('faculty_code', $student_report->faculty_code)->pluck('institute_code')->first();
                        //    $array[0]['deparment_name'] = DB::table('acc_department')
                        //    ->where('old_departments_id1',$student_report->department_id)
                        //    ->pluck('deparment_name')
                        //    ->first();

                        //    $array[0]['department_code'] = DB::table('acc_department')
                        //    ->where('old_departments_id1',$student_report->department_id)
                        //    ->pluck('department_code')
                        //    ->first();
                        $array[0]['student_id'] = $student_report->student_id;
                        $array[0]['student_name'] = $student_report->student_name;
                        $array[0]['debit_amount'] = $credit;
                        $array[0]['credit_amount'] = 0;
                        $array[0]['description'] = $sub_gl->remarks . '-' . $student_report->student_name . '(' . $student_report->student_id . ')';

                        $array[1]['sub_gl_acc'] = DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $sub_gl->sub_gl_credit)->pluck('sub_gl_acc')->first();
                        $array[1]['sub_gl_acc_code'] = $sub_gl->sub_gl_credit;
                        $array[1]['institute_code'] = DB::table('acc_institute')
                            ->where('project_code', $student_report->project_code)
                            ->where('faculty_code', $student_report->faculty_code)->pluck('institute_code')->first();
                        //    $array[1]['deparment_name'] = DB::table('acc_department')
                        //    ->where('old_departments_id1',$student_report->department_id)
                        //    ->pluck('deparment_name')
                        //    ->first();
                        //    $array[1]['department_code'] = DB::table('acc_department')
                        //    ->where('old_departments_id1',$student_report->department_id)
                        //    ->pluck('department_code')
                        //    ->first();
                        $array[1]['student_id'] = $student_report->student_id;
                        $array[1]['student_name'] = $student_report->student_name;
                        $array[1]['debit_amount'] = 0;
                        $array[1]['credit_amount'] = $credit;
                        $array[1]['description'] = $sub_gl->remarks . '-' . $student_report->student_name . '(' . $student_report->student_id . ')';


                        // dd( $array);
                        return response()->json([
                            'status' => true,
                            'array' => $array,
                            'ledger_type' => $sub_gl->ledger_type

                        ]);


                    } else {

                        if (count($debit_row) > 0) {
                            return response()->json([
                                'status' => false,
                                'msg' => ' voucher is already payed'
                            ]);
                        } else {
                            return response()->json([
                                'status' => false,
                                'msg' => 'this student didnot payed the security deposit '
                            ]);
                        }

                    }
                } else {
                    return response()->json([
                        'status' => false,
                        'msg' => 'this student ' . $sub_gl->condition_type . ' is not ' . $sub_gl->student_status . ' '
                    ]);
                }


            }

        } catch (\Exception $e) {
            // Catch any other exceptions (e.g. database errors)
            return response()->json([
                'status' => false,
                'msg' => $e->getMessage()
            ]);
        }



    }

    public function student_refund_voucher_store(Request $request)
    {
        // dd($request->all());

        $rules = [
            'transaction_date' => 'required|date',
            'company_code' => 'required',
            'refund_types' => 'required',
            'items.*.student_id' => 'required',
            'items.*.sub_gl_acc_code' => 'required',
            // 'items.*.debit_amount' => 'required',
            'pay_to' => 'required',
            'items.*.description' => 'required',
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
            $all_document = $request->file;
            //    dd($all_document);
            $docs = [];
            if (isset($all_document)) {


                $docs = [];

                // Handle each file
                if ($request->hasFile('file')) {
                    foreach ($request->file('file') as $key => $file) {
                        // Get the file extension
                        $ext = $file->getClientOriginalExtension();

                        // Create a unique filename using time and key
                        $filename = time() . '-' . $key . '.' . $ext;

                        // Add the filename to the docs array
                        $docs[] = $filename;

                        // Move the file to the desired directory
                        $file->move(public_path('bank_payment/docs'), $filename);

                        // You can store the filename in the database or perform further processing here
                    }
                }
            }
            // dd($docs);
            // $ums_transaction_id = DB::table('transactions')->max('ums_transaction_id');
            // $split = explode('-', $ums_transaction_id);

            // $id = $ums_transaction_id != null ? $split[1] + 1 : 1;
            // $ums_transaction_id = 'JV-' . $id;
            $value = DB::table('transactions')
                ->select(DB::raw('MAX(TO_NUMBER(UMS_TRANSACTION_ID)) as UMS_TRANSACTION_ID'))
                ->value('UMS_TRANSACTION_ID');
            $voucher_type = 'JV';


            // dd(1);
            // $ums_transaction_id = 
            $ums_transaction_id = $value + 1;
            // $ums_transaction_id = $request->jv_no;

            // dd($transaction_id);/

            foreach ($request->items as $index => $item) {


                $project_code = DB::table('acc_institute')->where('institute_code', '=', $item['institute_code'])->pluck('project_code')->first();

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


                $transaction = [
                    'transaction_id' => $transaction_id,
                    'company_code' => $request->company_code,
                    'ums_transaction_id' => $ums_transaction_id,
                    't_type' => 'JV',
                    'transaction_date' => date('Y-m-d', strtotime($request->transaction_date)),
                    'project_id' => $project_id,
                    'voucher_type' => $voucher_type,
                    // 'voucher_type_sno' => $voucher_type_serial,
                    'transaction_narration' => $item['description'],
                    'entry_user' => auth()->id(),
                    'entry_date' => date('Y-m-d', strtotime($request->posting_date)),
                    'entry_time' => now()->format('H:i'),
                    'ledger_type' => $request->ledger_type,
                    'payment_mode' => 'online'
                ];
            }

            // Add the transaction data to the $transaction array using project_id as the key





            // $transaction = array_values($transaction);



            DB::table('transactions')->insert($transaction);

            // dd($transaction);

            $acc_transaction = [
                'transaction_id' => $ums_transaction_id,
                'voucher_type' => $voucher_type,
                'entry_user' => auth()->id(),
                'entry_date' => date('Y-m-d'),
                'entry_time' => now()->format('H:i'),
                'ledger_type' => $request->ledger_type,
                'created_by' => auth()->id(),
                'company_code' => $request->company_code,
                'transaction_date' => date('Y-m-d', strtotime($request->transaction_date)),
                'submit_type' => 'auto',
                'form_type' => 'student_refund',
                'return_type' => $request->refund_types,
                'additional_docs' => json_encode($docs)
            ];

            DB::table('acc_transactions')->insert($acc_transaction);
            // dd($acc_transaction);
            $acc_transaction_detail = [];

            foreach ($request->items as $index => $item) {

                $acc_transaction_detail[$index]['transaction_id'] = $ums_transaction_id;
                $acc_transaction_detail[$index]['project_code'] = DB::table('acc_institute')->where('institute_code', '=', $item['institute_code'])->pluck('project_code')->first() ?? null;
                $acc_transaction_detail[$index]['sub_gl_acc_code'] = $item['sub_gl_acc_code'] ?? null;
                $acc_transaction_detail[$index]['institute_code'] = $item['institute_code'] ?? null;
                $acc_transaction_detail[$index]['debit_amount'] = $item['debit_amount'] ?? null;
                $acc_transaction_detail[$index]['credit_amount'] = $item['credit_amount'] ?? null;
                $acc_transaction_detail[$index]['student_id'] = $item['student_id'] ?? null;
                $acc_transaction_detail[$index]['remarks'] = $item['description'] ?? null;
            }

            foreach ($request->items as $k => $v) {
                $project_code = DB::table('acc_institute')->where('institute_code', '=', $v['institute_code'])->pluck('project_code')->first();

                $project_id = DB::table('acc_operating_units')->where('project_code', '=', $project_code)->pluck('old_project_id')->first();


                $account_id = DB::table('acc_sub_gl_accounts')
                    ->join('detail_chart_of_accounts', 'detail_chart_of_accounts.detail_account_id', '=', 'acc_sub_gl_accounts.old_gl_id1')
                    ->where('acc_sub_gl_accounts.sub_gl_acc_code', '=', $v['sub_gl_acc_code'])
                    ->pluck('detail_chart_of_accounts.detail_account_id')
                    ->first();



                //  dd($sub_gl);
                // dd($transaction_id);

                $transaction_details[$k] = [
                    'transaction_id' => $transaction_id,
                    'DR' => $v['debit_amount'] ? intval($v['debit_amount']) : null,
                    'CR' => $v['credit_amount'] ? intval($v['credit_amount']) : null,
                    'DETAIL_NARRATION' => $v['description'],
                    'DETAIL_ACCOUNT_ID' => $account_id,
                    'PAY_TO' => $request->pay_to,
                    'TRANSACTION_TYPE' => 'unclear',
                    'student_id' => $v['student_id'],

                ];
            }
            // dd($transaction);

            // dd($transaction_details);
            $max = DB::table('signing')->where('form_type', 'jv')->max('step');
            $id = DB::table('signing_form')->max('id');
            for ($i = 0; $i < $max; $i++) {
                DB::table('signing_form')->insert(
                    [
                        'id' => $id + $i + 1,
                        'form_type' => 'jv',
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
                'message' => 'Successfully Manual  Voucher Created'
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

    public function student_bank_voucher_index()
    {
        $acc_transaction = DB::table('acc_transactions as t')
            ->where('t.voucher_type', 'JV')
            ->where('t.form_type', 'student_refund')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('acc_transactions_detail as d')
                    ->whereColumn('d.voucher_no', 't.transaction_id');
            })
            ->get();
        $company = DB::table('acc_companies')->get();
        // $students = DB::table('students_enrollment')
        // ->where('status','Alumni')
        // ->select('student_id','student_name')
        // ->get();


        return view('accounts.finance.student_refund.voucher.student_bank_payment', compact('acc_transaction', 'company'));
    }

    public function student_bank_voucher_get(Request $request)
    {
        // dd($request->all());  

        try {

            $transaction = DB::table('acc_transactions_detail as atd')
                ->join('acc_transactions as at', 'at.transaction_id', '=', 'atd.transaction_id')
                ->where('at.transaction_id', $request->transaction_id)
                ->where('atd.debit_amount', '>', 0)
                ->get();

            $count = $request->rowIndex;
            $pay_to = DB::table('transactions_detail as atd')
                ->join('transactions as at', 'at.transaction_id', '=', 'atd.transaction_id')
                ->where('at.ums_transaction_id', $request->transaction_id)
                ->pluck('atd.pay_to')->first();

            if (isset($transaction)) {
                $sub_gl = DB::table('refund_types_assign_subgl')
                    ->leftJoin('acc_sub_gl_accounts as debit', 'refund_types_assign_subgl.sub_gl_debit', '=', 'debit.sub_gl_acc_code')
                    ->leftJoin('acc_sub_gl_accounts as credit', 'refund_types_assign_subgl.sub_gl_credit', '=', 'credit.sub_gl_acc_code')
                    ->leftJoin('acc_sub_gl_accounts as bank', 'refund_types_assign_subgl.sub_gl_bank', '=', 'bank.sub_gl_acc_code')
                    ->where('refund_types_id', $transaction[0]->return_type)
                    ->where('sub_gl_debit', $transaction[0]->sub_gl_acc_code)

                    ->select('refund_types_assign_subgl.refund_types_id', 'refund_types_assign_subgl.remarks', 'refund_types_assign_subgl.ledger_type', 'refund_types_assign_subgl.sub_gl_bank', 'refund_types_assign_subgl.student_status', 'refund_types_assign_subgl.condition_type', 'refund_types_assign_subgl.sub_gl_debit', 'refund_types_assign_subgl.sub_gl_credit', 'debit.old_gl_id1 as old_id_debit', 'credit.old_gl_id1 as old_id_credit', 'bank.old_gl_id1 as old_id_bank')
                    ->first();
                //   dd($sub_gl->condition_type);




                //   dd($total);

                // dd( $debit_row);
                $student_report = DB::table('students_enrollment_report')->where('student_id', $transaction[0]->student_id)
                    ->join('acc_operating_units', 'acc_operating_units.old_project_id', '=', 'students_enrollment_report.project_id')
                    ->join('acc_faculties', 'acc_faculties.old_faculty_id1', '=', 'students_enrollment_report.faculty_id')
                    ->select('students_enrollment_report.student_id', 'students_enrollment_report.project_id', 'students_enrollment_report.faculty_id', 'students_enrollment_report.department_id', 'acc_operating_units.project_code', 'acc_faculties.faculty_code')
                    ->first();

                // dd($credit);
                $student_report->student_name = DB::table('students_enrollment')->where('student_id', $transaction[0]->student_id)->pluck('student_name')->first();
                $array[$count]['sub_gl_acc'] = DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $sub_gl->sub_gl_credit)->pluck('sub_gl_acc')->first();
                $array[$count]['sub_gl_acc_code'] = $sub_gl->sub_gl_credit;
                $array[$count]['voucher_no'] = $request->transaction_id;
                $array[$count]['institute_code'] = DB::table('acc_institute')
                    ->where('project_code', $student_report->project_code)
                    ->where('faculty_code', $student_report->faculty_code)->pluck('institute_code')->first();
                //    $array[0]['deparment_name'] = DB::table('acc_department')
                //    ->where('old_departments_id1',$student_report->department_id)
                //    ->pluck('deparment_name')
                //    ->first();

                //    $array[0]['department_code'] = DB::table('acc_department')
                //    ->where('old_departments_id1',$student_report->department_id)
                //    ->pluck('department_code')
                //    ->first();
                $array[$count]['student_id'] = $student_report->student_id;
                $array[$count]['student_name'] = $student_report->student_name;
                $array[$count]['debit_amount'] = $transaction[0]->debit_amount;
                $array[$count]['credit_amount'] = 0;
                $array[$count]['pay_to'] = $pay_to;

                $array[$count]['description'] = $sub_gl->remarks . '-' . $student_report->student_name . '-' . $student_report->student_id;


                $array[$count + 1]['sub_gl_acc'] = DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $sub_gl->sub_gl_bank)->pluck('sub_gl_acc')->first();
                $array[$count + 1]['sub_gl_acc_code'] = $sub_gl->sub_gl_bank;
                $array[$count + 1]['institute_code'] = DB::table('acc_institute')


                    ->where('project_code', $student_report->project_code)
                    ->where('faculty_code', $student_report->faculty_code)->pluck('institute_code')->first();
                //    $array[1]['deparment_name'] = DB::table('acc_department')
                //    ->where('old_departments_id1',$student_report->department_id)
                //    ->pluck('deparment_name')
                //    ->first();
                //    $array[1]['department_code'] = DB::table('acc_department')
                //    ->where('old_departments_id1',$student_report->department_id)
                //    ->pluck('department_code')
                //    ->first();
                $array[$count + 1]['voucher_no'] = $request->transaction_id;
                $array[$count + 1]['student_id'] = $student_report->student_id;
                $array[$count + 1]['student_name'] = $student_report->student_name;
                $array[$count + 1]['debit_amount'] = 0;
                $array[$count + 1]['credit_amount'] = $transaction[0]->debit_amount;
                $array[$count + 1]['description'] = $sub_gl->remarks . '-' . $student_report->student_name . '-' . $student_report->student_id;
                $array[$count + 1]['pay_to'] = $pay_to;


                // dd( $array);
                return response()->json([
                    'status' => true,
                    'company_code' => $transaction[0]->company_code,
                    'student_id' => $transaction[0]->student_id,
                    'student_name' => $student_report->student_name,
                    'array' => $array,
                    'ledger_type' => $sub_gl->ledger_type
                ]);




            }





        } catch (\Exception $e) {
            // Catch any other exceptions (e.g. database errors)
            return response()->json([
                'status' => false,
                'msg' => $e->getMessage()
            ]);
        }

    }


    public function student_bank_voucher_store(Request $request)
    {
        // dd($request->all());

        $rules = [
            'transaction_date' => 'required|date',
            'company_code' => 'required',
            'items.*.student_id' => 'required',
            'items.*.sub_gl_acc_code' => 'required',
            'items.*.description' => 'required',
            'ledger_type' => 'required',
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
            $voucher_type = 'BP';


            // dd(1);
            // $ums_transaction_id = 
            $ums_transaction_id = $value + 1;
            // $ums_transaction_id = $request->jv_no;

            // dd($transaction_id);/

            foreach ($request->items as $index => $item) {


                $project_code = DB::table('acc_institute')->where('institute_code', '=', $item['institute_code'])->pluck('project_code')->first();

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


                $transaction = [
                    'transaction_id' => $transaction_id,
                    'company_code' => $request->company_code,
                    'ums_transaction_id' => $ums_transaction_id,
                    't_type' => 'BPV',
                    'transaction_date' => date('Y-m-d', strtotime($request->transaction_date)),
                    'project_id' => $project_id,
                    'voucher_type' => $voucher_type,
                    // 'voucher_type_sno' => $voucher_type_serial,
                    'transaction_narration' => $item['description'],
                    'entry_user' => auth()->id(),
                    'entry_date' => date('Y-m-d', strtotime($request->posting_date)),
                    'entry_time' => now()->format('H:i'),
                    'ledger_type' => $request->ledger_type,
                    'payment_mode' => 'online'
                ];
            }

            // Add the transaction data to the $transaction array using project_id as the key





            // $transaction = array_values($transaction);



            DB::table('transactions')->insert($transaction);

            // dd($transaction);

            $acc_transaction = [
                'transaction_id' => $ums_transaction_id,
                'voucher_type' => $voucher_type,
                'entry_user' => auth()->id(),
                'entry_date' => date('Y-m-d'),
                'entry_time' => now()->format('H:i'),
                'ledger_type' => $request->ledger_type,

                'created_by' => auth()->id(),
                'company_code' => $request->company_code,
                'transaction_date' => date('Y-m-d', strtotime($request->transaction_date)),
                'submit_type' => 'auto',
                'form_type' => 'student_refund',
                'return_type' => $request->refund_types
            ];

            DB::table('acc_transactions')->insert($acc_transaction);
            // dd($acc_transaction);
            $acc_transaction_detail = [];

            foreach ($request->items as $index => $item) {
                $acc_transaction_detail[$index]['voucher_no'] = $item['voucher_no'] ?? null;

                $acc_transaction_detail[$index]['transaction_id'] = $ums_transaction_id;
                $acc_transaction_detail[$index]['project_code'] = DB::table('acc_institute')->where('institute_code', '=', $item['institute_code'])->pluck('project_code')->first() ?? null;
                $acc_transaction_detail[$index]['sub_gl_acc_code'] = $item['sub_gl_acc_code'] ?? null;
                $acc_transaction_detail[$index]['institute_code'] = $item['institute_code'] ?? null;
                $acc_transaction_detail[$index]['debit_amount'] = $item['debit_amount'] ?? null;
                $acc_transaction_detail[$index]['credit_amount'] = $item['credit_amount'] ?? null;
                $acc_transaction_detail[$index]['student_id'] = $item['student_id'] ?? null;
                $acc_transaction_detail[$index]['remarks'] = $item['description'] ?? null;
            }

            foreach ($request->items as $k => $v) {
                $project_code = DB::table('acc_institute')->where('institute_code', '=', $v['institute_code'])->pluck('project_code')->first();

                $project_id = DB::table('acc_operating_units')->where('project_code', '=', $project_code)->pluck('old_project_id')->first();


                $account_id = DB::table('acc_sub_gl_accounts')
                    ->join('detail_chart_of_accounts', 'detail_chart_of_accounts.detail_account_id', '=', 'acc_sub_gl_accounts.old_gl_id1')
                    ->where('acc_sub_gl_accounts.sub_gl_acc_code', '=', $v['sub_gl_acc_code'])
                    ->pluck('detail_chart_of_accounts.detail_account_id')
                    ->first();



                //  dd($sub_gl);
                // dd($transaction_id);

                $transaction_details[$k] = [
                    'transaction_id' => $transaction_id,
                    'DR' => $v['debit_amount'] ? intval($v['debit_amount']) : null,
                    'CR' => $v['credit_amount'] ? intval($v['credit_amount']) : null,
                    'DETAIL_NARRATION' => $v['description'],
                    'DETAIL_ACCOUNT_ID' => $account_id,
                    'PAY_TO' => $v['pay_to'],
                    'TRANSACTION_TYPE' => 'unclear',
                    'student_id' => $v['student_id'],

                ];
            }
            // dd($transaction);

            // dd($transaction_details);
            $max = DB::table('signing')->where('form_type', 'bpv')->max('step');
            $id = DB::table('signing_form')->max('id');
            for ($i = 0; $i < $max; $i++) {
                DB::table('signing_form')->insert(
                    [
                        'id' => $id + $i + 1,
                        'form_type' => 'bpv',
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
                'message' => 'Successfully Manual  Voucher Created'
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

}

<?php

namespace App\Http\Controllers;

use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use DataTables;
use Validator;
use Exception;
use Illuminate\Support\Facades\File;
class AdvancePayment extends Controller
{
    public function advanceReimbursement()
    {
        try {
            $r_comp_code = '';

            $rfrNo = DB::table('acc_advance_reimbursement')->max('rfr_no');

            $rfr_no = $rfrNo ? $rfrNo + 1 : 1;

            $requestForReimbursement = DB::table('acc_advance_reimbursement as aar')
                ->leftJoin('acc_companies as ac', 'aar.company_code', '=', 'ac.company_code')
                ->leftJoin('acc_gl_accounts as gl_code', 'aar.gl_acc_id', '=', 'gl_code.gl_acc_code')
                ->leftJoin('employees as emp', 'aar.created_by', '=', 'emp.emp_id')
                ->select(
                    'aar.*',
                    'ac.company_name',
                    'gl_code.gl_acc',
                    'emp.emp_name as created_emp_name'
                )
                ->where('aar.created_by',Auth::user()->emp_id)
                ->orderBy('aar.rfr_no', 'DESC')
                ->get();

            return view(
                'accounts.finance.advance_reimbursement.create',
                compact(
                    'requestForReimbursement',
                    'r_comp_code',
                    'rfr_no'
                )
            );

        } catch (Exception $e) {
         return response()->json([
                            'status' => 'error',
                            'message' => 'Unexpected Error : ' . $e->getMessage()
                        ]);
        }


        
    }

    public function getEmpInfoForadvancereimbursement(Request $request)
    {
        $empId = trim($request->emp_code);

        $employeeQuery = DB::table('employees')
            ->where('EMP_ID', $empId)
            ->select('EMP_NAME', 'ACCOUNT_NO');

        $payrollQuery = DB::table('gl_emp_info_payroll')
            ->where('EMP_ID', $empId)
            ->select('BANK_NAME', 'ACCOUNT_NO');

        [$employee, $payroll] = [$employeeQuery->first(), $payrollQuery->first()];

        if (!$employee && !$payroll) {
            return response()->json([
                'status' => 'error',
                'message' => 'Employee not found.'
            ]);
        }

        return response()->json([
            'status' => 'success',
            'empName' => $employee->emp_name ?? '',
            'bankName' => $payroll->bank_name ?? '',
            'bankAccount' => $payroll->account_no ?? ($employee->account_no ?? ''),
            'ibanNo' => ''
        ]);
    }

    public function advanceReimbursementPdf($id)
    {
        $requestForReimbursement = DB::table('acc_advance_reimbursement as aar')
            ->leftJoin('acc_companies as ac', 'aar.company_code', '=', 'ac.company_code')
            ->leftJoin('acc_gl_accounts as gl_code', 'aar.gl_acc_id', '=', 'gl_code.gl_acc_code')
            ->leftJoin('employees as emp', 'aar.created_by', '=', 'emp.emp_id')
            ->leftJoin('emp_designation as da', 'emp.designation_id', '=', 'da.designation_id')
            ->select(
                'aar.*',
                'ac.company_name',
                'gl_code.gl_acc',
                'emp.emp_name as created_emp_name',
                'da.designation as created_emp_designation',
            )
            ->where('aar.rfr_no', $id)
            ->get();

            // dd($requestForReimbursement[0]->rfr_no);

             $uniqueSigningSteps = DB::table('signing')
                ->select('step', DB::raw('MAX(id) as id'), DB::raw('MAX(form_type) as form_type'), DB::raw('MAX(sign_name) as sign_name')) // Adjust columns as necessary
                ->where('form_type', '=', 'rfr')
                ->groupBy('step')
                ->orderBy('step', 'asc')
                ->get();
            foreach ($uniqueSigningSteps as $step) {
                $status = DB::table('signing_form')
                    ->where('form_type', 'rfr')
                    ->where('form_no', $requestForReimbursement[0]->rfr_no)
                    ->where('step', $step->step)
                    ->first();
                // dd($status );



                if (isset($status->status) && $status->status != 'approved') {
                    // dd($status);
                    $step->image = null;
                    $step->emp_name = null;
                    $step->status = $status->status;
                    $status->status;
                } else {
                    $status = DB::table('signing_form')
                        ->join('employees', 'employees.emp_id', '=', 'signing_form.sign_by')
                        ->leftJoin('emp_designation as da', 'employees.designation_id', '=', 'da.designation_id')
                        ->where('form_type', 'rfr')
                        ->where('form_no', $requestForReimbursement[0]->rfr_no)
                        ->where('step', $step->step)
                        ->first();
                    // dd($status);
                    if (isset($status->status)) {


                        $step->designation = isset($status->designation) ? $status->designation : null;
                        $step->emp_name = isset($status->emp_name) ? $status->emp_name : null;
                        $step->status = isset($status->status) ? $status->status : null;
                        $dateString = $status->updated_at;

                        // Convert the date string to a Carbon instance
                        $date = Carbon::createFromFormat('Y-m-d H:i:s', $dateString);

                        $dateString1 = $status->created_at;

                        // Convert the date string to a Carbon instance
                        $date1 = Carbon::createFromFormat('Y-m-d H:i:s', $dateString1);

                        $step->updated_at = isset($status->updated_at) ? $date->format('j-M-Y') : null;

                    }

                }

            }

        if ($requestForReimbursement->isEmpty()) {
            abort(404, 'Request for Reimbursement not found');
        }

        $requestForReimbursement[0]->print_emp_name = Auth::user()->emp_name;
        $requestForReimbursement[0]->print_emp_id = Auth::user()->emp_id;
        // dd($requestForReimbursement);
        $userutl = 'https://ums.hamdard.edu.pk/public/assets/images/favicon.png';
        $headers = @get_headers($userutl);
        if (!$headers || strpos($headers[0], '404') !== false) {
            $userutl = 'http://localhost/public/assets/images/favicon.png';
        }

// dd($uniqueSigningSteps);

        $data = [
            'userutl' => $userutl,
            'rfr' => $requestForReimbursement[0],
            'signing' => $uniqueSigningSteps,
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.advance_reimbursement.pdf', $data)->setPaper('a4', 'portrait');

        return $pdf->stream('request-for-advance-payment.pdf');
    }


    public function advanceReimbursementStore(Request $request)
    {
        try {
            // Define validation rules
            $rules = [
                // 'posting_date' => 'required|date',
                // 'company_code' => 'nullable|string|max:10',
                'emp_id' => 'nullable|integer',
                // 'emp_name' => 'nullable|string|max:255',
                // 'bank_name' => 'nullable|string|max:255',
                // 'bank_account_no' => 'nullable|string|max:50',
                // 'iban_no' => 'nullable|string|max:50',
                'gl_acc_id' => 'nullable|integer',
                // 'amount' => 'nullable|numeric',
                // 'description' => 'nullable|string|max:500',
                // 'all_documents.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048', 
            ];

            $customMessages = [
                // 'posting_date.required' => 'Posting Date is required.',
                // 'posting_date.date' => 'Posting Date must be a valid date.',
                // 'amount.numeric' => 'Amount must be a number.',
                // 'all_documents.*.mimes' => 'Documents must be a PDF, JPG, JPEG, or PNG.',
                // 'all_documents.*.max' => 'Each document must not be greater than 2MB.',
            ];

            $validator = Validator::make($request->all(), $rules, $customMessages);

            // Validation fail
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->errors(),
                ], 422);
            }

            $uploadedFiles = [];
            $fileNames = [];

            if ($request->hasFile('all_documents')) {
                foreach ($request->file('all_documents') as $file) {
                    $fileName = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
                    $filePath = public_path('advance_reimbursement/docs/' . $fileName);

                    try {
                        $file->move(public_path('advance_reimbursement/docs/'), $fileName);
                        $uploadedFiles[] = $filePath;
                        $fileNames[] = $fileName;
                    } catch (Exception $e) {
                        foreach ($uploadedFiles as $path) {
                            if (File::exists($path)) {
                                File::delete($path);
                            }
                        }
                        return response()->json([
                            'status' => 'error',
                            'message' => 'File upload failed: ' . $e->getMessage()
                        ]);
                    }
                }
            }
            $userprofile = $request->session()->get('userinfo');

            DB::beginTransaction();

            $rfrNo = DB::table('acc_advance_reimbursement')->max('rfr_no');

            $rfrNo = $rfrNo ? $rfrNo + 1 : 1;

            $formData = [
                'rfr_no' => $rfrNo,
                'posting_date' => Carbon::parse($request->input('posting_date'))->format('Y-m-d'),
                'company_code' => $request->input('company_code'),
                'emp_id' => $request->input('emp_id'),
                'emp_name' => $request->input('emp_name'),
                'bank_name' => $request->input('bank_name'),
                'bank_account_no' => $request->input('bank_account_no'),
                'iban_no' => $request->input('iban_no'),
                'gl_acc_id' => $request->input('gl_acc_id'),
                'amount' => $request->input('amount'),
                'description' => $request->input('description'),
                'all_documents' => !empty($fileNames) ? json_encode($fileNames) : null,
                'created_by' => $userprofile->emp_id ?? null,
                'created_at' => Carbon::now(),
            ];

            DB::table('acc_advance_reimbursement')->insert($formData);

            $max = DB::table('signing')->where('form_type', 'rfr')->max('step');
            $lastId = DB::table('signing_form')->max('id') ?? 0;

            for ($i = 0; $i < $max; $i++) {
                DB::table('signing_form')->insert([
                    'id' => $lastId + $i + 1,
                    'form_type' => 'rfr',
                    'form_no' => $rfrNo,
                    'step' => $i + 1,
                    'status' => $i == 0 ? 'pending' : 'wait',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }


            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Advance Reimbursement Request Created Successfully!',
            ]);

        } catch (Exception $e) {
            DB::rollBack();

            foreach ($uploadedFiles as $path) {
                if (File::exists($path)) {
                    File::delete($path);
                }
            }

            return response()->json([
                'status' => false,
                'message' => 'An unexpected error occurred: ' . $e->getMessage(),
            ], 500);
        }
    }

 public function advanceReimbursementApproval()
    {
        $emp_id = Auth::user()->emp_id;
        // $acc_heirarchy = DB::table('acc_hierarchy')->where('emp_id', Auth::user()->emp_id)->get();
    $list = DB::select("
    SELECT DISTINCT
        aar.rfr_no,
        aar.created_by,
        aar.amount,
        aar.company_code,
        gl.gl_acc,
        aar.amount,
        creator_emp.emp_name AS created_by_emp_name,
        ah.level_id,
        level_emp.emp_name AS level_emp_name,
        sf.status AS signing_status,
        sf.step,
        sf.sign_by
    FROM ACC_ADVANCE_REIMBURSEMENT aar
    LEFT JOIN ACC_RFR_HIERARCHY ah ON aar.created_by = ah.emp_id
    LEFT JOIN acc_gl_accounts gl ON aar.gl_acc_id = gl.gl_acc_code
    LEFT JOIN signing_form sf ON aar.rfr_no = sf.form_no
    LEFT JOIN employees level_emp ON level_emp.emp_id = ah.level_id
    LEFT JOIN employees creator_emp ON creator_emp.emp_id = aar.created_by
    WHERE sf.form_type = 'rfr'
        AND sf.status = 'pending'
        AND ah.level_id = $emp_id
        AND sf.step = ah.level_no
");

        // dd($list);


        foreach ($list as $key => $value) {

            $value->file = DB::table('ACC_ADVANCE_REIMBURSEMENT')->where('rfr_no', $value->rfr_no)->pluck('all_documents')->first();
            if ($value->step != 1) {
                $last_step = DB::table('signing_form')
                    ->where('form_no', $value->rfr_no)
                    ->where('form_type', 'rfr_no')
                    ->where('step', $value->step - 1)
                    ->pluck('sign_by')
                    ->first();
                $status = DB::table('signing_form')
                    ->where('form_no', $value->rfr_no)
                    ->where('step', $value->step - 1)
                    ->where('form_type', 'rfr_no')
                    ->pluck('status')
                    ->first();
                $value->last_status = $status;
                $value->last_emp_name = DB::table('employees')->where('emp_id', $last_step)->pluck('emp_name')->first();
            } else {
                $value->last_status = null;
                $value->last_emp_name = 'N/A';
            }
        }

// dd($list);

        return view(
            'accounts.finance.advance_reimbursement.approval',
            compact(
                'list',
            )
        );
        // dd( $list);
    }

  public function advanceReimbursementStatusUpdate(Request $request)
{
    $validated = $request->validate([
        'item' => 'required|array',
        'action' => 'required|in:approved,reject'
    ]);

    $results = [];
    $maxStep = DB::table('signing')->where('form_type', 'rfr')->max('step');

    foreach ($validated['item'] as $item) {
        DB::beginTransaction();

        try {
            $value = $item['value'];
            $step = $item['step'];

            // Update current step
            $updateCurrent = DB::table('signing_form')
                ->where('form_type', 'rfr')
                ->where('form_no', $value)
                ->where('step', $step)
                ->update([
                    'status' => $validated['action'],
                    'sign_by' => Auth::id(),
                    'updated_at' => now()
                ]);

            if ($validated['action'] === 'approved' && $step < $maxStep) {
                // Update next step if approved and not final
                $updateNext = DB::table('signing_form')
                    ->where('form_type', 'rfr')
                    ->where('form_no', $value)
                    ->where('step', $step + 1)
                    ->update([
                        'status' => 'pending',
                        'updated_at' => now()
                    ]);

                if (!$updateNext) {
                    throw new Exception("Failed to update next step for $value");
                }
            }

            DB::commit();
            $results[$value] = true;
        } catch (Exception $e) {
            DB::rollBack();
            $results[$value] = false;
            \Log::error("Approval failed for $value: " . $e->getMessage());
        }
    }

    $successCount = count(array_filter($results));
    $errorCount = count($results) - $successCount;

    return response()->json([
        'success' => true,
        'message' => "Processed " . count($results) . " items. " .
                    "Success: $successCount, Errors: $errorCount",
        'results' => $results
    ]);
}

    // Display form and listing
    public function create()
    {
        $company = DB::table('acc_companies')->get();
        $employees = DB::table('employees')->where('emp_status', 'Active')->orderBy('emp_id', 'Asc')->get();
        $sub_gl = DB::table('acc_sub_gl_accounts')->where('gl_acc', '35031')->orderBy('sub_gl_acc', 'Asc')->get();

        $data = DB::table('acc_advance_payment_to_employee')
            ->where('created_by', auth()->user()->emp_id)
            ->get();

        foreach ($data as $key => $value) {

            $levels = DB::table('signing_form')
                ->where('form_no', $value->rfap_no)
                ->where('form_type', 'rfap')
                ->get();

            foreach ($levels as $key1 => $value1) {
                $propName = 'level' . $key1;
                $value->{$propName} = $value1->status;
            }
        }
        // dd($data);

        return view('accounts.finance.advance_payment_for_procurement.create', compact('company', 'employees', 'sub_gl', 'data'));
    }
    public function print($id)
    {
        // dd(1);
        $data = DB::table('acc_advance_payment_to_employee')->where('id', $id)->get();
        $datetime = Carbon::parse($data[0]->created_at);
        $date = $datetime->toDateString();
        $data[0]->time = $date;
        $data[0]->created_date = $date;

        $data[0]->created_id = $data[0]->created_by;
        $data[0]->emp_name = DB::table('employees')->where('emp_id', $data[0]->created_by)->pluck('emp_name')->first();

        $uniqueSigningSteps = DB::table('signing')
            ->select('step', DB::raw('MAX(id) as id'), DB::raw('MAX(form_type) as form_type'), DB::raw('MAX(sign_name) as sign_name')) // Adjust columns as necessary
            ->where('form_type', '=', 'rfap')
            ->groupBy('step')
            ->orderBy('step', 'asc')
            ->get();

        foreach ($uniqueSigningSteps as $step) {
            $status = DB::table('signing_form')
                ->where('form_type', 'rfap')
                ->where('form_no', $data[0]->rfap_no)
                ->where('step', $step->step)
                ->first();
            // dd($status );

            if ($status->status == 'pending' || $status->status == 'wait') {
                $step->image = null;
                $step->emp_name = null;
                $step->status = $status->status;
                $step->time = null;
                // $step->remarks = null;

            } else {
                $status = DB::table('signing_form')
                    ->join('employees', 'employees.emp_id', '=', 'signing_form.sign_by')
                    // ->join('signing_image', 'signing_image.emp_id', '=', 'employees.emp_id')
                    ->where('form_type', 'rfap')
                    ->where('form_no', $data[0]->rfap_no)
                    ->where('step', $step->step)
                    ->first();
                // $step->image = $status->image_url ? $status->image_url : null;
                $step->emp_name = $status->emp_name ? $status->emp_name : null;
                $step->status = $status->status ? $status->status : null;
                // $step->remarks = isset($status->remarks) ? $status->remarks : null;

                $datetime = Carbon::parse($status->updated_at);

                // Format the Carbon instance to extract the date part
                $date = $datetime->toDateString();

                $step->time = isset($status->updated_at) ? $date : null;


            }
        }
        $data[0]->created_name = DB::table('employees')->where('emp_id', $data[0]->created_by)->pluck('emp_name')->first();
        $data = [
            'data' => $data[0],
            'signing' => $uniqueSigningSteps,
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.advance_payment_for_procurement.print', $data)->setPaper('a4', 'landscape');

        return $pdf->stream('rfap.pdf');
    }
    // Store data
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'company_code' => 'required',
            'emp_code' => 'required',
            'advance_account' => 'required',
            'advance_amount' => 'required|numeric',
            'date' => 'required|date',
        ]);

        $rfap_no = DB::table('acc_advance_payment_to_employee')->max('rfap_no') + 1;// Auto-generate RFAP NO
        $data = [
            'rfap_no' => $rfap_no,
            'company_code' => $request->company_code,
            'emp_id' => $request->emp_code,
            'rfap_date' => $request->date,
            'advance_amount' => $request->advance_amount,
            'sub_gl_acc_code' => $request->advance_account,
            'description' => $request->description,
            'created_by' => auth()->user()->emp_id,
            'updated_by' => auth()->user()->emp_id,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ];


        //  dd($data );

        $id = DB::table('acc_advance_payment_to_employee')->insertGetId($data);
        $max_id = DB::table('signing_form')->max('id');
        $curent_time = date("Y-m-d");
        $max = DB::table('signing')->where('form_type', 'rfap')->max('step');
        for ($i = 0; $i < $max; $i++) {
            DB::table('signing_form')->insert([
                'id' => $max_id + $i + 1,
                'form_type' => 'rfap',
                'step' => $i + 1,
                'form_no' => $rfap_no,
                'status' => $i == 0 ? 'pending' : 'wait',
                'created_at' => $curent_time,
                'updated_at' => $curent_time
            ]);
        }
        return response()->json(['status' => 'success', 'message' => 'Advance Payment Created Successfully']);
    }

    // Update data
    public function update(Request $request, $id)
    {

        // dd($request->all(), $id);
        $request->validate([
            'company_code' => 'required',
            'emp_code' => 'required',
            'advance_account' => 'required',
            'advance_amount' => 'required|numeric',
            'date' => 'required|date',
        ]);

        DB::table('acc_advance_payment_to_employee')->where('id', $id)->update([
            'company_code' => $request->company_code,
            'emp_id' => $request->emp_code,
            'rfap_date' => $request->date,
            'advance_amount' => $request->advance_amount,
            'sub_gl_acc_code' => $request->advance_account,
            'description' => $request->description,
            'updated_by' => auth()->user()->id,
            'updated_at' => now(),
        ]);

        return response()->json(['status' => 'success', 'message' => 'Advance Payment Updated Successfully']);
    }

    // Fetch single data for editing
    public function edit($id)
    {
        // Fetch the selected record
        $data = DB::table('acc_advance_payment_to_employee')->find($id);

        // Fetch related data for dropdowns
        $company = DB::table('acc_companies')->get();
        $employees = DB::table('employees')->where('emp_status', 'Active')->get();
        $sub_gl = DB::table('acc_sub_gl_accounts')->where('gl_acc', '35031')->get();

        // Load the create blade with fetched data
        return view('accounts.finance.advance_payment_for_procurement.create', compact('company', 'employees', 'sub_gl', 'data'));
    }
    // Fetch listing
    public function listing()
    {
        $data = DB::table('acc_advance_payment_to_employee')
            ->where('created_by', auth()->user()->emp_id)
            ->get();
        foreach ($data as $key => $value) {

            $levels = DB::table('signing_form')
                ->where('form_no', $value->rfap_no)
                ->where('form_type', 'rfap')
                ->get();

            foreach ($levels as $key1 => $value1) {
                $propName = 'level' . $key1;
                $value->{$propName} = $value1->status;
            }
        }
        return DataTables::of($data)
            ->addColumn('action', function ($row) {
                $editUrl = route('advance_payment.edit', $row->id);

                return '<a href="' . $editUrl . '" class="btn btn-sm btn-primary">Edit</a>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function approval()
    {
        $results = DB::table('ADV_HIERARCHY as adh')
            ->join('ACC_ADVANCE_PAYMENT_TO_EMPLOYEE as adv', 'adh.emp_id', '=', 'adv.created_by')
            ->join('SIGNING_FORM as sf', 'sf.FORM_NO', '=', 'adv.RFAP_NO')
            ->join('ACC_SUB_GL_ACCOUNTS as sub', 'sub.sub_gl_acc_code', '=', 'adv.sub_gl_acc_code')
            ->where('sf.STATUS', 'pending')
            ->where('sf.form_type', 'rfap')
            ->where('adh.level_id', Auth::user()->emp_id)
            ->where('adh.level_no', '=', DB::raw('sf.STEP')) // Ensure level_no matches the current step
            ->select(
                'adv.id',
                'adv.company_code',
                'adv.RFAP_NO',
                'adv.ADVANCE_AMOUNT',
                'adv.CREATED_BY',
                'adv.emp_id',
                'sub.sub_gl_acc',
                'adv.sub_gl_Acc_code',
                'adh.level_id',
                'adv.RFAP_DATE',
                'sf.STEP',
                'sf.STATUS as SIGNING_STATUS',
                DB::raw("CASE 
                    WHEN sf.STEP > 1 THEN 
                        (SELECT TO_CHAR(MAX(s.STATUS)) FROM SIGNING_FORM s 
                         WHERE s.FORM_NO = sf.FORM_NO 
                         AND s.STEP = sf.STEP - 1)
                    ELSE 'NA' 
                 END as LAST_APPROVED_STATUS"),
                DB::raw("CASE 
                    WHEN sf.STEP > 1 THEN 
                        (SELECT TO_CHAR(MAX(s.SIGN_BY)) FROM SIGNING_FORM s 
                         WHERE s.FORM_NO = sf.FORM_NO 
                         AND s.STEP = sf.STEP - 1)
                    ELSE 'NA' 
                 END as LAST_EMP_ID")
            )
            ->distinct()
            ->get();







        $arr = [];

        foreach ($results as $key => $value) {

            // $arr['id'] =  
            # code...
            $value->created_name = DB::table('employees')->where('emp_id', $value->created_by)->pluck('emp_name')->first();
            $value->selected_name = DB::table('employees')->where('emp_id', $value->emp_id)->pluck('emp_name')->first();

            if ($value->last_emp_id != 'NA') {
                $value->last_emp_name = DB::table('employees')->where('emp_id', $value->last_emp_id)->pluck('emp_name')->first();
            }
        }

        // dd($results);
        return view('accounts.finance.advance_payment_for_procurement.approval_of_rfap', compact('results'));

    }

    public function changeMultipleStatus(Request $request)
    {
        $item = $request->item;
        $action = $request->action;


        $max_step = DB::table('signing')->where('form_type', 'rfap')->max('step');

        if ($action == 'approved') {
            foreach ($item as $val) {
                $value = $val['value'];
                // dd($value);
                DB::table('signing_form')
                    ->where('form_type', 'rfap')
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
                        ->where('form_type', 'rfap')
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
                    ->where('form_type', 'rfap')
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

    public function Adjustmentcreate()
    {
        $company = DB::table('acc_companies')->get();
        $employees = DB::table('employees')->where('emp_status', 'Active')->orderBy('emp_id', 'Asc')->get();
        $sub_gl = DB::table('acc_sub_gl_accounts')->where('gl_acc', '35031')->orderBy('sub_gl_acc', 'Asc')->get();

        $data = DB::table('acc_advance_payment_to_employee')
            ->where('created_by', auth()->user()->emp_id)
            ->get();

        foreach ($data as $key => $value) {

            $levels = DB::table('signing_form')
                ->where('form_no', $value->rfap_no)
                ->where('form_type', 'rfap')
                ->get();

            foreach ($levels as $key1 => $value1) {
                $propName = 'level' . $key1;
                $value->{$propName} = $value1->status;
            }
        }
        // dd($data);

        return view('accounts.finance.advance_payment_for_procurement.create_adjustment ', compact('company', 'employees', 'sub_gl', 'data'));
    }

    public function getRfapList(Request $request)
    {
        $rfaps = DB::table('acc_advance_payment_to_employee')
            ->select('rfap_no')
            ->distinct()
            ->where('rfap_no', 'like', '%' . $request->q . '%')

            ->get();

        return response()->json($rfaps);
    }

    public function getByRfap(Request $request)
    {
        $data = DB::table('acc_advance_payment_to_employee')
            ->join('acc_sub_gl_accounts', 'acc_sub_gl_accounts.sub_gl_acc_code', '=', 'acc_advance_payment_to_employee.sub_gl_acc_code')
            ->where('rfap_no', $request->rfap_no)
            ->first();
        // dd($data);

        if ($data) {
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Data not found'
        ]);
    }

    public function Adjustmentstore(Request $request)
    {
        // Begin transaction
        DB::beginTransaction();

        try {
            // Validate main form data
            $validator = Validator::make($request->all(), [
                'date' => 'required|date',
                'company_code' => 'required|string|max:20',
                'invoice_no' => 'required',
                'emp_code' => 'required|string|max:20',
                'advance_account_id' => 'required',
                'advance_amount' => 'required|numeric|min:0',
                'expense_amount' => 'required|numeric|min:0',
                'balance_amount' => 'required|numeric',
                'attachments.*' => 'required|file|max:10120', // 10MB max per file
            ]);

            if ($validator->fails()) {
                throw new \Exception($validator->errors()->first());
            }

            // Validate items
            if (empty($request->items)) {
                throw new \Exception('At least one item is required');
            }

            foreach ($request->items as $item) {
                $itemValidator = Validator::make($item, [
                    'institute' => 'required',
                    'department' => 'required',
                    'item' => 'required',
                    'qty' => 'required|min:1',
                    'unit_price' => 'required|min:1',
                    'total_amount' => 'required|min:1',
                    'description' => 'required|min:1|max:100',
                ]);

                if ($itemValidator->fails()) {
                    throw new \Exception('Item validation failed: ' . $itemValidator->errors()->first());
                }
            }

            // Generate RFAP number if not set
            $rfapNo = $request->rfap_no;

            // Handle file uploads
            $attachments = [];
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    // Generate timestamp-based filename
                    $timestamp = Carbon::now()->format('YmdHisu');
                    $extension = $file->getClientOriginalExtension();
                    $filename = "{$timestamp}.{$extension}";

                    // Store file with generated name
                    $path = $file->storeAs(
                        'advance_adjustments/',
                        $filename,
                        'public'
                    );

                    // Store only filename in database
                    $attachments[] = $filename;
                }
            }
            $attachmentsString = implode(',', $attachments);
            $max = DB::table('acc_advance_adjustment')->max('rfaa_no') + 1;
            // Insert main record
            $adjustmentId = DB::table('acc_advance_adjustment')->insertGetId([
                'rfap_no' => $rfapNo,
                'rfaa_no' => $max,
                'id' => $max,
                'invoice_date' => $request->date,
                'invoice_no' => $request->invoice_no,
                'company_code' => $request->company_code,
                'emp_id' => $request->emp_code,
                'sub_gl_acc_code' => $request->advance_account_id,
                'advance_amount' => $request->advance_amount,
                'expense_amount' => $request->expense_amount,
                'balance' => $request->balance_amount,
                'attachments' => $attachmentsString,
                'created_by' => auth()->id(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $child_max = DB::table('acc_advance_adjustment_items')->max('id') + 1;
            // Insert items
            // dd( $child_max);
            $items = [];
            // dd($request->items );
            foreach ($request->items as $key => $item) {
                $items[] = [
                    'id' => $child_max + $key,
                    'rfaa_id' => $max,
                    'institute_code' => $item['institute'],
                    'department_code' => $item['department'],
                    'item_code' => $item['item'],
                    'qty' => $item['qty'],
                    'unit_price' => $item['unit_price'],
                    'total' => $item['total_amount'],
                    'description' => $item['description'],

                ];
            }

            DB::table('acc_advance_adjustment_items')->insert($items);

            // Commit transaction
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Advance adjustment created successfully',
                'rfap_no' => $rfapNo,
            ]);

        } catch (\Exception $e) {
            // Rollback transaction on error
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

}

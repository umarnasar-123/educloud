<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use PHPUnit\Framework\Constraint\IsEmpty;
use Webklex\PDFMerger\Facades\PDFMergerFacade as PDFMerger;
use PDF;
use Illuminate\Support\Facades\Auth;
use DateTime;
class PettyCashController extends Controller
{

    public function pettycashisl()
    {
        // dd(1);
        $emp_institute = DB::table('employees')->where('emp_id', Auth::user()->emp_id)->pluck('project_id')->first();
        $pettycashreimbursements = DB::table('petty_cash_reimbursement_advice as pcra')
            ->join('acc_companies as ac', 'ac.company_code', '=', 'pcra.company_code')
            ->join('acc_operating_units as opu', 'opu.project_code', '=', 'pcra.project_code')
            ->join('acc_institute as ai', 'ai.institute_code', '=', 'pcra.institute_code')
            ->join('employees as emp', 'emp.emp_id', '=', 'pcra.created_by')
            ->join('acc_sub_gl_accounts as sub', 'sub.sub_gl_acc_code', '=', 'pcra.petty_cash_account_code')
            ->select('*')
            ->where('emp.project_id', $emp_institute)
            ->orderBy('pcra.pcra_no', 'desc')
            ->get();

        foreach ($pettycashreimbursements as $item) {
            $item->levels = DB::table('signing_form')
                ->where('form_type', 'pcra')
                ->where('form_no', $item->pcra_no)
                ->get();
            $item->jv_no = DB::table('acc_transactions_detail')->where('pcra_no', $item->pcra_no)->pluck('transaction_id')->first();
            $item->bpv_no = DB::table('acc_transactions_detail')->where('voucher_no', '!=', null)->where('voucher_no', $item->jv_no)->pluck('transaction_id')->first();
        }
        //    dd($pettycashreimbursements);
        return view(
            'accounts.finance.petty_cash.finance_list',
            compact(
                'pettycashreimbursements',

            )
        );
    }
    public function pettyCashVoucherApplist()
    {
        $pettycashreimbursements = DB::table('petty_cash_reimbursement_advice as pcra')
            ->join('acc_companies as ac', 'ac.company_code', '=', 'pcra.company_code')
            ->join('acc_operating_units as opu', 'opu.project_code', '=', 'pcra.project_code')
            ->join('acc_institute as ai', 'ai.institute_code', '=', 'pcra.institute_code')

            ->select('*')
            ->orderBy('pcra.pcra_no', 'asc')
            ->get();

        foreach ($pettycashreimbursements as $key => $item) {
            $item->levels = DB::table('signing_form')
                ->where('form_type', 'pcra')
                ->where('form_no', $item->pcra_no)
                ->get();

            $item->bills = DB::table('petty_cash_reimbursement_advice_items')
                ->where('pcra_id', $item->pcra_no)
                ->where('bill', '!=', null)
                ->where('bill', '!=', "null")

                ->pluck('bill');
        }
        // dd($pettycashreimbursements);

        return view(
            'accounts.finance.petty_cash.approval_list',
            compact(
                'pettycashreimbursements',

            )
        );
    }
    public function pettyCashVoucherCreate()
    {
        try {

            $pettycashvouchers = DB::table('petty_cash_voucher as grn')
                ->join('acc_companies as ac', 'ac.company_code', '=', 'grn.company_code')
                ->join('acc_operating_units as opu', 'opu.project_code', '=', 'grn.project_code')
                ->join('acc_institute as ai', 'ai.institute_code', '=', 'grn.institute_code')
                // ->join('acc_items as aci', 'aci.institute_code', '=', 'grn.institute_code')
                ->select('*')
                ->orderBy('grn.pcv_no', 'desc')
                ->get();

            $companies = DB::table('acc_companies')->select('*')->get();
            $projects = DB::table('acc_institute')->select('*')->get();
            $institutes = DB::table('acc_institute')->select('*')->get();
            $ums_institute = DB::table('employees')->where('emp_id', Auth::user()->emp_id)->pluck('ums_institute')->first();

            if (Auth::user()->emp_id == 1006192 || Auth::user()->emp_id == 1005152 || Auth::user()->emp_id == 1005870 || Auth::user()->emp_id == 1002140 || Auth::user()->emp_id == 1001895 || Auth::user()->emp_id == 1000754) {
                $institutes = DB::table('acc_institute')->select('*')->get();
                $companies = DB::table('acc_companies')->select('*')->get();
            } else {
                $institutes = DB::table('acc_institute')->where('institute_code', $ums_institute)->select('*')->get();
                $companies = DB::table('acc_companies')->where('company_code', $institutes[0]->company_code)->select('*')->get();
            }
            $department = DB::table('acc_department as ad')
                ->join('acc_faculties', 'acc_faculties.faculty_code', '=', 'ad.faculty_code')
                ->join('acc_institute', 'acc_institute.faculty_code', '=', 'acc_faculties.faculty_code')
                // ->where('department_name' ,'like', '%FINANCE%')
                ->select('*')
                ->get();
            //1006150
            // dd($department);
            // foreach ($department as $depart) {
            //     $value = DB::table('acc_institute')->where('faculty_code', $depart->faculty_code)->select('*')->first();
            //     $depart->institute_name = $value->institute_name;
            //     $depart->institute_code = $value->institute_code;
            // }

            // dd($department);
            $items = DB::table('acc_items')
                ->leftJoin('acc_sub_gl_accounts', 'acc_items.SUB_GL_ACC_CODE', '=', 'acc_sub_gl_accounts.SUB_GL_ACC_CODE')
                ->leftJoin('acc_budget_group_accounts', 'acc_sub_gl_accounts.GROUP_ACC_BUDGETING', '=', 'acc_budget_group_accounts.budget_group_acc_code')
                ->leftJoin('acc_measurement_of_unit', 'acc_measurement_of_unit.measurement_of_unit_code', '=', 'acc_items.measurement_of_unit_code')
                // ->select('acc_items.item_code', 'acc_items.item' , 'budget_group_acc_code','measurement_of_unit_code','status', 'measurement_of_unit')
                ->where('acc_items.status', 'Active')
                ->where('acc_items.pcv_flag', 'Y')
                ->get();

            return view(
                'accounts.finance.petty_cash.voucher_create',
                compact(
                    'pettycashvouchers',
                    'companies',
                    'projects',
                    'institutes',
                    'department',
                    'items'
                )
            );
        } catch (Exception $e) {
            return response()->json('exception/error');
        }
    }


    public function pettyCashVoucherlist()
    {
        if (Auth::user()->emp_id == 1005152 || Auth::user()->emp_id == 1005870) {
            $pettycashvouchers = DB::table('petty_cash_voucher as grn')
                ->leftJoin('acc_companies as ac', 'ac.company_code', '=', 'grn.company_code')
                ->leftJoin('acc_operating_units as opu', 'opu.project_code', '=', 'grn.project_code')
                ->leftJoin('acc_institute as ai', 'ai.institute_code', '=', 'grn.institute_code')
                // ->join('acc_items as aci', 'aci.institute_code', '=', 'grn.institute_code')
                ->select('grn.*', 'ai.institute_name', 'ai.project_name', 'ac.company_name')
                // ->where('grn.created_by', Auth::user()->emp_id)
                ->orderBy('grn.pcv_no', 'desc')
                ->get();
        } else {
            $pettycashvouchers = DB::table('petty_cash_voucher as grn')
                ->leftJoin('acc_companies as ac', 'ac.company_code', '=', 'grn.company_code')
                ->leftJoin('acc_operating_units as opu', 'opu.project_code', '=', 'grn.project_code')
                ->leftJoin('acc_institute as ai', 'ai.institute_code', '=', 'grn.institute_code')
                // ->join('acc_items as aci', 'aci.institute_code', '=', 'grn.institute_code')
                ->select('grn.*', 'ai.institute_name', 'ai.project_name', 'ac.company_name')
                ->where('grn.created_by', Auth::user()->emp_id)
                ->orderBy('grn.pcv_no', 'desc')
                ->get();
        }


        return view(
            'accounts.finance.petty_cash.voucher_listing',
            compact(
                'pettycashvouchers',

            )
        );
    }
    public function pettyCashVoucherStore(Request $request)
    {
        $formattedDate = date('Y-m-d', strtotime($request->date));
        $curent_time = date("Y-m-d");

        // $pcv_no = $request->pcv_no;
        $pcv_no = DB::table('petty_cash_voucher')->select(DB::raw('MAX(TO_NUMBER(pcv_no)) as pcv_no'))
            ->value('pcv_no');

        if ($pcv_no == null) {
            $pcv_no = 1;
        } else {
            $pcv_no = $pcv_no + 1;
        }

        $rules = [
            "date" => 'required',
            'assign_company' => 'required',
            'assign_project' => 'required',
            'items' => 'required|array',
            'items.*.items_code' => 'required',
            'items.*.department_id' => 'required',
            'items.*.remarks' => 'required',
            'items.*.total_qty' => 'required',
            'items.*.per_qty_budget' => 'required',
            'items.0.bill' => 'required',



        ];

        $messages = [
            'items.*.department_id.required' => 'The department is not selected.',
            'items.*.remarks.required' => 'Remarks for each field are mandatory.',
            'items.*.items_code.required' => 'Item should be selected.',
            'items.*.total_qty.required' => 'Enter the Quantity',
            'items.*.per_qty_budget.required' => 'Enter the Per Unit value ',
            'items.0.bill.required' => 'Atleast one bill attachment is required ',


            'assign_company.required' => 'The company field is required.',
            'assign_project.required' => 'The project field is required.',
            'assign_faculty.required' => 'The faculty field is required.',
            'items.required' => 'The All field is required.',
            'assign_budget_type.required' => 'The assign budget type field is required.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            // dd($validator->errors()->all());

            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first()
            ]);
        }
        // dd(1);
        try {
            DB::beginTransaction();

            $pcv_id = DB::table('petty_cash_voucher')->insertGetId([
                'pcv_no' => $pcv_no,
                'pcv_date' => $formattedDate,
                'company_code' => $request->assign_company,
                'project_code' => $request->assign_project,
                'institute_code' => $request->assign_institute,
                'description' => $request->description,
                'total_amount' => $request->total_amount,
                'saved_as' => $request->saved_as,
                'is_active' => 1,
                'items' => count($request->items),
                'created_at' => $curent_time,
                'created_by' => Auth::user()->emp_id,
                'updated_at' => $curent_time
            ]);

            foreach ($request->items as $index => $item) {

                $filename = null;

                if ($request->hasFile('items.' . $index . '.bill')) {
                    $file = $request->file('items.' . $index . '.bill');

                    $ext = $file->getClientOriginalExtension();
                    $filename = time() . '-' . $index . '.' . $ext;

                    $file->move(public_path() . '/petty_cash/voucher/', $filename);
                }

                if (isset($item['items_code'])) {
                    $title = DB::table('acc_items')->where('item_code', '=', $item['items_code'])->pluck('item')->first();

                    DB::table('petty_cash_voucher_items')->insert([
                        'pcv_id' => $pcv_id,
                        'department_code' => $item['department_id'],
                        'item_code' => $item['items_code'],
                        'title_of_item' => $title,
                        'measurement_of_unit' => $item['measurement_of_unit'],
                        'quantity' => $item['total_qty'],
                        'per_qty_budget' => $item['per_qty_budget'],
                        'remarks' => $item['remarks'],
                        'total_budget_amount' => $item['total_budget_amount'],
                        'bill' => $filename,
                        'created_at' => $curent_time,
                        'updated_at' => $curent_time
                    ]);
                }
            }

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'succesfully petty cash voucher created'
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

    public function pettyCashVoucherPrint($id)
    {
        $pcv = DB::table('petty_cash_voucher as pcv')
            ->select('pcv.*', 'i.institute_name', 'c.company_name', 'i.project_name')
            ->where('pcv.pcv_no', $id)
            ->join('acc_institute as i', 'i.institute_code', 'pcv.institute_code')
            ->join('acc_companies as c', 'c.company_code', 'pcv.company_code')
            ->get();

        foreach ($pcv as $key => $item) {
            $items = DB::table('petty_cash_voucher_items as pi')
                ->select('pi.*', 'ac.department_name')
                ->join('petty_cash_voucher as p', 'p.id', '=', 'pi.pcv_id')
                ->join('acc_department as ac', 'ac.department_code', 'pi.department_code')
                ->where('pi.pcv_id', $item->id)
                ->get();

            // Convert the $items collection to an array and assign it to a new property
            $pcv[$key]->items = $items->toArray();
        }

        $pcv[0]->emp_name = Auth::user()->emp_name;
        $pcv[0]->emp_id = Auth::user()->emp_id;

        $data = [
            'pcv' => $pcv[0]
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.templates.petty_cash_voucher', $data)->setPaper('a4', 'landscape');

        return $pdf->stream('pcv.pdf');
    }


    public function pettyCashVoucheredit($id)
    {
        $content = DB::table('petty_cash_voucher as grn')
            ->leftJoin('acc_companies as ac', 'ac.company_code', '=', 'grn.company_code')
            ->leftJoin('acc_operating_units as opu', 'opu.project_code', '=', 'grn.project_code')
            ->leftJoin('acc_institute as ai', 'ai.institute_code', '=', 'grn.institute_code')
            // ->join('acc_items as aci', 'aci.institute_code', '=', 'grn.institute_code')
            ->select('grn.*', 'ac.company_name', 'opu.project_name', 'ai.institute_name')
            ->where('grn.pcv_no', $id)
            ->first();
        if ($content->is_advice == 1) {
            return 'Advice is already submitted of this petty cash';
        }
        $content->items = DB::table('petty_cash_voucher_items')
            ->leftJoin('acc_department', 'acc_department.department_code', '=', 'petty_cash_voucher_items.department_code')
            ->leftJoin('acc_items', 'acc_items.item_code', '=', 'petty_cash_voucher_items.item_code')
            ->where('pcv_id', $content->id)->get();
        // dd($content);
        //    dd($content);
        $pettycashvouchers = DB::table('petty_cash_voucher as grn')
            ->join('acc_companies as ac', 'ac.company_code', '=', 'grn.company_code')
            ->join('acc_operating_units as opu', 'opu.project_code', '=', 'grn.project_code')
            ->join('acc_institute as ai', 'ai.institute_code', '=', 'grn.institute_code')
            // ->join('acc_items as aci', 'aci.institute_code', '=', 'grn.institute_code')
            ->select('*')
            ->orderBy('grn.pcv_no', 'desc')
            ->get();

        $companies = DB::table('acc_companies')->select('*')->get();
        $projects = DB::table('acc_institute')->select('*')->get();
        $institutes = DB::table('acc_institute')->select('*')->get();

        $department = DB::table('acc_department as ad')
            ->join('acc_faculties', 'acc_faculties.faculty_code', '=', 'ad.faculty_code')
            ->join('acc_institute', 'acc_institute.faculty_code', '=', 'acc_faculties.faculty_code')
            // ->where('department_name' ,'like', '%FINANCE%')
            ->select('*')
            ->get();
        // dd($department);

        $items = DB::table('acc_items')
            ->leftJoin('acc_sub_gl_accounts', 'acc_items.SUB_GL_ACC_CODE', '=', 'acc_sub_gl_accounts.SUB_GL_ACC_CODE')
            ->leftJoin('acc_budget_group_accounts', 'acc_sub_gl_accounts.GROUP_ACC_BUDGETING', '=', 'acc_budget_group_accounts.budget_group_acc_code')
            ->leftJoin('acc_measurement_of_unit', 'acc_measurement_of_unit.measurement_of_unit_code', '=', 'acc_items.measurement_of_unit_code')
            // ->select('acc_items.item_code', 'acc_items.item' , 'budget_group_acc_code','measurement_of_unit_code','status', 'measurement_of_unit')
            ->where('acc_items.status', 'Active')
            ->where('acc_items.pcv_flag', 'Y')
            ->get();

        return view(
            'accounts.finance.petty_cash.voucher_create',
            compact(
                'pettycashvouchers',
                'companies',
                'projects',
                'institutes',
                'department',
                'items',
                'content'
            )
        );

    }

    public function pettyCashVoucherUpdate(Request $request)
    {
        // dd($request->all());/
        $curent_time = date("Y-m-d");

        $pcv_no = $request->pcv_no;
        $rules = [
            // "date" => 'required',
            'assign_company' => 'required',
            'assign_project' => 'required',
            'items' => 'required|array',
            'items.*.items_code' => 'required',
            'items.*.department_id' => 'required',
            'items.*.remarks' => 'required',
            'items.*.total_qty' => 'required',
            'items.*.per_qty_budget' => 'required',
            // 'items.0.bill' => 'required',



        ];

        $messages = [
            'items.*.department_id.required' => 'The department is not selected.',
            'items.*.remarks.required' => 'Remarks for each field are mandatory.',
            'items.*.items_code.required' => 'Item should be selected.',
            'items.*.total_qty.required' => 'Enter the Quantity',
            'items.*.per_qty_budget.required' => 'Enter the Per Unit value ',
            'items.0.bill.required' => 'Atleast one bill attachment is required ',


            'assign_company.required' => 'The company field is required.',
            'assign_project.required' => 'The project field is required.',
            'assign_faculty.required' => 'The faculty field is required.',
            'items.required' => 'The All field is required.',
            'assign_budget_type.required' => 'The assign budget type field is required.',
        ];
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
            $pcv_id = DB::table('petty_cash_voucher')->where('pcv_no', $pcv_no)->pluck('id')->first();
            DB::table('petty_cash_voucher')->where('pcv_no', $pcv_no)->update([
                'company_code' => $request->assign_company,
                'project_code' => $request->assign_project,
                'institute_code' => $request->assign_institute,
                'description' => $request->description,
                'total_amount' => $request->total_amount,
                // 'saved_as' => $request->saved_as,
                'is_active' => 1,
                'items' => count($request->items),
                'created_by' => Auth::user()->emp_id,
                'updated_at' => $curent_time
            ]);
            DB::table('petty_cash_voucher_items')->where('pcv_id', $pcv_id)->delete();
            foreach ($request->items as $index => $item) {

                if (isset($item['bill']) && gettype($item['bill']) == 'string') {
                    $filename = $item['bill'];

                } else {
                    $filename = null;

                }




                if ($request->hasFile('items.' . $index . '.bill')) {
                    $file = $request->file('items.' . $index . '.bill');

                    $ext = $file->getClientOriginalExtension();
                    $filename = time() . '-' . $index . '.' . $ext;
                    // dd($filename);

                    $file->move(public_path() . '/petty_cash/voucher/', $filename);
                }
                // dd($filename);
                if (isset($item['items_code'])) {

                    $title = DB::table('acc_items')->where('item_code', '=', $item['items_code'])->pluck('item')->first();
                    $data = [
                        'pcv_id' => $pcv_id,
                        'department_code' => $item['department_id'],
                        'item_code' => $item['items_code'],
                        'title_of_item' => $title,
                        'measurement_of_unit' => $item['measurement_of_unit'],
                        'quantity' => $item['total_qty'],
                        'per_qty_budget' => $item['per_qty_budget'],
                        'remarks' => $item['remarks'],
                        'total_budget_amount' => $item['total_budget_amount'],
                        'bill' => $filename,
                        'created_at' => $curent_time,
                        'updated_at' => $curent_time
                    ];
                    DB::table('petty_cash_voucher_items')->insert($data);

                }
            }

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'succesfully petty cash voucher updated'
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
    public function pettyCashReimbursementAdviceCreate()
    {
        try {
            if (
                Auth::user()->emp_id == 1006192 || Auth::user()->emp_id == 1005152 || Auth::user()->emp_id == 1005870 || Auth::user()->emp_id ==
                1002140 || Auth::user()->emp_id ==
                1001895
            ) {
                $pettycashreimbursements = DB::table('petty_cash_reimbursement_advice as pcra')
                    ->join('acc_companies as ac', 'ac.company_code', '=', 'pcra.company_code')
                    ->join('acc_operating_units as opu', 'opu.project_code', '=', 'pcra.project_code')
                    ->join('acc_institute as ai', 'ai.institute_code', '=', 'pcra.institute_code')
                    ->join('acc_sub_gl_accounts as sub', 'sub.sub_gl_acc_code', '=', 'pcra.petty_cash_account_code')

                    ->select('*')
                    // ->where('pcra.created_by', Auth::user()->emp_id)
                    ->orderBy('pcra.pcra_no', 'desc')
                    ->get();

                foreach ($pettycashreimbursements as $item) {
                    $item->levels = DB::table('signing_form')
                        ->where('form_type', 'pcra')
                        ->where('form_no', $item->pcra_no)
                        ->get();
                    $item->jv_no = DB::table('acc_transactions_detail')->where('pcra_no', $item->pcra_no)->pluck('transaction_id')->first();
                    $item->bpv_no = DB::table('acc_transactions_detail')->where('voucher_no', '!=', null)->where('voucher_no', $item->jv_no)->pluck('transaction_id')->first();
                }
            } else {
                $pettycashreimbursements = DB::table('petty_cash_reimbursement_advice as pcra')
                    ->join('acc_companies as ac', 'ac.company_code', '=', 'pcra.company_code')
                    ->join('acc_operating_units as opu', 'opu.project_code', '=', 'pcra.project_code')
                    ->join('acc_institute as ai', 'ai.institute_code', '=', 'pcra.institute_code')
                    ->join('acc_sub_gl_accounts as sub', 'sub.sub_gl_acc_code', '=', 'pcra.petty_cash_account_code')

                    ->select('*')
                    ->where('pcra.created_by', Auth::user()->emp_id)
                    ->orderBy('pcra.pcra_no', 'desc')
                    ->get();

                foreach ($pettycashreimbursements as $item) {
                    $item->levels = DB::table('signing_form')
                        ->where('form_type', 'pcra')
                        ->where('form_no', $item->pcra_no)
                        ->get();

                    $item->jv_no = DB::table('acc_transactions_detail')->where('pcra_no', $item->pcra_no)->pluck('transaction_id')->first();
                    if (isset($item->jv_no)) {
                        $item->bpv_no = DB::table('acc_transactions_detail')->where('voucher_no', '!=', null)->where('voucher_no', $item->jv_no)->pluck('transaction_id')->first();

                    }

                }
            }

            // dd($pettycashreimbursements);
            $pcra_no = DB::table('petty_cash_reimbursement_advice')->select(DB::raw('MAX(TO_NUMBER(pcra_no)) as pcra_no'))
                ->value('pcra_no');
            $pcra_no = $pcra_no + 1;

            $petty_cash_acc = DB::table('acc_sub_gl_accounts')->where('gl_acc', '=', '35014')->get();

            $companies = DB::table('acc_companies')->select('*')->get();

            $projects = DB::table('acc_institute')->select('*')->get();

            $institutes = DB::table('acc_institute')->select('*')->get();
            $ums_institute = DB::table('employees')->where('emp_id', Auth::user()->emp_id)->pluck('ums_institute')->first();

            if (
                Auth::user()->emp_id == 1006192 || Auth::user()->emp_id == 1005152 || Auth::user()->emp_id == 1005870 || Auth::user()->emp_id ==
                1002140 || Auth::user()->emp_id ==
                1001895 || Auth::user()->emp_id == 1000754
            ) {

                $institutes = DB::table('acc_institute')->select('*')->get();
                $companies = DB::table('acc_companies')->select('*')->get();
            } else {
                $institutes = DB::table('acc_institute')->where('institute_code', $ums_institute)->select('*')->get();
                $companies = DB::table('acc_companies')->where('company_code', $institutes[0]->company_code)->select('*')->get();
            }
            $employees = DB::table('employees')->select('*')->where('emp_status', 'Active')->get();

            return view('accounts.finance.petty_cash.reimbursement_advice_create', compact('pettycashreimbursements', 'companies', 'projects', 'institutes', 'employees', 'petty_cash_acc', 'pcra_no'));
        } catch (Exception $e) {
            return response()->json('exception/error');
        }
    }

    public function pettyCashReimbursementAdviceGetData(Request $request)
    {
        $from_date = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->from_data)));
        $to_date = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->to_date)));
        $department = DB::table('acc_department')->select('*')->get();
        $all_items = DB::table('acc_items')
            ->join('acc_sub_gl_accounts', 'acc_items.SUB_GL_ACC_CODE', '=', 'acc_sub_gl_accounts.SUB_GL_ACC_CODE')
            ->join('acc_budget_group_accounts', 'acc_sub_gl_accounts.GROUP_ACC_BUDGETING', '=', 'acc_budget_group_accounts.budget_group_acc_code')
            ->join('acc_measurement_of_unit', 'acc_measurement_of_unit.measurement_of_unit_code', '=', 'acc_items.measurement_of_unit_code')
            // ->select('acc_items.item_code', 'acc_items.item' , 'budget_group_acc_code','measurement_of_unit_code','status', 'measurement_of_unit')
            ->get();

        $petty_cash_voucher = DB::table('petty_cash_voucher')
            ->whereBetween('pcv_date', [$from_date, $to_date])
            ->where('is_advice', '=', 0)
            ->where('company_code', '=', $request->company)
            ->where('project_code', '=', $request->project)
            ->where('institute_code', '=', $request->institute)
            ->where('created_by', '=', Auth::user()->emp_id)

            ->orderBy('pcv_no', 'asc')
            ->get();
        if (isset($request->department) && !empty($request->department)) {
            // dd(1);
            foreach ($petty_cash_voucher as $key => $item) {
                $items = DB::table('petty_cash_voucher_items as pi')

                    ->select('pi.*', 'acc_department.department_name')

                    ->join('petty_cash_voucher as p', 'p.id', '=', 'pi.pcv_id')
                    ->join('acc_department', 'acc_department.department_code', '=', 'pi.department_code')

                    ->where('pi.pcv_id', $item->id)
                    ->where('pi.department_code', $request->department)
                    ->get();
                // dd($items);
                // Convert the $items collection to an array and assign it to a new property
                $petty_cash_voucher[$key]->items = $items->toArray();
            }
        } else {
            foreach ($petty_cash_voucher as $key => $item) {
                $items = DB::table('petty_cash_voucher_items as pi')
                    ->select('pi.*', 'acc_department.department_name')
                    ->join('petty_cash_voucher as p', 'p.id', '=', 'pi.pcv_id')
                    ->join('acc_department', 'acc_department.department_code', '=', 'pi.department_code')
                    ->where('pi.pcv_id', $item->id)
                    ->get();

                // dd( $items );
                // Convert the $items collection to an array and assign it to a new property
                $petty_cash_voucher[$key]->items = $items->toArray();
            }
        }

        // dd($petty_cash_voucher);

        return response()->json([
            'status' => true,
            'data' => $petty_cash_voucher,
            'department' => $department,
            'all_items' => $all_items
        ]);
    }

    public function GetEmployeeBankDetails(Request $request)
    {
        $emp_code = $request->emp_code;
        $data = DB::table('employees')->where('emp_id', '=', $emp_code)->select('branch_code', 'account_no', 'emp_name', 'bank_title')->first();

        return response()->json(['status' => true, 'data' => $data]);
    }

    public function pettyCashReimbursementAdviceStore(Request $request)
    {
        $date = date('Y-m-d', strtotime($request->date));
        $from_date = date('Y-m-d', strtotime($request->from_date));
        $to_date = date('Y-m-d', strtotime($request->to_date));
        $curent_time = date("Y-m-d");
        $pcra_no = DB::table('petty_cash_reimbursement_advice')->select(DB::raw('MAX(TO_NUMBER(pcra_no)) as pcra_no'))
            ->value('pcra_no');
        $pcra_no = $pcra_no + 1;

        $status = '';
        $message = '';

        $userprofile = $request->session()->get('userinfo');

        $rules = [
            "date" => 'required',
            'assign_company' => 'required',
            'assign_petty_cash_account' => 'required',
            'assign_project' => 'required',
            'assign_payment_mode' => 'required',
            'assign_code' => 'required',
            'items' => 'required',


        ];

        $messages = [
            'Pab_no.required' => 'The Pab_no field is not generated.',
            'budget_year.required' => 'The budget year field is required.',
            'date.required' => 'The date field is required.',
            'assign_company.required' => 'The company field is required.',
            'assign_project.required' => 'The project field is required.',
            'assign_faculty.required' => 'The faculty field is required.',
            'items.required' => 'The table data required',

        ];

        $formData = [
            'pcv_date' => $request->input('pcv_date') ? Carbon::parse($request->input('pcv_date'))->format('Y-m-d') : null,
            'company_code' => $request->input('company_code') ?: null,
            'project_code' => $request->input('project_code') ?: null,
            'institute_code' => $request->input('institute_code') ?: null,
            'total_amount' => $request->input('total_amount') ?: null,
            'item' => $request->input('item') ?: null,
            'description' => $request->input('description') ?: null,
            'remarks' => $request->input('remarks') ?: null,
            'saved_as' => $status,
            'created_at' => Carbon::now(),
            'created_by' => $userprofile->emp_id,
            'updated_by' => $userprofile->emp_id,
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {

            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first()
            ]);
        }

        try {
            DB::beginTransaction();

            $pcra_id = DB::table('petty_cash_reimbursement_advice')->insertGetId([
                'id' => $pcra_no,
                'PCRA_no' => $pcra_no,
                'from_date' => $from_date,
                'to_date' => $to_date,
                'PCRA_date' => $date,
                'company_code' => $request->assign_company,
                'project_code' => $request->assign_project,
                'petty_cash_account_code' => $request->assign_petty_cash_account,
                'institute_code' => $request->assign_institute,
                'emp_id' => $request->assign_code,
                'bank_title' => $request->bank_title,
                'branch_code' => $request->branch_code,
                'account_no' => $request->account_no,
                'total_amount' => $request->total_amount,
                'payment_mode' => $request->assign_payment_mode,
                'saved_as' => $request->saved_as,
                'is_active' => 1,
                'description' => $request->description,
                'items' => count($request->items),
                'created_by' => auth()->id(),
                'created_at' => $curent_time,
                'updated_at' => $curent_time
            ]);

            foreach ($request->items as $index => $item) {
                $filename = $item['bill'];

                if (isset($item['items_code'])) {
                    $title = DB::table('acc_items')->where('item_code', '=', $item['items_code'])->pluck('item')->first();
                    DB::table('petty_cash_reimbursement_advice_items')->insert([
                        'pcra_id' => $pcra_id,
                        'pcv_no' => $item['pcv'],
                        'department_code' => $item['department_id'],
                        'emp_id' => $request->assign_code,
                        'item_code' => $item['items_code'],
                        'title_of_item' => $title,
                        'measurement_of_unit' => $item['measurement_of_unit'],
                        'quantity' => $item['total_qty'],
                        'per_qty_budget' => $item['per_qty_budget'],
                        'total_budget_amount' => $item['total_budget_amount'],
                        'remarks' => $item['remarks'],
                        'bill' => $filename,
                        'created_at' => $curent_time,
                        'updated_at' => $curent_time
                    ]);
                    DB::table('petty_cash_voucher')->where('pcv_no', $item['pcv'])->update(['is_advice' => 1]);
                }
            }

            $max = DB::table('signing')->where('form_type', 'pcra')->max('step');
            $max_id = DB::table('signing_form')->max('id');

            for ($i = 0; $i < $max; $i++) {
                DB::table('signing_form')->insert([
                    'id' => $max_id + $i + 1,
                    'form_type' => 'pcra',
                    'step' => $i + 1,
                    'form_no' => $pcra_id,
                    'status' => $i == 0 ? 'pending' : 'wait',
                    'created_at' => $curent_time,
                    'updated_at' => $curent_time
                ]);
            }
            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Succesfully Petty Cash Reimbursement Advice Created'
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

    public function pettyCashVoucherApproval()
    {
        $emp_id = Auth::user()->emp_id;
        $acc_heirarchy = DB::table('acc_hierarchy')->where('emp_id', Auth::user()->emp_id)->get();
 $list = DB::select("
    SELECT DISTINCT
        pcra.pcra_no,
        pcra.created_by,
        pcra.total_amount,
        pcra.institute_code,
        pcra.project_code,
        pcra.company_code,
        ah.level_id,
        sub.SUB_GL_ACC,
        emp.emp_id,
        sf.status AS signing_status,
        sf.step,
        sf.sign_by
    FROM
        petty_cash_reimbursement_advice pcra
    JOIN
        acc_hierarchy ah ON pcra.created_by = ah.emp_id
    JOIN
        signing_form sf ON pcra.pcra_no = sf.form_no
    JOIN
        acc_sub_gl_accounts sub ON sub.SUB_GL_ACC_CODE = pcra.PETTY_CASH_ACCOUNT_CODE
    JOIN
        employees emp ON emp.emp_id = ah.level_id
    WHERE
        pcra.is_active = 1
        AND sf.form_type = 'pcra'
        AND sf.status = 'pending'
        AND ah.level_id = $emp_id
        AND sf.step = ah.level_no
        AND (
            -- Either the institute codes match
            (pcra.institute_code IS NOT NULL AND ah.institute_code IS NOT NULL AND pcra.institute_code = ah.institute_code)
            -- Or the approver has NULL institute code and there's no other approver with matching institute code
            OR (
                ah.institute_code IS NULL 
                AND NOT EXISTS (
                    SELECT 1 FROM acc_hierarchy ah2 
                    WHERE ah2.level_no = ah.level_no 
                    AND ah2.institute_code IS NOT NULL 
                    AND ah2.institute_code = pcra.institute_code
                )
            )
        )
");


        // dd($emp_id);
        // $list = DB::table('petty_cash_reimbursement_advice as pcra')
        //     ->join('acc_hierarchy as ah', 'pcra.created_by', '=', 'ah.emp_id')
        //     ->join('signing_form as sf', 'pcra.pcra_no', '=', 'sf.form_no')
        //     ->join('acc_sub_gl_accounts as sub', 'sub.SUB_GL_ACC_CODE', '=', 'pcra.PETTY_CASH_ACCOUNT_CODE')
        //     ->join('employees as emp', 'emp.emp_id', '=', 'ah.level_id')
        //     ->where('pcra.is_active', 1)
        //     ->where('sf.form_type', 'pcra')
        //     ->where('sf.status', 'pending')
        //     ->where('ah.level_id', Auth::user()->emp_id)
        //     ->where('sf.step', '=' ,'ah.level_no')
        //     ->select(
        //         'pcra.pcra_no', // Example of selecting specific columns
        //         'pcra.created_by',
        //         'pcra.total_amount',
        //         'pcra.institute_code',
        //         'pcra.project_code',
        //         'pcra.company_code',
        //         'ah.level_id',
        //         'sub.SUB_GL_ACC',
        //         'emp.emp_id',
        //         'sf.status as signing_status',
        //         'sf.step',
        //         'sf.sign_by'
        //     )
        //     ->distinct()
        //     ->get();

        // dd($list);
        foreach ($list as $key => $value) {

            if ($value->step != 1) {
                $last_step = DB::table('signing_form')
                    ->where('form_no', $value->pcra_no)
                    ->where('form_type', 'pcra')
                    ->where('step', $value->step - 1)
                    ->pluck('sign_by')
                    ->first();
                $status = DB::table('signing_form')
                    ->where('form_no', $value->pcra_no)
                    ->where('step', $value->step - 1)
                    ->where('form_type', 'pcra')

                    ->pluck('status')
                    ->first();
                $value->last_status = $status;
                $value->last_emp_name = DB::table('employees')->where('emp_id', $last_step)->pluck('emp_name')->first();
            } else {
                $value->last_status = null;
                $value->last_emp_name = 'N/A';
            }
        }
        return view(
            'accounts.finance.petty_cash.Approvalofpcv',
            compact(
                'list',
            )
        );
        // dd( $list);
    }
    public function pettyCashVoucherApprovalSubmit(Request $request)
    {

        // dd($request->all());    
        try {
            DB::beginTransaction();
            if ($request->action == 'approved') {
                // dd(1);
                DB::table('petty_cash_reimbursement_advice')->where('pcra_no', $request->pcra_no)->update([
                    'total_amount' => $request->in_total
                ]);
                foreach ($request->items as $index => $item) {
                    // dd($item['pcra_id']);
                    $filename = $item['old_bill'];
                    // dd( $filename);
                    if ($request->hasFile('items.' . $index . '.bill')) {
                        //  dd( $index);
                        $file = $request->file('items.' . $index . '.bill');

                        $ext = $file->getClientOriginalExtension();
                        $filename = time() . '-' . $index . '.' . $ext;
                        // dd( $filename);
                        $file->move(public_path() . '/petty_cash/voucher/', $filename);
                    }
                    // dd();

                    if (isset($item['remove_file']) && $item['remove_file'] == 'on') {
                        $filename = null;
                    }
                    // dd($filename);
// dd( $filename);
                    DB::table('petty_cash_reimbursement_advice_items')->where('id', $item['pcra_id'])->update([
                        'item_code' => $item['title_of_item'],
                        'title_of_item' => DB::table('acc_items')->where('item_code', $item['title_of_item'])->pluck('item')->first(),
                        'quantity' => $item['total_qty'],
                        'per_qty_budget' => $item['per_qty_budget'],
                        'total_budget_amount' => $item['total_budget_amount'],
                        'remarks' => $item['remarks'],
                        'bill' => $filename
                    ]);

                }

                DB::table('signing_form')
                    ->where('form_type', 'pcra')
                    ->where('form_no', $request->pcra_no)
                    ->where('step', $request->step + 1)
                    ->update(
                        [
                            'status' => 'pending',
                            'updated_at' => null
                        ]
                    );

            } else if ($request->action == 'revert') {

                DB::table('signing_form')
                    ->where('form_type', 'pcra')
                    ->where('form_no', $request->pcra_no)
                    ->where('step', $request->step - 1)
                    ->update(
                        [
                            'status' => 'pending',

                        ]
                    );
            }

            DB::table('signing_form')
                ->where('form_type', 'pcra')
                ->where('form_no', $request->pcra_no)
                ->where('step', $request->step)

                ->update(
                    [
                        'status' => $request->action,
                        'sign_by' => Auth::user()->emp_id,
                        'updated_at' => date('Y-m-d')
                    ]
                );

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'succesfully petty cash voucher updated'
            ]);
            // dd(2);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
        // dd( $list);
    }

    public function ApprovalRight()
    {

    }
    public function pettyCashReimbursementAdvicePdf($id)
    {
        $pcra = DB::table('petty_cash_reimbursement_advice as pcra')
            ->join('acc_companies as ac', 'ac.company_code', '=', 'pcra.company_code')
            ->join('acc_institute as aip', 'aip.project_code', 'pcra.project_code')
            ->join('acc_institute as ai', 'ai.institute_code', 'pcra.institute_code')
            ->select('pcra.*', 'ac.company_name', 'ai.institute_name', 'aip.project_name')
            ->where('pcra.pcra_no', $id)->get();
        $datetime = Carbon::parse($pcra[0]->created_at);

        // Format the Carbon instance to extract the date part
        $date = $datetime->toDateString();
        $pcra[0]->time = $date;
        foreach ($pcra as $key => $item) {

            $items = DB::table('petty_cash_reimbursement_advice_items as pcrai')
                ->join('acc_department as ad', 'ad.department_code', '=', 'pcrai.department_code')
                ->select('pcrai.*', 'ad.department_name')
                ->where('pcrai.per_qty_budget', '>', 0)
                ->where('pcrai.pcra_id', $item->id)
                ->get();


            // Convert the $items collection to an array and assign it to a new property
            $pcra[$key]->items = $items->toArray();
        }

        $pcra[0]->emp_name = Auth::user()->emp_name;
        $pcra[0]->emp_ids = Auth::user()->emp_id;
        $pcra[0]->created_id = $pcra[0]->created_by;
        $uniqueSigningSteps = DB::table('signing')
            ->select('step', DB::raw('MAX(id) as id'), DB::raw('MAX(form_type) as form_type'), DB::raw('MAX(sign_name) as sign_name')) // Adjust columns as necessary
            ->where('form_type', '=', 'pcra')
            ->groupBy('step')
            ->orderBy('step', 'asc')
            ->get();

        foreach ($uniqueSigningSteps as $step) {
            $status = DB::table('signing_form')
                ->where('form_type', 'pcra')
                ->where('form_no', $pcra[0]->pcra_no)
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
                    ->where('form_type', 'pcra')
                    ->where('form_no', $pcra[0]->pcra_no)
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
        $pcra[0]->created_name = DB::table('employees')->where('emp_id', $pcra[0]->created_by)->pluck('emp_name')->first();
        $data = [
            'pcra' => $pcra[0],
            'signing' => $uniqueSigningSteps,
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.petty_cash.reimbursement_advice_pdf', $data)->setPaper('a4', 'landscape');

        return $pdf->stream('petty-cash-reimbursement-advice.pdf');
    }

    public function pettyCashRegisterCreate()
    {
        // dd(1);
        try {
            $companies = DB::table('acc_companies')->select('*')->get();
            $projects = DB::table('acc_institute')->select('*')->get();
            $institutes = DB::table('acc_institute')->select('*')->get();
            $employees = DB::table('employees')->select('*')->get();

            return view('accounts.finance.petty_cash.register', compact('companies', 'projects', 'institutes', 'employees'));
        } catch (Exception $e) {
            return response()->json('exception/error');
        }
    }
    public function pettyCashStepApprove($id, $step)
    {
        $pcra = DB::table('petty_cash_reimbursement_advice')
            ->leftJoin('acc_companies', 'acc_companies.company_code', '=', 'petty_cash_reimbursement_advice.company_code')
            ->leftJoin('acc_institute', 'acc_institute.institute_code', '=', 'petty_cash_reimbursement_advice.institute_code')
            ->select('petty_cash_reimbursement_advice.*', 'acc_institute.institute_name', 'acc_institute.company_name', 'acc_institute.project_name')
            ->where('petty_cash_reimbursement_advice.pcra_no', $id)->first();

        $pcra->items = DB::table('petty_cash_reimbursement_advice_items')
            ->join('acc_department', 'acc_department.department_code', '=', 'petty_cash_reimbursement_advice_items.department_code')

            // ->leftJoin('acc_items', 'acc_items.item_code', '=', 'petty_cash_reimbursement_advice_items.item_code')
            ->where('petty_cash_reimbursement_advice_items.pcra_id', $id)->select('petty_cash_reimbursement_advice_items.*', 'acc_department.department_code', 'acc_department.department_name')->distinct()->get();
        // dd($pcra);
        foreach ($pcra->items as $key => $value) {
            $pcra->items[$key]->item_name = DB::table('acc_items')->where('item_code', $value->item_code)->pluck('item')->first();
            # code...
        }
        $items = DB::table('acc_items')
            ->join('acc_sub_gl_accounts', 'acc_sub_gl_accounts.sub_gl_acc_code', '=', 'acc_items.sub_gl_acc_code')
            ->distinct()
            ->where('acc_items.status', 'Active')->get();


        $signing = DB::table('acc_hierarchy')
            ->join('signing_form', 'signing_form.step', '=', 'acc_hierarchy.level_no')
            ->where('acc_hierarchy.emp_id', $pcra->created_by)
            ->where('signing_form.form_type', 'pcra')
            ->where('signing_form.form_no', $pcra->pcra_no)

            ->where('signing_form.step', $step)
            ->first();

        //  dd(   $pcra );
        return view('accounts.finance.petty_cash.step_approval_pcv', compact('signing', 'pcra', 'step', 'id', 'items'));

    }
    public function pettyCashRegisterPdf($id)
    {
        $pcr = DB::table('petty_cash_reimbursement_advice as pcr')
            ->join('acc_companies as ac', 'ac.company_code', '=', 'pcr.company_code')
            ->join('acc_institute as aip', 'aip.project_code', 'pcr.project_code')
            ->join('acc_institute as ai', 'ai.institute_code', 'pcr.institute_code')
            ->select('pcr.*', 'ac.company_name', 'ai.institute_name', 'aip.project_name')
            ->where('pcr.pcr', $id)->get();

        foreach ($pcr as $key => $item) {

            $items = DB::table('petty_cash_reimbursement_advice_items as pcrai')
                ->join('acc_department as ad', 'ad.department_code', 'pcrai.department_code')
                ->select('pcrai.*', 'ad.department_name')
                ->where('pcrai.pcra_id', $item->id)->get();

            // Convert the $items collection to an array and assign it to a new property
            $pcr[$key]->items = $items->toArray();
        }

        $pcr[0]->emp_name = Auth::user()->emp_name;
        $pcr[0]->emp_ids = Auth::user()->emp_id;

        $data = [
            'pcr' => $pcr[0]
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.petty_cash.reimbursement_advice_pdf', $data)->setPaper('a4', 'potrait');

        return $pdf->stream('petty-cash-register-advice.pdf');
    }

    public function pettyCashRegisterGetData(Request $request)
    {
        $from_date = date('Y-m-d', strtotime(str_replace('/', '-', $request->from_data)));
        $to_date = date('Y-m-d', strtotime(str_replace('/', '-', $request->to_date)));

        $department = DB::table('acc_department')->select('*')->get();
        $all_items = DB::table('acc_items')
            ->join('acc_sub_gl_accounts', 'acc_items.SUB_GL_ACC_CODE', '=', 'acc_sub_gl_accounts.SUB_GL_ACC_CODE')
            ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_Acc_code')
            ->join('acc_budget_group_accounts', 'acc_sub_gl_accounts.GROUP_ACC_BUDGETING', '=', 'acc_budget_group_accounts.budget_group_acc_code')
            ->join('acc_measurement_of_unit', 'acc_measurement_of_unit.measurement_of_unit_code', '=', 'acc_items.measurement_of_unit_code')
            ->select('acc_items.*', 'acc_sub_gl_accounts.*', 'acc_budget_group_accounts.*', 'acc_measurement_of_unit.*', 'acc_gl_accounts.gl_acc as gl_acc_name')
            ->get();

        $petty_cash_voucher = DB::table('petty_cash_voucher')
            ->whereBetween('pcv_date', [$from_date, $to_date])
            ->where('company_code', '=', $request->company)
            ->where('project_code', '=', $request->project)
            ->where('institute_code', '=', $request->institute)
            ->orderBy('pcv_no', 'asc')
            ->get();

        foreach ($petty_cash_voucher as $key => $item) {
            $items = DB::table('petty_cash_voucher_items as pi')
                ->select('pi.*')
                ->join('petty_cash_voucher as p', 'p.id', '=', 'pi.pcv_id')
                ->where('pi.pcv_id', $item->id)
                ->get();

            // Convert the $items collection to an array and assign it to a new property
            $petty_cash_voucher[$key]->items = $items->toArray();
        }

        return response()->json([
            'status' => true,
            'data' => $petty_cash_voucher,
            'department' => $department,
            'all_items' => $all_items
        ]);
    }

    public function MergePDF(Request $request)
    {
        if ($request->has('files')) {
            $pdf = PDFMerger::init();

            foreach ($request->input('files') as $key => $value) {
                if (isset($value)) {
                    if (file_exists(public_path('/petty_cash/voucher/' . $value))) {
                        $pdf->addPDF(public_path('/petty_cash/voucher/' . $value), 'all');
                    }
                }
            }

            $fileName = time() . '-petty-cash-bills.pdf';
            $pdf->merge();
            $pdf->save(public_path('/petty_cash/voucher/' . $fileName));
            return response()->json(['path' => $fileName, 'status' => true]);
        } else {
            return response()->json(['status' => false]);
        }
    }

    public function JournalVoucherCreate()
    {
        $pcra_no = DB::table('petty_cash_reimbursement_advice')->max('pcra_no') + 1;
        $emp_id = Auth::user()->emp_id;
        $ums_ins = DB::table('employees')->where('emp_id', $emp_id)->pluck('project_id')->first();
        if ($ums_ins == 4) {
            // dd($ums_ins);
            $journalvouchers = DB::table('transactions as jv')
                ->join('transactions_detail as td', 'jv.transaction_id', '=', 'td.transaction_id')
                ->join('employees as emp', 'emp.emp_id', '=', 'jv.entry_user')
                ->where('emp.project_id', $ums_ins)
                ->where('jv.t_type', 'like', 'JV')
                ->select('jv.ums_transaction_id', DB::raw('SUM(td.dr) as sum_of_dr'))
                ->groupBy('jv.ums_transaction_id')
                ->orderByDesc('jv.ums_transaction_id')
                ->get();
        } else {
            $journalvouchers = DB::table('transactions as jv')
                ->join('transactions_detail as td', 'jv.transaction_id', '=', 'td.transaction_id')
                ->join('employees as emp', 'emp.emp_id', '=', 'jv.entry_user')
                ->where('jv.t_type', 'like', 'JV')
                ->select('jv.ums_transaction_id', DB::raw('SUM(td.dr) as sum_of_dr'))
                ->groupBy('jv.ums_transaction_id')
                ->orderByDesc('jv.ums_transaction_id')
                ->get();
        }
        // Retrieve journal vouchers with sums in a single query

        if ($ums_ins == 4) {

            $pcra = DB::table('petty_cash_reimbursement_advice')
                ->join('signing_form', 'signing_form.form_no', '=', 'petty_cash_reimbursement_advice.pcra_no')
                ->join('employees as emp', 'emp.emp_id', '=', 'petty_cash_reimbursement_advice.created_by')
                ->where('emp.project_id', $ums_ins )
                ->where([
                    ['is_active', '=', 1],
                    ['signing_form.form_type', '=', 'pcra'],
                    ['signing_form.step', '=', 3],
                    ['signing_form.status', '=', 'approved'],
                ])
                ->select('pcra_no')
                ->orderBy('pcra_no', 'asc')
                ->get();

        }
        else{
$pcra = DB::table('petty_cash_reimbursement_advice')
                ->join('signing_form', 'signing_form.form_no', '=', 'petty_cash_reimbursement_advice.pcra_no')
               
                ->where([
                    ['is_active', '=', 1],
                    ['signing_form.form_type', '=', 'pcra'],
                    ['signing_form.step', '=', 3],
                    ['signing_form.status', '=', 'approved'],
                ])
                ->select('pcra_no')
                ->orderBy('pcra_no', 'asc')
                ->get();
        }
        // Retrieve PCRA records in one query


        // RAPV placeholder (ensure it's populated as needed)
        $rapv = []; // Fetch RAPV data if required in a similar optimized query

        // Merge PCRA and RAPV data
        $list = collect($pcra)->map(function ($item) {
            return [
                'no' => $item->pcra_no,
                'type' => 'PCRA',
            ];
        })->concat(collect($rapv)->map(function ($item) {
            return [
                'no' => $item->rapv_no,
                'type' => 'RAPV',
            ];
        }))->toArray();

        // Return the view with the optimized data
        return view(
            'accounts.finance.petty_cash.journal_voucher',
            compact('list', 'journalvouchers')
        );
    }

    public function JournalVouchergetData(Request $request)
    {
        // dd(1);
        $department = DB::table('acc_department as ad')->join('acc_institute as ai', 'ai.faculty_code', '=', 'ad.faculty_code')
            ->select('ad.*', 'ai.institute_code', 'ai.institute_name')
            ->get();
        $all_items = DB::table('acc_items');
        $projects = DB::table('acc_institute')->select('*')->get();
        $companies = DB::table('acc_companies')->get();
        $institutes = DB::table('acc_institute')->select('*')->get();
        $petty_cash_accounts = DB::table('acc_sub_gl_accounts')->where('gl_acc', '=', '35014')->get();

        $pcra = $request->pcra;
        $company = isset($request->company) ? $request->company : null;
        $payment_mode = isset($request->payment_mode) ? $request->payment_mode : null;
        $petty_cash_acc = isset($request->petty_cash_acc) ? $request->petty_cash_acc : null;
        $emp_code = isset($request->emp_code) ? $request->emp_code : null;


        if (isset($company) && isset($payment_mode) && isset($petty_cash_acc)) {

            $reimbursement_advice = DB::table('petty_cash_reimbursement_advice')
                ->join('acc_companies', 'acc_companies.company_code', '=', 'petty_cash_reimbursement_advice.company_code')
                ->join('acc_institute', 'acc_institute.project_code', '=', 'petty_cash_reimbursement_advice.project_code')
                ->join('acc_faculties', 'acc_faculties.faculty_code', '=', 'acc_institute.faculty_code')
                ->join('acc_sub_gl_accounts', 'acc_sub_gl_accounts.sub_gl_acc_code', '=', 'petty_cash_reimbursement_advice.petty_cash_account_code')
                ->select('petty_cash_reimbursement_advice.*', 'acc_institute.project_name', 'acc_institute.institute_name', 'acc_sub_gl_accounts.sub_gl_acc as petty_cash_account_name', 'acc_faculties.faculty_code', 'acc_companies.company_name')
                ->where('pcra_no', '=', $request->pcra)->get();

            foreach ($reimbursement_advice as $key => $item) {
                // dd($item);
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
                $faculty_code = DB::table('acc_institute')->where('institute_code', $item->institute_code)->pluck('faculty_code')->first();
                if ($faculty_code != 'ADMIN') {
                    $dean_office = DB::table('acc_department')->where('department_name', '=', 'DEAN OFFICE')
                        ->where('faculty_code', '=', $faculty_code)
                        ->pluck('department_code')
                        ->first();
                } else {
                    $dean_office = $items[0]->department_code;
                }

                // dd(  $dean_office );
                $reimbursement_advice[$key]->dean_office_id = $dean_office;
                $reimbursement_advice[$key]->dean_office_name = DB::table('acc_department')->where('department_code', $dean_office)->pluck('department_name')->first();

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
                'petty_cash_acc' => $petty_cash_accounts,
                'is_first' => 0
            ]);

        } else {
            // dd($request->type);
            if ($request->type == 'PCRA') {
                $employees = DB::table('employees')->select('emp_id', 'emp_name')->where('emp_status', 'Active')->get();

                $reimbursement_advice = DB::table('petty_cash_reimbursement_advice')
                    ->join('acc_companies', 'acc_companies.company_code', '=', 'petty_cash_reimbursement_advice.company_code')
                    ->join('acc_institute', 'acc_institute.project_code', '=', 'petty_cash_reimbursement_advice.project_code')
                    ->join('acc_faculties', 'acc_faculties.faculty_code', '=', 'acc_institute.faculty_code')
                    ->join('acc_sub_gl_accounts', 'acc_sub_gl_accounts.sub_gl_acc_code', '=', 'petty_cash_reimbursement_advice.petty_cash_account_code')
                    ->select('petty_cash_reimbursement_advice.*', 'acc_institute.project_name', 'acc_institute.institute_name', 'acc_sub_gl_accounts.sub_gl_acc as petty_cash_account_name', 'acc_faculties.faculty_code', 'acc_companies.company_name')
                    ->where('pcra_no', '=', $request->pcra)
                    ->get();

                $pcra_list = DB::table('petty_cash_reimbursement_advice')
                    ->where('petty_cash_account_code', $reimbursement_advice[0]->petty_cash_account_code)
                    ->where('company_code', $reimbursement_advice[0]->company_code)
                    ->where('payment_mode', $reimbursement_advice[0]->payment_mode)->get();

                if ($reimbursement_advice[0]->pcra_no == $request->pcra) {
                    foreach ($pcra_list as $key => $pcra_item) {
                        if ($pcra_item->pcra_no == $request->pcra) {
                            unset($pcra_list[$key]); // Remove the element from the array
                            break; // Stop iterating after finding and unsetting the element
                        }
                    }
                }

                foreach ($reimbursement_advice as $key => $item) {
                    // dd($item);
                    $items = DB::table('acc_sub_gl_accounts as sub')
                        ->join('acc_items as i', 'i.sub_gl_acc_code', '=', 'sub.sub_gl_acc_code')
                        ->join('petty_cash_reimbursement_advice_items as pi', 'pi.item_code', '=', 'i.item_code')
                        ->join('petty_cash_reimbursement_advice as p', 'p.id', '=', 'pi.pcra_id')
                        ->where('pi.per_qty_budget', '!=', 0)

                        ->groupBy('sub.sub_gl_acc_code', 'pi.department_code', 'sub.sub_gl_acc')
                        ->select(
                            'sub.sub_gl_acc_code',
                            'pi.department_code',
                            'sub.sub_gl_acc',
                            DB::raw('SUM(pi.total_budget_amount) as debit_amount')
                            // Include other columns from "pi" table as needed
                        )
                        ->where('pi.pcra_id', '=', $item->id)
                        ->orderBy('sub.sub_gl_acc_code', 'asc')->get();
                    $faculty_code = DB::table('acc_institute')->where('institute_code', $item->institute_code)->pluck('faculty_code')->first();
                    if ($faculty_code != 'ADMIN') {
                        $dean_office = DB::table('acc_department')->where('department_name', '=', 'DEAN OFFICE')
                            ->where('faculty_code', '=', $faculty_code)
                            ->pluck('department_code')
                            ->first();
                    } else {
                        $dean_office = $items[0]->department_code;
                    }

                    // dd(  $dean_office );
                    $reimbursement_advice[$key]->dean_office_id = $dean_office;
                    $reimbursement_advice[$key]->dean_office_name = DB::table('acc_department')->where('department_code', $dean_office)->pluck('department_name')->first();

                    $reimbursement_advice[$key]->items = $items->toArray();
                }

                // $advice_items = DB::table('petty_cash_reimbursement_advice')
                //     ->where('pcra_no', '=', $request->pcra)
                //     ->get();

                foreach ($reimbursement_advice as $key => $item) {
                    $items = DB::table('petty_cash_reimbursement_advice_items')
                        ->join('acc_department', 'acc_department.department_code', '=', 'petty_cash_reimbursement_advice_items.department_code')
                        ->where('pcra_id', '=', $item->id)
                        ->select('petty_cash_reimbursement_advice_items.*', 'acc_department.department_name')
                        ->where('petty_cash_reimbursement_advice_items.per_qty_budget', '!=', 0)
                        ->orderBy('petty_cash_reimbursement_advice_items.pcra_id')
                        ->get();

                    $reimbursement_advice[$key]->advice_items = $items->toArray();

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
                }

            } else if ($request->type == 'RAPV') {
                // dd(1);
                $petty_cash_accounts = DB::table('acc_sub_gl_accounts')->get();

                $vendor = DB::table('acc_vendor_profile')->select('id', 'vendor_company_name')->where('Status', 'Active')->get();

                $adv_payment = DB::table('request_for_advance_payment')
                    ->join('acc_companies', 'acc_companies.company_code', '=', 'request_for_advance_payment.company_code')
                    ->join('acc_vendor_profile', 'acc_vendor_profile.id', '=', 'request_for_advance_payment.vendor_id')

                    ->join('acc_sub_gl_accounts', 'acc_sub_gl_accounts.sub_gl_acc_code', '=', 'request_for_advance_payment.sub_gl_acc_code')
                    ->select('request_for_advance_payment.*', 'acc_sub_gl_accounts.sub_gl_acc as petty_cash_account_name', 'acc_companies.company_name', 'acc_vendor_profile.*')
                    ->where('rapv_no', '=', $request->pcra)
                    ->get();
                //    dd($adv_payment );

                $rapv_list = DB::table('request_for_advance_payment')
                    ->where('sub_gl_acc_code', $adv_payment[0]->sub_gl_acc_code)
                    ->where('company_code', $adv_payment[0]->company_code)
                    ->get();

                if ($adv_payment[0]->rapv_no == $request->pcra) {
                    foreach ($rapv_list as $key => $rapv_item) {
                        if ($rapv_item->rapv_no == $request->pcra) {
                            unset($rapv_list[$key]); // Remove the element from the array
                            break; // Stop iterating after finding and unsetting the element
                        }
                    }
                }
                $items = [];
                $vendor_type = $adv_payment[0]->vendor_type_code;
                $filer_status = DB::table('acc_activetaxpayerlist_offbr_incometax')
                    ->where('ntn', $adv_payment[0]->ntn_number)
                    ->first();

                $cnic = str_replace("-", "", $adv_payment[0]->owner_cnic_number);
                if (!isset($filer_status)) {
                    $filer_status = DB::table('acc_activetaxpayerlist_offbr_incometax')
                        ->where('ntn', $cnic)
                        ->first();

                    if (!isset($filer_status)) {
                        $filer_status = 'non_filer';

                    } else {
                        $filer_status = 'filer';

                    }
                } else {
                    $filer_status = 'filer';
                }

                $status = $filer_status == 'filer' ? 'TF' : 'TNF';
                $income_code = $adv_payment[0]->income_code;
                foreach ($adv_payment as $key => $item) {
                    // dd($item);
                    $items_all = DB::table('acc_sub_gl_accounts as sub')
                        ->join('acc_items as i', 'i.sub_gl_acc_code', '=', 'sub.sub_gl_acc_code')
                        ->join('request_for_advance_paymt_item as pi', 'pi.item_code', '=', 'i.item_code')
                        ->join('request_for_advance_payment as p', 'p.id', '=', 'pi.rapv_id')
                        ->where('pi.rapv_id', '=', $item->id)
                        ->select('pi.project_id', 'pi.department_id', 'pi.institute_id', 'sub.sub_gl_acc_code')
                        ->groupBy('pi.project_id', 'pi.department_id', 'pi.institute_id', 'sub.sub_gl_acc_code')
                        ->orderBy('pi.project_id', 'asc')  // Optional: Order by the grouped columns
                        ->get();

                    foreach ($items_all as $val) {
                        // if (isset($income_code)) {

                        //     $tax_rate = DB::table('acc_withholding_tr_detail')
                        //         ->where('head_of_tax_section', $income_code)
                        //         ->where('tax_payer_status_code', $status)
                        //         ->where('vendor_type_code', $vendor_type)
                        //         ->where('tax_year', $year)
                        //         ->select('tax_rate', 'old_wtr_id')
                        //         ->first();
                        //     // dd($tax_rate);

                        //     $item->tax_id = $tax_rate->old_wtr_id;
                        //     $item->tax_rate = $tax_rate->tax_rate;
                        //     $item->tax_debit_amount = ($item->debit_amount * ($tax_rate->tax_rate / 100));
                        //     $item->tax_credit_amount = 0;

                        // } else {
                        //     $expense = DB::table('acc_withholding_tr_detail')
                        //         ->where('sub_gl_acc_code', $item->sub_gl_acc_code)
                        //         ->first();
                        //         if($vendor_type == 'VT03')
                        //         {
                        //             $vendor_type = 'VT02';
                        //         }
                        //     // dd($expense);
                        //     if (isset($expense)) {
                        //         $tax_rate = DB::table('acc_withholding_tr_detail')
                        //             ->where('head_of_tax_section', $expense->head_of_tax_section)
                        //             ->where('tax_payer_status_code', $status)
                        //             ->where('vendor_type_code', $vendor_type)
                        //             // ->where('tax_year', $year)
                        //             ->select('tax_rate', 'old_wtr_id')
                        //             ->get();
                        //         // dd($vendor_type);
                        //     } else {
                        //         $tax_rate = 0;
                        //     }
                        //     //   dd($tax_rate);
                        //     $item->tax_rate = $tax_rate[0]->tax_rate ?? $tax_rate;
                        //     $item->tax_id = $tax_rate[0]->old_wtr_id ?? null;

                        $items[] = [
                            'pcra' => $item->rapv_no,
                            'project_code' => $val->project_id,
                            'department_code' => $val->department_id,
                            'institute_code' => $val->institute_id,
                            'sub_gl_acc_code' => $item->sub_gl_acc_code,
                            'sub_gl_acc' => DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $item->sub_gl_acc_code)->pluck('sub_gl_acc')->first()
                        ];
                    }

                    $adv_payment[$key]->items = $items;
                }



                $reimbursement_advice = $adv_payment;
                $employees = $vendor;
                $pcra_list = $rapv_list;
            }
            // dd($department);
            return response()->json([
                'status' => true,
                'data' => $reimbursement_advice,
                'user' => $employees,
                'companies' => $companies,
                'department' => $department,
                'all_items' => $all_items,
                'projects' => $projects,
                'institutes' => $institutes,
                'petty_cash_acc' => $petty_cash_accounts,
                'is_first' => 1,
                'list' => $pcra_list
            ]);
        }
    }

    public function JournalVoucherStore(Request $request)
    {
        // dd( date('Y-m-d', strtotime($request->value_date)));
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

            // $ums_transaction_id =
            $ums_transaction_id = $value + 1;
            // $ums_transaction_id = $request->jv_no;

            foreach ($request->items as $index => $item) {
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
                }

                // Add the transaction data to the $transaction array using project_id as the key
                $transaction[$projectKey] = [
                    'transaction_id' => $transaction_id,
                    'company_code' => $request->assign_company,
                    'ums_transaction_id' => $ums_transaction_id,
                    't_type' => 'JV',
                    'transaction_date' => date('Y-m-d', strtotime($request->value_date)),
                    'project_id' => $project_id,
                    'voucher_type' => 'JV',
                    'voucher_type_sno' => $voucher_type_serial,
                    'transaction_narration' => $item['description'],
                    'entry_user' => auth()->id(),
                    'entry_date' => date('Y-m-d', strtotime($request->posting_date)),
                    'entry_time' => now()->format('H:i'),
                    'ledger_type' => 'Normal',
                    'payment_mode' => $request->assign_payment_mode,
                    'beneficiary_id' => $request->assign_code
                ];

                $result = DB::table('transactions')
                    ->select(DB::raw('COALESCE(MAX(voucher_type_sno), 0) + 1 as v_voucher_type_sno'))
                    ->where('voucher_type', $transaction[$projectKey]['voucher_type'])
                    ->where('project_id', $transaction[$projectKey]['project_id'])
                    ->first();

                $transaction[$projectKey]['voucher_type_sno'] = $result->v_voucher_type_sno;
            }

            $transaction = array_values($transaction);

            foreach ($transaction as $key => $value) {

                DB::table('transactions')->insert($value);
            }
            $acc_transaction = [
                'transaction_id' => $ums_transaction_id,
                'voucher_type' => 'JV',
                'entry_user' => auth()->id(),
                'entry_date' => date('Y-m-d'),
                'entry_time' => now()->format('H:i'),
                'ledger_type' => 'Normal',
                'beneficiary_id' => $request->assign_code,
                'created_by' => auth()->id(),
                'company_code' => $request->assign_company,
                'transaction_date' => date('Y-m-d', strtotime($request->value_date)),
            ];

            DB::table('acc_transactions')->insert($acc_transaction);
            $acc_transaction_detail = [];
            foreach ($request->items as $index => $item) {

                $acc_transaction_detail[$index]['transaction_id'] = $ums_transaction_id;
                $acc_transaction_detail[$index]['pcra_no'] = $item['pcra'] ?? null;
                $acc_transaction_detail[$index]['project_code'] = $item['project_code'] ?? null;
                $acc_transaction_detail[$index]['department_code'] = $item['department_id'] ?? null;
                $acc_transaction_detail[$index]['sub_gl_acc_code'] = $item['sub_gl_acc_code'] ?? null;
                $acc_transaction_detail[$index]['institute_code'] = $item['institute_code'] ?? null;
                $acc_transaction_detail[$index]['debit_amount'] = $item['debit_amount'] ?? null;
                $acc_transaction_detail[$index]['credit_amount'] = $item['credit_amount'] ?? null;
                $acc_transaction_detail[$index]['wht'] = $item['wht_rate'] ?? null;
                $acc_transaction_detail[$index]['wht_debit_amount'] = round($item['wht_amount_dr']) ?? null;
                $acc_transaction_detail[$index]['wht_credit_amount'] = round($item['wht_amount_cr']) ?? null;
                $acc_transaction_detail[$index]['remarks'] = $item['description'] ?? null;

                DB::table('petty_cash_reimbursement_advice')->where('pcra_no', $item['pcra'])->update(
                    [
                        'is_active' => 0,
                    ]
                );
            }
            foreach ($request->items as $k => $v) {
                $project_id = DB::table('acc_operating_units')->where('project_code', '=', $v['project_code'])->pluck('old_project_id')->first();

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

                $transaction_details[$k] = [
                    'transaction_id' => reset($transactionIds),
                    'DR' => $v['debit_amount'] ? intval($v['debit_amount']) : null,
                    'CR' => $v['credit_amount'] ? intval($v['credit_amount']) : null,
                    'DETAIL_NARRATION' => $v['description'],
                    'DEPARTMENT_ID' => intval($department_id),
                    'FACULTY_ID' => intval($faculty_id),
                    'DETAIL_ACCOUNT_ID' => intval($account_id),
                    'EMP_ID' => intval($request->assign_code),
                    'PAY_TO' => $request->assign_payment_mode,
                    'TRANSACTION_TYPE' => 'unclear'
                ];
            }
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
                'message' => 'Successfully Journal Voucher Created'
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
    public function approvalofJV(Request $request)
    {
        $emp_id = Auth::user()->emp_id;

        $results = DB::select("
        SELECT DISTINCT
            at.transaction_id,
            at.company_code,
            at.voucher_type,
            at.transaction_date,
            at.form_type,
            at.return_type,
            emp.emp_name AS current_step_emp_name,
            sf.status AS current_step_status,
            sf.form_no,
            sf.step,
            sf.status,
            CASE
                WHEN sf.step > 1 THEN
                    COALESCE((
                        SELECT emp2.emp_name
                        FROM signing_form sf2
                        JOIN signing s2 ON sf2.form_type = s2.form_type AND sf2.step = s2.step
                        JOIN signing_assign sa2 ON s2.id = sa2.signing_id
                        JOIN employees emp2 ON sa2.emp_id = emp2.emp_id
                        WHERE sf2.form_no = sf.form_no
                          AND sf2.step = sf.step - 1
                          AND sf2.form_type = sf.form_type
                        FETCH FIRST 1 ROW ONLY
                    ), 'N/A')
                ELSE 'N/A'
            END AS previous_step_emp_name,
            CASE
                WHEN sf.step > 1 THEN
                    COALESCE((
                        SELECT sf2.status
                        FROM signing_form sf2
                        WHERE sf2.form_no = sf.form_no
                          AND sf2.step = sf.step - 1
                          AND sf2.form_type = sf.form_type
                        FETCH FIRST 1 ROW ONLY
                    ), 'N/A')
                ELSE 'N/A'
            END AS previous_step_status
        FROM acc_transactions at
        JOIN signing_form sf ON at.transaction_id = sf.form_no AND sf.form_type IN ('jv', 'br')
        JOIN signing s ON sf.form_type = s.form_type AND sf.step = s.step
        JOIN signing_assign sa ON s.id = sa.signing_id
        JOIN employees emp ON sa.emp_id = emp.emp_id
        WHERE sa.emp_id = $emp_id
          AND sf.status = 'pending'
          AND at.voucher_type IN ('JV', 'BR')
          AND EXISTS (
              SELECT 1
              FROM signing_form sf2
              WHERE sf2.form_no = sf.form_no
                AND sf2.step >= sf.step
                AND sf2.status = 'pending'
          )
        ORDER BY sf.form_no, sf.step
    ");


        foreach ($results as $key => $value) {
            // Example transaction ID, you can modify as needed
            $value->student_id = DB::table('acc_transactions_detail')->where('transaction_id', $value->transaction_id)->where('student_id', '!=', null)->pluck('student_id')->first();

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
                ->join('acc_transactions_detail as atd', 'at.transaction_id', '=', 'atd.transaction_id')
                ->leftJoin('acc_transactions as linked_voucher', function ($join) {
                    $join->on('atd.transaction_id', '=', 'linked_voucher.transaction_id')
                        ->where('at.voucher_type', 'BP')
                        ->whereIn('linked_voucher.voucher_type', ['JV', 'INV']);
                })
                ->leftJoin('acc_vendor_profile as vp', 'at.beneficiary_id', '=', 'vp.id')
                ->leftJoin('employees as e', 'at.beneficiary_id', '=', 'e.emp_id')
                ->where('at.voucher_type', 'JV')
                ->where('at.transaction_id', $value->transaction_id)
                ->where(function ($query) {
                    $query->whereNotNull('atd.fa_no')
                        ->orWhereNotNull('atd.pcra_no')
                        ->orWhereNotNull('atd.rapv_no');
                })
                ->orderBy('at.transaction_id')
                ->first();
            // dd($detail);
            $value->beneficiary = isset($detail->beneficiary_name) ? $detail->beneficiary_name : null;
            // if(isset($detail->pcra_no))
            // {
            //     dd(1);

            // }
            $value->type = null;
            if (isset($detail->fa_no)) {
                $value->type = 'FINANCIAL_ADVICE';
            }

            if (isset($detail->pcra_no)) {

                $value->type = 'PETTY CASH REIMBURSEMENT ADVICE';
            }
            if (isset($detail->rapv_no)) {
                $value->type = 'REQUEST TO ADVANCE PAYMENT';
            }
            if ($value->form_type == 'student_refund') {
                $value->type = 'STUDENT REFUND';

            }
        }
        //   dd(DB::table('acc_'))
        return view('accounts.finance.petty_cash.approval_jv', compact('results'));



    }
    public function changeMultipleStatus(Request $request)
    {
        $item = $request->item;
        $action = $request->action;

        if ($action == 'approved') {
            foreach ($item as $val) {
                $value = $val['value'];
                $check = DB::table('acc_transactions')->where('transaction_id', $value)->pluck('voucher_type')->first();
                if ($check == 'BR') {
                    $form_type = 'br';
                    $max_step = DB::table('signing')->where('form_type', 'br')->max('step');

                } else {
                    $max_step = DB::table('signing')->where('form_type', 'jv')->max('step');

                    $form_type = 'jv';
                }
                DB::table('signing_form')
                    ->where('form_type', $form_type)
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
                        ->where('form_type', $form_type)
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
                if ($check == 'BR') {
                    $form_type = 'br';
                    $max_step = DB::table('signing')->where('form_type', 'br')->max('step');

                } else {
                    $max_step = DB::table('signing')->where('form_type', 'jv')->max('step');

                    $form_type = 'jv';
                }
                $value = explode('-', $val['value']);
                DB::table('signing_form')
                    ->where('form_type', $form_type)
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

    public function JournalVoucherPdf($id)
    {
        $transacton = DB::table('acc_transactions')
            ->join('acc_companies', 'acc_companies.company_code', '=', 'acc_transactions.company_code')
            ->where('acc_transactions.transaction_id', $id)
            ->first();
        $datetime = \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $transacton->entry_date)->format('j-M-Y');

        $transacton->cms_ids = DB::table('transactions')->where('ums_transaction_id', $transacton->transaction_id)->get()->toArray();
        // Format the Carbon instance to extract the date part
        // dd( $transacton->cms_ids );
        $transacton->trans_cms_date = DB::table('transactions')->where('ums_transaction_id', $transacton->transaction_id)->pluck('transaction_date')->first();
        $transactionIds = [];
        $transacton->student_id = DB::table('acc_transactions_detail')
            ->where('acc_transactions_detail.transaction_id', $id)
            ->pluck('student_id')
            ->first();
        // Loop through the data array to extract transaction IDs
        foreach ($transacton->cms_ids as $item) {
            if (isset($item->transaction_id)) {
                $transactionIds[] = $item->transaction_id;
            }
        }
        $transacton->cms_ids = $transactionIds;
        $date = $datetime;
        $transacton->time = $date;
        $transacton_detail = DB::table('acc_transactions_detail')
            ->leftJoin('acc_transactions', 'acc_transactions.transaction_id', 'acc_transactions_detail.transaction_id')
            ->leftJoin('acc_sub_gl_accounts', 'acc_sub_gl_accounts.sub_gl_acc_code', '=', 'acc_transactions_detail.sub_gl_acc_code')
            ->leftJoin('acc_vendor_profile', 'acc_vendor_profile.id', '=', 'acc_transactions_detail.sub_gl_acc_code')
            // ->leftJoin('acc_withholding_tr_detail', 'acc_withholding_tr_detail.old_wtr_id', '=', 'transactions_detail.withholding_tax_id')

            ->leftJoin('acc_department', 'acc_department.department_code', '=', 'acc_transactions_detail.department_code')
            ->where('acc_transactions_detail.transaction_id', $id)
            // ->distinct()
            ->get();
        // dd( $transacton_detail);
        // foreach ($transacton_detail as $key => $value) {
        //     # code...
        //     $value->tax_rate = DB::table('acc_withholding_tr_detail')->where('old_wtr_id', $value->withholding_tax_id)->pluck('tax_rate')->first() ?? null;
        // }
        // dd($transacton_detail);

        $transacton->emp_name = DB::table('employees')->where('emp_id', $transacton->entry_user)->pluck('emp_name')->first();
        $transacton->emp_ids = Auth::user()->emp_id;
        $transacton->created_id = $transacton->entry_user;

        $uniqueSigningSteps = DB::table('signing')
            ->select('step', DB::raw('MAX(id) as id'), DB::raw('MAX(form_type) as form_type'), DB::raw('MAX(sign_name) as sign_name')) // Adjust columns as necessary
            ->where('form_type', '=', 'jv')
            ->groupBy('step')
            ->orderBy('step', 'asc')
            ->get();
        // dd($transacton);
        foreach ($uniqueSigningSteps as $step) {
            $status = DB::table('signing_form')
                ->where('form_type', 'jv')
                ->where('form_no', $transacton->transaction_id)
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
                    ->where('form_type', 'jv')
                    ->where('form_no', $transacton->transaction_id)
                    ->where('step', $step->step)
                    ->first();
                // $step->image = $status->image_url ? $status->image_url : null;
                $step->emp_name = $status->emp_name ? $status->emp_name : null;
                $step->status = $status->status ? $status->status : null;
                // $step->remarks = isset($status->remarks) ? $status->remarks : null;

                $datetime = \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $status->updated_at)->format('j-M-Y');

                // Format the Carbon instance to extract the date part


                $step->time = isset($status->updated_at) ? $datetime : null;


            }
        }
        $transacton->created_name = DB::table('employees')->where('emp_id', $transacton->created_by)->pluck('emp_name')->first();


        $data = [
            'jv' => $transacton_detail,
            'id' => $id,
            'trans' => $transacton,
            'signing' => $uniqueSigningSteps,

        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.templates.journal_voucher_pdf', $data)->setPaper('a4', 'potrait');

        return $pdf->stream('journal-voucher.pdf');
    }


    public function SubGlForVoucher()
    {
        $voucher = DB::table('acc_voucher')->get();
        $voucher_type = DB::table('acc_voucher_type')->get();
        $vouchers = DB::table('acc_voucher')
            ->join('acc_sub_gl_accounts', 'acc_sub_gl_accounts.sub_gl_acc_code', '=', 'acc_voucher.sub_gl_acc_code')
            ->select('acc_voucher.*', 'acc_sub_gl_accounts.sub_gl_acc')->get();

        $data = DB::table('acc_range_assign_bank_for_payment')
            ->join('acc_sub_gl_accounts', 'acc_sub_gl_accounts.sub_gl_acc_code', '=', 'acc_range_assign_bank_for_payment.sub_gl_acc_code')
            ->select('acc_range_assign_bank_for_payment.*', 'acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')->get();

        $sub_gl_acc = DB::table('acc_sub_gl_accounts as sub_gl')
            ->join('acc_gl_accounts as gl', 'gl.gl_acc_code', '=', 'sub_gl.gl_acc')
            ->join('acc_group_accounts as grp', 'grp.group_acc_code', '=', 'gl.group_acc_is_bs')
            ->where('gl.group_acc_is_bs', '302001')
            ->select('sub_gl.sub_gl_acc_code', 'sub_gl.sub_gl_acc', 'grp.group_acc', 'gl.gl_acc')->get();

        return view(
            'accounts.finance.petty_cash.sub_gl_of_banks_to_voucher',
            compact(
                'voucher',
                'voucher_type',
                'vouchers',
                'sub_gl_acc',
                'data'
            )
        );
    }

    public function SubGlForVoucherUpdate(Request $request)
    {
        try {
            DB::beginTransaction();

            $max = $request->assign_max;
            $min = $request->assign_min;
            $assign_bank = $request->assign_bank;
            $status = 'Inactive';
            $value1 = (int) $request->assign_min;
            $value = (int) $request->assign_max;

            // Check if the new range falls within an existing range
            $existingRanges = DB::select("
            SELECT *
            FROM acc_range_assign_bank_for_payment
            WHERE ($value1 BETWEEN min_range AND max_range OR $value BETWEEN min_range AND max_range)
                AND status = 'Active'");

            if (count($existingRanges) > 0) {
                // Range conflict, set validation error
                $errors = [];

                if ($value >= $existingRanges[0]->min_range && $value <= $existingRanges[0]->max_range) {
                    $errors['assign_max'] = 'Range conflicts with existing range on max.';
                }

                if ($value1 >= $existingRanges[0]->min_range && $value1 <= $existingRanges[0]->max_range) {
                    $errors['assign_min'] = 'Range conflicts with existing range on min.';
                }

                return redirect()->route('SubGlForVoucher')
                    ->withErrors($errors)
                    ->withInput();
            }

            if (isset($request->status) && $request->status == 'on') {
                $status = 'Active';
            }

            $data = DB::table('acc_range_assign_bank_for_payment')
                ->where('max_range', $max)
                ->where('min_range', $min)->get();

            DB::table('acc_range_assign_bank_for_payment')
                ->insert([
                        'max_range' => $max,
                        'min_range' => $min,
                        'sub_gl_acc_code' => $assign_bank,
                        'status' => $status,
                    ]);

            DB::commit();
            return redirect()->route('SubGlForVoucher')->with('status', 'Assigned the sub gl for bank to payment successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('SubGlForVoucher')->with('error', $e->getMessage());
        }
    }

    public function SubGlForGetVoucher(Request $request)
    {
        $code = $request->code;
        $table = DB::table('acc_voucher')->where('vt_code', $code)
            ->pluck('slug')->first();
        $prefix_col = '';

        if ($request->code == 'JV') {
            $data = DB::table('transactions')
                ->select('ums_transaction_id')
                ->where('ums_transaction_id', '!=', null)
                ->groupBy('ums_transaction_id')
                ->get();
            $prefix_col = 'ums_transaction_id';
        } else {
            $prefix_col = strtolower($code) . '_no';

            $data = DB::table($table)->select(strtolower($code) . '_no')->get();
        }

        return response()->json(['status' => true, 'data' => $data, 'prefix' => $prefix_col]);
    }

    public function SubGlForUpdateBank(Request $request)
    {
        $sub_gl = $request->sub_gl_acc_code;
        $existingRanges = DB::select("
        SELECT *
        FROM acc_range_assign_bank_for_payment
        WHERE ($request->max BETWEEN min_range AND max_range OR $request->min BETWEEN min_range AND max_range)
            AND status = 'Active'");

        if (isset($sub_gl) && count($existingRanges) <= 0 && $request->status == 'Active') {
            DB::table('acc_range_assign_bank_for_payment')
                ->where('id', $request->id)
                ->where('max_range', $request->max)
                ->where('min_range', $request->min)
                ->update([
                        'sub_gl_acc_code' => $sub_gl,
                        'status' => $request->status
                    ]);
            return response()->json(['status' => true]);
        } elseif ($request->status == 'Inactive') {

            DB::table('acc_range_assign_bank_for_payment')
                ->where('id', $request->id)
                ->where('max_range', $request->max)
                ->where('min_range', $request->min)
                ->update([
                        'sub_gl_acc_code' => $sub_gl,
                        'status' => $request->status
                    ]);
            return response()->json(['status' => true]);
        } elseif ($request->status == 'Active') {

            DB::table('acc_range_assign_bank_for_payment')
                ->where('id', $request->id)
                ->where('max_range', $request->max)
                ->where('min_range', $request->min)
                ->update([
                        'sub_gl_acc_code' => $sub_gl,
                        // 'status' => $request->status
                    ]);
            return response()->json(['status' => true]);
        } else {

            return response()->json(['status' => false]);
        }
    }
    public function getDocs(Request $request)
    {

        $pcra = DB::table('acc_transactions_detail')->where('transaction_id', $request->jv)->where('pcra_no', '!=', null)->select('pcra_no')->groupBy('pcra_no')->get();
        $rapv = DB::table('acc_transactions_detail')->where('transaction_id', $request->jv)->where('rapv_no', '!=', null)->select('rapv_no')->groupBy('rapv_no')->get();
        $Additional_docs = [];
        if (!$rapv->isEmpty()) {
            // dd(1);

            $po = [];
            $loi = [];
            $cs = [];
            $vend_doc = [];

            $transaction_docs = DB::table('acc_transactions')->where('transaction_id', $request->jv)->pluck('additional_docs')->first();
            if (isset($transaction_docs)) {
                foreach (json_decode($transaction_docs, true) as $key => $value) {
                    # code...
                    $Additional_docs[] = $value;
                }
            }
            //   dd($rapv);
            foreach ($rapv as $key => $value) {

                $po_no = DB::table('request_For_advance_payment')
                    ->join('request_for_advance_paymt_item', 'request_for_advance_paymt_item.rapv_id', '=', 'request_For_advance_payment.id')
                    ->where('rapv_no', $value->rapv_no)
                    ->pluck('po_no')
                    ->first();

                $po[] = $po_no;
                $css = DB::table('purchase_order_items')->where('po_id', $po_no)->select('cs_no', 'loi_no')->get();

                foreach ($css as $key1 => $value1) {
                    $cs[] = $value1->cs_no;
                    $loi[] = $value1->loi_no;
                }

            }
            $cs = array_values(array_unique($cs));
            $loi = array_values(array_unique($loi));
            $po = array_values(array_unique($po));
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

            $vend_doc = array_values(array_unique($vend_doc));

            return response()->json([
                'status' => true,
                'loi' => $loi,
                'cs' => $cs,
                'po' => $po,
                'vend_doc' => $vend_doc,
                'type' => 'rapv',
                'add' => $Additional_docs



            ]);
        } else {
            $transaction_docs = DB::table('acc_transactions')->where('transaction_id', $request->jv)->pluck('additional_docs')->first();
            if (isset($transaction_docs)) {
                foreach (json_decode($transaction_docs, true) as $key => $value) {
                    # code...
                    $Additional_docs[] = $value;
                }
            }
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
            $bills = array_values(array_unique($bills));

            // dd($Additional_docs);
            return response()->json([
                'status' => true,
                'data' => $bills,
                'pcra' => $pcra,
                'type' => 'jv',
                'add' => $Additional_docs


            ]);
        }
    }
    // public function convert_department()
    // {
    //     $new_department = DB::table('acc_department')
    //         ->join('acc_faculties', 'acc_faculties.faculty_code', '=', 'acc_department.faculty_code')
    //         ->where('old_departments_id1', '=', null)
    //         ->select('acc_department.department_name', 'acc_faculties.old_faculty_id1', 'acc_department.department_code')
    //         ->get();
    //     foreach ($new_department as $item) {
    //         $max_id = DB::table('departments')->max('department_id');
    //         // dd($item);\
    //         $new_department_id = $max_id + 1;

    //         DB::table('departments')->insert([
    //             'department_id' => $new_department_id,
    //             'department_name' => $item->department_name,
    //             'department_short_name' => $item->department_name,
    //             'faculty_id' => $item->old_faculty_id1,
    //             'enable_flag' => 'Y',
    //         ]);

    //         DB::table('acc_department')
    //             ->where('department_code', $item->department_code)
    //             ->update(['old_departments_id1' => $new_department_id]);
    //     }

    //     return 'success';
    // }

    public function getDocsAdv(Request $request)
    {
        $rapv = DB::table('request_for_advance_payment')
            ->join('request_for_advance_paymt_item', 'request_for_advance_paymt_item.rapv_id', '=', 'request_for_advance_payment.id')
            ->where('rapv_no', $request->rapv)->select('po_no')->groupBy('po_no')->get();
        // dd($rapv);
        $po = [];
        $loi = [];
        $cs = [];
        $vend_doc = [];

        foreach ($rapv as $key => $value) {
            $po[] = $value->po_no;
            $css = DB::table('purchase_order_items')->where('po_id', $value->po_no)->select('cs_no', 'loi_no')->get();
            foreach ($css as $key1 => $value1) {
                $cs[] = $value1->cs_no;
                $loi[] = $value1->loi_no;
            }

        }
        $cs = array_values(array_unique($cs));
        $loi = array_values(array_unique($loi));
        $po = array_values(array_unique($po));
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

        $vend_doc = array_values(array_unique($vend_doc));

        return response()->json([
            'status' => true,
            'loi' => $loi,
            'cs' => $cs,
            'po' => $po,
            'vend_doc' => $vend_doc,

        ]);
    }
}

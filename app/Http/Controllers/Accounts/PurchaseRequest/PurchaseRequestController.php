<?php

namespace App\Http\Controllers\Accounts\PurchaseRequest;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use PDFMerger;


class PurchaseRequestController extends Controller
{
    //REQUEST FOR QUOTATION START



    // public function rfq(Request $request)
    // {
    //     $r_comp_code = '';
    //     // Get the latest active budget year
    //     $latestBudgetYear = DB::table('acc_financial_year')->where('status', 'Active')
    //         ->orderByDesc('id', 'desc')
    //         ->first();

    //     // Get the list of active LOIs
    //     $loi_list = DB::table('request_for_purchase')
    //         ->where('status', 'Active')
    //         ->get();

    //     // Get data for each request for purchase with a non-null RFP number
    //     $requestData = [];
    //     $xyz = DB::table('request_for_purchase')
    //         ->whereNotNull('rfp_no')
    //         ->get();

    //     foreach ($xyz as $item) {
    //         $refId = $item->id;

    //         $instituteData = DB::table('request_for_purchase_loi')
    //             ->join('acc_institute as i', 'request_for_purchase_loi.INSTITUTE_ID', '=', 'i.institute_code')
    //             ->select('i.institute_name as institute_name', 'request_for_purchase_loi.loi_no as loi_no')
    //             ->where('request_for_purchase_loi.ref_id', $refId)
    //             ->first();

    //         $requestData[] = DB::table('request_for_purchase_loi')
    //             ->join('acc_operating_units as p', 'request_for_purchase_loi.PROJECT_ID', '=', 'p.project_code')
    //             ->join('acc_institute as i', 'request_for_purchase_loi.INSTITUTE_ID', '=', 'i.institute_code')
    //             ->join('acc_faculties as f', 'request_for_purchase_loi.FACULTY_ID', '=', 'f.faculty_code')
    //             ->join('acc_department as d', 'request_for_purchase_loi.DEPARTMENT_ID', '=', 'd.department_code')
    //             ->join('acc_measurement_of_unit as m', 'request_for_purchase_loi.measurement_of_unit_code', '=', 'm.measurement_of_unit_code')
    //             ->join('acc_approval_status as a', 'request_for_purchase_loi.admin_approval_status_code', '=', 'a.approval_status_code')
    //             ->select('request_for_purchase_loi.*', 'i.institute_name as institute_name', 'p.project_name as project_name', 'f.faculty_name as faculty_name', 'd.department_name as department_name', 'm.measurement_of_unit as measurement_name', 'a.approval_status as approval_status_name')
    //             ->where('ref_id', $refId)
    //             ->get();
    //     }

    //     $letterOfIndent = new \stdClass;

    //     return view('accounts.finance.purchase_management_system.request_for_quotation', compact('r_comp_code', 'loi_list', 'latestBudgetYear', 'letterOfIndent'));
    // }

    public function rfq(Request $request)
    {
        $r_comp_code = '';
        // Get the latest active budget year
        $latestBudgetYear = DB::table('acc_financial_year')->where('status', 'Active')
            ->orderByDesc('id', 'desc')
            ->first();

        // Get the list of active LOIs
        $loi_list = DB::table('request_for_purchase')
            ->where('status', 'Active')
            ->get();

            $rfp = DB::table('request_for_purchase as rfp')
            ->select('rfp.rfp_no')
            ->join('request_for_purchase_loi as rfp_dtl', 'rfp_dtl.ref_id', '=', 'rfp.id')
            ->leftJoin('request_for_quotation_item as rfq_dtl', function($join) {
                $join->on('rfq_dtl.rfp_no', '=', 'rfp.rfp_no')
                     ->on('rfq_dtl.item_code', '=', 'rfp_dtl.item_code');
            })
            ->where('rfp_dtl.admin_approval_status_code', 'APPD')
            // ->where('rfp.status', 'Active')
            ->whereNull('rfq_dtl.item_code') // RFQ mein item exist nahi karta
            ->distinct()
            ->pluck('rfp.rfp_no'); // sirf distinct RFP numbers
        


        // Get data for each request for purchase with a non-null RFP number
        $requestData = [];
        $xyz = DB::table('request_for_purchase')
            ->whereNotNull('rfp_no')
            ->get();

        foreach ($xyz as $item) {
            $refId = $item->id;

            $instituteData = DB::table('request_for_purchase_loi')
                ->join('acc_institute as i', 'request_for_purchase_loi.INSTITUTE_ID', '=', 'i.institute_code')
                ->select('i.institute_name as institute_name', 'request_for_purchase_loi.loi_no as loi_no')
                ->where('request_for_purchase_loi.ref_id', $refId)
                ->first();

            $requestData[] = DB::table('request_for_purchase_loi')
                ->join('acc_operating_units as p', 'request_for_purchase_loi.PROJECT_ID', '=', 'p.project_code')
                ->join('acc_institute as i', 'request_for_purchase_loi.INSTITUTE_ID', '=', 'i.institute_code')
                ->join('acc_faculties as f', 'request_for_purchase_loi.FACULTY_ID', '=', 'f.faculty_code')
                ->join('acc_department as d', 'request_for_purchase_loi.DEPARTMENT_ID', '=', 'd.department_code')
                ->join('acc_measurement_of_unit as m', 'request_for_purchase_loi.measurement_of_unit_code', '=', 'm.measurement_of_unit_code')
                ->join('acc_approval_status as a', 'request_for_purchase_loi.admin_approval_status_code', '=', 'a.approval_status_code')
                ->select('request_for_purchase_loi.*', 'i.institute_name as institute_name', 'p.project_name as project_name', 'f.faculty_name as faculty_name', 'd.department_name as department_name', 'm.measurement_of_unit as measurement_name', 'a.approval_status as approval_status_name')
                ->where('ref_id', $refId)
                ->get();
        }

        $letterOfIndent = new \stdClass;

        return view('accounts.finance.purchase_management_system.request_for_quotation', compact('rfp', 'r_comp_code', 'loi_list', 'latestBudgetYear', 'letterOfIndent'));
    }

    public function rfqList(Request $request)
    {
        $lists = DB::table('request_for_quotation as rfq')
            ->join('acc_companies as ac', 'ac.company_code', '=', 'rfq.company_code')
            ->join('acc_gl_accounts as gl', 'gl.gl_acc_code', '=', 'rfq.gl_acc_code')
            ->select('rfq.*', 'ac.company_name', 'gl.gl_acc')
            ->orderBy(DB::raw('TO_NUMBER(rfq_no, \'99999999\')'), 'asc')
            ->get();
        return view('accounts.finance.purchase_management_system.request_for_quotation_list', compact('lists'));
    }

    public function RequestQuotationpdf($id)
    {
        $rfq = DB::table('request_for_quotation as rfq')
            ->leftJoin('acc_companies as ac', 'ac.company_code', '=', 'rfq.company_code')
            ->leftJoin('acc_gl_accounts as gl', 'gl.gl_acc_code', '=', 'rfq.gl_acc_code')
            ->select('rfq.*', 'ac.company_name', 'gl.gl_acc')
            ->where('rfq.rfq_no', $id)
            ->get();

        foreach ($rfq as $key => $item) {
            $items = DB::table('request_for_quotation_item as rfqi')
                ->leftJoin('acc_department as ad', 'ad.department_code', '=', 'rfqi.department_id')
                ->leftJoin('acc_items as ai', 'ai.item_code', '=', 'rfqi.item_code')
                ->select('rfqi.*', 'ad.department_name', 'ai.item')
                ->where('rfqi.rfq_id', $item->id)
                ->get();

            // Convert the $items collection to an array and assign it to a new property
            $rfq[$key]->items = $items->toArray();
        }

        $rfq[0]->emp_name = Auth::user()->emp_name;
        $rfq[0]->emp_id = Auth::user()->emp_id;

        $data = [
            'rfq' => $rfq[0]
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.purchase_management_system.request_for_quotation_pdf', $data)->setPaper('a4', 'potrait');

        return $pdf->stream('request_for_quotation.pdf');
    }


    public function RequestQuotationVendorpdf($id)
    {
        $rfq = DB::table('request_for_quotation as rfq')
            ->leftJoin('acc_companies as ac', 'ac.company_code', '=', 'rfq.company_code')
            ->leftJoin('acc_gl_accounts as gl', 'gl.gl_acc_code', '=', 'rfq.gl_acc_code')
            ->select('rfq.*', 'ac.company_name', 'gl.gl_acc')
            ->where('rfq.id', $id)
            ->get();

        foreach ($rfq as $key => $item) {
            $items = DB::table('request_for_quotation_item as rfqi')
                ->leftJoin('acc_items as ai', 'ai.item_code', '=', 'rfqi.item_code')
                ->where('rfqi.rfq_id', $item->id)
                ->groupBy('rfqi.item_code', 'ai.item')
                ->select('rfqi.item_code', 'ai.item', DB::raw('ROUND(SUM(rfqi.required_qty), 2) as required_qty'))
                ->orderBy('rfqi.item_code')
                ->get();

            // $items = DB::select("SELECT item_code,
            //     (SELECT item FROM acc_items WHERE item_code=a.item_code) AS item,
            //     ROUND(SUM(a.required_qty),2) AS required_qty
            //     FROM request_for_quotation_item a
            //     WHERE a.rfq_id='" . $item->id . "'
            //     GROUP BY item_code
            //     ORDER BY item_code");

            //  dd($items);


            // $items = DB::table('request_for_quotation_item as rfqi')
            //     ->join('acc_items as ai', 'ai.item_code', '=', 'rfqi.item_code')
            //     ->where('rfqi.rfq_id', $item->id)
            //     ->groupby('rfqi.item_code')
            //     ->select('rfqi.*', 'ai.item')
            //     ->get();

            // Convert the $items collection to an array and assign it to a new property
            $rfq[$key]->items = collect($items)->toArray();
        }

        $rfq[0]->emp_name = Auth::user()->emp_name;
        $rfq[0]->emp_id = Auth::user()->emp_id;

        $data = [
            'rfq' => $rfq[0]
        ];
        // dd($rfq);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.purchase_management_system.request_for_quotation_vendor_pdf', $data)->setPaper('a4', 'potrait');

        return $pdf->stream('request_for_quotation_vendor.pdf');
    }

    public function RequestQuotationGetData(Request $request)
    {
        $department = DB::table('acc_department')->select('*')->get();

        $all_items = DB::table('acc_items')
            ->join('acc_sub_gl_accounts', 'acc_items.SUB_GL_ACC_CODE', '=', 'acc_sub_gl_accounts.SUB_GL_ACC_CODE')
            ->join('acc_budget_group_accounts', 'acc_sub_gl_accounts.GROUP_ACC_BUDGETING', '=', 'acc_budget_group_accounts.budget_group_acc_code')
            ->join('acc_measurement_of_unit', 'acc_measurement_of_unit.measurement_of_unit_code', '=', 'acc_items.measurement_of_unit_code')
            // ->select('acc_items.item_code', 'acc_items.item' , 'budget_group_acc_code','measurement_of_unit_code','status', 'measurement_of_unit')
            ->get();

        $petty_cash_voucher = DB::table('request_for_purchase')
            ->where('company_code', '=', $request->company)
            ->where('project_code', '=', $request->project)
            ->where('institute_code', '=', $request->institute)
            ->orderBy('pcv_no', 'asc')
            ->get();

        foreach ($petty_cash_voucher as $key => $item) {
            $items = DB::table('request_for_purchase_loi as pi')
                ->select('pi.*')
                ->join('request_for_purchase as p', 'p.id', '=', 'pi.pcv_id')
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

    // public function fetchDataByRFPNo(Request $request)
    // {
    //     $rfp_no = $request->input('rfp_no');
    //     $add = '';
    //     $randnumber = rand(0, 10) . time();

    //     $input = $request->all();
    //     $count = $input['count'];
    //     $letterOfIndent = DB::table('request_for_purchase')
    //         ->where('rfp_no', $rfp_no)
    //         ->first();

    //     if (!$letterOfIndent) {
    //         return response()->json(['error' => 'request_for_purchase not found for this LOI No'], 404);
    //     }

    //     $letterOfIndentProducts = DB::table('request_for_purchase_loi')
    //         ->join('acc_items', 'acc_items.item_code', '=', 'request_for_purchase_loi.item_code')
    //         ->join('request_for_purchase', 'request_for_purchase_loi.ref_id', '=', 'request_for_purchase.id')
    //         ->where('request_for_purchase.rfp_no', $rfp_no)
    //         ->get();
    //     $letterOfIndent->products = $letterOfIndentProducts;

    //     $items = DB::table('acc_items')
    //         ->join('acc_sub_gl_accounts', 'acc_items.SUB_GL_ACC_CODE', '=', 'acc_sub_gl_accounts.SUB_GL_ACC_CODE')
    //         ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
    //         ->where('acc_gl_accounts.gl_acc_code', $letterOfIndent->products[0]->gl_acc_id)
    //         ->select('acc_items.item_code', 'acc_items.item')
    //         ->get();

    //     $suggestions = $items->pluck('item')->toArray();
    //     $itemDetails = $items->toArray();

    //     $project = DB::table('acc_institute')->where('company_code', $letterOfIndent->products[0]->company_code)->get();

    //     $project_dropdown = '';
    //     $project_dropdown .= '<option value="">Select Project</option>';
    //     foreach ($project as $row) {
    //         $project_dropdown .= '<option value="' . $row->project_code . '">' . $row->project_name . ' - (' . $row->project_code . ')</option>';
    //     }

    //     $institute = DB::table('acc_institute')->where('project_code', $letterOfIndent->products[0]->project_id)->get();

    //     $institute_dropdown = '';
    //     $institute_dropdown .= '<option value="">Select Institute</option>';
    //     foreach ($institute as $row) {
    //         $institute_dropdown .= '<option value="' . $row->institute_code . '">' . $row->institute_name . ' - (' . $row->institute_code . ')</option>';
    //     }

    //     $faculty = DB::table('acc_institute')->where('institute_code', $letterOfIndent->products[0]->institute_id)->first();

    //     if ($faculty) {
    //         $faculty_dropdown = '<option value="' . $faculty->faculty_code . '">' . $faculty->faculty_name . ' - (' . $faculty->faculty_code . ')</option>';
    //     } else {
    //         $faculty_dropdown = '<option value="">No Faculty Found</option>';
    //     }

    //     $dept = DB::table('acc_department')->where('faculty_code', $letterOfIndent->products[0]->faculty_id)->get();

    //     $dept_dropdown = '';
    //     $dept_dropdown .= '<option value="">Select Department</option>';
    //     foreach ($dept as $row) {
    //         $dept_dropdown .= '<option value="' . $row->department_code . '">' . $row->department_name . ' - (' . $row->department_code . ')</option>';
    //     }

    //     foreach ($letterOfIndentProducts as $index => $product) {
    //         // dd($product);
    //         $input = $request->all();

    //         $appvl_stuts = DB::table('acc_approval_status')->orderBy('id', 'ASC')->get();
    //         $options = '<option value="" selected>---- Select ----</option>';

    //         foreach ($appvl_stuts as $key => $val) {

    //             $selected = $product->admin_approval_status_code == $val->approval_status_code ? 'selected' : '';

    //             $options .= '<option value="' . $val->approval_status_code . '" ' . $selected . '>' . $val->approval_status . ' -(' . $val->approval_status_code . ')</option>';
    //         }

    //         $add .= '<tr>';
    //         $add .= '<td style="text-align:center;padding: 18px;">';
    //         $add .= '<input type="checkbox" class="deleteRowbyCheckbox">';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<input type="text" value="' . $product->rfp_no . '" name="purchase[' . $count . '][rfp_no]" readonly class="expened-text">';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<select class="form-select custom-select select2" id="proj_lst' . $rfp_no . '' . $index . '" style="text-align:center;display: table !important;" name="purchase[' . $count . '][project_id]">';
    //         $add .= '<option value="">Select</option>';
    //         $add .= $project_dropdown;
    //         $add .= '</select>';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<select class="form-select custom-select select2" id="fac_lst' . $rfp_no . '' . $index . '" style="text-align:center;display: table !important;" name="purchase[' . $count . '][faculty_id]">';
    //         $add .= '<option value="">Select</option>';
    //         $add .= $faculty_dropdown;
    //         $add .= '</select>';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<select class="form-select custom-select select2" id="inst_lst' . $rfp_no . '' . $index . '" style="text-align:center;display: table !important;" name="purchase[' . $count . '][institute_id]">';
    //         $add .= '<option value="">Select</option>';
    //         $add .= $institute_dropdown;
    //         $add .= '</select>';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<select class="form-select custom-select select2" id="dpt_lst' . $rfp_no . '' . $index . '" style="text-align:center;display: table !important;" name="purchase[' . $count . '][department_id]">';
    //         $add .= '<option value="">Select</option>';
    //         $add .= $dept_dropdown;
    //         $add .= '</select>';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<input type="text" value="' . $product->description . '" name="purchase[' . $count . '][description]" class="expened-text">';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<input type="text" class="expened-text" value="' . $product->item . '" name="purchase[' . $count . '][item_name]" id="searchInput' . $rfp_no . '' . $index . '" placeholder="Item Name...">';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<input type="text" class="expened-text" value="' . $product->item_code . '" name="purchase[' . $count . '][item_code]" id="itemCode' . $rfp_no . '' . $index . '" placeholder="Item Code...">';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<input type="text" name="purchase[' . $count . '][measurement_of_unit_code]" value="' . $product->measurement_of_unit_code . '" readonly id="measurementUnitCode' . $rfp_no . '' . $index . '" class="expened-text">';
    //         $add .= '</td>';
    //         // $add .= '<td align="center" >';
    //         // $add .= '<input type="text" value="' . $product->fixed_assets_tag_no . '" name="purchase[' . $count . '][fixed_assets_tag_no]" class="expened-text">';
    //         // $add .= '</td>';
    //         $add .= '<td align="center" >';
    //         $add .= '<input type="text" value="' . $product->brand . '" name="purchase[' . $count . '][brand]" class="expened-text">';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<div class="quantity">';
    //         $add .= '<input type="number" id="result' . $randnumber . '" value="' . $product->total_qty . '" name="purchase[' . $count . '][required_qty]" style="width: 100px !important" class="input-box">';
    //         $add .= '</div>';
    //         $add .= '</td>';
    //         $add .= '<td align="center" >';
    //         $add .= '<input type="text" value="' . $product->item_specification . '" name="purchase[' . $count . '][item_specification]" class="expened-text">';
    //         $add .= '</td>';
    //         // $add .= '<td align="center">';
    //         // $add .= '<div class="quantity">';
    //         // $add .= '<input type="number" class="input-box input1" value="' . $product->total_qty . '" name="purchase[' . $count . '][total_qty]" id="input1' . $randnumber . '" style="width: 100px !important" inputattr="' . $randnumber . '" min="0" >';
    //         // $add .= '</div>';
    //         // $add .= '</td>';
    //         // $add .= '<td align="center">';
    //         // $add .= '<div class="quantity">';
    //         // $add .= '<input type="number" class="input-box input2" value="' . $product->qty_available_in_store . '" name="purchase[' . $count . '][qty_available_in_store]" style="width: 100px !important" id="input2' . $randnumber . '" inputattr="' . $randnumber . '" min="0" >';
    //         // $add .= '</div>';
    //         // $add .= '</td>';

    //         // $add .= '<td align="center" >';
    //         // $add .= '<input type="text" value="' . $product->price_of_last_item_purchased . '" name="purchase[' . $count . '][price_of_last_item_purchased]" class="expened-text input3" id="input3' . $randnumber . '" inputattr="' . $randnumber . '">';
    //         // $add .= '</td>';
    //         // $add .= '<td align="center" >';
    //         // $add .= '<input type="text" value="' . $product->total_cost_by_last_item_purchased . '" name="purchase[' . $count . '][total_cost_by_last_item_purchased]" class="expened-text input4" inputattr="' . $randnumber . '" readonly id="input4' . $randnumber . '">';
    //         // $add .= '</td>';
    //         // $add .= '<td align="center" >';
    //         // $add .= '<input type="text" value="' . $product->budget_available . '" name="purchase[' . $count . '][budget_available]"class="expened-text input5" inputattr="' . $randnumber . '" id="input5' . $randnumber . '">';
    //         // $add .= '</td>';
    //         // $add .= '<td align="center" >';
    //         // $add .= '<input type="text" value="' . $product->budget_status_by_item . '" name="purchase[' . $count . '][budget_status_by_item]" class="expened-text" inputattr="' . $randnumber . '" readonly id="input6' . $randnumber . '">';
    //         // $add .= '</td>';
    //         // $add .= '<td align="center">';
    //         // $add .= '<div class="checkbox-wrapper">';
    //         // $isChecked = $product->verification_by_store == 1 ? 'checked' : '';
    //         // $add .= '<input type="checkbox" name="purchase[' . $count . '][verification_by_store]" readonly class="row-checkbox" ' . $isChecked . '>';
    //         // $add .= '</div>';
    //         // $add .= '</td>';
    //         // $add .= '<td align="center">';
    //         // $add .= '<select name="purchase[' . $count . '][admin_approval_status_code]" readonly id="appvl_code' . $index . '" class="form-select custom-select aprovl_code" style="text-align: center">';
    //         // $add .= $options;
    //         // $add .= '</select>';
    //         // $add .= '</td>';
    //         // $add .= '<td align="center" >';
    //         // $add .= '<input type="text" value="' . $product->reject_reason . '" name="purchase[' . $count . '][reject_reason]" class="form-control">';
    //         // $add .= '</td>';
    //         //    dd($product);
    //         $add .= '</tr>';
    //         $count++;
    //     }

    //     return response()->json([
    //         'letter_of_indent' => $letterOfIndent,
    //         'append_row' => $add,
    //         'itemDetails' => $itemDetails,
    //         'randnumber' => $randnumber,
    //         'suggestions' => $suggestions,
    //         'random_number' => rand() // Generating a random number
    //     ]);
    // }


    public function fetchDataByRFPNo(Request $request)
    {
        $rfp_no = $request->input('rfpNo');

        // dd($rfp_no);
        $add = '';
        $randnumber = rand(0, 10) . time();

        $input = $request->all();
        $count = $input['count'];
        $requestForPurchase = DB::table('request_for_purchase')
            ->where('rfp_no', $rfp_no)
            ->first();

        if (!$requestForPurchase) {
            return response()->json(['error' => 'Request For Purchase not found for this RFP No'], 404);
        }

        $requestForPurchaseLoi = DB::table('request_for_purchase_loi')
    ->join('request_for_purchase', 'request_for_purchase_loi.ref_id', '=', 'request_for_purchase.id')
    ->leftJoin('request_for_quotation_item', function ($join) {
        $join->on('request_for_quotation_item.rfp_no', '=', 'request_for_purchase.rfp_no')
             ->on('request_for_quotation_item.item_code', '=', 'request_for_purchase_loi.item_code');
    })
    ->where('request_for_purchase.rfp_no', $rfp_no)
    ->where('request_for_purchase_loi.admin_approval_status_code', 'APPD')
    ->where('request_for_purchase_loi.total_qty', '!=', 0)
    ->whereNull('request_for_quotation_item.item_code') // Only items not in RFQ
    ->select('request_for_purchase_loi.*', 'request_for_purchase.rfp_no')
    ->get();

        foreach ($requestForPurchaseLoi as $key => $value) {
            $item = DB::table('acc_items')
                ->where('item_code', $value->item_code)
                ->first();
            $value->item = $item->item;
            // dd($item);

            $value->measurement_of_unit_code = $item->measurement_of_unit_code;

        }
        $requestForPurchase->products = $requestForPurchaseLoi;

        $items = DB::table('acc_items as item')
            ->join('acc_sub_gl_accounts as sub_gl', 'item.SUB_GL_ACC_CODE', '=', 'sub_gl.SUB_GL_ACC_CODE')
            // ->where('sub_gl.gl_acc', $requestForPurchase->products[0]->gl_acc_id)
            ->select('item.item_code', 'item.item', 'sub_gl.gl_acc', 'item.measurement_of_unit_code')
            ->get();


        $itemDetails = $items->toArray();

        $itemDropdown = '';

        foreach ($items as $item) {
            $itemDropdown .= '<option value="' . $item->item_code . '">' . $item->item . '</option>';
        }

        // Check if items were found
        if (empty($itemDropdown)) {
            $itemDropdown = '<option value="" selected>No Item found</option>';
        }

        $project_dropdown = '';
        $institute_dropdown = '';
        $faculty_dropdown = '';

        $selectedProjectId = $requestForPurchase->products[0]->project_id;
        $selectedInstituteId = $requestForPurchase->products[0]->institute_id;
        $facultyId = $requestForPurchase->products[0]->faculty_id;
        $departmentId = $requestForPurchase->products[0]->department_id;
        $project_dropdown = '';
        if (!empty($selectedProjectId)) {
            $project = DB::table('acc_institute')->where('project_code', $selectedProjectId)->first();
            if ($project) {
                $project_dropdown = '<option value="' . $project->project_code . '" selected >' . $project->project_name . ' - (' . $project->project_code . ')</option>';
            } else {
                $project_dropdown = '<option value="">No Project Found</option>';
            }
        } else {
            $project_dropdown = '<option value="">No Project Selected</option>';
        }

        $institute_dropdown = '';
        if (!empty($selectedInstituteId)) {
            $institute = DB::table('acc_institute')->where('institute_code', $selectedInstituteId)->first();
            if ($institute) {
                $institute_dropdown = '<option value="' . $institute->institute_code . '" selected >' . $institute->institute_name . ' - (' . $institute->institute_code . ')</option>';
            } else {
                $institute_dropdown = '<option value="" selected >No Institute Found</option>';
            }
        } else {
            $institute_dropdown = '<option value="" selected >No Institute Selected</option>';
        }

        $faculty_dropdown = '';
        if (!empty($selectedInstituteId)) {
            $faculty = DB::table('acc_institute')->where('institute_code', $selectedInstituteId)->first();
            if ($faculty) {
                $faculty_dropdown = '<option value="' . $faculty->faculty_code . '" selected >' . $faculty->faculty_name . ' - (' . $faculty->faculty_code . ')</option>';
            } else {
                $faculty_dropdown = '<option value="" selected>No Faculty Found</option>';
            }
        } else {
            $faculty_dropdown = '<option value="" selected >No Institute Selected</option>';
        }

        $total_of_total_qty = 0;

        // dd($requestForPurchaseProducts);
        foreach ($requestForPurchaseLoi as $index => $product) {

            $facultyIddpt = $product->faculty_id;
            $departmentId = $product->department_id;

            $dept = DB::table('acc_department')->where('faculty_code', $facultyIddpt)->get();
            //   dd($dept);
            $dept_dropdown = '';
            $dept_dropdown .= '<option value="">Select Department</option>';

            if ($facultyIddpt == 'ADMIN') {
                foreach ($dept as $row) {
                    $selectedDepartment = $dept->firstWhere('department_code', $departmentId);
                    if ($product->department_id == $row->department_code) {
                        $dept_dropdown .= '<option value="' . $selectedDepartment->department_code . '" selected>' . $selectedDepartment->department_name . ' - (' . $selectedDepartment->department_code . ')</option>';
                    } else {
                        $dept_dropdown .= '<option value="' . $row->department_code . '" >' . $row->department_name . ' - (' . $row->department_code . ')</option>';

                    }
                }
            } else {
                foreach ($dept as $row) {
                    $selected = $row->department_code == $departmentId ? 'selected' : '';
                    $dept_dropdown .= '<option value="' . $row->department_code . '" ' . $selected . '>' . $row->department_name . ' - (' . $row->department_code . ')</option>';
                }
            }
            // dd($dept_dropdown);

            $total_of_total_qty += $product->total_qty;

            $add .= '<tr>';
            $add .= '<td style="text-align:center;padding: 18px;">';
            $add .= '<input type="checkbox" class="deleteRowbyCheckbox">';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<input type="text" value="' . $product->rfp_no . '" name="purchase[' . $count . '][rfp_no]" readonly class="submitted expened-text">';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<select class="form-select custom-select submitted select2" id="proj_lst' . $rfp_no . '' . $index . '" style="text-align:center;display: table !important;" name="purchase[' . $count . '][project_id]">';
            $add .= '<option value="">Select</option>';
            $add .= $project_dropdown;
            $add .= '</select>';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<select class="form-select custom-select submitted select2" id="fac_lst' . $rfp_no . '' . $index . '" style="text-align:center;display: table !important;" name="purchase[' . $count . '][faculty_id]">';
            $add .= '<option value="">Select</option>';
            $add .= $faculty_dropdown;
            $add .= '</select>';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<select class="form-select custom-select submitted select2" id="inst_lst' . $rfp_no . '' . $index . '" style="text-align:center;display: table !important;" name="purchase[' . $count . '][institute_id]">';
            $add .= '<option value="">Select</option>';
            $add .= $institute_dropdown;
            $add .= '</select>';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<select class="form-select custom-select submitted select2" id="dpt_lst' . $rfp_no . '' . $index . '" style="text-align:center;display: table !important;" name="purchase[' . $count . '][department_id]">';
            $add .= '<option value="">Select</option>';
            $add .= $dept_dropdown;
            $add .= '</select>';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<input type="text" value="' . $product->description . '" readonly name="purchase[' . $count . '][description]" class=" submitted expened-text">';
            $add .= '</td>';
            $add .= '<td align="center">';
            // $add .= '<input type="text" class="submitted expened-text" value="' . $product->item . '" name="purchase[' . $count . '][item_name]" id="searchInput' . $loiNo . '' . $index . '" placeholder="Item Name...">';
            $add .= '<select class="submitted form-select custom-select select2 searchInput item_input submitted"style="text-align:center;" id="searchInput' . $rfp_no . '' . $index . '" name="purchase[' . $count . '][item_code]">';
            $add .= '<option value="">--------- Select ---------</option>';
            $add .= $itemDropdown;
            $add .= '</select>';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<input type="text" class="submitted expened-text" value="' . $product->item_code . '"  readonly id="itemCode' . $rfp_no . '' . $index . '" placeholder="Item Code...">';
            $add .= '<input type="hidden" class="submitted expened-text" value="' . $product->item . '"  name="purchase[' . $count . '][item_name]" readonly id="itemName' . $rfp_no . '' . $index . '" placeholder="Item Name...">';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<input type="text" name="purchase[' . $count . '][measurement_of_unit_code]" value="' . $product->measurement_of_unit_code . '" readonly id="measurementUnitCode' . $rfp_no . '' . $index . '" class="expened-text submitted">';
            $add .= '</td>';
            // $add .= '<td align="center" >';
            // $add .= '<input type="text" value="' . $product->fixed_assets_tag_no . '" name="purchase[' . $count . '][fixed_assets_tag_no]" class="expened-text">';
            // $add .= '</td>';
            $add .= '<td align="center" >';
            $add .= '<input type="text" value="' . $product->brand . '" readonly name="purchase[' . $count . '][brand]" class="expened-text submitted">';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<div class="quantity">';
            $add .= '<input type="number" id="result' . $randnumber . '" readonly value="' . $product->total_qty . '" name="purchase[' . $count . '][total_qty]" style="width: 100px !important" class="totalInput11 input-box  submitted">';
            $add .= '</div>';
            $add .= '</td>';
            $add .= '<td align="center" >';
            $add .= '<input type="text" value="' . $product->item_specification . '" readonly name="purchase[' . $count . '][item_specification]" class="expened-text submitted">';
            $add .= '</td>';
            // $add .= '<td align="center">';
            // $add .= '<div class="quantity">';
            // $add .= '<input type="number" class="input-box input1" value="' . $product->total_qty . '" name="purchase[' . $count . '][total_qty]" id="input1' . $randnumber . '" style="width: 100px !important" inputattr="' . $randnumber . '" min="0" >';
            // $add .= '</div>';
            // $add .= '</td>';
            // $add .= '<td align="center">';                                                              
            // $add .= '<div class="quantity">';
            // $add .= '<input type="number" class="input-box input2" value="' . $product->qty_available_in_store . '" name="purchase[' . $count . '][qty_available_in_store]" style="width: 100px !important" id="input2' . $randnumber . '" inputattr="' . $randnumber . '" min="0" >';
            // $add .= '</div>';
            // $add .= '</td>';

            // $add .= '<td align="center" >';
            // $add .= '<input type="text" value="' . $product->price_of_last_item_purchased . '" name="purchase[' . $count . '][price_of_last_item_purchased]" class="expened-text input3" id="input3' . $randnumber . '" inputattr="' . $randnumber . '">';
            // $add .= '</td>';
            // $add .= '<td align="center" >';
            // $add .= '<input type="text" value="' . $product->total_cost_by_last_item_purchased . '" name="purchase[' . $count . '][total_cost_by_last_item_purchased]" class="expened-text input4" inputattr="' . $randnumber . '" readonly id="input4' . $randnumber . '">';
            // $add .= '</td>';
            // $add .= '<td align="center" >';
            // $add .= '<input type="text" value="' . $product->budget_available . '" name="purchase[' . $count . '][budget_available]"class="expened-text input5" inputattr="' . $randnumber . '" id="input5' . $randnumber . '">';
            // $add .= '</td>';
            // $add .= '<td align="center" >';
            // $add .= '<input type="text" value="' . $product->budget_status_by_item . '" name="purchase[' . $count . '][budget_status_by_item]" class="expened-text" inputattr="' . $randnumber . '" readonly id="input6' . $randnumber . '">';
            // $add .= '</td>';
            // $add .= '<td align="center">';
            // $add .= '<div class="checkbox-wrapper">';
            // $isChecked = $product->verification_by_store == 1 ? 'checked' : '';
            // $add .= '<input type="checkbox" name="purchase[' . $count . '][verification_by_store]" readonly class="row-checkbox" ' . $isChecked . '>';
            // $add .= '</div>';
            // $add .= '</td>';
            // $add .= '<td align="center">';
            // $add .= '<select name="purchase[' . $count . '][admin_approval_status_code]" readonly id="appvl_code' . $index . '" class="form-select custom-select aprovl_code" style="text-align: center">';
            // $add .= $options;
            // $add .= '</select>';
            // $add .= '</td>';
            // $add .= '<td align="center" >';
            // $add .= '<input type="text" value="' . $product->reject_reason . '" name="purchase[' . $count . '][reject_reason]" class="form-control">';
            // $add .= '</td>';
            //    dd($product);
            $add .= '</tr>';
            $count++;
        }

        $gl_acc = DB::table('request_for_purchase')->where('rfp_no', $rfp_no)->pluck('gl_acc_id')->first();
        // dd($gl_acc);
        $company_list = DB::select('select * from acc_companies');
        $gl_list = DB::table('acc_gl_accounts')->select('gl_acc', 'gl_acc_code')->get();

        if ($request->isfirst == 1) {
            $rfp_list = DB::table('request_for_purchase as rfp')->where('rfp.gl_acc_id', $gl_acc)->where('rfp.rfp_no', '!=', $rfp_no)
                ->select('rfp.rfp_no', 'rfp_dtl.admin_approval_status_code')
                ->join('request_for_purchase_loi as rfp_dtl', 'rfp_dtl.ref_id', '=', 'rfp.id')
                ->leftJoin('request_for_quotation_item AS rfq_dtl', 'rfq_dtl.rfp_no', '=', 'rfp.rfp_no')
                ->where('rfp_dtl.admin_approval_status_code', 'APPD')
                ->where('rfp.status', 'Active')
                ->whereNull('rfq_dtl.rfp_no')
                ->distinct('rfp.rfp_no')
                ->get();

            $data['list'] = $rfp_list;
            $data['isfirst'] = 1;
        } else {
            $data['isfirst'] = 0;
        }

        return response()->json([
            'request_for_purchase' => $requestForPurchase,
            'total_of_total_qty' => $total_of_total_qty,
            'lst' => $data,
            'gl_list' => $gl_list,
            'company_codes' => $company_list,
            'append_row' => $add,
            'itemDetails' => $itemDetails,
            'randnumber' => $randnumber,
            'rfp_no' => $rfp_no,
            // 'suggestions' => $suggestions,
            'random_number' => rand() // Generating a random number
        ]);
    }



    // public function submitRequestQuotation(Request $request)
    // {
    //     $rules = [];
    //     $customMessages = [];
    //     // dd($request->all());
    //     // $validator = Validator::make($request->all(), $rules, $customMessages);

    //     // if ($validator->fails()) {
    //     //     $errors = $validator->errors();
    //     //     $rowErrors = [];

    //     //     foreach ($errors->keys() as $key) {
    //     //         $row = explode('.', $key);
    //     //         $rowIndex = count($row) > 1 ? $row[1] + 1 : null;
    //     //         $rowErrors[$key] = str_replace(':row', $rowIndex, $errors->first($key));
    //     //     }
    //     //     return redirect()->back()->withErrors($rowErrors)->withInput();
    //     // }


    //     $status = '';
    //     $message = '';

    //     $userprofile = $request->session()->get('userinfo');

    //     $formData = [
    //         'date' => $request->input('date') ? Carbon::parse($request->input('date'))->format('Y-m-d') : null,
    //         'rfq_no' => $request->input('rfq_no') ?: null,
    //         'company_code' => $request->input('company_code') ?: null,
    //         'gl_acc_code' => $request->input('gl_acc_id') ?: null,
    //         'description' => $request->input('descriptions') ?: null,
    //         'status' => 'Active',
    //         'created_by' => $userprofile->emp_id,
    //         'updated_by' => $userprofile->emp_id,
    //     ];

    //     if ($request->submit_type !== 'save_as_draft') {
    //         $formData['rfq_no'] = $request->input('rfq_no') ?: '';
    //     }

    //     try {
    //         DB::beginTransaction();

    //         if ($request->has('purchase') && is_array($request->purchase)) {

    //             $insertedId = DB::table('request_for_quotation')->insertGetId($formData);
    //             array_values($request->purchase);
    //             // dd($request->purchase);

    //             foreach ($request->purchase as $index => $row) {
    //                 // dd($row );
    //                 DB::table('request_for_purchase')->where('rfp_no', $row['rfp_no'])->update([
    //                     'status' => 'Inactive'
    //                 ]);
    //                 $tableData = [
    //                     'rfq_id' => $insertedId,
    //                     'rfp_no' => $row['rfp_no'],
    //                     'project_id' => $row['project_id'],
    //                     'institute_id' => $row['institute_id'],
    //                     'faculty_id' => $row['faculty_id'],
    //                     'department_id' => $row['department_id'],
    //                     'item_code' => $row['item_code'],
    //                     'item_name' => $row['item_name'],
    //                     'brand' => $row['brand'],
    //                     // 'measurement_unit' => $row['measurement_unit'],
    //                     'required_qty' => $row['required_qty'],
    //                     'item_specification' => $row['item_specification'],
    //                     // 'description' => $row['description'],
    //                 ];
    //                 //    dd( $tableData);
    //                 $insertedtableData = DB::table('request_for_quotation_item')->insert($tableData);
    //                 if (!$insertedtableData) {
    //                     throw new \Exception('Failed to insert row ' . ($index + 1));
    //                 }
    //             }
    //         }

    //         //         DB::commit();
    //         //         return redirect()->back()->with('success', 'Request For Quotation is ' . $message . '  Successfully!');
    //         //     } catch (\Exception $e) {
    //         //         report($e);
    //         //         DB::rollBack();
    //         //         return redirect()->back()->withErrors(['error' => $e->getMessage()]);
    //         //     }
    //         // }

    //         DB::commit();
    //         return response()->json([
    //             'status' => true,
    //             'message' => 'Successfully Request For Quotation Created'
    //         ]);
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         $error = [
    //             'message' => 'Unexpected Exception'
    //         ];

    //         return response()->json([
    //             'status' => false,
    //             'message' => $e->getMessage()
    //         ]);
    //     }
    // }




    //REQUEST FOR QUOTATION END




    //REQUEST FOR QUOTATION VENDOR START



    public function submitRequestQuotation(Request $request)
    {
        $rules = [];
        $customMessages = [];

        // $validator = Validator::make($request->all(), $rules, $customMessages);

        // if ($validator->fails()) {
        //     $errors = $validator->errors();
        //     $rowErrors = [];

        //     foreach ($errors->keys() as $key) {
        //         $row = explode('.', $key);
        //         $rowIndex = count($row) > 1 ? $row[1] + 1 : null;
        //         $rowErrors[$key] = str_replace(':row', $rowIndex, $errors->first($key));
        //     }
        //     return redirect()->back()->withErrors($rowErrors)->withInput();
        // }

        // dd($request->all());

        $status = '';
        $message = '';

        $userprofile = $request->session()->get('userinfo');
        $value = DB::table('request_for_quotation')
            ->select(DB::raw('MAX(TO_NUMBER(rfq_no)) as rfq_no'))
            ->value('rfq_no');
        if (!isset($value)) {
            $value = 1;
        } else {
            $value = $value + 1;
        }


        $formData = [
            'date' => $request->input('date') ? Carbon::parse($request->input('date'))->format('Y-m-d') : null,
            'rfq_no' => $value,
            'company_code' => $request->input('company_code') ?: null,
            'gl_acc_code' => $request->input('gl_acc_id') ?: null,
            'description' => $request->input('descriptions') ?: null,
            'total_of_total_qty' => $request->input('totalInput1') ?: 0,
            'status' => 'Active',
            'created_at' => Carbon::now(),
            'created_by' => $userprofile->emp_id,
            'updated_by' => $userprofile->emp_id,
        ];
        // dd($formData);


        // if ($request->submit_type !== 'save_as_draft') {
        //     $formData['rfq_no'] = $request->input('rfq_no') ?: '';
        // }

        try {

            DB::beginTransaction();

            if ($request->has('purchase') && is_array($request->purchase)) {

                $insertedId = DB::table('request_for_quotation')->insertGetId($formData);
                array_values($request->purchase);


                foreach ($request->purchase as $index => $row) {
                    // dd($row );
                    DB::table('request_for_purchase')->where('rfp_no', $row['rfp_no'])->update([
                        'status' => 'Inactive'
                    ]);
                    $tableData = [
                        'rfq_id' => $insertedId,
                        'rfp_no' => $row['rfp_no'],
                        'project_id' => $row['project_id'],
                        'institute_id' => $row['institute_id'],
                        'faculty_id' => $row['faculty_id'],
                        'department_id' => $row['department_id'],
                        'item_code' => $row['item_code'],
                        'item_name' => $row['item_name'],
                        'brand' => $row['brand'],
                        'measurement_of_unit_code' => $row['measurement_of_unit_code'],
                        'required_qty' => $row['total_qty'],
                        'item_specification' => $row['item_specification'],
                        'description' => $row['description'],
                    ];
                    //    dd( $tableData);
                    $insertedtableData = DB::table('request_for_quotation_item')->insert($tableData);
                    if (!$insertedtableData) {
                        throw new \Exception('Failed to insert row ' . ($index + 1));
                    }
                }
            }

            //         DB::commit();
            //         return redirect()->back()->with('success', 'Request For Quotation is ' . $message . '  Successfully!');
            //     } catch (\Exception $e) {
            //         report($e);
            //         DB::rollBack();
            //         return redirect()->back()->withErrors(['error' => $e->getMessage()]);
            //     }
            // }

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Successfully Request For Quotation Created',
                'id' => $value
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $error = [
                'message' => 'Unexpected Exception'
            ];

            return response()->json([
                'status' => false,
                // 'message' => 'Unexpected Exception due to Network error'
                'message' => $e->getMessage()

            ]);
        }
    }

    // new functions by umar

    public function getRequestForQuotationData(Request $request)
    {
        $rfp_no = $request->input('rfp');

        $rfq = DB::table('request_for_purchase as rfp')
            ->select('rfp.rfp_no', 'rfp.id')
            ->where('rfp.rfp_no', $rfp_no)
            ->get();

        foreach ($rfq as $key => $item) {
            $items = DB::table('request_for_purchase_loi as rfp_dtl')
                ->select('rfp_dtl.loi_no')
                ->where('rfp_dtl.ref_id', $item->id)
                ->distinct()
                ->get();

            $rfq[$key]->items = $items->toArray();
        }

        // dd($rfq);
        if ($rfq->isEmpty()) {
            return response()->json(['error' => 'No data found.']);
        }

        return response()->json([
            'rfq' => $rfq,
        ]);
    }

    public function getDetailsForRFQ(Request $request)
    {
        $loiNo = $request->input('loi_no');
        $rfpNo = $request->input('rfp_no');
        // dd($request->all());
        if (isset($loiNo)) {

            $loiDetails = DB::table('letter_of_indent as loi')
                ->join('acc_companies as acc_comp', 'loi.company_code', '=', 'acc_comp.company_code')
                ->join('acc_financial_year as acc_fy', 'loi.budget_year', '=', 'acc_fy.financial_year_code')
                ->join('acc_institute as acc_inst', 'loi.institute_id', '=', 'acc_inst.institute_code')
                ->join('acc_gl_accounts as acc_gl', 'loi.gl_acc_id', '=', 'acc_gl.gl_acc_code')
                ->select(
                    'acc_comp.company_name',
                    'acc_fy.financial_year as year_name',
                    'acc_inst.institute_name',
                    'acc_inst.project_code',
                    'acc_inst.project_name',
                    'acc_inst.faculty_code',
                    'acc_inst.faculty_name',
                    'acc_gl.gl_acc as gl_name',
                    'loi.*'
                )
                ->where('loi.loi_no', $loiNo)
                ->get();

            if ($loiDetails->isEmpty()) {
                return response()->json(['error' => 'Loi Parent data not found.']);
            }

            foreach ($loiDetails as $key => $item) {
                $items = DB::table('letter_of_indent_products as loi_dtl')
                    ->select('loi_dtl.*', 'ac.department_name')
                    ->join('acc_department as ac', 'ac.department_code', '=', 'loi_dtl.department_id')
                    ->where('loi_dtl.loi_id', $item->id)
                    ->get();

                if ($items->isEmpty()) {
                    return response()->json(['error' => 'Loi Child data not found.']);
                }

                $loiDetails[$key]->items = $items->toArray();
            }
            // dd($loiDetails);
            return response()->json([
                'loiDetails' => $loiDetails,
            ]);

        } elseif (isset($rfpNo)) {

            $rfpDetails = DB::table('request_for_purchase as rfp')
                ->join('acc_companies as acc_comp', 'rfp.company_code', '=', 'acc_comp.company_code')
                ->join('acc_financial_year as acc_fy', 'rfp.budget_year', '=', 'acc_fy.financial_year_code')
                ->join('acc_gl_accounts as acc_gl', 'rfp.gl_acc_id', '=', 'acc_gl.gl_acc_code')
                ->select(
                    'acc_comp.company_name',
                    'acc_fy.financial_year as year_name',
                    'acc_gl.gl_acc as gl_name',
                    'rfp.*'
                )
                ->where('rfp.rfp_no', $rfpNo)
                ->get();

            if ($rfpDetails->isEmpty()) {
                return response()->json(['error' => 'RFP Parent data not found.']);
            }

            foreach ($rfpDetails as $key => $item) {
                $items = DB::table('request_for_purchase_loi as rfp_dtl')
                    ->select(
                        'rfp_dtl.*',
                        'ac.department_name',
                        'acc_inst.institute_name',
                        'acc_inst.project_code',
                        'acc_inst.project_name',
                        'acc_inst.faculty_code',
                        'acc_aps.approval_status',
                        'acc_inst.faculty_name'
                    )
                    ->join('acc_department as ac', 'ac.department_code', '=', 'rfp_dtl.department_id')
                    ->join('acc_institute as acc_inst', 'rfp_dtl.institute_id', '=', 'acc_inst.institute_code')
                    ->join('acc_approval_status as acc_aps', 'rfp_dtl.admin_approval_status_code', '=', 'acc_aps.approval_status_code')
                    ->where('rfp_dtl.ref_id', $item->id)
                    ->get();

                if ($items->isEmpty()) {
                    return response()->json(['error' => 'RFP Child data not found.']);
                }

                $rfpDetails[$key]->items = $items->toArray();
            }

            return response()->json([
                'rfpDetails' => $rfpDetails,
            ]);

        } else {
            return response()->json(['error' => 'Loi No and Rfp No not found !']);
        }
    }








    public function rfqVendor(Request $request)
    {
        $r_comp_code = '';
        // Get the latest active budget year
        $latestBudgetYear = DB::table('acc_financial_year')->where('status', 'Active')
            ->orderByDesc('id', 'desc')
            ->first();

        // Get the list of active LOIs
        $rfa_list = DB::table('request_for_quotation')
            ->where('status', 'Active')
            ->get();

        // Get data for each request for purchase with a non-null RFP number
        $requestData = [];
        $rfq_detail = DB::table('request_for_quotation')
            // ->whereNotNull('rfq_no')
            ->get();

        // dd($rfq_detail);

        foreach ($rfq_detail as $item) {
            $refId = $item->id;

            $instituteData = DB::table('request_for_purchase_loi')
                ->join('acc_institute as i', 'request_for_purchase_loi.INSTITUTE_ID', '=', 'i.institute_code')
                ->select('i.institute_name as institute_name', 'request_for_purchase_loi.loi_no as loi_no')
                ->where('request_for_purchase_loi.ref_id', $refId)
                ->first();

            $requestData[] = DB::table('request_for_purchase_loi')
                ->join('acc_operating_units as p', 'request_for_purchase_loi.PROJECT_ID', '=', 'p.project_code')
                ->join('acc_institute as i', 'request_for_purchase_loi.INSTITUTE_ID', '=', 'i.institute_code')
                ->join('acc_faculties as f', 'request_for_purchase_loi.FACULTY_ID', '=', 'f.faculty_code')
                ->join('acc_department as d', 'request_for_purchase_loi.DEPARTMENT_ID', '=', 'd.department_code')
                ->join('acc_measurement_of_unit as m', 'request_for_purchase_loi.measurement_of_unit_code', '=', 'm.measurement_of_unit_code')
                ->join('acc_approval_status as a', 'request_for_purchase_loi.admin_approval_status_code', '=', 'a.approval_status_code')
                ->select('request_for_purchase_loi.*', 'i.institute_name as institute_name', 'p.project_name as project_name', 'f.faculty_name as faculty_name', 'd.department_name as department_name', 'm.measurement_of_unit as measurement_name', 'a.approval_status as approval_status_name')
                ->where('ref_id', $refId)
                ->get();
        }

        $letterOfIndent = new \stdClass;

        return view('accounts.finance.purchase_management_system.request_for_quotation_vendor', compact('r_comp_code', 'rfa_list', 'latestBudgetYear', 'letterOfIndent'));
    }

    //REQUEST FOR QUOTATION VENDOR END



    public function rpo(Request $request)
    {
        // try {
        $max = DB::table('signing')->where('form_type', 'cs')->max('step');
        $cs = DB::table('purchase_comparative_statement')
            ->leftJoin('signing_form', 'signing_form.form_no', '=', 'purchase_comparative_statement.cs_no')
            ->where('signing_form.form_type', 'cs')
            ->where('signing_form.step', $max)
            ->where('purchase_comparative_statement.status', 'Active')
            ->where('signing_form.status', 'approved')
            ->orderBy('purchase_comparative_statement.cs_no', 'desc')
            ->get();

        // dd($cs);                                                                                     
        // $cs = DB::table('purchase_comparative_statement as cs')
        //     ->select('*')
        //     ->where('cs.status', 'Active')
        //     ->orderBy('cs.cs_no', 'desc')
        //     ->get();
        // dd($cs);
        $companies = DB::table('acc_companies')->select('*')->get();
        $glaccounts = DB::table('acc_gl_accounts')->where('status', 'Active')->get();
        return view('accounts.finance.purchase_management_system.request_purchase_order', compact('cs', 'companies', 'glaccounts'));
        // } catch (\Exception $e) {
        //     return response()->json('exception/error');
        // }

    }


    public function RequestCSDetail(Request $request)
    {
        // try {
        if (isset($request->company_code) && isset($request->gl_acc) && isset($request->vendor)) {
            $cs = DB::table('purchase_comparative_statement')
                ->where('cs_no', $request->cs_no)
                ->get();
            $aggregatedItems = [];
            $items = [];
            foreach ($cs as $item) {
                $items = DB::table('purchase_comparative_statement_vendors')
                    ->join('acc_vendor_profile', 'acc_vendor_profile.id', '=', 'purchase_comparative_statement_vendors.vendor_id')
                    ->join('acc_items', 'acc_items.item_code', '=', 'purchase_comparative_statement_vendors.item_code')
                    ->leftJoin('acc_department', 'acc_department.department_code', '=', 'purchase_comparative_statement_vendors.department_id')
                    ->where('purchase_comparative_statement_vendors.total_qty', '!=', 0)
                    ->orderBy('acc_vendor_profile.vendor_company_name', 'asc')
                    ->where('cs_id', $item->id)->where('cs_status', 'approved')->get();
                // dd($items);

                foreach ($items as $value) {
                    $vendor_id = DB::table('purchase_comparative_statement_vendors')->where('cs_status', 'approved')->pluck('vendor_id')->first();

                    $rfp = DB::table('request_for_quotation')
                        ->join('request_for_quotation_item', 'request_for_quotation_item.rfq_id', '=', 'request_for_quotation.id')
                        ->where('rfq_no', $item->rfq_no)
                        ->where('request_for_quotation_item.department_id', $value->department_id == 'null' ? null : $value->department_id)
                        ->where('request_for_quotation_item.item_code', $value->item_code)
                        ->first();

                    $loi = DB::table('request_for_purchase')
                        ->join('request_for_purchase_loi', 'request_for_purchase_loi.ref_id', '=', 'request_for_purchase.id')
                        ->join('acc_department', 'acc_department.department_code', '=', 'request_for_purchase_loi.department_id')
                        ->where('rfp_no', $rfp->rfp_no)
                        ->where('request_for_purchase_loi.department_id', $rfp->department_id)
                        ->where('request_for_purchase_loi.item_code', $rfp->item_code)
                        ->first();

                    $unit_price = DB::table('request_for_quotation_by_vendor')
                        ->join('request_for_quotation_by_vendor_items', 'request_for_quotation_by_vendor_items.rfqv_id', '=', 'request_for_quotation_by_vendor.id')
                        ->where('request_for_quotation_by_vendor_items.item_code', $value->item_code)
                        ->where('request_for_quotation_by_vendor.vendor_id', $vendor_id)
                        ->pluck('request_for_quotation_by_vendor_items.unit_price')
                        ->first();
                    // dd();


                    // dd($loi);
                    $value->loi_no = $loi->loi_no;
                    $value->department_id = $loi->department_id;
                    $value->department = $loi->department_name;
                    $value->faculty_id = $loi->faculty_id;
                    $value->institute_id = $loi->institute_id;
                    $value->project_id = $loi->project_id;
                    // $value->unit_price = $unit_price;
                    $value->item_specification = $rfp->item_specification;
                    // dd($value);
                }
                // dd($items);
                return response()->json([
                    'status' => true,
                    'items' => $items,
                    'data' => $cs[0],
                    'is_first' => 1
                ]);
            }
        } else {
            $cs = DB::table('purchase_comparative_statement')
                ->where('cs_no', $request->cs_no)
                ->get();
            // dd($cs);

            $aggregatedItems = [];
            $items = [];
            $loi = 0;
            foreach ($cs as $item) {
                // dd($item->rfq_no);
                $items = DB::table('purchase_comparative_statement_vendors')
                    ->join('acc_vendor_profile', 'acc_vendor_profile.id', '=', 'purchase_comparative_statement_vendors.vendor_id')
                    ->join('acc_items', 'acc_items.item_code', '=', 'purchase_comparative_statement_vendors.item_code')
                    ->leftJoin('acc_department', 'acc_department.department_code', '=', 'purchase_comparative_statement_vendors.department_id')
                    ->where('purchase_comparative_statement_vendors.total_qty', '!=', 0)
                    ->orderBy('acc_vendor_profile.vendor_company_name', 'asc')

                    ->where('cs_id', $item->id)->where('cs_status', 'approved')->distinct()->get();
// dd(  $items);
                foreach ($items as $index => $value) {

                    $vendor_id = DB::table('purchase_comparative_statement_vendors')
                        ->where('cs_id', $value->cs_id)
                        ->where('cs_status', 'approved')->pluck('vendor_id')->first();

                    $rfp = DB::table('request_for_quotation')

                        ->join('request_for_quotation_item', 'request_for_quotation_item.rfq_id', '=', 'request_for_quotation.id')
                        ->leftJoin('acc_department', 'acc_department.department_code', '=', 'request_for_quotation_item.department_id')
                        ->where('rfq_no', $item->rfq_no)
                        ->where('request_for_quotation_item.department_id', $value->department_id == 'null' ? null : $value->department_id)
                        ->where('request_for_quotation_item.item_code', $value->item_code)
                        ->first();

                    if ($index == 0) {
                        $loi = DB::table('request_for_purchase')
                            ->join('request_for_purchase_loi', 'request_for_purchase_loi.ref_id', '=', 'request_for_purchase.id')
                            ->leftJoin('acc_department', 'acc_department.department_code', '=', 'request_for_purchase_loi.department_id')
                            ->where('rfp_no', $rfp->rfp_no)
                            ->where('request_for_purchase_loi.department_id', $rfp->department_id)
                            ->where('request_for_purchase_loi.item_code', $rfp->item_code)
                            ->first();
                        // dd($loi);
                    }


                    $unit_price = DB::table('request_for_quotation_by_vendor')
                        ->join('request_for_quotation_by_vendor_items', 'request_for_quotation_by_vendor_items.rfqv_id', '=', 'request_for_quotation_by_vendor.id')
                        ->where('request_for_quotation_by_vendor_items.item_code', $value->item_code)
                        // ->where('request_for_quotation_by_vendor.vendor_id', $vendor_id)
                        ->where('request_for_quotation_by_vendor.rfqv_no', $value->rfqv_id)

                        ->pluck('request_for_quotation_by_vendor_items.unit_price')
                        ->first();
                    // dd($unit_price);


                    // dd($loi);
                    $value->loi_no = isset($loi->loi_no) ? $loi->loi_no : null;
                    $value->department_id = isset($rfp->department_id) ? $rfp->department_id : null;
                    $value->department = isset($rfp->department_name) ? $rfp->department_name : null;
                    $value->faculty_id = isset($rfp->faculty_id) ? $rfp->faculty_id : null;
                    $value->institute_id = isset($rfp->institute_id) ? $rfp->institute_id : null;
                    $value->project_id = isset($rfp->project_id) ? $rfp->project_id : null;

                    $value->item_specification = $rfp->item_specification;
                    $value->unit_price = $unit_price;
                    //  dd($value);
                    // dd($unit_price);

                    // dd($rfp);
                }
                //  dd($cs[0]->gl_acc_code);

                $list = DB::table('purchase_comparative_statement')
                    ->where('gl_acc_code', $cs[0]->gl_acc_code)
                    ->where('company_code', $cs[0]->company_code)
                    ->where('cs_no', '!=', $request->cs_no)
                    ->where('compare_type', 'lowest_total')
                    ->where('status', 'Active')
                    ->get()->toArray();
                $listing = [];
                foreach ($list as $index => $item) {
                    //  dd($item);
                    $vendor = DB::table('purchase_comparative_statement_vendors')
                        ->where('vendor_id', $items[0]->vendor_id)
                        ->where('cs_status', 'approved')
                        ->where('cs_id', '=', $item->id)
                        ->select('cs_id', 'vendor_id', 'cs_status')
                        ->groupBy('cs_id', 'vendor_id', 'cs_status')

                        ->get();
                    //  dd(count($vendor));
                    if (count($vendor) > 0) {
                        // dd(3);
                        $listing[$index] = DB::table('purchase_comparative_statement')->where('cs_no', $item->cs_no)->first();
                    }


                    //  dd(2);
                }

            }
            // dd($items);
            return response()->json([
                'status' => true,
                'items' => $items,
                'data' => $cs[0],
                'is_first' => 1,
                'list' => $listing
            ]);
        }

    }

    public function get_gl_acc(Request $request)
    {
        $input = $request->all();
        $data = DB::table('request_for_purchase')
            ->where('rfp_no', $input['rfp_no'])
            ->select('gl_acc_id')
            ->get();
        $glAccountsGroupAcc = DB::table('acc_gl_accounts as gl')
            ->where('gl.company', $input['company_code'])
            ->whereIn('gl.group_acc_is_bs', [301001, 301002])
            ->select('gl.gl_acc_code as code', 'gl.gl_acc as name')
            ->get();

        $glAccountsAssignHead = DB::table('acc_gl_accounts as gl')
            ->where('gl.company', $input['company_code'])
            ->where('gl.assign_head_acc', 5)
            ->select('gl.gl_acc_code as code', 'gl.gl_acc as name')
            ->get();

        $glAccounts = $glAccountsGroupAcc->merge($glAccountsAssignHead);
        $options = '<option value="" disable >Select GL Account</option>';
        foreach ($glAccounts as $account) {
            if ($data[0]->gl_acc_id == $account->code) {
                $select = $account->name;
                $options .= '<option value="' . $account->code . '" selected >' . $account->name . ' - (' . $account->code . ')</option>';
            }
            $options .= '<option value="' . $account->code . '">' . $account->name . ' - (' . $account->code . ')</option>';
        }

        if (count($glAccounts) > 0) {
            $glAccountsHtml = $options;
        } else {
            $glAccountsHtml = '<option value="">No GL Accounts found</option>';
        }

        return response()->json([
            'glAccounts' => $glAccountsHtml,
            'seletedname' => $select
        ]);

    }
    public function getDetailExpenseAccounts(Request $request)
    {
        // dd(1);
        $input = $request->all();
        $data = '';
        // dd($input);
        if (isset($input['loi_no'])) {

            $data = DB::table('letter_of_indent')
                ->where('loi_no', $input['loi_no'])
                ->select('gl_acc_id')
                ->get();

            $glAccountsGroupAcc = DB::table('acc_gl_accounts as gl')
                ->where('gl.company', $input['company_code'])
                ->whereIn('gl.group_acc_is_bs', [301001, 301002])
                ->select('gl.gl_acc_code as code', 'gl.gl_acc as name')
                ->get();

            $glAccountsAssignHead = DB::table('acc_gl_accounts as gl')
                ->where('gl.company', $input['company_code'])
                ->where('gl.assign_head_acc', 5)
                ->select('gl.gl_acc_code as code', 'gl.gl_acc as name')
                ->get();

            $glAccounts = $glAccountsGroupAcc->merge($glAccountsAssignHead);


            // $glAccounts = DB::table('acc_gl_accounts')
            //     // ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
            //     ->where('acc_gl_accounts.company', $input['company_code'])
            //     // ->where('acc_sub_gl_accounts.GROUP_ACC_BUDGETING', $input['group_account_code'])
            //     ->select('acc_gl_accounts.gl_acc_code as code', 'acc_gl_accounts.gl_acc as name')
            //     ->get();

            $options = '<option value="" disable >Select GL Account</option>';
            foreach ($glAccounts as $account) {
                if ($data[0]->gl_acc_id == $account->code) {
                    $select = $account->name;
                    $options .= '<option value="' . $account->code . '" selected >' . $account->name . ' - (' . $account->code . ')</option>';
                }
                $options .= '<option value="' . $account->code . '">' . $account->name . ' - (' . $account->code . ')</option>';
            }

            if (count($glAccounts) > 0) {
                $glAccountsHtml = $options;
            } else {
                $glAccountsHtml = '<option value="">No GL Accounts found</option>';
            }

            return response()->json([
                'glAccounts' => $glAccountsHtml,
                'seletedname' => $select
            ]);
        } else {

            // $glAccounts = DB::table('acc_gl_accounts')
            //     // ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
            //     ->where('acc_gl_accounts.company', $input['company_code'])
            //     // ->where('acc_sub_gl_accounts.GROUP_ACC_BUDGETING', $input['group_account_code'])
            //     ->select('acc_gl_accounts.gl_acc_code as code', 'acc_gl_accounts.gl_acc as name')
            //     ->get();

            $glAccountsGroupAcc = DB::table('acc_gl_accounts as gl')
                ->where('gl.company', $input['company_code'])
                ->whereIn('gl.group_acc_is_bs', [301001, 301002])
                ->select('gl.gl_acc_code as code', 'gl.gl_acc as name')
                ->get();

            $glAccountsAssignHead = DB::table('acc_gl_accounts as gl')
                ->where('gl.company', $input['company_code'])
                ->where('gl.assign_head_acc', 5)
                ->select('gl.gl_acc_code as code', 'gl.gl_acc as name')
                ->get();

            $glAccounts = $glAccountsGroupAcc->merge($glAccountsAssignHead);

            $options = '<option value="" disable>--------- Select ---------</option>';
            foreach ($glAccounts as $account) {

                $options .= '<option value="' . $account->code . '">' . $account->name . '</option>';
            }

            if (count($glAccounts) > 0) {
                $glAccountsHtml = $options;
            }

            return response()->json([
                'glAccounts' => $glAccountsHtml
            ]);
        }
    }
    function filterByVendorId($item, $vendorId)
    {
        return $item['vendor_id'] == $vendorId;
    }
    public function submitRequestPurchaseOrder(Request $request)
    {
        // dd(1);
        // dd($request->all());    
        //    dd(Auth::user()->emp_id);
        try {


            DB::beginTransaction();
            if ($request->po_type == 'single') {
                // dd(2);

                $data = [
                    'id' => $request->po_no,
                    'po_no' => $request->po_no,
                    'company_code' => $request->assign_company,
                    'gl_acc_code' => $request->assign_gl,
                    'vendor_id' => $request->assign_vendor,
                    'po_date' => $request->input('date') ? Carbon::parse($request->input('date'))->format('Y-m-d') : null,
                    'created_by' => Auth::user()->emp_id,
                    // 'company_code' => $request->budget_status_by_total_cost,
                    'payment_terms' => $request->payment_terms,
                    'remarks' => $request->remarks,
                    'delivery_location' => $request->delivery_location
                    // 'description' => $request->description

                ];
                $id = DB::table('purchase_order')->insertGetId($data);
                // dd($data);

                $total_qty = 0;
                foreach ($request->items as $index => $item) {
                    $child_data[$index] = [
                        'po_id' => $id,
                        'po_date' => $request->input('date') ? Carbon::parse($request->input('date'))->format('Y-m-d') : null,
                        'item_code' => $item['items_code'],
                        'cs_no' => $item['cs_no'],

                        'loi_no' => $item['loi_no'],
                        'rfq_no' => $item['rfq_no'],
                        'department_id' => $item['department_code'],
                        'institute_id' => $item['institute_code'],
                        'faculty_id' => $item['faculty_code'],
                        'project_id' => $item['project_code'],
                        'unit_price' => $item['unit_price'],

                        'required_qty' => $item['total_qty'],
                        'item_specification' => $item['item_specification'],
                    ];
                    DB::table('request_for_quotation')->where('rfq_no', $item['rfq_no'])->update([
                        'status' => 'Inactive'
                    ]);
                    DB::table('purchase_comparative_statement')->where('cs_no', $item['cs_no'])->update([
                        'status' => 'Inactive'
                    ]);
                    $total_qty += $item['total_qty'];
                }
                foreach ($child_data as $index => $val) {

                    $child_data[$index]['discount'] = intval($request->items[$index]['discount']) / $total_qty;
                }
                DB::table('purchase_order_items')->insert($child_data);

            } else if ($request->po_type == 'multi') {
                $vendor = array_column($request->items, 'vendor_id');
                $uniqueVendor = array_unique($vendor);
                $count = intval($request->po_no);

                foreach ($uniqueVendor as $index => $value) {
                    $child_data = [];
                    // dd(intval($request->po_no) + $index + 1);


                    $vendorId = $value;

                    $filteredItems = array_filter($request->items, function ($item) use ($vendorId) {
                        return $this->filterByVendorId($item, $vendorId);
                    });
                    // $data['payment_terms'] = 
                    $paymentTerms = array_filter($filteredItems, function ($item) {
                        return isset($item['payment_terms']) && $item['payment_terms'] !== null;
                    });

                    // Get the payment terms from the filtered items
                    $paymentTermsArray = array_map(function ($item) {
                        return $item['payment_terms'];
                    }, $paymentTerms);

                    // If you want a unique value or just the first non-null payment term
                    $uniquePaymentTerms = array_unique($paymentTermsArray);
                    $firstPaymentTerm = !empty($uniquePaymentTerms) ? reset($uniquePaymentTerms) : null;

                    $data = [
                        'id' => $count,
                        'po_no' => $count,
                        'company_code' => $request->assign_company,
                        'gl_acc_code' => $request->assign_gl,
                        'vendor_id' => $value,
                        'po_date' => $request->input('date') ? Carbon::parse($request->input('date'))->format('Y-m-d') : null,
                        'created_by' => Auth::user()->emp_id,
                        'description' => $request->description,
                        'remarks' => $request->remarks,
                        'payment_terms' => $firstPaymentTerm,
                        'delivery_location' => $request->delivery_location
                    ];




                    $id = DB::table('purchase_order')->insertGetId($data);

                    $total_qty = 0;
                    foreach ($filteredItems as $key => $item) {
                        $child_data[$key] = [
                            'po_id' => $id,
                            'po_date' => $request->input('date') ? Carbon::parse($request->input('date'))->format('Y-m-d') : null,
                            'item_code' => $item['items_code'],
                            'cs_no' => $item['cs_no'],
                            'loi_no' => $item['loi_no'],
                            'rfq_no' => $item['rfq_no'],
                            'department_id' => $item['department_code'],
                            'institute_id' => $item['institute_code'],
                            'faculty_id' => $item['faculty_code'],
                            'project_id' => $item['project_code'],
                            'discount' => 0,

                            'unit_price' => $item['unit_price'],
                            'required_qty' => $item['total_qty'],
                            'item_specification' => $item['item_specification'],
                        ];
                        DB::table('request_for_quotation')->where('rfq_no', $item['rfq_no'])->update([
                            'status' => 'Inactive'
                        ]);
                        DB::table('purchase_comparative_statement')->where('cs_no', $item['cs_no'])->update([
                            'status' => 'Inactive'
                        ]);
                        $total_qty += $item['total_qty'];
                    }
                    foreach ($child_data as $index => $val) {

                        $child_data[$index]['discount'] = intval($filteredItems[$index]['discount']) / $total_qty;
                    }
                    // dd($child_data);
                    DB::table('purchase_order_items')->insert($child_data);

                    $count = $count + 1;
                }

                // dd($data);

            }
            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Successfully ' . $request->po_type . ' Vendor Purchase Order Created'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }


    public function PurchaseOrderPrint($id, $type)
    {
        // dd($type);
        if ($type == 'single') {
            $po = DB::table('purchase_order as po')
                ->select('po.*', 'i.vendor_company_name', 'i.address', 'i.office_phone_number', 'i.mobile_number', 'i.fax_number', 'c.company_name', 'sub.gl_acc', 'i.ntn_number', 'i.owner_cnic_number')
                ->where('po.po_no', $id)
                ->join('acc_vendor_profile as i', 'i.id', 'po.vendor_id')
                ->join('acc_gl_accounts as sub', 'sub.gl_acc_code', '=', 'po.gl_acc_code')
                ->join('acc_companies as c', 'c.company_code', 'po.company_code')
                ->get();
            foreach ($po as $key => $item) {
                $items = DB::table('purchase_order_items as poi')
                    ->join('acc_items as ai', 'ai.item_code', 'poi.item_code')
                    ->select('poi.*', 'ai.*')
                    ->where('poi.po_id', $item->id)
                    ->get();

                // Convert the $items collection to an array and assign it to a new property
                $po[$key]->items = $items->toArray();

            }

            //    dd($rfqv);
            $po[0]->emp_id = $po[0]->created_by;
            $po[0]->emp_name = DB::table('employees')->where('emp_id', $po[0]->emp_id)->pluck('emp_name')->first();
            // dd($po);

            $data = [
                'po' => $po[0]
            ];

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.templates.purchase_order', $data);

            return $pdf->stream('po.pdf');
        } else if ($type == 'multi') {
            $data = DB::table('purchase_order')
                ->join('purchase_order_items', 'purchase_order_items.po_id', '=', 'purchase_order.po_no')
                ->where('cs_no', $id)
                ->groupBy('purchase_order.po_no')
                ->select('purchase_order.po_no')
                ->get();

            $pdfMerger = PDFMerger::init();
            $pdf = [];

            foreach ($data as $index => $item) {
                $po = DB::table('purchase_order as po')
                    ->select('po.*', 'i.vendor_company_name', 'i.address', 'i.office_phone_number', 'i.mobile_number', 'i.fax_number', 'c.company_name', 'sub.gl_acc', 'i.ntn_number', 'i.owner_cnic_number')

                    ->where('po.po_no', $item->po_no)
                    ->join('acc_vendor_profile as i', 'i.id', 'po.vendor_id')
                    ->join('acc_gl_accounts as sub', 'sub.gl_acc_code', '=', 'po.gl_acc_code')
                    ->join('acc_companies as c', 'c.company_code', 'po.company_code')
                    ->get();

                foreach ($po as $key => $item) {
                    $items = DB::table('purchase_order_items as poi')
                        ->join('acc_items as ai', 'ai.item_code', 'poi.item_code')
                        ->select('poi.*', 'ai.*')
                        ->where('poi.po_id', $item->id)
                        ->get();

                    // Convert the $items collection to an array and assign it to a new property
                    $po[$key]->items = $items->toArray();
                }

                $po[0]->emp_id = $po[0]->created_by;
                $po[0]->emp_name = DB::table('employees')->where('emp_id', $po[0]->emp_id)->pluck('emp_name')->first();

                $data = [
                    'po' => $po[0]
                ];

                // Generate a unique filename based on the purchase order number
                $fileName = $item->po_no . '-po.pdf';

                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.templates.purchase_order', $data);
                $pdf->save(public_path('/purchase/order/' . $fileName));

                // Add the PDF to the merger
                $pdfMerger->addPDF(public_path('/purchase/order/' . $fileName));
            }

            // Merge the PDFs
            $pdfMerger->merge();

            // Save the merged PDF with a specific name
            $mergedFileName = time() . '-merged-po.pdf';
            $pdfMerger->save(public_path('purchase/order/' . $mergedFileName), "file");

            return response()->json(['path' => $mergedFileName, 'status' => true]);
        }

    }
    public function PurchaseOrderView($id)
    {
        $po = DB::table('purchase_order as po')
            ->select('po.*', 'i.vendor_company_name', 'c.company_name', 'sub.gl_acc')
            ->where('po.po_no', $id)
            ->join('acc_vendor_profile as i', 'i.id', 'po.vendor_id')
            ->join('acc_gl_accounts as sub', 'sub.gl_acc_code', '=', 'po.gl_acc_code')
            ->join('acc_companies as c', 'c.company_code', 'po.company_code')
            ->get();
        foreach ($po as $key => $item) {
            $items = DB::table('purchase_order_items as poi')
                ->join('acc_items as ai', 'ai.item_code', 'poi.item_code')
                ->join('acc_department as acc', 'acc.department_code', '=', 'poi.department_id')
                ->join('acc_institute as acci', 'acci.institute_code', '=', 'poi.institute_id')
                ->select('poi.*', 'ai.*', 'acc.*', 'acci.*')
                ->where('poi.po_id', $item->id)
                ->get();

            // Convert the $items collection to an array and assign it to a new property
            $po[$key]->items = $items->toArray();

        }

        //    dd($rfqv);
        $po[0]->emp_id = $po[0]->created_by;
        $po[0]->emp_name = DB::table('employees')->where('emp_id', $po[0]->emp_id)->pluck('emp_name')->first();
        // dd($po);

        $data = [
            'po' => $po[0]
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.templates.purchase_order_view', $data)->setPaper('A4', 'landscape');

        return $pdf->stream('po.pdf');
    }
}

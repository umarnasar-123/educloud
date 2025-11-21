<?php

namespace App\Http\Controllers;

use Exception;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\LetterOfIndent;
use App\Models\RequestForPurchase;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Accounts\Finance\FinancialYear;
use Webklex\PDFMerger\Facades\PDFMergerFacade;
use Maatwebsite\Excel\Concerns\ToArray;
use App\Helpers\NotificationHelper;
class WebWarehouseAddProductStockController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */



    public function index(Request $request)
    {
        $r_comp_code = null;

        $latestBudgetYear = DB::table('acc_financial_year')
            ->where('status', 'Active')
            ->orderByDesc('id')
            ->skip(1)
            ->first();

        $column = DB::table('acc_voucher')->where('slug', 'LETTER_OF_INDENT')->first();

        $loi_no = DB::table('letter_of_indent')->max('loi_no');
        $loi_no = $loi_no + 1;
        // dd($loi_no);

        $loi_id = DB::table('letter_of_indent')->max('id');

        if ($loi_id == null) {
            $loi_id = 1;
        } else {
            $loi_id = $loi_id + 1;
        }

        $ums_institute = DB::table('employees')->where('emp_id', Auth::user()->emp_id)->pluck('ums_institute')->first();

        $projects = DB::table('acc_institute')->select('*')->get();
        if (Auth::user()->emp_id == 1006192 || Auth::user()->emp_id == 1004891 || Auth::user()->emp_id == 1006263 || Auth::user()->emp_id == 1005870 || Auth::user()->emp_id == 10614 || Auth::user()->emp_id == 1005152) {
            $institutes = DB::table('acc_institute')->select('*')->get();
            $companies = DB::table('acc_companies')->select('*')->get();
        } else {
            $institutes = DB::table('acc_institute')->where('institute_code', $ums_institute)->select('*')->get();
            $companies = DB::table('acc_companies')->where('company_code', $institutes[0]->company_code)->select('*')->get();
        }

        //   dd($companies);
        $dept = DB::table('acc_department')->select('*')->get();

        $faculties = DB::table('acc_faculties')->select('*')->get();
        $gl_acc = DB::table('acc_gl_accounts')->select('*')->get();

        $col = $column->columns;
        $column_permission = json_decode($col);

        return view(
            'accounts.finance.purchase_management_system.letter_of_indent.create',
            compact(
                'companies',
                'gl_acc',
                'projects',
                'institutes',
                'faculties',
                'dept',
                'r_comp_code',
                'latestBudgetYear',
                'column_permission',
                'loi_no',
                'loi_id'
            )
        );
    }
    public function get_institutebyproject_dropdown(Request $request)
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

    public function get_deptbyfaculty_dropdown(Request $request)
    {
        $input = $request->all();

        $dept = DB::table('acc_department')->where('faculty_code', $input['f_code'])->get();

        $dept_dropdown = '';
        $dept_dropdown .= '<option value="">--------- Select ---------</option>';
        foreach ($dept as $row) {
            $dept_dropdown .= '<option value="' . $row->department_code . '">' . $row->department_name . '</option>';
        }

        return response()->json([
            'dept' => $dept_dropdown
        ]);
    }


    public function get_facultybyinstitute_dropdown(Request $request)
    {
        $input = $request->all();

        $faculty = DB::table('acc_institute')->where('institute_code', $input['institute_code'])->first();

        if ($faculty) {
            $faculty_dropdown = '<option value="' . $faculty->faculty_code . '">' . $faculty->faculty_name . ' - (' . $faculty->faculty_code . ')</option>';
        } else {
            $faculty_dropdown = '<option value="">No Faculty Found</option>';
        }

        return response()->json([
            'faculty' => $faculty_dropdown
        ]);
    }

    public function getGroupAccountsByCompany(Request $request)
    {
        $input = $request->all();
        $data = '';
        $selected = '';
        if (isset($input['loi_no'])) {
            $data = DB::table('letter_of_indent')
                ->where('loi_no', $input['loi_no'])
                ->select('group_acc_id')
                ->get();

            $groupAccounts = DB::table('acc_budget_group_accounts')
                ->where('COMPANY', $input['company_code'])
                ->get();

            $groupAccountsDropdown = '<option value="">Select Group Account</option>';
            foreach ($groupAccounts as $account) {
                if ($data[0]->group_acc_id == $account->budget_group_acc_code) {
                    $selected = $account->budget_group_acc;
                    $groupAccountsDropdown .= '<option value="' . $account->budget_group_acc_code . '" selected >' . $account->budget_group_acc . ' - (' . $account->budget_group_acc_code . ')</option>';
                }
                $groupAccountsDropdown .= '<option value="' . $account->budget_group_acc_code . '" >' . $account->budget_group_acc . ' - (' . $account->budget_group_acc_code . ')</option>';
            }
            return response()->json([
                'groupAccounts' => $groupAccountsDropdown,
                'seletedvalue' => $selected
            ]);
        } else {
            $groupAccounts = DB::table('acc_budget_group_accounts')
                ->where('COMPANY', $input['company_code'])
                ->get();

            $groupAccountsDropdown = '<option value="">Select Group Account</option>';
            foreach ($groupAccounts as $account) {

                $groupAccountsDropdown .= '<option value="' . $account->budget_group_acc_code . '" >' . $account->budget_group_acc . ' - (' . $account->budget_group_acc_code . ')</option>';
            }
            return response()->json([
                'groupAccounts' => $groupAccountsDropdown
            ]);
        }
    }

    public function getDetailExpenseAccounts(Request $request)
    {
        $input = $request->all();
        $data = '';
        $glAccountsHtml = '';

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

            $options = '<option value="" disabled selected>--------- Select GL Account ---------</option>';
            foreach ($glAccounts as $account) {
                $selected = (!empty($data) && $data[0]->gl_acc_id == $account->code) ? 'selected' : '';
                $options .= '<option value="' . $account->code . '" ' . $selected . '>' . $account->name . ' - (' . $account->code . ')</option>';
            }

            $glAccountsHtml = $options;

            return response()->json([
                'glAccounts' => $glAccountsHtml,
            ]);

        } else {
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

            $options = '<option value="" disabled selected>--------- Select GL Account ---------</option>';
            foreach ($glAccounts as $account) {
                $options .= '<option value="' . $account->code . '">' . $account->name . ' - (' . $account->code . ')</option>';
            }

            $glAccountsHtml = $options;

            return response()->json([
                'glAccounts' => $glAccountsHtml
            ]);
        }
    }

    public function getItemsByGroupAccCode(Request $request)
    {
        $input = $request->all();

        if (isset($input['item_for_loi'])) {
            $items = DB::table('acc_items as item')
                ->join('acc_sub_gl_accounts as sub_gl', 'item.SUB_GL_ACC_CODE', '=', 'sub_gl.SUB_GL_ACC_CODE')
                ->where('sub_gl.gl_acc', $input['gl_acc_code'])
                ->where('item.inventory_flag', 'Y')
                ->select('item.item_code', 'item.item', 'sub_gl.gl_acc', 'item.measurement_of_unit_code')
                ->get();

            $suggestions = $items->pluck('item')->toArray();
            $itemCode = $items->pluck('item_code')->toArray();
            $itemDetails = $items->toArray();
            $itemDropdown = '<option value="">--------- Select ---------</option>';
            foreach ($items as $item) {
                $itemDropdown .= '<option value="' . $item->item_code . '">' . $item->item . '</option>';
            }

            if (count($items) > 0) {
                $itemDropdown = $itemDropdown;
            } else {
                $itemDropdown = '<option value="">No Item found</option>';
            }
            // dd($itemDropdown);
            return response()->json([
                'suggestions' => $suggestions,
                'itemCode' => $itemCode,
                'itemDetails' => $itemDetails,
                'item_dropdown' => $itemDropdown
            ]);
        } else {
            $items = DB::table('acc_items')
                ->join('acc_sub_gl_accounts', 'acc_items.SUB_GL_ACC_CODE', '=', 'acc_sub_gl_accounts.SUB_GL_ACC_CODE')
                ->join('acc_budget_group_accounts', 'acc_sub_gl_accounts.GROUP_ACC_BUDGETING', '=', 'acc_budget_group_accounts.budget_group_acc_code')
                ->where('acc_budget_group_accounts.budget_group_acc_code', $input['group_acc_code'])
                ->where('acc_items.inventory_flag', 'Y')

                ->select('acc_items.item_code', 'acc_items.item', 'acc_items.measurement_of_unit_code')
                ->get();

            // $suggestions = $items->pluck('item')->toArray();
            // $itemCode = $items->pluck('item_code')->toArray();
            $itemDetails = $items->toArray();
            $itemDropdown = '';
            $itemDropdown = '<option value="">--------- Select ---------</option>';
            foreach ($items as $item) {
                $itemDropdown .= '<option value="' . $item->item_code . '">' . $item->item . '</option>';
            }

            if (count($items) > 0) {
                $itemDropdown = $itemDropdown;
            } else {
                $itemDropdown = '<option value="">No Item found</option>';
            }
            // dd($itemDropdown);
            return response()->json([
                'itemDropdown' => $itemDropdown,
                'itemDetails' => $itemDetails
            ]);
        }
    }


    public function getMeasurementUnitCode(Request $request)
    {
        $input = $request->all();

        $measurementUnitCode = DB::table('acc_items')
            ->where('item', $input['selectedItem'])
            ->value('measurement_of_unit_code');

        $measurementUnit = DB::table('acc_measurement_of_unit')
            ->where('measurement_of_unit_code', $measurementUnitCode)
            ->value('measurement_of_unit');
        return response()->json([
            'measurement_of_unit_code' => $measurementUnitCode,
            'measurement_of_unit' => $measurementUnit
        ]);
    }

    public function getApprovalStatus()
    {
        $appvl_stuts = DB::table('acc_approval_status')->orderBy('id', 'ASC')->get();
        $options = '<option value="" selected>---- Select ----</option>';

        foreach ($appvl_stuts as $key => $val) {
            $options .= '<option value="' . $val->approval_status_code . '">' . $val->approval_status . ' -(' . $val->approval_status_code . ')</option>';
        }
        return response()->json($options);
    }

    public function append_row_letter_ofIndent(Request $request)
    {
        $add = '';
        $randnumber = rand() . time();
        $input = $request->all();

        // $items = DB::table('acc_items')
        //     ->join('acc_sub_gl_accounts', 'acc_items.SUB_GL_ACC_CODE', '=', 'acc_sub_gl_accounts.SUB_GL_ACC_CODE')
        //     ->join('acc_budget_group_accounts', 'acc_sub_gl_accounts.GROUP_ACC_BUDGETING', '=', 'acc_budget_group_accounts.budget_group_acc_code')
        //     ->where('acc_budget_group_accounts.budget_group_acc_code', $input['group_acc_code'])
        //     ->select('acc_items.item_code', 'acc_items.item', 'acc_items.measurement_of_unit_code')
        //     ->get();

        $items = DB::table('acc_items as item')
            ->join('acc_sub_gl_accounts as sub_gl', 'item.SUB_GL_ACC_CODE', '=', 'sub_gl.SUB_GL_ACC_CODE')
            ->where('sub_gl.gl_acc', $input['gl_acc_code'])
            ->select('item.item_code', 'item.item', 'sub_gl.gl_acc', 'item.measurement_of_unit_code')
            ->get();

        $suggestions = $items->pluck('item')->toArray();
        $itemDetails = $items->toArray();
        $itemDropdown = '';
        // $itemDropdown = '<option value="">First Select the Expense Account</option>';
        foreach ($items as $item) {
            $itemDropdown .= '<option value="' . $item->item_code . '">' . $item->item . '</option>';
        }

        if (count($items) > 0) {
            $itemDropdown = $itemDropdown;
        } else {
            $itemDropdown = '<option value="" selected>No Item found</option>';
        }


        // $appvl_stuts = DB::table('acc_approval_status')->orderBy('id', 'ASC')->get();
        // $options = '<option value="" selected>---- Select ----</option>';

        // foreach ($appvl_stuts as $key => $val) {
        //     $options .= '<option value="' . $val->approval_status_code . '">' . $val->approval_status . ' -(' . $val->approval_status_code . ')</option>';
        // }

        $dept = DB::table('acc_department')->where('faculty_code', $input['f_code'])->get();

        $dept_dropdown = '';
        // $dept_dropdown .= '<option value="">First Select the Institute</option>';
        foreach ($dept as $row) {
            $dept_dropdown .= '<option value="' . $row->department_code . '">' . $row->department_name . '</option>';
        }


        $add .= '<tr>';
        $add .= '<td style="text-align:center;padding: 18px;">';
        $add .= '<input type="checkbox" class="deleteRowbyCheckbox submitted">';
        $add .= '</td>';
        $add .= '<td align="center" id ="dpt_td">';
        $add .= '<select class="form-select submitted custom-select select2 dept" id="dpt_lst' . $randnumber . '" style="text-align:center;display: table !important;" name="product[' . $randnumber . '][department_id]">';
        $add .= '<option value="">--------- Select ---------</option>';
        $add .= $dept_dropdown;
        $add .= '</select>';
        $add .= '</td>';
        $add .= '<td align="center">';
        $add .= '<select class="form-select custom-select select2 searchInput item_input submitted"style="text-align:center;" id="searchInput' . $randnumber . '" name="product[' . $randnumber . '][item_code]">';
        $add .= '<option value="">--------- Select ---------</option>';
        $add .= $itemDropdown;
        $add .= '</select><br>';
        $add .= '<input type="hidden" name="product[' . $randnumber . '][item]" id="itemName' . $randnumber . '" >';
        $add .= '</td>';
        // $add .= '<td align="center" style="display: none;" id="fixed_assets_td">';
        // $add .= '<input type="text" name="product[' . $randnumber . '][fixed_assets_tag_no]" class="expened-text submitted">';
        // $add .= '</td>';
        // $add .= '<td align="center">';
        // $add .= '<input type="file" name="product[' . $randnumber . '][item_image]" class="expened-text submitted">';
        // $add .= '</td>';
        $add .= '<td align="center">';
        $add .= '<input type="text" name="product[' . $randnumber . '][measurement_of_unit_code]" readonly id="measurementUnitCode' . $randnumber . '" class="expened-text submitted">';
        $add .= '</td>';
        $add .= '<td align="center" style="text-align: -webkit-center;">';
        $add .= '<div class="quantity">';
        $add .= '<input type="number" class="input-box submitted input1" name="product[' . $randnumber . '][required_qty]" id="input1' . $randnumber . '" inputattr="' . $randnumber . '" min="1" max="1000">';
        $add .= '</div>';
        $add .= '</td>';
        // $add .= '<td align="center">';
        // $add .= '<div class="quantity">';
        // $add .= '<input type="number" class="input-box input2 submitted" name="product[' . $randnumber . '][qty_available_in_store]" style="width: 100px !important" id="input2' . $randnumber . '" inputattr="' . $randnumber . '" min="1" max="1000">';
        // $add .= '</div>';
        // $add .= '</td>';
        // $add .= '<td align="center">';
        // $add .= '<div class="quantity">';
        // $add .= '<input type="number" id="result' . $randnumber . '" name="product[' . $randnumber . '][required_qty]" style="width: 100px !important" class="input-box input7 submitted" min="1" max="1000" readonly>';
        // $add .= '</div>';
        // $add .= '</td>';
        $add .= '<td align="center">';
        $add .= '<input type="text" name="product[' . $randnumber . '][brand]" class="expened-text submitted">';
        $add .= '</td>';
        $add .= '<td align="center">';
        $add .= '<input type="text" name="product[' . $randnumber . '][item_specification]" class="expened-text submitted">';
        $add .= '</td>';
        // $add .= '<td align="center">';
        // $add .= '<input type="number" name="product[' . $randnumber . '][price_of_last_item_purchased]" class="expened-text submitted input3" id="input3' . $randnumber . '" inputattr="' . $randnumber . '">';
        // $add .= '</td>';
        // $add .= '<td align="center">';
        // $add .= '<input type="number" name="product[' . $randnumber . '][total_cost_by_last_item_purchased]" class="expened-text submitted input4" inputattr="' . $randnumber . '" readonly id="input4' . $randnumber . '">';
        // $add .= '</td>';
        // $add .= '<td align="center">';
        // $add .= '<input type="number" name="product[' . $randnumber . '][budget_available]" class="expened-text submitted input5" inputattr="' . $randnumber . '" id="input5' . $randnumber . '">';
        // $add .= '</td>';
        // $add .= '<td align="center" id="budget_status_td" >';
        // $add .= '<input type="text" name="product[' . $randnumber . '][budget_status_by_item]" class="expened-text submitted" inputattr="' . $randnumber . '" readonly id="input6' . $randnumber . '">';
        // $add .= '</td>';
        // $add .= '<td align="center">';
        // $add .= '<div class="checkbox-wrapper">';
        // $add .= '<input type="checkbox" name="product[' . $randnumber . '][verification_by_store]" class="row-checkbox submitted">';
        // $add .= '</div>';
        // $add .= '</td>';
        // $add .= '<td align="center">';
        // $add .= '<select name="product[' . $randnumber . '][admin_approval_status_code]" id="appvl_code" class="form-select submitted custom-select aprovl_code" style="text-align: center">';
        // $add .= $options;
        // $add .= '</select>';
        // $add .= '</td>';
        // $add .= '<td align="center">';
        // $add .= '<input type="text" name="product[' . $randnumber . '][reject_reason]" class="expened-text submitted reject-reason" id="lastInputField">';
        // $add .= '</td>';
        $add .= '</tr>';

        return response()->json([
            'append_row' => $add,
            'itemDetails' => $itemDetails,
            'randnumber' => $randnumber,
            'suggestions' => $suggestions,
            'random_number' => rand() // Generating a random number
        ]);
    }

    public function letterOfIndentListing_remarks()
    {
        if (Auth::user()->emp_id == 1005870 || Auth::user()->emp_id == 1005152) {
            $loiDataList = DB::table('letter_of_indent as loi')
                ->join('acc_companies as acc_comp', 'loi.company_code', '=', 'acc_comp.company_code')
                ->join('acc_financial_year as acc_fy', 'loi.budget_year', '=', 'acc_fy.financial_year_code')

                // ->join('acc_operating_units as acc_op', 'loi.project_id', '=', 'acc_op.project_code')
                ->join('acc_institute as acc_inst', 'loi.institute_id', '=', 'acc_inst.institute_code')
                // ->join('acc_faculties as acc_fac', 'loi.faculty_id', '=', 'acc_fac.faculty_code')
                // ->join('acc_budget_group_accounts as acc_bgt', 'loi.group_acc_id', '=', 'acc_bgt.budget_group_acc_code')
                ->leftJoin('acc_gl_accounts as acc_gl', 'loi.gl_acc_id', '=', 'acc_gl.gl_acc_code')
                ->select(
                    'acc_comp.company_name',
                    'acc_fy.financial_year as year_name',
                    // 'acc_op.project_name',
                    'acc_inst.institute_name',
                    'acc_inst.project_code',
                    'acc_inst.project_name',
                    'acc_inst.faculty_code',
                    'acc_inst.faculty_name',
                    // 'acc_fac.faculty_name',
                    // 'acc_bgt.budget_group_acc as budget_name',
                    'acc_gl.gl_acc as gl_name',
                    'loi.*'
                )
                ->whereNotNull('loi.assign_id')
                ->orWhereNotNull('loi.remarks_by')
                ->orderBy('loi.id', 'DESC')
                ->get();

        } else {

            $loiDataList = DB::table('letter_of_indent as loi')
                ->join('acc_companies as acc_comp', 'loi.company_code', '=', 'acc_comp.company_code')
                ->join('acc_financial_year as acc_fy', 'loi.budget_year', '=', 'acc_fy.financial_year_code')

                // ->join('acc_operating_units as acc_op', 'loi.project_id', '=', 'acc_op.project_code')
                ->join('acc_institute as acc_inst', 'loi.institute_id', '=', 'acc_inst.institute_code')
                // ->join('acc_faculties as acc_fac', 'loi.faculty_id', '=', 'acc_fac.faculty_code')
                // ->join('acc_budget_group_accounts as acc_bgt', 'loi.group_acc_id', '=', 'acc_bgt.budget_group_acc_code')
                ->leftJoin('acc_gl_accounts as acc_gl', 'loi.gl_acc_id', '=', 'acc_gl.gl_acc_code')
                ->select(
                    'acc_comp.company_name',
                    'acc_fy.financial_year as year_name',
                    // 'acc_op.project_name',
                    'acc_inst.institute_name',
                    'acc_inst.project_code',
                    'acc_inst.project_name',
                    'acc_inst.faculty_code',
                    'acc_inst.faculty_name',
                    // 'acc_fac.faculty_name',
                    // 'acc_bgt.budget_group_acc as budget_name',
                    'acc_gl.gl_acc as gl_name',
                    'loi.*'
                )
                ->where('loi.assign_id', Auth::user()->emp_id)
                ->orWhere('loi.remarks_by', Auth::user()->emp_id)
                ->orderBy('loi.id', 'DESC')
                ->get();
        }

        // dd($loiDataList);

        return view('accounts.finance.purchase_management_system.letter_of_indent.listing_remarks', compact('loiDataList'));
    }
    public function letterOfIndentListing()
    {
        if (Auth::user()->emp_id == 1005870 || Auth::user()->emp_id == 1005152) {

            $loiDataList = DB::table('letter_of_indent as loi')
                ->leftJoin('signing_form', 'signing_form.form_no', '=', 'loi.loi_no')
                ->leftJoin('acc_companies as acc_comp', 'loi.company_code', '=', 'acc_comp.company_code')
                ->leftJoin('acc_financial_year as acc_fy', 'loi.budget_year', '=', 'acc_fy.financial_year_code')
                ->leftJoin('acc_institute as acc_inst', 'loi.institute_id', '=', 'acc_inst.institute_code')
                ->leftJoin('employees as revert_emp', 'revert_emp.emp_id', '=', 'loi.admin_revert_by')
                ->leftJoin('employees as hod_emp', 'hod_emp.emp_id', '=', 'loi.hod_approval_by')
                ->leftJoin('acc_gl_accounts as acc_gl', 'loi.gl_acc_id', '=', 'acc_gl.gl_acc_code')
                // ->leftJoin('purchase_order_items as poi', 'poi.loi_no', '=', 'loi.loi_no') // Join with purchase_order_items to check purchase status
                ->select(
                    'acc_comp.company_name',
                    'acc_fy.financial_year as year_name',
                    'acc_inst.institute_name',
                    'acc_inst.project_code',
                    'acc_inst.project_name',
                    'acc_inst.faculty_code',
                    'acc_inst.faculty_name',
                    'signing_form.status as hod_approval',
                    'signing_form.form_type as form_type',
                    'revert_emp.emp_name as revert_emp_name',
                    'hod_emp.emp_name as hod_emp_name',
                    'acc_gl.gl_acc as gl_name',
                    'loi.*',
                    // DB::raw("CASE WHEN loi.indent_close_remarks IS NOT NULL THEN 'Closed' ELSE '' END as closed_status"),
                    // DB::raw("CASE WHEN poi.loi_no IS NOT NULL THEN 'Purchased' ELSE '' END as indent_status") // Check if loi_no exists in purchase_order_items
                )
                // ->where('loi.created_by', Auth::user()->emp_id)
                ->where('signing_form.form_type', 'loi')
                ->orderBy('loi.id', 'DESC')
                ->get();

        } else {

            $loiDataList = DB::table('letter_of_indent as loi')
                ->leftJoin('signing_form', 'signing_form.form_no', '=', 'loi.loi_no')
                ->leftJoin('acc_companies as acc_comp', 'loi.company_code', '=', 'acc_comp.company_code')
                ->leftJoin('acc_financial_year as acc_fy', 'loi.budget_year', '=', 'acc_fy.financial_year_code')
                ->leftJoin('acc_institute as acc_inst', 'loi.institute_id', '=', 'acc_inst.institute_code')
                ->leftJoin('employees as revert_emp', 'revert_emp.emp_id', '=', 'loi.admin_revert_by')
                ->leftJoin('employees as hod_emp', 'hod_emp.emp_id', '=', 'loi.hod_approval_by')
                ->leftJoin('acc_gl_accounts as acc_gl', 'loi.gl_acc_id', '=', 'acc_gl.gl_acc_code')
                // ->leftJoin('purchase_order_items as poi', 'poi.loi_no', '=', 'loi.loi_no') // Join with purchase_order_items to check purchase status
                ->select(
                    'acc_comp.company_name',
                    'acc_fy.financial_year as year_name',
                    'acc_inst.institute_name',
                    'acc_inst.project_code',
                    'acc_inst.project_name',
                    'acc_inst.faculty_code',
                    'acc_inst.faculty_name',
                    'signing_form.status as hod_approval',
                    'signing_form.form_type as form_type',
                    'revert_emp.emp_name as revert_emp_name',
                    'hod_emp.emp_name as hod_emp_name',
                    'acc_gl.gl_acc as gl_name',
                    'loi.*',
                    // DB::raw("CASE WHEN loi.indent_close_remarks IS NOT NULL THEN 'Closed' ELSE '' END as closed_status"),
                    // DB::raw("CASE WHEN poi.loi_no IS NOT NULL THEN 'Purchased' ELSE '' END as indent_status") // Check if loi_no exists in purchase_order_items
                )
                ->where('loi.created_by', Auth::user()->emp_id)
                ->where('signing_form.form_type', 'loi')
                ->orderBy('loi.id', 'DESC')
                ->get();
        }



        // dd($loiDataList);

        return view('accounts.finance.purchase_management_system.letter_of_indent.listing', compact('loiDataList'));
    }

    public function tracking(Request $request)
    {
        // dd($request->all());
        $lois = DB::table('letter_of_indent as loi')
            ->leftJoin('request_for_purchase_loi as loip', 'loip.loi_no', '=', 'loi.loi_no')
            ->leftJoin('acc_store_requisition as sr', 'sr.loi_no', '=', 'loi.loi_no')
            ->leftJoin('request_for_purchase as pr', 'pr.id', '=', 'loip.ref_id')
            ->leftJoin('request_for_quotation_item as rfqi', 'rfqi.rfp_no', '=', 'pr.rfp_no')
            ->leftJoin('request_for_quotation as rfq', 'rfq.id', '=', 'rfqi.rfq_id')
            ->leftJoin('purchase_comparative_statement as cs', 'cs.rfq_no', '=', 'rfq.rfq_no')
            ->leftJoin('purchase_order_items as poi', 'poi.cs_no', '=', 'cs.cs_no')
            ->leftJoin('purchase_order po', 'poi.po_id', '=', 'po.id')
            ->leftJoin('goods_received_note_voucher as grnv', 'grnv.po_no', '=', 'po.po_no')
            ->leftJoin('goods_received_note grn', 'grn.id', '=', 'grnv.grn_id')
            ->leftJoin('signing_form sf', 'sf.form_no', '=', 'loi.loi_no')
            ->where('loi.loi_no', $request->loi)
            ->select('loi.loi_no', 'loi.admin_approval', 'sf.status as hod_approval', 'loi.updated_at', 'pr.rfp_no', 'cs.cs_no', 'rfq.rfq_no', 'po.po_no', 'sr.sr_no', 'grn.grn_no')
            ->distinct()
            ->first();

        if (!$lois) {
            return response()->json([
                'status' => false,
                'message' => 'No LOI record found'
            ]);
        }

        // Initialize message
        $message = '';
        // Purchase Process Status Conditions

        switch (true) {
            case isset($lois->grn_no):
                $message = 'Parcel has been received. Please contact the store department.';
                break;
            case isset($lois->po_no):
                $message = 'Purchase Order has been prepared. Kindly contact the purchase department.';
                break;
            case isset($lois->cs_no):
                $message = 'Comparative Statement has been prepared. Awaiting authorization signature.';
                break;
            case isset($lois->rfq_no):
                $message = 'Vendor has been sent a quotation request. Kindly contact the purchase department.';
                break;
            case isset($lois->rfp_no):
                $message = 'RFP prepared and sent to Purchase Dept. for RFQ processing.';
                break;
        }

        if ($lois->admin_approval === 'Rejected' && $lois->hod_approval === 'approved') {
            $message = 'Your LOI has been rejected by Admin.';
        } elseif ($lois->admin_approval === 'Reverted') {
            $adminRevert = DB::table('letter_of_indent')
                ->where('loi_no', $lois->loi_no)
                ->value('admin_revert_reason');

            $message = "<strong>LOI is reverted by Admin with remarks:</strong> {$adminRevert}.";
        } elseif ($lois->admin_approval === 'Pending') {
            $message = 'Your LOI is pending Admin approval.';
        } elseif ($lois->admin_approval === 'Approved' && empty($lois->rfp_no)) {
            $message = 'Your LOI is pending in store for RFP (Request For Purchase).';
        } elseif ($lois->admin_approval === 'Wait' && $lois->hod_approval === 'pending') {
            $message = 'Your LOI is at HOD level for approval.';
        } elseif ($lois->hod_approval === 'approved' && $lois->admin_approval === 'Pending') {
            $message = 'Your LOI is pending Admin approval.';
        } elseif ($lois->hod_approval === 'reject') {
            $message = 'Your LOI has been rejected by your HOD.';
        }
        return response()->json([
            'status' => true,
            'data' => $lois,
            'message' => $message
        ]);
    }

    public function trackingofloi()
    {
        return view('accounts.finance.purchase_management_system.letter_of_indent.trackingofloi');
    }
    public function trackLoi(Request $request)
    {
        $loiNo = $request->input('loi_no');
        $list = DB::select("WITH rfp_details AS (
    SELECT
        rfp_loi.loi_no,
        COUNT(rfp.id) AS RFP_Item_Count,
        MAX(rfp.rfp_no) AS RFP_No,
        MAX(rfp.status) AS RFP_Form_Status,
        MAX(rfp.POSTING_DATE) AS Rfp_Posting_Date
    FROM
        request_for_purchase_loi rfp_loi
    LEFT JOIN
        request_for_purchase rfp ON rfp_loi.ref_id = rfp.id
    GROUP BY
        rfp_loi.loi_no
),
rfp_requisition_details AS (
    SELECT
        sr.rfp_no,
        CASE
            WHEN COUNT(sr.rfp_no) > 0 THEN 'Created'
            ELSE 'Not Created'
        END AS Rfp_SR_Status,
        MAX(sr.sr_no) AS RFP_SR_NO
    FROM
        acc_store_requisition sr
    WHERE
        sr.type = 'RFP'
    GROUP BY
        sr.rfp_no
),
rfq_details AS (
    SELECT
        rfp.rfp_no,
        COUNT(rfq.id) AS RFQ_Item_Count,
        MAX(rfq.rfq_no) AS RFQ_No,
        MAX(rfq.created_at) AS RFQ_Posting_Date,
        MAX(rfq.status) AS RFQ_Status
    FROM
        request_for_quotation_item rfq_item
    LEFT JOIN
        request_for_quotation rfq ON rfq_item.rfq_id = rfq.id
    LEFT JOIN
        request_for_purchase rfp ON rfq_item.rfp_no = rfp.rfp_no
    GROUP BY
        rfp.rfp_no
),
rfq_vendor_details AS (
    SELECT
        rfq.rfq_no,
        CASE
            WHEN COUNT(rfqv.rfq_no) > 0 THEN 'Created'
            ELSE 'Not Created'
        END AS Rfqv_Status,
        COUNT(rfqv.rfqv_no) AS RFQV_No_Count,
        LISTAGG(rfqv.status, ', ') WITHIN GROUP (ORDER BY rfqv.rfqv_no) AS Rfqv_form_status,
        LISTAGG(rfqv.vendor_id, ', ') WITHIN GROUP (ORDER BY rfqv.rfqv_no) AS Quotation_To_Vendor,
        LISTAGG(rfqv.REQUEST_DATE, ', ') WITHIN GROUP (ORDER BY rfqv.rfqv_no) AS RFQV_Posting_Date,
        LISTAGG(rfqv.rfqv_no, ', ') WITHIN GROUP (ORDER BY rfqv.rfqv_no) AS RFQV_No
    FROM
        request_for_quotation_by_vendor rfqv
    LEFT JOIN
        request_for_quotation rfq ON rfq.rfq_no = rfqv.rfq_no
    GROUP BY
        rfq.rfq_no
),
cs_details AS (
    SELECT *
    FROM (
        SELECT 
            pcs.rfq_no,
            'Created' AS Cs_Status,
            pcs.cs_no AS Cs_No,
            pcs.created_at AS CS_Posting_Date,
            pcs.created_by AS CS_Prepared_By,
            pcs.status AS Cs_form_status,
            pcs.compare_type AS Compare_Type,
            pcs_vendors.vendor_id AS Cs_Approved_Vendor,
            pcs_vendors.rfqv_id AS Approved_RFQV_No,
            ROW_NUMBER() OVER (PARTITION BY pcs.rfq_no ORDER BY pcs.created_at DESC) AS rn
        FROM
            purchase_comparative_statement pcs
        LEFT JOIN
            purchase_comparative_statement_vendors pcs_vendors ON pcs.id = pcs_vendors.cs_id
        WHERE
            pcs_vendors.cs_status = 'approved'
    ) WHERE rn = 1
)
SELECT
    sf.form_no AS LOI_Number,
    loi.created_at AS LOI_Posting_date,
    COUNT(lp.loi_id) AS Item_Count,
    sf.status AS HOD_Approval_Status,
    sf.remarks AS HOD_Approval_remarks,

    sf.updated_at AS HOD_Approval_Date,
    sf.sign_by AS HOD_ID,
    loi.admin_approval AS Admin_Approval_Status,
    loi.faculty_id AS faculty_id,
    lp.updated_at AS Admin_Approval_Date,
    SUM(CASE WHEN lp.admin_approval_status_code = 'APPD' THEN 1 ELSE 0 END) AS Approved_Item_Count,
    CASE
        WHEN COUNT(sr.loi_no) > 0 THEN 'Created'
        ELSE 'Not Created'
    END AS Loi_Sr_Status,
    MAX(sr.sr_no) AS SR_NO,
    CASE
        WHEN rfp_details.RFP_No IS NOT NULL THEN 'Created'
        ELSE 'Not Created'
    END AS Rfp_Status,
    rfp_details.RFP_No,
    rfp_details.Rfp_Posting_Date,
    rfp_details.RFP_Form_Status,
    COALESCE(rfp_details.RFP_Item_Count, 0) AS RFP_Item_Count,
    COALESCE(rfp_requisition_details.Rfp_SR_Status, 'Not Created') AS Rfp_SR_Status,
    rfp_requisition_details.RFP_SR_NO,
    CASE
        WHEN rfp_details.RFP_No IS NOT NULL AND rfq_details.RFQ_No IS NOT NULL THEN 'Created'
        ELSE 'Not Created'
    END AS Rfq_Status,
    rfq_details.RFQ_No,
    rfq_details.RFQ_Posting_Date,
    rfq_details.RFQ_Status AS rfq_form_status,
    COALESCE(rfq_details.RFQ_Item_Count, 0) AS RFQ_Item_Count,
    COALESCE(rfq_vendor_details.Rfqv_Status, 'Not Created') AS Rfqv_Status,
    rfq_vendor_details.RFQV_No_Count,
    rfq_vendor_details.RFQV_No,
    rfq_vendor_details.RFQV_Posting_Date,
    rfq_vendor_details.Quotation_To_Vendor,
    rfq_vendor_details.Rfqv_form_status,
    COALESCE(cs_details.Cs_Status, 'Not Created') AS Cs_Status,
    cs_details.Cs_No,
    cs_details.CS_Posting_Date,
    cs_details.Cs_form_status AS Cs_Form_Status,
    cs_details.Compare_Type,
    cs_details.Cs_Approved_Vendor,
    cs_details.Approved_RFQV_No,
    cs_details.CS_Prepared_By,
    CASE
        WHEN cs_details.Cs_Status = 'Created' THEN
            (SELECT LISTAGG(step.status, ', ') WITHIN GROUP (ORDER BY step.step) 
             FROM signing_form step
             WHERE step.form_type = 'cs'
               AND step.form_no = cs_details.Cs_No)
        ELSE NULL
    END AS Approval_Steps,
    CASE
        WHEN cs_details.Cs_Status = 'Created' THEN
            (SELECT LISTAGG(step.remarks, '|') WITHIN GROUP (ORDER BY step.step) 
             FROM signing_form step
             WHERE step.form_type = 'cs'
               AND step.form_no = cs_details.Cs_No)
        ELSE NULL
    END AS Approval_remarks,
    CASE
        WHEN cs_details.Cs_Status = 'Created' THEN
            (SELECT LISTAGG(step.updated_at, ', ') WITHIN GROUP (ORDER BY step.step) 
             FROM signing_form step
             WHERE step.form_type = 'cs'
               AND step.form_no = cs_details.Cs_No)
        ELSE NULL
    END AS Approval_Step_Dates
FROM
    signing_form sf
JOIN
    letter_of_indent loi ON sf.form_no = loi.loi_no
LEFT JOIN
    letter_of_indent_products lp ON loi.id = lp.loi_id
LEFT JOIN
    acc_store_requisition sr ON sr.loi_no = sf.form_no AND sr.type = 'LOI'
LEFT JOIN
    rfp_details ON loi.loi_no = rfp_details.loi_no
LEFT JOIN
    rfp_requisition_details ON rfp_details.RFP_No = rfp_requisition_details.rfp_no
LEFT JOIN
    rfq_details ON rfp_details.RFP_No = rfq_details.rfp_no
LEFT JOIN
    rfq_vendor_details ON rfq_details.RFQ_No = rfq_vendor_details.rfq_no
LEFT JOIN
    cs_details ON rfq_details.RFQ_No = cs_details.rfq_no
WHERE
    sf.form_type = 'loi' and loi.loi_no = ?
GROUP BY
    sf.form_no, loi.created_at, sf.status, sf.remarks , sf.updated_at, loi.faculty_id, sf.sign_by, loi.admin_approval, lp.updated_at,
    rfp_details.RFP_No, rfp_details.Rfp_Posting_Date, rfp_details.RFP_Form_Status, rfp_details.RFP_Item_Count,
    rfp_requisition_details.Rfp_SR_Status, rfp_requisition_details.RFP_SR_NO, rfq_details.RFQ_No,
    rfq_details.RFQ_Status, rfq_details.RFQ_Posting_Date, rfq_details.RFQ_Item_Count,
    rfq_vendor_details.Rfqv_Status, rfq_vendor_details.RFQV_No_Count, rfq_vendor_details.Rfqv_form_status,
    rfq_vendor_details.Quotation_To_Vendor, rfq_vendor_details.RFQV_Posting_Date, rfq_vendor_details.RFQV_No,
    cs_details.Cs_Status, cs_details.Cs_No, cs_details.CS_Posting_Date, cs_details.Cs_form_status, cs_details.Compare_Type,
    cs_details.Cs_Approved_Vendor, cs_details.Approved_RFQV_No, cs_details.CS_Prepared_By
    
ORDER BY 
    LOI_Number ASC

            ", [$loiNo]);
        // dd($list);
        $no = $request->report_no;

        return view('accounts.finance.purchase_management_system.letter_of_indent.trackingofloi', compact('list', 'loiNo'));


    }
    public function letterOfIndentList()
    {
        $loiDataList = DB::table('letter_of_indent as loi')
            ->leftJoin('acc_companies as acc_comp', 'loi.company_code', '=', 'acc_comp.company_code')
            ->leftJoin('acc_financial_year as acc_fy', 'loi.budget_year', '=', 'acc_fy.financial_year_code')
            // ->join('acc_operating_units as acc_op', 'loi.project_id', '=', 'acc_op.project_code')
            ->leftJoin('employees as emp', 'emp.emp_id', '=', 'loi.updated_by')
            ->leftJoin('employees as revert_emp', 'revert_emp.emp_id', '=', 'loi.admin_revert_by')

            ->leftJoin('acc_institute as acc_inst', 'loi.institute_id', '=', 'acc_inst.institute_code')
            // ->join('acc_faculties as acc_fac', 'loi.faculty_id', '=', 'acc_fac.faculty_code')
            // ->join('acc_budget_group_accounts as acc_bgt', 'loi.group_acc_id', '=', 'acc_bgt.budget_group_acc_code')
            ->leftJoin('acc_gl_accounts as acc_gl', 'loi.gl_acc_id', '=', 'acc_gl.gl_acc_code')
            ->select(
                'acc_comp.company_name',
                'acc_fy.financial_year as year_name',
                // 'acc_op.project_name',
                'acc_inst.institute_name',
                'acc_inst.project_code',
                'acc_inst.project_name',
                'acc_inst.faculty_code',
                'acc_inst.faculty_name',
                'emp.emp_name',
                'revert_emp.emp_name as revert_emp_name',

                // 'acc_fac.faculty_name',
                // 'acc_bgt.budget_group_acc as budget_name',
                'acc_gl.gl_acc as gl_name',
                'loi.*'
            )
            ->where('loi.admin_approval', '!=', 'Wait')
            ->orderBy('loi.id', 'DESC')
            ->get();



        // dd($loiDataList);

        return view('accounts.finance.purchase_management_system.letter_of_indent.list', compact('loiDataList'));
    }
    public function itemAndGlList()
    {
        $itemsAndGl = DB::select("
        SELECT item.item, sub_gl.sub_gl_acc_code, sub_gl.gl_acc AS sub_gl_gl_acc, gl.gl_acc AS gl_acc
FROM acc_items item
LEFT JOIN acc_sub_gl_accounts sub_gl ON item.sub_gl_acc_code = sub_gl.sub_gl_acc_code
LEFT JOIN acc_gl_accounts gl ON sub_gl.gl_acc = gl.gl_acc_code
WHERE item.inventory_flag = 'Y'
ORDER BY gl.gl_acc ASC
        ");
        $data = [
            'itemsAndGl' => $itemsAndGl
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.purchase_management_system.letter_of_indent.itemgl_pdf', $data)->setPaper('a4', 'portrait');

        return view('accounts.finance.purchase_management_system.letter_of_indent.itemgl_pdf',compact('itemsAndGl'));
    }

    public function letterOfIndentPdf($id)
    {
        $loi = DB::table('letter_of_indent as loi')
            ->leftJoin('acc_companies as acc_comp', 'loi.company_code', '=', 'acc_comp.company_code')
            ->leftJoin('acc_financial_year as acc_fy', 'loi.budget_year', '=', 'acc_fy.financial_year_code')
            ->leftJoin('acc_operating_units as acc_op', 'loi.project_id', '=', 'acc_op.project_code')
            ->leftJoin('acc_institute as acc_inst', 'loi.institute_id', '=', 'acc_inst.institute_code')
            ->leftJoin('acc_faculties as acc_fac', 'loi.faculty_id', '=', 'acc_fac.faculty_code')
            // ->join('acc_budget_group_accounts as acc_bgt', 'loi.group_acc_id', '=', 'acc_bgt.budget_group_acc_code')
            ->leftJoin('acc_gl_accounts as acc_gl', 'loi.gl_acc_id', '=', 'acc_gl.gl_acc_code')
            // ->leftJoin('purchase_order_items as poi', 'poi.loi_no', '=', 'loi.loi_no') // Join with purchase_order_items to check purchase status
            // ->leftJoin('goods_received_note_voucher as goi', 'goi.loi_no', '=', 'loi.loi_no') // Join with purchase_order_items to check purchase status

            ->select(
                'acc_comp.company_name',
                'acc_fy.financial_year as year_name',
                'acc_op.project_name',
                'acc_inst.institute_name',
                'acc_fac.faculty_name',
                // 'acc_bgt.budget_group_acc as budget_name',
                'acc_gl.gl_acc as gl_name',
                'loi.*',
                //     // DB::raw("CASE WHEN poi.loi_no IS NOT NULL THEN 'Purchased' ELSE '' END as indent_status"), // Check if loi_no exists in purchase_order_items
                //     // DB::raw("CASE WHEN goi.loi_no IS NOT NULL THEN 'Received' ELSE '' END as grn_status")

            )
            ->where('loi.loi_no', $id)
            ->get();
        //    dd($loi);


        foreach ($loi as $key => $item) {
            $items = DB::table('letter_of_indent_products as loi_dtl')
                ->select('loi_dtl.*', 'ac.department_name', 'ai.item as item_name')
                ->leftJoin('acc_items as ai', 'ai.item_code', '=', 'loi_dtl.item_code')
                ->leftJoin('acc_department as ac', 'ac.department_code', '=', 'loi_dtl.department_id')
                ->where('loi_dtl.loi_id', $item->id)
                ->get();

            $loi[$key]->items = $items->toArray();
        }

        $emp_remarks = '';

        if (isset($loi[0]->remarks_by)) {
            $emp_remarks = Employee::where('emp_id', $loi[0]->remarks_by)->pluck('emp_name')->first();
        }

        $loi[0]->emp_name = Auth::user()->emp_name;
        $loi[0]->prepared_name = DB::table('employees')->where('emp_id', $loi[0]->created_by)->pluck('emp_name')->first();
        $loi[0]->designation = DB::table('employees')
            ->join('emp_designation', 'employees.designation_id', '=', 'emp_designation.designation_id')
            ->where('emp_id', $loi[0]->created_by)
            ->pluck('designation')
            ->first();

        $loi[0]->emp_id = Auth::user()->emp_id;
        $loi[0]->remarks_by_emp = $emp_remarks;

        $data = [
            'loi' => $loi[0]
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.purchase_management_system.letter_of_indent.pdf', $data)->setPaper('a4', 'portrait');

        return $pdf->stream('letter_of_indent.pdf');
    }



    public function approvalLoi(Request $request)
    {
        $input = $request->all();
        // dd($input);
        if (isset($input['approval']) && $input['approval'] == 'approval') {
            $id = base64_decode($input['id']);

            $loi = DB::table('letter_of_indent as loi')
                ->leftJoin('acc_companies as acc_comp', 'loi.company_code', '=', 'acc_comp.company_code')
                ->leftJoin('acc_financial_year as acc_fy', 'loi.budget_year', '=', 'acc_fy.financial_year_code')
                ->leftJoin('acc_operating_units as acc_op', 'loi.project_id', '=', 'acc_op.project_code')
                ->leftJoin('acc_institute as acc_inst', 'loi.institute_id', '=', 'acc_inst.institute_code')
                ->leftJoin('acc_faculties as acc_fac', 'loi.faculty_id', '=', 'acc_fac.faculty_code')
                ->leftJoin('acc_gl_accounts as acc_gl', 'loi.gl_acc_id', '=', 'acc_gl.gl_acc_code')
                ->select(
                    'acc_comp.company_name',
                    'acc_fy.financial_year as year_name',
                    'acc_op.project_name',
                    'acc_inst.institute_name',
                    'acc_fac.faculty_name',
                    'acc_gl.gl_acc as gl_name',
                    'loi.*'
                )
                ->where('loi.id', $id)
                // ->where('loi.admin','!=', 'wait')

                ->get();



            foreach ($loi as $key => $item) {
                $items = DB::table('letter_of_indent_products as loi_dtl')
                    ->select('loi_dtl.*', 'ac.department_name', 'itm.item')
                    ->leftJoin('acc_department as ac', 'ac.department_code', '=', 'loi_dtl.department_id')
                    ->leftJoin('acc_items as itm', 'itm.item_code', '=', 'loi_dtl.item_code')
                    ->where('loi_dtl.loi_id', $item->id)
                    ->get();

                $loi[$key]->items = $items->toArray();
            }
            //  dd($loi);
            $emp_remarks = '';

            if (isset($loi[0]->remarks_by)) {
                $emp_remarks = Employee::where('emp_id', $loi[0]->remarks_by)->pluck('emp_name')->first();
            }
            $loi[0]->remarks_by_emp = $emp_remarks;


            $data = [
                'loi' => $loi[0]
            ];

            // dd($data);


            return view("accounts.finance.purchase_management_system.letter_of_indent.approval")->with(['data' => $data]);
        } else if (isset($input['remarks']) && $input['remarks'] == 'remarks') {

            $id = base64_decode($input['id']);

            $loi = DB::table('letter_of_indent as loi')
                ->join('acc_companies as acc_comp', 'loi.company_code', '=', 'acc_comp.company_code')
                // ->join('acc_financial_year as acc_fy', 'loi.budget_year', '=', 'acc_fy.financial_year_code')
                // ->join('acc_operating_units as acc_op', 'loi.project_id', '=', 'acc_op.project_code')
                // ->join('acc_institute as acc_inst', 'loi.institute_id', '=', 'acc_inst.institute_code')
                // ->join('acc_faculties as acc_fac', 'loi.faculty_id', '=', 'acc_fac.faculty_code')
                ->join('employees as emp', 'loi.assign_id', '=', 'emp.emp_id')
                // ->leftJoin('acc_gl_accounts as acc_gl', 'loi.gl_acc_id', '=', 'acc_gl.gl_acc_code')
                ->select(
                    'acc_comp.company_name',
                    // 'acc_fy.financial_year as year_name',
                    // 'acc_op.project_name',
                    // 'acc_inst.institute_name',
                    // 'acc_fac.faculty_name',
                    // 'acc_gl.gl_acc as gl_name',
                    'emp.emp_name',
                    'loi.*'
                )
                ->where('loi.id', $id)
                ->get();


            $data = [
                'loi' => $loi[0]
            ];

            // dd($data);


            return view("accounts.finance.purchase_management_system.letter_of_indent.remarks")->with(['data' => $data]);

        }
    }




    public function loiApprovalUpdate(Request $request)
    {
        //        dd($request->all());

        $validator = Validator::make(
            $request->all(),
            [
                // validation
            ]
        );

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $input = $request->all();
        // dd($input);
        // For Remarks
        if (isset($input['submit_type']) && $input['submit_type'] == 'verified') {

            // dd(1);
            DB::beginTransaction();

            try {

                DB::table('letter_of_indent')
                    ->where('loi_no', $input['loi_no'])
                    ->update([
                        'REMARKS_BY_PURCHASE' => $input['remarks_by_purchase'],
                        'VERIFIED_BY_PURCHASE' => 1,
                        'VERIFIED_ID' => Auth::user()->emp_id,
                    ]);

                DB::commit();
                return redirect()->back()->with('success', 'Verified by store');
            } catch (\Exception $e) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Failed to update record.')->withInput();
            }

        }
        if (isset($input['submit_type']) && $input['submit_type'] == 'remarks') {

            $remarksAdminApproval = '';
            $remarksStatus = '';

            $id = base64_decode($request->input('id'));
            $userprofile = $request->session()->get('userinfo');

            if ($request->remarks) {
                $remarksAdminApproval = 'Pending';
                $remarksStatus = 'Submitted';
            } else {
                $remarksAdminApproval = 'Hold';
                $remarksStatus = 'Un Submitted';
            }

            DB::beginTransaction();

            try {

                DB::table('letter_of_indent')
                    ->where('id', $id)
                    ->update([
                        'admin_approval' => $remarksAdminApproval,
                        'remarks_status' => $remarksStatus,
                        'remarks' => $request->remarks,
                        'remarks_by' => $userprofile->emp_id,
                        'remarks_at' => Carbon::now()
                    ]);

                DB::commit();
                return redirect('/letter/indent/listing/remarks')->with('success', 'Remarks Submitted Successfully');
            } catch (\Exception $e) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Failed to update record.')->withInput();
            }

        }
        // dd(2);
        // End Remarks code

        $id = base64_decode($request->input('id'));
        $userprofile = $request->session()->get('userinfo');

        $adminApproval = 'Rejected';

        if ($request->assign_id) {
            $adminApproval = 'Hold';
        } else {
            if ($request->has('product') && is_array($request->product)) {
                foreach ($request->product as $index => $productData) {
                    if ($productData['admin_approval_status_code'] === 'APPD') {
                        $adminApproval = 'Approved';
                        break;
                    } elseif ($productData['admin_approval_status_code'] === 'HLD') {
                        $adminApproval = 'Pending';
                    }
                }
            }
        }

        $filteredProducts = array_filter($request->product, function ($item) {
            return isset($item['issue_qty']) && $item['issue_qty'] > 0;
        });

        // dd($filteredProducts);

        if (!empty($filteredProducts) && $adminApproval == 'Approved') {
            try {
                DB::beginTransaction();
                $formData_OfSR = [
                    'sr_no' => $sr_no = DB::table('acc_store_requisition')->max('sr_no') + 1 ?: 1,
                    'requisition_date' => $request->input('requisition_date') ? Carbon::parse($request->input('requisition_date'))->format('d-m-Y') : null,
                    'company_code' => $request->input('company_code') ?: null,
                    'project_code' => $request->input('project_code') ?: null,
                    'institute_code' => $request->input('institute_code') ?: null,
                    'items' => count($filteredProducts) ?: null,
                    'type' => 'LOI',
                    'description' => $request->input('description') ?: null,
                    'loi_no' => is_numeric($request->input('loi_no')) ? (int) $request->input('loi_no') : null,
                    'created_at' => Carbon::now(),
                    'created_by' => Auth()->id(),
                ];

                if ($request->has('product') && is_array($request->product) && !empty($filteredProducts)) {

                    $insertedId_OfSr = DB::table('acc_store_requisition')->insertGetId($formData_OfSR);
                    foreach ($filteredProducts as $index => $item) {
                        DB::table('acc_store_requisition_items')->insert([
                            'sr_id' => $insertedId_OfSr,
                            'department_code' => $item['department_code'],
                            'item_code' => $item['item_code'],
                            'requested_qty' => $item['issue_qty'],
                            'created_at' => Carbon::now()
                        ]);
                    }

                }

                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                \Log::error('Failed to insert data: ' . $e->getMessage());
                throw $e;
            }
        }


        try {
            DB::beginTransaction();

            if ($request->has('product') && is_array($request->product)) {


                DB::table('letter_of_indent')
                    ->where('id', $id)
                    ->update([
                        'admin_approval' => $adminApproval,
                        'total_of_total_qty' => $request->totalInput2 ?: null,
                        'assign_id' => $request->assign_id ?: null,
                        'remarks_of_admin' => $request->remarks_of_admin,
                        'updated_by' => $userprofile->emp_id,
                        'updated_at' => Carbon::now()
                    ]);

                foreach ($request->product as $productData) {

                    $productId = $productData['id'];
                    DB::table('letter_of_indent_products')
                        ->where('loi_id', $id)
                        ->where('id', $productId)
                        ->update([
                            'admin_approval_status_code' => $productData['admin_approval_status_code'],
                            'required_qty' => $productData['required_qty'],
                            'rejected_qty' => $productData['rejected_qty'] ?: null,
                            'total_qty' => $productData['total_qty'],
                            'reject_reason' => $productData['reject_reason'] ?? null,
                            'updated_at' => Carbon::now()
                        ]);
                }
            } else {
                return redirect()->back()->with('error', 'Admin Approval not Submitted!');
            }

            DB::commit();
            return redirect('/letter/indent/list')->with('success', 'Record Updated Successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to update record.')->withInput();
        }
    }


    public function revertAdminLoi(Request $request)
    {
        $id = $request->input('id');
        $loi_no = $request->input('loi_no');
        $reason = $request->input('reason');

        $signingForm = DB::table('signing_form')->where('form_no', $loi_no)->first();
        $letterOfIndent = DB::table('letter_of_indent')->where('loi_no', $loi_no)->first();

        if (!$signingForm || !$letterOfIndent) {
            return response()->json(['status' => false, 'message' => 'LOI or Signing Form not found'], 404);
        }

        try {
            DB::beginTransaction();

            DB::table('signing_form')
                ->where('form_no', $loi_no)
                ->where('form_type', 'loi')
                ->update([
                    'status' => 'pending',
                    'updated_at' => Carbon::now(),
                ]);

            DB::table('letter_of_indent')
                ->where('loi_no', $loi_no)
                ->update([
                    'admin_approval' => 'Reverted',
                    'admin_revert_reason' => $reason,
                    'admin_revert_by' => Auth::user()->emp_id,
                    'admin_revert_at' => Carbon::now(),
                ]);

            DB::commit();

            return response()->json(['status' => true, 'message' => 'LOI Reverted Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Unexpected exception: ' . $e->getMessage()
            ]);
        }
    }


    public function letterOfIndentEdit(Request $request)
    {
        $input = $request->all();
        $loi_no = $input['id'];
        // dd($loi_no);

        $loiEditData = DB::table('letter_of_indent as loi')
            ->leftJoin('acc_companies as acc_comp', 'loi.company_code', '=', 'acc_comp.company_code')
            ->leftJoin('acc_financial_year as acc_fy', 'loi.budget_year', '=', 'acc_fy.financial_year_code')
            ->leftJoin('acc_operating_units as acc_op', 'loi.project_id', '=', 'acc_op.project_code')
            ->leftJoin('acc_institute as acc_inst', 'loi.institute_id', '=', 'acc_inst.institute_code')
            ->leftJoin('acc_faculties as acc_fac', 'loi.faculty_id', '=', 'acc_fac.faculty_code')
            ->leftJoin('acc_gl_accounts as acc_gl', 'loi.gl_acc_id', '=', 'acc_gl.gl_acc_code')
            ->select(
                'acc_comp.company_name',
                'acc_fy.financial_year as year_name',
                'acc_op.project_name',
                'acc_inst.institute_name',
                'acc_fac.faculty_name',
                'acc_gl.gl_acc as gl_name',
                'loi.*'
            )
            ->where('loi.loi_no', $loi_no)
            ->get();

        // dd($loiEditData);


        foreach ($loiEditData as $key => $item) {
            $items = DB::table('letter_of_indent_products as loi_dtl')
                ->select('loi_dtl.*', 'ac.department_name', 'ai.item as item_name')
                ->leftJoin('acc_items as ai', 'ai.item_code', '=', 'loi_dtl.item_code')
                ->leftJoin('acc_department as ac', 'ac.department_code', '=', 'loi_dtl.department_id')
                ->where('loi_dtl.loi_id', $item->id)
                ->get();

            $loiEditData[$key]->items = $items->toArray();
        }
        $loiEditData = $loiEditData[0];

        // dd($loiEditData);

        $gl_acc = DB::table('acc_gl_accounts')->select('*')->get();
        $institutes = DB::table('acc_institute')->where('institute_code', $loiEditData->institute_id)->select('*')->first();
        $department_list = DB::table('acc_department as d')->where('faculty_code', $institutes->faculty_code)->select('d.department_code', 'd.department_name')->get();

        $item_list = DB::table('acc_items as item')
            ->leftJoin('acc_sub_gl_accounts as sub_gl', 'item.SUB_GL_ACC_CODE', '=', 'sub_gl.SUB_GL_ACC_CODE')
            ->where('sub_gl.gl_acc', $loiEditData->gl_acc_id)
            ->select('item.item_code', 'item.item', 'sub_gl.gl_acc', 'item.measurement_of_unit_code')
            ->get();


        return view('accounts.finance.purchase_management_system.letter_of_indent.create', compact('item_list', 'department_list', 'institutes', 'loiEditData', 'gl_acc'));
    }


    // 'loi_no' => ($request->submit_type === 'save_as_draft') ? 'nullable' : 'required',
    // 'date' => 'required',
    // 'budget_year' => 'required',
    // 'budget_status_by_total_cost' => 'required',
    // // 'budget_short_by_rs' => 'required',
    // 'company_code' => 'required',
    // 'project_id' => 'required',
    // 'institute_id' => 'required',
    // 'faculty_id' => 'required',
    // 'group_acc_id' => 'required',
    // 'gl_acc_id' => 'required',
    // 'description' => 'required',
    // 'remarks_of_store' => 'required',
    // 'remarks_of_tech_dept' => 'required',
    // 'remarks_of_admin' => 'required',
    // 'product.*.department_id' => 'required|filled',
    // 'product.*.item_code' => 'required|filled',
    // 'product.*.measurement_of_unit_code' => 'required|filled',
    // 'product.*.total_qty' => 'required|filled',
    // 'product.*.qty_available_in_store' => 'required|filled',
    // 'product.*.required_qty' => 'required|filled',
    // 'product.*.price_of_last_item_purchased' => 'required|filled',
    // 'product.*.total_cost_by_last_item_purchased' => 'required|filled',
    // 'product.*.budget_available' => 'required|filled',
    // 'product.*.admin_approval_status_code' => 'required|filled',


    // 'loi_no.required' => 'LOI No is Required',
    // 'date.required'=>'This Field is Required',

    // 'product.*.department_id.required' => 'Department is required in row :row.',
    // 'product.*.item_code.required' => 'Item code is required in row :row.',
    // 'product.*.total_qty.required' => 'Total Quantity is required in row :row.',
    // 'product.*.required_qty.required' => 'Required quantity is required in row :row.',

    public function submitIndent(Request $request)
    {

        if ($request->updateloidata == 'Update') {

            $itemCodes = array_filter($request->input('product'), function ($product) {
                return !empty($product['item_code']);
            });

            if (empty($itemCodes)) {
                return response()->json([
                    'status' => false,
                    'message' => ['Please select at least one item from appended rows!']
                ]);
            }

            $rules = [
                // Add your validation rules here
            ];
            $customMessages = [
                // Add your custom messages here
            ];

            $validator = Validator::make($request->all(), $rules, $customMessages);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->all()
                ]);
            }

            $status = $request->submit_type === 'save_as_draft' ? 'Draft' : 'Active';
            $message = $request->submit_type === 'save_as_draft' ? 'Saved as Draft' : 'Saved';

            $userprofile = $request->session()->get('userinfo');

            $projectCode = DB::table('acc_institute')
                ->where('institute_code', $request->input('institute_id'))
                ->value('project_code');

            $EditformData = [
                'date' => $request->input('date') ? Carbon::parse($request->input('date'))->format('Y-m-d') : null,
                'budget_year' => $request->input('budget_year') ?: null,
                'company_code' => $request->input('company_code') ?: null,
                'project_id' => $projectCode ?: null,
                'institute_id' => $request->input('institute_id') ?: null,
                'faculty_id' => $request->input('faculty_id') ?: null,
                'gl_acc_id' => $request->input('gl_acc_id') ?: null,
                'description' => $request->input('description') ?: null,
                'admin_approval' => 'Wait',
                'total_of_required_qty' => $request->input('totalInput1') ?: null,
                'status' => $status,
                'updated_at' => Carbon::now(),
                'updated_by' => $userprofile->emp_id,
                'admin_revert_reason' => null,
                'hod_approval_reason' => null,
                // 'admin_revert_at' => null,
                'hod_approval_by' => null,
                'admin_revert_by' => null,
            ];

            try {
                DB::beginTransaction();
                $loiNo = $request->input('loi_no');

                $loiId = DB::table('letter_of_indent')
                    ->where('loi_no', $loiNo)
                    ->value('id');

                if ($loiId) {
                    DB::table('letter_of_indent')->where('id', $loiId)->update($EditformData);
                } else {
                    return response()->json([
                        'status' => false,
                        'message' => 'LOI number not found.'
                    ]);
                }

                $filteredProducts = array_filter($request->product, function ($row) {
                    return count(array_filter($row)) > 0;
                });

                $updateHodStatus = DB::table('signing_form')
                    ->where('form_type', 'loi')
                    ->where('form_no', $loiNo)
                    ->update(['status' => 'pending']);

                foreach ($filteredProducts as $index => $row) {
                    $departmentId = $request->input('department_id') ?: $row['department_id'];

                    $tableData = [
                        'loi_id' => $loiId,
                        'department_id' => $departmentId,
                        'item' => $row['item'],
                        'item_code' => $row['item_code'],
                        'measurement_of_unit_code' => $row['measurement_of_unit_code'],
                        'required_qty' => $row['required_qty'],
                        'brand' => $row['brand'],
                        'item_specification' => $row['item_specification'],
                    ];

                    DB::table('letter_of_indent_products')->updateOrInsert(
                        ['loi_id' => $loiId, 'item_code' => $row['item_code']],
                        $tableData
                    );
                }


                DB::commit();

                return response()->json([
                    'status' => true,
                    'message' => "Letter Of Indent Updated Successfully!",
                    'loi_no' => $loi_no ?? null
                ]);

            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json([
                    'status' => false,
                    'message' => 'Unexpected error: ' . $e->getMessage(),
                ]);
            }

        }


        // dd($request->all());

        $itemCodes = array_filter($request->input('product'), function ($product) {
            return !empty($product['item_code']);
        });

        if (empty($itemCodes)) {
            return response()->json([
                'status' => false,
                'message' => ['Please select at least one item from appended rows!']
            ]);
        }

        $rules = [
            'institute_id' => 'required',
            'gl_acc_id' => 'required',
            'description' => 'required',
            'product.*.item_code' => 'required|filled',
            'product.*.required_qty' => 'required|numeric|min:1',
        ];

        $customMessages = [
            'institute_id.required' => 'Institute is Required',
            'gl_acc_id.required' => 'Expense Account is Required',
            'description.required' => 'Description / Reasoning is Required.',
            'product.*.item_code.required' => 'Item is required in row :row.',
            'product.*.required_qty' => 'Minimum qty cannot be less than 1'
        ];

        $validator = Validator::make($request->all(), $rules, $customMessages);

        if ($validator->fails()) {
            $errors = $validator->errors();
            $rowErrors = [];

            foreach ($errors->keys() as $key) {
                $row = explode('.', $key);
                $rowIndex = count($row) > 1 ? $row[1] + 1 : null;
                $rowErrors[$key] = str_replace(':row', $rowIndex, $errors->first($key));
            }

            return response()->json([
                'status' => false,
                'message' => $rowErrors
            ]);
        }

        $loi_no = DB::table('letter_of_indent')->max('loi_no');
        $loi_no = $loi_no + 1;

        //    dd($request->all());
        $status = '';
        $message = '';

        $userprofile = $request->session()->get('userinfo');

        if ($request->has('submit_type')) {
            if ($request->submit_type === 'save') {
                $status = 'Active';
                $message = 'Saved';
            } elseif ($request->submit_type === 'save_as_draft') {
                $status = 'Draft';
                $message = 'Saved as Draft';
            }
        }

        $formData = [
            'date' => $request->input('date') ? Carbon::parse($request->input('date'))->format('Y-m-d') : null,
            'budget_year' => '2025',
            // 'budget_status_by_total_cost' => $request->input('budget_status_by_total_cost') ?: '0',
            // 'budget_short_by_rs' => $request->input('budget_short_by_rs') ?: '0',
            'company_code' => $request->input('company_code') ?: null,
            'project_id' => $request->input('project_id') ?: null,
            'institute_id' => $request->input('institute_id') ?: null,
            'faculty_id' => $request->input('faculty_id') ?: null,
            'gl_acc_id' => $request->input('gl_acc_id') ?: null,
            'description' => $request->input('description') ?: null,
            'admin_approval' => 'Wait',

            // 'remarks_of_store' => $request->input('remarks_of_store') ?: null,
            // 'remarks_of_tech_dept' => $request->input('remarks_of_tech_dept') ?: null,
            // 'remarks_of_admin' => $request->input('remarks_of_admin') ?: null,
            'total_of_required_qty' => $request->input('totalInput1') ?: null,
            // 'TTL_QTY_AVAILABLE_IN_STORE' => $request->input('totalInput2') ?: null,
            // 'TTL_PRICE_OF_LST_ITM_PUR' => $request->input('totalInput3') ?: null,
            // 'TTL_TTL_COST_BY_LAST_ITM_PUR' => $request->input('totalInput4') ?: null,
            // 'TOTAL_OF_BUDGET_AVAILABLE' => $request->input('totalInput5') ?: null,
            'status' => $status,
            'created_at' => Carbon::now(),
            'created_by' => $userprofile->emp_id,
        ];

        // dd($formData);

        // $employee = Employee::where('emp_id', 1005152)->first();

        // if ($employee && $employee->official_email) {
        //     $voucherId = '167';

        //     Mail::raw(
        //         "Dear {$employee->emp_name},\n\n" .
        //         "You have successfully submitted Journal Voucher ID: {$voucherId}.\n\n" .
        //         "Thank you,\n" .
        //         "Hamdard University",
        //         function($message) use ($employee) {
        //             $message->to($employee->official_email)
        //                     ->subject('Umar Testing Mail');
        //         }
        //     );
        // }



        // dd($formData);

        if ($request->submit_type !== 'save_as_draft') {
            $formData['loi_no'] = $loi_no ?: '';
        }

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->all()
            ]);
        }

        try {
            DB::beginTransaction();

            if ($request->has('product') && is_array($request->product)) {

                $insertedId = DB::table('letter_of_indent')->insertGetId($formData);

                $filteredproduct = array_filter($request->product, function ($row) {
                    return count(array_filter($row)) > 0;
                });

                foreach ($filteredproduct as $index => $row) {
                    $departmentId = $request->input('department_id') ?: $row['department_id'];
                    $tableData = [
                        'loi_id' => $insertedId,
                        'department_id' => $departmentId,
                        // 'department_id' => $row['department_id'],
                        'item' => $row['item'],
                        'item_code' => $row['item_code'],
                        // 'fixed_assets_tag_no' => $row['fixed_assets_tag_no'],
                        'measurement_of_unit_code' => $row['measurement_of_unit_code'],
                        // 'total_qty' => $row['total_qty'],
                        // 'qty_available_in_store' => $row['qty_available_in_store'],
                        'required_qty' => $row['required_qty'],
                        'brand' => $row['brand'],
                        'item_specification' => $row['item_specification'],
                        // 'price_of_last_item_purchased' => $row['price_of_last_item_purchased'],
                        // 'ttl_cost_by_lst_item_purchased' => $row['total_cost_by_last_item_purchased'],
                        // 'budget_available' => $row['budget_available'],
                        // 'budget_status_by_item' => $row['budget_status_by_item'],
                        // 'verification_by_store' => isset($row['verification_by_store']) ?? 1,
                        // 'admin_approval_status_code' => $row['admin_approval_status_code'],
                        // 'reject_reason' => $row['reject_reason'],
                    ];
                    // dd($tableData);
                    $insertedtableData = DB::table('letter_of_indent_products')->insert($tableData);
                    if (!$insertedtableData) {
                        throw new \Exception('Failed to insert row ' . ($index + 1));
                    }
                }
            }
            $max = DB::table('signing')->where('form_type', 'loi')->max('step');
            $id = DB::table('signing_form')->max('id');
            $assign_id = DB::table('loi_hierarchy')->where('emp_id', Auth::user()->emp_id)->pluck('level_id')->first();
            // dd($assign_id);
            if (isset($assign_id)) {
                $id_not = DB::table('ums_event_notification')->max('id') + 1;
                $n_id = DB::table('ums_event_notification')->max('notification_id') + 1;
                $title = 'INDENT APPROVAL ALERT !';
                $description = 'You have received the letter of indent No: ' . $loi_no . ' for approval, please check it.';
                NotificationHelper::notification($id_not, $n_id, $assign_id, 'medium', $title, $description, Auth::user()->emp_id);
            }
            for ($i = 0; $i < $max; $i++) {
                DB::table('signing_form')->insert(
                    [
                        'id' => $id + $i + 1,
                        'form_type' => 'loi',
                        'form_no' => $loi_no,
                        'step' => $i + 1,
                        'status' => $i == 0 ? 'pending' : 'wait',
                        'created_at' => date('Y-m-d'),
                        'updated_at' => date('Y-m-d'),
                    ]
                );
            }
            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Letter Of Indent Created Successfully!',
                'loi_no' => $loi_no
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $error = [
                'message' => 'unexpected Exception'
            ];

            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),

            ]);
        }
    }

    public function rfp(Request $request)
    {
        $r_comp_code = '';
        // Get the latest active budget year
        $latestBudgetYear = DB::table('acc_financial_year')->where('status', 'Active')
            ->orderByDesc('id', 'desc')
            ->first();

        // Get the list of active LOIs
        $loi_list = DB::table('letter_of_indent as loi')
            ->select('loi.loi_no')
            ->leftJoin('request_for_purchase_loi AS rfp', 'loi.loi_no', '=', 'rfp.loi_no')
            ->where('loi.admin_approval', 'Approved')
            ->whereNull('rfp.loi_no')
            ->get();

        //    dd($loi_list);

        // Get data for each request for purchase with a non-null RFP number
        $requestData = [];
        $xyz = DB::table('request_for_purchase')
            ->whereNotNull('rfp_no')
            ->get();


        $rfpDataList = DB::table('request_for_purchase as rfp')
            ->join('acc_companies as acc_comp', 'rfp.company_code', '=', 'acc_comp.company_code')
            ->join('acc_financial_year as acc_fy', 'rfp.budget_year', '=', 'acc_fy.financial_year_code')
            // ->join('acc_operating_units as acc_op', 'rfp.project_id', '=', 'acc_op.project_code')
            // ->join('acc_institute as acc_inst', 'rfp.institute_id', '=', 'acc_inst.institute_code')
            // ->join('acc_faculties as acc_fac', 'rfp.faculty_id', '=', 'acc_fac.faculty_code')
            // ->join('acc_budget_group_accounts as acc_bgt', 'loi.group_acc_id', '=', 'acc_bgt.budget_group_acc_code')
            ->leftJoin('acc_gl_accounts as acc_gl', 'rfp.gl_acc_id', '=', 'acc_gl.gl_acc_code')
            ->select(
                'acc_comp.company_name',
                'acc_fy.financial_year as year_name',
                // 'acc_op.project_name',
                // 'acc_inst.institute_name',
                // 'acc_fac.faculty_name',
                // 'acc_bgt.budget_group_acc as budget_name',
                'acc_gl.gl_acc as gl_name',
                'rfp.*'
            )
            // ->distinct()
            ->get();


        $rfp_id = DB::table('request_for_purchase')->max('id');
        if ($rfp_id == null) {
            $rfp_id = 1;
        } else {
            $rfp_id = $rfp_id + 1;
        }

        // $rfp_no = DB::table('request_for_purchase')->max('rfp_no');
        // if ($rfp_no == null) {
        //     $rfp_no = 1;
        // } else {
        //     $rfp_no = $rfp_no + 1;
        // }

        $rfp_no = DB::table('request_for_purchase')
            ->select(DB::raw('MAX(TO_NUMBER(rfp_no)) as rfp_no'))
            ->value('rfp_no');

        // Handle the case where there might be no existing LOI_NO
        if (is_null($rfp_no)) {
            $rfp_no = 1; // Starting point if no records exist
        } else {
            $rfp_no += 1;
        }

        // dd($rfp_no);


        // foreach ($xyz as $item) {
        //     $refId = $item->id;

        //     $instituteData = DB::table('request_for_purchase_loi')
        //         ->join('acc_institute as i', 'request_for_purchase_loi.INSTITUTE_ID', '=', 'i.institute_code')
        //         ->select('i.institute_name as institute_name', 'request_for_purchase_loi.loi_no as loi_no')
        //         ->where('request_for_purchase_loi.ref_id', $refId)
        //         ->first();

        //     $requestData[] = DB::table('request_for_purchase_loi')
        //         ->join('acc_operating_units as p', 'request_for_purchase_loi.PROJECT_ID', '=', 'p.project_code')
        //         ->join('acc_institute as i', 'request_for_purchase_loi.INSTITUTE_ID', '=', 'i.institute_code')
        //         ->join('acc_faculties as f', 'request_for_purchase_loi.FACULTY_ID', '=', 'f.faculty_code')
        //         ->join('acc_department as d', 'request_for_purchase_loi.DEPARTMENT_ID', '=', 'd.department_code')
        //         ->join('acc_measurement_of_unit as m', 'request_for_purchase_loi.measurement_of_unit_code', '=', 'm.measurement_of_unit_code')
        //         ->join('acc_approval_status as a', 'request_for_purchase_loi.admin_approval_status_code', '=', 'a.approval_status_code')
        //         ->select('request_for_purchase_loi.*', 'i.institute_name as institute_name', 'p.project_name as project_name', 'f.faculty_name as faculty_name', 'd.department_name as department_name', 'm.measurement_of_unit as measurement_name', 'a.approval_status as approval_status_name')
        //         ->where('ref_id', $refId)
        //         ->get();
        // }

        $letterOfIndent = new \stdClass;

        return view('accounts.finance.purchase_management_system.request_for_purchase.create', compact('rfp_no', 'rfp_id', 'rfpDataList', 'r_comp_code', 'loi_list', 'latestBudgetYear', 'letterOfIndent'));
    }

    public function getRequestForPurchaseData(Request $request)
    {
        $userprofile = $request->session()->get('userinfo');
        $userId = $userprofile->emp_id;

        $xyz = DB::table('request_for_purchase')
            ->where('created_by', $userId)
            ->whereNotNull('rfp_no')
            ->get();

        if ($xyz->isEmpty()) {
            return response()->json(['error' => 'No data found.']);
        }

        $refIds = $xyz->pluck('id');

        $titleData = DB::table('request_for_purchase_loi')
            ->leftJoin('acc_institute as i', 'request_for_purchase_loi.INSTITUTE_ID', '=', 'i.institute_code')
            ->select('i.institute_name as institute_name', 'request_for_purchase_loi.loi_no as loi_no')
            ->whereIn('request_for_purchase_loi.ref_id', $refIds)
            ->distinct()
            ->get();

        return response()->json([
            'titleData' => $titleData,
        ]);
    }




    public function getDetailsForLOINo(Request $request)
    {
        $loiNo = $request->input('loi_no');

        $loiDetails = DB::table('request_for_purchase_loi')
            ->join('acc_operating_units as p', 'request_for_purchase_loi.PROJECT_ID', '=', 'p.project_code')
            ->join('acc_institute as i', 'request_for_purchase_loi.INSTITUTE_ID', '=', 'i.institute_code')
            ->join('acc_faculties as f', 'request_for_purchase_loi.FACULTY_ID', '=', 'f.faculty_code')
            ->leftJoin('acc_department as d', 'request_for_purchase_loi.DEPARTMENT_ID', '=', 'd.department_code')
            ->join('acc_measurement_of_unit as m', 'request_for_purchase_loi.measurement_of_unit_code', '=', 'm.measurement_of_unit_code')
            ->join('acc_approval_status as a', 'request_for_purchase_loi.admin_approval_status_code', '=', 'a.approval_status_code')
            ->select('request_for_purchase_loi.*', 'i.institute_name as institute_name', 'p.project_name as project_name', 'f.faculty_name as faculty_name', 'd.department_name as department_name', 'm.measurement_of_unit as measurement_name', 'a.approval_status as approval_status_name')
            ->where('loi_no', $loiNo)
            ->get();
        // dd($loiDetails);
        return response()->json([
            'loiDetails' => $loiDetails,
        ]);
    }


    public function fetchDataByLoiNo(Request $request)
    {
        $loiNo = $request->input('loi_no');
        // dd($loiNo);
        $add = '';
        $randnumber = rand(0, 10) . time();

        $input = $request->all();
        $count = $input['count'];

        $letterOfIndent = DB::table('letter_of_indent')
            ->where('loi_no', $loiNo)
            ->first();

        if (!$letterOfIndent) {
            return response()->json(['error' => 'Letter of Indent not found for this LOI No'], 404);
        }

        $letterOfIndentProducts = DB::table('letter_of_indent_products')
            ->join('letter_of_indent', 'letter_of_indent_products.loi_id', '=', 'letter_of_indent.id')
            ->where('letter_of_indent.loi_no', $loiNo)
            ->where('letter_of_indent_products.admin_approval_status_code', 'APPD')
            // ->whereRaw('CAST(letter_of_indent_products.total_qty AS NUMBER) != 0')
            ->get();
        // dd( $letterOfIndentProducts);

        $letterOfIndent->products = $letterOfIndentProducts;

        $itemDetails = [];
        foreach ($letterOfIndentProducts as $product) {
            $items = DB::table('acc_items as item')
                ->join('acc_sub_gl_accounts as sub_gl', 'item.SUB_GL_ACC_CODE', '=', 'sub_gl.SUB_GL_ACC_CODE')
                ->where('sub_gl.gl_acc', $product->gl_acc_id)
                ->select('item.item_code', 'item.item', 'sub_gl.gl_acc', 'item.measurement_of_unit_code')
                ->get();

            $itemDetails = array_merge($itemDetails, $items->toArray());
        }
        // dd($letterOfIndentProducts );

        foreach ($letterOfIndentProducts as $index => $product) {

            $facultyIddpt = $product->faculty_id;
            $departmentId = $product->department_id;
            $itemCode = $product->item_code;
            $glCode = $product->gl_acc_id;

            // dd($glCode);

            $selectedProjectId = $product->project_id;
            $selectedInstituteId = $product->institute_id;
            $facultyId = $product->faculty_id;
            $departmentId = $product->department_id;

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

            $item = DB::table('acc_items as item')
                ->join('acc_sub_gl_accounts as sub_gl', 'item.SUB_GL_ACC_CODE', '=', 'sub_gl.SUB_GL_ACC_CODE')
                // ->where('sub_gl.gl_acc', $glCode)
                ->where('item.item_code', $itemCode)
                ->select('item.item_code', 'item.item', 'sub_gl.gl_acc', 'item.measurement_of_unit_code')
                ->first();
            // dd($item)

            $itemDropdown = '';

            if ($item) {
                $itemDropdown = '<option value="' . $item->item_code . '" selected>' . $item->item . '</option>';
            } else {
                $itemDropdown = '<option value="" selected>No Item found</option>';
            }

            if (empty($itemDropdown)) {
                $itemDropdown = '<option value="" selected>No Item found</option>';
            }

            $selectedDepartment = DB::table('acc_department')
                ->where('faculty_code', $facultyIddpt)
                ->where('department_code', $departmentId)
                ->first();

            $dept_dropdown = '';
            if ($selectedDepartment) {
                $dept_dropdown .= '<option value="' . $selectedDepartment->department_code . '" selected>' . $selectedDepartment->department_name . ' - (' . $selectedDepartment->department_code . ')</option>';
            } else {
                $dept_dropdown .= '<option value="" selected>No Department Found</option>';
            }
            if (empty($dept_dropdown)) {
                $dept_dropdown = '<option value="" selected>No Item found</option>';
            }

            $add .= '<tr>';
            $add .= '<td style="text-align:center;padding: 18px;">';
            $add .= '<input type="checkbox" class="submitted deleteRowbyCheckbox">';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<input type="hidden" value="' . $product->loi_no . '" name="purchase[' . $count . '][loi_no]" readonly>';
            $add .= '<div class="submitted expened-text">' . ($product->loi_no) . '</div>';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<select class="submitted form-select custom-select select2" id="proj_lst' . $loiNo . '' . $index . '" style="text-align:center;display: table !important;" name="purchase[' . $count . '][project_id]">';
            $add .= $project_dropdown;
            $add .= '</select>';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<select class="submitted form-select custom-select select2" id="fac_lst' . $loiNo . '' . $index . '" style="text-align:center;display: table !important;" name="purchase[' . $count . '][faculty_id]">';
            $add .= $faculty_dropdown;
            $add .= '</select>';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<select class="submitted form-select custom-select select2" id="inst_lst' . $loiNo . '' . $index . '" style="text-align:center;display: table !important;" name="purchase[' . $count . '][institute_id]">';
            $add .= $institute_dropdown;
            $add .= '</select>';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<select class="submitted form-select custom-select select2" id="dpt_lst' . $loiNo . '' . $index . '" style="text-align:center;display: table !important;" name="purchase[' . $count . '][department_id]">';
            $add .= $dept_dropdown;
            $add .= '</select>';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<input type="text" readonly value="' . $product->description . '" name="purchase[' . $count . '][description]" class="submitted expened-text">';
            $add .= '</td>';
            $add .= '<td align="center">';
            // $add .= '<input type="text" class="submitted expened-text" value="' . $product->item . '" name="purchase[' . $count . '][item_name]" id="searchInput' . $loiNo . '' . $index . '" placeholder="Item Name...">';
            $add .= '<select class="submitted form-select custom-select select2 searchInput item_input submitted"style="text-align:center;" id="searchInput' . $loiNo . '' . $index . '" name="purchase[' . $count . '][item_code]">';
            $add .= '<option value="">--------- Select ---------</option>';
            $add .= $itemDropdown;
            $add .= '</select>';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<input type="text" class="submitted expened-text" value="' . $product->item_code . '"  readonly id="itemCode' . $loiNo . '' . $index . '" placeholder="Item Code...">';
            $add .= '<input type="hidden" class="submitted expened-text" value="' . $product->item . '"  name="purchase[' . $count . '][item_name]" readonly id="itemName' . $loiNo . '' . $index . '" placeholder="Item Name...">';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<input type="text" name="purchase[' . $count . '][measurement_of_unit_code]" value="' . $product->measurement_of_unit_code . '" readonly id="measurementUnitCode' . $loiNo . '' . $index . '" class="submitted expened-text">';
            $add .= '</td>';
            if (!empty($product->fixed_assets_tag_no)) {
                $add .= '<td align="center" >';
                $add .= '<input type="text" value="' . $product->fixed_assets_tag_no . '" name="purchase[' . $count . '][fixed_assets_tag_no]" class="submitted expened-text">';
                $add .= '</td>';
            }
            $add .= '<td align="center" >';
            $add .= '<input type="text" readonly value="' . $product->brand . '" name="purchase[' . $count . '][brand]" class="submitted expened-text">';
            $add .= '</td>';
            $add .= '<td align="center" >';
            $add .= '<input type="text" readonly value="' . $product->item_specification . '" name="purchase[' . $count . '][item_specification]" class="submitted expened-text">';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<div class="quantity">';
            $add .= '<input type="number" class="submitted input-box input4" name="purchase[' . $count . '][reject_qty]" id="input4' . $randnumber . '" style="width: 100px !important;border: 2px solid #ff000e;" inputattr="' . $randnumber . '" min="0" max="' . $product->total_qty . '" >';
            $add .= '</div>';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<div class="quantity">';
            $add .= '<input type="number" class="submitted input-box input1" value="' . $product->total_qty . '" name="purchase[' . $count . '][required_qty]" id="input2' . $randnumber . '" readonly style="width: 100px !important" inputattr="' . $randnumber . '" min="0" >';
            $add .= '</div>';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<div class="quantity">';
            $add .= '<input type="number" class="submitted input-box input2" name="purchase[' . $count . '][issue_qty]" id="input3' . $randnumber . '" style="width: 100px !important;border: 2px solid #ff000e;" inputattr="' . $randnumber . '" min="0" max="' . $product->total_qty . '" >';
            $add .= '</div>';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<div class="quantity">';
            $add .= '<input type="number" class="submitted input-box input3" value="' . $product->total_qty . '" name="purchase[' . $count . '][total_qty]" id="input1' . $randnumber . '" readonly style="width: 100px !important" inputattr="' . $randnumber . '" min="0" >';
            $add .= '</div>';
            $add .= '</td>';
            // $add .= '<td align="center">';
            // $add .= '<div class="quantity">';
            // $add .= '<input type="number" class="submitted input-box input2" value="' . $product->qty_available_in_store . '" name="purchase[' . $count . '][qty_available_in_store]" readonly style="width: 100px !important" id="input2' . $randnumber . '" inputattr="' . $randnumber . '" min="0" >';
            // $add .= '</div>';
            // $add .= '</td>';
            // $add .= '<td align="center">';
            // $add .= '<div class="quantity">';
            // $add .= '<input type="number" id="result' . $randnumber . '" value="' . $product->required_qty . '" name="purchase[' . $count . '][required_qty]" style="width: 100px !important" class="submitted input-box">';
            // $add .= '</div>';
            // $add .= '</td>';
            // $add .= '<td align="center" >';
            // $add .= '<input type="number" value="' . $product->price_of_last_item_purchased . '" name="purchase[' . $count . '][price_of_last_item_purchased]" class="submitted expened-text input3" readonly id="input3' . $randnumber . '" inputattr="' . $randnumber . '">';
            // $add .= '</td>';
            // $add .= '<td align="center" >';
            // $add .= '<input type="text" value="' . $product->ttl_cost_by_lst_item_purchased . '" name="purchase[' . $count . '][ttl_cost_by_lst_item_purchased]" class="submitted expened-text input4" inputattr="' . $randnumber . '" readonly id="input4' . $randnumber . '">';
            // $add .= '</td>';
            // $add .= '<td align="center" >';
            // $add .= '<input type="number" value="' . $product->budget_available . '" name="purchase[' . $count . '][budget_available]"class="submitted expened-text input5" readonly inputattr="' . $randnumber . '" id="input5' . $randnumber . '">';
            // $add .= '</td>';
            // $add .= '<td align="center" >';
            // $add .= '<input type="text" value="' . $product->budget_status_by_item . '" name="purchase[' . $count . '][budget_status_by_item]" class="submitted expened-text" inputattr="' . $randnumber . '" readonly id="input6' . $randnumber . '">';
            // $add .= '</td>';
            // $add .= '<td align="center">';
            // $add .= '<input type="hidden" name="purchase[' . $count . '][verification_by_store]" value="' . ($product->verification_by_store == 1 ? '1' : '0') . '">';
            // $add .= '<div class="submitted expened-text">' . ($product->verification_by_store == 1 ? 'Verified' : 'Not Verified') . '</div>';
            // $add .= '</td>';
            $add .= '<td align="center">';
            $selected_status = $product->admin_approval_status_code == 'APPD' ? 'Approved' : ($product->admin_approval_status_code == 'REJT' ? 'Rejected' : ($product->admin_approval_status_code == 'HLD' ? 'Hold' : 'Unknown Status'));
            $add .= '<input type="hidden" name="purchase[' . $count . '][admin_approval_status_code]" value="' . $product->admin_approval_status_code . '">';
            $add .= '<div class="submitted expened-text">' . ($selected_status) . '</div>';
            $add .= '</td>';
            $add .= '<td align="center" >';
            $add .= '<input type="text" value="' . $product->reject_reason . '" readonly name="purchase[' . $count . '][reject_reason]" class="submitted form-control">';
            $add .= '</td>';
            $add .= '</tr>';
            $count++;
        }

        $gl_acc = DB::table('letter_of_indent')->where('loi_no', $loiNo)->pluck('gl_acc_id')->first();
        // dd($gl_acc);
        $company_list = DB::select('select * from acc_companies');
        $gl_list = DB::table('acc_gl_accounts')->select('gl_acc', 'gl_acc_code')->get();

        if ($request->isfirst == 1) {
            $loi_list = DB::table('letter_of_indent as loi')->where('loi.gl_acc_id', $gl_acc)->where('loi.loi_no', '!=', $loiNo)
                ->select('loi.loi_no')
                ->leftJoin('request_for_purchase_loi AS rfp', 'loi.loi_no', '=', 'rfp.loi_no')
                ->whereNull('rfp.loi_no')
                ->where('loi.admin_approval', 'Approved')
                ->get();
            $data['list'] = $loi_list;
            $data['isfirst'] = 1;
        } else {
            $data['isfirst'] = 0;
        }

        // dd($loi_list);

        return response()->json([
            'lst' => $data,
            'letter_of_indent' => $letterOfIndent,
            'gl_list' => $gl_list,
            'company_codes' => $company_list,
            'append_row' => $add,
            'itemDetails' => $itemDetails,
            'randnumber' => $randnumber,
            'random_number' => rand() // Generating a random number
        ]);
    }




    // public function requestForPurchaseList()
    // {




    //     // dd($rfpDataList);

    //     return view('accounts.finance.purchase_management_system.request_for_purchase.list', compact('rfpDataList'));
    // }



    public function requestForPurchasePdf($id)
    {

        // dd($id);
        $rfp = DB::table('request_for_purchase as rfp')
            ->leftJoin('acc_companies as acc_comp', 'rfp.company_code', '=', 'acc_comp.company_code')
            ->leftJoin('acc_financial_year as acc_fy', 'rfp.budget_year', '=', 'acc_fy.financial_year_code')

            // ->join('acc_budget_group_accounts as acc_bgt', 'loi.group_acc_id', '=', 'acc_bgt.budget_group_acc_code')
            ->leftJoin('acc_gl_accounts as acc_gl', 'rfp.gl_acc_id', '=', 'acc_gl.gl_acc_code')
            ->select(
                'acc_comp.company_name',
                'acc_fy.financial_year as year_name',
                // 'acc_op.project_name',
                // 'acc_inst.institute_name',
                // 'acc_fac.faculty_name',
                // 'acc_bgt.budget_group_acc as budget_name',
                'acc_gl.gl_acc as gl_name',
                'rfp.*'
            )
            ->where('rfp.rfp_no', $id)
            // ->distinct()
            ->get();



        foreach ($rfp as $key => $item) {
            $items = DB::table('request_for_purchase_loi as rfp_dtl')
                ->select(
                    'rfp_dtl.*',
                    'ac.department_name',
                    'ac.faculty_code',
                    'ac.faculty_name',
                    'acc_op.project_name',
                    'acc_inst.institute_name',
                    'ai.item as item_name'
                )
                ->leftJoin('acc_items as ai', 'ai.item_code', '=', 'rfp_dtl.item_code')
                ->leftJoin('acc_operating_units as acc_op', 'rfp_dtl.project_id', '=', 'acc_op.project_code')
                ->leftJoin('acc_institute as acc_inst', 'rfp_dtl.institute_id', '=', 'acc_inst.institute_code')
                ->leftJoin('acc_department as ac', 'rfp_dtl.department_id', '=', 'ac.department_code')
                ->where('rfp_dtl.ref_id', $item->id)
                ->get();


            $rfp[$key]->items = $items->toArray();
        }


        $rfp[0]->emp_name = Auth::user()->emp_name;
        $rfp[0]->emp_id = Auth::user()->emp_id;

        // dd($rfp);

        $data = [
            'rfp' => $rfp[0]
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.purchase_management_system.request_for_purchase.pdf', $data)->setPaper('a4', 'portrait');

        return $pdf->stream('request_for_purchase.pdf');
    }


    public function letterOfIndentStoreList()
    {
        $loiDataList = DB::table('letter_of_indent as loi')
            ->join('acc_companies as acc_comp', 'loi.company_code', '=', 'acc_comp.company_code')
            ->join('acc_financial_year as acc_fy', 'loi.budget_year', '=', 'acc_fy.financial_year_code')
            // ->join('acc_operating_units as acc_op', 'loi.project_id', '=', 'acc_op.project_code')
            ->leftJoin('employees as emp', 'emp.emp_id', '=', 'loi.updated_by')

            ->join('acc_institute as acc_inst', 'loi.institute_id', '=', 'acc_inst.institute_code')
            // ->join('acc_faculties as acc_fac', 'loi.faculty_id', '=', 'acc_fac.faculty_code')
            // ->join('acc_budget_group_accounts as acc_bgt', 'loi.group_acc_id', '=', 'acc_bgt.budget_group_acc_code')
            ->leftJoin('acc_gl_accounts as acc_gl', 'loi.gl_acc_id', '=', 'acc_gl.gl_acc_code')
            ->select(
                'acc_comp.company_name',
                'acc_fy.financial_year as year_name',
                // 'acc_op.project_name',
                'acc_inst.institute_name',
                'acc_inst.project_code',
                'acc_inst.project_name',
                'acc_inst.faculty_code',
                'acc_inst.faculty_name',
                'emp.emp_name',
                // 'acc_fac.faculty_name',
                // 'acc_bgt.budget_group_acc as budget_name',
                'acc_gl.gl_acc as gl_name',
                'loi.*'
            )
            ->where('loi.admin_approval', '=', 'Approved')
            ->orderBy('loi.id', 'DESC')
            ->get();



        // dd($loiDataList);

        return view('accounts.finance.purchase_management_system.letter_of_indent.store_list', compact('loiDataList'));
    }
    public function submitRequestPurchase(Request $request)
    {
        // dd($request->all());
        $rules = [];
        $customMessages = [];

        $validator = Validator::make($request->all(), $rules, $customMessages);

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

        $status = '';
        $message = '';

        $userprofile = $request->session()->get('userinfo');

        if ($request->has('submit_type')) {
            if ($request->submit_type === 'save') {
                $status = 'Active';
                $message = 'Saved';
            } elseif ($request->submit_type === 'save_as_draft') {
                $status = 'Draft';
                $message = 'Saved as Draft';
            }
        }

        $filteredPurchase = array_filter($request->purchase, function ($item) {
            return isset($item['issue_qty']) && $item['issue_qty'] > 0;
        });

        $filteredPur = array_filter($request->purchase, function ($item) {
            return isset($item['total_qty']) && $item['total_qty'] > 0;
        });
        // dd($filteredPur);
        // dd($request->all());



        if (!empty($filteredPurchase)) {
            try {
                DB::beginTransaction();

                $uniqueLoiNos = [];
                $projectIdForLoi = [];
                $descriptionForLoi = [];

                foreach ($filteredPurchase as $purchase) {
                    if ($purchase['loi_no']) {
                        if (!array_key_exists($purchase['loi_no'], $uniqueLoiNos)) {
                            $uniqueLoiNos[$purchase['loi_no']] = $purchase['institute_id'];
                            $projectIdForLoi[$purchase['loi_no']] = $purchase['project_id'];
                            $descriptionForLoi[$purchase['loi_no']] = $purchase['description'];
                        }
                    }
                }
                // dd($descriptionForLoi);
                $insertedIds = [];
                foreach ($uniqueLoiNos as $loi_no => $institute_id) {

                    $formData_OfSR = [
                        'sr_no' => DB::table('acc_store_requisition')->max('sr_no') + 1 ?: 1,
                        'requisition_date' => $request->input('date') ? Carbon::parse($request->input('date'))->format('d-m-Y') : null,
                        'company_code' => $request->input('company_code') ?: null,
                        'project_code' => $projectIdForLoi[$loi_no] ?? null,
                        'institute_code' => $institute_id ?: null,
                        'items' => count(array_filter($filteredPurchase, function ($purchase) use ($loi_no) {
                            return $purchase['loi_no'] == $loi_no;
                        })) ?: null,
                        'type' => 'RFP',
                        'description' => $descriptionForLoi[$loi_no] ?? null,
                        'rfp_no' => is_numeric($request->input('rfp_no')) ? (int) $request->input('rfp_no') : null,
                        'loi_no' => $loi_no,
                        'created_at' => Carbon::now(),
                        'created_by' => Auth::id(),
                    ];

                    $insertedIds[$loi_no] = DB::table('acc_store_requisition')->insertGetId($formData_OfSR);
                }

                if ($request->has('purchase') && is_array($request->purchase) && !empty($filteredPurchase)) {
                    foreach ($filteredPurchase as $item) {
                        if (isset($insertedIds[$item['loi_no']])) {
                            DB::table('acc_store_requisition_items')->insert([
                                'sr_id' => $insertedIds[$item['loi_no']],
                                'department_code' => $item['department_id'],
                                'item_code' => $item['item_code'],
                                'requested_qty' => $item['issue_qty'],
                                'created_at' => Carbon::now()
                            ]);
                        }
                    }
                }

                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                \Log::error('Failed to insert data: ' . $e->getMessage());
                throw $e;
            }
        }

        if (!empty($filteredPur)) {

            $formData = [
                'posting_date' => $request->input('date') ? Carbon::parse($request->input('date'))->format('Y-m-d') : null,
                'budget_year' => $request->input('budget_year') ?: null,
                // 'budget_status_by_total_cost' => $request->input('budget_status_by_total_cost') ?: '0',
                // 'budget_short_by_rs' => $request->input('budget_short_by_rs') ?: '0',
                'company_code' => $request->input('company_code') ?: null,
                // 'group_acc_id' => $request->input('group_acc_id') ?: null,
                'gl_acc_id' => $request->input('gl_acc_id') ?: null,
                'total_of_required_qty' => $request->input('totalInput1') ?: null,
                'total_of_issue_qty' => $request->input('totalInput2') ?: null,
                'total_of_total_qty' => $request->input('totalInput3') ?: null,
                // 'total_of_qty_available_in_store' => $request->input('totalInput2') ?: 0,
                // 'total_of_price_of_last_item_purchased' => $request->input('totalInput3') ?: 0,
                // 'total_of_total_cost_by_last_item_purchased' => $request->input('totalInput4') ?: 0,
                // 'total_of_budget_available' => $request->input('totalInput5') ?: 0,
                'status' => 'Active',
                'created_by' => $userprofile->emp_id
                // 'updated_by' => $userprofile->emp_id,
            ];
            // dd($formData);
        }
        if ($request->submit_type !== 'save_as_draft') {
            $maxRfp = DB::table('request_for_purchase')
                ->selectRaw('MAX(TO_NUMBER(rfp_no)) as max_rfp_no')
                ->value('max_rfp_no');
            $formData['rfp_no'] = $maxRfp ? strval($maxRfp + 1) : '1';
        }

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->all()
            ]);
        }

        try {
            DB::beginTransaction();

            if ($request->has('purchase') && is_array($request->purchase) && !empty($filteredPur)) {
                $insertedId = DB::table('request_for_purchase')->insertGetId($formData);
                foreach ($request->purchase as $index => $row) {
                    // dd($row['total_qty']);


                    $tableData = [
                        'ref_id' => $insertedId,
                        'loi_no' => $row['loi_no'],
                        'project_id' => $row['project_id'],
                        'institute_id' => $row['institute_id'],
                        'faculty_id' => $row['faculty_id'],
                        'department_id' => $row['department_id'],
                        'description' => $row['description'],
                        'item_name' => $row['item_name'],
                        'item_code' => $row['item_code'],
                        // 'fixed_assets_tag_no' => $row['fixed_assets_tag_no'],
                        'measurement_of_unit_code' => $row['measurement_of_unit_code'],
                        'total_qty' => $row['total_qty'],
                        // 'qty_available_in_store' => $row['qty_available_in_store'],
                        'required_qty' => $row['required_qty'],
                        'issue_qty' => $row['issue_qty'],
                        'reject_qty' => $row['reject_qty'],
                        'brand' => $row['brand'],
                        'item_specification' => $row['item_specification'],
                        // 'price_of_last_item_purchased' => $row['price_of_last_item_purchased'],
                        // 'ttl_cost_by_lst_item_purchased' => $row['ttl_cost_by_lst_item_purchased'],
                        // 'budget_available' => $row['budget_available'],
                        // 'budget_status_by_item' => $row['budget_status_by_item'],
                        // 'verification_by_store' => isset($row['verification_by_store']) ?? 1,
                        'admin_approval_status_code' => $row['admin_approval_status_code'],
                        // 'reject_reason' => $row['reject_reason'],
                    ];
                    // dd($tableData);


                    $insertedtableData = DB::table('request_for_purchase_loi')->insert($tableData);
                    if (!$insertedtableData) {
                        throw new \Exception('Failed to insert row ' . ($index + 1));
                    }
                }
            }

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Request for Purchase is Saved Successfully!'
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

    // public function grn(Request $request)
    // {
    //     $r_comp_code = '';

    //     $grn_no = DB::table('goods_received_note')->max('grn_no');
    //     $grn_no = str_pad($grn_no + 1, 7, "0", STR_PAD_LEFT);

    //     return view('accounts.finance.store.goods_received_note', compact('r_comp_code', 'grn_no'));
    // }
    public function grn(Request $request)
    {
        try {
            $r_comp_code = '';

            $grn_no = DB::table('goods_received_note')->max('grn_no');
            $grn_no = $grn_no + 1;

            // Get the list of active LOIs
            // $po_list = DB::table('purchase_order')
            //     ->where('status', 'Active')
            //     ->select('po_no')
            //     ->get();

            $goodsreceivednote = DB::table('goods_received_note as grn')
                ->leftJoin('acc_type_of_inventory as inv', 'grn.inventory_type_code', '=', 'inv.type_code')
                ->leftJoin('acc_gl_accounts as gl_code', 'grn.gl_acc_code', '=', 'gl_code.gl_acc_code')
                ->select('grn.id', 'grn.grn_no', 'grn.posting_date', 'grn.company_code', 'grn.gl_acc_code', 'grn.inventory_type_code', 'grn.invoice_no', 'grn.dc_no', 'grn.delivery_date', 'grn.invoice_date', 'grn.status', 'inv.type_name', 'grn.created_by', 'gl_code.gl_acc')
                ->orderBy('grn.id', 'DESC')
                ->get();

            // dd($goodsreceivednote);

            $po_list = DB::table('purchase_order')
                ->join('purchase_order_items', 'purchase_order.id', '=', 'purchase_order_items.po_id')
                ->where('purchase_order.status', 'Active')
                ->select(
                    'purchase_order.po_no',
                    DB::raw('SUM(purchase_order_items.required_qty) as total_required_qty'),
                    DB::raw('SUM(NVL(purchase_order_items.received_qty, 0)) as total_received_qty'),
                    DB::raw('SUM(purchase_order_items.required_qty) - SUM(NVL(purchase_order_items.received_qty, 0)) as total_qty_received')
                )
                ->groupBy('purchase_order.po_no')
                ->havingRaw('SUM(purchase_order_items.required_qty) - SUM(NVL(purchase_order_items.received_qty, 0)) > 0')
                ->get();


            $type_of_inventory = DB::table('acc_type_of_inventory')->select('*')->get();



            // dd($po_list);
            return view(
                'accounts.finance.store.goods_received_note',
                compact(
                    'po_list',
                    'goodsreceivednote',
                    'type_of_inventory',
                    'r_comp_code',
                    'grn_no'
                )
            );
        } catch (Exception $e) {
            return response()->json('exception/error');
        }
    }

    public function GoodsReceivedNotePdf($id)
    {

        $grn = DB::table('goods_received_note as grn')
            ->leftJoin('acc_gl_accounts as gl_code', 'grn.gl_acc_code', '=', 'gl_code.gl_acc_code')
            ->leftJoin('acc_vendor_profile as avp', 'avp.id', '=', 'grn.vendor_id')
            ->leftJoin('acc_type_of_inventory as inv', 'grn.inventory_type_code', '=', 'inv.type_code')
            ->leftJoin('acc_companies as ac', 'ac.company_code', '=', 'grn.company_code')
            ->select('grn.id', 'grn.grn_no', 'grn.posting_date', 'grn.company_code', 'grn.gl_acc_code', 'grn.inventory_type_code', 'grn.invoice_no', 'grn.dc_no', 'grn.delivery_date', 'grn.invoice_date', 'grn.status', 'grn.vendor_id', 'grn.description', 'grn.remarks', 'grn.total_amount_of_qty_received', 'grn.ttl_of_total_purchase_price', 'grn.created_by', 'grn.created_at', 'inv.type_name', 'gl_code.gl_acc', 'avp.owner_name', 'ac.company_name')->where('grn.grn_no', $id)->get();

        // dd($grn);

        foreach ($grn as $key => $item) {
            $items = DB::table('goods_received_note_voucher as grnv')
                ->select('grnv.*', 'ac.department_name', 'inst.institute_name')
                ->leftJoin('acc_department as ac', 'ac.department_code', 'grnv.department_id')
                ->leftJoin('acc_institute as inst', 'inst.institute_code', 'grnv.institute_id')
                ->where('grnv.grn_id', $item->id)->get();

            // Convert the $items collection to an array and assign it to a new property
            $grn[$key]->items = $items->toArray();
        }

        $grn[0]->emp_name = Auth::user()->emp_name;
        $grn[0]->emp_id = Auth::user()->emp_id;

        $data = [
            'grn' => $grn[0]
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.store.goods_received_note_pdf', $data)->setPaper('a4', 'potrait');

        return $pdf->stream('goods-received-note.pdf');
    }


    public function get_vendorcompany_dropdown(Request $request)
    {
        $input = $request->all();

        $vendor = DB::table('acc_vendor_profile')->where('assign_company', $input['company_code'])->get();

        $vendorCompany_dropdown = '';
        $vendorCompany_dropdown .= '<option value="">Select Vendor Company</option>';
        foreach ($vendor as $row) {
            $vendorCompany_dropdown .= '<option value="' . $row->id . '">' . $row->vendor_company_name . '-(' . $row->id . ')</option>';
        }

        return response()->json([
            'vendorCompany' => $vendorCompany_dropdown
        ]);
    }

    // public function GoodsReceivedNote_appendrow(Request $request)
    // {
    //     $add = '';
    //     $randnumber = rand(0, 10) . time();
    //     $input = $request->all();

    //     $items = DB::table('acc_items')
    //         ->join('acc_sub_gl_accounts', 'acc_items.SUB_GL_ACC_CODE', '=', 'acc_sub_gl_accounts.SUB_GL_ACC_CODE')
    //         ->join('acc_budget_group_accounts', 'acc_sub_gl_accounts.GROUP_ACC_BUDGETING', '=', 'acc_budget_group_accounts.budget_group_acc_code')
    //         ->where('acc_budget_group_accounts.budget_group_acc_code', $input['group_acc_code'])
    //         ->select('acc_items.item_code', 'acc_items.item')
    //         ->get();

    //     $suggestions = $items->pluck('item')->toArray();
    //     $itemDetails = $items->toArray();

    //     $project_dropdown = '<option value="">Select Project</option>';
    //     $institute_dropdown = '<option value="">Select Institute</option>';
    //     $faculty_dropdown = '<option value="">No Faculty Found</option>';
    //     $dept_dropdown = '<option value="">Select Department</option>';

    //     if (isset($input['company_code'])) {
    //         $project = DB::table('acc_operating_units')->where('company_code', $input['company_code'])->get();

    //         foreach ($project as $row) {
    //             $project_dropdown .= '<option value="' . $row->project_code . '">' . $row->project_name . ' - (' . $row->project_code . ')</option>';
    //         }
    //     }

    //     if (isset($input['p_code'])) {
    //         $institute = DB::table('acc_institute')->where('project_code', $input['p_code'])->get();

    //         foreach ($institute as $row) {
    //             $institute_dropdown .= '<option value="' . $row->institute_code . '">' . $row->institute_name . ' - (' . $row->institute_code . ')</option>';
    //         }
    //     }

    //     if (isset($input['institute_code'])) {
    //         $faculty = DB::table('acc_institute')->where('institute_code', $input['institute_code'])->first();

    //         if ($faculty) {
    //             $faculty_dropdown = '<option value="' . $faculty->faculty_code . '">' . $faculty->faculty_name . ' - (' . $faculty->faculty_code . ')</option>';
    //         }
    //     }

    //     if (isset($input['f_code'])) {
    //         $dept = DB::table('acc_department')->where('faculty_code', $input['f_code'])->get();

    //         foreach ($dept as $row) {
    //             $dept_dropdown .= '<option value="' . $row->department_code . '">' . $row->department_name . ' - (' . $row->department_code . ')</option>';
    //         }
    //     }

    //     $add .= '<tr>';
    //     $add .= '<td style="text-align:center;padding: 18px;">';
    //     $add .= '<input type="checkbox" class="deleteRowbyCheckbox">';
    //     $add .= '</td>';
    //     $add .= '<td align="center">';
    //     $add .= '<input type="number" name="voucher[' . $input['count'] . '][po_no]" style="min-width: 124px" placeholder="PO No." class="form-control submitted" style="min-width: 124px">';
    //     $add .= '</td>';
    //     $add .= '<td align="center">';
    //     $add .= '<select class="form-select custom-select select2 " style="text-align:center;" name="voucher[' . $input['count'] . '][project_id]">';
    //     $add .= '<option value="">Select</option>';
    //     $add .= $project_dropdown;
    //     $add .= '</select>';
    //     $add .= '</td>';
    //     $add .= '<td align="center">';
    //     $add .= '<select class="form-select custom-select select2 " style="text-align:center;" name="voucher[' . $input['count'] . '][institute_id]">';
    //     $add .= '<option value="">Select</option>';
    //     $add .= $institute_dropdown;
    //     $add .= '</select>';
    //     $add .= '<div style="display: none !important">';
    //     $add .= '<select class="form-select custom-select select2 ">';
    //     $add .= '<option value="">--------- Select ---------</option>';
    //     $add .= $faculty_dropdown;
    //     $add .= '</select>';
    //     $add .= '</div>';
    //     $add .= '</td>';
    //     $add .= '<td align="center">';
    //     $add .= '<select class="form-select custom-select select2 " style="text-align:center;" name="voucher[' . $input['count'] . '][department_id]">';
    //     $add .= '<option value="">Select</option>';
    //     $add .= $dept_dropdown;
    //     $add .= '</select>';
    //     $add .= '</td>';
    //     $add .= '<td align="center">';
    //     $add .= '<input type="text" class="form-control submitted" style="min-width: 140px" name="voucher[' . $input['count'] . '][item_code]" placeholder="Item Code..." readonly>';
    //     $add .= '</td>';
    //     $add .= '<td align="center">';
    //     $add .= '<input type="text" class="expened-text" name="voucher[' . $input['count'] . '][item]" placeholder="Choose Item...">';
    //     $add .= '</td>';
    //     $add .= '<td align="center">';
    //     $add .= '<input type="text" name="voucher[' . $input['count'] . '][brand]" placeholder="Brand" class="expened-text">';
    //     $add .= '</td>';
    //     $add .= '<td align="center">';
    //     $add .= '<input type="text" placeholder="Measurement of Unit" readonly class="form-control submitted" style="min-width: 150px">';
    //     $add .= '<input type="hidden" name="voucher[' . $input['count'] . '][measurement_of_unit_code]">';
    //     $add .= '</td>';
    //     $add .= '<td align="center">';
    //     $add .= '<div class="quantity">';
    //     $add .= '<button class="minus" type="button" aria-label="Decrease">&minus;</button>';
    //     $add .= '<input type="number" minlength="0" class="input-box input1" name="voucher[' . $input['count'] . '][qty_received]" placeholder="0.00" inputattr="' . $randnumber . '" min="1">';
    //     $add .= '<button class="plus" type="button" aria-label="Increase">&plus;</button>';
    //     $add .= '</div>';
    //     $add .= '</td>';
    //     $add .= '<td align="center">';
    //     $add .= '<input type="number" name="voucher[' . $input['count'] . '][qty_price]" placeholder="0.00" min="1" style="min-width: 124px" minlength="0" class="form-control submitted input3" inputattr="' . $randnumber . '">';
    //     $add .= '</td>';
    //     $add .= '<td align="center">';
    //     $add .= '<input type="number" name="voucher[' . $input['count'] . '][total_purchase_price]" placeholder="0.00" min="1" minlength="0" class="form-control submitted input4" inputattr="' . $randnumber . '" readonly >';
    //     $add .= '</td>';
    //     $add .= '<td align="center">';
    //     $add .= '<input type="text" name="voucher[' . $input['count'] . '][item_specification]" placeholder="Item Specification" class="expened-text">';
    //     $add .= '</td>';
    //     $add .= '<td align="center" class="d-none">';
    //     $add .= '<input type="text" name="voucher[' . $input['count'] . '][satisfactory_comment]" placeholder="Satisfactory Comments" class="expened-text">';
    //     $add .= '</td>';
    //     $add .= '</tr>';

    //     return response()->json([
    //         'itemDetails' => $itemDetails,
    //         'append_row' => $add,
    //         'randnumber' => $randnumber,
    //         'suggestions' => $suggestions,
    //         'random_number' => rand() // Generating a random number
    //     ]);
    // }

    public function fetchPoforGrn(Request $request)
    {
        $po_no = $request->input('poNo');
        $add = '';
        $randnumber = rand(0, 10) . time();

        $input = $request->all();
        $count = $input['count'];
        $purchaseOrder = DB::table('purchase_order')
            ->where('po_no', $po_no)
            ->first();

        if (!$purchaseOrder) {
            return response()->json(['error' => 'Purcahse Order not found for this PO No'], 404);
        }
        $purchaseOrderDtl = DB::table('purchase_order')
            ->join('purchase_order_items', 'purchase_order.id', '=', 'purchase_order_items.po_id')
            ->join('acc_items', 'acc_items.item_code', '=', 'purchase_order_items.item_code')
            ->where('purchase_order.po_no', $po_no)
            // ->where('purchase_order_items.status', 'Active')
            ->select(
                'purchase_order_items.*',
                'purchase_order.*',
                'acc_items.item_code as tbl_item_code',
                'acc_items.item',
                'purchase_order_items.id as id',
                'acc_items.sub_gl_acc_code',
                'acc_items.measurement_of_unit_code',
                DB::raw('required_qty - NVL(received_qty, 0) AS total_qty_received')
            )
            // ->whereRaw('required_qty - NVL(received_qty, 0) > 0')
            ->get();


        $purchaseOrder->products = $purchaseOrderDtl;


        $itemsdtl = DB::table('acc_items as item')
            ->join('acc_sub_gl_accounts as sub_gl', 'item.SUB_GL_ACC_CODE', '=', 'sub_gl.SUB_GL_ACC_CODE')
            ->where('sub_gl.gl_acc', $purchaseOrder->products[0]->gl_acc_code)
            ->select('item.item_code', 'item.item', 'sub_gl.gl_acc', 'item.measurement_of_unit_code')
            ->get();


        $itemDetails = $itemsdtl->toArray();


        $project_dropdown = '';
        $institute_dropdown = '';
        $faculty_dropdown = '';

        // dd($purchaseOrderDtl);

        foreach ($purchaseOrderDtl as $index => $product) {

            $facultyIddpt = $product->faculty_id;
            $departmentId = $product->department_id;
            $itemCode = $product->item_code;
            $glCode = $product->gl_acc_code;


            // dd($glCode);



            $selectedProjectId = $product->project_id;
            $selectedInstituteId = $product->institute_id;
            $facultyId = $product->faculty_id;
            $departmentId = $product->department_id;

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

            $item = DB::table('acc_items as item')
                ->join('acc_sub_gl_accounts as sub_gl', 'item.SUB_GL_ACC_CODE', '=', 'sub_gl.SUB_GL_ACC_CODE')
                // ->where('sub_gl.gl_acc', $glCode)
                ->where('item.item_code', $itemCode)
                ->select('item.item_code', 'item.item', 'sub_gl.gl_acc', 'item.measurement_of_unit_code')
                ->first();


            $itemDropdown = '';

            if ($item) {
                $itemDropdown = '<option value="' . $item->item_code . '" selected>' . $item->item . '</option>';
            } else {
                $itemDropdown = '<option value="" selected>No Item found</option>';
            }

            if (empty($itemDropdown)) {
                $itemDropdown = '<option value="" selected>No Item found</option>';
            }



            $selectedDepartment = DB::table('acc_department')
                ->where('faculty_code', $facultyIddpt)
                ->where('department_code', $departmentId)
                ->first();


            $dept_dropdown = '';
            if ($selectedDepartment) {
                $dept_dropdown .= '<option value="' . $selectedDepartment->department_code . '" selected>' . $selectedDepartment->department_name . ' - (' . $selectedDepartment->department_code . ')</option>';
            } else {
                $dept_dropdown .= '<option value="" selected>No Department Found</option>';
            }
            if (empty($dept_dropdown)) {
                $dept_dropdown = '<option value="" selected>No Item found</option>';
            }
            $unit_price = $product->unit_price ?? 0;
            $discount = $product->discount ?? 0;

            $after_discount = $unit_price - $discount;

            $unit_price_after_discount = $after_discount;
            $total_purchased_price = $product->total_qty_received * $unit_price_after_discount;

            // dd($total_purchased_price);


            $add .= '<tr>';
            $add .= '<td style="text-align:center;padding: 18px;">';
            $add .= '<input type="checkbox" class="deleteRowbyCheckbox">';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<input type="text" value="' . $product->po_no . '" readonly name="items[' . $count . '][po_no]" class="submitted expened-text">';
            $add .= '<input type="hidden" value="' . $product->id . '" name="items[' . $count . '][id]" >';
            $add .= '<input type="hidden" value="' . $product->rfq_no . '" name="items[' . $count . '][rfq_no]" >';
            $add .= '<input type="hidden" value="' . $product->loi_no . '" name="items[' . $count . '][loi_no]" >';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<select class="form-select custom-select submitted select2" id="proj_lst' . $po_no . '' . $index . '" style="text-align:center;display: table !important;" name="items[' . $count . '][project_id]">';
            $add .= '<option value="">Select</option>';
            $add .= $project_dropdown;
            $add .= '</select>';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<select class="form-select custom-select submitted select2" id="fac_lst' . $po_no . '' . $index . '" style="text-align:center;display: table !important;" name="items[' . $count . '][faculty_id]">';
            $add .= '<option value="">Select</option>';
            $add .= $faculty_dropdown;
            $add .= '</select>';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<select class="form-select custom-select submitted select2" id="inst_lst' . $po_no . '' . $index . '" style="text-align:center;display: table !important;" name="items[' . $count . '][institute_id]">';
            $add .= '<option value="">Select</option>';
            $add .= $institute_dropdown;
            $add .= '</select>';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<select class="form-select custom-select submitted select2" id="dpt_lst' . $po_no . '' . $index . '" style="text-align:center;display: table !important;" name="items[' . $count . '][department_id]">';
            $add .= '<option value="">Select</option>';
            $add .= $dept_dropdown;
            $add .= '</select>';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<input type="text" class="submitted expened-text" value="' . $product->item_code . '"  readonly id="itemCode' . $po_no . '' . $index . '" placeholder="Item Code...">';
            $add .= '<input type="hidden" class="submitted expened-text" value="' . $product->item . '"  name="items[' . $count . '][item_name]" readonly id="itemName' . $po_no . '' . $index . '" placeholder="Item Name...">';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<select class="submitted form-select custom-select select2 searchInput item_input submitted"style="text-align:center;" id="searchInput' . $po_no . '' . $index . '" name="items[' . $count . '][item_code]">';
            $add .= '<option value="">--------- Select ---------</option>';
            $add .= $itemDropdown;
            $add .= '</select>';
            $add .= '</td>';
            $add .= '<td align="center" >';
            $add .= '<input type="text" value="' . $product->brand . '" readonly name="items[' . $count . '][brand]" class="expened-text submitted">';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<input type="text" name="items[' . $count . '][measurement_of_unit_code]" value="' . $product->measurement_of_unit_code . '" readonly id="measurementUnitCode' . $po_no . '' . $index . '" class="expened-text submitted">';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<div class="quantity">';
            // $add .= '<input type="hidden" id="input110' . $randnumber . '"  value="' . $product->total_qty_received . '" min="0" name="items[' . $count . '][qty_issued]" style="width: 100px !important" class="input-box  submitted">';
            $add .= '<input type="number" id="input10' . $randnumber . '"  value="' . $product->total_qty_received . '" max="' . $product->total_qty_received . '" min="0" name="items[' . $count . '][received_qty]" style="width: 100px !important" class="input1 input-box  submitted">';
            $add .= '</div>';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<input type="number" value="' . $product->unit_price . '" readonly id="input70' . $po_no . '' . $index . '" class="form-control submitted" placeholder="0.00" min="0" style="min-width: 124px" minlength="0">';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<input type="number" name="items[' . $count . '][unit_price_after_discount]" value="' . $unit_price_after_discount . '" readonly id="input30' . $po_no . '' . $index . '" class="input3 form-control submitted" inputattr="0" placeholder="0.00" min="0" style="min-width: 124px" minlength="0">';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<input type="number" name="items[' . $count . '][total_purchase_price]" value="' . $total_purchased_price . '" readonly id="input40' . $po_no . '' . $index . '" class="form-control input4 submitted" inputattr="0" placeholder="0.00" min="0" style="min-width: 124px" minlength="0">';
            $add .= '</td>';
            $add .= '<td align="center" >';
            $add .= '<input type="text" value="' . $product->item_specification . '" readonly name="items[' . $count . '][item_specification]" class="expened-text submitted">';
            $add .= '</td>';
            // $add .= '<td align="center" class="d-none">';
            // $add .= '<input type="text" name="items[0][satisfactory_comment]"placeholder="Satisfactory Comments" class="expened-text submitted" >';
            // $add .= '</td>';
            $add .= '</tr>';
            $count++;
        }

        $gl_acc = DB::table('purchase_order')->where('po_no', $po_no)->pluck('gl_acc_code')->first();
        $vendor_id = DB::table('purchase_order')->where('po_no', $po_no)->pluck('vendor_id')->first();
        $company_list = DB::select('select * from acc_companies');
        $gl_list = DB::table('acc_gl_accounts')->select('gl_acc', 'gl_acc_code')->get();
        $vendor_list = DB::table('acc_vendor_profile')->select('vendor_company_name', 'id')->get();
        // dd($gl_list);

        if ($request->isfirst == 1) {
            $rfp_list = DB::table('purchase_order')
                ->join('purchase_order_items', 'purchase_order.id', '=', 'purchase_order_items.po_id')
                ->where('purchase_order.gl_acc_code', $gl_acc)
                ->where('purchase_order.vendor_id', $vendor_id)
                ->where('purchase_order.po_no', '!=', $po_no)
                ->where('purchase_order.status', 'Active')
                ->select(
                    'purchase_order_items.required_qty',
                    'purchase_order_items.received_qty',
                    'purchase_order.po_no',
                    DB::raw('required_qty - NVL(received_qty, 0) AS total_qty_received')
                )
                ->whereRaw('required_qty - NVL(received_qty, 0) > 0')
                ->distinct('purchase_order.po_no')
                ->get();

            $data['list'] = $rfp_list;
            $data['isfirst'] = 1;
        } else {
            $data['isfirst'] = 0;
        }

        return response()->json([
            'purchase_order' => $purchaseOrder,
            'lst' => $data,
            'gl_list' => $gl_list,
            'vendor_list' => $vendor_list,
            'company_codes' => $company_list,
            'append_row' => $add,
            'itemDetails' => $itemDetails,
            'randnumber' => $randnumber,
            'po_no' => $po_no,
            'random_number' => rand() // Generating a random number
        ]);
    }



    public function submitGoodsReceivedNote(Request $request)
    {
        // dd($request->all());
        $rules = [];
        $customMessages = [];
        $deliveryNo = $request->input('dc_no');
        $deliveryDate = $request->input('delivery_date');

        if (empty($deliveryNo)) {
            return response()->json([
                'status' => false,
                'message' => ['Dc No is Required! Please enter Dc No. !']
            ]);
        }

        if (empty($deliveryDate)) {
            return response()->json([
                'status' => false,
                'message' => ['Delivery Date is Required! Please select Delivery Date !']
            ]);
        }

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

        $status = '';
        $message = '';

        $userprofile = $request->session()->get('userinfo');

        if ($request->has('submit_type')) {
            if ($request->submit_type === 'save') {
                $status = 'Active';
                $message = 'Saved';
            } elseif ($request->submit_type === 'save_as_draft') {
                $status = 'Draft';
                $message = 'Saved as Draft';
            }
        }
        $fileName = [];

        if ($request->hasFile('dc_doc')) {
            $file = $request->file('dc_doc');

            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $file->getClientOriginalExtension();

            $destinationPath = public_path('goods_received_note');

            $fileName = $originalName . '.' . $extension;
            $counter = 1;
            while (file_exists($destinationPath . '/' . $fileName)) {
                $fileName = $originalName . '_' . $counter . '.' . $extension;
                $counter++;
            }
            $file->move($destinationPath, $fileName);

        }

        if (empty($fileName)) {
            return response()->json([
                'status' => false,
                'message' => ['DC is Required! Please upload the pdf-------- of delivery challan.']
            ]);
        }
        // dd($fileName);

        $formData = [
            'posting_date' => $request->input('posting_date') ? Carbon::parse($request->input('posting_date'))->format('Y-m-d') : null,
            'company_code' => $request->input('company_code') ?: null,
            'invoice_no' => $request->input('invoice_no') ?: null,
            'vendor_id' => $request->input('vendor_id') ?: null,
            'inventory_type_code' => $request->input('inventory_type_code') ?: null,
            'invoice_date' => $request->input('invoice_date') ? Carbon::parse($request->input('invoice_date'))->format('Y-m-d') : null,
            'gl_acc_code' => $request->input('gl_acc_code') ?: null,
            'dc_no' => $request->input('dc_no') ?: null,
            'description' => $request->input('description') ?: null,
            'delivery_date' => $request->input('delivery_date') ? Carbon::parse($request->input('delivery_date'))->format('Y-m-d') : null,
            'remarks' => $request->input('remarks') ?: null,
            'total_amount_of_qty_received' => $request->input('totalInput1') ?: null,
            'TTL_OF_TOTAL_PURCHASE_PRICE' => $request->input('totalInput2') ?: null,
            'saved_as' => $status,
            'file' => $fileName ?? [],
            'created_at' => Carbon::now(),
            'created_by' => $userprofile->emp_id,
            'updated_by' => $userprofile->emp_id,
        ];

        $formDataOf_SR = [
            'sr_no' => $sr_no = DB::table('acc_store_requisition')->max('sr_no') + 1 ?: 1,
            'requisition_date' => $request->input('posting_date') ? Carbon::parse($request->input('posting_date'))->format('d-m-Y') : null,
            'company_code' => $request->input('company_code') ?: null,
            'project_code' => $request->input('items.0.project_id') ?: null,
            'institute_code' => $request->input('items.0.institute_id') ?: null,
            'type_code' => $request->input('inventory_type_code') ?: null,
            'items' => count($request->items) ?: null,
            'type' => 'GRN',
            'description' => $request->input('description') ?: null,
            'loi_no' => is_numeric($request->input('items.0.loi_no')) ? (int) $request->input('items.0.loi_no') : null,
            'created_at' => Carbon::now(),
            'created_by' => Auth()->id(),
        ];

        $rules = [
            'sr_no' => 'required|integer',
            'requisition_date' => 'nullable|date_format:d-m-Y',
            'company_code' => 'nullable|string',
            'project_code' => 'nullable|string',
            'institute_code' => 'nullable|string',
            'items' => 'nullable|integer|min:1',
            'loi_no' => 'nullable|integer',
            'created_at' => 'required|date',
            'created_by' => 'required|integer',
        ];

        $validator = Validator::make($formDataOf_SR, $rules);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 400);
        }


        // dd($formDataOf_SR);


        // dd($formData);

        // $formData['file'] = implode(',', $uploadedFiles);

        if ($request->submit_type !== 'save_as_draft') {
            $formData['grn_no'] = $request->input('grn_no') ?: '';
        }

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->all()
            ]);
        }

        try {
            DB::beginTransaction();

            if ($request->has('items') && is_array($request->items) && !empty($sr_no)) {

                $insertedId = DB::table('goods_received_note')->insertGetId($formData);
                $insertedId_SR = DB::table('acc_store_requisition')->insertGetId($formDataOf_SR);
                // dd($insertedId_SR);

                foreach ($request->items as $index => $item) {
                    $tableData_SR = DB::table('acc_store_requisition_items')->insert([
                        'sr_id' => $insertedId_SR,
                        'department_code' => $item['department_id'],
                        'item_code' => $item['item_code'],
                        'requested_qty' => $item['received_qty'],
                        'created_at' => Carbon::now()
                    ]);
                    // dd($tableData_SR);
                }

                foreach ($request->items as $index => $row) {

                    $purchaseOrderItem = DB::table('purchase_order_items')
                        ->join('purchase_order', 'purchase_order_items.po_id', '=', 'purchase_order.id')
                        ->select('purchase_order_items.id as po_item_id', 'purchase_order_items.item_code', 'purchase_order_items.received_qty')
                        ->where('purchase_order_items.id', $row['id'])
                        ->where('purchase_order_items.item_code', $row['item_code'])
                        ->first();

                    if ($purchaseOrderItem) {
                        $newReceivedQty = $purchaseOrderItem->received_qty + $row['received_qty'];
                        DB::table('purchase_order_items')
                            ->where('id', $purchaseOrderItem->po_item_id)
                            ->update([
                                'received_qty' => $newReceivedQty,
                                'updated_at' => Carbon::now(),
                                'updated_by' => $userprofile->emp_id,
                            ]);

                        $updatedPurchaseOrderItem = DB::table('purchase_order_items')
                            ->join('purchase_order', 'purchase_order_items.po_id', '=', 'purchase_order.id')
                            ->select('purchase_order_items.id as po_item_id', 'purchase_order_items.item_code', 'purchase_order_items.received_qty')
                            ->where('purchase_order_items.id', $row['id'])
                            ->where('purchase_order_items.item_code', $row['item_code'])
                            ->first();

                    } else {
                        dd('No matching purchase order item found.');
                    }


                    $tableData = [
                        'grn_id' => $insertedId,
                        'po_no' => $row['po_no'],
                        'project_id' => $row['project_id'],
                        'institute_id' => $row['institute_id'],
                        'department_id' => $row['department_id'],
                        'item_code' => $row['item_code'],
                        'item_name' => $row['item_name'],
                        'brand' => $row['brand'],
                        'measurement_of_unit_code' => $row['measurement_of_unit_code'],
                        'received_qty' => $row['received_qty'],
                        'unit_price_after_discount' => $row['unit_price_after_discount'],
                        'total_purchase_price' => $row['total_purchase_price'],
                        'item_specification' => $row['item_specification'],
                        // 'satisfactory_comment' => $row['satisfactory_comment'],
                        'created_at' => Carbon::now(),
                        'loi_no' => $row['loi_no'],
                        'rfq_no' => $row['rfq_no'],

                    ];

                    $insertedtableData = DB::table('goods_received_note_voucher')->insert($tableData);

                    if (!$insertedtableData) {
                        throw new \Exception('Failed to insert row ' . ($index + 1));
                    }
                }
            }

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Succesfully Goods Received Note Created'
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
    public function request_for_advance_payment_to_vendor(Request $request)
    {
        try {
            $r_comp_code = '';

            $rapv_no = DB::table('request_for_advance_payment')->max('rapv_no');
            $rapv_no = $rapv_no + 1;

            $requestForAdvancePayment = DB::table('request_for_advance_payment as rap')
                // ->leftJoin('request_for_advance_paymt_item', 'rap.id', '=', 'request_for_advance_paymt_item.rapv_id')
                ->leftJoin('acc_sub_gl_accounts as subglacc', 'rap.sub_gl_acc_code', '=', 'subglacc.sub_gl_acc_code')
                ->leftJoin('acc_gl_accounts as gl_code', 'rap.gl_acc_code', '=', 'gl_code.gl_acc_code')
                ->leftJoin('acc_vendor_profile as vp', 'rap.vendor_id', '=', 'vp.id')
                // ->leftJoin('acc_institute as inst', 'request_for_advance_paymt_item.institute_id', '=', 'inst.institute_code')
                // ->leftJoin('acc_department as dept', 'request_for_advance_paymt_item.department_id', '=', 'dept.department_code')
                ->leftJoin('employees as emp', 'rap.created_by', '=', 'emp.emp_id')
                ->select(
                    'rap.*',
                    'subglacc.sub_gl_acc',
                    'gl_code.gl_acc',
                    'vp.vendor_company_name',
                    // 'inst.institute_name','dept.department_name',
                    'emp.emp_name'
                )
                ->orderBy('rap.id', 'DESC')
                ->get();

            // dd($requestForAdvancePayment);

            $po_list = DB::table('purchase_order as po')
                ->select('po.po_no')
                ->leftJoin('request_for_advance_paymt_item as rfapi', 'po.po_no', '=', 'rfapi.po_no')
                ->leftJoin('goods_received_note_voucher as grnv', 'po.po_no', '=', 'grnv.po_no')
                ->whereNull('rfapi.po_no')
                ->whereNull('grnv.po_no')
                ->where('po.status', 'Active')
                ->get();
            // dd($po_list);
            $latestBudgetYear = DB::table('acc_financial_year')->where('status', 'Active')->orderByDesc('id', 'desc')->first();
            $sub_glacc = DB::table('acc_sub_gl_accounts')->select('acc_sub_gl_accounts.company', 'acc_sub_gl_accounts.sub_gl_acc', 'acc_sub_gl_accounts.sub_gl_acc_code')
                ->where('status', 'Active')->where(function ($query) {
                    $query->where('gl_acc', 35031)
                        ->orWhere('gl_acc', 35033);
                })->get();
            // dd($sub_glacc);

            return view(
                'accounts.finance.banking_management.request_for_advance_payment_to_vendor.create',
                compact(
                    'po_list',
                    'requestForAdvancePayment',
                    'sub_glacc',
                    'r_comp_code',
                    'latestBudgetYear',
                    'rapv_no'
                )
            );


            // dd($po_list);


        } catch (Exception $e) {
            return response()->json('exception/error');
        }

    }

    public function RequestforAdvancePaymentoVendorPdf($id)
    {
        // Fetch the main RAPV data

        $rapv = DB::table('request_for_advance_payment as rapv')
            ->leftJoin('acc_gl_accounts as gl_code', 'rapv.gl_acc_code', '=', 'gl_code.gl_acc_code')
            ->leftJoin('acc_vendor_profile as avp', 'avp.id', '=', 'rapv.vendor_id')
            ->leftJoin('acc_sub_gl_accounts as subglacc', 'rapv.sub_gl_acc_code', '=', 'subglacc.sub_gl_acc_code')
            ->leftJoin('acc_companies as ac', 'ac.company_code', '=', 'rapv.company_code')
            ->select(
                'rapv.id',
                'rapv.rapv_no',
                'rapv.posting_date',
                'rapv.company_code',
                'rapv.vendor_id',
                'rapv.gl_acc_code',
                'rapv.budget_year',
                'rapv.sub_gl_acc_code',
                'rapv.description',
                'rapv.total_po_amount',
                'rapv.advance_required',
                'rapv.advance_amount',
                'rapv.previous_advance_balance',
                'rapv.total_advance_amount',
                'rapv.ttl_of_total_purchase_price',
                'rapv.total_of_received_qty',
                'rapv.status',
                'rapv.created_by',
                'rapv.created_at',
                'subglacc.sub_gl_acc',
                'gl_code.gl_acc',
                'avp.owner_name',
                'ac.company_name'
            )
            ->where('rapv.rapv_no', $id)
            ->get();


        if ($rapv->isEmpty()) {
            abort(404, 'Request for Advance Payment to Vendor not found');
        }

        foreach ($rapv as $key => $item) {

            $items = DB::table('request_for_advance_paymt_item as rapvi')
                ->select('rapvi.*', 'ac.department_name', 'inst.institute_name', 'proj.project_name')
                ->join('acc_department as ac', 'ac.department_code', '=', 'rapvi.department_id')
                ->join('acc_institute as inst', 'inst.institute_code', '=', 'rapvi.institute_id')
                ->join('acc_operating_units as proj', 'proj.project_code', '=', 'rapvi.project_id')
                ->where('rapvi.rapv_id', $item->id)
                ->get();

            $rapv[$key]->items = $items->toArray();
        }
        // dd($items);

        // Add employee details
        $rapv[0]->emp_name = Auth::user()->emp_name;
        $rapv[0]->emp_id = Auth::user()->emp_id;

        // Prepare data for the PDF
        $data = [
            'rapv' => $rapv[0]
        ];

        // Generate PDF
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.banking_management.request_for_advance_payment_to_vendor.pdf', $data)->setPaper('a4', 'portrait');

        // Return PDF stream
        return $pdf->stream('request-for-advance-payment.pdf');
    }

    public function getVendorInfo(Request $request)
    {
        $vendorName = $request->input('vendor_name');
        $vendor = DB::table('acc_vendor_profile')->where('id', $vendorName)->first();

        if ($vendor) {
            return response()->json([
                'ntn_number' => $vendor->ntn_number,
                'sst_number' => $vendor->sst_number,
                'gst_number' => $vendor->gst_number,
                'owner_cnic_number' => $vendor->owner_cnic_number,
                'mobile_number' => $vendor->mobile_number,
                'office_phone_number' => $vendor->office_phone_number,
                'email_address' => $vendor->email_address,
                'bank_title' => $vendor->bank_title,
                'iban_number' => $vendor->iban_number,
                'bank_acc_number' => $vendor->bank_acc_number,
            ]);
        }

        return response()->json(['error' => 'Vendor not found'], 404);
    }


    public function fetchPoforRapv(Request $request)
    {
        $po_no = $request->input('poNo');
        $add = '';
        $randnumber = rand(0, 10) . time();

        $input = $request->all();
        $count = $input['count'];
        $purchaseOrder = DB::table('purchase_order')
            ->where('po_no', $po_no)
            ->first();

        if (!$purchaseOrder) {
            return response()->json(['error' => 'Purcahse Order not found for this PO No'], 404);
        }
        $purchaseOrderDtl = DB::table('purchase_order')
            ->join('purchase_order_items', 'purchase_order.id', '=', 'purchase_order_items.po_id')
            ->join('acc_items', 'acc_items.item_code', '=', 'purchase_order_items.item_code')
            ->where('purchase_order.po_no', $po_no)
            ->where('purchase_order_items.status', 'Active')
            ->select(
                'purchase_order_items.*',
                'purchase_order.*',
                'acc_items.item_code as tbl_item_code',
                'acc_items.item',
                'purchase_order_items.id as id',
                'acc_items.sub_gl_acc_code',
                'acc_items.measurement_of_unit_code',
                DB::raw('(purchase_order_items.unit_price * purchase_order_items.required_qty) - purchase_order_items.discount as total_purchased_price')
            )->get();
        $purchaseOrder->products = $purchaseOrderDtl;

        $itemsdtl = DB::table('acc_items as item')
            ->join('acc_sub_gl_accounts as sub_gl', 'item.SUB_GL_ACC_CODE', '=', 'sub_gl.SUB_GL_ACC_CODE')
            ->where('sub_gl.gl_acc', $purchaseOrder->products[0]->gl_acc_code)
            ->select('item.item_code', 'item.item', 'sub_gl.gl_acc', 'item.measurement_of_unit_code')
            ->get();

        $itemDetails = $itemsdtl->toArray();
        $project_dropdown = '';
        $institute_dropdown = '';
        $faculty_dropdown = '';

        // dd($purchaseOrderDtl);

        foreach ($purchaseOrderDtl as $index => $product) {

            $facultyIddpt = $product->faculty_id;
            $departmentId = $product->department_id;
            $itemCode = $product->item_code;
            $glCode = $product->gl_acc_code;
            // dd($glCode);

            $selectedProjectId = $product->project_id;
            $selectedInstituteId = $product->institute_id;
            $facultyId = $product->faculty_id;
            $departmentId = $product->department_id;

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

            $item = DB::table('acc_items as item')
                ->join('acc_sub_gl_accounts as sub_gl', 'item.SUB_GL_ACC_CODE', '=', 'sub_gl.SUB_GL_ACC_CODE')
                ->where('sub_gl.gl_acc', $glCode)
                ->where('item.item_code', $itemCode)
                ->select('item.item_code', 'item.item', 'sub_gl.gl_acc', 'item.measurement_of_unit_code')
                ->first();

            $itemDropdown = '';

            if ($item) {
                $itemDropdown = '<option value="' . $item->item_code . '" selected>' . $item->item . '</option>';
            } else {
                $itemDropdown = '<option value="" selected>No Item found</option>';
            }

            if (empty($itemDropdown)) {
                $itemDropdown = '<option value="" selected>No Item found</option>';
            }

            $selectedDepartment = DB::table('acc_department')
                ->where('faculty_code', $facultyIddpt)
                ->where('department_code', $departmentId)
                ->first();


            $dept_dropdown = '';
            if ($selectedDepartment) {
                $dept_dropdown .= '<option value="' . $selectedDepartment->department_code . '" selected>' . $selectedDepartment->department_name . ' - (' . $selectedDepartment->department_code . ')</option>';
            } else {
                $dept_dropdown .= '<option value="" selected>No Department Found</option>';
            }
            if (empty($dept_dropdown)) {
                $dept_dropdown = '<option value="" selected>No Item found</option>';
            }
            $unit_price = $product->unit_price ?? 0;
            $discount = $product->discount ?? 0;

            $after_discount = $unit_price - $discount;

            $unit_price_after_discount = round($after_discount, 1);
            $total_purchased_price = $product->required_qty * $unit_price_after_discount;
            // dd($total_purchased_price);

            $add .= '<tr>';
            $add .= '<td style="text-align:center;padding: 18px;">';
            $add .= '<input type="checkbox" class="deleteRowbyCheckbox">';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<input type="text" value="' . $product->po_no . '" readonly name="items[' . $count . '][po_no]" class="submitted expened-text">';
            $add .= '<input type="hidden" value="' . $product->id . '" name="items[' . $count . '][id]" >';
            // $add .= '<input type="hidden" value="' . $product->rfq_no . '" name="items[' . $count . '][rfq_no]" >';
            // $add .= '<input type="hidden" value="' . $product->loi_no . '" name="items[' . $count . '][loi_no]" >';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<select class="form-select custom-select submitted select2" id="proj_lst' . $po_no . '' . $index . '" style="text-align:center;display: table !important;" name="items[' . $count . '][project_id]">';
            $add .= $project_dropdown;
            $add .= '</select>';
            $add .= '</td>';
            $add .= '<td align="center" class="d-none">';
            $add .= '<select class="form-select custom-select submitted select2" id="fac_lst' . $po_no . '' . $index . '" style="text-align:center;display: table !important;" name="items[' . $count . '][faculty_id]">';
            $add .= $faculty_dropdown;
            $add .= '</select>';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<select class="form-select custom-select submitted select2" id="inst_lst' . $po_no . '' . $index . '" style="text-align:center;display: table !important;" name="items[' . $count . '][institute_id]">';
            $add .= $institute_dropdown;
            $add .= '</select>';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<select class="form-select custom-select submitted select2" id="dpt_lst' . $po_no . '' . $index . '" style="text-align:center;display: table !important;" name="items[' . $count . '][department_id]">';
            $add .= $dept_dropdown;
            $add .= '</select>';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<input type="text" class="submitted expened-text" value="' . $product->item_code . '"  readonly id="itemCode' . $po_no . '' . $index . '" placeholder="Item Code...">';
            $add .= '<input type="hidden" class="submitted expened-text" value="' . $product->item . '"  name="items[' . $count . '][item]" readonly id="itemName' . $po_no . '' . $index . '" placeholder="Item Name...">';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<select class="submitted form-select custom-select select2 searchInput item_input submitted"style="text-align:center;" id="searchInput' . $po_no . '' . $index . '" name="items[' . $count . '][item_code]">';
            // $add .= '<option value="">--------- Select ---------</option>';
            $add .= $itemDropdown;
            $add .= '</select>';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<input type="text" name="items[' . $count . '][measurement_of_unit_code]" value="' . $product->measurement_of_unit_code . '" readonly id="measurementUnitCode' . $po_no . '' . $index . '" class="expened-text submitted">';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<div class="quantity">';
            $add .= '<input type="number" id="input10' . $randnumber . '"  value="' . $product->required_qty . '" readonly min="0" name="items[' . $count . '][received_qty]" style="width: 100px !important" class="input1 input-box  submitted">';
            $add .= '</div>';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<input type="number" value="' . $product->unit_price . '" readonly id="input70' . $po_no . '' . $index . '" class="form-control submitted" placeholder="0.00" min="0" style="min-width: 124px" minlength="0">';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<input type="number" name="items[' . $count . '][unit_price_after_discount]" value="' . $unit_price_after_discount . '" readonly id="input30' . $po_no . '' . $index . '" class="input3 form-control submitted" inputattr="0" placeholder="0.00" min="0" style="min-width: 124px" minlength="0">';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<input type="number" name="items[' . $count . '][total_purchase_price]" value="' . $total_purchased_price . '" readonly id="input40' . $po_no . '' . $index . '" class="form-control input4 submitted" inputattr="0" placeholder="0.00" min="0" style="min-width: 124px" minlength="0">';
            $add .= '</td>';
            $add .= '</tr>';
            $count++;
        }

        $gl_acc = DB::table('purchase_order')->where('po_no', $po_no)->pluck('gl_acc_code')->first();
        $vendor_id = DB::table('purchase_order')->where('po_no', $po_no)->pluck('vendor_id')->first();
        $company_list = DB::select('select * from acc_companies');
        $gl_list = DB::table('acc_gl_accounts')->select('gl_acc', 'gl_acc_code')->get();
        $vendor_list = DB::table('acc_vendor_profile')->select('vendor_company_name', 'id')->get();
        if ($request->isfirst == 1) {
            $rfp_list = DB::table('purchase_order as po')
                ->leftJoin('request_for_advance_paymt_item as rfapi', 'po.po_no', '=', 'rfapi.po_no')
                ->leftJoin('goods_received_note_voucher as grnv', 'po.po_no', '=', 'grnv.po_no')
                ->where('po.gl_acc_code', $gl_acc)
                ->where('po.vendor_id', $vendor_id)
                ->where('po.po_no', '!=', $po_no)
                ->whereNull('rfapi.po_no')
                ->whereNull('grnv.po_no')
                ->where('po.status', 'Active')
                ->select('po.po_no', )
                ->distinct('po.po_no')
                ->get();

            $data['list'] = $rfp_list;
            $data['isfirst'] = 1;
        } else {
            $data['isfirst'] = 0;
        }

        return response()->json([
            'purchaseOrderDtl' => $purchaseOrderDtl,
            'purchase_order' => $purchaseOrder,
            'lst' => $data,
            'gl_list' => $gl_list,
            'vendor_list' => $vendor_list,
            'company_codes' => $company_list,
            'append_row' => $add,
            'itemDetails' => $itemDetails,
            'randnumber' => $randnumber,
            'po_no' => $po_no,
            'random_number' => rand() // Generating a random number
        ]);
    }
    public function submitRequestforAdvancePaymentoVendor(Request $request)
    {
        $rules = ['sub_gl_acc_code' => 'required|filled'];

        $customMessages = ['sub_gl_acc_code.required' => 'Title Of Advance is required.'];

        $validator = Validator::make($request->all(), $rules, $customMessages);

        if ($validator->fails()) {
            $errors = $validator->errors();
            $rowErrors = [];

            foreach ($errors->keys() as $key) {
                $row = explode('.', $key);
                $rowIndex = count($row) > 1 ? $row[1] + 1 : null;
                $rowErrors[$key] = str_replace(':row', $rowIndex, $errors->first($key));
            }

            return response()->json(['status' => false, 'message' => array_values($rowErrors)], 422);
        }

        $status = '';
        $message = '';

        $userprofile = $request->session()->get('userinfo');

        if ($request->has('submit_type')) {
            if ($request->submit_type === 'save') {
                $status = 'Active';
                $message = 'Saved';
            } elseif ($request->submit_type === 'save_as_draft') {
                $status = 'Draft';
                $message = 'Saved as Draft';
            }
        }

        // $uploadedFiles = [];
        // if ($request->hasFile('files') || is_array($request->files) || $request->has('files')) {
        //     foreach ($request->file('files') as $file) {
        //         $fileName = $file->getClientOriginalName();
        //         $file->move(public_path('request_for_advance_payment_to_vendor'), $fileName);
        //         $uploadedFiles[] = $fileName;
        //     }
        // }
        // dd($request->all());
        $formData = [
            'posting_date' => $request->input('posting_date') ? Carbon::parse($request->input('posting_date'))->format('Y-m-d') : null,
            'company_code' => $request->input('company_code') ?: null,
            'budget_status' => $request->input('budget_status') ?: null,
            'vendor_id' => $request->input('title_of_vendor') ?: null,
            'budget_year' => $request->input('budget_year') ?: null,
            'gl_acc_code' => $request->input('gl_acc_code') ?: null,
            'sub_gl_acc_code' => $request->input('sub_gl_acc_code') ?: null,
            'description' => $request->input('description') ?: null,
            'total_po_amount' => $request->input('total_po_amount') ?: null,
            'advance_required' => $request->input('advance_required') ?: null,
            'advance_amount' => $request->input('advance_amount') ?: null,
            'previous_advance_balance' => $request->input('previous_advance_balance') ?: null,
            'total_advance_amount' => $request->input('total_advance_amount') ?: null,
            'ttl_of_total_purchase_price' => $request->input('totalInput2') ?: null,
            'total_of_received_qty' => $request->input('totalInput1') ?: null,
            'created_by' => $userprofile->emp_id,
            'created_at' => Carbon::now(),
        ];

        // $formData['file'] = implode(',', $uploadedFiles);

        if ($request->submit_type !== 'save_as_draft') {
            $formData['rapv_no'] = $request->input('rapv_no') ?: '';
        }

        try {
            DB::beginTransaction();

            if ($request->has('items') && is_array($request->items)) {

                $insertedId = DB::table('request_for_advance_payment')->insertGetId($formData);

                foreach ($request->items as $index => $row) {

                    $id = DB::table('request_for_advance_paymt_item')->max('id');
                    if ($id == null) {
                        $id = 1;
                    } else {
                        $id = $id + 1;
                    }

                    $tableData = [
                        'id' => $id,
                        'rapv_id' => $insertedId,
                        'po_no' => $row['po_no'],
                        'project_id' => $row['project_id'],
                        'institute_id' => $row['institute_id'],
                        'department_id' => $row['department_id'],
                        'item' => $row['item'],
                        'item_code' => $row['item_code'],
                        'measurement_of_unit_code' => $row['measurement_of_unit_code'],
                        'received_qty' => $row['received_qty'],
                        'unit_price_after_discount' => $row['unit_price_after_discount'],
                        'total_purchase_price' => $row['total_purchase_price'],
                        'created_at' => Carbon::now(),
                    ];

                    $insertedtableData = DB::table('request_for_advance_paymt_item')->insert($tableData);

                    if (!$insertedtableData) {
                        throw new \Exception('Failed to insert row ' . ($index + 1));
                    }
                }
            }
            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Request for Advance Payment to Vendor is Saved Successfully.'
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



    //Financial Advice


    public function fa(Request $request)
    {
        $r_comp_code = '';

        //to get Active grn_no listing
        $goodsReceivedNote = DB::table('goods_received_note AS grn')
            ->select('grn.grn_no')
            ->leftJoin('financial_advice_detail AS fa', 'grn.grn_no', '=', 'fa.grn_no')
            // ->where('status', 'Active')
            ->whereNull('fa.grn_no')
            ->orderBy('grn.id', 'DESC')
            ->get();

        $fa_no = DB::table('financial_advice')->max('fa_no');
        $fa_no = $fa_no + 1;

        if (!$goodsReceivedNote) {
            return response()->json(['error' => 'Goods Received Note not found for this GRN No'], 404);
        }

        $financialAdvice = DB::table('financial_advice as fa')
            ->leftJoin('acc_vendor_profile as vnd', 'fa.vendor_id', '=', 'vnd.id')
            // ->leftJoin('acc_gl_accounts as gl_code' , 'grn.gl_acc_code', '=', 'gl_code.gl_acc_code')
            ->select('fa.id', 'fa.fa_no', 'fa.posting_date', 'fa.company_code', 'fa.vendor_id', 'fa.status', 'vnd.vendor_company_name', 'fa.remarks_by_fd')
            ->orderBy('fa.id', 'asc')
            // ->where('fa.status', 'Active')
            ->get();
        // dd($financialAdvice);

        return view('accounts.finance.store.create_financial_advice', compact('r_comp_code', 'financialAdvice', 'goodsReceivedNote', 'fa_no'));
    }



    public function RejectFA(Request $request)
    {
        //    dd($request->all());

        DB::table('financial_advice')->where('fa_no', $request->fa)->update([
            'status' => 'reject',
            'remarks_by_fd' => $request->remarks
        ]);


        return response()->json([
            'status' => true,
            'message' => 'Reject the FA '
        ]);

    }
    public function DeleteFA($id)
    {
        //    dd($id);
        $value = DB::table('financial_advice')->where('fa_no', $id)->pluck('id')->first();
        // dd( $value);
        try {
            DB::beginTransaction();
            DB::table('financial_advice_detail')->where('fa_id', $value)->delete();
            DB::table('financial_advice')->where('fa_no', $id)->delete();

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Delete the FA succesfully '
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
    public function financialadvicepdf($id)
    {
        // Fetch the financial advice record with related data
        $fa = DB::table('financial_advice as fa')
            ->leftJoin('acc_vendor_profile as avp', 'avp.id', '=', 'fa.vendor_id')
            ->leftJoin('acc_companies as ac', 'ac.company_code', '=', 'fa.company_code')
            ->leftJoin('employees as e', 'e.emp_id', '=', 'fa.created_by')
            ->select('fa.*', 'avp.vendor_company_name', 'ac.company_name', 'e.emp_name as created_emp_name')
            ->where('fa.fa_no', $id)
            ->get();

        $dateString1 = $fa[0]->created_at;
        $date1 = Carbon::createFromFormat('Y-m-d H:i:s', $dateString1);

        $fa[0]->created_date = isset($fa[0]->created_at) ? $date1->format('j-M-Y') : null;
        // dd($fa[0]);
        // $fa->emp_name = DB::table('employees')->where('emp_id', $fa[0]->created_by)->pluck('emp_name')->first();

        foreach ($fa as $key => $item) {
            // Fetch related financial advice details
            $items = DB::table('financial_advice_detail as fad')
                ->select('fad.*', 'ac.department_name', 'ac_gl.gl_acc', 'i.institute_name')
                ->leftJoin('acc_department as ac', 'ac.department_code', 'fad.department_id')
                ->leftJoin('acc_gl_accounts as ac_gl', 'fad.gl_acc_code', 'ac_gl.gl_acc_code')
                ->leftJoin('acc_institute as i', 'i.institute_code', 'fad.institute_id')
                ->where('fad.fa_id', $item->id)
                ->get();

            $fa[$key]->items = $items->toArray();
        }

        $uniqueSigningSteps = [];

        // $ids =  explode('-',$transacton->transaction_id);
        // dd($id);
        if ($fa[0]->type == 'manual') {

            $uniqueSigningSteps = DB::table('signing')
                ->select('step', DB::raw('MAX(id) as id'), DB::raw('MAX(form_type) as form_type'), DB::raw('MAX(sign_name) as sign_name')) // Adjust columns as necessary
                ->where('form_type', '=', 'fa')
                ->groupBy('step')
                ->orderBy('step', 'asc')
                ->get();
            foreach ($uniqueSigningSteps as $step) {
                $status = DB::table('signing_form')
                    ->where('form_type', 'fa')
                    ->where('form_no', $fa[0]->fa_no)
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
                        ->where('form_type', 'fa')
                        ->where('form_no', $fa[0]->fa_no)
                        ->where('step', $step->step)
                        ->first();
                    // dd($status);
                    if (isset($status->status)) {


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
        }
        // dd($uniqueSigningSteps);

        $fa[0]->emp_name = Auth::user()->emp_name;
        $fa[0]->emp_id = Auth::user()->emp_id;
        // dd($fa);
        $data = [
            'fa' => $fa[0],
            'signing' => $uniqueSigningSteps,

        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.store.financial_advice_pdf', $data)->setPaper('a4', 'landscape');
        return $pdf->stream('financial-advice.pdf');
    }


    public function fetchDatabyGRN(Request $request)
    {
        $add = '';
        $addrow = '';
        $count = 0;
        $count2 = 0;
        // $randnumber = rand(0,10).time();

        $input = $request->all();
        $count = $input['count'];
        $count2 = $input['count2'];
        $grn_no = $request->input('grn');

        try {
            $goodsReceivedNoteVoucher = DB::table('goods_received_note_voucher')
                ->join('goods_received_note', 'goods_received_note_voucher.grn_id', '=', 'goods_received_note.id')
                ->where('goods_received_note.grn_no', $grn_no)
                ->where('goods_received_note_voucher.received_qty', '>', 0)
                ->get();

            $goodsReceivedNote = DB::table('goods_received_note')
                ->where('grn_no', $grn_no)
                ->first();

            if (!$goodsReceivedNote) {
                throw new Exception('Goods received note not found.');
            }

            $poNos = $goodsReceivedNoteVoucher->pluck('po_no')->unique();

            $requestForAdvancePaymtItems = DB::table('request_for_advance_paymt_item')
                ->whereIn('request_for_advance_paymt_item.po_no', $poNos)
                ->join('request_for_advance_payment', 'request_for_advance_paymt_item.rapv_id', '=', 'request_for_advance_payment.id')
                // ->select('goods_received_note_voucher.*')
                ->get();
            // dd($requestForAdvancePaymtItems);
            // $requestForAdvancePaymtItems = DB::table('request_for_advance_paymt_item')
            //     ->whereIn('po_no', $poNos)
            //     ->get();

            // $rapvIds = $requestForAdvancePaymtItems->pluck('rapv_id')->unique();

            // $requestForAdvancePayments = DB::table('request_for_advance_payment')
            //     ->whereIn('id', $rapvIds)
            //     ->get();

            // $groupedItems = $requestForAdvancePaymtItems->groupBy('rapv_id');

            // $combinedData = $requestForAdvancePayments->map(function ($payment) use ($groupedItems) {
            //     return [
            //         'payment' => $payment,
            //         'items' => $groupedItems->get($payment->id, collect())
            //     ];
            // });

            $goodsReceivedNote->products = $goodsReceivedNoteVoucher;
            $goodsReceivedNote->advance_payment_data = $requestForAdvancePaymtItems;


        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }

        // dd($goodsReceivedNote);


        if (isset($goodsReceivedNote->gl_acc_code)) {


            $itemsdtl = DB::table('acc_items as item')
                ->join('acc_sub_gl_accounts as sub_gl', 'item.SUB_GL_ACC_CODE', '=', 'sub_gl.SUB_GL_ACC_CODE')
                ->where('sub_gl.gl_acc', $goodsReceivedNote->gl_acc_code)
                ->select('item.item_code', 'item.item', 'sub_gl.gl_acc', 'item.measurement_of_unit_code')
                ->get();
            $suggestions = $itemsdtl->pluck('item')->toArray();
            $itemDetails = $itemsdtl->toArray();

        }

        $gl_acc_dropdown = '<option value="">Select GL Account</option>';
        $project_dropdown = '<option value="">Select Project</option>';
        $institute_dropdown = '<option value="">Select Institute</option>';
        $faculty_dropdown = '<option value="">Select Faculty</option>';
        $dept_dropdown = '<option value="">Select Department</option>';

        $uniqueLoiNos = [];
        $uniqueRFQNos = [];
        $uniqueGRNNos = [];
        $uniquePo_pNos = [];

        foreach ($goodsReceivedNoteVoucher as $index => $product) {

            $formattedDeliveryDate = !empty($product->delivery_date) ? date('Y-m-d', strtotime($product->delivery_date)) : '';
            $formattedInvoiceDate = !empty($product->invoice_date) ? date('Y-m-d', strtotime($product->invoice_date)) : '';

            $gl_acc_dropdown = '';
            $project_dropdown = '';
            $institute_dropdown = '';
            $dept_dropdown = '';

            if (isset($product->company_code)) {
                // $glAccounts = DB::table('acc_gl_accounts')
                //     ->where('COMPANY', $product->company_code)
                //     ->where('status', 'Active')
                //     ->get();


                // $glAccounts = DB::table('acc_gl_accounts')
                // ->where('COMPANY', $product->company_code)
                // ->whereIn('acc_gl_accounts.group_acc_is_bs', [301001, 301002])
                // ->where('status', 'Active')
                // ->get();
                // dd($glAccounts);
                $gl_account = DB::table('acc_items')
                    ->select('acc_gl_accounts.gl_acc_code', 'acc_gl_accounts.gl_acc')
                    ->join('acc_sub_gl_accounts', 'acc_sub_gl_accounts.sub_gl_acc_code', '=', 'acc_items.sub_gl_acc_code')
                    ->join('acc_gl_accounts', 'acc_gl_accounts.gl_acc_code', '=', 'acc_sub_gl_accounts.gl_acc')
                    ->where('acc_items.item_code', $product->item_code)
                    // ->pluck('acc_gl_accounts.gl_acc_code')
                    ->first();

                // foreach ($gl_account as $account) {
                if ($gl_account->gl_acc_code == $gl_account) {
                    $gl_acc_dropdown .= '<option value="' . $gl_account->gl_acc_code . '"  selected  >' . $gl_account->gl_acc . ' - (' . $gl_account->gl_acc_code . ')</option>';
                } else {
                    $gl_acc_dropdown .= '<option value="' . $gl_account->gl_acc_code . '"   >' . $gl_account->gl_acc . ' - (' . $gl_account->gl_acc_code . ')</option>';
                }
                // }

                // dd($gl_acc_dropdown);

                // foreach ($glAccounts as $account) {
                //     if ($account->gl_acc_code == $product->gl_acc_code) {
                //         $gl_acc_dropdown .= '<option value="' . $account->gl_acc_code . '"  selected  >' . $account->gl_acc . ' - (' . $account->gl_acc_code . ')</option>';
                //     } else {
                //         $gl_acc_dropdown .= '<option value="' . $account->gl_acc_code . '"   >' . $account->gl_acc . ' - (' . $account->gl_acc_code . ')</option>';
                //     }
                // }

                $project = DB::table('acc_operating_units')->where('company_code', $product->company_code)->select('project_code', 'project_name')->get();

                foreach ($project as $row) {
                    if ($row->project_code == $product->project_id) {
                        $project_dropdown .= '<option value="' . $row->project_code . '" selected >' . $row->project_name . ' - (' . $row->project_code . ')</option>';
                    } else {
                        $project_dropdown .= '<option value="' . $row->project_code . '">' . $row->project_name . ' - (' . $row->project_code . ')</option>';
                    }
                }
            } else {
                $gl_acc_dropdown .= '<option selected >No Gl Account Found</option>';
                $project_dropdown .= '<option selected >No Project Found</option>';
            }

            if (isset($product->project_id)) {

                $institute = DB::table('acc_institute')->where('project_code', $product->project_id)->select('institute_code', 'institute_name')->get();

                foreach ($institute as $row) {
                    if ($row->institute_code == $product->institute_id) {
                        $institute_dropdown .= '<option value="' . $row->institute_code . '" selected >' . $row->institute_name . ' - (' . $row->institute_code . ')</option>';
                    } else {
                        $institute_dropdown .= '<option value="' . $row->institute_code . '" >' . $row->institute_name . ' - (' . $row->institute_code . ')</option>';
                    }
                }
            } else {
                $institute_dropdown .= '<option selected >No Institute Found</option>';
            }

            if (isset($product->institute_id)) {

                $departments = DB::table('acc_department')
                    ->join('acc_institute', function ($join) {
                        $join->on('acc_department.faculty_code', '=', 'acc_institute.faculty_code');
                    })
                    ->where('acc_institute.institute_code', $product->institute_id)
                    ->select('acc_department.department_code', 'acc_department.department_name')
                    ->get();

                foreach ($departments as $department) {
                    if ($department->department_code == $product->department_id) {
                        $dept_dropdown .= '<option value="' . $department->department_code . '" selected >' . $department->department_name . ' - (' . $department->department_code . ')</option>';
                    } else {
                        $dept_dropdown .= '<option value="' . $department->department_code . '" >' . $department->department_name . ' - (' . $department->department_code . ')</option>';
                    }
                }
            } else {
                $dept_dropdown .= '<option selected >No Department Found</option>';
            }

            if (isset($product->gl_acc_code)) {

                $item = DB::table('acc_items as item')
                    ->join('acc_sub_gl_accounts as sub_gl', 'item.SUB_GL_ACC_CODE', '=', 'sub_gl.SUB_GL_ACC_CODE')
                    ->where('sub_gl.gl_acc', $gl_account->gl_acc_code)
                    // ->where('item.item_code', $product->item_code)
                    ->select('item.item_code', 'item.item', 'sub_gl.gl_acc', 'item.measurement_of_unit_code')
                    ->get();


                $itemDropdown = '';

                if ($item) {
                    foreach ($item as $items) {
                        if ($items->item_code == $product->item_code) {
                            $itemDropdown = '<option value="' . $items->item_code . '" selected>' . $items->item . '</option>';
                        } else {
                            $itemDropdown .= '<option value="' . $items->item_code . '" >' . $items->item . '</option>';
                        }
                    }
                } else {
                    $itemDropdown = '<option value="" selected>No Item found</option>';
                }

                if (empty($itemDropdown)) {
                    $itemDropdown = '<option value="" selected>No Item found</option>';
                }
            } else {
                $itemDropdown .= '<option selected >No Item Found</option>';
            }

            // dd($itemDropdown);
            $loiNo_p = htmlspecialchars($product->loi_no);
            $RfqNos = htmlspecialchars($product->rfq_no);
            $GrnNos = htmlspecialchars($product->grn_no);
            $poNo_p = htmlspecialchars($product->po_no);

            $add .= '<tr>';
            $add .= '<td style="text-align:center;padding: 18px;">';
            $add .= '<input type="checkbox" class="deleteRowbyCheckbox">';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<div style="display: inline-flex;">';
            if (!in_array($loiNo_p, $uniqueLoiNos)) {
                $uniqueLoiNos[] = $loiNo_p;

                $add .= '    <a target="_blank" href="/letter/indent/pdf/' . $loiNo_p . '">';
                $add .= '        <i style="color: #3a825f;" class="fas fa-print mr-4"></i>';
                $add .= '    </a>';
            }
            $add .= '<input type="number" value="' . $product->loi_no . '" name="voucher[' . $count . '][loi_no]" readonly placeholder="LOI No." class="form-control " style="min-width: 124px">';
            $add .= '</div>';

            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<div style="display: inline-flex;">';
            if (!in_array($RfqNos, $uniqueRFQNos)) {
                $uniqueRFQNos[] = $RfqNos;

                $add .= '    <a target="_blank" href="/request/for/quotation/pdf/' . $RfqNos . '">';
                $add .= '        <i style="color: #3a825f;" class="fas fa-print mr-4"></i>';
                $add .= '    </a>';
            }
            $add .= '<input type="number" value="' . $product->rfq_no . '" name="voucher[' . $count . '][rfq_no]" readonly placeholder="RFQ No." class="form-control" style="min-width: 124px">';
            $add .= '</div>';

            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<div style="display: inline-flex;">';
            if (!in_array($GrnNos, $uniqueGRNNos)) {
                $uniqueGRNNos[] = $GrnNos;

                $add .= '    <a target="_blank" href="/goods/received/notes/pdf/' . $GrnNos . '">';
                $add .= '        <i style="color: #3a825f;" class="fas fa-print mr-4"></i>';
                $add .= '    </a>';
            }
            $add .= '<input type="number" value="' . $product->grn_no . '" name="voucher[' . $count . '][grn_no]" readonly placeholder="GRN No." class="form-control" style="min-width: 124px">';
            $add .= '</div>';

            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<div style="display: inline-flex;">';
            if (!in_array($poNo_p, $uniquePo_pNos)) {
                $uniquePo_pNos[] = $poNo_p;

                $add .= '    <a target="_blank" href="/purchase_order/view/' . $poNo_p . '">';
                $add .= '        <i style="color: #3a825f;" class="fas fa-print mr-4"></i>';
                $add .= '    </a>';
            }
            $add .= '<input type="number" value="' . $product->po_no . '" name="voucher[' . $count . '][po_no]" value readonly placeholder="PO No." class="form-control" style="min-width: 124px">';
            $add .= '</div>';

            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<input type="number" value="' . $product->invoice_no . '" name="voucher[' . $count . '][invoice_no]" readonly placeholder="Invoice No." class="form-control" style="min-width: 124px">';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<input type="date" value="' . $formattedDeliveryDate . '" name="voucher[' . $count . '][delivery_date]" class="form-control submitted" style="min-width: 124px">';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<input type="date" value="' . $formattedInvoiceDate . '" name="voucher[' . $count . '][invoice_date]" class="form-control submitted" style="min-width: 124px">';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<select class="form-select submitted custom-select select2 group_acc_listing" id="group_acc_code_lst" style="text-align:center;" name="voucher[' . $count . '][gl_acc_code]">';
            $add .= $gl_acc_dropdown;
            $add .= '</select>';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<select class="form-select submitted custom-select select2 project_listing" id="proj_lst" style="text-align:center;" name="voucher[' . $count . '][project_id]">';
            $add .= $project_dropdown;
            $add .= '</select>';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<select class="form-select submitted custom-select select2 i_listing" id="inst_lst" style="text-align:center;" name="voucher[' . $count . '][institute_id]">';
            $add .= $institute_dropdown;
            $add .= '</select>';
            $add .= '<div style="display:none;">';
            $add .= '<select class="form-select submitted custom-select select2 faculty_listing" id="fac_lst">';
            $add .= $faculty_dropdown;
            $add .= '</select>';
            $add .= '</div>';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<select class="form-select submitted custom-select select2 dept_listing" id="dpt_lst" style="text-align:center;" name="voucher[' . $count . '][department_id]">';
            $add .= $dept_dropdown;
            $add .= '</select>';
            $add .= '</td>';

            $add .= '<td align="center">';
            $add .= '<input type="text" class="submitted expened-text item_code" value="' . $product->item_code . '"  readonly id="itemCode' . $grn_no . '' . $index . '" placeholder="Item Code...">';
            $add .= '<input type="hidden" class="submitted expened-text" value="' . $product->item_name . '"  name="voucher[' . $count . '][item]" readonly id="itemName' . $grn_no . '' . $index . '" placeholder="Item Name...">';
            $add .= '</td>';

            // $add .= '<td align="center">';
            // $add .= '<input type="text" class="form-control item_code" value="' . $product->item_code . '" style="min-width: 140px" id="itemCode' . $count . '" name="voucher[' . $count . '][item_code]" placeholder="Item Code..." readonly>';
            // $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<select class="submitted form-select custom-select select2 item_input submitted"style="text-align:center;" id="searchInput' . $grn_no . '' . $index . '" name="voucher[' . $count . '][item_code]">';
            $add .= '<option value="">--------- Select ---------</option>';
            $add .= $itemDropdown;
            $add .= '</select>';
            $add .= '</td>';
            // $add .= '<td align="center">';
            // $add .= '<input type="text" class="expened-text item" id="searchInput' . $count . '" name="voucher[' . $count . '][item]" placeholder="Choose Item...">';
            // $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<input type="text" id="measurementUnit' . $count . '" value="' . $product->measurement_of_unit_code . '" name="voucher[' . $count . '][measurement_of_unit_code]" placeholder="Measurement of Unit" readonly class="form-control  submitted measurement_of_unit_code" style="min-width: 150px">';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<div class="quantity">';
            $add .= '<button class="minus" type="button" aria-label="Decrease">&minus;</button>';
            $add .= '<input type="number" minlength="0" class="input-box submitted input1" value="' . $product->received_qty . '" max="' . $product->received_qty . '" name="voucher[' . $count . '][qty]" placeholder="0.00" id="input10' . $count . '" inputattr="' . $count . '" min="0">';
            $add .= '<button class="plus" type="button" aria-label="Increase">&plus;</button>';
            $add .= '</div>';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<input type="number" name="voucher[' . $count . '][qty_price]" value="' . $product->unit_price_after_discount . '" placeholder="0.00" min="1" style="min-width: 124px" minlength="0" class="form-control submitted input3" inputattr="' . $count . '" id="input30' . $count . '">';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<input type="number" name="voucher[' . $count . '][total_purchase_amount]" value="' . $product->received_qty * $product->unit_price_after_discount . '" placeholder="0.00" min="1" minlength="0" class="form-control submitted input4" inputattr="' . $count . '" readonly id="input40' . $count . '">';
            $add .= '</td>';
            $add .= '<td align="center">';
            $add .= '<input type="text" value="' . $product->description . '" name="voucher[' . $count . '][description]" placeholder="Description" class="expened-text submitted">';
            $add .= '</td>';
            $add .= '</tr>';
            $count++;
        }
        $uniqueRapvNos = [];
        if (isset($goodsReceivedNote->advance_payment_data) && !empty($goodsReceivedNote->advance_payment_data)) {
            foreach ($goodsReceivedNote->advance_payment_data as $index => $advance) {

                $proj_dropdown = '';
                $inst_dropdown = '';
                $dep_dropdown = '';
                $itm_dropdown = '';
                $advance_subgl_dropdown = '';


                if (isset($advance->project_id)) {

                    $proj = DB::table('acc_operating_units')->where('project_code', $advance->project_id)->select('project_code', 'project_name')->first();
                    // foreach ($project as $row) {
                    if ($proj->project_code == $advance->project_id) {
                        $proj_dropdown .= '<option value="' . $proj->project_code . '" selected >' . $proj->project_name . ' - (' . $proj->project_code . ')</option>';
                    } else {
                        $proj_dropdown .= '<option value="' . $proj->project_code . '">' . $proj->project_name . ' - (' . $proj->project_code . ')</option>';
                    }

                    // }
                } else {
                    $proj_dropdown .= '<option selected >No Project Found</option>';
                }

                if (isset($advance->institute_id)) {

                    $inst = DB::table('acc_institute')->where('institute_code', $advance->institute_id)->select('institute_code', 'institute_name')->first();

                    // foreach ($project as $row) {
                    if ($inst->institute_code == $advance->institute_id) {
                        $inst_dropdown .= '<option value="' . $inst->institute_code . '" selected >' . $inst->institute_name . ' - (' . $inst->institute_code . ')</option>';
                    } else {
                        $inst_dropdown .= '<option value="' . $inst->institute_code . '">' . $inst->institute_name . ' - (' . $inst->institute_code . ')</option>';
                    }
                    // }
                } else {
                    $inst_dropdown .= '<option selected >No Institute Found</option>';
                }

                if (isset($advance->department_id)) {

                    $dep = DB::table('acc_department')
                        ->where('department_code', $advance->department_id)
                        ->select('department_code', 'department_name')
                        ->first();

                    // foreach ($departments as $department) {
                    if ($dep->department_code == $advance->department_id) {
                        $dep_dropdown .= '<option value="' . $dep->department_code . '" selected >' . $dep->department_name . ' - (' . $dep->department_code . ')</option>';
                    } else {
                        $dep_dropdown .= '<option value="' . $dep->department_code . '" >' . $dep->department_name . ' - (' . $dep->department_code . ')</option>';
                        // }
                    }
                } else {
                    $dep_dropdown .= '<option selected >No Department Found</option>';
                }

                if (isset($advance->gl_acc_code)) {

                    $itm = DB::table('acc_items as i')
                        ->join('acc_sub_gl_accounts as asga', 'i.SUB_GL_ACC_CODE', '=', 'asga.SUB_GL_ACC_CODE')
                        ->where('asga.gl_acc', $advance->gl_acc_code)
                        ->where('i.item_code', $advance->item_code)
                        ->where('i.status', 'Active')
                        ->select('i.item_code', 'i.item', 'asga.sub_gl_acc', 'i.sub_gl_acc_code')
                        ->first();
                    // dd($itm);


                    // foreach ($departments as $department) {
                    if ($itm->item_code == $advance->item_code) {
                        $itm_dropdown .= '<option value="' . $itm->item_code . '" selected >' . $itm->item . ' - (' . $itm->item_code . ')</option>';
                    } else {
                        $itm_dropdown .= '<option value="' . $itm->item_code . '" >' . $itm->item . ' - (' . $itm->item_code . ')</option>';
                        // }
                    }
                } else {
                    $itm_dropdown .= '<option selected >No Item Found</option>';
                }

                if (isset($advance->sub_gl_acc_code)) {
                    $subg_l = DB::table('acc_sub_gl_accounts')
                        ->where('sub_gl_acc_code', $advance->sub_gl_acc_code)
                        ->where('status', 'Active')
                        ->select('sub_gl_acc', 'sub_gl_acc_code')
                        // ->pluck('sub_gl_acc')
                        ->first();

                    if ($subg_l->sub_gl_acc_code == $advance->sub_gl_acc_code) {
                        $advance_subgl_dropdown .= '<option value="' . $subg_l->sub_gl_acc_code . '" selected >' . $subg_l->sub_gl_acc . ' - (' . $subg_l->sub_gl_acc_code . ')</option>';
                    } else {
                        $advance_subgl_dropdown .= '<option value="' . $subg_l->sub_gl_acc_code . '" >' . $subg_l->sub_gl_acc . ' - (' . $subg_l->sub_gl_acc_code . ')</option>';
                    }
                } else {
                    $advance_subgl_dropdown .= '<option selected >No Advance Sub Gl Found</option>';

                }
                // Check for unique rapv_no
                $rapvNo = htmlspecialchars($advance->rapv_no);


                // Append the HTML snippet for unique rapv_no
                $addrow .= '<tr>';
                $addrow .= '<td style="text-align:center;">';
                if (!in_array($rapvNo, $uniqueRapvNos)) {
                    $uniqueRapvNos[] = $rapvNo;

                    $addrow .= '    <a target="_blank" href="/requestfor/advance/paymenttovendor/pdf/' . $rapvNo . '">';
                    $addrow .= '        <i style="color: #3a825f;" class="fas fa-print mr-4"></i>';
                    $addrow .= '    </a>';
                }
                $addrow .= '</td>';

                $addrow .= '<td align="center">';
                $addrow .= '<input type="number" value="' . $advance->rapv_no . '" name="advance[' . $count2 . '][rapv_no]" readonly placeholder="RAPV No." class="form-control" style="min-width: 124px">';
                $addrow .= '</td>';

                $addrow .= '<td align="center">';
                $addrow .= '<input type="number" value="' . $advance->po_no . '" name="advance[' . $count2 . '][po_no]" readonly placeholder="PO No." class="form-control" style="min-width: 124px">';
                $addrow .= '</td>';

                $addrow .= '<td align="center">';
                $addrow .= '<select class="form-select custom-select select2 adv_listing" id="adv_lst" style="text-align:center;">';
                $addrow .= $advance_subgl_dropdown;
                $addrow .= '</select>';
                $addrow .= '</td>';

                $addrow .= '<td align="center">';
                $addrow .= '<select class="form-select custom-select select2 pro_listing" id="proje_lst" style="text-align:center;">';
                $addrow .= $proj_dropdown;
                $addrow .= '</select>';
                $addrow .= '</td>';

                $addrow .= '<td align="center">';
                $addrow .= '<select class="form-select custom-select select2 ins_listing" id="insti_lst" style="text-align:center;">';
                $addrow .= $inst_dropdown;
                $addrow .= '</select>';
                $addrow .= '</td>';

                $addrow .= '<td align="center">';
                $addrow .= '<select class="form-select custom-select select2 dep_listing" id="depart_lst" style="text-align:center;">';
                $addrow .= $dep_dropdown;
                $addrow .= '</select>';
                $addrow .= '</td>';

                $addrow .= '<td align="center">';
                $addrow .= '<select class="form-select custom-select select2 item_list" name="advance[' . $count2 . '][item_code]" id="item_lst" style="text-align:center;">';
                $addrow .= $itm_dropdown;
                $addrow .= '</select>';
                $addrow .= '</td>';

                $addrow .= '<td align="center">';
                $addrow .= '<input type="text" class="expened-text" readonly value="' . $itm->sub_gl_acc_code . '" style="min-width: 100px" placeholder="Sub GL Acc Code">';
                $addrow .= '</td>';

                $addrow .= '<td align="center">';
                $addrow .= '<input type="text" value="' . htmlspecialchars($itm->sub_gl_acc) . '"  placeholder="Sub GL Acc" readonly class="expened-text" style="min-width: 200px">';
                $addrow .= '</td>';

                $addrow .= '<td align="center">';
                $addrow .= '<input type="text" value="' . $advance->received_qty . '" placeholder="0.00" min="1" minlength="0" class="form-control input8" inputattr="' . $count2 . '" readonly id="input80' . $count2 . '">';
                $addrow .= '</td>';

                $addrow .= '<td align="center">';
                $addrow .= '<input type="text" name="advance[' . $count2 . '][advance_unit_price]" value="' . $advance->unit_price_after_discount . '" placeholder="0.00" style="mins-width: 100px" min="1" minlength="0" class="form-control input9" inputattr="' . $count2 . '" readonly id="input90' . $count2 . '">';
                $addrow .= '</td>';

                $addrow .= '<td align="center">';
                $addrow .= '<input type="text" name="advance[' . $count2 . '][advance_total_amount]" value="' . $advance->total_purchase_price . '" placeholder="0.00" min="1" minlength="0" class="form-control input10" inputattr="' . $count2 . '" readonly id="input100' . $count2 . '">';
                $addrow .= '</td>';

                $addrow .= '<td align="center">';
                $addrow .= '<input type="text" value="' . $advance->description . '" readonly placeholder="Description" class="expened-text">';
                $addrow .= '</td>';

                $addrow .= '</tr>';
                $count2++;
            }



        }


        // dd($goodsReceivedNote);

        $vendor = DB::table('goods_received_note')->where('grn_no', $grn_no)->pluck('vendor_id')->first();
        // dd()
        $company_list = DB::select('select * from acc_companies');
        $vendor_list = DB::table('acc_vendor_profile')->get();

        if ($request->isfirst == 1) {
            //   dd($vendor);  
            $grn_list = DB::table('goods_received_note as grn')
                ->where('grn.vendor_id', $vendor)
                ->leftJoin('financial_advice_detail AS fa', 'grn.grn_no', '=', 'fa.grn_no')
                ->where('grn.grn_no', '!=', $grn_no)
                ->where('grn.status', 'Active')
                ->select('grn.grn_no')
                ->whereNull('fa.grn_no')
                ->get();

            $data['list'] = $grn_list;
            $data['isfirst'] = 1;
        } else {
            $data['isfirst'] = 0;
        }

        $response = [
            'lst' => $data,
            'goods_received_note_voucher' => $goodsReceivedNoteVoucher,
            'itemDetails' => $itemDetails,
            'company_codes' => $company_list,
            'vendor_company_list' => $vendor_list,
            'append_row' => $add,
            'grn_no' => $grn_no,
            'suggestions' => $suggestions,
            'random_number' => rand() // Generating a random number// Generating a random number
        ];

        if (isset($goodsReceivedNote->advance_payment_data) && !empty($addrow)) {
            $response['advance_append_row'] = $addrow;
        }

        return response()->json($response);
    }

    public function MergePDF_FA(Request $request)
    {
        if ($request->has('files')) {

            $fileNames = $request->input('files');
            $pdf = PDFMergerFacade::init();
            foreach ($fileNames as $fileName) {
                if (file_exists(public_path('/goods_received_note/' . $fileName))) {
                    $pdf->addPDF(public_path('/goods_received_note/' . $fileName), 'all');
                } else {

                    return response()->json(['error' => 'File does not exist submitted folder path'], 404);
                }
            }

            $mergedFileName = time() . '-financial-advice.pdf';
            $pdf->merge();

            $pdf->save(public_path('financial_advice/' . $mergedFileName));

            return response()->json(['path' => $mergedFileName, 'status' => true]);
        } else {
            return response()->json(['status' => false]);
        }
    }

    public function submitFinancialAdvice(Request $request)
    {
        $rules = [
            "invoice_doc" => 'required|file|mimes:pdf',
        ];

        $messages = [
            'invoice_doc.required' => 'The invoice is required please upload vendor invoice',
            'invoice_doc.mimes' => 'The invoice must be a PDF file.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            // dd($validator->errors()->all());

            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first()
            ]);
        }


        $status = '';
        $message = '';

        $check = DB::table('financial_advice')->where('fa_no', $request->input('fa_no'))->first();
        if (isset($check)) {

            return response()->json([
                'status' => false,
                'message' => 'already exist the fa no'
            ]);
        }
        $userprofile = $request->session()->get('userinfo');

        if ($request->has('submit_type')) {
            if ($request->submit_type === 'save') {
                $status = 'Active';
                $message = 'Saved';
            } elseif ($request->submit_type === 'save_as_draft') {
                $status = 'Draft';
                $message = 'Saved as Draft';
            }
        }
        $uploadedFiles = [];

        if ($request->hasFile('invoice_doc')) {
            $fileName = $request->invoice_doc->getClientOriginalName();
            $request->invoice_doc->move(public_path('financial_advice'), $fileName);
            $uploadedFiles[] = $fileName;
        }

        $advanceData = $request->input('advance');

        $formData = [];

        $formData = [
            'posting_date' => $request->input('posting_date') ? Carbon::parse($request->input('posting_date'))->format('Y-m-d') : null,
            'company_code' => $request->input('company_code') ?: null,
            'vendor_id' => $request->input('vendor_id') ?: null,
            'total_of_total_purchase_amount' => $request->input('totalInput1') ?: null,
            'saved_as' => $status,
            'created_by' => $userprofile->emp_id,
            'created_at' => Carbon::now(),
        ];

        // dd($formData);
        $fetchFiles = $request->input('fetch_files') ?: [];
        $uploadedFiles = $uploadedFiles ?? [];
        $combinedFiles = array_merge($fetchFiles, $uploadedFiles);
        $formData['file'] = implode(',', $combinedFiles);


        if ($request->submit_type !== 'save_as_draft') {
            $formData['fa_no'] = $request->input('fa_no') ?: '';
        }

        try {
            DB::beginTransaction();

            if ($request->has('voucher') && is_array($request->voucher)) {

                $insertedId = DB::table('financial_advice')->insertGetId($formData);

                $advanceDataMap = [];
                if (isset($advanceData)) {
                    foreach ($advanceData as $item) {
                        $key = $item['po_no'] . '-' . $item['item_code'];
                        $advanceDataMap[$key] = [
                            'rapv_no' => (int) $item['rapv_no'],
                            'advance_unit_price' => (float) $item['advance_unit_price'],
                            'advance_total_amount' => (float) $item['advance_total_amount']
                        ];
                    }
                }

                //   dd(1);

                $finalData = [];
                foreach ($request->voucher as $row) {
                    $key = $row['po_no'] . '-' . $row['item_code'];
                    $advanceData = $advanceDataMap[$key] ?? [];
                    $finalData[] = array_merge($row, $advanceData);
                }

                $formattedData = array_map(function ($item) use ($insertedId) {
                    return [
                        'FA_ID' => $insertedId,
                        'LOI_NO' => $item['loi_no'] ?? null,
                        'RFQ_NO' => $item['rfq_no'] ?? null,
                        'PO_NO' => $item['po_no'] ?? null,
                        'INVOICE_NO' => $item['invoice_no'] ?? null,
                        'DELIVERY_DATE' => $item['delivery_date'] ?? null,
                        'INVOICE_DATE' => $item['invoice_date'] ?? null,
                        'GL_ACC_CODE' => $item['gl_acc_code'] ?? null,
                        'PROJECT_ID' => $item['project_id'] ?? null,
                        'INSTITUTE_ID' => $item['institute_id'] ?? null,
                        'DEPARTMENT_ID' => $item['department_id'] ?? null,
                        'ITEM_CODE' => $item['item_code'] ?? null,
                        'ITEM' => $item['item'] ?? null,
                        'MEASUREMENT_OF_UNIT_CODE' => $item['measurement_of_unit_code'] ?? null,
                        'QTY' => (float) ($item['qty'] ?? 0),
                        'QTY_PRICE' => (float) ($item['qty_price'] ?? 0),
                        'TOTAL_PURCHASE_AMOUNT' => (float) ($item['total_purchase_amount'] ?? 0),
                        'DESCRIPTION' => $item['description'] ?? null,
                        'GRN_NO' => $item['grn_no'] ?? null,
                        'RAPV_NO' => !empty($item['rapv_no']) ? (float) $item['rapv_no'] : null,
                        'ADVANCE_UNIT_PRICE' => (float) ($item['advance_unit_price'] ?? 0),
                        'ADVANCE_TOTAL_AMOUNT' => (float) ($item['advance_total_amount'] ?? 0),
                    ];
                }, $finalData);

                $grnNos = array_column($formattedData, 'GRN_NO');
                $uniqueGrnNos = array_values(array_unique($grnNos));

                if (!empty($formattedData)) {
                    DB::table('financial_advice_detail')->insert($formattedData);

                    DB::table('goods_received_note')
                        ->whereIn('GRN_NO', $uniqueGrnNos)
                        ->update(['status' => 'Inactive']);
                }

            }

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Succesfully Financial Advice Created'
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
    public function vi(Request $request)
    {
        $r_comp_code = '';
        $array = [];
          $emp_id = Auth::user()->emp_id;
        //        $financialAdvice = DB::table('financial_advice AS fa')->select('fa.fa_no')->get();
  $ums_ins = DB::table('employees')->where('emp_id', $emp_id)->pluck('project_id')->first();
        if ($ums_ins == 4) {
     $financialAdvice = DB::table('financial_advice AS fa')
            ->select('fa.fa_no', 'fa.bill_type')
            ->leftJoin('acc_transactions_detail AS vi', 'fa.fa_no', '=', 'vi.fa_no')
            ->join('employees as emp', 'emp.emp_id', '=', 'fa.created_by')
            ->where('emp.project_id', $ums_ins)
            ->whereNull('vi.fa_no')
            // ->where('financial_advice.type','=','auto')
            // ->where('fa.type','=',null)
            ->where('fa.status', '!=', 'reject')
            ->where(function ($query) {
                $query->where('fa.bill_type', '=', 1)
                    ->orWhereNull('fa.bill_type');
            })

            ->get();
        // dd($financialAdvice);
        $financialAdvice1 = DB::table('financial_advice AS fa')
            ->select('fa.fa_no')
            ->leftJoin('signing_form AS sf', 'sf.form_no', '=', 'fa.fa_no')
            ->leftJoin('acc_transactions_detail AS vi', 'fa.fa_no', '=', 'vi.fa_no')
            ->join('employees as emp', 'emp.emp_id', '=', 'fa.created_by')
            ->where('emp.project_id', $ums_ins)
            ->whereNull('vi.fa_no')
            ->where('fa.bill_type', '=', 2)
            ->where('sf.form_type', '=', 'fa')
            ->where('sf.step', '=', 3)

            ->where('sf.status', '=', 'approved')
            ->get();
        // dd($financialAdvice1);

        $financialAdvice2 = DB::table('financial_advice AS fa')
            ->select('fa.fa_no')
            ->leftJoin('signing_form AS sf', 'sf.form_no', '=', 'fa.fa_no')
            ->leftJoin('acc_transactions_detail AS vi', 'fa.fa_no', '=', 'vi.fa_no')
            ->join('employees as emp', 'emp.emp_id', '=', 'fa.created_by')
            ->where('emp.project_id', $ums_ins)
            ->whereNull('vi.fa_no')
            ->where('fa.bill_type', '=', 3)
            ->where('sf.form_type', '=', 'fa')
            ->where('sf.step', '=', 1)

            ->where('sf.status', '=', 'approved')
            ->get();
        }

        else{

        
        $financialAdvice = DB::table('financial_advice AS fa')
            ->select('fa.fa_no', 'fa.bill_type')
            ->leftJoin('acc_transactions_detail AS vi', 'fa.fa_no', '=', 'vi.fa_no')
           
            ->whereNull('vi.fa_no')
            // ->where('financial_advice.type','=','auto')
            // ->where('fa.type','=',null)
            ->where('fa.status', '!=', 'reject')
            ->where(function ($query) {
                $query->where('fa.bill_type', '=', 1)
                    ->orWhereNull('fa.bill_type');
            })

            ->get();
        // dd($financialAdvice);
        $financialAdvice1 = DB::table('financial_advice AS fa')
            ->select('fa.fa_no')
            ->leftJoin('signing_form AS sf', 'sf.form_no', '=', 'fa.fa_no')
            ->leftJoin('acc_transactions_detail AS vi', 'fa.fa_no', '=', 'vi.fa_no')
            ->whereNull('vi.fa_no')
            ->where('fa.bill_type', '=', 2)
            ->where('sf.form_type', '=', 'fa')
            ->where('sf.step', '=', 3)

            ->where('sf.status', '=', 'approved')
            ->get();
        // dd($financialAdvice1);

        $financialAdvice2 = DB::table('financial_advice AS fa')
            ->select('fa.fa_no')
            ->leftJoin('signing_form AS sf', 'sf.form_no', '=', 'fa.fa_no')
            ->leftJoin('acc_transactions_detail AS vi', 'fa.fa_no', '=', 'vi.fa_no')
            ->whereNull('vi.fa_no')
            ->where('fa.bill_type', '=', 3)
            ->where('sf.form_type', '=', 'fa')
            ->where('sf.step', '=', 1)

            ->where('sf.status', '=', 'approved')
            ->get();
}

        $count = 0;
        foreach ($financialAdvice as $key => $value) {
            $array[$key]['fa_no'] = $value->fa_no;

            if ($value->bill_type != 1) {
                // dd(1);
                $array[$count]['type'] = 'auto';
            } else {
                $array[$count]['type'] = 'utility';

            }
            $count++;


        }
        // dd($array);

        foreach ($financialAdvice1 as $key => $value) {
            $array[$count]['fa_no'] = $value->fa_no;
            $array[$count]['type'] = 'Manual';

            $count++;



        }

        foreach ($financialAdvice2 as $key => $value) {
            $array[$count]['fa_no'] = $value->fa_no;
            $array[$count]['type'] = 'Internet and Security';

            $count++;



        }
        usort($array, function ($a, $b) {
            return strcmp($b['type'], $a['type']); // Sort descending
        });
        // dd($array);


        //  dd($financialAdvice);

        $vi_no = DB::table('financial_advice')->max('fa_no');
        $vi_no = $vi_no + 1;

        if (!$financialAdvice) {
            return response()->json(['error' => 'Financial Advice not found for this FA No'], 404);
        }
        $sub1 = DB::table('acc_vendor_profile')->select('id', 'vendor_company_name')->get();
        $sub2 = DB::table('acc_sub_gl_accounts')
            ->select('sub_gl_acc_code', 'sub_gl_acc')
            ->where('status', 'Active')
            ->get();

        $sub = [];

        // Add vendor data from $sub1
        foreach ($sub1 as $value) {
            $sub[] = [
                'sub_gl_acc_code' => $value->id,
                'sub_gl_acc' => $value->vendor_company_name
            ];
        }

        // Add account data from $sub2
        foreach ($sub2 as $value) {
            $sub[] = [
                'sub_gl_acc_code' => $value->sub_gl_acc_code,
                'sub_gl_acc' => $value->sub_gl_acc
            ];
        }

        // dd($sub);



        $i = DB::select('SELECT company_code, institute_code, institute_name, project_code,faculty_code FROM acc_institute');
        // dd($i);
        $p = DB::table('acc_operating_units')->get();

        $d = DB::table('acc_institute as i')
            ->select('i.company_code', 'i.institute_code', 'i.institute_name', 'd.department_code', 'd.department_name')
            ->leftJoin('acc_department as d', 'i.faculty_code', '=', 'd.faculty_code')
            ->get();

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
        $wtr = DB::table('acc_withholding_tr_detail')
            ->leftJoin('acc_sub_gl_accounts', 'acc_sub_gl_accounts.sub_gl_acc_code', '=', 'acc_withholding_tr_detail.sub_gl_acc_code')
            ->where('acc_withholding_tr_detail.tax_rate', '!=', null)
            ->where('acc_withholding_tr_detail.tax_year', $year)
            ->where('acc_withholding_tr_detail.status', 'Active')
            ->select('acc_sub_gl_accounts.sub_gl_acc', 'acc_withholding_tr_detail.sub_gl_acc_code', 'acc_withholding_tr_detail.old_wtr_id', 'acc_withholding_tr_detail.tax_rate')
            ->get();

        return view('accounts.finance.store.create_vendor_invoice', compact('wtr', 'd', 'p', 'i', 'sub', 'r_comp_code', 'financialAdvice', 'array'));
    }
    public function mergepdfforvi($id)
    {
        $document = '';
        $Fa = DB::table('financial_advice')
            ->join('financial_advice_detail', 'financial_advice_detail.fa_id', '=', 'financial_advice.id')
            ->where('fa_no', $id)->get();



    }
    public function getDocs(Request $request)
    {
        $fa = DB::table('financial_advice')
            ->join('financial_advice_detail', 'financial_advice_detail.fa_id', '=', 'financial_advice.id')
            ->where('fa_no', $request->fa_no)
            ->get()
            ->toArray();
        $loi = [];
        $cs = [];
        $po = [];
        $vend_doc = [];
        $grn = [];
        $grn_file = [];

        $fa_file = explode(',', $fa[0]->file);
        // dd(        $fa_file);
        foreach ($fa as $item) {
            if (isset($item->loi_no)) {
                $loi[] = $item->loi_no;

            }
            if (isset($item->grn_no)) {
                $grn[] = $item->grn_no;

                $grn_file[] = DB::table('goods_received_note')->where('grn_no', $item->grn_no)->pluck('file')->first();

            }
            if (isset($item->po_no)) {
                $po[] = $item->po_no;



            }
            // $po[] = $item->po_no;
            $comp = DB::table('purchase_order')
                ->join('purchase_order_items', 'purchase_order_items.po_id', '=', 'purchase_order.id')
                ->where('po_no', $item->po_no)
                ->select('purchase_order_items.cs_no')
                ->get();
            foreach ($comp as $item) {
                $cs[] = $item->cs_no;

            }
        }
        $vendors = [];
        $cs = array_values(array_unique($cs));
        $loi = array_values(array_unique($loi));
        $po = array_values(array_unique($po));
        $grn = array_values(array_unique($grn));
        $grn_file = array_values(array_unique($grn_file));


        // dd($loi);
        foreach ($cs as $item) {
            $vendors = DB::table('purchase_comparative_statement_vendors')
                ->join('purchase_comparative_statement', 'purchase_comparative_statement_vendors.cs_id', '=', 'purchase_comparative_statement.id')
                ->where('cs_no', $item)
                ->select('vendor_id', 'rfq_no')
                ->distinct()
                ->get();
        }

        foreach ($vendors as $item) {
            $vend_doc[] = DB::table('request_for_quotation_by_vendor')
                ->where('rfq_no', $item->rfq_no)
                ->where('vendor_id', $item->vendor_id)
                ->pluck('vendor_file')
                ->first();

        }
        $vend_doc = array_values(array_unique($vend_doc));

        // dd($loi);
        return response()->json([
            'status' => true,
            'loi' => $loi,
            'cs' => $cs,
            'po' => $po,
            'vend_doc' => $vend_doc,
            'grn' => $grn,
            'grn_file' => $grn_file,
            'fa_file' => $fa_file
        ]);
    }
    public function fetchDatabyFA(Request $request)
    {
        $vendor = DB::table('financial_advice')->where('fa_no', $request->fa)->pluck('vendor_id')->first();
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

        $count = $request->count;
        $sub_gl = DB::table('acc_vendor_profile')
            ->where('id', $vendor)
            ->pluck('sub_gl_acc_code')
            ->first();

        $financial_advice = DB::table('financial_advice')
            ->leftjoin('acc_companies', 'acc_companies.company_code', '=', 'financial_advice.company_code')
            ->leftjoin('acc_vendor_profile', 'acc_vendor_profile.id', '=', 'financial_advice.vendor_id')
            ->join('financial_advice_detail', 'financial_advice_detail.fa_id', '=', 'financial_advice.id')
            ->select('financial_advice.*', 'financial_advice_detail.rapv_no', 'acc_vendor_profile.vendor_company_name', 'acc_vendor_profile.ntn_number', 'acc_vendor_profile.owner_cnic_number', 'acc_vendor_profile.vendor_type_code', 'acc_vendor_profile.income_code')
            ->where('financial_advice.fa_no', '=', $request->fa)
            ->first();
        if (isset($financial_advice->rapv_no)) {
            $rapv = DB::table('request_for_advance_payment')
                ->join('request_for_advance_paymt_item', 'request_for_advance_paymt_item.rapv_id', '=', 'request_for_advance_payment.id')
                ->where('request_for_advance_payment.rapv_no', $financial_advice->rapv_no)
                ->select('request_for_advance_payment.sub_gl_acc_code', 'request_for_advance_payment.advance_required')
                ->first();

            // dd($rapv_no);
        }
        $financial_advice_detail = DB::table('financial_advice_detail')
            ->where('fa_id', $financial_advice->id)
            ->select('grn_no', 'invoice_no', 'invoice_date', 'delivery_date')->get();
        // dd( $financial_advice);
        $financial_advice->sub_gl_acc_code = $sub_gl;
        $financial_advice->vendor_id = $vendor;

        $items = DB::table('acc_sub_gl_accounts as sub')
            ->join('acc_items as i', 'i.sub_gl_acc_code', '=', 'sub.sub_gl_acc_code')
            ->join('financial_advice_detail as pi', 'pi.item_code', '=', 'i.item_code')
            ->join('financial_advice as p', 'p.id', '=', 'pi.fa_id')
            ->groupBy('sub.sub_gl_acc_code', 'pi.department_id', 'sub.sub_gl_acc', 'pi.project_id', 'pi.institute_id', 'pi.invoice_date')
            ->select(
                'sub.sub_gl_acc_code',
                'pi.department_id',
                'pi.institute_id',
                'pi.invoice_date',
                // 'pi.grn_no',
                'pi.project_id',
                'sub.sub_gl_acc',
                DB::raw('SUM(pi.total_purchase_amount) as debit_amount'),
                DB::raw('SUM(pi.advance_total_amount) as advance_amount'),


            )
            ->where('p.fa_no', '=', $request->fa)
            ->orderBy('sub.sub_gl_acc_code', 'asc')
            ->get()
            ->toArray();

        $credit = [];
        $vendor_type = $financial_advice->vendor_type_code;
        $filer_status = DB::table('acc_activetaxpayerlist_offbr_incometax')
            ->where('ntn', $financial_advice->ntn_number)
            ->first();

        $cnic = str_replace("-", "", $financial_advice->owner_cnic_number);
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
        $income_code = $financial_advice->income_code;
        // dd($income_code);
        //   dd($income_code);

        foreach ($items as $index => $item) {

            $projectKey = $item->project_id;
            $item->fa_no = $request->fa;
            $item->credit_amount = 0;
            $item->type = 'debit';
            $item->grn_no = $financial_advice_detail[$index]->grn_no;
            $item->invoice_no = $financial_advice_detail[$index]->invoice_no;
            $item->invoice_date = $financial_advice_detail[$index]->invoice_date;
            $item->delivery_date = $financial_advice_detail[$index]->delivery_date;
            $faculty = DB::table('acc_department')->where('department_code', $item->department_id)->pluck('faculty_code')->first();
            // dd($faculty);
            if ($faculty != 'ADMIN') {
                $dean_office = DB::table('acc_department')
                    ->where('department_name', '=', 'DEAN OFFICE')

                    ->where('faculty_code', '=', $faculty)
                    ->pluck('department_code')
                    ->first();
            }

            $sub_gl = DB::table('acc_sub_gl_Accounts')
                ->join('acc_vendor_profile', 'acc_vendor_profile.sub_gl_acc_code', '=', 'acc_sub_gl_Accounts.sub_gl_acc_code')
                ->where('acc_vendor_profile.id', $financial_advice->vendor_id)->select('acc_sub_gl_Accounts.sub_gl_acc', 'acc_sub_gl_Accounts.sub_gl_acc_code')->first();

            if (isset($income_code)) {

                $tax_rate = DB::table('acc_withholding_tr_detail')
                    ->where('head_of_tax_section', $income_code)
                    ->where('tax_payer_status_code', $status)
                    ->where('vendor_type_code', $vendor_type)
                    ->where('tax_year', $year)
                    ->select('tax_rate', 'old_wtr_id')
                    ->first();
                // dd($tax_rate);

                $item->tax_id = $tax_rate->old_wtr_id;
                $item->tax_rate = $tax_rate->tax_rate;
                $item->tax_debit_amount = ($item->debit_amount * ($tax_rate->tax_rate / 100));
                $item->tax_credit_amount = 0;
                // dd(1);

            } else {


                $expense = DB::table('acc_withholding_tr_detail')
                    ->where('sub_gl_acc_code', $item->sub_gl_acc_code)
                    ->first();
                // dd(   $financial_advice->vendor_id);
                if ($vendor_type == 'VT03') {
                    $vendor_type = 'VT02';


                }
                // dd($expense);
                if (isset($expense)) {
                    $tax_rate = DB::table('acc_withholding_tr_detail')
                        ->where('head_of_tax_section', $expense->head_of_tax_section)
                        ->where('tax_payer_status_code', $status)
                        ->where('vendor_type_code', $vendor_type)

                        ->select('tax_rate', 'old_wtr_id')
                        ->get();
                } else {
                    $tax_rate = 0;
                }
                //   dd($tax_rate);
                $item->tax_rate = $tax_rate[0]->tax_rate ?? $tax_rate;
                $item->tax_id = $tax_rate[0]->old_wtr_id ?? null;
                // dd($item->tax_rate);

                $item->tax_debit_amount = ($item->debit_amount * ($item->tax_rate / 100));
                $item->tax_credit_amount = 0;

            }


            if (!isset($credit[$projectKey])) {
                if (isset($rapv->sub_gl_acc_code)) {
                    // dd(1);
                    $advance_sub_gl = DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $rapv->sub_gl_acc_code)->pluck('sub_gl_acc')->first();
                    $advance[$projectKey] = [
                        'grn_no' => $item->grn_no,
                        'fa_no' => $request->fa,
                        'sub_gl_acc_code' => $rapv->sub_gl_acc_code,
                        'tax_id' => $item->tax_id,
                        'department_id' => $dean_office ?? $item->department_id,
                        'institute_id' => $item->institute_id,
                        'project_id' => $projectKey,
                        'sub_gl_acc' => $advance_sub_gl,
                        'debit_amount' => 0,
                        'credit_amount' => 0,
                        'tax_rate' => $item->tax_rate,
                        'tax_debit_amount' => 0,
                        'tax_credit_amount' => 0,
                        'type' => 'credit',
                        'advance' => 1

                    ];
                    $advance[$projectKey]['credit_amount'] += $item->advance_amount;
                    $advance[$projectKey]['tax_credit_amount'] += ($item->advance_amount * ($item->tax_rate / 100));

                }
                if (isset($rapv->advance_required) && $rapv->advance_required == '100%') {
                    $credit = [];
                } else {
                    $credit[$projectKey] = [
                        'grn_no' => $item->grn_no,
                        'fa_no' => $request->fa,
                        'sub_gl_acc_code' => $vendor,
                        'tax_id' => $item->tax_id,
                        'department_id' => $dean_office ?? $item->department_id,
                        'institute_id' => $item->institute_id,
                        'project_id' => $projectKey,
                        'sub_gl_acc' => $financial_advice->vendor_company_name,
                        'debit_amount' => 0,
                        'credit_amount' => 0,
                        'tax_rate' => $item->tax_rate,
                        'tax_debit_amount' => 0,
                        'tax_credit_amount' => 0,
                        'type' => 'credit',
                        'advance' => 0
                    ];
                }
            }
            if (isset($rapv->advance_required) && $rapv->advance_required == '100%') {

            } else {
                $credit[$projectKey]['credit_amount'] += $item->debit_amount - $item->advance_amount;
                $credit[$projectKey]['tax_credit_amount'] += ($item->debit_amount * ($item->tax_rate / 100));
            }
            // Accumulate the credit amount for the project



        }

        $adjustment = 0;
        if (isset($advance) && !empty($credit)) {
            $advance_credit = array_merge($advance, array_values($credit));

        } else if (isset($advance) && empty($credit)) {
            $advance_credit = $advance;
            $adjustment = 1;
        } else {
            $advance_credit = $credit;
        }

        $itemsArray = array_map(function ($item) {
            return (array) $item;
        }, $items);

        $result = array_merge($itemsArray, array_values($advance_credit));

        // Sort the result array by project_id
        usort($result, function ($a, $b) {
            $projectComparison = strcmp($a['project_id'], $b['project_id']);
            if ($projectComparison !== 0) {
                return $projectComparison;
            }

            // If project_id is the same, sort by debit_amount in descending order
            return $b['debit_amount'] - $a['debit_amount'];
        });

        $departments = DB::table('acc_department')
            ->select('acc_department.department_code', 'acc_department.department_name')
            ->get();
        $sub_gl = DB::table('acc_sub_gl_accounts')
            ->where('status', 'Active')
            ->get();

        $wtr = DB::table('acc_withholding_tr_detail')
            ->leftJoin('acc_sub_gl_accounts', 'acc_sub_gl_accounts.sub_gl_acc_code', '=', 'acc_withholding_tr_detail.sub_gl_acc_code')
            ->where('acc_withholding_tr_detail.tax_rate', '!=', null)
            ->where('acc_withholding_tr_detail.tax_year', $year)
            ->where('acc_withholding_tr_detail.status', 'Active')
            ->select('acc_sub_gl_accounts.sub_gl_acc', 'acc_withholding_tr_detail.sub_gl_acc_code', 'acc_withholding_tr_detail.old_wtr_id', 'acc_withholding_tr_detail.tax_rate')
            ->get();
        // dd( $wtr );     

        $debit_row = '';
        $debit_total = 0;
        $credit_total = 0;
        foreach (array_values($result) as $key => $item) {
            //    dd($result);
            $debit_total += $item['debit_amount'];
            $credit_total += $item['credit_amount'];
            if ($item['type'] == 'credit' && $item['advance'] == 0) {
                $debit_row .= '<tr style="background-color:#90EE90">';

            } else {
                $debit_row .= '<tr>';

            }
            // dd($item)
            $debit_row .= '<td style="text-align:center;pdebit_rowing: 18px;">';
            // $debit_row .= '<input type="checkbox" class="deleteRowbyCheckbox">';
            $debit_row .= '</td>';
            $debit_row .= '<td align="center">';
            $debit_row .= '<button  onclick="getdocs( ' . ($item['fa_no'] ?? '') . ')" type="button" class="btn btn-primary docs" data-toggle="modal" data-target="#exampleModalCenter"  >
                                All Docs
                              </button>';
            $debit_row .= '</td>';
            $debit_row .= '<td align="center">';
            $debit_row .= '<input type="number" value="' . ($item['grn_no'] ?? '') . '"  name="voucher[' . $count . '][grn_no]" readonly placeholder="GRN No." class="form-control" style="min-width: 100px">';
            $debit_row .= '</td>';
            $debit_row .= '<td align="center">';
            $debit_row .= '<input type="number" value="' . ($item['fa_no'] ?? '') . '" name="voucher[' . $count . '][fa_no]" readonly placeholder="FA No." class="form-control" style="min-width: 100px">';
            $debit_row .= '</td>';


            if (intval($item['credit_amount']) <= 0 || $item['advance'] == 1) {
                $debit_row .= '<td align="center">';
                $debit_row .= '<select class="form-select custom-select select2 dept_listing"  style="text-align:center;" name="voucher[' . $count . '][sub_gl_acc_code]">';
                foreach ($sub_gl as $value) {
                    // dd($value->sub_gl_acc_code);
                    if ($value->sub_gl_acc_code == $item['sub_gl_acc_code']) {
                        $debit_row .= '<option value="' . $value->sub_gl_acc_code . '" selected >' . $value->sub_gl_acc . ' - (' . $value->sub_gl_acc_code . ')</option>';
                    } else {
                        $debit_row .= '<option value="' . $value->sub_gl_acc_code . '">' . $value->sub_gl_acc . ' - (' . $value->sub_gl_acc_code . ')</option>';
                    }
                }
                // dd($item['sub_gl_acc_code']);

                $debit_row .= '</select>';
                $debit_row .= '</td>';
            } else {
                $debit_row .= '<td align="center">';

                $debit_row .= '<input type="hidden" value="' . ($item['sub_gl_acc_code'] ?? '') . '" name="voucher[' . $count . '][sub_gl_acc_code]" class="form-control" style="min-width: 100px" readonly >';
                $val = $item['type'] == 'credit' ?: $item['sub_gl_acc'] ?? '';
                $debit_row .= '<input type="text" class="expened-text" style="min-width: 200px" readonly value="' . ($item['sub_gl_acc'] ?? '') . '">';
                $debit_row .= '</td>';
            }



            $debit_row .= '<td align="center">';
            $debit_row .= '<input type="text" class="expened-text" name="voucher[' . $count . '][project_code]" value="' . ($item['project_id'] ?? '') . '" readonly>';
            $debit_row .= '</td>';
            $debit_row .= '<td align="center">';
            $debit_row .= '<input type="text" class="expened-text" name="voucher[' . $count . '][institute_code]" value="' . ($item['institute_id'] ?? '') . '" readonly>';
            $debit_row .= '</td>';
            $debit_row .= '<td align="center">';
            $debit_row .= '<select class="form-select custom-select select2 dept_listing" style="text-align:center;" name="voucher[' . $count . '][department_code]">';
            foreach ($departments as $department) {
                if ($department->department_code == $item['department_id']) {
                    $debit_row .= '<option value="' . $department->department_code . '" selected >' . $department->department_name . ' - (' . $department->department_code . ')</option>';
                } else {
                    $debit_row .= '<option value="' . $department->department_code . '">' . $department->department_name . ' - (' . $department->department_code . ')</option>';
                }
            }

            $debit_row .= '</select>';
            $debit_row .= '</td>';

            $debit_row .= '<td align="center">';
            $debit_row .= '<select class="form-select custom-select select2 dept_listing"  style="text-align:center;" name="voucher[' . $count . '][wht_id]">';
            foreach ($wtr as $value) {
                if ($value->old_wtr_id == $item['tax_id']) {

                    $debit_row .= '<option value="' . $value->old_wtr_id . '" selected >' . $value->sub_gl_acc . ' - (' . $value->tax_rate . ')</option>';
                } else {
                    $debit_row .= '<option value="' . $value->old_wtr_id . '">' . $value->sub_gl_acc . ' - (' . $value->tax_rate . ')</option>';
                }
            }

            $debit_row .= '</select>';
            $debit_row .= '</td>';
            // $debit_row .= '<td align="center">';
            // $debit_row .= '<input type="hidden" class="form-control" style="min-width: 100px"  name="voucher[' . $count . '][wht_id]" value="' . ($item['tax_id'] ?? '') . '" >
            // <input type="text" class="form-control" style="min-width: 100px"   name="voucher[' . $count . '][wht_rate]" placeholder="WHT Rate" readonly value="' . ($item['tax_rate'] ?? '') . '" > ';
            // $debit_row .= '</td>';
            // $debit_row .= '<td align="center">';
            // $debit_row .= '<input type="text" name="voucher[' . $count . '][wht_amount_dr]" value="' . ($item['tax_debit_amount'] ?? '') . '" placeholder="WHT Amount CR" class="form-control input6" readonly style="min-width: 100px">';
            // $debit_row .= '</td>';
            // $debit_row .= '<td align="center">';
            // $debit_row .= '<input type="text" name="voucher[' . $count . '][wht_amount_cr]" value="' . ($item['tax_credit_amount'] ?? '') . '" placeholder="WHT Amount CR" readonly class="form-control input7" readonly style="min-width: 100px">';
            // $debit_row .= '</td>';
            $debit_row .= '<td align="center">';
            $debit_row .= '<input type="number" name="voucher[' . $count . '][debit_amount]" placeholder="0.00" value="' . ($item['debit_amount'] ?? '') . '"  class="form-control input4" style="min-width: 100px">';
            $debit_row .= '</td>';
            $debit_row .= '<td align="center">';
            $debit_row .= '<input type="number" name="voucher[' . $count . '][credit_amount]" value="' . ($item['credit_amount'] ?? '') . '"  placeholder="0.00" value="0" class="form-control input5" style="min-width: 100px" >';
            $debit_row .= '</td>';
            $debit_row .= '<td align="center">';
            $debit_row .= '<input type="number" value="' . ($item['invoice_no'] ?? '') . '"  name="voucher[' . $count . '][invoice_no]" readonly placeholder="Invoice No." class="form-control" style="min-width: 100px">';
            $debit_row .= '</td>';
            $debit_row .= '<td align="center">';
            $debit_row .= '<input type="date" value="' . ($item['invoice_date'] ?? '') . '"  name="voucher[' . $count . '][invoice_date]" class="form-control" style="min-width: 100px">';
            $debit_row .= '</td>';
            $debit_row .= '<td align="center">';
            $debit_row .= '<input type="date" value="' . ($item['delivery_date'] ?? '') . '"  name="voucher[' . $count . '][delivery_date]" class="form-control" style="min-width: 100px">';
            $debit_row .= '</td>';
            $debit_row .= '<td align="center">';
            $debit_row .= '<input type="text" name="voucher[' . $count . '][description]"  placeholder="Narration" class="expened-text">';
            $debit_row .= '</td>';
            $debit_row .= '</tr>';
            $count++;
        }


        $company_list = DB::select('select * from acc_companies');
        $vendor_list = DB::table('acc_vendor_profile')->get();
        $financial_advice->items = array_values($result);
        $financial_advice->total_debit = $debit_total;
        $financial_advice->total_credit = $credit_total;

        //document work
        $document = $request->document;


        $data = (array) $financial_advice;
        $response = [
            'financial_advice' => $data,
            'count' => $count,
            'append_row' => $debit_row,
            'company_codes' => $company_list,
            'vendor_company_list' => $vendor_list,
            'adjustment' => $adjustment
        ];

        if ($request->isfirst == 1) {
            $fa_list = DB::table('financial_advice')->where('vendor_id', $vendor)->where('fa_no', '!=', $request->fa)->select('fa_no')->get();
            $response['list'] = $fa_list;
            $response['isfirst'] = 1;
        } else {
            $response['isfirst'] = 0;
        }
        return response()->json($response);
    }
    // public function fetchDatabyFA(Request $request)
    // {
    //     try {
    //         $totalDebitAmount = 0;
    //         $debit_row = '';
    //         $credit_row = '';
    //         $input = $request->all();
    //         $count = $input['count'];
    //         $fa_no = $request->input('fa');
    //         $company_list = DB::select('select * from acc_companies');

    //         $financialAdviceGRN = DB::table('financial_advice_detail')
    //             ->join('financial_advice', 'financial_advice_detail.fa_id', '=', 'financial_advice.id')
    //             ->where('financial_advice.fa_no', $fa_no)
    //             ->get();

    //         $financialAdvice = DB::table('financial_advice')
    //             ->where('fa_no', $fa_no)
    //             ->first();

    //         $financialAdvice->products = $financialAdviceGRN;

    //         // $groupedFinancialAdviceGRN = $financialAdviceGRN->groupBy('project_id');

    //         // dd($groupedFinancialAdviceGRN);

    //         $vendor = DB::table('acc_vendor_profile')->where('vendor_company_name', $financialAdvice->products[0]->title_of_vendor)->get();
    //         $financialAdvicelist = DB::table('financial_advice as fa')
    //             ->select('fa.company_code', 'fa.title_of_vendor')
    //             ->leftJoin('vendor_invoice_detail as fa_dtl', 'fa.fa_no', '=', 'fa_dtl.fa_no')
    //             ->where('fa.saved_as', 'Active')
    //             ->whereNull('fa_dtl.fa_no')
    //             ->first();

    //         if ($financialAdvicelist) {
    //             $matchingFaNumbers = DB::table('financial_advice AS fa')
    //                 ->leftJoin('vendor_invoice_detail AS ref', 'fa.fa_no', '=', 'ref.fa_no')
    //                 ->whereNull('ref.fa_no')
    //                 ->where('fa.company_code', $financialAdvice->company_code)
    //                 ->where('fa.title_of_vendor', $financialAdvice->title_of_vendor)
    //                 ->get(['fa.fa_no']);
    //         } else {

    //             $matchingFaNumbers = [];
    //         }

    //         // dd($matchingFaNumbers);

    //         $subGlDetails = null;
    //         $departments = [];


    //         $itemCode = $financialAdvice->products[0]->item_code ?? null;

    //         if (!empty($itemCode)) {
    //             $subGlDetails = DB::table('acc_items')
    //                 ->join('acc_sub_gl_accounts', 'acc_items.SUB_GL_ACC_CODE', '=', 'acc_sub_gl_accounts.SUB_GL_ACC_CODE')
    //                 ->where('acc_items.item_code', $itemCode)
    //                 ->select('acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
    //                 ->first();
    //         }


    //         if (!empty($financialAdvice->products[0]->institute_id)) {

    //             $departments = DB::table('acc_department')
    //                 ->join('acc_institute', function ($join) {
    //                     $join->on('acc_department.faculty_code', '=', 'acc_institute.faculty_code');
    //                 })
    //                 ->where('acc_institute.institute_code', $financialAdvice->products[0]->institute_id)
    //                 ->select('acc_department.department_code', 'acc_department.department_name')
    //                 ->get();
    //         }
    //         // $financialAdvice->products[0]->title_of_vendor;
    //         $dept = DB::table('acc_department')
    //             ->select('department_code', 'department_name')->get();


    //         // dd($dept);
    //         $creditRowdata = DB::table('acc_department')
    //             ->join('acc_institute', 'acc_department.faculty_code', '=', 'acc_institute.faculty_code')
    //             ->where('acc_institute.institute_code', 'ADMIN')
    //             ->where('acc_department.department_code', 80004)
    //             ->get();

    //         $titleOfVendor = $financialAdvice->products[0]->title_of_vendor;

    //         // Fetch sub_gl_acc_code from acc_vendor_profile
    //         $vendor_profile = DB::table('acc_vendor_profile')
    //             ->where('vendor_company_name', $titleOfVendor)
    //             ->first();
    //         $sub_gl_acc_code = $vendor_profile ? $vendor_profile->sub_gl_acc_code : null;

    //         // Fetch sub_gl_acc from acc_sub_gl_accounts
    //         $sub_gl_acc = null;
    //         if ($sub_gl_acc_code) {
    //             $sub_gl_acc_data = DB::table('acc_sub_gl_accounts')
    //                 ->where('sub_gl_acc_code', $sub_gl_acc_code)
    //                 ->first();
    //             $sub_gl_acc = $sub_gl_acc_data ? $sub_gl_acc_data->sub_gl_acc : null;
    //         }


    //         // Fetch gl_acc_code from acc_sub_gl_accounts
    //         $gl_acc_code = DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $sub_gl_acc_code)->value('gl_acc');

    //         // Find group_acc_code from acc_gl_accounts
    //         $group_acc_code = $gl_acc_code ? DB::table('acc_gl_accounts')->where('gl_acc_code', $gl_acc_code)->value('group_acc_is_bs') : null;


    //         // dd($creditRowdata[0]->department_code);

    //         $dept_dropdown = '<option value="">Select Department</option>';

    //         $previousProjectId = null;
    //         $totalDebitAmount = 0;
    //         $array = '';
    //         foreach ($financialAdviceGRN as $index => $product) {
    //             $GroupAccName = '';

    //             if (!empty($product->company_code)) {
    //                 $GroupAccData = DB::table('acc_budget_group_accounts')
    //                     ->where('budget_group_acc_code', $product->group_acc_id)
    //                     ->first();

    //                 if ($GroupAccData) {
    //                     $GroupAccName = $GroupAccData->budget_group_acc ?? '';
    //                 }
    //             }

    //             $projectName = '';
    //             if (!empty($product->project_id)) {
    //                 $projectData = DB::table('acc_operating_units')
    //                     ->where('project_code', $product->project_id)
    //                     ->first();
    //                 if ($projectData) {
    //                     $projectName = $projectData->project_name;
    //                 }
    //             }

    //             $instituteName = '';
    //             if (!empty($product->institute_id)) {
    //                 $instituteData = DB::table('acc_institute')
    //                     ->where('institute_code', $product->institute_id)
    //                     ->first();
    //                 if ($instituteData) {
    //                     $instituteName = $instituteData->institute_name;
    //                 }
    //             }

    //             $formattedDeliveryDate = !empty($product->delivery_date) ? date('Y-m-d', strtotime($product->delivery_date)) : '';
    //             // dd($product->group_acc_id);
    //             $debit_row .= '<tr>';
    //             $debit_row .= '<td style="text-align:center;pdebit_rowing: 18px;">';
    //             $debit_row .= '<input type="checkbox" class="deleteRowbyCheckbox">';
    //             $debit_row .= '</td>';
    //             $debit_row .= '<input type="text" name="voucher[' . $count . '][budget_group_acc_code]" value="' . $product->group_acc_id . '">';
    //             $debit_row .= '<input type="text" name="voucher[' . $count . '][group_acc_code]" value="' . $group_acc_code . '">';
    //             $debit_row .= '<td align="center">';
    //             $debit_row .= '<input type="number" value="' . ($product->grn_no ?? '') . '" name="voucher[' . $count . '][grn_no]" readonly placeholder="GRN No." class="form-control" style="min-width: 100px">';
    //             $debit_row .= '</td>';
    //             $debit_row .= '<td align="center">';
    //             $debit_row .= '<input type="number" value="' . ($product->fa_no ?? '') . '" name="voucher[' . $count . '][fa_no]" readonly placeholder="FA No." class="form-control" style="min-width: 100px">';
    //             $debit_row .= '</td>';
    //             $debit_row .= '<td align="center">';
    //             $debit_row .= '<input type="number" value="' . ($product->invoice_no ?? '') . '" name="voucher[' . $count . '][invoice_no]" readonly placeholder="Invoice No." class="form-control" style="min-width: 100px">';
    //             $debit_row .= '</td>';
    //             $debit_row .= '<td align="center">';
    //             $debit_row .= '<input type="date" value="' . $formattedDeliveryDate . '" name="voucher[' . $count . '][delivery_date]" readonly class="form-control" style="min-width: 100px">';
    //             $debit_row .= '</td>';
    //             $debit_row .= '<td align="center">';
    //             $debit_row .= '<input type="date" name="voucher[' . $count . '][payment_due_date]" class="form-control" style="min-width: 100px">';
    //             $debit_row .= '</td>';
    //             $debit_row .= '<td align="center">';
    //             $debit_row .= '<input type="text" name="voucher[' . $count . '][sub_gl_acc_code]" class="form-control" style="min-width: 100px" readonly value="' . ($subGlDetails ? $subGlDetails->sub_gl_acc_code : '') . '">';
    //             $debit_row .= '</td>';
    //             $debit_row .= '<td align="center">';
    //             $debit_row .= '<input type="text" class="expened-text" style="min-width: 200px" readonly value="' . ($subGlDetails ? $subGlDetails->sub_gl_acc : '') . '">';
    //             $debit_row .= '</td>';
    //             $debit_row .= '<td align="center">';
    //             $debit_row .= '<input type="text" class="expened-text" value="(' . $product->project_id . ')-' . $projectName . '" readonly>';
    //             $debit_row .= '<input type="hidden" name="voucher[' . $count . '][project_code]" value="' . $product->project_id . '">';
    //             $debit_row .= '</td>';
    //             $debit_row .= '<td align="center">';
    //             $debit_row .= '<input type="text" class="expened-text" value="(' . $product->institute_id . ')-' . $instituteName . '" readonly>';
    //             $debit_row .= '<input type="hidden" name="voucher[' . $count . '][institute_code]" value="' . $product->institute_id . '">';
    //             $debit_row .= '</td>';
    //             $debit_row .= '<td align="center">';
    //             $debit_row .= '<select class="form-select custom-select select2 dept_listing" id="dpt_lst" style="text-align:center;" name="voucher[' . $count . '][department_code]">';
    //             foreach ($departments as $department) {
    //                 if ($department->department_code == $product->department_id) {
    //                     $dept_dropdown .= '<option value="' . $department->department_code . '" selected >' . $department->department_name . ' - (' . $department->department_code . ')</option>';
    //                 } else {
    //                     $dept_dropdown .= '<option value="' . $department->department_code . '">' . $department->department_name . ' - (' . $department->department_code . ')</option>';
    //                 }
    //             }
    //             $debit_row .= $dept_dropdown;
    //             $debit_row .= '</select>';
    //             $debit_row .= '</td>';
    //             $debit_row .= '<td align="center">';
    //             $debit_row .= '<input type="text" class="form-control" style="min-width: 100px" name="voucher[' . $count . '][wht_rate]" placeholder="WHT Rate" readonly>';
    //             $debit_row .= '</td>';
    //             $debit_row .= '<td align="center">';
    //             $debit_row .= '<input type="text" name="voucher[' . $count . '][wht_amount_dr]" placeholder="WHT Amount CR" class="form-control" readonly style="min-width: 100px">';
    //             $debit_row .= '</td>';
    //             $debit_row .= '<td align="center">';
    //             $debit_row .= '<input type="text" name="voucher[' . $count . '][wht_amount_cr]" placeholder="WHT Amount CR" readonly class="form-control" readonly style="min-width: 100px">';
    //             $debit_row .= '</td>';

    //             $totalDebitAmount += $product->total_purchase_amount;
    //             $debitAmount = isset($product->total_purchase_amount) ? $product->total_purchase_amount : '0.00';
    //             $creditAmount = isset($totalDebitAmount) ? $totalDebitAmount : '0.00';

    //             $debit_row .= '<td align="center">';
    //             $debit_row .= '<input type="number" name="voucher[' . $count . '][debit_amount]" placeholder="0.00" value="' . $debitAmount . '" readonly class="form-control input4" style="min-width: 100px">';
    //             $debit_row .= '</td>';
    //             $debit_row .= '<td align="center">';
    //             $debit_row .= '<input type="number" name="voucher[' . $count . '][credit_amount]" placeholder="0.00" value="0" class="form-control input5" style="min-width: 100px" readonly>';
    //             $debit_row .= '</td>';
    //             $debit_row .= '<td align="center">';
    //             $debit_row .= '<input type="text" name="voucher[' . $count . '][description]" value="' . ($product->description ?? '') . '" placeholder="Description" class="expened-text">';
    //             $debit_row .= '</td>';
    //             $debit_row .= '</tr>';

    //             $array .= $debit_row;
    //             // dd($array);

    //             $count++;
    //             if ($previousProjectId !== $product->project_id) {
    //                 // If project ID changes, append credit row
    //                 if ($previousProjectId !== null) {
    //                     // Append credit row with the accumulated total debit amount
    //                     $credit_row .= '<tr>';
    //                     $credit_row .= '<td style="text-align:center;padding: 18px;">';
    //                     $credit_row .= '<input type="checkbox" class="deleteRowbyCheckbox">';
    //                     $credit_row .= '</td>';
    //                     $credit_row .= '<input type="text" name="credit[' . $count . '][budget_group_acc_code]" value="' . $product->group_acc_id . '">';
    //                     $credit_row .= '<input type="text" name="credit[' . $count . '][group_acc_code]" value="' . $group_acc_code . '">';
    //                     $credit_row .= '<td align="center">';
    //                     $credit_row .= '<input type="number" value="' . ($product->grn_no ?? '') . '" name="credit[' . $count . '][grn_no]" readonly placeholder="GRN No." class="form-control" style="min-width: 100px">';
    //                     $credit_row .= '</td>';
    //                     $credit_row .= '<td align="center">';
    //                     $credit_row .= '<input type="number" value="' . ($product->fa_no ?? '') . '" name="credit[' . $count . '][fa_no]" readonly placeholder="FA No." class="form-control" style="min-width: 100px">';
    //                     $credit_row .= '</td>';
    //                     $credit_row .= '<td align="center">';
    //                     $credit_row .= '<input type="number" value="" name="credit[' . $count . '][invoice_no]" readonly placeholder="Invoice No." class="form-control" style="min-width: 100px">';
    //                     $credit_row .= '</td>';
    //                     $credit_row .= '<td align="center">';
    //                     $credit_row .= '<input type="date" readonly value="" name="credit[' . $count . '][delivery_date]" class="form-control" style="min-width: 100px">';
    //                     $credit_row .= '</td>';
    //                     $credit_row .= '<td align="center">';
    //                     $credit_row .= '<input type="date" name="credit[' . $count . '][payment_due_date]" class="form-control" style="min-width: 100px">';
    //                     $credit_row .= '</td>';
    //                     $credit_row .= '<td align="center">';
    //                     $credit_row .= '<input type="text" name="credit[' . $count . '][sub_gl_acc_code]" class="form-control" style="min-width: 100px" readonly value="' . ($sub_gl_acc_code ? $sub_gl_acc_code : '') . '">';
    //                     $credit_row .= '</td>';
    //                     $credit_row .= '<td align="center">';
    //                     $credit_row .= '<input type="text" class="expened-text" style="min-width: 200px" readonly value="' . ($sub_gl_acc ? $sub_gl_acc : '') . '">';
    //                     $credit_row .= '</td>';
    //                     $credit_row .= '<td align="center">';
    //                     $credit_row .= '<input type="text" class="expened-text" value="" readonly>';
    //                     $credit_row .= '<input type="hidden" name="credit[' . $count . '][project_code]" value="">';
    //                     $credit_row .= '</td>';
    //                     $credit_row .= '<td align="center">';
    //                     $credit_row .= '<input type="text" class="expened-text" value="" readonly>';
    //                     $credit_row .= '<input type="hidden" name="credit[' . $count . '][institute_code]" value="">';
    //                     $credit_row .= '</td>';
    //                     $credit_row .= '<td align="center">';
    //                     $credit_row .= '<select class="form-select custom-select select2 dept_listing" id="dpt_lst" style="text-align:center;" name="credit[' . $count . '][department_code]">';
    //                     // foreach ($dept as $department) {
    //                     //     if ($department->department_code == $product->department_code) {
    //                     //         // dd(0);
    //                     //         $dept_dropdown .= '<option value="' . $department->department_code . '" selected >' . $department->department_name . ' - (' . $department->department_code . ')</option>';
    //                     //     } else {
    //                     //         $dept_dropdown .= '<option value="' . $department->department_code . '">' . $department->department_name . ' - (' . $department->department_code . ')</option>';
    //                     //     }
    //                     // }
    //                     // $credit_row .= $dept_dropdown;
    //                     $credit_row .= '</select>';
    //                     $credit_row .= '</td>';
    //                     $credit_row .= '<td align="center">';
    //                     $credit_row .= '<input type="text" class="form-control" style="min-width: 100px" name="credit[' . $count . '][wht_rate]" placeholder="WHT Rate" readonly>';
    //                     $credit_row .= '</td>';
    //                     $credit_row .= '<td align="center">';
    //                     $credit_row .= '<input type="text" name="credit[' . $count . '][wht_amount_dr]" placeholder="WHT Amount CR" class="form-control" readonly style="min-width: 100px">';
    //                     $credit_row .= '</td>';
    //                     $credit_row .= '<td align="center">';
    //                     $credit_row .= '<input type="text" name="credit[' . $count . '][wht_amount_cr]" placeholder="WHT Amount CR" readonly class="form-control" readonly style="min-width: 100px">';
    //                     $credit_row .= '</td>';
    //                     $credit_row .= '<td align="center">';
    //                     $credit_row .= '<input type="number" name="credit[' . $count . '][debit_amount]" placeholder="0.00" readonly value="' . $totalDebitAmount . '" class="form-control input4" style="min-width: 100px">';
    //                     $credit_row .= '</td>';
    //                     $credit_row .= '<td align="center">';
    //                     $credit_row .= '<input type="number" name="credit[' . $count . '][credit_amount]" placeholder="0.00" value="' . $totalDebitAmount . '" class="form-control input5" style="min-width: 100px" readonly>';
    //                     $credit_row .= '</td>';
    //                     $credit_row .= '<td align="center">';
    //                     $credit_row .= '<input type="text" value="' . ($product->description ?? '') . '" name="credit[' . $count . '][description]" placeholder="Description" class="expened-text">';
    //                     $credit_row .= '</td>';
    //                     $credit_row .= '</tr>';
    //                     // Reset total debit amount for the next project
    //                     $totalDebitAmount = 0;
    //                     // Increment count for credit row
    //                     $count++;
    //                     $array .= $credit_row;
    //                 }
    //                 // Append debit row as usual
    //                 // Your existing code...

    //                 // Update previous project ID
    //                 $previousProjectId = $product->project_id;
    //             } else {
    //                 // If project ID remains the same, accumulate debit amounts
    //                 $totalDebitAmount += $product->total_purchase_amount;
    //             }

    //             // $project = $product->project_id ;

    //         }

    //         return response()->json([
    //             'financial_advice_grn' => $financialAdviceGRN,
    //             'append_row' => $array,
    //             'random_number' => rand(),
    //             'company_codes' => $company_list,
    //             'vendor_company_list' => $vendor,
    //             'matching_fa_numbers' => $matchingFaNumbers
    //         ]);
    //     } catch (\Exception $e) {

    //         return response()->json(['error' => $e->getMessage()], 500);
    //     }
    // }


    public function InsertVendorInvoice1(Request $request)
    {
        try {
            $narration = array_filter($request->input('voucher', []), function ($item) {
                return isset($item['description']) && !empty(trim($item['description']));
            });

            if (count($narration) !== count($request->input('voucher', []))) {
                return response()->json([
                    'status' => false,
                    'message' => ['Narration is Required! Please enter narration in each row.']
                ]);
            }
            // dd($request->all());

            DB::beginTransaction();
            $transaction_id = DB::table('transactions')->max('transaction_id');
            // $invoice = DB::table('transactions')->max('ums_transaction_id');
            // $inv_id = explode("-", $invoice);
            // $new_ums_transaction_id = $invoice != null && $inv_id[0] == 'VI' ? $inv_id[1] + 1 : 1;
            // $new_ums_transaction_id = 'VI-' . $new_ums_transaction_id;
            $invoice = DB::table('transactions')
                ->select(
                    DB::raw('MAX(TO_NUMBER(UMS_TRANSACTION_ID)) as UMS_TRANSACTION_ID'),
                )
                ->value('UMS_TRANSACTION_ID');

            $new_ums_transaction_id = $invoice + 1;
            $auto_id = $new_ums_transaction_id;
            $transaction = [];
            $transaction_details = [];
            // dd($new_ums_transaction_id );
            foreach ($request->voucher as $index => $item) {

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
                        'company_code' => $request->assign_company ?? 'HU',
                        'transaction_id' => $transaction_id,
                        'ums_transaction_id' => $new_ums_transaction_id,
                        'transaction_date' => date('Y-m-d', strtotime($request->value_date)),
                        'project_id' => $project_id,
                        'voucher_type' => 'JV',
                        't_type' => $request->adjustment == 1 ? 'ADJ' : 'VI',
                        'advance_amount' => $request->advance_amount,
                        'amount_of_returned' => $request->amount_of_returned,
                        'beneficiary_id' => $request->title_of_vendor,
                        'voucher_type_sno' => $voucher_type_serial,
                        'transaction_narration' => $item['description'],
                        'entry_user' => auth()->id(),
                        'entry_date' => date('Y-m-d', strtotime($request->posting_date)),
                        'entry_time' => now()->format('H:i'),
                        'ledger_type' => 'Normal', // Use transaction_id as voucher_type_sno or adjust as needed
                    ];
                }

                // Add the transaction data to the $transaction array using project_id as the key

                // Add the transaction details data to the $transaction_details array using transaction_id as the key
                $result = DB::table('transactions')
                    ->select(DB::raw('COALESCE(MAX(voucher_type_sno), 0) + 1 as v_voucher_type_sno'))
                    ->where('voucher_type', $transaction[$projectKey]['voucher_type'])
                    ->where('project_id', $transaction[$projectKey]['project_id'])
                    ->first();
                $transaction[$projectKey]['voucher_type_sno'] = $result->v_voucher_type_sno;
            }
            $transaction = array_values($transaction);
            // dd($transaction);

            $filename = null;

            if ($request->hasFile('fbr_docs')) {
                $file = $request->file('fbr_docs');

                $ext = $file->getClientOriginalExtension();
                $filename = time() . '-' . $index . '.' . $ext;

                $file->move(public_path() . '/vendor/invoice/', $filename);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'Upload fbr document'
                ]);
            }
            $acc_transaction = [
                'transaction_id' => $new_ums_transaction_id,
                'voucher_type' => $request->adjustment == 1 ? 'ADJ' : 'INV',
                'entry_user' => auth()->id(),
                'entry_date' => date('Y-m-d'),
                'entry_time' => now()->format('H:i'),
                'ledger_type' => 'Normal',
                'beneficiary_id' => $request->title_of_vendor,
                'created_by' => auth()->id(),
                'company_code' => $request->company_code,
                'transaction_date' => date('Y-m-d', strtotime($request->value_date)),
                'docs' => $filename,
            ];

            DB::table('acc_transactions')->insert($acc_transaction);
            $acc_transaction_detail = [];
            foreach ($request->voucher as $index => $item) {
                // dd($item['wht_id']);
                $acc_transaction_detail[$index]['transaction_id'] = $new_ums_transaction_id;
                $acc_transaction_detail[$index]['grn_no'] = $item['grn_no'] ?? null;
                $acc_transaction_detail[$index]['fa_no'] = $item['fa_no'] ?? null;
                $acc_transaction_detail[$index]['voucher_no'] = $item['invoice_no'] ?? null;
                $acc_transaction_detail[$index]['delivery_date'] = $item['delivery_date'] ?? null;
                $acc_transaction_detail[$index]['project_code'] = $item['project_code'] ?? null;
                $acc_transaction_detail[$index]['department_code'] = $item['department_code'] ?? null;
                $acc_transaction_detail[$index]['sub_gl_acc_code'] = $item['sub_gl_acc_code'] ?? null;
                $acc_transaction_detail[$index]['institute_code'] = $item['institute_code'] ?? null;
                $acc_transaction_detail[$index]['debit_amount'] = $item['debit_amount'] ?? null;
                $acc_transaction_detail[$index]['credit_amount'] = $item['credit_amount'] ?? null;
                $acc_transaction_detail[$index]['wht'] = DB::table('acc_withholding_tr_detail')->where('old_wtr_id', $item['wht_id'])->pluck('tax_rate')->first() ?? null;

                $acc_transaction_detail[$index]['remarks'] = $item['description'] ?? null;

                DB::table('financial_advice')->where('fa_no', $item['fa_no'])->update([
                    'status' => 'Inactive',
                ]);

            }
            // dd($request->all());
            $voucher = $request->adjustment == 1 ? 'adj' : 'vi';
            $max = DB::table('signing')->where('form_type', $voucher)->max('step');
            $id = DB::table('signing_form')->max('id');
            for ($i = 0; $i < $max; $i++) {
                DB::table('signing_form')->insert(
                    [
                        'id' => $id + $i + 1,
                        'form_type' => $voucher,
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
            //    dd($transaction);
            foreach ($transaction as $key => $value) {
                DB::table('transactions')->insert($value);
            }
            foreach ($request->voucher as $k => $v) {
                //  dd($v);
                $project_id = DB::table('acc_operating_units')->where('project_code', '=', $v['project_code'])->pluck('old_project_id')->first();

                $filteredTransactions = array_filter($transaction, function ($transaction) use ($project_id) {
                    return $transaction['project_id'] == $project_id;
                });
                $transactionIds = array_column($filteredTransactions, 'transaction_id');
                $department_id = DB::table('acc_department')->where('department_code', '=', $v['department_code'])->pluck('old_departments_id1')->first();

                $ums_faculty_code = DB::table('acc_department')->where('department_code', $v['department_code'])->pluck('faculty_code')->first();
                $faculty_id = DB::table('acc_faculties')
                    ->join('faculties', 'faculties.faculty_id', '=', 'acc_faculties.old_faculty_id1')
                    ->where('acc_faculties.faculty_code', $ums_faculty_code)
                    ->pluck('faculties.faculty_id')
                    ->first();
                $check = DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $v['sub_gl_acc_code'])->first();
                if (isset($check)) {
                    $account_id = DB::table('acc_sub_gl_accounts')
                        ->join('detail_chart_of_accounts', 'detail_chart_of_accounts.detail_account_id', '=', 'acc_sub_gl_accounts.old_gl_id1')
                        ->where('acc_sub_gl_accounts.sub_gl_acc_code', '=', $v['sub_gl_acc_code'])
                        ->pluck('detail_chart_of_accounts.detail_account_id')
                        ->first();
                } else {
                    $account_id = $request->title_of_vendor;
                }

                $transaction_details[$k] = [
                    'transaction_id' => reset($transactionIds),
                    'DR' => $v['debit_amount'] ? intval($v['debit_amount']) : null,
                    'CR' => $v['credit_amount'] ? intval($v['credit_amount']) : null,
                    'DETAIL_NARRATION' => $v['description'],
                    'delivery_date' => $v['delivery_date'],
                    'invoice_date' => $v['invoice_date'],
                    'invoice_no' => $v['invoice_no'],
                    'delivery_date' => $v['delivery_date'],
                    'DEPARTMENT_ID' => intval($department_id),
                    'FACULTY_ID' => intval($faculty_id),
                    'WITHHOLDING_TAX_ID' => $v['wht_id'] ?? null,
                    //             "wht_rate" => null
                    //   "wht_amount_dr" => null
                    //   "wht_amount_cr" => null
                    'DETAIL_ACCOUNT_ID' => intval($account_id),
                    'EMP_ID' => intval($request->assign_code),
                    'PAY_TO' => DB::table('acc_vendor_profile')->where('id', $request->title_of_vendor)->pluck('account_title')->first(),
                    'Creation_Date' => date('Y-m-d'),
                    'TRANSACTION_TYPE' => 'unclear',
                    'created_by' => auth()->id()
                ];
            }
            // dd($transaction_details);


            foreach ($transaction_details as $k => $v) {
                DB::table('transactions_detail')->insert($v);
            }

            DB::commit();
            // dd($new_ums_transaction_id);

            return response()->json([
                'status' => true,
                'id' => $auto_id,
                'message' => 'Succesfully Vendor Invoice Created'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            // dd(1);
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
    }
    public function InsertVendorInvoice(Request $request)
    {
        // dd($request->all());
        $rules = [
            'voucher.*.total_of_debit_amount' => 'required|filled',
            'voucher.*.total_of_credit_amount' => 'required|filled',
        ];

        // Add a custom validation rule to check if totals are equal
        $rules['voucher.*'] = function ($attribute, $value, $fail) {
            $debitTotal = collect($value['debit_amount'])->sum();
            $creditTotal = collect($value['credit_amount'])->sum();

            if ($debitTotal != $creditTotal) {
                $fail('The total of debit amounts must be equal to the total of credit amounts.');
            }
        };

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

        $status = '';
        $message = '';

        $userprofile = $request->session()->get('userinfo');

        if ($request->has('submit_type')) {
            if ($request->submit_type === 'save') {
                $status = 'Active';
                $message = 'Saved';
            } elseif ($request->submit_type === 'save_as_draft') {
                $status = 'Draft';
                $message = 'Saved as Draft';
            }
        }

        $uploadedFiles = [];
        if ($request->hasFile('upload_file') || is_array($request->upload_file) || $request->has('upload_file')) {
            foreach ($request->upload_file as $file) {
                $fileName = $file->getClientOriginalName();
                $file->move(public_path('vendor_invoice'), $fileName);
                $uploadedFiles[] = $fileName;
            }
        }

        $formData = [
            'posting_date' => $request->input('posting_date') ? Carbon::parse($request->input('posting_date'))->format('Y-m-d') : null,
            'value_date' => $request->input('value_date') ? Carbon::parse($request->input('value_date'))->format('Y-m-d') : null,
            'company_code' => $request->input('company_code') ?: null,
            'title_of_vendor' => $request->input('title_of_vendor') ?: null,
            'budget_status' => $request->input('budget_status') ?: null,
            'total_invoice_amount' => $request->input('total_invoice_amount') ?: null,
            'advance_amount' => $request->input('advance_amount') ?: null,
            'amount_of_returned' => $request->input('amount_of_returned') ?: null,
            'total_amount_payable' => $request->input('total_amount_payable') ?: null,
            'total_of_debit_amount' => $request->input('totalInput1') ?: null,
            'total_of_credit_amount' => $request->input('totalInput2') ?: null,
            'saved_as' => $status,
            'created_by' => $userprofile->emp_id,
            'updated_by' => $userprofile->emp_id,
        ];

        //For Fetch and upload file submittion

        $fetchFiles = $request->input('fetch_files') ?: [];
        $uploadedFiles = $uploadedFiles ?? [];
        $combinedFiles = array_merge($fetchFiles, $uploadedFiles);
        $formData['file'] = implode(',', $combinedFiles);


        if ($request->submit_type !== 'save_as_draft') {
            $formData['vi_no'] = $request->input('vi_no') ?: '';
        }

        try {
            DB::beginTransaction();

            if ($request->has('voucher') && is_array($request->voucher)) {

                $insertedId = DB::table('vendor_invoice')->insertGetId($formData);

                foreach ($request->voucher as $index => $row) {

                    $tableData = [
                        'vi_id' => $insertedId,
                        'budget_group_acc_code' => $row['budget_group_acc_code'],
                        'group_acc_code' => $row['group_acc_code'],
                        'grn_no' => $row['grn_no'],
                        'fa_no' => $row['fa_no'],
                        'invoice_no' => $row['invoice_no'],
                        'delivery_date' => $row['delivery_date'],
                        'payment_due_date' => $row['payment_due_date'],
                        'sub_gl_acc_code' => $row['sub_gl_acc_code'],
                        'project_code' => $row['project_code'],
                        'institute_code' => $row['institute_code'],
                        'department_code' => $row['department_code'],
                        'wht_rate' => $row['wht_rate'],
                        'wht_amount_dr' => $row['wht_amount_dr'],
                        'wht_amount_cr' => $row['wht_amount_cr'],
                        'debit_amount' => $row['debit_amount'],
                        'credit_amount' => $row['credit_amount'],
                        'description' => $row['description'],
                    ];

                    $insertedtableData = DB::table('vendor_invoice_detail')->insert($tableData);
                    if (!$insertedtableData) {
                        throw new \Exception('Failed to insert row ' . ($index + 1));
                    }
                }
            }

            DB::commit();
            return redirect()->back()->with('success', 'Vendor Invoice is ' . $message . '  Successfully!');
        } catch (\Exception $e) {
            report($e);
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    public function vi_listing()
    {
        return view('accounts.finance.store.vendor_invoice_listing');

    }
    public function vendorInvociePrint($id)
    {
        $transacton = DB::table('acc_transactions')
            ->leftJoin('acc_companies', 'acc_companies.company_code', '=', 'acc_transactions.company_code')
            ->where('acc_transactions.transaction_id', $id)
            ->select('acc_transactions.*', 'acc_companies.company_name')
            ->first();
        $adj = 0;
        if ($transacton->voucher_type == 'ADJ') {
            $adj = 1;

        }
        $beneficiary_name = '';
        $beneficiary_name = DB::table('acc_vendor_profile')->where('id', $transacton->beneficiary_id)->pluck('vendor_company_name')->first();
        $transacton->cms_ids = DB::table('transactions')->where('ums_transaction_id', $transacton->transaction_id)->get()->toArray();
        // Format the Carbon instance to extract the date part
        // dd( $transacton->cms_ids );
        $transacton->trans_cms_date = DB::table('transactions')->where('ums_transaction_id', $transacton->transaction_id)->pluck('transaction_date')->first();
        $transactionIds = [];

        // Loop through the data array to extract transaction IDs
        foreach ($transacton->cms_ids as $item) {
            if (isset($item->transaction_id)) {
                $transactionIds[] = $item->transaction_id;
            }
        }
        $transacton->cms_ids = $transactionIds;
        // $beneficiary_name .= '(' . $transacton->beneficiary_id . ')';
        $transacton->beneficiary_name = $beneficiary_name;
        $transacton_detail = DB::table('acc_transactions_detail')
            ->join('acc_transactions', 'acc_transactions.transaction_id', 'acc_transactions_detail.transaction_id')
            ->leftJoin('acc_sub_gl_accounts', 'acc_sub_gl_accounts.sub_gl_acc_code', '=', 'acc_transactions_detail.sub_gl_acc_code')
            ->leftJoin('acc_vendor_profile', 'acc_vendor_profile.id', '=', 'acc_transactions_detail.sub_gl_acc_code')
            ->where('acc_transactions.transaction_id', $id)
            ->orderBy('acc_transactions_detail.id', 'asc')
            ->get();
        // dd($transacton_detail);
        foreach ($transacton_detail as $td) {
            $depart = '';
            if (isset($td->department_code)) {
                $depart = DB::table('acc_department')->where('department_code', $td->department_code)->select('department_name', 'faculty_name')->first();
                $td->department_name = $depart->department_name;
                $td->faculty_name = $depart->faculty_name;
            }
        }
        $transacton->emp_id = $transacton->created_by;
        $dateString1 = $transacton->entry_date;
        $date1 = Carbon::createFromFormat('Y-m-d H:i:s', $dateString1);
        $transacton->created_date = isset($transacton->entry_date) ? $date1->format('j-M-Y') : null;
        // dd( $transacton->created_at);
        $transacton->emp_name = DB::table('employees')->where('emp_id', $transacton->created_by)->pluck('emp_name')->first();
        // dd( $transacton->created_by );
        if ($adj == 1) {
            // dd(1);
            $uniqueSigningSteps = DB::table('signing')
                ->select('step', DB::raw('MAX(id) as id'), DB::raw('MAX(form_type) as form_type'), DB::raw('MAX(sign_name) as sign_name')) // Adjust columns as necessary
                ->where('form_type', '=', 'adj')
                ->groupBy('step')
                ->orderBy('step', 'asc')
                ->get();
            // dd( $uniqueSigningSteps);
            foreach ($uniqueSigningSteps as $step) {
                $status = DB::table('signing_form')
                    ->where('form_type', 'adj')
                    ->where('form_no', $transacton->transaction_id)
                    ->where('step', $step->step)
                    ->first();
                // dd($status->status );

                if ($status->status != 'approved') {
                    $step->image = null;
                    $step->emp_name = null;
                    $step->status = $status->status;
                    $status->status;
                } else {
                    $status = DB::table('signing_form')
                        ->join('employees', 'employees.emp_id', '=', 'signing_form.sign_by')
                        ->where('form_type', 'adj')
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

                    $step->updated_at = isset($status->updated_at) ? $date->format('j-M-Y') : null;



                }
            }
        } else {
            // dd(1);
            $uniqueSigningSteps = DB::table('signing')
                ->select('step', DB::raw('MAX(id) as id'), DB::raw('MAX(form_type) as form_type'), DB::raw('MAX(sign_name) as sign_name')) // Adjust columns as necessary
                ->where('form_type', '=', 'vi')
                ->groupBy('step')
                ->orderBy('step', 'asc')
                ->get();
            foreach ($uniqueSigningSteps as $step) {
                $status = DB::table('signing_form')
                    ->where('form_type', 'vi')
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
                        ->where('form_type', 'vi')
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

                    $step->updated_at = isset($status->updated_at) ? $date->format('j-M-Y') : null;



                }
            }
        }


        // $ids =  explode('-',$transacton->transaction_id);
        // dd($id);


        // dd($transacton_detail);
        //   dd($adj);
        $data = [
            'vi' => $transacton_detail,
            'id' => $id,
            'adj' => $adj,
            'trans' => $transacton,
            'signing' => $uniqueSigningSteps,

        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.templates.vendor_invoice', $data)->setPaper('a4', 'potrait');

        return $pdf->stream('vendor_invoice.pdf');
    }

    public function approvalofVI(Request $request)
    {
        $emp_id = Auth::user()->emp_id;
        $results = DB::select("
        SELECT DISTINCT
            at.transaction_id,
            at.BENEFICIARY_ID,
            avp.vendor_company_name,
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
                              AND sf.form_type IN ('vi', 'adj')
                              AND sf2.form_type IN ('vi', 'adj')
                              FETCH FIRST 1 ROW ONLY), 'N/A')
                ELSE 'N/A'
            END AS previous_step_emp_name,
            CASE
                WHEN sf.step > 1 THEN
                    COALESCE((SELECT sf2.status
                              FROM signing_form sf2
                              WHERE sf2.form_no = sf.form_no
                              AND sf2.step = sf.step - 1
                              AND sf.form_type IN ('vi', 'adj')
                              AND sf2.form_type IN ('vi', 'adj')
                              FETCH FIRST 1 ROW ONLY), 'N/A')
                ELSE 'N/A'
            END AS previous_step_status
        FROM
            acc_transactions at
        LEFT JOIN
            acc_vendor_profile avp ON at.BENEFICIARY_ID = avp.id 
        JOIN
            signing_form sf ON transaction_id = sf.form_no AND sf.form_type IN ('vi', 'adj')
        JOIN
            signing s ON sf.form_type = s.form_type AND sf.step = s.step
        JOIN
            signing_assign sa ON s.id = sa.signing_id
        JOIN
            employees emp ON sa.emp_id = emp.emp_id
        WHERE
            sa.emp_id = ?
            AND sf.status = 'pending'
            AND at.voucher_type IN ('INV', 'ADJ')
            AND EXISTS (
                SELECT 1
                FROM signing_form sf2
                WHERE sf2.form_no = sf.form_no
                  AND sf2.step >= sf.step
                  AND sf2.status = 'pending'
            )
        ORDER BY
            sf.form_no, sf.step
    ", [$emp_id]);

        // Add total_debit_amount to each result
        foreach ($results as $key => $value) {
            $value->total_debit_amount = DB::table('acc_transactions_detail')
                ->where('transaction_id', $value->transaction_id)
                ->sum('debit_amount');
        }

        // Dump the modified results with total_debit_amount included
        // dd($results);


        //   dd($results);
        return view('accounts.finance.store.approval_vi', compact('results'));


    }
    public function changeMultipleStatus(Request $request)
    {
        $item = $request->item;
        $action = $request->action;

        $max_step = DB::table('signing')->where('form_type', 'vi')->max('step');
        // dd($max_step);

        if ($action == 'approved') {
            foreach ($item as $val) {
                // dd($val);
                $value = $val['value'];
                $trans = DB::table('acc_transactions')->where('transaction_id', $value)->pluck('voucher_type')->first();
                $type = $trans == 'ADJ' ? 'adj' : 'vi';
                //    dd($type);
                DB::table('signing_form')
                    ->where('form_type', $type)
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
                        ->where('form_type', $type)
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
                    ->where('form_type', $type)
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

    public function getDocsvi(Request $request)
    {
        // dd(1);
        $loi = [];
        $cs = [];
        $po = [];
        $vend_doc = [];
        $grn = [];
        $fa = [];
        $grn_file = [];
        $fa_file = [];
        $Additional_docs = [];

        $fbr_doc = DB::table('acc_transactions')->where('transaction_id', $request->vi)
            ->pluck('docs')->first();

        $vi = DB::table('acc_transactions_detail')->where('transaction_id', $request->vi)
            ->select('fa_no')
            ->groupBy('fa_no')
            ->get()->toArray();



        $transaction_docs = DB::table('acc_transactions')->where('transaction_id', $request->vi)->pluck('additional_docs')->first();
        if (isset($transaction_docs)) {
            foreach (json_decode($transaction_docs, true) as $key => $value) {
                # code...
                $Additional_docs[] = $value;
            }
        }
        //    dd($vi);
        foreach ($vi as $key => $value) {


            $FinA = DB::table('financial_advice')
                ->join('financial_advice_detail', 'financial_advice_detail.fa_id', '=', 'financial_advice.id')
                ->where('fa_no', $value->fa_no)
                ->get()
                ->toArray();
            //    dd($fa);
            foreach ($FinA as $item) {
                // dd($item);

                if (isset($item->fa_no)) {
                    $fa[] = $item->fa_no;
                    $fa_file = explode(',', DB::table('financial_advice')->where('fa_no', $item->fa_no)->pluck('file')->first());

                }
                if (isset($item->loi_no)) {
                    $loi[] = $item->loi_no;

                }
                if (isset($item->grn_no)) {
                    $grn[] = $item->grn_no;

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
        // dd($cs);
        $cs = array_values(array_unique($cs));
        // dd($fa);
        $vendors = [];
        $fa = array_values(array_unique($fa));

        $loi = array_values(array_unique($loi));
        $po = array_values(array_unique($po));
        $grn = array_values(array_unique($grn));
        $fa_file = array_values(array_unique($fa_file));
        $grn_file = array_values(array_unique($grn_file));
        //   dd($grn);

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

        // dd($bills);
        return response()->json([
            'status' => true,
            'fa' => $fa,
            'loi' => $loi,
            'cs' => $cs,
            'po' => $po,
            'vend_doc' => $vend_doc,
            'grn' => $grn,
            'fbr_doc' => $fbr_doc,
            'add' => $Additional_docs,
            'fa_file' => $fa_file,
            'grn_file' => $grn_file

        ]);
    }


    public function close_indent()
    {
        return view('accounts.finance.purchase_management_system.close_indent');
    }

    public function close_indent_submit(Request $request)
    {
        try {
            DB::beginTransaction();

            $lois = DB::table('letter_of_indent as loi')
                ->join('request_for_purchase_loi as loip', 'loip.loi_no', '=', 'loi.loi_no')
                ->join('request_for_purchase as pr', 'pr.id', '=', 'loip.ref_id')
                ->join('request_for_quotation_item as rfqi', 'rfqi.rfp_no', '=', 'pr.rfp_no')
                ->join('request_for_quotation as rfq', 'rfq.id', '=', 'rfqi.rfq_id')
                ->where('admin_approval', 'Approved')
                ->where('rfq.rfq_no', $request->rfq_no)
                ->select('loi.loi_no')
                ->distinct()
                ->get();


            foreach ($lois as $key => $value) {
                # code...

                DB::table('letter_of_indent')->where('loi_no', $value->loi_no)->update([
                    'indent_close_remarks' => $request->remarks
                ]);
            }

            DB::table('request_for_quotation')->where('rfq_no', $request->rfq_no)->update([
                'status' => 'Inactive'
            ]);

            $s = DB::table('accounts_log')->insert([
                'ID' => DB::table('accounts_log')->max('id') + 1,
                'action_by' => auth()->user()->emp_id,
                'type' => 'rfq',
                'no' => $request->rfq_no,
                'created_at' => date('y-m-d'),
                'updated_at' => date('y-m-d'),
                'action' => 'close',

            ]);

            DB::commit();

            return redirect()->back()->with('successfully close the indent');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->error('unexpected exception');

        }

    }
}

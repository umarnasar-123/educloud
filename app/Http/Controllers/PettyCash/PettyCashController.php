<?php

namespace App\Http\Controllers\PettyCash;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class PettyCashController extends Controller
{
    public function pettyCashVoucherForm(Request $request)
    {
        $gl_report_data_list = [];
        $r_comp_code = null;
        $r_gl_acc_code = null;
        $r_group_acc_id = null;
        $r_project_id = null;
        $r_faculty_id = null;
        $r_institute_id = null;
        $r_department_id = null;
        $from_date = null;
        $to_date = null;
        $program_list = null;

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

        return view('accounts.finance.pettycash.pettycash_voucher.pettyCashVoucherForm', compact(
            'gl_report_data_list',
            'r_comp_code',
            'r_group_acc_id',
            'r_project_id',
            'r_faculty_id',
            'r_institute_id',
            'r_department_id',
            'from_date',
            'program_list',
            'to_date'
        ));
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
        $dept_dropdown .= '<option value="">Select Department</option>';

        foreach ($dept as $row) {

            $dept_dropdown .= '<option value="' . $row->department_code . '">' . $row->department_name . ' - (' . $row->department_code . ')</option>';
        }

        return response()->json([

            'dept' => $dept_dropdown

        ]);
    }

    public function get_facultybyinstitute_dropdown(Request $request)
    {
        $input = $request->all();
        $dept_dropdown = '';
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
        $groupAccounts = DB::table('acc_group_accounts')->where('COMPANY', $input['company_code'])->get();
        $groupAccountsDropdown = '<option value="">Select Group Account</option>';

        foreach ($groupAccounts as $account) {

            $groupAccountsDropdown .= '<option value="' . $account->group_acc_code . '">' . $account->group_acc . ' - (' . $account->group_acc_code . ')</option>';
        }

        return response()->json([

            'groupAccounts' => $groupAccountsDropdown

        ]);
    }

    public function getDetailExpenseAccounts(Request $request)
    {
        $input = $request->all();
        $glAccounts = DB::table('acc_gl_accounts')
            ->where('COMPANY', $input['company_code'])
            ->where('GROUP_ACC_IS_BS', $input['group_account_code'])
            ->get();

        $options = '<option value="" disable >Select GL Account</option>';

        foreach ($glAccounts as $account) {

            $options .= '<option value="' . $account->gl_acc_code . '">' . $account->gl_acc . ' - (' . $account->gl_acc_code . ')</option>';
        }

        if (count($glAccounts) > 0) {

            $glAccountsHtml = $options;
        } else {

            $glAccountsHtml = '<option value="">No GL Accounts found</option>';
        }

        return response()->json([

            'glAccounts' => $glAccountsHtml
        ]);
    }

    public function getItemsByGroupAccCode(Request $request)
    {
        $input = $request->all();

        $items = DB::table('acc_items')
            ->join('acc_sub_gl_accounts', 'acc_items.SUB_GL_ACC_CODE', '=', 'acc_sub_gl_accounts.SUB_GL_ACC_CODE')
            ->join('acc_gl_accounts', 'acc_sub_gl_accounts.GL_ACC', '=', 'acc_gl_accounts.GL_ACC_CODE')
            ->join('acc_group_accounts', 'acc_gl_accounts.GROUP_ACC_IS_BS', '=', 'acc_group_accounts.group_acc_code')
            ->where('acc_group_accounts.group_acc_code', $input['group_acc_code'])
            ->select('acc_items.item_code', 'acc_items.item')
            ->get();

        $suggestions = $items->pluck('item')->toArray();

        return response()->json(['suggestions' => $suggestions]);
    }

    public function getMeasurementUnitCode(Request $request)
    {
        $input = $request->all();
        // $selectedItem = $request->input('selectedItem');
        $measurementUnitCode = DB::table('acc_items')
            ->where('item', $input['selectedItem'])
            ->value('measurement_of_unit_code');

        return response()->json(['measurement_unit_code' => $measurementUnitCode]);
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
        $randnumber = rand(0, 10) . time();
        $input = $request->all();
        $items = DB::table('acc_items')
            ->join('acc_sub_gl_accounts', 'acc_items.SUB_GL_ACC_CODE', '=', 'acc_sub_gl_accounts.SUB_GL_ACC_CODE')
            ->join('acc_gl_accounts', 'acc_sub_gl_accounts.GL_ACC', '=', 'acc_gl_accounts.GL_ACC_CODE')
            ->join('acc_group_accounts', 'acc_gl_accounts.GROUP_ACC_IS_BS', '=', 'acc_group_accounts.group_acc_code')
            ->where('acc_group_accounts.group_acc_code', $input['group_acc_code'])
            ->select('acc_items.item_code', 'acc_items.item')
            ->get();
        $suggestions = $items->pluck('item')->toArray();
        $appvl_stuts = DB::table('acc_approval_status')->orderBy('id', 'ASC')->get();
        $options = '<option value="" selected>---- Select ----</option>';

        foreach ($appvl_stuts as $key => $val) {

            $options .= '<option value="' . $val->approval_status_code . '">' . $val->approval_status . ' -(' . $val->approval_status_code . ')</option>';
        }

        $dept = DB::table('acc_department')->where('faculty_code', $input['f_code'])->get();

        $dept_dropdown = '';

        $dept_dropdown .= '<option value="">Select Department</option>';

        foreach ($dept as $row) {

            $dept_dropdown .= '<option value="' . $row->department_code . '">' . $row->department_name . ' - (' . $row->department_code . ')</option>';
        }

        $add .= '<tr>';

        $add .= '<td style="text-align:center;padding: 18px;">';

        $add .= '<input type="checkbox" class="deleteRowbyCheckbox">';

        $add .= '</td>';

        $add .= '<td align="center">';

        $add .= '<select class="form-select custom-select select2 dept_listing" id="dpt_lst' . $randnumber . '" style="text-align:center;display: table !important;" name="product[department_id]">';

        $add .= '<option value="">Select</option>';

        $add .= $dept_dropdown;

        $add .= '</select>';

        $add .= '</td>';

        $add .= '<td align="center">';

        $add .= '<input type="text" class="expened-text" name="product[item_code]" id="searchInput' . $randnumber . '" placeholder="Choose Item..." >';

        $add .= '</td>';

        $add .= '<td align="center" style="display: none;" id="fixed_assets_td">';

        $add .= '<input type="text" name="product[fixed_assets_tag_no]" name="item_code" class="expened-text">';

        $add .= '</td>';

        $add .= '<td align="center">';

        $add .= '<input type="text" name="product[measurement_of_unit_code]" readonly id="measurementUnitCode' . $randnumber . '" class="expened-text">';

        $add .= '</td>';

        $add .= '<td align="center">';

        $add .= '<div class="quantity">';

        $add .= '<button class="minus" type="button" aria-label="Decrease" onclick="decreaseValue(' . $randnumber . ')">&minus;</button>';

        $add .= '<input type="number" class="input-box input1" name="product[total_qty]" id="input1' . $randnumber . '" inputattr="' . $randnumber . '" min="1" max="1000">';

        $add .= '<button class="plus" type="button" aria-label="Increase" onclick="increaseValue(' . $randnumber . ')">&plus;</button>';

        $add .= '</div>';

        $add .= '</td>';

        $add .= '<td align="center">';

        $add .= '<div class="quantity">';

        $add .= '<input type="number" class="input-box input2" name="product[qty_available_in_store]" id="input2' . $randnumber . '" inputattr="' . $randnumber . '" min="1" max="1000">';

        $add .= '</div>';

        $add .= '</td>';

        $add .= '<td align="center">';

        $add .= '<div class="quantity">';

        $add .= '<input type="number" id="result' . $randnumber . '" name="product[required_qty]" class="input-box" min="1" max="1000" readonly>';

        $add .= '</div>';

        $add .= '</td>';

        $add .= '<td align="center">';

        $add .= '<input type="text" name="product[brand]" class="expened-text">';

        $add .= '</td>';

        $add .= '<td align="center">';

        $add .= '<input type="text" name="product[item_specification]" class="expened-text">';

        $add .= '</td>';

        $add .= '<td align="center">';

        $add .= '<input type="text" name="product[price_of_last_item_purchased]" class="expened-text input3" id="input3' . $randnumber . '" inputattr="' . $randnumber . '">';

        $add .= '</td>';

        $add .= '<td align="center">';

        $add .= '<input type="text" name="product[total_cost_by_last_item_purchased]" class="expened-text input4" inputattr="' . $randnumber . '" readonly id="input4' . $randnumber . '">';

        $add .= '</td>';

        $add .= '<td align="center">';

        $add .= '<input type="text" name="product[budget_available]" class="expened-text input5" inputattr="' . $randnumber . '" id="input5' . $randnumber . '">';

        $add .= '</td>';

        $add .= '<td align="center" id="budget_status_td" >';

        $add .= '<input type="text" name="product[budget_status_by_item]" class="expened-text" inputattr="' . $randnumber . '" readonly id="input6' . $randnumber . '">';

        $add .= '</td>';

        $add .= '<td align="center">';

        $add .= '<div class="checkbox-wrapper">';

        $add .= '<input type="checkbox" name="product[verification_by_store]" class="row-checkbox">';

        $add .= '</div>';

        $add .= '</td>';

        $add .= '<td align="center">';

        $add .= '<select name="product[admin_approval_status_code]" id="appvl_code" class="form-select custom-select aprovl_code" style="text-align: center">';

        $add .= '<option value="" selected >---- Select ----</option>';

        $add .= $options;

        $add .= '</select>';

        $add .= '</td>';

        $add .= '<td align="center">';

        $add .= '<input type="text" name="product[reject_reason]" class="expened-text" id="lastInputField">';

        $add .= '</td>';

        $add .= '</tr>';

        return response()->json([

            'append_row' => $add,

            'randnumber' => $randnumber,

            'suggestions' => $suggestions,

            'random_number' => rand() // Generating a random number
        ]);
    }

    public function submitIndent(Request $request)
    {
        // dd($request->all());
        $formData = [

            'loi_no' => $request->input('loi_no'),

            'date' => $request->input('date'),

            'budget_year' => $request->input('budget_year'),

            'budget_status_by_total_cost' => $request->input('budget_status_by_total_cost'),

            'budget_short_by_rs' => $request->input('budget_short_by_rs'),

            'company_code' => $request->input('company_code'),

            'project_id' => $request->input('project_id'),

            'institute_id' => $request->input('institute_id'),

            'faculty_id' => $request->input('faculty_id'),

            'group_acc_id' => $request->input('group_acc_id'),

            'gl_acc_id' => $request->input('gl_acc_id'),

            'description' => $request->input('description'),

            'remarks_of_store' => $request->input('remarks_of_store'),

            'remarks_of_tech_dept' => $request->input('remarks_of_tech_dept'),

            'remarks_of_admin' => $request->input('remarks_of_admin'),
        ];

        if ($request->has('table_data') && is_array($request->table_data)) {

            $tableData = [];

            foreach ($request->table_data as $index => $row) {

                if (is_array($row) && !empty($row)) {

                    echo "<pre>";

                    print_r($row);

                    echo "</pre>";

                    $requiredFields = ['department_id', 'item_code', 'measurement_of_unit_code', 'total_qty', 'qty_available_in_store', 'required_qty', 'brand', 'item_specification', 'price_of_last_item_purchased', 'total_cost_by_last_item_purchased', 'budget_available', 'verification_by_store', 'admin_approval_status_code', 'reject_reason'];

                    $missingFields = array_diff($requiredFields, array_keys($row));

                    if (empty($missingFields)) {

                        $tableData[] = [

                            'department_id' => $row[$index]['department_id'],

                            'item_code' => $row[$index]['item_code'],

                            'fixed_assets_tag_no' => $row[$index]['fixed_assets_tag_no'],

                            'measurement_of_unit_code' => $row[$index]['measurement_of_unit_code'],

                            'total_qty' => $row[$index]['total_qty'],

                            'qty_available_in_store' => $row[$index]['qty_available_in_store'],

                            'required_qty' => $row[$index]['required_qty'],

                            'brand' => $row[$index]['brand'],

                            'item_specification' => $row[$index]['item_specification'],

                            'price_of_last_item_purchased' => $row[$index]['price_of_last_item_purchased'],

                            'total_cost_by_last_item_purchased' => $row[$index]['total_cost_by_last_item_purchased'],

                            'budget_available' => $row[$index]['budget_available'],

                            'budget_status_by_item' => $row[$index]['budget_status_by_item'],

                            'verification_by_store' => $row[$index]['verification_by_store'],

                            'admin_approval_status_code' => $row[$index]['admin_approval_status_code'],

                            'reject_reason' => $row[$index]['reject_reason'],
                        ];
                    } else {

                        return response()->json(['error' => "Invalid format for row {$index}. Missing fields: " . implode(', ', $missingFields)], 400);
                    }
                } else {

                    return response()->json(['error' => 'Table data format is invalid'], 400);
                }
            }

            $combinedData = [

                'form_data' => $formData,

                'table_data' => $tableData,
            ];

            return response()->json(['data' => $combinedData, 'message' => 'Data submitted successfully']);
        } else {

            return response()->json(['error' => 'Table data not found or invalid format'], 400);
        }
    }

    public function pettyCashVoucherList()
    {
        $data_list = DB::table('acc_banks')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.banking_management.cash_bank.bankList', compact('data_list'));
    }
}

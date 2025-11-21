<?php

namespace App\Http\Controllers\Accounts\FinanceManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Accounts\Finance\HeadOfItems;
use App\Models\Accounts\Finance\HeadOfItemsType;
use App\Models\Accounts\Finance\GroupOfItems;
use App\Models\Accounts\Finance\Items;
use App\Models\Accounts\Finance\AssignCodeRangeToHeadOfItems;
use App\Models\Accounts\Finance\AssignCodeRangeToGroupOfItems;
use App\Models\Accounts\Finance\AssignCodeRangeToFixedAssetsItems;
use App\Models\Accounts\Finance\AssignCodeRangeToOperatingItems;
use Carbon\Carbon;
use Redirect;
use Illuminate\Support\Facades\Auth;

class AccountPayableController extends Controller
{
    // Head Of Items

    public function headofitemsList()
    {
        $data_list = DB::table('acc_head_of_items')
            ->where('status', 'Active')
            ->orderby('id', 'DESC')
            ->get();
        return view('accounts.finance.account_payable.headofitems.list', compact('data_list'));
    }

    public function headofitemsCreate()
    {
        $data_list = DB::table('acc_head_of_items')
            ->where('status', 'Active')
            ->orderby('id', 'DESC')
            ->get();
        return view('accounts.finance.account_payable.headofitems.create', compact('data_list'));
    }

    public function headofitemsStore(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_item_code' => 'required',
                'head_of_item' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_item_code.required' => 'This Field is Required',
                'head_of_item.required' => 'This Field is Required',
            ],
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = HeadOfItems::create([
            'assign_company' => strtoupper($data['assign_company']),
            'head_of_item_code' => strtoupper($data['head_of_item_code']),
            'head_of_item' => strtoupper($data['head_of_item']),
            'created_by' => $userprofile->emp_id,
        ]);

        return redirect('/acc/payable/headofitems/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forheadofitems(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_item_code = strtoupper($input['head_of_item_code']);
        $head_of_item = strtoupper($input['head_of_item']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");

        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = '';
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_head_of_items where assign_company='" . $company_code . "' and head_of_item_code='" . $head_of_item_code . "' and head_of_item='" . $head_of_item . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        $output = [
            'response' => [
                'company_title' => $company_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function check_headofitemsdata(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_item_code = strtoupper($input['head_of_item_code']);
        $head_of_item = strtoupper($input['head_of_item']);

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_head_of_items where assign_company='" . $company_code . "' and head_of_item='" . $head_of_item . "' or head_of_item_code='" . $head_of_item_code . "' ");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        $output = [
            'response' => [
                //   'company_title'     => $company_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function headofitemsEdit(Request $request)
    {
        $input = $request->all();
        $id = base64_decode($input['id']);

        $data = DB::table('acc_head_of_items')
            ->select('*')
            ->where('id', $id)
            ->first();

        return view('accounts.finance.account_payable.headofitems.edit')->with(['data' => $data]);
    }

    public function headofitemsUpdate(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                // 'head_of_item_code' => 'required',
                'head_of_item' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                // 'head_of_item_code.required'=>'This Field is Required',
                'head_of_item.required' => 'This Field is Required',
            ],
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = HeadOfItems::find($id);
        $edit_data->assign_company = strtoupper($input['assign_company']);
        // $edit_data->head_of_item_code=strtoupper($input['head_of_item_code']);
        $edit_data->head_of_item = strtoupper($input['head_of_item']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = 'Not Active';
        } else {
            $edit_data->status = 'Active';
        }
        $edit_data->save();

        return redirect('/acc/payable/headofitems/list')->with('status', 'Record Updated Successfully');
    }


    // Head Of Items Type

    public function headofitemstypeList()
    {
        $data_list = DB::table('acc_head_of_items_type')
            ->join('acc_head_of_items', 'acc_head_of_items_type.head_of_item_code', '=', 'acc_head_of_items.head_of_item_code')
            ->where('acc_head_of_items_type.status', 'Active')
            ->orderBy('acc_head_of_items_type.id', 'DESC')
            ->select('acc_head_of_items_type.*', 'acc_head_of_items.head_of_item')
            ->get();
        return view('accounts.finance.account_payable.headofitemstype.list', compact('data_list'));
    }

    public function headofitemstypeCreate()
    {
        $data_list = DB::table('acc_head_of_items_type')
            ->join('acc_head_of_items', 'acc_head_of_items_type.head_of_item_code', '=', 'acc_head_of_items.head_of_item_code')
            ->where('acc_head_of_items_type.status', 'Active')
            ->orderBy('acc_head_of_items_type.id', 'DESC')
            ->select('acc_head_of_items_type.*', 'acc_head_of_items.head_of_item')
            ->get();
        return view('accounts.finance.account_payable.headofitemstype.create', compact('data_list'));
    }

    public function headofitemstypeStore(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_item_code' => 'required',
                'head_of_item_type_code' => 'required',
                'head_of_item_type' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_item_code.required' => 'This Field is Required',
                'head_of_item_type_code.required' => 'This Field is Required',
                'head_of_item_type.required' => 'This Field is Required',
            ],
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = HeadOfItemsType::create([
            'assign_company' => strtoupper($data['assign_company']),
            'head_of_item_code' => strtoupper($data['head_of_item_code']),
            'head_of_item_type_code' => strtoupper($data['head_of_item_type_code']),
            'head_of_item_type' => strtoupper($data['head_of_item_type']),
            'created_by' => $userprofile->emp_id,
        ]);

        return redirect('/acc/payable/headofitemstype/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forheadofitemstype(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_item_code = strtoupper($input['head_of_item_code']);
        $head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        $head_of_item_type = strtoupper($input['head_of_item_type']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = '';
        }

        //GET Head Of Item

        $head_of_item_dropdown_data = DB::table('acc_head_of_items')
            ->select('*')
            ->where('assign_company', $company_code)
            ->where('status', 'Active')
            ->get();

        $head_of_item_dropdown = '';
        $head_of_item_dropdown .= '<option value="">Select</option>';
        foreach ($head_of_item_dropdown_data as $row) {
            $head_of_item_dropdown .= '<option value="' . $row->head_of_item_code . '">' . $row->head_of_item . ' - (' . $row->head_of_item_code . ')</option>';
        }

        //GET Head Of Item

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_head_of_items_type where assign_company='" . $company_code . "' and head_of_item_code='" . $head_of_item_code . "' and head_of_item_type='" . $head_of_item_type . "' or head_of_item_type_code='" . $head_of_item_type_code . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        $output = [
            'response' => [
                'company_title' => $company_title,
                'head_of_item_dropdown' => $head_of_item_dropdown,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getheadofitemtitlebyid_forheadofitemstype(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_item_code = strtoupper($input['head_of_item_code']);
        $head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        $head_of_item_type = strtoupper($input['head_of_item_type']);
        $get_headofitem_title = DB::select("select * from acc_head_of_items where head_of_item_code='" . $head_of_item_code . "'");
        if ($get_headofitem_title) {
            $headofitem_title = $get_headofitem_title[0]->head_of_item;
        } else {
            $headofitem_title = '';
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_head_of_items_type where assign_company='" . $company_code . "' and head_of_item_code='" . $head_of_item_code . "' and head_of_item_type='" . $head_of_item_type . "' or head_of_item_type_code='" . $head_of_item_type_code . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        $output = [
            'response' => [
                'head_of_item_title' => $headofitem_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function check_headofitemstypedata(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_item_code = strtoupper($input['head_of_item_code']);
        $head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        $head_of_item_type = strtoupper($input['head_of_item_type']);

        //  Check Duplicate
        if (isset($input['edit_request'])) {
            if ($input['edit_request'] == 1) {
                $check_duplicate_1 = DB::select("select * from acc_head_of_items_type where assign_company='" . $company_code . "' and head_of_item_code='" . $head_of_item_code . "' and head_of_item_type='" . $head_of_item_type . "' and head_of_item_type_code='" . $head_of_item_type_code . "'");
                $check_duplicate_2 = DB::select("select * from acc_head_of_items_type where head_of_item_type_code='" . $head_of_item_type_code . "'");
                if ($check_duplicate_1 || $check_duplicate_2) {
                    $check_duplicate = 1;
                } else {
                    $check_duplicate = [];
                }
            } elseif ($input['edit_request'] == 0) {
                $check_duplicate = DB::select("select * from acc_head_of_items_type where assign_company='" . $company_code . "' and head_of_item_type='" . $head_of_item_type . "' and head_of_item_type_code='" . $head_of_item_type_code . "'");
            } else {
            }
        } else {
            $check_duplicate = DB::select("select * from acc_head_of_items_type where assign_company='" . $company_code . "' and head_of_item_code='" . $head_of_item_code . "' and head_of_item_type='" . $head_of_item_type . "' or head_of_item_type_code='" . $head_of_item_type_code . "'");
        }
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        $output = [
            'response' => [
                //   'company_title'     => $company_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function headofitemstypeEdit(Request $request)
    {
        $input = $request->all();
        $id = base64_decode($input['id']);

        $data = DB::table('acc_head_of_items_type')
            ->select('*')
            ->where('id', $id)
            ->first();

        return view('accounts.finance.account_payable.headofitemstype.edit')->with(['data' => $data]);
    }

    public function headofitemstypeUpdate(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_item_code' => 'required',
                'head_of_item_type_code' => 'required',
                'head_of_item_type' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_item_code.required' => 'This Field is Required',
                'head_of_item_type_code.required' => 'This Field is Required',
                'head_of_item_type.required' => 'This Field is Required',
            ],
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = HeadOfItemsType::find($id);
        $edit_data->assign_company = strtoupper($input['assign_company']);
        $edit_data->head_of_item_code = strtoupper($input['head_of_item_code']);
        $edit_data->head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        $edit_data->head_of_item_type = strtoupper($input['head_of_item_type']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = 'Not Active';
        } else {
            $edit_data->status = 'Active';
        }
        $edit_data->save();

        return redirect('/acc/payable/headofitemstype/list')->with('status', 'Record Updated Successfully');
    }

    //Group Of Items

    //Group Of Items

    public function groupofitemsList()
    {
        $data_list = DB::table('acc_group_of_items')
            ->join('acc_head_of_items', 'acc_group_of_items.head_of_item_code', '=', 'acc_head_of_items.head_of_item_code')
            ->join('acc_head_of_items_type', 'acc_group_of_items.head_of_item_type_code', '=', 'acc_head_of_items_type.head_of_item_type_code')
            // ->where('acc_group_of_items.status', 'Active')
            ->orderBy('acc_group_of_items.id', 'DESC')
            ->select('acc_group_of_items.*', 'acc_head_of_items.head_of_item', 'acc_head_of_items_type.head_of_item_type')
            ->get();
        return view('accounts.finance.account_payable.groupofitems.list', compact('data_list'));
    }

    public function groupofitemsCreate()
    {
        $data_list = DB::table('acc_group_of_items')
            ->join('acc_head_of_items', 'acc_group_of_items.head_of_item_code', '=', 'acc_head_of_items.head_of_item_code')
            ->join('acc_head_of_items_type', 'acc_group_of_items.head_of_item_type_code', '=', 'acc_head_of_items_type.head_of_item_type_code')
            ->where('acc_group_of_items.status', 'Active')
            ->orderBy('acc_group_of_items.id', 'DESC')
            ->select('acc_group_of_items.*', 'acc_head_of_items.head_of_item', 'acc_head_of_items_type.head_of_item_type')
            ->get();

        return view('accounts.finance.account_payable.groupofitems.create', compact('data_list'));
    }

    public function groupofitemsStore(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_item_code' => 'required',
                'head_of_item_type_code' => 'required',
                //  'group_of_item_code' => 'required',
                'group_of_item' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_item_code.required' => 'This Field is Required',
                'head_of_item_type_code.required' => 'This Field is Required',
                // 'group_of_item_code.required'=>'This Field is Required',
                'group_of_item.required' => 'This Field is Required',
            ],
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();
        // //Auto Code Start
        // $check_and_validate = DB::table('acc_assign_no_range_group_of_items')
        //     ->where('assign_company', $data['assign_company'])
        //     ->where('head_of_item_type_code', $data['head_of_item_type_code'])
        //     ->where('status', 'Active')
        //     ->first();
        // $get_last_id = GroupOfItems::where('assign_company', $data['assign_company'])
        //     ->where('head_of_item_type_code', $data['head_of_item_type_code'])
        //     ->latest('id')
        //     ->first();
        // if (isset($get_last_id)) {
        //     $last_id = $get_last_id->group_of_item_code;
        //     $new_id = $get_last_id->group_of_item_code + 1;
        // } else {
        //     $last_id = 0;
        // }

        // if ($check_and_validate) {
        //     if (!$last_id) {
        //         $group_of_item_code = $check_and_validate->range_from;
        //     } elseif ($new_id >= $check_and_validate->range_from && $new_id <= $check_and_validate->range_to) {
        //         $group_of_item_code = $new_id;
        //     } elseif ($check_and_validate->range_from > $last_id) {
        //         $group_of_item_code = $check_and_validate->range_from;
        //     } elseif ($new_id > $check_and_validate->range_to) {
        //         return back()->with('errors_show2', 'Range Completed Create Group Of Item Coding Range For Auto Code Creation');
        //     } else {
        //         return back()->with('errors_show', 'First Create Group Of Item Coding Range For Auto Code Creation');
        //     }
        // } else {
        //     return back()->with('errors_show', 'First Create Group Of Item Coding Range For Auto Code Creation');
        // }

        $code = DB::select("SELECT MAX(TO_NUMBER(group_of_item_code)) AS max_value FROM acc_group_of_items");

        $group_of_item_code = isset($code[0]->max_value) ? $code[0]->max_value + 1 : 1;

        $save_data = GroupOfItems::create([
            'assign_company' => strtoupper($data['assign_company']),
            'head_of_item_code' => strtoupper($data['head_of_item_code']),
            'head_of_item_type_code' => strtoupper($data['head_of_item_type_code']),
            'group_of_item_code' => $group_of_item_code,
            'group_of_item' => strtoupper($data['group_of_item']),
            'created_by' => $userprofile->emp_id,
            'created_at' => Carbon::now(),
        ]);

        return redirect('/acc/payable/groupofitems/create')->with('status', 'Record Added Successfully');
    }

    public function groupofitemsEdit(Request $request)
    {
        $input = $request->all();
        $id = base64_decode($input['id']);

        $data = DB::table('acc_group_of_items')
            ->select('*')
            ->where('id', $id)
            ->first();

        return view('accounts.finance.account_payable.groupofitems.edit')->with(['data' => $data]);
    }

    public function groupofitemsUpdate(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_item_code' => 'required',
                'head_of_item_type_code' => 'required',
                //  'group_of_item_code' => 'required',
                'group_of_item' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_item_code.required' => 'This Field is Required',
                'head_of_item_type_code.required' => 'This Field is Required',
                // 'group_of_item_code.required'=>'This Field is Required',
                'group_of_item.required' => 'This Field is Required',
            ],
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = GroupOfItems::find($id);
        $edit_data->assign_company = strtoupper($input['assign_company']);
        $edit_data->head_of_item_code = strtoupper($input['head_of_item_code']);
        $edit_data->head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        $edit_data->group_of_item_code = strtoupper($input['group_of_item_code']);
        $edit_data->group_of_item = strtoupper($input['group_of_item']);
        $edit_data->updated_by = $userprofile->emp_id;
        $edit_data->updated_at = Carbon::now();
        if (!isset($input['status'])) {
            $edit_data->status = 'Inactive';
        } else {
            $edit_data->status = 'Active';
        }
        $edit_data->save();

        return redirect('/acc/payable/groupofitems/list')->with('status', 'Record Updated Successfully');
    }


    public function getcompanytitlebyid_forgroupofitems(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_item_code = strtoupper($input['head_of_item_code']);
        $head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        //  $group_of_item_code=strtoupper($input['group_of_item_code']);
        $group_of_item = strtoupper($input['group_of_item']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = '';
        }

        //GET Head Of Item

        $head_of_item_dropdown_data = DB::table('acc_head_of_items')
            ->select('*')
            ->where('assign_company', $company_code)
            ->where('status', 'Active')
            ->get();

        $head_of_item_dropdown = '';
        $head_of_item_dropdown .= '<option value="">Select</option>';
        foreach ($head_of_item_dropdown_data as $row) {
            $head_of_item_dropdown .= '<option value="' . $row->head_of_item_code . '">' . $row->head_of_item . ' - (' . $row->head_of_item_code . ')</option>';
        }

        //GET Head Of Item

        //GET Head Of Item Type

        $head_of_item_type_dropdown_data = DB::table('acc_head_of_items_type')
            ->select('*')
            ->where('assign_company', $company_code)
            ->where('status', 'Active')
            ->get();

        $head_of_item_type_dropdown = '';
        $head_of_item_type_dropdown .= '<option value="">Select</option>';
        foreach ($head_of_item_type_dropdown_data as $row) {
            $head_of_item_type_dropdown .= '<option value="' . $row->head_of_item_type_code . '">' . $row->head_of_item_type . ' - (' . $row->head_of_item_type_code . ')</option>';
        }

        //GET Head Of Item Type

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_group_of_items where assign_company='" . $company_code . "' and head_of_item_code='" . $head_of_item_code . "' and head_of_item_type_code='" . $head_of_item_type_code . "' and group_of_item='" . $group_of_item . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        $output = [
            'response' => [
                'company_title' => $company_title,
                'head_of_item_dropdown' => $head_of_item_dropdown,
                'head_of_item_type_dropdown' => $head_of_item_type_dropdown,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getheadofitemtitlebyid_forgroupofitems(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_item_code = strtoupper($input['head_of_item_code']);
        $head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        //  $group_of_item_code=strtoupper($input['group_of_item_code']);
        $group_of_item = strtoupper($input['group_of_item']);
        $get_headofitem_title = DB::select("select * from acc_head_of_items where head_of_item_code='" . $head_of_item_code . "'");
        if ($get_headofitem_title) {
            $headofitem_title = $get_headofitem_title[0]->head_of_item;
        } else {
            $headofitem_title = '';
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_group_of_items where assign_company='" . $company_code . "' and head_of_item_code='" . $head_of_item_code . "' and head_of_item_type_code='" . $head_of_item_type_code . "' and group_of_item='" . $group_of_item . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        $output = [
            'response' => [
                'head_of_item_title' => $headofitem_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getheadofitemtypetitlebyid_forgroupofitems(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_item_code = strtoupper($input['head_of_item_code']);
        $head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        //  $group_of_item_code=strtoupper($input['group_of_item_code']);
        $group_of_item = strtoupper($input['group_of_item']);
        $get_headofitemtype_title = DB::select("select * from acc_head_of_items_type where head_of_item_type_code='" . $head_of_item_type_code . "'");
        if ($get_headofitemtype_title) {
            $headofitemtype_title = $get_headofitemtype_title[0]->head_of_item_type;
        } else {
            $headofitemtype_title = '';
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_group_of_items where assign_company='" . $company_code . "' and head_of_item_code='" . $head_of_item_code . "' and head_of_item_type_code='" . $head_of_item_type_code . "' and group_of_item='" . $group_of_item . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        $output = [
            'response' => [
                'head_of_item_type_title' => $headofitemtype_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function check_groupofitemsdata(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_item_code = strtoupper($input['head_of_item_code']);
        $head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        //  $group_of_item_code=strtoupper($input['group_of_item_code']);
        $group_of_item = strtoupper($input['group_of_item']);

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_group_of_items where assign_company='" . $company_code . "' and head_of_item_code='" . $head_of_item_code . "' and head_of_item_type_code='" . $head_of_item_type_code . "' and group_of_item='" . $group_of_item . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        $output = [
            'response' => [
                //   'company_title'     => $company_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    //Items

    public function itemsList()
    {
        $data_list = DB::table('acc_items')
            ->leftJoin('acc_head_of_items', 'acc_items.head_of_item_code', '=', 'acc_head_of_items.head_of_item_code')
            ->leftJoin('acc_head_of_items_type', 'acc_items.head_of_item_type_code', '=', 'acc_head_of_items_type.head_of_item_type_code')
            ->leftJoin('acc_group_of_items', 'acc_items.group_of_item_code', '=', 'acc_group_of_items.group_of_item_code')
            ->leftJoin('acc_sub_gl_accounts', 'acc_items.sub_gl_acc_code', '=', 'acc_sub_gl_accounts.sub_gl_acc_code')
            ->orderBy('acc_items.id', 'DESC')
            ->select(
                'acc_items.*',
                DB::raw("COALESCE(LTRIM(RTRIM(acc_head_of_items.head_of_item)), 'N/A') as head_of_item"),
                DB::raw("COALESCE(LTRIM(RTRIM(acc_head_of_items_type.head_of_item_type)), 'N/A') as head_of_item_type"),
                DB::raw("COALESCE(LTRIM(RTRIM(acc_group_of_items.group_of_item)), 'N/A') as group_of_item"),
                DB::raw("COALESCE(LTRIM(RTRIM(acc_sub_gl_accounts.sub_gl_acc)), 'N/A') as sub_gl_acc")
            )
            ->distinct()
            ->get()
            ->toArray();

        return view('accounts.finance.account_payable.items.list', compact('data_list'));
    }

    public function itemsCreate()
    {
        $data_list = DB::table('acc_items')
            ->join('acc_head_of_items', 'acc_items.head_of_item_code', '=', 'acc_head_of_items.head_of_item_code')
            ->join('acc_head_of_items_type', 'acc_items.head_of_item_type_code', '=', 'acc_head_of_items_type.head_of_item_type_code')
            ->join('acc_group_of_items', 'acc_items.group_of_item_code', '=', 'acc_group_of_items.group_of_item_code')
            ->join('acc_sub_gl_accounts', 'acc_items.sub_gl_acc_code', '=', 'acc_sub_gl_accounts.sub_gl_acc_code')
            ->where('acc_items.status', 'Active')
            ->orderBy('acc_items.id', 'DESC')
            ->select('acc_items.*', 'acc_head_of_items.head_of_item', 'acc_head_of_items_type.head_of_item_type', 'acc_group_of_items.group_of_item', 'acc_sub_gl_accounts.sub_gl_acc')
            ->get();
        $item_id = DB::table('acc_items')
            ->select(DB::raw('MAX(TO_NUMBER(item_code)) as item_code'))
            ->value('item_code');
        $id = $item_id + 1;

        return view('accounts.finance.account_payable.items.create', compact('data_list', 'id'));
    }

    public function itemsStore(Request $request)
    {

        if ($request->input('item_id') && $request->has('product') && $request->input('requestToCreateItem') == 1) {

            $rules = [
                'product.*.assign_company' => 'required|filled',
                'product.*.sub_gl_acc_code' => 'required|filled',
                'product.*.head_of_item_code' => 'required|filled',
                'product.*.head_of_item_type_code' => 'required|filled',
                'product.*.group_of_item_code' => 'required|filled',
                'product.*.item_code' => 'required|filled',
                'product.*.item' => 'required|filled',
                'product.*.measurement_of_unit_code' => 'required|filled',
                // 'product.*.open_qty' => 'required|filled',
                // 'product.*.qty' => 'required|filled',
                // 'product.*.measurement_of_unit_code' => 'required|filled',
                // 'product.*.pack_size' => 'required|filled'
            ];

            $customMessages = [
                'product.*.assign_company.required' => 'Company is required!',
                'product.*.sub_gl_acc_code.required' => 'Sub GL account is required!',
                'product.*.head_of_item_code.required' => 'Head of item is required!',
                'product.*.head_of_item_type_code.required' => 'Head of item type is required!',
                'product.*.group_of_item_code.required' => 'Group of item is required!',
                'product.*.item_code.required' => 'Item code is required!',
                'product.*.item.required' => 'Item name is required!',
                'product.*.measurement_of_unit_code.required' => 'Measurement of unit is required!',
                // 'product.*.open_qty.required' => 'Open quantity is required!',
                // 'product.*.qty.required' => 'Total quantity is required!',
                // 'product.*.measurement_of_unit_code.required' => 'Measurement of unit is required!',
                // 'product.*.pack_size.required' => 'Pack size is required!'
            ];

            $validator = Validator::make($request->all(), $rules, $customMessages);

            if ($validator->fails()) {
                $errors = $validator->errors();
                $rowErrors = [];

                foreach ($errors->keys() as $key) {
                    $row = explode('.', $key);
                    $rowIndex = count($row) > 1 ? $row[1] + 1 : null;
                    $rowSuffix = $this->getOrdinalSuffix($rowIndex);
                    $rowErrors[$key] = str_replace(':row', $rowIndex . $rowSuffix, $errors->first($key));
                }

                return response()->json(['status' => false, 'message' => array_values($rowErrors)], 422);
            }

            $request_item_id = $request->input('item_id');

            try {
                DB::beginTransaction();

                foreach ($request->input('product') as $index => $product) {
                    $itemData = [
                        'request_item_id' => $request_item_id,
                        'assign_company' => strtoupper($product['assign_company']),
                        'sub_gl_acc_code' => strtoupper($product['sub_gl_acc_code']),
                        'head_of_item_code' => strtoupper($product['head_of_item_code']),
                        'head_of_item_type_code' => strtoupper($product['head_of_item_type_code']),
                        'group_of_item_code' => strtoupper($product['group_of_item_code']),
                        'item_code' => strtoupper($product['item_code']),
                        'item' => strtoupper($product['item']),
                        // 'open_qty' => $product['open_qty'],
                        // 'qty' => $product['qty'],
                        'measurement_of_unit_code' => strtoupper($product['measurement_of_unit_code']),
                        'pack_size' => strtoupper($product['pack_size']),
                        'created_by' => Auth::user()->emp_id,
                        'created_at' => Carbon::now(),
                    ];

                    $insertedtableData = DB::table('acc_items')->insertGetId($itemData);

                    $updatedtableData = DB::table('acc_item_requisition')->where('id', $request_item_id)->update([
                        'status' => 'Created',
                        'item_created_at' => Carbon::now(),
                        'item_created_by' => Auth::user()->emp_id
                    ]);

                    if (!$insertedtableData || !$updatedtableData) {
                        throw new \Exception('Failed to insert row ' . ($index + 1));
                    }
                }

                DB::commit();

                // Retrieve the updated item
                $GetInsertedItem = DB::table('acc_items as item')->where('item.id', $insertedtableData)->select('item.*', )->first();
                // dd($GetInsertedItem);
                // if ($GetInsertedItem->rejected_at) {
                //     $GetInsertedItem->rejected_at = \Carbon\Carbon::parse($updatedItemRequisition->rejected_at)->format('d-m-Y H:i:s');
                // }

                return response()->json([
                    'status' => true,
                    'item' => $GetInsertedItem,
                    'message' => 'Items Have Been Successfully Created.'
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

        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'sub_gl_acc_code' => 'required',
                'head_of_item_code' => 'required',
                'head_of_item_type_code' => 'required',
                'group_of_item_code' => 'required',
                'item_code' => 'required',
                'item' => 'required',

            ],
            [
                'assign_company.required' => 'This Field is Required',
                'sub_gl_acc_code.required' => 'This Field is Required',
                'head_of_item_code.required' => 'This Field is Required',
                'head_of_item_type_code.required' => 'This Field is Required',
                'group_of_item_code.required' => 'This Field is Required',
                'item_code.required' => 'This Field is Required',
                'item.required' => 'This Field is Required',

            ],
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        //Auto Code END
        $save_data = Items::create([
            'assign_company' => strtoupper($data['assign_company']),
            'sub_gl_acc_code' => strtoupper($data['sub_gl_acc_code']),
            'head_of_item_code' => strtoupper($data['head_of_item_code']),
            'head_of_item_type_code' => strtoupper($data['head_of_item_type_code']),
            'group_of_item_code' => strtoupper($data['group_of_item_code']),
            'item_code' => strtoupper($data['item_code']),
            'item' => strtoupper($data['item']),
            'open_qty' => strtoupper($data['open_qty']),
            'qty' => strtoupper($data['qty']),
            'measurement_of_unit_code' => $data['measurement_of_unit_code'],
            'created_by' => $userprofile->emp_id,
        ]);

        return redirect('/acc/payable/items/create')->with('status', 'Record Added Successfully');
    }


    public function itemEdit(Request $request)
    {
        $input = $request->all();
        $id = $input['id'];
        $data = DB::table('acc_items')->select('*')->where('item_code', $id)->first();

        return view("accounts.finance.account_payable.items.edit")->with(['data' => $data]);
    }


    public function itemUpdate(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'sub_gl_acc_code' => 'required',
                'head_of_item_code' => 'required',
                'head_of_item_type_code' => 'required',
                'group_of_item_code' => 'required',
                'item_code' => 'required',
                'item' => 'required',

            ],
            [
                'assign_company.required' => 'This Field is Required',
                'sub_gl_acc_code.required' => 'This Field is Required',
                'head_of_item_code.required' => 'This Field is Required',
                'head_of_item_type_code.required' => 'This Field is Required',
                'group_of_item_code.required' => 'This Field is Required',
                'item_code.required' => 'This Field is Required',
                'item.required' => 'This Field is Required',

            ],
        );
        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = $input['id'];
        $userprofile = $request->session()->get('userinfo');

        $edit_data = Items::where('item_code', $id)->first();
        // dd($input['id']);
        $edit_data->assign_company = strtoupper($input['assign_company']);
        $edit_data->sub_gl_acc_code = strtoupper($input['sub_gl_acc_code']);
        $edit_data->head_of_item_code = strtoupper($input['head_of_item_code']);
        $edit_data->head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        $edit_data->group_of_item_code = strtoupper($input['group_of_item_code']);
        //    $edit_data->item_code=strtoupper($input['item_code']);
        $edit_data->item = strtoupper($input['item']);
        $edit_data->open_qty = strtoupper($input['open_qty']);
        $edit_data->qty = strtoupper($input['qty']);
        $edit_data->updated_by = $userprofile->emp_id;
        $edit_data->measurement_of_unit_code = $input['measurement_of_unit_code'];
        // $edit_data->inventory_flag = $input['inventory_flag'];
        if (!isset($input['inventory_flag'])) {
            $edit_data->inventory_flag = "N";
        } else {
            $edit_data->inventory_flag = "Y";
        }
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/payable/items/list')->with('success', 'Record Updated Successfully');
    }


    public function getcompanytitlebyid_foritems(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $sub_gl_acc_code = strtoupper($input['sub_gl_acc_code']);
        $head_of_item_code = strtoupper($input['head_of_item_code']);
        $head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        $group_of_item_code = strtoupper($input['group_of_item_code']);
        $item_code = strtoupper($input['item_code']);
        $item = strtoupper($input['item']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = '';
        }

        //GET Sub Gl Accounts

        $sub_gl_acc_dropdown_data = DB::table('acc_sub_gl_accounts')
            ->select('*')
            ->where('company', $company_code)
            ->where('status', 'Active')
            ->get();

        $sub_gl_acc_dropdown = '';
        $sub_gl_acc_dropdown .= '<option value="">Select</option>';
        foreach ($sub_gl_acc_dropdown_data as $row) {
            $sub_gl_acc_dropdown .= '<option value="' . $row->sub_gl_acc_code . '">' . $row->sub_gl_acc . ' - (' . $row->sub_gl_acc_code . ')</option>';
        }

        //GET Sub Gl Accounts

        //GET Head Of Item

        $head_of_item_dropdown_data = DB::table('acc_head_of_items')
            ->select('*')
            ->where('assign_company', $company_code)
            ->where('status', 'Active')
            ->get();

        $head_of_item_dropdown = '';
        $head_of_item_dropdown .= '<option value="">Select</option>';
        foreach ($head_of_item_dropdown_data as $row) {
            $head_of_item_dropdown .= '<option value="' . $row->head_of_item_code . '">' . $row->head_of_item . ' - (' . $row->head_of_item_code . ')</option>';
        }

        //GET Head Of Item

        //GET Head Of Item Type

        $head_of_item_type_dropdown_data = DB::table('acc_head_of_items_type')
            ->select('*')
            ->where('assign_company', $company_code)
            ->where('status', 'Active')
            ->get();

        $head_of_item_type_dropdown = '';
        $head_of_item_type_dropdown .= '<option value="">Select</option>';
        foreach ($head_of_item_type_dropdown_data as $row) {
            $head_of_item_type_dropdown .= '<option value="' . $row->head_of_item_type_code . '">' . $row->head_of_item_type . ' - (' . $row->head_of_item_type_code . ')</option>';
        }

        //GET Head Of Item Type

        //GET Group Of Items

        $group_of_items_dropdown_data = DB::table('acc_group_of_items')
            ->select('*')
            ->where('assign_company', $company_code)
            ->where('status', 'Active')
            ->get();

        $group_of_items_dropdown = '';
        $group_of_items_dropdown .= '<option value="">Select</option>';
        foreach ($group_of_items_dropdown_data as $row) {
            $group_of_items_dropdown .= '<option value="' . $row->group_of_item_code . '">' . $row->group_of_item . ' - (' . $row->group_of_item_code . ')</option>';
        }

        //GET Group Of Items

        //GET Group Of Items

        $uom_dropdown_data = DB::table('acc_measurement_of_unit')
            ->select('*')
            ->where('assign_company', $company_code)
            ->where('status', 'Active')
            ->get();

        $uom_dropdown = '';
        $uom_dropdown .= '<option value="">Select</option>';
        foreach ($uom_dropdown_data as $row) {
            $uom_dropdown .= '<option value="' . $row->measurement_of_unit_code . '">' . $row->measurement_of_unit . ' - (' . $row->measurement_of_unit_code . ')</option>';
        }

        //GET Group Of Items

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_items where assign_company='" . $company_code . "' and sub_gl_acc_code='" . $sub_gl_acc_code . "' and head_of_item_code='" . $head_of_item_code . "' and head_of_item_type_code='" . $head_of_item_type_code . "' and group_of_item_code='" . $group_of_item_code . "' and item_code='" . $item_code . "' and item='" . $item . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        $output = [
            'response' => [
                'company_title' => $company_title,
                'sub_gl_acc_dropdown' => $sub_gl_acc_dropdown,
                'head_of_item_dropdown' => $head_of_item_dropdown,
                'head_of_item_type_dropdown' => $head_of_item_type_dropdown,
                'group_of_items_dropdown' => $group_of_items_dropdown,
                'uom_dropdown' => $uom_dropdown,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getheadofitemtitlebyid_foritems(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $sub_gl_acc_code = strtoupper($input['sub_gl_acc_code']);
        $head_of_item_code = strtoupper($input['head_of_item_code']);
        $head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        $group_of_item_code = strtoupper($input['group_of_item_code']);
        $item_code = strtoupper($input['item_code']);
        $item = strtoupper($input['item']);

        $get_headofitem_title = DB::select("select * from acc_head_of_items where head_of_item_code='" . $head_of_item_code . "'");
        if ($get_headofitem_title) {
            $headofitem_title = $get_headofitem_title[0]->head_of_item;
        } else {
            $headofitem_title = '';
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_items where assign_company='" . $company_code . "' and sub_gl_acc_code='" . $sub_gl_acc_code . "' and head_of_item_code='" . $head_of_item_code . "' and head_of_item_type_code='" . $head_of_item_type_code . "' and group_of_item_code='" . $group_of_item_code . "' and item_code='" . $item_code . "' and item='" . $item . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        $output = [
            'response' => [
                'head_of_item_title' => $headofitem_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getsubglacctitlebyid_foritems(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $sub_gl_acc_code = strtoupper($input['sub_gl_acc_code']);
        $head_of_item_code = strtoupper($input['head_of_item_code']);
        $head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        $group_of_item_code = strtoupper($input['group_of_item_code']);
        $item_code = strtoupper($input['item_code']);
        $item = strtoupper($input['item']);

        $get_subglacc_title = DB::select("select * from acc_sub_gl_accounts where sub_gl_acc_code='" . $sub_gl_acc_code . "'");
        if ($get_subglacc_title) {
            $subglacc_title = $get_subglacc_title[0]->sub_gl_acc;
        } else {
            $subglacc_title = '';
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_items where assign_company='" . $company_code . "' and sub_gl_acc_code='" . $sub_gl_acc_code . "' and head_of_item_code='" . $head_of_item_code . "' and head_of_item_type_code='" . $head_of_item_type_code . "' and group_of_item_code='" . $group_of_item_code . "' and item_code='" . $item_code . "' and item='" . $item . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        $output = [
            'response' => [
                'sub_gl_acc_title' => $subglacc_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getheadofitemtypetitlebyid_foritems(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $sub_gl_acc_code = strtoupper($input['sub_gl_acc_code']);
        $head_of_item_code = strtoupper($input['head_of_item_code']);
        $head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        $group_of_item_code = strtoupper($input['group_of_item_code']);
        $item_code = strtoupper($input['item_code']);
        $item = strtoupper($input['item']);

        $get_headofitemtype_title = DB::select("select * from acc_head_of_items_type where head_of_item_type_code='" . $head_of_item_type_code . "'");
        if ($get_headofitemtype_title) {
            $headofitemtype_title = $get_headofitemtype_title[0]->head_of_item_type;
        } else {
            $headofitemtype_title = '';
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_items where assign_company='" . $company_code . "' and sub_gl_acc_code='" . $sub_gl_acc_code . "' and head_of_item_code='" . $head_of_item_code . "' and head_of_item_type_code='" . $head_of_item_type_code . "' and group_of_item_code='" . $group_of_item_code . "' and item_code='" . $item_code . "' and item='" . $item . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        $output = [
            'response' => [
                'head_of_item_type_title' => $headofitemtype_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getgroupofitemtitlebyid_foritems(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $sub_gl_acc_code = strtoupper($input['sub_gl_acc_code']);
        $head_of_item_code = strtoupper($input['head_of_item_code']);
        $head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        $group_of_item_code = strtoupper($input['group_of_item_code']);
        $item_code = strtoupper($input['item_code']);
        $item = strtoupper($input['item']);

        $get_groupofitem_title = DB::select("select * from acc_group_of_items where group_of_item_code='" . $group_of_item_code . "'");
        if ($get_groupofitem_title) {
            $group_of_item_title = $get_groupofitem_title[0]->group_of_item;
        } else {
            $group_of_item_title = '';
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_items where assign_company='" . $company_code . "' and sub_gl_acc_code='" . $sub_gl_acc_code . "' and head_of_item_code='" . $head_of_item_code . "' and head_of_item_type_code='" . $head_of_item_type_code . "' and group_of_item_code='" . $group_of_item_code . "' and item_code='" . $item_code . "' and item='" . $item . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        $output = [
            'response' => [
                'group_of_item_title' => $group_of_item_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getuomtitlebyid_foritems(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $sub_gl_acc_code = strtoupper($input['sub_gl_acc_code']);
        $head_of_item_code = strtoupper($input['head_of_item_code']);
        $head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        $group_of_item_code = strtoupper($input['group_of_item_code']);
        $uom_code = strtoupper($input['uom_code']);
        $item_code = strtoupper($input['item_code']);
        $item = strtoupper($input['item']);

        $get_uom_title = DB::select("select * from acc_measurement_of_unit where measurement_of_unit_code='" . $uom_code . "'");
        if ($get_uom_title) {
            $uom_title = $get_uom_title[0]->measurement_of_unit;
        } else {
            $uom_title = '';
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_items where assign_company='" . $company_code . "' and sub_gl_acc_code='" . $sub_gl_acc_code . "' and head_of_item_code='" . $head_of_item_code . "' and head_of_item_type_code='" . $head_of_item_type_code . "' and group_of_item_code='" . $group_of_item_code . "' and item_code='" . $item_code . "' and item='" . $item . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        $output = [
            'response' => [
                'uom_title' => $uom_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function check_itemsdata(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $sub_gl_acc_code = strtoupper($input['sub_gl_acc_code']);
        $head_of_item_code = strtoupper($input['head_of_item_code']);
        $head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        $group_of_item_code = strtoupper($input['group_of_item_code']);
        $item_code = strtoupper($input['item_code']);
        $item = strtoupper($input['item']);

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_items where assign_company='" . $company_code . "' and sub_gl_acc_code='" . $sub_gl_acc_code . "' and head_of_item_code='" . $head_of_item_code . "' and head_of_item_type_code='" . $head_of_item_type_code . "' and group_of_item_code='" . $group_of_item_code . "' and item_code='" . $item_code . "' and item='" . $item . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        $output = [
            'response' => [
                //   'company_title'     => $company_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }


    //ITEM REQUISITION

    public function itemRequisition()
    {
        $data_item = DB::table('acc_item_requisition')
            ->where('requested_by', Auth::user()->emp_id)
            ->orderby('acc_item_requisition.id', 'DESC')
            ->get();

        return view('accounts.finance.account_payable.request_to_create_item.create', compact('data_item'));
    }

    public function itemRequisitionListing()
    {
        $data_item = DB::table('acc_item_requisition')
            ->select(
                'acc_item_requisition.*',
                // 'acc_item_requisition.id as req_id',
                'requested_by_employee.emp_name as requested_emp',
                'rejected_by_employee.emp_name as rejected_emp',
                'created_by_employee.emp_name as created_emp'
            )
            ->leftJoin('employees as requested_by_employee', 'acc_item_requisition.requested_by', '=', 'requested_by_employee.emp_id')
            ->leftJoin('employees as rejected_by_employee', 'acc_item_requisition.rejected_by', '=', 'rejected_by_employee.emp_id')
            ->leftJoin('employees as created_by_employee', 'acc_item_requisition.item_created_by', '=', 'created_by_employee.emp_id')
            ->orderBy('acc_item_requisition.id', 'DESC')
            ->where('acc_item_requisition.status', 'Pending')
            ->where('acc_item_requisition.store_status', 'Approved')
            //    ->whereNotNull('acc_item_requisition.head_of_item_code')
            //    ->whereNotNull('acc_item_requisition.head_of_item_type_code')
            //    ->whereNotNull('acc_item_requisition.group_of_item_code')
            ->get();

        $data_list = DB::table('acc_items')
            ->join('acc_item_requisition as req', 'req.id', '=', 'acc_items.request_item_id')
            ->join('acc_head_of_items', 'acc_items.head_of_item_code', '=', 'acc_head_of_items.head_of_item_code')
            ->join('acc_head_of_items_type', 'acc_items.head_of_item_type_code', '=', 'acc_head_of_items_type.head_of_item_type_code')
            ->join('acc_group_of_items', 'acc_items.group_of_item_code', '=', 'acc_group_of_items.group_of_item_code')
            ->join('acc_sub_gl_accounts', 'acc_items.sub_gl_acc_code', '=', 'acc_sub_gl_accounts.sub_gl_acc_code')
            ->join('acc_measurement_of_unit', 'acc_items.measurement_of_unit_code', '=', 'acc_measurement_of_unit.measurement_of_unit_code')
            ->join('employees', 'req.requested_by', '=', 'employees.emp_id')
            ->where('acc_items.status', 'Active')
            ->orderBy('acc_items.id', 'DESC')
            ->select('acc_items.*', 'req.*', 'acc_measurement_of_unit.measurement_of_unit', 'acc_head_of_items.head_of_item', 'acc_head_of_items_type.head_of_item_type', 'acc_group_of_items.group_of_item', 'acc_sub_gl_accounts.sub_gl_acc', 'employees.emp_name as requested_emp_name')
            ->get();

        $request_item_ids = array_map(function ($item) {
            return $item->request_item_id;
        }, $data_list->toArray());

        $filtered_created_item = array_filter($data_item->toArray(), function ($item) use ($request_item_ids) {
            return !(in_array($item->id, $request_item_ids) && $item->status === 'Created');
        });


        $company_list = DB::table('acc_companies')->get();
        $sub_gl = DB::table('acc_sub_gl_accounts as sub_gl')->select('sub_gl.company', 'sub_gl.sub_gl_acc_code', 'sub_gl.sub_gl_acc')->where('status', 'Active')->get();
        $head_of_item = DB::table('acc_head_of_items as hoi')->select('hoi.assign_company', 'hoi.head_of_item_code', 'hoi.head_of_item')->where('status', 'Active')->get();
        $head_of_item_type = DB::table('acc_head_of_items_type as hoit')->select('hoit.assign_company', 'hoit.head_of_item_type_code', 'hoit.head_of_item_type')->where('status', 'Active')->get();
        $group_of_item = DB::table('acc_group_of_items as goi')
            ->join('acc_head_of_items as hoi', 'goi.head_of_item_code', '=', 'hoi.head_of_item_code')
            ->join('acc_head_of_items_type as hoit', 'goi.head_of_item_type_code', '=', 'hoit.head_of_item_type_code')
            ->select(
                'goi.*',
                'hoi.head_of_item',
                'hoit.head_of_item_type'
            )
            ->where('goi.status', 'Active')
            ->get();

        $mou = DB::table('acc_measurement_of_unit as mou')->select('mou.assign_company', 'mou.measurement_of_unit_code', 'mou.measurement_of_unit')->where('status', 'Active')->get();
        $ps = DB::table('acc_pack_size as ps')->select('ps.assign_company', 'ps.pack_size')->where('status', 'Active')->get();
        $item_codes = DB::table('acc_items')->pluck('item_code');
        $numeric_item_codes = $item_codes->map(function ($item_code) {
            return (int) $item_code;
        });
        $max_item_code = $numeric_item_codes->max() + 1;

        // $filtered_items = array_filter($data_item->toArray(), function($item) {
        //     return $item->status == 'Rejected';
        // });

        // dd($filtered_items);
        return view('accounts.finance.account_payable.request_to_create_item.list', compact('data_list', 'filtered_created_item', 'data_list', 'company_list', 'sub_gl', 'head_of_item', 'head_of_item_type', 'group_of_item', 'mou', 'ps', 'max_item_code'));
    }

    public function itemRequisitionStoreListing()
    {
        $data_item = DB::table('acc_item_requisition as req')
            ->select(
                'req.*',
                'requested_by_employee.emp_name as requested_emp',
                'rejected_by_employee.emp_name as rejected_emp',
                'created_by_employee.emp_name as created_emp'
            )
            ->leftJoin('employees as requested_by_employee', 'req.requested_by', '=', 'requested_by_employee.emp_id')
            ->leftJoin('employees as rejected_by_employee', 'req.rejected_by', '=', 'rejected_by_employee.emp_id')
            ->leftJoin('employees as created_by_employee', 'req.item_created_by', '=', 'created_by_employee.emp_id')
            ->where('req.store_status', 'Pending')
            ->orWhere('req.status', 'Reverted')
            //    ->whereNull('req.head_of_item_code')
            //    ->whereNull('req.head_of_item_type_code')
            //    ->whereNull('req.group_of_item_code')
            ->orderBy('req.id', 'DESC')
            ->get();

        $data_list = DB::table('acc_items as items')
            ->select(
                'items.*',
                'req.id as req_id',
                'acc_head_of_items.head_of_item',
                'acc_head_of_items_type.head_of_item_type',
                'acc_group_of_items.group_of_item',
                'acc_sub_gl_accounts.sub_gl_acc',
                'employees.emp_name as requested_emp_name'
            )
            ->join('acc_item_requisition as req', 'req.id', '=', 'items.request_item_id')
            ->leftJoin('acc_head_of_items', 'items.head_of_item_code', '=', 'acc_head_of_items.head_of_item_code')
            ->leftJoin('acc_head_of_items_type', 'items.head_of_item_type_code', '=', 'acc_head_of_items_type.head_of_item_type_code')
            ->leftJoin('acc_group_of_items', 'items.group_of_item_code', '=', 'acc_group_of_items.group_of_item_code')
            ->leftJoin('acc_sub_gl_accounts', 'items.sub_gl_acc_code', '=', 'acc_sub_gl_accounts.sub_gl_acc_code')
            ->leftJoin('employees', 'req.requested_by', '=', 'employees.emp_id')
            ->where('items.status', 'Active')
            ->orderBy('items.id', 'DESC')
            ->get();

        $request_item_ids = $data_list->pluck('req_id')->toArray();

        $filtered_created_item = $data_item->filter(function ($item) use ($request_item_ids) {
            return !in_array($item->id, $request_item_ids) && $item->status !== 'Created' && $item->status !== 'Rejected';
        });
        $itemCount = DB::table('acc_item_requisition')->count();

        //    dd($filtered_created_item);  

        $company_list = DB::table('acc_companies')->get();
        $sub_gl = DB::table('acc_sub_gl_accounts as sub_gl')->select('sub_gl.company', 'sub_gl.sub_gl_acc_code', 'sub_gl.sub_gl_acc')->where('status', 'Active')->get();
        $head_of_item = DB::table('acc_head_of_items as hoi')->select('hoi.assign_company', 'hoi.head_of_item_code', 'hoi.head_of_item')->where('status', 'Active')->get();
        $head_of_item_type = DB::table('acc_head_of_items_type as hoit')->select('hoit.assign_company', 'hoit.head_of_item_type_code', 'hoit.head_of_item_type')->where('status', 'Active')->get();
        $group_of_item = DB::table('acc_group_of_items as goi')
            ->leftJoin('acc_head_of_items as hoi', 'goi.head_of_item_code', '=', 'hoi.head_of_item_code')
            ->leftJoin('acc_head_of_items_type as hoit', 'goi.head_of_item_type_code', '=', 'hoit.head_of_item_type_code')
            ->select('goi.*', 'hoi.head_of_item', 'hoit.head_of_item_type')
            ->where('goi.status', 'Active')
            ->get();
        //    dd($head_of_item_type);

        $mou = DB::table('acc_measurement_of_unit as mou')->select('mou.assign_company', 'mou.measurement_of_unit_code', 'mou.measurement_of_unit')->where('status', 'Active')->get();
        $ps = DB::table('acc_pack_size as ps')->select('ps.assign_company', 'ps.pack_size')->where('status', 'Active')->get();
        $item_codes = DB::table('acc_items')->pluck('item_code');
        $numeric_item_codes = $item_codes->map(function ($item_code) {
            return (int) $item_code;
        });
        //    $max_item_code = $numeric_item_codes->max() + 1;

        // $filtered_items = array_filter($data_item->toArray(), function($item) {
        //     return $item->status == 'Rejected';
        // });

        // dd($filtered_items);
        return view('accounts.finance.account_payable.request_to_create_item.store_list', compact('itemCount', 'data_list', 'filtered_created_item', 'data_list', 'company_list', 'sub_gl', 'head_of_item', 'head_of_item_type', 'group_of_item', 'mou', 'ps'));
    }


    public function UpdateGroupOfItem(Request $request)
    {
        $request->validate([
            'assign_company' => 'required',
            'head_of_item_code' => 'required',
            'head_of_item_type_code' => 'required',
            'group_of_item' => 'required',
            'id' => 'required',
        ]);

        try {
            DB::beginTransaction();

            $updatedRows = DB::table('acc_group_of_items')->where('id', $request->input('id'))->update([
                'assign_company' => $request->assign_company,
                'head_of_item_code' => $request->head_of_item_code,
                'head_of_item_type_code' => $request->head_of_item_type_code,
                'group_of_item' => strtoupper($request->group_of_item),
                //    'updated_at' => Carbon::now()
                'updated_by' => Auth::user()->emp_id
            ]);

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Successfully updated Group Of Item',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ]);
        }
    }



    public function checkForUpdates()
    {
        $updatedCount = DB::table('acc_item_requisition')
            ->whereNotNull('STORE_APPROVAL_AT')
            ->orWhereNotNull('STORE_APPROVAL_BY')
            ->orWhereNotNull('GROUP_OF_ITEM_CODE')
            ->count();

        return response()->json(['updatedCount' => $updatedCount]);
    }

    public function check_itemrequisitiondata(Request $request)
    {
        $item = strtolower(trim($request->input('item')));

        $duplicate_error = DB::table('acc_items')
            ->where(DB::raw('LOWER(item)'), '=', $item)
            ->exists() ? 1 : 0;

        return response()->json(['response' => ['duplicate_error' => $duplicate_error]]);
    }


    public function submitItemRequisition(Request $request)
    {
        $rules = [
            'item.*.item' => [
                'required',
                'filled',
                function ($attribute, $value, $fail) {
                    $exists = DB::table('acc_items')
                        ->where(DB::raw('LOWER(item)'), strtolower($value))
                        ->exists();
                    if ($exists) {
                        $row = explode('.', $attribute);
                        $rowIndex = count($row) > 1 ? $row[1] + 1 : null;
                        $rowSuffix = $this->getOrdinalSuffix($rowIndex);
                        $fail('This Item "' . $value . '" in ' . $rowIndex . $rowSuffix . ' Row is Already Created');
                    }
                },
            ],
        ];

        $customMessages = [
            'item.*.item.required' => 'Item is required in :row row.',
        ];

        $validator = Validator::make($request->all(), $rules, $customMessages);

        if ($validator->fails()) {
            $errors = $validator->errors();
            $rowErrors = [];

            foreach ($errors->keys() as $key) {
                $row = explode('.', $key);
                $rowIndex = count($row) > 1 ? $row[1] + 1 : null;
                $rowSuffix = $this->getOrdinalSuffix($rowIndex);
                $rowErrors[$key] = str_replace(':row', $rowIndex . $rowSuffix, $errors->first($key));
            }

            return response()->json(['status' => false, 'message' => array_values($rowErrors)], 422);
        }

        $userprofile = $request->session()->get('userinfo');

        try {
            DB::beginTransaction();

            if ($request->has('item') && is_array($request->item)) {
                foreach ($request->item as $item) {
                    DB::table('acc_item_requisition')->insert([
                        'item' => $item['item'],
                        'description' => $item['description'],
                        'requested_at' => Carbon::now(),
                        'requested_by' => $userprofile->emp_id
                    ]);
                }

                DB::commit();

                return response()->json([
                    'status' => true,
                    'message' => 'Item Creation Request Has Been Successfully Processed !'
                ]);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'No data found in the request.'
                ]);
            }
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Unexpected exception: ' . $e->getMessage()
            ]);
        }
    }

    public function submitStoreItemRequisition(Request $request)
    {
        $rules = [
            'product.*.head_of_item_code' => 'required|filled',
            'product.*.head_of_item_type_code' => 'required|filled',
            'product.*.group_of_item_code' => 'required|filled',
            'product.*.measurement_of_unit_code' => 'required|filled',
            'product.*.item' => 'required|filled',
        ];

        $customMessages = [
            'product.*.head_of_item_code.required' => 'Head of item is required!',
            'product.*.head_of_item_type_code.required' => 'Head of item type is required!',
            'product.*.group_of_item_code.required' => 'Group of item is required!',
            'product.*.measurement_of_unit_code.required' => 'Measurement Of Unit Code is required!',
            'product.*.item.required' => 'Item is required!',

        ];

        $validator = Validator::make($request->all(), $rules, $customMessages);

        if ($validator->fails()) {
            $errors = $validator->errors();
            $rowErrors = [];

            foreach ($errors->keys() as $key) {
                $row = explode('.', $key);
                $rowIndex = count($row) > 1 ? $row[1] + 1 : null;
                $rowSuffix = $this->getOrdinalSuffix($rowIndex);
                $rowErrors[$key] = str_replace(':row', $rowIndex . $rowSuffix, $errors->first($key));
            }

            return response()->json(['status' => false, 'message' => array_values($rowErrors)], 422);
        }

        $request_item_id = $request->input('item_id');
        try {
            DB::beginTransaction();

            if ($request->has('product') && is_array($request->product)) {
                foreach ($request->product as $item) {
                    DB::table('acc_item_requisition')->where('id', $request_item_id)->update([
                        'head_of_item_code' => $item['head_of_item_code'],
                        'head_of_item_type_code' => $item['head_of_item_type_code'],
                        'group_of_item_code' => $item['group_of_item_code'],
                        'measurement_of_unit_code' => $item['measurement_of_unit_code'],
                        'pack_size' => $item['pack_size'],
                        'item' => $item['item'],
                        'status' => 'Pending',
                        'store_status' => 'Approved',
                        'store_approval_at' => Carbon::now(),
                        'store_approval_by' => Auth::user()->emp_id
                    ]);
                }

                DB::commit();
                return response()->json([
                    'status' => true,
                    'message' => 'Item Creation Request Has Been Proceed For Creation!'
                ]);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'No data found in the request.'
                ]);
            }
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Unexpected exception: ' . $e->getMessage()
            ]);
        }
    }

    private function getOrdinalSuffix($number)
    {
        if (!$number)
            return '';
        $ends = ['th', 'st', 'nd', 'rd', 'th', 'th', 'th', 'th', 'th', 'th'];
        if ((($number % 100) >= 11) && (($number % 100) <= 13)) {
            return 'th';
        } else {
            return $ends[$number % 10];
        }
    }


    public function rejectItem(Request $request)
    {
        $rowTd = $request->input('rowTd');
        $remarks = $request->input('reason');

        $itemRequisition = DB::table('acc_item_requisition')->where('id', $rowTd)->first();

        if (!$itemRequisition) {
            return response()->json(['error' => 'Item not found'], 404);
        }

        try {
            DB::beginTransaction();
            if ($request->has('storeReject')) {
                DB::table('acc_item_requisition')
                    ->where('id', $rowTd)
                    ->update([
                        'status' => 'Rejected',
                        'store_status' => 'Rejected',
                        'remarks' => $remarks,
                        'rejected_by' => Auth::user()->emp_id,
                        'rejected_at' => Carbon::now(),
                    ]);
            } else {
                DB::table('acc_item_requisition')
                    ->where('id', $rowTd)
                    ->update([
                        'status' => 'Rejected',
                        'remarks' => $remarks,
                        'rejected_by' => Auth::user()->emp_id,
                        'rejected_at' => Carbon::now(),
                    ]);
            }

            DB::commit();

            $updatedItemRequisition = DB::table('acc_item_requisition')
                ->where('acc_item_requisition.id', $rowTd)
                ->leftJoin('employees as rejected_emp', 'acc_item_requisition.rejected_by', '=', 'rejected_emp.emp_id')
                ->select(
                    'acc_item_requisition.rejected_by',
                    'acc_item_requisition.rejected_at',
                    'acc_item_requisition.remarks',
                    'rejected_emp.emp_name as rejected_emp_name'
                )
                ->first();
            if ($updatedItemRequisition->rejected_at) {
                $updatedItemRequisition->rejected_at = \Carbon\Carbon::parse($updatedItemRequisition->rejected_at)->format('d-m-Y H:i:s');
            }
            return response()->json([
                'status' => true,
                'message' => 'Item Rejected Successfully!',
                'data' => $updatedItemRequisition
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Unexpected exception: ' . $e->getMessage()
            ]);
        }
    }

    public function revertItem(Request $request)
    {
        $rowTd = $request->input('rowTd');
        $reason = $request->input('reason');

        $itemRequisition = DB::table('acc_item_requisition')->where('id', $rowTd)->first();

        if (!$itemRequisition) {
            return response()->json(['error' => 'Item not found'], 404);
        }

        try {
            DB::beginTransaction();

            DB::table('acc_item_requisition')
                ->where('id', $rowTd)
                ->update([
                    'status' => 'Reverted',
                    'store_status' => 'Pending',
                    'revert_remarks' => $reason,
                    'reverted_by' => Auth::user()->emp_id,
                    'reverted_at' => Carbon::now(),
                ]);

            DB::commit();

            // Fetch updated data including employee details
            $updatedItemRequisition = DB::table('acc_item_requisition')
                ->where('acc_item_requisition.id', $rowTd)
                ->leftJoin('employees as reverted_emp', 'acc_item_requisition.reverted_by', '=', 'reverted_emp.emp_id')
                ->select(
                    'acc_item_requisition.reverted_by',
                    'acc_item_requisition.reverted_at',
                    'acc_item_requisition.revert_remarks',
                    'reverted_emp.emp_name as reverted_emp_name'
                )
                ->first();

            // Format the reverted_at timestamp
            if ($updatedItemRequisition->reverted_at) {
                $updatedItemRequisition->reverted_at = \Carbon\Carbon::parse($updatedItemRequisition->reverted_at)->format('d-m-Y H:i:s');
            }

            return response()->json([
                'status' => true,
                'message' => 'Item Reverted Successfully!',
                'data' => $updatedItemRequisition
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Unexpected exception: ' . $e->getMessage()
            ]);
        }
    }


    //Assign items to form 

    public function assignitemstoformsList()
    {
        $data_list = DB::table('acc_items as i')
            ->leftJoin('acc_sub_gl_accounts as sa', 'sa.sub_gl_acc_code', '=', 'i.sub_gl_acc_code')
            ->leftJoin('acc_gl_accounts as gla', 'gla.gl_acc_code', '=', 'sa.gl_acc')
            ->leftJoin('acc_group_accounts as ga', 'gla.group_acc_is_bs', '=', 'ga.group_acc_code')
            ->select(
                'i.id',
                'i.sub_gl_acc_code AS item_sub_gl_code',
                'i.pcv_flag',
                'i.manual_fa_flag',
                'i.budget_flag',
                'i.item_code',
                'i.item',
                'i.status',
                'sa.sub_gl_acc_code',
                'sa.sub_gl_acc',
                'gla.gl_acc_code',
                'gla.gl_acc',
                'ga.group_acc_code',
                'ga.group_acc'
            )
            ->where('i.status', 'Active')
            ->get()
            ->toArray();

        return view('accounts.finance.account_payable.items.assign', compact('data_list'));
    }

    public function changeFlag(Request $request)
    {
        $flag = $request->input('flag');
        $itemId = $request->input('itemId');
        $flagType = $request->input('flagType');

        switch ($flagType) {
            case 'pcv':
                $column = 'PCV_FLAG';
                break;
            case 'manual':
                $column = 'MANUAL_FA_FLAG';
                break;
            case 'budget':
                $column = 'BUDGET_FLAG';
                break;
            default:
                return response()->json(['success' => false, 'error' => 'Invalid flag type'], 400);
        }

        $update = DB::table('acc_items')
            ->where('id', $itemId)
            ->update([
                $column => $flag,
                'updated_at' => Carbon::now()
            ]);

        return response()->json(['success' => true, 'updated' => $update]);
    }





    //ASSIGN CODE RANGE TO HEAD OF ITEMS

    public function assigncoderangetoheadofitemList()
    {
        $data_list = DB::table('acc_assign_no_range_head_of_items')
            ->where('status', 'Active')
            ->orderby('id', 'DESC')
            ->get();
        return view('accounts.finance.account_payable.assign_code_range_head_of_items.list', compact('data_list'));
    }

    public function assigncoderangetoheadofitemCreate()
    {
        $data_list = DB::table('acc_assign_no_range_head_of_items')
            ->where('status', 'Active')
            ->orderby('id', 'DESC')
            ->get();
        return view('accounts.finance.account_payable.assign_code_range_head_of_items.create', compact('data_list'));
    }

    public function assigncoderangetoheadofitemStore(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_item_type_code' => 'required',
                'range_from' => 'required',
                // 'range_to' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_item_type_code.required' => 'This Field is Required',
                'range_from.required' => 'This Field is Required',
                // 'range_to.required' => 'This Field is Required',
            ],
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        //Check and Validate
        $check_and_validate = DB::table('acc_assign_no_range_head_of_items')
            ->where('assign_company', $data['assign_company'])
            ->where('head_of_item_type_code', $data['head_of_item_type_code'])
            ->where('status', 'Active')
            ->first();
        if ($check_and_validate) {
            $get_company_title = DB::select("select * from acc_companies where company_code='" . $check_and_validate->assign_company . "'");
            if ($get_company_title) {
                $company_title = $get_company_title[0]->company_name;
            } else {
                $company_title = '';
            }
            $get_headofitemtype_code = DB::select("select * from acc_head_of_items_type where head_of_item_type_code='" . $check_and_validate->head_of_item_type_code . "'");
            if ($get_headofitemtype_code) {
                $headofitemtype_title = $get_headofitemtype_code[0]->head_of_item_type;
            } else {
                $headofitemtype_title = '';
            }
            $data_errors['id'] = $check_and_validate->id;
            $data_errors['company_code'] = $check_and_validate->assign_company;
            $data_errors['company_title'] = $company_title;
            $data_errors['head_of_item_type_code'] = $check_and_validate->head_of_item_type_code;
            $data_errors['head_of_item_type_title'] = $headofitemtype_title;
            $data_errors['range_from'] = $check_and_validate->range_from;
            $data_errors['range_to'] = $check_and_validate->range_to;

            return redirect('/acc/payable/assigncoderangetoheadofitems/create')->with('data_errors', $data_errors);
        }

        //Check and Validate
        if (!isset($data['status'])) {
            $status = 'Not Active';
        } else {
            $status = 'Active';
        }
        $save_data = AssignCodeRangeToHeadOfItems::create([
            'assign_company' => strtoupper($data['assign_company']),
            'head_of_item_type_code' => strtoupper($data['head_of_item_type_code']),
            'range_from' => strtoupper($data['range_from']),
            'range_to' => strtoupper($data['range_to']),
            'status' => $status,
            'created_by' => $userprofile->emp_id,
        ]);

        return redirect('/acc/payable/assigncoderangetoheadofitems/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forassigncoderangetoheadofitems(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        $range_from = strtoupper($input['range_from']);
        $range_to = strtoupper($input['range_to']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = '';
        }

        //GET Head Item Type BY COMPANY
        $get_headitemtype_by_companycode = DB::table('acc_head_of_items_type')
            ->select('*')
            ->where(['assign_company' => $company_code, 'status' => 'Active'])
            ->get();
        $headitemtype_dropdown = '';
        $headitemtype_dropdown .= '<option value="">Select</option>';
        foreach ($get_headitemtype_by_companycode as $row) {
            $headitemtype_dropdown .= '<option value="' . $row->head_of_item_type_code . '">' . $row->head_of_item_type . ' - (' . $row->head_of_item_type_code . ')</option>';
        }

        //GET Head Acc Type BY COMPANY
        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_assign_no_range_head_of_items where assign_company='" . $company_code . "' and head_of_item_type_code='" . $head_of_item_type_code . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        $output = [
            'response' => [
                'company_title' => $company_title,
                'headitemtype_dropdown' => $headitemtype_dropdown,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getheadofitemtypedata_forassigncoderangetoheadofitems(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        $range_from = strtoupper($input['range_from']);
        $range_to = strtoupper($input['range_to']);
        $get_headofitemtype_code = DB::select("select * from acc_head_of_items_type where head_of_item_type_code='" . $head_of_item_type_code . "'");
        if ($get_headofitemtype_code) {
            $headofitemtype_code = $get_headofitemtype_code[0]->head_of_item_type;
        } else {
            $headofitemtype_code = '';
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_assign_no_range_head_of_items where assign_company='" . $company_code . "' and head_of_item_type_code='" . $head_of_item_type_code . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        $output = [
            'response' => [
                'headofitemtype_code' => $headofitemtype_code,
                'duplicate_error' => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function checkduplicatedata_forassigncoderangetoheadofitems(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        $range_from = strtoupper($input['range_from']);
        $range_to = strtoupper($input['range_to']);

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_assign_no_range_head_of_items where assign_company='" . $company_code . "' and head_of_item_type_code='" . $head_of_item_type_code . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        $output = [
            'response' => [
                'duplicate_error' => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    //   public function assigncoderangetoheadofitemEdit(Request $request)
    //   {

    //     $input= $request->all();
    //     $id=base64_decode($input['id']);

    //     $data = DB::table('acc_assign_no_range_head_of_items')->select('*')->where('id',$id)->first();

    //     return view("accounts.finance.account_payable.assign_code_range_head_of_items.edit")->with(['data'=>$data]);

    //     }

    // public function assigncoderangetoheadofitemUpdate(Request $request)
    // {
    //       // Validation
    //     $validator = Validator::make($request->all(), [
    //         'assign_company' => 'required',
    //         'head_of_item_type_code' => 'required',
    //         'range_from' => 'required',
    //         'range_to' => 'required'
    //     ],
    //     [
    //        'assign_company.required'=>'This Field is Required',
    //        'head_of_item_type_code.required'=>'This Field is Required',
    //        'range_from.required'=>'This Field is Required',
    //        'range_to.required'=>'This Field is Required'
    //     ]);

    //     // Return the message
    //     if($validator->fails()){
    //         return Redirect::back()->withErrors($validator);
    //     }

    //     $input= $request->all();
    //     $data=$request->all();
    //     //Check and Validate
    //     $check_and_validate=DB::table('acc_assign_no_range_head_of_items')->where('assign_company',$data['assign_company'])->where('head_of_item_type_code',$data['head_of_item_type_code'])->where('status','Active')->first();
    //     if ($check_and_validate) {
    //         $get_company_title=DB::select("select * from acc_companies where company_code='".$check_and_validate->assign_company."'");
    //     if ($get_company_title) {
    //          $company_title=$get_company_title[0]->company_name;
    //      } else {
    //         $company_title="";
    //      }
    //      $get_headofitemtype_code=DB::select("select * from acc_head_of_items_type where head_of_item_type_code='".$check_and_validate->head_of_item_type_code."'");
    //      if ($get_headofitemtype_code) {
    //           $headofitemtype_title=$get_headofitemtype_code[0]->head_of_item_type;
    //       } else {
    //          $headofitemtype_title="";
    //       }
    //      $data_errors['id']=$check_and_validate->id;
    //      $data_errors['company_code']=$check_and_validate->assign_company;
    //      $data_errors['company_title']=$company_title;
    //      $data_errors['head_of_item_type_code']=$check_and_validate->head_of_item_type_code;
    //      $data_errors['head_of_item_type_title']=$headofitemtype_title;
    //      $data_errors['range_from']=$check_and_validate->range_from;
    //      $data_errors['range_to']=$check_and_validate->range_to;

    //       return back()->with('data_errors', $data_errors);

    //      }
    //      //Check and Validate
    //     $id=base64_decode($input['id']);
    //     $userprofile = $request->session()->get('userinfo');

    //     $edit_data=AssignCodeRangeToHeadOfItems::find($id);
    //     $edit_data->assign_company=strtoupper($input['assign_company']);
    //     $edit_data->head_of_item_type_code=strtoupper($input['head_of_item_type_code']);
    //     $edit_data->range_from=strtoupper($input['range_from']);
    //     $edit_data->range_to=strtoupper($input['range_to']);
    //     $edit_data->updated_by=$userprofile->emp_id;
    //     if (!isset($input['status'])) {
    //         $edit_data->status="Not Active";
    //         }else {
    //         $edit_data->status="Active";
    //         }
    //     $edit_data->save();

    //     return redirect('/acc/assigncoderangetoheadofitems/list')->with('status', 'Record Updated Successfully');

    // }

    //ASSIGN CODE RANGE TO GROUP OF ITEMS

    public function assigncoderangetogroupofitemList()
    {
        $data_list = DB::table('acc_assign_no_range_group_of_items')
            ->where('status', 'Active')
            ->orderby('id', 'DESC')
            ->get();
        return view('accounts.finance.account_payable.assign_code_range_group_of_items.list', compact('data_list'));
    }

    public function assigncoderangetogroupofitemCreate()
    {
        $data_list = DB::table('acc_assign_no_range_group_of_items')
            ->where('status', 'Active')
            ->orderby('id', 'DESC')
            ->get();
        return view('accounts.finance.account_payable.assign_code_range_group_of_items.create', compact('data_list'));
    }

    public function assigncoderangetogroupofitemStore(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_item_type_code' => 'required',
                'range_from' => 'required',
                // 'range_to' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_item_type_code.required' => 'This Field is Required',
                'range_from.required' => 'This Field is Required',
                // 'range_to.required' => 'This Field is Required',
            ],
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();
        //Check and Validate
        $check_and_validate = DB::table('acc_assign_no_range_group_of_items')
            ->where('assign_company', $data['assign_company'])
            ->where('head_of_item_type_code', $data['head_of_item_type_code'])
            ->where('status', 'Active')
            ->first();
        if ($check_and_validate) {
            $get_company_title = DB::select("select * from acc_companies where company_code='" . $check_and_validate->assign_company . "'");
            if ($get_company_title) {
                $company_title = $get_company_title[0]->company_name;
            } else {
                $company_title = '';
            }
            $get_headofitemtype_code = DB::select("select * from acc_head_of_items_type where head_of_item_type_code='" . $check_and_validate->head_of_item_type_code . "'");
            if ($get_headofitemtype_code) {
                $headofitemtype_title = $get_headofitemtype_code[0]->head_of_item_type;
            } else {
                $headofitemtype_title = '';
            }
            $data_errors['id'] = $check_and_validate->id;
            $data_errors['company_code'] = $check_and_validate->assign_company;
            $data_errors['company_title'] = $company_title;
            $data_errors['head_of_item_type_code'] = $check_and_validate->head_of_item_type_code;
            $data_errors['head_of_item_type_title'] = $headofitemtype_title;
            $data_errors['range_from'] = $check_and_validate->range_from;
            $data_errors['range_to'] = $check_and_validate->range_to;

            return redirect('/acc/payable/assigncoderangetogroupofitems/create')->with('data_errors', $data_errors);
        }

        //Check and Validate
        if (!isset($data['status'])) {
            $status = 'Not Active';
        } else {
            $status = 'Active';
        }
        $save_data = AssignCodeRangeToGroupOfItems::create([
            'assign_company' => strtoupper($data['assign_company']),
            'head_of_item_type_code' => strtoupper($data['head_of_item_type_code']),
            'range_from' => strtoupper($data['range_from']),
            'range_to' => strtoupper($data['range_to']),
            'status' => $status,
            'created_by' => $userprofile->emp_id,
        ]);

        return redirect('/acc/payable/assigncoderangetogroupofitems/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forassigncoderangetogroupofitem(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        $range_from = strtoupper($input['range_from']);
        $range_to = strtoupper($input['range_to']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = '';
        }

        //GET Head Item Type BY COMPANY
        $get_headitemtype_by_companycode = DB::table('acc_head_of_items_type')
            ->select('*')
            ->where(['assign_company' => $company_code, 'status' => 'Active'])
            ->get();
        $headitemtype_dropdown = '';
        $headitemtype_dropdown .= '<option value="">Select</option>';
        foreach ($get_headitemtype_by_companycode as $row) {
            $headitemtype_dropdown .= '<option value="' . $row->head_of_item_type_code . '">' . $row->head_of_item_type . ' - (' . $row->head_of_item_type_code . ')</option>';
        }

        //GET Head Acc Type BY COMPANY
        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_assign_no_range_group_of_items where assign_company='" . $company_code . "' and head_of_item_type_code='" . $head_of_item_type_code . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        $output = [
            'response' => [
                'company_title' => $company_title,
                'headitemtype_dropdown' => $headitemtype_dropdown,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getheadofitemtypedata_forassigncoderangetogroupofitem(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        $range_from = strtoupper($input['range_from']);
        $range_to = strtoupper($input['range_to']);
        $get_headofitemtype_code = DB::select("select * from acc_head_of_items_type where head_of_item_type_code='" . $head_of_item_type_code . "'");
        if ($get_headofitemtype_code) {
            $headofitemtype_code = $get_headofitemtype_code[0]->head_of_item_type;
        } else {
            $headofitemtype_code = '';
        }
        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_assign_no_range_group_of_items where assign_company='" . $company_code . "' and head_of_item_type_code='" . $head_of_item_type_code . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        $output = [
            'response' => [
                'headofitemtype_code' => $headofitemtype_code,
                'duplicate_error' => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function checkduplicatedata_forassigncoderangetogroupofitems(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        $range_from = strtoupper($input['range_from']);
        $range_to = strtoupper($input['range_to']);

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_assign_no_range_group_of_items where assign_company='" . $company_code . "' and head_of_item_type_code='" . $head_of_item_type_code . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        $output = [
            'response' => [
                'duplicate_error' => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    //ASSIGN CODE RANGE TO FIXED ASSETS ITEMS

    //ASSIGN CODE RANGE TO FIXED ASSETS ITEMS


    public function assigncoderangetofixedassetsitemsList()
    {
        $data_list = DB::table('acc_assign_no_range_fixed_assets_items')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.account_payable.assign_code_range_to_fixed_assets_items.list', compact('data_list'));
    }

    public function assigncoderangetofixedassetsitemsCreate()
    {
        $data_list = DB::table('acc_assign_no_range_fixed_assets_items')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.account_payable.assign_code_range_to_fixed_assets_items.create', compact('data_list'));
    }

    public function assigncoderangetofixedassetsitemsStore(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_item_type_code' => 'required',
                'sub_gl_acc_code' => 'required',
                'range_from' => 'required',
                'range_to' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_item_type_code.required' => 'This Field is Required',
                'sub_gl_acc_code.required' => 'This Field is Required',
                'range_from.required' => 'This Field is Required',
                'range_to.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();
        //Check and Validate
        $check_and_validate = DB::table('acc_assign_no_range_fixed_assets_items')->where('assign_company', $data['assign_company'])->where('head_of_item_type_code', $data['head_of_item_type_code'])->where('sub_gl_acc_code', $data['sub_gl_acc_code'])->where('status', 'Active')->first();
        if ($check_and_validate) {
            $get_company_title = DB::select("select * from acc_companies where company_code='" . $check_and_validate->assign_company . "'");
            if ($get_company_title) {
                $company_title = $get_company_title[0]->company_name;
            } else {
                $company_title = "";
            }
            $get_headofitemtype_code = DB::select("select * from acc_head_of_items_type where head_of_item_type_code='" . $check_and_validate->head_of_item_type_code . "'");
            if ($get_headofitemtype_code) {
                $headofitemtype_title = $get_headofitemtype_code[0]->head_of_item_type;
            } else {
                $headofitemtype_title = "";
            }
            $get_sub_gl_acc_code = DB::select("select * from acc_sub_gl_accounts where sub_gl_acc_code='" . $check_and_validate->sub_gl_acc_code . "'");
            if ($get_sub_gl_acc_code) {
                $subglacccode_title = $get_sub_gl_acc_code[0]->sub_gl_acc;
            } else {
                $subglacccode_title = "";
            }
            $data_errors['id'] = $check_and_validate->id;
            $data_errors['company_code'] = $check_and_validate->assign_company;
            $data_errors['company_title'] = $company_title;
            $data_errors['head_of_item_type_code'] = $check_and_validate->head_of_item_type_code;
            $data_errors['head_of_item_type_title'] = $headofitemtype_title;
            $data_errors['sub_gl_acc_code'] = $check_and_validate->sub_gl_acc_code;
            $data_errors['sub_gl_acc_title'] = $subglacccode_title;
            $data_errors['range_from'] = $check_and_validate->range_from;
            $data_errors['range_to'] = $check_and_validate->range_to;

            return redirect('/acc/payable/assigncoderangetofixedassetsitems/create')->with('data_errors', $data_errors);
        }

        //Check and Validate
        if (!isset($data['status'])) {
            $status = "Not Active";
        } else {
            $status = "Active";
        }
        $save_data = AssignCodeRangeToFixedAssetsItems::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'head_of_item_type_code' => strtoupper($data['head_of_item_type_code']),
                'sub_gl_acc_code' => strtoupper($data['sub_gl_acc_code']),
                'range_from' => strtoupper($data['range_from']),
                'range_to' => strtoupper($data['range_to']),
                'status' => $status,
                'created_by' => $userprofile->emp_id
            ]
        );

        return redirect('/acc/payable/assigncoderangetofixedassetsitems/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forassigncoderangetofixedassetsitems(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        $sub_gl_acc_code = strtoupper($input['sub_gl_acc_code']);
        $range_from = strtoupper($input['range_from']);
        $range_to = strtoupper($input['range_to']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }

        //GET Head Item Type BY COMPANY
        $get_headitemtype_by_companycode = DB::table('acc_head_of_items_type')->select('*')->where('head_of_item_type_code', '!=', '001')->where(['assign_company' => $company_code, 'status' => 'Active'])->get();
        $headitemtype_dropdown = '';
        $headitemtype_dropdown .= '<option value="">Select</option>';
        foreach ($get_headitemtype_by_companycode as $row) {
            $headitemtype_dropdown .= '<option value="' . $row->head_of_item_type_code . '">' . $row->head_of_item_type . ' - (' . $row->head_of_item_type_code . ')</option>';
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_assign_no_range_fixed_assets_items where assign_company='" . $company_code . "' and head_of_item_type_code='" . $head_of_item_type_code . "' and sub_gl_acc_code='" . $sub_gl_acc_code . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        $output = [
            'response' =>
                [
                    'company_title' => $company_title,
                    'headitemtype_dropdown' => $headitemtype_dropdown,
                    //  'subglacc_dropdown'     => $subglacc_dropdown,
                    'duplicate_error' => $duplicate_error,
                ],
        ];


        return response()->json($output);
    }

    public function getheadofitemtypedata_forassigncoderangetofixedassetsitems(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        $sub_gl_acc_code = strtoupper($input['sub_gl_acc_code']);
        $range_from = strtoupper($input['range_from']);
        $range_to = strtoupper($input['range_to']);
        $get_headofitemtype_code = DB::select("select * from acc_head_of_items_type where head_of_item_type_code='" . $head_of_item_type_code . "'");
        if ($get_headofitemtype_code) {
            $headofitemtype_code = $get_headofitemtype_code[0]->head_of_item_type;
        } else {
            $headofitemtype_code = "";
        }
        //GET Sub Gl Acc BY Head Of Item Type
        // $get_subglacc_by_headofitemtypecode = DB::table('acc_coa_heads')->select('*')->where(['sub_acc_id'=>'301001'])->get();

        $get_subglacc_by_headofitemtypecode = DB::table('acc_coa_heads')
            ->select('sub_gl_acc_code', 'sub_gl_acc', DB::raw('COUNT(*) as count'))
            ->where('sub_acc_id', '301001')
            ->whereNotIn('sub_gl_acc_code', ['300032', '300033', '300034', '300035', '300036', '300037', '300038'])
            ->groupBy('sub_gl_acc_code', 'sub_gl_acc')
            ->orderby('sub_gl_acc_code', 'asc')
            ->get();

        $subglacc_dropdown = '';
        $subglacc_dropdown .= '<option value="">Select</option>';
        foreach ($get_subglacc_by_headofitemtypecode as $row) {
            $subglacc_dropdown .= '<option value="' . $row->sub_gl_acc_code . '">' . $row->sub_gl_acc . ' - (' . $row->sub_gl_acc_code . ')</option>';
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_assign_no_range_fixed_assets_items where assign_company='" . $company_code . "' and head_of_item_type_code='" . $head_of_item_type_code . "'and sub_gl_acc_code='" . $sub_gl_acc_code . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        $output = [
            'response' =>
                [
                    'headofitemtype_code' => $headofitemtype_code,
                    'subglacc_dropdown' => $subglacc_dropdown,
                    'duplicate_error' => $duplicate_error,
                ],
        ];
        return response()->json($output);
    }

    public function getsubglaccdata_forassigncoderangetofixedassetsitems(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        $sub_gl_acc_code = strtoupper($input['sub_gl_acc_code']);
        $range_from = strtoupper($input['range_from']);
        $range_to = strtoupper($input['range_to']);
        $get_subglacc_code = DB::select("select * from acc_sub_gl_accounts where sub_gl_acc_code ='" . $sub_gl_acc_code . "'");
        if ($get_subglacc_code) {
            $subglacc_code = $get_subglacc_code[0]->sub_gl_acc;
        } else {
            $subglacc_code = "";
        }
        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_assign_no_range_fixed_assets_items where assign_company='" . $company_code . "' and head_of_item_type_code='" . $head_of_item_type_code . "'and sub_gl_acc_code='" . $sub_gl_acc_code . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        $output = [
            'response' =>
                [
                    'subglacc_code' => $subglacc_code,
                    'duplicate_error' => $duplicate_error,
                ],
        ];
        return response()->json($output);
    }

    public function checkduplicatedata_forassigncoderangetofixedassetsitems(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        $sub_gl_acc_code = strtoupper($input['sub_gl_acc_code']);
        $range_from = strtoupper($input['range_from']);
        $range_to = strtoupper($input['range_to']);

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_assign_no_range_fixed_assets_items where assign_company='" . $company_code . "' and head_of_item_type_code='" . $head_of_item_type_code . "'and sub_gl_acc_code='" . $sub_gl_acc_code . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        $output = [
            'response' =>
                [
                    'duplicate_error' => $duplicate_error,
                ],
        ];
        return response()->json($output);
    }


    public function assigncoderangetofixedassetsitemsEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $data = DB::table('acc_assign_no_range_fixed_assets_items')->select('*')->where('id', $id)->first();

        return view("accounts.finance.account_payable.assign_code_range_to_fixed_assets_items.edit")->with(['data' => $data]);
    }

    public function assigncoderangetofixedassetsitemsUpdate(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_item_type_code' => 'required',
                'sub_gl_acc_code' => 'required',
                'range_from' => 'required',
                'range_to' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_item_type_code.required' => 'This Field is Required',
                'sub_gl_acc_code.required' => 'This Field is Required',
                'range_from.required' => 'This Field is Required',
                'range_to.required' => 'This Field is Required'
            ]
        );


        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $data = $request->all();
        //Check and Validate
        // $check_and_validate=DB::table('acc_assign_no_range_fixed_assets_items')->where('assign_company',$data['assign_company'])->where('head_of_item_type_code',$data['head_of_item_type_code'])->where('sub_gl_acc_code',$data['sub_gl_acc_code'])->where('status','Active')->first();
        // if ($check_and_validate) {
        //     $get_company_title=DB::select("select * from acc_companies where company_code='".$check_and_validate->assign_company."'");
        // if ($get_company_title) {
        //      $company_title=$get_company_title[0]->company_name;
        //  } else {
        //     $company_title="";
        //  }
        //  $get_headofitemtype_code=DB::select("select * from acc_head_of_items_type where head_of_item_type_code='".$check_and_validate->head_of_item_type_code."'");
        //  if ($get_headofitemtype_code) {
        //       $headofitemtype_title=$get_headofitemtype_code[0]->head_of_item_type;
        //   } else {
        //      $headofitemtype_title="";
        //   }
        //   $get_sub_gl_acc_code=DB::select("select * from acc_sub_gl_accounts where sub_gl_acc_code='".$check_and_validate->sub_gl_acc_code."'");
        //   if ($get_sub_gl_acc_code) {
        //        $subglacccode_title=$get_sub_gl_acc_code[0]->sub_gl_acc;
        //    } else {
        //       $subglacccode_title="";
        //    }
        //  $data_errors['id']=$check_and_validate->id;
        //  $data_errors['company_code']=$check_and_validate->assign_company;
        //  $data_errors['company_title']=$company_title;
        //  $data_errors['head_of_item_type_code']=$check_and_validate->head_of_item_type_code;
        //  $data_errors['head_of_item_type_title']=$headofitemtype_title;
        //  $data_errors['sub_gl_acc_code']=$check_and_validate->sub_gl_acc_code;
        //  $data_errors['sub_gl_acc_title']=$subglacccode_title;
        //  $data_errors['range_from']=$check_and_validate->range_from;
        //  $data_errors['range_to']=$check_and_validate->range_to;

        //   return back()->with('data_errors', $data_errors);

        //  }
        //Check and Validate
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = AssignCodeRangeToFixedAssetsItems::find($id);
        $edit_data->assign_company = strtoupper($input['assign_company']);
        $edit_data->head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        $edit_data->sub_gl_acc_code = strtoupper($input['sub_gl_acc_code']);
        $edit_data->range_from = strtoupper($input['range_from']);
        $edit_data->range_to = strtoupper($input['range_to']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/payable/assigncoderangetofixedassetsitems/list')->with('status', 'Record Updated Successfully');
    }
    //ASSIGN CODE RANGE TO OPERATING ITEMS

    public function assigncoderangetooperatingitemsList()
    {
        $data_list = DB::table('acc_assign_no_range_operating_items')
            ->where('status', 'Active')
            ->orderby('id', 'DESC')
            ->get();
        return view('accounts.finance.account_payable.assign_code_range_to_operating_items.list', compact('data_list'));
    }

    public function assigncoderangetooperatingitemsCreate()
    {
        $data_list = DB::table('acc_assign_no_range_operating_items')
            ->where('status', 'Active')
            ->orderby('id', 'DESC')
            ->get();
        return view('accounts.finance.account_payable.assign_code_range_to_operating_items.create', compact('data_list'));
    }

    public function assigncoderangetooperatingitemsStore(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_item_type_code' => 'required',
                'range_from' => 'required',
                'range_to' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_item_type_code.required' => 'This Field is Required',
                'range_from.required' => 'This Field is Required',
                'range_to.required' => 'This Field is Required',
            ],
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();
        //Check and Validate
        $check_and_validate = DB::table('acc_assign_no_range_operating_items')
            ->where('assign_company', $data['assign_company'])
            ->where('head_of_item_type_code', $data['head_of_item_type_code'])
            ->where('status', 'Active')
            ->first();
        if ($check_and_validate) {
            $get_company_title = DB::select("select * from acc_companies where company_code='" . $check_and_validate->assign_company . "'");
            if ($get_company_title) {
                $company_title = $get_company_title[0]->company_name;
            } else {
                $company_title = '';
            }
            $get_headofitemtype_code = DB::select("select * from acc_head_of_items_type where head_of_item_type_code='" . $check_and_validate->head_of_item_type_code . "'");
            if ($get_headofitemtype_code) {
                $headofitemtype_title = $get_headofitemtype_code[0]->head_of_item_type;
            } else {
                $headofitemtype_title = '';
            }
            $data_errors['id'] = $check_and_validate->id;
            $data_errors['company_code'] = $check_and_validate->assign_company;
            $data_errors['company_title'] = $company_title;
            $data_errors['head_of_item_type_code'] = $check_and_validate->head_of_item_type_code;
            $data_errors['head_of_item_type_title'] = $headofitemtype_title;
            $data_errors['range_from'] = $check_and_validate->range_from;
            $data_errors['range_to'] = $check_and_validate->range_to;

            return redirect('/acc/payable/assigncoderangetooperatingitems/create')->with('data_errors', $data_errors);
        }
        //Check and Validate
        if (!isset($data['status'])) {
            $status = 'Not Active';
        } else {
            $status = 'Active';
        }
        $save_data = AssignCodeRangeToOperatingItems::create([
            'assign_company' => strtoupper($data['assign_company']),
            'head_of_item_type_code' => strtoupper($data['head_of_item_type_code']),
            'range_from' => strtoupper($data['range_from']),
            'range_to' => strtoupper($data['range_to']),
            'status' => $status,
            'created_by' => $userprofile->emp_id,
        ]);

        return redirect('/acc/payable/assigncoderangetooperatingitems/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forassigncoderangetooperatingitems(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        $range_from = strtoupper($input['range_from']);
        $range_to = strtoupper($input['range_to']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = '';
        }
        //GET Head Item Type BY COMPANY
        $get_headitemtype_by_companycode = DB::table('acc_head_of_items_type')
            ->select('*')
            ->where(['assign_company' => $company_code, 'status' => 'Active'])
            ->where('head_of_item_type_code', '001')
            ->get();
        $headitemtype_dropdown = '';
        $headitemtype_dropdown .= '<option value="">Select</option>';
        foreach ($get_headitemtype_by_companycode as $row) {
            $headitemtype_dropdown .= '<option value="' . $row->head_of_item_type_code . '">' . $row->head_of_item_type . ' - (' . $row->head_of_item_type_code . ')</option>';
        }
        //GET Head Acc Type BY COMPANY
        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_assign_no_range_operating_items where assign_company='" . $company_code . "' and head_of_item_type_code='" . $head_of_item_type_code . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        $output = [
            'response' => [
                'company_title' => $company_title,
                'headitemtype_dropdown' => $headitemtype_dropdown,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getheadofitemtypedata_forassigncoderangetooperatingitems(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        $range_from = strtoupper($input['range_from']);
        $range_to = strtoupper($input['range_to']);
        $get_headofitemtype_code = DB::select("select * from acc_head_of_items_type where head_of_item_type_code='" . $head_of_item_type_code . "'");
        if ($get_headofitemtype_code) {
            $headofitemtype_code = $get_headofitemtype_code[0]->head_of_item_type;
        } else {
            $headofitemtype_code = '';
        }
        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_assign_no_range_operating_items where assign_company='" . $company_code . "' and head_of_item_type_code='" . $head_of_item_type_code . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        $output = [
            'response' => [
                'headofitemtype_code' => $headofitemtype_code,
                'duplicate_error' => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function checkduplicatedata_forassigncoderangetooperatingitems(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_item_type_code = strtoupper($input['head_of_item_type_code']);
        $range_from = strtoupper($input['range_from']);
        $range_to = strtoupper($input['range_to']);

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_assign_no_range_operating_items where assign_company='" . $company_code . "' and head_of_item_type_code='" . $head_of_item_type_code . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }

        $output = [
            'response' => [
                'duplicate_error' => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }
}

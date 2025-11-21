<?php

namespace App\Http\Controllers\Accounts\FinanceManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Accounts\Finance\ActiveTaxPayerListFBRIncomeTax;
use Redirect;
use App\Imports\ActiveTaxPayerListFBRIncomeTaxImport;
use App\Models\Accounts\Finance\AssignCodeRangeToVendors;
use App\Models\Accounts\Finance\CreateHeadOfVendor;
use App\Models\Accounts\Finance\CreateGroupOfVendor;
use App\Models\Accounts\Finance\CreateVendorType;
use App\Models\Accounts\Finance\CreateBusinessClassOfVendor;
use App\Models\Accounts\Finance\RequestToCreateVendor;
use App\Models\Accounts\Finance\CreateVendorsandProfile;
use PDF;

class AccountVendorController extends Controller
{

    // Active Tax Payer FBR Income Tax

    public function activetaxpayerFBRincometaxCreate()
    {
        // dd('aa');
        $data_list = DB::table('acc_activetaxpayerlist_offbr_incometax')->orderby('id', 'DESC')->get();
        return view('accounts.finance.account_vendor.activetaxpayerFBRincometax.create', compact('data_list'));
    }

    public function activetaxpayerFBRincometaxStore(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        // Delete all records from the table
        ActiveTaxPayerListFBRIncomeTax::truncate();

        $path = $request->file('file')->getRealPath();
        $userprofile = $request->session()->get('userinfo');

        $data = Excel::toArray(new ActiveTaxPayerListFBRIncomeTaxImport, $path);
        // dd($data);
        foreach ($data as $sheet) {
            foreach ($sheet as $row) {
                $row['created_by'] = $userprofile->emp_id;
                ActiveTaxPayerListFBRIncomeTax::create($row);
            }
        }

        return redirect()->route('activetaxpayerFBRincometax-create')->with('success', 'File uploaded successfully');
    }

    //ASSIGN CODE RANGE TO VENDORS

    public function assigncoderangetovendorsList()
    {
        // dd('Testing');
        $data_list = DB::table('acc_assign_norange_vendors')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.account_vendor.assign_code_range_to_vendors.list', compact('data_list'));
    }

    public function assigncoderangetovendorsCreate()
    {
        $data_list = DB::table('acc_assign_norange_vendors')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.account_vendor.assign_code_range_to_vendors.create', compact('data_list'));
    }

    public function assigncoderangetovendorsStore(Request $request)
    {
        // dd('Testing');
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'range_from' => 'required',
                'range_to' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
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
        $check_and_validate = DB::table('acc_assign_norange_vendors')->where('assign_company', $data['assign_company'])->where('status', 'Active')->first();
        if ($check_and_validate) {
            $get_company_title = DB::select("select * from acc_companies where company_code='" . $check_and_validate->assign_company . "'");
            if ($get_company_title) {
                $company_title = $get_company_title[0]->company_name;
            } else {
                $company_title = "";
            }

            $data_errors['id'] = $check_and_validate->id;
            $data_errors['company_code'] = $check_and_validate->assign_company;
            $data_errors['company_title'] = $company_title;
            $data_errors['range_from'] = $check_and_validate->range_from;
            $data_errors['range_to'] = $check_and_validate->range_to;

            return redirect('/acc/vendor/assigncoderangetovendors/create')->with('data_errors', $data_errors);
        }
        //Check and Validate


        if (!isset($data['status'])) {
            $status = "Not Active";
        } else {
            $status = "Active";
        }
        $save_data = AssignCodeRangeToVendors::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'range_from' => strtoupper($data['range_from']),
                'range_to' => strtoupper($data['range_to']),
                'status' => $status,
                'created_by' => $userprofile->emp_id
            ]
        );

        return redirect('/acc/vendor/assigncoderangetovendors/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forassigncoderangetovendors(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $range_from = strtoupper($input['range_from']);
        $range_to = strtoupper($input['range_to']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_norange_vendors where assign_company='" . $company_code . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'company_title'     => $company_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }


    public function checkduplicatedata_forassigncoderangetovendors(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $range_from = strtoupper($input['range_from']);
        $range_to = strtoupper($input['range_to']);
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_norange_vendors where assign_company='" . $company_code . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }


    //CREATE HEAD OF VENDOR

    public function createheadofvendorList()
    {
        // dd('Testing');
        $data_list = DB::table('acc_head_of_vendor')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.account_vendor.create_head_of_vendor.list', compact('data_list'));
    }

    public function createheadofvendorCreate()
    {
        $data_list = DB::table('acc_head_of_vendor')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.account_vendor.create_head_of_vendor.create', compact('data_list'));
    }

    public function createheadofvendorStore(Request $request)
    {
        // dd('Testing');
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_vendor_code' => 'required',
                'head_of_vendor' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_vendor_code.required' => 'This Field is Required',
                'head_of_vendor.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        //Check and Validate
        if (!isset($data['status'])) {
            $status = "Not Active";
        } else {
            $status = "Active";
        }
        $save_data = CreateHeadOfVendor::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'head_of_vendor_code' => strtoupper($data['head_of_vendor_code']),
                'head_of_vendor' => strtoupper($data['head_of_vendor']),
                'status' => $status,
                'created_by' => $userprofile->emp_id
            ]
        );

        return redirect('/acc/vendor/createheadofvendor/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forcreateheadofvendor(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_vendor_code = strtoupper($input['head_of_vendor_code']);
        $head_of_vendor = strtoupper($input['head_of_vendor']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_head_of_vendor where assign_company='" . $company_code . "' and head_of_vendor_code='" . $head_of_vendor_code . "' and head_of_vendor='" . $head_of_vendor . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'company_title'     => $company_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }


    public function checkduplicatedata_forcreateheadofvendor(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_vendor_code = strtoupper($input['head_of_vendor_code']);
        $head_of_vendor = strtoupper($input['head_of_vendor']);
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_head_of_vendor where assign_company='" . $company_code . "' and head_of_vendor_code='" . $head_of_vendor_code . "' and head_of_vendor='" . $head_of_vendor . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    //CREATE GROUP OF VENDOR

    public function creategroupofvendorList()
    {
        // dd('Testing');
        $data_list = DB::table('acc_group_of_vendor')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.account_vendor.create_group_of_vendor.list', compact('data_list'));
    }

    public function creategroupofvendorCreate()
    {
        $data_list = DB::table('acc_group_of_vendor')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.account_vendor.create_group_of_vendor.create', compact('data_list'));
    }

    public function creategroupofvendorStore(Request $request)
    {
        // dd('Testing');
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_vendor_code' => 'required',
                'group_of_vendor_code' => 'required',
                'group_of_vendor' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_vendor_code.required' => 'This Field is Required',
                'group_of_vendor_code.required' => 'This Field is Required',
                'group_of_vendor.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        if (!isset($data['status'])) {
            $status = "Not Active";
        } else {
            $status = "Active";
        }
        $save_data = CreateGroupOfVendor::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'head_of_vendor_code' => strtoupper($data['head_of_vendor_code']),
                'group_of_vendor_code' => strtoupper($data['group_of_vendor_code']),
                'group_of_vendor' => strtoupper($data['group_of_vendor']),
                'status' => $status,
                'created_by' => $userprofile->emp_id
            ]
        );

        return redirect('/acc/vendor/creategroupofvendor/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forcreategroupofvendor(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_vendor_code = strtoupper($input['head_of_vendor_code']);
        $group_of_vendor_code = strtoupper($input['group_of_vendor_code']);
        $group_of_vendor = strtoupper($input['group_of_vendor']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }
        //GET Head Of Vendor BY COMPANY
        $get_headofvendor_by_companycode = DB::table('acc_head_of_vendor')->select('*')->where(['assign_company' => $company_code, 'status' => 'Active'])->get();
        $headofvendor_dropdown = '';
        $headofvendor_dropdown .= '<option value="">Select</option>';
        foreach ($get_headofvendor_by_companycode as $row) {
            $headofvendor_dropdown .= '<option value="' . $row->head_of_vendor_code . '">' . $row->head_of_vendor . ' - (' . $row->head_of_vendor_code . ')</option>';
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_group_of_vendor where assign_company='" . $company_code . "'and head_of_vendor_code='" . $head_of_vendor_code . "' and group_of_vendor_code='" . $group_of_vendor_code . "' and group_of_vendor='" . $group_of_vendor . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'company_title'     => $company_title,
                'headofvendor_dropdown' => $headofvendor_dropdown,
                'duplicate_error'     => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }

    public function getheadofvendordata_forcreategroupofvendor(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_vendor_code = strtoupper($input['head_of_vendor_code']);
        $group_of_vendor_code = strtoupper($input['group_of_vendor_code']);
        $group_of_vendor = strtoupper($input['group_of_vendor']);
        $get_headofvendor_code = DB::select("select * from acc_head_of_vendor where head_of_vendor_code='" . $head_of_vendor_code . "'");
        if ($get_headofvendor_code) {
            $headofvendor_title = $get_headofvendor_code[0]->head_of_vendor;
        } else {
            $headofvendor_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_group_of_vendor where assign_company='" . $company_code . "'and head_of_vendor_code='" . $head_of_vendor_code . "' and group_of_vendor_code='" . $group_of_vendor_code . "' and group_of_vendor='" . $group_of_vendor . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'headofvendor_title'     => $headofvendor_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }


    public function checkduplicatedata_forcreategroupofvendor(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_vendor_code = strtoupper($input['head_of_vendor_code']);
        $group_of_vendor_code = strtoupper($input['group_of_vendor_code']);
        $group_of_vendor = strtoupper($input['group_of_vendor']);
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_group_of_vendor where assign_company='" . $company_code . "'and head_of_vendor_code='" . $head_of_vendor_code . "' and group_of_vendor_code='" . $group_of_vendor_code . "' and group_of_vendor='" . $group_of_vendor . "'");

        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    //CREATE VENDOR TYPE


    public function createvendortypeList()
    {
        // dd('Testing');
        $data_list = DB::table('acc_vendor_type')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.account_vendor.create_vendor_type.list', compact('data_list'));
    }

    public function createvendortypeCreate()
    {
        $data_list = DB::table('acc_vendor_type')->where('status', 'Active')->orderby('id', 'DESC')->get();
        // dd($data_list);
        return view('accounts.finance.account_vendor.create_vendor_type.create', compact('data_list'));
    }

    public function createvendortypeStore(Request $request)
    {
        // dd('Testing');
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_vendor_code' => 'required',
                'group_of_vendor_code' => 'required',
                'vendor_type_code' => 'required',
                'vendor_type' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_vendor_code.required' => 'This Field is Required',
                'group_of_vendor_code.required' => 'This Field is Required',
                'vendor_type_code.required' => 'This Field is Required',
                'vendor_type.required' => 'This Field is Required',

            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        if (!isset($data['status'])) {
            $status = "Not Active";
        } else {
            $status = "Active";
        }
        $save_data = CreateVendorType::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'head_of_vendor_code' => strtoupper($data['head_of_vendor_code']),
                'group_of_vendor_code' => strtoupper($data['group_of_vendor_code']),
                'vendor_type_code' => strtoupper($data['vendor_type_code']),
                'vendor_type' => strtoupper($data['vendor_type']),
                'status' => $status,
                'created_by' => $userprofile->emp_id
            ]
        );

        return redirect('/acc/vendor/createvendortype/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forcreatevendortype(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_vendor_code = strtoupper($input['head_of_vendor_code']);
        $group_of_vendor_code = strtoupper($input['group_of_vendor_code']);
        $vendor_type_code = strtoupper($input['vendor_type_code']);
        $vendor_type = strtoupper($input['vendor_type']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }
        //GET Head Of Vendor BY COMPANY
        $get_headofvendor_by_companycode = DB::table('acc_head_of_vendor')->select('*')->where(['assign_company' => $company_code, 'status' => 'Active'])->get();
        $headofvendor_dropdown = '';
        $headofvendor_dropdown .= '<option value="">Select</option>';
        foreach ($get_headofvendor_by_companycode as $row) {
            $headofvendor_dropdown .= '<option value="' . $row->head_of_vendor_code . '">' . $row->head_of_vendor . ' - (' . $row->head_of_vendor_code . ')</option>';
        }

        //GET Group Of Vendor BY COMPANY
        $get_groupofvendor_by_companycode = DB::table('acc_group_of_vendor')->select('*')->where(['assign_company' => $company_code, 'status' => 'Active'])->get();
        $groupofvendor_dropdown = '';
        $groupofvendor_dropdown .= '<option value="">Select</option>';
        foreach ($get_groupofvendor_by_companycode as $row) {
            $groupofvendor_dropdown .= '<option value="' . $row->group_of_vendor_code . '">' . $row->group_of_vendor . ' - (' . $row->group_of_vendor_code . ')</option>';
        }


        //  check duplicate
        $check_duplicate = DB::select("select * from acc_vendor_type where assign_company='" . $company_code . "'and head_of_vendor_code='" . $head_of_vendor_code . "' and group_of_vendor_code='" . $group_of_vendor_code . "' and vendor_type_code='" . $vendor_type_code . "'and vendor_type='" . $vendor_type . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'company_title'     => $company_title,
                'headofvendor_dropdown' => $headofvendor_dropdown,
                'groupofvendor_dropdown' => $groupofvendor_dropdown,
                'duplicate_error'     => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }

    public function getheadofvendordata_forcreatevendortype(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_vendor_code = strtoupper($input['head_of_vendor_code']);
        $group_of_vendor_code = strtoupper($input['group_of_vendor_code']);
        $vendor_type_code = strtoupper($input['vendor_type_code']);
        $vendor_type = strtoupper($input['vendor_type']);
        $get_headofvendor_code = DB::select("select * from acc_head_of_vendor where head_of_vendor_code='" . $head_of_vendor_code . "'");
        if ($get_headofvendor_code) {
            $headofvendor_title = $get_headofvendor_code[0]->head_of_vendor;
        } else {
            $headofvendor_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_vendor_type where assign_company='" . $company_code . "'and head_of_vendor_code='" . $head_of_vendor_code . "' and group_of_vendor_code='" . $group_of_vendor_code . "' and vendor_type_code='" . $vendor_type_code . "'and vendor_type='" . $vendor_type . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'headofvendor_title'     => $headofvendor_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getgroupofvendordata_forcreatevendortype(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_vendor_code = strtoupper($input['head_of_vendor_code']);
        $group_of_vendor_code = strtoupper($input['group_of_vendor_code']);
        $vendor_type_code = strtoupper($input['vendor_type_code']);
        $vendor_type = strtoupper($input['vendor_type']);
        $get_groupofvendor_code = DB::select("select * from acc_group_of_vendor where group_of_vendor_code='" . $group_of_vendor_code . "'");
        if ($get_groupofvendor_code) {
            $groupofvendor_title = $get_groupofvendor_code[0]->group_of_vendor;
        } else {
            $groupofvendor_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_vendor_type where assign_company='" . $company_code . "'and head_of_vendor_code='" . $head_of_vendor_code . "' and group_of_vendor_code='" . $group_of_vendor_code . "' and vendor_type_code='" . $vendor_type_code . "'and vendor_type='" . $vendor_type . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'groupofvendor_title'     => $groupofvendor_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function checkduplicatedata_forcreatevendortype(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_vendor_code = strtoupper($input['head_of_vendor_code']);
        $group_of_vendor_code = strtoupper($input['group_of_vendor_code']);
        $vendor_type_code = strtoupper($input['vendor_type_code']);
        $vendor_type = strtoupper($input['vendor_type']);
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_vendor_type where assign_company='" . $company_code . "'and head_of_vendor_code='" . $head_of_vendor_code . "' and group_of_vendor_code='" . $group_of_vendor_code . "' and vendor_type_code='" . $vendor_type_code . "'and vendor_type='" . $vendor_type . "'");

        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }


    //CREATE BUSINESS CLASS OF VENDOR


    public function createbusinessclassofvendorList()
    {
        // dd('Testing');
        $data_list = DB::table('acc_business_class_of_vendor')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.account_vendor.create_business_class_of_vendor.list', compact('data_list'));
    }

    public function createbusinessclassofvendorCreate()
    {
        $data_list = DB::table('acc_business_class_of_vendor')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.account_vendor.create_business_class_of_vendor.create', compact('data_list'));
    }

    public function createbusinessclassofvendorStore(Request $request)
    {
        // dd('Testing');
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_vendor_code' => 'required',
                'group_of_vendor_code' => 'required',
                'vendor_type_code' => 'required',
                'vendor_business_class_code' => 'required',
                'vendor_business_class' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_vendor_code.required' => 'This Field is Required',
                'group_of_vendor_code.required' => 'This Field is Required',
                'vendor_type_code.required' => 'This Field is Required',
                'vendor_business_class_code.required' => 'This Field is Required',
                'vendor_business_class.required' => 'This Field is Required',

            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        if (!isset($data['status'])) {
            $status = "Not Active";
        } else {
            $status = "Active";
        }
        $save_data = CreateBusinessClassOfVendor::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'head_of_vendor_code' => strtoupper($data['head_of_vendor_code']),
                'group_of_vendor_code' => strtoupper($data['group_of_vendor_code']),
                'vendor_type_code' => strtoupper($data['vendor_type_code']),
                'vendor_business_class_code' => strtoupper($data['vendor_business_class_code']),
                'vendor_business_class' => strtoupper($data['vendor_business_class']),
                'status' => $status,
                'created_by' => $userprofile->emp_id
            ]
        );

        return redirect('/acc/vendor/createbusinessclassofvendor/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forcreatebusinessclassofvendor(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_vendor_code = strtoupper($input['head_of_vendor_code']);
        $group_of_vendor_code = strtoupper($input['group_of_vendor_code']);
        $vendor_type_code = strtoupper($input['vendor_type_code']);
        $vendor_business_class_code = strtoupper($input['vendor_business_class_code']);
        $vendor_business_class = strtoupper($input['vendor_business_class']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }
        //GET Head Of Vendor BY COMPANY
        $get_headofvendor_by_companycode = DB::table('acc_head_of_vendor')->select('*')->where(['assign_company' => $company_code, 'status' => 'Active'])->get();
        $headofvendor_dropdown = '';
        $headofvendor_dropdown .= '<option value="">Select</option>';
        foreach ($get_headofvendor_by_companycode as $row) {
            $headofvendor_dropdown .= '<option value="' . $row->head_of_vendor_code . '">' . $row->head_of_vendor . ' - (' . $row->head_of_vendor_code . ')</option>';
        }

        //GET Group Of Vendor BY COMPANY
        $get_groupofvendor_by_companycode = DB::table('acc_group_of_vendor')->select('*')->where(['assign_company' => $company_code, 'status' => 'Active'])->get();
        $groupofvendor_dropdown = '';
        $groupofvendor_dropdown .= '<option value="">Select</option>';
        foreach ($get_groupofvendor_by_companycode as $row) {
            $groupofvendor_dropdown .= '<option value="' . $row->group_of_vendor_code . '">' . $row->group_of_vendor . ' - (' . $row->group_of_vendor_code . ')</option>';
        }

        //GET Vendor Type BY COMPANY
        $get_vendortype_by_companycode = DB::table('acc_vendor_type')->select('*')->where(['assign_company' => $company_code, 'status' => 'Active'])->get();
        $vendortype_dropdown = '';
        $vendortype_dropdown .= '<option value="">Select</option>';
        foreach ($get_vendortype_by_companycode as $row) {
            $vendortype_dropdown .= '<option value="' . $row->vendor_type_code . '">' . $row->vendor_type . ' - (' . $row->vendor_type_code . ')</option>';
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_business_class_of_vendor where assign_company='" . $company_code . "'and head_of_vendor_code='" . $head_of_vendor_code . "' and group_of_vendor_code='" . $group_of_vendor_code . "' and vendor_type_code='" . $vendor_type_code . "'and vendor_business_class_code='" . $vendor_business_class_code . "'and vendor_business_class='" . $vendor_business_class . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'company_title'     => $company_title,
                'headofvendor_dropdown' => $headofvendor_dropdown,
                'groupofvendor_dropdown' => $groupofvendor_dropdown,
                'vendortype_dropdown' => $vendortype_dropdown,
                'duplicate_error'     => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }

    public function getheadofvendordata_forcreatebusinessclassofvendor(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_vendor_code = strtoupper($input['head_of_vendor_code']);
        $group_of_vendor_code = strtoupper($input['group_of_vendor_code']);
        $vendor_type_code = strtoupper($input['vendor_type_code']);
        $vendor_business_class_code = strtoupper($input['vendor_business_class_code']);
        $vendor_business_class = strtoupper($input['vendor_business_class']);
        $get_headofvendor_code = DB::select("select * from acc_head_of_vendor where head_of_vendor_code='" . $head_of_vendor_code . "'");
        if ($get_headofvendor_code) {
            $headofvendor_title = $get_headofvendor_code[0]->head_of_vendor;
        } else {
            $headofvendor_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_business_class_of_vendor where assign_company='" . $company_code . "'and head_of_vendor_code='" . $head_of_vendor_code . "' and group_of_vendor_code='" . $group_of_vendor_code . "' and vendor_type_code='" . $vendor_type_code . "'and vendor_business_class_code='" . $vendor_business_class_code . "'and vendor_business_class='" . $vendor_business_class . "'");

        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'headofvendor_title'     => $headofvendor_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getgroupofvendordata_forcreatebusinessclassofvendor(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_vendor_code = strtoupper($input['head_of_vendor_code']);
        $group_of_vendor_code = strtoupper($input['group_of_vendor_code']);
        $vendor_type_code = strtoupper($input['vendor_type_code']);
        $vendor_business_class_code = strtoupper($input['vendor_business_class_code']);
        $vendor_business_class = strtoupper($input['vendor_business_class']);
        $get_groupofvendor_code = DB::select("select * from acc_group_of_vendor where group_of_vendor_code='" . $group_of_vendor_code . "'");
        if ($get_groupofvendor_code) {
            $groupofvendor_title = $get_groupofvendor_code[0]->group_of_vendor;
        } else {
            $groupofvendor_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_business_class_of_vendor where assign_company='" . $company_code . "'and head_of_vendor_code='" . $head_of_vendor_code . "' and group_of_vendor_code='" . $group_of_vendor_code . "' and vendor_type_code='" . $vendor_type_code . "'and vendor_business_class_code='" . $vendor_business_class_code . "'and vendor_business_class='" . $vendor_business_class . "'");

        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'groupofvendor_title'     => $groupofvendor_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getvendortypedata_forcreatebusinessclassofvendor(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_vendor_code = strtoupper($input['head_of_vendor_code']);
        $group_of_vendor_code = strtoupper($input['group_of_vendor_code']);
        $vendor_type_code = strtoupper($input['vendor_type_code']);
        $vendor_business_class_code = strtoupper($input['vendor_business_class_code']);
        $vendor_business_class = strtoupper($input['vendor_business_class']);
        $get_vendortype_code = DB::select("select * from acc_vendor_type where vendor_type_code='" . $vendor_type_code . "'");
        if ($get_vendortype_code) {
            $vendortype_title = $get_vendortype_code[0]->vendor_type;
        } else {
            $vendortype_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_business_class_of_vendor where assign_company='" . $company_code . "'and head_of_vendor_code='" . $head_of_vendor_code . "' and group_of_vendor_code='" . $group_of_vendor_code . "' and vendor_type_code='" . $vendor_type_code . "'and vendor_business_class_code='" . $vendor_business_class_code . "'and vendor_business_class='" . $vendor_business_class . "'");

        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'vendortype_title'     => $vendortype_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }


    public function checkduplicatedata_forcreatebusinessclassofvendor(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_vendor_code = strtoupper($input['head_of_vendor_code']);
        $group_of_vendor_code = strtoupper($input['group_of_vendor_code']);
        $vendor_type_code = strtoupper($input['vendor_type_code']);
        $vendor_business_class_code = strtoupper($input['vendor_business_class_code']);
        $vendor_business_class = strtoupper($input['vendor_business_class']);
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_business_class_of_vendor where assign_company='" . $company_code . "'and head_of_vendor_code='" . $head_of_vendor_code . "' and group_of_vendor_code='" . $group_of_vendor_code . "' and vendor_type_code='" . $vendor_type_code . "'and vendor_business_class_code='" . $vendor_business_class_code . "'and vendor_business_class='" . $vendor_business_class . "'");


        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    //REQUEST TO CREATE VENDORS



    public function requesttocreatevendorsList()
    {
        // dd('Testing');
        $data_list = DB::table('acc_request_to_create_vendor')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.account_vendor.request_to_create_vendor.list', compact('data_list'));
    }

    public function requesttocreatevendorsCreate()
    {
        $data_list = DB::table('acc_request_to_create_vendor')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.account_vendor.request_to_create_vendor.create', compact('data_list'));
    }

    public function requesttocreatevendorsStore(Request $request)
    {
        // dd('Testing');
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_vendor_code' => 'required',
                'group_of_vendor_code' => 'required',
                'vendor_type_code' => 'required',
                'vendor_business_class_code' => 'required',
                'vendor_company_name' => 'required',
                'owner_name' => 'required',
                'owner_cnic_number' => 'required',
                'passport_number' => 'required',
                'ntn_number' => 'required',
                'ftn_number' => 'required',
                'gst_number' => 'required',
                'sst_number' => 'required',
                'weboc_registration_number' => 'required',
                'office_phone_number' => 'required',
                'mobile_number' => 'required',
                'fax_number' => 'required',
                'email_address' => 'required',
                'country_name' => 'required',
                'province_name' => 'required',
                'city_name' => 'required',
                'address' => 'required',
                'other_information' => 'required',
                'bank_title' => 'required',
                'iban_number' => 'required',
                'bank_acc_number' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_vendor_code.required' => 'This Field is Required',
                'group_of_vendor_code.required' => 'This Field is Required',
                'vendor_type_code.required' => 'This Field is Required',
                'vendor_business_class_code.required' => 'This Field is Required',
                'vendor_company_name.required' => 'This Field is Required',
                'owner_name.required' => 'This Field is Required',
                'owner_cnic_number.required' => 'This Field is Required',

            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        if (!isset($data['status'])) {
            $status = "Not Active";
        } else {
            $status = "Active";
        }
        $save_data = RequestToCreateVendor::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'head_of_vendor_code' => strtoupper($data['head_of_vendor_code']),
                'group_of_vendor_code' => strtoupper($data['group_of_vendor_code']),
                'vendor_type_code' => strtoupper($data['vendor_type_code']),
                'vendor_business_class_code' => strtoupper($data['vendor_business_class_code']),
                'vendor_company_name' => strtoupper($data['vendor_company_name']),
                'owner_name' => strtoupper($data['owner_name']),
                'owner_cnic_number' => strtoupper($data['owner_cnic_number']),
                'passport_number' => strtoupper($data['passport_number']),
                'ntn_number' => strtoupper($data['ntn_number']),
                'ftn_number' => strtoupper($data['ftn_number']),
                'gst_number' => strtoupper($data['gst_number']),
                'sst_number' => strtoupper($data['sst_number']),
                'weboc_registration_number' => strtoupper($data['weboc_registration_number']),
                'office_phone_number' => strtoupper($data['office_phone_number']),
                'mobile_number' => strtoupper($data['mobile_number']),
                'fax_number' => strtoupper($data['fax_number']),
                'email_address' => strtoupper($data['email_address']),
                'country_name' => strtoupper($data['country_name']),
                'province_name' => strtoupper($data['province_name']),
                'city_name' => strtoupper($data['city_name']),
                'address' => strtoupper($data['address']),
                'other_information' => strtoupper($data['other_information']),
                'bank_title' => strtoupper($data['bank_title']),
                'iban_number' => strtoupper($data['iban_number']),
                'bank_acc_number' => strtoupper($data['bank_acc_number']),
                'status' => $status,
                'created_by' => $userprofile->emp_id
            ]
        );

        return redirect('/acc/vendor/requesttocreatevendors/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forrequesttocreatevendors(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_vendor_code = strtoupper($input['head_of_vendor_code']);
        $group_of_vendor_code = strtoupper($input['group_of_vendor_code']);
        $vendor_type_code = strtoupper($input['vendor_type_code']);
        $vendor_business_class_code = strtoupper($input['vendor_business_class_code']);
        $vendor_company_name = strtoupper($input['vendor_company_name']);
        $owner_name = strtoupper($input['owner_name']);
        $owner_cnic_number = strtoupper($input['owner_cnic_number']);
        $passport_number = strtoupper($input['passport_number']);
        $ntn_number = strtoupper($input['ntn_number']);
        $ftn_number = strtoupper($input['ftn_number']);
        $gst_number = strtoupper($input['gst_number']);
        $sst_number = strtoupper($input['sst_number']);
        $weboc_registration_number = strtoupper($input['weboc_registration_number']);
        $office_phone_number = strtoupper($input['office_phone_number']);
        $mobile_number = strtoupper($input['mobile_number']);
        $fax_number = strtoupper($input['fax_number']);
        $email_address = strtoupper($input['email_address']);
        $country_name = strtoupper($input['country_name']);
        $province_name = strtoupper($input['province_name']);
        $city_name = strtoupper($input['city_name']);
        $address = strtoupper($input['address']);
        $other_information = strtoupper($input['other_information']);
        $bank_title = strtoupper($input['bank_title']);
        $iban_number = strtoupper($input['iban_number']);
        $bank_acc_number = strtoupper($input['bank_acc_number']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }
        //GET Head Of Vendor BY COMPANY
        $get_headofvendor_by_companycode = DB::table('acc_head_of_vendor')->select('*')->where(['assign_company' => $company_code, 'status' => 'Active'])->get();
        $headofvendor_dropdown = '';
        $headofvendor_dropdown .= '<option value="">--Select--</option>';
        foreach ($get_headofvendor_by_companycode as $row) {
            $headofvendor_dropdown .= '<option value="' . $row->head_of_vendor_code . '">' . $row->head_of_vendor . ' - (' . $row->head_of_vendor_code . ')</option>';
        }

        //GET Group Of Vendor BY COMPANY
        $get_groupofvendor_by_companycode = DB::table('acc_group_of_vendor')->select('*')->where(['assign_company' => $company_code, 'status' => 'Active'])->get();
        $groupofvendor_dropdown = '';
        $groupofvendor_dropdown .= '<option value="">--Select--</option>';
        foreach ($get_groupofvendor_by_companycode as $row) {
            $groupofvendor_dropdown .= '<option value="' . $row->group_of_vendor_code . '">' . $row->group_of_vendor . ' - (' . $row->group_of_vendor_code . ')</option>';
        }

        //GET Vendor Type BY COMPANY
        $get_vendortype_by_companycode = DB::table('acc_vendor_type')->select('*')->where(['assign_company' => $company_code, 'status' => 'Active'])->get();
        $vendortype_dropdown = '';
        $vendortype_dropdown .= '<option value="">--Select--</option>';
        foreach ($get_vendortype_by_companycode as $row) {
            $vendortype_dropdown .= '<option value="' . $row->vendor_type_code . '">' . $row->vendor_type . ' - (' . $row->vendor_type_code . ')</option>';
        }

        //GET Vendor Business Class Code BY COMPANY
        $get_vendorbusinessclass_by_companycode = DB::table('acc_business_class_of_vendor')->select('*')->where(['assign_company' => $company_code, 'status' => 'Active'])->get();
        $vendorbusinessclass_dropdown = '';
        $vendorbusinessclass_dropdown .= '<option value="">--Select--</option>';
        foreach ($get_vendorbusinessclass_by_companycode as $row) {
            $vendorbusinessclass_dropdown .= '<option value="' . $row->vendor_business_class_code . '">' . $row->vendor_business_class . ' - (' . $row->vendor_business_class_code . ')</option>';
        }

        //GET Country Code BY COMPANY
        $get_countryname_by_companycode = DB::table('acc_company_countries')->select('*')->where(['company_code' => $company_code])->get();
        $countryname_dropdown = '';
        $countryname_dropdown .= '<option value="">--Select--</option>';
        foreach ($get_countryname_by_companycode as $row) {
            $countryname_dropdown .= '<option value="' . $row->country_name . '">' . $row->country_name . ' - (' . $row->country_code . ')</option>';
        }

        //GET Province BY COMPANY
        $get_provincename_by_companycode = DB::table('acc_provinces')->select('*')->where(['company_code' => $company_code, 'status' => 'd'])->get();
        $provincename_dropdown = '';
        $provincename_dropdown .= '<option value="">--Select--</option>';
        foreach ($get_provincename_by_companycode as $row) {
            $provincename_dropdown .= '<option value="' . $row->province_name . '">' . $row->province_name . ' - (' . $row->province_code . ')</option>';
        }

        //GET City Code BY COMPANY
        $get_cityname_by_companycode = DB::table('acc_cities')->select('*')->where(['company_code' => $company_code, 'status' => 'd'])->get();
        $cityname_dropdown = '';
        $cityname_dropdown .= '<option value="">--Select--</option>';
        foreach ($get_cityname_by_companycode as $row) {
            $cityname_dropdown .= '<option value="' . $row->city_name . '">' . $row->city_name . ' - (' . $row->city_code . ')</option>';
        }

        //GET Bank Code BY COMPANY
        $get_bankname_by_companycode = DB::table('acc_banks')->select('*')->where(['assign_company' => $company_code, 'status' => 'Active'])->get();
        $bankname_dropdown = '';
        $bankname_dropdown .= '<option value="">--Select--</option>';
        foreach ($get_bankname_by_companycode as $row) {
            $bankname_dropdown .= '<option value="' . $row->bank_code . '">' . $row->bank_title . ' - (' . $row->bank_code . ')</option>';
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_request_to_create_vendor where assign_company='" . $company_code . "'and head_of_vendor_code='" . $head_of_vendor_code . "' and group_of_vendor_code='" . $group_of_vendor_code . "' and vendor_type_code='" . $vendor_type_code . "'and vendor_business_class_code='" . $vendor_business_class_code . "'and vendor_company_name='" . $vendor_company_name . "'and owner_name='" . $owner_name . "'and owner_cnic_number='" . $owner_cnic_number . "'and passport_number='" . $passport_number . "'and ntn_number='" . $ntn_number . "'and ftn_number='" . $ftn_number . "'and gst_number='" . $gst_number . "'and sst_number='" . $sst_number . "'and weboc_registration_number='" . $weboc_registration_number . "'and office_phone_number='" . $office_phone_number . "'and mobile_number='" . $mobile_number . "'and fax_number='" . $fax_number . "'and email_address='" . $email_address . "'and country_name='" . $country_name . "'and province_name='" . $province_name . "'and city_name='" . $city_name . "'and address='" . $address . "'and other_information='" . $other_information . "'and bank_title='" . $bank_title . "'and iban_number='" . $iban_number . "'and bank_acc_number='" . $bank_acc_number . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'company_title'     => $company_title,
                'headofvendor_dropdown' => $headofvendor_dropdown,
                'groupofvendor_dropdown' => $groupofvendor_dropdown,
                'vendortype_dropdown' => $vendortype_dropdown,
                'vendorbusinessclass_dropdown' => $vendorbusinessclass_dropdown,
                'countryname_dropdown' => $countryname_dropdown,
                'provincename_dropdown' => $provincename_dropdown,
                'cityname_dropdown' => $cityname_dropdown,
                'bankname_dropdown' => $bankname_dropdown,
                'duplicate_error'     => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }

    public function getheadofvendordata_forrequesttocreatevendors(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_vendor_code = strtoupper($input['head_of_vendor_code']);
        $group_of_vendor_code = strtoupper($input['group_of_vendor_code']);
        $vendor_type_code = strtoupper($input['vendor_type_code']);
        $vendor_business_class_code = strtoupper($input['vendor_business_class_code']);
        $vendor_company_name = strtoupper($input['vendor_company_name']);
        $owner_name = strtoupper($input['owner_name']);
        $owner_cnic_number = strtoupper($input['owner_cnic_number']);
        $passport_number = strtoupper($input['passport_number']);
        $ntn_number = strtoupper($input['ntn_number']);
        $ftn_number = strtoupper($input['ftn_number']);
        $gst_number = strtoupper($input['gst_number']);
        $sst_number = strtoupper($input['sst_number']);
        $weboc_registration_number = strtoupper($input['weboc_registration_number']);
        $office_phone_number = strtoupper($input['office_phone_number']);
        $mobile_number = strtoupper($input['mobile_number']);
        $fax_number = strtoupper($input['fax_number']);
        $email_address = strtoupper($input['email_address']);
        $country_name = strtoupper($input['country_name']);
        $province_name = strtoupper($input['province_name']);
        $city_name = strtoupper($input['city_name']);
        $address = strtoupper($input['address']);
        $other_information = strtoupper($input['other_information']);
        $bank_title = strtoupper($input['bank_title']);
        $iban_number = strtoupper($input['iban_number']);
        $bank_acc_number = strtoupper($input['bank_acc_number']);
        $get_headofvendor_code = DB::select("select * from acc_head_of_vendor where head_of_vendor_code='" . $head_of_vendor_code . "'");
        if ($get_headofvendor_code) {
            $headofvendor_title = $get_headofvendor_code[0]->head_of_vendor;
        } else {
            $headofvendor_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_request_to_create_vendor where assign_company='" . $company_code . "'and head_of_vendor_code='" . $head_of_vendor_code . "' and group_of_vendor_code='" . $group_of_vendor_code . "' and vendor_type_code='" . $vendor_type_code . "'and vendor_business_class_code='" . $vendor_business_class_code . "'and vendor_company_name='" . $vendor_company_name . "'and owner_name='" . $owner_name . "'and owner_cnic_number='" . $owner_cnic_number . "'and passport_number='" . $passport_number . "'and ntn_number='" . $ntn_number . "'and ftn_number='" . $ftn_number . "'and gst_number='" . $gst_number . "'and sst_number='" . $sst_number . "'and weboc_registration_number='" . $weboc_registration_number . "'and office_phone_number='" . $office_phone_number . "'and mobile_number='" . $mobile_number . "'and fax_number='" . $fax_number . "'and email_address='" . $email_address . "'and country_name='" . $country_name . "'and province_name='" . $province_name . "'and city_name='" . $city_name . "'and address='" . $address . "'and other_information='" . $other_information . "'and bank_title='" . $bank_title . "'and iban_number='" . $iban_number . "'and bank_acc_number='" . $bank_acc_number . "'");

        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'headofvendor_title'     => $headofvendor_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getgroupofvendordata_forrequesttocreatevendors(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_vendor_code = strtoupper($input['head_of_vendor_code']);
        $group_of_vendor_code = strtoupper($input['group_of_vendor_code']);
        $vendor_type_code = strtoupper($input['vendor_type_code']);
        $vendor_business_class_code = strtoupper($input['vendor_business_class_code']);
        $vendor_company_name = strtoupper($input['vendor_company_name']);
        $owner_name = strtoupper($input['owner_name']);
        $owner_cnic_number = strtoupper($input['owner_cnic_number']);
        $passport_number = strtoupper($input['passport_number']);
        $ntn_number = strtoupper($input['ntn_number']);
        $ftn_number = strtoupper($input['ftn_number']);
        $gst_number = strtoupper($input['gst_number']);
        $sst_number = strtoupper($input['sst_number']);
        $weboc_registration_number = strtoupper($input['weboc_registration_number']);
        $office_phone_number = strtoupper($input['office_phone_number']);
        $mobile_number = strtoupper($input['mobile_number']);
        $fax_number = strtoupper($input['fax_number']);
        $email_address = strtoupper($input['email_address']);
        $country_name = strtoupper($input['country_name']);
        $province_name = strtoupper($input['province_name']);
        $city_name = strtoupper($input['city_name']);
        $address = strtoupper($input['address']);
        $other_information = strtoupper($input['other_information']);
        $bank_title = strtoupper($input['bank_title']);
        $iban_number = strtoupper($input['iban_number']);
        $bank_acc_number = strtoupper($input['bank_acc_number']);
        $get_groupofvendor_code = DB::select("select * from acc_group_of_vendor where group_of_vendor_code='" . $group_of_vendor_code . "'");
        if ($get_groupofvendor_code) {
            $groupofvendor_title = $get_groupofvendor_code[0]->group_of_vendor;
        } else {
            $groupofvendor_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_request_to_create_vendor where assign_company='" . $company_code . "'and head_of_vendor_code='" . $head_of_vendor_code . "' and group_of_vendor_code='" . $group_of_vendor_code . "' and vendor_type_code='" . $vendor_type_code . "'and vendor_business_class_code='" . $vendor_business_class_code . "'and vendor_company_name='" . $vendor_company_name . "'and owner_name='" . $owner_name . "'and owner_cnic_number='" . $owner_cnic_number . "'and passport_number='" . $passport_number . "'and ntn_number='" . $ntn_number . "'and ftn_number='" . $ftn_number . "'and gst_number='" . $gst_number . "'and sst_number='" . $sst_number . "'and weboc_registration_number='" . $weboc_registration_number . "'and office_phone_number='" . $office_phone_number . "'and mobile_number='" . $mobile_number . "'and fax_number='" . $fax_number . "'and email_address='" . $email_address . "'and country_name='" . $country_name . "'and province_name='" . $province_name . "'and city_name='" . $city_name . "'and address='" . $address . "'and other_information='" . $other_information . "'and bank_title='" . $bank_title . "'and iban_number='" . $iban_number . "'and bank_acc_number='" . $bank_acc_number . "'");

        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'groupofvendor_title'     => $groupofvendor_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getvendortypedata_forrequesttocreatevendors(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_vendor_code = strtoupper($input['head_of_vendor_code']);
        $group_of_vendor_code = strtoupper($input['group_of_vendor_code']);
        $vendor_type_code = strtoupper($input['vendor_type_code']);
        $vendor_business_class_code = strtoupper($input['vendor_business_class_code']);
        $vendor_company_name = strtoupper($input['vendor_company_name']);
        $owner_name = strtoupper($input['owner_name']);
        $owner_cnic_number = strtoupper($input['owner_cnic_number']);
        $passport_number = strtoupper($input['passport_number']);
        $ntn_number = strtoupper($input['ntn_number']);
        $ftn_number = strtoupper($input['ftn_number']);
        $gst_number = strtoupper($input['gst_number']);
        $sst_number = strtoupper($input['sst_number']);
        $weboc_registration_number = strtoupper($input['weboc_registration_number']);
        $office_phone_number = strtoupper($input['office_phone_number']);
        $mobile_number = strtoupper($input['mobile_number']);
        $fax_number = strtoupper($input['fax_number']);
        $email_address = strtoupper($input['email_address']);
        $country_name = strtoupper($input['country_name']);
        $province_name = strtoupper($input['province_name']);
        $city_name = strtoupper($input['city_name']);
        $address = strtoupper($input['address']);
        $other_information = strtoupper($input['other_information']);
        $bank_title = strtoupper($input['bank_title']);
        $iban_number = strtoupper($input['iban_number']);
        $bank_acc_number = strtoupper($input['bank_acc_number']);
        $get_vendortype_code = DB::select("select * from acc_vendor_type where vendor_type_code='" . $vendor_type_code . "'");
        if ($get_vendortype_code) {
            $vendortype_title = $get_vendortype_code[0]->vendor_type;
        } else {
            $vendortype_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_request_to_create_vendor where assign_company='" . $company_code . "'and head_of_vendor_code='" . $head_of_vendor_code . "' and group_of_vendor_code='" . $group_of_vendor_code . "' and vendor_type_code='" . $vendor_type_code . "'and vendor_business_class_code='" . $vendor_business_class_code . "'and vendor_company_name='" . $vendor_company_name . "'and owner_name='" . $owner_name . "'and owner_cnic_number='" . $owner_cnic_number . "'and passport_number='" . $passport_number . "'and ntn_number='" . $ntn_number . "'and ftn_number='" . $ftn_number . "'and gst_number='" . $gst_number . "'and sst_number='" . $sst_number . "'and weboc_registration_number='" . $weboc_registration_number . "'and office_phone_number='" . $office_phone_number . "'and mobile_number='" . $mobile_number . "'and fax_number='" . $fax_number . "'and email_address='" . $email_address . "'and country_name='" . $country_name . "'and province_name='" . $province_name . "'and city_name='" . $city_name . "'and address='" . $address . "'and other_information='" . $other_information . "'and bank_title='" . $bank_title . "'and iban_number='" . $iban_number . "'and bank_acc_number='" . $bank_acc_number . "'");

        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'vendortype_title'     => $vendortype_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }


    public function getvendorbusinessclassdata_forrequesttocreatevendors(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_vendor_code = strtoupper($input['head_of_vendor_code']);
        $group_of_vendor_code = strtoupper($input['group_of_vendor_code']);
        $vendor_type_code = strtoupper($input['vendor_type_code']);
        $vendor_business_class_code = strtoupper($input['vendor_business_class_code']);
        $vendor_company_name = strtoupper($input['vendor_company_name']);
        $owner_name = strtoupper($input['owner_name']);
        $owner_cnic_number = strtoupper($input['owner_cnic_number']);
        $passport_number = strtoupper($input['passport_number']);
        $ntn_number = strtoupper($input['ntn_number']);
        $ftn_number = strtoupper($input['ftn_number']);
        $gst_number = strtoupper($input['gst_number']);
        $sst_number = strtoupper($input['sst_number']);
        $weboc_registration_number = strtoupper($input['weboc_registration_number']);
        $office_phone_number = strtoupper($input['office_phone_number']);
        $mobile_number = strtoupper($input['mobile_number']);
        $fax_number = strtoupper($input['fax_number']);
        $email_address = strtoupper($input['email_address']);
        $country_name = strtoupper($input['country_name']);
        $province_name = strtoupper($input['province_name']);
        $city_name = strtoupper($input['city_name']);
        $address = strtoupper($input['address']);
        $other_information = strtoupper($input['other_information']);
        $bank_title = strtoupper($input['bank_title']);
        $iban_number = strtoupper($input['iban_number']);
        $bank_acc_number = strtoupper($input['bank_acc_number']);
        $get_vendorbusiness_code = DB::select("select * from acc_business_class_of_vendor where vendor_business_class_code='" . $vendor_business_class_code . "'");
        if ($get_vendorbusiness_code) {
            $vendorbusinessclass_title = $get_vendorbusiness_code[0]->vendor_business_class;
        } else {
            $vendorbusinessclass_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_request_to_create_vendor where assign_company='" . $company_code . "'and head_of_vendor_code='" . $head_of_vendor_code . "' and group_of_vendor_code='" . $group_of_vendor_code . "' and vendor_type_code='" . $vendor_type_code . "'and vendor_business_class_code='" . $vendor_business_class_code . "'and vendor_company_name='" . $vendor_company_name . "'and owner_name='" . $owner_name . "'and owner_cnic_number='" . $owner_cnic_number . "'and passport_number='" . $passport_number . "'and ntn_number='" . $ntn_number . "'and ftn_number='" . $ftn_number . "'and gst_number='" . $gst_number . "'and sst_number='" . $sst_number . "'and weboc_registration_number='" . $weboc_registration_number . "'and office_phone_number='" . $office_phone_number . "'and mobile_number='" . $mobile_number . "'and fax_number='" . $fax_number . "'and email_address='" . $email_address . "'and country_name='" . $country_name . "'and province_name='" . $province_name . "'and city_name='" . $city_name . "'and address='" . $address . "'and other_information='" . $other_information . "'and bank_title='" . $bank_title . "'and iban_number='" . $iban_number . "'and bank_acc_number='" . $bank_acc_number . "'");

        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'vendorbusinessclass_title'     => $vendorbusinessclass_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }


    public function getbankdata_forrequesttocreatevendors(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_vendor_code = strtoupper($input['head_of_vendor_code']);
        $group_of_vendor_code = strtoupper($input['group_of_vendor_code']);
        $vendor_type_code = strtoupper($input['vendor_type_code']);
        $vendor_business_class_code = strtoupper($input['vendor_business_class_code']);
        $vendor_company_name = strtoupper($input['vendor_company_name']);
        $owner_name = strtoupper($input['owner_name']);
        $owner_cnic_number = strtoupper($input['owner_cnic_number']);
        $passport_number = strtoupper($input['passport_number']);
        $ntn_number = strtoupper($input['ntn_number']);
        $ftn_number = strtoupper($input['ftn_number']);
        $gst_number = strtoupper($input['gst_number']);
        $sst_number = strtoupper($input['sst_number']);
        $weboc_registration_number = strtoupper($input['weboc_registration_number']);
        $office_phone_number = strtoupper($input['office_phone_number']);
        $mobile_number = strtoupper($input['mobile_number']);
        $fax_number = strtoupper($input['fax_number']);
        $email_address = strtoupper($input['email_address']);
        $country_name = strtoupper($input['country_name']);
        $province_name = strtoupper($input['province_name']);
        $city_name = strtoupper($input['city_name']);
        $address = strtoupper($input['address']);
        $other_information = strtoupper($input['other_information']);
        $bank_title = strtoupper($input['bank_title']);
        $iban_number = strtoupper($input['iban_number']);
        $bank_acc_number = strtoupper($input['bank_acc_number']);
        $get_bank_code = DB::select("select * from acc_banks where bank_code='" . $bank_title . "'");
        if ($get_bank_code) {
            $bankname_title = $get_bank_code[0]->bank_title;
        } else {
            $bankname_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_request_to_create_vendor where assign_company='" . $company_code . "'and head_of_vendor_code='" . $head_of_vendor_code . "' and group_of_vendor_code='" . $group_of_vendor_code . "' and vendor_type_code='" . $vendor_type_code . "'and vendor_business_class_code='" . $vendor_business_class_code . "'and vendor_company_name='" . $vendor_company_name . "'and owner_name='" . $owner_name . "'and owner_cnic_number='" . $owner_cnic_number . "'and passport_number='" . $passport_number . "'and ntn_number='" . $ntn_number . "'and ftn_number='" . $ftn_number . "'and gst_number='" . $gst_number . "'and sst_number='" . $sst_number . "'and weboc_registration_number='" . $weboc_registration_number . "'and office_phone_number='" . $office_phone_number . "'and mobile_number='" . $mobile_number . "'and fax_number='" . $fax_number . "'and email_address='" . $email_address . "'and country_name='" . $country_name . "'and province_name='" . $province_name . "'and city_name='" . $city_name . "'and address='" . $address . "'and other_information='" . $other_information . "'and bank_title='" . $bank_title . "'and iban_number='" . $iban_number . "'and bank_acc_number='" . $bank_acc_number . "'");

        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'bankname_title'     => $bankname_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }


    public function checkduplicatedata_forrequesttocreatevendors(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_vendor_code = strtoupper($input['head_of_vendor_code']);
        $group_of_vendor_code = strtoupper($input['group_of_vendor_code']);
        $vendor_type_code = strtoupper($input['vendor_type_code']);
        $vendor_business_class_code = strtoupper($input['vendor_business_class_code']);
        $vendor_company_name = strtoupper($input['vendor_company_name']);
        $owner_name = strtoupper($input['owner_name']);
        $owner_cnic_number = strtoupper($input['owner_cnic_number']);
        $passport_number = strtoupper($input['passport_number']);
        $ntn_number = strtoupper($input['ntn_number']);
        $ftn_number = strtoupper($input['ftn_number']);
        $gst_number = strtoupper($input['gst_number']);
        $sst_number = strtoupper($input['sst_number']);
        $weboc_registration_number = strtoupper($input['weboc_registration_number']);
        $office_phone_number = strtoupper($input['office_phone_number']);
        $mobile_number = strtoupper($input['mobile_number']);
        $fax_number = strtoupper($input['fax_number']);
        $email_address = strtoupper($input['email_address']);
        $country_name = strtoupper($input['country_name']);
        $province_name = strtoupper($input['province_name']);
        $city_name = strtoupper($input['city_name']);
        $address = strtoupper($input['address']);
        $other_information = strtoupper($input['other_information']);
        $bank_title = strtoupper($input['bank_title']);
        $iban_number = strtoupper($input['iban_number']);
        $bank_acc_number = strtoupper($input['bank_acc_number']);
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_request_to_create_vendor where assign_company='" . $company_code . "'and head_of_vendor_code='" . $head_of_vendor_code . "' and group_of_vendor_code='" . $group_of_vendor_code . "' and vendor_type_code='" . $vendor_type_code . "'and vendor_business_class_code='" . $vendor_business_class_code . "'and vendor_company_name='" . $vendor_company_name . "'and owner_name='" . $owner_name . "'and owner_cnic_number='" . $owner_cnic_number . "'and passport_number='" . $passport_number . "'and ntn_number='" . $ntn_number . "'and ftn_number='" . $ftn_number . "'and gst_number='" . $gst_number . "'and sst_number='" . $sst_number . "'and weboc_registration_number='" . $weboc_registration_number . "'and office_phone_number='" . $office_phone_number . "'and mobile_number='" . $mobile_number . "'and fax_number='" . $fax_number . "'and email_address='" . $email_address . "'and country_name='" . $country_name . "'and province_name='" . $province_name . "'and city_name='" . $city_name . "'and address='" . $address . "'and other_information='" . $other_information . "'and bank_title='" . $bank_title . "'and iban_number='" . $iban_number . "'and bank_acc_number='" . $bank_acc_number . "'");

        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }




//CREATE VENDORS & PROFILE


    public function createvendorsandprofileList()
    {
        // dd('Testing');s
        $data_list = DB::table('acc_vendor_profile')
            ->join('acc_companies', 'acc_companies.company_code', '=', 'acc_vendor_profile.assign_company')
            ->where('acc_vendor_profile.status', 'Active')->orderby('acc_vendor_profile.id', 'DESC')->select('acc_vendor_profile.*', 'acc_companies.company_name')->get();
        // dd($data_list);

        $headOfTaxSection = DB::table('acc_head_of_tax_section')->where('status', 'Active')->get();

        return view('accounts.finance.account_vendor.create_vendors_and_profile.list', compact('data_list', 'headOfTaxSection'));
    }

    public function createvendorsandprofileCreate()
    {
        $data_list = DB::table('acc_vendor_profile')->where('status', 'Active')->orderby('id', 'DESC')->get();
        // $content = 'undefined';
        return view('accounts.finance.account_vendor.create_vendors_and_profile.create', compact('data_list'));
    }

    public function createvendorsandprofileStore(Request $request)
    {
        //dd($request);
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_vendor_code' => 'required',
                'group_of_vendor_code' => 'required',
                'vendor_type_code' => 'required',
                'vendor_business_class_code' => 'required',
                'vendor_company_name' => 'required',
                'owner_name' => 'required',
                'sub_gl_acc_code' => 'required',
                'owner_cnic_number' => 'required',
                'ntn_number' => 'required',
                'office_phone_number' => 'required',
                'mobile_number' => 'required',
                'email_address' => 'required|email',
                'country_name' => 'required',
                'province_name' => 'required',
                'city_name' => 'required',
                'address' => 'required',
                'bank_code' => 'required',
                'account_title' => 'required',
                'iban_number' => 'required_without:bank_acc_number', 
                'bank_acc_number' => 'required_without:iban_number',
                'cms_business_type' => 'required',
                'cms_vendor_type' => 'required',
                'tax_flag' => 'required',
                
                
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_vendor_code.required' => 'This Field is Required',
                'group_of_vendor_code.required' => 'This Field is Required',
                'vendor_type_code.required' => 'This Field is Required',
                'vendor_business_class_code.required' => 'This Field is Required',
                'vendor_company_name.required' => 'This Field is Required',
                'owner_name.required' => 'This Field is Required',
                'sub_gl_acc_code.required' => 'This Field is Required',
                'owner_cnic_number.required' => 'Owner CNIC Number is Required',
                'ntn_number.required' => 'NTN Number is Required',
                'office_phone_number.required' => 'Office Phone Number is Required',
                'mobile_number.required' => 'Mobile Number is Required',
                'email_address.required' => 'Email Address is Required',
                'email_address.email' => 'A valid email address is required',
                'country_name.required' => 'Country Name is Required',
                'province_name.required' => 'Province Name is Required',
                'city_name.required' => 'City Name is Required',
                'address.required' => 'Address is Required',
                'bank_code.required' => 'Bank Code is Required',
                'account_title.required' => 'Account Title is Required',
                'iban_number.required_without' => 'Either IBAN Number or Bank Account Number is Required',
                'bank_acc_number.required_without' => 'Either Bank Account Number or IBAN Number is Required',
                'cms_business_type.required' => 'CMS Business Type is Required',
                'cms_vendor_type.required' => 'CMS Vendor Type is Required',
                'tax_flag.required' => 'Tax Flag is Required',
            ]
        );
        
        
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator)->withInput();
        }
        
        
        

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        // CMS CHART OF ACCOUNT START
        $p601_detail_account_id = DB::table('detail_chart_of_accounts')
                ->max('detail_account_id') + 1;
//    dd($data['account_title']);
        DB::table('detail_chart_of_accounts')->insert([
            'sub_account_id' => 40,
            'detail_account_id' => $p601_detail_account_id,
            'detail_account_title' => strtoupper($data['vendor_company_name']),
            'owner_name' => strtoupper($data['owner_name']),
            'cnic' => strtoupper($data['owner_cnic_number']),
            'ntn_no' => strtoupper($data['ntn_number']),
            'ftn_no' => strtoupper($data['ftn_number']),
            'passport_no' => strtoupper($data['passport_number']),
            'vender_account_no' => strtoupper($data['bank_acc_number']),
            'bank_name' => strtoupper($data['bank_title']),
            'phone_no' => strtoupper($data['office_phone_number']),
            'cell_no' => strtoupper($data['mobile_number']),
            'fax_no' => strtoupper($data['fax_number']),
            'email' => strtoupper($data['email_address']),
            'city' => strtoupper($data['city_name']),
            'address' => strtoupper($data['address']),
            'business_type' => strtoupper($data['cms_business_type']),
            'vender_type' => strtoupper($data['cms_vendor_type']),
            'category' => 'PARTIES',
            'account_status' => 'Active',
            'tax_flag' => strtoupper($data['tax_flag'])
        ]);

        // CMS CHART OF ACCOUNT END

        if (!isset($data['status'])) {
            $status = "Inactive";
        } else {
            $status = "Active";
        }

//        dd($request);

        $save_data = CreateVendorsandProfile::create(
            [
                'id' => $p601_detail_account_id,
                'assign_company' => strtoupper($data['assign_company']),
                'head_of_vendor_code' => strtoupper($data['head_of_vendor_code']),
                'group_of_vendor_code' => strtoupper($data['group_of_vendor_code']),
                'vendor_type_code' => strtoupper($data['vendor_type_code']),
                'vendor_business_class_code' => strtoupper($data['vendor_business_class_code']),
                'vendor_company_name' => strtoupper($data['vendor_company_name']),
                'owner_name' => strtoupper($data['owner_name']),
                'owner_cnic_number' => strtoupper($data['owner_cnic_number']),
                'passport_number' => strtoupper($data['passport_number']),
                'account_title' => strtoupper($data['account_title']),
                'ntn_number' => strtoupper($data['ntn_number']),
                'ftn_number' => strtoupper($data['ftn_number']),
                'gst_number' => strtoupper($data['gst_number']),
                'sst_number' => strtoupper($data['sst_number']),
                'weboc_registration_number' => strtoupper($data['weboc_registration_number']),
                'office_phone_number' => strtoupper($data['office_phone_number']),
                'mobile_number' => strtoupper($data['mobile_number']),
                'fax_number' => strtoupper($data['fax_number']),
                'email_address' => strtoupper($data['email_address']),
                'country_name' => strtoupper($data['country_name']),
                'province_name' => strtoupper($data['province_name']),
                'city_name' => strtoupper($data['city_name']),
                'address' => strtoupper($data['address']),
                'other_information' => strtoupper($data['other_information']),
                'bank_title' => strtoupper($data['bank_title']),
                'bank_code' => strtoupper($data['bank_code']),
                'iban_number' => strtoupper($data['iban_number']),
                'bank_acc_number' => strtoupper($data['bank_acc_number']),
                'sub_gl_acc_code' => strtoupper($data['sub_gl_acc_code']),
                'income_code' => strtoupper($data['income_code']),
                'srb_code' => strtoupper($data['srb_code']),
                'status' => $status,
                'created_by' => $userprofile->emp_id
            ]
        );

        return redirect('/acc/vendor/createvendorsandprofile/create')->with('status', 'Record Added Successfully');
    }
    public function createvendorsandprofileEdit(Request $request)
    {
        $input = $request->all();
        // dd($input);
        $data_list = DB::table('acc_vendor_profile')->where('status', 'Active')->orderby('id', 'DESC')->get();
        $id = base64_decode($input['id']);
        $content = DB::table('acc_vendor_profile')->select('*')->where('id', $id)->first();
        $company_name = DB::table('acc_companies')->where('company_code', $content->assign_company)->pluck('company_name')->first();
        $content->company_name = $company_name;
        $headOfTaxSection = DB::table('acc_head_of_tax_section')->where('status', 'Active')->get();
        // dd($headOfTaxSection);
        return view('accounts.finance.account_vendor.create_vendors_and_profile.create', compact('data_list', 'content', 'headOfTaxSection'));
    }

    public function createvendorsandprofileUpdate(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_vendor_code' => 'required',
                'group_of_vendor_code' => 'required',
                'vendor_type_code' => 'required',
                'vendor_business_class_code' => 'required',
                // 'head_of_tax_section_code' => 'required',
                'vendor_company_name' => 'required',
                'owner_name' => 'required',
                'sub_gl_acc_code' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_vendor_code.required' => 'This Field is Required',
                'group_of_vendor_code.required' => 'This Field is Required',
                'vendor_type_code.required' => 'This Field is Required',
                'vendor_business_class_code.required' => 'This Field is Required',
                // 'head_of_tax_section_code.required' => 'This Field is Required',
                'vendor_company_name.required' => 'This Field is Required',
                'owner_name.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');
        
        $edit_data = CreateVendorsandProfile::find($id);
        // dd($edit_data->bank_acc_number);

        $edit_data->assign_company = strtoupper($input['assign_company']);
        $edit_data->head_of_vendor_code = strtoupper($input['head_of_vendor_code']);
        $edit_data->group_of_vendor_code = strtoupper($input['group_of_vendor_code']);
        $edit_data->vendor_type_code = strtoupper($input['vendor_type_code']);
        $edit_data->account_title = strtoupper($input['account_title']);
        $edit_data->vendor_business_class_code = strtoupper($input['vendor_business_class_code']);
        $edit_data->vendor_company_name = strtoupper($input['vendor_company_name']);
        $edit_data->owner_name = strtoupper($input['owner_name']);
        $edit_data->owner_cnic_number = strtoupper($input['owner_cnic_number']);
        $edit_data->passport_number = strtoupper($input['passport_number']);
        $edit_data->ntn_number = strtoupper($input['ntn_number']);
        $edit_data->ftn_number = strtoupper($input['ftn_number']);
        $edit_data->gst_number = strtoupper($input['gst_number']);
        $edit_data->sst_number = strtoupper($input['sst_number']);
        $edit_data->weboc_registration_number = strtoupper($input['weboc_registration_number']);
        $edit_data->office_phone_number = strtoupper($input['office_phone_number']);
        $edit_data->mobile_number = strtoupper($input['mobile_number']);
        $edit_data->fax_number = strtoupper($input['fax_number']);
        $edit_data->email_address = strtoupper($input['email_address']);
        $edit_data->country_name = strtoupper($input['country_name']);
        $edit_data->province_name = strtoupper($input['province_name']);
        $edit_data->city_name = strtoupper($input['city_name']);
        $edit_data->address = strtoupper($input['address']);
        $edit_data->other_information = strtoupper($input['other_information']);
        $edit_data->bank_title = strtoupper($input['bank_title']);
        $edit_data->bank_code = strtoupper($input['bank_code']);
        $edit_data->iban_number = strtoupper($input['iban_number']);
        $edit_data->bank_acc_number = strtoupper($input['bank_acc_number']);
        $edit_data->sub_gl_acc_code = strtoupper($input['sub_gl_acc_code']);
        $edit_data->income_code = strtoupper($input['income_code']);
        $edit_data->srb_code = strtoupper($input['srb_code']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Inactive";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect()->back()->with('success', 'Record Updated Successfully');
    }


    public function getcompanytitlebyid_forcreatevendorsandprofile(Request $request)
    {
        $input = $request->all();
        // dd($input);
        $company_code = strtoupper($input['company_code']);
        $head_of_vendor_code = strtoupper($input['head_of_vendor_code']);
        $group_of_vendor_code = strtoupper($input['group_of_vendor_code']);
        $vendor_type_code = strtoupper($input['vendor_type_code']);
        $vendor_business_class_code = strtoupper($input['vendor_business_class_code']);
        $vendor_company_name = strtoupper($input['vendor_company_name']);
        $owner_name = strtoupper($input['owner_name']);
        $owner_cnic_number = strtoupper($input['owner_cnic_number']);
        $passport_number = strtoupper($input['passport_number']);
        $ntn_number = strtoupper($input['ntn_number']);
        $ftn_number = strtoupper($input['ftn_number']);
        $gst_number = strtoupper($input['gst_number']);
        $sst_number = strtoupper($input['sst_number']);
        $weboc_registration_number = strtoupper($input['weboc_registration_number']);
        $office_phone_number = strtoupper($input['office_phone_number']);
        $mobile_number = strtoupper($input['mobile_number']);
        $fax_number = strtoupper($input['fax_number']);
        $email_address = strtoupper($input['email_address']);
        $country_name = strtoupper($input['country_name']);
        $province_name = strtoupper($input['province_name']);
        $city_name = strtoupper($input['city_name']);
        $address = strtoupper($input['address']);
        $other_information = strtoupper($input['other_information']);
        $bank_title = strtoupper($input['bank_title']);
        $iban_number = strtoupper($input['iban_number']);
        $bank_acc_number = strtoupper($input['bank_acc_number']);
        $sub_gl_acc_code = strtoupper($input['sub_gl_acc_code']);
        $head_of_tax_section_income_code = strtoupper($input['head_of_tax_section_income_code']);
        $head_of_tax_section_sst_code = strtoupper($input['head_of_tax_section_sst_code']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");

        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }

        //GET Head Of Vendor BY COMPANY
        $get_headofvendor_by_companycode = DB::table('acc_head_of_vendor')->select('*')->where(['assign_company' => $company_code, 'status' => 'Active'])->get();
        $headofvendor_dropdown = '';
        $headofvendor_dropdown .= '<option value="">--Select--</option>';
        foreach ($get_headofvendor_by_companycode as $row) {
            $headofvendor_dropdown .= '<option value="' . $row->head_of_vendor_code . '">' . $row->head_of_vendor . ' - (' . $row->head_of_vendor_code . ')</option>';
        }

        //GET Group Of Vendor BY COMPANY
        $get_groupofvendor_by_companycode = DB::table('acc_group_of_vendor')->select('*')->where(['assign_company' => $company_code, 'status' => 'Active'])->get();
        $groupofvendor_dropdown = '';
        $groupofvendor_dropdown .= '<option value="">--Select--</option>';
        foreach ($get_groupofvendor_by_companycode as $row) {
            $groupofvendor_dropdown .= '<option value="' . $row->group_of_vendor_code . '">' . $row->group_of_vendor . ' - (' . $row->group_of_vendor_code . ')</option>';
        }

        //GET Vendor Type BY COMPANY
        $get_vendortype_by_companycode = DB::table('acc_vendor_type')->select('*')->where(['assign_company' => $company_code, 'status' => 'Active'])->get();
        $vendortype_dropdown = '';
        $vendortype_dropdown .= '<option value="">--Select--</option>';
        foreach ($get_vendortype_by_companycode as $row) {
            $vendortype_dropdown .= '<option value="' . $row->vendor_type_code . '">' . $row->vendor_type . ' - (' . $row->vendor_type_code . ')</option>';
        }

        //GET Vendor Business Class Code BY COMPANY
        $get_vendorbusinessclass_by_companycode = DB::table('acc_business_class_of_vendor')->select('*')->where(['assign_company' => $company_code, 'status' => 'Active'])->get();
        $vendorbusinessclass_dropdown = '';
        $vendorbusinessclass_dropdown .= '<option value="">--Select--</option>';
        foreach ($get_vendorbusinessclass_by_companycode as $row) {
            $vendorbusinessclass_dropdown .= '<option value="' . $row->vendor_business_class_code . '">' . $row->vendor_business_class . ' - (' . $row->vendor_business_class_code . ')</option>';
        }

        //GET Country Code BY COMPANY
        $get_countryname_by_companycode = DB::table('acc_company_countries')->select('*')->where(['company_code' => $company_code])->get();
        $countryname_dropdown = '';
        $countryname_dropdown .= '<option value="">--Select--</option>';
        foreach ($get_countryname_by_companycode as $row) {
            $countryname_dropdown .= '<option value="' . $row->country_name . '">' . $row->country_name . ' - (' . $row->country_code . ')</option>';
        }

        //GET Province BY COMPANY
        $get_provincename_by_companycode = DB::table('acc_provinces')->select('*')->where(['company_code' => $company_code, 'status' => 'd'])->get();
        $provincename_dropdown = '';
        $provincename_dropdown .= '<option value="">--Select--</option>';
        foreach ($get_provincename_by_companycode as $row) {
            $provincename_dropdown .= '<option value="' . $row->province_name . '">' . $row->province_name . ' - (' . $row->province_code . ')</option>';
        }

        //GET City Code BY COMPANY
        $get_cityname_by_companycode = DB::table('acc_cities')->select('*')->where(['company_code' => $company_code])->get();
        $cityname_dropdown = '';
        $cityname_dropdown .= '<option value="">--Select--</option>';
        foreach ($get_cityname_by_companycode as $row) {
            $cityname_dropdown .= '<option value="' . $row->city_name . '">' . $row->city_name . ' - (' . $row->city_code . ')</option>';
        }

        //GET Bank Code BY COMPANY
        $get_bankname_by_companycode = DB::table('acc_banks')->select('*')->where(['assign_company' => $company_code, 'status' => 'Active'])->get();
        $bankname_dropdown = '';
        $bankname_dropdown .= '<option value="">--Select--</option>';
        foreach ($get_bankname_by_companycode as $row) {
            $bankname_dropdown .= '<option value="' . $row->bank_code . '">' . $row->bank_title . ' - (' . $row->bank_code . ')</option>';
        }

        //GET Sub GL Acc Code BY COMPANY
        $get_subglacc_by_companycode = DB::table('acc_sub_gl_accounts')
    ->select('*')
    ->where(['company' => $company_code, 'status' => 'Active'])
    ->get();

$subglacc_dropdown = '';
$subglacc_dropdown .= '<option value="">--Select--</option>';

foreach ($get_subglacc_by_companycode as $row) {
    $selected = ($row->sub_gl_acc_code == '250000') ? 'selected' : ''; // Check if the sub_gl_acc_code is 250000
    $subglacc_dropdown .= '<option value="' . $row->sub_gl_acc_code . '" ' . $selected . '>' . $row->sub_gl_acc . ' - (' . $row->sub_gl_acc_code . ')</option>';
}


        //GET Bank Head Office BY Company
        $get_bank_by_companycode = DB::table('acc_banks_head_office')->select('*')->where(['assign_company' => $company_code, 'status' => 'Active'])->get();
        $bank_dropdown = '';
        $bank_dropdown .= '<option value="">--Select--</option>';
        foreach ($get_bank_by_companycode as $row) {
            $bank_dropdown .= '<option value="' . $row->head_office_code . '">' . $row->head_office_title . ' - (' . $row->head_office_code . ')</option>';
        }

        //GET Head Of Tax Section BY Company
        $get_headoftaxsection_companycode = DB::table('acc_head_of_tax_section')->select('*')->where(['assign_company' => $company_code, 'status' => 'Active','type_of_taxation_code' => 'IT01'])->get();
        $headoftaxsection_dropdown = '';
        $headoftaxsection_dropdown .= '<option value="">--Select--</option>';
        foreach ($get_headoftaxsection_companycode as $row) {
            $headoftaxsection_dropdown .= '<option value="' . $row->head_of_tax_section_code . '">' . $row->head_of_tax_section . ' - (' . $row->head_of_tax_section_code . ')</option>';
        }

        //GET Head Of Tax Section BY Company
        $get_headoftaxsectionsst_companycode = DB::table('acc_head_of_tax_section')->select('*')->where(['assign_company' => $company_code, 'status' => 'Active','type_of_taxation_code' => 'SST'])->get();
        $headoftaxsection_sst_dropdown = '';
        $headoftaxsection_sst_dropdown .= '<option value="">--Select--</option>';
        foreach ($get_headoftaxsectionsst_companycode as $row) {
            $headoftaxsection_sst_dropdown .= '<option value="' . $row->head_of_tax_section_code . '">' . $row->head_of_tax_section . ' - (' . $row->head_of_tax_section_code . ')</option>';
        }

        // Check Duplicate
        $check_duplicate = DB::select("select * from acc_vendor_profile where assign_company='" . $company_code . "'and head_of_vendor_code='" . $head_of_vendor_code . "' and group_of_vendor_code='" . $group_of_vendor_code . "' and vendor_type_code='" . $vendor_type_code . "'and vendor_business_class_code='" . $vendor_business_class_code . "'and vendor_company_name='" . $vendor_company_name . "'and owner_name='" . $owner_name . "'and owner_cnic_number='" . $owner_cnic_number . "'and passport_number='" . $passport_number . "'and ntn_number='" . $ntn_number . "'and ftn_number='" . $ftn_number . "'and gst_number='" . $gst_number . "'and sst_number='" . $sst_number . "'and weboc_registration_number='" . $weboc_registration_number . "'and office_phone_number='" . $office_phone_number . "'and mobile_number='" . $mobile_number . "'and fax_number='" . $fax_number . "'and email_address='" . $email_address . "'and country_name='" . $country_name . "'and province_name='" . $province_name . "'and city_name='" . $city_name . "'and address='" . $address . "'and other_information='" . $other_information . "'and bank_title='" . $bank_title . "'and iban_number='" . $iban_number . "'and bank_acc_number='" . $bank_acc_number . "'and sub_gl_acc_code='" . $sub_gl_acc_code . "'and income_code='" . $head_of_tax_section_income_code . "'and srb_code='" . $head_of_tax_section_sst_code . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        // Check Duplicate
        // dd($check_duplicate);

        $output = [
            'response' =>
                [
                    'company_title' => $company_title,
                    //'bank_title' => $bank_title,
                    'headofvendor_dropdown' => $headofvendor_dropdown,
                    'groupofvendor_dropdown' => $groupofvendor_dropdown,
                    'vendortype_dropdown' => $vendortype_dropdown,
                    'vendorbusinessclass_dropdown' => $vendorbusinessclass_dropdown,
                    'countryname_dropdown' => $countryname_dropdown,
                    'provincename_dropdown' => $provincename_dropdown,
                    'cityname_dropdown' => $cityname_dropdown,
                    'bankname_dropdown' => $bankname_dropdown,
                    'subglacc_dropdown' => $subglacc_dropdown,
                    'bank_dropdown' => $bank_dropdown,
                    'headoftaxsection_dropdown' => $headoftaxsection_dropdown,
                    'headoftaxsection_sst_dropdown' => $headoftaxsection_sst_dropdown,
                    'duplicate_error' => $duplicate_error,
                ],
        ];


        return response()->json($output);
    }

    //////

    public function getheadofbank(Request $request)
    {
        $input = $request->all();
        $bankcode = strtoupper($input['bankcode']);

        $get_bank_title = DB::select("select * from acc_banks_head_office where head_office_code='" . $bankcode . "'");
        if ($get_bank_title) {
            $bank_title = $get_bank_title[0]->head_office_title;
        } else {
            $bank_title = "";
        }



        $output = [
            'response' =>
                [
                    'bank_title' => $bank_title,
                ],
        ];
        return response()->json($output);
    }

    public function getheadofvendordata_forcreatevendorsandprofile(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_vendor_code = strtoupper($input['head_of_vendor_code']);
        $group_of_vendor_code = strtoupper($input['group_of_vendor_code']);
        $vendor_type_code = strtoupper($input['vendor_type_code']);
        $vendor_business_class_code = strtoupper($input['vendor_business_class_code']);
        $vendor_company_name = strtoupper($input['vendor_company_name']);
        $owner_name = strtoupper($input['owner_name']);
        $owner_cnic_number = strtoupper($input['owner_cnic_number']);
        $passport_number = strtoupper($input['passport_number']);
        $ntn_number = strtoupper($input['ntn_number']);
        $ftn_number = strtoupper($input['ftn_number']);
        $gst_number = strtoupper($input['gst_number']);
        $sst_number = strtoupper($input['sst_number']);
        $weboc_registration_number = strtoupper($input['weboc_registration_number']);
        $office_phone_number = strtoupper($input['office_phone_number']);
        $mobile_number = strtoupper($input['mobile_number']);
        $fax_number = strtoupper($input['fax_number']);
        $email_address = strtoupper($input['email_address']);
        $country_name = strtoupper($input['country_name']);
        $province_name = strtoupper($input['province_name']);
        $city_name = strtoupper($input['city_name']);
        $address = strtoupper($input['address']);
        $other_information = strtoupper($input['other_information']);
        $bank_title = strtoupper($input['bank_title']);
        $iban_number = strtoupper($input['iban_number']);
        $bank_acc_number = strtoupper($input['bank_acc_number']);
        $sub_gl_acc_code = strtoupper($input['sub_gl_acc_code']);
        $head_of_tax_section_income_code = strtoupper($input['head_of_tax_section_income_code']);
        $head_of_tax_section_sst_code = strtoupper($input['head_of_tax_section_sst_code']);
        $get_headofvendor_code = DB::select("select * from acc_head_of_vendor where head_of_vendor_code='" . $head_of_vendor_code . "'");
        if ($get_headofvendor_code) {
            $headofvendor_title = $get_headofvendor_code[0]->head_of_vendor;
        } else {
            $headofvendor_title = "";
        }

        $check_duplicate = DB::select("select * from acc_vendor_profile where assign_company='" . $company_code . "'and head_of_vendor_code='" . $head_of_vendor_code . "' and group_of_vendor_code='" . $group_of_vendor_code . "' and vendor_type_code='" . $vendor_type_code . "'and vendor_business_class_code='" . $vendor_business_class_code . "'and vendor_company_name='" . $vendor_company_name . "'and owner_name='" . $owner_name . "'and owner_cnic_number='" . $owner_cnic_number . "'and passport_number='" . $passport_number . "'and ntn_number='" . $ntn_number . "'and ftn_number='" . $ftn_number . "'and gst_number='" . $gst_number . "'and sst_number='" . $sst_number . "'and weboc_registration_number='" . $weboc_registration_number . "'and office_phone_number='" . $office_phone_number . "'and mobile_number='" . $mobile_number . "'and fax_number='" . $fax_number . "'and email_address='" . $email_address . "'and country_name='" . $country_name . "'and province_name='" . $province_name . "'and city_name='" . $city_name . "'and address='" . $address . "'and other_information='" . $other_information . "'and bank_title='" . $bank_title . "'and iban_number='" . $iban_number . "'and bank_acc_number='" . $bank_acc_number . "'and sub_gl_acc_code='" . $sub_gl_acc_code . "'and income_code='" . $head_of_tax_section_income_code . "'and srb_code='" . $head_of_tax_section_sst_code . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
                [
                    'headofvendor_title' => $headofvendor_title,
                    'duplicate_error' => $duplicate_error,
                ],
        ];
        return response()->json($output);
    }

    public function getgroupofvendordata_forcreatevendorsandprofile(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_vendor_code = strtoupper($input['head_of_vendor_code']);
        $group_of_vendor_code = strtoupper($input['group_of_vendor_code']);
        $vendor_type_code = strtoupper($input['vendor_type_code']);
        $vendor_business_class_code = strtoupper($input['vendor_business_class_code']);
        $vendor_company_name = strtoupper($input['vendor_company_name']);
        $owner_name = strtoupper($input['owner_name']);
        $owner_cnic_number = strtoupper($input['owner_cnic_number']);
        $passport_number = strtoupper($input['passport_number']);
        $ntn_number = strtoupper($input['ntn_number']);
        $ftn_number = strtoupper($input['ftn_number']);
        $gst_number = strtoupper($input['gst_number']);
        $sst_number = strtoupper($input['sst_number']);
        $weboc_registration_number = strtoupper($input['weboc_registration_number']);
        $office_phone_number = strtoupper($input['office_phone_number']);
        $mobile_number = strtoupper($input['mobile_number']);
        $fax_number = strtoupper($input['fax_number']);
        $email_address = strtoupper($input['email_address']);
        $country_name = strtoupper($input['country_name']);
        $province_name = strtoupper($input['province_name']);
        $city_name = strtoupper($input['city_name']);
        $address = strtoupper($input['address']);
        $other_information = strtoupper($input['other_information']);
        $bank_title = strtoupper($input['bank_title']);
        $iban_number = strtoupper($input['iban_number']);
        $bank_acc_number = strtoupper($input['bank_acc_number']);
        $sub_gl_acc_code = strtoupper($input['sub_gl_acc_code']);
        $head_of_tax_section_income_code = strtoupper($input['head_of_tax_section_income_code']);
        $head_of_tax_section_sst_code = strtoupper($input['head_of_tax_section_sst_code']);

        $get_groupofvendor_code = DB::select("select * from acc_group_of_vendor where group_of_vendor_code='" . $group_of_vendor_code . "'");
        if ($get_groupofvendor_code) {
            $groupofvendor_title = $get_groupofvendor_code[0]->group_of_vendor;
        } else {
            $groupofvendor_title = "";
        }

        $check_duplicate = DB::select("select * from acc_vendor_profile where assign_company='" . $company_code . "'and head_of_vendor_code='" . $head_of_vendor_code . "' and group_of_vendor_code='" . $group_of_vendor_code . "' and vendor_type_code='" . $vendor_type_code . "'and vendor_business_class_code='" . $vendor_business_class_code . "'and vendor_company_name='" . $vendor_company_name . "'and owner_name='" . $owner_name . "'and owner_cnic_number='" . $owner_cnic_number . "'and passport_number='" . $passport_number . "'and ntn_number='" . $ntn_number . "'and ftn_number='" . $ftn_number . "'and gst_number='" . $gst_number . "'and sst_number='" . $sst_number . "'and weboc_registration_number='" . $weboc_registration_number . "'and office_phone_number='" . $office_phone_number . "'and mobile_number='" . $mobile_number . "'and fax_number='" . $fax_number . "'and email_address='" . $email_address . "'and country_name='" . $country_name . "'and province_name='" . $province_name . "'and city_name='" . $city_name . "'and address='" . $address . "'and other_information='" . $other_information . "'and bank_title='" . $bank_title . "'and iban_number='" . $iban_number . "'and bank_acc_number='" . $bank_acc_number . "'and sub_gl_acc_code='" . $sub_gl_acc_code . "'and income_code='" . $head_of_tax_section_income_code . "'and srb_code='" . $head_of_tax_section_sst_code . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
                [
                    'groupofvendor_title' => $groupofvendor_title,
                    'duplicate_error' => $duplicate_error,
                ],
        ];
        return response()->json($output);
    }

    public function getvendortypedata_forcreatevendorsandprofile(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_vendor_code = strtoupper($input['head_of_vendor_code']);
        $group_of_vendor_code = strtoupper($input['group_of_vendor_code']);
        $vendor_type_code = strtoupper($input['vendor_type_code']);
        $vendor_business_class_code = strtoupper($input['vendor_business_class_code']);
        $vendor_company_name = strtoupper($input['vendor_company_name']);
        $owner_name = strtoupper($input['owner_name']);
        $owner_cnic_number = strtoupper($input['owner_cnic_number']);
        $passport_number = strtoupper($input['passport_number']);
        $ntn_number = strtoupper($input['ntn_number']);
        $ftn_number = strtoupper($input['ftn_number']);
        $gst_number = strtoupper($input['gst_number']);
        $sst_number = strtoupper($input['sst_number']);
        $weboc_registration_number = strtoupper($input['weboc_registration_number']);
        $office_phone_number = strtoupper($input['office_phone_number']);
        $mobile_number = strtoupper($input['mobile_number']);
        $fax_number = strtoupper($input['fax_number']);
        $email_address = strtoupper($input['email_address']);
        $country_name = strtoupper($input['country_name']);
        $province_name = strtoupper($input['province_name']);
        $city_name = strtoupper($input['city_name']);
        $address = strtoupper($input['address']);
        $other_information = strtoupper($input['other_information']);
        $bank_title = strtoupper($input['bank_title']);
        $iban_number = strtoupper($input['iban_number']);
        $bank_acc_number = strtoupper($input['bank_acc_number']);
        $sub_gl_acc_code = strtoupper($input['sub_gl_acc_code']);
        $head_of_tax_section_income_code = strtoupper($input['head_of_tax_section_income_code']);
        $head_of_tax_section_sst_code = strtoupper($input['head_of_tax_section_sst_code']);

        $get_vendortype_code = DB::select("select * from acc_vendor_type where vendor_type_code='" . $vendor_type_code . "'");
        if ($get_vendortype_code) {
            $vendortype_title = $get_vendortype_code[0]->vendor_type;
        } else {
            $vendortype_title = "";
        }
        $check_duplicate = DB::select("select * from acc_vendor_profile where assign_company='" . $company_code . "'and head_of_vendor_code='" . $head_of_vendor_code . "' and group_of_vendor_code='" . $group_of_vendor_code . "' and vendor_type_code='" . $vendor_type_code . "'and vendor_business_class_code='" . $vendor_business_class_code . "'and vendor_company_name='" . $vendor_company_name . "'and owner_name='" . $owner_name . "'and owner_cnic_number='" . $owner_cnic_number . "'and passport_number='" . $passport_number . "'and ntn_number='" . $ntn_number . "'and ftn_number='" . $ftn_number . "'and gst_number='" . $gst_number . "'and sst_number='" . $sst_number . "'and weboc_registration_number='" . $weboc_registration_number . "'and office_phone_number='" . $office_phone_number . "'and mobile_number='" . $mobile_number . "'and fax_number='" . $fax_number . "'and email_address='" . $email_address . "'and country_name='" . $country_name . "'and province_name='" . $province_name . "'and city_name='" . $city_name . "'and address='" . $address . "'and other_information='" . $other_information . "'and bank_title='" . $bank_title . "'and iban_number='" . $iban_number . "'and bank_acc_number='" . $bank_acc_number . "'and sub_gl_acc_code='" . $sub_gl_acc_code . "'and income_code='" . $head_of_tax_section_income_code . "'and srb_code='" . $head_of_tax_section_sst_code . "'");


        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
                [
                    'vendortype_title' => $vendortype_title,
                    'duplicate_error' => $duplicate_error,
                ],
        ];
        return response()->json($output);
    }


    public function getvendorbusinessclassdata_forcreatevendorsandprofile(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_vendor_code = strtoupper($input['head_of_vendor_code']);
        $group_of_vendor_code = strtoupper($input['group_of_vendor_code']);
        $vendor_type_code = strtoupper($input['vendor_type_code']);
        $vendor_business_class_code = strtoupper($input['vendor_business_class_code']);
        $vendor_company_name = strtoupper($input['vendor_company_name']);
        $owner_name = strtoupper($input['owner_name']);
        $owner_cnic_number = strtoupper($input['owner_cnic_number']);
        $passport_number = strtoupper($input['passport_number']);
        $ntn_number = strtoupper($input['ntn_number']);
        $ftn_number = strtoupper($input['ftn_number']);
        $gst_number = strtoupper($input['gst_number']);
        $sst_number = strtoupper($input['sst_number']);
        $weboc_registration_number = strtoupper($input['weboc_registration_number']);
        $office_phone_number = strtoupper($input['office_phone_number']);
        $mobile_number = strtoupper($input['mobile_number']);
        $fax_number = strtoupper($input['fax_number']);
        $email_address = strtoupper($input['email_address']);
        $country_name = strtoupper($input['country_name']);
        $province_name = strtoupper($input['province_name']);
        $city_name = strtoupper($input['city_name']);
        $address = strtoupper($input['address']);
        $other_information = strtoupper($input['other_information']);
        $bank_title = strtoupper($input['bank_title']);
        $iban_number = strtoupper($input['iban_number']);
        $bank_acc_number = strtoupper($input['bank_acc_number']);
        $sub_gl_acc_code = strtoupper($input['sub_gl_acc_code']);
        $head_of_tax_section_income_code = strtoupper($input['head_of_tax_section_income_code']);
        $head_of_tax_section_sst_code = strtoupper($input['head_of_tax_section_sst_code']);

        $get_vendorbusiness_code = DB::select("select * from acc_business_class_of_vendor where vendor_business_class_code='" . $vendor_business_class_code . "'");
        if ($get_vendorbusiness_code) {
            $vendorbusinessclass_title = $get_vendorbusiness_code[0]->vendor_business_class;
        } else {
            $vendorbusinessclass_title = "";
        }
        $check_duplicate = DB::select("select * from acc_vendor_profile where assign_company='" . $company_code . "'and head_of_vendor_code='" . $head_of_vendor_code . "' and group_of_vendor_code='" . $group_of_vendor_code . "' and vendor_type_code='" . $vendor_type_code . "'and vendor_business_class_code='" . $vendor_business_class_code . "'and vendor_company_name='" . $vendor_company_name . "'and owner_name='" . $owner_name . "'and owner_cnic_number='" . $owner_cnic_number . "'and passport_number='" . $passport_number . "'and ntn_number='" . $ntn_number . "'and ftn_number='" . $ftn_number . "'and gst_number='" . $gst_number . "'and sst_number='" . $sst_number . "'and weboc_registration_number='" . $weboc_registration_number . "'and office_phone_number='" . $office_phone_number . "'and mobile_number='" . $mobile_number . "'and fax_number='" . $fax_number . "'and email_address='" . $email_address . "'and country_name='" . $country_name . "'and province_name='" . $province_name . "'and city_name='" . $city_name . "'and address='" . $address . "'and other_information='" . $other_information . "'and bank_title='" . $bank_title . "'and iban_number='" . $iban_number . "'and bank_acc_number='" . $bank_acc_number . "'and sub_gl_acc_code='" . $sub_gl_acc_code . "'and income_code='" . $head_of_tax_section_income_code . "'and srb_code='" . $head_of_tax_section_sst_code . "'");

        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
                [
                    'vendorbusinessclass_title' => $vendorbusinessclass_title,
                    'duplicate_error' => $duplicate_error,
                ],
        ];
        return response()->json($output);
    }


    public function getbankdata_forcreatevendorsandprofile(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_vendor_code = strtoupper($input['head_of_vendor_code']);
        $group_of_vendor_code = strtoupper($input['group_of_vendor_code']);
        $vendor_type_code = strtoupper($input['vendor_type_code']);
        $vendor_business_class_code = strtoupper($input['vendor_business_class_code']);
        $vendor_company_name = strtoupper($input['vendor_company_name']);
        $owner_name = strtoupper($input['owner_name']);
        $owner_cnic_number = strtoupper($input['owner_cnic_number']);
        $passport_number = strtoupper($input['passport_number']);
        $ntn_number = strtoupper($input['ntn_number']);
        $ftn_number = strtoupper($input['ftn_number']);
        $gst_number = strtoupper($input['gst_number']);
        $sst_number = strtoupper($input['sst_number']);
        $weboc_registration_number = strtoupper($input['weboc_registration_number']);
        $office_phone_number = strtoupper($input['office_phone_number']);
        $mobile_number = strtoupper($input['mobile_number']);
        $fax_number = strtoupper($input['fax_number']);
        $email_address = strtoupper($input['email_address']);
        $country_name = strtoupper($input['country_name']);
        $province_name = strtoupper($input['province_name']);
        $city_name = strtoupper($input['city_name']);
        $address = strtoupper($input['address']);
        $other_information = strtoupper($input['other_information']);
        $bank_title = strtoupper($input['bank_title']);
        $iban_number = strtoupper($input['iban_number']);
        $bank_acc_number = strtoupper($input['bank_acc_number']);
        $sub_gl_acc_code = strtoupper($input['sub_gl_acc_code']);
        $head_of_tax_section_income_code = strtoupper($input['head_of_tax_section_income_code']);
        $head_of_tax_section_sst_code = strtoupper($input['head_of_tax_section_sst_code']);

        $get_bank_code = DB::select("select * from acc_banks where bank_code='" . $bank_title . "'");
        if ($get_bank_code) {
            $bankname_title = $get_bank_code[0]->bank_title;
        } else {
            $bankname_title = "";
        }
        $check_duplicate = DB::select("select * from acc_vendor_profile where assign_company='" . $company_code . "'and head_of_vendor_code='" . $head_of_vendor_code . "' and group_of_vendor_code='" . $group_of_vendor_code . "' and vendor_type_code='" . $vendor_type_code . "'and vendor_business_class_code='" . $vendor_business_class_code . "'and vendor_company_name='" . $vendor_company_name . "'and owner_name='" . $owner_name . "'and owner_cnic_number='" . $owner_cnic_number . "'and passport_number='" . $passport_number . "'and ntn_number='" . $ntn_number . "'and ftn_number='" . $ftn_number . "'and gst_number='" . $gst_number . "'and sst_number='" . $sst_number . "'and weboc_registration_number='" . $weboc_registration_number . "'and office_phone_number='" . $office_phone_number . "'and mobile_number='" . $mobile_number . "'and fax_number='" . $fax_number . "'and email_address='" . $email_address . "'and country_name='" . $country_name . "'and province_name='" . $province_name . "'and city_name='" . $city_name . "'and address='" . $address . "'and other_information='" . $other_information . "'and bank_title='" . $bank_title . "'and iban_number='" . $iban_number . "'and bank_acc_number='" . $bank_acc_number . "'and sub_gl_acc_code='" . $sub_gl_acc_code . "'and income_code='" . $head_of_tax_section_income_code . "'and srb_code='" . $head_of_tax_section_sst_code . "'");


        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
                [
                    'bankname_title' => $bankname_title,
                    'duplicate_error' => $duplicate_error,
                ],
        ];
        return response()->json($output);
    }

    public function getsubglaccdata_forcreatevendorsandprofile(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_vendor_code = strtoupper($input['head_of_vendor_code']);
        $group_of_vendor_code = strtoupper($input['group_of_vendor_code']);
        $vendor_type_code = strtoupper($input['vendor_type_code']);
        $vendor_business_class_code = strtoupper($input['vendor_business_class_code']);
        $vendor_company_name = strtoupper($input['vendor_company_name']);
        $owner_name = strtoupper($input['owner_name']);
        $owner_cnic_number = strtoupper($input['owner_cnic_number']);
        $passport_number = strtoupper($input['passport_number']);
        $ntn_number = strtoupper($input['ntn_number']);
        $ftn_number = strtoupper($input['ftn_number']);
        $gst_number = strtoupper($input['gst_number']);
        $sst_number = strtoupper($input['sst_number']);
        $weboc_registration_number = strtoupper($input['weboc_registration_number']);
        $office_phone_number = strtoupper($input['office_phone_number']);
        $mobile_number = strtoupper($input['mobile_number']);
        $fax_number = strtoupper($input['fax_number']);
        $email_address = strtoupper($input['email_address']);
        $country_name = strtoupper($input['country_name']);
        $province_name = strtoupper($input['province_name']);
        $city_name = strtoupper($input['city_name']);
        $address = strtoupper($input['address']);
        $other_information = strtoupper($input['other_information']);
        $bank_title = strtoupper($input['bank_title']);
        $iban_number = strtoupper($input['iban_number']);
        $bank_acc_number = strtoupper($input['bank_acc_number']);
        $sub_gl_acc_code = strtoupper($input['sub_gl_acc_code']);
        $head_of_tax_section_income_code = strtoupper($input['head_of_tax_section_income_code']);
        $head_of_tax_section_sst_code = strtoupper($input['head_of_tax_section_sst_code']);

        $get_subglacc_code = DB::select("select * from acc_sub_gl_accounts where sub_gl_acc_code='" . $sub_gl_acc_code . "'");
        if ($get_subglacc_code) {
            $sub_gl_acc_code_title = $get_subglacc_code[0]->sub_gl_acc;
        } else {
            $sub_gl_acc_code_title = "";
        }
        $check_duplicate = DB::select("select * from acc_vendor_profile where assign_company='" . $company_code . "'and head_of_vendor_code='" . $head_of_vendor_code . "' and group_of_vendor_code='" . $group_of_vendor_code . "' and vendor_type_code='" . $vendor_type_code . "'and vendor_business_class_code='" . $vendor_business_class_code . "'and vendor_company_name='" . $vendor_company_name . "'and owner_name='" . $owner_name . "'and owner_cnic_number='" . $owner_cnic_number . "'and passport_number='" . $passport_number . "'and ntn_number='" . $ntn_number . "'and ftn_number='" . $ftn_number . "'and gst_number='" . $gst_number . "'and sst_number='" . $sst_number . "'and weboc_registration_number='" . $weboc_registration_number . "'and office_phone_number='" . $office_phone_number . "'and mobile_number='" . $mobile_number . "'and fax_number='" . $fax_number . "'and email_address='" . $email_address . "'and country_name='" . $country_name . "'and province_name='" . $province_name . "'and city_name='" . $city_name . "'and address='" . $address . "'and other_information='" . $other_information . "'and bank_title='" . $bank_title . "'and iban_number='" . $iban_number . "'and bank_acc_number='" . $bank_acc_number . "'and sub_gl_acc_code='" . $sub_gl_acc_code . "'and income_code='" . $head_of_tax_section_income_code . "'and srb_code='" . $head_of_tax_section_sst_code . "'");


        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
                [
                    'sub_gl_acc_code_title' => $sub_gl_acc_code_title,
                    'duplicate_error' => $duplicate_error,
                ],
        ];
        return response()->json($output);
    }

    public function checkduplicatedata_forcreatevendorsandprofile(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_vendor_code = strtoupper($input['head_of_vendor_code']);
        $group_of_vendor_code = strtoupper($input['group_of_vendor_code']);
        $vendor_type_code = strtoupper($input['vendor_type_code']);
        $vendor_business_class_code = strtoupper($input['vendor_business_class_code']);
        $vendor_company_name = strtoupper($input['vendor_company_name']);
        $owner_name = strtoupper($input['owner_name']);
        $owner_cnic_number = strtoupper($input['owner_cnic_number']);
        $passport_number = strtoupper($input['passport_number']);
        $ntn_number = strtoupper($input['ntn_number']);
        $ftn_number = strtoupper($input['ftn_number']);
        $gst_number = strtoupper($input['gst_number']);
        $sst_number = strtoupper($input['sst_number']);
        $weboc_registration_number = strtoupper($input['weboc_registration_number']);
        $office_phone_number = strtoupper($input['office_phone_number']);
        $mobile_number = strtoupper($input['mobile_number']);
        $fax_number = strtoupper($input['fax_number']);
        $email_address = strtoupper($input['email_address']);
        $country_name = strtoupper($input['country_name']);
        $province_name = strtoupper($input['province_name']);
        $city_name = strtoupper($input['city_name']);
        $address = strtoupper($input['address']);
        $other_information = strtoupper($input['other_information']);
        $bank_title = strtoupper($input['bank_title']);
        $iban_number = strtoupper($input['iban_number']);
        $bank_acc_number = strtoupper($input['bank_acc_number']);
        $sub_gl_acc_code = strtoupper($input['sub_gl_acc_code']);
        $head_of_tax_section_income_code = strtoupper($input['head_of_tax_section_income_code']);
        $head_of_tax_section_sst_code = strtoupper($input['head_of_tax_section_sst_code']);

        $check_duplicate = DB::select("select * from acc_vendor_profile where assign_company='" . $company_code . "'and head_of_vendor_code='" . $head_of_vendor_code . "' and group_of_vendor_code='" . $group_of_vendor_code . "' and vendor_type_code='" . $vendor_type_code . "'and vendor_business_class_code='" . $vendor_business_class_code . "'and vendor_company_name='" . $vendor_company_name . "'and owner_name='" . $owner_name . "'and owner_cnic_number='" . $owner_cnic_number . "'and passport_number='" . $passport_number . "'and ntn_number='" . $ntn_number . "'and ftn_number='" . $ftn_number . "'and gst_number='" . $gst_number . "'and sst_number='" . $sst_number . "'and weboc_registration_number='" . $weboc_registration_number . "'and office_phone_number='" . $office_phone_number . "'and mobile_number='" . $mobile_number . "'and fax_number='" . $fax_number . "'and email_address='" . $email_address . "'and country_name='" . $country_name . "'and province_name='" . $province_name . "'and city_name='" . $city_name . "'and address='" . $address . "'and other_information='" . $other_information . "'and bank_title='" . $bank_title . "'and iban_number='" . $iban_number . "'and bank_acc_number='" . $bank_acc_number . "'and sub_gl_acc_code='" . $sub_gl_acc_code . "'and income_code='" . $head_of_tax_section_income_code . "'and srb_code='" . $head_of_tax_section_sst_code . "'");

        if ($check_duplicate) {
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



    public function vendor_account_statement_report_ajax(Request $request)

    {
    //    dd($request->all());
       $rules = [
        'from_date' => 'required',
        'to_date' => 'required',
        'vendor_profile_code' => 'required',
        'comp_code' => 'required'
    ];

    $messages = [
        'from_date.required' => 'The from date is required.',
        'to_date.required' => 'The to date is required.',
        'vendor_profile_code.required' => 'The vendor is required.',
        'comp_code.required' => 'The company is required.',
      
    ];
    //  dd($request->all());
    $validator = Validator::make($request->all(), $rules, $messages);
    $from_date = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->from_date)));
    $to_date = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->to_date)));
    if ($validator->fails()) {

        return response()->json([
            'status' => false,
            'message' => $validator->errors()->first()
        ]);
    }

//    dd(1);
    $db_query = DB::table('drcr_transactions')
    // ->select('')
    ->where('detail_account_id',$request->vendor_profile_code)
    ->whereBetween('transaction_date', [$from_date, $to_date]);

    if(isset($request->faculty_id))
    {
        // dd($request->faculty_id);
        $db_query->where('faculty_id',$request->faculty_id);
    }
    if(isset($request->department_id))
    {
        $db_query->where('department_id',$request->department_id);
    } 
     if(isset($request->project_id))
    {
        $db_query->where('project_id',$request->project_id);
    }   
    
    $db_query->orderBy('drcr_transactions.transaction_date','asc');

    // dd($db_query->get()) ;


    return response()->json([
        'status' => true,
             'array' => $db_query->get(),
             'count' => count($db_query->get()),
             'r_vendor_profile_code' => $request->vendor_profile_code,
            'r_project_id' => $request->project_id,
            'r_faculty_id' => $request->faculty_id,
            'r_institute_id' => $request->vendor_profile_code,
            'r_department_id' => $request->department_id,
            'from_date' => $from_date,
            'to_date' => $to_date
    ]);



    }



    // **Reports**

    public function vendor_account_statement_report(Request $request)
    {
        // $data=DB::table('student_course_registeration')->where('student_id','820-2019')
        // ->whereDate('trans_date','2023-09-18')
        // ->get();
        // dd($data);
         
        $gl_report_data_list = [];
        $r_comp_code = null;
        $vendor_profile_code = null;
        $r_vendor_profile_code = null;
        $r_project_id = null;
        $r_faculty_id = null;
        $r_institute_id = null;
        $r_department_id = null;
        $from_date = null;
        $to_date = null;

        if (isset($request->submitbtn)) {



            // dd($old_gl_ids);
            // GET SUB GL ACC OLD IDS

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

            // GET FACULTIES OLD IDS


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


            $placeholders = implode(',', $department_old_ids);


            // GET Department OLD IDS

            $from_date = date('Y-m-d', strtotime($request->from_date));
            $to_date = date('Y-m-d', strtotime($request->to_date));
            $r_comp_code = $request->comp_code;
            $r_vendor_profile_code = $request->vendor_profile_code;
            $r_project_id = $request->project_id;
            $r_faculty_id = $request->faculty_id;
            $r_institute_id = $request->institute_id;
            $r_department_id = $request->department_id;
            // (select project from projects where project_id = a.project_id) project,
            // and (FACULTY_id=:p700_FACULTY_id or nvl(:p700_FACULTY_id,0)=0)
            $gl_report_data_list = DB::select("select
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
        --(select  GENERAL_REMARKS from  student_bank_voucher_detail sbvd where  sbvd.VOUCHER_NO = drcr_transactions.ISSUED_VOUCHER_NO ) GENERAL_REMARKS,
        (case when (nvl(sum(dr),0)-nvl(sum(cr),0) > 0) then nvl(sum(dr),0)-nvl(sum(cr),0) else 0 end) as Dr
        ,(case when (nvl(sum(dr),0)-nvl(sum(cr),0) < 0) then (nvl(sum(dr),0)-nvl(sum(cr),0))* (-1) else 0 end) as Cr
        --,to_number(null) as Dr
        --,to_number(null) as Cr
        ,null as student_id,
        nvl(sum(dr),0)-nvl(sum(cr),0) as balance
        from drcr_transactions a ,  char_of_accounts_vl coa
        where
        (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('" . implode(',', $old_project_ids) . "',0)=0) and
         (a.detail_account_id='" . $r_vendor_profile_code . "' or nvl('" . $r_vendor_profile_code . "',0)=0)
        and TRUNC(transaction_date)<'" . $from_date . "'
       and (faculty_id in ('" . implode(',', $old_faculty_ids) . "') or nvl('" . implode(',', $old_faculty_ids) . "',0)=0)
        " . (!empty($placeholders) ? " AND (department_id IN (" . $placeholders . "))" : "") . "
        and     a.DETAIL_ACCOUNT_ID = coa.DETAIL_ACCOUNT_ID
        and     coa.OPENING_FLAG = 'Y'
        --and :P700_WITHOUT_OPENING='N'
        having nvl(sum(dr),0)-nvl(sum(cr),0)<>0
        union all
        select transaction_date,transaction_id,detail_narration,voucher_type,project_id,ledger_type,
        (select project from projects where project_id = drcr_transactions.project_id) project,
        (select faculty from faculties where faculty_id = drcr_transactions.faculty_id) faculty,
        --(SELECT DISTINCT PAY_TO FROM TRANSACTIONS_DETAIL TD WHERE TRANSACTION_ID =drcr_transactions.transaction_id AND
        --DETAIL_ACCOUNT_ID = drcr_transactions.DETAIL_ACCOUNT_ID) pay_to,
        (select max(voucher_type_sno) from transactions where transaction_id=drcr_transactions.transaction_id),cheque_no,
        --(select  se.STUDENT_NAME from students_enrollment se  where   se.STUDENT_ID = drcr_transactions.STUDENT_ID)Student_name,
        (select  max(GENERAL_REMARKS) from  student_bank_voucher_detail sbvd where  sbvd.VOUCHER_NO = drcr_transactions.ISSUED_VOUCHER_NO ) GENERAL_REMARKS
        ,dr,cr,
        --(select student_id from transactions where transaction_id=drcr_transactions.transaction_id) as student_id,
        trans_student_id as student_id,
        nvl((select nvl(sum(dr),0)-nvl(sum(cr),0) as balance
        from drcr_transactions ab ,  char_of_accounts_vl coab
        where
        (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('" . implode(',', $old_project_ids) . "',0)=0) and
        (ab.detail_account_id='" . $r_vendor_profile_code . "' or nvl('" . $r_vendor_profile_code . "',0)=0)
        and TRUNC(transaction_date)<'" . $from_date . "'
       and (faculty_id in ('" . implode(',', $old_faculty_ids) . "') or nvl('" . implode(',', $old_faculty_ids) . "',0)=0)
       " . (!empty($placeholders) ? " AND (department_id IN (" . $placeholders . "))" : "") . "
        and     ab.DETAIL_ACCOUNT_ID = coab.DETAIL_ACCOUNT_ID
        and     coab.OPENING_FLAG = 'Y'
        --and :P700_WITHOUT_OPENING='N'
        ),0)
        +
        sum(nvl(dr,0)-nvl(cr,0))
        over (partition by 1 order by transaction_Date,transaction_id,voucher_type,detail_narration,dr,cr,rownum)
        as balance
        from drcr_transactions
        where
        (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('" . implode(',', $old_project_ids) . "',0)=0) and
        (detail_account_id='" . $r_vendor_profile_code . "' or nvl('" . $r_vendor_profile_code . "',0)=0)
        and TRUNC(transaction_date) between '" . $from_date . "' and '" . $to_date . "'
        and (faculty_id in ('" . implode(',', $old_faculty_ids) . "') or nvl('" . implode(',', $old_faculty_ids) . "',0)=0)
        " . (!empty($placeholders) ? " AND (department_id IN (" . $placeholders . "))" : "") . "
        order by  transaction_date,transaction_id,voucher_type,detail_narration,dr,cr");

            // dd($gl_report_data_list,$old_gl_ids);
            //
            // $builder = DB::table('table_name');
            // if (!empty($request->name)) {
            //     $builder->where('name', '=', $request->name);
            // }

            // if (!empty($request->f_name)) {
            //     $builder->where('f_name', '=', $request->f_name);
            // }

            // $gl_data_list = $builder->orderBy('id')->get();
            //
        }
        return view('accounts.finance.account_vendor.reports.vendor_account_statement_report', compact(
            'gl_report_data_list',
            'r_comp_code',
            'r_vendor_profile_code',
            'r_project_id',
            'r_faculty_id',
            'r_institute_id',
            'r_department_id',
            'from_date',
            'to_date'
        ));
    }

    public function vendor_account_statement_report_pdf(Request $request)
    {
    //    dd($request->all());
        $from_date = date('Y-m-d', strtotime($request->pdf_report_from_date));
        $to_date = date('Y-m-d', strtotime($request->pdf_report_to_date));
        // $r_comp_code=$request->comp_code;
        $r_vendor_profile_code = $request->pdf_report_r_vendor_profile_code;
        $r_project_id = $request->pdf_report_project_id;
        $r_faculty_id = $request->pdf_report_faculty_id;
        $r_institute_id = $request->pdf_report_institute_id;
        $r_department_id = $request->pdf_report_department_id;
        // dd($r_project_id );
        $from_date = date('Y-m-d H:i:s', strtotime(str_replace('/', '-',  $from_date)));
        $to_date = date('Y-m-d H:i:s', strtotime(str_replace('/', '-',   $to_date)));
    
        // dd($from_date);
        // dd( $to_date );
        $get_project_old_ids = DB::table('acc_operating_units')->where('project_code', $request->pdf_report_project_id)->first();

        $db_query = DB::table('drcr_transactions')
        // ->select('')
        // ->leftJoin('acc_vendor_profile','acc_vendor_profile.id','=','drcr_transactions.detail_account_id')
        // ->leftJoin('acc_vendor_profile','acc_vendor_profile.id','=','drcr_transactions.detail_account_id')


        ->where('detail_account_id',$request->pdf_report_r_vendor_profile_code)
        ->whereBetween('transaction_date', [$from_date, $to_date]);
    
        if(isset($request->pdf_report_faculty_id))
        {
            // dd($request->faculty_id);

            $db_query->where('drcr_transactions.faculty_id',$request->pdf_report_faculty_id);
        }
        if(isset($request->pdf_report_department_id))
        {

            $db_query->where('drcr_transactions.department_id',$request->pdf_report_department_id);
        } 
         if(isset($request->pdf_report_project_id))
        {
            // dd(1);

            $db_query->where('drcr_transactions.project_id',$request->pdf_report_project_id);
        }   

        $db_query->distinct();
        $db_query->orderBy('drcr_transactions.transaction_date','asc');

  $data =[
    'query' => $db_query->get(),
    'vendor_name' => DB::table('acc_vendor_profile')->where('id',$request->pdf_report_r_vendor_profile_code)->pluck('vendor_company_name')->first(),
    'from_date' =>  $from_date,
    'to_date' => $to_date
    
  ];
  
//   dd($db_query->get());
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.templates.vendor_statement_pdf', $data)->setPaper('a4', 'landscape');

        return $pdf->stream('vendor_statement.pdf');

        // (select project from projects where project_id = a.project_id) project,
        // and (FACULTY_id=:p700_FACULTY_id or nvl(:p700_FACULTY_id,0)=0)
//         $data_list = DB::select("select
//         to_date('" . $from_date . "')-1 as transaction_date
//         ,0 as transaction_id,
//         'Opening' as Detail_narration,
//     'OP' as voucher_type,
//     null as ledger_type,
//     null as project,
//     null as faculty,
//     null as project_id,
//     --null as pay_to,
//     null as voucher_no,
//     null as cheque_no,
//     --null Student_name,
//     '' GENERAL_REMARKS,
//     --(select STUDENT_NAME from students_enrollment where   STUDENT_ID = a.STUDENT_ID) Student_name,
//     --(select  GENERAL_REMARKS from  student_bank_voucher_detail sbvd where  sbvd.VOUCHER_NO = drcr_transactions.ISSUED_VOUCHER_NO ) GENERAL_REMARKS,
//     (case when (nvl(sum(dr),0)-nvl(sum(cr),0) > 0) then nvl(sum(dr),0)-nvl(sum(cr),0) else 0 end) as dr
//     ,(case when (nvl(sum(dr),0)-nvl(sum(cr),0) < 0) then (nvl(sum(dr),0)-nvl(sum(cr),0))* (-1) else 0 end) as cr
//     --,to_number(null) as Dr
//     --,to_number(null) as Cr
//     ,null as student_id,
//     nvl(sum(dr),0)-nvl(sum(cr),0) as balance
//     from drcr_transactions a ,  char_of_accounts_vl coa
//     where
//     (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0) and
//      (a.detail_account_id='" . $r_vendor_profile_code . "' or nvl('" . $r_vendor_profile_code . "',0)=0)
//     and TRUNC(transaction_date)<'" . $from_date . "'
//    and (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
//    and (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
//     and     a.DETAIL_ACCOUNT_ID = coa.DETAIL_ACCOUNT_ID
//     and     coa.OPENING_FLAG = 'Y'
//     --and :P700_WITHOUT_OPENING='N'
//     having nvl(sum(dr),0)-nvl(sum(cr),0)<>0
//     union all
//     select transaction_date,transaction_id,detail_narration,voucher_type,project_id,ledger_type,
//     (select project from projects where project_id = drcr_transactions.project_id) project,
//     (select faculty from faculties where faculty_id = drcr_transactions.faculty_id) faculty,
//     --(SELECT DISTINCT PAY_TO FROM TRANSACTIONS_DETAIL TD WHERE TRANSACTION_ID =drcr_transactions.transaction_id AND
//     --DETAIL_ACCOUNT_ID = drcr_transactions.DETAIL_ACCOUNT_ID) pay_to,
//     (select max(voucher_type_sno) from transactions where transaction_id=drcr_transactions.transaction_id),cheque_no,
//     --(select  se.STUDENT_NAME from students_enrollment se  where   se.STUDENT_ID = drcr_transactions.STUDENT_ID)Student_name,
//     (select  max(GENERAL_REMARKS) from  student_bank_voucher_detail sbvd where  sbvd.VOUCHER_NO = drcr_transactions.ISSUED_VOUCHER_NO ) GENERAL_REMARKS
//     ,dr,cr,
//     --(select student_id from transactions where transaction_id=drcr_transactions.transaction_id) as student_id,
//     trans_student_id as student_id,
//     nvl((select nvl(sum(dr),0)-nvl(sum(cr),0) as balance
//     from drcr_transactions ab ,  char_of_accounts_vl coab
//     where
//     (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0) and
//     (ab.detail_account_id='" . $r_vendor_profile_code . "' or nvl('" . $r_vendor_profile_code . "',0)=0)
//     and TRUNC(transaction_date)<'" . $from_date . "'
//    and (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
//    and (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
//     and     ab.DETAIL_ACCOUNT_ID = coab.DETAIL_ACCOUNT_ID
//     and     coab.OPENING_FLAG = 'Y'
//     --and :P700_WITHOUT_OPENING='N'
//     ),0)
//     +
//     sum(nvl(dr,0)-nvl(cr,0))
//     over (partition by 1 order by transaction_Date,transaction_id,voucher_type,detail_narration,dr,cr,rownum)
//     as balance
//     from drcr_transactions
//     where
//     (project_id='" . $r_project_id . "' or nvl('" . $r_project_id . "',0)=0) and
//     (detail_account_id='" . $r_vendor_profile_code . "' or nvl('" . $r_vendor_profile_code . "',0)=0)
//     and TRUNC(transaction_date) between '" . $from_date . "' and '" . $to_date . "'
//     and (faculty_id='" . $r_faculty_id . "' or nvl('" . $r_faculty_id . "',0)=0)
//     and (department_id='" . $r_department_id . "' or nvl('" . $r_department_id . "',0)=0)
//     order by  transaction_date,transaction_id,voucher_type,detail_narration,dr,cr");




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
            PDF::Text(109, 20, "VENDOR ACCOUNT STATEMENT");
            PDF::line(109, 26, 180, 26);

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
        PDF::SetTitle('Vendor Account Statement Report');
        PDF::SetSubject('Vendor Account Statement Report');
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
        PDF::Output('Vendor-Account-Statement-Report' . $from_date . 'To' . $to_date . '.pdf', 'I');
        // Trial

    }


    public function vendor_balance_report(Request $request)
    {
        // $data=DB::table('student_course_registeration')->where('student_id','820-2019')
        // ->whereDate('trans_date','2023-09-18')
        // ->get();
        // dd($data);
        $vendor_report_data_list = [];
        $r_comp_code = null;
        $vendor_profile_code = null;
        // $r_vendor_profile_code = null;
        $r_project_id = null;
        $r_faculty_id = null;
        $r_institute_id = null;
        $r_department_id = null;
        $from_date = null;
        $to_date = null;
        if (isset($request->submitbtn)) {
            // dd($old_gl_ids);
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

            // GET FACULTIES OLD IDS


            // GET Project OLD IDS
            $get_project_old_ids = DB::table('acc_operating_units')->where('project_code', $request->project_id)->first();
            $old_project_ids = [];
            if ($get_project_old_ids) {
                $old_project_ids[] = $get_project_old_ids->old_project_id;
            }

            // dd($old_project_ids);
            // GET Project OLD IDS

            // GET Department OLD IDS
            //    $get_department_old_ids = DB::table('acc_department')->where('department_code', $request->department_id)->first();
            //    $department_old_ids = [];
            //    if ($get_department_old_ids) {
            //        for ($i = 1; $i <= 9; $i++) {
            //            $column_name = "old_departments_id" . $i;
            //            if ($get_department_old_ids->$column_name) {
            //                $department_old_ids[] = $get_department_old_ids->$column_name;
            //            }
            //        }
            //    }
            //    $placeholders = implode(',', $department_old_ids);


            // GET Department OLD IDS

            $from_date = date('Y-m-d', strtotime($request->from_date));
            $to_date = date('Y-m-d', strtotime($request->to_date));
            $r_comp_code = $request->comp_code;
            // $r_vendor_profile_code=$request->vendor_profile_code;
            $r_project_id = $request->project_id;
            $r_faculty_id = $request->faculty_id;
            $r_institute_id = $request->institute_id;
            $r_department_id = $request->department_id;

            //     $vendor_report_data_list=DB::select("SELECT
            //     a.detail_account_id as vendor_code,
            //     acc_vendor_profile.vendor_company_name as account,
            // COALESCE((SELECT SUM(dr)
            //  FROM drcr_transactions
            //  WHERE detail_account_id = a.detail_account_id
            //  AND (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('".implode(',', $old_project_ids)."',0)=0)
            //  AND (faculty_id in ('" . implode(',', $old_faculty_ids) . "') or nvl('".implode(',', $old_faculty_ids)."',0)=0)
            // AND TRUNC(transaction_date) between '".$from_date."' and '".$to_date."'), 0) as dr,
            //     COALESCE((SELECT SUM(cr)
            //      FROM drcr_transactions
            //      WHERE detail_account_id = a.detail_account_id
            //      AND (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('".implode(',', $old_project_ids)."',0)=0)
            //      AND (faculty_id in ('" . implode(',', $old_faculty_ids) . "') or nvl('".implode(',', $old_faculty_ids)."',0)=0)
            //        AND TRUNC(transaction_date) between '".$from_date."' and '".$to_date."'), 0) as cr
            // FROM drcr_transactions a
            // JOIN acc_vendor_profile ON a.detail_account_id = acc_vendor_profile.id
            // WHERE acc_vendor_profile.status = 'Active'
            // AND (a.project_id in ('" . implode(',', $old_project_ids) . "') or nvl('".implode(',', $old_project_ids)."',0)=0)
            // GROUP BY a.detail_account_id, acc_vendor_profile.vendor_company_name
            // order by detail_account_id asc");
            // $vendor_report_data_list=DB::select("SELECT a.id as vendor_code,a.vendor_company_name as account,
            // COALESCE((SELECT SUM(dr)
            //      FROM drcr_transactions
            //      WHERE detail_account_id = b.detail_account_id
            //      AND (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('".implode(',', $old_project_ids)."',0)=0)
            //      AND (faculty_id in ('" . implode(',', $old_faculty_ids) . "') or nvl('".implode(',', $old_faculty_ids)."',0)=0)
            //     AND TRUNC(transaction_date) between '".$from_date."' and '".$to_date."'), 0) as dr
            // FROM acc_vendor_profile a
            // JOIN drcr_transactions b ON b.detail_account_id = a.id
            // WHERE a.status = 'Active'
            // GROUP BY a.id,a.vendor_company_name
            // order by a.id asc");

            $vendor_report_data_list = DB::select("SELECT
    a.detail_account_id,
    (SELECT SUM(dr)
     FROM transactions_drcr_ums
     WHERE detail_account_id = a.detail_account_id
     AND (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('" . implode(',', $old_project_ids) . "',0)=0)
      AND (faculty_id in ('" . implode(',', $old_faculty_ids) . "') or nvl('" . implode(',', $old_faculty_ids) . "',0)=0)
       AND TRUNC(transaction_date) between '" . $from_date . "' and '" . $to_date . "') as dr,
    (SELECT SUM(cr)
     FROM transactions_drcr_ums
     WHERE detail_account_id = a.detail_account_id
     AND (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('" . implode(',', $old_project_ids) . "',0)=0)
     AND (faculty_id in ('" . implode(',', $old_faculty_ids) . "') or nvl('" . implode(',', $old_faculty_ids) . "',0)=0)
       AND TRUNC(transaction_date) between '" . $from_date . "' and '" . $to_date . "') as cr
FROM transactions_drcr_ums a where a.detail_account_id in (select id from acc_vendor_profile)
GROUP BY a.detail_account_id");

            // dd($vendor_report_data_list);

            // AND (a.project_id in ('" . implode(',', $old_project_ids) . "') or nvl('".implode(',', $old_project_ids)."',0)=0)

            // AND (a.faculty_id in ('" . implode(',', $old_faculty_ids) . "') or nvl('".implode(',', $old_faculty_ids)."',0)=0)


        } elseif (isset($request->submitpdfbtn)) {
            $this->vendor_balance_report_pdf($request);
        } else {
        }
        return view('accounts.finance.account_vendor.reports.vendor_balance_report', compact(
            'vendor_report_data_list',
            'r_comp_code',
            'r_project_id',
            'r_faculty_id',
            'r_institute_id',
            'r_department_id',
            'from_date',
            'to_date'
        ));
    }


    public function vendor_balance_report_pdf(Request $request)
    {
        // dd($request);
        $from_date = date('Y-m-d', strtotime($request->from_date));
        $to_date = date('Y-m-d', strtotime($request->to_date));
        // $r_project_id=$request->pdf_report_project_id;
        // $r_faculty_id=$request->pdf_report_faculty_id;
        // $r_institute_id=$request->pdf_report_institute_id;
        // $r_department_id=$request->pdf_report_department_id;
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

        // GET FACULTIES OLD IDS


        // GET Project OLD IDS
        $get_project_old_ids = DB::table('acc_operating_units')->where('project_code', $request->project_id)->first();
        $old_project_ids = [];
        if ($get_project_old_ids) {
            $old_project_ids[] = $get_project_old_ids->old_project_id;
        }

        // dd($old_project_ids);
        // GET Project OLD IDS

        $vendor_report_data_list = DB::select("SELECT
  a.detail_account_id,
  (SELECT SUM(dr)
   FROM transactions_drcr_ums
   WHERE detail_account_id = a.detail_account_id
   AND (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('" . implode(',', $old_project_ids) . "',0)=0)
    AND (faculty_id in ('" . implode(',', $old_faculty_ids) . "') or nvl('" . implode(',', $old_faculty_ids) . "',0)=0)
     AND TRUNC(transaction_date) between '" . $from_date . "' and '" . $to_date . "') as dr,
  (SELECT SUM(cr)
   FROM transactions_drcr_ums
   WHERE detail_account_id = a.detail_account_id
   AND (project_id in ('" . implode(',', $old_project_ids) . "') or nvl('" . implode(',', $old_project_ids) . "',0)=0)
   AND (faculty_id in ('" . implode(',', $old_faculty_ids) . "') or nvl('" . implode(',', $old_faculty_ids) . "',0)=0)
     AND TRUNC(transaction_date) between '" . $from_date . "' and '" . $to_date . "') as cr
FROM transactions_drcr_ums a where a.detail_account_id in (select id from acc_vendor_profile)
GROUP BY a.detail_account_id");

        // dd($data_list);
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
            $userutl = url("/public/assets/images/payslip-logo.jpg");
            PDF::Image($userutl, 85, 0, 25, 25, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
            PDF::SetXY(0, 0);

            PDF::SetFont('times', '', 18);
            PDF::Text(109, 6, $project_name_title);

            PDF::SetFont('times', '', 13);
            PDF::Text(109, 20, "VENDOR BALANCES REPORT");
            PDF::line(109, 26, 173, 26);

            PDF::SetFont('times', 'B', 10);
            PDF::Text(109, 28, "Period From " . date('d-M-Y', strtotime($from_date)) . " To " . date('d-M-Y', strtotime($to_date)) . "");

            PDF::SetFont('times', '', 9);
            PDF::Text(265, 6, " " . date('D d M Y') . "");

            PDF::SetFont('times', '', 9);
            PDF::Text(270, 10, "(" . date('h:m a') . ")");



            PDF::SetFont('times', '', 8);
            $tbl = '<table border="1">
  <tr>
  <th align="left" bgcolor="#CCCCCC" width="110px"><br><br>S.NO. <br></th>
  <th align="left" bgcolor="#CCCCCC" width="110px"><br><br>VENDOR CODE</th>
  <th align="left" bgcolor="#CCCCCC" width="270px"><br><br>TITLE OF VENDOR</th>
  <th align="center" bgcolor="#CCCCCC" width="90px"><br><br>OPENING BALANCE DEBIT</th>
  <th align="center" bgcolor="#CCCCCC" width="90px"><br><br>OPENING BALANCE CREDIT</th>
  <th align="center" bgcolor="#CCCCCC" width="90px"><br><br>DEBIT FOR THE YEAR</th>
  <th align="center" bgcolor="#CCCCCC" width="90px"><br><br>CREDIT FOR THE YEAR</th>
  <th align="center" bgcolor="#CCCCCC" width="90px"><br><br>CLOSING BALANCE DEBIT</th>
  <th align="center" bgcolor="#CCCCCC" width="90px"><br><br>CLOSING BALANCE CREDIT</th>
  </tr>';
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

        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('VENDOR BALANCES REPORT');
        PDF::SetSubject('VENDOR BALANCES REPORT');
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

        PDF::SetFont('times', '', 9);

        $tbl = '<table border="1">';

        $dr_total = 0;
        $cr_total = 0;
        $balance_total = 0;
        $std_balance = 0;
        $balance_total = 0;
        $balance_dr = 0;
        $balance_cr = 0;
        $t_op_dr = 0;
        $t_op_cr = 0;
        $t_dr = 0;
        $t_cr = 0;
        $t_balance_dr = 0;
        $t_balance_cr = 0;

        $after_loop = 0;
        // For Fee Ledger
        foreach ($vendor_report_data_list as $key => $item) {
            $after_loop = $key + 1;

            $get_sub_gl_data = DB::table('acc_sub_gl_accounts')
                ->join('acc_head_of_acc_type', 'acc_sub_gl_accounts.head_acc_type', '=', 'acc_head_of_acc_type.head_of_acc_type_code')
                ->join('acc_head_of_accounts', 'acc_head_of_acc_type.head_of_acc', '=', 'acc_head_of_accounts.head_acc_code')
                ->select('acc_head_of_accounts.head_acc as main_acc_type', 'acc_head_of_acc_type.head_of_acc_type as main_account_title', 'acc_sub_gl_accounts.sub_gl_acc_code', 'acc_sub_gl_accounts.sub_gl_acc')
                ->where('acc_sub_gl_accounts.sub_gl_acc_code', '250000')
                ->first();
            $get_vendor_data = DB::table('acc_vendor_profile')->where('id', $item->detail_account_id)->first();
            // $main_acc_type=DB::table('ums_drcr_transactions')
            // ->join('acc_coa_heads', 'ums_drcr_transactions.gl_acc', '=', 'acc_coa_heads.gl_acc_code')
            // ->where('ums_drcr_transactions.detail_account_id', $item->vendor_code)
            // ->select('acc_coa_heads.main_acc_type as main_acc_type')
            // ->first();
            if (isset($get_sub_gl_data->main_acc_type)) {
                if ($get_sub_gl_data->main_acc_type == 'ASSETS' || $get_sub_gl_data->main_acc_type == 'LIABILITIES' || $get_sub_gl_data->main_acc_type == 'RESERVE') {
                    $op_balance = DB::table('transactions_drcr_ums')
                        ->selectRaw('NVL(SUM(dr), 0) - NVL(SUM(cr), 0) AS balance')
                        ->where(DB::raw('TRUNC(transaction_date)'), '<', $from_date)
                        ->where('detail_account_id', $item->detail_account_id)
                        ->value('balance');
                    // $op_balance = null;
                } else {
                    $op_balance = 0;
                }
            } else {
                $op_balance = 0;
            }



            if ($op_balance > 0) {
                $op_dr = $op_balance;
                $op_cr = 0;
            }

            if ($op_balance < 0) {
                $op_cr = abs($op_balance);
                $op_dr = 0;
            }


            if ($op_balance == 0) {
                $op_dr = 0;
                $op_cr = 0;
            }

            $dr_total = $item->dr + $op_dr;
            $cr_total = $item->cr + $op_cr;
            $balance_total = $dr_total - $cr_total;

            if ($balance_total > 0) {
                $balance_dr = abs($balance_total);
                $balance_cr = 0;
            } else {
                $balance_cr = abs($balance_total);
                $balance_dr = 0;
            }



            // Calculate Total
            $t_op_dr += $op_dr;
            $t_op_cr += $op_cr;
            $t_dr += $item->dr;
            $t_cr += $item->cr;
            $t_balance_dr += $balance_dr;
            $t_balance_cr += $balance_cr;

            $tbl .= '<tr>';
            $tbl .= '<td align="left" width="110px">&nbsp;' . ++$key . '</td>';
            $tbl .= '<td align="left" width="110px">&nbsp;' . $get_vendor_data->id . '</td>';
            $tbl .= '<td align="left" width="270px" valign="middle">&nbsp;' . $get_vendor_data->vendor_company_name . '</td>';
            if ($op_dr != 0) {
                $tbl .= '<td align="center" width="90px">' . number_format($op_dr) . '</td>';
            } else {
                $tbl .= '<td align="center" width="90px"></td>';
            }

            if ($op_cr != 0) {
                $tbl .= '<td align="center" width="90px">' . number_format($op_cr) . '</td>';
            } else {
                $tbl .= '<td align="center" width="90px"></td>';
            }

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

            if ($balance_dr != 0) {
                $tbl .= '<td align="center" width="90px">' . number_format($balance_dr) . '</td>';
            } else {
                $tbl .= '<td align="center" width="90px"></td>';
            }

            if ($balance_cr != 0) {
                $tbl .= '<td align="center" width="90px">' . number_format($balance_cr) . '</td>';
            } else {
                $tbl .= '<td align="center" width="90px"></td>';
            }

            $tbl .= '</tr>';

            // Calculate Total
            //   $t_op_dr+=$op_dr;
            //   $t_op_cr+=$op_cr;
            //   $t_dr+=$item->dr;
            //   $t_cr+=$item->cr;
            //   $t_balance_dr+=$balance_dr;
            //   $t_balance_cr+=$balance_cr;

        }

        // Report Total
        $tbl .= '<tr>';
        $tbl .= '<td align="left" style="border-top: 1px solid black;" width="110px"><strong>Grand Total:</strong></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;" width="110px"></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;" width="270px"></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;" width="90px"><strong>' . number_format($t_op_dr) . '</strong></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;" width="90px"><strong>' . number_format($t_op_cr) . '</strong></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;" width="90px"><strong>' . number_format($t_dr) . '</strong></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;" width="90px"><strong>' . number_format($t_cr) . '</strong></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;" width="90px"><strong>' . number_format($t_balance_dr) . '</strong></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;" width="90px"><strong>' . number_format($t_balance_cr) . '</strong></td>';
        $tbl .= '</tr>';
        $tbl .= '</table>';

        // PDF::SetXY(5, 50);
        PDF::writeHTMLCell(309, 0, 0, 47, $tbl, 0, 0, 0, true, 'C', true);

        PDF::Output('VENDOR-BALANCES-REPORT' . $from_date . ' To ' . $to_date . '.pdf', 'I');
        // Trial

    }
}

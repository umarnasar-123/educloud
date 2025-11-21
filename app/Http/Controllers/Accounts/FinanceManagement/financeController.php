<?php

namespace App\Http\Controllers\Accounts\FinanceManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Accounts\Finance\HeadChartOfAccount;
use App\Models\Accounts\Finance\ChartOfAccount;
use App\Models\Accounts\Finance\AssignChartOfAccountToCompany;
use App\Models\Accounts\Finance\AssignChartOfAccountToHead;
use App\Models\Accounts\Finance\ReportHeadTitle;
use App\Models\Accounts\Finance\ReportClass;
use App\Models\Accounts\Finance\ParticularsForReportClass;
use App\Models\Accounts\Finance\AssignParticularsToReportClass;
use App\Models\Accounts\Finance\HeadOfAccount;
use App\Models\Accounts\Finance\AssignHeadAccountReportHC;
use App\Models\Accounts\Finance\HeadAccountType;
use App\Models\Accounts\Finance\AssignAccountTypeReportHC;
use App\Models\Accounts\Finance\GroupAccounts;
use App\Models\Accounts\Finance\AssignGroupAccountType;
use App\Models\Accounts\Finance\GlAccountsNature;
use App\Models\Accounts\Finance\GLAccountCodeRange;
use App\Models\Accounts\Finance\SubGLAccountCodeRange;
use App\Models\Accounts\Finance\AssignNoRangeDeptACodeC;
use App\Models\Accounts\Finance\AssignNoRangeGroupDeptACodeC;
use App\Models\Accounts\Finance\GLAccounts;
use App\Models\Accounts\Finance\SubGLAccounts;
use App\Models\Accounts\Finance\AssignGLAccToReportChartoaStr;
use Redirect;

class financeController extends Controller
{

    // For View
    public function finance_view_search_post(Request $request)
    {
        $code = $request->code;
        // dd($code);
        switch ($code) {
            case 'OS09':
                return redirect('/list/faculty');
            case 'OS13':
                return redirect('/dept/group/list');
            case 'OS15':
                return redirect('/dept/list');
            default:
                return view('accounts.finance.error.404');
        }
    }
    // Head Chart of Accountant
    public function accHeadChartList()
    {
        $head_chart_acc_list = DB::table('acc_head_chart_of_accounts')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.headchartofacc.list', compact('head_chart_acc_list'));
    }

    public function accHeadChartCreate()
    {
        $head_chart_acc_list = DB::table('acc_head_chart_of_accounts')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.headchartofacc.create', compact('head_chart_acc_list'));
    }

    public function accHeadChartStore(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'acc_id' => 'required',
                'acc_title' => 'required'
            ],
            [
                'acc_id.required' => 'Head of Chart of Account Id is Required',
                'acc_title.required' => 'Head of Chart of Account Title is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = HeadChartOfAccount::create(
            [
                'acc_id' => strtoupper($data['acc_id']),
                'acc_title' => strtoupper($data['acc_title']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/acc/head/chart/create')->with('status', 'Record Added Successfully');
    }

    public function checkheadaccidtitle(Request $request)
    {
        $input = $request->all();
        $acc_id = strtoupper($input['acc_id']);
        $acc_title = strtoupper($input['acc_title']);
        $check_acc_id = DB::select("select * from acc_head_chart_of_accounts where acc_id='" . $acc_id . "'");
        if ($check_acc_id) {
            $errorid   = 200;
        } else {
            $errorid   = 201;
        }
        $check_acc_title = DB::select("select * from acc_head_chart_of_accounts where acc_title='" . $acc_title . "'");
        if ($check_acc_title) {
            $errortitle   = 200;
        } else {
            $errortitle   = 201;
        }
        $output = [
            'response' =>
            [
                'errorid'     => $errorid,
                'errortitle'     => $errortitle,
            ],
        ];
        $error_id = $errorid;
        return response()->json($output, $error_id);
    }

    public function accHeadChartEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $data = DB::table('acc_head_chart_of_accounts')->select('*')->where('id', $id)->first();

        return view("accounts.finance.reporting_chart_of_acc_stru.headchartofacc.edit")->with(['data' => $data]);
    }

    public function accHeadChartUpdate(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'acc_id' => 'required',
                'acc_title' => 'required'
            ],
            [
                'acc_id.required' => 'Head of Chart of Account Id is Required',
                'acc_title.required' => 'Head of Chart of Account Title is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = HeadChartOfAccount::find($id);
        $edit_data->acc_id = strtoupper($input['acc_id']);
        $edit_data->acc_title = strtoupper($input['acc_title']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/head/chart/list')->with('status', 'Record Updated Successfully');
    }

    // Chart of Accountant
    public function accChartList()
    {
        $chart_acc_list = DB::table('acc_chart_of_account')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.chartofacc.list', compact('chart_acc_list'));
    }

    public function accChartCreate()
    {
        $chart_acc_list = DB::table('acc_chart_of_account')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.chartofacc.create', compact('chart_acc_list'));
    }

    public function accChartStore(Request $request)
    {
        // dd('aa');
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'acc_id' => 'required',
                'acc_title' => 'required'
            ],
            [
                'acc_id.required' => 'Chart of Account Id is Required',
                'acc_title.required' => 'Chart of Account Title is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = ChartOfAccount::create(
            [
                'acc_id' => strtoupper($data['acc_id']),
                'acc_title' => strtoupper($data['acc_title']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/acc/chart/create')->with('status', 'Record Added Successfully');
    }

    public function checkaccidtitle(Request $request)
    {
        $input = $request->all();
        $acc_id = strtoupper($input['acc_id']);
        $acc_title = strtoupper($input['acc_title']);
        $check_acc_id = DB::select("select * from acc_chart_of_account where acc_id='" . $acc_id . "'");
        if ($check_acc_id) {
            $errorid   = 200;
        } else {
            $errorid   = 201;
        }
        $check_acc_title = DB::select("select * from acc_chart_of_account where acc_title='" . $acc_title . "'");
        if ($check_acc_title) {
            $errortitle   = 200;
        } else {
            $errortitle   = 201;
        }
        $output = [
            'response' =>
            [
                'errorid'     => $errorid,
                'errortitle'     => $errortitle,
            ],
        ];
        $error_id = $errorid;
        return response()->json($output, $error_id);
    }


    public function accChartEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $data = DB::table('acc_chart_of_account')->select('*')->where('id', $id)->first();

        return view("accounts.finance.reporting_chart_of_acc_stru.chartofacc.edit")->with(['data' => $data]);
    }

    public function accChartUpdate(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'acc_id' => 'required',
                'acc_title' => 'required'
            ],
            [
                'acc_id.required' => 'Chart of Account Id is Required',
                'acc_title.required' => 'Chart of Account Title is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = ChartOfAccount::find($id);
        $edit_data->acc_id = strtoupper($input['acc_id']);
        $edit_data->acc_title = strtoupper($input['acc_title']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/chart/list')->with('status', 'Record Updated Successfully');
    }

    // Assign Chart Of Account To Company
    public function assigntocompanyList()
    {
        $data_list = DB::table('acc_assign_chart_of_account_to_company')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.assigntocompany.list', compact('data_list'));
    }

    public function assigntocompanyCreate()
    {
        $data_list = DB::table('acc_assign_chart_of_account_to_company')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.assigntocompany.create', compact('data_list'));
    }

    public function assigntocompanyStore(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company_code' => 'required',
                'chart_of_acc_id' => 'required'
            ],
            [
                'company_code.required' => 'Company Code is Required',
                'chart_of_acc_id.required' => 'Chart of Account is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = AssignChartOfAccountToCompany::create(
            [
                'company_code' => strtoupper($data['company_code']),
                'chart_of_acc_id' => strtoupper($data['chart_of_acc_id']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/acc/assigntocompany/create')->with('status', 'Record Added Successfully');
    }


    public function getcompanytitlebyid(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $account_id = strtoupper($input['account_id']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_chart_of_account_to_company where company_code='" . $company_code . "' and chart_of_acc_id='" . $account_id . "'");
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

    public function getaccounttitlebyid(Request $request)
    {
        $input = $request->all();
        $account_id = strtoupper($input['account_id']);
        $company_code = strtoupper($input['company_code']);
        $get_account_title = DB::select("select * from acc_chart_of_account where acc_id='" . $account_id . "'");
        if ($get_account_title) {
            $acc_title = $get_account_title[0]->acc_title;
        } else {
            $acc_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_chart_of_account_to_company where company_code='" . $company_code . "' and chart_of_acc_id='" . $account_id . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'acc_title'     => $acc_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function assigntocompanyEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $data = DB::table('acc_assign_chart_of_account_to_company')->select('*')->where('id', $id)->first();

        return view("accounts.finance.reporting_chart_of_acc_stru.assigntocompany.edit")->with(['data' => $data]);
    }

    public function assigntocompanyUpdate(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company_code' => 'required',
                'chart_of_acc_id' => 'required'
            ],
            [
                'company_code.required' => 'Company Code is Required',
                'chart_of_acc_id.required' => 'Chart of Account is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = AssignChartOfAccountToCompany::find($id);
        $edit_data->company_code = strtoupper($input['company_code']);
        $edit_data->chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/assigntocompany/list')->with('status', 'Record Updated Successfully');
    }

    // Assign Chart Of Account To Head
    public function assigntoheadList()
    {
        $data_list = DB::table('acc_chart_of_account_assign_to_heads')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.assigntohead.list', compact('data_list'));
    }

    public function assigntoheadCreate()
    {
        $data_list = DB::table('acc_chart_of_account_assign_to_heads')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.assigntohead.create', compact('data_list'));
    }

    public function assigntoheadStore(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'head_chart_of_acc_id' => 'required',
                'assign_company' => 'required',
                'assign_chart_of_acc_id' => 'required'
            ],
            [
                'head_chart_of_acc_id.required' => 'This Field is Required',
                'assign_company.required' => 'This Field is Required',
                'assign_chart_of_acc_id.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();
        // dd($data);
        // dd(AssignChartOfAccountToHead::all());
        $save_data = AssignChartOfAccountToHead::create(
            [
                // 'id'=>2,
                'head_chart_of_acc_id' => strtoupper($data['head_chart_of_acc_id']),
                'assign_company' => strtoupper($data['assign_company']),
                'assign_chart_of_acc_id' => strtoupper($data['assign_chart_of_acc_id']),
                'created_by' => $userprofile->emp_id
            ]
        );

        return redirect('/acc/assigntohead/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forhead(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $account_id = strtoupper($input['account_id']);
        $head_account_id = strtoupper($input['head_account_id']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }

        //GET CHART OF ACC BY COMPANY
        $get_chartofacc_by_companycode = DB::table('acc_assign_chart_of_account_to_company')->select('*')->where('company_code', $company_code)->get();
        foreach ($get_chartofacc_by_companycode as $key => $value) {
            $chartofacc_id_arr[] = $value->chart_of_acc_id;
        }

        $chartofacc_dropdown_data = DB::table('acc_chart_of_account')->select('*')->whereIn('acc_id', $chartofacc_id_arr)->get();

        $chartofacc_dropdown = '';
        $chartofacc_dropdown .= '<option value="">Select</option>';
        foreach ($chartofacc_dropdown_data as $row) {
            $chartofacc_dropdown .= '<option value="' . $row->acc_id . '">' . $row->acc_title . ' - (' . $row->acc_id . ')</option>';
        }
        //GET CHART OF ACC BY COMPANY

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_chart_of_account_assign_to_heads where head_chart_of_acc_id='" . $head_account_id . "' and assign_company='" . $company_code . "' and assign_chart_of_acc_id='" . $account_id . "'");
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
                'chartofacc_dropdown'     => $chartofacc_dropdown,
                'duplicate_error'     => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }

    public function getaccounttitlebyid_forhead(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $account_id = strtoupper($input['account_id']);
        $head_account_id = strtoupper($input['head_account_id']);
        $get_account_title = DB::select("select * from acc_chart_of_account where acc_id='" . $account_id . "'");
        if ($get_account_title) {
            $acc_title = $get_account_title[0]->acc_title;
        } else {
            $acc_title = "";
        }
        $get_chartofaccassign_company = DB::select("select * from acc_assign_chart_of_account_to_company where chart_of_acc_id='" . $account_id . "'");
        if ($get_chartofaccassign_company) {
            $company_code = $get_chartofaccassign_company[0]->company_code;
            $get_comp_title = DB::select("select * from acc_companies where company_code='" . $get_chartofaccassign_company[0]->company_code . "'");
            $company_name = $get_comp_title[0]->company_name;
            // $company_name=$get_chartofaccassign_company[0]->company_name;
        } else {
            $company_code = "";
            $company_name = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_chart_of_account_assign_to_heads where head_chart_of_acc_id='" . $head_account_id . "' and assign_company='" . $company_code . "' and assign_chart_of_acc_id='" . $account_id . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'acc_title'     => $acc_title,
                'company_code'     => $company_code,
                'company_name'     => $company_name,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getheadaccounttitlebyid_forhead(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $account_id = strtoupper($input['account_id']);
        $head_account_id = strtoupper($input['head_account_id']);
        $get_headaccount_title = DB::select("select * from acc_head_chart_of_accounts where acc_id='" . $head_account_id . "'");
        if ($get_headaccount_title) {
            $head_acc_title = $get_headaccount_title[0]->acc_title;
        } else {
            $head_acc_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_chart_of_account_assign_to_heads where head_chart_of_acc_id='" . $head_account_id . "' and assign_company='" . $company_code . "' and assign_chart_of_acc_id='" . $account_id . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'head_acc_title'     => $head_acc_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function assigntoheadEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $data = DB::table('acc_chart_of_account_assign_to_heads')->select('*')->where('id', $id)->first();

        return view("accounts.finance.reporting_chart_of_acc_stru.assigntohead.edit")->with(['data' => $data]);
    }

    public function assigntoheadUpdate(Request $request)
    {
        // dd('aa');
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'head_chart_of_acc_id' => 'required',
                'assign_company' => 'required',
                'assign_chart_of_acc_id' => 'required'
            ],
            [
                'head_chart_of_acc_id.required' => 'This Field is Required',
                'assign_company.required' => 'This Field is Required',
                'assign_chart_of_acc_id.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = AssignChartOfAccountToHead::find($id);
        $edit_data->head_chart_of_acc_id = strtoupper($input['head_chart_of_acc_id']);
        $edit_data->assign_company = strtoupper($input['assign_company']);
        $edit_data->assign_chart_of_acc_id = strtoupper($input['assign_chart_of_acc_id']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/assigntohead/list')->with('status', 'Record Updated Successfully');
    }

    //Report Head Title

    public function reportheadtitleList()
    {
        $data_list = DB::table('acc_report_head_title')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.reportheadtitle.list', compact('data_list'));
    }

    public function reportheadtitleCreate()
    {
        $data_list = DB::table('acc_report_head_title')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.reportheadtitle.create', compact('data_list'));
    }

    public function reportheadtitleStore(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'define_head_title_code' => 'required',
                'define_head_title' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'define_head_title_code.required' => 'This Field is Required',
                'define_head_title.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = ReportHeadTitle::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'define_head_title_code' => strtoupper($data['define_head_title_code']),
                'define_head_title' => strtoupper($data['define_head_title']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/acc/reportheadtitle/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forreportheadtitle(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $define_head_title_code = strtoupper($input['define_head_title_code']);
        $define_head_title = strtoupper($input['define_head_title']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_report_head_title where assign_company='" . $company_code . "' and define_head_title_code='" . $define_head_title_code . "' and define_head_title='" . $define_head_title . "'");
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

    public function check_reportheadtitledata(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $define_head_title_code = strtoupper($input['define_head_title_code']);
        $define_head_title = strtoupper($input['define_head_title']);
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_report_head_title where assign_company='" . $company_code . "' and define_head_title_code='" . $define_head_title_code . "' and define_head_title='" . $define_head_title . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                //   'company_title'     => $company_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }

    public function reportheadtitleEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $data = DB::table('acc_report_head_title')->select('*')->where('id', $id)->first();

        return view("accounts.finance.reporting_chart_of_acc_stru.reportheadtitle.edit")->with(['data' => $data]);
    }

    public function reportheadtitleUpdate(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'define_head_title_code' => 'required',
                'define_head_title' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'define_head_title_code.required' => 'This Field is Required',
                'define_head_title.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = ReportHeadTitle::find($id);
        $edit_data->assign_company = strtoupper($input['assign_company']);
        $edit_data->define_head_title_code = strtoupper($input['define_head_title_code']);
        $edit_data->define_head_title = strtoupper($input['define_head_title']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/reportheadtitle/list')->with('status', 'Record Updated Successfully');
    }

    // Create Report Class

    public function reportclassList()
    {
        $data_list = DB::table('acc_report_class')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.reportclass.list', compact('data_list'));
    }

    public function reportclassCreate()
    {
        $data_list = DB::table('acc_report_class')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.reportclass.create', compact('data_list'));
    }

    public function reportclassStore(Request $request)
    {
        // dd($request);
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'assign_head_title' => 'required',
                'define_class_code' => 'required',
                'define_class' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'assign_head_title.required' => 'This Field is Required',
                'define_class_code.required' => 'This Field is Required',
                'define_class.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = ReportClass::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'assign_head_title' => strtoupper($data['assign_head_title']),
                'define_class_code' => strtoupper($data['define_class_code']),
                'define_class' => strtoupper($data['define_class']),
                'summarized_or_annexure_report' => strtoupper($data['summarized_or_annexure_report']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/acc/reportclass/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forreportclass(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $assign_head_title = strtoupper($input['assign_head_title']);
        $define_class_code = strtoupper($input['define_class_code']);
        $define_class = strtoupper($input['define_class']);
        $summarized_or_annexure_report = strtoupper($input['summarized_or_annexure_report']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }

        //GET HEAD TITLE BY COMPANY
        $get_headtitle_by_companycode = DB::table('acc_report_head_title')->select('*')->where('assign_company', $company_code)->get();

        $headtitle_dropdown = '';
        $headtitle_dropdown .= '<option value="">Select</option>';
        foreach ($get_headtitle_by_companycode as $row) {
            $headtitle_dropdown .= '<option value="' . $row->define_head_title_code . '">' . $row->define_head_title . ' - (' . $row->define_head_title_code . ')</option>';
        }
        //GET HEAD TITLE BY COMPANY

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_report_class where assign_company='" . $company_code . "' and assign_head_title='" . $assign_head_title . "' and define_class_code='" . $define_class_code . "' and define_class='" . $define_class . "' and summarized_or_annexure_report='" . $summarized_or_annexure_report . "'");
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
                'headtitle_dropdown'     => $headtitle_dropdown,
                'duplicate_error'     => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }

    public function getreportheadtitlebyid_forreportclass(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $assign_head_title = strtoupper($input['assign_head_title']);
        $define_class_code = strtoupper($input['define_class_code']);
        $define_class = strtoupper($input['define_class']);
        $summarized_or_annexure_report = strtoupper($input['summarized_or_annexure_report']);
        $get_reporthead_title = DB::select("select * from acc_report_head_title where define_head_title_code='" . $assign_head_title . "'");
        if ($get_reporthead_title) {
            $reporthead_title = $get_reporthead_title[0]->define_head_title;
        } else {
            $reporthead_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_report_class where assign_company='" . $company_code . "' and assign_head_title='" . $assign_head_title . "' and define_class_code='" . $define_class_code . "' and define_class='" . $define_class . "'  and summarized_or_annexure_report='" . $summarized_or_annexure_report . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'reporthead_title'     => $reporthead_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }

    public function check_reportclassdata(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $assign_head_title = strtoupper($input['assign_head_title']);
        $define_class_code = strtoupper($input['define_class_code']);
        $define_class = strtoupper($input['define_class']);
        $summarized_or_annexure_report = strtoupper($input['summarized_or_annexure_report']);

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_report_class where assign_company='" . $company_code . "' and assign_head_title='" . $assign_head_title . "' and define_class_code='" . $define_class_code . "' and define_class='" . $define_class . "' and summarized_or_annexure_report='" . $summarized_or_annexure_report . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                //   'company_title'     => $company_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function reportclassEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $data = DB::table('acc_report_class')->select('*')->where('id', $id)->first();

        return view("accounts.finance.reporting_chart_of_acc_stru.reportclass.edit")->with(['data' => $data]);
    }

    public function reportclassUpdate(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'assign_head_title' => 'required',
                'define_class_code' => 'required',
                'define_class' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'assign_head_title.required' => 'This Field is Required',
                'define_class_code.required' => 'This Field is Required',
                'define_class.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = ReportClass::find($id);
        $edit_data->assign_company = strtoupper($input['assign_company']);
        $edit_data->assign_head_title = strtoupper($input['assign_head_title']);
        $edit_data->define_class_code = strtoupper($input['define_class_code']);
        $edit_data->define_class = strtoupper($input['define_class']);
        $edit_data->summarized_or_annexure_report = strtoupper($input['summarized_or_annexure_report']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/reportclass/list')->with('status', 'Record Updated Successfully');
    }

    //Create Particulars For Report Class

    public function particularsforreportclassList()
    {
        $data_list = DB::table('acc_particulars_for_report_class')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.particularsforreportclass.list', compact('data_list'));
    }

    public function particularsforreportclassCreate()
    {
        $data_list = DB::table('acc_particulars_for_report_class')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.particularsforreportclass.create', compact('data_list'));
    }

    public function particularsforreportclassStore(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company' => 'required',
                'particulars_code' => 'required',
                'particulars_class' => 'required'
            ],
            [
                'company.required' => 'This Field is Required',
                'particulars_code.required' => 'This Field is Required',
                'particulars_class.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = ParticularsForReportClass::create(
            [
                'company' => strtoupper($data['company']),
                'particulars_code' => strtoupper($data['particulars_code']),
                'particulars_class' => strtoupper($data['particulars_class']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/acc/particularsforreportclass/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forparticularsforreportclass(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $particulars_class = strtoupper($input['particulars_class']);
        $particulars_code = strtoupper($input['particulars_code']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_particulars_for_report_class where company='" . $company_code . "' and particulars_class='" . $particulars_class . "' and particulars_code='" . $particulars_code . "'");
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

    public function check_particularsforreportclassdata(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $particulars_class = strtoupper($input['particulars_class']);
        $particulars_code = strtoupper($input['particulars_code']);
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_particulars_for_report_class where company='" . $company_code . "' and particulars_class='" . $particulars_class . "' and particulars_code='" . $particulars_code . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                //   'company_title'     => $company_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }

    public function particularsforreportclassEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $data = DB::table('acc_particulars_for_report_class')->select('*')->where('id', $id)->first();

        return view("accounts.finance.reporting_chart_of_acc_stru.particularsforreportclass.edit")->with(['data' => $data]);
    }

    public function particularsforreportclassUpdate(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company' => 'required',
                'particulars_code' => 'required',
                'particulars_class' => 'required'
            ],
            [
                'company.required' => 'This Field is Required',
                'particulars_code.required' => 'This Field is Required',
                'particulars_class.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = ParticularsForReportClass::find($id);
        $edit_data->company = strtoupper($input['company']);
        $edit_data->particulars_code = strtoupper($input['particulars_code']);
        $edit_data->particulars_class = strtoupper($input['particulars_class']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/particularsforreportclass/list')->with('status', 'Record Updated Successfully');
    }

    // Assign Particulars to Report Class

    public function assignparticularstoreportclassList()
    {
        $data_list = DB::table('acc_assign_particulars_to_report_class')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.assignparticularstoreportclass.list', compact('data_list'));
    }

    public function assignparticularstoreportclassCreate()
    {
        $data_list = DB::table('acc_assign_particulars_to_report_class')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.assignparticularstoreportclass.create', compact('data_list'));
    }

    public function assignparticularstoreportclassStore(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company' => 'required',
                'report_class' => 'required',
                'assign_particulars' => 'required'
            ],
            [
                'company.required' => 'This Field is Required',
                'report_class.required' => 'This Field is Required',
                'assign_particulars.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = AssignParticularsToReportClass::create(
            [
                'company' => strtoupper($data['company']),
                'report_class' => strtoupper($data['report_class']),
                'assign_particulars' => strtoupper($data['assign_particulars']),
                'created_by' => $userprofile->emp_id
            ]
        );

        return redirect('/acc/assignparticularstoreportclass/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forassignparticularstoreportclass(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $report_class = strtoupper($input['report_class']);
        $assign_particulars = strtoupper($input['assign_particulars']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }

        //GET Report Class BY COMPANY
        $get_reportclass_by_companycode = DB::table('acc_report_class')->select('*')->where('assign_company', $company_code)->get();
        $reportclass_dropdown = '';
        $reportclass_dropdown .= '<option value="">Select</option>';
        foreach ($get_reportclass_by_companycode as $row) {
            $reportclass_dropdown .= '<option value="' . $row->define_class_code . '">' . $row->define_class . ' - (' . $row->define_class_code . ')</option>';
        }
        //GET Report Class BY COMPANY
        //GET Particulars BY COMPANY
        $get_Particulars_by_companycode = DB::table('acc_particulars_for_report_class')->select('*')->where('company', $company_code)->get();
        $particulars_dropdown = '';
        $particulars_dropdown .= '<option value="">Select</option>';
        foreach ($get_Particulars_by_companycode as $row) {
            $particulars_dropdown .= '<option value="' . $row->particulars_code . '">' . $row->particulars_class . ' - (' . $row->particulars_code . ')</option>';
        }
        //GET Particulars BY COMPANY

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_particulars_to_report_class where company='" . $company_code . "' and report_class='" . $report_class . "' and assign_particulars='" . $assign_particulars . "'");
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
                'reportclass_dropdown'     => $reportclass_dropdown,
                'particulars_dropdown'     => $particulars_dropdown,
                'duplicate_error'     => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }

    public function getreportclassdata_forassignparticularstoreportclass(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $report_class = strtoupper($input['report_class']);
        $assign_particulars = strtoupper($input['assign_particulars']);
        $get_reportclass_title = DB::select("select * from acc_report_class where define_class_code='" . $report_class . "'");
        if ($get_reportclass_title) {
            $reportclass_title = $get_reportclass_title[0]->define_class;
        } else {
            $reportclass_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_particulars_to_report_class where company='" . $company_code . "' and report_class='" . $report_class . "' and assign_particulars='" . $assign_particulars . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'reportclass_title'     => $reportclass_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getasignparticularsdata_forassignparticularstoreportclass(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $report_class = strtoupper($input['report_class']);
        $assign_particulars = strtoupper($input['assign_particulars']);
        $get_assignparticulars_title = DB::select("select * from acc_particulars_for_report_class where particulars_code='" . $assign_particulars . "'");
        if ($get_assignparticulars_title) {
            $assignparticulars_title = $get_assignparticulars_title[0]->particulars_class;
        } else {
            $assignparticulars_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_particulars_to_report_class where company='" . $company_code . "' and report_class='" . $report_class . "' and assign_particulars='" . $assign_particulars . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'assignparticulars_title'     => $assignparticulars_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    //   public function checkassign_particulars_forassignparticularstoreportclass(Request $request)
    //   {
    //       $input=$request->all();
    //       $company_code=strtoupper($input['company_code']);
    //      $report_class=strtoupper($input['report_class']);
    //      $assign_particulars=strtoupper($input['assign_particulars']);
    //      //  check duplicate
    //      $check_duplicate=DB::select("select * from acc_assign_particulars_to_report_class where company='".$company_code."' and report_class='".$report_class."' and assign_particulars='".$assign_particulars."'");
    //      if ($check_duplicate) {
    //          $duplicate_error=1;
    //      } else {
    //          $duplicate_error=0;
    //      }
    //      //  check duplicate

    //      $output = ['response' =>
    //               [
    //             //   'reportclass_title'     => $reportclass_title,
    //               'duplicate_error'     => $duplicate_error,
    //               ],
    //           ];
    //        return response()->json($output);
    //    }

    public function assignparticularstoreportclassEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $data = DB::table('acc_assign_particulars_to_report_class')->select('*')->where('id', $id)->first();

        return view("accounts.finance.reporting_chart_of_acc_stru.assignparticularstoreportclass.edit")->with(['data' => $data]);
    }

    public function assignparticularstoreportclassUpdate(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company' => 'required',
                'report_class' => 'required',
                'assign_particulars' => 'required'
            ],
            [
                'company.required' => 'This Field is Required',
                'report_class.required' => 'This Field is Required',
                'assign_particulars.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = AssignParticularsToReportClass::find($id);
        $edit_data->company = strtoupper($input['company']);
        $edit_data->report_class = strtoupper($input['report_class']);
        $edit_data->assign_particulars = strtoupper($input['assign_particulars']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/assignparticularstoreportclass/list')->with('status', 'Record Updated Successfully');
    }

    //Create Head of Account
    public function headofaccountList()
    {
        $data_list = DB::table('acc_head_of_accounts')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.headofaccount.list', compact('data_list'));
    }

    public function headofaccountCreate()
    {
        $data_list = DB::table('acc_head_of_accounts')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.headofaccount.create', compact('data_list'));
    }

    public function headofaccountStore(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'chart_of_acc_id' => 'required',
                'head_acc_code' => 'required',
                'head_acc' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'chart_of_acc_id.required' => 'This Field is Required',
                'head_acc_code.required' => 'This Field is Required',
                'head_acc.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = HeadOfAccount::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'chart_of_acc_id' => strtoupper($data['chart_of_acc_id']),
                'head_acc_code' => strtoupper($data['head_acc_code']),
                'head_acc' => strtoupper($data['head_acc']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/acc/headofaccount/create')->with('status', 'Record Added Successfully');
    }


    public function getcompanytitlebyid_forheadofaccount(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $account_id = strtoupper($input['account_id']);
        $head_acc_code = strtoupper($input['head_acc_code']);
        $head_acc = strtoupper($input['head_acc']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }

        //GET CHART OF ACC BY COMPANY
        $get_chartofacc_by_companycode = DB::table('acc_assign_chart_of_account_to_company')->select('*')->where('company_code', $company_code)->get();
        foreach ($get_chartofacc_by_companycode as $key => $value) {
            $chartofacc_id_arr[] = $value->chart_of_acc_id;
        }

        $chartofacc_dropdown_data = DB::table('acc_chart_of_account')->select('*')->whereIn('acc_id', $chartofacc_id_arr)->get();

        $chartofacc_dropdown = '';
        $chartofacc_dropdown .= '<option value="">Select</option>';
        foreach ($chartofacc_dropdown_data as $row) {
            $chartofacc_dropdown .= '<option value="' . $row->acc_id . '">' . $row->acc_title . ' - (' . $row->acc_id . ')</option>';
        }
        //GET CHART OF ACC BY COMPANY

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_head_of_accounts where assign_company='" . $company_code . "' and chart_of_acc_id='" . $account_id . "' and head_acc_code='" . $head_acc_code . "' and head_acc='" . $head_acc . "'");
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
                'chartofacc_dropdown'     => $chartofacc_dropdown,
                'duplicate_error'     => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }

    public function getaccounttitlebyid_forheadofaccount(Request $request)
    {
        $input = $request->all();
        $account_id = strtoupper($input['account_id']);
        $company_code = strtoupper($input['company_code']);
        $head_acc_code = strtoupper($input['head_acc_code']);
        $head_acc = strtoupper($input['head_acc']);
        $get_account_title = DB::select("select * from acc_chart_of_account where acc_id='" . $account_id . "'");
        if ($get_account_title) {
            $acc_title = $get_account_title[0]->acc_title;
        } else {
            $acc_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_head_of_accounts where assign_company='" . $company_code . "' and chart_of_acc_id='" . $account_id . "' and head_acc_code='" . $head_acc_code . "' and head_acc='" . $head_acc . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'acc_title'     => $acc_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function checkduplicate_forheadofaccount(Request $request)
    {
        $input = $request->all();
        $account_id = strtoupper($input['account_id']);
        $company_code = strtoupper($input['company_code']);
        $head_acc_code = strtoupper($input['head_acc_code']);
        $head_acc = strtoupper($input['head_acc']);

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_head_of_accounts where assign_company='" . $company_code . "' and chart_of_acc_id='" . $account_id . "' and head_acc_code='" . $head_acc_code . "' and head_acc='" . $head_acc . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                //  'acc_title'     => $acc_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function headofaccountEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $data = DB::table('acc_head_of_accounts')->select('*')->where('id', $id)->first();

        return view("accounts.finance.reporting_chart_of_acc_stru.headofaccount.edit")->with(['data' => $data]);
    }

    public function headofaccountUpdate(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'chart_of_acc_id' => 'required',
                'head_acc_code' => 'required',
                'head_acc' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'chart_of_acc_id.required' => 'This Field is Required',
                'head_acc_code.required' => 'This Field is Required',
                'head_acc.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = HeadOfAccount::find($id);
        $edit_data->assign_company = strtoupper($input['assign_company']);
        $edit_data->chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $edit_data->head_acc_code = strtoupper($input['head_acc_code']);
        $edit_data->head_acc = strtoupper($input['head_acc']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/headofaccount/list')->with('status', 'Record Updated Successfully');
    }

    // Assign Head Of Accounts To Report Head & Class

    public function assignheadacctorhcList()
    {
        $data_list = DB::table('acc_assign_head_account_report_head_class')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.assignheadacctorhc.list', compact('data_list'));
    }

    public function assignheadacctorhcCreate()
    {
        $data_list = DB::table('acc_assign_head_account_report_head_class')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.assignheadacctorhc.create', compact('data_list'));
    }

    public function assignheadacctorhcStore(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company' => 'required',
                'report_head_title' => 'required',
                'report_class' => 'required',
                'assign_head_acc' => 'required'
            ],
            [
                'company.required' => 'This Field is Required',
                'report_head_title.required' => 'This Field is Required',
                'report_class.required' => 'This Field is Required',
                'assign_head_acc.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = AssignHeadAccountReportHC::create(
            [
                'company' => strtoupper($data['company']),
                'report_head_title' => strtoupper($data['report_head_title']),
                'report_class' => strtoupper($data['report_class']),
                'assign_head_acc' => strtoupper($data['assign_head_acc']),
                'created_by' => $userprofile->emp_id
            ]
        );

        return redirect('/acc/assignheadacctorhc/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forassignheadacctorhc(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $report_class = strtoupper($input['report_class']);
        $report_head_title = strtoupper($input['report_head_title']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }
        //GET HEAD TITLE BY COMPANY
        $get_headtitle_by_companycode = DB::table('acc_report_head_title')->select('*')->where('assign_company', $company_code)->get();

        $headtitle_dropdown = '';
        $headtitle_dropdown .= '<option value="">Select</option>';
        foreach ($get_headtitle_by_companycode as $row) {
            $headtitle_dropdown .= '<option value="' . $row->define_head_title_code . '">' . $row->define_head_title . ' - (' . $row->define_head_title_code . ')</option>';
        }
        //GET HEAD TITLE BY COMPANY

        //GET Report Class BY COMPANY
        $get_reportclass_by_companycode = DB::table('acc_report_class')->select('*')->where('assign_company', $company_code)->get();
        $reportclass_dropdown = '';
        $reportclass_dropdown .= '<option value="">Select</option>';
        foreach ($get_reportclass_by_companycode as $row) {
            $reportclass_dropdown .= '<option value="' . $row->define_class_code . '">' . $row->define_class . ' - (' . $row->define_class_code . ')</option>';
        }
        //GET Report Class BY COMPANY

        //GET Head of Acc BY COMPANY
        $get_headofacc_by_companycode = DB::table('acc_head_of_accounts')->select('*')->where('assign_company', $company_code)->get();
        $headofacc_dropdown = '';
        $headofacc_dropdown .= '<option value="">Select</option>';
        foreach ($get_headofacc_by_companycode as $row) {
            $headofacc_dropdown .= '<option value="' . $row->head_acc_code . '">' . $row->head_acc . ' - (' . $row->head_acc_code . ')</option>';
        }
        //GET Head of Acc BY COMPANY

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_head_account_report_head_class where company='" . $company_code . "' and report_class='" . $report_class . "' and report_head_title='" . $report_head_title . "' and assign_head_acc='" . $assign_head_acc . "'");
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
                'headtitle_dropdown'     => $headtitle_dropdown,
                'reportclass_dropdown'     => $reportclass_dropdown,
                'headofacc_dropdown'     => $headofacc_dropdown,
                'duplicate_error'     => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }

    public function getreportheadtitledata_forassignheadacctorhc(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $report_class = strtoupper($input['report_class']);
        $report_head_title = strtoupper($input['report_head_title']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $get_reporthead_title = DB::select("select * from acc_report_head_title where define_head_title_code='" . $report_head_title . "'");
        if ($get_reporthead_title) {
            $reporthead_title = $get_reporthead_title[0]->define_head_title;
        } else {
            $reporthead_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_head_account_report_head_class where company='" . $company_code . "' and report_class='" . $report_class . "' and report_head_title='" . $report_head_title . "' and assign_head_acc='" . $assign_head_acc . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'reporthead_title'     => $reporthead_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getreportclassdata_forassignheadacctorhc(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $report_class = strtoupper($input['report_class']);
        $report_head_title = strtoupper($input['report_head_title']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $get_reportclass_title = DB::select("select * from acc_report_class where define_class_code='" . $report_class . "'");
        if ($get_reportclass_title) {
            $reportclass_title = $get_reportclass_title[0]->define_class;
        } else {
            $reportclass_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_head_account_report_head_class where company='" . $company_code . "' and report_class='" . $report_class . "' and report_head_title='" . $report_head_title . "' and assign_head_acc='" . $assign_head_acc . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'reportclass_title'     => $reportclass_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getheadofaccdata_forassignheadacctorhc(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $report_class = strtoupper($input['report_class']);
        $report_head_title = strtoupper($input['report_head_title']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $get_headofacc_title = DB::select("select * from acc_head_of_accounts where head_acc_code='" . $assign_head_acc . "'");
        if ($get_headofacc_title) {
            $headofacc_title = $get_headofacc_title[0]->head_acc;
        } else {
            $headofacc_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_head_account_report_head_class where company='" . $company_code . "' and report_class='" . $report_class . "' and report_head_title='" . $report_head_title . "' and assign_head_acc='" . $assign_head_acc . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'headofacc_title'     => $headofacc_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function assignheadacctorhcEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $data = DB::table('acc_assign_head_account_report_head_class')->select('*')->where('id', $id)->first();

        return view("accounts.finance.reporting_chart_of_acc_stru.assignheadacctorhc.edit")->with(['data' => $data]);
    }

    public function assignheadacctorhcUpdate(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company' => 'required',
                'report_head_title' => 'required',
                'report_class' => 'required',
                'assign_head_acc' => 'required'
            ],
            [
                'company.required' => 'This Field is Required',
                'report_head_title.required' => 'This Field is Required',
                'report_class.required' => 'This Field is Required',
                'assign_head_acc.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = AssignHeadAccountReportHC::find($id);
        $edit_data->company = strtoupper($input['company']);
        $edit_data->report_head_title = strtoupper($input['report_head_title']);
        $edit_data->report_class = strtoupper($input['report_class']);
        $edit_data->assign_head_acc = strtoupper($input['assign_head_acc']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/assignheadacctorhc/list')->with('status', 'Record Updated Successfully');
    }

    // Head Of Accounts Type

    public function headofacctypeList()
    {
        $data_list = DB::table('acc_head_of_acc_type')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.headofacctype.list', compact('data_list'));
    }

    public function headofacctypeCreate()
    {
        $data_list = DB::table('acc_head_of_acc_type')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.headofacctype.create', compact('data_list'));
    }

    public function headofacctypeStore(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company' => 'required',
                'head_of_acc' => 'required',
                'head_of_acc_type_code' => 'required',
                'head_of_acc_type' => 'required'
            ],
            [
                'company.required' => 'This Field is Required',
                'head_of_acc.required' => 'This Field is Required',
                'head_of_acc_type_code.required' => 'This Field is Required',
                'head_of_acc_type.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = HeadAccountType::create(
            [
                'company' => strtoupper($data['company']),
                'head_of_acc' => strtoupper($data['head_of_acc']),
                'head_of_acc_type_code' => strtoupper($data['head_of_acc_type_code']),
                'head_of_acc_type' => strtoupper($data['head_of_acc_type']),
                'created_by' => $userprofile->emp_id
            ]
        );

        return redirect('/acc/headofacctype/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forheadofacctype(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_of_acc_type_code = strtoupper($input['head_of_acc_type_code']);
        $head_of_acc_type = strtoupper($input['head_of_acc_type']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }
        //GET Head of Acc BY COMPANY
        $get_headofacc_by_companycode = DB::table('acc_head_of_accounts')->select('*')->where('assign_company', $company_code)->orderby('id', 'asc')->get();
        $headofacc_dropdown = '';
        $headofacc_dropdown .= '<option value="">Select</option>';
        foreach ($get_headofacc_by_companycode as $row) {
            $headofacc_dropdown .= '<option value="' . $row->head_acc_code . '">' . $row->head_acc . ' - (' . $row->head_acc_code . ')</option>';
        }
        //GET Head of Acc BY COMPANY
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_head_of_acc_type where company='" . $company_code . "' and head_of_acc_type='" . $head_of_acc_type . "' and head_of_acc_type_code='" . $head_of_acc_type_code . "' and head_of_acc='" . $assign_head_acc . "'");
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
                'headofacc_dropdown'     => $headofacc_dropdown,
                'duplicate_error'     => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }

    public function getheadofaccdata_forheadofacctype(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_of_acc_type_code = strtoupper($input['head_of_acc_type_code']);
        $head_of_acc_type = strtoupper($input['head_of_acc_type']);
        $get_headofacc_title = DB::select("select * from acc_head_of_accounts where head_acc_code='" . $assign_head_acc . "'");
        if ($get_headofacc_title) {
            $headofacc_title = $get_headofacc_title[0]->head_acc;
        } else {
            $headofacc_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_head_of_acc_type where company='" . $company_code . "' and head_of_acc_type='" . $head_of_acc_type . "' and head_of_acc_type_code='" . $head_of_acc_type_code . "' and head_of_acc='" . $assign_head_acc . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'headofacc_title'     => $headofacc_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function checkduplicatedata_forheadofacctype(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_of_acc_type_code = strtoupper($input['head_of_acc_type_code']);
        $head_of_acc_type = strtoupper($input['head_of_acc_type']);
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_head_of_acc_type where company='" . $company_code . "' and head_of_acc_type='" . $head_of_acc_type . "' and head_of_acc_type_code='" . $head_of_acc_type_code . "' and head_of_acc='" . $assign_head_acc . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                //  'headofacc_title'     => $headofacc_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function headofacctypeEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $data = DB::table('acc_head_of_acc_type')->select('*')->where('id', $id)->first();

        return view("accounts.finance.reporting_chart_of_acc_stru.headofacctype.edit")->with(['data' => $data]);
    }

    public function headofacctypeUpdate(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company' => 'required',
                'head_of_acc' => 'required',
                'head_of_acc_type_code' => 'required',
                'head_of_acc_type' => 'required'
            ],
            [
                'company.required' => 'This Field is Required',
                'head_of_acc.required' => 'This Field is Required',
                'head_of_acc_type_code.required' => 'This Field is Required',
                'head_of_acc_type.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = HeadAccountType::find($id);
        $edit_data->company = strtoupper($input['company']);
        $edit_data->head_of_acc = strtoupper($input['head_of_acc']);
        $edit_data->head_of_acc_type_code = strtoupper($input['head_of_acc_type_code']);
        $edit_data->head_of_acc_type = strtoupper($input['head_of_acc_type']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/headofacctype/list')->with('status', 'Record Updated Successfully');
    }

    // Assign Accounts Type To Report Head & Class

    public function assignacctypetorhcList()
    {
        $data_list = DB::table('acc_assign_acc_type_report_head_class')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.assignacctypetorhc.list', compact('data_list'));
    }

    public function assignacctypetorhcCreate()
    {
        $data_list = DB::table('acc_assign_acc_type_report_head_class')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.assignacctypetorhc.create', compact('data_list'));
    }

    public function assignacctypetorhcStore(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company' => 'required',
                'report_head_title' => 'required',
                'report_class' => 'required',
                'assign_head_acc' => 'required',
                'head_acc_type' => 'required',
            ],
            [
                'company.required' => 'This Field is Required',
                'report_head_title.required' => 'This Field is Required',
                'report_class.required' => 'This Field is Required',
                'assign_head_acc.required' => 'This Field is Required',
                'head_acc_type.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = AssignAccountTypeReportHC::create(
            [
                'company' => strtoupper($data['company']),
                'report_head_title' => strtoupper($data['report_head_title']),
                'report_class' => strtoupper($data['report_class']),
                'assign_head_acc' => strtoupper($data['assign_head_acc']),
                'head_acc_type' => strtoupper($data['head_acc_type']),
                'created_by' => $userprofile->emp_id
            ]
        );

        return redirect('/acc/assignacctypetorhc/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forassignacctypetorhc(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $report_class = strtoupper($input['report_class']);
        $report_head_title = strtoupper($input['report_head_title']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }
        //GET HEAD TITLE BY COMPANY
        $get_headtitle_by_companycode = DB::table('acc_report_head_title')->select('*')->where('assign_company', $company_code)->get();

        $headtitle_dropdown = '';
        $headtitle_dropdown .= '<option value="">Select</option>';
        foreach ($get_headtitle_by_companycode as $row) {
            $headtitle_dropdown .= '<option value="' . $row->define_head_title_code . '">' . $row->define_head_title . ' - (' . $row->define_head_title_code . ')</option>';
        }
        //GET HEAD TITLE BY COMPANY

        //GET Report Class BY COMPANY
        $get_reportclass_by_companycode = DB::table('acc_report_class')->select('*')->where('assign_company', $company_code)->get();
        $reportclass_dropdown = '';
        $reportclass_dropdown .= '<option value="">Select</option>';
        foreach ($get_reportclass_by_companycode as $row) {
            $reportclass_dropdown .= '<option value="' . $row->define_class_code . '">' . $row->define_class . ' - (' . $row->define_class_code . ')</option>';
        }
        //GET Report Class BY COMPANY

        //GET Head of Acc BY COMPANY
        $get_headofacc_by_companycode = DB::table('acc_head_of_accounts')->select('*')->where('assign_company', $company_code)->get();
        $headofacc_dropdown = '';
        $headofacc_dropdown .= '<option value="">Select</option>';
        foreach ($get_headofacc_by_companycode as $row) {
            $headofacc_dropdown .= '<option value="' . $row->head_acc_code . '">' . $row->head_acc . ' - (' . $row->head_acc_code . ')</option>';
        }
        //GET Head of Acc BY COMPANY

        //GET Head Acc Type BY COMPANY
        $get_headacctype_by_companycode = DB::table('acc_head_of_acc_type')->select('*')->where('company', $company_code)->get();
        $headacctype_dropdown = '';
        $headacctype_dropdown .= '<option value="">Select</option>';
        foreach ($get_headacctype_by_companycode as $row) {
            $headacctype_dropdown .= '<option value="' . $row->head_of_acc_type_code . '">' . $row->head_of_acc_type . ' - (' . $row->head_of_acc_type_code . ')</option>';
        }
        //GET Head Acc Type BY COMPANY
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_acc_type_report_head_class where company='" . $company_code . "' and report_class='" . $report_class . "' and report_head_title='" . $report_head_title . "' and assign_head_acc='" . $assign_head_acc . "' and head_acc_type='" . $head_acc_type . "'");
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
                'headtitle_dropdown'     => $headtitle_dropdown,
                'reportclass_dropdown'     => $reportclass_dropdown,
                'headofacc_dropdown'     => $headofacc_dropdown,
                'headacctype_dropdown'     => $headacctype_dropdown,
                'duplicate_error'     => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }

    public function getreportheadtitledata_forassignacctypetorhc(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $report_class = strtoupper($input['report_class']);
        $report_head_title = strtoupper($input['report_head_title']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $get_reporthead_title = DB::select("select * from acc_report_head_title where define_head_title_code='" . $report_head_title . "'");
        if ($get_reporthead_title) {
            $reporthead_title = $get_reporthead_title[0]->define_head_title;
        } else {
            $reporthead_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_acc_type_report_head_class where company='" . $company_code . "' and report_class='" . $report_class . "' and report_head_title='" . $report_head_title . "' and assign_head_acc='" . $assign_head_acc . "' and head_acc_type='" . $head_acc_type . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'reporthead_title'     => $reporthead_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getreportclassdata_forassignacctypetorhc(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $report_class = strtoupper($input['report_class']);
        $report_head_title = strtoupper($input['report_head_title']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $get_reportclass_title = DB::select("select * from acc_report_class where define_class_code='" . $report_class . "'");
        if ($get_reportclass_title) {
            $reportclass_title = $get_reportclass_title[0]->define_class;
        } else {
            $reportclass_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_acc_type_report_head_class where company='" . $company_code . "' and report_class='" . $report_class . "' and report_head_title='" . $report_head_title . "' and assign_head_acc='" . $assign_head_acc . "' and head_acc_type='" . $head_acc_type . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'reportclass_title'     => $reportclass_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getheadofaccdata_forassignacctypetorhc(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $report_class = strtoupper($input['report_class']);
        $report_head_title = strtoupper($input['report_head_title']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $get_headofacc_title = DB::select("select * from acc_head_of_accounts where head_acc_code='" . $assign_head_acc . "'");
        if ($get_headofacc_title) {
            $headofacc_title = $get_headofacc_title[0]->head_acc;
        } else {
            $headofacc_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_acc_type_report_head_class where company='" . $company_code . "' and report_class='" . $report_class . "' and report_head_title='" . $report_head_title . "' and assign_head_acc='" . $assign_head_acc . "' and head_acc_type='" . $head_acc_type . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'headofacc_title'     => $headofacc_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getheadacctypedata_forassignacctypetorhc(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $report_class = strtoupper($input['report_class']);
        $report_head_title = strtoupper($input['report_head_title']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $get_headofacctype_title = DB::select("select * from acc_head_of_acc_type where head_of_acc_type_code='" . $head_acc_type . "'");
        if ($get_headofacctype_title) {
            $headofacctype_title = $get_headofacctype_title[0]->head_of_acc_type;
        } else {
            $headofacctype_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_acc_type_report_head_class where company='" . $company_code . "' and report_class='" . $report_class . "' and report_head_title='" . $report_head_title . "' and assign_head_acc='" . $assign_head_acc . "' and head_acc_type='" . $head_acc_type . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'headofacctype_title'     => $headofacctype_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function assignacctypetorhcEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $data = DB::table('acc_assign_acc_type_report_head_class')->select('*')->where('id', $id)->first();

        return view("accounts.finance.reporting_chart_of_acc_stru.assignacctypetorhc.edit")->with(['data' => $data]);
    }

    public function assignacctypetorhcUpdate(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company' => 'required',
                'report_head_title' => 'required',
                'report_class' => 'required',
                'assign_head_acc' => 'required',
                'head_acc_type' => 'required',
            ],
            [
                'company.required' => 'This Field is Required',
                'report_head_title.required' => 'This Field is Required',
                'report_class.required' => 'This Field is Required',
                'assign_head_acc.required' => 'This Field is Required',
                'head_acc_type.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = AssignAccountTypeReportHC::find($id);
        $edit_data->company = strtoupper($input['company']);
        $edit_data->report_head_title = strtoupper($input['report_head_title']);
        $edit_data->report_class = strtoupper($input['report_class']);
        $edit_data->assign_head_acc = strtoupper($input['assign_head_acc']);
        $edit_data->head_acc_type = strtoupper($input['head_acc_type']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/assignacctypetorhc/list')->with('status', 'Record Updated Successfully');
    }

    // Group Accounts

    public function groupaccountsList()
    {
        $data_list = DB::table('acc_group_accounts')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.groupaccounts.list', compact('data_list'));
    }

    public function groupaccountsCreate()
    {
        $data_list = DB::table('acc_group_accounts')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.groupaccounts.create', compact('data_list'));
    }

    public function groupaccountsStore(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company' => 'required',
                'chart_of_acc_id' => 'required',
                'assign_head_acc' => 'required',
                'group_acc_code' => 'required',
                'group_acc' => 'required',
            ],
            [
                'company.required' => 'This Field is Required',
                'chart_of_acc_id.required' => 'This Field is Required',
                'assign_head_acc.required' => 'This Field is Required',
                'group_acc_code.required' => 'This Field is Required',
                'group_acc.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = GroupAccounts::create(
            [
                'company' => strtoupper($data['company']),
                'chart_of_acc_id' => strtoupper($data['chart_of_acc_id']),
                'assign_head_acc' => strtoupper($data['assign_head_acc']),
                'group_acc_code' => strtoupper($data['group_acc_code']),
                'group_acc' => strtoupper($data['group_acc']),
                'created_by' => $userprofile->emp_id
            ]
        );

        return redirect('/acc/groupaccounts/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forgroupaccounts(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $group_acc_code = strtoupper($input['group_acc_code']);
        $group_acc = strtoupper($input['group_acc']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }
        //GET Head of Acc BY COMPANY
        $get_headofacc_by_companycode = DB::table('acc_head_of_accounts')->select('*')->where('assign_company', $company_code)->get();
        $headofacc_dropdown = '';
        $headofacc_dropdown .= '<option value="">Select</option>';
        foreach ($get_headofacc_by_companycode as $row) {
            $headofacc_dropdown .= '<option value="' . $row->head_acc_code . '">' . $row->head_acc . ' - (' . $row->head_acc_code . ')</option>';
        }
        //GET Head of Acc BY COMPANY
        //GET CHART OF ACC BY COMPANY
        $get_chartofacc_by_companycode = DB::table('acc_assign_chart_of_account_to_company')->select('*')->where('company_code', $company_code)->get();
        foreach ($get_chartofacc_by_companycode as $key => $value) {
            $chartofacc_id_arr[] = $value->chart_of_acc_id;
        }

        $chartofacc_dropdown_data = DB::table('acc_chart_of_account')->select('*')->whereIn('acc_id', $chartofacc_id_arr)->get();

        $chartofacc_dropdown = '';
        $chartofacc_dropdown .= '<option value="">Select</option>';
        foreach ($chartofacc_dropdown_data as $row) {
            $chartofacc_dropdown .= '<option value="' . $row->acc_id . '">' . $row->acc_title . ' - (' . $row->acc_id . ')</option>';
        }
        //GET CHART OF ACC BY COMPANY
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_group_accounts where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and group_acc_code='" . $group_acc_code . "' and assign_head_acc='" . $assign_head_acc . "' and group_acc='" . $group_acc . "'");
        $check_duplicate_2 = DB::select("select * from acc_group_accounts where group_acc_code='" . $group_acc_code . "'");
        $check_duplicate_3 = DB::select("select * from acc_group_accounts where group_acc='" . $group_acc . "'");
        if (!empty($check_duplicate)) {
            $duplicate_error = 1;
        } elseif (!empty($check_duplicate_2)) {
            $duplicate_error = 1;
        } elseif (!empty($check_duplicate_3)) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'company_title'     => $company_title,
                'headofacc_dropdown'     => $headofacc_dropdown,
                'chartofacc_dropdown'     => $chartofacc_dropdown,
                'duplicate_error'     => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }

    public function getaccounttitlebyid_forgroupaccounts(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $group_acc_code = strtoupper($input['group_acc_code']);
        $group_acc = strtoupper($input['group_acc']);
        $get_account_title = DB::select("select * from acc_chart_of_account where acc_id='" . $chart_of_acc_id . "'");
        if ($get_account_title) {
            $acc_title = $get_account_title[0]->acc_title;
        } else {
            $acc_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_group_accounts where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and group_acc_code='" . $group_acc_code . "' and assign_head_acc='" . $assign_head_acc . "' and group_acc='" . $group_acc . "'");
        $check_duplicate_2 = DB::select("select * from acc_group_accounts where group_acc_code='" . $group_acc_code . "'");
        $check_duplicate_3 = DB::select("select * from acc_group_accounts where group_acc='" . $group_acc . "'");
        if (!empty($check_duplicate)) {
            $duplicate_error = 1;
        } elseif (!empty($check_duplicate_2)) {
            $duplicate_error = 1;
        } elseif (!empty($check_duplicate_3)) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'acc_title'     => $acc_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getheadofaccdata_forgroupaccounts(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $group_acc_code = strtoupper($input['group_acc_code']);
        $group_acc = strtoupper($input['group_acc']);
        $get_headofacc_title = DB::select("select * from acc_head_of_accounts where head_acc_code='" . $assign_head_acc . "'");
        if ($get_headofacc_title) {
            $headofacc_title = $get_headofacc_title[0]->head_acc;
        } else {
            $headofacc_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_group_accounts where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and group_acc_code='" . $group_acc_code . "' and assign_head_acc='" . $assign_head_acc . "' and group_acc='" . $group_acc . "'");
        $check_duplicate_2 = DB::select("select * from acc_group_accounts where group_acc_code='" . $group_acc_code . "'");
        $check_duplicate_3 = DB::select("select * from acc_group_accounts where group_acc='" . $group_acc . "'");
        if (!empty($check_duplicate)) {
            $duplicate_error = 1;
        } elseif (!empty($check_duplicate_2)) {
            $duplicate_error = 1;
        } elseif (!empty($check_duplicate_3)) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'headofacc_title'     => $headofacc_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function checkduplicatedata_forgroupaccounts(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $group_acc_code = strtoupper($input['group_acc_code']);
        $group_acc = strtoupper($input['group_acc']);
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_group_accounts where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and group_acc_code='" . $group_acc_code . "' and assign_head_acc='" . $assign_head_acc . "' and group_acc='" . $group_acc . "'");
        $check_duplicate_2 = DB::select("select * from acc_group_accounts where group_acc_code='" . $group_acc_code . "'");
        $check_duplicate_3 = DB::select("select * from acc_group_accounts where group_acc='" . $group_acc . "'");
        if (!empty($check_duplicate)) {
            $duplicate_error = 1;
        } elseif (!empty($check_duplicate_2)) {
            $duplicate_error = 1;
        } elseif (!empty($check_duplicate_3)) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                //   'headofacc_title'     => $headofacc_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }


    public function groupaccountsEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $data = DB::table('acc_group_accounts')->select('*')->where('id', $id)->first();

        return view("accounts.finance.reporting_chart_of_acc_stru.groupaccounts.edit")->with(['data' => $data]);
    }

    public function groupaccountsUpdate(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company' => 'required',
                'chart_of_acc_id' => 'required',
                'assign_head_acc' => 'required',
                'group_acc_code' => 'required',
                'group_acc' => 'required',
            ],
            [
                'company.required' => 'This Field is Required',
                'chart_of_acc_id.required' => 'This Field is Required',
                'assign_head_acc.required' => 'This Field is Required',
                'group_acc_code.required' => 'This Field is Required',
                'group_acc.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = GroupAccounts::find($id);
        $edit_data->company = strtoupper($input['company']);
        $edit_data->chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $edit_data->assign_head_acc = strtoupper($input['assign_head_acc']);
        $edit_data->group_acc_code = strtoupper($input['group_acc_code']);
        $edit_data->group_acc = strtoupper($input['group_acc']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/groupaccounts/list')->with('status', 'Record Updated Successfully');
    }

    // Assign Group Account To Account Type

    public function assigngroupacctoacctypeList()
    {
        $data_list = DB::table('acc_assign_group_acc_to_acc_type')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.assigngroupacctoacctype.list', compact('data_list'));
    }

    public function assigngroupacctoacctypeCreate()
    {
        $data_list = DB::table('acc_assign_group_acc_to_acc_type')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.assigngroupacctoacctype.create', compact('data_list'));
    }

    public function assigngroupacctoacctypeStore(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company' => 'required',
                'report_head_title' => 'required',
                'report_class' => 'required',
                'assign_head_acc' => 'required',
                'head_acc_type' => 'required',
                'assign_group_acc' => 'required',
            ],
            [
                'company.required' => 'This Field is Required',
                'report_head_title.required' => 'This Field is Required',
                'report_class.required' => 'This Field is Required',
                'assign_head_acc.required' => 'This Field is Required',
                'head_acc_type.required' => 'This Field is Required',
                'assign_group_acc.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = AssignGroupAccountType::create(
            [
                'company' => strtoupper($data['company']),
                'report_head_title' => strtoupper($data['report_head_title']),
                'report_class' => strtoupper($data['report_class']),
                'assign_head_acc' => strtoupper($data['assign_head_acc']),
                'head_acc_type' => strtoupper($data['head_acc_type']),
                'assign_group_acc' => strtoupper($data['assign_group_acc']),
                'created_by' => $userprofile->emp_id
            ]
        );

        return redirect('/acc/assigngroupacctoacctype/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forassigngroupacctoacctype(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $report_class = strtoupper($input['report_class']);
        $report_head_title = strtoupper($input['report_head_title']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $assign_group_acc = strtoupper($input['assign_group_acc']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }
        //GET HEAD TITLE BY COMPANY
        $get_headtitle_by_companycode = DB::table('acc_report_head_title')->select('*')->where('assign_company', $company_code)->get();

        $headtitle_dropdown = '';
        $headtitle_dropdown .= '<option value="">Select</option>';
        foreach ($get_headtitle_by_companycode as $row) {
            $headtitle_dropdown .= '<option value="' . $row->define_head_title_code . '">' . $row->define_head_title . ' - (' . $row->define_head_title_code . ')</option>';
        }
        //GET HEAD TITLE BY COMPANY

        //GET Report Class BY COMPANY
        $get_reportclass_by_companycode = DB::table('acc_report_class')->select('*')->whereIn('define_class_code', ['HUBS0001', 'HUCFS0001', 'HUIS0001'])->where('assign_company', $company_code)->get();
        $reportclass_dropdown = '';
        $reportclass_dropdown .= '<option value="">Select</option>';
        foreach ($get_reportclass_by_companycode as $row) {
            $reportclass_dropdown .= '<option value="' . $row->define_class_code . '">' . $row->define_class . ' - (' . $row->define_class_code . ')</option>';
        }
        //GET Report Class BY COMPANY

        //GET Head of Acc BY COMPANY
        $get_headofacc_by_companycode = DB::table('acc_head_of_accounts')->select('*')->where('assign_company', $company_code)->get();
        $headofacc_dropdown = '';
        $headofacc_dropdown .= '<option value="">Select</option>';
        foreach ($get_headofacc_by_companycode as $row) {
            $headofacc_dropdown .= '<option value="' . $row->head_acc_code . '">' . $row->head_acc . ' - (' . $row->head_acc_code . ')</option>';
        }
        //GET Head of Acc BY COMPANY
        //GET Head Acc Type BY COMPANY
        $get_headacctype_by_companycode = DB::table('acc_head_of_acc_type')->select('*')->where('company', $company_code)->get();
        $headacctype_dropdown = '';
        $headacctype_dropdown .= '<option value="">Select</option>';
        foreach ($get_headacctype_by_companycode as $row) {
            $headacctype_dropdown .= '<option value="' . $row->head_of_acc_type_code . '">' . $row->head_of_acc_type . ' - (' . $row->head_of_acc_type_code . ')</option>';
        }
        //GET Head Acc Type BY COMPANY
        //GET Group Acc BY COMPANY
        $get_groupacc_by_companycode = DB::table('acc_group_accounts')->select('*')->where('company', $company_code)->get();
        $groupacc_dropdown = '';
        $groupacc_dropdown .= '<option value="">Select</option>';
        foreach ($get_groupacc_by_companycode as $row) {
            $groupacc_dropdown .= '<option value="' . $row->group_acc_code . '">' . $row->group_acc . ' - (' . $row->group_acc_code . ')</option>';
        }
        //GET Group Acc BY COMPANY
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_group_acc_to_acc_type where company='" . $company_code . "' and report_class='" . $report_class . "' and report_head_title='" . $report_head_title . "' and assign_head_acc='" . $assign_head_acc . "' and head_acc_type='" . $head_acc_type . "' and assign_group_acc='" . $assign_group_acc . "'");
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
                'headofacc_dropdown'     => $headofacc_dropdown,
                'reportclass_dropdown'     => $reportclass_dropdown,
                'headtitle_dropdown'     => $headtitle_dropdown,
                'headacctype_dropdown'     => $headacctype_dropdown,
                'groupacc_dropdown'     => $groupacc_dropdown,
                'duplicate_error'     => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }

    public function getreportheadtitledata_forassigngroupacctoacctype(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $report_class = strtoupper($input['report_class']);
        $report_head_title = strtoupper($input['report_head_title']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $assign_group_acc = strtoupper($input['assign_group_acc']);
        $get_reporthead_title = DB::select("select * from acc_report_head_title where define_head_title_code='" . $report_head_title . "'");
        if ($get_reporthead_title) {
            $reporthead_title = $get_reporthead_title[0]->define_head_title;
        } else {
            $reporthead_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_group_acc_to_acc_type where company='" . $company_code . "' and report_class='" . $report_class . "' and report_head_title='" . $report_head_title . "' and assign_head_acc='" . $assign_head_acc . "' and head_acc_type='" . $head_acc_type . "' and assign_group_acc='" . $assign_group_acc . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'reporthead_title'     => $reporthead_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getreportclassdata_forassigngroupacctoacctype(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $report_class = strtoupper($input['report_class']);
        $report_head_title = strtoupper($input['report_head_title']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $assign_group_acc = strtoupper($input['assign_group_acc']);
        $get_reportclass_title = DB::select("select * from acc_report_class where define_class_code='" . $report_class . "'");
        if ($get_reportclass_title) {
            $reportclass_title = $get_reportclass_title[0]->define_class;
        } else {
            $reportclass_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_group_acc_to_acc_type where company='" . $company_code . "' and report_class='" . $report_class . "' and report_head_title='" . $report_head_title . "' and assign_head_acc='" . $assign_head_acc . "' and head_acc_type='" . $head_acc_type . "' and assign_group_acc='" . $assign_group_acc . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'reportclass_title'     => $reportclass_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getheadofaccdata_forassigngroupacctoacctype(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $report_class = strtoupper($input['report_class']);
        $report_head_title = strtoupper($input['report_head_title']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $assign_group_acc = strtoupper($input['assign_group_acc']);
        $get_headofacc_title = DB::select("select * from acc_head_of_accounts where head_acc_code='" . $assign_head_acc . "'");
        if ($get_headofacc_title) {
            $headofacc_title = $get_headofacc_title[0]->head_acc;
        } else {
            $headofacc_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_group_acc_to_acc_type where company='" . $company_code . "' and report_class='" . $report_class . "' and report_head_title='" . $report_head_title . "' and assign_head_acc='" . $assign_head_acc . "' and head_acc_type='" . $head_acc_type . "' and assign_group_acc='" . $assign_group_acc . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'headofacc_title'     => $headofacc_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getheadacctypedata_forassigngroupacctoacctype(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $report_class = strtoupper($input['report_class']);
        $report_head_title = strtoupper($input['report_head_title']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $assign_group_acc = strtoupper($input['assign_group_acc']);
        $get_headofacctype_title = DB::select("select * from acc_head_of_acc_type where head_of_acc_type_code='" . $head_acc_type . "'");
        if ($get_headofacctype_title) {
            $headofacctype_title = $get_headofacctype_title[0]->head_of_acc_type;
        } else {
            $headofacctype_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_group_acc_to_acc_type where company='" . $company_code . "' and report_class='" . $report_class . "' and report_head_title='" . $report_head_title . "' and assign_head_acc='" . $assign_head_acc . "' and head_acc_type='" . $head_acc_type . "' and assign_group_acc='" . $assign_group_acc . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'headofacctype_title'     => $headofacctype_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getgroupaccdata_forassigngroupacctoacctype(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $report_class = strtoupper($input['report_class']);
        $report_head_title = strtoupper($input['report_head_title']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $assign_group_acc = strtoupper($input['assign_group_acc']);
        $get_groupacc_title = DB::select("select * from acc_group_accounts where group_acc_code='" . $assign_group_acc . "'");
        if ($get_groupacc_title) {
            $groupacc_title = $get_groupacc_title[0]->group_acc;
        } else {
            $groupacc_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_group_acc_to_acc_type where company='" . $company_code . "' and report_class='" . $report_class . "' and report_head_title='" . $report_head_title . "' and assign_head_acc='" . $assign_head_acc . "' and head_acc_type='" . $head_acc_type . "' and assign_group_acc='" . $assign_group_acc . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'groupacc_title'     => $groupacc_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function assigngroupacctoacctypeEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $data = DB::table('acc_assign_group_acc_to_acc_type')->select('*')->where('id', $id)->first();

        return view("accounts.finance.reporting_chart_of_acc_stru.assigngroupacctoacctype.edit")->with(['data' => $data]);
    }

    public function assigngroupacctoacctypeUpdate(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company' => 'required',
                'report_head_title' => 'required',
                'report_class' => 'required',
                'assign_head_acc' => 'required',
                'head_acc_type' => 'required',
                'assign_group_acc' => 'required',
            ],
            [
                'company.required' => 'This Field is Required',
                'report_head_title.required' => 'This Field is Required',
                'report_class.required' => 'This Field is Required',
                'assign_head_acc.required' => 'This Field is Required',
                'head_acc_type.required' => 'This Field is Required',
                'assign_group_acc.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }


        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = AssignGroupAccountType::find($id);
        $edit_data->company = strtoupper($input['company']);
        $edit_data->report_head_title = strtoupper($input['report_head_title']);
        $edit_data->report_class = strtoupper($input['report_class']);
        $edit_data->assign_head_acc = strtoupper($input['assign_head_acc']);
        $edit_data->head_acc_type = strtoupper($input['head_acc_type']);
        $edit_data->assign_group_acc = strtoupper($input['assign_group_acc']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/assigngroupacctoacctype/list')->with('status', 'Record Updated Successfully');
    }

    // Create Gl Accounts Nature

    public function glaccnatureList()
    {
        $data_list = DB::table('acc_gl_acc_nature')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.glaccnature.list', compact('data_list'));
    }

    public function glaccnatureCreate()
    {
        $data_list = DB::table('acc_gl_acc_nature')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.glaccnature.create', compact('data_list'));
    }

    public function glaccnatureStore(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company' => 'required',
                'chart_of_acc_id' => 'required',
                'gl_acc_nature_code' => 'required',
                'gl_acc_nature' => 'required',
            ],
            [
                'company.required' => 'This Field is Required',
                'chart_of_acc_id.required' => 'This Field is Required',
                'gl_acc_nature_code.required' => 'This Field is Required',
                'gl_acc_nature.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = GlAccountsNature::create(
            [
                'company' => strtoupper($data['company']),
                'chart_of_acc_id' => strtoupper($data['chart_of_acc_id']),
                'gl_acc_nature_code' => strtoupper($data['gl_acc_nature_code']),
                'gl_acc_nature' => strtoupper($data['gl_acc_nature']),
                'created_by' => $userprofile->emp_id
            ]
        );

        return redirect('/acc/glaccnature/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forglaccnature(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $gl_acc_nature_code = strtoupper($input['gl_acc_nature_code']);
        $gl_acc_nature = strtoupper($input['gl_acc_nature']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
            //Get Chart Of Account data by Company code
            $get_chartof_acc_ids = DB::select("select * from acc_assign_chart_of_account_to_company where company_code='" . $get_company_title[0]->company_code . "'");
            if ($get_chartof_acc_ids) {
                $chartof_acc_ids = $get_chartof_acc_ids;
            } else {
                $chartof_acc_ids = "";
            }
            foreach ($chartof_acc_ids as $key => $value) {
                $chart_of_acc_data[] = $value->chart_of_acc_id;
            }
            // dd($chart_of_acc_data);
            $assign_chart_of_acc_to_company_list = DB::table('acc_chart_of_account')->whereIn('acc_id', $chart_of_acc_data)->get();
            //Get Chart Of Account data by Company code
            //   Get Chart Of Account Title By Id
            // $get_chartofacc_title=DB::select("select * from acc_chart_of_account where acc_id='".$chartof_acc_id."'");
            // if ($get_chartofacc_title) {
            //     $chartof_acc_title=$get_chartofacc_title[0]->acc_title;
            // } else {
            //     $chartof_acc_title="";
            // }
            //   Get Chart Of Account Title By Id
        } else {
            $company_title = "";
            // $chartof_acc_title="";
            $assign_chart_of_acc_to_company_list = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_gl_acc_nature where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and gl_acc_nature_code='" . $gl_acc_nature_code . "' and gl_acc_nature='" . $gl_acc_nature . "'");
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
                'assign_chart_of_acc_to_company_list' => $assign_chart_of_acc_to_company_list,
                'duplicate_error'     => $duplicate_error
                //  'chartof_acc_title'     => $chartof_acc_title,
            ],
        ];


        return response()->json($output);
    }

    public function getchartofacctitlebyid_forglaccnature(Request $request)
    {
        $input = $request->all();
        // dd($input);
        $company_code = strtoupper($input['company_code']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $gl_acc_nature_code = strtoupper($input['gl_acc_nature_code']);
        $gl_acc_nature = strtoupper($input['gl_acc_nature']);
        //   Get Chart Of Account Title By Id
        $get_chartofacc_title = DB::select("select * from acc_chart_of_account where acc_id='" . $chart_of_acc_id . "'");
        if ($get_chartofacc_title) {
            $chartof_acc_title = $get_chartofacc_title[0]->acc_title;
        } else {
            $chartof_acc_title = "";
        }
        //   Get Chart Of Account Title By Id
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_gl_acc_nature where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and gl_acc_nature_code='" . $gl_acc_nature_code . "' and gl_acc_nature='" . $gl_acc_nature . "'");

        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate
        // dd($duplicate_error);
        $output = [
            'response' =>
            [
                'duplicate_error'     => $duplicate_error,
                'chartof_acc_title'     => $chartof_acc_title,
            ],
        ];


        return response()->json($output);
    }

    public function checkduplicatedata_forglaccnature(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $gl_acc_nature_code = strtoupper($input['gl_acc_nature_code']);
        $gl_acc_nature = strtoupper($input['gl_acc_nature']);
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_gl_acc_nature where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and gl_acc_nature_code='" . $gl_acc_nature_code . "' and gl_acc_nature='" . $gl_acc_nature . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                //   'headofacc_title'     => $headofacc_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function glaccnatureEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $data = DB::table('acc_gl_acc_nature')->select('*')->where('id', $id)->first();

        return view("accounts.finance.reporting_chart_of_acc_stru.glaccnature.edit")->with(['data' => $data]);
    }

    public function glaccnatureUpdate(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company' => 'required',
                'chart_of_acc_id' => 'required',
                'gl_acc_nature_code' => 'required',
                'gl_acc_nature' => 'required',
            ],
            [
                'company.required' => 'This Field is Required',
                'chart_of_acc_id.required' => 'This Field is Required',
                'gl_acc_nature_code.required' => 'This Field is Required',
                'gl_acc_nature.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = GlAccountsNature::find($id);
        $edit_data->company = strtoupper($input['company']);
        $edit_data->chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $edit_data->gl_acc_nature_code = strtoupper($input['gl_acc_nature_code']);
        $edit_data->gl_acc_nature = strtoupper($input['gl_acc_nature']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/glaccnature/list')->with('status', 'Record Updated Successfully');
    }

    // Create Gl Account Coding Range For Auto Code Creation

    public function glaccautocodecreationList()
    {
        // dd('Testing');
        $data_list = DB::table('acc_gl_acc_coding_range')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.glaccautocodecreation.list', compact('data_list'));
    }

    public function glaccautocodecreationCreate()
    {
        $data_list = DB::table('acc_gl_acc_coding_range')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.glaccautocodecreation.create', compact('data_list'));
    }

    public function glaccautocodecreationStore(Request $request)
    {
        // dd('Testing');
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company' => 'required',
                'head_acc_type' => 'required',
                'range_from' => 'required',
                'range_to' => 'required'
            ],
            [
                'company.required' => 'This Field is Required',
                'head_acc_type.required' => 'This Field is Required',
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
        $check_and_validate = DB::table('acc_gl_acc_coding_range')->where('company', $data['company'])->where('head_acc_type', $data['head_acc_type'])->where('status', 'Active')->first();
        if ($check_and_validate) {
            $get_company_title = DB::select("select * from acc_companies where company_code='" . $check_and_validate->company . "'");
            if ($get_company_title) {
                $company_title = $get_company_title[0]->company_name;
            } else {
                $company_title = "";
            }
            $get_headofacctype_code = DB::select("select * from acc_head_of_acc_type where head_of_acc_type_code='" . $check_and_validate->head_acc_type . "'");
            if ($get_headofacctype_code) {
                $headofacctype_title = $get_headofacctype_code[0]->head_of_acc_type;
            } else {
                $headofacctype_title = "";
            }
            $data_errors['id'] = $check_and_validate->id;
            $data_errors['company_code'] = $check_and_validate->company;
            $data_errors['company_title'] = $company_title;
            $data_errors['head_acc_type_code'] = $check_and_validate->head_acc_type;
            $data_errors['head_acc_type_title'] = $headofacctype_title;
            $data_errors['range_from'] = $check_and_validate->range_from;
            $data_errors['range_to'] = $check_and_validate->range_to;

            return redirect('/acc/glaccautocodecreation/create')->with('data_errors', $data_errors);
        }
        //Check and Validate
        if (!isset($data['status'])) {
            $status = "Not Active";
        } else {
            $status = "Active";
        }
        $save_data = GLAccountCodeRange::create(
            [
                'company' => strtoupper($data['company']),
                'head_acc_type' => strtoupper($data['head_acc_type']),
                'range_from' => strtoupper($data['range_from']),
                'range_to' => strtoupper($data['range_to']),
                'status' => $status,
                'created_by' => $userprofile->emp_id
            ]
        );

        return redirect('/acc/glaccautocodecreation/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forglaccautocodecreation(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $range_from = strtoupper($input['range_from']);
        $range_to = strtoupper($input['range_to']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }
        //GET Head Acc Type BY COMPANY
        $get_headacctype_by_companycode = DB::table('acc_head_of_acc_type')->select('*')->where('company', $company_code)->get();
        $headacctype_dropdown = '';
        $headacctype_dropdown .= '<option value="">Select</option>';
        foreach ($get_headacctype_by_companycode as $row) {
            $headacctype_dropdown .= '<option value="' . $row->head_of_acc_type_code . '">' . $row->head_of_acc_type . ' - (' . $row->head_of_acc_type_code . ')</option>';
        }
        //GET Head Acc Type BY COMPANY
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_gl_acc_coding_range where company='" . $company_code . "' and head_acc_type='" . $head_acc_type . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "' and status='Active'");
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
                'headacctype_dropdown'     => $headacctype_dropdown,
                'duplicate_error'     => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }

    public function getheadacctypedata_forglaccautocodecreation(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $range_from = strtoupper($input['range_from']);
        $range_to = strtoupper($input['range_to']);
        $get_headofacctype_code = DB::select("select * from acc_head_of_acc_type where head_of_acc_type_code='" . $head_acc_type . "'");
        if ($get_headofacctype_code) {
            $headofacctype_code = $get_headofacctype_code[0]->head_of_acc_type;
        } else {
            $headofacctype_code = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_gl_acc_coding_range where company='" . $company_code . "' and head_acc_type='" . $head_acc_type . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "' and status='Active'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'headofacctype_code'     => $headofacctype_code,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function checkduplicatedata_forglaccautocodecreation(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $range_from = strtoupper($input['range_from']);
        $range_to = strtoupper($input['range_to']);
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_gl_acc_coding_range where company='" . $company_code . "' and head_acc_type='" . $head_acc_type . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "' and status='Active'");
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

    public function glaccautocodecreationEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $data = DB::table('acc_gl_acc_coding_range')->select('*')->where('id', $id)->first();

        return view("accounts.finance.reporting_chart_of_acc_stru.glaccautocodecreation.edit")->with(['data' => $data]);
    }

    public function glaccautocodecreationUpdate(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company' => 'required',
                'head_acc_type' => 'required',
                'range_from' => 'required',
                'range_to' => 'required'
            ],
            [
                'company.required' => 'This Field is Required',
                'head_acc_type.required' => 'This Field is Required',
                'range_from.required' => 'This Field is Required',
                'range_to.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        //Check and Validate
        if (isset($input['status'])) {
            $check_and_validate = DB::table('acc_gl_acc_coding_range')->where('company', $input['company'])->where('head_acc_type', $input['head_acc_type'])->where('status', 'Active')->first();
            if ($check_and_validate) {
                $get_company_title = DB::select("select * from acc_companies where company_code='" . $check_and_validate->company . "'");
                if ($get_company_title) {
                    $company_title = $get_company_title[0]->company_name;
                } else {
                    $company_title = "";
                }
                $get_headofacctype_code = DB::select("select * from acc_head_of_acc_type where head_of_acc_type_code='" . $check_and_validate->head_acc_type . "'");
                if ($get_headofacctype_code) {
                    $headofacctype_title = $get_headofacctype_code[0]->head_of_acc_type;
                } else {
                    $headofacctype_title = "";
                }
                $data_errors['id'] = $check_and_validate->id;
                $data_errors['company_code'] = $check_and_validate->company;
                $data_errors['company_title'] = $company_title;
                $data_errors['head_acc_type_code'] = $check_and_validate->head_acc_type;
                $data_errors['head_acc_type_title'] = $headofacctype_title;
                $data_errors['range_from'] = $check_and_validate->range_from;
                $data_errors['range_to'] = $check_and_validate->range_to;

                return back()->with('data_errors', $data_errors);
            }
        }
        //Check and Validate
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = GLAccountCodeRange::find($id);
        $edit_data->company = strtoupper($input['company']);
        $edit_data->head_acc_type = strtoupper($input['head_acc_type']);
        $edit_data->range_from = strtoupper($input['range_from']);
        $edit_data->range_to = strtoupper($input['range_to']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/glaccautocodecreation/list')->with('status', 'Record Updated Successfully');
    }

    // Create Sub Gl Account Coding Range For Auto Code Creation

    public function subglaccautocodecreationList()
    {
        // dd('Testing');
        $data_list = DB::table('acc_sub_gl_acc_coding_range')
            ->join('acc_chart_of_account', 'acc_chart_of_account.acc_id', '=', 'acc_sub_gl_acc_coding_range.chart_of_acc_id')
            ->join('acc_head_of_acc_type', 'acc_head_of_acc_type.head_of_acc_type_code', '=', 'acc_sub_gl_acc_coding_range.head_acc_type')
            ->select('acc_sub_gl_acc_coding_range.*', 'acc_chart_of_account.acc_title', 'acc_head_of_acc_type.head_of_acc_type')
            ->where('acc_sub_gl_acc_coding_range.status', 'Active')
            ->orderBy('acc_sub_gl_acc_coding_range.id', 'DESC')
            ->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.subglaccautocodecreation.list', compact('data_list'));
    }

    public function subglaccautocodecreationCreate()
    {
        $data_list = DB::table('acc_sub_gl_acc_coding_range')
            ->join('acc_chart_of_account', 'acc_chart_of_account.acc_id', '=', 'acc_sub_gl_acc_coding_range.chart_of_acc_id')
            ->join('acc_head_of_acc_type', 'acc_head_of_acc_type.head_of_acc_type_code', '=', 'acc_sub_gl_acc_coding_range.head_acc_type')
            ->select('acc_sub_gl_acc_coding_range.*', 'acc_chart_of_account.acc_title', 'acc_head_of_acc_type.head_of_acc_type')
            ->where('acc_sub_gl_acc_coding_range.status', 'Active')
            ->orderBy('acc_sub_gl_acc_coding_range.id', 'DESC')
            ->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.subglaccautocodecreation.create', compact('data_list'));
    }

    public function subglaccautocodecreationStore(Request $request)
    {
        // dd($request);
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company' => 'required',
                'chart_of_acc_id' => 'required',
                'head_acc_type' => 'required',
                'range_from' => 'required',
                'range_to' => 'required'
            ],
            [
                'company.required' => 'This Field is Required',
                'chart_of_acc_id.required' => 'This Field is Required',
                'head_acc_type.required' => 'This Field is Required',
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
        $check_and_validate = DB::table('acc_sub_gl_acc_coding_range')->where('company', $data['company'])->where('chart_of_acc_id', $data['chart_of_acc_id'])->where('head_acc_type', $data['head_acc_type'])->where('status', 'Active')->first();
        if ($check_and_validate) {
            $get_company_title = DB::select("select * from acc_companies where company_code='" . $check_and_validate->company . "'");
            if ($get_company_title) {
                $company_title = $get_company_title[0]->company_name;
            } else {
                $company_title = "";
            }
            $get_headofacctype_code = DB::select("select * from acc_head_of_acc_type where head_of_acc_type_code='" . $check_and_validate->head_acc_type . "'");
            if ($get_headofacctype_code) {
                $headofacctype_title = $get_headofacctype_code[0]->head_of_acc_type;
            } else {
                $headofacctype_title = "";
            }
            $data_errors['id'] = $check_and_validate->id;
            $data_errors['company_code'] = $check_and_validate->company;
            $data_errors['company_title'] = $company_title;
            $data_errors['head_acc_type_code'] = $check_and_validate->head_acc_type;
            $data_errors['head_acc_type_title'] = $headofacctype_title;
            $data_errors['range_from'] = $check_and_validate->range_from;
            $data_errors['range_to'] = $check_and_validate->range_to;

            return redirect('/acc/subglaccautocodecreation/create')->with('data_errors', $data_errors);
        }
        //Check and Validate
        if (!isset($data['status'])) {
            $status = "Not Active";
        } else {
            $status = "Active";
        }
        $save_data = SubGLAccountCodeRange::create(
            [
                'company' => strtoupper($data['company']),
                'chart_of_acc_id' => strtoupper($data['chart_of_acc_id']),
                'head_acc_type' => strtoupper($data['head_acc_type']),
                'range_from' => strtoupper($data['range_from']),
                'range_to' => strtoupper($data['range_to']),
                'status' => $status,
                'created_by' => $userprofile->emp_id
            ]
        );

        return redirect('/acc/subglaccautocodecreation/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forsubglaccautocodecreation(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $range_from = strtoupper($input['range_from']);
        $range_to = strtoupper($input['range_to']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;

            //Get Chart Of Account data by Company code
            if ($get_company_title[0]->company_code) {
                $chartof_acc_ids = DB::select("select * from acc_assign_chart_of_account_to_company where company_code='" . $get_company_title[0]->company_code . "'");
            } else {
                $chartof_acc_ids = "";
            }
            foreach ($chartof_acc_ids as $key => $value) {
                $chart_of_acc_data[] = $value->chart_of_acc_id;
            }
            if (isset($chart_of_acc_data)) {
                $assign_chart_of_acc_to_company_list = DB::table('acc_chart_of_account')->whereIn('acc_id', $chart_of_acc_data)->get();
            } else {
                $assign_chart_of_acc_to_company_list = "";
            }

            //   Get Chart Of Account Title By Id
        } else {
            $company_title = "";
            // $chartof_acc_title="";
            $assign_chart_of_acc_to_company_list = "";
        }
        //GET Head Acc Type BY COMPANY
        $get_headacctype_by_companycode = DB::table('acc_head_of_acc_type')->select('*')->where('company', $company_code)->get();
        $headacctype_dropdown = '';
        $headacctype_dropdown .= '<option value="">Select</option>';
        foreach ($get_headacctype_by_companycode as $row) {
            $headacctype_dropdown .= '<option value="' . $row->head_of_acc_type_code . '">' . $row->head_of_acc_type . ' - (' . $row->head_of_acc_type_code . ')</option>';
        }
        //GET Head Acc Type BY COMPANY
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_sub_gl_acc_coding_range where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and head_acc_type='" . $head_acc_type . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "' and status='Active'");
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
                'headacctype_dropdown'     => $headacctype_dropdown,
                'assign_chart_of_acc_to_company_list' => $assign_chart_of_acc_to_company_list,
                'duplicate_error'     => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }

    public function getchartofacctitlebyid_forsubglaccautocodecreation(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $range_from = strtoupper($input['range_from']);
        $range_to = strtoupper($input['range_to']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $get_chartofacc_title = DB::select("select * from acc_chart_of_account where acc_id='" . $chart_of_acc_id . "'");
        if ($get_chartofacc_title) {
            $chartof_acc_title = $get_chartofacc_title[0]->acc_title;
        } else {
            $chartof_acc_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_sub_gl_acc_coding_range where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and head_acc_type='" . $head_acc_type . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "' and status='Active'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'chartof_acc_title'     => $chartof_acc_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getheadacctypedata_forsubglaccautocodecreation(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $range_from = strtoupper($input['range_from']);
        $range_to = strtoupper($input['range_to']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $get_headofacctype_code = DB::select("select * from acc_head_of_acc_type where head_of_acc_type_code='" . $head_acc_type . "'");
        if ($get_headofacctype_code) {
            $headofacctype_code = $get_headofacctype_code[0]->head_of_acc_type;
        } else {
            $headofacctype_code = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_sub_gl_acc_coding_range where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and head_acc_type='" . $head_acc_type . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "' and status='Active'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'headofacctype_code'     => $headofacctype_code,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function checkduplicatedata_forsubglaccautocodecreation(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $range_from = strtoupper($input['range_from']);
        $range_to = strtoupper($input['range_to']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_sub_gl_acc_coding_range where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and head_acc_type='" . $head_acc_type . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "' and status='Active'");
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

    public function subglaccautocodecreationEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        // $data = DB::table('acc_sub_gl_acc_coding_range')->select('*')->where('id',$id)->first();
        $data = DB::table('acc_sub_gl_acc_coding_range')
            ->join('acc_chart_of_account', 'acc_chart_of_account.acc_id', '=', 'acc_sub_gl_acc_coding_range.chart_of_acc_id')
            ->join('acc_head_of_acc_type', 'acc_head_of_acc_type.head_of_acc_type_code', '=', 'acc_sub_gl_acc_coding_range.head_acc_type')
            ->select('acc_sub_gl_acc_coding_range.*', 'acc_chart_of_account.acc_title', 'acc_head_of_acc_type.head_of_acc_type')
            ->where('acc_sub_gl_acc_coding_range.id', $id)
            ->orderBy('acc_sub_gl_acc_coding_range.id', 'DESC')
            ->first();
        // dd($data);
        return view("accounts.finance.reporting_chart_of_acc_stru.subglaccautocodecreation.edit")->with(['data' => $data]);
    }

    public function subglaccautocodecreationUpdate(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company' => 'required',
                'head_acc_type' => 'required',
                'range_from' => 'required',
                'range_to' => 'required',
                'chart_of_acc_id' => 'required',
            ],
            [
                'company.required' => 'This Field is Required',
                'head_acc_type.required' => 'This Field is Required',
                'range_from.required' => 'This Field is Required',
                'range_to.required' => 'This Field is Required',
                'chart_of_acc_id.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        //Check and Validate
        if (isset($input['status'])) {
            $check_and_validate = DB::table('acc_sub_gl_acc_coding_range')->where('company', $input['company'])->where('chart_of_acc_id', $input['chart_of_acc_id'])->where('head_acc_type', $input['head_acc_type'])->where('status', 'Active')->first();
            if ($check_and_validate) {
                $get_company_title = DB::select("select * from acc_companies where company_code='" . $check_and_validate->company . "'");
                if ($get_company_title) {
                    $company_title = $get_company_title[0]->company_name;
                } else {
                    $company_title = "";
                }
                $get_headofacctype_code = DB::select("select * from acc_head_of_acc_type where head_of_acc_type_code='" . $check_and_validate->head_acc_type . "'");
                if ($get_headofacctype_code) {
                    $headofacctype_title = $get_headofacctype_code[0]->head_of_acc_type;
                } else {
                    $headofacctype_title = "";
                }
                $data_errors['id'] = $check_and_validate->id;
                $data_errors['company_code'] = $check_and_validate->company;
                $data_errors['company_title'] = $company_title;
                $data_errors['head_acc_type_code'] = $check_and_validate->head_acc_type;
                $data_errors['head_acc_type_title'] = $headofacctype_title;
                $data_errors['range_from'] = $check_and_validate->range_from;
                $data_errors['range_to'] = $check_and_validate->range_to;

                return back()->with('data_errors', $data_errors);
            }
        }
        //Check and Validate
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = SubGLAccountCodeRange::find($id);
        $edit_data->company = strtoupper($input['company']);
        $edit_data->chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $edit_data->head_acc_type = strtoupper($input['head_acc_type']);
        $edit_data->range_from = strtoupper($input['range_from']);
        $edit_data->range_to = strtoupper($input['range_to']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/subglaccautocodecreation/list')->with('status', 'Record Updated Successfully');
    }

    //Assign Number Range To Department For Auto Code Creation ID

    public function assignnorangedeptacodecList()
    {
        // dd('Testing');
        $data_list = DB::table('acc_assign_no_range_dept_acodec')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.assignnorangedeptacodec.list', compact('data_list'));
    }

    public function assignnorangedeptacodecCreate()
    {
        $data_list = DB::table('acc_assign_no_range_dept_acodec')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.assignnorangedeptacodec.create', compact('data_list'));
    }

    public function assignnorangedeptacodecStore(Request $request)
    {
        // dd('Testing');
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company' => 'required',
                'faculty_functionalarea' => 'required',
                'range_from' => 'required',
                'range_to' => 'required'
            ],
            [
                'company.required' => 'This Field is Required',
                'faculty_functionalarea.required' => 'This Field is Required',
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
        // if (isset($input['status'])) {
        $check_and_validate = DB::table('acc_assign_no_range_dept_acodec')->where('company', $data['company'])->where('faculty_functionalarea', $data['faculty_functionalarea'])->where('status', 'Active')->first();
        if ($check_and_validate) {
            $get_company_title = DB::select("select * from acc_companies where company_code='" . $check_and_validate->company . "'");
            if ($get_company_title) {
                $company_title = $get_company_title[0]->company_name;
            } else {
                $company_title = "";
            }
            $get_faculty_functionalarea = DB::select("select * from acc_head_of_acc_type where head_of_acc_type_code='" . $check_and_validate->faculty_functionalarea . "'");
            if ($get_faculty_functionalarea) {
                $faculty_functionalarea_title = $get_faculty_functionalarea[0]->head_of_acc_type;
            } else {
                $faculty_functionalarea_title = "";
            }
            $data_errors['id'] = $check_and_validate->id;
            $data_errors['company_code'] = $check_and_validate->company;
            $data_errors['company_title'] = $company_title;
            $data_errors['faculty_functionalarea_code'] = $check_and_validate->faculty_functionalarea;
            $data_errors['faculty_functionalarea_title'] = $faculty_functionalarea_title;
            $data_errors['range_from'] = $check_and_validate->range_from;
            $data_errors['range_to'] = $check_and_validate->range_to;

            return back()->with('data_errors', $data_errors);
        }
        // }
        //Check and Validate
        if (!isset($data['status'])) {
            $status = "Not Active";
        } else {
            $status = "Active";
        }
        $save_data = AssignNoRangeDeptACodeC::create(
            [
                'company' => strtoupper($data['company']),
                'faculty_functionalarea' => strtoupper($data['faculty_functionalarea']),
                'range_from' => strtoupper($data['range_from']),
                'range_to' => strtoupper($data['range_to']),
                'status' => $status,
                'created_by' => $userprofile->emp_id
            ]
        );

        return redirect('/acc/assignnorangedeptacodec/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forassignnorangedeptacodec(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $faculty_functionalarea = strtoupper($input['faculty_functionalarea']);
        $range_from = strtoupper($input['range_from']);
        $range_to = strtoupper($input['range_to']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }
        //GET FACULTYIES
        $get_faculty_by_companycode = DB::table('acc_faculties')->select('*')->where('company_code', $company_code)->get();
        $faculty_dropdown = '';
        $faculty_dropdown .= '<option value="">Select Faculty</option>';
        foreach ($get_faculty_by_companycode as $row) {
            $faculty_dropdown .= '<option value="' . $row->faculty_code . '">' . $row->faculty_name . ' - (' . $row->faculty_code . ')</option>';
        }
        //GET FACULTYIES
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_no_range_dept_acodec where company='" . $company_code . "' and faculty_functionalarea='" . $faculty_functionalarea . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "' and status='Active'");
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
                'faculty_dropdown'     => $faculty_dropdown,
                'duplicate_error'     => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }

    public function getfacultyfunctionalareadata_forassignnorangedeptacodec(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $faculty_functionalarea = strtoupper($input['faculty_functionalarea']);
        $range_from = strtoupper($input['range_from']);
        $range_to = strtoupper($input['range_to']);
        $get_faculty_functionalarea = DB::select("select * from acc_faculties where faculty_code='" . $faculty_functionalarea . "'");
        if ($get_faculty_functionalarea) {
            $faculty_functionalarea_title = $get_faculty_functionalarea[0]->faculty_name;
        } else {
            $faculty_functionalarea_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_no_range_dept_acodec where company='" . $company_code . "' and faculty_functionalarea='" . $faculty_functionalarea . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "' and status='Active'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'faculty_functionalarea_title'     => $faculty_functionalarea_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function checkduplicatedata_forassignnorangedeptacodec(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $faculty_functionalarea = strtoupper($input['faculty_functionalarea']);
        $range_from = strtoupper($input['range_from']);
        $range_to = strtoupper($input['range_to']);
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_no_range_dept_acodec where company='" . $company_code . "' and faculty_functionalarea='" . $faculty_functionalarea . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "' and status='Active'");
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

    public function assignnorangedeptacodecEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $data = DB::table('acc_assign_no_range_dept_acodec')->select('*')->where('id', $id)->first();

        return view("accounts.finance.reporting_chart_of_acc_stru.assignnorangedeptacodec.edit")->with(['data' => $data]);
    }

    public function assignnorangedeptacodecUpdate(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company' => 'required',
                'faculty_functionalarea' => 'required',
                'range_from' => 'required',
                'range_to' => 'required'
            ],
            [
                'company.required' => 'This Field is Required',
                'faculty_functionalarea.required' => 'This Field is Required',
                'range_from.required' => 'This Field is Required',
                'range_to.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        //Check and Validate
        if (isset($input['status'])) {
            $check_and_validate = DB::table('acc_assign_no_range_dept_acodec')->where('company', $input['company'])->where('faculty_functionalarea', $input['faculty_functionalarea'])->where('status', 'Active')->first();
            if ($check_and_validate) {
                $get_company_title = DB::select("select * from acc_companies where company_code='" . $check_and_validate->company . "'");
                if ($get_company_title) {
                    $company_title = $get_company_title[0]->company_name;
                } else {
                    $company_title = "";
                }
                $get_faculty_functionalarea = DB::select("select * from acc_faculties where faculty_code='" . $check_and_validate->faculty_functionalarea . "'");
                if ($get_faculty_functionalarea) {
                    $faculty_functionalarea_title = $get_faculty_functionalarea[0]->faculty_name;
                } else {
                    $faculty_functionalarea_title = "";
                }
                $data_errors['id'] = $check_and_validate->id;
                $data_errors['company_code'] = $check_and_validate->company;
                $data_errors['company_title'] = $company_title;
                $data_errors['faculty_functionalarea_code'] = $check_and_validate->faculty_functionalarea;
                $data_errors['faculty_functionalarea_title'] = $faculty_functionalarea_title;
                $data_errors['range_from'] = $check_and_validate->range_from;
                $data_errors['range_to'] = $check_and_validate->range_to;

                return back()->with('data_errors', $data_errors);
            }
        }
        //Check and Validate
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = AssignNoRangeDeptACodeC::find($id);
        $edit_data->company = strtoupper($input['company']);
        $edit_data->faculty_functionalarea = strtoupper($input['faculty_functionalarea']);
        $edit_data->range_from = strtoupper($input['range_from']);
        $edit_data->range_to = strtoupper($input['range_to']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/assignnorangedeptacodec/list')->with('status', 'Record Updated Successfully');
    }

    //Assign Number Range To Group of Department For Auto Code Creation ID

    public function assignnorangegroupdeptacodecList()
    {
        // dd('Testing');
        $data_list = DB::table('acc_assign_no_range_group_dept_acodec')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.assignnorangegroupdeptacodec.list', compact('data_list'));
    }

    public function assignnorangegroupdeptacodecCreate()
    {
        $data_list = DB::table('acc_assign_no_range_group_dept_acodec')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.assignnorangegroupdeptacodec.create', compact('data_list'));
    }

    public function assignnorangegroupdeptacodecStore(Request $request)
    {
        // dd('Testing');
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company' => 'required',
                'faculty_functionalarea' => 'required',
                'range_from' => 'required',
                'range_to' => 'required'
            ],
            [
                'company.required' => 'This Field is Required',
                'faculty_functionalarea.required' => 'This Field is Required',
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
        // if (isset($input['status'])) {
        $check_and_validate = DB::table('acc_assign_no_range_group_dept_acodec')->where('company', $data['company'])->where('faculty_functionalarea', $data['faculty_functionalarea'])->where('status', 'Active')->first();
        if ($check_and_validate) {
            $get_company_title = DB::select("select * from acc_companies where company_code='" . $check_and_validate->company . "'");
            if ($get_company_title) {
                $company_title = $get_company_title[0]->company_name;
            } else {
                $company_title = "";
            }
            $get_faculty_functionalarea = DB::select("select * from acc_faculties where faculty_code='" . $check_and_validate->faculty_functionalarea . "'");
            if ($get_faculty_functionalarea) {
                $faculty_functionalarea_title = $get_faculty_functionalarea[0]->faculty_name;
            } else {
                $faculty_functionalarea_title = "";
            }
            $data_errors['id'] = $check_and_validate->id;
            $data_errors['company_code'] = $check_and_validate->company;
            $data_errors['company_title'] = $company_title;
            $data_errors['faculty_functionalarea_code'] = $check_and_validate->faculty_functionalarea;
            $data_errors['faculty_functionalarea_title'] = $faculty_functionalarea_title;
            $data_errors['range_from'] = $check_and_validate->range_from;
            $data_errors['range_to'] = $check_and_validate->range_to;

            return back()->with('data_errors', $data_errors);
        }
        // }
        //Check and Validate
        if (!isset($data['status'])) {
            $status = "Not Active";
        } else {
            $status = "Active";
        }
        $save_data = AssignNoRangeGroupDeptACodeC::create(
            [
                'company' => strtoupper($data['company']),
                'faculty_functionalarea' => strtoupper($data['faculty_functionalarea']),
                'range_from' => strtoupper($data['range_from']),
                'range_to' => strtoupper($data['range_to']),
                'status' => $status,
                'created_by' => $userprofile->emp_id
            ]
        );

        return redirect('/acc/assignnorangegroupdeptacodec/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forassignnorangegroupdeptacodec(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $faculty_functionalarea = strtoupper($input['faculty_functionalarea']);
        $range_from = strtoupper($input['range_from']);
        $range_to = strtoupper($input['range_to']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }
        //GET FACULTYIES
        $get_faculty_by_companycode = DB::table('acc_faculties')->select('*')->where('company_code', $company_code)->get();
        $faculty_dropdown = '';
        $faculty_dropdown .= '<option value="">Select Faculty</option>';
        foreach ($get_faculty_by_companycode as $row) {
            $faculty_dropdown .= '<option value="' . $row->faculty_code . '">' . $row->faculty_name . ' - (' . $row->faculty_code . ')</option>';
        }
        //GET FACULTYIES
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_no_range_group_dept_acodec where company='" . $company_code . "' and faculty_functionalarea='" . $faculty_functionalarea . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "' and status='Active'");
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
                'faculty_dropdown'     => $faculty_dropdown,
                'duplicate_error'     => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }

    public function getfacultyfunctionalareadata_forassignnorangegroupdeptacodec(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $faculty_functionalarea = strtoupper($input['faculty_functionalarea']);
        $range_from = strtoupper($input['range_from']);
        $range_to = strtoupper($input['range_to']);
        $get_faculty_functionalarea = DB::select("select * from acc_faculties where faculty_code='" . $faculty_functionalarea . "'");

        if ($get_faculty_functionalarea) {
            $faculty_functionalarea_title = $get_faculty_functionalarea[0]->faculty_name;
        } else {
            $faculty_functionalarea_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_no_range_group_dept_acodec where company='" . $company_code . "' and faculty_functionalarea='" . $faculty_functionalarea . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "' and status='Active'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'faculty_functionalarea_title'     => $faculty_functionalarea_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function checkduplicatedata_forassignnorangegroupdeptacodec(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $faculty_functionalarea = strtoupper($input['faculty_functionalarea']);
        $range_from = strtoupper($input['range_from']);
        $range_to = strtoupper($input['range_to']);
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_no_range_group_dept_acodec where company='" . $company_code . "' and faculty_functionalarea='" . $faculty_functionalarea . "' and range_from='" . $range_from . "' and range_to='" . $range_to . "' and status='Active'");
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

    public function assignnorangegroupdeptacodecEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $data = DB::table('acc_assign_no_range_group_dept_acodec')->select('*')->where('id', $id)->first();

        return view("accounts.finance.reporting_chart_of_acc_stru.assignnorangegroupdeptacodec.edit")->with(['data' => $data]);
    }

    public function assignnorangegroupdeptacodecUpdate(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company' => 'required',
                'faculty_functionalarea' => 'required',
                'range_from' => 'required',
                'range_to' => 'required'
            ],
            [
                'company.required' => 'This Field is Required',
                'faculty_functionalarea.required' => 'This Field is Required',
                'range_from.required' => 'This Field is Required',
                'range_to.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        //Check and Validate
        if (isset($input['status'])) {
            $check_and_validate = DB::table('acc_assign_no_range_group_dept_acodec')->where('company', $input['company'])->where('faculty_functionalarea', $input['faculty_functionalarea'])->where('status', 'Active')->first();
            if ($check_and_validate) {
                $get_company_title = DB::select("select * from acc_companies where company_code='" . $check_and_validate->company . "'");
                if ($get_company_title) {
                    $company_title = $get_company_title[0]->company_name;
                } else {
                    $company_title = "";
                }
                $get_faculty_functionalarea = DB::select("select * from acc_faculties where faculty_code='" . $check_and_validate->faculty_functionalarea . "'");
                if ($get_faculty_functionalarea) {
                    $faculty_functionalarea_title = $get_faculty_functionalarea[0]->faculty_name;
                } else {
                    $faculty_functionalarea_title = "";
                }
                $data_errors['id'] = $check_and_validate->id;
                $data_errors['company_code'] = $check_and_validate->company;
                $data_errors['company_title'] = $company_title;
                $data_errors['faculty_functionalarea_code'] = $check_and_validate->faculty_functionalarea;
                $data_errors['faculty_functionalarea_title'] = $faculty_functionalarea_title;
                $data_errors['range_from'] = $check_and_validate->range_from;
                $data_errors['range_to'] = $check_and_validate->range_to;

                return back()->with('data_errors', $data_errors);
            }
        }
        //Check and Validate
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = AssignNoRangeGroupDeptACodeC::find($id);
        $edit_data->company = strtoupper($input['company']);
        $edit_data->faculty_functionalarea = strtoupper($input['faculty_functionalarea']);
        $edit_data->range_from = strtoupper($input['range_from']);
        $edit_data->range_to = strtoupper($input['range_to']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/assignnorangegroupdeptacodec/list')->with('status', 'Record Updated Successfully');
    }

    // Create GL Accounts

    public function glaccountsList()
    {
        // dd('Testing');
        // $data_list=DB::table('acc_gl_accounts')->where('status','Active')->orderby('id','DESC')->get();
        $data_list = DB::select("select company,(select company_name from acc_companies where company_code=a.company) as company_title,chart_of_acc_id,(select acc_title from acc_chart_of_account where acc_id=a.chart_of_acc_id) as chart_of_acc_title,report_head_title,(select define_head_title from acc_report_head_title where define_head_title_code=a.report_head_title) as report_head_title_title,
        report_class,(select define_class from acc_report_class where define_class_code=a.report_class) as report_class_title,
        p_head_acc,(select particulars_class from acc_particulars_for_report_class where particulars_code=a.p_head_acc) as p_head_acc_title,
        assign_head_acc,(select head_acc from acc_head_of_accounts where head_acc_code=a.assign_head_acc) as head_acc_title,
        head_acc_type,(select head_of_acc_type from acc_head_of_acc_type b where head_of_acc_type_code=a.head_acc_type) as head_acc_type_title,
        gl_acc_nature_code,(select gl_acc_nature from acc_gl_acc_nature where gl_acc_nature_code=a.gl_acc_nature_code) as gl_acc_nature_title,
        group_acc_is_bs,(select group_acc from acc_group_accounts where group_acc_code=a.group_acc_is_bs) as group_acc_is_bs_title,gl_acc_code,gl_acc,created_at,status,id
        from acc_gl_accounts a");
        return view('accounts.finance.reporting_chart_of_acc_stru.glaccounts.list', compact('data_list'));
    }

    public function glaccountsreport()
    {
        // dd('Testing');
        // $data_list=DB::table('acc_gl_accounts')->where('status','Active')->orderby('id','DESC')->get();

        return view('accounts.finance.reporting_chart_of_acc_stru.glaccounts.report');
    }


    public function glaccountsreport_pdf()
    {

        $data = [
            'pcv' => 1
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.reporting_chart_of_acc_stru.glaccounts.report_pdf', $data);

        return $pdf->stream('chart_of_acc_gl.pdf');
    }


    public function subglaccountsreport_pdf()
    {

        $data = [
            'pcv' => 1
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.reporting_chart_of_acc_stru.subglaccounts.report_pdf', $data);

        return $pdf->stream('chart_of_acc_subgl.pdf');
    }

    public function glaccountsCreate()
    {
        // $data_list=DB::table('acc_gl_accounts')->where('status','Active')->orderby('id','DESC')->get();
        $data_list = DB::select("select company,(select company_name from acc_companies where company_code=a.company) as company_title,chart_of_acc_id,(select acc_title from acc_chart_of_account where acc_id=a.chart_of_acc_id) as chart_of_acc_title,report_head_title,(select define_head_title from acc_report_head_title where define_head_title_code=a.report_head_title) as report_head_title_title,
        report_class,(select define_class from acc_report_class where define_class_code=a.report_class) as report_class_title,
        p_head_acc,(select particulars_class from acc_particulars_for_report_class where particulars_code=a.p_head_acc) as p_head_acc_title,
        assign_head_acc,(select head_acc from acc_head_of_accounts where head_acc_code=a.assign_head_acc) as head_acc_title,
        head_acc_type,(select head_of_acc_type from acc_head_of_acc_type where head_of_acc_type_code=a.head_acc_type) as head_acc_type_title,
        gl_acc_nature_code,(select gl_acc_nature from acc_gl_acc_nature where gl_acc_nature_code=a.gl_acc_nature_code) as gl_acc_nature_title,
        group_acc_is_bs,(select group_acc from acc_group_accounts where group_acc_code=a.group_acc_is_bs) as group_acc_is_bs_title,gl_acc_code,gl_acc,created_at,status,id
        from acc_gl_accounts a");
        return view('accounts.finance.reporting_chart_of_acc_stru.glaccounts.create', compact('data_list'));
    }

    public function glaccountsStore(Request $request)
    {

        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company' => 'required',
                'chart_of_acc_id' => 'required',
                'report_head_title' => 'required',
                'report_class' => 'required',
                'p_head_acc' => 'required',
                'assign_head_acc' => 'required',
                'head_acc_type' => 'required',
                'group_acc_is_bs' => 'required',
                'gl_acc_nature_code' => 'required',
                // 'group_acc_cash_flow' => 'required',
                // 'group_acc_budgeting' => 'required',
                'gl_acc' => 'required',
                // 'acc_type' => 'required',
            ],
            [
                'company.required' => 'This Field is Required',
                'chart_of_acc_id.required' => 'This Field is Required',
                'report_head_title.required' => 'This Field is Required',
                'report_class.required' => 'This Field is Required',
                'p_head_acc.required' => 'This Field is Required',
                'assign_head_acc.required' => 'This Field is Required',
                'head_acc_type.required' => 'This Field is Required',
                'group_acc_is_bs.required' => 'This Field is Required',
                //    'group_acc_cash_flow.required'=>'This Field is Required',
                //    'group_acc_budgeting.required'=>'This Field is Required',
                'gl_acc.required' => 'This Field is Required',
                'gl_acc_nature_code.required' => 'This Field is Required',
                //    'acc_type.required'=>'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        //Trial
        //Check and Validate
        $check_and_validate = DB::table('acc_gl_acc_coding_range')->where('company', $data['company'])->where('head_acc_type', $data['head_acc_type'])->where('status', 'Active')->first();
        $get_last_id = GLAccounts::where('company', $data['company'])->where('head_acc_type', $data['head_acc_type'])->latest('id')->first();
        if (isset($get_last_id)) {
            $last_id = $get_last_id->gl_acc_code;
            $new_id = $get_last_id->gl_acc_code + 1;
        } else {
            $last_id = 0;
        }

        if ($check_and_validate) {
            if (!$last_id) {
                $gl_acc_code = $check_and_validate->range_from;
            } elseif ($new_id >= $check_and_validate->range_from && $new_id <= $check_and_validate->range_to) {
                $gl_acc_code = $new_id;
            } elseif ($check_and_validate->range_from > $last_id) {
                $gl_acc_code = $check_and_validate->range_from;
            } elseif ($new_id > $check_and_validate->range_to) {

                return back()->with('errors_show2', 'Range Completed Create New GL Account Coding Range For Auto Code Creation');
            } else {
                return back()->with('errors_show', 'First Create GL Account Coding Range For Auto Code Creation');
            }
        } else {
            return back()->with('errors_show', 'First Create GL Account Coding Range For Auto Code Creation');
        }

        //Check and Validate
        //Trial


        $save_data = GLAccounts::create(
            [
                'gl_acc_code' => strtoupper($gl_acc_code),
                'company' => strtoupper($data['company']),
                'chart_of_acc_id' => strtoupper($data['chart_of_acc_id']),
                'report_head_title' => strtoupper($data['report_head_title']),
                'report_class' => strtoupper($data['report_class']),
                'p_head_acc' => strtoupper($data['p_head_acc']),
                'assign_head_acc' => strtoupper($data['assign_head_acc']),
                'head_acc_type' => strtoupper($data['head_acc_type']),
                'group_acc_is_bs' => strtoupper($data['group_acc_is_bs']),
                // 'group_acc_cash_flow' => strtoupper($data['group_acc_cash_flow']),
                // 'group_acc_budgeting' => strtoupper($data['group_acc_budgeting']),
                'gl_acc' => strtoupper($data['gl_acc']),
                'gl_acc_nature_code' => strtoupper($data['gl_acc_nature_code']),
                // 'acc_type' => $data['acc_type'],
                'created_by' => $userprofile->emp_id
            ]
        );

        return redirect('/acc/glaccounts/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forglaccounts(Request $request)
    {
        $input = $request->all();
        // dd($input);
        $company_code = strtoupper($input['company_code']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $report_head_title = strtoupper($input['report_head_title']);
        $report_class = strtoupper($input['report_class']);
        $p_head_acc = strtoupper($input['p_head_acc']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $group_acc_is_bs = strtoupper($input['group_acc_is_bs']);
        $group_acc_cash_flow = strtoupper($input['group_acc_cash_flow']);
        // $group_acc_budgeting=strtoupper($input['group_acc_budgeting']);
        $gl_acc = strtoupper($input['gl_acc']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;

            //Get Chart Of Account data by Company code
            if ($get_company_title[0]->company_code) {
                $chartof_acc_ids = DB::select("select * from acc_assign_chart_of_account_to_company where company_code='" . $get_company_title[0]->company_code . "'");
            } else {
                $chartof_acc_ids = "";
            }
            foreach ($chartof_acc_ids as $key => $value) {
                $chart_of_acc_data[] = $value->chart_of_acc_id;
            }
            if (isset($chart_of_acc_data)) {
                $assign_chart_of_acc_to_company_list = DB::table('acc_chart_of_account')->whereIn('acc_id', $chart_of_acc_data)->get();
            } else {
                $assign_chart_of_acc_to_company_list = "";
            }

            //   Get Chart Of Account Title By Id
        } else {
            $company_title = "";
            // $chartof_acc_title="";
            $assign_chart_of_acc_to_company_list = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_gl_accounts where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and report_head_title='" . $report_head_title . "' and report_class='" . $report_class . "' and p_head_acc='" . $p_head_acc . "' and assign_head_acc='" . $assign_head_acc . "' and head_acc_type='" . $head_acc_type . "' and group_acc_is_bs='" . $group_acc_is_bs . "' and group_acc_cash_flow='" . $group_acc_cash_flow . "' and gl_acc='" . $gl_acc . "'");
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
                'assign_chart_of_acc_to_company_list' => $assign_chart_of_acc_to_company_list,
                'duplicate_error'     => $duplicate_error
                //  'chartof_acc_title'     => $chartof_acc_title,
            ],
        ];


        return response()->json($output);
    }

    public function getchartofacctitlebyid_forglaccounts(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $report_head_title = strtoupper($input['report_head_title']);
        $report_class = strtoupper($input['report_class']);
        $p_head_acc = strtoupper($input['p_head_acc']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $group_acc_is_bs = strtoupper($input['group_acc_is_bs']);
        $group_acc_cash_flow = strtoupper($input['group_acc_cash_flow']);
        //  $group_acc_budgeting=strtoupper($input['group_acc_budgeting']);
        $gl_acc = strtoupper($input['gl_acc']);
        //   Get Chart Of Account Title By Id
        $get_chartofacc_title = DB::select("select * from acc_chart_of_account where acc_id='" . $chart_of_acc_id . "'");
        if ($get_chartofacc_title) {
            $chartof_acc_title = $get_chartofacc_title[0]->acc_title;
        } else {
            $chartof_acc_title = "";
        }
        //   Get Chart Of Account Title By Id

        //  Get Gl Account Nature By Chart of Acc
        if (isset($chart_of_acc_id)) {
            $get_gl_nature_list = DB::table('acc_gl_acc_nature')->where('chart_of_acc_id', $chart_of_acc_id)->get();
        } else {
            $get_gl_nature_list = "";
        }

        //  Get Gl Account Nature By Chart of Acc

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_gl_accounts where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and report_head_title='" . $report_head_title . "' and report_class='" . $report_class . "' and p_head_acc='" . $p_head_acc . "' and assign_head_acc='" . $assign_head_acc . "' and head_acc_type='" . $head_acc_type . "' and group_acc_is_bs='" . $group_acc_is_bs . "' and group_acc_cash_flow='" . $group_acc_cash_flow . "' and gl_acc='" . $gl_acc . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate
        // dd($duplicate_error);
        $output = [
            'response' =>
            [
                'duplicate_error'     => $duplicate_error,
                'chartof_acc_title'     => $chartof_acc_title,
                'get_gl_nature_list'     => $get_gl_nature_list
            ],
        ];


        return response()->json($output);
    }

    public function getreportheadtitledata_forglaccounts(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $report_head_title = strtoupper($input['report_head_title']);
        $report_class = strtoupper($input['report_class']);
        $p_head_acc = strtoupper($input['p_head_acc']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $group_acc_is_bs = strtoupper($input['group_acc_is_bs']);
        $group_acc_cash_flow = strtoupper($input['group_acc_cash_flow']);
        //  $group_acc_budgeting=strtoupper($input['group_acc_budgeting']);
        $gl_acc = strtoupper($input['gl_acc']);
        $get_reporthead_title = DB::select("select * from acc_report_head_title where define_head_title_code='" . $report_head_title . "'");
        if ($get_reporthead_title) {
            $reporthead_title = $get_reporthead_title[0]->define_head_title;
        } else {
            $reporthead_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_gl_accounts where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and report_head_title='" . $report_head_title . "' and report_class='" . $report_class . "' and p_head_acc='" . $p_head_acc . "' and assign_head_acc='" . $assign_head_acc . "' and head_acc_type='" . $head_acc_type . "' and group_acc_is_bs='" . $group_acc_is_bs . "' and group_acc_cash_flow='" . $group_acc_cash_flow . "' and gl_acc='" . $gl_acc . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'reporthead_title'     => $reporthead_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getreportclassdata_forglaccounts(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $report_head_title = strtoupper($input['report_head_title']);
        $report_class = strtoupper($input['report_class']);
        $p_head_acc = strtoupper($input['p_head_acc']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $group_acc_is_bs = strtoupper($input['group_acc_is_bs']);
        $group_acc_cash_flow = strtoupper($input['group_acc_cash_flow']);
        //  $group_acc_budgeting=strtoupper($input['group_acc_budgeting']);
        $gl_acc = strtoupper($input['gl_acc']);
        $get_reportclass_title = DB::select("select * from acc_report_class where define_class_code='" . $report_class . "'");
        if ($get_reportclass_title) {
            $reportclass_title = $get_reportclass_title[0]->define_class;
        } else {
            $reportclass_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_gl_accounts where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and report_head_title='" . $report_head_title . "' and report_class='" . $report_class . "' and p_head_acc='" . $p_head_acc . "' and assign_head_acc='" . $assign_head_acc . "' and head_acc_type='" . $head_acc_type . "' and group_acc_is_bs='" . $group_acc_is_bs . "' and group_acc_cash_flow='" . $group_acc_cash_flow . "' and gl_acc='" . $gl_acc . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'reportclass_title'     => $reportclass_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getpheadaccdata_forglaccounts(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $report_head_title = strtoupper($input['report_head_title']);
        $report_class = strtoupper($input['report_class']);
        $p_head_acc = strtoupper($input['p_head_acc']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $group_acc_is_bs = strtoupper($input['group_acc_is_bs']);
        $group_acc_cash_flow = strtoupper($input['group_acc_cash_flow']);
        // $group_acc_budgeting=strtoupper($input['group_acc_budgeting']);
        $gl_acc = strtoupper($input['gl_acc']);
        $get_p_head_acc_title = DB::select("select * from acc_particulars_for_report_class where particulars_code='" . $p_head_acc . "'");
        if ($get_p_head_acc_title) {
            $p_head_acc_title = $get_p_head_acc_title[0]->particulars_class;
        } else {
            $p_head_acc_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_gl_accounts where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and report_head_title='" . $report_head_title . "' and report_class='" . $report_class . "' and p_head_acc='" . $p_head_acc . "' and assign_head_acc='" . $assign_head_acc . "' and head_acc_type='" . $head_acc_type . "' and group_acc_is_bs='" . $group_acc_is_bs . "' and group_acc_cash_flow='" . $group_acc_cash_flow . "' and gl_acc='" . $gl_acc . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'p_head_acc_title'     => $p_head_acc_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getheadofaccdata_forglaccounts(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $report_head_title = strtoupper($input['report_head_title']);
        $report_class = strtoupper($input['report_class']);
        $p_head_acc = strtoupper($input['p_head_acc']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $group_acc_is_bs = strtoupper($input['group_acc_is_bs']);
        $group_acc_cash_flow = strtoupper($input['group_acc_cash_flow']);
        // $group_acc_budgeting=strtoupper($input['group_acc_budgeting']);
        $gl_acc = strtoupper($input['gl_acc']);
        $get_headofacc_title = DB::select("select * from acc_head_of_accounts where head_acc_code='" . $assign_head_acc . "'");
        if ($get_headofacc_title) {
            $headofacc_title = $get_headofacc_title[0]->head_acc;
        } else {
            $headofacc_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_gl_accounts where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and report_head_title='" . $report_head_title . "' and report_class='" . $report_class . "' and p_head_acc='" . $p_head_acc . "' and assign_head_acc='" . $assign_head_acc . "' and head_acc_type='" . $head_acc_type . "' and group_acc_is_bs='" . $group_acc_is_bs . "' and group_acc_cash_flow='" . $group_acc_cash_flow . "' and gl_acc='" . $gl_acc . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'headofacc_title'     => $headofacc_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getheadacctypedata_forglaccounts(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $report_head_title = strtoupper($input['report_head_title']);
        $report_class = strtoupper($input['report_class']);
        $p_head_acc = strtoupper($input['p_head_acc']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $group_acc_is_bs = strtoupper($input['group_acc_is_bs']);
        $group_acc_cash_flow = strtoupper($input['group_acc_cash_flow']);
        //   $group_acc_budgeting=strtoupper($input['group_acc_budgeting']);
        $gl_acc = strtoupper($input['gl_acc']);
        $get_headofacctype_title = DB::select("select * from acc_head_of_acc_type where head_of_acc_type_code='" . $head_acc_type . "'");
        if ($get_headofacctype_title) {
            $headofacctype_title = $get_headofacctype_title[0]->head_of_acc_type;
        } else {
            $headofacctype_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_gl_accounts where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and report_head_title='" . $report_head_title . "' and report_class='" . $report_class . "' and p_head_acc='" . $p_head_acc . "' and assign_head_acc='" . $assign_head_acc . "' and head_acc_type='" . $head_acc_type . "' and group_acc_is_bs='" . $group_acc_is_bs . "' and group_acc_cash_flow='" . $group_acc_cash_flow . "' and gl_acc='" . $gl_acc . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'headofacctype_title'     => $headofacctype_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }


    public function getgroupaccforisbsdata_forglaccounts(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $report_head_title = strtoupper($input['report_head_title']);
        $report_class = strtoupper($input['report_class']);
        $p_head_acc = strtoupper($input['p_head_acc']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $group_acc_is_bs = strtoupper($input['group_acc_is_bs']);
        $group_acc_cash_flow = strtoupper($input['group_acc_cash_flow']);
        //   $group_acc_budgeting=strtoupper($input['group_acc_budgeting']);
        $gl_acc = strtoupper($input['gl_acc']);
        $get_groupacc_title = DB::select("select * from acc_group_accounts where group_acc_code='" . $group_acc_is_bs . "'");
        if ($get_groupacc_title) {
            $groupacc_title = $get_groupacc_title[0]->group_acc;
        } else {
            $groupacc_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_gl_accounts where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and report_head_title='" . $report_head_title . "' and report_class='" . $report_class . "' and p_head_acc='" . $p_head_acc . "' and assign_head_acc='" . $assign_head_acc . "' and head_acc_type='" . $head_acc_type . "' and group_acc_is_bs='" . $group_acc_is_bs . "' and group_acc_cash_flow='" . $group_acc_cash_flow . "' and gl_acc='" . $gl_acc . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'groupacc_title'     => $groupacc_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getglaccdata_forglaccounts(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $report_head_title = strtoupper($input['report_head_title']);
        $report_class = strtoupper($input['report_class']);
        $p_head_acc = strtoupper($input['p_head_acc']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $group_acc_is_bs = strtoupper($input['group_acc_is_bs']);
        $group_acc_cash_flow = strtoupper($input['group_acc_cash_flow']);
        //    $group_acc_budgeting=strtoupper($input['group_acc_budgeting']);
        $gl_acc = strtoupper($input['gl_acc']);
        $get_gl_acc_title = DB::select("select * from acc_gl_acc_nature where gl_acc_nature_code='" . $gl_acc . "'");
        if ($get_gl_acc_title) {
            $gl_acc_title = $get_gl_acc_title[0]->gl_acc_nature;
        } else {
            $gl_acc_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_gl_accounts where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and report_head_title='" . $report_head_title . "' and report_class='" . $report_class . "' and p_head_acc='" . $p_head_acc . "' and assign_head_acc='" . $assign_head_acc . "' and head_acc_type='" . $head_acc_type . "' and group_acc_is_bs='" . $group_acc_is_bs . "' and group_acc_cash_flow='" . $group_acc_cash_flow . "' and gl_acc='" . $gl_acc . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'gl_acc_title'     => $gl_acc_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getglaccnature_forglaccounts(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $report_head_title = strtoupper($input['report_head_title']);
        $report_class = strtoupper($input['report_class']);
        $p_head_acc = strtoupper($input['p_head_acc']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $group_acc_is_bs = strtoupper($input['group_acc_is_bs']);
        $group_acc_cash_flow = strtoupper($input['group_acc_cash_flow']);
        $gl_acc_nature = strtoupper($input['gl_acc_nature']);
        //    $group_acc_budgeting=strtoupper($input['group_acc_budgeting']);
        $gl_acc = strtoupper($input['gl_acc']);
        $get_gl_acc_nature_title = DB::select("select * from acc_gl_acc_nature where gl_acc_nature_code='" . $gl_acc_nature . "'");
        if ($get_gl_acc_nature_title) {
            $gl_acc_nature_title = $get_gl_acc_nature_title[0]->gl_acc_nature;
        } else {
            $gl_acc_nature_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_gl_accounts where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and report_head_title='" . $report_head_title . "' and report_class='" . $report_class . "' and p_head_acc='" . $p_head_acc . "' and assign_head_acc='" . $assign_head_acc . "' and head_acc_type='" . $head_acc_type . "' and group_acc_is_bs='" . $group_acc_is_bs . "' and group_acc_cash_flow='" . $group_acc_cash_flow . "' and gl_acc='" . $gl_acc . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'glaccnature_title'     => $gl_acc_nature_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }


    public function glaccountsEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);
        //  $data = DB::table('acc_gl_accounts')->select('*')->where('id',$id)->first();
        $data = DB::table('acc_gl_accounts as a')
            ->select(
                'company',
                DB::raw('(select company_name from acc_companies where company_code = a.company) as company_title'),
                'chart_of_acc_id',
                DB::raw('(select acc_title from acc_chart_of_account where acc_id = a.chart_of_acc_id) as chart_of_acc_title'),
                'report_head_title',
                DB::raw('(select define_head_title from acc_report_head_title where define_head_title_code = a.report_head_title) as report_head_title_title'),
                'report_class',
                DB::raw('(select define_class from acc_report_class where define_class_code = a.report_class) as report_class_title'),
                'p_head_acc',
                DB::raw('(select particulars_class from acc_particulars_for_report_class where particulars_code = a.p_head_acc) as p_head_acc_title'),
                'assign_head_acc',
                DB::raw('(select head_acc from acc_head_of_accounts where head_acc_code = a.assign_head_acc) as head_acc_title'),
                'head_acc_type',
                DB::raw('(select head_of_acc_type from acc_head_of_acc_type where head_of_acc_type_code = a.head_acc_type) as head_acc_type_title'),
                'gl_acc_nature_code',
                DB::raw('(select gl_acc_nature from acc_gl_acc_nature where gl_acc_nature_code = a.gl_acc_nature_code) as gl_acc_nature_title'),
                'group_acc_is_bs',
                DB::raw('(select group_acc from acc_group_accounts where group_acc_code = a.group_acc_is_bs) as group_acc_is_bs_title'),
                'gl_acc_code',
                'gl_acc',
                'created_at',
                'status',
                'id'
            )
            ->where('a.id', $id)
            ->first();

        // dd($data);
        return view("accounts.finance.reporting_chart_of_acc_stru.glaccounts.edit")->with(['data' => $data]);
    }

    public function glaccountsUpdate(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company' => 'required',
                'chart_of_acc_id' => 'required',
                'report_head_title' => 'required',
                'report_class' => 'required',
                'p_head_acc' => 'required',
                'assign_head_acc' => 'required',
                'head_acc_type' => 'required',
                'group_acc_is_bs' => 'required',
                'gl_acc_nature_code' => 'required',
                // 'group_acc_cash_flow' => 'required',
                // 'group_acc_budgeting' => 'required',
                'gl_acc' => 'required',
                // 'acc_type' => 'required',
            ],
            [
                'company.required' => 'This Field is Required',
                'chart_of_acc_id.required' => 'This Field is Required',
                'report_head_title.required' => 'This Field is Required',
                'report_class.required' => 'This Field is Required',
                'p_head_acc.required' => 'This Field is Required',
                'assign_head_acc.required' => 'This Field is Required',
                'head_acc_type.required' => 'This Field is Required',
                'group_acc_is_bs.required' => 'This Field is Required',
                //    'group_acc_cash_flow.required'=>'This Field is Required',
                //    'group_acc_budgeting.required'=>'This Field is Required',
                'gl_acc.required' => 'This Field is Required',
                'gl_acc_nature_code.required' => 'This Field is Required',
                //    'acc_type.required'=>'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = GLAccounts::find($id);
        $edit_data->company = strtoupper($input['company']);
        $edit_data->chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $edit_data->report_head_title = strtoupper($input['report_head_title']);
        $edit_data->report_class = strtoupper($input['report_class']);
        $edit_data->p_head_acc = strtoupper($input['p_head_acc']);
        $edit_data->assign_head_acc = strtoupper($input['assign_head_acc']);
        $edit_data->head_acc_type = strtoupper($input['head_acc_type']);
        $edit_data->group_acc_is_bs = strtoupper($input['group_acc_is_bs']);
        $edit_data->group_acc_cash_flow = strtoupper($input['group_acc_cash_flow']);
        //  $edit_data->group_acc_budgeting=strtoupper($input['group_acc_budgeting']);
        $edit_data->gl_acc_nature_code = strtoupper($input['gl_acc_nature_code']);
        $edit_data->gl_acc = strtoupper($input['gl_acc']);
        //  $edit_data->acc_type=$input['acc_type'];

        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/glaccounts/list')->with('status', 'Record Updated Successfully');
    }



    // Create GL Accounts

    public function subglaccountsList()
    {
        // dd('Testing');
        $data_list = DB::select("select company,(select company_name from acc_companies where company_code=a.company) as company_title,chart_of_acc_id,(select acc_title from acc_chart_of_account where acc_id=a.chart_of_acc_id) as chart_of_acc_title,
        head_acc_type,(select head_of_acc_type from acc_head_of_acc_type where head_of_acc_type_code=a.head_acc_type) as head_acc_type_title,
        gl_acc_nature_code,(select gl_acc_nature from acc_gl_acc_nature where gl_acc_nature_code=a.gl_acc_nature_code) as gl_acc_nature_title,
        group_acc_budgeting,(select budget_group_acc from acc_budget_group_accounts where budget_group_acc_code=a.group_acc_budgeting) as group_acc_budgeting_title,gl_acc,(select gl_acc from acc_gl_accounts where gl_acc_code=a.gl_acc) as gl_acc_title,
        sub_gl_acc_code,sub_gl_acc,created_at,status,id
        from acc_sub_gl_accounts a");
        return view('accounts.finance.reporting_chart_of_acc_stru.subglaccounts.list', compact('data_list'));
    }

    public function subglaccountsCreate()
    {
        $data_list = DB::select("select company,(select company_name from acc_companies where company_code=a.company) as company_title,chart_of_acc_id,(select acc_title from acc_chart_of_account where acc_id=a.chart_of_acc_id) as chart_of_acc_title,
        head_acc_type,(select head_of_acc_type from acc_head_of_acc_type b where head_of_acc_type_code=a.head_acc_type) as head_acc_type_title,
        gl_acc_nature_code,(select gl_acc_nature from acc_gl_acc_nature where gl_acc_nature_code=a.gl_acc_nature_code) as gl_acc_nature_title,
        group_acc_budgeting,(select budget_group_acc from acc_budget_group_accounts where budget_group_acc_code=a.group_acc_budgeting) as group_acc_budgeting_title,gl_acc,(select gl_acc from acc_gl_accounts where gl_acc_code=a.gl_acc) as gl_acc_title,
        sub_gl_acc_code,sub_gl_acc,created_at,status,id
        from acc_sub_gl_accounts a");
        return view('accounts.finance.reporting_chart_of_acc_stru.subglaccounts.create', compact('data_list'));
    }

    public function subglaccountsStore(Request $request)
    {
        // dd($request);
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company' => 'required',
                'chart_of_acc_id' => 'required',
                'head_acc_type' => 'required',
                'gl_acc_nature_code' => 'required',
                // 'group_acc_budgeting' => 'required',
                'gl_acc' => 'required',
                'sub_gl_acc' => 'required',
                'main_account_id' => 'required',
                'sub_account_id' => 'required',
                'category' => 'required',
                'tax_flag' => 'required'
            ],
            [
                'company.required' => 'This Field is Required',
                'chart_of_acc_id.required' => 'This Field is Required',
                'head_acc_type.required' => 'This Field is Required',
                'gl_acc_nature_code.required' => 'This Field is Required',
                // 'group_acc_budgeting.required' => 'This Field is Required',
                'gl_acc.required' => 'This Field is Required',
                'sub_gl_acc.required' => 'This Field is Required',
                'main_account_id.required' => 'This Field is Required',
                'sub_account_id.required' => 'This Field is Required',
                'category.required' => 'This Field is Required',
                'tax_flag.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        // CMS CHART OF ACCOUNT START
        $p601_detail_account_id = DB::table('detail_chart_of_accounts')
            ->max('detail_account_id') + 1;

        DB::table('detail_chart_of_accounts')->insert([
            'sub_account_id' => strtoupper($data['sub_account_id']),
            'detail_account_id' => $p601_detail_account_id,
            'detail_account_title' => strtoupper($data['sub_gl_acc']),
            'category' => strtoupper($data['category']),
            'account_status' => 'Active',
            'tax_flag' => strtoupper($data['tax_flag'])
        ]);

        // CMS CHART OF ACCOUNT END

        //Trial
        //Check and Validate
        $check_and_validate = DB::table('acc_sub_gl_acc_coding_range')->where('company', $data['company'])->where('chart_of_acc_id', $data['chart_of_acc_id'])->where('head_acc_type', $data['head_acc_type'])->where('status', 'Active')->first();
        $get_last_id = SubGLAccounts::where('company', $data['company'])->where('chart_of_acc_id', $data['chart_of_acc_id'])->where('head_acc_type', $data['head_acc_type'])->latest('id')->first();
        if (isset($get_last_id)) {
            $last_id = $get_last_id->sub_gl_acc_code;
            $new_id = $get_last_id->sub_gl_acc_code + 1;
        } else {
            $last_id = 0;
        }

        if ($check_and_validate) {
            if (!$last_id) {
                $sub_gl_acc_code = $check_and_validate->range_from;
            } elseif ($new_id >= $check_and_validate->range_from && $new_id <= $check_and_validate->range_to) {
                $sub_gl_acc_code = $new_id;
            } elseif ($check_and_validate->range_from > $last_id) {
                $sub_gl_acc_code = $check_and_validate->range_from;
            } elseif ($new_id > $check_and_validate->range_to) {

                return back()->with('errors_show2', 'Range Completed Create New Sub GL Account Coding Range For Auto Code Creation');
            } else {
                return back()->with('errors_show', 'First Create Sub GL Account Coding Range For Auto Code Creation');
            }
        } else {
            return back()->with('errors_show', 'First Create Sub GL Account Coding Range For Auto Code Creation');
        }

        //Check and Validate
        //Trial


        $save_data = SubGLAccounts::create(
            [
                'sub_gl_acc_code' => strtoupper($sub_gl_acc_code),
                'company' => strtoupper($data['company']),
                'chart_of_acc_id' => strtoupper($data['chart_of_acc_id']),
                'head_acc_type' => strtoupper($data['head_acc_type']),
                'group_acc_budgeting' => strtoupper($data['group_acc_budgeting']),
                'gl_acc_nature_code' => strtoupper($data['gl_acc_nature_code']),
                'gl_acc' => strtoupper($data['gl_acc']),
                'sub_gl_acc' => strtoupper($data['sub_gl_acc']),
                'old_gl_id1' => $p601_detail_account_id,
                'created_by' => $userprofile->emp_id
            ]
        );

        return redirect('/acc/subglaccounts/create')->with('status', 'Record Added Successfully');
    }

    public function getsubaccbyaccid_forsubglaccounts(Request $request)
    {
        $input = $request->all();
        // dd($input);
        $main_acc_id = strtoupper($input['main_acc_id']);

        $sub_acc_list = DB::table('sub_chart_of_accounts')->where('main_account_id', $main_acc_id)->orderby('sub_account_id', 'asc')->get();

        $subacc_dropdown = '';
        $subacc_dropdown .= '<option value="">Select</option>';
        foreach ($sub_acc_list as $row) {
            $subacc_dropdown .= '<option value="' . $row->sub_account_id . '">' . $row->sub_account_title . '</option>';
        }

        $output = [
            'response' =>
            [
                'sub_account_list'     => $subacc_dropdown,
            ],
        ];


        return response()->json($output);
    }

    public function getcompanytitlebyid_forsubglaccounts(Request $request)
    {
        $input = $request->all();
        // dd($input);
        $company_code = strtoupper($input['company_code']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $group_acc_budgeting = strtoupper($input['group_acc_budgeting']);
        $gl_acc = strtoupper($input['gl_acc']);
        $sub_gl_acc = strtoupper($input['sub_gl_acc']);
        $gl_acc_nature_code = strtoupper($input['gl_acc_nature_code']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;

            //Get Chart Of Account data by Company code
            if ($get_company_title[0]->company_code) {
                $chartof_acc_ids = DB::select("select * from acc_assign_chart_of_account_to_company where company_code='" . $get_company_title[0]->company_code . "'");
            } else {
                $chartof_acc_ids = "";
            }
            foreach ($chartof_acc_ids as $key => $value) {
                $chart_of_acc_data[] = $value->chart_of_acc_id;
            }
            if (isset($chart_of_acc_data)) {
                $assign_chart_of_acc_to_company_list = DB::table('acc_chart_of_account')->whereIn('acc_id', $chart_of_acc_data)->get();
            } else {
                $assign_chart_of_acc_to_company_list = "";
            }

            //   Get Chart Of Account Title By Id
        } else {
            $company_title = "";
            // $chartof_acc_title="";
            $assign_chart_of_acc_to_company_list = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_sub_gl_accounts where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and head_acc_type='" . $head_acc_type . "' and group_acc_budgeting='" . $group_acc_budgeting . "' and sub_gl_acc='" . $sub_gl_acc . "' and gl_acc='" . $gl_acc . "' and gl_acc_nature_code='" . $gl_acc_nature_code . "'");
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
                'assign_chart_of_acc_to_company_list' => $assign_chart_of_acc_to_company_list,
                'duplicate_error'     => $duplicate_error
                //  'chartof_acc_title'     => $chartof_acc_title,
            ],
        ];


        return response()->json($output);
    }

    public function getchartofacctitlebyid_forsubglaccounts(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $group_acc_budgeting = strtoupper($input['group_acc_budgeting']);
        $gl_acc = strtoupper($input['gl_acc']);
        $sub_gl_acc = strtoupper($input['sub_gl_acc']);
        $gl_acc_nature_code = strtoupper($input['gl_acc_nature_code']);
        //   Get Chart Of Account Title By Id
        $get_chartofacc_title = DB::select("select * from acc_chart_of_account where acc_id='" . $chart_of_acc_id . "'");
        if ($get_chartofacc_title) {
            $chartof_acc_title = $get_chartofacc_title[0]->acc_title;
        } else {
            $chartof_acc_title = "";
        }
        //   Get Chart Of Account Title By Id

        //  Get Gl Account Nature By Chart of Acc
        if (isset($chart_of_acc_id)) {
            $get_gl_nature_list = DB::table('acc_gl_acc_nature')->where('chart_of_acc_id', $chart_of_acc_id)->get();
        } else {
            $get_gl_nature_list = "";
        }

        //  Get Gl Account Nature By Chart of Acc

        //  Get Gl Account By Chart of Acc
        if (isset($chart_of_acc_id)) {
            $get_gl_acc_list = DB::table('acc_gl_accounts')->where('company', $company_code)->where('chart_of_acc_id', $chart_of_acc_id)->get();
        } else {
            $get_gl_acc_list = "";
        }

        //  Get Gl Account By Chart of Acc

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_sub_gl_accounts where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and head_acc_type='" . $head_acc_type . "' and group_acc_budgeting='" . $group_acc_budgeting . "' and sub_gl_acc='" . $sub_gl_acc . "' and gl_acc='" . $gl_acc . "' and gl_acc_nature_code='" . $gl_acc_nature_code . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate
        // dd($duplicate_error);
        $output = [
            'response' =>
            [
                'duplicate_error'     => $duplicate_error,
                'chartof_acc_title'     => $chartof_acc_title,
                'get_gl_nature_list'     => $get_gl_nature_list,
                'get_gl_acc_list'     => $get_gl_acc_list
            ],
        ];


        return response()->json($output);
    }


    public function getheadacctypedata_forsubglaccounts(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $group_acc_budgeting = strtoupper($input['group_acc_budgeting']);
        $gl_acc = strtoupper($input['gl_acc']);
        $sub_gl_acc = strtoupper($input['sub_gl_acc']);
        $gl_acc_nature_code = strtoupper($input['gl_acc_nature_code']);
        $get_headofacctype_title = DB::select("select * from acc_head_of_acc_type where head_of_acc_type_code='" . $head_acc_type . "'");
        if ($get_headofacctype_title) {
            $headofacctype_title = $get_headofacctype_title[0]->head_of_acc_type;
        } else {
            $headofacctype_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_sub_gl_accounts where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and head_acc_type='" . $head_acc_type . "' and group_acc_budgeting='" . $group_acc_budgeting . "' and sub_gl_acc='" . $sub_gl_acc . "' and gl_acc='" . $gl_acc . "' and gl_acc_nature_code='" . $gl_acc_nature_code . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'headofacctype_title'     => $headofacctype_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }


    public function getgroupaccforbudgetingdata_forsubglaccounts(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $group_acc_budgeting = strtoupper($input['group_acc_budgeting']);
        $gl_acc = strtoupper($input['gl_acc']);
        $sub_gl_acc = strtoupper($input['sub_gl_acc']);
        $gl_acc_nature_code = strtoupper($input['gl_acc_nature_code']);
        $get_groupacc_title = DB::select("select * from acc_budget_group_accounts where budget_group_acc_code='" . $group_acc_budgeting . "'");
        if ($get_groupacc_title) {
            $groupacc_title = $get_groupacc_title[0]->budget_group_acc;
        } else {
            $groupacc_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_sub_gl_accounts where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and head_acc_type='" . $head_acc_type . "' and group_acc_budgeting='" . $group_acc_budgeting . "' and sub_gl_acc='" . $sub_gl_acc . "' and gl_acc='" . $gl_acc . "' and gl_acc_nature_code='" . $gl_acc_nature_code . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'groupacc_title'     => $groupacc_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getglaccdata_forsubglaccounts(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $group_acc_budgeting = strtoupper($input['group_acc_budgeting']);
        $gl_acc = strtoupper($input['gl_acc']);
        $sub_gl_acc = strtoupper($input['sub_gl_acc']);
        $gl_acc_nature_code = strtoupper($input['gl_acc_nature_code']);
        $get_gl_acc_title = DB::select("select * from acc_gl_accounts where gl_acc_code='" . $gl_acc . "'");
        if ($get_gl_acc_title) {
            $gl_acc_title = $get_gl_acc_title[0]->gl_acc;
        } else {
            $gl_acc_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_sub_gl_accounts where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and head_acc_type='" . $head_acc_type . "' and group_acc_budgeting='" . $group_acc_budgeting . "' and sub_gl_acc='" . $sub_gl_acc . "' and gl_acc='" . $gl_acc . "' and gl_acc_nature_code='" . $gl_acc_nature_code . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'gl_acc_title'     => $gl_acc_title,
                'duplicate_error'     => $duplicate_error
            ],
        ];
        return response()->json($output);
    }

    public function getsubglaccdata_forsubglaccounts(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $group_acc_budgeting = strtoupper($input['group_acc_budgeting']);
        $gl_acc = strtoupper($input['gl_acc']);
        $sub_gl_acc = strtoupper($input['sub_gl_acc']);
        $gl_acc_nature_code = strtoupper($input['gl_acc_nature_code']);
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_sub_gl_accounts where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and head_acc_type='" . $head_acc_type . "' and group_acc_budgeting='" . $group_acc_budgeting . "' and sub_gl_acc='" . $sub_gl_acc . "' and gl_acc='" . $gl_acc . "' and gl_acc_nature_code='" . $gl_acc_nature_code . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'duplicate_error'     => $duplicate_error
            ],
        ];
        return response()->json($output);
    }

    public function getglaccnature_forsubglaccounts(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $group_acc_budgeting = strtoupper($input['group_acc_budgeting']);
        $gl_acc = strtoupper($input['gl_acc']);
        $sub_gl_acc = strtoupper($input['sub_gl_acc']);
        $gl_acc_nature_code = strtoupper($input['gl_acc_nature_code']);
        $get_gl_acc_nature_title = DB::select("select * from acc_gl_acc_nature where gl_acc_nature_code='" . $gl_acc_nature_code . "'");
        if ($get_gl_acc_nature_title) {
            $gl_acc_nature_title = $get_gl_acc_nature_title[0]->gl_acc_nature;
        } else {
            $gl_acc_nature_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_sub_gl_accounts where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and head_acc_type='" . $head_acc_type . "' and group_acc_budgeting='" . $group_acc_budgeting . "' and sub_gl_acc='" . $sub_gl_acc . "' and gl_acc='" . $gl_acc . "' and gl_acc_nature_code='" . $gl_acc_nature_code . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'glaccnature_title'     => $gl_acc_nature_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }


    public function subglaccountsEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);
        $data = DB::table('acc_sub_gl_accounts as a')
            ->select(
                'company',
                DB::raw('(select company_name from acc_companies where company_code = a.company) as company_title'),
                'chart_of_acc_id',
                DB::raw('(select acc_title from acc_chart_of_account where acc_id = a.chart_of_acc_id) as chart_of_acc_title'),
                'head_acc_type',
                DB::raw('(select head_of_acc_type from acc_head_of_acc_type where head_of_acc_type_code = a.head_acc_type) as head_acc_type_title'),
                'gl_acc_nature_code',
                DB::raw('(select gl_acc_nature from acc_gl_acc_nature where gl_acc_nature_code = a.gl_acc_nature_code) as gl_acc_nature_title'),
                'group_acc_budgeting',
                DB::raw('(select budget_group_acc from acc_budget_group_accounts where budget_group_acc_code = a.group_acc_budgeting) as group_acc_budgeting_title'),
                'gl_acc',
                DB::raw('(select gl_acc from acc_gl_accounts where gl_acc_code = a.gl_acc) as gl_acc_title'),
                'sub_gl_acc_code',
                'sub_gl_acc',
                'created_at',
                'status',
                'id'
            )
            ->where('a.id', $id)
            ->first();

        // dd($data);
        return view("accounts.finance.reporting_chart_of_acc_stru.subglaccounts.edit")->with(['data' => $data]);
    }

    public function subglaccountsUpdate(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company' => 'required',
                'chart_of_acc_id' => 'required',
                'head_acc_type' => 'required',
                'gl_acc_nature_code' => 'required',
                'gl_acc' => 'required',
                'sub_gl_acc' => 'required'
            ],
            [
                'company.required' => 'This Field is Required',
                'chart_of_acc_id.required' => 'This Field is Required',
                'head_acc_type.required' => 'This Field is Required',
                'gl_acc_nature_code.required' => 'This Field is Required',
                'gl_acc.required' => 'This Field is Required',
                'sub_gl_acc.required' => 'This Field is Required'
            ]
        );


        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = SubGLAccounts::find($id);
        $edit_data->company = strtoupper($input['company']);
        $edit_data->chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $edit_data->head_acc_type = strtoupper($input['head_acc_type']);
        $edit_data->group_acc_budgeting = strtoupper($input['group_acc_budgeting']);
        $edit_data->gl_acc_nature_code = strtoupper($input['gl_acc_nature_code']);
        $edit_data->gl_acc = strtoupper($input['gl_acc']);
        $edit_data->sub_gl_acc = strtoupper($input['sub_gl_acc']);
        //  $edit_data->acc_type=$input['acc_type'];

        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/subglaccounts/list')->with('status', 'Record Updated Successfully');
    }
    // Assign GL Accounts To Report & Chart Of Account Structures

    public function assignglacctorchartaccList()
    {
        // dd('Testing');
        $data_list = DB::table('acc_assign_glacc_to_report_chartoc_str')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.reporting_chart_of_acc_stru.assignglacctorchartacc.list', compact('data_list'));
    }

    public function assignglacctorchartaccCreate()
    {
        $data_list = DB::table('acc_assign_glacc_to_report_chartoc_str')->where('status', 'Active')->orderby('id', 'DESC')->get();
        // dd($data_list);
        return view('accounts.finance.reporting_chart_of_acc_stru.assignglacctorchartacc.create', compact('data_list'));
    }

    public function assignglacctorchartaccStore(Request $request)
    {
        // dd('Testing');
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company' => 'required',
                'chart_of_acc_id' => 'required',
                'report_head_title' => 'required',
                'report_class' => 'required',
                'p_head_acc' => 'required',
                'assign_head_acc' => 'required',
                'head_acc_type' => 'required',
                'group_acc' => 'required',
                'gl_acc' => 'required',
            ],
            [
                'company.required' => 'This Field is Required',
                'chart_of_acc_id.required' => 'This Field is Required',
                'report_head_title.required' => 'This Field is Required',
                'report_class.required' => 'This Field is Required',
                'p_head_acc.required' => 'This Field is Required',
                'assign_head_acc.required' => 'This Field is Required',
                'head_acc_type.required' => 'This Field is Required',
                'group_acc.required' => 'This Field is Required',
                'gl_acc.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = AssignGLAccToReportChartoaStr::create(
            [
                'company' => strtoupper($data['company']),
                'chart_of_acc_id' => strtoupper($data['chart_of_acc_id']),
                'report_head_title' => strtoupper($data['report_head_title']),
                'report_class' => strtoupper($data['report_class']),
                'p_head_acc' => strtoupper($data['p_head_acc']),
                'assign_head_acc' => strtoupper($data['assign_head_acc']),
                'head_acc_type' => strtoupper($data['head_acc_type']),
                'group_acc' => strtoupper($data['group_acc']),
                'gl_acc' => strtoupper($data['gl_acc']),
                'created_by' => $userprofile->emp_id
            ]
        );

        return redirect('/acc/assignglacctorchartacc/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forassignglacctorchartacc(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $report_head_title = strtoupper($input['report_head_title']);
        $report_class = strtoupper($input['report_class']);
        $p_head_acc = strtoupper($input['p_head_acc']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $group_acc = strtoupper($input['group_acc']);
        $gl_acc = strtoupper($input['gl_acc']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
            //Get Chart Of Account data by Company code
            $get_chartof_acc_ids = DB::select("select * from acc_assign_chart_of_account_to_company where company_code='" . $get_company_title[0]->company_code . "'");
            if ($get_chartof_acc_ids) {
                $chartof_acc_ids = $get_chartof_acc_ids;
            } else {
                $chartof_acc_ids = "";
            }
            foreach ($chartof_acc_ids as $key => $value) {
                $chart_of_acc_data[] = $value->chart_of_acc_id;
            }
            // dd($chart_of_acc_data);
            $assign_chart_of_acc_to_company_list = DB::table('acc_chart_of_account')->whereIn('acc_id', $chart_of_acc_data)->get();

            //   Get Chart Of Account Title By Id
        } else {
            $company_title = "";
            // $chartof_acc_title="";
            $assign_chart_of_acc_to_company_list = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_glacc_to_report_chartoc_str where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and report_head_title='" . $report_head_title . "' and report_class='" . $report_class . "' and p_head_acc='" . $p_head_acc . "' and assign_head_acc='" . $assign_head_acc . "' and head_acc_type='" . $head_acc_type . "' and group_acc='" . $group_acc . "' and gl_acc='" . $gl_acc . "'");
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
                'assign_chart_of_acc_to_company_list' => $assign_chart_of_acc_to_company_list,
                'duplicate_error'     => $duplicate_error
            ],
        ];


        return response()->json($output);
    }

    public function getchartofacctitlebyid_forassignglacctorchartacc(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $report_head_title = strtoupper($input['report_head_title']);
        $report_class = strtoupper($input['report_class']);
        $p_head_acc = strtoupper($input['p_head_acc']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $group_acc = strtoupper($input['group_acc']);
        $gl_acc = strtoupper($input['gl_acc']);
        //   Get Chart Of Account Title By Id
        $get_chartofacc_title = DB::select("select * from acc_chart_of_account where acc_id='" . $chart_of_acc_id . "'");
        if ($get_chartofacc_title) {
            $chartof_acc_title = $get_chartofacc_title[0]->acc_title;
        } else {
            $chartof_acc_title = "";
        }
        //   Get Chart Of Account Title By Id
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_glacc_to_report_chartoc_str where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and report_head_title='" . $report_head_title . "' and report_class='" . $report_class . "' and p_head_acc='" . $p_head_acc . "' and assign_head_acc='" . $assign_head_acc . "' and head_acc_type='" . $head_acc_type . "' and group_acc='" . $group_acc . "' and gl_acc='" . $gl_acc . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate
        // dd($duplicate_error);
        $output = [
            'response' =>
            [
                'duplicate_error'     => $duplicate_error,
                'chartof_acc_title'     => $chartof_acc_title,
            ],
        ];


        return response()->json($output);
    }

    public function getreportheadtitledata_forassignglacctorchartacc(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $report_head_title = strtoupper($input['report_head_title']);
        $report_class = strtoupper($input['report_class']);
        $p_head_acc = strtoupper($input['p_head_acc']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $group_acc = strtoupper($input['group_acc']);
        $gl_acc = strtoupper($input['gl_acc']);
        $get_reporthead_title = DB::select("select * from acc_report_head_title where define_head_title_code='" . $report_head_title . "'");
        if ($get_reporthead_title) {
            $reporthead_title = $get_reporthead_title[0]->define_head_title;
        } else {
            $reporthead_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_glacc_to_report_chartoc_str where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and report_head_title='" . $report_head_title . "' and report_class='" . $report_class . "' and p_head_acc='" . $p_head_acc . "' and assign_head_acc='" . $assign_head_acc . "' and head_acc_type='" . $head_acc_type . "' and group_acc='" . $group_acc . "' and gl_acc='" . $gl_acc . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'reporthead_title'     => $reporthead_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getreportclassdata_forassignglacctorchartacc(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $report_head_title = strtoupper($input['report_head_title']);
        $report_class = strtoupper($input['report_class']);
        $p_head_acc = strtoupper($input['p_head_acc']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $group_acc = strtoupper($input['group_acc']);
        $gl_acc = strtoupper($input['gl_acc']);
        $get_reportclass_title = DB::select("select * from acc_report_class where define_class_code='" . $report_class . "'");
        if ($get_reportclass_title) {
            $reportclass_title = $get_reportclass_title[0]->define_class;
        } else {
            $reportclass_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_glacc_to_report_chartoc_str where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and report_head_title='" . $report_head_title . "' and report_class='" . $report_class . "' and p_head_acc='" . $p_head_acc . "' and assign_head_acc='" . $assign_head_acc . "' and head_acc_type='" . $head_acc_type . "' and group_acc='" . $group_acc . "' and gl_acc='" . $gl_acc . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'reportclass_title'     => $reportclass_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getheadofaccdata_forassignglacctorchartacc(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $report_head_title = strtoupper($input['report_head_title']);
        $report_class = strtoupper($input['report_class']);
        $p_head_acc = strtoupper($input['p_head_acc']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $group_acc = strtoupper($input['group_acc']);
        $gl_acc = strtoupper($input['gl_acc']);
        $get_headofacc_title = DB::select("select * from acc_head_of_accounts where head_acc_code='" . $assign_head_acc . "'");
        if ($get_headofacc_title) {
            $headofacc_title = $get_headofacc_title[0]->head_acc;
        } else {
            $headofacc_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_glacc_to_report_chartoc_str where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and report_head_title='" . $report_head_title . "' and report_class='" . $report_class . "' and p_head_acc='" . $p_head_acc . "' and assign_head_acc='" . $assign_head_acc . "' and head_acc_type='" . $head_acc_type . "' and group_acc='" . $group_acc . "' and gl_acc='" . $gl_acc . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'headofacc_title'     => $headofacc_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getheadacctypedata_forassignglacctorchartacc(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $report_head_title = strtoupper($input['report_head_title']);
        $report_class = strtoupper($input['report_class']);
        $p_head_acc = strtoupper($input['p_head_acc']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $group_acc = strtoupper($input['group_acc']);
        $gl_acc = strtoupper($input['gl_acc']);
        $get_headofacctype_title = DB::select("select * from acc_head_of_acc_type where head_of_acc_type_code='" . $head_acc_type . "'");
        if ($get_headofacctype_title) {
            $headofacctype_title = $get_headofacctype_title[0]->head_of_acc_type;
        } else {
            $headofacctype_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_glacc_to_report_chartoc_str where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and report_head_title='" . $report_head_title . "' and report_class='" . $report_class . "' and p_head_acc='" . $p_head_acc . "' and assign_head_acc='" . $assign_head_acc . "' and head_acc_type='" . $head_acc_type . "' and group_acc='" . $group_acc . "' and gl_acc='" . $gl_acc . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'headofacctype_title'     => $headofacctype_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getgroupaccdata_forassignglacctorchartacc(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $report_head_title = strtoupper($input['report_head_title']);
        $report_class = strtoupper($input['report_class']);
        $p_head_acc = strtoupper($input['p_head_acc']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $group_acc = strtoupper($input['group_acc']);
        $gl_acc = strtoupper($input['gl_acc']);
        $get_groupacc_title = DB::select("select * from acc_group_accounts where group_acc_code='" . $group_acc . "'");
        if ($get_groupacc_title) {
            $groupacc_title = $get_groupacc_title[0]->group_acc;
        } else {
            $groupacc_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_glacc_to_report_chartoc_str where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and report_head_title='" . $report_head_title . "' and report_class='" . $report_class . "' and p_head_acc='" . $p_head_acc . "' and assign_head_acc='" . $assign_head_acc . "' and head_acc_type='" . $head_acc_type . "' and group_acc='" . $group_acc . "' and gl_acc='" . $gl_acc . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'groupacc_title'     => $groupacc_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getpheadaccdata_forassignglacctorchartacc(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $report_head_title = strtoupper($input['report_head_title']);
        $report_class = strtoupper($input['report_class']);
        $p_head_acc = strtoupper($input['p_head_acc']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $group_acc = strtoupper($input['group_acc']);
        $gl_acc = strtoupper($input['gl_acc']);
        $get_p_head_acc_title = DB::select("select * from acc_particulars_for_report_class where particulars_code='" . $p_head_acc . "'");
        if ($get_p_head_acc_title) {
            $p_head_acc_title = $get_p_head_acc_title[0]->particulars_class;
        } else {
            $p_head_acc_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_glacc_to_report_chartoc_str where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and report_head_title='" . $report_head_title . "' and report_class='" . $report_class . "' and p_head_acc='" . $p_head_acc . "' and assign_head_acc='" . $assign_head_acc . "' and head_acc_type='" . $head_acc_type . "' and group_acc='" . $group_acc . "' and gl_acc='" . $gl_acc . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'p_head_acc_title'     => $p_head_acc_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getglaccdata_forassignglacctorchartacc(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $report_head_title = strtoupper($input['report_head_title']);
        $report_class = strtoupper($input['report_class']);
        $p_head_acc = strtoupper($input['p_head_acc']);
        $assign_head_acc = strtoupper($input['assign_head_acc']);
        $head_acc_type = strtoupper($input['head_acc_type']);
        $group_acc = strtoupper($input['group_acc']);
        $gl_acc = strtoupper($input['gl_acc']);
        $get_gl_acc_title = DB::select("select * from acc_gl_acc_nature where gl_acc_nature_code='" . $gl_acc . "'");
        if ($get_gl_acc_title) {
            $gl_acc_title = $get_gl_acc_title[0]->gl_acc_nature;
        } else {
            $gl_acc_title = "";
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_assign_glacc_to_report_chartoc_str where company='" . $company_code . "' and chart_of_acc_id='" . $chart_of_acc_id . "' and report_head_title='" . $report_head_title . "' and report_class='" . $report_class . "' and p_head_acc='" . $p_head_acc . "' and assign_head_acc='" . $assign_head_acc . "' and head_acc_type='" . $head_acc_type . "' and group_acc='" . $group_acc . "' and gl_acc='" . $gl_acc . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'gl_acc_title'     => $gl_acc_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function assignglacctorchartaccEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $data = DB::table('acc_assign_glacc_to_report_chartoc_str')->select('*')->where('id', $id)->first();

        return view("accounts.finance.reporting_chart_of_acc_stru.assignglacctorchartacc.edit")->with(['data' => $data]);
    }

    public function assignglacctorchartaccUpdate(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'company' => 'required',
                'chart_of_acc_id' => 'required',
                'report_head_title' => 'required',
                'report_class' => 'required',
                'p_head_acc' => 'required',
                'assign_head_acc' => 'required',
                'head_acc_type' => 'required',
                'group_acc' => 'required',
                'gl_acc' => 'required',
            ],
            [
                'company.required' => 'This Field is Required',
                'chart_of_acc_id.required' => 'This Field is Required',
                'report_head_title.required' => 'This Field is Required',
                'report_class.required' => 'This Field is Required',
                'p_head_acc.required' => 'This Field is Required',
                'assign_head_acc.required' => 'This Field is Required',
                'head_acc_type.required' => 'This Field is Required',
                'group_acc.required' => 'This Field is Required',
                'gl_acc.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }


        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = AssignGLAccToReportChartoaStr::find($id);
        $edit_data->company = strtoupper($input['company']);
        $edit_data->chart_of_acc_id = strtoupper($input['chart_of_acc_id']);
        $edit_data->report_head_title = strtoupper($input['report_head_title']);
        $edit_data->report_class = strtoupper($input['report_class']);
        $edit_data->p_head_acc = strtoupper($input['p_head_acc']);
        $edit_data->assign_head_acc = strtoupper($input['assign_head_acc']);
        $edit_data->head_acc_type = strtoupper($input['head_acc_type']);
        $edit_data->group_acc = strtoupper($input['group_acc']);
        $edit_data->gl_acc = strtoupper($input['gl_acc']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/assignglacctorchartacc/list')->with('status', 'Record Updated Successfully');
    }
}

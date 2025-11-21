<?php

namespace App\Http\Controllers\Accounts;

use Redirect;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BankReconciliationExport;
use Illuminate\Support\Facades\Validator;
use App\Imports\AccountBankStatementImport;
use App\Models\Accounts\Finance\AccountBanks;
use App\Models\Accounts\Finance\AccountBanksBranch;
use App\Models\Accounts\Finance\AccountBanksNature;
use App\Models\Accounts\Finance\AccountBanksStatus;
use App\Models\Accounts\Finance\AccountBanksProfile;
use App\Models\Accounts\Finance\AccountBanksAccounts;
use App\Models\Accounts\Finance\AccountBanksStatement;
use App\Models\Accounts\Finance\AccountBanksHeadOffice;
use App\Models\Accounts\Finance\AccountBanksInstrument;
use App\Models\Accounts\Finance\AccountBanksInvestment;
use App\Models\Accounts\Finance\AccountBanksInstrumentLots;
use App\Models\Accounts\Finance\AccountBanksInvestmentItem;
use App\Models\Accounts\Finance\AccountBanksInvestmentType;
use App\Models\Accounts\Finance\AccountBanksInstrumentTypes;
use App\Models\Accounts\Finance\AccountBanksInvestmentGroup;
use App\Models\Accounts\Finance\AccountBanksInvestmentGroupClass;
use App\Models\Accounts\Finance\AccountBanksInstrumentCancelTypes;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat\Wizard\Accounting;

class BankReconciliationController extends Controller
{

    //*************************************** Create Bank Code *************************************** //
    public function bankList()
    {
        $data_list = DB::table('acc_banks')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.banking_management.cash_bank.bankList', compact('data_list'));
    }


    public function bankForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        $data_list = DB::table('acc_banks')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.banking_management.cash_bank.bankForm', compact('data_list', 'companies'));
    }

    public function getcompanytitlebyid_forbank(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['company_code']);
        $bank_code = strtoupper($input['bank_code']);
        $bank_title = strtoupper($input['bank_title']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        //  check duplicate

        // if (isset($input['edit_request'])) {
        //     if ($input['edit_request'] == 1) {
        //         // $check_duplicate_1 = DB::select("select * from acc_banks where assign_company='" . $company_code . "' and bank_title='" . $bank_title . "'");
        //         $check_duplicate_2 = DB::select("select * from acc_banks where assign_company='" . $company_code . "' and bank_title='" . $bank_title . "' and bank_code='" . $bank_code . "'");
        //         $check_duplicate_3 = DB::select("select * from acc_banks where bank_code='" . $bank_code . "'");
        //         if ($check_duplicate_2 || $check_duplicate_3) {
        //             $check_duplicate = 1;
        //         } else {
        //             $check_duplicate = [];
        //         }
        //     } elseif ($input['edit_request'] == 0) {

        //         $check_duplicate_1 = DB::select("select * from acc_banks where assign_company='" . $company_code . "' and bank_title='" . $bank_title . "'");
        //         // $check_duplicate_2 = DB::select("select * from acc_banks where assign_company='" . $company_code . "' and bank_title='" . $bank_title . "' and bank_code='" . $bank_code . "'");
        //         $check_duplicate_2 = DB::select("select * from acc_banks where assign_company='" . $company_code . "' and bank_title='" . $bank_title . "' and bank_code='" . $bank_code . "'");
        //         if ($check_duplicate_1 || $check_duplicate_2) {
        //             $check_duplicate = 1;
        //         } else {
        //             $check_duplicate = [];
        //         }
        //         // dd($check_duplicate_1,$check_duplicate_2,$check_duplicate);
        //     } else {
        //     }
        // } else {
        $check_duplicate = DB::select("select * from acc_banks where assign_company='" . $company_code . "' and bank_title='" . $bank_title . "' or bank_code='" . $bank_code . "'");
        // }

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function checkduplicatedata_forbank(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['company_code']);
        $bank_code = strtoupper($input['bank_code']);
        $bank_title = strtoupper($input['bank_title']);

        //  check duplicate

        if (isset($input['edit_request'])) {
            if ($input['edit_request'] == 1) {
                // $check_duplicate_1 = DB::select("select * from acc_banks where assign_company='" . $company_code . "' and bank_title='" . $bank_title . "'");
                $check_duplicate_2 = DB::select("select * from acc_banks where assign_company='" . $company_code . "' and bank_title='" . $bank_title . "' and bank_code='" . $bank_code . "'");
                $check_duplicate_3 = DB::select("select * from acc_banks where bank_code='" . $bank_code . "'");
                if ($check_duplicate_2 || $check_duplicate_3) {
                    $check_duplicate = 1;
                } else {
                    $check_duplicate = [];
                }
            } elseif ($input['edit_request'] == 0) {

                $check_duplicate_1 = DB::select("select * from acc_banks where assign_company='" . $company_code . "' and bank_title='" . $bank_title . "'");
                // $check_duplicate_2 = DB::select("select * from acc_banks where assign_company='" . $company_code . "' and bank_title='" . $bank_title . "' and bank_code='" . $bank_code . "'");
                $check_duplicate_2 = DB::select("select * from acc_banks where assign_company='" . $company_code . "' and bank_title='" . $bank_title . "' and bank_code='" . $bank_code . "'");
                if ($check_duplicate_1 || $check_duplicate_2) {
                    $check_duplicate = 1;
                } else {
                    $check_duplicate = [];
                }
                // dd($check_duplicate_1,$check_duplicate_2,$check_duplicate);
            } else {
            }
        } else {
            $check_duplicate = DB::select("select * from acc_banks where assign_company='" . $company_code . "' and bank_title='" . $bank_title . "' or bank_code='" . $bank_code . "'");
        }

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

    public function bankSubmit(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'bank_code' => 'required',
                'bank_title' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'bank_code.required' => 'This Field is Required',
                'bank_title.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = AccountBanks::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'bank_code' => strtoupper($data['bank_code']),
                'bank_title' => strtoupper($data['bank_title']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/form/bank/code')->with('success', 'Record Added Successfully');
    }

    public function bankEdit(Request $request)
    {
        $input = $request->all();
        $id = base64_decode($input['id']);

        $data = DB::table('acc_banks')->select('*')->where('id', $id)->first();

        return view("accounts.cash_bank.bankEdit")->with(['data' => $data]);
    }


    public function bankUpdate(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'bank_code' => 'required',
                'bank_title' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'bank_code.required' => 'This Field is Required',
                'bank_title.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = AccountBanks::find($id);
        $edit_data->assign_company = strtoupper($input['assign_company']);
        $edit_data->bank_code = strtoupper($input['bank_code']);
        $edit_data->bank_title = strtoupper($input['bank_title']);
        $edit_data->updated_by = $userprofile->emp_id;

        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/list/bank/code')->with('success', 'Record Updated Successfully');
    }


    //*************************************** Create Bank Head Office ***************************************//

    public function bankHeadOfficeList()
    {
        $data_list = DB::table('acc_banks_head_office')

            ->join('acc_provinces', 'acc_banks_head_office.assign_state', '=', 'acc_provinces.province_code')
            ->join('acc_banks', 'acc_banks_head_office.assign_bank', '=', 'acc_banks.bank_code')
            ->join('acc_cities', 'acc_banks_head_office.assign_city', '=', 'acc_cities.city_code')
            ->join('acc_company_countries', 'acc_banks_head_office.assign_country', '=', 'acc_company_countries.country_code')

            ->where('acc_banks_head_office.status', 'Active')

            ->orderBy('acc_banks_head_office.id', 'DESC')

            ->select('acc_banks_head_office.*', 'acc_provinces.province_name', 'acc_banks.bank_title', 'acc_cities.city_name', 'acc_company_countries.country_name')->get();

        return view('accounts.finance.banking_management.bank_head_office.bankHeadOfficeList', compact('data_list'));
    }

    public function bankHeadOfficeForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        $banks = DB::table('acc_banks')->select('*')->get();
        $countrys = DB::table('acc_company_countries')->select('*')->get();
        $states = DB::table('acc_provinces')->select('*')->get();
        $cities = DB::table('acc_cities')->select('*')->get();

        $data_list = DB::table('acc_banks_head_office')

            ->join('acc_provinces', 'acc_banks_head_office.assign_state', '=', 'acc_provinces.province_code')
            ->join('acc_banks', 'acc_banks_head_office.assign_bank', '=', 'acc_banks.bank_code')
            ->join('acc_cities', 'acc_banks_head_office.assign_city', '=', 'acc_cities.city_code')
            ->join('acc_company_countries', 'acc_banks_head_office.assign_country', '=', 'acc_company_countries.country_code')

            ->where('acc_banks_head_office.status', 'Active')

            ->orderBy('acc_banks_head_office.id', 'DESC')

            ->select('acc_banks_head_office.*', 'acc_provinces.province_name', 'acc_banks.bank_title', 'acc_cities.city_name', 'acc_company_countries.country_name')->get();

        return view('accounts.finance.banking_management.bank_head_office.bankHeadOfficeForm', compact('countrys', 'banks', 'states', 'cities', 'data_list', 'companies'));
    }

    public function getcompanytitlebyid_forbankheadoffice(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $head_office_code = strtoupper($input['head_office_code']);
        $head_office_title = strtoupper($input['head_office_title']);
        $assign_bank = strtoupper($input['assign_bank']);
        $assign_country = strtoupper($input['assign_country']);
        $assign_state = strtoupper($input['assign_state']);
        $assign_city = strtoupper($input['assign_city']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        //GET Bank By Company

        $banks_dropdown_data = DB::table('acc_banks')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $banks_dropdown = '';
        $banks_dropdown .= '<option value="">Select</option>';
        foreach ($banks_dropdown_data as $row) {
            $banks_dropdown .= '<option value="' . $row->bank_code . '">' . $row->bank_title . ' - (' . $row->bank_code . ')</option>';
        }

        //GET Bank By Company

        //GET Country

        $country_dropdown_data = DB::table('acc_company_countries')->select('*')->where('company_code', $company_code)->get();

        $country_dropdown = '';
        $country_dropdown .= '<option value="">Select</option>';
        foreach ($country_dropdown_data as $row) {
            $country_dropdown .= '<option value="' . $row->country_code . '">' . $row->country_name . ' - (' . $row->country_code . ')</option>';
        }

        //GET Country

        //GET State

        $state_dropdown_data = DB::table('acc_provinces')->select('*')->where('company_code', $company_code)->get();

        $state_dropdown = '';
        $state_dropdown .= '<option value="">Select</option>';
        foreach ($state_dropdown_data as $row) {
            $state_dropdown .= '<option value="' . $row->province_code . '">' . $row->province_name . ' - (' . $row->province_code . ')</option>';
        }

        //GET State

        //GET City

        $city_dropdown_data = DB::table('acc_cities')->select('*')->where('company_code', $company_code)->get();

        $city_dropdown = '';
        $city_dropdown .= '<option value="">Select</option>';
        foreach ($city_dropdown_data as $row) {
            $city_dropdown .= '<option value="' . $row->city_code . '">' . $row->city_name . ' - (' . $row->city_code . ')</option>';
        }

        //GET City

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_banks_head_office where assign_company='" . $company_code . "' and head_office_title='" . $head_office_title . "' and assign_country='" . $assign_country . "' and assign_state='" . $assign_state . "' and assign_city='" . $assign_city . "' and assign_bank='" . $assign_bank . "' or head_office_code='" . $head_office_code . "' ");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'banks_dropdown' => $banks_dropdown,
                'country_dropdown' => $country_dropdown,
                'state_dropdown' => $state_dropdown,
                'city_dropdown' => $city_dropdown,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getbanktitlebyid_forbankheadoffice(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $head_office_code = strtoupper($input['head_office_code']);
        $head_office_title = strtoupper($input['head_office_title']);
        $assign_bank = strtoupper($input['assign_bank']);
        $assign_country = strtoupper($input['assign_country']);
        $assign_state = strtoupper($input['assign_state']);
        $assign_city = strtoupper($input['assign_city']);
        $get_bank_title = DB::select("select * from acc_banks where bank_code='" . $assign_bank . "'");

        if ($get_bank_title) {

            $bank_title = $get_bank_title[0]->bank_title;
        } else {

            $bank_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_banks_head_office where assign_company='" . $company_code . "' and head_office_title='" . $head_office_title . "' and assign_country='" . $assign_country . "' and assign_state='" . $assign_state . "' and assign_city='" . $assign_city . "' and assign_bank='" . $assign_bank . "' or head_office_code='" . $head_office_code . "' ");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'bank_title' => $bank_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getcountrytitlebyid_forbankheadoffice(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $head_office_code = strtoupper($input['head_office_code']);
        $head_office_title = strtoupper($input['head_office_title']);
        $assign_bank = strtoupper($input['assign_bank']);
        $assign_country = strtoupper($input['assign_country']);
        $assign_state = strtoupper($input['assign_state']);
        $assign_city = strtoupper($input['assign_city']);
        $get_country_title = DB::select("select * from acc_company_countries where country_code='" . $assign_country . "'");

        if ($get_country_title) {

            $country_title = $get_country_title[0]->country_name;
        } else {

            $country_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_banks_head_office where assign_company='" . $company_code . "' and head_office_title='" . $head_office_title . "' and assign_country='" . $assign_country . "' and assign_state='" . $assign_state . "' and assign_city='" . $assign_city . "' and assign_bank='" . $assign_bank . "' or head_office_code='" . $head_office_code . "' ");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'country_title' => $country_title,
                'duplicate_error'  => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getstatetitlebyid_forbankheadoffice(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $head_office_code = strtoupper($input['head_office_code']);
        $head_office_title = strtoupper($input['head_office_title']);
        $assign_bank = strtoupper($input['assign_bank']);
        $assign_country = strtoupper($input['assign_country']);
        $assign_state = strtoupper($input['assign_state']);
        $assign_city = strtoupper($input['assign_city']);

        $get_state_title = DB::select("select * from acc_provinces where province_code='" . $assign_state . "'");

        if ($get_state_title) {

            $state_title = $get_state_title[0]->province_name;
        } else {

            $state_title = "";
        }

        $city_dropdown_data = DB::table('acc_cities')->select('*')->where('company_code', $company_code)->where('province_code', $assign_state)->get();

        $city_dropdown = '';
        // $institute_dropdown .= '<option value="">Select</option>';
        foreach ($city_dropdown_data as $row) {
            $city_dropdown .= '<option value="' . $row->city_code . '">' . $row->city_name . ' - (' . $row->city_code . ')</option>';
        }

        if ($city_dropdown_data) {

            $city_title = $city_dropdown_data[0]->city_name;
        } else {

            $city_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_banks_head_office where assign_company='" . $company_code . "' and head_office_title='" . $head_office_title . "' and assign_country='" . $assign_country . "' and assign_state='" . $assign_state . "' and assign_city='" . $assign_city . "' and assign_bank='" . $assign_bank . "' or head_office_code='" . $head_office_code . "' ");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'state_title' => $state_title,
                'city_dropdown' => $city_dropdown,
                'city_title' => $city_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getcitytitlebyid_forbankheadoffice(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $head_office_code = strtoupper($input['head_office_code']);
        $head_office_title = strtoupper($input['head_office_title']);
        $assign_bank = strtoupper($input['assign_bank']);
        $assign_country = strtoupper($input['assign_country']);
        $assign_state = strtoupper($input['assign_state']);
        $assign_city = strtoupper($input['assign_city']);
        $get_city_title = DB::select("select * from acc_cities where city_code='" . $assign_city . "'");

        if ($get_city_title) {

            $city_title = $get_city_title[0]->city_name;
        } else {

            $city_title = "";
        }


        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_head_office where assign_company='" . $company_code . "' and head_office_title='" . $head_office_title . "' and assign_country='" . $assign_country . "' and assign_state='" . $assign_state . "' and assign_city='" . $assign_city . "' and assign_bank='" . $assign_bank . "' or head_office_code='" . $head_office_code . "' ");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'city_title' => $city_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function checkduplicatedata_forbankheadoffice(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $head_office_code = strtoupper($input['head_office_code']);
        $head_office_title = strtoupper($input['head_office_title']);
        $assign_bank = strtoupper($input['assign_bank']);
        $assign_country = strtoupper($input['assign_country']);
        $assign_state = strtoupper($input['assign_state']);
        $assign_city = strtoupper($input['assign_city']);

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_banks_head_office where assign_company='" . $company_code . "' and head_office_title='" . $head_office_title . "' and assign_country='" . $assign_country . "' and assign_state='" . $assign_state . "' and assign_city='" . $assign_city . "' and assign_bank='" . $assign_bank . "' or head_office_code='" . $head_office_code . "' ");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function bankHeadOfficeSubmit(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'assign_bank' => 'required',
                'assign_country' => 'required',
                'assign_state' => 'required',
                'assign_city' => 'required',
                'head_office_code' => 'required',
                'head_office_title' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'assign_bank.required' => 'This Field is Required',
                'assign_country.required' => 'This Field is Required,',
                'assign_state.required' => 'This Field is Required',
                'assign_city.required' => 'This Field is Required',
                'head_office_code.required' => 'This Field is Required',
                'head_office_title.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = AccountBanksHeadOffice::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'assign_bank' => strtoupper($data['assign_bank']),
                'assign_country' => strtoupper($data['assign_country']),
                'assign_state' => strtoupper($data['assign_state']),
                'assign_city' => strtoupper($data['assign_city']),
                'head_office_code' => strtoupper($data['head_office_code']),
                'head_office_title' => strtoupper($data['head_office_title']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/form/bank-head-office')->with('success', 'Record Added Successfully');
    }

    public function bankHeadOfficeEdit(Request $request)
    {
        $input = $request->all();
        $id = base64_decode($input['id']);

        $companies = DB::table('acc_companies')->select('*')->get();
        $banks = DB::table('acc_banks_head_office')->select('*')->where('id', $id)->first();
        return view("accounts.bank_head_office.bankHeadOfficeEdit")->with(['companies' => $companies, 'banks' => $banks]);
    }

    public function bankHeadOfficeUpdate(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'assign_bank' => 'required',
                'assign_country' => 'required',
                'assign_state' => 'required',
                'assign_city' => 'required',
                'head_office_code' => 'required',
                'head_office_title' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'assign_bank.required' => 'This Field is Required',
                'assign_country.required' => 'This Field is Required',
                'assign_state.required' => 'This Field is Required',
                'assign_city.required' => 'This Field is Required',
                'head_office_code.required' => 'This Field is Required',
                'head_office_title.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = AccountBanksHeadOffice::find($id);
        $edit_data->assign_company = strtoupper($input['assign_company']);
        $edit_data->assign_bank = strtoupper($input['assign_bank']);
        $edit_data->assign_country = strtoupper($input['assign_country']);
        $edit_data->assign_state = strtoupper($input['assign_state']);
        $edit_data->assign_city = strtoupper($input['assign_city']);
        $edit_data->head_office_code = strtoupper($input['head_office_code']);
        $edit_data->head_office_title = strtoupper($input['head_office_title']);
        $edit_data->updated_by = $userprofile->emp_id;

        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/list/bank-head-office')->with('success', 'Record Updated Successfully');
    }

    //*************************************** Create Bank Branch ***************************************//

    // Create Bank Branch
    public function bankBranchList()
    {
        $data_list = DB::table('acc_banks_branches')

            ->join('acc_provinces', 'acc_banks_branches.assign_state', '=', 'acc_provinces.province_code')
            ->join('acc_banks_head_office', 'acc_banks_branches.assign_head_office', '=', 'acc_banks_head_office.head_office_code')
            ->join('acc_cities', 'acc_banks_branches.assign_city', '=', 'acc_cities.city_code')
            ->join('acc_company_countries', 'acc_banks_branches.assign_country', '=', 'acc_company_countries.country_code')

            ->where('acc_banks_branches.status', 'Active')

            ->orderBy('acc_banks_branches.id', 'DESC')

            ->select('acc_banks_branches.*', 'acc_provinces.province_name', 'acc_banks_head_office.head_office_title', 'acc_company_countries.country_name', 'acc_cities.city_name')->get();

        return view('accounts.finance.banking_management.bank_branch.bankBranchList')->with(['data_list' => $data_list]);
    }

    public function bankBranchForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        $headoffices = DB::table('acc_banks_head_office')->select('*')->get();
        $countrys = DB::table('acc_company_countries')->select('*')->get();
        $states = DB::table('acc_provinces')->select('*')->get();
        $cities = DB::table('acc_cities')->select('*')->get();

        $data_list = DB::table('acc_banks_branches')

            ->join('acc_provinces', 'acc_banks_branches.assign_state', '=', 'acc_provinces.province_code')
            ->join('acc_banks_head_office', 'acc_banks_branches.assign_head_office', '=', 'acc_banks_head_office.head_office_code')
            ->join('acc_cities', 'acc_banks_branches.assign_city', '=', 'acc_cities.city_code')
            ->join('acc_company_countries', 'acc_banks_branches.assign_country', '=', 'acc_company_countries.country_code')

            ->where('acc_banks_branches.status', 'Active')

            ->orderBy('acc_banks_branches.id', 'DESC')

            ->select('acc_banks_branches.*', 'acc_provinces.province_name', 'acc_banks_head_office.head_office_title', 'acc_company_countries.country_name', 'acc_cities.city_name')->get();

        return view('accounts.finance.banking_management.bank_branch.bankBranchForm')->with(['companies' => $companies, 'headoffices' => $headoffices, 'countrys' => $countrys, 'states' => $states, 'cities' => $cities, 'data_list' => $data_list]);
    }

    public function getcompanytitlebyid_forbankbranch(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_head_office = strtoupper($input['assign_head_office']);
        $assign_country = strtoupper($input['assign_country']);
        $assign_state = strtoupper($input['assign_state']);
        $assign_city = strtoupper($input['assign_city']);
        $zone_code = strtoupper($input['zone_code']);
        $zone_title = strtoupper($input['zone_title']);
        $bank_branch_code = strtoupper($input['bank_branch_code']);
        $bank_branch_title = strtoupper($input['bank_branch_title']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        //GET Bank By Company

        $banks_dropdown_data = DB::table('acc_banks_head_office')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $banks_dropdown = '';
        $banks_dropdown .= '<option value="">Select</option>';
        foreach ($banks_dropdown_data as $row) {
            $banks_dropdown .= '<option value="' . $row->head_office_code . '">' . $row->head_office_title . ' - (' . $row->head_office_code . ')</option>';
        }

        //GET Bank By Company

        //GET Country

        $country_dropdown_data = DB::table('acc_company_countries')->select('*')->where('company_code', $company_code)->get();

        $country_dropdown = '';
        $country_dropdown .= '<option value="">Select</option>';
        foreach ($country_dropdown_data as $row) {
            $country_dropdown .= '<option value="' . $row->country_code . '">' . $row->country_name . ' - (' . $row->country_code . ')</option>';
        }

        //GET Country

        //GET State

        $state_dropdown_data = DB::table('acc_provinces')->select('*')->where('company_code', $company_code)->get();

        $state_dropdown = '';
        $state_dropdown .= '<option value="">Select</option>';
        foreach ($state_dropdown_data as $row) {
            $state_dropdown .= '<option value="' . $row->province_code . '">' . $row->province_name . ' - (' . $row->province_code . ')</option>';
        }

        //GET State

        //GET City

        $city_dropdown_data = DB::table('acc_cities')->select('*')->where('company_code', $company_code)->get();

        $city_dropdown = '';
        $city_dropdown .= '<option value="">Select</option>';
        foreach ($city_dropdown_data as $row) {
            $city_dropdown .= '<option value="' . $row->city_code . '">' . $row->city_name . ' - (' . $row->city_code . ')</option>';
        }

        //GET City

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_branches where assign_company='" . $company_code . "' and assign_head_office='" . $assign_head_office . "' and assign_country='" . $assign_country . "' and assign_state='" . $assign_state . "' and assign_city='" . $assign_city . "' and zone_code='" . $zone_code . "' and zone_title='" . $zone_title . "' and bank_branch_title='" . $bank_branch_title . "' or bank_branch_code='" . $bank_branch_code . "' ");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'banks_dropdown' => $banks_dropdown,
                'country_dropdown' => $country_dropdown,
                'state_dropdown' => $state_dropdown,
                'city_dropdown' => $city_dropdown,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getheadofficebyid_forbankbranch(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_head_office = strtoupper($input['assign_head_office']);
        $assign_country = strtoupper($input['assign_country']);
        $assign_state = strtoupper($input['assign_state']);
        $assign_city = strtoupper($input['assign_city']);
        $zone_code = strtoupper($input['zone_code']);
        $zone_title = strtoupper($input['zone_title']);
        $bank_branch_code = strtoupper($input['bank_branch_code']);
        $bank_branch_title = strtoupper($input['bank_branch_title']);

        $get_head_office_title = DB::select("select * from acc_banks_head_office where head_office_code='" . $assign_head_office . "'");

        if ($get_head_office_title) {

            $head_office_title = $get_head_office_title[0]->head_office_title;
        } else {

            $head_office_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_branches where assign_company='" . $company_code . "' and assign_head_office='" . $assign_head_office . "' and assign_country='" . $assign_country . "' and assign_state='" . $assign_state . "' and assign_city='" . $assign_city . "' and zone_code='" . $zone_code . "' and zone_title='" . $zone_title . "' and bank_branch_title='" . $bank_branch_title . "' or bank_branch_code='" . $bank_branch_code . "' ");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'head_office_title' => $head_office_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getcountrytitlebyid_forbankbranch(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_head_office = strtoupper($input['assign_head_office']);
        $assign_country = strtoupper($input['assign_country']);
        $assign_state = strtoupper($input['assign_state']);
        $assign_city = strtoupper($input['assign_city']);
        $zone_code = strtoupper($input['zone_code']);
        $zone_title = strtoupper($input['zone_title']);
        $bank_branch_code = strtoupper($input['bank_branch_code']);
        $bank_branch_title = strtoupper($input['bank_branch_title']);

        $get_country_title = DB::select("select * from acc_company_countries where country_code='" . $assign_country . "'");

        if ($get_country_title) {

            $country_title = $get_country_title[0]->country_name;
        } else {

            $country_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_branches where assign_country='" . $company_code . "' and assign_head_office='" . $assign_head_office . "' and assign_country='" . $assign_country . "' and assign_state='" . $assign_state . "' and assign_city='" . $assign_city . "' and zone_code='" . $zone_code . "' and zone_title='" . $zone_title . "' and bank_branch_title='" . $bank_branch_title . "' or bank_branch_code='" . $bank_branch_code . "' ");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'country_title' => $country_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getstatetitlebyid_forbankbranch(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_head_office = strtoupper($input['assign_head_office']);
        $assign_country = strtoupper($input['assign_country']);
        $assign_state = strtoupper($input['assign_state']);
        $assign_city = strtoupper($input['assign_city']);
        $zone_code = strtoupper($input['zone_code']);
        $zone_title = strtoupper($input['zone_title']);
        $bank_branch_code = strtoupper($input['bank_branch_code']);
        $bank_branch_title = strtoupper($input['bank_branch_title']);

        $get_state_title = DB::select("select * from acc_provinces where province_code='" . $assign_state . "'");

        if ($get_state_title) {

            $state_title = $get_state_title[0]->province_name;
        } else {

            $state_title = "";
        }


        $city_dropdown_data = DB::table('acc_cities')->select('*')->where('company_code', $company_code)->where('province_code', $assign_state)->get();

        $city_dropdown = '';
        // $institute_dropdown .= '<option value="">Select</option>';
        foreach ($city_dropdown_data as $row) {
            $city_dropdown .= '<option value="' . $row->city_code . '">' . $row->city_name . ' - (' . $row->city_code . ')</option>';
        }

        if ($city_dropdown_data) {

            $city_title = $city_dropdown_data[0]->city_name;
        } else {

            $city_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_banks_branches where assign_state='" . $company_code . "' and assign_head_office='" . $assign_head_office . "' and assign_country='" . $assign_country . "' and assign_state='" . $assign_state . "' and assign_city='" . $assign_city . "' and zone_code='" . $zone_code . "' and zone_title='" . $zone_title . "' and bank_branch_title='" . $bank_branch_title . "' or bank_branch_code='" . $bank_branch_code . "' ");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'state_title' => $state_title,
                'city_title' => $city_title,
                'city_dropdown' => $city_dropdown,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getcitytitlebyid_forbankbranch(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_head_office = strtoupper($input['assign_head_office']);
        $assign_country = strtoupper($input['assign_country']);
        $assign_state = strtoupper($input['assign_state']);
        $assign_city = strtoupper($input['assign_city']);
        $zone_code = strtoupper($input['zone_code']);
        $zone_title = strtoupper($input['zone_title']);
        $bank_branch_code = strtoupper($input['bank_branch_code']);
        $bank_branch_title = strtoupper($input['bank_branch_title']);

        $get_city_title = DB::select("select * from acc_cities where city_code='" . $assign_city . "'");

        if ($get_city_title) {

            $city_title = $get_city_title[0]->city_name;
        } else {

            $city_title = "";
        }


        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_branches where assign_state='" . $company_code . "' and assign_head_office='" . $assign_head_office . "' and assign_country='" . $assign_country . "' and assign_state='" . $assign_state . "' and assign_city='" . $assign_city . "' and zone_code='" . $zone_code . "' and zone_title='" . $zone_title . "' and bank_branch_title='" . $bank_branch_title . "' or bank_branch_code='" . $bank_branch_code . "' ");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'city_title'     => $city_title,
                'duplicate_error'     => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function checkduplicatedata_forbankbranch(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_head_office = strtoupper($input['assign_head_office']);
        $assign_country = strtoupper($input['assign_country']);
        $assign_state = strtoupper($input['assign_state']);
        $assign_city = strtoupper($input['assign_city']);
        $zone_code = strtoupper($input['zone_code']);
        $zone_title = strtoupper($input['zone_title']);
        $bank_branch_code = strtoupper($input['bank_branch_code']);
        $bank_branch_title = strtoupper($input['bank_branch_title']);

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_branches where assign_company='" . $company_code . "' and assign_head_office='" . $assign_head_office . "' and assign_country='" . $assign_country . "' and assign_state='" . $assign_state . "' and assign_city='" . $assign_city . "' and zone_code='" . $zone_code . "' and zone_title='" . $zone_title . "' and bank_branch_title='" . $bank_branch_title . "' or bank_branch_code='" . $bank_branch_code . "' ");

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

    public function bankBranchSubmit(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'assign_head_office' => 'required',
                'assign_country' => 'required',
                'assign_city' => 'required',
                'assign_state' => 'required',
                // 'zone_code' => 'required',
                'zone_title' => 'required',
                'bank_branch_code' => 'required',
                'bank_branch_title' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'assign_head_office.required' => 'This Field is Required',
                'assign_country.required' => 'This Field is Required,',
                'assign_city.required' => 'This Field is Required',
                'assign_state.required' => 'This Field is Required',
                // 'zone_code.required' => 'This Field is Required',
                'zone_title.required' => 'This Field is Required',
                'bank_branch_code.required' => 'This Field is Required',
                'bank_branch_title.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = AccountBanksBranch::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'assign_head_office' => strtoupper($data['assign_head_office']),
                'assign_country' => strtoupper($data['assign_country']),
                'assign_state' => strtoupper($data['assign_state']),
                'assign_city' => strtoupper($data['assign_city']),
                'zone_code' => strtoupper($data['zone_code']),
                'zone_title' => strtoupper($data['zone_title']),
                'bank_branch_code' => strtoupper($data['bank_branch_code']),
                'bank_branch_title' => strtoupper($data['bank_branch_title']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        // dd($save_data);

        return redirect('/form/bank-branch')->with('success', 'Record Added Successfully');
    }

    public function bankBranchEdit()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        return view('accounts.finance.banking_management.bank_branch.bankBranchEdit')->with(['companies' => $companies]);
    }

    //*************************************** Create Bank Account Nature ***************************************//

    public function bankNatureList()
    {
        $data_list = DB::table('acc_banks_nature')->get();

        return view('accounts.finance.banking_management.bank_nature.bankNatureList')->with(['data_list' => $data_list]);
    }

    public function bankNatureForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        $data_list = DB::table('acc_banks_nature')->get();

        return view('accounts.finance.banking_management.bank_nature.bankNatureForm')->with(['companies' => $companies, 'data_list' => $data_list]);
    }

    public function getcompanytitlebyid_forbanknature(Request $request)
    {
        $input = $request->all();

        $assign_company = strtoupper($input['assign_company']);
        $assign_bank_code = strtoupper($input['assign_bank_code']);
        $bank_nature_code = strtoupper($input['bank_nature_code']);
        $bank_nature_name = strtoupper($input['bank_nature_name']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $assign_company . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        //GET Bank Code By Company

        $banks_dropdown_data = DB::table('acc_banks')->select('*')->where('assign_company', $assign_company)->where('status', 'Active')->get();

        $banks_dropdown = '';
        $banks_dropdown .= '<option value="">Select</option>';
        foreach ($banks_dropdown_data as $row) {
            $banks_dropdown .= '<option value="' . $row->bank_code . '">' . $row->bank_title . ' - (' . $row->bank_code . ')</option>';
        }

        //GET Bank Code By Company


        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_nature where assign_company='" . $assign_company . "' and assign_bank_code='" . $assign_bank_code . "' and bank_nature_code='" . $bank_nature_code . "' and bank_nature_name='" . $bank_nature_name . "'");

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
                'banks_dropdown'     => $banks_dropdown,
                'duplicate_error'     => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function banktitlebyid_forbanknature(Request $request)
    {
        $input = $request->all();

        $assign_company = strtoupper($input['assign_company']);
        $assign_bank_code = strtoupper($input['assign_bank_code']);
        $bank_nature_code = strtoupper($input['bank_nature_code']);
        $bank_nature_name = strtoupper($input['bank_nature_name']);

        $get_bank_title = DB::select("select * from acc_banks where assign_company='" . $assign_company . "'");

        if ($get_bank_title) {

            $bank_title = $get_bank_title[0]->bank_title;
        } else {

            $bank_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_nature where assign_company='" . $assign_company . "' and assign_bank_code='" . $assign_bank_code . "' and bank_nature_code='" . $bank_nature_code . "' and bank_nature_name='" . $bank_nature_name . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'bank_title' => $bank_title,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function checkduplicatedata_forbanknature(Request $request)
    {
        $input = $request->all();

        $assign_company = strtoupper($input['assign_company']);
        $assign_bank_code = strtoupper($input['assign_bank_code']);
        $bank_nature_code = strtoupper($input['bank_nature_code']);
        $bank_nature_name = strtoupper($input['bank_nature_name']);

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_nature where assign_company='" . $assign_company . "' and assign_bank_code='" . $assign_bank_code . "' and bank_nature_code='" . $bank_nature_code . "' and bank_nature_name='" . $bank_nature_name . "'");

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

    public function bankNatureSubmit(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'assign_bank_code' => 'required',
                'bank_nature_code' => 'required',
                'bank_nature_name' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'assign_bank_code.required' => 'This Field is Required',
                'bank_nature_code.required' => 'This Field is Required',
                'bank_nature_name.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = AccountBanksNature::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'assign_bank_code' => strtoupper($data['assign_bank_code']),
                'bank_nature_code' => strtoupper($data['bank_nature_code']),
                'bank_nature_name' => strtoupper($data['bank_nature_name']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        // dd($save_data);

        return redirect('/form/bank-nature')->with('success', 'Record Added Successfully');
    }


    //*************************************** Create Bank Account Status ***************************************//

    public function bankAccountStatusList()
    {
        $data_list = DB::table('acc_banks_account_status')

            ->join('acc_banks', 'acc_banks_account_status.assign_bank', '=', 'acc_banks.bank_code')

            ->where('acc_banks_account_status.status', 'Active')

            ->orderBy('acc_banks_account_status.id', 'DESC')

            ->select('acc_banks_account_status.*', 'acc_banks.bank_title')->get();

        return view('accounts.finance.banking_management.bank_account_status.bankAccountStatusList')->with(['data_list' => $data_list]);
    }

    public function bankAccountStatusForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        $banks = DB::table('acc_banks')->select('*')->get();

        $data_list = DB::table('acc_banks_account_status')

            ->join('acc_banks', 'acc_banks_account_status.assign_bank', '=', 'acc_banks.bank_code')

            ->where('acc_banks_account_status.status', 'Active')

            ->orderBy('acc_banks_account_status.id', 'DESC')

            ->select('acc_banks_account_status.*', 'acc_banks.bank_title')->get();

        return view('accounts.finance.banking_management.bank_account_status.bankAccountStatusForm')->with(['companies' => $companies, 'banks' => $banks, 'data_list' => $data_list]);
    }

    public function bankAccountStatusSubmit(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'assign_bank' => 'required',
                'bank_account_status_code' => 'required',
                'bank_account_status_title' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'assign_bank.required' => 'This Field is Required',
                'bank_account_status_code.required' => 'This Field is Required',
                'bank_account_status_title.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = AccountBanksStatus::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'assign_bank' => strtoupper($data['assign_bank']),
                'bank_account_status_code' => strtoupper($data['bank_account_status_code']),
                'bank_account_status_title' => strtoupper($data['bank_account_status_title']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        // dd($save_data);

        return redirect('/form/bank-account-status')->with('success', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forbankaccountstatus(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_bank = strtoupper($input['assign_bank']);
        $bank_account_status_code = strtoupper($input['bank_account_status_code']);
        $bank_account_status_title = strtoupper($input['bank_account_status_title']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        //GET Bank By Company

        $banks_dropdown_data = DB::table('acc_banks')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $banks_dropdown = '';
        $banks_dropdown .= '<option value="">Select</option>';
        foreach ($banks_dropdown_data as $row) {
            $banks_dropdown .= '<option value="' . $row->bank_code . '">' . $row->bank_title . ' - (' . $row->bank_code . ')</option>';
        }

        //GET Bank By Company

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_account_status where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and bank_account_status_code='" . $bank_account_status_code . "' and bank_account_status_title='" . $bank_account_status_title . "'");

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
                'banks_dropdown'     => $banks_dropdown,
                'duplicate_error'     => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getbanktitlebyid_forbankaccountstatus(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_bank = strtoupper($input['assign_bank']);
        $bank_account_status_code = strtoupper($input['bank_account_status_code']);
        $bank_account_status_title = strtoupper($input['bank_account_status_title']);

        $get_bank_title = DB::select("select * from acc_banks where bank_code='" . $assign_bank . "'");

        if ($get_bank_title) {

            $bank_title = $get_bank_title[0]->bank_title;
        } else {

            $bank_title = "";
        }


        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_account_status where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and bank_account_status_code='" . $bank_account_status_code . "' and bank_account_status_title='" . $bank_account_status_title . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'bank_title'     => $bank_title,
                'duplicate_error'     => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function checkduplicatedata_forbankaccountstatus(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_bank = strtoupper($input['assign_bank']);
        $bank_account_status_code = strtoupper($input['bank_account_status_code']);
        $bank_account_status_title = strtoupper($input['bank_account_status_title']);

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_account_status where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and bank_account_status_code='" . $bank_account_status_code . "' and bank_account_status_title='" . $bank_account_status_title . "'");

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

    public function bankAccountStatusEdit()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        return view('accounts.finance.banking_management.bank_account_status.bankAccountStatusEdit')->with(['companies' => $companies]);
    }

    //*************************************** Create Bank Profile ***************************************//

    public function bankProfileEdit()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        return view('accounts.finance.banking_management.maintain_bank_profile.bankProfileEdit')->with(['companies' => $companies]);
    }

    public function bankProfileList()
    {
        $data_list = DB::table('acc_banks_profile')

            ->join('acc_provinces', 'acc_banks_profile.assign_state', '=', 'acc_provinces.province_code')
            ->join('acc_banks_branches', 'acc_banks_profile.assign_bank_branch', '=', 'acc_banks_branches.bank_branch_code')
            ->join('acc_cities', 'acc_banks_profile.assign_city', '=', 'acc_cities.city_code')
            ->join('acc_company_countries', 'acc_banks_profile.assign_country', '=', 'acc_company_countries.country_code')

            ->where('acc_banks_profile.status', 'Active')

            ->orderBy('acc_banks_profile.id', 'DESC')

            ->select('acc_banks_profile.*', 'acc_provinces.province_name', 'acc_banks_branches.bank_branch_title', 'acc_cities.city_name', 'acc_company_countries.country_name')->get();

        return view('accounts.finance.banking_management.maintain_bank_profile.bankProfileList')->with(['data_list' => $data_list]);
    }

    public function bankProfileForm()
    {

        $companies = DB::table('acc_companies')->select('*')->get();
        $bankbranches = DB::table('acc_banks_branch')->select('*')->get();
        $banks = DB::table('acc_banks')->select('*')->get();
        $countrys = DB::table('acc_company_countries')->select('*')->get();
        $states = DB::table('acc_provinces')->select('*')->get();
        $cities = DB::table('acc_cities')->select('*')->get();

        $data_list = DB::table('acc_banks_profile')

            ->where('acc_banks_profile.status', 'Active')

            ->orderBy('acc_banks_profile.id', 'DESC')

            ->select('acc_banks_profile.*')->get();

        return view('accounts.finance.banking_management.maintain_bank_profile.bankProfileForm')->with(['companies' => $companies, 'banks' => $banks, 'bankbranches' => $bankbranches, 'countrys' => $countrys, 'states' => $states, 'cities' => $cities, 'data_list' => $data_list]);
    }

    public function getcompanytitlebyid_forbankprofile(Request $request)
    {
        $input = $request->all();

        $assign_bank = strtoupper($input['assign_bank']);
        // $bank_title = strtoupper($input['bank_title']);
        $company_code = strtoupper($input['assign_company']);
        $assign_bank_branch = strtoupper($input['assign_bank_branch']);
        $assign_country = strtoupper($input['assign_country']);
        $assign_state = strtoupper($input['assign_state']);
        $assign_city = strtoupper($input['assign_city']);
        $bank_ntn_no = strtoupper($input['bank_ntn_no']);
        $srb_no = strtoupper($input['srb_no']);
        $gst_no = strtoupper($input['gst_no']);
        $wboc_no = strtoupper($input['wboc_no']);
        $fax_no = strtoupper($input['fax_no']);
        $head_office_phone = strtoupper($input['head_office_phone']);
        $head_office_email = strtoupper($input['head_office_email']);
        $branch_phone = strtoupper($input['branch_phone']);
        $branch_address = strtoupper($input['branch_address']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        //GET Bank By Company

        // $banks_dropdown_data = DB::table('acc_banks')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        // $banks_dropdown = '';
        // $banks_dropdown .= '<option value="">Select</option>';
        // foreach ($banks_dropdown_data as $row) {
        //     $banks_dropdown .= '<option value="' . $row->bank_code . '">' . $row->bank_title . ' - (' . $row->bank_code . ')</option>';
        // }

        //GET Bank By Company


        //GET Bank Branch By Company

        $bankbranches_dropdown_data = DB::table('acc_banks_branches')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $bankbranches_dropdown = '';
        $bankbranches_dropdown .= '<option value="">Select</option>';
        foreach ($bankbranches_dropdown_data as $row) {
            $bankbranches_dropdown .= '<option value="' . $row->bank_branch_code . '">' . $row->bank_branch_title . ' - (' . $row->bank_branch_code . ')</option>';
        }

        //GET Bank Branch By Company

        //GET Country

        $country_dropdown_data = DB::table('acc_company_countries')->select('*')->where('company_code', $company_code)->get();

        $country_dropdown = '';
        $country_dropdown .= '<option value="">Select</option>';
        foreach ($country_dropdown_data as $row) {
            $country_dropdown .= '<option value="' . $row->country_code . '">' . $row->country_name . ' - (' . $row->country_code . ')</option>';
        }

        //GET Country

        //GET State

        $state_dropdown_data = DB::table('acc_provinces')->select('*')->where('company_code', $company_code)->get();

        $state_dropdown = '';
        $state_dropdown .= '<option value="">Select</option>';
        foreach ($state_dropdown_data as $row) {
            $state_dropdown .= '<option value="' . $row->province_code . '">' . $row->province_name . ' - (' . $row->province_code . ')</option>';
        }

        //GET State

        //GET City

        $city_dropdown_data = DB::table('acc_cities')->select('*')->where('company_code', $company_code)->get();

        $city_dropdown = '';
        $city_dropdown .= '<option value="">Select</option>';
        foreach ($city_dropdown_data as $row) {
            $city_dropdown .= '<option value="' . $row->city_code . '">' . $row->city_name . ' - (' . $row->city_code . ')</option>';
        }

        //GET City

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_banks_profile where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and assign_country='" . $assign_country . "' and assign_state='" . $assign_state . "' and assign_city='" . $assign_city . "' and assign_bank_branch='" . $assign_bank_branch . "' and bank_ntn_no='" . $bank_ntn_no . "' and srb_no='" . $srb_no . "' and wboc_no='" . $wboc_no . "'  and fax_no='" . $fax_no . "'  and head_office_phone='" . $head_office_phone . "'  and head_office_email='" . $head_office_email . "' and branch_address='" . $branch_address . "' and branch_phone='" . $branch_phone . "' and gst_no='" . $gst_no . "' ");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                // 'banks_dropdown' => $banks_dropdown,
                'company_title' => $company_title,
                'bankbranches_dropdown' => $bankbranches_dropdown,
                'country_dropdown' => $country_dropdown,
                'state_dropdown' => $state_dropdown,
                'city_dropdown' => $city_dropdown,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    // public function getbanktitlebyid_forbankprofile(Request $request)
    // {
    //     $input = $request->all();

    //     $assign_bank = strtoupper($input['assign_bank']);
    //     $bank_title = strtoupper($input['bank_title']);
    //     $company_code = strtoupper($input['assign_company']);
    //     $assign_bank_branch = strtoupper($input['assign_bank_branch']);
    //     $assign_country = strtoupper($input['assign_country']);
    //     $assign_state = strtoupper($input['assign_state']);
    //     $assign_city = strtoupper($input['assign_city']);
    //     $bank_ntn_no = strtoupper($input['bank_ntn_no']);
    //     $srb_no = strtoupper($input['srb_no']);
    //     $gst_no = strtoupper($input['gst_no']);
    //     $wboc_no = strtoupper($input['wboc_no']);
    //     $fax_no = strtoupper($input['fax_no']);
    //     $head_office_phone = strtoupper($input['head_office_phone']);
    //     $head_office_email = strtoupper($input['head_office_email']);
    //     $head_office_address = strtoupper($input['head_office_address']);

    //     $get_bank_title = DB::select("select * from acc_banks where bank_code='" . $assign_bank . "'");

    //     if ($get_bank_title) {

    //         $bank_title = $get_bank_title[0]->bank_title;
    //     } else {

    //         $bank_title = "";
    //     }

    //     //  check duplicate
    //     $check_duplicate = DB::select("select * from acc_banks_profile where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and bank_title='" . $bank_title . "' and assign_country='" . $assign_country . "' and assign_state='" . $assign_state . "' and assign_city='" . $assign_city . "' and assign_bank_branch='" . $assign_bank_branch . "' and bank_ntn_no='" . $bank_ntn_no . "' and srb_no='" . $srb_no . "' and wboc_no='" . $wboc_no . "'  and fax_no='" . $fax_no . "'  and head_office_phone='" . $head_office_phone . "'  and head_office_email='" . $head_office_email . "' and head_office_address='" . $head_office_address . "' and gst_no='" . $gst_no . "' ");

    //     if ($check_duplicate) {

    //         $duplicate_error = 1;
    //     } else {

    //         $duplicate_error = 0;
    //     }

    //     //  check duplicate
    //     $output = [
    //         'response' =>
    //         [
    //             'bank_title' => $bank_title,
    //             'duplicate_error' => $duplicate_error,
    //         ],

    //     ];

    //     return response()->json($output);
    // }

    public function getbankbranchtitlebyid_forbankprofile(Request $request)
    {
        $input = $request->all();

        $assign_bank = strtoupper($input['assign_bank']);
        // $bank_title = strtoupper($input['bank_title']);
        $company_code = strtoupper($input['assign_company']);
        $assign_bank_branch = strtoupper($input['assign_bank_branch']);
        $assign_country = strtoupper($input['assign_country']);
        $assign_state = strtoupper($input['assign_state']);
        $assign_city = strtoupper($input['assign_city']);
        $bank_ntn_no = strtoupper($input['bank_ntn_no']);
        $srb_no = strtoupper($input['srb_no']);
        $gst_no = strtoupper($input['gst_no']);
        $wboc_no = strtoupper($input['wboc_no']);
        $fax_no = strtoupper($input['fax_no']);
        $head_office_phone = strtoupper($input['head_office_phone']);
        $head_office_email = strtoupper($input['head_office_email']);
        $branch_phone = strtoupper($input['branch_phone']);
        $branch_address = strtoupper($input['branch_address']);

        $get_bankbranch_title = DB::select("select * from acc_banks_branches where assign_company='" . $company_code . "' and bank_branch_code ='" . $assign_bank_branch . "' ");

        if ($get_bankbranch_title) {

            $bank_branch_title = $get_bankbranch_title[0]->bank_branch_title;
        } else {

            $bank_branch_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_banks_profile where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and assign_country='" . $assign_country . "' and assign_state='" . $assign_state . "' and assign_city='" . $assign_city . "' and assign_bank_branch='" . $assign_bank_branch . "' and bank_ntn_no='" . $bank_ntn_no . "' and srb_no='" . $srb_no . "' and wboc_no='" . $wboc_no . "'  and fax_no='" . $fax_no . "'  and head_office_phone='" . $head_office_phone . "'  and head_office_email='" . $head_office_email . "' and branch_address='" . $branch_address . "' and branch_phone='" . $branch_phone . "' and gst_no='" . $gst_no . "' ");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'bank_branch_title' => $bank_branch_title,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getcountrytitlebyid_forbankprofile(Request $request)
    {
        $input = $request->all();

        $assign_bank = strtoupper($input['assign_bank']);
        // $bank_title = strtoupper($input['bank_title']);
        $company_code = strtoupper($input['assign_company']);
        $assign_bank_branch = strtoupper($input['assign_bank_branch']);
        $assign_country = strtoupper($input['assign_country']);
        $assign_state = strtoupper($input['assign_state']);
        $assign_city = strtoupper($input['assign_city']);
        $bank_ntn_no = strtoupper($input['bank_ntn_no']);
        $srb_no = strtoupper($input['srb_no']);
        $gst_no = strtoupper($input['gst_no']);
        $wboc_no = strtoupper($input['wboc_no']);
        $fax_no = strtoupper($input['fax_no']);
        $head_office_phone = strtoupper($input['head_office_phone']);
        $head_office_email = strtoupper($input['head_office_email']);
        $branch_phone = strtoupper($input['branch_phone']);
        $branch_address = strtoupper($input['branch_address']);

        $get_country_title = DB::select("select * from acc_company_countries where country_code='" . $assign_country . "'");

        if ($get_country_title) {

            $country_title = $get_country_title[0]->country_name;
        } else {

            $country_title = "";
        }

        //  Check Duplicate

        $check_duplicate = DB::select("select * from acc_banks_profile where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and assign_country='" . $assign_country . "' and assign_state='" . $assign_state . "' and assign_city='" . $assign_city . "' and assign_bank_branch='" . $assign_bank_branch . "' and bank_ntn_no='" . $bank_ntn_no . "' and srb_no='" . $srb_no . "' and wboc_no='" . $wboc_no . "'  and fax_no='" . $fax_no . "'  and head_office_phone='" . $head_office_phone . "'  and head_office_email='" . $head_office_email . "' and branch_address='" . $branch_address . "' and branch_phone='" . $branch_phone . "' and gst_no='" . $gst_no . "' ");

        // $check_duplicate = DB::select("select * from acc_banks_profile where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and bank_title='" . $bank_title . "' and assign_country='" . $assign_country . "' and assign_state='" . $assign_state . "' and assign_city='" . $assign_city . "' and assign_bank_branch='" . $assign_bank_branch . "' and bank_ntn_no='" . $bank_ntn_no . "' and srb_no='" . $srb_no . "' and wboc_no='" . $wboc_no . "'  and fax_no='" . $fax_no . "'  and head_office_phone='" . $head_office_phone . "'  and head_office_email='" . $head_office_email . "' and head_office_address='" . $head_office_address . "' and gst_no='" . $gst_no . "' ");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'country_title' => $country_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getstatetitlebyid_forbankprofile(Request $request)
    {
        $input = $request->all();

        $assign_bank = strtoupper($input['assign_bank']);
        // $bank_title = strtoupper($input['bank_title']);
        $company_code = strtoupper($input['assign_company']);
        $assign_bank_branch = strtoupper($input['assign_bank_branch']);
        $assign_country = strtoupper($input['assign_country']);
        $assign_state = strtoupper($input['assign_state']);
        $assign_city = strtoupper($input['assign_city']);
        $bank_ntn_no = strtoupper($input['bank_ntn_no']);
        $srb_no = strtoupper($input['srb_no']);
        $gst_no = strtoupper($input['gst_no']);
        $wboc_no = strtoupper($input['wboc_no']);
        $fax_no = strtoupper($input['fax_no']);
        $head_office_phone = strtoupper($input['head_office_phone']);
        $head_office_email = strtoupper($input['head_office_email']);
        $branch_phone = strtoupper($input['branch_phone']);
        $branch_address = strtoupper($input['branch_address']);

        $get_state_title = DB::select("select * from acc_provinces where province_code='" . $assign_state . "'");

        if ($get_state_title) {

            $state_title = $get_state_title[0]->province_name;
        } else {

            $state_title = "";
        }

        $city_dropdown_data = DB::table('acc_cities')->select('*')->where('company_code', $company_code)->where('province_code', $assign_state)->get();

        $city_dropdown = '';
        // $institute_dropdown .= '<option value="">Select</option>';
        foreach ($city_dropdown_data as $row) {
            $city_dropdown .= '<option value="' . $row->city_code . '">' . $row->city_name . ' - (' . $row->city_code . ')</option>';
        }

        if ($city_dropdown_data) {

            $city_title = $city_dropdown_data[0]->city_name;
        } else {

            $city_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_banks_profile where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and assign_country='" . $assign_country . "' and assign_state='" . $assign_state . "' and assign_city='" . $assign_city . "' and assign_bank_branch='" . $assign_bank_branch . "' and bank_ntn_no='" . $bank_ntn_no . "' and srb_no='" . $srb_no . "' and wboc_no='" . $wboc_no . "'  and fax_no='" . $fax_no . "'  and head_office_phone='" . $head_office_phone . "'  and head_office_email='" . $head_office_email . "' and branch_address='" . $branch_address . "' and branch_phone='" . $branch_phone . "' and gst_no='" . $gst_no . "' ");

        // $check_duplicate = DB::select("select * from acc_banks_profile where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and bank_title='" . $bank_title . "' and assign_country='" . $assign_country . "' and assign_state='" . $assign_state . "' and assign_city='" . $assign_city . "' and assign_bank_branch='" . $assign_bank_branch . "' and bank_ntn_no='" . $bank_ntn_no . "' and srb_no='" . $srb_no . "' and wboc_no='" . $wboc_no . "'  and fax_no='" . $fax_no . "'  and head_office_phone='" . $head_office_phone . "'  and head_office_email='" . $head_office_email . "' and head_office_address='" . $head_office_address . "' and gst_no='" . $gst_no . "' ");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'state_title' => $state_title,
                'city_dropdown' => $city_dropdown,
                'city_title' => $city_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getcitytitlebyid_forbankprofile(Request $request)
    {
        $input = $request->all();

        $assign_bank = strtoupper($input['assign_bank']);
        // $bank_title = strtoupper($input['bank_title']);
        $company_code = strtoupper($input['assign_company']);
        $assign_bank_branch = strtoupper($input['assign_bank_branch']);
        $assign_country = strtoupper($input['assign_country']);
        $assign_state = strtoupper($input['assign_state']);
        $assign_city = strtoupper($input['assign_city']);
        $bank_ntn_no = strtoupper($input['bank_ntn_no']);
        $srb_no = strtoupper($input['srb_no']);
        $gst_no = strtoupper($input['gst_no']);
        $wboc_no = strtoupper($input['wboc_no']);
        $fax_no = strtoupper($input['fax_no']);
        $head_office_phone = strtoupper($input['head_office_phone']);
        $head_office_email = strtoupper($input['head_office_email']);
        $branch_phone = strtoupper($input['branch_phone']);
        $branch_address = strtoupper($input['branch_address']);

        $get_city_title = DB::select("select * from acc_cities where city_code='" . $assign_city . "'");

        if ($get_city_title) {

            $city_title = $get_city_title[0]->city_name;
        } else {

            $city_title = "";
        }


        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_profile where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and assign_country='" . $assign_country . "' and assign_state='" . $assign_state . "' and assign_city='" . $assign_city . "' and assign_bank_branch='" . $assign_bank_branch . "' and bank_ntn_no='" . $bank_ntn_no . "' and srb_no='" . $srb_no . "' and wboc_no='" . $wboc_no . "'  and fax_no='" . $fax_no . "'  and head_office_phone='" . $head_office_phone . "'  and head_office_email='" . $head_office_email . "' and branch_address='" . $branch_address . "' and branch_phone='" . $branch_phone . "' and gst_no='" . $gst_no . "' ");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'city_title'     => $city_title,
                'duplicate_error'     => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function checkduplicatedata_forbankprofile(Request $request)
    {
        $input = $request->all();

        $assign_bank = strtoupper($input['assign_bank']);
        // $bank_title = strtoupper($input['bank_title']);
        $company_code = strtoupper($input['assign_company']);
        $assign_bank_branch = strtoupper($input['assign_bank_branch']);
        $assign_country = strtoupper($input['assign_country']);
        $assign_state = strtoupper($input['assign_state']);
        $assign_city = strtoupper($input['assign_city']);
        $bank_ntn_no = strtoupper($input['bank_ntn_no']);
        $srb_no = strtoupper($input['srb_no']);
        $gst_no = strtoupper($input['gst_no']);
        $wboc_no = strtoupper($input['wboc_no']);
        $fax_no = strtoupper($input['fax_no']);
        $head_office_phone = strtoupper($input['head_office_phone']);
        $head_office_email = strtoupper($input['head_office_email']);
        $branch_phone = strtoupper($input['branch_phone']);
        $branch_address = strtoupper($input['branch_address']);

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_profile where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and assign_country='" . $assign_country . "' and assign_state='" . $assign_state . "' and assign_city='" . $assign_city . "' and assign_bank_branch='" . $assign_bank_branch . "' and bank_ntn_no='" . $bank_ntn_no . "' and srb_no='" . $srb_no . "' and wboc_no='" . $wboc_no . "'  and fax_no='" . $fax_no . "'  and head_office_phone='" . $head_office_phone . "'  and head_office_email='" . $head_office_email . "' and branch_address='" . $branch_address . "' and branch_phone='" . $branch_phone . "' and gst_no='" . $gst_no . "' ");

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

    public function bankProfileSubmit(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_bank' => 'required',
                // 'bank_title' => 'required',
                'assign_company' => 'required',
                'assign_bank_branch' => 'required',
                'assign_country' => 'required',
                'assign_state' => 'required',
                'assign_city' => 'required',
                // 'bank_ntn_no' => 'required',
                // 'srb_no' => 'required',
                // 'gst_no' => 'required',
                // 'wboc_no' => 'required',
                // 'fax_no' => 'required',
                // 'mobile_no' => 'required',
                // 'head_office_phone' => 'required',
                // 'head_office_email' => 'required',
                // 'branch_phone' => 'required',
                // 'branch_address' => 'required',
            ],
            [
                'assign_bank.required' => 'This Field is Required',
                // 'bank_title.required' => 'This Field is Required',
                'assign_company.required' => 'This Field is Required',
                'assign_bank_branch.required' => 'This Field is Required',
                'assign_country.required' => 'This Field is Required',
                'assign_state.required' => 'This Field is Required',
                'assign_city.required' => 'This Field is Required',
                // 'bank_ntn_no.required' => 'This Field is Required',
                // 'srb_no.required' => 'This Field is Required',
                // 'gst_no.required' => 'This Field is Required',
                // 'wboc_no.required' => 'This Field is Required',
                // 'fax_no.required' => 'This Field is Required',
                // 'mobile_no.required' => 'This Field is Required',
                // 'head_office_phone.required' => 'This Field is Required',
                // 'head_office_email.required' => 'This Field is Required',
                // 'branch_phone.required' => 'This Field is Required',
                // 'branch_address.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        // dd($data);

        $save_data = AccountBanksProfile::create(
            [
                'assign_bank' => strtoupper($data['assign_bank']),
                // 'bank_title' => strtoupper($data['bank_title']),
                'assign_company' => strtoupper($data['assign_company']),
                'assign_bank_branch' => strtoupper($data['assign_bank_branch']),
                'assign_country' => strtoupper($data['assign_country']),
                'assign_state' => strtoupper($data['assign_state']),
                'assign_city' => strtoupper($data['assign_city']),
                'bank_ntn_no' => strtoupper($data['bank_ntn_no']),
                'srb_no' => strtoupper($data['srb_no']),
                'gst_no' => strtoupper($data['gst_no']),
                'wboc_no' => strtoupper($data['wboc_no']),
                'fax_no' => strtoupper($data['fax_no']),
                'mobile_no' => strtoupper($data['mobile_no']),
                'head_office_phone' => strtoupper($data['head_office_phone']),
                'head_office_email' => strtoupper($data['head_office_email']),
                'branch_phone' => strtoupper($data['branch_phone']),
                'branch_address' => strtoupper($data['branch_address']),
                'created_by' => $userprofile->emp_id,
            ]
        );



        return redirect('/form/bank-profile')->with('success', 'Record Added Successfully');
    }

    public function bankAccountsList()
    {
        $data_list = DB::table('acc_banks_accounts')

            ->join('acc_provinces', 'acc_banks_accounts.assign_state', '=', 'acc_provinces.province_code')
            ->join('acc_cities', 'acc_banks_accounts.assign_city', '=', 'acc_cities.city_code')
            ->join('acc_company_countries', 'acc_banks_accounts.assign_country', '=', 'acc_company_countries.country_code')
            ->join('acc_banks_branches', 'acc_banks_accounts.assign_bank_branch', '=', 'acc_banks_branches.bank_branch_code')

            ->where('acc_banks_accounts.status', 'Active')

            ->orderBy('acc_banks_accounts.id', 'DESC')

            ->select('acc_banks_accounts.*', 'acc_provinces.province_name', 'acc_cities.city_name', 'acc_company_countries.country_name', 'acc_banks_branches.bank_branch_title')->get();

        return view('accounts.finance.banking_management.maintain_bank_accounts.bankAccountsList')->with(['data_list' => $data_list]);
    }

    public function bankAccountsForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        $banks = DB::table('acc_banks')->select('*')->get();
        $bankbranches = DB::table('acc_banks_branch')->select('*')->get();
        $countrys = DB::table('acc_company_countries')->select('*')->get();
        $states = DB::table('acc_provinces')->select('*')->get();
        $cities = DB::table('acc_cities')->select('*')->get();
        $status = DB::table('acc_banks_account_status')->select('*')->get();

        $data_list = DB::table('acc_banks_accounts')

            ->join('acc_provinces', 'acc_banks_accounts.assign_state', '=', 'acc_provinces.province_code')
            ->join('acc_cities', 'acc_banks_accounts.assign_city', '=', 'acc_cities.city_code')
            ->join('acc_company_countries', 'acc_banks_accounts.assign_country', '=', 'acc_company_countries.country_code')
            ->join('acc_banks_branches', 'acc_banks_accounts.assign_bank_branch', '=', 'acc_banks_branches.bank_branch_code')

            ->where('acc_banks_accounts.status', 'Active')

            ->orderBy('acc_banks_accounts.id', 'DESC')

            ->select('acc_banks_accounts.*', 'acc_provinces.province_name', 'acc_cities.city_name', 'acc_company_countries.country_name', 'acc_banks_branches.bank_branch_title')->get();
        // dd($data_list);
        return view('accounts.finance.banking_management.maintain_bank_accounts.bankAccountsForm')->with(['companies' => $companies, 'banks' => $banks, 'bankbranches' => $bankbranches, 'countrys' => $countrys, 'states' => $states, 'cities' => $cities, 'status' => $status, 'data_list' => $data_list]);
    }

    public function getcompanytitlebyid_forbankaccounts(Request $request)
    {
        $input = $request->all();

        $bank_id = strtoupper($input['bank_id']);
        $bank_title = strtoupper($input['bank_title']);
        $assign_bank_status = strtoupper($input['assign_bank_status']);
        $company_code = strtoupper($input['assign_company']);
        $assign_bank_branch = strtoupper($input['assign_bank_branch']);
        $assign_country = strtoupper($input['assign_country']);
        $assign_state = strtoupper($input['assign_state']);
        $assign_city = strtoupper($input['assign_city']);
        $account_open_date = strtoupper($input['account_open_date']);
        $bank_iban_no = strtoupper($input['bank_iban_no']);
        $bank_branch_code = strtoupper($input['bank_branch_code']);
        $bank_account_no = strtoupper($input['bank_account_no']);
        $bank_with_branch_code = strtoupper($input['bank_with_branch_code']);
        $currency_code = strtoupper($input['currency_code']);
        $assign_bank_nature = strtoupper($input['assign_bank_nature']);
        $assign_sub_gl = strtoupper($input['assign_sub_gl']);
        $account_open_letter = strtoupper($input['account_open_letter']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        //GET Bank By Company

        $banks_dropdown_data = DB::table('acc_banks')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $banks_dropdown = '';
        $banks_dropdown .= '<option value="">Select</option>';
        foreach ($banks_dropdown_data as $row) {
            $banks_dropdown .= '<option value="' . $row->bank_code . '">' . $row->bank_title . ' - (' . $row->bank_code . ')</option>';
        }

        //GET Bank By Company


        //GET Bank Branch By Company

        $bankbranches_dropdown_data = DB::table('acc_banks_branches')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $bankbranches_dropdown = '';
        $bankbranches_dropdown .= '<option value="">Select</option>';
        foreach ($bankbranches_dropdown_data as $row) {
            $bankbranches_dropdown .= '<option value="' . $row->bank_branch_code . '">' . $row->bank_branch_title . ' - (' . $row->bank_branch_code . ')</option>';
        }

        //GET Bank Branch By Company

        //GET Country

        $country_dropdown_data = DB::table('acc_company_countries')->select('*')->where('company_code', $company_code)->get();

        $country_dropdown = '';
        $country_dropdown .= '<option value="">Select</option>';
        foreach ($country_dropdown_data as $row) {
            $country_dropdown .= '<option value="' . $row->country_code . '">' . $row->country_name . ' - (' . $row->country_code . ')</option>';
        }

        //GET Country

        //GET State

        $state_dropdown_data = DB::table('acc_provinces')->select('*')->where('company_code', $company_code)->get();

        $state_dropdown = '';
        $state_dropdown .= '<option value="">Select</option>';
        foreach ($state_dropdown_data as $row) {
            $state_dropdown .= '<option value="' . $row->province_code . '">' . $row->province_name . ' - (' . $row->province_code . ')</option>';
        }

        //GET State

        //GET City

        $city_dropdown_data = DB::table('acc_cities')->select('*')->where('company_code', $company_code)->get();

        $city_dropdown = '';
        $city_dropdown .= '<option value="">Select</option>';
        foreach ($city_dropdown_data as $row) {
            $city_dropdown .= '<option value="' . $row->city_code . '">' . $row->city_name . ' - (' . $row->city_code . ')</option>';
        }

        //GET City

        //GET Company Nature

        $nature_dropdown_data = DB::table('acc_company_natures')->select('*')->where('company_code', $company_code)->get();

        $nature_dropdown = '';
        $nature_dropdown .= '<option value="">Select</option>';
        foreach ($nature_dropdown_data as $row) {
            $nature_dropdown .= '<option value="' . $row->company_nature_code . '">' . $row->company_nature_name . ' - (' . $row->company_nature_code . ')</option>';
        }

        //GET Company Nature

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_accounts where assign_company='" . $company_code . "' and assign_bank_status='" . $assign_bank_status . "' and bank_title='" . $bank_title . "' and account_open_letter='" . $account_open_letter . "' and assign_sub_gl='" . $assign_sub_gl . "' and bank_branch_code='" . $bank_branch_code . "' and assign_bank_nature='" . $assign_bank_nature . "' and currency_code='" . $currency_code . "' and bank_with_branch_code='" . $bank_with_branch_code . "' and bank_id='" . $bank_id . "' and bank_iban_no='" . $bank_iban_no . "' and bank_account_no='" . $bank_account_no . "' and account_open_date='" . $account_open_date . "' and assign_country='" . $assign_country . "' and assign_state='" . $assign_state . "' and assign_city='" . $assign_city . "' and assign_bank_branch='" . $assign_bank_branch . "'");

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
                // 'banks_dropdown'     => $banks_dropdown,
                'bankbranches_dropdown'     => $bankbranches_dropdown,
                'country_dropdown'     => $country_dropdown,
                'nature_dropdown'     => $nature_dropdown,
                'state_dropdown'     => $state_dropdown,
                'city_dropdown'     => $city_dropdown,
                'duplicate_error'     => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getbankbranchtitlebyid_forbankaccounts(Request $request)
    {
        $input = $request->all();

        $bank_id = strtoupper($input['bank_id']);
        $bank_title = strtoupper($input['bank_title']);
        $assign_bank_status = strtoupper($input['assign_bank_status']);
        $company_code = strtoupper($input['assign_company']);
        $assign_bank_branch = strtoupper($input['assign_bank_branch']);
        $assign_country = strtoupper($input['assign_country']);
        $assign_state = strtoupper($input['assign_state']);
        $assign_city = strtoupper($input['assign_city']);
        $account_open_date = strtoupper($input['account_open_date']);
        $bank_iban_no = strtoupper($input['bank_iban_no']);
        $bank_branch_code = strtoupper($input['bank_branch_code']);
        $bank_account_no = strtoupper($input['bank_account_no']);
        $bank_with_branch_code = strtoupper($input['bank_with_branch_code']);
        $currency_code = strtoupper($input['currency_code']);
        $assign_bank_nature = strtoupper($input['assign_bank_nature']);
        $assign_sub_gl = strtoupper($input['assign_sub_gl']);
        $account_open_letter = strtoupper($input['account_open_letter']);


        $get_bankbranch_title = DB::select("select * from acc_banks_branches where assign_company='" . $company_code . "' and bank_branch_code ='" . $assign_bank_branch . "' ");

        if ($get_bankbranch_title) {

            $bank_branch_title = $get_bankbranch_title[0]->bank_branch_title;
        } else {

            $bank_branch_title = "";
        }

        $get_bankbranch_code = DB::select("select * from acc_banks_branches where assign_company='" . $company_code . "' and bank_branch_title ='" . $bank_branch_title . "' ");

        if ($get_bankbranch_code) {

            $bank_branch_code = $get_bankbranch_code[0]->bank_branch_code;
        } else {

            $bank_branch_code = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_banks_accounts where assign_company='" . $company_code . "' and assign_bank_status='" . $assign_bank_status . "' and bank_title='" . $bank_title . "' and account_open_letter='" . $account_open_letter . "' and assign_sub_gl='" . $assign_sub_gl . "' and bank_branch_code='" . $bank_branch_code . "' and assign_bank_nature='" . $assign_bank_nature . "' and currency_code='" . $currency_code . "' and bank_with_branch_code='" . $bank_with_branch_code . "' and bank_id='" . $bank_id . "' and bank_iban_no='" . $bank_iban_no . "' and bank_account_no='" . $bank_account_no . "' and account_open_date='" . $account_open_date . "' and assign_country='" . $assign_country . "' and assign_state='" . $assign_state . "' and assign_city='" . $assign_city . "' and assign_bank_branch='" . $assign_bank_branch . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'bank_branch_code' => $bank_branch_code,
                'bank_branch_title' => $bank_branch_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getcountrytitlebyid_forbankaccounts(Request $request)
    {
        $input = $request->all();

        $bank_id = strtoupper($input['bank_id']);
        $bank_title = strtoupper($input['bank_title']);
        $assign_bank_status = strtoupper($input['assign_bank_status']);
        $company_code = strtoupper($input['assign_company']);
        $assign_bank_branch = strtoupper($input['assign_bank_branch']);
        $assign_country = strtoupper($input['assign_country']);
        $assign_state = strtoupper($input['assign_state']);
        $assign_city = strtoupper($input['assign_city']);
        $account_open_date = strtoupper($input['account_open_date']);
        $bank_iban_no = strtoupper($input['bank_iban_no']);
        $bank_branch_code = strtoupper($input['bank_branch_code']);
        $bank_account_no = strtoupper($input['bank_account_no']);
        $bank_with_branch_code = strtoupper($input['bank_with_branch_code']);
        $currency_code = strtoupper($input['currency_code']);
        $assign_bank_nature = strtoupper($input['assign_bank_nature']);
        $assign_sub_gl = strtoupper($input['assign_sub_gl']);
        $account_open_letter = strtoupper($input['account_open_letter']);

        $get_country_title = DB::select("select * from acc_company_countries where company_code='" . $company_code . "'");

        if ($get_country_title) {

            $country_title = $get_country_title[0]->country_name;
        } else {

            $country_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_banks_accounts where assign_company='" . $company_code . "' and assign_bank_status='" . $assign_bank_status . "' and bank_title='" . $bank_title . "' and account_open_letter='" . $account_open_letter . "' and assign_sub_gl='" . $assign_sub_gl . "' and bank_branch_code='" . $bank_branch_code . "' and assign_bank_nature='" . $assign_bank_nature . "' and currency_code='" . $currency_code . "' and bank_with_branch_code='" . $bank_with_branch_code . "' and bank_id='" . $bank_id . "' and bank_iban_no='" . $bank_iban_no . "' and bank_account_no='" . $bank_account_no . "' and account_open_date='" . $account_open_date . "' and assign_country='" . $assign_country . "' and assign_state='" . $assign_state . "' and assign_city='" . $assign_city . "' and assign_bank_branch='" . $assign_bank_branch . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'country_title' => $country_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getstatetitlebyid_forbankaccounts(Request $request)
    {
        $input = $request->all();

        $bank_id = strtoupper($input['bank_id']);
        $bank_title = strtoupper($input['bank_title']);
        $assign_bank_status = strtoupper($input['assign_bank_status']);
        $company_code = strtoupper($input['assign_company']);
        $assign_bank_branch = strtoupper($input['assign_bank_branch']);
        $assign_country = strtoupper($input['assign_country']);
        $assign_state = strtoupper($input['assign_state']);
        $assign_city = strtoupper($input['assign_city']);
        $account_open_date = strtoupper($input['account_open_date']);
        $bank_iban_no = strtoupper($input['bank_iban_no']);
        $bank_branch_code = strtoupper($input['bank_branch_code']);
        $bank_account_no = strtoupper($input['bank_account_no']);
        $bank_with_branch_code = strtoupper($input['bank_with_branch_code']);
        $currency_code = strtoupper($input['currency_code']);
        $assign_bank_nature = strtoupper($input['assign_bank_nature']);
        $assign_sub_gl = strtoupper($input['assign_sub_gl']);
        $account_open_letter = strtoupper($input['account_open_letter']);

        $get_state_title = DB::select("select * from acc_provinces where company_code='" . $company_code . "' and province_code='" . $assign_state . "'");

        if ($get_state_title) {

            $state_title = $get_state_title[0]->province_name;
        } else {

            $state_title = "";
        }

        $city_dropdown_data = DB::table('acc_cities')->select('*')->where('company_code', $company_code)->where('province_code', $assign_state)->get();

        $city_dropdown = '';
        // $institute_dropdown .= '<option value="">Select</option>';
        foreach ($city_dropdown_data as $row) {
            $city_dropdown .= '<option value="' . $row->city_code . '">' . $row->city_name . ' - (' . $row->city_code . ')</option>';
        }

        if ($city_dropdown_data) {

            $city_title = $city_dropdown_data[0]->city_name;
        } else {

            $city_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_banks_accounts where assign_company='" . $company_code . "' and assign_bank_status='" . $assign_bank_status . "' and bank_title='" . $bank_title . "' and account_open_letter='" . $account_open_letter . "' and assign_sub_gl='" . $assign_sub_gl . "' and bank_branch_code='" . $bank_branch_code . "' and assign_bank_nature='" . $assign_bank_nature . "' and currency_code='" . $currency_code . "' and bank_with_branch_code='" . $bank_with_branch_code . "' and bank_id='" . $bank_id . "' and bank_iban_no='" . $bank_iban_no . "' and bank_account_no='" . $bank_account_no . "' and account_open_date='" . $account_open_date . "' and assign_country='" . $assign_country . "' and assign_state='" . $assign_state . "' and assign_city='" . $assign_city . "' and assign_bank_branch='" . $assign_bank_branch . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'state_title' => $state_title,
                'city_dropdown' => $city_dropdown,
                'city_title' => $city_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getbanknaturetitlebyid_forbankaccounts(Request $request)
    {
        $input = $request->all();

        $bank_id = strtoupper($input['bank_id']);
        $bank_title = strtoupper($input['bank_title']);
        $assign_bank_status = strtoupper($input['assign_bank_status']);
        $company_code = strtoupper($input['assign_company']);
        $assign_bank_branch = strtoupper($input['assign_bank_branch']);
        $assign_country = strtoupper($input['assign_country']);
        $assign_state = strtoupper($input['assign_state']);
        $assign_city = strtoupper($input['assign_city']);
        $account_open_date = strtoupper($input['account_open_date']);
        $bank_iban_no = strtoupper($input['bank_iban_no']);
        $bank_branch_code = strtoupper($input['bank_branch_code']);
        $bank_account_no = strtoupper($input['bank_account_no']);
        $bank_with_branch_code = strtoupper($input['bank_with_branch_code']);
        $currency_code = strtoupper($input['currency_code']);
        $assign_bank_nature = strtoupper($input['assign_bank_nature']);
        $assign_sub_gl = strtoupper($input['assign_sub_gl']);
        $account_open_letter = strtoupper($input['account_open_letter']);

        $get_nature_title = DB::select("select * from acc_company_natures where company_code='" . $company_code . "'");

        if ($get_nature_title) {

            $nature_title = $get_nature_title[0]->company_nature_name;
        } else {

            $nature_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_accounts where assign_company='" . $company_code . "' and assign_bank_status='" . $assign_bank_status . "' and bank_title='" . $bank_title . "' and account_open_letter='" . $account_open_letter . "' and assign_sub_gl='" . $assign_sub_gl . "' and bank_branch_code='" . $bank_branch_code . "' and assign_bank_nature='" . $assign_bank_nature . "' and currency_code='" . $currency_code . "' and bank_with_branch_code='" . $bank_with_branch_code . "' and bank_id='" . $bank_id . "' and bank_iban_no='" . $bank_iban_no . "' and bank_account_no='" . $bank_account_no . "' and account_open_date='" . $account_open_date . "' and assign_country='" . $assign_country . "' and assign_state='" . $assign_state . "' and assign_city='" . $assign_city . "' and assign_bank_branch='" . $assign_bank_branch . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'nature_title' => $nature_title,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getcitytitlebyid_forbankaccounts(Request $request)
    {
        $input = $request->all();

        $bank_id = strtoupper($input['bank_id']);
        $bank_title = strtoupper($input['bank_title']);
        $assign_bank_status = strtoupper($input['assign_bank_status']);
        $company_code = strtoupper($input['assign_company']);
        $assign_bank_branch = strtoupper($input['assign_bank_branch']);
        $assign_country = strtoupper($input['assign_country']);
        $assign_state = strtoupper($input['assign_state']);
        $assign_city = strtoupper($input['assign_city']);
        $account_open_date = strtoupper($input['account_open_date']);
        $bank_iban_no = strtoupper($input['bank_iban_no']);
        $bank_branch_code = strtoupper($input['bank_branch_code']);
        $bank_account_no = strtoupper($input['bank_account_no']);
        $bank_with_branch_code = strtoupper($input['bank_with_branch_code']);
        $currency_code = strtoupper($input['currency_code']);
        $assign_bank_nature = strtoupper($input['assign_bank_nature']);
        $assign_sub_gl = strtoupper($input['assign_sub_gl']);
        $account_open_letter = strtoupper($input['account_open_letter']);

        $get_city_title = DB::select("select * from acc_cities where city_code='" . $assign_city . "'");

        if ($get_city_title) {

            $city_title = $get_city_title[0]->city_name;
        } else {

            $city_title = "";
        }


        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_accounts where assign_company='" . $company_code . "' and assign_bank_status='" . $assign_bank_status . "' and bank_title='" . $bank_title . "' and account_open_letter='" . $account_open_letter . "' and assign_sub_gl='" . $assign_sub_gl . "' and bank_branch_code='" . $bank_branch_code . "' and assign_bank_nature='" . $assign_bank_nature . "' and currency_code='" . $currency_code . "' and bank_with_branch_code='" . $bank_with_branch_code . "' and bank_id='" . $bank_id . "' and bank_iban_no='" . $bank_iban_no . "' and bank_account_no='" . $bank_account_no . "' and account_open_date='" . $account_open_date . "' and assign_country='" . $assign_country . "' and assign_state='" . $assign_state . "' and assign_city='" . $assign_city . "' and assign_bank_branch='" . $assign_bank_branch . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'city_title'     => $city_title,
                'duplicate_error'     => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function checkduplicatedata_forbankaccounts(Request $request)
    {
        $input = $request->all();

        $bank_id = strtoupper($input['bank_id']);
        $bank_title = strtoupper($input['bank_title']);
        $assign_bank_status = strtoupper($input['assign_bank_status']);
        $company_code = strtoupper($input['assign_company']);
        $assign_bank_branch = strtoupper($input['assign_bank_branch']);
        $assign_country = strtoupper($input['assign_country']);
        $assign_state = strtoupper($input['assign_state']);
        $assign_city = strtoupper($input['assign_city']);
        $account_open_date = strtoupper($input['account_open_date']);
        $bank_iban_no = strtoupper($input['bank_iban_no']);
        $bank_branch_code = strtoupper($input['bank_branch_code']);
        $bank_account_no = strtoupper($input['bank_account_no']);
        $bank_with_branch_code = strtoupper($input['bank_with_branch_code']);
        $currency_code = strtoupper($input['currency_code']);
        $assign_bank_nature = strtoupper($input['assign_bank_nature']);
        $assign_sub_gl = strtoupper($input['assign_sub_gl']);
        $account_open_letter = strtoupper($input['account_open_letter']);

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_accounts where assign_company='" . $company_code . "' and assign_bank_status='" . $assign_bank_status . "' and bank_title='" . $bank_title . "' and account_open_letter='" . $account_open_letter . "' and assign_sub_gl='" . $assign_sub_gl . "' and bank_branch_code='" . $bank_branch_code . "' and assign_bank_nature='" . $assign_bank_nature . "' and currency_code='" . $currency_code . "' and bank_with_branch_code='" . $bank_with_branch_code . "' and bank_id='" . $bank_id . "' and bank_iban_no='" . $bank_iban_no . "' and bank_account_no='" . $bank_account_no . "' and account_open_date='" . $account_open_date . "' and assign_country='" . $assign_country . "' and assign_state='" . $assign_state . "' and assign_city='" . $assign_city . "' and assign_bank_branch='" . $assign_bank_branch . "'");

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

    public function bankAccountsSubmit(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'bank_id' => 'required',
                'bank_title' => 'required',
                'assign_bank_status' => 'required',
                'assign_company' => 'required',
                'assign_bank_branch' => 'required',
                'assign_country' => 'required',
                'assign_state' => 'required',
                'assign_city' => 'required',
                'account_open_date' => 'required',
                'bank_iban_no' => 'required',
                'bank_branch_code' => 'required',
                'bank_account_no' => 'required',
                'bank_with_branch_code' => 'required',
                'currency_code' => 'required',
                'assign_bank_nature' => 'required',
                'assign_sub_gl' => 'required',
                'account_open_letter' => 'required',
            ],
            [
                'bank_id.required' => 'This Field is Required',
                'bank_title.required' => 'This Field is Required',
                'assign_bank_status.required' => 'This Field is Required',
                'assign_company.required' => 'This Field is Required',
                'assign_bank_branch.required' => 'This Field is Required',
                'assign_country.required' => 'This Field is Required',
                'assign_state.required' => 'This Field is Required',
                'assign_city.required' => 'This Field is Required',
                'account_open_date.required' => 'This Field is Required',
                'bank_iban_no.required' => 'This Field is Required',
                'bank_branch_code.required' => 'This Field is Required',
                'bank_account_no.required' => 'This Field is Required',
                'bank_with_branch_code.required' => 'This Field is Required',
                'currency_code.required' => 'This Field is Required',
                'assign_bank_nature.required' => 'This Field is Required',
                'assign_sub_gl.required' => 'This Field is Required',
                'account_open_letter.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        if ($request->hasfile('account_open_letter')) {
            foreach ($request->file('account_open_letter') as $image) {
                // $ext=$image->getClientOriginalExtension();
                $file_extension = $image->extension();
                $filename = str_replace(' ', '_', date('Y-m-d') . rand(1, 999) . '-' . $file_extension);
                $image->move(public_path() . '/finance/bank_reconciliation/' . '/', $filename);
                $finance_attachment[] = $filename;
            }
        }

        if (isset($finance_attachment)) {
            $input_finance_attachment = json_encode($finance_attachment);
        } else {
            $input_finance_attachment = null;
        }

        // dd($input_finance_attachment);

        $save_data = AccountBanksAccounts::create(
            [
                'bank_id' => strtoupper($data['bank_id']),
                'bank_title' => strtoupper($data['bank_title']),
                'assign_bank_status' => strtoupper($data['assign_bank_status']),
                'assign_company' => strtoupper($data['assign_company']),
                'assign_bank_branch' => strtoupper($data['assign_bank_branch']),
                'assign_country' => strtoupper($data['assign_country']),
                'assign_state' => strtoupper($data['assign_state']),
                'assign_city' => strtoupper($data['assign_city']),
                'account_open_date' => strtoupper($data['account_open_date']),
                'bank_iban_no' => strtoupper($data['bank_iban_no']),
                'bank_branch_code' => strtoupper($data['bank_branch_code']),
                'bank_account_no' => strtoupper($data['bank_account_no']),
                'bank_with_branch_code' => strtoupper($data['bank_with_branch_code']),
                'currency_code' => strtoupper($data['currency_code']),
                'assign_bank_nature' => strtoupper($data['assign_bank_nature']),
                'assign_sub_gl' => strtoupper($data['assign_sub_gl']),
                'account_open_letter' => $input_finance_attachment,
                'created_by' => $userprofile->emp_id,
            ]
        );

        // dd($save_data);

        return redirect('/form/bank-accounts')->with('success', 'Record Added Successfully');
    }

    public function bankAccountsEdit()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        return view('accounts.finance.banking_management.maintain_bank_accounts.bankAccountsEdit')->with(['companies' => $companies]);
    }

    //*************************************** Create Bank Instrument Types ***************************************//


    public function bankInstrumentTypeList()
    {
        $data_list = DB::table('acc_banks_instrument_types')

            ->join('acc_banks', 'acc_banks_instrument_types.assign_bank', '=', 'acc_banks.bank_code')

            ->where('acc_banks_instrument_types.status', 'Active')

            ->orderBy('acc_banks_instrument_types.id', 'DESC')

            ->select('acc_banks_instrument_types.*', 'acc_banks.bank_title')->get();

        return view('accounts.finance.banking_management.bank_instrument_type.bankInstrumentTypeList')->with(['data_list' => $data_list]);
    }

    public function bankInstrumentTypeForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        $banks = DB::table('acc_banks')->select('*')->get();

        $data_list = DB::table('acc_banks_instrument_types')

            ->join('acc_banks', 'acc_banks_instrument_types.assign_bank', '=', 'acc_banks.bank_code')

            ->where('acc_banks_instrument_types.status', 'Active')

            ->orderBy('acc_banks_instrument_types.id', 'DESC')

            ->select('acc_banks_instrument_types.*', 'acc_banks.bank_title')->get();

        return view('accounts.finance.banking_management.bank_instrument_type.bankInstrumentTypeForm')->with(['companies' => $companies, 'banks' => $banks, 'data_list' => $data_list]);
    }

    public function bankInstrumentTypeEdit()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        return view('accounts.finance.banking_management.bank_instrument_type.bankInstrumentTypeEdit')->with(['companies' => $companies]);
    }

    public function getcompanytitlebyid_forbankinstrumentypes(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_bank = strtoupper($input['assign_bank']);
        $bank_instrument_code = strtoupper($input['bank_instrument_code']);
        $bank_instrument_title = strtoupper($input['bank_instrument_title']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        //GET Bank By Company

        $banks_dropdown_data = DB::table('acc_banks')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $banks_dropdown = '';
        $banks_dropdown .= '<option value="">Select</option>';
        foreach ($banks_dropdown_data as $row) {
            $banks_dropdown .= '<option value="' . $row->bank_code . '">' . $row->bank_title . ' - (' . $row->bank_code . ')</option>';
        }

        //GET Bank By Company

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_instrument_types where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and bank_instrument_title='" . $bank_instrument_title . "' or bank_instrument_code='" . $bank_instrument_code . "'");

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
                'banks_dropdown'     => $banks_dropdown,
                'duplicate_error'     => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getbanktitlebyid_forbankinstrumenttypes(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_bank = strtoupper($input['assign_bank']);
        $bank_instrument_code = strtoupper($input['bank_instrument_code']);
        $bank_instrument_title = strtoupper($input['bank_instrument_title']);

        $get_bank_title = DB::select("select * from acc_banks where bank_code='" . $assign_bank . "'");

        if ($get_bank_title) {

            $bank_title = $get_bank_title[0]->bank_title;
        } else {

            $bank_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_instrument_types where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and bank_instrument_title='" . $bank_instrument_title . "' or bank_instrument_code='" . $bank_instrument_code . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'bank_title'     => $bank_title,
                'duplicate_error'     => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function checkduplicatedata_forbankinstrumenttypes(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_bank = strtoupper($input['assign_bank']);
        $bank_instrument_code = strtoupper($input['bank_instrument_code']);
        $bank_instrument_title = strtoupper($input['bank_instrument_title']);

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_instrument_types where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and bank_instrument_title='" . $bank_instrument_title . "' or bank_instrument_code='" . $bank_instrument_code . "'");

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

    public function bankInstrumentTypeSubmit(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'assign_bank' => 'required',
                'bank_instrument_code' => 'required',
                'bank_instrument_title' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'assign_bank.required' => 'This Field is Required',
                'bank_instrument_code.required' => 'This Field is Required',
                'bank_instrument_title.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = AccountBanksInstrumentTypes::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'assign_bank' => strtoupper($data['assign_bank']),
                'bank_instrument_code' => strtoupper($data['bank_instrument_code']),
                'bank_instrument_title' => strtoupper($data['bank_instrument_title']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        // dd($save_data);

        return redirect('/form/bank-instrument/types')->with('success', 'Record Added Successfully');
    }

    //*************************************** Create Bank Instrument Lots ***************************************//

    public function bankInstrumentLotList()
    {
        $data_list = DB::table('acc_banks_instrument_lots')

            ->join('acc_banks_branches', 'acc_banks_instrument_lots.assign_bank_branch', '=', 'acc_banks_branches.bank_branch_code')
            ->join('acc_banks', 'acc_banks_instrument_lots.assign_bank', '=', 'acc_banks.bank_code')
            ->join('acc_banks_instrument_types', 'acc_banks_instrument_lots.assign_instrument_type', '=', 'acc_banks_instrument_types.bank_instrument_code')
            ->join('acc_sub_gl_accounts', 'acc_banks_instrument_lots.assign_gl', '=', 'acc_sub_gl_accounts.sub_gl_acc_code')

            ->where('acc_banks_instrument_lots.status', 'Active')

            ->orderBy('acc_banks_instrument_lots.id', 'DESC')

            ->select('acc_banks_instrument_lots.*', 'acc_banks_branches.bank_branch_title', 'acc_banks.bank_title', 'acc_banks_instrument_types.bank_instrument_title', 'acc_sub_gl_accounts.sub_gl_acc')->get();

        return view('accounts.finance.banking_management.bank_instrument_lot.bankInstrumentLotList')->with(['data_list' => $data_list]);
    }

    public function bankInstrumentLotForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        $banks = DB::table('acc_banks')->select('*')->get();
        $bankbranches = DB::table('acc_banks_branch')->select('*')->get();
        $bankinstrumenttypes = DB::table('acc_banks_instrument_types')->select('*')->get();
        $bankaccounts = DB::table('acc_banks_accounts')->select('*')->get();

        // $data_list = DB::table('acc_banks_instrument_lots')->get();
        $data_list = DB::table('acc_banks_instrument_lots')

            ->join('acc_banks_branches', 'acc_banks_instrument_lots.assign_bank_branch', '=', 'acc_banks_branches.bank_branch_code')
            ->join('acc_banks', 'acc_banks_instrument_lots.assign_bank', '=', 'acc_banks.bank_code')
            ->join('acc_banks_instrument_types', 'acc_banks_instrument_lots.assign_instrument_type', '=', 'acc_banks_instrument_types.bank_instrument_code')
            // ->join('acc_sub_gl_accounts', 'acc_banks_instrument_lots.assign_gl', '=', 'acc_sub_gl_accounts.sub_gl_acc_code')

            ->where('acc_banks_instrument_lots.status', 'Active')

            ->orderBy('acc_banks_instrument_lots.id', 'DESC')

            ->select('acc_banks_instrument_lots.*', 'acc_banks_branches.bank_branch_title', 'acc_banks.bank_title', 'acc_banks_instrument_types.bank_instrument_title')->get();
        // dd($data_list);
        return view('accounts.finance.banking_management.bank_instrument_lot.bankInstrumentLotForm')->with(['companies' => $companies, 'banks' => $banks, 'bankbranches' => $bankbranches, 'bankinstrumenttypes' => $bankinstrumenttypes, 'bankaccounts' => $bankaccounts, 'data_list' => $data_list]);
    }

    public function getcompanytitlebyid_forbankinstrumentlot(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_instrument_lots_id = strtoupper($input['assign_instrument_lots_id']);
        $assign_bank_branch = strtoupper($input['assign_bank_branch']);
        $assign_bank = strtoupper($input['assign_bank']);
        $assign_gl = strtoupper($input['assign_gl']);
        $assign_bank_iban_no = strtoupper($input['assign_bank_iban_no']);
        $assign_bank_account = strtoupper($input['assign_bank_account']);
        $assign_instrument_type = strtoupper($input['assign_instrument_type']);
        $assign_bank_range_from = strtoupper($input['assign_bank_range_from']);
        $assign_bank_range_to = strtoupper($input['assign_bank_range_to']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        //GET Bank By Company

        $banks_dropdown_data = DB::table('acc_banks')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $banks_dropdown = '';
        $banks_dropdown .= '<option value="">Select</option>';
        foreach ($banks_dropdown_data as $row) {
            $banks_dropdown .= '<option value="' . $row->bank_code . '">' . $row->bank_title . ' - (' . $row->bank_code . ')</option>';
        }

        //GET Bank By Company

        //GET Bank Branch By Company

        $bankbranches_dropdown_data = DB::table('acc_banks_branches')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $bankbranches_dropdown = '';
        $bankbranches_dropdown .= '<option value="">Select</option>';
        foreach ($bankbranches_dropdown_data as $row) {
            $bankbranches_dropdown .= '<option value="' . $row->bank_branch_code . '">' . $row->bank_branch_title . ' - (' . $row->bank_branch_code . ')</option>';
        }

        //GET Bank Branch By Company

        //GET Bank Instrument Type By Company

        $intrumenttypes_dropdown_data = DB::table('acc_banks_instrument_types')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $intrumenttypes_dropdown = '';
        $intrumenttypes_dropdown .= '<option value="">Select</option>';
        foreach ($intrumenttypes_dropdown_data as $row) {
            $intrumenttypes_dropdown .= '<option value="' . $row->bank_instrument_code . '">' . $row->bank_instrument_title . ' - (' . $row->bank_instrument_code . ')</option>';
        }

        //GET Bank Instrument Type By Company

        //GET Bank Sub GL By Company

        $investments_gl_dropdown_data = DB::table('acc_sub_gl_accounts')->select('*')->where('company', $company_code)->where('status', 'Active')->get();

        $investments_gl_dropdown = '';
        $investments_gl_dropdown .= '<option value="">Select</option>';
        foreach ($investments_gl_dropdown_data as $row) {
            $investments_gl_dropdown .= '<option value="' . $row->sub_gl_acc_code . '">' . $row->sub_gl_acc . ' - (' . $row->sub_gl_acc_code . ')</option>';
        }

        //GET Bank Sub GL By Company

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_instrument_lots where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and assign_instrument_lots_id='" . $assign_instrument_lots_id . "' and assign_bank_branch='" . $assign_bank_branch . "' and assign_gl='" . $assign_gl . "' and assign_bank_iban_no='" . $assign_bank_iban_no . "' and assign_bank_account='" . $assign_bank_account . "' and assign_instrument_type='" . $assign_instrument_type . "' and assign_bank_range_from='" . $assign_bank_range_from . "' and assign_bank_range_to='" . $assign_bank_range_to . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'bankbranches_dropdown' => $bankbranches_dropdown,
                'banks_dropdown' => $banks_dropdown,
                'intrumenttypes_dropdown' => $intrumenttypes_dropdown,
                'investments_gl_dropdown' => $investments_gl_dropdown,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getbankbranchtitlebyid_forbankinstrumentlot(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_instrument_lots_id = strtoupper($input['assign_instrument_lots_id']);
        $assign_bank_branch = strtoupper($input['assign_bank_branch']);
        $assign_bank = strtoupper($input['assign_bank']);
        $assign_gl = strtoupper($input['assign_gl']);
        $assign_bank_iban_no = strtoupper($input['assign_bank_iban_no']);
        $assign_bank_account = strtoupper($input['assign_bank_account']);
        $assign_instrument_type = strtoupper($input['assign_instrument_type']);
        $assign_bank_range_from = strtoupper($input['assign_bank_range_from']);
        $assign_bank_range_to = strtoupper($input['assign_bank_range_to']);

        $get_bankbranch_title = DB::select("select * from acc_banks_branches where assign_company='" . $company_code . "'");

        if ($get_bankbranch_title) {

            $bank_branch_title = $get_bankbranch_title[0]->bank_branch_title;
        } else {

            $bank_branch_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_instrument_lots where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and assign_instrument_lots_id='" . $assign_instrument_lots_id . "' and assign_bank_branch='" . $assign_bank_branch . "' and assign_gl='" . $assign_gl . "' and assign_bank_iban_no='" . $assign_bank_iban_no . "' and assign_bank_account='" . $assign_bank_account . "' and assign_instrument_type='" . $assign_instrument_type . "' and assign_bank_range_from='" . $assign_bank_range_from . "' and assign_bank_range_to='" . $assign_bank_range_to . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'bank_branch_title'     => $bank_branch_title,
                'duplicate_error'     => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getbanktitlebyid_forbankinstrumentlot(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_instrument_lots_id = strtoupper($input['assign_instrument_lots_id']);
        $assign_bank_branch = strtoupper($input['assign_bank_branch']);
        $assign_bank = strtoupper($input['assign_bank']);
        $assign_gl = strtoupper($input['assign_gl']);
        $assign_bank_iban_no = strtoupper($input['assign_bank_iban_no']);
        $assign_bank_account = strtoupper($input['assign_bank_account']);
        $assign_instrument_type = strtoupper($input['assign_instrument_type']);
        $assign_bank_range_from = strtoupper($input['assign_bank_range_from']);
        $assign_bank_range_to = strtoupper($input['assign_bank_range_to']);

        $get_bank_title = DB::select("select * from acc_banks where bank_code='" . $assign_bank . "'");

        if ($get_bank_title) {

            $bank_title = $get_bank_title[0]->bank_title;
        } else {

            $bank_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_instrument_lots where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and assign_instrument_lots_id='" . $assign_instrument_lots_id . "' and assign_bank_branch='" . $assign_bank_branch . "' and assign_gl='" . $assign_gl . "' and assign_bank_iban_no='" . $assign_bank_iban_no . "' and assign_bank_account='" . $assign_bank_account . "' and assign_instrument_type='" . $assign_instrument_type . "' and assign_bank_range_from='" . $assign_bank_range_from . "' and assign_bank_range_to='" . $assign_bank_range_to . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'bank_title'     => $bank_title,
                'duplicate_error'     => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getinstrumenttypetitlebyid_forbankinstrumenttype(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_instrument_lots_id = strtoupper($input['assign_instrument_lots_id']);
        $assign_bank_branch = strtoupper($input['assign_bank_branch']);
        $assign_bank = strtoupper($input['assign_bank']);
        $assign_gl = strtoupper($input['assign_gl']);
        $assign_bank_iban_no = strtoupper($input['assign_bank_iban_no']);
        $assign_bank_account = strtoupper($input['assign_bank_account']);
        $assign_instrument_type = strtoupper($input['assign_instrument_type']);
        $assign_bank_range_from = strtoupper($input['assign_bank_range_from']);
        $assign_bank_range_to = strtoupper($input['assign_bank_range_to']);

        $get_getinstrumenttype_title = DB::select("select * from acc_banks_instrument_types where assign_company='" . $company_code . "'");

        if ($get_getinstrumenttype_title) {

            $getinstrumenttype_title = $get_getinstrumenttype_title[0]->bank_instrument_title;
        } else {

            $getinstrumenttype_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_instrument_lots where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and assign_instrument_lots_id='" . $assign_instrument_lots_id . "' and assign_bank_branch='" . $assign_bank_branch . "' and assign_gl='" . $assign_gl . "' and assign_bank_iban_no='" . $assign_bank_iban_no . "' and assign_bank_account='" . $assign_bank_account . "' and assign_instrument_type='" . $assign_instrument_type . "' and assign_bank_range_from='" . $assign_bank_range_from . "' and assign_bank_range_to='" . $assign_bank_range_to . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'bank_instrumenttype_title'     => $getinstrumenttype_title,
                'duplicate_error'     => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getgltitlebyid_forbankinstrumenttype(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_instrument_lots_id = strtoupper($input['assign_instrument_lots_id']);
        $assign_bank_branch = strtoupper($input['assign_bank_branch']);
        $assign_bank = strtoupper($input['assign_bank']);
        $assign_gl = strtoupper($input['assign_gl']);
        $assign_bank_iban_no = strtoupper($input['assign_bank_iban_no']);
        $assign_bank_account = strtoupper($input['assign_bank_account']);
        $assign_instrument_type = strtoupper($input['assign_instrument_type']);
        $assign_bank_range_from = strtoupper($input['assign_bank_range_from']);
        $assign_bank_range_to = strtoupper($input['assign_bank_range_to']);

        $get_investment_gl_title = DB::select("select * from acc_sub_gl_accounts where company='" . $company_code . "'");

        if ($get_investment_gl_title) {

            $investment_gl_title = $get_investment_gl_title[0]->sub_gl_acc;
        } else {

            $investment_gl_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_instrument_lots where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and assign_instrument_lots_id='" . $assign_instrument_lots_id . "' and assign_bank_branch='" . $assign_bank_branch . "' and assign_gl='" . $assign_gl . "' and assign_bank_iban_no='" . $assign_bank_iban_no . "' and assign_bank_account='" . $assign_bank_account . "' and assign_instrument_type='" . $assign_instrument_type . "' and assign_bank_range_from='" . $assign_bank_range_from . "' and assign_bank_range_to='" . $assign_bank_range_to . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'assign_gl' => $investment_gl_title,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function checkduplicatedata_forbankinstrumentlot(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_instrument_lots_id = strtoupper($input['assign_instrument_lots_id']);
        $assign_bank_branch = strtoupper($input['assign_bank_branch']);
        $assign_bank = strtoupper($input['assign_bank']);
        $assign_gl = strtoupper($input['assign_gl']);
        $assign_bank_iban_no = strtoupper($input['assign_bank_iban_no']);
        $assign_bank_account = strtoupper($input['assign_bank_account']);
        $assign_instrument_type = strtoupper($input['assign_instrument_type']);
        $assign_bank_range_from = strtoupper($input['assign_bank_range_from']);
        $assign_bank_range_to = strtoupper($input['assign_bank_range_to']);

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_instrument_lots where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and assign_instrument_lots_id='" . $assign_instrument_lots_id . "' and assign_bank_branch='" . $assign_bank_branch . "' and assign_gl='" . $assign_gl . "' and assign_bank_iban_no='" . $assign_bank_iban_no . "' and assign_bank_account='" . $assign_bank_account . "' and assign_instrument_type='" . $assign_instrument_type . "' and assign_bank_range_from='" . $assign_bank_range_from . "' and assign_bank_range_to='" . $assign_bank_range_to . "'");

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

    public function bankInstrumentLotSubmit(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_instrument_lots_id' => 'required',
                'assign_company' => 'required',
                'assign_bank_branch' => 'required',
                'assign_bank' => 'required',
                'assign_gl' => 'required',
                'assign_bank_iban_no' => 'required',
                'assign_bank_account' => 'required',
                'assign_instrument_type' => 'required',
                'assign_bank_range_from' => 'required',
                'assign_bank_range_to' => 'required',
            ],
            [
                'assign_instrument_lots_id.required' => 'This Field is Required',
                'assign_company.required' => 'This Field is Required',
                'assign_bank_branch.required' => 'This Field is Required',
                'assign_bank.required' => 'This Field is Required',
                'assign_gl.required' => 'This Field is Required',
                'assign_bank_iban_no.required' => 'This Field is Required',
                'assign_bank_account.required' => 'This Field is Required',
                'assign_instrument_type.required' => 'This Field is Required',
                'assign_bank_range_from.required' => 'This Field is Required',
                'assign_bank_range_to.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = AccountBanksInstrumentLots::create(
            [
                'assign_instrument_lots_id' => strtoupper($data['assign_instrument_lots_id']),
                'assign_company' => strtoupper($data['assign_company']),
                'assign_bank_branch' => strtoupper($data['assign_bank_branch']),
                'assign_bank' => strtoupper($data['assign_bank']),
                'assign_gl' => strtoupper($data['assign_gl']),
                'assign_bank_iban_no' => strtoupper($data['assign_bank_iban_no']),
                'assign_bank_account' => strtoupper($data['assign_bank_account']),
                'assign_instrument_type' => strtoupper($data['assign_instrument_type']),
                'assign_bank_range_from' => strtoupper($data['assign_bank_range_from']),
                'assign_bank_range_to' => strtoupper($data['assign_bank_range_to']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        // dd($save_data);

        return redirect('/form/bank-instrument/lot')->with('success', 'Record Added Successfully');
    }

    public function bankInstrumentLotEdit()
    {
        return view('accounts.finance.banking_management.bank_instrument_lot.bankInstrumentLotEdit');
    }


    //*************************************** Create Bank Cancellation ***************************************//



    public function bankInstrumentCancelList()
    {
        $data_list = DB::table('acc_banks_inst_cancel_types')

            ->join('acc_banks', 'acc_banks_inst_cancel_types.assign_bank', '=', 'acc_banks.bank_code')

            ->where('acc_banks_inst_cancel_types.status', 'Active')

            ->orderBy('acc_banks_inst_cancel_types.id', 'DESC')

            ->select('acc_banks_inst_cancel_types.*', 'acc_banks.bank_title')->get();

        return view('accounts.finance.banking_management.bank_instrument_cancellation.bankInstrumentCancelList')->with(['data_list' => $data_list]);
    }

    public function bankInstrumentCancelForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        $banks = DB::table('acc_banks')->select('*')->get();

        $data_list = DB::table('acc_banks_inst_cancel_types')

            ->join('acc_banks', 'acc_banks_inst_cancel_types.assign_bank', '=', 'acc_banks.bank_code')

            ->where('acc_banks_inst_cancel_types.status', 'Active')

            ->orderBy('acc_banks_inst_cancel_types.id', 'DESC')

            ->select('acc_banks_inst_cancel_types.*', 'acc_banks.bank_title')->get();

        return view('accounts.finance.banking_management.bank_instrument_cancellation.bankInstrumentCancelForm')->with(['companies' => $companies, 'banks' => $banks, 'data_list' => $data_list]);
    }

    public function getcompanytitlebyid_forbankinstrumentcancel(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_bank = strtoupper($input['assign_bank']);
        $bank_instrument_cancel_code = strtoupper($input['bank_instrument_cancel_code']);
        $bank_instrument_cancel_title = strtoupper($input['bank_instrument_cancel_title']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        //GET Bank By Company

        $banks_dropdown_data = DB::table('acc_banks')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $banks_dropdown = '';
        $banks_dropdown .= '<option value="">Select</option>';
        foreach ($banks_dropdown_data as $row) {
            $banks_dropdown .= '<option value="' . $row->bank_code . '">' . $row->bank_title . ' - (' . $row->bank_code . ')</option>';
        }

        //GET Bank By Company

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_inst_cancel_types where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and bank_instrument_cancel_title='" . $bank_instrument_cancel_title . "' or bank_instrument_cancel_code='" . $bank_instrument_cancel_code . "'");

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
                'banks_dropdown'     => $banks_dropdown,
                'duplicate_error'     => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getbanktitlebyid_forbankinstrumentcancel(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_bank = strtoupper($input['assign_bank']);
        $bank_instrument_cancel_code = strtoupper($input['bank_instrument_cancel_code']);
        $bank_instrument_cancel_title = strtoupper($input['bank_instrument_cancel_title']);

        $get_bank_title = DB::select("select * from acc_banks where bank_code='" . $assign_bank . "'");

        if ($get_bank_title) {

            $bank_title = $get_bank_title[0]->bank_title;
        } else {

            $bank_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_inst_cancel_types where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and bank_instrument_cancel_title='" . $bank_instrument_cancel_title . "' or bank_instrument_cancel_code='" . $bank_instrument_cancel_code . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'bank_title' => $bank_title,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function checkduplicatedata_forbankinstrumentcancel(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_bank = strtoupper($input['assign_bank']);
        $bank_instrument_cancel_code = strtoupper($input['bank_instrument_cancel_code']);
        $bank_instrument_cancel_title = strtoupper($input['bank_instrument_cancel_title']);

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_inst_cancel_types where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and bank_instrument_cancel_title='" . $bank_instrument_cancel_title . "' or bank_instrument_cancel_code='" . $bank_instrument_cancel_code . "'");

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


    public function bankInstrumentCancelSubmit(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'assign_bank' => 'required',
                'bank_instrument_cancel_code' => 'required',
                'bank_instrument_cancel_title' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'assign_bank.required' => 'This Field is Required',
                'bank_instrument_cancel_code.required' => 'This Field is Required',
                'bank_instrument_cancel_title.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = AccountBanksInstrumentCancelTypes::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'assign_bank' => strtoupper($data['assign_bank']),
                'bank_instrument_cancel_code' => strtoupper($data['bank_instrument_cancel_code']),
                'bank_instrument_cancel_title' => strtoupper($data['bank_instrument_cancel_title']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        // dd($save_data);

        return redirect('/form/bank-instrument/cancellation')->with('success', 'Record Added Successfully');
    }

    public function bankInstrumentCancelEdit()
    {
        return view('accounts.finance.banking_management.bank_instrument_cancellation.bankInstrumentCancelEdit');
    }


    //*************************************** Create Bank Instrument ***************************************//


    public function bankInstrumentList()
    {
        $data_list = DB::table('acc_banks_instrument')

            ->join('acc_banks', 'acc_banks_instrument.assign_bank', '=', 'acc_banks.bank_code')
            ->join('acc_banks_branches', 'acc_banks_instrument.assign_bank_branch', '=', 'acc_banks_branches.bank_branch_code')
            ->join('acc_banks_instrument_types', 'acc_banks_instrument.assign_instrument_type', '=', 'acc_banks_instrument_types.bank_instrument_code')
            ->join('acc_banks_inst_cancel_types', 'acc_banks_instrument.assign_instrument_cancel_type', '=', 'acc_banks_inst_cancel_types.bank_instrument_cancel_code')

            ->where('acc_banks_instrument.status', 'Active')

            ->orderBy('acc_banks_instrument.id', 'DESC')

            ->select('acc_banks_instrument.*', 'acc_banks.bank_title', 'acc_banks_branches.bank_branch_title', 'acc_banks_instrument_types.bank_instrument_title', 'acc_banks_inst_cancel_types.bank_instrument_cancel_title')->get();

        return view('accounts.finance.banking_management.bank_instrument.bankInstrumentList')->with(['data_list' => $data_list]);
    }

    public function bankInstrumentForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        $bankbranches = DB::table('acc_banks_branch')->select('*')->get();
        $bankinstrumentcancels = DB::table('acc_banks_inst_cancel_types')->select('*')->get();
        // $bankinstrumentlots = DB::table('acc_banks_instrument_lots')->select('*')->get();
        $banks = DB::table('acc_banks')->select('*')->get();
        $countrys = DB::table('acc_company_countries')->select('*')->get();
        $states = DB::table('acc_provinces')->select('*')->get();
        $cities = DB::table('acc_cities')->select('*')->get();

        $data_list = DB::table('acc_banks_instrument')

            ->join('acc_banks', 'acc_banks_instrument.assign_bank', '=', 'acc_banks.bank_code')
            ->join('acc_banks_branches', 'acc_banks_instrument.assign_bank_branch', '=', 'acc_banks_branches.bank_branch_code')
            ->join('acc_banks_instrument_types', 'acc_banks_instrument.assign_instrument_type', '=', 'acc_banks_instrument_types.bank_instrument_code')
            ->join('acc_banks_inst_cancel_types', 'acc_banks_instrument.assign_instrument_cancel_type', '=', 'acc_banks_inst_cancel_types.bank_instrument_cancel_code')

            ->where('acc_banks_instrument.status', 'Active')

            ->orderBy('acc_banks_instrument.id', 'DESC')

            ->select('acc_banks_instrument.*', 'acc_banks.bank_title', 'acc_banks_branches.bank_branch_title', 'acc_banks_instrument_types.bank_instrument_title', 'acc_banks_inst_cancel_types.bank_instrument_cancel_title')->get();

        return view('accounts.finance.banking_management.bank_instrument.bankInstrumentForm')->with(['companies' => $companies, 'banks' => $banks, 'bankbranches' => $bankbranches, 'bankinstrumentcancels' => $bankinstrumentcancels, 'countrys' => $countrys, 'states' => $states, 'cities' => $cities, 'data_list' => $data_list]);
    }

    public function getcompanytitlebyid_forbankinstrument(Request $request)
    {
        $input = $request->all();

        $bank_instrument_id = strtoupper($input['bank_instrument_id']);
        $company_code = strtoupper($input['assign_company']);
        $assign_bank_branch = strtoupper($input['assign_bank_branch']);
        $assign_bank = strtoupper($input['assign_bank']);
        $assign_instrument_type = strtoupper($input['assign_instrument_type']);
        $assign_instrument_cancel_type = strtoupper($input['assign_instrument_cancel_type']);
        $assign_instrument_lots = strtoupper($input['assign_instrument_lots']);
        $bank_instrument_no = strtoupper($input['bank_instrument_no']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        //GET Bank By Company

        $banks_dropdown_data = DB::table('acc_banks')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $banks_dropdown = '';
        $banks_dropdown .= '<option value="">Select</option>';
        foreach ($banks_dropdown_data as $row) {
            $banks_dropdown .= '<option value="' . $row->bank_code . '">' . $row->bank_title . ' - (' . $row->bank_code . ')</option>';
        }

        //GET Bank By Company

        //GET Bank Branch By Company

        $bankbranches_dropdown_data = DB::table('acc_banks_branches')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $bankbranches_dropdown = '';
        $bankbranches_dropdown .= '<option value="">Select</option>';
        foreach ($bankbranches_dropdown_data as $row) {
            $bankbranches_dropdown .= '<option value="' . $row->bank_branch_code . '">' . $row->bank_branch_title . ' - (' . $row->bank_branch_code . ')</option>';
        }

        //GET Bank Branch By Company

        //GET Bank Instrument Type Code By Company

        // $bankinstruments_dropdown_data = DB::table('acc_banks_instrument_types')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        // $bankinstruments_dropdown = '';
        // $bankinstruments_dropdown .= '<option value="">Select</option>';
        // foreach ($bankinstruments_dropdown_data as $row) {
        //     $bankinstruments_dropdown .= '<option value="' . $row->bank_instrument_code . '">' . $row->bank_instrument_title . ' - (' . $row->bank_instrument_code . ')</option>';
        // }

        //GET Bank Instrument Type Code  By Company

        //GET Bank Instrument Lot By Company

        // $bankinstrumentlots_dropdown_data = DB::table('acc_banks_instrument_lots')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        // $bankinstrumentlots_dropdown = '';
        // $bankinstrumentlots_dropdown .= '<option value="">Select</option>';
        // foreach ($bankinstrumentlots_dropdown_data as $row) {
        //     $bankinstrumentlots_dropdown .= '<option value="' . $row->bank_instrument_code . '">' . $row->bank_instrument_title . ' - (' . $row->bank_instrument_code . ')</option>';
        // }

        //GET Bank Instrument Lots  By Company

        // //GET Bank Instrument Types By Company

        $bankinstruments_dropdown_data = DB::table('acc_banks_instrument_types')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $bankinstruments_dropdown = '';
        $bankinstruments_dropdown .= '<option value="">Select</option>';
        foreach ($bankinstruments_dropdown_data as $row) {
            $bankinstruments_dropdown .= '<option value="' . $row->bank_instrument_code . '">' . $row->bank_instrument_title . ' - (' . $row->bank_instrument_code . ')</option>';
        }

        // //GET Bank Instrument Types By Company

        //GET Bank Instrument Cancel Type By Company

        $bankinstrument_cancel_type_dropdown_data = DB::table('acc_banks_inst_cancel_types')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $bankinstrument_cancel_type_dropdown = '';
        $bankinstrument_cancel_type_dropdown .= '<option value="">Select</option>';
        foreach ($bankinstrument_cancel_type_dropdown_data as $row) {
            $bankinstrument_cancel_type_dropdown .= '<option value="' . $row->bank_instrument_cancel_code . '">' . $row->bank_instrument_cancel_title . ' - (' . $row->bank_instrument_cancel_code . ')</option>';
        }

        //GET Bank Instrument Cancel Type By Company

        //GET Bank Instrument Lots By Company

        $bankinstrument_lots_dropdown_data = DB::table('acc_banks_instrument_lots')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $bankinstrument_lots_dropdown = '';
        $bankinstrument_lots_dropdown .= '<option value="">Select</option>';
        foreach ($bankinstrument_lots_dropdown_data as $row) {
            $bankinstrument_lots_dropdown .= '<option value="' . $row->assign_instrument_lots_id . '">' . $row->assign_instrument_lots_id . ' - (' . $row->assign_instrument_lots_id . ')</option>';
        }

        //GET Bank Instrument Lots By Company

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_instrument where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and assign_instrument_type='" . $assign_instrument_type . "' and assign_instrument_lots='" . $assign_instrument_lots . "' and assign_instrument_cancel_type='" . $assign_instrument_cancel_type . "' and assign_bank_branch='" . $assign_bank_branch . "' and bank_instrument_id='" . $bank_instrument_id . "' or bank_instrument_no='" . $bank_instrument_no . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'bankbranches_dropdown' => $bankbranches_dropdown,
                'banks_dropdown' => $banks_dropdown,
                'bankinstruments_dropdown' => $bankinstruments_dropdown,
                'bankinstrument_cancel_type_dropdown' => $bankinstrument_cancel_type_dropdown,
                'bankinstrument_lots_dropdown' => $bankinstrument_lots_dropdown,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getbankbranchtitlebyid_forbankinstrument(Request $request)
    {
        $input = $request->all();

        $bank_instrument_id = strtoupper($input['bank_instrument_id']);
        $company_code = strtoupper($input['assign_company']);
        $assign_bank_branch = strtoupper($input['assign_bank_branch']);
        $assign_bank = strtoupper($input['assign_bank']);
        $assign_instrument_type = strtoupper($input['assign_instrument_type']);
        $assign_instrument_cancel_type = strtoupper($input['assign_instrument_cancel_type']);
        $assign_instrument_lots = strtoupper($input['assign_instrument_lots']);
        $bank_instrument_no = strtoupper($input['bank_instrument_no']);

        $get_bankbranch_title = DB::select("select * from acc_banks_branches where assign_company='" . $company_code . "'");

        if ($get_bankbranch_title) {

            $bank_branch_title = $get_bankbranch_title[0]->bank_branch_title;
        } else {

            $bank_branch_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_instrument where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and assign_instrument_type='" . $assign_instrument_type . "' and assign_instrument_lots='" . $assign_instrument_lots . "' and assign_instrument_cancel_type='" . $assign_instrument_cancel_type . "' and assign_bank_branch='" . $assign_bank_branch . "' and bank_instrument_id='" . $bank_instrument_id . "' or bank_instrument_no='" . $bank_instrument_no . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'bank_branch_title'     => $bank_branch_title,
                'duplicate_error'     => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getbanktitlebyid_forbankinstrument(Request $request)
    {
        $input = $request->all();

        $bank_instrument_id = strtoupper($input['bank_instrument_id']);
        $company_code = strtoupper($input['assign_company']);
        $assign_bank_branch = strtoupper($input['assign_bank_branch']);
        $assign_bank = strtoupper($input['assign_bank']);
        $assign_instrument_type = strtoupper($input['assign_instrument_type']);
        $assign_instrument_cancel_type = strtoupper($input['assign_instrument_cancel_type']);
        $assign_instrument_lots = strtoupper($input['assign_instrument_lots']);
        $bank_instrument_no = strtoupper($input['bank_instrument_no']);

        $get_bank_title = DB::select("select * from acc_banks where bank_code='" . $assign_bank . "'");

        if ($get_bank_title) {

            $bank_title = $get_bank_title[0]->bank_title;
        } else {

            $bank_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_instrument where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and assign_instrument_type='" . $assign_instrument_type . "' and assign_instrument_lots='" . $assign_instrument_lots . "' and assign_instrument_cancel_type='" . $assign_instrument_cancel_type . "' and assign_bank_branch='" . $assign_bank_branch . "' and bank_instrument_id='" . $bank_instrument_id . "' or bank_instrument_no='" . $bank_instrument_no . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'bank_title' => $bank_title,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getbanktinstrumentitlebyid_forbankinstrument(Request $request)
    {
        $input = $request->all();

        $bank_instrument_id = strtoupper($input['bank_instrument_id']);
        $company_code = strtoupper($input['assign_company']);
        $assign_bank_branch = strtoupper($input['assign_bank_branch']);
        $assign_bank = strtoupper($input['assign_bank']);
        $assign_instrument_type = strtoupper($input['assign_instrument_type']);
        $assign_instrument_cancel_type = strtoupper($input['assign_instrument_cancel_type']);
        $assign_instrument_lots = strtoupper($input['assign_instrument_lots']);
        $bank_instrument_no = strtoupper($input['bank_instrument_no']);

        $get_bankinstruments_title = DB::select("select * from acc_banks_instrument_types where assign_company='" . $company_code . "'");

        if ($get_bankinstruments_title) {

            $bankinstruments_title = $get_bankinstruments_title[0]->bank_instrument_title;
        } else {

            $bankinstruments_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_instrument where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and assign_instrument_type='" . $assign_instrument_type . "' and assign_instrument_lots='" . $assign_instrument_lots . "' and assign_instrument_cancel_type='" . $assign_instrument_cancel_type . "' and assign_bank_branch='" . $assign_bank_branch . "' and bank_instrument_id='" . $bank_instrument_id . "' or bank_instrument_no='" . $bank_instrument_no . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'bankinstruments_title' => $bankinstruments_title,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getbanktinstrumentcanceltitlebyid_forbankinstrument(Request $request)
    {
        $input = $request->all();

        $bank_instrument_id = strtoupper($input['bank_instrument_id']);
        $company_code = strtoupper($input['assign_company']);
        $assign_bank_branch = strtoupper($input['assign_bank_branch']);
        $assign_bank = strtoupper($input['assign_bank']);
        $assign_instrument_type = strtoupper($input['assign_instrument_type']);
        $assign_instrument_cancel_type = strtoupper($input['assign_instrument_cancel_type']);
        $assign_instrument_lots = strtoupper($input['assign_instrument_lots']);
        $bank_instrument_no = strtoupper($input['bank_instrument_no']);

        $get_bankinstruments_cancel_title = DB::select("select * from acc_banks_inst_cancel_types where assign_company='" . $company_code . "'");

        if ($get_bankinstruments_cancel_title) {

            $bankinstruments_cancel_title = $get_bankinstruments_cancel_title[0]->bank_instrument_cancel_title;
        } else {

            $bankinstruments_cancel_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_instrument where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and assign_instrument_type='" . $assign_instrument_type . "' and assign_instrument_lots='" . $assign_instrument_lots . "' and assign_instrument_cancel_type='" . $assign_instrument_cancel_type . "' and assign_bank_branch='" . $assign_bank_branch . "' and bank_instrument_id='" . $bank_instrument_id . "' or bank_instrument_no='" . $bank_instrument_no . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'bankinstrument_cancel_type_dropdown' => $bankinstruments_cancel_title,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getbanktinstrumentlotstitlebyid_forbankinstrument(Request $request)
    {
        $input = $request->all();

        $bank_instrument_id = strtoupper($input['bank_instrument_id']);
        $company_code = strtoupper($input['assign_company']);
        $assign_bank_branch = strtoupper($input['assign_bank_branch']);
        $assign_bank = strtoupper($input['assign_bank']);
        $assign_instrument_type = strtoupper($input['assign_instrument_type']);
        $assign_instrument_cancel_type = strtoupper($input['assign_instrument_cancel_type']);
        $assign_instrument_lots = strtoupper($input['assign_instrument_lots']);
        $bank_instrument_no = strtoupper($input['bank_instrument_no']);

        $get_bankinstruments_lots_title = DB::select("select * from acc_banks_instrument_lots where assign_company='" . $company_code . "'");

        if ($get_bankinstruments_lots_title) {

            $bankinstruments_lots_title = $get_bankinstruments_lots_title[0]->bank_instrument_cancel_title;
        } else {

            $bankinstruments_lots_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_instrument where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and assign_instrument_type='" . $assign_instrument_type . "' and assign_instrument_lots='" . $assign_instrument_lots . "' and assign_instrument_cancel_type='" . $assign_instrument_cancel_type . "' and assign_bank_branch='" . $assign_bank_branch . "' and bank_instrument_id='" . $bank_instrument_id . "' or bank_instrument_no='" . $bank_instrument_no . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'bankinstrument_lots_dropdown' => $bankinstruments_lots_title,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function checkduplicatedata_forbankinstrument(Request $request)
    {
        $input = $request->all();

        $bank_instrument_id = strtoupper($input['bank_instrument_id']);
        $company_code = strtoupper($input['assign_company']);
        $assign_bank_branch = strtoupper($input['assign_bank_branch']);
        $assign_bank = strtoupper($input['assign_bank']);
        $assign_instrument_type = strtoupper($input['assign_instrument_type']);
        $assign_instrument_cancel_type = strtoupper($input['assign_instrument_cancel_type']);
        $assign_instrument_lots = strtoupper($input['assign_instrument_lots']);
        $bank_instrument_no = strtoupper($input['bank_instrument_no']);

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_instrument where assign_company='" . $company_code . "' and assign_bank='" . $assign_bank . "' and assign_instrument_type='" . $assign_instrument_type . "' and assign_instrument_lots='" . $assign_instrument_lots . "' and assign_instrument_cancel_type='" . $assign_instrument_cancel_type . "' and assign_bank_branch='" . $assign_bank_branch . "' and bank_instrument_id='" . $bank_instrument_id . "' or bank_instrument_no='" . $bank_instrument_no . "'");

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

    public function bankInstrumentSubmit(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'bank_instrument_id' => 'required',
                'assign_company' => 'required',
                'assign_bank_branch' => 'required',
                'assign_bank' => 'required',
                'assign_instrument_type' => 'required',
                'assign_instrument_cancel_type' => 'required',
                'assign_instrument_lots' => 'required',
                'bank_instrument_no' => 'required',
            ],
            [
                'bank_instrument_id.required' => 'This Field is Required',
                'assign_company.required' => 'This Field is Required',
                'assign_bank_branch.required' => 'This Field is Required',
                'assign_bank.required' => 'This Field is Required',
                'assign_instrument_type.required' => 'This Field is Required',
                'assign_instrument_cancel_type.required' => 'This Field is Required',
                'assign_instrument_lots.required' => 'This Field is Required',
                'bank_instrument_no.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        // dd($data);

        $save_data = AccountBanksInstrument::create(
            [
                'bank_instrument_id' => strtoupper($data['bank_instrument_id']),
                'assign_company' => strtoupper($data['assign_company']),
                'assign_bank_branch' => strtoupper($data['assign_bank_branch']),
                'assign_bank' => strtoupper($data['assign_bank']),
                'assign_instrument_type' => strtoupper($data['assign_instrument_type']),
                'assign_instrument_cancel_type' => strtoupper($data['assign_instrument_cancel_type']),
                'assign_instrument_lots' => strtoupper($data['assign_instrument_lots']),
                'bank_instrument_no' => strtoupper($data['bank_instrument_no']),
                'created_by' => $userprofile->emp_id,
            ]
        );


        return redirect('/form/bank-instrument/')->with('success', 'Record Added Successfully');
    }

    public function bankInstrumentEdit()
    {
        return view('accounts.finance.banking_management.bank_instrument.bankInstrumentEdit');
    }


    //*************************************** Create Bank Statement ***************************************//

    public function bankStatementForm()
    {
        $r_comp_code = DB::table('acc_companies')->select('*')->get();
        $bank_branches = DB::select("select * from acc_banks_branches where company_code='" . $r_comp_code . "'");
        $bank_accounts = DB::select("select * from acc_banks_accounts where company_code='" . $r_comp_code . "'");

        $banks = DB::table('acc_banks')->select('*')->get();
        $data_list = DB::table('acc_banks_inst_cancel_types')->where('status', 'Active')->orderby('id', 'DESC')->get();

        return view('accounts.finance.banking_management.maintain_bank_statement.bankStatementForm')->with(['r_comp_code' => $r_comp_code, 'bank_branches' => $bank_branches, 'bank_accounts' => $bank_accounts]);
    }

    // public function bankStatementEdit()
    // {
    //     return view('accounts.finance.banking_management.maintain_bank_statement.bankStatementEdit');
    // }

    // public function bankStatementList()
    // {
    //     return view('accounts.finance.banking_management.maintain_bank_statement.bankStatementList');
    // }

    public function bankStatementFileUpload(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        $path = $request->file('file')->getRealPath();
        $userprofile = $request->session()->get('userinfo');
        $data = Excel::toArray(new AccountBankStatementImport, $path);

        foreach ($data as $sheet) {
            foreach ($sheet as $row) {
                $row['created_by'] = $userprofile->emp_id;
                AccountBanksStatement::create($row);
            }
        }
        return redirect('/acc/bank/bank-statement/report')->with('success', 'File Uploaded Successfully');
    }

    public function bankStatementReport(Request $request)
    {
        $bank_statement_data_list = [];

        $r_comp_code = null;

        $r_assign_bank_branch = null;

        $r_assign_bank = null;

        $from_date = null;

        $to_date = null;

        if (isset($request->submitbtn)) {

            $from_date = date('Y-m-d', strtotime($request->from_date));

            $to_date = date('Y-m-d', strtotime($request->to_date));

            $r_comp_code = $request->comp_code;

            $r_assign_bank_branch = $request->assign_bank_branch;

            $r_assign_bank = $request->assign_bank;

            $bank_statement_data_list = DB::select("select
            to_date('" . $from_date . "')-1 as transaction_date,
            to_date('1992-01-01') as value_date,
            '' as instrument_no,
            '' as document_no,
            '' as pv_no,
            '' as post_instrument_no,
            (case when (nvl(sum(dr),0)-nvl(sum(cr),0) > 0) then nvl(sum(dr),0)-nvl(sum(cr),0) else 0 end) as Dr
            ,(case when (nvl(sum(dr),0)-nvl(sum(cr),0) < 0) then (nvl(sum(dr),0)-nvl(sum(cr),0))* (-1) else 0 end) as Cr,
            nvl(sum(dr),0)-nvl(sum(cr),0) as balance,
            'Opening' as descriptions
            from acc_banks_statement a
            where
            (a.assign_company='" . $r_comp_code . "' or nvl('" . $r_comp_code . "',0)=0)
            AND (a.assign_bank_branch='" . $r_assign_bank_branch . "' or nvl('" . $r_assign_bank_branch . "',0)=0)
            AND (a.assign_bank_account ='" . $r_assign_bank . "' or nvl('" . $r_assign_bank . "',0)=0)
            AND TRUNC(a.transaction_date) < '" . $from_date . "'
            having nvl(sum(dr),0)-nvl(sum(cr),0)<>0

            union all

            select
            transaction_date,
            value_date,
            instrument_no,
            document_no,
            pv_no,
            post_instrument_no,
            dr,
            cr,
            sum(NVL(dr, 0) - NVL(cr, 0)) over(order by transaction_date,value_date,instrument_no,document_no,pv_no,post_instrument_no,dr,cr) AS balance,
            descriptions
            from acc_banks_statement ab
            where
            (ab.assign_company='" . $r_comp_code . "' or nvl('" . $r_comp_code . "',0)=0)
            AND (ab.assign_bank_branch='" . $r_assign_bank_branch . "' or nvl('" . $r_assign_bank_branch . "',0)=0)
            AND (ab.assign_bank_account ='" . $r_assign_bank . "' or nvl('" . $r_assign_bank . "',0)=0)
            AND TRUNC(ab.transaction_date) between '" . $from_date . "' and '" . $to_date . "'

            ORDER BY
            transaction_date,value_date,instrument_no,document_no,pv_no,post_instrument_no,dr,cr");
        }

        return view('accounts.finance.banking_management.maintain_bank_statement.bankStatementForm', compact(
            'bank_statement_data_list',
            'r_assign_bank_branch',
            'r_assign_bank',
            'r_comp_code',
            'from_date',
            'to_date'
        ));
    }

    public function getbankglbyid_forbankstatement(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_bank_branch = strtoupper($input['assign_bank_branch']);
        $assign_bank_account = strtoupper($input['assign_bank_account']);

        $get_bank_gl = DB::select("select * from acc_banks_accounts where assign_company='" . $company_code . "' and assign_bank_branch='" . $assign_bank_branch . "'");

        if ($get_bank_gl) {

            $bank_gl = $get_bank_gl[0]->assign_sub_gl;
        } else {

            $bank_gl = "";
        }

        ///////////

        $get_bank_gl_data = DB::table('acc_sub_gl_accounts')

            ->join('acc_gl_accounts', 'acc_sub_gl_accounts.gl_acc', '=', 'acc_gl_accounts.gl_acc_code')
            ->where('acc_sub_gl_accounts.status', 'Active')->where('acc_sub_gl_accounts.sub_gl_acc_code', $get_bank_gl[0]->assign_sub_gl)
            ->select('acc_gl_accounts.gl_acc')
            ->orderBy('acc_sub_gl_accounts.id', 'DESC')->first();

        $bank_gl_title = $get_bank_gl_data->gl_acc;

        $get_bank_sub_gl = DB::select("select * from acc_sub_gl_accounts where sub_gl_acc_code='" . $get_bank_gl[0]->assign_sub_gl . "'");

        if ($get_bank_sub_gl) {

            $bank_sub_gl = $get_bank_sub_gl[0]->sub_gl_acc;
        } else {

            $bank_sub_gl = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_banks_statement where assign_company='" . $company_code . "' and assign_bank_account='" . $assign_bank_account . "' or assign_bank_branch='" . $assign_bank_branch . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'bank_gl' => $bank_gl,
                'bank_sub_gl' => $bank_sub_gl,
                'bank_gl_title' => $bank_gl_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getbankaccountbyid_forbankstatement(Request $request)
    {
        $input = $request->all();

        $assign_bank_branch = strtoupper($input['assign_bank_branch']);

        $bank_account_list = DB::table('acc_banks_accounts')->where('assign_bank_branch', $assign_bank_branch)->where('status', 'Active')->get();

        $bank_account_dropdown = '';
        $bank_account_dropdown .= '<option value="">Select Bank Accounts</option>';
        foreach ($bank_account_list as $row) {
            $bank_account_dropdown .= '<option value="' . $row->bank_id . '">' . $row->bank_title . ' - (' . $row->bank_id . ')</option>';
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'bank_account_dropdown' => $bank_account_dropdown,
            ],
        ];

        return response()->json($output);
    }

    public function BankStatementexport()
    {
        return Excel::download(new BankReconciliationExport, 'BankStatement.xlsx');
    }

    //****************************** Create Bank Manual Reconciliation ******************************//


    // public function bankReconciliationForm()
    // {
    //     return view('accounts.finance.banking_management.bank_reconciliation_mannual.bankReconciliationForm');
    // }

    // public function bankReconciliationEdit()
    // {
    //     return view('accounts.finance.banking_management.bank_reconciliation_mannual.bankReconciliationEdit');
    // }

    // public function bankReconciliationList()
    // {
    //     return view('accounts.finance.banking_management.bank_reconciliation_mannual.bankReconciliationList');
    // }

    public function bankReconciliationSubmit(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'bank_instrument_id' => 'required',
                'assign_company' => 'required',
                'assign_bank_branch' => 'required',
                'assign_bank' => 'required',
                'assign_instrument_type' => 'required',
                'assign_instrument_cancel_type' => 'required',
                'assign_instrument_lots' => 'required',
                'bank_instrument_no' => 'required',
            ],
            [
                'bank_instrument_id.required' => 'This Field is Required',
                'assign_company.required' => 'This Field is Required',
                'assign_bank_branch.required' => 'This Field is Required',
                'assign_bank.required' => 'This Field is Required',
                'assign_instrument_type.required' => 'This Field is Required',
                'assign_instrument_cancel_type.required' => 'This Field is Required',
                'assign_instrument_lots.required' => 'This Field is Required',
                'bank_instrument_no.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        // dd($data);

        $save_data = AccountBanksStatement::create(
            [
                'bank_instrument_id' => strtoupper($data['bank_instrument_id']),
                'assign_company' => strtoupper($data['assign_company']),
                'assign_bank_branch' => strtoupper($data['assign_bank_branch']),
                'assign_bank' => strtoupper($data['assign_bank']),
                'assign_instrument_type' => strtoupper($data['assign_instrument_type']),
                'assign_instrument_cancel_type' => strtoupper($data['assign_instrument_cancel_type']),
                'assign_instrument_lots' => strtoupper($data['assign_instrument_lots']),
                'bank_instrument_no' => strtoupper($data['bank_instrument_no']),
                'created_by' => $userprofile->emp_id,
            ]
        );


        return redirect('/acc/bank/bank-reconciliation/manual/report')->with('success', 'Record Added Successfully');
    }

    public function bankReconciliationReport(Request $request)
    {
        $bank_reconciliation_data_clear_list = [];

        $bank_reconciliation_data_unclear_list = [];

        $r_comp_code = null;

        $r_assign_bank_branch = null;

        $r_sub_gl_account_acc_code = null;

        $r_assign_bank = null;

        $r_sub_gl_title = null;

        $from_date = null;

        $to_date = null;

        if (isset($request->submitbtn)) {

            // GET Department OLD ID
            $get_sub_gl_old_ids = DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $request->sub_gl_account)->first();
            if ($get_sub_gl_old_ids) {
                $old_gl_ids = [];
                for ($i = 1; $i <= 17; $i++) {
                    $column_name = "old_gl_id" . $i;
                    if ($get_sub_gl_old_ids->$column_name) {
                        $old_gl_ids[] = $get_sub_gl_old_ids->$column_name;
                    }
                }
            }

            $from_date = date('Y-m-d', strtotime($request->from_date));

            $to_date = date('Y-m-d', strtotime($request->to_date));

            $r_comp_code = $request->comp_code;

            $r_sub_gl_account_acc_code = $request->sub_gl_account;

            $r_sub_gl_title = $request->sub_gl_title;

            $r_assign_bank_branch = $request->assign_bank_branch;

            $r_assign_bank = $request->assign_bank;

            $bank_reconciliation_data_clear_list = DB::select("select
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
            (a.detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
            and TRUNC(transaction_date)<'" . $from_date . "'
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
             (ab.detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
            and TRUNC(transaction_date)<'" . $from_date . "'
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
            (detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
            and TRUNC(transaction_date) between '" . $from_date . "' and '" . $to_date . "'
            order by  transaction_date,transaction_id,voucher_type,detail_narration,dr,cr");

            $bank_reconciliation_data_unclear_list = DB::select("select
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
            (a.detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
            and TRUNC(transaction_date)<'" . $from_date . "'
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
             (ab.detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
            and TRUNC(transaction_date)<'" . $from_date . "'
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
            (detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
            and TRUNC(transaction_date) between '" . $from_date . "' and '" . $to_date . "'
            order by  transaction_date,transaction_id,voucher_type,detail_narration,dr,cr");
        }

        return view('accounts.finance.banking_management.bank_reconciliation_mannual.bankReconciliationForm', compact(
            'bank_reconciliation_data_clear_list',
            'bank_reconciliation_data_unclear_list',
            'r_comp_code',
            'r_assign_bank_branch',
            'r_assign_bank',
            'from_date',
            'r_sub_gl_account_acc_code',
            'r_sub_gl_title',
            'to_date'
        ));
    }

    public function getbankaccountbyid_forbankmaualreconciliation(Request $request)
    {
        $input = $request->all();

        $assign_bank_branch = strtoupper($input['assign_bank_branch']);

        $bank_account_list = DB::table('acc_banks_accounts')->where('assign_bank_branch', $assign_bank_branch)->where('status', 'Active')->get();

        $bank_account_dropdown = '';
        $bank_account_dropdown .= '<option value="">Select Bank Accounts</option>';
        foreach ($bank_account_list as $row) {
            $bank_account_dropdown .= '<option value="' . $row->bank_id . '">' . $row->bank_title . ' - (' . $row->bank_id . ')</option>';
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'bank_account_dropdown' => $bank_account_dropdown,
            ],

        ];

        return response()->json($output);
    }

    public function getbankglbyid_forbankmaualreconciliation(Request $request)
    {
        $input = $request->all();

        $from_date = date('Y-m-d', strtotime($request->from_date));
        $to_date = date('Y-m-d', strtotime($request->to_date));
        $company_code = strtoupper($input['assign_company']);
        $assign_bank_branch = strtoupper($input['assign_bank_branch']);
        $assign_bank_account = strtoupper($input['assign_bank_account']);

        $get_bank_gl = DB::select("select * from acc_banks_accounts where bank_id='" . $assign_bank_account . "' and status = 'Active'");

        $closing_balance = 0;

        if ($get_bank_gl) {

            $bank_gl = $get_bank_gl[0]->assign_sub_gl;
            // GET SUB GL ACC OLD IDS
            if ($get_bank_gl[0]->assign_sub_gl != null) {
                $get_sub_gl_old_ids = DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $get_bank_gl[0]->assign_sub_gl)->where('status', 'Active')->first();
                $old_gl_ids = [];
                if ($get_sub_gl_old_ids) {
                    for ($i = 1; $i <= 17; $i++) {
                        $column_name = "old_gl_id" . $i;
                        if ($get_sub_gl_old_ids->$column_name) {
                            $old_gl_ids[] = $get_sub_gl_old_ids->$column_name;
                        }
                    }
                }

                // dd($from_date,$to_date,$old_gl_ids);

                $gl_reconciliation_data = DB::select("select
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
                --a.transaction_id in (SELECT transaction_id FROM acc_clearunclear_transactions WHERE status='clear') and
                 (a.detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
                --and (transaction_id not in ('416452','416458'))
                and TRUNC(transaction_date)<'" . $from_date . "'
                and a.DETAIL_ACCOUNT_ID = coa.DETAIL_ACCOUNT_ID
                and coa.OPENING_FLAG = 'Y'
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
                --ab.transaction_id in (SELECT transaction_id FROM acc_clearunclear_transactions WHERE status='clear') and
                 (ab.detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
                --and (transaction_id not in ('416452','416458'))
                and TRUNC(transaction_date)<'" . $from_date . "'
                and ab.DETAIL_ACCOUNT_ID = coab.DETAIL_ACCOUNT_ID
                and coab.OPENING_FLAG = 'Y'
                --and :P700_WITHOUT_OPENING='N'
                ),0)
                +
                sum(nvl(dr,0)-nvl(cr,0))
                over (partition by 1 order by transaction_Date,transaction_id,voucher_type,detail_narration,dr,cr,rownum)
                as balance
                from drcr_transactions
                where
                --transaction_id in (SELECT transaction_id FROM acc_clearunclear_transactions WHERE status='clear') and
                 (detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
                and TRUNC(transaction_date) between '" . $from_date . "' and '" . $to_date . "'
                order by transaction_date,transaction_id,voucher_type,detail_narration,dr,cr");

                foreach ($gl_reconciliation_data as $item) {
                    $closing_balance = $item->balance;
                }

                $bank_sub_gl_title = $get_sub_gl_old_ids->sub_gl_acc;
            } else {
                $bank_sub_gl_title = "";
            }
        } else {
            $bank_gl = "";
            $bank_sub_gl_title = "";
        }

        //  Check Duplicate
        $check_duplicate = DB::select("select * from acc_banks_statement where assign_company='" . $company_code . "' and assign_bank_account='" . $assign_bank_account . "' or assign_bank_branch='" . $assign_bank_branch . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'bank_gl' => $bank_gl,
                'bank_sub_gl_title' => $bank_sub_gl_title,
                'closing_balance' => $closing_balance,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function unclearSearchReport($id, $transaction_type, $sub_gl, $from_date, $to_date, $r_comp_code, $r_assign_bank_branch, $r_assign_bank, $sub_gl_title)
    {
        $unclearSearchReport = DB::table('acc_clearunclear_transactions')->where('transaction_id', $id)->where('transaction_type', $transaction_type)->delete();
        $from_date = date('Y-m-d', strtotime($from_date));
        $to_date = date('Y-m-d', strtotime($to_date));
        $r_comp_code = $r_comp_code;
        $r_assign_bank_branch = $r_assign_bank_branch;
        $r_assign_bank = $r_assign_bank;

        return redirect('/acc/bank/bank-reconciliation/manual/search?sub_gl_account=' . $sub_gl . '&from_date=' . $from_date . '&to_date=' . $to_date . '&comp_code=' . $r_comp_code . '&assign_bank_branch=' . $r_assign_bank_branch . '&assign_bank=' . $r_assign_bank . '&sub_gl_title=' . $sub_gl_title . '&submitbtn=submit')->with('success', 'Transaction UnCleared Successfully');
    }

    public function clearSearchReport(Request $req, $id, $transaction_type, $sub_gl, $from_date, $to_date, $r_comp_code, $r_assign_bank_branch, $r_assign_bank, $sub_gl_title)
    {
        $emp = $req->session()->get('userinfo');
        $clearSearchReport = DB::table('acc_clearunclear_transactions')->insert([
            'transaction_id' => $id,
            'transaction_type' => $transaction_type,
            'updated_at' => date('Y-m-d'),
            'updated_by' => $emp->emp_id,
            'status' => 'clear'
        ]);

        $from_date = date('Y-m-d', strtotime($from_date));
        $to_date = date('Y-m-d', strtotime($to_date));
        $r_comp_code = $r_comp_code;
        $r_assign_bank_branch = $r_assign_bank_branch;
        $r_assign_bank = $r_assign_bank;

        return redirect('/acc/bank/bank-reconciliation/manual/search?sub_gl_account=' . $sub_gl . '&from_date=' . $from_date . '&to_date=' . $to_date . '&comp_code=' . $r_comp_code . '&assign_bank_branch=' . $r_assign_bank_branch . '&assign_bank=' . $r_assign_bank . '&sub_gl_title=' . $sub_gl_title . '&submitbtn=submit')->with('success', 'Transaction Cleared Successfully');
    }

    public function unclearinstrumentSearchReport($id, $transaction_type, $r_instrument_no)
    {
        $instrumentSearchReport = DB::table('acc_clearunclear_transactions')->where('transaction_id', $id)->where('transaction_type', $transaction_type)->delete();
        $instrument_no = $r_instrument_no;

        return redirect('/acc/bank/bank-reconciliation/manual/search?instrument_no=' . $instrument_no . '&submitbtn=submit');
    }

    public function clearinstrumentSearchReport(Request $req, $id, $transaction_type, $r_instrument_no)
    {
        $emp = $req->session()->get('userinfo');
        $instrumentSearchReport = DB::table('acc_clearunclear_transactions')->insert([
            'transaction_id' => $id,
            'transaction_type' => $transaction_type,
            'updated_at' => date('Y-m-d'),
            'updated_by' => $emp->emp_id,
            'status' => 'clear'
        ]);
        $instrument_no = $r_instrument_no;

        return redirect('/acc/bank/bank-reconciliation/manual/search?instrument_no=' . $instrument_no . '&submitbtn=submit');
    }

    public function searchbankReconciliation(Request $request)
    {
        $bank_reconciliation_data_clear_list = [];

        $bank_reconciliation_data_unclear_list = [];

        $r_comp_code = null;

        $r_assign_bank_branch = null;

        $r_sub_gl_account_acc_code = null;

        $r_sub_gl_title  = null;

        $r_assign_bank = null;

        $from_date = null;

        $to_date = null;
        $quotedTransactionIds = DB::table('acc_clearunclear_transactions')->where('status', 'clear')->pluck('transaction_id')->toArray();
        $transactionIds = implode(',', array_map(function ($id) {
            return "'$id'";
        }, $quotedTransactionIds));

        if (isset($request->submitbtn)) {

            if (isset($request->instrument_no)) {

                $bank_reconciliation_data_clear_list = DB::select("select transaction_date,transaction_id,detail_narration,voucher_type,project_id,ledger_type,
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
                (ab.cheque_no = '" . $request->instrument_no . "' or ab.issued_voucher_no = '" . $request->instrument_no . "')
                and (ab.transaction_id in (SELECT transaction_id FROM acc_clearunclear_transactions WHERE status='clear'))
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
                (cheque_no = '" . $request->instrument_no . "' or issued_voucher_no = '" . $request->instrument_no . "')
                and (transaction_id in (SELECT transaction_id FROM acc_clearunclear_transactions WHERE status='clear'))
                order by transaction_date,transaction_id,voucher_type,detail_narration,dr,cr");
                // dd('aaa');

                $bank_reconciliation_data_unclear_list = DB::select("select transaction_date,transaction_id,detail_narration,voucher_type,project_id,ledger_type,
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
                (ab.cheque_no = '" . $request->instrument_no . "' or ab.issued_voucher_no = '" . $request->instrument_no . "')
                and ab.transaction_id not in (SELECT transaction_id FROM acc_clearunclear_transactions WHERE status='clear')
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
                (cheque_no = '" . $request->instrument_no . "' or issued_voucher_no = '" . $request->instrument_no . "')
                and transaction_id not in (SELECT transaction_id FROM acc_clearunclear_transactions WHERE status='clear')
                order by transaction_date,transaction_id,voucher_type,detail_narration,dr,cr");
            } else {

                $get_sub_gl_old_ids = DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $request->sub_gl_account)->first();
                $old_gl_ids = [];
                if ($get_sub_gl_old_ids) {
                    for ($i = 1; $i <= 17; $i++) {
                        $column_name = "old_gl_id" . $i;
                        if ($get_sub_gl_old_ids->$column_name) {
                            $old_gl_ids[] = $get_sub_gl_old_ids->$column_name;
                        }
                    }
                }

                $from_date = date('Y-m-d', strtotime($request->from_date));

                $to_date = date('Y-m-d', strtotime($request->to_date));

                $r_comp_code = $request->comp_code;

                $r_assign_bank_branch = $request->assign_bank_branch;

                $r_assign_bank = $request->assign_bank;

                $pageSize = 10; // Set the number of records per page as needed
                $currentPage = request()->get('page', 1);

                $bank_reconciliation_data_clear_list = DB::select("select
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
                a.transaction_id in (SELECT transaction_id FROM acc_clearunclear_transactions WHERE status='clear')
                and (a.detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
                --and (transaction_id not in ('416452','416458'))
                and TRUNC(transaction_date)<'" . $from_date . "'
                and a.DETAIL_ACCOUNT_ID = coa.DETAIL_ACCOUNT_ID
                and coa.OPENING_FLAG = 'Y'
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
                ab.transaction_id in (SELECT transaction_id FROM acc_clearunclear_transactions WHERE status='clear')
                and (ab.detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
                --and (transaction_id not in ('416452','416458'))
                and TRUNC(transaction_date)<'" . $from_date . "'
                and ab.DETAIL_ACCOUNT_ID = coab.DETAIL_ACCOUNT_ID
                and coab.OPENING_FLAG = 'Y'
                --and :P700_WITHOUT_OPENING='N'
                ),0)
                +
                sum(nvl(dr,0)-nvl(cr,0))
                over (partition by 1 order by transaction_Date,transaction_id,voucher_type,detail_narration,dr,cr,rownum)
                as balance
                from drcr_transactions
                where
                transaction_id in (SELECT transaction_id FROM acc_clearunclear_transactions WHERE status='clear')
                and (detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
                and TRUNC(transaction_date) between '" . $from_date . "' and '" . $to_date . "'
                order by  transaction_date,transaction_id,voucher_type,detail_narration,dr,cr");

                $bank_reconciliation_data_unclear_list = DB::select("select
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
                --(select STUDENT_NAME from students_enrollment where STUDENT_ID = a.STUDENT_ID) Student_name,
                --(select  GENERAL_REMARKS from  student_bank_voucher_detail sbvd where  sbvd.VOUCHER_NO = drcr_transactions.ISSUED_VOUCHER_NO ) GENERAL_REMARKS,
                (case when (nvl(sum(dr),0)-nvl(sum(cr),0) > 0) then nvl(sum(dr),0)-nvl(sum(cr),0) else 0 end) as Dr
                ,(case when (nvl(sum(dr),0)-nvl(sum(cr),0) < 0) then (nvl(sum(dr),0)-nvl(sum(cr),0))* (-1) else 0 end) as Cr
                --,to_number(null) as Dr
                --,to_number(null) as Cr
                ,null as student_id,
                nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                from drcr_transactions a ,  char_of_accounts_vl coa
                where
                (a.detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
                and (a.transaction_id not in (SELECT transaction_id FROM acc_clearunclear_transactions WHERE status='clear'))
                --and (transaction_id not in ('416452','416458'))
                and TRUNC(transaction_date)<'" . $from_date . "'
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
                 (ab.detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
                and (ab.transaction_id not in (SELECT transaction_id FROM acc_clearunclear_transactions WHERE status='clear'))
                --and (transaction_id not in ('416452','416458'))
                and TRUNC(transaction_date)<'" . $from_date . "'
                and ab.DETAIL_ACCOUNT_ID = coab.DETAIL_ACCOUNT_ID
                and coab.OPENING_FLAG = 'Y'
                --and :P700_WITHOUT_OPENING='N'
                ),0)
                +
                sum(nvl(dr,0)-nvl(cr,0))
                over (partition by 1 order by transaction_Date,transaction_id,voucher_type,detail_narration,dr,cr,rownum)
                as balance
                from drcr_transactions
                where
                (detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
                and (transaction_id not in (SELECT transaction_id FROM acc_clearunclear_transactions WHERE status='clear'))
                and TRUNC(transaction_date) <= '" . $to_date . "'
                --and TRUNC(transaction_date) between '" . $from_date . "' and '" . $to_date . "'
                order by  transaction_date,transaction_id,voucher_type,detail_narration,dr,cr");
            }
        }

        return view('accounts.finance.banking_management.bank_reconciliation_mannual.bankReconciliationForm', compact(
            'bank_reconciliation_data_clear_list',
            'bank_reconciliation_data_unclear_list',
            'r_comp_code',
            'r_assign_bank_branch',
            'r_sub_gl_account_acc_code',
            'r_sub_gl_title',
            'r_assign_bank',
            'from_date',
            'to_date'
        ));
    }

    public function bankReconciliationInstrumentUpdate(Request $request)
    {
        $postInstrumentNos = $request->input('post_instrument_no');
        $postInstrumentNos_id = $request->input('post_instrument_no_id');

        foreach ($postInstrumentNos_id as $key => $postId) {
            DB::table('acc_banks_statement')->where('id', $postId)->update([
                'post_instrument_no' => $postInstrumentNos[$key],
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Instrument No Updated Successfully']);
    }

    // public function bankReconciliationBankManualUpdate(Request $request)
    // {
    //     $postInstrumentNos = $request->input('post_instrument_no');
    //     $postInstrumentNos_id = $request->input('post_instrument_no_id');

    //     foreach ($postInstrumentNos_id as $key => $postId) {
    //         DB::table('acc_banks_statement')->where('id', $postId)->update([
    //             'post_instrument_no' => $postInstrumentNos[$key],
    //         ]);
    //     }

    //     return response()->json(['success' => true, 'message' => 'Data Saved Successfully']);
    // }




    //****************************** Create Bank Auto Reconciliation ******************************//




    // public function bankReconciliationAutoForm()
    // {
    //     return view('accounts.finance.banking_management.bank_reconciliation_auto.bankReconciliationAutoForm');
    // }

    // public function bankReconciliationAutoEdit()
    // {
    //     return view('accounts.finance.banking_management.bank_reconciliation_auto.bankReconciliationAutoEdit');
    // }

    // public function bankReconciliationAutoList()
    // {
    //     return view('accounts.finance.banking_management.bank_reconciliation_auto.bankReconciliationAutoList');
    // }

    public function bankReconciliationAutoReport(Request $request)
    {
        $gl_reconciliation_data_clear = [];

        $gl_reconciliation_data_unclear = [];

        $bank_reconciliation_bank_unclear = [];

        $bank_reconciliation_bank_clear_unclear = [];

        // $bank_reconciliation_data_clear_unclear = [];

        // $bank_reconciliation_data_unclear = [];

        // $bank_reconciliation_bank_unclear = [];

        // $bank_reconciliation_bank_clear_unclear = [];

        $r_comp_code = null;

        $r_assign_bank_branch = null;

        $r_sub_gl_account_acc_code = null;

        $r_sub_gl_title  = null;

        $r_assign_bank = null;

        $from_date = null;

        $to_date = null;

        $quotedTransactionIds = DB::table('acc_clearunclear_transactions')->where('status', 'clear')->pluck('transaction_id')->toArray();

        $transactionIds = implode(',', array_map(function ($id) {
            return "'$id'";
        }, $quotedTransactionIds));

        if (isset($request->submitbtn)) {

            if (isset($request->instrument_no)) {

                $gl_reconciliation_data_clear = DB::select("select transaction_date,transaction_id,detail_narration,voucher_type,project_id,ledger_type,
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
                (ab.cheque_no = '" . $request->instrument_no . "' or ab.issued_voucher_no = '" . $request->instrument_no . "')
                and (ab.transaction_id in (" . $transactionIds . "))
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
                (cheque_no = '" . $request->instrument_no . "' or issued_voucher_no = '" . $request->instrument_no . "')
                and (transaction_id in (" . $transactionIds . "))
                order by transaction_date,transaction_id,voucher_type,detail_narration,dr,cr");

                $gl_reconciliation_data_unclear = DB::select("select transaction_date,transaction_id,detail_narration,voucher_type,project_id,ledger_type,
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
                (ab.cheque_no = '" . $request->instrument_no . "' or ab.issued_voucher_no = '" . $request->instrument_no . "')
                and ab.transaction_id not in (" . $transactionIds . ")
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
                (cheque_no = '" . $request->instrument_no . "' or issued_voucher_no = '" . $request->instrument_no . "')
                and transaction_id not in (" . $transactionIds . ")
                order by transaction_date,transaction_id,voucher_type,detail_narration,dr,cr");

                $bank_reconciliation_bank_unclear = DB::select("select transaction_date,transaction_id,detail_narration,voucher_type,project_id,ledger_type,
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
                (ab.cheque_no = '" . $request->instrument_no . "' or ab.issued_voucher_no = '" . $request->instrument_no . "')
                and ab.transaction_id not in (" . $transactionIds . ")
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
                (cheque_no = '" . $request->instrument_no . "' or issued_voucher_no = '" . $request->instrument_no . "')
                and transaction_id not in (" . $transactionIds . ")
                order by transaction_date,transaction_id,voucher_type,detail_narration,dr,cr");

                $bank_reconciliation_bank_clear_unclear = DB::select("select transaction_date,transaction_id,detail_narration,voucher_type,project_id,ledger_type,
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
                (ab.cheque_no = '" . $request->instrument_no . "' or ab.issued_voucher_no = '" . $request->instrument_no . "')
                and ab.transaction_id not in (" . $transactionIds . ")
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
                (cheque_no = '" . $request->instrument_no . "' or issued_voucher_no = '" . $request->instrument_no . "')
                and transaction_id not in (" . $transactionIds . ")
                order by transaction_date,transaction_id,voucher_type,detail_narration,dr,cr");
            } else {

                $get_sub_gl_old_ids = DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $request->sub_gl_account)->first();
                $old_gl_ids = [];
                if ($get_sub_gl_old_ids) {
                    for ($i = 1; $i <= 17; $i++) {
                        $column_name = "old_gl_id" . $i;
                        if ($get_sub_gl_old_ids->$column_name) {
                            $old_gl_ids[] = $get_sub_gl_old_ids->$column_name;
                        }
                    }
                }

                $from_date = date('Y-m-d', strtotime($request->from_date));

                $to_date = date('Y-m-d', strtotime($request->to_date));

                $r_comp_code = $request->comp_code;

                $r_assign_bank_branch = $request->assign_bank_branch;

                $r_assign_bank = $request->assign_bank;

                $pageSize = 10; // Set the number of records per page as needed
                $currentPage = request()->get('page', 1);

                $gl_reconciliation_data_clear = DB::select("select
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
                a.transaction_id in (" . $transactionIds . ")
                and (a.detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
                --and (transaction_id not in ('416452','416458'))
                and TRUNC(transaction_date)<'" . $from_date . "'
                and a.DETAIL_ACCOUNT_ID = coa.DETAIL_ACCOUNT_ID
                and coa.OPENING_FLAG = 'Y'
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
                ab.transaction_id in (" . $transactionIds . ")
                and (ab.detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
                --and (transaction_id not in ('416452','416458'))
                and TRUNC(transaction_date)<'" . $from_date . "'
                and ab.DETAIL_ACCOUNT_ID = coab.DETAIL_ACCOUNT_ID
                and coab.OPENING_FLAG = 'Y'
                --and :P700_WITHOUT_OPENING='N'
                ),0)
                +
                sum(nvl(dr,0)-nvl(cr,0))
                over (partition by 1 order by transaction_Date,transaction_id,voucher_type,detail_narration,dr,cr,rownum)
                as balance
                from drcr_transactions
                where
                transaction_id in (" . $transactionIds . ")
                and (detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
                and TRUNC(transaction_date) between '" . $from_date . "' and '" . $to_date . "'
                order by  transaction_date,transaction_id,voucher_type,detail_narration,dr,cr");

                $gl_reconciliation_data_unclear = DB::select("select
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
                --(select STUDENT_NAME from students_enrollment where STUDENT_ID = a.STUDENT_ID) Student_name,
                --(select  GENERAL_REMARKS from  student_bank_voucher_detail sbvd where  sbvd.VOUCHER_NO = drcr_transactions.ISSUED_VOUCHER_NO ) GENERAL_REMARKS,
                (case when (nvl(sum(dr),0)-nvl(sum(cr),0) > 0) then nvl(sum(dr),0)-nvl(sum(cr),0) else 0 end) as Dr
                ,(case when (nvl(sum(dr),0)-nvl(sum(cr),0) < 0) then (nvl(sum(dr),0)-nvl(sum(cr),0))* (-1) else 0 end) as Cr
                --,to_number(null) as Dr
                --,to_number(null) as Cr
                ,null as student_id,
                nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                from drcr_transactions a ,  char_of_accounts_vl coa
                where
                (a.detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
                and (a.transaction_id not in (" . $transactionIds . "))
                --and (transaction_id not in ('416452','416458'))
                and TRUNC(transaction_date)<'" . $from_date . "'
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
                 (ab.detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
                and (ab.transaction_id not in (" . $transactionIds . "))
                --and (transaction_id not in ('416452','416458'))
                and TRUNC(transaction_date)<'" . $from_date . "'
                and ab.DETAIL_ACCOUNT_ID = coab.DETAIL_ACCOUNT_ID
                and coab.OPENING_FLAG = 'Y'
                --and :P700_WITHOUT_OPENING='N'
                ),0)
                +
                sum(nvl(dr,0)-nvl(cr,0))
                over (partition by 1 order by transaction_Date,transaction_id,voucher_type,detail_narration,dr,cr,rownum)
                as balance
                from drcr_transactions
                where
                (detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
                and (transaction_id not in (" . $transactionIds . "))
                and TRUNC(transaction_date) between '" . $from_date . "' and '" . $to_date . "'
                order by  transaction_date,transaction_id,voucher_type,detail_narration,dr,cr");

                $bank_reconciliation_bank_unclear  = DB::select("select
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
                --(select STUDENT_NAME from students_enrollment where STUDENT_ID = a.STUDENT_ID) Student_name,
                --(select  GENERAL_REMARKS from  student_bank_voucher_detail sbvd where  sbvd.VOUCHER_NO = drcr_transactions.ISSUED_VOUCHER_NO ) GENERAL_REMARKS,
                (case when (nvl(sum(dr),0)-nvl(sum(cr),0) > 0) then nvl(sum(dr),0)-nvl(sum(cr),0) else 0 end) as Dr
                ,(case when (nvl(sum(dr),0)-nvl(sum(cr),0) < 0) then (nvl(sum(dr),0)-nvl(sum(cr),0))* (-1) else 0 end) as Cr
                --,to_number(null) as Dr
                --,to_number(null) as Cr
                ,null as student_id,
                nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                from drcr_transactions a ,  char_of_accounts_vl coa
                where
                (a.detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
                and (a.transaction_id not in (" . $transactionIds . "))
                --and (transaction_id not in ('416452','416458'))
                and TRUNC(transaction_date)<'" . $from_date . "'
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
                 (ab.detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
                and (ab.transaction_id not in (" . $transactionIds . "))
                --and (transaction_id not in ('416452','416458'))
                and TRUNC(transaction_date)<'" . $from_date . "'
                and ab.DETAIL_ACCOUNT_ID = coab.DETAIL_ACCOUNT_ID
                and coab.OPENING_FLAG = 'Y'
                --and :P700_WITHOUT_OPENING='N'
                ),0)
                +
                sum(nvl(dr,0)-nvl(cr,0))
                over (partition by 1 order by transaction_Date,transaction_id,voucher_type,detail_narration,dr,cr,rownum)
                as balance
                from drcr_transactions
                where
                (detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
                and (transaction_id not in (" . $transactionIds . "))
                and TRUNC(transaction_date) between '" . $from_date . "' and '" . $to_date . "'
                order by  transaction_date,transaction_id,voucher_type,detail_narration,dr,cr");

                $bank_reconciliation_bank_clear_unclear   = DB::select("select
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
                --(select STUDENT_NAME from students_enrollment where STUDENT_ID = a.STUDENT_ID) Student_name,
                --(select  GENERAL_REMARKS from  student_bank_voucher_detail sbvd where  sbvd.VOUCHER_NO = drcr_transactions.ISSUED_VOUCHER_NO ) GENERAL_REMARKS,
                (case when (nvl(sum(dr),0)-nvl(sum(cr),0) > 0) then nvl(sum(dr),0)-nvl(sum(cr),0) else 0 end) as Dr
                ,(case when (nvl(sum(dr),0)-nvl(sum(cr),0) < 0) then (nvl(sum(dr),0)-nvl(sum(cr),0))* (-1) else 0 end) as Cr
                --,to_number(null) as Dr
                --,to_number(null) as Cr
                ,null as student_id,
                nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                from drcr_transactions a ,  char_of_accounts_vl coa
                where
                (a.detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
                and (a.transaction_id not in (" . $transactionIds . "))
                --and (transaction_id not in ('416452','416458'))
                and TRUNC(transaction_date)<'" . $from_date . "'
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
                 (ab.detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
                and (ab.transaction_id not in (" . $transactionIds . "))
                --and (transaction_id not in ('416452','416458'))
                and TRUNC(transaction_date)<'" . $from_date . "'
                and ab.DETAIL_ACCOUNT_ID = coab.DETAIL_ACCOUNT_ID
                and coab.OPENING_FLAG = 'Y'
                --and :P700_WITHOUT_OPENING='N'
                ),0)
                +
                sum(nvl(dr,0)-nvl(cr,0))
                over (partition by 1 order by transaction_Date,transaction_id,voucher_type,detail_narration,dr,cr,rownum)
                as balance
                from drcr_transactions
                where
                (detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
                and (transaction_id not in (" . $transactionIds . "))
                and TRUNC(transaction_date) between '" . $from_date . "' and '" . $to_date . "'
                order by  transaction_date,transaction_id,voucher_type,detail_narration,dr,cr");
            }
        }

        return view('accounts.finance.banking_management.bank_reconciliation_auto.bankReconciliationAutoForm', compact(
            'gl_reconciliation_data_clear',
            'gl_reconciliation_data_unclear',
            'bank_reconciliation_bank_unclear',
            'bank_reconciliation_bank_clear_unclear',
            'r_comp_code',
            'r_assign_bank_branch',
            'r_sub_gl_account_acc_code',
            'r_sub_gl_title',
            'r_assign_bank',
            'from_date',
            'to_date'
        ));
    }

    public function searchbankReconciliationAuto(Request $request)
    {
        $gl_reconciliation_data_clear = [];

        $gl_reconciliation_data_unclear = [];

        $bank_reconciliation_bank_unclear = [];

        $bank_reconciliation_bank_clear_unclear = [];

        $r_comp_code = null;

        $r_assign_bank_branch = null;

        $r_sub_gl_account_acc_code = null;

        $r_sub_gl_title  = null;

        $r_assign_bank = null;

        $from_date = null;

        $to_date = null;

        $close_balance = $request->close_balance;

        $quotedTransactionIds = DB::table('acc_clearunclear_transactions')->where('status', 'clear')->pluck('transaction_id')->toArray();

        $transactionIds = implode(',', array_map(function ($id) {
            return "'$id'";
        }, $quotedTransactionIds));

        if (isset($request->submitbtn)) {

            if (isset($request->instrument_no)) {

                $gl_reconciliation_data_clear = DB::select("select transaction_date,transaction_id,issued_voucher_no,cheque_no,detail_narration,voucher_type,project_id,ledger_type,
                (select project from projects where project_id = drcr_transactions.project_id) project,
                (select faculty from faculties where faculty_id = drcr_transactions.faculty_id) faculty,
                --(SELECT DISTINCT PAY_TO FROM TRANSACTIONS_DETAIL TD WHERE TRANSACTION_ID =drcr_transactions.transaction_id AND
                --DETAIL_ACCOUNT_ID = drcr_transactions.DETAIL_ACCOUNT_ID) pay_to,
                (select max(voucher_type_sno) from transactions where transaction_id=drcr_transactions.transaction_id),cheque_no,
                --(select  se.STUDENT_NAME from students_enrollment se where se.STUDENT_ID = drcr_transactions.STUDENT_ID)Student_name,
                (select max(GENERAL_REMARKS) from student_bank_voucher_detail sbvd where sbvd.VOUCHER_NO = drcr_transactions.ISSUED_VOUCHER_NO ) GENERAL_REMARKS
                ,dr,cr,
                --(select student_id from transactions where transaction_id=drcr_transactions.transaction_id) as student_id,
                trans_student_id as student_id,
                nvl((select nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                from drcr_transactions ab ,  char_of_accounts_vl coab
                where
                (ab.cheque_no = '" . $request->instrument_no . "' or ab.issued_voucher_no = '" . $request->instrument_no . "')
                and ab.transaction_id in (SELECT transaction_id FROM acc_clearunclear_transactions WHERE status='clear')
                and ab.DETAIL_ACCOUNT_ID = coab.DETAIL_ACCOUNT_ID
                and coab.OPENING_FLAG = 'Y'
                --and :P700_WITHOUT_OPENING='N'
                ),0)
                +
                sum(nvl(dr,0)-nvl(cr,0))
                over (partition by 1 order by transaction_Date,transaction_id,voucher_type,detail_narration,dr,cr,rownum)
                as balance
                from drcr_transactions
                where
                (cheque_no = '" . $request->instrument_no . "' or issued_voucher_no = '" . $request->instrument_no . "')
                and transaction_id in (SELECT transaction_id FROM acc_clearunclear_transactions WHERE status='clear')
                and (transaction_date != '2023-06-30' or transaction_id not in ('359406','368067','368960','371406','376183','377434','348874','379176','379646','379990','380367','380646','380740','380843','380925','380928','380939','379263','379982','381065','381072','381196','381200','381202','381249','381451','381464','381477','381499','381501','381505','381506','381556','381566','381567','381607','381622','381623','381624','381626','381629','381646','381663','381664','381665','381669','381700','381705','381717','381718','381719','381720','381721','381722','381724','381727','381728','381960','381978','381990','381998','382032','382254','382380','382389','382393','382397','382410','382422','382520','382535','382554','382589','382601','382639','382644','382686','382695','382697','380937','381986','382807','382923','382923','382923','382923','382923','382939','382993','382995','384288','349450','380326','381038','381492','381494','382688','381554','382454','382552','375882'))
                order by transaction_date,transaction_id,voucher_type,detail_narration,dr,cr");

                $gl_reconciliation_data_unclear = DB::select("select transaction_date,transaction_id,issued_voucher_no,cheque_no,detail_narration,voucher_type,project_id,ledger_type,
                (select project from projects where project_id = drcr_transactions.project_id) project,
                (select faculty from faculties where faculty_id = drcr_transactions.faculty_id) faculty,
                --(SELECT DISTINCT PAY_TO FROM TRANSACTIONS_DETAIL TD WHERE TRANSACTION_ID =drcr_transactions.transaction_id AND
                --DETAIL_ACCOUNT_ID = drcr_transactions.DETAIL_ACCOUNT_ID) pay_to,
                (select max(voucher_type_sno) from transactions where transaction_id=drcr_transactions.transaction_id),cheque_no,
                --(select se.STUDENT_NAME from students_enrollment se where se.STUDENT_ID = drcr_transactions.STUDENT_ID)Student_name,
                (select max(GENERAL_REMARKS) from student_bank_voucher_detail sbvd where  sbvd.VOUCHER_NO = drcr_transactions.ISSUED_VOUCHER_NO ) GENERAL_REMARKS
                ,dr,cr,
                --(select student_id from transactions where transaction_id=drcr_transactions.transaction_id) as student_id,
                trans_student_id as student_id,
                nvl((select nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                from drcr_transactions ab ,  char_of_accounts_vl coab
                where
                (ab.cheque_no = '" . $request->instrument_no . "' or ab.issued_voucher_no = '" . $request->instrument_no . "')
                and ab.transaction_id not in (SELECT transaction_id FROM acc_clearunclear_transactions WHERE status='clear')
                and ab.DETAIL_ACCOUNT_ID = coab.DETAIL_ACCOUNT_ID
                and coab.OPENING_FLAG = 'Y'
                --and :P700_WITHOUT_OPENING='N'
                ),0)
                +
                sum(nvl(dr,0)-nvl(cr,0))
                over (partition by 1 order by transaction_Date,transaction_id,voucher_type,detail_narration,dr,cr,rownum)
                as balance
                from drcr_transactions
                where
                (cheque_no = '" . $request->instrument_no . "' or issued_voucher_no = '" . $request->instrument_no . "')
                and transaction_id not in (SELECT transaction_id FROM acc_clearunclear_transactions WHERE status='clear')

                order by transaction_date,transaction_id,voucher_type,detail_narration,dr,cr");

                $bank_reconciliation_bank_unclear = DB::select("select
                transaction_date,
                id,
                status,
                value_date,
                document_no,
                pv_no,
                post_instrument_no,
                instrument_no,
                dr,
                cr,
                sum(NVL(dr, 0) - NVL(cr, 0)) over(order by transaction_date,value_date,instrument_no,document_no,pv_no,post_instrument_no,dr,cr) AS balance,
                descriptions
                from acc_banks_statement ab
                where
                (instrument_no = '" . $request->instrument_no . "' or pv_no = '" . $request->instrument_no . "')
                and ab.status != 'clear'
                ORDER BY
                transaction_date,value_date,instrument_no,document_no,pv_no,post_instrument_no,dr,cr");

                $bank_reconciliation_bank_clear_unclear = DB::select("select
                transaction_date,
                id,
                status,
                value_date,
                instrument_no,
                document_no,
                pv_no,
                post_instrument_no,
                dr,
                cr,
                sum(NVL(dr, 0) - NVL(cr, 0)) over(order by transaction_date,value_date,instrument_no,document_no,pv_no,post_instrument_no,dr,cr) AS balance,
                descriptions
                from acc_banks_statement ab
                where
                (instrument_no = '" . $request->instrument_no . "' or pv_no = '" . $request->instrument_no . "')
                and ab.status = 'clear'
                ORDER BY
                transaction_date,value_date,instrument_no,document_no,pv_no,post_instrument_no,dr,cr");
            } else {

                $get_sub_gl_old_ids = DB::table('acc_sub_gl_accounts')->where('sub_gl_acc_code', $request->sub_gl_account)->first();

                $old_gl_ids = [];
                if ($get_sub_gl_old_ids) {
                    for ($i = 1; $i <= 17; $i++) {
                        $column_name = "old_gl_id" . $i;
                        if ($get_sub_gl_old_ids->$column_name) {
                            $old_gl_ids[] = $get_sub_gl_old_ids->$column_name;
                        }
                    }
                }

                $from_date = date('Y-m-d', strtotime($request->from_date));

                $to_date = date('Y-m-d', strtotime($request->to_date));

                $r_comp_code = $request->comp_code;

                $r_assign_bank_branch = $request->assign_bank_branch;

                $r_assign_bank = $request->assign_bank;

                $pageSize = 10; // Set the number of records per page as needed

                $currentPage = request()->get('page', 1);

                $gl_reconciliation_data_clear = DB::select("select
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
                a.transaction_id in (SELECT transaction_id FROM acc_clearunclear_transactions WHERE status='clear')
                and (a.detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
                --and (transaction_id not in ('416452','416458'))
                and TRUNC(transaction_date)<'" . $from_date . "'
                and a.DETAIL_ACCOUNT_ID = coa.DETAIL_ACCOUNT_ID
                and coa.OPENING_FLAG = 'Y'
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
                ab.transaction_id in (SELECT transaction_id FROM acc_clearunclear_transactions WHERE status='clear')
                and (ab.detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
                --and (transaction_id not in ('416452','416458'))
                and TRUNC(transaction_date)<'" . $from_date . "'
                and ab.DETAIL_ACCOUNT_ID = coab.DETAIL_ACCOUNT_ID
                and coab.OPENING_FLAG = 'Y'
                --and :P700_WITHOUT_OPENING='N'
                ),0)
                +
                sum(nvl(dr,0)-nvl(cr,0))
                over (partition by 1 order by transaction_Date,transaction_id,voucher_type,detail_narration,dr,cr,rownum)
                as balance
                from drcr_transactions
                where
                transaction_id in (SELECT transaction_id FROM acc_clearunclear_transactions WHERE status='clear')
                and (detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
                and TRUNC(transaction_date) between '" . $from_date . "' and '" . $to_date . "'
                order by transaction_date,transaction_id,voucher_type,detail_narration,dr,cr");

                $gl_reconciliation_data_unclear = DB::select("select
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
                --(select STUDENT_NAME from students_enrollment where STUDENT_ID = a.STUDENT_ID) Student_name,
                --(select  GENERAL_REMARKS from  student_bank_voucher_detail sbvd where  sbvd.VOUCHER_NO = drcr_transactions.ISSUED_VOUCHER_NO ) GENERAL_REMARKS,
                (case when (nvl(sum(dr),0)-nvl(sum(cr),0) > 0) then nvl(sum(dr),0)-nvl(sum(cr),0) else 0 end) as Dr
                ,(case when (nvl(sum(dr),0)-nvl(sum(cr),0) < 0) then (nvl(sum(dr),0)-nvl(sum(cr),0))* (-1) else 0 end) as Cr
                --,to_number(null) as Dr
                --,to_number(null) as Cr
                ,null as student_id,
                nvl(sum(dr),0)-nvl(sum(cr),0) as balance
                from drcr_transactions a ,  char_of_accounts_vl coa
                where
                (a.detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
                and (a.transaction_id not in (SELECT transaction_id FROM acc_clearunclear_transactions WHERE status='clear'))
                --and (transaction_id not in ('416452','416458'))
                and TRUNC(transaction_date)<'" . $from_date . "'
                and a.DETAIL_ACCOUNT_ID = coa.DETAIL_ACCOUNT_ID
                and coa.OPENING_FLAG = 'Y'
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
                 (ab.detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
                and (ab.transaction_id not in (SELECT transaction_id FROM acc_clearunclear_transactions WHERE status='clear'))
                --and (transaction_id not in ('416452','416458'))
                and TRUNC(transaction_date)<'" . $from_date . "'
                and ab.DETAIL_ACCOUNT_ID = coab.DETAIL_ACCOUNT_ID
                and coab.OPENING_FLAG = 'Y'
                --and :P700_WITHOUT_OPENING='N'
                ),0)
                +
                sum(nvl(dr,0)-nvl(cr,0))
                over (partition by 1 order by transaction_Date,transaction_id,voucher_type,detail_narration,dr,cr,rownum)
                as balance
                from drcr_transactions
                where
                (detail_account_id in ('" . implode(',', $old_gl_ids) . "') or nvl('" . implode(',', $old_gl_ids) . "',0)=0)
                and (transaction_id not in (SELECT transaction_id FROM acc_clearunclear_transactions WHERE status='clear'))
                and TRUNC(transaction_date) between '" . $from_date . "' and '" . $to_date . "'
                order by  transaction_date,transaction_id,voucher_type,detail_narration,dr,cr");

                $bank_reconciliation_bank_unclear  = DB::select("select
                transaction_date,
                id,
                value_date,
                instrument_no,
                document_no,
                pv_no,
                post_instrument_no,
                dr,
                cr,
                sum(NVL(dr, 0) - NVL(cr, 0)) over(order by transaction_date,value_date,instrument_no,document_no,pv_no,post_instrument_no,dr,cr) AS balance,
                descriptions
                from acc_banks_statement ab
                where
                (ab.assign_company='" . $r_comp_code . "' or nvl('" . $r_comp_code . "',0)=0)
                AND (ab.assign_bank_branch='" . $r_assign_bank_branch . "' or nvl('" . $r_assign_bank_branch . "',0)=0)
                AND (ab.assign_bank_account ='" . $r_assign_bank . "' or nvl('" . $r_assign_bank . "',0)=0)
                AND TRUNC(ab.transaction_date) between '" . $from_date . "' and '" . $to_date . "'
                and ab.status != 'clear'
                ORDER BY
                transaction_date,value_date,instrument_no,document_no,pv_no,post_instrument_no,dr,cr");

                $bank_reconciliation_bank_clear_unclear = DB::select("select
                transaction_date,
                id,
                value_date,
                instrument_no,
                document_no,
                pv_no,
                post_instrument_no,
                dr,
                cr,
                sum(NVL(dr, 0) - NVL(cr, 0)) over(order by transaction_date,value_date,instrument_no,document_no,pv_no,post_instrument_no,dr,cr) AS balance,
                descriptions
                from acc_banks_statement ab
                where
                (ab.assign_company='" . $r_comp_code . "' or nvl('" . $r_comp_code . "',0)=0)
                AND (ab.assign_bank_branch='" . $r_assign_bank_branch . "' or nvl('" . $r_assign_bank_branch . "',0)=0)
                AND (ab.assign_bank_account ='" . $r_assign_bank . "' or nvl('" . $r_assign_bank . "',0)=0)
                AND TRUNC(ab.transaction_date) between '" . $from_date . "' and '" . $to_date . "'
                and ab.status = 'clear'
                ORDER BY transaction_date,value_date,instrument_no,document_no,pv_no,post_instrument_no,dr,cr");
            }
        }

        return view('accounts.finance.banking_management.bank_reconciliation_auto.bankReconciliationAutoForm', compact(
            'gl_reconciliation_data_clear',
            'gl_reconciliation_data_unclear',
            'bank_reconciliation_bank_unclear',
            'bank_reconciliation_bank_clear_unclear',
            'r_comp_code',
            'r_assign_bank_branch',
            'r_sub_gl_account_acc_code',
            'r_sub_gl_title',
            'r_assign_bank',
            'from_date',
            'to_date',
            'close_balance'
        ));
    }

    public function getbankaccountbyid_forbankmaualreconciliationauto(Request $request)
    {
        $input = $request->all();

        $assign_bank_branch = strtoupper($input['assign_bank_branch']);
        $bank_account_list = DB::table('acc_banks_accounts')->where('assign_bank_branch', $assign_bank_branch)->where('status', 'Active')->get();

        $bank_account_dropdown = '';
        $bank_account_dropdown .= '<option value="">Select Bank Accounts</option>';
        foreach ($bank_account_list as $row) {
            $bank_account_dropdown .= '<option value="' . $row->bank_id . '">' . $row->bank_title . ' - (' . $row->bank_id . ')</option>';
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'bank_account_dropdown' => $bank_account_dropdown,
            ],
        ];

        return response()->json($output);
    }

    public function getbankglbyid_forbankmaualreconciliationauto(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_bank_branch = strtoupper($input['assign_bank_branch']);
        $assign_bank_account = strtoupper($input['assign_bank_account']);

        $get_bank_gl = DB::select("select * from acc_banks_accounts where assign_company='" . $company_code . "' and assign_bank_branch='" . $assign_bank_branch . "'");

        if ($get_bank_gl) {

            $bank_gl = $get_bank_gl[0]->assign_sub_gl;
        } else {

            $bank_gl = "";
        }

        //  check Duplicate
        $check_duplicate = DB::select("select * from acc_banks_statement where assign_company='" . $company_code . "' and assign_bank_account='" . $assign_bank_account . "' or assign_bank_branch='" . $assign_bank_branch . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check Duplicate
        $output = [
            'response' =>
            [
                'bank_gl' => $bank_gl,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    // public function unclearSearchAutoReport($id, $from_date, $to_date, $r_comp_code, $r_assign_bank_branch, $r_assign_bank)
    // {
    //     $unclearSearchReport = DB::table('acc_banks_statement')->where('id', $id)->update(['status' => 'Active']);
    //     $from_date = date('Y-m-d', strtotime($from_date));
    //     $to_date = date('Y-m-d', strtotime($to_date));
    //     $r_comp_code = $r_comp_code;
    //     $r_assign_bank_branch = $r_assign_bank_branch;
    //     $r_assign_bank = $r_assign_bank;

    //     return redirect('/acc/bank/bank-reconciliation/auto/report?from_date=' . $from_date . '&to_date=' . $to_date . '&comp_code=' . $r_comp_code . '&assign_bank_branch=' . $r_assign_bank_branch . '&assign_bank=' . $r_assign_bank . '&submitbtn=submit')->with('success', 'Transaction Cleared Successfully');
    // }

    // public function clearSearchAutoReport($id, $transaction_type, $sub_gl, $from_date, $to_date, $r_comp_code, $r_assign_bank_branch, $r_assign_bank, $sub_gl_title)
    // {
    //     $clearSearchReport = DB::table('acc_clearunclear_transactions')->where('transaction_id', $id)->where('transaction_type', $transaction_type)->delete();
    //     $from_date = date('Y-m-d', strtotime($from_date));
    //     $to_date = date('Y-m-d', strtotime($to_date));
    //     $r_comp_code = $r_comp_code;
    //     $r_assign_bank_branch = $r_assign_bank_branch;
    //     $r_assign_bank = $r_assign_bank;

    //     return redirect('/acc/bank/bank-reconciliation/auto/search?sub_gl_account=' . $sub_gl . '&from_date=' . $from_date . '&to_date=' . $to_date . '&comp_code=' . $r_comp_code . '&assign_bank_branch=' . $r_assign_bank_branch . '&assign_bank=' . $r_assign_bank . '&sub_gl_title=' . $sub_gl_title . '&submitbtn=submit')->with('success', 'Transaction UnCleared Successfully');
    // }

    public function unclearSearchAutoReport($id, $transaction_type, $sub_gl, $from_date, $to_date, $r_comp_code, $r_assign_bank_branch, $r_assign_bank, $sub_gl_title)
    {
        $clearSearchReport = DB::table('acc_clearunclear_transactions')->where('transaction_id', $id)->where('transaction_type', $transaction_type)->delete();
        $from_date = date('Y-m-d', strtotime($from_date));
        $to_date = date('Y-m-d', strtotime($to_date));
        $r_comp_code = $r_comp_code;
        $r_assign_bank_branch = $r_assign_bank_branch;
        $r_assign_bank = $r_assign_bank;

        return redirect('/acc/bank/bank-reconciliation/auto/search?sub_gl_account=' . $sub_gl . '&from_date=' . $from_date . '&to_date=' . $to_date . '&comp_code=' . $r_comp_code . '&assign_bank_branch=' . $r_assign_bank_branch . '&assign_bank=' . $r_assign_bank . '&sub_gl_title=' . $sub_gl_title . '&submitbtn=submit')->with('success', 'Transaction UnCleared Successfully');
    }

    public function clearSearchAutoReport(Request $req, $id, $transaction_type, $sub_gl, $from_date, $to_date, $r_comp_code, $r_assign_bank_branch, $r_assign_bank, $sub_gl_title)
    {
        $emp = $req->session()->get('userinfo');
        $clearSearchReport = DB::table('acc_clearunclear_transactions')->insert([
            'transaction_id' => $id,
            'transaction_type' => $transaction_type,
            'updated_at' => date('Y-m-d'),
            'updated_by' => $emp->emp_id,
            'status' => 'clear'
        ]);

        $from_date = date('Y-m-d', strtotime($from_date));
        $to_date = date('Y-m-d', strtotime($to_date));
        $r_comp_code = $r_comp_code;
        $r_assign_bank_branch = $r_assign_bank_branch;
        $r_assign_bank = $r_assign_bank;

        return redirect('/acc/bank/bank-reconciliation/auto/search?sub_gl_account=' . $sub_gl . '&from_date=' . $from_date . '&to_date=' . $to_date . '&comp_code=' . $r_comp_code . '&assign_bank_branch=' . $r_assign_bank_branch . '&assign_bank=' . $r_assign_bank . '&sub_gl_title=' . $sub_gl_title . '&submitbtn=submit')->with('success', 'Transaction Cleared Successfully');
    }

    public function unclearinstrumentSearchAutoReport($id, $r_instrument_no)
    {
        $instrumentSearchReport = DB::table('acc_banks_statement')->where('id', $id)->update(['status' => 'Active']);
        $instrument_no = $r_instrument_no;

        return redirect('/acc/bank/bank-reconciliation/auto/search?instrument_no=' . $instrument_no . '&submitbtn=submit');
    }

    // public function clearinstrumentSearchAutoReport($id, $r_instrument_no)
    // {
    //     $instrumentSearchReport = DB::table('acc_banks_statement')->where('id', $id)->update(['status' => 'Clear']);
    //     $instrument_no = $r_instrument_no;

    //     return redirect('/acc/bank/bank-reconciliation/auto/search?instrument_no=' . $instrument_no . '&submitbtn=submit');
    // }

    // public function clearinstrumentSearchAutoReport($id, $transaction_type, $r_instrument_no)
    // {
    //     $instrumentSearchReport = DB::table('acc_clearunclear_transactions')->insert([
    //         'transaction_id' => $id,
    //         'transaction_type' => $transaction_type,
    //         'status' => 'clear'
    //     ]);
    //     $instrument_no = $r_instrument_no;

    //     return redirect('/acc/bank/bank-reconciliation/auto/search?instrument_no=' . $instrument_no . '&submitbtn=submit');
    // }
    public function clearinstrumentSearchAutoReport($id, $transaction_type, $r_instrument_no)
    {
        $instrumentSearchReport = DB::table('acc_clearunclear_transactions')->where('transaction_id', $id)->where('transaction_type', $transaction_type)->delete();
        // dd($instrumentSearchReport);
        $instrument_no = $r_instrument_no;

        return redirect('/acc/bank/bank-reconciliation/auto/search?instrument_no=' . $instrument_no . '&submitbtn=submit');
    }



    // public function bankReconciliationAutoInstrumentUpdate(Request $request)
    // {
    //     $postInstrumentNos = $request->input('post_instrument_no');
    //     $postInstrumentNos_id = $request->input('post_instrument_no_id');

    //     foreach ($postInstrumentNos_id as $key => $postId) {
    //         DB::table('acc_banks_statement')->where('id', $postId)->update([
    //             'post_instrument_no' => $postInstrumentNos[$key],
    //         ]);
    //     }

    //     return response()->json(['success' => true, 'message' => 'Post Instrument No Updated Successfully']);
    // }






    //*************************************** Create Bank Cancellation ***************************************//




    public function bankInvestmentList()
    {
        $data_list = DB::table('acc_banks_investment')->where('status', 'Active')->orderby('id', 'DESC')->get();

        return view('accounts.finance.banking_management.bank_investment.bankInvestmentList')->with(['data_list' => $data_list]);
    }

    public function bankInvestmentForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        $data_list = DB::table('acc_banks_investment')->where('status', 'Active')->orderby('id', 'DESC')->get();

        return view('accounts.finance.banking_management.bank_investment.bankInvestmentForm')->with(['companies' => $companies, 'data_list' => $data_list]);
    }

    public function bankInvestmentEdit()
    {
        $companies = DB::table('acc_companies')->select('*')->get();

        return view('accounts.finance.banking_management.bank_investment.bankInvestmentEdit')->with(['companies' => $companies]);
    }

    public function getcompanytitlebyid_forbankinvestment(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $investment_code = strtoupper($input['investment_code']);
        $investment_title = strtoupper($input['investment_title']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        //GET Bank By Company

        $banks_dropdown_data = DB::table('acc_banks')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $banks_dropdown = '';
        $banks_dropdown .= '<option value="">Select</option>';
        foreach ($banks_dropdown_data as $row) {
            $banks_dropdown .= '<option value="' . $row->bank_code . '">' . $row->bank_title . ' - (' . $row->bank_code . ')</option>';
        }

        //GET Bank By Company

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_investment where assign_company='" . $company_code .  "' and investment_title='" . $investment_title . "' or investment_code='" . $investment_code . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'banks_dropdown' => $banks_dropdown,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function checkduplicatedata_forbankinvestment(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $investment_code = strtoupper($input['investment_code']);
        $investment_title = strtoupper($input['investment_title']);

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_investment where assign_company='" . $company_code .  "' and investment_title='" . $investment_title . "' or investment_code='" . $investment_code . "'");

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

    public function bankInvestmentSubmit(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'investment_code' => 'required',
                'investment_title' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'investment_code.required' => 'This Field is Required',
                'investment_title.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = AccountBanksInvestment::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'investment_code' => strtoupper($data['investment_code']),
                'investment_title' => strtoupper($data['investment_title']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/form/bank-investment')->with('success', 'Record Added Successfully');
    }




    //*************************************** Create Bank Investment Type ***************************************//




    public function bankInvestmentTypeList()
    {
        $data_list = DB::table('acc_banks_investment_type')->where('status', 'Active')->orderby('id', 'DESC')->get();

        return view('accounts.finance.banking_management.bank_investment_type.bankInvestmentTypeList')->with(['data_list' => $data_list]);
    }

    public function bankInvestmentTypeForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        $investments = DB::table('acc_banks_investment')->select('*')->get();

        $data_list = DB::table('acc_banks_investment_type')

            ->join('acc_banks_investment', 'acc_banks_investment_type.assign_investment', '=', 'acc_banks_investment.investment_code')

            ->where('acc_banks_investment_type.status', 'Active')

            ->orderBy('acc_banks_investment_type.id', 'DESC')

            ->select('acc_banks_investment_type.*', 'acc_banks_investment.investment_title')->get();

        return view('accounts.finance.banking_management.bank_investment_type.bankInvestmentTypeForm')->with(['companies' => $companies, 'investments' => $investments, 'data_list' => $data_list]);
    }

    public function getcompanytitlebyid_forbankinvestmenttype(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_investment = strtoupper($input['assign_investment']);
        $investment_type_code = strtoupper($input['investment_type_code']);
        $investment_type_title = strtoupper($input['investment_type_title']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        //GET Bank By Company

        $banks_dropdown_data = DB::table('acc_banks')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $banks_dropdown = '';
        $banks_dropdown .= '<option value="">Select</option>';
        foreach ($banks_dropdown_data as $row) {
            $banks_dropdown .= '<option value="' . $row->bank_code . '">' . $row->bank_title . ' - (' . $row->bank_code . ')</option>';
        }

        //GET Bank By Company

        //GET Investment By Company

        $investments_dropdown_data = DB::table('acc_banks_investment')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $investments_dropdown = '';
        $investments_dropdown .= '<option value="">Select</option>';
        foreach ($investments_dropdown_data as $row) {
            $investments_dropdown .= '<option value="' . $row->investment_code . '">' . $row->investment_title . ' - (' . $row->investment_code . ')</option>';
        }

        //GET Investment By Company

        //  check Duplicate
        $check_duplicate = DB::select("select * from acc_banks_investment_type where assign_company='" . $company_code .  "' and investment_type_title='" . $investment_type_title . "' and assign_investment='" . $assign_investment . "' or investment_type_code='" . $investment_type_code . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check Duplicate
        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'investments_dropdown' => $investments_dropdown,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getinvestmenttitlebyid_forbankinvestmenttype(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_investment = strtoupper($input['assign_investment']);
        $investment_type_code = strtoupper($input['investment_type_code']);
        $investment_type_title = strtoupper($input['investment_type_title']);

        $get_investment_title = DB::select("select * from acc_banks_investment where assign_company='" . $company_code . "'");

        if ($get_investment_title) {

            $investment_title = $get_investment_title[0]->investment_title;
        } else {

            $investment_title = "";
        }

        //  check Duplicate
        $check_duplicate = DB::select("select * from acc_banks_investment_type where assign_company='" . $company_code .  "' and investment_type_title='" . $investment_type_title . "' and assign_investment='" . $assign_investment . "' or investment_type_code='" . $investment_type_code . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check Duplicate
        $output = [
            'response' =>
            [
                'investment_title' => $investment_title,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function checkduplicatedata_forbankinvestmenttype(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_investment = strtoupper($input['assign_investment']);
        $investment_type_code = strtoupper($input['investment_type_code']);
        $investment_type_title = strtoupper($input['investment_type_title']);

        //  check Duplicate
        $check_duplicate = DB::select("select * from acc_banks_investment_type where assign_company='" . $company_code .  "' and investment_type_title='" . $investment_type_title . "' and assign_investment='" . $assign_investment . "' or investment_type_code='" . $investment_type_code . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check Duplicate

        $output = [
            'response' =>
            [
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function bankInvestmentTypeSubmit(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'assign_investment' => 'required',
                'investment_type_code' => 'required',
                'investment_type_title' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'assign_investment.required' => 'This Field is Required',
                'investment_type_code.required' => 'This Field is Required',
                'investment_type_title.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = AccountBanksInvestmentType::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'assign_investment' => strtoupper($data['assign_investment']),
                'investment_type_code' => strtoupper($data['investment_type_code']),
                'investment_type_title' => strtoupper($data['investment_type_title']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/form/bank-investment/type')->with('success', 'Record Added Successfully');
    }

    public function bankInvestmentTypeEdit()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        return view('accounts.finance.banking_management.bank_investment_type.bankInvestmentTypeEdit')->with(['companies' => $companies]);
    }




    //*************************************** Create Bank Investment Group ***************************************//




    public function bankInvestmentGroupList()
    {
        $data_list = DB::table('acc_banks_investment_group')

            ->join('acc_banks_investment', 'acc_banks_investment_group.assign_investment', '=', 'acc_banks_investment.investment_code')
            ->join('acc_banks_investment_type', 'acc_banks_investment_group.assign_investment_type', '=', 'acc_banks_investment_type.investment_type_code')

            ->where('acc_banks_investment_group.status', 'Active')

            ->orderBy('acc_banks_investment_group.id', 'DESC')

            ->select('acc_banks_investment_group.*', 'acc_banks_investment.investment_title', 'acc_banks_investment_type.investment_type_title')->get();

        return view('accounts.finance.banking_management.bank_investment_group.bankInvestmentGroupList')->with(['data_list' => $data_list]);
    }

    public function bankInvestmentGroupForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        $investmenttypes = DB::table('acc_banks_investment_type')->select('*')->get();

        $data_list = DB::table('acc_banks_investment_group')

            ->join('acc_banks_investment', 'acc_banks_investment_group.assign_investment', '=', 'acc_banks_investment.investment_code')
            ->join('acc_banks_investment_type', 'acc_banks_investment_group.assign_investment_type', '=', 'acc_banks_investment_type.investment_type_code')

            ->where('acc_banks_investment_group.status', 'Active')

            ->orderBy('acc_banks_investment_group.id', 'DESC')

            ->select('acc_banks_investment_group.*', 'acc_banks_investment.investment_title', 'acc_banks_investment_type.investment_type_title')->get();

        return view('accounts.finance.banking_management.bank_investment_group.bankInvestmentGroupForm')->with(['companies' => $companies, 'investmenttypes' => $investmenttypes, 'data_list' => $data_list]);
    }

    public function getcompanytitlebyid_forbankinvestmentgroup(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_investment = strtoupper($input['assign_investment']);
        $assign_investment_type = strtoupper($input['assign_investment_type']);
        $investment_group_code = strtoupper($input['investment_group_code']);
        $investment_group_title = strtoupper($input['investment_group_title']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        //GET Bank By Company

        $banks_dropdown_data = DB::table('acc_banks')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $banks_dropdown = '';
        $banks_dropdown .= '<option value="">Select</option>';
        foreach ($banks_dropdown_data as $row) {
            $banks_dropdown .= '<option value="' . $row->bank_code . '">' . $row->bank_title . ' - (' . $row->bank_code . ')</option>';
        }

        //GET Bank By Company

        //GET Investment By Company

        $investments_dropdown_data = DB::table('acc_banks_investment')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $investments_dropdown = '';
        $investments_dropdown .= '<option value="">Select</option>';
        foreach ($investments_dropdown_data as $row) {
            $investments_dropdown .= '<option value="' . $row->investment_code . '">' . $row->investment_title . ' - (' . $row->investment_code . ')</option>';
        }

        //GET Investment By Company

        //GET Investment Type By Company

        $investments_type_dropdown_data = DB::table('acc_banks_investment_type')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $investments_type_dropdown = '';
        $investments_type_dropdown .= '<option value="">Select</option>';
        foreach ($investments_type_dropdown_data as $row) {
            $investments_type_dropdown .= '<option value="' . $row->investment_type_code . '">' . $row->investment_type_title . ' - (' . $row->investment_type_code . ')</option>';
        }

        //GET Investment Type By Company

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_investment_group where assign_company='" . $company_code .  "' and assign_investment_type='" . $assign_investment_type . "' and assign_investment='" . $assign_investment . "' and investment_group_title='" . $investment_group_title . "' or investment_group_code='" . $investment_group_code . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'investments_dropdown' => $investments_dropdown,
                'investments_type_title' => $investments_type_dropdown,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getinvestmenttitlebyid_forbankinvestmentgroup(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_investment = strtoupper($input['assign_investment']);
        $assign_investment_type = strtoupper($input['assign_investment_type']);
        $investment_group_code = strtoupper($input['investment_group_code']);
        $investment_group_title = strtoupper($input['investment_group_title']);

        $get_investment_title = DB::select("select * from acc_banks_investment where assign_company='" . $company_code . "'");

        if ($get_investment_title) {

            $investment_title = $get_investment_title[0]->investment_title;
        } else {

            $investment_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_investment_group where assign_company='" . $company_code .  "' and assign_investment_type='" . $assign_investment_type . "' and assign_investment='" . $assign_investment . "' and investment_group_title='" . $investment_group_title . "' or investment_group_code='" . $investment_group_code . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'investment_title' => $investment_title,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getinvestmenttypetitlebyid_forbankinvestmentgroup(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_investment = strtoupper($input['assign_investment']);
        $assign_investment_type = strtoupper($input['assign_investment_type']);
        $investment_group_code = strtoupper($input['investment_group_code']);
        $investment_group_title = strtoupper($input['investment_group_title']);

        $get_investment_type_title = DB::select("select * from acc_banks_investment_type where assign_company='" . $company_code . "'");

        if ($get_investment_type_title) {

            $investment_type_title = $get_investment_type_title[0]->investment_type_title;
        } else {

            $investment_type_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_investment_group where assign_company='" . $company_code .  "' and assign_investment_type='" . $assign_investment_type . "' and assign_investment='" . $assign_investment . "' and investment_group_title='" . $investment_group_title . "' or investment_group_code='" . $investment_group_code . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'investment_type_title' => $investment_type_title,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function checkduplicatedata_forbankinvestmentgroup(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_investment = strtoupper($input['assign_investment']);
        $assign_investment_type = strtoupper($input['assign_investment_type']);
        $investment_group_code = strtoupper($input['investment_group_code']);
        $investment_group_title = strtoupper($input['investment_group_title']);

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_investment_group where assign_company='" . $company_code .  "' and assign_investment_type='" . $assign_investment_type . "' and assign_investment='" . $assign_investment . "' and investment_group_title='" . $investment_group_title . "' or investment_group_code='" . $investment_group_code . "'");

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

    public function bankInvestmentGroupSubmit(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'assign_investment' => 'required',
                'assign_investment_type' => 'required',
                'investment_group_code' => 'required',
                'investment_group_title' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'assign_investment.required' => 'This Field is Required',
                'assign_investment_type.required' => 'This Field is Required',
                'investment_group_code.required' => 'This Field is Required',
                'investment_group_title.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = AccountBanksInvestmentGroup::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'assign_investment' => strtoupper($data['assign_investment']),
                'assign_investment_type' => strtoupper($data['assign_investment_type']),
                'investment_group_code' => strtoupper($data['investment_group_code']),
                'investment_group_title' => strtoupper($data['investment_group_title']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        // dd($save_data);

        return redirect('/form/bank-investment/group')->with('success', 'Record Added Successfully');
    }

    public function bankInvestmentGroupEdit()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        return view('accounts.finance.banking_management.bank_investment_group.bankInvestmentGroupEdit')->with(['companies' => $companies]);
    }

    //*************************************** Create Bank Investment Group Class***************************************//

    public function bankInvestmentGroupClassList()
    {
        $data_list = DB::table('acc_banks_investment_group_class')

            ->join('acc_banks_investment', 'acc_banks_investment_group_class.assign_investment', '=', 'acc_banks_investment.investment_code')
            ->join('acc_banks_investment_type', 'acc_banks_investment_group_class.assign_investment_type', '=', 'acc_banks_investment_type.investment_type_code')
            ->join('acc_banks_investment_group', 'acc_banks_investment_group_class.assign_investment_group', '=', 'acc_banks_investment_group.investment_group_code')

            ->where('acc_banks_investment_group_class.status', 'Active')

            ->orderBy('acc_banks_investment_group_class.id', 'DESC')

            ->select('acc_banks_investment_group_class.*', 'acc_banks_investment.investment_title', 'acc_banks_investment_type.investment_type_title', 'acc_banks_investment_group.investment_group_title')->get();

        return view('accounts.finance.banking_management.bank_investment_group_class.bankInvestmentGroupClassList')->with(['data_list' => $data_list]);
    }

    public function bankInvestmentGroupClassForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        $investmenttypes = DB::table('acc_banks_investment_type')->select('*')->get();
        $investmentgroups = DB::table('acc_banks_investment_group')->select('*')->get();

        $data_list = DB::table('acc_banks_investment_group_class')

            ->join('acc_banks_investment', 'acc_banks_investment_group_class.assign_investment', '=', 'acc_banks_investment.investment_code')
            ->join('acc_banks_investment_type', 'acc_banks_investment_group_class.assign_investment_type', '=', 'acc_banks_investment_type.investment_type_code')
            ->join('acc_banks_investment_group', 'acc_banks_investment_group_class.assign_investment_group', '=', 'acc_banks_investment_group.investment_group_code')

            ->where('acc_banks_investment_group_class.status', 'Active')

            ->orderBy('acc_banks_investment_group_class.id', 'DESC')

            ->select('acc_banks_investment_group_class.*', 'acc_banks_investment.investment_title', 'acc_banks_investment_type.investment_type_title', 'acc_banks_investment_group.investment_group_title')->get();

        return view('accounts.finance.banking_management.bank_investment_group_class.bankInvestmentGroupClassForm')->with(['companies' => $companies, 'investmenttypes' => $investmenttypes, 'investmentgroups' => $investmentgroups, 'data_list' => $data_list]);
    }

    public function getcompanytitlebyid_forbankinvestmentgroupclass(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_investment = strtoupper($input['assign_investment']);
        $assign_investment_type = strtoupper($input['assign_investment_type']);
        $assign_investment_group = strtoupper($input['assign_investment_group']);
        $investment_group_class_code = strtoupper($input['investment_group_class_code']);
        $investment_group_class_title = strtoupper($input['investment_group_class_title']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        //GET Bank By Company

        $banks_dropdown_data = DB::table('acc_banks')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $banks_dropdown = '';
        $banks_dropdown .= '<option value="">Select</option>';
        foreach ($banks_dropdown_data as $row) {
            $banks_dropdown .= '<option value="' . $row->bank_code . '">' . $row->bank_title . ' - (' . $row->bank_code . ')</option>';
        }

        //GET Bank By Company

        //GET Investment By Company

        $investments_dropdown_data = DB::table('acc_banks_investment')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $investments_dropdown = '';
        $investments_dropdown .= '<option value="">Select</option>';
        foreach ($investments_dropdown_data as $row) {
            $investments_dropdown .= '<option value="' . $row->investment_code . '">' . $row->investment_title . ' - (' . $row->investment_code . ')</option>';
        }

        //GET Investment By Company

        //GET Investment Type By Company

        $investments_type_dropdown_data = DB::table('acc_banks_investment_type')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $investments_type_dropdown = '';
        $investments_type_dropdown .= '<option value="">Select</option>';
        foreach ($investments_type_dropdown_data as $row) {
            $investments_type_dropdown .= '<option value="' . $row->investment_type_code . '">' . $row->investment_type_title . ' - (' . $row->investment_type_code . ')</option>';
        }

        //GET Investment Type By Company

        //GET Investment Group By Company

        $investments_group_dropdown_data = DB::table('acc_banks_investment_group')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $investments_group_dropdown = '';
        $investments_group_dropdown .= '<option value="">Select</option>';
        foreach ($investments_group_dropdown_data as $row) {
            $investments_group_dropdown .= '<option value="' . $row->investment_group_code . '">' . $row->investment_group_title . ' - (' . $row->investment_group_code . ')</option>';
        }

        //GET Investment Group By Company


        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_investment_group_class where assign_company='" . $company_code .  "' and assign_investment_type='" . $assign_investment_type . "' and assign_investment='" . $assign_investment . "' and assign_investment_group='" . $assign_investment_group . "' and investment_group_class_title='" . $investment_group_class_title . "' or investment_group_class_code='" . $investment_group_class_code . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'investments_dropdown' => $investments_dropdown,
                'investments_type_title' => $investments_type_dropdown,
                'investments_group_title' => $investments_group_dropdown,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getinvestmenttitlebyid_forbankinvestmentgroupclass(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_investment = strtoupper($input['assign_investment']);
        $assign_investment_type = strtoupper($input['assign_investment_type']);
        $assign_investment_group = strtoupper($input['assign_investment_group']);
        $investment_group_class_code = strtoupper($input['investment_group_class_code']);
        $investment_group_class_title = strtoupper($input['investment_group_class_title']);

        $get_investment_title = DB::select("select * from acc_banks_investment where assign_company='" . $company_code . "'");

        if ($get_investment_title) {

            $investment_title = $get_investment_title[0]->investment_title;
        } else {

            $investment_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_investment_group_class where assign_company='" . $company_code .  "' and assign_investment_type='" . $assign_investment_type . "' and assign_investment='" . $assign_investment . "' and assign_investment_group='" . $assign_investment_group . "' and investment_group_class_title='" . $investment_group_class_title . "' or investment_group_class_code='" . $investment_group_class_code . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'investment_title' => $investment_title,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getinvestmenttypetitlebyid_forbankinvestmentgroupclass(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_investment = strtoupper($input['assign_investment']);
        $assign_investment_type = strtoupper($input['assign_investment_type']);
        $assign_investment_group = strtoupper($input['assign_investment_group']);
        $investment_group_class_code = strtoupper($input['investment_group_class_code']);
        $investment_group_class_title = strtoupper($input['investment_group_class_title']);

        $get_investment_type_title = DB::select("select * from acc_banks_investment_type where assign_company='" . $company_code . "'");

        if ($get_investment_type_title) {

            $investment_type_title = $get_investment_type_title[0]->investment_type_title;
        } else {

            $investment_type_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_investment_group_class where assign_company='" . $company_code .  "' and assign_investment_type='" . $assign_investment_type . "' and assign_investment='" . $assign_investment . "' and assign_investment_group='" . $assign_investment_group . "' and investment_group_class_title='" . $investment_group_class_title . "' or investment_group_class_code='" . $investment_group_class_code . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'investment_type_title' => $investment_type_title,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getinvestmentgrouptitlebyid_forbankinvestmentgroupclass(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_investment = strtoupper($input['assign_investment']);
        $assign_investment_type = strtoupper($input['assign_investment_type']);
        $assign_investment_group = strtoupper($input['assign_investment_group']);
        $investment_group_class_code = strtoupper($input['investment_group_class_code']);
        $investment_group_class_title = strtoupper($input['investment_group_class_title']);

        $get_investment_group_title = DB::select("select * from acc_banks_investment_group where assign_company='" . $company_code . "'");

        if ($get_investment_group_title) {

            $investment_group_title = $get_investment_group_title[0]->investment_group_title;
        } else {

            $investment_group_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_investment_group_class where assign_company='" . $company_code .  "' and assign_investment_type='" . $assign_investment_type . "' and assign_investment='" . $assign_investment . "' and assign_investment_group='" . $assign_investment_group . "' and investment_group_class_title='" . $investment_group_class_title . "' or investment_group_class_code='" . $investment_group_class_code . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'investments_group_title' => $investment_group_title,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function checkduplicatedata_forbankinvestmentgroupclass(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_investment = strtoupper($input['assign_investment']);
        $assign_investment_type = strtoupper($input['assign_investment_type']);
        $assign_investment_group = strtoupper($input['assign_investment_group']);
        $investment_group_class_code = strtoupper($input['investment_group_class_code']);
        $investment_group_class_title = strtoupper($input['investment_group_class_title']);

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_investment_group_class where assign_company='" . $company_code .  "' and assign_investment_type='" . $assign_investment_type . "' and assign_investment='" . $assign_investment . "' and assign_investment_group='" . $assign_investment_group . "' and investment_group_class_title='" . $investment_group_class_title . "' or investment_group_class_code='" . $investment_group_class_code . "'");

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

    public function bankInvestmentGroupClassSubmit(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'assign_investment' => 'required',
                'assign_investment_type' => 'required',
                'assign_investment_group' => 'required',
                'investment_group_class_code' => 'required',
                'investment_group_class_title' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'assign_investment.required' => 'This Field is Required',
                'assign_investment_type.required' => 'This Field is Required',
                'assign_investment_group.required' => 'This Field is Required',
                'investment_group_class_code.required' => 'This Field is Required',
                'investment_group_class_title.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();
        // dd($data);

        $save_data = AccountBanksInvestmentGroupClass::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'assign_investment' => strtoupper($data['assign_investment']),
                'assign_investment_type' => strtoupper($data['assign_investment_type']),
                'assign_investment_group' => strtoupper($data['assign_investment_group']),
                'investment_group_class_code' => strtoupper($data['investment_group_class_code']),
                'investment_group_class_title' => strtoupper($data['investment_group_class_title']),
                'created_by' => $userprofile->emp_id,
            ]
        );


        return redirect('/form/bank-investment/group-class')->with('success', 'Record Added Successfully');
    }

    public function bankInvestmentGroupClassEdit()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        return view('accounts.finance.banking_management.bank_investment_group_class.bankInvestmentGroupClassEdit')->with(['companies' => $companies]);
    }

    //*************************************** Create Bank Investment Item ***************************************//

    public function bankInvestmentItemList()
    {
        $data_list = DB::table('acc_banks_investment_item')

            ->join('acc_banks_investment', 'acc_banks_investment_item.assign_investment', '=', 'acc_banks_investment.investment_code')
            ->join('acc_banks_investment_type', 'acc_banks_investment_item.assign_investment_type', '=', 'acc_banks_investment_type.investment_type_code')
            ->join('acc_banks_investment_group', 'acc_banks_investment_item.assign_investment_group', '=', 'acc_banks_investment_group.investment_group_code')
            ->join('acc_banks_investment_group_class', 'acc_banks_investment_item.assign_investment_group_class', '=', 'acc_banks_investment_group_class.investment_group_class_code')
            ->join('acc_sub_gl_accounts', 'acc_banks_investment_item.assign_investment_gl', '=', 'acc_sub_gl_accounts.sub_gl_acc_code')

            ->where('acc_banks_investment_item.status', 'Active')

            ->orderBy('acc_banks_investment_item.id', 'DESC')

            ->select('acc_banks_investment_item.*', 'acc_banks_investment.investment_title', 'acc_banks_investment_type.investment_type_title', 'acc_banks_investment_group.investment_group_title', 'acc_banks_investment_group_class.investment_group_class_title', 'acc_sub_gl_accounts.sub_gl_acc')->get();

        return view('accounts.finance.banking_management.bank_investment_item.bankInvestmentItemList')->with(['data_list' => $data_list]);
    }

    public function bankInvestmentItemForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        $investmenttypes = DB::table('acc_banks_investment_type')->select('*')->get();
        $investmentgroups = DB::table('acc_banks_investment_group')->select('*')->get();

        $data_list = DB::table('acc_banks_investment_item')

            ->join('acc_banks_investment', 'acc_banks_investment_item.assign_investment', '=', 'acc_banks_investment.investment_code')
            ->join('acc_banks_investment_type', 'acc_banks_investment_item.assign_investment_type', '=', 'acc_banks_investment_type.investment_type_code')
            ->join('acc_banks_investment_group', 'acc_banks_investment_item.assign_investment_group', '=', 'acc_banks_investment_group.investment_group_code')
            ->join('acc_banks_investment_group_class', 'acc_banks_investment_item.assign_investment_group_class', '=', 'acc_banks_investment_group_class.investment_group_class_code')
            ->join('acc_sub_gl_accounts', 'acc_banks_investment_item.assign_investment_gl', '=', 'acc_sub_gl_accounts.sub_gl_acc_code')

            ->where('acc_banks_investment_item.status', 'Active')

            ->orderBy('acc_banks_investment_item.id', 'DESC')

            ->select('acc_banks_investment_item.*', 'acc_banks_investment.investment_title', 'acc_banks_investment_type.investment_type_title', 'acc_banks_investment_group.investment_group_title', 'acc_banks_investment_group_class.investment_group_class_title', 'acc_sub_gl_accounts.sub_gl_acc')->get();

        return view('accounts.finance.banking_management.bank_investment_item.bankInvestmentItemForm')->with(['companies' => $companies, 'investmenttypes' => $investmenttypes, 'investmentgroups' => $investmentgroups, 'data_list' => $data_list]);
    }

    public function getcompanytitlebyid_forbankinvestmentitem(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_investment = strtoupper($input['assign_investment']);
        $assign_investment_type = strtoupper($input['assign_investment_type']);
        $assign_investment_group = strtoupper($input['assign_investment_group']);
        $assign_investment_group_class = strtoupper($input['assign_investment_group_class']);
        $assign_investment_gl = strtoupper($input['assign_investment_gl']);
        $investment_title = strtoupper($input['investment_title']);
        $investment_detail = strtoupper($input['investment_detail']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        //GET Bank By Company

        $banks_dropdown_data = DB::table('acc_banks')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $banks_dropdown = '';
        $banks_dropdown .= '<option value="">Select</option>';
        foreach ($banks_dropdown_data as $row) {
            $banks_dropdown .= '<option value="' . $row->bank_code . '">' . $row->bank_title . ' - (' . $row->bank_code . ')</option>';
        }

        //GET Bank By Company

        //GET Investment By Company

        $investments_dropdown_data = DB::table('acc_banks_investment')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $investments_dropdown = '';
        $investments_dropdown .= '<option value="">Select</option>';
        foreach ($investments_dropdown_data as $row) {
            $investments_dropdown .= '<option value="' . $row->investment_code . '">' . $row->investment_title . ' - (' . $row->investment_code . ')</option>';
        }

        //GET Investment By Company

        //GET Investment Type By Company

        $investments_type_dropdown_data = DB::table('acc_banks_investment_type')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $investments_type_dropdown = '';
        $investments_type_dropdown .= '<option value="">Select</option>';
        foreach ($investments_type_dropdown_data as $row) {
            $investments_type_dropdown .= '<option value="' . $row->investment_type_code . '">' . $row->investment_type_title . ' - (' . $row->investment_type_code . ')</option>';
        }

        //GET Investment Type By Company

        //GET Investment Group By Company

        $investments_group_dropdown_data = DB::table('acc_banks_investment_group')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $investments_group_dropdown = '';
        $investments_group_dropdown .= '<option value="">Select</option>';
        foreach ($investments_group_dropdown_data as $row) {
            $investments_group_dropdown .= '<option value="' . $row->investment_group_code . '">' . $row->investment_group_title . ' - (' . $row->investment_group_code . ')</option>';
        }

        //GET Investment Group By Company

        //GET Investment Group Class By Company

        $investments_group_class_dropdown_data = DB::table('acc_banks_investment_group_class')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $investments_group_class_dropdown = '';
        $investments_group_class_dropdown .= '<option value="">Select</option>';
        foreach ($investments_group_class_dropdown_data as $row) {
            $investments_group_class_dropdown .= '<option value="' . $row->investment_group_class_code . '">' . $row->investment_group_class_title . ' - (' . $row->investment_group_class_code . ')</option>';
        }

        //GET Investment Group Class By Company

        //GET Investment GL Company

        $investments_gl_dropdown_data = DB::table('acc_sub_gl_accounts')->select('*')->where('company', $company_code)->where('status', 'Active')->get();

        $investments_gl_dropdown = '';
        $investments_gl_dropdown .= '<option value="">Select</option>';
        foreach ($investments_gl_dropdown_data as $row) {
            $investments_gl_dropdown .= '<option value="' . $row->sub_gl_acc_code . '">' . $row->sub_gl_acc . ' - (' . $row->sub_gl_acc_code . ')</option>';
        }

        //GET Investment GL By Company


        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_investment_item where assign_company='" . $company_code .  "' and assign_investment_type='" . $assign_investment_type . "' and assign_investment='" . $assign_investment . "' and assign_investment_group='" . $assign_investment_group . "' and assign_investment_group_class='" . $assign_investment_group_class . "' and assign_investment_gl='" . $assign_investment_gl . "' and investment_title='" . $investment_title . "' and investment_detail='" . $investment_detail . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'investments_dropdown' => $investments_dropdown,
                'investments_type_title' => $investments_type_dropdown,
                'investments_group_title' => $investments_group_dropdown,
                'investments_group_class_title' => $investments_group_class_dropdown,
                'assign_investment_gl' => $investments_gl_dropdown,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getinvestmenttitlebyid_forbankinvestmentitem(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_investment = strtoupper($input['assign_investment']);
        $assign_investment_type = strtoupper($input['assign_investment_type']);
        $assign_investment_group = strtoupper($input['assign_investment_group']);
        $assign_investment_group_class = strtoupper($input['assign_investment_group_class']);
        $assign_investment_gl = strtoupper($input['assign_investment_gl']);
        $investment_title = strtoupper($input['investment_title']);
        $investment_detail = strtoupper($input['investment_detail']);

        $get_investment_title = DB::select("select * from acc_banks_investment where assign_company='" . $company_code . "'");

        if ($get_investment_title) {

            $investment_title = $get_investment_title[0]->investment_title;
        } else {

            $investment_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_investment_item where assign_company='" . $company_code .  "' and assign_investment_type='" . $assign_investment_type . "' and assign_investment='" . $assign_investment . "' and assign_investment_group='" . $assign_investment_group . "' and assign_investment_group_class='" . $assign_investment_group_class . "' and assign_investment_gl='" . $assign_investment_gl . "' and investment_title='" . $investment_title . "' and investment_detail='" . $investment_detail . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'investment_title' => $investment_title,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getinvestmenttypetitlebyid_forbankinvestmentitem(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_investment = strtoupper($input['assign_investment']);
        $assign_investment_type = strtoupper($input['assign_investment_type']);
        $assign_investment_group = strtoupper($input['assign_investment_group']);
        $assign_investment_group_class = strtoupper($input['assign_investment_group_class']);
        $assign_investment_gl = strtoupper($input['assign_investment_gl']);
        $investment_title = strtoupper($input['investment_title']);
        $investment_detail = strtoupper($input['investment_detail']);

        $get_investment_type_title = DB::select("select * from acc_banks_investment_type where assign_company='" . $company_code . "'");

        if ($get_investment_type_title) {

            $investment_type_title = $get_investment_type_title[0]->investment_type_title;
        } else {

            $investment_type_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_investment_item where assign_company='" . $company_code .  "' and assign_investment_type='" . $assign_investment_type . "' and assign_investment='" . $assign_investment . "' and assign_investment_group='" . $assign_investment_group . "' and assign_investment_group_class='" . $assign_investment_group_class . "' and assign_investment_gl='" . $assign_investment_gl . "' and investment_title='" . $investment_title . "' and investment_detail='" . $investment_detail . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'investment_type_title' => $investment_type_title,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getinvestmentgrouptitlebyid_forbankinvestmentitem(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_investment = strtoupper($input['assign_investment']);
        $assign_investment_type = strtoupper($input['assign_investment_type']);
        $assign_investment_group = strtoupper($input['assign_investment_group']);
        $assign_investment_group_class = strtoupper($input['assign_investment_group_class']);
        $assign_investment_gl = strtoupper($input['assign_investment_gl']);
        $investment_title = strtoupper($input['investment_title']);
        $investment_detail = strtoupper($input['investment_detail']);

        $get_investment_group_title = DB::select("select * from acc_banks_investment_group where assign_company='" . $company_code . "'");

        if ($get_investment_group_title) {

            $investment_group_title = $get_investment_group_title[0]->investment_group_title;
        } else {

            $investment_group_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_investment_item where assign_company='" . $company_code .  "' and assign_investment_type='" . $assign_investment_type . "' and assign_investment='" . $assign_investment . "' and assign_investment_group='" . $assign_investment_group . "' and assign_investment_group_class='" . $assign_investment_group_class . "' and assign_investment_gl='" . $assign_investment_gl . "' and investment_title='" . $investment_title . "' and investment_detail='" . $investment_detail . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'investments_group_title' => $investment_group_title,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getinvestmentgltitlebyid_forbankinvestmentitem(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_investment = strtoupper($input['assign_investment']);
        $assign_investment_type = strtoupper($input['assign_investment_type']);
        $assign_investment_group = strtoupper($input['assign_investment_group']);
        $assign_investment_group_class = strtoupper($input['assign_investment_group_class']);
        $assign_investment_gl = strtoupper($input['assign_investment_gl']);
        $investment_title = strtoupper($input['investment_title']);
        $investment_detail = strtoupper($input['investment_detail']);

        $get_investment_gl_title = DB::select("select * from acc_sub_gl_accounts where company='" . $company_code . "'");

        if ($get_investment_gl_title) {

            $investment_gl_title = $get_investment_gl_title[0]->sub_gl_acc;
        } else {

            $investment_gl_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_investment_item where assign_company='" . $company_code .  "' and assign_investment_type='" . $assign_investment_type . "' and assign_investment='" . $assign_investment . "' and assign_investment_group='" . $assign_investment_group . "' and assign_investment_group_class='" . $assign_investment_group_class . "' and assign_investment_gl='" . $assign_investment_gl . "' and investment_title='" . $investment_title . "' and investment_detail='" . $investment_detail . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'assign_investment_gl' => $investment_gl_title,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getinvestmentgroupclasstitlebyid_forbankinvestmentitem(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_investment = strtoupper($input['assign_investment']);
        $assign_investment_type = strtoupper($input['assign_investment_type']);
        $assign_investment_group = strtoupper($input['assign_investment_group']);
        $assign_investment_group_class = strtoupper($input['assign_investment_group_class']);
        $assign_investment_gl = strtoupper($input['assign_investment_gl']);
        $investment_title = strtoupper($input['investment_title']);
        $investment_detail = strtoupper($input['investment_detail']);

        $get_investment_group_class_title = DB::select("select * from acc_banks_investment_group_class where assign_company='" . $company_code . "'");

        if ($get_investment_group_class_title) {

            $investment_group_class_title = $get_investment_group_class_title[0]->investment_group_class_title;
        } else {

            $investment_group_class_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_investment_item where assign_company='" . $company_code .  "' and assign_investment_type='" . $assign_investment_type . "' and assign_investment='" . $assign_investment . "' and assign_investment_group='" . $assign_investment_group . "' and assign_investment_group_class='" . $assign_investment_group_class . "' and assign_investment_gl='" . $assign_investment_gl . "' and investment_title='" . $investment_title . "' and investment_detail='" . $investment_detail . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate
        $output = [
            'response' =>
            [
                'investment_group_class_title' => $investment_group_class_title,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function checkduplicatedata_forbankinvestmentitem(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_investment = strtoupper($input['assign_investment']);
        $assign_investment_type = strtoupper($input['assign_investment_type']);
        $assign_investment_group = strtoupper($input['assign_investment_group']);
        $assign_investment_group_class = strtoupper($input['assign_investment_group_class']);
        $assign_investment_gl = strtoupper($input['assign_investment_gl']);
        $investment_title = strtoupper($input['investment_title']);
        $investment_detail = strtoupper($input['investment_detail']);

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_banks_investment_item where assign_company='" . $company_code .  "' and assign_investment_type='" . $assign_investment_type . "' and assign_investment='" . $assign_investment . "' and assign_investment_group='" . $assign_investment_group . "' and assign_investment_group_class='" . $assign_investment_group_class . "' and assign_investment_gl='" . $assign_investment_gl . "' and investment_title='" . $investment_title . "' and investment_detail='" . $investment_detail . "'");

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

    public function bankInvestmentItemSubmit(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'assign_investment' => 'required',
                'assign_investment_type' => 'required',
                'assign_investment_group' => 'required',
                'assign_investment_group_class' => 'required',
                'assign_investment_gl' => 'required',
                'investment_title' => 'required',
                'investment_detail' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'assign_investment.required' => 'This Field is Required',
                'assign_investment_type.required' => 'This Field is Required',
                'assign_investment_group.required' => 'This Field is Required',
                'assign_investment_group_class.required' => 'This Field is Required',
                'assign_investment_gl.required' => 'This Field is Required',
                'investment_title.required' => 'This Field is Required',
                'investment_detail.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();
        // dd($data);

        $save_data = AccountBanksInvestmentItem::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'assign_investment' => strtoupper($data['assign_investment']),
                'assign_investment_type' => strtoupper($data['assign_investment_type']),
                'assign_investment_group' => strtoupper($data['assign_investment_group']),
                'assign_investment_group_class' => strtoupper($data['assign_investment_group_class']),
                'assign_investment_gl' => strtoupper($data['assign_investment_gl']),
                'investment_title' => strtoupper($data['investment_title']),
                'investment_detail' => strtoupper($data['investment_detail']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/form/bank-investment/item')->with('success', 'Record Added Successfully');
    }

    public function bankInvestmentItemEdit()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        return view('accounts.finance.banking_management.bank_investment_item.bankInvestmentItemEdit')->with(['companies' => $companies]);
    }
}
